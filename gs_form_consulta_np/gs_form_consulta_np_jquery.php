
function scJQGeneralAdd() {
  scLoadScInput('input:text.sc-js-input');
  scLoadScInput('input:password.sc-js-input');
  scLoadScInput('input:checkbox.sc-js-input');
  scLoadScInput('input:radio.sc-js-input');
  scLoadScInput('select.sc-js-input');
  scLoadScInput('textarea.sc-js-input');

} // scJQGeneralAdd

function scFocusField(sField) {
  var $oField = $('#id_sc_field_' + sField);

  if (0 == $oField.length) {
    $oField = $('input[name=' + sField + ']');
  }

  if (0 == $oField.length && document.F1.elements[sField]) {
    $oField = $(document.F1.elements[sField]);
  }

  if ($("#id_ac_" + sField).length > 0) {
    if ($oField.hasClass("select2-hidden-accessible")) {
      if (false == scSetFocusOnField($oField)) {
        setTimeout(function() { scSetFocusOnField($oField); }, 500);
      }
    }
    else {
      if (false == scSetFocusOnField($oField)) {
        if (false == scSetFocusOnField($("#id_ac_" + sField))) {
          setTimeout(function() { scSetFocusOnField($("#id_ac_" + sField)); }, 500);
        }
      }
      else {
        setTimeout(function() { scSetFocusOnField($oField); }, 500);
      }
    }
  }
  else {
    setTimeout(function() { scSetFocusOnField($oField); }, 500);
  }
} // scFocusField

function scSetFocusOnField($oField) {
  if ($oField.length > 0 && $oField[0].offsetHeight > 0 && $oField[0].offsetWidth > 0 && !$oField[0].disabled) {
    $oField[0].focus();
    return true;
  }
  return false;
} // scSetFocusOnField

