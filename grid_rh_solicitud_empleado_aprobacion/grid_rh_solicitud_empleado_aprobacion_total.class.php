<?php

class grid_rh_solicitud_empleado_aprobacion_total
{
   var $Db;
   var $Erro;
   var $Ini;
   var $Lookup;

   var $nm_data;

   //----- 
   function __construct($sc_page)
   {
      $this->sc_page = $sc_page;
      $this->nm_data = new nm_data("es");
      if (isset($_SESSION['sc_session'][$this->sc_page]['grid_rh_solicitud_empleado_aprobacion']['campos_busca']) && !empty($_SESSION['sc_session'][$this->sc_page]['grid_rh_solicitud_empleado_aprobacion']['campos_busca']))
      { 
          $Busca_temp = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_rh_solicitud_empleado_aprobacion']['campos_busca'];
          if ($_SESSION['scriptcase']['charset'] != "UTF-8")
          {
              $Busca_temp = NM_conv_charset($Busca_temp, $_SESSION['scriptcase']['charset'], "UTF-8");
          }
          $this->fecha_solicitud = $Busca_temp['fecha_solicitud']; 
          $tmp_pos = strpos($this->fecha_solicitud, "##@@");
          if ($tmp_pos !== false && !is_array($this->fecha_solicitud))
          {
              $this->fecha_solicitud = substr($this->fecha_solicitud, 0, $tmp_pos);
          }
          $fecha_solicitud_2 = $Busca_temp['fecha_solicitud_input_2']; 
          $this->fecha_solicitud_2 = $Busca_temp['fecha_solicitud_input_2']; 
          $this->numero_solicitud = $Busca_temp['numero_solicitud']; 
          $tmp_pos = strpos($this->numero_solicitud, "##@@");
          if ($tmp_pos !== false && !is_array($this->numero_solicitud))
          {
              $this->numero_solicitud = substr($this->numero_solicitud, 0, $tmp_pos);
          }
      } 
   }

