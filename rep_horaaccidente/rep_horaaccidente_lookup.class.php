<?php
class rep_horaaccidente_lookup
{
//  
   function lookup_grupohorario(&$grupohorario) 
   {
      $conteudo = "" ; 
      if ($grupohorario == "1")
      { 
          $conteudo = "00:00 a 03:00";
      } 
      if ($grupohorario == "2")
      { 
          $conteudo = "03:00 a 06:00";
      } 
      if ($grupohorario == "3")
      { 
          $conteudo = "06:00 a 09:00";
      } 
      if ($grupohorario == "4")
      { 
          $conteudo = "09:00 a 12:00";
      } 
      if ($grupohorario == "5")
      { 
          $conteudo = "12:00 a 15:00";
      } 
      if ($grupohorario == "6")
      { 
          $conteudo = "15:00 a 18:00";
      } 
      if ($grupohorario == "7")
      { 
          $conteudo = "18:00 a 21:00";
      } 
      if ($grupohorario == "8")
      { 
          $conteudo = "21:00 a 24:00";
      } 
      if (!empty($conteudo)) 
      { 
          $grupohorario = $conteudo; 
      } 
   }  
//  
   function lookup_hora_grupohorario(&$grupohorario) 
   {
      $conteudo = "" ; 
      if ($grupohorario == "1")
      { 
          $conteudo = "00:00 a 03:00";
      } 
      if ($grupohorario == "2")
      { 
          $conteudo = "03:00 a 06:00";
      } 
      if ($grupohorario == "3")
      { 
          $conteudo = "06:00 a 09:00";
      } 
      if ($grupohorario == "4")
      { 
          $conteudo = "09:00 a 12:00";
      } 
      if ($grupohorario == "5")
      { 
          $conteudo = "12:00 a 15:00";
      } 
      if ($grupohorario == "6")
      { 
          $conteudo = "15:00 a 18:00";
      } 
      if ($grupohorario == "7")
      { 
          $conteudo = "18:00 a 21:00";
      } 
      if ($grupohorario == "8")
      { 
          $conteudo = "21:00 a 24:00";
      } 
      if (!empty($conteudo)) 
      { 
          $grupohorario = $conteudo; 
      } 
   }  
}
?>