function scEventControl_init(iSeqRow) {
  scEventControl_data["fecha" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["edad" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["motivo_consulta" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["enf_actual" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["copia_motivo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["origen_enfermedad" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["copia_origen" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["np_inicio_curso" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["np_episodios" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["np_factores" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["fecha_tratamiento" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["tratamiento" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["boton_tratamientos" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["detalle_trata" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["np_personalidad" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["np_filosofia" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["fecha" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["fecha" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["edad" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["edad" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["motivo_consulta" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["motivo_consulta" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["enf_actual" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["enf_actual" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["copia_motivo" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["copia_motivo" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["origen_enfermedad" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["origen_enfermedad" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["copia_origen" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["copia_origen" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["np_inicio_curso" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["np_inicio_curso" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["np_episodios" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["np_episodios" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["np_factores" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["np_factores" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["fecha_tratamiento" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["fecha_tratamiento" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["tratamiento" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tratamiento" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["boton_tratamientos" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["boton_tratamientos" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["detalle_trata" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["detalle_trata" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["np_personalidad" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["np_personalidad" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["np_filosofia" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["np_filosofia" + iSeqRow]["change"]) {
    return true;
  }
  return false;
} // scEventControl_active

function scEventControl_onFocus(oField, iSeq) {
  var fieldId, fieldName;
  fieldId = $(oField).attr("id");
  fieldName = fieldId.substr(12);
  scEventControl_data[fieldName]["blur"] = true;
  if ("plantilla" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("tipo_diagnostico" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("cod_cie10" + iSeq == fieldName) {
    scEventControl_data[fieldName]["change"]   = true;
    scEventControl_data[fieldName]["original"] = $(oField).val();
    scEventControl_data[fieldName]["calculated"] = $(oField).val();
    return;
  }
  if ("enf_cie10" + iSeq == fieldName) {
    scEventControl_data[fieldName]["change"]   = true;
    scEventControl_data[fieldName]["original"] = $(oField).val();
    scEventControl_data[fieldName]["calculated"] = $(oField).val();
    return;
  }
  if ("peso" + iSeq == fieldName) {
    scEventControl_data[fieldName]["change"]   = true;
    scEventControl_data[fieldName]["original"] = $(oField).val();
    scEventControl_data[fieldName]["calculated"] = $(oField).val();
    return;
  }
  if ("talla" + iSeq == fieldName) {
    scEventControl_data[fieldName]["change"]   = true;
    scEventControl_data[fieldName]["original"] = $(oField).val();
    scEventControl_data[fieldName]["calculated"] = $(oField).val();
    return;
  }
  scEventControl_data[fieldName]["change"] = false;
} // scEventControl_onFocus

function scEventControl_onBlur(sFieldName) {
  scEventControl_data[sFieldName]["blur"] = false;
  if (scEventControl_data[sFieldName]["change"]) {
        if (scEventControl_data[sFieldName]["original"] == $("#id_sc_field_" + sFieldName).val() || scEventControl_data[sFieldName]["calculated"] == $("#id_sc_field_" + sFieldName).val()) {
          scEventControl_data[sFieldName]["change"] = false;
        }
  }
} // scEventControl_onBlur

function scEventControl_onChange(sFieldName) {
  scEventControl_data[sFieldName]["change"] = false;
} // scEventControl_onChange

function scEventControl_onAutocomp(sFieldName) {
  scEventControl_data[sFieldName]["autocomp"] = false;
} // scEventControl_onChange

var scEventControl_data = {};

function scJQEventsAdd(iSeqRow) {
  $('#id_sc_field_id_consulta' + iSeqRow).bind('change', function() { sc_gs_form_consulta_np_id_consulta_onchange(this, iSeqRow) });
  $('#id_sc_field_cita' + iSeqRow).bind('change', function() { sc_gs_form_consulta_np_cita_onchange(this, iSeqRow) });
  $('#id_sc_field_consulta' + iSeqRow).bind('change', function() { sc_gs_form_consulta_np_consulta_onchange(this, iSeqRow) });
  $('#id_sc_field_control' + iSeqRow).bind('change', function() { sc_gs_form_consulta_np_control_onchange(this, iSeqRow) });
  $('#id_sc_field_fecha' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_np_fecha_onblur(this, iSeqRow) })
                                   .bind('change', function() { sc_gs_form_consulta_np_fecha_onchange(this, iSeqRow) })
                                   .bind('focus', function() { sc_gs_form_consulta_np_fecha_onfocus(this, iSeqRow) });
  $('#id_sc_field_fecha_hora' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_np_fecha_hora_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_gs_form_consulta_np_fecha_hora_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_gs_form_consulta_np_fecha_hora_onfocus(this, iSeqRow) });
  $('#id_sc_field_departamento' + iSeqRow).bind('change', function() { sc_gs_form_consulta_np_departamento_onchange(this, iSeqRow) });
  $('#id_sc_field_ciudad' + iSeqRow).bind('change', function() { sc_gs_form_consulta_np_ciudad_onchange(this, iSeqRow) });
  $('#id_sc_field_nombre_ac' + iSeqRow).bind('change', function() { sc_gs_form_consulta_np_nombre_ac_onchange(this, iSeqRow) });
  $('#id_sc_field_parentesco_ac' + iSeqRow).bind('change', function() { sc_gs_form_consulta_np_parentesco_ac_onchange(this, iSeqRow) });
  $('#id_sc_field_responsable_ac' + iSeqRow).bind('change', function() { sc_gs_form_consulta_np_responsable_ac_onchange(this, iSeqRow) });
  $('#id_sc_field_telefono_ac' + iSeqRow).bind('change', function() { sc_gs_form_consulta_np_telefono_ac_onchange(this, iSeqRow) });
  $('#id_sc_field_codigo_consulta' + iSeqRow).bind('change', function() { sc_gs_form_consulta_np_codigo_consulta_onchange(this, iSeqRow) });
  $('#id_sc_field_finalidad_consulta' + iSeqRow).bind('change', function() { sc_gs_form_consulta_np_finalidad_consulta_onchange(this, iSeqRow) });
  $('#id_sc_field_causa_externa' + iSeqRow).bind('change', function() { sc_gs_form_consulta_np_causa_externa_onchange(this, iSeqRow) });
  $('#id_sc_field_edad' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_np_edad_onblur(this, iSeqRow) })
                                  .bind('change', function() { sc_gs_form_consulta_np_edad_onchange(this, iSeqRow) })
                                  .bind('focus', function() { sc_gs_form_consulta_np_edad_onfocus(this, iSeqRow) });
  $('#id_sc_field_motivo_consulta' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_np_motivo_consulta_onblur(this, iSeqRow) })
                                             .bind('change', function() { sc_gs_form_consulta_np_motivo_consulta_onchange(this, iSeqRow) })
                                             .bind('focus', function() { sc_gs_form_consulta_np_motivo_consulta_onfocus(this, iSeqRow) });
  $('#id_sc_field_enf_actual' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_np_enf_actual_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_gs_form_consulta_np_enf_actual_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_gs_form_consulta_np_enf_actual_onfocus(this, iSeqRow) });
  $('#id_sc_field_origen_enfermedad' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_np_origen_enfermedad_onblur(this, iSeqRow) })
                                               .bind('change', function() { sc_gs_form_consulta_np_origen_enfermedad_onchange(this, iSeqRow) })
                                               .bind('focus', function() { sc_gs_form_consulta_np_origen_enfermedad_onfocus(this, iSeqRow) });
  $('#id_sc_field_lab_tipo_consulta' + iSeqRow).bind('change', function() { sc_gs_form_consulta_np_lab_tipo_consulta_onchange(this, iSeqRow) });
  $('#id_sc_field_lab_aptitud_especifica' + iSeqRow).bind('change', function() { sc_gs_form_consulta_np_lab_aptitud_especifica_onchange(this, iSeqRow) });
  $('#id_sc_field_lab_empresa' + iSeqRow).bind('change', function() { sc_gs_form_consulta_np_lab_empresa_onchange(this, iSeqRow) });
  $('#id_sc_field_lab_cargo' + iSeqRow).bind('change', function() { sc_gs_form_consulta_np_lab_cargo_onchange(this, iSeqRow) });
  $('#id_sc_field_lab_paraclinicos' + iSeqRow).bind('change', function() { sc_gs_form_consulta_np_lab_paraclinicos_onchange(this, iSeqRow) });
  $('#id_sc_field_temperatura' + iSeqRow).bind('change', function() { sc_gs_form_consulta_np_temperatura_onchange(this, iSeqRow) });
  $('#id_sc_field_presion_sistolica' + iSeqRow).bind('change', function() { sc_gs_form_consulta_np_presion_sistolica_onchange(this, iSeqRow) });
  $('#id_sc_field_presion_diastolica' + iSeqRow).bind('change', function() { sc_gs_form_consulta_np_presion_diastolica_onchange(this, iSeqRow) });
  $('#id_sc_field_saturometria' + iSeqRow).bind('change', function() { sc_gs_form_consulta_np_saturometria_onchange(this, iSeqRow) });
  $('#id_sc_field_frec_respiratoria' + iSeqRow).bind('change', function() { sc_gs_form_consulta_np_frec_respiratoria_onchange(this, iSeqRow) });
  $('#id_sc_field_frec_cardiaca' + iSeqRow).bind('change', function() { sc_gs_form_consulta_np_frec_cardiaca_onchange(this, iSeqRow) });
  $('#id_sc_field_talla' + iSeqRow).bind('change', function() { sc_gs_form_consulta_np_talla_onchange(this, iSeqRow) });
  $('#id_sc_field_peso' + iSeqRow).bind('change', function() { sc_gs_form_consulta_np_peso_onchange(this, iSeqRow) });
  $('#id_sc_field_imc' + iSeqRow).bind('change', function() { sc_gs_form_consulta_np_imc_onchange(this, iSeqRow) });
  $('#id_sc_field_hallazgos' + iSeqRow).bind('change', function() { sc_gs_form_consulta_np_hallazgos_onchange(this, iSeqRow) });
  $('#id_sc_field_sist_osteo' + iSeqRow).bind('change', function() { sc_gs_form_consulta_np_sist_osteo_onchange(this, iSeqRow) });
  $('#id_sc_field_sist_neuro' + iSeqRow).bind('change', function() { sc_gs_form_consulta_np_sist_neuro_onchange(this, iSeqRow) });
  $('#id_sc_field_sist_respiratorio' + iSeqRow).bind('change', function() { sc_gs_form_consulta_np_sist_respiratorio_onchange(this, iSeqRow) });
  $('#id_sc_field_sist_gastro' + iSeqRow).bind('change', function() { sc_gs_form_consulta_np_sist_gastro_onchange(this, iSeqRow) });
  $('#id_sc_field_sist_cardio' + iSeqRow).bind('change', function() { sc_gs_form_consulta_np_sist_cardio_onchange(this, iSeqRow) });
  $('#id_sc_field_sist_endo' + iSeqRow).bind('change', function() { sc_gs_form_consulta_np_sist_endo_onchange(this, iSeqRow) });
  $('#id_sc_field_sist_hema' + iSeqRow).bind('change', function() { sc_gs_form_consulta_np_sist_hema_onchange(this, iSeqRow) });
  $('#id_sc_field_sist_renal' + iSeqRow).bind('change', function() { sc_gs_form_consulta_np_sist_renal_onchange(this, iSeqRow) });
  $('#id_sc_field_sist_otros' + iSeqRow).bind('change', function() { sc_gs_form_consulta_np_sist_otros_onchange(this, iSeqRow) });
  $('#id_sc_field_analisis' + iSeqRow).bind('change', function() { sc_gs_form_consulta_np_analisis_onchange(this, iSeqRow) });
  $('#id_sc_field_recomendaciones' + iSeqRow).bind('change', function() { sc_gs_form_consulta_np_recomendaciones_onchange(this, iSeqRow) });
  $('#id_sc_field_dias_incapacidad' + iSeqRow).bind('change', function() { sc_gs_form_consulta_np_dias_incapacidad_onchange(this, iSeqRow) });
  $('#id_sc_field_fecha_incap' + iSeqRow).bind('change', function() { sc_gs_form_consulta_np_fecha_incap_onchange(this, iSeqRow) });
  $('#id_sc_field_telemedicina' + iSeqRow).bind('change', function() { sc_gs_form_consulta_np_telemedicina_onchange(this, iSeqRow) });
  $('#id_sc_field_estado' + iSeqRow).bind('change', function() { sc_gs_form_consulta_np_estado_onchange(this, iSeqRow) });
  $('#id_sc_field_id_portafolio' + iSeqRow).bind('change', function() { sc_gs_form_consulta_np_id_portafolio_onchange(this, iSeqRow) });
  $('#id_sc_field_convenio' + iSeqRow).bind('change', function() { sc_gs_form_consulta_np_convenio_onchange(this, iSeqRow) });
  $('#id_sc_field_remision' + iSeqRow).bind('change', function() { sc_gs_form_consulta_np_remision_onchange(this, iSeqRow) });
  $('#id_sc_field_np_inicio_curso' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_np_np_inicio_curso_onblur(this, iSeqRow) })
                                             .bind('change', function() { sc_gs_form_consulta_np_np_inicio_curso_onchange(this, iSeqRow) })
                                             .bind('focus', function() { sc_gs_form_consulta_np_np_inicio_curso_onfocus(this, iSeqRow) });
  $('#id_sc_field_np_episodios' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_np_np_episodios_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_gs_form_consulta_np_np_episodios_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_gs_form_consulta_np_np_episodios_onfocus(this, iSeqRow) });
  $('#id_sc_field_np_factores' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_np_np_factores_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_gs_form_consulta_np_np_factores_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_gs_form_consulta_np_np_factores_onfocus(this, iSeqRow) });
  $('#id_sc_field_np_personalidad' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_np_np_personalidad_onblur(this, iSeqRow) })
                                             .bind('change', function() { sc_gs_form_consulta_np_np_personalidad_onchange(this, iSeqRow) })
                                             .bind('focus', function() { sc_gs_form_consulta_np_np_personalidad_onfocus(this, iSeqRow) });
  $('#id_sc_field_np_filosofia' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_np_np_filosofia_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_gs_form_consulta_np_np_filosofia_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_gs_form_consulta_np_np_filosofia_onfocus(this, iSeqRow) });
  $('#id_sc_field_bot_terapps' + iSeqRow).bind('change', function() { sc_gs_form_consulta_np_bot_terapps_onchange(this, iSeqRow) });
  $('#id_sc_field_boton' + iSeqRow).bind('change', function() { sc_gs_form_consulta_np_boton_onchange(this, iSeqRow) });
  $('#id_sc_field_cod_cie10' + iSeqRow).bind('change', function() { sc_gs_form_consulta_np_cod_cie10_onchange(this, iSeqRow) });
  $('#id_sc_field_comentarios' + iSeqRow).bind('change', function() { sc_gs_form_consulta_np_comentarios_onchange(this, iSeqRow) });
  $('#id_sc_field_copia_diagnostico' + iSeqRow).bind('change', function() { sc_gs_form_consulta_np_copia_diagnostico_onchange(this, iSeqRow) });
  $('#id_sc_field_copia_motivo' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_np_copia_motivo_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_gs_form_consulta_np_copia_motivo_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_gs_form_consulta_np_copia_motivo_onfocus(this, iSeqRow) });
  $('#id_sc_field_copia_origen' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_np_copia_origen_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_gs_form_consulta_np_copia_origen_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_gs_form_consulta_np_copia_origen_onfocus(this, iSeqRow) });
  $('#id_sc_field_enf_cie10' + iSeqRow).bind('change', function() { sc_gs_form_consulta_np_enf_cie10_onchange(this, iSeqRow) });
  $('#id_sc_field_plantilla' + iSeqRow).bind('change', function() { sc_gs_form_consulta_np_plantilla_onchange(this, iSeqRow) });
  $('#id_sc_field_tipo_diagnostico' + iSeqRow).bind('change', function() { sc_gs_form_consulta_np_tipo_diagnostico_onchange(this, iSeqRow) });
  $('#id_sc_field_fecha_tratamiento' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_np_fecha_tratamiento_onblur(this, iSeqRow) })
                                               .bind('change', function() { sc_gs_form_consulta_np_fecha_tratamiento_onchange(this, iSeqRow) })
                                               .bind('focus', function() { sc_gs_form_consulta_np_fecha_tratamiento_onfocus(this, iSeqRow) });
  $('#id_sc_field_tratamiento' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_np_tratamiento_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_gs_form_consulta_np_tratamiento_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_gs_form_consulta_np_tratamiento_onfocus(this, iSeqRow) });
  $('#id_sc_field_boton_tratamientos' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_np_boton_tratamientos_onblur(this, iSeqRow) })
                                                .bind('change', function() { sc_gs_form_consulta_np_boton_tratamientos_onchange(this, iSeqRow) })
                                                .bind('focus', function() { sc_gs_form_consulta_np_boton_tratamientos_onfocus(this, iSeqRow) });
  $('#id_sc_field_detalle_trata' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_np_detalle_trata_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_gs_form_consulta_np_detalle_trata_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_gs_form_consulta_np_detalle_trata_onfocus(this, iSeqRow) });
  $('.sc-ui-checkbox-copia_motivo' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-radio-origen_enfermedad' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-checkbox-copia_origen' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-checkbox-copia_diagnostico' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
} // scJQEventsAdd

