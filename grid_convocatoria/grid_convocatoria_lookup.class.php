<?php
class grid_convocatoria_lookup
{
//  
   function lookup_estado(&$estado) 
   {
      $conteudo = "" ; 
      if ($estado == "1")
      { 
          $conteudo = "ABIERTO";
      } 
      if ($estado == "0")
      { 
          $conteudo = "CERRADO";
      } 
      if (!empty($conteudo)) 
      { 
          $estado = $conteudo; 
      } 
   }  
}
?>
