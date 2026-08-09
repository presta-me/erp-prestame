<?php
class grid_pagos_x_lote_maestro_lookup
{
//  
   function lookup_estado(&$estado) 
   {
      $conteudo = "" ; 
      if ($estado == "0")
      { 
          $conteudo = "SIN FINALIZAR";
      } 
      if ($estado == "1")
      { 
          $conteudo = "FINALIZADO SIN CONTABILIDAD";
      } 
      if ($estado == "2")
      { 
          $conteudo = "FINALIZADO CON CONTABILIDAD";
      } 
      if (!empty($conteudo)) 
      { 
          $estado = $conteudo; 
      } 
   }  
}
?>
