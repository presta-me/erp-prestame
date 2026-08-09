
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
  scEventControl_data["ocupacion_anterior" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["exposicion_ruido" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["antiguedad_anterior" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["utilizaba_proteccion" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["tipo_proteccion" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["motivo_evaluacion" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["ocupacion_actual" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["antiguedad_actual" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["elementos_proteccion" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["frecuecia_proteccion" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["proteccion_texto" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["factores_riesgo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["otro_riesgo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["frecuencia_riesgo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["solventes_organicos" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["soventes_otros" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["quimicos_industriales" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["industriales_otros" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["antecedentes_morbidos" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["antecedentes_otologicos" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["audiometrias_anteriores" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["audiometria_ago" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["resultado_audiometria" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["detalle_audiometria" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["otoscopia_derecho_mt" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["otoscopia_derecho_cae" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["otoscopia_izquierdo_mt" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["otoscopia_izquierdo_cae" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["impresion_diagnostica" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["texto_diagnostico" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["impresion_diagnostica_i" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["texto_diagnostico_i" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["conducta" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["ocupacion_anterior" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["ocupacion_anterior" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["exposicion_ruido" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["exposicion_ruido" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["antiguedad_anterior" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["antiguedad_anterior" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["utilizaba_proteccion" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["utilizaba_proteccion" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["tipo_proteccion" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tipo_proteccion" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["motivo_evaluacion" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["motivo_evaluacion" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["ocupacion_actual" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["ocupacion_actual" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["antiguedad_actual" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["antiguedad_actual" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["elementos_proteccion" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["elementos_proteccion" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["frecuecia_proteccion" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["frecuecia_proteccion" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["proteccion_texto" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["proteccion_texto" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["factores_riesgo" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["factores_riesgo" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["otro_riesgo" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["otro_riesgo" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["frecuencia_riesgo" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["frecuencia_riesgo" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["solventes_organicos" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["solventes_organicos" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["soventes_otros" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["soventes_otros" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["quimicos_industriales" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["quimicos_industriales" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["industriales_otros" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["industriales_otros" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["antecedentes_morbidos" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["antecedentes_morbidos" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["antecedentes_otologicos" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["antecedentes_otologicos" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["audiometrias_anteriores" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["audiometrias_anteriores" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["audiometria_ago" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["audiometria_ago" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["resultado_audiometria" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["resultado_audiometria" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["detalle_audiometria" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["detalle_audiometria" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["otoscopia_derecho_mt" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["otoscopia_derecho_mt" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["otoscopia_derecho_cae" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["otoscopia_derecho_cae" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["otoscopia_izquierdo_mt" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["otoscopia_izquierdo_mt" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["otoscopia_izquierdo_cae" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["otoscopia_izquierdo_cae" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["impresion_diagnostica" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["impresion_diagnostica" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["texto_diagnostico" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["texto_diagnostico" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["impresion_diagnostica_i" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["impresion_diagnostica_i" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["texto_diagnostico_i" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["texto_diagnostico_i" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["conducta" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["conducta" + iSeqRow]["change"]) {
    return true;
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
  $('#id_sc_field_id_audio' + iSeqRow).bind('change', function() { sc_gs_form_audio_id_audio_onchange(this, iSeqRow) });
  $('#id_sc_field_cita' + iSeqRow).bind('change', function() { sc_gs_form_audio_cita_onchange(this, iSeqRow) });
  $('#id_sc_field_consulta' + iSeqRow).bind('change', function() { sc_gs_form_audio_consulta_onchange(this, iSeqRow) });
  $('#id_sc_field_control' + iSeqRow).bind('change', function() { sc_gs_form_audio_control_onchange(this, iSeqRow) });
  $('#id_sc_field_ocupacion_anterior' + iSeqRow).bind('blur', function() { sc_gs_form_audio_ocupacion_anterior_onblur(this, iSeqRow) })
                                                .bind('change', function() { sc_gs_form_audio_ocupacion_anterior_onchange(this, iSeqRow) })
                                                .bind('focus', function() { sc_gs_form_audio_ocupacion_anterior_onfocus(this, iSeqRow) });
  $('#id_sc_field_exposicion_ruido' + iSeqRow).bind('blur', function() { sc_gs_form_audio_exposicion_ruido_onblur(this, iSeqRow) })
                                              .bind('change', function() { sc_gs_form_audio_exposicion_ruido_onchange(this, iSeqRow) })
                                              .bind('focus', function() { sc_gs_form_audio_exposicion_ruido_onfocus(this, iSeqRow) });
  $('#id_sc_field_antiguedad_anterior' + iSeqRow).bind('blur', function() { sc_gs_form_audio_antiguedad_anterior_onblur(this, iSeqRow) })
                                                 .bind('change', function() { sc_gs_form_audio_antiguedad_anterior_onchange(this, iSeqRow) })
                                                 .bind('focus', function() { sc_gs_form_audio_antiguedad_anterior_onfocus(this, iSeqRow) });
  $('#id_sc_field_utilizaba_proteccion' + iSeqRow).bind('blur', function() { sc_gs_form_audio_utilizaba_proteccion_onblur(this, iSeqRow) })
                                                  .bind('change', function() { sc_gs_form_audio_utilizaba_proteccion_onchange(this, iSeqRow) })
                                                  .bind('focus', function() { sc_gs_form_audio_utilizaba_proteccion_onfocus(this, iSeqRow) });
  $('#id_sc_field_tipo_proteccion' + iSeqRow).bind('blur', function() { sc_gs_form_audio_tipo_proteccion_onblur(this, iSeqRow) })
                                             .bind('change', function() { sc_gs_form_audio_tipo_proteccion_onchange(this, iSeqRow) })
                                             .bind('focus', function() { sc_gs_form_audio_tipo_proteccion_onfocus(this, iSeqRow) });
  $('#id_sc_field_motivo_evaluacion' + iSeqRow).bind('blur', function() { sc_gs_form_audio_motivo_evaluacion_onblur(this, iSeqRow) })
                                               .bind('change', function() { sc_gs_form_audio_motivo_evaluacion_onchange(this, iSeqRow) })
                                               .bind('focus', function() { sc_gs_form_audio_motivo_evaluacion_onfocus(this, iSeqRow) });
  $('#id_sc_field_ocupacion_actual' + iSeqRow).bind('blur', function() { sc_gs_form_audio_ocupacion_actual_onblur(this, iSeqRow) })
                                              .bind('change', function() { sc_gs_form_audio_ocupacion_actual_onchange(this, iSeqRow) })
                                              .bind('focus', function() { sc_gs_form_audio_ocupacion_actual_onfocus(this, iSeqRow) });
  $('#id_sc_field_antiguedad_actual' + iSeqRow).bind('blur', function() { sc_gs_form_audio_antiguedad_actual_onblur(this, iSeqRow) })
                                               .bind('change', function() { sc_gs_form_audio_antiguedad_actual_onchange(this, iSeqRow) })
                                               .bind('focus', function() { sc_gs_form_audio_antiguedad_actual_onfocus(this, iSeqRow) });
  $('#id_sc_field_elementos_proteccion' + iSeqRow).bind('blur', function() { sc_gs_form_audio_elementos_proteccion_onblur(this, iSeqRow) })
                                                  .bind('change', function() { sc_gs_form_audio_elementos_proteccion_onchange(this, iSeqRow) })
                                                  .bind('focus', function() { sc_gs_form_audio_elementos_proteccion_onfocus(this, iSeqRow) });
  $('#id_sc_field_frecuecia_proteccion' + iSeqRow).bind('blur', function() { sc_gs_form_audio_frecuecia_proteccion_onblur(this, iSeqRow) })
                                                  .bind('change', function() { sc_gs_form_audio_frecuecia_proteccion_onchange(this, iSeqRow) })
                                                  .bind('focus', function() { sc_gs_form_audio_frecuecia_proteccion_onfocus(this, iSeqRow) });
  $('#id_sc_field_proteccion_texto' + iSeqRow).bind('blur', function() { sc_gs_form_audio_proteccion_texto_onblur(this, iSeqRow) })
                                              .bind('change', function() { sc_gs_form_audio_proteccion_texto_onchange(this, iSeqRow) })
                                              .bind('focus', function() { sc_gs_form_audio_proteccion_texto_onfocus(this, iSeqRow) });
  $('#id_sc_field_factores_riesgo' + iSeqRow).bind('blur', function() { sc_gs_form_audio_factores_riesgo_onblur(this, iSeqRow) })
                                             .bind('change', function() { sc_gs_form_audio_factores_riesgo_onchange(this, iSeqRow) })
                                             .bind('focus', function() { sc_gs_form_audio_factores_riesgo_onfocus(this, iSeqRow) });
  $('#id_sc_field_otro_riesgo' + iSeqRow).bind('blur', function() { sc_gs_form_audio_otro_riesgo_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_gs_form_audio_otro_riesgo_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_gs_form_audio_otro_riesgo_onfocus(this, iSeqRow) });
  $('#id_sc_field_frecuencia_riesgo' + iSeqRow).bind('blur', function() { sc_gs_form_audio_frecuencia_riesgo_onblur(this, iSeqRow) })
                                               .bind('change', function() { sc_gs_form_audio_frecuencia_riesgo_onchange(this, iSeqRow) })
                                               .bind('focus', function() { sc_gs_form_audio_frecuencia_riesgo_onfocus(this, iSeqRow) });
  $('#id_sc_field_solventes_organicos' + iSeqRow).bind('blur', function() { sc_gs_form_audio_solventes_organicos_onblur(this, iSeqRow) })
                                                 .bind('change', function() { sc_gs_form_audio_solventes_organicos_onchange(this, iSeqRow) })
                                                 .bind('focus', function() { sc_gs_form_audio_solventes_organicos_onfocus(this, iSeqRow) });
  $('#id_sc_field_soventes_otros' + iSeqRow).bind('blur', function() { sc_gs_form_audio_soventes_otros_onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_gs_form_audio_soventes_otros_onchange(this, iSeqRow) })
                                            .bind('focus', function() { sc_gs_form_audio_soventes_otros_onfocus(this, iSeqRow) });
  $('#id_sc_field_quimicos_industriales' + iSeqRow).bind('blur', function() { sc_gs_form_audio_quimicos_industriales_onblur(this, iSeqRow) })
                                                   .bind('change', function() { sc_gs_form_audio_quimicos_industriales_onchange(this, iSeqRow) })
                                                   .bind('focus', function() { sc_gs_form_audio_quimicos_industriales_onfocus(this, iSeqRow) });
  $('#id_sc_field_industriales_otros' + iSeqRow).bind('blur', function() { sc_gs_form_audio_industriales_otros_onblur(this, iSeqRow) })
                                                .bind('change', function() { sc_gs_form_audio_industriales_otros_onchange(this, iSeqRow) })
                                                .bind('focus', function() { sc_gs_form_audio_industriales_otros_onfocus(this, iSeqRow) });
  $('#id_sc_field_antecedentes_morbidos' + iSeqRow).bind('blur', function() { sc_gs_form_audio_antecedentes_morbidos_onblur(this, iSeqRow) })
                                                   .bind('change', function() { sc_gs_form_audio_antecedentes_morbidos_onchange(this, iSeqRow) })
                                                   .bind('focus', function() { sc_gs_form_audio_antecedentes_morbidos_onfocus(this, iSeqRow) });
  $('#id_sc_field_antecedentes_otologicos' + iSeqRow).bind('blur', function() { sc_gs_form_audio_antecedentes_otologicos_onblur(this, iSeqRow) })
                                                     .bind('change', function() { sc_gs_form_audio_antecedentes_otologicos_onchange(this, iSeqRow) })
                                                     .bind('focus', function() { sc_gs_form_audio_antecedentes_otologicos_onfocus(this, iSeqRow) });
  $('#id_sc_field_audiometrias_anteriores' + iSeqRow).bind('blur', function() { sc_gs_form_audio_audiometrias_anteriores_onblur(this, iSeqRow) })
                                                     .bind('change', function() { sc_gs_form_audio_audiometrias_anteriores_onchange(this, iSeqRow) })
                                                     .bind('focus', function() { sc_gs_form_audio_audiometrias_anteriores_onfocus(this, iSeqRow) });
  $('#id_sc_field_audiometria_ago' + iSeqRow).bind('blur', function() { sc_gs_form_audio_audiometria_ago_onblur(this, iSeqRow) })
                                             .bind('change', function() { sc_gs_form_audio_audiometria_ago_onchange(this, iSeqRow) })
                                             .bind('focus', function() { sc_gs_form_audio_audiometria_ago_onfocus(this, iSeqRow) });
  $('#id_sc_field_resultado_audiometria' + iSeqRow).bind('blur', function() { sc_gs_form_audio_resultado_audiometria_onblur(this, iSeqRow) })
                                                   .bind('change', function() { sc_gs_form_audio_resultado_audiometria_onchange(this, iSeqRow) })
                                                   .bind('focus', function() { sc_gs_form_audio_resultado_audiometria_onfocus(this, iSeqRow) });
  $('#id_sc_field_detalle_audiometria' + iSeqRow).bind('blur', function() { sc_gs_form_audio_detalle_audiometria_onblur(this, iSeqRow) })
                                                 .bind('change', function() { sc_gs_form_audio_detalle_audiometria_onchange(this, iSeqRow) })
                                                 .bind('focus', function() { sc_gs_form_audio_detalle_audiometria_onfocus(this, iSeqRow) });
  $('#id_sc_field_otoscopia_derecho_mt' + iSeqRow).bind('blur', function() { sc_gs_form_audio_otoscopia_derecho_mt_onblur(this, iSeqRow) })
                                                  .bind('change', function() { sc_gs_form_audio_otoscopia_derecho_mt_onchange(this, iSeqRow) })
                                                  .bind('focus', function() { sc_gs_form_audio_otoscopia_derecho_mt_onfocus(this, iSeqRow) });
  $('#id_sc_field_otoscopia_derecho_cae' + iSeqRow).bind('blur', function() { sc_gs_form_audio_otoscopia_derecho_cae_onblur(this, iSeqRow) })
                                                   .bind('change', function() { sc_gs_form_audio_otoscopia_derecho_cae_onchange(this, iSeqRow) })
                                                   .bind('focus', function() { sc_gs_form_audio_otoscopia_derecho_cae_onfocus(this, iSeqRow) });
  $('#id_sc_field_otoscopia_izquierdo_mt' + iSeqRow).bind('blur', function() { sc_gs_form_audio_otoscopia_izquierdo_mt_onblur(this, iSeqRow) })
                                                    .bind('change', function() { sc_gs_form_audio_otoscopia_izquierdo_mt_onchange(this, iSeqRow) })
                                                    .bind('focus', function() { sc_gs_form_audio_otoscopia_izquierdo_mt_onfocus(this, iSeqRow) });
  $('#id_sc_field_otoscopia_izquierdo_cae' + iSeqRow).bind('blur', function() { sc_gs_form_audio_otoscopia_izquierdo_cae_onblur(this, iSeqRow) })
                                                     .bind('change', function() { sc_gs_form_audio_otoscopia_izquierdo_cae_onchange(this, iSeqRow) })
                                                     .bind('focus', function() { sc_gs_form_audio_otoscopia_izquierdo_cae_onfocus(this, iSeqRow) });
  $('#id_sc_field_impresion_diagnostica' + iSeqRow).bind('blur', function() { sc_gs_form_audio_impresion_diagnostica_onblur(this, iSeqRow) })
                                                   .bind('change', function() { sc_gs_form_audio_impresion_diagnostica_onchange(this, iSeqRow) })
                                                   .bind('focus', function() { sc_gs_form_audio_impresion_diagnostica_onfocus(this, iSeqRow) });
  $('#id_sc_field_impresion_diagnostica_i' + iSeqRow).bind('blur', function() { sc_gs_form_audio_impresion_diagnostica_i_onblur(this, iSeqRow) })
                                                     .bind('change', function() { sc_gs_form_audio_impresion_diagnostica_i_onchange(this, iSeqRow) })
                                                     .bind('focus', function() { sc_gs_form_audio_impresion_diagnostica_i_onfocus(this, iSeqRow) });
  $('#id_sc_field_texto_diagnostico' + iSeqRow).bind('blur', function() { sc_gs_form_audio_texto_diagnostico_onblur(this, iSeqRow) })
                                               .bind('change', function() { sc_gs_form_audio_texto_diagnostico_onchange(this, iSeqRow) })
                                               .bind('focus', function() { sc_gs_form_audio_texto_diagnostico_onfocus(this, iSeqRow) });
  $('#id_sc_field_texto_diagnostico_i' + iSeqRow).bind('blur', function() { sc_gs_form_audio_texto_diagnostico_i_onblur(this, iSeqRow) })
                                                 .bind('change', function() { sc_gs_form_audio_texto_diagnostico_i_onchange(this, iSeqRow) })
                                                 .bind('focus', function() { sc_gs_form_audio_texto_diagnostico_i_onfocus(this, iSeqRow) });
  $('#id_sc_field_conducta' + iSeqRow).bind('blur', function() { sc_gs_form_audio_conducta_onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_gs_form_audio_conducta_onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_gs_form_audio_conducta_onfocus(this, iSeqRow) });
  $('.sc-ui-radio-exposicion_ruido' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-radio-utilizaba_proteccion' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-checkbox-motivo_evaluacion' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-checkbox-elementos_proteccion' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-radio-frecuecia_proteccion' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-checkbox-factores_riesgo' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-checkbox-solventes_organicos' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-checkbox-quimicos_industriales' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-checkbox-antecedentes_morbidos' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-checkbox-antecedentes_otologicos' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-radio-audiometrias_anteriores' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-radio-resultado_audiometria' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-radio-otoscopia_derecho_mt' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-radio-otoscopia_derecho_cae' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-radio-otoscopia_izquierdo_mt' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-radio-otoscopia_izquierdo_cae' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-radio-impresion_diagnostica' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-radio-impresion_diagnostica_i' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-checkbox-conducta' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
} // scJQEventsAdd

function sc_gs_form_audio_id_audio_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_audio_cita_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_audio_consulta_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_audio_control_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_audio_ocupacion_anterior_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_audio_validate_ocupacion_anterior();
  scCssBlur(oThis);
}

function sc_gs_form_audio_ocupacion_anterior_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_audio_ocupacion_anterior_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_audio_exposicion_ruido_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_audio_validate_exposicion_ruido();
  scCssBlur(oThis);
}

function sc_gs_form_audio_exposicion_ruido_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_audio_exposicion_ruido_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_audio_antiguedad_anterior_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_audio_validate_antiguedad_anterior();
  scCssBlur(oThis);
}

function sc_gs_form_audio_antiguedad_anterior_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_audio_antiguedad_anterior_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_audio_utilizaba_proteccion_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_audio_validate_utilizaba_proteccion();
  scCssBlur(oThis);
}

function sc_gs_form_audio_utilizaba_proteccion_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_audio_utilizaba_proteccion_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_audio_tipo_proteccion_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_audio_validate_tipo_proteccion();
  scCssBlur(oThis);
}

function sc_gs_form_audio_tipo_proteccion_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_audio_tipo_proteccion_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_audio_motivo_evaluacion_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_audio_validate_motivo_evaluacion();
  scCssBlur(oThis);
}

function sc_gs_form_audio_motivo_evaluacion_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_audio_motivo_evaluacion_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_audio_ocupacion_actual_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_audio_validate_ocupacion_actual();
  scCssBlur(oThis);
}

function sc_gs_form_audio_ocupacion_actual_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_audio_ocupacion_actual_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_audio_antiguedad_actual_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_audio_validate_antiguedad_actual();
  scCssBlur(oThis);
}

function sc_gs_form_audio_antiguedad_actual_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_audio_antiguedad_actual_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_audio_elementos_proteccion_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_audio_validate_elementos_proteccion();
  scCssBlur(oThis);
}

function sc_gs_form_audio_elementos_proteccion_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_audio_elementos_proteccion_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_audio_frecuecia_proteccion_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_audio_validate_frecuecia_proteccion();
  scCssBlur(oThis);
}

function sc_gs_form_audio_frecuecia_proteccion_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_audio_frecuecia_proteccion_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_audio_proteccion_texto_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_audio_validate_proteccion_texto();
  scCssBlur(oThis);
}

function sc_gs_form_audio_proteccion_texto_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_audio_proteccion_texto_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_audio_factores_riesgo_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_audio_validate_factores_riesgo();
  scCssBlur(oThis);
}

function sc_gs_form_audio_factores_riesgo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_audio_factores_riesgo_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_audio_otro_riesgo_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_audio_validate_otro_riesgo();
  scCssBlur(oThis);
}

function sc_gs_form_audio_otro_riesgo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_audio_otro_riesgo_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_audio_frecuencia_riesgo_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_audio_validate_frecuencia_riesgo();
  scCssBlur(oThis);
}

function sc_gs_form_audio_frecuencia_riesgo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_audio_frecuencia_riesgo_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_audio_solventes_organicos_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_audio_validate_solventes_organicos();
  scCssBlur(oThis);
}

function sc_gs_form_audio_solventes_organicos_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_audio_solventes_organicos_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_audio_soventes_otros_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_audio_validate_soventes_otros();
  scCssBlur(oThis);
}

function sc_gs_form_audio_soventes_otros_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_audio_soventes_otros_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_audio_quimicos_industriales_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_audio_validate_quimicos_industriales();
  scCssBlur(oThis);
}

function sc_gs_form_audio_quimicos_industriales_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_audio_quimicos_industriales_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_audio_industriales_otros_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_audio_validate_industriales_otros();
  scCssBlur(oThis);
}

function sc_gs_form_audio_industriales_otros_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_audio_industriales_otros_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_audio_antecedentes_morbidos_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_audio_validate_antecedentes_morbidos();
  scCssBlur(oThis);
}

function sc_gs_form_audio_antecedentes_morbidos_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_audio_antecedentes_morbidos_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_audio_antecedentes_otologicos_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_audio_validate_antecedentes_otologicos();
  scCssBlur(oThis);
}

function sc_gs_form_audio_antecedentes_otologicos_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_audio_antecedentes_otologicos_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_audio_audiometrias_anteriores_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_audio_validate_audiometrias_anteriores();
  scCssBlur(oThis);
}

function sc_gs_form_audio_audiometrias_anteriores_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_audio_audiometrias_anteriores_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_audio_audiometria_ago_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_audio_validate_audiometria_ago();
  scCssBlur(oThis);
}

function sc_gs_form_audio_audiometria_ago_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_audio_audiometria_ago_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_audio_resultado_audiometria_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_audio_validate_resultado_audiometria();
  scCssBlur(oThis);
}

function sc_gs_form_audio_resultado_audiometria_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_audio_resultado_audiometria_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_audio_detalle_audiometria_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_audio_validate_detalle_audiometria();
  scCssBlur(oThis);
}

function sc_gs_form_audio_detalle_audiometria_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_audio_detalle_audiometria_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_audio_otoscopia_derecho_mt_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_audio_validate_otoscopia_derecho_mt();
  scCssBlur(oThis);
}

function sc_gs_form_audio_otoscopia_derecho_mt_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_audio_otoscopia_derecho_mt_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_audio_otoscopia_derecho_cae_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_audio_validate_otoscopia_derecho_cae();
  scCssBlur(oThis);
}

function sc_gs_form_audio_otoscopia_derecho_cae_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_audio_otoscopia_derecho_cae_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_audio_otoscopia_izquierdo_mt_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_audio_validate_otoscopia_izquierdo_mt();
  scCssBlur(oThis);
}

function sc_gs_form_audio_otoscopia_izquierdo_mt_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_audio_otoscopia_izquierdo_mt_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_audio_otoscopia_izquierdo_cae_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_audio_validate_otoscopia_izquierdo_cae();
  scCssBlur(oThis);
}

function sc_gs_form_audio_otoscopia_izquierdo_cae_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_audio_otoscopia_izquierdo_cae_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_audio_impresion_diagnostica_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_audio_validate_impresion_diagnostica();
  scCssBlur(oThis);
}

function sc_gs_form_audio_impresion_diagnostica_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_audio_impresion_diagnostica_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_audio_impresion_diagnostica_i_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_audio_validate_impresion_diagnostica_i();
  scCssBlur(oThis);
}

function sc_gs_form_audio_impresion_diagnostica_i_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_audio_impresion_diagnostica_i_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_audio_texto_diagnostico_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_audio_validate_texto_diagnostico();
  scCssBlur(oThis);
}

function sc_gs_form_audio_texto_diagnostico_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_audio_texto_diagnostico_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_audio_texto_diagnostico_i_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_audio_validate_texto_diagnostico_i();
  scCssBlur(oThis);
}

function sc_gs_form_audio_texto_diagnostico_i_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_audio_texto_diagnostico_i_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_audio_conducta_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_audio_validate_conducta();
  scCssBlur(oThis);
}

function sc_gs_form_audio_conducta_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_audio_conducta_onfocus(oThis, iSeqRow) {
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
	if ("8" == block) {
		displayChange_block_8(status);
	}
	if ("9" == block) {
		displayChange_block_9(status);
	}
	if ("10" == block) {
		displayChange_block_10(status);
	}
}

function displayChange_block_0(status) {
	displayChange_field("ocupacion_anterior", "", status);
	displayChange_field("exposicion_ruido", "", status);
	displayChange_field("antiguedad_anterior", "", status);
	displayChange_field("utilizaba_proteccion", "", status);
	displayChange_field("tipo_proteccion", "", status);
}

function displayChange_block_1(status) {
	displayChange_field("motivo_evaluacion", "", status);
}

function displayChange_block_2(status) {
	displayChange_field("ocupacion_actual", "", status);
	displayChange_field("antiguedad_actual", "", status);
}

function displayChange_block_3(status) {
	displayChange_field("elementos_proteccion", "", status);
}

function displayChange_block_4(status) {
	displayChange_field("frecuecia_proteccion", "", status);
	displayChange_field("proteccion_texto", "", status);
}

function displayChange_block_5(status) {
	displayChange_field("factores_riesgo", "", status);
	displayChange_field("otro_riesgo", "", status);
	displayChange_field("frecuencia_riesgo", "", status);
}

function displayChange_block_6(status) {
	displayChange_field("solventes_organicos", "", status);
	displayChange_field("soventes_otros", "", status);
	displayChange_field("quimicos_industriales", "", status);
	displayChange_field("industriales_otros", "", status);
}

function displayChange_block_7(status) {
	displayChange_field("antecedentes_morbidos", "", status);
	displayChange_field("antecedentes_otologicos", "", status);
}

function displayChange_block_8(status) {
	displayChange_field("audiometrias_anteriores", "", status);
	displayChange_field("audiometria_ago", "", status);
	displayChange_field("resultado_audiometria", "", status);
	displayChange_field("detalle_audiometria", "", status);
}

function displayChange_block_9(status) {
	displayChange_field("otoscopia_derecho_mt", "", status);
	displayChange_field("otoscopia_derecho_cae", "", status);
	displayChange_field("otoscopia_izquierdo_mt", "", status);
	displayChange_field("otoscopia_izquierdo_cae", "", status);
}

function displayChange_block_10(status) {
	displayChange_field("impresion_diagnostica", "", status);
	displayChange_field("texto_diagnostico", "", status);
	displayChange_field("impresion_diagnostica_i", "", status);
	displayChange_field("texto_diagnostico_i", "", status);
	displayChange_field("conducta", "", status);
}

function displayChange_row(row, status) {
	displayChange_field_ocupacion_anterior(row, status);
	displayChange_field_exposicion_ruido(row, status);
	displayChange_field_antiguedad_anterior(row, status);
	displayChange_field_utilizaba_proteccion(row, status);
	displayChange_field_tipo_proteccion(row, status);
	displayChange_field_motivo_evaluacion(row, status);
	displayChange_field_ocupacion_actual(row, status);
	displayChange_field_antiguedad_actual(row, status);
	displayChange_field_elementos_proteccion(row, status);
	displayChange_field_frecuecia_proteccion(row, status);
	displayChange_field_proteccion_texto(row, status);
	displayChange_field_factores_riesgo(row, status);
	displayChange_field_otro_riesgo(row, status);
	displayChange_field_frecuencia_riesgo(row, status);
	displayChange_field_solventes_organicos(row, status);
	displayChange_field_soventes_otros(row, status);
	displayChange_field_quimicos_industriales(row, status);
	displayChange_field_industriales_otros(row, status);
	displayChange_field_antecedentes_morbidos(row, status);
	displayChange_field_antecedentes_otologicos(row, status);
	displayChange_field_audiometrias_anteriores(row, status);
	displayChange_field_audiometria_ago(row, status);
	displayChange_field_resultado_audiometria(row, status);
	displayChange_field_detalle_audiometria(row, status);
	displayChange_field_otoscopia_derecho_mt(row, status);
	displayChange_field_otoscopia_derecho_cae(row, status);
	displayChange_field_otoscopia_izquierdo_mt(row, status);
	displayChange_field_otoscopia_izquierdo_cae(row, status);
	displayChange_field_impresion_diagnostica(row, status);
	displayChange_field_texto_diagnostico(row, status);
	displayChange_field_impresion_diagnostica_i(row, status);
	displayChange_field_texto_diagnostico_i(row, status);
	displayChange_field_conducta(row, status);
}

function displayChange_field(field, row, status) {
	if ("ocupacion_anterior" == field) {
		displayChange_field_ocupacion_anterior(row, status);
	}
	if ("exposicion_ruido" == field) {
		displayChange_field_exposicion_ruido(row, status);
	}
	if ("antiguedad_anterior" == field) {
		displayChange_field_antiguedad_anterior(row, status);
	}
	if ("utilizaba_proteccion" == field) {
		displayChange_field_utilizaba_proteccion(row, status);
	}
	if ("tipo_proteccion" == field) {
		displayChange_field_tipo_proteccion(row, status);
	}
	if ("motivo_evaluacion" == field) {
		displayChange_field_motivo_evaluacion(row, status);
	}
	if ("ocupacion_actual" == field) {
		displayChange_field_ocupacion_actual(row, status);
	}
	if ("antiguedad_actual" == field) {
		displayChange_field_antiguedad_actual(row, status);
	}
	if ("elementos_proteccion" == field) {
		displayChange_field_elementos_proteccion(row, status);
	}
	if ("frecuecia_proteccion" == field) {
		displayChange_field_frecuecia_proteccion(row, status);
	}
	if ("proteccion_texto" == field) {
		displayChange_field_proteccion_texto(row, status);
	}
	if ("factores_riesgo" == field) {
		displayChange_field_factores_riesgo(row, status);
	}
	if ("otro_riesgo" == field) {
		displayChange_field_otro_riesgo(row, status);
	}
	if ("frecuencia_riesgo" == field) {
		displayChange_field_frecuencia_riesgo(row, status);
	}
	if ("solventes_organicos" == field) {
		displayChange_field_solventes_organicos(row, status);
	}
	if ("soventes_otros" == field) {
		displayChange_field_soventes_otros(row, status);
	}
	if ("quimicos_industriales" == field) {
		displayChange_field_quimicos_industriales(row, status);
	}
	if ("industriales_otros" == field) {
		displayChange_field_industriales_otros(row, status);
	}
	if ("antecedentes_morbidos" == field) {
		displayChange_field_antecedentes_morbidos(row, status);
	}
	if ("antecedentes_otologicos" == field) {
		displayChange_field_antecedentes_otologicos(row, status);
	}
	if ("audiometrias_anteriores" == field) {
		displayChange_field_audiometrias_anteriores(row, status);
	}
	if ("audiometria_ago" == field) {
		displayChange_field_audiometria_ago(row, status);
	}
	if ("resultado_audiometria" == field) {
		displayChange_field_resultado_audiometria(row, status);
	}
	if ("detalle_audiometria" == field) {
		displayChange_field_detalle_audiometria(row, status);
	}
	if ("otoscopia_derecho_mt" == field) {
		displayChange_field_otoscopia_derecho_mt(row, status);
	}
	if ("otoscopia_derecho_cae" == field) {
		displayChange_field_otoscopia_derecho_cae(row, status);
	}
	if ("otoscopia_izquierdo_mt" == field) {
		displayChange_field_otoscopia_izquierdo_mt(row, status);
	}
	if ("otoscopia_izquierdo_cae" == field) {
		displayChange_field_otoscopia_izquierdo_cae(row, status);
	}
	if ("impresion_diagnostica" == field) {
		displayChange_field_impresion_diagnostica(row, status);
	}
	if ("texto_diagnostico" == field) {
		displayChange_field_texto_diagnostico(row, status);
	}
	if ("impresion_diagnostica_i" == field) {
		displayChange_field_impresion_diagnostica_i(row, status);
	}
	if ("texto_diagnostico_i" == field) {
		displayChange_field_texto_diagnostico_i(row, status);
	}
	if ("conducta" == field) {
		displayChange_field_conducta(row, status);
	}
}

function displayChange_field_ocupacion_anterior(row, status) {
}

function displayChange_field_exposicion_ruido(row, status) {
}

function displayChange_field_antiguedad_anterior(row, status) {
}

function displayChange_field_utilizaba_proteccion(row, status) {
}

function displayChange_field_tipo_proteccion(row, status) {
}

function displayChange_field_motivo_evaluacion(row, status) {
}

function displayChange_field_ocupacion_actual(row, status) {
}

function displayChange_field_antiguedad_actual(row, status) {
}

function displayChange_field_elementos_proteccion(row, status) {
}

function displayChange_field_frecuecia_proteccion(row, status) {
}

function displayChange_field_proteccion_texto(row, status) {
}

function displayChange_field_factores_riesgo(row, status) {
}

function displayChange_field_otro_riesgo(row, status) {
}

function displayChange_field_frecuencia_riesgo(row, status) {
}

function displayChange_field_solventes_organicos(row, status) {
}

function displayChange_field_soventes_otros(row, status) {
}

function displayChange_field_quimicos_industriales(row, status) {
}

function displayChange_field_industriales_otros(row, status) {
}

function displayChange_field_antecedentes_morbidos(row, status) {
}

function displayChange_field_antecedentes_otologicos(row, status) {
}

function displayChange_field_audiometrias_anteriores(row, status) {
}

function displayChange_field_audiometria_ago(row, status) {
}

function displayChange_field_resultado_audiometria(row, status) {
}

function displayChange_field_detalle_audiometria(row, status) {
}

function displayChange_field_otoscopia_derecho_mt(row, status) {
}

function displayChange_field_otoscopia_derecho_cae(row, status) {
}

function displayChange_field_otoscopia_izquierdo_mt(row, status) {
}

function displayChange_field_otoscopia_izquierdo_cae(row, status) {
}

function displayChange_field_impresion_diagnostica(row, status) {
}

function displayChange_field_texto_diagnostico(row, status) {
}

function displayChange_field_impresion_diagnostica_i(row, status) {
}

function displayChange_field_texto_diagnostico_i(row, status) {
}

function displayChange_field_conducta(row, status) {
}

function scRecreateSelect2() {
}
function scResetPagesDisplay() {
	$(".sc-form-page").show();
}

function scHidePage(pageNo) {
	$("#id_gs_form_audio_form" + pageNo).hide();
}

function scCheckNoPageSelected() {
	if (!$(".sc-form-page").filter(".scTabActive").filter(":visible").length) {
		var inactiveTabs = $(".sc-form-page").filter(".scTabInactive").filter(":visible");
		if (inactiveTabs.length) {
			var tabNo = $(inactiveTabs[0]).attr("id").substr(21);
		}
	}
}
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
                         $(t).html("<a href=\"javascript:nm_mostra_doc('0', '"+rs2+"', 'gs_form_audio')\">"+$('#id_read_on_'+field+iSeqRow).text()+"</a>");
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

