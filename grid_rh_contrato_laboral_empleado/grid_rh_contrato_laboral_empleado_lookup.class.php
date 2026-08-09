<?php
class grid_rh_contrato_laboral_empleado_lookup
{
//  
   function lookup_empleado_id(&$conteudo , $empleado_id) 
   {   
      static $save_conteudo = "" ; 
      static $save_conteudo1 = "" ; 
      $tst_cache = $empleado_id; 
      if ($tst_cache === $save_conteudo && $conteudo != "&nbsp;") 
      { 
          $conteudo = $save_conteudo1 ; 
          return ; 
      } 
      $save_conteudo = $tst_cache ; 
      if (trim($empleado_id) === "" || trim($empleado_id) == "&nbsp;" || trim($empleado_id) === "" || trim($empleado_id) == "&nbsp;" || trim($empleado_id) === "" || trim($empleado_id) == "&nbsp;" || trim($empleado_id) === "" || trim($empleado_id) == "&nbsp;" || trim($empleado_id) === "" || trim($empleado_id) == "&nbsp;" || trim($empleado_id) === "" || trim($empleado_id) == "&nbsp;" || trim($empleado_id) === "" || trim($empleado_id) == "&nbsp;" || trim($empleado_id) === "" || trim($empleado_id) == "&nbsp;" || trim($empleado_id) === "" || trim($empleado_id) == "&nbsp;")
      { 
          $conteudo = "&nbsp;";
          $save_conteudo  = ""; 
          $save_conteudo1 = ""; 
          return ; 
      } 
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nm_comando = "SELECT id_empleado + ' - ' + primer_nombre + ' ' + primer_apellido + ' ' + segundo_apellido  FROM empleados where id_t = $empleado_id order by id_empleado, ' - ', primer_nombre, ' ', primer_apellido, ' ', segundo_apellido" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
      { 
          $nm_comando = "SELECT concat(id_empleado, ' - ', primer_nombre, ' ', primer_apellido, ' ', segundo_apellido)  FROM empleados where id_t = $empleado_id order by id_empleado, ' - ', primer_nombre, ' ', primer_apellido, ' ', segundo_apellido" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
      { 
          $nm_comando = "SELECT id_empleado&' - '&primer_nombre&' '&primer_apellido&' '&segundo_apellido  FROM empleados where id_t = $empleado_id order by id_empleado, ' - ', primer_nombre, ' ', primer_apellido, ' ', segundo_apellido" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
      { 
          $nm_comando = "SELECT id_empleado||' - '||primer_nombre||' '||primer_apellido||' '||segundo_apellido  FROM empleados where id_t = $empleado_id order by id_empleado, ' - ', primer_nombre, ' ', primer_apellido, ' ', segundo_apellido" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nm_comando = "SELECT id_empleado + ' - ' + primer_nombre + ' ' + primer_apellido + ' ' + segundo_apellido  FROM empleados where id_t = $empleado_id order by id_empleado, ' - ', primer_nombre, ' ', primer_apellido, ' ', segundo_apellido" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
      { 
          $nm_comando = "SELECT id_empleado||' - '||primer_nombre||' '||primer_apellido||' '||segundo_apellido  FROM empleados where id_t = $empleado_id order by id_empleado, ' - ', primer_nombre, ' ', primer_apellido, ' ', segundo_apellido" ; 
      } 
      else 
      { 
          $nm_comando = "SELECT id_empleado||' - '||primer_nombre||' '||primer_apellido||' '||segundo_apellido  FROM empleados where id_t = $empleado_id order by id_empleado, ' - ', primer_nombre, ' ', primer_apellido, ' ', segundo_apellido" ; 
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
   function lookup_esta_activo(&$esta_activo) 
   {
      $conteudo = "" ; 
      if ($esta_activo == "1")
      { 
          $conteudo = "SI";
      } 
      if ($esta_activo == "0")
      { 
          $conteudo = "NO";
      } 
      if (!empty($conteudo)) 
      { 
          $esta_activo = $conteudo; 
      } 
   }  
}
?>
