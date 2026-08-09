<?php
class grid_hotel_anticipo_chek_lookup
{
//  
   function lookup_id_formulario(&$id_formulario) 
   {
      $conteudo = "" ; 
      if ($id_formulario == "9")
      { 
          $conteudo = "CAJA";
      } 
      if ($id_formulario == "6")
      { 
          $conteudo = "BANCO";
      } 
      if (!empty($conteudo)) 
      { 
          $id_formulario = $conteudo; 
      } 
   }  
//  
   function lookup_medio_pago(&$conteudo , $medio_pago) 
   {   
      static $save_conteudo = "" ; 
      static $save_conteudo1 = "" ; 
      $tst_cache = $medio_pago; 
      if ($tst_cache === $save_conteudo && $conteudo != "&nbsp;") 
      { 
          $conteudo = $save_conteudo1 ; 
          return ; 
      } 
      $save_conteudo = $tst_cache ; 
      if (trim($medio_pago) === "" || trim($medio_pago) == "&nbsp;")
      { 
          $conteudo = "&nbsp;";
          $save_conteudo  = ""; 
          $save_conteudo1 = ""; 
          return ; 
      } 
      $nm_comando = "select nombre from medios_pago where id_medio = $medio_pago order by nombre" ; 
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
   function lookup_medio_opera(&$conteudo , $medio_opera) 
   {   
      static $save_conteudo = "" ; 
      static $save_conteudo1 = "" ; 
      $tst_cache = $medio_opera; 
      if ($tst_cache === $save_conteudo && $conteudo != "&nbsp;") 
      { 
          $conteudo = $save_conteudo1 ; 
          return ; 
      } 
      $save_conteudo = $tst_cache ; 
      if (trim($medio_opera) === "" || trim($medio_opera) == "&nbsp;")
      { 
          $conteudo = "&nbsp;";
          $save_conteudo  = ""; 
          $save_conteudo1 = ""; 
          return ; 
      } 
      $nm_comando = "select tarjeta from comision_bancos where id_comi = $medio_opera order by tarjeta" ; 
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
   function lookup_cta_bancaria(&$conteudo , $cta_bancaria) 
   {   
      static $save_conteudo = "" ; 
      static $save_conteudo1 = "" ; 
      $tst_cache = $cta_bancaria; 
      if ($tst_cache === $save_conteudo && $conteudo != "&nbsp;") 
      { 
          $conteudo = $save_conteudo1 ; 
          return ; 
      } 
      $save_conteudo = $tst_cache ; 
      if (trim($cta_bancaria) === "" || trim($cta_bancaria) == "&nbsp;" || trim($cta_bancaria) === "" || trim($cta_bancaria) == "&nbsp;" || trim($cta_bancaria) === "" || trim($cta_bancaria) == "&nbsp;" || trim($cta_bancaria) === "" || trim($cta_bancaria) == "&nbsp;" || trim($cta_bancaria) === "" || trim($cta_bancaria) == "&nbsp;" || trim($cta_bancaria) === "" || trim($cta_bancaria) == "&nbsp;" || trim($cta_bancaria) === "" || trim($cta_bancaria) == "&nbsp;" || trim($cta_bancaria) === "" || trim($cta_bancaria) == "&nbsp;" || trim($cta_bancaria) === "" || trim($cta_bancaria) == "&nbsp;")
      { 
          $conteudo = "&nbsp;";
          $save_conteudo  = ""; 
          $save_conteudo1 = ""; 
          return ; 
      } 
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nm_comando = "SELECT nombre + ' ' + numero_cuenta  FROM cuentas_bancarias where id_cuenta = $cta_bancaria order by nombre, numero_cuenta" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
      { 
          $nm_comando = "SELECT concat(nombre,' ', numero_cuenta)  FROM cuentas_bancarias where id_cuenta = $cta_bancaria order by nombre, numero_cuenta" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
      { 
          $nm_comando = "SELECT nombre&' '&numero_cuenta  FROM cuentas_bancarias where id_cuenta = $cta_bancaria order by nombre, numero_cuenta" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
      { 
          $nm_comando = "SELECT nombre||' '||numero_cuenta  FROM cuentas_bancarias where id_cuenta = $cta_bancaria order by nombre, numero_cuenta" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nm_comando = "SELECT nombre + ' ' + numero_cuenta  FROM cuentas_bancarias where id_cuenta = $cta_bancaria order by nombre, numero_cuenta" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
      { 
          $nm_comando = "SELECT nombre||' '||numero_cuenta  FROM cuentas_bancarias where id_cuenta = $cta_bancaria order by nombre, numero_cuenta" ; 
      } 
      else 
      { 
          $nm_comando = "SELECT nombre||' '||numero_cuenta  FROM cuentas_bancarias where id_cuenta = $cta_bancaria order by nombre, numero_cuenta" ; 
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
