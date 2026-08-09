<?php
class grid_rh_planilla_pila_lookup
{
//  
   function lookup_mes(&$mes) 
   {
      $conteudo = "" ; 
      if ($mes == "01")
      { 
          $conteudo = "ENE";
      } 
      if ($mes == "02")
      { 
          $conteudo = "FEB";
      } 
      if ($mes == "03")
      { 
          $conteudo = "MAR";
      } 
      if ($mes == "04")
      { 
          $conteudo = "ABR";
      } 
      if ($mes == "05")
      { 
          $conteudo = "MAY";
      } 
      if ($mes == "06")
      { 
          $conteudo = "JUN";
      } 
      if ($mes == "07")
      { 
          $conteudo = "JUL";
      } 
      if ($mes == "08")
      { 
          $conteudo = "AGO";
      } 
      if ($mes == "09")
      { 
          $conteudo = "SEP";
      } 
      if ($mes == "10")
      { 
          $conteudo = "OCT";
      } 
      if ($mes == "11")
      { 
          $conteudo = "NOV";
      } 
      if ($mes == "12")
      { 
          $conteudo = "DIC";
      } 
      if (!empty($conteudo)) 
      { 
          $mes = $conteudo; 
      } 
   }  
//  
   function lookup_tipo_movimiento(&$conteudo , $tipo_movimiento) 
   {   
      static $save_conteudo = "" ; 
      static $save_conteudo1 = "" ; 
      $tst_cache = $tipo_movimiento; 
      if ($tst_cache === $save_conteudo && $conteudo != "&nbsp;") 
      { 
          $conteudo = $save_conteudo1 ; 
          return ; 
      } 
      $save_conteudo = $tst_cache ; 
      $nm_comando = "select descripcion from movimientos_form where id = '" . substr($this->Db->qstr($tipo_movimiento), 1 , -1) . "' order by descripcion" ; 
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
          $conteudo = "REGISTRADA";
      } 
      if ($estado == "0")
      { 
          $conteudo = "NO REGISTRADA";
      } 
      if (!empty($conteudo)) 
      { 
          $estado = $conteudo; 
      } 
   }  
}
?>
