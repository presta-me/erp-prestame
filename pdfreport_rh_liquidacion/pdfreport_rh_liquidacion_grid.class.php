<?php
class pdfreport_rh_liquidacion_grid
{
   var $Ini;
   var $Erro;
   var $Pdf;
   var $Db;
   var $rs_grid;
   var $nm_grid_sem_reg;
   var $SC_seq_register;
   var $nm_location;
   var $nm_data;
   var $nm_cod_barra;
   var $sc_proc_grid; 
   var $nmgp_botoes = array();
   var $Campos_Mens_erro;
   var $NM_raiz_img; 
   var $Font_ttf; 
   var $cabecera = array();
   var $cabecera1 = array();
   var $cant = array();
   var $cargo1 = array();
   var $causa_ter = array();
   var $ced = array();
   var $deduc = array();
   var $deducido = array();
   var $deven = array();
   var $devengado = array();
   var $dias_liq = array();
   var $fec_ing = array();
   var $fec_ini = array();
   var $fec_ret = array();
   var $neto = array();
   var $neto_pag = array();
   var $nom = array();
   var $nom_concep = array();
   var $nomina = array();
   var $nomina_bandera = array();
   var $nomina_base_gravable = array();
   var $nomina_cant_dias = array();
   var $nomina_cant_dias_pend = array();
   var $nomina_cant_horas = array();
   var $nomina_const_sal = array();
   var $nomina_id = array();
   var $nomina_id_novedad = array();
   var $nomina_id_novnom = array();
   var $nomina_idmaestro = array();
   var $nomina_valor = array();
   var $nov_cesa = array();
   var $nov_indem = array();
   var $nov_intecesa = array();
   var $nov_prima = array();
   var $nov_vaca = array();
   var $pie_cedula = array();
   var $pie_nombre = array();
   var $pie_txt = array();
   var $sede = array();
   var $sede_subcentro = array();
   var $separador = array();
   var $separador1 = array();
   var $sld_bce = array();
   var $sld_bpr = array();
   var $sld_bva = array();
   var $sld_pro = array();
   var $tot = array();
   var $id_liquidacion = array();
   var $empleado = array();
   var $iden = array();
   var $carg = array();
   var $fecha_ingreso = array();
   var $fecha_terminacion = array();
   var $tipo_salario = array();
   var $incluye = array();
   var $vacaciones = array();
   var $prima = array();
   var $cesantias = array();
   var $intereses_cesantias = array();
   var $indemnizacion = array();
   var $tot_tiempo_laborado = array();
   var $prenomina_ante = array();
   var $sueldo_promedio = array();
   var $sld_bas_cesa = array();
   var $sld_base_vaca = array();
   var $cant_vacas = array();
   var $cant_prima = array();
   var $sld_base_prima = array();
   var $tipo_contrato = array();
   var $causa = array();
   var $observ = array();
   var $fecha_proc = array();
   var $documento = array();
   var $causa_ret = array();
   var $tiempo_contrato = array();
   var $cesa_x_pagar = array();
//--- 
 function monta_grid($linhas = 0)
 {

   clearstatcache();
   $this->inicializa();
   $this->grid();
 }
//--- 
 function inicializa()
 {
   global $nm_saida, 
   $rec, $nmgp_chave, $nmgp_opcao, $nmgp_ordem, $nmgp_chave_det, 
   $nmgp_quant_linhas, $nmgp_quant_colunas, $nmgp_url_saida, $nmgp_parms;
//
   $this->nm_data = new nm_data("es");
   include_once("../_lib/lib/php/nm_font_tcpdf.php");
   $this->default_font = 'courier';
   $this->default_font_sr  = '';
   $this->default_style    = '';
   $this->default_style_sr = 'B';
   $Tp_papel = "LETTER";
   $old_dir = getcwd();
   $File_font_ttf     = "";
   $temp_font_ttf     = "";
   $this->Font_ttf    = false;
   $this->Font_ttf_sr = false;
   if (empty($this->default_font) && isset($arr_font_tcpdf[$this->Ini->str_lang]))
   {
       $this->default_font = $arr_font_tcpdf[$this->Ini->str_lang];
   }
   elseif (empty($this->default_font))
   {
       $this->default_font = "Times";
   }
   if (empty($this->default_font_sr) && isset($arr_font_tcpdf[$this->Ini->str_lang]))
   {
       $this->default_font_sr = $arr_font_tcpdf[$this->Ini->str_lang];
   }
   elseif (empty($this->default_font_sr))
   {
       $this->default_font_sr = "Times";
   }
   $_SESSION['scriptcase']['pdfreport_rh_liquidacion']['default_font'] = $this->default_font;
   chdir($this->Ini->path_third . "/tcpdf/");
   include_once("tcpdf.php");
   chdir($old_dir);
   $this->Pdf = new TCPDF('P', 'mm', $Tp_papel, true, 'UTF-8', false);
   $this->Pdf->setPrintHeader(false);
   $this->Pdf->setPrintFooter(false);
   if (!empty($File_font_ttf))
   {
       $this->Pdf->addTTFfont($File_font_ttf, "", "", 32, $_SESSION['scriptcase']['dir_temp'] . "/");
   }
   $this->Pdf->SetDisplayMode('real');
   $this->aba_iframe = false;
   if (isset($_SESSION['scriptcase']['sc_aba_iframe']))
   {
       foreach ($_SESSION['scriptcase']['sc_aba_iframe'] as $aba => $apls_aba)
       {
           if (in_array("pdfreport_rh_liquidacion", $apls_aba))
           {
               $this->aba_iframe = true;
               break;
           }
       }
   }
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['iframe_menu'] && (!isset($_SESSION['scriptcase']['menu_mobile']) || empty($_SESSION['scriptcase']['menu_mobile'])))
   {
       $this->aba_iframe = true;
   }
   $this->nmgp_botoes['exit'] = "on";
   $this->sc_proc_grid = false; 
   $this->NM_raiz_img = $this->Ini->root;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
   $this->nm_where_dinamico = "";
   $this->nm_grid_colunas = 0;
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['campos_busca']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['campos_busca']))
   { 
       $Busca_temp = $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['campos_busca'];
       if ($_SESSION['scriptcase']['charset'] != "UTF-8")
       {
           $Busca_temp = NM_conv_charset($Busca_temp, $_SESSION['scriptcase']['charset'], "UTF-8");
       }
       $this->id_liquidacion[0] = $Busca_temp['id_liquidacion']; 
       $tmp_pos = strpos($this->id_liquidacion[0], "##@@");
       if ($tmp_pos !== false && !is_array($this->id_liquidacion[0]))
       {
           $this->id_liquidacion[0] = substr($this->id_liquidacion[0], 0, $tmp_pos);
       }
       $this->empleado[0] = $Busca_temp['empleado']; 
       $tmp_pos = strpos($this->empleado[0], "##@@");
       if ($tmp_pos !== false && !is_array($this->empleado[0]))
       {
           $this->empleado[0] = substr($this->empleado[0], 0, $tmp_pos);
       }
       $this->iden[0] = $Busca_temp['iden']; 
       $tmp_pos = strpos($this->iden[0], "##@@");
       if ($tmp_pos !== false && !is_array($this->iden[0]))
       {
           $this->iden[0] = substr($this->iden[0], 0, $tmp_pos);
       }
       $this->carg[0] = $Busca_temp['carg']; 
       $tmp_pos = strpos($this->carg[0], "##@@");
       if ($tmp_pos !== false && !is_array($this->carg[0]))
       {
           $this->carg[0] = substr($this->carg[0], 0, $tmp_pos);
       }
       $this->fecha_proc[0] = $Busca_temp['fecha_proc']; 
       $tmp_pos = strpos($this->fecha_proc[0], "##@@");
       if ($tmp_pos !== false && !is_array($this->fecha_proc[0]))
       {
           $this->fecha_proc[0] = substr($this->fecha_proc[0], 0, $tmp_pos);
       }
       $fecha_proc_2 = $Busca_temp['fecha_proc_input_2']; 
       $this->fecha_proc_2 = $Busca_temp['fecha_proc_input_2']; 
   } 
   else 
   { 
       $this->fecha_proc_2 = ""; 
   } 
   $this->nm_field_dinamico = array();
   $this->nm_order_dinamico = array();
   $this->sc_where_orig   = $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['where_orig'];
   $this->sc_where_atual  = $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['where_pesq'];
   $this->sc_where_filtro = $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['where_pesq_filtro'];
   $dir_raiz          = strrpos($_SERVER['PHP_SELF'],"/") ;  
   $dir_raiz          = substr($_SERVER['PHP_SELF'], 0, $dir_raiz + 1) ;  
   $this->nm_location = $this->Ini->sc_protocolo . $this->Ini->server . $dir_raiz; 
   $_SESSION['scriptcase']['contr_link_emb'] = $this->nm_location;
   $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['qt_col_grid'] = 1 ;  
   if (isset($_SESSION['scriptcase']['sc_apl_conf']['pdfreport_rh_liquidacion']['cols']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['pdfreport_rh_liquidacion']['cols']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['qt_col_grid'] = $_SESSION['scriptcase']['sc_apl_conf']['pdfreport_rh_liquidacion']['cols'];  
       unset($_SESSION['scriptcase']['sc_apl_conf']['pdfreport_rh_liquidacion']['cols']);
   }
   if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['ordem_select']))  
   { 
       $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['ordem_select'] = array(); 
   } 
   if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['ordem_quebra']))  
   { 
       $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['ordem_grid'] = "" ; 
       $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['ordem_ant']  = ""; 
       $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['ordem_desc'] = "" ; 
   }   
   if (!empty($nmgp_parms) && $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['opcao'] != "pdf")   
   { 
       $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['opcao'] = "igual";
       $rec = "ini";
   }
   if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['where_orig']) || $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['prim_cons'] || !empty($nmgp_parms))  
   { 
       $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['prim_cons'] = false;  
       $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['where_orig'] = "";  
       $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['where_pesq']        = $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['where_orig'];  
       $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['where_pesq_ant']    = $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['where_orig'];  
       $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['cond_pesq']         = ""; 
       $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['where_pesq_filtro'] = "";
   }   
   if  (!empty($this->nm_where_dinamico)) 
   {   
       $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['where_pesq'] .= $this->nm_where_dinamico;
   }   
   $this->sc_where_orig   = $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['where_orig'];
   $this->sc_where_atual  = $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['where_pesq'];
   $this->sc_where_filtro = $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['where_pesq_filtro'];
//
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['tot_geral'][1])) 
   { 
       $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['sc_total'] = $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['tot_geral'][1] ;  
   }
   $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['where_pesq_ant'] = $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['where_pesq'];  
//----- 
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   { 
       $nmgp_select = "SELECT id_liquidacion, empleado, iden, carg, str_replace (convert(char(10),fecha_ingreso,102), '.', '-') + ' ' + convert(char(8),fecha_ingreso,20), str_replace (convert(char(10),fecha_terminacion,102), '.', '-') + ' ' + convert(char(8),fecha_terminacion,20), tipo_salario, incluye, vacaciones, prima, cesantias, intereses_cesantias, indemnizacion, tot_tiempo_laborado, prenomina_ante, sueldo_promedio, sld_bas_cesa, sld_base_vaca, cant_vacas, cant_prima, sld_base_prima, tipo_contrato, causa, observ, str_replace (convert(char(10),fecha_proc,102), '.', '-') + ' ' + convert(char(8),fecha_proc,20), documento, causa_ret, tiempo_contrato, cesa_x_pagar from (SELECT     id_liquidacion,     empleado,     (select e.id_empleado from empleados as e where e.id_t=empleado) as iden,      (select e.cargo from empleados as e where e.id_t=empleado) as carg,     fecha_ingreso,     fecha_terminacion,     tipo_salario,     incluye,     vacaciones,     prima,     (cesantias+cesa_x_pagar) as cesantias,     (intereses_cesantias+int_x_pagar) as intereses_cesantias,     indemnizacion,     tot_tiempo_laborado,     prenomina_ante,     sueldo_promedio,     sld_bas_cesa,     sld_base_vaca,     cant_vacas,     cant_prima,     sld_base_prima,     tipo_contrato,     causa,     observ,     fecha_proc,     documento, causa_ret, tiempo_contrato, cesa_x_pagar FROM     rh_liquidacion where id_liquidacion=" . $_SESSION['liqlab'] . ") nm_sel_esp"; 
   } 
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   { 
       $nmgp_select = "SELECT id_liquidacion, empleado, iden, carg, fecha_ingreso, fecha_terminacion, tipo_salario, incluye, vacaciones, prima, cesantias, intereses_cesantias, indemnizacion, tot_tiempo_laborado, prenomina_ante, sueldo_promedio, sld_bas_cesa, sld_base_vaca, cant_vacas, cant_prima, sld_base_prima, tipo_contrato, causa, observ, fecha_proc, documento, causa_ret, tiempo_contrato, cesa_x_pagar from (SELECT     id_liquidacion,     empleado,     (select e.id_empleado from empleados as e where e.id_t=empleado) as iden,      (select e.cargo from empleados as e where e.id_t=empleado) as carg,     fecha_ingreso,     fecha_terminacion,     tipo_salario,     incluye,     vacaciones,     prima,     (cesantias+cesa_x_pagar) as cesantias,     (intereses_cesantias+int_x_pagar) as intereses_cesantias,     indemnizacion,     tot_tiempo_laborado,     prenomina_ante,     sueldo_promedio,     sld_bas_cesa,     sld_base_vaca,     cant_vacas,     cant_prima,     sld_base_prima,     tipo_contrato,     causa,     observ,     fecha_proc,     documento, causa_ret, tiempo_contrato, cesa_x_pagar FROM     rh_liquidacion where id_liquidacion=" . $_SESSION['liqlab'] . ") nm_sel_esp"; 
   } 
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   { 
       $nmgp_select = "SELECT id_liquidacion, empleado, iden, carg, convert(char(23),fecha_ingreso,121), convert(char(23),fecha_terminacion,121), tipo_salario, incluye, vacaciones, prima, cesantias, intereses_cesantias, indemnizacion, tot_tiempo_laborado, prenomina_ante, sueldo_promedio, sld_bas_cesa, sld_base_vaca, cant_vacas, cant_prima, sld_base_prima, tipo_contrato, causa, observ, convert(char(23),fecha_proc,121), documento, causa_ret, tiempo_contrato, cesa_x_pagar from (SELECT     id_liquidacion,     empleado,     (select e.id_empleado from empleados as e where e.id_t=empleado) as iden,      (select e.cargo from empleados as e where e.id_t=empleado) as carg,     fecha_ingreso,     fecha_terminacion,     tipo_salario,     incluye,     vacaciones,     prima,     (cesantias+cesa_x_pagar) as cesantias,     (intereses_cesantias+int_x_pagar) as intereses_cesantias,     indemnizacion,     tot_tiempo_laborado,     prenomina_ante,     sueldo_promedio,     sld_bas_cesa,     sld_base_vaca,     cant_vacas,     cant_prima,     sld_base_prima,     tipo_contrato,     causa,     observ,     fecha_proc,     documento, causa_ret, tiempo_contrato, cesa_x_pagar FROM     rh_liquidacion where id_liquidacion=" . $_SESSION['liqlab'] . ") nm_sel_esp"; 
   } 
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
   { 
       $nmgp_select = "SELECT id_liquidacion, empleado, iden, carg, fecha_ingreso, fecha_terminacion, tipo_salario, incluye, vacaciones, prima, cesantias, intereses_cesantias, indemnizacion, tot_tiempo_laborado, prenomina_ante, sueldo_promedio, sld_bas_cesa, sld_base_vaca, cant_vacas, cant_prima, sld_base_prima, tipo_contrato, causa, observ, fecha_proc, documento, causa_ret, tiempo_contrato, cesa_x_pagar from (SELECT     id_liquidacion,     empleado,     (select e.id_empleado from empleados as e where e.id_t=empleado) as iden,      (select e.cargo from empleados as e where e.id_t=empleado) as carg,     fecha_ingreso,     fecha_terminacion,     tipo_salario,     incluye,     vacaciones,     prima,     (cesantias+cesa_x_pagar) as cesantias,     (intereses_cesantias+int_x_pagar) as intereses_cesantias,     indemnizacion,     tot_tiempo_laborado,     prenomina_ante,     sueldo_promedio,     sld_bas_cesa,     sld_base_vaca,     cant_vacas,     cant_prima,     sld_base_prima,     tipo_contrato,     causa,     observ,     fecha_proc,     documento, causa_ret, tiempo_contrato, cesa_x_pagar FROM     rh_liquidacion where id_liquidacion=" . $_SESSION['liqlab'] . ") nm_sel_esp"; 
   } 
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
   { 
       $nmgp_select = "SELECT id_liquidacion, empleado, iden, carg, EXTEND(fecha_ingreso, YEAR TO DAY), EXTEND(fecha_terminacion, YEAR TO DAY), tipo_salario, incluye, vacaciones, prima, cesantias, intereses_cesantias, indemnizacion, tot_tiempo_laborado, prenomina_ante, sueldo_promedio, sld_bas_cesa, sld_base_vaca, cant_vacas, cant_prima, sld_base_prima, tipo_contrato, causa, observ, EXTEND(fecha_proc, YEAR TO DAY), documento, causa_ret, tiempo_contrato, cesa_x_pagar from (SELECT     id_liquidacion,     empleado,     (select e.id_empleado from empleados as e where e.id_t=empleado) as iden,      (select e.cargo from empleados as e where e.id_t=empleado) as carg,     fecha_ingreso,     fecha_terminacion,     tipo_salario,     incluye,     vacaciones,     prima,     (cesantias+cesa_x_pagar) as cesantias,     (intereses_cesantias+int_x_pagar) as intereses_cesantias,     indemnizacion,     tot_tiempo_laborado,     prenomina_ante,     sueldo_promedio,     sld_bas_cesa,     sld_base_vaca,     cant_vacas,     cant_prima,     sld_base_prima,     tipo_contrato,     causa,     observ,     fecha_proc,     documento, causa_ret, tiempo_contrato, cesa_x_pagar FROM     rh_liquidacion where id_liquidacion=" . $_SESSION['liqlab'] . ") nm_sel_esp"; 
   } 
   else 
   { 
       $nmgp_select = "SELECT id_liquidacion, empleado, iden, carg, fecha_ingreso, fecha_terminacion, tipo_salario, incluye, vacaciones, prima, cesantias, intereses_cesantias, indemnizacion, tot_tiempo_laborado, prenomina_ante, sueldo_promedio, sld_bas_cesa, sld_base_vaca, cant_vacas, cant_prima, sld_base_prima, tipo_contrato, causa, observ, fecha_proc, documento, causa_ret, tiempo_contrato, cesa_x_pagar from (SELECT     id_liquidacion,     empleado,     (select e.id_empleado from empleados as e where e.id_t=empleado) as iden,      (select e.cargo from empleados as e where e.id_t=empleado) as carg,     fecha_ingreso,     fecha_terminacion,     tipo_salario,     incluye,     vacaciones,     prima,     (cesantias+cesa_x_pagar) as cesantias,     (intereses_cesantias+int_x_pagar) as intereses_cesantias,     indemnizacion,     tot_tiempo_laborado,     prenomina_ante,     sueldo_promedio,     sld_bas_cesa,     sld_base_vaca,     cant_vacas,     cant_prima,     sld_base_prima,     tipo_contrato,     causa,     observ,     fecha_proc,     documento, causa_ret, tiempo_contrato, cesa_x_pagar FROM     rh_liquidacion where id_liquidacion=" . $_SESSION['liqlab'] . ") nm_sel_esp"; 
   } 
   $nmgp_select .= " " . $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['where_pesq']; 
   $nmgp_order_by = ""; 
   $campos_order_select = "";
   foreach($_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['ordem_select'] as $campo => $ordem) 
   {
        if ($campo != $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['ordem_grid']) 
        {
           if (!empty($campos_order_select)) 
           {
               $campos_order_select .= ", ";
           }
           $campos_order_select .= $campo . " " . $ordem;
        }
   }
   if (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['ordem_grid'])) 
   { 
       $nmgp_order_by = " order by " . $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['ordem_grid'] . $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['ordem_desc']; 
   } 
   if (!empty($campos_order_select)) 
   { 
       if (!empty($nmgp_order_by)) 
       { 
          $nmgp_order_by .= ", " . $campos_order_select; 
       } 
       else 
       { 
          $nmgp_order_by = " order by $campos_order_select"; 
       } 
   } 
   $nmgp_select .= $nmgp_order_by; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['order_grid'] = $nmgp_order_by;
   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nmgp_select; 
   $this->rs_grid = $this->Db->Execute($nmgp_select) ; 
   if ($this->rs_grid === false && !$this->rs_grid->EOF && $GLOBALS["NM_ERRO_IBASE"] != 1) 
   { 
       $this->Erro->mensagem(__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
       exit ; 
   }  
   if ($this->rs_grid->EOF || ($this->rs_grid === false && $GLOBALS["NM_ERRO_IBASE"] == 1)) 
   { 
       $this->nm_grid_sem_reg = $this->SC_conv_utf8($this->Ini->Nm_lang['lang_errm_empt']); 
   }  
// 
 }  
