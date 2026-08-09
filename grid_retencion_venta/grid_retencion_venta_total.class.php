<?php

class grid_retencion_venta_total
{
   var $Db;
   var $Erro;
   var $Ini;
   var $Lookup;

   var $nm_data;

   //----- 
   function __construct($sc_page)
   {
      $this->sc_page = $sc_page;
      $this->nm_data = new nm_data("es");
      if (isset($_SESSION['sc_session'][$this->sc_page]['grid_retencion_venta']['campos_busca']) && !empty($_SESSION['sc_session'][$this->sc_page]['grid_retencion_venta']['campos_busca']))
      { 
          $Busca_temp = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_retencion_venta']['campos_busca'];
          if ($_SESSION['scriptcase']['charset'] != "UTF-8")
          {
              $Busca_temp = NM_conv_charset($Busca_temp, $_SESSION['scriptcase']['charset'], "UTF-8");
          }
          $this->fec = $Busca_temp['fec']; 
          $tmp_pos = strpos($this->fec, "##@@");
          if ($tmp_pos !== false && !is_array($this->fec))
          {
              $this->fec = substr($this->fec, 0, $tmp_pos);
          }
          $fec_2 = $Busca_temp['fec_input_2']; 
          $this->fec_2 = $Busca_temp['fec_input_2']; 
          $this->doc_factura = $Busca_temp['doc_factura']; 
          $tmp_pos = strpos($this->doc_factura, "##@@");
          if ($tmp_pos !== false && !is_array($this->doc_factura))
          {
              $this->doc_factura = substr($this->doc_factura, 0, $tmp_pos);
          }
          $this->cliente = $Busca_temp['cliente']; 
          $tmp_pos = strpos($this->cliente, "##@@");
          if ($tmp_pos !== false && !is_array($this->cliente))
          {
              $this->cliente = substr($this->cliente, 0, $tmp_pos);
          }
          $this->centrocost = $Busca_temp['centrocost']; 
          $tmp_pos = strpos($this->centrocost, "##@@");
          if ($tmp_pos !== false && !is_array($this->centrocost))
          {
              $this->centrocost = substr($this->centrocost, 0, $tmp_pos);
          }
          $this->id_ptv = $Busca_temp['id_ptv']; 
          $tmp_pos = strpos($this->id_ptv, "##@@");
          if ($tmp_pos !== false && !is_array($this->id_ptv))
          {
              $this->id_ptv = substr($this->id_ptv, 0, $tmp_pos);
          }
      } 
   }

