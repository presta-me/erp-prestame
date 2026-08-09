<?php

class grid_estado_cuentas_remisiones_rtf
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
          $oJson = new Services_JSON();
          echo $oJson->encode($this->Arr_result);
          exit;
      }
      else
      {
          $this->progress_bar_end();
      }
   }

   //----- 
   function inicializa_vars()
   {
      global $nm_lang;
      if (isset($GLOBALS['nmgp_parms']) && !empty($GLOBALS['nmgp_parms'])) 
      { 
          $GLOBALS['nmgp_parms'] = str_replace("@aspass@", "'", $GLOBALS['nmgp_parms']);
          $todox = str_replace("?#?@?@?", "?#?@ ?@?", $GLOBALS["nmgp_parms"]);
          $todo  = explode("?@?", $todox);
          foreach ($todo as $param)
          {
               $cadapar = explode("?#?", $param);
               if (1 < sizeof($cadapar))
               {
                   if (substr($cadapar[0], 0, 11) == "SC_glo_par_")
                   {
                       $cadapar[0] = substr($cadapar[0], 11);
                       $cadapar[1] = $_SESSION[$cadapar[1]];
                   }
                   if (isset($GLOBALS['sc_conv_var'][$cadapar[0]]))
                   {
                       $cadapar[0] = $GLOBALS['sc_conv_var'][$cadapar[0]];
                   }
                   elseif (isset($GLOBALS['sc_conv_var'][strtolower($cadapar[0])]))
                   {
                       $cadapar[0] = $GLOBALS['sc_conv_var'][strtolower($cadapar[0])];
                   }
                   nm_limpa_str_grid_estado_cuentas_remisiones($cadapar[1]);
                   nm_protect_num_grid_estado_cuentas_remisiones($cadapar[0], $cadapar[1]);
                   if ($cadapar[1] == "@ ") {$cadapar[1] = trim($cadapar[1]); }
                   $Tmp_par   = $cadapar[0];
                   $$Tmp_par = $cadapar[1];
                   if ($Tmp_par == "nmgp_opcao")
                   {
                       $_SESSION['sc_session'][$script_case_init]['grid_estado_cuentas_remisiones']['opcao'] = $cadapar[1];
                   }
               }
          }
      }
      if (isset($sqlcc)) 
      {
          $_SESSION['sqlcc'] = $sqlcc;
          nm_limpa_str_grid_estado_cuentas_remisiones($_SESSION["sqlcc"]);
      }
      if (isset($usr_login)) 
      {
          $_SESSION['usr_login'] = $usr_login;
          nm_limpa_str_grid_estado_cuentas_remisiones($_SESSION["usr_login"]);
      }
      if (isset($entrada_select)) 
      {
          $_SESSION['entrada_select'] = $entrada_select;
          nm_limpa_str_grid_estado_cuentas_remisiones($_SESSION["entrada_select"]);
      }
      if (isset($usr_centrocostos)) 
      {
          $_SESSION['usr_centrocostos'] = $usr_centrocostos;
          nm_limpa_str_grid_estado_cuentas_remisiones($_SESSION["usr_centrocostos"]);
      }
      $dir_raiz          = strrpos($_SERVER['PHP_SELF'],"/") ;  
      $dir_raiz          = substr($_SERVER['PHP_SELF'], 0, $dir_raiz + 1) ;  
      $this->nm_location = $this->Ini->sc_protocolo . $this->Ini->server . $dir_raiz; 
      require_once($this->Ini->path_aplicacao . "grid_estado_cuentas_remisiones_total.class.php"); 
      $this->Tot      = new grid_estado_cuentas_remisiones_total($this->Ini->sc_page);
      $this->prep_modulos("Tot");
      $Gb_geral = "quebra_geral_" . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_estado_cuentas_remisiones']['SC_Ind_Groupby'];
      if (method_exists($this->Tot,$Gb_geral))
      {
          $this->Tot->$Gb_geral();
          $this->count_ger = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_estado_cuentas_remisiones']['tot_geral'][1];
      }
      if (!$this->Ini->sc_export_ajax) {
          require_once($this->Ini->path_lib_php . "/sc_progress_bar.php");
          $this->pb = new scProgressBar();
          $this->pb->setRoot($this->Ini->root);
          $this->pb->setDir($_SESSION['scriptcase']['grid_estado_cuentas_remisiones']['glo_nm_path_imag_temp'] . "/");
          $this->pb->setProgressbarMd5($_GET['pbmd5']);
          $this->pb->initialize();
          $this->pb->setReturnUrl("./");
          $this->pb->setReturnOption('volta_grid');
          $this->pb->setTotalSteps($this->count_ger);
      }
      $this->Arquivo    = "sc_rtf";
      $this->Arquivo   .= "_" . date("YmdHis") . "_" . rand(0, 1000);
      $this->Arquivo   .= "_grid_estado_cuentas_remisiones";
      $this->Arquivo   .= ".rtf";
      $this->Tit_doc    = "grid_estado_cuentas_remisiones.rtf";
   }
   //---- 
   function prep_modulos($modulo)
   {
      $this->$modulo->Ini    = $this->Ini;
      $this->$modulo->Db     = $this->Db;
      $this->$modulo->Erro   = $this->Erro;
      $this->$modulo->Lookup = $this->Lookup;
   }


   //----- 
   function gera_texto_tag()
   {
     global $nm_lang;
      global $nm_nada, $nm_lang;

      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->sc_proc_grid = false; 
      $nm_raiz_img  = ""; 
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['grid_estado_cuentas_remisiones']['field_display']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['grid_estado_cuentas_remisiones']['field_display']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['grid_estado_cuentas_remisiones']['field_display'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->NM_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_estado_cuentas_remisiones']['usr_cmp_sel']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_estado_cuentas_remisiones']['usr_cmp_sel']))
      {
          foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_estado_cuentas_remisiones']['usr_cmp_sel'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->NM_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_estado_cuentas_remisiones']['php_cmp_sel']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_estado_cuentas_remisiones']['php_cmp_sel']))
      {
          foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_estado_cuentas_remisiones']['php_cmp_sel'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->NM_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
          }
      }
      $this->sc_where_orig   = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_estado_cuentas_remisiones']['where_orig'];
      $this->sc_where_atual  = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_estado_cuentas_remisiones']['where_pesq'];
      $this->sc_where_filtro = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_estado_cuentas_remisiones']['where_pesq_filtro'];
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_estado_cuentas_remisiones']['campos_busca']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_estado_cuentas_remisiones']['campos_busca']))
      { 
          $Busca_temp = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_estado_cuentas_remisiones']['campos_busca'];
          if ($_SESSION['scriptcase']['charset'] != "UTF-8")
          {
              $Busca_temp = NM_conv_charset($Busca_temp, $_SESSION['scriptcase']['charset'], "UTF-8");
          }
          $this->fecha = $Busca_temp['fecha']; 
          $tmp_pos = strpos($this->fecha, "##@@");
          if ($tmp_pos !== false && !is_array($this->fecha))
          {
              $this->fecha = substr($this->fecha, 0, $tmp_pos);
          }
          $this->fecha_2 = $Busca_temp['fecha_input_2']; 
          $this->centro_costo = $Busca_temp['centro_costo']; 
          $tmp_pos = strpos($this->centro_costo, "##@@");
          if ($tmp_pos !== false && !is_array($this->centro_costo))
          {
              $this->centro_costo = substr($this->centro_costo, 0, $tmp_pos);
          }
          $this->cliente = $Busca_temp['cliente']; 
          $tmp_pos = strpos($this->cliente, "##@@");
          if ($tmp_pos !== false && !is_array($this->cliente))
          {
              $this->cliente = substr($this->cliente, 0, $tmp_pos);
          }
          $this->usuario = $Busca_temp['usuario']; 
          $tmp_pos = strpos($this->usuario, "##@@");
          if ($tmp_pos !== false && !is_array($this->usuario))
          {
              $this->usuario = substr($this->usuario, 0, $tmp_pos);
          }
          $this->saldo = $Busca_temp['saldo']; 
          $tmp_pos = strpos($this->saldo, "##@@");
          if ($tmp_pos !== false && !is_array($this->saldo))
          {
              $this->saldo = substr($this->saldo, 0, $tmp_pos);
          }
      } 
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_estado_cuentas_remisiones']['rtf_name']))
      {
          $Pos = strrpos($_SESSION['sc_session'][$this->Ini->sc_page]['grid_estado_cuentas_remisiones']['rtf_name'], ".");
          if ($Pos === false) {
              $_SESSION['sc_session'][$this->Ini->sc_page]['grid_estado_cuentas_remisiones']['rtf_name'] .= ".rtf";
          }
          $this->Arquivo = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_estado_cuentas_remisiones']['rtf_name'];
          $this->Tit_doc = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_estado_cuentas_remisiones']['rtf_name'];
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_estado_cuentas_remisiones']['rtf_name']);
      }
      $this->arr_export = array('label' => array(), 'lines' => array());
      $this->arr_span   = array();

      $this->Texto_tag .= "<table>\r\n";
      $this->Texto_tag .= "<tr>\r\n";
      foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_estado_cuentas_remisiones']['field_order'] as $Cada_col)
      { 
          $SC_Label = (isset($this->New_label['f'])) ? $this->New_label['f'] : "Nombre"; 
          if ($Cada_col == "f" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['cliente'])) ? $this->New_label['cliente'] : "Identificacion"; 
          if ($Cada_col == "cliente" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['fecha'])) ? $this->New_label['fecha'] : "Fecha"; 
          if ($Cada_col == "fecha" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['fechavence'])) ? $this->New_label['fechavence'] : "F. Vence"; 
          if ($Cada_col == "fechavence" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['cod'])) ? $this->New_label['cod'] : "Cod"; 
          if ($Cada_col == "cod" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['centro_costo'])) ? $this->New_label['centro_costo'] : "Sede"; 
          if ($Cada_col == "centro_costo" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['saldo'])) ? $this->New_label['saldo'] : "Saldo"; 
          if ($Cada_col == "saldo" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['cant'])) ? $this->New_label['cant'] : "Cant. remitida"; 
          if ($Cada_col == "cant" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['preciof'])) ? $this->New_label['preciof'] : "Precio final"; 
          if ($Cada_col == "preciof" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['factu'])) ? $this->New_label['factu'] : "Cant. por facturar"; 
          if ($Cada_col == "factu" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['cant_devuelta'])) ? $this->New_label['cant_devuelta'] : "Cant Devuelta"; 
          if ($Cada_col == "cant_devuelta" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['ttl_dev'])) ? $this->New_label['ttl_dev'] : "Valor devolución"; 
          if ($Cada_col == "ttl_dev" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['total_rem'])) ? $this->New_label['total_rem'] : "Total"; 
          if ($Cada_col == "total_rem" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['pdf'])) ? $this->New_label['pdf'] : ""; 
          if ($Cada_col == "pdf" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
      } 
      $this->Texto_tag .= "</tr>\r\n";
      $this->nm_field_dinamico = array();
      $this->nm_order_dinamico = array();
      $nmgp_select_count = "SELECT count(*) AS countTest from (SELECT     r.id_t,     r.cliente as f,     r.cliente,     r.cod,  r.centro_costo,     SUM(((rd.preciofinal / rd.cant) * rd.facturar)) AS saldo,      SUM(rd.cant) AS cant,     (SUM(rd.preciofinal)+(SELECT  		COALESCE(SUM(total), 0) 	FROM  		devolucion_remision_detalle dr 	WHERE idmaestro IN (SELECT id from devolucion_remision dr WHERE remision =r.id_t))) as preciof,     SUM(rd.facturar) as factu,     r.fecha,     r.usuario,     cant_devuelta,     r.fechavence FROM     remisiones_detalle rd      LEFT JOIN  remisiones r ON (r.id_t = rd.id_cotizacion) WHERE  	r.estado != 2 GROUP BY r.cliente, r.cod,  r.centro_costo) nm_sel_esp"; 
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nmgp_select = "SELECT f, cliente, str_replace (convert(char(10),fecha,102), '.', '-') + ' ' + convert(char(8),fecha,20), str_replace (convert(char(10),fechavence,102), '.', '-') + ' ' + convert(char(8),fechavence,20), cod, centro_costo, saldo, cant, preciof, factu, cant_devuelta, id_t from (SELECT     r.id_t,     r.cliente as f,     r.cliente,     r.cod,  r.centro_costo,     SUM(((rd.preciofinal / rd.cant) * rd.facturar)) AS saldo,      SUM(rd.cant) AS cant,     (SUM(rd.preciofinal)+(SELECT  		COALESCE(SUM(total), 0) 	FROM  		devolucion_remision_detalle dr 	WHERE idmaestro IN (SELECT id from devolucion_remision dr WHERE remision =r.id_t))) as preciof,     SUM(rd.facturar) as factu,     r.fecha,     r.usuario,     cant_devuelta,     r.fechavence FROM     remisiones_detalle rd      LEFT JOIN  remisiones r ON (r.id_t = rd.id_cotizacion) WHERE  	r.estado != 2 GROUP BY r.cliente, r.cod,  r.centro_costo) nm_sel_esp"; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
      { 
          $nmgp_select = "SELECT f, cliente, fecha, fechavence, cod, centro_costo, saldo, cant, preciof, factu, cant_devuelta, id_t from (SELECT     r.id_t,     r.cliente as f,     r.cliente,     r.cod,  r.centro_costo,     SUM(((rd.preciofinal / rd.cant) * rd.facturar)) AS saldo,      SUM(rd.cant) AS cant,     (SUM(rd.preciofinal)+(SELECT  		COALESCE(SUM(total), 0) 	FROM  		devolucion_remision_detalle dr 	WHERE idmaestro IN (SELECT id from devolucion_remision dr WHERE remision =r.id_t))) as preciof,     SUM(rd.facturar) as factu,     r.fecha,     r.usuario,     cant_devuelta,     r.fechavence FROM     remisiones_detalle rd      LEFT JOIN  remisiones r ON (r.id_t = rd.id_cotizacion) WHERE  	r.estado != 2 GROUP BY r.cliente, r.cod,  r.centro_costo) nm_sel_esp"; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nmgp_select = "SELECT f, cliente, convert(char(23),fecha,121), convert(char(23),fechavence,121), cod, centro_costo, saldo, cant, preciof, factu, cant_devuelta, id_t from (SELECT     r.id_t,     r.cliente as f,     r.cliente,     r.cod,  r.centro_costo,     SUM(((rd.preciofinal / rd.cant) * rd.facturar)) AS saldo,      SUM(rd.cant) AS cant,     (SUM(rd.preciofinal)+(SELECT  		COALESCE(SUM(total), 0) 	FROM  		devolucion_remision_detalle dr 	WHERE idmaestro IN (SELECT id from devolucion_remision dr WHERE remision =r.id_t))) as preciof,     SUM(rd.facturar) as factu,     r.fecha,     r.usuario,     cant_devuelta,     r.fechavence FROM     remisiones_detalle rd      LEFT JOIN  remisiones r ON (r.id_t = rd.id_cotizacion) WHERE  	r.estado != 2 GROUP BY r.cliente, r.cod,  r.centro_costo) nm_sel_esp"; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
      { 
          $nmgp_select = "SELECT f, cliente, fecha, fechavence, cod, centro_costo, saldo, cant, preciof, factu, cant_devuelta, id_t from (SELECT     r.id_t,     r.cliente as f,     r.cliente,     r.cod,  r.centro_costo,     SUM(((rd.preciofinal / rd.cant) * rd.facturar)) AS saldo,      SUM(rd.cant) AS cant,     (SUM(rd.preciofinal)+(SELECT  		COALESCE(SUM(total), 0) 	FROM  		devolucion_remision_detalle dr 	WHERE idmaestro IN (SELECT id from devolucion_remision dr WHERE remision =r.id_t))) as preciof,     SUM(rd.facturar) as factu,     r.fecha,     r.usuario,     cant_devuelta,     r.fechavence FROM     remisiones_detalle rd      LEFT JOIN  remisiones r ON (r.id_t = rd.id_cotizacion) WHERE  	r.estado != 2 GROUP BY r.cliente, r.cod,  r.centro_costo) nm_sel_esp"; 
       } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
      { 
          $nmgp_select = "SELECT f, cliente, EXTEND(fecha, YEAR TO FRACTION), EXTEND(fechavence, YEAR TO DAY), cod, centro_costo, saldo, cant, preciof, factu, cant_devuelta, id_t from (SELECT     r.id_t,     r.cliente as f,     r.cliente,     r.cod,  r.centro_costo,     SUM(((rd.preciofinal / rd.cant) * rd.facturar)) AS saldo,      SUM(rd.cant) AS cant,     (SUM(rd.preciofinal)+(SELECT  		COALESCE(SUM(total), 0) 	FROM  		devolucion_remision_detalle dr 	WHERE idmaestro IN (SELECT id from devolucion_remision dr WHERE remision =r.id_t))) as preciof,     SUM(rd.facturar) as factu,     r.fecha,     r.usuario,     cant_devuelta,     r.fechavence FROM     remisiones_detalle rd      LEFT JOIN  remisiones r ON (r.id_t = rd.id_cotizacion) WHERE  	r.estado != 2 GROUP BY r.cliente, r.cod,  r.centro_costo) nm_sel_esp"; 
       } 
      else 
      { 
          $nmgp_select = "SELECT f, cliente, fecha, fechavence, cod, centro_costo, saldo, cant, preciof, factu, cant_devuelta, id_t from (SELECT     r.id_t,     r.cliente as f,     r.cliente,     r.cod,  r.centro_costo,     SUM(((rd.preciofinal / rd.cant) * rd.facturar)) AS saldo,      SUM(rd.cant) AS cant,     (SUM(rd.preciofinal)+(SELECT  		COALESCE(SUM(total), 0) 	FROM  		devolucion_remision_detalle dr 	WHERE idmaestro IN (SELECT id from devolucion_remision dr WHERE remision =r.id_t))) as preciof,     SUM(rd.facturar) as factu,     r.fecha,     r.usuario,     cant_devuelta,     r.fechavence FROM     remisiones_detalle rd      LEFT JOIN  remisiones r ON (r.id_t = rd.id_cotizacion) WHERE  	r.estado != 2 GROUP BY r.cliente, r.cod,  r.centro_costo) nm_sel_esp"; 
      } 
      $nmgp_select .= " " . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_estado_cuentas_remisiones']['where_pesq'];
      $nmgp_select_count .= " " . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_estado_cuentas_remisiones']['where_pesq'];
      $nmgp_order_by = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_estado_cuentas_remisiones']['order_grid'];
      $nmgp_select .= $nmgp_order_by; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nmgp_select_count;
      $rt = $this->Db->Execute($nmgp_select_count);
      if ($rt === false && !$rt->EOF && $GLOBALS["NM_ERRO_IBASE"] != 1)
      {
         $this->Erro->mensagem(__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
         exit;
      }
      $this->count_ger = $rt->fields[0];
      $rt->Close();
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nmgp_select;
      $rs = $this->Db->Execute($nmgp_select);
      if ($rs === false && !$rs->EOF && $GLOBALS["NM_ERRO_IBASE"] != 1)
      {
         $this->Erro->mensagem(__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
         exit;
      }
      $this->SC_seq_register = 0;
      $PB_tot = (isset($this->count_ger) && $this->count_ger > 0) ? "/" . $this->count_ger : "";
      while (!$rs->EOF)
      {
         $this->SC_seq_register++;
         if (!$this->Ini->sc_export_ajax) {
             $Mens_bar = NM_charset_to_utf8($this->Ini->Nm_lang['lang_othr_prcs']);
             $this->pb->setProgressbarMessage($Mens_bar . ": " . $this->SC_seq_register . $PB_tot);
             $this->pb->addSteps(1);
         }
         $this->Texto_tag .= "<tr>\r\n";
         $this->f = $rs->fields[0] ;  
         $this->f = (string)$this->f;
         $this->cliente = $rs->fields[1] ;  
         $this->cliente = (string)$this->cliente;
         $this->fecha = $rs->fields[2] ;  
         $this->fechavence = $rs->fields[3] ;  
         $this->cod = $rs->fields[4] ;  
         $this->centro_costo = $rs->fields[5] ;  
         $this->centro_costo = (string)$this->centro_costo;
         $this->saldo = $rs->fields[6] ;  
         $this->saldo =  str_replace(",", ".", $this->saldo);
         $this->saldo = (strpos(strtolower($this->saldo), "e")) ? (float)$this->saldo : $this->saldo; 
         $this->saldo = (string)$this->saldo;
         $this->cant = $rs->fields[7] ;  
         $this->cant = (strpos(strtolower($this->cant), "e")) ? (float)$this->cant : $this->cant; 
         $this->cant = (string)$this->cant;
         $this->preciof = $rs->fields[8] ;  
         $this->preciof =  str_replace(",", ".", $this->preciof);
         $this->preciof = (strpos(strtolower($this->preciof), "e")) ? (float)$this->preciof : $this->preciof; 
         $this->preciof = (string)$this->preciof;
         $this->factu = $rs->fields[9] ;  
         $this->factu = (strpos(strtolower($this->factu), "e")) ? (float)$this->factu : $this->factu; 
         $this->factu = (string)$this->factu;
         $this->cant_devuelta = $rs->fields[10] ;  
         $this->cant_devuelta = (strpos(strtolower($this->cant_devuelta), "e")) ? (float)$this->cant_devuelta : $this->cant_devuelta; 
         $this->cant_devuelta = (string)$this->cant_devuelta;
         $this->id_t = $rs->fields[11] ;  
         $this->id_t = (string)$this->id_t;
         $this->Orig_f = $this->f;
         $this->Orig_cliente = $this->cliente;
         $this->Orig_fecha = $this->fecha;
         $this->Orig_fechavence = $this->fechavence;
         $this->Orig_cod = $this->cod;
         $this->Orig_centro_costo = $this->centro_costo;
         $this->Orig_saldo = $this->saldo;
         $this->Orig_cant = $this->cant;
         $this->Orig_preciof = $this->preciof;
         $this->Orig_factu = $this->factu;
         $this->Orig_cant_devuelta = $this->cant_devuelta;
         $this->Orig_id_t = $this->id_t;
         //----- lookup - f
         $this->look_f = $this->f; 
         $this->Lookup->lookup_f($this->look_f, $this->f) ; 
         $this->look_f = ($this->look_f == "&nbsp;") ? "" : $this->look_f; 
         //----- lookup - cliente
         $this->look_cliente = $this->cliente; 
         $this->Lookup->lookup_cliente($this->look_cliente, $this->cliente) ; 
         $this->look_cliente = ($this->look_cliente == "&nbsp;") ? "" : $this->look_cliente; 
         //----- lookup - centro_costo
         $this->look_centro_costo = $this->centro_costo; 
         $this->Lookup->lookup_centro_costo($this->look_centro_costo, $this->centro_costo) ; 
         $this->look_centro_costo = ($this->look_centro_costo == "&nbsp;") ? "" : $this->look_centro_costo; 
         $this->sc_proc_grid = true; 
         $_SESSION['scriptcase']['grid_estado_cuentas_remisiones']['contr_erro'] = 'on';
  
      $nm_select = "
	SELECT 
		COALESCE(SUM(total), 0)
	FROM 
		devolucion_remision_detalle drd 
	WHERE idmaestro IN (SELECT id from devolucion_remision dr WHERE remision = ".$this->id_t  .")
"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_ttl_dev = array();
     if ($this->id_t !== "")
     { 
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_ttl_dev[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_ttl_dev = false;
          $this->ds_ttl_dev_erro = $this->Db->ErrorMsg();
      } 
     } 
;

$this->ttl_dev  = !empty($this->ds_ttl_dev ) ? $this->ds_ttl_dev[0][0] : 0;
$this->total_rem  = $this->preciof  - $this->ttl_dev ;
$_SESSION['scriptcase']['grid_estado_cuentas_remisiones']['contr_erro'] = 'off'; 
         foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_estado_cuentas_remisiones']['field_order'] as $Cada_col)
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
      if(isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_estado_cuentas_remisiones']['export_sel_columns']['field_order']))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_estado_cuentas_remisiones']['field_order'] = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_estado_cuentas_remisiones']['export_sel_columns']['field_order'];
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_estado_cuentas_remisiones']['export_sel_columns']['field_order']);
      }
      if(isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_estado_cuentas_remisiones']['export_sel_columns']['usr_cmp_sel']))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_estado_cuentas_remisiones']['usr_cmp_sel'] = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_estado_cuentas_remisiones']['export_sel_columns']['usr_cmp_sel'];
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_estado_cuentas_remisiones']['export_sel_columns']['usr_cmp_sel']);
      }
      $rs->Close();
   }
   //----- f
   function NM_export_f()
   {
         nmgp_Form_Num_Val($this->look_f, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         $this->look_f = NM_charset_to_utf8($this->look_f);
         $this->look_f = str_replace('<', '&lt;', $this->look_f);
         $this->look_f = str_replace('>', '&gt;', $this->look_f);
         $this->Texto_tag .= "<td>" . $this->look_f . "</td>\r\n";
   }
   //----- cliente
   function NM_export_cliente()
   {
         nmgp_Form_Num_Val($this->look_cliente, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         $this->look_cliente = NM_charset_to_utf8($this->look_cliente);
         $this->look_cliente = str_replace('<', '&lt;', $this->look_cliente);
         $this->look_cliente = str_replace('>', '&gt;', $this->look_cliente);
         $this->Texto_tag .= "<td>" . $this->look_cliente . "</td>\r\n";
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
                 $this->fecha = $this->nm_data->FormataSaida("Y-m-d");
             } 
         $this->fecha = NM_charset_to_utf8($this->fecha);
         $this->fecha = str_replace('<', '&lt;', $this->fecha);
         $this->fecha = str_replace('>', '&gt;', $this->fecha);
         $this->Texto_tag .= "<td>" . $this->fecha . "</td>\r\n";
   }
   //----- fechavence
   function NM_export_fechavence()
   {
             $conteudo_x =  $this->fechavence;
             nm_conv_limpa_dado($conteudo_x, "YYYY-MM-DD");
             if (is_numeric($conteudo_x) && strlen($conteudo_x) > 0) 
             { 
                 $this->nm_data->SetaData($this->fechavence, "YYYY-MM-DD  ");
                 $this->fechavence = $this->nm_data->FormataSaida("Y-m-d");
             } 
         $this->fechavence = NM_charset_to_utf8($this->fechavence);
         $this->fechavence = str_replace('<', '&lt;', $this->fechavence);
         $this->fechavence = str_replace('>', '&gt;', $this->fechavence);
         $this->Texto_tag .= "<td>" . $this->fechavence . "</td>\r\n";
   }
   //----- cod
   function NM_export_cod()
   {
         $this->cod = html_entity_decode($this->cod, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->cod = strip_tags($this->cod);
         $this->cod = NM_charset_to_utf8($this->cod);
         $this->cod = str_replace('<', '&lt;', $this->cod);
         $this->cod = str_replace('>', '&gt;', $this->cod);
         $this->Texto_tag .= "<td>" . $this->cod . "</td>\r\n";
   }
   //----- centro_costo
   function NM_export_centro_costo()
   {
         nmgp_Form_Num_Val($this->look_centro_costo, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         $this->look_centro_costo = NM_charset_to_utf8($this->look_centro_costo);
         $this->look_centro_costo = str_replace('<', '&lt;', $this->look_centro_costo);
         $this->look_centro_costo = str_replace('>', '&gt;', $this->look_centro_costo);
         $this->Texto_tag .= "<td>" . $this->look_centro_costo . "</td>\r\n";
   }
   //----- saldo
   function NM_export_saldo()
   {
             nmgp_Form_Num_Val($this->saldo, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "2", "S", "2", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
         $this->saldo = NM_charset_to_utf8($this->saldo);
         $this->saldo = str_replace('<', '&lt;', $this->saldo);
         $this->saldo = str_replace('>', '&gt;', $this->saldo);
         $this->Texto_tag .= "<td>" . $this->saldo . "</td>\r\n";
   }
   //----- cant
   function NM_export_cant()
   {
             nmgp_Form_Num_Val($this->cant, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "2", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         $this->cant = NM_charset_to_utf8($this->cant);
         $this->cant = str_replace('<', '&lt;', $this->cant);
         $this->cant = str_replace('>', '&gt;', $this->cant);
         $this->Texto_tag .= "<td>" . $this->cant . "</td>\r\n";
   }
   //----- preciof
   function NM_export_preciof()
   {
             nmgp_Form_Num_Val($this->preciof, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "2", "S", "2", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
         $this->preciof = NM_charset_to_utf8($this->preciof);
         $this->preciof = str_replace('<', '&lt;', $this->preciof);
         $this->preciof = str_replace('>', '&gt;', $this->preciof);
         $this->Texto_tag .= "<td>" . $this->preciof . "</td>\r\n";
   }
   //----- factu
   function NM_export_factu()
   {
             nmgp_Form_Num_Val($this->factu, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "2", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         $this->factu = NM_charset_to_utf8($this->factu);
         $this->factu = str_replace('<', '&lt;', $this->factu);
         $this->factu = str_replace('>', '&gt;', $this->factu);
         $this->Texto_tag .= "<td>" . $this->factu . "</td>\r\n";
   }
   //----- cant_devuelta
   function NM_export_cant_devuelta()
   {
             nmgp_Form_Num_Val($this->cant_devuelta, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "2", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         $this->cant_devuelta = NM_charset_to_utf8($this->cant_devuelta);
         $this->cant_devuelta = str_replace('<', '&lt;', $this->cant_devuelta);
         $this->cant_devuelta = str_replace('>', '&gt;', $this->cant_devuelta);
         $this->Texto_tag .= "<td>" . $this->cant_devuelta . "</td>\r\n";
   }
   //----- ttl_dev
   function NM_export_ttl_dev()
   {
             nmgp_Form_Num_Val($this->ttl_dev, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "2", "N", "1", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         $this->ttl_dev = NM_charset_to_utf8($this->ttl_dev);
         $this->ttl_dev = str_replace('<', '&lt;', $this->ttl_dev);
         $this->ttl_dev = str_replace('>', '&gt;', $this->ttl_dev);
         $this->Texto_tag .= "<td>" . $this->ttl_dev . "</td>\r\n";
   }
   //----- total_rem
   function NM_export_total_rem()
   {
             nmgp_Form_Num_Val($this->total_rem, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "2", "S", "1", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         $this->total_rem = NM_charset_to_utf8($this->total_rem);
         $this->total_rem = str_replace('<', '&lt;', $this->total_rem);
         $this->total_rem = str_replace('>', '&gt;', $this->total_rem);
         $this->Texto_tag .= "<td>" . $this->total_rem . "</td>\r\n";
   }
   //----- pdf
   function NM_export_pdf()
   {
         $this->pdf = NM_charset_to_utf8($this->pdf);
         $this->pdf = str_replace('<', '&lt;', $this->pdf);
         $this->pdf = str_replace('>', '&gt;', $this->pdf);
         $this->Texto_tag .= "<td>" . $this->pdf . "</td>\r\n";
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
   function progress_bar_end()
   {
      unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_estado_cuentas_remisiones']['rtf_file']);
      if (is_file($this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_estado_cuentas_remisiones']['rtf_file'] = $this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      }
      $path_doc_md5 = md5($this->Ini->path_imag_temp . "/" . $this->Arquivo);
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_estado_cuentas_remisiones'][$path_doc_md5][0] = $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_estado_cuentas_remisiones'][$path_doc_md5][1] = $this->Tit_doc;
      $Mens_bar = $this->Ini->Nm_lang['lang_othr_file_msge'];
      if ($_SESSION['scriptcase']['charset'] != "UTF-8") {
          $Mens_bar = sc_convert_encoding($Mens_bar, "UTF-8", $_SESSION['scriptcase']['charset']);
      }
      $this->pb->setProgressbarMessage($Mens_bar);
      $this->pb->setDownloadLink($this->Ini->path_imag_temp . "/" . $this->Arquivo);
      $this->pb->setDownloadMd5($path_doc_md5);
      $this->pb->completed();
   }
   //---- 
   function monta_html()
   {
      global $nm_url_saida, $nm_lang;
      include($this->Ini->path_btn . $this->Ini->Str_btn_grid);
      unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_estado_cuentas_remisiones']['rtf_file']);
      if (is_file($this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_estado_cuentas_remisiones']['rtf_file'] = $this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      }
      $path_doc_md5 = md5($this->Ini->path_imag_temp . "/" . $this->Arquivo);
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_estado_cuentas_remisiones'][$path_doc_md5][0] = $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_estado_cuentas_remisiones'][$path_doc_md5][1] = $this->Tit_doc;
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN"
            "http://www.w3.org/TR/1999/REC-html401-19991224/loose.dtd">
<HTML<?php echo $_SESSION['scriptcase']['reg_conf']['html_dir'] ?>>
<HEAD>
 <TITLE><?php echo $this->Ini->Nm_lang['lang_othr_grid_title'] ?> estados de cuenta remisiones :: RTF</TITLE>
 <META http-equiv="Content-Type" content="text/html; charset=<?php echo $_SESSION['scriptcase']['charset_html'] ?>" />
<?php
if ($_SESSION['scriptcase']['proc_mobile'])
{
?>
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0" />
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
 <?php
 if(isset($this->Ini->str_google_fonts) && !empty($this->Ini->str_google_fonts))
 {
 ?>
    <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->str_google_fonts ?>" />
 <?php
 }
 ?>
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
     <?php echo nmButtonOutput($this->arr_buttons, "bexportview", "document.Fview.submit()", "document.Fview.submit()", "idBtnView", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "", "only_text", "text_right", "", "", "", "", "", "", "");
 ?>
     <?php echo nmButtonOutput($this->arr_buttons, "bdownload", "document.Fdown.submit()", "document.Fdown.submit()", "idBtnDown", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "", "only_text", "text_right", "", "", "", "", "", "", "");
 ?>
     <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "document.F0.submit()", "document.F0.submit()", "idBtnBack", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "", "only_text", "text_right", "", "", "", "", "", "", "");
 ?>
    </td></tr></table>
   </td>
  </tr>
 </table>
</td></tr></table>
<form name="Fview" method="get" action="<?php echo $this->Ini->path_imag_temp . "/" . $this->Arquivo ?>" target="_blank" style="display: none"> 
</form>
<form name="Fdown" method="get" action="grid_estado_cuentas_remisiones_download.php" target="_blank" style="display: none"> 
<input type="hidden" name="script_case_init" value="<?php echo NM_encode_input($this->Ini->sc_page); ?>"> 
<input type="hidden" name="nm_tit_doc" value="grid_estado_cuentas_remisiones"> 
<input type="hidden" name="nm_name_doc" value="<?php echo $path_doc_md5 ?>"> 
</form>
<FORM name="F0" method=post action="./"> 
<INPUT type="hidden" name="script_case_init" value="<?php echo NM_encode_input($this->Ini->sc_page); ?>"> 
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
}

?>
