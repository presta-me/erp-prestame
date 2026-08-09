<?php
class grid_estado_resultado_lookup
{
//  
   function lookup_grupo(&$grupo) 
   {
      $conteudo = "" ; 
      if ($grupo == "1")
      { 
          $conteudo = "ACTIVO";
      } 
      if ($grupo == "2")
      { 
          $conteudo = "PASIVO";
      } 
      if ($grupo == "3")
      { 
          $conteudo = "PATRIMONIO";
      } 
      if ($grupo == "4")
      { 
          $conteudo = "INGRESO";
      } 
      if ($grupo == "6")
      { 
          $conteudo = "CTOS. VENTA";
      } 
      if ($grupo == "5")
      { 
          $conteudo = "GASTO";
      } 
      if ($grupo == "7")
      { 
          $conteudo = "CTOS.PRODUCCION";
      } 
      if (!empty($conteudo)) 
      { 
          $grupo = $conteudo; 
      } 
   }  
//  
   function lookup_g_grupo(&$grupo) 
   {
      $conteudo = "" ; 
      if ($grupo == "1")
      { 
          $conteudo = "ACTIVO";
      } 
      if ($grupo == "2")
      { 
          $conteudo = "PASIVO";
      } 
      if ($grupo == "3")
      { 
          $conteudo = "PATRIMONIO";
      } 
      if ($grupo == "4")
      { 
          $conteudo = "INGRESO";
      } 
      if ($grupo == "6")
      { 
          $conteudo = "CTOS. VENTA";
      } 
      if ($grupo == "5")
      { 
          $conteudo = "GASTO";
      } 
      if ($grupo == "7")
      { 
          $conteudo = "CTOS.PRODUCCION";
      } 
      if (!empty($conteudo)) 
      { 
          $grupo = $conteudo; 
      } 
   }  
}
?>
