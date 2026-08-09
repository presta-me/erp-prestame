<div id="form_traslados_1_mob_form1" style='<?php echo ($this->tabCssClass["form_traslados_1_mob_form1"]['class'] == 'scTabInactive' ? 'display: none; width: 1px; height: 0px; overflow: scroll' : ''); ?>'>
<?php $sc_hidden_no = 1; $sc_hidden_yes = 0; ?>
   <a name="bloco_0"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_2"><!-- bloco_c -->
<?php
   if (!isset($this->nmgp_cmp_hidden['centro_origen']))
   {
       $this->nmgp_cmp_hidden['centro_origen'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['centro_destino']))
   {
       $this->nmgp_cmp_hidden['centro_destino'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['estado']))
   {
       $this->nmgp_cmp_hidden['estado'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['user_autorizo']))
   {
       $this->nmgp_cmp_hidden['user_autorizo'] = 'off';
   }
?>
<TABLE align="center" id="hidden_bloco_2" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;"><?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['prod']))
    {
        $this->nm_new_label['prod'] = "Articulo";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $prod = $this->prod;
   $sStyleHidden_prod = '';
   if (isset($this->nmgp_cmp_hidden['prod']) && $this->nmgp_cmp_hidden['prod'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['prod']);
       $sStyleHidden_prod = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_prod = 'display: none;';
   $sStyleReadInp_prod = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['prod']) && $this->nmgp_cmp_readonly['prod'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['prod']);
       $sStyleReadLab_prod = '';
       $sStyleReadInp_prod = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['prod']) && $this->nmgp_cmp_hidden['prod'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="prod" value="<?php echo $this->form_encode_input($prod) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_prod_line" id="hidden_field_data_prod" style="<?php echo $sStyleHidden_prod; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_prod_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_prod_label" style=""><span id="id_label_prod"><?php echo $this->nm_new_label['prod']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["prod"]) &&  $this->nmgp_cmp_readonly["prod"] == "on") { 

 ?>
<input type="hidden" name="prod" value="<?php echo $this->form_encode_input($prod) . "\">" . $prod . ""; ?>
<?php } else { ?>

<?php
$aRecData['prod'] = $this->prod;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_traslados_1_mob']['Lookup_prod']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_traslados_1_mob']['Lookup_prod'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_traslados_1_mob']['Lookup_prod']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_traslados_1_mob']['Lookup_prod'] = array(); 
    }

   $old_value_fecha = $this->fecha;
   $old_value_fecha_hora = $this->fecha_hora;
   $old_value_centro_origen = $this->centro_origen;
   $old_value_centro_destino = $this->centro_destino;
   $old_value_estado = $this->estado;
   $old_value_prod = $this->prod;
   $old_value_cantidades = $this->cantidades;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("prod");

   $unformatted_value_fecha = $this->fecha;
   $unformatted_value_fecha_hora = $this->fecha_hora;
   $unformatted_value_centro_origen = $this->centro_origen;
   $unformatted_value_centro_destino = $this->centro_destino;
   $unformatted_value_estado = $this->estado;
   $unformatted_value_prod = $this->prod;
   $unformatted_value_cantidades = $this->cantidades;

   $nm_comando = "SELECT idarticulo, Name_exp_2 FROM buscar_articulos WHERE (1 " . $_SESSION['busqueda'] . ") AND idarticulo = " . substr($this->Db->qstr($this->prod), 1, -1) . " ORDER BY Name_exp_2";

   $this->fecha = $old_value_fecha;
   $this->fecha_hora = $old_value_fecha_hora;
   $this->centro_origen = $old_value_centro_origen;
   $this->centro_destino = $old_value_centro_destino;
   $this->estado = $old_value_estado;
   $this->prod = $old_value_prod;
   $this->cantidades = $old_value_cantidades;

   if ('' != $this->prod)
   {
   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->SelectLimit($nm_comando, 10, 0))
   {
       while (!$rs->EOF) 
       { 
              $aLookup[] = array($rs->fields[0] => $rs->fields[1]);
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_traslados_1_mob']['Lookup_prod'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_prod])) ? $aLookup[0][$unformatted_value_prod] : $this->prod;
$prod_look = (isset($aLookup[0][$unformatted_value_prod])) ? $aLookup[0][$unformatted_value_prod] : $this->prod;
?>
<span id="id_read_on_prod" class="sc-ui-readonly-prod css_prod_line" style="<?php echo $sStyleReadLab_prod; ?>"><?php echo $this->form_format_readonly("prod", str_replace("<", "&lt;", $prod_look)); ?></span><span id="id_read_off_prod" class="css_read_off_prod<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_prod; ?>">
 <input class="sc-js-input scFormObjectOdd css_prod_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="display: none;" id="id_sc_field_prod" type=text name="prod" value="<?php echo $this->form_encode_input($prod) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=10"; } ?> style="display: none" alt="{datatype: 'integer', maxLength: 20, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['prod']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['prod']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['prod']['format_neg'] ? "'suffix'" : "'prefix'") ?>, enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php
$aRecData['prod'] = $this->prod;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_traslados_1_mob']['Lookup_prod']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_traslados_1_mob']['Lookup_prod'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_traslados_1_mob']['Lookup_prod']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_traslados_1_mob']['Lookup_prod'] = array(); 
    }

   $old_value_fecha = $this->fecha;
   $old_value_fecha_hora = $this->fecha_hora;
   $old_value_centro_origen = $this->centro_origen;
   $old_value_centro_destino = $this->centro_destino;
   $old_value_estado = $this->estado;
   $old_value_prod = $this->prod;
   $old_value_cantidades = $this->cantidades;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("prod");

   $unformatted_value_fecha = $this->fecha;
   $unformatted_value_fecha_hora = $this->fecha_hora;
   $unformatted_value_centro_origen = $this->centro_origen;
   $unformatted_value_centro_destino = $this->centro_destino;
   $unformatted_value_estado = $this->estado;
   $unformatted_value_prod = $this->prod;
   $unformatted_value_cantidades = $this->cantidades;

   $nm_comando = "SELECT idarticulo, Name_exp_2 FROM buscar_articulos WHERE (1 " . $_SESSION['busqueda'] . ") AND idarticulo = " . substr($this->Db->qstr($this->prod), 1, -1) . " ORDER BY Name_exp_2";

   $this->fecha = $old_value_fecha;
   $this->fecha_hora = $old_value_fecha_hora;
   $this->centro_origen = $old_value_centro_origen;
   $this->centro_destino = $old_value_centro_destino;
   $this->estado = $old_value_estado;
   $this->prod = $old_value_prod;
   $this->cantidades = $old_value_cantidades;

   if ('' != $this->prod)
   {
   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->SelectLimit($nm_comando, 10, 0))
   {
       while (!$rs->EOF) 
       { 
              $aLookup[] = array($rs->fields[0] => $rs->fields[1]);
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_traslados_1_mob']['Lookup_prod'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_prod])) ? $aLookup[0][$unformatted_value_prod] : '';
$prod_look = (isset($aLookup[0][$unformatted_value_prod])) ? $aLookup[0][$unformatted_value_prod] : '';
?>
<input type="text" id="id_ac_prod" name="prod_autocomp" class="scFormObjectOdd sc-ui-autocomp-prod sc-js-input css_prod_obj<?php echo $this->classes_100perc_fields['input'] ?>" size="45" value="<?php echo $sAutocompValue; ?>" alt="{type: 'checkbox', enterTab: true}" /></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_prod_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_prod_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['virtual_und']))
   {
       $this->nm_new_label['virtual_und'] = "Und";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $virtual_und = $this->virtual_und;
   $sStyleHidden_virtual_und = '';
   if (isset($this->nmgp_cmp_hidden['virtual_und']) && $this->nmgp_cmp_hidden['virtual_und'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['virtual_und']);
       $sStyleHidden_virtual_und = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_virtual_und = 'display: none;';
   $sStyleReadInp_virtual_und = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['virtual_und']) && $this->nmgp_cmp_readonly['virtual_und'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['virtual_und']);
       $sStyleReadLab_virtual_und = '';
       $sStyleReadInp_virtual_und = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['virtual_und']) && $this->nmgp_cmp_hidden['virtual_und'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="virtual_und" value="<?php echo $this->form_encode_input($this->virtual_und) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_virtual_und_line" id="hidden_field_data_virtual_und" style="<?php echo $sStyleHidden_virtual_und; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_virtual_und_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_virtual_und_label" style=""><span id="id_label_virtual_und"><?php echo $this->nm_new_label['virtual_und']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["virtual_und"]) &&  $this->nmgp_cmp_readonly["virtual_und"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_traslados_1_mob']['Lookup_virtual_und']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_traslados_1_mob']['Lookup_virtual_und'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_traslados_1_mob']['Lookup_virtual_und']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_traslados_1_mob']['Lookup_virtual_und'] = array(); 
}
if ($this->prod != "" && $this->prod != "")
{ 
   $this->nm_clear_val("prod");
   $this->nm_clear_val("prod");
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_traslados_1_mob']['Lookup_virtual_und']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_traslados_1_mob']['Lookup_virtual_und'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_traslados_1_mob']['Lookup_virtual_und']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_traslados_1_mob']['Lookup_virtual_und'] = array(); 
    }

   $old_value_fecha = $this->fecha;
   $old_value_fecha_hora = $this->fecha_hora;
   $old_value_centro_origen = $this->centro_origen;
   $old_value_centro_destino = $this->centro_destino;
   $old_value_estado = $this->estado;
   $old_value_prod = $this->prod;
   $old_value_cantidades = $this->cantidades;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha = $this->fecha;
   $unformatted_value_fecha_hora = $this->fecha_hora;
   $unformatted_value_centro_origen = $this->centro_origen;
   $unformatted_value_centro_destino = $this->centro_destino;
   $unformatted_value_estado = $this->estado;
   $unformatted_value_prod = $this->prod;
   $unformatted_value_cantidades = $this->cantidades;

   $nm_comando = "(SELECT unidad, (SELECT CONCAT(descripcion, ' (', nemonico,')') FROM medidas WHERE id = unidad) as descripcion FROM articulo where idarticulo = $this->prod AND unidad != '')  UNION  (SELECT un_medida, (SELECT CONCAT(descripcion, ' (', nemonico,')') FROM medidas  WHERE id = un_medida) FROM articulo_presenta where arti_id = $this->prod AND un_medida != '')";

   $this->fecha = $old_value_fecha;
   $this->fecha_hora = $old_value_fecha_hora;
   $this->centro_origen = $old_value_centro_origen;
   $this->centro_destino = $old_value_centro_destino;
   $this->estado = $old_value_estado;
   $this->prod = $old_value_prod;
   $this->cantidades = $old_value_cantidades;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_traslados_1_mob']['Lookup_virtual_und'][] = $rs->fields[0];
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
   $virtual_und_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->virtual_und_1))
          {
              foreach ($this->virtual_und_1 as $tmp_virtual_und)
              {
                  if (trim($tmp_virtual_und) === trim($cadaselect[1])) { $virtual_und_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->virtual_und) === trim($cadaselect[1])) { $virtual_und_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="virtual_und" value="<?php echo $this->form_encode_input($virtual_und) . "\">" . $virtual_und_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_virtual_und();
   $x = 0 ; 
   $virtual_und_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->virtual_und_1))
          {
              foreach ($this->virtual_und_1 as $tmp_virtual_und)
              {
                  if (trim($tmp_virtual_und) === trim($cadaselect[1])) { $virtual_und_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->virtual_und) === trim($cadaselect[1])) { $virtual_und_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($virtual_und_look))
          {
              $virtual_und_look = $this->virtual_und;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_virtual_und\" class=\"css_virtual_und_line\" style=\"" .  $sStyleReadLab_virtual_und . "\">" . $this->form_format_readonly("virtual_und", $this->form_encode_input($virtual_und_look)) . "</span><span id=\"id_read_off_virtual_und\" class=\"css_read_off_virtual_und" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_virtual_und . "\">";
   echo " <span id=\"idAjaxSelect_virtual_und\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_virtual_und_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_virtual_und\" name=\"virtual_und\" size=\"1\" alt=\"{type: 'select', enterTab: true}\">" ; 
   echo "\r" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->virtual_und) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->virtual_und)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_virtual_und_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_virtual_und_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['virtual_codigo']))
    {
        $this->nm_new_label['virtual_codigo'] = "Código de barra";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $virtual_codigo = $this->virtual_codigo;
   $sStyleHidden_virtual_codigo = '';
   if (isset($this->nmgp_cmp_hidden['virtual_codigo']) && $this->nmgp_cmp_hidden['virtual_codigo'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['virtual_codigo']);
       $sStyleHidden_virtual_codigo = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_virtual_codigo = 'display: none;';
   $sStyleReadInp_virtual_codigo = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['virtual_codigo']) && $this->nmgp_cmp_readonly['virtual_codigo'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['virtual_codigo']);
       $sStyleReadLab_virtual_codigo = '';
       $sStyleReadInp_virtual_codigo = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['virtual_codigo']) && $this->nmgp_cmp_hidden['virtual_codigo'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="virtual_codigo" value="<?php echo $this->form_encode_input($virtual_codigo) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_virtual_codigo_line" id="hidden_field_data_virtual_codigo" style="<?php echo $sStyleHidden_virtual_codigo; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_virtual_codigo_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_virtual_codigo_label" style=""><span id="id_label_virtual_codigo"><?php echo $this->nm_new_label['virtual_codigo']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["virtual_codigo"]) &&  $this->nmgp_cmp_readonly["virtual_codigo"] == "on") { 

 ?>
<input type="hidden" name="virtual_codigo" value="<?php echo $this->form_encode_input($virtual_codigo) . "\">" . $virtual_codigo . ""; ?>
<?php } else { ?>
<span id="id_read_on_virtual_codigo" class="sc-ui-readonly-virtual_codigo css_virtual_codigo_line" style="<?php echo $sStyleReadLab_virtual_codigo; ?>"><?php echo $this->form_format_readonly("virtual_codigo", $this->form_encode_input($this->virtual_codigo)); ?></span><span id="id_read_off_virtual_codigo" class="css_read_off_virtual_codigo<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_virtual_codigo; ?>">
 <input class="sc-js-input scFormObjectOdd css_virtual_codigo_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_virtual_codigo" type=text name="virtual_codigo" value="<?php echo $this->form_encode_input($virtual_codigo) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=20"; } ?> maxlength=20 alt="{datatype: 'text', maxLength: 20, allowedChars: '<?php echo $this->allowedCharsCharset("abcdefghijklmnopqrstuvwxyz0123456789áéíóúàèìòùãõâêîôûäëïöüñýÿ¨´`^~ç.,") ?>', lettersCase: '', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_virtual_codigo_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_virtual_codigo_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['cantidades']))
    {
        $this->nm_new_label['cantidades'] = "Cant";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $cantidades = $this->cantidades;
   $sStyleHidden_cantidades = '';
   if (isset($this->nmgp_cmp_hidden['cantidades']) && $this->nmgp_cmp_hidden['cantidades'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['cantidades']);
       $sStyleHidden_cantidades = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_cantidades = 'display: none;';
   $sStyleReadInp_cantidades = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['cantidades']) && $this->nmgp_cmp_readonly['cantidades'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['cantidades']);
       $sStyleReadLab_cantidades = '';
       $sStyleReadInp_cantidades = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['cantidades']) && $this->nmgp_cmp_hidden['cantidades'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="cantidades" value="<?php echo $this->form_encode_input($cantidades) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_cantidades_line" id="hidden_field_data_cantidades" style="<?php echo $sStyleHidden_cantidades; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_cantidades_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_cantidades_label" style=""><span id="id_label_cantidades"><?php echo $this->nm_new_label['cantidades']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["cantidades"]) &&  $this->nmgp_cmp_readonly["cantidades"] == "on") { 

 ?>
<input type="hidden" name="cantidades" value="<?php echo $this->form_encode_input($cantidades) . "\">" . $cantidades . ""; ?>
<?php } else { ?>
<span id="id_read_on_cantidades" class="sc-ui-readonly-cantidades css_cantidades_line" style="<?php echo $sStyleReadLab_cantidades; ?>"><?php echo $this->form_format_readonly("cantidades", $this->form_encode_input($this->cantidades)); ?></span><span id="id_read_off_cantidades" class="css_read_off_cantidades<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_cantidades; ?>">
 <input class="sc-js-input scFormObjectOdd css_cantidades_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_cantidades" type=text name="cantidades" value="<?php echo $this->form_encode_input($cantidades) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=10"; } ?> alt="{datatype: 'decimal', maxLength: 20, precision: 3, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['cantidades']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['cantidades']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['cantidades']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['cantidades']['format_neg'] ? "'suffix'" : "'prefix'") ?>, enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_cantidades_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_cantidades_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['boton_insetar']))
    {
        $this->nm_new_label['boton_insetar'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $boton_insetar = $this->boton_insetar;
   $sStyleHidden_boton_insetar = '';
   if (isset($this->nmgp_cmp_hidden['boton_insetar']) && $this->nmgp_cmp_hidden['boton_insetar'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['boton_insetar']);
       $sStyleHidden_boton_insetar = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_boton_insetar = 'display: none;';
   $sStyleReadInp_boton_insetar = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['boton_insetar']) && $this->nmgp_cmp_readonly['boton_insetar'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['boton_insetar']);
       $sStyleReadLab_boton_insetar = '';
       $sStyleReadInp_boton_insetar = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['boton_insetar']) && $this->nmgp_cmp_hidden['boton_insetar'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="boton_insetar" value="<?php echo $this->form_encode_input($boton_insetar) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_boton_insetar_line" id="hidden_field_data_boton_insetar" style="<?php echo $sStyleHidden_boton_insetar; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_boton_insetar_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_boton_insetar_label" style=""><span id="id_label_boton_insetar"><?php echo $this->nm_new_label['boton_insetar']; ?></span></span><br><span id="id_ajax_label_boton_insetar"><?php echo $boton_insetar?></span>
<input type="hidden" name="boton_insetar" value="<?php echo $this->form_encode_input($boton_insetar); ?>">
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_boton_insetar_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_boton_insetar_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_boton_insetar_dumb = ('' == $sStyleHidden_boton_insetar) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_boton_insetar_dumb" style="<?php echo $sStyleHidden_boton_insetar_dumb; ?>"></TD>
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
       <TD align="" valign="" class="scFormBlockFont"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf3\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_col . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;\" class=\"scFormBlockAlign\">"; } ?>PRODUCTOS<?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "</td></tr></table>"; } ?></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['det']))
    {
        $this->nm_new_label['det'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $det = $this->det;
   $sStyleHidden_det = '';
   if (isset($this->nmgp_cmp_hidden['det']) && $this->nmgp_cmp_hidden['det'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['det']);
       $sStyleHidden_det = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_det = 'display: none;';
   $sStyleReadInp_det = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['det']) && $this->nmgp_cmp_readonly['det'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['det']);
       $sStyleReadLab_det = '';
       $sStyleReadInp_det = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['det']) && $this->nmgp_cmp_hidden['det'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="det" value="<?php echo $this->form_encode_input($det) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_det_line" id="hidden_field_data_det" style="<?php echo $sStyleHidden_det; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td width="100%" class="scFormDataFontOdd css_det_line" style="vertical-align: top;padding: 0px">
<?php
 if (isset($_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_traslados_1_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_det'] ]) && '' != $_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_traslados_1_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_det'] ]) {
     $_SESSION['sc_session'][$this->Ini->sc_page]['form_traslados_1_mob']['form_trasladosdetalle_2_mob_script_case_init'] = $_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_traslados_1_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_det'] ];
 }
 else {
     $_SESSION['sc_session'][$this->Ini->sc_page]['form_traslados_1_mob']['form_trasladosdetalle_2_mob_script_case_init'] = $this->Ini->sc_page;
 }
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_traslados_1_mob']['form_trasladosdetalle_2_mob_script_case_init'] ]['form_trasladosdetalle_2_mob']['embutida_proc']  = false;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_traslados_1_mob']['form_trasladosdetalle_2_mob_script_case_init'] ]['form_trasladosdetalle_2_mob']['embutida_form']  = true;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_traslados_1_mob']['form_trasladosdetalle_2_mob_script_case_init'] ]['form_trasladosdetalle_2_mob']['embutida_call']  = true;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_traslados_1_mob']['form_trasladosdetalle_2_mob_script_case_init'] ]['form_trasladosdetalle_2_mob']['embutida_multi'] = false;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_traslados_1_mob']['form_trasladosdetalle_2_mob_script_case_init'] ]['form_trasladosdetalle_2_mob']['embutida_liga_form_insert'] = 'off';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_traslados_1_mob']['form_trasladosdetalle_2_mob_script_case_init'] ]['form_trasladosdetalle_2_mob']['embutida_liga_form_update'] = 'off';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_traslados_1_mob']['form_trasladosdetalle_2_mob_script_case_init'] ]['form_trasladosdetalle_2_mob']['embutida_liga_form_delete'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_traslados_1_mob']['form_trasladosdetalle_2_mob_script_case_init'] ]['form_trasladosdetalle_2_mob']['embutida_liga_form_btn_nav'] = 'off';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_traslados_1_mob']['form_trasladosdetalle_2_mob_script_case_init'] ]['form_trasladosdetalle_2_mob']['embutida_liga_grid_edit'] = 'off';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_traslados_1_mob']['form_trasladosdetalle_2_mob_script_case_init'] ]['form_trasladosdetalle_2_mob']['embutida_liga_grid_edit_link'] = 'off';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_traslados_1_mob']['form_trasladosdetalle_2_mob_script_case_init'] ]['form_trasladosdetalle_2_mob']['embutida_liga_qtd_reg'] = '10';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_traslados_1_mob']['form_trasladosdetalle_2_mob_script_case_init'] ]['form_trasladosdetalle_2_mob']['embutida_liga_tp_pag'] = 'total';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_traslados_1_mob']['form_trasladosdetalle_2_mob_script_case_init'] ]['form_trasladosdetalle_2_mob']['embutida_parms'] = "NM_btn_insert*scinN*scoutNM_btn_update*scinN*scoutNM_btn_delete*scinS*scoutNM_btn_navega*scinN*scout";
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_traslados_1_mob']['form_trasladosdetalle_2_mob_script_case_init'] ]['form_trasladosdetalle_2_mob']['foreign_key']['id_traslado'] = $this->nmgp_dados_form['id_soltraslado'];
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_traslados_1_mob']['form_trasladosdetalle_2_mob_script_case_init'] ]['form_trasladosdetalle_2_mob']['where_filter'] = "id_traslado = " . $this->nmgp_dados_form['id_soltraslado'] . "";
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_traslados_1_mob']['form_trasladosdetalle_2_mob_script_case_init'] ]['form_trasladosdetalle_2_mob']['where_detal']  = "id_traslado = " . $this->nmgp_dados_form['id_soltraslado'] . "";
 if ($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_traslados_1_mob']['form_trasladosdetalle_2_mob_script_case_init'] ]['form_traslados_1_mob']['total'] < 0)
 {
     $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_traslados_1_mob']['form_trasladosdetalle_2_mob_script_case_init'] ]['form_trasladosdetalle_2_mob']['where_filter'] = "1 <> 1";
 }
 $sDetailSrc = ('novo' == $this->nmgp_opcao) ? 'form_traslados_1_mob_empty.htm' : $this->Ini->link_form_trasladosdetalle_2_mob_edit . '?script_case_init=' . $this->form_encode_input($this->Ini->sc_page) . '&script_case_detail=Y&sc_ifr_height=600px';
 foreach ($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_traslados_1_mob']['form_trasladosdetalle_2_mob_script_case_init'] ]['form_trasladosdetalle_2_mob'] as $i => $v)
 {
     $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_traslados_1_mob']['form_trasladosdetalle_2_mob_script_case_init'] ]['form_trasladosdetalle_2'][$i] = $v;
 }
if (isset($this->Ini->sc_lig_target['C_@scinf_det']) && 'nmsc_iframe_liga_form_trasladosdetalle_2_mob' != $this->Ini->sc_lig_target['C_@scinf_det'])
{
    if ('novo' != $this->nmgp_opcao)
    {
        $sDetailSrc .= '&under_dashboard=1&dashboard_app=' . $_SESSION['sc_session'][$this->Ini->sc_page]['form_traslados_1_mob']['dashboard_info']['dashboard_app'] . '&own_widget=' . $this->Ini->sc_lig_target['C_@scinf_det'] . '&parent_widget=' . $_SESSION['sc_session'][$this->Ini->sc_page]['form_traslados_1_mob']['dashboard_info']['own_widget'];
        $sDetailSrc  = $this->addUrlParam($sDetailSrc, 'script_case_init', $_SESSION['sc_session'][$this->Ini->sc_page]['form_traslados_1_mob']['form_trasladosdetalle_2_mob_script_case_init']);
    }
?>
<script type="text/javascript">
$(function() {
    scOpenMasterDetail("<?php echo $this->Ini->sc_lig_target['C_@scinf_det'] ?>", "<?php echo $sDetailSrc; ?>");
});
</script>
<?php
}
else
{
?>
<iframe border="0" id="nmsc_iframe_liga_form_trasladosdetalle_2_mob"  marginWidth="0" marginHeight="0" frameborder="0" valign="top" height="600px" width="100%" name="nmsc_iframe_liga_form_trasladosdetalle_2_mob"  scrolling="auto" src="<?php echo $sDetailSrc; ?>"></iframe>
<?php
}
?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_det_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_det_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['user_autorizo']))
    {
        $this->nm_new_label['user_autorizo'] = "User Autorizo";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $user_autorizo = $this->user_autorizo;
   if (!isset($this->nmgp_cmp_hidden['user_autorizo']))
   {
       $this->nmgp_cmp_hidden['user_autorizo'] = 'off';
   }
   $sStyleHidden_user_autorizo = '';
   if (isset($this->nmgp_cmp_hidden['user_autorizo']) && $this->nmgp_cmp_hidden['user_autorizo'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['user_autorizo']);
       $sStyleHidden_user_autorizo = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_user_autorizo = 'display: none;';
   $sStyleReadInp_user_autorizo = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['user_autorizo']) && $this->nmgp_cmp_readonly['user_autorizo'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['user_autorizo']);
       $sStyleReadLab_user_autorizo = '';
       $sStyleReadInp_user_autorizo = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['user_autorizo']) && $this->nmgp_cmp_hidden['user_autorizo'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="user_autorizo" value="<?php echo $this->form_encode_input($user_autorizo) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_user_autorizo_line" id="hidden_field_data_user_autorizo" style="<?php echo $sStyleHidden_user_autorizo; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_user_autorizo_line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["user_autorizo"]) &&  $this->nmgp_cmp_readonly["user_autorizo"] == "on") { 

 ?>
<input type="hidden" name="user_autorizo" value="<?php echo $this->form_encode_input($user_autorizo) . "\">" . $user_autorizo . ""; ?>
<?php } else { ?>
<span id="id_read_on_user_autorizo" class="sc-ui-readonly-user_autorizo css_user_autorizo_line" style="<?php echo $sStyleReadLab_user_autorizo; ?>"><?php echo $this->form_format_readonly("user_autorizo", $this->form_encode_input($this->user_autorizo)); ?></span><span id="id_read_off_user_autorizo" class="css_read_off_user_autorizo<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_user_autorizo; ?>">
 <input class="sc-js-input scFormObjectOdd css_user_autorizo_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_user_autorizo" type=text name="user_autorizo" value="<?php echo $this->form_encode_input($user_autorizo) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=32"; } ?> maxlength=32 alt="{datatype: 'text', maxLength: 32, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_user_autorizo_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_user_autorizo_text"></span></td></tr></table></td></tr></table> </TD>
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
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_traslados_1_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_traslados_1_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_traslados_1_mob']['run_iframe'] != "R")
{
?>
    <table style="border-collapse: collapse; border-width: 0px; width: 100%"><tr><td class="scFormToolbar" style="padding: 0px; spacing: 0px">
    <table style="border-collapse: collapse; border-width: 0px; width: 100%">
    <tr> 
     <td nowrap align="left" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_traslados_1_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_traslados_1_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_traslados_1_mob']['run_iframe'] != "R")
{
    $NM_btn = false;
?> 
     </td> 
     <td nowrap align="center" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php 
?> 
     </td> 
     <td nowrap align="right" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php 
if ($opcao_botoes != "novo" && $this->nmgp_botoes['summary'] == "on")
{
?> 
     <span nowrap id="sc_b_summary_b" class="scFormToolbarPadding"></span> 
<?php 
}
    if (isset($this->NMSC_modal) && $this->NMSC_modal == "ok") {
        $sCondStyle = '';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bsair", "scBtnFn_sys_format_sai_modal()", "scBtnFn_sys_format_sai_modal()", "sc_b_sai_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Alt + Q)", "sc-unique-btn-12", "", "");?>
 
<?php
        $NM_btn = true;
    }
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_traslados_1_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_traslados_1_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_traslados_1_mob']['run_iframe'] != "R")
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
<?php if (('novo' != $this->nmgp_opcao || $this->Embutida_form) && !$this->nmgp_form_empty && $_SESSION['sc_session'][$this->Ini->sc_page]['form_traslados_1_mob']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_traslados_1_mob']['run_iframe'] != "F") { if ('parcial' == $this->form_paginacao) {?><script>summary_atualiza(<?php echo ($_SESSION['sc_session'][$this->Ini->sc_page]['form_traslados_1_mob']['reg_start'] + 1). ", " . $_SESSION['sc_session'][$this->Ini->sc_page]['form_traslados_1_mob']['reg_qtd'] . ", " . ($_SESSION['sc_session'][$this->Ini->sc_page]['form_traslados_1_mob']['total'] + 1)?>);</script><?php }} ?>
<?php if (('novo' != $this->nmgp_opcao || $this->Embutida_form) && !$this->nmgp_form_empty && $_SESSION['sc_session'][$this->Ini->sc_page]['form_traslados_1_mob']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_traslados_1_mob']['run_iframe'] != "F") { if ('total' == $this->form_paginacao) {?><script>summary_atualiza(1, <?php echo $this->sc_max_reg . ", " . $this->sc_max_reg?>);</script><?php }} ?>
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
 $NM_pag_atual = "form_traslados_1_mob_form0";
 if (isset($this->nmgp_ancora) && $this->nmgp_ancora != "")
 {
     $NM_pag_atual = "form_traslados_1_mob_form" . $this->nmgp_ancora;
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
  $nm_sc_blocos_da_pag = array(0,1,2,3);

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
  $nm_sc_blocos_da_pag = array(0,1,2,3);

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
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_traslados_1_mob']['masterValue']))
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_traslados_1_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_traslados_1_mob']['dashboard_info']['under_dashboard']) {
?>
var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['form_traslados_1_mob']['dashboard_info']['parent_widget']; ?>']");
if (dbParentFrame && dbParentFrame[0] && dbParentFrame[0].contentWindow.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_traslados_1_mob']['masterValue'] as $cmp_master => $val_master)
        {
?>
    dbParentFrame[0].contentWindow.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_traslados_1_mob']['masterValue']);
?>
}
<?php
    }
    else {
?>
if (parent && parent.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_traslados_1_mob']['masterValue'] as $cmp_master => $val_master)
        {
?>
    parent.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_traslados_1_mob']['masterValue']);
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
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_traslados_1_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_traslados_1_mob']['dashboard_info']['under_dashboard']) {
?>
<script>
 var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['form_traslados_1_mob']['dashboard_info']['parent_widget']; ?>']");
 dbParentFrame[0].contentWindow.scAjaxDetailStatus("form_traslados_1_mob");
</script>
<?php
    }
    else {
        $sTamanhoIframe = isset($_POST['sc_ifr_height']) && '' != $_POST['sc_ifr_height'] ? '"' . $_POST['sc_ifr_height'] . '"' : '$(document).innerHeight()';
?>
<script>
 parent.scAjaxDetailStatus("form_traslados_1_mob");
 parent.scAjaxDetailHeight("form_traslados_1_mob", <?php echo $sTamanhoIframe; ?>);
</script>
<?php
    }
}
elseif (isset($_GET['script_case_detail']) && 'Y' == $_GET['script_case_detail'])
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_traslados_1_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_traslados_1_mob']['dashboard_info']['under_dashboard']) {
    }
    else {
    $sTamanhoIframe = isset($_GET['sc_ifr_height']) && '' != $_GET['sc_ifr_height'] ? '"' . $_GET['sc_ifr_height'] . '"' : '$(document).innerHeight()';
?>
<script>
 if (0 == <?php echo $sTamanhoIframe; ?>) {
  setTimeout(function() {
   parent.scAjaxDetailHeight("form_traslados_1_mob", <?php echo $sTamanhoIframe; ?>);
  }, 100);
 }
 else {
  parent.scAjaxDetailHeight("form_traslados_1_mob", <?php echo $sTamanhoIframe; ?>);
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
if ($this->lig_edit_lookup && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_traslados_1_mob']['sc_modal']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_traslados_1_mob']['sc_modal'])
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
	function scBtnFn_sys_format_exc() {
		if ($("#sc_b_del_t.sc-unique-btn-1").length && $("#sc_b_del_t.sc-unique-btn-1").is(":visible")) {
			nm_atualiza ('excluir');
			 return;
		}
		if ($("#sc_b_del_t.sc-unique-btn-7").length && $("#sc_b_del_t.sc-unique-btn-7").is(":visible")) {
			nm_atualiza ('excluir');
			 return;
		}
	}
	function scBtnFn_send() {
		if ($("#sc_send_top").length && $("#sc_send_top").is(":visible")) {
			sc_btn_send()
			 return;
		}
	}
	function scBtnFn_sys_separator() {
		if ($("#sys_separator.sc-unique-btn-2").length && $("#sys_separator.sc-unique-btn-2").is(":visible")) {
			return false;
			 return;
		}
		if ($("#sys_separator.sc-unique-btn-4").length && $("#sys_separator.sc-unique-btn-4").is(":visible")) {
			return false;
			 return;
		}
		if ($("#sys_separator.sc-unique-btn-5").length && $("#sys_separator.sc-unique-btn-5").is(":visible")) {
			return false;
			 return;
		}
		if ($("#sys_separator.sc-unique-btn-8").length && $("#sys_separator.sc-unique-btn-8").is(":visible")) {
			return false;
			 return;
		}
		if ($("#sys_separator.sc-unique-btn-10").length && $("#sys_separator.sc-unique-btn-10").is(":visible")) {
			return false;
			 return;
		}
		if ($("#sys_separator.sc-unique-btn-11").length && $("#sys_separator.sc-unique-btn-11").is(":visible")) {
			return false;
			 return;
		}
	}
	function scBtnFn_sys_format_alt() {
		if ($("#sc_b_upd_t.sc-unique-btn-3").length && $("#sc_b_upd_t.sc-unique-btn-3").is(":visible")) {
			nm_atualiza ('alterar');
			 return;
		}
		if ($("#sc_b_upd_t.sc-unique-btn-9").length && $("#sc_b_upd_t.sc-unique-btn-9").is(":visible")) {
			nm_atualiza ('alterar');
			 return;
		}
	}
	function scBtnFn_tdirecto() {
		if ($("#sc_tdirecto_top").length && $("#sc_tdirecto_top").is(":visible")) {
			sc_btn_tdirecto()
			 return;
		}
	}
	function scBtnFn_boton_prod() {
		if ($("#sc_boton_prod_top").length && $("#sc_boton_prod_top").is(":visible")) {
			sc_btn_boton_prod()
			 return;
		}
	}
	function scBtnFn_Importar() {
		if ($("#sc_Importar_top").length && $("#sc_Importar_top").is(":visible")) {
			sc_btn_Importar()
			 return;
		}
	}
	function scBtnFn_vol() {
		if ($("#sc_vol_top").length && $("#sc_vol_top").is(":visible")) {
			sc_btn_vol()
			 return;
		}
	}
	function scBtnFn_sal() {
		if ($("#sc_sal_top").length && $("#sc_sal_top").is(":visible")) {
			sc_btn_sal()
			 return;
		}
	}
	function scBtnFn_sys_format_sai_modal() {
		if ($("#sc_b_sai_b.sc-unique-btn-6").length && $("#sc_b_sai_b.sc-unique-btn-6").is(":visible")) {
			scFormClose_F6('<?php echo $nm_url_saida; ?>'); return false;
			 return;
		}
		if ($("#sc_b_sai_b.sc-unique-btn-12").length && $("#sc_b_sai_b.sc-unique-btn-12").is(":visible")) {
			scFormClose_F6('<?php echo $nm_url_saida; ?>'); return false;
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
$_SESSION['sc_session'][$this->Ini->sc_page]['form_traslados_1_mob']['buttonStatus'] = $this->nmgp_botoes;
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
