<?php
class grid_sueldo_empleados_lookup
{
//  
   function lookup_linea_neg(&$conteudo , $linea_neg) 
   {   
      static $save_conteudo = "" ; 
      static $save_conteudo1 = "" ; 
      $tst_cache = $linea_neg; 
      if ($tst_cache === $save_conteudo && $conteudo != "&nbsp;") 
      { 
          $conteudo = $save_conteudo1 ; 
          return ; 
      } 
      $save_conteudo = $tst_cache ; 
      if (trim($linea_neg) === "" || trim($linea_neg) == "&nbsp;")
      { 
          $conteudo = "Todos"; 
          $save_conteudo  = ""; 
          $save_conteudo1 = ""; 
          return ; 
      } 
      $nm_comando = "select razonsocial from empresa where codigoempresa = $linea_neg order by razonsocial" ; 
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
   function lookup_cargos(&$conteudo , $cargos) 
   {   
      static $save_conteudo = "" ; 
      static $save_conteudo1 = "" ; 
      $tst_cache = $cargos; 
      if ($tst_cache === $save_conteudo && $conteudo != "&nbsp;") 
      { 
          $conteudo = $save_conteudo1 ; 
          return ; 
      } 
      $save_conteudo = $tst_cache ; 
      if (trim($cargos) === "" || trim($cargos) == "&nbsp;")
      { 
          $conteudo = "Todos"; 
          $save_conteudo  = ""; 
          $save_conteudo1 = ""; 
          return ; 
      } 
      $nm_comando = "select Nombre from cargos where id_cargo = $cargos order by Nombre" ; 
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
   function lookup_empleado(&$conteudo , $empleado) 
   {   
      static $save_conteudo = "" ; 
      static $save_conteudo1 = "" ; 
      $tst_cache = $empleado; 
      if ($tst_cache === $save_conteudo && $conteudo != "&nbsp;") 
      { 
          $conteudo = $save_conteudo1 ; 
          return ; 
      } 
      $save_conteudo = $tst_cache ; 
      if (trim($empleado) === "" || trim($empleado) == "&nbsp;" || trim($empleado) === "" || trim($empleado) == "&nbsp;" || trim($empleado) === "" || trim($empleado) == "&nbsp;" || trim($empleado) === "" || trim($empleado) == "&nbsp;" || trim($empleado) === "" || trim($empleado) == "&nbsp;" || trim($empleado) === "" || trim($empleado) == "&nbsp;" || trim($empleado) === "" || trim($empleado) == "&nbsp;" || trim($empleado) === "" || trim($empleado) == "&nbsp;" || trim($empleado) === "" || trim($empleado) == "&nbsp;")
      { 
          $conteudo = "Todos"; 
          $save_conteudo  = ""; 
          $save_conteudo1 = ""; 
          return ; 
      } 
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nm_comando = "SELECT primer_nombre + ' ' + segundo_nombre + ' ' + primer_apellido + ' ' + segundo_apellido  FROM empleados where id_t = $empleado order by primer_nombre, segundo_nombre, primer_apellido, segundo_apellido" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
      { 
          $nm_comando = "SELECT concat(primer_nombre,' ',segundo_nombre,' ', primer_apellido,' ',segundo_apellido)  FROM empleados where id_t = $empleado order by primer_nombre, segundo_nombre, primer_apellido, segundo_apellido" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
      { 
          $nm_comando = "SELECT primer_nombre&' '&segundo_nombre&' '&primer_apellido&' '&segundo_apellido  FROM empleados where id_t = $empleado order by primer_nombre, segundo_nombre, primer_apellido, segundo_apellido" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
      { 
          $nm_comando = "SELECT primer_nombre||' '||segundo_nombre||' '||primer_apellido||' '||segundo_apellido  FROM empleados where id_t = $empleado order by primer_nombre, segundo_nombre, primer_apellido, segundo_apellido" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nm_comando = "SELECT primer_nombre + ' ' + segundo_nombre + ' ' + primer_apellido + ' ' + segundo_apellido  FROM empleados where id_t = $empleado order by primer_nombre, segundo_nombre, primer_apellido, segundo_apellido" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
      { 
          $nm_comando = "SELECT primer_nombre||' '||segundo_nombre||' '||primer_apellido||' '||segundo_apellido  FROM empleados where id_t = $empleado order by primer_nombre, segundo_nombre, primer_apellido, segundo_apellido" ; 
      } 
      else 
      { 
          $nm_comando = "SELECT primer_nombre||' '||segundo_nombre||' '||primer_apellido||' '||segundo_apellido  FROM empleados where id_t = $empleado order by primer_nombre, segundo_nombre, primer_apellido, segundo_apellido" ; 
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
   function lookup_salario_minimo(&$salario_minimo) 
   {
      $conteudo = "" ; 
      if ($salario_minimo == "1")
      { 
          $conteudo = "SI";
      } 
      if ($salario_minimo == "0")
      { 
          $conteudo = "NO";
      } 
      if (!empty($conteudo)) 
      { 
          $salario_minimo = $conteudo; 
      } 
   }  
//  
   function lookup_act_novedad(&$act_novedad) 
   {
      $conteudo = "" ; 
      if ($act_novedad == "1")
      { 
          $conteudo = "SI";
      } 
      if ($act_novedad == "0")
      { 
          $conteudo = "NO";
      } 
      if (!empty($conteudo)) 
      { 
          $act_novedad = $conteudo; 
      } 
   }  
}
?>
