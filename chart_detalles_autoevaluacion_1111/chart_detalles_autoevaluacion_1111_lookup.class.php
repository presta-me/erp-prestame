<?php
class chart_detalles_autoevaluacion_1111_lookup
{
//  
   function lookup_sc_free_group_by_valoracion(&$valoracion) 
   {
      $conteudo = "" ; 
      if ($valoracion == "0")
      { 
          $conteudo = "NO CUMPLE";
      } 
      if ($valoracion == "1")
      { 
          $conteudo = "CUMPLE";
      } 
      if ($valoracion == "2")
      { 
          $conteudo = "NO APLICA";
      } 
      if (!empty($conteudo)) 
      { 
          $valoracion = $conteudo; 
      } 
   }  
}
?>
