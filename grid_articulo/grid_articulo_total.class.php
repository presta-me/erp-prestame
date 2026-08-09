<?php

class grid_articulo_total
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
      if (isset($_SESSION['sc_session'][$this->sc_page]['grid_articulo']['campos_busca']) && !empty($_SESSION['sc_session'][$this->sc_page]['grid_articulo']['campos_busca']))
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
   }

   //---- 
   function quebra_geral_sc_free_group_by($res_limit=false)
   {
      global $nada, $nm_lang , $grupo, $categoria, $subgrupo, $marca, $unidad;
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_articulo']['contr_total_geral'] == "OK") 
      { 
          return; 
      } 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_articulo']['tot_geral'] = array() ;  
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nm_comando = "select count(*) from (SELECT     idarticulo,     referencia_anter,     grupo,     subgrupo,     nombre,     marca,     cantidad,    codigo_bar,    catalogo,    parte_numero,    modelo,    unidad,    color,    (SELECT GROUP_CONCAT(d.codigoarti SEPARATOR ' ') 		FROM articulo_proveedor as d 		WHERE d.codarticulo_interno = idarticulo) as codprov,     (SELECT GROUP_CONCAT(b.codigo_bar_prov SEPARATOR ' ') 		FROM articulo_proveedor as b 		WHERE b.codarticulo_interno = idarticulo) as barprov, 	(select porcentaje from tabla_iva where id =(select iva_grupo from grupo where idgrupo=grupo)) as iva,  es_equivalente,  estado, art_descontinuado, categoria  FROM     articulo WHERE 1 " . $_SESSION['consultar_todo'] . ") nm_sel_esp " . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_articulo']['where_pesq']; 
      } 
      else 
      { 
          $nm_comando = "select count(*) from (SELECT     idarticulo,     referencia_anter,     grupo,     subgrupo,     nombre,     marca,     cantidad,    codigo_bar,    catalogo,    parte_numero,    modelo,    unidad,    color,    (SELECT GROUP_CONCAT(d.codigoarti SEPARATOR ' ') 		FROM articulo_proveedor as d 		WHERE d.codarticulo_interno = idarticulo) as codprov,     (SELECT GROUP_CONCAT(b.codigo_bar_prov SEPARATOR ' ') 		FROM articulo_proveedor as b 		WHERE b.codarticulo_interno = idarticulo) as barprov, 	(select porcentaje from tabla_iva where id =(select iva_grupo from grupo where idgrupo=grupo)) as iva,  es_equivalente,  estado, art_descontinuado, categoria  FROM     articulo WHERE 1 " . $_SESSION['consultar_todo'] . ") nm_sel_esp " . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_articulo']['where_pesq']; 
      } 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
      if (!$rt = $this->Db->Execute($nm_comando)) 
      { 
         $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
         exit ; 
      }
      if ($rt->fields[0] == 0)
      { 
          if (!isset($Contrl_Interat) && empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_articulo']['where_pesq_filtro']) && empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_articulo']['where_pesq_fast']) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_articulo']['interativ_search']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_articulo']['interativ_search']))
          {
              $Contrl_Interat = 1;
              $_SESSION['sc_session'][$this->Ini->sc_page]['grid_articulo']['where_pesq']       = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_articulo']['where_sem_interativ'];
              $_SESSION['sc_session'][$this->Ini->sc_page]['grid_articulo']['interativ_search'] = array();
              $this->quebra_geral_sc_free_group_by();
          }
          
      }
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_articulo']['tot_geral'][0] = "" . $this->Ini->Nm_lang['lang_msgs_totl'] . ""; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_articulo']['tot_geral'][1] = $rt->fields[0] ; 
      $rt->Close(); 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_articulo']['contr_total_geral'] = "OK";
   } 

   //-----  grupo
   function quebra_grupo_sc_free_group_by($grupo, $Where_qb, $Cmp_Name) 
   {
      $Var_name_gb = "SC_tot_" . $Cmp_Name;
      global $$Var_name_gb, $grupo, $categoria, $subgrupo, $marca, $unidad;
      $tot_grupo = array() ;  
      $tot_grupo[0] = $grupo ; 
   }
   //-----  subgrupo
   function quebra_subgrupo_sc_free_group_by($subgrupo, $Where_qb, $Cmp_Name) 
   {
      $Var_name_gb = "SC_tot_" . $Cmp_Name;
      global $$Var_name_gb, $grupo, $categoria, $subgrupo, $marca, $unidad;
      $tot_subgrupo = array() ;  
      $tot_subgrupo[0] = $subgrupo ; 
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