function sc_gs_form_consulta_np_id_consulta_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_np_cita_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_np_consulta_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_np_control_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_np_fecha_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_np_validate_fecha();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_np_fecha_hora_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_np_validate_fecha();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_np_fecha_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_np_fecha_hora_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_np_fecha_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_np_fecha_hora_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_np_departamento_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_np_ciudad_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_np_nombre_ac_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_np_parentesco_ac_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_np_responsable_ac_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_np_telefono_ac_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_np_codigo_consulta_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_np_finalidad_consulta_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_np_causa_externa_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_np_edad_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_np_validate_edad();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_np_edad_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_np_edad_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_np_motivo_consulta_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_np_validate_motivo_consulta();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_np_motivo_consulta_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_np_motivo_consulta_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_np_enf_actual_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_np_validate_enf_actual();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_np_enf_actual_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_np_enf_actual_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_np_origen_enfermedad_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_np_validate_origen_enfermedad();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_np_origen_enfermedad_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_np_origen_enfermedad_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_np_lab_tipo_consulta_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_np_lab_aptitud_especifica_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_np_lab_empresa_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_np_lab_cargo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_np_lab_paraclinicos_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_np_temperatura_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_np_presion_sistolica_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_np_presion_diastolica_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_np_saturometria_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_np_frec_respiratoria_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_np_frec_cardiaca_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_np_talla_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_np_peso_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_np_imc_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_np_hallazgos_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_np_sist_osteo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_np_sist_neuro_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_np_sist_respiratorio_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_np_sist_gastro_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_np_sist_cardio_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_np_sist_endo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_np_sist_hema_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_np_sist_renal_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_np_sist_otros_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_np_analisis_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_np_recomendaciones_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_np_dias_incapacidad_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_np_fecha_incap_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_np_telemedicina_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_np_estado_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_np_id_portafolio_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_np_convenio_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_np_remision_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_np_np_inicio_curso_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_np_validate_np_inicio_curso();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_np_np_inicio_curso_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_np_np_inicio_curso_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_np_np_episodios_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_np_validate_np_episodios();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_np_np_episodios_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_np_np_episodios_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_np_np_factores_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_np_validate_np_factores();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_np_np_factores_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_np_np_factores_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_np_np_personalidad_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_np_validate_np_personalidad();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_np_np_personalidad_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_np_np_personalidad_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_np_np_filosofia_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_np_validate_np_filosofia();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_np_np_filosofia_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_np_np_filosofia_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_np_bot_terapps_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_np_boton_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_np_cod_cie10_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_np_comentarios_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_np_copia_diagnostico_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_np_copia_motivo_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_np_validate_copia_motivo();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_np_copia_motivo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_np_copia_motivo_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_np_copia_origen_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_np_validate_copia_origen();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_np_copia_origen_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_np_copia_origen_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_np_enf_cie10_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_np_plantilla_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_np_tipo_diagnostico_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_np_fecha_tratamiento_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_np_validate_fecha_tratamiento();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_np_fecha_tratamiento_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_np_fecha_tratamiento_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_np_tratamiento_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_np_validate_tratamiento();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_np_tratamiento_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_np_tratamiento_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_np_boton_tratamientos_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_np_validate_boton_tratamientos();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_np_boton_tratamientos_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_np_boton_tratamientos_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_np_detalle_trata_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_np_validate_detalle_trata();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_np_detalle_trata_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_np_detalle_trata_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function displayChange_block(block, status) {
	if ("0" == block) {
		displayChange_block_0(status);
	}
	if ("1" == block) {
		displayChange_block_1(status);
	}
	if ("2" == block) {
		displayChange_block_2(status);
	}
	if ("3" == block) {
		displayChange_block_3(status);
	}
	if ("4" == block) {
		displayChange_block_4(status);
	}
	if ("5" == block) {
		displayChange_block_5(status);
	}
	if ("6" == block) {
		displayChange_block_6(status);
	}
	if ("7" == block) {
		displayChange_block_7(status);
	}
}

