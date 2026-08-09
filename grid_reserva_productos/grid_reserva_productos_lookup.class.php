<?php
class grid_reserva_productos_lookup
{
//  
   function lookup_cliente(&$conteudo , $cliente) 
   {   
      static $save_conteudo = "" ; 
      static $save_conteudo1 = "" ; 
      $tst_cache = $cliente; 
      if ($tst_cache === $save_conteudo && $conteudo != "&nbsp;") 
      { 
          $conteudo = $save_conteudo1 ; 
          return ; 
      } 
      $save_conteudo = $tst_cache ; 
      if (trim($cliente) === "" || trim($cliente) == "&nbsp;" || trim($cliente) === "" || trim($cliente) == "&nbsp;" || trim($cliente) === "" || trim($cliente) == "&nbsp;" || trim($cliente) === "" || trim($cliente) == "&nbsp;" || trim($cliente) === "" || trim($cliente) == "&nbsp;" || trim($cliente) === "" || trim($cliente) == "&nbsp;" || trim($cliente) === "" || trim($cliente) == "&nbsp;" || trim($cliente) === "" || trim($cliente) == "&nbsp;" || trim($cliente) === "" || trim($cliente) == "&nbsp;")
      { 
          $conteudo = "&nbsp;";
          $save_conteudo  = ""; 
          $save_conteudo1 = ""; 
          return ; 
      } 
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nm_comando = "SELECT identificacion + ' - ' + razonsocial  FROM terceros where id = $cliente order by identificacion, ' - ', razonsocial" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
      { 
          $nm_comando = "SELECT concat(identificacion, ' - ', razonsocial)  FROM terceros where id = $cliente order by identificacion, ' - ', razonsocial" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
      { 
          $nm_comando = "SELECT identificacion&' - '&razonsocial  FROM terceros where id = $cliente order by identificacion, ' - ', razonsocial" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
      { 
          $nm_comando = "SELECT identificacion||' - '||razonsocial  FROM terceros where id = $cliente order by identificacion, ' - ', razonsocial" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nm_comando = "SELECT identificacion + ' - ' + razonsocial  FROM terceros where id = $cliente order by identificacion, ' - ', razonsocial" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
      { 
          $nm_comando = "SELECT identificacion||' - '||razonsocial  FROM terceros where id = $cliente order by identificacion, ' - ', razonsocial" ; 
      } 
      else 
      { 
          $nm_comando = "SELECT identificacion||' - '||razonsocial  FROM terceros where id = $cliente order by identificacion, ' - ', razonsocial" ; 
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
   function lookup_tipo_reserva(&$tipo_reserva) 
   {
      $conteudo = "" ; 
      if ($tipo_reserva == "0")
      { 
          $conteudo = "ALQUILER";
      } 
      if ($tipo_reserva == "1")
      { 
          $conteudo = "ALQUILER";
      } 
      if ($tipo_reserva == "2")
      { 
          $conteudo = "VENTA";
      } 
      if (!empty($conteudo)) 
      { 
          $tipo_reserva = $conteudo; 
      } 
   }  
//  
   function lookup_estado(&$estado) 
   {
      $conteudo = "" ; 
      if ($estado == "0")
      { 
          $conteudo = "EN PROCESO";
      } 
      if ($estado == "1")
      { 
          $conteudo = "RESERVADA";
      } 
      if ($estado == "2")
      { 
          $conteudo = "ENTREGADO";
      } 
      if ($estado == "3")
      { 
          $conteudo = "DEVUELTO";
      } 
      if ($estado == "4")
      { 
          $conteudo = "RESERVA CANCELADA";
      } 
      if (!empty($conteudo)) 
      { 
          $estado = $conteudo; 
      } 
   }  
}
?>
