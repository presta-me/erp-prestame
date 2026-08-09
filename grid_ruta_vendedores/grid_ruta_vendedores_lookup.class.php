<?php
class grid_ruta_vendedores_lookup
{
//  
   function lookup_dia_semana(&$dia_semana) 
   {
      $conteudo = "" ; 
      if ($dia_semana == "1")
      { 
          $conteudo = "LUNES";
      } 
      if ($dia_semana == "2")
      { 
          $conteudo = "MARTES";
      } 
      if ($dia_semana == "3")
      { 
          $conteudo = "MIERCOLES";
      } 
      if ($dia_semana == "4")
      { 
          $conteudo = "JUEVES";
      } 
      if ($dia_semana == "5")
      { 
          $conteudo = "VIERNES";
      } 
      if ($dia_semana == "6")
      { 
          $conteudo = "SABADO";
      } 
      if ($dia_semana == "0")
      { 
          $conteudo = "DOMINGO";
      } 
      if ($dia_semana == "7")
      { 
          $conteudo = "TODOS LOS DIAS";
      } 
      if (!empty($conteudo)) 
      { 
          $dia_semana = $conteudo; 
      } 
   }  
//  
   function lookup_vendedor(&$conteudo , $vendedor) 
   {   
      static $save_conteudo = "" ; 
      static $save_conteudo1 = "" ; 
      $tst_cache = $vendedor; 
      if ($tst_cache === $save_conteudo && $conteudo != "&nbsp;") 
      { 
          $conteudo = $save_conteudo1 ; 
          return ; 
      } 
      $save_conteudo = $tst_cache ; 
      if (trim($vendedor) === "" || trim($vendedor) == "&nbsp;")
      { 
          $conteudo = "&nbsp;";
          $save_conteudo  = ""; 
          $save_conteudo1 = ""; 
          return ; 
      } 
      $nm_comando = "select login from sec_users where login = '$vendedor' order by login" ; 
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
      if ($estado == "0")
      { 
          $conteudo = "DESACTIVADA";
      } 
      if ($estado == "1")
      { 
          $conteudo = "ACTIVA";
      } 
      if (!empty($conteudo)) 
      { 
          $estado = $conteudo; 
      } 
   }  
}
?>
