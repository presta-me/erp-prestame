<?php
class grid_pagos_x_lote_lookup
{
//  
   function lookup_cuenta_dest(&$conteudo , $cuenta_dest) 
   {   
      static $save_conteudo = "" ; 
      static $save_conteudo1 = "" ; 
      $tst_cache = $cuenta_dest; 
      if ($tst_cache === $save_conteudo && $conteudo != "&nbsp;") 
      { 
          $conteudo = $save_conteudo1 ; 
          return ; 
      } 
      $save_conteudo = $tst_cache ; 
      if (trim($cuenta_dest) === "" || trim($cuenta_dest) == "&nbsp;" || trim($cuenta_dest) === "" || trim($cuenta_dest) == "&nbsp;" || trim($cuenta_dest) === "" || trim($cuenta_dest) == "&nbsp;" || trim($cuenta_dest) === "" || trim($cuenta_dest) == "&nbsp;" || trim($cuenta_dest) === "" || trim($cuenta_dest) == "&nbsp;" || trim($cuenta_dest) === "" || trim($cuenta_dest) == "&nbsp;" || trim($cuenta_dest) === "" || trim($cuenta_dest) == "&nbsp;" || trim($cuenta_dest) === "" || trim($cuenta_dest) == "&nbsp;" || trim($cuenta_dest) === "" || trim($cuenta_dest) == "&nbsp;")
      { 
          $conteudo = "&nbsp;";
          $save_conteudo  = ""; 
          $save_conteudo1 = ""; 
          return ; 
      } 
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nm_comando = "SELECT numero_cuenta + ' - ' + cb.nombre_banco  FROM cuentas_banc_provee as cbp, codigos_bancos as cb where cbp.id_banco = cb.id AND cbp.id_cuenta = $cuenta_dest" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
      { 
          $nm_comando = "SELECT concat(numero_cuenta, ' - ', cb.nombre_banco)  FROM cuentas_banc_provee as cbp, codigos_bancos as cb where cbp.id_banco = cb.id AND cbp.id_cuenta = $cuenta_dest" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
      { 
          $nm_comando = "SELECT numero_cuenta&' - '&cb.nombre_banco  FROM cuentas_banc_provee as cbp, codigos_bancos as cb where cbp.id_banco = cb.id AND cbp.id_cuenta = $cuenta_dest" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
      { 
          $nm_comando = "SELECT numero_cuenta||' - '||cb.nombre_banco  FROM cuentas_banc_provee as cbp, codigos_bancos as cb where cbp.id_banco = cb.id AND cbp.id_cuenta = $cuenta_dest" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nm_comando = "SELECT numero_cuenta + ' - ' + cb.nombre_banco  FROM cuentas_banc_provee as cbp, codigos_bancos as cb where cbp.id_banco = cb.id AND cbp.id_cuenta = $cuenta_dest" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
      { 
          $nm_comando = "SELECT numero_cuenta||' - '||cb.nombre_banco  FROM cuentas_banc_provee as cbp, codigos_bancos as cb where cbp.id_banco = cb.id AND cbp.id_cuenta = $cuenta_dest" ; 
      } 
      else 
      { 
          $nm_comando = "SELECT numero_cuenta||' - '||cb.nombre_banco  FROM cuentas_banc_provee as cbp, codigos_bancos as cb where cbp.id_banco = cb.id AND cbp.id_cuenta = $cuenta_dest" ; 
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
   function lookup_proveedor(&$conteudo , $proveedor) 
   {   
      static $save_conteudo = "" ; 
      static $save_conteudo1 = "" ; 
      $tst_cache = $proveedor; 
      if ($tst_cache === $save_conteudo && $conteudo != "&nbsp;") 
      { 
          $conteudo = $save_conteudo1 ; 
          return ; 
      } 
      $save_conteudo = $tst_cache ; 
      if (trim($proveedor) === "" || trim($proveedor) == "&nbsp;")
      { 
          $conteudo = "&nbsp;";
          $save_conteudo  = ""; 
          $save_conteudo1 = ""; 
          return ; 
      } 
      $nm_comando = "select razon_social from proveedores where idproveedores = $proveedor order by razon_social" ; 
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
   function lookup_proveedor_proveedor(&$conteudo , $proveedor) 
   {   
      static $save_conteudo = "" ; 
      static $save_conteudo1 = "" ; 
      $tst_cache = $proveedor; 
      if ($tst_cache === $save_conteudo && $conteudo != "&nbsp;") 
      { 
          $conteudo = $save_conteudo1 ; 
          return ; 
      } 
      $save_conteudo = $tst_cache ; 
      if (trim($proveedor) === "" || trim($proveedor) == "&nbsp;" || trim($proveedor) === "" || trim($proveedor) == "&nbsp;" || trim($proveedor) === "" || trim($proveedor) == "&nbsp;" || trim($proveedor) === "" || trim($proveedor) == "&nbsp;" || trim($proveedor) === "" || trim($proveedor) == "&nbsp;" || trim($proveedor) === "" || trim($proveedor) == "&nbsp;" || trim($proveedor) === "" || trim($proveedor) == "&nbsp;" || trim($proveedor) === "" || trim($proveedor) == "&nbsp;" || trim($proveedor) === "" || trim($proveedor) == "&nbsp;")
      { 
          $conteudo = "&nbsp;";
          $save_conteudo  = ""; 
          $save_conteudo1 = ""; 
          return ; 
      } 
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nm_comando = "SELECT identificacion + ' ' + razon_social  FROM proveedores where idproveedores = $proveedor order by identificacion, ' ', razon_social" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
      { 
          $nm_comando = "SELECT concat(identificacion, ' ', razon_social)  FROM proveedores where idproveedores = $proveedor order by identificacion, ' ', razon_social" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
      { 
          $nm_comando = "SELECT identificacion&' '&razon_social  FROM proveedores where idproveedores = $proveedor order by identificacion, ' ', razon_social" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
      { 
          $nm_comando = "SELECT identificacion||' '||razon_social  FROM proveedores where idproveedores = $proveedor order by identificacion, ' ', razon_social" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nm_comando = "SELECT identificacion + ' ' + razon_social  FROM proveedores where idproveedores = $proveedor order by identificacion, ' ', razon_social" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
      { 
          $nm_comando = "SELECT identificacion||' '||razon_social  FROM proveedores where idproveedores = $proveedor order by identificacion, ' ', razon_social" ; 
      } 
      else 
      { 
          $nm_comando = "SELECT identificacion||' '||razon_social  FROM proveedores where idproveedores = $proveedor order by identificacion, ' ', razon_social" ; 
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
