<?php
class gs_grid_resumen_atenciones_hija_lookup
{
//  
   function lookup_estado(&$estado) 
   {
      $conteudo = "" ; 
      if ($estado == "0")
      { 
          $conteudo = "Abierta";
      } 
      if ($estado == "1")
      { 
          $conteudo = "Cerrada";
      } 
      if (!empty($conteudo)) 
      { 
          $estado = $conteudo; 
      } 
   }  
}
?>
