<?php
class grid_existencia_kardex_lookup
{
//  
   function lookup_tipo_mov(&$conteudo , $tipo_mov) 
   {   
      static $save_conteudo = "" ; 
      static $save_conteudo1 = "" ; 
      $tst_cache = $tipo_mov; 
      if ($tst_cache === $save_conteudo && $conteudo != "&nbsp;") 
      { 
          $conteudo = $save_conteudo1 ; 
          return ; 
      } 
      $save_conteudo = $tst_cache ; 
      if (trim($tipo_mov) === "" || trim($tipo_mov) == "&nbsp;")
      { 
          $conteudo = "&nbsp;";
          $save_conteudo  = ""; 
          $save_conteudo1 = ""; 
          return ; 
      } 
      $nm_comando = "select nombre from movimientos_inventario where id_mov = $tipo_mov order by nombre" ; 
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
   function lookup_centro_costo(&$conteudo , $centro_costo) 
   {   
      static $save_conteudo = "" ; 
      static $save_conteudo1 = "" ; 
      $tst_cache = $centro_costo; 
      if ($tst_cache === $save_conteudo && $conteudo != "&nbsp;") 
      { 
          $conteudo = $save_conteudo1 ; 
          return ; 
      } 
      $save_conteudo = $tst_cache ; 
      if (trim($centro_costo) === "" || trim($centro_costo) == "&nbsp;")
      { 
          $conteudo = "&nbsp;";
          $save_conteudo  = ""; 
          $save_conteudo1 = ""; 
          return ; 
      } 
      $nm_comando = "select razonsocial from centrocostos where codigoempresa = $centro_costo order by razonsocial" ; 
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
   function lookup_articulos(&$conteudo , $articulos) 
   {   
      static $save_conteudo = "" ; 
      static $save_conteudo1 = "" ; 
      $tst_cache = $articulos; 
      if ($tst_cache === $save_conteudo && $conteudo != "&nbsp;") 
      { 
          $conteudo = $save_conteudo1 ; 
          return ; 
      } 
      $save_conteudo = $tst_cache ; 
      if (trim($articulos) === "" || trim($articulos) == "&nbsp;" || trim($articulos) === "" || trim($articulos) == "&nbsp;" || trim($articulos) === "" || trim($articulos) == "&nbsp;" || trim($articulos) === "" || trim($articulos) == "&nbsp;" || trim($articulos) === "" || trim($articulos) == "&nbsp;" || trim($articulos) === "" || trim($articulos) == "&nbsp;" || trim($articulos) === "" || trim($articulos) == "&nbsp;" || trim($articulos) === "" || trim($articulos) == "&nbsp;" || trim($articulos) === "" || trim($articulos) == "&nbsp;")
      { 
          $conteudo = "&nbsp;";
          $save_conteudo  = ""; 
          $save_conteudo1 = ""; 
          return ; 
      } 
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nm_comando = "SELECT referencia_anter + ' - ' + nombre  FROM articulo where idarticulo = $articulos order by referencia_anter, nombre" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
      { 
          $nm_comando = "SELECT concat(referencia_anter,' - ', nombre)  FROM articulo where idarticulo = $articulos order by referencia_anter, nombre" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
      { 
          $nm_comando = "SELECT referencia_anter&' - '&nombre  FROM articulo where idarticulo = $articulos order by referencia_anter, nombre" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
      { 
          $nm_comando = "SELECT referencia_anter||' - '||nombre  FROM articulo where idarticulo = $articulos order by referencia_anter, nombre" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nm_comando = "SELECT convert(char,referencia_anter) + ' - ' + nombre  FROM articulo where idarticulo = $articulos order by referencia_anter, nombre" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
      { 
          $nm_comando = "SELECT char(referencia_anter)||' - '||nombre  FROM articulo where idarticulo = $articulos order by referencia_anter, nombre" ; 
      } 
      else 
      { 
          $nm_comando = "SELECT referencia_anter||' - '||nombre  FROM articulo where idarticulo = $articulos order by referencia_anter, nombre" ; 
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
   function lookup_tipo_contabilidad(&$conteudo , $tipo_contabilidad) 
   {   
      static $save_conteudo = "" ; 
      static $save_conteudo1 = "" ; 
      $tst_cache = $tipo_contabilidad; 
      if ($tst_cache === $save_conteudo && $conteudo != "&nbsp;") 
      { 
          $conteudo = $save_conteudo1 ; 
          return ; 
      } 
      $save_conteudo = $tst_cache ; 
      if (trim($tipo_contabilidad) === "" || trim($tipo_contabilidad) == "&nbsp;")
      { 
          $conteudo = "&nbsp;";
          $save_conteudo  = ""; 
          $save_conteudo1 = ""; 
          return ; 
      } 
      $nm_comando = "select nombre from tipo_puc where idnumero = $tipo_contabilidad order by nombre" ; 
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
   function lookup_centro_costo_articulos_centro_costo(&$conteudo , $centro_costo, $glo_saldo_anterior, $glo_cant_pos, $glo_cant_neg, $glo_cant_saldo1) 
   {   
      static $save_conteudo = "" ; 
      static $save_conteudo1 = "" ; 
      $tst_cache = $centro_costo . $glo_saldo_anterior . $glo_cant_pos . $glo_cant_neg . $glo_cant_saldo1; 
      if ($tst_cache === $save_conteudo && $conteudo != "&nbsp;") 
      { 
          $conteudo = $save_conteudo1 ; 
          return ; 
      } 
      $save_conteudo = $tst_cache ; 
      if (trim($centro_costo) === "" || trim($centro_costo) == "&nbsp;" || trim($centro_costo) === "" || trim($centro_costo) == "&nbsp;" || trim($centro_costo) === "" || trim($centro_costo) == "&nbsp;" || trim($centro_costo) === "" || trim($centro_costo) == "&nbsp;" || trim($centro_costo) === "" || trim($centro_costo) == "&nbsp;" || trim($centro_costo) === "" || trim($centro_costo) == "&nbsp;" || trim($centro_costo) === "" || trim($centro_costo) == "&nbsp;" || trim($centro_costo) === "" || trim($centro_costo) == "&nbsp;" || trim($centro_costo) === "" || trim($centro_costo) == "&nbsp;")
      { 
          $conteudo = "&nbsp;";
          $save_conteudo  = ""; 
          $save_conteudo1 = ""; 
          return ; 
      } 
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nm_comando = "SELECT razonsocial + ' -------' + ' Saldo anterior =  " . $_SESSION['glo_saldo_anterior'] . " ' + ' Mov. Entrada= " . $_SESSION['glo_cant_pos'] . " ' + ' Mov. Salidas = " . $_SESSION['glo_cant_neg'] . " ' + ' Saldo actual = " . $_SESSION['glo_cant_saldo1'] . " '  FROM centrocostos where codigoempresa = $centro_costo order by razonsocial" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
      { 
          $nm_comando = "SELECT concat(razonsocial, ' -------' , ' Saldo anterior =  " . $_SESSION['glo_saldo_anterior'] . " ', ' Mov. Entrada= " . $_SESSION['glo_cant_pos'] . " ', ' Mov. Salidas = " . $_SESSION['glo_cant_neg'] . " ', ' Saldo actual = " . $_SESSION['glo_cant_saldo1'] . " ')  FROM centrocostos where codigoempresa = $centro_costo order by razonsocial" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
      { 
          $nm_comando = "SELECT razonsocial&' -------'&' Saldo anterior =  " . $_SESSION['glo_saldo_anterior'] . " '&' Mov. Entrada= " . $_SESSION['glo_cant_pos'] . " '&' Mov. Salidas = " . $_SESSION['glo_cant_neg'] . " '&' Saldo actual = " . $_SESSION['glo_cant_saldo1'] . " '  FROM centrocostos where codigoempresa = $centro_costo order by razonsocial" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
      { 
          $nm_comando = "SELECT razonsocial||' -------'||' Saldo anterior =  " . $_SESSION['glo_saldo_anterior'] . " '||' Mov. Entrada= " . $_SESSION['glo_cant_pos'] . " '||' Mov. Salidas = " . $_SESSION['glo_cant_neg'] . " '||' Saldo actual = " . $_SESSION['glo_cant_saldo1'] . " '  FROM centrocostos where codigoempresa = $centro_costo order by razonsocial" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nm_comando = "SELECT razonsocial + ' -------' + ' Saldo anterior =  " . $_SESSION['glo_saldo_anterior'] . " ' + ' Mov. Entrada= " . $_SESSION['glo_cant_pos'] . " ' + ' Mov. Salidas = " . $_SESSION['glo_cant_neg'] . " ' + ' Saldo actual = " . $_SESSION['glo_cant_saldo1'] . " '  FROM centrocostos where codigoempresa = $centro_costo order by razonsocial" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
      { 
          $nm_comando = "SELECT razonsocial||' -------'||' Saldo anterior =  " . $_SESSION['glo_saldo_anterior'] . " '||' Mov. Entrada= " . $_SESSION['glo_cant_pos'] . " '||' Mov. Salidas = " . $_SESSION['glo_cant_neg'] . " '||' Saldo actual = " . $_SESSION['glo_cant_saldo1'] . " '  FROM centrocostos where codigoempresa = $centro_costo order by razonsocial" ; 
      } 
      else 
      { 
          $nm_comando = "SELECT razonsocial||' -------'||' Saldo anterior =  " . $_SESSION['glo_saldo_anterior'] . " '||' Mov. Entrada= " . $_SESSION['glo_cant_pos'] . " '||' Mov. Salidas = " . $_SESSION['glo_cant_neg'] . " '||' Saldo actual = " . $_SESSION['glo_cant_saldo1'] . " '  FROM centrocostos where codigoempresa = $centro_costo order by razonsocial" ; 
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
   function lookup_centro_costo_articulos_articulos(&$conteudo , $articulos) 
   {   
      static $save_conteudo = "" ; 
      static $save_conteudo1 = "" ; 
      $tst_cache = $articulos; 
      if ($tst_cache === $save_conteudo && $conteudo != "&nbsp;") 
      { 
          $conteudo = $save_conteudo1 ; 
          return ; 
      } 
      $save_conteudo = $tst_cache ; 
      if (trim($articulos) === "" || trim($articulos) == "&nbsp;" || trim($articulos) === "" || trim($articulos) == "&nbsp;" || trim($articulos) === "" || trim($articulos) == "&nbsp;" || trim($articulos) === "" || trim($articulos) == "&nbsp;" || trim($articulos) === "" || trim($articulos) == "&nbsp;" || trim($articulos) === "" || trim($articulos) == "&nbsp;" || trim($articulos) === "" || trim($articulos) == "&nbsp;" || trim($articulos) === "" || trim($articulos) == "&nbsp;" || trim($articulos) === "" || trim($articulos) == "&nbsp;")
      { 
          $conteudo = "&nbsp;";
          $save_conteudo  = ""; 
          $save_conteudo1 = ""; 
          return ; 
      } 
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nm_comando = "SELECT referencia_anter + ' ' + nombre  FROM articulo where idarticulo = $articulos order by referencia_anter, nombre" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
      { 
          $nm_comando = "SELECT concat(referencia_anter,' ', nombre)  FROM articulo where idarticulo = $articulos order by referencia_anter, nombre" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
      { 
          $nm_comando = "SELECT referencia_anter&' '&nombre  FROM articulo where idarticulo = $articulos order by referencia_anter, nombre" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
      { 
          $nm_comando = "SELECT referencia_anter||' '||nombre  FROM articulo where idarticulo = $articulos order by referencia_anter, nombre" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nm_comando = "SELECT convert(char,referencia_anter) + ' ' + nombre  FROM articulo where idarticulo = $articulos order by referencia_anter, nombre" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
      { 
          $nm_comando = "SELECT char(referencia_anter)||' '||nombre  FROM articulo where idarticulo = $articulos order by referencia_anter, nombre" ; 
      } 
      else 
      { 
          $nm_comando = "SELECT referencia_anter||' '||nombre  FROM articulo where idarticulo = $articulos order by referencia_anter, nombre" ; 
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
