<?php
class grid_credito_provisiones_lookup
{
//  
   function lookup_mes(&$mes) 
   {
      $conteudo = "" ; 
      if ($mes == "1")
      { 
          $conteudo = "ENE";
      } 
      if ($mes == "2")
      { 
          $conteudo = "FEB";
      } 
      if ($mes == "3")
      { 
          $conteudo = "MAR";
      } 
      if ($mes == "4")
      { 
          $conteudo = "ABR";
      } 
      if ($mes == "5")
      { 
          $conteudo = "MAY";
      } 
      if ($mes == "6")
      { 
          $conteudo = "JUN";
      } 
      if ($mes == "7")
      { 
          $conteudo = "JUL";
      } 
      if ($mes == "8")
      { 
          $conteudo = "AGO";
      } 
      if ($mes == "9")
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
          $conteudo = "REGISTRADO";
      } 
      if ($estado == "0")
      { 
          $conteudo = "NO REGISTRADO";
      } 
      if (!empty($conteudo)) 
      { 
          $estado = $conteudo; 
      } 
   }  
}
?>
