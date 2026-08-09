<?php
class grid_comi_recaudo_lookup
{
//  
   function lookup_vendedor_id(&$conteudo , $id) 
   {   
      static $save_conteudo = "" ; 
      static $save_conteudo1 = "" ; 
      $tst_cache = $id; 
      if ($tst_cache === $save_conteudo && $conteudo != "&nbsp;") 
      { 
          $conteudo = $save_conteudo1 ; 
          return ; 
      } 
      $save_conteudo = $tst_cache ; 
      if (trim($id) === "" || trim($id) == "&nbsp;")
      { 
          $conteudo = "&nbsp;";
          $save_conteudo  = ""; 
          $save_conteudo1 = ""; 
          return ; 
      } 
      $nm_comando = "SELECT 
    IF(su.int_ext = 0,
       CONCAT_WS(' ', e.id_empleado, '-', e.primer_nombre, e.segundo_nombre, e.primer_apellido, e.segundo_apellido),
       CONCAT(t.identificacion, ' - ', t.razonsocial)
    ) AS name
FROM 
    sec_users su
LEFT JOIN 
    empleados e ON e.id_t = su.name
LEFT JOIN 
    terceros t ON t.id = su.nom_ext
WHERE 
    FIND_IN_SET(su.login, (SELECT vendedor_id FROM comi_recaudo WHERE id = '$id')) > 0" ; 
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
   function lookup_tipo_recaudo(&$tipo_recaudo) 
   {
      $conteudo = "" ; 
      if ($tipo_recaudo == "1")
      { 
          $conteudo = "Fecha de vencimiento";
      } 
      if ($tipo_recaudo == "2")
      { 
          $conteudo = "Plazo";
      } 
      if ($tipo_recaudo == "3")
      { 
          $conteudo = "Rango";
      } 
      if (!empty($conteudo)) 
      { 
          $tipo_recaudo = $conteudo; 
      } 
   }  
}
?>
