<div id="form_hotel_checkin_mob_form4" style='<?php echo ($this->tabCssClass["form_hotel_checkin_mob_form4"]['class'] == 'scTabInactive' ? 'display: none; width: 1px; height: 0px; overflow: scroll' : ''); ?>'>
<?php $sc_hidden_no = 1; $sc_hidden_yes = 0; ?>
   <a name="bloco_0"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_9"><!-- bloco_c -->
<?php
?>
<TABLE align="center" id="hidden_bloco_9" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;"><?php
           if ('novo' != $this->nmgp_opcao && !isset($this->nmgp_cmp_readonly['serial']))
           {
               $this->nmgp_cmp_readonly['serial'] = 'on';
           }
?>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['consu_fecha']))
    {
        $this->nm_new_label['consu_fecha'] = "Fecha";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $consu_fecha = $this->consu_fecha;
   $sStyleHidden_consu_fecha = '';
   if (isset($this->nmgp_cmp_hidden['consu_fecha']) && $this->nmgp_cmp_hidden['consu_fecha'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['consu_fecha']);
       $sStyleHidden_consu_fecha = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_consu_fecha = 'display: none;';
   $sStyleReadInp_consu_fecha = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['consu_fecha']) && $this->nmgp_cmp_readonly['consu_fecha'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['consu_fecha']);
       $sStyleReadLab_consu_fecha = '';
       $sStyleReadInp_consu_fecha = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['consu_fecha']) && $this->nmgp_cmp_hidden['consu_fecha'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="consu_fecha" value="<?php echo $this->form_encode_input($consu_fecha) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_consu_fecha_line" id="hidden_field_data_consu_fecha" style="<?php echo $sStyleHidden_consu_fecha; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_consu_fecha_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_consu_fecha_label" style=""><span id="id_label_consu_fecha"><?php echo $this->nm_new_label['consu_fecha']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["consu_fecha"]) &&  $this->nmgp_cmp_readonly["consu_fecha"] == "on") { 

 ?>
<input type="hidden" name="consu_fecha" value="<?php echo $this->form_encode_input($consu_fecha) . "\">" . $consu_fecha . ""; ?>
<?php } else { ?>
<span id="id_read_on_consu_fecha" class="sc-ui-readonly-consu_fecha css_consu_fecha_line" style="<?php echo $sStyleReadLab_consu_fecha; ?>"><?php echo $this->form_format_readonly("consu_fecha", $this->form_encode_input($consu_fecha)); ?></span><span id="id_read_off_consu_fecha" class="css_read_off_consu_fecha<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_consu_fecha; ?>"><?php
$tmp_form_data = $this->field_config['consu_fecha']['date_format'];
$tmp_form_data = str_replace('aaaa', 'yyyy', $tmp_form_data);
$tmp_form_data = str_replace('dd'  , $this->Ini->Nm_lang['lang_othr_date_days'], $tmp_form_data);
$tmp_form_data = str_replace('mm'  , $this->Ini->Nm_lang['lang_othr_date_mnth'], $tmp_form_data);
$tmp_form_data = str_replace('yyyy', $this->Ini->Nm_lang['lang_othr_date_year'], $tmp_form_data);
$tmp_form_data = str_replace('hh'  , $this->Ini->Nm_lang['lang_othr_date_hour'], $tmp_form_data);
$tmp_form_data = str_replace('ii'  , $this->Ini->Nm_lang['lang_othr_date_mint'], $tmp_form_data);
$tmp_form_data = str_replace('ss'  , $this->Ini->Nm_lang['lang_othr_date_scnd'], $tmp_form_data);
$tmp_form_data = str_replace(';'   , ' '                                       , $tmp_form_data);
?>
<?php
$miniCalendarButton = $this->jqueryButtonText('calendar');
if ('scButton_' == substr($miniCalendarButton[1], 0, 9)) {
    $miniCalendarButton[1] = substr($miniCalendarButton[1], 9);
}
?>
<span class='trigger-picker-<?php echo $miniCalendarButton[1]; ?>' style='display: inherit; width: 100%'>

 <input class="sc-js-input scFormObjectOdd css_consu_fecha_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_consu_fecha" type=text name="consu_fecha" value="<?php echo $this->form_encode_input($consu_fecha) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=10"; } ?> alt="{datatype: 'date', dateSep: '<?php echo $this->field_config['consu_fecha']['date_sep']; ?>', dateFormat: '<?php echo $this->field_config['consu_fecha']['date_format']; ?>', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_consu_fecha_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_consu_fecha_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['cons_habitacion']))
   {
       $this->nm_new_label['cons_habitacion'] = "Habitación";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $cons_habitacion = $this->cons_habitacion;
   $sStyleHidden_cons_habitacion = '';
   if (isset($this->nmgp_cmp_hidden['cons_habitacion']) && $this->nmgp_cmp_hidden['cons_habitacion'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['cons_habitacion']);
       $sStyleHidden_cons_habitacion = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_cons_habitacion = 'display: none;';
   $sStyleReadInp_cons_habitacion = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['cons_habitacion']) && $this->nmgp_cmp_readonly['cons_habitacion'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['cons_habitacion']);
       $sStyleReadLab_cons_habitacion = '';
       $sStyleReadInp_cons_habitacion = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['cons_habitacion']) && $this->nmgp_cmp_hidden['cons_habitacion'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="cons_habitacion" value="<?php echo $this->form_encode_input($this->cons_habitacion) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_cons_habitacion_line" id="hidden_field_data_cons_habitacion" style="<?php echo $sStyleHidden_cons_habitacion; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_cons_habitacion_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_cons_habitacion_label" style=""><span id="id_label_cons_habitacion"><?php echo $this->nm_new_label['cons_habitacion']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["cons_habitacion"]) &&  $this->nmgp_cmp_readonly["cons_habitacion"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_cons_habitacion']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_cons_habitacion'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_cons_habitacion']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_cons_habitacion'] = array(); 
}
if ($this->id != "")
{ 
   $this->nm_clear_val("id");
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_cons_habitacion']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_cons_habitacion'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_cons_habitacion']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_cons_habitacion'] = array(); 
    }

   $old_value_cliente_id = $this->cliente_id;
   $old_value_cant_noches = $this->cant_noches;
   $old_value_cant_adultos = $this->cant_adultos;
   $old_value_cant_ninnos = $this->cant_ninnos;
   $old_value_ciudad_origen_id = $this->ciudad_origen_id;
   $old_value_pais_origen_id = $this->pais_origen_id;
   $old_value_ciudad_destino_id = $this->ciudad_destino_id;
   $old_value_pais_destino_id = $this->pais_destino_id;
   $old_value_cant_maletas = $this->cant_maletas;
   $old_value_noche_cantidad = $this->noche_cantidad;
   $old_value_consu_fecha = $this->consu_fecha;
   $old_value_cons_articulo = $this->cons_articulo;
   $old_value_cons_cantidad = $this->cons_cantidad;
   $old_value_fec_ing = $this->fec_ing;
   $old_value_valor_anti = $this->valor_anti;
   $old_value_cta_banco = $this->cta_banco;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_cliente_id = $this->cliente_id;
   $unformatted_value_cant_noches = $this->cant_noches;
   $unformatted_value_cant_adultos = $this->cant_adultos;
   $unformatted_value_cant_ninnos = $this->cant_ninnos;
   $unformatted_value_ciudad_origen_id = $this->ciudad_origen_id;
   $unformatted_value_pais_origen_id = $this->pais_origen_id;
   $unformatted_value_ciudad_destino_id = $this->ciudad_destino_id;
   $unformatted_value_pais_destino_id = $this->pais_destino_id;
   $unformatted_value_cant_maletas = $this->cant_maletas;
   $unformatted_value_noche_cantidad = $this->noche_cantidad;
   $unformatted_value_consu_fecha = $this->consu_fecha;
   $unformatted_value_cons_articulo = $this->cons_articulo;
   $unformatted_value_cons_cantidad = $this->cons_cantidad;
   $unformatted_value_fec_ing = $this->fec_ing;
   $unformatted_value_valor_anti = $this->valor_anti;
   $unformatted_value_cta_banco = $this->cta_banco;

   $nm_comando = "SELECT id, concat(codigo, ' - ', descripcion)  FROM hotel_habitaciones WHERE id IN (SELECT habitacion_id FROM hotel_chekin_habitaciones WHERE chekin_id = $this->id)";

   $this->cliente_id = $old_value_cliente_id;
   $this->cant_noches = $old_value_cant_noches;
   $this->cant_adultos = $old_value_cant_adultos;
   $this->cant_ninnos = $old_value_cant_ninnos;
   $this->ciudad_origen_id = $old_value_ciudad_origen_id;
   $this->pais_origen_id = $old_value_pais_origen_id;
   $this->ciudad_destino_id = $old_value_ciudad_destino_id;
   $this->pais_destino_id = $old_value_pais_destino_id;
   $this->cant_maletas = $old_value_cant_maletas;
   $this->noche_cantidad = $old_value_noche_cantidad;
   $this->consu_fecha = $old_value_consu_fecha;
   $this->cons_articulo = $old_value_cons_articulo;
   $this->cons_cantidad = $old_value_cons_cantidad;
   $this->fec_ing = $old_value_fec_ing;
   $this->valor_anti = $old_value_valor_anti;
   $this->cta_banco = $old_value_cta_banco;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_cons_habitacion'][] = $rs->fields[0];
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
   $cons_habitacion_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->cons_habitacion_1))
          {
              foreach ($this->cons_habitacion_1 as $tmp_cons_habitacion)
              {
                  if (trim($tmp_cons_habitacion) === trim($cadaselect[1])) { $cons_habitacion_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->cons_habitacion) === trim($cadaselect[1])) { $cons_habitacion_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="cons_habitacion" value="<?php echo $this->form_encode_input($cons_habitacion) . "\">" . $cons_habitacion_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_cons_habitacion();
   $x = 0 ; 
   $cons_habitacion_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->cons_habitacion_1))
          {
              foreach ($this->cons_habitacion_1 as $tmp_cons_habitacion)
              {
                  if (trim($tmp_cons_habitacion) === trim($cadaselect[1])) { $cons_habitacion_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->cons_habitacion) === trim($cadaselect[1])) { $cons_habitacion_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($cons_habitacion_look))
          {
              $cons_habitacion_look = $this->cons_habitacion;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_cons_habitacion\" class=\"css_cons_habitacion_line\" style=\"" .  $sStyleReadLab_cons_habitacion . "\">" . $this->form_format_readonly("cons_habitacion", $this->form_encode_input($cons_habitacion_look)) . "</span><span id=\"id_read_off_cons_habitacion\" class=\"css_read_off_cons_habitacion" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_cons_habitacion . "\">";
   echo " <span id=\"idAjaxSelect_cons_habitacion\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_cons_habitacion_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_cons_habitacion\" name=\"cons_habitacion\" size=\"1\" alt=\"{type: 'select', enterTab: true}\">" ; 
   echo "\r" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->cons_habitacion) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->cons_habitacion)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_cons_habitacion_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_cons_habitacion_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['ch_persona_adicional']))
   {
       $this->nm_new_label['ch_persona_adicional'] = "Persona adicional";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $ch_persona_adicional = $this->ch_persona_adicional;
   $sStyleHidden_ch_persona_adicional = '';
   if (isset($this->nmgp_cmp_hidden['ch_persona_adicional']) && $this->nmgp_cmp_hidden['ch_persona_adicional'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['ch_persona_adicional']);
       $sStyleHidden_ch_persona_adicional = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_ch_persona_adicional = 'display: none;';
   $sStyleReadInp_ch_persona_adicional = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['ch_persona_adicional']) && $this->nmgp_cmp_readonly['ch_persona_adicional'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['ch_persona_adicional']);
       $sStyleReadLab_ch_persona_adicional = '';
       $sStyleReadInp_ch_persona_adicional = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['ch_persona_adicional']) && $this->nmgp_cmp_hidden['ch_persona_adicional'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="ch_persona_adicional" value="<?php echo $this->form_encode_input($this->ch_persona_adicional) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php 
  if ($this->nmgp_opcao != "recarga") 
  {
      $this->ch_persona_adicional_1 = explode(";", trim($this->ch_persona_adicional));
  } 
  else
  {
      if (empty($this->ch_persona_adicional))
      {
          $this->ch_persona_adicional_1= array(); 
          $this->ch_persona_adicional= "";
      } 
      else
      {
          $this->ch_persona_adicional_1= $this->ch_persona_adicional; 
          $this->ch_persona_adicional= ""; 
          foreach ($this->ch_persona_adicional_1 as $cada_ch_persona_adicional)
          {
             if (!empty($ch_persona_adicional))
             {
                 $this->ch_persona_adicional.= ";"; 
             } 
             $this->ch_persona_adicional.= $cada_ch_persona_adicional; 
          } 
      } 
  } 
?> 

    <TD class="scFormDataOdd css_ch_persona_adicional_line" id="hidden_field_data_ch_persona_adicional" style="<?php echo $sStyleHidden_ch_persona_adicional; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_ch_persona_adicional_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_ch_persona_adicional_label" style=""><span id="id_label_ch_persona_adicional"><?php echo $this->nm_new_label['ch_persona_adicional']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["ch_persona_adicional"]) &&  $this->nmgp_cmp_readonly["ch_persona_adicional"] == "on") { 

$ch_persona_adicional_look = "";
 if ($this->ch_persona_adicional == "1") { $ch_persona_adicional_look .= "SI" ;} 
 if (empty($ch_persona_adicional_look)) { $ch_persona_adicional_look = $this->ch_persona_adicional; }
?>
<input type="hidden" name="ch_persona_adicional" value="<?php echo $this->form_encode_input($ch_persona_adicional) . "\">" . $ch_persona_adicional_look . ""; ?>
<?php } else { ?>

<?php

$ch_persona_adicional_look = "";
 if ($this->ch_persona_adicional == "1") { $ch_persona_adicional_look .= "SI" ;} 
 if (empty($ch_persona_adicional_look)) { $ch_persona_adicional_look = $this->ch_persona_adicional; }
?>
<span id="id_read_on_ch_persona_adicional" class="css_ch_persona_adicional_line" style="<?php echo $sStyleReadLab_ch_persona_adicional; ?>"><?php echo $this->form_format_readonly("ch_persona_adicional", $this->form_encode_input($ch_persona_adicional_look)); ?></span><span id="id_read_off_ch_persona_adicional" class="css_read_off_ch_persona_adicional css_ch_persona_adicional_line" style="<?php echo $sStyleReadInp_ch_persona_adicional; ?>"><?php echo "<div id=\"idAjaxCheckbox_ch_persona_adicional\" style=\"display: inline-block\" class=\"css_ch_persona_adicional_line\">\r\n"; ?><TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_ch_persona_adicional_line"><?php $tempOptionId = "id-opt-ch_persona_adicional" . $sc_seq_vert . "-1"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-ch_persona_adicional sc-ui-checkbox-ch_persona_adicional sc-js-input" name="ch_persona_adicional[]" value="1"
 alt="{type: 'checkbox', enterTab: true}"<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_ch_persona_adicional'][] = '1'; ?>
<?php  if (in_array("1", $this->ch_persona_adicional_1))  { echo " checked" ;} ?> onClick="do_ajax_form_hotel_checkin_mob_event_ch_persona_adicional_onclick();" ><span></span>
<label for="<?php echo $tempOptionId ?>">SI</label> </div>
</TD>
</TR></TABLE>
<?php echo "</div>\r\n"; ?></span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_ch_persona_adicional_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_ch_persona_adicional_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['tarifa_persona_adic']))
   {
       $this->nm_new_label['tarifa_persona_adic'] = "Tarifa persona adicional";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $tarifa_persona_adic = $this->tarifa_persona_adic;
   $sStyleHidden_tarifa_persona_adic = '';
   if (isset($this->nmgp_cmp_hidden['tarifa_persona_adic']) && $this->nmgp_cmp_hidden['tarifa_persona_adic'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['tarifa_persona_adic']);
       $sStyleHidden_tarifa_persona_adic = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_tarifa_persona_adic = 'display: none;';
   $sStyleReadInp_tarifa_persona_adic = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['tarifa_persona_adic']) && $this->nmgp_cmp_readonly['tarifa_persona_adic'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['tarifa_persona_adic']);
       $sStyleReadLab_tarifa_persona_adic = '';
       $sStyleReadInp_tarifa_persona_adic = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['tarifa_persona_adic']) && $this->nmgp_cmp_hidden['tarifa_persona_adic'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="tarifa_persona_adic" value="<?php echo $this->form_encode_input($this->tarifa_persona_adic) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_tarifa_persona_adic_line" id="hidden_field_data_tarifa_persona_adic" style="<?php echo $sStyleHidden_tarifa_persona_adic; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_tarifa_persona_adic_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_tarifa_persona_adic_label" style=""><span id="id_label_tarifa_persona_adic"><?php echo $this->nm_new_label['tarifa_persona_adic']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["tarifa_persona_adic"]) &&  $this->nmgp_cmp_readonly["tarifa_persona_adic"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_tarifa_persona_adic']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_tarifa_persona_adic'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_tarifa_persona_adic']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_tarifa_persona_adic'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_tarifa_persona_adic']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_tarifa_persona_adic'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_tarifa_persona_adic']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_tarifa_persona_adic'] = array(); 
    }

   $old_value_cliente_id = $this->cliente_id;
   $old_value_cant_noches = $this->cant_noches;
   $old_value_cant_adultos = $this->cant_adultos;
   $old_value_cant_ninnos = $this->cant_ninnos;
   $old_value_ciudad_origen_id = $this->ciudad_origen_id;
   $old_value_pais_origen_id = $this->pais_origen_id;
   $old_value_ciudad_destino_id = $this->ciudad_destino_id;
   $old_value_pais_destino_id = $this->pais_destino_id;
   $old_value_cant_maletas = $this->cant_maletas;
   $old_value_noche_cantidad = $this->noche_cantidad;
   $old_value_consu_fecha = $this->consu_fecha;
   $old_value_cons_articulo = $this->cons_articulo;
   $old_value_cons_cantidad = $this->cons_cantidad;
   $old_value_fec_ing = $this->fec_ing;
   $old_value_valor_anti = $this->valor_anti;
   $old_value_cta_banco = $this->cta_banco;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_cliente_id = $this->cliente_id;
   $unformatted_value_cant_noches = $this->cant_noches;
   $unformatted_value_cant_adultos = $this->cant_adultos;
   $unformatted_value_cant_ninnos = $this->cant_ninnos;
   $unformatted_value_ciudad_origen_id = $this->ciudad_origen_id;
   $unformatted_value_pais_origen_id = $this->pais_origen_id;
   $unformatted_value_ciudad_destino_id = $this->ciudad_destino_id;
   $unformatted_value_pais_destino_id = $this->pais_destino_id;
   $unformatted_value_cant_maletas = $this->cant_maletas;
   $unformatted_value_noche_cantidad = $this->noche_cantidad;
   $unformatted_value_consu_fecha = $this->consu_fecha;
   $unformatted_value_cons_articulo = $this->cons_articulo;
   $unformatted_value_cons_cantidad = $this->cons_cantidad;
   $unformatted_value_fec_ing = $this->fec_ing;
   $unformatted_value_valor_anti = $this->valor_anti;
   $unformatted_value_cta_banco = $this->cta_banco;

      $ch_seguro_hotel_val_str = str_replace("'", "", $ch_seguro_hotel_val_str);
      $tiene_grupo_val_str = str_replace("'", "", $tiene_grupo_val_str);
      $salida_mismo_dia_val_str = str_replace("'", "", $salida_mismo_dia_val_str);
      $ch_persona_adicional_val_str = str_replace("'", "", $ch_persona_adicional_val_str);
      $habit_principal_val_str = str_replace("'", "", $habit_principal_val_str);
   $ch_seguro_hotel_val_str = "";
   if (!empty($this->ch_seguro_hotel))
   {
       if (is_array($this->ch_seguro_hotel))
       {
           $Tmp_array = $this->ch_seguro_hotel;
       }
       else
       {
           $Tmp_array = explode(";", $this->ch_seguro_hotel);
       }
       $ch_seguro_hotel_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $ch_seguro_hotel_val_str)
          {
             $ch_seguro_hotel_val_str .= ", ";
          }
          $ch_seguro_hotel_val_str .= $Tmp_val_cmp;
       }
   }
   $tiene_grupo_val_str = "";
   if (!empty($this->tiene_grupo))
   {
       if (is_array($this->tiene_grupo))
       {
           $Tmp_array = $this->tiene_grupo;
       }
       else
       {
           $Tmp_array = explode(";", $this->tiene_grupo);
       }
       $tiene_grupo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $tiene_grupo_val_str)
          {
             $tiene_grupo_val_str .= ", ";
          }
          $tiene_grupo_val_str .= $Tmp_val_cmp;
       }
   }
   $salida_mismo_dia_val_str = "";
   if (!empty($this->salida_mismo_dia))
   {
       if (is_array($this->salida_mismo_dia))
       {
           $Tmp_array = $this->salida_mismo_dia;
       }
       else
       {
           $Tmp_array = explode(";", $this->salida_mismo_dia);
       }
       $salida_mismo_dia_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $salida_mismo_dia_val_str)
          {
             $salida_mismo_dia_val_str .= ", ";
          }
          $salida_mismo_dia_val_str .= $Tmp_val_cmp;
       }
   }
   $ch_persona_adicional_val_str = "''";
   if (!empty($this->ch_persona_adicional))
   {
       if (is_array($this->ch_persona_adicional))
       {
           $Tmp_array = $this->ch_persona_adicional;
       }
       else
       {
           $Tmp_array = explode(";", $this->ch_persona_adicional);
       }
       $ch_persona_adicional_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $ch_persona_adicional_val_str)
          {
             $ch_persona_adicional_val_str .= ", ";
          }
          $ch_persona_adicional_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $habit_principal_val_str = "''";
   if (!empty($this->habit_principal))
   {
       if (is_array($this->habit_principal))
       {
           $Tmp_array = $this->habit_principal;
       }
       else
       {
           $Tmp_array = explode(";", $this->habit_principal);
       }
       $habit_principal_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $habit_principal_val_str)
          {
             $habit_principal_val_str .= ", ";
          }
          $habit_principal_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT     idarticulo,     CONCAT(referencia_anter, ' - ', nombre)  FROM      articulo  WHERE FIND_IN_SET(idarticulo, (select tarifa_persona_adicional from hotel_config))";

   $this->cliente_id = $old_value_cliente_id;
   $this->cant_noches = $old_value_cant_noches;
   $this->cant_adultos = $old_value_cant_adultos;
   $this->cant_ninnos = $old_value_cant_ninnos;
   $this->ciudad_origen_id = $old_value_ciudad_origen_id;
   $this->pais_origen_id = $old_value_pais_origen_id;
   $this->ciudad_destino_id = $old_value_ciudad_destino_id;
   $this->pais_destino_id = $old_value_pais_destino_id;
   $this->cant_maletas = $old_value_cant_maletas;
   $this->noche_cantidad = $old_value_noche_cantidad;
   $this->consu_fecha = $old_value_consu_fecha;
   $this->cons_articulo = $old_value_cons_articulo;
   $this->cons_cantidad = $old_value_cons_cantidad;
   $this->fec_ing = $old_value_fec_ing;
   $this->valor_anti = $old_value_valor_anti;
   $this->cta_banco = $old_value_cta_banco;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_tarifa_persona_adic'][] = $rs->fields[0];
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
   $tarifa_persona_adic_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->tarifa_persona_adic_1))
          {
              foreach ($this->tarifa_persona_adic_1 as $tmp_tarifa_persona_adic)
              {
                  if (trim($tmp_tarifa_persona_adic) === trim($cadaselect[1])) { $tarifa_persona_adic_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->tarifa_persona_adic) === trim($cadaselect[1])) { $tarifa_persona_adic_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="tarifa_persona_adic" value="<?php echo $this->form_encode_input($tarifa_persona_adic) . "\">" . $tarifa_persona_adic_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_tarifa_persona_adic();
   $x = 0 ; 
   $tarifa_persona_adic_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->tarifa_persona_adic_1))
          {
              foreach ($this->tarifa_persona_adic_1 as $tmp_tarifa_persona_adic)
              {
                  if (trim($tmp_tarifa_persona_adic) === trim($cadaselect[1])) { $tarifa_persona_adic_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->tarifa_persona_adic) === trim($cadaselect[1])) { $tarifa_persona_adic_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($tarifa_persona_adic_look))
          {
              $tarifa_persona_adic_look = $this->tarifa_persona_adic;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_tarifa_persona_adic\" class=\"css_tarifa_persona_adic_line\" style=\"" .  $sStyleReadLab_tarifa_persona_adic . "\">" . $this->form_format_readonly("tarifa_persona_adic", $this->form_encode_input($tarifa_persona_adic_look)) . "</span><span id=\"id_read_off_tarifa_persona_adic\" class=\"css_read_off_tarifa_persona_adic" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_tarifa_persona_adic . "\">";
   echo " <span id=\"idAjaxSelect_tarifa_persona_adic\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_tarifa_persona_adic_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_tarifa_persona_adic\" name=\"tarifa_persona_adic\" size=\"1\" alt=\"{type: 'select', enterTab: true}\">" ; 
   echo "\r" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->tarifa_persona_adic) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->tarifa_persona_adic)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_tarifa_persona_adic_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_tarifa_persona_adic_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['cons_articulo']))
    {
        $this->nm_new_label['cons_articulo'] = "Artículo";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $cons_articulo = $this->cons_articulo;
   $sStyleHidden_cons_articulo = '';
   if (isset($this->nmgp_cmp_hidden['cons_articulo']) && $this->nmgp_cmp_hidden['cons_articulo'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['cons_articulo']);
       $sStyleHidden_cons_articulo = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_cons_articulo = 'display: none;';
   $sStyleReadInp_cons_articulo = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['cons_articulo']) && $this->nmgp_cmp_readonly['cons_articulo'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['cons_articulo']);
       $sStyleReadLab_cons_articulo = '';
       $sStyleReadInp_cons_articulo = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['cons_articulo']) && $this->nmgp_cmp_hidden['cons_articulo'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="cons_articulo" value="<?php echo $this->form_encode_input($cons_articulo) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_cons_articulo_line" id="hidden_field_data_cons_articulo" style="<?php echo $sStyleHidden_cons_articulo; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_cons_articulo_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_cons_articulo_label" style=""><span id="id_label_cons_articulo"><?php echo $this->nm_new_label['cons_articulo']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["cons_articulo"]) &&  $this->nmgp_cmp_readonly["cons_articulo"] == "on") { 

 ?>
<input type="hidden" name="cons_articulo" value="<?php echo $this->form_encode_input($cons_articulo) . "\">" . $cons_articulo . ""; ?>
<?php } else { ?>

<?php
$aRecData['cons_articulo'] = $this->cons_articulo;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_cons_articulo']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_cons_articulo'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_cons_articulo']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_cons_articulo'] = array(); 
    }

   $old_value_cliente_id = $this->cliente_id;
   $old_value_cant_noches = $this->cant_noches;
   $old_value_cant_adultos = $this->cant_adultos;
   $old_value_cant_ninnos = $this->cant_ninnos;
   $old_value_ciudad_origen_id = $this->ciudad_origen_id;
   $old_value_pais_origen_id = $this->pais_origen_id;
   $old_value_ciudad_destino_id = $this->ciudad_destino_id;
   $old_value_pais_destino_id = $this->pais_destino_id;
   $old_value_cant_maletas = $this->cant_maletas;
   $old_value_noche_cantidad = $this->noche_cantidad;
   $old_value_consu_fecha = $this->consu_fecha;
   $old_value_cons_articulo = $this->cons_articulo;
   $old_value_cons_cantidad = $this->cons_cantidad;
   $old_value_fec_ing = $this->fec_ing;
   $old_value_valor_anti = $this->valor_anti;
   $old_value_cta_banco = $this->cta_banco;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("cons_articulo");

   $unformatted_value_cliente_id = $this->cliente_id;
   $unformatted_value_cant_noches = $this->cant_noches;
   $unformatted_value_cant_adultos = $this->cant_adultos;
   $unformatted_value_cant_ninnos = $this->cant_ninnos;
   $unformatted_value_ciudad_origen_id = $this->ciudad_origen_id;
   $unformatted_value_pais_origen_id = $this->pais_origen_id;
   $unformatted_value_ciudad_destino_id = $this->ciudad_destino_id;
   $unformatted_value_pais_destino_id = $this->pais_destino_id;
   $unformatted_value_cant_maletas = $this->cant_maletas;
   $unformatted_value_noche_cantidad = $this->noche_cantidad;
   $unformatted_value_consu_fecha = $this->consu_fecha;
   $unformatted_value_cons_articulo = $this->cons_articulo;
   $unformatted_value_cons_cantidad = $this->cons_cantidad;
   $unformatted_value_fec_ing = $this->fec_ing;
   $unformatted_value_valor_anti = $this->valor_anti;
   $unformatted_value_cta_banco = $this->cta_banco;

   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT idarticulo, referencia_anter + ' - ' + nombre FROM articulo WHERE (centrocost=" . $_SESSION['usr_empresa'] . " and tipo_articulo IN (1, 3)) AND idarticulo = " . substr($this->Db->qstr($this->cons_articulo), 1, -1) . " ORDER BY referencia_anter, ' - ', nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT idarticulo, concat(referencia_anter, ' - ', nombre) FROM articulo WHERE (centrocost=" . $_SESSION['usr_empresa'] . " and tipo_articulo IN (1, 3)) AND idarticulo = " . substr($this->Db->qstr($this->cons_articulo), 1, -1) . " ORDER BY referencia_anter, ' - ', nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT idarticulo, referencia_anter&' - '&nombre FROM articulo WHERE (centrocost=" . $_SESSION['usr_empresa'] . " and tipo_articulo IN (1, 3)) AND idarticulo = " . substr($this->Db->qstr($this->cons_articulo), 1, -1) . " ORDER BY referencia_anter, ' - ', nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT idarticulo, referencia_anter||' - '||nombre FROM articulo WHERE (centrocost=" . $_SESSION['usr_empresa'] . " and tipo_articulo IN (1, 3)) AND idarticulo = " . substr($this->Db->qstr($this->cons_articulo), 1, -1) . " ORDER BY referencia_anter, ' - ', nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT idarticulo, referencia_anter + ' - ' + nombre FROM articulo WHERE (centrocost=" . $_SESSION['usr_empresa'] . " and tipo_articulo IN (1, 3)) AND idarticulo = " . substr($this->Db->qstr($this->cons_articulo), 1, -1) . " ORDER BY referencia_anter, ' - ', nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT idarticulo, referencia_anter||' - '||nombre FROM articulo WHERE (centrocost=" . $_SESSION['usr_empresa'] . " and tipo_articulo IN (1, 3)) AND idarticulo = " . substr($this->Db->qstr($this->cons_articulo), 1, -1) . " ORDER BY referencia_anter, ' - ', nombre";
   }
   else
   {
       $nm_comando = "SELECT idarticulo, referencia_anter||' - '||nombre FROM articulo WHERE (centrocost=" . $_SESSION['usr_empresa'] . " and tipo_articulo IN (1, 3)) AND idarticulo = " . substr($this->Db->qstr($this->cons_articulo), 1, -1) . " ORDER BY referencia_anter, ' - ', nombre";
   }

   $this->cliente_id = $old_value_cliente_id;
   $this->cant_noches = $old_value_cant_noches;
   $this->cant_adultos = $old_value_cant_adultos;
   $this->cant_ninnos = $old_value_cant_ninnos;
   $this->ciudad_origen_id = $old_value_ciudad_origen_id;
   $this->pais_origen_id = $old_value_pais_origen_id;
   $this->ciudad_destino_id = $old_value_ciudad_destino_id;
   $this->pais_destino_id = $old_value_pais_destino_id;
   $this->cant_maletas = $old_value_cant_maletas;
   $this->noche_cantidad = $old_value_noche_cantidad;
   $this->consu_fecha = $old_value_consu_fecha;
   $this->cons_articulo = $old_value_cons_articulo;
   $this->cons_cantidad = $old_value_cons_cantidad;
   $this->fec_ing = $old_value_fec_ing;
   $this->valor_anti = $old_value_valor_anti;
   $this->cta_banco = $old_value_cta_banco;

   if ('' != $this->cons_articulo && '' != $this->cons_articulo && '' != $this->cons_articulo && '' != $this->cons_articulo && '' != $this->cons_articulo && '' != $this->cons_articulo && '' != $this->cons_articulo)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_cons_articulo'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_cons_articulo])) ? $aLookup[0][$unformatted_value_cons_articulo] : $this->cons_articulo;
