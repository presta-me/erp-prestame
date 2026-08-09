<div id="form_empresa_mob_form2" style='<?php echo ($this->tabCssClass["form_empresa_mob_form2"]['class'] == 'scTabInactive' ? 'display: none; width: 1px; height: 0px; overflow: scroll' : ''); ?>'>
<?php $sc_hidden_no = 1; $sc_hidden_yes = 0; ?>
   <a name="bloco_0"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_13"><!-- bloco_c -->
<?php
   if (!isset($this->nmgp_cmp_hidden['codigoempresa']))
   {
       $this->nmgp_cmp_hidden['codigoempresa'] = 'off';
   }
?>
<TABLE align="center" id="hidden_bloco_13" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;">   <tr>


    <TD colspan="1" height="20" class="scFormBlock" style="text-align: center">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="center" valign="" class="scFormBlockFont"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf13\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_col . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;text-align: center; \" class=\"scFormBlockAlign\" align=\"center\">"; } ?>COMPRAS DE INVENTARIO<?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "</td></tr></table>"; } ?></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['nombrecompra']))
    {
        $this->nm_new_label['nombrecompra'] = "Responsable";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $nombrecompra = $this->nombrecompra;
   $sStyleHidden_nombrecompra = '';
   if (isset($this->nmgp_cmp_hidden['nombrecompra']) && $this->nmgp_cmp_hidden['nombrecompra'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['nombrecompra']);
       $sStyleHidden_nombrecompra = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_nombrecompra = 'display: none;';
   $sStyleReadInp_nombrecompra = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['nombrecompra']) && $this->nmgp_cmp_readonly['nombrecompra'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['nombrecompra']);
       $sStyleReadLab_nombrecompra = '';
       $sStyleReadInp_nombrecompra = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['nombrecompra']) && $this->nmgp_cmp_hidden['nombrecompra'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="nombrecompra" value="<?php echo $this->form_encode_input($nombrecompra) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_nombrecompra_line" id="hidden_field_data_nombrecompra" style="<?php echo $sStyleHidden_nombrecompra; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_nombrecompra_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_nombrecompra_label" style=""><span id="id_label_nombrecompra"><?php echo $this->nm_new_label['nombrecompra']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["nombrecompra"]) &&  $this->nmgp_cmp_readonly["nombrecompra"] == "on") { 

 ?>
<input type="hidden" name="nombrecompra" value="<?php echo $this->form_encode_input($nombrecompra) . "\">" . $nombrecompra . ""; ?>
<?php } else { ?>

<?php
$aRecData['nombrecompra'] = $this->nombrecompra;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_nombrecompra']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_nombrecompra'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_nombrecompra']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_nombrecompra'] = array(); 
    }

   $old_value_actividad_economica = $this->actividad_economica;
   $old_value_departamento = $this->departamento;
   $old_value_municipio = $this->municipio;
   $old_value_vigencia_coti = $this->vigencia_coti;
   $old_value_vig_fact_credito = $this->vig_fact_credito;
   $old_value_propina = $this->propina;
   $old_value_nombrecompra = $this->nombrecompra;
   $old_value_compras_consumo = $this->compras_consumo;
   $old_value_anticipo_cree = $this->anticipo_cree;
   $old_value_codigoempresa = $this->codigoempresa;
   $this->nm_tira_formatacao();

   $this->nm_clear_val("nombrecompra");

   $unformatted_value_actividad_economica = $this->actividad_economica;
   $unformatted_value_departamento = $this->departamento;
   $unformatted_value_municipio = $this->municipio;
   $unformatted_value_vigencia_coti = $this->vigencia_coti;
   $unformatted_value_vig_fact_credito = $this->vig_fact_credito;
   $unformatted_value_propina = $this->propina;
   $unformatted_value_nombrecompra = $this->nombrecompra;
   $unformatted_value_compras_consumo = $this->compras_consumo;
   $unformatted_value_anticipo_cree = $this->anticipo_cree;
   $unformatted_value_codigoempresa = $this->codigoempresa;

   $traslado_sin_exi_val_str = "''";
   if (!empty($this->traslado_sin_exi))
   {
       if (is_array($this->traslado_sin_exi))
       {
           $Tmp_array = $this->traslado_sin_exi;
       }
       else
       {
           $Tmp_array = explode(";", $this->traslado_sin_exi);
       }
       $traslado_sin_exi_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $traslado_sin_exi_val_str)
          {
             $traslado_sin_exi_val_str .= ", ";
          }
          $traslado_sin_exi_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $precio_notadebito_prov_val_str = "";
   if (!empty($this->precio_notadebito_prov))
   {
       if (is_array($this->precio_notadebito_prov))
       {
           $Tmp_array = $this->precio_notadebito_prov;
       }
       else
       {
           $Tmp_array = explode(";", $this->precio_notadebito_prov);
       }
       $precio_notadebito_prov_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $precio_notadebito_prov_val_str)
          {
             $precio_notadebito_prov_val_str .= ", ";
          }
          $precio_notadebito_prov_val_str .= $Tmp_val_cmp;
       }
   }
   $parametro_devolucion_val_str = "''";
   if (!empty($this->parametro_devolucion))
   {
       if (is_array($this->parametro_devolucion))
       {
           $Tmp_array = $this->parametro_devolucion;
       }
       else
       {
           $Tmp_array = explode(",", $this->parametro_devolucion);
       }
       $parametro_devolucion_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $parametro_devolucion_val_str)
          {
             $parametro_devolucion_val_str .= ", ";
          }
          $parametro_devolucion_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $refe_art_val_str = "''";
   if (!empty($this->refe_art))
   {
       if (is_array($this->refe_art))
       {
           $Tmp_array = $this->refe_art;
       }
       else
       {
           $Tmp_array = explode(";", $this->refe_art);
       }
       $refe_art_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $refe_art_val_str)
          {
             $refe_art_val_str .= ", ";
          }
          $refe_art_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $lista_proveedor_val_str = "";
   if (!empty($this->lista_proveedor))
   {
       if (is_array($this->lista_proveedor))
       {
           $Tmp_array = $this->lista_proveedor;
       }
       else
       {
           $Tmp_array = explode(";", $this->lista_proveedor);
       }
       $lista_proveedor_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $lista_proveedor_val_str)
          {
             $lista_proveedor_val_str .= ", ";
          }
          $lista_proveedor_val_str .= $Tmp_val_cmp;
       }
   }
   $rentabilidad_con_impuestos_val_str = "";
   if (!empty($this->rentabilidad_con_impuestos))
   {
       if (is_array($this->rentabilidad_con_impuestos))
       {
           $Tmp_array = $this->rentabilidad_con_impuestos;
       }
       else
       {
           $Tmp_array = explode(";", $this->rentabilidad_con_impuestos);
       }
       $rentabilidad_con_impuestos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $rentabilidad_con_impuestos_val_str)
          {
             $rentabilidad_con_impuestos_val_str .= ", ";
          }
          $rentabilidad_con_impuestos_val_str .= $Tmp_val_cmp;
       }
   }
   $inv_precio_venta_unico_val_str = "";
   if (!empty($this->inv_precio_venta_unico))
   {
       if (is_array($this->inv_precio_venta_unico))
       {
           $Tmp_array = $this->inv_precio_venta_unico;
       }
       else
       {
           $Tmp_array = explode(";", $this->inv_precio_venta_unico);
       }
       $inv_precio_venta_unico_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $inv_precio_venta_unico_val_str)
          {
             $inv_precio_venta_unico_val_str .= ", ";
          }
          $inv_precio_venta_unico_val_str .= $Tmp_val_cmp;
       }
   }
   $sol_bodegasal_val_str = "";
   if (!empty($this->sol_bodegasal))
   {
       if (is_array($this->sol_bodegasal))
       {
           $Tmp_array = $this->sol_bodegasal;
       }
       else
       {
           $Tmp_array = explode(";", $this->sol_bodegasal);
       }
       $sol_bodegasal_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $sol_bodegasal_val_str)
          {
             $sol_bodegasal_val_str .= ", ";
          }
          $sol_bodegasal_val_str .= $Tmp_val_cmp;
       }
   }
   $firma_salida_val_str = "";
   if (!empty($this->firma_salida))
   {
       if (is_array($this->firma_salida))
       {
           $Tmp_array = $this->firma_salida;
       }
       else
       {
           $Tmp_array = explode(";", $this->firma_salida);
       }
       $firma_salida_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $firma_salida_val_str)
          {
             $firma_salida_val_str .= ", ";
          }
          $firma_salida_val_str .= $Tmp_val_cmp;
       }
   }
   $cont_manual_val_str = "";
   if (!empty($this->cont_manual))
   {
       if (is_array($this->cont_manual))
       {
           $Tmp_array = $this->cont_manual;
       }
       else
       {
           $Tmp_array = explode(";", $this->cont_manual);
       }
       $cont_manual_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $cont_manual_val_str)
          {
             $cont_manual_val_str .= ", ";
          }
          $cont_manual_val_str .= $Tmp_val_cmp;
       }
   }
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT id_t, primer_nombre + ' ' + segundo_nombre + ' ' + primer_apellido + ' ' + segundo_apellido FROM empleados WHERE id_t = " . substr($this->Db->qstr($this->nombrecompra), 1, -1) . " ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_apellido";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT id_t, concat(primer_nombre,' ', segundo_nombre,' ', primer_apellido,' ', segundo_apellido) FROM empleados WHERE id_t = " . substr($this->Db->qstr($this->nombrecompra), 1, -1) . " ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_apellido";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT id_t, primer_nombre&' '&segundo_nombre&' '&primer_apellido&' '&segundo_apellido FROM empleados WHERE id_t = " . substr($this->Db->qstr($this->nombrecompra), 1, -1) . " ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_apellido";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT id_t, primer_nombre||' '||segundo_nombre||' '||primer_apellido||' '||segundo_apellido FROM empleados WHERE id_t = " . substr($this->Db->qstr($this->nombrecompra), 1, -1) . " ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_apellido";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT id_t, primer_nombre + ' ' + segundo_nombre + ' ' + primer_apellido + ' ' + segundo_apellido FROM empleados WHERE id_t = " . substr($this->Db->qstr($this->nombrecompra), 1, -1) . " ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_apellido";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT id_t, primer_nombre||' '||segundo_nombre||' '||primer_apellido||' '||segundo_apellido FROM empleados WHERE id_t = " . substr($this->Db->qstr($this->nombrecompra), 1, -1) . " ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_apellido";
   }
   else
   {
       $nm_comando = "SELECT id_t, primer_nombre||' '||segundo_nombre||' '||primer_apellido||' '||segundo_apellido FROM empleados WHERE id_t = " . substr($this->Db->qstr($this->nombrecompra), 1, -1) . " ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_apellido";
   }

   $this->actividad_economica = $old_value_actividad_economica;
   $this->departamento = $old_value_departamento;
   $this->municipio = $old_value_municipio;
   $this->vigencia_coti = $old_value_vigencia_coti;
   $this->vig_fact_credito = $old_value_vig_fact_credito;
   $this->propina = $old_value_propina;
   $this->nombrecompra = $old_value_nombrecompra;
   $this->compras_consumo = $old_value_compras_consumo;
   $this->anticipo_cree = $old_value_anticipo_cree;
   $this->codigoempresa = $old_value_codigoempresa;

   if ('' != $this->nombrecompra && '' != $this->nombrecompra && '' != $this->nombrecompra && '' != $this->nombrecompra && '' != $this->nombrecompra && '' != $this->nombrecompra && '' != $this->nombrecompra)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_nombrecompra'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_nombrecompra])) ? $aLookup[0][$unformatted_value_nombrecompra] : $this->nombrecompra;
