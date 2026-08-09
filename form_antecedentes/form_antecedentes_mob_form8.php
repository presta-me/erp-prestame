<div id="form_antecedentes_mob_form8" style='<?php echo ($this->tabCssClass["form_antecedentes_mob_form8"]['class'] == 'scTabInactive' ? 'display: none; width: 1px; height: 0px; overflow: scroll' : ''); ?>'>
<?php $sc_hidden_no = 1; $sc_hidden_yes = 0; ?>
   <a name="bloco_0"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_11"><!-- bloco_c -->
<?php
?>
<TABLE align="center" id="hidden_bloco_11" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;">   <tr>


    <TD colspan="1" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont">PULMONAR</TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['chk_pulmonar']))
   {
       $this->nm_new_label['chk_pulmonar'] = "";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $chk_pulmonar = $this->chk_pulmonar;
   $sStyleHidden_chk_pulmonar = '';
   if (isset($this->nmgp_cmp_hidden['chk_pulmonar']) && $this->nmgp_cmp_hidden['chk_pulmonar'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['chk_pulmonar']);
       $sStyleHidden_chk_pulmonar = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_chk_pulmonar = 'display: none;';
   $sStyleReadInp_chk_pulmonar = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['chk_pulmonar']) && $this->nmgp_cmp_readonly['chk_pulmonar'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['chk_pulmonar']);
       $sStyleReadLab_chk_pulmonar = '';
       $sStyleReadInp_chk_pulmonar = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['chk_pulmonar']) && $this->nmgp_cmp_hidden['chk_pulmonar'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="chk_pulmonar" value="<?php echo $this->form_encode_input($this->chk_pulmonar) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php 
  if ($this->nmgp_opcao != "recarga") 
  {
      $this->chk_pulmonar_1 = explode(";", trim($this->chk_pulmonar));
  } 
  else
  {
      if (empty($this->chk_pulmonar))
      {
          $this->chk_pulmonar_1 = array(); 
      } 
      else
      {
          $this->chk_pulmonar_1 = $this->chk_pulmonar; 
          $this->chk_pulmonar= ""; 
          foreach ($this->chk_pulmonar_1 as $cada_chk_pulmonar)
          {
             if (!empty($this->chk_pulmonar))
             {
                 $this->chk_pulmonar.= ";"; 
             } 
             $this->chk_pulmonar.= $cada_chk_pulmonar; 
          } 
      } 
  } 
?> 

    <TD class="scFormDataOdd css_chk_pulmonar_line" id="hidden_field_data_chk_pulmonar" style="<?php echo $sStyleHidden_chk_pulmonar; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_chk_pulmonar_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_chk_pulmonar_label" style=""><span id="id_label_chk_pulmonar"><?php echo $this->nm_new_label['chk_pulmonar']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["chk_pulmonar"]) &&  $this->nmgp_cmp_readonly["chk_pulmonar"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_antecedentes_mob']['Lookup_chk_pulmonar']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_antecedentes_mob']['Lookup_chk_pulmonar'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_antecedentes_mob']['Lookup_chk_pulmonar']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_antecedentes_mob']['Lookup_chk_pulmonar'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_antecedentes_mob']['Lookup_chk_pulmonar']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_antecedentes_mob']['Lookup_chk_pulmonar'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_antecedentes_mob']['Lookup_chk_pulmonar']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_antecedentes_mob']['Lookup_chk_pulmonar'] = array(); 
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

   $nm_comando = "SELECT id_antecedentes, check_antecedente  FROM tipo_antecedentes  WHERE sistema = 1 ORDER BY id_antecedentes";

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_antecedentes_mob']['Lookup_chk_pulmonar'][] = $rs->fields[0];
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
   $chk_pulmonar_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          foreach ($this->chk_pulmonar_1 as $Dados)
          {
              if ($Dados === $cadaselect[1])
              {
                  $chk_pulmonar_look .= $cadaselect[0] . "&nbsp;";
                  break;
              }
          }
          $x++; 
   }

