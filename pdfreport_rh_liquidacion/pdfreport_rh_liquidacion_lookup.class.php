<?php
class pdfreport_rh_liquidacion_lookup
{
//  
   function lookup_empleado(&$conteudo , $empleado) 
   {   
      static $save_conteudo = "" ; 
      static $save_conteudo1 = "" ; 
      $tst_cache = $empleado; 
      if ($tst_cache === $save_conteudo && $conteudo != "") 
      { 
          $conteudo = $save_conteudo1 ; 
          return ; 
      } 
      $save_conteudo = $tst_cache ; 
      if (trim($empleado) === "" || trim($empleado) == "&nbsp;" || trim($empleado) === "" || trim($empleado) == "&nbsp;" || trim($empleado) === "" || trim($empleado) == "&nbsp;" || trim($empleado) === "" || trim($empleado) == "&nbsp;" || trim($empleado) === "" || trim($empleado) == "&nbsp;" || trim($empleado) === "" || trim($empleado) == "&nbsp;" || trim($empleado) === "" || trim($empleado) == "&nbsp;" || trim($empleado) === "" || trim($empleado) == "&nbsp;" || trim($empleado) === "" || trim($empleado) == "&nbsp;")
      { 
          $conteudo = "";
          $save_conteudo  = ""; 
          $save_conteudo1 = ""; 
          return ; 
      } 
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nm_comando = "SELECT primer_apellido + ' ' + segundo_apellido + ' ' + primer_nombre + ' ' + segundo_nombre  FROM empleados where id_t = $empleado order by primer_apellido, segundo_apellido, primer_nombre, segundo_nombre" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
      { 
          $nm_comando = "SELECT concat(primer_apellido,' ', segundo_apellido,' ', primer_nombre,' ', segundo_nombre)  FROM empleados where id_t = $empleado order by primer_apellido, segundo_apellido, primer_nombre, segundo_nombre" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
      { 
          $nm_comando = "SELECT primer_apellido&' '&segundo_apellido&' '&primer_nombre&' '&segundo_nombre  FROM empleados where id_t = $empleado order by primer_apellido, segundo_apellido, primer_nombre, segundo_nombre" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
      { 
          $nm_comando = "SELECT primer_apellido||' '||segundo_apellido||' '||primer_nombre||' '||segundo_nombre  FROM empleados where id_t = $empleado order by primer_apellido, segundo_apellido, primer_nombre, segundo_nombre" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nm_comando = "SELECT primer_apellido + ' ' + segundo_apellido + ' ' + primer_nombre + ' ' + segundo_nombre  FROM empleados where id_t = $empleado order by primer_apellido, segundo_apellido, primer_nombre, segundo_nombre" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
      { 
          $nm_comando = "SELECT primer_apellido||' '||segundo_apellido||' '||primer_nombre||' '||segundo_nombre  FROM empleados where id_t = $empleado order by primer_apellido, segundo_apellido, primer_nombre, segundo_nombre" ; 
      } 
      else 
      { 
          $nm_comando = "SELECT primer_apellido||' '||segundo_apellido||' '||primer_nombre||' '||segundo_nombre  FROM empleados where id_t = $empleado order by primer_apellido, segundo_apellido, primer_nombre, segundo_nombre" ; 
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
          $conteudo = "";
          $save_conteudo1 = $conteudo ; 
      } 
   }  
//  
   function lookup_carg(&$conteudo , $carg) 
   {   
      static $save_conteudo = "" ; 
      static $save_conteudo1 = "" ; 
      $tst_cache = $carg; 
      if ($tst_cache === $save_conteudo && $conteudo != "") 
      { 
          $conteudo = $save_conteudo1 ; 
          return ; 
      } 
      $save_conteudo = $tst_cache ; 
      if (trim($carg) === "" || trim($carg) == "&nbsp;")
      { 
          $conteudo = "";
          $save_conteudo  = ""; 
          $save_conteudo1 = ""; 
          return ; 
      } 
      $nm_comando = "select Nombre from cargos where id_cargo = $carg order by Nombre" ; 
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
          $conteudo = "";
          $save_conteudo1 = $conteudo ; 
      } 
   }  
//  
   function lookup_nomina(&$conteudo , $prenomina_ante, $empleado, $id_liquidacion, &$nm_array_retorno_lookup) 
   {
      $nm_array_retorno_lookup = array();
      if (trim($prenomina_ante) === "" || trim($empleado) === "" || trim($prenomina_ante) === "" || trim($empleado) === "" || trim($id_liquidacion) === "" || trim($id_liquidacion) === "")
      { 
          $conteudo = "";
          return ; 
      } 
      $conteudo = "";
      $nm_comando = "SELECT 
    id,
    idmaestro,
    (SELECT SUBSTRING(nombre,1,18) 
FROM rh_novedades 
WHERE idnovedades=id_novedad),
    valor,
    if(bandera=1,0,valor),
    if(cant_dias>0,cant_dias,cant_horas),
    bandera
    
FROM 
    rh_prenomina_detalle
where idmaestro = (select a.id_t from rh_prenomina_maestro as a  where a.idpago= $prenomina_ante and a.empleado =$empleado and bandera=1)

union all

SELECT 
    id,
    idmaestro,
    (SELECT SUBSTRING(nombre,1,18) 
FROM rh_novedades 
WHERE idnovedades=id_novedad),
    if(bandera=2,0,valor),
    valor,
    if(cant_dias>0,cant_dias,cant_horas),
    bandera
FROM 
    rh_prenomina_detalle
where idmaestro = (select a.id_t from rh_prenomina_maestro as a  where a.idpago= $prenomina_ante and a.empleado =$empleado and bandera=2)

union all 

SELECT 
id,
     idmaestro,
    (SELECT SUBSTRING(nombre,1,18) 
FROM rh_novedades 
WHERE idnovedades=concepto),

     valor, 
     0,
     if((select tipo_novedad from rh_novedades where idnovedades=concepto=1),0,valor),
     0
    
FROM 
    rh_liquidacion_novedad
where 
   idmaestro=$id_liquidacion and (select tipo_novedad from rh_novedades where idnovedades=concepto)=1
   
   
 union all
 
 
 SELECT 
 id,
     idmaestro,
    (SELECT SUBSTRING(nombre,1,18) 
FROM rh_novedades 
WHERE idnovedades=concepto),
      if((select tipo_novedad from rh_novedades where idnovedades=concepto)=2,0,valor),
      
      valor ,
      0,
      0
FROM 
    rh_liquidacion_novedad
where 
   idmaestro=$id_liquidacion and (select tipo_novedad from rh_novedades where idnovedades=concepto)=2" ; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      if ($rx = $this->Db->Execute($nm_comando)) 
      { 
          $y = 0; 
          $a = 0; 
          $x = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 if ($y == 1)
                 { 
                     $conteudo .= "<br>";
                     $y = 0; 
                     $x = 0; 
                 } 
                 $y++; 
                 if ($x != 0)
                 { 
                     $conteudo .= "";
                 } 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                        $nm_array_retorno_lookup[$a] [$x]= trim($rx->fields[$x]);
                        if ($x != 0)
                        { 
                            $conteudo .= "";
                        } 
                        $conteudo .= trim($rx->fields[$x]);
                 }
                 $a++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif ($GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->Erro->mensagem(__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
          exit; 
      } 
   } 
}
?>
