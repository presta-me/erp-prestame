<?php
class grid_inv_ubicacion_lookup
{
//  
   function lookup_bodega(&$conteudo , $bodega) 
   {   
      static $save_conteudo = "" ; 
      static $save_conteudo1 = "" ; 
      $tst_cache = $bodega; 
      if ($tst_cache === $save_conteudo && $conteudo != "&nbsp;") 
      { 
          $conteudo = $save_conteudo1 ; 
          return ; 
      } 
      $save_conteudo = $tst_cache ; 
      if (trim($bodega) === "" || trim($bodega) == "&nbsp;")
      { 
          $conteudo = "&nbsp;";
          $save_conteudo  = ""; 
          $save_conteudo1 = ""; 
          return ; 
      } 
      $nm_comando = "select razonsocial from centrocostos where codigoempresa = $bodega order by razonsocial" ; 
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
          $nm_comando = "SELECT referencia_anter + ' - ' + parte_numero + ' -' + nombre  FROM articulo where idarticulo = $articulo order by referencia_anter, parte_numero, nombre" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
      { 
          $nm_comando = "SELECT concat(referencia_anter,' - ', parte_numero,' -' , nombre)  FROM articulo where idarticulo = $articulo order by referencia_anter, parte_numero, nombre" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
      { 
          $nm_comando = "SELECT referencia_anter&' - '&parte_numero&' -'&nombre  FROM articulo where idarticulo = $articulo order by referencia_anter, parte_numero, nombre" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
      { 
          $nm_comando = "SELECT referencia_anter||' - '||parte_numero||' -'||nombre  FROM articulo where idarticulo = $articulo order by referencia_anter, parte_numero, nombre" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nm_comando = "SELECT referencia_anter + ' - ' + parte_numero + ' -' + nombre  FROM articulo where idarticulo = $articulo order by referencia_anter, parte_numero, nombre" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
      { 
          $nm_comando = "SELECT referencia_anter||' - '||parte_numero||' -'||nombre  FROM articulo where idarticulo = $articulo order by referencia_anter, parte_numero, nombre" ; 
      } 
      else 
      { 
          $nm_comando = "SELECT referencia_anter||' - '||parte_numero||' -'||nombre  FROM articulo where idarticulo = $articulo order by referencia_anter, parte_numero, nombre" ; 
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
