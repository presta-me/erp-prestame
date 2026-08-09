<div id="centros_de_costos_mob_form1" style='<?php echo ($this->tabCssClass["centros_de_costos_mob_form1"]['class'] == 'scTabInactive' ? 'display: none; width: 1px; height: 0px; overflow: scroll' : ''); ?>'>
<?php $sc_hidden_no = 1; $sc_hidden_yes = 0; ?>
   <a name="bloco_0"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_7"><!-- bloco_c -->
<?php
   if (!isset($this->nmgp_cmp_hidden['codigoempresa']))
   {
       $this->nmgp_cmp_hidden['codigoempresa'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['nit_oculto']))
   {
       $this->nmgp_cmp_hidden['nit_oculto'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['razon_oculto']))
   {
       $this->nmgp_cmp_hidden['razon_oculto'] = 'off';
   }
?>
<TABLE align="center" id="hidden_bloco_7" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;">   <tr>


    <TD colspan="1" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf7\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_col . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;\" class=\"scFormBlockAlign\">"; } ?>BODEGAS / RESOLUCION COMPRAS<?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "</td></tr></table>"; } ?></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['bodega_inv']))
    {
        $this->nm_new_label['bodega_inv'] = "Bodega de Inventario";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $bodega_inv = $this->bodega_inv;
   $sStyleHidden_bodega_inv = '';
   if (isset($this->nmgp_cmp_hidden['bodega_inv']) && $this->nmgp_cmp_hidden['bodega_inv'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['bodega_inv']);
       $sStyleHidden_bodega_inv = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_bodega_inv = 'display: none;';
   $sStyleReadInp_bodega_inv = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['bodega_inv']) && $this->nmgp_cmp_readonly['bodega_inv'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['bodega_inv']);
       $sStyleReadLab_bodega_inv = '';
       $sStyleReadInp_bodega_inv = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['bodega_inv']) && $this->nmgp_cmp_hidden['bodega_inv'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="bodega_inv" value="<?php echo $this->form_encode_input($bodega_inv) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_bodega_inv_line" id="hidden_field_data_bodega_inv" style="<?php echo $sStyleHidden_bodega_inv; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_bodega_inv_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_bodega_inv_label" style=""><span id="id_label_bodega_inv"><?php echo $this->nm_new_label['bodega_inv']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["bodega_inv"]) &&  $this->nmgp_cmp_readonly["bodega_inv"] == "on") { 

 ?>
<input type="hidden" name="bodega_inv" value="<?php echo $this->form_encode_input($bodega_inv) . "\">" . $bodega_inv . ""; ?>
<?php } else { ?>

<?php
$aRecData['bodega_inv'] = $this->bodega_inv;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_bodega_inv']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_bodega_inv'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_bodega_inv']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_bodega_inv'] = array(); 
    }

   $old_value_dscto_gen = $this->dscto_gen;
   $old_value_valor_consignacion = $this->valor_consignacion;
   $old_value_departamento = $this->departamento;
   $old_value_municipio = $this->municipio;
   $old_value_ext = $this->ext;
   $old_value_num_personas = $this->num_personas;
   $old_value_bodega_inv = $this->bodega_inv;
   $old_value_bodega_con = $this->bodega_con;
   $old_value_resp_dev = $this->resp_dev;
   $old_value_resp_dev1 = $this->resp_dev1;
   $old_value_resp_cupos = $this->resp_cupos;
   $old_value_resp_cupos1 = $this->resp_cupos1;
   $old_value_vlr_max_inv = $this->vlr_max_inv;
   $old_value_margen_inv = $this->margen_inv;
   $old_value_codigoempresa = $this->codigoempresa;
   $this->nm_tira_formatacao();

   $this->nm_clear_val("bodega_inv");

   $unformatted_value_dscto_gen = $this->dscto_gen;
   $unformatted_value_valor_consignacion = $this->valor_consignacion;
   $unformatted_value_departamento = $this->departamento;
   $unformatted_value_municipio = $this->municipio;
   $unformatted_value_ext = $this->ext;
   $unformatted_value_num_personas = $this->num_personas;
   $unformatted_value_bodega_inv = $this->bodega_inv;
   $unformatted_value_bodega_con = $this->bodega_con;
   $unformatted_value_resp_dev = $this->resp_dev;
   $unformatted_value_resp_dev1 = $this->resp_dev1;
   $unformatted_value_resp_cupos = $this->resp_cupos;
   $unformatted_value_resp_cupos1 = $this->resp_cupos1;
   $unformatted_value_vlr_max_inv = $this->vlr_max_inv;
   $unformatted_value_margen_inv = $this->margen_inv;
   $unformatted_value_codigoempresa = $this->codigoempresa;

   $distribuir_val_str = "";
   if (!empty($this->distribuir))
   {
       if (is_array($this->distribuir))
       {
           $Tmp_array = $this->distribuir;
       }
       else
       {
           $Tmp_array = explode(";", $this->distribuir);
       }
       $distribuir_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $distribuir_val_str)
          {
             $distribuir_val_str .= ", ";
          }
          $distribuir_val_str .= $Tmp_val_cmp;
       }
   }
   $auto_turno_val_str = "";
   if (!empty($this->auto_turno))
   {
       if (is_array($this->auto_turno))
       {
           $Tmp_array = $this->auto_turno;
       }
       else
       {
           $Tmp_array = explode(";", $this->auto_turno);
       }
       $auto_turno_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $auto_turno_val_str)
          {
             $auto_turno_val_str .= ", ";
          }
          $auto_turno_val_str .= $Tmp_val_cmp;
       }
   }
   $crea_req_val_str = "''";
   if (!empty($this->crea_req))
   {
       if (is_array($this->crea_req))
       {
           $Tmp_array = $this->crea_req;
       }
       else
       {
           $Tmp_array = explode(",", $this->crea_req);
       }
       $crea_req_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $crea_req_val_str)
          {
             $crea_req_val_str .= ", ";
          }
          $crea_req_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $personal_compras_val_str = "''";
   if (!empty($this->personal_compras))
   {
       if (is_array($this->personal_compras))
       {
           $Tmp_array = $this->personal_compras;
       }
       else
       {
           $Tmp_array = explode(",", $this->personal_compras);
       }
       $personal_compras_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $personal_compras_val_str)
          {
             $personal_compras_val_str .= ", ";
          }
          $personal_compras_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $autoriza_req_val_str = "''";
   if (!empty($this->autoriza_req))
   {
       if (is_array($this->autoriza_req))
       {
           $Tmp_array = $this->autoriza_req;
       }
       else
       {
           $Tmp_array = explode(",", $this->autoriza_req);
       }
       $autoriza_req_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $autoriza_req_val_str)
          {
             $autoriza_req_val_str .= ", ";
          }
          $autoriza_req_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $autoriza_val_str = "";
   if (!empty($this->autoriza))
   {
       if (is_array($this->autoriza))
       {
           $Tmp_array = $this->autoriza;
       }
       else
       {
           $Tmp_array = explode(";", $this->autoriza);
       }
       $autoriza_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $autoriza_val_str)
          {
             $autoriza_val_str .= ", ";
          }
          $autoriza_val_str .= $Tmp_val_cmp;
       }
   }
   $permiso_crear_req_val_str = "";
   if (!empty($this->permiso_crear_req))
   {
       if (is_array($this->permiso_crear_req))
       {
           $Tmp_array = $this->permiso_crear_req;
       }
       else
       {
           $Tmp_array = explode(";", $this->permiso_crear_req);
       }
       $permiso_crear_req_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $permiso_crear_req_val_str)
          {
             $permiso_crear_req_val_str .= ", ";
          }
          $permiso_crear_req_val_str .= $Tmp_val_cmp;
       }
   }
   $aprobador_rq_val_str = "''";
   if (!empty($this->aprobador_rq))
   {
       if (is_array($this->aprobador_rq))
       {
           $Tmp_array = $this->aprobador_rq;
       }
       else
       {
           $Tmp_array = explode(",", $this->aprobador_rq);
       }
       $aprobador_rq_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $aprobador_rq_val_str)
          {
             $aprobador_rq_val_str .= ", ";
          }
          $aprobador_rq_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT codigoempresa, razonsocial FROM centrocostos WHERE codigoempresa = " . substr($this->Db->qstr($this->bodega_inv), 1, -1) . " ORDER BY razonsocial";

   $this->dscto_gen = $old_value_dscto_gen;
   $this->valor_consignacion = $old_value_valor_consignacion;
   $this->departamento = $old_value_departamento;
   $this->municipio = $old_value_municipio;
   $this->ext = $old_value_ext;
   $this->num_personas = $old_value_num_personas;
   $this->bodega_inv = $old_value_bodega_inv;
   $this->bodega_con = $old_value_bodega_con;
   $this->resp_dev = $old_value_resp_dev;
   $this->resp_dev1 = $old_value_resp_dev1;
   $this->resp_cupos = $old_value_resp_cupos;
   $this->resp_cupos1 = $old_value_resp_cupos1;
   $this->vlr_max_inv = $old_value_vlr_max_inv;
   $this->margen_inv = $old_value_margen_inv;
   $this->codigoempresa = $old_value_codigoempresa;

   if ('' != $this->bodega_inv)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_bodega_inv'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_bodega_inv])) ? $aLookup[0][$unformatted_value_bodega_inv] : $this->bodega_inv;
$bodega_inv_look = (isset($aLookup[0][$unformatted_value_bodega_inv])) ? $aLookup[0][$unformatted_value_bodega_inv] : $this->bodega_inv;
?>
<span id="id_read_on_bodega_inv" class="sc-ui-readonly-bodega_inv css_bodega_inv_line" style="<?php echo $sStyleReadLab_bodega_inv; ?>"><?php echo $this->form_format_readonly("bodega_inv", str_replace("<", "&lt;", $bodega_inv_look)); ?></span><span id="id_read_off_bodega_inv" class="css_read_off_bodega_inv<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_bodega_inv; ?>">
 <input class="sc-js-input scFormObjectOdd css_bodega_inv_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="display: none;" id="id_sc_field_bodega_inv" type=text name="bodega_inv" value="<?php echo $this->form_encode_input($bodega_inv) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> style="display: none" alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['bodega_inv']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['bodega_inv']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['bodega_inv']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php
$aRecData['bodega_inv'] = $this->bodega_inv;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_bodega_inv']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_bodega_inv'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_bodega_inv']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_bodega_inv'] = array(); 
    }

   $old_value_dscto_gen = $this->dscto_gen;
   $old_value_valor_consignacion = $this->valor_consignacion;
   $old_value_departamento = $this->departamento;
   $old_value_municipio = $this->municipio;
   $old_value_ext = $this->ext;
   $old_value_num_personas = $this->num_personas;
   $old_value_bodega_inv = $this->bodega_inv;
   $old_value_bodega_con = $this->bodega_con;
   $old_value_resp_dev = $this->resp_dev;
   $old_value_resp_dev1 = $this->resp_dev1;
   $old_value_resp_cupos = $this->resp_cupos;
   $old_value_resp_cupos1 = $this->resp_cupos1;
   $old_value_vlr_max_inv = $this->vlr_max_inv;
   $old_value_margen_inv = $this->margen_inv;
   $old_value_codigoempresa = $this->codigoempresa;
   $this->nm_tira_formatacao();

   $this->nm_clear_val("bodega_inv");

   $unformatted_value_dscto_gen = $this->dscto_gen;
   $unformatted_value_valor_consignacion = $this->valor_consignacion;
   $unformatted_value_departamento = $this->departamento;
   $unformatted_value_municipio = $this->municipio;
   $unformatted_value_ext = $this->ext;
   $unformatted_value_num_personas = $this->num_personas;
   $unformatted_value_bodega_inv = $this->bodega_inv;
   $unformatted_value_bodega_con = $this->bodega_con;
   $unformatted_value_resp_dev = $this->resp_dev;
   $unformatted_value_resp_dev1 = $this->resp_dev1;
   $unformatted_value_resp_cupos = $this->resp_cupos;
   $unformatted_value_resp_cupos1 = $this->resp_cupos1;
   $unformatted_value_vlr_max_inv = $this->vlr_max_inv;
   $unformatted_value_margen_inv = $this->margen_inv;
   $unformatted_value_codigoempresa = $this->codigoempresa;

   $distribuir_val_str = "";
   if (!empty($this->distribuir))
   {
       if (is_array($this->distribuir))
       {
           $Tmp_array = $this->distribuir;
       }
       else
       {
           $Tmp_array = explode(";", $this->distribuir);
       }
       $distribuir_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $distribuir_val_str)
          {
             $distribuir_val_str .= ", ";
          }
          $distribuir_val_str .= $Tmp_val_cmp;
       }
   }
   $auto_turno_val_str = "";
   if (!empty($this->auto_turno))
   {
       if (is_array($this->auto_turno))
       {
           $Tmp_array = $this->auto_turno;
       }
       else
       {
           $Tmp_array = explode(";", $this->auto_turno);
       }
       $auto_turno_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $auto_turno_val_str)
          {
             $auto_turno_val_str .= ", ";
          }
          $auto_turno_val_str .= $Tmp_val_cmp;
       }
   }
   $crea_req_val_str = "''";
   if (!empty($this->crea_req))
   {
       if (is_array($this->crea_req))
       {
           $Tmp_array = $this->crea_req;
       }
       else
       {
           $Tmp_array = explode(",", $this->crea_req);
       }
       $crea_req_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $crea_req_val_str)
          {
             $crea_req_val_str .= ", ";
          }
          $crea_req_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $personal_compras_val_str = "''";
   if (!empty($this->personal_compras))
   {
       if (is_array($this->personal_compras))
       {
           $Tmp_array = $this->personal_compras;
       }
       else
       {
           $Tmp_array = explode(",", $this->personal_compras);
       }
       $personal_compras_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $personal_compras_val_str)
          {
             $personal_compras_val_str .= ", ";
          }
          $personal_compras_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $autoriza_req_val_str = "''";
   if (!empty($this->autoriza_req))
   {
       if (is_array($this->autoriza_req))
       {
           $Tmp_array = $this->autoriza_req;
       }
       else
       {
           $Tmp_array = explode(",", $this->autoriza_req);
       }
       $autoriza_req_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $autoriza_req_val_str)
          {
             $autoriza_req_val_str .= ", ";
          }
          $autoriza_req_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $autoriza_val_str = "";
   if (!empty($this->autoriza))
   {
       if (is_array($this->autoriza))
       {
           $Tmp_array = $this->autoriza;
       }
       else
       {
           $Tmp_array = explode(";", $this->autoriza);
       }
       $autoriza_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $autoriza_val_str)
          {
             $autoriza_val_str .= ", ";
          }
          $autoriza_val_str .= $Tmp_val_cmp;
       }
   }
   $permiso_crear_req_val_str = "";
   if (!empty($this->permiso_crear_req))
   {
       if (is_array($this->permiso_crear_req))
       {
           $Tmp_array = $this->permiso_crear_req;
       }
       else
       {
           $Tmp_array = explode(";", $this->permiso_crear_req);
       }
       $permiso_crear_req_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $permiso_crear_req_val_str)
          {
             $permiso_crear_req_val_str .= ", ";
          }
          $permiso_crear_req_val_str .= $Tmp_val_cmp;
       }
   }
   $aprobador_rq_val_str = "''";
   if (!empty($this->aprobador_rq))
   {
       if (is_array($this->aprobador_rq))
       {
           $Tmp_array = $this->aprobador_rq;
       }
       else
       {
           $Tmp_array = explode(",", $this->aprobador_rq);
       }
       $aprobador_rq_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $aprobador_rq_val_str)
          {
             $aprobador_rq_val_str .= ", ";
          }
          $aprobador_rq_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT codigoempresa, razonsocial FROM centrocostos WHERE codigoempresa = " . substr($this->Db->qstr($this->bodega_inv), 1, -1) . " ORDER BY razonsocial";

   $this->dscto_gen = $old_value_dscto_gen;
   $this->valor_consignacion = $old_value_valor_consignacion;
   $this->departamento = $old_value_departamento;
   $this->municipio = $old_value_municipio;
   $this->ext = $old_value_ext;
   $this->num_personas = $old_value_num_personas;
   $this->bodega_inv = $old_value_bodega_inv;
   $this->bodega_con = $old_value_bodega_con;
   $this->resp_dev = $old_value_resp_dev;
   $this->resp_dev1 = $old_value_resp_dev1;
   $this->resp_cupos = $old_value_resp_cupos;
   $this->resp_cupos1 = $old_value_resp_cupos1;
   $this->vlr_max_inv = $old_value_vlr_max_inv;
   $this->margen_inv = $old_value_margen_inv;
   $this->codigoempresa = $old_value_codigoempresa;

   if ('' != $this->bodega_inv)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_bodega_inv'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_bodega_inv])) ? $aLookup[0][$unformatted_value_bodega_inv] : '';
