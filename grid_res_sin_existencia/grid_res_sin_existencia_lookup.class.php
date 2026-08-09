<?php
class grid_res_sin_existencia_lookup
{
//  
   function lookup_estado(&$estado) 
   {
      $conteudo = "" ; 
      if ($estado == "0")
      { 
          $conteudo = "SIN AJUSTAR";
      } 
      if ($estado == "1")
      { 
          $conteudo = "AJUSTADO";
      } 
      if (!empty($conteudo)) 
      { 
          $estado = $conteudo; 
      } 
   }  
}
?>
