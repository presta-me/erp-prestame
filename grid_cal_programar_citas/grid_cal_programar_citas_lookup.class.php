<?php
class grid_cal_programar_citas_lookup
{
//  
   function lookup_estado(&$estado) 
   {
      $conteudo = "" ; 
      if ($estado == "0")
      { 
          $conteudo = "ACTIVA";
      } 
      if ($estado == "1")
      { 
          $conteudo = "FINALIZADO";
      } 
      if ($estado == "2")
      { 
          $conteudo = "CANCELADO";
      } 
      if (!empty($conteudo)) 
      { 
          $estado = $conteudo; 
      } 
   }  
}
?>