$bodega_inv_look = (isset($aLookup[0][$unformatted_value_bodega_inv])) ? $aLookup[0][$unformatted_value_bodega_inv] : '';
?>
<select id="id_ac_bodega_inv" class="scFormObjectOdd sc-ui-autocomp-bodega_inv css_bodega_inv_obj sc-js-input"><?php if ('' != $unformatted_value_bodega_inv) { ?><option value="<?php echo $unformatted_value_bodega_inv ?>" selected><?php echo $sAutocompValue ?></option><?php } ?></select></span><?php } ?>
<span class="scFormPopupBubble" style="display: inline-block"><span class="scFormPopupTrigger"><?php echo nmButtonOutput($this->arr_buttons, "bfieldhelp", "return false;", "return false;", "", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
</span><table class="scFormPopup"><tbody><?php
if (isset($_SESSION['scriptcase']['reg_conf']['html_dir']) && $_SESSION['scriptcase']['reg_conf']['html_dir'] == " DIR='RTL'") {
?>
<tr><td class="scFormPopupTopRight scFormPopupCorner"></td><td class="scFormPopupTop"></td><td class="scFormPopupTopLeft scFormPopupCorner"></td></tr><tr><td class="scFormPopupRight"></td><td class="scFormPopupContent">Bodega donde se centralizara la mercancia</td><td class="scFormPopupLeft"></td></tr><tr><td class="scFormPopupBottomRight scFormPopupCorner"></td><td class="scFormPopupBottom"><img src="<?php echo $this->Ini->path_icones . '/' . $this->Ini->Bubble_tail; ?>" /></td><td class="scFormPopupBottomLeft scFormPopupCorner"></td></tr><?php
} else {
?>
<tr><td class="scFormPopupTopLeft scFormPopupCorner"></td><td class="scFormPopupTop"></td><td class="scFormPopupTopRight scFormPopupCorner"></td></tr><tr><td class="scFormPopupLeft"></td><td class="scFormPopupContent">Bodega donde se centralizara la mercancia</td><td class="scFormPopupRight"></td></tr><tr><td class="scFormPopupBottomLeft scFormPopupCorner"></td><td class="scFormPopupBottom"><img src="<?php echo $this->Ini->path_icones . '/' . $this->Ini->Bubble_tail; ?>" /></td><td class="scFormPopupBottomRight scFormPopupCorner"></td></tr><?php
}
?>
</tbody></table></span></td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_bodega_inv_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_bodega_inv_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['bodega_con']))
    {
        $this->nm_new_label['bodega_con'] = "Bodega de Consumo";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $bodega_con = $this->bodega_con;
   $sStyleHidden_bodega_con = '';
   if (isset($this->nmgp_cmp_hidden['bodega_con']) && $this->nmgp_cmp_hidden['bodega_con'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['bodega_con']);
       $sStyleHidden_bodega_con = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_bodega_con = 'display: none;';
   $sStyleReadInp_bodega_con = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['bodega_con']) && $this->nmgp_cmp_readonly['bodega_con'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['bodega_con']);
       $sStyleReadLab_bodega_con = '';
       $sStyleReadInp_bodega_con = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['bodega_con']) && $this->nmgp_cmp_hidden['bodega_con'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="bodega_con" value="<?php echo $this->form_encode_input($bodega_con) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_bodega_con_line" id="hidden_field_data_bodega_con" style="<?php echo $sStyleHidden_bodega_con; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_bodega_con_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_bodega_con_label" style=""><span id="id_label_bodega_con"><?php echo $this->nm_new_label['bodega_con']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["bodega_con"]) &&  $this->nmgp_cmp_readonly["bodega_con"] == "on") { 

 ?>
<input type="hidden" name="bodega_con" value="<?php echo $this->form_encode_input($bodega_con) . "\">" . $bodega_con . ""; ?>
<?php } else { ?>

<?php
$aRecData['bodega_con'] = $this->bodega_con;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_bodega_con']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_bodega_con'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_bodega_con']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_bodega_con'] = array(); 
    }

   $old_value_dscto_gen = $this->dscto_gen;
   $old_value_valor_consignacion = $this->valor_consignacion;
   $old_value_departamento = $this->departamento;
   $old_value_municipio = $this->municipio;
   $old_value_ext = $this->ext;
   $old_value_num_personas = $this->num_personas;
   $old_value_bodega_inv = $this->bodega_inv;
   $old_value_bodega_con = $this->bodega_con;
   $old_value_resp_dev = $this->resp_dev;
   $old_value_resp_dev1 = $this->resp_dev1;
   $old_value_resp_cupos = $this->resp_cupos;
   $old_value_resp_cupos1 = $this->resp_cupos1;
   $old_value_vlr_max_inv = $this->vlr_max_inv;
   $old_value_margen_inv = $this->margen_inv;
   $old_value_codigoempresa = $this->codigoempresa;
   $this->nm_tira_formatacao();

   $this->nm_clear_val("bodega_con");

   $unformatted_value_dscto_gen = $this->dscto_gen;
   $unformatted_value_valor_consignacion = $this->valor_consignacion;
   $unformatted_value_departamento = $this->departamento;
   $unformatted_value_municipio = $this->municipio;
   $unformatted_value_ext = $this->ext;
   $unformatted_value_num_personas = $this->num_personas;
   $unformatted_value_bodega_inv = $this->bodega_inv;
   $unformatted_value_bodega_con = $this->bodega_con;
   $unformatted_value_resp_dev = $this->resp_dev;
   $unformatted_value_resp_dev1 = $this->resp_dev1;
   $unformatted_value_resp_cupos = $this->resp_cupos;
   $unformatted_value_resp_cupos1 = $this->resp_cupos1;
   $unformatted_value_vlr_max_inv = $this->vlr_max_inv;
   $unformatted_value_margen_inv = $this->margen_inv;
   $unformatted_value_codigoempresa = $this->codigoempresa;

   $distribuir_val_str = "";
   if (!empty($this->distribuir))
   {
       if (is_array($this->distribuir))
       {
           $Tmp_array = $this->distribuir;
       }
       else
       {
           $Tmp_array = explode(";", $this->distribuir);
       }
       $distribuir_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $distribuir_val_str)
          {
             $distribuir_val_str .= ", ";
          }
          $distribuir_val_str .= $Tmp_val_cmp;
       }
   }
   $auto_turno_val_str = "";
   if (!empty($this->auto_turno))
   {
       if (is_array($this->auto_turno))
       {
           $Tmp_array = $this->auto_turno;
       }
       else
       {
           $Tmp_array = explode(";", $this->auto_turno);
       }
       $auto_turno_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $auto_turno_val_str)
          {
             $auto_turno_val_str .= ", ";
          }
          $auto_turno_val_str .= $Tmp_val_cmp;
       }
   }
   $crea_req_val_str = "''";
   if (!empty($this->crea_req))
   {
       if (is_array($this->crea_req))
       {
           $Tmp_array = $this->crea_req;
       }
       else
       {
           $Tmp_array = explode(",", $this->crea_req);
       }
       $crea_req_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $crea_req_val_str)
          {
             $crea_req_val_str .= ", ";
          }
          $crea_req_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $personal_compras_val_str = "''";
   if (!empty($this->personal_compras))
   {
       if (is_array($this->personal_compras))
       {
           $Tmp_array = $this->personal_compras;
       }
       else
       {
           $Tmp_array = explode(",", $this->personal_compras);
       }
       $personal_compras_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $personal_compras_val_str)
          {
             $personal_compras_val_str .= ", ";
          }
          $personal_compras_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $autoriza_req_val_str = "''";
   if (!empty($this->autoriza_req))
   {
       if (is_array($this->autoriza_req))
       {
           $Tmp_array = $this->autoriza_req;
       }
       else
       {
           $Tmp_array = explode(",", $this->autoriza_req);
       }
       $autoriza_req_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $autoriza_req_val_str)
          {
             $autoriza_req_val_str .= ", ";
          }
          $autoriza_req_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $autoriza_val_str = "";
   if (!empty($this->autoriza))
   {
       if (is_array($this->autoriza))
       {
           $Tmp_array = $this->autoriza;
       }
       else
       {
           $Tmp_array = explode(";", $this->autoriza);
       }
       $autoriza_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $autoriza_val_str)
          {
             $autoriza_val_str .= ", ";
          }
          $autoriza_val_str .= $Tmp_val_cmp;
       }
   }
   $permiso_crear_req_val_str = "";
   if (!empty($this->permiso_crear_req))
   {
       if (is_array($this->permiso_crear_req))
       {
           $Tmp_array = $this->permiso_crear_req;
       }
       else
       {
           $Tmp_array = explode(";", $this->permiso_crear_req);
       }
       $permiso_crear_req_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $permiso_crear_req_val_str)
          {
             $permiso_crear_req_val_str .= ", ";
          }
          $permiso_crear_req_val_str .= $Tmp_val_cmp;
       }
   }
   $aprobador_rq_val_str = "''";
   if (!empty($this->aprobador_rq))
   {
       if (is_array($this->aprobador_rq))
       {
           $Tmp_array = $this->aprobador_rq;
       }
       else
       {
           $Tmp_array = explode(",", $this->aprobador_rq);
       }
       $aprobador_rq_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $aprobador_rq_val_str)
          {
             $aprobador_rq_val_str .= ", ";
          }
          $aprobador_rq_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT codigoempresa, razonsocial FROM centrocostos WHERE codigoempresa = " . substr($this->Db->qstr($this->bodega_con), 1, -1) . " ORDER BY razonsocial";

   $this->dscto_gen = $old_value_dscto_gen;
   $this->valor_consignacion = $old_value_valor_consignacion;
   $this->departamento = $old_value_departamento;
   $this->municipio = $old_value_municipio;
   $this->ext = $old_value_ext;
   $this->num_personas = $old_value_num_personas;
   $this->bodega_inv = $old_value_bodega_inv;
   $this->bodega_con = $old_value_bodega_con;
   $this->resp_dev = $old_value_resp_dev;
   $this->resp_dev1 = $old_value_resp_dev1;
   $this->resp_cupos = $old_value_resp_cupos;
   $this->resp_cupos1 = $old_value_resp_cupos1;
   $this->vlr_max_inv = $old_value_vlr_max_inv;
   $this->margen_inv = $old_value_margen_inv;
   $this->codigoempresa = $old_value_codigoempresa;

   if ('' != $this->bodega_con)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_bodega_con'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_bodega_con])) ? $aLookup[0][$unformatted_value_bodega_con] : $this->bodega_con;
$bodega_con_look = (isset($aLookup[0][$unformatted_value_bodega_con])) ? $aLookup[0][$unformatted_value_bodega_con] : $this->bodega_con;
?>
<span id="id_read_on_bodega_con" class="sc-ui-readonly-bodega_con css_bodega_con_line" style="<?php echo $sStyleReadLab_bodega_con; ?>"><?php echo $this->form_format_readonly("bodega_con", str_replace("<", "&lt;", $bodega_con_look)); ?></span><span id="id_read_off_bodega_con" class="css_read_off_bodega_con<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_bodega_con; ?>">
 <input class="sc-js-input scFormObjectOdd css_bodega_con_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="display: none;" id="id_sc_field_bodega_con" type=text name="bodega_con" value="<?php echo $this->form_encode_input($bodega_con) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> style="display: none" alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['bodega_con']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['bodega_con']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['bodega_con']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php
$aRecData['bodega_con'] = $this->bodega_con;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_bodega_con']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_bodega_con'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_bodega_con']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_bodega_con'] = array(); 
    }

   $old_value_dscto_gen = $this->dscto_gen;
   $old_value_valor_consignacion = $this->valor_consignacion;
   $old_value_departamento = $this->departamento;
   $old_value_municipio = $this->municipio;
   $old_value_ext = $this->ext;
   $old_value_num_personas = $this->num_personas;
   $old_value_bodega_inv = $this->bodega_inv;
   $old_value_bodega_con = $this->bodega_con;
   $old_value_resp_dev = $this->resp_dev;
   $old_value_resp_dev1 = $this->resp_dev1;
   $old_value_resp_cupos = $this->resp_cupos;
   $old_value_resp_cupos1 = $this->resp_cupos1;
   $old_value_vlr_max_inv = $this->vlr_max_inv;
   $old_value_margen_inv = $this->margen_inv;
   $old_value_codigoempresa = $this->codigoempresa;
   $this->nm_tira_formatacao();

   $this->nm_clear_val("bodega_con");

   $unformatted_value_dscto_gen = $this->dscto_gen;
   $unformatted_value_valor_consignacion = $this->valor_consignacion;
   $unformatted_value_departamento = $this->departamento;
   $unformatted_value_municipio = $this->municipio;
   $unformatted_value_ext = $this->ext;
   $unformatted_value_num_personas = $this->num_personas;
   $unformatted_value_bodega_inv = $this->bodega_inv;
   $unformatted_value_bodega_con = $this->bodega_con;
   $unformatted_value_resp_dev = $this->resp_dev;
   $unformatted_value_resp_dev1 = $this->resp_dev1;
   $unformatted_value_resp_cupos = $this->resp_cupos;
   $unformatted_value_resp_cupos1 = $this->resp_cupos1;
   $unformatted_value_vlr_max_inv = $this->vlr_max_inv;
   $unformatted_value_margen_inv = $this->margen_inv;
   $unformatted_value_codigoempresa = $this->codigoempresa;

   $distribuir_val_str = "";
   if (!empty($this->distribuir))
   {
       if (is_array($this->distribuir))
       {
           $Tmp_array = $this->distribuir;
       }
       else
       {
           $Tmp_array = explode(";", $this->distribuir);
       }
       $distribuir_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $distribuir_val_str)
          {
             $distribuir_val_str .= ", ";
          }
          $distribuir_val_str .= $Tmp_val_cmp;
       }
   }
   $auto_turno_val_str = "";
   if (!empty($this->auto_turno))
   {
       if (is_array($this->auto_turno))
       {
           $Tmp_array = $this->auto_turno;
       }
       else
       {
           $Tmp_array = explode(";", $this->auto_turno);
       }
       $auto_turno_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $auto_turno_val_str)
          {
             $auto_turno_val_str .= ", ";
          }
          $auto_turno_val_str .= $Tmp_val_cmp;
       }
   }
   $crea_req_val_str = "''";
   if (!empty($this->crea_req))
   {
       if (is_array($this->crea_req))
       {
           $Tmp_array = $this->crea_req;
       }
       else
       {
           $Tmp_array = explode(",", $this->crea_req);
       }
       $crea_req_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $crea_req_val_str)
          {
             $crea_req_val_str .= ", ";
          }
          $crea_req_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $personal_compras_val_str = "''";
   if (!empty($this->personal_compras))
   {
       if (is_array($this->personal_compras))
       {
           $Tmp_array = $this->personal_compras;
       }
       else
       {
           $Tmp_array = explode(",", $this->personal_compras);
       }
       $personal_compras_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $personal_compras_val_str)
          {
             $personal_compras_val_str .= ", ";
          }
          $personal_compras_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $autoriza_req_val_str = "''";
   if (!empty($this->autoriza_req))
   {
       if (is_array($this->autoriza_req))
       {
           $Tmp_array = $this->autoriza_req;
       }
       else
       {
           $Tmp_array = explode(",", $this->autoriza_req);
       }
       $autoriza_req_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $autoriza_req_val_str)
          {
             $autoriza_req_val_str .= ", ";
          }
          $autoriza_req_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $autoriza_val_str = "";
   if (!empty($this->autoriza))
   {
       if (is_array($this->autoriza))
       {
           $Tmp_array = $this->autoriza;
       }
       else
       {
           $Tmp_array = explode(";", $this->autoriza);
       }
       $autoriza_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $autoriza_val_str)
          {
             $autoriza_val_str .= ", ";
          }
          $autoriza_val_str .= $Tmp_val_cmp;
       }
   }
   $permiso_crear_req_val_str = "";
   if (!empty($this->permiso_crear_req))
   {
       if (is_array($this->permiso_crear_req))
       {
           $Tmp_array = $this->permiso_crear_req;
       }
       else
       {
           $Tmp_array = explode(";", $this->permiso_crear_req);
       }
       $permiso_crear_req_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $permiso_crear_req_val_str)
          {
             $permiso_crear_req_val_str .= ", ";
          }
          $permiso_crear_req_val_str .= $Tmp_val_cmp;
       }
   }
   $aprobador_rq_val_str = "''";
   if (!empty($this->aprobador_rq))
   {
       if (is_array($this->aprobador_rq))
       {
           $Tmp_array = $this->aprobador_rq;
       }
       else
       {
           $Tmp_array = explode(",", $this->aprobador_rq);
       }
       $aprobador_rq_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $aprobador_rq_val_str)
          {
             $aprobador_rq_val_str .= ", ";
          }
          $aprobador_rq_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT codigoempresa, razonsocial FROM centrocostos WHERE codigoempresa = " . substr($this->Db->qstr($this->bodega_con), 1, -1) . " ORDER BY razonsocial";

   $this->dscto_gen = $old_value_dscto_gen;
   $this->valor_consignacion = $old_value_valor_consignacion;
   $this->departamento = $old_value_departamento;
   $this->municipio = $old_value_municipio;
   $this->ext = $old_value_ext;
   $this->num_personas = $old_value_num_personas;
   $this->bodega_inv = $old_value_bodega_inv;
   $this->bodega_con = $old_value_bodega_con;
   $this->resp_dev = $old_value_resp_dev;
   $this->resp_dev1 = $old_value_resp_dev1;
   $this->resp_cupos = $old_value_resp_cupos;
   $this->resp_cupos1 = $old_value_resp_cupos1;
   $this->vlr_max_inv = $old_value_vlr_max_inv;
   $this->margen_inv = $old_value_margen_inv;
   $this->codigoempresa = $old_value_codigoempresa;

   if ('' != $this->bodega_con)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_bodega_con'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_bodega_con])) ? $aLookup[0][$unformatted_value_bodega_con] : '';
