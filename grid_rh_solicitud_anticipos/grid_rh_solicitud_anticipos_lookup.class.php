<?php
class grid_rh_solicitud_anticipos_lookup
{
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
          $conteudo = "&nbsp;";
          $save_conteudo  = ""; 
          $save_conteudo1 = ""; 
          return ; 
      } 
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nm_comando = "SELECT id_empleado + ' ' + primer_nombre + ' ' + segundo_nombre + ' ' + primer_apellido + segundo_apellido  FROM empleados where id_t = $empleado order by id_empleado, primer_nombre, segundo_nombre, primer_apellido, segundo_apellido" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
      { 
          $nm_comando = "SELECT concat(id_empleado,' ', primer_nombre,' ', segundo_nombre,' ', primer_apellido, segundo_apellido)  FROM empleados where id_t = $empleado order by id_empleado, primer_nombre, segundo_nombre, primer_apellido, segundo_apellido" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
      { 
          $nm_comando = "SELECT id_empleado&' '&primer_nombre&' '&segundo_nombre&' '&primer_apellido&segundo_apellido  FROM empleados where id_t = $empleado order by id_empleado, primer_nombre, segundo_nombre, primer_apellido, segundo_apellido" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
      { 
          $nm_comando = "SELECT id_empleado||' '||primer_nombre||' '||segundo_nombre||' '||primer_apellido||segundo_apellido  FROM empleados where id_t = $empleado order by id_empleado, primer_nombre, segundo_nombre, primer_apellido, segundo_apellido" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nm_comando = "SELECT id_empleado + ' ' + primer_nombre + ' ' + segundo_nombre + ' ' + primer_apellido + segundo_apellido  FROM empleados where id_t = $empleado order by id_empleado, primer_nombre, segundo_nombre, primer_apellido, segundo_apellido" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
      { 
          $nm_comando = "SELECT id_empleado||' '||primer_nombre||' '||segundo_nombre||' '||primer_apellido||segundo_apellido  FROM empleados where id_t = $empleado order by id_empleado, primer_nombre, segundo_nombre, primer_apellido, segundo_apellido" ; 
      } 
      else 
      { 
          $nm_comando = "SELECT id_empleado||' '||primer_nombre||' '||segundo_nombre||' '||primer_apellido||segundo_apellido  FROM empleados where id_t = $empleado order by id_empleado, primer_nombre, segundo_nombre, primer_apellido, segundo_apellido" ; 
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
   function lookup_formulario(&$formulario) 
   {
      $conteudo = "" ; 
      if ($formulario == "10")
      { 
          $conteudo = "EGRESO CAJA";
      } 
      if ($formulario == "7")
      { 
          $conteudo = "EGRESO BCO";
      } 
      if (!empty($conteudo)) 
      { 
          $formulario = $conteudo; 
      } 
   }  
//  
   function lookup_estado(&$estado) 
   {
      $conteudo = "" ; 
      if ($estado == "1")
      { 
          $conteudo = "EGRESO REGISTRADO";
      } 
      if ($estado == "0")
      { 
          $conteudo = "EGRESO PENDIENTE";
      } 
      if (!empty($conteudo)) 
      { 
          $estado = $conteudo; 
      } 
   }  
//  
   function lookup_idnov(&$conteudo , $idnov) 
   {   
      static $save_conteudo = "" ; 
      static $save_conteudo1 = "" ; 
      $tst_cache = $idnov; 
      if ($tst_cache === $save_conteudo && $conteudo != "&nbsp;") 
      { 
          $conteudo = $save_conteudo1 ; 
          return ; 
      } 
      $save_conteudo = $tst_cache ; 
      if (trim($idnov) === "" || trim($idnov) == "&nbsp;")
      { 
          $conteudo = "&nbsp;";
          $save_conteudo  = ""; 
          $save_conteudo1 = ""; 
          return ; 
      } 
      $nm_comando = "select IF(novliquidada > 0,'LIQUIDADA','NO LIQUIDADA') from rh_novedadnom where id_novedadnom = $idnov order by novliquidada" ; 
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
}
?>
