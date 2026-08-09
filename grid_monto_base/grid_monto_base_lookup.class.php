<?php
class grid_monto_base_lookup
{
//  
   function lookup_cuenta(&$conteudo) 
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
          $nm_comando = "SELECT id_cuenta, numero_cuenta + ' ' + nombre  FROM cuentas_bancarias where id_cuenta = $conteudo order by numero_cuenta, nombre" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
      { 
          $nm_comando = "SELECT id_cuenta, concat(numero_cuenta,' ', nombre)  FROM cuentas_bancarias where id_cuenta = $conteudo order by numero_cuenta, nombre" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
      { 
          $nm_comando = "SELECT id_cuenta, numero_cuenta&' '&nombre  FROM cuentas_bancarias where id_cuenta = $conteudo order by numero_cuenta, nombre" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
      { 
          $nm_comando = "SELECT id_cuenta, numero_cuenta||' '||nombre  FROM cuentas_bancarias where id_cuenta = $conteudo order by numero_cuenta, nombre" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nm_comando = "SELECT id_cuenta, numero_cuenta + ' ' + nombre  FROM cuentas_bancarias where id_cuenta = $conteudo order by numero_cuenta, nombre" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
      { 
          $nm_comando = "SELECT id_cuenta, numero_cuenta||' '||nombre  FROM cuentas_bancarias where id_cuenta = $conteudo order by numero_cuenta, nombre" ; 
      } 
      else 
      { 
          $nm_comando = "SELECT id_cuenta, numero_cuenta||' '||nombre  FROM cuentas_bancarias where id_cuenta = $conteudo order by numero_cuenta, nombre" ; 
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
//  
   function lookup_cajero(&$conteudo , $cajero) 
   {   
      static $save_conteudo = "" ; 
      static $save_conteudo1 = "" ; 
      $tst_cache = $cajero; 
      if ($tst_cache === $save_conteudo && $conteudo != "&nbsp;") 
      { 
          $conteudo = $save_conteudo1 ; 
          return ; 
      } 
      $save_conteudo = $tst_cache ; 
      if (trim($cajero) === "" || trim($cajero) == "&nbsp;" || trim($cajero) === "" || trim($cajero) == "&nbsp;" || trim($cajero) === "" || trim($cajero) == "&nbsp;" || trim($cajero) === "" || trim($cajero) == "&nbsp;" || trim($cajero) === "" || trim($cajero) == "&nbsp;" || trim($cajero) === "" || trim($cajero) == "&nbsp;" || trim($cajero) === "" || trim($cajero) == "&nbsp;" || trim($cajero) === "" || trim($cajero) == "&nbsp;" || trim($cajero) === "" || trim($cajero) == "&nbsp;")
      { 
          $conteudo = "&nbsp;";
          $save_conteudo  = ""; 
          $save_conteudo1 = ""; 
          return ; 
      } 
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nm_comando = "SELECT primer_nombre + ' ' + segundo_nombre + ' ' + primer_apellido + ' ' + segundo_apellido  FROM empleados where id_t = $cajero order by primer_nombre, segundo_nombre, primer_apellido, segundo_apellido" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
      { 
          $nm_comando = "SELECT concat(primer_nombre,' ',segundo_nombre,' ',primer_apellido,' ',segundo_apellido)  FROM empleados where id_t = $cajero order by primer_nombre, segundo_nombre, primer_apellido, segundo_apellido" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
      { 
          $nm_comando = "SELECT primer_nombre&' '&segundo_nombre&' '&primer_apellido&' '&segundo_apellido  FROM empleados where id_t = $cajero order by primer_nombre, segundo_nombre, primer_apellido, segundo_apellido" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
      { 
          $nm_comando = "SELECT primer_nombre||' '||segundo_nombre||' '||primer_apellido||' '||segundo_apellido  FROM empleados where id_t = $cajero order by primer_nombre, segundo_nombre, primer_apellido, segundo_apellido" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nm_comando = "SELECT primer_nombre + ' ' + segundo_nombre + ' ' + primer_apellido + ' ' + segundo_apellido  FROM empleados where id_t = $cajero order by primer_nombre, segundo_nombre, primer_apellido, segundo_apellido" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
      { 
          $nm_comando = "SELECT primer_nombre||' '||segundo_nombre||' '||primer_apellido||' '||segundo_apellido  FROM empleados where id_t = $cajero order by primer_nombre, segundo_nombre, primer_apellido, segundo_apellido" ; 
      } 
      else 
      { 
          $nm_comando = "SELECT primer_nombre||' '||segundo_nombre||' '||primer_apellido||' '||segundo_apellido  FROM empleados where id_t = $cajero order by primer_nombre, segundo_nombre, primer_apellido, segundo_apellido" ; 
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
   function lookup_valor(&$valor) 
   {
      $conteudo = "" ; 
      if ($valor == "0")
      { 
          $conteudo = "SIN FINALIZAR";
      } 
      if ($valor == "1")
      { 
          $conteudo = "FINALIZADO";
      } 
      if (!empty($conteudo)) 
      { 
          $valor = $conteudo; 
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