$bodega_con_look = (isset($aLookup[0][$unformatted_value_bodega_con])) ? $aLookup[0][$unformatted_value_bodega_con] : '';
?>
<select id="id_ac_bodega_con" class="scFormObjectOdd sc-ui-autocomp-bodega_con css_bodega_con_obj sc-js-input"><?php if ('' != $unformatted_value_bodega_con) { ?><option value="<?php echo $unformatted_value_bodega_con ?>" selected><?php echo $sAutocompValue ?></option><?php } ?></select></span><?php } ?>
<span class="scFormPopupBubble" style="display: inline-block"><span class="scFormPopupTrigger"><?php echo nmButtonOutput($this->arr_buttons, "bfieldhelp", "return false;", "return false;", "", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
</span><table class="scFormPopup"><tbody><?php
if (isset($_SESSION['scriptcase']['reg_conf']['html_dir']) && $_SESSION['scriptcase']['reg_conf']['html_dir'] == " DIR='RTL'") {
?>
<tr><td class="scFormPopupTopRight scFormPopupCorner"></td><td class="scFormPopupTop"></td><td class="scFormPopupTopLeft scFormPopupCorner"></td></tr><tr><td class="scFormPopupRight"></td><td class="scFormPopupContent">Bodega donde se centralizara los articulos de Consumo</td><td class="scFormPopupLeft"></td></tr><tr><td class="scFormPopupBottomRight scFormPopupCorner"></td><td class="scFormPopupBottom"><img src="<?php echo $this->Ini->path_icones . '/' . $this->Ini->Bubble_tail; ?>" /></td><td class="scFormPopupBottomLeft scFormPopupCorner"></td></tr><?php
} else {
?>
<tr><td class="scFormPopupTopLeft scFormPopupCorner"></td><td class="scFormPopupTop"></td><td class="scFormPopupTopRight scFormPopupCorner"></td></tr><tr><td class="scFormPopupLeft"></td><td class="scFormPopupContent">Bodega donde se centralizara los articulos de Consumo</td><td class="scFormPopupRight"></td></tr><tr><td class="scFormPopupBottomLeft scFormPopupCorner"></td><td class="scFormPopupBottom"><img src="<?php echo $this->Ini->path_icones . '/' . $this->Ini->Bubble_tail; ?>" /></td><td class="scFormPopupBottomRight scFormPopupCorner"></td></tr><?php
}
?>
</tbody></table></span></td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_bodega_con_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_bodega_con_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['resolucion_compra']))
   {
       $this->nm_new_label['resolucion_compra'] = "Res. Doc. Soporte DIAN";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $resolucion_compra = $this->resolucion_compra;
   $sStyleHidden_resolucion_compra = '';
   if (isset($this->nmgp_cmp_hidden['resolucion_compra']) && $this->nmgp_cmp_hidden['resolucion_compra'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['resolucion_compra']);
       $sStyleHidden_resolucion_compra = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_resolucion_compra = 'display: none;';
   $sStyleReadInp_resolucion_compra = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['resolucion_compra']) && $this->nmgp_cmp_readonly['resolucion_compra'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['resolucion_compra']);
       $sStyleReadLab_resolucion_compra = '';
       $sStyleReadInp_resolucion_compra = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['resolucion_compra']) && $this->nmgp_cmp_hidden['resolucion_compra'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="resolucion_compra" value="<?php echo $this->form_encode_input($this->resolucion_compra) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_resolucion_compra_line" id="hidden_field_data_resolucion_compra" style="<?php echo $sStyleHidden_resolucion_compra; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_resolucion_compra_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_resolucion_compra_label" style=""><span id="id_label_resolucion_compra"><?php echo $this->nm_new_label['resolucion_compra']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["resolucion_compra"]) &&  $this->nmgp_cmp_readonly["resolucion_compra"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resolucion_compra']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resolucion_compra'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resolucion_compra']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resolucion_compra'] = array(); 
}
if ($this->codigoempresa != "")
{ 
   $this->nm_clear_val("codigoempresa");
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resolucion_compra']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resolucion_compra'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resolucion_compra']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resolucion_compra'] = array(); 
    }

   $old_value_dscto_gen = $this->dscto_gen;
   $old_value_valor_consignacion = $this->valor_consignacion;
   $old_value_departamento = $this->departamento;
   $old_value_municipio = $this->municipio;
   $old_value_ext = $this->ext;
   $old_value_num_personas = $this->num_personas;
   $old_value_bodega_inv = $this->bodega_inv;
   $old_value_bodega_con = $this->bodega_con;
   $old_value_resp_dev = $this->resp_dev;
   $old_value_resp_dev1 = $this->resp_dev1;
   $old_value_resp_cupos = $this->resp_cupos;
   $old_value_resp_cupos1 = $this->resp_cupos1;
   $old_value_vlr_max_inv = $this->vlr_max_inv;
   $old_value_margen_inv = $this->margen_inv;
   $old_value_codigoempresa = $this->codigoempresa;
   $this->nm_tira_formatacao();


   $unformatted_value_dscto_gen = $this->dscto_gen;
   $unformatted_value_valor_consignacion = $this->valor_consignacion;
   $unformatted_value_departamento = $this->departamento;
   $unformatted_value_municipio = $this->municipio;
   $unformatted_value_ext = $this->ext;
   $unformatted_value_num_personas = $this->num_personas;
   $unformatted_value_bodega_inv = $this->bodega_inv;
   $unformatted_value_bodega_con = $this->bodega_con;
   $unformatted_value_resp_dev = $this->resp_dev;
   $unformatted_value_resp_dev1 = $this->resp_dev1;
   $unformatted_value_resp_cupos = $this->resp_cupos;
   $unformatted_value_resp_cupos1 = $this->resp_cupos1;
   $unformatted_value_vlr_max_inv = $this->vlr_max_inv;
   $unformatted_value_margen_inv = $this->margen_inv;
   $unformatted_value_codigoempresa = $this->codigoempresa;

   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT id_factp, prefijo + ' - ' + resolucion  FROM factura_parametros  where idcentrocosto IN(0,$this->codigoempresa) and movimiento in (8) AND cast(consecutivo AS SIGNED) < cast(valor_final AS SIGNED) and fecha_vence >= DATE(NOW()) ORDER BY prefijo, resolucion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT id_factp, concat(prefijo,' - ',resolucion)  FROM factura_parametros  where idcentrocosto IN(0,$this->codigoempresa) and movimiento in (8) AND cast(consecutivo AS SIGNED) < cast(valor_final AS SIGNED) and fecha_vence >= DATE(NOW()) ORDER BY prefijo, resolucion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT id_factp, prefijo&' - '&resolucion  FROM factura_parametros  where idcentrocosto IN(0,$this->codigoempresa) and movimiento in (8) AND cast(consecutivo AS SIGNED) < cast(valor_final AS SIGNED) and fecha_vence >= DATE(NOW()) ORDER BY prefijo, resolucion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT id_factp, prefijo||' - '||resolucion  FROM factura_parametros  where idcentrocosto IN(0,$this->codigoempresa) and movimiento in (8) AND cast(consecutivo AS SIGNED) < cast(valor_final AS SIGNED) and fecha_vence >= DATE(NOW()) ORDER BY prefijo, resolucion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT id_factp, prefijo + ' - ' + resolucion  FROM factura_parametros  where idcentrocosto IN(0,$this->codigoempresa) and movimiento in (8) AND cast(consecutivo AS SIGNED) < cast(valor_final AS SIGNED) and fecha_vence >= DATE(NOW()) ORDER BY prefijo, resolucion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT id_factp, prefijo||' - '||resolucion  FROM factura_parametros  where idcentrocosto IN(0,$this->codigoempresa) and movimiento in (8) AND cast(consecutivo AS SIGNED) < cast(valor_final AS SIGNED) and fecha_vence >= DATE(NOW()) ORDER BY prefijo, resolucion";
   }
   else
   {
       $nm_comando = "SELECT id_factp, prefijo||' - '||resolucion  FROM factura_parametros  where idcentrocosto IN(0,$this->codigoempresa) and movimiento in (8) AND cast(consecutivo AS SIGNED) < cast(valor_final AS SIGNED) and fecha_vence >= DATE(NOW()) ORDER BY prefijo, resolucion";
   }

   $this->dscto_gen = $old_value_dscto_gen;
   $this->valor_consignacion = $old_value_valor_consignacion;
   $this->departamento = $old_value_departamento;
   $this->municipio = $old_value_municipio;
   $this->ext = $old_value_ext;
   $this->num_personas = $old_value_num_personas;
   $this->bodega_inv = $old_value_bodega_inv;
   $this->bodega_con = $old_value_bodega_con;
   $this->resp_dev = $old_value_resp_dev;
   $this->resp_dev1 = $old_value_resp_dev1;
   $this->resp_cupos = $old_value_resp_cupos;
   $this->resp_cupos1 = $old_value_resp_cupos1;
   $this->vlr_max_inv = $old_value_vlr_max_inv;
   $this->margen_inv = $old_value_margen_inv;
   $this->codigoempresa = $old_value_codigoempresa;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resolucion_compra'][] = $rs->fields[0];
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
   $resolucion_compra_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->resolucion_compra_1))
          {
              foreach ($this->resolucion_compra_1 as $tmp_resolucion_compra)
              {
                  if (trim($tmp_resolucion_compra) === trim($cadaselect[1])) { $resolucion_compra_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->resolucion_compra) === trim($cadaselect[1])) { $resolucion_compra_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="resolucion_compra" value="<?php echo $this->form_encode_input($resolucion_compra) . "\">" . $resolucion_compra_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_resolucion_compra();
   $x = 0 ; 
   $resolucion_compra_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->resolucion_compra_1))
          {
              foreach ($this->resolucion_compra_1 as $tmp_resolucion_compra)
              {
                  if (trim($tmp_resolucion_compra) === trim($cadaselect[1])) { $resolucion_compra_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->resolucion_compra) === trim($cadaselect[1])) { $resolucion_compra_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($resolucion_compra_look))
          {
              $resolucion_compra_look = $this->resolucion_compra;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_resolucion_compra\" class=\"css_resolucion_compra_line\" style=\"" .  $sStyleReadLab_resolucion_compra . "\">" . $this->form_format_readonly("resolucion_compra", $this->form_encode_input($resolucion_compra_look)) . "</span><span id=\"id_read_off_resolucion_compra\" class=\"css_read_off_resolucion_compra" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_resolucion_compra . "\">";
   echo " <span id=\"idAjaxSelect_resolucion_compra\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_resolucion_compra_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_resolucion_compra\" name=\"resolucion_compra\" size=\"1\" alt=\"{type: 'select', enterTab: true}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resolucion_compra'][] = ''; 
   echo "  <option value=\"\">" . str_replace("<", "&lt;"," ") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->resolucion_compra) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->resolucion_compra)) 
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
<span style="display: inline-block"><?php echo nmButtonOutput($this->arr_buttons, "bfieldhelp", "nm_mostra_mens('resolucion_compra')", "nm_mostra_mens('resolucion_compra')", "", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
</span></td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_resolucion_compra_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_resolucion_compra_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_resolucion_compra_dumb = ('' == $sStyleHidden_resolucion_compra) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_resolucion_compra_dumb" style="<?php echo $sStyleHidden_resolucion_compra_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_8"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_8"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_8" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;">   <tr>


    <TD colspan="1" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf8\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_col . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;\" class=\"scFormBlockAlign\">"; } ?>TEXTO PIE DOCUMENTO<?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "</td></tr></table>"; } ?></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['piecoti']))
    {
        $this->nm_new_label['piecoti'] = "Seleccionar texto:";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $piecoti = $this->piecoti;
   $sStyleHidden_piecoti = '';
   if (isset($this->nmgp_cmp_hidden['piecoti']) && $this->nmgp_cmp_hidden['piecoti'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['piecoti']);
       $sStyleHidden_piecoti = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_piecoti = 'display: none;';
   $sStyleReadInp_piecoti = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['piecoti']) && $this->nmgp_cmp_readonly['piecoti'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['piecoti']);
       $sStyleReadLab_piecoti = '';
       $sStyleReadInp_piecoti = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['piecoti']) && $this->nmgp_cmp_hidden['piecoti'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="piecoti" value="<?php echo $this->form_encode_input($piecoti) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_piecoti_line" id="hidden_field_data_piecoti" style="<?php echo $sStyleHidden_piecoti; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_piecoti_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_piecoti_label" style=""><span id="id_label_piecoti"><?php echo $this->nm_new_label['piecoti']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["piecoti"]) &&  $this->nmgp_cmp_readonly["piecoti"] == "on") { 

 if ("0" == $this->piecoti) { $piecoti_look = "Llinea de negocio";} 
 if ("1" == $this->piecoti) { $piecoti_look = "Sede";} 
?>
<input type="hidden" name="piecoti" value="<?php echo $this->form_encode_input($piecoti) . "\">" . $piecoti_look . ""; ?>
<?php } else { ?>

<?php

 if ("0" == $this->piecoti) { $piecoti_look = "Llinea de negocio";} 
 if ("1" == $this->piecoti) { $piecoti_look = "Sede";} 
?>
<span id="id_read_on_piecoti"  class="css_piecoti_line" style="<?php echo $sStyleReadLab_piecoti; ?>"><?php echo $this->form_format_readonly("piecoti", $this->form_encode_input($piecoti_look)); ?></span><span id="id_read_off_piecoti" class="css_read_off_piecoti css_piecoti_line" style="<?php echo $sStyleReadInp_piecoti; ?>"><div id="idAjaxRadio_piecoti" style="display: inline-block"  class="css_piecoti_line">
<TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_piecoti_line"> <div class="sc radio">
<?php $tempOptionId = "id-opt-piecoti" . $sc_seq_vert . "-1"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-piecoti sc-ui-radio-piecoti sc-js-input" type=radio name="piecoti" value="0"
 alt="{type: 'radio', enterTab: true}"<?php $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_piecoti'][] = '0'; ?>
<?php  if ("0" == $this->piecoti)  { echo " checked" ;} ?><?php  if (empty($this->piecoti)) { echo " checked" ;} ?>  onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">Llinea de negocio</label> </div>
</TD>
  <TD class="scFormDataFontOdd css_piecoti_line"> <div class="sc radio">
<?php $tempOptionId = "id-opt-piecoti" . $sc_seq_vert . "-2"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-piecoti sc-ui-radio-piecoti sc-js-input" type=radio name="piecoti" value="1"
 alt="{type: 'radio', enterTab: true}"<?php $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_piecoti'][] = '1'; ?>
<?php  if ("1" == $this->piecoti)  { echo " checked" ;} ?>  onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">Sede</label> </div>
</TD>
</TR></TABLE>
</div>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_piecoti_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_piecoti_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['piepos']))
    {
        $this->nm_new_label['piepos'] = "Seleccionar texto:";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $piepos = $this->piepos;
   $sStyleHidden_piepos = '';
   if (isset($this->nmgp_cmp_hidden['piepos']) && $this->nmgp_cmp_hidden['piepos'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['piepos']);
       $sStyleHidden_piepos = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_piepos = 'display: none;';
   $sStyleReadInp_piepos = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['piepos']) && $this->nmgp_cmp_readonly['piepos'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['piepos']);
       $sStyleReadLab_piepos = '';
       $sStyleReadInp_piepos = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['piepos']) && $this->nmgp_cmp_hidden['piepos'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="piepos" value="<?php echo $this->form_encode_input($piepos) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_piepos_line" id="hidden_field_data_piepos" style="<?php echo $sStyleHidden_piepos; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_piepos_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_piepos_label" style=""><span id="id_label_piepos"><?php echo $this->nm_new_label['piepos']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["piepos"]) &&  $this->nmgp_cmp_readonly["piepos"] == "on") { 

 if ("0" == $this->piepos) { $piepos_look = "Linea de negocio";} 
 if ("1" == $this->piepos) { $piepos_look = "Sede";} 
?>
<input type="hidden" name="piepos" value="<?php echo $this->form_encode_input($piepos) . "\">" . $piepos_look . ""; ?>
<?php } else { ?>

<?php

 if ("0" == $this->piepos) { $piepos_look = "Linea de negocio";} 
 if ("1" == $this->piepos) { $piepos_look = "Sede";} 
?>
<span id="id_read_on_piepos"  class="css_piepos_line" style="<?php echo $sStyleReadLab_piepos; ?>"><?php echo $this->form_format_readonly("piepos", $this->form_encode_input($piepos_look)); ?></span><span id="id_read_off_piepos" class="css_read_off_piepos css_piepos_line" style="<?php echo $sStyleReadInp_piepos; ?>"><div id="idAjaxRadio_piepos" style="display: inline-block"  class="css_piepos_line">
<TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_piepos_line"> <div class="sc radio">
<?php $tempOptionId = "id-opt-piepos" . $sc_seq_vert . "-1"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-piepos sc-ui-radio-piepos sc-js-input" type=radio name="piepos" value="0"
 alt="{type: 'radio', enterTab: true}"<?php $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_piepos'][] = '0'; ?>
<?php  if ("0" == $this->piepos)  { echo " checked" ;} ?><?php  if (empty($this->piepos)) { echo " checked" ;} ?>  onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">Linea de negocio</label> </div>
</TD>
  <TD class="scFormDataFontOdd css_piepos_line"> <div class="sc radio">
<?php $tempOptionId = "id-opt-piepos" . $sc_seq_vert . "-2"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-piepos sc-ui-radio-piepos sc-js-input" type=radio name="piepos" value="1"
 alt="{type: 'radio', enterTab: true}"<?php $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_piepos'][] = '1'; ?>
<?php  if ("1" == $this->piepos)  { echo " checked" ;} ?>  onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">Sede</label> </div>
</TD>
</TR></TABLE>
</div>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_piepos_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_piepos_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['piepdf']))
    {
        $this->nm_new_label['piepdf'] = "Seleccionar texto:";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $piepdf = $this->piepdf;
   $sStyleHidden_piepdf = '';
   if (isset($this->nmgp_cmp_hidden['piepdf']) && $this->nmgp_cmp_hidden['piepdf'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['piepdf']);
       $sStyleHidden_piepdf = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_piepdf = 'display: none;';
   $sStyleReadInp_piepdf = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['piepdf']) && $this->nmgp_cmp_readonly['piepdf'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['piepdf']);
       $sStyleReadLab_piepdf = '';
       $sStyleReadInp_piepdf = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['piepdf']) && $this->nmgp_cmp_hidden['piepdf'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="piepdf" value="<?php echo $this->form_encode_input($piepdf) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_piepdf_line" id="hidden_field_data_piepdf" style="<?php echo $sStyleHidden_piepdf; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_piepdf_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_piepdf_label" style=""><span id="id_label_piepdf"><?php echo $this->nm_new_label['piepdf']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["piepdf"]) &&  $this->nmgp_cmp_readonly["piepdf"] == "on") { 

 if ("0" == $this->piepdf) { $piepdf_look = "Linea de negocio";} 
 if ("1" == $this->piepdf) { $piepdf_look = "Sede";} 
?>
<input type="hidden" name="piepdf" value="<?php echo $this->form_encode_input($piepdf) . "\">" . $piepdf_look . ""; ?>
<?php } else { ?>

<?php

 if ("0" == $this->piepdf) { $piepdf_look = "Linea de negocio";} 
 if ("1" == $this->piepdf) { $piepdf_look = "Sede";} 
?>
<span id="id_read_on_piepdf"  class="css_piepdf_line" style="<?php echo $sStyleReadLab_piepdf; ?>"><?php echo $this->form_format_readonly("piepdf", $this->form_encode_input($piepdf_look)); ?></span><span id="id_read_off_piepdf" class="css_read_off_piepdf css_piepdf_line" style="<?php echo $sStyleReadInp_piepdf; ?>"><div id="idAjaxRadio_piepdf" style="display: inline-block"  class="css_piepdf_line">
<TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_piepdf_line"> <div class="sc radio">
<?php $tempOptionId = "id-opt-piepdf" . $sc_seq_vert . "-1"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-piepdf sc-ui-radio-piepdf sc-js-input" type=radio name="piepdf" value="0"
 alt="{type: 'radio', enterTab: true}"<?php $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_piepdf'][] = '0'; ?>
<?php  if ("0" == $this->piepdf)  { echo " checked" ;} ?><?php  if (empty($this->piepdf)) { echo " checked" ;} ?>  onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">Linea de negocio</label> </div>
</TD>
  <TD class="scFormDataFontOdd css_piepdf_line"> <div class="sc radio">
<?php $tempOptionId = "id-opt-piepdf" . $sc_seq_vert . "-2"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-piepdf sc-ui-radio-piepdf sc-js-input" type=radio name="piepdf" value="1"
 alt="{type: 'radio', enterTab: true}"<?php $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_piepdf'][] = '1'; ?>
<?php  if ("1" == $this->piepdf)  { echo " checked" ;} ?>  onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">Sede</label> </div>
</TD>
</TR></TABLE>
</div>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_piepdf_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_piepdf_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['pie_cotizacion']))
    {
        $this->nm_new_label['pie_cotizacion'] = "Texto pie cotización";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $pie_cotizacion = $this->pie_cotizacion;
   $sStyleHidden_pie_cotizacion = '';
   if (isset($this->nmgp_cmp_hidden['pie_cotizacion']) && $this->nmgp_cmp_hidden['pie_cotizacion'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['pie_cotizacion']);
       $sStyleHidden_pie_cotizacion = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_pie_cotizacion = 'display: none;';
   $sStyleReadInp_pie_cotizacion = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['pie_cotizacion']) && $this->nmgp_cmp_readonly['pie_cotizacion'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['pie_cotizacion']);
       $sStyleReadLab_pie_cotizacion = '';
       $sStyleReadInp_pie_cotizacion = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['pie_cotizacion']) && $this->nmgp_cmp_hidden['pie_cotizacion'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="pie_cotizacion" value="<?php echo $this->form_encode_input($pie_cotizacion) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_pie_cotizacion_line" id="hidden_field_data_pie_cotizacion" style="<?php echo $sStyleHidden_pie_cotizacion; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_pie_cotizacion_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_pie_cotizacion_label" style=""><span id="id_label_pie_cotizacion"><?php echo $this->nm_new_label['pie_cotizacion']; ?></span></span><br>
<?php
$pie_cotizacion_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($pie_cotizacion));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["pie_cotizacion"]) &&  $this->nmgp_cmp_readonly["pie_cotizacion"] == "on") { 

 ?>
<input type="hidden" name="pie_cotizacion" value="<?php echo $this->form_encode_input($pie_cotizacion) . "\">" . $pie_cotizacion_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_pie_cotizacion" class="sc-ui-readonly-pie_cotizacion css_pie_cotizacion_line" style="<?php echo $sStyleReadLab_pie_cotizacion; ?>"><?php echo $this->form_format_readonly("pie_cotizacion", $this->form_encode_input($pie_cotizacion_val)); ?></span><span id="id_read_off_pie_cotizacion" class="css_read_off_pie_cotizacion<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_pie_cotizacion; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_pie_cotizacion_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="pie_cotizacion" id="id_sc_field_pie_cotizacion" rows="2" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $pie_cotizacion; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_pie_cotizacion_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_pie_cotizacion_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['pie_facturapos']))
    {
        $this->nm_new_label['pie_facturapos'] = "Texto pie de factura pos (tirilla)";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $pie_facturapos = $this->pie_facturapos;
   $sStyleHidden_pie_facturapos = '';
   if (isset($this->nmgp_cmp_hidden['pie_facturapos']) && $this->nmgp_cmp_hidden['pie_facturapos'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['pie_facturapos']);
       $sStyleHidden_pie_facturapos = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_pie_facturapos = 'display: none;';
   $sStyleReadInp_pie_facturapos = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['pie_facturapos']) && $this->nmgp_cmp_readonly['pie_facturapos'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['pie_facturapos']);
       $sStyleReadLab_pie_facturapos = '';
       $sStyleReadInp_pie_facturapos = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['pie_facturapos']) && $this->nmgp_cmp_hidden['pie_facturapos'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="pie_facturapos" value="<?php echo $this->form_encode_input($pie_facturapos) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_pie_facturapos_line" id="hidden_field_data_pie_facturapos" style="<?php echo $sStyleHidden_pie_facturapos; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_pie_facturapos_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_pie_facturapos_label" style=""><span id="id_label_pie_facturapos"><?php echo $this->nm_new_label['pie_facturapos']; ?></span></span><br>
<?php
$pie_facturapos_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($pie_facturapos));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["pie_facturapos"]) &&  $this->nmgp_cmp_readonly["pie_facturapos"] == "on") { 

 ?>
<input type="hidden" name="pie_facturapos" value="<?php echo $this->form_encode_input($pie_facturapos) . "\">" . $pie_facturapos_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_pie_facturapos" class="sc-ui-readonly-pie_facturapos css_pie_facturapos_line" style="<?php echo $sStyleReadLab_pie_facturapos; ?>"><?php echo $this->form_format_readonly("pie_facturapos", $this->form_encode_input($pie_facturapos_val)); ?></span><span id="id_read_off_pie_facturapos" class="css_read_off_pie_facturapos<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_pie_facturapos; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_pie_facturapos_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="pie_facturapos" id="id_sc_field_pie_facturapos" rows="2" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $pie_facturapos; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_pie_facturapos_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_pie_facturapos_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['pie_facturapdf']))
    {
        $this->nm_new_label['pie_facturapdf'] = "Texto pie de factura pdf";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $pie_facturapdf = $this->pie_facturapdf;
   $sStyleHidden_pie_facturapdf = '';
   if (isset($this->nmgp_cmp_hidden['pie_facturapdf']) && $this->nmgp_cmp_hidden['pie_facturapdf'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['pie_facturapdf']);
       $sStyleHidden_pie_facturapdf = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_pie_facturapdf = 'display: none;';
   $sStyleReadInp_pie_facturapdf = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['pie_facturapdf']) && $this->nmgp_cmp_readonly['pie_facturapdf'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['pie_facturapdf']);
       $sStyleReadLab_pie_facturapdf = '';
       $sStyleReadInp_pie_facturapdf = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['pie_facturapdf']) && $this->nmgp_cmp_hidden['pie_facturapdf'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="pie_facturapdf" value="<?php echo $this->form_encode_input($pie_facturapdf) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_pie_facturapdf_line" id="hidden_field_data_pie_facturapdf" style="<?php echo $sStyleHidden_pie_facturapdf; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_pie_facturapdf_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_pie_facturapdf_label" style=""><span id="id_label_pie_facturapdf"><?php echo $this->nm_new_label['pie_facturapdf']; ?></span></span><br>
<?php
$pie_facturapdf_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($pie_facturapdf));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["pie_facturapdf"]) &&  $this->nmgp_cmp_readonly["pie_facturapdf"] == "on") { 

 ?>
<input type="hidden" name="pie_facturapdf" value="<?php echo $this->form_encode_input($pie_facturapdf) . "\">" . $pie_facturapdf_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_pie_facturapdf" class="sc-ui-readonly-pie_facturapdf css_pie_facturapdf_line" style="<?php echo $sStyleReadLab_pie_facturapdf; ?>"><?php echo $this->form_format_readonly("pie_facturapdf", $this->form_encode_input($pie_facturapdf_val)); ?></span><span id="id_read_off_pie_facturapdf" class="css_read_off_pie_facturapdf<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_pie_facturapdf; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_pie_facturapdf_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="pie_facturapdf" id="id_sc_field_pie_facturapdf" rows="2" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $pie_facturapdf; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_pie_facturapdf_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_pie_facturapdf_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_pie_facturapdf_dumb = ('' == $sStyleHidden_pie_facturapdf) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_pie_facturapdf_dumb" style="<?php echo $sStyleHidden_pie_facturapdf_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_9"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_9"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_9" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;">   <tr>


    <TD colspan="1" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf9\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_col . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;\" class=\"scFormBlockAlign\">"; } ?>RESPONSABLE ANULACION DE DOCUMENTOS (Notificaciones)<?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "</td></tr></table>"; } ?></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['resp_autorizacion']))
   {
       $this->nm_new_label['resp_autorizacion'] = "Resp. Autorización 1";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $resp_autorizacion = $this->resp_autorizacion;
   $sStyleHidden_resp_autorizacion = '';
   if (isset($this->nmgp_cmp_hidden['resp_autorizacion']) && $this->nmgp_cmp_hidden['resp_autorizacion'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['resp_autorizacion']);
       $sStyleHidden_resp_autorizacion = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_resp_autorizacion = 'display: none;';
   $sStyleReadInp_resp_autorizacion = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['resp_autorizacion']) && $this->nmgp_cmp_readonly['resp_autorizacion'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['resp_autorizacion']);
       $sStyleReadLab_resp_autorizacion = '';
       $sStyleReadInp_resp_autorizacion = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['resp_autorizacion']) && $this->nmgp_cmp_hidden['resp_autorizacion'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="resp_autorizacion" value="<?php echo $this->form_encode_input($this->resp_autorizacion) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_resp_autorizacion_line" id="hidden_field_data_resp_autorizacion" style="<?php echo $sStyleHidden_resp_autorizacion; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_resp_autorizacion_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_resp_autorizacion_label" style=""><span id="id_label_resp_autorizacion"><?php echo $this->nm_new_label['resp_autorizacion']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["resp_autorizacion"]) &&  $this->nmgp_cmp_readonly["resp_autorizacion"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_autorizacion']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_autorizacion'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_autorizacion']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_autorizacion'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_autorizacion']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_autorizacion'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_autorizacion']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_autorizacion'] = array(); 
    }

   $old_value_dscto_gen = $this->dscto_gen;
   $old_value_valor_consignacion = $this->valor_consignacion;
   $old_value_departamento = $this->departamento;
   $old_value_municipio = $this->municipio;
   $old_value_ext = $this->ext;
   $old_value_num_personas = $this->num_personas;
   $old_value_bodega_inv = $this->bodega_inv;
   $old_value_bodega_con = $this->bodega_con;
   $old_value_resp_dev = $this->resp_dev;
   $old_value_resp_dev1 = $this->resp_dev1;
   $old_value_resp_cupos = $this->resp_cupos;
   $old_value_resp_cupos1 = $this->resp_cupos1;
   $old_value_vlr_max_inv = $this->vlr_max_inv;
   $old_value_margen_inv = $this->margen_inv;
   $old_value_codigoempresa = $this->codigoempresa;
   $this->nm_tira_formatacao();


   $unformatted_value_dscto_gen = $this->dscto_gen;
   $unformatted_value_valor_consignacion = $this->valor_consignacion;
   $unformatted_value_departamento = $this->departamento;
   $unformatted_value_municipio = $this->municipio;
   $unformatted_value_ext = $this->ext;
   $unformatted_value_num_personas = $this->num_personas;
   $unformatted_value_bodega_inv = $this->bodega_inv;
   $unformatted_value_bodega_con = $this->bodega_con;
   $unformatted_value_resp_dev = $this->resp_dev;
   $unformatted_value_resp_dev1 = $this->resp_dev1;
   $unformatted_value_resp_cupos = $this->resp_cupos;
   $unformatted_value_resp_cupos1 = $this->resp_cupos1;
   $unformatted_value_vlr_max_inv = $this->vlr_max_inv;
   $unformatted_value_margen_inv = $this->margen_inv;
   $unformatted_value_codigoempresa = $this->codigoempresa;

   $nm_comando = "SELECT login, if (int_ext>0, (SELECT razonsocial FROM terceros where id=nom_ext) , (SELECT concat(primer_nombre,' ', segundo_nombre,' ', primer_apellido,' ',segundo_apellido) FROM empleados where id_t=name and activo = 1) ) FROM sec_users where active ='Y' AND login != 'admin'";

   $this->dscto_gen = $old_value_dscto_gen;
   $this->valor_consignacion = $old_value_valor_consignacion;
   $this->departamento = $old_value_departamento;
   $this->municipio = $old_value_municipio;
   $this->ext = $old_value_ext;
   $this->num_personas = $old_value_num_personas;
   $this->bodega_inv = $old_value_bodega_inv;
   $this->bodega_con = $old_value_bodega_con;
   $this->resp_dev = $old_value_resp_dev;
   $this->resp_dev1 = $old_value_resp_dev1;
   $this->resp_cupos = $old_value_resp_cupos;
   $this->resp_cupos1 = $old_value_resp_cupos1;
   $this->vlr_max_inv = $old_value_vlr_max_inv;
   $this->margen_inv = $old_value_margen_inv;
   $this->codigoempresa = $old_value_codigoempresa;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $nmgp_def_dados .= $rs->fields[0] . " --> " . $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_autorizacion'][] = $rs->fields[0];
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
   $resp_autorizacion_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->resp_autorizacion_1))
          {
              foreach ($this->resp_autorizacion_1 as $tmp_resp_autorizacion)
              {
                  if (trim($tmp_resp_autorizacion) === trim($cadaselect[1])) { $resp_autorizacion_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->resp_autorizacion) === trim($cadaselect[1])) { $resp_autorizacion_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="resp_autorizacion" value="<?php echo $this->form_encode_input($resp_autorizacion) . "\">" . $resp_autorizacion_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_resp_autorizacion();
   $x = 0 ; 
   $resp_autorizacion_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->resp_autorizacion_1))
          {
              foreach ($this->resp_autorizacion_1 as $tmp_resp_autorizacion)
              {
                  if (trim($tmp_resp_autorizacion) === trim($cadaselect[1])) { $resp_autorizacion_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->resp_autorizacion) === trim($cadaselect[1])) { $resp_autorizacion_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($resp_autorizacion_look))
          {
              $resp_autorizacion_look = $this->resp_autorizacion;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_resp_autorizacion\" class=\"css_resp_autorizacion_line\" style=\"" .  $sStyleReadLab_resp_autorizacion . "\">" . $this->form_format_readonly("resp_autorizacion", $this->form_encode_input($resp_autorizacion_look)) . "</span><span id=\"id_read_off_resp_autorizacion\" class=\"css_read_off_resp_autorizacion" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_resp_autorizacion . "\">";
   echo " <span id=\"idAjaxSelect_resp_autorizacion\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_resp_autorizacion_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_resp_autorizacion\" name=\"resp_autorizacion\" size=\"1\" alt=\"{type: 'select', enterTab: true}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_autorizacion'][] = ''; 
   echo "  <option value=\"\">" . str_replace("<", "&lt;"," ") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->resp_autorizacion) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->resp_autorizacion)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_resp_autorizacion_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_resp_autorizacion_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['resp_autorizacion1']))
   {
       $this->nm_new_label['resp_autorizacion1'] = "Resp. Autorizacion 2";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $resp_autorizacion1 = $this->resp_autorizacion1;
   $sStyleHidden_resp_autorizacion1 = '';
   if (isset($this->nmgp_cmp_hidden['resp_autorizacion1']) && $this->nmgp_cmp_hidden['resp_autorizacion1'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['resp_autorizacion1']);
       $sStyleHidden_resp_autorizacion1 = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_resp_autorizacion1 = 'display: none;';
   $sStyleReadInp_resp_autorizacion1 = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['resp_autorizacion1']) && $this->nmgp_cmp_readonly['resp_autorizacion1'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['resp_autorizacion1']);
       $sStyleReadLab_resp_autorizacion1 = '';
       $sStyleReadInp_resp_autorizacion1 = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['resp_autorizacion1']) && $this->nmgp_cmp_hidden['resp_autorizacion1'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="resp_autorizacion1" value="<?php echo $this->form_encode_input($this->resp_autorizacion1) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_resp_autorizacion1_line" id="hidden_field_data_resp_autorizacion1" style="<?php echo $sStyleHidden_resp_autorizacion1; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_resp_autorizacion1_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_resp_autorizacion1_label" style=""><span id="id_label_resp_autorizacion1"><?php echo $this->nm_new_label['resp_autorizacion1']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["resp_autorizacion1"]) &&  $this->nmgp_cmp_readonly["resp_autorizacion1"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_autorizacion1']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_autorizacion1'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_autorizacion1']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_autorizacion1'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_autorizacion1']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_autorizacion1'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_autorizacion1']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_autorizacion1'] = array(); 
    }

   $old_value_dscto_gen = $this->dscto_gen;
   $old_value_valor_consignacion = $this->valor_consignacion;
   $old_value_departamento = $this->departamento;
   $old_value_municipio = $this->municipio;
   $old_value_ext = $this->ext;
   $old_value_num_personas = $this->num_personas;
   $old_value_bodega_inv = $this->bodega_inv;
   $old_value_bodega_con = $this->bodega_con;
   $old_value_resp_dev = $this->resp_dev;
   $old_value_resp_dev1 = $this->resp_dev1;
   $old_value_resp_cupos = $this->resp_cupos;
   $old_value_resp_cupos1 = $this->resp_cupos1;
   $old_value_vlr_max_inv = $this->vlr_max_inv;
   $old_value_margen_inv = $this->margen_inv;
   $old_value_codigoempresa = $this->codigoempresa;
   $this->nm_tira_formatacao();


   $unformatted_value_dscto_gen = $this->dscto_gen;
   $unformatted_value_valor_consignacion = $this->valor_consignacion;
   $unformatted_value_departamento = $this->departamento;
   $unformatted_value_municipio = $this->municipio;
   $unformatted_value_ext = $this->ext;
   $unformatted_value_num_personas = $this->num_personas;
   $unformatted_value_bodega_inv = $this->bodega_inv;
   $unformatted_value_bodega_con = $this->bodega_con;
   $unformatted_value_resp_dev = $this->resp_dev;
   $unformatted_value_resp_dev1 = $this->resp_dev1;
   $unformatted_value_resp_cupos = $this->resp_cupos;
   $unformatted_value_resp_cupos1 = $this->resp_cupos1;
   $unformatted_value_vlr_max_inv = $this->vlr_max_inv;
   $unformatted_value_margen_inv = $this->margen_inv;
   $unformatted_value_codigoempresa = $this->codigoempresa;

   $nm_comando = "SELECT login, if (int_ext>0, (SELECT razonsocial FROM terceros where id=nom_ext) , (SELECT concat(primer_nombre,' ', segundo_nombre,' ', primer_apellido,' ',segundo_apellido) FROM empleados where id_t=name and activo = 1) ) FROM sec_users where active ='Y' AND login != 'admin'";

   $this->dscto_gen = $old_value_dscto_gen;
   $this->valor_consignacion = $old_value_valor_consignacion;
   $this->departamento = $old_value_departamento;
   $this->municipio = $old_value_municipio;
   $this->ext = $old_value_ext;
   $this->num_personas = $old_value_num_personas;
   $this->bodega_inv = $old_value_bodega_inv;
   $this->bodega_con = $old_value_bodega_con;
   $this->resp_dev = $old_value_resp_dev;
   $this->resp_dev1 = $old_value_resp_dev1;
   $this->resp_cupos = $old_value_resp_cupos;
   $this->resp_cupos1 = $old_value_resp_cupos1;
   $this->vlr_max_inv = $old_value_vlr_max_inv;
   $this->margen_inv = $old_value_margen_inv;
   $this->codigoempresa = $old_value_codigoempresa;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $nmgp_def_dados .= $rs->fields[0] . " --> " . $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_autorizacion1'][] = $rs->fields[0];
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
   $resp_autorizacion1_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->resp_autorizacion1_1))
          {
              foreach ($this->resp_autorizacion1_1 as $tmp_resp_autorizacion1)
              {
                  if (trim($tmp_resp_autorizacion1) === trim($cadaselect[1])) { $resp_autorizacion1_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->resp_autorizacion1) === trim($cadaselect[1])) { $resp_autorizacion1_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="resp_autorizacion1" value="<?php echo $this->form_encode_input($resp_autorizacion1) . "\">" . $resp_autorizacion1_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_resp_autorizacion1();
   $x = 0 ; 
   $resp_autorizacion1_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->resp_autorizacion1_1))
          {
              foreach ($this->resp_autorizacion1_1 as $tmp_resp_autorizacion1)
              {
                  if (trim($tmp_resp_autorizacion1) === trim($cadaselect[1])) { $resp_autorizacion1_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->resp_autorizacion1) === trim($cadaselect[1])) { $resp_autorizacion1_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($resp_autorizacion1_look))
          {
              $resp_autorizacion1_look = $this->resp_autorizacion1;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_resp_autorizacion1\" class=\"css_resp_autorizacion1_line\" style=\"" .  $sStyleReadLab_resp_autorizacion1 . "\">" . $this->form_format_readonly("resp_autorizacion1", $this->form_encode_input($resp_autorizacion1_look)) . "</span><span id=\"id_read_off_resp_autorizacion1\" class=\"css_read_off_resp_autorizacion1" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_resp_autorizacion1 . "\">";
   echo " <span id=\"idAjaxSelect_resp_autorizacion1\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_resp_autorizacion1_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_resp_autorizacion1\" name=\"resp_autorizacion1\" size=\"1\" alt=\"{type: 'select', enterTab: true}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_autorizacion1'][] = ''; 
   echo "  <option value=\"\">" . str_replace("<", "&lt;"," ") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->resp_autorizacion1) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->resp_autorizacion1)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_resp_autorizacion1_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_resp_autorizacion1_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_resp_autorizacion1_dumb = ('' == $sStyleHidden_resp_autorizacion1) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_resp_autorizacion1_dumb" style="<?php echo $sStyleHidden_resp_autorizacion1_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_10"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_10"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_10" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;">   <tr>


    <TD colspan="1" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf10\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_col . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;\" class=\"scFormBlockAlign\">"; } ?>RESPONSABLE DEVOLUCION VENTA (Notificaciones)<?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "</td></tr></table>"; } ?></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['resp_dev']))
    {
        $this->nm_new_label['resp_dev'] = "Resp. Devolución 1";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $resp_dev = $this->resp_dev;
   $sStyleHidden_resp_dev = '';
   if (isset($this->nmgp_cmp_hidden['resp_dev']) && $this->nmgp_cmp_hidden['resp_dev'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['resp_dev']);
       $sStyleHidden_resp_dev = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_resp_dev = 'display: none;';
   $sStyleReadInp_resp_dev = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['resp_dev']) && $this->nmgp_cmp_readonly['resp_dev'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['resp_dev']);
       $sStyleReadLab_resp_dev = '';
       $sStyleReadInp_resp_dev = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['resp_dev']) && $this->nmgp_cmp_hidden['resp_dev'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="resp_dev" value="<?php echo $this->form_encode_input($resp_dev) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_resp_dev_line" id="hidden_field_data_resp_dev" style="<?php echo $sStyleHidden_resp_dev; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_resp_dev_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_resp_dev_label" style=""><span id="id_label_resp_dev"><?php echo $this->nm_new_label['resp_dev']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["resp_dev"]) &&  $this->nmgp_cmp_readonly["resp_dev"] == "on") { 

 ?>
<input type="hidden" name="resp_dev" value="<?php echo $this->form_encode_input($resp_dev) . "\">" . $resp_dev . ""; ?>
<?php } else { ?>

<?php
$aRecData['resp_dev'] = $this->resp_dev;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_dev']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_dev'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_dev']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_dev'] = array(); 
    }

   $old_value_dscto_gen = $this->dscto_gen;
   $old_value_valor_consignacion = $this->valor_consignacion;
   $old_value_departamento = $this->departamento;
   $old_value_municipio = $this->municipio;
   $old_value_ext = $this->ext;
   $old_value_num_personas = $this->num_personas;
   $old_value_bodega_inv = $this->bodega_inv;
   $old_value_bodega_con = $this->bodega_con;
   $old_value_resp_dev = $this->resp_dev;
   $old_value_resp_dev1 = $this->resp_dev1;
   $old_value_resp_cupos = $this->resp_cupos;
   $old_value_resp_cupos1 = $this->resp_cupos1;
   $old_value_vlr_max_inv = $this->vlr_max_inv;
   $old_value_margen_inv = $this->margen_inv;
   $old_value_codigoempresa = $this->codigoempresa;
   $this->nm_tira_formatacao();

   $this->nm_clear_val("resp_dev");

   $unformatted_value_dscto_gen = $this->dscto_gen;
   $unformatted_value_valor_consignacion = $this->valor_consignacion;
   $unformatted_value_departamento = $this->departamento;
   $unformatted_value_municipio = $this->municipio;
   $unformatted_value_ext = $this->ext;
   $unformatted_value_num_personas = $this->num_personas;
   $unformatted_value_bodega_inv = $this->bodega_inv;
   $unformatted_value_bodega_con = $this->bodega_con;
   $unformatted_value_resp_dev = $this->resp_dev;
   $unformatted_value_resp_dev1 = $this->resp_dev1;
   $unformatted_value_resp_cupos = $this->resp_cupos;
   $unformatted_value_resp_cupos1 = $this->resp_cupos1;
   $unformatted_value_vlr_max_inv = $this->vlr_max_inv;
   $unformatted_value_margen_inv = $this->margen_inv;
   $unformatted_value_codigoempresa = $this->codigoempresa;

   $nm_comando = "select name, (SELECT concat(primer_nombre,' ', segundo_nombre,' ', primer_apellido,' ',segundo_apellido) FROM empleados where id_t=name and activo = 1) from (SELECT name, (SELECT concat(primer_nombre,' ', segundo_nombre,' ', primer_apellido,' ',segundo_apellido) FROM empleados where id_t=name and activo = 1)  FROM sec_users where name >=1 ORDER BY name) nm_sel_esp  WHERE name = " . substr($this->Db->qstr($this->resp_dev), 1, -1) . "";

   $this->dscto_gen = $old_value_dscto_gen;
   $this->valor_consignacion = $old_value_valor_consignacion;
   $this->departamento = $old_value_departamento;
   $this->municipio = $old_value_municipio;
   $this->ext = $old_value_ext;
   $this->num_personas = $old_value_num_personas;
   $this->bodega_inv = $old_value_bodega_inv;
   $this->bodega_con = $old_value_bodega_con;
   $this->resp_dev = $old_value_resp_dev;
   $this->resp_dev1 = $old_value_resp_dev1;
   $this->resp_cupos = $old_value_resp_cupos;
   $this->resp_cupos1 = $old_value_resp_cupos1;
   $this->vlr_max_inv = $old_value_vlr_max_inv;
   $this->margen_inv = $old_value_margen_inv;
   $this->codigoempresa = $old_value_codigoempresa;

   if ('' != $this->resp_dev)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_dev'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_resp_dev])) ? $aLookup[0][$unformatted_value_resp_dev] : $this->resp_dev;
