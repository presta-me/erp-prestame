<div id="form_hotel_config_mob_form1" style='<?php echo ($this->tabCssClass["form_hotel_config_mob_form1"]['class'] == 'scTabInactive' ? 'display: none; width: 1px; height: 0px; overflow: scroll' : ''); ?>'>
<?php $sc_hidden_no = 1; $sc_hidden_yes = 0; ?>
   <a name="bloco_0"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_3"><!-- bloco_c -->
<?php
?>
<TABLE align="center" id="hidden_bloco_3" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;"><?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['propina']))
    {
        $this->nm_new_label['propina'] = "SELECCIONE TARIFA PARA PROPINA DE RESTAURANTE";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $propina = $this->propina;
   $sStyleHidden_propina = '';
   if (isset($this->nmgp_cmp_hidden['propina']) && $this->nmgp_cmp_hidden['propina'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['propina']);
       $sStyleHidden_propina = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_propina = 'display: none;';
   $sStyleReadInp_propina = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['propina']) && $this->nmgp_cmp_readonly['propina'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['propina']);
       $sStyleReadLab_propina = '';
       $sStyleReadInp_propina = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['propina']) && $this->nmgp_cmp_hidden['propina'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="propina" value="<?php echo $this->form_encode_input($propina) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_propina_line" id="hidden_field_data_propina" style="<?php echo $sStyleHidden_propina; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_propina_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_propina_label" style=""><span id="id_label_propina"><?php echo $this->nm_new_label['propina']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["propina"]) &&  $this->nmgp_cmp_readonly["propina"] == "on") { 

 ?>
<input type="hidden" name="propina" value="<?php echo $this->form_encode_input($propina) . "\">" . $propina . ""; ?>
<?php } else { ?>

<?php
$aRecData['propina'] = $this->propina;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_config_mob']['Lookup_propina']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_config_mob']['Lookup_propina'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_config_mob']['Lookup_propina']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_config_mob']['Lookup_propina'] = array(); 
    }

   $old_value_seguro_hotelero = $this->seguro_hotelero;
   $old_value_propina = $this->propina;
   $old_value_rnt_codigo = $this->rnt_codigo;
   $old_value_rnt_fecha_expiracion = $this->rnt_fecha_expiracion;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("propina");

   $unformatted_value_seguro_hotelero = $this->seguro_hotelero;
   $unformatted_value_propina = $this->propina;
   $unformatted_value_rnt_codigo = $this->rnt_codigo;
   $unformatted_value_rnt_fecha_expiracion = $this->rnt_fecha_expiracion;

   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT idarticulo, referencia_anter + ' - ' + nombre FROM articulo WHERE (centrocost = '" . $_SESSION['usr_empresa'] . "' AND estado = 0) AND idarticulo = " . substr($this->Db->qstr($this->propina), 1, -1) . " ORDER BY referencia_anter, ' - ', nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT idarticulo, concat(referencia_anter, ' - ', nombre) FROM articulo WHERE (centrocost = '" . $_SESSION['usr_empresa'] . "' AND estado = 0) AND idarticulo = " . substr($this->Db->qstr($this->propina), 1, -1) . " ORDER BY referencia_anter, ' - ', nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT idarticulo, referencia_anter&' - '&nombre FROM articulo WHERE (centrocost = '" . $_SESSION['usr_empresa'] . "' AND estado = 0) AND idarticulo = " . substr($this->Db->qstr($this->propina), 1, -1) . " ORDER BY referencia_anter, ' - ', nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT idarticulo, referencia_anter||' - '||nombre FROM articulo WHERE (centrocost = '" . $_SESSION['usr_empresa'] . "' AND estado = 0) AND idarticulo = " . substr($this->Db->qstr($this->propina), 1, -1) . " ORDER BY referencia_anter, ' - ', nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT idarticulo, referencia_anter + ' - ' + nombre FROM articulo WHERE (centrocost = '" . $_SESSION['usr_empresa'] . "' AND estado = 0) AND idarticulo = " . substr($this->Db->qstr($this->propina), 1, -1) . " ORDER BY referencia_anter, ' - ', nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT idarticulo, referencia_anter||' - '||nombre FROM articulo WHERE (centrocost = '" . $_SESSION['usr_empresa'] . "' AND estado = 0) AND idarticulo = " . substr($this->Db->qstr($this->propina), 1, -1) . " ORDER BY referencia_anter, ' - ', nombre";
   }
   else
   {
       $nm_comando = "SELECT idarticulo, referencia_anter||' - '||nombre FROM articulo WHERE (centrocost = '" . $_SESSION['usr_empresa'] . "' AND estado = 0) AND idarticulo = " . substr($this->Db->qstr($this->propina), 1, -1) . " ORDER BY referencia_anter, ' - ', nombre";
   }

   $this->seguro_hotelero = $old_value_seguro_hotelero;
   $this->propina = $old_value_propina;
   $this->rnt_codigo = $old_value_rnt_codigo;
   $this->rnt_fecha_expiracion = $old_value_rnt_fecha_expiracion;

   if ('' != $this->propina && '' != $this->propina && '' != $this->propina && '' != $this->propina && '' != $this->propina && '' != $this->propina && '' != $this->propina)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_config_mob']['Lookup_propina'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_propina])) ? $aLookup[0][$unformatted_value_propina] : $this->propina;
