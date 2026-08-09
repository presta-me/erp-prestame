<?php
class grid_hotel_reserva_habitaciones_lookup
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
   function lookup_es_principal(&$es_principal) 
   {
      $conteudo = "" ; 
      if ($es_principal == "1")
      { 
          $conteudo = "SI";
      } 
      if ($es_principal == "0")
      { 
          $conteudo = "NO";
      } 
      if (!empty($conteudo)) 
      { 
          $es_principal = $conteudo; 
      } 
   }  
}
?>
