<?php
class grid_comi_rangos_lookup
{
//  
   function lookup_tipo(&$tipo) 
   {
      $conteudo = "" ; 
      if ($tipo == "1")
      { 
          $conteudo = "Porcentaje";
      } 
      if ($tipo == "2")
      { 
          $conteudo = "Valor";
      } 
      if (!empty($conteudo)) 
      { 
          $tipo = $conteudo; 
      } 
   }  
//  
   function lookup_tipo_comision(&$tipo_comision) 
   {
      $conteudo = "" ; 
      if ($tipo_comision == "0")
      { 
          $conteudo = "Rangos";
      } 
      if ($tipo_comision == "1")
      { 
          $conteudo = "Total de ventas";
      } 
      if ($tipo_comision == "2")
      { 
          $conteudo = "Utilidad de venta";
      } 
      if (!empty($conteudo)) 
      { 
          $tipo_comision = $conteudo; 
      } 
   }  
}
?>
