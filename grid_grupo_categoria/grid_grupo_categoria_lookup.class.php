<?php
class grid_grupo_categoria_lookup
{
//  
   function lookup_maneja_inventario(&$maneja_inventario) 
   {
      $conteudo = "" ; 
      if ($maneja_inventario == "1")
      { 
          $conteudo = "SI";
      } 
      if ($maneja_inventario == "0")
      { 
          $conteudo = "NO";
      } 
      if (!empty($conteudo)) 
      { 
          $maneja_inventario = $conteudo; 
      } 
   }  
}
?>
