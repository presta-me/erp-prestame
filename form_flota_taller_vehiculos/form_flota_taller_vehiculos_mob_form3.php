<div id="form_flota_taller_vehiculos_mob_form3" style='<?php echo ($this->tabCssClass["form_flota_taller_vehiculos_mob_form3"]['class'] == 'scTabInactive' ? 'display: none; width: 1px; height: 0px; overflow: scroll' : ''); ?>'>
<?php $sc_hidden_no = 1; $sc_hidden_yes = 0; ?>
   <a name="bloco_0"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_5"><!-- bloco_c -->
<?php
?>
<TABLE align="center" id="hidden_bloco_5" class="scFormTable" width="100%" style="height: 100%;"><?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['labor_mant_id']))
   {
       $this->nm_new_label['labor_mant_id'] = "Labor de mantenimiento";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $labor_mant_id = $this->labor_mant_id;
   $sStyleHidden_labor_mant_id = '';
   if (isset($this->nmgp_cmp_hidden['labor_mant_id']) && $this->nmgp_cmp_hidden['labor_mant_id'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['labor_mant_id']);
       $sStyleHidden_labor_mant_id = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_labor_mant_id = 'display: none;';
   $sStyleReadInp_labor_mant_id = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['labor_mant_id']) && $this->nmgp_cmp_readonly['labor_mant_id'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['labor_mant_id']);
       $sStyleReadLab_labor_mant_id = '';
       $sStyleReadInp_labor_mant_id = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['labor_mant_id']) && $this->nmgp_cmp_hidden['labor_mant_id'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="labor_mant_id" value="<?php echo $this->form_encode_input($this->labor_mant_id) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_labor_mant_id_line" id="hidden_field_data_labor_mant_id" style="<?php echo $sStyleHidden_labor_mant_id; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_labor_mant_id_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_labor_mant_id_label"><span id="id_label_labor_mant_id"><?php echo $this->nm_new_label['labor_mant_id']; ?></span><span class="scFormPopupBubble" style="display: inline-block"><span class="scFormPopupTrigger"><?php echo nmButtonOutput($this->arr_buttons, "bfieldhelp", "return false;", "return false;", "", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
</span><table class="scFormPopup"><tbody><?php
if (isset($_SESSION['scriptcase']['reg_conf']['html_dir']) && $_SESSION['scriptcase']['reg_conf']['html_dir'] == " DIR='RTL'") {
?>
<tr><td class="scFormPopupTopRight scFormPopupCorner"></td><td class="scFormPopupTop"></td><td class="scFormPopupTopLeft scFormPopupCorner"></td></tr><tr><td class="scFormPopupRight"></td><td class="scFormPopupContent">Seleccionando alguna de las opciones<br />
puede agregar a la orden los<br />
articulos/servicios relacionados con <br />
esa labor de mantenimiento.</td><td class="scFormPopupLeft"></td></tr><tr><td class="scFormPopupBottomRight scFormPopupCorner"></td><td class="scFormPopupBottom"><img src="<?php echo $this->Ini->path_icones . '/' . $this->Ini->Bubble_tail; ?>" /></td><td class="scFormPopupBottomLeft scFormPopupCorner"></td></tr><?php
} else {
?>
<tr><td class="scFormPopupTopLeft scFormPopupCorner"></td><td class="scFormPopupTop"></td><td class="scFormPopupTopRight scFormPopupCorner"></td></tr><tr><td class="scFormPopupLeft"></td><td class="scFormPopupContent">Seleccionando alguna de las opciones<br />
puede agregar a la orden los<br />
articulos/servicios relacionados con <br />
esa labor de mantenimiento.</td><td class="scFormPopupRight"></td></tr><tr><td class="scFormPopupBottomLeft scFormPopupCorner"></td><td class="scFormPopupBottom"><img src="<?php echo $this->Ini->path_icones . '/' . $this->Ini->Bubble_tail; ?>" /></td><td class="scFormPopupBottomRight scFormPopupCorner"></td></tr><?php
}
?>
</tbody></table></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["labor_mant_id"]) &&  $this->nmgp_cmp_readonly["labor_mant_id"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_vehiculos_mob']['Lookup_labor_mant_id']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_vehiculos_mob']['Lookup_labor_mant_id'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_vehiculos_mob']['Lookup_labor_mant_id']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_vehiculos_mob']['Lookup_labor_mant_id'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_vehiculos_mob']['Lookup_labor_mant_id']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_vehiculos_mob']['Lookup_labor_mant_id'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_vehiculos_mob']['Lookup_labor_mant_id']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_vehiculos_mob']['Lookup_labor_mant_id'] = array(); 
    }

   $old_value_fecha_ingreso = $this->fecha_ingreso;
   $old_value_fecha_ingreso_hora = $this->fecha_ingreso_hora;
   $old_value_fecha_salida = $this->fecha_salida;
   $old_value_fecha_salida_hora = $this->fecha_salida_hora;
   $old_value_ultimo_km = $this->ultimo_km;
   $old_value_propietario = $this->propietario;
   $old_value_modelo = $this->modelo;
   $old_value_articulo = $this->articulo;
   $old_value_cantid = $this->cantid;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha_ingreso = $this->fecha_ingreso;
   $unformatted_value_fecha_ingreso_hora = $this->fecha_ingreso_hora;
   $unformatted_value_fecha_salida = $this->fecha_salida;
   $unformatted_value_fecha_salida_hora = $this->fecha_salida_hora;
   $unformatted_value_ultimo_km = $this->ultimo_km;
   $unformatted_value_propietario = $this->propietario;
   $unformatted_value_modelo = $this->modelo;
   $unformatted_value_articulo = $this->articulo;
   $unformatted_value_cantid = $this->cantid;

   $nm_comando = "SELECT      id,      concat(         (SELECT titulo FROM flota_tipo_labores WHERE id = tipo_labor_id),          ' - ',          titulo     )  FROM      flota_labores_mant  ORDER BY tipo_labor_id, ' - ', titulo";

   $this->fecha_ingreso = $old_value_fecha_ingreso;
   $this->fecha_ingreso_hora = $old_value_fecha_ingreso_hora;
   $this->fecha_salida = $old_value_fecha_salida;
   $this->fecha_salida_hora = $old_value_fecha_salida_hora;
   $this->ultimo_km = $old_value_ultimo_km;
   $this->propietario = $old_value_propietario;
   $this->modelo = $old_value_modelo;
   $this->articulo = $old_value_articulo;
   $this->cantid = $old_value_cantid;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_vehiculos_mob']['Lookup_labor_mant_id'][] = $rs->fields[0];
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
   $labor_mant_id_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->labor_mant_id_1))
          {
              foreach ($this->labor_mant_id_1 as $tmp_labor_mant_id)
              {
                  if (trim($tmp_labor_mant_id) === trim($cadaselect[1])) { $labor_mant_id_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->labor_mant_id) === trim($cadaselect[1])) { $labor_mant_id_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="labor_mant_id" value="<?php echo $this->form_encode_input($labor_mant_id) . "\">" . $labor_mant_id_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_labor_mant_id();
   $x = 0 ; 
   $labor_mant_id_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->labor_mant_id_1))
          {
              foreach ($this->labor_mant_id_1 as $tmp_labor_mant_id)
              {
                  if (trim($tmp_labor_mant_id) === trim($cadaselect[1])) { $labor_mant_id_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->labor_mant_id) === trim($cadaselect[1])) { $labor_mant_id_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($labor_mant_id_look))
          {
              $labor_mant_id_look = $this->labor_mant_id;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_labor_mant_id\" class=\"css_labor_mant_id_line\" style=\"" .  $sStyleReadLab_labor_mant_id . "\">" . $this->form_encode_input($labor_mant_id_look) . "</span><span id=\"id_read_off_labor_mant_id\" class=\"css_read_off_labor_mant_id\" style=\"white-space: nowrap; " . $sStyleReadInp_labor_mant_id . "\">";
   echo " <span id=\"idAjaxSelect_labor_mant_id\"><select class=\"sc-js-input scFormObjectOdd css_labor_mant_id_obj\" style=\"\" id=\"id_sc_field_labor_mant_id\" name=\"labor_mant_id\" size=\"1\" alt=\"{type: 'select', enterTab: false}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_vehiculos_mob']['Lookup_labor_mant_id'][] = '0'; 
   echo "  <option value=\"0\">Elija una opción</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->labor_mant_id) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->labor_mant_id)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_labor_mant_id_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_labor_mant_id_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_labor_mant_id_dumb = ('' == $sStyleHidden_labor_mant_id) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_labor_mant_id_dumb" style="<?php echo $sStyleHidden_labor_mant_id_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_6"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_6"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_6" class="scFormTable" width="100%" style="height: 100%;"><?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['articulo']))
    {
        $this->nm_new_label['articulo'] = "Artículo / Servicio";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $articulo = $this->articulo;
   $sStyleHidden_articulo = '';
   if (isset($this->nmgp_cmp_hidden['articulo']) && $this->nmgp_cmp_hidden['articulo'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['articulo']);
       $sStyleHidden_articulo = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_articulo = 'display: none;';
   $sStyleReadInp_articulo = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['articulo']) && $this->nmgp_cmp_readonly['articulo'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['articulo']);
       $sStyleReadLab_articulo = '';
       $sStyleReadInp_articulo = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['articulo']) && $this->nmgp_cmp_hidden['articulo'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="articulo" value="<?php echo $this->form_encode_input($articulo) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_articulo_line" id="hidden_field_data_articulo" style="<?php echo $sStyleHidden_articulo; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_articulo_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_articulo_label"><span id="id_label_articulo"><?php echo $this->nm_new_label['articulo']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["articulo"]) &&  $this->nmgp_cmp_readonly["articulo"] == "on") { 

 ?>
<input type="hidden" name="articulo" value="<?php echo $this->form_encode_input($articulo) . "\">" . $articulo . ""; ?>
<?php } else { ?>

<?php
$aRecData['articulo'] = $this->articulo;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_vehiculos_mob']['Lookup_articulo']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_vehiculos_mob']['Lookup_articulo'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_vehiculos_mob']['Lookup_articulo']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_vehiculos_mob']['Lookup_articulo'] = array(); 
    }

   $old_value_fecha_ingreso = $this->fecha_ingreso;
   $old_value_fecha_ingreso_hora = $this->fecha_ingreso_hora;
   $old_value_fecha_salida = $this->fecha_salida;
   $old_value_fecha_salida_hora = $this->fecha_salida_hora;
   $old_value_ultimo_km = $this->ultimo_km;
   $old_value_propietario = $this->propietario;
   $old_value_modelo = $this->modelo;
   $old_value_articulo = $this->articulo;
   $old_value_cantid = $this->cantid;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("articulo");

   $unformatted_value_fecha_ingreso = $this->fecha_ingreso;
   $unformatted_value_fecha_ingreso_hora = $this->fecha_ingreso_hora;
   $unformatted_value_fecha_salida = $this->fecha_salida;
   $unformatted_value_fecha_salida_hora = $this->fecha_salida_hora;
   $unformatted_value_ultimo_km = $this->ultimo_km;
   $unformatted_value_propietario = $this->propietario;
   $unformatted_value_modelo = $this->modelo;
   $unformatted_value_articulo = $this->articulo;
   $unformatted_value_cantid = $this->cantid;

   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT idarticulo, referencia_anter + ' ' + nombre FROM articulo WHERE (centrocost = " . $_SESSION['usr_empresa'] . ") AND idarticulo = " . substr($this->Db->qstr($this->articulo), 1, -1) . " ORDER BY referencia_anter, ' ', nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT idarticulo, concat(referencia_anter, ' ', nombre) FROM articulo WHERE (centrocost = " . $_SESSION['usr_empresa'] . ") AND idarticulo = " . substr($this->Db->qstr($this->articulo), 1, -1) . " ORDER BY referencia_anter, ' ', nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT idarticulo, referencia_anter&' '&nombre FROM articulo WHERE (centrocost = " . $_SESSION['usr_empresa'] . ") AND idarticulo = " . substr($this->Db->qstr($this->articulo), 1, -1) . " ORDER BY referencia_anter, ' ', nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT idarticulo, referencia_anter||' '||nombre FROM articulo WHERE (centrocost = " . $_SESSION['usr_empresa'] . ") AND idarticulo = " . substr($this->Db->qstr($this->articulo), 1, -1) . " ORDER BY referencia_anter, ' ', nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT idarticulo, convert(char,referencia_anter) + ' ' + nombre FROM articulo WHERE (centrocost = " . $_SESSION['usr_empresa'] . ") AND idarticulo = " . substr($this->Db->qstr($this->articulo), 1, -1) . " ORDER BY referencia_anter, ' ', nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT idarticulo, char(referencia_anter)||' '||nombre FROM articulo WHERE (centrocost = " . $_SESSION['usr_empresa'] . ") AND idarticulo = " . substr($this->Db->qstr($this->articulo), 1, -1) . " ORDER BY referencia_anter, ' ', nombre";
   }
   else
   {
       $nm_comando = "SELECT idarticulo, referencia_anter||' '||nombre FROM articulo WHERE (centrocost = " . $_SESSION['usr_empresa'] . ") AND idarticulo = " . substr($this->Db->qstr($this->articulo), 1, -1) . " ORDER BY referencia_anter, ' ', nombre";
   }

   $this->fecha_ingreso = $old_value_fecha_ingreso;
   $this->fecha_ingreso_hora = $old_value_fecha_ingreso_hora;
   $this->fecha_salida = $old_value_fecha_salida;
   $this->fecha_salida_hora = $old_value_fecha_salida_hora;
   $this->ultimo_km = $old_value_ultimo_km;
   $this->propietario = $old_value_propietario;
   $this->modelo = $old_value_modelo;
   $this->articulo = $old_value_articulo;
   $this->cantid = $old_value_cantid;

   if ('' != $this->articulo && '' != $this->articulo && '' != $this->articulo && '' != $this->articulo && '' != $this->articulo && '' != $this->articulo && '' != $this->articulo)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_vehiculos_mob']['Lookup_articulo'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_articulo])) ? $aLookup[0][$unformatted_value_articulo] : $this->articulo;