// 
 function Pdf_init()
 {
     if ($_SESSION['scriptcase']['reg_conf']['css_dir'] == "RTL")
     {
         $this->Pdf->setRTL(true);
     }
     $this->Pdf->setHeaderMargin(0);
     $this->Pdf->setFooterMargin(0);
     $this->Pdf->setCellMargins($left = '', $top = 10, $right = '', $bottom = 10);
     $this->Pdf->SetAutoPageBreak(true, 10);
     if ($this->Font_ttf)
     {
         $this->Pdf->SetFont($this->default_font, $this->default_style, 10, $this->def_TTF);
     }
     else
     {
         $this->Pdf->SetFont($this->default_font, $this->default_style, 10);
     }
     $this->Pdf->SetTextColor(0, 0, 0);
 }
// 
//----- 
 function grid($linhas = 0)
 {
    global 
           $nm_saida, $nm_url_saida;
   $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['labels']['id_liquidacion'] = "Id Liquidacion";
   $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['labels']['empleado'] = "Empleado";
   $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['labels']['iden'] = "Iden";
   $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['labels']['carg'] = "Carg";
   $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['labels']['fecha_ingreso'] = "Fecha Ingreso";
   $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['labels']['fecha_terminacion'] = "Fecha Terminacion";
   $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['labels']['tipo_salario'] = "Tipo Salario";
   $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['labels']['incluye'] = "Incluye";
   $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['labels']['vacaciones'] = "Vacaciones";
   $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['labels']['prima'] = "Prima";
   $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['labels']['cesantias'] = "Cesantias";
   $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['labels']['intereses_cesantias'] = "Intereses Cesantias";
   $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['labels']['indemnizacion'] = "Indemnizacion";
   $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['labels']['tot_tiempo_laborado'] = "Tot Tiempo Laborado";
   $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['labels']['prenomina_ante'] = "Prenomina Ante";
   $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['labels']['sueldo_promedio'] = "Sueldo Promedio";
   $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['labels']['sld_bas_cesa'] = "Sld Bas Cesa";
   $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['labels']['sld_base_vaca'] = "Sld Base Vaca";
   $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['labels']['cant_vacas'] = "Cant Vacas";
   $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['labels']['cant_prima'] = "Cant Prima";
   $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['labels']['sld_base_prima'] = "Sld Base Prima";
   $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['labels']['tipo_contrato'] = "Tipo Contrato";
   $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['labels']['causa'] = "Causa";
   $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['labels']['observ'] = "Observ";
   $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['labels']['fecha_proc'] = "Fecha Proc";
   $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['labels']['documento'] = "Documento";
   $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['labels']['causa_ret'] = "Causa Ret";
   $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['labels']['tiempo_contrato'] = "Tiempo Contrato";
   $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['labels']['cesa_x_pagar'] = "Cesa X Pagar";
   $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['labels']['cabecera'] = "cabecera";
   $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['labels']['cabecera1'] = "cabecera1";
   $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['labels']['cant'] = "cant";
   $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['labels']['cargo1'] = "cargo1";
   $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['labels']['causa_ter'] = "causa_ter";
   $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['labels']['ced'] = "ced";
   $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['labels']['deduc'] = "deduc";
   $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['labels']['deducido'] = "deducido";
   $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['labels']['deven'] = "deven";
   $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['labels']['devengado'] = "devengado";
   $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['labels']['dias_liq'] = "dias_liq";
   $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['labels']['fec_ing'] = "fec_ing";
   $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['labels']['fec_ini'] = "fec_ini";
   $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['labels']['fec_ret'] = "fec_ret";
   $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['labels']['neto'] = "neto";
   $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['labels']['neto_pag'] = "neto_pag";
   $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['labels']['nom'] = "nom";
   $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['labels']['nom_concep'] = "nom_concep";
   $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['labels']['nomina'] = "nomina";
   $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['labels']['nomina_bandera'] = "Bandera";
   $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['labels']['nomina_base_gravable'] = "Base Gravable";
   $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['labels']['nomina_cant_dias'] = "Cant Dias";
   $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['labels']['nomina_cant_dias_pend'] = "Cant Dias Pend";
   $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['labels']['nomina_cant_horas'] = "Cant Horas";
   $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['labels']['nomina_const_sal'] = "Const Sal";
   $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['labels']['nomina_id'] = "Id";
   $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['labels']['nomina_id_novedad'] = "Id Novedad";
   $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['labels']['nomina_id_novnom'] = "Id Novnom";
   $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['labels']['nomina_idmaestro'] = "Idmaestro";
   $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['labels']['nomina_valor'] = "Valor";
   $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['labels']['nov_cesa'] = "nov_cesa";
   $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['labels']['nov_indem'] = "nov_indem";
   $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['labels']['nov_intecesa'] = "nov_intecesa";
   $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['labels']['nov_prima'] = "nov_prima";
   $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['labels']['nov_vaca'] = "nov_vaca";
   $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['labels']['pie_cedula'] = "pie_cedula";
   $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['labels']['pie_nombre'] = "pie_nombre";
   $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['labels']['pie_txt'] = "pie_txt";
   $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['labels']['sede'] = "sede";
   $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['labels']['sede_subcentro'] = "sede_subcentro";
   $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['labels']['separador'] = "separador";
   $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['labels']['separador1'] = "separador1";
   $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['labels']['sld_bce'] = "sld_bce";
   $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['labels']['sld_bpr'] = "sld_bpr";
   $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['labels']['sld_bva'] = "sld_bva";
   $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['labels']['sld_pro'] = "sld_pro";
   $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['labels']['tot'] = "tot";
   $HTTP_REFERER = (isset($_SERVER['HTTP_REFERER'])) ? $_SERVER['HTTP_REFERER'] : ""; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['seq_dir'] = 0; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['sub_dir'] = array(); 
   $this->sc_where_orig   = $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['where_orig'];
   $this->sc_where_atual  = $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['where_pesq'];
   $this->sc_where_filtro = $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['where_pesq_filtro'];
   if (isset($_SESSION['scriptcase']['sc_apl_conf']['pdfreport_rh_liquidacion']['lig_edit']) && $_SESSION['scriptcase']['sc_apl_conf']['pdfreport_rh_liquidacion']['lig_edit'] != '')
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['mostra_edit'] = $_SESSION['scriptcase']['sc_apl_conf']['pdfreport_rh_liquidacion']['lig_edit'];
   }
   if (!empty($this->nm_grid_sem_reg))
   {
       $this->Pdf_init();
       $this->Pdf->AddPage();
       if ($this->Font_ttf_sr)
       {
           $this->Pdf->SetFont($this->default_font_sr, 'B', 12, $this->def_TTF);
       }
       else
       {
           $this->Pdf->SetFont($this->default_font_sr, 'B', 12);
       }
       $this->Pdf->Text(0.000000, 0.000000, html_entity_decode($this->nm_grid_sem_reg, ENT_COMPAT, $_SESSION['scriptcase']['charset']));
       $this->Pdf->Output($this->Ini->root . $this->Ini->nm_path_pdf, 'F');
       return;
   }
