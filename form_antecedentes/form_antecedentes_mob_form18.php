<div id="form_antecedentes_mob_form18" style='<?php echo ($this->tabCssClass["form_antecedentes_mob_form18"]['class'] == 'scTabInactive' ? 'display: none; width: 1px; height: 0px; overflow: scroll' : ''); ?>'>
<?php $sc_hidden_no = 1; $sc_hidden_yes = 0; ?>
   <a name="bloco_0"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_21"><!-- bloco_c -->
<?php
?>
<TABLE align="center" id="hidden_bloco_21" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;">   <tr>


    <TD colspan="1" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont">OPTOMETRIA</TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['opto_quirurgicos']))
   {
       $this->nm_new_label['opto_quirurgicos'] = "Quirurgicos";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $opto_quirurgicos = $this->opto_quirurgicos;
   $sStyleHidden_opto_quirurgicos = '';
   if (isset($this->nmgp_cmp_hidden['opto_quirurgicos']) && $this->nmgp_cmp_hidden['opto_quirurgicos'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['opto_quirurgicos']);
       $sStyleHidden_opto_quirurgicos = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_opto_quirurgicos = 'display: none;';
   $sStyleReadInp_opto_quirurgicos = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['opto_quirurgicos']) && $this->nmgp_cmp_readonly['opto_quirurgicos'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['opto_quirurgicos']);
       $sStyleReadLab_opto_quirurgicos = '';
       $sStyleReadInp_opto_quirurgicos = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['opto_quirurgicos']) && $this->nmgp_cmp_hidden['opto_quirurgicos'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="opto_quirurgicos" value="<?php echo $this->form_encode_input($this->opto_quirurgicos) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php 
  if ($this->nmgp_opcao != "recarga") 
  {
      $this->opto_quirurgicos_1 = explode(";", trim($this->opto_quirurgicos));
  } 
  else
  {
      if (empty($this->opto_quirurgicos))
      {
          $this->opto_quirurgicos_1= array(); 
      } 
      else
      {
          $this->opto_quirurgicos_1= $this->opto_quirurgicos; 
          $this->opto_quirurgicos= ""; 
          foreach ($this->opto_quirurgicos_1 as $cada_opto_quirurgicos)
          {
             if (!empty($opto_quirurgicos))
             {
                 $this->opto_quirurgicos.= ";"; 
             } 
             $this->opto_quirurgicos.= $cada_opto_quirurgicos; 
          } 
      } 
  } 
?> 

    <TD class="scFormDataOdd css_opto_quirurgicos_line" id="hidden_field_data_opto_quirurgicos" style="<?php echo $sStyleHidden_opto_quirurgicos; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_opto_quirurgicos_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_opto_quirurgicos_label" style=""><span id="id_label_opto_quirurgicos"><?php echo $this->nm_new_label['opto_quirurgicos']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["opto_quirurgicos"]) &&  $this->nmgp_cmp_readonly["opto_quirurgicos"] == "on") { 

$opto_quirurgicos_look = "";
 if (in_array("1", $this->opto_quirurgicos_1))  { $opto_quirurgicos_look .= "Refractiva<br />";} 
 if (in_array("2", $this->opto_quirurgicos_1))  { $opto_quirurgicos_look .= "Catarata<br />";} 
 if (in_array("3", $this->opto_quirurgicos_1))  { $opto_quirurgicos_look .= "Pterigio<br />";} 
?>
<input type="hidden" name="opto_quirurgicos" value="<?php echo $this->form_encode_input($opto_quirurgicos) . "\">" . $opto_quirurgicos_look . ""; ?>
<?php } else { ?>

<?php

$opto_quirurgicos_look = "";
 if (in_array("1", $this->opto_quirurgicos_1))  { $opto_quirurgicos_look .= "Refractiva<br />";} 
 if (in_array("2", $this->opto_quirurgicos_1))  { $opto_quirurgicos_look .= "Catarata<br />";} 
 if (in_array("3", $this->opto_quirurgicos_1))  { $opto_quirurgicos_look .= "Pterigio<br />";} 
?>
<span id="id_read_on_opto_quirurgicos" class="css_opto_quirurgicos_line" style="<?php echo $sStyleReadLab_opto_quirurgicos; ?>"><?php echo $this->form_format_readonly("opto_quirurgicos", $this->form_encode_input($opto_quirurgicos_look)); ?></span><span id="id_read_off_opto_quirurgicos" class="css_read_off_opto_quirurgicos css_opto_quirurgicos_line" style="<?php echo $sStyleReadInp_opto_quirurgicos; ?>"><?php echo "<div id=\"idAjaxCheckbox_opto_quirurgicos\" style=\"display: inline-block\" class=\"css_opto_quirurgicos_line\">\r\n"; ?><TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_opto_quirurgicos_line"><?php $tempOptionId = "id-opt-opto_quirurgicos" . $sc_seq_vert . "-1"; ?>
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-opto_quirurgicos sc-ui-checkbox-opto_quirurgicos" name="opto_quirurgicos[]" value="1"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_antecedentes_mob']['Lookup_opto_quirurgicos'][] = '1'; ?>
<?php  if (in_array("1", $this->opto_quirurgicos_1))  { echo " checked" ;} ?> onClick="" ><label for="<?php echo $tempOptionId ?>">Refractiva</label></TD>
</TR>
<TR>
  <TD class="scFormDataFontOdd css_opto_quirurgicos_line"><?php $tempOptionId = "id-opt-opto_quirurgicos" . $sc_seq_vert . "-2"; ?>
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-opto_quirurgicos sc-ui-checkbox-opto_quirurgicos" name="opto_quirurgicos[]" value="2"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_antecedentes_mob']['Lookup_opto_quirurgicos'][] = '2'; ?>
<?php  if (in_array("2", $this->opto_quirurgicos_1))  { echo " checked" ;} ?> onClick="" ><label for="<?php echo $tempOptionId ?>">Catarata</label></TD>
</TR>
<TR>
  <TD class="scFormDataFontOdd css_opto_quirurgicos_line"><?php $tempOptionId = "id-opt-opto_quirurgicos" . $sc_seq_vert . "-3"; ?>
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-opto_quirurgicos sc-ui-checkbox-opto_quirurgicos" name="opto_quirurgicos[]" value="3"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_antecedentes_mob']['Lookup_opto_quirurgicos'][] = '3'; ?>
<?php  if (in_array("3", $this->opto_quirurgicos_1))  { echo " checked" ;} ?> onClick="" ><label for="<?php echo $tempOptionId ?>">Pterigio</label></TD>
</TR></TABLE>
<?php echo "</div>\r\n"; ?></span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_opto_quirurgicos_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_opto_quirurgicos_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['opto_correccion']))
   {
       $this->nm_new_label['opto_correccion'] = "Correccion";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $opto_correccion = $this->opto_correccion;
   $sStyleHidden_opto_correccion = '';
   if (isset($this->nmgp_cmp_hidden['opto_correccion']) && $this->nmgp_cmp_hidden['opto_correccion'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['opto_correccion']);
       $sStyleHidden_opto_correccion = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_opto_correccion = 'display: none;';
   $sStyleReadInp_opto_correccion = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['opto_correccion']) && $this->nmgp_cmp_readonly['opto_correccion'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['opto_correccion']);
       $sStyleReadLab_opto_correccion = '';
       $sStyleReadInp_opto_correccion = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['opto_correccion']) && $this->nmgp_cmp_hidden['opto_correccion'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="opto_correccion" value="<?php echo $this->form_encode_input($this->opto_correccion) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php 
  if ($this->nmgp_opcao != "recarga") 
  {
      $this->opto_correccion_1 = explode(";", trim($this->opto_correccion));
  } 
  else
  {
      if (empty($this->opto_correccion))
      {
          $this->opto_correccion_1= array(); 
          $this->opto_correccion= "";
      } 
      else
      {
          $this->opto_correccion_1= $this->opto_correccion; 
          $this->opto_correccion= ""; 
          foreach ($this->opto_correccion_1 as $cada_opto_correccion)
          {
             if (!empty($opto_correccion))
             {
                 $this->opto_correccion.= ";"; 
             } 
             $this->opto_correccion.= $cada_opto_correccion; 
          } 
      } 
  } 
?> 

    <TD class="scFormDataOdd css_opto_correccion_line" id="hidden_field_data_opto_correccion" style="<?php echo $sStyleHidden_opto_correccion; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_opto_correccion_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_opto_correccion_label" style=""><span id="id_label_opto_correccion"><?php echo $this->nm_new_label['opto_correccion']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["opto_correccion"]) &&  $this->nmgp_cmp_readonly["opto_correccion"] == "on") { 

$opto_correccion_look = "";
 if ($this->opto_correccion == "1") { $opto_correccion_look .= "Permanente" ;} 
 if ($this->opto_correccion == "2") { $opto_correccion_look .= "Lejos" ;} 
 if ($this->opto_correccion == "3") { $opto_correccion_look .= "Cerca" ;} 
 if ($this->opto_correccion == "4") { $opto_correccion_look .= "Descanso" ;} 
 if (empty($opto_correccion_look)) { $opto_correccion_look = $this->opto_correccion; }
?>
<input type="hidden" name="opto_correccion" value="<?php echo $this->form_encode_input($opto_correccion) . "\">" . $opto_correccion_look . ""; ?>
<?php } else { ?>

<?php

$opto_correccion_look = "";
 if ($this->opto_correccion == "1") { $opto_correccion_look .= "Permanente" ;} 
 if ($this->opto_correccion == "2") { $opto_correccion_look .= "Lejos" ;} 
 if ($this->opto_correccion == "3") { $opto_correccion_look .= "Cerca" ;} 
 if ($this->opto_correccion == "4") { $opto_correccion_look .= "Descanso" ;} 
 if (empty($opto_correccion_look)) { $opto_correccion_look = $this->opto_correccion; }
?>
<span id="id_read_on_opto_correccion" class="css_opto_correccion_line" style="<?php echo $sStyleReadLab_opto_correccion; ?>"><?php echo $this->form_format_readonly("opto_correccion", $this->form_encode_input($opto_correccion_look)); ?></span><span id="id_read_off_opto_correccion" class="css_read_off_opto_correccion css_opto_correccion_line" style="<?php echo $sStyleReadInp_opto_correccion; ?>"><?php echo "<div id=\"idAjaxCheckbox_opto_correccion\" style=\"display: inline-block\" class=\"css_opto_correccion_line\">\r\n"; ?><TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_opto_correccion_line"><?php $tempOptionId = "id-opt-opto_correccion" . $sc_seq_vert . "-1"; ?>
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-opto_correccion sc-ui-checkbox-opto_correccion" name="opto_correccion[]" value="1"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_antecedentes_mob']['Lookup_opto_correccion'][] = '1'; ?>
<?php  if (in_array("1", $this->opto_correccion_1))  { echo " checked" ;} ?> onClick="" ><label for="<?php echo $tempOptionId ?>">Permanente</label></TD>
</TR>
<TR>
  <TD class="scFormDataFontOdd css_opto_correccion_line"><?php $tempOptionId = "id-opt-opto_correccion" . $sc_seq_vert . "-2"; ?>
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-opto_correccion sc-ui-checkbox-opto_correccion" name="opto_correccion[]" value="2"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_antecedentes_mob']['Lookup_opto_correccion'][] = '2'; ?>
<?php  if (in_array("2", $this->opto_correccion_1))  { echo " checked" ;} ?> onClick="" ><label for="<?php echo $tempOptionId ?>">Lejos</label></TD>
</TR>
<TR>
  <TD class="scFormDataFontOdd css_opto_correccion_line"><?php $tempOptionId = "id-opt-opto_correccion" . $sc_seq_vert . "-3"; ?>
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-opto_correccion sc-ui-checkbox-opto_correccion" name="opto_correccion[]" value="3"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_antecedentes_mob']['Lookup_opto_correccion'][] = '3'; ?>
<?php  if (in_array("3", $this->opto_correccion_1))  { echo " checked" ;} ?> onClick="" ><label for="<?php echo $tempOptionId ?>">Cerca</label></TD>
</TR>
<TR>
  <TD class="scFormDataFontOdd css_opto_correccion_line"><?php $tempOptionId = "id-opt-opto_correccion" . $sc_seq_vert . "-4"; ?>
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-opto_correccion sc-ui-checkbox-opto_correccion" name="opto_correccion[]" value="4"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_antecedentes_mob']['Lookup_opto_correccion'][] = '4'; ?>
<?php  if (in_array("4", $this->opto_correccion_1))  { echo " checked" ;} ?> onClick="" ><label for="<?php echo $tempOptionId ?>">Descanso</label></TD>
</TR></TABLE>
<?php echo "</div>\r\n"; ?></span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_opto_correccion_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_opto_correccion_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['opto_otros']))
    {
        $this->nm_new_label['opto_otros'] = "Otros";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $opto_otros = $this->opto_otros;
   $sStyleHidden_opto_otros = '';
   if (isset($this->nmgp_cmp_hidden['opto_otros']) && $this->nmgp_cmp_hidden['opto_otros'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['opto_otros']);
       $sStyleHidden_opto_otros = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_opto_otros = 'display: none;';
   $sStyleReadInp_opto_otros = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['opto_otros']) && $this->nmgp_cmp_readonly['opto_otros'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['opto_otros']);
       $sStyleReadLab_opto_otros = '';
       $sStyleReadInp_opto_otros = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['opto_otros']) && $this->nmgp_cmp_hidden['opto_otros'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="opto_otros" value="<?php echo $this->form_encode_input($opto_otros) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_opto_otros_line" id="hidden_field_data_opto_otros" style="<?php echo $sStyleHidden_opto_otros; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_opto_otros_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_opto_otros_label" style=""><span id="id_label_opto_otros"><?php echo $this->nm_new_label['opto_otros']; ?></span></span><br>
<?php
$opto_otros_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($opto_otros));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["opto_otros"]) &&  $this->nmgp_cmp_readonly["opto_otros"] == "on") { 

 ?>
<input type="hidden" name="opto_otros" value="<?php echo $this->form_encode_input($opto_otros) . "\">" . $opto_otros_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_opto_otros" class="sc-ui-readonly-opto_otros css_opto_otros_line" style="<?php echo $sStyleReadLab_opto_otros; ?>"><?php echo $this->form_format_readonly("opto_otros", $this->form_encode_input($opto_otros_val)); ?></span><span id="id_read_off_opto_otros" class="css_read_off_opto_otros<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_opto_otros; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_opto_otros_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="opto_otros" id="id_sc_field_opto_otros" rows="2" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $opto_otros; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_opto_otros_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_opto_otros_text"></span></td></tr></table></td></tr></table> </TD>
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
<tr><td>
<?php
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_antecedentes_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_antecedentes_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_antecedentes_mob']['run_iframe'] != "R")
{
?>
    <table style="border-collapse: collapse; border-width: 0px; width: 100%"><tr><td class="scFormToolbar" style="padding: 0px; spacing: 0px">
    <table style="border-collapse: collapse; border-width: 0px; width: 100%">
    <tr> 
     <td nowrap align="left" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_antecedentes_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_antecedentes_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_antecedentes_mob']['run_iframe'] != "R")
{
    $NM_btn = false;
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['first'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "binicio", "scBtnFn_sys_format_ini()", "scBtnFn_sys_format_ini()", "sc_b_ini_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-19", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['back'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bretorna", "scBtnFn_sys_format_ret()", "scBtnFn_sys_format_ret()", "sc_b_ret_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-20", "", "");?>
 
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
       <?php echo nmButtonOutput($this->arr_buttons, "bavanca", "scBtnFn_sys_format_ava()", "scBtnFn_sys_format_ava()", "sc_b_avc_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-21", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['last'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bfinal", "scBtnFn_sys_format_fim()", "scBtnFn_sys_format_fim()", "sc_b_fim_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-22", "", "");?>
 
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
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_antecedentes_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_antecedentes_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_antecedentes_mob']['run_iframe'] != "R")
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
<?php if (('novo' != $this->nmgp_opcao || $this->Embutida_form) && !$this->nmgp_form_empty && $_SESSION['sc_session'][$this->Ini->sc_page]['form_antecedentes_mob']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_antecedentes_mob']['run_iframe'] != "F") { if ('parcial' == $this->form_paginacao) {?><script>summary_atualiza(<?php echo ($_SESSION['sc_session'][$this->Ini->sc_page]['form_antecedentes_mob']['reg_start'] + 1). ", " . $_SESSION['sc_session'][$this->Ini->sc_page]['form_antecedentes_mob']['reg_qtd'] . ", " . ($_SESSION['sc_session'][$this->Ini->sc_page]['form_antecedentes_mob']['total'] + 1)?>);</script><?php }} ?>
<?php if (('novo' != $this->nmgp_opcao || $this->Embutida_form) && !$this->nmgp_form_empty && $_SESSION['sc_session'][$this->Ini->sc_page]['form_antecedentes_mob']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_antecedentes_mob']['run_iframe'] != "F") { if ('total' == $this->form_paginacao) {?><script>summary_atualiza(1, <?php echo $this->sc_max_reg . ", " . $this->sc_max_reg?>);</script><?php }} ?>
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
 $NM_pag_atual = "form_antecedentes_mob_form0";
 if (isset($this->nmgp_ancora) && $this->nmgp_ancora != "")
 {
     $NM_pag_atual = "form_antecedentes_mob_form" . $this->nmgp_ancora;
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
  $nm_sc_blocos_da_pag = array(0,1,2,3,4,5,6,7,8,9,10,11,12,13,14,15,16,17,18,19,20,21);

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
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_antecedentes_mob']['masterValue']))
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_antecedentes_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_antecedentes_mob']['dashboard_info']['under_dashboard']) {
?>
var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['form_antecedentes_mob']['dashboard_info']['parent_widget']; ?>']");
if (dbParentFrame && dbParentFrame[0] && dbParentFrame[0].contentWindow.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_antecedentes_mob']['masterValue'] as $cmp_master => $val_master)
        {
?>
    dbParentFrame[0].contentWindow.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_antecedentes_mob']['masterValue']);
?>
}
<?php
    }
    else {
?>
if (parent && parent.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_antecedentes_mob']['masterValue'] as $cmp_master => $val_master)
        {
?>
    parent.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_antecedentes_mob']['masterValue']);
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
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_antecedentes_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_antecedentes_mob']['dashboard_info']['under_dashboard']) {
?>
<script>
 var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['form_antecedentes_mob']['dashboard_info']['parent_widget']; ?>']");
 dbParentFrame[0].contentWindow.scAjaxDetailStatus("form_antecedentes_mob");
</script>
<?php
    }
    else {
        $sTamanhoIframe = isset($_POST['sc_ifr_height']) && '' != $_POST['sc_ifr_height'] ? '"' . $_POST['sc_ifr_height'] . '"' : '$(document).innerHeight()';
?>
<script>
 parent.scAjaxDetailStatus("form_antecedentes_mob");
 parent.scAjaxDetailHeight("form_antecedentes_mob", <?php echo $sTamanhoIframe; ?>);
</script>
<?php
    }
}
elseif (isset($_GET['script_case_detail']) && 'Y' == $_GET['script_case_detail'])
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_antecedentes_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_antecedentes_mob']['dashboard_info']['under_dashboard']) {
    }
    else {
    $sTamanhoIframe = isset($_GET['sc_ifr_height']) && '' != $_GET['sc_ifr_height'] ? '"' . $_GET['sc_ifr_height'] . '"' : '$(document).innerHeight()';
?>
<script>
 if (0 == <?php echo $sTamanhoIframe; ?>) {
  setTimeout(function() {
   parent.scAjaxDetailHeight("form_antecedentes_mob", <?php echo $sTamanhoIframe; ?>);
  }, 100);
 }
 else {
  parent.scAjaxDetailHeight("form_antecedentes_mob", <?php echo $sTamanhoIframe; ?>);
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
if ($this->lig_edit_lookup && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_antecedentes_mob']['sc_modal']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_antecedentes_mob']['sc_modal'])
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
	function scBtnFn_sys_format_ini() {
		if ($("#sc_b_ini_b.sc-unique-btn-1").length && $("#sc_b_ini_b.sc-unique-btn-1").is(":visible")) {
			nm_move ('inicio');
			 return;
		}
		if ($("#sc_b_ini_b.sc-unique-btn-19").length && $("#sc_b_ini_b.sc-unique-btn-19").is(":visible")) {
			nm_move ('inicio');
			 return;
		}
	}
	function scBtnFn_sys_format_ret() {
		if ($("#sc_b_ret_b.sc-unique-btn-2").length && $("#sc_b_ret_b.sc-unique-btn-2").is(":visible")) {
			nm_move ('retorna');
			 return;
		}
		if ($("#sc_b_ret_b.sc-unique-btn-20").length && $("#sc_b_ret_b.sc-unique-btn-20").is(":visible")) {
			nm_move ('retorna');
			 return;
		}
	}
	function scBtnFn_sys_format_ava() {
		if ($("#sc_b_avc_b.sc-unique-btn-3").length && $("#sc_b_avc_b.sc-unique-btn-3").is(":visible")) {
			nm_move ('avanca');
			 return;
		}
		if ($("#sc_b_avc_b.sc-unique-btn-21").length && $("#sc_b_avc_b.sc-unique-btn-21").is(":visible")) {
			nm_move ('avanca');
			 return;
		}
	}
	function scBtnFn_sys_format_fim() {
		if ($("#sc_b_fim_b.sc-unique-btn-4").length && $("#sc_b_fim_b.sc-unique-btn-4").is(":visible")) {
			nm_move ('final');
			 return;
		}
		if ($("#sc_b_fim_b.sc-unique-btn-22").length && $("#sc_b_fim_b.sc-unique-btn-22").is(":visible")) {
			nm_move ('final');
			 return;
		}
	}
	function scBtnFn_sys_format_alt() {
		if ($("#sc_b_upd_b.sc-unique-btn-5").length && $("#sc_b_upd_b.sc-unique-btn-5").is(":visible")) {
			nm_atualiza ('alterar');
			 return;
		}
		if ($("#sc_b_upd_t.sc-unique-btn-10").length && $("#sc_b_upd_t.sc-unique-btn-10").is(":visible")) {
			nm_atualiza ('alterar');
			 return;
		}
	}
	function scBtnFn_sys_format_sai_modal() {
		if ($("#sc_b_sai_b.sc-unique-btn-6").length && $("#sc_b_sai_b.sc-unique-btn-6").is(":visible")) {
			scFormClose_F6('<?php echo $nm_url_saida; ?>'); return false;
			 return;
		}
	}
	function scBtnFn_sys_format_inc() {
		if ($("#sc_b_new_t.sc-unique-btn-7").length && $("#sc_b_new_t.sc-unique-btn-7").is(":visible")) {
			nm_move ('novo');
			 return;
		}
		if ($("#sc_b_ins_t.sc-unique-btn-8").length && $("#sc_b_ins_t.sc-unique-btn-8").is(":visible")) {
			nm_atualiza ('incluir');
			 return;
		}
	}
	function scBtnFn_sys_format_cnl() {
		if ($("#sc_b_sai_t.sc-unique-btn-9").length && $("#sc_b_sai_t.sc-unique-btn-9").is(":visible")) {
			<?php echo $this->NM_cancel_insert_new ?> document.F5.submit();
			 return;
		}
	}
	function scBtnFn_sys_format_exc() {
		if ($("#sc_b_del_t.sc-unique-btn-11").length && $("#sc_b_del_t.sc-unique-btn-11").is(":visible")) {
			nm_atualiza ('excluir');
			 return;
		}
	}
	function scBtnFn_sys_separator() {
		if ($("#sys_separator.sc-unique-btn-12").length && $("#sys_separator.sc-unique-btn-12").is(":visible")) {
			return false;
			 return;
		}
	}
	function scBtnFn_sys_format_copy() {
		if ($("#sc_b_clone_t.sc-unique-btn-13").length && $("#sc_b_clone_t.sc-unique-btn-13").is(":visible")) {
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
		if ($("#sc_b_sai_t.sc-unique-btn-14").length && $("#sc_b_sai_t.sc-unique-btn-14").is(":visible")) {
			scFormClose_F5('<?php echo $nm_url_saida; ?>');
			 return;
		}
		if ($("#sc_b_sai_t.sc-unique-btn-15").length && $("#sc_b_sai_t.sc-unique-btn-15").is(":visible")) {
			scFormClose_F5('<?php echo $nm_url_saida; ?>');
			 return;
		}
		if ($("#sc_b_sai_t.sc-unique-btn-16").length && $("#sc_b_sai_t.sc-unique-btn-16").is(":visible")) {
			scFormClose_F6('<?php echo $nm_url_saida; ?>'); return false;
			 return;
		}
		if ($("#sc_b_sai_t.sc-unique-btn-17").length && $("#sc_b_sai_t.sc-unique-btn-17").is(":visible")) {
			scFormClose_F6('<?php echo $nm_url_saida; ?>'); return false;
			 return;
		}
		if ($("#sc_b_sai_t.sc-unique-btn-18").length && $("#sc_b_sai_t.sc-unique-btn-18").is(":visible")) {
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
$_SESSION['sc_session'][$this->Ini->sc_page]['form_antecedentes_mob']['buttonStatus'] = $this->nmgp_botoes;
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