$cons_articulo_look = (isset($aLookup[0][$unformatted_value_cons_articulo])) ? $aLookup[0][$unformatted_value_cons_articulo] : $this->cons_articulo;
?>
<span id="id_read_on_cons_articulo" class="sc-ui-readonly-cons_articulo css_cons_articulo_line" style="<?php echo $sStyleReadLab_cons_articulo; ?>"><?php echo $this->form_format_readonly("cons_articulo", str_replace("<", "&lt;", $cons_articulo_look)); ?></span><span id="id_read_off_cons_articulo" class="css_read_off_cons_articulo<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_cons_articulo; ?>">
 <input class="sc-js-input scFormObjectOdd css_cons_articulo_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="display: none;" id="id_sc_field_cons_articulo" type=text name="cons_articulo" value="<?php echo $this->form_encode_input($cons_articulo) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=10"; } ?> style="display: none" alt="{datatype: 'integer', maxLength: 20, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['cons_articulo']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['cons_articulo']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['cons_articulo']['format_neg'] ? "'suffix'" : "'prefix'") ?>, enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php
$aRecData['cons_articulo'] = $this->cons_articulo;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_cons_articulo']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_cons_articulo'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_cons_articulo']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_cons_articulo'] = array(); 
    }

   $old_value_cliente_id = $this->cliente_id;
   $old_value_cant_noches = $this->cant_noches;
   $old_value_cant_adultos = $this->cant_adultos;
   $old_value_cant_ninnos = $this->cant_ninnos;
   $old_value_ciudad_origen_id = $this->ciudad_origen_id;
   $old_value_pais_origen_id = $this->pais_origen_id;
   $old_value_ciudad_destino_id = $this->ciudad_destino_id;
   $old_value_pais_destino_id = $this->pais_destino_id;
   $old_value_cant_maletas = $this->cant_maletas;
   $old_value_noche_cantidad = $this->noche_cantidad;
   $old_value_consu_fecha = $this->consu_fecha;
   $old_value_cons_articulo = $this->cons_articulo;
   $old_value_cons_cantidad = $this->cons_cantidad;
   $old_value_fec_ing = $this->fec_ing;
   $old_value_valor_anti = $this->valor_anti;
   $old_value_cta_banco = $this->cta_banco;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("cons_articulo");

   $unformatted_value_cliente_id = $this->cliente_id;
   $unformatted_value_cant_noches = $this->cant_noches;
   $unformatted_value_cant_adultos = $this->cant_adultos;
   $unformatted_value_cant_ninnos = $this->cant_ninnos;
   $unformatted_value_ciudad_origen_id = $this->ciudad_origen_id;
   $unformatted_value_pais_origen_id = $this->pais_origen_id;
   $unformatted_value_ciudad_destino_id = $this->ciudad_destino_id;
   $unformatted_value_pais_destino_id = $this->pais_destino_id;
   $unformatted_value_cant_maletas = $this->cant_maletas;
   $unformatted_value_noche_cantidad = $this->noche_cantidad;
   $unformatted_value_consu_fecha = $this->consu_fecha;
   $unformatted_value_cons_articulo = $this->cons_articulo;
   $unformatted_value_cons_cantidad = $this->cons_cantidad;
   $unformatted_value_fec_ing = $this->fec_ing;
   $unformatted_value_valor_anti = $this->valor_anti;
   $unformatted_value_cta_banco = $this->cta_banco;

   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT idarticulo, referencia_anter + ' - ' + nombre FROM articulo WHERE (centrocost=" . $_SESSION['usr_empresa'] . " and tipo_articulo IN (1, 3)) AND idarticulo = " . substr($this->Db->qstr($this->cons_articulo), 1, -1) . " ORDER BY referencia_anter, ' - ', nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT idarticulo, concat(referencia_anter, ' - ', nombre) FROM articulo WHERE (centrocost=" . $_SESSION['usr_empresa'] . " and tipo_articulo IN (1, 3)) AND idarticulo = " . substr($this->Db->qstr($this->cons_articulo), 1, -1) . " ORDER BY referencia_anter, ' - ', nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT idarticulo, referencia_anter&' - '&nombre FROM articulo WHERE (centrocost=" . $_SESSION['usr_empresa'] . " and tipo_articulo IN (1, 3)) AND idarticulo = " . substr($this->Db->qstr($this->cons_articulo), 1, -1) . " ORDER BY referencia_anter, ' - ', nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT idarticulo, referencia_anter||' - '||nombre FROM articulo WHERE (centrocost=" . $_SESSION['usr_empresa'] . " and tipo_articulo IN (1, 3)) AND idarticulo = " . substr($this->Db->qstr($this->cons_articulo), 1, -1) . " ORDER BY referencia_anter, ' - ', nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT idarticulo, referencia_anter + ' - ' + nombre FROM articulo WHERE (centrocost=" . $_SESSION['usr_empresa'] . " and tipo_articulo IN (1, 3)) AND idarticulo = " . substr($this->Db->qstr($this->cons_articulo), 1, -1) . " ORDER BY referencia_anter, ' - ', nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT idarticulo, referencia_anter||' - '||nombre FROM articulo WHERE (centrocost=" . $_SESSION['usr_empresa'] . " and tipo_articulo IN (1, 3)) AND idarticulo = " . substr($this->Db->qstr($this->cons_articulo), 1, -1) . " ORDER BY referencia_anter, ' - ', nombre";
   }
   else
   {
       $nm_comando = "SELECT idarticulo, referencia_anter||' - '||nombre FROM articulo WHERE (centrocost=" . $_SESSION['usr_empresa'] . " and tipo_articulo IN (1, 3)) AND idarticulo = " . substr($this->Db->qstr($this->cons_articulo), 1, -1) . " ORDER BY referencia_anter, ' - ', nombre";
   }

   $this->cliente_id = $old_value_cliente_id;
   $this->cant_noches = $old_value_cant_noches;
   $this->cant_adultos = $old_value_cant_adultos;
   $this->cant_ninnos = $old_value_cant_ninnos;
   $this->ciudad_origen_id = $old_value_ciudad_origen_id;
   $this->pais_origen_id = $old_value_pais_origen_id;
   $this->ciudad_destino_id = $old_value_ciudad_destino_id;
   $this->pais_destino_id = $old_value_pais_destino_id;
   $this->cant_maletas = $old_value_cant_maletas;
   $this->noche_cantidad = $old_value_noche_cantidad;
   $this->consu_fecha = $old_value_consu_fecha;
   $this->cons_articulo = $old_value_cons_articulo;
   $this->cons_cantidad = $old_value_cons_cantidad;
   $this->fec_ing = $old_value_fec_ing;
   $this->valor_anti = $old_value_valor_anti;
   $this->cta_banco = $old_value_cta_banco;

   if ('' != $this->cons_articulo && '' != $this->cons_articulo && '' != $this->cons_articulo && '' != $this->cons_articulo && '' != $this->cons_articulo && '' != $this->cons_articulo && '' != $this->cons_articulo)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_cons_articulo'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_cons_articulo])) ? $aLookup[0][$unformatted_value_cons_articulo] : '';
