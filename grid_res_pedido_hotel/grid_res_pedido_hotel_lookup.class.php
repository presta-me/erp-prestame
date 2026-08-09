<?php
class grid_res_pedido_hotel_lookup
{
//  
   function lookup_estado(&$estado) 
   {
      $conteudo = "" ; 
      if ($estado == "0")
      { 
          $conteudo = "BORRADOR";
      } 
      if ($estado == "1")
      { 
          $conteudo = "SIN FACTURAR";
      } 
      if ($estado == "2")
      { 
          $conteudo = "FACTURADO";
      } 
      if ($estado == "3")
      { 
          $conteudo = "SOLICITUD ANULACIÓN";
      } 
      if ($estado == "4")
      { 
          $conteudo = "ANULADO";
      } 
      if (!empty($conteudo)) 
      { 
          $estado = $conteudo; 
      } 
   }  
}
?>
