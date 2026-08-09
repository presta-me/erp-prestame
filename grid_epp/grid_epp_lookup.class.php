<?php
class grid_epp_lookup
{
//  
   function lookup_usuario_entrega(&$conteudo , $usuario_entrega) 
   {   
      static $save_conteudo = "" ; 
      static $save_conteudo1 = "" ; 
      $tst_cache = $usuario_entrega; 
      if ($tst_cache === $save_conteudo && $conteudo != "&nbsp;") 
      { 
          $conteudo = $save_conteudo1 ; 
          return ; 
      } 
      $save_conteudo = $tst_cache ; 
      $nm_comando = "SELECT primer_nombre FROM empleados WHERE id_t  = (SELECT name 
FROM sec_users 
WHERE login = '{usuario_entrega}' ) ORDER BY primer_nombre" ; 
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
   function lookup_usuario_recibe(&$conteudo , $usuario_recibe) 
   {   
      static $save_conteudo = "" ; 
      static $save_conteudo1 = "" ; 
      $tst_cache = $usuario_recibe; 
      if ($tst_cache === $save_conteudo && $conteudo != "&nbsp;") 
      { 
          $conteudo = $save_conteudo1 ; 
          return ; 
      } 
      $save_conteudo = $tst_cache ; 
      if (trim($usuario_recibe) === "" || trim($usuario_recibe) == "&nbsp;" || trim($usuario_recibe) === "" || trim($usuario_recibe) == "&nbsp;" || trim($usuario_recibe) === "" || trim($usuario_recibe) == "&nbsp;" || trim($usuario_recibe) === "" || trim($usuario_recibe) == "&nbsp;" || trim($usuario_recibe) === "" || trim($usuario_recibe) == "&nbsp;" || trim($usuario_recibe) === "" || trim($usuario_recibe) == "&nbsp;" || trim($usuario_recibe) === "" || trim($usuario_recibe) == "&nbsp;" || trim($usuario_recibe) === "" || trim($usuario_recibe) == "&nbsp;" || trim($usuario_recibe) === "" || trim($usuario_recibe) == "&nbsp;")
      { 
          $conteudo = "&nbsp;";
          $save_conteudo  = ""; 
          $save_conteudo1 = ""; 
          return ; 
      } 
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nm_comando = "SELECT primer_nombre + '  ' + segundo_nombre + '  ' + primer_apellido + '  ' + segundo_apellido  FROM empleados where id_t = $usuario_recibe order by primer_nombre, segundo_nombre, primer_apellido, segundo_apellido" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
      { 
          $nm_comando = "SELECT concat(primer_nombre,'  ',segundo_nombre,'  ', primer_apellido,'  ',segundo_apellido)  FROM empleados where id_t = $usuario_recibe order by primer_nombre, segundo_nombre, primer_apellido, segundo_apellido" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
      { 
          $nm_comando = "SELECT primer_nombre&'  '&segundo_nombre&'  '&primer_apellido&'  '&segundo_apellido  FROM empleados where id_t = $usuario_recibe order by primer_nombre, segundo_nombre, primer_apellido, segundo_apellido" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
      { 
          $nm_comando = "SELECT primer_nombre||'  '||segundo_nombre||'  '||primer_apellido||'  '||segundo_apellido  FROM empleados where id_t = $usuario_recibe order by primer_nombre, segundo_nombre, primer_apellido, segundo_apellido" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nm_comando = "SELECT primer_nombre + '  ' + segundo_nombre + '  ' + primer_apellido + '  ' + segundo_apellido  FROM empleados where id_t = $usuario_recibe order by primer_nombre, segundo_nombre, primer_apellido, segundo_apellido" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
      { 
          $nm_comando = "SELECT primer_nombre||'  '||segundo_nombre||'  '||primer_apellido||'  '||segundo_apellido  FROM empleados where id_t = $usuario_recibe order by primer_nombre, segundo_nombre, primer_apellido, segundo_apellido" ; 
      } 
      else 
      { 
          $nm_comando = "SELECT primer_nombre||'  '||segundo_nombre||'  '||primer_apellido||'  '||segundo_apellido  FROM empleados where id_t = $usuario_recibe order by primer_nombre, segundo_nombre, primer_apellido, segundo_apellido" ; 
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
}
?>
