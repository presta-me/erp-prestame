<?php
class grid_plan_accion_lookup
{
//  
   function lookup_responsable(&$conteudo , $responsable) 
   {   
      static $save_conteudo = "" ; 
      static $save_conteudo1 = "" ; 
      $tst_cache = $responsable; 
      if ($tst_cache === $save_conteudo && $conteudo != "&nbsp;") 
      { 
          $conteudo = $save_conteudo1 ; 
          return ; 
      } 
      $save_conteudo = $tst_cache ; 
      if (trim($responsable) === "" || trim($responsable) == "&nbsp;" || trim($responsable) === "" || trim($responsable) == "&nbsp;" || trim($responsable) === "" || trim($responsable) == "&nbsp;" || trim($responsable) === "" || trim($responsable) == "&nbsp;" || trim($responsable) === "" || trim($responsable) == "&nbsp;" || trim($responsable) === "" || trim($responsable) == "&nbsp;" || trim($responsable) === "" || trim($responsable) == "&nbsp;" || trim($responsable) === "" || trim($responsable) == "&nbsp;" || trim($responsable) === "" || trim($responsable) == "&nbsp;")
      { 
          $conteudo = "&nbsp;";
          $save_conteudo  = ""; 
          $save_conteudo1 = ""; 
          return ; 
      } 
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nm_comando = "SELECT primer_nombre + segundo_nombre + primer_apellido + segundo_apellido  FROM empleados where id_t = $responsable order by primer_nombre, segundo_nombre, primer_apellido, segundo_apellido" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
      { 
          $nm_comando = "SELECT concat(primer_nombre, segundo_nombre, primer_apellido, segundo_apellido)  FROM empleados where id_t = $responsable order by primer_nombre, segundo_nombre, primer_apellido, segundo_apellido" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
      { 
          $nm_comando = "SELECT primer_nombre&segundo_nombre&primer_apellido&segundo_apellido  FROM empleados where id_t = $responsable order by primer_nombre, segundo_nombre, primer_apellido, segundo_apellido" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
      { 
          $nm_comando = "SELECT primer_nombre||segundo_nombre||primer_apellido||segundo_apellido  FROM empleados where id_t = $responsable order by primer_nombre, segundo_nombre, primer_apellido, segundo_apellido" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nm_comando = "SELECT primer_nombre + segundo_nombre + primer_apellido + segundo_apellido  FROM empleados where id_t = $responsable order by primer_nombre, segundo_nombre, primer_apellido, segundo_apellido" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
      { 
          $nm_comando = "SELECT primer_nombre||segundo_nombre||primer_apellido||segundo_apellido  FROM empleados where id_t = $responsable order by primer_nombre, segundo_nombre, primer_apellido, segundo_apellido" ; 
      } 
      else 
      { 
          $nm_comando = "SELECT primer_nombre||segundo_nombre||primer_apellido||segundo_apellido  FROM empleados where id_t = $responsable order by primer_nombre, segundo_nombre, primer_apellido, segundo_apellido" ; 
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
   function lookup_eficacia(&$eficacia) 
   {
      $conteudo = "" ; 
      if ($eficacia == "0")
      { 
          $conteudo = "No Realizada";
      } 
      if ($eficacia == "1")
      { 
          $conteudo = "No Eficaz";
      } 
      if ($eficacia == "2")
      { 
          $conteudo = "Eficaz";
      } 
      if (!empty($conteudo)) 
      { 
          $eficacia = $conteudo; 
      } 
   }  
}
?>
