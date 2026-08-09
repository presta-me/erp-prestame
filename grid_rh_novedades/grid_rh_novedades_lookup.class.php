<?php
class grid_rh_novedades_lookup
{
//  
   function lookup_tipo_novedad(&$tipo_novedad) 
   {
      $conteudo = "" ; 
      if ($tipo_novedad == "1")
      { 
          $conteudo = "Pago";
      } 
      if ($tipo_novedad == "2")
      { 
          $conteudo = "Descuento";
      } 
      if (!empty($conteudo)) 
      { 
          $tipo_novedad = $conteudo; 
      } 
   }  
//  
   function lookup_periodicidad(&$periodicidad) 
   {
      $conteudo = "" ; 
      if ($periodicidad == "1")
      { 
          $conteudo = "Fijo";
      } 
      if ($periodicidad == "0")
      { 
          $conteudo = "Variable";
      } 
      if (!empty($conteudo)) 
      { 
          $periodicidad = $conteudo; 
      } 
   }  
//  
   function lookup_con_dian(&$conteudo , $con_dian) 
   {   
      static $save_conteudo = "" ; 
      static $save_conteudo1 = "" ; 
      $tst_cache = $con_dian; 
      if ($tst_cache === $save_conteudo && $conteudo != "&nbsp;") 
      { 
          $conteudo = $save_conteudo1 ; 
          return ; 
      } 
      $save_conteudo = $tst_cache ; 
      if (trim($con_dian) === "" || trim($con_dian) == "&nbsp;")
      { 
          $conteudo = "&nbsp;";
          $save_conteudo  = ""; 
          $save_conteudo1 = ""; 
          return ; 
      } 
      $nm_comando = "select descripcion from rh_novedades_dian where id = $con_dian order by descripcion" ; 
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
