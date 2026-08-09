<?php
class grid_flota_turnos_lookup
{
//  
   function lookup_tipo(&$tipo) 
   {
      $conteudo = "" ; 
      if ($tipo == "1")
      { 
          $conteudo = "Diurno";
      } 
      if ($tipo == "2")
      { 
          $conteudo = "Nocturno";
      } 
      if ($tipo == "3")
      { 
          $conteudo = "Otro";
      } 
      if (!empty($conteudo)) 
      { 
          $tipo = $conteudo; 
      } 
   }  
}
?>
