<?php
class grid_recepcion_pedido_logistica_lookup
{
//  
   function lookup_estado(&$estado) 
   {
      $conteudo = "" ; 
      if ($estado == "0")
      { 
          $conteudo = "SIN ENTREGAR";
      } 
      if ($estado == "1")
      { 
          $conteudo = "ENTREGADA";
      } 
      if (!empty($conteudo)) 
      { 
          $estado = $conteudo; 
      } 
   }  
}
?>
