<?php
class grid_medios_pago_lookup
{
//  
   function lookup_default(&$default) 
   {
      $conteudo = "" ; 
      if ($default == "0")
      { 
          $conteudo = "NO";
      } 
      if ($default == "1")
      { 
          $conteudo = "SI";
      } 
      if (!empty($conteudo)) 
      { 
          $default = $conteudo; 
      } 
   }  
//  
   function lookup_tipo_medio(&$tipo_medio) 
   {
      $conteudo = "" ; 
      if ($tipo_medio == "1")
      { 
          $conteudo = "EFECTIVO";
      } 
      if ($tipo_medio == "2")
      { 
          $conteudo = "TARJETA CREDITO";
      } 
      if ($tipo_medio == "4")
      { 
          $conteudo = "TARJETA DEBITO";
      } 
      if ($tipo_medio == "3")
      { 
          $conteudo = "EXTERNOS OTROS";
      } 
      if ($tipo_medio == "7")
      { 
          $conteudo = "ANTICIPOS";
      } 
      if ($tipo_medio == "8")
      { 
          $conteudo = "NOTAS CREDITO";
      } 
      if ($tipo_medio == "5")
      { 
          $conteudo = "PUNTOS";
      } 
      if ($tipo_medio == "6")
      { 
          $conteudo = "TRANSFERENCIA";
      } 
      if ($tipo_medio == "9")
      { 
          $conteudo = "CREDITOS APROBADOS";
      } 
      if ($tipo_medio == "10")
      { 
          $conteudo = "ALIADO";
      } 
      if (!empty($conteudo)) 
      { 
          $tipo_medio = $conteudo; 
      } 
   }  
}
?>
