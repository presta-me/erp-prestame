<?php
class indi_ili_lookup
{
//  
   function lookup_mes(&$mes) 
   {
      $conteudo = "" ; 
      if ($mes == "1")
      { 
          $conteudo = "Enero";
      } 
      if ($mes == "2")
      { 
          $conteudo = "Febrero";
      } 
      if ($mes == "3")
      { 
          $conteudo = "Marzo";
      } 
      if ($mes == "4")
      { 
          $conteudo = "Abril";
      } 
      if ($mes == "5")
      { 
          $conteudo = "Mayo";
      } 
      if ($mes == "6")
      { 
          $conteudo = "Junio";
      } 
      if ($mes == "7")
      { 
          $conteudo = "Julio";
      } 
      if ($mes == "8")
      { 
          $conteudo = "Agosto";
      } 
      if ($mes == "9")
      { 
          $conteudo = "Septiembre";
      } 
      if ($mes == "10")
      { 
          $conteudo = "Octubre";
      } 
      if ($mes == "11")
      { 
          $conteudo = "Noviembre";
      } 
      if ($mes == "12")
      { 
          $conteudo = "Diciembre";
      } 
      if (!empty($conteudo)) 
      { 
          $mes = $conteudo; 
      } 
   }  
}
?>
