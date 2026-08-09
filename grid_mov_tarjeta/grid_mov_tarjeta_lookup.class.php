<?php
class grid_mov_tarjeta_lookup
{
//  
   function lookup_tarjeta(&$conteudo , $tarjeta) 
   {   
      static $save_conteudo = "" ; 
      static $save_conteudo1 = "" ; 
      $tst_cache = $tarjeta; 
      if ($tst_cache === $save_conteudo && $conteudo != "&nbsp;") 
      { 
          $conteudo = $save_conteudo1 ; 
          return ; 
      } 
      $save_conteudo = $tst_cache ; 
      if (trim($tarjeta) === "" || trim($tarjeta) == "&nbsp;" || trim($tarjeta) === "" || trim($tarjeta) == "&nbsp;" || trim($tarjeta) === "" || trim($tarjeta) == "&nbsp;" || trim($tarjeta) === "" || trim($tarjeta) == "&nbsp;" || trim($tarjeta) === "" || trim($tarjeta) == "&nbsp;" || trim($tarjeta) === "" || trim($tarjeta) == "&nbsp;" || trim($tarjeta) === "" || trim($tarjeta) == "&nbsp;" || trim($tarjeta) === "" || trim($tarjeta) == "&nbsp;" || trim($tarjeta) === "" || trim($tarjeta) == "&nbsp;")
      { 
          $conteudo = "&nbsp;";
          $save_conteudo  = ""; 
          $save_conteudo1 = ""; 
          return ; 
      } 
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nm_comando = "SELECT numero_cuenta + ' ' + nombre  FROM cuentas_bancarias where id_cuenta = $tarjeta order by numero_cuenta, nombre" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
      { 
          $nm_comando = "SELECT concat(numero_cuenta,' ', nombre)  FROM cuentas_bancarias where id_cuenta = $tarjeta order by numero_cuenta, nombre" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
      { 
          $nm_comando = "SELECT numero_cuenta&' '&nombre  FROM cuentas_bancarias where id_cuenta = $tarjeta order by numero_cuenta, nombre" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
      { 
          $nm_comando = "SELECT numero_cuenta||' '||nombre  FROM cuentas_bancarias where id_cuenta = $tarjeta order by numero_cuenta, nombre" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nm_comando = "SELECT numero_cuenta + ' ' + nombre  FROM cuentas_bancarias where id_cuenta = $tarjeta order by numero_cuenta, nombre" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
      { 
          $nm_comando = "SELECT numero_cuenta||' '||nombre  FROM cuentas_bancarias where id_cuenta = $tarjeta order by numero_cuenta, nombre" ; 
      } 
      else 
      { 
          $nm_comando = "SELECT numero_cuenta||' '||nombre  FROM cuentas_bancarias where id_cuenta = $tarjeta order by numero_cuenta, nombre" ; 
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
   function lookup_prove(&$conteudo , $prove) 
   {   
      static $save_conteudo = "" ; 
      static $save_conteudo1 = "" ; 
      $tst_cache = $prove; 
      if ($tst_cache === $save_conteudo && $conteudo != "&nbsp;") 
      { 
          $conteudo = $save_conteudo1 ; 
          return ; 
      } 
      $save_conteudo = $tst_cache ; 
      if (trim($prove) === "" || trim($prove) == "&nbsp;")
      { 
          $conteudo = "&nbsp;";
          $save_conteudo  = ""; 
          $save_conteudo1 = ""; 
          return ; 
      } 
      $nm_comando = "select razon_social from proveedores where idproveedores = $prove order by razon_social" ; 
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
