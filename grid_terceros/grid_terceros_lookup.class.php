<?php
class grid_terceros_lookup
{
//  
   function lookup_tipo(&$tipo) 
   {
      $conteudo = "" ; 
      if ($tipo == "1")
      { 
          $conteudo = "CLIENTE";
      } 
      if ($tipo == "2")
      { 
          $conteudo = "PROVEEDOR";
      } 
      if ($tipo == "3")
      { 
          $conteudo = "EMPLEADO";
      } 
      if (!empty($conteudo)) 
      { 
          $tipo = $conteudo; 
      } 
   }  
}
?>
