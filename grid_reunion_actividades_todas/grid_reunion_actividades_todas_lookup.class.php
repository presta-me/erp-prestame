<?php
class grid_reunion_actividades_todas_lookup
{
//  
   function lookup_estado(&$estado) 
   {
      $conteudo = "" ; 
      if ($estado == "1")
      { 
          $conteudo = "SIN EMPEZAR";
      } 
      if ($estado == "2")
      { 
          $conteudo = "EN PROGRESO";
      } 
      if ($estado == "3")
      { 
          $conteudo = "FINALIZADA";
      } 
      if (!empty($conteudo)) 
      { 
          $estado = $conteudo; 
      } 
   }  
}
?>