function displayChange_block_0(status) {
	displayChange_field("fecha", "", status);
	displayChange_field("edad", "", status);
	displayChange_field("motivo_consulta", "", status);
	displayChange_field("enf_actual", "", status);
}

function displayChange_block_1(status) {
	displayChange_field("copia_motivo", "", status);
}

function displayChange_block_2(status) {
	displayChange_field("origen_enfermedad", "", status);
}

function displayChange_block_3(status) {
	displayChange_field("copia_origen", "", status);
}

function displayChange_block_4(status) {
	displayChange_field("np_inicio_curso", "", status);
	displayChange_field("np_episodios", "", status);
	displayChange_field("np_factores", "", status);
}

function displayChange_block_5(status) {
	displayChange_field("fecha_tratamiento", "", status);
	displayChange_field("tratamiento", "", status);
	displayChange_field("boton_tratamientos", "", status);
}

function displayChange_block_6(status) {
	displayChange_field("detalle_trata", "", status);
}

function displayChange_block_7(status) {
	displayChange_field("np_personalidad", "", status);
	displayChange_field("np_filosofia", "", status);
}

function displayChange_row(row, status) {
	displayChange_field_fecha(row, status);
	displayChange_field_edad(row, status);
	displayChange_field_motivo_consulta(row, status);
	displayChange_field_enf_actual(row, status);
	displayChange_field_copia_motivo(row, status);
	displayChange_field_origen_enfermedad(row, status);
	displayChange_field_copia_origen(row, status);
	displayChange_field_np_inicio_curso(row, status);
	displayChange_field_np_episodios(row, status);
	displayChange_field_np_factores(row, status);
	displayChange_field_fecha_tratamiento(row, status);
	displayChange_field_tratamiento(row, status);
	displayChange_field_boton_tratamientos(row, status);
	displayChange_field_detalle_trata(row, status);
	displayChange_field_np_personalidad(row, status);
	displayChange_field_np_filosofia(row, status);
}