   //---- 
   function quebra_geral_sc_free_total($res_limit=false)
   {
      global $nada, $nm_lang , $subcentro;
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_rh_solicitud_empleado_aprobacion']['contr_total_geral'] == "OK") 
      { 
          return; 
      } 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_rh_solicitud_empleado_aprobacion']['tot_geral'] = array() ;  
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nm_comando = "select count(*) from (SELECT     r.id,     CONCAT(e.primer_nombre,' ',e.segundo_nombre,' ',e.primer_apellido,' ',e.segundo_apellido) AS emp_sol,     r.fecha_solicitud,     r.fecha_vinculacion,     r.subcentro,     r.municipio,     r.departamento,     r.observacion,     r.estado,     r.numero_solicitud FROM     rh_solicitud_empleado AS r JOIN      empleados AS e ON r.empleado_solicitante = e.id_t JOIN      sec_users AS su ON su.name = (SELECT t.id_t FROM empleados AS t WHERE t.aprobar_sol_empleado = 1) WHERE     r.estado > 0     AND su.login = '" . $_SESSION['usr_login'] . "' ) nm_sel_esp " . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_rh_solicitud_empleado_aprobacion']['where_pesq']; 
      } 
      else 
      { 
          $nm_comando = "select count(*) from (SELECT     r.id,     CONCAT(e.primer_nombre,' ',e.segundo_nombre,' ',e.primer_apellido,' ',e.segundo_apellido) AS emp_sol,     r.fecha_solicitud,     r.fecha_vinculacion,     r.subcentro,     r.municipio,     r.departamento,     r.observacion,     r.estado,     r.numero_solicitud FROM     rh_solicitud_empleado AS r JOIN      empleados AS e ON r.empleado_solicitante = e.id_t JOIN      sec_users AS su ON su.name = (SELECT t.id_t FROM empleados AS t WHERE t.aprobar_sol_empleado = 1) WHERE     r.estado > 0     AND su.login = '" . $_SESSION['usr_login'] . "' ) nm_sel_esp " . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_rh_solicitud_empleado_aprobacion']['where_pesq']; 
      } 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
      if (!$rt = $this->Db->Execute($nm_comando)) 
      { 
         $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
         exit ; 
      }
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_rh_solicitud_empleado_aprobacion']['tot_geral'][0] = "" . $this->Ini->Nm_lang['lang_msgs_totl'] . ""; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_rh_solicitud_empleado_aprobacion']['tot_geral'][1] = $rt->fields[0] ; 
      $rt->Close(); 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_rh_solicitud_empleado_aprobacion']['contr_total_geral'] = "OK";
   } 

   function nm_conv_data_db($dt_in, $form_in, $form_out)
   {
       $dt_out = $dt_in;
       if (strtoupper($form_in) == "DB_FORMAT") {
           if ($dt_out == "null" || $dt_out == "")
           {
               $dt_out = "";
               return $dt_out;
           }
           $form_in = "AAAA-MM-DD";
       }
       if (strtoupper($form_out) == "DB_FORMAT") {
           if (empty($dt_out))
           {
               $dt_out = "null";
               return $dt_out;
           }
           $form_out = "AAAA-MM-DD";
       }
       if (strtoupper($form_out) == "SC_FORMAT_REGION") {
           $this->nm_data->SetaData($dt_in, strtoupper($form_in));
           $prep_out  = (strpos(strtolower($form_in), "dd") !== false) ? "dd" : "";
           $prep_out .= (strpos(strtolower($form_in), "mm") !== false) ? "mm" : "";
           $prep_out .= (strpos(strtolower($form_in), "aa") !== false) ? "aaaa" : "";
           $prep_out .= (strpos(strtolower($form_in), "yy") !== false) ? "aaaa" : "";
           return $this->nm_data->FormataSaida($this->nm_data->FormatRegion("DT", $prep_out));
       }
       else {
           nm_conv_form_data($dt_out, $form_in, $form_out);
           return $dt_out;
       }
   }
   function nm_gera_mask(&$nm_campo, $nm_mask)
   { 
      $trab_campo = $nm_campo;
      $trab_mask  = $nm_mask;
      $tam_campo  = strlen($nm_campo);
      $trab_saida = "";
      $str_highlight_ini = "";
      $str_highlight_fim = "";
      if(substr($nm_campo, 0, 23) == '<div class="highlight">' && substr($nm_campo, -6) == '</div>')
      {
           $str_highlight_ini = substr($nm_campo, 0, 23);
           $str_highlight_fim = substr($nm_campo, -6);

           $trab_campo = substr($nm_campo, 23, -6);
           $tam_campo  = strlen($trab_campo);
      }      $mask_num = false;
      for ($x=0; $x < strlen($trab_mask); $x++)
      {
          if (substr($trab_mask, $x, 1) == "#")
          {
              $mask_num = true;
              break;
          }
      }
      if ($mask_num )
      {
          $ver_duas = explode(";", $trab_mask);
          if (isset($ver_duas[1]) && !empty($ver_duas[1]))
          {
              $cont1 = count(explode("#", $ver_duas[0])) - 1;
              $cont2 = count(explode("#", $ver_duas[1])) - 1;
              if ($cont2 >= $tam_campo)
              {
                  $trab_mask = $ver_duas[1];
              }
              else
              {
                  $trab_mask = $ver_duas[0];
              }
          }
          $tam_mask = strlen($trab_mask);
          $xdados = 0;
          for ($x=0; $x < $tam_mask; $x++)
          {
              if (substr($trab_mask, $x, 1) == "#" && $xdados < $tam_campo)
              {
                  $trab_saida .= substr($trab_campo, $xdados, 1);
                  $xdados++;
              }
              elseif ($xdados < $tam_campo)
              {
                  $trab_saida .= substr($trab_mask, $x, 1);
              }
          }
          if ($xdados < $tam_campo)
          {
              $trab_saida .= substr($trab_campo, $xdados);
          }
          $nm_campo = $str_highlight_ini . $trab_saida . $str_highlight_ini;
          return;
      }
      for ($ix = strlen($trab_mask); $ix > 0; $ix--)
      {
           $char_mask = substr($trab_mask, $ix - 1, 1);
           if ($char_mask != "x" && $char_mask != "z")
           {
               $trab_saida = $char_mask . $trab_saida;
           }
           else
           {
               if ($tam_campo != 0)
               {
                   $trab_saida = substr($trab_campo, $tam_campo - 1, 1) . $trab_saida;
                   $tam_campo--;
               }
               else
               {
                   $trab_saida = "0" . $trab_saida;
               }
           }
      }
      if ($tam_campo != 0)
      {
          $trab_saida = substr($trab_campo, 0, $tam_campo) . $trab_saida;
          $trab_mask  = str_repeat("z", $tam_campo) . $trab_mask;
      }
   
      $iz = 0; 
      for ($ix = 0; $ix < strlen($trab_mask); $ix++)
      {
           $char_mask = substr($trab_mask, $ix, 1);
           if ($char_mask != "x" && $char_mask != "z")
           {
               if ($char_mask == "." || $char_mask == ",")
               {
                   $trab_saida = substr($trab_saida, 0, $iz) . substr($trab_saida, $iz + 1);
               }
               else
               {
                   $iz++;
               }
           }
           elseif ($char_mask == "x" || substr($trab_saida, $iz, 1) != "0")
           {
               $ix = strlen($trab_mask) + 1;
           }
           else
           {
               $trab_saida = substr($trab_saida, 0, $iz) . substr($trab_saida, $iz + 1);
           }
      }
      $nm_campo = $str_highlight_ini . $trab_saida . $str_highlight_ini;
   } 
