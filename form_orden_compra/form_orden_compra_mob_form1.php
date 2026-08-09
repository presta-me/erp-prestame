<div id="form_orden_compra_mob_form1" style='<?php echo ($this->tabCssClass["form_orden_compra_mob_form1"]['class'] == 'scTabInactive' ? 'display: none; width: 1px; height: 0px; overflow: scroll' : ''); ?>'>
<?php $sc_hidden_no = 1; $sc_hidden_yes = 0; ?>
   <a name="bloco_0"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_4"><!-- bloco_c -->
<?php
   if (!isset($this->nmgp_cmp_hidden['id']))
   {
       $this->nmgp_cmp_hidden['id'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['ccostos']))
   {
       $this->nmgp_cmp_hidden['ccostos'] = 'off';
   }
?>
<TABLE align="center" id="hidden_bloco_4" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;"><?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['total']))
    {
        $this->nm_new_label['total'] = "Total";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $total = $this->total;
   $sStyleHidden_total = '';
   if (isset($this->nmgp_cmp_hidden['total']) && $this->nmgp_cmp_hidden['total'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['total']);
       $sStyleHidden_total = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_total = 'display: none;';
   $sStyleReadInp_total = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['total']) && $this->nmgp_cmp_readonly['total'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['total']);
       $sStyleReadLab_total = '';
       $sStyleReadInp_total = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['total']) && $this->nmgp_cmp_hidden['total'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="total" value="<?php echo $this->form_encode_input($total) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_total_line" id="hidden_field_data_total" style="<?php echo $sStyleHidden_total; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_total_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_total_label" style=""><span id="id_label_total"><?php echo $this->nm_new_label['total']; ?></span></span><br><input type="hidden" name="total" value="<?php echo $this->form_encode_input($total); ?>"><span id="id_ajax_label_total"><?php echo nl2br($total); ?></span>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_total_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_total_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['cant_items']))
    {
        $this->nm_new_label['cant_items'] = "Cant.Items";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $cant_items = $this->cant_items;
   $sStyleHidden_cant_items = '';
   if (isset($this->nmgp_cmp_hidden['cant_items']) && $this->nmgp_cmp_hidden['cant_items'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['cant_items']);
       $sStyleHidden_cant_items = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_cant_items = 'display: none;';
   $sStyleReadInp_cant_items = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['cant_items']) && $this->nmgp_cmp_readonly['cant_items'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['cant_items']);
       $sStyleReadLab_cant_items = '';
       $sStyleReadInp_cant_items = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['cant_items']) && $this->nmgp_cmp_hidden['cant_items'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="cant_items" value="<?php echo $this->form_encode_input($cant_items) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_cant_items_line" id="hidden_field_data_cant_items" style="<?php echo $sStyleHidden_cant_items; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_cant_items_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_cant_items_label" style=""><span id="id_label_cant_items"><?php echo $this->nm_new_label['cant_items']; ?></span></span><br><input type="hidden" name="cant_items" value="<?php echo $this->form_encode_input($cant_items); ?>"><span id="id_ajax_label_cant_items"><?php echo nl2br($cant_items); ?></span>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_cant_items_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_cant_items_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['subtotal']))
    {
        $this->nm_new_label['subtotal'] = "Subtotal";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $subtotal = $this->subtotal;
   $sStyleHidden_subtotal = '';
   if (isset($this->nmgp_cmp_hidden['subtotal']) && $this->nmgp_cmp_hidden['subtotal'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['subtotal']);
       $sStyleHidden_subtotal = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_subtotal = 'display: none;';
   $sStyleReadInp_subtotal = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['subtotal']) && $this->nmgp_cmp_readonly['subtotal'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['subtotal']);
       $sStyleReadLab_subtotal = '';
       $sStyleReadInp_subtotal = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['subtotal']) && $this->nmgp_cmp_hidden['subtotal'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="subtotal" value="<?php echo $this->form_encode_input($subtotal) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_subtotal_line" id="hidden_field_data_subtotal" style="<?php echo $sStyleHidden_subtotal; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_subtotal_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_subtotal_label" style=""><span id="id_label_subtotal"><?php echo $this->nm_new_label['subtotal']; ?></span></span><br><input type="hidden" name="subtotal" value="<?php echo $this->form_encode_input($subtotal); ?>"><span id="id_ajax_label_subtotal"><?php echo nl2br($subtotal); ?></span>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_subtotal_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_subtotal_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['descuento']))
    {
        $this->nm_new_label['descuento'] = "Descuento";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $descuento = $this->descuento;
   $sStyleHidden_descuento = '';
   if (isset($this->nmgp_cmp_hidden['descuento']) && $this->nmgp_cmp_hidden['descuento'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['descuento']);
       $sStyleHidden_descuento = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_descuento = 'display: none;';
   $sStyleReadInp_descuento = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['descuento']) && $this->nmgp_cmp_readonly['descuento'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['descuento']);
       $sStyleReadLab_descuento = '';
       $sStyleReadInp_descuento = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['descuento']) && $this->nmgp_cmp_hidden['descuento'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="descuento" value="<?php echo $this->form_encode_input($descuento) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_descuento_line" id="hidden_field_data_descuento" style="<?php echo $sStyleHidden_descuento; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_descuento_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_descuento_label" style=""><span id="id_label_descuento"><?php echo $this->nm_new_label['descuento']; ?></span></span><br><input type="hidden" name="descuento" value="<?php echo $this->form_encode_input($descuento); ?>"><span id="id_ajax_label_descuento"><?php echo nl2br($descuento); ?></span>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_descuento_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_descuento_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['iva']))
    {
        $this->nm_new_label['iva'] = "Iva";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $iva = $this->iva;
   $sStyleHidden_iva = '';
   if (isset($this->nmgp_cmp_hidden['iva']) && $this->nmgp_cmp_hidden['iva'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['iva']);
       $sStyleHidden_iva = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_iva = 'display: none;';
   $sStyleReadInp_iva = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['iva']) && $this->nmgp_cmp_readonly['iva'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['iva']);
       $sStyleReadLab_iva = '';
       $sStyleReadInp_iva = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['iva']) && $this->nmgp_cmp_hidden['iva'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="iva" value="<?php echo $this->form_encode_input($iva) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_iva_line" id="hidden_field_data_iva" style="<?php echo $sStyleHidden_iva; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_iva_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_iva_label" style=""><span id="id_label_iva"><?php echo $this->nm_new_label['iva']; ?></span></span><br><input type="hidden" name="iva" value="<?php echo $this->form_encode_input($iva); ?>"><span id="id_ajax_label_iva"><?php echo nl2br($iva); ?></span>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_iva_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_iva_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_iva_dumb = ('' == $sStyleHidden_iva) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_iva_dumb" style="<?php echo $sStyleHidden_iva_dumb; ?>"></TD>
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
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_orden_compra_mob']['Lookup_prod']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_orden_compra_mob']['Lookup_prod'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_orden_compra_mob']['Lookup_prod']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_orden_compra_mob']['Lookup_prod'] = array(); 
    }

   $old_value_fecha = $this->fecha;
   $old_value_fecha_limite = $this->fecha_limite;
   $old_value_proveedorid = $this->proveedorid;
   $old_value_total = $this->total;
   $old_value_cant_items = $this->cant_items;
   $old_value_subtotal = $this->subtotal;
   $old_value_descuento = $this->descuento;
   $old_value_iva = $this->iva;
   $old_value_prod = $this->prod;
   $old_value_exs = $this->exs;
   $old_value_cantidades = $this->cantidades;
   $old_value_vlr = $this->vlr;
   $old_value_dscto_v = $this->dscto_v;
   $old_value_id = $this->id;
   $old_value_ccostos = $this->ccostos;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("prod");

   $unformatted_value_fecha = $this->fecha;
   $unformatted_value_fecha_limite = $this->fecha_limite;
   $unformatted_value_proveedorid = $this->proveedorid;
   $unformatted_value_total = $this->total;
   $unformatted_value_cant_items = $this->cant_items;
   $unformatted_value_subtotal = $this->subtotal;
   $unformatted_value_descuento = $this->descuento;
   $unformatted_value_iva = $this->iva;
   $unformatted_value_prod = $this->prod;
   $unformatted_value_exs = $this->exs;
   $unformatted_value_cantidades = $this->cantidades;
   $unformatted_value_vlr = $this->vlr;
   $unformatted_value_dscto_v = $this->dscto_v;
   $unformatted_value_id = $this->id;
   $unformatted_value_ccostos = $this->ccostos;

   $nm_comando = "SELECT idarticulo, Name_exp_2 FROM buscar_articulos WHERE (1 and centrocost=" . $_SESSION['neg_line'] . ") AND idarticulo = " . substr($this->Db->qstr($this->prod), 1, -1) . " ORDER BY Name_exp_2";

   $this->fecha = $old_value_fecha;
   $this->fecha_limite = $old_value_fecha_limite;
   $this->proveedorid = $old_value_proveedorid;
   $this->total = $old_value_total;
   $this->cant_items = $old_value_cant_items;
   $this->subtotal = $old_value_subtotal;
   $this->descuento = $old_value_descuento;
   $this->iva = $old_value_iva;
   $this->prod = $old_value_prod;
   $this->exs = $old_value_exs;
   $this->cantidades = $old_value_cantidades;
   $this->vlr = $old_value_vlr;
   $this->dscto_v = $old_value_dscto_v;
   $this->id = $old_value_id;
   $this->ccostos = $old_value_ccostos;

   if ('' != $this->prod)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_orden_compra_mob']['Lookup_prod'][] = $rs->fields[0];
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
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_orden_compra_mob']['Lookup_prod']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_orden_compra_mob']['Lookup_prod'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_orden_compra_mob']['Lookup_prod']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_orden_compra_mob']['Lookup_prod'] = array(); 
    }

   $old_value_fecha = $this->fecha;
   $old_value_fecha_limite = $this->fecha_limite;
   $old_value_proveedorid = $this->proveedorid;
   $old_value_total = $this->total;
   $old_value_cant_items = $this->cant_items;
   $old_value_subtotal = $this->subtotal;
   $old_value_descuento = $this->descuento;
   $old_value_iva = $this->iva;
   $old_value_prod = $this->prod;
   $old_value_exs = $this->exs;
   $old_value_cantidades = $this->cantidades;
   $old_value_vlr = $this->vlr;
   $old_value_dscto_v = $this->dscto_v;
   $old_value_id = $this->id;
   $old_value_ccostos = $this->ccostos;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("prod");

   $unformatted_value_fecha = $this->fecha;
   $unformatted_value_fecha_limite = $this->fecha_limite;
   $unformatted_value_proveedorid = $this->proveedorid;
   $unformatted_value_total = $this->total;
   $unformatted_value_cant_items = $this->cant_items;
   $unformatted_value_subtotal = $this->subtotal;
   $unformatted_value_descuento = $this->descuento;
   $unformatted_value_iva = $this->iva;
   $unformatted_value_prod = $this->prod;
   $unformatted_value_exs = $this->exs;
   $unformatted_value_cantidades = $this->cantidades;
   $unformatted_value_vlr = $this->vlr;
   $unformatted_value_dscto_v = $this->dscto_v;
   $unformatted_value_id = $this->id;
   $unformatted_value_ccostos = $this->ccostos;

   $nm_comando = "SELECT idarticulo, Name_exp_2 FROM buscar_articulos WHERE (1 and centrocost=" . $_SESSION['neg_line'] . ") AND idarticulo = " . substr($this->Db->qstr($this->prod), 1, -1) . " ORDER BY Name_exp_2";

   $this->fecha = $old_value_fecha;
   $this->fecha_limite = $old_value_fecha_limite;
   $this->proveedorid = $old_value_proveedorid;
   $this->total = $old_value_total;
   $this->cant_items = $old_value_cant_items;
   $this->subtotal = $old_value_subtotal;
   $this->descuento = $old_value_descuento;
   $this->iva = $old_value_iva;
   $this->prod = $old_value_prod;
   $this->exs = $old_value_exs;
   $this->cantidades = $old_value_cantidades;
   $this->vlr = $old_value_vlr;
   $this->dscto_v = $old_value_dscto_v;
   $this->id = $old_value_id;
   $this->ccostos = $old_value_ccostos;

   if ('' != $this->prod)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_orden_compra_mob']['Lookup_prod'][] = $rs->fields[0];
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
<input type="text" id="id_ac_prod" name="prod_autocomp" class="scFormObjectOdd sc-ui-autocomp-prod sc-js-input css_prod_obj<?php echo $this->classes_100perc_fields['input'] ?>" size="30" value="<?php echo $sAutocompValue; ?>" alt="{type: 'checkbox', enterTab: true}" /></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_prod_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_prod_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['exs']))
    {
        $this->nm_new_label['exs'] = "Cant. Exist.";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $exs = $this->exs;
   $sStyleHidden_exs = '';
   if (isset($this->nmgp_cmp_hidden['exs']) && $this->nmgp_cmp_hidden['exs'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['exs']);
       $sStyleHidden_exs = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_exs = 'display: none;';
   $sStyleReadInp_exs = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['exs']) && $this->nmgp_cmp_readonly['exs'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['exs']);
       $sStyleReadLab_exs = '';
       $sStyleReadInp_exs = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['exs']) && $this->nmgp_cmp_hidden['exs'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="exs" value="<?php echo $this->form_encode_input($exs) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_exs_line" id="hidden_field_data_exs" style="<?php echo $sStyleHidden_exs; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_exs_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_exs_label" style=""><span id="id_label_exs"><?php echo $this->nm_new_label['exs']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["exs"]) &&  $this->nmgp_cmp_readonly["exs"] == "on") { 

 ?>
<input type="hidden" name="exs" value="<?php echo $this->form_encode_input($exs) . "\">" . $exs . ""; ?>
<?php } else { ?>
<span id="id_read_on_exs" class="sc-ui-readonly-exs css_exs_line" style="<?php echo $sStyleReadLab_exs; ?>"><?php echo $this->form_format_readonly("exs", $this->form_encode_input($this->exs)); ?></span><span id="id_read_off_exs" class="css_read_off_exs<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_exs; ?>">
 <input class="sc-js-input scFormObjectOdd css_exs_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_exs" type=text name="exs" value="<?php echo $this->form_encode_input($exs) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=10"; } ?> alt="{datatype: 'decimal', maxLength: 20, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['exs']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['exs']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['exs']['symbol_fmt']; ?>, manualDecimals: false, allowNegative: true, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['exs']['format_neg'] ? "'suffix'" : "'prefix'") ?>, enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_exs_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_exs_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['unidades']))
   {
       $this->nm_new_label['unidades'] = "Und.";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $unidades = $this->unidades;
   $sStyleHidden_unidades = '';
   if (isset($this->nmgp_cmp_hidden['unidades']) && $this->nmgp_cmp_hidden['unidades'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['unidades']);
       $sStyleHidden_unidades = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_unidades = 'display: none;';
   $sStyleReadInp_unidades = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['unidades']) && $this->nmgp_cmp_readonly['unidades'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['unidades']);
       $sStyleReadLab_unidades = '';
       $sStyleReadInp_unidades = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['unidades']) && $this->nmgp_cmp_hidden['unidades'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="unidades" value="<?php echo $this->form_encode_input($this->unidades) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_unidades_line" id="hidden_field_data_unidades" style="<?php echo $sStyleHidden_unidades; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_unidades_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_unidades_label" style=""><span id="id_label_unidades"><?php echo $this->nm_new_label['unidades']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["unidades"]) &&  $this->nmgp_cmp_readonly["unidades"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_orden_compra_mob']['Lookup_unidades']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_orden_compra_mob']['Lookup_unidades'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_orden_compra_mob']['Lookup_unidades']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_orden_compra_mob']['Lookup_unidades'] = array(); 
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
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_orden_compra_mob']['Lookup_unidades']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_orden_compra_mob']['Lookup_unidades'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_orden_compra_mob']['Lookup_unidades']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_orden_compra_mob']['Lookup_unidades'] = array(); 
    }

   $old_value_fecha = $this->fecha;
   $old_value_fecha_limite = $this->fecha_limite;
   $old_value_proveedorid = $this->proveedorid;
   $old_value_total = $this->total;
   $old_value_cant_items = $this->cant_items;
   $old_value_subtotal = $this->subtotal;
   $old_value_descuento = $this->descuento;
   $old_value_iva = $this->iva;
   $old_value_prod = $this->prod;
   $old_value_exs = $this->exs;
   $old_value_cantidades = $this->cantidades;
   $old_value_vlr = $this->vlr;
   $old_value_dscto_v = $this->dscto_v;
   $old_value_id = $this->id;
   $old_value_ccostos = $this->ccostos;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha = $this->fecha;
   $unformatted_value_fecha_limite = $this->fecha_limite;
   $unformatted_value_proveedorid = $this->proveedorid;
   $unformatted_value_total = $this->total;
   $unformatted_value_cant_items = $this->cant_items;
   $unformatted_value_subtotal = $this->subtotal;
   $unformatted_value_descuento = $this->descuento;
   $unformatted_value_iva = $this->iva;
   $unformatted_value_prod = $this->prod;
   $unformatted_value_exs = $this->exs;
   $unformatted_value_cantidades = $this->cantidades;
   $unformatted_value_vlr = $this->vlr;
   $unformatted_value_dscto_v = $this->dscto_v;
   $unformatted_value_id = $this->id;
   $unformatted_value_ccostos = $this->ccostos;

   $nm_comando = "(SELECT unidad, (SELECT CONCAT(descripcion, ' (', nemonico,')') FROM medidas WHERE id = unidad) as descripcion FROM articulo where idarticulo = $this->prod AND unidad != '')  UNION  (SELECT un_medida, (SELECT CONCAT(descripcion, ' (', nemonico,')') FROM medidas  WHERE id = un_medida) FROM articulo_presenta where arti_id = $this->prod AND un_medida != '')";

   $this->fecha = $old_value_fecha;
   $this->fecha_limite = $old_value_fecha_limite;
   $this->proveedorid = $old_value_proveedorid;
   $this->total = $old_value_total;
   $this->cant_items = $old_value_cant_items;
   $this->subtotal = $old_value_subtotal;
   $this->descuento = $old_value_descuento;
   $this->iva = $old_value_iva;
   $this->prod = $old_value_prod;
   $this->exs = $old_value_exs;
   $this->cantidades = $old_value_cantidades;
   $this->vlr = $old_value_vlr;
   $this->dscto_v = $old_value_dscto_v;
   $this->id = $old_value_id;
   $this->ccostos = $old_value_ccostos;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_orden_compra_mob']['Lookup_unidades'][] = $rs->fields[0];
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
   $unidades_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->unidades_1))
          {
              foreach ($this->unidades_1 as $tmp_unidades)
              {
                  if (trim($tmp_unidades) === trim($cadaselect[1])) { $unidades_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->unidades) === trim($cadaselect[1])) { $unidades_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="unidades" value="<?php echo $this->form_encode_input($unidades) . "\">" . $unidades_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_unidades();
   $x = 0 ; 
   $unidades_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->unidades_1))
          {
              foreach ($this->unidades_1 as $tmp_unidades)
              {
                  if (trim($tmp_unidades) === trim($cadaselect[1])) { $unidades_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->unidades) === trim($cadaselect[1])) { $unidades_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($unidades_look))
          {
              $unidades_look = $this->unidades;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_unidades\" class=\"css_unidades_line\" style=\"" .  $sStyleReadLab_unidades . "\">" . $this->form_format_readonly("unidades", $this->form_encode_input($unidades_look)) . "</span><span id=\"id_read_off_unidades\" class=\"css_read_off_unidades" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_unidades . "\">";
   echo " <span id=\"idAjaxSelect_unidades\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_unidades_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_unidades\" name=\"unidades\" size=\"1\" alt=\"{type: 'select', enterTab: true}\">" ; 
   echo "\r" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->unidades) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->unidades)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_unidades_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_unidades_text"></span></td></tr></table></td></tr></table> </TD>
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
        $this->nm_new_label['cantidades'] = "Cant.";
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
    if (!isset($this->nm_new_label['vlr']))
    {
        $this->nm_new_label['vlr'] = "Valor";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $vlr = $this->vlr;
   $sStyleHidden_vlr = '';
   if (isset($this->nmgp_cmp_hidden['vlr']) && $this->nmgp_cmp_hidden['vlr'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['vlr']);
       $sStyleHidden_vlr = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_vlr = 'display: none;';
   $sStyleReadInp_vlr = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['vlr']) && $this->nmgp_cmp_readonly['vlr'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['vlr']);
       $sStyleReadLab_vlr = '';
       $sStyleReadInp_vlr = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['vlr']) && $this->nmgp_cmp_hidden['vlr'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="vlr" value="<?php echo $this->form_encode_input($vlr) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_vlr_line" id="hidden_field_data_vlr" style="<?php echo $sStyleHidden_vlr; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_vlr_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_vlr_label" style=""><span id="id_label_vlr"><?php echo $this->nm_new_label['vlr']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["vlr"]) &&  $this->nmgp_cmp_readonly["vlr"] == "on") { 

 ?>
<input type="hidden" name="vlr" value="<?php echo $this->form_encode_input($vlr) . "\">" . $vlr . ""; ?>
<?php } else { ?>
<span id="id_read_on_vlr" class="sc-ui-readonly-vlr css_vlr_line" style="<?php echo $sStyleReadLab_vlr; ?>"><?php echo $this->form_format_readonly("vlr", $this->form_encode_input($this->vlr)); ?></span><span id="id_read_off_vlr" class="css_read_off_vlr<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_vlr; ?>">
 <input class="sc-js-input scFormObjectOdd css_vlr_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_vlr" type=text name="vlr" value="<?php echo $this->form_encode_input($vlr) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=10"; } ?> alt="{datatype: 'decimal', maxLength: 20, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['vlr']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['vlr']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['vlr']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['vlr']['format_neg'] ? "'suffix'" : "'prefix'") ?>, enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_vlr_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_vlr_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['dscto_v']))
    {
        $this->nm_new_label['dscto_v'] = "Dscto (%)";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $dscto_v = $this->dscto_v;
   $sStyleHidden_dscto_v = '';
   if (isset($this->nmgp_cmp_hidden['dscto_v']) && $this->nmgp_cmp_hidden['dscto_v'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['dscto_v']);
       $sStyleHidden_dscto_v = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_dscto_v = 'display: none;';
   $sStyleReadInp_dscto_v = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['dscto_v']) && $this->nmgp_cmp_readonly['dscto_v'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['dscto_v']);
       $sStyleReadLab_dscto_v = '';
       $sStyleReadInp_dscto_v = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['dscto_v']) && $this->nmgp_cmp_hidden['dscto_v'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="dscto_v" value="<?php echo $this->form_encode_input($dscto_v) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_dscto_v_line" id="hidden_field_data_dscto_v" style="<?php echo $sStyleHidden_dscto_v; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_dscto_v_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_dscto_v_label" style=""><span id="id_label_dscto_v"><?php echo $this->nm_new_label['dscto_v']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["dscto_v"]) &&  $this->nmgp_cmp_readonly["dscto_v"] == "on") { 

 ?>
<input type="hidden" name="dscto_v" value="<?php echo $this->form_encode_input($dscto_v) . "\">" . $dscto_v . ""; ?>
<?php } else { ?>
<span id="id_read_on_dscto_v" class="sc-ui-readonly-dscto_v css_dscto_v_line" style="<?php echo $sStyleReadLab_dscto_v; ?>"><?php echo $this->form_format_readonly("dscto_v", $this->form_encode_input($this->dscto_v)); ?></span><span id="id_read_off_dscto_v" class="css_read_off_dscto_v<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_dscto_v; ?>">
 <input class="sc-js-input scFormObjectOdd css_dscto_v_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_dscto_v" type=text name="dscto_v" value="<?php echo $this->form_encode_input($dscto_v) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=10"; } ?> alt="{datatype: 'decimal', maxLength: 20, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['dscto_v']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['dscto_v']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['dscto_v']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['dscto_v']['format_neg'] ? "'suffix'" : "'prefix'") ?>, enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_dscto_v_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_dscto_v_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['obser']))
    {
        $this->nm_new_label['obser'] = "Observacion";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $obser = $this->obser;
   $sStyleHidden_obser = '';
   if (isset($this->nmgp_cmp_hidden['obser']) && $this->nmgp_cmp_hidden['obser'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['obser']);
       $sStyleHidden_obser = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_obser = 'display: none;';
   $sStyleReadInp_obser = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['obser']) && $this->nmgp_cmp_readonly['obser'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['obser']);
       $sStyleReadLab_obser = '';
       $sStyleReadInp_obser = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['obser']) && $this->nmgp_cmp_hidden['obser'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="obser" value="<?php echo $this->form_encode_input($obser) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_obser_line" id="hidden_field_data_obser" style="<?php echo $sStyleHidden_obser; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_obser_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_obser_label" style=""><span id="id_label_obser"><?php echo $this->nm_new_label['obser']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["obser"]) &&  $this->nmgp_cmp_readonly["obser"] == "on") { 

 ?>
<input type="hidden" name="obser" value="<?php echo $this->form_encode_input($obser) . "\">" . $obser . ""; ?>
<?php } else { ?>
<span id="id_read_on_obser" class="sc-ui-readonly-obser css_obser_line" style="<?php echo $sStyleReadLab_obser; ?>"><?php echo $this->form_format_readonly("obser", $this->form_encode_input($this->obser)); ?></span><span id="id_read_off_obser" class="css_read_off_obser<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_obser; ?>">
 <input class="sc-js-input scFormObjectOdd css_obser_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_obser" type=text name="obser" value="<?php echo $this->form_encode_input($obser) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=150"; } ?> maxlength=150 alt="{datatype: 'text', maxLength: 150, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_obser_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_obser_text"></span></td></tr></table></td></tr></table> </TD>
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

    <TD class="scFormDataOdd css_boton_insertar_line" id="hidden_field_data_boton_insertar" style="<?php echo $sStyleHidden_boton_insertar; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_boton_insertar_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_boton_insertar_label" style=""><span id="id_label_boton_insertar"><?php echo $this->nm_new_label['boton_insertar']; ?></span></span><br><span id="id_ajax_label_boton_insertar"><?php echo $boton_insertar?></span>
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
   <a name="bloco_6"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_6"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_6" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;"><?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>
