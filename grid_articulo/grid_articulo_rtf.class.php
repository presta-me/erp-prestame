<?php

class grid_articulo_rtf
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
                   nm_limpa_str_grid_articulo($cadapar[1]);
                   nm_protect_num_grid_articulo($cadapar[0], $cadapar[1]);
                   if ($cadapar[1] == "@ ") {$cadapar[1] = trim($cadapar[1]); }
                   $Tmp_par   = $cadapar[0];
                   $$Tmp_par = $cadapar[1];
                   if ($Tmp_par == "nmgp_opcao")
                   {
                       $_SESSION['sc_session'][$script_case_init]['grid_articulo']['opcao'] = $cadapar[1];
                   }
               }
          }
      }
      if (isset($consultar_todo)) 
      {
          $_SESSION['consultar_todo'] = $consultar_todo;
          nm_limpa_str_grid_articulo($_SESSION["consultar_todo"]);
      }
      if (isset($usr_login)) 
      {
          $_SESSION['usr_login'] = $usr_login;
          nm_limpa_str_grid_articulo($_SESSION["usr_login"]);
      }
      if (isset($usr_empresa)) 
      {
          $_SESSION['usr_empresa'] = $usr_empresa;
          nm_limpa_str_grid_articulo($_SESSION["usr_empresa"]);
      }
      if (isset($nit_emp)) 
      {
          $_SESSION['nit_emp'] = $nit_emp;
          nm_limpa_str_grid_articulo($_SESSION["nit_emp"]);
      }
      if (isset($contador)) 
      {
          $_SESSION['contador'] = $contador;
          nm_limpa_str_grid_articulo($_SESSION["contador"]);
      }
      if (isset($array_items)) 
      {
          $_SESSION['array_items'] = $array_items;
          nm_limpa_str_grid_articulo($_SESSION["array_items"]);
      }
      $dir_raiz          = strrpos($_SERVER['PHP_SELF'],"/") ;  
      $dir_raiz          = substr($_SERVER['PHP_SELF'], 0, $dir_raiz + 1) ;  
      $this->nm_location = $this->Ini->sc_protocolo . $this->Ini->server . $dir_raiz; 
      require_once($this->Ini->path_aplicacao . "grid_articulo_total.class.php"); 
      $this->Tot      = new grid_articulo_total($this->Ini->sc_page);
      $this->prep_modulos("Tot");
      $Gb_geral = "quebra_geral_" . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_articulo']['SC_Ind_Groupby'];
      if (method_exists($this->Tot,$Gb_geral))
      {
          $this->Tot->$Gb_geral();
          $this->count_ger = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_articulo']['tot_geral'][1];
      }
      if (!$this->Ini->sc_export_ajax) {
          require_once($this->Ini->path_lib_php . "/sc_progress_bar.php");
          $this->pb = new scProgressBar();
          $this->pb->setRoot($this->Ini->root);
          $this->pb->setDir($_SESSION['scriptcase']['grid_articulo']['glo_nm_path_imag_temp'] . "/");
          $this->pb->setProgressbarMd5($_GET['pbmd5']);
          $this->pb->initialize();
          $this->pb->setReturnUrl("./");
          $this->pb->setReturnOption('volta_grid');
          $this->pb->setTotalSteps($this->count_ger);
      }
      $this->Arquivo    = "sc_rtf";
      $this->Arquivo   .= "_" . date("YmdHis") . "_" . rand(0, 1000);
      $this->Arquivo   .= "_grid_articulo";
      $this->Arquivo   .= ".rtf";
      $this->Tit_doc    = "grid_articulo.rtf";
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
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['grid_articulo']['field_display']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['grid_articulo']['field_display']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['grid_articulo']['field_display'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->NM_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_articulo']['usr_cmp_sel']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_articulo']['usr_cmp_sel']))
      {
          foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_articulo']['usr_cmp_sel'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->NM_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_articulo']['php_cmp_sel']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_articulo']['php_cmp_sel']))
      {
          foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_articulo']['php_cmp_sel'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->NM_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
          }
      }
      $this->sc_where_orig   = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_articulo']['where_orig'];
      $this->sc_where_atual  = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_articulo']['where_pesq'];
      $this->sc_where_filtro = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_articulo']['where_pesq_filtro'];
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_articulo']['campos_busca']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_articulo']['campos_busca']))
      { 
          $Busca_temp = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_articulo']['campos_busca'];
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
          $this->iva = $Busca_temp['iva']; 
          $tmp_pos = strpos($this->iva, "##@@");
          if ($tmp_pos !== false && !is_array($this->iva))
          {
              $this->iva = substr($this->iva, 0, $tmp_pos);
          }
          $this->es_equivalente = $Busca_temp['es_equivalente']; 
          $tmp_pos = strpos($this->es_equivalente, "##@@");
          if ($tmp_pos !== false && !is_array($this->es_equivalente))
          {
              $this->es_equivalente = substr($this->es_equivalente, 0, $tmp_pos);
          }
          $this->estado = $Busca_temp['estado']; 
          $tmp_pos = strpos($this->estado, "##@@");
          if ($tmp_pos !== false && !is_array($this->estado))
          {
              $this->estado = substr($this->estado, 0, $tmp_pos);
          }
          $this->art_descontinuado = $Busca_temp['art_descontinuado']; 
          $tmp_pos = strpos($this->art_descontinuado, "##@@");
          if ($tmp_pos !== false && !is_array($this->art_descontinuado))
          {
              $this->art_descontinuado = substr($this->art_descontinuado, 0, $tmp_pos);
          }
      } 
      $this->nm_where_dinamico = "";
      $_SESSION['scriptcase']['grid_articulo']['contr_erro'] = 'on';
if (!isset($_SESSION['array_items'])) {$_SESSION['array_items'] = "";}
if (!isset($this->sc_temp_array_items)) {$this->sc_temp_array_items = (isset($_SESSION['array_items'])) ? $_SESSION['array_items'] : "";}
if (!isset($_SESSION['contador'])) {$_SESSION['contador'] = "";}
if (!isset($this->sc_temp_contador)) {$this->sc_temp_contador = (isset($_SESSION['contador'])) ? $_SESSION['contador'] : "";}
  
