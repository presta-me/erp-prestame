<?php
class grid_reclasificacion_cuentas_lookup
{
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