$nombrecompra_look = (isset($aLookup[0][$unformatted_value_nombrecompra])) ? $aLookup[0][$unformatted_value_nombrecompra] : $this->nombrecompra;
?>
<span id="id_read_on_nombrecompra" class="sc-ui-readonly-nombrecompra css_nombrecompra_line" style="<?php echo $sStyleReadLab_nombrecompra; ?>"><?php echo $this->form_format_readonly("nombrecompra", str_replace("<", "&lt;", $nombrecompra_look)); ?></span><span id="id_read_off_nombrecompra" class="css_read_off_nombrecompra<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_nombrecompra; ?>">
 <input class="sc-js-input scFormObjectOdd css_nombrecompra_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="display: none;" id="id_sc_field_nombrecompra" type=text name="nombrecompra" value="<?php echo $this->form_encode_input($nombrecompra) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=50"; } ?> style="display: none" alt="{datatype: 'integer', maxLength: 45, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['nombrecompra']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['nombrecompra']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['nombrecompra']['format_neg'] ? "'suffix'" : "'prefix'") ?>, enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php
$aRecData['nombrecompra'] = $this->nombrecompra;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_nombrecompra']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_nombrecompra'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_nombrecompra']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_nombrecompra'] = array(); 
    }

   $old_value_actividad_economica = $this->actividad_economica;
   $old_value_departamento = $this->departamento;
   $old_value_municipio = $this->municipio;
   $old_value_vigencia_coti = $this->vigencia_coti;
   $old_value_vig_fact_credito = $this->vig_fact_credito;
   $old_value_propina = $this->propina;
   $old_value_nombrecompra = $this->nombrecompra;
   $old_value_compras_consumo = $this->compras_consumo;
   $old_value_anticipo_cree = $this->anticipo_cree;
   $old_value_codigoempresa = $this->codigoempresa;
   $this->nm_tira_formatacao();

   $this->nm_clear_val("nombrecompra");

   $unformatted_value_actividad_economica = $this->actividad_economica;
   $unformatted_value_departamento = $this->departamento;
   $unformatted_value_municipio = $this->municipio;
   $unformatted_value_vigencia_coti = $this->vigencia_coti;
   $unformatted_value_vig_fact_credito = $this->vig_fact_credito;
   $unformatted_value_propina = $this->propina;
   $unformatted_value_nombrecompra = $this->nombrecompra;
   $unformatted_value_compras_consumo = $this->compras_consumo;
   $unformatted_value_anticipo_cree = $this->anticipo_cree;
   $unformatted_value_codigoempresa = $this->codigoempresa;

   $traslado_sin_exi_val_str = "''";
   if (!empty($this->traslado_sin_exi))
   {
       if (is_array($this->traslado_sin_exi))
       {
           $Tmp_array = $this->traslado_sin_exi;
       }
       else
       {
           $Tmp_array = explode(";", $this->traslado_sin_exi);
       }
       $traslado_sin_exi_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $traslado_sin_exi_val_str)
          {
             $traslado_sin_exi_val_str .= ", ";
          }
          $traslado_sin_exi_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $precio_notadebito_prov_val_str = "";
   if (!empty($this->precio_notadebito_prov))
   {
       if (is_array($this->precio_notadebito_prov))
       {
           $Tmp_array = $this->precio_notadebito_prov;
       }
       else
       {
           $Tmp_array = explode(";", $this->precio_notadebito_prov);
       }
       $precio_notadebito_prov_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $precio_notadebito_prov_val_str)
          {
             $precio_notadebito_prov_val_str .= ", ";
          }
          $precio_notadebito_prov_val_str .= $Tmp_val_cmp;
       }
   }
   $parametro_devolucion_val_str = "''";
   if (!empty($this->parametro_devolucion))
   {
       if (is_array($this->parametro_devolucion))
       {
           $Tmp_array = $this->parametro_devolucion;
       }
       else
       {
           $Tmp_array = explode(",", $this->parametro_devolucion);
       }
       $parametro_devolucion_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $parametro_devolucion_val_str)
          {
             $parametro_devolucion_val_str .= ", ";
          }
          $parametro_devolucion_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $refe_art_val_str = "''";
   if (!empty($this->refe_art))
   {
       if (is_array($this->refe_art))
       {
           $Tmp_array = $this->refe_art;
       }
       else
       {
           $Tmp_array = explode(";", $this->refe_art);
       }
       $refe_art_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $refe_art_val_str)
          {
             $refe_art_val_str .= ", ";
          }
          $refe_art_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $lista_proveedor_val_str = "";
   if (!empty($this->lista_proveedor))
   {
       if (is_array($this->lista_proveedor))
       {
           $Tmp_array = $this->lista_proveedor;
       }
       else
       {
           $Tmp_array = explode(";", $this->lista_proveedor);
       }
       $lista_proveedor_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $lista_proveedor_val_str)
          {
             $lista_proveedor_val_str .= ", ";
          }
          $lista_proveedor_val_str .= $Tmp_val_cmp;
       }
   }
   $rentabilidad_con_impuestos_val_str = "";
   if (!empty($this->rentabilidad_con_impuestos))
   {
       if (is_array($this->rentabilidad_con_impuestos))
       {
           $Tmp_array = $this->rentabilidad_con_impuestos;
       }
       else
       {
           $Tmp_array = explode(";", $this->rentabilidad_con_impuestos);
       }
       $rentabilidad_con_impuestos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $rentabilidad_con_impuestos_val_str)
          {
             $rentabilidad_con_impuestos_val_str .= ", ";
          }
          $rentabilidad_con_impuestos_val_str .= $Tmp_val_cmp;
       }
   }
   $inv_precio_venta_unico_val_str = "";
   if (!empty($this->inv_precio_venta_unico))
   {
       if (is_array($this->inv_precio_venta_unico))
       {
           $Tmp_array = $this->inv_precio_venta_unico;
       }
       else
       {
           $Tmp_array = explode(";", $this->inv_precio_venta_unico);
       }
       $inv_precio_venta_unico_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $inv_precio_venta_unico_val_str)
          {
             $inv_precio_venta_unico_val_str .= ", ";
          }
          $inv_precio_venta_unico_val_str .= $Tmp_val_cmp;
       }
   }
   $sol_bodegasal_val_str = "";
   if (!empty($this->sol_bodegasal))
   {
       if (is_array($this->sol_bodegasal))
       {
           $Tmp_array = $this->sol_bodegasal;
       }
       else
       {
           $Tmp_array = explode(";", $this->sol_bodegasal);
       }
       $sol_bodegasal_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $sol_bodegasal_val_str)
          {
             $sol_bodegasal_val_str .= ", ";
          }
          $sol_bodegasal_val_str .= $Tmp_val_cmp;
       }
   }
   $firma_salida_val_str = "";
   if (!empty($this->firma_salida))
   {
       if (is_array($this->firma_salida))
       {
           $Tmp_array = $this->firma_salida;
       }
       else
       {
           $Tmp_array = explode(";", $this->firma_salida);
       }
       $firma_salida_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $firma_salida_val_str)
          {
             $firma_salida_val_str .= ", ";
          }
          $firma_salida_val_str .= $Tmp_val_cmp;
       }
   }
   $cont_manual_val_str = "";
   if (!empty($this->cont_manual))
   {
       if (is_array($this->cont_manual))
       {
           $Tmp_array = $this->cont_manual;
       }
       else
       {
           $Tmp_array = explode(";", $this->cont_manual);
       }
       $cont_manual_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $cont_manual_val_str)
          {
             $cont_manual_val_str .= ", ";
          }
          $cont_manual_val_str .= $Tmp_val_cmp;
       }
   }
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT id_t, primer_nombre + ' ' + segundo_nombre + ' ' + primer_apellido + ' ' + segundo_apellido FROM empleados WHERE id_t = " . substr($this->Db->qstr($this->nombrecompra), 1, -1) . " ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_apellido";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT id_t, concat(primer_nombre,' ', segundo_nombre,' ', primer_apellido,' ', segundo_apellido) FROM empleados WHERE id_t = " . substr($this->Db->qstr($this->nombrecompra), 1, -1) . " ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_apellido";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT id_t, primer_nombre&' '&segundo_nombre&' '&primer_apellido&' '&segundo_apellido FROM empleados WHERE id_t = " . substr($this->Db->qstr($this->nombrecompra), 1, -1) . " ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_apellido";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT id_t, primer_nombre||' '||segundo_nombre||' '||primer_apellido||' '||segundo_apellido FROM empleados WHERE id_t = " . substr($this->Db->qstr($this->nombrecompra), 1, -1) . " ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_apellido";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT id_t, primer_nombre + ' ' + segundo_nombre + ' ' + primer_apellido + ' ' + segundo_apellido FROM empleados WHERE id_t = " . substr($this->Db->qstr($this->nombrecompra), 1, -1) . " ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_apellido";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT id_t, primer_nombre||' '||segundo_nombre||' '||primer_apellido||' '||segundo_apellido FROM empleados WHERE id_t = " . substr($this->Db->qstr($this->nombrecompra), 1, -1) . " ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_apellido";
   }
   else
   {
       $nm_comando = "SELECT id_t, primer_nombre||' '||segundo_nombre||' '||primer_apellido||' '||segundo_apellido FROM empleados WHERE id_t = " . substr($this->Db->qstr($this->nombrecompra), 1, -1) . " ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_apellido";
   }

   $this->actividad_economica = $old_value_actividad_economica;
   $this->departamento = $old_value_departamento;
   $this->municipio = $old_value_municipio;
   $this->vigencia_coti = $old_value_vigencia_coti;
   $this->vig_fact_credito = $old_value_vig_fact_credito;
   $this->propina = $old_value_propina;
   $this->nombrecompra = $old_value_nombrecompra;
   $this->compras_consumo = $old_value_compras_consumo;
   $this->anticipo_cree = $old_value_anticipo_cree;
   $this->codigoempresa = $old_value_codigoempresa;

   if ('' != $this->nombrecompra && '' != $this->nombrecompra && '' != $this->nombrecompra && '' != $this->nombrecompra && '' != $this->nombrecompra && '' != $this->nombrecompra && '' != $this->nombrecompra)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_nombrecompra'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_nombrecompra])) ? $aLookup[0][$unformatted_value_nombrecompra] : '';
