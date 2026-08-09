<?php

class grid_dia_sin_iva_reporte_total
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
      if (isset($_SESSION['sc_session'][$this->sc_page]['grid_dia_sin_iva_reporte']['campos_busca']) && !empty($_SESSION['sc_session'][$this->sc_page]['grid_dia_sin_iva_reporte']['campos_busca']))
      { 
          $Busca_temp = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_dia_sin_iva_reporte']['campos_busca'];
          if ($_SESSION['scriptcase']['charset'] != "UTF-8")
          {
              $Busca_temp = NM_conv_charset($Busca_temp, $_SESSION['scriptcase']['charset'], "UTF-8");
          }
      } 
   }

   //---- 
   function quebra_geral_sc_free_total($res_limit=false)
   {
      global $nada, $nm_lang ;
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_dia_sin_iva_reporte']['contr_total_geral'] == "OK") 
      { 
          return; 
      } 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_dia_sin_iva_reporte']['tot_geral'] = array() ;  
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nm_comando = "select count(*) from (SELECT      (SELECT cod FROM tipo_identifica ti WHERE idtipo_identifica = c.tipo_identi) AS tdoc,     c.identificacion AS nid,     c.primer_apell AS apl1,     c.segundo_apell AS apl2,     c.primer_nom AS nom1,     c.segundo_nom AS nom2,     CASE 	WHEN fc.tipo_res = 4 THEN 3         ELSE fc.tipo_res     END AS tifac,     fc.doc_factura AS nufac,     (SELECT d.codigo_dane FROM departamento d WHERE d.iddepartamento = cc.departamento) AS dptofac,     (SELECT mn.cod_dane_mun from municipio mn WHERE mn.idmunicipios = cc.municipio) AS munfac,     DATE(fc.fecha_fact) as fefac,     CASE 	    WHEN fdp.medio_pago = 2 THEN 1 	    WHEN fdp.medio_pago = 4 THEN 2 	    ELSE 4 	END AS medpag,     (SELECT cod FROM tipo_identifica ti WHERE idtipo_identifica = c.tipo_identi) AS tdhab,     c.identificacion AS nithab,     c.primer_apell AS apl1h,     c.segundo_apell AS apl2h,     c.primer_nom AS nom1h,     c.segundo_nom AS nom2h,     fdp.numero_tarjeta AS ncom,     DATE(fc.fecha_fact) AS feent,     'gen' AS gen,     fdc.cant AS nuven,     'unim' AS unim,     a.nombre AS descc,     fdc.precio_venta  AS vauni,     fdc.preciofinal AS vatot,     'val1jun' AS val1jun FROM      factura_caja fc      JOIN factura_detalle_caja fdc ON fdc.id_factura = fc.id_t     JOIN articulo a ON a.idarticulo = fdc.articulo     LEFT JOIN clientes c ON c.id_cliente = fc.cliente     LEFT JOIN centrocostos cc ON cc.codigoempresa = fc.centrocost     LEFT JOIN factura_detalle_pago fdp ON fdp.id_factura = fc.id_t WHERE     fc.estado != 2 AND     fdc.iva = 1 AND      fc.fecha_fact >= '" . $_SESSION['fecha'] . " 00:00:00' AND fc.fecha_fact < ('" . $_SESSION['fecha'] . " 23:59:59' + INTERVAL 1 DAY)) nm_sel_esp " . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_dia_sin_iva_reporte']['where_pesq']; 
      } 
      else 
      { 
          $nm_comando = "select count(*) from (SELECT      (SELECT cod FROM tipo_identifica ti WHERE idtipo_identifica = c.tipo_identi) AS tdoc,     c.identificacion AS nid,     c.primer_apell AS apl1,     c.segundo_apell AS apl2,     c.primer_nom AS nom1,     c.segundo_nom AS nom2,     CASE 	WHEN fc.tipo_res = 4 THEN 3         ELSE fc.tipo_res     END AS tifac,     fc.doc_factura AS nufac,     (SELECT d.codigo_dane FROM departamento d WHERE d.iddepartamento = cc.departamento) AS dptofac,     (SELECT mn.cod_dane_mun from municipio mn WHERE mn.idmunicipios = cc.municipio) AS munfac,     DATE(fc.fecha_fact) as fefac,     CASE 	    WHEN fdp.medio_pago = 2 THEN 1 	    WHEN fdp.medio_pago = 4 THEN 2 	    ELSE 4 	END AS medpag,     (SELECT cod FROM tipo_identifica ti WHERE idtipo_identifica = c.tipo_identi) AS tdhab,     c.identificacion AS nithab,     c.primer_apell AS apl1h,     c.segundo_apell AS apl2h,     c.primer_nom AS nom1h,     c.segundo_nom AS nom2h,     fdp.numero_tarjeta AS ncom,     DATE(fc.fecha_fact) AS feent,     'gen' AS gen,     fdc.cant AS nuven,     'unim' AS unim,     a.nombre AS descc,     fdc.precio_venta  AS vauni,     fdc.preciofinal AS vatot,     'val1jun' AS val1jun FROM      factura_caja fc      JOIN factura_detalle_caja fdc ON fdc.id_factura = fc.id_t     JOIN articulo a ON a.idarticulo = fdc.articulo     LEFT JOIN clientes c ON c.id_cliente = fc.cliente     LEFT JOIN centrocostos cc ON cc.codigoempresa = fc.centrocost     LEFT JOIN factura_detalle_pago fdp ON fdp.id_factura = fc.id_t WHERE     fc.estado != 2 AND     fdc.iva = 1 AND      fc.fecha_fact >= '" . $_SESSION['fecha'] . " 00:00:00' AND fc.fecha_fact < ('" . $_SESSION['fecha'] . " 23:59:59' + INTERVAL 1 DAY)) nm_sel_esp " . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_dia_sin_iva_reporte']['where_pesq']; 
      } 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
      if (!$rt = $this->Db->Execute($nm_comando)) 
      { 
         $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
         exit ; 
      }
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_dia_sin_iva_reporte']['tot_geral'][0] = "" . $this->Ini->Nm_lang['lang_msgs_totl'] . ""; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_dia_sin_iva_reporte']['tot_geral'][1] = $rt->fields[0] ; 
      $rt->Close(); 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_dia_sin_iva_reporte']['contr_total_geral'] = "OK";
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
}

?>
