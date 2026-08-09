<?php
//--- 
class gs_grid_reporte_cs_omni_det
{
   var $Ini;
   var $Erro;
   var $Db;
   var $nm_data;
   var $NM_raiz_img; 
   var $nmgp_botoes; 
   var $nm_location;
   var $gs_consulta_lab_empresa;
   var $gs_consulta_fecha;
   var $clientes_identificacion;
   var $clientes_razon_social;
   var $clientes_sexo;
   var $clientes_nivel_estudio_gs;
   var $clientes_estado_civil;
   var $clientes_grupo_sanguineo_gs;
   var $clientes_eps_gs;
   var $clientes_fondo_pensiones_gs;
   var $gs_consulta_lab_cargo;
   var $gs_consulta_lab_tipo_consulta;
   var $gs_consulta_estado;
   var $gs_agenda_category;
   var $clientes_id_cliente;
   var $clientes_tipo;
   var $clientes_tipo_identi;
   var $clientes_primer_nom;
   var $clientes_segundo_nom;
   var $clientes_primer_apell;
   var $clientes_segundo_apell;
   var $clientes_nombre_comer;
   var $clientes_direccion;
   var $clientes_departamento;
   var $clientes_municipio;
   var $clientes_telefono;
   var $clientes_mail;
   var $clientes_actividad_eco;
   var $clientes_act_inac;
   var $clientes_regimen;
   var $clientes_impuestos;
   var $clientes_dscto_pago;
   var $clientes_cupo;
   var $clientes_plazo;
   var $clientes_cod_fidelizar;
   var $clientes_digito_verifica;
   var $clientes_asesor;
   var $clientes_celular;
   var $clientes_referido_por;
   var $clientes_celular_referido;
   var $clientes_exp_licencia;
   var $clientes_vence_licencia;
   var $clientes_tarjeta_control;
   var $clientes_tipocuenta;
   var $clientes_conductor;
   var $clientes_sinanimodelucro;
   var $clientes_exento_iva;
   var $clientes_zona;
   var $clientes_fecha_ingreso;
   var $clientes_fecha_nacimiento;
   var $clientes_aplica_aiu;
   var $clientes_admon_aiu;
   var $clientes_imprev_aiu;
   var $clientes_utilidad_aiu;
   var $clientes_iva_aiu;
   var $clientes_reteiva_aiu;
   var $clientes_compra_aiu;
   var $clientes_obligaciones;
   var $clientes_tributos;
   var $clientes_zona_postal;
   var $clientes_usuario;
   var $clientes_pais;
   var $clientes_id_mandante;
   var $clientes_tipo_usuario_gs;
   var $clientes_ocupacion_gs;
   var $clientes_arl_gs;
   var $clientes_pais_nacimiento_gs;
   var $clientes_dep_nacimiento_gs;
   var $clientes_mun_nacimiento_gs;
   var $clientes_contactoemergencia_gs;
   var $clientes_tel_contacto_gs;
   var $clientes_foto_gs;
   var $clientes_lista_precios;
   var $clientes_tipo_asesor;
   var $clientes_asesor_int;
   var $clientes_new_dsctopp;
   var $clientes_fl_centro_costo;
   var $clientes_apl_puntos;
   var $clientes_pass;
   var $clientes_enviar_saldos;
   var $clientes_profesion_id;
   var $clientes_corregimiento_vereda;
   var $gs_agenda_id;
   var $gs_agenda_title;
   var $gs_agenda_description;
   var $gs_agenda_start_date;
   var $gs_agenda_start_time;
   var $gs_agenda_end_date;
   var $gs_agenda_end_time;
   var $gs_agenda_recurrence;
   var $gs_agenda_period;
   var $gs_agenda_tipo_cita;
   var $gs_agenda_id_medico;
   var $gs_agenda_id_paciente;
   var $gs_agenda_estado_cita;
   var $gs_agenda_fecha_solicitud;
   var $gs_agenda_fecha_asign_req;
   var $gs_agenda_diff_req_asign;
   var $gs_agenda_dif_sol_asign;
   var $gs_agenda_reminder;
   var $gs_agenda_id_api;
   var $gs_agenda_id_event_google;
   var $gs_agenda_recur_info;
   var $gs_agenda_event_color;
   var $gs_agenda_creator;
   var $gs_agenda_remitido_por;
   var $gs_agenda_tele_medicina;
   var $gs_agenda_tipo_consulta;
   var $gs_agenda_tipo_agenda;
   var $gs_agenda_id_sala;
   var $gs_agenda_primera_consulta;
   var $gs_agenda_enlace_meets;
   var $gs_agenda_valor_consulta;
   var $gs_agenda_hora_llegada;
   var $gs_agenda_info_consulta;
   var $gs_agenda_mail_reminder;
   var $gs_consulta_id_consulta;
   var $gs_consulta_cita;
   var $gs_consulta_consulta;
   var $gs_consulta_control;
   var $gs_consulta_departamento;
   var $gs_consulta_ciudad;
   var $gs_consulta_nombre_ac;
   var $gs_consulta_parentesco_ac;
   var $gs_consulta_responsable_ac;
   var $gs_consulta_telefono_ac;
   var $gs_consulta_codigo_consulta;
   var $gs_consulta_finalidad_consulta;
   var $gs_consulta_causa_externa;
   var $gs_consulta_edad;
   var $gs_consulta_motivo_consulta;
   var $gs_consulta_enf_actual;
   var $gs_consulta_origen_enfermedad;
   var $gs_consulta_lab_aptitud_especifica;
   var $gs_consulta_lab_paraclinicos;
   var $gs_consulta_temperatura;
   var $gs_consulta_presion_sistolica;
   var $gs_consulta_presion_diastolica;
   var $gs_consulta_saturometria;
   var $gs_consulta_frec_respiratoria;
   var $gs_consulta_frec_cardiaca;
   var $gs_consulta_talla;
   var $gs_consulta_peso;
   var $gs_consulta_imc;
   var $gs_consulta_hallazgos;
   var $gs_consulta_sist_osteo;
   var $gs_consulta_sist_neuro;
   var $gs_consulta_sist_respiratorio;
   var $gs_consulta_sist_gastro;
   var $gs_consulta_sist_cardio;
   var $gs_consulta_sist_endo;
   var $gs_consulta_sist_hema;
   var $gs_consulta_sist_renal;
   var $gs_consulta_sist_otros;
   var $gs_consulta_analisis;
   var $gs_consulta_recomendaciones;
   var $gs_consulta_dias_incapacidad;
   var $gs_consulta_fecha_incap;
   var $gs_consulta_telemedicina;
   var $gs_consulta_id_portafolio;
   var $gs_consulta_convenio;
   var $gs_consulta_remision;
   var $gs_consulta_np_inicio_curso;
   var $gs_consulta_np_episodios;
   var $gs_consulta_np_factores;
   var $gs_consulta_np_personalidad;
   var $gs_consulta_np_filosofia;
 function monta_det()
 {
    global 
           $nm_saida, $nm_lang, $nmgp_cor_print, $nmgp_tipo_pdf;
    $this->nmgp_botoes['det_pdf'] = "on";
    $this->nmgp_botoes['pdf'] = "on";
    $this->nmgp_botoes['det_print'] = "on";
    $this->nmgp_botoes['print'] = "on";
    $this->nmgp_botoes['html'] = "on";
    $this->nm_location = $this->Ini->sc_protocolo . $this->Ini->server . $dir_raiz; 
    if (isset($_SESSION['scriptcase']['sc_apl_conf']['gs_grid_reporte_cs_omni']['btn_display']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['gs_grid_reporte_cs_omni']['btn_display']))
    {
        foreach ($_SESSION['scriptcase']['sc_apl_conf']['gs_grid_reporte_cs_omni']['btn_display'] as $NM_cada_btn => $NM_cada_opc)
        {
            $this->nmgp_botoes[$NM_cada_btn] = $NM_cada_opc;
        }
    }
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['embutida_form']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['embutida_form'])
    {
    $this->nmgp_botoes['det_pdf']   = "off";
    $this->nmgp_botoes['det_print'] = "off";
    }
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['campos_busca']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['campos_busca']))
    { 
        $Busca_temp = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['campos_busca'];
        if ($_SESSION['scriptcase']['charset'] != "UTF-8")
        {
            $Busca_temp = NM_conv_charset($Busca_temp, $_SESSION['scriptcase']['charset'], "UTF-8");
        }
        $this->gs_consulta_convenio = $Busca_temp['gs_consulta_convenio']; 
        $tmp_pos = strpos($this->gs_consulta_convenio, "##@@");
        if ($tmp_pos !== false && !is_array($this->gs_consulta_convenio))
        {
            $this->gs_consulta_convenio = substr($this->gs_consulta_convenio, 0, $tmp_pos);
        }
        $this->gs_consulta_lab_empresa = $Busca_temp['gs_consulta_lab_empresa']; 
        $tmp_pos = strpos($this->gs_consulta_lab_empresa, "##@@");
        if ($tmp_pos !== false && !is_array($this->gs_consulta_lab_empresa))
        {
            $this->gs_consulta_lab_empresa = substr($this->gs_consulta_lab_empresa, 0, $tmp_pos);
        }
        $this->gs_agenda_start_date = $Busca_temp['gs_agenda_start_date']; 
        $tmp_pos = strpos($this->gs_agenda_start_date, "##@@");
        if ($tmp_pos !== false && !is_array($this->gs_agenda_start_date))
        {
            $this->gs_agenda_start_date = substr($this->gs_agenda_start_date, 0, $tmp_pos);
        }
        $this->gs_agenda_start_date_2 = $Busca_temp['gs_agenda_start_date_input_2']; 
    } 
    else 
    { 
        $this->gs_agenda_start_date_2 = ""; 
    } 
    $this->sc_where_orig   = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['where_orig'];
    $this->sc_where_atual  = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['where_pesq'];
    $this->sc_where_filtro = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['where_pesq_filtro'];
    $this->nm_field_dinamico = array();
    $this->nm_order_dinamico = array();
    $this->nm_data = new nm_data("es_ES");
    $this->NM_raiz_img  = ""; 
    if ($this->Ini->sc_export_ajax_img)
    { 
        $this->NM_raiz_img = $this->Ini->root; 
    } 
    $this->sc_proc_grid = false; 
    include($this->Ini->path_btn . $this->Ini->Str_btn_grid);
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['seq_dir'] = 0; 
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['sub_dir'] = array(); 
   $Str_date = strtolower($_SESSION['scriptcase']['reg_conf']['date_format']);
   $Lim   = strlen($Str_date);
   $Ult   = "";
   $Arr_D = array();
   for ($I = 0; $I < $Lim; $I++)
   {
       $Char = substr($Str_date, $I, 1);
       if ($Char != $Ult)
       {
           $Arr_D[] = $Char;
       }
       $Ult = $Char;
   }
   $Prim = true;
   $Str  = "";
   foreach ($Arr_D as $Cada_d)
   {
       $Str .= (!$Prim) ? $_SESSION['scriptcase']['reg_conf']['date_sep'] : "";
       $Str .= $Cada_d;
       $Prim = false;
   }
   $Str = str_replace("a", "Y", $Str);
   $Str = str_replace("y", "Y", $Str);
   $nm_data_fixa = date($Str); 
   $this->nm_data->SetaData(date("Y/m/d H:i:s"), "YYYY/MM/DD HH:II:SS"); 
   $this->Ini->sc_Include($this->Ini->path_lib_php . "/nm_edit.php", "F", "nmgp_Form_Num_Val") ; 
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase)) 
   { 
       $nmgp_select = "SELECT clientes.id_cliente as clientes_id_cliente, clientes.tipo as clientes_tipo, clientes.tipo_identi as clientes_tipo_identi, clientes.identificacion as clientes_identificacion, clientes.primer_nom as clientes_primer_nom, clientes.segundo_nom as clientes_segundo_nom, clientes.primer_apell as clientes_primer_apell, clientes.segundo_apell as clientes_segundo_apell, clientes.razon_social as clientes_razon_social, clientes.nombre_comer as clientes_nombre_comer, clientes.direccion as clientes_direccion, clientes.departamento as clientes_departamento, clientes.municipio as clientes_municipio, clientes.telefono as clientes_telefono, clientes.mail as clientes_mail, clientes.actividad_eco as clientes_actividad_eco, clientes.act_inac as clientes_act_inac, clientes.regimen as clientes_regimen, clientes.impuestos as clientes_impuestos, clientes.dscto_pago as clientes_dscto_pago, clientes.cupo as clientes_cupo, clientes.plazo as clientes_plazo, clientes.cod_fidelizar as clientes_cod_fidelizar, clientes.digito_verifica as clientes_digito_verifica, clientes.asesor as clientes_asesor, clientes.celular as clientes_celular, clientes.referido_por as clientes_referido_por, clientes.celular_referido as clientes_celular_referido, str_replace (convert(char(10),clientes.exp_licencia,102), '.', '-') + ' ' + convert(char(8),clientes.exp_licencia,20), str_replace (convert(char(10),clientes.vence_licencia,102), '.', '-') + ' ' + convert(char(8),clientes.vence_licencia,20), clientes.tarjeta_control as clientes_tarjeta_control, clientes.tipocuenta as clientes_tipocuenta, clientes.conductor as clientes_conductor, clientes.sinanimodelucro as clientes_sinanimodelucro, clientes.exento_iva as clientes_exento_iva, clientes.zona as clientes_zona, str_replace (convert(char(10),clientes.fecha_ingreso,102), '.', '-') + ' ' + convert(char(8),clientes.fecha_ingreso,20), clientes.sexo as clientes_sexo, str_replace (convert(char(10),clientes.fecha_nacimiento,102), '.', '-') + ' ' + convert(char(8),clientes.fecha_nacimiento,20), clientes.estado_civil as clientes_estado_civil, clientes.aplica_aiu as clientes_aplica_aiu, clientes.admon_aiu as clientes_admon_aiu, clientes.imprev_aiu as clientes_imprev_aiu, clientes.utilidad_aiu as clientes_utilidad_aiu, clientes.iva_aiu as clientes_iva_aiu, clientes.reteiva_aiu as clientes_reteiva_aiu, clientes.compra_aiu as clientes_compra_aiu, clientes.obligaciones as clientes_obligaciones, clientes.tributos as clientes_tributos, clientes.zona_postal as clientes_zona_postal, clientes.usuario as clientes_usuario, clientes.pais as clientes_pais, clientes.id_mandante as clientes_id_mandante, clientes.grupo_sanguineo_gs as clientes_grupo_sanguineo_gs, clientes.tipo_usuario_gs as clientes_tipo_usuario_gs, clientes.nivel_estudio_gs as clientes_nivel_estudio_gs, clientes.ocupacion_gs as clientes_ocupacion_gs, clientes.eps_gs as clientes_eps_gs, clientes.fondo_pensiones_gs as clientes_fondo_pensiones_gs, clientes.arl_gs as clientes_arl_gs, clientes.pais_nacimiento_gs as clientes_pais_nacimiento_gs, clientes.dep_nacimiento_gs as clientes_dep_nacimiento_gs, clientes.mun_nacimiento_gs as clientes_mun_nacimiento_gs, clientes.contactoemergencia_gs as clientes_contactoemergencia_gs, clientes.tel_contacto_gs as clientes_tel_contacto_gs, clientes.foto_gs as clientes_foto_gs, clientes.lista_precios as clientes_lista_precios, clientes.tipo_asesor as clientes_tipo_asesor, clientes.asesor_int as clientes_asesor_int, clientes.new_dsctopp as clientes_new_dsctopp, clientes.fl_centro_costo as clientes_fl_centro_costo, clientes.apl_puntos as clientes_apl_puntos, clientes.pass as clientes_pass, clientes.enviar_saldos as clientes_enviar_saldos, clientes.profesion_id as clientes_profesion_id, clientes.corregimiento_vereda as clientes_corregimiento_vereda, gs_agenda.id as gs_agenda_id, gs_agenda.title as gs_agenda_title, gs_agenda.description as gs_agenda_description, str_replace (convert(char(10),gs_agenda.start_date,102), '.', '-') + ' ' + convert(char(8),gs_agenda.start_date,20), str_replace (convert(char(10),gs_agenda.start_time,102), '.', '-') + ' ' + convert(char(8),gs_agenda.start_time,20), str_replace (convert(char(10),gs_agenda.end_date,102), '.', '-') + ' ' + convert(char(8),gs_agenda.end_date,20), str_replace (convert(char(10),gs_agenda.end_time,102), '.', '-') + ' ' + convert(char(8),gs_agenda.end_time,20), gs_agenda.recurrence as gs_agenda_recurrence, gs_agenda.period as gs_agenda_period, gs_agenda.tipo_cita as gs_agenda_tipo_cita, gs_agenda.id_medico as gs_agenda_id_medico, gs_agenda.id_paciente as gs_agenda_id_paciente, gs_agenda.estado_cita as gs_agenda_estado_cita, str_replace (convert(char(10),gs_agenda.fecha_solicitud,102), '.', '-') + ' ' + convert(char(8),gs_agenda.fecha_solicitud,20), str_replace (convert(char(10),gs_agenda.fecha_asign_req,102), '.', '-') + ' ' + convert(char(8),gs_agenda.fecha_asign_req,20), gs_agenda.diff_req_asign as gs_agenda_diff_req_asign, gs_agenda.dif_sol_asign as gs_agenda_dif_sol_asign, gs_agenda.reminder as gs_agenda_reminder, gs_agenda.category as gs_agenda_category, gs_agenda.id_api as gs_agenda_id_api, gs_agenda.id_event_google as gs_agenda_id_event_google, gs_agenda.recur_info as gs_agenda_recur_info, gs_agenda.event_color as gs_agenda_event_color, gs_agenda.creator as gs_agenda_creator, gs_agenda.remitido_por as gs_agenda_remitido_por, gs_agenda.tele_medicina as gs_agenda_tele_medicina, gs_agenda.tipo_consulta as gs_agenda_tipo_consulta, gs_agenda.tipo_agenda as gs_agenda_tipo_agenda, gs_agenda.id_sala as gs_agenda_id_sala, gs_agenda.primera_consulta as gs_agenda_primera_consulta, gs_agenda.enlace_meets as gs_agenda_enlace_meets, gs_agenda.valor_consulta as gs_agenda_valor_consulta, str_replace (convert(char(10),gs_agenda.hora_llegada,102), '.', '-') + ' ' + convert(char(8),gs_agenda.hora_llegada,20), gs_agenda.info_consulta as gs_agenda_info_consulta, gs_agenda.mail_reminder as gs_agenda_mail_reminder, gs_consulta.id_consulta as gs_consulta_id_consulta, gs_consulta.cita as gs_consulta_cita, gs_consulta.consulta as gs_consulta_consulta, gs_consulta.control as gs_consulta_control, str_replace (convert(char(10),gs_consulta.fecha,102), '.', '-') + ' ' + convert(char(8),gs_consulta.fecha,20), gs_consulta.departamento as gs_consulta_departamento, gs_consulta.ciudad as gs_consulta_ciudad, gs_consulta.nombre_ac as gs_consulta_nombre_ac, gs_consulta.parentesco_ac as gs_consulta_parentesco_ac, gs_consulta.responsable_ac as gs_consulta_responsable_ac, gs_consulta.telefono_ac as gs_consulta_telefono_ac, gs_consulta.codigo_consulta as gs_consulta_codigo_consulta, gs_consulta.finalidad_consulta as gs_consulta_finalidad_consulta, gs_consulta.causa_externa as gs_consulta_causa_externa, gs_consulta.edad as gs_consulta_edad, gs_consulta.motivo_consulta as gs_consulta_motivo_consulta, gs_consulta.enf_actual as gs_consulta_enf_actual, gs_consulta.origen_enfermedad as gs_consulta_origen_enfermedad, gs_consulta.lab_tipo_consulta as gs_consulta_lab_tipo_consulta, gs_consulta.lab_aptitud_especifica as cmp_maior_30_1, gs_consulta.lab_empresa as gs_consulta_lab_empresa, gs_consulta.lab_cargo as gs_consulta_lab_cargo, gs_consulta.lab_paraclinicos as gs_consulta_lab_paraclinicos, gs_consulta.temperatura as gs_consulta_temperatura, gs_consulta.presion_sistolica as gs_consulta_presion_sistolica, gs_consulta.presion_diastolica as gs_consulta_presion_diastolica, gs_consulta.saturometria as gs_consulta_saturometria, gs_consulta.frec_respiratoria as gs_consulta_frec_respiratoria, gs_consulta.frec_cardiaca as gs_consulta_frec_cardiaca, gs_consulta.talla as gs_consulta_talla, gs_consulta.peso as gs_consulta_peso, gs_consulta.imc as gs_consulta_imc, gs_consulta.hallazgos as gs_consulta_hallazgos, gs_consulta.sist_osteo as gs_consulta_sist_osteo, gs_consulta.sist_neuro as gs_consulta_sist_neuro, gs_consulta.sist_respiratorio as gs_consulta_sist_respiratorio, gs_consulta.sist_gastro as gs_consulta_sist_gastro, gs_consulta.sist_cardio as gs_consulta_sist_cardio, gs_consulta.sist_endo as gs_consulta_sist_endo, gs_consulta.sist_hema as gs_consulta_sist_hema, gs_consulta.sist_renal as gs_consulta_sist_renal, gs_consulta.sist_otros as gs_consulta_sist_otros, gs_consulta.analisis as gs_consulta_analisis, gs_consulta.recomendaciones as gs_consulta_recomendaciones, gs_consulta.dias_incapacidad as gs_consulta_dias_incapacidad, str_replace (convert(char(10),gs_consulta.fecha_incap,102), '.', '-') + ' ' + convert(char(8),gs_consulta.fecha_incap,20), gs_consulta.telemedicina as gs_consulta_telemedicina, gs_consulta.estado as gs_consulta_estado, gs_consulta.id_portafolio as gs_consulta_id_portafolio, gs_consulta.convenio as gs_consulta_convenio, gs_consulta.remision as gs_consulta_remision, gs_consulta.np_inicio_curso as gs_consulta_np_inicio_curso, gs_consulta.np_episodios as gs_consulta_np_episodios, gs_consulta.np_factores as gs_consulta_np_factores, gs_consulta.np_personalidad as gs_consulta_np_personalidad, gs_consulta.np_filosofia as gs_consulta_np_filosofia from " . $this->Ini->nm_tabela; 
   } 
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql)) 
   { 
       $nmgp_select = "SELECT clientes.id_cliente as clientes_id_cliente, clientes.tipo as clientes_tipo, clientes.tipo_identi as clientes_tipo_identi, clientes.identificacion as clientes_identificacion, clientes.primer_nom as clientes_primer_nom, clientes.segundo_nom as clientes_segundo_nom, clientes.primer_apell as clientes_primer_apell, clientes.segundo_apell as clientes_segundo_apell, clientes.razon_social as clientes_razon_social, clientes.nombre_comer as clientes_nombre_comer, clientes.direccion as clientes_direccion, clientes.departamento as clientes_departamento, clientes.municipio as clientes_municipio, clientes.telefono as clientes_telefono, clientes.mail as clientes_mail, clientes.actividad_eco as clientes_actividad_eco, clientes.act_inac as clientes_act_inac, clientes.regimen as clientes_regimen, clientes.impuestos as clientes_impuestos, clientes.dscto_pago as clientes_dscto_pago, clientes.cupo as clientes_cupo, clientes.plazo as clientes_plazo, clientes.cod_fidelizar as clientes_cod_fidelizar, clientes.digito_verifica as clientes_digito_verifica, clientes.asesor as clientes_asesor, clientes.celular as clientes_celular, clientes.referido_por as clientes_referido_por, clientes.celular_referido as clientes_celular_referido, convert(char(23),clientes.exp_licencia,121), convert(char(23),clientes.vence_licencia,121), clientes.tarjeta_control as clientes_tarjeta_control, clientes.tipocuenta as clientes_tipocuenta, clientes.conductor as clientes_conductor, clientes.sinanimodelucro as clientes_sinanimodelucro, clientes.exento_iva as clientes_exento_iva, clientes.zona as clientes_zona, convert(char(23),clientes.fecha_ingreso,121), clientes.sexo as clientes_sexo, convert(char(23),clientes.fecha_nacimiento,121), clientes.estado_civil as clientes_estado_civil, clientes.aplica_aiu as clientes_aplica_aiu, clientes.admon_aiu as clientes_admon_aiu, clientes.imprev_aiu as clientes_imprev_aiu, clientes.utilidad_aiu as clientes_utilidad_aiu, clientes.iva_aiu as clientes_iva_aiu, clientes.reteiva_aiu as clientes_reteiva_aiu, clientes.compra_aiu as clientes_compra_aiu, clientes.obligaciones as clientes_obligaciones, clientes.tributos as clientes_tributos, clientes.zona_postal as clientes_zona_postal, clientes.usuario as clientes_usuario, clientes.pais as clientes_pais, clientes.id_mandante as clientes_id_mandante, clientes.grupo_sanguineo_gs as clientes_grupo_sanguineo_gs, clientes.tipo_usuario_gs as clientes_tipo_usuario_gs, clientes.nivel_estudio_gs as clientes_nivel_estudio_gs, clientes.ocupacion_gs as clientes_ocupacion_gs, clientes.eps_gs as clientes_eps_gs, clientes.fondo_pensiones_gs as clientes_fondo_pensiones_gs, clientes.arl_gs as clientes_arl_gs, clientes.pais_nacimiento_gs as clientes_pais_nacimiento_gs, clientes.dep_nacimiento_gs as clientes_dep_nacimiento_gs, clientes.mun_nacimiento_gs as clientes_mun_nacimiento_gs, clientes.contactoemergencia_gs as clientes_contactoemergencia_gs, clientes.tel_contacto_gs as clientes_tel_contacto_gs, clientes.foto_gs as clientes_foto_gs, clientes.lista_precios as clientes_lista_precios, clientes.tipo_asesor as clientes_tipo_asesor, clientes.asesor_int as clientes_asesor_int, clientes.new_dsctopp as clientes_new_dsctopp, clientes.fl_centro_costo as clientes_fl_centro_costo, clientes.apl_puntos as clientes_apl_puntos, clientes.pass as clientes_pass, clientes.enviar_saldos as clientes_enviar_saldos, clientes.profesion_id as clientes_profesion_id, clientes.corregimiento_vereda as clientes_corregimiento_vereda, gs_agenda.id as gs_agenda_id, gs_agenda.title as gs_agenda_title, gs_agenda.description as gs_agenda_description, convert(char(23),gs_agenda.start_date,121), convert(char(23),gs_agenda.start_time,121), convert(char(23),gs_agenda.end_date,121), convert(char(23),gs_agenda.end_time,121), gs_agenda.recurrence as gs_agenda_recurrence, gs_agenda.period as gs_agenda_period, gs_agenda.tipo_cita as gs_agenda_tipo_cita, gs_agenda.id_medico as gs_agenda_id_medico, gs_agenda.id_paciente as gs_agenda_id_paciente, gs_agenda.estado_cita as gs_agenda_estado_cita, convert(char(23),gs_agenda.fecha_solicitud,121), convert(char(23),gs_agenda.fecha_asign_req,121), gs_agenda.diff_req_asign as gs_agenda_diff_req_asign, gs_agenda.dif_sol_asign as gs_agenda_dif_sol_asign, gs_agenda.reminder as gs_agenda_reminder, gs_agenda.category as gs_agenda_category, gs_agenda.id_api as gs_agenda_id_api, gs_agenda.id_event_google as gs_agenda_id_event_google, gs_agenda.recur_info as gs_agenda_recur_info, gs_agenda.event_color as gs_agenda_event_color, gs_agenda.creator as gs_agenda_creator, gs_agenda.remitido_por as gs_agenda_remitido_por, gs_agenda.tele_medicina as gs_agenda_tele_medicina, gs_agenda.tipo_consulta as gs_agenda_tipo_consulta, gs_agenda.tipo_agenda as gs_agenda_tipo_agenda, gs_agenda.id_sala as gs_agenda_id_sala, gs_agenda.primera_consulta as gs_agenda_primera_consulta, gs_agenda.enlace_meets as gs_agenda_enlace_meets, gs_agenda.valor_consulta as gs_agenda_valor_consulta, convert(char(23),gs_agenda.hora_llegada,121), gs_agenda.info_consulta as gs_agenda_info_consulta, gs_agenda.mail_reminder as gs_agenda_mail_reminder, gs_consulta.id_consulta as gs_consulta_id_consulta, gs_consulta.cita as gs_consulta_cita, gs_consulta.consulta as gs_consulta_consulta, gs_consulta.control as gs_consulta_control, convert(char(23),gs_consulta.fecha,121), gs_consulta.departamento as gs_consulta_departamento, gs_consulta.ciudad as gs_consulta_ciudad, gs_consulta.nombre_ac as gs_consulta_nombre_ac, gs_consulta.parentesco_ac as gs_consulta_parentesco_ac, gs_consulta.responsable_ac as gs_consulta_responsable_ac, gs_consulta.telefono_ac as gs_consulta_telefono_ac, gs_consulta.codigo_consulta as gs_consulta_codigo_consulta, gs_consulta.finalidad_consulta as gs_consulta_finalidad_consulta, gs_consulta.causa_externa as gs_consulta_causa_externa, gs_consulta.edad as gs_consulta_edad, gs_consulta.motivo_consulta as gs_consulta_motivo_consulta, gs_consulta.enf_actual as gs_consulta_enf_actual, gs_consulta.origen_enfermedad as gs_consulta_origen_enfermedad, gs_consulta.lab_tipo_consulta as gs_consulta_lab_tipo_consulta, gs_consulta.lab_aptitud_especifica as cmp_maior_30_1, gs_consulta.lab_empresa as gs_consulta_lab_empresa, gs_consulta.lab_cargo as gs_consulta_lab_cargo, gs_consulta.lab_paraclinicos as gs_consulta_lab_paraclinicos, gs_consulta.temperatura as gs_consulta_temperatura, gs_consulta.presion_sistolica as gs_consulta_presion_sistolica, gs_consulta.presion_diastolica as gs_consulta_presion_diastolica, gs_consulta.saturometria as gs_consulta_saturometria, gs_consulta.frec_respiratoria as gs_consulta_frec_respiratoria, gs_consulta.frec_cardiaca as gs_consulta_frec_cardiaca, gs_consulta.talla as gs_consulta_talla, gs_consulta.peso as gs_consulta_peso, gs_consulta.imc as gs_consulta_imc, gs_consulta.hallazgos as gs_consulta_hallazgos, gs_consulta.sist_osteo as gs_consulta_sist_osteo, gs_consulta.sist_neuro as gs_consulta_sist_neuro, gs_consulta.sist_respiratorio as gs_consulta_sist_respiratorio, gs_consulta.sist_gastro as gs_consulta_sist_gastro, gs_consulta.sist_cardio as gs_consulta_sist_cardio, gs_consulta.sist_endo as gs_consulta_sist_endo, gs_consulta.sist_hema as gs_consulta_sist_hema, gs_consulta.sist_renal as gs_consulta_sist_renal, gs_consulta.sist_otros as gs_consulta_sist_otros, gs_consulta.analisis as gs_consulta_analisis, gs_consulta.recomendaciones as gs_consulta_recomendaciones, gs_consulta.dias_incapacidad as gs_consulta_dias_incapacidad, convert(char(23),gs_consulta.fecha_incap,121), gs_consulta.telemedicina as gs_consulta_telemedicina, gs_consulta.estado as gs_consulta_estado, gs_consulta.id_portafolio as gs_consulta_id_portafolio, gs_consulta.convenio as gs_consulta_convenio, gs_consulta.remision as gs_consulta_remision, gs_consulta.np_inicio_curso as gs_consulta_np_inicio_curso, gs_consulta.np_episodios as gs_consulta_np_episodios, gs_consulta.np_factores as gs_consulta_np_factores, gs_consulta.np_personalidad as gs_consulta_np_personalidad, gs_consulta.np_filosofia as gs_consulta_np_filosofia from " . $this->Ini->nm_tabela; 
   } 
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle)) 
   { 
       $nmgp_select = "SELECT clientes.id_cliente as clientes_id_cliente, clientes.tipo as clientes_tipo, clientes.tipo_identi as clientes_tipo_identi, clientes.identificacion as clientes_identificacion, clientes.primer_nom as clientes_primer_nom, clientes.segundo_nom as clientes_segundo_nom, clientes.primer_apell as clientes_primer_apell, clientes.segundo_apell as clientes_segundo_apell, clientes.razon_social as clientes_razon_social, clientes.nombre_comer as clientes_nombre_comer, clientes.direccion as clientes_direccion, clientes.departamento as clientes_departamento, clientes.municipio as clientes_municipio, clientes.telefono as clientes_telefono, clientes.mail as clientes_mail, clientes.actividad_eco as clientes_actividad_eco, clientes.act_inac as clientes_act_inac, clientes.regimen as clientes_regimen, clientes.impuestos as clientes_impuestos, clientes.dscto_pago as clientes_dscto_pago, clientes.cupo as clientes_cupo, clientes.plazo as clientes_plazo, clientes.cod_fidelizar as clientes_cod_fidelizar, clientes.digito_verifica as clientes_digito_verifica, clientes.asesor as clientes_asesor, clientes.celular as clientes_celular, clientes.referido_por as clientes_referido_por, clientes.celular_referido as clientes_celular_referido, clientes.exp_licencia as clientes_exp_licencia, clientes.vence_licencia as clientes_vence_licencia, clientes.tarjeta_control as clientes_tarjeta_control, clientes.tipocuenta as clientes_tipocuenta, clientes.conductor as clientes_conductor, clientes.sinanimodelucro as clientes_sinanimodelucro, clientes.exento_iva as clientes_exento_iva, clientes.zona as clientes_zona, clientes.fecha_ingreso as clientes_fecha_ingreso, clientes.sexo as clientes_sexo, clientes.fecha_nacimiento as clientes_fecha_nacimiento, clientes.estado_civil as clientes_estado_civil, clientes.aplica_aiu as clientes_aplica_aiu, clientes.admon_aiu as clientes_admon_aiu, clientes.imprev_aiu as clientes_imprev_aiu, clientes.utilidad_aiu as clientes_utilidad_aiu, clientes.iva_aiu as clientes_iva_aiu, clientes.reteiva_aiu as clientes_reteiva_aiu, clientes.compra_aiu as clientes_compra_aiu, clientes.obligaciones as clientes_obligaciones, clientes.tributos as clientes_tributos, clientes.zona_postal as clientes_zona_postal, clientes.usuario as clientes_usuario, clientes.pais as clientes_pais, clientes.id_mandante as clientes_id_mandante, clientes.grupo_sanguineo_gs as clientes_grupo_sanguineo_gs, clientes.tipo_usuario_gs as clientes_tipo_usuario_gs, clientes.nivel_estudio_gs as clientes_nivel_estudio_gs, clientes.ocupacion_gs as clientes_ocupacion_gs, clientes.eps_gs as clientes_eps_gs, clientes.fondo_pensiones_gs as clientes_fondo_pensiones_gs, clientes.arl_gs as clientes_arl_gs, clientes.pais_nacimiento_gs as clientes_pais_nacimiento_gs, clientes.dep_nacimiento_gs as clientes_dep_nacimiento_gs, clientes.mun_nacimiento_gs as clientes_mun_nacimiento_gs, clientes.contactoemergencia_gs as clientes_contactoemergencia_gs, clientes.tel_contacto_gs as clientes_tel_contacto_gs, clientes.foto_gs as clientes_foto_gs, clientes.lista_precios as clientes_lista_precios, clientes.tipo_asesor as clientes_tipo_asesor, clientes.asesor_int as clientes_asesor_int, clientes.new_dsctopp as clientes_new_dsctopp, clientes.fl_centro_costo as clientes_fl_centro_costo, clientes.apl_puntos as clientes_apl_puntos, clientes.pass as clientes_pass, clientes.enviar_saldos as clientes_enviar_saldos, clientes.profesion_id as clientes_profesion_id, clientes.corregimiento_vereda as clientes_corregimiento_vereda, gs_agenda.id as gs_agenda_id, gs_agenda.title as gs_agenda_title, gs_agenda.description as gs_agenda_description, gs_agenda.start_date as gs_agenda_start_date, gs_agenda.start_time as gs_agenda_start_time, gs_agenda.end_date as gs_agenda_end_date, gs_agenda.end_time as gs_agenda_end_time, gs_agenda.recurrence as gs_agenda_recurrence, gs_agenda.period as gs_agenda_period, gs_agenda.tipo_cita as gs_agenda_tipo_cita, gs_agenda.id_medico as gs_agenda_id_medico, gs_agenda.id_paciente as gs_agenda_id_paciente, gs_agenda.estado_cita as gs_agenda_estado_cita, gs_agenda.fecha_solicitud as gs_agenda_fecha_solicitud, gs_agenda.fecha_asign_req as gs_agenda_fecha_asign_req, gs_agenda.diff_req_asign as gs_agenda_diff_req_asign, gs_agenda.dif_sol_asign as gs_agenda_dif_sol_asign, gs_agenda.reminder as gs_agenda_reminder, gs_agenda.category as gs_agenda_category, gs_agenda.id_api as gs_agenda_id_api, gs_agenda.id_event_google as gs_agenda_id_event_google, gs_agenda.recur_info as gs_agenda_recur_info, gs_agenda.event_color as gs_agenda_event_color, gs_agenda.creator as gs_agenda_creator, gs_agenda.remitido_por as gs_agenda_remitido_por, gs_agenda.tele_medicina as gs_agenda_tele_medicina, gs_agenda.tipo_consulta as gs_agenda_tipo_consulta, gs_agenda.tipo_agenda as gs_agenda_tipo_agenda, gs_agenda.id_sala as gs_agenda_id_sala, gs_agenda.primera_consulta as gs_agenda_primera_consulta, gs_agenda.enlace_meets as gs_agenda_enlace_meets, gs_agenda.valor_consulta as gs_agenda_valor_consulta, gs_agenda.hora_llegada as gs_agenda_hora_llegada, gs_agenda.info_consulta as gs_agenda_info_consulta, gs_agenda.mail_reminder as gs_agenda_mail_reminder, gs_consulta.id_consulta as gs_consulta_id_consulta, gs_consulta.cita as gs_consulta_cita, gs_consulta.consulta as gs_consulta_consulta, gs_consulta.control as gs_consulta_control, gs_consulta.fecha as gs_consulta_fecha, gs_consulta.departamento as gs_consulta_departamento, gs_consulta.ciudad as gs_consulta_ciudad, gs_consulta.nombre_ac as gs_consulta_nombre_ac, gs_consulta.parentesco_ac as gs_consulta_parentesco_ac, gs_consulta.responsable_ac as gs_consulta_responsable_ac, gs_consulta.telefono_ac as gs_consulta_telefono_ac, gs_consulta.codigo_consulta as gs_consulta_codigo_consulta, gs_consulta.finalidad_consulta as gs_consulta_finalidad_consulta, gs_consulta.causa_externa as gs_consulta_causa_externa, gs_consulta.edad as gs_consulta_edad, gs_consulta.motivo_consulta as gs_consulta_motivo_consulta, gs_consulta.enf_actual as gs_consulta_enf_actual, gs_consulta.origen_enfermedad as gs_consulta_origen_enfermedad, gs_consulta.lab_tipo_consulta as gs_consulta_lab_tipo_consulta, gs_consulta.lab_aptitud_especifica as cmp_maior_30_1, gs_consulta.lab_empresa as gs_consulta_lab_empresa, gs_consulta.lab_cargo as gs_consulta_lab_cargo, gs_consulta.lab_paraclinicos as gs_consulta_lab_paraclinicos, gs_consulta.temperatura as gs_consulta_temperatura, gs_consulta.presion_sistolica as gs_consulta_presion_sistolica, gs_consulta.presion_diastolica as gs_consulta_presion_diastolica, gs_consulta.saturometria as gs_consulta_saturometria, gs_consulta.frec_respiratoria as gs_consulta_frec_respiratoria, gs_consulta.frec_cardiaca as gs_consulta_frec_cardiaca, gs_consulta.talla as gs_consulta_talla, gs_consulta.peso as gs_consulta_peso, gs_consulta.imc as gs_consulta_imc, gs_consulta.hallazgos as gs_consulta_hallazgos, gs_consulta.sist_osteo as gs_consulta_sist_osteo, gs_consulta.sist_neuro as gs_consulta_sist_neuro, gs_consulta.sist_respiratorio as gs_consulta_sist_respiratorio, gs_consulta.sist_gastro as gs_consulta_sist_gastro, gs_consulta.sist_cardio as gs_consulta_sist_cardio, gs_consulta.sist_endo as gs_consulta_sist_endo, gs_consulta.sist_hema as gs_consulta_sist_hema, gs_consulta.sist_renal as gs_consulta_sist_renal, gs_consulta.sist_otros as gs_consulta_sist_otros, gs_consulta.analisis as gs_consulta_analisis, gs_consulta.recomendaciones as gs_consulta_recomendaciones, gs_consulta.dias_incapacidad as gs_consulta_dias_incapacidad, gs_consulta.fecha_incap as gs_consulta_fecha_incap, gs_consulta.telemedicina as gs_consulta_telemedicina, gs_consulta.estado as gs_consulta_estado, gs_consulta.id_portafolio as gs_consulta_id_portafolio, gs_consulta.convenio as gs_consulta_convenio, gs_consulta.remision as gs_consulta_remision, gs_consulta.np_inicio_curso as gs_consulta_np_inicio_curso, gs_consulta.np_episodios as gs_consulta_np_episodios, gs_consulta.np_factores as gs_consulta_np_factores, gs_consulta.np_personalidad as gs_consulta_np_personalidad, gs_consulta.np_filosofia as gs_consulta_np_filosofia from " . $this->Ini->nm_tabela; 
   } 
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix)) 
   { 
       $nmgp_select = "SELECT clientes.id_cliente as clientes_id_cliente, clientes.tipo as clientes_tipo, clientes.tipo_identi as clientes_tipo_identi, clientes.identificacion as clientes_identificacion, clientes.primer_nom as clientes_primer_nom, clientes.segundo_nom as clientes_segundo_nom, clientes.primer_apell as clientes_primer_apell, clientes.segundo_apell as clientes_segundo_apell, clientes.razon_social as clientes_razon_social, clientes.nombre_comer as clientes_nombre_comer, clientes.direccion as clientes_direccion, clientes.departamento as clientes_departamento, clientes.municipio as clientes_municipio, clientes.telefono as clientes_telefono, clientes.mail as clientes_mail, clientes.actividad_eco as clientes_actividad_eco, clientes.act_inac as clientes_act_inac, clientes.regimen as clientes_regimen, clientes.impuestos as clientes_impuestos, clientes.dscto_pago as clientes_dscto_pago, clientes.cupo as clientes_cupo, clientes.plazo as clientes_plazo, clientes.cod_fidelizar as clientes_cod_fidelizar, clientes.digito_verifica as clientes_digito_verifica, clientes.asesor as clientes_asesor, clientes.celular as clientes_celular, clientes.referido_por as clientes_referido_por, clientes.celular_referido as clientes_celular_referido, EXTEND(clientes.exp_licencia, YEAR TO DAY), EXTEND(clientes.vence_licencia, YEAR TO DAY), clientes.tarjeta_control as clientes_tarjeta_control, clientes.tipocuenta as clientes_tipocuenta, clientes.conductor as clientes_conductor, clientes.sinanimodelucro as clientes_sinanimodelucro, clientes.exento_iva as clientes_exento_iva, clientes.zona as clientes_zona, EXTEND(clientes.fecha_ingreso, YEAR TO DAY), clientes.sexo as clientes_sexo, EXTEND(clientes.fecha_nacimiento, YEAR TO DAY), clientes.estado_civil as clientes_estado_civil, clientes.aplica_aiu as clientes_aplica_aiu, clientes.admon_aiu as clientes_admon_aiu, clientes.imprev_aiu as clientes_imprev_aiu, clientes.utilidad_aiu as clientes_utilidad_aiu, clientes.iva_aiu as clientes_iva_aiu, clientes.reteiva_aiu as clientes_reteiva_aiu, clientes.compra_aiu as clientes_compra_aiu, clientes.obligaciones as clientes_obligaciones, clientes.tributos as clientes_tributos, clientes.zona_postal as clientes_zona_postal, clientes.usuario as clientes_usuario, clientes.pais as clientes_pais, clientes.id_mandante as clientes_id_mandante, clientes.grupo_sanguineo_gs as clientes_grupo_sanguineo_gs, clientes.tipo_usuario_gs as clientes_tipo_usuario_gs, clientes.nivel_estudio_gs as clientes_nivel_estudio_gs, clientes.ocupacion_gs as clientes_ocupacion_gs, clientes.eps_gs as clientes_eps_gs, clientes.fondo_pensiones_gs as clientes_fondo_pensiones_gs, clientes.arl_gs as clientes_arl_gs, clientes.pais_nacimiento_gs as clientes_pais_nacimiento_gs, clientes.dep_nacimiento_gs as clientes_dep_nacimiento_gs, clientes.mun_nacimiento_gs as clientes_mun_nacimiento_gs, clientes.contactoemergencia_gs as clientes_contactoemergencia_gs, clientes.tel_contacto_gs as clientes_tel_contacto_gs, clientes.foto_gs as clientes_foto_gs, clientes.lista_precios as clientes_lista_precios, clientes.tipo_asesor as clientes_tipo_asesor, clientes.asesor_int as clientes_asesor_int, clientes.new_dsctopp as clientes_new_dsctopp, clientes.fl_centro_costo as clientes_fl_centro_costo, clientes.apl_puntos as clientes_apl_puntos, clientes.pass as clientes_pass, clientes.enviar_saldos as clientes_enviar_saldos, clientes.profesion_id as clientes_profesion_id, clientes.corregimiento_vereda as clientes_corregimiento_vereda, gs_agenda.id as gs_agenda_id, gs_agenda.title as gs_agenda_title, gs_agenda.description as gs_agenda_description, EXTEND(gs_agenda.start_date, YEAR TO DAY), gs_agenda.start_time as gs_agenda_start_time, EXTEND(gs_agenda.end_date, YEAR TO DAY), gs_agenda.end_time as gs_agenda_end_time, gs_agenda.recurrence as gs_agenda_recurrence, gs_agenda.period as gs_agenda_period, gs_agenda.tipo_cita as gs_agenda_tipo_cita, gs_agenda.id_medico as gs_agenda_id_medico, gs_agenda.id_paciente as gs_agenda_id_paciente, gs_agenda.estado_cita as gs_agenda_estado_cita, EXTEND(gs_agenda.fecha_solicitud, YEAR TO DAY), EXTEND(gs_agenda.fecha_asign_req, YEAR TO DAY), gs_agenda.diff_req_asign as gs_agenda_diff_req_asign, gs_agenda.dif_sol_asign as gs_agenda_dif_sol_asign, gs_agenda.reminder as gs_agenda_reminder, gs_agenda.category as gs_agenda_category, gs_agenda.id_api as gs_agenda_id_api, gs_agenda.id_event_google as gs_agenda_id_event_google, gs_agenda.recur_info as gs_agenda_recur_info, gs_agenda.event_color as gs_agenda_event_color, gs_agenda.creator as gs_agenda_creator, gs_agenda.remitido_por as gs_agenda_remitido_por, gs_agenda.tele_medicina as gs_agenda_tele_medicina, gs_agenda.tipo_consulta as gs_agenda_tipo_consulta, gs_agenda.tipo_agenda as gs_agenda_tipo_agenda, gs_agenda.id_sala as gs_agenda_id_sala, gs_agenda.primera_consulta as gs_agenda_primera_consulta, gs_agenda.enlace_meets as gs_agenda_enlace_meets, gs_agenda.valor_consulta as gs_agenda_valor_consulta, gs_agenda.hora_llegada as gs_agenda_hora_llegada, gs_agenda.info_consulta as gs_agenda_info_consulta, gs_agenda.mail_reminder as gs_agenda_mail_reminder, gs_consulta.id_consulta as gs_consulta_id_consulta, gs_consulta.cita as gs_consulta_cita, gs_consulta.consulta as gs_consulta_consulta, gs_consulta.control as gs_consulta_control, EXTEND(gs_consulta.fecha, YEAR TO FRACTION), gs_consulta.departamento as gs_consulta_departamento, gs_consulta.ciudad as gs_consulta_ciudad, gs_consulta.nombre_ac as gs_consulta_nombre_ac, gs_consulta.parentesco_ac as gs_consulta_parentesco_ac, gs_consulta.responsable_ac as gs_consulta_responsable_ac, gs_consulta.telefono_ac as gs_consulta_telefono_ac, gs_consulta.codigo_consulta as gs_consulta_codigo_consulta, gs_consulta.finalidad_consulta as gs_consulta_finalidad_consulta, gs_consulta.causa_externa as gs_consulta_causa_externa, gs_consulta.edad as gs_consulta_edad, gs_consulta.motivo_consulta as gs_consulta_motivo_consulta, gs_consulta.enf_actual as gs_consulta_enf_actual, gs_consulta.origen_enfermedad as gs_consulta_origen_enfermedad, gs_consulta.lab_tipo_consulta as gs_consulta_lab_tipo_consulta, gs_consulta.lab_aptitud_especifica as cmp_maior_30_1, gs_consulta.lab_empresa as gs_consulta_lab_empresa, gs_consulta.lab_cargo as gs_consulta_lab_cargo, gs_consulta.lab_paraclinicos as gs_consulta_lab_paraclinicos, gs_consulta.temperatura as gs_consulta_temperatura, gs_consulta.presion_sistolica as gs_consulta_presion_sistolica, gs_consulta.presion_diastolica as gs_consulta_presion_diastolica, gs_consulta.saturometria as gs_consulta_saturometria, gs_consulta.frec_respiratoria as gs_consulta_frec_respiratoria, gs_consulta.frec_cardiaca as gs_consulta_frec_cardiaca, gs_consulta.talla as gs_consulta_talla, gs_consulta.peso as gs_consulta_peso, gs_consulta.imc as gs_consulta_imc, gs_consulta.hallazgos as gs_consulta_hallazgos, gs_consulta.sist_osteo as gs_consulta_sist_osteo, gs_consulta.sist_neuro as gs_consulta_sist_neuro, gs_consulta.sist_respiratorio as gs_consulta_sist_respiratorio, gs_consulta.sist_gastro as gs_consulta_sist_gastro, gs_consulta.sist_cardio as gs_consulta_sist_cardio, gs_consulta.sist_endo as gs_consulta_sist_endo, gs_consulta.sist_hema as gs_consulta_sist_hema, gs_consulta.sist_renal as gs_consulta_sist_renal, gs_consulta.sist_otros as gs_consulta_sist_otros, gs_consulta.analisis as gs_consulta_analisis, gs_consulta.recomendaciones as gs_consulta_recomendaciones, gs_consulta.dias_incapacidad as gs_consulta_dias_incapacidad, EXTEND(gs_consulta.fecha_incap, YEAR TO DAY), gs_consulta.telemedicina as gs_consulta_telemedicina, gs_consulta.estado as gs_consulta_estado, gs_consulta.id_portafolio as gs_consulta_id_portafolio, gs_consulta.convenio as gs_consulta_convenio, gs_consulta.remision as gs_consulta_remision, gs_consulta.np_inicio_curso as gs_consulta_np_inicio_curso, gs_consulta.np_episodios as gs_consulta_np_episodios, gs_consulta.np_factores as gs_consulta_np_factores, gs_consulta.np_personalidad as gs_consulta_np_personalidad, gs_consulta.np_filosofia as gs_consulta_np_filosofia from " . $this->Ini->nm_tabela; 
   } 
   else 
   { 
       $nmgp_select = "SELECT clientes.id_cliente as clientes_id_cliente, clientes.tipo as clientes_tipo, clientes.tipo_identi as clientes_tipo_identi, clientes.identificacion as clientes_identificacion, clientes.primer_nom as clientes_primer_nom, clientes.segundo_nom as clientes_segundo_nom, clientes.primer_apell as clientes_primer_apell, clientes.segundo_apell as clientes_segundo_apell, clientes.razon_social as clientes_razon_social, clientes.nombre_comer as clientes_nombre_comer, clientes.direccion as clientes_direccion, clientes.departamento as clientes_departamento, clientes.municipio as clientes_municipio, clientes.telefono as clientes_telefono, clientes.mail as clientes_mail, clientes.actividad_eco as clientes_actividad_eco, clientes.act_inac as clientes_act_inac, clientes.regimen as clientes_regimen, clientes.impuestos as clientes_impuestos, clientes.dscto_pago as clientes_dscto_pago, clientes.cupo as clientes_cupo, clientes.plazo as clientes_plazo, clientes.cod_fidelizar as clientes_cod_fidelizar, clientes.digito_verifica as clientes_digito_verifica, clientes.asesor as clientes_asesor, clientes.celular as clientes_celular, clientes.referido_por as clientes_referido_por, clientes.celular_referido as clientes_celular_referido, clientes.exp_licencia as clientes_exp_licencia, clientes.vence_licencia as clientes_vence_licencia, clientes.tarjeta_control as clientes_tarjeta_control, clientes.tipocuenta as clientes_tipocuenta, clientes.conductor as clientes_conductor, clientes.sinanimodelucro as clientes_sinanimodelucro, clientes.exento_iva as clientes_exento_iva, clientes.zona as clientes_zona, clientes.fecha_ingreso as clientes_fecha_ingreso, clientes.sexo as clientes_sexo, clientes.fecha_nacimiento as clientes_fecha_nacimiento, clientes.estado_civil as clientes_estado_civil, clientes.aplica_aiu as clientes_aplica_aiu, clientes.admon_aiu as clientes_admon_aiu, clientes.imprev_aiu as clientes_imprev_aiu, clientes.utilidad_aiu as clientes_utilidad_aiu, clientes.iva_aiu as clientes_iva_aiu, clientes.reteiva_aiu as clientes_reteiva_aiu, clientes.compra_aiu as clientes_compra_aiu, clientes.obligaciones as clientes_obligaciones, clientes.tributos as clientes_tributos, clientes.zona_postal as clientes_zona_postal, clientes.usuario as clientes_usuario, clientes.pais as clientes_pais, clientes.id_mandante as clientes_id_mandante, clientes.grupo_sanguineo_gs as clientes_grupo_sanguineo_gs, clientes.tipo_usuario_gs as clientes_tipo_usuario_gs, clientes.nivel_estudio_gs as clientes_nivel_estudio_gs, clientes.ocupacion_gs as clientes_ocupacion_gs, clientes.eps_gs as clientes_eps_gs, clientes.fondo_pensiones_gs as clientes_fondo_pensiones_gs, clientes.arl_gs as clientes_arl_gs, clientes.pais_nacimiento_gs as clientes_pais_nacimiento_gs, clientes.dep_nacimiento_gs as clientes_dep_nacimiento_gs, clientes.mun_nacimiento_gs as clientes_mun_nacimiento_gs, clientes.contactoemergencia_gs as clientes_contactoemergencia_gs, clientes.tel_contacto_gs as clientes_tel_contacto_gs, clientes.foto_gs as clientes_foto_gs, clientes.lista_precios as clientes_lista_precios, clientes.tipo_asesor as clientes_tipo_asesor, clientes.asesor_int as clientes_asesor_int, clientes.new_dsctopp as clientes_new_dsctopp, clientes.fl_centro_costo as clientes_fl_centro_costo, clientes.apl_puntos as clientes_apl_puntos, clientes.pass as clientes_pass, clientes.enviar_saldos as clientes_enviar_saldos, clientes.profesion_id as clientes_profesion_id, clientes.corregimiento_vereda as clientes_corregimiento_vereda, gs_agenda.id as gs_agenda_id, gs_agenda.title as gs_agenda_title, gs_agenda.description as gs_agenda_description, gs_agenda.start_date as gs_agenda_start_date, gs_agenda.start_time as gs_agenda_start_time, gs_agenda.end_date as gs_agenda_end_date, gs_agenda.end_time as gs_agenda_end_time, gs_agenda.recurrence as gs_agenda_recurrence, gs_agenda.period as gs_agenda_period, gs_agenda.tipo_cita as gs_agenda_tipo_cita, gs_agenda.id_medico as gs_agenda_id_medico, gs_agenda.id_paciente as gs_agenda_id_paciente, gs_agenda.estado_cita as gs_agenda_estado_cita, gs_agenda.fecha_solicitud as gs_agenda_fecha_solicitud, gs_agenda.fecha_asign_req as gs_agenda_fecha_asign_req, gs_agenda.diff_req_asign as gs_agenda_diff_req_asign, gs_agenda.dif_sol_asign as gs_agenda_dif_sol_asign, gs_agenda.reminder as gs_agenda_reminder, gs_agenda.category as gs_agenda_category, gs_agenda.id_api as gs_agenda_id_api, gs_agenda.id_event_google as gs_agenda_id_event_google, gs_agenda.recur_info as gs_agenda_recur_info, gs_agenda.event_color as gs_agenda_event_color, gs_agenda.creator as gs_agenda_creator, gs_agenda.remitido_por as gs_agenda_remitido_por, gs_agenda.tele_medicina as gs_agenda_tele_medicina, gs_agenda.tipo_consulta as gs_agenda_tipo_consulta, gs_agenda.tipo_agenda as gs_agenda_tipo_agenda, gs_agenda.id_sala as gs_agenda_id_sala, gs_agenda.primera_consulta as gs_agenda_primera_consulta, gs_agenda.enlace_meets as gs_agenda_enlace_meets, gs_agenda.valor_consulta as gs_agenda_valor_consulta, gs_agenda.hora_llegada as gs_agenda_hora_llegada, gs_agenda.info_consulta as gs_agenda_info_consulta, gs_agenda.mail_reminder as gs_agenda_mail_reminder, gs_consulta.id_consulta as gs_consulta_id_consulta, gs_consulta.cita as gs_consulta_cita, gs_consulta.consulta as gs_consulta_consulta, gs_consulta.control as gs_consulta_control, gs_consulta.fecha as gs_consulta_fecha, gs_consulta.departamento as gs_consulta_departamento, gs_consulta.ciudad as gs_consulta_ciudad, gs_consulta.nombre_ac as gs_consulta_nombre_ac, gs_consulta.parentesco_ac as gs_consulta_parentesco_ac, gs_consulta.responsable_ac as gs_consulta_responsable_ac, gs_consulta.telefono_ac as gs_consulta_telefono_ac, gs_consulta.codigo_consulta as gs_consulta_codigo_consulta, gs_consulta.finalidad_consulta as gs_consulta_finalidad_consulta, gs_consulta.causa_externa as gs_consulta_causa_externa, gs_consulta.edad as gs_consulta_edad, gs_consulta.motivo_consulta as gs_consulta_motivo_consulta, gs_consulta.enf_actual as gs_consulta_enf_actual, gs_consulta.origen_enfermedad as gs_consulta_origen_enfermedad, gs_consulta.lab_tipo_consulta as gs_consulta_lab_tipo_consulta, gs_consulta.lab_aptitud_especifica as cmp_maior_30_1, gs_consulta.lab_empresa as gs_consulta_lab_empresa, gs_consulta.lab_cargo as gs_consulta_lab_cargo, gs_consulta.lab_paraclinicos as gs_consulta_lab_paraclinicos, gs_consulta.temperatura as gs_consulta_temperatura, gs_consulta.presion_sistolica as gs_consulta_presion_sistolica, gs_consulta.presion_diastolica as gs_consulta_presion_diastolica, gs_consulta.saturometria as gs_consulta_saturometria, gs_consulta.frec_respiratoria as gs_consulta_frec_respiratoria, gs_consulta.frec_cardiaca as gs_consulta_frec_cardiaca, gs_consulta.talla as gs_consulta_talla, gs_consulta.peso as gs_consulta_peso, gs_consulta.imc as gs_consulta_imc, gs_consulta.hallazgos as gs_consulta_hallazgos, gs_consulta.sist_osteo as gs_consulta_sist_osteo, gs_consulta.sist_neuro as gs_consulta_sist_neuro, gs_consulta.sist_respiratorio as gs_consulta_sist_respiratorio, gs_consulta.sist_gastro as gs_consulta_sist_gastro, gs_consulta.sist_cardio as gs_consulta_sist_cardio, gs_consulta.sist_endo as gs_consulta_sist_endo, gs_consulta.sist_hema as gs_consulta_sist_hema, gs_consulta.sist_renal as gs_consulta_sist_renal, gs_consulta.sist_otros as gs_consulta_sist_otros, gs_consulta.analisis as gs_consulta_analisis, gs_consulta.recomendaciones as gs_consulta_recomendaciones, gs_consulta.dias_incapacidad as gs_consulta_dias_incapacidad, gs_consulta.fecha_incap as gs_consulta_fecha_incap, gs_consulta.telemedicina as gs_consulta_telemedicina, gs_consulta.estado as gs_consulta_estado, gs_consulta.id_portafolio as gs_consulta_id_portafolio, gs_consulta.convenio as gs_consulta_convenio, gs_consulta.remision as gs_consulta_remision, gs_consulta.np_inicio_curso as gs_consulta_np_inicio_curso, gs_consulta.np_episodios as gs_consulta_np_episodios, gs_consulta.np_factores as gs_consulta_np_factores, gs_consulta.np_personalidad as gs_consulta_np_personalidad, gs_consulta.np_filosofia as gs_consulta_np_filosofia from " . $this->Ini->nm_tabela; 
   } 
   $parms_det = explode("*PDet*", $_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['chave_det']) ; 
   foreach ($parms_det as $key => $cada_par)
   {
       $parms_det[$key] = $this->Db->qstr($parms_det[$key]);
       $parms_det[$key] = substr($parms_det[$key], 1, strlen($parms_det[$key]) - 2);
   } 
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nmgp_select .= " where  gs_consulta.lab_empresa = $parms_det[0] and gs_consulta.fecha = #$parms_det[1]# and clientes.identificacion = '$parms_det[2]' and clientes.razon_social = '$parms_det[3]' and clientes.sexo = $parms_det[4] and clientes.nivel_estudio_gs = $parms_det[5] and clientes.estado_civil = $parms_det[6] and clientes.grupo_sanguineo_gs = $parms_det[7] and clientes.eps_gs = $parms_det[8] and clientes.fondo_pensiones_gs = $parms_det[9] and gs_consulta.lab_cargo = '$parms_det[10]' and gs_consulta.lab_tipo_consulta = '$parms_det[11]' and gs_consulta.estado = $parms_det[12] and gs_agenda.category = $parms_det[13] and clientes.id_cliente = $parms_det[14] and clientes.tipo = $parms_det[15] and clientes.tipo_identi = $parms_det[16] and clientes.primer_nom = '$parms_det[17]' and clientes.segundo_nom = '$parms_det[18]' and gs_consulta.consulta = $parms_det[19] and gs_consulta.control = $parms_det[20]" ;  
   } 
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nmgp_select .= " where  gs_consulta.lab_empresa = $parms_det[0] and convert(char(23),gs_consulta.fecha,121) = '$parms_det[1]' and clientes.identificacion = '$parms_det[2]' and clientes.razon_social = '$parms_det[3]' and clientes.sexo = $parms_det[4] and clientes.nivel_estudio_gs = $parms_det[5] and clientes.estado_civil = $parms_det[6] and clientes.grupo_sanguineo_gs = $parms_det[7] and clientes.eps_gs = $parms_det[8] and clientes.fondo_pensiones_gs = $parms_det[9] and gs_consulta.lab_cargo = '$parms_det[10]' and gs_consulta.lab_tipo_consulta = '$parms_det[11]' and gs_consulta.estado = $parms_det[12] and gs_agenda.category = $parms_det[13] and clientes.id_cliente = $parms_det[14] and clientes.tipo = $parms_det[15] and clientes.tipo_identi = $parms_det[16] and clientes.primer_nom = '$parms_det[17]' and clientes.segundo_nom = '$parms_det[18]' and gs_consulta.consulta = $parms_det[19] and gs_consulta.control = $parms_det[20]" ;  
   } 
   else 
   { 
       $nmgp_select .= " where  gs_consulta.lab_empresa = $parms_det[0] and gs_consulta.fecha = " . $this->Ini->date_delim . $parms_det[1] . $this->Ini->date_delim1 . " and clientes.identificacion = '$parms_det[2]' and clientes.razon_social = '$parms_det[3]' and clientes.sexo = $parms_det[4] and clientes.nivel_estudio_gs = $parms_det[5] and clientes.estado_civil = $parms_det[6] and clientes.grupo_sanguineo_gs = $parms_det[7] and clientes.eps_gs = $parms_det[8] and clientes.fondo_pensiones_gs = $parms_det[9] and gs_consulta.lab_cargo = '$parms_det[10]' and gs_consulta.lab_tipo_consulta = '$parms_det[11]' and gs_consulta.estado = $parms_det[12] and gs_agenda.category = $parms_det[13] and clientes.id_cliente = $parms_det[14] and clientes.tipo = $parms_det[15] and clientes.tipo_identi = $parms_det[16] and clientes.primer_nom = '$parms_det[17]' and clientes.segundo_nom = '$parms_det[18]' and gs_consulta.consulta = $parms_det[19] and gs_consulta.control = $parms_det[20]" ;  
   } 
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nmgp_select; 
   $rs = $this->Db->Execute($nmgp_select) ; 
   if ($rs === false && !$rs->EOF && $GLOBALS["NM_ERRO_IBASE"] != 1) 
   { 
       $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
       exit ; 
   }  
   $this->clientes_id_cliente = $rs->fields[0] ;  
   $this->clientes_id_cliente = (string)$this->clientes_id_cliente;
   $this->clientes_tipo = $rs->fields[1] ;  
   $this->clientes_tipo = (string)$this->clientes_tipo;
   $this->clientes_tipo_identi = $rs->fields[2] ;  
   $this->clientes_tipo_identi = (string)$this->clientes_tipo_identi;
   $this->clientes_identificacion = $rs->fields[3] ;  
   $this->clientes_primer_nom = $rs->fields[4] ;  
   $this->clientes_segundo_nom = $rs->fields[5] ;  
   $this->clientes_primer_apell = $rs->fields[6] ;  
   $this->clientes_segundo_apell = $rs->fields[7] ;  
   $this->clientes_razon_social = $rs->fields[8] ;  
   $this->clientes_nombre_comer = $rs->fields[9] ;  
   $this->clientes_direccion = $rs->fields[10] ;  
   $this->clientes_departamento = $rs->fields[11] ;  
   $this->clientes_departamento = (string)$this->clientes_departamento;
   $this->clientes_municipio = $rs->fields[12] ;  
   $this->clientes_municipio = (string)$this->clientes_municipio;
   $this->clientes_telefono = $rs->fields[13] ;  
   $this->clientes_mail = $rs->fields[14] ;  
   $this->clientes_actividad_eco = $rs->fields[15] ;  
   $this->clientes_actividad_eco = (string)$this->clientes_actividad_eco;
   $this->clientes_act_inac = $rs->fields[16] ;  
   $this->clientes_act_inac = (string)$this->clientes_act_inac;
   $this->clientes_regimen = $rs->fields[17] ;  
   $this->clientes_regimen = (string)$this->clientes_regimen;
   $this->clientes_impuestos = $rs->fields[18] ;  
   $this->clientes_dscto_pago = $rs->fields[19] ;  
   $this->clientes_dscto_pago = str_replace(",", ".", $this->clientes_dscto_pago);
   $this->clientes_dscto_pago = (strpos(strtolower($this->clientes_dscto_pago), "e")) ? (float)$this->clientes_dscto_pago : $this->clientes_dscto_pago; 
   $this->clientes_dscto_pago = (string)$this->clientes_dscto_pago;
   $this->clientes_cupo = $rs->fields[20] ;  
   $this->clientes_cupo = str_replace(",", ".", $this->clientes_cupo);
   $this->clientes_cupo = (strpos(strtolower($this->clientes_cupo), "e")) ? (float)$this->clientes_cupo : $this->clientes_cupo; 
   $this->clientes_cupo = (string)$this->clientes_cupo;
   $this->clientes_plazo = $rs->fields[21] ;  
   $this->clientes_plazo = (string)$this->clientes_plazo;
   $this->clientes_cod_fidelizar = $rs->fields[22] ;  
   $this->clientes_digito_verifica = $rs->fields[23] ;  
   $this->clientes_asesor = $rs->fields[24] ;  
   $this->clientes_asesor = (string)$this->clientes_asesor;
   $this->clientes_celular = $rs->fields[25] ;  
   $this->clientes_referido_por = $rs->fields[26] ;  
   $this->clientes_celular_referido = $rs->fields[27] ;  
   $this->clientes_exp_licencia = $rs->fields[28] ;  
   $this->clientes_vence_licencia = $rs->fields[29] ;  
   $this->clientes_tarjeta_control = $rs->fields[30] ;  
   $this->clientes_tarjeta_control = (string)$this->clientes_tarjeta_control;
   $this->clientes_tipocuenta = $rs->fields[31] ;  
   $this->clientes_tipocuenta = (string)$this->clientes_tipocuenta;
   $this->clientes_conductor = $rs->fields[32] ;  
   $this->clientes_conductor = (string)$this->clientes_conductor;
   $this->clientes_sinanimodelucro = $rs->fields[33] ;  
   $this->clientes_sinanimodelucro = (string)$this->clientes_sinanimodelucro;
   $this->clientes_exento_iva = $rs->fields[34] ;  
   $this->clientes_exento_iva = (string)$this->clientes_exento_iva;
   $this->clientes_zona = $rs->fields[35] ;  
   $this->clientes_zona = (string)$this->clientes_zona;
   $this->clientes_fecha_ingreso = $rs->fields[36] ;  
   $this->clientes_sexo = $rs->fields[37] ;  
   $this->clientes_sexo = (string)$this->clientes_sexo;
   $this->clientes_fecha_nacimiento = $rs->fields[38] ;  
   $this->clientes_estado_civil = $rs->fields[39] ;  
   $this->clientes_estado_civil = (string)$this->clientes_estado_civil;
   $this->clientes_aplica_aiu = $rs->fields[40] ;  
   $this->clientes_aplica_aiu = (string)$this->clientes_aplica_aiu;
   $this->clientes_admon_aiu = $rs->fields[41] ;  
   $this->clientes_admon_aiu = str_replace(",", ".", $this->clientes_admon_aiu);
   $this->clientes_admon_aiu = (string)$this->clientes_admon_aiu;
   $this->clientes_imprev_aiu = $rs->fields[42] ;  
   $this->clientes_imprev_aiu = str_replace(",", ".", $this->clientes_imprev_aiu);
   $this->clientes_imprev_aiu = (string)$this->clientes_imprev_aiu;
   $this->clientes_utilidad_aiu = $rs->fields[43] ;  
   $this->clientes_utilidad_aiu = str_replace(",", ".", $this->clientes_utilidad_aiu);
   $this->clientes_utilidad_aiu = (string)$this->clientes_utilidad_aiu;
   $this->clientes_iva_aiu = $rs->fields[44] ;  
   $this->clientes_iva_aiu = (string)$this->clientes_iva_aiu;
   $this->clientes_reteiva_aiu = $rs->fields[45] ;  
   $this->clientes_reteiva_aiu = (string)$this->clientes_reteiva_aiu;
   $this->clientes_compra_aiu = $rs->fields[46] ;  
   $this->clientes_compra_aiu = (string)$this->clientes_compra_aiu;
   $this->clientes_obligaciones = $rs->fields[47] ;  
   $this->clientes_tributos = $rs->fields[48] ;  
   $this->clientes_zona_postal = $rs->fields[49] ;  
   $this->clientes_usuario = $rs->fields[50] ;  
   $this->clientes_pais = $rs->fields[51] ;  
   $this->clientes_pais = (string)$this->clientes_pais;
   $this->clientes_id_mandante = $rs->fields[52] ;  
   $this->clientes_id_mandante = (string)$this->clientes_id_mandante;
   $this->clientes_grupo_sanguineo_gs = $rs->fields[53] ;  
   $this->clientes_grupo_sanguineo_gs = (string)$this->clientes_grupo_sanguineo_gs;
   $this->clientes_tipo_usuario_gs = $rs->fields[54] ;  
   $this->clientes_tipo_usuario_gs = (string)$this->clientes_tipo_usuario_gs;
   $this->clientes_nivel_estudio_gs = $rs->fields[55] ;  
   $this->clientes_nivel_estudio_gs = (string)$this->clientes_nivel_estudio_gs;
   $this->clientes_ocupacion_gs = $rs->fields[56] ;  
   $this->clientes_eps_gs = $rs->fields[57] ;  
   $this->clientes_eps_gs = (string)$this->clientes_eps_gs;
   $this->clientes_fondo_pensiones_gs = $rs->fields[58] ;  
   $this->clientes_fondo_pensiones_gs = (string)$this->clientes_fondo_pensiones_gs;
   $this->clientes_arl_gs = $rs->fields[59] ;  
   $this->clientes_arl_gs = (string)$this->clientes_arl_gs;
   $this->clientes_pais_nacimiento_gs = $rs->fields[60] ;  
   $this->clientes_pais_nacimiento_gs = (string)$this->clientes_pais_nacimiento_gs;
   $this->clientes_dep_nacimiento_gs = $rs->fields[61] ;  
   $this->clientes_dep_nacimiento_gs = (string)$this->clientes_dep_nacimiento_gs;
   $this->clientes_mun_nacimiento_gs = $rs->fields[62] ;  
   $this->clientes_mun_nacimiento_gs = (string)$this->clientes_mun_nacimiento_gs;
   $this->clientes_contactoemergencia_gs = $rs->fields[63] ;  
   $this->clientes_tel_contacto_gs = $rs->fields[64] ;  
   $this->clientes_foto_gs = $rs->fields[65] ;  
   $this->clientes_lista_precios = $rs->fields[66] ;  
   $this->clientes_lista_precios = (string)$this->clientes_lista_precios;
   $this->clientes_tipo_asesor = $rs->fields[67] ;  
   $this->clientes_tipo_asesor = (string)$this->clientes_tipo_asesor;
   $this->clientes_asesor_int = $rs->fields[68] ;  
   $this->clientes_asesor_int = (string)$this->clientes_asesor_int;
   $this->clientes_new_dsctopp = $rs->fields[69] ;  
   $this->clientes_fl_centro_costo = $rs->fields[70] ;  
   $this->clientes_fl_centro_costo = (string)$this->clientes_fl_centro_costo;
   $this->clientes_apl_puntos = $rs->fields[71] ;  
   $this->clientes_apl_puntos = (string)$this->clientes_apl_puntos;
   $this->clientes_pass = $rs->fields[72] ;  
   $this->clientes_enviar_saldos = $rs->fields[73] ;  
   $this->clientes_enviar_saldos = (string)$this->clientes_enviar_saldos;
   $this->clientes_profesion_id = $rs->fields[74] ;  
   $this->clientes_profesion_id = (string)$this->clientes_profesion_id;
   $this->clientes_corregimiento_vereda = $rs->fields[75] ;  
   $this->clientes_corregimiento_vereda = (string)$this->clientes_corregimiento_vereda;
   $this->gs_agenda_id = $rs->fields[76] ;  
   $this->gs_agenda_id = (string)$this->gs_agenda_id;
   $this->gs_agenda_title = $rs->fields[77] ;  
   $this->gs_agenda_description = $rs->fields[78] ;  
   $this->gs_agenda_start_date = $rs->fields[79] ;  
   $this->gs_agenda_start_time = $rs->fields[80] ;  
   $this->gs_agenda_end_date = $rs->fields[81] ;  
   $this->gs_agenda_end_time = $rs->fields[82] ;  
   $this->gs_agenda_recurrence = $rs->fields[83] ;  
   $this->gs_agenda_period = $rs->fields[84] ;  
   $this->gs_agenda_tipo_cita = $rs->fields[85] ;  
   $this->gs_agenda_tipo_cita = (string)$this->gs_agenda_tipo_cita;
   $this->gs_agenda_id_medico = $rs->fields[86] ;  
   $this->gs_agenda_id_paciente = $rs->fields[87] ;  
   $this->gs_agenda_id_paciente = (string)$this->gs_agenda_id_paciente;
   $this->gs_agenda_estado_cita = $rs->fields[88] ;  
   $this->gs_agenda_estado_cita = (string)$this->gs_agenda_estado_cita;
   $this->gs_agenda_fecha_solicitud = $rs->fields[89] ;  
   $this->gs_agenda_fecha_asign_req = $rs->fields[90] ;  
   $this->gs_agenda_diff_req_asign = $rs->fields[91] ;  
   $this->gs_agenda_diff_req_asign = (string)$this->gs_agenda_diff_req_asign;
   $this->gs_agenda_dif_sol_asign = $rs->fields[92] ;  
   $this->gs_agenda_dif_sol_asign = (string)$this->gs_agenda_dif_sol_asign;
   $this->gs_agenda_reminder = $rs->fields[93] ;  
   $this->gs_agenda_category = $rs->fields[94] ;  
   $this->gs_agenda_category = (string)$this->gs_agenda_category;
   $this->gs_agenda_id_api = $rs->fields[95] ;  
   $this->gs_agenda_id_event_google = $rs->fields[96] ;  
   $this->gs_agenda_recur_info = $rs->fields[97] ;  
   $this->gs_agenda_event_color = $rs->fields[98] ;  
   $this->gs_agenda_creator = $rs->fields[99] ;  
   $this->gs_agenda_remitido_por = $rs->fields[100] ;  
   $this->gs_agenda_tele_medicina = $rs->fields[101] ;  
   $this->gs_agenda_tele_medicina = (string)$this->gs_agenda_tele_medicina;
   $this->gs_agenda_tipo_consulta = $rs->fields[102] ;  
   $this->gs_agenda_tipo_consulta = (string)$this->gs_agenda_tipo_consulta;
   $this->gs_agenda_tipo_agenda = $rs->fields[103] ;  
   $this->gs_agenda_tipo_agenda = (string)$this->gs_agenda_tipo_agenda;
   $this->gs_agenda_id_sala = $rs->fields[104] ;  
   $this->gs_agenda_id_sala = (string)$this->gs_agenda_id_sala;
   $this->gs_agenda_primera_consulta = $rs->fields[105] ;  
   $this->gs_agenda_primera_consulta = (string)$this->gs_agenda_primera_consulta;
   $this->gs_agenda_enlace_meets = $rs->fields[106] ;  
   $this->gs_agenda_valor_consulta = $rs->fields[107] ;  
   $this->gs_agenda_valor_consulta = (string)$this->gs_agenda_valor_consulta;
   $this->gs_agenda_hora_llegada = $rs->fields[108] ;  
   $this->gs_agenda_info_consulta = $rs->fields[109] ;  
   $this->gs_agenda_info_consulta = (string)$this->gs_agenda_info_consulta;
   $this->gs_agenda_mail_reminder = $rs->fields[110] ;  
   $this->gs_agenda_mail_reminder = (string)$this->gs_agenda_mail_reminder;
   $this->gs_consulta_id_consulta = $rs->fields[111] ;  
   $this->gs_consulta_id_consulta = (string)$this->gs_consulta_id_consulta;
   $this->gs_consulta_cita = $rs->fields[112] ;  
   $this->gs_consulta_cita = (string)$this->gs_consulta_cita;
   $this->gs_consulta_consulta = $rs->fields[113] ;  
   $this->gs_consulta_consulta = (string)$this->gs_consulta_consulta;
   $this->gs_consulta_control = $rs->fields[114] ;  
   $this->gs_consulta_control = (string)$this->gs_consulta_control;
   $this->gs_consulta_fecha = $rs->fields[115] ;  
   $this->gs_consulta_departamento = $rs->fields[116] ;  
   $this->gs_consulta_departamento = (string)$this->gs_consulta_departamento;
   $this->gs_consulta_ciudad = $rs->fields[117] ;  
   $this->gs_consulta_ciudad = (string)$this->gs_consulta_ciudad;
   $this->gs_consulta_nombre_ac = $rs->fields[118] ;  
   $this->gs_consulta_parentesco_ac = $rs->fields[119] ;  
   $this->gs_consulta_responsable_ac = $rs->fields[120] ;  
   $this->gs_consulta_responsable_ac = (string)$this->gs_consulta_responsable_ac;
   $this->gs_consulta_telefono_ac = $rs->fields[121] ;  
   $this->gs_consulta_codigo_consulta = $rs->fields[122] ;  
   $this->gs_consulta_finalidad_consulta = $rs->fields[123] ;  
   $this->gs_consulta_causa_externa = $rs->fields[124] ;  
   $this->gs_consulta_edad = $rs->fields[125] ;  
   $this->gs_consulta_motivo_consulta = $rs->fields[126] ;  
   $this->gs_consulta_enf_actual = $rs->fields[127] ;  
   $this->gs_consulta_origen_enfermedad = $rs->fields[128] ;  
   $this->gs_consulta_origen_enfermedad = (string)$this->gs_consulta_origen_enfermedad;
   $this->gs_consulta_lab_tipo_consulta = $rs->fields[129] ;  
   $this->gs_consulta_lab_aptitud_especifica = $rs->fields[130] ;  
   $this->gs_consulta_lab_empresa = $rs->fields[131] ;  
   $this->gs_consulta_lab_empresa = (string)$this->gs_consulta_lab_empresa;
   $this->gs_consulta_lab_cargo = $rs->fields[132] ;  
   $this->gs_consulta_lab_paraclinicos = $rs->fields[133] ;  
   $this->gs_consulta_temperatura = $rs->fields[134] ;  
   $this->gs_consulta_temperatura = str_replace(",", ".", $this->gs_consulta_temperatura);
   $this->gs_consulta_temperatura = (string)$this->gs_consulta_temperatura;
   $this->gs_consulta_presion_sistolica = $rs->fields[135] ;  
   $this->gs_consulta_presion_sistolica = (string)$this->gs_consulta_presion_sistolica;
   $this->gs_consulta_presion_diastolica = $rs->fields[136] ;  
   $this->gs_consulta_presion_diastolica = (string)$this->gs_consulta_presion_diastolica;
   $this->gs_consulta_saturometria = $rs->fields[137] ;  
   $this->gs_consulta_saturometria = (string)$this->gs_consulta_saturometria;
   $this->gs_consulta_frec_respiratoria = $rs->fields[138] ;  
   $this->gs_consulta_frec_respiratoria = (string)$this->gs_consulta_frec_respiratoria;
   $this->gs_consulta_frec_cardiaca = $rs->fields[139] ;  
   $this->gs_consulta_frec_cardiaca = (string)$this->gs_consulta_frec_cardiaca;
   $this->gs_consulta_talla = $rs->fields[140] ;  
   $this->gs_consulta_talla = (string)$this->gs_consulta_talla;
   $this->gs_consulta_peso = $rs->fields[141] ;  
   $this->gs_consulta_peso = str_replace(",", ".", $this->gs_consulta_peso);
   $this->gs_consulta_peso = (string)$this->gs_consulta_peso;
   $this->gs_consulta_imc = $rs->fields[142] ;  
   $this->gs_consulta_imc = str_replace(",", ".", $this->gs_consulta_imc);
   $this->gs_consulta_imc = (string)$this->gs_consulta_imc;
   $this->gs_consulta_hallazgos = $rs->fields[143] ;  
   $this->gs_consulta_sist_osteo = $rs->fields[144] ;  
   $this->gs_consulta_sist_neuro = $rs->fields[145] ;  
   $this->gs_consulta_sist_respiratorio = $rs->fields[146] ;  
   $this->gs_consulta_sist_gastro = $rs->fields[147] ;  
   $this->gs_consulta_sist_cardio = $rs->fields[148] ;  
   $this->gs_consulta_sist_endo = $rs->fields[149] ;  
   $this->gs_consulta_sist_hema = $rs->fields[150] ;  
   $this->gs_consulta_sist_renal = $rs->fields[151] ;  
   $this->gs_consulta_sist_otros = $rs->fields[152] ;  
   $this->gs_consulta_analisis = $rs->fields[153] ;  
   $this->gs_consulta_recomendaciones = $rs->fields[154] ;  
   $this->gs_consulta_dias_incapacidad = $rs->fields[155] ;  
   $this->gs_consulta_dias_incapacidad = (string)$this->gs_consulta_dias_incapacidad;
   $this->gs_consulta_fecha_incap = $rs->fields[156] ;  
   $this->gs_consulta_telemedicina = $rs->fields[157] ;  
   $this->gs_consulta_telemedicina = (string)$this->gs_consulta_telemedicina;
   $this->gs_consulta_estado = $rs->fields[158] ;  
   $this->gs_consulta_estado = (string)$this->gs_consulta_estado;
   $this->gs_consulta_id_portafolio = $rs->fields[159] ;  
   $this->gs_consulta_id_portafolio = (string)$this->gs_consulta_id_portafolio;
   $this->gs_consulta_convenio = $rs->fields[160] ;  
   $this->gs_consulta_convenio = (string)$this->gs_consulta_convenio;
   $this->gs_consulta_remision = $rs->fields[161] ;  
   $this->gs_consulta_remision = (string)$this->gs_consulta_remision;
   $this->gs_consulta_np_inicio_curso = $rs->fields[162] ;  
   $this->gs_consulta_np_episodios = $rs->fields[163] ;  
   $this->gs_consulta_np_factores = $rs->fields[164] ;  
   $this->gs_consulta_np_personalidad = $rs->fields[165] ;  
   $this->gs_consulta_np_filosofia = $rs->fields[166] ;  
   $_SESSION['scriptcase']['gs_grid_reporte_cs_omni']['contr_erro'] = 'on';
  $id_consulta = $this->gs_consulta_consulta ;
$id_control = $this->gs_consulta_control ;

$this->nombre_sucursal_empre  = "Popayán";

$this->empresa_certificado  = $this->gs_consulta_lab_empresa ;


if(!empty($this->clientes_fecha_nacimiento ))
{
	$fecha_n = $this->clientes_fecha_nacimiento ;

	$c=strtotime($this->gs_consulta_fecha );
	$fecha_c = date("Y-m-d", $c);
	$n=strtotime($fecha_n);
	$fecha_n = date("Y-m-d", $n);
	$array_edad = $this->nm_data->Dif_Datas_2($fecha_n, "yyyy-mm-dd", $fecha_c, "yyyy-mm-dd", 1);
	$this->edad  = $array_edad[2];
}
else
{
	$this->edad  = "No definido";
	$this->NM_field_style["age"] = "background-color:#f54242;";
}
 
      $nm_select = "SELECT (SELECT concepto FROM gs_list_concepto WHERE id_concepto = concepto_medico) FROM gs_concepto_laboral WHERE consulta = $id_consulta and control = $id_control"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_tipocon = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_tipocon[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_tipocon = false;
          $this->ds_tipocon_erro = $this->Db->ErrorMsg();
      } 
;
if(!empty($this->ds_tipocon ))
	{
	$this->tipo_concepto_medico  = $this->ds_tipocon[0][0];
	}
else
	{
	$this->tipo_concepto_medico  = "Sin Concepto";
	}
 
      $nm_select = "SELECT biologicos FROM gs_consulta_laboral WHERE consulta = $this->gs_consulta_consulta   AND control = $this->gs_consulta_control   ORDER BY biologicos"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_biologicos = array();
     if ($this->gs_consulta_consulta !== "" && $this->gs_consulta_control !== "")
     { 
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_biologicos[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_biologicos = false;
          $this->ds_biologicos_erro = $this->Db->ErrorMsg();
      } 
     } 
;
$this->biologicos_actual  = $this->RIESGOS($this->ds_biologicos[0][0]);

 
      $nm_select = "SELECT fisicos FROM gs_consulta_laboral WHERE consulta = $this->gs_consulta_consulta   AND control = $this->gs_consulta_control   ORDER BY fisicos"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_fisicos = array();
     if ($this->gs_consulta_consulta !== "" && $this->gs_consulta_control !== "")
     { 
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_fisicos[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_fisicos = false;
          $this->ds_fisicos_erro = $this->Db->ErrorMsg();
      } 
     } 
;
$this->fisicos_actual  = $this->RIESGOS($this->ds_fisicos[0][0]);

 
      $nm_select = "SELECT quimicos FROM gs_consulta_laboral WHERE consulta = $this->gs_consulta_consulta   AND control = $this->gs_consulta_control   ORDER BY quimicos"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_quimicos = array();
     if ($this->gs_consulta_consulta !== "" && $this->gs_consulta_control !== "")
     { 
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_quimicos[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_quimicos = false;
          $this->ds_quimicos_erro = $this->Db->ErrorMsg();
      } 
     } 
;
$this->quimicos_actual  = $this->RIESGOS($this->ds_quimicos[0][0]);


 
      $nm_select = "SELECT biomecanicos FROM gs_consulta_laboral WHERE consulta = $this->gs_consulta_consulta   AND control = $this->gs_consulta_control   ORDER BY biomecanicos"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_biomecanicos = array();
     if ($this->gs_consulta_consulta !== "" && $this->gs_consulta_control !== "")
     { 
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_biomecanicos[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_biomecanicos = false;
          $this->ds_biomecanicos_erro = $this->Db->ErrorMsg();
      } 
     } 
;
$this->biomecanicos_actual  = $this->RIESGOS($this->ds_biomecanicos[0][0]);

 
      $nm_select = "SELECT psicosociales FROM gs_consulta_laboral WHERE consulta = $this->gs_consulta_consulta   AND control = $this->gs_consulta_control   ORDER BY psicosociales"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_psicosociales = array();
     if ($this->gs_consulta_consulta !== "" && $this->gs_consulta_control !== "")
     { 
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_psicosociales[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_psicosociales = false;
          $this->ds_psicosociales_erro = $this->Db->ErrorMsg();
      } 
     } 
;
$this->psicosociales_actual  = $this->RIESGOS($this->ds_psicosociales[0][0]);

$arr_enflaboral = array();
 
      $nm_select = "SELECT (SELECT CONCAT(cod4,\"-\",desc4) FROM gs_list_cie10 WHERE id_cie10 = id_codcie10) FROM gs_laboral_enfermedad WHERE consulta = $id_consulta AND control = $id_control"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_diagnostico = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_diagnostico[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_diagnostico = false;
          $this->ds_diagnostico_erro = $this->Db->ErrorMsg();
      } 
;
$c = count($this->ds_diagnostico );
if($c>0)
{
	for($t=0;$t<$c;$t++)
	{
		$arr_enflaboral[$t] = $this->ds_diagnostico[$t][0];
	}
}
$texto_enflaboral = implode("<br>",$arr_enflaboral);
$this->enfermedad_laboral  = $texto_enflaboral;


 
      $nm_select = "SELECT cantidad, frecuencia, observaciones FROM gs_laboral_habitos WHERE habito =2 and consulta = $id_consulta and control = $id_control"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_fuma = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_fuma[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_fuma = false;
          $this->ds_fuma_erro = $this->Db->ErrorMsg();
      } 
;
if(!empty($this->ds_fuma ))
	{
	$str_fuma = $this->ds_fuma[0][0]." ".$this->ds_fuma[0][1]." ".$this->ds_fuma[0][2];
	}
else
	{
	$str_fuma = "No fumador";
	}
$this->tipo_fumador  = $str_fuma;
 
      $nm_select = "SELECT cantidad, frecuencia, observaciones FROM gs_laboral_habitos WHERE habito =1 and consulta = $id_consulta and control = $id_control"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_bebe = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_bebe[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_bebe = false;
          $this->ds_bebe_erro = $this->Db->ErrorMsg();
      } 
;
if(!empty($this->ds_bebe ))
	{
	$str_bebe = $this->ds_bebe[0][0]." ".$this->ds_bebe[0][1]." ".$this->ds_bebe[0][2];
	}
else
	{
	$str_bebe = "No bebedor";
	}
$this->tiempo_bebedor  = $str_bebe;

 
      $nm_select = "SELECT cantidad, frecuencia, observaciones FROM gs_laboral_actividad WHERE habito =1 and consulta = $id_consulta and control = $id_control"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_deporte = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_deporte[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_deporte = false;
          $this->ds_deporte_erro = $this->Db->ErrorMsg();
      } 
;
if(!empty($this->ds_deporte ))
	{
	$str_deporte = $this->ds_deporte[0][0]." ".$this->ds_deporte[0][1]." ".$this->ds_deporte[0][2];
	}
else
	{
	$str_deporte = "No practica";
	}
$this->deporte  = $str_deporte;

 
      $nm_select = "SELECT typ_peso, typ_talla, typ_imc FROM gs_examen_fisico WHERE consulta = $id_consulta and control = $id_control"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_fisico = array();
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
                        $this->ds_fisico[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_fisico = false;
          $this->ds_fisico_erro = $this->Db->ErrorMsg();
      } 
;
$this->peso_ef  = $this->ds_fisico[0][0];
$this->talla_ef  = $this->ds_fisico[0][1];
$this->imc_ef  = $this->ds_fisico[0][2];



if($this->imc_ef  >= 18.5 and $this->imc_ef  < 25) 
	{
	$this->imc_rango  = "NORMAL";
	}

if($this->imc_ef  >= 25 and $this->imc_ef  < 30) 
	{
	$this->imc_rango  = "SOBREPESO";
	}

if($this->imc_ef  >= 30 and $this->imc_ef  < 35) 
	{
	$this->imc_rango  = "OBESIDAD GRADO I";
	}

if($this->imc_ef  >= 35 and $this->imc_ef  < 40) 
	{
	$this->imc_rango  = "OBESIDAD GRADO II";
	}

if($this->imc_ef  >= 40) 
	{
	$this->imc_rango  = "OBESIDAD GRADO III";
	}




 
      $nm_select = "SELECT Restricciones, obs_restricciones, concepto_otro, concepto_medico, observaciones_concepto, recomendaciones FROM gs_concepto_laboral WHERE consulta = $id_consulta AND control = $id_control"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_concepto = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 $SCrx->fields[0] = str_replace(',', '.', $SCrx->fields[0]);
                 $SCrx->fields[3] = str_replace(',', '.', $SCrx->fields[3]);
                 $SCrx->fields[0] = (strpos(strtolower($SCrx->fields[0]), "e")) ? (float)$SCrx->fields[0] : $SCrx->fields[0];
                 $SCrx->fields[0] = (string)$SCrx->fields[0];
                 $SCrx->fields[3] = (strpos(strtolower($SCrx->fields[3]), "e")) ? (float)$SCrx->fields[3] : $SCrx->fields[3];
                 $SCrx->fields[3] = (string)$SCrx->fields[3];
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_concepto[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_concepto = false;
          $this->ds_concepto_erro = $this->Db->ErrorMsg();
      } 
;

if(!empty($this->ds_concepto[0][5]))
{
	$this->recomendaciones_1  = $this->ds_concepto[0][5];
}
if(!empty($this->ds_concepto[0][1]))
{
	$obs_restricciones = $this->ds_concepto[0][1];
}
else
{
	$obs_restricciones = "";
}

if(!empty($this->ds_concepto[0][4]))
{
	$obs_concepto = $this->ds_concepto[0][4];
}
else
{
	$obs_concepto = "";
}
$this->observaciones_finales  = $obs_concepto."<br>".$obs_restricciones;

if(!empty($this->ds_concepto[0][3]))
{
	$concepto_id = $this->ds_concepto[0][3];
	 
      $nm_select = "SELECT concepto FROM gs_list_concepto WHERE id_concepto = $concepto_id"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_cl = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_cl[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_cl = false;
          $this->ds_cl_erro = $this->Db->ErrorMsg();
      } 
;
	$text_concepto = $this->ds_cl[0][0];
}
else
{
	$text_concepto = "";
}
if(!empty($this->ds_concepto[0][0]))
{	   
	$restriccion_id = $this->ds_concepto[0][0];
	 
      $nm_select = "SELECT restricciones FROM gs_list_restricciones WHERE id_restricciones = $restriccion_id"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_re = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_re[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_re = false;
          $this->ds_re_erro = $this->Db->ErrorMsg();
      } 
;
	$text_restriccion = $this->ds_re[0][0];
}
else
{
	$text_restriccion ="";
}
$this->concepto_aptitud  = $text_concepto."<br>".$text_restriccion;

$arr_habitos = $this->HABITOS($id_consulta,$id_control);

$texto_conductas = implode("<br>",$arr_habitos);
$conductas_preventivas  = $texto_conductas;

$arr_diagnostico = array();
 
      $nm_select = "SELECT (SELECT CONCAT(cod4,\"-\",desc4) FROM gs_list_cie10 WHERE id_cie10 = id_codcie10) FROM gs_diagnostico WHERE consulta = $id_consulta AND control = $id_control"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_diag = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_diag[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_diag = false;
          $this->ds_diag_erro = $this->Db->ErrorMsg();
      } 
;
$c = count($this->ds_diag );
if($c>0)
{
	for($t=0;$t<$c;$t++)
	{
		$arr_diagnostico[$t] = $this->ds_diag[$t][0];
	}
}
$texto_diagnosticos = implode("<br>",$arr_diagnostico);
$this->diagnosticos  = $texto_diagnosticos;

$oido_right = "";
$oido_left = "";
$ojo_right = "";
$ojo_left = "";

 
      $nm_select = "SELECT (SELECT descripcion FROM gs_list_normal WHERE id_normal  = oido_derecho), oido_derecho_res, oido_derecho_obs FROM gs_lab_paraclinicos WHERE consulta = $id_consulta AND control = $id_control"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_oido_derecho = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_oido_derecho[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_oido_derecho = false;
          $this->ds_oido_derecho_erro = $this->Db->ErrorMsg();
      } 
;
if(!empty($this->ds_oido_derecho ))
{
	$oido_right = $this->ds_oido_derecho[0][0]." ".$this->ds_oido_derecho[0][1]." ".$this->ds_oido_derecho[0][2]; 
}
else
{
	$oido_right = "No realizado";
}

 
      $nm_select = "SELECT (SELECT descripcion FROM gs_list_normal WHERE id_normal  = oido_izquierdo), oido_izquierdo_res, oido_izquierdo_obs FROM gs_lab_paraclinicos WHERE consulta = $id_consulta AND control = $id_control"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_oido_izquierdo = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_oido_izquierdo[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_oido_izquierdo = false;
          $this->ds_oido_izquierdo_erro = $this->Db->ErrorMsg();
      } 
;
if(!empty($this->ds_oido_izquierdo ))
{
	$oido_left = $this->ds_oido_izquierdo[0][0]." ".$this->ds_oido_izquierdo[0][1]." ".$this->ds_oido_izquierdo[0][2]; 
}
else
{
	$oido_left = "No realizado";
}
$this->audiometria   = $oido_right;
$this->audiometria_iz  = $oido_left;

 
      $nm_select = "SELECT (SELECT descripcion FROM gs_list_normal WHERE id_normal  = ojo_derecho), ojo_derecho_res, ojo_derecho_obs FROM gs_lab_paraclinicos WHERE consulta = $id_consulta AND control = $id_control"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_ojo_derecho = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_ojo_derecho[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_ojo_derecho = false;
          $this->ds_ojo_derecho_erro = $this->Db->ErrorMsg();
      } 
;
if(!empty($this->ds_ojo_derecho ))
{
	$ojo_right = $this->ds_ojo_derecho[0][0]." ".$this->ds_ojo_derecho[0][1]." ".$this->ds_ojo_derecho[0][2]; 
}
else
{
	$ojo_right = "No realizado";
}
 
      $nm_select = "SELECT (SELECT descripcion FROM gs_list_normal WHERE id_normal  = ojo_izquierdo), ojo_izquierdo_res, ojo_izquierdo_obs FROM gs_lab_paraclinicos WHERE consulta = $id_consulta AND control = $id_control"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_ojo_izquierdo = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_ojo_izquierdo[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_ojo_izquierdo = false;
          $this->ds_ojo_izquierdo_erro = $this->Db->ErrorMsg();
      } 
;
if(!empty($this->ds_ojo_izquierdo ))
{
	$ojo_left = $this->ds_ojo_izquierdo[0][0]." ".$this->ds_ojo_izquierdo[0][1]." ".$this->ds_ojo_izquierdo[0][2]; 
}
else
{
	$ojo_left = "No realizado";
}
$this->visiometria  = $ojo_right;
$this->visiometria_iz  = $ojo_left;
$this->optometria  = "";
$this->optometria_iz  = "";
$this->espirometria  = "";
$this->psicosensometrico  = "";
$this->toxicologica  = "";
$_SESSION['scriptcase']['gs_grid_reporte_cs_omni']['contr_erro'] = 'off'; 
   $this->Lookup->lookup_gs_consulta_estado($this->gs_consulta_estado); 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['cmp_acum']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['cmp_acum']))
   {
       $parms_acum = explode(";", $_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['cmp_acum']);
       foreach ($parms_acum as $cada_par)
       {
          $cada_val = explode("=", $cada_par);
          $this->$cada_val[0] = $cada_val[1];
       }
   }
//--- 
   $nm_saida->saida("<!DOCTYPE HTML PUBLIC \"-//W3C//DTD HTML 4.01 Transitional//EN\"\r\n");
   $nm_saida->saida("            \"http://www.w3.org/TR/1999/REC-html401-19991224/loose.dtd\">\r\n");
   $nm_saida->saida("<html" . $_SESSION['scriptcase']['reg_conf']['html_dir'] . ">\r\n");
   $nm_saida->saida("<HEAD>\r\n");
   $nm_saida->saida("   <TITLE>" . $this->Ini->Nm_lang['lang_othr_detl_title'] . " </TITLE>\r\n");
   $nm_saida->saida(" <META http-equiv=\"Content-Type\" content=\"text/html; charset=" . $_SESSION['scriptcase']['charset_html'] . "\" />\r\n");
   $nm_saida->saida(" <META http-equiv=\"Expires\" content=\"Fri, Jan 01 1900 00:00:00 GMT\"/>\r\n");
   $nm_saida->saida(" <META http-equiv=\"Last-Modified\" content=\"" . gmdate("D, d M Y H:i:s") . " GMT\"/>\r\n");
   $nm_saida->saida(" <META http-equiv=\"Cache-Control\" content=\"no-store, no-cache, must-revalidate\"/>\r\n");
   $nm_saida->saida(" <META http-equiv=\"Cache-Control\" content=\"post-check=0, pre-check=0\"/>\r\n");
   $nm_saida->saida(" <META http-equiv=\"Pragma\" content=\"no-cache\"/>\r\n");
   $nm_saida->saida(" <link rel=\"shortcut icon\" href=\"../_lib/img/scriptcase__NM__ico__NM__favicon.ico\">\r\n");
   if ($_SESSION['scriptcase']['proc_mobile'])
   {
       $nm_saida->saida(" <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0\" />\r\n");
   }

           $nm_saida->saida("   <script type=\"text/javascript\" src=\"gs_grid_reporte_cs_omni_jquery-3.6.0.min.js\"></script>\r\n");
           $nm_saida->saida("   <script type=\"text/javascript\" src=\"gs_grid_reporte_cs_omni_ajax.js\"></script>\r\n");
           $nm_saida->saida("   <script type=\"text/javascript\" src=\"gs_grid_reporte_cs_omni_message.js\"></script>\r\n");
           $nm_saida->saida("   <script type=\"text/javascript\">\r\n");
           $nm_saida->saida("     var applicationKeys = '';\r\n");
           $nm_saida->saida("     var hotkeyList = '';\r\n");
           $nm_saida->saida("     function execHotKey(e, h) {\r\n");
           $nm_saida->saida("         var hotkey_fired = false\r\n");
           $nm_saida->saida("         switch (true) {\r\n");
           $nm_saida->saida("         }\r\n");
           $nm_saida->saida("         if (hotkey_fired) {\r\n");
           $nm_saida->saida("             e.preventDefault();\r\n");
           $nm_saida->saida("             return false;\r\n");
           $nm_saida->saida("         } else {\r\n");
           $nm_saida->saida("             return true;\r\n");
           $nm_saida->saida("         }\r\n");
           $nm_saida->saida("     }\r\n");
           $nm_saida->saida("   </script>\r\n");
           $nm_saida->saida("   <script type=\"text/javascript\" src=\"../_lib/lib/js/hotkeys.inc.js\"></script>\r\n");
           $nm_saida->saida("   <script type=\"text/javascript\" src=\"../_lib/lib/js/hotkeys_setup.js\"></script>\r\n");
   $nm_saida->saida(" <script type=\"text/javascript\" src=\"../_lib/lib/js/jquery-3.6.0.min.js\"></script>\r\n");
   $nm_saida->saida(" <script type=\"text/javascript\" src=\"" . $this->Ini->path_prod . "/third/jquery_plugin/malsup-blockui/jquery.blockUI.js\"></script>\r\n");
           $nm_saida->saida(" <script type=\"text/javascript\">\r\n");
           $nm_saida->saida("  var sc_pathToTB = '" . $this->Ini->path_prod . "/third/jquery_plugin/thickbox/';\r\n");
           $nm_saida->saida("  var sc_tbLangClose = \"" . html_entity_decode($this->Ini->Nm_lang['lang_tb_close'], ENT_COMPAT, $_SESSION['scriptcase']['charset']) . "\";\r\n");
           $nm_saida->saida("  var sc_tbLangEsc = \"" . html_entity_decode($this->Ini->Nm_lang['lang_tb_esc'], ENT_COMPAT, $_SESSION['scriptcase']['charset']) . "\";\r\n");
           $nm_saida->saida(" </script>\r\n");
   $nm_saida->saida(" <script type=\"text/javascript\" src=\"" . $this->Ini->path_prod . "/third/jquery_plugin/thickbox/thickbox-compressed.js\"></script>\r\n");
           $nm_saida->saida("   <script type=\"text/javascript\">\r\n");
           $nm_saida->saida("     var sc_ajaxBg = '" . $this->Ini->Color_bg_ajax . "';\r\n");
           $nm_saida->saida("     var sc_ajaxBordC = '" . $this->Ini->Border_c_ajax . "';\r\n");
           $nm_saida->saida("     var sc_ajaxBordS = '" . $this->Ini->Border_s_ajax . "';\r\n");
           $nm_saida->saida("     var sc_ajaxBordW = '" . $this->Ini->Border_w_ajax . "';\r\n");
           $nm_saida->saida("   </script>\r\n");
   $nm_saida->saida(" <link rel=\"stylesheet\" href=\"" . $this->Ini->path_prod . "/third/jquery_plugin/thickbox/thickbox.css\" type=\"text/css\" media=\"screen\" />\r\n");
   if (($this->Ini->sc_export_ajax || $this->Ini->Export_det_zip) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['det_print'] == "print")
   {
       if (strtoupper($nmgp_cor_print) == "PB")
       {
           $NM_css_file = $this->Ini->str_schema_all . "_grid_bw.css";
           $NM_css_dir  = $this->Ini->str_schema_all . "_grid_bw" . $_SESSION['scriptcase']['reg_conf']['css_dir'] . ".css";
       }
       else
       {
           $NM_css_file = $this->Ini->str_schema_all . "_grid.css";
           $NM_css_dir  = $this->Ini->str_schema_all . "_grid" . $_SESSION['scriptcase']['reg_conf']['css_dir'] . ".css";
       }
       $NM_css_cmp  = $this->Ini->path_link . "gs_grid_reporte_cs_omni/gs_grid_reporte_cs_omni_det_" . strtolower($_SESSION['scriptcase']['reg_conf']['css_dir']) . ".css";
       $nm_saida->saida("  <style type=\"text/css\">\r\n");
       if (is_file($this->Ini->path_css . $NM_css_file))
       {
           $NM_css_attr = file($this->Ini->path_css . $NM_css_file);
           foreach ($NM_css_attr as $NM_line_css)
           {
               $nm_saida->saida(" " . $NM_line_css . " \r\n");
           }
       }
       if (is_file($this->Ini->path_css . $NM_css_dir))
       {
           $NM_css_attr = file($this->Ini->path_css . $NM_css_dir);
           foreach ($NM_css_attr as $NM_line_css)
           {
               $nm_saida->saida(" " . $NM_line_css . " \r\n");
           }
       }
       if (is_file($this->Ini->root . $NM_css_cmp))
       {
           $NM_css_attr = file($this->Ini->root . $NM_css_cmp);
           foreach ($NM_css_attr as $NM_line_css)
           {
               $nm_saida->saida(" " . $NM_line_css . " \r\n");
           }
       }
       $nm_saida->saida("  </style>\r\n");
   }
   elseif (($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['det_print'] == "print" && strtoupper($nmgp_cor_print) == "PB") || $nmgp_tipo_pdf == "pb")
   {
       $nm_saida->saida(" <link rel=\"stylesheet\" type=\"text/css\" href=\"" . $this->Ini->path_link . "_lib/css/" . $this->Ini->str_schema_all . "_grid_bw.css\" /> \r\n");
       $nm_saida->saida(" <link rel=\"stylesheet\" type=\"text/css\" href=\"" . $this->Ini->path_link . "_lib/css/" . $this->Ini->str_schema_all . "_grid_bw" . $_SESSION['scriptcase']['reg_conf']['css_dir'] . ".css\" /> \r\n");
       $nm_saida->saida(" <link rel=\"stylesheet\" type=\"text/css\" href=\"" . $this->Ini->path_link . "gs_grid_reporte_cs_omni/gs_grid_reporte_cs_omni_det_" . strtolower($_SESSION['scriptcase']['reg_conf']['css_dir']) . ".css\" />\r\n");
   }
   else
   {
       $nm_saida->saida(" <link rel=\"stylesheet\" type=\"text/css\" href=\"" . $this->Ini->path_link . "_lib/css/" . $this->Ini->str_schema_all . "_grid.css\" /> \r\n");
       $nm_saida->saida(" <link rel=\"stylesheet\" type=\"text/css\" href=\"" . $this->Ini->path_link . "_lib/css/" . $this->Ini->str_schema_all . "_grid" . $_SESSION['scriptcase']['reg_conf']['css_dir'] . ".css\" /> \r\n");
       $nm_saida->saida(" <link rel=\"stylesheet\" type=\"text/css\" href=\"" . $this->Ini->path_link . "gs_grid_reporte_cs_omni/gs_grid_reporte_cs_omni_det_" . strtolower($_SESSION['scriptcase']['reg_conf']['css_dir']) . ".css\" />\r\n");
   }
       $nm_saida->saida(" <link rel=\"stylesheet\" href=\"" . $this->Ini->path_prod . "/third/font-awesome/css/all.min.css\" type=\"text/css\" media=\"screen\" />\r\n");
   if(isset($this->Ini->str_google_fonts) && !empty($this->Ini->str_google_fonts)) 
   { 
       $nm_saida->saida(" <link href=\"" . $this->Ini->str_google_fonts . "\" rel=\"stylesheet\" /> \r\n");
   } 
   if (!$_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['pdf_det'] && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['det_print'] != "print")
   {
       $nm_saida->saida(" <link rel=\"stylesheet\" type=\"text/css\" href=\"../_lib/buttons/" . $this->Ini->Str_btn_css . "\" /> \r\n");
       $nm_saida->saida(" <link rel=\"stylesheet\" href=\"../_lib/css/" . $_SESSION['scriptcase']['erro']['str_schema'] . "\" type=\"text/css\" media=\"screen\" />\r\n");
       $nm_saida->saida(" <link rel=\"stylesheet\" href=\"../_lib/css/" . $_SESSION['scriptcase']['erro']['str_schema_dir'] . "\" type=\"text/css\" media=\"screen\" />\r\n");
   }
   $nm_saida->saida("</HEAD>\r\n");
   if (!$this->Ini->Export_html_zip && !$this->Ini->Export_det_zip && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['det_print'] == "print")
   {
       $nm_saida->saida(" <link rel=\"stylesheet\" type=\"text/css\" href=\"../_lib/buttons/" . $this->Ini->Str_btn_css . "\" /> \r\n");
       $nm_saida->saida("  <body class=\"scGridPage\"  style=\"-webkit-print-color-adjust: exact;\">\r\n");
       $nm_saida->saida("   <TABLE id=\"sc_table_print\" cellspacing=0 cellpadding=0 align=\"center\" valign=\"top\" >\r\n");
       $nm_saida->saida("     <TR>\r\n");
       $nm_saida->saida("       <TD>\r\n");
       $Cod_Btn = nmButtonOutput($this->arr_buttons, "bprint", "prit_web_page()", "prit_web_page()", "Bprint_print", "", "", "", "absmiddle", "", "0px", $this->Ini->path_botoes, "", "", "", "", "", "only_text", "text_right", "", "", "", "", "", "", "");
       $nm_saida->saida("           $Cod_Btn \r\n");
       $nm_saida->saida("       </TD>\r\n");
       $nm_saida->saida("     </TR>\r\n");
       $nm_saida->saida("   </TABLE>\r\n");
       $nm_saida->saida("  <script type=\"text/javascript\">\r\n");
       $nm_saida->saida("     function prit_web_page()\r\n");
       $nm_saida->saida("     {\r\n");
       $nm_saida->saida("        document.getElementById('sc_table_print').style.display = 'none';\r\n");
       $nm_saida->saida("        var is_safari = navigator.userAgent.indexOf(\"Safari\") > -1;\r\n");
       $nm_saida->saida("        var is_chrome = navigator.userAgent.indexOf('Chrome') > -1\r\n");
       $nm_saida->saida("        if ((is_chrome) && (is_safari)) {is_safari=false;}\r\n");
       $nm_saida->saida("        window.print();\r\n");
       $nm_saida->saida("        if (is_safari) {setTimeout(\"window.close()\", 1000);} else {window.close();}\r\n");
       $nm_saida->saida("     }\r\n");
       $nm_saida->saida("  </script>\r\n");
   }
   else
   {
       $nm_saida->saida("  <body class=\"scGridPage\">\r\n");
   }
   $nm_saida->saida("  " . $this->Ini->Ajax_result_set . "\r\n");
           $nm_saida->saida("  <div id=\"id_div_process\" style=\"display: none; margin: 10px; whitespace: nowrap\" class=\"scFormProcessFixed\"><span class=\"scFormProcess\"><img border=\"0\" src=\"" . $this->Ini->path_icones . "/scriptcase__NM__ajax_load.gif\" align=\"absmiddle\" />&nbsp;" . $this->Ini->Nm_lang['lang_othr_prcs'] . "...</span></div>\r\n");
           $nm_saida->saida("  <div id=\"id_div_process_block\" style=\"display: none; margin: 10px; whitespace: nowrap\"><span class=\"scFormProcess\"><img border=\"0\" src=\"" . $this->Ini->path_icones . "/scriptcase__NM__ajax_load.gif\" align=\"absmiddle\" />&nbsp;" . $this->Ini->Nm_lang['lang_othr_prcs'] . "...</span></div>\r\n");
   $nm_saida->saida("<table border=0 align=\"center\" valign=\"top\" ><tr><td style=\"padding: 0px\"><div class=\"scGridBorder\"><table width='100%' cellspacing=0 cellpadding=0><tr><td>\r\n");
   $nm_saida->saida("<tr><td class=\"scGridTabelaTd\">\r\n");
   $nm_saida->saida("<style>\r\n");
   $nm_saida->saida("#lin1_col1 { padding-left:9px; padding-top:7px;  height:27px; overflow:hidden; text-align:left;}			 \r\n");
   $nm_saida->saida("#lin1_col2 { padding-right:9px; padding-top:7px; height:27px; text-align:right; overflow:hidden;   font-size:12px; font-weight:normal;}\r\n");
   $nm_saida->saida("</style>\r\n");
   $nm_saida->saida("<div style=\"width: 100%\">\r\n");
   $nm_saida->saida(" <div class=\"scGridHeader\" style=\"height:11px; display: block; border-width:0px; \"></div>\r\n");
   $nm_saida->saida(" <div style=\"height:37px; border-width:0px 0px 1px 0px;  border-style: dashed; border-color:#ddd; display: block\">\r\n");
   $nm_saida->saida(" 	<table style=\"width:100%; border-collapse:collapse; padding:0;\">\r\n");
   $nm_saida->saida("    	<tr>\r\n");
   $nm_saida->saida("        	<td id=\"lin1_col1\" class=\"scGridHeaderFont\"><span>" . $this->Ini->Nm_lang['lang_othr_detl_title'] . " </span></td>\r\n");
   $nm_saida->saida("            <td id=\"lin1_col2\" class=\"scGridHeaderFont\"><span></span></td>\r\n");
   $nm_saida->saida("        </tr>\r\n");
   $nm_saida->saida("    </table>		 \r\n");
   $nm_saida->saida(" </div>\r\n");
   $nm_saida->saida("</div>\r\n");
   $nm_saida->saida("  </TD>\r\n");
   $nm_saida->saida(" </TR>\r\n");
   if(isset($_SESSION['scriptcase']['proc_mobile']) && $_SESSION['scriptcase']['proc_mobile'])
   {
       $this->nmgp_barra_det_top_mobile();
   }
   else
   {
       $this->nmgp_barra_det_top_normal();
   }
   $nm_saida->saida("<tr><td class=\"scGridTabelaTd\" id='idDetailTable'>\r\n");
   $nm_saida->saida("<TABLE style=\"padding: 0px; spacing: 0px; border-width: 0px;\" class=\"scGridTabela\" align=\"center\" valign=\"top\" width=\"100%\">\r\n");
   $nm_saida->saida("  <TR class=\"scGridLabel\">\r\n");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['opcao'] == "pdf")
   {
       $this->SC_nowrap = "NOWRAP";
   }
   else
   {
       $this->SC_nowrap = "NOWRAP";
   }
   $SC_Label = (isset($this->New_label['clientes_id_cliente'])) ? $this->New_label['clientes_id_cliente'] : "Id Cliente"; 
   $conteudo = trim(NM_encode_input(sc_strip_script($this->clientes_id_cliente))); 
   $conteudo_original = $conteudo; 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ; 
          } 
          else    
          { 
              nmgp_Form_Num_Val($conteudo, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
          } 
          $str_tem_display = $conteudo;
   $nm_saida->saida("    <TD class=\"scGridLabelFont css_clientes_id_cliente_det_label\"  >" . nl2br($SC_Label) . "</TD>\r\n");
   $nm_saida->saida("    <TD class=\"scGridFieldOddVert css_clientes_id_cliente_det_line\"  " . $this->SC_nowrap . " ALIGN=\"\" VALIGN=\"\">" . $conteudo . "</TD>\r\n");
   $nm_saida->saida("   \r\n");
   $nm_saida->saida("  </TR>\r\n");
   $nm_saida->saida("  <TR class=\"scGridLabel\">\r\n");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['opcao'] == "pdf")
   {
       $this->SC_nowrap = "NOWRAP";
   }
   else
   {
       $this->SC_nowrap = "NOWRAP";
   }
   $SC_Label = (isset($this->New_label['clientes_tipo'])) ? $this->New_label['clientes_tipo'] : "Tipo"; 
   $conteudo = trim(NM_encode_input(sc_strip_script($this->clientes_tipo))); 
   $conteudo_original = $conteudo; 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ; 
          } 
          else    
          { 
              nmgp_Form_Num_Val($conteudo, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
          } 
          $str_tem_display = $conteudo;
   $nm_saida->saida("    <TD class=\"scGridLabelFont css_clientes_tipo_det_label\"  >" . nl2br($SC_Label) . "</TD>\r\n");
   $nm_saida->saida("    <TD class=\"scGridFieldEvenVert css_clientes_tipo_det_line\"  " . $this->SC_nowrap . " ALIGN=\"\" VALIGN=\"\">" . $conteudo . "</TD>\r\n");
   $nm_saida->saida("   \r\n");
   $nm_saida->saida("  </TR>\r\n");
   $nm_saida->saida("  <TR class=\"scGridLabel\">\r\n");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['opcao'] == "pdf")
   {
       $this->SC_nowrap = "NOWRAP";
   }
   else
   {
       $this->SC_nowrap = "NOWRAP";
   }
   $SC_Label = (isset($this->New_label['clientes_tipo_identi'])) ? $this->New_label['clientes_tipo_identi'] : "Tipo Identi"; 
   $conteudo = trim(NM_encode_input(sc_strip_script($this->clientes_tipo_identi))); 
   $conteudo_original = $conteudo; 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ; 
          } 
          else    
          { 
              nmgp_Form_Num_Val($conteudo, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
          } 
          $str_tem_display = $conteudo;
   $nm_saida->saida("    <TD class=\"scGridLabelFont css_clientes_tipo_identi_det_label\"  >" . nl2br($SC_Label) . "</TD>\r\n");
   $nm_saida->saida("    <TD class=\"scGridFieldOddVert css_clientes_tipo_identi_det_line\"  " . $this->SC_nowrap . " ALIGN=\"\" VALIGN=\"\">" . $conteudo . "</TD>\r\n");
   $nm_saida->saida("   \r\n");
   $nm_saida->saida("  </TR>\r\n");
   $nm_saida->saida("  <TR class=\"scGridLabel\">\r\n");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['opcao'] == "pdf")
   {
       $this->SC_nowrap = "";
   }
   else
   {
       $this->SC_nowrap = "";
   }
   $SC_Label = (isset($this->New_label['clientes_identificacion'])) ? $this->New_label['clientes_identificacion'] : "ID_TRABAJADOR"; 
   $conteudo = trim(sc_strip_script($this->clientes_identificacion)); 
   $conteudo_original = $conteudo; 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ; 
          } 
          $str_tem_display = $conteudo;
   $nm_saida->saida("    <TD class=\"scGridLabelFont css_clientes_identificacion_det_label\"  >" . nl2br($SC_Label) . "</TD>\r\n");
   $nm_saida->saida("    <TD class=\"scGridFieldEvenVert css_clientes_identificacion_det_line\"  " . $this->SC_nowrap . " ALIGN=\"\" VALIGN=\"\">" . $conteudo . "</TD>\r\n");
   $nm_saida->saida("   \r\n");
   $nm_saida->saida("  </TR>\r\n");
   $nm_saida->saida("  <TR class=\"scGridLabel\">\r\n");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['opcao'] == "pdf")
   {
       $this->SC_nowrap = "";
   }
   else
   {
       $this->SC_nowrap = "";
   }
   $SC_Label = (isset($this->New_label['clientes_primer_nom'])) ? $this->New_label['clientes_primer_nom'] : "Primer Nom"; 
   $conteudo = trim(sc_strip_script($this->clientes_primer_nom)); 
   $conteudo_original = $conteudo; 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ; 
          } 
          $str_tem_display = $conteudo;
   $nm_saida->saida("    <TD class=\"scGridLabelFont css_clientes_primer_nom_det_label\"  >" . nl2br($SC_Label) . "</TD>\r\n");
   $nm_saida->saida("    <TD class=\"scGridFieldOddVert css_clientes_primer_nom_det_line\"  " . $this->SC_nowrap . " ALIGN=\"\" VALIGN=\"\">" . $conteudo . "</TD>\r\n");
   $nm_saida->saida("   \r\n");
   $nm_saida->saida("  </TR>\r\n");
   $nm_saida->saida("  <TR class=\"scGridLabel\">\r\n");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['opcao'] == "pdf")
   {
       $this->SC_nowrap = "";
   }
   else
   {
       $this->SC_nowrap = "";
   }
   $SC_Label = (isset($this->New_label['clientes_segundo_nom'])) ? $this->New_label['clientes_segundo_nom'] : "Segundo Nom"; 
   $conteudo = trim(sc_strip_script($this->clientes_segundo_nom)); 
   $conteudo_original = $conteudo; 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ; 
          } 
          $str_tem_display = $conteudo;
   $nm_saida->saida("    <TD class=\"scGridLabelFont css_clientes_segundo_nom_det_label\"  >" . nl2br($SC_Label) . "</TD>\r\n");
   $nm_saida->saida("    <TD class=\"scGridFieldEvenVert css_clientes_segundo_nom_det_line\"  " . $this->SC_nowrap . " ALIGN=\"\" VALIGN=\"\">" . $conteudo . "</TD>\r\n");
   $nm_saida->saida("   \r\n");
   $nm_saida->saida("  </TR>\r\n");
   $nm_saida->saida("  <TR class=\"scGridLabel\">\r\n");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['opcao'] == "pdf")
   {
       $this->SC_nowrap = "";
   }
   else
   {
       $this->SC_nowrap = "";
   }
   $SC_Label = (isset($this->New_label['clientes_primer_apell'])) ? $this->New_label['clientes_primer_apell'] : "Primer Apell"; 
   $conteudo = trim(sc_strip_script($this->clientes_primer_apell)); 
   $conteudo_original = $conteudo; 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ; 
          } 
          $str_tem_display = $conteudo;
   $nm_saida->saida("    <TD class=\"scGridLabelFont css_clientes_primer_apell_det_label\"  >" . nl2br($SC_Label) . "</TD>\r\n");
   $nm_saida->saida("    <TD class=\"scGridFieldOddVert css_clientes_primer_apell_det_line\"  " . $this->SC_nowrap . " ALIGN=\"\" VALIGN=\"\">" . $conteudo . "</TD>\r\n");
   $nm_saida->saida("   \r\n");
   $nm_saida->saida("  </TR>\r\n");
   $nm_saida->saida("  <TR class=\"scGridLabel\">\r\n");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['opcao'] == "pdf")
   {
       $this->SC_nowrap = "";
   }
   else
   {
       $this->SC_nowrap = "";
   }
   $SC_Label = (isset($this->New_label['clientes_segundo_apell'])) ? $this->New_label['clientes_segundo_apell'] : "Segundo Apell"; 
   $conteudo = trim(sc_strip_script($this->clientes_segundo_apell)); 
   $conteudo_original = $conteudo; 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ; 
          } 
          $str_tem_display = $conteudo;
   $nm_saida->saida("    <TD class=\"scGridLabelFont css_clientes_segundo_apell_det_label\"  >" . nl2br($SC_Label) . "</TD>\r\n");
   $nm_saida->saida("    <TD class=\"scGridFieldEvenVert css_clientes_segundo_apell_det_line\"  " . $this->SC_nowrap . " ALIGN=\"\" VALIGN=\"\">" . $conteudo . "</TD>\r\n");
   $nm_saida->saida("   \r\n");
   $nm_saida->saida("  </TR>\r\n");
   $nm_saida->saida("  <TR class=\"scGridLabel\">\r\n");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['opcao'] == "pdf")
   {
       $this->SC_nowrap = "";
   }
   else
   {
       $this->SC_nowrap = "";
   }
   $SC_Label = (isset($this->New_label['clientes_razon_social'])) ? $this->New_label['clientes_razon_social'] : "NOMBRE_TRABAJADOR"; 
   $conteudo = trim(sc_strip_script($this->clientes_razon_social)); 
   $conteudo_original = $conteudo; 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ; 
          } 
          $str_tem_display = $conteudo;
   $nm_saida->saida("    <TD class=\"scGridLabelFont css_clientes_razon_social_det_label\"  >" . nl2br($SC_Label) . "</TD>\r\n");
   $nm_saida->saida("    <TD class=\"scGridFieldOddVert css_clientes_razon_social_det_line\"  " . $this->SC_nowrap . " ALIGN=\"\" VALIGN=\"\">" . $conteudo . "</TD>\r\n");
   $nm_saida->saida("   \r\n");
   $nm_saida->saida("  </TR>\r\n");
   $nm_saida->saida("  <TR class=\"scGridLabel\">\r\n");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['opcao'] == "pdf")
   {
       $this->SC_nowrap = "";
   }
   else
   {
       $this->SC_nowrap = "";
   }
   $SC_Label = (isset($this->New_label['clientes_nombre_comer'])) ? $this->New_label['clientes_nombre_comer'] : "Nombre Comer"; 
   $conteudo = trim(sc_strip_script($this->clientes_nombre_comer)); 
   $conteudo_original = $conteudo; 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ; 
          } 
          $str_tem_display = $conteudo;
   $nm_saida->saida("    <TD class=\"scGridLabelFont css_clientes_nombre_comer_det_label\"  >" . nl2br($SC_Label) . "</TD>\r\n");
   $nm_saida->saida("    <TD class=\"scGridFieldEvenVert css_clientes_nombre_comer_det_line\"  " . $this->SC_nowrap . " ALIGN=\"\" VALIGN=\"\">" . $conteudo . "</TD>\r\n");
   $nm_saida->saida("   \r\n");
   $nm_saida->saida("  </TR>\r\n");
   $nm_saida->saida("  <TR class=\"scGridLabel\">\r\n");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['opcao'] == "pdf")
   {
       $this->SC_nowrap = "";
   }
   else
   {
       $this->SC_nowrap = "";
   }
   $SC_Label = (isset($this->New_label['clientes_direccion'])) ? $this->New_label['clientes_direccion'] : "Direccion"; 
   $conteudo = trim(sc_strip_script($this->clientes_direccion)); 
   $conteudo_original = $conteudo; 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ; 
          } 
          $str_tem_display = $conteudo;
   $nm_saida->saida("    <TD class=\"scGridLabelFont css_clientes_direccion_det_label\"  >" . nl2br($SC_Label) . "</TD>\r\n");
   $nm_saida->saida("    <TD class=\"scGridFieldOddVert css_clientes_direccion_det_line\"  " . $this->SC_nowrap . " ALIGN=\"\" VALIGN=\"\">" . $conteudo . "</TD>\r\n");
   $nm_saida->saida("   \r\n");
   $nm_saida->saida("  </TR>\r\n");
   $nm_saida->saida("  <TR class=\"scGridLabel\">\r\n");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['opcao'] == "pdf")
   {
       $this->SC_nowrap = "NOWRAP";
   }
   else
   {
       $this->SC_nowrap = "NOWRAP";
   }
   $SC_Label = (isset($this->New_label['clientes_departamento'])) ? $this->New_label['clientes_departamento'] : "Departamento"; 
   $conteudo = trim(NM_encode_input(sc_strip_script($this->clientes_departamento))); 
   $conteudo_original = $conteudo; 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ; 
          } 
          else    
          { 
              nmgp_Form_Num_Val($conteudo, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
          } 
          $str_tem_display = $conteudo;
   $nm_saida->saida("    <TD class=\"scGridLabelFont css_clientes_departamento_det_label\"  >" . nl2br($SC_Label) . "</TD>\r\n");
   $nm_saida->saida("    <TD class=\"scGridFieldEvenVert css_clientes_departamento_det_line\"  " . $this->SC_nowrap . " ALIGN=\"\" VALIGN=\"\">" . $conteudo . "</TD>\r\n");
   $nm_saida->saida("   \r\n");
   $nm_saida->saida("  </TR>\r\n");
   $nm_saida->saida("  <TR class=\"scGridLabel\">\r\n");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['opcao'] == "pdf")
   {
       $this->SC_nowrap = "NOWRAP";
   }
   else
   {
       $this->SC_nowrap = "NOWRAP";
   }
   $SC_Label = (isset($this->New_label['clientes_municipio'])) ? $this->New_label['clientes_municipio'] : "Municipio"; 
   $conteudo = trim(NM_encode_input(sc_strip_script($this->clientes_municipio))); 
   $conteudo_original = $conteudo; 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ; 
          } 
          else    
          { 
              nmgp_Form_Num_Val($conteudo, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
          } 
          $str_tem_display = $conteudo;
   $nm_saida->saida("    <TD class=\"scGridLabelFont css_clientes_municipio_det_label\"  >" . nl2br($SC_Label) . "</TD>\r\n");
   $nm_saida->saida("    <TD class=\"scGridFieldOddVert css_clientes_municipio_det_line\"  " . $this->SC_nowrap . " ALIGN=\"\" VALIGN=\"\">" . $conteudo . "</TD>\r\n");
   $nm_saida->saida("   \r\n");
   $nm_saida->saida("  </TR>\r\n");
   $nm_saida->saida("  <TR class=\"scGridLabel\">\r\n");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['opcao'] == "pdf")
   {
       $this->SC_nowrap = "";
   }
   else
   {
       $this->SC_nowrap = "";
   }
   $SC_Label = (isset($this->New_label['clientes_telefono'])) ? $this->New_label['clientes_telefono'] : "Telefono"; 
   $conteudo = trim(sc_strip_script($this->clientes_telefono)); 
   $conteudo_original = $conteudo; 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ; 
          } 
          $str_tem_display = $conteudo;
   $nm_saida->saida("    <TD class=\"scGridLabelFont css_clientes_telefono_det_label\"  >" . nl2br($SC_Label) . "</TD>\r\n");
   $nm_saida->saida("    <TD class=\"scGridFieldEvenVert css_clientes_telefono_det_line\"  " . $this->SC_nowrap . " ALIGN=\"\" VALIGN=\"\">" . $conteudo . "</TD>\r\n");
   $nm_saida->saida("   \r\n");
   $nm_saida->saida("  </TR>\r\n");
   $nm_saida->saida("  <TR class=\"scGridLabel\">\r\n");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['opcao'] == "pdf")
   {
       $this->SC_nowrap = "";
   }
   else
   {
       $this->SC_nowrap = "";
   }
   $SC_Label = (isset($this->New_label['clientes_mail'])) ? $this->New_label['clientes_mail'] : "Mail"; 
   $conteudo = trim(sc_strip_script($this->clientes_mail)); 
   $conteudo_original = $conteudo; 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ; 
          } 
          $str_tem_display = $conteudo;
   $nm_saida->saida("    <TD class=\"scGridLabelFont css_clientes_mail_det_label\"  >" . nl2br($SC_Label) . "</TD>\r\n");
   $nm_saida->saida("    <TD class=\"scGridFieldOddVert css_clientes_mail_det_line\"  " . $this->SC_nowrap . " ALIGN=\"\" VALIGN=\"\">" . $conteudo . "</TD>\r\n");
   $nm_saida->saida("   \r\n");
   $nm_saida->saida("  </TR>\r\n");
   $nm_saida->saida("  <TR class=\"scGridLabel\">\r\n");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['opcao'] == "pdf")
   {
       $this->SC_nowrap = "NOWRAP";
   }
   else
   {
       $this->SC_nowrap = "NOWRAP";
   }
   $SC_Label = (isset($this->New_label['clientes_actividad_eco'])) ? $this->New_label['clientes_actividad_eco'] : "Actividad Eco"; 
   $conteudo = trim(NM_encode_input(sc_strip_script($this->clientes_actividad_eco))); 
   $conteudo_original = $conteudo; 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ; 
          } 
          else    
          { 
              nmgp_Form_Num_Val($conteudo, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
          } 
          $str_tem_display = $conteudo;
   $nm_saida->saida("    <TD class=\"scGridLabelFont css_clientes_actividad_eco_det_label\"  >" . nl2br($SC_Label) . "</TD>\r\n");
   $nm_saida->saida("    <TD class=\"scGridFieldEvenVert css_clientes_actividad_eco_det_line\"  " . $this->SC_nowrap . " ALIGN=\"\" VALIGN=\"\">" . $conteudo . "</TD>\r\n");
   $nm_saida->saida("   \r\n");
   $nm_saida->saida("  </TR>\r\n");
   $nm_saida->saida("  <TR class=\"scGridLabel\">\r\n");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['opcao'] == "pdf")
   {
       $this->SC_nowrap = "NOWRAP";
   }
   else
   {
       $this->SC_nowrap = "NOWRAP";
   }
   $SC_Label = (isset($this->New_label['clientes_act_inac'])) ? $this->New_label['clientes_act_inac'] : "Act Inac"; 
   $conteudo = trim(NM_encode_input(sc_strip_script($this->clientes_act_inac))); 
   $conteudo_original = $conteudo; 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ; 
          } 
          else    
          { 
              nmgp_Form_Num_Val($conteudo, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
          } 
          $str_tem_display = $conteudo;
   $nm_saida->saida("    <TD class=\"scGridLabelFont css_clientes_act_inac_det_label\"  >" . nl2br($SC_Label) . "</TD>\r\n");
   $nm_saida->saida("    <TD class=\"scGridFieldOddVert css_clientes_act_inac_det_line\"  " . $this->SC_nowrap . " ALIGN=\"\" VALIGN=\"\">" . $conteudo . "</TD>\r\n");
   $nm_saida->saida("   \r\n");
   $nm_saida->saida("  </TR>\r\n");
   $nm_saida->saida("  <TR class=\"scGridLabel\">\r\n");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['opcao'] == "pdf")
   {
       $this->SC_nowrap = "NOWRAP";
   }
   else
   {
       $this->SC_nowrap = "NOWRAP";
   }
   $SC_Label = (isset($this->New_label['clientes_regimen'])) ? $this->New_label['clientes_regimen'] : "Regimen"; 
   $conteudo = trim(NM_encode_input(sc_strip_script($this->clientes_regimen))); 
   $conteudo_original = $conteudo; 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ; 
          } 
          else    
          { 
              nmgp_Form_Num_Val($conteudo, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
          } 
          $str_tem_display = $conteudo;
   $nm_saida->saida("    <TD class=\"scGridLabelFont css_clientes_regimen_det_label\"  >" . nl2br($SC_Label) . "</TD>\r\n");
   $nm_saida->saida("    <TD class=\"scGridFieldEvenVert css_clientes_regimen_det_line\"  " . $this->SC_nowrap . " ALIGN=\"\" VALIGN=\"\">" . $conteudo . "</TD>\r\n");
   $nm_saida->saida("   \r\n");
   $nm_saida->saida("  </TR>\r\n");
   $nm_saida->saida("  <TR class=\"scGridLabel\">\r\n");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['opcao'] == "pdf")
   {
       $this->SC_nowrap = "";
   }
   else
   {
       $this->SC_nowrap = "";
   }
   $SC_Label = (isset($this->New_label['clientes_impuestos'])) ? $this->New_label['clientes_impuestos'] : "Impuestos"; 
   $conteudo = trim(sc_strip_script($this->clientes_impuestos)); 
   $conteudo_original = $conteudo; 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ; 
          } 
          $str_tem_display = $conteudo;
   $nm_saida->saida("    <TD class=\"scGridLabelFont css_clientes_impuestos_det_label\"  >" . nl2br($SC_Label) . "</TD>\r\n");
   $nm_saida->saida("    <TD class=\"scGridFieldOddVert css_clientes_impuestos_det_line\"  " . $this->SC_nowrap . " ALIGN=\"\" VALIGN=\"\">" . $conteudo . "</TD>\r\n");
   $nm_saida->saida("   \r\n");
   $nm_saida->saida("  </TR>\r\n");
   $nm_saida->saida("  <TR class=\"scGridLabel\">\r\n");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['opcao'] == "pdf")
   {
       $this->SC_nowrap = "NOWRAP";
   }
   else
   {
       $this->SC_nowrap = "NOWRAP";
   }
   $SC_Label = (isset($this->New_label['clientes_dscto_pago'])) ? $this->New_label['clientes_dscto_pago'] : "Dscto Pago"; 
   $conteudo = trim(NM_encode_input(sc_strip_script($this->clientes_dscto_pago))); 
   $conteudo_original = $conteudo; 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ; 
          } 
          else    
          { 
              nmgp_Form_Num_Val($conteudo, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "2", "S", "2", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
          } 
          $str_tem_display = $conteudo;
   $nm_saida->saida("    <TD class=\"scGridLabelFont css_clientes_dscto_pago_det_label\"  >" . nl2br($SC_Label) . "</TD>\r\n");
   $nm_saida->saida("    <TD class=\"scGridFieldEvenVert css_clientes_dscto_pago_det_line\"  " . $this->SC_nowrap . " ALIGN=\"\" VALIGN=\"\">" . $conteudo . "</TD>\r\n");
   $nm_saida->saida("   \r\n");
   $nm_saida->saida("  </TR>\r\n");
   $nm_saida->saida("  <TR class=\"scGridLabel\">\r\n");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['opcao'] == "pdf")
   {
       $this->SC_nowrap = "NOWRAP";
   }
   else
   {
       $this->SC_nowrap = "NOWRAP";
   }
   $SC_Label = (isset($this->New_label['clientes_cupo'])) ? $this->New_label['clientes_cupo'] : "Cupo"; 
   $conteudo = trim(NM_encode_input(sc_strip_script($this->clientes_cupo))); 
   $conteudo_original = $conteudo; 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ; 
          } 
          else    
          { 
              nmgp_Form_Num_Val($conteudo, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "2", "S", "2", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
          } 
          $str_tem_display = $conteudo;
   $nm_saida->saida("    <TD class=\"scGridLabelFont css_clientes_cupo_det_label\"  >" . nl2br($SC_Label) . "</TD>\r\n");
   $nm_saida->saida("    <TD class=\"scGridFieldOddVert css_clientes_cupo_det_line\"  " . $this->SC_nowrap . " ALIGN=\"\" VALIGN=\"\">" . $conteudo . "</TD>\r\n");
   $nm_saida->saida("   \r\n");
   $nm_saida->saida("  </TR>\r\n");
   $nm_saida->saida("  <TR class=\"scGridLabel\">\r\n");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['opcao'] == "pdf")
   {
       $this->SC_nowrap = "NOWRAP";
   }
   else
   {
       $this->SC_nowrap = "NOWRAP";
   }
   $SC_Label = (isset($this->New_label['clientes_plazo'])) ? $this->New_label['clientes_plazo'] : "Plazo"; 
   $conteudo = trim(NM_encode_input(sc_strip_script($this->clientes_plazo))); 
   $conteudo_original = $conteudo; 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ; 
          } 
          else    
          { 
              nmgp_Form_Num_Val($conteudo, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
          } 
          $str_tem_display = $conteudo;
   $nm_saida->saida("    <TD class=\"scGridLabelFont css_clientes_plazo_det_label\"  >" . nl2br($SC_Label) . "</TD>\r\n");
   $nm_saida->saida("    <TD class=\"scGridFieldEvenVert css_clientes_plazo_det_line\"  " . $this->SC_nowrap . " ALIGN=\"\" VALIGN=\"\">" . $conteudo . "</TD>\r\n");
   $nm_saida->saida("   \r\n");
   $nm_saida->saida("  </TR>\r\n");
   $nm_saida->saida("  <TR class=\"scGridLabel\">\r\n");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['opcao'] == "pdf")
   {
       $this->SC_nowrap = "";
   }
   else
   {
       $this->SC_nowrap = "";
   }
   $SC_Label = (isset($this->New_label['clientes_cod_fidelizar'])) ? $this->New_label['clientes_cod_fidelizar'] : "Cod Fidelizar"; 
   $conteudo = trim(sc_strip_script($this->clientes_cod_fidelizar)); 
   $conteudo_original = $conteudo; 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ; 
          } 
          $str_tem_display = $conteudo;
   $nm_saida->saida("    <TD class=\"scGridLabelFont css_clientes_cod_fidelizar_det_label\"  >" . nl2br($SC_Label) . "</TD>\r\n");
   $nm_saida->saida("    <TD class=\"scGridFieldOddVert css_clientes_cod_fidelizar_det_line\"  " . $this->SC_nowrap . " ALIGN=\"\" VALIGN=\"\">" . $conteudo . "</TD>\r\n");
   $nm_saida->saida("   \r\n");
   $nm_saida->saida("  </TR>\r\n");
   $nm_saida->saida("  <TR class=\"scGridLabel\">\r\n");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['opcao'] == "pdf")
   {
       $this->SC_nowrap = "";
   }
   else
   {
       $this->SC_nowrap = "";
   }
   $SC_Label = (isset($this->New_label['clientes_digito_verifica'])) ? $this->New_label['clientes_digito_verifica'] : "Digito Verifica"; 
   $conteudo = trim(sc_strip_script($this->clientes_digito_verifica)); 
   $conteudo_original = $conteudo; 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ; 
          } 
          $str_tem_display = $conteudo;
   $nm_saida->saida("    <TD class=\"scGridLabelFont css_clientes_digito_verifica_det_label\"  >" . nl2br($SC_Label) . "</TD>\r\n");
   $nm_saida->saida("    <TD class=\"scGridFieldEvenVert css_clientes_digito_verifica_det_line\"  " . $this->SC_nowrap . " ALIGN=\"\" VALIGN=\"\">" . $conteudo . "</TD>\r\n");
   $nm_saida->saida("   \r\n");
   $nm_saida->saida("  </TR>\r\n");
   $nm_saida->saida("  <TR class=\"scGridLabel\">\r\n");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['opcao'] == "pdf")
   {
       $this->SC_nowrap = "NOWRAP";
   }
   else
   {
       $this->SC_nowrap = "NOWRAP";
   }
   $SC_Label = (isset($this->New_label['clientes_asesor'])) ? $this->New_label['clientes_asesor'] : "Asesor"; 
   $conteudo = trim(NM_encode_input(sc_strip_script($this->clientes_asesor))); 
   $conteudo_original = $conteudo; 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ; 
          } 
          else    
          { 
              nmgp_Form_Num_Val($conteudo, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
          } 
          $str_tem_display = $conteudo;
   $nm_saida->saida("    <TD class=\"scGridLabelFont css_clientes_asesor_det_label\"  >" . nl2br($SC_Label) . "</TD>\r\n");
   $nm_saida->saida("    <TD class=\"scGridFieldOddVert css_clientes_asesor_det_line\"  " . $this->SC_nowrap . " ALIGN=\"\" VALIGN=\"\">" . $conteudo . "</TD>\r\n");
   $nm_saida->saida("   \r\n");
   $nm_saida->saida("  </TR>\r\n");
   $nm_saida->saida("  <TR class=\"scGridLabel\">\r\n");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['opcao'] == "pdf")
   {
       $this->SC_nowrap = "";
   }
   else
   {
       $this->SC_nowrap = "";
   }
   $SC_Label = (isset($this->New_label['clientes_celular'])) ? $this->New_label['clientes_celular'] : "Celular"; 
   $conteudo = trim(sc_strip_script($this->clientes_celular)); 
   $conteudo_original = $conteudo; 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ; 
          } 
          $str_tem_display = $conteudo;
   $nm_saida->saida("    <TD class=\"scGridLabelFont css_clientes_celular_det_label\"  >" . nl2br($SC_Label) . "</TD>\r\n");
   $nm_saida->saida("    <TD class=\"scGridFieldEvenVert css_clientes_celular_det_line\"  " . $this->SC_nowrap . " ALIGN=\"\" VALIGN=\"\">" . $conteudo . "</TD>\r\n");
   $nm_saida->saida("   \r\n");
   $nm_saida->saida("  </TR>\r\n");
   $nm_saida->saida("  <TR class=\"scGridLabel\">\r\n");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['opcao'] == "pdf")
   {
       $this->SC_nowrap = "";
   }
   else
   {
       $this->SC_nowrap = "";
   }
   $SC_Label = (isset($this->New_label['clientes_referido_por'])) ? $this->New_label['clientes_referido_por'] : "Referido Por"; 
   $conteudo = trim(sc_strip_script($this->clientes_referido_por)); 
   $conteudo_original = $conteudo; 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ; 
          } 
          $str_tem_display = $conteudo;
   $nm_saida->saida("    <TD class=\"scGridLabelFont css_clientes_referido_por_det_label\"  >" . nl2br($SC_Label) . "</TD>\r\n");
   $nm_saida->saida("    <TD class=\"scGridFieldOddVert css_clientes_referido_por_det_line\"  " . $this->SC_nowrap . " ALIGN=\"\" VALIGN=\"\">" . $conteudo . "</TD>\r\n");
   $nm_saida->saida("   \r\n");
   $nm_saida->saida("  </TR>\r\n");
   $nm_saida->saida("  <TR class=\"scGridLabel\">\r\n");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['opcao'] == "pdf")
   {
       $this->SC_nowrap = "";
   }
   else
   {
       $this->SC_nowrap = "";
   }
   $SC_Label = (isset($this->New_label['clientes_celular_referido'])) ? $this->New_label['clientes_celular_referido'] : "Celular Referido"; 
   $conteudo = trim(sc_strip_script($this->clientes_celular_referido)); 
   $conteudo_original = $conteudo; 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ; 
          } 
          $str_tem_display = $conteudo;
   $nm_saida->saida("    <TD class=\"scGridLabelFont css_clientes_celular_referido_det_label\"  >" . nl2br($SC_Label) . "</TD>\r\n");
   $nm_saida->saida("    <TD class=\"scGridFieldEvenVert css_clientes_celular_referido_det_line\"  " . $this->SC_nowrap . " ALIGN=\"\" VALIGN=\"\">" . $conteudo . "</TD>\r\n");
   $nm_saida->saida("   \r\n");
   $nm_saida->saida("  </TR>\r\n");
   $nm_saida->saida("  <TR class=\"scGridLabel\">\r\n");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['opcao'] == "pdf")
   {
       $this->SC_nowrap = "NOWRAP";
   }
   else
   {
       $this->SC_nowrap = "NOWRAP";
   }
   $SC_Label = (isset($this->New_label['clientes_exp_licencia'])) ? $this->New_label['clientes_exp_licencia'] : "Exp Licencia"; 
   $conteudo = trim(NM_encode_input(sc_strip_script($this->clientes_exp_licencia))); 
   $conteudo_original = $conteudo; 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ; 
          } 
          else    
          { 
               $conteudo_x =  $conteudo;
               nm_conv_limpa_dado($conteudo_x, "YYYY-MM-DD");
               if (is_numeric($conteudo_x) && $conteudo_x > 0) 
               { 
                   $this->nm_data->SetaData($conteudo, "YYYY-MM-DD");
                   $conteudo = $this->nm_data->FormataSaida($this->nm_data->FormatRegion("DT", "ddmmaaaa"));
               } 
          } 
          $str_tem_display = $conteudo;
   $nm_saida->saida("    <TD class=\"scGridLabelFont css_clientes_exp_licencia_det_label\"  >" . nl2br($SC_Label) . "</TD>\r\n");
   $nm_saida->saida("    <TD class=\"scGridFieldOddVert css_clientes_exp_licencia_det_line\"  " . $this->SC_nowrap . " ALIGN=\"\" VALIGN=\"\">" . $conteudo . "</TD>\r\n");
   $nm_saida->saida("   \r\n");
   $nm_saida->saida("  </TR>\r\n");
   $nm_saida->saida("  <TR class=\"scGridLabel\">\r\n");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['opcao'] == "pdf")
   {
       $this->SC_nowrap = "NOWRAP";
   }
   else
   {
       $this->SC_nowrap = "NOWRAP";
   }
   $SC_Label = (isset($this->New_label['clientes_vence_licencia'])) ? $this->New_label['clientes_vence_licencia'] : "Vence Licencia"; 
   $conteudo = trim(NM_encode_input(sc_strip_script($this->clientes_vence_licencia))); 
   $conteudo_original = $conteudo; 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ; 
          } 
          else    
          { 
               $conteudo_x =  $conteudo;
               nm_conv_limpa_dado($conteudo_x, "YYYY-MM-DD");
               if (is_numeric($conteudo_x) && $conteudo_x > 0) 
               { 
                   $this->nm_data->SetaData($conteudo, "YYYY-MM-DD");
                   $conteudo = $this->nm_data->FormataSaida($this->nm_data->FormatRegion("DT", "ddmmaaaa"));
               } 
          } 
          $str_tem_display = $conteudo;
   $nm_saida->saida("    <TD class=\"scGridLabelFont css_clientes_vence_licencia_det_label\"  >" . nl2br($SC_Label) . "</TD>\r\n");
   $nm_saida->saida("    <TD class=\"scGridFieldEvenVert css_clientes_vence_licencia_det_line\"  " . $this->SC_nowrap . " ALIGN=\"\" VALIGN=\"\">" . $conteudo . "</TD>\r\n");
   $nm_saida->saida("   \r\n");
   $nm_saida->saida("  </TR>\r\n");
   $nm_saida->saida("  <TR class=\"scGridLabel\">\r\n");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['opcao'] == "pdf")
   {
       $this->SC_nowrap = "NOWRAP";
   }
   else
   {
       $this->SC_nowrap = "NOWRAP";
   }
   $SC_Label = (isset($this->New_label['clientes_tarjeta_control'])) ? $this->New_label['clientes_tarjeta_control'] : "Tarjeta Control"; 
   $conteudo = trim(NM_encode_input(sc_strip_script($this->clientes_tarjeta_control))); 
   $conteudo_original = $conteudo; 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ; 
          } 
          else    
          { 
              nmgp_Form_Num_Val($conteudo, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
          } 
          $str_tem_display = $conteudo;
   $nm_saida->saida("    <TD class=\"scGridLabelFont css_clientes_tarjeta_control_det_label\"  >" . nl2br($SC_Label) . "</TD>\r\n");
   $nm_saida->saida("    <TD class=\"scGridFieldOddVert css_clientes_tarjeta_control_det_line\"  " . $this->SC_nowrap . " ALIGN=\"\" VALIGN=\"\">" . $conteudo . "</TD>\r\n");
   $nm_saida->saida("   \r\n");
   $nm_saida->saida("  </TR>\r\n");
   $nm_saida->saida("  <TR class=\"scGridLabel\">\r\n");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['opcao'] == "pdf")
   {
       $this->SC_nowrap = "NOWRAP";
   }
   else
   {
       $this->SC_nowrap = "NOWRAP";
   }
   $SC_Label = (isset($this->New_label['clientes_tipocuenta'])) ? $this->New_label['clientes_tipocuenta'] : "Tipocuenta"; 
   $conteudo = trim(NM_encode_input(sc_strip_script($this->clientes_tipocuenta))); 
   $conteudo_original = $conteudo; 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ; 
          } 
          else    
          { 
              nmgp_Form_Num_Val($conteudo, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
          } 
          $str_tem_display = $conteudo;
   $nm_saida->saida("    <TD class=\"scGridLabelFont css_clientes_tipocuenta_det_label\"  >" . nl2br($SC_Label) . "</TD>\r\n");
   $nm_saida->saida("    <TD class=\"scGridFieldEvenVert css_clientes_tipocuenta_det_line\"  " . $this->SC_nowrap . " ALIGN=\"\" VALIGN=\"\">" . $conteudo . "</TD>\r\n");
   $nm_saida->saida("   \r\n");
   $nm_saida->saida("  </TR>\r\n");
   $nm_saida->saida("  <TR class=\"scGridLabel\">\r\n");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['opcao'] == "pdf")
   {
       $this->SC_nowrap = "NOWRAP";
   }
   else
   {
       $this->SC_nowrap = "NOWRAP";
   }
   $SC_Label = (isset($this->New_label['clientes_conductor'])) ? $this->New_label['clientes_conductor'] : "Conductor"; 
   $conteudo = trim(NM_encode_input(sc_strip_script($this->clientes_conductor))); 
   $conteudo_original = $conteudo; 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ; 
          } 
          else    
          { 
              nmgp_Form_Num_Val($conteudo, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
          } 
          $str_tem_display = $conteudo;
   $nm_saida->saida("    <TD class=\"scGridLabelFont css_clientes_conductor_det_label\"  >" . nl2br($SC_Label) . "</TD>\r\n");
   $nm_saida->saida("    <TD class=\"scGridFieldOddVert css_clientes_conductor_det_line\"  " . $this->SC_nowrap . " ALIGN=\"\" VALIGN=\"\">" . $conteudo . "</TD>\r\n");
   $nm_saida->saida("   \r\n");
   $nm_saida->saida("  </TR>\r\n");
   $nm_saida->saida("  <TR class=\"scGridLabel\">\r\n");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['opcao'] == "pdf")
   {
       $this->SC_nowrap = "NOWRAP";
   }
   else
   {
       $this->SC_nowrap = "NOWRAP";
   }
   $SC_Label = (isset($this->New_label['clientes_sinanimodelucro'])) ? $this->New_label['clientes_sinanimodelucro'] : "Sinanimodelucro"; 
   $conteudo = trim(NM_encode_input(sc_strip_script($this->clientes_sinanimodelucro))); 
   $conteudo_original = $conteudo; 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ; 
          } 
          else    
          { 
              nmgp_Form_Num_Val($conteudo, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
          } 
          $str_tem_display = $conteudo;
   $nm_saida->saida("    <TD class=\"scGridLabelFont css_clientes_sinanimodelucro_det_label\"  >" . nl2br($SC_Label) . "</TD>\r\n");
   $nm_saida->saida("    <TD class=\"scGridFieldEvenVert css_clientes_sinanimodelucro_det_line\"  " . $this->SC_nowrap . " ALIGN=\"\" VALIGN=\"\">" . $conteudo . "</TD>\r\n");
   $nm_saida->saida("   \r\n");
   $nm_saida->saida("  </TR>\r\n");
   $nm_saida->saida("  <TR class=\"scGridLabel\">\r\n");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['opcao'] == "pdf")
   {
       $this->SC_nowrap = "NOWRAP";
   }
   else
   {
       $this->SC_nowrap = "NOWRAP";
   }
   $SC_Label = (isset($this->New_label['clientes_exento_iva'])) ? $this->New_label['clientes_exento_iva'] : "Exento Iva"; 
   $conteudo = trim(NM_encode_input(sc_strip_script($this->clientes_exento_iva))); 
   $conteudo_original = $conteudo; 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ; 
          } 
          else    
          { 
              nmgp_Form_Num_Val($conteudo, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
          } 
          $str_tem_display = $conteudo;
   $nm_saida->saida("    <TD class=\"scGridLabelFont css_clientes_exento_iva_det_label\"  >" . nl2br($SC_Label) . "</TD>\r\n");
   $nm_saida->saida("    <TD class=\"scGridFieldOddVert css_clientes_exento_iva_det_line\"  " . $this->SC_nowrap . " ALIGN=\"\" VALIGN=\"\">" . $conteudo . "</TD>\r\n");
   $nm_saida->saida("   \r\n");
   $nm_saida->saida("  </TR>\r\n");
   $nm_saida->saida("  <TR class=\"scGridLabel\">\r\n");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['opcao'] == "pdf")
   {
       $this->SC_nowrap = "NOWRAP";
   }
   else
   {
       $this->SC_nowrap = "NOWRAP";
   }
   $SC_Label = (isset($this->New_label['clientes_zona'])) ? $this->New_label['clientes_zona'] : "Zona"; 
   $conteudo = trim(NM_encode_input(sc_strip_script($this->clientes_zona))); 
   $conteudo_original = $conteudo; 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ; 
          } 
          else    
          { 
              nmgp_Form_Num_Val($conteudo, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
          } 
          $str_tem_display = $conteudo;
   $nm_saida->saida("    <TD class=\"scGridLabelFont css_clientes_zona_det_label\"  >" . nl2br($SC_Label) . "</TD>\r\n");
   $nm_saida->saida("    <TD class=\"scGridFieldEvenVert css_clientes_zona_det_line\"  " . $this->SC_nowrap . " ALIGN=\"\" VALIGN=\"\">" . $conteudo . "</TD>\r\n");
   $nm_saida->saida("   \r\n");
   $nm_saida->saida("  </TR>\r\n");
   $nm_saida->saida("  <TR class=\"scGridLabel\">\r\n");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['opcao'] == "pdf")
   {
       $this->SC_nowrap = "NOWRAP";
   }
   else
   {
       $this->SC_nowrap = "NOWRAP";
   }
   $SC_Label = (isset($this->New_label['clientes_fecha_ingreso'])) ? $this->New_label['clientes_fecha_ingreso'] : "Fecha Ingreso"; 
   $conteudo = trim(NM_encode_input(sc_strip_script($this->clientes_fecha_ingreso))); 
   $conteudo_original = $conteudo; 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ; 
          } 
          else    
          { 
               $conteudo_x =  $conteudo;
               nm_conv_limpa_dado($conteudo_x, "YYYY-MM-DD");
               if (is_numeric($conteudo_x) && $conteudo_x > 0) 
               { 
                   $this->nm_data->SetaData($conteudo, "YYYY-MM-DD");
                   $conteudo = $this->nm_data->FormataSaida($this->nm_data->FormatRegion("DT", "ddmmaaaa"));
               } 
          } 
          $str_tem_display = $conteudo;
   $nm_saida->saida("    <TD class=\"scGridLabelFont css_clientes_fecha_ingreso_det_label\"  >" . nl2br($SC_Label) . "</TD>\r\n");
   $nm_saida->saida("    <TD class=\"scGridFieldOddVert css_clientes_fecha_ingreso_det_line\"  " . $this->SC_nowrap . " ALIGN=\"\" VALIGN=\"\">" . $conteudo . "</TD>\r\n");
   $nm_saida->saida("   \r\n");
   $nm_saida->saida("  </TR>\r\n");
   $nm_saida->saida("  <TR class=\"scGridLabel\">\r\n");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['opcao'] == "pdf")
   {
       $this->SC_nowrap = "NOWRAP";
   }
   else
   {
       $this->SC_nowrap = "NOWRAP";
   }
   $SC_Label = (isset($this->New_label['clientes_sexo'])) ? $this->New_label['clientes_sexo'] : "GENERO"; 
   $conteudo = trim(NM_encode_input(sc_strip_script($this->clientes_sexo))); 
   $conteudo_original = $conteudo; 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ; 
          } 
          $this->Lookup->lookup_clientes_sexo($conteudo , $this->clientes_sexo) ; 
          $str_tem_display = $conteudo;
   $nm_saida->saida("    <TD class=\"scGridLabelFont css_clientes_sexo_det_label\"  >" . nl2br($SC_Label) . "</TD>\r\n");
   $nm_saida->saida("    <TD class=\"scGridFieldEvenVert css_clientes_sexo_det_line\"  " . $this->SC_nowrap . " ALIGN=\"\" VALIGN=\"\">" . $conteudo . "</TD>\r\n");
   $nm_saida->saida("   \r\n");
   $nm_saida->saida("  </TR>\r\n");
   $nm_saida->saida("  <TR class=\"scGridLabel\">\r\n");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['opcao'] == "pdf")
   {
       $this->SC_nowrap = "NOWRAP";
   }
   else
   {
       $this->SC_nowrap = "NOWRAP";
   }
   $SC_Label = (isset($this->New_label['clientes_fecha_nacimiento'])) ? $this->New_label['clientes_fecha_nacimiento'] : "Fecha Nacimiento"; 
   $conteudo = trim(NM_encode_input(sc_strip_script($this->clientes_fecha_nacimiento))); 
   $conteudo_original = $conteudo; 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ; 
          } 
          else    
          { 
               $conteudo_x =  $conteudo;
               nm_conv_limpa_dado($conteudo_x, "YYYY-MM-DD");
               if (is_numeric($conteudo_x) && $conteudo_x > 0) 
               { 
                   $this->nm_data->SetaData($conteudo, "YYYY-MM-DD");
                   $conteudo = $this->nm_data->FormataSaida($this->nm_data->FormatRegion("DT", "ddmmaaaa"));
               } 
          } 
          $str_tem_display = $conteudo;
   $nm_saida->saida("    <TD class=\"scGridLabelFont css_clientes_fecha_nacimiento_det_label\"  >" . nl2br($SC_Label) . "</TD>\r\n");
   $nm_saida->saida("    <TD class=\"scGridFieldOddVert css_clientes_fecha_nacimiento_det_line\"  " . $this->SC_nowrap . " ALIGN=\"\" VALIGN=\"\">" . $conteudo . "</TD>\r\n");
   $nm_saida->saida("   \r\n");
   $nm_saida->saida("  </TR>\r\n");
   $nm_saida->saida("  <TR class=\"scGridLabel\">\r\n");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['opcao'] == "pdf")
   {
       $this->SC_nowrap = "NOWRAP";
   }
   else
   {
       $this->SC_nowrap = "NOWRAP";
   }
   $SC_Label = (isset($this->New_label['clientes_estado_civil'])) ? $this->New_label['clientes_estado_civil'] : "ESTADO_CIVIL"; 
   $conteudo = trim(NM_encode_input(sc_strip_script($this->clientes_estado_civil))); 
   $conteudo_original = $conteudo; 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ; 
          } 
          $this->Lookup->lookup_clientes_estado_civil($conteudo , $this->clientes_estado_civil) ; 
          $str_tem_display = $conteudo;
   $nm_saida->saida("    <TD class=\"scGridLabelFont css_clientes_estado_civil_det_label\"  >" . nl2br($SC_Label) . "</TD>\r\n");
   $nm_saida->saida("    <TD class=\"scGridFieldEvenVert css_clientes_estado_civil_det_line\"  " . $this->SC_nowrap . " ALIGN=\"\" VALIGN=\"\">" . $conteudo . "</TD>\r\n");
   $nm_saida->saida("   \r\n");
   $nm_saida->saida("  </TR>\r\n");
   $nm_saida->saida("  <TR class=\"scGridLabel\">\r\n");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['opcao'] == "pdf")
   {
       $this->SC_nowrap = "NOWRAP";
   }
   else
   {
       $this->SC_nowrap = "NOWRAP";
   }
   $SC_Label = (isset($this->New_label['clientes_aplica_aiu'])) ? $this->New_label['clientes_aplica_aiu'] : "Aplica Aiu"; 
   $conteudo = trim(NM_encode_input(sc_strip_script($this->clientes_aplica_aiu))); 
   $conteudo_original = $conteudo; 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ; 
          } 
          else    
          { 
              nmgp_Form_Num_Val($conteudo, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
          } 
          $str_tem_display = $conteudo;
   $nm_saida->saida("    <TD class=\"scGridLabelFont css_clientes_aplica_aiu_det_label\"  >" . nl2br($SC_Label) . "</TD>\r\n");
   $nm_saida->saida("    <TD class=\"scGridFieldOddVert css_clientes_aplica_aiu_det_line\"  " . $this->SC_nowrap . " ALIGN=\"\" VALIGN=\"\">" . $conteudo . "</TD>\r\n");
   $nm_saida->saida("   \r\n");
   $nm_saida->saida("  </TR>\r\n");
   $nm_saida->saida("  <TR class=\"scGridLabel\">\r\n");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['opcao'] == "pdf")
   {
       $this->SC_nowrap = "NOWRAP";
   }
   else
   {
       $this->SC_nowrap = "NOWRAP";
   }
   $SC_Label = (isset($this->New_label['clientes_admon_aiu'])) ? $this->New_label['clientes_admon_aiu'] : "Admon Aiu"; 
   $conteudo = trim(NM_encode_input(sc_strip_script($this->clientes_admon_aiu))); 
   $conteudo_original = $conteudo; 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ; 
          } 
          else    
          { 
              nmgp_Form_Num_Val($conteudo, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "2", "S", "2", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
          } 
          $str_tem_display = $conteudo;
   $nm_saida->saida("    <TD class=\"scGridLabelFont css_clientes_admon_aiu_det_label\"  >" . nl2br($SC_Label) . "</TD>\r\n");
   $nm_saida->saida("    <TD class=\"scGridFieldEvenVert css_clientes_admon_aiu_det_line\"  " . $this->SC_nowrap . " ALIGN=\"\" VALIGN=\"\">" . $conteudo . "</TD>\r\n");
   $nm_saida->saida("   \r\n");
   $nm_saida->saida("  </TR>\r\n");
   $nm_saida->saida("  <TR class=\"scGridLabel\">\r\n");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['opcao'] == "pdf")
   {
       $this->SC_nowrap = "NOWRAP";
   }
   else
   {
       $this->SC_nowrap = "NOWRAP";
   }
   $SC_Label = (isset($this->New_label['clientes_imprev_aiu'])) ? $this->New_label['clientes_imprev_aiu'] : "Imprev Aiu"; 
   $conteudo = trim(NM_encode_input(sc_strip_script($this->clientes_imprev_aiu))); 
   $conteudo_original = $conteudo; 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ; 
          } 
          else    
          { 
              nmgp_Form_Num_Val($conteudo, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "2", "S", "2", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
          } 
          $str_tem_display = $conteudo;
   $nm_saida->saida("    <TD class=\"scGridLabelFont css_clientes_imprev_aiu_det_label\"  >" . nl2br($SC_Label) . "</TD>\r\n");
   $nm_saida->saida("    <TD class=\"scGridFieldOddVert css_clientes_imprev_aiu_det_line\"  " . $this->SC_nowrap . " ALIGN=\"\" VALIGN=\"\">" . $conteudo . "</TD>\r\n");
   $nm_saida->saida("   \r\n");
   $nm_saida->saida("  </TR>\r\n");
   $nm_saida->saida("  <TR class=\"scGridLabel\">\r\n");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['opcao'] == "pdf")
   {
       $this->SC_nowrap = "NOWRAP";
   }
   else
   {
       $this->SC_nowrap = "NOWRAP";
   }
   $SC_Label = (isset($this->New_label['clientes_utilidad_aiu'])) ? $this->New_label['clientes_utilidad_aiu'] : "Utilidad Aiu"; 
   $conteudo = trim(NM_encode_input(sc_strip_script($this->clientes_utilidad_aiu))); 
   $conteudo_original = $conteudo; 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ; 
          } 
          else    
          { 
              nmgp_Form_Num_Val($conteudo, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "2", "S", "2", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
          } 
          $str_tem_display = $conteudo;
   $nm_saida->saida("    <TD class=\"scGridLabelFont css_clientes_utilidad_aiu_det_label\"  >" . nl2br($SC_Label) . "</TD>\r\n");
   $nm_saida->saida("    <TD class=\"scGridFieldEvenVert css_clientes_utilidad_aiu_det_line\"  " . $this->SC_nowrap . " ALIGN=\"\" VALIGN=\"\">" . $conteudo . "</TD>\r\n");
   $nm_saida->saida("   \r\n");
   $nm_saida->saida("  </TR>\r\n");
   $nm_saida->saida("  <TR class=\"scGridLabel\">\r\n");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['opcao'] == "pdf")
   {
       $this->SC_nowrap = "NOWRAP";
   }
   else
   {
       $this->SC_nowrap = "NOWRAP";
   }
   $SC_Label = (isset($this->New_label['clientes_iva_aiu'])) ? $this->New_label['clientes_iva_aiu'] : "Iva Aiu"; 
   $conteudo = trim(NM_encode_input(sc_strip_script($this->clientes_iva_aiu))); 
   $conteudo_original = $conteudo; 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ; 
          } 
          else    
          { 
              nmgp_Form_Num_Val($conteudo, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
          } 
          $str_tem_display = $conteudo;
   $nm_saida->saida("    <TD class=\"scGridLabelFont css_clientes_iva_aiu_det_label\"  >" . nl2br($SC_Label) . "</TD>\r\n");
   $nm_saida->saida("    <TD class=\"scGridFieldOddVert css_clientes_iva_aiu_det_line\"  " . $this->SC_nowrap . " ALIGN=\"\" VALIGN=\"\">" . $conteudo . "</TD>\r\n");
   $nm_saida->saida("   \r\n");
   $nm_saida->saida("  </TR>\r\n");
   $nm_saida->saida("  <TR class=\"scGridLabel\">\r\n");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['opcao'] == "pdf")
   {
       $this->SC_nowrap = "NOWRAP";
   }
   else
   {
       $this->SC_nowrap = "NOWRAP";
   }
   $SC_Label = (isset($this->New_label['clientes_reteiva_aiu'])) ? $this->New_label['clientes_reteiva_aiu'] : "Reteiva Aiu"; 
   $conteudo = trim(NM_encode_input(sc_strip_script($this->clientes_reteiva_aiu))); 
   $conteudo_original = $conteudo; 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ; 
          } 
          else    
          { 
              nmgp_Form_Num_Val($conteudo, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
          } 
          $str_tem_display = $conteudo;
   $nm_saida->saida("    <TD class=\"scGridLabelFont css_clientes_reteiva_aiu_det_label\"  >" . nl2br($SC_Label) . "</TD>\r\n");
   $nm_saida->saida("    <TD class=\"scGridFieldEvenVert css_clientes_reteiva_aiu_det_line\"  " . $this->SC_nowrap . " ALIGN=\"\" VALIGN=\"\">" . $conteudo . "</TD>\r\n");
   $nm_saida->saida("   \r\n");
   $nm_saida->saida("  </TR>\r\n");
   $nm_saida->saida("  <TR class=\"scGridLabel\">\r\n");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['opcao'] == "pdf")
   {
       $this->SC_nowrap = "NOWRAP";
   }
   else
   {
       $this->SC_nowrap = "NOWRAP";
   }
   $SC_Label = (isset($this->New_label['clientes_compra_aiu'])) ? $this->New_label['clientes_compra_aiu'] : "Compra Aiu"; 
   $conteudo = trim(NM_encode_input(sc_strip_script($this->clientes_compra_aiu))); 
   $conteudo_original = $conteudo; 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ; 
          } 
          else    
          { 
              nmgp_Form_Num_Val($conteudo, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
          } 
          $str_tem_display = $conteudo;
   $nm_saida->saida("    <TD class=\"scGridLabelFont css_clientes_compra_aiu_det_label\"  >" . nl2br($SC_Label) . "</TD>\r\n");
   $nm_saida->saida("    <TD class=\"scGridFieldOddVert css_clientes_compra_aiu_det_line\"  " . $this->SC_nowrap . " ALIGN=\"\" VALIGN=\"\">" . $conteudo . "</TD>\r\n");
   $nm_saida->saida("   \r\n");
   $nm_saida->saida("  </TR>\r\n");
   $nm_saida->saida("  <TR class=\"scGridLabel\">\r\n");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['opcao'] == "pdf")
   {
       $this->SC_nowrap = "";
   }
   else
   {
       $this->SC_nowrap = "";
   }
   $SC_Label = (isset($this->New_label['clientes_obligaciones'])) ? $this->New_label['clientes_obligaciones'] : "Obligaciones"; 
   $conteudo = trim(sc_strip_script($this->clientes_obligaciones)); 
   $conteudo_original = $conteudo; 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ; 
          } 
          $str_tem_display = $conteudo;
   $nm_saida->saida("    <TD class=\"scGridLabelFont css_clientes_obligaciones_det_label\"  >" . nl2br($SC_Label) . "</TD>\r\n");
   $nm_saida->saida("    <TD class=\"scGridFieldEvenVert css_clientes_obligaciones_det_line\"  " . $this->SC_nowrap . " ALIGN=\"\" VALIGN=\"\">" . $conteudo . "</TD>\r\n");
   $nm_saida->saida("   \r\n");
   $nm_saida->saida("  </TR>\r\n");
   $nm_saida->saida("  <TR class=\"scGridLabel\">\r\n");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['opcao'] == "pdf")
   {
       $this->SC_nowrap = "";
   }
   else
   {
       $this->SC_nowrap = "";
   }
   $SC_Label = (isset($this->New_label['clientes_tributos'])) ? $this->New_label['clientes_tributos'] : "Tributos"; 
   $conteudo = trim(sc_strip_script($this->clientes_tributos)); 
   $conteudo_original = $conteudo; 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ; 
          } 
          $str_tem_display = $conteudo;
   $nm_saida->saida("    <TD class=\"scGridLabelFont css_clientes_tributos_det_label\"  >" . nl2br($SC_Label) . "</TD>\r\n");
   $nm_saida->saida("    <TD class=\"scGridFieldOddVert css_clientes_tributos_det_line\"  " . $this->SC_nowrap . " ALIGN=\"\" VALIGN=\"\">" . $conteudo . "</TD>\r\n");
   $nm_saida->saida("   \r\n");
   $nm_saida->saida("  </TR>\r\n");
   $nm_saida->saida("  <TR class=\"scGridLabel\">\r\n");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['opcao'] == "pdf")
   {
       $this->SC_nowrap = "";
   }
   else
   {
       $this->SC_nowrap = "";
   }
   $SC_Label = (isset($this->New_label['clientes_zona_postal'])) ? $this->New_label['clientes_zona_postal'] : "Zona Postal"; 
   $conteudo = trim(sc_strip_script($this->clientes_zona_postal)); 
   $conteudo_original = $conteudo; 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ; 
          } 
          $str_tem_display = $conteudo;
   $nm_saida->saida("    <TD class=\"scGridLabelFont css_clientes_zona_postal_det_label\"  >" . nl2br($SC_Label) . "</TD>\r\n");
   $nm_saida->saida("    <TD class=\"scGridFieldEvenVert css_clientes_zona_postal_det_line\"  " . $this->SC_nowrap . " ALIGN=\"\" VALIGN=\"\">" . $conteudo . "</TD>\r\n");
   $nm_saida->saida("   \r\n");
   $nm_saida->saida("  </TR>\r\n");
   $nm_saida->saida("  <TR class=\"scGridLabel\">\r\n");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['opcao'] == "pdf")
   {
       $this->SC_nowrap = "";
   }
   else
   {
       $this->SC_nowrap = "";
   }
   $SC_Label = (isset($this->New_label['clientes_usuario'])) ? $this->New_label['clientes_usuario'] : "Usuario"; 
   $conteudo = trim(sc_strip_script($this->clientes_usuario)); 
   $conteudo_original = $conteudo; 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ; 
          } 
          $str_tem_display = $conteudo;
   $nm_saida->saida("    <TD class=\"scGridLabelFont css_clientes_usuario_det_label\"  >" . nl2br($SC_Label) . "</TD>\r\n");
   $nm_saida->saida("    <TD class=\"scGridFieldOddVert css_clientes_usuario_det_line\"  " . $this->SC_nowrap . " ALIGN=\"\" VALIGN=\"\">" . $conteudo . "</TD>\r\n");
   $nm_saida->saida("   \r\n");
   $nm_saida->saida("  </TR>\r\n");
   $nm_saida->saida("  <TR class=\"scGridLabel\">\r\n");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['opcao'] == "pdf")
   {
       $this->SC_nowrap = "NOWRAP";
   }
   else
   {
       $this->SC_nowrap = "NOWRAP";
   }
   $SC_Label = (isset($this->New_label['clientes_pais'])) ? $this->New_label['clientes_pais'] : "Pais"; 
   $conteudo = trim(NM_encode_input(sc_strip_script($this->clientes_pais))); 
   $conteudo_original = $conteudo; 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ; 
          } 
          else    
          { 
              nmgp_Form_Num_Val($conteudo, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
          } 
          $str_tem_display = $conteudo;
   $nm_saida->saida("    <TD class=\"scGridLabelFont css_clientes_pais_det_label\"  >" . nl2br($SC_Label) . "</TD>\r\n");
   $nm_saida->saida("    <TD class=\"scGridFieldEvenVert css_clientes_pais_det_line\"  " . $this->SC_nowrap . " ALIGN=\"\" VALIGN=\"\">" . $conteudo . "</TD>\r\n");
   $nm_saida->saida("   \r\n");
   $nm_saida->saida("  </TR>\r\n");
   $nm_saida->saida("  <TR class=\"scGridLabel\">\r\n");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['opcao'] == "pdf")
   {
       $this->SC_nowrap = "NOWRAP";
   }
   else
   {
       $this->SC_nowrap = "NOWRAP";
   }
   $SC_Label = (isset($this->New_label['clientes_id_mandante'])) ? $this->New_label['clientes_id_mandante'] : "Id Mandante"; 
   $conteudo = trim(NM_encode_input(sc_strip_script($this->clientes_id_mandante))); 
   $conteudo_original = $conteudo; 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ; 
          } 
          else    
          { 
              nmgp_Form_Num_Val($conteudo, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
          } 
          $str_tem_display = $conteudo;
   $nm_saida->saida("    <TD class=\"scGridLabelFont css_clientes_id_mandante_det_label\"  >" . nl2br($SC_Label) . "</TD>\r\n");
   $nm_saida->saida("    <TD class=\"scGridFieldOddVert css_clientes_id_mandante_det_line\"  " . $this->SC_nowrap . " ALIGN=\"\" VALIGN=\"\">" . $conteudo . "</TD>\r\n");
   $nm_saida->saida("   \r\n");
   $nm_saida->saida("  </TR>\r\n");
   $nm_saida->saida("  <TR class=\"scGridLabel\">\r\n");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['opcao'] == "pdf")
   {
       $this->SC_nowrap = "NOWRAP";
   }
   else
   {
       $this->SC_nowrap = "NOWRAP";
   }
   $SC_Label = (isset($this->New_label['clientes_grupo_sanguineo_gs'])) ? $this->New_label['clientes_grupo_sanguineo_gs'] : "GRUPO_SANGUINEO"; 
   $conteudo = trim(NM_encode_input(sc_strip_script($this->clientes_grupo_sanguineo_gs))); 
   $conteudo_original = $conteudo; 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ; 
          } 
          $this->Lookup->lookup_clientes_grupo_sanguineo_gs($conteudo , $this->clientes_grupo_sanguineo_gs) ; 
          $str_tem_display = $conteudo;
   $nm_saida->saida("    <TD class=\"scGridLabelFont css_clientes_grupo_sanguineo_gs_det_label\"  >" . nl2br($SC_Label) . "</TD>\r\n");
   $nm_saida->saida("    <TD class=\"scGridFieldEvenVert css_clientes_grupo_sanguineo_gs_det_line\"  " . $this->SC_nowrap . " ALIGN=\"\" VALIGN=\"\">" . $conteudo . "</TD>\r\n");
   $nm_saida->saida("   \r\n");
   $nm_saida->saida("  </TR>\r\n");
   $nm_saida->saida("  <TR class=\"scGridLabel\">\r\n");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['opcao'] == "pdf")
   {
       $this->SC_nowrap = "NOWRAP";
   }
   else
   {
       $this->SC_nowrap = "NOWRAP";
   }
   $SC_Label = (isset($this->New_label['clientes_tipo_usuario_gs'])) ? $this->New_label['clientes_tipo_usuario_gs'] : "Tipo Usuario Gs"; 
   $conteudo = trim(NM_encode_input(sc_strip_script($this->clientes_tipo_usuario_gs))); 
   $conteudo_original = $conteudo; 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ; 
          } 
          else    
          { 
              nmgp_Form_Num_Val($conteudo, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
          } 
          $str_tem_display = $conteudo;
   $nm_saida->saida("    <TD class=\"scGridLabelFont css_clientes_tipo_usuario_gs_det_label\"  >" . nl2br($SC_Label) . "</TD>\r\n");
   $nm_saida->saida("    <TD class=\"scGridFieldOddVert css_clientes_tipo_usuario_gs_det_line\"  " . $this->SC_nowrap . " ALIGN=\"\" VALIGN=\"\">" . $conteudo . "</TD>\r\n");
   $nm_saida->saida("   \r\n");
   $nm_saida->saida("  </TR>\r\n");
   $nm_saida->saida("  <TR class=\"scGridLabel\">\r\n");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['opcao'] == "pdf")
   {
       $this->SC_nowrap = "NOWRAP";
   }
   else
   {
       $this->SC_nowrap = "NOWRAP";
   }
   $SC_Label = (isset($this->New_label['clientes_nivel_estudio_gs'])) ? $this->New_label['clientes_nivel_estudio_gs'] : "ESCOLARIDAD"; 
   $conteudo = trim(NM_encode_input(sc_strip_script($this->clientes_nivel_estudio_gs))); 
   $conteudo_original = $conteudo; 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ; 
          } 
          $this->Lookup->lookup_clientes_nivel_estudio_gs($conteudo , $this->clientes_nivel_estudio_gs) ; 
          $str_tem_display = $conteudo;
   $nm_saida->saida("    <TD class=\"scGridLabelFont css_clientes_nivel_estudio_gs_det_label\"  >" . nl2br($SC_Label) . "</TD>\r\n");
   $nm_saida->saida("    <TD class=\"scGridFieldEvenVert css_clientes_nivel_estudio_gs_det_line\"  " . $this->SC_nowrap . " ALIGN=\"\" VALIGN=\"\">" . $conteudo . "</TD>\r\n");
   $nm_saida->saida("   \r\n");
   $nm_saida->saida("  </TR>\r\n");
   $nm_saida->saida("  <TR class=\"scGridLabel\">\r\n");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['opcao'] == "pdf")
   {
       $this->SC_nowrap = "";
   }
   else
   {
       $this->SC_nowrap = "";
   }
   $SC_Label = (isset($this->New_label['clientes_ocupacion_gs'])) ? $this->New_label['clientes_ocupacion_gs'] : "Ocupación"; 
   $conteudo = trim(sc_strip_script($this->clientes_ocupacion_gs)); 
   $conteudo_original = $conteudo; 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ; 
          } 
          $str_tem_display = $conteudo;
   $nm_saida->saida("    <TD class=\"scGridLabelFont css_clientes_ocupacion_gs_det_label\"  >" . nl2br($SC_Label) . "</TD>\r\n");
   $nm_saida->saida("    <TD class=\"scGridFieldOddVert css_clientes_ocupacion_gs_det_line\"  " . $this->SC_nowrap . " ALIGN=\"\" VALIGN=\"\">" . $conteudo . "</TD>\r\n");
   $nm_saida->saida("   \r\n");
   $nm_saida->saida("  </TR>\r\n");
   $nm_saida->saida("  <TR class=\"scGridLabel\">\r\n");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['opcao'] == "pdf")
   {
       $this->SC_nowrap = "NOWRAP";
   }
   else
   {
       $this->SC_nowrap = "";
   }
   $SC_Label = (isset($this->New_label['clientes_eps_gs'])) ? $this->New_label['clientes_eps_gs'] : "ENTIDAD_SALUD"; 
   $conteudo = trim(NM_encode_input(sc_strip_script($this->clientes_eps_gs))); 
   $conteudo_original = $conteudo; 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ; 
          } 
          $this->Lookup->lookup_clientes_eps_gs($conteudo , $this->clientes_eps_gs) ; 
          $str_tem_display = $conteudo;
   $nm_saida->saida("    <TD class=\"scGridLabelFont css_clientes_eps_gs_det_label\"  >" . nl2br($SC_Label) . "</TD>\r\n");
   $nm_saida->saida("    <TD class=\"scGridFieldEvenVert css_clientes_eps_gs_det_line\"  " . $this->SC_nowrap . " ALIGN=\"\" VALIGN=\"\">" . $conteudo . "</TD>\r\n");
   $nm_saida->saida("   \r\n");
   $nm_saida->saida("  </TR>\r\n");
   $nm_saida->saida("  <TR class=\"scGridLabel\">\r\n");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['opcao'] == "pdf")
   {
       $this->SC_nowrap = "NOWRAP";
   }
   else
   {
       $this->SC_nowrap = "";
   }
   $SC_Label = (isset($this->New_label['clientes_fondo_pensiones_gs'])) ? $this->New_label['clientes_fondo_pensiones_gs'] : "ENTIDAD_PENSION"; 
   $conteudo = trim(NM_encode_input(sc_strip_script($this->clientes_fondo_pensiones_gs))); 
   $conteudo_original = $conteudo; 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ; 
          } 
          $this->Lookup->lookup_clientes_fondo_pensiones_gs($conteudo , $this->clientes_fondo_pensiones_gs) ; 
          $str_tem_display = $conteudo;
   $nm_saida->saida("    <TD class=\"scGridLabelFont css_clientes_fondo_pensiones_gs_det_label\"  >" . nl2br($SC_Label) . "</TD>\r\n");
   $nm_saida->saida("    <TD class=\"scGridFieldOddVert css_clientes_fondo_pensiones_gs_det_line\"  " . $this->SC_nowrap . " ALIGN=\"\" VALIGN=\"\">" . $conteudo . "</TD>\r\n");
   $nm_saida->saida("   \r\n");
   $nm_saida->saida("  </TR>\r\n");
   $nm_saida->saida("  <TR class=\"scGridLabel\">\r\n");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['opcao'] == "pdf")
   {
       $this->SC_nowrap = "NOWRAP";
   }
   else
   {
       $this->SC_nowrap = "NOWRAP";
   }
   $SC_Label = (isset($this->New_label['clientes_arl_gs'])) ? $this->New_label['clientes_arl_gs'] : "Arl Gs"; 
   $conteudo = trim(NM_encode_input(sc_strip_script($this->clientes_arl_gs))); 
   $conteudo_original = $conteudo; 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ; 
          } 
          else    
          { 
              nmgp_Form_Num_Val($conteudo, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
          } 
          $str_tem_display = $conteudo;
   $nm_saida->saida("    <TD class=\"scGridLabelFont css_clientes_arl_gs_det_label\"  >" . nl2br($SC_Label) . "</TD>\r\n");
   $nm_saida->saida("    <TD class=\"scGridFieldEvenVert css_clientes_arl_gs_det_line\"  " . $this->SC_nowrap . " ALIGN=\"\" VALIGN=\"\">" . $conteudo . "</TD>\r\n");
   $nm_saida->saida("   \r\n");
   $nm_saida->saida("  </TR>\r\n");
   $nm_saida->saida("  <TR class=\"scGridLabel\">\r\n");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['opcao'] == "pdf")
   {
       $this->SC_nowrap = "NOWRAP";
   }
   else
   {
       $this->SC_nowrap = "NOWRAP";
   }
   $SC_Label = (isset($this->New_label['clientes_pais_nacimiento_gs'])) ? $this->New_label['clientes_pais_nacimiento_gs'] : "Pais Nacimiento Gs"; 
   $conteudo = trim(NM_encode_input(sc_strip_script($this->clientes_pais_nacimiento_gs))); 
   $conteudo_original = $conteudo; 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ; 
          } 
          else    
          { 
              nmgp_Form_Num_Val($conteudo, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
          } 
          $str_tem_display = $conteudo;
   $nm_saida->saida("    <TD class=\"scGridLabelFont css_clientes_pais_nacimiento_gs_det_label\"  >" . nl2br($SC_Label) . "</TD>\r\n");
   $nm_saida->saida("    <TD class=\"scGridFieldOddVert css_clientes_pais_nacimiento_gs_det_line\"  " . $this->SC_nowrap . " ALIGN=\"\" VALIGN=\"\">" . $conteudo . "</TD>\r\n");
   $nm_saida->saida("   \r\n");
   $nm_saida->saida("  </TR>\r\n");
   $nm_saida->saida("  <TR class=\"scGridLabel\">\r\n");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['opcao'] == "pdf")
   {
       $this->SC_nowrap = "NOWRAP";
   }
   else
   {
       $this->SC_nowrap = "NOWRAP";
   }
   $SC_Label = (isset($this->New_label['clientes_dep_nacimiento_gs'])) ? $this->New_label['clientes_dep_nacimiento_gs'] : "Dep Nacimiento Gs"; 
   $conteudo = trim(NM_encode_input(sc_strip_script($this->clientes_dep_nacimiento_gs))); 
   $conteudo_original = $conteudo; 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ; 
          } 
          else    
          { 
              nmgp_Form_Num_Val($conteudo, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
          } 
          $str_tem_display = $conteudo;
   $nm_saida->saida("    <TD class=\"scGridLabelFont css_clientes_dep_nacimiento_gs_det_label\"  >" . nl2br($SC_Label) . "</TD>\r\n");
   $nm_saida->saida("    <TD class=\"scGridFieldEvenVert css_clientes_dep_nacimiento_gs_det_line\"  " . $this->SC_nowrap . " ALIGN=\"\" VALIGN=\"\">" . $conteudo . "</TD>\r\n");
   $nm_saida->saida("   \r\n");
   $nm_saida->saida("  </TR>\r\n");
   $nm_saida->saida("  <TR class=\"scGridLabel\">\r\n");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['opcao'] == "pdf")
   {
       $this->SC_nowrap = "NOWRAP";
   }
   else
   {
       $this->SC_nowrap = "NOWRAP";
   }
   $SC_Label = (isset($this->New_label['clientes_mun_nacimiento_gs'])) ? $this->New_label['clientes_mun_nacimiento_gs'] : "Mun Nacimiento Gs"; 
   $conteudo = trim(NM_encode_input(sc_strip_script($this->clientes_mun_nacimiento_gs))); 
   $conteudo_original = $conteudo; 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ; 
          } 
          else    
          { 
              nmgp_Form_Num_Val($conteudo, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
          } 
          $str_tem_display = $conteudo;
   $nm_saida->saida("    <TD class=\"scGridLabelFont css_clientes_mun_nacimiento_gs_det_label\"  >" . nl2br($SC_Label) . "</TD>\r\n");
   $nm_saida->saida("    <TD class=\"scGridFieldOddVert css_clientes_mun_nacimiento_gs_det_line\"  " . $this->SC_nowrap . " ALIGN=\"\" VALIGN=\"\">" . $conteudo . "</TD>\r\n");
   $nm_saida->saida("   \r\n");
   $nm_saida->saida("  </TR>\r\n");
   $nm_saida->saida("  <TR class=\"scGridLabel\">\r\n");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['opcao'] == "pdf")
   {
       $this->SC_nowrap = "";
   }
   else
   {
       $this->SC_nowrap = "";
   }
   $SC_Label = (isset($this->New_label['clientes_contactoemergencia_gs'])) ? $this->New_label['clientes_contactoemergencia_gs'] : "Contactoemergencia Gs"; 
   $conteudo = trim(sc_strip_script($this->clientes_contactoemergencia_gs)); 
   $conteudo_original = $conteudo; 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ; 
          } 
          $str_tem_display = $conteudo;
   $nm_saida->saida("    <TD class=\"scGridLabelFont css_clientes_contactoemergencia_gs_det_label\"  >" . nl2br($SC_Label) . "</TD>\r\n");
   $nm_saida->saida("    <TD class=\"scGridFieldEvenVert css_clientes_contactoemergencia_gs_det_line\"  " . $this->SC_nowrap . " ALIGN=\"\" VALIGN=\"\">" . $conteudo . "</TD>\r\n");
   $nm_saida->saida("   \r\n");
   $nm_saida->saida("  </TR>\r\n");
   $nm_saida->saida("  <TR class=\"scGridLabel\">\r\n");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['opcao'] == "pdf")
   {
       $this->SC_nowrap = "";
   }
   else
   {
       $this->SC_nowrap = "";
   }
   $SC_Label = (isset($this->New_label['clientes_tel_contacto_gs'])) ? $this->New_label['clientes_tel_contacto_gs'] : "Tel Contacto Gs"; 
   $conteudo = trim(sc_strip_script($this->clientes_tel_contacto_gs)); 
   $conteudo_original = $conteudo; 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ; 
          } 
          $str_tem_display = $conteudo;
   $nm_saida->saida("    <TD class=\"scGridLabelFont css_clientes_tel_contacto_gs_det_label\"  >" . nl2br($SC_Label) . "</TD>\r\n");
   $nm_saida->saida("    <TD class=\"scGridFieldOddVert css_clientes_tel_contacto_gs_det_line\"  " . $this->SC_nowrap . " ALIGN=\"\" VALIGN=\"\">" . $conteudo . "</TD>\r\n");
   $nm_saida->saida("   \r\n");
   $nm_saida->saida("  </TR>\r\n");
   $nm_saida->saida("  <TR class=\"scGridLabel\">\r\n");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['opcao'] == "pdf")
   {
       $this->SC_nowrap = "";
   }
   else
   {
       $this->SC_nowrap = "";
   }
   $SC_Label = (isset($this->New_label['clientes_foto_gs'])) ? $this->New_label['clientes_foto_gs'] : "Foto Gs"; 
   $conteudo = trim(sc_strip_script($this->clientes_foto_gs)); 
   $conteudo_original = $conteudo; 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ; 
          } 
          $str_tem_display = $conteudo;
   $nm_saida->saida("    <TD class=\"scGridLabelFont css_clientes_foto_gs_det_label\"  >" . nl2br($SC_Label) . "</TD>\r\n");
   $nm_saida->saida("    <TD class=\"scGridFieldEvenVert css_clientes_foto_gs_det_line\"  " . $this->SC_nowrap . " ALIGN=\"\" VALIGN=\"\">" . $conteudo . "</TD>\r\n");
   $nm_saida->saida("   \r\n");
   $nm_saida->saida("  </TR>\r\n");
   $nm_saida->saida("  <TR class=\"scGridLabel\">\r\n");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['opcao'] == "pdf")
   {
       $this->SC_nowrap = "NOWRAP";
   }
   else
   {
       $this->SC_nowrap = "NOWRAP";
   }
   $SC_Label = (isset($this->New_label['clientes_lista_precios'])) ? $this->New_label['clientes_lista_precios'] : "Lista Precios"; 
   $conteudo = trim(NM_encode_input(sc_strip_script($this->clientes_lista_precios))); 
   $conteudo_original = $conteudo; 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ; 
          } 
          else    
          { 
              nmgp_Form_Num_Val($conteudo, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
          } 
          $str_tem_display = $conteudo;
   $nm_saida->saida("    <TD class=\"scGridLabelFont css_clientes_lista_precios_det_label\"  >" . nl2br($SC_Label) . "</TD>\r\n");
   $nm_saida->saida("    <TD class=\"scGridFieldOddVert css_clientes_lista_precios_det_line\"  " . $this->SC_nowrap . " ALIGN=\"\" VALIGN=\"\">" . $conteudo . "</TD>\r\n");
   $nm_saida->saida("   \r\n");
   $nm_saida->saida("  </TR>\r\n");
   $nm_saida->saida("  <TR class=\"scGridLabel\">\r\n");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['opcao'] == "pdf")
   {
       $this->SC_nowrap = "NOWRAP";
   }
   else
   {
       $this->SC_nowrap = "NOWRAP";
   }
   $SC_Label = (isset($this->New_label['clientes_tipo_asesor'])) ? $this->New_label['clientes_tipo_asesor'] : "Tipo Asesor"; 
   $conteudo = trim(NM_encode_input(sc_strip_script($this->clientes_tipo_asesor))); 
   $conteudo_original = $conteudo; 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ; 
          } 
          else    
          { 
              nmgp_Form_Num_Val($conteudo, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
          } 
          $str_tem_display = $conteudo;
   $nm_saida->saida("    <TD class=\"scGridLabelFont css_clientes_tipo_asesor_det_label\"  >" . nl2br($SC_Label) . "</TD>\r\n");
   $nm_saida->saida("    <TD class=\"scGridFieldEvenVert css_clientes_tipo_asesor_det_line\"  " . $this->SC_nowrap . " ALIGN=\"\" VALIGN=\"\">" . $conteudo . "</TD>\r\n");
   $nm_saida->saida("   \r\n");
   $nm_saida->saida("  </TR>\r\n");
   $nm_saida->saida("  <TR class=\"scGridLabel\">\r\n");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['opcao'] == "pdf")
   {
       $this->SC_nowrap = "NOWRAP";
   }
   else
   {
       $this->SC_nowrap = "NOWRAP";
   }
   $SC_Label = (isset($this->New_label['clientes_asesor_int'])) ? $this->New_label['clientes_asesor_int'] : "Asesor Int"; 
   $conteudo = trim(NM_encode_input(sc_strip_script($this->clientes_asesor_int))); 
   $conteudo_original = $conteudo; 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ; 
          } 
          else    
          { 
              nmgp_Form_Num_Val($conteudo, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
          } 
          $str_tem_display = $conteudo;
   $nm_saida->saida("    <TD class=\"scGridLabelFont css_clientes_asesor_int_det_label\"  >" . nl2br($SC_Label) . "</TD>\r\n");
   $nm_saida->saida("    <TD class=\"scGridFieldOddVert css_clientes_asesor_int_det_line\"  " . $this->SC_nowrap . " ALIGN=\"\" VALIGN=\"\">" . $conteudo . "</TD>\r\n");
   $nm_saida->saida("   \r\n");
   $nm_saida->saida("  </TR>\r\n");
   $nm_saida->saida("  <TR class=\"scGridLabel\">\r\n");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['opcao'] == "pdf")
   {
       $this->SC_nowrap = "";
   }
   else
   {
       $this->SC_nowrap = "";
   }
   $SC_Label = (isset($this->New_label['clientes_new_dsctopp'])) ? $this->New_label['clientes_new_dsctopp'] : "New Dsctopp"; 
   $conteudo = trim(sc_strip_script($this->clientes_new_dsctopp)); 
   $conteudo_original = $conteudo; 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ; 
          } 
          $str_tem_display = $conteudo;
   $nm_saida->saida("    <TD class=\"scGridLabelFont css_clientes_new_dsctopp_det_label\"  >" . nl2br($SC_Label) . "</TD>\r\n");
   $nm_saida->saida("    <TD class=\"scGridFieldEvenVert css_clientes_new_dsctopp_det_line\"  " . $this->SC_nowrap . " ALIGN=\"\" VALIGN=\"\">" . $conteudo . "</TD>\r\n");
   $nm_saida->saida("   \r\n");
   $nm_saida->saida("  </TR>\r\n");
   $nm_saida->saida("  <TR class=\"scGridLabel\">\r\n");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['opcao'] == "pdf")
   {
       $this->SC_nowrap = "NOWRAP";
   }
   else
   {
       $this->SC_nowrap = "NOWRAP";
   }
   $SC_Label = (isset($this->New_label['clientes_fl_centro_costo'])) ? $this->New_label['clientes_fl_centro_costo'] : "Fl Centro Costo"; 
   $conteudo = trim(NM_encode_input(sc_strip_script($this->clientes_fl_centro_costo))); 
   $conteudo_original = $conteudo; 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ; 
          } 
          else    
          { 
              nmgp_Form_Num_Val($conteudo, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
          } 
          $str_tem_display = $conteudo;
   $nm_saida->saida("    <TD class=\"scGridLabelFont css_clientes_fl_centro_costo_det_label\"  >" . nl2br($SC_Label) . "</TD>\r\n");
   $nm_saida->saida("    <TD class=\"scGridFieldOddVert css_clientes_fl_centro_costo_det_line\"  " . $this->SC_nowrap . " ALIGN=\"\" VALIGN=\"\">" . $conteudo . "</TD>\r\n");
   $nm_saida->saida("   \r\n");
   $nm_saida->saida("  </TR>\r\n");
   $nm_saida->saida("  <TR class=\"scGridLabel\">\r\n");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['opcao'] == "pdf")
   {
       $this->SC_nowrap = "NOWRAP";
   }
   else
   {
       $this->SC_nowrap = "NOWRAP";
   }
   $SC_Label = (isset($this->New_label['clientes_apl_puntos'])) ? $this->New_label['clientes_apl_puntos'] : "Apl Puntos"; 
   $conteudo = trim(NM_encode_input(sc_strip_script($this->clientes_apl_puntos))); 
   $conteudo_original = $conteudo; 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ; 
          } 
          else    
          { 
              nmgp_Form_Num_Val($conteudo, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
          } 
          $str_tem_display = $conteudo;
   $nm_saida->saida("    <TD class=\"scGridLabelFont css_clientes_apl_puntos_det_label\"  >" . nl2br($SC_Label) . "</TD>\r\n");
   $nm_saida->saida("    <TD class=\"scGridFieldEvenVert css_clientes_apl_puntos_det_line\"  " . $this->SC_nowrap . " ALIGN=\"\" VALIGN=\"\">" . $conteudo . "</TD>\r\n");
   $nm_saida->saida("   \r\n");
   $nm_saida->saida("  </TR>\r\n");
   $nm_saida->saida("  <TR class=\"scGridLabel\">\r\n");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['opcao'] == "pdf")
   {
       $this->SC_nowrap = "";
   }
   else
   {
       $this->SC_nowrap = "";
   }
   $SC_Label = (isset($this->New_label['clientes_pass'])) ? $this->New_label['clientes_pass'] : "Pass"; 
   $conteudo = trim(sc_strip_script($this->clientes_pass)); 
   $conteudo_original = $conteudo; 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ; 
          } 
          $str_tem_display = $conteudo;
   $nm_saida->saida("    <TD class=\"scGridLabelFont css_clientes_pass_det_label\"  >" . nl2br($SC_Label) . "</TD>\r\n");
   $nm_saida->saida("    <TD class=\"scGridFieldOddVert css_clientes_pass_det_line\"  " . $this->SC_nowrap . " ALIGN=\"\" VALIGN=\"\">" . $conteudo . "</TD>\r\n");
   $nm_saida->saida("   \r\n");
   $nm_saida->saida("  </TR>\r\n");
   $nm_saida->saida("  <TR class=\"scGridLabel\">\r\n");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['opcao'] == "pdf")
   {
       $this->SC_nowrap = "NOWRAP";
   }
   else
   {
       $this->SC_nowrap = "NOWRAP";
   }
   $SC_Label = (isset($this->New_label['clientes_enviar_saldos'])) ? $this->New_label['clientes_enviar_saldos'] : "Enviar Saldos"; 
   $conteudo = trim(NM_encode_input(sc_strip_script($this->clientes_enviar_saldos))); 
   $conteudo_original = $conteudo; 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ; 
          } 
          else    
          { 
              nmgp_Form_Num_Val($conteudo, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
          } 
          $str_tem_display = $conteudo;
   $nm_saida->saida("    <TD class=\"scGridLabelFont css_clientes_enviar_saldos_det_label\"  >" . nl2br($SC_Label) . "</TD>\r\n");
   $nm_saida->saida("    <TD class=\"scGridFieldEvenVert css_clientes_enviar_saldos_det_line\"  " . $this->SC_nowrap . " ALIGN=\"\" VALIGN=\"\">" . $conteudo . "</TD>\r\n");
   $nm_saida->saida("   \r\n");
   $nm_saida->saida("  </TR>\r\n");
   $nm_saida->saida("  <TR class=\"scGridLabel\">\r\n");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['opcao'] == "pdf")
   {
       $this->SC_nowrap = "NOWRAP";
   }
   else
   {
       $this->SC_nowrap = "NOWRAP";
   }
   $SC_Label = (isset($this->New_label['clientes_profesion_id'])) ? $this->New_label['clientes_profesion_id'] : "Profesion Id"; 
   $conteudo = trim(NM_encode_input(sc_strip_script($this->clientes_profesion_id))); 
   $conteudo_original = $conteudo; 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ; 
          } 
          else    
          { 
              nmgp_Form_Num_Val($conteudo, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
          } 
          $str_tem_display = $conteudo;
   $nm_saida->saida("    <TD class=\"scGridLabelFont css_clientes_profesion_id_det_label\"  >" . nl2br($SC_Label) . "</TD>\r\n");
   $nm_saida->saida("    <TD class=\"scGridFieldOddVert css_clientes_profesion_id_det_line\"  " . $this->SC_nowrap . " ALIGN=\"\" VALIGN=\"\">" . $conteudo . "</TD>\r\n");
   $nm_saida->saida("   \r\n");
   $nm_saida->saida("  </TR>\r\n");
   $nm_saida->saida("  <TR class=\"scGridLabel\">\r\n");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['opcao'] == "pdf")
   {
       $this->SC_nowrap = "NOWRAP";
   }
   else
   {
       $this->SC_nowrap = "NOWRAP";
   }
   $SC_Label = (isset($this->New_label['clientes_corregimiento_vereda'])) ? $this->New_label['clientes_corregimiento_vereda'] : "Corregimiento Vereda"; 
   $conteudo = trim(NM_encode_input(sc_strip_script($this->clientes_corregimiento_vereda))); 
   $conteudo_original = $conteudo; 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ; 
          } 
          else    
          { 
              nmgp_Form_Num_Val($conteudo, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
          } 
          $str_tem_display = $conteudo;
   $nm_saida->saida("    <TD class=\"scGridLabelFont css_clientes_corregimiento_vereda_det_label\"  >" . nl2br($SC_Label) . "</TD>\r\n");
   $nm_saida->saida("    <TD class=\"scGridFieldEvenVert css_clientes_corregimiento_vereda_det_line\"  " . $this->SC_nowrap . " ALIGN=\"\" VALIGN=\"\">" . $conteudo . "</TD>\r\n");
   $nm_saida->saida("   \r\n");
   $nm_saida->saida("  </TR>\r\n");
   $nm_saida->saida("  <TR class=\"scGridLabel\">\r\n");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['opcao'] == "pdf")
   {
       $this->SC_nowrap = "NOWRAP";
   }
   else
   {
       $this->SC_nowrap = "NOWRAP";
   }
   $SC_Label = (isset($this->New_label['gs_agenda_id'])) ? $this->New_label['gs_agenda_id'] : "Id"; 
   $conteudo = trim(NM_encode_input(sc_strip_script($this->gs_agenda_id))); 
   $conteudo_original = $conteudo; 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ; 
          } 
          else    
          { 
              nmgp_Form_Num_Val($conteudo, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
          } 
          $str_tem_display = $conteudo;
   $nm_saida->saida("    <TD class=\"scGridLabelFont css_gs_agenda_id_det_label\"  >" . nl2br($SC_Label) . "</TD>\r\n");
   $nm_saida->saida("    <TD class=\"scGridFieldOddVert css_gs_agenda_id_det_line\"  " . $this->SC_nowrap . " ALIGN=\"\" VALIGN=\"\">" . $conteudo . "</TD>\r\n");
   $nm_saida->saida("   \r\n");
   $nm_saida->saida("  </TR>\r\n");
   $nm_saida->saida("  <TR class=\"scGridLabel\">\r\n");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['opcao'] == "pdf")
   {
       $this->SC_nowrap = "";
   }
   else
   {
       $this->SC_nowrap = "";
   }
   $SC_Label = (isset($this->New_label['gs_agenda_title'])) ? $this->New_label['gs_agenda_title'] : "Title"; 
   $conteudo = trim(sc_strip_script($this->gs_agenda_title)); 
   $conteudo_original = $conteudo; 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ; 
          } 
          $str_tem_display = $conteudo;
   $nm_saida->saida("    <TD class=\"scGridLabelFont css_gs_agenda_title_det_label\"  >" . nl2br($SC_Label) . "</TD>\r\n");
   $nm_saida->saida("    <TD class=\"scGridFieldEvenVert css_gs_agenda_title_det_line\"  " . $this->SC_nowrap . " ALIGN=\"\" VALIGN=\"\">" . $conteudo . "</TD>\r\n");
   $nm_saida->saida("   \r\n");
   $nm_saida->saida("  </TR>\r\n");
   $nm_saida->saida("  <TR class=\"scGridLabel\">\r\n");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['opcao'] == "pdf")
   {
       $this->SC_nowrap = "";
   }
   else
   {
       $this->SC_nowrap = "";
   }
   $SC_Label = (isset($this->New_label['gs_agenda_description'])) ? $this->New_label['gs_agenda_description'] : "Description"; 
   $conteudo = trim(sc_strip_script($this->gs_agenda_description)); 
   $conteudo_original = $conteudo; 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ; 
          } 
          $str_tem_display = $conteudo;
   $nm_saida->saida("    <TD class=\"scGridLabelFont css_gs_agenda_description_det_label\"  >" . nl2br($SC_Label) . "</TD>\r\n");
   $nm_saida->saida("    <TD class=\"scGridFieldOddVert css_gs_agenda_description_det_line\"  " . $this->SC_nowrap . " ALIGN=\"\" VALIGN=\"\">" . $conteudo . "</TD>\r\n");
   $nm_saida->saida("   \r\n");
   $nm_saida->saida("  </TR>\r\n");
   $nm_saida->saida("  <TR class=\"scGridLabel\">\r\n");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['opcao'] == "pdf")
   {
       $this->SC_nowrap = "NOWRAP";
   }
   else
   {
       $this->SC_nowrap = "NOWRAP";
   }
   $SC_Label = (isset($this->New_label['gs_agenda_start_date'])) ? $this->New_label['gs_agenda_start_date'] : "Start Date"; 
   $conteudo = trim(NM_encode_input(sc_strip_script($this->gs_agenda_start_date))); 
   $conteudo_original = $conteudo; 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ; 
          } 
          else    
          { 
               $conteudo_x =  $conteudo;
               nm_conv_limpa_dado($conteudo_x, "YYYY-MM-DD");
               if (is_numeric($conteudo_x) && $conteudo_x > 0) 
               { 
                   $this->nm_data->SetaData($conteudo, "YYYY-MM-DD");
                   $conteudo = $this->nm_data->FormataSaida($this->nm_data->FormatRegion("DT", "ddmmaaaa"));
               } 
          } 
          $str_tem_display = $conteudo;
   $nm_saida->saida("    <TD class=\"scGridLabelFont css_gs_agenda_start_date_det_label\"  >" . nl2br($SC_Label) . "</TD>\r\n");
   $nm_saida->saida("    <TD class=\"scGridFieldEvenVert css_gs_agenda_start_date_det_line\"  " . $this->SC_nowrap . " ALIGN=\"\" VALIGN=\"\">" . $conteudo . "</TD>\r\n");
   $nm_saida->saida("   \r\n");
   $nm_saida->saida("  </TR>\r\n");
   $nm_saida->saida("  <TR class=\"scGridLabel\">\r\n");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['opcao'] == "pdf")
   {
       $this->SC_nowrap = "NOWRAP";
   }
   else
   {
       $this->SC_nowrap = "NOWRAP";
   }
   $SC_Label = (isset($this->New_label['gs_agenda_start_time'])) ? $this->New_label['gs_agenda_start_time'] : "Start Time"; 
   $conteudo = trim(NM_encode_input(sc_strip_script($this->gs_agenda_start_time))); 
   $conteudo_original = $conteudo; 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ; 
          } 
          else    
          { 
               $conteudo_x =  $conteudo;
               nm_conv_limpa_dado($conteudo_x, "HH:II:SS");
               if (is_numeric($conteudo_x) && strlen($conteudo_x) > 0) 
               { 
                   $this->nm_data->SetaData($conteudo, "HH:II:SS");
                   $conteudo = $this->nm_data->FormataSaida($this->nm_data->FormatRegion("HH", "hhiiss"));
               } 
          } 
          $str_tem_display = $conteudo;
   $nm_saida->saida("    <TD class=\"scGridLabelFont css_gs_agenda_start_time_det_label\"  >" . nl2br($SC_Label) . "</TD>\r\n");
   $nm_saida->saida("    <TD class=\"scGridFieldOddVert css_gs_agenda_start_time_det_line\"  " . $this->SC_nowrap . " ALIGN=\"\" VALIGN=\"\">" . $conteudo . "</TD>\r\n");
   $nm_saida->saida("   \r\n");
   $nm_saida->saida("  </TR>\r\n");
   $nm_saida->saida("  <TR class=\"scGridLabel\">\r\n");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['opcao'] == "pdf")
   {
       $this->SC_nowrap = "NOWRAP";
   }
   else
   {
       $this->SC_nowrap = "NOWRAP";
   }
   $SC_Label = (isset($this->New_label['gs_agenda_end_date'])) ? $this->New_label['gs_agenda_end_date'] : "End Date"; 
   $conteudo = trim(NM_encode_input(sc_strip_script($this->gs_agenda_end_date))); 
   $conteudo_original = $conteudo; 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ; 
          } 
          else    
          { 
               $conteudo_x =  $conteudo;
               nm_conv_limpa_dado($conteudo_x, "YYYY-MM-DD");
               if (is_numeric($conteudo_x) && $conteudo_x > 0) 
               { 
                   $this->nm_data->SetaData($conteudo, "YYYY-MM-DD");
                   $conteudo = $this->nm_data->FormataSaida($this->nm_data->FormatRegion("DT", "ddmmaaaa"));
               } 
          } 
          $str_tem_display = $conteudo;
   $nm_saida->saida("    <TD class=\"scGridLabelFont css_gs_agenda_end_date_det_label\"  >" . nl2br($SC_Label) . "</TD>\r\n");
   $nm_saida->saida("    <TD class=\"scGridFieldEvenVert css_gs_agenda_end_date_det_line\"  " . $this->SC_nowrap . " ALIGN=\"\" VALIGN=\"\">" . $conteudo . "</TD>\r\n");
   $nm_saida->saida("   \r\n");
   $nm_saida->saida("  </TR>\r\n");
   $nm_saida->saida("  <TR class=\"scGridLabel\">\r\n");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['opcao'] == "pdf")
   {
       $this->SC_nowrap = "NOWRAP";
   }
   else
   {
       $this->SC_nowrap = "NOWRAP";
   }
   $SC_Label = (isset($this->New_label['gs_agenda_end_time'])) ? $this->New_label['gs_agenda_end_time'] : "End Time"; 
   $conteudo = trim(NM_encode_input(sc_strip_script($this->gs_agenda_end_time))); 
   $conteudo_original = $conteudo; 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ; 
          } 
          else    
          { 
               $conteudo_x =  $conteudo;
               nm_conv_limpa_dado($conteudo_x, "HH:II:SS");
               if (is_numeric($conteudo_x) && strlen($conteudo_x) > 0) 
               { 
                   $this->nm_data->SetaData($conteudo, "HH:II:SS");
                   $conteudo = $this->nm_data->FormataSaida($this->nm_data->FormatRegion("HH", "hhiiss"));
               } 
          } 
          $str_tem_display = $conteudo;
   $nm_saida->saida("    <TD class=\"scGridLabelFont css_gs_agenda_end_time_det_label\"  >" . nl2br($SC_Label) . "</TD>\r\n");
   $nm_saida->saida("    <TD class=\"scGridFieldOddVert css_gs_agenda_end_time_det_line\"  " . $this->SC_nowrap . " ALIGN=\"\" VALIGN=\"\">" . $conteudo . "</TD>\r\n");
   $nm_saida->saida("   \r\n");
   $nm_saida->saida("  </TR>\r\n");
   $nm_saida->saida("  <TR class=\"scGridLabel\">\r\n");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['opcao'] == "pdf")
   {
       $this->SC_nowrap = "";
   }
   else
   {
       $this->SC_nowrap = "";
   }
   $SC_Label = (isset($this->New_label['gs_agenda_recurrence'])) ? $this->New_label['gs_agenda_recurrence'] : "Recurrence"; 
   $conteudo = trim(sc_strip_script($this->gs_agenda_recurrence)); 
   $conteudo_original = $conteudo; 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ; 
          } 
          $str_tem_display = $conteudo;
   $nm_saida->saida("    <TD class=\"scGridLabelFont css_gs_agenda_recurrence_det_label\"  >" . nl2br($SC_Label) . "</TD>\r\n");
   $nm_saida->saida("    <TD class=\"scGridFieldEvenVert css_gs_agenda_recurrence_det_line\"  " . $this->SC_nowrap . " ALIGN=\"\" VALIGN=\"\">" . $conteudo . "</TD>\r\n");
   $nm_saida->saida("   \r\n");
   $nm_saida->saida("  </TR>\r\n");
   $nm_saida->saida("  <TR class=\"scGridLabel\">\r\n");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['opcao'] == "pdf")
   {
       $this->SC_nowrap = "";
   }
   else
   {
       $this->SC_nowrap = "";
   }
   $SC_Label = (isset($this->New_label['gs_agenda_period'])) ? $this->New_label['gs_agenda_period'] : "Period"; 
   $conteudo = trim(sc_strip_script($this->gs_agenda_period)); 
   $conteudo_original = $conteudo; 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ; 
          } 
          $str_tem_display = $conteudo;
   $nm_saida->saida("    <TD class=\"scGridLabelFont css_gs_agenda_period_det_label\"  >" . nl2br($SC_Label) . "</TD>\r\n");
   $nm_saida->saida("    <TD class=\"scGridFieldOddVert css_gs_agenda_period_det_line\"  " . $this->SC_nowrap . " ALIGN=\"\" VALIGN=\"\">" . $conteudo . "</TD>\r\n");
   $nm_saida->saida("   \r\n");
   $nm_saida->saida("  </TR>\r\n");
   $nm_saida->saida("  <TR class=\"scGridLabel\">\r\n");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['opcao'] == "pdf")
   {
       $this->SC_nowrap = "NOWRAP";
   }
   else
   {
       $this->SC_nowrap = "NOWRAP";
   }
   $SC_Label = (isset($this->New_label['gs_agenda_tipo_cita'])) ? $this->New_label['gs_agenda_tipo_cita'] : "Tipo Cita"; 
   $conteudo = trim(NM_encode_input(sc_strip_script($this->gs_agenda_tipo_cita))); 
   $conteudo_original = $conteudo; 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ; 
          } 
          else    
          { 
              nmgp_Form_Num_Val($conteudo, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
          } 
          $str_tem_display = $conteudo;
   $nm_saida->saida("    <TD class=\"scGridLabelFont css_gs_agenda_tipo_cita_det_label\"  >" . nl2br($SC_Label) . "</TD>\r\n");
   $nm_saida->saida("    <TD class=\"scGridFieldEvenVert css_gs_agenda_tipo_cita_det_line\"  " . $this->SC_nowrap . " ALIGN=\"\" VALIGN=\"\">" . $conteudo . "</TD>\r\n");
   $nm_saida->saida("   \r\n");
   $nm_saida->saida("  </TR>\r\n");
   $nm_saida->saida("  <TR class=\"scGridLabel\">\r\n");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['opcao'] == "pdf")
   {
       $this->SC_nowrap = "";
   }
   else
   {
       $this->SC_nowrap = "";
   }
   $SC_Label = (isset($this->New_label['gs_agenda_id_medico'])) ? $this->New_label['gs_agenda_id_medico'] : "Id Medico"; 
   $conteudo = trim(sc_strip_script($this->gs_agenda_id_medico)); 
   $conteudo_original = $conteudo; 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ; 
          } 
          $str_tem_display = $conteudo;
   $nm_saida->saida("    <TD class=\"scGridLabelFont css_gs_agenda_id_medico_det_label\"  >" . nl2br($SC_Label) . "</TD>\r\n");
   $nm_saida->saida("    <TD class=\"scGridFieldOddVert css_gs_agenda_id_medico_det_line\"  " . $this->SC_nowrap . " ALIGN=\"\" VALIGN=\"\">" . $conteudo . "</TD>\r\n");
   $nm_saida->saida("   \r\n");
   $nm_saida->saida("  </TR>\r\n");
   $nm_saida->saida("  <TR class=\"scGridLabel\">\r\n");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['opcao'] == "pdf")
   {
       $this->SC_nowrap = "NOWRAP";
   }
   else
   {
       $this->SC_nowrap = "NOWRAP";
   }
   $SC_Label = (isset($this->New_label['gs_agenda_id_paciente'])) ? $this->New_label['gs_agenda_id_paciente'] : "Id Paciente"; 
   $conteudo = trim(NM_encode_input(sc_strip_script($this->gs_agenda_id_paciente))); 
   $conteudo_original = $conteudo; 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ; 
          } 
          else    
          { 
              nmgp_Form_Num_Val($conteudo, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
          } 
          $str_tem_display = $conteudo;
   $nm_saida->saida("    <TD class=\"scGridLabelFont css_gs_agenda_id_paciente_det_label\"  >" . nl2br($SC_Label) . "</TD>\r\n");
   $nm_saida->saida("    <TD class=\"scGridFieldEvenVert css_gs_agenda_id_paciente_det_line\"  " . $this->SC_nowrap . " ALIGN=\"\" VALIGN=\"\">" . $conteudo . "</TD>\r\n");
   $nm_saida->saida("   \r\n");
   $nm_saida->saida("  </TR>\r\n");
   $nm_saida->saida("  <TR class=\"scGridLabel\">\r\n");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['opcao'] == "pdf")
   {
       $this->SC_nowrap = "NOWRAP";
   }
   else
   {
       $this->SC_nowrap = "NOWRAP";
   }
   $SC_Label = (isset($this->New_label['gs_agenda_estado_cita'])) ? $this->New_label['gs_agenda_estado_cita'] : "Estado Cita"; 
   $conteudo = trim(NM_encode_input(sc_strip_script($this->gs_agenda_estado_cita))); 
   $conteudo_original = $conteudo; 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ; 
          } 
          else    
          { 
              nmgp_Form_Num_Val($conteudo, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
          } 
          $str_tem_display = $conteudo;
   $nm_saida->saida("    <TD class=\"scGridLabelFont css_gs_agenda_estado_cita_det_label\"  >" . nl2br($SC_Label) . "</TD>\r\n");
   $nm_saida->saida("    <TD class=\"scGridFieldOddVert css_gs_agenda_estado_cita_det_line\"  " . $this->SC_nowrap . " ALIGN=\"\" VALIGN=\"\">" . $conteudo . "</TD>\r\n");
   $nm_saida->saida("   \r\n");
   $nm_saida->saida("  </TR>\r\n");
   $nm_saida->saida("  <TR class=\"scGridLabel\">\r\n");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['opcao'] == "pdf")
   {
       $this->SC_nowrap = "NOWRAP";
   }
   else
   {
       $this->SC_nowrap = "NOWRAP";
   }
   $SC_Label = (isset($this->New_label['gs_agenda_fecha_solicitud'])) ? $this->New_label['gs_agenda_fecha_solicitud'] : "Fecha Solicitud"; 
   $conteudo = trim(NM_encode_input(sc_strip_script($this->gs_agenda_fecha_solicitud))); 
   $conteudo_original = $conteudo; 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ; 
          } 
          else    
          { 
               $conteudo_x =  $conteudo;
               nm_conv_limpa_dado($conteudo_x, "YYYY-MM-DD");
               if (is_numeric($conteudo_x) && $conteudo_x > 0) 
               { 
                   $this->nm_data->SetaData($conteudo, "YYYY-MM-DD");
                   $conteudo = $this->nm_data->FormataSaida($this->nm_data->FormatRegion("DT", "ddmmaaaa"));
               } 
          } 
          $str_tem_display = $conteudo;
   $nm_saida->saida("    <TD class=\"scGridLabelFont css_gs_agenda_fecha_solicitud_det_label\"  >" . nl2br($SC_Label) . "</TD>\r\n");
   $nm_saida->saida("    <TD class=\"scGridFieldEvenVert css_gs_agenda_fecha_solicitud_det_line\"  " . $this->SC_nowrap . " ALIGN=\"\" VALIGN=\"\">" . $conteudo . "</TD>\r\n");
   $nm_saida->saida("   \r\n");
   $nm_saida->saida("  </TR>\r\n");
   $nm_saida->saida("  <TR class=\"scGridLabel\">\r\n");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['opcao'] == "pdf")
   {
       $this->SC_nowrap = "NOWRAP";
   }
   else
   {
       $this->SC_nowrap = "NOWRAP";
   }
   $SC_Label = (isset($this->New_label['gs_agenda_fecha_asign_req'])) ? $this->New_label['gs_agenda_fecha_asign_req'] : "Fecha Asign Req"; 
   $conteudo = trim(NM_encode_input(sc_strip_script($this->gs_agenda_fecha_asign_req))); 
   $conteudo_original = $conteudo; 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ; 
          } 
          else    
          { 
               $conteudo_x =  $conteudo;
               nm_conv_limpa_dado($conteudo_x, "YYYY-MM-DD");
               if (is_numeric($conteudo_x) && $conteudo_x > 0) 
               { 
                   $this->nm_data->SetaData($conteudo, "YYYY-MM-DD");
                   $conteudo = $this->nm_data->FormataSaida($this->nm_data->FormatRegion("DT", "ddmmaaaa"));
               } 
          } 
          $str_tem_display = $conteudo;
   $nm_saida->saida("    <TD class=\"scGridLabelFont css_gs_agenda_fecha_asign_req_det_label\"  >" . nl2br($SC_Label) . "</TD>\r\n");
   $nm_saida->saida("    <TD class=\"scGridFieldOddVert css_gs_agenda_fecha_asign_req_det_line\"  " . $this->SC_nowrap . " ALIGN=\"\" VALIGN=\"\">" . $conteudo . "</TD>\r\n");
   $nm_saida->saida("   \r\n");
   $nm_saida->saida("  </TR>\r\n");
   $nm_saida->saida("  <TR class=\"scGridLabel\">\r\n");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['opcao'] == "pdf")
   {
       $this->SC_nowrap = "NOWRAP";
   }
   else
   {
       $this->SC_nowrap = "NOWRAP";
   }
   $SC_Label = (isset($this->New_label['gs_agenda_diff_req_asign'])) ? $this->New_label['gs_agenda_diff_req_asign'] : "Diff Req Asign"; 
   $conteudo = trim(NM_encode_input(sc_strip_script($this->gs_agenda_diff_req_asign))); 
   $conteudo_original = $conteudo; 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ; 
          } 
          else    
          { 
              nmgp_Form_Num_Val($conteudo, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
          } 
          $str_tem_display = $conteudo;
   $nm_saida->saida("    <TD class=\"scGridLabelFont css_gs_agenda_diff_req_asign_det_label\"  >" . nl2br($SC_Label) . "</TD>\r\n");
   $nm_saida->saida("    <TD class=\"scGridFieldEvenVert css_gs_agenda_diff_req_asign_det_line\"  " . $this->SC_nowrap . " ALIGN=\"\" VALIGN=\"\">" . $conteudo . "</TD>\r\n");
   $nm_saida->saida("   \r\n");
   $nm_saida->saida("  </TR>\r\n");
   $nm_saida->saida("  <TR class=\"scGridLabel\">\r\n");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['opcao'] == "pdf")
   {
       $this->SC_nowrap = "NOWRAP";
   }
   else
   {
       $this->SC_nowrap = "NOWRAP";
   }
   $SC_Label = (isset($this->New_label['gs_agenda_dif_sol_asign'])) ? $this->New_label['gs_agenda_dif_sol_asign'] : "Dif Sol Asign"; 
   $conteudo = trim(NM_encode_input(sc_strip_script($this->gs_agenda_dif_sol_asign))); 
   $conteudo_original = $conteudo; 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ; 
          } 
          else    
          { 
              nmgp_Form_Num_Val($conteudo, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
          } 
          $str_tem_display = $conteudo;
   $nm_saida->saida("    <TD class=\"scGridLabelFont css_gs_agenda_dif_sol_asign_det_label\"  >" . nl2br($SC_Label) . "</TD>\r\n");
   $nm_saida->saida("    <TD class=\"scGridFieldOddVert css_gs_agenda_dif_sol_asign_det_line\"  " . $this->SC_nowrap . " ALIGN=\"\" VALIGN=\"\">" . $conteudo . "</TD>\r\n");
   $nm_saida->saida("   \r\n");
   $nm_saida->saida("  </TR>\r\n");
   $nm_saida->saida("  <TR class=\"scGridLabel\">\r\n");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['opcao'] == "pdf")
   {
       $this->SC_nowrap = "";
   }
   else
   {
       $this->SC_nowrap = "";
   }
   $SC_Label = (isset($this->New_label['gs_agenda_reminder'])) ? $this->New_label['gs_agenda_reminder'] : "Reminder"; 
   $conteudo = trim(sc_strip_script($this->gs_agenda_reminder)); 
   $conteudo_original = $conteudo; 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ; 
          } 
          $str_tem_display = $conteudo;
   $nm_saida->saida("    <TD class=\"scGridLabelFont css_gs_agenda_reminder_det_label\"  >" . nl2br($SC_Label) . "</TD>\r\n");
   $nm_saida->saida("    <TD class=\"scGridFieldEvenVert css_gs_agenda_reminder_det_line\"  " . $this->SC_nowrap . " ALIGN=\"\" VALIGN=\"\">" . $conteudo . "</TD>\r\n");
   $nm_saida->saida("   \r\n");
   $nm_saida->saida("  </TR>\r\n");
   $nm_saida->saida("  <TR class=\"scGridLabel\">\r\n");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['opcao'] == "pdf")
   {
       $this->SC_nowrap = "NOWRAP";
   }
   else
   {
       $this->SC_nowrap = "NOWRAP";
   }
   $SC_Label = (isset($this->New_label['gs_agenda_category'])) ? $this->New_label['gs_agenda_category'] : "Category"; 
   $conteudo = trim(NM_encode_input(sc_strip_script($this->gs_agenda_category))); 
   $conteudo_original = $conteudo; 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ; 
          } 
          $this->Lookup->lookup_gs_agenda_category($conteudo , $this->gs_agenda_category) ; 
          $str_tem_display = $conteudo;
   $nm_saida->saida("    <TD class=\"scGridLabelFont css_gs_agenda_category_det_label\"  >" . nl2br($SC_Label) . "</TD>\r\n");
   $nm_saida->saida("    <TD class=\"scGridFieldOddVert css_gs_agenda_category_det_line\"  " . $this->SC_nowrap . " ALIGN=\"\" VALIGN=\"\">" . $conteudo . "</TD>\r\n");
   $nm_saida->saida("   \r\n");
   $nm_saida->saida("  </TR>\r\n");
   $nm_saida->saida("  <TR class=\"scGridLabel\">\r\n");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['opcao'] == "pdf")
   {
       $this->SC_nowrap = "";
   }
   else
   {
       $this->SC_nowrap = "";
   }
   $SC_Label = (isset($this->New_label['gs_agenda_id_api'])) ? $this->New_label['gs_agenda_id_api'] : "Id Api"; 
   $conteudo = trim(sc_strip_script($this->gs_agenda_id_api)); 
   $conteudo_original = $conteudo; 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ; 
          } 
          $str_tem_display = $conteudo;
   $nm_saida->saida("    <TD class=\"scGridLabelFont css_gs_agenda_id_api_det_label\"  >" . nl2br($SC_Label) . "</TD>\r\n");
   $nm_saida->saida("    <TD class=\"scGridFieldEvenVert css_gs_agenda_id_api_det_line\"  " . $this->SC_nowrap . " ALIGN=\"\" VALIGN=\"\">" . $conteudo . "</TD>\r\n");
   $nm_saida->saida("   \r\n");
   $nm_saida->saida("  </TR>\r\n");
   $nm_saida->saida("  <TR class=\"scGridLabel\">\r\n");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['opcao'] == "pdf")
   {
       $this->SC_nowrap = "";
   }
   else
   {
       $this->SC_nowrap = "";
   }
   $SC_Label = (isset($this->New_label['gs_agenda_id_event_google'])) ? $this->New_label['gs_agenda_id_event_google'] : "Id Event Google"; 
   $conteudo = trim(sc_strip_script($this->gs_agenda_id_event_google)); 
   $conteudo_original = $conteudo; 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ; 
          } 
          $str_tem_display = $conteudo;
   $nm_saida->saida("    <TD class=\"scGridLabelFont css_gs_agenda_id_event_google_det_label\"  >" . nl2br($SC_Label) . "</TD>\r\n");
   $nm_saida->saida("    <TD class=\"scGridFieldOddVert css_gs_agenda_id_event_google_det_line\"  " . $this->SC_nowrap . " ALIGN=\"\" VALIGN=\"\">" . $conteudo . "</TD>\r\n");
   $nm_saida->saida("   \r\n");
   $nm_saida->saida("  </TR>\r\n");
   $nm_saida->saida("  <TR class=\"scGridLabel\">\r\n");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['opcao'] == "pdf")
   {
       $this->SC_nowrap = "";
   }
   else
   {
       $this->SC_nowrap = "";
   }
   $SC_Label = (isset($this->New_label['gs_agenda_recur_info'])) ? $this->New_label['gs_agenda_recur_info'] : "Recur Info"; 
   $conteudo = trim(sc_strip_script($this->gs_agenda_recur_info)); 
   $conteudo_original = $conteudo; 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ; 
          } 
          $str_tem_display = $conteudo;
   $nm_saida->saida("    <TD class=\"scGridLabelFont css_gs_agenda_recur_info_det_label\"  >" . nl2br($SC_Label) . "</TD>\r\n");
   $nm_saida->saida("    <TD class=\"scGridFieldEvenVert css_gs_agenda_recur_info_det_line\"  " . $this->SC_nowrap . " ALIGN=\"\" VALIGN=\"\">" . $conteudo . "</TD>\r\n");
   $nm_saida->saida("   \r\n");
   $nm_saida->saida("  </TR>\r\n");
   $nm_saida->saida("  <TR class=\"scGridLabel\">\r\n");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['opcao'] == "pdf")
   {
       $this->SC_nowrap = "";
   }
   else
   {
       $this->SC_nowrap = "";
   }
   $SC_Label = (isset($this->New_label['gs_agenda_event_color'])) ? $this->New_label['gs_agenda_event_color'] : "Event Color"; 
   $conteudo = trim(sc_strip_script($this->gs_agenda_event_color)); 
   $conteudo_original = $conteudo; 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ; 
          } 
          $str_tem_display = $conteudo;
   $nm_saida->saida("    <TD class=\"scGridLabelFont css_gs_agenda_event_color_det_label\"  >" . nl2br($SC_Label) . "</TD>\r\n");
   $nm_saida->saida("    <TD class=\"scGridFieldOddVert css_gs_agenda_event_color_det_line\"  " . $this->SC_nowrap . " ALIGN=\"\" VALIGN=\"\">" . $conteudo . "</TD>\r\n");
   $nm_saida->saida("   \r\n");
   $nm_saida->saida("  </TR>\r\n");
   $nm_saida->saida("  <TR class=\"scGridLabel\">\r\n");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['opcao'] == "pdf")
   {
       $this->SC_nowrap = "";
   }
   else
   {
       $this->SC_nowrap = "";
   }
   $SC_Label = (isset($this->New_label['gs_agenda_creator'])) ? $this->New_label['gs_agenda_creator'] : "Creator"; 
   $conteudo = trim(sc_strip_script($this->gs_agenda_creator)); 
   $conteudo_original = $conteudo; 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ; 
          } 
          $str_tem_display = $conteudo;
   $nm_saida->saida("    <TD class=\"scGridLabelFont css_gs_agenda_creator_det_label\"  >" . nl2br($SC_Label) . "</TD>\r\n");
   $nm_saida->saida("    <TD class=\"scGridFieldEvenVert css_gs_agenda_creator_det_line\"  " . $this->SC_nowrap . " ALIGN=\"\" VALIGN=\"\">" . $conteudo . "</TD>\r\n");
   $nm_saida->saida("   \r\n");
   $nm_saida->saida("  </TR>\r\n");
   $nm_saida->saida("  <TR class=\"scGridLabel\">\r\n");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['opcao'] == "pdf")
   {
       $this->SC_nowrap = "";
   }
   else
   {
       $this->SC_nowrap = "";
   }
   $SC_Label = (isset($this->New_label['gs_agenda_remitido_por'])) ? $this->New_label['gs_agenda_remitido_por'] : "Remitido Por"; 
   $conteudo = trim(sc_strip_script($this->gs_agenda_remitido_por)); 
   $conteudo_original = $conteudo; 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ; 
          } 
          $str_tem_display = $conteudo;
   $nm_saida->saida("    <TD class=\"scGridLabelFont css_gs_agenda_remitido_por_det_label\"  >" . nl2br($SC_Label) . "</TD>\r\n");
   $nm_saida->saida("    <TD class=\"scGridFieldOddVert css_gs_agenda_remitido_por_det_line\"  " . $this->SC_nowrap . " ALIGN=\"\" VALIGN=\"\">" . $conteudo . "</TD>\r\n");
   $nm_saida->saida("   \r\n");
   $nm_saida->saida("  </TR>\r\n");
   $nm_saida->saida("  <TR class=\"scGridLabel\">\r\n");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['opcao'] == "pdf")
   {
       $this->SC_nowrap = "NOWRAP";
   }
   else
   {
       $this->SC_nowrap = "NOWRAP";
   }
   $SC_Label = (isset($this->New_label['gs_agenda_tele_medicina'])) ? $this->New_label['gs_agenda_tele_medicina'] : "Tele Medicina"; 
   $conteudo = trim(NM_encode_input(sc_strip_script($this->gs_agenda_tele_medicina))); 
   $conteudo_original = $conteudo; 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ; 
          } 
          else    
          { 
              nmgp_Form_Num_Val($conteudo, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
          } 
          $str_tem_display = $conteudo;
   $nm_saida->saida("    <TD class=\"scGridLabelFont css_gs_agenda_tele_medicina_det_label\"  >" . nl2br($SC_Label) . "</TD>\r\n");
   $nm_saida->saida("    <TD class=\"scGridFieldEvenVert css_gs_agenda_tele_medicina_det_line\"  " . $this->SC_nowrap . " ALIGN=\"\" VALIGN=\"\">" . $conteudo . "</TD>\r\n");
   $nm_saida->saida("   \r\n");
   $nm_saida->saida("  </TR>\r\n");
   $nm_saida->saida("  <TR class=\"scGridLabel\">\r\n");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['opcao'] == "pdf")
   {
       $this->SC_nowrap = "NOWRAP";
   }
   else
   {
       $this->SC_nowrap = "NOWRAP";
   }
   $SC_Label = (isset($this->New_label['gs_agenda_tipo_consulta'])) ? $this->New_label['gs_agenda_tipo_consulta'] : "Tipo Consulta"; 
   $conteudo = trim(NM_encode_input(sc_strip_script($this->gs_agenda_tipo_consulta))); 
   $conteudo_original = $conteudo; 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ; 
          } 
          else    
          { 
              nmgp_Form_Num_Val($conteudo, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
          } 
          $str_tem_display = $conteudo;
   $nm_saida->saida("    <TD class=\"scGridLabelFont css_gs_agenda_tipo_consulta_det_label\"  >" . nl2br($SC_Label) . "</TD>\r\n");
   $nm_saida->saida("    <TD class=\"scGridFieldOddVert css_gs_agenda_tipo_consulta_det_line\"  " . $this->SC_nowrap . " ALIGN=\"\" VALIGN=\"\">" . $conteudo . "</TD>\r\n");
   $nm_saida->saida("   \r\n");
   $nm_saida->saida("  </TR>\r\n");
   $nm_saida->saida("  <TR class=\"scGridLabel\">\r\n");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['opcao'] == "pdf")
   {
       $this->SC_nowrap = "NOWRAP";
   }
   else
   {
       $this->SC_nowrap = "NOWRAP";
   }
   $SC_Label = (isset($this->New_label['gs_agenda_tipo_agenda'])) ? $this->New_label['gs_agenda_tipo_agenda'] : "Tipo Agenda"; 
   $conteudo = trim(NM_encode_input(sc_strip_script($this->gs_agenda_tipo_agenda))); 
   $conteudo_original = $conteudo; 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ; 
          } 
          else    
          { 
              nmgp_Form_Num_Val($conteudo, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
          } 
          $str_tem_display = $conteudo;
   $nm_saida->saida("    <TD class=\"scGridLabelFont css_gs_agenda_tipo_agenda_det_label\"  >" . nl2br($SC_Label) . "</TD>\r\n");
   $nm_saida->saida("    <TD class=\"scGridFieldEvenVert css_gs_agenda_tipo_agenda_det_line\"  " . $this->SC_nowrap . " ALIGN=\"\" VALIGN=\"\">" . $conteudo . "</TD>\r\n");
   $nm_saida->saida("   \r\n");
   $nm_saida->saida("  </TR>\r\n");
   $nm_saida->saida("  <TR class=\"scGridLabel\">\r\n");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['opcao'] == "pdf")
   {
       $this->SC_nowrap = "NOWRAP";
   }
   else
   {
       $this->SC_nowrap = "NOWRAP";
   }
   $SC_Label = (isset($this->New_label['gs_agenda_id_sala'])) ? $this->New_label['gs_agenda_id_sala'] : "Id Sala"; 
   $conteudo = trim(NM_encode_input(sc_strip_script($this->gs_agenda_id_sala))); 
   $conteudo_original = $conteudo; 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ; 
          } 
          else    
          { 
              nmgp_Form_Num_Val($conteudo, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
          } 
          $str_tem_display = $conteudo;
   $nm_saida->saida("    <TD class=\"scGridLabelFont css_gs_agenda_id_sala_det_label\"  >" . nl2br($SC_Label) . "</TD>\r\n");
   $nm_saida->saida("    <TD class=\"scGridFieldOddVert css_gs_agenda_id_sala_det_line\"  " . $this->SC_nowrap . " ALIGN=\"\" VALIGN=\"\">" . $conteudo . "</TD>\r\n");
   $nm_saida->saida("   \r\n");
   $nm_saida->saida("  </TR>\r\n");
   $nm_saida->saida("  <TR class=\"scGridLabel\">\r\n");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['opcao'] == "pdf")
   {
       $this->SC_nowrap = "NOWRAP";
   }
   else
   {
       $this->SC_nowrap = "NOWRAP";
   }
   $SC_Label = (isset($this->New_label['gs_agenda_primera_consulta'])) ? $this->New_label['gs_agenda_primera_consulta'] : "Primera Consulta"; 
   $conteudo = trim(NM_encode_input(sc_strip_script($this->gs_agenda_primera_consulta))); 
   $conteudo_original = $conteudo; 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ; 
          } 
          else    
          { 
              nmgp_Form_Num_Val($conteudo, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
          } 
          $str_tem_display = $conteudo;
   $nm_saida->saida("    <TD class=\"scGridLabelFont css_gs_agenda_primera_consulta_det_label\"  >" . nl2br($SC_Label) . "</TD>\r\n");
   $nm_saida->saida("    <TD class=\"scGridFieldEvenVert css_gs_agenda_primera_consulta_det_line\"  " . $this->SC_nowrap . " ALIGN=\"\" VALIGN=\"\">" . $conteudo . "</TD>\r\n");
   $nm_saida->saida("   \r\n");
   $nm_saida->saida("  </TR>\r\n");
   $nm_saida->saida("  <TR class=\"scGridLabel\">\r\n");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['opcao'] == "pdf")
   {
       $this->SC_nowrap = "";
   }
   else
   {
       $this->SC_nowrap = "";
   }
   $SC_Label = (isset($this->New_label['gs_agenda_enlace_meets'])) ? $this->New_label['gs_agenda_enlace_meets'] : "Enlace Meets"; 
   $conteudo = trim(sc_strip_script($this->gs_agenda_enlace_meets)); 
   $conteudo_original = $conteudo; 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ; 
          } 
          $str_tem_display = $conteudo;
   $nm_saida->saida("    <TD class=\"scGridLabelFont css_gs_agenda_enlace_meets_det_label\"  >" . nl2br($SC_Label) . "</TD>\r\n");
   $nm_saida->saida("    <TD class=\"scGridFieldOddVert css_gs_agenda_enlace_meets_det_line\"  " . $this->SC_nowrap . " ALIGN=\"\" VALIGN=\"\">" . $conteudo . "</TD>\r\n");
   $nm_saida->saida("   \r\n");
   $nm_saida->saida("  </TR>\r\n");
   $nm_saida->saida("  <TR class=\"scGridLabel\">\r\n");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['opcao'] == "pdf")
   {
       $this->SC_nowrap = "NOWRAP";
   }
   else
   {
       $this->SC_nowrap = "NOWRAP";
   }
   $SC_Label = (isset($this->New_label['gs_agenda_valor_consulta'])) ? $this->New_label['gs_agenda_valor_consulta'] : "Valor Consulta"; 
   $conteudo = trim(NM_encode_input(sc_strip_script($this->gs_agenda_valor_consulta))); 
   $conteudo_original = $conteudo; 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ; 
          } 
          else    
          { 
              nmgp_Form_Num_Val($conteudo, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
          } 
          $str_tem_display = $conteudo;
   $nm_saida->saida("    <TD class=\"scGridLabelFont css_gs_agenda_valor_consulta_det_label\"  >" . nl2br($SC_Label) . "</TD>\r\n");
   $nm_saida->saida("    <TD class=\"scGridFieldEvenVert css_gs_agenda_valor_consulta_det_line\"  " . $this->SC_nowrap . " ALIGN=\"\" VALIGN=\"\">" . $conteudo . "</TD>\r\n");
   $nm_saida->saida("   \r\n");
   $nm_saida->saida("  </TR>\r\n");
   $nm_saida->saida("  <TR class=\"scGridLabel\">\r\n");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['opcao'] == "pdf")
   {
       $this->SC_nowrap = "NOWRAP";
   }
   else
   {
       $this->SC_nowrap = "NOWRAP";
   }
   $SC_Label = (isset($this->New_label['gs_agenda_hora_llegada'])) ? $this->New_label['gs_agenda_hora_llegada'] : "Hora Llegada"; 
   $conteudo = trim(NM_encode_input(sc_strip_script($this->gs_agenda_hora_llegada))); 
   $conteudo_original = $conteudo; 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ; 
          } 
          else    
          { 
               $conteudo_x =  $conteudo;
               nm_conv_limpa_dado($conteudo_x, "HH:II:SS");
               if (is_numeric($conteudo_x) && strlen($conteudo_x) > 0) 
               { 
                   $this->nm_data->SetaData($conteudo, "HH:II:SS");
                   $conteudo = $this->nm_data->FormataSaida($this->nm_data->FormatRegion("HH", "hhiiss"));
               } 
          } 
          $str_tem_display = $conteudo;
   $nm_saida->saida("    <TD class=\"scGridLabelFont css_gs_agenda_hora_llegada_det_label\"  >" . nl2br($SC_Label) . "</TD>\r\n");
   $nm_saida->saida("    <TD class=\"scGridFieldOddVert css_gs_agenda_hora_llegada_det_line\"  " . $this->SC_nowrap . " ALIGN=\"\" VALIGN=\"\">" . $conteudo . "</TD>\r\n");
   $nm_saida->saida("   \r\n");
   $nm_saida->saida("  </TR>\r\n");
   $nm_saida->saida("  <TR class=\"scGridLabel\">\r\n");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['opcao'] == "pdf")
   {
       $this->SC_nowrap = "NOWRAP";
   }
   else
   {
       $this->SC_nowrap = "NOWRAP";
   }
   $SC_Label = (isset($this->New_label['gs_agenda_info_consulta'])) ? $this->New_label['gs_agenda_info_consulta'] : "Info Consulta"; 
   $conteudo = trim(NM_encode_input(sc_strip_script($this->gs_agenda_info_consulta))); 
   $conteudo_original = $conteudo; 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ; 
          } 
          else    
          { 
              nmgp_Form_Num_Val($conteudo, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
          } 
          $str_tem_display = $conteudo;
   $nm_saida->saida("    <TD class=\"scGridLabelFont css_gs_agenda_info_consulta_det_label\"  >" . nl2br($SC_Label) . "</TD>\r\n");
   $nm_saida->saida("    <TD class=\"scGridFieldEvenVert css_gs_agenda_info_consulta_det_line\"  " . $this->SC_nowrap . " ALIGN=\"\" VALIGN=\"\">" . $conteudo . "</TD>\r\n");
   $nm_saida->saida("   \r\n");
   $nm_saida->saida("  </TR>\r\n");
   $nm_saida->saida("  <TR class=\"scGridLabel\">\r\n");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['opcao'] == "pdf")
   {
       $this->SC_nowrap = "NOWRAP";
   }
   else
   {
       $this->SC_nowrap = "NOWRAP";
   }
   $SC_Label = (isset($this->New_label['gs_agenda_mail_reminder'])) ? $this->New_label['gs_agenda_mail_reminder'] : "Mail Reminder"; 
   $conteudo = trim(NM_encode_input(sc_strip_script($this->gs_agenda_mail_reminder))); 
   $conteudo_original = $conteudo; 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ; 
          } 
          else    
          { 
              nmgp_Form_Num_Val($conteudo, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
          } 
          $str_tem_display = $conteudo;
   $nm_saida->saida("    <TD class=\"scGridLabelFont css_gs_agenda_mail_reminder_det_label\"  >" . nl2br($SC_Label) . "</TD>\r\n");
   $nm_saida->saida("    <TD class=\"scGridFieldOddVert css_gs_agenda_mail_reminder_det_line\"  " . $this->SC_nowrap . " ALIGN=\"\" VALIGN=\"\">" . $conteudo . "</TD>\r\n");
   $nm_saida->saida("   \r\n");
   $nm_saida->saida("  </TR>\r\n");
   $nm_saida->saida("  <TR class=\"scGridLabel\">\r\n");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['opcao'] == "pdf")
   {
       $this->SC_nowrap = "NOWRAP";
   }
   else
   {
       $this->SC_nowrap = "NOWRAP";
   }
   $SC_Label = (isset($this->New_label['gs_consulta_id_consulta'])) ? $this->New_label['gs_consulta_id_consulta'] : "Id Consulta"; 
   $conteudo = trim(NM_encode_input(sc_strip_script($this->gs_consulta_id_consulta))); 
   $conteudo_original = $conteudo; 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ; 
          } 
          else    
          { 
              nmgp_Form_Num_Val($conteudo, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
          } 
          $str_tem_display = $conteudo;
   $nm_saida->saida("    <TD class=\"scGridLabelFont css_gs_consulta_id_consulta_det_label\"  >" . nl2br($SC_Label) . "</TD>\r\n");
   $nm_saida->saida("    <TD class=\"scGridFieldEvenVert css_gs_consulta_id_consulta_det_line\"  " . $this->SC_nowrap . " ALIGN=\"\" VALIGN=\"\">" . $conteudo . "</TD>\r\n");
   $nm_saida->saida("   \r\n");
   $nm_saida->saida("  </TR>\r\n");
   $nm_saida->saida("  <TR class=\"scGridLabel\">\r\n");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['opcao'] == "pdf")
   {
       $this->SC_nowrap = "NOWRAP";
   }
   else
   {
       $this->SC_nowrap = "NOWRAP";
   }
   $SC_Label = (isset($this->New_label['gs_consulta_cita'])) ? $this->New_label['gs_consulta_cita'] : "Cita"; 
   $conteudo = trim(NM_encode_input(sc_strip_script($this->gs_consulta_cita))); 
   $conteudo_original = $conteudo; 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ; 
          } 
          else    
          { 
              nmgp_Form_Num_Val($conteudo, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
          } 
          $str_tem_display = $conteudo;
   $nm_saida->saida("    <TD class=\"scGridLabelFont css_gs_consulta_cita_det_label\"  >" . nl2br($SC_Label) . "</TD>\r\n");
   $nm_saida->saida("    <TD class=\"scGridFieldOddVert css_gs_consulta_cita_det_line\"  " . $this->SC_nowrap . " ALIGN=\"\" VALIGN=\"\">" . $conteudo . "</TD>\r\n");
   $nm_saida->saida("   \r\n");
   $nm_saida->saida("  </TR>\r\n");
   $nm_saida->saida("  <TR class=\"scGridLabel\">\r\n");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['opcao'] == "pdf")
   {
       $this->SC_nowrap = "NOWRAP";
   }
   else
   {
       $this->SC_nowrap = "NOWRAP";
   }
   $SC_Label = (isset($this->New_label['gs_consulta_consulta'])) ? $this->New_label['gs_consulta_consulta'] : "Consulta"; 
   $conteudo = trim(NM_encode_input(sc_strip_script($this->gs_consulta_consulta))); 
   $conteudo_original = $conteudo; 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ; 
          } 
          else    
          { 
              nmgp_Form_Num_Val($conteudo, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
          } 
          $str_tem_display = $conteudo;
   $nm_saida->saida("    <TD class=\"scGridLabelFont css_gs_consulta_consulta_det_label\"  >" . nl2br($SC_Label) . "</TD>\r\n");
   $nm_saida->saida("    <TD class=\"scGridFieldEvenVert css_gs_consulta_consulta_det_line\"  " . $this->SC_nowrap . " ALIGN=\"\" VALIGN=\"\">" . $conteudo . "</TD>\r\n");
   $nm_saida->saida("   \r\n");
   $nm_saida->saida("  </TR>\r\n");
   $nm_saida->saida("  <TR class=\"scGridLabel\">\r\n");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['opcao'] == "pdf")
   {
       $this->SC_nowrap = "NOWRAP";
   }
   else
   {
       $this->SC_nowrap = "NOWRAP";
   }
   $SC_Label = (isset($this->New_label['gs_consulta_control'])) ? $this->New_label['gs_consulta_control'] : "Control"; 
   $conteudo = trim(NM_encode_input(sc_strip_script($this->gs_consulta_control))); 
   $conteudo_original = $conteudo; 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ; 
          } 
          else    
          { 
              nmgp_Form_Num_Val($conteudo, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
          } 
          $str_tem_display = $conteudo;
   $nm_saida->saida("    <TD class=\"scGridLabelFont css_gs_consulta_control_det_label\"  >" . nl2br($SC_Label) . "</TD>\r\n");
   $nm_saida->saida("    <TD class=\"scGridFieldOddVert css_gs_consulta_control_det_line\"  " . $this->SC_nowrap . " ALIGN=\"\" VALIGN=\"\">" . $conteudo . "</TD>\r\n");
   $nm_saida->saida("   \r\n");
   $nm_saida->saida("  </TR>\r\n");
   $nm_saida->saida("  <TR class=\"scGridLabel\">\r\n");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['opcao'] == "pdf")
   {
       $this->SC_nowrap = "NOWRAP";
   }
   else
   {
       $this->SC_nowrap = "NOWRAP";
   }
   $SC_Label = (isset($this->New_label['gs_consulta_fecha'])) ? $this->New_label['gs_consulta_fecha'] : "FECHAREALIZACIONEXAMEN"; 
   $conteudo = trim(NM_encode_input(sc_strip_script($this->gs_consulta_fecha))); 
   $conteudo_original = $conteudo; 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ; 
          } 
          else    
          { 
               if (substr($conteudo, 10, 1) == "-") 
               { 
                  $conteudo = substr($conteudo, 0, 10) . " " . substr($conteudo, 11);
               } 
               if (substr($conteudo, 13, 1) == ".") 
               { 
                  $conteudo = substr($conteudo, 0, 13) . ":" . substr($conteudo, 14, 2) . ":" . substr($conteudo, 17);
               } 
               $conteudo_x =  $conteudo;
               nm_conv_limpa_dado($conteudo_x, "YYYY-MM-DD HH:II:SS");
               if (is_numeric($conteudo_x) && $conteudo_x > 0) 
               { 
                   $this->nm_data->SetaData($conteudo, "YYYY-MM-DD HH:II:SS");
                   $conteudo = $this->nm_data->FormataSaida($this->nm_data->FormatRegion("DH", "ddmmaaaa"));
               } 
          } 
          $str_tem_display = $conteudo;
   $nm_saida->saida("    <TD class=\"scGridLabelFont css_gs_consulta_fecha_det_label\"  >" . nl2br($SC_Label) . "</TD>\r\n");
   $nm_saida->saida("    <TD class=\"scGridFieldEvenVert css_gs_consulta_fecha_det_line\"  " . $this->SC_nowrap . " ALIGN=\"\" VALIGN=\"\">" . $conteudo . "</TD>\r\n");
   $nm_saida->saida("   \r\n");
   $nm_saida->saida("  </TR>\r\n");
   $nm_saida->saida("  <TR class=\"scGridLabel\">\r\n");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['opcao'] == "pdf")
   {
       $this->SC_nowrap = "NOWRAP";
   }
   else
   {
       $this->SC_nowrap = "NOWRAP";
   }
   $SC_Label = (isset($this->New_label['gs_consulta_departamento'])) ? $this->New_label['gs_consulta_departamento'] : "Departamento"; 
   $conteudo = trim(NM_encode_input(sc_strip_script($this->gs_consulta_departamento))); 
   $conteudo_original = $conteudo; 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ; 
          } 
          else    
          { 
              nmgp_Form_Num_Val($conteudo, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
          } 
          $str_tem_display = $conteudo;
   $nm_saida->saida("    <TD class=\"scGridLabelFont css_gs_consulta_departamento_det_label\"  >" . nl2br($SC_Label) . "</TD>\r\n");
   $nm_saida->saida("    <TD class=\"scGridFieldOddVert css_gs_consulta_departamento_det_line\"  " . $this->SC_nowrap . " ALIGN=\"\" VALIGN=\"\">" . $conteudo . "</TD>\r\n");
   $nm_saida->saida("   \r\n");
   $nm_saida->saida("  </TR>\r\n");
   $nm_saida->saida("  <TR class=\"scGridLabel\">\r\n");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['opcao'] == "pdf")
   {
       $this->SC_nowrap = "NOWRAP";
   }
   else
   {
       $this->SC_nowrap = "NOWRAP";
   }
   $SC_Label = (isset($this->New_label['gs_consulta_ciudad'])) ? $this->New_label['gs_consulta_ciudad'] : "Ciudad"; 
   $conteudo = trim(NM_encode_input(sc_strip_script($this->gs_consulta_ciudad))); 
   $conteudo_original = $conteudo; 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ; 
          } 
          else    
          { 
              nmgp_Form_Num_Val($conteudo, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
          } 
          $str_tem_display = $conteudo;
   $nm_saida->saida("    <TD class=\"scGridLabelFont css_gs_consulta_ciudad_det_label\"  >" . nl2br($SC_Label) . "</TD>\r\n");
   $nm_saida->saida("    <TD class=\"scGridFieldEvenVert css_gs_consulta_ciudad_det_line\"  " . $this->SC_nowrap . " ALIGN=\"\" VALIGN=\"\">" . $conteudo . "</TD>\r\n");
   $nm_saida->saida("   \r\n");
   $nm_saida->saida("  </TR>\r\n");
   $nm_saida->saida("  <TR class=\"scGridLabel\">\r\n");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['opcao'] == "pdf")
   {
       $this->SC_nowrap = "";
   }
   else
   {
       $this->SC_nowrap = "";
   }
   $SC_Label = (isset($this->New_label['gs_consulta_nombre_ac'])) ? $this->New_label['gs_consulta_nombre_ac'] : "Nombre Ac"; 
   $conteudo = trim(sc_strip_script($this->gs_consulta_nombre_ac)); 
   $conteudo_original = $conteudo; 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ; 
          } 
          $str_tem_display = $conteudo;
   $nm_saida->saida("    <TD class=\"scGridLabelFont css_gs_consulta_nombre_ac_det_label\"  >" . nl2br($SC_Label) . "</TD>\r\n");
   $nm_saida->saida("    <TD class=\"scGridFieldOddVert css_gs_consulta_nombre_ac_det_line\"  " . $this->SC_nowrap . " ALIGN=\"\" VALIGN=\"\">" . $conteudo . "</TD>\r\n");
   $nm_saida->saida("   \r\n");
   $nm_saida->saida("  </TR>\r\n");
   $nm_saida->saida("  <TR class=\"scGridLabel\">\r\n");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['opcao'] == "pdf")
   {
       $this->SC_nowrap = "";
   }
   else
   {
       $this->SC_nowrap = "";
   }
   $SC_Label = (isset($this->New_label['gs_consulta_parentesco_ac'])) ? $this->New_label['gs_consulta_parentesco_ac'] : "Parentesco Ac"; 
   $conteudo = trim(sc_strip_script($this->gs_consulta_parentesco_ac)); 
   $conteudo_original = $conteudo; 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ; 
          } 
          $str_tem_display = $conteudo;
   $nm_saida->saida("    <TD class=\"scGridLabelFont css_gs_consulta_parentesco_ac_det_label\"  >" . nl2br($SC_Label) . "</TD>\r\n");
   $nm_saida->saida("    <TD class=\"scGridFieldEvenVert css_gs_consulta_parentesco_ac_det_line\"  " . $this->SC_nowrap . " ALIGN=\"\" VALIGN=\"\">" . $conteudo . "</TD>\r\n");
   $nm_saida->saida("   \r\n");
   $nm_saida->saida("  </TR>\r\n");
   $nm_saida->saida("  <TR class=\"scGridLabel\">\r\n");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['opcao'] == "pdf")
   {
       $this->SC_nowrap = "NOWRAP";
   }
   else
   {
       $this->SC_nowrap = "NOWRAP";
   }
   $SC_Label = (isset($this->New_label['gs_consulta_responsable_ac'])) ? $this->New_label['gs_consulta_responsable_ac'] : "Responsable Ac"; 
   $conteudo = trim(NM_encode_input(sc_strip_script($this->gs_consulta_responsable_ac))); 
   $conteudo_original = $conteudo; 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ; 
          } 
          else    
          { 
              nmgp_Form_Num_Val($conteudo, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
          } 
          $str_tem_display = $conteudo;
   $nm_saida->saida("    <TD class=\"scGridLabelFont css_gs_consulta_responsable_ac_det_label\"  >" . nl2br($SC_Label) . "</TD>\r\n");
   $nm_saida->saida("    <TD class=\"scGridFieldOddVert css_gs_consulta_responsable_ac_det_line\"  " . $this->SC_nowrap . " ALIGN=\"\" VALIGN=\"\">" . $conteudo . "</TD>\r\n");
   $nm_saida->saida("   \r\n");
   $nm_saida->saida("  </TR>\r\n");
   $nm_saida->saida("  <TR class=\"scGridLabel\">\r\n");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['opcao'] == "pdf")
   {
       $this->SC_nowrap = "";
   }
   else
   {
       $this->SC_nowrap = "";
   }
   $SC_Label = (isset($this->New_label['gs_consulta_telefono_ac'])) ? $this->New_label['gs_consulta_telefono_ac'] : "Telefono Ac"; 
   $conteudo = trim(sc_strip_script($this->gs_consulta_telefono_ac)); 
   $conteudo_original = $conteudo; 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ; 
          } 
          $str_tem_display = $conteudo;
   $nm_saida->saida("    <TD class=\"scGridLabelFont css_gs_consulta_telefono_ac_det_label\"  >" . nl2br($SC_Label) . "</TD>\r\n");
   $nm_saida->saida("    <TD class=\"scGridFieldEvenVert css_gs_consulta_telefono_ac_det_line\"  " . $this->SC_nowrap . " ALIGN=\"\" VALIGN=\"\">" . $conteudo . "</TD>\r\n");
   $nm_saida->saida("   \r\n");
   $nm_saida->saida("  </TR>\r\n");
   $nm_saida->saida("  <TR class=\"scGridLabel\">\r\n");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['opcao'] == "pdf")
   {
       $this->SC_nowrap = "";
   }
   else
   {
       $this->SC_nowrap = "";
   }
   $SC_Label = (isset($this->New_label['gs_consulta_codigo_consulta'])) ? $this->New_label['gs_consulta_codigo_consulta'] : "Codigo Consulta"; 
   $conteudo = trim(sc_strip_script($this->gs_consulta_codigo_consulta)); 
   $conteudo_original = $conteudo; 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ; 
          } 
          $str_tem_display = $conteudo;
   $nm_saida->saida("    <TD class=\"scGridLabelFont css_gs_consulta_codigo_consulta_det_label\"  >" . nl2br($SC_Label) . "</TD>\r\n");
   $nm_saida->saida("    <TD class=\"scGridFieldOddVert css_gs_consulta_codigo_consulta_det_line\"  " . $this->SC_nowrap . " ALIGN=\"\" VALIGN=\"\">" . $conteudo . "</TD>\r\n");
   $nm_saida->saida("   \r\n");
   $nm_saida->saida("  </TR>\r\n");
   $nm_saida->saida("  <TR class=\"scGridLabel\">\r\n");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['opcao'] == "pdf")
   {
       $this->SC_nowrap = "";
   }
   else
   {
       $this->SC_nowrap = "";
   }
   $SC_Label = (isset($this->New_label['gs_consulta_finalidad_consulta'])) ? $this->New_label['gs_consulta_finalidad_consulta'] : "Finalidad Consulta"; 
   $conteudo = trim(sc_strip_script($this->gs_consulta_finalidad_consulta)); 
   $conteudo_original = $conteudo; 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ; 
          } 
          $str_tem_display = $conteudo;
   $nm_saida->saida("    <TD class=\"scGridLabelFont css_gs_consulta_finalidad_consulta_det_label\"  >" . nl2br($SC_Label) . "</TD>\r\n");
   $nm_saida->saida("    <TD class=\"scGridFieldEvenVert css_gs_consulta_finalidad_consulta_det_line\"  " . $this->SC_nowrap . " ALIGN=\"\" VALIGN=\"\">" . $conteudo . "</TD>\r\n");
   $nm_saida->saida("   \r\n");
   $nm_saida->saida("  </TR>\r\n");
   $nm_saida->saida("  <TR class=\"scGridLabel\">\r\n");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['opcao'] == "pdf")
   {
       $this->SC_nowrap = "";
   }
   else
   {
       $this->SC_nowrap = "";
   }
   $SC_Label = (isset($this->New_label['gs_consulta_causa_externa'])) ? $this->New_label['gs_consulta_causa_externa'] : "Causa Externa"; 
   $conteudo = trim(sc_strip_script($this->gs_consulta_causa_externa)); 
   $conteudo_original = $conteudo; 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ; 
          } 
          $str_tem_display = $conteudo;
   $nm_saida->saida("    <TD class=\"scGridLabelFont css_gs_consulta_causa_externa_det_label\"  >" . nl2br($SC_Label) . "</TD>\r\n");
   $nm_saida->saida("    <TD class=\"scGridFieldOddVert css_gs_consulta_causa_externa_det_line\"  " . $this->SC_nowrap . " ALIGN=\"\" VALIGN=\"\">" . $conteudo . "</TD>\r\n");
   $nm_saida->saida("   \r\n");
   $nm_saida->saida("  </TR>\r\n");
   $nm_saida->saida("  <TR class=\"scGridLabel\">\r\n");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['opcao'] == "pdf")
   {
       $this->SC_nowrap = "";
   }
   else
   {
       $this->SC_nowrap = "";
   }
   $SC_Label = (isset($this->New_label['gs_consulta_edad'])) ? $this->New_label['gs_consulta_edad'] : "Edad"; 
   $conteudo = trim(sc_strip_script($this->gs_consulta_edad)); 
   $conteudo_original = $conteudo; 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ; 
          } 
          $str_tem_display = $conteudo;
   $nm_saida->saida("    <TD class=\"scGridLabelFont css_gs_consulta_edad_det_label\"  >" . nl2br($SC_Label) . "</TD>\r\n");
   $nm_saida->saida("    <TD class=\"scGridFieldEvenVert css_gs_consulta_edad_det_line\"  " . $this->SC_nowrap . " ALIGN=\"\" VALIGN=\"\">" . $conteudo . "</TD>\r\n");
   $nm_saida->saida("   \r\n");
   $nm_saida->saida("  </TR>\r\n");
   $nm_saida->saida("  <TR class=\"scGridLabel\">\r\n");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['opcao'] == "pdf")
   {
       $this->SC_nowrap = "";
   }
   else
   {
       $this->SC_nowrap = "";
   }
   $SC_Label = (isset($this->New_label['gs_consulta_motivo_consulta'])) ? $this->New_label['gs_consulta_motivo_consulta'] : "Motivo Consulta"; 
   $conteudo = trim(sc_strip_script($this->gs_consulta_motivo_consulta)); 
   $conteudo_original = $conteudo; 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ; 
          } 
          $str_tem_display = $conteudo;
   $nm_saida->saida("    <TD class=\"scGridLabelFont css_gs_consulta_motivo_consulta_det_label\"  >" . nl2br($SC_Label) . "</TD>\r\n");
   $nm_saida->saida("    <TD class=\"scGridFieldOddVert css_gs_consulta_motivo_consulta_det_line\"  " . $this->SC_nowrap . " ALIGN=\"\" VALIGN=\"\">" . $conteudo . "</TD>\r\n");
   $nm_saida->saida("   \r\n");
   $nm_saida->saida("  </TR>\r\n");
   $nm_saida->saida("  <TR class=\"scGridLabel\">\r\n");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['opcao'] == "pdf")
   {
       $this->SC_nowrap = "";
   }
   else
   {
       $this->SC_nowrap = "";
   }
   $SC_Label = (isset($this->New_label['gs_consulta_enf_actual'])) ? $this->New_label['gs_consulta_enf_actual'] : "Enf Actual"; 
   $conteudo = trim(sc_strip_script($this->gs_consulta_enf_actual)); 
   $conteudo_original = $conteudo; 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ; 
          } 
          $str_tem_display = $conteudo;
   $nm_saida->saida("    <TD class=\"scGridLabelFont css_gs_consulta_enf_actual_det_label\"  >" . nl2br($SC_Label) . "</TD>\r\n");
   $nm_saida->saida("    <TD class=\"scGridFieldEvenVert css_gs_consulta_enf_actual_det_line\"  " . $this->SC_nowrap . " ALIGN=\"\" VALIGN=\"\">" . $conteudo . "</TD>\r\n");
   $nm_saida->saida("   \r\n");
   $nm_saida->saida("  </TR>\r\n");
   $nm_saida->saida("  <TR class=\"scGridLabel\">\r\n");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['opcao'] == "pdf")
   {
       $this->SC_nowrap = "NOWRAP";
   }
   else
   {
       $this->SC_nowrap = "NOWRAP";
   }
   $SC_Label = (isset($this->New_label['gs_consulta_origen_enfermedad'])) ? $this->New_label['gs_consulta_origen_enfermedad'] : "Origen Enfermedad"; 
   $conteudo = trim(NM_encode_input(sc_strip_script($this->gs_consulta_origen_enfermedad))); 
   $conteudo_original = $conteudo; 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ; 
          } 
          else    
          { 
              nmgp_Form_Num_Val($conteudo, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
          } 
          $str_tem_display = $conteudo;
   $nm_saida->saida("    <TD class=\"scGridLabelFont css_gs_consulta_origen_enfermedad_det_label\"  >" . nl2br($SC_Label) . "</TD>\r\n");
   $nm_saida->saida("    <TD class=\"scGridFieldOddVert css_gs_consulta_origen_enfermedad_det_line\"  " . $this->SC_nowrap . " ALIGN=\"\" VALIGN=\"\">" . $conteudo . "</TD>\r\n");
   $nm_saida->saida("   \r\n");
   $nm_saida->saida("  </TR>\r\n");
   $nm_saida->saida("  <TR class=\"scGridLabel\">\r\n");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['opcao'] == "pdf")
   {
       $this->SC_nowrap = "";
   }
   else
   {
       $this->SC_nowrap = "";
   }
   $SC_Label = (isset($this->New_label['gs_consulta_lab_tipo_consulta'])) ? $this->New_label['gs_consulta_lab_tipo_consulta'] : "TIPO_EXAMEN_REALIZADO"; 
   $conteudo = trim(NM_encode_input(sc_strip_script($this->gs_consulta_lab_tipo_consulta))); 
   $conteudo_original = $conteudo; 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ; 
          } 
          $this->Lookup->lookup_gs_consulta_lab_tipo_consulta($conteudo , $this->gs_consulta_lab_tipo_consulta) ; 
          $str_tem_display = $conteudo;
   $nm_saida->saida("    <TD class=\"scGridLabelFont css_gs_consulta_lab_tipo_consulta_det_label\"  >" . nl2br($SC_Label) . "</TD>\r\n");
   $nm_saida->saida("    <TD class=\"scGridFieldEvenVert css_gs_consulta_lab_tipo_consulta_det_line\"  " . $this->SC_nowrap . " ALIGN=\"\" VALIGN=\"\">" . $conteudo . "</TD>\r\n");
   $nm_saida->saida("   \r\n");
   $nm_saida->saida("  </TR>\r\n");
   $nm_saida->saida("  <TR class=\"scGridLabel\">\r\n");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['opcao'] == "pdf")
   {
       $this->SC_nowrap = "";
   }
   else
   {
       $this->SC_nowrap = "";
   }
   $SC_Label = (isset($this->New_label['gs_consulta_lab_aptitud_especifica'])) ? $this->New_label['gs_consulta_lab_aptitud_especifica'] : "Lab Aptitud Especifica"; 
   $conteudo = trim(sc_strip_script($this->gs_consulta_lab_aptitud_especifica)); 
   $conteudo_original = $conteudo; 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ; 
          } 
          $str_tem_display = $conteudo;
   $nm_saida->saida("    <TD class=\"scGridLabelFont css_gs_consulta_lab_aptitud_especifica_det_label\"  >" . nl2br($SC_Label) . "</TD>\r\n");
   $nm_saida->saida("    <TD class=\"scGridFieldOddVert css_gs_consulta_lab_aptitud_especifica_det_line\"  " . $this->SC_nowrap . " ALIGN=\"\" VALIGN=\"\">" . $conteudo . "</TD>\r\n");
   $nm_saida->saida("   \r\n");
   $nm_saida->saida("  </TR>\r\n");
   $nm_saida->saida("  <TR class=\"scGridLabel\">\r\n");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['opcao'] == "pdf")
   {
       $this->SC_nowrap = "NOWRAP";
   }
   else
   {
       $this->SC_nowrap = "NOWRAP";
   }
   $SC_Label = (isset($this->New_label['gs_consulta_lab_empresa'])) ? $this->New_label['gs_consulta_lab_empresa'] : "NOMBRE_ENTIDAD"; 
   $conteudo = trim(NM_encode_input(sc_strip_script($this->gs_consulta_lab_empresa))); 
   $conteudo_original = $conteudo; 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ; 
          } 
          $this->Lookup->lookup_gs_consulta_lab_empresa($conteudo , $this->gs_consulta_lab_empresa) ; 
          $str_tem_display = $conteudo;
   $nm_saida->saida("    <TD class=\"scGridLabelFont css_gs_consulta_lab_empresa_det_label\"  >" . nl2br($SC_Label) . "</TD>\r\n");
   $nm_saida->saida("    <TD class=\"scGridFieldEvenVert css_gs_consulta_lab_empresa_det_line\"  " . $this->SC_nowrap . " ALIGN=\"\" VALIGN=\"\">" . $conteudo . "</TD>\r\n");
   $nm_saida->saida("   \r\n");
   $nm_saida->saida("  </TR>\r\n");
   $nm_saida->saida("  <TR class=\"scGridLabel\">\r\n");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['opcao'] == "pdf")
   {
       $this->SC_nowrap = "";
   }
   else
   {
       $this->SC_nowrap = "";
   }
   $SC_Label = (isset($this->New_label['gs_consulta_lab_cargo'])) ? $this->New_label['gs_consulta_lab_cargo'] : "CARGO"; 
   $conteudo = trim(sc_strip_script($this->gs_consulta_lab_cargo)); 
   $conteudo_original = $conteudo; 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ; 
          } 
          $str_tem_display = $conteudo;
   $nm_saida->saida("    <TD class=\"scGridLabelFont css_gs_consulta_lab_cargo_det_label\"  >" . nl2br($SC_Label) . "</TD>\r\n");
   $nm_saida->saida("    <TD class=\"scGridFieldOddVert css_gs_consulta_lab_cargo_det_line\"  " . $this->SC_nowrap . " ALIGN=\"\" VALIGN=\"\">" . $conteudo . "</TD>\r\n");
   $nm_saida->saida("   \r\n");
   $nm_saida->saida("  </TR>\r\n");
   $nm_saida->saida("  <TR class=\"scGridLabel\">\r\n");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['opcao'] == "pdf")
   {
       $this->SC_nowrap = "";
   }
   else
   {
       $this->SC_nowrap = "";
   }
   $SC_Label = (isset($this->New_label['gs_consulta_lab_paraclinicos'])) ? $this->New_label['gs_consulta_lab_paraclinicos'] : "Lab Paraclinicos"; 
   $conteudo = trim(sc_strip_script($this->gs_consulta_lab_paraclinicos)); 
   $conteudo_original = $conteudo; 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ; 
          } 
          $str_tem_display = $conteudo;
   $nm_saida->saida("    <TD class=\"scGridLabelFont css_gs_consulta_lab_paraclinicos_det_label\"  >" . nl2br($SC_Label) . "</TD>\r\n");
   $nm_saida->saida("    <TD class=\"scGridFieldEvenVert css_gs_consulta_lab_paraclinicos_det_line\"  " . $this->SC_nowrap . " ALIGN=\"\" VALIGN=\"\">" . $conteudo . "</TD>\r\n");
   $nm_saida->saida("   \r\n");
   $nm_saida->saida("  </TR>\r\n");
   $nm_saida->saida("  <TR class=\"scGridLabel\">\r\n");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['opcao'] == "pdf")
   {
       $this->SC_nowrap = "NOWRAP";
   }
   else
   {
       $this->SC_nowrap = "NOWRAP";
   }
   $SC_Label = (isset($this->New_label['gs_consulta_temperatura'])) ? $this->New_label['gs_consulta_temperatura'] : "Temperatura"; 
   $conteudo = trim(NM_encode_input(sc_strip_script($this->gs_consulta_temperatura))); 
   $conteudo_original = $conteudo; 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ; 
          } 
          else    
          { 
              nmgp_Form_Num_Val($conteudo, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "1", "S", "2", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
          } 
          $str_tem_display = $conteudo;
   $nm_saida->saida("    <TD class=\"scGridLabelFont css_gs_consulta_temperatura_det_label\"  >" . nl2br($SC_Label) . "</TD>\r\n");
   $nm_saida->saida("    <TD class=\"scGridFieldOddVert css_gs_consulta_temperatura_det_line\"  " . $this->SC_nowrap . " ALIGN=\"\" VALIGN=\"\">" . $conteudo . "</TD>\r\n");
   $nm_saida->saida("   \r\n");
   $nm_saida->saida("  </TR>\r\n");
   $nm_saida->saida("  <TR class=\"scGridLabel\">\r\n");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['opcao'] == "pdf")
   {
       $this->SC_nowrap = "NOWRAP";
   }
   else
   {
       $this->SC_nowrap = "NOWRAP";
   }
   $SC_Label = (isset($this->New_label['gs_consulta_presion_sistolica'])) ? $this->New_label['gs_consulta_presion_sistolica'] : "Presion Sistolica"; 
   $conteudo = trim(NM_encode_input(sc_strip_script($this->gs_consulta_presion_sistolica))); 
   $conteudo_original = $conteudo; 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ; 
          } 
          else    
          { 
              nmgp_Form_Num_Val($conteudo, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
          } 
          $str_tem_display = $conteudo;
   $nm_saida->saida("    <TD class=\"scGridLabelFont css_gs_consulta_presion_sistolica_det_label\"  >" . nl2br($SC_Label) . "</TD>\r\n");
   $nm_saida->saida("    <TD class=\"scGridFieldEvenVert css_gs_consulta_presion_sistolica_det_line\"  " . $this->SC_nowrap . " ALIGN=\"\" VALIGN=\"\">" . $conteudo . "</TD>\r\n");
   $nm_saida->saida("   \r\n");
   $nm_saida->saida("  </TR>\r\n");
   $nm_saida->saida("  <TR class=\"scGridLabel\">\r\n");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['opcao'] == "pdf")
   {
       $this->SC_nowrap = "NOWRAP";
   }
   else
   {
       $this->SC_nowrap = "NOWRAP";
   }
   $SC_Label = (isset($this->New_label['gs_consulta_presion_diastolica'])) ? $this->New_label['gs_consulta_presion_diastolica'] : "Presion Diastolica"; 
   $conteudo = trim(NM_encode_input(sc_strip_script($this->gs_consulta_presion_diastolica))); 
   $conteudo_original = $conteudo; 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ; 
          } 
          else    
          { 
              nmgp_Form_Num_Val($conteudo, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
          } 
          $str_tem_display = $conteudo;
   $nm_saida->saida("    <TD class=\"scGridLabelFont css_gs_consulta_presion_diastolica_det_label\"  >" . nl2br($SC_Label) . "</TD>\r\n");
   $nm_saida->saida("    <TD class=\"scGridFieldOddVert css_gs_consulta_presion_diastolica_det_line\"  " . $this->SC_nowrap . " ALIGN=\"\" VALIGN=\"\">" . $conteudo . "</TD>\r\n");
   $nm_saida->saida("   \r\n");
   $nm_saida->saida("  </TR>\r\n");
   $nm_saida->saida("  <TR class=\"scGridLabel\">\r\n");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['opcao'] == "pdf")
   {
       $this->SC_nowrap = "NOWRAP";
   }
   else
   {
       $this->SC_nowrap = "NOWRAP";
   }
   $SC_Label = (isset($this->New_label['gs_consulta_saturometria'])) ? $this->New_label['gs_consulta_saturometria'] : "Saturometria"; 
   $conteudo = trim(NM_encode_input(sc_strip_script($this->gs_consulta_saturometria))); 
   $conteudo_original = $conteudo; 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ; 
          } 
          else    
          { 
              nmgp_Form_Num_Val($conteudo, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
          } 
          $str_tem_display = $conteudo;
   $nm_saida->saida("    <TD class=\"scGridLabelFont css_gs_consulta_saturometria_det_label\"  >" . nl2br($SC_Label) . "</TD>\r\n");
   $nm_saida->saida("    <TD class=\"scGridFieldEvenVert css_gs_consulta_saturometria_det_line\"  " . $this->SC_nowrap . " ALIGN=\"\" VALIGN=\"\">" . $conteudo . "</TD>\r\n");
   $nm_saida->saida("   \r\n");
   $nm_saida->saida("  </TR>\r\n");
   $nm_saida->saida("  <TR class=\"scGridLabel\">\r\n");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['opcao'] == "pdf")
   {
       $this->SC_nowrap = "NOWRAP";
   }
   else
   {
       $this->SC_nowrap = "NOWRAP";
   }
   $SC_Label = (isset($this->New_label['gs_consulta_frec_respiratoria'])) ? $this->New_label['gs_consulta_frec_respiratoria'] : "Frec Respiratoria"; 
   $conteudo = trim(NM_encode_input(sc_strip_script($this->gs_consulta_frec_respiratoria))); 
   $conteudo_original = $conteudo; 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ; 
          } 
          else    
          { 
              nmgp_Form_Num_Val($conteudo, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
          } 
          $str_tem_display = $conteudo;
   $nm_saida->saida("    <TD class=\"scGridLabelFont css_gs_consulta_frec_respiratoria_det_label\"  >" . nl2br($SC_Label) . "</TD>\r\n");
   $nm_saida->saida("    <TD class=\"scGridFieldOddVert css_gs_consulta_frec_respiratoria_det_line\"  " . $this->SC_nowrap . " ALIGN=\"\" VALIGN=\"\">" . $conteudo . "</TD>\r\n");
   $nm_saida->saida("   \r\n");
   $nm_saida->saida("  </TR>\r\n");
   $nm_saida->saida("  <TR class=\"scGridLabel\">\r\n");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['opcao'] == "pdf")
   {
       $this->SC_nowrap = "NOWRAP";
   }
   else
   {
       $this->SC_nowrap = "NOWRAP";
   }
   $SC_Label = (isset($this->New_label['gs_consulta_frec_cardiaca'])) ? $this->New_label['gs_consulta_frec_cardiaca'] : "Frec Cardiaca"; 
   $conteudo = trim(NM_encode_input(sc_strip_script($this->gs_consulta_frec_cardiaca))); 
   $conteudo_original = $conteudo; 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ; 
          } 
          else    
          { 
              nmgp_Form_Num_Val($conteudo, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
          } 
          $str_tem_display = $conteudo;
   $nm_saida->saida("    <TD class=\"scGridLabelFont css_gs_consulta_frec_cardiaca_det_label\"  >" . nl2br($SC_Label) . "</TD>\r\n");
   $nm_saida->saida("    <TD class=\"scGridFieldEvenVert css_gs_consulta_frec_cardiaca_det_line\"  " . $this->SC_nowrap . " ALIGN=\"\" VALIGN=\"\">" . $conteudo . "</TD>\r\n");
   $nm_saida->saida("   \r\n");
   $nm_saida->saida("  </TR>\r\n");
   $nm_saida->saida("  <TR class=\"scGridLabel\">\r\n");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['opcao'] == "pdf")
   {
       $this->SC_nowrap = "NOWRAP";
   }
   else
   {
       $this->SC_nowrap = "NOWRAP";
   }
   $SC_Label = (isset($this->New_label['gs_consulta_talla'])) ? $this->New_label['gs_consulta_talla'] : "TALLA"; 
   $conteudo = trim(NM_encode_input(sc_strip_script($this->gs_consulta_talla))); 
   $conteudo_original = $conteudo; 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ; 
          } 
          else    
          { 
              nmgp_Form_Num_Val($conteudo, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
          } 
          $str_tem_display = $conteudo;
   $nm_saida->saida("    <TD class=\"scGridLabelFont css_gs_consulta_talla_det_label\"  >" . nl2br($SC_Label) . "</TD>\r\n");
   $nm_saida->saida("    <TD class=\"scGridFieldOddVert css_gs_consulta_talla_det_line\"  " . $this->SC_nowrap . " ALIGN=\"\" VALIGN=\"\">" . $conteudo . "</TD>\r\n");
   $nm_saida->saida("   \r\n");
   $nm_saida->saida("  </TR>\r\n");
   $nm_saida->saida("  <TR class=\"scGridLabel\">\r\n");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['opcao'] == "pdf")
   {
       $this->SC_nowrap = "NOWRAP";
   }
   else
   {
       $this->SC_nowrap = "NOWRAP";
   }
   $SC_Label = (isset($this->New_label['gs_consulta_peso'])) ? $this->New_label['gs_consulta_peso'] : "PESO"; 
   $conteudo = trim(NM_encode_input(sc_strip_script($this->gs_consulta_peso))); 
   $conteudo_original = $conteudo; 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ; 
          } 
          else    
          { 
              nmgp_Form_Num_Val($conteudo, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "1", "S", "2", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
          } 
          $str_tem_display = $conteudo;
   $nm_saida->saida("    <TD class=\"scGridLabelFont css_gs_consulta_peso_det_label\"  >" . nl2br($SC_Label) . "</TD>\r\n");
   $nm_saida->saida("    <TD class=\"scGridFieldEvenVert css_gs_consulta_peso_det_line\"  " . $this->SC_nowrap . " ALIGN=\"\" VALIGN=\"\">" . $conteudo . "</TD>\r\n");
   $nm_saida->saida("   \r\n");
   $nm_saida->saida("  </TR>\r\n");
   $nm_saida->saida("  <TR class=\"scGridLabel\">\r\n");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['opcao'] == "pdf")
   {
       $this->SC_nowrap = "NOWRAP";
   }
   else
   {
       $this->SC_nowrap = "NOWRAP";
   }
   $SC_Label = (isset($this->New_label['gs_consulta_imc'])) ? $this->New_label['gs_consulta_imc'] : "IMC"; 
   $conteudo = trim(NM_encode_input(sc_strip_script($this->gs_consulta_imc))); 
   $conteudo_original = $conteudo; 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ; 
          } 
          else    
          { 
              nmgp_Form_Num_Val($conteudo, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "1", "S", "2", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
          } 
          $str_tem_display = $conteudo;
   $nm_saida->saida("    <TD class=\"scGridLabelFont css_gs_consulta_imc_det_label\"  >" . nl2br($SC_Label) . "</TD>\r\n");
   $nm_saida->saida("    <TD class=\"scGridFieldOddVert css_gs_consulta_imc_det_line\"  " . $this->SC_nowrap . " ALIGN=\"\" VALIGN=\"\">" . $conteudo . "</TD>\r\n");
   $nm_saida->saida("   \r\n");
   $nm_saida->saida("  </TR>\r\n");
   $nm_saida->saida("  <TR class=\"scGridLabel\">\r\n");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['opcao'] == "pdf")
   {
       $this->SC_nowrap = "";
   }
   else
   {
       $this->SC_nowrap = "";
   }
   $SC_Label = (isset($this->New_label['gs_consulta_hallazgos'])) ? $this->New_label['gs_consulta_hallazgos'] : "Hallazgos"; 
   $conteudo = trim(sc_strip_script($this->gs_consulta_hallazgos)); 
   $conteudo_original = $conteudo; 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ; 
          } 
          $str_tem_display = $conteudo;
   $nm_saida->saida("    <TD class=\"scGridLabelFont css_gs_consulta_hallazgos_det_label\"  >" . nl2br($SC_Label) . "</TD>\r\n");
   $nm_saida->saida("    <TD class=\"scGridFieldEvenVert css_gs_consulta_hallazgos_det_line\"  " . $this->SC_nowrap . " ALIGN=\"\" VALIGN=\"\">" . $conteudo . "</TD>\r\n");
   $nm_saida->saida("   \r\n");
   $nm_saida->saida("  </TR>\r\n");
   $nm_saida->saida("  <TR class=\"scGridLabel\">\r\n");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['opcao'] == "pdf")
   {
       $this->SC_nowrap = "";
   }
   else
   {
       $this->SC_nowrap = "";
   }
   $SC_Label = (isset($this->New_label['gs_consulta_sist_osteo'])) ? $this->New_label['gs_consulta_sist_osteo'] : "Sist Osteo"; 
   $conteudo = trim(sc_strip_script($this->gs_consulta_sist_osteo)); 
   $conteudo_original = $conteudo; 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ; 
          } 
          $str_tem_display = $conteudo;
   $nm_saida->saida("    <TD class=\"scGridLabelFont css_gs_consulta_sist_osteo_det_label\"  >" . nl2br($SC_Label) . "</TD>\r\n");
   $nm_saida->saida("    <TD class=\"scGridFieldOddVert css_gs_consulta_sist_osteo_det_line\"  " . $this->SC_nowrap . " ALIGN=\"\" VALIGN=\"\">" . $conteudo . "</TD>\r\n");
   $nm_saida->saida("   \r\n");
   $nm_saida->saida("  </TR>\r\n");
   $nm_saida->saida("  <TR class=\"scGridLabel\">\r\n");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['opcao'] == "pdf")
   {
       $this->SC_nowrap = "";
   }
   else
   {
       $this->SC_nowrap = "";
   }
   $SC_Label = (isset($this->New_label['gs_consulta_sist_neuro'])) ? $this->New_label['gs_consulta_sist_neuro'] : "Sist Neuro"; 
   $conteudo = trim(sc_strip_script($this->gs_consulta_sist_neuro)); 
   $conteudo_original = $conteudo; 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ; 
          } 
          $str_tem_display = $conteudo;
   $nm_saida->saida("    <TD class=\"scGridLabelFont css_gs_consulta_sist_neuro_det_label\"  >" . nl2br($SC_Label) . "</TD>\r\n");
   $nm_saida->saida("    <TD class=\"scGridFieldEvenVert css_gs_consulta_sist_neuro_det_line\"  " . $this->SC_nowrap . " ALIGN=\"\" VALIGN=\"\">" . $conteudo . "</TD>\r\n");
   $nm_saida->saida("   \r\n");
   $nm_saida->saida("  </TR>\r\n");
   $nm_saida->saida("  <TR class=\"scGridLabel\">\r\n");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['opcao'] == "pdf")
   {
       $this->SC_nowrap = "";
   }
   else
   {
       $this->SC_nowrap = "";
   }
   $SC_Label = (isset($this->New_label['gs_consulta_sist_respiratorio'])) ? $this->New_label['gs_consulta_sist_respiratorio'] : "Sist Respiratorio"; 
   $conteudo = trim(sc_strip_script($this->gs_consulta_sist_respiratorio)); 
   $conteudo_original = $conteudo; 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ; 
          } 
          $str_tem_display = $conteudo;
   $nm_saida->saida("    <TD class=\"scGridLabelFont css_gs_consulta_sist_respiratorio_det_label\"  >" . nl2br($SC_Label) . "</TD>\r\n");
   $nm_saida->saida("    <TD class=\"scGridFieldOddVert css_gs_consulta_sist_respiratorio_det_line\"  " . $this->SC_nowrap . " ALIGN=\"\" VALIGN=\"\">" . $conteudo . "</TD>\r\n");
   $nm_saida->saida("   \r\n");
   $nm_saida->saida("  </TR>\r\n");
   $nm_saida->saida("  <TR class=\"scGridLabel\">\r\n");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['opcao'] == "pdf")
   {
       $this->SC_nowrap = "";
   }
   else
   {
       $this->SC_nowrap = "";
   }
   $SC_Label = (isset($this->New_label['gs_consulta_sist_gastro'])) ? $this->New_label['gs_consulta_sist_gastro'] : "Sist Gastro"; 
   $conteudo = trim(sc_strip_script($this->gs_consulta_sist_gastro)); 
   $conteudo_original = $conteudo; 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ; 
          } 
          $str_tem_display = $conteudo;
   $nm_saida->saida("    <TD class=\"scGridLabelFont css_gs_consulta_sist_gastro_det_label\"  >" . nl2br($SC_Label) . "</TD>\r\n");
   $nm_saida->saida("    <TD class=\"scGridFieldEvenVert css_gs_consulta_sist_gastro_det_line\"  " . $this->SC_nowrap . " ALIGN=\"\" VALIGN=\"\">" . $conteudo . "</TD>\r\n");
   $nm_saida->saida("   \r\n");
   $nm_saida->saida("  </TR>\r\n");
   $nm_saida->saida("  <TR class=\"scGridLabel\">\r\n");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['opcao'] == "pdf")
   {
       $this->SC_nowrap = "";
   }
   else
   {
       $this->SC_nowrap = "";
   }
   $SC_Label = (isset($this->New_label['gs_consulta_sist_cardio'])) ? $this->New_label['gs_consulta_sist_cardio'] : "Sist Cardio"; 
   $conteudo = trim(sc_strip_script($this->gs_consulta_sist_cardio)); 
   $conteudo_original = $conteudo; 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ; 
          } 
          $str_tem_display = $conteudo;
   $nm_saida->saida("    <TD class=\"scGridLabelFont css_gs_consulta_sist_cardio_det_label\"  >" . nl2br($SC_Label) . "</TD>\r\n");
   $nm_saida->saida("    <TD class=\"scGridFieldOddVert css_gs_consulta_sist_cardio_det_line\"  " . $this->SC_nowrap . " ALIGN=\"\" VALIGN=\"\">" . $conteudo . "</TD>\r\n");
   $nm_saida->saida("   \r\n");
   $nm_saida->saida("  </TR>\r\n");
   $nm_saida->saida("  <TR class=\"scGridLabel\">\r\n");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['opcao'] == "pdf")
   {
       $this->SC_nowrap = "";
   }
   else
   {
       $this->SC_nowrap = "";
   }
   $SC_Label = (isset($this->New_label['gs_consulta_sist_endo'])) ? $this->New_label['gs_consulta_sist_endo'] : "Sist Endo"; 
   $conteudo = trim(sc_strip_script($this->gs_consulta_sist_endo)); 
   $conteudo_original = $conteudo; 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ; 
          } 
          $str_tem_display = $conteudo;
   $nm_saida->saida("    <TD class=\"scGridLabelFont css_gs_consulta_sist_endo_det_label\"  >" . nl2br($SC_Label) . "</TD>\r\n");
   $nm_saida->saida("    <TD class=\"scGridFieldEvenVert css_gs_consulta_sist_endo_det_line\"  " . $this->SC_nowrap . " ALIGN=\"\" VALIGN=\"\">" . $conteudo . "</TD>\r\n");
   $nm_saida->saida("   \r\n");
   $nm_saida->saida("  </TR>\r\n");
   $nm_saida->saida("  <TR class=\"scGridLabel\">\r\n");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['opcao'] == "pdf")
   {
       $this->SC_nowrap = "";
   }
   else
   {
       $this->SC_nowrap = "";
   }
   $SC_Label = (isset($this->New_label['gs_consulta_sist_hema'])) ? $this->New_label['gs_consulta_sist_hema'] : "Sist Hema"; 
   $conteudo = trim(sc_strip_script($this->gs_consulta_sist_hema)); 
   $conteudo_original = $conteudo; 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ; 
          } 
          $str_tem_display = $conteudo;
   $nm_saida->saida("    <TD class=\"scGridLabelFont css_gs_consulta_sist_hema_det_label\"  >" . nl2br($SC_Label) . "</TD>\r\n");
   $nm_saida->saida("    <TD class=\"scGridFieldOddVert css_gs_consulta_sist_hema_det_line\"  " . $this->SC_nowrap . " ALIGN=\"\" VALIGN=\"\">" . $conteudo . "</TD>\r\n");
   $nm_saida->saida("   \r\n");
   $nm_saida->saida("  </TR>\r\n");
   $nm_saida->saida("  <TR class=\"scGridLabel\">\r\n");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['opcao'] == "pdf")
   {
       $this->SC_nowrap = "";
   }
   else
   {
       $this->SC_nowrap = "";
   }
   $SC_Label = (isset($this->New_label['gs_consulta_sist_renal'])) ? $this->New_label['gs_consulta_sist_renal'] : "Sist Renal"; 
   $conteudo = trim(sc_strip_script($this->gs_consulta_sist_renal)); 
   $conteudo_original = $conteudo; 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ; 
          } 
          $str_tem_display = $conteudo;
   $nm_saida->saida("    <TD class=\"scGridLabelFont css_gs_consulta_sist_renal_det_label\"  >" . nl2br($SC_Label) . "</TD>\r\n");
   $nm_saida->saida("    <TD class=\"scGridFieldEvenVert css_gs_consulta_sist_renal_det_line\"  " . $this->SC_nowrap . " ALIGN=\"\" VALIGN=\"\">" . $conteudo . "</TD>\r\n");
   $nm_saida->saida("   \r\n");
   $nm_saida->saida("  </TR>\r\n");
   $nm_saida->saida("  <TR class=\"scGridLabel\">\r\n");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['opcao'] == "pdf")
   {
       $this->SC_nowrap = "";
   }
   else
   {
       $this->SC_nowrap = "";
   }
   $SC_Label = (isset($this->New_label['gs_consulta_sist_otros'])) ? $this->New_label['gs_consulta_sist_otros'] : "Sist Otros"; 
   $conteudo = trim(sc_strip_script($this->gs_consulta_sist_otros)); 
   $conteudo_original = $conteudo; 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ; 
          } 
          $str_tem_display = $conteudo;
   $nm_saida->saida("    <TD class=\"scGridLabelFont css_gs_consulta_sist_otros_det_label\"  >" . nl2br($SC_Label) . "</TD>\r\n");
   $nm_saida->saida("    <TD class=\"scGridFieldOddVert css_gs_consulta_sist_otros_det_line\"  " . $this->SC_nowrap . " ALIGN=\"\" VALIGN=\"\">" . $conteudo . "</TD>\r\n");
   $nm_saida->saida("   \r\n");
   $nm_saida->saida("  </TR>\r\n");
   $nm_saida->saida("  <TR class=\"scGridLabel\">\r\n");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['opcao'] == "pdf")
   {
       $this->SC_nowrap = "";
   }
   else
   {
       $this->SC_nowrap = "";
   }
   $SC_Label = (isset($this->New_label['gs_consulta_analisis'])) ? $this->New_label['gs_consulta_analisis'] : "Analisis"; 
   $conteudo = trim(sc_strip_script($this->gs_consulta_analisis)); 
   $conteudo_original = $conteudo; 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ; 
          } 
          $str_tem_display = $conteudo;
   $nm_saida->saida("    <TD class=\"scGridLabelFont css_gs_consulta_analisis_det_label\"  >" . nl2br($SC_Label) . "</TD>\r\n");
   $nm_saida->saida("    <TD class=\"scGridFieldEvenVert css_gs_consulta_analisis_det_line\"  " . $this->SC_nowrap . " ALIGN=\"\" VALIGN=\"\">" . $conteudo . "</TD>\r\n");
   $nm_saida->saida("   \r\n");
   $nm_saida->saida("  </TR>\r\n");
   $nm_saida->saida("  <TR class=\"scGridLabel\">\r\n");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['opcao'] == "pdf")
   {
       $this->SC_nowrap = "";
   }
   else
   {
       $this->SC_nowrap = "";
   }
   $SC_Label = (isset($this->New_label['gs_consulta_recomendaciones'])) ? $this->New_label['gs_consulta_recomendaciones'] : "Recomendaciones"; 
   $conteudo = trim(sc_strip_script($this->gs_consulta_recomendaciones)); 
   $conteudo_original = $conteudo; 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ; 
          } 
          $str_tem_display = $conteudo;
   $nm_saida->saida("    <TD class=\"scGridLabelFont css_gs_consulta_recomendaciones_det_label\"  >" . nl2br($SC_Label) . "</TD>\r\n");
   $nm_saida->saida("    <TD class=\"scGridFieldOddVert css_gs_consulta_recomendaciones_det_line\"  " . $this->SC_nowrap . " ALIGN=\"\" VALIGN=\"\">" . $conteudo . "</TD>\r\n");
   $nm_saida->saida("   \r\n");
   $nm_saida->saida("  </TR>\r\n");
   $nm_saida->saida("  <TR class=\"scGridLabel\">\r\n");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['opcao'] == "pdf")
   {
       $this->SC_nowrap = "NOWRAP";
   }
   else
   {
       $this->SC_nowrap = "NOWRAP";
   }
   $SC_Label = (isset($this->New_label['gs_consulta_dias_incapacidad'])) ? $this->New_label['gs_consulta_dias_incapacidad'] : "Dias Incapacidad"; 
   $conteudo = trim(NM_encode_input(sc_strip_script($this->gs_consulta_dias_incapacidad))); 
   $conteudo_original = $conteudo; 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ; 
          } 
          else    
          { 
              nmgp_Form_Num_Val($conteudo, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
          } 
          $str_tem_display = $conteudo;
   $nm_saida->saida("    <TD class=\"scGridLabelFont css_gs_consulta_dias_incapacidad_det_label\"  >" . nl2br($SC_Label) . "</TD>\r\n");
   $nm_saida->saida("    <TD class=\"scGridFieldEvenVert css_gs_consulta_dias_incapacidad_det_line\"  " . $this->SC_nowrap . " ALIGN=\"\" VALIGN=\"\">" . $conteudo . "</TD>\r\n");
   $nm_saida->saida("   \r\n");
   $nm_saida->saida("  </TR>\r\n");
   $nm_saida->saida("  <TR class=\"scGridLabel\">\r\n");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['opcao'] == "pdf")
   {
       $this->SC_nowrap = "NOWRAP";
   }
   else
   {
       $this->SC_nowrap = "NOWRAP";
   }
   $SC_Label = (isset($this->New_label['gs_consulta_fecha_incap'])) ? $this->New_label['gs_consulta_fecha_incap'] : "Fecha Incap"; 
   $conteudo = trim(NM_encode_input(sc_strip_script($this->gs_consulta_fecha_incap))); 
   $conteudo_original = $conteudo; 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ; 
          } 
          else    
          { 
               $conteudo_x =  $conteudo;
               nm_conv_limpa_dado($conteudo_x, "YYYY-MM-DD");
               if (is_numeric($conteudo_x) && $conteudo_x > 0) 
               { 
                   $this->nm_data->SetaData($conteudo, "YYYY-MM-DD");
                   $conteudo = $this->nm_data->FormataSaida($this->nm_data->FormatRegion("DT", "ddmmaaaa"));
               } 
          } 
          $str_tem_display = $conteudo;
   $nm_saida->saida("    <TD class=\"scGridLabelFont css_gs_consulta_fecha_incap_det_label\"  >" . nl2br($SC_Label) . "</TD>\r\n");
   $nm_saida->saida("    <TD class=\"scGridFieldOddVert css_gs_consulta_fecha_incap_det_line\"  " . $this->SC_nowrap . " ALIGN=\"\" VALIGN=\"\">" . $conteudo . "</TD>\r\n");
   $nm_saida->saida("   \r\n");
   $nm_saida->saida("  </TR>\r\n");
   $nm_saida->saida("  <TR class=\"scGridLabel\">\r\n");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['opcao'] == "pdf")
   {
       $this->SC_nowrap = "NOWRAP";
   }
   else
   {
       $this->SC_nowrap = "NOWRAP";
   }
   $SC_Label = (isset($this->New_label['gs_consulta_telemedicina'])) ? $this->New_label['gs_consulta_telemedicina'] : "Telemedicina"; 
   $conteudo = trim(NM_encode_input(sc_strip_script($this->gs_consulta_telemedicina))); 
   $conteudo_original = $conteudo; 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ; 
          } 
          else    
          { 
              nmgp_Form_Num_Val($conteudo, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
          } 
          $str_tem_display = $conteudo;
   $nm_saida->saida("    <TD class=\"scGridLabelFont css_gs_consulta_telemedicina_det_label\"  >" . nl2br($SC_Label) . "</TD>\r\n");
   $nm_saida->saida("    <TD class=\"scGridFieldEvenVert css_gs_consulta_telemedicina_det_line\"  " . $this->SC_nowrap . " ALIGN=\"\" VALIGN=\"\">" . $conteudo . "</TD>\r\n");
   $nm_saida->saida("   \r\n");
   $nm_saida->saida("  </TR>\r\n");
   $nm_saida->saida("  <TR class=\"scGridLabel\">\r\n");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['opcao'] == "pdf")
   {
       $this->SC_nowrap = "NOWRAP";
   }
   else
   {
       $this->SC_nowrap = "NOWRAP";
   }
   $SC_Label = (isset($this->New_label['gs_consulta_estado'])) ? $this->New_label['gs_consulta_estado'] : "Estado"; 
   $conteudo = trim(NM_encode_input(sc_strip_script($this->gs_consulta_estado))); 
   $conteudo_original = $conteudo; 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ; 
          } 
          $str_tem_display = $conteudo;
   $nm_saida->saida("    <TD class=\"scGridLabelFont css_gs_consulta_estado_det_label\"  >" . nl2br($SC_Label) . "</TD>\r\n");
   $nm_saida->saida("    <TD class=\"scGridFieldOddVert css_gs_consulta_estado_det_line\"  " . $this->SC_nowrap . " ALIGN=\"\" VALIGN=\"\">" . $conteudo . "</TD>\r\n");
   $nm_saida->saida("   \r\n");
   $nm_saida->saida("  </TR>\r\n");
   $nm_saida->saida("  <TR class=\"scGridLabel\">\r\n");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['opcao'] == "pdf")
   {
       $this->SC_nowrap = "NOWRAP";
   }
   else
   {
       $this->SC_nowrap = "NOWRAP";
   }
   $SC_Label = (isset($this->New_label['gs_consulta_id_portafolio'])) ? $this->New_label['gs_consulta_id_portafolio'] : "Id Portafolio"; 
   $conteudo = trim(NM_encode_input(sc_strip_script($this->gs_consulta_id_portafolio))); 
   $conteudo_original = $conteudo; 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ; 
          } 
          else    
          { 
              nmgp_Form_Num_Val($conteudo, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
          } 
          $str_tem_display = $conteudo;
   $nm_saida->saida("    <TD class=\"scGridLabelFont css_gs_consulta_id_portafolio_det_label\"  >" . nl2br($SC_Label) . "</TD>\r\n");
   $nm_saida->saida("    <TD class=\"scGridFieldEvenVert css_gs_consulta_id_portafolio_det_line\"  " . $this->SC_nowrap . " ALIGN=\"\" VALIGN=\"\">" . $conteudo . "</TD>\r\n");
   $nm_saida->saida("   \r\n");
   $nm_saida->saida("  </TR>\r\n");
   $nm_saida->saida("  <TR class=\"scGridLabel\">\r\n");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['opcao'] == "pdf")
   {
       $this->SC_nowrap = "NOWRAP";
   }
   else
   {
       $this->SC_nowrap = "NOWRAP";
   }
   $SC_Label = (isset($this->New_label['gs_consulta_convenio'])) ? $this->New_label['gs_consulta_convenio'] : "Convenio"; 
   $conteudo = trim(NM_encode_input(sc_strip_script($this->gs_consulta_convenio))); 
   $conteudo_original = $conteudo; 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ; 
          } 
          else    
          { 
              nmgp_Form_Num_Val($conteudo, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
          } 
          $str_tem_display = $conteudo;
   $nm_saida->saida("    <TD class=\"scGridLabelFont css_gs_consulta_convenio_det_label\"  >" . nl2br($SC_Label) . "</TD>\r\n");
   $nm_saida->saida("    <TD class=\"scGridFieldOddVert css_gs_consulta_convenio_det_line\"  " . $this->SC_nowrap . " ALIGN=\"\" VALIGN=\"\">" . $conteudo . "</TD>\r\n");
   $nm_saida->saida("   \r\n");
   $nm_saida->saida("  </TR>\r\n");
   $nm_saida->saida("  <TR class=\"scGridLabel\">\r\n");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['opcao'] == "pdf")
   {
       $this->SC_nowrap = "NOWRAP";
   }
   else
   {
       $this->SC_nowrap = "NOWRAP";
   }
   $SC_Label = (isset($this->New_label['gs_consulta_remision'])) ? $this->New_label['gs_consulta_remision'] : "Remision"; 
   $conteudo = trim(NM_encode_input(sc_strip_script($this->gs_consulta_remision))); 
   $conteudo_original = $conteudo; 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ; 
          } 
          else    
          { 
              nmgp_Form_Num_Val($conteudo, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
          } 
          $str_tem_display = $conteudo;
   $nm_saida->saida("    <TD class=\"scGridLabelFont css_gs_consulta_remision_det_label\"  >" . nl2br($SC_Label) . "</TD>\r\n");
   $nm_saida->saida("    <TD class=\"scGridFieldEvenVert css_gs_consulta_remision_det_line\"  " . $this->SC_nowrap . " ALIGN=\"\" VALIGN=\"\">" . $conteudo . "</TD>\r\n");
   $nm_saida->saida("   \r\n");
   $nm_saida->saida("  </TR>\r\n");
   $nm_saida->saida("  <TR class=\"scGridLabel\">\r\n");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['opcao'] == "pdf")
   {
       $this->SC_nowrap = "";
   }
   else
   {
       $this->SC_nowrap = "";
   }
   $SC_Label = (isset($this->New_label['gs_consulta_np_inicio_curso'])) ? $this->New_label['gs_consulta_np_inicio_curso'] : "Np Inicio Curso"; 
   $conteudo = trim(sc_strip_script($this->gs_consulta_np_inicio_curso)); 
   $conteudo_original = $conteudo; 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ; 
          } 
          $str_tem_display = $conteudo;
   $nm_saida->saida("    <TD class=\"scGridLabelFont css_gs_consulta_np_inicio_curso_det_label\"  >" . nl2br($SC_Label) . "</TD>\r\n");
   $nm_saida->saida("    <TD class=\"scGridFieldOddVert css_gs_consulta_np_inicio_curso_det_line\"  " . $this->SC_nowrap . " ALIGN=\"\" VALIGN=\"\">" . $conteudo . "</TD>\r\n");
   $nm_saida->saida("   \r\n");
   $nm_saida->saida("  </TR>\r\n");
   $nm_saida->saida("  <TR class=\"scGridLabel\">\r\n");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['opcao'] == "pdf")
   {
       $this->SC_nowrap = "";
   }
   else
   {
       $this->SC_nowrap = "";
   }
   $SC_Label = (isset($this->New_label['gs_consulta_np_episodios'])) ? $this->New_label['gs_consulta_np_episodios'] : "Np Episodios"; 
   $conteudo = trim(sc_strip_script($this->gs_consulta_np_episodios)); 
   $conteudo_original = $conteudo; 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ; 
          } 
          $str_tem_display = $conteudo;
   $nm_saida->saida("    <TD class=\"scGridLabelFont css_gs_consulta_np_episodios_det_label\"  >" . nl2br($SC_Label) . "</TD>\r\n");
   $nm_saida->saida("    <TD class=\"scGridFieldEvenVert css_gs_consulta_np_episodios_det_line\"  " . $this->SC_nowrap . " ALIGN=\"\" VALIGN=\"\">" . $conteudo . "</TD>\r\n");
   $nm_saida->saida("   \r\n");
   $nm_saida->saida("  </TR>\r\n");
   $nm_saida->saida("  <TR class=\"scGridLabel\">\r\n");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['opcao'] == "pdf")
   {
       $this->SC_nowrap = "";
   }
   else
   {
       $this->SC_nowrap = "";
   }
   $SC_Label = (isset($this->New_label['gs_consulta_np_factores'])) ? $this->New_label['gs_consulta_np_factores'] : "Np Factores"; 
   $conteudo = trim(sc_strip_script($this->gs_consulta_np_factores)); 
   $conteudo_original = $conteudo; 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ; 
          } 
          $str_tem_display = $conteudo;
   $nm_saida->saida("    <TD class=\"scGridLabelFont css_gs_consulta_np_factores_det_label\"  >" . nl2br($SC_Label) . "</TD>\r\n");
   $nm_saida->saida("    <TD class=\"scGridFieldOddVert css_gs_consulta_np_factores_det_line\"  " . $this->SC_nowrap . " ALIGN=\"\" VALIGN=\"\">" . $conteudo . "</TD>\r\n");
   $nm_saida->saida("   \r\n");
   $nm_saida->saida("  </TR>\r\n");
   $nm_saida->saida("  <TR class=\"scGridLabel\">\r\n");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['opcao'] == "pdf")
   {
       $this->SC_nowrap = "";
   }
   else
   {
       $this->SC_nowrap = "";
   }
   $SC_Label = (isset($this->New_label['gs_consulta_np_personalidad'])) ? $this->New_label['gs_consulta_np_personalidad'] : "Np Personalidad"; 
   $conteudo = trim(sc_strip_script($this->gs_consulta_np_personalidad)); 
   $conteudo_original = $conteudo; 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ; 
          } 
          $str_tem_display = $conteudo;
   $nm_saida->saida("    <TD class=\"scGridLabelFont css_gs_consulta_np_personalidad_det_label\"  >" . nl2br($SC_Label) . "</TD>\r\n");
   $nm_saida->saida("    <TD class=\"scGridFieldEvenVert css_gs_consulta_np_personalidad_det_line\"  " . $this->SC_nowrap . " ALIGN=\"\" VALIGN=\"\">" . $conteudo . "</TD>\r\n");
   $nm_saida->saida("   \r\n");
   $nm_saida->saida("  </TR>\r\n");
   $nm_saida->saida("  <TR class=\"scGridLabel\">\r\n");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['opcao'] == "pdf")
   {
       $this->SC_nowrap = "";
   }
   else
   {
       $this->SC_nowrap = "";
   }
   $SC_Label = (isset($this->New_label['gs_consulta_np_filosofia'])) ? $this->New_label['gs_consulta_np_filosofia'] : "Np Filosofia"; 
   $conteudo = trim(sc_strip_script($this->gs_consulta_np_filosofia)); 
   $conteudo_original = $conteudo; 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ; 
          } 
          $str_tem_display = $conteudo;
   $nm_saida->saida("    <TD class=\"scGridLabelFont css_gs_consulta_np_filosofia_det_label\"  >" . nl2br($SC_Label) . "</TD>\r\n");
   $nm_saida->saida("    <TD class=\"scGridFieldOddVert css_gs_consulta_np_filosofia_det_line\"  " . $this->SC_nowrap . " ALIGN=\"\" VALIGN=\"\">" . $conteudo . "</TD>\r\n");
   $nm_saida->saida("   \r\n");
   $nm_saida->saida("  </TR>\r\n");
   $nm_saida->saida("</TABLE>\r\n");
   if(isset($_SESSION['scriptcase']['proc_mobile']) && $_SESSION['scriptcase']['proc_mobile'])
   {
   }
   $rs->Close(); 
   $nm_saida->saida("  </td>\r\n");
   $nm_saida->saida(" </tr>\r\n");
   $nm_saida->saida(" </table>\r\n");
   $nm_saida->saida(" </div>\r\n");
   $nm_saida->saida("  </td>\r\n");
   $nm_saida->saida(" </tr>\r\n");
   $nm_saida->saida(" </table>\r\n");
   $nm_saida->saida("  </td>\r\n");
   $nm_saida->saida(" </tr>\r\n");
   $nm_saida->saida(" </table>\r\n");
   $nm_saida->saida(" </div>\r\n");
   $nm_saida->saida("  </td>\r\n");
   $nm_saida->saida(" </tr>\r\n");
   $nm_saida->saida(" </table>\r\n");
//--- 
//--- 
   $nm_saida->saida("<form name=\"F3\" method=post\r\n");
   $nm_saida->saida("                  target=\"_self\"\r\n");
   $nm_saida->saida("                  action=\"./\">\r\n");
   $nm_saida->saida("<input type=hidden name=\"nmgp_opcao\" value=\"igual\"/>\r\n");
   $nm_saida->saida("<input type=hidden name=\"script_case_init\" value=\"" . NM_encode_input($this->Ini->sc_page) . "\"/>\r\n");
   $nm_saida->saida("</form>\r\n");
   $nm_saida->saida("<form name=\"F6\" method=\"post\" \r\n");
   $nm_saida->saida("                  action=\"./\" \r\n");
   $nm_saida->saida("                  target=\"_self\" style=\"display: none\"> \r\n");
   $nm_saida->saida(" <input type=\"hidden\" name=\"script_case_init\" value=\"" . NM_encode_input($this->Ini->sc_page) . "\"/> \r\n");
   $nm_saida->saida("</form> \r\n");
   $nm_saida->saida("<form name=\"Fprint\" method=\"post\" \r\n");
   $nm_saida->saida("                  action=\"gs_grid_reporte_cs_omni_iframe_prt.php\" \r\n");
   $nm_saida->saida("                  target=\"jan_print\" style=\"display: none\"> \r\n");
   $nm_saida->saida(" <input type=\"hidden\" name=\"path_botoes\" value=\"" . $this->Ini->path_botoes . "\"/> \r\n");
   $nm_saida->saida(" <input type=\"hidden\" name=\"opcao\" value=\"det_print\"/>\r\n");
   $nm_saida->saida(" <input type=\"hidden\" name=\"nmgp_opcao\" value=\"det_print\"/>\r\n");
   $nm_saida->saida(" <input type=\"hidden\" name=\"cor_print\" value=\"CO\"/>\r\n");
   $nm_saida->saida(" <input type=\"hidden\" name=\"nmgp_cor_print\" value=\"CO\"/>\r\n");
   $nm_saida->saida(" <input type=\"hidden\" name=\"nmgp_password\" value=\"\"/>\r\n");
   $nm_saida->saida(" <input type=\"hidden\" name=\"script_case_init\" value=\"" . NM_encode_input($this->Ini->sc_page) . "\"/> \r\n");
   $nm_saida->saida("</form> \r\n");
   $nm_saida->saida("<script language=JavaScript>\r\n");
   $nm_saida->saida("   function nm_submit_modal(parms, t_parent) \r\n");
   $nm_saida->saida("   { \r\n");
   $nm_saida->saida("      if (t_parent == 'S' && typeof parent.tb_show == 'function')\r\n");
   $nm_saida->saida("      { \r\n");
   $nm_saida->saida("           parent.tb_show('', parms, '');\r\n");
   $nm_saida->saida("      } \r\n");
   $nm_saida->saida("      else\r\n");
   $nm_saida->saida("      { \r\n");
   $nm_saida->saida("         tb_show('', parms, '');\r\n");
   $nm_saida->saida("      } \r\n");
   $nm_saida->saida("   } \r\n");
   $nm_saida->saida("   function nm_move(tipo) \r\n");
   $nm_saida->saida("   { \r\n");
   $nm_saida->saida("      document.F6.target = \"_self\"; \r\n");
   $nm_saida->saida("      document.F6.submit() ;\r\n");
   $nm_saida->saida("      return;\r\n");
   $nm_saida->saida("   } \r\n");
   $nm_saida->saida("   function nm_mostra_doc(campo1)\r\n");
   $nm_saida->saida("   {\r\n");
   $nm_saida->saida("       NovaJanela = window.open (\"gs_grid_reporte_cs_omni_doc.php?nmgp_parms=\" + campo1, \"ScriptCase\", \"resizable\");\r\n");
   $nm_saida->saida("   }\r\n");
   $nm_saida->saida("   function nm_gp_move(x, y, z, p, g, crt, ajax, chart_level, page_break_pdf, SC_module_export, use_pass_pdf, pdf_all_cab, pdf_all_label, pdf_label_group, pdf_zip) \r\n");
   $nm_saida->saida("   {\r\n");
   $nm_saida->saida("       if (\"pdf_det\" == x && \"S\" == ajax)\r\n");
   $nm_saida->saida("       {\r\n");
   $nm_saida->saida("           $('#TB_window').remove();\r\n");
   $nm_saida->saida("           $('body').append(\"<div id='TB_window'></div>\");\r\n");
   $nm_saida->saida("               nm_submit_modal(\"" . $this->Ini->path_link . "gs_grid_reporte_cs_omni/gs_grid_reporte_cs_omni_export_email.php?script_case_init={$this->Ini->sc_page}&path_img={$this->Ini->path_img_global}&path_btn={$this->Ini->path_botoes}&sType=pdf_det&sAdd=__E__nmgp_tipo_pdf=\" + z + \"__E__sc_parms_pdf=\" + p + \"__E__sc_create_charts=\" + crt + \"__E__sc_graf_pdf=\" + g + \"__E__chart_level=\" + chart_level + \"__E__Det_use_pass_pdf=\" + use_pass_pdf + \"__E__Det_pdf_zip=\" + pdf_zip + \"&nm_opc=pdf_det&KeepThis=true&TB_iframe=true&modal=true\", '');\r\n");
   $nm_saida->saida("       }\r\n");
   $nm_saida->saida("       else\r\n");
   $nm_saida->saida("       {\r\n");
   $nm_saida->saida("           window.location = \"" . $this->Ini->path_link . "gs_grid_reporte_cs_omni/index.php?nmgp_opcao=pdf_det&nmgp_tipo_pdf=\" + z + \"&nmgp_parms_pdf=\" + p +  \"&nmgp_graf_pdf=\" + g + \"&Det_use_pass_pdf=\" + use_pass_pdf + \"&Det_pdf_zip=\" + pdf_zip + \"&script_case_init=" . NM_encode_input($this->Ini->sc_page) . "\";\r\n");
   $nm_saida->saida("       }\r\n");
   $nm_saida->saida("   }\r\n");
   $nm_saida->saida("   function nm_gp_print_conf(tp, cor, res_cons, password, ajax, str_type, bol_param)\r\n");
   $nm_saida->saida("   {\r\n");
   $nm_saida->saida("       if (\"D\" == ajax)\r\n");
   $nm_saida->saida("       {\r\n");
   $nm_saida->saida("           $('#TB_window').remove();\r\n");
   $nm_saida->saida("           $('body').append(\"<div id='TB_window'></div>\");\r\n");
   $nm_saida->saida("               nm_submit_modal(\"" . $this->Ini->path_link . "gs_grid_reporte_cs_omni/gs_grid_reporte_cs_omni_export_email.php?script_case_init={$this->Ini->sc_page}&path_img={$this->Ini->path_img_global}&path_btn={$this->Ini->path_botoes}&sType=\"+ str_type +\"&sAdd=__E__nmgp_tipo_print=\" + tp + \"__E__nmgp_cor_print=\" + cor + \"&KeepThis=true&TB_iframe=true&modal=true\", bol_param);\r\n");
   $nm_saida->saida("       }\r\n");
   $nm_saida->saida("       else\r\n");
   $nm_saida->saida("       {\r\n");
   $nm_saida->saida("          document.Fprint.nmgp_password.value = password;\r\n");
   $nm_saida->saida("          document.Fprint.cor_print.value = cor;\r\n");
   $nm_saida->saida("          document.Fprint.nmgp_cor_print.value = cor;\r\n");
   $nm_saida->saida("          if (password != \"\")\r\n");
   $nm_saida->saida("          {\r\n");
   $nm_saida->saida("              document.Fprint.action=\"./\";\r\n");
   $nm_saida->saida("              document.Fprint.target=\"_self\";\r\n");
   $nm_saida->saida("          }\r\n");
   $nm_saida->saida("          else\r\n");
   $nm_saida->saida("          {\r\n");
   $nm_saida->saida("              window.open('','jan_print','location=no,menubar=no,resizable,scrollbars,status=no,toolbar=no');\r\n");
   $nm_saida->saida("          }\r\n");
   $nm_saida->saida("          document.Fprint.submit() ;\r\n");
   $nm_saida->saida("      }\r\n");
   $nm_saida->saida("   }\r\n");
   $nm_saida->saida("   function process_hotkeys(hotkey)\r\n");
   $nm_saida->saida("   {\r\n");
   $nm_saida->saida("   return false;\r\n");
   $nm_saida->saida("   }\r\n");
   $nm_saida->saida("</script>\r\n");
   $nm_saida->saida("</body>\r\n");
   $nm_saida->saida("</html>\r\n");
 }
   function nmgp_barra_det_top_normal()
   {
      global $nm_saida;
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['det_print'] != "print" && !$_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['pdf_det']) 
   { 
       $nm_saida->saida("   <tr><td class=\"scGridTabelaTd\">\r\n");
       $nm_saida->saida("    <table class=\"scGridToolbar\" style=\"padding: 0px; border-spacing: 0px; border-width: 0px; vertical-align: top;\" valign=\"top\" width=\"100%\"><tr>\r\n");
       $nm_saida->saida("     <td class=\"scGridToolbarPadding\" nowrap valign=\"middle\" align=\"left\" width=\"33%\">\r\n");
       $nm_saida->saida("         </td> \r\n");
       $nm_saida->saida("          <td class=\"scGridToolbarPadding\" nowrap valign=\"middle\" align=\"center\" width=\"33%\"> \r\n");
       if ($this->nmgp_botoes['det_pdf'] == "on")
       {
         $Cod_Btn = nmButtonOutput($this->arr_buttons, "bpdf", "", "", "Dpdf_top", "", "", "", "absmiddle", "", "0px", $this->Ini->path_botoes, "", "", "thickbox", "" . $this->Ini->path_link . "gs_grid_reporte_cs_omni/gs_grid_reporte_cs_omni_config_pdf.php?nm_opc=pdf_det&nm_target=0&nm_cor=cor&papel=8&orientacao=1&largura=1200&conf_larg=S&conf_fonte=10&language=es&conf_socor=N&sc_ver_93=" . s . "&password=n&pdf_zip=N&KeepThis=false&TB_iframe=true&modal=true", "", "only_text", "text_right", "", "", "", "", "", "", "");
         $nm_saida->saida("           $Cod_Btn \r\n");
       }
       if ($this->nmgp_botoes['det_print'] == "on")
       {
         $Cod_Btn = nmButtonOutput($this->arr_buttons, "bprint", "", "", "Dprint_top", "", "", "", "absmiddle", "", "0px", $this->Ini->path_botoes, "", "", "thickbox", "" . $this->Ini->path_link . "gs_grid_reporte_cs_omni/gs_grid_reporte_cs_omni_config_print.php?nm_opc=detalhe&nm_cor=CO&password=n&language=es&KeepThis=true&TB_iframe=true&modal=true", "", "only_text", "text_right", "", "", "", "", "", "", "");
         $nm_saida->saida("           $Cod_Btn \r\n");
       }
       $Cod_Btn = nmButtonOutput($this->arr_buttons, "bvoltar", "document.F3.submit();", "document.F3.submit();", "sc_b_sai_top", "", "", "", "absmiddle", "", "0px", $this->Ini->path_botoes, "", "", "", "", "", "only_text", "text_right", "", "", "", "", "", "", "");
       $nm_saida->saida("           $Cod_Btn \r\n");
       $nm_saida->saida("         </td> \r\n");
       $nm_saida->saida("          <td class=\"scGridToolbarPadding\" nowrap valign=\"middle\" align=\"right\" width=\"33%\"> \r\n");
       $nm_saida->saida("     </td>\r\n");
       $nm_saida->saida("    </tr></table>\r\n");
       $nm_saida->saida("   </td></tr>\r\n");
   } 
   }
   function nmgp_barra_det_top_mobile()
   {
      global $nm_saida;
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['det_print'] != "print" && !$_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['pdf_det']) 
   { 
       $nm_saida->saida("   <tr><td class=\"scGridTabelaTd\">\r\n");
       $nm_saida->saida("    <table class=\"scGridToolbar\" style=\"padding: 0px; border-spacing: 0px; border-width: 0px; vertical-align: top;\" valign=\"top\" width=\"100%\"><tr>\r\n");
       $nm_saida->saida("     <td class=\"scGridToolbarPadding\" nowrap valign=\"middle\" align=\"left\" width=\"33%\">\r\n");
       if ($this->nmgp_botoes['det_pdf'] == "on")
       {
         $Cod_Btn = nmButtonOutput($this->arr_buttons, "bpdf", "", "", "Dpdf_top", "", "", "", "absmiddle", "", "0px", $this->Ini->path_botoes, "", "", "thickbox", "" . $this->Ini->path_link . "gs_grid_reporte_cs_omni/gs_grid_reporte_cs_omni_config_pdf.php?nm_opc=pdf_det&nm_target=0&nm_cor=cor&papel=8&orientacao=1&largura=1200&conf_larg=S&conf_fonte=10&language=es&conf_socor=N&sc_ver_93=" . s . "&password=n&pdf_zip=N&KeepThis=false&TB_iframe=true&modal=true", "", "only_text", "text_right", "", "", "", "", "", "", "");
         $nm_saida->saida("           $Cod_Btn \r\n");
       }
       if ($this->nmgp_botoes['det_print'] == "on")
       {
         $Cod_Btn = nmButtonOutput($this->arr_buttons, "bprint", "", "", "Dprint_top", "", "", "", "absmiddle", "", "0px", $this->Ini->path_botoes, "", "", "thickbox", "" . $this->Ini->path_link . "gs_grid_reporte_cs_omni/gs_grid_reporte_cs_omni_config_print.php?nm_opc=detalhe&nm_cor=CO&password=n&language=es&KeepThis=true&TB_iframe=true&modal=true", "", "only_text", "text_right", "", "", "", "", "", "", "");
         $nm_saida->saida("           $Cod_Btn \r\n");
       }
       $Cod_Btn = nmButtonOutput($this->arr_buttons, "bvoltar", "document.F3.submit();", "document.F3.submit();", "sc_b_sai_top", "", "", "", "absmiddle", "", "0px", $this->Ini->path_botoes, "", "", "", "", "", "only_text", "text_right", "", "", "", "", "", "", "");
       $nm_saida->saida("           $Cod_Btn \r\n");
       $nm_saida->saida("     </td>\r\n");
       $nm_saida->saida("    </tr></table>\r\n");
       $nm_saida->saida("   </td></tr>\r\n");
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
function HABITOS($in_consulta, $in_control)
{
$_SESSION['scriptcase']['gs_grid_reporte_cs_omni']['contr_erro'] = 'on';
  
$i=0;
$habitos = array();
 
      $nm_select = "SELECT  dejar_fumar, obs_dejarfumar, habitos_saludables, obs_habitos, fortaleci_muscular, obs_fortaleci, control_peso, obs_controlpeso, acti_fisica, obs_acti, hacer_deporte, obs_deporte, dejar_alcohol, obs_alcohol,dieta, obs_dieta FROM gs_concepto_laboral WHERE consulta = $in_consulta AND control = $in_control"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_rec_habitos = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 $SCrx->fields[0] = str_replace(',', '.', $SCrx->fields[0]);
                 $SCrx->fields[2] = str_replace(',', '.', $SCrx->fields[2]);
                 $SCrx->fields[4] = str_replace(',', '.', $SCrx->fields[4]);
                 $SCrx->fields[6] = str_replace(',', '.', $SCrx->fields[6]);
                 $SCrx->fields[8] = str_replace(',', '.', $SCrx->fields[8]);
                 $SCrx->fields[10] = str_replace(',', '.', $SCrx->fields[10]);
                 $SCrx->fields[12] = str_replace(',', '.', $SCrx->fields[12]);
                 $SCrx->fields[14] = str_replace(',', '.', $SCrx->fields[14]);
                 $SCrx->fields[0] = (strpos(strtolower($SCrx->fields[0]), "e")) ? (float)$SCrx->fields[0] : $SCrx->fields[0];
                 $SCrx->fields[0] = (string)$SCrx->fields[0];
                 $SCrx->fields[2] = (strpos(strtolower($SCrx->fields[2]), "e")) ? (float)$SCrx->fields[2] : $SCrx->fields[2];
                 $SCrx->fields[2] = (string)$SCrx->fields[2];
                 $SCrx->fields[4] = (strpos(strtolower($SCrx->fields[4]), "e")) ? (float)$SCrx->fields[4] : $SCrx->fields[4];
                 $SCrx->fields[4] = (string)$SCrx->fields[4];
                 $SCrx->fields[6] = (strpos(strtolower($SCrx->fields[6]), "e")) ? (float)$SCrx->fields[6] : $SCrx->fields[6];
                 $SCrx->fields[6] = (string)$SCrx->fields[6];
                 $SCrx->fields[8] = (strpos(strtolower($SCrx->fields[8]), "e")) ? (float)$SCrx->fields[8] : $SCrx->fields[8];
                 $SCrx->fields[8] = (string)$SCrx->fields[8];
                 $SCrx->fields[10] = (strpos(strtolower($SCrx->fields[10]), "e")) ? (float)$SCrx->fields[10] : $SCrx->fields[10];
                 $SCrx->fields[10] = (string)$SCrx->fields[10];
                 $SCrx->fields[12] = (strpos(strtolower($SCrx->fields[12]), "e")) ? (float)$SCrx->fields[12] : $SCrx->fields[12];
                 $SCrx->fields[12] = (string)$SCrx->fields[12];
                 $SCrx->fields[14] = (strpos(strtolower($SCrx->fields[14]), "e")) ? (float)$SCrx->fields[14] : $SCrx->fields[14];
                 $SCrx->fields[14] = (string)$SCrx->fields[14];
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_rec_habitos[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_rec_habitos = false;
          $this->ds_rec_habitos_erro = $this->Db->ErrorMsg();
      } 
;
if(!empty($this->ds_rec_habitos[0][0]) and $this->ds_rec_habitos[0][0] == 1)
	{
	$habitos[$i] = "Dejar de fumar";
	$i=$i + 1;
	}

if(!empty($this->ds_rec_habitos[0][2]) and $this->ds_rec_habitos[0][2] == 1)
	{
	$habitos[$i] =  "Habitos saludables";
	$i=$i + 1;
	}

if(!empty($this->ds_rec_habitos[0][4]) and $this->ds_rec_habitos[0][4] == 1)
	{
	$habitos[$i] = "Fortelecimiento muscular";
	$i=$i + 1;
	}

if(!empty($this->ds_rec_habitos[0][6]) and $this->ds_rec_habitos[0][6] == 1)
	{
	$habitos[$i] = "Control de peso";
	$i=$i + 1;
	}

if(!empty($this->ds_rec_habitos[0][8]) and $this->ds_rec_habitos[0][8] == 1)
	{
	$habitos[$i] =  "Actividad física aeróbica";
	$i=$i + 1;
	}

if(!empty($this->ds_rec_habitos[0][10]) and $this->ds_rec_habitos[0][10] == 1)
	{
	$habitos[$i] = "Hacer deporte";
	$i=$i + 1;
	}

if(!empty($this->ds_rec_habitos[0][12]) and $this->ds_rec_habitos[0][12] == 1)
	{
	$habitos[$i] = "Dejar o reducir bebidas alcoholicas";
	$i=$i + 1;
	}

if(!empty($this->ds_rec_habitos[0][14]) and $this->ds_rec_habitos[0][14] == 1)
	{
	$habitos[$i] = "Dieta balanceada";
	}

return $habitos;
$_SESSION['scriptcase']['gs_grid_reporte_cs_omni']['contr_erro'] = 'off';
}
function RIESGOS($str_valores)
{
$_SESSION['scriptcase']['gs_grid_reporte_cs_omni']['contr_erro'] = 'on';
  
$arr_valores = explode(";",$str_valores);
$row = 0;
$str_rows = "";
foreach($arr_valores as $valor)
{
	$row = $row+1;
	 
      $nm_select = "SELECT riesgo FROM gs_list_riesgos WHERE id_lista_riesgos = '$valor'"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_texto = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_texto[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_texto = false;
          $this->ds_texto_erro = $this->Db->ErrorMsg();
      } 
;
	if(!empty($this->ds_texto ))
		$str_texto = $this->ds_texto[0][0];
	else
		$str_texto ="";
	if($row == 1)
	{
		$str_rows = $str_texto;
	}
	else
	{
		$str_rows = $str_rows."</br>".$str_texto;
	}
}
return $str_rows;
$_SESSION['scriptcase']['gs_grid_reporte_cs_omni']['contr_erro'] = 'off';
}
}
