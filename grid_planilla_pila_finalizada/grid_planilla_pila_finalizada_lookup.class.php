<?php
class grid_planilla_pila_finalizada_lookup
{
//  
   function lookup_mes(&$mes) 
   {
      $conteudo = "" ; 
      if ($mes == "01")
      { 
          $conteudo = "ENE";
      } 
      if ($mes == "02")
      { 
          $conteudo = "FEB";
      } 
      if ($mes == "03")
      { 
          $conteudo = "MAR";
      } 
      if ($mes == "04")
      { 
          $conteudo = "ABR";
      } 
      if ($mes == "05")
      { 
          $conteudo = "MAY";
      } 
      if ($mes == "06")
      { 
          $conteudo = "JUN";
      } 
      if ($mes == "07")
      { 
          $conteudo = "JUL";
      } 
      if ($mes == "08")
      { 
          $conteudo = "AGO";
      } 
      if ($mes == "09")
      { 
          $conteudo = "SEP";
      } 
      if ($mes == "10")
      { 
          $conteudo = "OCT";
      } 
      if ($mes == "11")
      { 
          $conteudo = "NOV";
      } 
      if ($mes == "12")
      { 
          $conteudo = "DIC";
      } 
      if (!empty($conteudo)) 
      { 
          $mes = $conteudo; 
      } 
   }  
//  
   function lookup_estado(&$estado) 
   {
      $conteudo = "" ; 
      if ($estado == "1")
      { 
          $conteudo = "REGISTRADA";
      } 
      if ($estado == "0")
      { 
          $conteudo = "NO REGISTRADA";
      } 
      if (!empty($conteudo)) 
      { 
          $estado = $conteudo; 
      } 
   }  
}
?>
