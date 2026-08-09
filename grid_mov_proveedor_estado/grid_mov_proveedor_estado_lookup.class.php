<?php
class grid_mov_proveedor_estado_lookup
{
//  
   function lookup_proveedorid(&$conteudo , $proveedorid) 
   {   
      static $save_conteudo = "" ; 
      static $save_conteudo1 = "" ; 
      $tst_cache = $proveedorid; 
      if ($tst_cache === $save_conteudo && $conteudo != "&nbsp;") 
      { 
          $conteudo = $save_conteudo1 ; 
          return ; 
      } 
      $save_conteudo = $tst_cache ; 
      if (trim($proveedorid) === "" || trim($proveedorid) == "&nbsp;" || trim($proveedorid) === "" || trim($proveedorid) == "&nbsp;" || trim($proveedorid) === "" || trim($proveedorid) == "&nbsp;" || trim($proveedorid) === "" || trim($proveedorid) == "&nbsp;" || trim($proveedorid) === "" || trim($proveedorid) == "&nbsp;" || trim($proveedorid) === "" || trim($proveedorid) == "&nbsp;" || trim($proveedorid) === "" || trim($proveedorid) == "&nbsp;" || trim($proveedorid) === "" || trim($proveedorid) == "&nbsp;" || trim($proveedorid) === "" || trim($proveedorid) == "&nbsp;")
      { 
          $conteudo = "&nbsp;";
          $save_conteudo  = ""; 
          $save_conteudo1 = ""; 
          return ; 
      } 
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nm_comando = "SELECT identificacion + ' ' + razon_social  FROM proveedores where idproveedores = '$proveedorid' order by identificacion, razon_social" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
      { 
          $nm_comando = "SELECT concat(identificacion,' ', razon_social)  FROM proveedores where idproveedores = '$proveedorid' order by identificacion, razon_social" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
      { 
          $nm_comando = "SELECT identificacion&' '&razon_social  FROM proveedores where idproveedores = '$proveedorid' order by identificacion, razon_social" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
      { 
          $nm_comando = "SELECT identificacion||' '||razon_social  FROM proveedores where idproveedores = '$proveedorid' order by identificacion, razon_social" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nm_comando = "SELECT identificacion + ' ' + razon_social  FROM proveedores where idproveedores = '$proveedorid' order by identificacion, razon_social" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
      { 
          $nm_comando = "SELECT identificacion||' '||razon_social  FROM proveedores where idproveedores = '$proveedorid' order by identificacion, razon_social" ; 
      } 
      else 
      { 
          $nm_comando = "SELECT identificacion||' '||razon_social  FROM proveedores where idproveedores = '$proveedorid' order by identificacion, razon_social" ; 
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
   function lookup_Proveedor_proveedorid(&$conteudo , $proveedorid) 
   {   
      static $save_conteudo = "" ; 
      static $save_conteudo1 = "" ; 
      $tst_cache = $proveedorid; 
      if ($tst_cache === $save_conteudo && $conteudo != "&nbsp;") 
      { 
          $conteudo = $save_conteudo1 ; 
          return ; 
      } 
      $save_conteudo = $tst_cache ; 
      if (trim($proveedorid) === "" || trim($proveedorid) == "&nbsp;" || trim($proveedorid) === "" || trim($proveedorid) == "&nbsp;" || trim($proveedorid) === "" || trim($proveedorid) == "&nbsp;" || trim($proveedorid) === "" || trim($proveedorid) == "&nbsp;" || trim($proveedorid) === "" || trim($proveedorid) == "&nbsp;" || trim($proveedorid) === "" || trim($proveedorid) == "&nbsp;" || trim($proveedorid) === "" || trim($proveedorid) == "&nbsp;" || trim($proveedorid) === "" || trim($proveedorid) == "&nbsp;" || trim($proveedorid) === "" || trim($proveedorid) == "&nbsp;")
      { 
          $conteudo = "&nbsp;";
          $save_conteudo  = ""; 
          $save_conteudo1 = ""; 
          return ; 
      } 
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nm_comando = "k.digito_verifica + '' as sc_alias_0 FROM proveedores as k where k.idproveedores = $proveedorid" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
      { 
          $nm_comando = "SELECT k.razon_social, ' ', k.identificacion, ' - ', COALESCE(k.digito_verifica,'') as sc_alias_0 FROM proveedores as k where k.idproveedores = $proveedorid" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
      { 
          $nm_comando = "k.digito_verifica&'' as sc_alias_0 FROM proveedores as k where k.idproveedores = $proveedorid" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
      { 
          $nm_comando = "k.digito_verifica||'' as sc_alias_0 FROM proveedores as k where k.idproveedores = $proveedorid" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nm_comando = "k.digito_verifica + '' as sc_alias_0 FROM proveedores as k where k.idproveedores = $proveedorid" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
      { 
          $nm_comando = "k.digito_verifica||'' as sc_alias_0 FROM proveedores as k where k.idproveedores = $proveedorid" ; 
      } 
      else 
      { 
          $nm_comando = "k.digito_verifica||'' as sc_alias_0 FROM proveedores as k where k.idproveedores = $proveedorid" ; 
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
