<?php
class grid_resoluciones_lookup
{
//  
   function lookup_idcentrocosto(&$conteudo , $idcentrocosto) 
   {   
      static $save_conteudo = "" ; 
      static $save_conteudo1 = "" ; 
      $tst_cache = $idcentrocosto; 
      if ($tst_cache === $save_conteudo && $conteudo != "&nbsp;") 
      { 
          $conteudo = $save_conteudo1 ; 
          return ; 
      } 
      $save_conteudo = $tst_cache ; 
      if (trim($idcentrocosto) === "" || trim($idcentrocosto) == "&nbsp;")
      { 
          $conteudo = "&nbsp;";
          $save_conteudo  = ""; 
          $save_conteudo1 = ""; 
          return ; 
      } 
      $nm_comando = "select razonsocial from centrocostos where codigoempresa = $idcentrocosto order by razonsocial" ; 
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
   function lookup_movimiento(&$movimiento) 
   {
      $conteudo = "" ; 
      if ($movimiento == "5")
      { 
          $conteudo = "VENTA CONTADO";
      } 
      if ($movimiento == "6")
      { 
          $conteudo = "VENTA CREDITO";
      } 
      if ($movimiento == "99")
      { 
          $conteudo = "AMBAS VENTAS";
      } 
      if ($movimiento == "3")
      { 
          $conteudo = "NOTA CREDITO";
      } 
      if ($movimiento == "4")
      { 
          $conteudo = "NOTA DEDITO";
      } 
      if ($movimiento == "7")
      { 
          $conteudo = "CONTINGENCIA";
      } 
      if ($movimiento == "8")
      { 
          $conteudo = "DOC. EQUIVALENTE COMPRA";
      } 
      if ($movimiento == "9")
      { 
          $conteudo = "EVENTOS RECEPCION";
      } 
      if ($movimiento == "10")
      { 
          $conteudo = "NOTA AJUSTE DOC. SOPORTE ";
      } 
      if (!empty($conteudo)) 
      { 
          $movimiento = $conteudo; 
      } 
   }  
//  
   function lookup_res_electronica(&$res_electronica) 
   {
      $conteudo = "" ; 
      if ($res_electronica == "1")
      { 
          $conteudo = "DOC. ELECTRONICO";
      } 
      if ($res_electronica == "2")
      { 
          $conteudo = "POS";
      } 
      if ($res_electronica == "3")
      { 
          $conteudo = "POR COMPUTADOR";
      } 
      if ($res_electronica == "4")
      { 
          $conteudo = "PAPEL";
      } 
      if (!empty($conteudo)) 
      { 
          $res_electronica = $conteudo; 
      } 
   }  
//  
   function lookup_es_pos_electronico(&$es_pos_electronico) 
   {
      $conteudo = "" ; 
      if ($es_pos_electronico == "1")
      { 
          $conteudo = "SI";
      } 
      if ($es_pos_electronico == "0")
      { 
          $conteudo = "NO";
      } 
      if (!empty($conteudo)) 
      { 
          $es_pos_electronico = $conteudo; 
      } 
   }  
}
?>
