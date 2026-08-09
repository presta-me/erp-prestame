<?php

class grid_asientos_1_total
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
      if (isset($_SESSION['sc_session'][$this->sc_page]['grid_asientos_1']['campos_busca']) && !empty($_SESSION['sc_session'][$this->sc_page]['grid_asientos_1']['campos_busca']))
      { 
          $Busca_temp = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_asientos_1']['campos_busca'];
          if ($_SESSION['scriptcase']['charset'] != "UTF-8")
          {
              $Busca_temp = NM_conv_charset($Busca_temp, $_SESSION['scriptcase']['charset'], "UTF-8");
          }
          $this->fecha_asiento = $Busca_temp['fecha_asiento']; 
          $tmp_pos = strpos($this->fecha_asiento, "##@@");
          if ($tmp_pos !== false && !is_array($this->fecha_asiento))
          {
              $this->fecha_asiento = substr($this->fecha_asiento, 0, $tmp_pos);
          }
          $fecha_asiento_2 = $Busca_temp['fecha_asiento_input_2']; 
          $this->fecha_asiento_2 = $Busca_temp['fecha_asiento_input_2']; 
          $this->valor_iva = $Busca_temp['valor_iva']; 
          $tmp_pos = strpos($this->valor_iva, "##@@");
          if ($tmp_pos !== false && !is_array($this->valor_iva))
          {
              $this->valor_iva = substr($this->valor_iva, 0, $tmp_pos);
          }
          $this->valor_rete = $Busca_temp['valor_rete']; 
          $tmp_pos = strpos($this->valor_rete, "##@@");
          if ($tmp_pos !== false && !is_array($this->valor_rete))
          {
              $this->valor_rete = substr($this->valor_rete, 0, $tmp_pos);
          }
      } 
   }

   //---- 
   function quebra_geral_sc_free_group_by($res_limit=false)
   {
      global $nada, $nm_lang ;
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_asientos_1']['contr_total_geral'] == "OK") 
      { 
          return; 
      } 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_asientos_1']['tot_geral'] = array() ;  
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nm_comando = "select count(*), sum(valor), sum(bases) from (SELECT m.fecha_asiento, m.cuenta, m.debito, m.credito, m.valor_rete, m.valor_iva, ( CASE      WHEN m.valor_rete > 0 THEN IF((select COALESCE(t1.porcentaje,0) from tipo_retenciones t1 where t1.id = m.valor_rete)=0,0,1) WHEN m.valor_iva >0 THEN IF((select COALESCE(t3.porcentaje,0) from tabla_iva t3 where t3.id = m.valor_iva)=0,0,1)     ELSE 0     END) as factor,  (CASE     WHEN (select a.naturaleza from puc a where  a.id_puc = m.idpuccta) = 2 THEN IF(m.credito>0,m.credito,(m.debito*-1))     WHEN (select a.naturaleza from puc a where  a.id_puc = m.idpuccta) = 1 THEN IF(m.debito>0,m.debito,(m.credito*-1)) END) * (select factor) as valor,  (CASE     WHEN (select a.naturaleza from puc a where  a.id_puc = m.idpuccta) = 2 THEN IF(m.credito>0,m.bases,(m.bases*-1))     WHEN (select a.naturaleza from puc a where  a.id_puc = m.idpuccta) = 1 THEN IF(m.debito>0,m.bases,(m.bases*-1)) END) as bases,  m.tipo_movimiento, m.observacion, ROUND(abs((((select valor) *100)/m.bases)),2) as porcent,  (select concat(h.identificacion,' - ',h.razonsocial) from terceros  h where h.id=m.tercero) as tercero, m.idpuccta FROM  asientos m  where m.anulacion != 1 and  m.bases > 0 ) nm_sel_esp " . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_asientos_1']['where_pesq']; 
      } 
      else 
      { 
          $nm_comando = "select count(*), sum(valor), sum(bases) from (SELECT m.fecha_asiento, m.cuenta, m.debito, m.credito, m.valor_rete, m.valor_iva, ( CASE      WHEN m.valor_rete > 0 THEN IF((select COALESCE(t1.porcentaje,0) from tipo_retenciones t1 where t1.id = m.valor_rete)=0,0,1) WHEN m.valor_iva >0 THEN IF((select COALESCE(t3.porcentaje,0) from tabla_iva t3 where t3.id = m.valor_iva)=0,0,1)     ELSE 0     END) as factor,  (CASE     WHEN (select a.naturaleza from puc a where  a.id_puc = m.idpuccta) = 2 THEN IF(m.credito>0,m.credito,(m.debito*-1))     WHEN (select a.naturaleza from puc a where  a.id_puc = m.idpuccta) = 1 THEN IF(m.debito>0,m.debito,(m.credito*-1)) END) * (select factor) as valor,  (CASE     WHEN (select a.naturaleza from puc a where  a.id_puc = m.idpuccta) = 2 THEN IF(m.credito>0,m.bases,(m.bases*-1))     WHEN (select a.naturaleza from puc a where  a.id_puc = m.idpuccta) = 1 THEN IF(m.debito>0,m.bases,(m.bases*-1)) END) as bases,  m.tipo_movimiento, m.observacion, ROUND(abs((((select valor) *100)/m.bases)),2) as porcent,  (select concat(h.identificacion,' - ',h.razonsocial) from terceros  h where h.id=m.tercero) as tercero, m.idpuccta FROM  asientos m  where m.anulacion != 1 and  m.bases > 0 ) nm_sel_esp " . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_asientos_1']['where_pesq']; 
      } 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
      if (!$rt = $this->Db->Execute($nm_comando)) 
      { 
         $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
         exit ; 
      }
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_asientos_1']['tot_geral'][0] = "" . $this->Ini->Nm_lang['lang_msgs_totl'] . ""; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_asientos_1']['tot_geral'][1] = $rt->fields[0] ; 
      $rt->fields[1] = str_replace(",", ".", $rt->fields[1]);
      $rt->fields[1] = (string)$rt->fields[1]; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_asientos_1']['tot_geral'][2] = $rt->fields[1]; 
      $rt->fields[2] = str_replace(",", ".", $rt->fields[2]);
      $rt->fields[2] = (string)$rt->fields[2]; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_asientos_1']['tot_geral'][3] = $rt->fields[2]; 
      $rt->Close(); 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_asientos_1']['contr_total_geral'] = "OK";
   } 

   //---- 
   function quebra_geral__NM_SC_($res_limit=false)
   {
      global $nada, $nm_lang ;
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_asientos_1']['contr_total_geral'] == "OK") 
      { 
          return; 
      } 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_asientos_1']['tot_geral'] = array() ;  
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nm_comando = "select count(*), sum(valor), sum(bases) from (SELECT m.fecha_asiento, m.cuenta, m.debito, m.credito, m.valor_rete, m.valor_iva, ( CASE      WHEN m.valor_rete > 0 THEN IF((select COALESCE(t1.porcentaje,0) from tipo_retenciones t1 where t1.id = m.valor_rete)=0,0,1) WHEN m.valor_iva >0 THEN IF((select COALESCE(t3.porcentaje,0) from tabla_iva t3 where t3.id = m.valor_iva)=0,0,1)     ELSE 0     END) as factor,  (CASE     WHEN (select a.naturaleza from puc a where  a.id_puc = m.idpuccta) = 2 THEN IF(m.credito>0,m.credito,(m.debito*-1))     WHEN (select a.naturaleza from puc a where  a.id_puc = m.idpuccta) = 1 THEN IF(m.debito>0,m.debito,(m.credito*-1)) END) * (select factor) as valor,  (CASE     WHEN (select a.naturaleza from puc a where  a.id_puc = m.idpuccta) = 2 THEN IF(m.credito>0,m.bases,(m.bases*-1))     WHEN (select a.naturaleza from puc a where  a.id_puc = m.idpuccta) = 1 THEN IF(m.debito>0,m.bases,(m.bases*-1)) END) as bases,  m.tipo_movimiento, m.observacion, ROUND(abs((((select valor) *100)/m.bases)),2) as porcent,  (select concat(h.identificacion,' - ',h.razonsocial) from terceros  h where h.id=m.tercero) as tercero, m.idpuccta FROM  asientos m  where m.anulacion != 1 and  m.bases > 0 ) nm_sel_esp " . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_asientos_1']['where_pesq']; 
      } 
      else 
      { 
          $nm_comando = "select count(*), sum(valor), sum(bases) from (SELECT m.fecha_asiento, m.cuenta, m.debito, m.credito, m.valor_rete, m.valor_iva, ( CASE      WHEN m.valor_rete > 0 THEN IF((select COALESCE(t1.porcentaje,0) from tipo_retenciones t1 where t1.id = m.valor_rete)=0,0,1) WHEN m.valor_iva >0 THEN IF((select COALESCE(t3.porcentaje,0) from tabla_iva t3 where t3.id = m.valor_iva)=0,0,1)     ELSE 0     END) as factor,  (CASE     WHEN (select a.naturaleza from puc a where  a.id_puc = m.idpuccta) = 2 THEN IF(m.credito>0,m.credito,(m.debito*-1))     WHEN (select a.naturaleza from puc a where  a.id_puc = m.idpuccta) = 1 THEN IF(m.debito>0,m.debito,(m.credito*-1)) END) * (select factor) as valor,  (CASE     WHEN (select a.naturaleza from puc a where  a.id_puc = m.idpuccta) = 2 THEN IF(m.credito>0,m.bases,(m.bases*-1))     WHEN (select a.naturaleza from puc a where  a.id_puc = m.idpuccta) = 1 THEN IF(m.debito>0,m.bases,(m.bases*-1)) END) as bases,  m.tipo_movimiento, m.observacion, ROUND(abs((((select valor) *100)/m.bases)),2) as porcent,  (select concat(h.identificacion,' - ',h.razonsocial) from terceros  h where h.id=m.tercero) as tercero, m.idpuccta FROM  asientos m  where m.anulacion != 1 and  m.bases > 0 ) nm_sel_esp " . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_asientos_1']['where_pesq']; 
      } 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
      if (!$rt = $this->Db->Execute($nm_comando)) 
      { 
         $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
         exit ; 
      }
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_asientos_1']['tot_geral'][0] = "" . $this->Ini->Nm_lang['lang_msgs_totl'] . ""; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_asientos_1']['tot_geral'][1] = $rt->fields[0] ; 
      $rt->fields[1] = str_replace(",", ".", $rt->fields[1]);
      $rt->fields[1] = (string)$rt->fields[1]; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_asientos_1']['tot_geral'][2] = $rt->fields[1]; 
      $rt->fields[2] = str_replace(",", ".", $rt->fields[2]);
      $rt->fields[2] = (string)$rt->fields[2]; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_asientos_1']['tot_geral'][3] = $rt->fields[2]; 
      $rt->Close(); 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_asientos_1']['contr_total_geral'] = "OK";
   } 

   //-----  valor_iva
   function quebra_valor_iva_sc_free_group_by($valor_iva, $Where_qb, $Cmp_Name) 
   {
      $Var_name_gb = "SC_tot_" . $Cmp_Name;
      global $$Var_name_gb;
      $tot_valor_iva = array() ;  
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nm_comando = "select count(*), sum(valor), sum(bases) from (SELECT m.fecha_asiento, m.cuenta, m.debito, m.credito, m.valor_rete, m.valor_iva, ( CASE      WHEN m.valor_rete > 0 THEN IF((select COALESCE(t1.porcentaje,0) from tipo_retenciones t1 where t1.id = m.valor_rete)=0,0,1) WHEN m.valor_iva >0 THEN IF((select COALESCE(t3.porcentaje,0) from tabla_iva t3 where t3.id = m.valor_iva)=0,0,1)     ELSE 0     END) as factor,  (CASE     WHEN (select a.naturaleza from puc a where  a.id_puc = m.idpuccta) = 2 THEN IF(m.credito>0,m.credito,(m.debito*-1))     WHEN (select a.naturaleza from puc a where  a.id_puc = m.idpuccta) = 1 THEN IF(m.debito>0,m.debito,(m.credito*-1)) END) * (select factor) as valor,  (CASE     WHEN (select a.naturaleza from puc a where  a.id_puc = m.idpuccta) = 2 THEN IF(m.credito>0,m.bases,(m.bases*-1))     WHEN (select a.naturaleza from puc a where  a.id_puc = m.idpuccta) = 1 THEN IF(m.debito>0,m.bases,(m.bases*-1)) END) as bases,  m.tipo_movimiento, m.observacion, ROUND(abs((((select valor) *100)/m.bases)),2) as porcent,  (select concat(h.identificacion,' - ',h.razonsocial) from terceros  h where h.id=m.tercero) as tercero, m.idpuccta FROM  asientos m  where m.anulacion != 1 and  m.bases > 0 ) nm_sel_esp " . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_asientos_1']['where_pesq']; 
      } 
      else 
      { 
          $nm_comando = "select count(*), sum(valor), sum(bases) from (SELECT m.fecha_asiento, m.cuenta, m.debito, m.credito, m.valor_rete, m.valor_iva, ( CASE      WHEN m.valor_rete > 0 THEN IF((select COALESCE(t1.porcentaje,0) from tipo_retenciones t1 where t1.id = m.valor_rete)=0,0,1) WHEN m.valor_iva >0 THEN IF((select COALESCE(t3.porcentaje,0) from tabla_iva t3 where t3.id = m.valor_iva)=0,0,1)     ELSE 0     END) as factor,  (CASE     WHEN (select a.naturaleza from puc a where  a.id_puc = m.idpuccta) = 2 THEN IF(m.credito>0,m.credito,(m.debito*-1))     WHEN (select a.naturaleza from puc a where  a.id_puc = m.idpuccta) = 1 THEN IF(m.debito>0,m.debito,(m.credito*-1)) END) * (select factor) as valor,  (CASE     WHEN (select a.naturaleza from puc a where  a.id_puc = m.idpuccta) = 2 THEN IF(m.credito>0,m.bases,(m.bases*-1))     WHEN (select a.naturaleza from puc a where  a.id_puc = m.idpuccta) = 1 THEN IF(m.debito>0,m.bases,(m.bases*-1)) END) as bases,  m.tipo_movimiento, m.observacion, ROUND(abs((((select valor) *100)/m.bases)),2) as porcent,  (select concat(h.identificacion,' - ',h.razonsocial) from terceros  h where h.id=m.tercero) as tercero, m.idpuccta FROM  asientos m  where m.anulacion != 1 and  m.bases > 0 ) nm_sel_esp " . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_asientos_1']['where_pesq']; 
      } 
      if (empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_asientos_1']['where_pesq'])) 
      { 
         $nm_comando .= " where " . $Where_qb ; 
      } 
      else 
      { 
         $nm_comando .= " and " . $Where_qb ; 
      } 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
      if (!$rt = $this->Db->Execute($nm_comando)) 
      { 
         $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
         exit ; 
      }  
      $tot_valor_iva[0] = NM_encode_input(sc_strip_script($valor_iva)) ; 
      $tot_valor_iva[1] = $rt->fields[0] ; 
      $rt->fields[1] = str_replace(",", ".", $rt->fields[1]);
      $tot_valor_iva[2] = (string)$rt->fields[1]; 
      $rt->fields[2] = str_replace(",", ".", $rt->fields[2]);
      $tot_valor_iva[3] = (string)$rt->fields[2]; 
      $rt->Close(); 
      $$Var_name_gb = $tot_valor_iva;
   } 

   //-----  fecha_asiento
   function quebra_fecha_asiento_sc_free_group_by($fecha_asiento, $Where_qb, $Cmp_Name) 
   {
      $Var_name_gb = "SC_tot_" . $Cmp_Name;
      global $$Var_name_gb;
      $tot_fecha_asiento = array() ;  
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nm_comando = "select count(*), sum(valor), sum(bases) from (SELECT m.fecha_asiento, m.cuenta, m.debito, m.credito, m.valor_rete, m.valor_iva, ( CASE      WHEN m.valor_rete > 0 THEN IF((select COALESCE(t1.porcentaje,0) from tipo_retenciones t1 where t1.id = m.valor_rete)=0,0,1) WHEN m.valor_iva >0 THEN IF((select COALESCE(t3.porcentaje,0) from tabla_iva t3 where t3.id = m.valor_iva)=0,0,1)     ELSE 0     END) as factor,  (CASE     WHEN (select a.naturaleza from puc a where  a.id_puc = m.idpuccta) = 2 THEN IF(m.credito>0,m.credito,(m.debito*-1))     WHEN (select a.naturaleza from puc a where  a.id_puc = m.idpuccta) = 1 THEN IF(m.debito>0,m.debito,(m.credito*-1)) END) * (select factor) as valor,  (CASE     WHEN (select a.naturaleza from puc a where  a.id_puc = m.idpuccta) = 2 THEN IF(m.credito>0,m.bases,(m.bases*-1))     WHEN (select a.naturaleza from puc a where  a.id_puc = m.idpuccta) = 1 THEN IF(m.debito>0,m.bases,(m.bases*-1)) END) as bases,  m.tipo_movimiento, m.observacion, ROUND(abs((((select valor) *100)/m.bases)),2) as porcent,  (select concat(h.identificacion,' - ',h.razonsocial) from terceros  h where h.id=m.tercero) as tercero, m.idpuccta FROM  asientos m  where m.anulacion != 1 and  m.bases > 0 ) nm_sel_esp " . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_asientos_1']['where_pesq']; 
      } 
      else 
      { 
          $nm_comando = "select count(*), sum(valor), sum(bases) from (SELECT m.fecha_asiento, m.cuenta, m.debito, m.credito, m.valor_rete, m.valor_iva, ( CASE      WHEN m.valor_rete > 0 THEN IF((select COALESCE(t1.porcentaje,0) from tipo_retenciones t1 where t1.id = m.valor_rete)=0,0,1) WHEN m.valor_iva >0 THEN IF((select COALESCE(t3.porcentaje,0) from tabla_iva t3 where t3.id = m.valor_iva)=0,0,1)     ELSE 0     END) as factor,  (CASE     WHEN (select a.naturaleza from puc a where  a.id_puc = m.idpuccta) = 2 THEN IF(m.credito>0,m.credito,(m.debito*-1))     WHEN (select a.naturaleza from puc a where  a.id_puc = m.idpuccta) = 1 THEN IF(m.debito>0,m.debito,(m.credito*-1)) END) * (select factor) as valor,  (CASE     WHEN (select a.naturaleza from puc a where  a.id_puc = m.idpuccta) = 2 THEN IF(m.credito>0,m.bases,(m.bases*-1))     WHEN (select a.naturaleza from puc a where  a.id_puc = m.idpuccta) = 1 THEN IF(m.debito>0,m.bases,(m.bases*-1)) END) as bases,  m.tipo_movimiento, m.observacion, ROUND(abs((((select valor) *100)/m.bases)),2) as porcent,  (select concat(h.identificacion,' - ',h.razonsocial) from terceros  h where h.id=m.tercero) as tercero, m.idpuccta FROM  asientos m  where m.anulacion != 1 and  m.bases > 0 ) nm_sel_esp " . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_asientos_1']['where_pesq']; 
      } 
      if (empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_asientos_1']['where_pesq'])) 
      { 
         $nm_comando .= " where " . $Where_qb ; 
      } 
      else 
      { 
         $nm_comando .= " and " . $Where_qb ; 
      } 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
      if (!$rt = $this->Db->Execute($nm_comando)) 
      { 
         $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
         exit ; 
      }  
      $tot_fecha_asiento[0] = NM_encode_input(sc_strip_script($fecha_asiento)) ; 
      $tot_fecha_asiento[1] = $rt->fields[0] ; 
      $rt->fields[1] = str_replace(",", ".", $rt->fields[1]);
      $tot_fecha_asiento[2] = (string)$rt->fields[1]; 
      $rt->fields[2] = str_replace(",", ".", $rt->fields[2]);
      $tot_fecha_asiento[3] = (string)$rt->fields[2]; 
      $rt->Close(); 
      $$Var_name_gb = $tot_fecha_asiento;
   } 

   //-----  valor_rete
   function quebra_valor_rete_sc_free_group_by($valor_rete, $Where_qb, $Cmp_Name) 
   {
      $Var_name_gb = "SC_tot_" . $Cmp_Name;
      global $$Var_name_gb;
      $tot_valor_rete = array() ;  
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nm_comando = "select count(*), sum(valor), sum(bases) from (SELECT m.fecha_asiento, m.cuenta, m.debito, m.credito, m.valor_rete, m.valor_iva, ( CASE      WHEN m.valor_rete > 0 THEN IF((select COALESCE(t1.porcentaje,0) from tipo_retenciones t1 where t1.id = m.valor_rete)=0,0,1) WHEN m.valor_iva >0 THEN IF((select COALESCE(t3.porcentaje,0) from tabla_iva t3 where t3.id = m.valor_iva)=0,0,1)     ELSE 0     END) as factor,  (CASE     WHEN (select a.naturaleza from puc a where  a.id_puc = m.idpuccta) = 2 THEN IF(m.credito>0,m.credito,(m.debito*-1))     WHEN (select a.naturaleza from puc a where  a.id_puc = m.idpuccta) = 1 THEN IF(m.debito>0,m.debito,(m.credito*-1)) END) * (select factor) as valor,  (CASE     WHEN (select a.naturaleza from puc a where  a.id_puc = m.idpuccta) = 2 THEN IF(m.credito>0,m.bases,(m.bases*-1))     WHEN (select a.naturaleza from puc a where  a.id_puc = m.idpuccta) = 1 THEN IF(m.debito>0,m.bases,(m.bases*-1)) END) as bases,  m.tipo_movimiento, m.observacion, ROUND(abs((((select valor) *100)/m.bases)),2) as porcent,  (select concat(h.identificacion,' - ',h.razonsocial) from terceros  h where h.id=m.tercero) as tercero, m.idpuccta FROM  asientos m  where m.anulacion != 1 and  m.bases > 0 ) nm_sel_esp " . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_asientos_1']['where_pesq']; 
      } 
      else 
      { 
          $nm_comando = "select count(*), sum(valor), sum(bases) from (SELECT m.fecha_asiento, m.cuenta, m.debito, m.credito, m.valor_rete, m.valor_iva, ( CASE      WHEN m.valor_rete > 0 THEN IF((select COALESCE(t1.porcentaje,0) from tipo_retenciones t1 where t1.id = m.valor_rete)=0,0,1) WHEN m.valor_iva >0 THEN IF((select COALESCE(t3.porcentaje,0) from tabla_iva t3 where t3.id = m.valor_iva)=0,0,1)     ELSE 0     END) as factor,  (CASE     WHEN (select a.naturaleza from puc a where  a.id_puc = m.idpuccta) = 2 THEN IF(m.credito>0,m.credito,(m.debito*-1))     WHEN (select a.naturaleza from puc a where  a.id_puc = m.idpuccta) = 1 THEN IF(m.debito>0,m.debito,(m.credito*-1)) END) * (select factor) as valor,  (CASE     WHEN (select a.naturaleza from puc a where  a.id_puc = m.idpuccta) = 2 THEN IF(m.credito>0,m.bases,(m.bases*-1))     WHEN (select a.naturaleza from puc a where  a.id_puc = m.idpuccta) = 1 THEN IF(m.debito>0,m.bases,(m.bases*-1)) END) as bases,  m.tipo_movimiento, m.observacion, ROUND(abs((((select valor) *100)/m.bases)),2) as porcent,  (select concat(h.identificacion,' - ',h.razonsocial) from terceros  h where h.id=m.tercero) as tercero, m.idpuccta FROM  asientos m  where m.anulacion != 1 and  m.bases > 0 ) nm_sel_esp " . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_asientos_1']['where_pesq']; 
      } 
      if (empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_asientos_1']['where_pesq'])) 
      { 
         $nm_comando .= " where " . $Where_qb ; 
      } 
      else 
      { 
         $nm_comando .= " and " . $Where_qb ; 
      } 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
      if (!$rt = $this->Db->Execute($nm_comando)) 
      { 
         $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
         exit ; 
      }  
      $tot_valor_rete[0] = NM_encode_input(sc_strip_script($valor_rete)) ; 
      $tot_valor_rete[1] = $rt->fields[0] ; 
      $rt->fields[1] = str_replace(",", ".", $rt->fields[1]);
      $tot_valor_rete[2] = (string)$rt->fields[1]; 
      $rt->fields[2] = str_replace(",", ".", $rt->fields[2]);
      $tot_valor_rete[3] = (string)$rt->fields[2]; 
      $rt->Close(); 
      $$Var_name_gb = $tot_valor_rete;
   } 


   //----- 
   function Calc_resumo_sc_free_group_by($destino_resumo)
   {
      global $nm_lang;
      $this->nm_data = new nm_data("es");
      unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_asientos_1']['sql_tot_res']);
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_asientos_1']['campos_busca']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_asientos_1']['campos_busca']))
      { 
          $Busca_temp = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_asientos_1']['campos_busca'];
          if ($_SESSION['scriptcase']['charset'] != "UTF-8")
          {
              $Busca_temp = NM_conv_charset($Busca_temp, $_SESSION['scriptcase']['charset'], "UTF-8");
          }
          $this->fecha_asiento = $Busca_temp['fecha_asiento']; 
          $tmp_pos = strpos($this->fecha_asiento, "##@@");
          if ($tmp_pos !== false && !is_array($this->fecha_asiento))
          {
              $this->fecha_asiento = substr($this->fecha_asiento, 0, $tmp_pos);
          }
          $this->fecha_asiento_2 = $Busca_temp['fecha_asiento_input_2']; 
          $this->valor_iva = $Busca_temp['valor_iva']; 
          $tmp_pos = strpos($this->valor_iva, "##@@");
          if ($tmp_pos !== false && !is_array($this->valor_iva))
          {
              $this->valor_iva = substr($this->valor_iva, 0, $tmp_pos);
          }
          $this->valor_rete = $Busca_temp['valor_rete']; 
          $tmp_pos = strpos($this->valor_rete, "##@@");
          if ($tmp_pos !== false && !is_array($this->valor_rete))
          {
              $this->valor_rete = substr($this->valor_rete, 0, $tmp_pos);
          }
      } 
      $this->sc_where_atual  = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_asientos_1']['where_pesq'];
      $ind_qb                = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_asientos_1']['SC_Ind_Groupby'];
      $cmp_sql_def   = array('valor_iva' => "valor_iva",'fecha_asiento' => "fecha_asiento",'valor_rete' => "valor_rete");
      $cmps_quebra_atual = array();
      foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_asientos_1']['SC_Gb_Free_cmp'] as $cmp => $resto)
      {
          $cmps_quebra_atual[] = $cmp;
      }
      $ult_cmp_quebra_atual = $cmps_quebra_atual[(count($cmps_quebra_atual) - 1)];
      $arr_tots = "";
      $join     = "";
      $group    = "";
      $i_group  = 1;
      $cmps_gb  = "";
      $cmps_gb1 = "";
      $cmps_gb2 = "";
      $cmps_gbS = array();
      $ind_cmps = 3;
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
      $ind_cmps  = 3;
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
          $this->Res_Totaliza_sc_free_group_by($ind_qb, $cmp_gb, $arr_tots, $group, $join, $cmps_gb, $cmps_gb1, $cmps_gb2, $cmps_gbS, $cmp_dim, $cmps_quebra_atual, $cmp_sql_def);
      }
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_asientos_1']['arr_total'] = array();
      foreach ($cmps_quebra_atual as $cmp_gb)
      {
          $Arr_tot_name = "array_total_" . $cmp_gb;
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_asientos_1']['arr_total'][$cmp_gb] = $this->$Arr_tot_name;
      }
   }

   function Res_Totaliza_sc_free_group_by($ind_qb, $cmp_tot, $arr_tots, $group, $join, $cmps_quebras, $cmps_quebras1, $cmps_quebras2, $cmps_quebrasS, $Cmp_dim, $cmps_quebra_atual, $cmp_sql_def)
   {
      $sc_having = ((isset($parms_sub_sel['having']))) ? "  having " . $parms_sub_sel['having'] : "";
      $Tem_estat_manual = false;
      $where_ok = $this->sc_where_atual;
      $cmp_sql_tp_num = array();
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
      { 
         $cmd_simp = "select count(*), sum(valor), sum(bases)#@#cmps_quebras#@# from (SELECT m.fecha_asiento, m.cuenta, m.debito, m.credito, m.valor_rete, m.valor_iva, ( CASE      WHEN m.valor_rete > 0 THEN IF((select COALESCE(t1.porcentaje,0) from tipo_retenciones t1 where t1.id = m.valor_rete)=0,0,1) WHEN m.valor_iva >0 THEN IF((select COALESCE(t3.porcentaje,0) from tabla_iva t3 where t3.id = m.valor_iva)=0,0,1)     ELSE 0     END) as factor,  (CASE     WHEN (select a.naturaleza from puc a where  a.id_puc = m.idpuccta) = 2 THEN IF(m.credito>0,m.credito,(m.debito*-1))     WHEN (select a.naturaleza from puc a where  a.id_puc = m.idpuccta) = 1 THEN IF(m.debito>0,m.debito,(m.credito*-1)) END) * (select factor) as valor,  (CASE     WHEN (select a.naturaleza from puc a where  a.id_puc = m.idpuccta) = 2 THEN IF(m.credito>0,m.bases,(m.bases*-1))     WHEN (select a.naturaleza from puc a where  a.id_puc = m.idpuccta) = 1 THEN IF(m.debito>0,m.bases,(m.bases*-1)) END) as bases,  m.tipo_movimiento, m.observacion, ROUND(abs((((select valor) *100)/m.bases)),2) as porcent,  (select concat(h.identificacion,' - ',h.razonsocial) from terceros  h where h.id=m.tercero) as tercero, m.idpuccta FROM  asientos m  where m.anulacion != 1 and  m.bases > 0 ) sc_sel_esp " . $where_ok;
         $comando  = "select count(*), sum(SC_metric1), sum(SC_metric2)#@#cmps_quebras#@# from (";
         $comando .= "select valor as SC_metric1,bases as SC_metric2, " . $cmps_quebras1 . " from (SELECT m.fecha_asiento, m.cuenta, m.debito, m.credito, m.valor_rete, m.valor_iva, ( CASE      WHEN m.valor_rete > 0 THEN IF((select COALESCE(t1.porcentaje,0) from tipo_retenciones t1 where t1.id = m.valor_rete)=0,0,1) WHEN m.valor_iva >0 THEN IF((select COALESCE(t3.porcentaje,0) from tabla_iva t3 where t3.id = m.valor_iva)=0,0,1)     ELSE 0     END) as factor,  (CASE     WHEN (select a.naturaleza from puc a where  a.id_puc = m.idpuccta) = 2 THEN IF(m.credito>0,m.credito,(m.debito*-1))     WHEN (select a.naturaleza from puc a where  a.id_puc = m.idpuccta) = 1 THEN IF(m.debito>0,m.debito,(m.credito*-1)) END) * (select factor) as valor,  (CASE     WHEN (select a.naturaleza from puc a where  a.id_puc = m.idpuccta) = 2 THEN IF(m.credito>0,m.bases,(m.bases*-1))     WHEN (select a.naturaleza from puc a where  a.id_puc = m.idpuccta) = 1 THEN IF(m.debito>0,m.bases,(m.bases*-1)) END) as bases,  m.tipo_movimiento, m.observacion, ROUND(abs((((select valor) *100)/m.bases)),2) as porcent,  (select concat(h.identificacion,' - ',h.razonsocial) from terceros  h where h.id=m.tercero) as tercero, m.idpuccta FROM  asientos m  where m.anulacion != 1 and  m.bases > 0 ) sc_sel_esp1 " . $where_ok . ") SC_sel1 INNER JOIN (";
         $comando .= "select " . $cmps_quebras2 . " from (SELECT m.fecha_asiento, m.cuenta, m.debito, m.credito, m.valor_rete, m.valor_iva, ( CASE      WHEN m.valor_rete > 0 THEN IF((select COALESCE(t1.porcentaje,0) from tipo_retenciones t1 where t1.id = m.valor_rete)=0,0,1) WHEN m.valor_iva >0 THEN IF((select COALESCE(t3.porcentaje,0) from tabla_iva t3 where t3.id = m.valor_iva)=0,0,1)     ELSE 0     END) as factor,  (CASE     WHEN (select a.naturaleza from puc a where  a.id_puc = m.idpuccta) = 2 THEN IF(m.credito>0,m.credito,(m.debito*-1))     WHEN (select a.naturaleza from puc a where  a.id_puc = m.idpuccta) = 1 THEN IF(m.debito>0,m.debito,(m.credito*-1)) END) * (select factor) as valor,  (CASE     WHEN (select a.naturaleza from puc a where  a.id_puc = m.idpuccta) = 2 THEN IF(m.credito>0,m.bases,(m.bases*-1))     WHEN (select a.naturaleza from puc a where  a.id_puc = m.idpuccta) = 1 THEN IF(m.debito>0,m.bases,(m.bases*-1)) END) as bases,  m.tipo_movimiento, m.observacion, ROUND(abs((((select valor) *100)/m.bases)),2) as porcent,  (select concat(h.identificacion,' - ',h.razonsocial) from terceros  h where h.id=m.tercero) as tercero, m.idpuccta FROM  asientos m  where m.anulacion != 1 and  m.bases > 0 ) sc_sel_esp2 " . $where_ok . " group by " . $group . $sc_having . ") SC_sel2 ";
         $comando .= " ON " . $join;
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
         $cmd_simp = "select count(*), sum(valor), sum(bases)#@#cmps_quebras#@# from (SELECT m.fecha_asiento, m.cuenta, m.debito, m.credito, m.valor_rete, m.valor_iva, ( CASE      WHEN m.valor_rete > 0 THEN IF((select COALESCE(t1.porcentaje,0) from tipo_retenciones t1 where t1.id = m.valor_rete)=0,0,1) WHEN m.valor_iva >0 THEN IF((select COALESCE(t3.porcentaje,0) from tabla_iva t3 where t3.id = m.valor_iva)=0,0,1)     ELSE 0     END) as factor,  (CASE     WHEN (select a.naturaleza from puc a where  a.id_puc = m.idpuccta) = 2 THEN IF(m.credito>0,m.credito,(m.debito*-1))     WHEN (select a.naturaleza from puc a where  a.id_puc = m.idpuccta) = 1 THEN IF(m.debito>0,m.debito,(m.credito*-1)) END) * (select factor) as valor,  (CASE     WHEN (select a.naturaleza from puc a where  a.id_puc = m.idpuccta) = 2 THEN IF(m.credito>0,m.bases,(m.bases*-1))     WHEN (select a.naturaleza from puc a where  a.id_puc = m.idpuccta) = 1 THEN IF(m.debito>0,m.bases,(m.bases*-1)) END) as bases,  m.tipo_movimiento, m.observacion, ROUND(abs((((select valor) *100)/m.bases)),2) as porcent,  (select concat(h.identificacion,' - ',h.razonsocial) from terceros  h where h.id=m.tercero) as tercero, m.idpuccta FROM  asientos m  where m.anulacion != 1 and  m.bases > 0 ) sc_sel_esp " . $where_ok;
         $comando  = "select count(*), sum(SC_metric1), sum(SC_metric2)#@#cmps_quebras#@# from (";
         $comando .= "select valor as SC_metric1,bases as SC_metric2, " . $cmps_quebras1 . " from (SELECT m.fecha_asiento, m.cuenta, m.debito, m.credito, m.valor_rete, m.valor_iva, ( CASE      WHEN m.valor_rete > 0 THEN IF((select COALESCE(t1.porcentaje,0) from tipo_retenciones t1 where t1.id = m.valor_rete)=0,0,1) WHEN m.valor_iva >0 THEN IF((select COALESCE(t3.porcentaje,0) from tabla_iva t3 where t3.id = m.valor_iva)=0,0,1)     ELSE 0     END) as factor,  (CASE     WHEN (select a.naturaleza from puc a where  a.id_puc = m.idpuccta) = 2 THEN IF(m.credito>0,m.credito,(m.debito*-1))     WHEN (select a.naturaleza from puc a where  a.id_puc = m.idpuccta) = 1 THEN IF(m.debito>0,m.debito,(m.credito*-1)) END) * (select factor) as valor,  (CASE     WHEN (select a.naturaleza from puc a where  a.id_puc = m.idpuccta) = 2 THEN IF(m.credito>0,m.bases,(m.bases*-1))     WHEN (select a.naturaleza from puc a where  a.id_puc = m.idpuccta) = 1 THEN IF(m.debito>0,m.bases,(m.bases*-1)) END) as bases,  m.tipo_movimiento, m.observacion, ROUND(abs((((select valor) *100)/m.bases)),2) as porcent,  (select concat(h.identificacion,' - ',h.razonsocial) from terceros  h where h.id=m.tercero) as tercero, m.idpuccta FROM  asientos m  where m.anulacion != 1 and  m.bases > 0 ) sc_sel_esp1 " . $where_ok . ") SC_sel1 INNER JOIN (";
         $comando .= "select " . $cmps_quebras2 . " from (SELECT m.fecha_asiento, m.cuenta, m.debito, m.credito, m.valor_rete, m.valor_iva, ( CASE      WHEN m.valor_rete > 0 THEN IF((select COALESCE(t1.porcentaje,0) from tipo_retenciones t1 where t1.id = m.valor_rete)=0,0,1) WHEN m.valor_iva >0 THEN IF((select COALESCE(t3.porcentaje,0) from tabla_iva t3 where t3.id = m.valor_iva)=0,0,1)     ELSE 0     END) as factor,  (CASE     WHEN (select a.naturaleza from puc a where  a.id_puc = m.idpuccta) = 2 THEN IF(m.credito>0,m.credito,(m.debito*-1))     WHEN (select a.naturaleza from puc a where  a.id_puc = m.idpuccta) = 1 THEN IF(m.debito>0,m.debito,(m.credito*-1)) END) * (select factor) as valor,  (CASE     WHEN (select a.naturaleza from puc a where  a.id_puc = m.idpuccta) = 2 THEN IF(m.credito>0,m.bases,(m.bases*-1))     WHEN (select a.naturaleza from puc a where  a.id_puc = m.idpuccta) = 1 THEN IF(m.debito>0,m.bases,(m.bases*-1)) END) as bases,  m.tipo_movimiento, m.observacion, ROUND(abs((((select valor) *100)/m.bases)),2) as porcent,  (select concat(h.identificacion,' - ',h.razonsocial) from terceros  h where h.id=m.tercero) as tercero, m.idpuccta FROM  asientos m  where m.anulacion != 1 and  m.bases > 0 ) sc_sel_esp2 " . $where_ok . " group by " . $group . $sc_having . ") SC_sel2 ";
         $comando .= " ON " . $join;
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
         $cmd_simp = "select count(*), sum(valor), sum(bases)#@#cmps_quebras#@# from (SELECT m.fecha_asiento, m.cuenta, m.debito, m.credito, m.valor_rete, m.valor_iva, ( CASE      WHEN m.valor_rete > 0 THEN IF((select COALESCE(t1.porcentaje,0) from tipo_retenciones t1 where t1.id = m.valor_rete)=0,0,1) WHEN m.valor_iva >0 THEN IF((select COALESCE(t3.porcentaje,0) from tabla_iva t3 where t3.id = m.valor_iva)=0,0,1)     ELSE 0     END) as factor,  (CASE     WHEN (select a.naturaleza from puc a where  a.id_puc = m.idpuccta) = 2 THEN IF(m.credito>0,m.credito,(m.debito*-1))     WHEN (select a.naturaleza from puc a where  a.id_puc = m.idpuccta) = 1 THEN IF(m.debito>0,m.debito,(m.credito*-1)) END) * (select factor) as valor,  (CASE     WHEN (select a.naturaleza from puc a where  a.id_puc = m.idpuccta) = 2 THEN IF(m.credito>0,m.bases,(m.bases*-1))     WHEN (select a.naturaleza from puc a where  a.id_puc = m.idpuccta) = 1 THEN IF(m.debito>0,m.bases,(m.bases*-1)) END) as bases,  m.tipo_movimiento, m.observacion, ROUND(abs((((select valor) *100)/m.bases)),2) as porcent,  (select concat(h.identificacion,' - ',h.razonsocial) from terceros  h where h.id=m.tercero) as tercero, m.idpuccta FROM  asientos m  where m.anulacion != 1 and  m.bases > 0 ) sc_sel_esp " . $where_ok;
         $comando  = "select count(*), sum(SC_metric1), sum(SC_metric2)#@#cmps_quebras#@# from (";
         $comando .= "select valor as SC_metric1,bases as SC_metric2, " . $cmps_quebras1 . " from (SELECT m.fecha_asiento, m.cuenta, m.debito, m.credito, m.valor_rete, m.valor_iva, ( CASE      WHEN m.valor_rete > 0 THEN IF((select COALESCE(t1.porcentaje,0) from tipo_retenciones t1 where t1.id = m.valor_rete)=0,0,1) WHEN m.valor_iva >0 THEN IF((select COALESCE(t3.porcentaje,0) from tabla_iva t3 where t3.id = m.valor_iva)=0,0,1)     ELSE 0     END) as factor,  (CASE     WHEN (select a.naturaleza from puc a where  a.id_puc = m.idpuccta) = 2 THEN IF(m.credito>0,m.credito,(m.debito*-1))     WHEN (select a.naturaleza from puc a where  a.id_puc = m.idpuccta) = 1 THEN IF(m.debito>0,m.debito,(m.credito*-1)) END) * (select factor) as valor,  (CASE     WHEN (select a.naturaleza from puc a where  a.id_puc = m.idpuccta) = 2 THEN IF(m.credito>0,m.bases,(m.bases*-1))     WHEN (select a.naturaleza from puc a where  a.id_puc = m.idpuccta) = 1 THEN IF(m.debito>0,m.bases,(m.bases*-1)) END) as bases,  m.tipo_movimiento, m.observacion, ROUND(abs((((select valor) *100)/m.bases)),2) as porcent,  (select concat(h.identificacion,' - ',h.razonsocial) from terceros  h where h.id=m.tercero) as tercero, m.idpuccta FROM  asientos m  where m.anulacion != 1 and  m.bases > 0 ) sc_sel_esp1 " . $where_ok . ") SC_sel1 INNER JOIN (";
         $comando .= "select " . $cmps_quebras2 . " from (SELECT m.fecha_asiento, m.cuenta, m.debito, m.credito, m.valor_rete, m.valor_iva, ( CASE      WHEN m.valor_rete > 0 THEN IF((select COALESCE(t1.porcentaje,0) from tipo_retenciones t1 where t1.id = m.valor_rete)=0,0,1) WHEN m.valor_iva >0 THEN IF((select COALESCE(t3.porcentaje,0) from tabla_iva t3 where t3.id = m.valor_iva)=0,0,1)     ELSE 0     END) as factor,  (CASE     WHEN (select a.naturaleza from puc a where  a.id_puc = m.idpuccta) = 2 THEN IF(m.credito>0,m.credito,(m.debito*-1))     WHEN (select a.naturaleza from puc a where  a.id_puc = m.idpuccta) = 1 THEN IF(m.debito>0,m.debito,(m.credito*-1)) END) * (select factor) as valor,  (CASE     WHEN (select a.naturaleza from puc a where  a.id_puc = m.idpuccta) = 2 THEN IF(m.credito>0,m.bases,(m.bases*-1))     WHEN (select a.naturaleza from puc a where  a.id_puc = m.idpuccta) = 1 THEN IF(m.debito>0,m.bases,(m.bases*-1)) END) as bases,  m.tipo_movimiento, m.observacion, ROUND(abs((((select valor) *100)/m.bases)),2) as porcent,  (select concat(h.identificacion,' - ',h.razonsocial) from terceros  h where h.id=m.tercero) as tercero, m.idpuccta FROM  asientos m  where m.anulacion != 1 and  m.bases > 0 ) sc_sel_esp2 " . $where_ok . " group by " . $group . $sc_having . ") SC_sel2 ";
         $comando .= " ON " . $join;
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
      { 
         $cmd_simp = "select count(*), sum(valor), sum(bases)#@#cmps_quebras#@# from (SELECT m.fecha_asiento, m.cuenta, m.debito, m.credito, m.valor_rete, m.valor_iva, ( CASE      WHEN m.valor_rete > 0 THEN IF((select COALESCE(t1.porcentaje,0) from tipo_retenciones t1 where t1.id = m.valor_rete)=0,0,1) WHEN m.valor_iva >0 THEN IF((select COALESCE(t3.porcentaje,0) from tabla_iva t3 where t3.id = m.valor_iva)=0,0,1)     ELSE 0     END) as factor,  (CASE     WHEN (select a.naturaleza from puc a where  a.id_puc = m.idpuccta) = 2 THEN IF(m.credito>0,m.credito,(m.debito*-1))     WHEN (select a.naturaleza from puc a where  a.id_puc = m.idpuccta) = 1 THEN IF(m.debito>0,m.debito,(m.credito*-1)) END) * (select factor) as valor,  (CASE     WHEN (select a.naturaleza from puc a where  a.id_puc = m.idpuccta) = 2 THEN IF(m.credito>0,m.bases,(m.bases*-1))     WHEN (select a.naturaleza from puc a where  a.id_puc = m.idpuccta) = 1 THEN IF(m.debito>0,m.bases,(m.bases*-1)) END) as bases,  m.tipo_movimiento, m.observacion, ROUND(abs((((select valor) *100)/m.bases)),2) as porcent,  (select concat(h.identificacion,' - ',h.razonsocial) from terceros  h where h.id=m.tercero) as tercero, m.idpuccta FROM  asientos m  where m.anulacion != 1 and  m.bases > 0 ) sc_sel_esp " . $where_ok;
         $comando  = "select count(*), sum(SC_metric1), sum(SC_metric2)#@#cmps_quebras#@# from (";
         $comando .= "select valor as SC_metric1,bases as SC_metric2, " . $cmps_quebras1 . " from (SELECT m.fecha_asiento, m.cuenta, m.debito, m.credito, m.valor_rete, m.valor_iva, ( CASE      WHEN m.valor_rete > 0 THEN IF((select COALESCE(t1.porcentaje,0) from tipo_retenciones t1 where t1.id = m.valor_rete)=0,0,1) WHEN m.valor_iva >0 THEN IF((select COALESCE(t3.porcentaje,0) from tabla_iva t3 where t3.id = m.valor_iva)=0,0,1)     ELSE 0     END) as factor,  (CASE     WHEN (select a.naturaleza from puc a where  a.id_puc = m.idpuccta) = 2 THEN IF(m.credito>0,m.credito,(m.debito*-1))     WHEN (select a.naturaleza from puc a where  a.id_puc = m.idpuccta) = 1 THEN IF(m.debito>0,m.debito,(m.credito*-1)) END) * (select factor) as valor,  (CASE     WHEN (select a.naturaleza from puc a where  a.id_puc = m.idpuccta) = 2 THEN IF(m.credito>0,m.bases,(m.bases*-1))     WHEN (select a.naturaleza from puc a where  a.id_puc = m.idpuccta) = 1 THEN IF(m.debito>0,m.bases,(m.bases*-1)) END) as bases,  m.tipo_movimiento, m.observacion, ROUND(abs((((select valor) *100)/m.bases)),2) as porcent,  (select concat(h.identificacion,' - ',h.razonsocial) from terceros  h where h.id=m.tercero) as tercero, m.idpuccta FROM  asientos m  where m.anulacion != 1 and  m.bases > 0 ) sc_sel_esp1 " . $where_ok . ") SC_sel1 INNER JOIN (";
         $comando .= "select " . $cmps_quebras2 . " from (SELECT m.fecha_asiento, m.cuenta, m.debito, m.credito, m.valor_rete, m.valor_iva, ( CASE      WHEN m.valor_rete > 0 THEN IF((select COALESCE(t1.porcentaje,0) from tipo_retenciones t1 where t1.id = m.valor_rete)=0,0,1) WHEN m.valor_iva >0 THEN IF((select COALESCE(t3.porcentaje,0) from tabla_iva t3 where t3.id = m.valor_iva)=0,0,1)     ELSE 0     END) as factor,  (CASE     WHEN (select a.naturaleza from puc a where  a.id_puc = m.idpuccta) = 2 THEN IF(m.credito>0,m.credito,(m.debito*-1))     WHEN (select a.naturaleza from puc a where  a.id_puc = m.idpuccta) = 1 THEN IF(m.debito>0,m.debito,(m.credito*-1)) END) * (select factor) as valor,  (CASE     WHEN (select a.naturaleza from puc a where  a.id_puc = m.idpuccta) = 2 THEN IF(m.credito>0,m.bases,(m.bases*-1))     WHEN (select a.naturaleza from puc a where  a.id_puc = m.idpuccta) = 1 THEN IF(m.debito>0,m.bases,(m.bases*-1)) END) as bases,  m.tipo_movimiento, m.observacion, ROUND(abs((((select valor) *100)/m.bases)),2) as porcent,  (select concat(h.identificacion,' - ',h.razonsocial) from terceros  h where h.id=m.tercero) as tercero, m.idpuccta FROM  asientos m  where m.anulacion != 1 and  m.bases > 0 ) sc_sel_esp2 " . $where_ok . " group by " . $group . $sc_having . ") SC_sel2 ";
         $comando .= " ON " . $join;
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
      { 
         $cmd_simp = "select count(*), sum(valor), sum(bases)#@#cmps_quebras#@# from (SELECT m.fecha_asiento, m.cuenta, m.debito, m.credito, m.valor_rete, m.valor_iva, ( CASE      WHEN m.valor_rete > 0 THEN IF((select COALESCE(t1.porcentaje,0) from tipo_retenciones t1 where t1.id = m.valor_rete)=0,0,1) WHEN m.valor_iva >0 THEN IF((select COALESCE(t3.porcentaje,0) from tabla_iva t3 where t3.id = m.valor_iva)=0,0,1)     ELSE 0     END) as factor,  (CASE     WHEN (select a.naturaleza from puc a where  a.id_puc = m.idpuccta) = 2 THEN IF(m.credito>0,m.credito,(m.debito*-1))     WHEN (select a.naturaleza from puc a where  a.id_puc = m.idpuccta) = 1 THEN IF(m.debito>0,m.debito,(m.credito*-1)) END) * (select factor) as valor,  (CASE     WHEN (select a.naturaleza from puc a where  a.id_puc = m.idpuccta) = 2 THEN IF(m.credito>0,m.bases,(m.bases*-1))     WHEN (select a.naturaleza from puc a where  a.id_puc = m.idpuccta) = 1 THEN IF(m.debito>0,m.bases,(m.bases*-1)) END) as bases,  m.tipo_movimiento, m.observacion, ROUND(abs((((select valor) *100)/m.bases)),2) as porcent,  (select concat(h.identificacion,' - ',h.razonsocial) from terceros  h where h.id=m.tercero) as tercero, m.idpuccta FROM  asientos m  where m.anulacion != 1 and  m.bases > 0 ) sc_sel_esp " . $where_ok;
         $comando  = "select count(*), sum(SC_metric1), sum(SC_metric2)#@#cmps_quebras#@# from (";
         $comando .= "select valor as SC_metric1,bases as SC_metric2, " . $cmps_quebras1 . " from (SELECT m.fecha_asiento, m.cuenta, m.debito, m.credito, m.valor_rete, m.valor_iva, ( CASE      WHEN m.valor_rete > 0 THEN IF((select COALESCE(t1.porcentaje,0) from tipo_retenciones t1 where t1.id = m.valor_rete)=0,0,1) WHEN m.valor_iva >0 THEN IF((select COALESCE(t3.porcentaje,0) from tabla_iva t3 where t3.id = m.valor_iva)=0,0,1)     ELSE 0     END) as factor,  (CASE     WHEN (select a.naturaleza from puc a where  a.id_puc = m.idpuccta) = 2 THEN IF(m.credito>0,m.credito,(m.debito*-1))     WHEN (select a.naturaleza from puc a where  a.id_puc = m.idpuccta) = 1 THEN IF(m.debito>0,m.debito,(m.credito*-1)) END) * (select factor) as valor,  (CASE     WHEN (select a.naturaleza from puc a where  a.id_puc = m.idpuccta) = 2 THEN IF(m.credito>0,m.bases,(m.bases*-1))     WHEN (select a.naturaleza from puc a where  a.id_puc = m.idpuccta) = 1 THEN IF(m.debito>0,m.bases,(m.bases*-1)) END) as bases,  m.tipo_movimiento, m.observacion, ROUND(abs((((select valor) *100)/m.bases)),2) as porcent,  (select concat(h.identificacion,' - ',h.razonsocial) from terceros  h where h.id=m.tercero) as tercero, m.idpuccta FROM  asientos m  where m.anulacion != 1 and  m.bases > 0 ) sc_sel_esp1 " . $where_ok . ") SC_sel1 INNER JOIN (";
         $comando .= "select " . $cmps_quebras2 . " from (SELECT m.fecha_asiento, m.cuenta, m.debito, m.credito, m.valor_rete, m.valor_iva, ( CASE      WHEN m.valor_rete > 0 THEN IF((select COALESCE(t1.porcentaje,0) from tipo_retenciones t1 where t1.id = m.valor_rete)=0,0,1) WHEN m.valor_iva >0 THEN IF((select COALESCE(t3.porcentaje,0) from tabla_iva t3 where t3.id = m.valor_iva)=0,0,1)     ELSE 0     END) as factor,  (CASE     WHEN (select a.naturaleza from puc a where  a.id_puc = m.idpuccta) = 2 THEN IF(m.credito>0,m.credito,(m.debito*-1))     WHEN (select a.naturaleza from puc a where  a.id_puc = m.idpuccta) = 1 THEN IF(m.debito>0,m.debito,(m.credito*-1)) END) * (select factor) as valor,  (CASE     WHEN (select a.naturaleza from puc a where  a.id_puc = m.idpuccta) = 2 THEN IF(m.credito>0,m.bases,(m.bases*-1))     WHEN (select a.naturaleza from puc a where  a.id_puc = m.idpuccta) = 1 THEN IF(m.debito>0,m.bases,(m.bases*-1)) END) as bases,  m.tipo_movimiento, m.observacion, ROUND(abs((((select valor) *100)/m.bases)),2) as porcent,  (select concat(h.identificacion,' - ',h.razonsocial) from terceros  h where h.id=m.tercero) as tercero, m.idpuccta FROM  asientos m  where m.anulacion != 1 and  m.bases > 0 ) sc_sel_esp2 " . $where_ok . " group by " . $group . $sc_having . ") SC_sel2 ";
         $comando .= " ON " . $join;
      } 
      else 
      { 
         $cmd_simp = "select count(*), sum(valor), sum(bases)#@#cmps_quebras#@# from (SELECT m.fecha_asiento, m.cuenta, m.debito, m.credito, m.valor_rete, m.valor_iva, ( CASE      WHEN m.valor_rete > 0 THEN IF((select COALESCE(t1.porcentaje,0) from tipo_retenciones t1 where t1.id = m.valor_rete)=0,0,1) WHEN m.valor_iva >0 THEN IF((select COALESCE(t3.porcentaje,0) from tabla_iva t3 where t3.id = m.valor_iva)=0,0,1)     ELSE 0     END) as factor,  (CASE     WHEN (select a.naturaleza from puc a where  a.id_puc = m.idpuccta) = 2 THEN IF(m.credito>0,m.credito,(m.debito*-1))     WHEN (select a.naturaleza from puc a where  a.id_puc = m.idpuccta) = 1 THEN IF(m.debito>0,m.debito,(m.credito*-1)) END) * (select factor) as valor,  (CASE     WHEN (select a.naturaleza from puc a where  a.id_puc = m.idpuccta) = 2 THEN IF(m.credito>0,m.bases,(m.bases*-1))     WHEN (select a.naturaleza from puc a where  a.id_puc = m.idpuccta) = 1 THEN IF(m.debito>0,m.bases,(m.bases*-1)) END) as bases,  m.tipo_movimiento, m.observacion, ROUND(abs((((select valor) *100)/m.bases)),2) as porcent,  (select concat(h.identificacion,' - ',h.razonsocial) from terceros  h where h.id=m.tercero) as tercero, m.idpuccta FROM  asientos m  where m.anulacion != 1 and  m.bases > 0 ) sc_sel_esp " . $where_ok;
         $comando  = "select count(*), sum(SC_metric1), sum(SC_metric2)#@#cmps_quebras#@# from (";
         $comando .= "select valor as SC_metric1,bases as SC_metric2, " . $cmps_quebras1 . " from (SELECT m.fecha_asiento, m.cuenta, m.debito, m.credito, m.valor_rete, m.valor_iva, ( CASE      WHEN m.valor_rete > 0 THEN IF((select COALESCE(t1.porcentaje,0) from tipo_retenciones t1 where t1.id = m.valor_rete)=0,0,1) WHEN m.valor_iva >0 THEN IF((select COALESCE(t3.porcentaje,0) from tabla_iva t3 where t3.id = m.valor_iva)=0,0,1)     ELSE 0     END) as factor,  (CASE     WHEN (select a.naturaleza from puc a where  a.id_puc = m.idpuccta) = 2 THEN IF(m.credito>0,m.credito,(m.debito*-1))     WHEN (select a.naturaleza from puc a where  a.id_puc = m.idpuccta) = 1 THEN IF(m.debito>0,m.debito,(m.credito*-1)) END) * (select factor) as valor,  (CASE     WHEN (select a.naturaleza from puc a where  a.id_puc = m.idpuccta) = 2 THEN IF(m.credito>0,m.bases,(m.bases*-1))     WHEN (select a.naturaleza from puc a where  a.id_puc = m.idpuccta) = 1 THEN IF(m.debito>0,m.bases,(m.bases*-1)) END) as bases,  m.tipo_movimiento, m.observacion, ROUND(abs((((select valor) *100)/m.bases)),2) as porcent,  (select concat(h.identificacion,' - ',h.razonsocial) from terceros  h where h.id=m.tercero) as tercero, m.idpuccta FROM  asientos m  where m.anulacion != 1 and  m.bases > 0 ) sc_sel_esp1 " . $where_ok . ") SC_sel1 INNER JOIN (";
         $comando .= "select " . $cmps_quebras2 . " from (SELECT m.fecha_asiento, m.cuenta, m.debito, m.credito, m.valor_rete, m.valor_iva, ( CASE      WHEN m.valor_rete > 0 THEN IF((select COALESCE(t1.porcentaje,0) from tipo_retenciones t1 where t1.id = m.valor_rete)=0,0,1) WHEN m.valor_iva >0 THEN IF((select COALESCE(t3.porcentaje,0) from tabla_iva t3 where t3.id = m.valor_iva)=0,0,1)     ELSE 0     END) as factor,  (CASE     WHEN (select a.naturaleza from puc a where  a.id_puc = m.idpuccta) = 2 THEN IF(m.credito>0,m.credito,(m.debito*-1))     WHEN (select a.naturaleza from puc a where  a.id_puc = m.idpuccta) = 1 THEN IF(m.debito>0,m.debito,(m.credito*-1)) END) * (select factor) as valor,  (CASE     WHEN (select a.naturaleza from puc a where  a.id_puc = m.idpuccta) = 2 THEN IF(m.credito>0,m.bases,(m.bases*-1))     WHEN (select a.naturaleza from puc a where  a.id_puc = m.idpuccta) = 1 THEN IF(m.debito>0,m.bases,(m.bases*-1)) END) as bases,  m.tipo_movimiento, m.observacion, ROUND(abs((((select valor) *100)/m.bases)),2) as porcent,  (select concat(h.identificacion,' - ',h.razonsocial) from terceros  h where h.id=m.tercero) as tercero, m.idpuccta FROM  asientos m  where m.anulacion != 1 and  m.bases > 0 ) sc_sel_esp2 " .  $where_ok . " group by " . $group . $sc_having . ") SC_sel2 ";
         $comando .= " ON " . $join;
      } 
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_asientos_1']['sql_tot_res']))
      {
         $_SESSION['sc_session'][$this->Ini->sc_page]['grid_asientos_1']['sql_tot_res'] = str_replace("#@#cmps_quebras#@#", "", $comando);
      }
      $comando  = str_replace("#@#cmps_quebras#@#", "," . $cmps_quebras, $comando);
      $comando .= " group by " . $cmps_quebras . " order by " .  $cmps_quebras;
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_asientos_1']['Res_search_metric_use']) || empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_asientos_1']['Res_search_metric_use']))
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
      $format_dimensions['valor_iva']['reg'] = "S";
      $format_dimensions['valor_iva']['msk'] = "";
      $format_dimensions['fecha_asiento']['reg'] = "S";
      $format_dimensions['fecha_asiento']['msk'] = "";
      $format_dimensions['valor_rete']['reg'] = "S";
      $format_dimensions['valor_rete']['msk'] = "";
      while (!$rt->EOF)
      {
          $sql_where = "";
          foreach ($Cmp_dim as $Cada_dim => $Ind_sql)
          {
              $prep_look  = $Cada_dim . "_SC_look";
              $$prep_look = $rt->fields[$Ind_sql];
              $SC_prep = $this->Ini->Get_format_dimension($Ind_sql, 'sc_free_group_by', $Cada_dim, $rt, $format_dimensions[$Cada_dim]['reg'], $format_dimensions[$Cada_dim]['msk']);
              $SC_orig = $Cada_dim . "_orig";
              $SC_graf = "val_grafico_" . $Cada_dim;
              $$Cada_dim = $SC_prep['fmt'];
              $$SC_orig = $SC_prep['orig'];
              if ($Cada_dim == "valor_iva") {
                  $this->Lookup->lookup_sc_free_group_by_valor_iva($$Cada_dim,  $valor_iva);
              }
              if ($Cada_dim == "fecha_asiento") {
          $conteudo_x =  $$Cada_dim;
          nm_conv_limpa_dado($conteudo_x, "");
          if (is_numeric($conteudo_x) && $conteudo_x > 0) 
          { 
              $this->nm_data->SetaData($$Cada_dim, "");
              $$Cada_dim = $this->nm_data->FormataSaida($this->nm_data->FormatRegion("DT", "ddmmaaaa"));
          } 
              }
              if ($Cada_dim == "valor_rete") {
                  $this->Lookup->lookup_sc_free_group_by_valor_rete($$Cada_dim,  $valor_rete);
              }
              if (null === $$Cada_dim)
              {
                  $$Cada_dim = '';
              }
              if (null === $$SC_orig)
              {
                  $$SC_orig = '';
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
              $vl_statistic = $this->Calc_statist_manual_sc_free_group_by($where_ok);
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
          $str_tot = "array_total_" . $cmp_tot;
          if (!isset($this->$str_tot))
          {
              $this->$str_tot = array();
          }
          $str_tot = "array_total_" . $cmp_tot . $arr_tots . "[0]";
          eval ('$this->' . $str_tot . ' = ' . $rt->fields[0] . ';');
          $str_tot = "array_total_" . $cmp_tot . $arr_tots . "[1]";
          eval('$this->' . $str_tot . ' = ' . $rt->fields[1] . ';');
          $str_tot = "array_total_" . $cmp_tot . $arr_tots . "[2]";
          eval('$this->' . $str_tot . ' = ' . $rt->fields[2] . ';');
          $str_grf = "val_grafico_" . $cmp_tot;
          $str_tot = "array_total_" . $cmp_tot . $arr_tots . "[3]";
          eval ('$this->' . $str_tot . ' = $' . $str_grf . ';');
          $str_tot = "array_total_" . $cmp_tot . $arr_tots . "[4]";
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
