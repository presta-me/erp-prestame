<div id="form_antecedentes_form5" style='<?php echo ($this->tabCssClass["form_antecedentes_form5"]['class'] == 'scTabInactive' ? 'display: none; width: 1px; height: 0px; overflow: scroll' : ''); ?>'>
<?php $sc_hidden_no = 1; $sc_hidden_yes = 0; ?>
   <a name="bloco_0"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_8"><!-- bloco_c -->
<?php
?>
<TABLE align="center" id="hidden_bloco_8" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;">   <tr>


    <TD colspan="2" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont">GINECOLOGICOS</TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php $sStyleHidden_traumaticos_dumb = ('' == $sStyleHidden_traumaticos) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_traumaticos_dumb" style="<?php echo $sStyleHidden_traumaticos_dumb; ?>"></TD>
<?php $sStyleHidden_hist_traumaticos_dumb = ('' == $sStyleHidden_hist_traumaticos) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_hist_traumaticos_dumb" style="<?php echo $sStyleHidden_hist_traumaticos_dumb; ?>"></TD>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['chk_ginob']))
   {
       $this->nm_new_label['chk_ginob'] = "";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $chk_ginob = $this->chk_ginob;
   $sStyleHidden_chk_ginob = '';
   if (isset($this->nmgp_cmp_hidden['chk_ginob']) && $this->nmgp_cmp_hidden['chk_ginob'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['chk_ginob']);
       $sStyleHidden_chk_ginob = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_chk_ginob = 'display: none;';
   $sStyleReadInp_chk_ginob = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['chk_ginob']) && $this->nmgp_cmp_readonly['chk_ginob'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['chk_ginob']);
       $sStyleReadLab_chk_ginob = '';
       $sStyleReadInp_chk_ginob = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['chk_ginob']) && $this->nmgp_cmp_hidden['chk_ginob'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="chk_ginob" value="<?php echo $this->form_encode_input($this->chk_ginob) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php 
  if ($this->nmgp_opcao != "recarga") 
  {
      $this->chk_ginob_1 = explode(";", trim($this->chk_ginob));
  } 
  else
  {
      if (empty($this->chk_ginob))
      {
          $this->chk_ginob_1 = array(); 
      } 
      else
      {
          $this->chk_ginob_1 = $this->chk_ginob; 
          $this->chk_ginob= ""; 
          foreach ($this->chk_ginob_1 as $cada_chk_ginob)
          {
             if (!empty($this->chk_ginob))
             {
                 $this->chk_ginob.= ";"; 
             } 
             $this->chk_ginob.= $cada_chk_ginob; 
          } 
      } 
  } 
?> 

    <TD class="scFormDataOdd css_chk_ginob_line" id="hidden_field_data_chk_ginob" style="<?php echo $sStyleHidden_chk_ginob; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_chk_ginob_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_chk_ginob_label" style=""><span id="id_label_chk_ginob"><?php echo $this->nm_new_label['chk_ginob']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["chk_ginob"]) &&  $this->nmgp_cmp_readonly["chk_ginob"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_antecedentes']['Lookup_chk_ginob']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_antecedentes']['Lookup_chk_ginob'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_antecedentes']['Lookup_chk_ginob']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_antecedentes']['Lookup_chk_ginob'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_antecedentes']['Lookup_chk_ginob']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_antecedentes']['Lookup_chk_ginob'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_antecedentes']['Lookup_chk_ginob']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_antecedentes']['Lookup_chk_ginob'] = array(); 
    }

   $old_value_gine_menarca = $this->gine_menarca;
   $old_value_gine_fur = $this->gine_fur;
   $old_value_obs_gestaciones = $this->obs_gestaciones;
   $old_value_obs_partos = $this->obs_partos;
   $old_value_obs_cesareas = $this->obs_cesareas;
   $old_value_obs_upn = $this->obs_upn;
   $old_value_obs_hijosvivos = $this->obs_hijosvivos;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_gine_menarca = $this->gine_menarca;
   $unformatted_value_gine_fur = $this->gine_fur;
   $unformatted_value_obs_gestaciones = $this->obs_gestaciones;
   $unformatted_value_obs_partos = $this->obs_partos;
   $unformatted_value_obs_cesareas = $this->obs_cesareas;
   $unformatted_value_obs_upn = $this->obs_upn;
   $unformatted_value_obs_hijosvivos = $this->obs_hijosvivos;

   $nm_comando = "SELECT id_antecedentes, check_antecedente  FROM tipo_antecedentes  WHERE sistema = 10 ORDER BY id_antecedentes";

   $this->gine_menarca = $old_value_gine_menarca;
   $this->gine_fur = $old_value_gine_fur;
   $this->obs_gestaciones = $old_value_obs_gestaciones;
   $this->obs_partos = $old_value_obs_partos;
   $this->obs_cesareas = $old_value_obs_cesareas;
   $this->obs_upn = $old_value_obs_upn;
   $this->obs_hijosvivos = $old_value_obs_hijosvivos;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_antecedentes']['Lookup_chk_ginob'][] = $rs->fields[0];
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
   $chk_ginob_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          foreach ($this->chk_ginob_1 as $Dados)
          {
              if ($Dados === $cadaselect[1])
              {
                  $chk_ginob_look .= $cadaselect[0] . "&nbsp;";
                  break;
              }
          }
          $x++; 
   }

