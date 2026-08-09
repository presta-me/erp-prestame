<?php

class solicitar_RQ_new_total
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
      if (isset($_SESSION['sc_session'][$this->sc_page]['solicitar_RQ_new']['campos_busca']) && !empty($_SESSION['sc_session'][$this->sc_page]['solicitar_RQ_new']['campos_busca']))
      { 
          $Busca_temp = $_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_RQ_new']['campos_busca'];
          if ($_SESSION['scriptcase']['charset'] != "UTF-8")
          {
              $Busca_temp = NM_conv_charset($Busca_temp, $_SESSION['scriptcase']['charset'], "UTF-8");
          }
          $this->idarticulo = $Busca_temp['idarticulo']; 
          $tmp_pos = strpos($this->idarticulo, "##@@");
          if ($tmp_pos !== false && !is_array($this->idarticulo))
          {
              $this->idarticulo = substr($this->idarticulo, 0, $tmp_pos);
          }
          $this->marca = $Busca_temp['marca']; 
          $tmp_pos = strpos($this->marca, "##@@");
          if ($tmp_pos !== false && !is_array($this->marca))
          {
              $this->marca = substr($this->marca, 0, $tmp_pos);
          }
          $this->grupo = $Busca_temp['grupo']; 
          $tmp_pos = strpos($this->grupo, "##@@");
          if ($tmp_pos !== false && !is_array($this->grupo))
          {
              $this->grupo = substr($this->grupo, 0, $tmp_pos);
          }
          $this->subgrupo = $Busca_temp['subgrupo']; 
          $tmp_pos = strpos($this->subgrupo, "##@@");
          if ($tmp_pos !== false && !is_array($this->subgrupo))
          {
              $this->subgrupo = substr($this->subgrupo, 0, $tmp_pos);
          }
      } 
   }

   //---- 
   function quebra_geral_sc_free_total($res_limit=false)
   {
      global $nada, $nm_lang , $marca, $grupo, $subgrupo, $und;
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_RQ_new']['contr_total_geral'] == "OK") 
      { 
          return; 
      } 
      $_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_RQ_new']['tot_geral'] = array() ;  
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nm_comando = "select count(*) from (SELECT      idarticulo,     LPAD(referencia_anter,6,'0') as ref,     articulo.nombre,     marca,     cantidad,     centrocost,     unidad as und,    COALESCE( (select COALESCE(e.costoprom,0) from exist_cc_consolidado as e where e.centro_costo=" . $_SESSION['sede_centro_costos'] . " and e.articulo =  idarticulo), 0) as costo_p,     ultimo_costo,     grupo,     subgrupo,    COALESCE( (select COALESCE(f.cantidad,0) from exist_cc_consolidado as f  where f.centro_costo=" . $_SESSION['sede_centro_costos'] . " and f.articulo =     idarticulo), 0) as cant,    COALESCE((SELECT SUM(acpt.cantidad) FROM articulo_cantidades_pendientes_tmp as acpt WHERE acpt.articulo_id = idarticulo AND acpt.centro_costo = " . $_SESSION['sede_centro_costos'] . ") +    (SELECT COALESCE(SUM(o.cant_pendiente),0) FROM detalle_orden_compra o JOIN orden_compra p ON (p.id=o.id_ordenc) WHERE o.articulo=idarticulo AND     p.destino = " . $_SESSION['sede_centro_costos'] . " AND o.cant_pendiente>0) , 0) as pendiente,    COALESCE( (select ult_fecha_compra from exist_cc_consolidado as e where e.centro_costo=" . $_SESSION['sede_centro_costos'] . " and e.articulo =  idarticulo), '0000-00-00 00:00:00') as fec_ultma FROM      articulo where      estado =0 and centrocost=" . $_SESSION['linea_neg'] . "  and tipo_articulo=" . $_SESSION['par_tipo_art'] . " and tipo_art_restaurante = " . $_SESSION['tipo_restaurante'] . " and kit_inventario = 0 and es_equivalente = 0 and 	art_descontinuado=0   ) nm_sel_esp " . $_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_RQ_new']['where_pesq']; 
      } 
      else 
      { 
          $nm_comando = "select count(*) from (SELECT      idarticulo,     LPAD(referencia_anter,6,'0') as ref,     articulo.nombre,     marca,     cantidad,     centrocost,     unidad as und,    COALESCE( (select COALESCE(e.costoprom,0) from exist_cc_consolidado as e where e.centro_costo=" . $_SESSION['sede_centro_costos'] . " and e.articulo =  idarticulo), 0) as costo_p,     ultimo_costo,     grupo,     subgrupo,    COALESCE( (select COALESCE(f.cantidad,0) from exist_cc_consolidado as f  where f.centro_costo=" . $_SESSION['sede_centro_costos'] . " and f.articulo =     idarticulo), 0) as cant,    COALESCE((SELECT SUM(acpt.cantidad) FROM articulo_cantidades_pendientes_tmp as acpt WHERE acpt.articulo_id = idarticulo AND acpt.centro_costo = " . $_SESSION['sede_centro_costos'] . ") +    (SELECT COALESCE(SUM(o.cant_pendiente),0) FROM detalle_orden_compra o JOIN orden_compra p ON (p.id=o.id_ordenc) WHERE o.articulo=idarticulo AND     p.destino = " . $_SESSION['sede_centro_costos'] . " AND o.cant_pendiente>0) , 0) as pendiente,    COALESCE( (select ult_fecha_compra from exist_cc_consolidado as e where e.centro_costo=" . $_SESSION['sede_centro_costos'] . " and e.articulo =  idarticulo), '0000-00-00 00:00:00') as fec_ultma FROM      articulo where      estado =0 and centrocost=" . $_SESSION['linea_neg'] . "  and tipo_articulo=" . $_SESSION['par_tipo_art'] . " and tipo_art_restaurante = " . $_SESSION['tipo_restaurante'] . " and kit_inventario = 0 and es_equivalente = 0 and 	art_descontinuado=0   ) nm_sel_esp " . $_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_RQ_new']['where_pesq']; 
      } 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
      if (!$rt = $this->Db->Execute($nm_comando)) 
      { 
         $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
         exit ; 
      }
      $_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_RQ_new']['tot_geral'][0] = "" . $this->Ini->Nm_lang['lang_msgs_totl'] . ""; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_RQ_new']['tot_geral'][1] = $rt->fields[0] ; 
      $rt->Close(); 
      $_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_RQ_new']['contr_total_geral'] = "OK";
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
function actualizar($codigo)
{
$_SESSION['scriptcase']['solicitar_RQ_new']['contr_erro'] = 'on';
  
 
      $nm_select = "select SUM(cantidad*costopromedio) FROM 
articulo_req WHERE idrequi = $codigo"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dataset = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 $SCrx->fields[0] = str_replace(',', '.', $SCrx->fields[0]);
                 $SCrx->fields[0] = (strpos(strtolower($SCrx->fields[0]), "e")) ? (float)$SCrx->fields[0] : $SCrx->fields[0];
                 $SCrx->fields[0] = (string)$SCrx->fields[0];
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->dataset[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dataset = false;
          $this->dataset_erro = $this->Db->ErrorMsg();
      } 
;



if(!empty($this->dataset[0][0]))
{
 $_SESSION['scriptcase']['solicitar_RQ_new']['contr_erro']='off';	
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
$_SESSION['scriptcase']['solicitar_RQ_new']['contr_erro'] = 'off';
}
function calcular_sugerido($id_articulo)
{
$_SESSION['scriptcase']['solicitar_RQ_new']['contr_erro'] = 'on';
if (!isset($_SESSION['sede_centro_costos'])) {$_SESSION['sede_centro_costos'] = "";}
if (!isset($this->sc_temp_sede_centro_costos)) {$this->sc_temp_sede_centro_costos = (isset($_SESSION['sede_centro_costos'])) ? $_SESSION['sede_centro_costos'] : "";}
  
$_SESSION['scriptcase']['solicitar_RQ_new']['contr_erro']='off';


 
      $nm_select = "SELECT 
if(round((SELECT ((COALESCE(sum(cant),0) / (select meses_sugerido from empresa_matriz)) * 
(select factor_seguridad from empresa_matriz)) FROM 
consolidado_ventas_diarias where 
arti =idarticulo and centro_costo=$this->sc_temp_sede_centro_costos and fecha >= (CURDATE() - INTERVAL
(select meses_sugerido*periodo_dias from empresa_matriz) DAY)) - (select COALESCE(f.cantidad,0) from exist_cc_consolidado as f  where f.centro_costo=$this->sc_temp_sede_centro_costos 
and f.articulo =     idarticulo)-   (select COALESCE (SUM(r.cant_pendiente),0) from articulo_req as r where r.producto=idarticulo and r.centrocosto = $this->sc_temp_sede_centro_costos and r.bandera <>'R')) <0 , 0 , round((SELECT ((COALESCE(sum(cant),0) / (select meses_sugerido from empresa_matriz)) * 
(select factor_seguridad from empresa_matriz)) FROM 
consolidado_ventas_diarias where 
arti =idarticulo and centro_costo=$this->sc_temp_sede_centro_costos and fecha >= (CURDATE() - INTERVAL
(select meses_sugerido*periodo_dias from empresa_matriz) DAY)) - (select COALESCE(f.cantidad,0) from exist_cc_consolidado as f  where f.centro_costo=$this->sc_temp_sede_centro_costos 
and f.articulo =     idarticulo) -   (select COALESCE (SUM(r.cant_pendiente),0) from articulo_req as r where r.producto=idarticulo and r.centrocosto = $this->sc_temp_sede_centro_costos and r.bandera <>'R')))	as sug


FROM 
    articulo
where 
    idarticulo=$id_articulo"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dss = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->dss[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dss = false;
          $this->dss_erro = $this->Db->ErrorMsg();
      } 
;
	
if(empty($this->dss ) or $this->dss[0][0]==NULL){
	$sugiere=0;		
}else{
	$sugiere=$this->dss[0][0];
}	




$mesanterior=$this->mes_anterior($id_articulo);

$mesactual=$this->mes_actual($id_articulo);

return array ($sugiere,$mesactual,$mesanterior);
if (isset($this->sc_temp_sede_centro_costos)) {$_SESSION['sede_centro_costos'] = $this->sc_temp_sede_centro_costos;}
$_SESSION['scriptcase']['solicitar_RQ_new']['contr_erro'] = 'off';
}
function mes_actual($articulo)
{
$_SESSION['scriptcase']['solicitar_RQ_new']['contr_erro'] = 'on';
if (!isset($_SESSION['sede_centro_costos'])) {$_SESSION['sede_centro_costos'] = "";}
if (!isset($this->sc_temp_sede_centro_costos)) {$this->sc_temp_sede_centro_costos = (isset($_SESSION['sede_centro_costos'])) ? $_SESSION['sede_centro_costos'] : "";}
  
$current_mes = date('m');
$current_y = date('Y');






 
      $nm_select = "
	SELECT 
		COALESCE(sum(cv.cantidad),0) as tott 
	FROM 
		articulo_cantidades_vendidas_tmp cv 
	WHERE 
		cv.articulo_id = $articulo AND 
		cv.centro_costo = $this->sc_temp_sede_centro_costos AND 
		MONTH(cv.fecha) = MONTH(CURDATE()) AND 
		YEAR(cv.fecha) = YEAR(CURDATE())
"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds4 = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 $SCrx->fields[0] = str_replace(',', '.', $SCrx->fields[0]);
                 $SCrx->fields[0] = (strpos(strtolower($SCrx->fields[0]), "e")) ? (float)$SCrx->fields[0] : $SCrx->fields[0];
                 $SCrx->fields[0] = (string)$SCrx->fields[0];
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds4[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds4 = false;
          $this->ds4_erro = $this->Db->ErrorMsg();
      } 
;

$venta_realact = $this->ds4[0][0] ? $this->ds4[0][0] : 0;


if($venta_realact<0)
	$venta_realact=0;

return $venta_realact;
if (isset($this->sc_temp_sede_centro_costos)) {$_SESSION['sede_centro_costos'] = $this->sc_temp_sede_centro_costos;}
$_SESSION['scriptcase']['solicitar_RQ_new']['contr_erro'] = 'off';
}
function mes_anterior($articulo_mes)
{
$_SESSION['scriptcase']['solicitar_RQ_new']['contr_erro'] = 'on';
if (!isset($_SESSION['sede_centro_costos'])) {$_SESSION['sede_centro_costos'] = "";}
if (!isset($this->sc_temp_sede_centro_costos)) {$this->sc_temp_sede_centro_costos = (isset($_SESSION['sede_centro_costos'])) ? $_SESSION['sede_centro_costos'] : "";}
  
$ano= date('Y', strtotime('-1 months', strtotime(date('Y-m-d'))));
$mesant= date('m', strtotime('-1 months', strtotime(date('Y-m-d'))));







 
      $nm_select = "
	SELECT 
		COALESCE(sum(cvd.cantidad),0) as tott 
	FROM 
		articulo_cantidades_vendidas_tmp cvd
	WHERE 
		cvd.articulo_id = $articulo_mes AND 
		cvd.centro_costo = $this->sc_temp_sede_centro_costos AND 
		MONTH(cvd.fecha) = MONTH(DATE_SUB(CURDATE(), INTERVAL 1 MONTH )) AND 
		YEAR(cvd.fecha) = YEAR(DATE_SUB(CURDATE(), INTERVAL 1 MONTH ))
"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds4 = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 $SCrx->fields[0] = str_replace(',', '.', $SCrx->fields[0]);
                 $SCrx->fields[0] = (strpos(strtolower($SCrx->fields[0]), "e")) ? (float)$SCrx->fields[0] : $SCrx->fields[0];
                 $SCrx->fields[0] = (string)$SCrx->fields[0];
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds4[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds4 = false;
          $this->ds4_erro = $this->Db->ErrorMsg();
      } 
;


$venta_realm = $this->ds4[0][0] ? $this->ds4[0][0] : 0;

if($venta_realm<0)
	$venta_realm=0;

return $venta_realm;
if (isset($this->sc_temp_sede_centro_costos)) {$_SESSION['sede_centro_costos'] = $this->sc_temp_sede_centro_costos;}
$_SESSION['scriptcase']['solicitar_RQ_new']['contr_erro'] = 'off';
}
}

?>
