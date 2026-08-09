<?php
class grid_inventario_inicial_temporales_maestro_lookup
{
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
          $conteudo = "FINALIZADA";
      } 
      if (!empty($conteudo)) 
      { 
          $estado = $conteudo; 
      } 
   }  
}
?>
