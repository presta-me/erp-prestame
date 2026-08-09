<?php
class grid_caja_ptv_lookup
{
//  
   function lookup_state(&$state) 
   {
      $conteudo = "" ; 
      if ($state == "1")
      { 
          $conteudo = "ABIERTA";
      } 
      if ($state == "0")
      { 
          $conteudo = "CERRADA";
      } 
      if (!empty($conteudo)) 
      { 
          $state = $conteudo; 
      } 
   }  
//  
   function lookup_estado(&$estado) 
   {
      $conteudo = "" ; 
      if ($estado == "1")
      { 
          $conteudo = "SI";
      } 
      if ($estado == "0")
      { 
          $conteudo = "NO";
      } 
      if (!empty($conteudo)) 
      { 
          $estado = $conteudo; 
      } 
   }  
}
?>
