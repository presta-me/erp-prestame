<?php
class grid_asientos_1_lookup
{
//  
   function lookup_sc_free_group_by_valor_rete(&$conteudo , $valor_rete) 
   {   
      static $save_conteudo = "" ; 
      static $save_conteudo1 = "" ; 
      $tst_cache = $valor_rete; 
      if ($tst_cache === $save_conteudo && $conteudo != "&nbsp;") 
      { 
          $conteudo = $save_conteudo1 ; 
          return ; 
      } 
      $save_conteudo = $tst_cache ; 
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nm_comando = "SELECT porcentaje + ' ' + descripcion  FROM tipo_retenciones where id = " . substr($this->Db->qstr($valor_rete), 1 , -1) . " order by porcentaje, descripcion" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
      { 
          $nm_comando = "SELECT concat(porcentaje,' ', descripcion)  FROM tipo_retenciones where id = " . substr($this->Db->qstr($valor_rete), 1 , -1) . " order by porcentaje, descripcion" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
      { 
          $nm_comando = "SELECT porcentaje&' '&descripcion  FROM tipo_retenciones where id = " . substr($this->Db->qstr($valor_rete), 1 , -1) . " order by porcentaje, descripcion" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
      { 
          $nm_comando = "SELECT porcentaje||' '||descripcion  FROM tipo_retenciones where id = " . substr($this->Db->qstr($valor_rete), 1 , -1) . " order by porcentaje, descripcion" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nm_comando = "SELECT convert(char,porcentaje) + ' ' + descripcion  FROM tipo_retenciones where id = " . substr($this->Db->qstr($valor_rete), 1 , -1) . " order by porcentaje, descripcion" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
      { 
          $nm_comando = "SELECT char(porcentaje)||' '||descripcion  FROM tipo_retenciones where id = " . substr($this->Db->qstr($valor_rete), 1 , -1) . " order by porcentaje, descripcion" ; 
      } 
      else 
      { 
          $nm_comando = "SELECT porcentaje||' '||descripcion  FROM tipo_retenciones where id = " . substr($this->Db->qstr($valor_rete), 1 , -1) . " order by porcentaje, descripcion" ; 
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
   function lookup_sc_free_group_by_valor_iva(&$conteudo , $valor_iva) 
   {   
      static $save_conteudo = "" ; 
      static $save_conteudo1 = "" ; 
      $tst_cache = $valor_iva; 
      if ($tst_cache === $save_conteudo && $conteudo != "&nbsp;") 
      { 
          $conteudo = $save_conteudo1 ; 
          return ; 
      } 
      $save_conteudo = $tst_cache ; 
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nm_comando = "SELECT porcentaje + ' ' + descripcion  FROM tabla_iva where id = " . substr($this->Db->qstr($valor_iva), 1 , -1) . " order by porcentaje, descripcion, cta_contable" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
      { 
          $nm_comando = "SELECT concat(porcentaje,' ', descripcion)  FROM tabla_iva where id = " . substr($this->Db->qstr($valor_iva), 1 , -1) . " order by porcentaje, descripcion, cta_contable" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
      { 
          $nm_comando = "SELECT porcentaje&' '&descripcion  FROM tabla_iva where id = " . substr($this->Db->qstr($valor_iva), 1 , -1) . " order by porcentaje, descripcion, cta_contable" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
      { 
          $nm_comando = "SELECT porcentaje||' '||descripcion  FROM tabla_iva where id = " . substr($this->Db->qstr($valor_iva), 1 , -1) . " order by porcentaje, descripcion, cta_contable" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nm_comando = "SELECT convert(char,porcentaje) + ' ' + descripcion  FROM tabla_iva where id = " . substr($this->Db->qstr($valor_iva), 1 , -1) . " order by porcentaje, descripcion, cta_contable" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
      { 
          $nm_comando = "SELECT char(porcentaje)||' '||descripcion  FROM tabla_iva where id = " . substr($this->Db->qstr($valor_iva), 1 , -1) . " order by porcentaje, descripcion, cta_contable" ; 
      } 
      else 
      { 
          $nm_comando = "SELECT porcentaje||' '||descripcion  FROM tabla_iva where id = " . substr($this->Db->qstr($valor_iva), 1 , -1) . " order by porcentaje, descripcion, cta_contable" ; 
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