$propina_look = (isset($aLookup[0][$unformatted_value_propina])) ? $aLookup[0][$unformatted_value_propina] : $this->propina;
?>
<span id="id_read_on_propina" class="sc-ui-readonly-propina css_propina_line" style="<?php echo $sStyleReadLab_propina; ?>"><?php echo $this->form_format_readonly("propina", str_replace("<", "&lt;", $propina_look)); ?></span><span id="id_read_off_propina" class="css_read_off_propina<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_propina; ?>">
 <input class="sc-js-input scFormObjectOdd css_propina_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="display: none;" id="id_sc_field_propina" type=text name="propina" value="<?php echo $this->form_encode_input($propina) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> style="display: none" alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['propina']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['propina']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['propina']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php
$aRecData['propina'] = $this->propina;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_config_mob']['Lookup_propina']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_config_mob']['Lookup_propina'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_config_mob']['Lookup_propina']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_config_mob']['Lookup_propina'] = array(); 
    }

   $old_value_seguro_hotelero = $this->seguro_hotelero;
   $old_value_propina = $this->propina;
   $old_value_rnt_codigo = $this->rnt_codigo;
   $old_value_rnt_fecha_expiracion = $this->rnt_fecha_expiracion;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("propina");

   $unformatted_value_seguro_hotelero = $this->seguro_hotelero;
   $unformatted_value_propina = $this->propina;
   $unformatted_value_rnt_codigo = $this->rnt_codigo;
   $unformatted_value_rnt_fecha_expiracion = $this->rnt_fecha_expiracion;

   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT idarticulo, referencia_anter + ' - ' + nombre FROM articulo WHERE (centrocost = '" . $_SESSION['usr_empresa'] . "' AND estado = 0) AND idarticulo = " . substr($this->Db->qstr($this->propina), 1, -1) . " ORDER BY referencia_anter, ' - ', nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT idarticulo, concat(referencia_anter, ' - ', nombre) FROM articulo WHERE (centrocost = '" . $_SESSION['usr_empresa'] . "' AND estado = 0) AND idarticulo = " . substr($this->Db->qstr($this->propina), 1, -1) . " ORDER BY referencia_anter, ' - ', nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT idarticulo, referencia_anter&' - '&nombre FROM articulo WHERE (centrocost = '" . $_SESSION['usr_empresa'] . "' AND estado = 0) AND idarticulo = " . substr($this->Db->qstr($this->propina), 1, -1) . " ORDER BY referencia_anter, ' - ', nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT idarticulo, referencia_anter||' - '||nombre FROM articulo WHERE (centrocost = '" . $_SESSION['usr_empresa'] . "' AND estado = 0) AND idarticulo = " . substr($this->Db->qstr($this->propina), 1, -1) . " ORDER BY referencia_anter, ' - ', nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT idarticulo, referencia_anter + ' - ' + nombre FROM articulo WHERE (centrocost = '" . $_SESSION['usr_empresa'] . "' AND estado = 0) AND idarticulo = " . substr($this->Db->qstr($this->propina), 1, -1) . " ORDER BY referencia_anter, ' - ', nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT idarticulo, referencia_anter||' - '||nombre FROM articulo WHERE (centrocost = '" . $_SESSION['usr_empresa'] . "' AND estado = 0) AND idarticulo = " . substr($this->Db->qstr($this->propina), 1, -1) . " ORDER BY referencia_anter, ' - ', nombre";
   }
   else
   {
       $nm_comando = "SELECT idarticulo, referencia_anter||' - '||nombre FROM articulo WHERE (centrocost = '" . $_SESSION['usr_empresa'] . "' AND estado = 0) AND idarticulo = " . substr($this->Db->qstr($this->propina), 1, -1) . " ORDER BY referencia_anter, ' - ', nombre";
   }

   $this->seguro_hotelero = $old_value_seguro_hotelero;
   $this->propina = $old_value_propina;
   $this->rnt_codigo = $old_value_rnt_codigo;
   $this->rnt_fecha_expiracion = $old_value_rnt_fecha_expiracion;

   if ('' != $this->propina && '' != $this->propina && '' != $this->propina && '' != $this->propina && '' != $this->propina && '' != $this->propina && '' != $this->propina)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_config_mob']['Lookup_propina'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_propina])) ? $aLookup[0][$unformatted_value_propina] : '';