$articulo_look = (isset($aLookup[0][$unformatted_value_articulo])) ? $aLookup[0][$unformatted_value_articulo] : $this->articulo;
?>
<span id="id_read_on_articulo" class="sc-ui-readonly-articulo css_articulo_line" style="<?php echo $sStyleReadLab_articulo; ?>"><?php echo str_replace("<", "&lt;", $articulo_look); ?></span><span id="id_read_off_articulo" class="css_read_off_articulo" style="white-space: nowrap;<?php echo $sStyleReadInp_articulo; ?>">
 <input class="sc-js-input scFormObjectOdd css_articulo_obj" style="display: none;" id="id_sc_field_articulo" type=text name="articulo" value="<?php echo $this->form_encode_input($articulo) ?>"
 size=10 style="display: none" alt="{datatype: 'integer', maxLength: 20, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['articulo']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['articulo']['symbol_fmt']; ?>, allowNegative: true, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['articulo']['format_neg'] ? "'suffix'" : "'prefix'") ?>, enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php
$aRecData['articulo'] = $this->articulo;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_vehiculos_mob']['Lookup_articulo']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_vehiculos_mob']['Lookup_articulo'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_vehiculos_mob']['Lookup_articulo']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_vehiculos_mob']['Lookup_articulo'] = array(); 
    }

   $old_value_fecha_ingreso = $this->fecha_ingreso;
   $old_value_fecha_ingreso_hora = $this->fecha_ingreso_hora;
   $old_value_fecha_salida = $this->fecha_salida;
   $old_value_fecha_salida_hora = $this->fecha_salida_hora;
   $old_value_ultimo_km = $this->ultimo_km;
   $old_value_propietario = $this->propietario;
   $old_value_modelo = $this->modelo;
   $old_value_articulo = $this->articulo;
   $old_value_cantid = $this->cantid;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("articulo");

   $unformatted_value_fecha_ingreso = $this->fecha_ingreso;
   $unformatted_value_fecha_ingreso_hora = $this->fecha_ingreso_hora;
   $unformatted_value_fecha_salida = $this->fecha_salida;
   $unformatted_value_fecha_salida_hora = $this->fecha_salida_hora;
   $unformatted_value_ultimo_km = $this->ultimo_km;
   $unformatted_value_propietario = $this->propietario;
   $unformatted_value_modelo = $this->modelo;
   $unformatted_value_articulo = $this->articulo;
   $unformatted_value_cantid = $this->cantid;

   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT idarticulo, referencia_anter + ' ' + nombre FROM articulo WHERE (centrocost = " . $_SESSION['usr_empresa'] . ") AND idarticulo = " . substr($this->Db->qstr($this->articulo), 1, -1) . " ORDER BY referencia_anter, ' ', nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT idarticulo, concat(referencia_anter, ' ', nombre) FROM articulo WHERE (centrocost = " . $_SESSION['usr_empresa'] . ") AND idarticulo = " . substr($this->Db->qstr($this->articulo), 1, -1) . " ORDER BY referencia_anter, ' ', nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT idarticulo, referencia_anter&' '&nombre FROM articulo WHERE (centrocost = " . $_SESSION['usr_empresa'] . ") AND idarticulo = " . substr($this->Db->qstr($this->articulo), 1, -1) . " ORDER BY referencia_anter, ' ', nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT idarticulo, referencia_anter||' '||nombre FROM articulo WHERE (centrocost = " . $_SESSION['usr_empresa'] . ") AND idarticulo = " . substr($this->Db->qstr($this->articulo), 1, -1) . " ORDER BY referencia_anter, ' ', nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT idarticulo, convert(char,referencia_anter) + ' ' + nombre FROM articulo WHERE (centrocost = " . $_SESSION['usr_empresa'] . ") AND idarticulo = " . substr($this->Db->qstr($this->articulo), 1, -1) . " ORDER BY referencia_anter, ' ', nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT idarticulo, char(referencia_anter)||' '||nombre FROM articulo WHERE (centrocost = " . $_SESSION['usr_empresa'] . ") AND idarticulo = " . substr($this->Db->qstr($this->articulo), 1, -1) . " ORDER BY referencia_anter, ' ', nombre";
   }
   else
   {
       $nm_comando = "SELECT idarticulo, referencia_anter||' '||nombre FROM articulo WHERE (centrocost = " . $_SESSION['usr_empresa'] . ") AND idarticulo = " . substr($this->Db->qstr($this->articulo), 1, -1) . " ORDER BY referencia_anter, ' ', nombre";
   }

   $this->fecha_ingreso = $old_value_fecha_ingreso;
   $this->fecha_ingreso_hora = $old_value_fecha_ingreso_hora;
   $this->fecha_salida = $old_value_fecha_salida;
   $this->fecha_salida_hora = $old_value_fecha_salida_hora;
   $this->ultimo_km = $old_value_ultimo_km;
   $this->propietario = $old_value_propietario;
   $this->modelo = $old_value_modelo;
   $this->articulo = $old_value_articulo;
   $this->cantid = $old_value_cantid;

   if ('' != $this->articulo && '' != $this->articulo && '' != $this->articulo && '' != $this->articulo && '' != $this->articulo && '' != $this->articulo && '' != $this->articulo)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_vehiculos_mob']['Lookup_articulo'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_articulo])) ? $aLookup[0][$unformatted_value_articulo] : '';
