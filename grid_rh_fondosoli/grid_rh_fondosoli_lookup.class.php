<?php
class grid_rh_fondosoli_lookup
{
//  
   function lookup_operador_ini(&$operador_ini) 
   {
      $conteudo = "" ; 
      if ($operador_ini == "1")
      { 
          $conteudo = "=";
      } 
      if ($operador_ini == "2")
      { 
          $conteudo = ">=";
      } 
      if ($operador_ini == "3")
      { 
          $conteudo = ">";
      } 
      if ($operador_ini == "4")
      { 
          $conteudo = "<=";
      } 
      if ($operador_ini == "5")
      { 
          $conteudo = "<";
      } 
      if (!empty($conteudo)) 
      { 
          $operador_ini = $conteudo; 
      } 
   }  
//  
   function lookup_operador_fin(&$operador_fin) 
   {
      $conteudo = "" ; 
      if ($operador_fin == "1")
      { 
          $conteudo = "=";
      } 
      if ($operador_fin == "2")
      { 
          $conteudo = ">=";
      } 
      if ($operador_fin == "3")
      { 
          $conteudo = ">";
      } 
      if ($operador_fin == "4")
      { 
          $conteudo = "<=";
      } 
      if ($operador_fin == "5")
      { 
          $conteudo = "<";
      } 
      if (!empty($conteudo)) 
      { 
          $operador_fin = $conteudo; 
      } 
   }  
}
?>
