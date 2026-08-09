<?php
class grid_flota_vehiculos_historial_lookup
{
//  
   function lookup_vehiculos_id(&$conteudo , $vehiculos_id) 
   {   
      static $save_conteudo = "" ; 
      static $save_conteudo1 = "" ; 
      $tst_cache = $vehiculos_id; 
      if ($tst_cache === $save_conteudo && $conteudo != "&nbsp;") 
      { 
          $conteudo = $save_conteudo1 ; 
          return ; 
      } 
      $save_conteudo = $tst_cache ; 
      if (trim($vehiculos_id) === "" || trim($vehiculos_id) == "&nbsp;")
      { 
          $conteudo = "&nbsp;";
          $save_conteudo  = ""; 
          $save_conteudo1 = ""; 
          return ; 
      } 
      $nm_comando = "select placa from vehiculos where id_vehiculo = $vehiculos_id order by placa" ; 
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
   function lookup_conductores_id(&$conteudo , $conductores_id) 
   {   
      static $save_conteudo = "" ; 
      static $save_conteudo1 = "" ; 
      $tst_cache = $conductores_id; 
      if ($tst_cache === $save_conteudo && $conteudo != "&nbsp;") 
      { 
          $conteudo = $save_conteudo1 ; 
          return ; 
      } 
      $save_conteudo = $tst_cache ; 
      if (trim($conductores_id) === "" || trim($conductores_id) == "&nbsp;")
      { 
          $conteudo = "Sin conductor"; 
          $save_conteudo  = ""; 
          $save_conteudo1 = ""; 
          return ; 
      } 
      $nm_comando = "select CONCAT(identificacion, ' - ', primer_nom, ' ', primer_apell) from clientes where id_cliente = $conductores_id order by identificacion, ' - ', primer_nom, ' ', primer_apell" ; 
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
      if ($conteudo == "")  
      { 
          $conteudo = "Sin conductor"; 
          $save_conteudo1 = $conteudo ; 
      } 
   }  
//  
   function lookup_estados(&$estados) 
   {
      $conteudo = "" ; 
      if ($estados == "1")
      { 
          $conteudo = "Disponible";
      } 
      if ($estados == "2")
      { 
          $conteudo = "Operación";
      } 
      if ($estados == "3")
      { 
          $conteudo = "	 No Disponible Falla Mecánica";
      } 
      if ($estados == "4")
      { 
          $conteudo = "	 No Disponible Accidente";
      } 
      if ($estados == "5")
      { 
          $conteudo = "No Disponible Inmovilización";
      } 
      if ($estados == "6")
      { 
          $conteudo = "No disponible doc. Legal";
      } 
      if (!empty($conteudo)) 
      { 
          $estados = $conteudo; 
      } 
   }  
}
?>