$nombrecompra_look = (isset($aLookup[0][$unformatted_value_nombrecompra])) ? $aLookup[0][$unformatted_value_nombrecompra] : '';
?>
<input type="text" id="id_ac_nombrecompra" name="nombrecompra_autocomp" class="scFormObjectOdd sc-ui-autocomp-nombrecompra css_nombrecompra_obj<?php echo $this->classes_100perc_fields['input'] ?>" size="30" value="<?php echo $sAutocompValue; ?>" alt="{datatype: 'integer', maxLength: 45, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['nombrecompra']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['nombrecompra']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['nombrecompra']['format_neg'] ? "'suffix'" : "'prefix'") ?>, enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}"  /></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_nombrecompra_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_nombrecompra_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['correocompras']))
    {
        $this->nm_new_label['correocompras'] = "E-mail";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $correocompras = $this->correocompras;
   $sStyleHidden_correocompras = '';
   if (isset($this->nmgp_cmp_hidden['correocompras']) && $this->nmgp_cmp_hidden['correocompras'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['correocompras']);
       $sStyleHidden_correocompras = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_correocompras = 'display: none;';
   $sStyleReadInp_correocompras = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['correocompras']) && $this->nmgp_cmp_readonly['correocompras'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['correocompras']);
       $sStyleReadLab_correocompras = '';
       $sStyleReadInp_correocompras = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['correocompras']) && $this->nmgp_cmp_hidden['correocompras'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="correocompras" value="<?php echo $this->form_encode_input($correocompras) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_correocompras_line" id="hidden_field_data_correocompras" style="<?php echo $sStyleHidden_correocompras; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_correocompras_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_correocompras_label" style=""><span id="id_label_correocompras"><?php echo $this->nm_new_label['correocompras']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["correocompras"]) &&  $this->nmgp_cmp_readonly["correocompras"] == "on") { 

 ?>
<input type="hidden" name="correocompras" value="<?php echo $this->form_encode_input($correocompras) . "\">" . $correocompras . ""; ?>
<?php } else { ?>
<span id="id_read_on_correocompras" class="sc-ui-readonly-correocompras css_correocompras_line" style="<?php echo $sStyleReadLab_correocompras; ?>"><?php echo $this->form_format_readonly("correocompras", $this->form_encode_input($this->correocompras)); ?></span><span id="id_read_off_correocompras" class="css_read_off_correocompras<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_correocompras; ?>">
 <input class="sc-js-input scFormObjectOdd css_correocompras_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_correocompras" type=text name="correocompras" value="<?php echo $this->form_encode_input($correocompras) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=45"; } ?> maxlength=50 alt="{enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >&nbsp;<?php if ($this->nmgp_opcao != "novo"){ ?><?php echo nmButtonOutput($this->arr_buttons, "bemail", "if (document.F1.correocompras.value != '') {window.open('mailto:' + document.F1.correocompras.value); }", "if (document.F1.correocompras.value != '') {window.open('mailto:' + document.F1.correocompras.value); }", "correocompras_mail", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
<?php } ?>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_correocompras_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_correocompras_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['lista_proveedor']))
   {
       $this->nm_new_label['lista_proveedor'] = "";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $lista_proveedor = $this->lista_proveedor;
   $sStyleHidden_lista_proveedor = '';
   if (isset($this->nmgp_cmp_hidden['lista_proveedor']) && $this->nmgp_cmp_hidden['lista_proveedor'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['lista_proveedor']);
       $sStyleHidden_lista_proveedor = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_lista_proveedor = 'display: none;';
   $sStyleReadInp_lista_proveedor = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['lista_proveedor']) && $this->nmgp_cmp_readonly['lista_proveedor'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['lista_proveedor']);
       $sStyleReadLab_lista_proveedor = '';
       $sStyleReadInp_lista_proveedor = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['lista_proveedor']) && $this->nmgp_cmp_hidden['lista_proveedor'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="lista_proveedor" value="<?php echo $this->form_encode_input($this->lista_proveedor) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php 
  if ($this->nmgp_opcao != "recarga") 
  {
      $this->lista_proveedor_1 = explode(";", trim($this->lista_proveedor));
  } 
  else
  {
      if (empty($this->lista_proveedor))
      {
          $this->lista_proveedor_1= array(); 
      } 
      else
      {
          $this->lista_proveedor_1= $this->lista_proveedor; 
          $this->lista_proveedor= ""; 
          foreach ($this->lista_proveedor_1 as $cada_lista_proveedor)
          {
             if (!empty($lista_proveedor))
             {
                 $this->lista_proveedor.= ";"; 
             } 
             $this->lista_proveedor.= $cada_lista_proveedor; 
          } 
      } 
  } 
?> 

    <TD class="scFormDataOdd css_lista_proveedor_line" id="hidden_field_data_lista_proveedor" style="<?php echo $sStyleHidden_lista_proveedor; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_lista_proveedor_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_lista_proveedor_label" style=""><span id="id_label_lista_proveedor"><?php echo $this->nm_new_label['lista_proveedor']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["lista_proveedor"]) &&  $this->nmgp_cmp_readonly["lista_proveedor"] == "on") { 

$lista_proveedor_look = "";
 if (in_array("1", $this->lista_proveedor_1))  { $lista_proveedor_look .= "Utiliza lista de precios en la OC<br />";} 
?>
<input type="hidden" name="lista_proveedor" value="<?php echo $this->form_encode_input($lista_proveedor) . "\">" . $lista_proveedor_look . ""; ?>
<?php } else { ?>

<?php

$lista_proveedor_look = "";
 if (in_array("1", $this->lista_proveedor_1))  { $lista_proveedor_look .= "Utiliza lista de precios en la OC<br />";} 
?>
<span id="id_read_on_lista_proveedor" class="css_lista_proveedor_line" style="<?php echo $sStyleReadLab_lista_proveedor; ?>"><?php echo $this->form_format_readonly("lista_proveedor", $this->form_encode_input($lista_proveedor_look)); ?></span><span id="id_read_off_lista_proveedor" class="css_read_off_lista_proveedor css_lista_proveedor_line" style="<?php echo $sStyleReadInp_lista_proveedor; ?>"><?php echo "<div id=\"idAjaxCheckbox_lista_proveedor\" style=\"display: inline-block\" class=\"css_lista_proveedor_line\">\r\n"; ?><TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_lista_proveedor_line"><?php $tempOptionId = "id-opt-lista_proveedor" . $sc_seq_vert . "-1"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-lista_proveedor sc-ui-checkbox-lista_proveedor" name="lista_proveedor[]" value="1"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_lista_proveedor'][] = '1'; ?>
<?php  if (in_array("1", $this->lista_proveedor_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">Utiliza lista de precios en la OC</label> </div>
</TD>
</TR></TABLE>
<?php echo "</div>\r\n"; ?></span><?php  }?>
<span style="display: inline-block"><?php echo nmButtonOutput($this->arr_buttons, "bfieldhelp", "nm_mostra_mens('lista_proveedor')", "nm_mostra_mens('lista_proveedor')", "", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
</span></td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_lista_proveedor_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_lista_proveedor_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_lista_proveedor_dumb = ('' == $sStyleHidden_lista_proveedor) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_lista_proveedor_dumb" style="<?php echo $sStyleHidden_lista_proveedor_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_14"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_14"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_14" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;">   <tr>


    <TD colspan="1" height="20" class="scFormBlock" style="text-align: center">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="center" valign="" class="scFormBlockFont"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf14\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_col . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;text-align: center; \" class=\"scFormBlockAlign\" align=\"center\">"; } ?>COMPRAS DE CONSUMO Y SERVICIO<?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "</td></tr></table>"; } ?></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['compras_consumo']))
    {
        $this->nm_new_label['compras_consumo'] = "Responsable";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $compras_consumo = $this->compras_consumo;
   $sStyleHidden_compras_consumo = '';
   if (isset($this->nmgp_cmp_hidden['compras_consumo']) && $this->nmgp_cmp_hidden['compras_consumo'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['compras_consumo']);
       $sStyleHidden_compras_consumo = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_compras_consumo = 'display: none;';
   $sStyleReadInp_compras_consumo = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['compras_consumo']) && $this->nmgp_cmp_readonly['compras_consumo'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['compras_consumo']);
       $sStyleReadLab_compras_consumo = '';
       $sStyleReadInp_compras_consumo = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['compras_consumo']) && $this->nmgp_cmp_hidden['compras_consumo'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="compras_consumo" value="<?php echo $this->form_encode_input($compras_consumo) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_compras_consumo_line" id="hidden_field_data_compras_consumo" style="<?php echo $sStyleHidden_compras_consumo; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_compras_consumo_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_compras_consumo_label" style=""><span id="id_label_compras_consumo"><?php echo $this->nm_new_label['compras_consumo']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["compras_consumo"]) &&  $this->nmgp_cmp_readonly["compras_consumo"] == "on") { 

 ?>
<input type="hidden" name="compras_consumo" value="<?php echo $this->form_encode_input($compras_consumo) . "\">" . $compras_consumo . ""; ?>
<?php } else { ?>

<?php
$aRecData['compras_consumo'] = $this->compras_consumo;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_compras_consumo']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_compras_consumo'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_compras_consumo']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_compras_consumo'] = array(); 
    }

   $old_value_actividad_economica = $this->actividad_economica;
   $old_value_departamento = $this->departamento;
   $old_value_municipio = $this->municipio;
   $old_value_vigencia_coti = $this->vigencia_coti;
   $old_value_vig_fact_credito = $this->vig_fact_credito;
   $old_value_propina = $this->propina;
   $old_value_nombrecompra = $this->nombrecompra;
   $old_value_compras_consumo = $this->compras_consumo;
   $old_value_anticipo_cree = $this->anticipo_cree;
   $old_value_codigoempresa = $this->codigoempresa;
   $this->nm_tira_formatacao();

   $this->nm_clear_val("compras_consumo");

   $unformatted_value_actividad_economica = $this->actividad_economica;
   $unformatted_value_departamento = $this->departamento;
   $unformatted_value_municipio = $this->municipio;
   $unformatted_value_vigencia_coti = $this->vigencia_coti;
   $unformatted_value_vig_fact_credito = $this->vig_fact_credito;
   $unformatted_value_propina = $this->propina;
   $unformatted_value_nombrecompra = $this->nombrecompra;
   $unformatted_value_compras_consumo = $this->compras_consumo;
   $unformatted_value_anticipo_cree = $this->anticipo_cree;
   $unformatted_value_codigoempresa = $this->codigoempresa;

   $traslado_sin_exi_val_str = "''";
   if (!empty($this->traslado_sin_exi))
   {
       if (is_array($this->traslado_sin_exi))
       {
           $Tmp_array = $this->traslado_sin_exi;
       }
       else
       {
           $Tmp_array = explode(";", $this->traslado_sin_exi);
       }
       $traslado_sin_exi_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $traslado_sin_exi_val_str)
          {
             $traslado_sin_exi_val_str .= ", ";
          }
          $traslado_sin_exi_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $precio_notadebito_prov_val_str = "";
   if (!empty($this->precio_notadebito_prov))
   {
       if (is_array($this->precio_notadebito_prov))
       {
           $Tmp_array = $this->precio_notadebito_prov;
       }
       else
       {
           $Tmp_array = explode(";", $this->precio_notadebito_prov);
       }
       $precio_notadebito_prov_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $precio_notadebito_prov_val_str)
          {
             $precio_notadebito_prov_val_str .= ", ";
          }
          $precio_notadebito_prov_val_str .= $Tmp_val_cmp;
       }
   }
   $parametro_devolucion_val_str = "''";
   if (!empty($this->parametro_devolucion))
   {
       if (is_array($this->parametro_devolucion))
       {
           $Tmp_array = $this->parametro_devolucion;
       }
       else
       {
           $Tmp_array = explode(",", $this->parametro_devolucion);
       }
       $parametro_devolucion_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $parametro_devolucion_val_str)
          {
             $parametro_devolucion_val_str .= ", ";
          }
          $parametro_devolucion_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $refe_art_val_str = "''";
   if (!empty($this->refe_art))
   {
       if (is_array($this->refe_art))
       {
           $Tmp_array = $this->refe_art;
       }
       else
       {
           $Tmp_array = explode(";", $this->refe_art);
       }
       $refe_art_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $refe_art_val_str)
          {
             $refe_art_val_str .= ", ";
          }
          $refe_art_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $lista_proveedor_val_str = "";
   if (!empty($this->lista_proveedor))
   {
       if (is_array($this->lista_proveedor))
       {
           $Tmp_array = $this->lista_proveedor;
       }
       else
       {
           $Tmp_array = explode(";", $this->lista_proveedor);
       }
       $lista_proveedor_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $lista_proveedor_val_str)
          {
             $lista_proveedor_val_str .= ", ";
          }
          $lista_proveedor_val_str .= $Tmp_val_cmp;
       }
   }
   $rentabilidad_con_impuestos_val_str = "";
   if (!empty($this->rentabilidad_con_impuestos))
   {
       if (is_array($this->rentabilidad_con_impuestos))
       {
           $Tmp_array = $this->rentabilidad_con_impuestos;
       }
       else
       {
           $Tmp_array = explode(";", $this->rentabilidad_con_impuestos);
       }
       $rentabilidad_con_impuestos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $rentabilidad_con_impuestos_val_str)
          {
             $rentabilidad_con_impuestos_val_str .= ", ";
          }
          $rentabilidad_con_impuestos_val_str .= $Tmp_val_cmp;
       }
   }
   $inv_precio_venta_unico_val_str = "";
   if (!empty($this->inv_precio_venta_unico))
   {
       if (is_array($this->inv_precio_venta_unico))
       {
           $Tmp_array = $this->inv_precio_venta_unico;
       }
       else
       {
           $Tmp_array = explode(";", $this->inv_precio_venta_unico);
       }
       $inv_precio_venta_unico_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $inv_precio_venta_unico_val_str)
          {
             $inv_precio_venta_unico_val_str .= ", ";
          }
          $inv_precio_venta_unico_val_str .= $Tmp_val_cmp;
       }
   }
   $sol_bodegasal_val_str = "";
   if (!empty($this->sol_bodegasal))
   {
       if (is_array($this->sol_bodegasal))
       {
           $Tmp_array = $this->sol_bodegasal;
       }
       else
       {
           $Tmp_array = explode(";", $this->sol_bodegasal);
       }
       $sol_bodegasal_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $sol_bodegasal_val_str)
          {
             $sol_bodegasal_val_str .= ", ";
          }
          $sol_bodegasal_val_str .= $Tmp_val_cmp;
       }
   }
   $firma_salida_val_str = "";
   if (!empty($this->firma_salida))
   {
       if (is_array($this->firma_salida))
       {
           $Tmp_array = $this->firma_salida;
       }
       else
       {
           $Tmp_array = explode(";", $this->firma_salida);
       }
       $firma_salida_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $firma_salida_val_str)
          {
             $firma_salida_val_str .= ", ";
          }
          $firma_salida_val_str .= $Tmp_val_cmp;
       }
   }
   $cont_manual_val_str = "";
   if (!empty($this->cont_manual))
   {
       if (is_array($this->cont_manual))
       {
           $Tmp_array = $this->cont_manual;
       }
       else
       {
           $Tmp_array = explode(";", $this->cont_manual);
       }
       $cont_manual_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $cont_manual_val_str)
          {
             $cont_manual_val_str .= ", ";
          }
          $cont_manual_val_str .= $Tmp_val_cmp;
       }
   }
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT id_t, primer_nombre + ' ' + segundo_nombre + ' ' + primer_apellido + ' ' + segundo_apellido FROM empleados WHERE id_t = " . substr($this->Db->qstr($this->compras_consumo), 1, -1) . " ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_apellido";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT id_t, concat(primer_nombre,' ', segundo_nombre,' ', primer_apellido,' ', segundo_apellido) FROM empleados WHERE id_t = " . substr($this->Db->qstr($this->compras_consumo), 1, -1) . " ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_apellido";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT id_t, primer_nombre&' '&segundo_nombre&' '&primer_apellido&' '&segundo_apellido FROM empleados WHERE id_t = " . substr($this->Db->qstr($this->compras_consumo), 1, -1) . " ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_apellido";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT id_t, primer_nombre||' '||segundo_nombre||' '||primer_apellido||' '||segundo_apellido FROM empleados WHERE id_t = " . substr($this->Db->qstr($this->compras_consumo), 1, -1) . " ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_apellido";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT id_t, primer_nombre + ' ' + segundo_nombre + ' ' + primer_apellido + ' ' + segundo_apellido FROM empleados WHERE id_t = " . substr($this->Db->qstr($this->compras_consumo), 1, -1) . " ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_apellido";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT id_t, primer_nombre||' '||segundo_nombre||' '||primer_apellido||' '||segundo_apellido FROM empleados WHERE id_t = " . substr($this->Db->qstr($this->compras_consumo), 1, -1) . " ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_apellido";
   }
   else
   {
       $nm_comando = "SELECT id_t, primer_nombre||' '||segundo_nombre||' '||primer_apellido||' '||segundo_apellido FROM empleados WHERE id_t = " . substr($this->Db->qstr($this->compras_consumo), 1, -1) . " ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_apellido";
   }

   $this->actividad_economica = $old_value_actividad_economica;
   $this->departamento = $old_value_departamento;
   $this->municipio = $old_value_municipio;
   $this->vigencia_coti = $old_value_vigencia_coti;
   $this->vig_fact_credito = $old_value_vig_fact_credito;
   $this->propina = $old_value_propina;
   $this->nombrecompra = $old_value_nombrecompra;
   $this->compras_consumo = $old_value_compras_consumo;
   $this->anticipo_cree = $old_value_anticipo_cree;
   $this->codigoempresa = $old_value_codigoempresa;

   if ('' != $this->compras_consumo && '' != $this->compras_consumo && '' != $this->compras_consumo && '' != $this->compras_consumo && '' != $this->compras_consumo && '' != $this->compras_consumo && '' != $this->compras_consumo)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_compras_consumo'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_compras_consumo])) ? $aLookup[0][$unformatted_value_compras_consumo] : $this->compras_consumo;