$resp_dev_look = (isset($aLookup[0][$unformatted_value_resp_dev])) ? $aLookup[0][$unformatted_value_resp_dev] : $this->resp_dev;
?>
<span id="id_read_on_resp_dev" class="sc-ui-readonly-resp_dev css_resp_dev_line" style="<?php echo $sStyleReadLab_resp_dev; ?>"><?php echo $this->form_format_readonly("resp_dev", str_replace("<", "&lt;", $resp_dev_look)); ?></span><span id="id_read_off_resp_dev" class="css_read_off_resp_dev<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_resp_dev; ?>">
 <input class="sc-js-input scFormObjectOdd css_resp_dev_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="display: none;" id="id_sc_field_resp_dev" type=text name="resp_dev" value="<?php echo $this->form_encode_input($resp_dev) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> style="display: none" alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['resp_dev']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['resp_dev']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['resp_dev']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php
$aRecData['resp_dev'] = $this->resp_dev;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_dev']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_dev'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_dev']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_dev'] = array(); 
    }

   $old_value_dscto_gen = $this->dscto_gen;
   $old_value_valor_consignacion = $this->valor_consignacion;
   $old_value_departamento = $this->departamento;
   $old_value_municipio = $this->municipio;
   $old_value_ext = $this->ext;
   $old_value_num_personas = $this->num_personas;
   $old_value_bodega_inv = $this->bodega_inv;
   $old_value_bodega_con = $this->bodega_con;
   $old_value_resp_dev = $this->resp_dev;
   $old_value_resp_dev1 = $this->resp_dev1;
   $old_value_resp_cupos = $this->resp_cupos;
   $old_value_resp_cupos1 = $this->resp_cupos1;
   $old_value_vlr_max_inv = $this->vlr_max_inv;
   $old_value_margen_inv = $this->margen_inv;
   $old_value_codigoempresa = $this->codigoempresa;
   $this->nm_tira_formatacao();

   $this->nm_clear_val("resp_dev");

   $unformatted_value_dscto_gen = $this->dscto_gen;
   $unformatted_value_valor_consignacion = $this->valor_consignacion;
   $unformatted_value_departamento = $this->departamento;
   $unformatted_value_municipio = $this->municipio;
   $unformatted_value_ext = $this->ext;
   $unformatted_value_num_personas = $this->num_personas;
   $unformatted_value_bodega_inv = $this->bodega_inv;
   $unformatted_value_bodega_con = $this->bodega_con;
   $unformatted_value_resp_dev = $this->resp_dev;
   $unformatted_value_resp_dev1 = $this->resp_dev1;
   $unformatted_value_resp_cupos = $this->resp_cupos;
   $unformatted_value_resp_cupos1 = $this->resp_cupos1;
   $unformatted_value_vlr_max_inv = $this->vlr_max_inv;
   $unformatted_value_margen_inv = $this->margen_inv;
   $unformatted_value_codigoempresa = $this->codigoempresa;

   $nm_comando = "select name, (SELECT concat(primer_nombre,' ', segundo_nombre,' ', primer_apellido,' ',segundo_apellido) FROM empleados where id_t=name and activo = 1) from (SELECT name, (SELECT concat(primer_nombre,' ', segundo_nombre,' ', primer_apellido,' ',segundo_apellido) FROM empleados where id_t=name and activo = 1)  FROM sec_users where name >=1 ORDER BY name) nm_sel_esp  WHERE name = " . substr($this->Db->qstr($this->resp_dev), 1, -1) . "";

   $this->dscto_gen = $old_value_dscto_gen;
   $this->valor_consignacion = $old_value_valor_consignacion;
   $this->departamento = $old_value_departamento;
   $this->municipio = $old_value_municipio;
   $this->ext = $old_value_ext;
   $this->num_personas = $old_value_num_personas;
   $this->bodega_inv = $old_value_bodega_inv;
   $this->bodega_con = $old_value_bodega_con;
   $this->resp_dev = $old_value_resp_dev;
   $this->resp_dev1 = $old_value_resp_dev1;
   $this->resp_cupos = $old_value_resp_cupos;
   $this->resp_cupos1 = $old_value_resp_cupos1;
   $this->vlr_max_inv = $old_value_vlr_max_inv;
   $this->margen_inv = $old_value_margen_inv;
   $this->codigoempresa = $old_value_codigoempresa;

   if ('' != $this->resp_dev)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_dev'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_resp_dev])) ? $aLookup[0][$unformatted_value_resp_dev] : '';
