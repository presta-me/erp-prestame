<?php

class solicitar_traslado_1_total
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
      if (isset($_SESSION['sc_session'][$this->sc_page]['solicitar_traslado_1']['campos_busca']) && !empty($_SESSION['sc_session'][$this->sc_page]['solicitar_traslado_1']['campos_busca']))
      { 
          $Busca_temp = $_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_traslado_1']['campos_busca'];
          if ($_SESSION['scriptcase']['charset'] != "UTF-8")
          {
              $Busca_temp = NM_conv_charset($Busca_temp, $_SESSION['scriptcase']['charset'], "UTF-8");
          }
      } 
   }

   //---- 
   function quebra_geral_sc_free_total($res_limit=false)
   {
      global $nada, $nm_lang , $marca, $grupo, $subgrupo;
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_traslado_1']['contr_total_geral'] == "OK") 
      { 
          return; 
      } 
      $_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_traslado_1']['tot_geral'] = array() ;  
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nm_comando = "select count(*) from (SELECT      idarticulo,     LPAD(referencia_anter,5,'0') as ref,     articulo.nombre,     marca,     cantidad,     centrocost,     iva,     ultimo_costo,     SUM(agotado) as Agotados,     notrabajado,      (select  SUM(sugerido)  from estadistica where centrocosto=" . $_SESSION['usr_centrocostos'] . " and articulo=idarticulo) as SUGERIDOS,      grupo,      subgrupo,      tipo_art_restaurante FROM      articulo LEFT JOIN estadistica ON idarticulo=articulo  where centrocost=" . $_SESSION['usr_empresa'] . "  and tipo_articulo=" . $_SESSION['par_tra_art'] . " and tipo_art_restaurante <> 0  group by idarticulo  ) nm_sel_esp " . $_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_traslado_1']['where_pesq']; 
      } 
      else 
      { 
          $nm_comando = "select count(*) from (SELECT      idarticulo,     LPAD(referencia_anter,5,'0') as ref,     articulo.nombre,     marca,     cantidad,     centrocost,     iva,     ultimo_costo,     SUM(agotado) as Agotados,     notrabajado,      (select  SUM(sugerido)  from estadistica where centrocosto=" . $_SESSION['usr_centrocostos'] . " and articulo=idarticulo) as SUGERIDOS,      grupo,      subgrupo,      tipo_art_restaurante FROM      articulo LEFT JOIN estadistica ON idarticulo=articulo  where centrocost=" . $_SESSION['usr_empresa'] . "  and tipo_articulo=" . $_SESSION['par_tra_art'] . " and tipo_art_restaurante <> 0  group by idarticulo  ) nm_sel_esp " . $_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_traslado_1']['where_pesq']; 
      } 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
      if (!$rt = $this->Db->Execute($nm_comando)) 
      { 
         $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
         exit ; 
      }
      $_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_traslado_1']['tot_geral'][0] = "" . $this->Ini->Nm_lang['lang_msgs_totl'] . ""; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_traslado_1']['tot_geral'][1] = $rt->fields[0] ; 
      $rt->Close(); 
      $_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_traslado_1']['contr_total_geral'] = "OK";
   } 

   function nm_conv_data_db($dt_in, $form_in, $form_out)
   {
       $dt_out = $dt_in;
       if (strtoupper($form_in) == "DB_FORMAT")
       {
           if ($dt_out == "null" || $dt_out == "")
           {
               $dt_out = "";
               return $dt_out;
           }
           $form_in = "AAAA-MM-DD";
       }
       if (strtoupper($form_out) == "DB_FORMAT")
       {
           if (empty($dt_out))
           {
               $dt_out = "null";
               return $dt_out;
           }
           $form_out = "AAAA-MM-DD";
       }
       nm_conv_form_data($dt_out, $form_in, $form_out);
       return $dt_out;
   }
   function nm_gera_mask(&$nm_campo, $nm_mask)
   { 
      $trab_campo = $nm_campo;
      $trab_mask  = $nm_mask;
      $tam_campo  = strlen($nm_campo);
      $trab_saida = "";
      $mask_num = false;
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
          $nm_campo = $trab_saida;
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
      $nm_campo = $trab_saida;
   } 
