<?php
class grid_hotel_checkin_totales_lookup
{
//  
   function lookup_tipo_detalle(&$tipo_detalle) 
   {
      $conteudo = "" ; 
      if ($tipo_detalle == "1")
      { 
          $conteudo = "C";
      } 
      if ($tipo_detalle == "2")
      { 
          $conteudo = "R";
      } 
      if ($tipo_detalle == "3")
      { 
          $conteudo = "T.H.";
      } 
      if ($tipo_detalle == "4")
      { 
          $conteudo = "S.H.";
      } 
      if ($tipo_detalle == "5")
      { 
          $conteudo = "T.F.";
      } 
      if (!empty($conteudo)) 
      { 
          $tipo_detalle = $conteudo; 
      } 
   }  
//  
   function lookup_articulo(&$conteudo , $articulo) 
   {   
      static $save_conteudo = "" ; 
      static $save_conteudo1 = "" ; 
      $tst_cache = $articulo; 
      if ($tst_cache === $save_conteudo && $conteudo != "&nbsp;") 
      { 
          $conteudo = $save_conteudo1 ; 
          return ; 
      } 
      $save_conteudo = $tst_cache ; 
      if (trim($articulo) === "" || trim($articulo) == "&nbsp;" || trim($articulo) === "" || trim($articulo) == "&nbsp;" || trim($articulo) === "" || trim($articulo) == "&nbsp;" || trim($articulo) === "" || trim($articulo) == "&nbsp;" || trim($articulo) === "" || trim($articulo) == "&nbsp;" || trim($articulo) === "" || trim($articulo) == "&nbsp;" || trim($articulo) === "" || trim($articulo) == "&nbsp;" || trim($articulo) === "" || trim($articulo) == "&nbsp;" || trim($articulo) === "" || trim($articulo) == "&nbsp;")
      { 
          $conteudo = "&nbsp;";
          $save_conteudo  = ""; 
          $save_conteudo1 = ""; 
          return ; 
      } 
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nm_comando = "SELECT referencia_anter + ' - ' + nombre  FROM articulo where idarticulo = $articulo order by referencia_anter, nombre" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
      { 
          $nm_comando = "SELECT concat(referencia_anter,' - ', nombre)  FROM articulo where idarticulo = $articulo order by referencia_anter, nombre" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
      { 
          $nm_comando = "SELECT referencia_anter&' - '&nombre  FROM articulo where idarticulo = $articulo order by referencia_anter, nombre" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
      { 
          $nm_comando = "SELECT referencia_anter||' - '||nombre  FROM articulo where idarticulo = $articulo order by referencia_anter, nombre" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nm_comando = "SELECT referencia_anter + ' - ' + nombre  FROM articulo where idarticulo = $articulo order by referencia_anter, nombre" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
      { 
          $nm_comando = "SELECT referencia_anter||' - '||nombre  FROM articulo where idarticulo = $articulo order by referencia_anter, nombre" ; 
      } 
      else 
      { 
          $nm_comando = "SELECT referencia_anter||' - '||nombre  FROM articulo where idarticulo = $articulo order by referencia_anter, nombre" ; 
      } 
      $conteudo = "" ; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      if ($rx = $this->Db->Execute($nm_comando)) 
      { 
          if (isset($rx->fields[0]))  
          { 
              $conteudo = trim($rx->fields[0]); 
          } 
          $save_conteudo1 = $conteudo ; 
          $rx->Close(); 
      } 
      elseif ($GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->Erro->mensagem(__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
          exit; 
      } 
      if ($conteudo === "") 
      { 
          $conteudo = "&nbsp;";
          $save_conteudo1 = $conteudo ; 
      } 
   }  
}
?>
