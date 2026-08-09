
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
  scEventControl_data["modalidad_servicios" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["grupo_servicios" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["codigo_servicios" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["id_portafolio" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["finalidad_consulta" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["causa_externa" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["convenio" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["numero_autorizacion" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["tipo_usuario" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cobertura_plan_beneficios" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["numero_contrato" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["numero_poliza" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["departamento" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["ciudad" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["nombre_ac" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["parentesco_ac" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["responsable_ac" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["telefono_ac" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["nombre_responsable" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["parentesco_resp" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["tel_responsable" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["lab_tipo_consulta" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["lab_aptitud_especifica" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["lab_paraclinicos" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["lab_cargo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["lab_empresa" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["modalidad_servicios" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["modalidad_servicios" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["grupo_servicios" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["grupo_servicios" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["codigo_servicios" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["codigo_servicios" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["id_portafolio" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["id_portafolio" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["finalidad_consulta" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["finalidad_consulta" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["causa_externa" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["causa_externa" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["convenio" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["convenio" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["numero_autorizacion" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["numero_autorizacion" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["tipo_usuario" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tipo_usuario" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cobertura_plan_beneficios" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cobertura_plan_beneficios" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["numero_contrato" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["numero_contrato" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["numero_poliza" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["numero_poliza" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["departamento" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["departamento" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["ciudad" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["ciudad" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["nombre_ac" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["nombre_ac" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["parentesco_ac" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["parentesco_ac" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["responsable_ac" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["responsable_ac" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["telefono_ac" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["telefono_ac" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["nombre_responsable" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["nombre_responsable" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["parentesco_resp" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["parentesco_resp" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["tel_responsable" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tel_responsable" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["lab_tipo_consulta" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["lab_tipo_consulta" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["lab_aptitud_especifica" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["lab_aptitud_especifica" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["lab_paraclinicos" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["lab_paraclinicos" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["lab_cargo" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["lab_cargo" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["lab_empresa" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["lab_empresa" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["departamento" + iSeqRow]["autocomp"]) {
    return true;
  }
  if (scEventControl_data["ciudad" + iSeqRow]["autocomp"]) {
    return true;
  }
  if (scEventControl_data["id_portafolio" + iSeqRow]["autocomp"]) {
    return true;
  }
  if (scEventControl_data["convenio" + iSeqRow]["autocomp"]) {
    return true;
  }
  return false;
} // scEventControl_active

function scEventControl_onFocus(oField, iSeq) {
  var fieldId, fieldName;
  fieldId = $(oField).attr("id");
  fieldName = fieldId.substr(12);
  scEventControl_data[fieldName]["blur"] = true;
  if ("modalidad_servicios" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("grupo_servicios" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("codigo_servicios" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("finalidad_consulta" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("causa_externa" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("tipo_usuario" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("cobertura_plan_beneficios" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("lab_empresa" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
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
  $('#id_sc_field_id_consulta' + iSeqRow).bind('change', function() { sc_gs_form_infoconsulta_temp_id_consulta_onchange(this, iSeqRow) });
  $('#id_sc_field_cita' + iSeqRow).bind('change', function() { sc_gs_form_infoconsulta_temp_cita_onchange(this, iSeqRow) });
  $('#id_sc_field_consulta' + iSeqRow).bind('change', function() { sc_gs_form_infoconsulta_temp_consulta_onchange(this, iSeqRow) });
  $('#id_sc_field_control' + iSeqRow).bind('change', function() { sc_gs_form_infoconsulta_temp_control_onchange(this, iSeqRow) });
  $('#id_sc_field_fecha' + iSeqRow).bind('change', function() { sc_gs_form_infoconsulta_temp_fecha_onchange(this, iSeqRow) });
  $('#id_sc_field_fecha_hora' + iSeqRow).bind('change', function() { sc_gs_form_infoconsulta_temp_fecha_hora_onchange(this, iSeqRow) });
  $('#id_sc_field_departamento' + iSeqRow).bind('blur', function() { sc_gs_form_infoconsulta_temp_departamento_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_gs_form_infoconsulta_temp_departamento_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_gs_form_infoconsulta_temp_departamento_onfocus(this, iSeqRow) });
  $('#id_sc_field_ciudad' + iSeqRow).bind('blur', function() { sc_gs_form_infoconsulta_temp_ciudad_onblur(this, iSeqRow) })
                                    .bind('change', function() { sc_gs_form_infoconsulta_temp_ciudad_onchange(this, iSeqRow) })
                                    .bind('focus', function() { sc_gs_form_infoconsulta_temp_ciudad_onfocus(this, iSeqRow) });
  $('#id_sc_field_nombre_ac' + iSeqRow).bind('blur', function() { sc_gs_form_infoconsulta_temp_nombre_ac_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_gs_form_infoconsulta_temp_nombre_ac_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_gs_form_infoconsulta_temp_nombre_ac_onfocus(this, iSeqRow) });
  $('#id_sc_field_parentesco_ac' + iSeqRow).bind('blur', function() { sc_gs_form_infoconsulta_temp_parentesco_ac_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_gs_form_infoconsulta_temp_parentesco_ac_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_gs_form_infoconsulta_temp_parentesco_ac_onfocus(this, iSeqRow) });
  $('#id_sc_field_responsable_ac' + iSeqRow).bind('blur', function() { sc_gs_form_infoconsulta_temp_responsable_ac_onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_gs_form_infoconsulta_temp_responsable_ac_onchange(this, iSeqRow) })
                                            .bind('focus', function() { sc_gs_form_infoconsulta_temp_responsable_ac_onfocus(this, iSeqRow) });
  $('#id_sc_field_telefono_ac' + iSeqRow).bind('blur', function() { sc_gs_form_infoconsulta_temp_telefono_ac_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_gs_form_infoconsulta_temp_telefono_ac_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_gs_form_infoconsulta_temp_telefono_ac_onfocus(this, iSeqRow) });
  $('#id_sc_field_codigo_consulta' + iSeqRow).bind('change', function() { sc_gs_form_infoconsulta_temp_codigo_consulta_onchange(this, iSeqRow) });
  $('#id_sc_field_finalidad_consulta' + iSeqRow).bind('blur', function() { sc_gs_form_infoconsulta_temp_finalidad_consulta_onblur(this, iSeqRow) })
                                                .bind('change', function() { sc_gs_form_infoconsulta_temp_finalidad_consulta_onchange(this, iSeqRow) })
                                                .bind('focus', function() { sc_gs_form_infoconsulta_temp_finalidad_consulta_onfocus(this, iSeqRow) });
  $('#id_sc_field_causa_externa' + iSeqRow).bind('blur', function() { sc_gs_form_infoconsulta_temp_causa_externa_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_gs_form_infoconsulta_temp_causa_externa_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_gs_form_infoconsulta_temp_causa_externa_onfocus(this, iSeqRow) });
  $('#id_sc_field_edad' + iSeqRow).bind('change', function() { sc_gs_form_infoconsulta_temp_edad_onchange(this, iSeqRow) });
  $('#id_sc_field_motivo_consulta' + iSeqRow).bind('change', function() { sc_gs_form_infoconsulta_temp_motivo_consulta_onchange(this, iSeqRow) });
  $('#id_sc_field_enf_actual' + iSeqRow).bind('change', function() { sc_gs_form_infoconsulta_temp_enf_actual_onchange(this, iSeqRow) });
  $('#id_sc_field_origen_enfermedad' + iSeqRow).bind('change', function() { sc_gs_form_infoconsulta_temp_origen_enfermedad_onchange(this, iSeqRow) });
  $('#id_sc_field_lab_tipo_consulta' + iSeqRow).bind('blur', function() { sc_gs_form_infoconsulta_temp_lab_tipo_consulta_onblur(this, iSeqRow) })
                                               .bind('change', function() { sc_gs_form_infoconsulta_temp_lab_tipo_consulta_onchange(this, iSeqRow) })
                                               .bind('focus', function() { sc_gs_form_infoconsulta_temp_lab_tipo_consulta_onfocus(this, iSeqRow) });
  $('#id_sc_field_lab_aptitud_especifica' + iSeqRow).bind('blur', function() { sc_gs_form_infoconsulta_temp_lab_aptitud_especifica_onblur(this, iSeqRow) })
                                                    .bind('change', function() { sc_gs_form_infoconsulta_temp_lab_aptitud_especifica_onchange(this, iSeqRow) })
                                                    .bind('focus', function() { sc_gs_form_infoconsulta_temp_lab_aptitud_especifica_onfocus(this, iSeqRow) });
  $('#id_sc_field_lab_empresa' + iSeqRow).bind('blur', function() { sc_gs_form_infoconsulta_temp_lab_empresa_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_gs_form_infoconsulta_temp_lab_empresa_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_gs_form_infoconsulta_temp_lab_empresa_onfocus(this, iSeqRow) });
  $('#id_sc_field_lab_cargo' + iSeqRow).bind('blur', function() { sc_gs_form_infoconsulta_temp_lab_cargo_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_gs_form_infoconsulta_temp_lab_cargo_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_gs_form_infoconsulta_temp_lab_cargo_onfocus(this, iSeqRow) });
  $('#id_sc_field_lab_paraclinicos' + iSeqRow).bind('blur', function() { sc_gs_form_infoconsulta_temp_lab_paraclinicos_onblur(this, iSeqRow) })
                                              .bind('change', function() { sc_gs_form_infoconsulta_temp_lab_paraclinicos_onchange(this, iSeqRow) })
                                              .bind('focus', function() { sc_gs_form_infoconsulta_temp_lab_paraclinicos_onfocus(this, iSeqRow) });
  $('#id_sc_field_temperatura' + iSeqRow).bind('change', function() { sc_gs_form_infoconsulta_temp_temperatura_onchange(this, iSeqRow) });
  $('#id_sc_field_presion_sistolica' + iSeqRow).bind('change', function() { sc_gs_form_infoconsulta_temp_presion_sistolica_onchange(this, iSeqRow) });
  $('#id_sc_field_presion_diastolica' + iSeqRow).bind('change', function() { sc_gs_form_infoconsulta_temp_presion_diastolica_onchange(this, iSeqRow) });
  $('#id_sc_field_saturometria' + iSeqRow).bind('change', function() { sc_gs_form_infoconsulta_temp_saturometria_onchange(this, iSeqRow) });
  $('#id_sc_field_frec_respiratoria' + iSeqRow).bind('change', function() { sc_gs_form_infoconsulta_temp_frec_respiratoria_onchange(this, iSeqRow) });
  $('#id_sc_field_frec_cardiaca' + iSeqRow).bind('change', function() { sc_gs_form_infoconsulta_temp_frec_cardiaca_onchange(this, iSeqRow) });
  $('#id_sc_field_talla' + iSeqRow).bind('change', function() { sc_gs_form_infoconsulta_temp_talla_onchange(this, iSeqRow) });
  $('#id_sc_field_peso' + iSeqRow).bind('change', function() { sc_gs_form_infoconsulta_temp_peso_onchange(this, iSeqRow) });
  $('#id_sc_field_imc' + iSeqRow).bind('change', function() { sc_gs_form_infoconsulta_temp_imc_onchange(this, iSeqRow) });
  $('#id_sc_field_hallazgos' + iSeqRow).bind('change', function() { sc_gs_form_infoconsulta_temp_hallazgos_onchange(this, iSeqRow) });
  $('#id_sc_field_sist_osteo' + iSeqRow).bind('change', function() { sc_gs_form_infoconsulta_temp_sist_osteo_onchange(this, iSeqRow) });
  $('#id_sc_field_sist_neuro' + iSeqRow).bind('change', function() { sc_gs_form_infoconsulta_temp_sist_neuro_onchange(this, iSeqRow) });
  $('#id_sc_field_sist_respiratorio' + iSeqRow).bind('change', function() { sc_gs_form_infoconsulta_temp_sist_respiratorio_onchange(this, iSeqRow) });
  $('#id_sc_field_sist_gastro' + iSeqRow).bind('change', function() { sc_gs_form_infoconsulta_temp_sist_gastro_onchange(this, iSeqRow) });
  $('#id_sc_field_sist_cardio' + iSeqRow).bind('change', function() { sc_gs_form_infoconsulta_temp_sist_cardio_onchange(this, iSeqRow) });
  $('#id_sc_field_sist_endo' + iSeqRow).bind('change', function() { sc_gs_form_infoconsulta_temp_sist_endo_onchange(this, iSeqRow) });
  $('#id_sc_field_sist_hema' + iSeqRow).bind('change', function() { sc_gs_form_infoconsulta_temp_sist_hema_onchange(this, iSeqRow) });
  $('#id_sc_field_sist_renal' + iSeqRow).bind('change', function() { sc_gs_form_infoconsulta_temp_sist_renal_onchange(this, iSeqRow) });
  $('#id_sc_field_sist_otros' + iSeqRow).bind('change', function() { sc_gs_form_infoconsulta_temp_sist_otros_onchange(this, iSeqRow) });
  $('#id_sc_field_analisis' + iSeqRow).bind('change', function() { sc_gs_form_infoconsulta_temp_analisis_onchange(this, iSeqRow) });
  $('#id_sc_field_recomendaciones' + iSeqRow).bind('change', function() { sc_gs_form_infoconsulta_temp_recomendaciones_onchange(this, iSeqRow) });
  $('#id_sc_field_dias_incapacidad' + iSeqRow).bind('change', function() { sc_gs_form_infoconsulta_temp_dias_incapacidad_onchange(this, iSeqRow) });
  $('#id_sc_field_fecha_incap' + iSeqRow).bind('change', function() { sc_gs_form_infoconsulta_temp_fecha_incap_onchange(this, iSeqRow) });
  $('#id_sc_field_telemedicina' + iSeqRow).bind('change', function() { sc_gs_form_infoconsulta_temp_telemedicina_onchange(this, iSeqRow) });
  $('#id_sc_field_estado' + iSeqRow).bind('change', function() { sc_gs_form_infoconsulta_temp_estado_onchange(this, iSeqRow) });
  $('#id_sc_field_id_portafolio' + iSeqRow).bind('blur', function() { sc_gs_form_infoconsulta_temp_id_portafolio_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_gs_form_infoconsulta_temp_id_portafolio_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_gs_form_infoconsulta_temp_id_portafolio_onfocus(this, iSeqRow) });
  $('#id_sc_field_convenio' + iSeqRow).bind('blur', function() { sc_gs_form_infoconsulta_temp_convenio_onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_gs_form_infoconsulta_temp_convenio_onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_gs_form_infoconsulta_temp_convenio_onfocus(this, iSeqRow) });
  $('#id_sc_field_remision' + iSeqRow).bind('change', function() { sc_gs_form_infoconsulta_temp_remision_onchange(this, iSeqRow) });
  $('#id_sc_field_np_inicio_curso' + iSeqRow).bind('change', function() { sc_gs_form_infoconsulta_temp_np_inicio_curso_onchange(this, iSeqRow) });
  $('#id_sc_field_np_episodios' + iSeqRow).bind('change', function() { sc_gs_form_infoconsulta_temp_np_episodios_onchange(this, iSeqRow) });
  $('#id_sc_field_np_factores' + iSeqRow).bind('change', function() { sc_gs_form_infoconsulta_temp_np_factores_onchange(this, iSeqRow) });
  $('#id_sc_field_np_personalidad' + iSeqRow).bind('change', function() { sc_gs_form_infoconsulta_temp_np_personalidad_onchange(this, iSeqRow) });
  $('#id_sc_field_np_filosofia' + iSeqRow).bind('change', function() { sc_gs_form_infoconsulta_temp_np_filosofia_onchange(this, iSeqRow) });
  $('#id_sc_field_nombre_responsable' + iSeqRow).bind('blur', function() { sc_gs_form_infoconsulta_temp_nombre_responsable_onblur(this, iSeqRow) })
                                                .bind('change', function() { sc_gs_form_infoconsulta_temp_nombre_responsable_onchange(this, iSeqRow) })
                                                .bind('focus', function() { sc_gs_form_infoconsulta_temp_nombre_responsable_onfocus(this, iSeqRow) });
  $('#id_sc_field_tel_responsable' + iSeqRow).bind('blur', function() { sc_gs_form_infoconsulta_temp_tel_responsable_onblur(this, iSeqRow) })
                                             .bind('change', function() { sc_gs_form_infoconsulta_temp_tel_responsable_onchange(this, iSeqRow) })
                                             .bind('focus', function() { sc_gs_form_infoconsulta_temp_tel_responsable_onfocus(this, iSeqRow) });
  $('#id_sc_field_parentesco_resp' + iSeqRow).bind('blur', function() { sc_gs_form_infoconsulta_temp_parentesco_resp_onblur(this, iSeqRow) })
                                             .bind('change', function() { sc_gs_form_infoconsulta_temp_parentesco_resp_onchange(this, iSeqRow) })
                                             .bind('focus', function() { sc_gs_form_infoconsulta_temp_parentesco_resp_onfocus(this, iSeqRow) });
  $('#id_sc_field_tipo_usuario' + iSeqRow).bind('blur', function() { sc_gs_form_infoconsulta_temp_tipo_usuario_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_gs_form_infoconsulta_temp_tipo_usuario_onchange(this, iSeqRow) })
                                          .bind('click', function() { sc_gs_form_infoconsulta_temp_tipo_usuario_onclick(this, iSeqRow) })
                                          .bind('focus', function() { sc_gs_form_infoconsulta_temp_tipo_usuario_onfocus(this, iSeqRow) });
  $('#id_sc_field_numero_autorizacion' + iSeqRow).bind('blur', function() { sc_gs_form_infoconsulta_temp_numero_autorizacion_onblur(this, iSeqRow) })
                                                 .bind('change', function() { sc_gs_form_infoconsulta_temp_numero_autorizacion_onchange(this, iSeqRow) })
                                                 .bind('focus', function() { sc_gs_form_infoconsulta_temp_numero_autorizacion_onfocus(this, iSeqRow) });
  $('#id_sc_field_cobertura_plan_beneficios' + iSeqRow).bind('blur', function() { sc_gs_form_infoconsulta_temp_cobertura_plan_beneficios_onblur(this, iSeqRow) })
                                                       .bind('change', function() { sc_gs_form_infoconsulta_temp_cobertura_plan_beneficios_onchange(this, iSeqRow) })
                                                       .bind('click', function() { sc_gs_form_infoconsulta_temp_cobertura_plan_beneficios_onclick(this, iSeqRow) })
                                                       .bind('focus', function() { sc_gs_form_infoconsulta_temp_cobertura_plan_beneficios_onfocus(this, iSeqRow) });
  $('#id_sc_field_numero_contrato' + iSeqRow).bind('blur', function() { sc_gs_form_infoconsulta_temp_numero_contrato_onblur(this, iSeqRow) })
                                             .bind('change', function() { sc_gs_form_infoconsulta_temp_numero_contrato_onchange(this, iSeqRow) })
                                             .bind('focus', function() { sc_gs_form_infoconsulta_temp_numero_contrato_onfocus(this, iSeqRow) });
  $('#id_sc_field_numero_poliza' + iSeqRow).bind('blur', function() { sc_gs_form_infoconsulta_temp_numero_poliza_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_gs_form_infoconsulta_temp_numero_poliza_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_gs_form_infoconsulta_temp_numero_poliza_onfocus(this, iSeqRow) });
  $('#id_sc_field_modalidad_servicios' + iSeqRow).bind('blur', function() { sc_gs_form_infoconsulta_temp_modalidad_servicios_onblur(this, iSeqRow) })
                                                 .bind('change', function() { sc_gs_form_infoconsulta_temp_modalidad_servicios_onchange(this, iSeqRow) })
                                                 .bind('focus', function() { sc_gs_form_infoconsulta_temp_modalidad_servicios_onfocus(this, iSeqRow) });
  $('#id_sc_field_grupo_servicios' + iSeqRow).bind('blur', function() { sc_gs_form_infoconsulta_temp_grupo_servicios_onblur(this, iSeqRow) })
                                             .bind('change', function() { sc_gs_form_infoconsulta_temp_grupo_servicios_onchange(this, iSeqRow) })
                                             .bind('focus', function() { sc_gs_form_infoconsulta_temp_grupo_servicios_onfocus(this, iSeqRow) });
  $('#id_sc_field_codigo_servicios' + iSeqRow).bind('blur', function() { sc_gs_form_infoconsulta_temp_codigo_servicios_onblur(this, iSeqRow) })
                                              .bind('change', function() { sc_gs_form_infoconsulta_temp_codigo_servicios_onchange(this, iSeqRow) })
                                              .bind('focus', function() { sc_gs_form_infoconsulta_temp_codigo_servicios_onfocus(this, iSeqRow) });
  $('.sc-ui-radio-responsable_ac' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-checkbox-lab_tipo_consulta' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-checkbox-lab_aptitud_especifica' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-checkbox-lab_paraclinicos' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
} // scJQEventsAdd

function sc_gs_form_infoconsulta_temp_id_consulta_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_infoconsulta_temp_cita_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_infoconsulta_temp_consulta_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_infoconsulta_temp_control_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_infoconsulta_temp_fecha_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_infoconsulta_temp_fecha_hora_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_infoconsulta_temp_departamento_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_infoconsulta_temp_validate_departamento();
  scCssBlur(oThis);
}

function sc_gs_form_infoconsulta_temp_departamento_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_infoconsulta_temp_departamento_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_gs_form_infoconsulta_temp_ciudad_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_infoconsulta_temp_validate_ciudad();
  scCssBlur(oThis);
}

function sc_gs_form_infoconsulta_temp_ciudad_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_infoconsulta_temp_ciudad_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_gs_form_infoconsulta_temp_nombre_ac_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_infoconsulta_temp_validate_nombre_ac();
  scCssBlur(oThis);
}

function sc_gs_form_infoconsulta_temp_nombre_ac_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_infoconsulta_temp_nombre_ac_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_infoconsulta_temp_parentesco_ac_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_infoconsulta_temp_validate_parentesco_ac();
  scCssBlur(oThis);
}

function sc_gs_form_infoconsulta_temp_parentesco_ac_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_infoconsulta_temp_parentesco_ac_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_infoconsulta_temp_responsable_ac_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_infoconsulta_temp_validate_responsable_ac();
  scCssBlur(oThis);
}

function sc_gs_form_infoconsulta_temp_responsable_ac_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_infoconsulta_temp_responsable_ac_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_infoconsulta_temp_telefono_ac_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_infoconsulta_temp_validate_telefono_ac();
  scCssBlur(oThis);
}

function sc_gs_form_infoconsulta_temp_telefono_ac_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_infoconsulta_temp_telefono_ac_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_infoconsulta_temp_codigo_consulta_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_infoconsulta_temp_finalidad_consulta_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_infoconsulta_temp_validate_finalidad_consulta();
  scCssBlur(oThis);
}

function sc_gs_form_infoconsulta_temp_finalidad_consulta_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_infoconsulta_temp_finalidad_consulta_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_infoconsulta_temp_causa_externa_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_infoconsulta_temp_validate_causa_externa();
  scCssBlur(oThis);
}

function sc_gs_form_infoconsulta_temp_causa_externa_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_infoconsulta_temp_causa_externa_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_infoconsulta_temp_edad_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_infoconsulta_temp_motivo_consulta_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_infoconsulta_temp_enf_actual_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_infoconsulta_temp_origen_enfermedad_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_infoconsulta_temp_lab_tipo_consulta_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_infoconsulta_temp_validate_lab_tipo_consulta();
  scCssBlur(oThis);
}

function sc_gs_form_infoconsulta_temp_lab_tipo_consulta_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_infoconsulta_temp_lab_tipo_consulta_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_infoconsulta_temp_lab_aptitud_especifica_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_infoconsulta_temp_validate_lab_aptitud_especifica();
  scCssBlur(oThis);
}

function sc_gs_form_infoconsulta_temp_lab_aptitud_especifica_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_infoconsulta_temp_lab_aptitud_especifica_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_infoconsulta_temp_lab_empresa_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_infoconsulta_temp_validate_lab_empresa();
  scCssBlur(oThis);
}

function sc_gs_form_infoconsulta_temp_lab_empresa_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_infoconsulta_temp_lab_empresa_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_infoconsulta_temp_lab_cargo_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_infoconsulta_temp_validate_lab_cargo();
  scCssBlur(oThis);
}

function sc_gs_form_infoconsulta_temp_lab_cargo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_infoconsulta_temp_lab_cargo_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_infoconsulta_temp_lab_paraclinicos_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_infoconsulta_temp_validate_lab_paraclinicos();
  scCssBlur(oThis);
}

function sc_gs_form_infoconsulta_temp_lab_paraclinicos_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_infoconsulta_temp_lab_paraclinicos_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_infoconsulta_temp_temperatura_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_infoconsulta_temp_presion_sistolica_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_infoconsulta_temp_presion_diastolica_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_infoconsulta_temp_saturometria_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_infoconsulta_temp_frec_respiratoria_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_infoconsulta_temp_frec_cardiaca_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_infoconsulta_temp_talla_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_infoconsulta_temp_peso_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_infoconsulta_temp_imc_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_infoconsulta_temp_hallazgos_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_infoconsulta_temp_sist_osteo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_infoconsulta_temp_sist_neuro_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_infoconsulta_temp_sist_respiratorio_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_infoconsulta_temp_sist_gastro_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_infoconsulta_temp_sist_cardio_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_infoconsulta_temp_sist_endo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_infoconsulta_temp_sist_hema_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_infoconsulta_temp_sist_renal_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_infoconsulta_temp_sist_otros_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_infoconsulta_temp_analisis_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_infoconsulta_temp_recomendaciones_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_infoconsulta_temp_dias_incapacidad_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_infoconsulta_temp_fecha_incap_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_infoconsulta_temp_telemedicina_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_infoconsulta_temp_estado_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_infoconsulta_temp_id_portafolio_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_infoconsulta_temp_validate_id_portafolio();
  scCssBlur(oThis);
}

function sc_gs_form_infoconsulta_temp_id_portafolio_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_infoconsulta_temp_id_portafolio_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_gs_form_infoconsulta_temp_convenio_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_infoconsulta_temp_validate_convenio();
  scCssBlur(oThis);
}

function sc_gs_form_infoconsulta_temp_convenio_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_infoconsulta_temp_convenio_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_gs_form_infoconsulta_temp_remision_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_infoconsulta_temp_np_inicio_curso_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_infoconsulta_temp_np_episodios_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_infoconsulta_temp_np_factores_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_infoconsulta_temp_np_personalidad_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_infoconsulta_temp_np_filosofia_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_infoconsulta_temp_nombre_responsable_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_infoconsulta_temp_validate_nombre_responsable();
  scCssBlur(oThis);
}

function sc_gs_form_infoconsulta_temp_nombre_responsable_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_infoconsulta_temp_nombre_responsable_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_infoconsulta_temp_tel_responsable_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_infoconsulta_temp_validate_tel_responsable();
  scCssBlur(oThis);
}

function sc_gs_form_infoconsulta_temp_tel_responsable_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_infoconsulta_temp_tel_responsable_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_infoconsulta_temp_parentesco_resp_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_infoconsulta_temp_validate_parentesco_resp();
  scCssBlur(oThis);
}

function sc_gs_form_infoconsulta_temp_parentesco_resp_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_infoconsulta_temp_parentesco_resp_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_infoconsulta_temp_tipo_usuario_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_infoconsulta_temp_validate_tipo_usuario();
  scCssBlur(oThis);
}

function sc_gs_form_infoconsulta_temp_tipo_usuario_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_infoconsulta_temp_tipo_usuario_onclick(oThis, iSeqRow) {
  do_ajax_gs_form_infoconsulta_temp_event_tipo_usuario_onclick();
}

function sc_gs_form_infoconsulta_temp_tipo_usuario_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_infoconsulta_temp_numero_autorizacion_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_infoconsulta_temp_validate_numero_autorizacion();
  scCssBlur(oThis);
}

function sc_gs_form_infoconsulta_temp_numero_autorizacion_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_infoconsulta_temp_numero_autorizacion_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_infoconsulta_temp_cobertura_plan_beneficios_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_infoconsulta_temp_validate_cobertura_plan_beneficios();
  scCssBlur(oThis);
}

function sc_gs_form_infoconsulta_temp_cobertura_plan_beneficios_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_infoconsulta_temp_cobertura_plan_beneficios_onclick(oThis, iSeqRow) {
  do_ajax_gs_form_infoconsulta_temp_event_cobertura_plan_beneficios_onclick();
}

function sc_gs_form_infoconsulta_temp_cobertura_plan_beneficios_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_infoconsulta_temp_numero_contrato_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_infoconsulta_temp_validate_numero_contrato();
  scCssBlur(oThis);
}

function sc_gs_form_infoconsulta_temp_numero_contrato_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_infoconsulta_temp_numero_contrato_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_infoconsulta_temp_numero_poliza_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_infoconsulta_temp_validate_numero_poliza();
  scCssBlur(oThis);
}

function sc_gs_form_infoconsulta_temp_numero_poliza_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_infoconsulta_temp_numero_poliza_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_infoconsulta_temp_modalidad_servicios_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_infoconsulta_temp_validate_modalidad_servicios();
  scCssBlur(oThis);
}

function sc_gs_form_infoconsulta_temp_modalidad_servicios_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_infoconsulta_temp_modalidad_servicios_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_infoconsulta_temp_grupo_servicios_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_infoconsulta_temp_validate_grupo_servicios();
  scCssBlur(oThis);
}

function sc_gs_form_infoconsulta_temp_grupo_servicios_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_gs_form_infoconsulta_temp_refresh_grupo_servicios();
}

function sc_gs_form_infoconsulta_temp_grupo_servicios_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_infoconsulta_temp_codigo_servicios_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_infoconsulta_temp_validate_codigo_servicios();
  scCssBlur(oThis);
}

function sc_gs_form_infoconsulta_temp_codigo_servicios_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_infoconsulta_temp_codigo_servicios_onfocus(oThis, iSeqRow) {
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
}

function displayChange_block_0(status) {
	displayChange_field("modalidad_servicios", "", status);
	displayChange_field("grupo_servicios", "", status);
	displayChange_field("codigo_servicios", "", status);
	displayChange_field("id_portafolio", "", status);
}

function displayChange_block_1(status) {
	displayChange_field("finalidad_consulta", "", status);
	displayChange_field("causa_externa", "", status);
	displayChange_field("convenio", "", status);
	displayChange_field("numero_autorizacion", "", status);
	displayChange_field("tipo_usuario", "", status);
	displayChange_field("cobertura_plan_beneficios", "", status);
	displayChange_field("numero_contrato", "", status);
	displayChange_field("numero_poliza", "", status);
}

function displayChange_block_2(status) {
	displayChange_field("departamento", "", status);
	displayChange_field("ciudad", "", status);
}

function displayChange_block_3(status) {
	displayChange_field("nombre_ac", "", status);
	displayChange_field("parentesco_ac", "", status);
	displayChange_field("responsable_ac", "", status);
	displayChange_field("telefono_ac", "", status);
	displayChange_field("nombre_responsable", "", status);
	displayChange_field("parentesco_resp", "", status);
	displayChange_field("tel_responsable", "", status);
}

function displayChange_block_4(status) {
	displayChange_field("lab_tipo_consulta", "", status);
	displayChange_field("lab_aptitud_especifica", "", status);
	displayChange_field("lab_paraclinicos", "", status);
}

function displayChange_block_5(status) {
	displayChange_field("lab_cargo", "", status);
	displayChange_field("lab_empresa", "", status);
}

function displayChange_row(row, status) {
	displayChange_field_modalidad_servicios(row, status);
	displayChange_field_grupo_servicios(row, status);
	displayChange_field_codigo_servicios(row, status);
	displayChange_field_id_portafolio(row, status);
	displayChange_field_finalidad_consulta(row, status);
	displayChange_field_causa_externa(row, status);
	displayChange_field_convenio(row, status);
	displayChange_field_numero_autorizacion(row, status);
	displayChange_field_tipo_usuario(row, status);
	displayChange_field_cobertura_plan_beneficios(row, status);
	displayChange_field_numero_contrato(row, status);
	displayChange_field_numero_poliza(row, status);
	displayChange_field_departamento(row, status);
	displayChange_field_ciudad(row, status);
	displayChange_field_nombre_ac(row, status);
	displayChange_field_parentesco_ac(row, status);
	displayChange_field_responsable_ac(row, status);
	displayChange_field_telefono_ac(row, status);
	displayChange_field_nombre_responsable(row, status);
	displayChange_field_parentesco_resp(row, status);
	displayChange_field_tel_responsable(row, status);
	displayChange_field_lab_tipo_consulta(row, status);
	displayChange_field_lab_aptitud_especifica(row, status);
	displayChange_field_lab_paraclinicos(row, status);
	displayChange_field_lab_cargo(row, status);
	displayChange_field_lab_empresa(row, status);
}

function displayChange_field(field, row, status) {
	if ("modalidad_servicios" == field) {
		displayChange_field_modalidad_servicios(row, status);
	}
	if ("grupo_servicios" == field) {
		displayChange_field_grupo_servicios(row, status);
	}
	if ("codigo_servicios" == field) {
		displayChange_field_codigo_servicios(row, status);
	}
	if ("id_portafolio" == field) {
		displayChange_field_id_portafolio(row, status);
	}
	if ("finalidad_consulta" == field) {
		displayChange_field_finalidad_consulta(row, status);
	}
	if ("causa_externa" == field) {
		displayChange_field_causa_externa(row, status);
	}
	if ("convenio" == field) {
		displayChange_field_convenio(row, status);
	}
	if ("numero_autorizacion" == field) {
		displayChange_field_numero_autorizacion(row, status);
	}
	if ("tipo_usuario" == field) {
		displayChange_field_tipo_usuario(row, status);
	}
	if ("cobertura_plan_beneficios" == field) {
		displayChange_field_cobertura_plan_beneficios(row, status);
	}
	if ("numero_contrato" == field) {
		displayChange_field_numero_contrato(row, status);
	}
	if ("numero_poliza" == field) {
		displayChange_field_numero_poliza(row, status);
	}
	if ("departamento" == field) {
		displayChange_field_departamento(row, status);
	}
	if ("ciudad" == field) {
		displayChange_field_ciudad(row, status);
	}
	if ("nombre_ac" == field) {
		displayChange_field_nombre_ac(row, status);
	}
	if ("parentesco_ac" == field) {
		displayChange_field_parentesco_ac(row, status);
	}
	if ("responsable_ac" == field) {
		displayChange_field_responsable_ac(row, status);
	}
	if ("telefono_ac" == field) {
		displayChange_field_telefono_ac(row, status);
	}
	if ("nombre_responsable" == field) {
		displayChange_field_nombre_responsable(row, status);
	}
	if ("parentesco_resp" == field) {
		displayChange_field_parentesco_resp(row, status);
	}
	if ("tel_responsable" == field) {
		displayChange_field_tel_responsable(row, status);
	}
	if ("lab_tipo_consulta" == field) {
		displayChange_field_lab_tipo_consulta(row, status);
	}
	if ("lab_aptitud_especifica" == field) {
		displayChange_field_lab_aptitud_especifica(row, status);
	}
	if ("lab_paraclinicos" == field) {
		displayChange_field_lab_paraclinicos(row, status);
	}
	if ("lab_cargo" == field) {
		displayChange_field_lab_cargo(row, status);
	}
	if ("lab_empresa" == field) {
		displayChange_field_lab_empresa(row, status);
	}
}

function displayChange_field_modalidad_servicios(row, status) {
}

function displayChange_field_grupo_servicios(row, status) {
}

function displayChange_field_codigo_servicios(row, status) {
}

function displayChange_field_id_portafolio(row, status) {
}

function displayChange_field_finalidad_consulta(row, status) {
}

function displayChange_field_causa_externa(row, status) {
}

function displayChange_field_convenio(row, status) {
}

function displayChange_field_numero_autorizacion(row, status) {
}

function displayChange_field_tipo_usuario(row, status) {
}

function displayChange_field_cobertura_plan_beneficios(row, status) {
}

function displayChange_field_numero_contrato(row, status) {
}

function displayChange_field_numero_poliza(row, status) {
}

function displayChange_field_departamento(row, status) {
}

function displayChange_field_ciudad(row, status) {
}

function displayChange_field_nombre_ac(row, status) {
}

function displayChange_field_parentesco_ac(row, status) {
}

function displayChange_field_responsable_ac(row, status) {
}

function displayChange_field_telefono_ac(row, status) {
}

function displayChange_field_nombre_responsable(row, status) {
}

function displayChange_field_parentesco_resp(row, status) {
}

function displayChange_field_tel_responsable(row, status) {
}

function displayChange_field_lab_tipo_consulta(row, status) {
}

function displayChange_field_lab_aptitud_especifica(row, status) {
}

function displayChange_field_lab_paraclinicos(row, status) {
}

function displayChange_field_lab_cargo(row, status) {
}

function displayChange_field_lab_empresa(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_lab_empresa__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_lab_empresa" + row).select2("destroy");
		}
		scJQSelect2Add(row, "lab_empresa");
	}
}

function scRecreateSelect2() {
	displayChange_field_lab_empresa("all", "on");
}
function scResetPagesDisplay() {
	$(".sc-form-page").show();
}

function scHidePage(pageNo) {
	$("#id_gs_form_infoconsulta_temp_form" + pageNo).hide();
}

function scCheckNoPageSelected() {
	if (!$(".sc-form-page").filter(".scTabActive").filter(":visible").length) {
		var inactiveTabs = $(".sc-form-page").filter(".scTabInactive").filter(":visible");
		if (inactiveTabs.length) {
			var tabNo = $(inactiveTabs[0]).attr("id").substr(33);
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
      do_ajax_gs_form_infoconsulta_temp_validate_fecha(iSeqRow);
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
      do_ajax_gs_form_infoconsulta_temp_validate_fecha_incap(iSeqRow);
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
                         $(t).html("<a href=\"javascript:nm_mostra_doc('0', '"+rs2+"', 'gs_form_infoconsulta_temp')\">"+$('#id_read_on_'+field+iSeqRow).text()+"</a>");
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
  if (null == specificField || "lab_empresa" == specificField) {
    scJQSelect2Add_lab_empresa(seqRow);
  }
} // scJQSelect2Add

function scJQSelect2Add_lab_empresa(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_lab_empresa_obj" : "#id_sc_field_lab_empresa" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_lab_empresa_obj',
      dropdownCssClass: 'css_lab_empresa_obj',
      language: {
        noResults: function() {
          return "<?php echo $this->Ini->Nm_lang['lang_autocomp_notfound'] ?>";
        },
        searching: function() {
          return "<?php echo $this->Ini->Nm_lang['lang_autocomp_searching'] ?>";
        }
      }
    }
  );
} // scJQSelect2Add


function scJQElementsAdd(iLine) {
  scJQEventsAdd(iLine);
  scEventControl_init(iLine);
  scJQCalendarAdd(iLine);
  scJQUploadAdd(iLine);
  scJQSelect2Add(iLine);
  setTimeout(function () { if ('function' == typeof displayChange_field_lab_empresa) { displayChange_field_lab_empresa(iLine, "on"); } }, 150);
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

