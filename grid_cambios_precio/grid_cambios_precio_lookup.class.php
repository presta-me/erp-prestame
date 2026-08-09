<?php
class grid_cambios_precio_lookup
{
//  
   function lookup_tipo_subcentro(&$conteudo) 
   {   
      return ; 
      if ($conteudo === "") 
      { 
          $conteudo = "&nbsp;";
          $save_conteudo1 = $conteudo ; 
      } 
   }  
//  
   function lookup_concepto(&$concepto) 
   {
      $conteudo = "" ; 
      if ($concepto == "1")
      { 
          $conteudo = "Precio de venta";
      } 
      if ($concepto == "2")
      { 
          $conteudo = "Dscto. x Categoría de Clientes ";
      } 
      if (!empty($conteudo)) 
      { 
          $concepto = $conteudo; 
      } 
   }  
//  
   function lookup_tipo_articulo(&$tipo_articulo) 
   {
      $conteudo = "" ; 
      if ($tipo_articulo == "0")
      { 
          $conteudo = "Todos";
      } 
      if ($tipo_articulo == "1")
      { 
          $conteudo = "Grupo";
      } 
      if ($tipo_articulo == "2")
      { 
          $conteudo = "Subgrupo";
      } 
      if ($tipo_articulo == "3")
      { 
          $conteudo = "Marca";
      } 
      if ($tipo_articulo == "4")
      { 
          $conteudo = "Articulo";
      } 
      if (!empty($conteudo)) 
      { 
          $tipo_articulo = $conteudo; 
      } 
   }  
//  
   function lookup_estado(&$estado) 
   {
      $conteudo = "" ; 
      if ($estado == "0")
      { 
          $conteudo = "SIN REGISTRAR";
      } 
      if ($estado == "1")
      { 
          $conteudo = "REGISTRADO";
      } 
      if (!empty($conteudo)) 
      { 
          $estado = $conteudo; 
      } 
   }  
}
?>