$resp_dev_look = (isset($aLookup[0][$unformatted_value_resp_dev])) ? $aLookup[0][$unformatted_value_resp_dev] : '';
?>
<input type="text" id="id_ac_resp_dev" name="resp_dev_autocomp" class="scFormObjectOdd sc-ui-autocomp-resp_dev sc-js-input css_resp_dev_obj<?php echo $this->classes_100perc_fields['input'] ?>" size="50" value="<?php echo $sAutocompValue; ?>" alt="{type: 'checkbox', enterTab: true}" /></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_resp_dev_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_resp_dev_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['resp_dev1']))
    {
        $this->nm_new_label['resp_dev1'] = "Resp. Devolución  2";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $resp_dev1 = $this->resp_dev1;
   $sStyleHidden_resp_dev1 = '';
   if (isset($this->nmgp_cmp_hidden['resp_dev1']) && $this->nmgp_cmp_hidden['resp_dev1'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['resp_dev1']);
       $sStyleHidden_resp_dev1 = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_resp_dev1 = 'display: none;';
   $sStyleReadInp_resp_dev1 = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['resp_dev1']) && $this->nmgp_cmp_readonly['resp_dev1'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['resp_dev1']);
       $sStyleReadLab_resp_dev1 = '';
       $sStyleReadInp_resp_dev1 = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['resp_dev1']) && $this->nmgp_cmp_hidden['resp_dev1'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="resp_dev1" value="<?php echo $this->form_encode_input($resp_dev1) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_resp_dev1_line" id="hidden_field_data_resp_dev1" style="<?php echo $sStyleHidden_resp_dev1; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_resp_dev1_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_resp_dev1_label" style=""><span id="id_label_resp_dev1"><?php echo $this->nm_new_label['resp_dev1']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["resp_dev1"]) &&  $this->nmgp_cmp_readonly["resp_dev1"] == "on") { 

 ?>
<input type="hidden" name="resp_dev1" value="<?php echo $this->form_encode_input($resp_dev1) . "\">" . $resp_dev1 . ""; ?>
<?php } else { ?>

<?php
$aRecData['resp_dev1'] = $this->resp_dev1;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_dev1']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_dev1'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_dev1']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_dev1'] = array(); 
    }

   $old_value_dscto_gen = $this->dscto_gen;
   $old_value_valor_consignacion = $this->valor_consignacion;
   $old_value_departamento = $this->departamento;
   $old_value_municipio = $this->municipio;
   $old_value_ext = $this->ext;
   $old_value_num_personas = $this->num_personas;
   $old_value_bodega_inv = $this->bodega_inv;
   $old_value_bodega_con = $this->bodega_con;
   $old_value_resp_dev = $this->resp_dev;
   $old_value_resp_dev1 = $this->resp_dev1;
   $old_value_resp_cupos = $this->resp_cupos;
   $old_value_resp_cupos1 = $this->resp_cupos1;
   $old_value_vlr_max_inv = $this->vlr_max_inv;
   $old_value_margen_inv = $this->margen_inv;
   $old_value_codigoempresa = $this->codigoempresa;
   $this->nm_tira_formatacao();

   $this->nm_clear_val("resp_dev1");

   $unformatted_value_dscto_gen = $this->dscto_gen;
   $unformatted_value_valor_consignacion = $this->valor_consignacion;
   $unformatted_value_departamento = $this->departamento;
   $unformatted_value_municipio = $this->municipio;
   $unformatted_value_ext = $this->ext;
   $unformatted_value_num_personas = $this->num_personas;
   $unformatted_value_bodega_inv = $this->bodega_inv;
   $unformatted_value_bodega_con = $this->bodega_con;
   $unformatted_value_resp_dev = $this->resp_dev;
   $unformatted_value_resp_dev1 = $this->resp_dev1;
   $unformatted_value_resp_cupos = $this->resp_cupos;
   $unformatted_value_resp_cupos1 = $this->resp_cupos1;
   $unformatted_value_vlr_max_inv = $this->vlr_max_inv;
   $unformatted_value_margen_inv = $this->margen_inv;
   $unformatted_value_codigoempresa = $this->codigoempresa;

   $nm_comando = "select name, (SELECT concat(primer_nombre,' ', segundo_nombre,' ', primer_apellido,' ',segundo_apellido) FROM empleados where id_t=name and activo = 1) from (SELECT name, (SELECT concat(primer_nombre,' ', segundo_nombre,' ', primer_apellido,' ',segundo_apellido) FROM empleados where id_t=name and activo = 1)  FROM sec_users where name >=1 ORDER BY name) nm_sel_esp  WHERE name = " . substr($this->Db->qstr($this->resp_dev1), 1, -1) . "";

   $this->dscto_gen = $old_value_dscto_gen;
   $this->valor_consignacion = $old_value_valor_consignacion;
   $this->departamento = $old_value_departamento;
   $this->municipio = $old_value_municipio;
   $this->ext = $old_value_ext;
   $this->num_personas = $old_value_num_personas;
   $this->bodega_inv = $old_value_bodega_inv;
   $this->bodega_con = $old_value_bodega_con;
   $this->resp_dev = $old_value_resp_dev;
   $this->resp_dev1 = $old_value_resp_dev1;
   $this->resp_cupos = $old_value_resp_cupos;
   $this->resp_cupos1 = $old_value_resp_cupos1;
   $this->vlr_max_inv = $old_value_vlr_max_inv;
   $this->margen_inv = $old_value_margen_inv;
   $this->codigoempresa = $old_value_codigoempresa;

   if ('' != $this->resp_dev1)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_dev1'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_resp_dev1])) ? $aLookup[0][$unformatted_value_resp_dev1] : $this->resp_dev1;
