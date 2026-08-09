<?php
class grid_reporte_taller_vehiculos_lookup
{
//  
   function lookup_orden_pedidos_detalle_articulo(&$conteudo , $orden_pedidos_detalle_articulo) 
   {   
      static $save_conteudo = "" ; 
      static $save_conteudo1 = "" ; 
      $tst_cache = $orden_pedidos_detalle_articulo; 
      if ($tst_cache === $save_conteudo && $conteudo != "&nbsp;") 
      { 
          $conteudo = $save_conteudo1 ; 
          return ; 
      } 
      $save_conteudo = $tst_cache ; 
      if (trim($orden_pedidos_detalle_articulo) === "" || trim($orden_pedidos_detalle_articulo) == "&nbsp;" || trim($orden_pedidos_detalle_articulo) === "" || trim($orden_pedidos_detalle_articulo) == "&nbsp;" || trim($orden_pedidos_detalle_articulo) === "" || trim($orden_pedidos_detalle_articulo) == "&nbsp;" || trim($orden_pedidos_detalle_articulo) === "" || trim($orden_pedidos_detalle_articulo) == "&nbsp;" || trim($orden_pedidos_detalle_articulo) === "" || trim($orden_pedidos_detalle_articulo) == "&nbsp;" || trim($orden_pedidos_detalle_articulo) === "" || trim($orden_pedidos_detalle_articulo) == "&nbsp;" || trim($orden_pedidos_detalle_articulo) === "" || trim($orden_pedidos_detalle_articulo) == "&nbsp;" || trim($orden_pedidos_detalle_articulo) === "" || trim($orden_pedidos_detalle_articulo) == "&nbsp;" || trim($orden_pedidos_detalle_articulo) === "" || trim($orden_pedidos_detalle_articulo) == "&nbsp;")
      { 
          $conteudo = "&nbsp;";
          $save_conteudo  = ""; 
          $save_conteudo1 = ""; 
          return ; 
      } 
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nm_comando = "SELECT referencia_anter + ' - ' + nombre  FROM articulo where idarticulo = $orden_pedidos_detalle_articulo order by referencia_anter, ' - ', nombre" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
      { 
          $nm_comando = "SELECT concat(referencia_anter, ' - ', nombre)  FROM articulo where idarticulo = $orden_pedidos_detalle_articulo order by referencia_anter, ' - ', nombre" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
      { 
          $nm_comando = "SELECT referencia_anter&' - '&nombre  FROM articulo where idarticulo = $orden_pedidos_detalle_articulo order by referencia_anter, ' - ', nombre" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
      { 
          $nm_comando = "SELECT referencia_anter||' - '||nombre  FROM articulo where idarticulo = $orden_pedidos_detalle_articulo order by referencia_anter, ' - ', nombre" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nm_comando = "SELECT convert(char,referencia_anter) + ' - ' + nombre  FROM articulo where idarticulo = $orden_pedidos_detalle_articulo order by referencia_anter, ' - ', nombre" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
      { 
          $nm_comando = "SELECT char(referencia_anter)||' - '||nombre  FROM articulo where idarticulo = $orden_pedidos_detalle_articulo order by referencia_anter, ' - ', nombre" ; 
      } 
      else 
      { 
          $nm_comando = "SELECT referencia_anter||' - '||nombre  FROM articulo where idarticulo = $orden_pedidos_detalle_articulo order by referencia_anter, ' - ', nombre" ; 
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
//  
   function lookup_sc_free_group_by_orden_pedidos_detalle_articulo(&$conteudo , $orden_pedidos_detalle_articulo) 
   {   
      static $save_conteudo = "" ; 
      static $save_conteudo1 = "" ; 
      $tst_cache = $orden_pedidos_detalle_articulo; 
      if ($tst_cache === $save_conteudo && $conteudo != "&nbsp;") 
      { 
          $conteudo = $save_conteudo1 ; 
          return ; 
      } 
      $save_conteudo = $tst_cache ; 
      if (trim($orden_pedidos_detalle_articulo) === "" || trim($orden_pedidos_detalle_articulo) == "&nbsp;" || trim($orden_pedidos_detalle_articulo) === "" || trim($orden_pedidos_detalle_articulo) == "&nbsp;" || trim($orden_pedidos_detalle_articulo) === "" || trim($orden_pedidos_detalle_articulo) == "&nbsp;" || trim($orden_pedidos_detalle_articulo) === "" || trim($orden_pedidos_detalle_articulo) == "&nbsp;" || trim($orden_pedidos_detalle_articulo) === "" || trim($orden_pedidos_detalle_articulo) == "&nbsp;" || trim($orden_pedidos_detalle_articulo) === "" || trim($orden_pedidos_detalle_articulo) == "&nbsp;" || trim($orden_pedidos_detalle_articulo) === "" || trim($orden_pedidos_detalle_articulo) == "&nbsp;" || trim($orden_pedidos_detalle_articulo) === "" || trim($orden_pedidos_detalle_articulo) == "&nbsp;" || trim($orden_pedidos_detalle_articulo) === "" || trim($orden_pedidos_detalle_articulo) == "&nbsp;")
      { 
          $conteudo = "&nbsp;";
          $save_conteudo  = ""; 
          $save_conteudo1 = ""; 
          return ; 
      } 
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nm_comando = "SELECT referencia_anter + ' - ' + nombre  FROM articulo where idarticulo = $orden_pedidos_detalle_articulo order by referencia_anter, ' - ', nombre" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
      { 
          $nm_comando = "SELECT concat(referencia_anter, ' - ', nombre)  FROM articulo where idarticulo = $orden_pedidos_detalle_articulo order by referencia_anter, ' - ', nombre" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
      { 
          $nm_comando = "SELECT referencia_anter&' - '&nombre  FROM articulo where idarticulo = $orden_pedidos_detalle_articulo order by referencia_anter, ' - ', nombre" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
      { 
          $nm_comando = "SELECT referencia_anter||' - '||nombre  FROM articulo where idarticulo = $orden_pedidos_detalle_articulo order by referencia_anter, ' - ', nombre" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nm_comando = "SELECT convert(char,referencia_anter) + ' - ' + nombre  FROM articulo where idarticulo = $orden_pedidos_detalle_articulo order by referencia_anter, ' - ', nombre" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
      { 
          $nm_comando = "SELECT char(referencia_anter)||' - '||nombre  FROM articulo where idarticulo = $orden_pedidos_detalle_articulo order by referencia_anter, ' - ', nombre" ; 
      } 
      else 
      { 
          $nm_comando = "SELECT referencia_anter||' - '||nombre  FROM articulo where idarticulo = $orden_pedidos_detalle_articulo order by referencia_anter, ' - ', nombre" ; 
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
