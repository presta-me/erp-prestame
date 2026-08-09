<?php
class grid_requisicion_personal_lookup
{
//  
   function lookup_cargo_solicitud(&$conteudo , $cargo_solicitud) 
   {   
      static $save_conteudo = "" ; 
      static $save_conteudo1 = "" ; 
      $tst_cache = $cargo_solicitud; 
      if ($tst_cache === $save_conteudo && $conteudo != "&nbsp;") 
      { 
          $conteudo = $save_conteudo1 ; 
          return ; 
      } 
      $save_conteudo = $tst_cache ; 
      if (trim($cargo_solicitud) === "" || trim($cargo_solicitud) == "&nbsp;")
      { 
          $conteudo = "&nbsp;";
          $save_conteudo  = ""; 
          $save_conteudo1 = ""; 
          return ; 
      } 
      $nm_comando = "select Nombre from cargos where id_cargo = $cargo_solicitud order by Nombre" ; 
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
   function lookup_lugar_trabajo_sede(&$conteudo) 
   {   
      static $save_conteudo = "" ; 
      static $save_conteudo1 = "" ; 
      $tst_cache = $conteudo; 
      if ($tst_cache === $save_conteudo && $conteudo != "&nbsp;") 
      { 
          $conteudo = $save_conteudo1 ; 
          return ; 
      } 
      $save_conteudo = $tst_cache ; 
      $nm_comando = "select codigoempresa, razonsocial from centrocostos order by razonsocial" ; 
      $conteudo = "" ; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      if ($rx = $this->Db->Execute($nm_comando)) 
      { 
          if (isset($rx->fields[0]))  
          { 
              $rx->fields[0] = str_replace(',', '.', $rx->fields[0]); 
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
   function lookup_disponibilidad(&$disponibilidad) 
   {
      $conteudo = "" ; 
      if ($disponibilidad == "1")
      { 
          $conteudo = "MEDIO TIEMPO";
      } 
      if ($disponibilidad == "2")
      { 
          $conteudo = "TIEMPO COMPLETO";
      } 
      if (!empty($conteudo)) 
      { 
          $disponibilidad = $conteudo; 
      } 
   }  
//  
   function lookup_tiempo_contrato(&$conteudo , $tiempo_contrato) 
   {   
      static $save_conteudo = "" ; 
      static $save_conteudo1 = "" ; 
      $tst_cache = $tiempo_contrato; 
      if ($tst_cache === $save_conteudo && $conteudo != "&nbsp;") 
      { 
          $conteudo = $save_conteudo1 ; 
          return ; 
      } 
      $save_conteudo = $tst_cache ; 
      if (trim($tiempo_contrato) === "" || trim($tiempo_contrato) == "&nbsp;")
      { 
          $conteudo = "&nbsp;";
          $save_conteudo  = ""; 
          $save_conteudo1 = ""; 
          return ; 
      } 
      $nm_comando = "select descripcion from tipo_contrato where id = $tiempo_contrato order by descripcion" ; 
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
   function lookup_aprobada(&$aprobada) 
   {
      $conteudo = "" ; 
      if ($aprobada == "0")
      { 
          $conteudo = "NO";
      } 
      if ($aprobada == "1")
      { 
          $conteudo = "SI";
      } 
      if (!empty($conteudo)) 
      { 
          $aprobada = $conteudo; 
      } 
   }  
//  
   function lookup_edad(&$edad) 
   {
      $conteudo = "" ; 
      if ($edad == "1")
      { 
          $conteudo = "18 A 25";
      } 
      if ($edad == "2")
      { 
          $conteudo = "26 A 30";
      } 
      if ($edad == "3")
      { 
          $conteudo = "31 A 35";
      } 
      if ($edad == "4")
      { 
          $conteudo = "36 A 40";
      } 
      if ($edad == "5")
      { 
          $conteudo = "41 A 55";
      } 
      if ($edad == "6")
      { 
          $conteudo = "56 O MAS";
      } 
      if (!empty($conteudo)) 
      { 
          $edad = $conteudo; 
      } 
   }  
}
?>