function actualizar($codigo)
{
$_SESSION['scriptcase']['solicitar_traslado_1']['contr_erro'] = 'on';
  
 
      $nm_select = "select SUM(cantidad*costopromedio) FROM 
articulo_req WHERE idrequi = $codigo"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dataset = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 $rx->fields[0] = str_replace(',', '.', $rx->fields[0]);
                 $rx->fields[0] = (strpos(strtolower($rx->fields[0]), "e")) ? (float)$rx->fields[0] : $rx->fields[0];
                 $rx->fields[0] = (string)$rx->fields[0];
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                        $this->dataset[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dataset = false;
          $this->dataset_erro = $this->Db->ErrorMsg();
      } 
;



if(!empty($this->dataset[0][0]))
{
 $_SESSION['scriptcase']['solicitar_traslado_1']['contr_erro']='off';	
 $total = round($this->dataset[0][0]);
 
     $nm_select = "UPDATE requisiciones SET costoestimado = $total  WHERE id = $codigo"; 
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
	
	
} else {

 $total = 0;
 
     $nm_select = "UPDATE requisiciones SET costoestimado = $total WHERE id = $codigo"; 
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
$_SESSION['scriptcase']['solicitar_traslado_1']['contr_erro'] = 'off';
}
function calcular_sugerido($id_articulo)
{
$_SESSION['scriptcase']['solicitar_traslado_1']['contr_erro'] = 'on';
if (!isset($_SESSION['venta_realarr'])) {$_SESSION['venta_realarr'] = "";}
if (!isset($this->sc_temp_venta_realarr)) {$this->sc_temp_venta_realarr = (isset($_SESSION['venta_realarr'])) ? $_SESSION['venta_realarr'] : "";}
if (!isset($_SESSION['resultado_dev'])) {$_SESSION['resultado_dev'] = "";}
if (!isset($this->sc_temp_resultado_dev)) {$this->sc_temp_resultado_dev = (isset($_SESSION['resultado_dev'])) ? $_SESSION['resultado_dev'] : "";}
if (!isset($_SESSION['resultado_ventas'])) {$_SESSION['resultado_ventas'] = "";}
if (!isset($this->sc_temp_resultado_ventas)) {$this->sc_temp_resultado_ventas = (isset($_SESSION['resultado_ventas'])) ? $_SESSION['resultado_ventas'] : "";}
if (!isset($_SESSION['usr_centrocostos'])) {$_SESSION['usr_centrocostos'] = "";}
if (!isset($this->sc_temp_usr_centrocostos)) {$this->sc_temp_usr_centrocostos = (isset($_SESSION['usr_centrocostos'])) ? $_SESSION['usr_centrocostos'] : "";}
  
$_SESSION['scriptcase']['solicitar_traslado_1']['contr_erro']='off';

 
      $nm_select = "SELECT sum(cantidad) as tot FROM existencia_x_cc where articulos =$id_articulo and centro_costo =$this->sc_temp_usr_centrocostos "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds1 = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 $rx->fields[0] = str_replace(',', '.', $rx->fields[0]);
                 $rx->fields[0] = (strpos(strtolower($rx->fields[0]), "e")) ? (float)$rx->fields[0] : $rx->fields[0];
                 $rx->fields[0] = (string)$rx->fields[0];
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                        $this->ds1[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds1 = false;
          $this->ds1_erro = $this->Db->ErrorMsg();
      } 
;


$cantidades=$this->ds1[0][0];

if($cantidades<0)
	$cantidades=0;


$current_date = date('Y-m-d');

$add_days  = 0;  
$add_months = 3;  
$add_years = 0;   

$fecha_temp=$current_date;

for($p=1;$p<=$add_months;$p++)
	
	{
		$fecha_inicial= 
         $this->nm_data->CalculaData($fecha_temp, 'yyyy-mm-dd', '-', $add_days, 1, $add_years, "aaaa-mm-dd",  'yyyy-mm-dd'); 
      ;
	
		 
      $nm_select = "SELECT sum(cantidad) as tot FROM existencia_x_cc where articulos =$id_articulo and centro_costo =					$this->sc_temp_usr_centrocostos and (tipo_mov= 5 or tipo_mov=6) and fecha BETWEEN '$fecha_inicial' AND '$fecha_temp'"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds4 = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 $rx->fields[0] = str_replace(',', '.', $rx->fields[0]);
                 $rx->fields[0] = (strpos(strtolower($rx->fields[0]), "e")) ? (float)$rx->fields[0] : $rx->fields[0];
                 $rx->fields[0] = (string)$rx->fields[0];
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                        $this->ds4[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds4 = false;
          $this->ds4_erro = $this->Db->ErrorMsg();
      } 
;

		$this->sc_temp_resultado_ventas[$p-1]=abs($this->ds4[0][0]);
	
		
	
		 
      $nm_select = "SELECT sum(cantidad) as tot FROM existencia_x_cc where articulos =$id_articulo and centro_costo =					$this->sc_temp_usr_centrocostos and (tipo_mov= 7 or tipo_mov=8) and fecha BETWEEN '$fecha_inicial' AND '$fecha_temp'"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds5 = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 $rx->fields[0] = str_replace(',', '.', $rx->fields[0]);
                 $rx->fields[0] = (strpos(strtolower($rx->fields[0]), "e")) ? (float)$rx->fields[0] : $rx->fields[0];
                 $rx->fields[0] = (string)$rx->fields[0];
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                        $this->ds5[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds5 = false;
          $this->ds5_erro = $this->Db->ErrorMsg();
      } 
;

		$this->sc_temp_resultado_dev[$p-1]=abs($this->ds5[0][0]);
	
			
		$this->sc_temp_venta_realarr[$p-1]=$this->sc_temp_resultado_ventas[$p-1]-$this->sc_temp_resultado_dev[$p-1];
	
		$fecha_temp=$fecha_inicial;
	
		$numero=$this->sc_temp_venta_realarr[$p-1];
		
		if($numero==0)
			$contar_ceros=$contar_ceros+1;
	
		
	}












$tiempo_real=$add_months-$contar_ceros;

$ventas_arr=array_sum($this->sc_temp_resultado_ventas);

$devolucion_arr=array_sum($this->sc_temp_resultado_dev);

$venta_real=$ventas_arr-$devolucion_arr;

$venta_promedio=$venta_real/$tiempo_real;




 
      $nm_select = "select cantidad,idrequi from articulo_req where producto =$id_articulo and centrocosto =$this->sc_temp_usr_centrocostos and (bandera<>'N' and bandera<>'T' and bandera<>'E')"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dspen = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 $rx->fields[0] = str_replace(',', '.', $rx->fields[0]);
                 $rx->fields[1] = str_replace(',', '.', $rx->fields[1]);
                 $rx->fields[0] = (strpos(strtolower($rx->fields[0]), "e")) ? (float)$rx->fields[0] : $rx->fields[0];
                 $rx->fields[0] = (string)$rx->fields[0];
                 $rx->fields[1] = (strpos(strtolower($rx->fields[1]), "e")) ? (float)$rx->fields[1] : $rx->fields[1];
                 $rx->fields[1] = (string)$rx->fields[1];
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                        $this->dspen[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dspen = false;
          $this->dspen_erro = $this->Db->ErrorMsg();
      } 
;

$pedidas=$this->dspen[0][0];
$iden_requi=$this->dspen[0][1];



 
      $nm_select = "select sum(recibida) from _tmp_detalle_orden_compra where articulo=$id_articulo and 
idcausacion in (select id from _tmp_orden_compra where identificaoc IN (select ordencompra from requisiciones where centrocosto=$this->sc_temp_usr_centrocostos and id=$iden_requi))"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsfinal = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                        $this->dsfinal[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsfinal = false;
          $this->dsfinal_erro = $this->Db->ErrorMsg();
      } 
;

$recibida_final=$this->dsfinal[0][0];


if($recibida_final == NULL)
	$recibida_final=0;


$pendientes=$pedidas-$recibida_final;

$factor_seg=1.4;



$sugerido_final=round(($venta_promedio*$factor_seg)-$cantidades-$pendientes);



if($sugerido_final<0)
	$sugiere=0;
else
	$sugiere=$sugerido_final;


$mesanterior=$this->mes_anterior($id_articulo);

$mesactual=$this->mes_actual($id_articulo);



return array ($sugiere,$mesactual,$mesanterior);
if (isset($this->sc_temp_usr_centrocostos)) {$_SESSION['usr_centrocostos'] = $this->sc_temp_usr_centrocostos;}
if (isset($this->sc_temp_resultado_ventas)) {$_SESSION['resultado_ventas'] = $this->sc_temp_resultado_ventas;}
if (isset($this->sc_temp_resultado_dev)) {$_SESSION['resultado_dev'] = $this->sc_temp_resultado_dev;}
if (isset($this->sc_temp_venta_realarr)) {$_SESSION['venta_realarr'] = $this->sc_temp_venta_realarr;}
$_SESSION['scriptcase']['solicitar_traslado_1']['contr_erro'] = 'off';
}
function mes_actual($articulo)
{
$_SESSION['scriptcase']['solicitar_traslado_1']['contr_erro'] = 'on';
if (!isset($_SESSION['usr_centrocostos'])) {$_SESSION['usr_centrocostos'] = "";}
if (!isset($this->sc_temp_usr_centrocostos)) {$this->sc_temp_usr_centrocostos = (isset($_SESSION['usr_centrocostos'])) ? $_SESSION['usr_centrocostos'] : "";}
  
$current_mes = date('m');
$current_y = date('Y');



 
      $nm_select = "SELECT COALESCE(sum(cantidad),0) as tot FROM existencia_x_cc where articulos =$articulo and centro_costo =$this->sc_temp_usr_centrocostos and (tipo_mov= 5 or tipo_mov=6) and  tipo_contabilidad=1 and MONTH(fecha) = $current_mes and YEAR(fecha) = $current_y "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds4 = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 $rx->fields[0] = str_replace(',', '.', $rx->fields[0]);
                 $rx->fields[0] = (strpos(strtolower($rx->fields[0]), "e")) ? (float)$rx->fields[0] : $rx->fields[0];
                 $rx->fields[0] = (string)$rx->fields[0];
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                        $this->ds4[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds4 = false;
          $this->ds4_erro = $this->Db->ErrorMsg();
      } 
;

$resultado_ventasact=abs($this->ds4[0][0]);



 
      $nm_select = "SELECT COALESCE(sum(cantidad),0) as tot FROM existencia_x_cc where articulos =$articulo and centro_costo =$this->sc_temp_usr_centrocostos and (tipo_mov= 7 or tipo_mov=8) and  tipo_contabilidad=1 and MONTH(fecha) = $current_mes and YEAR(fecha) = $current_y"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds5 = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 $rx->fields[0] = str_replace(',', '.', $rx->fields[0]);
                 $rx->fields[0] = (strpos(strtolower($rx->fields[0]), "e")) ? (float)$rx->fields[0] : $rx->fields[0];
                 $rx->fields[0] = (string)$rx->fields[0];
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                        $this->ds5[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds5 = false;
          $this->ds5_erro = $this->Db->ErrorMsg();
      } 
;

$resultado_devact=abs($this->ds5[0][0]);

$venta_realact=$resultado_ventasact-$resultado_devact;


if($venta_realact<0)
	$venta_realact=0;

return $venta_realact;
if (isset($this->sc_temp_usr_centrocostos)) {$_SESSION['usr_centrocostos'] = $this->sc_temp_usr_centrocostos;}
$_SESSION['scriptcase']['solicitar_traslado_1']['contr_erro'] = 'off';
}
function mes_anterior($articulo_mes)
{
$_SESSION['scriptcase']['solicitar_traslado_1']['contr_erro'] = 'on';
if (!isset($_SESSION['usr_centrocostos'])) {$_SESSION['usr_centrocostos'] = "";}
if (!isset($this->sc_temp_usr_centrocostos)) {$this->sc_temp_usr_centrocostos = (isset($_SESSION['usr_centrocostos'])) ? $_SESSION['usr_centrocostos'] : "";}
  
$ano= date('Y', strtotime('-1 months', strtotime(date('Y-m-d'))));
$mesant= date('m', strtotime('-1 months', strtotime(date('Y-m-d'))));


 
      $nm_select = "SELECT COALESCE(sum(cantidad),0) as tot FROM existencia_x_cc where articulos =$articulo_mes and centro_costo =$this->sc_temp_usr_centrocostos and (tipo_mov= 5 or tipo_mov=6) and  tipo_contabilidad=1 and MONTH(fecha) = $mesant and YEAR(fecha) =$ano"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds4 = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 $rx->fields[0] = str_replace(',', '.', $rx->fields[0]);
                 $rx->fields[0] = (strpos(strtolower($rx->fields[0]), "e")) ? (float)$rx->fields[0] : $rx->fields[0];
                 $rx->fields[0] = (string)$rx->fields[0];
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                        $this->ds4[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds4 = false;
          $this->ds4_erro = $this->Db->ErrorMsg();
      } 
;

$resultado_ventasm=abs($this->ds4[0][0]);



 
      $nm_select = "SELECT COALESCE(sum(cantidad),0) as tot FROM existencia_x_cc where articulos =$articulo_mes and centro_costo =$this->sc_temp_usr_centrocostos and (tipo_mov= 7 or tipo_mov=8) and  tipo_contabilidad=1 and MONTH(fecha) = $mesant and YEAR(fecha) =$ano"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds5 = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 $rx->fields[0] = str_replace(',', '.', $rx->fields[0]);
                 $rx->fields[0] = (strpos(strtolower($rx->fields[0]), "e")) ? (float)$rx->fields[0] : $rx->fields[0];
                 $rx->fields[0] = (string)$rx->fields[0];
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                        $this->ds5[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds5 = false;
          $this->ds5_erro = $this->Db->ErrorMsg();
      } 
;

$resultado_devm=abs($this->ds5[0][0]);

$venta_realm=$resultado_ventasm-$resultado_devm;

if($venta_realm<0)
	$venta_realm=0;

return $venta_realm;
if (isset($this->sc_temp_usr_centrocostos)) {$_SESSION['usr_centrocostos'] = $this->sc_temp_usr_centrocostos;}
$_SESSION['scriptcase']['solicitar_traslado_1']['contr_erro'] = 'off';
}
}

?>
