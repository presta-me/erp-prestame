<div id="form_hotel_reservas_mob_form1" style='<?php echo ($this->tabCssClass["form_hotel_reservas_mob_form1"]['class'] == 'scTabInactive' ? 'display: none; width: 1px; height: 0px; overflow: scroll' : ''); ?>'>
<?php $sc_hidden_no = 1; $sc_hidden_yes = 0; ?>
   <a name="bloco_0"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_4"><!-- bloco_c -->
<?php
?>
<TABLE align="center" id="hidden_bloco_4" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;"><?php
           if ('novo' != $this->nmgp_opcao && !isset($this->nmgp_cmp_readonly['id']))
           {
               $this->nmgp_cmp_readonly['id'] = 'on';
           }
?>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['hb_tarifa']))
   {
       $this->nm_new_label['hb_tarifa'] = "Tarifa / Sevicio";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $hb_tarifa = $this->hb_tarifa;
   $sStyleHidden_hb_tarifa = '';
   if (isset($this->nmgp_cmp_hidden['hb_tarifa']) && $this->nmgp_cmp_hidden['hb_tarifa'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['hb_tarifa']);
       $sStyleHidden_hb_tarifa = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_hb_tarifa = 'display: none;';
   $sStyleReadInp_hb_tarifa = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['hb_tarifa']) && $this->nmgp_cmp_readonly['hb_tarifa'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['hb_tarifa']);
       $sStyleReadLab_hb_tarifa = '';
       $sStyleReadInp_hb_tarifa = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['hb_tarifa']) && $this->nmgp_cmp_hidden['hb_tarifa'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="hb_tarifa" value="<?php echo $this->form_encode_input($this->hb_tarifa) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_hb_tarifa_line" id="hidden_field_data_hb_tarifa" style="<?php echo $sStyleHidden_hb_tarifa; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_hb_tarifa_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_hb_tarifa_label" style=""><span id="id_label_hb_tarifa"><?php echo $this->nm_new_label['hb_tarifa']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["hb_tarifa"]) &&  $this->nmgp_cmp_readonly["hb_tarifa"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['Lookup_hb_tarifa']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['Lookup_hb_tarifa'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['Lookup_hb_tarifa']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['Lookup_hb_tarifa'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['Lookup_hb_tarifa']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['Lookup_hb_tarifa'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['Lookup_hb_tarifa']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['Lookup_hb_tarifa'] = array(); 
    }

   $old_value_id = $this->id;
   $old_value_cliente_id = $this->cliente_id;
   $old_value_telefono = $this->telefono;
   $old_value_cantidad_noches = $this->cantidad_noches;
   $old_value_cant_adultos = $this->cant_adultos;
   $old_value_cant_ninnos = $this->cant_ninnos;
   $old_value_ant_fecha = $this->ant_fecha;
   $old_value_ant_valor = $this->ant_valor;
   $old_value_ant_cuenta_banco = $this->ant_cuenta_banco;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_id = $this->id;
   $unformatted_value_cliente_id = $this->cliente_id;
   $unformatted_value_telefono = $this->telefono;
   $unformatted_value_cantidad_noches = $this->cantidad_noches;
   $unformatted_value_cant_adultos = $this->cant_adultos;
   $unformatted_value_cant_ninnos = $this->cant_ninnos;
   $unformatted_value_ant_fecha = $this->ant_fecha;
   $unformatted_value_ant_valor = $this->ant_valor;
   $unformatted_value_ant_cuenta_banco = $this->ant_cuenta_banco;

      $en_grupos_val_str = str_replace("'", "", $en_grupos_val_str);
      $hb_es_principal_val_str = str_replace("'", "", $hb_es_principal_val_str);
   $en_grupos_val_str = "";
   if (!empty($this->en_grupos))
   {
       if (is_array($this->en_grupos))
       {
           $Tmp_array = $this->en_grupos;
       }
       else
       {
           $Tmp_array = explode(";", $this->en_grupos);
       }
       $en_grupos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $en_grupos_val_str)
          {
             $en_grupos_val_str .= ", ";
          }
          $en_grupos_val_str .= $Tmp_val_cmp;
       }
   }
   $hb_es_principal_val_str = "''";
   if (!empty($this->hb_es_principal))
   {
       if (is_array($this->hb_es_principal))
       {
           $Tmp_array = $this->hb_es_principal;
       }
       else
       {
           $Tmp_array = explode(";", $this->hb_es_principal);
       }
       $hb_es_principal_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $hb_es_principal_val_str)
          {
             $hb_es_principal_val_str .= ", ";
          }
          $hb_es_principal_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT idarticulo, CONCAT(referencia_anter, ' - ', nombre) FROM articulo where FIND_IN_SET(idarticulo, (select tarifas_habitaciones from hotel_config))";

   $this->id = $old_value_id;
   $this->cliente_id = $old_value_cliente_id;
   $this->telefono = $old_value_telefono;
   $this->cantidad_noches = $old_value_cantidad_noches;
   $this->cant_adultos = $old_value_cant_adultos;
   $this->cant_ninnos = $old_value_cant_ninnos;
   $this->ant_fecha = $old_value_ant_fecha;
   $this->ant_valor = $old_value_ant_valor;
   $this->ant_cuenta_banco = $old_value_ant_cuenta_banco;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['Lookup_hb_tarifa'][] = $rs->fields[0];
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
   $hb_tarifa_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->hb_tarifa_1))
          {
              foreach ($this->hb_tarifa_1 as $tmp_hb_tarifa)
              {
                  if (trim($tmp_hb_tarifa) === trim($cadaselect[1])) { $hb_tarifa_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->hb_tarifa) === trim($cadaselect[1])) { $hb_tarifa_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="hb_tarifa" value="<?php echo $this->form_encode_input($hb_tarifa) . "\">" . $hb_tarifa_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_hb_tarifa();
   $x = 0 ; 
   $hb_tarifa_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->hb_tarifa_1))
          {
              foreach ($this->hb_tarifa_1 as $tmp_hb_tarifa)
              {
                  if (trim($tmp_hb_tarifa) === trim($cadaselect[1])) { $hb_tarifa_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->hb_tarifa) === trim($cadaselect[1])) { $hb_tarifa_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($hb_tarifa_look))
          {
              $hb_tarifa_look = $this->hb_tarifa;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_hb_tarifa\" class=\"css_hb_tarifa_line\" style=\"" .  $sStyleReadLab_hb_tarifa . "\">" . $this->form_format_readonly("hb_tarifa", $this->form_encode_input($hb_tarifa_look)) . "</span><span id=\"id_read_off_hb_tarifa\" class=\"css_read_off_hb_tarifa" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_hb_tarifa . "\">";
   echo " <span id=\"idAjaxSelect_hb_tarifa\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_hb_tarifa_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_hb_tarifa\" name=\"hb_tarifa\" size=\"1\" alt=\"{type: 'select', enterTab: false}\">" ; 
   echo "\r" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->hb_tarifa) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->hb_tarifa)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_hb_tarifa_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_hb_tarifa_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['habi_principal']))
   {
       $this->nm_new_label['habi_principal'] = "Habitación";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $habi_principal = $this->habi_principal;
   $sStyleHidden_habi_principal = '';
   if (isset($this->nmgp_cmp_hidden['habi_principal']) && $this->nmgp_cmp_hidden['habi_principal'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['habi_principal']);
       $sStyleHidden_habi_principal = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_habi_principal = 'display: none;';
   $sStyleReadInp_habi_principal = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['habi_principal']) && $this->nmgp_cmp_readonly['habi_principal'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['habi_principal']);
       $sStyleReadLab_habi_principal = '';
       $sStyleReadInp_habi_principal = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['habi_principal']) && $this->nmgp_cmp_hidden['habi_principal'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="habi_principal" value="<?php echo $this->form_encode_input($this->habi_principal) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_habi_principal_line" id="hidden_field_data_habi_principal" style="<?php echo $sStyleHidden_habi_principal; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_habi_principal_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_habi_principal_label" style=""><span id="id_label_habi_principal"><?php echo $this->nm_new_label['habi_principal']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["habi_principal"]) &&  $this->nmgp_cmp_readonly["habi_principal"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['Lookup_habi_principal']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['Lookup_habi_principal'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['Lookup_habi_principal']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['Lookup_habi_principal'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['Lookup_habi_principal']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['Lookup_habi_principal'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['Lookup_habi_principal']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['Lookup_habi_principal'] = array(); 
    }

   $old_value_id = $this->id;
   $old_value_cliente_id = $this->cliente_id;
   $old_value_telefono = $this->telefono;
   $old_value_cantidad_noches = $this->cantidad_noches;
   $old_value_cant_adultos = $this->cant_adultos;
   $old_value_cant_ninnos = $this->cant_ninnos;
   $old_value_ant_fecha = $this->ant_fecha;
   $old_value_ant_valor = $this->ant_valor;
   $old_value_ant_cuenta_banco = $this->ant_cuenta_banco;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_id = $this->id;
   $unformatted_value_cliente_id = $this->cliente_id;
   $unformatted_value_telefono = $this->telefono;
   $unformatted_value_cantidad_noches = $this->cantidad_noches;
   $unformatted_value_cant_adultos = $this->cant_adultos;
   $unformatted_value_cant_ninnos = $this->cant_ninnos;
   $unformatted_value_ant_fecha = $this->ant_fecha;
   $unformatted_value_ant_valor = $this->ant_valor;
   $unformatted_value_ant_cuenta_banco = $this->ant_cuenta_banco;

   $nm_comando = "SELECT id, titulo FROM      (SELECT  	hh.id as id, 	CONCAT(hh.codigo, ' - ', hh.descripcion) as titulo, 	CONCAT(             (COALESCE((SELECT hr.estado as est  	    FROM hotel_reservas hr  	    WHERE              hh.id IN (SELECT habitacion_id FROM hotel_reserva_habitaciones WHERE reserva_id = hr.id) AND 			((hr.fecha_ingreso BETWEEN '" . $_SESSION['f_ingreso'] . " 14:59:59' AND '" . $_SESSION['f_salida'] . " 14:59:59') OR 			(hr.fecha_salida BETWEEN '" . $_SESSION['f_ingreso'] . " 14:59:59' AND '" . $_SESSION['f_salida'] . " 14:59:59') OR 			(('" . $_SESSION['f_ingreso'] . " 14:59:59' >= hr.fecha_ingreso) AND  			('" . $_SESSION['f_salida'] . " 14:59:59' <= hr.fecha_salida))) ORDER BY hr.id DESC LIMIT 1), 0)), 	    (COALESCE((SELECT hc.estado as estado_checkin  	    FROM hotel_checkin hc  	    WHERE  	        hc.estado != 2 AND hh.id IN (SELECT habitacion_id FROM hotel_chekin_habitaciones WHERE chekin_id = hc.id) AND  			((hc.fecha_entrada BETWEEN '" . $_SESSION['f_ingreso'] . " 15:00:00' AND '" . $_SESSION['f_salida'] . " 14:59:59') OR 			(hc.fecha_salida BETWEEN '" . $_SESSION['f_ingreso'] . " 15:00:00' AND '" . $_SESSION['f_salida'] . " 14:59:59') OR 			(('" . $_SESSION['f_ingreso'] . " 15:00:00' >= hc.fecha_entrada) AND  			('" . $_SESSION['f_salida'] . " 14:59:59' <= hc.fecha_salida))) ORDER BY hc.id DESC  LIMIT 1), 0))) AS estado     FROM  	hotel_habitaciones hh     WHERE         hh.desactivada = 0 AND hh.centro_costo = '" . $_SESSION['usr_centrocostos'] . "' AND hh.es_opcional != 1 AND hh.estado = 0 ORDER BY hh.es_ambiente ASC, hh.codigo) AS habitaciones WHERE estado in (30, 22, 00, 02, 20)";

   $this->id = $old_value_id;
   $this->cliente_id = $old_value_cliente_id;
   $this->telefono = $old_value_telefono;
   $this->cantidad_noches = $old_value_cantidad_noches;
   $this->cant_adultos = $old_value_cant_adultos;
   $this->cant_ninnos = $old_value_cant_ninnos;
   $this->ant_fecha = $old_value_ant_fecha;
   $this->ant_valor = $old_value_ant_valor;
   $this->ant_cuenta_banco = $old_value_ant_cuenta_banco;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['Lookup_habi_principal'][] = $rs->fields[0];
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
   $habi_principal_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->habi_principal_1))
          {
              foreach ($this->habi_principal_1 as $tmp_habi_principal)
              {
                  if (trim($tmp_habi_principal) === trim($cadaselect[1])) { $habi_principal_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->habi_principal) === trim($cadaselect[1])) { $habi_principal_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="habi_principal" value="<?php echo $this->form_encode_input($habi_principal) . "\">" . $habi_principal_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_habi_principal();
   $x = 0 ; 
   $habi_principal_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->habi_principal_1))
          {
              foreach ($this->habi_principal_1 as $tmp_habi_principal)
              {
                  if (trim($tmp_habi_principal) === trim($cadaselect[1])) { $habi_principal_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->habi_principal) === trim($cadaselect[1])) { $habi_principal_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($habi_principal_look))
          {
              $habi_principal_look = $this->habi_principal;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_habi_principal\" class=\"css_habi_principal_line\" style=\"" .  $sStyleReadLab_habi_principal . "\">" . $this->form_format_readonly("habi_principal", $this->form_encode_input($habi_principal_look)) . "</span><span id=\"id_read_off_habi_principal\" class=\"css_read_off_habi_principal" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_habi_principal . "\">";
   echo " <span id=\"idAjaxSelect_habi_principal\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_habi_principal_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_habi_principal\" name=\"habi_principal\" size=\"1\" alt=\"{type: 'select', enterTab: false}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['Lookup_habi_principal'][] = ''; 
   echo "  <option value=\"\">" . str_replace("<", "&lt;","Elija una opción") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->habi_principal) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->habi_principal)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_habi_principal_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_habi_principal_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['hb_es_principal']))
   {
       $this->nm_new_label['hb_es_principal'] = "¿Es principal?";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $hb_es_principal = $this->hb_es_principal;
   $sStyleHidden_hb_es_principal = '';
   if (isset($this->nmgp_cmp_hidden['hb_es_principal']) && $this->nmgp_cmp_hidden['hb_es_principal'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['hb_es_principal']);
       $sStyleHidden_hb_es_principal = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_hb_es_principal = 'display: none;';
   $sStyleReadInp_hb_es_principal = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['hb_es_principal']) && $this->nmgp_cmp_readonly['hb_es_principal'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['hb_es_principal']);
       $sStyleReadLab_hb_es_principal = '';
       $sStyleReadInp_hb_es_principal = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['hb_es_principal']) && $this->nmgp_cmp_hidden['hb_es_principal'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="hb_es_principal" value="<?php echo $this->form_encode_input($this->hb_es_principal) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php 
  if ($this->nmgp_opcao != "recarga") 
  {
      $this->hb_es_principal_1 = explode(";", trim($this->hb_es_principal));
  } 
  else
  {
      if (empty($this->hb_es_principal))
      {
          $this->hb_es_principal_1= array(); 
      } 
      else
      {
          $this->hb_es_principal_1= $this->hb_es_principal; 
          $this->hb_es_principal= ""; 
          foreach ($this->hb_es_principal_1 as $cada_hb_es_principal)
          {
             if (!empty($hb_es_principal))
             {
                 $this->hb_es_principal.= ";"; 
             } 
             $this->hb_es_principal.= $cada_hb_es_principal; 
          } 
      } 
  } 
?> 

    <TD class="scFormDataOdd css_hb_es_principal_line" id="hidden_field_data_hb_es_principal" style="<?php echo $sStyleHidden_hb_es_principal; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_hb_es_principal_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_hb_es_principal_label" style=""><span id="id_label_hb_es_principal"><?php echo $this->nm_new_label['hb_es_principal']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["hb_es_principal"]) &&  $this->nmgp_cmp_readonly["hb_es_principal"] == "on") { 

$hb_es_principal_look = "";
 if (in_array("1", $this->hb_es_principal_1))  { $hb_es_principal_look .= "SI<br />";} 
?>
<input type="hidden" name="hb_es_principal" value="<?php echo $this->form_encode_input($hb_es_principal) . "\">" . $hb_es_principal_look . ""; ?>
<?php } else { ?>

<?php

$hb_es_principal_look = "";
 if (in_array("1", $this->hb_es_principal_1))  { $hb_es_principal_look .= "SI<br />";} 
?>
<span id="id_read_on_hb_es_principal" class="css_hb_es_principal_line" style="<?php echo $sStyleReadLab_hb_es_principal; ?>"><?php echo $this->form_format_readonly("hb_es_principal", $this->form_encode_input($hb_es_principal_look)); ?></span><span id="id_read_off_hb_es_principal" class="css_read_off_hb_es_principal css_hb_es_principal_line" style="<?php echo $sStyleReadInp_hb_es_principal; ?>"><?php echo "<div id=\"idAjaxCheckbox_hb_es_principal\" style=\"display: inline-block\" class=\"css_hb_es_principal_line\">\r\n"; ?><TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_hb_es_principal_line"><?php $tempOptionId = "id-opt-hb_es_principal" . $sc_seq_vert . "-1"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-hb_es_principal sc-ui-checkbox-hb_es_principal" name="hb_es_principal[]" value="1"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['Lookup_hb_es_principal'][] = '1'; ?>
<?php  if (in_array("1", $this->hb_es_principal_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">SI</label> </div>
</TD>
</TR></TABLE>
<?php echo "</div>\r\n"; ?></span><?php  }?>
<span class="scFormPopupBubble" style="display: inline-block"><span class="scFormPopupTrigger"><?php echo nmButtonOutput($this->arr_buttons, "bfieldhelp", "return false;", "return false;", "", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
</span><table class="scFormPopup"><tbody><?php
if (isset($_SESSION['scriptcase']['reg_conf']['html_dir']) && $_SESSION['scriptcase']['reg_conf']['html_dir'] == " DIR='RTL'") {
?>
<tr><td class="scFormPopupTopRight scFormPopupCorner"></td><td class="scFormPopupTop"></td><td class="scFormPopupTopLeft scFormPopupCorner"></td></tr><tr><td class="scFormPopupRight"></td><td class="scFormPopupContent">En el registro solo debe haber una habitación principal.</td><td class="scFormPopupLeft"></td></tr><tr><td class="scFormPopupBottomRight scFormPopupCorner"></td><td class="scFormPopupBottom"><img src="<?php echo $this->Ini->path_icones . '/' . $this->Ini->Bubble_tail; ?>" /></td><td class="scFormPopupBottomLeft scFormPopupCorner"></td></tr><?php
} else {
?>
<tr><td class="scFormPopupTopLeft scFormPopupCorner"></td><td class="scFormPopupTop"></td><td class="scFormPopupTopRight scFormPopupCorner"></td></tr><tr><td class="scFormPopupLeft"></td><td class="scFormPopupContent">En el registro solo debe haber una habitación principal.</td><td class="scFormPopupRight"></td></tr><tr><td class="scFormPopupBottomLeft scFormPopupCorner"></td><td class="scFormPopupBottom"><img src="<?php echo $this->Ini->path_icones . '/' . $this->Ini->Bubble_tail; ?>" /></td><td class="scFormPopupBottomRight scFormPopupCorner"></td></tr><?php
}
?>
</tbody></table></span></td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_hb_es_principal_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_hb_es_principal_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['hb_boton_insertar']))
    {
        $this->nm_new_label['hb_boton_insertar'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $hb_boton_insertar = $this->hb_boton_insertar;
   $sStyleHidden_hb_boton_insertar = '';
   if (isset($this->nmgp_cmp_hidden['hb_boton_insertar']) && $this->nmgp_cmp_hidden['hb_boton_insertar'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['hb_boton_insertar']);
       $sStyleHidden_hb_boton_insertar = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_hb_boton_insertar = 'display: none;';
   $sStyleReadInp_hb_boton_insertar = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['hb_boton_insertar']) && $this->nmgp_cmp_readonly['hb_boton_insertar'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['hb_boton_insertar']);
       $sStyleReadLab_hb_boton_insertar = '';
       $sStyleReadInp_hb_boton_insertar = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['hb_boton_insertar']) && $this->nmgp_cmp_hidden['hb_boton_insertar'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="hb_boton_insertar" value="<?php echo $this->form_encode_input($hb_boton_insertar) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_hb_boton_insertar_line" id="hidden_field_data_hb_boton_insertar" style="<?php echo $sStyleHidden_hb_boton_insertar; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_hb_boton_insertar_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_hb_boton_insertar_label" style=""><span id="id_label_hb_boton_insertar"><?php echo $this->nm_new_label['hb_boton_insertar']; ?></span></span><br><span id="id_ajax_label_hb_boton_insertar"><?php echo $hb_boton_insertar?></span>
<input type="hidden" name="hb_boton_insertar" value="<?php echo $this->form_encode_input($hb_boton_insertar); ?>">
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_hb_boton_insertar_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_hb_boton_insertar_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_hb_boton_insertar_dumb = ('' == $sStyleHidden_hb_boton_insertar) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_hb_boton_insertar_dumb" style="<?php echo $sStyleHidden_hb_boton_insertar_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_5"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_5"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_5" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;"><?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['dt_habitaciones']))
    {
        $this->nm_new_label['dt_habitaciones'] = "dt_habitaciones";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $dt_habitaciones = $this->dt_habitaciones;
   $sStyleHidden_dt_habitaciones = '';
   if (isset($this->nmgp_cmp_hidden['dt_habitaciones']) && $this->nmgp_cmp_hidden['dt_habitaciones'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['dt_habitaciones']);
       $sStyleHidden_dt_habitaciones = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_dt_habitaciones = 'display: none;';
   $sStyleReadInp_dt_habitaciones = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['dt_habitaciones']) && $this->nmgp_cmp_readonly['dt_habitaciones'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['dt_habitaciones']);
       $sStyleReadLab_dt_habitaciones = '';
       $sStyleReadInp_dt_habitaciones = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['dt_habitaciones']) && $this->nmgp_cmp_hidden['dt_habitaciones'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="dt_habitaciones" value="<?php echo $this->form_encode_input($dt_habitaciones) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_dt_habitaciones_line" id="hidden_field_data_dt_habitaciones" style="<?php echo $sStyleHidden_dt_habitaciones; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td width="100%" class="scFormDataFontOdd css_dt_habitaciones_line" style="vertical-align: top;padding: 0px">
<?php
 if (isset($_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_dt_habitaciones'] ]) && '' != $_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_dt_habitaciones'] ]) {
     $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['form_hotel_reserva_habitaciones_mob_script_case_init'] = $_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_dt_habitaciones'] ];
 }
 else {
     $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['form_hotel_reserva_habitaciones_mob_script_case_init'] = $this->Ini->sc_page;
 }
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['form_hotel_reserva_habitaciones_mob_script_case_init'] ]['form_hotel_reserva_habitaciones_mob']['embutida_proc']  = false;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['form_hotel_reserva_habitaciones_mob_script_case_init'] ]['form_hotel_reserva_habitaciones_mob']['embutida_form']  = true;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['form_hotel_reserva_habitaciones_mob_script_case_init'] ]['form_hotel_reserva_habitaciones_mob']['embutida_call']  = true;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['form_hotel_reserva_habitaciones_mob_script_case_init'] ]['form_hotel_reserva_habitaciones_mob']['embutida_multi'] = false;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['form_hotel_reserva_habitaciones_mob_script_case_init'] ]['form_hotel_reserva_habitaciones_mob']['embutida_liga_form_insert'] = 'off';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['form_hotel_reserva_habitaciones_mob_script_case_init'] ]['form_hotel_reserva_habitaciones_mob']['embutida_liga_form_update'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['form_hotel_reserva_habitaciones_mob_script_case_init'] ]['form_hotel_reserva_habitaciones_mob']['embutida_liga_form_delete'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['form_hotel_reserva_habitaciones_mob_script_case_init'] ]['form_hotel_reserva_habitaciones_mob']['embutida_liga_form_btn_nav'] = 'off';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['form_hotel_reserva_habitaciones_mob_script_case_init'] ]['form_hotel_reserva_habitaciones_mob']['embutida_liga_grid_edit'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['form_hotel_reserva_habitaciones_mob_script_case_init'] ]['form_hotel_reserva_habitaciones_mob']['embutida_liga_grid_edit_link'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['form_hotel_reserva_habitaciones_mob_script_case_init'] ]['form_hotel_reserva_habitaciones_mob']['embutida_liga_qtd_reg'] = '10';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['form_hotel_reserva_habitaciones_mob_script_case_init'] ]['form_hotel_reserva_habitaciones_mob']['embutida_liga_tp_pag'] = 'total';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['form_hotel_reserva_habitaciones_mob_script_case_init'] ]['form_hotel_reserva_habitaciones_mob']['embutida_parms'] = "fecha_in*scin" . $this->nmgp_dados_form['fecha_ingreso'] . "*scoutfecha_fi*scin" . $this->nmgp_dados_form['fecha_salida'] . "*scoutNM_btn_insert*scinN*scoutNM_btn_update*scinS*scoutNM_btn_delete*scinS*scoutNM_btn_navega*scinN*scout";
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['form_hotel_reserva_habitaciones_mob_script_case_init'] ]['form_hotel_reserva_habitaciones_mob']['foreign_key']['reserva_id'] = $this->nmgp_dados_form['id'];
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['form_hotel_reserva_habitaciones_mob_script_case_init'] ]['form_hotel_reserva_habitaciones_mob']['where_filter'] = "reserva_id = " . $this->nmgp_dados_form['id'] . "";
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['form_hotel_reserva_habitaciones_mob_script_case_init'] ]['form_hotel_reserva_habitaciones_mob']['where_detal']  = "reserva_id = " . $this->nmgp_dados_form['id'] . "";
 if ($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['form_hotel_reserva_habitaciones_mob_script_case_init'] ]['form_hotel_reservas_mob']['total'] < 0)
 {
     $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['form_hotel_reserva_habitaciones_mob_script_case_init'] ]['form_hotel_reserva_habitaciones_mob']['where_filter'] = "1 <> 1";
 }
 $sDetailSrc = ('novo' == $this->nmgp_opcao) ? 'form_hotel_reservas_mob_empty.htm' : $this->Ini->link_form_hotel_reserva_habitaciones_mob_edit . '?script_case_init=' . $this->form_encode_input($this->Ini->sc_page) . '&script_case_detail=Y&sc_ifr_height=500px';
 foreach ($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['form_hotel_reserva_habitaciones_mob_script_case_init'] ]['form_hotel_reserva_habitaciones_mob'] as $i => $v)
 {
     $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['form_hotel_reserva_habitaciones_mob_script_case_init'] ]['form_hotel_reserva_habitaciones'][$i] = $v;
 }
