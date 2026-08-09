<?php
class grid_evaluacion_inicial_1072_lookup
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
