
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
  scEventControl_data["cita_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["fecha_agenda_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["fecha_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["fecha_evolucion_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["fecha_orden_imagenes_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["fecha_orden_interconsulta_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["fecha_orden_paraclinicos_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["fecha_prescripcion_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["fecha_procedimientos_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["fecha_recomendacion_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["cita_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cita_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["fecha_agenda_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["fecha_agenda_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["fecha_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["fecha_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["fecha_evolucion_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["fecha_evolucion_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["fecha_orden_imagenes_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["fecha_orden_imagenes_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["fecha_orden_interconsulta_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["fecha_orden_interconsulta_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["fecha_orden_paraclinicos_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["fecha_orden_paraclinicos_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["fecha_prescripcion_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["fecha_prescripcion_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["fecha_procedimientos_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["fecha_procedimientos_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["fecha_recomendacion_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["fecha_recomendacion_" + iSeqRow]["change"]) {
    return true;
  }
  return false;
} // scEventControl_active

function scEventControl_active_all() {
  for (var i = 1; i < iAjaxNewLine; i++) {
    if (scEventControl_active(i)) {
      return true;
    }
  }
  return false;
} // scEventControl_active

function scEventControl_onFocus(oField, iSeq) {
  var fieldId, fieldName;
  fieldId = $(oField).attr("id");
  fieldName = fieldId.substr(12);
  scEventControl_data[fieldName]["blur"] = true;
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
  $('#id_sc_field_id_consulta_' + iSeqRow).bind('change', function() { sc_gs_form_mtto_fechas_id_consulta__onchange(this, iSeqRow) });
  $('#id_sc_field_cita_' + iSeqRow).bind('blur', function() { sc_gs_form_mtto_fechas_cita__onblur(this, iSeqRow) })
                                   .bind('change', function() { sc_gs_form_mtto_fechas_cita__onchange(this, iSeqRow) })
                                   .bind('focus', function() { sc_gs_form_mtto_fechas_cita__onfocus(this, iSeqRow) });
  $('#id_sc_field_consulta_' + iSeqRow).bind('change', function() { sc_gs_form_mtto_fechas_consulta__onchange(this, iSeqRow) });
  $('#id_sc_field_control_' + iSeqRow).bind('change', function() { sc_gs_form_mtto_fechas_control__onchange(this, iSeqRow) });
  $('#id_sc_field_fecha_' + iSeqRow).bind('blur', function() { sc_gs_form_mtto_fechas_fecha__onblur(this, iSeqRow) })
                                    .bind('change', function() { sc_gs_form_mtto_fechas_fecha__onchange(this, iSeqRow) })
                                    .bind('focus', function() { sc_gs_form_mtto_fechas_fecha__onfocus(this, iSeqRow) });
  $('#id_sc_field_fecha__hora' + iSeqRow).bind('blur', function() { sc_gs_form_mtto_fechas_fecha__hora_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_gs_form_mtto_fechas_fecha__hora_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_gs_form_mtto_fechas_fecha__hora_onfocus(this, iSeqRow) });
  $('#id_sc_field_departamento_' + iSeqRow).bind('change', function() { sc_gs_form_mtto_fechas_departamento__onchange(this, iSeqRow) });
  $('#id_sc_field_ciudad_' + iSeqRow).bind('change', function() { sc_gs_form_mtto_fechas_ciudad__onchange(this, iSeqRow) });
  $('#id_sc_field_nombre_ac_' + iSeqRow).bind('change', function() { sc_gs_form_mtto_fechas_nombre_ac__onchange(this, iSeqRow) });
  $('#id_sc_field_parentesco_ac_' + iSeqRow).bind('change', function() { sc_gs_form_mtto_fechas_parentesco_ac__onchange(this, iSeqRow) });
  $('#id_sc_field_responsable_ac_' + iSeqRow).bind('change', function() { sc_gs_form_mtto_fechas_responsable_ac__onchange(this, iSeqRow) });
  $('#id_sc_field_telefono_ac_' + iSeqRow).bind('change', function() { sc_gs_form_mtto_fechas_telefono_ac__onchange(this, iSeqRow) });
  $('#id_sc_field_codigo_consulta_' + iSeqRow).bind('change', function() { sc_gs_form_mtto_fechas_codigo_consulta__onchange(this, iSeqRow) });
  $('#id_sc_field_finalidad_consulta_' + iSeqRow).bind('change', function() { sc_gs_form_mtto_fechas_finalidad_consulta__onchange(this, iSeqRow) });
  $('#id_sc_field_causa_externa_' + iSeqRow).bind('change', function() { sc_gs_form_mtto_fechas_causa_externa__onchange(this, iSeqRow) });
  $('#id_sc_field_edad_' + iSeqRow).bind('change', function() { sc_gs_form_mtto_fechas_edad__onchange(this, iSeqRow) });
  $('#id_sc_field_motivo_consulta_' + iSeqRow).bind('change', function() { sc_gs_form_mtto_fechas_motivo_consulta__onchange(this, iSeqRow) });
  $('#id_sc_field_enf_actual_' + iSeqRow).bind('change', function() { sc_gs_form_mtto_fechas_enf_actual__onchange(this, iSeqRow) });
  $('#id_sc_field_origen_enfermedad_' + iSeqRow).bind('change', function() { sc_gs_form_mtto_fechas_origen_enfermedad__onchange(this, iSeqRow) });
  $('#id_sc_field_lab_tipo_consulta_' + iSeqRow).bind('change', function() { sc_gs_form_mtto_fechas_lab_tipo_consulta__onchange(this, iSeqRow) });
  $('#id_sc_field_lab_aptitud_especifica_' + iSeqRow).bind('change', function() { sc_gs_form_mtto_fechas_lab_aptitud_especifica__onchange(this, iSeqRow) });
  $('#id_sc_field_lab_empresa_' + iSeqRow).bind('change', function() { sc_gs_form_mtto_fechas_lab_empresa__onchange(this, iSeqRow) });
  $('#id_sc_field_lab_cargo_' + iSeqRow).bind('change', function() { sc_gs_form_mtto_fechas_lab_cargo__onchange(this, iSeqRow) });
  $('#id_sc_field_temperatura_' + iSeqRow).bind('change', function() { sc_gs_form_mtto_fechas_temperatura__onchange(this, iSeqRow) });
  $('#id_sc_field_presion_sistolica_' + iSeqRow).bind('change', function() { sc_gs_form_mtto_fechas_presion_sistolica__onchange(this, iSeqRow) });
  $('#id_sc_field_presion_diastolica_' + iSeqRow).bind('change', function() { sc_gs_form_mtto_fechas_presion_diastolica__onchange(this, iSeqRow) });
  $('#id_sc_field_saturometria_' + iSeqRow).bind('change', function() { sc_gs_form_mtto_fechas_saturometria__onchange(this, iSeqRow) });
  $('#id_sc_field_frec_respiratoria_' + iSeqRow).bind('change', function() { sc_gs_form_mtto_fechas_frec_respiratoria__onchange(this, iSeqRow) });
  $('#id_sc_field_frec_cardiaca_' + iSeqRow).bind('change', function() { sc_gs_form_mtto_fechas_frec_cardiaca__onchange(this, iSeqRow) });
  $('#id_sc_field_talla_' + iSeqRow).bind('change', function() { sc_gs_form_mtto_fechas_talla__onchange(this, iSeqRow) });
  $('#id_sc_field_peso_' + iSeqRow).bind('change', function() { sc_gs_form_mtto_fechas_peso__onchange(this, iSeqRow) });
  $('#id_sc_field_imc_' + iSeqRow).bind('change', function() { sc_gs_form_mtto_fechas_imc__onchange(this, iSeqRow) });
  $('#id_sc_field_hallazgos_' + iSeqRow).bind('change', function() { sc_gs_form_mtto_fechas_hallazgos__onchange(this, iSeqRow) });
  $('#id_sc_field_sist_osteo_' + iSeqRow).bind('change', function() { sc_gs_form_mtto_fechas_sist_osteo__onchange(this, iSeqRow) });
  $('#id_sc_field_sist_neuro_' + iSeqRow).bind('change', function() { sc_gs_form_mtto_fechas_sist_neuro__onchange(this, iSeqRow) });
  $('#id_sc_field_sist_respiratorio_' + iSeqRow).bind('change', function() { sc_gs_form_mtto_fechas_sist_respiratorio__onchange(this, iSeqRow) });
  $('#id_sc_field_sist_gastro_' + iSeqRow).bind('change', function() { sc_gs_form_mtto_fechas_sist_gastro__onchange(this, iSeqRow) });
  $('#id_sc_field_sist_cardio_' + iSeqRow).bind('change', function() { sc_gs_form_mtto_fechas_sist_cardio__onchange(this, iSeqRow) });
  $('#id_sc_field_sist_endo_' + iSeqRow).bind('change', function() { sc_gs_form_mtto_fechas_sist_endo__onchange(this, iSeqRow) });
  $('#id_sc_field_sist_hema_' + iSeqRow).bind('change', function() { sc_gs_form_mtto_fechas_sist_hema__onchange(this, iSeqRow) });
  $('#id_sc_field_sist_renal_' + iSeqRow).bind('change', function() { sc_gs_form_mtto_fechas_sist_renal__onchange(this, iSeqRow) });
  $('#id_sc_field_sist_otros_' + iSeqRow).bind('change', function() { sc_gs_form_mtto_fechas_sist_otros__onchange(this, iSeqRow) });
  $('#id_sc_field_analisis_' + iSeqRow).bind('change', function() { sc_gs_form_mtto_fechas_analisis__onchange(this, iSeqRow) });
  $('#id_sc_field_recomendaciones_' + iSeqRow).bind('change', function() { sc_gs_form_mtto_fechas_recomendaciones__onchange(this, iSeqRow) });
  $('#id_sc_field_dias_incapacidad_' + iSeqRow).bind('change', function() { sc_gs_form_mtto_fechas_dias_incapacidad__onchange(this, iSeqRow) });
  $('#id_sc_field_fecha_incap_' + iSeqRow).bind('change', function() { sc_gs_form_mtto_fechas_fecha_incap__onchange(this, iSeqRow) });
  $('#id_sc_field_telemedicina_' + iSeqRow).bind('change', function() { sc_gs_form_mtto_fechas_telemedicina__onchange(this, iSeqRow) });
  $('#id_sc_field_estado_' + iSeqRow).bind('change', function() { sc_gs_form_mtto_fechas_estado__onchange(this, iSeqRow) });
  $('#id_sc_field_id_portafolio_' + iSeqRow).bind('change', function() { sc_gs_form_mtto_fechas_id_portafolio__onchange(this, iSeqRow) });
  $('#id_sc_field_convenio_' + iSeqRow).bind('change', function() { sc_gs_form_mtto_fechas_convenio__onchange(this, iSeqRow) });
  $('#id_sc_field_remision_' + iSeqRow).bind('change', function() { sc_gs_form_mtto_fechas_remision__onchange(this, iSeqRow) });
  $('#id_sc_field_fecha_agenda_' + iSeqRow).bind('blur', function() { sc_gs_form_mtto_fechas_fecha_agenda__onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_gs_form_mtto_fechas_fecha_agenda__onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_gs_form_mtto_fechas_fecha_agenda__onfocus(this, iSeqRow) });
  $('#id_sc_field_fecha_evolucion_' + iSeqRow).bind('blur', function() { sc_gs_form_mtto_fechas_fecha_evolucion__onblur(this, iSeqRow) })
                                              .bind('change', function() { sc_gs_form_mtto_fechas_fecha_evolucion__onchange(this, iSeqRow) })
                                              .bind('focus', function() { sc_gs_form_mtto_fechas_fecha_evolucion__onfocus(this, iSeqRow) });
  $('#id_sc_field_fecha_orden_imagenes_' + iSeqRow).bind('blur', function() { sc_gs_form_mtto_fechas_fecha_orden_imagenes__onblur(this, iSeqRow) })
                                                   .bind('change', function() { sc_gs_form_mtto_fechas_fecha_orden_imagenes__onchange(this, iSeqRow) })
                                                   .bind('focus', function() { sc_gs_form_mtto_fechas_fecha_orden_imagenes__onfocus(this, iSeqRow) });
  $('#id_sc_field_fecha_orden_interconsulta_' + iSeqRow).bind('blur', function() { sc_gs_form_mtto_fechas_fecha_orden_interconsulta__onblur(this, iSeqRow) })
                                                        .bind('change', function() { sc_gs_form_mtto_fechas_fecha_orden_interconsulta__onchange(this, iSeqRow) })
                                                        .bind('focus', function() { sc_gs_form_mtto_fechas_fecha_orden_interconsulta__onfocus(this, iSeqRow) });
  $('#id_sc_field_fecha_orden_paraclinicos_' + iSeqRow).bind('blur', function() { sc_gs_form_mtto_fechas_fecha_orden_paraclinicos__onblur(this, iSeqRow) })
                                                       .bind('change', function() { sc_gs_form_mtto_fechas_fecha_orden_paraclinicos__onchange(this, iSeqRow) })
                                                       .bind('focus', function() { sc_gs_form_mtto_fechas_fecha_orden_paraclinicos__onfocus(this, iSeqRow) });
  $('#id_sc_field_fecha_prescripcion_' + iSeqRow).bind('blur', function() { sc_gs_form_mtto_fechas_fecha_prescripcion__onblur(this, iSeqRow) })
                                                 .bind('change', function() { sc_gs_form_mtto_fechas_fecha_prescripcion__onchange(this, iSeqRow) })
                                                 .bind('focus', function() { sc_gs_form_mtto_fechas_fecha_prescripcion__onfocus(this, iSeqRow) });
  $('#id_sc_field_fecha_procedimientos_' + iSeqRow).bind('blur', function() { sc_gs_form_mtto_fechas_fecha_procedimientos__onblur(this, iSeqRow) })
                                                   .bind('change', function() { sc_gs_form_mtto_fechas_fecha_procedimientos__onchange(this, iSeqRow) })
                                                   .bind('focus', function() { sc_gs_form_mtto_fechas_fecha_procedimientos__onfocus(this, iSeqRow) });
  $('#id_sc_field_fecha_recomendacion_' + iSeqRow).bind('blur', function() { sc_gs_form_mtto_fechas_fecha_recomendacion__onblur(this, iSeqRow) })
                                                  .bind('change', function() { sc_gs_form_mtto_fechas_fecha_recomendacion__onchange(this, iSeqRow) })
                                                  .bind('focus', function() { sc_gs_form_mtto_fechas_fecha_recomendacion__onfocus(this, iSeqRow) });
} // scJQEventsAdd

function sc_gs_form_mtto_fechas_id_consulta__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_mtto_fechas_cita__onblur(oThis, iSeqRow) {
  do_ajax_gs_form_mtto_fechas_validate_cita_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_gs_form_mtto_fechas_cita__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  nm_check_insert(iSeqRow);
}

function sc_gs_form_mtto_fechas_cita__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_gs_form_mtto_fechas_consulta__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_mtto_fechas_control__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_mtto_fechas_fecha__onblur(oThis, iSeqRow) {
  do_ajax_gs_form_mtto_fechas_validate_fecha_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_gs_form_mtto_fechas_fecha__hora_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_mtto_fechas_validate_fecha_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_gs_form_mtto_fechas_fecha__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  nm_check_insert(iSeqRow);
}

function sc_gs_form_mtto_fechas_fecha__hora_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  nm_check_insert(iSeqRow);
}

function sc_gs_form_mtto_fechas_fecha__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_gs_form_mtto_fechas_fecha__hora_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_gs_form_mtto_fechas_departamento__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_mtto_fechas_ciudad__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_mtto_fechas_nombre_ac__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_mtto_fechas_parentesco_ac__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_mtto_fechas_responsable_ac__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_mtto_fechas_telefono_ac__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_mtto_fechas_codigo_consulta__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_mtto_fechas_finalidad_consulta__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_mtto_fechas_causa_externa__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_mtto_fechas_edad__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_mtto_fechas_motivo_consulta__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_mtto_fechas_enf_actual__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_mtto_fechas_origen_enfermedad__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_mtto_fechas_lab_tipo_consulta__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_mtto_fechas_lab_aptitud_especifica__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_mtto_fechas_lab_empresa__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_mtto_fechas_lab_cargo__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_mtto_fechas_temperatura__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_mtto_fechas_presion_sistolica__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_mtto_fechas_presion_diastolica__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_mtto_fechas_saturometria__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_mtto_fechas_frec_respiratoria__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_mtto_fechas_frec_cardiaca__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_mtto_fechas_talla__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_mtto_fechas_peso__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_mtto_fechas_imc__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_mtto_fechas_hallazgos__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_mtto_fechas_sist_osteo__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_mtto_fechas_sist_neuro__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_mtto_fechas_sist_respiratorio__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_mtto_fechas_sist_gastro__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_mtto_fechas_sist_cardio__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_mtto_fechas_sist_endo__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_mtto_fechas_sist_hema__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_mtto_fechas_sist_renal__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_mtto_fechas_sist_otros__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_mtto_fechas_analisis__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_mtto_fechas_recomendaciones__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_mtto_fechas_dias_incapacidad__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_mtto_fechas_fecha_incap__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_mtto_fechas_telemedicina__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_mtto_fechas_estado__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_mtto_fechas_id_portafolio__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_mtto_fechas_convenio__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_mtto_fechas_remision__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_mtto_fechas_fecha_agenda__onblur(oThis, iSeqRow) {
  do_ajax_gs_form_mtto_fechas_validate_fecha_agenda_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_gs_form_mtto_fechas_fecha_agenda__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  nm_check_insert(iSeqRow);
}

function sc_gs_form_mtto_fechas_fecha_agenda__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_gs_form_mtto_fechas_fecha_evolucion__onblur(oThis, iSeqRow) {
  do_ajax_gs_form_mtto_fechas_validate_fecha_evolucion_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_gs_form_mtto_fechas_fecha_evolucion__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  nm_check_insert(iSeqRow);
}

function sc_gs_form_mtto_fechas_fecha_evolucion__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_gs_form_mtto_fechas_fecha_orden_imagenes__onblur(oThis, iSeqRow) {
  do_ajax_gs_form_mtto_fechas_validate_fecha_orden_imagenes_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_gs_form_mtto_fechas_fecha_orden_imagenes__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  nm_check_insert(iSeqRow);
}

function sc_gs_form_mtto_fechas_fecha_orden_imagenes__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_gs_form_mtto_fechas_fecha_orden_interconsulta__onblur(oThis, iSeqRow) {
  do_ajax_gs_form_mtto_fechas_validate_fecha_orden_interconsulta_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_gs_form_mtto_fechas_fecha_orden_interconsulta__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  nm_check_insert(iSeqRow);
}

function sc_gs_form_mtto_fechas_fecha_orden_interconsulta__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_gs_form_mtto_fechas_fecha_orden_paraclinicos__onblur(oThis, iSeqRow) {
  do_ajax_gs_form_mtto_fechas_validate_fecha_orden_paraclinicos_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_gs_form_mtto_fechas_fecha_orden_paraclinicos__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  nm_check_insert(iSeqRow);
}

function sc_gs_form_mtto_fechas_fecha_orden_paraclinicos__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_gs_form_mtto_fechas_fecha_prescripcion__onblur(oThis, iSeqRow) {
  do_ajax_gs_form_mtto_fechas_validate_fecha_prescripcion_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_gs_form_mtto_fechas_fecha_prescripcion__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  nm_check_insert(iSeqRow);
}

function sc_gs_form_mtto_fechas_fecha_prescripcion__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_gs_form_mtto_fechas_fecha_procedimientos__onblur(oThis, iSeqRow) {
  do_ajax_gs_form_mtto_fechas_validate_fecha_procedimientos_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_gs_form_mtto_fechas_fecha_procedimientos__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  nm_check_insert(iSeqRow);
}

function sc_gs_form_mtto_fechas_fecha_procedimientos__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_gs_form_mtto_fechas_fecha_recomendacion__onblur(oThis, iSeqRow) {
  do_ajax_gs_form_mtto_fechas_validate_fecha_recomendacion_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_gs_form_mtto_fechas_fecha_recomendacion__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  nm_check_insert(iSeqRow);
}

function sc_gs_form_mtto_fechas_fecha_recomendacion__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function displayChange_block(block, status) {
	if ("0" == block) {
		displayChange_block_0(status);
	}
}

function displayChange_block_0(status) {
	displayChange_field("cita_", "", status);
	displayChange_field("fecha_agenda_", "", status);
	displayChange_field("fecha_", "", status);
	displayChange_field("fecha_evolucion_", "", status);
	displayChange_field("fecha_orden_imagenes_", "", status);
	displayChange_field("fecha_orden_interconsulta_", "", status);
	displayChange_field("fecha_orden_paraclinicos_", "", status);
	displayChange_field("fecha_prescripcion_", "", status);
	displayChange_field("fecha_procedimientos_", "", status);
	displayChange_field("fecha_recomendacion_", "", status);
}

function displayChange_row(row, status) {
	displayChange_field_cita_(row, status);
	displayChange_field_fecha_agenda_(row, status);
	displayChange_field_fecha_(row, status);
	displayChange_field_fecha_evolucion_(row, status);
	displayChange_field_fecha_orden_imagenes_(row, status);
	displayChange_field_fecha_orden_interconsulta_(row, status);
	displayChange_field_fecha_orden_paraclinicos_(row, status);
	displayChange_field_fecha_prescripcion_(row, status);
	displayChange_field_fecha_procedimientos_(row, status);
	displayChange_field_fecha_recomendacion_(row, status);
}

function displayChange_field(field, row, status) {
	if ("cita_" == field) {
		displayChange_field_cita_(row, status);
	}
	if ("fecha_agenda_" == field) {
		displayChange_field_fecha_agenda_(row, status);
	}
	if ("fecha_" == field) {
		displayChange_field_fecha_(row, status);
	}
	if ("fecha_evolucion_" == field) {
		displayChange_field_fecha_evolucion_(row, status);
	}
	if ("fecha_orden_imagenes_" == field) {
		displayChange_field_fecha_orden_imagenes_(row, status);
	}
	if ("fecha_orden_interconsulta_" == field) {
		displayChange_field_fecha_orden_interconsulta_(row, status);
	}
	if ("fecha_orden_paraclinicos_" == field) {
		displayChange_field_fecha_orden_paraclinicos_(row, status);
	}
	if ("fecha_prescripcion_" == field) {
		displayChange_field_fecha_prescripcion_(row, status);
	}
	if ("fecha_procedimientos_" == field) {
		displayChange_field_fecha_procedimientos_(row, status);
	}
	if ("fecha_recomendacion_" == field) {
		displayChange_field_fecha_recomendacion_(row, status);
	}
}

function displayChange_field_cita_(row, status) {
}

function displayChange_field_fecha_agenda_(row, status) {
}

function displayChange_field_fecha_(row, status) {
}

function displayChange_field_fecha_evolucion_(row, status) {
}

function displayChange_field_fecha_orden_imagenes_(row, status) {
}

function displayChange_field_fecha_orden_interconsulta_(row, status) {
}

function displayChange_field_fecha_orden_paraclinicos_(row, status) {
}

function displayChange_field_fecha_prescripcion_(row, status) {
}

function displayChange_field_fecha_procedimientos_(row, status) {
}

function displayChange_field_fecha_recomendacion_(row, status) {
}

function scRecreateSelect2() {
}
function scResetPagesDisplay() {
	$(".sc-form-page").show();
}

function scHidePage(pageNo) {
	$("#id_gs_form_mtto_fechas_form" + pageNo).hide();
}

function scCheckNoPageSelected() {
	if (!$(".sc-form-page").filter(".scTabActive").filter(":visible").length) {
		var inactiveTabs = $(".sc-form-page").filter(".scTabInactive").filter(":visible");
		if (inactiveTabs.length) {
			var tabNo = $(inactiveTabs[0]).attr("id").substr(27);
		}
	}
}
<?php

$formWidthCorrection = '';
if (false !== strpos($this->Ini->form_table_width, 'calc')) {
	$formWidthCalc = substr($this->Ini->form_table_width, strpos($this->Ini->form_table_width, '(') + 1);
	$formWidthCalc = substr($formWidthCalc, 0, strpos($formWidthCalc, ')'));
	$formWidthParts = explode(' ', $formWidthCalc);
	if (3 == count($formWidthParts) && 'px' == substr($formWidthParts[2], -2)) {
		$formWidthParts[2] = substr($formWidthParts[2], 0, -2) / 2;
		$formWidthCorrection = $formWidthParts[1] . ' ' . $formWidthParts[2];
	}
}

?>

$(window).scroll(function() {
	scSetFixedHeaders();
});

var rerunHeaderDisplay = 1;

function scSetFixedHeaders(forceDisplay) {
	if (null == forceDisplay) {
		forceDisplay = false;
	}
	var divScroll, formHeaders, headerPlaceholder;
	formHeaders = scGetHeaderRow();
	headerPlaceholder = $("#sc-id-fixedheaders-placeholder");
	if (!formHeaders) {
		headerPlaceholder.hide();
	}
	else {
		if (scIsHeaderVisible(formHeaders)) {
			headerPlaceholder.hide();
		}
		else {
			if (!headerPlaceholder.filter(":visible").length || forceDisplay) {
				scSetFixedHeadersContents(formHeaders, headerPlaceholder);
				scSetFixedHeadersSize(formHeaders);
				headerPlaceholder.show();
			}
			scSetFixedHeadersPosition(formHeaders, headerPlaceholder);
			if (0 < rerunHeaderDisplay) {
				rerunHeaderDisplay--;
				setTimeout(function() {
					scSetFixedHeadersContents(formHeaders, headerPlaceholder);
					scSetFixedHeadersSize(formHeaders);
					headerPlaceholder.show();
					scSetFixedHeadersPosition(formHeaders, headerPlaceholder);
				}, 5);
			}
		}
	}
}

function scSetFixedHeadersPosition(formHeaders, headerPlaceholder) {
	if (formHeaders) {
		headerPlaceholder.css({"top": 0<?php echo $formWidthCorrection ?>, "left": (Math.floor(formHeaders.offset().left) - $(document).scrollLeft()<?php echo $formWidthCorrection ?>) + "px"});
	}
}

function scIsHeaderVisible(formHeaders) {
	if (typeof(scIsHeaderVisibleMobile) === typeof(function(){})) { return scIsHeaderVisibleMobile(formHeaders); }
	return formHeaders.offset().top > $(document).scrollTop();
}

function scGetHeaderRow() {
	var formHeaders = $(".sc-ui-header-row").filter(":visible");
	if (!formHeaders.length) {
		formHeaders = false;
	}
	return formHeaders;
}

function scSetFixedHeadersContents(formHeaders, headerPlaceholder) {
	var i, htmlContent;
	htmlContent = "<table id=\"sc-id-fixed-headers\" class=\"scFormTable\">";
	for (i = 0; i < formHeaders.length; i++) {
		htmlContent += "<tr class=\"scFormLabelOddMult\" id=\"sc-id-headers-row-" + i + "\">" + $(formHeaders[i]).html() + "</tr>";
	}
	htmlContent += "</table>";
	headerPlaceholder.html(htmlContent);
}

function scSetFixedHeadersSize(formHeaders) {
	var i, j, headerColumns, formColumns, cellHeight, cellWidth, tableOriginal, tableHeaders;
	tableOriginal = $("#hidden_bloco_0");
	tableHeaders = document.getElementById("sc-id-fixed-headers");
	$(tableHeaders).css("width", $(tableOriginal).outerWidth());
	for (i = 0; i < formHeaders.length; i++) {
		headerColumns = $("#sc-id-fixed-headers-row-" + i).find("td");
		formColumns = $(formHeaders[i]).find("td");
		for (j = 0; j < formColumns.length; j++) {
			if (window.getComputedStyle(formColumns[j])) {
				cellWidth = window.getComputedStyle(formColumns[j]).width;
				cellHeight = window.getComputedStyle(formColumns[j]).height;
			}
			else {
				cellWidth = $(formColumns[j]).width() + "px";
				cellHeight = $(formColumns[j]).height() + "px";
			}
			$(headerColumns[j]).css({
				"width": cellWidth,
				"height": cellHeight
			});
		}
	}
}
var sc_jq_calendar_value = {};

function scJQCalendarAdd(iSeqRow) {
  $("#id_sc_field_fecha_" + iSeqRow).datepicker({
    beforeShow: function(input, inst) {
      var $oField = $(this),
          aParts  = $oField.val().split(" "),
          sTime   = "";
      sc_jq_calendar_value["#id_sc_field_fecha_" + iSeqRow] = $oField.val();
      if (2 == aParts.length) {
        sTime = " " + aParts[1];
      }
      if ('' == sTime || ' ' == sTime) {
        sTime = ' <?php echo $this->jqueryCalendarTimeStart($this->field_config['fecha_']['date_format']); ?>';
      }
      $oField.datepicker("option", "dateFormat", "<?php echo $this->jqueryCalendarDtFormat("" . str_replace(array('/', 'aaaa', 'hh', 'ii', 'ss', ':', ';', $_SESSION['scriptcase']['reg_conf']['date_sep'], $_SESSION['scriptcase']['reg_conf']['time_sep']), array('', 'yyyy', '','','', '', '', '', ''), $this->field_config['fecha_']['date_format']) . "", "" . $_SESSION['scriptcase']['reg_conf']['date_sep'] . ""); ?>" + sTime);
    },
    onClose: function(dateText, inst) {
      do_ajax_gs_form_mtto_fechas_validate_fecha_(iSeqRow);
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
    dateFormat: "<?php echo $this->jqueryCalendarDtFormat("" . str_replace(array('/', 'aaaa', 'hh', 'ii', 'ss', ':', ';', $_SESSION['scriptcase']['reg_conf']['date_sep'], $_SESSION['scriptcase']['reg_conf']['time_sep']), array('', 'yyyy', '','','', '', '', '', ''), $this->field_config['fecha_']['date_format']) . "", "" . $_SESSION['scriptcase']['reg_conf']['date_sep'] . ""); ?>",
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
  $("#id_sc_field_fecha_incap_" + iSeqRow).datepicker({
    beforeShow: function(input, inst) {
      var $oField = $(this),
          aParts  = $oField.val().split(" "),
          sTime   = "";
      sc_jq_calendar_value["#id_sc_field_fecha_incap_" + iSeqRow] = $oField.val();
    },
    onClose: function(dateText, inst) {
      do_ajax_gs_form_mtto_fechas_validate_fecha_incap_(iSeqRow);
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
    dateFormat: "<?php echo $this->jqueryCalendarDtFormat("" . str_replace(array('/', 'aaaa', $_SESSION['scriptcase']['reg_conf']['date_sep']), array('', 'yyyy', ''), $this->field_config['fecha_incap_']['date_format']) . "", "" . $_SESSION['scriptcase']['reg_conf']['date_sep'] . ""); ?>",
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
                         $(t).html("<a href=\"javascript:nm_mostra_doc('0', '"+rs2+"', 'gs_form_mtto_fechas')\">"+$('#id_read_on_'+field+iSeqRow).text()+"</a>");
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
});

function scJQSelect2Add(seqRow, specificField) {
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

