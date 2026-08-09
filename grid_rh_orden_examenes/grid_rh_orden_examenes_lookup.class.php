<?php
class grid_rh_orden_examenes_lookup
{
//  
   function lookup_p_ips(&$conteudo , $p_ips) 
   {   
      static $save_conteudo = "" ; 
      static $save_conteudo1 = "" ; 
      $tst_cache = $p_ips; 
      if ($tst_cache === $save_conteudo && $conteudo != "&nbsp;") 
      { 
          $conteudo = $save_conteudo1 ; 
          return ; 
      } 
      $save_conteudo = $tst_cache ; 
      if (trim($p_ips) === "" || trim($p_ips) == "&nbsp;" || trim($p_ips) === "" || trim($p_ips) == "&nbsp;" || trim($p_ips) === "" || trim($p_ips) == "&nbsp;" || trim($p_ips) === "" || trim($p_ips) == "&nbsp;" || trim($p_ips) === "" || trim($p_ips) == "&nbsp;" || trim($p_ips) === "" || trim($p_ips) == "&nbsp;" || trim($p_ips) === "" || trim($p_ips) == "&nbsp;" || trim($p_ips) === "" || trim($p_ips) == "&nbsp;" || trim($p_ips) === "" || trim($p_ips) == "&nbsp;")
      { 
          $conteudo = "&nbsp;";
          $save_conteudo  = ""; 
          $save_conteudo1 = ""; 
          return ; 
      } 
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nm_comando = "SELECT tipoidentificacion + '  ' + razon_social  FROM proveedores where idproveedores = $p_ips order by tipoidentificacion, razon_social" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
      { 
          $nm_comando = "SELECT concat(tipoidentificacion,'  ',razon_social)  FROM proveedores where idproveedores = $p_ips order by tipoidentificacion, razon_social" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
      { 
          $nm_comando = "SELECT tipoidentificacion&'  '&razon_social  FROM proveedores where idproveedores = $p_ips order by tipoidentificacion, razon_social" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
      { 
          $nm_comando = "SELECT tipoidentificacion||'  '||razon_social  FROM proveedores where idproveedores = $p_ips order by tipoidentificacion, razon_social" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nm_comando = "SELECT convert(char,tipoidentificacion) + '  ' + razon_social  FROM proveedores where idproveedores = $p_ips order by tipoidentificacion, razon_social" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
      { 
          $nm_comando = "SELECT char(tipoidentificacion)||'  '||razon_social  FROM proveedores where idproveedores = $p_ips order by tipoidentificacion, razon_social" ; 
      } 
      else 
      { 
          $nm_comando = "SELECT tipoidentificacion||'  '||razon_social  FROM proveedores where idproveedores = $p_ips order by tipoidentificacion, razon_social" ; 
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
   function lookup_p_departamento(&$conteudo , $p_departamento) 
   {   
      static $save_conteudo = "" ; 
      static $save_conteudo1 = "" ; 
      $tst_cache = $p_departamento; 
      if ($tst_cache === $save_conteudo && $conteudo != "&nbsp;") 
      { 
          $conteudo = $save_conteudo1 ; 
          return ; 
      } 
      $save_conteudo = $tst_cache ; 
      if (trim($p_departamento) === "" || trim($p_departamento) == "&nbsp;")
      { 
          $conteudo = "&nbsp;";
          $save_conteudo  = ""; 
          $save_conteudo1 = ""; 
          return ; 
      } 
      $nm_comando = "select nombre from departamento where iddepartamento = $p_departamento order by nombre" ; 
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
   function lookup_p_municipio(&$conteudo , $p_municipio) 
   {   
      static $save_conteudo = "" ; 
      static $save_conteudo1 = "" ; 
      $tst_cache = $p_municipio; 
      if ($tst_cache === $save_conteudo && $conteudo != "&nbsp;") 
      { 
          $conteudo = $save_conteudo1 ; 
          return ; 
      } 
      $save_conteudo = $tst_cache ; 
      if (trim($p_municipio) === "" || trim($p_municipio) == "&nbsp;")
      { 
          $conteudo = "&nbsp;";
          $save_conteudo  = ""; 
          $save_conteudo1 = ""; 
          return ; 
      } 
      $nm_comando = "select nombremunicipio from municipio where idmunicipios = $p_municipio order by nombremunicipio" ; 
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
   function lookup_p_estado(&$p_estado) 
   {
      $conteudo = "" ; 
      if ($p_estado == "0")
      { 
          $conteudo = "SIN REGISTRAR";
      } 
      if ($p_estado == "1")
      { 
          $conteudo = "REGISTRADO";
      } 
      if (!empty($conteudo)) 
      { 
          $p_estado = $conteudo; 
      } 
   }  
}
?>