$this->sc_temp_contador = 0;
$this->sc_temp_array_items = array();


$this->articulos_para_admin();


if (isset($this->sc_temp_contador)) {$_SESSION['contador'] = $this->sc_temp_contador;}
if (isset($this->sc_temp_array_items)) {$_SESSION['array_items'] = $this->sc_temp_array_items;}
$_SESSION['scriptcase']['grid_articulo']['contr_erro'] = 'off'; 
      if  (!empty($this->nm_where_dinamico)) 
      {   
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_articulo']['where_pesq'] .= $this->nm_where_dinamico;
      }   
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_articulo']['rtf_name']))
      {
          $Pos = strrpos($_SESSION['sc_session'][$this->Ini->sc_page]['grid_articulo']['rtf_name'], ".");
          if ($Pos === false) {
              $_SESSION['sc_session'][$this->Ini->sc_page]['grid_articulo']['rtf_name'] .= ".rtf";
          }
          $this->Arquivo = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_articulo']['rtf_name'];
          $this->Tit_doc = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_articulo']['rtf_name'];
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_articulo']['rtf_name']);
      }
      $this->arr_export = array('label' => array(), 'lines' => array());
      $this->arr_span   = array();

      $this->Texto_tag .= "<table>\r\n";
      $this->Texto_tag .= "<tr>\r\n";
      foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_articulo']['field_order'] as $Cada_col)
      { 
          $SC_Label = (isset($this->New_label['referencia_anter'])) ? $this->New_label['referencia_anter'] : "Ref."; 
          if ($Cada_col == "referencia_anter" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['codigo_bar'])) ? $this->New_label['codigo_bar'] : "Cod. de barras"; 
          if ($Cada_col == "codigo_bar" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['parte_numero'])) ? $this->New_label['parte_numero'] : "Parte número"; 
          if ($Cada_col == "parte_numero" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['grupo'])) ? $this->New_label['grupo'] : "Grupo contable"; 
          if ($Cada_col == "grupo" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['iva'])) ? $this->New_label['iva'] : "IVA"; 
          if ($Cada_col == "iva" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['categoria'])) ? $this->New_label['categoria'] : "Categoria"; 
          if ($Cada_col == "categoria" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['subgrupo'])) ? $this->New_label['subgrupo'] : "Subcategoria"; 
          if ($Cada_col == "subgrupo" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['nombre'])) ? $this->New_label['nombre'] : "Nombre"; 
          if ($Cada_col == "nombre" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['marca'])) ? $this->New_label['marca'] : "Marca"; 
          if ($Cada_col == "marca" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['cantidad'])) ? $this->New_label['cantidad'] : "Cant. Empresa"; 
          if ($Cada_col == "cantidad" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['codprov'])) ? $this->New_label['codprov'] : "Cod. Prov."; 
          if ($Cada_col == "codprov" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['idarticulo'])) ? $this->New_label['idarticulo'] : "Idarticulo"; 
          if ($Cada_col == "idarticulo" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['catalogo'])) ? $this->New_label['catalogo'] : "Catalogo"; 
          if ($Cada_col == "catalogo" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['unidad'])) ? $this->New_label['unidad'] : "Unidad"; 
          if ($Cada_col == "unidad" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['color'])) ? $this->New_label['color'] : "Color"; 
          if ($Cada_col == "color" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['barprov'])) ? $this->New_label['barprov'] : "Barprov"; 
          if ($Cada_col == "barprov" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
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
      $nmgp_select_count = "SELECT count(*) AS countTest from (SELECT     idarticulo,     referencia_anter,     grupo,     subgrupo,     nombre,     marca,     cantidad,    codigo_bar,    catalogo,    parte_numero,    modelo,    unidad,    color,    (SELECT GROUP_CONCAT(d.codigoarti SEPARATOR ' ') 		FROM articulo_proveedor as d 		WHERE d.codarticulo_interno = idarticulo) as codprov,     (SELECT GROUP_CONCAT(b.codigo_bar_prov SEPARATOR ' ') 		FROM articulo_proveedor as b 		WHERE b.codarticulo_interno = idarticulo) as barprov, 	(select porcentaje from tabla_iva where id =(select iva_grupo from grupo where idgrupo=grupo)) as iva,  es_equivalente,  estado, art_descontinuado, categoria  FROM     articulo WHERE 1 " . $_SESSION['consultar_todo'] . ") nm_sel_esp"; 
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nmgp_select = "SELECT referencia_anter, codigo_bar, parte_numero, grupo, iva, categoria, subgrupo, nombre, marca, cantidad, codprov, idarticulo, catalogo, unidad, color, barprov from (SELECT     idarticulo,     referencia_anter,     grupo,     subgrupo,     nombre,     marca,     cantidad,    codigo_bar,    catalogo,    parte_numero,    modelo,    unidad,    color,    (SELECT GROUP_CONCAT(d.codigoarti SEPARATOR ' ') 		FROM articulo_proveedor as d 		WHERE d.codarticulo_interno = idarticulo) as codprov,     (SELECT GROUP_CONCAT(b.codigo_bar_prov SEPARATOR ' ') 		FROM articulo_proveedor as b 		WHERE b.codarticulo_interno = idarticulo) as barprov, 	(select porcentaje from tabla_iva where id =(select iva_grupo from grupo where idgrupo=grupo)) as iva,  es_equivalente,  estado, art_descontinuado, categoria  FROM     articulo WHERE 1 " . $_SESSION['consultar_todo'] . ") nm_sel_esp"; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
      { 
          $nmgp_select = "SELECT referencia_anter, codigo_bar, parte_numero, grupo, iva, categoria, subgrupo, nombre, marca, cantidad, codprov, idarticulo, catalogo, unidad, color, barprov from (SELECT     idarticulo,     referencia_anter,     grupo,     subgrupo,     nombre,     marca,     cantidad,    codigo_bar,    catalogo,    parte_numero,    modelo,    unidad,    color,    (SELECT GROUP_CONCAT(d.codigoarti SEPARATOR ' ') 		FROM articulo_proveedor as d 		WHERE d.codarticulo_interno = idarticulo) as codprov,     (SELECT GROUP_CONCAT(b.codigo_bar_prov SEPARATOR ' ') 		FROM articulo_proveedor as b 		WHERE b.codarticulo_interno = idarticulo) as barprov, 	(select porcentaje from tabla_iva where id =(select iva_grupo from grupo where idgrupo=grupo)) as iva,  es_equivalente,  estado, art_descontinuado, categoria  FROM     articulo WHERE 1 " . $_SESSION['consultar_todo'] . ") nm_sel_esp"; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nmgp_select = "SELECT referencia_anter, codigo_bar, parte_numero, grupo, iva, categoria, subgrupo, nombre, marca, cantidad, codprov, idarticulo, catalogo, unidad, color, barprov from (SELECT     idarticulo,     referencia_anter,     grupo,     subgrupo,     nombre,     marca,     cantidad,    codigo_bar,    catalogo,    parte_numero,    modelo,    unidad,    color,    (SELECT GROUP_CONCAT(d.codigoarti SEPARATOR ' ') 		FROM articulo_proveedor as d 		WHERE d.codarticulo_interno = idarticulo) as codprov,     (SELECT GROUP_CONCAT(b.codigo_bar_prov SEPARATOR ' ') 		FROM articulo_proveedor as b 		WHERE b.codarticulo_interno = idarticulo) as barprov, 	(select porcentaje from tabla_iva where id =(select iva_grupo from grupo where idgrupo=grupo)) as iva,  es_equivalente,  estado, art_descontinuado, categoria  FROM     articulo WHERE 1 " . $_SESSION['consultar_todo'] . ") nm_sel_esp"; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
      { 
          $nmgp_select = "SELECT referencia_anter, codigo_bar, parte_numero, grupo, iva, categoria, subgrupo, nombre, marca, cantidad, codprov, idarticulo, catalogo, unidad, color, barprov from (SELECT     idarticulo,     referencia_anter,     grupo,     subgrupo,     nombre,     marca,     cantidad,    codigo_bar,    catalogo,    parte_numero,    modelo,    unidad,    color,    (SELECT GROUP_CONCAT(d.codigoarti SEPARATOR ' ') 		FROM articulo_proveedor as d 		WHERE d.codarticulo_interno = idarticulo) as codprov,     (SELECT GROUP_CONCAT(b.codigo_bar_prov SEPARATOR ' ') 		FROM articulo_proveedor as b 		WHERE b.codarticulo_interno = idarticulo) as barprov, 	(select porcentaje from tabla_iva where id =(select iva_grupo from grupo where idgrupo=grupo)) as iva,  es_equivalente,  estado, art_descontinuado, categoria  FROM     articulo WHERE 1 " . $_SESSION['consultar_todo'] . ") nm_sel_esp"; 
       } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
      { 
          $nmgp_select = "SELECT referencia_anter, codigo_bar, parte_numero, grupo, iva, categoria, subgrupo, nombre, marca, cantidad, codprov, idarticulo, catalogo, unidad, color, barprov from (SELECT     idarticulo,     referencia_anter,     grupo,     subgrupo,     nombre,     marca,     cantidad,    codigo_bar,    catalogo,    parte_numero,    modelo,    unidad,    color,    (SELECT GROUP_CONCAT(d.codigoarti SEPARATOR ' ') 		FROM articulo_proveedor as d 		WHERE d.codarticulo_interno = idarticulo) as codprov,     (SELECT GROUP_CONCAT(b.codigo_bar_prov SEPARATOR ' ') 		FROM articulo_proveedor as b 		WHERE b.codarticulo_interno = idarticulo) as barprov, 	(select porcentaje from tabla_iva where id =(select iva_grupo from grupo where idgrupo=grupo)) as iva,  es_equivalente,  estado, art_descontinuado, categoria  FROM     articulo WHERE 1 " . $_SESSION['consultar_todo'] . ") nm_sel_esp"; 
       } 
      else 
      { 
          $nmgp_select = "SELECT referencia_anter, codigo_bar, parte_numero, grupo, iva, categoria, subgrupo, nombre, marca, cantidad, codprov, idarticulo, catalogo, unidad, color, barprov from (SELECT     idarticulo,     referencia_anter,     grupo,     subgrupo,     nombre,     marca,     cantidad,    codigo_bar,    catalogo,    parte_numero,    modelo,    unidad,    color,    (SELECT GROUP_CONCAT(d.codigoarti SEPARATOR ' ') 		FROM articulo_proveedor as d 		WHERE d.codarticulo_interno = idarticulo) as codprov,     (SELECT GROUP_CONCAT(b.codigo_bar_prov SEPARATOR ' ') 		FROM articulo_proveedor as b 		WHERE b.codarticulo_interno = idarticulo) as barprov, 	(select porcentaje from tabla_iva where id =(select iva_grupo from grupo where idgrupo=grupo)) as iva,  es_equivalente,  estado, art_descontinuado, categoria  FROM     articulo WHERE 1 " . $_SESSION['consultar_todo'] . ") nm_sel_esp"; 
      } 
      $nmgp_select .= " " . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_articulo']['where_pesq'];
      $nmgp_select_count .= " " . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_articulo']['where_pesq'];
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_articulo']['where_resumo']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_articulo']['where_resumo'])) 
      { 
          if (empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_articulo']['where_pesq'])) 
          { 
              $nmgp_select .= " where " . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_articulo']['where_resumo']; 
              $nmgp_select_count .= " where " . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_articulo']['where_resumo']; 
          } 
          else
          { 
              $nmgp_select .= " and (" . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_articulo']['where_resumo'] . ")"; 
              $nmgp_select_count .= " and (" . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_articulo']['where_resumo'] . ")"; 
          } 
      } 
      $nmgp_order_by = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_articulo']['order_grid'];
      $nmgp_select .= $nmgp_order_by; 
      if (!empty($this->Ini->nm_col_dinamica)) 
      {
          foreach ($this->Ini->nm_col_dinamica as $nm_cada_col => $nm_nova_col)
          {
              $nmgp_select = str_replace($nm_cada_col, $nm_nova_col, $nmgp_select); 
          }
      }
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
         $this->referencia_anter = $rs->fields[0] ;  
         $this->codigo_bar = $rs->fields[1] ;  
         $this->parte_numero = $rs->fields[2] ;  
         $this->grupo = $rs->fields[3] ;  
         $this->grupo = (string)$this->grupo;
         $this->iva = $rs->fields[4] ;  
         $this->iva =  str_replace(",", ".", $this->iva);
         $this->iva = (strpos(strtolower($this->iva), "e")) ? (float)$this->iva : $this->iva; 
         $this->iva = (string)$this->iva;
         $this->categoria = $rs->fields[5] ;  
         $this->categoria = (string)$this->categoria;
         $this->subgrupo = $rs->fields[6] ;  
         $this->subgrupo = (string)$this->subgrupo;
         $this->nombre = $rs->fields[7] ;  
         $this->marca = $rs->fields[8] ;  
         $this->marca = (string)$this->marca;
         $this->cantidad = $rs->fields[9] ;  
         $this->cantidad = (strpos(strtolower($this->cantidad), "e")) ? (float)$this->cantidad : $this->cantidad; 
         $this->cantidad = (string)$this->cantidad;
         $this->codprov = $rs->fields[10] ;  
         $this->idarticulo = $rs->fields[11] ;  
         $this->idarticulo = (string)$this->idarticulo;
         $this->catalogo = $rs->fields[12] ;  
         $this->catalogo = (string)$this->catalogo;
         $this->unidad = $rs->fields[13] ;  
         $this->unidad = (string)$this->unidad;
         $this->color = $rs->fields[14] ;  
         $this->barprov = $rs->fields[15] ;  
         $this->Orig_referencia_anter = $this->referencia_anter;
         $this->Orig_codigo_bar = $this->codigo_bar;
         $this->Orig_parte_numero = $this->parte_numero;
         $this->Orig_grupo = $this->grupo;
         $this->Orig_iva = $this->iva;
         $this->Orig_categoria = $this->categoria;
         $this->Orig_subgrupo = $this->subgrupo;
         $this->Orig_nombre = $this->nombre;
         $this->Orig_marca = $this->marca;
         $this->Orig_cantidad = $this->cantidad;
         $this->Orig_codprov = $this->codprov;
         $this->Orig_idarticulo = $this->idarticulo;
         $this->Orig_catalogo = $this->catalogo;
         $this->Orig_unidad = $this->unidad;
         $this->Orig_color = $this->color;
         $this->Orig_barprov = $this->barprov;
         //----- lookup - grupo
         $this->look_grupo = $this->grupo; 
         $this->Lookup->lookup_grupo($this->look_grupo, $this->grupo) ; 
         $this->look_grupo = ($this->look_grupo == "&nbsp;") ? "" : $this->look_grupo; 
         //----- lookup - categoria
         $this->look_categoria = $this->categoria; 
         $this->Lookup->lookup_categoria($this->look_categoria, $this->categoria) ; 
         $this->look_categoria = ($this->look_categoria == "&nbsp;") ? "" : $this->look_categoria; 
         //----- lookup - subgrupo
         $this->look_subgrupo = $this->subgrupo; 
         $this->Lookup->lookup_subgrupo($this->look_subgrupo, $this->subgrupo) ; 
         $this->look_subgrupo = ($this->look_subgrupo == "&nbsp;") ? "" : $this->look_subgrupo; 
         //----- lookup - marca
         $this->look_marca = $this->marca; 
         $this->Lookup->lookup_marca($this->look_marca, $this->marca) ; 
         $this->look_marca = ($this->look_marca == "&nbsp;") ? "" : $this->look_marca; 
         $this->sc_proc_grid = true; 
         $_SESSION['scriptcase']['grid_articulo']['contr_erro'] = 'on';
  ?>
<style>
	
	.scGridRefinedSearchPadding{
		display: none;
	}
</style>
<?php
$_SESSION['scriptcase']['grid_articulo']['contr_erro'] = 'off'; 
         foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_articulo']['field_order'] as $Cada_col)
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
      if(isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_articulo']['export_sel_columns']['field_order']))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_articulo']['field_order'] = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_articulo']['export_sel_columns']['field_order'];
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_articulo']['export_sel_columns']['field_order']);
      }
      if(isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_articulo']['export_sel_columns']['usr_cmp_sel']))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_articulo']['usr_cmp_sel'] = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_articulo']['export_sel_columns']['usr_cmp_sel'];
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_articulo']['export_sel_columns']['usr_cmp_sel']);
      }
      $rs->Close();
   }
   //----- referencia_anter
   function NM_export_referencia_anter()
   {
         $this->referencia_anter = html_entity_decode($this->referencia_anter, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->referencia_anter = strip_tags($this->referencia_anter);
         $this->referencia_anter = NM_charset_to_utf8($this->referencia_anter);
         $this->referencia_anter = str_replace('<', '&lt;', $this->referencia_anter);
         $this->referencia_anter = str_replace('>', '&gt;', $this->referencia_anter);
         $this->Texto_tag .= "<td>" . $this->referencia_anter . "</td>\r\n";
   }
   //----- codigo_bar
   function NM_export_codigo_bar()
   {
         $this->codigo_bar = NM_charset_to_utf8($this->codigo_bar);
         $this->codigo_bar = str_replace('<', '&lt;', $this->codigo_bar);
         $this->codigo_bar = str_replace('>', '&gt;', $this->codigo_bar);
         $this->Texto_tag .= "<td>" . $this->codigo_bar . "</td>\r\n";
   }
   //----- parte_numero
   function NM_export_parte_numero()
   {
         $this->parte_numero = html_entity_decode($this->parte_numero, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->parte_numero = strip_tags($this->parte_numero);
         $this->parte_numero = NM_charset_to_utf8($this->parte_numero);
         $this->parte_numero = str_replace('<', '&lt;', $this->parte_numero);
         $this->parte_numero = str_replace('>', '&gt;', $this->parte_numero);
         $this->Texto_tag .= "<td>" . $this->parte_numero . "</td>\r\n";
   }
   //----- grupo
   function NM_export_grupo()
   {
         nmgp_Form_Num_Val($this->look_grupo, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         $this->look_grupo = NM_charset_to_utf8($this->look_grupo);
         $this->look_grupo = str_replace('<', '&lt;', $this->look_grupo);
         $this->look_grupo = str_replace('>', '&gt;', $this->look_grupo);
         $this->Texto_tag .= "<td>" . $this->look_grupo . "</td>\r\n";
   }
   //----- iva
   function NM_export_iva()
   {
             nmgp_Form_Num_Val($this->iva, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "0", "S", "2", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
         $this->iva = NM_charset_to_utf8($this->iva);
         $this->iva = str_replace('<', '&lt;', $this->iva);
         $this->iva = str_replace('>', '&gt;', $this->iva);
         $this->Texto_tag .= "<td>" . $this->iva . "</td>\r\n";
   }
   //----- categoria
   function NM_export_categoria()
   {
         nmgp_Form_Num_Val($this->look_categoria, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         $this->look_categoria = NM_charset_to_utf8($this->look_categoria);
         $this->look_categoria = str_replace('<', '&lt;', $this->look_categoria);
         $this->look_categoria = str_replace('>', '&gt;', $this->look_categoria);
         $this->Texto_tag .= "<td>" . $this->look_categoria . "</td>\r\n";
   }
   //----- subgrupo
   function NM_export_subgrupo()
   {
         nmgp_Form_Num_Val($this->look_subgrupo, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         $this->look_subgrupo = NM_charset_to_utf8($this->look_subgrupo);
         $this->look_subgrupo = str_replace('<', '&lt;', $this->look_subgrupo);
         $this->look_subgrupo = str_replace('>', '&gt;', $this->look_subgrupo);
         $this->Texto_tag .= "<td>" . $this->look_subgrupo . "</td>\r\n";
   }
   //----- nombre
   function NM_export_nombre()
   {
         $this->nombre = html_entity_decode($this->nombre, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->nombre = strip_tags($this->nombre);
         $this->nombre = NM_charset_to_utf8($this->nombre);
         $this->nombre = str_replace('<', '&lt;', $this->nombre);
         $this->nombre = str_replace('>', '&gt;', $this->nombre);
         $this->Texto_tag .= "<td>" . $this->nombre . "</td>\r\n";
   }
   //----- marca
   function NM_export_marca()
   {
         nmgp_Form_Num_Val($this->look_marca, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         $this->look_marca = NM_charset_to_utf8($this->look_marca);
         $this->look_marca = str_replace('<', '&lt;', $this->look_marca);
         $this->look_marca = str_replace('>', '&gt;', $this->look_marca);
         $this->Texto_tag .= "<td>" . $this->look_marca . "</td>\r\n";
   }
   //----- cantidad
   function NM_export_cantidad()
   {
             nmgp_Form_Num_Val($this->cantidad, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "3", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         $this->cantidad = NM_charset_to_utf8($this->cantidad);
         $this->cantidad = str_replace('<', '&lt;', $this->cantidad);
         $this->cantidad = str_replace('>', '&gt;', $this->cantidad);
         $this->Texto_tag .= "<td>" . $this->cantidad . "</td>\r\n";
   }
   //----- codprov
   function NM_export_codprov()
   {
         $this->codprov = html_entity_decode($this->codprov, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->codprov = strip_tags($this->codprov);
         $this->codprov = NM_charset_to_utf8($this->codprov);
         $this->codprov = str_replace('<', '&lt;', $this->codprov);
         $this->codprov = str_replace('>', '&gt;', $this->codprov);
         $this->Texto_tag .= "<td>" . $this->codprov . "</td>\r\n";
   }
   //----- idarticulo
   function NM_export_idarticulo()
   {
             nmgp_Form_Num_Val($this->idarticulo, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         $this->idarticulo = NM_charset_to_utf8($this->idarticulo);
         $this->idarticulo = str_replace('<', '&lt;', $this->idarticulo);
         $this->idarticulo = str_replace('>', '&gt;', $this->idarticulo);
         $this->Texto_tag .= "<td>" . $this->idarticulo . "</td>\r\n";
   }
   //----- catalogo
   function NM_export_catalogo()
   {
             nmgp_Form_Num_Val($this->catalogo, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         $this->catalogo = NM_charset_to_utf8($this->catalogo);
         $this->catalogo = str_replace('<', '&lt;', $this->catalogo);
         $this->catalogo = str_replace('>', '&gt;', $this->catalogo);
         $this->Texto_tag .= "<td>" . $this->catalogo . "</td>\r\n";
   }
   //----- unidad
   function NM_export_unidad()
   {
             nmgp_Form_Num_Val($this->unidad, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         $this->unidad = NM_charset_to_utf8($this->unidad);
         $this->unidad = str_replace('<', '&lt;', $this->unidad);
         $this->unidad = str_replace('>', '&gt;', $this->unidad);
         $this->Texto_tag .= "<td>" . $this->unidad . "</td>\r\n";
   }
   //----- color
   function NM_export_color()
   {
             nmgp_Form_Num_Val($this->color, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         $this->color = NM_charset_to_utf8($this->color);
         $this->color = str_replace('<', '&lt;', $this->color);
         $this->color = str_replace('>', '&gt;', $this->color);
         $this->Texto_tag .= "<td>" . $this->color . "</td>\r\n";
   }
   //----- barprov
   function NM_export_barprov()
   {
         $this->barprov = html_entity_decode($this->barprov, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->barprov = strip_tags($this->barprov);
         $this->barprov = NM_charset_to_utf8($this->barprov);
         $this->barprov = str_replace('<', '&lt;', $this->barprov);
         $this->barprov = str_replace('>', '&gt;', $this->barprov);
         $this->Texto_tag .= "<td>" . $this->barprov . "</td>\r\n";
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
      unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_articulo']['rtf_file']);
      if (is_file($this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_articulo']['rtf_file'] = $this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      }
      $path_doc_md5 = md5($this->Ini->path_imag_temp . "/" . $this->Arquivo);
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_articulo'][$path_doc_md5][0] = $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_articulo'][$path_doc_md5][1] = $this->Tit_doc;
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
      unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_articulo']['rtf_file']);
      if (is_file($this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_articulo']['rtf_file'] = $this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      }
      $path_doc_md5 = md5($this->Ini->path_imag_temp . "/" . $this->Arquivo);
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_articulo'][$path_doc_md5][0] = $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_articulo'][$path_doc_md5][1] = $this->Tit_doc;
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN"
            "http://www.w3.org/TR/1999/REC-html401-19991224/loose.dtd">
<HTML<?php echo $_SESSION['scriptcase']['reg_conf']['html_dir'] ?>>
<HEAD>
 <TITLE>Artículos :: RTF</TITLE>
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
<form name="Fdown" method="get" action="grid_articulo_download.php" target="_blank" style="display: none"> 
<input type="hidden" name="script_case_init" value="<?php echo NM_encode_input($this->Ini->sc_page); ?>"> 
<input type="hidden" name="nm_tit_doc" value="grid_articulo"> 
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
function articulos_para_admin()
{
$_SESSION['scriptcase']['grid_articulo']['contr_erro'] = 'on';
if (!isset($_SESSION['usr_empresa'])) {$_SESSION['usr_empresa'] = "";}
if (!isset($this->sc_temp_usr_empresa)) {$this->sc_temp_usr_empresa = (isset($_SESSION['usr_empresa'])) ? $_SESSION['usr_empresa'] : "";}
if (!isset($_SESSION['consultar_todo'])) {$_SESSION['consultar_todo'] = "";}
if (!isset($this->sc_temp_consultar_todo)) {$this->sc_temp_consultar_todo = (isset($_SESSION['consultar_todo'])) ? $_SESSION['consultar_todo'] : "";}
if (!isset($_SESSION['usr_login'])) {$_SESSION['usr_login'] = "";}
if (!isset($this->sc_temp_usr_login)) {$this->sc_temp_usr_login = (isset($_SESSION['usr_login'])) ? $_SESSION['usr_login'] : "";}
  
 
      $nm_select = "SELECT group_id FROM sec_users_groups WHERE login = '$this->sc_temp_usr_login'"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsu = array();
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
                        $this->dsu[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsu = false;
          $this->dsu_erro = $this->Db->ErrorMsg();
      } 
;

if (!empty($this->dsu )) {
	
	if ($this->dsu[0][0] == 1) {
		
		$this->sc_temp_consultar_todo = ' AND tipo_art_restaurante = 0';
		
	} else {
		
		$this->sc_temp_consultar_todo = " AND tipo_art_restaurante = 0  AND centrocost = '$this->sc_temp_usr_empresa'";
		
	}	
	
}
if (isset($this->sc_temp_usr_login)) {$_SESSION['usr_login'] = $this->sc_temp_usr_login;}
if (isset($this->sc_temp_consultar_todo)) {$_SESSION['consultar_todo'] = $this->sc_temp_consultar_todo;}
if (isset($this->sc_temp_usr_empresa)) {$_SESSION['usr_empresa'] = $this->sc_temp_usr_empresa;}
$_SESSION['scriptcase']['grid_articulo']['contr_erro'] = 'off';
}
function create_images($product_id, $images, $url, $key)
{
$_SESSION['scriptcase']['grid_articulo']['contr_erro'] = 'on';
  
$urlImage = "$url/api/images/products/$product_id/";
$imageCount = 0;

foreach($images as $image) {
	$image_path = $image['path'];
	$image_mime = $image['mime'];
	
	$args['image'] = new CurlFile($image_path, $image_mime);

	$ch = curl_init();

	curl_setopt($ch, CURLOPT_HEADER, 1);
	curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
	curl_setopt($ch, CURLINFO_HEADER_OUT, 1);
	curl_setopt($ch, CURLOPT_URL, $urlImage);
	curl_setopt($ch, CURLOPT_POST, 1);
	curl_setopt($ch, CURLOPT_USERPWD, $key.':');
	curl_setopt($ch, CURLOPT_POSTFIELDS, $args);

	$result = curl_exec($ch);
	$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

	curl_close($ch);
	
	if (200 == $httpCode) {
		$imageCount++;
	}
}

return $imageCount;

$_SESSION['scriptcase']['grid_articulo']['contr_erro'] = 'off';
}
function create_product($url, $key, $articulo, $category)
{
$_SESSION['scriptcase']['grid_articulo']['contr_erro'] = 'on';
  
$debug = false;

try {
	$webService = new PrestaShopWebservice($url, $key, $debug);
    $xml = $webService->get(array('url' => $url.'/api/products?schema=blank'));
}
catch (PrestaShopWebserviceException $ex) {
    echo "Error:<br>";
    echo  $ex->getMessage();
    exit(1);
}

$product = $xml->children()->children();
	
$product->id_erp_product = $articulo['id'];
$product->price = $articulo['precio'];
$product->active = '1';
$product->on_sale = 0;
$product->show_price = 1;
$product->available_for_order = 1;

$product->name->language[0][0] = $articulo['nombre'];
$product->name->language[0][0]['id'] = 3;
$product->name->language[0][0]['xlink:href'] = $url . '/api/languages/' . 3;


$product->description_short->language[0][0] = $articulo['caracteristicas'];
$product->description_short->language[0][0]['id'] = 3;
$product->description_short->language[0][0]['xlink:href'] = $url . '/api/languages/' . 3;
$product->reference = $articulo['referencia'];
$product->depends_on_stock = 0;
$product->state = 1;

$category_id = $category;
$product->associations->categories->addChild('category')->addChild('id', $category_id);
$product->id_category_default = $category_id;


$opt = array('resource' => 'products');
$opt['postXml'] = $xml->asXML();
$createdXml = $webService->add($opt);

$newProductFields = $createdXml->children()->children();

$creado['con_datos'] = false;

if (isset($newProductFields->id)) {
	
	$this->create_product_custom_field($url, $key, $newProductFields->id);
	
	$creado = [
		'id' => $newProductFields->id,
		'con_datos' => true
	];
}

return $creado;


$_SESSION['scriptcase']['grid_articulo']['contr_erro'] = 'off';
}
function create_product_custom_field($url, $key, $id_product)
{
$_SESSION['scriptcase']['grid_articulo']['contr_erro'] = 'on';
  
$debug = false;

try {
	$webService = new PrestaShopWebservice($url, $key, $debug);
	$xml = $webService->get(array('url' => $url.'/api/product_customization_fields?schema=blank'));
	
	$productCustomizationField = $xml->children()->children();

    $productCustomizationField->id_product = $id_product;
    $productCustomizationField->name->language[0] = 'Observación';
    $productCustomizationField->type = 1;
    $productCustomizationField->required = 0;

    $opt = array('resource' => 'product_customization_fields');
    $opt['postXml'] = $xml->asXML();
    $createdXml = $webService->add($opt);
}
catch (PrestaShopWebserviceException $ex) {
    echo "Error:<br>";
    echo  $ex->getMessage();
    exit(1);
}

$_SESSION['scriptcase']['grid_articulo']['contr_erro'] = 'off';
}
function get_articulo($articulo_id, $centro_costo, $maestro_id)
{
$_SESSION['scriptcase']['grid_articulo']['contr_erro'] = 'on';
  
 
      $nm_select = "
	SELECT 
		referencia_anter,
		nombre,
		cacteristicas,
		subgrupo,
		(SELECT 
			lpv.valor_venta 
		FROM 
			lista_precios_venta lpv 
		WHERE 
			lpv.maestro_id = $maestro_id AND 
			lpv.centro_costo = $centro_costo AND 
			lpv.id_articulo = $articulo_id)
	FROM 
		articulo 
	WHERE 
		idarticulo = $articulo_id
"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_articulo = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_articulo[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_articulo = false;
          $this->ds_articulo_erro = $this->Db->ErrorMsg();
      } 
;

$articulo = [
	'id' => $articulo_id,
	'referencia' => $this->ds_articulo[0][0],
	'nombre' => $this->ds_articulo[0][1],
	'caracteristicas' => $this->ds_articulo[0][2],
	'subgrupo' => $this->ds_articulo[0][3],
	'precio' => $this->ds_articulo[0][4]
];

return $articulo;
$_SESSION['scriptcase']['grid_articulo']['contr_erro'] = 'off';
}
function get_articulo_images($articulo)
{
$_SESSION['scriptcase']['grid_articulo']['contr_erro'] = 'on';
if (!isset($_SESSION['nit_emp'])) {$_SESSION['nit_emp'] = "";}
if (!isset($this->sc_temp_nit_emp)) {$this->sc_temp_nit_emp = (isset($_SESSION['nit_emp'])) ? $_SESSION['nit_emp'] : "";}
  
$images['con_datos'] = false;
$path = $_SERVER['DOCUMENT_ROOT'] . "_lib/file/" . "img" . $this->sc_temp_nit_emp . "/";

 
      $nm_select = "SELECT foto from fotos_articulo fa where id_articulo = '$articulo'"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_articulo = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_articulo[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_articulo = false;
          $this->ds_articulo_erro = $this->Db->ErrorMsg();
      } 
;

if (!empty($this->ds_articulo )) {
	
	$imagesInfo = array();
	
	foreach($this->ds_articulo  as $imagen) {
		
		if(is_file( $path.$imagen[0] )) {
			array_push($imagesInfo, [
				'path' => $path.$imagen[0], 
				'mime' => mime_content_type($path.$imagen[0])
			]);
		}
	}
	
	if(!empty($imagesInfo)){
		$images = [
			'images' => $imagesInfo,
			'con_datos' => true
		];
	}
}

return $images;
if (isset($this->sc_temp_nit_emp)) {$_SESSION['nit_emp'] = $this->sc_temp_nit_emp;}
$_SESSION['scriptcase']['grid_articulo']['contr_erro'] = 'off';
}
function get_category_from_ws($url, $key, $subgrupo)
{
$_SESSION['scriptcase']['grid_articulo']['contr_erro'] = 'on';
  
$debug = false;

$subgrupo_nombre =  $this->get_subgrupo_nombre($this->subgrupo);

$category_data['con_datos'] = false;
try {

    $webService = new PrestaShopWebservice($url, $key, $debug);

    $options = [
        'resource' => 'categories',      
        'filter[id_erp_category]' => $subgrupo
    ];

    $xml = $webService->get($options);

} catch (PrestaShopWebserviceException $ex) {
    echo 'Other error: <br />' . $ex->getMessage();
}

$resources = $xml->children()->children();

if (!empty($resources)) {
    $category_data = [
		'category' => $resources->attributes()->id,
		'con_datos' => true
	];
} else {
	try {
        $blankXml = $webService->get(array('url' => $url.'/api/categories?schema=blank'));
    }
    catch (PrestaShopWebserviceException $ex) {
        echo "Error:<br>";
        echo  $ex->getMessage();
        exit(1);
    }

    $category = $blankXml->category->children();

    $category->id_parent = 2;
    $category->active = 1;
    $category->id_erp_category = $this->subgrupo;
    $category->name->language[0] = strtoupper($subgrupo_nombre);
    $category->link_rewrite->language[0] = strtolower(str_replace(" ", "_", $subgrupo_nombre));

    $createdXml = $webService->add([
        'resource' => 'categories',
        'postXml' => $blankXml->asXML(),
    ]);

    $newCategoryFields = $createdXml->category->children();

	$category_data = [
		'category' => $newCategoryFields->id,
		'con_datos' => true
	];
}

return $category_data;

$_SESSION['scriptcase']['grid_articulo']['contr_erro'] = 'off';
}
function get_product_from_ws($url, $key, $articulo_id)
{
$_SESSION['scriptcase']['grid_articulo']['contr_erro'] = 'on';
  
$debug = false;

try {
    
    $webService = new PrestaShopWebservice($url, $key, $debug);
 
    $options = [
      	"resource" => "products",      
      	"filter[id_erp_product]" => $articulo_id,
		"limit" => 1
    ];
    
    $xml = $webService->get($options);

} catch (PrestaShopWebserviceException $ex) {
	
    echo 'Error: <br />' . $ex->getMessage();
	
}

$resources = $xml->children()->children();

$ws_data['esta_subido'] = false;

if (!empty($resources)) {
	$ws_data = [
		'product' => $resources->attributes()->id,
		'esta_subido' => true
	];
}

return $ws_data;

$_SESSION['scriptcase']['grid_articulo']['contr_erro'] = 'off';
}
function get_subgrupo_nombre($subgrupo_id)
{
$_SESSION['scriptcase']['grid_articulo']['contr_erro'] = 'on';
  
 
      $nm_select = "SELECT nombre FROM subgrupo s WHERE idsubgrupo = $subgrupo_id"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_subgrupo = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_subgrupo[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_subgrupo = false;
          $this->ds_subgrupo_erro = $this->Db->ErrorMsg();
      } 
;

return !empty($this->ds_subgrupo ) ? $this->ds_subgrupo[0][0] : "";
$_SESSION['scriptcase']['grid_articulo']['contr_erro'] = 'off';
}
function get_ws_config()
{
$_SESSION['scriptcase']['grid_articulo']['contr_erro'] = 'on';
  
 
      $nm_select = "
	SELECT 
		cw.ws_url, 
		cw.ws_key, 
		cw.centro_costo, 
		(SELECT razonsocial FROM centrocostos WHERE codigoempresa = cw.centro_costo),
		cw.lista_precio_venta_id, 
		(SELECT descripcion FROM lista_precio_cli WHERE id = cw.lista_precio_venta_id)
	FROM 
		config_webservices cw
	WHERE 
		cw.ws_type = 'PRESTASHOP'
"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_ws_config = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_ws_config[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_ws_config = false;
          $this->ds_ws_config_erro = $this->Db->ErrorMsg();
      } 
;

$ws_config['con_datos'] = false;

if (!empty($this->ds_ws_config )) {
	
	$ws_config = [
		'ws_url' => $this->ds_ws_config[0][0],
		'ws_key' => $this->ds_ws_config[0][1],
		'centro_costo_id' => $this->ds_ws_config[0][2],
		'centro_costo' => $this->ds_ws_config[0][3],
		'lista_precio_id' => $this->ds_ws_config[0][4],
		'lista_precio' => $this->ds_ws_config[0][5],
		'con_datos' => true
	];
	
}

return $ws_config;
$_SESSION['scriptcase']['grid_articulo']['contr_erro'] = 'off';
}
function pude_subir($articulo)
{
$_SESSION['scriptcase']['grid_articulo']['contr_erro'] = 'on';
  
 
      $nm_select = "SELECT catalogo FROM articulo WHERE idarticulo = ". $articulo; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_articulo = array();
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
                        $this->ds_articulo[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_articulo = false;
          $this->ds_articulo_erro = $this->Db->ErrorMsg();
      } 
;

$disponible_para_subir = false;

if (!empty($this->ds_articulo )) {
	if ($this->ds_articulo[0][0]) {
		$disponible_para_subir = true;
	}
}

return $disponible_para_subir;
$_SESSION['scriptcase']['grid_articulo']['contr_erro'] = 'off';
}
function style_error_table($success=null)
{
$_SESSION['scriptcase']['grid_articulo']['contr_erro'] = 'on';
  
$bg = '#fd4d50';
$title = '';

if ($success) {
	$bg = '#0acf97';
	$title = '<script>$(document).ready(function(){$(".scErrorTitle").text("'.$success.'");});</script>';
}


echo '<style>
    .scErrorTable {
      font-family: "Trebuchet MS", Arial, Helvetica, sans-serif !important;
      border-collapse: collapse !important;
      width: 100% !important;
    }
    .scErrorTable td, .scErrorTable th {
      border: 1px solid #ddd !important;
      padding: 8px !important;
    }
    .scErrorTable .scErrorTitle {
      padding-top: 12px !important;
      padding-bottom: 12px !important;
      text-align: center !important;
      font-weight: bold !important;
      background-color: '.$bg.' !important;
      color: white !important;
    }
	.scErrorTitle {
      font-size: 18px !important;
    }
    .scErrorMessage {
      font-size: 16px !important;
    }
    input[name=nmgp_bok] {
      font-family: "Trebuchet MS", Arial, Helvetica, sans-serif !important;
      margin-top: 5px !important;
      color: #fff !important;
      font-size: 13px !important;
      font-weight: normal !important;
      text-decoration: none !important;
      border-width: 1px !important;
      border-color: #0acf97 !important;
      border-style: solid !important;
      border-radius: 4px !important;
      background-color: #0acf97 !important;
      background-image: none !important;
      box-shadow: 0 2px 6px 0 rgba(10,207,151,.5) !important;
      filter: alpha(opacity=100) !important;
      opacity: 1 !important;
      padding: 9px 12px !important;
      cursor: pointer !important;
      transition: all 0.2s !important;
  }
  </style>'.$title;

$_SESSION['scriptcase']['grid_articulo']['contr_erro'] = 'off';
}
function tiene_WS()
{
$_SESSION['scriptcase']['grid_articulo']['contr_erro'] = 'on';
  
 
      $nm_select = "SELECT id FROM config_webservices LIMIT 1"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_ws_config = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_ws_config[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_ws_config = false;
          $this->ds_ws_config_erro = $this->Db->ErrorMsg();
      } 
;

return !empty($this->ds_ws_config ) ? true : false;
$_SESSION['scriptcase']['grid_articulo']['contr_erro'] = 'off';
}
}

?>
