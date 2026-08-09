<?php
class grid_factura_seriales_lookup
{
//  
   function lookup_documento(&$conteudo , $documento) 
   {   
      static $save_conteudo = "" ; 
      static $save_conteudo1 = "" ; 
      $tst_cache = $documento; 
      if ($tst_cache === $save_conteudo && $conteudo != "&nbsp;") 
      { 
          $conteudo = $save_conteudo1 ; 
          return ; 
      } 
      $save_conteudo = $tst_cache ; 
      if (trim($documento) === "" || trim($documento) == "&nbsp;")
      { 
          $conteudo = "&nbsp;";
          $save_conteudo  = ""; 
          $save_conteudo1 = ""; 
          return ; 
      } 
      $nm_comando = "select doc_factura from factura_caja where id_t = $documento order by doc_factura" ; 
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
   function lookup_id_bodeguero(&$conteudo , $id_bodeguero) 
   {   
      static $save_conteudo = "" ; 
      static $save_conteudo1 = "" ; 
      $tst_cache = $id_bodeguero; 
      if ($tst_cache === $save_conteudo && $conteudo != "&nbsp;") 
      { 
          $conteudo = $save_conteudo1 ; 
          return ; 
      } 
      $save_conteudo = $tst_cache ; 
      if (trim($id_bodeguero) === "" || trim($id_bodeguero) == "&nbsp;" || trim($id_bodeguero) === "" || trim($id_bodeguero) == "&nbsp;" || trim($id_bodeguero) === "" || trim($id_bodeguero) == "&nbsp;" || trim($id_bodeguero) === "" || trim($id_bodeguero) == "&nbsp;" || trim($id_bodeguero) === "" || trim($id_bodeguero) == "&nbsp;" || trim($id_bodeguero) === "" || trim($id_bodeguero) == "&nbsp;" || trim($id_bodeguero) === "" || trim($id_bodeguero) == "&nbsp;" || trim($id_bodeguero) === "" || trim($id_bodeguero) == "&nbsp;" || trim($id_bodeguero) === "" || trim($id_bodeguero) == "&nbsp;")
      { 
          $conteudo = "&nbsp;";
          $save_conteudo  = ""; 
          $save_conteudo1 = ""; 
          return ; 
      } 
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nm_comando = "SELECT primer_nombre + ' ' + primer_apellido  FROM empleados where id_t = $id_bodeguero order by primer_nombre, primer_apellido" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
      { 
          $nm_comando = "SELECT concat(primer_nombre,' ',primer_apellido)  FROM empleados where id_t = $id_bodeguero order by primer_nombre, primer_apellido" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
      { 
          $nm_comando = "SELECT primer_nombre&' '&primer_apellido  FROM empleados where id_t = $id_bodeguero order by primer_nombre, primer_apellido" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
      { 
          $nm_comando = "SELECT primer_nombre||' '||primer_apellido  FROM empleados where id_t = $id_bodeguero order by primer_nombre, primer_apellido" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nm_comando = "SELECT primer_nombre + ' ' + primer_apellido  FROM empleados where id_t = $id_bodeguero order by primer_nombre, primer_apellido" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
      { 
          $nm_comando = "SELECT primer_nombre||' '||primer_apellido  FROM empleados where id_t = $id_bodeguero order by primer_nombre, primer_apellido" ; 
      } 
      else 
      { 
          $nm_comando = "SELECT primer_nombre||' '||primer_apellido  FROM empleados where id_t = $id_bodeguero order by primer_nombre, primer_apellido" ; 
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
   function lookup_id_cajero(&$conteudo , $id_cajero) 
   {   
      static $save_conteudo = "" ; 
      static $save_conteudo1 = "" ; 
      $tst_cache = $id_cajero; 
      if ($tst_cache === $save_conteudo && $conteudo != "&nbsp;") 
      { 
          $conteudo = $save_conteudo1 ; 
          return ; 
      } 
      $save_conteudo = $tst_cache ; 
      if (trim($id_cajero) === "" || trim($id_cajero) == "&nbsp;" || trim($id_cajero) === "" || trim($id_cajero) == "&nbsp;" || trim($id_cajero) === "" || trim($id_cajero) == "&nbsp;" || trim($id_cajero) === "" || trim($id_cajero) == "&nbsp;" || trim($id_cajero) === "" || trim($id_cajero) == "&nbsp;" || trim($id_cajero) === "" || trim($id_cajero) == "&nbsp;" || trim($id_cajero) === "" || trim($id_cajero) == "&nbsp;" || trim($id_cajero) === "" || trim($id_cajero) == "&nbsp;" || trim($id_cajero) === "" || trim($id_cajero) == "&nbsp;")
      { 
          $conteudo = "&nbsp;";
          $save_conteudo  = ""; 
          $save_conteudo1 = ""; 
          return ; 
      } 
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nm_comando = "SELECT primer_nombre + primer_apellido + segundo_apellido  FROM empleados where id_t = $id_cajero order by primer_nombre, primer_apellido, segundo_apellido" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
      { 
          $nm_comando = "SELECT concat(primer_nombre, primer_apellido, segundo_apellido)  FROM empleados where id_t = $id_cajero order by primer_nombre, primer_apellido, segundo_apellido" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
      { 
          $nm_comando = "SELECT primer_nombre&primer_apellido&segundo_apellido  FROM empleados where id_t = $id_cajero order by primer_nombre, primer_apellido, segundo_apellido" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
      { 
          $nm_comando = "SELECT primer_nombre||primer_apellido||segundo_apellido  FROM empleados where id_t = $id_cajero order by primer_nombre, primer_apellido, segundo_apellido" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nm_comando = "SELECT primer_nombre + primer_apellido + segundo_apellido  FROM empleados where id_t = $id_cajero order by primer_nombre, primer_apellido, segundo_apellido" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
      { 
          $nm_comando = "SELECT primer_nombre||primer_apellido||segundo_apellido  FROM empleados where id_t = $id_cajero order by primer_nombre, primer_apellido, segundo_apellido" ; 
      } 
      else 
      { 
          $nm_comando = "SELECT primer_nombre||primer_apellido||segundo_apellido  FROM empleados where id_t = $id_cajero order by primer_nombre, primer_apellido, segundo_apellido" ; 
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
      if ($estado == "1")
      { 
          $conteudo = "SIN SERIALIZAR";
      } 
      if ($estado == "2")
      { 
          $conteudo = "SERIALIZADA";
      } 
      if ($estado == "3")
      { 
          $conteudo = "FACTURADA";
      } 
      if ($estado == "4")
      { 
          $conteudo = "ANULADA";
      } 
      if (!empty($conteudo)) 
      { 
          $estado = $conteudo; 
      } 
   }  
}
?>
