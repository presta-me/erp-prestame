<?php
class gs_grid_rips_consultas_old_lookup
{
//  
   function lookup_gs_consulta_estado(&$gs_consulta_estado) 
   {
      $conteudo = "" ; 
      if ($gs_consulta_estado == "0")
      { 
          $conteudo = "ABIERTA";
      } 
      if ($gs_consulta_estado == "1")
      { 
          $conteudo = "CERRADA";
      } 
      if ($gs_consulta_estado == "2")
      { 
          $conteudo = "APLAZADA";
      } 
      if (!empty($conteudo)) 
      { 
          $gs_consulta_estado = $conteudo; 
      } 
   }  
}
?>
