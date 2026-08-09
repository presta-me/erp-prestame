<?php
class grid_hotel_chekin_restaurante_lookup
{
//  
   function lookup_habitacion_id(&$conteudo , $habitacion_id) 
   {   
      static $save_conteudo = "" ; 
      static $save_conteudo1 = "" ; 
      $tst_cache = $habitacion_id; 
      if ($tst_cache === $save_conteudo && $conteudo != "&nbsp;") 
      { 
          $conteudo = $save_conteudo1 ; 
          return ; 
      } 
      $save_conteudo = $tst_cache ; 
      if (trim($habitacion_id) === "" || trim($habitacion_id) == "&nbsp;" || trim($habitacion_id) === "" || trim($habitacion_id) == "&nbsp;" || trim($habitacion_id) === "" || trim($habitacion_id) == "&nbsp;" || trim($habitacion_id) === "" || trim($habitacion_id) == "&nbsp;" || trim($habitacion_id) === "" || trim($habitacion_id) == "&nbsp;" || trim($habitacion_id) === "" || trim($habitacion_id) == "&nbsp;" || trim($habitacion_id) === "" || trim($habitacion_id) == "&nbsp;" || trim($habitacion_id) === "" || trim($habitacion_id) == "&nbsp;" || trim($habitacion_id) === "" || trim($habitacion_id) == "&nbsp;")
      { 
          $conteudo = "&nbsp;";
          $save_conteudo  = ""; 
          $save_conteudo1 = ""; 
          return ; 
      } 
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nm_comando = "SELECT codigo + ' - ' + descripcion  FROM hotel_habitaciones where id = $habitacion_id order by codigo, ' - ', descripcion" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
      { 
          $nm_comando = "SELECT concat(codigo, ' - ', descripcion)  FROM hotel_habitaciones where id = $habitacion_id order by codigo, ' - ', descripcion" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
      { 
          $nm_comando = "SELECT codigo&' - '&descripcion  FROM hotel_habitaciones where id = $habitacion_id order by codigo, ' - ', descripcion" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
      { 
          $nm_comando = "SELECT codigo||' - '||descripcion  FROM hotel_habitaciones where id = $habitacion_id order by codigo, ' - ', descripcion" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nm_comando = "SELECT codigo + ' - ' + descripcion  FROM hotel_habitaciones where id = $habitacion_id order by codigo, ' - ', descripcion" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
      { 
          $nm_comando = "SELECT codigo||' - '||descripcion  FROM hotel_habitaciones where id = $habitacion_id order by codigo, ' - ', descripcion" ; 
      } 
      else 
      { 
          $nm_comando = "SELECT codigo||' - '||descripcion  FROM hotel_habitaciones where id = $habitacion_id order by codigo, ' - ', descripcion" ; 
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
   function lookup_articulo_id(&$conteudo , $articulo_id) 
   {   
      static $save_conteudo = "" ; 
      static $save_conteudo1 = "" ; 
      $tst_cache = $articulo_id; 
      if ($tst_cache === $save_conteudo && $conteudo != "&nbsp;") 
      { 
          $conteudo = $save_conteudo1 ; 
          return ; 
      } 
      $save_conteudo = $tst_cache ; 
      if (trim($articulo_id) === "" || trim($articulo_id) == "&nbsp;" || trim($articulo_id) === "" || trim($articulo_id) == "&nbsp;" || trim($articulo_id) === "" || trim($articulo_id) == "&nbsp;" || trim($articulo_id) === "" || trim($articulo_id) == "&nbsp;" || trim($articulo_id) === "" || trim($articulo_id) == "&nbsp;" || trim($articulo_id) === "" || trim($articulo_id) == "&nbsp;" || trim($articulo_id) === "" || trim($articulo_id) == "&nbsp;" || trim($articulo_id) === "" || trim($articulo_id) == "&nbsp;" || trim($articulo_id) === "" || trim($articulo_id) == "&nbsp;")
      { 
          $conteudo = "&nbsp;";
          $save_conteudo  = ""; 
          $save_conteudo1 = ""; 
          return ; 
      } 
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nm_comando = "SELECT referencia_anter + ' - ' + nombre  FROM articulo where idarticulo = $articulo_id order by referencia_anter, ' - ', nombre" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
      { 
          $nm_comando = "SELECT concat(referencia_anter, ' - ', nombre)  FROM articulo where idarticulo = $articulo_id order by referencia_anter, ' - ', nombre" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
      { 
          $nm_comando = "SELECT referencia_anter&' - '&nombre  FROM articulo where idarticulo = $articulo_id order by referencia_anter, ' - ', nombre" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
      { 
          $nm_comando = "SELECT referencia_anter||' - '||nombre  FROM articulo where idarticulo = $articulo_id order by referencia_anter, ' - ', nombre" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nm_comando = "SELECT referencia_anter + ' - ' + nombre  FROM articulo where idarticulo = $articulo_id order by referencia_anter, ' - ', nombre" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
      { 
          $nm_comando = "SELECT referencia_anter||' - '||nombre  FROM articulo where idarticulo = $articulo_id order by referencia_anter, ' - ', nombre" ; 
      } 
      else 
      { 
          $nm_comando = "SELECT referencia_anter||' - '||nombre  FROM articulo where idarticulo = $articulo_id order by referencia_anter, ' - ', nombre" ; 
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