$cons_articulo_look = (isset($aLookup[0][$unformatted_value_cons_articulo])) ? $aLookup[0][$unformatted_value_cons_articulo] : '';
?>
<select id="id_ac_cons_articulo" class="scFormObjectOdd sc-ui-autocomp-cons_articulo css_cons_articulo_obj sc-js-input"><?php if ('' != $unformatted_value_cons_articulo) { ?><option value="<?php echo $unformatted_value_cons_articulo ?>" selected><?php echo $sAutocompValue ?></option><?php } ?></select></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_cons_articulo_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_cons_articulo_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['cons_cantidad']))
    {
        $this->nm_new_label['cons_cantidad'] = "Cantidad";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $cons_cantidad = $this->cons_cantidad;
   $sStyleHidden_cons_cantidad = '';
   if (isset($this->nmgp_cmp_hidden['cons_cantidad']) && $this->nmgp_cmp_hidden['cons_cantidad'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['cons_cantidad']);
       $sStyleHidden_cons_cantidad = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_cons_cantidad = 'display: none;';
   $sStyleReadInp_cons_cantidad = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['cons_cantidad']) && $this->nmgp_cmp_readonly['cons_cantidad'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['cons_cantidad']);
       $sStyleReadLab_cons_cantidad = '';
       $sStyleReadInp_cons_cantidad = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['cons_cantidad']) && $this->nmgp_cmp_hidden['cons_cantidad'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="cons_cantidad" value="<?php echo $this->form_encode_input($cons_cantidad) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_cons_cantidad_line" id="hidden_field_data_cons_cantidad" style="<?php echo $sStyleHidden_cons_cantidad; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_cons_cantidad_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_cons_cantidad_label" style=""><span id="id_label_cons_cantidad"><?php echo $this->nm_new_label['cons_cantidad']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["cons_cantidad"]) &&  $this->nmgp_cmp_readonly["cons_cantidad"] == "on") { 

 ?>
<input type="hidden" name="cons_cantidad" value="<?php echo $this->form_encode_input($cons_cantidad) . "\">" . $cons_cantidad . ""; ?>
<?php } else { ?>
<span id="id_read_on_cons_cantidad" class="sc-ui-readonly-cons_cantidad css_cons_cantidad_line" style="<?php echo $sStyleReadLab_cons_cantidad; ?>"><?php echo $this->form_format_readonly("cons_cantidad", $this->form_encode_input($this->cons_cantidad)); ?></span><span id="id_read_off_cons_cantidad" class="css_read_off_cons_cantidad<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_cons_cantidad; ?>">
 <input class="sc-js-input scFormObjectOdd css_cons_cantidad_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_cons_cantidad" type=text name="cons_cantidad" value="<?php echo $this->form_encode_input($cons_cantidad) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=10"; } ?> alt="{datatype: 'integer', maxLength: 20, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['cons_cantidad']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['cons_cantidad']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['cons_cantidad']['format_neg'] ? "'suffix'" : "'prefix'") ?>, enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_cons_cantidad_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_cons_cantidad_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['boton_insertar_cons']))
    {
        $this->nm_new_label['boton_insertar_cons'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $boton_insertar_cons = $this->boton_insertar_cons;
   $sStyleHidden_boton_insertar_cons = '';
   if (isset($this->nmgp_cmp_hidden['boton_insertar_cons']) && $this->nmgp_cmp_hidden['boton_insertar_cons'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['boton_insertar_cons']);
       $sStyleHidden_boton_insertar_cons = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_boton_insertar_cons = 'display: none;';
   $sStyleReadInp_boton_insertar_cons = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['boton_insertar_cons']) && $this->nmgp_cmp_readonly['boton_insertar_cons'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['boton_insertar_cons']);
       $sStyleReadLab_boton_insertar_cons = '';
       $sStyleReadInp_boton_insertar_cons = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['boton_insertar_cons']) && $this->nmgp_cmp_hidden['boton_insertar_cons'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="boton_insertar_cons" value="<?php echo $this->form_encode_input($boton_insertar_cons) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_boton_insertar_cons_line" id="hidden_field_data_boton_insertar_cons" style="<?php echo $sStyleHidden_boton_insertar_cons; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_boton_insertar_cons_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_boton_insertar_cons_label" style=""><span id="id_label_boton_insertar_cons"><?php echo $this->nm_new_label['boton_insertar_cons']; ?></span></span><br><span id="id_ajax_label_boton_insertar_cons"><?php echo $boton_insertar_cons?></span>
<input type="hidden" name="boton_insertar_cons" value="<?php echo $this->form_encode_input($boton_insertar_cons); ?>">
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_boton_insertar_cons_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_boton_insertar_cons_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_boton_insertar_cons_dumb = ('' == $sStyleHidden_boton_insertar_cons) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_boton_insertar_cons_dumb" style="<?php echo $sStyleHidden_boton_insertar_cons_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_10"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_10"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_10" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;">   <tr>


    <TD colspan="1" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf10\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_col . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;\" class=\"scFormBlockAlign\">"; } ?>CONSUMOS DETALLADOS<?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "</td></tr></table>"; } ?></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['total_consumo']))
    {
        $this->nm_new_label['total_consumo'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $total_consumo = $this->total_consumo;
   $sStyleHidden_total_consumo = '';
   if (isset($this->nmgp_cmp_hidden['total_consumo']) && $this->nmgp_cmp_hidden['total_consumo'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['total_consumo']);
       $sStyleHidden_total_consumo = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_total_consumo = 'display: none;';
   $sStyleReadInp_total_consumo = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['total_consumo']) && $this->nmgp_cmp_readonly['total_consumo'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['total_consumo']);
       $sStyleReadLab_total_consumo = '';
       $sStyleReadInp_total_consumo = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['total_consumo']) && $this->nmgp_cmp_hidden['total_consumo'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="total_consumo" value="<?php echo $this->form_encode_input($total_consumo) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_total_consumo_line" id="hidden_field_data_total_consumo" style="<?php echo $sStyleHidden_total_consumo; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%;float:right"><tr><td  class="scFormDataFontOdd css_total_consumo_line" style="vertical-align: top;padding: 0px"><span id="id_ajax_label_total_consumo"><?php echo $total_consumo?></span>
<input type="hidden" name="total_consumo" value="<?php echo $this->form_encode_input($total_consumo); ?>">
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_total_consumo_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_total_consumo_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['total_consumo_facturado']))
    {
        $this->nm_new_label['total_consumo_facturado'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $total_consumo_facturado = $this->total_consumo_facturado;
   $sStyleHidden_total_consumo_facturado = '';
   if (isset($this->nmgp_cmp_hidden['total_consumo_facturado']) && $this->nmgp_cmp_hidden['total_consumo_facturado'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['total_consumo_facturado']);
       $sStyleHidden_total_consumo_facturado = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_total_consumo_facturado = 'display: none;';
   $sStyleReadInp_total_consumo_facturado = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['total_consumo_facturado']) && $this->nmgp_cmp_readonly['total_consumo_facturado'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['total_consumo_facturado']);
       $sStyleReadLab_total_consumo_facturado = '';
       $sStyleReadInp_total_consumo_facturado = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['total_consumo_facturado']) && $this->nmgp_cmp_hidden['total_consumo_facturado'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="total_consumo_facturado" value="<?php echo $this->form_encode_input($total_consumo_facturado) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_total_consumo_facturado_line" id="hidden_field_data_total_consumo_facturado" style="<?php echo $sStyleHidden_total_consumo_facturado; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%;float:right"><tr><td  class="scFormDataFontOdd css_total_consumo_facturado_line" style="vertical-align: top;padding: 0px"><span id="id_ajax_label_total_consumo_facturado"><?php echo $total_consumo_facturado?></span>
<input type="hidden" name="total_consumo_facturado" value="<?php echo $this->form_encode_input($total_consumo_facturado); ?>">
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_total_consumo_facturado_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_total_consumo_facturado_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['total_consumo_pendiente']))
    {
        $this->nm_new_label['total_consumo_pendiente'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $total_consumo_pendiente = $this->total_consumo_pendiente;
   $sStyleHidden_total_consumo_pendiente = '';
   if (isset($this->nmgp_cmp_hidden['total_consumo_pendiente']) && $this->nmgp_cmp_hidden['total_consumo_pendiente'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['total_consumo_pendiente']);
       $sStyleHidden_total_consumo_pendiente = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_total_consumo_pendiente = 'display: none;';
   $sStyleReadInp_total_consumo_pendiente = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['total_consumo_pendiente']) && $this->nmgp_cmp_readonly['total_consumo_pendiente'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['total_consumo_pendiente']);
       $sStyleReadLab_total_consumo_pendiente = '';
       $sStyleReadInp_total_consumo_pendiente = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['total_consumo_pendiente']) && $this->nmgp_cmp_hidden['total_consumo_pendiente'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="total_consumo_pendiente" value="<?php echo $this->form_encode_input($total_consumo_pendiente) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_total_consumo_pendiente_line" id="hidden_field_data_total_consumo_pendiente" style="<?php echo $sStyleHidden_total_consumo_pendiente; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%;float:right"><tr><td  class="scFormDataFontOdd css_total_consumo_pendiente_line" style="vertical-align: top;padding: 0px"><span id="id_ajax_label_total_consumo_pendiente"><?php echo $total_consumo_pendiente?></span>
<input type="hidden" name="total_consumo_pendiente" value="<?php echo $this->form_encode_input($total_consumo_pendiente); ?>">
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_total_consumo_pendiente_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_total_consumo_pendiente_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['dt_consumos']))
    {
        $this->nm_new_label['dt_consumos'] = "dt_consumos";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $dt_consumos = $this->dt_consumos;
   $sStyleHidden_dt_consumos = '';
   if (isset($this->nmgp_cmp_hidden['dt_consumos']) && $this->nmgp_cmp_hidden['dt_consumos'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['dt_consumos']);
       $sStyleHidden_dt_consumos = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_dt_consumos = 'display: none;';
   $sStyleReadInp_dt_consumos = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['dt_consumos']) && $this->nmgp_cmp_readonly['dt_consumos'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['dt_consumos']);
       $sStyleReadLab_dt_consumos = '';
       $sStyleReadInp_dt_consumos = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['dt_consumos']) && $this->nmgp_cmp_hidden['dt_consumos'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="dt_consumos" value="<?php echo $this->form_encode_input($dt_consumos) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_dt_consumos_line" id="hidden_field_data_dt_consumos" style="<?php echo $sStyleHidden_dt_consumos; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td width="100%" class="scFormDataFontOdd css_dt_consumos_line" style="vertical-align: top;padding: 0px">
<?php
 if (isset($_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_dt_consumos'] ]) && '' != $_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_dt_consumos'] ]) {
     $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['form_hotel_consumos_mob_script_case_init'] = $_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_dt_consumos'] ];
 }
 else {
     $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['form_hotel_consumos_mob_script_case_init'] = $this->Ini->sc_page;
 }
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['form_hotel_consumos_mob_script_case_init'] ]['form_hotel_consumos_mob']['embutida_proc']  = false;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['form_hotel_consumos_mob_script_case_init'] ]['form_hotel_consumos_mob']['embutida_form']  = true;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['form_hotel_consumos_mob_script_case_init'] ]['form_hotel_consumos_mob']['embutida_call']  = true;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['form_hotel_consumos_mob_script_case_init'] ]['form_hotel_consumos_mob']['embutida_multi'] = false;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['form_hotel_consumos_mob_script_case_init'] ]['form_hotel_consumos_mob']['embutida_liga_form_insert'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['form_hotel_consumos_mob_script_case_init'] ]['form_hotel_consumos_mob']['embutida_liga_form_update'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['form_hotel_consumos_mob_script_case_init'] ]['form_hotel_consumos_mob']['embutida_liga_form_delete'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['form_hotel_consumos_mob_script_case_init'] ]['form_hotel_consumos_mob']['embutida_liga_form_btn_nav'] = 'off';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['form_hotel_consumos_mob_script_case_init'] ]['form_hotel_consumos_mob']['embutida_liga_grid_edit'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['form_hotel_consumos_mob_script_case_init'] ]['form_hotel_consumos_mob']['embutida_liga_grid_edit_link'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['form_hotel_consumos_mob_script_case_init'] ]['form_hotel_consumos_mob']['embutida_liga_qtd_reg'] = '25';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['form_hotel_consumos_mob_script_case_init'] ]['form_hotel_consumos_mob']['embutida_liga_tp_pag'] = 'parcial';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['form_hotel_consumos_mob_script_case_init'] ]['form_hotel_consumos_mob']['embutida_parms'] = "NM_btn_insert*scinS*scoutNM_btn_update*scinS*scoutNM_btn_delete*scinS*scoutNM_btn_navega*scinN*scout";
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['form_hotel_consumos_mob_script_case_init'] ]['form_hotel_consumos_mob']['foreign_key']['checkin_id'] = $this->nmgp_dados_form['id'];
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['form_hotel_consumos_mob_script_case_init'] ]['form_hotel_consumos_mob']['where_filter'] = "checkin_id = " . $this->nmgp_dados_form['id'] . "";
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['form_hotel_consumos_mob_script_case_init'] ]['form_hotel_consumos_mob']['where_detal']  = "checkin_id = " . $this->nmgp_dados_form['id'] . "";
 if ($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['form_hotel_consumos_mob_script_case_init'] ]['form_hotel_checkin_mob']['total'] < 0)
 {
     $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['form_hotel_consumos_mob_script_case_init'] ]['form_hotel_consumos_mob']['where_filter'] = "1 <> 1";
 }
 $sDetailSrc = ('novo' == $this->nmgp_opcao) ? 'form_hotel_checkin_mob_empty.htm' : $this->Ini->link_form_hotel_consumos_mob_edit . '?script_case_init=' . $this->form_encode_input($this->Ini->sc_page) . '&script_case_detail=Y&sc_ifr_height=500px';
 foreach ($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['form_hotel_consumos_mob_script_case_init'] ]['form_hotel_consumos_mob'] as $i => $v)
 {
     $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['form_hotel_consumos_mob_script_case_init'] ]['form_hotel_consumos'][$i] = $v;
 }
