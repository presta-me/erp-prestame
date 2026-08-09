<?php
class grid_comi_meta_ventas_lookup
{
//  
   function lookup_vendedor_id(&$conteudo , $vendedor_id) 
   {   
      static $save_conteudo = "" ; 
      static $save_conteudo1 = "" ; 
      $tst_cache = $vendedor_id; 
      if ($tst_cache === $save_conteudo && $conteudo != "&nbsp;") 
      { 
          $conteudo = $save_conteudo1 ; 
          return ; 
      } 
      $save_conteudo = $tst_cache ; 
      $nm_comando = "SELECT 
    if(int_ext = 0, 
	(SELECT CONCAT_WS(' ', e.id_empleado, '-', e.primer_nombre, e.segundo_nombre, e.primer_apellido, e.segundo_apellido) FROM empleados e WHERE e.id_t = su.name ), 
	(SELECT CONCAT(t.identificacion, ' - ', t.razonsocial) FROM terceros t WHERE t.id = su.nom_ext)) AS name 
FROM 
    sec_users su 
	LEFT JOIN empleados e ON e.id_t = su.name 
	LEFT JOIN terceros t ON t.id = su.nom_ext 
WHERE
    su.login = '" . substr($this->Db->qstr($vendedor_id), 1 , -1) . "'" ; 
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
   function lookup_linea_negocio_id(&$conteudo , $linea_negocio_id) 
   {   
      static $save_conteudo = "" ; 
      static $save_conteudo1 = "" ; 
      $tst_cache = $linea_negocio_id; 
      if ($tst_cache === $save_conteudo && $conteudo != "&nbsp;") 
      { 
          $conteudo = $save_conteudo1 ; 
          return ; 
      } 
      $save_conteudo = $tst_cache ; 
      if (trim($linea_negocio_id) === "" || trim($linea_negocio_id) == "&nbsp;")
      { 
          $conteudo = "&nbsp;";
          $save_conteudo  = ""; 
          $save_conteudo1 = ""; 
          return ; 
      } 
      $nm_comando = "select razonsocial from empresa where codigoempresa = $linea_negocio_id order by razonsocial" ; 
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
   function lookup_item_comision(&$item_comision) 
   {
      $conteudo = "" ; 
      if ($item_comision == "1")
      { 
          $conteudo = "Grupos";
      } 
      if ($item_comision == "2")
      { 
          $conteudo = "Subgrupos";
      } 
      if ($item_comision == "3")
      { 
          $conteudo = "Articulo";
      } 
      if ($item_comision == "4")
      { 
          $conteudo = "Marca";
      } 
      if ($item_comision == "5")
      { 
          $conteudo = "Todas las ventas";
      } 
      if (!empty($conteudo)) 
      { 
          $item_comision = $conteudo; 
      } 
   }  
//  
   function lookup_tipo(&$tipo) 
   {
      $conteudo = "" ; 
      if ($tipo == "Cantidad")
      { 
          $conteudo = "1";
      } 
      if ($tipo == "Valor")
      { 
          $conteudo = "2";
      } 
      if (!empty($conteudo)) 
      { 
          $tipo = $conteudo; 
      } 
   }  
}
?>