function displayChange_field(field, row, status) {
	if ("fecha" == field) {
		displayChange_field_fecha(row, status);
	}
	if ("edad" == field) {
		displayChange_field_edad(row, status);
	}
	if ("motivo_consulta" == field) {
		displayChange_field_motivo_consulta(row, status);
	}
	if ("enf_actual" == field) {
		displayChange_field_enf_actual(row, status);
	}
	if ("copia_motivo" == field) {
		displayChange_field_copia_motivo(row, status);
	}
	if ("origen_enfermedad" == field) {
		displayChange_field_origen_enfermedad(row, status);
	}
	if ("copia_origen" == field) {
		displayChange_field_copia_origen(row, status);
	}
	if ("np_inicio_curso" == field) {
		displayChange_field_np_inicio_curso(row, status);
	}
	if ("np_episodios" == field) {
		displayChange_field_np_episodios(row, status);
	}
	if ("np_factores" == field) {
		displayChange_field_np_factores(row, status);
	}
	if ("fecha_tratamiento" == field) {
		displayChange_field_fecha_tratamiento(row, status);
	}
	if ("tratamiento" == field) {
		displayChange_field_tratamiento(row, status);
	}
	if ("boton_tratamientos" == field) {
		displayChange_field_boton_tratamientos(row, status);
	}
	if ("detalle_trata" == field) {
		displayChange_field_detalle_trata(row, status);
	}
	if ("np_personalidad" == field) {
		displayChange_field_np_personalidad(row, status);
	}
	if ("np_filosofia" == field) {
		displayChange_field_np_filosofia(row, status);
	}
}

function displayChange_field_fecha(row, status) {
}

function displayChange_field_edad(row, status) {
}

function displayChange_field_motivo_consulta(row, status) {
}

function displayChange_field_enf_actual(row, status) {
}

function displayChange_field_copia_motivo(row, status) {
}

function displayChange_field_origen_enfermedad(row, status) {
}

function displayChange_field_copia_origen(row, status) {
}

function displayChange_field_np_inicio_curso(row, status) {
}

function displayChange_field_np_episodios(row, status) {
}

function displayChange_field_np_factores(row, status) {
}

function displayChange_field_fecha_tratamiento(row, status) {
}

function displayChange_field_tratamiento(row, status) {
}

function displayChange_field_boton_tratamientos(row, status) {
}

function displayChange_field_detalle_trata(row, status) {
	if ("on" == status && typeof $("#nmsc_iframe_liga_gs_form_np_tratamientos")[0].contentWindow.scRecreateSelect2 === "function") {
		$("#nmsc_iframe_liga_gs_form_np_tratamientos")[0].contentWindow.scRecreateSelect2();
	}
}

function displayChange_field_np_personalidad(row, status) {
}

function displayChange_field_np_filosofia(row, status) {
}

function scRecreateSelect2() {
}
function scResetPagesDisplay() {
	$(".sc-form-page").show();
}

function scHidePage(pageNo) {
	$("#id_gs_form_consulta_np_form" + pageNo).hide();
}

function scCheckNoPageSelected() {
	if (!$(".sc-form-page").filter(".scTabActive").filter(":visible").length) {
		var inactiveTabs = $(".sc-form-page").filter(".scTabInactive").filter(":visible");
		if (inactiveTabs.length) {
			var tabNo = $(inactiveTabs[0]).attr("id").substr(27);
		}
	}
}
var sc_jq_calendar_value = {};

