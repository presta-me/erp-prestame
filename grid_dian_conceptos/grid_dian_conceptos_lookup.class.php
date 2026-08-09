<?php
class grid_dian_conceptos_lookup
{
//  
   function lookup_formato_id_formato_id(&$conteudo , $formato_id) 
   {   
      static $save_conteudo = "" ; 
      static $save_conteudo1 = "" ; 
      $tst_cache = $formato_id; 
      if ($tst_cache === $save_conteudo && $conteudo != "&nbsp;") 
      { 
          $conteudo = $save_conteudo1 ; 
          return ; 
      } 
      $save_conteudo = $tst_cache ; 
      if (trim($formato_id) === "" || trim($formato_id) == "&nbsp;" || trim($formato_id) === "" || trim($formato_id) == "&nbsp;" || trim($formato_id) === "" || trim($formato_id) == "&nbsp;" || trim($formato_id) === "" || trim($formato_id) == "&nbsp;" || trim($formato_id) === "" || trim($formato_id) == "&nbsp;" || trim($formato_id) === "" || trim($formato_id) == "&nbsp;" || trim($formato_id) === "" || trim($formato_id) == "&nbsp;" || trim($formato_id) === "" || trim($formato_id) == "&nbsp;" || trim($formato_id) === "" || trim($formato_id) == "&nbsp;")
      { 
          $conteudo = "&nbsp;";
          $save_conteudo  = ""; 
          $save_conteudo1 = ""; 
          return ; 
      } 
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nm_comando = "SELECT codigo + ' - ' + descripcion  FROM dian_formatos where id = $formato_id order by codigo, ' - ', descripcion" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
      { 
          $nm_comando = "SELECT concat(codigo, ' - ', descripcion)  FROM dian_formatos where id = $formato_id order by codigo, ' - ', descripcion" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
      { 
          $nm_comando = "SELECT codigo&' - '&descripcion  FROM dian_formatos where id = $formato_id order by codigo, ' - ', descripcion" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
      { 
          $nm_comando = "SELECT codigo||' - '||descripcion  FROM dian_formatos where id = $formato_id order by codigo, ' - ', descripcion" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nm_comando = "SELECT convert(char,codigo) + ' - ' + descripcion  FROM dian_formatos where id = $formato_id order by codigo, ' - ', descripcion" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
      { 
          $nm_comando = "SELECT char(codigo)||' - '||descripcion  FROM dian_formatos where id = $formato_id order by codigo, ' - ', descripcion" ; 
      } 
      else 
      { 
          $nm_comando = "SELECT codigo||' - '||descripcion  FROM dian_formatos where id = $formato_id order by codigo, ' - ', descripcion" ; 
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
