<?php
class gs_grid_consulta_facturacion_lookup
{
//  
   function lookup_paciente(&$conteudo , $paciente) 
   {   
      static $save_conteudo = "" ; 
      static $save_conteudo1 = "" ; 
      $tst_cache = $paciente; 
      if ($tst_cache === $save_conteudo && $conteudo != "&nbsp;") 
      { 
          $conteudo = $save_conteudo1 ; 
          return ; 
      } 
      $save_conteudo = $tst_cache ; 
      if (trim($paciente) === "" || trim($paciente) == "&nbsp;")
      { 
          $conteudo = "&nbsp;";
          $save_conteudo  = ""; 
          $save_conteudo1 = ""; 
          return ; 
      } 
      $nm_comando = "select razon_social from clientes where id_cliente = $paciente order by razon_social" ; 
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
   function lookup_convenio(&$conteudo , $convenio) 
   {   
      static $save_conteudo = "" ; 
      static $save_conteudo1 = "" ; 
      $tst_cache = $convenio; 
      if ($tst_cache === $save_conteudo && $conteudo != "&nbsp;") 
      { 
          $conteudo = $save_conteudo1 ; 
          return ; 
      } 
      $save_conteudo = $tst_cache ; 
      if (trim($convenio) === "" || trim($convenio) == "&nbsp;" || trim($convenio) === "" || trim($convenio) == "&nbsp;" || trim($convenio) === "" || trim($convenio) == "&nbsp;" || trim($convenio) === "" || trim($convenio) == "&nbsp;" || trim($convenio) === "" || trim($convenio) == "&nbsp;" || trim($convenio) === "" || trim($convenio) == "&nbsp;" || trim($convenio) === "" || trim($convenio) == "&nbsp;" || trim($convenio) === "" || trim($convenio) == "&nbsp;" || trim($convenio) === "" || trim($convenio) == "&nbsp;")
      { 
          $conteudo = "&nbsp;";
          $save_conteudo  = ""; 
          $save_conteudo1 = ""; 
          return ; 
      } 
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nm_comando = "SELECT identificacion + razon_social  FROM clientes where id_cliente = $convenio order by identificacion, razon_social" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
      { 
          $nm_comando = "SELECT concat(identificacion, razon_social)  FROM clientes where id_cliente = $convenio order by identificacion, razon_social" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
      { 
          $nm_comando = "SELECT identificacion&razon_social  FROM clientes where id_cliente = $convenio order by identificacion, razon_social" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
      { 
          $nm_comando = "SELECT identificacion||razon_social  FROM clientes where id_cliente = $convenio order by identificacion, razon_social" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nm_comando = "SELECT identificacion + razon_social  FROM clientes where id_cliente = $convenio order by identificacion, razon_social" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
      { 
          $nm_comando = "SELECT identificacion||razon_social  FROM clientes where id_cliente = $convenio order by identificacion, razon_social" ; 
      } 
      else 
      { 
          $nm_comando = "SELECT identificacion||razon_social  FROM clientes where id_cliente = $convenio order by identificacion, razon_social" ; 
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
   function lookup_id_portafolio(&$conteudo , $id_portafolio) 
   {   
      static $save_conteudo = "" ; 
      static $save_conteudo1 = "" ; 
      $tst_cache = $id_portafolio; 
      if ($tst_cache === $save_conteudo && $conteudo != "&nbsp;") 
      { 
          $conteudo = $save_conteudo1 ; 
          return ; 
      } 
      $save_conteudo = $tst_cache ; 
      if (trim($id_portafolio) === "" || trim($id_portafolio) == "&nbsp;" || trim($id_portafolio) === "" || trim($id_portafolio) == "&nbsp;" || trim($id_portafolio) === "" || trim($id_portafolio) == "&nbsp;" || trim($id_portafolio) === "" || trim($id_portafolio) == "&nbsp;" || trim($id_portafolio) === "" || trim($id_portafolio) == "&nbsp;" || trim($id_portafolio) === "" || trim($id_portafolio) == "&nbsp;" || trim($id_portafolio) === "" || trim($id_portafolio) == "&nbsp;" || trim($id_portafolio) === "" || trim($id_portafolio) == "&nbsp;" || trim($id_portafolio) === "" || trim($id_portafolio) == "&nbsp;")
      { 
          $conteudo = "&nbsp;";
          $save_conteudo  = ""; 
          $save_conteudo1 = ""; 
          return ; 
      } 
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nm_comando = "SELECT referencia_anter + ' ' + nombre + ' ' + parte_numero  FROM articulo where idarticulo = $id_portafolio order by referencia_anter, nombre, parte_numero" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
      { 
          $nm_comando = "SELECT concat(referencia_anter,' ', nombre,' ', parte_numero)  FROM articulo where idarticulo = $id_portafolio order by referencia_anter, nombre, parte_numero" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
      { 
          $nm_comando = "SELECT referencia_anter&' '&nombre&' '&parte_numero  FROM articulo where idarticulo = $id_portafolio order by referencia_anter, nombre, parte_numero" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
      { 
          $nm_comando = "SELECT referencia_anter||' '||nombre||' '||parte_numero  FROM articulo where idarticulo = $id_portafolio order by referencia_anter, nombre, parte_numero" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nm_comando = "SELECT convert(char,referencia_anter) + ' ' + nombre + ' ' + parte_numero  FROM articulo where idarticulo = $id_portafolio order by referencia_anter, nombre, parte_numero" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
      { 
          $nm_comando = "SELECT char(referencia_anter)||' '||nombre||' '||parte_numero  FROM articulo where idarticulo = $id_portafolio order by referencia_anter, nombre, parte_numero" ; 
      } 
      else 
      { 
          $nm_comando = "SELECT referencia_anter||' '||nombre||' '||parte_numero  FROM articulo where idarticulo = $id_portafolio order by referencia_anter, nombre, parte_numero" ; 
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
   function lookup_estado(&$estado) 
   {
      $conteudo = "" ; 
      if ($estado == "0")
      { 
          $conteudo = "SIN FINALIZAR";
      } 
      if ($estado == "1")
      { 
          $conteudo = "FINALIZADA";
      } 
      if (!empty($conteudo)) 
      { 
          $estado = $conteudo; 
      } 
   }  
}
?>