$resp_dev1_look = (isset($aLookup[0][$unformatted_value_resp_dev1])) ? $aLookup[0][$unformatted_value_resp_dev1] : $this->resp_dev1;
?>
<span id="id_read_on_resp_dev1" class="sc-ui-readonly-resp_dev1 css_resp_dev1_line" style="<?php echo $sStyleReadLab_resp_dev1; ?>"><?php echo $this->form_format_readonly("resp_dev1", str_replace("<", "&lt;", $resp_dev1_look)); ?></span><span id="id_read_off_resp_dev1" class="css_read_off_resp_dev1<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_resp_dev1; ?>">
 <input class="sc-js-input scFormObjectOdd css_resp_dev1_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="display: none;" id="id_sc_field_resp_dev1" type=text name="resp_dev1" value="<?php echo $this->form_encode_input($resp_dev1) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> style="display: none" alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['resp_dev1']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['resp_dev1']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['resp_dev1']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php
$aRecData['resp_dev1'] = $this->resp_dev1;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_dev1']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_dev1'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_dev1']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_dev1'] = array(); 
    }

   $old_value_dscto_gen = $this->dscto_gen;
   $old_value_valor_consignacion = $this->valor_consignacion;
   $old_value_departamento = $this->departamento;
   $old_value_municipio = $this->municipio;
   $old_value_ext = $this->ext;
   $old_value_num_personas = $this->num_personas;
   $old_value_bodega_inv = $this->bodega_inv;
   $old_value_bodega_con = $this->bodega_con;
   $old_value_resp_dev = $this->resp_dev;
   $old_value_resp_dev1 = $this->resp_dev1;
   $old_value_resp_cupos = $this->resp_cupos;
   $old_value_resp_cupos1 = $this->resp_cupos1;
   $old_value_vlr_max_inv = $this->vlr_max_inv;
   $old_value_margen_inv = $this->margen_inv;
   $old_value_codigoempresa = $this->codigoempresa;
   $this->nm_tira_formatacao();

   $this->nm_clear_val("resp_dev1");

   $unformatted_value_dscto_gen = $this->dscto_gen;
   $unformatted_value_valor_consignacion = $this->valor_consignacion;
   $unformatted_value_departamento = $this->departamento;
   $unformatted_value_municipio = $this->municipio;
   $unformatted_value_ext = $this->ext;
   $unformatted_value_num_personas = $this->num_personas;
   $unformatted_value_bodega_inv = $this->bodega_inv;
   $unformatted_value_bodega_con = $this->bodega_con;
   $unformatted_value_resp_dev = $this->resp_dev;
   $unformatted_value_resp_dev1 = $this->resp_dev1;
   $unformatted_value_resp_cupos = $this->resp_cupos;
   $unformatted_value_resp_cupos1 = $this->resp_cupos1;
   $unformatted_value_vlr_max_inv = $this->vlr_max_inv;
   $unformatted_value_margen_inv = $this->margen_inv;
   $unformatted_value_codigoempresa = $this->codigoempresa;

   $nm_comando = "select name, (SELECT concat(primer_nombre,' ', segundo_nombre,' ', primer_apellido,' ',segundo_apellido) FROM empleados where id_t=name and activo = 1) from (SELECT name, (SELECT concat(primer_nombre,' ', segundo_nombre,' ', primer_apellido,' ',segundo_apellido) FROM empleados where id_t=name and activo = 1)  FROM sec_users where name >=1 ORDER BY name) nm_sel_esp  WHERE name = " . substr($this->Db->qstr($this->resp_dev1), 1, -1) . "";

   $this->dscto_gen = $old_value_dscto_gen;
   $this->valor_consignacion = $old_value_valor_consignacion;
   $this->departamento = $old_value_departamento;
   $this->municipio = $old_value_municipio;
   $this->ext = $old_value_ext;
   $this->num_personas = $old_value_num_personas;
   $this->bodega_inv = $old_value_bodega_inv;
   $this->bodega_con = $old_value_bodega_con;
   $this->resp_dev = $old_value_resp_dev;
   $this->resp_dev1 = $old_value_resp_dev1;
   $this->resp_cupos = $old_value_resp_cupos;
   $this->resp_cupos1 = $old_value_resp_cupos1;
   $this->vlr_max_inv = $old_value_vlr_max_inv;
   $this->margen_inv = $old_value_margen_inv;
   $this->codigoempresa = $old_value_codigoempresa;

   if ('' != $this->resp_dev1)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_dev1'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_resp_dev1])) ? $aLookup[0][$unformatted_value_resp_dev1] : '';
