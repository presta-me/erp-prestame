<div id="form_permiso_ta_form3" style='<?php echo ($this->tabCssClass["form_permiso_ta_form3"]['class'] == 'scTabInactive' ? 'display: none; width: 1px; height: 0px; overflow: scroll' : ''); ?>'>
<?php $sc_hidden_no = 1; $sc_hidden_yes = 0; ?>
   <a name="bloco_0"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_4"><!-- bloco_c -->
<?php
   if (!isset($this->nmgp_cmp_hidden['id']))
   {
       $this->nmgp_cmp_hidden['id'] = 'off';
   }
?>
<TABLE align="center" id="hidden_bloco_4" class="scFormTable" width="100%" style="height: 100%;"><?php
           if ('novo' != $this->nmgp_opcao && !isset($this->nmgp_cmp_readonly['id']))
           {
               $this->nmgp_cmp_readonly['id'] = 'on';
           }
?>
<?php $sStyleHidden_ta_personal_dumb = ('' == $sStyleHidden_ta_personal) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_ta_personal_dumb" style="<?php echo $sStyleHidden_ta_personal_dumb; ?>"></TD>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['sistema_acceso']))
   {
       $this->nm_new_label['sistema_acceso'] = "Sistema Acceso";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $sistema_acceso = $this->sistema_acceso;
   $sStyleHidden_sistema_acceso = '';
   if (isset($this->nmgp_cmp_hidden['sistema_acceso']) && $this->nmgp_cmp_hidden['sistema_acceso'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['sistema_acceso']);
       $sStyleHidden_sistema_acceso = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_sistema_acceso = 'display: none;';
   $sStyleReadInp_sistema_acceso = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['sistema_acceso']) && $this->nmgp_cmp_readonly['sistema_acceso'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['sistema_acceso']);
       $sStyleReadLab_sistema_acceso = '';
       $sStyleReadInp_sistema_acceso = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['sistema_acceso']) && $this->nmgp_cmp_hidden['sistema_acceso'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="sistema_acceso" value="<?php echo $this->form_encode_input($this->sistema_acceso) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php 
  if ($this->nmgp_opcao != "recarga") 
  {
      $this->sistema_acceso_1 = explode(";", trim($this->sistema_acceso));
  } 
  else
  {
      if (empty($this->sistema_acceso))
      {
          $this->sistema_acceso_1= array(); 
          $this->sistema_acceso= "0";
      } 
      else
      {
          $this->sistema_acceso_1= $this->sistema_acceso; 
          $this->sistema_acceso= ""; 
          foreach ($this->sistema_acceso_1 as $cada_sistema_acceso)
          {
             if (!empty($sistema_acceso))
             {
                 $this->sistema_acceso.= ";"; 
             } 
             $this->sistema_acceso.= $cada_sistema_acceso; 
          } 
      } 
  } 
?> 

    <TD class="scFormDataOdd css_sistema_acceso_line" id="hidden_field_data_sistema_acceso" style="<?php echo $sStyleHidden_sistema_acceso; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_sistema_acceso_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_sistema_acceso_label"><span id="id_label_sistema_acceso"><?php echo $this->nm_new_label['sistema_acceso']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["sistema_acceso"]) &&  $this->nmgp_cmp_readonly["sistema_acceso"] == "on") { 

$sistema_acceso_look = "";
 if ($this->sistema_acceso == "1") { $sistema_acceso_look .= "Andamio" ;} 
 if ($this->sistema_acceso == "1") { $sistema_acceso_look .= "Escalera" ;} 
 if ($this->sistema_acceso == "1") { $sistema_acceso_look .= "Elevador personal o grúa con canasta" ;} 
 if (empty($sistema_acceso_look)) { $sistema_acceso_look = $this->sistema_acceso; }
?>
<input type="hidden" name="sistema_acceso" value="<?php echo $this->form_encode_input($sistema_acceso) . "\">" . $sistema_acceso_look . ""; ?>
<?php } else { ?>

<?php

$sistema_acceso_look = "";
 if ($this->sistema_acceso == "1") { $sistema_acceso_look .= "Andamio" ;} 
 if ($this->sistema_acceso == "1") { $sistema_acceso_look .= "Escalera" ;} 
 if ($this->sistema_acceso == "1") { $sistema_acceso_look .= "Elevador personal o grúa con canasta" ;} 
 if (empty($sistema_acceso_look)) { $sistema_acceso_look = $this->sistema_acceso; }
?>
<span id="id_read_on_sistema_acceso" class="css_sistema_acceso_line" style="<?php echo $sStyleReadLab_sistema_acceso; ?>"><?php echo $this->form_encode_input($sistema_acceso_look); ?></span><span id="id_read_off_sistema_acceso" class="css_sistema_acceso_line" style="<?php echo $sStyleReadInp_sistema_acceso; ?>"><?php echo "<div id=\"idAjaxCheckbox_sistema_acceso\" style=\"display: inline-block\" class=\"css_sistema_acceso_line\">\r\n"; ?><TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_sistema_acceso_line"><?php $tempOptionId = "id-opt-sistema_acceso" . $sc_seq_vert . "-1"; ?>
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-sistema_acceso sc-ui-checkbox-sistema_acceso" name="sistema_acceso[]" value="1"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_permiso_ta']['Lookup_sistema_acceso'][] = '1'; ?>
<?php  if (in_array("1", $this->sistema_acceso_1))  { echo " checked" ;} ?> onClick="" ><label for="<?php echo $tempOptionId ?>">Andamio</label></TD>
  <TD class="scFormDataFontOdd css_sistema_acceso_line"><?php $tempOptionId = "id-opt-sistema_acceso" . $sc_seq_vert . "-2"; ?>
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-sistema_acceso sc-ui-checkbox-sistema_acceso" name="sistema_acceso[]" value="1"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_permiso_ta']['Lookup_sistema_acceso'][] = '1'; ?>
<?php  if (in_array("1", $this->sistema_acceso_1))  { echo " checked" ;} ?> onClick="" ><label for="<?php echo $tempOptionId ?>">Escalera</label></TD>
  <TD class="scFormDataFontOdd css_sistema_acceso_line"><?php $tempOptionId = "id-opt-sistema_acceso" . $sc_seq_vert . "-3"; ?>
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-sistema_acceso sc-ui-checkbox-sistema_acceso" name="sistema_acceso[]" value="1"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_permiso_ta']['Lookup_sistema_acceso'][] = '1'; ?>
<?php  if (in_array("1", $this->sistema_acceso_1))  { echo " checked" ;} ?> onClick="" ><label for="<?php echo $tempOptionId ?>">Elevador personal o grúa con canasta</label></TD>
</TR></TABLE>
<?php echo "</div>\r\n"; ?></span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_sistema_acceso_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_sistema_acceso_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
    if (!isset($this->nm_new_label['sistema_acceso_o']))
    {
        $this->nm_new_label['sistema_acceso_o'] = "¿otro sistema de acceso?";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $sistema_acceso_o = $this->sistema_acceso_o;
   $sStyleHidden_sistema_acceso_o = '';
   if (isset($this->nmgp_cmp_hidden['sistema_acceso_o']) && $this->nmgp_cmp_hidden['sistema_acceso_o'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['sistema_acceso_o']);
       $sStyleHidden_sistema_acceso_o = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_sistema_acceso_o = 'display: none;';
   $sStyleReadInp_sistema_acceso_o = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['sistema_acceso_o']) && $this->nmgp_cmp_readonly['sistema_acceso_o'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['sistema_acceso_o']);
       $sStyleReadLab_sistema_acceso_o = '';
       $sStyleReadInp_sistema_acceso_o = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['sistema_acceso_o']) && $this->nmgp_cmp_hidden['sistema_acceso_o'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="sistema_acceso_o" value="<?php echo $this->form_encode_input($sistema_acceso_o) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_sistema_acceso_o_line" id="hidden_field_data_sistema_acceso_o" style="<?php echo $sStyleHidden_sistema_acceso_o; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_sistema_acceso_o_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_sistema_acceso_o_label"><span id="id_label_sistema_acceso_o"><?php echo $this->nm_new_label['sistema_acceso_o']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["sistema_acceso_o"]) &&  $this->nmgp_cmp_readonly["sistema_acceso_o"] == "on") { 

 ?>
<input type="hidden" name="sistema_acceso_o" value="<?php echo $this->form_encode_input($sistema_acceso_o) . "\">" . $sistema_acceso_o . ""; ?>
<?php } else { ?>
<span id="id_read_on_sistema_acceso_o" class="sc-ui-readonly-sistema_acceso_o css_sistema_acceso_o_line" style="<?php echo $sStyleReadLab_sistema_acceso_o; ?>"><?php echo $this->form_encode_input($this->sistema_acceso_o); ?></span><span id="id_read_off_sistema_acceso_o" style="white-space: nowrap;<?php echo $sStyleReadInp_sistema_acceso_o; ?>">
 <input class="sc-js-input scFormObjectOdd css_sistema_acceso_o_obj" style="" id="id_sc_field_sistema_acceso_o" type=text name="sistema_acceso_o" value="<?php echo $this->form_encode_input($sistema_acceso_o) ?>"
 size=50 maxlength=100 alt="{datatype: 'text', maxLength: 100, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_sistema_acceso_o_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_sistema_acceso_o_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_sistema_acceso_dumb = ('' == $sStyleHidden_sistema_acceso) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_sistema_acceso_dumb" style="<?php echo $sStyleHidden_sistema_acceso_dumb; ?>"></TD>
<?php $sStyleHidden_sistema_acceso_o_dumb = ('' == $sStyleHidden_sistema_acceso_o) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_sistema_acceso_o_dumb" style="<?php echo $sStyleHidden_sistema_acceso_o_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_5"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_5"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_5" class="scFormTable" width="100%" style="height: 100%;"><?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['tiene_tar']))
    {
        $this->nm_new_label['tiene_tar'] = "Cumple otro trabajo de alto riesgo";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $tiene_tar = $this->tiene_tar;
   $sStyleHidden_tiene_tar = '';
   if (isset($this->nmgp_cmp_hidden['tiene_tar']) && $this->nmgp_cmp_hidden['tiene_tar'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['tiene_tar']);
       $sStyleHidden_tiene_tar = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_tiene_tar = 'display: none;';
   $sStyleReadInp_tiene_tar = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['tiene_tar']) && $this->nmgp_cmp_readonly['tiene_tar'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['tiene_tar']);
       $sStyleReadLab_tiene_tar = '';
       $sStyleReadInp_tiene_tar = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['tiene_tar']) && $this->nmgp_cmp_hidden['tiene_tar'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="tiene_tar" value="<?php echo $this->form_encode_input($tiene_tar) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_tiene_tar_line" id="hidden_field_data_tiene_tar" style="<?php echo $sStyleHidden_tiene_tar; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_tiene_tar_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_tiene_tar_label"><span id="id_label_tiene_tar"><?php echo $this->nm_new_label['tiene_tar']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["tiene_tar"]) &&  $this->nmgp_cmp_readonly["tiene_tar"] == "on") { 

 if ("1" == $this->tiene_tar) { $tiene_tar_look = "SI";} 
 if ("0" == $this->tiene_tar) { $tiene_tar_look = "NO";} 
?>
<input type="hidden" name="tiene_tar" value="<?php echo $this->form_encode_input($tiene_tar) . "\">" . $tiene_tar_look . ""; ?>
<?php } else { ?>

<?php

 if ("1" == $this->tiene_tar) { $tiene_tar_look = "SI";} 
 if ("0" == $this->tiene_tar) { $tiene_tar_look = "NO";} 
?>
<span id="id_read_on_tiene_tar"  class="css_tiene_tar_line" style="<?php echo $sStyleReadLab_tiene_tar; ?>"><?php echo $this->form_encode_input($tiene_tar_look); ?></span><span id="id_read_off_tiene_tar" class="css_tiene_tar_line" style="<?php echo $sStyleReadInp_tiene_tar; ?>"><div id="idAjaxRadio_tiene_tar" style="display: inline-block"  class="css_tiene_tar_line">
<TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_tiene_tar_line"><?php $tempOptionId = "id-opt-tiene_tar" . $sc_seq_vert . "-1"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-tiene_tar sc-ui-radio-tiene_tar" type=radio name="tiene_tar" value="1"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_permiso_ta']['Lookup_tiene_tar'][] = '1'; ?>
<?php  if ("1" == $this->tiene_tar)  { echo " checked" ;} ?>  onClick="" ><label for="<?php echo $tempOptionId ?>">SI</label></TD>
  <TD class="scFormDataFontOdd css_tiene_tar_line"><?php $tempOptionId = "id-opt-tiene_tar" . $sc_seq_vert . "-2"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-tiene_tar sc-ui-radio-tiene_tar" type=radio name="tiene_tar" value="0"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_permiso_ta']['Lookup_tiene_tar'][] = '0'; ?>
<?php  if ("0" == $this->tiene_tar)  { echo " checked" ;} ?>  onClick="" ><label for="<?php echo $tempOptionId ?>">NO</label></TD>
</TR></TABLE>
</div>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_tiene_tar_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_tiene_tar_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
   if (!isset($this->nm_new_label['lista_tar']))
   {
       $this->nm_new_label['lista_tar'] = "";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $lista_tar = $this->lista_tar;
   $sStyleHidden_lista_tar = '';
   if (isset($this->nmgp_cmp_hidden['lista_tar']) && $this->nmgp_cmp_hidden['lista_tar'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['lista_tar']);
       $sStyleHidden_lista_tar = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_lista_tar = 'display: none;';
   $sStyleReadInp_lista_tar = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['lista_tar']) && $this->nmgp_cmp_readonly['lista_tar'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['lista_tar']);
       $sStyleReadLab_lista_tar = '';
       $sStyleReadInp_lista_tar = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['lista_tar']) && $this->nmgp_cmp_hidden['lista_tar'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="lista_tar" value="<?php echo $this->form_encode_input($this->lista_tar) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php 
  if ($this->nmgp_opcao != "recarga") 
  {
      $this->lista_tar_1 = explode(";", trim($this->lista_tar));
  } 
  else
  {
      if (empty($this->lista_tar))
      {
          $this->lista_tar_1= array(); 
      } 
      else
      {
          $this->lista_tar_1= $this->lista_tar; 
          $this->lista_tar= ""; 
          foreach ($this->lista_tar_1 as $cada_lista_tar)
          {
             if (!empty($lista_tar))
             {
                 $this->lista_tar.= ";"; 
             } 
             $this->lista_tar.= $cada_lista_tar; 
          } 
      } 
  } 
?> 

    <TD class="scFormDataOdd css_lista_tar_line" id="hidden_field_data_lista_tar" style="<?php echo $sStyleHidden_lista_tar; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_lista_tar_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_lista_tar_label"><span id="id_label_lista_tar"><?php echo $this->nm_new_label['lista_tar']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["lista_tar"]) &&  $this->nmgp_cmp_readonly["lista_tar"] == "on") { 

$lista_tar_look = "";
 if (in_array("EC", $this->lista_tar_1))  { $lista_tar_look .= "Espacio confinado<br />";} 
 if (in_array("TC", $this->lista_tar_1))  { $lista_tar_look .= "Trabajo en caliente<br />";} 
 if (in_array("EP", $this->lista_tar_1))  { $lista_tar_look .= "Energias peligrosas<br />";} 
?>
<input type="hidden" name="lista_tar" value="<?php echo $this->form_encode_input($lista_tar) . "\">" . $lista_tar_look . ""; ?>
<?php } else { ?>

<?php

$lista_tar_look = "";
 if (in_array("EC", $this->lista_tar_1))  { $lista_tar_look .= "Espacio confinado<br />";} 
 if (in_array("TC", $this->lista_tar_1))  { $lista_tar_look .= "Trabajo en caliente<br />";} 
 if (in_array("EP", $this->lista_tar_1))  { $lista_tar_look .= "Energias peligrosas<br />";} 
?>
<span id="id_read_on_lista_tar" class="css_lista_tar_line" style="<?php echo $sStyleReadLab_lista_tar; ?>"><?php echo $this->form_encode_input($lista_tar_look); ?></span><span id="id_read_off_lista_tar" class="css_lista_tar_line" style="<?php echo $sStyleReadInp_lista_tar; ?>"><?php echo "<div id=\"idAjaxCheckbox_lista_tar\" style=\"display: inline-block\" class=\"css_lista_tar_line\">\r\n"; ?><TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_lista_tar_line"><?php $tempOptionId = "id-opt-lista_tar" . $sc_seq_vert . "-1"; ?>
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-lista_tar sc-ui-checkbox-lista_tar" name="lista_tar[]" value="EC"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_permiso_ta']['Lookup_lista_tar'][] = 'EC'; ?>
<?php  if (in_array("EC", $this->lista_tar_1))  { echo " checked" ;} ?> onClick="" ><label for="<?php echo $tempOptionId ?>">Espacio confinado</label></TD>
  <TD class="scFormDataFontOdd css_lista_tar_line"><?php $tempOptionId = "id-opt-lista_tar" . $sc_seq_vert . "-2"; ?>
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-lista_tar sc-ui-checkbox-lista_tar" name="lista_tar[]" value="TC"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_permiso_ta']['Lookup_lista_tar'][] = 'TC'; ?>
<?php  if (in_array("TC", $this->lista_tar_1))  { echo " checked" ;} ?> onClick="" ><label for="<?php echo $tempOptionId ?>">Trabajo en caliente</label></TD>
  <TD class="scFormDataFontOdd css_lista_tar_line"><?php $tempOptionId = "id-opt-lista_tar" . $sc_seq_vert . "-3"; ?>
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-lista_tar sc-ui-checkbox-lista_tar" name="lista_tar[]" value="EP"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_permiso_ta']['Lookup_lista_tar'][] = 'EP'; ?>
<?php  if (in_array("EP", $this->lista_tar_1))  { echo " checked" ;} ?> onClick="" ><label for="<?php echo $tempOptionId ?>">Energias peligrosas</label></TD>
</TR></TABLE>
<?php echo "</div>\r\n"; ?></span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_lista_tar_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_lista_tar_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
    if (!isset($this->nm_new_label['otro_tar']))
    {
        $this->nm_new_label['otro_tar'] = "Otro trabajo de alto riesgo";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $otro_tar = $this->otro_tar;
   $sStyleHidden_otro_tar = '';
   if (isset($this->nmgp_cmp_hidden['otro_tar']) && $this->nmgp_cmp_hidden['otro_tar'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['otro_tar']);
       $sStyleHidden_otro_tar = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_otro_tar = 'display: none;';
   $sStyleReadInp_otro_tar = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['otro_tar']) && $this->nmgp_cmp_readonly['otro_tar'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['otro_tar']);
       $sStyleReadLab_otro_tar = '';
       $sStyleReadInp_otro_tar = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['otro_tar']) && $this->nmgp_cmp_hidden['otro_tar'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="otro_tar" value="<?php echo $this->form_encode_input($otro_tar) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_otro_tar_line" id="hidden_field_data_otro_tar" style="<?php echo $sStyleHidden_otro_tar; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_otro_tar_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_otro_tar_label"><span id="id_label_otro_tar"><?php echo $this->nm_new_label['otro_tar']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["otro_tar"]) &&  $this->nmgp_cmp_readonly["otro_tar"] == "on") { 

 ?>
<input type="hidden" name="otro_tar" value="<?php echo $this->form_encode_input($otro_tar) . "\">" . $otro_tar . ""; ?>
<?php } else { ?>
<span id="id_read_on_otro_tar" class="sc-ui-readonly-otro_tar css_otro_tar_line" style="<?php echo $sStyleReadLab_otro_tar; ?>"><?php echo $this->form_encode_input($this->otro_tar); ?></span><span id="id_read_off_otro_tar" style="white-space: nowrap;<?php echo $sStyleReadInp_otro_tar; ?>">
 <input class="sc-js-input scFormObjectOdd css_otro_tar_obj" style="" id="id_sc_field_otro_tar" type=text name="otro_tar" value="<?php echo $this->form_encode_input($otro_tar) ?>"
 size=50 maxlength=100 alt="{datatype: 'text', maxLength: 100, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_otro_tar_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_otro_tar_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_tiene_tar_dumb = ('' == $sStyleHidden_tiene_tar) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_tiene_tar_dumb" style="<?php echo $sStyleHidden_tiene_tar_dumb; ?>"></TD>
<?php $sStyleHidden_lista_tar_dumb = ('' == $sStyleHidden_lista_tar) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_lista_tar_dumb" style="<?php echo $sStyleHidden_lista_tar_dumb; ?>"></TD>
<?php $sStyleHidden_otro_tar_dumb = ('' == $sStyleHidden_otro_tar) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_otro_tar_dumb" style="<?php echo $sStyleHidden_otro_tar_dumb; ?>"></TD>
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
    if (!isset($this->nm_new_label['procedimiento']))
    {
        $this->nm_new_label['procedimiento'] = "Procedimiento";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $procedimiento = $this->procedimiento;
   $sStyleHidden_procedimiento = '';
   if (isset($this->nmgp_cmp_hidden['procedimiento']) && $this->nmgp_cmp_hidden['procedimiento'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['procedimiento']);
       $sStyleHidden_procedimiento = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_procedimiento = 'display: none;';
   $sStyleReadInp_procedimiento = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['procedimiento']) && $this->nmgp_cmp_readonly['procedimiento'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['procedimiento']);
       $sStyleReadLab_procedimiento = '';
       $sStyleReadInp_procedimiento = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['procedimiento']) && $this->nmgp_cmp_hidden['procedimiento'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="procedimiento" value="<?php echo $this->form_encode_input($procedimiento) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_procedimiento_line" id="hidden_field_data_procedimiento" style="<?php echo $sStyleHidden_procedimiento; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_procedimiento_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_procedimiento_label"><span id="id_label_procedimiento"><?php echo $this->nm_new_label['procedimiento']; ?></span></span><br>
<?php
$procedimiento_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($procedimiento));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["procedimiento"]) &&  $this->nmgp_cmp_readonly["procedimiento"] == "on") { 

 ?>
<input type="hidden" name="procedimiento" value="<?php echo $this->form_encode_input($procedimiento) . "\">" . $procedimiento_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_procedimiento" class="sc-ui-readonly-procedimiento css_procedimiento_line" style="<?php echo $sStyleReadLab_procedimiento; ?>"><?php echo $this->form_encode_input($procedimiento_val); ?></span><span id="id_read_off_procedimiento" style="white-space: nowrap;<?php echo $sStyleReadInp_procedimiento; ?>">
 <textarea  class="sc-js-input scFormObjectOdd css_procedimiento_obj" style="white-space: pre-wrap;" name="procedimiento" id="id_sc_field_procedimiento" rows="2" cols="100%"
 alt="{datatype: 'text', maxLength: 550, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $procedimiento; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_procedimiento_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_procedimiento_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






   </tr>
</TABLE></div><!-- bloco_f -->
   </td></tr></table>
   </div>