function scJQCalendarAdd(iSeqRow) {
  $("#id_sc_field_fecha" + iSeqRow).datepicker({
    beforeShow: function(input, inst) {
      var $oField = $(this),
          aParts  = $oField.val().split(" "),
          sTime   = "";
      sc_jq_calendar_value["#id_sc_field_fecha" + iSeqRow] = $oField.val();
      if (2 == aParts.length) {
        sTime = " " + aParts[1];
      }
      if ('' == sTime || ' ' == sTime) {
        sTime = ' <?php echo $this->jqueryCalendarTimeStart($this->field_config['fecha']['date_format']); ?>';
      }
      $oField.datepicker("option", "dateFormat", "<?php echo $this->jqueryCalendarDtFormat("" . str_replace(array('/', 'aaaa', 'hh', 'ii', 'ss', ':', ';', $_SESSION['scriptcase']['reg_conf']['date_sep'], $_SESSION['scriptcase']['reg_conf']['time_sep']), array('', 'yyyy', '','','', '', '', '', ''), $this->field_config['fecha']['date_format']) . "", "" . $_SESSION['scriptcase']['reg_conf']['date_sep'] . ""); ?>" + sTime);
    },
    onClose: function(dateText, inst) {
      do_ajax_gs_form_consulta_np_validate_fecha(iSeqRow);
    },
    showWeek: true,
    numberOfMonths: 1,
    changeMonth: true,
    changeYear: true,
    yearRange: 'c-5:c+5',
    dayNames: ["<?php        echo html_entity_decode($this->Ini->Nm_lang['lang_days_sund'], ENT_COMPAT, $_SESSION['scriptcase']['charset']);        ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_days_mond'], ENT_COMPAT, $_SESSION['scriptcase']['charset']);        ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_days_tued'], ENT_COMPAT, $_SESSION['scriptcase']['charset']);        ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_days_wend'], ENT_COMPAT, $_SESSION['scriptcase']['charset']);        ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_days_thud'], ENT_COMPAT, $_SESSION['scriptcase']['charset']);        ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_days_frid'], ENT_COMPAT, $_SESSION['scriptcase']['charset']);        ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_days_satd'], ENT_COMPAT, $_SESSION['scriptcase']['charset']);        ?>"],
    dayNamesMin: ["<?php     echo html_entity_decode($this->Ini->Nm_lang['lang_substr_days_sund'], ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_substr_days_mond'], ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_substr_days_tued'], ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_substr_days_wend'], ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_substr_days_thud'], ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_substr_days_frid'], ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_substr_days_satd'], ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>"],
    monthNames: ["<?php      echo html_entity_decode($this->Ini->Nm_lang["lang_mnth_janu"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);      ?>","<?php echo html_entity_decode($this->Ini->Nm_lang["lang_mnth_febr"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);      ?>","<?php echo html_entity_decode($this->Ini->Nm_lang["lang_mnth_marc"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);      ?>","<?php echo html_entity_decode($this->Ini->Nm_lang["lang_mnth_apri"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);      ?>","<?php echo html_entity_decode($this->Ini->Nm_lang["lang_mnth_mayy"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);      ?>","<?php echo html_entity_decode($this->Ini->Nm_lang["lang_mnth_june"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);      ?>","<?php echo html_entity_decode($this->Ini->Nm_lang["lang_mnth_july"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);      ?>","<?php echo html_entity_decode($this->Ini->Nm_lang["lang_mnth_augu"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);      ?>","<?php echo html_entity_decode($this->Ini->Nm_lang["lang_mnth_sept"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);      ?>","<?php echo html_entity_decode($this->Ini->Nm_lang["lang_mnth_octo"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);      ?>","<?php echo html_entity_decode($this->Ini->Nm_lang["lang_mnth_nove"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);      ?>","<?php echo html_entity_decode($this->Ini->Nm_lang["lang_mnth_dece"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);      ?>"],
    monthNamesShort: ["<?php echo html_entity_decode($this->Ini->Nm_lang['lang_shrt_mnth_janu'], ENT_COMPAT, $_SESSION['scriptcase']['charset']);   ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_shrt_mnth_febr'], ENT_COMPAT, $_SESSION['scriptcase']['charset']);   ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_shrt_mnth_marc'], ENT_COMPAT, $_SESSION['scriptcase']['charset']);   ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_shrt_mnth_apri'], ENT_COMPAT, $_SESSION['scriptcase']['charset']);   ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_shrt_mnth_mayy'], ENT_COMPAT, $_SESSION['scriptcase']['charset']);   ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_shrt_mnth_june'], ENT_COMPAT, $_SESSION['scriptcase']['charset']);   ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_shrt_mnth_july'], ENT_COMPAT, $_SESSION['scriptcase']['charset']);   ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_shrt_mnth_augu'], ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_shrt_mnth_sept'], ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_shrt_mnth_octo'], ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_shrt_mnth_nove'], ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_shrt_mnth_dece'], ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>"],
    weekHeader: "<?php echo html_entity_decode($this->Ini->Nm_lang['lang_shrt_days_sem'], ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>",
    firstDay: <?php echo $this->jqueryCalendarWeekInit("" . $_SESSION['scriptcase']['reg_conf']['date_week_ini'] . ""); ?>,
    dateFormat: "<?php echo $this->jqueryCalendarDtFormat("" . str_replace(array('/', 'aaaa', 'hh', 'ii', 'ss', ':', ';', $_SESSION['scriptcase']['reg_conf']['date_sep'], $_SESSION['scriptcase']['reg_conf']['time_sep']), array('', 'yyyy', '','','', '', '', '', ''), $this->field_config['fecha']['date_format']) . "", "" . $_SESSION['scriptcase']['reg_conf']['date_sep'] . ""); ?>",
    showOtherMonths: true,
    showOn: "button",
<?php
$miniCalendarIcon   = $this->jqueryIconFile('calendar');
$miniCalendarFA     = $this->jqueryFAFile('calendar');
$miniCalendarButton = $this->jqueryButtonText('calendar');
if ('' != $miniCalendarIcon) {
?>
    buttonImage: "<?php echo $miniCalendarIcon; ?>",
    buttonImageOnly: true,
<?php
}
elseif ('' != $miniCalendarFA) {
?>
    buttonText: "<?php echo $miniCalendarFA; ?>",
<?php
}
elseif ('' != $miniCalendarButton[0]) {
?>
    buttonText: "<?php echo $miniCalendarButton[0]; ?>",
<?php
}
?>
    currentText: "<?php  echo html_entity_decode($this->Ini->Nm_lang["lang_per_today"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);       ?>",
    closeText: "<?php  echo html_entity_decode($this->Ini->Nm_lang["lang_btns_mess_clse"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);       ?>",
  });
  $("#id_sc_field_fecha_incap" + iSeqRow).datepicker({
    beforeShow: function(input, inst) {
      var $oField = $(this),
          aParts  = $oField.val().split(" "),
          sTime   = "";
      sc_jq_calendar_value["#id_sc_field_fecha_incap" + iSeqRow] = $oField.val();
    },
    onClose: function(dateText, inst) {
      do_ajax_gs_form_consulta_np_validate_fecha_incap(iSeqRow);
    },
    showWeek: true,
    numberOfMonths: 1,
    changeMonth: true,
    changeYear: true,
    yearRange: 'c-5:c+5',
    dayNames: ["<?php        echo html_entity_decode($this->Ini->Nm_lang['lang_days_sund'], ENT_COMPAT, $_SESSION['scriptcase']['charset']);        ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_days_mond'], ENT_COMPAT, $_SESSION['scriptcase']['charset']);        ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_days_tued'], ENT_COMPAT, $_SESSION['scriptcase']['charset']);        ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_days_wend'], ENT_COMPAT, $_SESSION['scriptcase']['charset']);        ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_days_thud'], ENT_COMPAT, $_SESSION['scriptcase']['charset']);        ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_days_frid'], ENT_COMPAT, $_SESSION['scriptcase']['charset']);        ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_days_satd'], ENT_COMPAT, $_SESSION['scriptcase']['charset']);        ?>"],
    dayNamesMin: ["<?php     echo html_entity_decode($this->Ini->Nm_lang['lang_substr_days_sund'], ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_substr_days_mond'], ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_substr_days_tued'], ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_substr_days_wend'], ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_substr_days_thud'], ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_substr_days_frid'], ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_substr_days_satd'], ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>"],
    monthNames: ["<?php      echo html_entity_decode($this->Ini->Nm_lang["lang_mnth_janu"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);      ?>","<?php echo html_entity_decode($this->Ini->Nm_lang["lang_mnth_febr"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);      ?>","<?php echo html_entity_decode($this->Ini->Nm_lang["lang_mnth_marc"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);      ?>","<?php echo html_entity_decode($this->Ini->Nm_lang["lang_mnth_apri"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);      ?>","<?php echo html_entity_decode($this->Ini->Nm_lang["lang_mnth_mayy"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);      ?>","<?php echo html_entity_decode($this->Ini->Nm_lang["lang_mnth_june"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);      ?>","<?php echo html_entity_decode($this->Ini->Nm_lang["lang_mnth_july"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);      ?>","<?php echo html_entity_decode($this->Ini->Nm_lang["lang_mnth_augu"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);      ?>","<?php echo html_entity_decode($this->Ini->Nm_lang["lang_mnth_sept"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);      ?>","<?php echo html_entity_decode($this->Ini->Nm_lang["lang_mnth_octo"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);      ?>","<?php echo html_entity_decode($this->Ini->Nm_lang["lang_mnth_nove"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);      ?>","<?php echo html_entity_decode($this->Ini->Nm_lang["lang_mnth_dece"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);      ?>"],
    monthNamesShort: ["<?php echo html_entity_decode($this->Ini->Nm_lang['lang_shrt_mnth_janu'], ENT_COMPAT, $_SESSION['scriptcase']['charset']);   ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_shrt_mnth_febr'], ENT_COMPAT, $_SESSION['scriptcase']['charset']);   ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_shrt_mnth_marc'], ENT_COMPAT, $_SESSION['scriptcase']['charset']);   ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_shrt_mnth_apri'], ENT_COMPAT, $_SESSION['scriptcase']['charset']);   ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_shrt_mnth_mayy'], ENT_COMPAT, $_SESSION['scriptcase']['charset']);   ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_shrt_mnth_june'], ENT_COMPAT, $_SESSION['scriptcase']['charset']);   ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_shrt_mnth_july'], ENT_COMPAT, $_SESSION['scriptcase']['charset']);   ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_shrt_mnth_augu'], ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_shrt_mnth_sept'], ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_shrt_mnth_octo'], ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_shrt_mnth_nove'], ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_shrt_mnth_dece'], ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>"],
    weekHeader: "<?php echo html_entity_decode($this->Ini->Nm_lang['lang_shrt_days_sem'], ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>",
    firstDay: <?php echo $this->jqueryCalendarWeekInit("" . $_SESSION['scriptcase']['reg_conf']['date_week_ini'] . ""); ?>,
    dateFormat: "<?php echo $this->jqueryCalendarDtFormat("" . str_replace(array('/', 'aaaa', $_SESSION['scriptcase']['reg_conf']['date_sep']), array('', 'yyyy', ''), $this->field_config['fecha_incap']['date_format']) . "", "" . $_SESSION['scriptcase']['reg_conf']['date_sep'] . ""); ?>",
    showOtherMonths: true,
    showOn: "button",
<?php
$miniCalendarIcon   = $this->jqueryIconFile('calendar');
$miniCalendarFA     = $this->jqueryFAFile('calendar');
$miniCalendarButton = $this->jqueryButtonText('calendar');
if ('' != $miniCalendarIcon) {
?>
    buttonImage: "<?php echo $miniCalendarIcon; ?>",
    buttonImageOnly: true,
<?php
}
elseif ('' != $miniCalendarFA) {
?>
    buttonText: "<?php echo $miniCalendarFA; ?>",
<?php
}
elseif ('' != $miniCalendarButton[0]) {
?>
    buttonText: "<?php echo $miniCalendarButton[0]; ?>",
<?php
}
?>
    currentText: "<?php  echo html_entity_decode($this->Ini->Nm_lang["lang_per_today"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);       ?>",
    closeText: "<?php  echo html_entity_decode($this->Ini->Nm_lang["lang_btns_mess_clse"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);       ?>",
  });
} // scJQCalendarAdd