<?php
           if ('novo' != $this->nmgp_opcao && !isset($this->nmgp_cmp_readonly['id']))
           {
               $this->nmgp_cmp_readonly['id'] = 'on';
           }
?>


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
 if (isset($_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_orden_compra_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_det'] ]) && '' != $_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_orden_compra_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_det'] ]) {
     $_SESSION['sc_session'][$this->Ini->sc_page]['form_orden_compra_mob']['form_detalle_orden_compra_mob_script_case_init'] = $_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_orden_compra_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_det'] ];
 }
 else {
     $_SESSION['sc_session'][$this->Ini->sc_page]['form_orden_compra_mob']['form_detalle_orden_compra_mob_script_case_init'] = $this->Ini->sc_page;
 }
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_orden_compra_mob']['form_detalle_orden_compra_mob_script_case_init'] ]['form_detalle_orden_compra_mob']['embutida_proc']  = false;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_orden_compra_mob']['form_detalle_orden_compra_mob_script_case_init'] ]['form_detalle_orden_compra_mob']['embutida_form']  = true;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_orden_compra_mob']['form_detalle_orden_compra_mob_script_case_init'] ]['form_detalle_orden_compra_mob']['embutida_call']  = true;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_orden_compra_mob']['form_detalle_orden_compra_mob_script_case_init'] ]['form_detalle_orden_compra_mob']['embutida_multi'] = false;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_orden_compra_mob']['form_detalle_orden_compra_mob_script_case_init'] ]['form_detalle_orden_compra_mob']['embutida_liga_form_insert'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_orden_compra_mob']['form_detalle_orden_compra_mob_script_case_init'] ]['form_detalle_orden_compra_mob']['embutida_liga_form_update'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_orden_compra_mob']['form_detalle_orden_compra_mob_script_case_init'] ]['form_detalle_orden_compra_mob']['embutida_liga_form_delete'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_orden_compra_mob']['form_detalle_orden_compra_mob_script_case_init'] ]['form_detalle_orden_compra_mob']['embutida_liga_form_btn_nav'] = 'off';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_orden_compra_mob']['form_detalle_orden_compra_mob_script_case_init'] ]['form_detalle_orden_compra_mob']['embutida_liga_grid_edit'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_orden_compra_mob']['form_detalle_orden_compra_mob_script_case_init'] ]['form_detalle_orden_compra_mob']['embutida_liga_grid_edit_link'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_orden_compra_mob']['form_detalle_orden_compra_mob_script_case_init'] ]['form_detalle_orden_compra_mob']['embutida_liga_qtd_reg'] = '10';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_orden_compra_mob']['form_detalle_orden_compra_mob_script_case_init'] ]['form_detalle_orden_compra_mob']['embutida_liga_tp_pag'] = 'total';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_orden_compra_mob']['form_detalle_orden_compra_mob_script_case_init'] ]['form_detalle_orden_compra_mob']['embutida_parms'] = "NM_btn_insert*scinS*scoutNM_btn_update*scinS*scoutNM_btn_delete*scinS*scoutNM_btn_navega*scinN*scout";
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_orden_compra_mob']['form_detalle_orden_compra_mob_script_case_init'] ]['form_detalle_orden_compra_mob']['foreign_key']['id_ordenc'] = $this->nmgp_dados_form['id'];
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_orden_compra_mob']['form_detalle_orden_compra_mob_script_case_init'] ]['form_detalle_orden_compra_mob']['where_filter'] = "id_ordenc = " . $this->nmgp_dados_form['id'] . "";
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_orden_compra_mob']['form_detalle_orden_compra_mob_script_case_init'] ]['form_detalle_orden_compra_mob']['where_detal']  = "id_ordenc = " . $this->nmgp_dados_form['id'] . "";
 if ($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_orden_compra_mob']['form_detalle_orden_compra_mob_script_case_init'] ]['form_orden_compra_mob']['total'] < 0)
 {
     $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_orden_compra_mob']['form_detalle_orden_compra_mob_script_case_init'] ]['form_detalle_orden_compra_mob']['where_filter'] = "1 <> 1";
 }
 $sDetailSrc = ('novo' == $this->nmgp_opcao) ? 'form_orden_compra_mob_empty.htm' : $this->Ini->link_form_detalle_orden_compra_mob_edit . '?script_case_init=' . $this->form_encode_input($this->Ini->sc_page) . '&script_case_detail=Y&sc_ifr_height=600px';
 foreach ($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_orden_compra_mob']['form_detalle_orden_compra_mob_script_case_init'] ]['form_detalle_orden_compra_mob'] as $i => $v)
 {
     $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_orden_compra_mob']['form_detalle_orden_compra_mob_script_case_init'] ]['form_detalle_orden_compra'][$i] = $v;
 }
if (isset($this->Ini->sc_lig_target['C_@scinf_det']) && 'nmsc_iframe_liga_form_detalle_orden_compra_mob' != $this->Ini->sc_lig_target['C_@scinf_det'])
{
    if ('novo' != $this->nmgp_opcao)
    {
        $sDetailSrc .= '&under_dashboard=1&dashboard_app=' . $_SESSION['sc_session'][$this->Ini->sc_page]['form_orden_compra_mob']['dashboard_info']['dashboard_app'] . '&own_widget=' . $this->Ini->sc_lig_target['C_@scinf_det'] . '&parent_widget=' . $_SESSION['sc_session'][$this->Ini->sc_page]['form_orden_compra_mob']['dashboard_info']['own_widget'];
        $sDetailSrc  = $this->addUrlParam($sDetailSrc, 'script_case_init', $_SESSION['sc_session'][$this->Ini->sc_page]['form_orden_compra_mob']['form_detalle_orden_compra_mob_script_case_init']);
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
<iframe border="0" id="nmsc_iframe_liga_form_detalle_orden_compra_mob"  marginWidth="0" marginHeight="0" frameborder="0" valign="top" height="600px" width="100%" name="nmsc_iframe_liga_form_detalle_orden_compra_mob"  scrolling="auto" src="<?php echo $sDetailSrc; ?>"></iframe>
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
    if (!isset($this->nm_new_label['id']))
    {
        $this->nm_new_label['id'] = "Id";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $id = $this->id;
   if (!isset($this->nmgp_cmp_hidden['id']))
   {
       $this->nmgp_cmp_hidden['id'] = 'off';
   }
   $sStyleHidden_id = '';
   if (isset($this->nmgp_cmp_hidden['id']) && $this->nmgp_cmp_hidden['id'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['id']);
       $sStyleHidden_id = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_id = 'display: none;';
   $sStyleReadInp_id = '';
   if (/*($this->nmgp_opcao != "novo" && $this->nmgp_opc_ant != "incluir") || */(isset($this->nmgp_cmp_readonly["id"]) &&  $this->nmgp_cmp_readonly["id"] == "on"))
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['id']);
       $sStyleReadLab_id = '';
       $sStyleReadInp_id = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['id']) && $this->nmgp_cmp_hidden['id'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="id" value="<?php echo $this->form_encode_input($id) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php if ((isset($this->Embutida_form) && $this->Embutida_form) || ($this->nmgp_opcao != "novo" && $this->nmgp_opc_ant != "incluir")) { ?>

    <TD class="scFormDataOdd css_id_line" id="hidden_field_data_id" style="<?php echo $sStyleHidden_id; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_id_line" style="vertical-align: top;padding: 0px"><span id="id_read_on_id" class="css_id_line" style="<?php echo $sStyleReadLab_id; ?>"><?php echo $this->form_format_readonly("id", $this->form_encode_input($this->id)); ?></span><span id="id_read_off_id" class="css_read_off_id" style="<?php echo $sStyleReadInp_id; ?>"><input type="hidden" name="id" value="<?php echo $this->form_encode_input($id) . "\">"?><span id="id_ajax_label_id"><?php echo nl2br($id); ?></span>
</span></span></td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_id_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_id_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }
      else
      {
         $sc_hidden_no--;
      }
?>
<?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['ccostos']))
    {
        $this->nm_new_label['ccostos'] = "Ccostos";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $ccostos = $this->ccostos;
   if (!isset($this->nmgp_cmp_hidden['ccostos']))
   {
       $this->nmgp_cmp_hidden['ccostos'] = 'off';
   }
   $sStyleHidden_ccostos = '';
   if (isset($this->nmgp_cmp_hidden['ccostos']) && $this->nmgp_cmp_hidden['ccostos'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['ccostos']);
       $sStyleHidden_ccostos = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_ccostos = 'display: none;';
   $sStyleReadInp_ccostos = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['ccostos']) && $this->nmgp_cmp_readonly['ccostos'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['ccostos']);
       $sStyleReadLab_ccostos = '';
       $sStyleReadInp_ccostos = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['ccostos']) && $this->nmgp_cmp_hidden['ccostos'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="ccostos" value="<?php echo $this->form_encode_input($ccostos) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_ccostos_line" id="hidden_field_data_ccostos" style="<?php echo $sStyleHidden_ccostos; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_ccostos_line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["ccostos"]) &&  $this->nmgp_cmp_readonly["ccostos"] == "on") { 

 ?>
<input type="hidden" name="ccostos" value="<?php echo $this->form_encode_input($ccostos) . "\">" . $ccostos . ""; ?>
<?php } else { ?>
<span id="id_read_on_ccostos" class="sc-ui-readonly-ccostos css_ccostos_line" style="<?php echo $sStyleReadLab_ccostos; ?>"><?php echo $this->form_format_readonly("ccostos", $this->form_encode_input($this->ccostos)); ?></span><span id="id_read_off_ccostos" class="css_read_off_ccostos<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_ccostos; ?>">
 <input class="sc-js-input scFormObjectOdd css_ccostos_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_ccostos" type=text name="ccostos" value="<?php echo $this->form_encode_input($ccostos) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['ccostos']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['ccostos']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['ccostos']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_ccostos_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_ccostos_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






   </tr>
</TABLE></div><!-- bloco_f -->
   </td></tr></table>
   </div>