?>
<input type="hidden" name="chk_ginob" value="<?php echo $this->form_encode_input($chk_ginob) . "\">" . $chk_ginob_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_chk_ginob();
   $x = 0 ; 
   $chk_ginob_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          foreach ($this->chk_ginob_1 as $Dados)
          {
              if ($Dados === $cadaselect[1])
              {
                  $chk_ginob_look .= $cadaselect[0] . "<br>";
                  break;
              }
          }
          $x++; 
   }
   $x = 0; 
   echo "<span id=\"id_read_on_chk_ginob\" class=\"css_chk_ginob_line\" style=\"" .  $sStyleReadLab_chk_ginob . "\">" . $this->form_format_readonly("chk_ginob", $this->form_encode_input($chk_ginob_look)) . "</span><span id=\"id_read_off_chk_ginob\" class=\"css_read_off_chk_ginob css_chk_ginob_line\" style=\"" . $sStyleReadInp_chk_ginob . "\">";
   echo "<div id=\"idAjaxCheckbox_chk_ginob\" class=\"css_chk_ginob_line\" style=\"display: inline-block\">\r\n";
   $y = 0 ; 
   echo "<table cellspacing=0 cellpadding=0 border=0>\r\n";
   echo " <tr>\r\n";
   unset($cadacheck); 
   while (!empty($todo[$x])) 
   {
          $cadacheck = explode("?#?", $todo[$x]) ; 
          if ($y == 1)
          {
              echo " </tr>\r\n";
              echo " <tr>\r\n";
              $y = 0;
          }
          echo "  <td class=\"scFormDataFontOdd  css_chk_ginob_line\">\r\n";
          $tempOptionId = "id-opt-chk_ginob-" . $x;
          echo "      <input type=checkbox id=\"" . $tempOptionId . "\" class=\"sc-ui-checkbox-chk_ginob sc-ui-checkbox-chk_ginob\" name=\"chk_ginob[]\" value=\"$cadacheck[1]\"" ; 
          foreach ($this->chk_ginob_1 as $Dados)
          {
              if ($Dados === $cadacheck[1])
              {
                  echo " checked" ; 
                  break;
              }
          }
          if (strtoupper($cadacheck[2]) == "S") 
          {
              if (empty($this->chk_ginob)) 
              {
                  echo " checked" ; 
              } 
          } 
          echo "  onClick=\"\" >" ; 
          echo "<label for=\"" . $tempOptionId . "\">" . $cadacheck[0] . "</label>";
          $x++ ; 
          $y++ ; 
          echo "  </td>\r\n";
   } 
   echo " </tr>\r\n";
   echo "</table>";
   echo "</div>\r\n";
   echo "</span>";
