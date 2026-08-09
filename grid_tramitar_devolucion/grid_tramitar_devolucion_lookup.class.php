<?php
class grid_tramitar_devolucion_lookup
{
//  
   function lookup_end(&$end) 
   {
      $conteudo = "" ; 
      if ($end == "0")
      { 
          $conteudo = "NO VERIFICADO";
      } 
      if ($end == "1")
      { 
          $conteudo = "VERIFICADO";
      } 
      if (!empty($conteudo)) 
      { 
          $end = $conteudo; 
      } 
   }  
}
?>