// 
   $Init_Pdf = true;
   $this->SC_seq_register = 0; 
   while (!$this->rs_grid->EOF) 
   {  
      $this->nm_grid_colunas = 0; 
      $nm_quant_linhas = 0;
      $this->Pdf->setImageScale(1.33);
      $this->Pdf->AddPage();
      $this->Pdf_init();
      while (!$this->rs_grid->EOF && $nm_quant_linhas < $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['qt_col_grid']) 
      {  
          $this->sc_proc_grid = true;
          $this->SC_seq_register++; 
          $this->id_liquidacion[$this->nm_grid_colunas] = $this->rs_grid->fields[0] ;  
          $this->id_liquidacion[$this->nm_grid_colunas] = (string)$this->id_liquidacion[$this->nm_grid_colunas];
          $this->empleado[$this->nm_grid_colunas] = $this->rs_grid->fields[1] ;  
          $this->empleado[$this->nm_grid_colunas] = (string)$this->empleado[$this->nm_grid_colunas];
          $this->iden[$this->nm_grid_colunas] = $this->rs_grid->fields[2] ;  
          $this->carg[$this->nm_grid_colunas] = $this->rs_grid->fields[3] ;  
          $this->carg[$this->nm_grid_colunas] = (string)$this->carg[$this->nm_grid_colunas];
          $this->fecha_ingreso[$this->nm_grid_colunas] = $this->rs_grid->fields[4] ;  
          $this->fecha_terminacion[$this->nm_grid_colunas] = $this->rs_grid->fields[5] ;  
          $this->tipo_salario[$this->nm_grid_colunas] = $this->rs_grid->fields[6] ;  
          $this->tipo_salario[$this->nm_grid_colunas] = (string)$this->tipo_salario[$this->nm_grid_colunas];
          $this->incluye[$this->nm_grid_colunas] = $this->rs_grid->fields[7] ;  
          $this->vacaciones[$this->nm_grid_colunas] = $this->rs_grid->fields[8] ;  
          $this->vacaciones[$this->nm_grid_colunas] =  str_replace(",", ".", $this->vacaciones[$this->nm_grid_colunas]);
          $this->vacaciones[$this->nm_grid_colunas] = (strpos(strtolower($this->vacaciones[$this->nm_grid_colunas]), "e")) ? (float)$this->vacaciones[$this->nm_grid_colunas] : $this->vacaciones[$this->nm_grid_colunas]; 
          $this->vacaciones[$this->nm_grid_colunas] = (string)$this->vacaciones[$this->nm_grid_colunas];
          $this->prima[$this->nm_grid_colunas] = $this->rs_grid->fields[9] ;  
          $this->prima[$this->nm_grid_colunas] =  str_replace(",", ".", $this->prima[$this->nm_grid_colunas]);
          $this->prima[$this->nm_grid_colunas] = (strpos(strtolower($this->prima[$this->nm_grid_colunas]), "e")) ? (float)$this->prima[$this->nm_grid_colunas] : $this->prima[$this->nm_grid_colunas]; 
          $this->prima[$this->nm_grid_colunas] = (string)$this->prima[$this->nm_grid_colunas];
          $this->cesantias[$this->nm_grid_colunas] = $this->rs_grid->fields[10] ;  
          $this->cesantias[$this->nm_grid_colunas] =  str_replace(",", ".", $this->cesantias[$this->nm_grid_colunas]);
          $this->cesantias[$this->nm_grid_colunas] = (strpos(strtolower($this->cesantias[$this->nm_grid_colunas]), "e")) ? (float)$this->cesantias[$this->nm_grid_colunas] : $this->cesantias[$this->nm_grid_colunas]; 
          $this->cesantias[$this->nm_grid_colunas] = (string)$this->cesantias[$this->nm_grid_colunas];
          $this->intereses_cesantias[$this->nm_grid_colunas] = $this->rs_grid->fields[11] ;  
          $this->intereses_cesantias[$this->nm_grid_colunas] =  str_replace(",", ".", $this->intereses_cesantias[$this->nm_grid_colunas]);
          $this->intereses_cesantias[$this->nm_grid_colunas] = (strpos(strtolower($this->intereses_cesantias[$this->nm_grid_colunas]), "e")) ? (float)$this->intereses_cesantias[$this->nm_grid_colunas] : $this->intereses_cesantias[$this->nm_grid_colunas]; 
          $this->intereses_cesantias[$this->nm_grid_colunas] = (string)$this->intereses_cesantias[$this->nm_grid_colunas];
          $this->indemnizacion[$this->nm_grid_colunas] = $this->rs_grid->fields[12] ;  
          $this->indemnizacion[$this->nm_grid_colunas] =  str_replace(",", ".", $this->indemnizacion[$this->nm_grid_colunas]);
          $this->indemnizacion[$this->nm_grid_colunas] = (strpos(strtolower($this->indemnizacion[$this->nm_grid_colunas]), "e")) ? (float)$this->indemnizacion[$this->nm_grid_colunas] : $this->indemnizacion[$this->nm_grid_colunas]; 
          $this->indemnizacion[$this->nm_grid_colunas] = (string)$this->indemnizacion[$this->nm_grid_colunas];
          $this->tot_tiempo_laborado[$this->nm_grid_colunas] = $this->rs_grid->fields[13] ;  
          $this->tot_tiempo_laborado[$this->nm_grid_colunas] = (string)$this->tot_tiempo_laborado[$this->nm_grid_colunas];
          $this->prenomina_ante[$this->nm_grid_colunas] = $this->rs_grid->fields[14] ;  
          $this->prenomina_ante[$this->nm_grid_colunas] = (string)$this->prenomina_ante[$this->nm_grid_colunas];
          $this->sueldo_promedio[$this->nm_grid_colunas] = $this->rs_grid->fields[15] ;  
          $this->sueldo_promedio[$this->nm_grid_colunas] =  str_replace(",", ".", $this->sueldo_promedio[$this->nm_grid_colunas]);
          $this->sueldo_promedio[$this->nm_grid_colunas] = (strpos(strtolower($this->sueldo_promedio[$this->nm_grid_colunas]), "e")) ? (float)$this->sueldo_promedio[$this->nm_grid_colunas] : $this->sueldo_promedio[$this->nm_grid_colunas]; 
          $this->sueldo_promedio[$this->nm_grid_colunas] = (string)$this->sueldo_promedio[$this->nm_grid_colunas];
          $this->sld_bas_cesa[$this->nm_grid_colunas] = $this->rs_grid->fields[16] ;  
          $this->sld_bas_cesa[$this->nm_grid_colunas] =  str_replace(",", ".", $this->sld_bas_cesa[$this->nm_grid_colunas]);
          $this->sld_bas_cesa[$this->nm_grid_colunas] = (strpos(strtolower($this->sld_bas_cesa[$this->nm_grid_colunas]), "e")) ? (float)$this->sld_bas_cesa[$this->nm_grid_colunas] : $this->sld_bas_cesa[$this->nm_grid_colunas]; 
          $this->sld_bas_cesa[$this->nm_grid_colunas] = (string)$this->sld_bas_cesa[$this->nm_grid_colunas];
          $this->sld_base_vaca[$this->nm_grid_colunas] = $this->rs_grid->fields[17] ;  
          $this->sld_base_vaca[$this->nm_grid_colunas] =  str_replace(",", ".", $this->sld_base_vaca[$this->nm_grid_colunas]);
          $this->sld_base_vaca[$this->nm_grid_colunas] = (strpos(strtolower($this->sld_base_vaca[$this->nm_grid_colunas]), "e")) ? (float)$this->sld_base_vaca[$this->nm_grid_colunas] : $this->sld_base_vaca[$this->nm_grid_colunas]; 
          $this->sld_base_vaca[$this->nm_grid_colunas] = (string)$this->sld_base_vaca[$this->nm_grid_colunas];
          $this->cant_vacas[$this->nm_grid_colunas] = $this->rs_grid->fields[18] ;  
          $this->cant_vacas[$this->nm_grid_colunas] =  str_replace(",", ".", $this->cant_vacas[$this->nm_grid_colunas]);
          $this->cant_vacas[$this->nm_grid_colunas] = (strpos(strtolower($this->cant_vacas[$this->nm_grid_colunas]), "e")) ? (float)$this->cant_vacas[$this->nm_grid_colunas] : $this->cant_vacas[$this->nm_grid_colunas]; 
          $this->cant_vacas[$this->nm_grid_colunas] = (string)$this->cant_vacas[$this->nm_grid_colunas];
          $this->cant_prima[$this->nm_grid_colunas] = $this->rs_grid->fields[19] ;  
          $this->cant_prima[$this->nm_grid_colunas] =  str_replace(",", ".", $this->cant_prima[$this->nm_grid_colunas]);
          $this->cant_prima[$this->nm_grid_colunas] = (strpos(strtolower($this->cant_prima[$this->nm_grid_colunas]), "e")) ? (float)$this->cant_prima[$this->nm_grid_colunas] : $this->cant_prima[$this->nm_grid_colunas]; 
          $this->cant_prima[$this->nm_grid_colunas] = (string)$this->cant_prima[$this->nm_grid_colunas];
          $this->sld_base_prima[$this->nm_grid_colunas] = $this->rs_grid->fields[20] ;  
          $this->sld_base_prima[$this->nm_grid_colunas] =  str_replace(",", ".", $this->sld_base_prima[$this->nm_grid_colunas]);
          $this->sld_base_prima[$this->nm_grid_colunas] = (strpos(strtolower($this->sld_base_prima[$this->nm_grid_colunas]), "e")) ? (float)$this->sld_base_prima[$this->nm_grid_colunas] : $this->sld_base_prima[$this->nm_grid_colunas]; 
          $this->sld_base_prima[$this->nm_grid_colunas] = (string)$this->sld_base_prima[$this->nm_grid_colunas];
          $this->tipo_contrato[$this->nm_grid_colunas] = $this->rs_grid->fields[21] ;  
          $this->tipo_contrato[$this->nm_grid_colunas] = (string)$this->tipo_contrato[$this->nm_grid_colunas];
          $this->causa[$this->nm_grid_colunas] = $this->rs_grid->fields[22] ;  
          $this->causa[$this->nm_grid_colunas] = (string)$this->causa[$this->nm_grid_colunas];
          $this->observ[$this->nm_grid_colunas] = $this->rs_grid->fields[23] ;  
          $this->fecha_proc[$this->nm_grid_colunas] = $this->rs_grid->fields[24] ;  
          $this->documento[$this->nm_grid_colunas] = $this->rs_grid->fields[25] ;  
          $this->causa_ret[$this->nm_grid_colunas] = $this->rs_grid->fields[26] ;  
          $this->tiempo_contrato[$this->nm_grid_colunas] = $this->rs_grid->fields[27] ;  
          $this->tiempo_contrato[$this->nm_grid_colunas] = (string)$this->tiempo_contrato[$this->nm_grid_colunas];
          $this->cesa_x_pagar[$this->nm_grid_colunas] = $this->rs_grid->fields[28] ;  
          $this->cesa_x_pagar[$this->nm_grid_colunas] = (strpos(strtolower($this->cesa_x_pagar[$this->nm_grid_colunas]), "e")) ? (float)$this->cesa_x_pagar[$this->nm_grid_colunas] : $this->cesa_x_pagar[$this->nm_grid_colunas]; 
          $this->cesa_x_pagar[$this->nm_grid_colunas] = (string)$this->cesa_x_pagar[$this->nm_grid_colunas];
          $this->nomina_bandera[$this->nm_grid_colunas] = array();
          $this->nomina_base_gravable[$this->nm_grid_colunas] = array();
          $this->nomina_cant_dias[$this->nm_grid_colunas] = array();
          $this->nomina_cant_dias_pend[$this->nm_grid_colunas] = array();
          $this->nomina_cant_horas[$this->nm_grid_colunas] = array();
          $this->nomina_const_sal[$this->nm_grid_colunas] = array();
          $this->nomina_id[$this->nm_grid_colunas] = array();
          $this->nomina_id_novedad[$this->nm_grid_colunas] = array();
          $this->nomina_id_novnom[$this->nm_grid_colunas] = array();
          $this->nomina_idmaestro[$this->nm_grid_colunas] = array();
          $this->nomina_valor[$this->nm_grid_colunas] = array();
          $this->Lookup->lookup_nomina($this->nomina[$this->nm_grid_colunas] , $this->prenomina_ante[$this->nm_grid_colunas], $this->empleado[$this->nm_grid_colunas], $this->id_liquidacion[$this->nm_grid_colunas], $array_nomina); 
          $NM_ind = 0;
          $this->nomina = array();
          foreach ($array_nomina as $cada_subselect) 
          {
              $this->nomina[$this->nm_grid_colunas][$NM_ind] = "";
              $this->nomina_id[$this->nm_grid_colunas][$NM_ind] = $cada_subselect[0];
              $this->nomina_idmaestro[$this->nm_grid_colunas][$NM_ind] = $cada_subselect[1];
              $this->nomina_id_novedad[$this->nm_grid_colunas][$NM_ind] = $cada_subselect[2];
              $this->nomina_valor[$this->nm_grid_colunas][$NM_ind] = $cada_subselect[3];
              $this->nomina_bandera[$this->nm_grid_colunas][$NM_ind] = $cada_subselect[4];
              $this->nomina_cant_dias[$this->nm_grid_colunas][$NM_ind] = $cada_subselect[5];
              $this->nomina_cant_horas[$this->nm_grid_colunas][$NM_ind] = $cada_subselect[6];
              $this->nomina_cant_dias_pend[$this->nm_grid_colunas][$NM_ind] = $cada_subselect[7];
              $this->nomina_id_novnom[$this->nm_grid_colunas][$NM_ind] = $cada_subselect[8];
              $this->nomina_base_gravable[$this->nm_grid_colunas][$NM_ind] = $cada_subselect[9];
              $this->nomina_const_sal[$this->nm_grid_colunas][$NM_ind] = $cada_subselect[10];
              $NM_ind++;
          }
          $this->cabecera[$this->nm_grid_colunas] = "";
          $this->cabecera1[$this->nm_grid_colunas] = "";
          $this->cant[$this->nm_grid_colunas] = "";
          $this->cargo1[$this->nm_grid_colunas] = "";
          $this->causa_ter[$this->nm_grid_colunas] = "";
          $this->ced[$this->nm_grid_colunas] = "";
          $this->deduc[$this->nm_grid_colunas] = "";
          $this->deducido[$this->nm_grid_colunas] = "";
          $this->deven[$this->nm_grid_colunas] = "";
          $this->devengado[$this->nm_grid_colunas] = "";
          $this->dias_liq[$this->nm_grid_colunas] = "";
          $this->fec_ing[$this->nm_grid_colunas] = "";
          $this->fec_ini[$this->nm_grid_colunas] = "";
          $this->fec_ret[$this->nm_grid_colunas] = "";
          $this->neto[$this->nm_grid_colunas] = "";
          $this->neto_pag[$this->nm_grid_colunas] = "";
          $this->nom[$this->nm_grid_colunas] = "";
          $this->nom_concep[$this->nm_grid_colunas] = "";
          $this->nov_cesa[$this->nm_grid_colunas] = "";
          $this->nov_indem[$this->nm_grid_colunas] = "";
          $this->nov_intecesa[$this->nm_grid_colunas] = "";
          $this->nov_prima[$this->nm_grid_colunas] = "";
          $this->nov_vaca[$this->nm_grid_colunas] = "";
          $this->pie_cedula[$this->nm_grid_colunas] = "";
          $this->pie_nombre[$this->nm_grid_colunas] = "";
          $this->pie_txt[$this->nm_grid_colunas] = "";
          $this->sede[$this->nm_grid_colunas] = "";
          $this->sede_subcentro[$this->nm_grid_colunas] = "";
          $this->separador[$this->nm_grid_colunas] = "";
          $this->separador1[$this->nm_grid_colunas] = "";
          $this->sld_bce[$this->nm_grid_colunas] = "";
          $this->sld_bpr[$this->nm_grid_colunas] = "";
          $this->sld_bva[$this->nm_grid_colunas] = "";
          $this->sld_pro[$this->nm_grid_colunas] = "";
          $this->tot[$this->nm_grid_colunas] = "";
          $_SESSION['scriptcase']['pdfreport_rh_liquidacion']['contr_erro'] = 'on';
  
      $nm_select = "select concat(razonsocial,' ',nit) from empresa_matriz "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dse[$this->nm_grid_colunas] = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->dse[$this->nm_grid_colunas][$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dse[$this->nm_grid_colunas] = false;
          $this->dse_erro[$this->nm_grid_colunas] = $this->Db->ErrorMsg();
      } 
;
$this->cabecera[$this->nm_grid_colunas] =$this->dse[$this->nm_grid_colunas][0][0];
$this->cabecera1[$this->nm_grid_colunas] ="LIQUIDACION DE PRESTACIONES SOCIALES A ".$this->fecha_terminacion[$this->nm_grid_colunas] ; ;

$this->nom[$this->nm_grid_colunas] ="NOMBRE............................:";
$this->ced[$this->nm_grid_colunas] ="CEDULA............................:";
$this->fec_ing[$this->nm_grid_colunas] ="FECHA DE INGRESO..................:";
$this->fec_ret[$this->nm_grid_colunas] ="FECHA DE RETIRO...................:";
$this->causa_ter[$this->nm_grid_colunas] ="CAUSA DE TERMINACION..............:";
$this->fec_ini[$this->nm_grid_colunas] ="FECHA INICIO DE CONTRATO..........:";
$this->dias_liq[$this->nm_grid_colunas] ="DIAS DE LIQUIDACION...............:";
$this->cargo1[$this->nm_grid_colunas] ="ULTIMO CARGO......................:";
$this->sede[$this->nm_grid_colunas] ="SEDE..............................:";


$this->nom_concep[$this->nm_grid_colunas] ="CONCEPTO";
$this->cant[$this->nm_grid_colunas] ="CANTIDAD";
$this->deven[$this->nm_grid_colunas] ="DEVENGADOS";
$this->deduc[$this->nm_grid_colunas] ="DEDUCCIONES";
$this->neto[$this->nm_grid_colunas] ="NETO A PAGAR";



$this->sld_pro[$this->nm_grid_colunas] ="SUELDO PROMEDIO.......... :";
$this->sld_bce[$this->nm_grid_colunas] ="SUELDO BASE CESANTIAS.... :";
$this->sld_bva[$this->nm_grid_colunas] ="SUELDO BASE VACACIONES... :";
$this->sld_bpr[$this->nm_grid_colunas] ="SUELDO BASE PRIMA........ :";
$this->separador[$this->nm_grid_colunas] ="==========================================================================================";
$this->separador1[$this->nm_grid_colunas] ="==========================================================================================";



$this->nov_prima[$this->nm_grid_colunas] ="PRIMA";
$this->nov_vaca[$this->nm_grid_colunas] ="VACACIONES DEF.";
$this->nov_cesa[$this->nm_grid_colunas] ="CESANTIAS";
$this->nov_intecesa[$this->nm_grid_colunas] ="INTERESES SOBRE CESAN.";
$this->nov_indem[$this->nm_grid_colunas] ="INDEMNIZACION";

$this->tot[$this->nm_grid_colunas] ="TOTAL TRABAJADOR: ";

 
      $nm_select = "select concat(primer_apellido,' ',segundo_apellido,' ',primer_nombre,' ',segundo_nombre),id_empleado,(select (select razonsocial from centrocostos where codigoempresa=id_sede) from empresa_subcentrocosto where id=Ccost) from empleados where id_t=" . $this->empleado[$this->nm_grid_colunas]  . " "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dse[$this->nm_grid_colunas] = array();
     if ($this->empleado[$this->nm_grid_colunas] !== "")
     { 
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->dse[$this->nm_grid_colunas][$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dse[$this->nm_grid_colunas] = false;
          $this->dse_erro[$this->nm_grid_colunas] = $this->Db->ErrorMsg();
      } 
     } 
;
$nomemp=$this->dse[$this->nm_grid_colunas][0][0];
$ccemp=$this->dse[$this->nm_grid_colunas][0][1];
$sedeemp=$this->dse[$this->nm_grid_colunas][0][2];
$this->pie_txt[$this->nm_grid_colunas] ="RECIBIDO A CONFORMIDAD:";
$this->pie_nombre[$this->nm_grid_colunas] =$nomemp;
$this->pie_cedula[$this->nm_grid_colunas] ="CC.No.: ".$ccemp;
$this->sede_subcentro[$this->nm_grid_colunas] =$sedeemp;


 
      $nm_select = "select 
(select COALESCE(sum(valor),0) from rh_liquidacion_novedad where idmaestro=id_liquidacion and concepto IN (select idnovedades from rh_novedades where tipo_novedad=1 )) as dev,(select COALESCE(sum(valor),0) from rh_liquidacion_novedad where idmaestro=id_liquidacion and concepto IN (select idnovedades from rh_novedades where tipo_novedad=2 )) as ded
from rh_liquidacion
where 
 id_liquidacion = " . $this->id_liquidacion[$this->nm_grid_colunas]  . " "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsl[$this->nm_grid_colunas] = array();
     if ($this->id_liquidacion[$this->nm_grid_colunas] !== "")
     { 
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->dsl[$this->nm_grid_colunas][$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsl[$this->nm_grid_colunas] = false;
          $this->dsl_erro[$this->nm_grid_colunas] = $this->Db->ErrorMsg();
      } 
     } 
;

$tot_nov_dev=$this->dsl[$this->nm_grid_colunas][0][0];
$tot_nov_ded=$this->dsl[$this->nm_grid_colunas][0][1];


 
      $nm_select = "select total_pagado,total_descontado from rh_prenomina_maestro where idpago=" . $this->prenomina_ante[$this->nm_grid_colunas]  . "  and empleado=" . $this->empleado[$this->nm_grid_colunas]  . " "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dspr[$this->nm_grid_colunas] = array();
     if ($this->prenomina_ante[$this->nm_grid_colunas] !== "" && $this->empleado[$this->nm_grid_colunas] !== "")
     { 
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
                        $this->dspr[$this->nm_grid_colunas][$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dspr[$this->nm_grid_colunas] = false;
          $this->dspr_erro[$this->nm_grid_colunas] = $this->Db->ErrorMsg();
      } 
     } 
;
if(!empty ($this->dspr[$this->nm_grid_colunas] )){
$totpag=$this->dspr[$this->nm_grid_colunas][0][0];
$totdes=$this->dspr[$this->nm_grid_colunas][0][1];
}else{
$totpag=0;
$totdes=0;	
	}
$this->devengado[$this->nm_grid_colunas] =$totpag+$this->cesantias[$this->nm_grid_colunas] +$this->prima[$this->nm_grid_colunas] +$this->vacaciones[$this->nm_grid_colunas] +$this->intereses_cesantias[$this->nm_grid_colunas] +$this->indemnizacion[$this->nm_grid_colunas] +$tot_nov_dev;
$this->deducido[$this->nm_grid_colunas] =$totdes+$tot_nov_ded;
$this->neto_pag[$this->nm_grid_colunas] =$this->devengado[$this->nm_grid_colunas] -$this->deducido[$this->nm_grid_colunas] ;
$_SESSION['scriptcase']['pdfreport_rh_liquidacion']['contr_erro'] = 'off';
          $this->id_liquidacion[$this->nm_grid_colunas] = sc_strip_script($this->id_liquidacion[$this->nm_grid_colunas]);
          if ($this->id_liquidacion[$this->nm_grid_colunas] === "") 
          { 
              $this->id_liquidacion[$this->nm_grid_colunas] = "" ;  
          } 
          else    
          { 
              nmgp_Form_Num_Val($this->id_liquidacion[$this->nm_grid_colunas], $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
          } 
          $this->id_liquidacion[$this->nm_grid_colunas] = $this->SC_conv_utf8($this->id_liquidacion[$this->nm_grid_colunas]);
          $this->Lookup->lookup_empleado($this->empleado[$this->nm_grid_colunas] , $this->empleado[$this->nm_grid_colunas]) ; 
          $this->empleado[$this->nm_grid_colunas] = $this->SC_conv_utf8($this->empleado[$this->nm_grid_colunas]);
          $this->iden[$this->nm_grid_colunas] = sc_strip_script($this->iden[$this->nm_grid_colunas]);
          if ($this->iden[$this->nm_grid_colunas] === "") 
          { 
              $this->iden[$this->nm_grid_colunas] = "" ;  
          } 
          $this->iden[$this->nm_grid_colunas] = $this->SC_conv_utf8($this->iden[$this->nm_grid_colunas]);
          $this->Lookup->lookup_carg($this->carg[$this->nm_grid_colunas] , $this->carg[$this->nm_grid_colunas]) ; 
          $this->carg[$this->nm_grid_colunas] = $this->SC_conv_utf8($this->carg[$this->nm_grid_colunas]);
          $this->fecha_ingreso[$this->nm_grid_colunas] = sc_strip_script($this->fecha_ingreso[$this->nm_grid_colunas]);
          if ($this->fecha_ingreso[$this->nm_grid_colunas] === "") 
          { 
              $this->fecha_ingreso[$this->nm_grid_colunas] = "" ;  
          } 
          else    
          { 
               $fecha_ingreso_x =  $this->fecha_ingreso[$this->nm_grid_colunas];
               nm_conv_limpa_dado($fecha_ingreso_x, "YYYY-MM-DD");
               if (is_numeric($fecha_ingreso_x) && strlen($fecha_ingreso_x) > 0) 
               { 
                   $this->nm_data->SetaData($this->fecha_ingreso[$this->nm_grid_colunas], "YYYY-MM-DD");
                   $this->fecha_ingreso[$this->nm_grid_colunas] = html_entity_decode($this->nm_data->FormataSaida($this->nm_data->FormatRegion("DT", "ddmmaaaa")), ENT_COMPAT, $_SESSION['scriptcase']['charset']);
               } 
          } 
          $this->fecha_ingreso[$this->nm_grid_colunas] = $this->SC_conv_utf8($this->fecha_ingreso[$this->nm_grid_colunas]);
          $this->fecha_terminacion[$this->nm_grid_colunas] = sc_strip_script($this->fecha_terminacion[$this->nm_grid_colunas]);
          if ($this->fecha_terminacion[$this->nm_grid_colunas] === "") 
          { 
              $this->fecha_terminacion[$this->nm_grid_colunas] = "" ;  
          } 
          else    
          { 
               $fecha_terminacion_x =  $this->fecha_terminacion[$this->nm_grid_colunas];
               nm_conv_limpa_dado($fecha_terminacion_x, "YYYY-MM-DD");
               if (is_numeric($fecha_terminacion_x) && strlen($fecha_terminacion_x) > 0) 
               { 
                   $this->nm_data->SetaData($this->fecha_terminacion[$this->nm_grid_colunas], "YYYY-MM-DD");
                   $this->fecha_terminacion[$this->nm_grid_colunas] = html_entity_decode($this->nm_data->FormataSaida($this->nm_data->FormatRegion("DT", "ddmmaaaa")), ENT_COMPAT, $_SESSION['scriptcase']['charset']);
               } 
          } 
          $this->fecha_terminacion[$this->nm_grid_colunas] = $this->SC_conv_utf8($this->fecha_terminacion[$this->nm_grid_colunas]);
          $this->tipo_salario[$this->nm_grid_colunas] = sc_strip_script($this->tipo_salario[$this->nm_grid_colunas]);
          if ($this->tipo_salario[$this->nm_grid_colunas] === "") 
          { 
              $this->tipo_salario[$this->nm_grid_colunas] = "" ;  
          } 
          else    
          { 
              nmgp_Form_Num_Val($this->tipo_salario[$this->nm_grid_colunas], $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
          } 
          $this->tipo_salario[$this->nm_grid_colunas] = $this->SC_conv_utf8($this->tipo_salario[$this->nm_grid_colunas]);
          $this->incluye[$this->nm_grid_colunas] = sc_strip_script($this->incluye[$this->nm_grid_colunas]);
          if ($this->incluye[$this->nm_grid_colunas] === "") 
          { 
              $this->incluye[$this->nm_grid_colunas] = "" ;  
          } 
          $this->incluye[$this->nm_grid_colunas] = $this->SC_conv_utf8($this->incluye[$this->nm_grid_colunas]);
          $this->vacaciones[$this->nm_grid_colunas] = sc_strip_script($this->vacaciones[$this->nm_grid_colunas]);
          if ($this->vacaciones[$this->nm_grid_colunas] === "") 
          { 
              $this->vacaciones[$this->nm_grid_colunas] = "" ;  
          } 
          else    
          { 
              nmgp_Form_Num_Val($this->vacaciones[$this->nm_grid_colunas], $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "2", "S", "2", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
          } 
          $this->vacaciones[$this->nm_grid_colunas] = $this->SC_conv_utf8($this->vacaciones[$this->nm_grid_colunas]);
          $this->prima[$this->nm_grid_colunas] = sc_strip_script($this->prima[$this->nm_grid_colunas]);
          if ($this->prima[$this->nm_grid_colunas] === "") 
          { 
              $this->prima[$this->nm_grid_colunas] = "" ;  
          } 
          else    
          { 
              nmgp_Form_Num_Val($this->prima[$this->nm_grid_colunas], $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "2", "S", "2", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
          } 
          $this->prima[$this->nm_grid_colunas] = $this->SC_conv_utf8($this->prima[$this->nm_grid_colunas]);
          $this->cesantias[$this->nm_grid_colunas] = sc_strip_script($this->cesantias[$this->nm_grid_colunas]);
          if ($this->cesantias[$this->nm_grid_colunas] === "") 
          { 
              $this->cesantias[$this->nm_grid_colunas] = "" ;  
          } 
          else    
          { 
              nmgp_Form_Num_Val($this->cesantias[$this->nm_grid_colunas], $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "2", "S", "2", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
          } 
          $this->cesantias[$this->nm_grid_colunas] = $this->SC_conv_utf8($this->cesantias[$this->nm_grid_colunas]);
          $this->intereses_cesantias[$this->nm_grid_colunas] = sc_strip_script($this->intereses_cesantias[$this->nm_grid_colunas]);
          if ($this->intereses_cesantias[$this->nm_grid_colunas] === "") 
          { 
              $this->intereses_cesantias[$this->nm_grid_colunas] = "" ;  
          } 
          else    
          { 
              nmgp_Form_Num_Val($this->intereses_cesantias[$this->nm_grid_colunas], $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "2", "S", "2", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
          } 
          $this->intereses_cesantias[$this->nm_grid_colunas] = $this->SC_conv_utf8($this->intereses_cesantias[$this->nm_grid_colunas]);
          $this->indemnizacion[$this->nm_grid_colunas] = sc_strip_script($this->indemnizacion[$this->nm_grid_colunas]);
          if ($this->indemnizacion[$this->nm_grid_colunas] === "") 
          { 
              $this->indemnizacion[$this->nm_grid_colunas] = "" ;  
          } 
          else    
          { 
              nmgp_Form_Num_Val($this->indemnizacion[$this->nm_grid_colunas], $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "2", "S", "2", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
          } 
          $this->indemnizacion[$this->nm_grid_colunas] = $this->SC_conv_utf8($this->indemnizacion[$this->nm_grid_colunas]);
          $this->tot_tiempo_laborado[$this->nm_grid_colunas] = sc_strip_script($this->tot_tiempo_laborado[$this->nm_grid_colunas]);
          if ($this->tot_tiempo_laborado[$this->nm_grid_colunas] === "") 
          { 
              $this->tot_tiempo_laborado[$this->nm_grid_colunas] = "" ;  
          } 
          else    
          { 
              nmgp_Form_Num_Val($this->tot_tiempo_laborado[$this->nm_grid_colunas], $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
          } 
          $this->tot_tiempo_laborado[$this->nm_grid_colunas] = $this->SC_conv_utf8($this->tot_tiempo_laborado[$this->nm_grid_colunas]);
          $this->prenomina_ante[$this->nm_grid_colunas] = sc_strip_script($this->prenomina_ante[$this->nm_grid_colunas]);
          if ($this->prenomina_ante[$this->nm_grid_colunas] === "") 
          { 
              $this->prenomina_ante[$this->nm_grid_colunas] = "" ;  
          } 
          $this->prenomina_ante[$this->nm_grid_colunas] = $this->SC_conv_utf8($this->prenomina_ante[$this->nm_grid_colunas]);
          $this->sueldo_promedio[$this->nm_grid_colunas] = sc_strip_script($this->sueldo_promedio[$this->nm_grid_colunas]);
          if ($this->sueldo_promedio[$this->nm_grid_colunas] === "") 
          { 
              $this->sueldo_promedio[$this->nm_grid_colunas] = "" ;  
          } 
          else    
          { 
              nmgp_Form_Num_Val($this->sueldo_promedio[$this->nm_grid_colunas], $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "2", "S", "2", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
          } 
          $this->sueldo_promedio[$this->nm_grid_colunas] = $this->SC_conv_utf8($this->sueldo_promedio[$this->nm_grid_colunas]);
          $this->sld_bas_cesa[$this->nm_grid_colunas] = sc_strip_script($this->sld_bas_cesa[$this->nm_grid_colunas]);
          if ($this->sld_bas_cesa[$this->nm_grid_colunas] === "") 
          { 
              $this->sld_bas_cesa[$this->nm_grid_colunas] = "" ;  
          } 
          else    
          { 
              nmgp_Form_Num_Val($this->sld_bas_cesa[$this->nm_grid_colunas], $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "2", "S", "2", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
          } 
          $this->sld_bas_cesa[$this->nm_grid_colunas] = $this->SC_conv_utf8($this->sld_bas_cesa[$this->nm_grid_colunas]);
          $this->sld_base_vaca[$this->nm_grid_colunas] = sc_strip_script($this->sld_base_vaca[$this->nm_grid_colunas]);
          if ($this->sld_base_vaca[$this->nm_grid_colunas] === "") 
          { 
              $this->sld_base_vaca[$this->nm_grid_colunas] = "" ;  
          } 
          else    
          { 
              nmgp_Form_Num_Val($this->sld_base_vaca[$this->nm_grid_colunas], $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "2", "S", "2", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
          } 
          $this->sld_base_vaca[$this->nm_grid_colunas] = $this->SC_conv_utf8($this->sld_base_vaca[$this->nm_grid_colunas]);
          $this->cant_vacas[$this->nm_grid_colunas] = sc_strip_script($this->cant_vacas[$this->nm_grid_colunas]);
          if ($this->cant_vacas[$this->nm_grid_colunas] === "") 
          { 
              $this->cant_vacas[$this->nm_grid_colunas] = "" ;  
          } 
          else    
          { 
              nmgp_Form_Num_Val($this->cant_vacas[$this->nm_grid_colunas], $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "2", "S", "2", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
          } 
          $this->cant_vacas[$this->nm_grid_colunas] = $this->SC_conv_utf8($this->cant_vacas[$this->nm_grid_colunas]);
          $this->cant_prima[$this->nm_grid_colunas] = sc_strip_script($this->cant_prima[$this->nm_grid_colunas]);
          if ($this->cant_prima[$this->nm_grid_colunas] === "") 
          { 
              $this->cant_prima[$this->nm_grid_colunas] = "" ;  
          } 
          else    
          { 
              nmgp_Form_Num_Val($this->cant_prima[$this->nm_grid_colunas], $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "2", "S", "2", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
          } 
          $this->cant_prima[$this->nm_grid_colunas] = $this->SC_conv_utf8($this->cant_prima[$this->nm_grid_colunas]);
          $this->sld_base_prima[$this->nm_grid_colunas] = sc_strip_script($this->sld_base_prima[$this->nm_grid_colunas]);
          if ($this->sld_base_prima[$this->nm_grid_colunas] === "") 
          { 
              $this->sld_base_prima[$this->nm_grid_colunas] = "" ;  
          } 
          else    
          { 
              nmgp_Form_Num_Val($this->sld_base_prima[$this->nm_grid_colunas], $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "2", "S", "2", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
          } 
          $this->sld_base_prima[$this->nm_grid_colunas] = $this->SC_conv_utf8($this->sld_base_prima[$this->nm_grid_colunas]);
          $this->tipo_contrato[$this->nm_grid_colunas] = sc_strip_script($this->tipo_contrato[$this->nm_grid_colunas]);
          if ($this->tipo_contrato[$this->nm_grid_colunas] === "") 
          { 
              $this->tipo_contrato[$this->nm_grid_colunas] = "" ;  
          } 
          else    
          { 
              nmgp_Form_Num_Val($this->tipo_contrato[$this->nm_grid_colunas], $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
          } 
          $this->tipo_contrato[$this->nm_grid_colunas] = $this->SC_conv_utf8($this->tipo_contrato[$this->nm_grid_colunas]);
          $this->causa[$this->nm_grid_colunas] = sc_strip_script($this->causa[$this->nm_grid_colunas]);
          if ($this->causa[$this->nm_grid_colunas] === "") 
          { 
              $this->causa[$this->nm_grid_colunas] = "" ;  
          } 
          else    
          { 
              nmgp_Form_Num_Val($this->causa[$this->nm_grid_colunas], $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
          } 
          $this->causa[$this->nm_grid_colunas] = $this->SC_conv_utf8($this->causa[$this->nm_grid_colunas]);
          $this->observ[$this->nm_grid_colunas] = sc_strip_script($this->observ[$this->nm_grid_colunas]);
          if ($this->observ[$this->nm_grid_colunas] === "") 
          { 
              $this->observ[$this->nm_grid_colunas] = "" ;  
          } 
          if ($this->observ[$this->nm_grid_colunas] !== "") 
          { 
              $this->observ[$this->nm_grid_colunas] = sc_strtoupper($this->observ[$this->nm_grid_colunas]); 
          } 
          if ($this->observ[$this->nm_grid_colunas] !== "")
          { 
              $this->observ[$this->nm_grid_colunas] = nl2br($this->observ[$this->nm_grid_colunas]) ; 
              $temp = explode("<br />", $this->observ[$this->nm_grid_colunas]); 
              if (!isset($temp[1])) 
              { 
                  $temp = explode("<br>", $this->observ[$this->nm_grid_colunas]); 
              } 
              $this->observ[$this->nm_grid_colunas] = "" ; 
              $ind_x = 0 ; 
              while (isset($temp[$ind_x])) 
              { 
                 if (!empty($this->observ[$this->nm_grid_colunas])) 
                 { 
                     $this->observ[$this->nm_grid_colunas] .= "<br>"; 
                 } 
                 if (strlen($temp[$ind_x]) > 90) 
                 { 
                     $this->observ[$this->nm_grid_colunas] .= wordwrap($temp[$ind_x], 90, "<br>", true); 
                 } 
                 else 
                 { 
                     $this->observ[$this->nm_grid_colunas] .= $temp[$ind_x]; 
                 } 
                 $ind_x++; 
              }  
          }  
          $this->observ[$this->nm_grid_colunas] = $this->SC_conv_utf8($this->observ[$this->nm_grid_colunas]);
          $this->fecha_proc[$this->nm_grid_colunas] = sc_strip_script($this->fecha_proc[$this->nm_grid_colunas]);
          if ($this->fecha_proc[$this->nm_grid_colunas] === "") 
          { 
              $this->fecha_proc[$this->nm_grid_colunas] = "" ;  
          } 
          else    
          { 
               $fecha_proc_x =  $this->fecha_proc[$this->nm_grid_colunas];
               nm_conv_limpa_dado($fecha_proc_x, "YYYY-MM-DD");
               if (is_numeric($fecha_proc_x) && strlen($fecha_proc_x) > 0) 
               { 
                   $this->nm_data->SetaData($this->fecha_proc[$this->nm_grid_colunas], "YYYY-MM-DD");
                   $this->fecha_proc[$this->nm_grid_colunas] = html_entity_decode($this->nm_data->FormataSaida($this->nm_data->FormatRegion("DT", "ddmmaaaa")), ENT_COMPAT, $_SESSION['scriptcase']['charset']);
               } 
          } 
          $this->fecha_proc[$this->nm_grid_colunas] = $this->SC_conv_utf8($this->fecha_proc[$this->nm_grid_colunas]);
          $this->documento[$this->nm_grid_colunas] = sc_strip_script($this->documento[$this->nm_grid_colunas]);
          if ($this->documento[$this->nm_grid_colunas] === "") 
          { 
              $this->documento[$this->nm_grid_colunas] = "" ;  
          } 
          $this->documento[$this->nm_grid_colunas] = $this->SC_conv_utf8($this->documento[$this->nm_grid_colunas]);
          $this->causa_ret[$this->nm_grid_colunas] = sc_strip_script($this->causa_ret[$this->nm_grid_colunas]);
          if ($this->causa_ret[$this->nm_grid_colunas] === "") 
          { 
              $this->causa_ret[$this->nm_grid_colunas] = "" ;  
          } 
          $this->causa_ret[$this->nm_grid_colunas] = $this->SC_conv_utf8($this->causa_ret[$this->nm_grid_colunas]);
          $this->tiempo_contrato[$this->nm_grid_colunas] = sc_strip_script($this->tiempo_contrato[$this->nm_grid_colunas]);
          if ($this->tiempo_contrato[$this->nm_grid_colunas] === "") 
          { 
              $this->tiempo_contrato[$this->nm_grid_colunas] = "" ;  
          } 
          else    
          { 
              nmgp_Form_Num_Val($this->tiempo_contrato[$this->nm_grid_colunas], $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
          } 
          $this->tiempo_contrato[$this->nm_grid_colunas] = $this->SC_conv_utf8($this->tiempo_contrato[$this->nm_grid_colunas]);
          $this->cesa_x_pagar[$this->nm_grid_colunas] = sc_strip_script($this->cesa_x_pagar[$this->nm_grid_colunas]);
          if ($this->cesa_x_pagar[$this->nm_grid_colunas] === "") 
          { 
              $this->cesa_x_pagar[$this->nm_grid_colunas] = "" ;  
          } 
          else    
          { 
              nmgp_Form_Num_Val($this->cesa_x_pagar[$this->nm_grid_colunas], $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
          } 
          $this->cesa_x_pagar[$this->nm_grid_colunas] = $this->SC_conv_utf8($this->cesa_x_pagar[$this->nm_grid_colunas]);
          if ($this->cabecera[$this->nm_grid_colunas] === "") 
          { 
              $this->cabecera[$this->nm_grid_colunas] = "" ;  
          } 
          $this->cabecera[$this->nm_grid_colunas] = $this->SC_conv_utf8($this->cabecera[$this->nm_grid_colunas]);
          if ($this->cabecera1[$this->nm_grid_colunas] === "") 
          { 
              $this->cabecera1[$this->nm_grid_colunas] = "" ;  
          } 
          $this->cabecera1[$this->nm_grid_colunas] = $this->SC_conv_utf8($this->cabecera1[$this->nm_grid_colunas]);
          if ($this->cant[$this->nm_grid_colunas] === "") 
          { 
              $this->cant[$this->nm_grid_colunas] = "" ;  
          } 
          $this->cant[$this->nm_grid_colunas] = $this->SC_conv_utf8($this->cant[$this->nm_grid_colunas]);
          if ($this->cargo1[$this->nm_grid_colunas] === "") 
          { 
              $this->cargo1[$this->nm_grid_colunas] = "" ;  
          } 
          $this->cargo1[$this->nm_grid_colunas] = $this->SC_conv_utf8($this->cargo1[$this->nm_grid_colunas]);
          if ($this->causa_ter[$this->nm_grid_colunas] === "") 
          { 
              $this->causa_ter[$this->nm_grid_colunas] = "" ;  
          } 
          $this->causa_ter[$this->nm_grid_colunas] = $this->SC_conv_utf8($this->causa_ter[$this->nm_grid_colunas]);
          if ($this->ced[$this->nm_grid_colunas] === "") 
          { 
              $this->ced[$this->nm_grid_colunas] = "" ;  
          } 
          $this->ced[$this->nm_grid_colunas] = $this->SC_conv_utf8($this->ced[$this->nm_grid_colunas]);
          if ($this->deduc[$this->nm_grid_colunas] === "") 
          { 
              $this->deduc[$this->nm_grid_colunas] = "" ;  
          } 
          $this->deduc[$this->nm_grid_colunas] = $this->SC_conv_utf8($this->deduc[$this->nm_grid_colunas]);
          if ($this->deducido[$this->nm_grid_colunas] === "") 
          { 
              $this->deducido[$this->nm_grid_colunas] = "" ;  
          } 
          else    
          { 
              nmgp_Form_Num_Val($this->deducido[$this->nm_grid_colunas], $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "2", "S", "1", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
          } 
          $this->deducido[$this->nm_grid_colunas] = $this->SC_conv_utf8($this->deducido[$this->nm_grid_colunas]);
          if ($this->deven[$this->nm_grid_colunas] === "") 
          { 
              $this->deven[$this->nm_grid_colunas] = "" ;  
          } 
          $this->deven[$this->nm_grid_colunas] = $this->SC_conv_utf8($this->deven[$this->nm_grid_colunas]);
          if ($this->devengado[$this->nm_grid_colunas] === "") 
          { 
              $this->devengado[$this->nm_grid_colunas] = "" ;  
          } 
          else    
          { 
              nmgp_Form_Num_Val($this->devengado[$this->nm_grid_colunas], $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "2", "S", "1", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
          } 
          $this->devengado[$this->nm_grid_colunas] = $this->SC_conv_utf8($this->devengado[$this->nm_grid_colunas]);
          if ($this->dias_liq[$this->nm_grid_colunas] === "") 
          { 
              $this->dias_liq[$this->nm_grid_colunas] = "" ;  
          } 
          $this->dias_liq[$this->nm_grid_colunas] = $this->SC_conv_utf8($this->dias_liq[$this->nm_grid_colunas]);
          if ($this->fec_ing[$this->nm_grid_colunas] === "") 
          { 
              $this->fec_ing[$this->nm_grid_colunas] = "" ;  
          } 
          $this->fec_ing[$this->nm_grid_colunas] = $this->SC_conv_utf8($this->fec_ing[$this->nm_grid_colunas]);
          if ($this->fec_ini[$this->nm_grid_colunas] === "") 
          { 
              $this->fec_ini[$this->nm_grid_colunas] = "" ;  
          } 
          $this->fec_ini[$this->nm_grid_colunas] = $this->SC_conv_utf8($this->fec_ini[$this->nm_grid_colunas]);
          if ($this->fec_ret[$this->nm_grid_colunas] === "") 
          { 
              $this->fec_ret[$this->nm_grid_colunas] = "" ;  
          } 
          $this->fec_ret[$this->nm_grid_colunas] = $this->SC_conv_utf8($this->fec_ret[$this->nm_grid_colunas]);
          if ($this->neto[$this->nm_grid_colunas] === "") 
          { 
              $this->neto[$this->nm_grid_colunas] = "" ;  
          } 
          $this->neto[$this->nm_grid_colunas] = $this->SC_conv_utf8($this->neto[$this->nm_grid_colunas]);
          if ($this->neto_pag[$this->nm_grid_colunas] === "") 
          { 
              $this->neto_pag[$this->nm_grid_colunas] = "" ;  
          } 
          else    
          { 
              nmgp_Form_Num_Val($this->neto_pag[$this->nm_grid_colunas], $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "2", "S", "1", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
          } 
          $this->neto_pag[$this->nm_grid_colunas] = $this->SC_conv_utf8($this->neto_pag[$this->nm_grid_colunas]);
          if ($this->nom[$this->nm_grid_colunas] === "") 
          { 
              $this->nom[$this->nm_grid_colunas] = "" ;  
          } 
          $this->nom[$this->nm_grid_colunas] = $this->SC_conv_utf8($this->nom[$this->nm_grid_colunas]);
          if ($this->nom_concep[$this->nm_grid_colunas] === "") 
          { 
              $this->nom_concep[$this->nm_grid_colunas] = "" ;  
          } 
          $this->nom_concep[$this->nm_grid_colunas] = $this->SC_conv_utf8($this->nom_concep[$this->nm_grid_colunas]);
          if ($this->nov_cesa[$this->nm_grid_colunas] === "") 
          { 
              $this->nov_cesa[$this->nm_grid_colunas] = "" ;  
          } 
          $this->nov_cesa[$this->nm_grid_colunas] = $this->SC_conv_utf8($this->nov_cesa[$this->nm_grid_colunas]);
          if ($this->nov_indem[$this->nm_grid_colunas] === "") 
          { 
              $this->nov_indem[$this->nm_grid_colunas] = "" ;  
          } 
          $this->nov_indem[$this->nm_grid_colunas] = $this->SC_conv_utf8($this->nov_indem[$this->nm_grid_colunas]);
          if ($this->nov_intecesa[$this->nm_grid_colunas] === "") 
          { 
              $this->nov_intecesa[$this->nm_grid_colunas] = "" ;  
          } 
          $this->nov_intecesa[$this->nm_grid_colunas] = $this->SC_conv_utf8($this->nov_intecesa[$this->nm_grid_colunas]);
          if ($this->nov_prima[$this->nm_grid_colunas] === "") 
          { 
              $this->nov_prima[$this->nm_grid_colunas] = "" ;  
          } 
          $this->nov_prima[$this->nm_grid_colunas] = $this->SC_conv_utf8($this->nov_prima[$this->nm_grid_colunas]);
          if ($this->nov_vaca[$this->nm_grid_colunas] === "") 
          { 
              $this->nov_vaca[$this->nm_grid_colunas] = "" ;  
          } 
          $this->nov_vaca[$this->nm_grid_colunas] = $this->SC_conv_utf8($this->nov_vaca[$this->nm_grid_colunas]);
          if ($this->pie_cedula[$this->nm_grid_colunas] === "") 
          { 
              $this->pie_cedula[$this->nm_grid_colunas] = "" ;  
          } 
          $this->pie_cedula[$this->nm_grid_colunas] = $this->SC_conv_utf8($this->pie_cedula[$this->nm_grid_colunas]);
          if ($this->pie_nombre[$this->nm_grid_colunas] === "") 
          { 
              $this->pie_nombre[$this->nm_grid_colunas] = "" ;  
          } 
          $this->pie_nombre[$this->nm_grid_colunas] = $this->SC_conv_utf8($this->pie_nombre[$this->nm_grid_colunas]);
          if ($this->pie_txt[$this->nm_grid_colunas] === "") 
          { 
              $this->pie_txt[$this->nm_grid_colunas] = "" ;  
          } 
          $this->pie_txt[$this->nm_grid_colunas] = $this->SC_conv_utf8($this->pie_txt[$this->nm_grid_colunas]);
          if ($this->sede[$this->nm_grid_colunas] === "") 
          { 
              $this->sede[$this->nm_grid_colunas] = "" ;  
          } 
          $this->sede[$this->nm_grid_colunas] = $this->SC_conv_utf8($this->sede[$this->nm_grid_colunas]);
          if ($this->sede_subcentro[$this->nm_grid_colunas] === "") 
          { 
              $this->sede_subcentro[$this->nm_grid_colunas] = "" ;  
          } 
          $this->sede_subcentro[$this->nm_grid_colunas] = $this->SC_conv_utf8($this->sede_subcentro[$this->nm_grid_colunas]);
          if ($this->separador[$this->nm_grid_colunas] === "") 
          { 
              $this->separador[$this->nm_grid_colunas] = "" ;  
          } 
          $this->separador[$this->nm_grid_colunas] = $this->SC_conv_utf8($this->separador[$this->nm_grid_colunas]);
          if ($this->separador1[$this->nm_grid_colunas] === "") 
          { 
              $this->separador1[$this->nm_grid_colunas] = "" ;  
          } 
          $this->separador1[$this->nm_grid_colunas] = $this->SC_conv_utf8($this->separador1[$this->nm_grid_colunas]);
          if ($this->sld_bce[$this->nm_grid_colunas] === "") 
          { 
              $this->sld_bce[$this->nm_grid_colunas] = "" ;  
          } 
          $this->sld_bce[$this->nm_grid_colunas] = $this->SC_conv_utf8($this->sld_bce[$this->nm_grid_colunas]);
          if ($this->sld_bpr[$this->nm_grid_colunas] === "") 
          { 
              $this->sld_bpr[$this->nm_grid_colunas] = "" ;  
          } 
          $this->sld_bpr[$this->nm_grid_colunas] = $this->SC_conv_utf8($this->sld_bpr[$this->nm_grid_colunas]);
          if ($this->sld_bva[$this->nm_grid_colunas] === "") 
          { 
              $this->sld_bva[$this->nm_grid_colunas] = "" ;  
          } 
          $this->sld_bva[$this->nm_grid_colunas] = $this->SC_conv_utf8($this->sld_bva[$this->nm_grid_colunas]);
          if ($this->sld_pro[$this->nm_grid_colunas] === "") 
          { 
              $this->sld_pro[$this->nm_grid_colunas] = "" ;  
          } 
          $this->sld_pro[$this->nm_grid_colunas] = $this->SC_conv_utf8($this->sld_pro[$this->nm_grid_colunas]);
          if ($this->tot[$this->nm_grid_colunas] === "") 
          { 
              $this->tot[$this->nm_grid_colunas] = "" ;  
          } 
          $this->tot[$this->nm_grid_colunas] = $this->SC_conv_utf8($this->tot[$this->nm_grid_colunas]);
          foreach ($this->nomina_bandera[$this->nm_grid_colunas] as $NM_ind => $Dados) 
          {
          if ($this->nomina_bandera[$this->nm_grid_colunas][$NM_ind] === "") 
          { 
              $this->nomina_bandera[$this->nm_grid_colunas][$NM_ind] = "" ;  
          } 
          else    
          { 
              nmgp_Form_Num_Val($this->nomina_bandera[$this->nm_grid_colunas][$NM_ind], $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "2", "S", "2", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
          } 
              $this->nomina_bandera[$this->nm_grid_colunas][$NM_ind] = $this->SC_conv_utf8($this->nomina_bandera[$this->nm_grid_colunas][$NM_ind]);
          }
          foreach ($this->nomina_base_gravable[$this->nm_grid_colunas] as $NM_ind => $Dados) 
          {
          if ($this->nomina_base_gravable[$this->nm_grid_colunas][$NM_ind] === "") 
          { 
              $this->nomina_base_gravable[$this->nm_grid_colunas][$NM_ind] = "" ;  
          } 
          else    
          { 
              nmgp_Form_Num_Val($this->nomina_base_gravable[$this->nm_grid_colunas][$NM_ind], $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "2", "S", "2", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
          } 
              $this->nomina_base_gravable[$this->nm_grid_colunas][$NM_ind] = $this->SC_conv_utf8($this->nomina_base_gravable[$this->nm_grid_colunas][$NM_ind]);
          }
          foreach ($this->nomina_cant_dias[$this->nm_grid_colunas] as $NM_ind => $Dados) 
          {
          if ($this->nomina_cant_dias[$this->nm_grid_colunas][$NM_ind] === "") 
          { 
              $this->nomina_cant_dias[$this->nm_grid_colunas][$NM_ind] = "" ;  
          } 
          else    
          { 
              nmgp_Form_Num_Val($this->nomina_cant_dias[$this->nm_grid_colunas][$NM_ind], $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
          } 
              $this->nomina_cant_dias[$this->nm_grid_colunas][$NM_ind] = $this->SC_conv_utf8($this->nomina_cant_dias[$this->nm_grid_colunas][$NM_ind]);
          }
          foreach ($this->nomina_cant_dias_pend[$this->nm_grid_colunas] as $NM_ind => $Dados) 
          {
          if ($this->nomina_cant_dias_pend[$this->nm_grid_colunas][$NM_ind] === "") 
          { 
              $this->nomina_cant_dias_pend[$this->nm_grid_colunas][$NM_ind] = "" ;  
          } 
          else    
          { 
              nmgp_Form_Num_Val($this->nomina_cant_dias_pend[$this->nm_grid_colunas][$NM_ind], $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
          } 
              $this->nomina_cant_dias_pend[$this->nm_grid_colunas][$NM_ind] = $this->SC_conv_utf8($this->nomina_cant_dias_pend[$this->nm_grid_colunas][$NM_ind]);
          }
          foreach ($this->nomina_cant_horas[$this->nm_grid_colunas] as $NM_ind => $Dados) 
          {
          if ($this->nomina_cant_horas[$this->nm_grid_colunas][$NM_ind] === "") 
          { 
              $this->nomina_cant_horas[$this->nm_grid_colunas][$NM_ind] = "" ;  
          } 
          else    
          { 
              nmgp_Form_Num_Val($this->nomina_cant_horas[$this->nm_grid_colunas][$NM_ind], $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
          } 
              $this->nomina_cant_horas[$this->nm_grid_colunas][$NM_ind] = $this->SC_conv_utf8($this->nomina_cant_horas[$this->nm_grid_colunas][$NM_ind]);
          }
          foreach ($this->nomina_const_sal[$this->nm_grid_colunas] as $NM_ind => $Dados) 
          {
          if ($this->nomina_const_sal[$this->nm_grid_colunas][$NM_ind] === "") 
          { 
              $this->nomina_const_sal[$this->nm_grid_colunas][$NM_ind] = "" ;  
          } 
          else    
          { 
              nmgp_Form_Num_Val($this->nomina_const_sal[$this->nm_grid_colunas][$NM_ind], $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
          } 
              $this->nomina_const_sal[$this->nm_grid_colunas][$NM_ind] = $this->SC_conv_utf8($this->nomina_const_sal[$this->nm_grid_colunas][$NM_ind]);
          }
          foreach ($this->nomina_id[$this->nm_grid_colunas] as $NM_ind => $Dados) 
          {
          if ($this->nomina_id[$this->nm_grid_colunas][$NM_ind] === "") 
          { 
              $this->nomina_id[$this->nm_grid_colunas][$NM_ind] = "" ;  
          } 
          else    
          { 
              nmgp_Form_Num_Val($this->nomina_id[$this->nm_grid_colunas][$NM_ind], $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
          } 
              $this->nomina_id[$this->nm_grid_colunas][$NM_ind] = $this->SC_conv_utf8($this->nomina_id[$this->nm_grid_colunas][$NM_ind]);
          }
          foreach ($this->nomina_id_novedad[$this->nm_grid_colunas] as $NM_ind => $Dados) 
          {
          if ($this->nomina_id_novedad[$this->nm_grid_colunas][$NM_ind] === "") 
          { 
              $this->nomina_id_novedad[$this->nm_grid_colunas][$NM_ind] = "" ;  
          } 
          else    
          { 
              nmgp_Form_Num_Val($this->nomina_id_novedad[$this->nm_grid_colunas][$NM_ind], $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
          } 
              $this->nomina_id_novedad[$this->nm_grid_colunas][$NM_ind] = $this->SC_conv_utf8($this->nomina_id_novedad[$this->nm_grid_colunas][$NM_ind]);
          }
          foreach ($this->nomina_id_novnom[$this->nm_grid_colunas] as $NM_ind => $Dados) 
          {
          if ($this->nomina_id_novnom[$this->nm_grid_colunas][$NM_ind] === "") 
          { 
              $this->nomina_id_novnom[$this->nm_grid_colunas][$NM_ind] = "" ;  
          } 
          else    
          { 
              nmgp_Form_Num_Val($this->nomina_id_novnom[$this->nm_grid_colunas][$NM_ind], $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
          } 
              $this->nomina_id_novnom[$this->nm_grid_colunas][$NM_ind] = $this->SC_conv_utf8($this->nomina_id_novnom[$this->nm_grid_colunas][$NM_ind]);
          }
          foreach ($this->nomina_idmaestro[$this->nm_grid_colunas] as $NM_ind => $Dados) 
          {
          if ($this->nomina_idmaestro[$this->nm_grid_colunas][$NM_ind] === "") 
          { 
              $this->nomina_idmaestro[$this->nm_grid_colunas][$NM_ind] = "" ;  
          } 
          else    
          { 
              nmgp_Form_Num_Val($this->nomina_idmaestro[$this->nm_grid_colunas][$NM_ind], $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
          } 
              $this->nomina_idmaestro[$this->nm_grid_colunas][$NM_ind] = $this->SC_conv_utf8($this->nomina_idmaestro[$this->nm_grid_colunas][$NM_ind]);
          }
          foreach ($this->nomina_valor[$this->nm_grid_colunas] as $NM_ind => $Dados) 
          {
          if ($this->nomina_valor[$this->nm_grid_colunas][$NM_ind] === "") 
          { 
              $this->nomina_valor[$this->nm_grid_colunas][$NM_ind] = "" ;  
          } 
          else    
          { 
              nmgp_Form_Num_Val($this->nomina_valor[$this->nm_grid_colunas][$NM_ind], $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "2", "S", "2", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
          } 
              $this->nomina_valor[$this->nm_grid_colunas][$NM_ind] = $this->SC_conv_utf8($this->nomina_valor[$this->nm_grid_colunas][$NM_ind]);
          }
            $cell_empleado = array('posx' => '100', 'posy' => '16', 'data' => $this->empleado[$this->nm_grid_colunas], 'width'      => '0', 'align'      => 'L', 'font_type'  => $this->default_font, 'font_size'  => '10', 'color_r'    => '0', 'color_g'    => '0', 'color_b'    => '0', 'font_style' => $this->default_style);
            $cell_28 = array('posx' => '100', 'posy' => '22', 'data' => $this->iden[$this->nm_grid_colunas], 'width'      => '0', 'align'      => 'L', 'font_type'  => $this->default_font, 'font_size'  => '10', 'color_r'    => '0', 'color_g'    => '0', 'color_b'    => '0', 'font_style' => $this->default_style);
            $cell_29 = array('posx' => '100', 'posy' => '58', 'data' => $this->carg[$this->nm_grid_colunas], 'width'      => '0', 'align'      => 'L', 'font_type'  => $this->default_font, 'font_size'  => '10', 'color_r'    => '0', 'color_g'    => '0', 'color_b'    => '0', 'font_style' => $this->default_style);
            $cell_fecha_ingreso = array('posx' => '100', 'posy' => '28', 'data' => $this->fecha_ingreso[$this->nm_grid_colunas], 'width'      => '0', 'align'      => 'L', 'font_type'  => $this->default_font, 'font_size'  => '10', 'color_r'    => '0', 'color_g'    => '0', 'color_b'    => '0', 'font_style' => $this->default_style);
            $cell_fecha_terminacion = array('posx' => '100', 'posy' => '34', 'data' => $this->fecha_terminacion[$this->nm_grid_colunas], 'width'      => '0', 'align'      => 'L', 'font_type'  => $this->default_font, 'font_size'  => '10', 'color_r'    => '0', 'color_g'    => '0', 'color_b'    => '0', 'font_style' => $this->default_style);
            $cell_vacaciones = array('posx' => '95', 'posy' => '110', 'data' => $this->vacaciones[$this->nm_grid_colunas], 'width'      => '25', 'align'      => 'R', 'font_type'  => $this->default_font, 'font_size'  => '10', 'color_r'    => '0', 'color_g'    => '0', 'color_b'    => '0', 'font_style' => $this->default_style);
            $cell_prima = array('posx' => '95', 'posy' => '105', 'data' => $this->prima[$this->nm_grid_colunas], 'width'      => '25', 'align'      => 'R', 'font_type'  => $this->default_font, 'font_size'  => '10', 'color_r'    => '0', 'color_g'    => '0', 'color_b'    => '0', 'font_style' => $this->default_style);
            $cell_cesantias = array('posx' => '95', 'posy' => '115', 'data' => $this->cesantias[$this->nm_grid_colunas], 'width'      => '25', 'align'      => 'R', 'font_type'  => $this->default_font, 'font_size'  => '10', 'color_r'    => '0', 'color_g'    => '0', 'color_b'    => '0', 'font_style' => $this->default_style);
            $cell_intereses_cesantias = array('posx' => '95', 'posy' => '120', 'data' => $this->intereses_cesantias[$this->nm_grid_colunas], 'width'      => '25', 'align'      => 'R', 'font_type'  => $this->default_font, 'font_size'  => '10', 'color_r'    => '0', 'color_g'    => '0', 'color_b'    => '0', 'font_style' => $this->default_style);
            $cell_indemnizacion = array('posx' => '95', 'posy' => '125', 'data' => $this->indemnizacion[$this->nm_grid_colunas], 'width'      => '25', 'align'      => 'R', 'font_type'  => $this->default_font, 'font_size'  => '10', 'color_r'    => '0', 'color_g'    => '0', 'color_b'    => '0', 'font_style' => $this->default_style);
            $cell_tot_tiempo_laborado = array('posx' => '100', 'posy' => '52', 'data' => $this->tiempo_contrato[$this->nm_grid_colunas], 'width'      => '0', 'align'      => 'L', 'font_type'  => $this->default_font, 'font_size'  => '10', 'color_r'    => '0', 'color_g'    => '0', 'color_b'    => '0', 'font_style' => $this->default_style);
            $cell_sueldo_promedio = array('posx' => '70', 'posy' => '80', 'data' => $this->sueldo_promedio[$this->nm_grid_colunas], 'width'      => '0', 'align'      => 'L', 'font_type'  => $this->default_font, 'font_size'  => '10', 'color_r'    => '0', 'color_g'    => '0', 'color_b'    => '0', 'font_style' => $this->default_style);
            $cell_sld_bas_cesa = array('posx' => '70', 'posy' => '86', 'data' => $this->sld_bas_cesa[$this->nm_grid_colunas], 'width'      => '0', 'align'      => 'L', 'font_type'  => $this->default_font, 'font_size'  => '10', 'color_r'    => '0', 'color_g'    => '0', 'color_b'    => '0', 'font_style' => $this->default_style);
            $cell_sld_base_vaca = array('posx' => '165', 'posy' => '80', 'data' => $this->sld_base_vaca[$this->nm_grid_colunas], 'width'      => '0', 'align'      => 'L', 'font_type'  => $this->default_font, 'font_size'  => '10', 'color_r'    => '0', 'color_g'    => '0', 'color_b'    => '0', 'font_style' => $this->default_style);
            $cell_cant_vacas = array('posx' => '55', 'posy' => '110', 'data' => $this->cant_vacas[$this->nm_grid_colunas], 'width'      => '20', 'align'      => 'R', 'font_type'  => $this->default_font, 'font_size'  => '10', 'color_r'    => '0', 'color_g'    => '0', 'color_b'    => '0', 'font_style' => $this->default_style);
            $cell_cant_prima = array('posx' => '55', 'posy' => '105', 'data' => $this->cant_prima[$this->nm_grid_colunas], 'width'      => '20', 'align'      => 'R', 'font_type'  => $this->default_font, 'font_size'  => '10', 'color_r'    => '0', 'color_g'    => '0', 'color_b'    => '0', 'font_style' => $this->default_style);
            $cell_sld_base_prima = array('posx' => '165', 'posy' => '86', 'data' => $this->sld_base_prima[$this->nm_grid_colunas], 'width'      => '0', 'align'      => 'L', 'font_type'  => $this->default_font, 'font_size'  => '10', 'color_r'    => '0', 'color_g'    => '0', 'color_b'    => '0', 'font_style' => $this->default_style);
            $cell_observ = array('posx' => '10', 'posy' => '205', 'data' => $this->observ[$this->nm_grid_colunas], 'width'      => '0', 'align'      => 'L', 'font_type'  => $this->default_font, 'font_size'  => '10', 'color_r'    => '0', 'color_g'    => '0', 'color_b'    => '0', 'font_style' => $this->default_style);
            $cell_cabecera = array('posx' => '10', 'posy' => '3', 'data' => $this->cabecera[$this->nm_grid_colunas], 'width'      => '0', 'align'      => 'L', 'font_type'  => $this->default_font, 'font_size'  => '10', 'color_r'    => '0', 'color_g'    => '0', 'color_b'    => '0', 'font_style' => B);
            $cell_nom = array('posx' => '10', 'posy' => '16', 'data' => $this->nom[$this->nm_grid_colunas], 'width'      => '0', 'align'      => 'L', 'font_type'  => $this->default_font, 'font_size'  => '10', 'color_r'    => '0', 'color_g'    => '0', 'color_b'    => '0', 'font_style' => $this->default_style);
            $cell_ced = array('posx' => '10', 'posy' => '22', 'data' => $this->ced[$this->nm_grid_colunas], 'width'      => '0', 'align'      => 'L', 'font_type'  => $this->default_font, 'font_size'  => '10', 'color_r'    => '0', 'color_g'    => '0', 'color_b'    => '0', 'font_style' => $this->default_style);
            $cell_fec_ing = array('posx' => '10', 'posy' => '28', 'data' => $this->fec_ing[$this->nm_grid_colunas], 'width'      => '0', 'align'      => 'L', 'font_type'  => $this->default_font, 'font_size'  => '10', 'color_r'    => '0', 'color_g'    => '0', 'color_b'    => '0', 'font_style' => $this->default_style);
            $cell_fec_ret = array('posx' => '10', 'posy' => '34', 'data' => $this->fec_ret[$this->nm_grid_colunas], 'width'      => '0', 'align'      => 'L', 'font_type'  => $this->default_font, 'font_size'  => '10', 'color_r'    => '0', 'color_g'    => '0', 'color_b'    => '0', 'font_style' => $this->default_style);
            $cell_causa_ter = array('posx' => '10', 'posy' => '40', 'data' => $this->causa_ter[$this->nm_grid_colunas], 'width'      => '0', 'align'      => 'L', 'font_type'  => $this->default_font, 'font_size'  => '10', 'color_r'    => '0', 'color_g'    => '0', 'color_b'    => '0', 'font_style' => $this->default_style);
            $cell_fec_ini = array('posx' => '10', 'posy' => '46', 'data' => $this->fec_ini[$this->nm_grid_colunas], 'width'      => '0', 'align'      => 'L', 'font_type'  => $this->default_font, 'font_size'  => '10', 'color_r'    => '0', 'color_g'    => '0', 'color_b'    => '0', 'font_style' => $this->default_style);
            $cell_dias_liq = array('posx' => '10', 'posy' => '52', 'data' => $this->dias_liq[$this->nm_grid_colunas], 'width'      => '0', 'align'      => 'L', 'font_type'  => $this->default_font, 'font_size'  => '10', 'color_r'    => '0', 'color_g'    => '0', 'color_b'    => '0', 'font_style' => $this->default_style);
            $cell_cargo1 = array('posx' => '10', 'posy' => '58', 'data' => $this->cargo1[$this->nm_grid_colunas], 'width'      => '0', 'align'      => 'L', 'font_type'  => $this->default_font, 'font_size'  => '10', 'color_r'    => '0', 'color_g'    => '0', 'color_b'    => '0', 'font_style' => $this->default_style);
            $cell_sede = array('posx' => '10', 'posy' => '64', 'data' => $this->sede[$this->nm_grid_colunas], 'width'      => '0', 'align'      => 'L', 'font_type'  => $this->default_font, 'font_size'  => '10', 'color_r'    => '0', 'color_g'    => '0', 'color_b'    => '0', 'font_style' => $this->default_style);
            $cell_sld_pro = array('posx' => '10', 'posy' => '80', 'data' => $this->sld_pro[$this->nm_grid_colunas], 'width'      => '0', 'align'      => 'L', 'font_type'  => $this->default_font, 'font_size'  => '10', 'color_r'    => '0', 'color_g'    => '0', 'color_b'    => '0', 'font_style' => $this->default_style);
            $cell_sld_bce = array('posx' => '10', 'posy' => '86', 'data' => $this->sld_bce[$this->nm_grid_colunas], 'width'      => '0', 'align'      => 'L', 'font_type'  => $this->default_font, 'font_size'  => '10', 'color_r'    => '0', 'color_g'    => '0', 'color_b'    => '0', 'font_style' => $this->default_style);
            $cell_sld_bva = array('posx' => '109', 'posy' => '80', 'data' => $this->sld_bva[$this->nm_grid_colunas], 'width'      => '0', 'align'      => 'L', 'font_type'  => $this->default_font, 'font_size'  => '10', 'color_r'    => '0', 'color_g'    => '0', 'color_b'    => '0', 'font_style' => $this->default_style);
            $cell_sld_bpr = array('posx' => '109', 'posy' => '86', 'data' => $this->sld_bpr[$this->nm_grid_colunas], 'width'      => '0', 'align'      => 'L', 'font_type'  => $this->default_font, 'font_size'  => '10', 'color_r'    => '0', 'color_g'    => '0', 'color_b'    => '0', 'font_style' => $this->default_style);
            $cell_separador = array('posx' => '10', 'posy' => '90', 'data' => $this->separador[$this->nm_grid_colunas], 'width'      => '0', 'align'      => 'L', 'font_type'  => $this->default_font, 'font_size'  => '10', 'color_r'    => '0', 'color_g'    => '0', 'color_b'    => '0', 'font_style' => $this->default_style);
            $cell_separador1 = array('posx' => '10', 'posy' => '100', 'data' => $this->separador1[$this->nm_grid_colunas], 'width'      => '0', 'align'      => 'L', 'font_type'  => $this->default_font, 'font_size'  => '10', 'color_r'    => '0', 'color_g'    => '0', 'color_b'    => '0', 'font_style' => $this->default_style);
            $cell_cabecera1 = array('posx' => '10', 'posy' => '7', 'data' => $this->cabecera1[$this->nm_grid_colunas], 'width'      => '0', 'align'      => 'L', 'font_type'  => $this->default_font, 'font_size'  => '10', 'color_r'    => '0', 'color_g'    => '0', 'color_b'    => '0', 'font_style' => $this->default_style);
            $cell_causacion_ret = array('posx' => '100', 'posy' => '40', 'data' => $this->causa_ret[$this->nm_grid_colunas], 'width'      => '0', 'align'      => 'L', 'font_type'  => $this->default_font, 'font_size'  => '10', 'color_r'    => '0', 'color_g'    => '0', 'color_b'    => '0', 'font_style' => $this->default_style);
            $cell_nom_concep = array('posx' => '10', 'posy' => '95', 'data' => $this->nom_concep[$this->nm_grid_colunas], 'width'      => '0', 'align'      => 'L', 'font_type'  => $this->default_font, 'font_size'  => '10', 'color_r'    => '0', 'color_g'    => '0', 'color_b'    => '0', 'font_style' => $this->default_style);
            $cell_cant = array('posx' => '55', 'posy' => '95', 'data' => $this->cant[$this->nm_grid_colunas], 'width'      => '0', 'align'      => 'L', 'font_type'  => $this->default_font, 'font_size'  => '10', 'color_r'    => '0', 'color_g'    => '0', 'color_b'    => '0', 'font_style' => $this->default_style);
            $cell_deven = array('posx' => '95', 'posy' => '95', 'data' => $this->deven[$this->nm_grid_colunas], 'width'      => '0', 'align'      => 'L', 'font_type'  => $this->default_font, 'font_size'  => '10', 'color_r'    => '0', 'color_g'    => '0', 'color_b'    => '0', 'font_style' => $this->default_style);
            $cell_deduc = array('posx' => '135', 'posy' => '95', 'data' => $this->deduc[$this->nm_grid_colunas], 'width'      => '0', 'align'      => 'L', 'font_type'  => $this->default_font, 'font_size'  => '10', 'color_r'    => '0', 'color_g'    => '0', 'color_b'    => '0', 'font_style' => $this->default_style);
            $cell_neto = array('posx' => '175', 'posy' => '95', 'data' => $this->neto[$this->nm_grid_colunas], 'width'      => '0', 'align'      => 'L', 'font_type'  => $this->default_font, 'font_size'  => '10', 'color_r'    => '0', 'color_g'    => '0', 'color_b'    => '0', 'font_style' => $this->default_style);
            $cell_nomina_id_novedad = array('posx' => '10', 'posy' => '130', 'data' => $this->nomina_id_novedad[$this->nm_grid_colunas], 'width'      => '0', 'align'      => 'L', 'font_type'  => $this->default_font, 'font_size'  => '10', 'color_r'    => '0', 'color_g'    => '0', 'color_b'    => '0', 'font_style' => $this->default_style);
            $cell_nomina_valor = array('posx' => '95', 'posy' => '130', 'data' => $this->nomina_valor[$this->nm_grid_colunas], 'width'      => '25', 'align'      => 'R', 'font_type'  => $this->default_font, 'font_size'  => '10', 'color_r'    => '0', 'color_g'    => '0', 'color_b'    => '0', 'font_style' => $this->default_style);
            $cell_nomina_bandera = array('posx' => '135', 'posy' => '130', 'data' => $this->nomina_bandera[$this->nm_grid_colunas], 'width'      => '25', 'align'      => 'R', 'font_type'  => $this->default_font, 'font_size'  => '10', 'color_r'    => '0', 'color_g'    => '0', 'color_b'    => '0', 'font_style' => $this->default_style);
            $cell_nomina_cant_dias = array('posx' => '55', 'posy' => '130', 'data' => $this->nomina_cant_dias[$this->nm_grid_colunas], 'width'      => '20', 'align'      => 'R', 'font_type'  => $this->default_font, 'font_size'  => '10', 'color_r'    => '0', 'color_g'    => '0', 'color_b'    => '0', 'font_style' => $this->default_style);
            $cell_nov_prima = array('posx' => '10', 'posy' => '105', 'data' => $this->nov_prima[$this->nm_grid_colunas], 'width'      => '0', 'align'      => 'L', 'font_type'  => $this->default_font, 'font_size'  => '10', 'color_r'    => '0', 'color_g'    => '0', 'color_b'    => '0', 'font_style' => $this->default_style);
            $cell_nov_vaca = array('posx' => '10', 'posy' => '110', 'data' => $this->nov_vaca[$this->nm_grid_colunas], 'width'      => '0', 'align'      => 'L', 'font_type'  => $this->default_font, 'font_size'  => '10', 'color_r'    => '0', 'color_g'    => '0', 'color_b'    => '0', 'font_style' => $this->default_style);
            $cell_nov_cesa = array('posx' => '10', 'posy' => '115', 'data' => $this->nov_cesa[$this->nm_grid_colunas], 'width'      => '0', 'align'      => 'L', 'font_type'  => $this->default_font, 'font_size'  => '10', 'color_r'    => '0', 'color_g'    => '0', 'color_b'    => '0', 'font_style' => $this->default_style);
            $cell_nov_intecesa = array('posx' => '10', 'posy' => '120', 'data' => $this->nov_intecesa[$this->nm_grid_colunas], 'width'      => '0', 'align'      => 'L', 'font_type'  => $this->default_font, 'font_size'  => '10', 'color_r'    => '0', 'color_g'    => '0', 'color_b'    => '0', 'font_style' => $this->default_style);
            $cell_nov_indem = array('posx' => '10', 'posy' => '125', 'data' => $this->nov_indem[$this->nm_grid_colunas], 'width'      => '0', 'align'      => 'L', 'font_type'  => $this->default_font, 'font_size'  => '10', 'color_r'    => '0', 'color_g'    => '0', 'color_b'    => '0', 'font_style' => $this->default_style);
            $cell_pie_txt = array('posx' => '10', 'posy' => '225', 'data' => $this->pie_txt[$this->nm_grid_colunas], 'width'      => '0', 'align'      => 'L', 'font_type'  => $this->default_font, 'font_size'  => '10', 'color_r'    => '0', 'color_g'    => '0', 'color_b'    => '0', 'font_style' => $this->default_style);
            $cell_pie_nombre = array('posx' => '10', 'posy' => '235', 'data' => $this->pie_nombre[$this->nm_grid_colunas], 'width'      => '0', 'align'      => 'L', 'font_type'  => $this->default_font, 'font_size'  => '10', 'color_r'    => '0', 'color_g'    => '0', 'color_b'    => '0', 'font_style' => $this->default_style);
            $cell_pie_cedula = array('posx' => '10', 'posy' => '240', 'data' => $this->pie_cedula[$this->nm_grid_colunas], 'width'      => '0', 'align'      => 'L', 'font_type'  => $this->default_font, 'font_size'  => '10', 'color_r'    => '0', 'color_g'    => '0', 'color_b'    => '0', 'font_style' => $this->default_style);
            $cell_tot = array('posx' => '10', 'posy' => '200', 'data' => $this->tot[$this->nm_grid_colunas], 'width'      => '0', 'align'      => 'L', 'font_type'  => $this->default_font, 'font_size'  => '10', 'color_r'    => '0', 'color_g'    => '51', 'color_b'    => '255', 'font_style' => B);
            $cell_devengado = array('posx' => '95', 'posy' => '200', 'data' => $this->devengado[$this->nm_grid_colunas], 'width'      => '25', 'align'      => 'R', 'font_type'  => $this->default_font, 'font_size'  => '10', 'color_r'    => '0', 'color_g'    => '51', 'color_b'    => '255', 'font_style' => B);
            $cell_deducido = array('posx' => '135', 'posy' => '200', 'data' => $this->deducido[$this->nm_grid_colunas], 'width'      => '25', 'align'      => 'R', 'font_type'  => $this->default_font, 'font_size'  => '10', 'color_r'    => '0', 'color_g'    => '51', 'color_b'    => '255', 'font_style' => B);
            $cell_neto_pag = array('posx' => '175', 'posy' => '200', 'data' => $this->neto_pag[$this->nm_grid_colunas], 'width'      => '25', 'align'      => 'R', 'font_type'  => $this->default_font, 'font_size'  => '10', 'color_r'    => '0', 'color_g'    => '51', 'color_b'    => '255', 'font_style' => B);
            $cell_sede_subcentro = array('posx' => '100', 'posy' => '64', 'data' => $this->sede_subcentro[$this->nm_grid_colunas], 'width'      => '0', 'align'      => 'L', 'font_type'  => $this->default_font, 'font_size'  => '10', 'color_r'    => '0', 'color_g'    => '0', 'color_b'    => '0', 'font_style' => $this->default_style);


            $this->Pdf->SetFont($cell_empleado['font_type'], $cell_empleado['font_style'], $cell_empleado['font_size']);
            $this->pdf_text_color($cell_empleado['data'], $cell_empleado['color_r'], $cell_empleado['color_g'], $cell_empleado['color_b']);
            if (!empty($cell_empleado['posx']) && !empty($cell_empleado['posy']))
            {
                $this->Pdf->SetXY($cell_empleado['posx'], $cell_empleado['posy']);
            }
            elseif (!empty($cell_empleado['posx']))
            {
                $this->Pdf->SetX($cell_empleado['posx']);
            }
            elseif (!empty($cell_empleado['posy']))
            {
                $this->Pdf->SetY($cell_empleado['posy']);
            }
            $this->Pdf->Cell($cell_empleado['width'], 0, $cell_empleado['data'], 0, 0, $cell_empleado['align']);

            $this->Pdf->SetFont($cell_28['font_type'], $cell_28['font_style'], $cell_28['font_size']);
            $this->pdf_text_color($cell_28['data'], $cell_28['color_r'], $cell_28['color_g'], $cell_28['color_b']);
            if (!empty($cell_28['posx']) && !empty($cell_28['posy']))
            {
                $this->Pdf->SetXY($cell_28['posx'], $cell_28['posy']);
            }
            elseif (!empty($cell_28['posx']))
            {
                $this->Pdf->SetX($cell_28['posx']);
            }
            elseif (!empty($cell_28['posy']))
            {
                $this->Pdf->SetY($cell_28['posy']);
            }
            $this->Pdf->Cell($cell_28['width'], 0, $cell_28['data'], 0, 0, $cell_28['align']);

            $this->Pdf->SetFont($cell_29['font_type'], $cell_29['font_style'], $cell_29['font_size']);
            $this->pdf_text_color($cell_29['data'], $cell_29['color_r'], $cell_29['color_g'], $cell_29['color_b']);
            if (!empty($cell_29['posx']) && !empty($cell_29['posy']))
            {
                $this->Pdf->SetXY($cell_29['posx'], $cell_29['posy']);
            }
            elseif (!empty($cell_29['posx']))
            {
                $this->Pdf->SetX($cell_29['posx']);
            }
            elseif (!empty($cell_29['posy']))
            {
                $this->Pdf->SetY($cell_29['posy']);
            }
            $this->Pdf->Cell($cell_29['width'], 0, $cell_29['data'], 0, 0, $cell_29['align']);

            $this->Pdf->SetFont($cell_fecha_ingreso['font_type'], $cell_fecha_ingreso['font_style'], $cell_fecha_ingreso['font_size']);
            $this->pdf_text_color($cell_fecha_ingreso['data'], $cell_fecha_ingreso['color_r'], $cell_fecha_ingreso['color_g'], $cell_fecha_ingreso['color_b']);
            if (!empty($cell_fecha_ingreso['posx']) && !empty($cell_fecha_ingreso['posy']))
            {
                $this->Pdf->SetXY($cell_fecha_ingreso['posx'], $cell_fecha_ingreso['posy']);
            }
            elseif (!empty($cell_fecha_ingreso['posx']))
            {
                $this->Pdf->SetX($cell_fecha_ingreso['posx']);
            }
            elseif (!empty($cell_fecha_ingreso['posy']))
            {
                $this->Pdf->SetY($cell_fecha_ingreso['posy']);
            }
            $this->Pdf->Cell($cell_fecha_ingreso['width'], 0, $cell_fecha_ingreso['data'], 0, 0, $cell_fecha_ingreso['align']);

            $this->Pdf->SetFont($cell_fecha_terminacion['font_type'], $cell_fecha_terminacion['font_style'], $cell_fecha_terminacion['font_size']);
            $this->pdf_text_color($cell_fecha_terminacion['data'], $cell_fecha_terminacion['color_r'], $cell_fecha_terminacion['color_g'], $cell_fecha_terminacion['color_b']);
            if (!empty($cell_fecha_terminacion['posx']) && !empty($cell_fecha_terminacion['posy']))
            {
                $this->Pdf->SetXY($cell_fecha_terminacion['posx'], $cell_fecha_terminacion['posy']);
            }
            elseif (!empty($cell_fecha_terminacion['posx']))
            {
                $this->Pdf->SetX($cell_fecha_terminacion['posx']);
            }
            elseif (!empty($cell_fecha_terminacion['posy']))
            {
                $this->Pdf->SetY($cell_fecha_terminacion['posy']);
            }
            $this->Pdf->Cell($cell_fecha_terminacion['width'], 0, $cell_fecha_terminacion['data'], 0, 0, $cell_fecha_terminacion['align']);

            $this->Pdf->SetFont($cell_vacaciones['font_type'], $cell_vacaciones['font_style'], $cell_vacaciones['font_size']);
            $this->pdf_text_color($cell_vacaciones['data'], $cell_vacaciones['color_r'], $cell_vacaciones['color_g'], $cell_vacaciones['color_b']);
            if (!empty($cell_vacaciones['posx']) && !empty($cell_vacaciones['posy']))
            {
                $this->Pdf->SetXY($cell_vacaciones['posx'], $cell_vacaciones['posy']);
            }
            elseif (!empty($cell_vacaciones['posx']))
            {
                $this->Pdf->SetX($cell_vacaciones['posx']);
            }
            elseif (!empty($cell_vacaciones['posy']))
            {
                $this->Pdf->SetY($cell_vacaciones['posy']);
            }
            $this->Pdf->Cell($cell_vacaciones['width'], 0, $cell_vacaciones['data'], 0, 0, $cell_vacaciones['align']);

            $this->Pdf->SetFont($cell_prima['font_type'], $cell_prima['font_style'], $cell_prima['font_size']);
            $this->pdf_text_color($cell_prima['data'], $cell_prima['color_r'], $cell_prima['color_g'], $cell_prima['color_b']);
            if (!empty($cell_prima['posx']) && !empty($cell_prima['posy']))
            {
                $this->Pdf->SetXY($cell_prima['posx'], $cell_prima['posy']);
            }
            elseif (!empty($cell_prima['posx']))
            {
                $this->Pdf->SetX($cell_prima['posx']);
            }
            elseif (!empty($cell_prima['posy']))
            {
                $this->Pdf->SetY($cell_prima['posy']);
            }
            $this->Pdf->Cell($cell_prima['width'], 0, $cell_prima['data'], 0, 0, $cell_prima['align']);

            $this->Pdf->SetFont($cell_cesantias['font_type'], $cell_cesantias['font_style'], $cell_cesantias['font_size']);
            $this->pdf_text_color($cell_cesantias['data'], $cell_cesantias['color_r'], $cell_cesantias['color_g'], $cell_cesantias['color_b']);
            if (!empty($cell_cesantias['posx']) && !empty($cell_cesantias['posy']))
            {
                $this->Pdf->SetXY($cell_cesantias['posx'], $cell_cesantias['posy']);
            }
            elseif (!empty($cell_cesantias['posx']))
            {
                $this->Pdf->SetX($cell_cesantias['posx']);
            }
            elseif (!empty($cell_cesantias['posy']))
            {
                $this->Pdf->SetY($cell_cesantias['posy']);
            }
            $this->Pdf->Cell($cell_cesantias['width'], 0, $cell_cesantias['data'], 0, 0, $cell_cesantias['align']);

            $this->Pdf->SetFont($cell_intereses_cesantias['font_type'], $cell_intereses_cesantias['font_style'], $cell_intereses_cesantias['font_size']);
            $this->pdf_text_color($cell_intereses_cesantias['data'], $cell_intereses_cesantias['color_r'], $cell_intereses_cesantias['color_g'], $cell_intereses_cesantias['color_b']);
            if (!empty($cell_intereses_cesantias['posx']) && !empty($cell_intereses_cesantias['posy']))
            {
                $this->Pdf->SetXY($cell_intereses_cesantias['posx'], $cell_intereses_cesantias['posy']);
            }
            elseif (!empty($cell_intereses_cesantias['posx']))
            {
                $this->Pdf->SetX($cell_intereses_cesantias['posx']);
            }
            elseif (!empty($cell_intereses_cesantias['posy']))
            {
                $this->Pdf->SetY($cell_intereses_cesantias['posy']);
            }
            $this->Pdf->Cell($cell_intereses_cesantias['width'], 0, $cell_intereses_cesantias['data'], 0, 0, $cell_intereses_cesantias['align']);

            $this->Pdf->SetFont($cell_indemnizacion['font_type'], $cell_indemnizacion['font_style'], $cell_indemnizacion['font_size']);
            $this->pdf_text_color($cell_indemnizacion['data'], $cell_indemnizacion['color_r'], $cell_indemnizacion['color_g'], $cell_indemnizacion['color_b']);
            if (!empty($cell_indemnizacion['posx']) && !empty($cell_indemnizacion['posy']))
            {
                $this->Pdf->SetXY($cell_indemnizacion['posx'], $cell_indemnizacion['posy']);
            }
            elseif (!empty($cell_indemnizacion['posx']))
            {
                $this->Pdf->SetX($cell_indemnizacion['posx']);
            }
            elseif (!empty($cell_indemnizacion['posy']))
            {
                $this->Pdf->SetY($cell_indemnizacion['posy']);
            }
            $this->Pdf->Cell($cell_indemnizacion['width'], 0, $cell_indemnizacion['data'], 0, 0, $cell_indemnizacion['align']);

            $this->Pdf->SetFont($cell_tot_tiempo_laborado['font_type'], $cell_tot_tiempo_laborado['font_style'], $cell_tot_tiempo_laborado['font_size']);
            $this->pdf_text_color($cell_tot_tiempo_laborado['data'], $cell_tot_tiempo_laborado['color_r'], $cell_tot_tiempo_laborado['color_g'], $cell_tot_tiempo_laborado['color_b']);
            if (!empty($cell_tot_tiempo_laborado['posx']) && !empty($cell_tot_tiempo_laborado['posy']))
            {
                $this->Pdf->SetXY($cell_tot_tiempo_laborado['posx'], $cell_tot_tiempo_laborado['posy']);
            }
            elseif (!empty($cell_tot_tiempo_laborado['posx']))
            {
                $this->Pdf->SetX($cell_tot_tiempo_laborado['posx']);
            }
            elseif (!empty($cell_tot_tiempo_laborado['posy']))
            {
                $this->Pdf->SetY($cell_tot_tiempo_laborado['posy']);
            }
            $this->Pdf->Cell($cell_tot_tiempo_laborado['width'], 0, $cell_tot_tiempo_laborado['data'], 0, 0, $cell_tot_tiempo_laborado['align']);

            $this->Pdf->SetFont($cell_sueldo_promedio['font_type'], $cell_sueldo_promedio['font_style'], $cell_sueldo_promedio['font_size']);
            $this->pdf_text_color($cell_sueldo_promedio['data'], $cell_sueldo_promedio['color_r'], $cell_sueldo_promedio['color_g'], $cell_sueldo_promedio['color_b']);
            if (!empty($cell_sueldo_promedio['posx']) && !empty($cell_sueldo_promedio['posy']))
            {
                $this->Pdf->SetXY($cell_sueldo_promedio['posx'], $cell_sueldo_promedio['posy']);
            }
            elseif (!empty($cell_sueldo_promedio['posx']))
            {
                $this->Pdf->SetX($cell_sueldo_promedio['posx']);
            }
            elseif (!empty($cell_sueldo_promedio['posy']))
            {
                $this->Pdf->SetY($cell_sueldo_promedio['posy']);
            }
            $this->Pdf->Cell($cell_sueldo_promedio['width'], 0, $cell_sueldo_promedio['data'], 0, 0, $cell_sueldo_promedio['align']);

            $this->Pdf->SetFont($cell_sld_bas_cesa['font_type'], $cell_sld_bas_cesa['font_style'], $cell_sld_bas_cesa['font_size']);
            $this->pdf_text_color($cell_sld_bas_cesa['data'], $cell_sld_bas_cesa['color_r'], $cell_sld_bas_cesa['color_g'], $cell_sld_bas_cesa['color_b']);
            if (!empty($cell_sld_bas_cesa['posx']) && !empty($cell_sld_bas_cesa['posy']))
            {
                $this->Pdf->SetXY($cell_sld_bas_cesa['posx'], $cell_sld_bas_cesa['posy']);
            }
            elseif (!empty($cell_sld_bas_cesa['posx']))
            {
                $this->Pdf->SetX($cell_sld_bas_cesa['posx']);
            }
            elseif (!empty($cell_sld_bas_cesa['posy']))
            {
                $this->Pdf->SetY($cell_sld_bas_cesa['posy']);
            }
            $this->Pdf->Cell($cell_sld_bas_cesa['width'], 0, $cell_sld_bas_cesa['data'], 0, 0, $cell_sld_bas_cesa['align']);

            $this->Pdf->SetFont($cell_sld_base_vaca['font_type'], $cell_sld_base_vaca['font_style'], $cell_sld_base_vaca['font_size']);
            $this->pdf_text_color($cell_sld_base_vaca['data'], $cell_sld_base_vaca['color_r'], $cell_sld_base_vaca['color_g'], $cell_sld_base_vaca['color_b']);
            if (!empty($cell_sld_base_vaca['posx']) && !empty($cell_sld_base_vaca['posy']))
            {
                $this->Pdf->SetXY($cell_sld_base_vaca['posx'], $cell_sld_base_vaca['posy']);
            }
            elseif (!empty($cell_sld_base_vaca['posx']))
            {
                $this->Pdf->SetX($cell_sld_base_vaca['posx']);
            }
            elseif (!empty($cell_sld_base_vaca['posy']))
            {
                $this->Pdf->SetY($cell_sld_base_vaca['posy']);
            }
            $this->Pdf->Cell($cell_sld_base_vaca['width'], 0, $cell_sld_base_vaca['data'], 0, 0, $cell_sld_base_vaca['align']);

            $this->Pdf->SetFont($cell_cant_vacas['font_type'], $cell_cant_vacas['font_style'], $cell_cant_vacas['font_size']);
            $this->pdf_text_color($cell_cant_vacas['data'], $cell_cant_vacas['color_r'], $cell_cant_vacas['color_g'], $cell_cant_vacas['color_b']);
            if (!empty($cell_cant_vacas['posx']) && !empty($cell_cant_vacas['posy']))
            {
                $this->Pdf->SetXY($cell_cant_vacas['posx'], $cell_cant_vacas['posy']);
            }
            elseif (!empty($cell_cant_vacas['posx']))
            {
                $this->Pdf->SetX($cell_cant_vacas['posx']);
            }
            elseif (!empty($cell_cant_vacas['posy']))
            {
                $this->Pdf->SetY($cell_cant_vacas['posy']);
            }
            $this->Pdf->Cell($cell_cant_vacas['width'], 0, $cell_cant_vacas['data'], 0, 0, $cell_cant_vacas['align']);

            $this->Pdf->SetFont($cell_cant_prima['font_type'], $cell_cant_prima['font_style'], $cell_cant_prima['font_size']);
            $this->pdf_text_color($cell_cant_prima['data'], $cell_cant_prima['color_r'], $cell_cant_prima['color_g'], $cell_cant_prima['color_b']);
            if (!empty($cell_cant_prima['posx']) && !empty($cell_cant_prima['posy']))
            {
                $this->Pdf->SetXY($cell_cant_prima['posx'], $cell_cant_prima['posy']);
            }
            elseif (!empty($cell_cant_prima['posx']))
            {
                $this->Pdf->SetX($cell_cant_prima['posx']);
            }
            elseif (!empty($cell_cant_prima['posy']))
            {
                $this->Pdf->SetY($cell_cant_prima['posy']);
            }
            $this->Pdf->Cell($cell_cant_prima['width'], 0, $cell_cant_prima['data'], 0, 0, $cell_cant_prima['align']);

            $this->Pdf->SetFont($cell_sld_base_prima['font_type'], $cell_sld_base_prima['font_style'], $cell_sld_base_prima['font_size']);
            $this->pdf_text_color($cell_sld_base_prima['data'], $cell_sld_base_prima['color_r'], $cell_sld_base_prima['color_g'], $cell_sld_base_prima['color_b']);
            if (!empty($cell_sld_base_prima['posx']) && !empty($cell_sld_base_prima['posy']))
            {
                $this->Pdf->SetXY($cell_sld_base_prima['posx'], $cell_sld_base_prima['posy']);
            }
            elseif (!empty($cell_sld_base_prima['posx']))
            {
                $this->Pdf->SetX($cell_sld_base_prima['posx']);
            }
            elseif (!empty($cell_sld_base_prima['posy']))
            {
                $this->Pdf->SetY($cell_sld_base_prima['posy']);
            }
            $this->Pdf->Cell($cell_sld_base_prima['width'], 0, $cell_sld_base_prima['data'], 0, 0, $cell_sld_base_prima['align']);

            $this->Pdf->SetFont($cell_observ['font_type'], $cell_observ['font_style'], $cell_observ['font_size']);
            $this->Pdf->SetTextColor($cell_observ['color_r'], $cell_observ['color_g'], $cell_observ['color_b']);
            if (!empty($cell_observ['posx']) && !empty($cell_observ['posy']))
            {
                $this->Pdf->SetXY($cell_observ['posx'], $cell_observ['posy']);
            }
            elseif (!empty($cell_observ['posx']))
            {
                $this->Pdf->SetX($cell_observ['posx']);
            }
            elseif (!empty($cell_observ['posy']))
            {
                $this->Pdf->SetY($cell_observ['posy']);
            }
            $NM_partes_val = explode("<br>", $cell_observ['data']);
            $PosX = $this->Pdf->GetX();
            $Incre = false;
            foreach ($NM_partes_val as $Lines)
            {
                if ($Incre)
                {
                    $this->Pdf->Ln(3.5277777777778);
                }
                $this->Pdf->SetX($PosX);
                $this->Pdf->Cell($cell_observ['width'], 0, trim($Lines), 0, 0, $cell_observ['align']);
                $Incre = true;
            }

            $this->Pdf->SetFont($cell_cabecera['font_type'], $cell_cabecera['font_style'], $cell_cabecera['font_size']);
            $this->pdf_text_color($cell_cabecera['data'], $cell_cabecera['color_r'], $cell_cabecera['color_g'], $cell_cabecera['color_b']);
            if (!empty($cell_cabecera['posx']) && !empty($cell_cabecera['posy']))
            {
                $this->Pdf->SetXY($cell_cabecera['posx'], $cell_cabecera['posy']);
            }
            elseif (!empty($cell_cabecera['posx']))
            {
                $this->Pdf->SetX($cell_cabecera['posx']);
            }
            elseif (!empty($cell_cabecera['posy']))
            {
                $this->Pdf->SetY($cell_cabecera['posy']);
            }
            $this->Pdf->Cell($cell_cabecera['width'], 0, $cell_cabecera['data'], 0, 0, $cell_cabecera['align']);

            $this->Pdf->SetFont($cell_nom['font_type'], $cell_nom['font_style'], $cell_nom['font_size']);
            $this->pdf_text_color($cell_nom['data'], $cell_nom['color_r'], $cell_nom['color_g'], $cell_nom['color_b']);
            if (!empty($cell_nom['posx']) && !empty($cell_nom['posy']))
            {
                $this->Pdf->SetXY($cell_nom['posx'], $cell_nom['posy']);
            }
            elseif (!empty($cell_nom['posx']))
            {
                $this->Pdf->SetX($cell_nom['posx']);
            }
            elseif (!empty($cell_nom['posy']))
            {
                $this->Pdf->SetY($cell_nom['posy']);
            }
            $this->Pdf->Cell($cell_nom['width'], 0, $cell_nom['data'], 0, 0, $cell_nom['align']);

            $this->Pdf->SetFont($cell_ced['font_type'], $cell_ced['font_style'], $cell_ced['font_size']);
            $this->pdf_text_color($cell_ced['data'], $cell_ced['color_r'], $cell_ced['color_g'], $cell_ced['color_b']);
            if (!empty($cell_ced['posx']) && !empty($cell_ced['posy']))
            {
                $this->Pdf->SetXY($cell_ced['posx'], $cell_ced['posy']);
            }
            elseif (!empty($cell_ced['posx']))
            {
                $this->Pdf->SetX($cell_ced['posx']);
            }
            elseif (!empty($cell_ced['posy']))
            {
                $this->Pdf->SetY($cell_ced['posy']);
            }
            $this->Pdf->Cell($cell_ced['width'], 0, $cell_ced['data'], 0, 0, $cell_ced['align']);

            $this->Pdf->SetFont($cell_fec_ing['font_type'], $cell_fec_ing['font_style'], $cell_fec_ing['font_size']);
            $this->pdf_text_color($cell_fec_ing['data'], $cell_fec_ing['color_r'], $cell_fec_ing['color_g'], $cell_fec_ing['color_b']);
            if (!empty($cell_fec_ing['posx']) && !empty($cell_fec_ing['posy']))
            {
                $this->Pdf->SetXY($cell_fec_ing['posx'], $cell_fec_ing['posy']);
            }
            elseif (!empty($cell_fec_ing['posx']))
            {
                $this->Pdf->SetX($cell_fec_ing['posx']);
            }
            elseif (!empty($cell_fec_ing['posy']))
            {
                $this->Pdf->SetY($cell_fec_ing['posy']);
            }
            $this->Pdf->Cell($cell_fec_ing['width'], 0, $cell_fec_ing['data'], 0, 0, $cell_fec_ing['align']);

            $this->Pdf->SetFont($cell_fec_ret['font_type'], $cell_fec_ret['font_style'], $cell_fec_ret['font_size']);
            $this->pdf_text_color($cell_fec_ret['data'], $cell_fec_ret['color_r'], $cell_fec_ret['color_g'], $cell_fec_ret['color_b']);
            if (!empty($cell_fec_ret['posx']) && !empty($cell_fec_ret['posy']))
            {
                $this->Pdf->SetXY($cell_fec_ret['posx'], $cell_fec_ret['posy']);
            }
            elseif (!empty($cell_fec_ret['posx']))
            {
                $this->Pdf->SetX($cell_fec_ret['posx']);
            }
            elseif (!empty($cell_fec_ret['posy']))
            {
                $this->Pdf->SetY($cell_fec_ret['posy']);
            }
            $this->Pdf->Cell($cell_fec_ret['width'], 0, $cell_fec_ret['data'], 0, 0, $cell_fec_ret['align']);

            $this->Pdf->SetFont($cell_causa_ter['font_type'], $cell_causa_ter['font_style'], $cell_causa_ter['font_size']);
            $this->pdf_text_color($cell_causa_ter['data'], $cell_causa_ter['color_r'], $cell_causa_ter['color_g'], $cell_causa_ter['color_b']);
            if (!empty($cell_causa_ter['posx']) && !empty($cell_causa_ter['posy']))
            {
                $this->Pdf->SetXY($cell_causa_ter['posx'], $cell_causa_ter['posy']);
            }
            elseif (!empty($cell_causa_ter['posx']))
            {
                $this->Pdf->SetX($cell_causa_ter['posx']);
            }
            elseif (!empty($cell_causa_ter['posy']))
            {
                $this->Pdf->SetY($cell_causa_ter['posy']);
            }
            $this->Pdf->Cell($cell_causa_ter['width'], 0, $cell_causa_ter['data'], 0, 0, $cell_causa_ter['align']);

            $this->Pdf->SetFont($cell_fec_ini['font_type'], $cell_fec_ini['font_style'], $cell_fec_ini['font_size']);
            $this->pdf_text_color($cell_fec_ini['data'], $cell_fec_ini['color_r'], $cell_fec_ini['color_g'], $cell_fec_ini['color_b']);
            if (!empty($cell_fec_ini['posx']) && !empty($cell_fec_ini['posy']))
            {
                $this->Pdf->SetXY($cell_fec_ini['posx'], $cell_fec_ini['posy']);
            }
            elseif (!empty($cell_fec_ini['posx']))
            {
                $this->Pdf->SetX($cell_fec_ini['posx']);
            }
            elseif (!empty($cell_fec_ini['posy']))
            {
                $this->Pdf->SetY($cell_fec_ini['posy']);
            }
            $this->Pdf->Cell($cell_fec_ini['width'], 0, $cell_fec_ini['data'], 0, 0, $cell_fec_ini['align']);

            $this->Pdf->SetFont($cell_dias_liq['font_type'], $cell_dias_liq['font_style'], $cell_dias_liq['font_size']);
            $this->pdf_text_color($cell_dias_liq['data'], $cell_dias_liq['color_r'], $cell_dias_liq['color_g'], $cell_dias_liq['color_b']);
            if (!empty($cell_dias_liq['posx']) && !empty($cell_dias_liq['posy']))
            {
                $this->Pdf->SetXY($cell_dias_liq['posx'], $cell_dias_liq['posy']);
            }
            elseif (!empty($cell_dias_liq['posx']))
            {
                $this->Pdf->SetX($cell_dias_liq['posx']);
            }
            elseif (!empty($cell_dias_liq['posy']))
            {
                $this->Pdf->SetY($cell_dias_liq['posy']);
            }
            $this->Pdf->Cell($cell_dias_liq['width'], 0, $cell_dias_liq['data'], 0, 0, $cell_dias_liq['align']);

            $this->Pdf->SetFont($cell_cargo1['font_type'], $cell_cargo1['font_style'], $cell_cargo1['font_size']);
            $this->pdf_text_color($cell_cargo1['data'], $cell_cargo1['color_r'], $cell_cargo1['color_g'], $cell_cargo1['color_b']);
            if (!empty($cell_cargo1['posx']) && !empty($cell_cargo1['posy']))
            {
                $this->Pdf->SetXY($cell_cargo1['posx'], $cell_cargo1['posy']);
            }
            elseif (!empty($cell_cargo1['posx']))
            {
                $this->Pdf->SetX($cell_cargo1['posx']);
            }
            elseif (!empty($cell_cargo1['posy']))
            {
                $this->Pdf->SetY($cell_cargo1['posy']);
            }
            $this->Pdf->Cell($cell_cargo1['width'], 0, $cell_cargo1['data'], 0, 0, $cell_cargo1['align']);

            $this->Pdf->SetFont($cell_sede['font_type'], $cell_sede['font_style'], $cell_sede['font_size']);
            $this->pdf_text_color($cell_sede['data'], $cell_sede['color_r'], $cell_sede['color_g'], $cell_sede['color_b']);
            if (!empty($cell_sede['posx']) && !empty($cell_sede['posy']))
            {
                $this->Pdf->SetXY($cell_sede['posx'], $cell_sede['posy']);
            }
            elseif (!empty($cell_sede['posx']))
            {
                $this->Pdf->SetX($cell_sede['posx']);
            }
            elseif (!empty($cell_sede['posy']))
            {
                $this->Pdf->SetY($cell_sede['posy']);
            }
            $this->Pdf->Cell($cell_sede['width'], 0, $cell_sede['data'], 0, 0, $cell_sede['align']);

            $this->Pdf->SetFont($cell_sld_pro['font_type'], $cell_sld_pro['font_style'], $cell_sld_pro['font_size']);
            $this->pdf_text_color($cell_sld_pro['data'], $cell_sld_pro['color_r'], $cell_sld_pro['color_g'], $cell_sld_pro['color_b']);
            if (!empty($cell_sld_pro['posx']) && !empty($cell_sld_pro['posy']))
            {
                $this->Pdf->SetXY($cell_sld_pro['posx'], $cell_sld_pro['posy']);
            }
            elseif (!empty($cell_sld_pro['posx']))
            {
                $this->Pdf->SetX($cell_sld_pro['posx']);
            }
            elseif (!empty($cell_sld_pro['posy']))
            {
                $this->Pdf->SetY($cell_sld_pro['posy']);
            }
            $this->Pdf->Cell($cell_sld_pro['width'], 0, $cell_sld_pro['data'], 0, 0, $cell_sld_pro['align']);

            $this->Pdf->SetFont($cell_sld_bce['font_type'], $cell_sld_bce['font_style'], $cell_sld_bce['font_size']);
            $this->pdf_text_color($cell_sld_bce['data'], $cell_sld_bce['color_r'], $cell_sld_bce['color_g'], $cell_sld_bce['color_b']);
            if (!empty($cell_sld_bce['posx']) && !empty($cell_sld_bce['posy']))
            {
                $this->Pdf->SetXY($cell_sld_bce['posx'], $cell_sld_bce['posy']);
            }
            elseif (!empty($cell_sld_bce['posx']))
            {
                $this->Pdf->SetX($cell_sld_bce['posx']);
            }
            elseif (!empty($cell_sld_bce['posy']))
            {
                $this->Pdf->SetY($cell_sld_bce['posy']);
            }
            $this->Pdf->Cell($cell_sld_bce['width'], 0, $cell_sld_bce['data'], 0, 0, $cell_sld_bce['align']);

            $this->Pdf->SetFont($cell_sld_bva['font_type'], $cell_sld_bva['font_style'], $cell_sld_bva['font_size']);
            $this->pdf_text_color($cell_sld_bva['data'], $cell_sld_bva['color_r'], $cell_sld_bva['color_g'], $cell_sld_bva['color_b']);
            if (!empty($cell_sld_bva['posx']) && !empty($cell_sld_bva['posy']))
            {
                $this->Pdf->SetXY($cell_sld_bva['posx'], $cell_sld_bva['posy']);
            }
            elseif (!empty($cell_sld_bva['posx']))
            {
                $this->Pdf->SetX($cell_sld_bva['posx']);
            }
            elseif (!empty($cell_sld_bva['posy']))
            {
                $this->Pdf->SetY($cell_sld_bva['posy']);
            }
            $this->Pdf->Cell($cell_sld_bva['width'], 0, $cell_sld_bva['data'], 0, 0, $cell_sld_bva['align']);

            $this->Pdf->SetFont($cell_sld_bpr['font_type'], $cell_sld_bpr['font_style'], $cell_sld_bpr['font_size']);
            $this->pdf_text_color($cell_sld_bpr['data'], $cell_sld_bpr['color_r'], $cell_sld_bpr['color_g'], $cell_sld_bpr['color_b']);
            if (!empty($cell_sld_bpr['posx']) && !empty($cell_sld_bpr['posy']))
            {
                $this->Pdf->SetXY($cell_sld_bpr['posx'], $cell_sld_bpr['posy']);
            }
            elseif (!empty($cell_sld_bpr['posx']))
            {
                $this->Pdf->SetX($cell_sld_bpr['posx']);
            }
            elseif (!empty($cell_sld_bpr['posy']))
            {
                $this->Pdf->SetY($cell_sld_bpr['posy']);
            }
            $this->Pdf->Cell($cell_sld_bpr['width'], 0, $cell_sld_bpr['data'], 0, 0, $cell_sld_bpr['align']);

            $this->Pdf->SetFont($cell_separador['font_type'], $cell_separador['font_style'], $cell_separador['font_size']);
            $this->pdf_text_color($cell_separador['data'], $cell_separador['color_r'], $cell_separador['color_g'], $cell_separador['color_b']);
            if (!empty($cell_separador['posx']) && !empty($cell_separador['posy']))
            {
                $this->Pdf->SetXY($cell_separador['posx'], $cell_separador['posy']);
            }
            elseif (!empty($cell_separador['posx']))
            {
                $this->Pdf->SetX($cell_separador['posx']);
            }
            elseif (!empty($cell_separador['posy']))
            {
                $this->Pdf->SetY($cell_separador['posy']);
            }
            $this->Pdf->Cell($cell_separador['width'], 0, $cell_separador['data'], 0, 0, $cell_separador['align']);

            $this->Pdf->SetFont($cell_separador1['font_type'], $cell_separador1['font_style'], $cell_separador1['font_size']);
            $this->pdf_text_color($cell_separador1['data'], $cell_separador1['color_r'], $cell_separador1['color_g'], $cell_separador1['color_b']);
            if (!empty($cell_separador1['posx']) && !empty($cell_separador1['posy']))
            {
                $this->Pdf->SetXY($cell_separador1['posx'], $cell_separador1['posy']);
            }
            elseif (!empty($cell_separador1['posx']))
            {
                $this->Pdf->SetX($cell_separador1['posx']);
            }
            elseif (!empty($cell_separador1['posy']))
            {
                $this->Pdf->SetY($cell_separador1['posy']);
            }
            $this->Pdf->Cell($cell_separador1['width'], 0, $cell_separador1['data'], 0, 0, $cell_separador1['align']);

            $this->Pdf->SetFont($cell_cabecera1['font_type'], $cell_cabecera1['font_style'], $cell_cabecera1['font_size']);
            $this->pdf_text_color($cell_cabecera1['data'], $cell_cabecera1['color_r'], $cell_cabecera1['color_g'], $cell_cabecera1['color_b']);
            if (!empty($cell_cabecera1['posx']) && !empty($cell_cabecera1['posy']))
            {
                $this->Pdf->SetXY($cell_cabecera1['posx'], $cell_cabecera1['posy']);
            }
            elseif (!empty($cell_cabecera1['posx']))
            {
                $this->Pdf->SetX($cell_cabecera1['posx']);
            }
            elseif (!empty($cell_cabecera1['posy']))
            {
                $this->Pdf->SetY($cell_cabecera1['posy']);
            }
            $this->Pdf->Cell($cell_cabecera1['width'], 0, $cell_cabecera1['data'], 0, 0, $cell_cabecera1['align']);

            $this->Pdf->SetFont($cell_causacion_ret['font_type'], $cell_causacion_ret['font_style'], $cell_causacion_ret['font_size']);
            $this->pdf_text_color($cell_causacion_ret['data'], $cell_causacion_ret['color_r'], $cell_causacion_ret['color_g'], $cell_causacion_ret['color_b']);
            if (!empty($cell_causacion_ret['posx']) && !empty($cell_causacion_ret['posy']))
            {
                $this->Pdf->SetXY($cell_causacion_ret['posx'], $cell_causacion_ret['posy']);
            }
            elseif (!empty($cell_causacion_ret['posx']))
            {
                $this->Pdf->SetX($cell_causacion_ret['posx']);
            }
            elseif (!empty($cell_causacion_ret['posy']))
            {
                $this->Pdf->SetY($cell_causacion_ret['posy']);
            }
            $this->Pdf->Cell($cell_causacion_ret['width'], 0, $cell_causacion_ret['data'], 0, 0, $cell_causacion_ret['align']);

            $this->Pdf->SetFont($cell_nom_concep['font_type'], $cell_nom_concep['font_style'], $cell_nom_concep['font_size']);
            $this->pdf_text_color($cell_nom_concep['data'], $cell_nom_concep['color_r'], $cell_nom_concep['color_g'], $cell_nom_concep['color_b']);
            if (!empty($cell_nom_concep['posx']) && !empty($cell_nom_concep['posy']))
            {
                $this->Pdf->SetXY($cell_nom_concep['posx'], $cell_nom_concep['posy']);
            }
            elseif (!empty($cell_nom_concep['posx']))
            {
                $this->Pdf->SetX($cell_nom_concep['posx']);
            }
            elseif (!empty($cell_nom_concep['posy']))
            {
                $this->Pdf->SetY($cell_nom_concep['posy']);
            }
            $this->Pdf->Cell($cell_nom_concep['width'], 0, $cell_nom_concep['data'], 0, 0, $cell_nom_concep['align']);

            $this->Pdf->SetFont($cell_cant['font_type'], $cell_cant['font_style'], $cell_cant['font_size']);
            $this->pdf_text_color($cell_cant['data'], $cell_cant['color_r'], $cell_cant['color_g'], $cell_cant['color_b']);
            if (!empty($cell_cant['posx']) && !empty($cell_cant['posy']))
            {
                $this->Pdf->SetXY($cell_cant['posx'], $cell_cant['posy']);
            }
            elseif (!empty($cell_cant['posx']))
            {
                $this->Pdf->SetX($cell_cant['posx']);
            }
            elseif (!empty($cell_cant['posy']))
            {
                $this->Pdf->SetY($cell_cant['posy']);
            }
            $this->Pdf->Cell($cell_cant['width'], 0, $cell_cant['data'], 0, 0, $cell_cant['align']);

            $this->Pdf->SetFont($cell_deven['font_type'], $cell_deven['font_style'], $cell_deven['font_size']);
            $this->pdf_text_color($cell_deven['data'], $cell_deven['color_r'], $cell_deven['color_g'], $cell_deven['color_b']);
            if (!empty($cell_deven['posx']) && !empty($cell_deven['posy']))
            {
                $this->Pdf->SetXY($cell_deven['posx'], $cell_deven['posy']);
            }
            elseif (!empty($cell_deven['posx']))
            {
                $this->Pdf->SetX($cell_deven['posx']);
            }
            elseif (!empty($cell_deven['posy']))
            {
                $this->Pdf->SetY($cell_deven['posy']);
            }
            $this->Pdf->Cell($cell_deven['width'], 0, $cell_deven['data'], 0, 0, $cell_deven['align']);

            $this->Pdf->SetFont($cell_deduc['font_type'], $cell_deduc['font_style'], $cell_deduc['font_size']);
            $this->pdf_text_color($cell_deduc['data'], $cell_deduc['color_r'], $cell_deduc['color_g'], $cell_deduc['color_b']);
            if (!empty($cell_deduc['posx']) && !empty($cell_deduc['posy']))
            {
                $this->Pdf->SetXY($cell_deduc['posx'], $cell_deduc['posy']);
            }
            elseif (!empty($cell_deduc['posx']))
            {
                $this->Pdf->SetX($cell_deduc['posx']);
            }
            elseif (!empty($cell_deduc['posy']))
            {
                $this->Pdf->SetY($cell_deduc['posy']);
            }
            $this->Pdf->Cell($cell_deduc['width'], 0, $cell_deduc['data'], 0, 0, $cell_deduc['align']);

            $this->Pdf->SetFont($cell_neto['font_type'], $cell_neto['font_style'], $cell_neto['font_size']);
            $this->pdf_text_color($cell_neto['data'], $cell_neto['color_r'], $cell_neto['color_g'], $cell_neto['color_b']);
            if (!empty($cell_neto['posx']) && !empty($cell_neto['posy']))
            {
                $this->Pdf->SetXY($cell_neto['posx'], $cell_neto['posy']);
            }
            elseif (!empty($cell_neto['posx']))
            {
                $this->Pdf->SetX($cell_neto['posx']);
            }
            elseif (!empty($cell_neto['posy']))
            {
                $this->Pdf->SetY($cell_neto['posy']);
            }
            $this->Pdf->Cell($cell_neto['width'], 0, $cell_neto['data'], 0, 0, $cell_neto['align']);

            $this->Pdf->SetY(130);
            foreach ($this->nomina[$this->nm_grid_colunas] as $NM_ind => $Dados)
            {
                $this->Pdf->SetFont($cell_nomina_id_novedad['font_type'], $cell_nomina_id_novedad['font_style'], $cell_nomina_id_novedad['font_size']);
                if (!empty($cell_nomina_id_novedad['posx']))
                {
                    $this->Pdf->SetX($cell_nomina_id_novedad['posx']);
                }
                $this->pdf_text_color($this->nomina_id_novedad[$this->nm_grid_colunas][$NM_ind], $cell_nomina_id_novedad['color_r'], $cell_nomina_id_novedad['color_g'], $cell_nomina_id_novedad['color_b']);
                $this->Pdf->Cell($cell_nomina_id_novedad['width'], 0, $this->nomina_id_novedad[$this->nm_grid_colunas][$NM_ind], 0, 0, $cell_nomina_id_novedad['align']);
                $this->Pdf->SetFont($cell_nomina_valor['font_type'], $cell_nomina_valor['font_style'], $cell_nomina_valor['font_size']);
                if (!empty($cell_nomina_valor['posx']))
                {
                    $this->Pdf->SetX($cell_nomina_valor['posx']);
                }
                $this->pdf_text_color($this->nomina_valor[$this->nm_grid_colunas][$NM_ind], $cell_nomina_valor['color_r'], $cell_nomina_valor['color_g'], $cell_nomina_valor['color_b']);
                $this->Pdf->Cell($cell_nomina_valor['width'], 0, $this->nomina_valor[$this->nm_grid_colunas][$NM_ind], 0, 0, $cell_nomina_valor['align']);
                $this->Pdf->SetFont($cell_nomina_bandera['font_type'], $cell_nomina_bandera['font_style'], $cell_nomina_bandera['font_size']);
                if (!empty($cell_nomina_bandera['posx']))
                {
                    $this->Pdf->SetX($cell_nomina_bandera['posx']);
                }
                $this->pdf_text_color($this->nomina_bandera[$this->nm_grid_colunas][$NM_ind], $cell_nomina_bandera['color_r'], $cell_nomina_bandera['color_g'], $cell_nomina_bandera['color_b']);
                $this->Pdf->Cell($cell_nomina_bandera['width'], 0, $this->nomina_bandera[$this->nm_grid_colunas][$NM_ind], 0, 0, $cell_nomina_bandera['align']);
                $this->Pdf->SetFont($cell_nomina_cant_dias['font_type'], $cell_nomina_cant_dias['font_style'], $cell_nomina_cant_dias['font_size']);
                if (!empty($cell_nomina_cant_dias['posx']))
                {
                    $this->Pdf->SetX($cell_nomina_cant_dias['posx']);
                }
                $this->pdf_text_color($this->nomina_cant_dias[$this->nm_grid_colunas][$NM_ind], $cell_nomina_cant_dias['color_r'], $cell_nomina_cant_dias['color_g'], $cell_nomina_cant_dias['color_b']);
                $this->Pdf->Cell($cell_nomina_cant_dias['width'], 0, $this->nomina_cant_dias[$this->nm_grid_colunas][$NM_ind], 0, 0, $cell_nomina_cant_dias['align']);
                if (!isset($max_Y) || empty($max_Y) || $this->Pdf->GetY() < $max_Y )
                {
                    $max_Y = $this->Pdf->GetY();
                }
                $max_Y += 5;
                $this->Pdf->SetY($max_Y);

            }

            $this->Pdf->SetFont($cell_nov_prima['font_type'], $cell_nov_prima['font_style'], $cell_nov_prima['font_size']);
            $this->pdf_text_color($cell_nov_prima['data'], $cell_nov_prima['color_r'], $cell_nov_prima['color_g'], $cell_nov_prima['color_b']);
            if (!empty($cell_nov_prima['posx']) && !empty($cell_nov_prima['posy']))
            {
                $this->Pdf->SetXY($cell_nov_prima['posx'], $cell_nov_prima['posy']);
            }
            elseif (!empty($cell_nov_prima['posx']))
            {
                $this->Pdf->SetX($cell_nov_prima['posx']);
            }
            elseif (!empty($cell_nov_prima['posy']))
            {
                $this->Pdf->SetY($cell_nov_prima['posy']);
            }
            $this->Pdf->Cell($cell_nov_prima['width'], 0, $cell_nov_prima['data'], 0, 0, $cell_nov_prima['align']);

            $this->Pdf->SetFont($cell_nov_vaca['font_type'], $cell_nov_vaca['font_style'], $cell_nov_vaca['font_size']);
            $this->pdf_text_color($cell_nov_vaca['data'], $cell_nov_vaca['color_r'], $cell_nov_vaca['color_g'], $cell_nov_vaca['color_b']);
            if (!empty($cell_nov_vaca['posx']) && !empty($cell_nov_vaca['posy']))
            {
                $this->Pdf->SetXY($cell_nov_vaca['posx'], $cell_nov_vaca['posy']);
            }
            elseif (!empty($cell_nov_vaca['posx']))
            {
                $this->Pdf->SetX($cell_nov_vaca['posx']);
            }
            elseif (!empty($cell_nov_vaca['posy']))
            {
                $this->Pdf->SetY($cell_nov_vaca['posy']);
            }
            $this->Pdf->Cell($cell_nov_vaca['width'], 0, $cell_nov_vaca['data'], 0, 0, $cell_nov_vaca['align']);

            $this->Pdf->SetFont($cell_nov_cesa['font_type'], $cell_nov_cesa['font_style'], $cell_nov_cesa['font_size']);
            $this->pdf_text_color($cell_nov_cesa['data'], $cell_nov_cesa['color_r'], $cell_nov_cesa['color_g'], $cell_nov_cesa['color_b']);
            if (!empty($cell_nov_cesa['posx']) && !empty($cell_nov_cesa['posy']))
            {
                $this->Pdf->SetXY($cell_nov_cesa['posx'], $cell_nov_cesa['posy']);
            }
            elseif (!empty($cell_nov_cesa['posx']))
            {
                $this->Pdf->SetX($cell_nov_cesa['posx']);
            }
            elseif (!empty($cell_nov_cesa['posy']))
            {
                $this->Pdf->SetY($cell_nov_cesa['posy']);
            }
            $this->Pdf->Cell($cell_nov_cesa['width'], 0, $cell_nov_cesa['data'], 0, 0, $cell_nov_cesa['align']);

            $this->Pdf->SetFont($cell_nov_intecesa['font_type'], $cell_nov_intecesa['font_style'], $cell_nov_intecesa['font_size']);
            $this->pdf_text_color($cell_nov_intecesa['data'], $cell_nov_intecesa['color_r'], $cell_nov_intecesa['color_g'], $cell_nov_intecesa['color_b']);
            if (!empty($cell_nov_intecesa['posx']) && !empty($cell_nov_intecesa['posy']))
            {
                $this->Pdf->SetXY($cell_nov_intecesa['posx'], $cell_nov_intecesa['posy']);
            }
            elseif (!empty($cell_nov_intecesa['posx']))
            {
                $this->Pdf->SetX($cell_nov_intecesa['posx']);
            }
            elseif (!empty($cell_nov_intecesa['posy']))
            {
                $this->Pdf->SetY($cell_nov_intecesa['posy']);
            }
            $this->Pdf->Cell($cell_nov_intecesa['width'], 0, $cell_nov_intecesa['data'], 0, 0, $cell_nov_intecesa['align']);

            $this->Pdf->SetFont($cell_nov_indem['font_type'], $cell_nov_indem['font_style'], $cell_nov_indem['font_size']);
            $this->pdf_text_color($cell_nov_indem['data'], $cell_nov_indem['color_r'], $cell_nov_indem['color_g'], $cell_nov_indem['color_b']);
            if (!empty($cell_nov_indem['posx']) && !empty($cell_nov_indem['posy']))
            {
                $this->Pdf->SetXY($cell_nov_indem['posx'], $cell_nov_indem['posy']);
            }
            elseif (!empty($cell_nov_indem['posx']))
            {
                $this->Pdf->SetX($cell_nov_indem['posx']);
            }
            elseif (!empty($cell_nov_indem['posy']))
            {
                $this->Pdf->SetY($cell_nov_indem['posy']);
            }
            $this->Pdf->Cell($cell_nov_indem['width'], 0, $cell_nov_indem['data'], 0, 0, $cell_nov_indem['align']);

            $this->Pdf->SetFont($cell_pie_txt['font_type'], $cell_pie_txt['font_style'], $cell_pie_txt['font_size']);
            $this->pdf_text_color($cell_pie_txt['data'], $cell_pie_txt['color_r'], $cell_pie_txt['color_g'], $cell_pie_txt['color_b']);
            if (!empty($cell_pie_txt['posx']) && !empty($cell_pie_txt['posy']))
            {
                $this->Pdf->SetXY($cell_pie_txt['posx'], $cell_pie_txt['posy']);
            }
            elseif (!empty($cell_pie_txt['posx']))
            {
                $this->Pdf->SetX($cell_pie_txt['posx']);
            }
            elseif (!empty($cell_pie_txt['posy']))
            {
                $this->Pdf->SetY($cell_pie_txt['posy']);
            }
            $this->Pdf->Cell($cell_pie_txt['width'], 0, $cell_pie_txt['data'], 0, 0, $cell_pie_txt['align']);

            $this->Pdf->SetFont($cell_pie_nombre['font_type'], $cell_pie_nombre['font_style'], $cell_pie_nombre['font_size']);
            $this->pdf_text_color($cell_pie_nombre['data'], $cell_pie_nombre['color_r'], $cell_pie_nombre['color_g'], $cell_pie_nombre['color_b']);
            if (!empty($cell_pie_nombre['posx']) && !empty($cell_pie_nombre['posy']))
            {
                $this->Pdf->SetXY($cell_pie_nombre['posx'], $cell_pie_nombre['posy']);
            }
            elseif (!empty($cell_pie_nombre['posx']))
            {
                $this->Pdf->SetX($cell_pie_nombre['posx']);
            }
            elseif (!empty($cell_pie_nombre['posy']))
            {
                $this->Pdf->SetY($cell_pie_nombre['posy']);
            }
            $this->Pdf->Cell($cell_pie_nombre['width'], 0, $cell_pie_nombre['data'], 0, 0, $cell_pie_nombre['align']);

            $this->Pdf->SetFont($cell_pie_cedula['font_type'], $cell_pie_cedula['font_style'], $cell_pie_cedula['font_size']);
            $this->pdf_text_color($cell_pie_cedula['data'], $cell_pie_cedula['color_r'], $cell_pie_cedula['color_g'], $cell_pie_cedula['color_b']);
            if (!empty($cell_pie_cedula['posx']) && !empty($cell_pie_cedula['posy']))
            {
                $this->Pdf->SetXY($cell_pie_cedula['posx'], $cell_pie_cedula['posy']);
            }
            elseif (!empty($cell_pie_cedula['posx']))
            {
                $this->Pdf->SetX($cell_pie_cedula['posx']);
            }
            elseif (!empty($cell_pie_cedula['posy']))
            {
                $this->Pdf->SetY($cell_pie_cedula['posy']);
            }
            $this->Pdf->Cell($cell_pie_cedula['width'], 0, $cell_pie_cedula['data'], 0, 0, $cell_pie_cedula['align']);

            $this->Pdf->SetFont($cell_tot['font_type'], $cell_tot['font_style'], $cell_tot['font_size']);
            $this->pdf_text_color($cell_tot['data'], $cell_tot['color_r'], $cell_tot['color_g'], $cell_tot['color_b']);
            if (!empty($cell_tot['posx']) && !empty($cell_tot['posy']))
            {
                $this->Pdf->SetXY($cell_tot['posx'], $cell_tot['posy']);
            }
            elseif (!empty($cell_tot['posx']))
            {
                $this->Pdf->SetX($cell_tot['posx']);
            }
            elseif (!empty($cell_tot['posy']))
            {
                $this->Pdf->SetY($cell_tot['posy']);
            }
            $this->Pdf->Cell($cell_tot['width'], 0, $cell_tot['data'], 0, 0, $cell_tot['align']);

            $this->Pdf->SetFont($cell_devengado['font_type'], $cell_devengado['font_style'], $cell_devengado['font_size']);
            $this->pdf_text_color($cell_devengado['data'], $cell_devengado['color_r'], $cell_devengado['color_g'], $cell_devengado['color_b']);
            if (!empty($cell_devengado['posx']) && !empty($cell_devengado['posy']))
            {
                $this->Pdf->SetXY($cell_devengado['posx'], $cell_devengado['posy']);
            }
            elseif (!empty($cell_devengado['posx']))
            {
                $this->Pdf->SetX($cell_devengado['posx']);
            }
            elseif (!empty($cell_devengado['posy']))
            {
                $this->Pdf->SetY($cell_devengado['posy']);
            }
            $this->Pdf->Cell($cell_devengado['width'], 0, $cell_devengado['data'], 0, 0, $cell_devengado['align']);

            $this->Pdf->SetFont($cell_deducido['font_type'], $cell_deducido['font_style'], $cell_deducido['font_size']);
            $this->pdf_text_color($cell_deducido['data'], $cell_deducido['color_r'], $cell_deducido['color_g'], $cell_deducido['color_b']);
            if (!empty($cell_deducido['posx']) && !empty($cell_deducido['posy']))
            {
                $this->Pdf->SetXY($cell_deducido['posx'], $cell_deducido['posy']);
            }
            elseif (!empty($cell_deducido['posx']))
            {
                $this->Pdf->SetX($cell_deducido['posx']);
            }
            elseif (!empty($cell_deducido['posy']))
            {
                $this->Pdf->SetY($cell_deducido['posy']);
            }
            $this->Pdf->Cell($cell_deducido['width'], 0, $cell_deducido['data'], 0, 0, $cell_deducido['align']);

            $this->Pdf->SetFont($cell_neto_pag['font_type'], $cell_neto_pag['font_style'], $cell_neto_pag['font_size']);
            $this->pdf_text_color($cell_neto_pag['data'], $cell_neto_pag['color_r'], $cell_neto_pag['color_g'], $cell_neto_pag['color_b']);
            if (!empty($cell_neto_pag['posx']) && !empty($cell_neto_pag['posy']))
            {
                $this->Pdf->SetXY($cell_neto_pag['posx'], $cell_neto_pag['posy']);
            }
            elseif (!empty($cell_neto_pag['posx']))
            {
                $this->Pdf->SetX($cell_neto_pag['posx']);
            }
            elseif (!empty($cell_neto_pag['posy']))
            {
                $this->Pdf->SetY($cell_neto_pag['posy']);
            }
            $this->Pdf->Cell($cell_neto_pag['width'], 0, $cell_neto_pag['data'], 0, 0, $cell_neto_pag['align']);

            $this->Pdf->SetFont($cell_sede_subcentro['font_type'], $cell_sede_subcentro['font_style'], $cell_sede_subcentro['font_size']);
            $this->pdf_text_color($cell_sede_subcentro['data'], $cell_sede_subcentro['color_r'], $cell_sede_subcentro['color_g'], $cell_sede_subcentro['color_b']);
            if (!empty($cell_sede_subcentro['posx']) && !empty($cell_sede_subcentro['posy']))
            {
                $this->Pdf->SetXY($cell_sede_subcentro['posx'], $cell_sede_subcentro['posy']);
            }
            elseif (!empty($cell_sede_subcentro['posx']))
            {
                $this->Pdf->SetX($cell_sede_subcentro['posx']);
            }
            elseif (!empty($cell_sede_subcentro['posy']))
            {
                $this->Pdf->SetY($cell_sede_subcentro['posy']);
            }
            $this->Pdf->Cell($cell_sede_subcentro['width'], 0, $cell_sede_subcentro['data'], 0, 0, $cell_sede_subcentro['align']);

          $max_Y = 0;
          $this->rs_grid->MoveNext();
          $this->sc_proc_grid = false;
          $nm_quant_linhas++ ;
      }  
   }  
   $this->rs_grid->Close();
   $this->Pdf->Output($this->Ini->root . $this->Ini->nm_path_pdf, 'F');
 }
 function pdf_text_color(&$val, $r, $g, $b)
 {
     $pos = strpos($val, "@SCNEG#");
     if ($pos !== false)
     {
         $cor = trim(substr($val, $pos + 7));
         $val = substr($val, 0, $pos);
         $cor = (substr($cor, 0, 1) == "#") ? substr($cor, 1) : $cor;
         if (strlen($cor) == 6)
         {
             $r = hexdec(substr($cor, 0, 2));
             $g = hexdec(substr($cor, 2, 2));
             $b = hexdec(substr($cor, 4, 2));
         }
     }
     $this->Pdf->SetTextColor($r, $g, $b);
 }
 function SC_conv_utf8($input)
 {
     if ($_SESSION['scriptcase']['charset'] != "UTF-8" && !NM_is_utf8($input))
     {
         $input = sc_convert_encoding($input, "UTF-8", $_SESSION['scriptcase']['charset']);
     }
     return $input;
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
}
?>
