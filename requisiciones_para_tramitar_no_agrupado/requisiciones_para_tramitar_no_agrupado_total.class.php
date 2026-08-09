<?php

class requisiciones_para_tramitar_no_agrupado_total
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
      if (isset($_SESSION['sc_session'][$this->sc_page]['requisiciones_para_tramitar_no_agrupado']['campos_busca']) && !empty($_SESSION['sc_session'][$this->sc_page]['requisiciones_para_tramitar_no_agrupado']['campos_busca']))
      { 
          $Busca_temp = $_SESSION['sc_session'][$this->Ini->sc_page]['requisiciones_para_tramitar_no_agrupado']['campos_busca'];
          if ($_SESSION['scriptcase']['charset'] != "UTF-8")
          {
              $Busca_temp = NM_conv_charset($Busca_temp, $_SESSION['scriptcase']['charset'], "UTF-8");
          }
          $this->ref = $Busca_temp['ref']; 
          $tmp_pos = strpos($this->ref, "##@@");
          if ($tmp_pos !== false && !is_array($this->ref))
          {
              $this->ref = substr($this->ref, 0, $tmp_pos);
          }
          $this->nombre = $Busca_temp['nombre']; 
          $tmp_pos = strpos($this->nombre, "##@@");
          if ($tmp_pos !== false && !is_array($this->nombre))
          {
              $this->nombre = substr($this->nombre, 0, $tmp_pos);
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
          $this->marca = $Busca_temp['marca']; 
          $tmp_pos = strpos($this->marca, "##@@");
          if ($tmp_pos !== false && !is_array($this->marca))
          {
              $this->marca = substr($this->marca, 0, $tmp_pos);
          }
          $this->subcentro = $Busca_temp['subcentro']; 
          $tmp_pos = strpos($this->subcentro, "##@@");
          if ($tmp_pos !== false && !is_array($this->subcentro))
          {
              $this->subcentro = substr($this->subcentro, 0, $tmp_pos);
          }
      } 
   }

   //---- 
   function quebra_geral_requ($res_limit=false)
   {
      global $nada, $nm_lang , $subcentro, $grupo, $subgrupo, $unidad, $marca, $prov_mejor;
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['requisiciones_para_tramitar_no_agrupado']['contr_total_geral'] == "OK") 
      { 
          return; 
      } 
      $_SESSION['sc_session'][$this->Ini->sc_page]['requisiciones_para_tramitar_no_agrupado']['tot_geral'] = array() ;  
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nm_comando = "select count(*) from (SELECT  	(SELECT idarticulo FROM articulo WHERE idarticulo = producto) AS idarticulo, 	(SELECT LPAD(referencia_anter,5,'0') FROM articulo WHERE idarticulo=producto) AS ref, 	(SELECT estado FROM articulo WHERE idarticulo=producto) AS estado, 	(SELECT grupo FROM articulo WHERE idarticulo=producto) AS grupo, 	(SELECT subgrupo FROM articulo WHERE idarticulo=producto) AS subgrupo, 	(SELECT nombre FROM articulo WHERE idarticulo=producto) AS nombre, 	undmedida AS unidad, 	(SELECT marca FROM articulo WHERE idarticulo=producto) AS marca, 	(SELECT cantidad FROM articulo WHERE idarticulo=producto) AS cantidad, 	cant_pendiente AS SOLICITADO , 	(SELECT ultimo_costo FROM articulo WHERE idarticulo=producto) AS ultimo_costo, 	(SELECT `id_artp` FROM `articulo_proveedor` WHERE `codarticulo_interno`=producto AND precio_actual=(SELECT  MIN(NULLIF(precio_actual,0)) FROM articulo_proveedor WHERE `codarticulo_interno`=producto) limit 1) AS dato, 	IFNULL((SELECT COALESCE(precio_actual,0) FROM articulo_proveedor WHERE id_artp = (SELECT dato )),0) AS mejorprecio, 	IFNULL((SELECT COALESCE(cod_provee,0) FROM articulo_proveedor WHERE id_artp = (SELECT dato )),0) AS prov_mejor, 	producto, 	r.cod AS requ,         r.subcentro, 	COALESCE((SELECT po.numero_orden FROM presupuesto_ot po WHERE po.id = r.orden_servicio), '- - -') AS orden_servicio, r.id, ar.id as art_req_id, r.centrocosto FROM  	articulo_req ar 	INNER JOIN requisiciones r ON idrequi = r.id WHERE  	ar.bandera='E' AND ar.ordenid = 0 " . $_SESSION['sedes_usuario'] . " AND producto IN (SELECT idarticulo FROM articulo WHERE centrocost=" . $_SESSION['lnegocio'] . " AND tipo_art_restaurante = 0) having SOLICITADO > 0  ) nm_sel_esp " . $_SESSION['sc_session'][$this->Ini->sc_page]['requisiciones_para_tramitar_no_agrupado']['where_pesq']; 
      } 
      else 
      { 
          $nm_comando = "select count(*) from (SELECT  	(SELECT idarticulo FROM articulo WHERE idarticulo = producto) AS idarticulo, 	(SELECT LPAD(referencia_anter,5,'0') FROM articulo WHERE idarticulo=producto) AS ref, 	(SELECT estado FROM articulo WHERE idarticulo=producto) AS estado, 	(SELECT grupo FROM articulo WHERE idarticulo=producto) AS grupo, 	(SELECT subgrupo FROM articulo WHERE idarticulo=producto) AS subgrupo, 	(SELECT nombre FROM articulo WHERE idarticulo=producto) AS nombre, 	undmedida AS unidad, 	(SELECT marca FROM articulo WHERE idarticulo=producto) AS marca, 	(SELECT cantidad FROM articulo WHERE idarticulo=producto) AS cantidad, 	cant_pendiente AS SOLICITADO , 	(SELECT ultimo_costo FROM articulo WHERE idarticulo=producto) AS ultimo_costo, 	(SELECT `id_artp` FROM `articulo_proveedor` WHERE `codarticulo_interno`=producto AND precio_actual=(SELECT  MIN(NULLIF(precio_actual,0)) FROM articulo_proveedor WHERE `codarticulo_interno`=producto) limit 1) AS dato, 	IFNULL((SELECT COALESCE(precio_actual,0) FROM articulo_proveedor WHERE id_artp = (SELECT dato )),0) AS mejorprecio, 	IFNULL((SELECT COALESCE(cod_provee,0) FROM articulo_proveedor WHERE id_artp = (SELECT dato )),0) AS prov_mejor, 	producto, 	r.cod AS requ,         r.subcentro, 	COALESCE((SELECT po.numero_orden FROM presupuesto_ot po WHERE po.id = r.orden_servicio), '- - -') AS orden_servicio, r.id, ar.id as art_req_id, r.centrocosto FROM  	articulo_req ar 	INNER JOIN requisiciones r ON idrequi = r.id WHERE  	ar.bandera='E' AND ar.ordenid = 0 " . $_SESSION['sedes_usuario'] . " AND producto IN (SELECT idarticulo FROM articulo WHERE centrocost=" . $_SESSION['lnegocio'] . " AND tipo_art_restaurante = 0) having SOLICITADO > 0  ) nm_sel_esp " . $_SESSION['sc_session'][$this->Ini->sc_page]['requisiciones_para_tramitar_no_agrupado']['where_pesq']; 
      } 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
      if (!$rt = $this->Db->Execute($nm_comando)) 
      { 
         $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
         exit ; 
      }
      $_SESSION['sc_session'][$this->Ini->sc_page]['requisiciones_para_tramitar_no_agrupado']['tot_geral'][0] = "" . $this->Ini->Nm_lang['lang_msgs_totl'] . ""; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['requisiciones_para_tramitar_no_agrupado']['tot_geral'][1] = $rt->fields[0] ; 
      $rt->Close(); 
      $_SESSION['sc_session'][$this->Ini->sc_page]['requisiciones_para_tramitar_no_agrupado']['contr_total_geral'] = "OK";
   } 

   //-----  requ
   function quebra_requ_requ($requ, $arg_sum_requ) 
   {
      global $tot_requ, $subcentro, $grupo, $subgrupo, $unidad, $marca, $prov_mejor;
      $tot_requ = array() ;  
      $tot_requ[0] = $requ ; 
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
function actualizar_bandera($articuloprod, $codigoc, $id_req)
{
$_SESSION['scriptcase']['requisiciones_para_tramitar_no_agrupado']['contr_erro'] = 'on';
  
$_SESSION['scriptcase']['requisiciones_para_tramitar_no_agrupado']['contr_erro']='off';
			
 
      $nm_select = "select idrequi,id,centrocosto from articulo_req where bandera='E' and producto = $articuloprod AND idrequi = $id_req"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsreqarticulo = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 $SCrx->fields[0] = str_replace(',', '.', $SCrx->fields[0]);
                 $SCrx->fields[1] = str_replace(',', '.', $SCrx->fields[1]);
                 $SCrx->fields[2] = str_replace(',', '.', $SCrx->fields[2]);
                 $SCrx->fields[0] = (strpos(strtolower($SCrx->fields[0]), "e")) ? (float)$SCrx->fields[0] : $SCrx->fields[0];
                 $SCrx->fields[0] = (string)$SCrx->fields[0];
                 $SCrx->fields[1] = (strpos(strtolower($SCrx->fields[1]), "e")) ? (float)$SCrx->fields[1] : $SCrx->fields[1];
                 $SCrx->fields[1] = (string)$SCrx->fields[1];
                 $SCrx->fields[2] = (strpos(strtolower($SCrx->fields[2]), "e")) ? (float)$SCrx->fields[2] : $SCrx->fields[2];
                 $SCrx->fields[2] = (string)$SCrx->fields[2];
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->dsreqarticulo[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsreqarticulo = false;
          $this->dsreqarticulo_erro = $this->Db->ErrorMsg();
      } 
;


$codigosid = count($this->dsreqarticulo );

for($y=0;$y<$codigosid;$y++) {

	$temporal=$this->dsreqarticulo[$y][0];
	
	$tmpid=$this->dsreqarticulo[$y][1];
	
	if($temporal != 0) {
		
		
     $nm_select = "UPDATE articulo_req SET bandera='$codigoc',contadorbandera=0,cant_pendiente=0 			WHERE id = $tmpid"; 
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

		
     $nm_select = "UPDATE requisiciones SET estado = 3 WHERE id = $temporal"; 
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
$_SESSION['scriptcase']['requisiciones_para_tramitar_no_agrupado']['contr_erro'] = 'off';
}
function actualizar_calculos_oc($numorden)
{
$_SESSION['scriptcase']['requisiciones_para_tramitar_no_agrupado']['contr_erro'] = 'on';
  
 
      $nm_select = "
	SELECT 
		SUM((cantidad*valor) -dscto +iva),
		SUM(cantidad*valor),
		SUM(dscto),
		SUM(iva),
		SUM(cantidad) 
	FROM 
		detalle_orden_compra WHERE id_ordenc = $numorden"; 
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
                 $SCrx->fields[1] = str_replace(',', '.', $SCrx->fields[1]);
                 $SCrx->fields[2] = str_replace(',', '.', $SCrx->fields[2]);
                 $SCrx->fields[3] = str_replace(',', '.', $SCrx->fields[3]);
                 $SCrx->fields[4] = str_replace(',', '.', $SCrx->fields[4]);
                 $SCrx->fields[0] = (strpos(strtolower($SCrx->fields[0]), "e")) ? (float)$SCrx->fields[0] : $SCrx->fields[0];
                 $SCrx->fields[0] = (string)$SCrx->fields[0];
                 $SCrx->fields[1] = (strpos(strtolower($SCrx->fields[1]), "e")) ? (float)$SCrx->fields[1] : $SCrx->fields[1];
                 $SCrx->fields[1] = (string)$SCrx->fields[1];
                 $SCrx->fields[2] = (strpos(strtolower($SCrx->fields[2]), "e")) ? (float)$SCrx->fields[2] : $SCrx->fields[2];
                 $SCrx->fields[2] = (string)$SCrx->fields[2];
                 $SCrx->fields[3] = (strpos(strtolower($SCrx->fields[3]), "e")) ? (float)$SCrx->fields[3] : $SCrx->fields[3];
                 $SCrx->fields[3] = (string)$SCrx->fields[3];
                 $SCrx->fields[4] = (strpos(strtolower($SCrx->fields[4]), "e")) ? (float)$SCrx->fields[4] : $SCrx->fields[4];
                 $SCrx->fields[4] = (string)$SCrx->fields[4];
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

 $totalorden = ($this->dataset[0][0]);
 $sub_total= ($this->dataset[0][1]);
 $descuentos= ($this->dataset[0][2]);
 $impuestoiva=($this->dataset[0][3]);
 $item= ($this->dataset[0][4]); 


     $nm_select = "UPDATE orden_compra SET total = $totalorden, subtotal = $sub_total, descuento=$descuentos, iva=$impuestoiva ,cant_items = $item   WHERE id = $numorden"; 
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
$_SESSION['scriptcase']['requisiciones_para_tramitar_no_agrupado']['contr_erro'] = 'off';
}
function actualizar_presupuesto($art_rec, $req_id)
{
$_SESSION['scriptcase']['requisiciones_para_tramitar_no_agrupado']['contr_erro'] = 'on';
  
 
      $nm_select = "SELECT orden_servicio FROM requisiciones WHERE id=$req_id"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsr = array();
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
                        $this->dsr[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsr = false;
          $this->dsr_erro = $this->Db->ErrorMsg();
      } 
;
if(!empty($this->dsr )){

	$ods_id=$this->dsr[0][0];

	 
      $nm_select = "SELECT id  FROM presupuesto_ods WHERE idpresupuesto_ot = $ods_id"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsn = array();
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
                        $this->dsn[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsn = false;
          $this->dsn_erro = $this->Db->ErrorMsg();
      } 
;

	if(!empty($this->dsn )){

		$presupuesto_id = $this->dsn[0][0];

		 
      $nm_select = "SELECT producto, cantidad FROM articulo_req WHERE idrequi = $req_id and producto = $art_rec"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsf = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 $SCrx->fields[0] = str_replace(',', '.', $SCrx->fields[0]);
                 $SCrx->fields[1] = str_replace(',', '.', $SCrx->fields[1]);
                 $SCrx->fields[0] = (strpos(strtolower($SCrx->fields[0]), "e")) ? (float)$SCrx->fields[0] : $SCrx->fields[0];
                 $SCrx->fields[0] = (string)$SCrx->fields[0];
                 $SCrx->fields[1] = (strpos(strtolower($SCrx->fields[1]), "e")) ? (float)$SCrx->fields[1] : $SCrx->fields[1];
                 $SCrx->fields[1] = (string)$SCrx->fields[1];
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->dsf[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsf = false;
          $this->dsf_erro = $this->Db->ErrorMsg();
      } 
;

		if(!empty($this->dsf )){


			foreach($this->dsf  as $value){

				$art_r = $value[0];

				$cant_r = $value[1];


				 
      $nm_select = "
			SELECT 
				saldo_cant,
				cant
			FROM 
				presupuesto_detalle_ods 
			WHERE 
				articulo = $art_r AND id_presupuesto_ot = $presupuesto_id AND bandera = 1"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dss = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 $SCrx->fields[0] = str_replace(',', '.', $SCrx->fields[0]);
                 $SCrx->fields[1] = str_replace(',', '.', $SCrx->fields[1]);
                 $SCrx->fields[0] = (strpos(strtolower($SCrx->fields[0]), "e")) ? (float)$SCrx->fields[0] : $SCrx->fields[0];
                 $SCrx->fields[0] = (string)$SCrx->fields[0];
                 $SCrx->fields[1] = (strpos(strtolower($SCrx->fields[1]), "e")) ? (float)$SCrx->fields[1] : $SCrx->fields[1];
                 $SCrx->fields[1] = (string)$SCrx->fields[1];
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

				if(!empty($this->dss )){

					$cant_saldo = $this->dss[0][0];

					$this->cantidad = $this->dss[0][1];


					if($this->cantidad >= $cant_r){

						
     $nm_select = "UPDATE presupuesto_detalle_ods SET saldo_cant = saldo_cant + $cant_r WHERE articulo = $art_r  			AND id_presupuesto_ot = $presupuesto_id AND bandera = 1"; 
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


					}else{


						$restante = $cant_r - $this->cantidad;

						
     $nm_select = "UPDATE presupuesto_detalle_ods SET saldo_cant = saldo_cant + $this->cantidad WHERE articulo = $art_r  			AND id_presupuesto_ot = $presupuesto_id AND bandera = 1"; 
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


						
     $nm_select = "UPDATE presupuesto_detalle_ods SET saldo_cant = saldo_cant + $restante WHERE articulo = $art_r  			AND id_presupuesto_ot = $presupuesto_id AND bandera = 2"; 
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
				}else{
					
     $nm_select = "UPDATE presupuesto_detalle_ods SET saldo_cant = saldo_cant + $cant_r WHERE articulo = $art_r  			AND id_presupuesto_ot = $presupuesto_id AND bandera = 2"; 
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
	}
}
$_SESSION['scriptcase']['requisiciones_para_tramitar_no_agrupado']['contr_erro'] = 'off';
}
function buscar_precio_iva_art($productoart, $id_proveeart)
{
$_SESSION['scriptcase']['requisiciones_para_tramitar_no_agrupado']['contr_erro'] = 'on';
if (!isset($_SESSION['prospecto'])) {$_SESSION['prospecto'] = "";}
if (!isset($this->sc_temp_prospecto)) {$this->sc_temp_prospecto = (isset($_SESSION['prospecto'])) ? $_SESSION['prospecto'] : "";}
  
$_SESSION['scriptcase']['requisiciones_para_tramitar_no_agrupado']['contr_erro']='off';

$outiva=iva_articulo($productoart,'iva_compra');

	
 
      $nm_select = "select valor from proyecto_detalleoc,proyecto_orden_compra 
where id_proyectoc=$this->sc_temp_prospecto and estado=1 and articulo=$productoart and proveedor=$id_proveeart"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->rs = array();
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
                        $this->rs[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->rs = false;
          $this->rs_erro = $this->Db->ErrorMsg();
      } 
;


if (isset($this->rs[0][0]))     
{
    $outvalor = $this->rs[0][0];
}
		else     
{
	$outvalor = 0;
}

 
      $nm_select = "select dscto from articulo_proveedor where cod_provee=$id_proveeart and codarticulo_interno=$productoart"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsctop = array();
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
                        $this->dsctop[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsctop = false;
          $this->dsctop_erro = $this->Db->ErrorMsg();
      } 
;
$dscto_new_oc=$this->dsctop[0][0];
if($dscto_new_oc > 0){
	$valordscto=$this->dsctop[0][0];
}else{
	
	$valordscto=0;
}

return array ($outiva,$outvalor,$valordscto);
if (isset($this->sc_temp_prospecto)) {$_SESSION['prospecto'] = $this->sc_temp_prospecto;}
$_SESSION['scriptcase']['requisiciones_para_tramitar_no_agrupado']['contr_erro'] = 'off';
}
function calculos($quanty, $valorartprovee, $descuentoprovee, $ivacobradoart)
{
$_SESSION['scriptcase']['requisiciones_para_tramitar_no_agrupado']['contr_erro'] = 'on';
  
$dsctototal =(($quanty*$valorartprovee)*$descuentoprovee)/100;

$resuliva   =((($quanty*$valorartprovee) - $dsctototal)*$ivacobradoart/100);

$totalcampo =((($quanty*$valorartprovee)-$dsctototal)+$resuliva);


return array ($dsctototal,$resuliva,$totalcampo);

$_SESSION['scriptcase']['requisiciones_para_tramitar_no_agrupado']['contr_erro'] = 'off';
}
function update_bandera($ident, $idoc, $cant_comprar)
{
$_SESSION['scriptcase']['requisiciones_para_tramitar_no_agrupado']['contr_erro'] = 'on';
  

     $nm_select = "UPDATE articulo_req SET contadorbandera = 0, ordenid = $idoc, cant_pendiente=$cant_comprar WHERE id = $ident"; 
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
$_SESSION['scriptcase']['requisiciones_para_tramitar_no_agrupado']['contr_erro'] = 'off';
}
}

?>
