<?php
class grid_presupuesto_ot_lookup
{
//  
   function lookup_p_subcentro(&$conteudo , $p_subcentro) 
   {   
      static $save_conteudo = "" ; 
      static $save_conteudo1 = "" ; 
      $tst_cache = $p_subcentro; 
      if ($tst_cache === $save_conteudo && $conteudo != "&nbsp;") 
      { 
          $conteudo = $save_conteudo1 ; 
          return ; 
      } 
      $save_conteudo = $tst_cache ; 
      if (trim($p_subcentro) === "" || trim($p_subcentro) == "&nbsp;" || trim($p_subcentro) === "" || trim($p_subcentro) == "&nbsp;" || trim($p_subcentro) === "" || trim($p_subcentro) == "&nbsp;" || trim($p_subcentro) === "" || trim($p_subcentro) == "&nbsp;" || trim($p_subcentro) === "" || trim($p_subcentro) == "&nbsp;" || trim($p_subcentro) === "" || trim($p_subcentro) == "&nbsp;" || trim($p_subcentro) === "" || trim($p_subcentro) == "&nbsp;" || trim($p_subcentro) === "" || trim($p_subcentro) == "&nbsp;" || trim($p_subcentro) === "" || trim($p_subcentro) == "&nbsp;")
      { 
          $conteudo = "&nbsp;";
          $save_conteudo  = ""; 
          $save_conteudo1 = ""; 
          return ; 
      } 
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nm_comando = "SELECT codigo + ' ' + nombre  FROM empresa_subcentrocosto where id = $p_subcentro order by codigo, nombre" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
      { 
          $nm_comando = "SELECT concat(codigo,' ', nombre)  FROM empresa_subcentrocosto where id = $p_subcentro order by codigo, nombre" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
      { 
          $nm_comando = "SELECT codigo&' '&nombre  FROM empresa_subcentrocosto where id = $p_subcentro order by codigo, nombre" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
      { 
          $nm_comando = "SELECT codigo||' '||nombre  FROM empresa_subcentrocosto where id = $p_subcentro order by codigo, nombre" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nm_comando = "SELECT codigo + ' ' + nombre  FROM empresa_subcentrocosto where id = $p_subcentro order by codigo, nombre" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
      { 
          $nm_comando = "SELECT codigo||' '||nombre  FROM empresa_subcentrocosto where id = $p_subcentro order by codigo, nombre" ; 
      } 
      else 
      { 
          $nm_comando = "SELECT codigo||' '||nombre  FROM empresa_subcentrocosto where id = $p_subcentro order by codigo, nombre" ; 
      } 
      $conteudo = "" ; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      if ($rx = $this->Db->Execute($nm_comando)) 
      { 
          if (isset($rx->fields[0]))  
          { 
              $conteudo = trim($rx->fields[0]); 
          } 
          $save_conteudo1 = $conteudo ; 
          $rx->Close(); 
      } 
      elseif ($GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->Erro->mensagem(__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
          exit; 
      } 
      if ($conteudo === "") 
      { 
          $conteudo = "&nbsp;";
          $save_conteudo1 = $conteudo ; 
      } 
   }  
//  
   function lookup_p_prioridad(&$p_prioridad) 
   {
      $conteudo = "" ; 
      if ($p_prioridad == "1")
      { 
          $conteudo = "BAJA";
      } 
      if ($p_prioridad == "2")
      { 
          $conteudo = "MEDIA";
      } 
      if ($p_prioridad == "3")
      { 
          $conteudo = "ALTA";
      } 
      if (!empty($conteudo)) 
      { 
          $p_prioridad = $conteudo; 
      } 
   }  
//  
   function lookup_p_estado(&$p_estado) 
   {
      $conteudo = "" ; 
      if ($p_estado == "0")
      { 
          $conteudo = "SIN REGISTRAR";
      } 
      if ($p_estado == "1")
      { 
          $conteudo = "REGISTRADO";
      } 
      if ($p_estado == "2")
      { 
          $conteudo = "PRESUPUESTADO";
      } 
      if ($p_estado == "3")
      { 
          $conteudo = "TERMINADO";
      } 
      if (!empty($conteudo)) 
      { 
          $p_estado = $conteudo; 
      } 
   }  
//  
   function lookup_p_contrato(&$conteudo) 
   {   
      static $save_conteudo = "" ; 
      static $save_conteudo1 = "" ; 
      $tst_cache = $conteudo; 
      if ($tst_cache === $save_conteudo && $conteudo != "&nbsp;") 
      { 
          $conteudo = $save_conteudo1 ; 
          return ; 
      } 
      $save_conteudo = $tst_cache ; 
      if (trim($conteudo) === "" || trim($conteudo) == "&nbsp;")
      { 
          $conteudo = "&nbsp;";
          $save_conteudo  = ""; 
          $save_conteudo1 = ""; 
          return ; 
      } 
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nm_comando = "SELECT id, numero_contrato + ' -' + titulo  FROM gestion_contratos where id = $conteudo" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
      { 
          $nm_comando = "SELECT id, concat(numero_contrato, ' -', titulo)  FROM gestion_contratos where id = $conteudo" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
      { 
          $nm_comando = "SELECT id, numero_contrato&' -'&titulo  FROM gestion_contratos where id = $conteudo" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
      { 
          $nm_comando = "SELECT id, numero_contrato||' -'||titulo  FROM gestion_contratos where id = $conteudo" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nm_comando = "SELECT id, numero_contrato + ' -' + titulo  FROM gestion_contratos where id = $conteudo" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
      { 
          $nm_comando = "SELECT id, numero_contrato||' -'||titulo  FROM gestion_contratos where id = $conteudo" ; 
      } 
      else 
      { 
          $nm_comando = "SELECT id, numero_contrato||' -'||titulo  FROM gestion_contratos where id = $conteudo" ; 
      } 
      $conteudo = "" ; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      if ($rx = $this->Db->Execute($nm_comando)) 
      { 
          if (isset($rx->fields[1]))  
          { 
              $conteudo = trim($rx->fields[1]); 
          } 
          $save_conteudo1 = $conteudo ; 
          $rx->Close(); 
      } 
      elseif ($GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->Erro->mensagem(__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
          exit; 
      } 
      if ($conteudo === "") 
      { 
          $conteudo = "&nbsp;";
          $save_conteudo1 = $conteudo ; 
      } 
   }  
}
?>
