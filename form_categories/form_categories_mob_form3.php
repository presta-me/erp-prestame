<div id="form_categories_mob_form3" style='<?php echo ($this->tabCssClass["form_categories_mob_form3"]['class'] == 'scTabInactive' ? 'display: none; width: 1px; height: 0px; overflow: scroll' : ''); ?>'>
<?php $sc_hidden_no = 1; $sc_hidden_yes = 0; ?>
   <a name="bloco_0"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_6"><!-- bloco_c -->
<?php
?>
<TABLE align="center" id="hidden_bloco_6" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;">   <tr>


    <TD colspan="1" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf6\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_col . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;\" class=\"scFormBlockAlign\">"; } ?>CUENTA CONTALE CONSUMO<?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "</td></tr></table>"; } ?></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['cuenta_consumo']))
   {
       $this->nm_new_label['cuenta_consumo'] = "Cuenta Contable";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $cuenta_consumo = $this->cuenta_consumo;
   $sStyleHidden_cuenta_consumo = '';
   if (isset($this->nmgp_cmp_hidden['cuenta_consumo']) && $this->nmgp_cmp_hidden['cuenta_consumo'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['cuenta_consumo']);
       $sStyleHidden_cuenta_consumo = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_cuenta_consumo = 'display: none;';
   $sStyleReadInp_cuenta_consumo = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['cuenta_consumo']) && $this->nmgp_cmp_readonly['cuenta_consumo'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['cuenta_consumo']);
       $sStyleReadLab_cuenta_consumo = '';
       $sStyleReadInp_cuenta_consumo = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['cuenta_consumo']) && $this->nmgp_cmp_hidden['cuenta_consumo'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="cuenta_consumo" value="<?php echo $this->form_encode_input($this->cuenta_consumo) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_cuenta_consumo_line" id="hidden_field_data_cuenta_consumo" style="<?php echo $sStyleHidden_cuenta_consumo; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_cuenta_consumo_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_cuenta_consumo_label" style=""><span id="id_label_cuenta_consumo"><?php echo $this->nm_new_label['cuenta_consumo']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["cuenta_consumo"]) &&  $this->nmgp_cmp_readonly["cuenta_consumo"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_cuenta_consumo']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_cuenta_consumo'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_cuenta_consumo']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_cuenta_consumo'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_cuenta_consumo']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_cuenta_consumo'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_cuenta_consumo']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_cuenta_consumo'] = array(); 
    }

   $old_value_imp_consumo_compra = $this->imp_consumo_compra;
   $old_value_sob_tasa_compra = $this->sob_tasa_compra;
   $old_value_otros_imp_ventas = $this->otros_imp_ventas;
   $old_value_otros_imp_ventas2 = $this->otros_imp_ventas2;
   $old_value_imp_consumo_devcompra = $this->imp_consumo_devcompra;
   $old_value_sob_tasa_devcompra = $this->sob_tasa_devcompra;
   $old_value_otros_imp_dev2 = $this->otros_imp_dev2;
   $this->nm_tira_formatacao();


   $unformatted_value_imp_consumo_compra = $this->imp_consumo_compra;
   $unformatted_value_sob_tasa_compra = $this->sob_tasa_compra;
   $unformatted_value_otros_imp_ventas = $this->otros_imp_ventas;
   $unformatted_value_otros_imp_ventas2 = $this->otros_imp_ventas2;
   $unformatted_value_imp_consumo_devcompra = $this->imp_consumo_devcompra;
   $unformatted_value_sob_tasa_devcompra = $this->sob_tasa_devcompra;
   $unformatted_value_otros_imp_dev2 = $this->otros_imp_dev2;

   $nm_comando = "SELECT id_puc, concat(cuenta,' ',descripcion) FROM puc  WHERE length(cuenta) = 9  ORDER BY id_puc";

   $this->imp_consumo_compra = $old_value_imp_consumo_compra;
   $this->sob_tasa_compra = $old_value_sob_tasa_compra;
   $this->otros_imp_ventas = $old_value_otros_imp_ventas;
   $this->otros_imp_ventas2 = $old_value_otros_imp_ventas2;
   $this->imp_consumo_devcompra = $old_value_imp_consumo_devcompra;
   $this->sob_tasa_devcompra = $old_value_sob_tasa_devcompra;
   $this->otros_imp_dev2 = $old_value_otros_imp_dev2;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_cuenta_consumo'][] = $rs->fields[0];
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
   $cuenta_consumo_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->cuenta_consumo_1))
          {
              foreach ($this->cuenta_consumo_1 as $tmp_cuenta_consumo)
              {
                  if (trim($tmp_cuenta_consumo) === trim($cadaselect[1])) { $cuenta_consumo_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->cuenta_consumo) === trim($cadaselect[1])) { $cuenta_consumo_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="cuenta_consumo" value="<?php echo $this->form_encode_input($cuenta_consumo) . "\">" . $cuenta_consumo_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_cuenta_consumo();
   $x = 0 ; 
   $cuenta_consumo_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->cuenta_consumo_1))
          {
              foreach ($this->cuenta_consumo_1 as $tmp_cuenta_consumo)
              {
                  if (trim($tmp_cuenta_consumo) === trim($cadaselect[1])) { $cuenta_consumo_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->cuenta_consumo) === trim($cadaselect[1])) { $cuenta_consumo_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($cuenta_consumo_look))
          {
              $cuenta_consumo_look = $this->cuenta_consumo;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_cuenta_consumo\" class=\"css_cuenta_consumo_line\" style=\"" .  $sStyleReadLab_cuenta_consumo . "\">" . $this->form_format_readonly("cuenta_consumo", $this->form_encode_input($cuenta_consumo_look)) . "</span><span id=\"id_read_off_cuenta_consumo\" class=\"css_read_off_cuenta_consumo" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_cuenta_consumo . "\">";
   echo " <span id=\"idAjaxSelect_cuenta_consumo\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_cuenta_consumo_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_cuenta_consumo\" name=\"cuenta_consumo\" size=\"1\" alt=\"{type: 'select', enterTab: true}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_cuenta_consumo'][] = ''; 
   echo "  <option value=\"\">" . str_replace("<", "&lt;"," ") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->cuenta_consumo) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->cuenta_consumo)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_cuenta_consumo_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_cuenta_consumo_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['idgrupo_aux']))
   {
       $this->nm_new_label['idgrupo_aux'] = "Grupo Aux";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $idgrupo_aux = $this->idgrupo_aux;
   $sStyleHidden_idgrupo_aux = '';
   if (isset($this->nmgp_cmp_hidden['idgrupo_aux']) && $this->nmgp_cmp_hidden['idgrupo_aux'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['idgrupo_aux']);
       $sStyleHidden_idgrupo_aux = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_idgrupo_aux = 'display: none;';
   $sStyleReadInp_idgrupo_aux = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['idgrupo_aux']) && $this->nmgp_cmp_readonly['idgrupo_aux'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['idgrupo_aux']);
       $sStyleReadLab_idgrupo_aux = '';
       $sStyleReadInp_idgrupo_aux = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['idgrupo_aux']) && $this->nmgp_cmp_hidden['idgrupo_aux'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="idgrupo_aux" value="<?php echo $this->form_encode_input($this->idgrupo_aux) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_idgrupo_aux_line" id="hidden_field_data_idgrupo_aux" style="<?php echo $sStyleHidden_idgrupo_aux; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_idgrupo_aux_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_idgrupo_aux_label" style=""><span id="id_label_idgrupo_aux"><?php echo $this->nm_new_label['idgrupo_aux']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["idgrupo_aux"]) &&  $this->nmgp_cmp_readonly["idgrupo_aux"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_idgrupo_aux']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_idgrupo_aux'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_idgrupo_aux']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_idgrupo_aux'] = array(); 
}
if ($this->idgrupo != "")
{ 
   $this->nm_clear_val("idgrupo");
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_idgrupo_aux']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_idgrupo_aux'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_idgrupo_aux']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_idgrupo_aux'] = array(); 
    }

   $old_value_imp_consumo_compra = $this->imp_consumo_compra;
   $old_value_sob_tasa_compra = $this->sob_tasa_compra;
   $old_value_otros_imp_ventas = $this->otros_imp_ventas;
   $old_value_otros_imp_ventas2 = $this->otros_imp_ventas2;
   $old_value_imp_consumo_devcompra = $this->imp_consumo_devcompra;
   $old_value_sob_tasa_devcompra = $this->sob_tasa_devcompra;
   $old_value_otros_imp_dev2 = $this->otros_imp_dev2;
   $this->nm_tira_formatacao();


   $unformatted_value_imp_consumo_compra = $this->imp_consumo_compra;
   $unformatted_value_sob_tasa_compra = $this->sob_tasa_compra;
   $unformatted_value_otros_imp_ventas = $this->otros_imp_ventas;
   $unformatted_value_otros_imp_ventas2 = $this->otros_imp_ventas2;
   $unformatted_value_imp_consumo_devcompra = $this->imp_consumo_devcompra;
   $unformatted_value_sob_tasa_devcompra = $this->sob_tasa_devcompra;
   $unformatted_value_otros_imp_dev2 = $this->otros_imp_dev2;

   $nm_comando = "SELECT idgrupo, nombre  FROM grupo  where idgrupo != $this->idgrupo ORDER BY nombre";

   $this->imp_consumo_compra = $old_value_imp_consumo_compra;
   $this->sob_tasa_compra = $old_value_sob_tasa_compra;
   $this->otros_imp_ventas = $old_value_otros_imp_ventas;
   $this->otros_imp_ventas2 = $old_value_otros_imp_ventas2;
   $this->imp_consumo_devcompra = $old_value_imp_consumo_devcompra;
   $this->sob_tasa_devcompra = $old_value_sob_tasa_devcompra;
   $this->otros_imp_dev2 = $old_value_otros_imp_dev2;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $nmgp_def_dados .= $rs->fields[0] . " - " . $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_idgrupo_aux'][] = $rs->fields[0];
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
   $idgrupo_aux_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->idgrupo_aux_1))
          {
              foreach ($this->idgrupo_aux_1 as $tmp_idgrupo_aux)
              {
                  if (trim($tmp_idgrupo_aux) === trim($cadaselect[1])) { $idgrupo_aux_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->idgrupo_aux) === trim($cadaselect[1])) { $idgrupo_aux_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="idgrupo_aux" value="<?php echo $this->form_encode_input($idgrupo_aux) . "\">" . $idgrupo_aux_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_idgrupo_aux();
   $x = 0 ; 
   $idgrupo_aux_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->idgrupo_aux_1))
          {
              foreach ($this->idgrupo_aux_1 as $tmp_idgrupo_aux)
              {
                  if (trim($tmp_idgrupo_aux) === trim($cadaselect[1])) { $idgrupo_aux_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->idgrupo_aux) === trim($cadaselect[1])) { $idgrupo_aux_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($idgrupo_aux_look))
          {
              $idgrupo_aux_look = $this->idgrupo_aux;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_idgrupo_aux\" class=\"css_idgrupo_aux_line\" style=\"" .  $sStyleReadLab_idgrupo_aux . "\">" . $this->form_format_readonly("idgrupo_aux", $this->form_encode_input($idgrupo_aux_look)) . "</span><span id=\"id_read_off_idgrupo_aux\" class=\"css_read_off_idgrupo_aux" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_idgrupo_aux . "\">";
   echo " <span id=\"idAjaxSelect_idgrupo_aux\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_idgrupo_aux_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_idgrupo_aux\" name=\"idgrupo_aux\" size=\"1\" alt=\"{type: 'select', enterTab: true}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_idgrupo_aux'][] = ''; 
   echo "  <option value=\"\">" . str_replace("<", "&lt;"," ") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->idgrupo_aux) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->idgrupo_aux)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_idgrupo_aux_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_idgrupo_aux_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['base_gastos_compra']))
   {
       $this->nm_new_label['base_gastos_compra'] = "Grupo  Contable Gastos";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $base_gastos_compra = $this->base_gastos_compra;
   $sStyleHidden_base_gastos_compra = '';
   if (isset($this->nmgp_cmp_hidden['base_gastos_compra']) && $this->nmgp_cmp_hidden['base_gastos_compra'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['base_gastos_compra']);
       $sStyleHidden_base_gastos_compra = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_base_gastos_compra = 'display: none;';
   $sStyleReadInp_base_gastos_compra = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['base_gastos_compra']) && $this->nmgp_cmp_readonly['base_gastos_compra'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['base_gastos_compra']);
       $sStyleReadLab_base_gastos_compra = '';
       $sStyleReadInp_base_gastos_compra = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['base_gastos_compra']) && $this->nmgp_cmp_hidden['base_gastos_compra'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="base_gastos_compra" value="<?php echo $this->form_encode_input($this->base_gastos_compra) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_base_gastos_compra_line" id="hidden_field_data_base_gastos_compra" style="<?php echo $sStyleHidden_base_gastos_compra; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_base_gastos_compra_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_base_gastos_compra_label" style=""><span id="id_label_base_gastos_compra"><?php echo $this->nm_new_label['base_gastos_compra']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["base_gastos_compra"]) &&  $this->nmgp_cmp_readonly["base_gastos_compra"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_base_gastos_compra']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_base_gastos_compra'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_base_gastos_compra']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_base_gastos_compra'] = array(); 
}
if ($this->idgrupo != "")
{ 
   $this->nm_clear_val("idgrupo");
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_base_gastos_compra']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_base_gastos_compra'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_base_gastos_compra']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_base_gastos_compra'] = array(); 
    }

   $old_value_imp_consumo_compra = $this->imp_consumo_compra;
   $old_value_sob_tasa_compra = $this->sob_tasa_compra;
   $old_value_otros_imp_ventas = $this->otros_imp_ventas;
   $old_value_otros_imp_ventas2 = $this->otros_imp_ventas2;
   $old_value_imp_consumo_devcompra = $this->imp_consumo_devcompra;
   $old_value_sob_tasa_devcompra = $this->sob_tasa_devcompra;
   $old_value_otros_imp_dev2 = $this->otros_imp_dev2;
   $this->nm_tira_formatacao();


   $unformatted_value_imp_consumo_compra = $this->imp_consumo_compra;
   $unformatted_value_sob_tasa_compra = $this->sob_tasa_compra;
   $unformatted_value_otros_imp_ventas = $this->otros_imp_ventas;
   $unformatted_value_otros_imp_ventas2 = $this->otros_imp_ventas2;
   $unformatted_value_imp_consumo_devcompra = $this->imp_consumo_devcompra;
   $unformatted_value_sob_tasa_devcompra = $this->sob_tasa_devcompra;
   $unformatted_value_otros_imp_dev2 = $this->otros_imp_dev2;

   $nm_comando = "SELECT  DISTINCT(g.idgrupo), CONCAT(g.idgrupo, ' ', g.nombre) FROM grupo AS g JOIN tabla_iva AS ti1 ON g.iva_compra = ti1.id JOIN tabla_iva AS ti2 ON ti1.porcentaje = ti2.porcentaje WHERE g.idgrupo != $this->idgrupo order by g.idgrupo";

   $this->imp_consumo_compra = $old_value_imp_consumo_compra;
   $this->sob_tasa_compra = $old_value_sob_tasa_compra;
   $this->otros_imp_ventas = $old_value_otros_imp_ventas;
   $this->otros_imp_ventas2 = $old_value_otros_imp_ventas2;
   $this->imp_consumo_devcompra = $old_value_imp_consumo_devcompra;
   $this->sob_tasa_devcompra = $old_value_sob_tasa_devcompra;
   $this->otros_imp_dev2 = $old_value_otros_imp_dev2;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_base_gastos_compra'][] = $rs->fields[0];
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
   $base_gastos_compra_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->base_gastos_compra_1))
          {
              foreach ($this->base_gastos_compra_1 as $tmp_base_gastos_compra)
              {
                  if (trim($tmp_base_gastos_compra) === trim($cadaselect[1])) { $base_gastos_compra_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->base_gastos_compra) === trim($cadaselect[1])) { $base_gastos_compra_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="base_gastos_compra" value="<?php echo $this->form_encode_input($base_gastos_compra) . "\">" . $base_gastos_compra_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_base_gastos_compra();
   $x = 0 ; 
   $base_gastos_compra_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->base_gastos_compra_1))
          {
              foreach ($this->base_gastos_compra_1 as $tmp_base_gastos_compra)
              {
                  if (trim($tmp_base_gastos_compra) === trim($cadaselect[1])) { $base_gastos_compra_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->base_gastos_compra) === trim($cadaselect[1])) { $base_gastos_compra_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($base_gastos_compra_look))
          {
              $base_gastos_compra_look = $this->base_gastos_compra;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_base_gastos_compra\" class=\"css_base_gastos_compra_line\" style=\"" .  $sStyleReadLab_base_gastos_compra . "\">" . $this->form_format_readonly("base_gastos_compra", $this->form_encode_input($base_gastos_compra_look)) . "</span><span id=\"id_read_off_base_gastos_compra\" class=\"css_read_off_base_gastos_compra" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_base_gastos_compra . "\">";
   echo " <span id=\"idAjaxSelect_base_gastos_compra\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_base_gastos_compra_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_base_gastos_compra\" name=\"base_gastos_compra\" size=\"1\" alt=\"{type: 'select', enterTab: true}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_base_gastos_compra'][] = ''; 
   echo "  <option value=\"\">" . str_replace("<", "&lt;"," ") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->base_gastos_compra) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->base_gastos_compra)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_base_gastos_compra_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_base_gastos_compra_text"></span></td></tr></table></td></tr></table> </TD>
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
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['run_iframe'] != "R")
{
?>
    <table style="border-collapse: collapse; border-width: 0px; width: 100%"><tr><td class="scFormToolbar" style="padding: 0px; spacing: 0px">
    <table style="border-collapse: collapse; border-width: 0px; width: 100%">
    <tr> 
     <td nowrap align="left" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['run_iframe'] != "R")
{
    $NM_btn = false;
      if ($opcao_botoes != "novo" && $this->nmgp_botoes['goto'] == "on")
      {
        $sCondStyle = '';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "birpara", "scBtnFn_sys_GridPermiteSeq()", "scBtnFn_sys_GridPermiteSeq()", "brec_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
 
<?php
?> 
   <input type="text" class="scFormToolbarInput" name="nmgp_rec_b" value="" style="width:25px;vertical-align: middle;"/> 
<?php 
      }
?> 
     </td> 
     <td nowrap align="center" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php 
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['first'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "binicio", "scBtnFn_sys_format_ini()", "scBtnFn_sys_format_ini()", "sc_b_ini_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Ctrl + Shift + &#8592;)", "sc-unique-btn-27", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['back'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bretorna", "scBtnFn_sys_format_ret()", "scBtnFn_sys_format_ret()", "sc_b_ret_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Ctrl + &#8592;)", "sc-unique-btn-28", "", "");?>
 
<?php
        $NM_btn = true;
    }
if ($opcao_botoes != "novo" && $this->nmgp_botoes['navpage'] == "on")
{
?> 
     <span nowrap id="sc_b_navpage_b" class="scFormToolbarPadding"></span> 
<?php 
}
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['forward'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bavanca", "scBtnFn_sys_format_ava()", "scBtnFn_sys_format_ava()", "sc_b_avc_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Ctrl + &#8594;)", "sc-unique-btn-29", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['last'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bfinal", "scBtnFn_sys_format_fim()", "scBtnFn_sys_format_fim()", "sc_b_fim_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Ctrl + Shift + &#8594;)", "sc-unique-btn-30", "", "");?>
 
<?php
        $NM_btn = true;
    }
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
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['run_iframe'] != "R")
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
<?php if (('novo' != $this->nmgp_opcao || $this->Embutida_form) && !$this->nmgp_form_empty && $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['run_iframe'] != "F") { if ('parcial' == $this->form_paginacao) {?><script>summary_atualiza(<?php echo ($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['reg_start'] + 1). ", " . $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['reg_qtd'] . ", " . ($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['total'] + 1)?>);</script><?php }} ?>
<?php if (('novo' != $this->nmgp_opcao || $this->Embutida_form) && !$this->nmgp_form_empty && $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['run_iframe'] != "F") { if ('total' == $this->form_paginacao) {?><script>summary_atualiza(1, <?php echo $this->sc_max_reg . ", " . $this->sc_max_reg?>);</script><?php }} ?>
<?php if (('novo' != $this->nmgp_opcao || $this->Embutida_form) && !$this->nmgp_form_empty && $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['run_iframe'] != "F") { ?><script>navpage_atualiza('<?php echo $this->SC_nav_page ?>');</script><?php } ?>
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
 $NM_pag_atual = "form_categories_mob_form0";
 if (isset($this->nmgp_ancora) && $this->nmgp_ancora != "")
 {
     $NM_pag_atual = "form_categories_mob_form" . $this->nmgp_ancora;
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
  $nm_sc_blocos_da_pag = array(0,1,2,3,4,5,6);

  foreach ($this->Ini->nm_hidden_blocos as $bloco => $hidden)
  {
      if ($hidden == "off" && in_array($bloco, $nm_sc_blocos_da_pag))
      {
          echo "document.getElementById('hidden_bloco_" . $bloco . "').style.display = 'none';";
          if (isset($nm_sc_blocos_aba[$bloco]))
          {
               echo "document.getElementById('id_tabs_" . $nm_sc_blocos_aba[$bloco] . "_" . $bloco . "').style.display = 'none';";
          }
      }
  }
?>
</script> 
<script>
<?php
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['masterValue']))
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['dashboard_info']['under_dashboard']) {
?>
var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['dashboard_info']['parent_widget']; ?>']");
if (dbParentFrame && dbParentFrame[0] && dbParentFrame[0].contentWindow.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['masterValue'] as $cmp_master => $val_master)
        {
?>
    dbParentFrame[0].contentWindow.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['masterValue']);
?>
}
<?php
    }
    else {
?>
if (parent && parent.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['masterValue'] as $cmp_master => $val_master)
        {
?>
    parent.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['masterValue']);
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
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['dashboard_info']['under_dashboard']) {
?>
<script>
 var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['dashboard_info']['parent_widget']; ?>']");
 dbParentFrame[0].contentWindow.scAjaxDetailStatus("form_categories_mob");
</script>
<?php
    }
    else {
        $sTamanhoIframe = isset($_POST['sc_ifr_height']) && '' != $_POST['sc_ifr_height'] ? '"' . $_POST['sc_ifr_height'] . '"' : '$(document).innerHeight()';
?>
<script>
 parent.scAjaxDetailStatus("form_categories_mob");
 parent.scAjaxDetailHeight("form_categories_mob", <?php echo $sTamanhoIframe; ?>);
</script>
<?php
    }
}
elseif (isset($_GET['script_case_detail']) && 'Y' == $_GET['script_case_detail'])
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['dashboard_info']['under_dashboard']) {
    }
    else {
    $sTamanhoIframe = isset($_GET['sc_ifr_height']) && '' != $_GET['sc_ifr_height'] ? '"' . $_GET['sc_ifr_height'] . '"' : '$(document).innerHeight()';
?>
<script>
 if (0 == <?php echo $sTamanhoIframe; ?>) {
  setTimeout(function() {
   parent.scAjaxDetailHeight("form_categories_mob", <?php echo $sTamanhoIframe; ?>);
  }, 100);
 }
 else {
  parent.scAjaxDetailHeight("form_categories_mob", <?php echo $sTamanhoIframe; ?>);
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
if ($this->lig_edit_lookup && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['sc_modal']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['sc_modal'])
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
		if ($("#sc_b_del_t.sc-unique-btn-16").length && $("#sc_b_del_t.sc-unique-btn-16").is(":visible")) {
			nm_atualiza ('excluir');
			 return;
		}
	}
	function scBtnFn_sys_format_inc() {
		if ($("#sc_b_new_t.sc-unique-btn-2").length && $("#sc_b_new_t.sc-unique-btn-2").is(":visible")) {
			nm_move ('novo');
			 return;
		}
		if ($("#sc_b_ins_t.sc-unique-btn-3").length && $("#sc_b_ins_t.sc-unique-btn-3").is(":visible")) {
			nm_atualiza ('incluir');
			 return;
		}
		if ($("#sc_b_new_t.sc-unique-btn-17").length && $("#sc_b_new_t.sc-unique-btn-17").is(":visible")) {
			nm_move ('novo');
			 return;
		}
		if ($("#sc_b_ins_t.sc-unique-btn-18").length && $("#sc_b_ins_t.sc-unique-btn-18").is(":visible")) {
			nm_atualiza ('incluir');
			 return;
		}
	}
	function scBtnFn_sys_format_cnl() {
		if ($("#sc_b_sai_t.sc-unique-btn-4").length && $("#sc_b_sai_t.sc-unique-btn-4").is(":visible")) {
			<?php echo $this->NM_cancel_insert_new ?> document.F5.submit();
			 return;
		}
		if ($("#sc_b_sai_t.sc-unique-btn-19").length && $("#sc_b_sai_t.sc-unique-btn-19").is(":visible")) {
			<?php echo $this->NM_cancel_insert_new ?> document.F5.submit();
			 return;
		}
	}
	function scBtnFn_sys_format_alt() {
		if ($("#sc_b_upd_t.sc-unique-btn-5").length && $("#sc_b_upd_t.sc-unique-btn-5").is(":visible")) {
			nm_atualiza ('alterar');
			 return;
		}
		if ($("#sc_b_upd_t.sc-unique-btn-20").length && $("#sc_b_upd_t.sc-unique-btn-20").is(":visible")) {
			nm_atualiza ('alterar');
			 return;
		}
	}
	function scBtnFn_sys_format_copy() {
		if ($("#sc_b_clone_t.sc-unique-btn-6").length && $("#sc_b_clone_t.sc-unique-btn-6").is(":visible")) {
			nm_move ('clone');
			 return;
		}
		if ($("#sc_b_clone_t.sc-unique-btn-21").length && $("#sc_b_clone_t.sc-unique-btn-21").is(":visible")) {
			nm_move ('clone');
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
			scFormClose_F5('<?php echo $nm_url_saida; ?>');
			 return;
		}
		if ($("#sc_b_sai_t.sc-unique-btn-8").length && $("#sc_b_sai_t.sc-unique-btn-8").is(":visible")) {
			scFormClose_F5('<?php echo $nm_url_saida; ?>');
			 return;
		}
		if ($("#sc_b_sai_t.sc-unique-btn-9").length && $("#sc_b_sai_t.sc-unique-btn-9").is(":visible")) {
			scFormClose_F6('<?php echo $nm_url_saida; ?>'); return false;
			 return;
		}
		if ($("#sc_b_sai_t.sc-unique-btn-10").length && $("#sc_b_sai_t.sc-unique-btn-10").is(":visible")) {
			scFormClose_F6('<?php echo $nm_url_saida; ?>'); return false;
			 return;
		}
		if ($("#sc_b_sai_t.sc-unique-btn-11").length && $("#sc_b_sai_t.sc-unique-btn-11").is(":visible")) {
			scFormClose_F6('<?php echo $nm_url_saida; ?>'); return false;
			 return;
		}
		if ($("#sc_b_sai_t.sc-unique-btn-22").length && $("#sc_b_sai_t.sc-unique-btn-22").is(":visible")) {
			scFormClose_F5('<?php echo $nm_url_saida; ?>');
			 return;
		}
		if ($("#sc_b_sai_t.sc-unique-btn-23").length && $("#sc_b_sai_t.sc-unique-btn-23").is(":visible")) {
			scFormClose_F5('<?php echo $nm_url_saida; ?>');
			 return;
		}
		if ($("#sc_b_sai_t.sc-unique-btn-24").length && $("#sc_b_sai_t.sc-unique-btn-24").is(":visible")) {
			scFormClose_F6('<?php echo $nm_url_saida; ?>'); return false;
			 return;
		}
		if ($("#sc_b_sai_t.sc-unique-btn-25").length && $("#sc_b_sai_t.sc-unique-btn-25").is(":visible")) {
			scFormClose_F6('<?php echo $nm_url_saida; ?>'); return false;
			 return;
		}
		if ($("#sc_b_sai_t.sc-unique-btn-26").length && $("#sc_b_sai_t.sc-unique-btn-26").is(":visible")) {
			scFormClose_F6('<?php echo $nm_url_saida; ?>'); return false;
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
		if ($("#sc_b_ini_b.sc-unique-btn-27").length && $("#sc_b_ini_b.sc-unique-btn-27").is(":visible")) {
			nm_move ('inicio');
			 return;
		}
	}
	function scBtnFn_sys_format_ret() {
		if ($("#sc_b_ret_b.sc-unique-btn-13").length && $("#sc_b_ret_b.sc-unique-btn-13").is(":visible")) {
			nm_move ('retorna');
			 return;
		}
		if ($("#sc_b_ret_b.sc-unique-btn-28").length && $("#sc_b_ret_b.sc-unique-btn-28").is(":visible")) {
			nm_move ('retorna');
			 return;
		}
	}
	function scBtnFn_sys_format_ava() {
		if ($("#sc_b_avc_b.sc-unique-btn-14").length && $("#sc_b_avc_b.sc-unique-btn-14").is(":visible")) {
			nm_move ('avanca');
			 return;
		}
		if ($("#sc_b_avc_b.sc-unique-btn-29").length && $("#sc_b_avc_b.sc-unique-btn-29").is(":visible")) {
			nm_move ('avanca');
			 return;
		}
	}
	function scBtnFn_sys_format_fim() {
		if ($("#sc_b_fim_b.sc-unique-btn-15").length && $("#sc_b_fim_b.sc-unique-btn-15").is(":visible")) {
			nm_move ('final');
			 return;
		}
		if ($("#sc_b_fim_b.sc-unique-btn-30").length && $("#sc_b_fim_b.sc-unique-btn-30").is(":visible")) {
			nm_move ('final');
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
$_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['buttonStatus'] = $this->nmgp_botoes;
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