if (isset($this->Ini->sc_lig_target['C_@scinf_dt_consumos']) && 'nmsc_iframe_liga_form_hotel_consumos_mob' != $this->Ini->sc_lig_target['C_@scinf_dt_consumos'])
{
    if ('novo' != $this->nmgp_opcao)
    {
        $sDetailSrc .= '&under_dashboard=1&dashboard_app=' . $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['dashboard_info']['dashboard_app'] . '&own_widget=' . $this->Ini->sc_lig_target['C_@scinf_dt_consumos'] . '&parent_widget=' . $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['dashboard_info']['own_widget'];
        $sDetailSrc  = $this->addUrlParam($sDetailSrc, 'script_case_init', $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['form_hotel_consumos_mob_script_case_init']);
    }
?>
<script type="text/javascript">
$(function() {
    scOpenMasterDetail("<?php echo $this->Ini->sc_lig_target['C_@scinf_dt_consumos'] ?>", "<?php echo $sDetailSrc; ?>");
});
</script>
<?php
}
else
{
?>
<iframe border="0" id="nmsc_iframe_liga_form_hotel_consumos_mob"  marginWidth="0" marginHeight="0" frameborder="0" valign="top" height="500px" width="100%" name="nmsc_iframe_liga_form_hotel_consumos_mob"  scrolling="auto" src="<?php echo $sDetailSrc; ?>"></iframe>
<?php
}
?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_dt_consumos_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_dt_consumos_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






   </tr>
</TABLE></div><!-- bloco_f -->
   </td></tr></table>
   </div>
