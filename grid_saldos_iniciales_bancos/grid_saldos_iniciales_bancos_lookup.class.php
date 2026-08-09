<?php
class grid_saldos_iniciales_bancos_lookup
{
//  
   function lookup_cta_destino(&$conteudo , $cta_destino) 
   {   
      static $save_conteudo = "" ; 
      static $save_conteudo1 = "" ; 
      $tst_cache = $cta_destino; 
      if ($tst_cache === $save_conteudo && $conteudo != "&nbsp;") 
      { 
          $conteudo = $save_conteudo1 ; 
          return ; 
      } 
      $save_conteudo = $tst_cache ; 
      if (trim($cta_destino) === "" || trim($cta_destino) == "&nbsp;" || trim($cta_destino) === "" || trim($cta_destino) == "&nbsp;" || trim($cta_destino) === "" || trim($cta_destino) == "&nbsp;" || trim($cta_destino) === "" || trim($cta_destino) == "&nbsp;" || trim($cta_destino) === "" || trim($cta_destino) == "&nbsp;" || trim($cta_destino) === "" || trim($cta_destino) == "&nbsp;" || trim($cta_destino) === "" || trim($cta_destino) == "&nbsp;" || trim($cta_destino) === "" || trim($cta_destino) == "&nbsp;" || trim($cta_destino) === "" || trim($cta_destino) == "&nbsp;")
      { 
          $conteudo = "&nbsp;";
          $save_conteudo  = ""; 
          $save_conteudo1 = ""; 
          return ; 
      } 
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nm_comando = "SELECT nombre + ' ' + numero_cuenta  FROM cuentas_bancarias where id_cuenta = $cta_destino order by nombre, numero_cuenta" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
      { 
          $nm_comando = "SELECT concat(nombre,' ', numero_cuenta)  FROM cuentas_bancarias where id_cuenta = $cta_destino order by nombre, numero_cuenta" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
      { 
          $nm_comando = "SELECT nombre&' '&numero_cuenta  FROM cuentas_bancarias where id_cuenta = $cta_destino order by nombre, numero_cuenta" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
      { 
          $nm_comando = "SELECT nombre||' '||numero_cuenta  FROM cuentas_bancarias where id_cuenta = $cta_destino order by nombre, numero_cuenta" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nm_comando = "SELECT nombre + ' ' + numero_cuenta  FROM cuentas_bancarias where id_cuenta = $cta_destino order by nombre, numero_cuenta" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
      { 
          $nm_comando = "SELECT nombre||' '||numero_cuenta  FROM cuentas_bancarias where id_cuenta = $cta_destino order by nombre, numero_cuenta" ; 
      } 
      else 
      { 
          $nm_comando = "SELECT nombre||' '||numero_cuenta  FROM cuentas_bancarias where id_cuenta = $cta_destino order by nombre, numero_cuenta" ; 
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
          $nm_comando = "SELECT nombre + ' ' + numero_cuenta  FROM cuentas_bancarias where id_cuenta = $tarjeta order by nombre, numero_cuenta" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
      { 
          $nm_comando = "SELECT concat(nombre,' ', numero_cuenta)  FROM cuentas_bancarias where id_cuenta = $tarjeta order by nombre, numero_cuenta" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
      { 
          $nm_comando = "SELECT nombre&' '&numero_cuenta  FROM cuentas_bancarias where id_cuenta = $tarjeta order by nombre, numero_cuenta" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
      { 
          $nm_comando = "SELECT nombre||' '||numero_cuenta  FROM cuentas_bancarias where id_cuenta = $tarjeta order by nombre, numero_cuenta" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nm_comando = "SELECT nombre + ' ' + numero_cuenta  FROM cuentas_bancarias where id_cuenta = $tarjeta order by nombre, numero_cuenta" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
      { 
          $nm_comando = "SELECT nombre||' '||numero_cuenta  FROM cuentas_bancarias where id_cuenta = $tarjeta order by nombre, numero_cuenta" ; 
      } 
      else 
      { 
          $nm_comando = "SELECT nombre||' '||numero_cuenta  FROM cuentas_bancarias where id_cuenta = $tarjeta order by nombre, numero_cuenta" ; 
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
   function lookup_estado(&$estado) 
   {
      $conteudo = "" ; 
      if ($estado == "1")
      { 
          $conteudo = "REGISTRADO";
      } 
      if ($estado == "0")
      { 
          $conteudo = "NO REGISTRADO";
      } 
      if (!empty($conteudo)) 
      { 
          $estado = $conteudo; 
      } 
   }  
}
?>
