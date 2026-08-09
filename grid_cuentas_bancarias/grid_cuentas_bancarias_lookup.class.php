<?php
class grid_cuentas_bancarias_lookup
{
//  
   function lookup_banco(&$conteudo , $banco) 
   {   
      static $save_conteudo = "" ; 
      static $save_conteudo1 = "" ; 
      $tst_cache = $banco; 
      if ($tst_cache === $save_conteudo && $conteudo != "&nbsp;") 
      { 
          $conteudo = $save_conteudo1 ; 
          return ; 
      } 
      $save_conteudo = $tst_cache ; 
      if (trim($banco) === "" || trim($banco) == "&nbsp;")
      { 
          $conteudo = "&nbsp;";
          $save_conteudo  = ""; 
          $save_conteudo1 = ""; 
          return ; 
      } 
      $nm_comando = "select razon_social from entidad_banco where id=$banco order by razon_social" ; 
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
   function lookup_tipo_cuenta(&$tipo_cuenta) 
   {
      $conteudo = "" ; 
      if ($tipo_cuenta == "1")
      { 
          $conteudo = "CTA AHORROS";
      } 
      if ($tipo_cuenta == "2")
      { 
          $conteudo = "CTA CRRTE";
      } 
      if ($tipo_cuenta == "3")
      { 
          $conteudo = "TARJETA DE CREDITO / FACTORING";
      } 
      if ($tipo_cuenta == "4")
      { 
          $conteudo = "CREDITO BANCARIO";
      } 
      if (!empty($conteudo)) 
      { 
          $tipo_cuenta = $conteudo; 
      } 
   }  
//  
   function lookup_activa(&$activa) 
   {
      $conteudo = "" ; 
      if ($activa == "0")
      { 
          $conteudo = "INACTIVO";
      } 
      if ($activa == "1")
      { 
          $conteudo = "ACTIVO";
      } 
      if (!empty($conteudo)) 
      { 
          $activa = $conteudo; 
      } 
   }  
//  
   function lookup_excenta(&$excenta) 
   {
      $conteudo = "" ; 
      if ($excenta == "0")
      { 
          $conteudo = "NO";
      } 
      if ($excenta == "1")
      { 
          $conteudo = "SI";
      } 
      if (!empty($conteudo)) 
      { 
          $excenta = $conteudo; 
      } 
   }  
}
?>