function scJQUploadAdd(iSeqRow) {
} // scJQUploadAdd

var api_cache_requests = [];
function ajax_check_file(img_name, field  ,t, p, p_cache, iSeqRow, hasRun, img_before){
    setTimeout(function(){
        if(img_name == '') return;
        iSeqRow= iSeqRow !== undefined && iSeqRow !== null ? iSeqRow : '';
        var hasVar = p.indexOf('_@NM@_') > -1 || p_cache.indexOf('_@NM@_') > -1 ? true : false;

        p = p.split('_@NM@_');
        $.each(p, function(i,v){
            try{
                p[i] = $('[name='+v+iSeqRow+']').val();
            }
            catch(err){
                p[i] = v;
            }
        });
        p = p.join('');

        p_cache = p_cache.split('_@NM@_');
        $.each(p_cache, function(i,v){
            try{
                p_cache[i] = $('[name='+v+iSeqRow+']').val();
            }
            catch(err){
                p_cache[i] = v;
            }
        });
        p_cache = p_cache.join('');

        img_before = img_before !== undefined ? img_before : $(t).attr('src');
        var str_key_cache = '<?php echo $this->Ini->sc_page; ?>' + img_name+field+p+p_cache;
        if(api_cache_requests[ str_key_cache ] !== undefined && api_cache_requests[ str_key_cache ] !== null){
            if(api_cache_requests[ str_key_cache ] != false){
                do_ajax_check_file(api_cache_requests[ str_key_cache ], field  ,t, iSeqRow);
            }
            return;
        }
        //scAjaxProcOn();
        $(t).attr('src', '<?php echo $this->Ini->path_icones ?>/scriptcase__NM__ajax_load.gif');
        api_cache_requests[ str_key_cache ] = false;
        var rs =$.ajax({
                    type: "POST",
                    url: 'index.php?script_case_init=<?php echo $this->Ini->sc_page; ?>',
                    async: true,
                    data:'nmgp_opcao=ajax_check_file&AjaxCheckImg=' + encodeURI(img_name) +'&rsargs='+ field + '&p=' + p + '&p_cache=' + p_cache,
                    success: function (rs) {
                        if(rs.indexOf('</span>') != -1){
                            rs = rs.substr(rs.indexOf('</span>') + 7);
                        }
                        if(rs.indexOf('/') != -1 && rs.indexOf('/') != 0){
                            rs = rs.substr(rs.indexOf('/'));
                        }
                        rs = sc_trim(rs);

                        // if(rs == 0 && hasVar && hasRun === undefined){
                        //     delete window.api_cache_requests[ str_key_cache ];
                        //     ajax_check_file(img_name, field  ,t, p, p_cache, iSeqRow, 1, img_before);
                        //     return;
                        // }
                        window.api_cache_requests[ str_key_cache ] = rs;
                        do_ajax_check_file(rs, field  ,t, iSeqRow)
                        if(rs == 0){
                            delete window.api_cache_requests[ str_key_cache ];

                           // $(t).attr('src',img_before);
                            do_ajax_check_file(img_before+'_@@NM@@_' + img_before, field  ,t, iSeqRow)

                        }


                    }
        });
    },100);
}