   //---- 
   function quebra_geral_centrocost($res_limit=false)
   {
      global $nada, $nm_lang , $id_ptv, $centrocost;
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_retencion_venta']['contr_total_geral'] == "OK") 
      { 
          return; 
      } 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_retencion_venta']['tot_geral'] = array() ;  
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nm_comando = "select count(*), sum(valor_iva), sum(reteiva), sum(reteica), sum(retefuente), sum(efectivo), sum(tdebito), sum(tcredito), sum(otros), sum(valor_neto) from (SELECT     id_t,    (SELECT razon_social from clientes where id_cliente = fc.cliente) AS nom,     cliente,     identificacion,    date(fecha_fact) as fec,     doc_factura,     centrocost,     usuario,    valor_iva,     valor_neto,     tipo_pago,    base_calculo,     reteiva,     reteica,     retefuente,     tipo_venta,     impo_consumo,    valor_bruto,   (costo_mcia_gravada+costo_mcia_excenta) as costo,  (((valor_neto-valor_iva-(costo_mcia_gravada+costo_mcia_excenta))   /(costo_mcia_gravada+costo_mcia_excenta))*100) as ren,      (select COALESCE(sum(monto),0) from  factura_detalle_pago where medio_pago=1 and id_factura=id_t) as efectivo,     (select COALESCE(sum(monto),0) from  factura_detalle_pago where medio_pago=2 and id_factura=id_t) as tdebito,     (select COALESCE(sum(monto),0) from  factura_detalle_pago where medio_pago=4 and id_factura=id_t) as tcredito,     (select COALESCE(sum(monto),0) from  factura_detalle_pago where medio_pago >=7 and id_factura=id_t) as otros, id_ptv FROM     factura_caja AS fc where estado !=2) nm_sel_esp " . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_retencion_venta']['where_pesq']; 
      } 
      else 
      { 
          $nm_comando = "select count(*), sum(valor_iva), sum(reteiva), sum(reteica), sum(retefuente), sum(efectivo), sum(tdebito), sum(tcredito), sum(otros), sum(valor_neto) from (SELECT     id_t,    (SELECT razon_social from clientes where id_cliente = fc.cliente) AS nom,     cliente,     identificacion,    date(fecha_fact) as fec,     doc_factura,     centrocost,     usuario,    valor_iva,     valor_neto,     tipo_pago,    base_calculo,     reteiva,     reteica,     retefuente,     tipo_venta,     impo_consumo,    valor_bruto,   (costo_mcia_gravada+costo_mcia_excenta) as costo,  (((valor_neto-valor_iva-(costo_mcia_gravada+costo_mcia_excenta))   /(costo_mcia_gravada+costo_mcia_excenta))*100) as ren,      (select COALESCE(sum(monto),0) from  factura_detalle_pago where medio_pago=1 and id_factura=id_t) as efectivo,     (select COALESCE(sum(monto),0) from  factura_detalle_pago where medio_pago=2 and id_factura=id_t) as tdebito,     (select COALESCE(sum(monto),0) from  factura_detalle_pago where medio_pago=4 and id_factura=id_t) as tcredito,     (select COALESCE(sum(monto),0) from  factura_detalle_pago where medio_pago >=7 and id_factura=id_t) as otros, id_ptv FROM     factura_caja AS fc where estado !=2) nm_sel_esp " . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_retencion_venta']['where_pesq']; 
      } 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
      if (!$rt = $this->Db->Execute($nm_comando)) 
      { 
         $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
         exit ; 
      }
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_retencion_venta']['tot_geral'][0] = "" . $this->Ini->Nm_lang['lang_msgs_totl'] . ""; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_retencion_venta']['tot_geral'][1] = $rt->fields[0] ; 
      $rt->fields[1] = str_replace(",", ".", $rt->fields[1]);
      $rt->fields[1] = (string)$rt->fields[1]; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_retencion_venta']['tot_geral'][2] = $rt->fields[1]; 
      $rt->fields[2] = str_replace(",", ".", $rt->fields[2]);
      $rt->fields[2] = (string)$rt->fields[2]; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_retencion_venta']['tot_geral'][3] = $rt->fields[2]; 
      $rt->fields[3] = str_replace(",", ".", $rt->fields[3]);
      $rt->fields[3] = (string)$rt->fields[3]; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_retencion_venta']['tot_geral'][4] = $rt->fields[3]; 
      $rt->fields[4] = str_replace(",", ".", $rt->fields[4]);
      $rt->fields[4] = (string)$rt->fields[4]; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_retencion_venta']['tot_geral'][5] = $rt->fields[4]; 
      $rt->fields[5] = str_replace(",", ".", $rt->fields[5]);
      $rt->fields[5] = (string)$rt->fields[5]; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_retencion_venta']['tot_geral'][6] = $rt->fields[5]; 
      $rt->fields[6] = str_replace(",", ".", $rt->fields[6]);
      $rt->fields[6] = (string)$rt->fields[6]; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_retencion_venta']['tot_geral'][7] = $rt->fields[6]; 
      $rt->fields[7] = str_replace(",", ".", $rt->fields[7]);
      $rt->fields[7] = (string)$rt->fields[7]; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_retencion_venta']['tot_geral'][8] = $rt->fields[7]; 
      $rt->fields[8] = str_replace(",", ".", $rt->fields[8]);
      $rt->fields[8] = (string)$rt->fields[8]; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_retencion_venta']['tot_geral'][9] = $rt->fields[8]; 
      $rt->fields[9] = str_replace(",", ".", $rt->fields[9]);
      $rt->fields[9] = (string)$rt->fields[9]; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_retencion_venta']['tot_geral'][10] = $rt->fields[9]; 
      $rt->Close(); 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_retencion_venta']['contr_total_geral'] = "OK";
   } 

   //---- 
   function quebra_geral__NM_SC_($res_limit=false)
   {
      global $nada, $nm_lang , $id_ptv, $centrocost;
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_retencion_venta']['contr_total_geral'] == "OK") 
      { 
          return; 
      } 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_retencion_venta']['tot_geral'] = array() ;  
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nm_comando = "select count(*), sum(valor_bruto), sum(valor_iva), sum(reteiva), sum(reteica), sum(retefuente), sum(efectivo), sum(tdebito), sum(tcredito), sum(otros), sum(impo_consumo), sum(valor_neto), sum(costo) from (SELECT     id_t,    (SELECT razon_social from clientes where id_cliente = fc.cliente) AS nom,     cliente,     identificacion,    date(fecha_fact) as fec,     doc_factura,     centrocost,     usuario,    valor_iva,     valor_neto,     tipo_pago,    base_calculo,     reteiva,     reteica,     retefuente,     tipo_venta,     impo_consumo,    valor_bruto,   (costo_mcia_gravada+costo_mcia_excenta) as costo,  (((valor_neto-valor_iva-(costo_mcia_gravada+costo_mcia_excenta))   /(costo_mcia_gravada+costo_mcia_excenta))*100) as ren,      (select COALESCE(sum(monto),0) from  factura_detalle_pago where medio_pago=1 and id_factura=id_t) as efectivo,     (select COALESCE(sum(monto),0) from  factura_detalle_pago where medio_pago=2 and id_factura=id_t) as tdebito,     (select COALESCE(sum(monto),0) from  factura_detalle_pago where medio_pago=4 and id_factura=id_t) as tcredito,     (select COALESCE(sum(monto),0) from  factura_detalle_pago where medio_pago >=7 and id_factura=id_t) as otros, id_ptv FROM     factura_caja AS fc where estado !=2) nm_sel_esp " . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_retencion_venta']['where_pesq']; 
      } 
      else 
      { 
          $nm_comando = "select count(*), sum(valor_bruto), sum(valor_iva), sum(reteiva), sum(reteica), sum(retefuente), sum(efectivo), sum(tdebito), sum(tcredito), sum(otros), sum(impo_consumo), sum(valor_neto), sum(costo) from (SELECT     id_t,    (SELECT razon_social from clientes where id_cliente = fc.cliente) AS nom,     cliente,     identificacion,    date(fecha_fact) as fec,     doc_factura,     centrocost,     usuario,    valor_iva,     valor_neto,     tipo_pago,    base_calculo,     reteiva,     reteica,     retefuente,     tipo_venta,     impo_consumo,    valor_bruto,   (costo_mcia_gravada+costo_mcia_excenta) as costo,  (((valor_neto-valor_iva-(costo_mcia_gravada+costo_mcia_excenta))   /(costo_mcia_gravada+costo_mcia_excenta))*100) as ren,      (select COALESCE(sum(monto),0) from  factura_detalle_pago where medio_pago=1 and id_factura=id_t) as efectivo,     (select COALESCE(sum(monto),0) from  factura_detalle_pago where medio_pago=2 and id_factura=id_t) as tdebito,     (select COALESCE(sum(monto),0) from  factura_detalle_pago where medio_pago=4 and id_factura=id_t) as tcredito,     (select COALESCE(sum(monto),0) from  factura_detalle_pago where medio_pago >=7 and id_factura=id_t) as otros, id_ptv FROM     factura_caja AS fc where estado !=2) nm_sel_esp " . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_retencion_venta']['where_pesq']; 
      } 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
      if (!$rt = $this->Db->Execute($nm_comando)) 
      { 
         $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
         exit ; 
      }
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_retencion_venta']['tot_geral'][0] = "" . $this->Ini->Nm_lang['lang_msgs_totl'] . ""; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_retencion_venta']['tot_geral'][1] = $rt->fields[0] ; 
      $rt->fields[1] = str_replace(",", ".", $rt->fields[1]);
      $rt->fields[1] = (string)$rt->fields[1]; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_retencion_venta']['tot_geral'][2] = $rt->fields[1]; 
      $rt->fields[2] = str_replace(",", ".", $rt->fields[2]);
      $rt->fields[2] = (string)$rt->fields[2]; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_retencion_venta']['tot_geral'][3] = $rt->fields[2]; 
      $rt->fields[3] = str_replace(",", ".", $rt->fields[3]);
      $rt->fields[3] = (string)$rt->fields[3]; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_retencion_venta']['tot_geral'][4] = $rt->fields[3]; 
      $rt->fields[4] = str_replace(",", ".", $rt->fields[4]);
      $rt->fields[4] = (string)$rt->fields[4]; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_retencion_venta']['tot_geral'][5] = $rt->fields[4]; 
      $rt->fields[5] = str_replace(",", ".", $rt->fields[5]);
      $rt->fields[5] = (string)$rt->fields[5]; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_retencion_venta']['tot_geral'][6] = $rt->fields[5]; 
      $rt->fields[6] = str_replace(",", ".", $rt->fields[6]);
      $rt->fields[6] = (string)$rt->fields[6]; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_retencion_venta']['tot_geral'][7] = $rt->fields[6]; 
      $rt->fields[7] = str_replace(",", ".", $rt->fields[7]);
      $rt->fields[7] = (string)$rt->fields[7]; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_retencion_venta']['tot_geral'][8] = $rt->fields[7]; 
      $rt->fields[8] = str_replace(",", ".", $rt->fields[8]);
      $rt->fields[8] = (string)$rt->fields[8]; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_retencion_venta']['tot_geral'][9] = $rt->fields[8]; 
      $rt->fields[9] = str_replace(",", ".", $rt->fields[9]);
      $rt->fields[9] = (string)$rt->fields[9]; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_retencion_venta']['tot_geral'][10] = $rt->fields[9]; 
      $rt->fields[10] = str_replace(",", ".", $rt->fields[10]);
      $rt->fields[10] = (string)$rt->fields[10]; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_retencion_venta']['tot_geral'][11] = $rt->fields[10]; 
      $rt->fields[11] = str_replace(",", ".", $rt->fields[11]);
      $rt->fields[11] = (string)$rt->fields[11]; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_retencion_venta']['tot_geral'][12] = $rt->fields[11]; 
      $rt->fields[12] = str_replace(",", ".", $rt->fields[12]);
      $rt->fields[12] = (string)$rt->fields[12]; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_retencion_venta']['tot_geral'][13] = $rt->fields[12]; 
      $rt->Close(); 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_retencion_venta']['contr_total_geral'] = "OK";
   } 

   //-----  centrocost
   function quebra_centrocost_centrocost($centrocost, $arg_sum_centrocost) 
   {
      global $tot_centrocost, $id_ptv, $centrocost;
      $tot_centrocost = array() ;  
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nm_comando = "select count(*), sum(valor_iva), sum(reteiva), sum(reteica), sum(retefuente), sum(efectivo), sum(tdebito), sum(tcredito), sum(otros), sum(valor_neto) from (SELECT     id_t,    (SELECT razon_social from clientes where id_cliente = fc.cliente) AS nom,     cliente,     identificacion,    date(fecha_fact) as fec,     doc_factura,     centrocost,     usuario,    valor_iva,     valor_neto,     tipo_pago,    base_calculo,     reteiva,     reteica,     retefuente,     tipo_venta,     impo_consumo,    valor_bruto,   (costo_mcia_gravada+costo_mcia_excenta) as costo,  (((valor_neto-valor_iva-(costo_mcia_gravada+costo_mcia_excenta))   /(costo_mcia_gravada+costo_mcia_excenta))*100) as ren,      (select COALESCE(sum(monto),0) from  factura_detalle_pago where medio_pago=1 and id_factura=id_t) as efectivo,     (select COALESCE(sum(monto),0) from  factura_detalle_pago where medio_pago=2 and id_factura=id_t) as tdebito,     (select COALESCE(sum(monto),0) from  factura_detalle_pago where medio_pago=4 and id_factura=id_t) as tcredito,     (select COALESCE(sum(monto),0) from  factura_detalle_pago where medio_pago >=7 and id_factura=id_t) as otros, id_ptv FROM     factura_caja AS fc where estado !=2) nm_sel_esp " . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_retencion_venta']['where_pesq']; 
      } 
      else 
      { 
          $nm_comando = "select count(*), sum(valor_iva), sum(reteiva), sum(reteica), sum(retefuente), sum(efectivo), sum(tdebito), sum(tcredito), sum(otros), sum(valor_neto) from (SELECT     id_t,    (SELECT razon_social from clientes where id_cliente = fc.cliente) AS nom,     cliente,     identificacion,    date(fecha_fact) as fec,     doc_factura,     centrocost,     usuario,    valor_iva,     valor_neto,     tipo_pago,    base_calculo,     reteiva,     reteica,     retefuente,     tipo_venta,     impo_consumo,    valor_bruto,   (costo_mcia_gravada+costo_mcia_excenta) as costo,  (((valor_neto-valor_iva-(costo_mcia_gravada+costo_mcia_excenta))   /(costo_mcia_gravada+costo_mcia_excenta))*100) as ren,      (select COALESCE(sum(monto),0) from  factura_detalle_pago where medio_pago=1 and id_factura=id_t) as efectivo,     (select COALESCE(sum(monto),0) from  factura_detalle_pago where medio_pago=2 and id_factura=id_t) as tdebito,     (select COALESCE(sum(monto),0) from  factura_detalle_pago where medio_pago=4 and id_factura=id_t) as tcredito,     (select COALESCE(sum(monto),0) from  factura_detalle_pago where medio_pago >=7 and id_factura=id_t) as otros, id_ptv FROM     factura_caja AS fc where estado !=2) nm_sel_esp " . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_retencion_venta']['where_pesq']; 
      } 
      if (empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_retencion_venta']['where_pesq'])) 
      { 
         $nm_comando .= " where centrocost" . $arg_sum_centrocost ; 
      } 
      else 
      { 
         $nm_comando .= " and centrocost" . $arg_sum_centrocost ; 
      } 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
      if (!$rt = $this->Db->Execute($nm_comando)) 
      { 
         $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
         exit ; 
      }  
      $tot_centrocost[0] = NM_encode_input(sc_strip_script($centrocost)) ; 
      $tot_centrocost[1] = $rt->fields[0] ; 
      $rt->fields[1] = str_replace(",", ".", $rt->fields[1]);
      $tot_centrocost[2] = (string)$rt->fields[1]; 
      $rt->fields[2] = str_replace(",", ".", $rt->fields[2]);
      $tot_centrocost[3] = (string)$rt->fields[2]; 
      $rt->fields[3] = str_replace(",", ".", $rt->fields[3]);
      $tot_centrocost[4] = (string)$rt->fields[3]; 
      $rt->fields[4] = str_replace(",", ".", $rt->fields[4]);
      $tot_centrocost[5] = (string)$rt->fields[4]; 
      $rt->fields[5] = str_replace(",", ".", $rt->fields[5]);
      $tot_centrocost[6] = (string)$rt->fields[5]; 
      $rt->fields[6] = str_replace(",", ".", $rt->fields[6]);
      $tot_centrocost[7] = (string)$rt->fields[6]; 
      $rt->fields[7] = str_replace(",", ".", $rt->fields[7]);
      $tot_centrocost[8] = (string)$rt->fields[7]; 
      $rt->fields[8] = str_replace(",", ".", $rt->fields[8]);
      $tot_centrocost[9] = (string)$rt->fields[8]; 
      $rt->fields[9] = str_replace(",", ".", $rt->fields[9]);
      $tot_centrocost[10] = (string)$rt->fields[9]; 
      $rt->Close(); 
   } 


   //----- 
   function Calc_resumo_centrocost($destino_resumo)
   {
      global $nm_lang, $id_ptv, $centrocost;
      $this->nm_data = new nm_data("es");
      unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_retencion_venta']['sql_tot_res']);
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_retencion_venta']['campos_busca']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_retencion_venta']['campos_busca']))
      { 
          $Busca_temp = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_retencion_venta']['campos_busca'];
          if ($_SESSION['scriptcase']['charset'] != "UTF-8")
          {
              $Busca_temp = NM_conv_charset($Busca_temp, $_SESSION['scriptcase']['charset'], "UTF-8");
          }
          $this->fec = $Busca_temp['fec']; 
          $tmp_pos = strpos($this->fec, "##@@");
          if ($tmp_pos !== false && !is_array($this->fec))
          {
              $this->fec = substr($this->fec, 0, $tmp_pos);
          }
          $this->fec_2 = $Busca_temp['fec_input_2']; 
          $this->doc_factura = $Busca_temp['doc_factura']; 
          $tmp_pos = strpos($this->doc_factura, "##@@");
          if ($tmp_pos !== false && !is_array($this->doc_factura))
          {
              $this->doc_factura = substr($this->doc_factura, 0, $tmp_pos);
          }
          $this->cliente = $Busca_temp['cliente']; 
          $tmp_pos = strpos($this->cliente, "##@@");
          if ($tmp_pos !== false && !is_array($this->cliente))
          {
              $this->cliente = substr($this->cliente, 0, $tmp_pos);
          }
          $this->centrocost = $Busca_temp['centrocost']; 
          $tmp_pos = strpos($this->centrocost, "##@@");
          if ($tmp_pos !== false && !is_array($this->centrocost))
          {
              $this->centrocost = substr($this->centrocost, 0, $tmp_pos);
          }
          $this->id_ptv = $Busca_temp['id_ptv']; 
          $tmp_pos = strpos($this->id_ptv, "##@@");
          if ($tmp_pos !== false && !is_array($this->id_ptv))
          {
              $this->id_ptv = substr($this->id_ptv, 0, $tmp_pos);
          }
      } 
      $this->sc_where_atual  = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_retencion_venta']['where_pesq'];
      $ind_qb                = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_retencion_venta']['SC_Ind_Groupby'];
      $cmp_sql_def   = array('centrocost' => "centrocost");
      $cmps_quebra_atual = array("centrocost");
      $ult_cmp_quebra_atual = $cmps_quebra_atual[(count($cmps_quebra_atual) - 1)];
      $arr_tots = "";
      $join     = "";
      $group    = "";
      $i_group  = 1;
      $cmps_gb  = "";
      $cmps_gb1 = "";
      $cmps_gb2 = "";
      $cmps_gbS = array();
      $ind_cmps = 10;
      $ind_alias = "1";
      $cmp_dim   = array();
      $all_group = array();
      foreach ($cmps_quebra_atual as $cmp_gb)
      {
          $Format_tst = $this->Ini->Get_Gb_date_format($ind_qb, $cmp_gb);
          if (!empty($Format_tst))
          {
              $Str_arg_sum = $this->Ini->Get_date_arg_sum($cmp_gb, $Format_tst, $cmp_sql_def[$cmp_gb], false, true);
              $Str_arg_sql = ($Str_arg_sum == " is null") ? $cmp_sql_def[$cmp_gb] : $this->Ini->Get_sql_date_groupby($cmp_sql_def[$cmp_gb], $Format_tst);
          }
          else
          {
              $Str_arg_sql = "";
              $Str_arg_sum = $cmp_sql_def[$cmp_gb] . " *sc# SC." . $cmp_sql_def[$cmp_gb];
          }
          $cmp_dim[$cmp_gb] = $ind_cmps;
          $temp = explode(" and ", $Str_arg_sum);
          foreach ($temp as $cada_parte)
          {
              $temp1 = explode("*sc#", $cada_parte);
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              {
                  $group .= (empty($group)) ? $i_group : "," . $i_group;
              }
              elseif (!in_array($Str_arg_sql . trim($temp1[0]), $all_group))
              {
                  $group .= (empty($group)) ? $Str_arg_sql . trim($temp1[0]) : "," . $Str_arg_sql . trim($temp1[0]);
                  $all_group[] = $Str_arg_sql . trim($temp1[0]);
              }
              $cmps_gb1 .= (empty($cmps_gb1)) ? $Str_arg_sql . trim($temp1[0]) : "," . $Str_arg_sql . trim($temp1[0]);
              $cmps_gb1 .= " as a_cmp_" .  $ind_alias;
              $cmps_gb2 .= (empty($cmps_gb2)) ? $Str_arg_sql . trim($temp1[0]) : "," . $Str_arg_sql . trim($temp1[0]);
              $cmps_gb2 .= " as b_cmp_" .  $ind_alias;
              $join     .= empty($join) ? "" : " and ";
              $join     .= " SC_sel1.a_cmp_" .  $ind_alias . " =  SC_sel2.b_cmp_" .  $ind_alias;
              $ind_cmps++;
              $ind_alias++;
              $i_group++;
          }
      }
      $ind_cmps  = 10;
      $ind_alias = "1";
      $cmp_dim   = array();
      foreach ($cmps_quebra_atual as $cmp_gb)
      {
          $arr_tots .= "[\$" . $cmp_gb . "_orig]";
          $Format_tst = $this->Ini->Get_Gb_date_format($ind_qb, $cmp_gb);
          if (!empty($Format_tst))
          {
              $Str_arg_sum = $this->Ini->Get_date_arg_sum($cmp_gb, $Format_tst, $cmp_sql_def[$cmp_gb], false, true);
              $Str_arg_sql = ($Str_arg_sum == " is null") ? $cmp_sql_def[$cmp_gb] : $this->Ini->Get_sql_date_groupby($cmp_sql_def[$cmp_gb], $Format_tst);
          }
          else
          {
              $Str_arg_sql = "";
              $Str_arg_sum = $cmp_sql_def[$cmp_gb] . " *sc# SC." . $cmp_sql_def[$cmp_gb];
          }
          $cmp_dim[$cmp_gb] = $ind_cmps;
          $temp = explode(" and ", $Str_arg_sum);
          foreach ($temp as $cada_parte)
          {
              $temp1 = explode("*sc#", $cada_parte);
              $cmps_gb  .= (empty($cmps_gb)) ? "a_cmp_" .  $ind_alias : "," . "a_cmp_" .  $ind_alias;
              $cmps_gbS['a_cmp_' . $ind_alias] = $Str_arg_sql . trim($temp1[0]);
              $ind_cmps++;
              $ind_alias++;
          }
          $this->Res_Totaliza_centrocost($ind_qb, $cmp_gb, $arr_tots, $group, $join, $cmps_gb, $cmps_gb1, $cmps_gb2, $cmps_gbS, $cmp_dim, $cmps_quebra_atual, $cmp_sql_def);
      }
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_retencion_venta']['arr_total'] = array();
      foreach ($cmps_quebra_atual as $cmp_gb)
      {
          $Arr_tot_name = "array_total_" . $cmp_gb;
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_retencion_venta']['arr_total'][$cmp_gb] = $this->$Arr_tot_name;
      }
   }

   function Res_Totaliza_centrocost($ind_qb, $cmp_tot, $arr_tots, $group, $join, $cmps_quebras, $cmps_quebras1, $cmps_quebras2, $cmps_quebrasS, $Cmp_dim, $cmps_quebra_atual, $cmp_sql_def)
   {
      $sc_having = ((isset($parms_sub_sel['having']))) ? "  having " . $parms_sub_sel['having'] : "";
      $Tem_estat_manual = false;
      $where_ok = $this->sc_where_atual;
      $cmp_sql_tp_num = array('id_t' => 'N','cliente' => 'N','centrocost' => 'N','valor_iva' => 'N','valor_neto' => 'N','tipo_pago' => 'N','base_calculo' => 'N','reteiva' => 'N','reteica' => 'N','retefuente' => 'N','tipo_venta' => 'N','impo_consumo' => 'N','valor_bruto' => 'N','costo' => 'N','ren' => 'N','efectivo' => 'N','tdebito' => 'N','tcredito' => 'N','otros' => 'N','id_ptv' => 'N');
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
      { 
         $cmd_simp = "select count(*), sum(valor_iva), sum(reteiva), sum(reteica), sum(retefuente), sum(efectivo), sum(tdebito), sum(tcredito), sum(otros), sum(valor_neto)#@#cmps_quebras#@# from (SELECT     id_t,    (SELECT razon_social from clientes where id_cliente = fc.cliente) AS nom,     cliente,     identificacion,    date(fecha_fact) as fec,     doc_factura,     centrocost,     usuario,    valor_iva,     valor_neto,     tipo_pago,    base_calculo,     reteiva,     reteica,     retefuente,     tipo_venta,     impo_consumo,    valor_bruto,   (costo_mcia_gravada+costo_mcia_excenta) as costo,  (((valor_neto-valor_iva-(costo_mcia_gravada+costo_mcia_excenta))   /(costo_mcia_gravada+costo_mcia_excenta))*100) as ren,      (select COALESCE(sum(monto),0) from  factura_detalle_pago where medio_pago=1 and id_factura=id_t) as efectivo,     (select COALESCE(sum(monto),0) from  factura_detalle_pago where medio_pago=2 and id_factura=id_t) as tdebito,     (select COALESCE(sum(monto),0) from  factura_detalle_pago where medio_pago=4 and id_factura=id_t) as tcredito,     (select COALESCE(sum(monto),0) from  factura_detalle_pago where medio_pago >=7 and id_factura=id_t) as otros, id_ptv FROM     factura_caja AS fc where estado !=2) sc_sel_esp " . $where_ok;
         $comando  = "select count(*), sum(SC_metric1), sum(SC_metric2), sum(SC_metric3), sum(SC_metric4), sum(SC_metric5), sum(SC_metric6), sum(SC_metric7), sum(SC_metric8), sum(SC_metric9)#@#cmps_quebras#@# from (";
         $comando .= "select valor_iva as SC_metric1,reteiva as SC_metric2,reteica as SC_metric3,retefuente as SC_metric4,efectivo as SC_metric5,tdebito as SC_metric6,tcredito as SC_metric7,otros as SC_metric8,valor_neto as SC_metric9, " . $cmps_quebras1 . " from (SELECT     id_t,    (SELECT razon_social from clientes where id_cliente = fc.cliente) AS nom,     cliente,     identificacion,    date(fecha_fact) as fec,     doc_factura,     centrocost,     usuario,    valor_iva,     valor_neto,     tipo_pago,    base_calculo,     reteiva,     reteica,     retefuente,     tipo_venta,     impo_consumo,    valor_bruto,   (costo_mcia_gravada+costo_mcia_excenta) as costo,  (((valor_neto-valor_iva-(costo_mcia_gravada+costo_mcia_excenta))   /(costo_mcia_gravada+costo_mcia_excenta))*100) as ren,      (select COALESCE(sum(monto),0) from  factura_detalle_pago where medio_pago=1 and id_factura=id_t) as efectivo,     (select COALESCE(sum(monto),0) from  factura_detalle_pago where medio_pago=2 and id_factura=id_t) as tdebito,     (select COALESCE(sum(monto),0) from  factura_detalle_pago where medio_pago=4 and id_factura=id_t) as tcredito,     (select COALESCE(sum(monto),0) from  factura_detalle_pago where medio_pago >=7 and id_factura=id_t) as otros, id_ptv FROM     factura_caja AS fc where estado !=2) sc_sel_esp1 " . $where_ok . ") SC_sel1 INNER JOIN (";
         $comando .= "select " . $cmps_quebras2 . " from (SELECT     id_t,    (SELECT razon_social from clientes where id_cliente = fc.cliente) AS nom,     cliente,     identificacion,    date(fecha_fact) as fec,     doc_factura,     centrocost,     usuario,    valor_iva,     valor_neto,     tipo_pago,    base_calculo,     reteiva,     reteica,     retefuente,     tipo_venta,     impo_consumo,    valor_bruto,   (costo_mcia_gravada+costo_mcia_excenta) as costo,  (((valor_neto-valor_iva-(costo_mcia_gravada+costo_mcia_excenta))   /(costo_mcia_gravada+costo_mcia_excenta))*100) as ren,      (select COALESCE(sum(monto),0) from  factura_detalle_pago where medio_pago=1 and id_factura=id_t) as efectivo,     (select COALESCE(sum(monto),0) from  factura_detalle_pago where medio_pago=2 and id_factura=id_t) as tdebito,     (select COALESCE(sum(monto),0) from  factura_detalle_pago where medio_pago=4 and id_factura=id_t) as tcredito,     (select COALESCE(sum(monto),0) from  factura_detalle_pago where medio_pago >=7 and id_factura=id_t) as otros, id_ptv FROM     factura_caja AS fc where estado !=2) sc_sel_esp2 " . $where_ok . " group by " . $group . $sc_having . ") SC_sel2 ";
         $comando .= " ON " . $join;
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
         $cmd_simp = "select count(*), sum(valor_iva), sum(reteiva), sum(reteica), sum(retefuente), sum(efectivo), sum(tdebito), sum(tcredito), sum(otros), sum(valor_neto)#@#cmps_quebras#@# from (SELECT     id_t,    (SELECT razon_social from clientes where id_cliente = fc.cliente) AS nom,     cliente,     identificacion,    date(fecha_fact) as fec,     doc_factura,     centrocost,     usuario,    valor_iva,     valor_neto,     tipo_pago,    base_calculo,     reteiva,     reteica,     retefuente,     tipo_venta,     impo_consumo,    valor_bruto,   (costo_mcia_gravada+costo_mcia_excenta) as costo,  (((valor_neto-valor_iva-(costo_mcia_gravada+costo_mcia_excenta))   /(costo_mcia_gravada+costo_mcia_excenta))*100) as ren,      (select COALESCE(sum(monto),0) from  factura_detalle_pago where medio_pago=1 and id_factura=id_t) as efectivo,     (select COALESCE(sum(monto),0) from  factura_detalle_pago where medio_pago=2 and id_factura=id_t) as tdebito,     (select COALESCE(sum(monto),0) from  factura_detalle_pago where medio_pago=4 and id_factura=id_t) as tcredito,     (select COALESCE(sum(monto),0) from  factura_detalle_pago where medio_pago >=7 and id_factura=id_t) as otros, id_ptv FROM     factura_caja AS fc where estado !=2) sc_sel_esp " . $where_ok;
         $comando  = "select count(*), sum(SC_metric1), sum(SC_metric2), sum(SC_metric3), sum(SC_metric4), sum(SC_metric5), sum(SC_metric6), sum(SC_metric7), sum(SC_metric8), sum(SC_metric9)#@#cmps_quebras#@# from (";
         $comando .= "select valor_iva as SC_metric1,reteiva as SC_metric2,reteica as SC_metric3,retefuente as SC_metric4,efectivo as SC_metric5,tdebito as SC_metric6,tcredito as SC_metric7,otros as SC_metric8,valor_neto as SC_metric9, " . $cmps_quebras1 . " from (SELECT     id_t,    (SELECT razon_social from clientes where id_cliente = fc.cliente) AS nom,     cliente,     identificacion,    date(fecha_fact) as fec,     doc_factura,     centrocost,     usuario,    valor_iva,     valor_neto,     tipo_pago,    base_calculo,     reteiva,     reteica,     retefuente,     tipo_venta,     impo_consumo,    valor_bruto,   (costo_mcia_gravada+costo_mcia_excenta) as costo,  (((valor_neto-valor_iva-(costo_mcia_gravada+costo_mcia_excenta))   /(costo_mcia_gravada+costo_mcia_excenta))*100) as ren,      (select COALESCE(sum(monto),0) from  factura_detalle_pago where medio_pago=1 and id_factura=id_t) as efectivo,     (select COALESCE(sum(monto),0) from  factura_detalle_pago where medio_pago=2 and id_factura=id_t) as tdebito,     (select COALESCE(sum(monto),0) from  factura_detalle_pago where medio_pago=4 and id_factura=id_t) as tcredito,     (select COALESCE(sum(monto),0) from  factura_detalle_pago where medio_pago >=7 and id_factura=id_t) as otros, id_ptv FROM     factura_caja AS fc where estado !=2) sc_sel_esp1 " . $where_ok . ") SC_sel1 INNER JOIN (";
         $comando .= "select " . $cmps_quebras2 . " from (SELECT     id_t,    (SELECT razon_social from clientes where id_cliente = fc.cliente) AS nom,     cliente,     identificacion,    date(fecha_fact) as fec,     doc_factura,     centrocost,     usuario,    valor_iva,     valor_neto,     tipo_pago,    base_calculo,     reteiva,     reteica,     retefuente,     tipo_venta,     impo_consumo,    valor_bruto,   (costo_mcia_gravada+costo_mcia_excenta) as costo,  (((valor_neto-valor_iva-(costo_mcia_gravada+costo_mcia_excenta))   /(costo_mcia_gravada+costo_mcia_excenta))*100) as ren,      (select COALESCE(sum(monto),0) from  factura_detalle_pago where medio_pago=1 and id_factura=id_t) as efectivo,     (select COALESCE(sum(monto),0) from  factura_detalle_pago where medio_pago=2 and id_factura=id_t) as tdebito,     (select COALESCE(sum(monto),0) from  factura_detalle_pago where medio_pago=4 and id_factura=id_t) as tcredito,     (select COALESCE(sum(monto),0) from  factura_detalle_pago where medio_pago >=7 and id_factura=id_t) as otros, id_ptv FROM     factura_caja AS fc where estado !=2) sc_sel_esp2 " . $where_ok . " group by " . $group . $sc_having . ") SC_sel2 ";
         $comando .= " ON " . $join;
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
         $cmd_simp = "select count(*), sum(valor_iva), sum(reteiva), sum(reteica), sum(retefuente), sum(efectivo), sum(tdebito), sum(tcredito), sum(otros), sum(valor_neto)#@#cmps_quebras#@# from (SELECT     id_t,    (SELECT razon_social from clientes where id_cliente = fc.cliente) AS nom,     cliente,     identificacion,    date(fecha_fact) as fec,     doc_factura,     centrocost,     usuario,    valor_iva,     valor_neto,     tipo_pago,    base_calculo,     reteiva,     reteica,     retefuente,     tipo_venta,     impo_consumo,    valor_bruto,   (costo_mcia_gravada+costo_mcia_excenta) as costo,  (((valor_neto-valor_iva-(costo_mcia_gravada+costo_mcia_excenta))   /(costo_mcia_gravada+costo_mcia_excenta))*100) as ren,      (select COALESCE(sum(monto),0) from  factura_detalle_pago where medio_pago=1 and id_factura=id_t) as efectivo,     (select COALESCE(sum(monto),0) from  factura_detalle_pago where medio_pago=2 and id_factura=id_t) as tdebito,     (select COALESCE(sum(monto),0) from  factura_detalle_pago where medio_pago=4 and id_factura=id_t) as tcredito,     (select COALESCE(sum(monto),0) from  factura_detalle_pago where medio_pago >=7 and id_factura=id_t) as otros, id_ptv FROM     factura_caja AS fc where estado !=2) sc_sel_esp " . $where_ok;
         $comando  = "select count(*), sum(SC_metric1), sum(SC_metric2), sum(SC_metric3), sum(SC_metric4), sum(SC_metric5), sum(SC_metric6), sum(SC_metric7), sum(SC_metric8), sum(SC_metric9)#@#cmps_quebras#@# from (";
         $comando .= "select valor_iva as SC_metric1,reteiva as SC_metric2,reteica as SC_metric3,retefuente as SC_metric4,efectivo as SC_metric5,tdebito as SC_metric6,tcredito as SC_metric7,otros as SC_metric8,valor_neto as SC_metric9, " . $cmps_quebras1 . " from (SELECT     id_t,    (SELECT razon_social from clientes where id_cliente = fc.cliente) AS nom,     cliente,     identificacion,    date(fecha_fact) as fec,     doc_factura,     centrocost,     usuario,    valor_iva,     valor_neto,     tipo_pago,    base_calculo,     reteiva,     reteica,     retefuente,     tipo_venta,     impo_consumo,    valor_bruto,   (costo_mcia_gravada+costo_mcia_excenta) as costo,  (((valor_neto-valor_iva-(costo_mcia_gravada+costo_mcia_excenta))   /(costo_mcia_gravada+costo_mcia_excenta))*100) as ren,      (select COALESCE(sum(monto),0) from  factura_detalle_pago where medio_pago=1 and id_factura=id_t) as efectivo,     (select COALESCE(sum(monto),0) from  factura_detalle_pago where medio_pago=2 and id_factura=id_t) as tdebito,     (select COALESCE(sum(monto),0) from  factura_detalle_pago where medio_pago=4 and id_factura=id_t) as tcredito,     (select COALESCE(sum(monto),0) from  factura_detalle_pago where medio_pago >=7 and id_factura=id_t) as otros, id_ptv FROM     factura_caja AS fc where estado !=2) sc_sel_esp1 " . $where_ok . ") SC_sel1 INNER JOIN (";
         $comando .= "select " . $cmps_quebras2 . " from (SELECT     id_t,    (SELECT razon_social from clientes where id_cliente = fc.cliente) AS nom,     cliente,     identificacion,    date(fecha_fact) as fec,     doc_factura,     centrocost,     usuario,    valor_iva,     valor_neto,     tipo_pago,    base_calculo,     reteiva,     reteica,     retefuente,     tipo_venta,     impo_consumo,    valor_bruto,   (costo_mcia_gravada+costo_mcia_excenta) as costo,  (((valor_neto-valor_iva-(costo_mcia_gravada+costo_mcia_excenta))   /(costo_mcia_gravada+costo_mcia_excenta))*100) as ren,      (select COALESCE(sum(monto),0) from  factura_detalle_pago where medio_pago=1 and id_factura=id_t) as efectivo,     (select COALESCE(sum(monto),0) from  factura_detalle_pago where medio_pago=2 and id_factura=id_t) as tdebito,     (select COALESCE(sum(monto),0) from  factura_detalle_pago where medio_pago=4 and id_factura=id_t) as tcredito,     (select COALESCE(sum(monto),0) from  factura_detalle_pago where medio_pago >=7 and id_factura=id_t) as otros, id_ptv FROM     factura_caja AS fc where estado !=2) sc_sel_esp2 " . $where_ok . " group by " . $group . $sc_having . ") SC_sel2 ";
         $comando .= " ON " . $join;
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
      { 
         $cmd_simp = "select count(*), sum(valor_iva), sum(reteiva), sum(reteica), sum(retefuente), sum(efectivo), sum(tdebito), sum(tcredito), sum(otros), sum(valor_neto)#@#cmps_quebras#@# from (SELECT     id_t,    (SELECT razon_social from clientes where id_cliente = fc.cliente) AS nom,     cliente,     identificacion,    date(fecha_fact) as fec,     doc_factura,     centrocost,     usuario,    valor_iva,     valor_neto,     tipo_pago,    base_calculo,     reteiva,     reteica,     retefuente,     tipo_venta,     impo_consumo,    valor_bruto,   (costo_mcia_gravada+costo_mcia_excenta) as costo,  (((valor_neto-valor_iva-(costo_mcia_gravada+costo_mcia_excenta))   /(costo_mcia_gravada+costo_mcia_excenta))*100) as ren,      (select COALESCE(sum(monto),0) from  factura_detalle_pago where medio_pago=1 and id_factura=id_t) as efectivo,     (select COALESCE(sum(monto),0) from  factura_detalle_pago where medio_pago=2 and id_factura=id_t) as tdebito,     (select COALESCE(sum(monto),0) from  factura_detalle_pago where medio_pago=4 and id_factura=id_t) as tcredito,     (select COALESCE(sum(monto),0) from  factura_detalle_pago where medio_pago >=7 and id_factura=id_t) as otros, id_ptv FROM     factura_caja AS fc where estado !=2) sc_sel_esp " . $where_ok;
         $comando  = "select count(*), sum(SC_metric1), sum(SC_metric2), sum(SC_metric3), sum(SC_metric4), sum(SC_metric5), sum(SC_metric6), sum(SC_metric7), sum(SC_metric8), sum(SC_metric9)#@#cmps_quebras#@# from (";
         $comando .= "select valor_iva as SC_metric1,reteiva as SC_metric2,reteica as SC_metric3,retefuente as SC_metric4,efectivo as SC_metric5,tdebito as SC_metric6,tcredito as SC_metric7,otros as SC_metric8,valor_neto as SC_metric9, " . $cmps_quebras1 . " from (SELECT     id_t,    (SELECT razon_social from clientes where id_cliente = fc.cliente) AS nom,     cliente,     identificacion,    date(fecha_fact) as fec,     doc_factura,     centrocost,     usuario,    valor_iva,     valor_neto,     tipo_pago,    base_calculo,     reteiva,     reteica,     retefuente,     tipo_venta,     impo_consumo,    valor_bruto,   (costo_mcia_gravada+costo_mcia_excenta) as costo,  (((valor_neto-valor_iva-(costo_mcia_gravada+costo_mcia_excenta))   /(costo_mcia_gravada+costo_mcia_excenta))*100) as ren,      (select COALESCE(sum(monto),0) from  factura_detalle_pago where medio_pago=1 and id_factura=id_t) as efectivo,     (select COALESCE(sum(monto),0) from  factura_detalle_pago where medio_pago=2 and id_factura=id_t) as tdebito,     (select COALESCE(sum(monto),0) from  factura_detalle_pago where medio_pago=4 and id_factura=id_t) as tcredito,     (select COALESCE(sum(monto),0) from  factura_detalle_pago where medio_pago >=7 and id_factura=id_t) as otros, id_ptv FROM     factura_caja AS fc where estado !=2) sc_sel_esp1 " . $where_ok . ") SC_sel1 INNER JOIN (";
         $comando .= "select " . $cmps_quebras2 . " from (SELECT     id_t,    (SELECT razon_social from clientes where id_cliente = fc.cliente) AS nom,     cliente,     identificacion,    date(fecha_fact) as fec,     doc_factura,     centrocost,     usuario,    valor_iva,     valor_neto,     tipo_pago,    base_calculo,     reteiva,     reteica,     retefuente,     tipo_venta,     impo_consumo,    valor_bruto,   (costo_mcia_gravada+costo_mcia_excenta) as costo,  (((valor_neto-valor_iva-(costo_mcia_gravada+costo_mcia_excenta))   /(costo_mcia_gravada+costo_mcia_excenta))*100) as ren,      (select COALESCE(sum(monto),0) from  factura_detalle_pago where medio_pago=1 and id_factura=id_t) as efectivo,     (select COALESCE(sum(monto),0) from  factura_detalle_pago where medio_pago=2 and id_factura=id_t) as tdebito,     (select COALESCE(sum(monto),0) from  factura_detalle_pago where medio_pago=4 and id_factura=id_t) as tcredito,     (select COALESCE(sum(monto),0) from  factura_detalle_pago where medio_pago >=7 and id_factura=id_t) as otros, id_ptv FROM     factura_caja AS fc where estado !=2) sc_sel_esp2 " . $where_ok . " group by " . $group . $sc_having . ") SC_sel2 ";
         $comando .= " ON " . $join;
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
      { 
         $cmd_simp = "select count(*), sum(valor_iva), sum(reteiva), sum(reteica), sum(retefuente), sum(efectivo), sum(tdebito), sum(tcredito), sum(otros), sum(valor_neto)#@#cmps_quebras#@# from (SELECT     id_t,    (SELECT razon_social from clientes where id_cliente = fc.cliente) AS nom,     cliente,     identificacion,    date(fecha_fact) as fec,     doc_factura,     centrocost,     usuario,    valor_iva,     valor_neto,     tipo_pago,    base_calculo,     reteiva,     reteica,     retefuente,     tipo_venta,     impo_consumo,    valor_bruto,   (costo_mcia_gravada+costo_mcia_excenta) as costo,  (((valor_neto-valor_iva-(costo_mcia_gravada+costo_mcia_excenta))   /(costo_mcia_gravada+costo_mcia_excenta))*100) as ren,      (select COALESCE(sum(monto),0) from  factura_detalle_pago where medio_pago=1 and id_factura=id_t) as efectivo,     (select COALESCE(sum(monto),0) from  factura_detalle_pago where medio_pago=2 and id_factura=id_t) as tdebito,     (select COALESCE(sum(monto),0) from  factura_detalle_pago where medio_pago=4 and id_factura=id_t) as tcredito,     (select COALESCE(sum(monto),0) from  factura_detalle_pago where medio_pago >=7 and id_factura=id_t) as otros, id_ptv FROM     factura_caja AS fc where estado !=2) sc_sel_esp " . $where_ok;
         $comando  = "select count(*), sum(SC_metric1), sum(SC_metric2), sum(SC_metric3), sum(SC_metric4), sum(SC_metric5), sum(SC_metric6), sum(SC_metric7), sum(SC_metric8), sum(SC_metric9)#@#cmps_quebras#@# from (";
         $comando .= "select valor_iva as SC_metric1,reteiva as SC_metric2,reteica as SC_metric3,retefuente as SC_metric4,efectivo as SC_metric5,tdebito as SC_metric6,tcredito as SC_metric7,otros as SC_metric8,valor_neto as SC_metric9, " . $cmps_quebras1 . " from (SELECT     id_t,    (SELECT razon_social from clientes where id_cliente = fc.cliente) AS nom,     cliente,     identificacion,    date(fecha_fact) as fec,     doc_factura,     centrocost,     usuario,    valor_iva,     valor_neto,     tipo_pago,    base_calculo,     reteiva,     reteica,     retefuente,     tipo_venta,     impo_consumo,    valor_bruto,   (costo_mcia_gravada+costo_mcia_excenta) as costo,  (((valor_neto-valor_iva-(costo_mcia_gravada+costo_mcia_excenta))   /(costo_mcia_gravada+costo_mcia_excenta))*100) as ren,      (select COALESCE(sum(monto),0) from  factura_detalle_pago where medio_pago=1 and id_factura=id_t) as efectivo,     (select COALESCE(sum(monto),0) from  factura_detalle_pago where medio_pago=2 and id_factura=id_t) as tdebito,     (select COALESCE(sum(monto),0) from  factura_detalle_pago where medio_pago=4 and id_factura=id_t) as tcredito,     (select COALESCE(sum(monto),0) from  factura_detalle_pago where medio_pago >=7 and id_factura=id_t) as otros, id_ptv FROM     factura_caja AS fc where estado !=2) sc_sel_esp1 " . $where_ok . ") SC_sel1 INNER JOIN (";
         $comando .= "select " . $cmps_quebras2 . " from (SELECT     id_t,    (SELECT razon_social from clientes where id_cliente = fc.cliente) AS nom,     cliente,     identificacion,    date(fecha_fact) as fec,     doc_factura,     centrocost,     usuario,    valor_iva,     valor_neto,     tipo_pago,    base_calculo,     reteiva,     reteica,     retefuente,     tipo_venta,     impo_consumo,    valor_bruto,   (costo_mcia_gravada+costo_mcia_excenta) as costo,  (((valor_neto-valor_iva-(costo_mcia_gravada+costo_mcia_excenta))   /(costo_mcia_gravada+costo_mcia_excenta))*100) as ren,      (select COALESCE(sum(monto),0) from  factura_detalle_pago where medio_pago=1 and id_factura=id_t) as efectivo,     (select COALESCE(sum(monto),0) from  factura_detalle_pago where medio_pago=2 and id_factura=id_t) as tdebito,     (select COALESCE(sum(monto),0) from  factura_detalle_pago where medio_pago=4 and id_factura=id_t) as tcredito,     (select COALESCE(sum(monto),0) from  factura_detalle_pago where medio_pago >=7 and id_factura=id_t) as otros, id_ptv FROM     factura_caja AS fc where estado !=2) sc_sel_esp2 " . $where_ok . " group by " . $group . $sc_having . ") SC_sel2 ";
         $comando .= " ON " . $join;
      } 
      else 
      { 
         $cmd_simp = "select count(*), sum(valor_iva), sum(reteiva), sum(reteica), sum(retefuente), sum(efectivo), sum(tdebito), sum(tcredito), sum(otros), sum(valor_neto)#@#cmps_quebras#@# from (SELECT     id_t,    (SELECT razon_social from clientes where id_cliente = fc.cliente) AS nom,     cliente,     identificacion,    date(fecha_fact) as fec,     doc_factura,     centrocost,     usuario,    valor_iva,     valor_neto,     tipo_pago,    base_calculo,     reteiva,     reteica,     retefuente,     tipo_venta,     impo_consumo,    valor_bruto,   (costo_mcia_gravada+costo_mcia_excenta) as costo,  (((valor_neto-valor_iva-(costo_mcia_gravada+costo_mcia_excenta))   /(costo_mcia_gravada+costo_mcia_excenta))*100) as ren,      (select COALESCE(sum(monto),0) from  factura_detalle_pago where medio_pago=1 and id_factura=id_t) as efectivo,     (select COALESCE(sum(monto),0) from  factura_detalle_pago where medio_pago=2 and id_factura=id_t) as tdebito,     (select COALESCE(sum(monto),0) from  factura_detalle_pago where medio_pago=4 and id_factura=id_t) as tcredito,     (select COALESCE(sum(monto),0) from  factura_detalle_pago where medio_pago >=7 and id_factura=id_t) as otros, id_ptv FROM     factura_caja AS fc where estado !=2) sc_sel_esp " . $where_ok;
         $comando  = "select count(*), sum(SC_metric1), sum(SC_metric2), sum(SC_metric3), sum(SC_metric4), sum(SC_metric5), sum(SC_metric6), sum(SC_metric7), sum(SC_metric8), sum(SC_metric9)#@#cmps_quebras#@# from (";
         $comando .= "select valor_iva as SC_metric1,reteiva as SC_metric2,reteica as SC_metric3,retefuente as SC_metric4,efectivo as SC_metric5,tdebito as SC_metric6,tcredito as SC_metric7,otros as SC_metric8,valor_neto as SC_metric9, " . $cmps_quebras1 . " from (SELECT     id_t,    (SELECT razon_social from clientes where id_cliente = fc.cliente) AS nom,     cliente,     identificacion,    date(fecha_fact) as fec,     doc_factura,     centrocost,     usuario,    valor_iva,     valor_neto,     tipo_pago,    base_calculo,     reteiva,     reteica,     retefuente,     tipo_venta,     impo_consumo,    valor_bruto,   (costo_mcia_gravada+costo_mcia_excenta) as costo,  (((valor_neto-valor_iva-(costo_mcia_gravada+costo_mcia_excenta))   /(costo_mcia_gravada+costo_mcia_excenta))*100) as ren,      (select COALESCE(sum(monto),0) from  factura_detalle_pago where medio_pago=1 and id_factura=id_t) as efectivo,     (select COALESCE(sum(monto),0) from  factura_detalle_pago where medio_pago=2 and id_factura=id_t) as tdebito,     (select COALESCE(sum(monto),0) from  factura_detalle_pago where medio_pago=4 and id_factura=id_t) as tcredito,     (select COALESCE(sum(monto),0) from  factura_detalle_pago where medio_pago >=7 and id_factura=id_t) as otros, id_ptv FROM     factura_caja AS fc where estado !=2) sc_sel_esp1 " . $where_ok . ") SC_sel1 INNER JOIN (";
         $comando .= "select " . $cmps_quebras2 . " from (SELECT     id_t,    (SELECT razon_social from clientes where id_cliente = fc.cliente) AS nom,     cliente,     identificacion,    date(fecha_fact) as fec,     doc_factura,     centrocost,     usuario,    valor_iva,     valor_neto,     tipo_pago,    base_calculo,     reteiva,     reteica,     retefuente,     tipo_venta,     impo_consumo,    valor_bruto,   (costo_mcia_gravada+costo_mcia_excenta) as costo,  (((valor_neto-valor_iva-(costo_mcia_gravada+costo_mcia_excenta))   /(costo_mcia_gravada+costo_mcia_excenta))*100) as ren,      (select COALESCE(sum(monto),0) from  factura_detalle_pago where medio_pago=1 and id_factura=id_t) as efectivo,     (select COALESCE(sum(monto),0) from  factura_detalle_pago where medio_pago=2 and id_factura=id_t) as tdebito,     (select COALESCE(sum(monto),0) from  factura_detalle_pago where medio_pago=4 and id_factura=id_t) as tcredito,     (select COALESCE(sum(monto),0) from  factura_detalle_pago where medio_pago >=7 and id_factura=id_t) as otros, id_ptv FROM     factura_caja AS fc where estado !=2) sc_sel_esp2 " .  $where_ok . " group by " . $group . $sc_having . ") SC_sel2 ";
         $comando .= " ON " . $join;
      } 
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_retencion_venta']['sql_tot_res']))
      {
         $_SESSION['sc_session'][$this->Ini->sc_page]['grid_retencion_venta']['sql_tot_res'] = str_replace("#@#cmps_quebras#@#", "", $comando);
      }
      $comando  = str_replace("#@#cmps_quebras#@#", "," . $cmps_quebras, $comando);
      $comando .= " group by " . $cmps_quebras . " order by " .  $cmps_quebras;
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_retencion_venta']['Res_search_metric_use']) || empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_retencion_venta']['Res_search_metric_use']))
      {
          $comando = $cmd_simp;
          $cmps_S  = "";
          foreach ($cmps_quebrasS as $alias => $sql)
          {
              $cmps_S .= empty($cmps_S) ? $sql : ", " . $sql;
          }
          $comando = str_replace("#@#cmps_quebras#@#", "," . $cmps_S, $comando);
          $order_group = "";
          foreach ($cmps_quebrasS as $alias => $cada_tst)
          {
              $cada_tst = trim($cada_tst);
              $pos = strpos(" " . $order_group, " " . $cada_tst);
              if ($pos === false)
              {
                  $order_group .= (!empty($order_group)) ? ", " . $cada_tst : $cada_tst;
              }
          }
          $comando .= " group by " . $order_group . " order by " .  $order_group;
      }
      $comando  = $this->Ajust_statistic($comando);
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $comando;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
      if (!$rt = $this->Db->Execute($comando))
      {
         $this->Erro->mensagem(__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
         exit;
      }
      $format_dimensions = array();
      $format_dimensions['centrocost']['reg'] = "S";
      $format_dimensions['centrocost']['msk'] = "";
      while (!$rt->EOF)
      {
          $sql_where = "";
          foreach ($Cmp_dim as $Cada_dim => $Ind_sql)
          {
              $prep_look  = $Cada_dim . "_SC_look";
              $$prep_look = $rt->fields[$Ind_sql];
              $SC_prep = $this->Ini->Get_format_dimension($Ind_sql, 'centrocost', $Cada_dim, $rt, $format_dimensions[$Cada_dim]['reg'], $format_dimensions[$Cada_dim]['msk']);
              $SC_orig = $Cada_dim . "_orig";
              $SC_graf = "val_grafico_" . $Cada_dim;
              $$Cada_dim = $SC_prep['fmt'];
              $$SC_orig = $SC_prep['orig'];
              if ($Cada_dim == "centrocost") {
                  $this->Lookup->lookup_centrocost_centrocost($$Cada_dim,  $centrocost);
              }
              if (null === $$Cada_dim)
              {
                  $$Cada_dim = '';
              }
              if (null === $$SC_orig)
              {
                  $$SC_orig = '__SCNULL__';
              }
              $$SC_graf = $$Cada_dim;
              if ($Tem_estat_manual)
              {
                  $Format_tst = $this->Ini->Get_Gb_date_format($ind_qb, $Cada_dim);
                  if (!empty($Format_tst))
                  {
                      $val_sql  = $rt->fields[$Ind_sql];
                      if ($Format_tst == 'YYYYMMDDHHII')
                      {
                          $val_sql .= "-" . $rt->fields[$Ind_sql + 1] . "-" . $rt->fields[$Ind_sql + 2] . " " . $rt->fields[$Ind_sql + 3] . ":" . $rt->fields[$Ind_sql + 4];
                      }
                      if ($Format_tst == 'YYYYMMDDHH')
                      {
                          $val_sql .= "-" . $rt->fields[$Ind_sql + 1] . "-" . $rt->fields[$Ind_sql + 2] . " " . $rt->fields[$Ind_sql + 3];
                      }
                      if ($Format_tst == 'YYYYMMDD2')
                      {
                          $val_sql .= "-" . $rt->fields[$Ind_sql + 1] . "-" . $rt->fields[$Ind_sql + 2];
                      }
                      if ($Format_tst == 'YYYYMM')
                      {
                          $val_sql .= "-" . $rt->fields[$Ind_sql + 1];
                      }
                      if ($Format_tst == 'YYYYHH' || $Format_tst == 'YYYYDD' || $Format_tst == 'YYYYDAYNAME' || $Format_tst == 'YYYYWEEK' || $Format_tst == 'YYYYBIMONTHLY' || $Format_tst == 'YYYYQUARTER' || $Format_tst == 'YYYYFOURMONTHS' || $Format_tst == 'YYYYSEMIANNUAL')
                      {
                          $val_sql .= $rt->fields[$Ind_sql + 1];
                      }
                      if ($Format_tst == 'HHIISS')
                      {
                          $val_sql  = $rt->fields[$Ind_sql] . ":" . $rt->fields[$Ind_sql + 1] . ":" . $rt->fields[$Ind_sql + 2];
                      }
                      if ($Format_tst == 'HHII')
                      {
                          $val_sql  = $rt->fields[$Ind_sql] . ":" . $rt->fields[$Ind_sql + 1];
                      }
                      $Str_arg_sum = $this->Ini->Get_date_arg_sum($val_sql, $Format_tst, $cmp_sql_def[$Cada_dim], true);
                      $Str_arg_sql = ($Str_arg_sum == " is null") ? $cmp_sql_def[$Cada_dim] : $this->Ini->Get_sql_date_groupby($cmp_sql_def[$Cada_dim], $Format_tst);
                  }
                  elseif (isset($cmp_sql_tp_num[$Cada_dim]))
                  {
                      $Str_arg_sql = $cmp_sql_def[$Cada_dim];
                      $Str_arg_sum = " = " . $rt->fields[$Ind_sql];
                  }
                  else
                  {
                      $Str_arg_sql = $cmp_sql_def[$Cada_dim];
                      $Str_arg_sum = " = " . $this->Db->qstr($rt->fields[$Ind_sql]);
                  }
                  $sql_where .= (!empty($sql_where)) ? " and " : "";
                  $sql_where .= $Str_arg_sql . $Str_arg_sum;
              }
          }
          if ($Tem_estat_manual)
          {
              $where_ok = (empty($this->sc_where_atual)) ? " where " . $sql_where : $this->sc_where_atual . " and " . $sql_where;
              $vl_statistic = $this->Calc_statist_manual_centrocost($where_ok);
              foreach ($vl_statistic as $ind => $val)
              {
                  $rt->fields[$ind] = $val;
              }
          }
          $rt->fields[1] = str_replace(",", ".", $rt->fields[1]);
          $rt->fields[1] = (strpos(strtolower($rt->fields[1]), "e")) ? (float)$rt->fields[1] : $rt->fields[1]; 
          $rt->fields[1] = (string)$rt->fields[1];
          if ($rt->fields[1] == "") 
          {
              $rt->fields[1] = 0;
          }
          if (substr($rt->fields[1], 0, 1) == ".") 
          {
              $rt->fields[1] = "0" . $rt->fields[1];
          }
          if (substr($rt->fields[1], 0, 2) == "-.") 
          {
              $rt->fields[1] = "-0" . substr($rt->fields[1], 1);
          }
          nmgp_Trunc_Num($rt->fields[1], 2);
          $rt->fields[2] = str_replace(",", ".", $rt->fields[2]);
          $rt->fields[2] = (strpos(strtolower($rt->fields[2]), "e")) ? (float)$rt->fields[2] : $rt->fields[2]; 
          $rt->fields[2] = (string)$rt->fields[2];
          if ($rt->fields[2] == "") 
          {
              $rt->fields[2] = 0;
          }
          if (substr($rt->fields[2], 0, 1) == ".") 
          {
              $rt->fields[2] = "0" . $rt->fields[2];
          }
          if (substr($rt->fields[2], 0, 2) == "-.") 
          {
              $rt->fields[2] = "-0" . substr($rt->fields[2], 1);
          }
          nmgp_Trunc_Num($rt->fields[2], 2);
          $rt->fields[3] = str_replace(",", ".", $rt->fields[3]);
          $rt->fields[3] = (strpos(strtolower($rt->fields[3]), "e")) ? (float)$rt->fields[3] : $rt->fields[3]; 
          $rt->fields[3] = (string)$rt->fields[3];
          if ($rt->fields[3] == "") 
          {
              $rt->fields[3] = 0;
          }
          if (substr($rt->fields[3], 0, 1) == ".") 
          {
              $rt->fields[3] = "0" . $rt->fields[3];
          }
          if (substr($rt->fields[3], 0, 2) == "-.") 
          {
              $rt->fields[3] = "-0" . substr($rt->fields[3], 1);
          }
          nmgp_Trunc_Num($rt->fields[3], 2);
          $rt->fields[4] = str_replace(",", ".", $rt->fields[4]);
          $rt->fields[4] = (strpos(strtolower($rt->fields[4]), "e")) ? (float)$rt->fields[4] : $rt->fields[4]; 
          $rt->fields[4] = (string)$rt->fields[4];
          if ($rt->fields[4] == "") 
          {
              $rt->fields[4] = 0;
          }
          if (substr($rt->fields[4], 0, 1) == ".") 
          {
              $rt->fields[4] = "0" . $rt->fields[4];
          }
          if (substr($rt->fields[4], 0, 2) == "-.") 
          {
              $rt->fields[4] = "-0" . substr($rt->fields[4], 1);
          }
          nmgp_Trunc_Num($rt->fields[4], 2);
          $rt->fields[5] = str_replace(",", ".", $rt->fields[5]);
          $rt->fields[5] = (strpos(strtolower($rt->fields[5]), "e")) ? (float)$rt->fields[5] : $rt->fields[5]; 
          $rt->fields[5] = (string)$rt->fields[5];
          if ($rt->fields[5] == "") 
          {
              $rt->fields[5] = 0;
          }
          if (substr($rt->fields[5], 0, 1) == ".") 
          {
              $rt->fields[5] = "0" . $rt->fields[5];
          }
          if (substr($rt->fields[5], 0, 2) == "-.") 
          {
              $rt->fields[5] = "-0" . substr($rt->fields[5], 1);
          }
          nmgp_Trunc_Num($rt->fields[5], 2);
          $rt->fields[6] = str_replace(",", ".", $rt->fields[6]);
          $rt->fields[6] = (strpos(strtolower($rt->fields[6]), "e")) ? (float)$rt->fields[6] : $rt->fields[6]; 
          $rt->fields[6] = (string)$rt->fields[6];
          if ($rt->fields[6] == "") 
          {
              $rt->fields[6] = 0;
          }
          if (substr($rt->fields[6], 0, 1) == ".") 
          {
              $rt->fields[6] = "0" . $rt->fields[6];
          }
          if (substr($rt->fields[6], 0, 2) == "-.") 
          {
              $rt->fields[6] = "-0" . substr($rt->fields[6], 1);
          }
          nmgp_Trunc_Num($rt->fields[6], 2);
          $rt->fields[7] = str_replace(",", ".", $rt->fields[7]);
          $rt->fields[7] = (strpos(strtolower($rt->fields[7]), "e")) ? (float)$rt->fields[7] : $rt->fields[7]; 
          $rt->fields[7] = (string)$rt->fields[7];
          if ($rt->fields[7] == "") 
          {
              $rt->fields[7] = 0;
          }
          if (substr($rt->fields[7], 0, 1) == ".") 
          {
              $rt->fields[7] = "0" . $rt->fields[7];
          }
          if (substr($rt->fields[7], 0, 2) == "-.") 
          {
              $rt->fields[7] = "-0" . substr($rt->fields[7], 1);
          }
          nmgp_Trunc_Num($rt->fields[7], 2);
          $rt->fields[8] = str_replace(",", ".", $rt->fields[8]);
          $rt->fields[8] = (strpos(strtolower($rt->fields[8]), "e")) ? (float)$rt->fields[8] : $rt->fields[8]; 
          $rt->fields[8] = (string)$rt->fields[8];
          if ($rt->fields[8] == "") 
          {
              $rt->fields[8] = 0;
          }
          if (substr($rt->fields[8], 0, 1) == ".") 
          {
              $rt->fields[8] = "0" . $rt->fields[8];
          }
          if (substr($rt->fields[8], 0, 2) == "-.") 
          {
              $rt->fields[8] = "-0" . substr($rt->fields[8], 1);
          }
          nmgp_Trunc_Num($rt->fields[8], 2);
          $rt->fields[9] = str_replace(",", ".", $rt->fields[9]);
          $rt->fields[9] = (strpos(strtolower($rt->fields[9]), "e")) ? (float)$rt->fields[9] : $rt->fields[9]; 
          $rt->fields[9] = (string)$rt->fields[9];
          if ($rt->fields[9] == "") 
          {
              $rt->fields[9] = 0;
          }
          if (substr($rt->fields[9], 0, 1) == ".") 
          {
              $rt->fields[9] = "0" . $rt->fields[9];
          }
          if (substr($rt->fields[9], 0, 2) == "-.") 
          {
              $rt->fields[9] = "-0" . substr($rt->fields[9], 1);
          }
          nmgp_Trunc_Num($rt->fields[9], 2);
          $str_tot = "array_total_" . $cmp_tot;
          if (!isset($this->$str_tot))
          {
              $this->$str_tot = array();
          }
          $str_tot = "array_total_" . $cmp_tot . $arr_tots . "[0]";
          eval ('$this->' . $str_tot . ' = ' . $rt->fields[0] . ';');
          $str_grf = "val_grafico_" . $cmp_tot;
          $str_tot = "array_total_" . $cmp_tot . $arr_tots . "[10]";
          eval ('$this->' . $str_tot . ' = $' . $str_grf . ';');
          $str_tot = "array_total_" . $cmp_tot . $arr_tots . "[11]";
          $str_org = $cmp_tot . "_orig";
          eval ('$this->' . $str_tot . ' = $' . $str_org . ';');
          eval ('ksort($this->array_total_' . $cmp_tot . $arr_tots . ');');
          $rt->MoveNext();
      }
      $rt->Close();
   }
   function Ajust_statistic($comando)
   {
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_vfp) || in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_odbc))
      {
          $comando = str_replace(array('count(distinct ','varp(','stdevp(','variance(','stddev('), array('sum(','sum(','sum(','sum(','sum('), $comando);
      }
      if ($this->Ini->nm_tp_variance == "P")
      {
          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
          { 
              $comando = str_replace(array('count(distinct ','varp(','stdevp('), array('count(','var(','stdev('), $comando);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sqlite) && $this->Ini->sqlite_version == "old")
          {
              $comando = str_replace(array('variance(','stddev('), array('sum(','sum('), $comando);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase) && $this->Ini->Ibase_version == "old")
          {
              $comando = str_replace(array('variance(','stddev('), array('sum(','sum('), $comando);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
          {
              $comando = str_replace(array('variance(','stddev('), array('var_pop(','stddev_pop('), $comando);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
          {
                  $comando = str_replace(array('variance(','stddev('), array('var_pop(','stddev_pop('), $comando);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
          {
              $comando = str_replace(array('variance(','stddev('), array('sum(','sum('), $comando);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
          {
              $comando = str_replace(array('variance(','stddev('), array('var_pop(','stddev_pop('), $comando);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
          {
              $comando = str_replace(array('variance(','stddev('), array('var_pop(','stddev_pop('), $comando);
          }
      }
      if ($this->Ini->nm_tp_variance == "A")
      {
          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
          { 
              $comando = str_replace(array('count(distinct ','varp(','stdevp('), array('count(','var(','stdev('), $comando);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sqlite) && $this->Ini->sqlite_version == "old")
          {
              $comando = str_replace(array('variance(','stddev('), array('sum(','sum('), $comando);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
          {
              $comando = str_replace(array('variance(','stddev('), array('var_samp(','stddev_samp('), $comando);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
          {
              $comando = str_replace(array('variance(','stddev('), array('var_samp(','stddev_samp('), $comando);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase) && $this->Ini->Ibase_version == "old")
          {
              $comando = str_replace(array('variance(','stddev('), array('sum(','sum('), $comando);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
          {
                  $comando = str_replace(array('variance(','stddev('), array('var_samp(','stddev_samp('), $comando);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
          {
              $comando = str_replace(array('variance(','stddev('), array('var_samp(','stddev_samp('), $comando);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
          { 
              $comando = str_replace(array('varp(','stdevp('), array('var(','stdev('), $comando);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
          {
              $comando = str_replace('stddev(', 'stdev(', $comando);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
          {
              $comando = str_replace(array('variance(','stddev('), array('variance_samp(','stddev_samp('), $comando);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
          {
              $comando = str_replace(array('variance(','stddev('), array('var_samp(','stddev_samp('), $comando);
          }
      }
      return $comando;
   }

   function nm_conv_data_db($dt_in, $form_in, $form_out)
   {
       $dt_out = $dt_in;
       if (strtoupper($form_in) == "DB_FORMAT")
       {
           if ($dt_out == "null" || $dt_out == "")
           {
               $dt_out = "";
               return $dt_out;
           }
           $form_in = "AAAA-MM-DD";
       }
       if (strtoupper($form_out) == "DB_FORMAT")
       {
           if (empty($dt_out))
           {
               $dt_out = "null";
               return $dt_out;
           }
           $form_out = "AAAA-MM-DD";
       }
       nm_conv_form_data($dt_out, $form_in, $form_out);
       return $dt_out;
   }
   function nm_gera_mask(&$nm_campo, $nm_mask)
   { 
      $trab_campo = $nm_campo;
      $trab_mask  = $nm_mask;
      $tam_campo  = strlen($nm_campo);
      $trab_saida = "";
      $mask_num = false;
      for ($x=0; $x < strlen($trab_mask); $x++)
      {
          if (substr($trab_mask, $x, 1) == "#")
          {
              $mask_num = true;
              break;
          }
      }
      if ($mask_num )
      {
          $ver_duas = explode(";", $trab_mask);
          if (isset($ver_duas[1]) && !empty($ver_duas[1]))
          {
              $cont1 = count(explode("#", $ver_duas[0])) - 1;
              $cont2 = count(explode("#", $ver_duas[1])) - 1;
              if ($cont2 >= $tam_campo)
              {
                  $trab_mask = $ver_duas[1];
              }
              else
              {
                  $trab_mask = $ver_duas[0];
              }
          }
          $tam_mask = strlen($trab_mask);
          $xdados = 0;
          for ($x=0; $x < $tam_mask; $x++)
          {
              if (substr($trab_mask, $x, 1) == "#" && $xdados < $tam_campo)
              {
                  $trab_saida .= substr($trab_campo, $xdados, 1);
                  $xdados++;
              }
              elseif ($xdados < $tam_campo)
              {
                  $trab_saida .= substr($trab_mask, $x, 1);
              }
          }
          if ($xdados < $tam_campo)
          {
              $trab_saida .= substr($trab_campo, $xdados);
          }
          $nm_campo = $trab_saida;
          return;
      }
      for ($ix = strlen($trab_mask); $ix > 0; $ix--)
      {
           $char_mask = substr($trab_mask, $ix - 1, 1);
           if ($char_mask != "x" && $char_mask != "z")
           {
               $trab_saida = $char_mask . $trab_saida;
           }
           else
           {
               if ($tam_campo != 0)
               {
                   $trab_saida = substr($trab_campo, $tam_campo - 1, 1) . $trab_saida;
                   $tam_campo--;
               }
               else
               {
                   $trab_saida = "0" . $trab_saida;
               }
           }
      }
      if ($tam_campo != 0)
      {
          $trab_saida = substr($trab_campo, 0, $tam_campo) . $trab_saida;
          $trab_mask  = str_repeat("z", $tam_campo) . $trab_mask;
      }
   
      $iz = 0; 
      for ($ix = 0; $ix < strlen($trab_mask); $ix++)
      {
           $char_mask = substr($trab_mask, $ix, 1);
           if ($char_mask != "x" && $char_mask != "z")
           {
               if ($char_mask == "." || $char_mask == ",")
               {
                   $trab_saida = substr($trab_saida, 0, $iz) . substr($trab_saida, $iz + 1);
               }
               else
               {
                   $iz++;
               }
           }
           elseif ($char_mask == "x" || substr($trab_saida, $iz, 1) != "0")
           {
               $ix = strlen($trab_mask) + 1;
           }
           else
           {
               $trab_saida = substr($trab_saida, 0, $iz) . substr($trab_saida, $iz + 1);
           }
      }
      $nm_campo = $trab_saida;
   } 
}

?>
