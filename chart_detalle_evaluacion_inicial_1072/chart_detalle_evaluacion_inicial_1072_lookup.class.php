<?php
class chart_detalle_evaluacion_inicial_1072_lookup
{
//  
   function lookup_sc_free_group_by_valoracion(&$valoracion) 
   {
      $conteudo = "" ; 
      if ($valoracion == "1")
      { 
          $conteudo = "No cumple";
      } 
      if ($valoracion == "3")
      { 
          $conteudo = "En Desarrollo";
      } 
      if ($valoracion == "5")
      { 
          $conteudo = "Cumple";
      } 
      if ($valoracion == "0")
      { 
          $conteudo = "Sin Valoracion";
      } 
      if (!empty($conteudo)) 
      { 
          $valoracion = $conteudo; 
      } 
   }  
}
?>
