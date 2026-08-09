<?php
class grid_rh_pagos_liquidados_lookup
{
//  
   function lookup_empresa(&$conteudo , $empresa) 
   {   
      static $save_conteudo = "" ; 
      static $save_conteudo1 = "" ; 
      $tst_cache = $empresa; 
      if ($tst_cache === $save_conteudo && $conteudo != "&nbsp;") 
      { 
          $conteudo = $save_conteudo1 ; 
          return ; 
      } 
      $save_conteudo = $tst_cache ; 
      if (trim($empresa) === "" || trim($empresa) == "&nbsp;")
      { 
          $conteudo = "Todos"; 
          $save_conteudo  = ""; 
          $save_conteudo1 = ""; 
          return ; 
      } 
      $nm_comando = "select nomcomercial from empresa where codigoempresa = $empresa order by nomcomercial" ; 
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
      if ($conteudo == "")  
      { 
          $conteudo = "Todos"; 
          $save_conteudo1 = $conteudo ; 
      } 
   }  
//  
   function lookup_empleados(&$conteudo , $empleados) 
   {   
      static $save_conteudo = "" ; 
      static $save_conteudo1 = "" ; 
      $tst_cache = $empleados; 
      if ($tst_cache === $save_conteudo && $conteudo != "&nbsp;") 
      { 
          $conteudo = $save_conteudo1 ; 
          return ; 
      } 
      $save_conteudo = $tst_cache ; 
      if (trim($empleados) === "" || trim($empleados) == "&nbsp;")
      { 
          $conteudo = "Todos"; 
          $save_conteudo  = ""; 
          $save_conteudo1 = ""; 
          return ; 
      } 
      $nm_comando = "select group_concat(primer_apellido,' ', segundo_apellido,' ', primer_nombre,' ', segundo_nombre SEPARATOR ',') from empleados where id_t IN ( $empleados ) order by primer_nombre, segundo_nombre, primer_apellido" ; 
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
      if ($conteudo == "")  
      { 
          $conteudo = "Todos"; 
          $save_conteudo1 = $conteudo ; 
      } 
   }  
//  
   function lookup_tiponom(&$tiponom) 
   {
      $conteudo = "" ; 
      if ($tiponom == "1")
      { 
          $conteudo = "Quincenal";
      } 
      if ($tiponom == "2")
      { 
          $conteudo = "Mensual";
      } 
      if (!empty($conteudo)) 
      { 
          $tiponom = $conteudo; 
      } 
   }  
//  
   function lookup_pagar(&$pagar) 
   {
      $conteudo = "" ; 
      if ($pagar == "1")
      { 
          $conteudo = "Nomina";
      } 
      if ($pagar == "2")
      { 
          $conteudo = "Primas";
      } 
      if ($pagar == "3")
      { 
          $conteudo = "Cesantias";
      } 
      if ($pagar == "4")
      { 
          $conteudo = "Nomina + Primas";
      } 
      if ($pagar == "5")
      { 
          $conteudo = "INT. Sobre Cesantias";
      } 
      if ($pagar == "6")
      { 
          $conteudo = "Nomina + Int. Cesantias";
      } 
      if ($pagar == "7")
      { 
          $conteudo = "Liq. Laboral";
      } 
      if (!empty($conteudo)) 
      { 
          $pagar = $conteudo; 
      } 
   }  
}
?>
