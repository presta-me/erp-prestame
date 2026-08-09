<?php
class grid_cierre_mensual_cont_lookup
{
//  
   function lookup_mes_cierre(&$mes_cierre) 
   {
      $conteudo = "" ; 
      if ($mes_cierre == "1")
      { 
          $conteudo = "ENERO";
      } 
      if ($mes_cierre == "2")
      { 
          $conteudo = "FEBRERO";
      } 
      if ($mes_cierre == "3")
      { 
          $conteudo = "MARZO";
      } 
      if ($mes_cierre == "4")
      { 
          $conteudo = "ABRIL";
      } 
      if ($mes_cierre == "5")
      { 
          $conteudo = "MAYO";
      } 
      if ($mes_cierre == "6")
      { 
          $conteudo = "JUNIO";
      } 
      if ($mes_cierre == "7")
      { 
          $conteudo = "JULIO";
      } 
      if ($mes_cierre == "8")
      { 
          $conteudo = "AGOSTO";
      } 
      if ($mes_cierre == "9")
      { 
          $conteudo = "SEPTIEMBRE";
      } 
      if ($mes_cierre == "10")
      { 
          $conteudo = "OCTUBRE";
      } 
      if ($mes_cierre == "11")
      { 
          $conteudo = "NOVIEMBRE";
      } 
      if ($mes_cierre == "12")
      { 
          $conteudo = "DICIEMBRE";
      } 
      if (!empty($conteudo)) 
      { 
          $mes_cierre = $conteudo; 
      } 
   }  
//  
   function lookup_estado(&$estado) 
   {
      $conteudo = "" ; 
      if ($estado == "1")
      { 
          $conteudo = "ABIERTO";
      } 
      if ($estado == "2")
      { 
          $conteudo = "FINALIZADO";
      } 
      if ($estado == "3")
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