?> 
<?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_chk_ginob_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_chk_ginob_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
    if (!isset($this->nm_new_label['gine_menarca']))
    {
        $this->nm_new_label['gine_menarca'] = "Edad Menarca";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $gine_menarca = $this->gine_menarca;
   $sStyleHidden_gine_menarca = '';
   if (isset($this->nmgp_cmp_hidden['gine_menarca']) && $this->nmgp_cmp_hidden['gine_menarca'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['gine_menarca']);
       $sStyleHidden_gine_menarca = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_gine_menarca = 'display: none;';
   $sStyleReadInp_gine_menarca = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['gine_menarca']) && $this->nmgp_cmp_readonly['gine_menarca'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['gine_menarca']);
       $sStyleReadLab_gine_menarca = '';
       $sStyleReadInp_gine_menarca = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['gine_menarca']) && $this->nmgp_cmp_hidden['gine_menarca'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="gine_menarca" value="<?php echo $this->form_encode_input($gine_menarca) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_gine_menarca_line" id="hidden_field_data_gine_menarca" style="<?php echo $sStyleHidden_gine_menarca; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_gine_menarca_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_gine_menarca_label" style=""><span id="id_label_gine_menarca"><?php echo $this->nm_new_label['gine_menarca']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["gine_menarca"]) &&  $this->nmgp_cmp_readonly["gine_menarca"] == "on") { 

 ?>
<input type="hidden" name="gine_menarca" value="<?php echo $this->form_encode_input($gine_menarca) . "\">" . $gine_menarca . ""; ?>
<?php } else { ?>
<span id="id_read_on_gine_menarca" class="sc-ui-readonly-gine_menarca css_gine_menarca_line" style="<?php echo $sStyleReadLab_gine_menarca; ?>"><?php echo $this->form_format_readonly("gine_menarca", $this->form_encode_input($this->gine_menarca)); ?></span><span id="id_read_off_gine_menarca" class="css_read_off_gine_menarca<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_gine_menarca; ?>">
 <input class="sc-js-input scFormObjectOdd css_gine_menarca_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_gine_menarca" type=text name="gine_menarca" value="<?php echo $this->form_encode_input($gine_menarca) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['gine_menarca']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['gine_menarca']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['gine_menarca']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_gine_menarca_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_gine_menarca_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php $sStyleHidden_chk_ginob_dumb = ('' == $sStyleHidden_chk_ginob) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_chk_ginob_dumb" style="<?php echo $sStyleHidden_chk_ginob_dumb; ?>"></TD>
<?php $sStyleHidden_gine_menarca_dumb = ('' == $sStyleHidden_gine_menarca) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_gine_menarca_dumb" style="<?php echo $sStyleHidden_gine_menarca_dumb; ?>"></TD>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['gine_ciclos']))
    {
        $this->nm_new_label['gine_ciclos'] = "Ciclos";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $gine_ciclos = $this->gine_ciclos;
   $sStyleHidden_gine_ciclos = '';
   if (isset($this->nmgp_cmp_hidden['gine_ciclos']) && $this->nmgp_cmp_hidden['gine_ciclos'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['gine_ciclos']);
       $sStyleHidden_gine_ciclos = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_gine_ciclos = 'display: none;';
   $sStyleReadInp_gine_ciclos = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['gine_ciclos']) && $this->nmgp_cmp_readonly['gine_ciclos'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['gine_ciclos']);
       $sStyleReadLab_gine_ciclos = '';
       $sStyleReadInp_gine_ciclos = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['gine_ciclos']) && $this->nmgp_cmp_hidden['gine_ciclos'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="gine_ciclos" value="<?php echo $this->form_encode_input($gine_ciclos) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_gine_ciclos_line" id="hidden_field_data_gine_ciclos" style="<?php echo $sStyleHidden_gine_ciclos; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_gine_ciclos_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_gine_ciclos_label" style=""><span id="id_label_gine_ciclos"><?php echo $this->nm_new_label['gine_ciclos']; ?></span></span><br>
<?php
$gine_ciclos_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($gine_ciclos));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["gine_ciclos"]) &&  $this->nmgp_cmp_readonly["gine_ciclos"] == "on") { 

 ?>
<input type="hidden" name="gine_ciclos" value="<?php echo $this->form_encode_input($gine_ciclos) . "\">" . $gine_ciclos_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_gine_ciclos" class="sc-ui-readonly-gine_ciclos css_gine_ciclos_line" style="<?php echo $sStyleReadLab_gine_ciclos; ?>"><?php echo $this->form_format_readonly("gine_ciclos", $this->form_encode_input($gine_ciclos_val)); ?></span><span id="id_read_off_gine_ciclos" class="css_read_off_gine_ciclos<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_gine_ciclos; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_gine_ciclos_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="gine_ciclos" id="id_sc_field_gine_ciclos" rows="2" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $gine_ciclos; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_gine_ciclos_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_gine_ciclos_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
    if (!isset($this->nm_new_label['gine_fur']))
    {
        $this->nm_new_label['gine_fur'] = "FUR";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $gine_fur = $this->gine_fur;
   $sStyleHidden_gine_fur = '';
   if (isset($this->nmgp_cmp_hidden['gine_fur']) && $this->nmgp_cmp_hidden['gine_fur'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['gine_fur']);
       $sStyleHidden_gine_fur = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_gine_fur = 'display: none;';
   $sStyleReadInp_gine_fur = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['gine_fur']) && $this->nmgp_cmp_readonly['gine_fur'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['gine_fur']);
       $sStyleReadLab_gine_fur = '';
       $sStyleReadInp_gine_fur = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['gine_fur']) && $this->nmgp_cmp_hidden['gine_fur'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="gine_fur" value="<?php echo $this->form_encode_input($gine_fur) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_gine_fur_line" id="hidden_field_data_gine_fur" style="<?php echo $sStyleHidden_gine_fur; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_gine_fur_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_gine_fur_label" style=""><span id="id_label_gine_fur"><?php echo $this->nm_new_label['gine_fur']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["gine_fur"]) &&  $this->nmgp_cmp_readonly["gine_fur"] == "on") { 

 ?>
<input type="hidden" name="gine_fur" value="<?php echo $this->form_encode_input($gine_fur) . "\">" . $gine_fur . ""; ?>
<?php } else { ?>
<span id="id_read_on_gine_fur" class="sc-ui-readonly-gine_fur css_gine_fur_line" style="<?php echo $sStyleReadLab_gine_fur; ?>"><?php echo $this->form_format_readonly("gine_fur", $this->form_encode_input($gine_fur)); ?></span><span id="id_read_off_gine_fur" class="css_read_off_gine_fur<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_gine_fur; ?>"><?php
$tmp_form_data = $this->field_config['gine_fur']['date_format'];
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

 <input class="sc-js-input scFormObjectOdd css_gine_fur_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_gine_fur" type=text name="gine_fur" value="<?php echo $this->form_encode_input($gine_fur) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=10"; } ?> alt="{datatype: 'date', dateSep: '<?php echo $this->field_config['gine_fur']['date_sep']; ?>', dateFormat: '<?php echo $this->field_config['gine_fur']['date_format']; ?>', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span>
