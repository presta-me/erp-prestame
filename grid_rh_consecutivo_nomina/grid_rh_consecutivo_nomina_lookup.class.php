<?php
class grid_rh_consecutivo_nomina_lookup
{
//  
   function lookup_movimiento(&$movimiento) 
   {
      $conteudo = "" ; 
      if ($movimiento == "1")
      { 
          $conteudo = "NOMINA INDIVIDUAL";
      } 
      if ($movimiento == "2")
      { 
          $conteudo = "NOTA DE REEMPLAZO";
      } 
      if ($movimiento == "3")
      { 
          $conteudo = "NOTA ELIMINACION";
      } 
      if (!empty($conteudo)) 
      { 
          $movimiento = $conteudo; 
      } 
   }  
}
?>
