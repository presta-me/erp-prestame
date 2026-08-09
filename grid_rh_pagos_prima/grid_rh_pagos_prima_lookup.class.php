<?php
class grid_rh_pagos_prima_lookup
{
//  
   function lookup_empleados(&$conteudo , $empleados) 
   {   
      static $save_conteudo = "" ; 
      static $save_conteudo1 = "" ; 
      $tst_cache = $empleados; 
      if ($tst_cache === $save_conteudo && $conteudo != "&nbsp;") 
      { 
          $conteudo = $save_conteudo1 ; 
          return ; 
      } 
      $save_conteudo = $tst_cache ; 
      if (trim($empleados) === "" || trim($empleados) == "&nbsp;" || trim($empleados) === "" || trim($empleados) == "&nbsp;" || trim($empleados) === "" || trim($empleados) == "&nbsp;" || trim($empleados) === "" || trim($empleados) == "&nbsp;" || trim($empleados) === "" || trim($empleados) == "&nbsp;" || trim($empleados) === "" || trim($empleados) == "&nbsp;" || trim($empleados) === "" || trim($empleados) == "&nbsp;" || trim($empleados) === "" || trim($empleados) == "&nbsp;" || trim($empleados) === "" || trim($empleados) == "&nbsp;")
      { 
          $conteudo = "Todos"; 
          $save_conteudo  = ""; 
          $save_conteudo1 = ""; 
          return ; 
      } 
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nm_comando = "SELECT primer_apellido + ' ' + segundo_apellido + ' ' + primer_nombre + ' ' + segundo_nombre  FROM empleados where id_t = $empleados order by primer_apellido, segundo_apellido, primer_nombre, segundo_nombre" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
      { 
          $nm_comando = "SELECT concat(primer_apellido,' ', segundo_apellido,' ', primer_nombre,' ', segundo_nombre)  FROM empleados where id_t = $empleados order by primer_apellido, segundo_apellido, primer_nombre, segundo_nombre" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
      { 
          $nm_comando = "SELECT primer_apellido&' '&segundo_apellido&' '&primer_nombre&' '&segundo_nombre  FROM empleados where id_t = $empleados order by primer_apellido, segundo_apellido, primer_nombre, segundo_nombre" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
      { 
          $nm_comando = "SELECT primer_apellido||' '||segundo_apellido||' '||primer_nombre||' '||segundo_nombre  FROM empleados where id_t = $empleados order by primer_apellido, segundo_apellido, primer_nombre, segundo_nombre" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nm_comando = "SELECT primer_apellido + ' ' + segundo_apellido + ' ' + primer_nombre + ' ' + segundo_nombre  FROM empleados where id_t = $empleados order by primer_apellido, segundo_apellido, primer_nombre, segundo_nombre" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
      { 
          $nm_comando = "SELECT primer_apellido||' '||segundo_apellido||' '||primer_nombre||' '||segundo_nombre  FROM empleados where id_t = $empleados order by primer_apellido, segundo_apellido, primer_nombre, segundo_nombre" ; 
      } 
      else 
      { 
          $nm_comando = "SELECT primer_apellido||' '||segundo_apellido||' '||primer_nombre||' '||segundo_nombre  FROM empleados where id_t = $empleados order by primer_apellido, segundo_apellido, primer_nombre, segundo_nombre" ; 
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
      if ($conteudo == "")  
      { 
          $conteudo = "Todos"; 
          $save_conteudo1 = $conteudo ; 
      } 
   }  
//  
   function lookup_pagar(&$pagar) 
   {
      $conteudo = "" ; 
      if ($pagar == "1")
      { 
          $conteudo = "PRIMA";
      } 
      if ($pagar == "2")
      { 
          $conteudo = "CESANTIAS";
      } 
      if (!empty($conteudo)) 
      { 
          $pagar = $conteudo; 
      } 
   }  
}
?>
