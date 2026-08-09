<?php
class grid_flota_tarifa_parqueadero_lookup
{
//  
   function lookup_tipo_vehiculo(&$conteudo , $tipo_vehiculo) 
   {   
      static $save_conteudo = "" ; 
      static $save_conteudo1 = "" ; 
      $tst_cache = $tipo_vehiculo; 
      if ($tst_cache === $save_conteudo && $conteudo != "&nbsp;") 
      { 
          $conteudo = $save_conteudo1 ; 
          return ; 
      } 
      $save_conteudo = $tst_cache ; 
      if (trim($tipo_vehiculo) === "" || trim($tipo_vehiculo) == "&nbsp;")
      { 
          $conteudo = "&nbsp;";
          $save_conteudo  = ""; 
          $save_conteudo1 = ""; 
          return ; 
      } 
      $nm_comando = "select descripcion from flota_tipo_vehiculos where id = $tipo_vehiculo order by descripcion" ; 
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
   function lookup_tarifa_hora(&$conteudo , $tarifa_hora) 
   {   
      static $save_conteudo = "" ; 
      static $save_conteudo1 = "" ; 
      $tst_cache = $tarifa_hora; 
      if ($tst_cache === $save_conteudo && $conteudo != "&nbsp;") 
      { 
          $conteudo = $save_conteudo1 ; 
          return ; 
      } 
      $save_conteudo = $tst_cache ; 
      if (trim($tarifa_hora) === "" || trim($tarifa_hora) == "&nbsp;" || trim($tarifa_hora) === "" || trim($tarifa_hora) == "&nbsp;" || trim($tarifa_hora) === "" || trim($tarifa_hora) == "&nbsp;" || trim($tarifa_hora) === "" || trim($tarifa_hora) == "&nbsp;" || trim($tarifa_hora) === "" || trim($tarifa_hora) == "&nbsp;" || trim($tarifa_hora) === "" || trim($tarifa_hora) == "&nbsp;" || trim($tarifa_hora) === "" || trim($tarifa_hora) == "&nbsp;" || trim($tarifa_hora) === "" || trim($tarifa_hora) == "&nbsp;" || trim($tarifa_hora) === "" || trim($tarifa_hora) == "&nbsp;")
      { 
          $conteudo = "&nbsp;";
          $save_conteudo  = ""; 
          $save_conteudo1 = ""; 
          return ; 
      } 
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nm_comando = "SELECT referencia_anter + ' - ' + nombre  FROM articulo where idarticulo = $tarifa_hora order by referencia_anter, ' - ', nombre" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
      { 
          $nm_comando = "SELECT concat(referencia_anter, ' - ', nombre)  FROM articulo where idarticulo = $tarifa_hora order by referencia_anter, ' - ', nombre" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
      { 
          $nm_comando = "SELECT referencia_anter&' - '&nombre  FROM articulo where idarticulo = $tarifa_hora order by referencia_anter, ' - ', nombre" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
      { 
          $nm_comando = "SELECT referencia_anter||' - '||nombre  FROM articulo where idarticulo = $tarifa_hora order by referencia_anter, ' - ', nombre" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nm_comando = "SELECT referencia_anter + ' - ' + nombre  FROM articulo where idarticulo = $tarifa_hora order by referencia_anter, ' - ', nombre" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
      { 
          $nm_comando = "SELECT referencia_anter||' - '||nombre  FROM articulo where idarticulo = $tarifa_hora order by referencia_anter, ' - ', nombre" ; 
      } 
      else 
      { 
          $nm_comando = "SELECT referencia_anter||' - '||nombre  FROM articulo where idarticulo = $tarifa_hora order by referencia_anter, ' - ', nombre" ; 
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
   function lookup_tarifa_dias(&$conteudo , $tarifa_dias) 
   {   
      static $save_conteudo = "" ; 
      static $save_conteudo1 = "" ; 
      $tst_cache = $tarifa_dias; 
      if ($tst_cache === $save_conteudo && $conteudo != "&nbsp;") 
      { 
          $conteudo = $save_conteudo1 ; 
          return ; 
      } 
      $save_conteudo = $tst_cache ; 
      if (trim($tarifa_dias) === "" || trim($tarifa_dias) == "&nbsp;" || trim($tarifa_dias) === "" || trim($tarifa_dias) == "&nbsp;" || trim($tarifa_dias) === "" || trim($tarifa_dias) == "&nbsp;" || trim($tarifa_dias) === "" || trim($tarifa_dias) == "&nbsp;" || trim($tarifa_dias) === "" || trim($tarifa_dias) == "&nbsp;" || trim($tarifa_dias) === "" || trim($tarifa_dias) == "&nbsp;" || trim($tarifa_dias) === "" || trim($tarifa_dias) == "&nbsp;" || trim($tarifa_dias) === "" || trim($tarifa_dias) == "&nbsp;" || trim($tarifa_dias) === "" || trim($tarifa_dias) == "&nbsp;")
      { 
          $conteudo = "&nbsp;";
          $save_conteudo  = ""; 
          $save_conteudo1 = ""; 
          return ; 
      } 
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nm_comando = "SELECT referencia_anter + ' - ' + nombre  FROM articulo where idarticulo = $tarifa_dias order by referencia_anter, ' - ', nombre" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
      { 
          $nm_comando = "SELECT concat(referencia_anter, ' - ', nombre)  FROM articulo where idarticulo = $tarifa_dias order by referencia_anter, ' - ', nombre" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
      { 
          $nm_comando = "SELECT referencia_anter&' - '&nombre  FROM articulo where idarticulo = $tarifa_dias order by referencia_anter, ' - ', nombre" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
      { 
          $nm_comando = "SELECT referencia_anter||' - '||nombre  FROM articulo where idarticulo = $tarifa_dias order by referencia_anter, ' - ', nombre" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nm_comando = "SELECT referencia_anter + ' - ' + nombre  FROM articulo where idarticulo = $tarifa_dias order by referencia_anter, ' - ', nombre" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
      { 
          $nm_comando = "SELECT referencia_anter||' - '||nombre  FROM articulo where idarticulo = $tarifa_dias order by referencia_anter, ' - ', nombre" ; 
      } 
      else 
      { 
          $nm_comando = "SELECT referencia_anter||' - '||nombre  FROM articulo where idarticulo = $tarifa_dias order by referencia_anter, ' - ', nombre" ; 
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
