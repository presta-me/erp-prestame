<?php
class grid_tabla_notas_deb_cre_lookup
{
//  
   function lookup_aplica_nota(&$aplica_nota) 
   {
      $conteudo = "" ; 
      if ($aplica_nota == "1")
      { 
          $conteudo = "DEBITO";
      } 
      if ($aplica_nota == "2")
      { 
          $conteudo = "CREDITO";
      } 
      if (!empty($conteudo)) 
      { 
          $aplica_nota = $conteudo; 
      } 
   }  
}
?>
