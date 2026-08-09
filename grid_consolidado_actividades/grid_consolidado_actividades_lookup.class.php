<?php
class grid_consolidado_actividades_lookup
{
//  
   function lookup_num(&$num) 
   {
      $conteudo = "" ; 
      if ($num == "1")
      { 
          $conteudo = "FACTURA DE VENTA";
      } 
      if ($num == "2")
      { 
          $conteudo = "INGRESO CAJA";
      } 
      if ($num == "3")
      { 
          $conteudo = "INGRESO BANCO";
      } 
      if ($num == "4")
      { 
          $conteudo = "EGRESO CAJA";
      } 
      if ($num == "5")
      { 
          $conteudo = "EGRESO BANCO";
      } 
      if ($num == "6")
      { 
          $conteudo = "FACTURA DE COMPRA";
      } 
      if ($num == "7")
      { 
          $conteudo = "DEVOLUCIÓN VENTA";
      } 
      if ($num == "8")
      { 
          $conteudo = "HOTEL CHECKIN ";
      } 
      if ($num == "9")
      { 
          $conteudo = "SOLICITUD ANULACION";
      } 
      if ($num == "10")
      { 
          $conteudo = "APROBACION ANULACION";
      } 
      if (!empty($conteudo)) 
      { 
          $num = $conteudo; 
      } 
   }  
//  
   function lookup_sc_free_group_by_num(&$num) 
   {
      $conteudo = "" ; 
      if ($num == "1")
      { 
          $conteudo = "FACTURA DE VENTA";
      } 
      if ($num == "2")
      { 
          $conteudo = "INGRESO CAJA";
      } 
      if ($num == "3")
      { 
          $conteudo = "INGRESO BANCO";
      } 
      if ($num == "4")
      { 
          $conteudo = "EGRESO CAJA";
      } 
      if ($num == "5")
      { 
          $conteudo = "EGRESO BANCO";
      } 
      if ($num == "6")
      { 
          $conteudo = "FACTURA DE COMPRA";
      } 
      if ($num == "7")
      { 
          $conteudo = "DEVOLUCIÓN VENTA";
      } 
      if ($num == "8")
      { 
          $conteudo = "HOTEL CHECKIN ";
      } 
      if ($num == "9")
      { 
          $conteudo = "SOLICITUD ANULACION";
      } 
      if ($num == "10")
      { 
          $conteudo = "APROBACION ANULACION";
      } 
      if (!empty($conteudo)) 
      { 
          $num = $conteudo; 
      } 
   }  
}
?>