$resp_dev1_look = (isset($aLookup[0][$unformatted_value_resp_dev1])) ? $aLookup[0][$unformatted_value_resp_dev1] : '';
?>
<input type="text" id="id_ac_resp_dev1" name="resp_dev1_autocomp" class="scFormObjectOdd sc-ui-autocomp-resp_dev1 sc-js-input css_resp_dev1_obj<?php echo $this->classes_100perc_fields['input'] ?>" size="50" value="<?php echo $sAutocompValue; ?>" alt="{type: 'checkbox', enterTab: true}" /></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_resp_dev1_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_resp_dev1_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_resp_dev1_dumb = ('' == $sStyleHidden_resp_dev1) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_resp_dev1_dumb" style="<?php echo $sStyleHidden_resp_dev1_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_11"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_11"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_11" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;">   <tr>


    <TD colspan="1" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf11\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_col . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;\" class=\"scFormBlockAlign\">"; } ?>RESPONSABLE EXTRACUPOS (Notificaciones)<?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "</td></tr></table>"; } ?></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['resp_cupos']))
    {
        $this->nm_new_label['resp_cupos'] = "Resp. ExtraCupos 1";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $resp_cupos = $this->resp_cupos;
   $sStyleHidden_resp_cupos = '';
   if (isset($this->nmgp_cmp_hidden['resp_cupos']) && $this->nmgp_cmp_hidden['resp_cupos'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['resp_cupos']);
       $sStyleHidden_resp_cupos = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_resp_cupos = 'display: none;';
   $sStyleReadInp_resp_cupos = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['resp_cupos']) && $this->nmgp_cmp_readonly['resp_cupos'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['resp_cupos']);
       $sStyleReadLab_resp_cupos = '';
       $sStyleReadInp_resp_cupos = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['resp_cupos']) && $this->nmgp_cmp_hidden['resp_cupos'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="resp_cupos" value="<?php echo $this->form_encode_input($resp_cupos) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_resp_cupos_line" id="hidden_field_data_resp_cupos" style="<?php echo $sStyleHidden_resp_cupos; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_resp_cupos_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_resp_cupos_label" style=""><span id="id_label_resp_cupos"><?php echo $this->nm_new_label['resp_cupos']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["resp_cupos"]) &&  $this->nmgp_cmp_readonly["resp_cupos"] == "on") { 

 ?>
<input type="hidden" name="resp_cupos" value="<?php echo $this->form_encode_input($resp_cupos) . "\">" . $resp_cupos . ""; ?>
<?php } else { ?>

<?php
$aRecData['resp_cupos'] = $this->resp_cupos;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_cupos']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_cupos'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_cupos']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_cupos'] = array(); 
    }

   $old_value_dscto_gen = $this->dscto_gen;
   $old_value_valor_consignacion = $this->valor_consignacion;
   $old_value_departamento = $this->departamento;
   $old_value_municipio = $this->municipio;
   $old_value_ext = $this->ext;
   $old_value_num_personas = $this->num_personas;
   $old_value_bodega_inv = $this->bodega_inv;
   $old_value_bodega_con = $this->bodega_con;
   $old_value_resp_dev = $this->resp_dev;
   $old_value_resp_dev1 = $this->resp_dev1;
   $old_value_resp_cupos = $this->resp_cupos;
   $old_value_resp_cupos1 = $this->resp_cupos1;
   $old_value_vlr_max_inv = $this->vlr_max_inv;
   $old_value_margen_inv = $this->margen_inv;
   $old_value_codigoempresa = $this->codigoempresa;
   $this->nm_tira_formatacao();

   $this->nm_clear_val("resp_cupos");

   $unformatted_value_dscto_gen = $this->dscto_gen;
   $unformatted_value_valor_consignacion = $this->valor_consignacion;
   $unformatted_value_departamento = $this->departamento;
   $unformatted_value_municipio = $this->municipio;
   $unformatted_value_ext = $this->ext;
   $unformatted_value_num_personas = $this->num_personas;
   $unformatted_value_bodega_inv = $this->bodega_inv;
   $unformatted_value_bodega_con = $this->bodega_con;
   $unformatted_value_resp_dev = $this->resp_dev;
   $unformatted_value_resp_dev1 = $this->resp_dev1;
   $unformatted_value_resp_cupos = $this->resp_cupos;
   $unformatted_value_resp_cupos1 = $this->resp_cupos1;
   $unformatted_value_vlr_max_inv = $this->vlr_max_inv;
   $unformatted_value_margen_inv = $this->margen_inv;
   $unformatted_value_codigoempresa = $this->codigoempresa;

   $nm_comando = "select name, (SELECT concat(primer_nombre,' ', segundo_nombre,' ', primer_apellido,' ',segundo_apellido) FROM empleados where id_t=name and activo = 1) from (SELECT name, (SELECT concat(primer_nombre,' ', segundo_nombre,' ', primer_apellido,' ',segundo_apellido) FROM empleados where id_t=name and activo = 1)  FROM sec_users where name >=1 ORDER BY name) nm_sel_esp  WHERE name = " . substr($this->Db->qstr($this->resp_cupos), 1, -1) . "";

   $this->dscto_gen = $old_value_dscto_gen;
   $this->valor_consignacion = $old_value_valor_consignacion;
   $this->departamento = $old_value_departamento;
   $this->municipio = $old_value_municipio;
   $this->ext = $old_value_ext;
   $this->num_personas = $old_value_num_personas;
   $this->bodega_inv = $old_value_bodega_inv;
   $this->bodega_con = $old_value_bodega_con;
   $this->resp_dev = $old_value_resp_dev;
   $this->resp_dev1 = $old_value_resp_dev1;
   $this->resp_cupos = $old_value_resp_cupos;
   $this->resp_cupos1 = $old_value_resp_cupos1;
   $this->vlr_max_inv = $old_value_vlr_max_inv;
   $this->margen_inv = $old_value_margen_inv;
   $this->codigoempresa = $old_value_codigoempresa;

   if ('' != $this->resp_cupos)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_cupos'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_resp_cupos])) ? $aLookup[0][$unformatted_value_resp_cupos] : $this->resp_cupos;
$resp_cupos_look = (isset($aLookup[0][$unformatted_value_resp_cupos])) ? $aLookup[0][$unformatted_value_resp_cupos] : $this->resp_cupos;
?>
<span id="id_read_on_resp_cupos" class="sc-ui-readonly-resp_cupos css_resp_cupos_line" style="<?php echo $sStyleReadLab_resp_cupos; ?>"><?php echo $this->form_format_readonly("resp_cupos", str_replace("<", "&lt;", $resp_cupos_look)); ?></span><span id="id_read_off_resp_cupos" class="css_read_off_resp_cupos<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_resp_cupos; ?>">
 <input class="sc-js-input scFormObjectOdd css_resp_cupos_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="display: none;" id="id_sc_field_resp_cupos" type=text name="resp_cupos" value="<?php echo $this->form_encode_input($resp_cupos) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> style="display: none" alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['resp_cupos']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['resp_cupos']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['resp_cupos']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php
$aRecData['resp_cupos'] = $this->resp_cupos;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_cupos']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_cupos'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_cupos']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_cupos'] = array(); 
    }

   $old_value_dscto_gen = $this->dscto_gen;
   $old_value_valor_consignacion = $this->valor_consignacion;
   $old_value_departamento = $this->departamento;
   $old_value_municipio = $this->municipio;
   $old_value_ext = $this->ext;
   $old_value_num_personas = $this->num_personas;
   $old_value_bodega_inv = $this->bodega_inv;
   $old_value_bodega_con = $this->bodega_con;
   $old_value_resp_dev = $this->resp_dev;
   $old_value_resp_dev1 = $this->resp_dev1;
   $old_value_resp_cupos = $this->resp_cupos;
   $old_value_resp_cupos1 = $this->resp_cupos1;
   $old_value_vlr_max_inv = $this->vlr_max_inv;
   $old_value_margen_inv = $this->margen_inv;
   $old_value_codigoempresa = $this->codigoempresa;
   $this->nm_tira_formatacao();

   $this->nm_clear_val("resp_cupos");

   $unformatted_value_dscto_gen = $this->dscto_gen;
   $unformatted_value_valor_consignacion = $this->valor_consignacion;
   $unformatted_value_departamento = $this->departamento;
   $unformatted_value_municipio = $this->municipio;
   $unformatted_value_ext = $this->ext;
   $unformatted_value_num_personas = $this->num_personas;
   $unformatted_value_bodega_inv = $this->bodega_inv;
   $unformatted_value_bodega_con = $this->bodega_con;
   $unformatted_value_resp_dev = $this->resp_dev;
   $unformatted_value_resp_dev1 = $this->resp_dev1;
   $unformatted_value_resp_cupos = $this->resp_cupos;
   $unformatted_value_resp_cupos1 = $this->resp_cupos1;
   $unformatted_value_vlr_max_inv = $this->vlr_max_inv;
   $unformatted_value_margen_inv = $this->margen_inv;
   $unformatted_value_codigoempresa = $this->codigoempresa;

   $nm_comando = "select name, (SELECT concat(primer_nombre,' ', segundo_nombre,' ', primer_apellido,' ',segundo_apellido) FROM empleados where id_t=name and activo = 1) from (SELECT name, (SELECT concat(primer_nombre,' ', segundo_nombre,' ', primer_apellido,' ',segundo_apellido) FROM empleados where id_t=name and activo = 1)  FROM sec_users where name >=1 ORDER BY name) nm_sel_esp  WHERE name = " . substr($this->Db->qstr($this->resp_cupos), 1, -1) . "";

   $this->dscto_gen = $old_value_dscto_gen;
   $this->valor_consignacion = $old_value_valor_consignacion;
   $this->departamento = $old_value_departamento;
   $this->municipio = $old_value_municipio;
   $this->ext = $old_value_ext;
   $this->num_personas = $old_value_num_personas;
   $this->bodega_inv = $old_value_bodega_inv;
   $this->bodega_con = $old_value_bodega_con;
   $this->resp_dev = $old_value_resp_dev;
   $this->resp_dev1 = $old_value_resp_dev1;
   $this->resp_cupos = $old_value_resp_cupos;
   $this->resp_cupos1 = $old_value_resp_cupos1;
   $this->vlr_max_inv = $old_value_vlr_max_inv;
   $this->margen_inv = $old_value_margen_inv;
   $this->codigoempresa = $old_value_codigoempresa;

   if ('' != $this->resp_cupos)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_cupos'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_resp_cupos])) ? $aLookup[0][$unformatted_value_resp_cupos] : '';
$resp_cupos_look = (isset($aLookup[0][$unformatted_value_resp_cupos])) ? $aLookup[0][$unformatted_value_resp_cupos] : '';
?>
<input type="text" id="id_ac_resp_cupos" name="resp_cupos_autocomp" class="scFormObjectOdd sc-ui-autocomp-resp_cupos sc-js-input css_resp_cupos_obj<?php echo $this->classes_100perc_fields['input'] ?>" size="50" value="<?php echo $sAutocompValue; ?>" alt="{type: 'checkbox', enterTab: true}" /></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_resp_cupos_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_resp_cupos_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['resp_cupos1']))
    {
        $this->nm_new_label['resp_cupos1'] = "Resp ExtraCupos 2";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $resp_cupos1 = $this->resp_cupos1;
   $sStyleHidden_resp_cupos1 = '';
   if (isset($this->nmgp_cmp_hidden['resp_cupos1']) && $this->nmgp_cmp_hidden['resp_cupos1'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['resp_cupos1']);
       $sStyleHidden_resp_cupos1 = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_resp_cupos1 = 'display: none;';
   $sStyleReadInp_resp_cupos1 = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['resp_cupos1']) && $this->nmgp_cmp_readonly['resp_cupos1'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['resp_cupos1']);
       $sStyleReadLab_resp_cupos1 = '';
       $sStyleReadInp_resp_cupos1 = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['resp_cupos1']) && $this->nmgp_cmp_hidden['resp_cupos1'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="resp_cupos1" value="<?php echo $this->form_encode_input($resp_cupos1) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_resp_cupos1_line" id="hidden_field_data_resp_cupos1" style="<?php echo $sStyleHidden_resp_cupos1; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_resp_cupos1_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_resp_cupos1_label" style=""><span id="id_label_resp_cupos1"><?php echo $this->nm_new_label['resp_cupos1']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["resp_cupos1"]) &&  $this->nmgp_cmp_readonly["resp_cupos1"] == "on") { 

 ?>
<input type="hidden" name="resp_cupos1" value="<?php echo $this->form_encode_input($resp_cupos1) . "\">" . $resp_cupos1 . ""; ?>
<?php } else { ?>

<?php
$aRecData['resp_cupos1'] = $this->resp_cupos1;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_cupos1']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_cupos1'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_cupos1']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_cupos1'] = array(); 
    }

   $old_value_dscto_gen = $this->dscto_gen;
   $old_value_valor_consignacion = $this->valor_consignacion;
   $old_value_departamento = $this->departamento;
   $old_value_municipio = $this->municipio;
   $old_value_ext = $this->ext;
   $old_value_num_personas = $this->num_personas;
   $old_value_bodega_inv = $this->bodega_inv;
   $old_value_bodega_con = $this->bodega_con;
   $old_value_resp_dev = $this->resp_dev;
   $old_value_resp_dev1 = $this->resp_dev1;
   $old_value_resp_cupos = $this->resp_cupos;
   $old_value_resp_cupos1 = $this->resp_cupos1;
   $old_value_vlr_max_inv = $this->vlr_max_inv;
   $old_value_margen_inv = $this->margen_inv;
   $old_value_codigoempresa = $this->codigoempresa;
   $this->nm_tira_formatacao();

   $this->nm_clear_val("resp_cupos1");

   $unformatted_value_dscto_gen = $this->dscto_gen;
   $unformatted_value_valor_consignacion = $this->valor_consignacion;
   $unformatted_value_departamento = $this->departamento;
   $unformatted_value_municipio = $this->municipio;
   $unformatted_value_ext = $this->ext;
   $unformatted_value_num_personas = $this->num_personas;
   $unformatted_value_bodega_inv = $this->bodega_inv;
   $unformatted_value_bodega_con = $this->bodega_con;
   $unformatted_value_resp_dev = $this->resp_dev;
   $unformatted_value_resp_dev1 = $this->resp_dev1;
   $unformatted_value_resp_cupos = $this->resp_cupos;
   $unformatted_value_resp_cupos1 = $this->resp_cupos1;
   $unformatted_value_vlr_max_inv = $this->vlr_max_inv;
   $unformatted_value_margen_inv = $this->margen_inv;
   $unformatted_value_codigoempresa = $this->codigoempresa;

   $nm_comando = "select name, (SELECT concat(primer_nombre,' ', segundo_nombre,' ', primer_apellido,' ',segundo_apellido) FROM empleados where id_t=name and activo = 1) from (SELECT name, (SELECT concat(primer_nombre,' ', segundo_nombre,' ', primer_apellido,' ',segundo_apellido) FROM empleados where id_t=name and activo = 1)  FROM sec_users where name >=1 ORDER BY name) nm_sel_esp  WHERE name = " . substr($this->Db->qstr($this->resp_cupos1), 1, -1) . "";

   $this->dscto_gen = $old_value_dscto_gen;
   $this->valor_consignacion = $old_value_valor_consignacion;
   $this->departamento = $old_value_departamento;
   $this->municipio = $old_value_municipio;
   $this->ext = $old_value_ext;
   $this->num_personas = $old_value_num_personas;
   $this->bodega_inv = $old_value_bodega_inv;
   $this->bodega_con = $old_value_bodega_con;
   $this->resp_dev = $old_value_resp_dev;
   $this->resp_dev1 = $old_value_resp_dev1;
   $this->resp_cupos = $old_value_resp_cupos;
   $this->resp_cupos1 = $old_value_resp_cupos1;
   $this->vlr_max_inv = $old_value_vlr_max_inv;
   $this->margen_inv = $old_value_margen_inv;
   $this->codigoempresa = $old_value_codigoempresa;

   if ('' != $this->resp_cupos1)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_cupos1'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_resp_cupos1])) ? $aLookup[0][$unformatted_value_resp_cupos1] : $this->resp_cupos1;
$resp_cupos1_look = (isset($aLookup[0][$unformatted_value_resp_cupos1])) ? $aLookup[0][$unformatted_value_resp_cupos1] : $this->resp_cupos1;
?>
<span id="id_read_on_resp_cupos1" class="sc-ui-readonly-resp_cupos1 css_resp_cupos1_line" style="<?php echo $sStyleReadLab_resp_cupos1; ?>"><?php echo $this->form_format_readonly("resp_cupos1", str_replace("<", "&lt;", $resp_cupos1_look)); ?></span><span id="id_read_off_resp_cupos1" class="css_read_off_resp_cupos1<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_resp_cupos1; ?>">
 <input class="sc-js-input scFormObjectOdd css_resp_cupos1_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="display: none;" id="id_sc_field_resp_cupos1" type=text name="resp_cupos1" value="<?php echo $this->form_encode_input($resp_cupos1) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> style="display: none" alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['resp_cupos1']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['resp_cupos1']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['resp_cupos1']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php
