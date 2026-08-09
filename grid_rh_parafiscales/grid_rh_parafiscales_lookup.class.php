<?php
class grid_rh_parafiscales_lookup
{
//  
   function lookup_hora_tipo(&$hora_tipo) 
   {
      $conteudo = "" ; 
      if ($hora_tipo == "1")
      { 
          $conteudo = "HORA EXTRA";
      } 
      if ($hora_tipo == "2")
      { 
          $conteudo = "HORA ORDINARIA";
      } 
      if (!empty($conteudo)) 
      { 
          $hora_tipo = $conteudo; 
      } 
   }  
}
?>
