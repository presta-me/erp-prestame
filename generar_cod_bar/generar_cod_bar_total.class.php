<?php

class generar_cod_bar_total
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
      if (isset($_SESSION['sc_session'][$this->sc_page]['generar_cod_bar']['campos_busca']) && !empty($_SESSION['sc_session'][$this->sc_page]['generar_cod_bar']['campos_busca']))
      { 
          $Busca_temp = $_SESSION['sc_session'][$this->Ini->sc_page]['generar_cod_bar']['campos_busca'];
          if ($_SESSION['scriptcase']['charset'] != "UTF-8")
          {
              $Busca_temp = NM_conv_charset($Busca_temp, $_SESSION['scriptcase']['charset'], "UTF-8");
          }
          $this->idcausacion = $Busca_temp['idcausacion']; 
          $tmp_pos = strpos($this->idcausacion, "##@@");
          if ($tmp_pos !== false && !is_array($this->idcausacion))
          {
              $this->idcausacion = substr($this->idcausacion, 0, $tmp_pos);
          }
          $this->articulo = $Busca_temp['articulo']; 
          $tmp_pos = strpos($this->articulo, "##@@");
          if ($tmp_pos !== false && !is_array($this->articulo))
          {
              $this->articulo = substr($this->articulo, 0, $tmp_pos);
          }
      } 
   }

   //---- 
   function quebra_geral_sc_free_total($res_limit=false)
   {
      global $nada, $nm_lang , $articulo;
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['generar_cod_bar']['contr_total_geral'] == "OK") 
      { 
          return; 
      } 
      $_SESSION['sc_session'][$this->Ini->sc_page]['generar_cod_bar']['tot_geral'] = array() ;  
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nm_comando = "select count(*) from (SELECT      _tmp_detalle_orden_compra.id,      articulo,      valor,      recibida,     idcausacion,     (select statusicon from generado where statusname=genera) as  statusicon,    (select pedido from _tmp_orden_compra where id=idcausacion) as pedido,  (select serial from _tmp_orden_compra where id=idcausacion) as serial,       (select COALESCE(a.valor_venta,0) from lista_precios_venta as a  where a.id_articulo=articulo and a.maestro_id=1 and a.centro_costo=(select ofsolicita from _tmp_orden_compra where  id=idcausacion) limit 1 )  	 as l1, 	  (select COALESCE(b.valor_venta,0) from lista_precios_venta as b where b.id_articulo=articulo and b.maestro_id=2 and b.centro_costo=(select ofsolicita from _tmp_orden_compra where  id=idcausacion)  limit 1)  	 as l2, 	  (select  COALESCE(c.valor_venta,0) from lista_precios_venta as c where c.id_articulo=articulo and c.maestro_id=3 and c.centro_costo=(select ofsolicita from _tmp_orden_compra where  id=idcausacion)  limit 1 )  	 as l3,  	  (select COALESCE(d.valor_venta,0) from lista_precios_venta as d where d.id_articulo=articulo and d.maestro_id=4 and d.centro_costo=(select ofsolicita from _tmp_orden_compra where  id=idcausacion)  limit 1)  	 as l4, 	  (select COALESCE(e.valor_venta,0) from lista_precios_venta as e where e.id_articulo=articulo and e.maestro_id=5 and e.centro_costo=(select ofsolicita from _tmp_orden_compra where  id=idcausacion)  limit 1 )  	 as l5 FROM      _tmp_detalle_orden_compra  where recibida >0  " . $_SESSION['busco3'] . ") nm_sel_esp " . $_SESSION['sc_session'][$this->Ini->sc_page]['generar_cod_bar']['where_pesq']; 
      } 
      else 
      { 
          $nm_comando = "select count(*) from (SELECT      _tmp_detalle_orden_compra.id,      articulo,      valor,      recibida,     idcausacion,     (select statusicon from generado where statusname=genera) as  statusicon,    (select pedido from _tmp_orden_compra where id=idcausacion) as pedido,  (select serial from _tmp_orden_compra where id=idcausacion) as serial,       (select COALESCE(a.valor_venta,0) from lista_precios_venta as a  where a.id_articulo=articulo and a.maestro_id=1 and a.centro_costo=(select ofsolicita from _tmp_orden_compra where  id=idcausacion) limit 1 )  	 as l1, 	  (select COALESCE(b.valor_venta,0) from lista_precios_venta as b where b.id_articulo=articulo and b.maestro_id=2 and b.centro_costo=(select ofsolicita from _tmp_orden_compra where  id=idcausacion)  limit 1)  	 as l2, 	  (select  COALESCE(c.valor_venta,0) from lista_precios_venta as c where c.id_articulo=articulo and c.maestro_id=3 and c.centro_costo=(select ofsolicita from _tmp_orden_compra where  id=idcausacion)  limit 1 )  	 as l3,  	  (select COALESCE(d.valor_venta,0) from lista_precios_venta as d where d.id_articulo=articulo and d.maestro_id=4 and d.centro_costo=(select ofsolicita from _tmp_orden_compra where  id=idcausacion)  limit 1)  	 as l4, 	  (select COALESCE(e.valor_venta,0) from lista_precios_venta as e where e.id_articulo=articulo and e.maestro_id=5 and e.centro_costo=(select ofsolicita from _tmp_orden_compra where  id=idcausacion)  limit 1 )  	 as l5 FROM      _tmp_detalle_orden_compra  where recibida >0  " . $_SESSION['busco3'] . ") nm_sel_esp " . $_SESSION['sc_session'][$this->Ini->sc_page]['generar_cod_bar']['where_pesq']; 
      } 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
      if (!$rt = $this->Db->Execute($nm_comando)) 
      { 
         $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
         exit ; 
      }
      $_SESSION['sc_session'][$this->Ini->sc_page]['generar_cod_bar']['tot_geral'][0] = "" . $this->Ini->Nm_lang['lang_msgs_totl'] . ""; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['generar_cod_bar']['tot_geral'][1] = $rt->fields[0] ; 
      $rt->Close(); 
      $_SESSION['sc_session'][$this->Ini->sc_page]['generar_cod_bar']['contr_total_geral'] = "OK";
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
function trazabilidad($cod, $art, $centro, $id_cau)
{
$_SESSION['scriptcase']['generar_cod_bar']['contr_erro'] = 'on';
if (!isset($_SESSION['usr_empresa'])) {$_SESSION['usr_empresa'] = "";}
if (!isset($this->sc_temp_usr_empresa)) {$this->sc_temp_usr_empresa = (isset($_SESSION['usr_empresa'])) ? $_SESSION['usr_empresa'] : "";}
if (!isset($_SESSION['usr_login'])) {$_SESSION['usr_login'] = "";}
if (!isset($this->sc_temp_usr_login)) {$this->sc_temp_usr_login = (isset($_SESSION['usr_login'])) ? $_SESSION['usr_login'] : "";}
  
$momento_actual=date("Y-m-d H:i:s");

 
      $nm_select = "select factura_proveedor,proveedorid from _tmp_orden_compra where id=$id_cau"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dscau = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 $SCrx->fields[1] = str_replace(',', '.', $SCrx->fields[1]);
                 $SCrx->fields[1] = (strpos(strtolower($SCrx->fields[1]), "e")) ? (float)$SCrx->fields[1] : $SCrx->fields[1];
                 $SCrx->fields[1] = (string)$SCrx->fields[1];
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->dscau[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dscau = false;
          $this->dscau_erro = $this->Db->ErrorMsg();
      } 
;
$num_fact=$this->dscau[0][0];
$num_prov=$this->dscau[0][1];

 
      $nm_select = "select nombre from articulo where idarticulo=$art"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds = false;
          $this->ds_erro = $this->Db->ErrorMsg();
      } 
;
$nomart=$this->ds[0][0];

$insert_table  = 'trazabilidad_seriales';      
$insert_fields = array(   
     'serial' => "'$cod'",
     'articulo' => "'$art'",
	 'fecha_mov' => "'$momento_actual'",
	 'usuario' => "'$this->sc_temp_usr_login'",
	 'tipo_mov' => "'1'",
	 'nombre_articulo' => "'$nomart'",
	 'centro_costo' => "'$centro'",
	 'matriz' => "'$this->sc_temp_usr_empresa'",
	 'observacion' => "'ENTRADA X COMPRA'",
	 'documento' => "'$num_fact'",
	 'proveedor' => "'$num_prov'",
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
if (isset($this->sc_temp_usr_login)) {$_SESSION['usr_login'] = $this->sc_temp_usr_login;}
if (isset($this->sc_temp_usr_empresa)) {$_SESSION['usr_empresa'] = $this->sc_temp_usr_empresa;}
$_SESSION['scriptcase']['generar_cod_bar']['contr_erro'] = 'off';
}
}

?>