?>
<input type="hidden" name="chk_pulmonar" value="<?php echo $this->form_encode_input($chk_pulmonar) . "\">" . $chk_pulmonar_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_chk_pulmonar();
   $x = 0 ; 
   $chk_pulmonar_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          foreach ($this->chk_pulmonar_1 as $Dados)
          {
              if ($Dados === $cadaselect[1])
              {
                  $chk_pulmonar_look .= $cadaselect[0] . "<br>";
                  break;
              }
          }
          $x++; 
   }
   $x = 0; 
   echo "<span id=\"id_read_on_chk_pulmonar\" class=\"css_chk_pulmonar_line\" style=\"" .  $sStyleReadLab_chk_pulmonar . "\">" . $this->form_format_readonly("chk_pulmonar", $this->form_encode_input($chk_pulmonar_look)) . "</span><span id=\"id_read_off_chk_pulmonar\" class=\"css_read_off_chk_pulmonar css_chk_pulmonar_line\" style=\"" . $sStyleReadInp_chk_pulmonar . "\">";
   echo "<div id=\"idAjaxCheckbox_chk_pulmonar\" class=\"css_chk_pulmonar_line\" style=\"display: inline-block\">\r\n";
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
          echo "  <td class=\"scFormDataFontOdd  css_chk_pulmonar_line\">\r\n";
          $tempOptionId = "id-opt-chk_pulmonar-" . $x;
          echo "      <input type=checkbox id=\"" . $tempOptionId . "\" class=\"sc-ui-checkbox-chk_pulmonar sc-ui-checkbox-chk_pulmonar\" name=\"chk_pulmonar[]\" value=\"$cadacheck[1]\"" ; 
          foreach ($this->chk_pulmonar_1 as $Dados)
          {
              if ($Dados === $cadacheck[1])
              {
                  echo " checked" ; 
                  break;
              }
          }
          if (strtoupper($cadacheck[2]) == "S") 
          {
              if (empty($this->chk_pulmonar)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_chk_pulmonar_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_chk_pulmonar_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['pulmonar']))
    {
        $this->nm_new_label['pulmonar'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $pulmonar = $this->pulmonar;
   $sStyleHidden_pulmonar = '';
   if (isset($this->nmgp_cmp_hidden['pulmonar']) && $this->nmgp_cmp_hidden['pulmonar'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['pulmonar']);
       $sStyleHidden_pulmonar = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_pulmonar = 'display: none;';
   $sStyleReadInp_pulmonar = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['pulmonar']) && $this->nmgp_cmp_readonly['pulmonar'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['pulmonar']);
       $sStyleReadLab_pulmonar = '';
       $sStyleReadInp_pulmonar = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['pulmonar']) && $this->nmgp_cmp_hidden['pulmonar'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="pulmonar" value="<?php echo $this->form_encode_input($pulmonar) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_pulmonar_line" id="hidden_field_data_pulmonar" style="<?php echo $sStyleHidden_pulmonar; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_pulmonar_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_pulmonar_label" style=""><span id="id_label_pulmonar"><?php echo $this->nm_new_label['pulmonar']; ?></span></span><br>
<?php
$pulmonar_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($pulmonar));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["pulmonar"]) &&  $this->nmgp_cmp_readonly["pulmonar"] == "on") { 

 ?>
<input type="hidden" name="pulmonar" value="<?php echo $this->form_encode_input($pulmonar) . "\">" . $pulmonar_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_pulmonar" class="sc-ui-readonly-pulmonar css_pulmonar_line" style="<?php echo $sStyleReadLab_pulmonar; ?>"><?php echo $this->form_format_readonly("pulmonar", $this->form_encode_input($pulmonar_val)); ?></span><span id="id_read_off_pulmonar" class="css_read_off_pulmonar<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_pulmonar; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_pulmonar_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="pulmonar" id="id_sc_field_pulmonar" rows="2" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $pulmonar; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_pulmonar_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_pulmonar_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['hist_pulmonar']))
    {
        $this->nm_new_label['hist_pulmonar'] = "Antecedentes";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $hist_pulmonar = $this->hist_pulmonar;
   $sStyleHidden_hist_pulmonar = '';
   if (isset($this->nmgp_cmp_hidden['hist_pulmonar']) && $this->nmgp_cmp_hidden['hist_pulmonar'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['hist_pulmonar']);
       $sStyleHidden_hist_pulmonar = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_hist_pulmonar = 'display: none;';
   $sStyleReadInp_hist_pulmonar = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['hist_pulmonar']) && $this->nmgp_cmp_readonly['hist_pulmonar'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['hist_pulmonar']);
       $sStyleReadLab_hist_pulmonar = '';
       $sStyleReadInp_hist_pulmonar = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['hist_pulmonar']) && $this->nmgp_cmp_hidden['hist_pulmonar'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="hist_pulmonar" value="<?php echo $this->form_encode_input($hist_pulmonar) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_hist_pulmonar_line" id="hidden_field_data_hist_pulmonar" style="<?php echo $sStyleHidden_hist_pulmonar; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_hist_pulmonar_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_hist_pulmonar_label" style=""><span id="id_label_hist_pulmonar"><?php echo $this->nm_new_label['hist_pulmonar']; ?></span></span><br><input type="hidden" name="hist_pulmonar" value="<?php echo $this->form_encode_input($hist_pulmonar); ?>"><span id="id_ajax_label_hist_pulmonar"><?php echo nl2br($hist_pulmonar); ?></span>

<?php
$hist_pulmonar_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($hist_pulmonar));

?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_hist_pulmonar_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_hist_pulmonar_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






   </tr>
</TABLE></div><!-- bloco_f -->
   </td></tr></table>
   </div>
