<div id="form_hotel_checkin_mob_form1" style='<?php echo ($this->tabCssClass["form_hotel_checkin_mob_form1"]['class'] == 'scTabInactive' ? 'display: none; width: 1px; height: 0px; overflow: scroll' : ''); ?>'>
<?php $sc_hidden_no = 1; $sc_hidden_yes = 0; ?>
   <a name="bloco_0"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_5"><!-- bloco_c -->
<?php
?>
<TABLE align="center" id="hidden_bloco_5" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;"><?php
           if ('novo' != $this->nmgp_opcao && !isset($this->nmgp_cmp_readonly['serial']))
           {
               $this->nmgp_cmp_readonly['serial'] = 'on';
           }
?>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['accion_habit']))
   {
       $this->nm_new_label['accion_habit'] = "ACCIÓN A REALIZAR";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $accion_habit = $this->accion_habit;
   $sStyleHidden_accion_habit = '';
   if (isset($this->nmgp_cmp_hidden['accion_habit']) && $this->nmgp_cmp_hidden['accion_habit'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['accion_habit']);
       $sStyleHidden_accion_habit = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_accion_habit = 'display: none;';
   $sStyleReadInp_accion_habit = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['accion_habit']) && $this->nmgp_cmp_readonly['accion_habit'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['accion_habit']);
       $sStyleReadLab_accion_habit = '';
       $sStyleReadInp_accion_habit = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['accion_habit']) && $this->nmgp_cmp_hidden['accion_habit'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="accion_habit" value="<?php echo $this->form_encode_input($this->accion_habit) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_accion_habit_line" id="hidden_field_data_accion_habit" style="<?php echo $sStyleHidden_accion_habit; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_accion_habit_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_accion_habit_label" style=""><span id="id_label_accion_habit"><?php echo $this->nm_new_label['accion_habit']; ?></span><span class="scFormPopupBubble" style="display: inline-block"><span class="scFormPopupTrigger"><?php echo nmButtonOutput($this->arr_buttons, "bfieldhelp", "return false;", "return false;", "", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
</span><table class="scFormPopup"><tbody><?php
if (isset($_SESSION['scriptcase']['reg_conf']['html_dir']) && $_SESSION['scriptcase']['reg_conf']['html_dir'] == " DIR='RTL'") {
?>
<tr><td class="scFormPopupTopRight scFormPopupCorner"></td><td class="scFormPopupTop"></td><td class="scFormPopupTopLeft scFormPopupCorner"></td></tr><tr><td class="scFormPopupRight"></td><td class="scFormPopupContent">AGREGAR HABITACIÓN: Agregar una nueva <br />
habitación al GRUPO.<br />
<br />
FRACCIONAR NOCHES: Se usa para poder <br />
facturar una cantidad de noches determinada<br />
(Además se puede elegir una tarifa <br />
diferente para la fracción).</td><td class="scFormPopupLeft"></td></tr><tr><td class="scFormPopupBottomRight scFormPopupCorner"></td><td class="scFormPopupBottom"><img src="<?php echo $this->Ini->path_icones . '/' . $this->Ini->Bubble_tail; ?>" /></td><td class="scFormPopupBottomLeft scFormPopupCorner"></td></tr><?php
} else {
?>
<tr><td class="scFormPopupTopLeft scFormPopupCorner"></td><td class="scFormPopupTop"></td><td class="scFormPopupTopRight scFormPopupCorner"></td></tr><tr><td class="scFormPopupLeft"></td><td class="scFormPopupContent">AGREGAR HABITACIÓN: Agregar una nueva <br />
habitación al GRUPO.<br />
<br />
FRACCIONAR NOCHES: Se usa para poder <br />
facturar una cantidad de noches determinada<br />
(Además se puede elegir una tarifa <br />
diferente para la fracción).</td><td class="scFormPopupRight"></td></tr><tr><td class="scFormPopupBottomLeft scFormPopupCorner"></td><td class="scFormPopupBottom"><img src="<?php echo $this->Ini->path_icones . '/' . $this->Ini->Bubble_tail; ?>" /></td><td class="scFormPopupBottomRight scFormPopupCorner"></td></tr><?php
}
?>
</tbody></table></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["accion_habit"]) &&  $this->nmgp_cmp_readonly["accion_habit"] == "on") { 

$accion_habit_look = "";
 if ($this->accion_habit == "1") { $accion_habit_look .= "AGREGAR HABITACIÓN" ;} 
 if ($this->accion_habit == "2") { $accion_habit_look .= "FRACCIONAR NOCHES" ;} 
 if (empty($accion_habit_look)) { $accion_habit_look = $this->accion_habit; }
?>
<input type="hidden" name="accion_habit" value="<?php echo $this->form_encode_input($accion_habit) . "\">" . $accion_habit_look . ""; ?>
<?php } else { ?>
<?php

$accion_habit_look = "";
 if ($this->accion_habit == "1") { $accion_habit_look .= "AGREGAR HABITACIÓN" ;} 
 if ($this->accion_habit == "2") { $accion_habit_look .= "FRACCIONAR NOCHES" ;} 
 if (empty($accion_habit_look)) { $accion_habit_look = $this->accion_habit; }
?>
<span id="id_read_on_accion_habit" class="css_accion_habit_line"  style="<?php echo $sStyleReadLab_accion_habit; ?>"><?php echo $this->form_format_readonly("accion_habit", $this->form_encode_input($accion_habit_look)); ?></span><span id="id_read_off_accion_habit" class="css_read_off_accion_habit<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap; <?php echo $sStyleReadInp_accion_habit; ?>">
 <span id="idAjaxSelect_accion_habit" class="<?php echo $this->classes_100perc_fields['span_select'] ?>"><select class="sc-js-input scFormObjectOdd css_accion_habit_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_accion_habit" name="accion_habit" size="1" alt="{type: 'select', enterTab: true}">
 <option  value="1" <?php  if ($this->accion_habit == "1") { echo " selected" ;} ?><?php  if (empty($this->accion_habit)) { echo " selected" ;} ?>>AGREGAR HABITACIÓN</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_accion_habit'][] = '1'; ?>
 <option  value="2" <?php  if ($this->accion_habit == "2") { echo " selected" ;} ?>>FRACCIONAR NOCHES</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_accion_habit'][] = '2'; ?>
 </select></span>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_accion_habit_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_accion_habit_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['cons_serv']))
   {
       $this->nm_new_label['cons_serv'] = "TARIFA DE HABITACIÓN";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $cons_serv = $this->cons_serv;
   $sStyleHidden_cons_serv = '';
   if (isset($this->nmgp_cmp_hidden['cons_serv']) && $this->nmgp_cmp_hidden['cons_serv'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['cons_serv']);
       $sStyleHidden_cons_serv = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_cons_serv = 'display: none;';
   $sStyleReadInp_cons_serv = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['cons_serv']) && $this->nmgp_cmp_readonly['cons_serv'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['cons_serv']);
       $sStyleReadLab_cons_serv = '';
       $sStyleReadInp_cons_serv = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['cons_serv']) && $this->nmgp_cmp_hidden['cons_serv'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="cons_serv" value="<?php echo $this->form_encode_input($this->cons_serv) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_cons_serv_line" id="hidden_field_data_cons_serv" style="<?php echo $sStyleHidden_cons_serv; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_cons_serv_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_cons_serv_label" style=""><span id="id_label_cons_serv"><?php echo $this->nm_new_label['cons_serv']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["cons_serv"]) &&  $this->nmgp_cmp_readonly["cons_serv"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_cons_serv']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_cons_serv'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_cons_serv']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_cons_serv'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_cons_serv']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_cons_serv'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_cons_serv']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_cons_serv'] = array(); 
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
   $nm_comando = "SELECT idarticulo, CONCAT(referencia_anter, ' - ', nombre) FROM articulo where FIND_IN_SET(idarticulo, (select tarifas_habitaciones from hotel_config))";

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_cons_serv'][] = $rs->fields[0];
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
   $cons_serv_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->cons_serv_1))
          {
              foreach ($this->cons_serv_1 as $tmp_cons_serv)
              {
                  if (trim($tmp_cons_serv) === trim($cadaselect[1])) { $cons_serv_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->cons_serv) === trim($cadaselect[1])) { $cons_serv_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="cons_serv" value="<?php echo $this->form_encode_input($cons_serv) . "\">" . $cons_serv_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_cons_serv();
   $x = 0 ; 
   $cons_serv_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->cons_serv_1))
          {
              foreach ($this->cons_serv_1 as $tmp_cons_serv)
              {
                  if (trim($tmp_cons_serv) === trim($cadaselect[1])) { $cons_serv_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->cons_serv) === trim($cadaselect[1])) { $cons_serv_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($cons_serv_look))
          {
              $cons_serv_look = $this->cons_serv;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_cons_serv\" class=\"css_cons_serv_line\" style=\"" .  $sStyleReadLab_cons_serv . "\">" . $this->form_format_readonly("cons_serv", $this->form_encode_input($cons_serv_look)) . "</span><span id=\"id_read_off_cons_serv\" class=\"css_read_off_cons_serv" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_cons_serv . "\">";
   echo " <span id=\"idAjaxSelect_cons_serv\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_cons_serv_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_cons_serv\" name=\"cons_serv\" size=\"1\" alt=\"{type: 'select', enterTab: true}\">" ; 
   echo "\r" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->cons_serv) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->cons_serv)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_cons_serv_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_cons_serv_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['habitaciones']))
   {
       $this->nm_new_label['habitaciones'] = "HABITACIÓN / AMBIENTE";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $habitaciones = $this->habitaciones;
   $sStyleHidden_habitaciones = '';
   if (isset($this->nmgp_cmp_hidden['habitaciones']) && $this->nmgp_cmp_hidden['habitaciones'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['habitaciones']);
       $sStyleHidden_habitaciones = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_habitaciones = 'display: none;';
   $sStyleReadInp_habitaciones = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['habitaciones']) && $this->nmgp_cmp_readonly['habitaciones'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['habitaciones']);
       $sStyleReadLab_habitaciones = '';
       $sStyleReadInp_habitaciones = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['habitaciones']) && $this->nmgp_cmp_hidden['habitaciones'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="habitaciones" value="<?php echo $this->form_encode_input($this->habitaciones) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_habitaciones_line" id="hidden_field_data_habitaciones" style="<?php echo $sStyleHidden_habitaciones; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_habitaciones_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_habitaciones_label" style=""><span id="id_label_habitaciones"><?php echo $this->nm_new_label['habitaciones']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["habitaciones"]) &&  $this->nmgp_cmp_readonly["habitaciones"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_habitaciones']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_habitaciones'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_habitaciones']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_habitaciones'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_habitaciones']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_habitaciones'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_habitaciones']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_habitaciones'] = array(); 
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

   $nm_comando = "SELECT id, titulo FROM      (SELECT  	hh.id as id, 	CONCAT(hh.codigo, ' - ', hh.descripcion) as titulo, 	CONCAT(             (COALESCE((SELECT hr.estado as est  	    FROM hotel_reservas hr  	    WHERE                  hr.estado = 1 AND hh.id IN (SELECT habitacion_id FROM hotel_reserva_habitaciones WHERE reserva_id = hr.id) AND 		((hr.fecha_ingreso BETWEEN '" . $_SESSION['f_ingreso_ch'] . " 15:00:00' AND '" . $_SESSION['f_salida_ch'] . " 14:59:59') OR 		(hr.fecha_salida BETWEEN '" . $_SESSION['f_ingreso_ch'] . " 15:00:00' AND '" . $_SESSION['f_salida_ch'] . " 14:59:59') OR 		(('" . $_SESSION['f_ingreso_ch'] . " 15:00:00' >= hr.fecha_ingreso) AND  		('" . $_SESSION['f_salida_ch'] . " 14:59:59' <= hr.fecha_salida))) ORDER BY hr.id DESC LIMIT 1), 0)), 	    (COALESCE((SELECT hc.estado as estado_checkin  	    FROM hotel_checkin hc  	    WHERE  	        hc.estado = 1 AND hh.id IN (SELECT habitacion_id FROM hotel_chekin_habitaciones WHERE chekin_id = hc.id) AND  		((hc.fecha_entrada BETWEEN '" . $_SESSION['f_ingreso_ch'] . " 14:59:59' AND '" . $_SESSION['f_salida_ch'] . " 14:59:59') OR 		(hc.fecha_salida BETWEEN '" . $_SESSION['f_ingreso_ch'] . " 14:59:59' AND '" . $_SESSION['f_salida_ch'] . " 14:59:59') OR 		(('" . $_SESSION['f_ingreso_ch'] . " 14:59:59' >= hc.fecha_entrada) AND  		('" . $_SESSION['f_salida_ch'] . " 14:59:59' <= hc.fecha_salida))) ORDER BY hc.id DESC LIMIT 1), 0))) AS estado     FROM  	hotel_habitaciones hh     WHERE         hh.desactivada = 0 AND hh.centro_costo = '" . $_SESSION['usr_centrocostos'] . "'  AND hh.estado = 0 " . $_SESSION['hab_id'] . " ORDER BY hh.es_ambiente ASC, hh.codigo) AS habitaciones WHERE estado in (30, 22, 00, 02)";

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_habitaciones'][] = $rs->fields[0];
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
   $habitaciones_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->habitaciones_1))
          {
              foreach ($this->habitaciones_1 as $tmp_habitaciones)
              {
                  if (trim($tmp_habitaciones) === trim($cadaselect[1])) { $habitaciones_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->habitaciones) === trim($cadaselect[1])) { $habitaciones_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="habitaciones" value="<?php echo $this->form_encode_input($habitaciones) . "\">" . $habitaciones_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_habitaciones();
   $x = 0 ; 
   $habitaciones_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->habitaciones_1))
          {
              foreach ($this->habitaciones_1 as $tmp_habitaciones)
              {
                  if (trim($tmp_habitaciones) === trim($cadaselect[1])) { $habitaciones_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->habitaciones) === trim($cadaselect[1])) { $habitaciones_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($habitaciones_look))
          {
              $habitaciones_look = $this->habitaciones;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_habitaciones\" class=\"css_habitaciones_line\" style=\"" .  $sStyleReadLab_habitaciones . "\">" . $this->form_format_readonly("habitaciones", $this->form_encode_input($habitaciones_look)) . "</span><span id=\"id_read_off_habitaciones\" class=\"css_read_off_habitaciones" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_habitaciones . "\">";
   echo " <span id=\"idAjaxSelect_habitaciones\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_habitaciones_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_habitaciones\" name=\"habitaciones\" size=\"1\" alt=\"{type: 'select', enterTab: true}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_habitaciones'][] = '0'; 
   echo "  <option value=\"0\">" . str_replace("<", "&lt;","Elija una opción") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->habitaciones) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->habitaciones)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_habitaciones_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_habitaciones_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['habit_principal']))
   {
       $this->nm_new_label['habit_principal'] = "¿ES PRINCIPAL?";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $habit_principal = $this->habit_principal;
   $sStyleHidden_habit_principal = '';
   if (isset($this->nmgp_cmp_hidden['habit_principal']) && $this->nmgp_cmp_hidden['habit_principal'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['habit_principal']);
       $sStyleHidden_habit_principal = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_habit_principal = 'display: none;';
   $sStyleReadInp_habit_principal = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['habit_principal']) && $this->nmgp_cmp_readonly['habit_principal'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['habit_principal']);
       $sStyleReadLab_habit_principal = '';
       $sStyleReadInp_habit_principal = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['habit_principal']) && $this->nmgp_cmp_hidden['habit_principal'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="habit_principal" value="<?php echo $this->form_encode_input($this->habit_principal) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php 
  if ($this->nmgp_opcao != "recarga") 
  {
      $this->habit_principal_1 = explode(";", trim($this->habit_principal));
  } 
  else
  {
      if (empty($this->habit_principal))
      {
          $this->habit_principal_1= array(); 
          $this->habit_principal= "";
      } 
      else
      {
          $this->habit_principal_1= $this->habit_principal; 
          $this->habit_principal= ""; 
          foreach ($this->habit_principal_1 as $cada_habit_principal)
          {
             if (!empty($habit_principal))
             {
                 $this->habit_principal.= ";"; 
             } 
             $this->habit_principal.= $cada_habit_principal; 
          } 
      } 
  } 
?> 

    <TD class="scFormDataOdd css_habit_principal_line" id="hidden_field_data_habit_principal" style="<?php echo $sStyleHidden_habit_principal; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_habit_principal_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_habit_principal_label" style=""><span id="id_label_habit_principal"><?php echo $this->nm_new_label['habit_principal']; ?></span><span class="scFormPopupBubble" style="display: inline-block"><span class="scFormPopupTrigger"><?php echo nmButtonOutput($this->arr_buttons, "bfieldhelp", "return false;", "return false;", "", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
</span><table class="scFormPopup"><tbody><?php
if (isset($_SESSION['scriptcase']['reg_conf']['html_dir']) && $_SESSION['scriptcase']['reg_conf']['html_dir'] == " DIR='RTL'") {
?>
<tr><td class="scFormPopupTopRight scFormPopupCorner"></td><td class="scFormPopupTop"></td><td class="scFormPopupTopLeft scFormPopupCorner"></td></tr><tr><td class="scFormPopupRight"></td><td class="scFormPopupContent">En el registro debe haber una habitación principal para el cargo de consumos.</td><td class="scFormPopupLeft"></td></tr><tr><td class="scFormPopupBottomRight scFormPopupCorner"></td><td class="scFormPopupBottom"><img src="<?php echo $this->Ini->path_icones . '/' . $this->Ini->Bubble_tail; ?>" /></td><td class="scFormPopupBottomLeft scFormPopupCorner"></td></tr><?php
} else {
?>
<tr><td class="scFormPopupTopLeft scFormPopupCorner"></td><td class="scFormPopupTop"></td><td class="scFormPopupTopRight scFormPopupCorner"></td></tr><tr><td class="scFormPopupLeft"></td><td class="scFormPopupContent">En el registro debe haber una habitación principal para el cargo de consumos.</td><td class="scFormPopupRight"></td></tr><tr><td class="scFormPopupBottomLeft scFormPopupCorner"></td><td class="scFormPopupBottom"><img src="<?php echo $this->Ini->path_icones . '/' . $this->Ini->Bubble_tail; ?>" /></td><td class="scFormPopupBottomRight scFormPopupCorner"></td></tr><?php
}
?>
</tbody></table></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["habit_principal"]) &&  $this->nmgp_cmp_readonly["habit_principal"] == "on") { 

$habit_principal_look = "";
 if ($this->habit_principal == "1") { $habit_principal_look .= "SI" ;} 
 if (empty($habit_principal_look)) { $habit_principal_look = $this->habit_principal; }
?>
<input type="hidden" name="habit_principal" value="<?php echo $this->form_encode_input($habit_principal) . "\">" . $habit_principal_look . ""; ?>
<?php } else { ?>

<?php

$habit_principal_look = "";
 if ($this->habit_principal == "1") { $habit_principal_look .= "SI" ;} 
 if (empty($habit_principal_look)) { $habit_principal_look = $this->habit_principal; }
?>
<span id="id_read_on_habit_principal" class="css_habit_principal_line" style="<?php echo $sStyleReadLab_habit_principal; ?>"><?php echo $this->form_format_readonly("habit_principal", $this->form_encode_input($habit_principal_look)); ?></span><span id="id_read_off_habit_principal" class="css_read_off_habit_principal css_habit_principal_line" style="<?php echo $sStyleReadInp_habit_principal; ?>"><?php echo "<div id=\"idAjaxCheckbox_habit_principal\" style=\"display: inline-block\" class=\"css_habit_principal_line\">\r\n"; ?><TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_habit_principal_line"><?php $tempOptionId = "id-opt-habit_principal" . $sc_seq_vert . "-1"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-habit_principal sc-ui-checkbox-habit_principal sc-js-input" name="habit_principal[]" value="1"
 alt="{type: 'checkbox', enterTab: true}"<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_habit_principal'][] = '1'; ?>
<?php  if (in_array("1", $this->habit_principal_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">SI</label> </div>
</TD>
</TR></TABLE>
<?php echo "</div>\r\n"; ?></span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_habit_principal_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_habit_principal_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['habit_dividir']))
   {
       $this->nm_new_label['habit_dividir'] = "HABITACIÓN A FRACCIONAR";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $habit_dividir = $this->habit_dividir;
   $sStyleHidden_habit_dividir = '';
   if (isset($this->nmgp_cmp_hidden['habit_dividir']) && $this->nmgp_cmp_hidden['habit_dividir'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['habit_dividir']);
       $sStyleHidden_habit_dividir = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_habit_dividir = 'display: none;';
   $sStyleReadInp_habit_dividir = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['habit_dividir']) && $this->nmgp_cmp_readonly['habit_dividir'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['habit_dividir']);
       $sStyleReadLab_habit_dividir = '';
       $sStyleReadInp_habit_dividir = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['habit_dividir']) && $this->nmgp_cmp_hidden['habit_dividir'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="habit_dividir" value="<?php echo $this->form_encode_input($this->habit_dividir) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_habit_dividir_line" id="hidden_field_data_habit_dividir" style="<?php echo $sStyleHidden_habit_dividir; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_habit_dividir_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_habit_dividir_label" style=""><span id="id_label_habit_dividir"><?php echo $this->nm_new_label['habit_dividir']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["habit_dividir"]) &&  $this->nmgp_cmp_readonly["habit_dividir"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_habit_dividir']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_habit_dividir'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_habit_dividir']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_habit_dividir'] = array(); 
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
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_habit_dividir']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_habit_dividir'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_habit_dividir']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_habit_dividir'] = array(); 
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

   $nm_comando = "SELECT  	hch.id, 	CONCAT(hh.codigo, ' - ', hh.descripcion)  FROM  	hotel_chekin_habitaciones hch  	JOIN hotel_habitaciones hh ON hh.id = hch.habitacion_id  	JOIN hotel_totales_check htc ON htc.id_detalle = hch.id AND htc.tipo_detalle = 3 WHERE  	hch.chekin_id = $this->id AND  	htc.cotizacion_id IS NULL";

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
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_habit_dividir'][] = $rs->fields[0];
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
   $habit_dividir_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->habit_dividir_1))
          {
              foreach ($this->habit_dividir_1 as $tmp_habit_dividir)
              {
                  if (trim($tmp_habit_dividir) === trim($cadaselect[1])) { $habit_dividir_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->habit_dividir) === trim($cadaselect[1])) { $habit_dividir_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="habit_dividir" value="<?php echo $this->form_encode_input($habit_dividir) . "\">" . $habit_dividir_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_habit_dividir();
   $x = 0 ; 
   $habit_dividir_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->habit_dividir_1))
          {
              foreach ($this->habit_dividir_1 as $tmp_habit_dividir)
              {
                  if (trim($tmp_habit_dividir) === trim($cadaselect[1])) { $habit_dividir_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->habit_dividir) === trim($cadaselect[1])) { $habit_dividir_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($habit_dividir_look))
          {
              $habit_dividir_look = $this->habit_dividir;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_habit_dividir\" class=\"css_habit_dividir_line\" style=\"" .  $sStyleReadLab_habit_dividir . "\">" . $this->form_format_readonly("habit_dividir", $this->form_encode_input($habit_dividir_look)) . "</span><span id=\"id_read_off_habit_dividir\" class=\"css_read_off_habit_dividir" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_habit_dividir . "\">";
   echo " <span id=\"idAjaxSelect_habit_dividir\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_habit_dividir_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_habit_dividir\" name=\"habit_dividir\" size=\"1\" alt=\"{type: 'select', enterTab: true}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_habit_dividir'][] = ''; 
   echo "  <option value=\"\">" . str_replace("<", "&lt;","Elija la habitación a fraccionar") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->habit_dividir) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->habit_dividir)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_habit_dividir_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_habit_dividir_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['noche_cantidad']))
    {
        $this->nm_new_label['noche_cantidad'] = "CANTIDAD DE NOCHES A FRACCIONAR";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $noche_cantidad = $this->noche_cantidad;
   $sStyleHidden_noche_cantidad = '';
   if (isset($this->nmgp_cmp_hidden['noche_cantidad']) && $this->nmgp_cmp_hidden['noche_cantidad'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['noche_cantidad']);
       $sStyleHidden_noche_cantidad = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_noche_cantidad = 'display: none;';
   $sStyleReadInp_noche_cantidad = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['noche_cantidad']) && $this->nmgp_cmp_readonly['noche_cantidad'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['noche_cantidad']);
       $sStyleReadLab_noche_cantidad = '';
       $sStyleReadInp_noche_cantidad = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['noche_cantidad']) && $this->nmgp_cmp_hidden['noche_cantidad'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="noche_cantidad" value="<?php echo $this->form_encode_input($noche_cantidad) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_noche_cantidad_line" id="hidden_field_data_noche_cantidad" style="<?php echo $sStyleHidden_noche_cantidad; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_noche_cantidad_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_noche_cantidad_label" style=""><span id="id_label_noche_cantidad"><?php echo $this->nm_new_label['noche_cantidad']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["noche_cantidad"]) &&  $this->nmgp_cmp_readonly["noche_cantidad"] == "on") { 

 ?>
<input type="hidden" name="noche_cantidad" value="<?php echo $this->form_encode_input($noche_cantidad) . "\">" . $noche_cantidad . ""; ?>
<?php } else { ?>
<span id="id_read_on_noche_cantidad" class="sc-ui-readonly-noche_cantidad css_noche_cantidad_line" style="<?php echo $sStyleReadLab_noche_cantidad; ?>"><?php echo $this->form_format_readonly("noche_cantidad", $this->form_encode_input($this->noche_cantidad)); ?></span><span id="id_read_off_noche_cantidad" class="css_read_off_noche_cantidad<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_noche_cantidad; ?>">
 <input class="sc-js-input scFormObjectOdd css_noche_cantidad_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_noche_cantidad" type=text name="noche_cantidad" value="<?php echo $this->form_encode_input($noche_cantidad) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=10"; } ?> alt="{datatype: 'integer', maxLength: 20, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['noche_cantidad']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['noche_cantidad']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['noche_cantidad']['format_neg'] ? "'suffix'" : "'prefix'") ?>, enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_noche_cantidad_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_noche_cantidad_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['boton_insertar_habit']))
    {
        $this->nm_new_label['boton_insertar_habit'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $boton_insertar_habit = $this->boton_insertar_habit;
   $sStyleHidden_boton_insertar_habit = '';
   if (isset($this->nmgp_cmp_hidden['boton_insertar_habit']) && $this->nmgp_cmp_hidden['boton_insertar_habit'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['boton_insertar_habit']);
       $sStyleHidden_boton_insertar_habit = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_boton_insertar_habit = 'display: none;';
   $sStyleReadInp_boton_insertar_habit = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['boton_insertar_habit']) && $this->nmgp_cmp_readonly['boton_insertar_habit'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['boton_insertar_habit']);
       $sStyleReadLab_boton_insertar_habit = '';
       $sStyleReadInp_boton_insertar_habit = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['boton_insertar_habit']) && $this->nmgp_cmp_hidden['boton_insertar_habit'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="boton_insertar_habit" value="<?php echo $this->form_encode_input($boton_insertar_habit) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_boton_insertar_habit_line" id="hidden_field_data_boton_insertar_habit" style="<?php echo $sStyleHidden_boton_insertar_habit; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_boton_insertar_habit_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_boton_insertar_habit_label" style=""><span id="id_label_boton_insertar_habit"><?php echo $this->nm_new_label['boton_insertar_habit']; ?></span></span><br><span id="id_ajax_label_boton_insertar_habit"><?php echo $boton_insertar_habit?></span>
<input type="hidden" name="boton_insertar_habit" value="<?php echo $this->form_encode_input($boton_insertar_habit); ?>">
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_boton_insertar_habit_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_boton_insertar_habit_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['boton_dividir_habit']))
    {
        $this->nm_new_label['boton_dividir_habit'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $boton_dividir_habit = $this->boton_dividir_habit;
   $sStyleHidden_boton_dividir_habit = '';
   if (isset($this->nmgp_cmp_hidden['boton_dividir_habit']) && $this->nmgp_cmp_hidden['boton_dividir_habit'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['boton_dividir_habit']);
       $sStyleHidden_boton_dividir_habit = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_boton_dividir_habit = 'display: none;';
   $sStyleReadInp_boton_dividir_habit = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['boton_dividir_habit']) && $this->nmgp_cmp_readonly['boton_dividir_habit'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['boton_dividir_habit']);
       $sStyleReadLab_boton_dividir_habit = '';
       $sStyleReadInp_boton_dividir_habit = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['boton_dividir_habit']) && $this->nmgp_cmp_hidden['boton_dividir_habit'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="boton_dividir_habit" value="<?php echo $this->form_encode_input($boton_dividir_habit) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_boton_dividir_habit_line" id="hidden_field_data_boton_dividir_habit" style="<?php echo $sStyleHidden_boton_dividir_habit; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_boton_dividir_habit_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_boton_dividir_habit_label" style=""><span id="id_label_boton_dividir_habit"><?php echo $this->nm_new_label['boton_dividir_habit']; ?></span></span><br><span id="id_ajax_label_boton_dividir_habit"><?php echo $boton_dividir_habit?></span>
<input type="hidden" name="boton_dividir_habit" value="<?php echo $this->form_encode_input($boton_dividir_habit); ?>">
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_boton_dividir_habit_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_boton_dividir_habit_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_boton_dividir_habit_dumb = ('' == $sStyleHidden_boton_dividir_habit) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_boton_dividir_habit_dumb" style="<?php echo $sStyleHidden_boton_dividir_habit_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_6"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_6"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_6" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;"><?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['dt_habit']))
    {
        $this->nm_new_label['dt_habit'] = "dt_habit";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $dt_habit = $this->dt_habit;
   $sStyleHidden_dt_habit = '';
   if (isset($this->nmgp_cmp_hidden['dt_habit']) && $this->nmgp_cmp_hidden['dt_habit'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['dt_habit']);
       $sStyleHidden_dt_habit = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_dt_habit = 'display: none;';
   $sStyleReadInp_dt_habit = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['dt_habit']) && $this->nmgp_cmp_readonly['dt_habit'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['dt_habit']);
       $sStyleReadLab_dt_habit = '';
       $sStyleReadInp_dt_habit = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['dt_habit']) && $this->nmgp_cmp_hidden['dt_habit'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="dt_habit" value="<?php echo $this->form_encode_input($dt_habit) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_dt_habit_line" id="hidden_field_data_dt_habit" style="<?php echo $sStyleHidden_dt_habit; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td width="100%" class="scFormDataFontOdd css_dt_habit_line" style="vertical-align: top;padding: 0px">
<?php
 if (isset($_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_dt_habit'] ]) && '' != $_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_dt_habit'] ]) {
     $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['form_hotel_chekin_habitaciones_mob_script_case_init'] = $_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_dt_habit'] ];
 }
 else {
     $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['form_hotel_chekin_habitaciones_mob_script_case_init'] = $this->Ini->sc_page;
 }
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['form_hotel_chekin_habitaciones_mob_script_case_init'] ]['form_hotel_chekin_habitaciones_mob']['embutida_proc']  = false;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['form_hotel_chekin_habitaciones_mob_script_case_init'] ]['form_hotel_chekin_habitaciones_mob']['embutida_form']  = true;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['form_hotel_chekin_habitaciones_mob_script_case_init'] ]['form_hotel_chekin_habitaciones_mob']['embutida_call']  = true;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['form_hotel_chekin_habitaciones_mob_script_case_init'] ]['form_hotel_chekin_habitaciones_mob']['embutida_multi'] = false;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['form_hotel_chekin_habitaciones_mob_script_case_init'] ]['form_hotel_chekin_habitaciones_mob']['embutida_liga_form_insert'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['form_hotel_chekin_habitaciones_mob_script_case_init'] ]['form_hotel_chekin_habitaciones_mob']['embutida_liga_form_update'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['form_hotel_chekin_habitaciones_mob_script_case_init'] ]['form_hotel_chekin_habitaciones_mob']['embutida_liga_form_delete'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['form_hotel_chekin_habitaciones_mob_script_case_init'] ]['form_hotel_chekin_habitaciones_mob']['embutida_liga_form_btn_nav'] = 'off';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['form_hotel_chekin_habitaciones_mob_script_case_init'] ]['form_hotel_chekin_habitaciones_mob']['embutida_liga_grid_edit'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['form_hotel_chekin_habitaciones_mob_script_case_init'] ]['form_hotel_chekin_habitaciones_mob']['embutida_liga_grid_edit_link'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['form_hotel_chekin_habitaciones_mob_script_case_init'] ]['form_hotel_chekin_habitaciones_mob']['embutida_liga_qtd_reg'] = '10';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['form_hotel_chekin_habitaciones_mob_script_case_init'] ]['form_hotel_chekin_habitaciones_mob']['embutida_liga_tp_pag'] = 'total';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['form_hotel_chekin_habitaciones_mob_script_case_init'] ]['form_hotel_chekin_habitaciones_mob']['embutida_parms'] = "is_checkin*scin1*scoutcheckin_id*scin" . $this->nmgp_dados_form['id'] . "*scoutfecha_in*scin" . $this->nmgp_dados_form['fecha_entrada'] . "*scoutfecha_fi*scin" . $this->nmgp_dados_form['fecha_salida'] . "*scoutNM_btn_insert*scinS*scoutNM_btn_update*scinS*scoutNM_btn_delete*scinS*scoutNM_btn_navega*scinN*scout";
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['form_hotel_chekin_habitaciones_mob_script_case_init'] ]['form_hotel_chekin_habitaciones_mob']['foreign_key']['chekin_id'] = $this->nmgp_dados_form['id'];
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['form_hotel_chekin_habitaciones_mob_script_case_init'] ]['form_hotel_chekin_habitaciones_mob']['where_filter'] = "chekin_id = " . $this->nmgp_dados_form['id'] . "";
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['form_hotel_chekin_habitaciones_mob_script_case_init'] ]['form_hotel_chekin_habitaciones_mob']['where_detal']  = "chekin_id = " . $this->nmgp_dados_form['id'] . "";
 if ($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['form_hotel_chekin_habitaciones_mob_script_case_init'] ]['form_hotel_checkin_mob']['total'] < 0)
 {
     $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['form_hotel_chekin_habitaciones_mob_script_case_init'] ]['form_hotel_chekin_habitaciones_mob']['where_filter'] = "1 <> 1";
 }
 $sDetailSrc = ('novo' == $this->nmgp_opcao) ? 'form_hotel_checkin_mob_empty.htm' : $this->Ini->link_form_hotel_chekin_habitaciones_mob_edit . '?script_case_init=' . $this->form_encode_input($this->Ini->sc_page) . '&script_case_detail=Y&sc_ifr_height=500px';
 foreach ($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['form_hotel_chekin_habitaciones_mob_script_case_init'] ]['form_hotel_chekin_habitaciones_mob'] as $i => $v)
 {
     $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['form_hotel_chekin_habitaciones_mob_script_case_init'] ]['form_hotel_chekin_habitaciones'][$i] = $v;
 }
