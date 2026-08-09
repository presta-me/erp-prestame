<?php
class grid_rh_plantillas_tipo_contrato_laboral_lookup
{
//  
   function lookup_tipo(&$tipo) 
   {
      $conteudo = "" ; 
      if ($tipo == "1")
      { 
          $conteudo = "CONTRATO";
      } 
      if ($tipo == "2")
      { 
          $conteudo = "TERMINACIÓN DE CONTRATO";
      } 
      if ($tipo == "3")
      { 
          $conteudo = "PRORROGA";
      } 
      if (!empty($conteudo)) 
      { 
          $tipo = $conteudo; 
      } 
   }  
}
?>
