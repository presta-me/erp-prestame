<?php
class grid_doc_vigentes_1_lookup
{
//  
   function lookup_estado(&$estado) 
   {
      $conteudo = "" ; 
      if ($estado == "1")
      { 
          $conteudo = "ELABORADO";
      } 
      if ($estado == "2")
      { 
          $conteudo = "REVISADO";
      } 
      if ($estado == "3")
      { 
          $conteudo = "APROBADO";
      } 
      if (!empty($conteudo)) 
      { 
          $estado = $conteudo; 
      } 
   }  
}
?>
