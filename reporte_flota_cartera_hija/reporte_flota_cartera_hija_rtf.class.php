<?php

class reporte_flota_cartera_hija_rtf
{
   var $Db;
   var $Erro;
   var $Ini;
   var $Lookup;
   var $nm_data;
   var $Texto_tag;
   var $Arquivo;
   var $Tit_doc;
   var $sc_proc_grid; 
   var $NM_cmp_hidden = array();

   //---- 
   function __construct()
   {
      $this->nm_data   = new nm_data("es");
      $this->Texto_tag = "";
   }

   //---- 
   function monta_rtf()
   {
      $this->inicializa_vars();
      $this->gera_texto_tag();
      $this->grava_arquivo_rtf();
      if ($this->Ini->sc_export_ajax)
      {
          $this->Arr_result['file_export']  = NM_charset_to_utf8($this->Rtf_f);
          $this->Arr_result['title_export'] = NM_charset_to_utf8($this->Tit_doc);
          $Temp = ob_get_clean();
          if ($Temp !== false && trim($Temp) != "")
          {
              $this->Arr_result['htmOutput'] = NM_charset_to_utf8($Temp);
          }
          $oJson = new Services_JSON();
          echo $oJson->encode($this->Arr_result);
          exit;
      }
      else
      {
          $this->monta_html();
      }
   }

   //----- 
   function inicializa_vars()
   {
      global $nm_lang;
      $dir_raiz          = strrpos($_SERVER['PHP_SELF'],"/") ;  
      $dir_raiz          = substr($_SERVER['PHP_SELF'], 0, $dir_raiz + 1) ;  
      $this->nm_location = $this->Ini->sc_protocolo . $this->Ini->server . $dir_raiz; 
      $this->Arquivo    = "sc_rtf";
      $this->Arquivo   .= "_" . date("YmdHis") . "_" . rand(0, 1000);
      $this->Arquivo   .= "_reporte_flota_cartera_hija";
      $this->Arquivo   .= ".rtf";
      $this->Tit_doc    = "reporte_flota_cartera_hija.rtf";
   }

