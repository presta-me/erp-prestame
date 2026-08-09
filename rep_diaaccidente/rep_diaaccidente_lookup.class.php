<?php
class rep_diaaccidente_lookup
{
//  
   function lookup_diasem(&$diasem) 
   {
      $conteudo = "" ; 
      if ($diasem == "1")
      { 
          $conteudo = "Domingo";
      } 
      if ($diasem == "2")
      { 
          $conteudo = "Lunes";
      } 
      if ($diasem == "3")
      { 
          $conteudo = "Martes";
      } 
      if ($diasem == "4")
      { 
          $conteudo = "Miercoles";
      } 
      if ($diasem == "5")
      { 
          $conteudo = "Jueves";
      } 
      if ($diasem == "6")
      { 
          $conteudo = "Viernes";
      } 
      if ($diasem == "7")
      { 
          $conteudo = "Sabado";
      } 
      if (!empty($conteudo)) 
      { 
          $diasem = $conteudo; 
      } 
   }  
//  
   function lookup_diasemana_diasem(&$diasem) 
   {
      $conteudo = "" ; 
      if ($diasem == "1")
      { 
          $conteudo = "Domingo";
      } 
      if ($diasem == "2")
      { 
          $conteudo = "Lunes";
      } 
      if ($diasem == "3")
      { 
          $conteudo = "Martes";
      } 
      if ($diasem == "4")
      { 
          $conteudo = "Miercoles";
      } 
      if ($diasem == "5")
      { 
          $conteudo = "Jueves";
      } 
      if ($diasem == "6")
      { 
          $conteudo = "Viernes";
      } 
      if ($diasem == "7")
      { 
          $conteudo = "Sabado";
      } 
      if (!empty($conteudo)) 
      { 
          $diasem = $conteudo; 
      } 
   }  
}
?>
