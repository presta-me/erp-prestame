<?php
class grid_select_cuenta_lookup
{
//  
   function lookup_naturaleza(&$naturaleza) 
   {
      $conteudo = "" ; 
      if ($naturaleza == "1")
      { 
          $conteudo = "DEBITO";
      } 
      if ($naturaleza == "2")
      { 
          $conteudo = "CREDITO";
      } 
      if (!empty($conteudo)) 
      { 
          $naturaleza = $conteudo; 
      } 
   }  
}
?>
