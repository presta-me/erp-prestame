<?php
class grid_tmp_archivo_plano_grupos_1_lookup
{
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
      if (trim($linea_negocio) === "" || trim($linea_negocio) == "&nbsp;")
      { 
          $conteudo = "&nbsp;";
          $save_conteudo  = ""; 
          $save_conteudo1 = ""; 
          return ; 
      } 
      $nm_comando = "select nomcomercial from empresa where codigoempresa = $linea_negocio order by nomcomercial" ; 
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
   function lookup_tipo_articulo(&$conteudo , $tipo_articulo) 
   {   
      static $save_conteudo = "" ; 
      static $save_conteudo1 = "" ; 
      $tst_cache = $tipo_articulo; 
      if ($tst_cache === $save_conteudo && $conteudo != "&nbsp;") 
      { 
          $conteudo = $save_conteudo1 ; 
          return ; 
      } 
      $save_conteudo = $tst_cache ; 
      if (trim($tipo_articulo) === "" || trim($tipo_articulo) == "&nbsp;")
      { 
          $conteudo = "&nbsp;";
          $save_conteudo  = ""; 
          $save_conteudo1 = ""; 
          return ; 
      } 
      $nm_comando = "select descripcion from tipo_articulo where id = $tipo_articulo" ; 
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
   function lookup_ctrl_inventario(&$ctrl_inventario) 
   {
      $conteudo = "" ; 
      if ($ctrl_inventario == "0")
      { 
          $conteudo = "SI";
      } 
      if ($ctrl_inventario == "1")
      { 
          $conteudo = "NO";
      } 
      if (!empty($conteudo)) 
      { 
          $ctrl_inventario = $conteudo; 
      } 
   }  
//  
   function lookup_ctrl_existencia(&$ctrl_existencia) 
   {
      $conteudo = "" ; 
      if ($ctrl_existencia == "1")
      { 
          $conteudo = "Cantidad";
      } 
      if ($ctrl_existencia == "2")
      { 
          $conteudo = "Lote/ Serie No.";
      } 
      if ($ctrl_existencia == "3")
      { 
          $conteudo = "No requiere control";
      } 
      if (!empty($conteudo)) 
      { 
          $ctrl_existencia = $conteudo; 
      } 
   }  
}
?>