$compras_consumo_look = (isset($aLookup[0][$unformatted_value_compras_consumo])) ? $aLookup[0][$unformatted_value_compras_consumo] : $this->compras_consumo;
?>
<span id="id_read_on_compras_consumo" class="sc-ui-readonly-compras_consumo css_compras_consumo_line" style="<?php echo $sStyleReadLab_compras_consumo; ?>"><?php echo $this->form_format_readonly("compras_consumo", str_replace("<", "&lt;", $compras_consumo_look)); ?></span><span id="id_read_off_compras_consumo" class="css_read_off_compras_consumo<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_compras_consumo; ?>">
 <input class="sc-js-input scFormObjectOdd css_compras_consumo_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="display: none;" id="id_sc_field_compras_consumo" type=text name="compras_consumo" value="<?php echo $this->form_encode_input($compras_consumo) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=50"; } ?> style="display: none" alt="{datatype: 'integer', maxLength: 45, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['compras_consumo']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['compras_consumo']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['compras_consumo']['format_neg'] ? "'suffix'" : "'prefix'") ?>, enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php
$aRecData['compras_consumo'] = $this->compras_consumo;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_compras_consumo']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_compras_consumo'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_compras_consumo']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_compras_consumo'] = array(); 
    }

   $old_value_actividad_economica = $this->actividad_economica;
   $old_value_departamento = $this->departamento;
   $old_value_municipio = $this->municipio;
   $old_value_vigencia_coti = $this->vigencia_coti;
   $old_value_vig_fact_credito = $this->vig_fact_credito;
   $old_value_propina = $this->propina;
   $old_value_nombrecompra = $this->nombrecompra;
   $old_value_compras_consumo = $this->compras_consumo;
   $old_value_anticipo_cree = $this->anticipo_cree;
   $old_value_codigoempresa = $this->codigoempresa;
   $this->nm_tira_formatacao();

   $this->nm_clear_val("compras_consumo");

   $unformatted_value_actividad_economica = $this->actividad_economica;
   $unformatted_value_departamento = $this->departamento;
   $unformatted_value_municipio = $this->municipio;
   $unformatted_value_vigencia_coti = $this->vigencia_coti;
   $unformatted_value_vig_fact_credito = $this->vig_fact_credito;
   $unformatted_value_propina = $this->propina;
   $unformatted_value_nombrecompra = $this->nombrecompra;
   $unformatted_value_compras_consumo = $this->compras_consumo;
   $unformatted_value_anticipo_cree = $this->anticipo_cree;
   $unformatted_value_codigoempresa = $this->codigoempresa;

   $traslado_sin_exi_val_str = "''";
   if (!empty($this->traslado_sin_exi))
   {
       if (is_array($this->traslado_sin_exi))
       {
           $Tmp_array = $this->traslado_sin_exi;
       }
       else
       {
           $Tmp_array = explode(";", $this->traslado_sin_exi);
       }
       $traslado_sin_exi_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $traslado_sin_exi_val_str)
          {
             $traslado_sin_exi_val_str .= ", ";
          }
          $traslado_sin_exi_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $precio_notadebito_prov_val_str = "";
   if (!empty($this->precio_notadebito_prov))
   {
       if (is_array($this->precio_notadebito_prov))
       {
           $Tmp_array = $this->precio_notadebito_prov;
       }
       else
       {
           $Tmp_array = explode(";", $this->precio_notadebito_prov);
       }
       $precio_notadebito_prov_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $precio_notadebito_prov_val_str)
          {
             $precio_notadebito_prov_val_str .= ", ";
          }
          $precio_notadebito_prov_val_str .= $Tmp_val_cmp;
       }
   }
   $parametro_devolucion_val_str = "''";
   if (!empty($this->parametro_devolucion))
   {
       if (is_array($this->parametro_devolucion))
       {
           $Tmp_array = $this->parametro_devolucion;
       }
       else
       {
           $Tmp_array = explode(",", $this->parametro_devolucion);
       }
       $parametro_devolucion_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $parametro_devolucion_val_str)
          {
             $parametro_devolucion_val_str .= ", ";
          }
          $parametro_devolucion_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $refe_art_val_str = "''";
   if (!empty($this->refe_art))
   {
       if (is_array($this->refe_art))
       {
           $Tmp_array = $this->refe_art;
       }
       else
       {
           $Tmp_array = explode(";", $this->refe_art);
       }
       $refe_art_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $refe_art_val_str)
          {
             $refe_art_val_str .= ", ";
          }
          $refe_art_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $lista_proveedor_val_str = "";
   if (!empty($this->lista_proveedor))
   {
       if (is_array($this->lista_proveedor))
       {
           $Tmp_array = $this->lista_proveedor;
       }
       else
       {
           $Tmp_array = explode(";", $this->lista_proveedor);
       }
       $lista_proveedor_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $lista_proveedor_val_str)
          {
             $lista_proveedor_val_str .= ", ";
          }
          $lista_proveedor_val_str .= $Tmp_val_cmp;
       }
   }
   $rentabilidad_con_impuestos_val_str = "";
   if (!empty($this->rentabilidad_con_impuestos))
   {
       if (is_array($this->rentabilidad_con_impuestos))
       {
           $Tmp_array = $this->rentabilidad_con_impuestos;
       }
       else
       {
           $Tmp_array = explode(";", $this->rentabilidad_con_impuestos);
       }
       $rentabilidad_con_impuestos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $rentabilidad_con_impuestos_val_str)
          {
             $rentabilidad_con_impuestos_val_str .= ", ";
          }
          $rentabilidad_con_impuestos_val_str .= $Tmp_val_cmp;
       }
   }
   $inv_precio_venta_unico_val_str = "";
   if (!empty($this->inv_precio_venta_unico))
   {
       if (is_array($this->inv_precio_venta_unico))
       {
           $Tmp_array = $this->inv_precio_venta_unico;
       }
       else
       {
           $Tmp_array = explode(";", $this->inv_precio_venta_unico);
       }
       $inv_precio_venta_unico_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $inv_precio_venta_unico_val_str)
          {
             $inv_precio_venta_unico_val_str .= ", ";
          }
          $inv_precio_venta_unico_val_str .= $Tmp_val_cmp;
       }
   }
   $sol_bodegasal_val_str = "";
   if (!empty($this->sol_bodegasal))
   {
       if (is_array($this->sol_bodegasal))
       {
           $Tmp_array = $this->sol_bodegasal;
       }
       else
       {
           $Tmp_array = explode(";", $this->sol_bodegasal);
       }
       $sol_bodegasal_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $sol_bodegasal_val_str)
          {
             $sol_bodegasal_val_str .= ", ";
          }
          $sol_bodegasal_val_str .= $Tmp_val_cmp;
       }
   }
   $firma_salida_val_str = "";
   if (!empty($this->firma_salida))
   {
       if (is_array($this->firma_salida))
       {
           $Tmp_array = $this->firma_salida;
       }
       else
       {
           $Tmp_array = explode(";", $this->firma_salida);
       }
       $firma_salida_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $firma_salida_val_str)
          {
             $firma_salida_val_str .= ", ";
          }
          $firma_salida_val_str .= $Tmp_val_cmp;
       }
   }
   $cont_manual_val_str = "";
   if (!empty($this->cont_manual))
   {
       if (is_array($this->cont_manual))
       {
           $Tmp_array = $this->cont_manual;
       }
       else
       {
           $Tmp_array = explode(";", $this->cont_manual);
       }
       $cont_manual_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $cont_manual_val_str)
          {
             $cont_manual_val_str .= ", ";
          }
          $cont_manual_val_str .= $Tmp_val_cmp;
       }
   }
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT id_t, primer_nombre + ' ' + segundo_nombre + ' ' + primer_apellido + ' ' + segundo_apellido FROM empleados WHERE id_t = " . substr($this->Db->qstr($this->compras_consumo), 1, -1) . " ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_apellido";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT id_t, concat(primer_nombre,' ', segundo_nombre,' ', primer_apellido,' ', segundo_apellido) FROM empleados WHERE id_t = " . substr($this->Db->qstr($this->compras_consumo), 1, -1) . " ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_apellido";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT id_t, primer_nombre&' '&segundo_nombre&' '&primer_apellido&' '&segundo_apellido FROM empleados WHERE id_t = " . substr($this->Db->qstr($this->compras_consumo), 1, -1) . " ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_apellido";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT id_t, primer_nombre||' '||segundo_nombre||' '||primer_apellido||' '||segundo_apellido FROM empleados WHERE id_t = " . substr($this->Db->qstr($this->compras_consumo), 1, -1) . " ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_apellido";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT id_t, primer_nombre + ' ' + segundo_nombre + ' ' + primer_apellido + ' ' + segundo_apellido FROM empleados WHERE id_t = " . substr($this->Db->qstr($this->compras_consumo), 1, -1) . " ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_apellido";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT id_t, primer_nombre||' '||segundo_nombre||' '||primer_apellido||' '||segundo_apellido FROM empleados WHERE id_t = " . substr($this->Db->qstr($this->compras_consumo), 1, -1) . " ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_apellido";
   }
   else
   {
       $nm_comando = "SELECT id_t, primer_nombre||' '||segundo_nombre||' '||primer_apellido||' '||segundo_apellido FROM empleados WHERE id_t = " . substr($this->Db->qstr($this->compras_consumo), 1, -1) . " ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_apellido";
   }

   $this->actividad_economica = $old_value_actividad_economica;
   $this->departamento = $old_value_departamento;
   $this->municipio = $old_value_municipio;
   $this->vigencia_coti = $old_value_vigencia_coti;
   $this->vig_fact_credito = $old_value_vig_fact_credito;
   $this->propina = $old_value_propina;
   $this->nombrecompra = $old_value_nombrecompra;
   $this->compras_consumo = $old_value_compras_consumo;
   $this->anticipo_cree = $old_value_anticipo_cree;
   $this->codigoempresa = $old_value_codigoempresa;

   if ('' != $this->compras_consumo && '' != $this->compras_consumo && '' != $this->compras_consumo && '' != $this->compras_consumo && '' != $this->compras_consumo && '' != $this->compras_consumo && '' != $this->compras_consumo)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_compras_consumo'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_compras_consumo])) ? $aLookup[0][$unformatted_value_compras_consumo] : '';