&nbsp;<span class="scFormDataHelpOdd"><?php echo $tmp_form_data; ?></span></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_gine_fur_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_gine_fur_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php $sStyleHidden_gine_ciclos_dumb = ('' == $sStyleHidden_gine_ciclos) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_gine_ciclos_dumb" style="<?php echo $sStyleHidden_gine_ciclos_dumb; ?>"></TD>
<?php $sStyleHidden_gine_fur_dumb = ('' == $sStyleHidden_gine_fur) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_gine_fur_dumb" style="<?php echo $sStyleHidden_gine_fur_dumb; ?>"></TD>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['gine_planifica']))
    {
        $this->nm_new_label['gine_planifica'] = "Planifica";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $gine_planifica = $this->gine_planifica;
   $sStyleHidden_gine_planifica = '';
   if (isset($this->nmgp_cmp_hidden['gine_planifica']) && $this->nmgp_cmp_hidden['gine_planifica'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['gine_planifica']);
       $sStyleHidden_gine_planifica = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_gine_planifica = 'display: none;';
   $sStyleReadInp_gine_planifica = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['gine_planifica']) && $this->nmgp_cmp_readonly['gine_planifica'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['gine_planifica']);
       $sStyleReadLab_gine_planifica = '';
       $sStyleReadInp_gine_planifica = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['gine_planifica']) && $this->nmgp_cmp_hidden['gine_planifica'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="gine_planifica" value="<?php echo $this->form_encode_input($gine_planifica) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_gine_planifica_line" id="hidden_field_data_gine_planifica" style="<?php echo $sStyleHidden_gine_planifica; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_gine_planifica_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_gine_planifica_label" style=""><span id="id_label_gine_planifica"><?php echo $this->nm_new_label['gine_planifica']; ?></span></span><br>
<?php
$gine_planifica_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($gine_planifica));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["gine_planifica"]) &&  $this->nmgp_cmp_readonly["gine_planifica"] == "on") { 

 ?>
<input type="hidden" name="gine_planifica" value="<?php echo $this->form_encode_input($gine_planifica) . "\">" . $gine_planifica_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_gine_planifica" class="sc-ui-readonly-gine_planifica css_gine_planifica_line" style="<?php echo $sStyleReadLab_gine_planifica; ?>"><?php echo $this->form_format_readonly("gine_planifica", $this->form_encode_input($gine_planifica_val)); ?></span><span id="id_read_off_gine_planifica" class="css_read_off_gine_planifica<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_gine_planifica; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_gine_planifica_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="gine_planifica" id="id_sc_field_gine_planifica" rows="2" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $gine_planifica; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_gine_planifica_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_gine_planifica_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
    if (!isset($this->nm_new_label['gine_sex_activa']))
    {
        $this->nm_new_label['gine_sex_activa'] = "Vida Sexual Activa?";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $gine_sex_activa = $this->gine_sex_activa;
   $sStyleHidden_gine_sex_activa = '';
   if (isset($this->nmgp_cmp_hidden['gine_sex_activa']) && $this->nmgp_cmp_hidden['gine_sex_activa'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['gine_sex_activa']);
       $sStyleHidden_gine_sex_activa = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_gine_sex_activa = 'display: none;';
   $sStyleReadInp_gine_sex_activa = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['gine_sex_activa']) && $this->nmgp_cmp_readonly['gine_sex_activa'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['gine_sex_activa']);
       $sStyleReadLab_gine_sex_activa = '';
       $sStyleReadInp_gine_sex_activa = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['gine_sex_activa']) && $this->nmgp_cmp_hidden['gine_sex_activa'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="gine_sex_activa" value="<?php echo $this->form_encode_input($gine_sex_activa) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_gine_sex_activa_line" id="hidden_field_data_gine_sex_activa" style="<?php echo $sStyleHidden_gine_sex_activa; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_gine_sex_activa_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_gine_sex_activa_label" style=""><span id="id_label_gine_sex_activa"><?php echo $this->nm_new_label['gine_sex_activa']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["gine_sex_activa"]) &&  $this->nmgp_cmp_readonly["gine_sex_activa"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_antecedentes']['Lookup_gine_sex_activa']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_antecedentes']['Lookup_gine_sex_activa'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_antecedentes']['Lookup_gine_sex_activa']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_antecedentes']['Lookup_gine_sex_activa'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_antecedentes']['Lookup_gine_sex_activa']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_antecedentes']['Lookup_gine_sex_activa'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_antecedentes']['Lookup_gine_sex_activa']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_antecedentes']['Lookup_gine_sex_activa'] = array(); 
    }

   $old_value_gine_menarca = $this->gine_menarca;
   $old_value_gine_fur = $this->gine_fur;
   $old_value_obs_gestaciones = $this->obs_gestaciones;
   $old_value_obs_partos = $this->obs_partos;
   $old_value_obs_cesareas = $this->obs_cesareas;
   $old_value_obs_upn = $this->obs_upn;
   $old_value_obs_hijosvivos = $this->obs_hijosvivos;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_gine_menarca = $this->gine_menarca;
   $unformatted_value_gine_fur = $this->gine_fur;
   $unformatted_value_obs_gestaciones = $this->obs_gestaciones;
   $unformatted_value_obs_partos = $this->obs_partos;
   $unformatted_value_obs_cesareas = $this->obs_cesareas;
   $unformatted_value_obs_upn = $this->obs_upn;
   $unformatted_value_obs_hijosvivos = $this->obs_hijosvivos;

   $chk_alergias_val_str = "''";
   if (!empty($this->chk_alergias))
   {
       if (is_array($this->chk_alergias))
       {
           $Tmp_array = $this->chk_alergias;
       }
       else
       {
           $Tmp_array = explode(";", $this->chk_alergias);
       }
       $chk_alergias_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $chk_alergias_val_str)
          {
             $chk_alergias_val_str .= ", ";
          }
          $chk_alergias_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $chk_quirurgicos_val_str = "''";
   if (!empty($this->chk_quirurgicos))
   {
       if (is_array($this->chk_quirurgicos))
       {
           $Tmp_array = $this->chk_quirurgicos;
       }
       else
       {
           $Tmp_array = explode(";", $this->chk_quirurgicos);
       }
       $chk_quirurgicos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $chk_quirurgicos_val_str)
          {
             $chk_quirurgicos_val_str .= ", ";
          }
          $chk_quirurgicos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $chk_ginob_val_str = "''";
   if (!empty($this->chk_ginob))
   {
       if (is_array($this->chk_ginob))
       {
           $Tmp_array = $this->chk_ginob;
       }
       else
       {
           $Tmp_array = explode(";", $this->chk_ginob);
       }
       $chk_ginob_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $chk_ginob_val_str)
          {
             $chk_ginob_val_str .= ", ";
          }
          $chk_ginob_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $chk_pulmonar_val_str = "''";
   if (!empty($this->chk_pulmonar))
   {
       if (is_array($this->chk_pulmonar))
       {
           $Tmp_array = $this->chk_pulmonar;
       }
       else
       {
           $Tmp_array = explode(";", $this->chk_pulmonar);
       }
       $chk_pulmonar_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $chk_pulmonar_val_str)
          {
             $chk_pulmonar_val_str .= ", ";
          }
          $chk_pulmonar_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $chk_drogas_val_str = "''";
   if (!empty($this->chk_drogas))
   {
       if (is_array($this->chk_drogas))
       {
           $Tmp_array = $this->chk_drogas;
       }
       else
       {
           $Tmp_array = explode(";", $this->chk_drogas);
       }
       $chk_drogas_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $chk_drogas_val_str)
          {
             $chk_drogas_val_str .= ", ";
          }
          $chk_drogas_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $chk_gastro_val_str = "''";
   if (!empty($this->chk_gastro))
   {
       if (is_array($this->chk_gastro))
       {
           $Tmp_array = $this->chk_gastro;
       }
       else
       {
           $Tmp_array = explode(";", $this->chk_gastro);
       }
       $chk_gastro_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $chk_gastro_val_str)
          {
             $chk_gastro_val_str .= ", ";
          }
          $chk_gastro_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $chk_endocrino_val_str = "''";
   if (!empty($this->chk_endocrino))
   {
       if (is_array($this->chk_endocrino))
       {
           $Tmp_array = $this->chk_endocrino;
       }
       else
       {
           $Tmp_array = explode(";", $this->chk_endocrino);
       }
       $chk_endocrino_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $chk_endocrino_val_str)
          {
             $chk_endocrino_val_str .= ", ";
          }
          $chk_endocrino_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $chk_hematologico_val_str = "''";
   if (!empty($this->chk_hematologico))
   {
       if (is_array($this->chk_hematologico))
       {
           $Tmp_array = $this->chk_hematologico;
       }
       else
       {
           $Tmp_array = explode(";", $this->chk_hematologico);
       }
       $chk_hematologico_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $chk_hematologico_val_str)
          {
             $chk_hematologico_val_str .= ", ";
          }
          $chk_hematologico_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $chk_cardio_val_str = "''";
   if (!empty($this->chk_cardio))
   {
       if (is_array($this->chk_cardio))
       {
           $Tmp_array = $this->chk_cardio;
       }
       else
       {
           $Tmp_array = explode(";", $this->chk_cardio);
       }
       $chk_cardio_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $chk_cardio_val_str)
          {
             $chk_cardio_val_str .= ", ";
          }
          $chk_cardio_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $chk_renal_val_str = "''";
   if (!empty($this->chk_renal))
   {
       if (is_array($this->chk_renal))
       {
           $Tmp_array = $this->chk_renal;
       }
       else
       {
           $Tmp_array = explode(";", $this->chk_renal);
       }
       $chk_renal_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $chk_renal_val_str)
          {
             $chk_renal_val_str .= ", ";
          }
          $chk_renal_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $chk_infecciones_val_str = "''";
   if (!empty($this->chk_infecciones))
   {
       if (is_array($this->chk_infecciones))
       {
           $Tmp_array = $this->chk_infecciones;
       }
       else
       {
           $Tmp_array = explode(";", $this->chk_infecciones);
       }
       $chk_infecciones_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $chk_infecciones_val_str)
          {
             $chk_infecciones_val_str .= ", ";
          }
          $chk_infecciones_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $chk_confisica_val_str = "''";
   if (!empty($this->chk_confisica))
   {
       if (is_array($this->chk_confisica))
       {
           $Tmp_array = $this->chk_confisica;
       }
       else
       {
           $Tmp_array = explode(";", $this->chk_confisica);
       }
       $chk_confisica_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $chk_confisica_val_str)
          {
             $chk_confisica_val_str .= ", ";
          }
          $chk_confisica_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $chk_neuro_val_str = "''";
   if (!empty($this->chk_neuro))
   {
       if (is_array($this->chk_neuro))
       {
           $Tmp_array = $this->chk_neuro;
       }
       else
       {
           $Tmp_array = explode(";", $this->chk_neuro);
       }
       $chk_neuro_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $chk_neuro_val_str)
          {
             $chk_neuro_val_str .= ", ";
          }
          $chk_neuro_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $chk_anestesico_val_str = "''";
   if (!empty($this->chk_anestesico))
   {
       if (is_array($this->chk_anestesico))
       {
           $Tmp_array = $this->chk_anestesico;
       }
       else
       {
           $Tmp_array = explode(";", $this->chk_anestesico);
       }
       $chk_anestesico_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $chk_anestesico_val_str)
          {
             $chk_anestesico_val_str .= ", ";
          }
          $chk_anestesico_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $opto_quirurgicos_val_str = "''";
   if (!empty($this->opto_quirurgicos))
   {
       if (is_array($this->opto_quirurgicos))
       {
           $Tmp_array = $this->opto_quirurgicos;
       }
       else
       {
           $Tmp_array = explode(";", $this->opto_quirurgicos);
       }
       $opto_quirurgicos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $opto_quirurgicos_val_str)
          {
             $opto_quirurgicos_val_str .= ", ";
          }
          $opto_quirurgicos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $opto_correccion_val_str = "''";
   if (!empty($this->opto_correccion))
   {
       if (is_array($this->opto_correccion))
       {
           $Tmp_array = $this->opto_correccion;
       }
       else
       {
           $Tmp_array = explode(";", $this->opto_correccion);
       }
       $opto_correccion_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $opto_correccion_val_str)
          {
             $opto_correccion_val_str .= ", ";
          }
          $opto_correccion_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id_sino, seleccion  FROM gs_list_sino  WHERE id_sino < 3 ORDER BY seleccion";

   $this->gine_menarca = $old_value_gine_menarca;
   $this->gine_fur = $old_value_gine_fur;
   $this->obs_gestaciones = $old_value_obs_gestaciones;
   $this->obs_partos = $old_value_obs_partos;
   $this->obs_cesareas = $old_value_obs_cesareas;
   $this->obs_upn = $old_value_obs_upn;
   $this->obs_hijosvivos = $old_value_obs_hijosvivos;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_antecedentes']['Lookup_gine_sex_activa'][] = $rs->fields[0];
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
   $gine_sex_activa_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->gine_sex_activa_1))
          {
              foreach ($this->gine_sex_activa_1 as $tmp_gine_sex_activa)
              {
                  if (trim($tmp_gine_sex_activa) === trim($cadaselect[1])) { $gine_sex_activa_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->gine_sex_activa) === trim($cadaselect[1])) { $gine_sex_activa_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="gine_sex_activa" value="<?php echo $this->form_encode_input($gine_sex_activa) . "\">" . $gine_sex_activa_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_gine_sex_activa();
   $x = 0 ; 
   $gine_sex_activa_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->gine_sex_activa_1))
          {
              foreach ($this->gine_sex_activa_1 as $tmp_gine_sex_activa)
              {
                  if (trim($tmp_gine_sex_activa) === trim($cadaselect[1])) { $gine_sex_activa_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->gine_sex_activa) === trim($cadaselect[1])) { $gine_sex_activa_look .= $cadaselect[0]; } 
          $x++; 
   }
   $x = 0; 
   echo "<span id=\"id_read_on_gine_sex_activa\" class=\"css_gine_sex_activa_line\" style=\"" .  $sStyleReadLab_gine_sex_activa . "\">" . $this->form_format_readonly("gine_sex_activa", $this->form_encode_input($gine_sex_activa_look)) . "</span><span id=\"id_read_off_gine_sex_activa\" class=\"css_read_off_gine_sex_activa css_gine_sex_activa_line\" style=\"" . $sStyleReadInp_gine_sex_activa . "\">";
   echo "<div id=\"idAjaxRadio_gine_sex_activa\" class=\"css_gine_sex_activa_line\" style=\"display: inline-block\">\r\n";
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
          echo "  <td class=\"scFormDataFontOdd css_gine_sex_activa_line\">\r\n";
          $tempOptionId = "id-opt-gine_sex_activa-" . $x;
          echo "    <input id=\"" . $tempOptionId . "\" type=radio name=\"gine_sex_activa\" value=\"$cadaradio[1]\" class=\"sc-ui-radio-gine_sex_activa sc-ui-radio-gine_sex_activa\"";
          if (trim($this->gine_sex_activa) === trim($cadaradio[1])) 
          { 
              echo " checked" ; 
          } 
          if (strtoupper($cadaradio[2]) == "S") 
          { 
              if (empty($this->gine_sex_activa)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_gine_sex_activa_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_gine_sex_activa_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php $sStyleHidden_gine_planifica_dumb = ('' == $sStyleHidden_gine_planifica) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_gine_planifica_dumb" style="<?php echo $sStyleHidden_gine_planifica_dumb; ?>"></TD>
<?php $sStyleHidden_gine_sex_activa_dumb = ('' == $sStyleHidden_gine_sex_activa) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_gine_sex_activa_dumb" style="<?php echo $sStyleHidden_gine_sex_activa_dumb; ?>"></TD>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['gine_obsevaciones']))
    {
        $this->nm_new_label['gine_obsevaciones'] = "Observaciones";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $gine_obsevaciones = $this->gine_obsevaciones;
   $sStyleHidden_gine_obsevaciones = '';
   if (isset($this->nmgp_cmp_hidden['gine_obsevaciones']) && $this->nmgp_cmp_hidden['gine_obsevaciones'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['gine_obsevaciones']);
       $sStyleHidden_gine_obsevaciones = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_gine_obsevaciones = 'display: none;';
   $sStyleReadInp_gine_obsevaciones = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['gine_obsevaciones']) && $this->nmgp_cmp_readonly['gine_obsevaciones'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['gine_obsevaciones']);
       $sStyleReadLab_gine_obsevaciones = '';
       $sStyleReadInp_gine_obsevaciones = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['gine_obsevaciones']) && $this->nmgp_cmp_hidden['gine_obsevaciones'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="gine_obsevaciones" value="<?php echo $this->form_encode_input($gine_obsevaciones) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_gine_obsevaciones_line" id="hidden_field_data_gine_obsevaciones" style="<?php echo $sStyleHidden_gine_obsevaciones; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_gine_obsevaciones_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_gine_obsevaciones_label" style=""><span id="id_label_gine_obsevaciones"><?php echo $this->nm_new_label['gine_obsevaciones']; ?></span></span><br>
<?php
$gine_obsevaciones_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($gine_obsevaciones));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["gine_obsevaciones"]) &&  $this->nmgp_cmp_readonly["gine_obsevaciones"] == "on") { 

 ?>
<input type="hidden" name="gine_obsevaciones" value="<?php echo $this->form_encode_input($gine_obsevaciones) . "\">" . $gine_obsevaciones_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_gine_obsevaciones" class="sc-ui-readonly-gine_obsevaciones css_gine_obsevaciones_line" style="<?php echo $sStyleReadLab_gine_obsevaciones; ?>"><?php echo $this->form_format_readonly("gine_obsevaciones", $this->form_encode_input($gine_obsevaciones_val)); ?></span><span id="id_read_off_gine_obsevaciones" class="css_read_off_gine_obsevaciones<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_gine_obsevaciones; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_gine_obsevaciones_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="gine_obsevaciones" id="id_sc_field_gine_obsevaciones" rows="2" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $gine_obsevaciones; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_gine_obsevaciones_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_gine_obsevaciones_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

    <TD class="scFormDataOdd" colspan="1" >&nbsp;</TD>




<?php if ($sc_hidden_yes > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } ?>
   </tr>
</TABLE></div><!-- bloco_f -->
   </td></tr></table>
   </div>