if (isset($this->Ini->sc_lig_target['C_@scinf_dt_habitaciones']) && 'nmsc_iframe_liga_form_hotel_reserva_habitaciones_mob' != $this->Ini->sc_lig_target['C_@scinf_dt_habitaciones'])
{
    if ('novo' != $this->nmgp_opcao)
    {
        $sDetailSrc .= '&under_dashboard=1&dashboard_app=' . $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['dashboard_info']['dashboard_app'] . '&own_widget=' . $this->Ini->sc_lig_target['C_@scinf_dt_habitaciones'] . '&parent_widget=' . $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['dashboard_info']['own_widget'];
        $sDetailSrc  = $this->addUrlParam($sDetailSrc, 'script_case_init', $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['form_hotel_reserva_habitaciones_mob_script_case_init']);
    }
?>
<script type="text/javascript">
$(function() {
    scOpenMasterDetail("<?php echo $this->Ini->sc_lig_target['C_@scinf_dt_habitaciones'] ?>", "<?php echo $sDetailSrc; ?>");
});
</script>
<?php
}
else
{
?>
<iframe border="0" id="nmsc_iframe_liga_form_hotel_reserva_habitaciones_mob"  marginWidth="0" marginHeight="0" frameborder="0" valign="top" height="500px" width="100%" name="nmsc_iframe_liga_form_hotel_reserva_habitaciones_mob"  scrolling="auto" src="<?php echo $sDetailSrc; ?>"></iframe>
<?php
}
?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_dt_habitaciones_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_dt_habitaciones_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






   </tr>
</TABLE></div><!-- bloco_f -->
   </td></tr></table>
   </div>