$aRecData['resp_cupos1'] = $this->resp_cupos1;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_cupos1']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_cupos1'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_cupos1']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_cupos1'] = array(); 
    }

   $old_value_dscto_gen = $this->dscto_gen;
   $old_value_valor_consignacion = $this->valor_consignacion;
   $old_value_departamento = $this->departamento;
   $old_value_municipio = $this->municipio;
   $old_value_ext = $this->ext;
   $old_value_num_personas = $this->num_personas;
   $old_value_bodega_inv = $this->bodega_inv;
   $old_value_bodega_con = $this->bodega_con;
   $old_value_resp_dev = $this->resp_dev;
   $old_value_resp_dev1 = $this->resp_dev1;
   $old_value_resp_cupos = $this->resp_cupos;
   $old_value_resp_cupos1 = $this->resp_cupos1;
   $old_value_vlr_max_inv = $this->vlr_max_inv;
   $old_value_margen_inv = $this->margen_inv;
   $old_value_codigoempresa = $this->codigoempresa;
   $this->nm_tira_formatacao();

   $this->nm_clear_val("resp_cupos1");

   $unformatted_value_dscto_gen = $this->dscto_gen;
   $unformatted_value_valor_consignacion = $this->valor_consignacion;
   $unformatted_value_departamento = $this->departamento;
   $unformatted_value_municipio = $this->municipio;
   $unformatted_value_ext = $this->ext;
   $unformatted_value_num_personas = $this->num_personas;
   $unformatted_value_bodega_inv = $this->bodega_inv;
   $unformatted_value_bodega_con = $this->bodega_con;
   $unformatted_value_resp_dev = $this->resp_dev;
   $unformatted_value_resp_dev1 = $this->resp_dev1;
   $unformatted_value_resp_cupos = $this->resp_cupos;
   $unformatted_value_resp_cupos1 = $this->resp_cupos1;
   $unformatted_value_vlr_max_inv = $this->vlr_max_inv;
   $unformatted_value_margen_inv = $this->margen_inv;
   $unformatted_value_codigoempresa = $this->codigoempresa;

   $nm_comando = "select name, (SELECT concat(primer_nombre,' ', segundo_nombre,' ', primer_apellido,' ',segundo_apellido) FROM empleados where id_t=name and activo = 1) from (SELECT name, (SELECT concat(primer_nombre,' ', segundo_nombre,' ', primer_apellido,' ',segundo_apellido) FROM empleados where id_t=name and activo = 1)  FROM sec_users where name >=1 ORDER BY name) nm_sel_esp  WHERE name = " . substr($this->Db->qstr($this->resp_cupos1), 1, -1) . "";

   $this->dscto_gen = $old_value_dscto_gen;
   $this->valor_consignacion = $old_value_valor_consignacion;
   $this->departamento = $old_value_departamento;
   $this->municipio = $old_value_municipio;
   $this->ext = $old_value_ext;
   $this->num_personas = $old_value_num_personas;
   $this->bodega_inv = $old_value_bodega_inv;
   $this->bodega_con = $old_value_bodega_con;
   $this->resp_dev = $old_value_resp_dev;
   $this->resp_dev1 = $old_value_resp_dev1;
   $this->resp_cupos = $old_value_resp_cupos;
   $this->resp_cupos1 = $old_value_resp_cupos1;
   $this->vlr_max_inv = $old_value_vlr_max_inv;
   $this->margen_inv = $old_value_margen_inv;
   $this->codigoempresa = $old_value_codigoempresa;

   if ('' != $this->resp_cupos1)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_cupos1'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_resp_cupos1])) ? $aLookup[0][$unformatted_value_resp_cupos1] : '';
$resp_cupos1_look = (isset($aLookup[0][$unformatted_value_resp_cupos1])) ? $aLookup[0][$unformatted_value_resp_cupos1] : '';
?>
<input type="text" id="id_ac_resp_cupos1" name="resp_cupos1_autocomp" class="scFormObjectOdd sc-ui-autocomp-resp_cupos1 sc-js-input css_resp_cupos1_obj<?php echo $this->classes_100perc_fields['input'] ?>" size="50" value="<?php echo $sAutocompValue; ?>" alt="{type: 'checkbox', enterTab: true}" /></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_resp_cupos1_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_resp_cupos1_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_resp_cupos1_dumb = ('' == $sStyleHidden_resp_cupos1) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_resp_cupos1_dumb" style="<?php echo $sStyleHidden_resp_cupos1_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_12"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_12"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_12" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;">   <tr>


    <TD colspan="1" height="" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf12\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_col . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;\" class=\"scFormBlockAlign\">"; } ?>RESPONSABLE AJUSTE MANUAL DE INVENTARIO<?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "</td></tr></table>"; } ?></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['resp_inv1']))
   {
       $this->nm_new_label['resp_inv1'] = "Responsable1 Ajuste de inventario manual";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $resp_inv1 = $this->resp_inv1;
   $sStyleHidden_resp_inv1 = '';
   if (isset($this->nmgp_cmp_hidden['resp_inv1']) && $this->nmgp_cmp_hidden['resp_inv1'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['resp_inv1']);
       $sStyleHidden_resp_inv1 = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_resp_inv1 = 'display: none;';
   $sStyleReadInp_resp_inv1 = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['resp_inv1']) && $this->nmgp_cmp_readonly['resp_inv1'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['resp_inv1']);
       $sStyleReadLab_resp_inv1 = '';
       $sStyleReadInp_resp_inv1 = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['resp_inv1']) && $this->nmgp_cmp_hidden['resp_inv1'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="resp_inv1" value="<?php echo $this->form_encode_input($this->resp_inv1) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_resp_inv1_line" id="hidden_field_data_resp_inv1" style="<?php echo $sStyleHidden_resp_inv1; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_resp_inv1_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_resp_inv1_label" style=""><span id="id_label_resp_inv1"><?php echo $this->nm_new_label['resp_inv1']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["resp_inv1"]) &&  $this->nmgp_cmp_readonly["resp_inv1"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_inv1']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_inv1'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_inv1']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_inv1'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_inv1']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_inv1'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_inv1']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_inv1'] = array(); 
    }

   $old_value_dscto_gen = $this->dscto_gen;
   $old_value_valor_consignacion = $this->valor_consignacion;
   $old_value_departamento = $this->departamento;
   $old_value_municipio = $this->municipio;
   $old_value_ext = $this->ext;
   $old_value_num_personas = $this->num_personas;
   $old_value_bodega_inv = $this->bodega_inv;
   $old_value_bodega_con = $this->bodega_con;
   $old_value_resp_dev = $this->resp_dev;
   $old_value_resp_dev1 = $this->resp_dev1;
   $old_value_resp_cupos = $this->resp_cupos;
   $old_value_resp_cupos1 = $this->resp_cupos1;
   $old_value_vlr_max_inv = $this->vlr_max_inv;
   $old_value_margen_inv = $this->margen_inv;
   $old_value_codigoempresa = $this->codigoempresa;
   $this->nm_tira_formatacao();


   $unformatted_value_dscto_gen = $this->dscto_gen;
   $unformatted_value_valor_consignacion = $this->valor_consignacion;
   $unformatted_value_departamento = $this->departamento;
   $unformatted_value_municipio = $this->municipio;
   $unformatted_value_ext = $this->ext;
   $unformatted_value_num_personas = $this->num_personas;
   $unformatted_value_bodega_inv = $this->bodega_inv;
   $unformatted_value_bodega_con = $this->bodega_con;
   $unformatted_value_resp_dev = $this->resp_dev;
   $unformatted_value_resp_dev1 = $this->resp_dev1;
   $unformatted_value_resp_cupos = $this->resp_cupos;
   $unformatted_value_resp_cupos1 = $this->resp_cupos1;
   $unformatted_value_vlr_max_inv = $this->vlr_max_inv;
   $unformatted_value_margen_inv = $this->margen_inv;
   $unformatted_value_codigoempresa = $this->codigoempresa;

   $nm_comando = "SELECT login, if (int_ext>0, (SELECT razonsocial FROM terceros where id=nom_ext) , (SELECT concat(primer_nombre,' ', segundo_nombre,' ', primer_apellido,' ',segundo_apellido) FROM empleados where id_t=name and activo = 1) ) FROM sec_users where active ='Y' AND login != 'admin'";

   $this->dscto_gen = $old_value_dscto_gen;
   $this->valor_consignacion = $old_value_valor_consignacion;
   $this->departamento = $old_value_departamento;
   $this->municipio = $old_value_municipio;
   $this->ext = $old_value_ext;
   $this->num_personas = $old_value_num_personas;
   $this->bodega_inv = $old_value_bodega_inv;
   $this->bodega_con = $old_value_bodega_con;
   $this->resp_dev = $old_value_resp_dev;
   $this->resp_dev1 = $old_value_resp_dev1;
   $this->resp_cupos = $old_value_resp_cupos;
   $this->resp_cupos1 = $old_value_resp_cupos1;
   $this->vlr_max_inv = $old_value_vlr_max_inv;
   $this->margen_inv = $old_value_margen_inv;
   $this->codigoempresa = $old_value_codigoempresa;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $nmgp_def_dados .= $rs->fields[0] . " - " . $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_inv1'][] = $rs->fields[0];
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
   $resp_inv1_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->resp_inv1_1))
          {
              foreach ($this->resp_inv1_1 as $tmp_resp_inv1)
              {
                  if (trim($tmp_resp_inv1) === trim($cadaselect[1])) { $resp_inv1_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->resp_inv1) === trim($cadaselect[1])) { $resp_inv1_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="resp_inv1" value="<?php echo $this->form_encode_input($resp_inv1) . "\">" . $resp_inv1_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_resp_inv1();
   $x = 0 ; 
   $resp_inv1_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->resp_inv1_1))
          {
              foreach ($this->resp_inv1_1 as $tmp_resp_inv1)
              {
                  if (trim($tmp_resp_inv1) === trim($cadaselect[1])) { $resp_inv1_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->resp_inv1) === trim($cadaselect[1])) { $resp_inv1_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($resp_inv1_look))
          {
              $resp_inv1_look = $this->resp_inv1;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_resp_inv1\" class=\"css_resp_inv1_line\" style=\"" .  $sStyleReadLab_resp_inv1 . "\">" . $this->form_format_readonly("resp_inv1", $this->form_encode_input($resp_inv1_look)) . "</span><span id=\"id_read_off_resp_inv1\" class=\"css_read_off_resp_inv1" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_resp_inv1 . "\">";
   echo " <span id=\"idAjaxSelect_resp_inv1\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_resp_inv1_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_resp_inv1\" name=\"resp_inv1\" size=\"1\" alt=\"{type: 'select', enterTab: true}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_inv1'][] = ''; 
   echo "  <option value=\"\">" . str_replace("<", "&lt;"," ") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->resp_inv1) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->resp_inv1)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_resp_inv1_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_resp_inv1_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['resp_inv2']))
   {
       $this->nm_new_label['resp_inv2'] = "Responsable2 Ajuste de inventario manual";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $resp_inv2 = $this->resp_inv2;
   $sStyleHidden_resp_inv2 = '';
   if (isset($this->nmgp_cmp_hidden['resp_inv2']) && $this->nmgp_cmp_hidden['resp_inv2'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['resp_inv2']);
       $sStyleHidden_resp_inv2 = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_resp_inv2 = 'display: none;';
   $sStyleReadInp_resp_inv2 = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['resp_inv2']) && $this->nmgp_cmp_readonly['resp_inv2'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['resp_inv2']);
       $sStyleReadLab_resp_inv2 = '';
       $sStyleReadInp_resp_inv2 = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['resp_inv2']) && $this->nmgp_cmp_hidden['resp_inv2'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="resp_inv2" value="<?php echo $this->form_encode_input($this->resp_inv2) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_resp_inv2_line" id="hidden_field_data_resp_inv2" style="<?php echo $sStyleHidden_resp_inv2; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_resp_inv2_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_resp_inv2_label" style=""><span id="id_label_resp_inv2"><?php echo $this->nm_new_label['resp_inv2']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["resp_inv2"]) &&  $this->nmgp_cmp_readonly["resp_inv2"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_inv2']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_inv2'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_inv2']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_inv2'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_inv2']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_inv2'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_inv2']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_inv2'] = array(); 
    }

   $old_value_dscto_gen = $this->dscto_gen;
   $old_value_valor_consignacion = $this->valor_consignacion;
   $old_value_departamento = $this->departamento;
   $old_value_municipio = $this->municipio;
   $old_value_ext = $this->ext;
   $old_value_num_personas = $this->num_personas;
   $old_value_bodega_inv = $this->bodega_inv;
   $old_value_bodega_con = $this->bodega_con;
   $old_value_resp_dev = $this->resp_dev;
   $old_value_resp_dev1 = $this->resp_dev1;
   $old_value_resp_cupos = $this->resp_cupos;
   $old_value_resp_cupos1 = $this->resp_cupos1;
   $old_value_vlr_max_inv = $this->vlr_max_inv;
   $old_value_margen_inv = $this->margen_inv;
   $old_value_codigoempresa = $this->codigoempresa;
   $this->nm_tira_formatacao();


   $unformatted_value_dscto_gen = $this->dscto_gen;
   $unformatted_value_valor_consignacion = $this->valor_consignacion;
   $unformatted_value_departamento = $this->departamento;
   $unformatted_value_municipio = $this->municipio;
   $unformatted_value_ext = $this->ext;
   $unformatted_value_num_personas = $this->num_personas;
   $unformatted_value_bodega_inv = $this->bodega_inv;
   $unformatted_value_bodega_con = $this->bodega_con;
   $unformatted_value_resp_dev = $this->resp_dev;
   $unformatted_value_resp_dev1 = $this->resp_dev1;
   $unformatted_value_resp_cupos = $this->resp_cupos;
   $unformatted_value_resp_cupos1 = $this->resp_cupos1;
   $unformatted_value_vlr_max_inv = $this->vlr_max_inv;
   $unformatted_value_margen_inv = $this->margen_inv;
   $unformatted_value_codigoempresa = $this->codigoempresa;

   $nm_comando = "SELECT login, if (int_ext>0, (SELECT razonsocial FROM terceros where id=nom_ext) , (SELECT concat(primer_nombre,' ', segundo_nombre,' ', primer_apellido,' ',segundo_apellido) FROM empleados where id_t=name and activo = 1) ) FROM sec_users where active ='Y' AND login != 'admin'";

   $this->dscto_gen = $old_value_dscto_gen;
   $this->valor_consignacion = $old_value_valor_consignacion;
   $this->departamento = $old_value_departamento;
   $this->municipio = $old_value_municipio;
   $this->ext = $old_value_ext;
   $this->num_personas = $old_value_num_personas;
   $this->bodega_inv = $old_value_bodega_inv;
   $this->bodega_con = $old_value_bodega_con;
   $this->resp_dev = $old_value_resp_dev;
   $this->resp_dev1 = $old_value_resp_dev1;
   $this->resp_cupos = $old_value_resp_cupos;
   $this->resp_cupos1 = $old_value_resp_cupos1;
   $this->vlr_max_inv = $old_value_vlr_max_inv;
   $this->margen_inv = $old_value_margen_inv;
   $this->codigoempresa = $old_value_codigoempresa;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $nmgp_def_dados .= $rs->fields[0] . " - " . $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_inv2'][] = $rs->fields[0];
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
   $resp_inv2_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->resp_inv2_1))
          {
              foreach ($this->resp_inv2_1 as $tmp_resp_inv2)
              {
                  if (trim($tmp_resp_inv2) === trim($cadaselect[1])) { $resp_inv2_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->resp_inv2) === trim($cadaselect[1])) { $resp_inv2_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="resp_inv2" value="<?php echo $this->form_encode_input($resp_inv2) . "\">" . $resp_inv2_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_resp_inv2();
   $x = 0 ; 
   $resp_inv2_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->resp_inv2_1))
          {
              foreach ($this->resp_inv2_1 as $tmp_resp_inv2)
              {
                  if (trim($tmp_resp_inv2) === trim($cadaselect[1])) { $resp_inv2_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->resp_inv2) === trim($cadaselect[1])) { $resp_inv2_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($resp_inv2_look))
          {
              $resp_inv2_look = $this->resp_inv2;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_resp_inv2\" class=\"css_resp_inv2_line\" style=\"" .  $sStyleReadLab_resp_inv2 . "\">" . $this->form_format_readonly("resp_inv2", $this->form_encode_input($resp_inv2_look)) . "</span><span id=\"id_read_off_resp_inv2\" class=\"css_read_off_resp_inv2" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_resp_inv2 . "\">";
   echo " <span id=\"idAjaxSelect_resp_inv2\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_resp_inv2_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_resp_inv2\" name=\"resp_inv2\" size=\"1\" alt=\"{type: 'select', enterTab: true}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_inv2'][] = ''; 
   echo "  <option value=\"\">" . str_replace("<", "&lt;"," ") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->resp_inv2) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->resp_inv2)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_resp_inv2_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_resp_inv2_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php
           if ('novo' != $this->nmgp_opcao && !isset($this->nmgp_cmp_readonly['codigoempresa']))
           {
               $this->nmgp_cmp_readonly['codigoempresa'] = 'on';
           }
?>






   </tr>
</TABLE></div><!-- bloco_f -->
   </td></tr></table>
   </div>
