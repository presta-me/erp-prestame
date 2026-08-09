<?php
class grid_autoevaluacion_1111_lookup
{
//  
   function lookup_estado(&$estado) 
   {
      $conteudo = "" ; 
      if ($estado == "1")
      { 
          $conteudo = "Abierta";
      } 
      if ($estado == "0")
      { 
          $conteudo = "Finalizada";
      } 
      if (!empty($conteudo)) 
      { 
          $estado = $conteudo; 
      } 
   }  
}
?>
