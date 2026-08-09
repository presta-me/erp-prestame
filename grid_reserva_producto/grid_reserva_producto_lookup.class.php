<?php
class grid_reserva_producto_lookup
{
//  
   function lookup_estado(&$estado) 
   {
      $conteudo = "" ; 
      if ($estado == "0")
      { 
          $conteudo = "EN PROCESO";
      } 
      if ($estado == "1")
      { 
          $conteudo = "RESERVADA";
      } 
      if ($estado == "2")
      { 
          $conteudo = "ENTREGADO";
      } 
      if ($estado == "3")
      { 
          $conteudo = "DEVUELTO";
      } 
      if ($estado == "4")
      { 
          $conteudo = "RESERVA CANCELADA";
      } 
      if (!empty($conteudo)) 
      { 
          $estado = $conteudo; 
      } 
   }  
}
?>