$compras_consumo_look = (isset($aLookup[0][$unformatted_value_compras_consumo])) ? $aLookup[0][$unformatted_value_compras_consumo] : '';
?>
<input type="text" id="id_ac_compras_consumo" name="compras_consumo_autocomp" class="scFormObjectOdd sc-ui-autocomp-compras_consumo css_compras_consumo_obj<?php echo $this->classes_100perc_fields['input'] ?>" size="30" value="<?php echo $sAutocompValue; ?>" alt="{datatype: 'integer', maxLength: 45, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['compras_consumo']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['compras_consumo']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['compras_consumo']['format_neg'] ? "'suffix'" : "'prefix'") ?>, enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}"  /></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_compras_consumo_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_compras_consumo_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['correcomprasconsumo']))
    {
        $this->nm_new_label['correcomprasconsumo'] = "E-mail";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $correcomprasconsumo = $this->correcomprasconsumo;
   $sStyleHidden_correcomprasconsumo = '';
   if (isset($this->nmgp_cmp_hidden['correcomprasconsumo']) && $this->nmgp_cmp_hidden['correcomprasconsumo'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['correcomprasconsumo']);
       $sStyleHidden_correcomprasconsumo = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_correcomprasconsumo = 'display: none;';
   $sStyleReadInp_correcomprasconsumo = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['correcomprasconsumo']) && $this->nmgp_cmp_readonly['correcomprasconsumo'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['correcomprasconsumo']);
       $sStyleReadLab_correcomprasconsumo = '';
       $sStyleReadInp_correcomprasconsumo = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['correcomprasconsumo']) && $this->nmgp_cmp_hidden['correcomprasconsumo'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="correcomprasconsumo" value="<?php echo $this->form_encode_input($correcomprasconsumo) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_correcomprasconsumo_line" id="hidden_field_data_correcomprasconsumo" style="<?php echo $sStyleHidden_correcomprasconsumo; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_correcomprasconsumo_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_correcomprasconsumo_label" style=""><span id="id_label_correcomprasconsumo"><?php echo $this->nm_new_label['correcomprasconsumo']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["correcomprasconsumo"]) &&  $this->nmgp_cmp_readonly["correcomprasconsumo"] == "on") { 

 ?>
<input type="hidden" name="correcomprasconsumo" value="<?php echo $this->form_encode_input($correcomprasconsumo) . "\">" . $correcomprasconsumo . ""; ?>
<?php } else { ?>
<span id="id_read_on_correcomprasconsumo" class="sc-ui-readonly-correcomprasconsumo css_correcomprasconsumo_line" style="<?php echo $sStyleReadLab_correcomprasconsumo; ?>"><?php echo $this->form_format_readonly("correcomprasconsumo", $this->form_encode_input($this->correcomprasconsumo)); ?></span><span id="id_read_off_correcomprasconsumo" class="css_read_off_correcomprasconsumo<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_correcomprasconsumo; ?>">
 <input class="sc-js-input scFormObjectOdd css_correcomprasconsumo_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_correcomprasconsumo" type=text name="correcomprasconsumo" value="<?php echo $this->form_encode_input($correcomprasconsumo) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=50"; } ?> maxlength=50 alt="{enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >&nbsp;<?php if ($this->nmgp_opcao != "novo"){ ?><?php echo nmButtonOutput($this->arr_buttons, "bemail", "if (document.F1.correcomprasconsumo.value != '') {window.open('mailto:' + document.F1.correcomprasconsumo.value); }", "if (document.F1.correcomprasconsumo.value != '') {window.open('mailto:' + document.F1.correcomprasconsumo.value); }", "correcomprasconsumo_mail", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