function digito_verificacion($nit)
{
$_SESSION['scriptcase']['grid_rh_solicitud_empleado_aprobacion']['contr_erro'] = 'on';
  
$long = strlen($nit)-1; 
$digitos = str_split($nit); 
$numerador =0; 
$divisor = 11; 
$primo[0]=3; 
$primo[1]=7; 
$primo[2]=13; 
$primo[3]=17; 
$primo[4]=19; 
$primo[5]=23; 
$primo[6]=29; 
$primo[7]=37; 
$primo[8]=41; 
$primo[9]=43; 
$primo[10]=47; 
$primo[11]=53; 
$primo[12]=59; 
$primo[13]=67; 
$primo[14]=71; 


for($t=$long;$t>=0;$t--){ 
	$indi = $long-$t; 
	$numerador = $numerador + ($digitos[$t]*$primo[$indi]); 
} 

$residuo = $numerador % $divisor; 

if ($residuo == 0) { 
	$digitover = 0; 
}else{ 
	if($residuo == 1){ 
		$digitover = 1; 
	}else{ 
		$digitover = ($divisor - $residuo); 
	} 
} 

return $digitover; 

$_SESSION['scriptcase']['grid_rh_solicitud_empleado_aprobacion']['contr_erro'] = 'off';
}
function registrar_empleado($id)
{
$_SESSION['scriptcase']['grid_rh_solicitud_empleado_aprobacion']['contr_erro'] = 'on';
  

 
      $nm_select = "SELECT
		identificacion,
		nombre,
		cargo,
		salario
	FROM 
		rh_empleados_solicitud 
	WHERE 
			rh_solicitud_empleado_id = $id"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_solicitud = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 $SCrx->fields[2] = str_replace(',', '.', $SCrx->fields[2]);
                 $SCrx->fields[3] = str_replace(',', '.', $SCrx->fields[3]);
                 $SCrx->fields[2] = (strpos(strtolower($SCrx->fields[2]), "e")) ? (float)$SCrx->fields[2] : $SCrx->fields[2];
                 $SCrx->fields[2] = (string)$SCrx->fields[2];
                 $SCrx->fields[3] = (strpos(strtolower($SCrx->fields[3]), "e")) ? (float)$SCrx->fields[3] : $SCrx->fields[3];
                 $SCrx->fields[3] = (string)$SCrx->fields[3];
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_solicitud[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_solicitud = false;
          $this->ds_solicitud_erro = $this->Db->ErrorMsg();
      } 
;


if(!empty($this->ds_solicitud )){
	
	foreach($this->ds_solicitud  as $value){
		
		 
      $nm_select = "SELECT id_empleado FROM empleados WHERE id_empleado = '$value[0]'"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_empleado = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_empleado[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_empleado = false;
          $this->ds_empleado_erro = $this->Db->ErrorMsg();
      } 
;
		
		if(empty($this->ds_empleado )){
			
			$digito = $this->digito_verificacion($value[0]);
			
			$insert_table  = 'empleados';      
			$insert_fields = array(   
			 'id_empleado'         => '"'.$value[0].'"',
			 'primer_nombre'       => '"'.$value[1].'"',
			 'Cargo'               => '"'.$value[2].'"',
			 'digito_verificacion' => '"'.$digito.'"',
			 'salario'             => '"'.$value[3].'"',
			 'identificatipo'      =>  1,
		 );


			$insert_sql = 'INSERT INTO ' . $insert_table
				. ' ('   . implode(', ', array_keys($insert_fields))   . ')'
				. ' VALUES ('    . implode(', ', array_values($insert_fields)) . ')';

			
     $nm_select = $insert_sql; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             if ($this->Ini->sc_tem_trans_banco)
             {
                 $this->Db->RollbackTrans(); 
                 $this->Ini->sc_tem_trans_banco = false;
             }
             exit;
         }
         $rf->Close();
      ;
		
		}
	
	}

}
$_SESSION['scriptcase']['grid_rh_solicitud_empleado_aprobacion']['contr_erro'] = 'off';
}
}

?>
