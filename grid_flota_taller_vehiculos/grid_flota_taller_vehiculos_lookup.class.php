<?php
class grid_flota_taller_vehiculos_lookup
{
//  
   function lookup_tipo_equipo(&$tipo_equipo) 
   {
      $conteudo = "" ; 
      if ($tipo_equipo == "1")
      { 
          $conteudo = "PROPIO";
      } 
      if ($tipo_equipo == "2")
      { 
          $conteudo = "ADMINISTRADO";
      } 
      if ($tipo_equipo == "3")
      { 
          $conteudo = "PARTICULAR";
      } 
      if (!empty($conteudo)) 
      { 
          $tipo_equipo = $conteudo; 
      } 
   }  
//  
   function lookup_propietario(&$conteudo , $propietario) 
   {   
      static $save_conteudo = "" ; 
      static $save_conteudo1 = "" ; 
      $tst_cache = $propietario; 
      if ($tst_cache === $save_conteudo && $conteudo != "&nbsp;") 
      { 
          $conteudo = $save_conteudo1 ; 
          return ; 
      } 
      $save_conteudo = $tst_cache ; 
      if (trim($propietario) === "" || trim($propietario) == "&nbsp;")
      { 
          $conteudo = "&nbsp;";
          $save_conteudo  = ""; 
          $save_conteudo1 = ""; 
          return ; 
      } 
      $nm_comando = "select razon_social from clientes where id_cliente = $propietario order by razon_social" ; 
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
          $conteudo = "ABIERTA";
      } 
      if ($estado == "1")
      { 
          $conteudo = "CERRADA";
      } 
      if (!empty($conteudo)) 
      { 
          $estado = $conteudo; 
      } 
   }  
}
?>
