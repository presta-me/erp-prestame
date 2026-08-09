<?php
class grid_mov_proveedor_lookup
{
//  
   function lookup_tipo(&$conteudo , $tipo) 
   {   
      static $save_conteudo = "" ; 
      static $save_conteudo1 = "" ; 
      $tst_cache = $tipo; 
      if ($tst_cache === $save_conteudo && $conteudo != "&nbsp;") 
      { 
          $conteudo = $save_conteudo1 ; 
          return ; 
      } 
      $save_conteudo = $tst_cache ; 
      if (trim($tipo) === "" || trim($tipo) == "&nbsp;")
      { 
          $conteudo = "&nbsp;";
          $save_conteudo  = ""; 
          $save_conteudo1 = ""; 
          return ; 
      } 
      $nm_comando = "select nombre from movimientos_inventario where id_mov = $tipo order by nombre" ; 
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
   function lookup_provee(&$conteudo , $provee) 
   {   
      static $save_conteudo = "" ; 
      static $save_conteudo1 = "" ; 
      $tst_cache = $provee; 
      if ($tst_cache === $save_conteudo && $conteudo != "&nbsp;") 
      { 
          $conteudo = $save_conteudo1 ; 
          return ; 
      } 
      $save_conteudo = $tst_cache ; 
      if (trim($provee) === "" || trim($provee) == "&nbsp;" || trim($provee) === "" || trim($provee) == "&nbsp;" || trim($provee) === "" || trim($provee) == "&nbsp;" || trim($provee) === "" || trim($provee) == "&nbsp;" || trim($provee) === "" || trim($provee) == "&nbsp;" || trim($provee) === "" || trim($provee) == "&nbsp;" || trim($provee) === "" || trim($provee) == "&nbsp;" || trim($provee) === "" || trim($provee) == "&nbsp;" || trim($provee) === "" || trim($provee) == "&nbsp;")
      { 
          $conteudo = "&nbsp;";
          $save_conteudo  = ""; 
          $save_conteudo1 = ""; 
          return ; 
      } 
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nm_comando = "SELECT razon_social + ' ' + identificacion + ' - ' + digito_verifica  FROM proveedores where idproveedores = $provee order by razon_social, identificacion, digito_verifica" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
      { 
          $nm_comando = "SELECT concat(razon_social,' ', identificacion,' - ',digito_verifica)  FROM proveedores where idproveedores = $provee order by razon_social, identificacion, digito_verifica" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
      { 
          $nm_comando = "SELECT razon_social&' '&identificacion&' - '&digito_verifica  FROM proveedores where idproveedores = $provee order by razon_social, identificacion, digito_verifica" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
      { 
          $nm_comando = "SELECT razon_social||' '||identificacion||' - '||digito_verifica  FROM proveedores where idproveedores = $provee order by razon_social, identificacion, digito_verifica" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nm_comando = "SELECT razon_social + ' ' + identificacion + ' - ' + digito_verifica  FROM proveedores where idproveedores = $provee order by razon_social, identificacion, digito_verifica" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
      { 
          $nm_comando = "SELECT razon_social||' '||identificacion||' - '||digito_verifica  FROM proveedores where idproveedores = $provee order by razon_social, identificacion, digito_verifica" ; 
      } 
      else 
      { 
          $nm_comando = "SELECT razon_social||' '||identificacion||' - '||digito_verifica  FROM proveedores where idproveedores = $provee order by razon_social, identificacion, digito_verifica" ; 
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
   function lookup_Proveedor_provee(&$conteudo , $provee) 
   {   
      static $save_conteudo = "" ; 
      static $save_conteudo1 = "" ; 
      $tst_cache = $provee; 
      if ($tst_cache === $save_conteudo && $conteudo != "&nbsp;") 
      { 
          $conteudo = $save_conteudo1 ; 
          return ; 
      } 
      $save_conteudo = $tst_cache ; 
      if (trim($provee) === "" || trim($provee) == "&nbsp;" || trim($provee) === "" || trim($provee) == "&nbsp;" || trim($provee) === "" || trim($provee) == "&nbsp;" || trim($provee) === "" || trim($provee) == "&nbsp;" || trim($provee) === "" || trim($provee) == "&nbsp;" || trim($provee) === "" || trim($provee) == "&nbsp;" || trim($provee) === "" || trim($provee) == "&nbsp;" || trim($provee) === "" || trim($provee) == "&nbsp;" || trim($provee) === "" || trim($provee) == "&nbsp;")
      { 
          $conteudo = "&nbsp;";
          $save_conteudo  = ""; 
          $save_conteudo1 = ""; 
          return ; 
      } 
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nm_comando = "k.digito_verifica + '' as sc_alias_0 FROM proveedores as k where k.idproveedores = $provee" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
      { 
          $nm_comando = "SELECT k.razon_social, ' ', k.identificacion, ' - ', COALESCE(k.digito_verifica,'') as sc_alias_0 FROM proveedores as k where k.idproveedores = $provee" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
      { 
          $nm_comando = "k.digito_verifica&'' as sc_alias_0 FROM proveedores as k where k.idproveedores = $provee" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
      { 
          $nm_comando = "k.digito_verifica||'' as sc_alias_0 FROM proveedores as k where k.idproveedores = $provee" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nm_comando = "k.digito_verifica + '' as sc_alias_0 FROM proveedores as k where k.idproveedores = $provee" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
      { 
          $nm_comando = "k.digito_verifica||'' as sc_alias_0 FROM proveedores as k where k.idproveedores = $provee" ; 
      } 
      else 
      { 
          $nm_comando = "k.digito_verifica||'' as sc_alias_0 FROM proveedores as k where k.idproveedores = $provee" ; 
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