$propina_look = (isset($aLookup[0][$unformatted_value_propina])) ? $aLookup[0][$unformatted_value_propina] : '';
?>
<input type="text" id="id_ac_propina" name="propina_autocomp" class="scFormObjectOdd sc-ui-autocomp-propina css_propina_obj<?php echo $this->classes_100perc_fields['input'] ?>" size="30" value="<?php echo $sAutocompValue; ?>" alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['propina']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['propina']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['propina']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}"  /></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_propina_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_propina_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['format_pdf']))
    {
        $this->nm_new_label['format_pdf'] = "Formato PDF de la TARJETA DE REGISTRO";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $format_pdf = $this->format_pdf;
   $sStyleHidden_format_pdf = '';
   if (isset($this->nmgp_cmp_hidden['format_pdf']) && $this->nmgp_cmp_hidden['format_pdf'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['format_pdf']);
       $sStyleHidden_format_pdf = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_format_pdf = 'display: none;';
   $sStyleReadInp_format_pdf = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['format_pdf']) && $this->nmgp_cmp_readonly['format_pdf'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['format_pdf']);
       $sStyleReadLab_format_pdf = '';
       $sStyleReadInp_format_pdf = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['format_pdf']) && $this->nmgp_cmp_hidden['format_pdf'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="format_pdf" value="<?php echo $this->form_encode_input($format_pdf) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_format_pdf_line" id="hidden_field_data_format_pdf" style="<?php echo $sStyleHidden_format_pdf; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_format_pdf_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_format_pdf_label" style=""><span id="id_label_format_pdf"><?php echo $this->nm_new_label['format_pdf']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["format_pdf"]) &&  $this->nmgp_cmp_readonly["format_pdf"] == "on") { 

 if ("0" == $this->format_pdf) { $format_pdf_look = "Carta";} 
 if ("1" == $this->format_pdf) { $format_pdf_look = "Oficio";} 
?>
<input type="hidden" name="format_pdf" value="<?php echo $this->form_encode_input($format_pdf) . "\">" . $format_pdf_look . ""; ?>
<?php } else { ?>

<?php

 if ("0" == $this->format_pdf) { $format_pdf_look = "Carta";} 
 if ("1" == $this->format_pdf) { $format_pdf_look = "Oficio";} 
?>
<span id="id_read_on_format_pdf"  class="css_format_pdf_line" style="<?php echo $sStyleReadLab_format_pdf; ?>"><?php echo $this->form_format_readonly("format_pdf", $this->form_encode_input($format_pdf_look)); ?></span><span id="id_read_off_format_pdf" class="css_read_off_format_pdf css_format_pdf_line" style="<?php echo $sStyleReadInp_format_pdf; ?>"><div id="idAjaxRadio_format_pdf" style="display: inline-block"  class="css_format_pdf_line">
<TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_format_pdf_line"> <div class="sc radio">
<?php $tempOptionId = "id-opt-format_pdf" . $sc_seq_vert . "-1"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-format_pdf sc-ui-radio-format_pdf" type=radio name="format_pdf" value="0"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_config_mob']['Lookup_format_pdf'][] = '0'; ?>
<?php  if ("0" == $this->format_pdf)  { echo " checked" ;} ?><?php  if (empty($this->format_pdf)) { echo " checked" ;} ?>  onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">Carta</label> </div>
</TD>
</TR>
<TR>
  <TD class="scFormDataFontOdd css_format_pdf_line"> <div class="sc radio">
<?php $tempOptionId = "id-opt-format_pdf" . $sc_seq_vert . "-2"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-format_pdf sc-ui-radio-format_pdf" type=radio name="format_pdf" value="1"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_config_mob']['Lookup_format_pdf'][] = '1'; ?>
<?php  if ("1" == $this->format_pdf)  { echo " checked" ;} ?>  onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">Oficio</label> </div>
</TD>
</TR></TABLE>
</div>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_format_pdf_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_format_pdf_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['validar_fecha_ingreso']))
    {
        $this->nm_new_label['validar_fecha_ingreso'] = "¿Validar fecha de ingreso?";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $validar_fecha_ingreso = $this->validar_fecha_ingreso;
   $sStyleHidden_validar_fecha_ingreso = '';
   if (isset($this->nmgp_cmp_hidden['validar_fecha_ingreso']) && $this->nmgp_cmp_hidden['validar_fecha_ingreso'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['validar_fecha_ingreso']);
       $sStyleHidden_validar_fecha_ingreso = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_validar_fecha_ingreso = 'display: none;';
   $sStyleReadInp_validar_fecha_ingreso = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['validar_fecha_ingreso']) && $this->nmgp_cmp_readonly['validar_fecha_ingreso'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['validar_fecha_ingreso']);
       $sStyleReadLab_validar_fecha_ingreso = '';
       $sStyleReadInp_validar_fecha_ingreso = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['validar_fecha_ingreso']) && $this->nmgp_cmp_hidden['validar_fecha_ingreso'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="validar_fecha_ingreso" value="<?php echo $this->form_encode_input($validar_fecha_ingreso) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_validar_fecha_ingreso_line" id="hidden_field_data_validar_fecha_ingreso" style="<?php echo $sStyleHidden_validar_fecha_ingreso; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_validar_fecha_ingreso_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_validar_fecha_ingreso_label" style=""><span id="id_label_validar_fecha_ingreso"><?php echo $this->nm_new_label['validar_fecha_ingreso']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["validar_fecha_ingreso"]) &&  $this->nmgp_cmp_readonly["validar_fecha_ingreso"] == "on") { 

 if ("1" == $this->validar_fecha_ingreso) { $validar_fecha_ingreso_look = "SI";} 
 if ("0" == $this->validar_fecha_ingreso) { $validar_fecha_ingreso_look = "NO";} 
?>
<input type="hidden" name="validar_fecha_ingreso" value="<?php echo $this->form_encode_input($validar_fecha_ingreso) . "\">" . $validar_fecha_ingreso_look . ""; ?>
<?php } else { ?>

<?php

 if ("1" == $this->validar_fecha_ingreso) { $validar_fecha_ingreso_look = "SI";} 
 if ("0" == $this->validar_fecha_ingreso) { $validar_fecha_ingreso_look = "NO";} 
?>
<span id="id_read_on_validar_fecha_ingreso"  class="css_validar_fecha_ingreso_line" style="<?php echo $sStyleReadLab_validar_fecha_ingreso; ?>"><?php echo $this->form_format_readonly("validar_fecha_ingreso", $this->form_encode_input($validar_fecha_ingreso_look)); ?></span><span id="id_read_off_validar_fecha_ingreso" class="css_read_off_validar_fecha_ingreso css_validar_fecha_ingreso_line" style="<?php echo $sStyleReadInp_validar_fecha_ingreso; ?>"><div id="idAjaxRadio_validar_fecha_ingreso" style="display: inline-block"  class="css_validar_fecha_ingreso_line">
<TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_validar_fecha_ingreso_line"><?php $tempOptionId = "id-opt-validar_fecha_ingreso" . $sc_seq_vert . "-1"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-validar_fecha_ingreso sc-ui-radio-validar_fecha_ingreso" type=radio name="validar_fecha_ingreso" value="1"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_config_mob']['Lookup_validar_fecha_ingreso'][] = '1'; ?>
<?php  if ("1" == $this->validar_fecha_ingreso)  { echo " checked" ;} ?>  onClick="" ><label for="<?php echo $tempOptionId ?>">SI</label></TD>
  <TD class="scFormDataFontOdd css_validar_fecha_ingreso_line"><?php $tempOptionId = "id-opt-validar_fecha_ingreso" . $sc_seq_vert . "-2"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-validar_fecha_ingreso sc-ui-radio-validar_fecha_ingreso" type=radio name="validar_fecha_ingreso" value="0"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_config_mob']['Lookup_validar_fecha_ingreso'][] = '0'; ?>
<?php  if ("0" == $this->validar_fecha_ingreso)  { echo " checked" ;} ?>  onClick="" ><label for="<?php echo $tempOptionId ?>">NO</label></TD>
</TR></TABLE>
</div>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_validar_fecha_ingreso_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_validar_fecha_ingreso_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_validar_fecha_ingreso_dumb = ('' == $sStyleHidden_validar_fecha_ingreso) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_validar_fecha_ingreso_dumb" style="<?php echo $sStyleHidden_validar_fecha_ingreso_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_4"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_4"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_4" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;"><?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['ocultar_anticipos']))
    {
        $this->nm_new_label['ocultar_anticipos'] = "¿Ocultar Anticipos?";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $ocultar_anticipos = $this->ocultar_anticipos;
   $sStyleHidden_ocultar_anticipos = '';
   if (isset($this->nmgp_cmp_hidden['ocultar_anticipos']) && $this->nmgp_cmp_hidden['ocultar_anticipos'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['ocultar_anticipos']);
       $sStyleHidden_ocultar_anticipos = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_ocultar_anticipos = 'display: none;';
   $sStyleReadInp_ocultar_anticipos = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['ocultar_anticipos']) && $this->nmgp_cmp_readonly['ocultar_anticipos'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['ocultar_anticipos']);
       $sStyleReadLab_ocultar_anticipos = '';
       $sStyleReadInp_ocultar_anticipos = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['ocultar_anticipos']) && $this->nmgp_cmp_hidden['ocultar_anticipos'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="ocultar_anticipos" value="<?php echo $this->form_encode_input($ocultar_anticipos) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_ocultar_anticipos_line" id="hidden_field_data_ocultar_anticipos" style="<?php echo $sStyleHidden_ocultar_anticipos; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_ocultar_anticipos_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_ocultar_anticipos_label" style=""><span id="id_label_ocultar_anticipos"><?php echo $this->nm_new_label['ocultar_anticipos']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["ocultar_anticipos"]) &&  $this->nmgp_cmp_readonly["ocultar_anticipos"] == "on") { 

 if ("1" == $this->ocultar_anticipos) { $ocultar_anticipos_look = "SI";} 
 if ("0" == $this->ocultar_anticipos) { $ocultar_anticipos_look = "NO";} 
?>
<input type="hidden" name="ocultar_anticipos" value="<?php echo $this->form_encode_input($ocultar_anticipos) . "\">" . $ocultar_anticipos_look . ""; ?>
<?php } else { ?>

<?php

 if ("1" == $this->ocultar_anticipos) { $ocultar_anticipos_look = "SI";} 
 if ("0" == $this->ocultar_anticipos) { $ocultar_anticipos_look = "NO";} 
?>
<span id="id_read_on_ocultar_anticipos"  class="css_ocultar_anticipos_line" style="<?php echo $sStyleReadLab_ocultar_anticipos; ?>"><?php echo $this->form_format_readonly("ocultar_anticipos", $this->form_encode_input($ocultar_anticipos_look)); ?></span><span id="id_read_off_ocultar_anticipos" class="css_read_off_ocultar_anticipos css_ocultar_anticipos_line" style="<?php echo $sStyleReadInp_ocultar_anticipos; ?>"><div id="idAjaxRadio_ocultar_anticipos" style="display: inline-block"  class="css_ocultar_anticipos_line">
<TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_ocultar_anticipos_line"><?php $tempOptionId = "id-opt-ocultar_anticipos" . $sc_seq_vert . "-1"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-ocultar_anticipos sc-ui-radio-ocultar_anticipos" type=radio name="ocultar_anticipos" value="1"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_config_mob']['Lookup_ocultar_anticipos'][] = '1'; ?>
<?php  if ("1" == $this->ocultar_anticipos)  { echo " checked" ;} ?>  onClick="" ><label for="<?php echo $tempOptionId ?>">SI</label></TD>
  <TD class="scFormDataFontOdd css_ocultar_anticipos_line"><?php $tempOptionId = "id-opt-ocultar_anticipos" . $sc_seq_vert . "-2"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-ocultar_anticipos sc-ui-radio-ocultar_anticipos" type=radio name="ocultar_anticipos" value="0"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_config_mob']['Lookup_ocultar_anticipos'][] = '0'; ?>
<?php  if ("0" == $this->ocultar_anticipos)  { echo " checked" ;} ?><?php  if (empty($this->ocultar_anticipos)) { echo " checked" ;} ?>  onClick="" ><label for="<?php echo $tempOptionId ?>">NO</label></TD>
</TR></TABLE>
</div>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_ocultar_anticipos_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_ocultar_anticipos_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






   </tr>
</TABLE></div><!-- bloco_f -->
   </td></tr></table>
   </div>
