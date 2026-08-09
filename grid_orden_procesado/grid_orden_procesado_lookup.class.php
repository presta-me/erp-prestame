<?php
class grid_orden_procesado_lookup
{
//  
   function lookup_nom_producto(&$conteudo , $nom_producto) 
   {   
      static $save_conteudo = "" ; 
      static $save_conteudo1 = "" ; 
      $tst_cache = $nom_producto; 
      if ($tst_cache === $save_conteudo && $conteudo != "&nbsp;") 
      { 
          $conteudo = $save_conteudo1 ; 
          return ; 
      } 
      $save_conteudo = $tst_cache ; 
      if (trim($nom_producto) === "" || trim($nom_producto) == "&nbsp;" || trim($nom_producto) === "" || trim($nom_producto) == "&nbsp;" || trim($nom_producto) === "" || trim($nom_producto) == "&nbsp;" || trim($nom_producto) === "" || trim($nom_producto) == "&nbsp;" || trim($nom_producto) === "" || trim($nom_producto) == "&nbsp;" || trim($nom_producto) === "" || trim($nom_producto) == "&nbsp;" || trim($nom_producto) === "" || trim($nom_producto) == "&nbsp;" || trim($nom_producto) === "" || trim($nom_producto) == "&nbsp;" || trim($nom_producto) === "" || trim($nom_producto) == "&nbsp;")
      { 
          $conteudo = "&nbsp;";
          $save_conteudo  = ""; 
          $save_conteudo1 = ""; 
          return ; 
      } 
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nm_comando = "SELECT referencia_anter + ' - ' + nombre  FROM articulo where idarticulo = $nom_producto order by referencia_anter, nombre" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
      { 
          $nm_comando = "SELECT concat(referencia_anter,' - ', nombre)  FROM articulo where idarticulo = $nom_producto order by referencia_anter, nombre" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
      { 
          $nm_comando = "SELECT referencia_anter&' - '&nombre  FROM articulo where idarticulo = $nom_producto order by referencia_anter, nombre" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
      { 
          $nm_comando = "SELECT referencia_anter||' - '||nombre  FROM articulo where idarticulo = $nom_producto order by referencia_anter, nombre" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nm_comando = "SELECT referencia_anter + ' - ' + nombre  FROM articulo where idarticulo = $nom_producto order by referencia_anter, nombre" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
      { 
          $nm_comando = "SELECT referencia_anter||' - '||nombre  FROM articulo where idarticulo = $nom_producto order by referencia_anter, nombre" ; 
      } 
      else 
      { 
          $nm_comando = "SELECT referencia_anter||' - '||nombre  FROM articulo where idarticulo = $nom_producto order by referencia_anter, nombre" ; 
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
          $conteudo = "FINALIZADO";
      } 
      if (!empty($conteudo)) 
      { 
          $estado = $conteudo; 
      } 
   }  
}
?>