if (isset($this->Ini->sc_lig_target['C_@scinf_dt_habit']) && 'nmsc_iframe_liga_form_hotel_chekin_habitaciones_mob' != $this->Ini->sc_lig_target['C_@scinf_dt_habit'])
{
    if ('novo' != $this->nmgp_opcao)
    {
        $sDetailSrc .= '&under_dashboard=1&dashboard_app=' . $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['dashboard_info']['dashboard_app'] . '&own_widget=' . $this->Ini->sc_lig_target['C_@scinf_dt_habit'] . '&parent_widget=' . $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['dashboard_info']['own_widget'];
        $sDetailSrc  = $this->addUrlParam($sDetailSrc, 'script_case_init', $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['form_hotel_chekin_habitaciones_mob_script_case_init']);
    }
?>
<script type="text/javascript">
$(function() {
    scOpenMasterDetail("<?php echo $this->Ini->sc_lig_target['C_@scinf_dt_habit'] ?>", "<?php echo $sDetailSrc; ?>");
});
</script>
<?php
}
else
{
?>
<iframe border="0" id="nmsc_iframe_liga_form_hotel_chekin_habitaciones_mob"  marginWidth="0" marginHeight="0" frameborder="0" valign="top" height="500px" width="100%" name="nmsc_iframe_liga_form_hotel_chekin_habitaciones_mob"  scrolling="auto" src="<?php echo $sDetailSrc; ?>"></iframe>
<?php
}
?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_dt_habit_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_dt_habit_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






   </tr>
</TABLE></div><!-- bloco_f -->
   </td></tr></table>
   </div>
