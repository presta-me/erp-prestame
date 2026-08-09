<?php
class grid_tmp_archivo_plano_subgrupos_lookup
{
//  
   function lookup_id_grupo(&$conteudo , $id_grupo) 
   {   
      static $save_conteudo = "" ; 
      static $save_conteudo1 = "" ; 
      $tst_cache = $id_grupo; 
      if ($tst_cache === $save_conteudo && $conteudo != "&nbsp;") 
      { 
          $conteudo = $save_conteudo1 ; 
          return ; 
      } 
      $save_conteudo = $tst_cache ; 
      if (trim($id_grupo) === "" || trim($id_grupo) == "&nbsp;")
      { 
          $conteudo = "&nbsp;";
          $save_conteudo  = ""; 
          $save_conteudo1 = ""; 
          return ; 
      } 
      $nm_comando = "select nombre from grupo where idgrupo = $id_grupo order by nombre" ; 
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
   function lookup_linea_negocio(&$conteudo , $linea_negocio) 
   {   
      static $save_conteudo = "" ; 
      static $save_conteudo1 = "" ; 
      $tst_cache = $linea_negocio; 
      if ($tst_cache === $save_conteudo && $conteudo != "&nbsp;") 
      { 
          $conteudo = $save_conteudo1 ; 
          return ; 
      } 
      $save_conteudo = $tst_cache ; 
      if (trim($linea_negocio) === "" || trim($linea_negocio) == "&nbsp;" || trim($linea_negocio) === "" || trim($linea_negocio) == "&nbsp;" || trim($linea_negocio) === "" || trim($linea_negocio) == "&nbsp;" || trim($linea_negocio) === "" || trim($linea_negocio) == "&nbsp;" || trim($linea_negocio) === "" || trim($linea_negocio) == "&nbsp;" || trim($linea_negocio) === "" || trim($linea_negocio) == "&nbsp;" || trim($linea_negocio) === "" || trim($linea_negocio) == "&nbsp;" || trim($linea_negocio) === "" || trim($linea_negocio) == "&nbsp;" || trim($linea_negocio) === "" || trim($linea_negocio) == "&nbsp;")
      { 
          $conteudo = "&nbsp;";
          $save_conteudo  = ""; 
          $save_conteudo1 = ""; 
          return ; 
      } 
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nm_comando = "SELECT codigoempresa + ' - ' + razonsocial  FROM empresa where codigoempresa = $linea_negocio order by codigoempresa, ' - ', razonsocial" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
      { 
          $nm_comando = "SELECT concat(codigoempresa, ' - ', razonsocial)  FROM empresa where codigoempresa = $linea_negocio order by codigoempresa, ' - ', razonsocial" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
      { 
          $nm_comando = "SELECT codigoempresa&' - '&razonsocial  FROM empresa where codigoempresa = $linea_negocio order by codigoempresa, ' - ', razonsocial" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
      { 
          $nm_comando = "SELECT codigoempresa||' - '||razonsocial  FROM empresa where codigoempresa = $linea_negocio order by codigoempresa, ' - ', razonsocial" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nm_comando = "SELECT convert(char,codigoempresa) + ' - ' + razonsocial  FROM empresa where codigoempresa = $linea_negocio order by codigoempresa, ' - ', razonsocial" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
      { 
          $nm_comando = "SELECT char(codigoempresa)||' - '||razonsocial  FROM empresa where codigoempresa = $linea_negocio order by codigoempresa, ' - ', razonsocial" ; 
      } 
      else 
      { 
          $nm_comando = "SELECT codigoempresa||' - '||razonsocial  FROM empresa where codigoempresa = $linea_negocio order by codigoempresa, ' - ', razonsocial" ; 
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