function do_ajax_check_file(rs, field  ,t, iSeqRow){
    if (rs != 0) {
        rs_split = rs.split('_@@NM@@_');
        rs_orig = rs_split[0];
        rs2 = rs_split[1];
        try{
            if(!$(t).is('img')){

                if($('#id_read_on_'+field+iSeqRow).length > 0 ){
                                    var usa_read_only = false;

                switch(field){

                }
                     if(usa_read_only && $('a',$('#id_read_on_'+field+iSeqRow)).length == 0){
                         $(t).html("<a href=\"javascript:nm_mostra_doc('0', '"+rs2+"', 'gs_form_consulta_np')\">"+$('#id_read_on_'+field+iSeqRow).text()+"</a>");
                     }
                }
                if($('#id_ajax_doc_'+field+iSeqRow+' a').length > 0){
                    var target = $('#id_ajax_doc_'+field+iSeqRow+' a').attr('href').split(',');
                    target[1] = "'"+rs2+"'";
                    $('#id_ajax_doc_'+field+iSeqRow+' a').attr('href', target.join(','));
                }else{
                    var target = $(t).attr('href').split(',');
                     target[1] = "'"+rs2+"'";
                     $(t).attr('href', target.join(','));
                }
            }else{
                $(t).attr('src', rs2);
                $(t).css('display', '');
                if($('#id_ajax_doc_'+field+iSeqRow+' a').length > 0){
                    var target = $('#id_ajax_doc_'+field+iSeqRow+' a').attr('href').split(',');
                    target[1] = "'"+rs2+"'";
                    $(t).attr('href', target.join(','));
                }else{
                     var t_link = $(t).parent('a');
                     var target = $(t_link).attr('href').split(',');
                     target[0] = "javascript:nm_mostra_img('"+rs_orig+"'";
                     $(t_link).attr('href', target.join(','));
                }

            }
            eval("window.var_ajax_img_"+field+iSeqRow+" = '"+rs_orig+"';");

        } catch(err){
                        eval("window.var_ajax_img_"+field+iSeqRow+" = '"+rs_orig+"';");

        }
    }
   /* hasFalseCacheRequest = false;
    $.each(api_cache_requests, function(i,v){
        if(v == false){
            hasFalseCacheRequest = true;
        }
    });
    if(hasFalseCacheRequest == false){
        scAjaxProcOff();
    }*/
}

$(document).ready(function(){
});function scJQSelect2Add(seqRow, specificField) {
} // scJQSelect2Add


function scJQElementsAdd(iLine) {
  scJQEventsAdd(iLine);
  scEventControl_init(iLine);
  scJQCalendarAdd(iLine);
  scJQUploadAdd(iLine);
  scJQSelect2Add(iLine);
} // scJQElementsAdd

function scGetFileExtension(fileName)
{
    fileNameParts = fileName.split(".");

    if (1 === fileNameParts.length || (2 === fileNameParts.length && "" == fileNameParts[0])) {
        return "";
    }

    return fileNameParts.pop().toLowerCase();
}

function scFormatExtensionSizeErrorMsg(errorMsg)
{
    var msgInfo = errorMsg.split("||"), returnMsg = "";

    if ("err_size" == msgInfo[0]) {
        returnMsg = "<?php echo $this->Ini->Nm_lang['lang_errm_file_size'] ?>. <?php echo $this->Ini->Nm_lang['lang_errm_file_size_extension'] ?>".replace("{SC_EXTENSION}", msgInfo[1]).replace("{SC_LIMIT}", msgInfo[2]);
    } else if ("err_extension" == msgInfo[0]) {
        returnMsg = "<?php echo $this->Ini->Nm_lang['lang_errm_file_invl'] ?>";
    }

    return returnMsg;
}

