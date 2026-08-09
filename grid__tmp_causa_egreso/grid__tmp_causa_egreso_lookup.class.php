<?php
class grid__tmp_causa_egreso_lookup
{
//  
   function lookup_subcentro(&$conteudo , $subcentro) 
   {   
      static $save_conteudo = "" ; 
      static $save_conteudo1 = "" ; 
      $tst_cache = $subcentro; 
      if ($tst_cache === $save_conteudo && $conteudo != "&nbsp;") 
      { 
          $conteudo = $save_conteudo1 ; 
          return ; 
      } 
      $save_conteudo = $tst_cache ; 
      if (trim($subcentro) === "" || trim($subcentro) == "&nbsp;" || trim($subcentro) === "" || trim($subcentro) == "&nbsp;" || trim($subcentro) === "" || trim($subcentro) == "&nbsp;" || trim($subcentro) === "" || trim($subcentro) == "&nbsp;" || trim($subcentro) === "" || trim($subcentro) == "&nbsp;" || trim($subcentro) === "" || trim($subcentro) == "&nbsp;" || trim($subcentro) === "" || trim($subcentro) == "&nbsp;" || trim($subcentro) === "" || trim($subcentro) == "&nbsp;" || trim($subcentro) === "" || trim($subcentro) == "&nbsp;")
      { 
          $conteudo = "&nbsp;";
          $save_conteudo  = ""; 
          $save_conteudo1 = ""; 
          return ; 
      } 
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nm_comando = "SELECT codigo + ' ' + nombre  FROM empresa_subcentrocosto where id = $subcentro order by codigo, nombre" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
      { 
          $nm_comando = "SELECT concat(codigo, ' ', nombre)  FROM empresa_subcentrocosto where id = $subcentro order by codigo, nombre" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
      { 
          $nm_comando = "SELECT codigo&' '&nombre  FROM empresa_subcentrocosto where id = $subcentro order by codigo, nombre" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
      { 
          $nm_comando = "SELECT codigo||' '||nombre  FROM empresa_subcentrocosto where id = $subcentro order by codigo, nombre" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nm_comando = "SELECT codigo + ' ' + nombre  FROM empresa_subcentrocosto where id = $subcentro order by codigo, nombre" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
      { 
          $nm_comando = "SELECT codigo||' '||nombre  FROM empresa_subcentrocosto where id = $subcentro order by codigo, nombre" ; 
      } 
      else 
      { 
          $nm_comando = "SELECT codigo||' '||nombre  FROM empresa_subcentrocosto where id = $subcentro order by codigo, nombre" ; 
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
   function lookup_tipo_egreso(&$tipo_egreso) 
   {
      $conteudo = "" ; 
      if ($tipo_egreso == "1")
      { 
          $conteudo = "BANCARIO";
      } 
      if ($tipo_egreso == "2")
      { 
          $conteudo = "TARJETA CREDITO";
      } 
      if ($tipo_egreso == "3")
      { 
          $conteudo = "CAJA";
      } 
      if (!empty($conteudo)) 
      { 
          $tipo_egreso = $conteudo; 
      } 
   }  
//  
   function lookup_estado(&$estado) 
   {
      $conteudo = "" ; 
      if ($estado == "0")
      { 
          $conteudo = "SIN FINALIZAR";
      } 
      if ($estado == "1")
      { 
          $conteudo = "FINALIZADO";
      } 
      if (!empty($conteudo)) 
      { 
          $estado = $conteudo; 
      } 
   }  
}
?>