   //----- 
   function gera_texto_tag()
   {
     global $nm_lang;
      global $nm_nada, $nm_lang;

      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->sc_proc_grid = false; 
      $nm_raiz_img  = ""; 
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['reporte_flota_cartera_hija']['rtf_name']))
      {
          $this->Arquivo = $_SESSION['sc_session'][$this->Ini->sc_page]['reporte_flota_cartera_hija']['rtf_name'];
          $this->Tit_doc = $_SESSION['sc_session'][$this->Ini->sc_page]['reporte_flota_cartera_hija']['rtf_name'];
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['reporte_flota_cartera_hija']['rtf_name']);
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['reporte_flota_cartera_hija']['field_display']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['reporte_flota_cartera_hija']['field_display']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['reporte_flota_cartera_hija']['field_display'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->NM_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['reporte_flota_cartera_hija']['usr_cmp_sel']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['reporte_flota_cartera_hija']['usr_cmp_sel']))
      {
          foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['reporte_flota_cartera_hija']['usr_cmp_sel'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->NM_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['reporte_flota_cartera_hija']['php_cmp_sel']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['reporte_flota_cartera_hija']['php_cmp_sel']))
      {
          foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['reporte_flota_cartera_hija']['php_cmp_sel'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->NM_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
          }
      }
      $this->arr_export = array('label' => array(), 'lines' => array());
      $this->arr_span   = array();
      $this->count_span = 0;

      $this->Texto_tag .= "<table>\r\n";
      $this->Texto_tag .= "<tr>\r\n";
      foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['reporte_flota_cartera_hija']['field_order'] as $Cada_col)
      { 
          $SC_Label = (isset($this->New_label['fecha'])) ? $this->New_label['fecha'] : "Fecha"; 
          if ($Cada_col == "fecha" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['nombre'])) ? $this->New_label['nombre'] : "Nombre"; 
          if ($Cada_col == "nombre" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['vehiculo'])) ? $this->New_label['vehiculo'] : "Vehiculo"; 
          if ($Cada_col == "vehiculo" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['turno'])) ? $this->New_label['turno'] : "Turno"; 
          if ($Cada_col == "turno" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['concepto1'])) ? $this->New_label['concepto1'] : "Concepto"; 
          if ($Cada_col == "concepto1" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['valor'])) ? $this->New_label['valor'] : "Valor"; 
          if ($Cada_col == "valor" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['est'])) ? $this->New_label['est'] : "Movimiento"; 
          if ($Cada_col == "est" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
      } 
      $this->Texto_tag .= "</tr>\r\n";
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['reporte_flota_cartera_hija']['campos_busca']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['reporte_flota_cartera_hija']['campos_busca']))
      { 
          $Busca_temp = $_SESSION['sc_session'][$this->Ini->sc_page]['reporte_flota_cartera_hija']['campos_busca'];
          if ($_SESSION['scriptcase']['charset'] != "UTF-8")
          {
              $Busca_temp = NM_conv_charset($Busca_temp, $_SESSION['scriptcase']['charset'], "UTF-8");
          }
      } 
      $this->nm_field_dinamico = array();
      $this->nm_order_dinamico = array();
      $this->sc_where_orig   = $_SESSION['sc_session'][$this->Ini->sc_page]['reporte_flota_cartera_hija']['where_orig'];
      $this->sc_where_atual  = $_SESSION['sc_session'][$this->Ini->sc_page]['reporte_flota_cartera_hija']['where_pesq'];
      $this->sc_where_filtro = $_SESSION['sc_session'][$this->Ini->sc_page]['reporte_flota_cartera_hija']['where_pesq_filtro'];
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nmgp_select = "SELECT str_replace (convert(char(10),fecha,102), '.', '-') + ' ' + convert(char(8),fecha,20), nombre, vehiculo, turno, Concepto1, valor, est from (SELECT      f.id,     f.nombre,     f.vehiculo,     (SELECT descripcion FROM flota_tipo_deuda WHERE id = f.concepto) as Concepto1,     f.valor,     f.fecha,     (SELECT t.turno FROM flota_prog_detalle_diaria as t WHERE conductor = " . $_SESSION['id_cli'] . " and t.vehiculo = f.vehiculo and t.id_maestro = (select d.id from flota_programacion_maestro as d where d.fecha = date(f.fecha))) as turno,     'DEUDA' AS est FROM      flota_deuda as f WHERE f.nombre= " . $_SESSION['id_cli'] . " GROUP BY f.nombre,f.fecha  UNION  SELECT     c.id_movcliente,    c.cliente,    (SELECT t.vehiculo FROM flota_prog_detalle_diaria as t WHERE conductor = " . $_SESSION['id_cli'] . " and t.id_maestro = (select d.id from flota_programacion_maestro as d where d.fecha = date(c.fecha))) as vehiculo,    'Tarifa' as Concepto1,    sum(c.valor) as total,    c.fecha,    (SELECT t.turno FROM flota_prog_detalle_diaria as t WHERE conductor = " . $_SESSION['id_cli'] . " and t.id_maestro = (select d.id from flota_programacion_maestro as d where d.fecha = date(c.fecha))) as turno,    'DEUDA' as est FROM mov_cliente as c  WHERE c.cliente = " . $_SESSION['id_cli'] . " and (c.tipo = 26 or c.tipo = 27 or c.tipo = 31) GROUP BY c.fecha having total > 0  UNION  SELECT     cl.id_movcliente,    cl.cliente,    (SELECT t.vehiculo FROM flota_prog_detalle_diaria as t WHERE conductor = " . $_SESSION['id_cli'] . " and t.id_maestro = (select d.id from flota_programacion_maestro as d where d.fecha = date(cl.fecha))) as vehiculo,    if(cl.concepto > 0,(SELECT descripcion FROM flota_tipo_deuda WHERE id = cl.concepto),'Tarifa'),    sum(abs(cl.valor)) as tota,    cl.fecha,    (SELECT t.turno FROM flota_prog_detalle_diaria as t WHERE conductor = " . $_SESSION['id_cli'] . " and t.id_maestro = (select d.id from flota_programacion_maestro as d where d.fecha = date(cl.fecha))) as turno,    'ABONO' as est FROM mov_cliente as cl WHERE cl.cliente = " . $_SESSION['id_cli'] . " and cl.tipo = 30 GROUP by cl.cliente, cl.fecha) nm_sel_esp"; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
      { 
          $nmgp_select = "SELECT fecha, nombre, vehiculo, turno, Concepto1, valor, est from (SELECT      f.id,     f.nombre,     f.vehiculo,     (SELECT descripcion FROM flota_tipo_deuda WHERE id = f.concepto) as Concepto1,     f.valor,     f.fecha,     (SELECT t.turno FROM flota_prog_detalle_diaria as t WHERE conductor = " . $_SESSION['id_cli'] . " and t.vehiculo = f.vehiculo and t.id_maestro = (select d.id from flota_programacion_maestro as d where d.fecha = date(f.fecha))) as turno,     'DEUDA' AS est FROM      flota_deuda as f WHERE f.nombre= " . $_SESSION['id_cli'] . " GROUP BY f.nombre,f.fecha  UNION  SELECT     c.id_movcliente,    c.cliente,    (SELECT t.vehiculo FROM flota_prog_detalle_diaria as t WHERE conductor = " . $_SESSION['id_cli'] . " and t.id_maestro = (select d.id from flota_programacion_maestro as d where d.fecha = date(c.fecha))) as vehiculo,    'Tarifa' as Concepto1,    sum(c.valor) as total,    c.fecha,    (SELECT t.turno FROM flota_prog_detalle_diaria as t WHERE conductor = " . $_SESSION['id_cli'] . " and t.id_maestro = (select d.id from flota_programacion_maestro as d where d.fecha = date(c.fecha))) as turno,    'DEUDA' as est FROM mov_cliente as c  WHERE c.cliente = " . $_SESSION['id_cli'] . " and (c.tipo = 26 or c.tipo = 27 or c.tipo = 31) GROUP BY c.fecha having total > 0  UNION  SELECT     cl.id_movcliente,    cl.cliente,    (SELECT t.vehiculo FROM flota_prog_detalle_diaria as t WHERE conductor = " . $_SESSION['id_cli'] . " and t.id_maestro = (select d.id from flota_programacion_maestro as d where d.fecha = date(cl.fecha))) as vehiculo,    if(cl.concepto > 0,(SELECT descripcion FROM flota_tipo_deuda WHERE id = cl.concepto),'Tarifa'),    sum(abs(cl.valor)) as tota,    cl.fecha,    (SELECT t.turno FROM flota_prog_detalle_diaria as t WHERE conductor = " . $_SESSION['id_cli'] . " and t.id_maestro = (select d.id from flota_programacion_maestro as d where d.fecha = date(cl.fecha))) as turno,    'ABONO' as est FROM mov_cliente as cl WHERE cl.cliente = " . $_SESSION['id_cli'] . " and cl.tipo = 30 GROUP by cl.cliente, cl.fecha) nm_sel_esp"; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nmgp_select = "SELECT convert(char(23),fecha,121), nombre, vehiculo, turno, Concepto1, valor, est from (SELECT      f.id,     f.nombre,     f.vehiculo,     (SELECT descripcion FROM flota_tipo_deuda WHERE id = f.concepto) as Concepto1,     f.valor,     f.fecha,     (SELECT t.turno FROM flota_prog_detalle_diaria as t WHERE conductor = " . $_SESSION['id_cli'] . " and t.vehiculo = f.vehiculo and t.id_maestro = (select d.id from flota_programacion_maestro as d where d.fecha = date(f.fecha))) as turno,     'DEUDA' AS est FROM      flota_deuda as f WHERE f.nombre= " . $_SESSION['id_cli'] . " GROUP BY f.nombre,f.fecha  UNION  SELECT     c.id_movcliente,    c.cliente,    (SELECT t.vehiculo FROM flota_prog_detalle_diaria as t WHERE conductor = " . $_SESSION['id_cli'] . " and t.id_maestro = (select d.id from flota_programacion_maestro as d where d.fecha = date(c.fecha))) as vehiculo,    'Tarifa' as Concepto1,    sum(c.valor) as total,    c.fecha,    (SELECT t.turno FROM flota_prog_detalle_diaria as t WHERE conductor = " . $_SESSION['id_cli'] . " and t.id_maestro = (select d.id from flota_programacion_maestro as d where d.fecha = date(c.fecha))) as turno,    'DEUDA' as est FROM mov_cliente as c  WHERE c.cliente = " . $_SESSION['id_cli'] . " and (c.tipo = 26 or c.tipo = 27 or c.tipo = 31) GROUP BY c.fecha having total > 0  UNION  SELECT     cl.id_movcliente,    cl.cliente,    (SELECT t.vehiculo FROM flota_prog_detalle_diaria as t WHERE conductor = " . $_SESSION['id_cli'] . " and t.id_maestro = (select d.id from flota_programacion_maestro as d where d.fecha = date(cl.fecha))) as vehiculo,    if(cl.concepto > 0,(SELECT descripcion FROM flota_tipo_deuda WHERE id = cl.concepto),'Tarifa'),    sum(abs(cl.valor)) as tota,    cl.fecha,    (SELECT t.turno FROM flota_prog_detalle_diaria as t WHERE conductor = " . $_SESSION['id_cli'] . " and t.id_maestro = (select d.id from flota_programacion_maestro as d where d.fecha = date(cl.fecha))) as turno,    'ABONO' as est FROM mov_cliente as cl WHERE cl.cliente = " . $_SESSION['id_cli'] . " and cl.tipo = 30 GROUP by cl.cliente, cl.fecha) nm_sel_esp"; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
      { 
          $nmgp_select = "SELECT fecha, nombre, vehiculo, turno, Concepto1, valor, est from (SELECT      f.id,     f.nombre,     f.vehiculo,     (SELECT descripcion FROM flota_tipo_deuda WHERE id = f.concepto) as Concepto1,     f.valor,     f.fecha,     (SELECT t.turno FROM flota_prog_detalle_diaria as t WHERE conductor = " . $_SESSION['id_cli'] . " and t.vehiculo = f.vehiculo and t.id_maestro = (select d.id from flota_programacion_maestro as d where d.fecha = date(f.fecha))) as turno,     'DEUDA' AS est FROM      flota_deuda as f WHERE f.nombre= " . $_SESSION['id_cli'] . " GROUP BY f.nombre,f.fecha  UNION  SELECT     c.id_movcliente,    c.cliente,    (SELECT t.vehiculo FROM flota_prog_detalle_diaria as t WHERE conductor = " . $_SESSION['id_cli'] . " and t.id_maestro = (select d.id from flota_programacion_maestro as d where d.fecha = date(c.fecha))) as vehiculo,    'Tarifa' as Concepto1,    sum(c.valor) as total,    c.fecha,    (SELECT t.turno FROM flota_prog_detalle_diaria as t WHERE conductor = " . $_SESSION['id_cli'] . " and t.id_maestro = (select d.id from flota_programacion_maestro as d where d.fecha = date(c.fecha))) as turno,    'DEUDA' as est FROM mov_cliente as c  WHERE c.cliente = " . $_SESSION['id_cli'] . " and (c.tipo = 26 or c.tipo = 27 or c.tipo = 31) GROUP BY c.fecha having total > 0  UNION  SELECT     cl.id_movcliente,    cl.cliente,    (SELECT t.vehiculo FROM flota_prog_detalle_diaria as t WHERE conductor = " . $_SESSION['id_cli'] . " and t.id_maestro = (select d.id from flota_programacion_maestro as d where d.fecha = date(cl.fecha))) as vehiculo,    if(cl.concepto > 0,(SELECT descripcion FROM flota_tipo_deuda WHERE id = cl.concepto),'Tarifa'),    sum(abs(cl.valor)) as tota,    cl.fecha,    (SELECT t.turno FROM flota_prog_detalle_diaria as t WHERE conductor = " . $_SESSION['id_cli'] . " and t.id_maestro = (select d.id from flota_programacion_maestro as d where d.fecha = date(cl.fecha))) as turno,    'ABONO' as est FROM mov_cliente as cl WHERE cl.cliente = " . $_SESSION['id_cli'] . " and cl.tipo = 30 GROUP by cl.cliente, cl.fecha) nm_sel_esp"; 
       } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
      { 
          $nmgp_select = "SELECT EXTEND(fecha, YEAR TO FRACTION), nombre, vehiculo, turno, Concepto1, valor, est from (SELECT      f.id,     f.nombre,     f.vehiculo,     (SELECT descripcion FROM flota_tipo_deuda WHERE id = f.concepto) as Concepto1,     f.valor,     f.fecha,     (SELECT t.turno FROM flota_prog_detalle_diaria as t WHERE conductor = " . $_SESSION['id_cli'] . " and t.vehiculo = f.vehiculo and t.id_maestro = (select d.id from flota_programacion_maestro as d where d.fecha = date(f.fecha))) as turno,     'DEUDA' AS est FROM      flota_deuda as f WHERE f.nombre= " . $_SESSION['id_cli'] . " GROUP BY f.nombre,f.fecha  UNION  SELECT     c.id_movcliente,    c.cliente,    (SELECT t.vehiculo FROM flota_prog_detalle_diaria as t WHERE conductor = " . $_SESSION['id_cli'] . " and t.id_maestro = (select d.id from flota_programacion_maestro as d where d.fecha = date(c.fecha))) as vehiculo,    'Tarifa' as Concepto1,    sum(c.valor) as total,    c.fecha,    (SELECT t.turno FROM flota_prog_detalle_diaria as t WHERE conductor = " . $_SESSION['id_cli'] . " and t.id_maestro = (select d.id from flota_programacion_maestro as d where d.fecha = date(c.fecha))) as turno,    'DEUDA' as est FROM mov_cliente as c  WHERE c.cliente = " . $_SESSION['id_cli'] . " and (c.tipo = 26 or c.tipo = 27 or c.tipo = 31) GROUP BY c.fecha having total > 0  UNION  SELECT     cl.id_movcliente,    cl.cliente,    (SELECT t.vehiculo FROM flota_prog_detalle_diaria as t WHERE conductor = " . $_SESSION['id_cli'] . " and t.id_maestro = (select d.id from flota_programacion_maestro as d where d.fecha = date(cl.fecha))) as vehiculo,    if(cl.concepto > 0,(SELECT descripcion FROM flota_tipo_deuda WHERE id = cl.concepto),'Tarifa'),    sum(abs(cl.valor)) as tota,    cl.fecha,    (SELECT t.turno FROM flota_prog_detalle_diaria as t WHERE conductor = " . $_SESSION['id_cli'] . " and t.id_maestro = (select d.id from flota_programacion_maestro as d where d.fecha = date(cl.fecha))) as turno,    'ABONO' as est FROM mov_cliente as cl WHERE cl.cliente = " . $_SESSION['id_cli'] . " and cl.tipo = 30 GROUP by cl.cliente, cl.fecha) nm_sel_esp"; 
       } 
      else 
      { 
          $nmgp_select = "SELECT fecha, nombre, vehiculo, turno, Concepto1, valor, est from (SELECT      f.id,     f.nombre,     f.vehiculo,     (SELECT descripcion FROM flota_tipo_deuda WHERE id = f.concepto) as Concepto1,     f.valor,     f.fecha,     (SELECT t.turno FROM flota_prog_detalle_diaria as t WHERE conductor = " . $_SESSION['id_cli'] . " and t.vehiculo = f.vehiculo and t.id_maestro = (select d.id from flota_programacion_maestro as d where d.fecha = date(f.fecha))) as turno,     'DEUDA' AS est FROM      flota_deuda as f WHERE f.nombre= " . $_SESSION['id_cli'] . " GROUP BY f.nombre,f.fecha  UNION  SELECT     c.id_movcliente,    c.cliente,    (SELECT t.vehiculo FROM flota_prog_detalle_diaria as t WHERE conductor = " . $_SESSION['id_cli'] . " and t.id_maestro = (select d.id from flota_programacion_maestro as d where d.fecha = date(c.fecha))) as vehiculo,    'Tarifa' as Concepto1,    sum(c.valor) as total,    c.fecha,    (SELECT t.turno FROM flota_prog_detalle_diaria as t WHERE conductor = " . $_SESSION['id_cli'] . " and t.id_maestro = (select d.id from flota_programacion_maestro as d where d.fecha = date(c.fecha))) as turno,    'DEUDA' as est FROM mov_cliente as c  WHERE c.cliente = " . $_SESSION['id_cli'] . " and (c.tipo = 26 or c.tipo = 27 or c.tipo = 31) GROUP BY c.fecha having total > 0  UNION  SELECT     cl.id_movcliente,    cl.cliente,    (SELECT t.vehiculo FROM flota_prog_detalle_diaria as t WHERE conductor = " . $_SESSION['id_cli'] . " and t.id_maestro = (select d.id from flota_programacion_maestro as d where d.fecha = date(cl.fecha))) as vehiculo,    if(cl.concepto > 0,(SELECT descripcion FROM flota_tipo_deuda WHERE id = cl.concepto),'Tarifa'),    sum(abs(cl.valor)) as tota,    cl.fecha,    (SELECT t.turno FROM flota_prog_detalle_diaria as t WHERE conductor = " . $_SESSION['id_cli'] . " and t.id_maestro = (select d.id from flota_programacion_maestro as d where d.fecha = date(cl.fecha))) as turno,    'ABONO' as est FROM mov_cliente as cl WHERE cl.cliente = " . $_SESSION['id_cli'] . " and cl.tipo = 30 GROUP by cl.cliente, cl.fecha) nm_sel_esp"; 
      } 
      $nmgp_select .= " " . $_SESSION['sc_session'][$this->Ini->sc_page]['reporte_flota_cartera_hija']['where_pesq'];
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['reporte_flota_cartera_hija']['where_resumo']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['reporte_flota_cartera_hija']['where_resumo'])) 
      { 
          if (empty($_SESSION['sc_session'][$this->Ini->sc_page]['reporte_flota_cartera_hija']['where_pesq'])) 
          { 
              $nmgp_select .= " where " . $_SESSION['sc_session'][$this->Ini->sc_page]['reporte_flota_cartera_hija']['where_resumo']; 
          } 
          else
          { 
              $nmgp_select .= " and (" . $_SESSION['sc_session'][$this->Ini->sc_page]['reporte_flota_cartera_hija']['where_resumo'] . ")"; 
          } 
      } 
      $nmgp_order_by = $_SESSION['sc_session'][$this->Ini->sc_page]['reporte_flota_cartera_hija']['order_grid'];
      $nmgp_select .= $nmgp_order_by; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nmgp_select;
      $rs = $this->Db->Execute($nmgp_select);
      if ($rs === false && !$rs->EOF && $GLOBALS["NM_ERRO_IBASE"] != 1)
      {
         $this->Erro->mensagem(__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
         exit;
      }
      $this->SC_seq_register = 0;
      while (!$rs->EOF)
      {
         $this->SC_seq_register++;
         $this->Texto_tag .= "<tr>\r\n";
         $this->fecha = $rs->fields[0] ;  
         $this->nombre = $rs->fields[1] ;  
         $this->nombre = (string)$this->nombre;
         $this->vehiculo = $rs->fields[2] ;  
         $this->vehiculo = (string)$this->vehiculo;
         $this->turno = $rs->fields[3] ;  
         $this->turno = (string)$this->turno;
         $this->concepto1 = $rs->fields[4] ;  
         $this->valor = $rs->fields[5] ;  
         $this->valor =  str_replace(",", ".", $this->valor);
         $this->valor = (strpos(strtolower($this->valor), "e")) ? (float)$this->valor : $this->valor; 
         $this->valor = (string)$this->valor;
         $this->est = $rs->fields[6] ;  
         //----- lookup - nombre
         $this->look_nombre = $this->nombre; 
         $this->Lookup->lookup_nombre($this->look_nombre, $this->nombre) ; 
         $this->look_nombre = ($this->look_nombre == "&nbsp;") ? "" : $this->look_nombre; 
         //----- lookup - vehiculo
         $this->look_vehiculo = $this->vehiculo; 
         $this->Lookup->lookup_vehiculo($this->look_vehiculo, $this->vehiculo) ; 
         $this->look_vehiculo = ($this->look_vehiculo == "&nbsp;") ? "" : $this->look_vehiculo; 
         //----- lookup - turno
         $this->look_turno = $this->turno; 
         $this->Lookup->lookup_turno($this->look_turno, $this->turno) ; 
         $this->look_turno = ($this->look_turno == "&nbsp;") ? "" : $this->look_turno; 
         $this->sc_proc_grid = true; 
         foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['reporte_flota_cartera_hija']['field_order'] as $Cada_col)
         { 
            if (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off")
            { 
                $NM_func_exp = "NM_export_" . $Cada_col;
                $this->$NM_func_exp();
            } 
         } 
         $this->Texto_tag .= "</tr>\r\n";
         $rs->MoveNext();
      }
      $this->Texto_tag .= "</table>\r\n";
      $rs->Close();
   }
   //----- fecha
   function NM_export_fecha()
   {
         if (substr($this->fecha, 10, 1) == "-") 
         { 
             $this->fecha = substr($this->fecha, 0, 10) . " " . substr($this->fecha, 11);
         } 
         if (substr($this->fecha, 13, 1) == ".") 
         { 
            $this->fecha = substr($this->fecha, 0, 13) . ":" . substr($this->fecha, 14, 2) . ":" . substr($this->fecha, 17);
         } 
         $conteudo_x =  $this->fecha;
         nm_conv_limpa_dado($conteudo_x, "YYYY-MM-DD HH:II:SS");
         if (is_numeric($conteudo_x) && strlen($conteudo_x) > 0) 
         { 
             $this->nm_data->SetaData($this->fecha, "YYYY-MM-DD HH:II:SS  ");
             $this->fecha = $this->nm_data->FormataSaida($this->nm_data->FormatRegion("DH", "ddmmaaaa;hhiiss"));
         } 
         if (!NM_is_utf8($this->fecha))
         {
             $this->fecha = sc_convert_encoding($this->fecha, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->fecha = str_replace('<', '&lt;', $this->fecha);
         $this->fecha = str_replace('>', '&gt;', $this->fecha);
         $this->Texto_tag .= "<td>" . $this->fecha . "</td>\r\n";
   }
   //----- nombre
   function NM_export_nombre()
   {
         nmgp_Form_Num_Val($this->look_nombre, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if (!NM_is_utf8($this->look_nombre))
         {
             $this->look_nombre = sc_convert_encoding($this->look_nombre, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->look_nombre = str_replace('<', '&lt;', $this->look_nombre);
         $this->look_nombre = str_replace('>', '&gt;', $this->look_nombre);
         $this->Texto_tag .= "<td>" . $this->look_nombre . "</td>\r\n";
   }
   //----- vehiculo
   function NM_export_vehiculo()
   {
         $this->look_vehiculo = html_entity_decode($this->look_vehiculo, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->look_vehiculo = strip_tags($this->look_vehiculo);
         if (!NM_is_utf8($this->look_vehiculo))
         {
             $this->look_vehiculo = sc_convert_encoding($this->look_vehiculo, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->look_vehiculo = str_replace('<', '&lt;', $this->look_vehiculo);
         $this->look_vehiculo = str_replace('>', '&gt;', $this->look_vehiculo);
         $this->Texto_tag .= "<td>" . $this->look_vehiculo . "</td>\r\n";
   }
   //----- turno
   function NM_export_turno()
   {
         $this->look_turno = html_entity_decode($this->look_turno, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->look_turno = strip_tags($this->look_turno);
         if (!NM_is_utf8($this->look_turno))
         {
             $this->look_turno = sc_convert_encoding($this->look_turno, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->look_turno = str_replace('<', '&lt;', $this->look_turno);
         $this->look_turno = str_replace('>', '&gt;', $this->look_turno);
         $this->Texto_tag .= "<td>" . $this->look_turno . "</td>\r\n";
   }
   //----- concepto1
   function NM_export_concepto1()
   {
         $this->concepto1 = html_entity_decode($this->concepto1, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->concepto1 = strip_tags($this->concepto1);
         if (!NM_is_utf8($this->concepto1))
         {
             $this->concepto1 = sc_convert_encoding($this->concepto1, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->concepto1 = str_replace('<', '&lt;', $this->concepto1);
         $this->concepto1 = str_replace('>', '&gt;', $this->concepto1);
         $this->Texto_tag .= "<td>" . $this->concepto1 . "</td>\r\n";
   }
   //----- valor
   function NM_export_valor()
   {
         nmgp_Form_Num_Val($this->valor, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "0", "S", "2", $_SESSION['scriptcase']['reg_conf']['monet_simb'], "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
         if (!NM_is_utf8($this->valor))
         {
             $this->valor = sc_convert_encoding($this->valor, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->valor = str_replace('<', '&lt;', $this->valor);
         $this->valor = str_replace('>', '&gt;', $this->valor);
         $this->Texto_tag .= "<td>" . $this->valor . "</td>\r\n";
   }
   //----- est
   function NM_export_est()
   {
         $this->est = html_entity_decode($this->est, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->est = strip_tags($this->est);
         if (!NM_is_utf8($this->est))
         {
             $this->est = sc_convert_encoding($this->est, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->est = str_replace('<', '&lt;', $this->est);
         $this->est = str_replace('>', '&gt;', $this->est);
         $this->Texto_tag .= "<td>" . $this->est . "</td>\r\n";
   }

   //----- 
   function grava_arquivo_rtf()
   {
      global $nm_lang, $doc_wrap;
      $this->Rtf_f = $this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      $rtf_f       = fopen($this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo, "w");
      require_once($this->Ini->path_third      . "/rtf_new/document_generator/cl_xml2driver.php"); 
      $text_ok  =  "<?xml version=\"1.0\" encoding=\"UTF-8\" ?>\r\n"; 
      $text_ok .=  "<DOC config_file=\"" . $this->Ini->path_third . "/rtf_new/doc_config.inc\" >\r\n"; 
      $text_ok .=  $this->Texto_tag; 
      $text_ok .=  "</DOC>\r\n"; 
      $xml = new nDOCGEN($text_ok,"RTF"); 
      fwrite($rtf_f, $xml->get_result_file());
      fclose($rtf_f);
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
   //---- 
   function monta_html()
   {
      global $nm_url_saida, $nm_lang;
      include($this->Ini->path_btn . $this->Ini->Str_btn_grid);
      unset($_SESSION['sc_session'][$this->Ini->sc_page]['reporte_flota_cartera_hija']['rtf_file']);
      if (is_file($this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['reporte_flota_cartera_hija']['rtf_file'] = $this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      }
      $path_doc_md5 = md5($this->Ini->path_imag_temp . "/" . $this->Arquivo);
      $_SESSION['sc_session'][$this->Ini->sc_page]['reporte_flota_cartera_hija'][$path_doc_md5][0] = $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      $_SESSION['sc_session'][$this->Ini->sc_page]['reporte_flota_cartera_hija'][$path_doc_md5][1] = $this->Tit_doc;
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN"
            "http://www.w3.org/TR/1999/REC-html401-19991224/loose.dtd">
<HTML<?php echo $_SESSION['scriptcase']['reg_conf']['html_dir'] ?>>
<HEAD>
 <TITLE>Saldos Clientes :: RTF</TITLE>
 <META http-equiv="Content-Type" content="text/html; charset=<?php echo $_SESSION['scriptcase']['charset_html'] ?>" />
<?php
if ($_SESSION['scriptcase']['proc_mobile'])
{
?>
  <meta name="viewport" content="width=device-width; initial-scale=1.0; maximum-scale=1.0; user-scalable=0;" />
<?php
}
?>
  <META http-equiv="Expires" content="Fri, Jan 01 1900 00:00:00 GMT"/>
  <META http-equiv="Last-Modified" content="<?php echo gmdate("D, d M Y H:i:s"); ?> GMT"/>
  <META http-equiv="Cache-Control" content="no-store, no-cache, must-revalidate"/>
  <META http-equiv="Cache-Control" content="post-check=0, pre-check=0"/>
  <META http-equiv="Pragma" content="no-cache"/>
 <link rel="shortcut icon" href="../_lib/img/scriptcase__NM__ico__NM__favicon.ico">
  <link rel="stylesheet" type="text/css" href="../_lib/css/<?php echo $this->Ini->str_schema_all ?>_export.css" /> 
  <link rel="stylesheet" type="text/css" href="../_lib/css/<?php echo $this->Ini->str_schema_all ?>_export<?php echo $_SESSION['scriptcase']['reg_conf']['css_dir'] ?>.css" /> 
  <link rel="stylesheet" type="text/css" href="../_lib/buttons/<?php echo $this->Ini->Str_btn_css ?>" /> 
</HEAD>
<BODY class="scExportPage">
<?php echo $this->Ini->Ajax_result_set ?>
<table style="border-collapse: collapse; border-width: 0; height: 100%; width: 100%"><tr><td style="padding: 0; text-align: center; vertical-align: middle">
 <table class="scExportTable" align="center">
  <tr>
   <td class="scExportTitle" style="height: 25px">RTF</td>
  </tr>
  <tr>
   <td class="scExportLine" style="width: 100%">
    <table style="border-collapse: collapse; border-width: 0; width: 100%"><tr><td class="scExportLineFont" style="padding: 3px 0 0 0" id="idMessage">
    <?php echo $this->Ini->Nm_lang['lang_othr_file_msge'] ?>
    </td><td class="scExportLineFont" style="text-align:right; padding: 3px 0 0 0">
     <?php echo nmButtonOutput($this->arr_buttons, "bexportview", "document.Fview.submit()", "document.Fview.submit()", "idBtnView", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "", "only_text", "text_right", "", "", "", "", "", "");
 ?>
     <?php echo nmButtonOutput($this->arr_buttons, "bdownload", "document.Fdown.submit()", "document.Fdown.submit()", "idBtnDown", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "", "only_text", "text_right", "", "", "", "", "", "");
 ?>
     <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "document.F0.submit()", "document.F0.submit()", "idBtnBack", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "", "only_text", "text_right", "", "", "", "", "", "");
 ?>
    </td></tr></table>
   </td>
  </tr>
 </table>
</td></tr></table>
<form name="Fview" method="get" action="<?php echo $this->Ini->path_imag_temp . "/" . $this->Arquivo ?>" target="_blank" style="display: none"> 
</form>
<form name="Fdown" method="get" action="reporte_flota_cartera_hija_download.php" target="_blank" style="display: none"> 
<input type="hidden" name="script_case_init" value="<?php echo NM_encode_input($this->Ini->sc_page); ?>"> 
<input type="hidden" name="nm_tit_doc" value="reporte_flota_cartera_hija"> 
<input type="hidden" name="nm_name_doc" value="<?php echo $path_doc_md5 ?>"> 
</form>
<FORM name="F0" method=post action="./"> 
<INPUT type="hidden" name="script_case_init" value="<?php echo NM_encode_input($this->Ini->sc_page); ?>"> 
<INPUT type="hidden" name="script_case_session" value="<?php echo NM_encode_input(session_id()); ?>"> 
<INPUT type="hidden" name="nmgp_opcao" value="volta_grid"> 
</FORM> 
</BODY>
</HTML>
<?php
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
