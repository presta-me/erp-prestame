<?php
class grid_dia_sin_iva_reporte_lookup
{
//  
   function lookup_tdoc(&$tdoc) 
   {
      $conteudo = "" ; 
      if ($tdoc == "11")
      { 
          $conteudo = "RC";
      } 
      if ($tdoc == "12")
      { 
          $conteudo = "TI";
      } 
      if ($tdoc == "13")
      { 
          $conteudo = "CC";
      } 
      if ($tdoc == "21")
      { 
          $conteudo = "TE";
      } 
      if ($tdoc == "22")
      { 
          $conteudo = "CE";
      } 
      if ($tdoc == "31")
      { 
          $conteudo = "NIT";
      } 
      if ($tdoc == "41")
      { 
          $conteudo = "P";
      } 
      if ($tdoc == "42")
      { 
          $conteudo = "TDE";
      } 
      if (!empty($conteudo)) 
      { 
          $tdoc = $conteudo; 
      } 
   }  
//  
   function lookup_tifac(&$tifac) 
   {
      $conteudo = "" ; 
      if ($tifac == "1")
      { 
          $conteudo = "Electrónica";
      } 
      if ($tifac == "2")
      { 
          $conteudo = "POS";
      } 
      if ($tifac == "3")
      { 
          $conteudo = "Papel";
      } 
      if (!empty($conteudo)) 
      { 
          $tifac = $conteudo; 
      } 
   }  
//  
   function lookup_medpag(&$medpag) 
   {
      $conteudo = "" ; 
      if ($medpag == "1")
      { 
          $conteudo = "TC";
      } 
      if ($medpag == "2")
      { 
          $conteudo = "TD";
      } 
      if ($medpag == "3")
      { 
          $conteudo = "T";
      } 
      if ($medpag == "4")
      { 
          $conteudo = "Otro";
      } 
      if (!empty($conteudo)) 
      { 
          $medpag = $conteudo; 
      } 
   }  
}
?>