$articulo_look = (isset($aLookup[0][$unformatted_value_articulo])) ? $aLookup[0][$unformatted_value_articulo] : '';
?>
<select id="id_ac_articulo" class="scFormObjectOdd sc-ui-autocomp-articulo css_articulo_obj"><?php if ('' != $unformatted_value_articulo) { ?><option value="<?php echo $unformatted_value_articulo ?>" selected><?php echo $sAutocompValue ?></option><?php } ?></select></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_articulo_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_articulo_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['cantid']))
    {
        $this->nm_new_label['cantid'] = "Cantidad";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $cantid = $this->cantid;
   $sStyleHidden_cantid = '';
   if (isset($this->nmgp_cmp_hidden['cantid']) && $this->nmgp_cmp_hidden['cantid'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['cantid']);
       $sStyleHidden_cantid = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_cantid = 'display: none;';
   $sStyleReadInp_cantid = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['cantid']) && $this->nmgp_cmp_readonly['cantid'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['cantid']);
       $sStyleReadLab_cantid = '';
       $sStyleReadInp_cantid = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['cantid']) && $this->nmgp_cmp_hidden['cantid'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="cantid" value="<?php echo $this->form_encode_input($cantid) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_cantid_line" id="hidden_field_data_cantid" style="<?php echo $sStyleHidden_cantid; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_cantid_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_cantid_label"><span id="id_label_cantid"><?php echo $this->nm_new_label['cantid']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["cantid"]) &&  $this->nmgp_cmp_readonly["cantid"] == "on") { 

 ?>
<input type="hidden" name="cantid" value="<?php echo $this->form_encode_input($cantid) . "\">" . $cantid . ""; ?>
<?php } else { ?>
<span id="id_read_on_cantid" class="sc-ui-readonly-cantid css_cantid_line" style="<?php echo $sStyleReadLab_cantid; ?>"><?php echo $this->form_encode_input($this->cantid); ?></span><span id="id_read_off_cantid" class="css_read_off_cantid" style="white-space: nowrap;<?php echo $sStyleReadInp_cantid; ?>">
 <input class="sc-js-input scFormObjectOdd css_cantid_obj" style="" id="id_sc_field_cantid" type=text name="cantid" value="<?php echo $this->form_encode_input($cantid) ?>"
 size=10 alt="{datatype: 'decimal', maxLength: 20, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['cantid']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['cantid']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['cantid']['symbol_fmt']; ?>, manualDecimals: false, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['cantid']['format_neg'] ? "'suffix'" : "'prefix'") ?>, enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_cantid_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_cantid_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['boton_insertar']))
    {
        $this->nm_new_label['boton_insertar'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $boton_insertar = $this->boton_insertar;
   $sStyleHidden_boton_insertar = '';
   if (isset($this->nmgp_cmp_hidden['boton_insertar']) && $this->nmgp_cmp_hidden['boton_insertar'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['boton_insertar']);
       $sStyleHidden_boton_insertar = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_boton_insertar = 'display: none;';
   $sStyleReadInp_boton_insertar = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['boton_insertar']) && $this->nmgp_cmp_readonly['boton_insertar'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['boton_insertar']);
       $sStyleReadLab_boton_insertar = '';
       $sStyleReadInp_boton_insertar = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['boton_insertar']) && $this->nmgp_cmp_hidden['boton_insertar'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="boton_insertar" value="<?php echo $this->form_encode_input($boton_insertar) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_boton_insertar_line" id="hidden_field_data_boton_insertar" style="<?php echo $sStyleHidden_boton_insertar; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_boton_insertar_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_boton_insertar_label"><span id="id_label_boton_insertar"><?php echo $this->nm_new_label['boton_insertar']; ?></span></span><br><span id="id_ajax_label_boton_insertar"><?php echo $boton_insertar?></span>
<input type="hidden" name="boton_insertar" value="<?php echo $this->form_encode_input($boton_insertar); ?>">
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_boton_insertar_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_boton_insertar_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_boton_insertar_dumb = ('' == $sStyleHidden_boton_insertar) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_boton_insertar_dumb" style="<?php echo $sStyleHidden_boton_insertar_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_7"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_7"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_7" class="scFormTable" width="100%" style="height: 100%;"><?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['servicios_articulos']))
    {
        $this->nm_new_label['servicios_articulos'] = "ORDEN DE TRABAJO";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $servicios_articulos = $this->servicios_articulos;
   $sStyleHidden_servicios_articulos = '';
   if (isset($this->nmgp_cmp_hidden['servicios_articulos']) && $this->nmgp_cmp_hidden['servicios_articulos'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['servicios_articulos']);
       $sStyleHidden_servicios_articulos = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_servicios_articulos = 'display: none;';
   $sStyleReadInp_servicios_articulos = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['servicios_articulos']) && $this->nmgp_cmp_readonly['servicios_articulos'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['servicios_articulos']);
       $sStyleReadLab_servicios_articulos = '';
       $sStyleReadInp_servicios_articulos = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['servicios_articulos']) && $this->nmgp_cmp_hidden['servicios_articulos'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="servicios_articulos" value="<?php echo $this->form_encode_input($servicios_articulos) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_servicios_articulos_line" id="hidden_field_data_servicios_articulos" style="<?php echo $sStyleHidden_servicios_articulos; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td width="100%" class="scFormDataFontOdd css_servicios_articulos_line" style="vertical-align: top;padding: 0px">
<?php
 if (isset($_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_vehiculos_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_servicios_articulos'] ]) && '' != $_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_vehiculos_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_servicios_articulos'] ]) {
     $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_vehiculos_mob']['form_flota_taller_orden_trabajo_mob_script_case_init'] = $_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_vehiculos_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_servicios_articulos'] ];
 }
 else {
     $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_vehiculos_mob']['form_flota_taller_orden_trabajo_mob_script_case_init'] = $this->Ini->sc_page;
 }
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_vehiculos_mob']['form_flota_taller_orden_trabajo_mob_script_case_init'] ]['form_flota_taller_orden_trabajo_mob']['embutida_proc']  = false;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_vehiculos_mob']['form_flota_taller_orden_trabajo_mob_script_case_init'] ]['form_flota_taller_orden_trabajo_mob']['embutida_form']  = true;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_vehiculos_mob']['form_flota_taller_orden_trabajo_mob_script_case_init'] ]['form_flota_taller_orden_trabajo_mob']['embutida_call']  = true;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_vehiculos_mob']['form_flota_taller_orden_trabajo_mob_script_case_init'] ]['form_flota_taller_orden_trabajo_mob']['embutida_multi'] = false;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_vehiculos_mob']['form_flota_taller_orden_trabajo_mob_script_case_init'] ]['form_flota_taller_orden_trabajo_mob']['embutida_liga_form_insert'] = 'off';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_vehiculos_mob']['form_flota_taller_orden_trabajo_mob_script_case_init'] ]['form_flota_taller_orden_trabajo_mob']['embutida_liga_form_update'] = 'off';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_vehiculos_mob']['form_flota_taller_orden_trabajo_mob_script_case_init'] ]['form_flota_taller_orden_trabajo_mob']['embutida_liga_form_delete'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_vehiculos_mob']['form_flota_taller_orden_trabajo_mob_script_case_init'] ]['form_flota_taller_orden_trabajo_mob']['embutida_liga_form_btn_nav'] = 'off';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_vehiculos_mob']['form_flota_taller_orden_trabajo_mob_script_case_init'] ]['form_flota_taller_orden_trabajo_mob']['embutida_liga_grid_edit'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_vehiculos_mob']['form_flota_taller_orden_trabajo_mob_script_case_init'] ]['form_flota_taller_orden_trabajo_mob']['embutida_liga_grid_edit_link'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_vehiculos_mob']['form_flota_taller_orden_trabajo_mob_script_case_init'] ]['form_flota_taller_orden_trabajo_mob']['embutida_liga_qtd_reg'] = '10';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_vehiculos_mob']['form_flota_taller_orden_trabajo_mob_script_case_init'] ]['form_flota_taller_orden_trabajo_mob']['embutida_liga_tp_pag'] = 'parcial';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_vehiculos_mob']['form_flota_taller_orden_trabajo_mob_script_case_init'] ]['form_flota_taller_orden_trabajo_mob']['embutida_parms'] = "NM_btn_insert*scinN*scoutNM_btn_update*scinN*scoutNM_btn_delete*scinS*scoutNM_btn_navega*scinN*scout";
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_vehiculos_mob']['form_flota_taller_orden_trabajo_mob_script_case_init'] ]['form_flota_taller_orden_trabajo_mob']['foreign_key']['taller_vehiculo_id'] = $this->nmgp_dados_form['id'];
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_vehiculos_mob']['form_flota_taller_orden_trabajo_mob_script_case_init'] ]['form_flota_taller_orden_trabajo_mob']['where_filter'] = "taller_vehiculo_id = " . $this->nmgp_dados_form['id'] . "";
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_vehiculos_mob']['form_flota_taller_orden_trabajo_mob_script_case_init'] ]['form_flota_taller_orden_trabajo_mob']['where_detal']  = "taller_vehiculo_id = " . $this->nmgp_dados_form['id'] . "";
 if ($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_vehiculos_mob']['form_flota_taller_orden_trabajo_mob_script_case_init'] ]['form_flota_taller_vehiculos_mob']['total'] < 0)
 {
     $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_vehiculos_mob']['form_flota_taller_orden_trabajo_mob_script_case_init'] ]['form_flota_taller_orden_trabajo_mob']['where_filter'] = "1 <> 1";
 }
 $sDetailSrc = ('novo' == $this->nmgp_opcao) ? 'form_flota_taller_vehiculos_mob_empty.htm' : $this->Ini->link_form_flota_taller_orden_trabajo_mob_edit . '?script_case_init=' . $this->form_encode_input($this->Ini->sc_page) . '&script_case_session=' . session_id() . '&script_case_detail=Y&sc_ifr_height=330';
 foreach ($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_vehiculos_mob']['form_flota_taller_orden_trabajo_mob_script_case_init'] ]['form_flota_taller_orden_trabajo_mob'] as $i => $v)
 {
     $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_vehiculos_mob']['form_flota_taller_orden_trabajo_mob_script_case_init'] ]['form_flota_taller_orden_trabajo'][$i] = $v;
 }
if (isset($this->Ini->sc_lig_target['C_@scinf_servicios_articulos']) && 'nmsc_iframe_liga_form_flota_taller_orden_trabajo_mob' != $this->Ini->sc_lig_target['C_@scinf_servicios_articulos'])
{
    if ('novo' != $this->nmgp_opcao)
    {
        $sDetailSrc .= '&under_dashboard=1&dashboard_app=' . $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_vehiculos_mob']['dashboard_info']['dashboard_app'] . '&own_widget=' . $this->Ini->sc_lig_target['C_@scinf_servicios_articulos'] . '&parent_widget=' . $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_vehiculos_mob']['dashboard_info']['own_widget'];
        $sDetailSrc  = $this->addUrlParam($sDetailSrc, 'script_case_init', $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_vehiculos_mob']['form_flota_taller_orden_trabajo_mob_script_case_init']);
    }
?>
<script type="text/javascript">
$(function() {
    scOpenMasterDetail("<?php echo $this->Ini->sc_lig_target['C_@scinf_servicios_articulos'] ?>", "<?php echo $sDetailSrc; ?>");
});
</script>
<?php
}
else
{
?>
<iframe border="0" id="nmsc_iframe_liga_form_flota_taller_orden_trabajo_mob"  marginWidth="0" marginHeight="0" frameborder="0" valign="top" height="330" width="100%" name="nmsc_iframe_liga_form_flota_taller_orden_trabajo_mob"  scrolling="auto" src="<?php echo $sDetailSrc; ?>"></iframe>
<?php
}
?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_servicios_articulos_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_servicios_articulos_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






   </tr>
</TABLE></div><!-- bloco_f -->
   </td></tr></table>
   </div>
</td></tr>
</td></tr>
<tr id="sc-id-required-row"><td class="scFormPageText">
<span class="scFormRequiredOddColor">* <?php echo $this->Ini->Nm_lang['lang_othr_reqr']; ?></span>
</td></tr> 
<tr><td>
<?php
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_vehiculos_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_vehiculos_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_vehiculos_mob']['run_iframe'] != "R")
{
?>
    <table style="border-collapse: collapse; border-width: 0px; width: 100%"><tr><td class="scFormToolbar" style="padding: 0px; spacing: 0px">
    <table style="border-collapse: collapse; border-width: 0px; width: 100%">
    <tr> 
     <td nowrap align="left" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_vehiculos_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_vehiculos_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_vehiculos_mob']['run_iframe'] != "R")
{
    $NM_btn = false;
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['first'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "binicio", "scBtnFn_sys_format_ini()", "scBtnFn_sys_format_ini()", "sc_b_ini_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Ctrl + Shift + &#8592;)", "sc-unique-btn-28", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['back'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bretorna", "scBtnFn_sys_format_ret()", "scBtnFn_sys_format_ret()", "sc_b_ret_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Ctrl + &#8592;)", "sc-unique-btn-29", "", "");?>
 
<?php
        $NM_btn = true;
    }
if ($opcao_botoes != "novo" && $this->nmgp_botoes['summary'] == "on")
{
?> 
     <span nowrap id="sc_b_summary_b" class="scFormToolbarPadding"></span> 
<?php 
}
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['forward'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bavanca", "scBtnFn_sys_format_ava()", "scBtnFn_sys_format_ava()", "sc_b_avc_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Ctrl + &#8594;)", "sc-unique-btn-30", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['last'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bfinal", "scBtnFn_sys_format_fim()", "scBtnFn_sys_format_fim()", "sc_b_fim_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Ctrl + Shift + &#8594;)", "sc-unique-btn-31", "", "");?>
 
<?php
        $NM_btn = true;
    }
?> 
     </td> 
     <td nowrap align="center" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php 
?> 
     </td> 
     <td nowrap align="right" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php 
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_vehiculos_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_vehiculos_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_vehiculos_mob']['run_iframe'] != "R")
{
?>
   </td></tr> 
   </table> 
   </td></tr></table> 
<?php
}
?>
<?php
if (!$NM_btn && isset($NM_ult_sep))
{
    echo "    <script language=\"javascript\">";
    echo "      document.getElementById('" .  $NM_ult_sep . "').style.display='none';";
    echo "    </script>";
}
unset($NM_ult_sep);
?>
<?php if ('novo' != $this->nmgp_opcao || $this->Embutida_form) { ?><script>nav_atualiza(Nav_permite_ret, Nav_permite_ava, 'b');</script><?php } ?>
<?php if (('novo' != $this->nmgp_opcao || $this->Embutida_form) && !$this->nmgp_form_empty && $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_vehiculos_mob']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_vehiculos_mob']['run_iframe'] != "F") { if ('parcial' == $this->form_paginacao) {?><script>summary_atualiza(<?php echo ($_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_vehiculos_mob']['reg_start'] + 1). ", " . $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_vehiculos_mob']['reg_qtd'] . ", " . ($_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_vehiculos_mob']['total'] + 1)?>);</script><?php }} ?>
<?php if (('novo' != $this->nmgp_opcao || $this->Embutida_form) && !$this->nmgp_form_empty && $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_vehiculos_mob']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_vehiculos_mob']['run_iframe'] != "F") { if ('total' == $this->form_paginacao) {?><script>summary_atualiza(1, <?php echo $this->sc_max_reg . ", " . $this->sc_max_reg?>);</script><?php }} ?>
</td></tr> 
</table> 
</div> 
</td> 
</tr> 
</table> 

<div id="id_debug_window" style="display: none; position: absolute; left: 50px; top: 50px"><table class="scFormMessageTable">
<tr><td class="scFormMessageTitle"><?php echo nmButtonOutput($this->arr_buttons, "berrm_clse", "scAjaxHideDebug()", "scAjaxHideDebug()", "", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
&nbsp;&nbsp;Output</td></tr>
<tr><td class="scFormMessageMessage" style="padding: 0px; vertical-align: top"><div style="padding: 2px; height: 200px; width: 350px; overflow: auto" id="id_debug_text"></div></td></tr>
</table></div>

</form> 
<script> 
<?php
 $NM_pag_atual = "form_flota_taller_vehiculos_mob_form0";
 if (isset($this->nmgp_ancora) && $this->nmgp_ancora != "")
 {
     $NM_pag_atual = "form_flota_taller_vehiculos_mob_form" . $this->nmgp_ancora;
 }
?>
<?php
if (!$this->nmgp_form_empty) {
?>
  document.getElementById('<?php echo $NM_pag_atual; ?>').style.width='';
  document.getElementById('<?php echo $NM_pag_atual; ?>').style.height='';
  document.getElementById('<?php echo $NM_pag_atual; ?>').style.display='';
  document.getElementById('<?php echo $NM_pag_atual; ?>').style.overflow='visible';
<?php
}
else {
?>
  $(".sc-ui-page-tab-line").hide();
  $("#sc-id-required-row").hide();
<?php
}
?>
</script> 
<script> 
<?php
  $nm_sc_blocos_da_pag = array(0,1,2,3,4,5,6,7);

  foreach ($this->Ini->nm_hidden_blocos as $bloco => $hidden)
  {
      if ($hidden == "off" && in_array($bloco, $nm_sc_blocos_da_pag))
      {
          echo "document.getElementById('hidden_bloco_" . $bloco . "').style.visibility = 'hidden';";
          if (isset($nm_sc_blocos_aba[$bloco]))
          {
               echo "document.getElementById('id_tabs_" . $nm_sc_blocos_aba[$bloco] . "_" . $bloco . "').style.display = 'none';";
          }
      }
  }
?>
$(window).bind("load", function() {
<?php
  $nm_sc_blocos_da_pag = array(0,1,2,3,4,5,6,7);

  foreach ($this->Ini->nm_hidden_blocos as $bloco => $hidden)
  {
      if ($hidden == "off" && in_array($bloco, $nm_sc_blocos_da_pag))
      {
          echo "document.getElementById('hidden_bloco_" . $bloco . "').style.display = 'none';";
          echo "document.getElementById('hidden_bloco_" . $bloco . "').style.visibility = '';";
      }
  }
?>
});
</script> 
<script>
<?php
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_vehiculos_mob']['masterValue']))
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_vehiculos_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_vehiculos_mob']['dashboard_info']['under_dashboard']) {
?>
var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_vehiculos_mob']['dashboard_info']['parent_widget']; ?>']");
if (dbParentFrame && dbParentFrame[0] && dbParentFrame[0].contentWindow.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_vehiculos_mob']['masterValue'] as $cmp_master => $val_master)
        {
?>
    dbParentFrame[0].contentWindow.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_vehiculos_mob']['masterValue']);
?>
}
<?php
    }
    else {
?>
if (parent && parent.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_vehiculos_mob']['masterValue'] as $cmp_master => $val_master)
        {
?>
    parent.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_vehiculos_mob']['masterValue']);
?>
}
<?php
    }
}
?>
function updateHeaderFooter(sFldName, sFldValue)
{
  if (sFldValue[0] && sFldValue[0]["value"])
  {
    sFldValue = sFldValue[0]["value"];
  }
}
</script>
<?php
if (isset($_POST['master_nav']) && 'on' == $_POST['master_nav'])
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_vehiculos_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_vehiculos_mob']['dashboard_info']['under_dashboard']) {
?>
<script>
 var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_vehiculos_mob']['dashboard_info']['parent_widget']; ?>']");
 dbParentFrame[0].contentWindow.scAjaxDetailStatus("form_flota_taller_vehiculos_mob");
</script>
<?php
    }
    else {
        $sTamanhoIframe = isset($_POST['sc_ifr_height']) && '' != $_POST['sc_ifr_height'] ? '"' . $_POST['sc_ifr_height'] . '"' : '$(document).innerHeight()';
?>
<script>
 parent.scAjaxDetailStatus("form_flota_taller_vehiculos_mob");
 parent.scAjaxDetailHeight("form_flota_taller_vehiculos_mob", <?php echo $sTamanhoIframe; ?>);
</script>
<?php
    }
}
elseif (isset($_GET['script_case_detail']) && 'Y' == $_GET['script_case_detail'])
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_vehiculos_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_vehiculos_mob']['dashboard_info']['under_dashboard']) {
    }
    else {
    $sTamanhoIframe = isset($_GET['sc_ifr_height']) && '' != $_GET['sc_ifr_height'] ? '"' . $_GET['sc_ifr_height'] . '"' : '$(document).innerHeight()';
?>
<script>
 if (0 == <?php echo $sTamanhoIframe; ?>) {
  setTimeout(function() {
   parent.scAjaxDetailHeight("form_flota_taller_vehiculos_mob", <?php echo $sTamanhoIframe; ?>);
  }, 100);
 }
 else {
  parent.scAjaxDetailHeight("form_flota_taller_vehiculos_mob", <?php echo $sTamanhoIframe; ?>);
 }
</script>
<?php
    }
}
?>
<?php
if (isset($this->NM_ajax_info['displayMsg']) && $this->NM_ajax_info['displayMsg'])
{
    $isToast   = isset($this->NM_ajax_info['displayMsgToast']) && $this->NM_ajax_info['displayMsgToast'] ? 'true' : 'false';
    $toastType = $isToast && isset($this->NM_ajax_info['displayMsgToastType']) ? $this->NM_ajax_info['displayMsgToastType'] : '';
?>
<script type="text/javascript">
_scAjaxShowMessage({title: scMsgDefTitle, message: "<?php echo $this->NM_ajax_info['displayMsgTxt']; ?>", isModal: false, timeout: sc_ajaxMsgTime, showButton: false, buttonLabel: "Ok", topPos: 0, leftPos: 0, width: 0, height: 0, redirUrl: "", redirTarget: "", redirParam: "", showClose: false, showBodyIcon: true, isToast: <?php echo $isToast ?>, toastPos: "", type: "<?php echo $toastType ?>"});
</script>
<?php
}
?>
<?php
if ('' != $this->scFormFocusErrorName)
{
?>
<script>
scAjaxFocusError();
</script>
<?php
}
?>
<script type='text/javascript'>
bLigEditLookupCall = <?php if ($this->lig_edit_lookup_call) { ?>true<?php } else { ?>false<?php } ?>;
function scLigEditLookupCall()
{
<?php
if ($this->lig_edit_lookup && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_vehiculos_mob']['sc_modal']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_vehiculos_mob']['sc_modal'])
{
?>
  parent.<?php echo $this->lig_edit_lookup_cb; ?>(<?php echo $this->lig_edit_lookup_row; ?>);
<?php
}
elseif ($this->lig_edit_lookup)
{
?>
  opener.<?php echo $this->lig_edit_lookup_cb; ?>(<?php echo $this->lig_edit_lookup_row; ?>);
<?php
}
?>
}
if (bLigEditLookupCall)
{
  scLigEditLookupCall();
}
<?php
if (isset($this->redir_modal) && !empty($this->redir_modal))
{
    echo $this->redir_modal;
}
?>
</script>
<?php
if ($this->nmgp_form_empty) {
?>
<script type="text/javascript">
scAjax_displayEmptyForm();
</script>
<?php
}
?>
<script type="text/javascript">
	function scBtnFn_sys_format_inc() {
		if ($("#sc_b_new_t.sc-unique-btn-1").length && $("#sc_b_new_t.sc-unique-btn-1").is(":visible")) {
			nm_move ('novo');
			 return;
		}
		if ($("#sc_b_ins_t.sc-unique-btn-2").length && $("#sc_b_ins_t.sc-unique-btn-2").is(":visible")) {
			nm_atualiza ('incluir');
			 return;
		}
		if ($("#sc_b_new_t.sc-unique-btn-16").length && $("#sc_b_new_t.sc-unique-btn-16").is(":visible")) {
			nm_move ('novo');
			 return;
		}
		if ($("#sc_b_ins_t.sc-unique-btn-17").length && $("#sc_b_ins_t.sc-unique-btn-17").is(":visible")) {
			nm_atualiza ('incluir');
			 return;
		}
	}
	function scBtnFn_sys_format_cnl() {
		if ($("#sc_b_sai_t.sc-unique-btn-3").length && $("#sc_b_sai_t.sc-unique-btn-3").is(":visible")) {
			<?php echo $this->NM_cancel_insert_new ?> document.F5.submit();
			 return;
		}
		if ($("#sc_b_sai_t.sc-unique-btn-18").length && $("#sc_b_sai_t.sc-unique-btn-18").is(":visible")) {
			<?php echo $this->NM_cancel_insert_new ?> document.F5.submit();
			 return;
		}
	}
	function scBtnFn_sys_format_alt() {
		if ($("#sc_b_upd_t.sc-unique-btn-4").length && $("#sc_b_upd_t.sc-unique-btn-4").is(":visible")) {
			nm_atualiza ('alterar');
			 return;
		}
		if ($("#sc_b_upd_t.sc-unique-btn-19").length && $("#sc_b_upd_t.sc-unique-btn-19").is(":visible")) {
			nm_atualiza ('alterar');
			 return;
		}
	}
	function scBtnFn_sys_separator() {
		if ($("#sys_separator.sc-unique-btn-5").length && $("#sys_separator.sc-unique-btn-5").is(":visible")) {
			return false;
			 return;
		}
		if ($("#sys_separator.sc-unique-btn-21").length && $("#sys_separator.sc-unique-btn-21").is(":visible")) {
			return false;
			 return;
		}
	}
	function scBtnFn_solicitar_pedido() {
		if ($("#sc_solicitar_pedido_top").length && $("#sc_solicitar_pedido_top").is(":visible")) {
			sc_btn_solicitar_pedido()
			 return;
		}
	}
	function scBtnFn_sys_format_exc() {
		if ($("#sc_b_del_t.sc-unique-btn-6").length && $("#sc_b_del_t.sc-unique-btn-6").is(":visible")) {
			nm_atualiza ('excluir');
			 return;
		}
		if ($("#sc_b_del_t.sc-unique-btn-20").length && $("#sc_b_del_t.sc-unique-btn-20").is(":visible")) {
			nm_atualiza ('excluir');
			 return;
		}
	}
	function scBtnFn_sys_format_hlp() {
		if ($("#sc_b_hlp_t").length && $("#sc_b_hlp_t").is(":visible")) {
			window.open('<?php echo $this->url_webhelp; ?>', '', 'resizable, scrollbars'); 
			 return;
		}
	}
	function scBtnFn_sys_format_sai() {
		if ($("#sc_b_sai_t.sc-unique-btn-7").length && $("#sc_b_sai_t.sc-unique-btn-7").is(":visible")) {
			document.F5.action='<?php echo $nm_url_saida; ?>'; document.F5.submit();
			 return;
		}
		if ($("#sc_b_sai_t.sc-unique-btn-8").length && $("#sc_b_sai_t.sc-unique-btn-8").is(":visible")) {
			document.F5.action='<?php echo $nm_url_saida; ?>'; document.F5.submit();
			 return;
		}
		if ($("#sc_b_sai_t.sc-unique-btn-9").length && $("#sc_b_sai_t.sc-unique-btn-9").is(":visible")) {
			document.F6.action='<?php echo $nm_url_saida; ?>'; document.F6.submit(); return false;
			 return;
		}
		if ($("#sc_b_sai_t.sc-unique-btn-10").length && $("#sc_b_sai_t.sc-unique-btn-10").is(":visible")) {
			document.F6.action='<?php echo $nm_url_saida; ?>'; document.F6.submit(); return false;
			 return;
		}
		if ($("#sc_b_sai_t.sc-unique-btn-11").length && $("#sc_b_sai_t.sc-unique-btn-11").is(":visible")) {
			document.F6.action='<?php echo $nm_url_saida; ?>'; document.F6.submit(); return false;
			 return;
		}
		if ($("#sc_b_sai_t.sc-unique-btn-23").length && $("#sc_b_sai_t.sc-unique-btn-23").is(":visible")) {
			document.F5.action='<?php echo $nm_url_saida; ?>'; document.F5.submit();
			 return;
		}
		if ($("#sc_b_sai_t.sc-unique-btn-24").length && $("#sc_b_sai_t.sc-unique-btn-24").is(":visible")) {
			document.F5.action='<?php echo $nm_url_saida; ?>'; document.F5.submit();
			 return;
		}
		if ($("#sc_b_sai_t.sc-unique-btn-25").length && $("#sc_b_sai_t.sc-unique-btn-25").is(":visible")) {
			document.F6.action='<?php echo $nm_url_saida; ?>'; document.F6.submit(); return false;
			 return;
		}
		if ($("#sc_b_sai_t.sc-unique-btn-26").length && $("#sc_b_sai_t.sc-unique-btn-26").is(":visible")) {
			document.F6.action='<?php echo $nm_url_saida; ?>'; document.F6.submit(); return false;
			 return;
		}
		if ($("#sc_b_sai_t.sc-unique-btn-27").length && $("#sc_b_sai_t.sc-unique-btn-27").is(":visible")) {
			document.F6.action='<?php echo $nm_url_saida; ?>'; document.F6.submit(); return false;
			 return;
		}
	}
	function scBtnFn_sys_GridPermiteSeq() {
		if ($("#brec_b").length && $("#brec_b").is(":visible")) {
			nm_navpage(document.F1.nmgp_rec_b.value, 'P'); document.F1.nmgp_rec_b.value = '';
			 return;
		}
	}
	function scBtnFn_sys_format_ini() {
		if ($("#sc_b_ini_b.sc-unique-btn-12").length && $("#sc_b_ini_b.sc-unique-btn-12").is(":visible")) {
			nm_move ('inicio');
			 return;
		}
		if ($("#sc_b_ini_b.sc-unique-btn-28").length && $("#sc_b_ini_b.sc-unique-btn-28").is(":visible")) {
			nm_move ('inicio');
			 return;
		}
	}
	function scBtnFn_sys_format_ret() {
		if ($("#sc_b_ret_b.sc-unique-btn-13").length && $("#sc_b_ret_b.sc-unique-btn-13").is(":visible")) {
			nm_move ('retorna');
			 return;
		}
		if ($("#sc_b_ret_b.sc-unique-btn-29").length && $("#sc_b_ret_b.sc-unique-btn-29").is(":visible")) {
			nm_move ('retorna');
			 return;
		}
	}
	function scBtnFn_sys_format_ava() {
		if ($("#sc_b_avc_b.sc-unique-btn-14").length && $("#sc_b_avc_b.sc-unique-btn-14").is(":visible")) {
			nm_move ('avanca');
			 return;
		}
		if ($("#sc_b_avc_b.sc-unique-btn-30").length && $("#sc_b_avc_b.sc-unique-btn-30").is(":visible")) {
			nm_move ('avanca');
			 return;
		}
	}
	function scBtnFn_sys_format_fim() {
		if ($("#sc_b_fim_b.sc-unique-btn-15").length && $("#sc_b_fim_b.sc-unique-btn-15").is(":visible")) {
			nm_move ('final');
			 return;
		}
		if ($("#sc_b_fim_b.sc-unique-btn-31").length && $("#sc_b_fim_b.sc-unique-btn-31").is(":visible")) {
			nm_move ('final');
			 return;
		}
	}
	function scBtnFn_sys_format_copy() {
		if ($("#sc_b_clone_t.sc-unique-btn-22").length && $("#sc_b_clone_t.sc-unique-btn-22").is(":visible")) {
			nm_move ('clone');
			 return;
		}
	}
</script>
<script type="text/javascript">
$(function() {
 $("#sc-id-mobile-in").mouseover(function() {
  $(this).css("cursor", "pointer");
 }).click(function() {
  scMobileDisplayControl("in");
 });
 $("#sc-id-mobile-out").mouseover(function() {
  $(this).css("cursor", "pointer");
 }).click(function() {
  scMobileDisplayControl("out");
 });
});
function scMobileDisplayControl(sOption) {
 $("#sc-id-mobile-control").val(sOption);
 nm_atualiza("recarga_mobile");
}
</script>
<?php
       if (isset($_SESSION['scriptcase']['device_mobile']) && $_SESSION['scriptcase']['device_mobile'])
       {
?>
<span id="sc-id-mobile-out"><?php echo $this->Ini->Nm_lang['lang_version_web']; ?></span>
<?php
       }
?>
<?php
$_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_vehiculos_mob']['buttonStatus'] = $this->nmgp_botoes;
?>
<script type="text/javascript">
   function sc_session_redir(url_redir)
   {
       if (window.parent && window.parent.document != window.document && typeof window.parent.sc_session_redir === 'function')
       {
           window.parent.sc_session_redir(url_redir);
       }
       else
       {
           if (window.opener && typeof window.opener.sc_session_redir === 'function')
           {
               window.close();
               window.opener.sc_session_redir(url_redir);
           }
           else
           {
               window.location = url_redir;
           }
       }
   }
</script>
</body> 
</html> 