<?php } ?>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_correcomprasconsumo_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_correcomprasconsumo_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_correcomprasconsumo_dumb = ('' == $sStyleHidden_correcomprasconsumo) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_correcomprasconsumo_dumb" style="<?php echo $sStyleHidden_correcomprasconsumo_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_15"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_15"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_15" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;">   <tr>


    <TD colspan="1" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf15\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_col . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;\" class=\"scFormBlockAlign\">"; } ?>IMPUESTO CREE<?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "</td></tr></table>"; } ?></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['anticipo_cree']))
    {
        $this->nm_new_label['anticipo_cree'] = "Cuenta Anticipo Renta";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $anticipo_cree = $this->anticipo_cree;
   $sStyleHidden_anticipo_cree = '';
   if (isset($this->nmgp_cmp_hidden['anticipo_cree']) && $this->nmgp_cmp_hidden['anticipo_cree'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['anticipo_cree']);
       $sStyleHidden_anticipo_cree = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_anticipo_cree = 'display: none;';
   $sStyleReadInp_anticipo_cree = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['anticipo_cree']) && $this->nmgp_cmp_readonly['anticipo_cree'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['anticipo_cree']);
       $sStyleReadLab_anticipo_cree = '';
       $sStyleReadInp_anticipo_cree = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['anticipo_cree']) && $this->nmgp_cmp_hidden['anticipo_cree'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="anticipo_cree" value="<?php echo $this->form_encode_input($anticipo_cree) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_anticipo_cree_line" id="hidden_field_data_anticipo_cree" style="<?php echo $sStyleHidden_anticipo_cree; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_anticipo_cree_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_anticipo_cree_label" style=""><span id="id_label_anticipo_cree"><?php echo $this->nm_new_label['anticipo_cree']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["anticipo_cree"]) &&  $this->nmgp_cmp_readonly["anticipo_cree"] == "on") { 

 ?>
<input type="hidden" name="anticipo_cree" value="<?php echo $this->form_encode_input($anticipo_cree) . "\">" . $anticipo_cree . ""; ?>
<?php } else { ?>
<span id="id_read_on_anticipo_cree" class="sc-ui-readonly-anticipo_cree css_anticipo_cree_line" style="<?php echo $sStyleReadLab_anticipo_cree; ?>"><?php echo $this->form_format_readonly("anticipo_cree", $this->form_encode_input($this->anticipo_cree)); ?></span><span id="id_read_off_anticipo_cree" class="css_read_off_anticipo_cree<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_anticipo_cree; ?>">
 <input class="sc-js-input scFormObjectOdd css_anticipo_cree_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_anticipo_cree" type=text name="anticipo_cree" value="<?php echo $this->form_encode_input($anticipo_cree) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'integer', maxLength: 11, thousandsSep: '', thousandsFormat: <?php echo $this->field_config['anticipo_cree']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['anticipo_cree']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php
   $Sc_iframe_master = ($this->Embutida_call) ? 'nmgp_iframe_ret*scinnmsc_iframe_liga_form_empresa_mob*scout' : '';
   if (isset($this->Ini->sc_lig_md5["grid_puc"]) && $this->Ini->sc_lig_md5["grid_puc"] == "S") {
       $Parms_Lig  = "nmgp_url_saida*scin*scoutnmgp_parms_ret*scinF1,anticipo_cree,cuenta*scoutnm_evt_ret_busca*scin*scout" . $Sc_iframe_master;
       $Md5_Lig    = "@SC_par@" . $this->form_encode_input($this->Ini->sc_page) . "@SC_par@form_empresa_mob@SC_par@" . md5($Parms_Lig);
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lig_Md5'][md5($Parms_Lig)] = $Parms_Lig;
   } else {
       $Md5_Lig  = "nmgp_url_saida*scin*scoutnmgp_parms_ret*scinF1,anticipo_cree,cuenta*scoutnm_evt_ret_busca*scin*scout" . $Sc_iframe_master;
   }
?>

<?php if (!$this->Ini->Export_img_zip) { ?><?php echo nmButtonOutput($this->arr_buttons, "bform_captura", "nm_submit_cap('" . $this->Ini->link_grid_puc_cons_psq. "', '" . $Md5_Lig . "')", "nm_submit_cap('" . $this->Ini->link_grid_puc_cons_psq. "', '" . $Md5_Lig . "')", "cap_anticipo_cree", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
<?php } ?>
<?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_anticipo_cree_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_anticipo_cree_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>
<?php
           if ('novo' != $this->nmgp_opcao && !isset($this->nmgp_cmp_readonly['codigoempresa']))
           {
               $this->nmgp_cmp_readonly['codigoempresa'] = 'on';
           }
?>


   <?php
   if (!isset($this->nm_new_label['retencion_cree']))
   {
       $this->nm_new_label['retencion_cree'] = "Cuenta Retención Renta";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $retencion_cree = $this->retencion_cree;
   $sStyleHidden_retencion_cree = '';
   if (isset($this->nmgp_cmp_hidden['retencion_cree']) && $this->nmgp_cmp_hidden['retencion_cree'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['retencion_cree']);
       $sStyleHidden_retencion_cree = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_retencion_cree = 'display: none;';
   $sStyleReadInp_retencion_cree = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['retencion_cree']) && $this->nmgp_cmp_readonly['retencion_cree'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['retencion_cree']);
       $sStyleReadLab_retencion_cree = '';
       $sStyleReadInp_retencion_cree = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['retencion_cree']) && $this->nmgp_cmp_hidden['retencion_cree'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="retencion_cree" value="<?php echo $this->form_encode_input($this->retencion_cree) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_retencion_cree_line" id="hidden_field_data_retencion_cree" style="<?php echo $sStyleHidden_retencion_cree; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_retencion_cree_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_retencion_cree_label" style=""><span id="id_label_retencion_cree"><?php echo $this->nm_new_label['retencion_cree']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["retencion_cree"]) &&  $this->nmgp_cmp_readonly["retencion_cree"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_retencion_cree']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_retencion_cree'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_retencion_cree']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_retencion_cree'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_retencion_cree']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_retencion_cree'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_retencion_cree']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_retencion_cree'] = array(); 
    }

   $old_value_actividad_economica = $this->actividad_economica;
   $old_value_departamento = $this->departamento;
   $old_value_municipio = $this->municipio;
   $old_value_vigencia_coti = $this->vigencia_coti;
   $old_value_vig_fact_credito = $this->vig_fact_credito;
   $old_value_propina = $this->propina;
   $old_value_nombrecompra = $this->nombrecompra;
   $old_value_compras_consumo = $this->compras_consumo;
   $old_value_anticipo_cree = $this->anticipo_cree;
   $old_value_codigoempresa = $this->codigoempresa;
   $this->nm_tira_formatacao();


   $unformatted_value_actividad_economica = $this->actividad_economica;
   $unformatted_value_departamento = $this->departamento;
   $unformatted_value_municipio = $this->municipio;
   $unformatted_value_vigencia_coti = $this->vigencia_coti;
   $unformatted_value_vig_fact_credito = $this->vig_fact_credito;
   $unformatted_value_propina = $this->propina;
   $unformatted_value_nombrecompra = $this->nombrecompra;
   $unformatted_value_compras_consumo = $this->compras_consumo;
   $unformatted_value_anticipo_cree = $this->anticipo_cree;
   $unformatted_value_codigoempresa = $this->codigoempresa;

   $nm_comando = "SELECT id, concat(descripcion,' ', porcentaje,' - ',(select cuenta from puc where id_puc=cta_contable))  FROM tipo_retenciones  ORDER BY descripcion, porcentaje, cta_contable";

   $this->actividad_economica = $old_value_actividad_economica;
   $this->departamento = $old_value_departamento;
   $this->municipio = $old_value_municipio;
   $this->vigencia_coti = $old_value_vigencia_coti;
   $this->vig_fact_credito = $old_value_vig_fact_credito;
   $this->propina = $old_value_propina;
   $this->nombrecompra = $old_value_nombrecompra;
   $this->compras_consumo = $old_value_compras_consumo;
   $this->anticipo_cree = $old_value_anticipo_cree;
   $this->codigoempresa = $old_value_codigoempresa;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_retencion_cree'][] = $rs->fields[0];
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
   $retencion_cree_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->retencion_cree_1))
          {
              foreach ($this->retencion_cree_1 as $tmp_retencion_cree)
              {
                  if (trim($tmp_retencion_cree) === trim($cadaselect[1])) { $retencion_cree_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->retencion_cree) === trim($cadaselect[1])) { $retencion_cree_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="retencion_cree" value="<?php echo $this->form_encode_input($retencion_cree) . "\">" . $retencion_cree_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_retencion_cree();
   $x = 0 ; 
   $retencion_cree_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->retencion_cree_1))
          {
              foreach ($this->retencion_cree_1 as $tmp_retencion_cree)
              {
                  if (trim($tmp_retencion_cree) === trim($cadaselect[1])) { $retencion_cree_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->retencion_cree) === trim($cadaselect[1])) { $retencion_cree_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($retencion_cree_look))
          {
              $retencion_cree_look = $this->retencion_cree;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_retencion_cree\" class=\"css_retencion_cree_line\" style=\"" .  $sStyleReadLab_retencion_cree . "\">" . $this->form_format_readonly("retencion_cree", $this->form_encode_input($retencion_cree_look)) . "</span><span id=\"id_read_off_retencion_cree\" class=\"css_read_off_retencion_cree" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_retencion_cree . "\">";
   echo " <span id=\"idAjaxSelect_retencion_cree\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_retencion_cree_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_retencion_cree\" name=\"retencion_cree\" size=\"1\" alt=\"{type: 'select', enterTab: false}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_retencion_cree'][] = ''; 
   echo "  <option value=\"\">" . str_replace("<", "&lt;"," ") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->retencion_cree) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->retencion_cree)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_retencion_cree_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_retencion_cree_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['codigoempresa']))
    {
        $this->nm_new_label['codigoempresa'] = "Codigo";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $codigoempresa = $this->codigoempresa;
   if (!isset($this->nmgp_cmp_hidden['codigoempresa']))
   {
       $this->nmgp_cmp_hidden['codigoempresa'] = 'off';
   }
   $sStyleHidden_codigoempresa = '';
   if (isset($this->nmgp_cmp_hidden['codigoempresa']) && $this->nmgp_cmp_hidden['codigoempresa'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['codigoempresa']);
       $sStyleHidden_codigoempresa = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_codigoempresa = 'display: none;';
   $sStyleReadInp_codigoempresa = '';
   if (/*($this->nmgp_opcao != "novo" && $this->nmgp_opc_ant != "incluir") || */(isset($this->nmgp_cmp_readonly["codigoempresa"]) &&  $this->nmgp_cmp_readonly["codigoempresa"] == "on"))
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['codigoempresa']);
       $sStyleReadLab_codigoempresa = '';
       $sStyleReadInp_codigoempresa = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['codigoempresa']) && $this->nmgp_cmp_hidden['codigoempresa'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="codigoempresa" value="<?php echo $this->form_encode_input($codigoempresa) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php if ((isset($this->Embutida_form) && $this->Embutida_form) || ($this->nmgp_opcao != "novo" && $this->nmgp_opc_ant != "incluir")) { ?>

    <TD class="scFormDataOdd css_codigoempresa_line" id="hidden_field_data_codigoempresa" style="<?php echo $sStyleHidden_codigoempresa; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_codigoempresa_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_codigoempresa_label" style=""><span id="id_label_codigoempresa"><?php echo $this->nm_new_label['codigoempresa']; ?></span></span><br><span id="id_read_on_codigoempresa" class="css_codigoempresa_line" style="<?php echo $sStyleReadLab_codigoempresa; ?>"><?php echo $this->form_format_readonly("codigoempresa", $this->form_encode_input($this->codigoempresa)); ?></span><span id="id_read_off_codigoempresa" class="css_read_off_codigoempresa" style="<?php echo $sStyleReadInp_codigoempresa; ?>"><input type="hidden" name="codigoempresa" value="<?php echo $this->form_encode_input($codigoempresa) . "\">"?><span id="id_ajax_label_codigoempresa"><?php echo nl2br($codigoempresa); ?></span>
</span></span></td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_codigoempresa_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_codigoempresa_text"></span></td></tr></table></td></tr></table> </TD>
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






<?php $sStyleHidden_codigoempresa_dumb = ('' == $sStyleHidden_codigoempresa) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_codigoempresa_dumb" style="<?php echo $sStyleHidden_codigoempresa_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_16"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_16"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_16" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;">   <tr>


    <TD colspan="1" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf16\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_col . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;\" class=\"scFormBlockAlign\">"; } ?>RESPONSABLES CAUSACION<?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "</td></tr></table>"; } ?></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['resp_causacion1']))
   {
       $this->nm_new_label['resp_causacion1'] = "Resp Causación 1";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $resp_causacion1 = $this->resp_causacion1;
   $sStyleHidden_resp_causacion1 = '';
   if (isset($this->nmgp_cmp_hidden['resp_causacion1']) && $this->nmgp_cmp_hidden['resp_causacion1'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['resp_causacion1']);
       $sStyleHidden_resp_causacion1 = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_resp_causacion1 = 'display: none;';
   $sStyleReadInp_resp_causacion1 = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['resp_causacion1']) && $this->nmgp_cmp_readonly['resp_causacion1'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['resp_causacion1']);
       $sStyleReadLab_resp_causacion1 = '';
       $sStyleReadInp_resp_causacion1 = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['resp_causacion1']) && $this->nmgp_cmp_hidden['resp_causacion1'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="resp_causacion1" value="<?php echo $this->form_encode_input($this->resp_causacion1) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_resp_causacion1_line" id="hidden_field_data_resp_causacion1" style="<?php echo $sStyleHidden_resp_causacion1; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_resp_causacion1_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_resp_causacion1_label" style=""><span id="id_label_resp_causacion1"><?php echo $this->nm_new_label['resp_causacion1']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["resp_causacion1"]) &&  $this->nmgp_cmp_readonly["resp_causacion1"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_resp_causacion1']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_resp_causacion1'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_resp_causacion1']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_resp_causacion1'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_resp_causacion1']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_resp_causacion1'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_resp_causacion1']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_resp_causacion1'] = array(); 
    }

   $old_value_actividad_economica = $this->actividad_economica;
   $old_value_departamento = $this->departamento;
   $old_value_municipio = $this->municipio;
   $old_value_vigencia_coti = $this->vigencia_coti;
   $old_value_vig_fact_credito = $this->vig_fact_credito;
   $old_value_propina = $this->propina;
   $old_value_nombrecompra = $this->nombrecompra;
   $old_value_compras_consumo = $this->compras_consumo;
   $old_value_anticipo_cree = $this->anticipo_cree;
   $old_value_codigoempresa = $this->codigoempresa;
   $this->nm_tira_formatacao();


   $unformatted_value_actividad_economica = $this->actividad_economica;
   $unformatted_value_departamento = $this->departamento;
   $unformatted_value_municipio = $this->municipio;
   $unformatted_value_vigencia_coti = $this->vigencia_coti;
   $unformatted_value_vig_fact_credito = $this->vig_fact_credito;
   $unformatted_value_propina = $this->propina;
   $unformatted_value_nombrecompra = $this->nombrecompra;
   $unformatted_value_compras_consumo = $this->compras_consumo;
   $unformatted_value_anticipo_cree = $this->anticipo_cree;
   $unformatted_value_codigoempresa = $this->codigoempresa;

   $nm_comando = "SELECT  	s.login, 	(SELECT CONCAT(p.primer_nombre,' ', p.segundo_nombre, ' ', p.primer_apellido, ' ',p.segundo_apellido) FROM empleados p WHERE p.id_t = s.name) AS emp FROM sec_users s WHERE s.priv_admin != 'Y' ORDER BY s.login";

   $this->actividad_economica = $old_value_actividad_economica;
   $this->departamento = $old_value_departamento;
   $this->municipio = $old_value_municipio;
   $this->vigencia_coti = $old_value_vigencia_coti;
   $this->vig_fact_credito = $old_value_vig_fact_credito;
   $this->propina = $old_value_propina;
   $this->nombrecompra = $old_value_nombrecompra;
   $this->compras_consumo = $old_value_compras_consumo;
   $this->anticipo_cree = $old_value_anticipo_cree;
   $this->codigoempresa = $old_value_codigoempresa;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_resp_causacion1'][] = $rs->fields[0];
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
   $resp_causacion1_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->resp_causacion1_1))
          {
              foreach ($this->resp_causacion1_1 as $tmp_resp_causacion1)
              {
                  if (trim($tmp_resp_causacion1) === trim($cadaselect[1])) { $resp_causacion1_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->resp_causacion1) === trim($cadaselect[1])) { $resp_causacion1_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="resp_causacion1" value="<?php echo $this->form_encode_input($resp_causacion1) . "\">" . $resp_causacion1_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_resp_causacion1();
   $x = 0 ; 
   $resp_causacion1_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->resp_causacion1_1))
          {
              foreach ($this->resp_causacion1_1 as $tmp_resp_causacion1)
              {
                  if (trim($tmp_resp_causacion1) === trim($cadaselect[1])) { $resp_causacion1_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->resp_causacion1) === trim($cadaselect[1])) { $resp_causacion1_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($resp_causacion1_look))
          {
              $resp_causacion1_look = $this->resp_causacion1;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_resp_causacion1\" class=\"css_resp_causacion1_line\" style=\"" .  $sStyleReadLab_resp_causacion1 . "\">" . $this->form_format_readonly("resp_causacion1", $this->form_encode_input($resp_causacion1_look)) . "</span><span id=\"id_read_off_resp_causacion1\" class=\"css_read_off_resp_causacion1" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_resp_causacion1 . "\">";
   echo " <span id=\"idAjaxSelect_resp_causacion1\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_resp_causacion1_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_resp_causacion1\" name=\"resp_causacion1\" size=\"1\" alt=\"{type: 'select', enterTab: false}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_resp_causacion1'][] = ''; 
   echo "  <option value=\"\">" . str_replace("<", "&lt;"," ") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->resp_causacion1) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->resp_causacion1)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_resp_causacion1_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_resp_causacion1_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['resp_causacion2']))
   {
       $this->nm_new_label['resp_causacion2'] = "Resp Causación 2";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $resp_causacion2 = $this->resp_causacion2;
   $sStyleHidden_resp_causacion2 = '';
   if (isset($this->nmgp_cmp_hidden['resp_causacion2']) && $this->nmgp_cmp_hidden['resp_causacion2'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['resp_causacion2']);
       $sStyleHidden_resp_causacion2 = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_resp_causacion2 = 'display: none;';
   $sStyleReadInp_resp_causacion2 = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['resp_causacion2']) && $this->nmgp_cmp_readonly['resp_causacion2'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['resp_causacion2']);
       $sStyleReadLab_resp_causacion2 = '';
       $sStyleReadInp_resp_causacion2 = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['resp_causacion2']) && $this->nmgp_cmp_hidden['resp_causacion2'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="resp_causacion2" value="<?php echo $this->form_encode_input($this->resp_causacion2) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_resp_causacion2_line" id="hidden_field_data_resp_causacion2" style="<?php echo $sStyleHidden_resp_causacion2; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_resp_causacion2_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_resp_causacion2_label" style=""><span id="id_label_resp_causacion2"><?php echo $this->nm_new_label['resp_causacion2']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["resp_causacion2"]) &&  $this->nmgp_cmp_readonly["resp_causacion2"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_resp_causacion2']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_resp_causacion2'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_resp_causacion2']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_resp_causacion2'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_resp_causacion2']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_resp_causacion2'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_resp_causacion2']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_resp_causacion2'] = array(); 
    }

   $old_value_actividad_economica = $this->actividad_economica;
   $old_value_departamento = $this->departamento;
   $old_value_municipio = $this->municipio;
   $old_value_vigencia_coti = $this->vigencia_coti;
   $old_value_vig_fact_credito = $this->vig_fact_credito;
   $old_value_propina = $this->propina;
   $old_value_nombrecompra = $this->nombrecompra;
   $old_value_compras_consumo = $this->compras_consumo;
   $old_value_anticipo_cree = $this->anticipo_cree;
   $old_value_codigoempresa = $this->codigoempresa;
   $this->nm_tira_formatacao();


   $unformatted_value_actividad_economica = $this->actividad_economica;
   $unformatted_value_departamento = $this->departamento;
   $unformatted_value_municipio = $this->municipio;
   $unformatted_value_vigencia_coti = $this->vigencia_coti;
   $unformatted_value_vig_fact_credito = $this->vig_fact_credito;
   $unformatted_value_propina = $this->propina;
   $unformatted_value_nombrecompra = $this->nombrecompra;
   $unformatted_value_compras_consumo = $this->compras_consumo;
   $unformatted_value_anticipo_cree = $this->anticipo_cree;
   $unformatted_value_codigoempresa = $this->codigoempresa;

   $nm_comando = "SELECT  	s.login, 	(SELECT CONCAT(p.primer_nombre,' ', p.segundo_nombre, ' ', p.primer_apellido, ' ',p.segundo_apellido) FROM empleados p WHERE p.id_t = s.name) AS emp FROM sec_users s WHERE s.priv_admin != 'Y' ORDER BY s.login";

   $this->actividad_economica = $old_value_actividad_economica;
   $this->departamento = $old_value_departamento;
   $this->municipio = $old_value_municipio;
   $this->vigencia_coti = $old_value_vigencia_coti;
   $this->vig_fact_credito = $old_value_vig_fact_credito;
   $this->propina = $old_value_propina;
   $this->nombrecompra = $old_value_nombrecompra;
   $this->compras_consumo = $old_value_compras_consumo;
   $this->anticipo_cree = $old_value_anticipo_cree;
   $this->codigoempresa = $old_value_codigoempresa;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_resp_causacion2'][] = $rs->fields[0];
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
   $resp_causacion2_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->resp_causacion2_1))
          {
              foreach ($this->resp_causacion2_1 as $tmp_resp_causacion2)
              {
                  if (trim($tmp_resp_causacion2) === trim($cadaselect[1])) { $resp_causacion2_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->resp_causacion2) === trim($cadaselect[1])) { $resp_causacion2_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="resp_causacion2" value="<?php echo $this->form_encode_input($resp_causacion2) . "\">" . $resp_causacion2_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_resp_causacion2();
   $x = 0 ; 
   $resp_causacion2_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->resp_causacion2_1))
          {
              foreach ($this->resp_causacion2_1 as $tmp_resp_causacion2)
              {
                  if (trim($tmp_resp_causacion2) === trim($cadaselect[1])) { $resp_causacion2_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->resp_causacion2) === trim($cadaselect[1])) { $resp_causacion2_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($resp_causacion2_look))
          {
              $resp_causacion2_look = $this->resp_causacion2;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_resp_causacion2\" class=\"css_resp_causacion2_line\" style=\"" .  $sStyleReadLab_resp_causacion2 . "\">" . $this->form_format_readonly("resp_causacion2", $this->form_encode_input($resp_causacion2_look)) . "</span><span id=\"id_read_off_resp_causacion2\" class=\"css_read_off_resp_causacion2" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_resp_causacion2 . "\">";
   echo " <span id=\"idAjaxSelect_resp_causacion2\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_resp_causacion2_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_resp_causacion2\" name=\"resp_causacion2\" size=\"1\" alt=\"{type: 'select', enterTab: false}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_resp_causacion2'][] = ''; 
   echo "  <option value=\"\">" . str_replace("<", "&lt;"," ") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->resp_causacion2) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->resp_causacion2)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_resp_causacion2_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_resp_causacion2_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } ?>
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
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['run_iframe'] != "R")
{
?>
    <table style="border-collapse: collapse; border-width: 0px; width: 100%"><tr><td class="scFormToolbar" style="padding: 0px; spacing: 0px">
    <table style="border-collapse: collapse; border-width: 0px; width: 100%">
    <tr> 
     <td nowrap align="left" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['run_iframe'] != "R")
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
       <?php echo nmButtonOutput($this->arr_buttons, "binicio", "scBtnFn_sys_format_ini()", "scBtnFn_sys_format_ini()", "sc_b_ini_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Ctrl + Shift + &#8592;)", "sc-unique-btn-25", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['back'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bretorna", "scBtnFn_sys_format_ret()", "scBtnFn_sys_format_ret()", "sc_b_ret_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Ctrl + &#8592;)", "sc-unique-btn-26", "", "");?>
 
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
       <?php echo nmButtonOutput($this->arr_buttons, "bavanca", "scBtnFn_sys_format_ava()", "scBtnFn_sys_format_ava()", "sc_b_avc_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Ctrl + &#8594;)", "sc-unique-btn-27", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['last'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bfinal", "scBtnFn_sys_format_fim()", "scBtnFn_sys_format_fim()", "sc_b_fim_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Ctrl + Shift + &#8594;)", "sc-unique-btn-28", "", "");?>
 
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
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['run_iframe'] != "R")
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
<?php if (('novo' != $this->nmgp_opcao || $this->Embutida_form) && !$this->nmgp_form_empty && $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['run_iframe'] != "F") { if ('parcial' == $this->form_paginacao) {?><script>summary_atualiza(<?php echo ($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['reg_start'] + 1). ", " . $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['reg_qtd'] . ", " . ($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['total'] + 1)?>);</script><?php }} ?>
<?php if (('novo' != $this->nmgp_opcao || $this->Embutida_form) && !$this->nmgp_form_empty && $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['run_iframe'] != "F") { if ('total' == $this->form_paginacao) {?><script>summary_atualiza(1, <?php echo $this->sc_max_reg . ", " . $this->sc_max_reg?>);</script><?php }} ?>
<?php if (('novo' != $this->nmgp_opcao || $this->Embutida_form) && !$this->nmgp_form_empty && $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['run_iframe'] != "F") { ?><script>navpage_atualiza('<?php echo $this->SC_nav_page ?>');</script><?php } ?>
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
 $NM_pag_atual = "form_empresa_mob_form0";
 if (isset($this->nmgp_ancora) && $this->nmgp_ancora != "")
 {
     $NM_pag_atual = "form_empresa_mob_form" . $this->nmgp_ancora;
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
<?php
      $Tzone = ini_get('date.timezone');
      if (empty($Tzone))
      {
?>
<script> 
  _scAjaxShowMessage({title: '', message: "<?php echo $this->Ini->Nm_lang['lang_errm_tz']; ?>", isModal: false, timeout: 0, showButton: false, buttonLabel: "Ok", topPos: 0, leftPos: 0, width: 0, height: 0, redirUrl: "", redirTarget: "", redirParam: "", showClose: true, showBodyIcon: false, isToast: false, toastPos: ""});
</script> 
<?php
      }
?>
<script> 
<?php
  $nm_sc_blocos_da_pag = array(0,1,2,3,4,5,6,7,8,9,10,11,12,13,14,15,16);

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
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['masterValue']))
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['dashboard_info']['under_dashboard']) {
?>
var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['dashboard_info']['parent_widget']; ?>']");
if (dbParentFrame && dbParentFrame[0] && dbParentFrame[0].contentWindow.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['masterValue'] as $cmp_master => $val_master)
        {
?>
    dbParentFrame[0].contentWindow.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['masterValue']);
?>
}
<?php
    }
    else {
?>
if (parent && parent.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['masterValue'] as $cmp_master => $val_master)
        {
?>
    parent.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['masterValue']);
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
  if ("nomcomercial" == sFldName)
  {
    document.getElementById("head_mark_nomcomercial_0").innerHTML = sFldValue;
  }
}
</script>
<?php
if (isset($_POST['master_nav']) && 'on' == $_POST['master_nav'])
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['dashboard_info']['under_dashboard']) {
?>
<script>
 var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['dashboard_info']['parent_widget']; ?>']");
 dbParentFrame[0].contentWindow.scAjaxDetailStatus("form_empresa_mob");
</script>
<?php
    }
    else {
        $sTamanhoIframe = isset($_POST['sc_ifr_height']) && '' != $_POST['sc_ifr_height'] ? '"' . $_POST['sc_ifr_height'] . '"' : '$(document).innerHeight()';
?>
<script>
 parent.scAjaxDetailStatus("form_empresa_mob");
 parent.scAjaxDetailHeight("form_empresa_mob", <?php echo $sTamanhoIframe; ?>);
</script>
<?php
    }
}
elseif (isset($_GET['script_case_detail']) && 'Y' == $_GET['script_case_detail'])
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['dashboard_info']['under_dashboard']) {
    }
    else {
    $sTamanhoIframe = isset($_GET['sc_ifr_height']) && '' != $_GET['sc_ifr_height'] ? '"' . $_GET['sc_ifr_height'] . '"' : '$(document).innerHeight()';
?>
<script>
 if (0 == <?php echo $sTamanhoIframe; ?>) {
  setTimeout(function() {
   parent.scAjaxDetailHeight("form_empresa_mob", <?php echo $sTamanhoIframe; ?>);
  }, 100);
 }
 else {
  parent.scAjaxDetailHeight("form_empresa_mob", <?php echo $sTamanhoIframe; ?>);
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
if ($this->lig_edit_lookup && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['sc_modal']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['sc_modal'])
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
		if ($("#sc_b_del_t.sc-unique-btn-15").length && $("#sc_b_del_t.sc-unique-btn-15").is(":visible")) {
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
		if ($("#sc_b_sai_t.sc-unique-btn-4").length && $("#sc_b_sai_t.sc-unique-btn-4").is(":visible")) {
			<?php echo $this->NM_cancel_insert_new ?> document.F5.submit();
			 return;
		}
		if ($("#sc_b_sai_t.sc-unique-btn-18").length && $("#sc_b_sai_t.sc-unique-btn-18").is(":visible")) {
			<?php echo $this->NM_cancel_insert_new ?> document.F5.submit();
			 return;
		}
	}
	function scBtnFn_sys_format_alt() {
		if ($("#sc_b_upd_t.sc-unique-btn-5").length && $("#sc_b_upd_t.sc-unique-btn-5").is(":visible")) {
			nm_atualiza ('alterar');
			 return;
		}
		if ($("#sc_b_upd_t.sc-unique-btn-19").length && $("#sc_b_upd_t.sc-unique-btn-19").is(":visible")) {
			nm_atualiza ('alterar');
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
		if ($("#sc_b_sai_t.sc-unique-btn-6").length && $("#sc_b_sai_t.sc-unique-btn-6").is(":visible")) {
			scFormClose_F5('<?php echo $nm_url_saida; ?>');
			 return;
		}
		if ($("#sc_b_sai_t.sc-unique-btn-7").length && $("#sc_b_sai_t.sc-unique-btn-7").is(":visible")) {
			scFormClose_F5('<?php echo $nm_url_saida; ?>');
			 return;
		}
		if ($("#sc_b_sai_t.sc-unique-btn-8").length && $("#sc_b_sai_t.sc-unique-btn-8").is(":visible")) {
			scFormClose_F6('<?php echo $nm_url_saida; ?>'); return false;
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
		if ($("#sc_b_sai_t.sc-unique-btn-20").length && $("#sc_b_sai_t.sc-unique-btn-20").is(":visible")) {
			scFormClose_F5('<?php echo $nm_url_saida; ?>');
			 return;
		}
		if ($("#sc_b_sai_t.sc-unique-btn-21").length && $("#sc_b_sai_t.sc-unique-btn-21").is(":visible")) {
			scFormClose_F5('<?php echo $nm_url_saida; ?>');
			 return;
		}
		if ($("#sc_b_sai_t.sc-unique-btn-22").length && $("#sc_b_sai_t.sc-unique-btn-22").is(":visible")) {
			scFormClose_F6('<?php echo $nm_url_saida; ?>'); return false;
			 return;
		}
		if ($("#sc_b_sai_t.sc-unique-btn-23").length && $("#sc_b_sai_t.sc-unique-btn-23").is(":visible")) {
			scFormClose_F6('<?php echo $nm_url_saida; ?>'); return false;
			 return;
		}
		if ($("#sc_b_sai_t.sc-unique-btn-24").length && $("#sc_b_sai_t.sc-unique-btn-24").is(":visible")) {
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
		if ($("#sc_b_ini_b.sc-unique-btn-11").length && $("#sc_b_ini_b.sc-unique-btn-11").is(":visible")) {
			nm_move ('inicio');
			 return;
		}
		if ($("#sc_b_ini_b.sc-unique-btn-25").length && $("#sc_b_ini_b.sc-unique-btn-25").is(":visible")) {
			nm_move ('inicio');
			 return;
		}
	}
	function scBtnFn_sys_format_ret() {
		if ($("#sc_b_ret_b.sc-unique-btn-12").length && $("#sc_b_ret_b.sc-unique-btn-12").is(":visible")) {
			nm_move ('retorna');
			 return;
		}
		if ($("#sc_b_ret_b.sc-unique-btn-26").length && $("#sc_b_ret_b.sc-unique-btn-26").is(":visible")) {
			nm_move ('retorna');
			 return;
		}
	}
	function scBtnFn_sys_format_ava() {
		if ($("#sc_b_avc_b.sc-unique-btn-13").length && $("#sc_b_avc_b.sc-unique-btn-13").is(":visible")) {
			nm_move ('avanca');
			 return;
		}
		if ($("#sc_b_avc_b.sc-unique-btn-27").length && $("#sc_b_avc_b.sc-unique-btn-27").is(":visible")) {
			nm_move ('avanca');
			 return;
		}
	}
	function scBtnFn_sys_format_fim() {
		if ($("#sc_b_fim_b.sc-unique-btn-14").length && $("#sc_b_fim_b.sc-unique-btn-14").is(":visible")) {
			nm_move ('final');
			 return;
		}
		if ($("#sc_b_fim_b.sc-unique-btn-28").length && $("#sc_b_fim_b.sc-unique-btn-28").is(":visible")) {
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
$_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['buttonStatus'] = $this->nmgp_botoes;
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
