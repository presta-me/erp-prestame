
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
  scEventControl_data["temperatura" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["saturometria" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["frec_respiratoria" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["frec_cardiaca" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["presion_sistolica" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["presion_diastolica" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["talla" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["peso" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["imc" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["plantilla" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["hallazgos" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["sist_osteo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["sist_neuro" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["sist_respiratorio" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["sist_gastro" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["sist_cardio" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["sist_endo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["sist_hema" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["sist_renal" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["sist_otros" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["analisis" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cod_cie10" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["enf_cie10" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["tipo_diagnostico" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["comentarios" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["bot_terapps" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["detalle_diag" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["copia_diagnostico" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["np_inicio_curso" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["np_episodios" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["np_factores" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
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
  if (scEventControl_data["temperatura" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["temperatura" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["saturometria" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["saturometria" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["frec_respiratoria" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["frec_respiratoria" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["frec_cardiaca" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["frec_cardiaca" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["presion_sistolica" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["presion_sistolica" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["presion_diastolica" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["presion_diastolica" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["talla" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["talla" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["peso" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["peso" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["imc" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["imc" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["plantilla" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["plantilla" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["hallazgos" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["hallazgos" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["sist_osteo" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["sist_osteo" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["sist_neuro" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["sist_neuro" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["sist_respiratorio" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["sist_respiratorio" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["sist_gastro" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["sist_gastro" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["sist_cardio" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["sist_cardio" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["sist_endo" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["sist_endo" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["sist_hema" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["sist_hema" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["sist_renal" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["sist_renal" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["sist_otros" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["sist_otros" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["analisis" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["analisis" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cod_cie10" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cod_cie10" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["enf_cie10" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["enf_cie10" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["tipo_diagnostico" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tipo_diagnostico" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["comentarios" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["comentarios" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["bot_terapps" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["bot_terapps" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["detalle_diag" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["detalle_diag" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["copia_diagnostico" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["copia_diagnostico" + iSeqRow]["change"]) {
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
  if (scEventControl_data["enf_cie10" + iSeqRow]["autocomp"]) {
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
  $('#id_sc_field_id_consulta' + iSeqRow).bind('change', function() { sc_gs_form_consulta_id_consulta_onchange(this, iSeqRow) });
  $('#id_sc_field_cita' + iSeqRow).bind('change', function() { sc_gs_form_consulta_cita_onchange(this, iSeqRow) });
  $('#id_sc_field_consulta' + iSeqRow).bind('change', function() { sc_gs_form_consulta_consulta_onchange(this, iSeqRow) });
  $('#id_sc_field_control' + iSeqRow).bind('change', function() { sc_gs_form_consulta_control_onchange(this, iSeqRow) });
  $('#id_sc_field_fecha' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_fecha_onblur(this, iSeqRow) })
                                   .bind('change', function() { sc_gs_form_consulta_fecha_onchange(this, iSeqRow) })
                                   .bind('focus', function() { sc_gs_form_consulta_fecha_onfocus(this, iSeqRow) });
  $('#id_sc_field_fecha_hora' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_fecha_hora_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_gs_form_consulta_fecha_hora_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_gs_form_consulta_fecha_hora_onfocus(this, iSeqRow) });
  $('#id_sc_field_departamento' + iSeqRow).bind('change', function() { sc_gs_form_consulta_departamento_onchange(this, iSeqRow) });
  $('#id_sc_field_ciudad' + iSeqRow).bind('change', function() { sc_gs_form_consulta_ciudad_onchange(this, iSeqRow) });
  $('#id_sc_field_nombre_ac' + iSeqRow).bind('change', function() { sc_gs_form_consulta_nombre_ac_onchange(this, iSeqRow) });
  $('#id_sc_field_parentesco_ac' + iSeqRow).bind('change', function() { sc_gs_form_consulta_parentesco_ac_onchange(this, iSeqRow) });
  $('#id_sc_field_responsable_ac' + iSeqRow).bind('change', function() { sc_gs_form_consulta_responsable_ac_onchange(this, iSeqRow) });
  $('#id_sc_field_telefono_ac' + iSeqRow).bind('change', function() { sc_gs_form_consulta_telefono_ac_onchange(this, iSeqRow) });
  $('#id_sc_field_codigo_consulta' + iSeqRow).bind('change', function() { sc_gs_form_consulta_codigo_consulta_onchange(this, iSeqRow) });
  $('#id_sc_field_finalidad_consulta' + iSeqRow).bind('change', function() { sc_gs_form_consulta_finalidad_consulta_onchange(this, iSeqRow) });
  $('#id_sc_field_causa_externa' + iSeqRow).bind('change', function() { sc_gs_form_consulta_causa_externa_onchange(this, iSeqRow) });
  $('#id_sc_field_edad' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_edad_onblur(this, iSeqRow) })
                                  .bind('change', function() { sc_gs_form_consulta_edad_onchange(this, iSeqRow) })
                                  .bind('focus', function() { sc_gs_form_consulta_edad_onfocus(this, iSeqRow) });
  $('#id_sc_field_motivo_consulta' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_motivo_consulta_onblur(this, iSeqRow) })
                                             .bind('change', function() { sc_gs_form_consulta_motivo_consulta_onchange(this, iSeqRow) })
                                             .bind('focus', function() { sc_gs_form_consulta_motivo_consulta_onfocus(this, iSeqRow) });
  $('#id_sc_field_enf_actual' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_enf_actual_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_gs_form_consulta_enf_actual_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_gs_form_consulta_enf_actual_onfocus(this, iSeqRow) });
  $('#id_sc_field_origen_enfermedad' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_origen_enfermedad_onblur(this, iSeqRow) })
                                               .bind('change', function() { sc_gs_form_consulta_origen_enfermedad_onchange(this, iSeqRow) })
                                               .bind('focus', function() { sc_gs_form_consulta_origen_enfermedad_onfocus(this, iSeqRow) });
  $('#id_sc_field_lab_tipo_consulta' + iSeqRow).bind('change', function() { sc_gs_form_consulta_lab_tipo_consulta_onchange(this, iSeqRow) });
  $('#id_sc_field_lab_aptitud_especifica' + iSeqRow).bind('change', function() { sc_gs_form_consulta_lab_aptitud_especifica_onchange(this, iSeqRow) });
  $('#id_sc_field_lab_empresa' + iSeqRow).bind('change', function() { sc_gs_form_consulta_lab_empresa_onchange(this, iSeqRow) });
  $('#id_sc_field_lab_cargo' + iSeqRow).bind('change', function() { sc_gs_form_consulta_lab_cargo_onchange(this, iSeqRow) });
  $('#id_sc_field_lab_paraclinicos' + iSeqRow).bind('change', function() { sc_gs_form_consulta_lab_paraclinicos_onchange(this, iSeqRow) });
  $('#id_sc_field_temperatura' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_temperatura_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_gs_form_consulta_temperatura_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_gs_form_consulta_temperatura_onfocus(this, iSeqRow) });
  $('#id_sc_field_presion_sistolica' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_presion_sistolica_onblur(this, iSeqRow) })
                                               .bind('change', function() { sc_gs_form_consulta_presion_sistolica_onchange(this, iSeqRow) })
                                               .bind('focus', function() { sc_gs_form_consulta_presion_sistolica_onfocus(this, iSeqRow) });
  $('#id_sc_field_presion_diastolica' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_presion_diastolica_onblur(this, iSeqRow) })
                                                .bind('change', function() { sc_gs_form_consulta_presion_diastolica_onchange(this, iSeqRow) })
                                                .bind('focus', function() { sc_gs_form_consulta_presion_diastolica_onfocus(this, iSeqRow) });
  $('#id_sc_field_saturometria' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_saturometria_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_gs_form_consulta_saturometria_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_gs_form_consulta_saturometria_onfocus(this, iSeqRow) });
  $('#id_sc_field_frec_respiratoria' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_frec_respiratoria_onblur(this, iSeqRow) })
                                               .bind('change', function() { sc_gs_form_consulta_frec_respiratoria_onchange(this, iSeqRow) })
                                               .bind('focus', function() { sc_gs_form_consulta_frec_respiratoria_onfocus(this, iSeqRow) });
  $('#id_sc_field_frec_cardiaca' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_frec_cardiaca_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_gs_form_consulta_frec_cardiaca_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_gs_form_consulta_frec_cardiaca_onfocus(this, iSeqRow) });
  $('#id_sc_field_talla' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_talla_onblur(this, iSeqRow) })
                                   .bind('change', function() { sc_gs_form_consulta_talla_onchange(this, iSeqRow) })
                                   .bind('focus', function() { sc_gs_form_consulta_talla_onfocus(this, iSeqRow) });
  $('#id_sc_field_peso' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_peso_onblur(this, iSeqRow) })
                                  .bind('change', function() { sc_gs_form_consulta_peso_onchange(this, iSeqRow) })
                                  .bind('focus', function() { sc_gs_form_consulta_peso_onfocus(this, iSeqRow) });
  $('#id_sc_field_imc' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_imc_onblur(this, iSeqRow) })
                                 .bind('change', function() { sc_gs_form_consulta_imc_onchange(this, iSeqRow) })
                                 .bind('focus', function() { sc_gs_form_consulta_imc_onfocus(this, iSeqRow) });
  $('#id_sc_field_hallazgos' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_hallazgos_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_gs_form_consulta_hallazgos_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_gs_form_consulta_hallazgos_onfocus(this, iSeqRow) });
  $('#id_sc_field_sist_osteo' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_sist_osteo_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_gs_form_consulta_sist_osteo_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_gs_form_consulta_sist_osteo_onfocus(this, iSeqRow) });
  $('#id_sc_field_sist_neuro' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_sist_neuro_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_gs_form_consulta_sist_neuro_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_gs_form_consulta_sist_neuro_onfocus(this, iSeqRow) });
  $('#id_sc_field_sist_respiratorio' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_sist_respiratorio_onblur(this, iSeqRow) })
                                               .bind('change', function() { sc_gs_form_consulta_sist_respiratorio_onchange(this, iSeqRow) })
                                               .bind('focus', function() { sc_gs_form_consulta_sist_respiratorio_onfocus(this, iSeqRow) });
  $('#id_sc_field_sist_gastro' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_sist_gastro_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_gs_form_consulta_sist_gastro_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_gs_form_consulta_sist_gastro_onfocus(this, iSeqRow) });
  $('#id_sc_field_sist_cardio' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_sist_cardio_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_gs_form_consulta_sist_cardio_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_gs_form_consulta_sist_cardio_onfocus(this, iSeqRow) });
  $('#id_sc_field_sist_endo' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_sist_endo_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_gs_form_consulta_sist_endo_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_gs_form_consulta_sist_endo_onfocus(this, iSeqRow) });
  $('#id_sc_field_sist_hema' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_sist_hema_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_gs_form_consulta_sist_hema_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_gs_form_consulta_sist_hema_onfocus(this, iSeqRow) });
  $('#id_sc_field_sist_renal' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_sist_renal_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_gs_form_consulta_sist_renal_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_gs_form_consulta_sist_renal_onfocus(this, iSeqRow) });
  $('#id_sc_field_sist_otros' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_sist_otros_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_gs_form_consulta_sist_otros_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_gs_form_consulta_sist_otros_onfocus(this, iSeqRow) });
  $('#id_sc_field_analisis' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_analisis_onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_gs_form_consulta_analisis_onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_gs_form_consulta_analisis_onfocus(this, iSeqRow) });
  $('#id_sc_field_recomendaciones' + iSeqRow).bind('change', function() { sc_gs_form_consulta_recomendaciones_onchange(this, iSeqRow) });
  $('#id_sc_field_dias_incapacidad' + iSeqRow).bind('change', function() { sc_gs_form_consulta_dias_incapacidad_onchange(this, iSeqRow) });
  $('#id_sc_field_fecha_incap' + iSeqRow).bind('change', function() { sc_gs_form_consulta_fecha_incap_onchange(this, iSeqRow) });
  $('#id_sc_field_telemedicina' + iSeqRow).bind('change', function() { sc_gs_form_consulta_telemedicina_onchange(this, iSeqRow) });
  $('#id_sc_field_estado' + iSeqRow).bind('change', function() { sc_gs_form_consulta_estado_onchange(this, iSeqRow) });
  $('#id_sc_field_id_portafolio' + iSeqRow).bind('change', function() { sc_gs_form_consulta_id_portafolio_onchange(this, iSeqRow) });
  $('#id_sc_field_convenio' + iSeqRow).bind('change', function() { sc_gs_form_consulta_convenio_onchange(this, iSeqRow) });
  $('#id_sc_field_remision' + iSeqRow).bind('change', function() { sc_gs_form_consulta_remision_onchange(this, iSeqRow) });
  $('#id_sc_field_np_inicio_curso' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_np_inicio_curso_onblur(this, iSeqRow) })
                                             .bind('change', function() { sc_gs_form_consulta_np_inicio_curso_onchange(this, iSeqRow) })
                                             .bind('focus', function() { sc_gs_form_consulta_np_inicio_curso_onfocus(this, iSeqRow) });
  $('#id_sc_field_np_episodios' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_np_episodios_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_gs_form_consulta_np_episodios_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_gs_form_consulta_np_episodios_onfocus(this, iSeqRow) });
  $('#id_sc_field_np_factores' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_np_factores_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_gs_form_consulta_np_factores_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_gs_form_consulta_np_factores_onfocus(this, iSeqRow) });
  $('#id_sc_field_np_personalidad' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_np_personalidad_onblur(this, iSeqRow) })
                                             .bind('change', function() { sc_gs_form_consulta_np_personalidad_onchange(this, iSeqRow) })
                                             .bind('focus', function() { sc_gs_form_consulta_np_personalidad_onfocus(this, iSeqRow) });
  $('#id_sc_field_np_filosofia' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_np_filosofia_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_gs_form_consulta_np_filosofia_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_gs_form_consulta_np_filosofia_onfocus(this, iSeqRow) });
  $('#id_sc_field_bot_terapps' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_bot_terapps_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_gs_form_consulta_bot_terapps_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_gs_form_consulta_bot_terapps_onfocus(this, iSeqRow) });
  $('#id_sc_field_boton' + iSeqRow).bind('change', function() { sc_gs_form_consulta_boton_onchange(this, iSeqRow) });
  $('#id_sc_field_cod_cie10' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_cod_cie10_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_gs_form_consulta_cod_cie10_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_gs_form_consulta_cod_cie10_onfocus(this, iSeqRow) });
  $('#id_sc_field_comentarios' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_comentarios_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_gs_form_consulta_comentarios_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_gs_form_consulta_comentarios_onfocus(this, iSeqRow) });
  $('#id_sc_field_copia_diagnostico' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_copia_diagnostico_onblur(this, iSeqRow) })
                                               .bind('change', function() { sc_gs_form_consulta_copia_diagnostico_onchange(this, iSeqRow) })
                                               .bind('focus', function() { sc_gs_form_consulta_copia_diagnostico_onfocus(this, iSeqRow) });
  $('#id_sc_field_copia_motivo' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_copia_motivo_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_gs_form_consulta_copia_motivo_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_gs_form_consulta_copia_motivo_onfocus(this, iSeqRow) });
  $('#id_sc_field_copia_origen' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_copia_origen_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_gs_form_consulta_copia_origen_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_gs_form_consulta_copia_origen_onfocus(this, iSeqRow) });
  $('#id_sc_field_detalle_diag' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_detalle_diag_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_gs_form_consulta_detalle_diag_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_gs_form_consulta_detalle_diag_onfocus(this, iSeqRow) });
  $('#id_sc_field_enf_cie10' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_enf_cie10_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_gs_form_consulta_enf_cie10_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_gs_form_consulta_enf_cie10_onfocus(this, iSeqRow) });
  $('#id_sc_field_plantilla' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_plantilla_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_gs_form_consulta_plantilla_onchange(this, iSeqRow) })
                                       .bind('click', function() { sc_gs_form_consulta_plantilla_onclick(this, iSeqRow) })
                                       .bind('focus', function() { sc_gs_form_consulta_plantilla_onfocus(this, iSeqRow) });
  $('#id_sc_field_tipo_diagnostico' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_tipo_diagnostico_onblur(this, iSeqRow) })
                                              .bind('change', function() { sc_gs_form_consulta_tipo_diagnostico_onchange(this, iSeqRow) })
                                              .bind('focus', function() { sc_gs_form_consulta_tipo_diagnostico_onfocus(this, iSeqRow) });
  $('.sc-ui-checkbox-copia_motivo' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-radio-origen_enfermedad' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-checkbox-copia_origen' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-checkbox-copia_diagnostico' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
} // scJQEventsAdd

function sc_gs_form_consulta_id_consulta_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_cita_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_consulta_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_control_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_fecha_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_validate_fecha();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_fecha_hora_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_validate_fecha();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_fecha_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_fecha_hora_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_fecha_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_fecha_hora_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_departamento_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_ciudad_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_nombre_ac_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_parentesco_ac_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_responsable_ac_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_telefono_ac_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_codigo_consulta_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_finalidad_consulta_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_causa_externa_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_edad_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_validate_edad();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_edad_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_edad_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_motivo_consulta_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_validate_motivo_consulta();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_motivo_consulta_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_motivo_consulta_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_enf_actual_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_validate_enf_actual();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_enf_actual_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_enf_actual_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_origen_enfermedad_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_validate_origen_enfermedad();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_origen_enfermedad_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_origen_enfermedad_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_lab_tipo_consulta_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_lab_aptitud_especifica_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_lab_empresa_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_lab_cargo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_lab_paraclinicos_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_temperatura_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_validate_temperatura();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_temperatura_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_temperatura_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_presion_sistolica_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_validate_presion_sistolica();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_presion_sistolica_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_presion_sistolica_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_presion_diastolica_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_validate_presion_diastolica();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_presion_diastolica_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_presion_diastolica_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_saturometria_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_validate_saturometria();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_saturometria_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_saturometria_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_frec_respiratoria_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_validate_frec_respiratoria();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_frec_respiratoria_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_frec_respiratoria_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_frec_cardiaca_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_validate_frec_cardiaca();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_frec_cardiaca_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_frec_cardiaca_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_talla_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_validate_talla();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_talla_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_gs_form_consulta_event_talla_onchange();
}

function sc_gs_form_consulta_talla_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_peso_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_validate_peso();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_peso_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_gs_form_consulta_event_peso_onchange();
}

function sc_gs_form_consulta_peso_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_imc_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_validate_imc();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_imc_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_imc_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_hallazgos_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_validate_hallazgos();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_hallazgos_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_hallazgos_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_sist_osteo_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_validate_sist_osteo();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_sist_osteo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_sist_osteo_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_sist_neuro_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_validate_sist_neuro();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_sist_neuro_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_sist_neuro_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_sist_respiratorio_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_validate_sist_respiratorio();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_sist_respiratorio_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_sist_respiratorio_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_sist_gastro_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_validate_sist_gastro();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_sist_gastro_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_sist_gastro_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_sist_cardio_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_validate_sist_cardio();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_sist_cardio_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_sist_cardio_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_sist_endo_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_validate_sist_endo();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_sist_endo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_sist_endo_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_sist_hema_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_validate_sist_hema();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_sist_hema_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_sist_hema_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_sist_renal_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_validate_sist_renal();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_sist_renal_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_sist_renal_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_sist_otros_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_validate_sist_otros();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_sist_otros_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_sist_otros_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_analisis_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_validate_analisis();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_analisis_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_analisis_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_recomendaciones_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_dias_incapacidad_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_fecha_incap_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_telemedicina_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_estado_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_id_portafolio_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_convenio_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_remision_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_np_inicio_curso_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_validate_np_inicio_curso();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_np_inicio_curso_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_np_inicio_curso_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_np_episodios_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_validate_np_episodios();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_np_episodios_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_np_episodios_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_np_factores_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_validate_np_factores();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_np_factores_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_np_factores_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_np_personalidad_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_validate_np_personalidad();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_np_personalidad_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_np_personalidad_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_np_filosofia_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_validate_np_filosofia();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_np_filosofia_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_np_filosofia_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_bot_terapps_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_validate_bot_terapps();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_bot_terapps_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_bot_terapps_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_boton_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_cod_cie10_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_validate_cod_cie10();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_cod_cie10_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_gs_form_consulta_event_cod_cie10_onchange();
}

function sc_gs_form_consulta_cod_cie10_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_comentarios_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_validate_comentarios();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_comentarios_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_comentarios_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_copia_diagnostico_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_validate_copia_diagnostico();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_copia_diagnostico_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_copia_diagnostico_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_copia_motivo_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_validate_copia_motivo();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_copia_motivo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_copia_motivo_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_copia_origen_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_validate_copia_origen();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_copia_origen_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_copia_origen_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_detalle_diag_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_validate_detalle_diag();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_detalle_diag_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_detalle_diag_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_enf_cie10_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_validate_enf_cie10();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_enf_cie10_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_gs_form_consulta_event_enf_cie10_onchange();
}

function sc_gs_form_consulta_enf_cie10_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_gs_form_consulta_plantilla_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_validate_plantilla();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_plantilla_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_plantilla_onclick(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_event_plantilla_onclick();
}

function sc_gs_form_consulta_plantilla_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_tipo_diagnostico_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_validate_tipo_diagnostico();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_tipo_diagnostico_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_tipo_diagnostico_onfocus(oThis, iSeqRow) {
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
	if ("11" == block) {
		displayChange_block_11(status);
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
	displayChange_field("temperatura", "", status);
	displayChange_field("saturometria", "", status);
	displayChange_field("frec_respiratoria", "", status);
	displayChange_field("frec_cardiaca", "", status);
	displayChange_field("presion_sistolica", "", status);
	displayChange_field("presion_diastolica", "", status);
	displayChange_field("talla", "", status);
	displayChange_field("peso", "", status);
	displayChange_field("imc", "", status);
}

function displayChange_block_5(status) {
	displayChange_field("plantilla", "", status);
	displayChange_field("hallazgos", "", status);
}

function displayChange_block_6(status) {
	displayChange_field("sist_osteo", "", status);
	displayChange_field("sist_neuro", "", status);
	displayChange_field("sist_respiratorio", "", status);
	displayChange_field("sist_gastro", "", status);
	displayChange_field("sist_cardio", "", status);
	displayChange_field("sist_endo", "", status);
	displayChange_field("sist_hema", "", status);
	displayChange_field("sist_renal", "", status);
	displayChange_field("sist_otros", "", status);
}

function displayChange_block_7(status) {
	displayChange_field("analisis", "", status);
}

function displayChange_block_8(status) {
	displayChange_field("cod_cie10", "", status);
	displayChange_field("enf_cie10", "", status);
	displayChange_field("tipo_diagnostico", "", status);
	displayChange_field("comentarios", "", status);
	displayChange_field("bot_terapps", "", status);
}

function displayChange_block_9(status) {
	displayChange_field("detalle_diag", "", status);
}

function displayChange_block_10(status) {
	displayChange_field("copia_diagnostico", "", status);
}

function displayChange_block_11(status) {
	displayChange_field("np_inicio_curso", "", status);
	displayChange_field("np_episodios", "", status);
	displayChange_field("np_factores", "", status);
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
	displayChange_field_temperatura(row, status);
	displayChange_field_saturometria(row, status);
	displayChange_field_frec_respiratoria(row, status);
	displayChange_field_frec_cardiaca(row, status);
	displayChange_field_presion_sistolica(row, status);
	displayChange_field_presion_diastolica(row, status);
	displayChange_field_talla(row, status);
	displayChange_field_peso(row, status);
	displayChange_field_imc(row, status);
	displayChange_field_plantilla(row, status);
	displayChange_field_hallazgos(row, status);
	displayChange_field_sist_osteo(row, status);
	displayChange_field_sist_neuro(row, status);
	displayChange_field_sist_respiratorio(row, status);
	displayChange_field_sist_gastro(row, status);
	displayChange_field_sist_cardio(row, status);
	displayChange_field_sist_endo(row, status);
	displayChange_field_sist_hema(row, status);
	displayChange_field_sist_renal(row, status);
	displayChange_field_sist_otros(row, status);
	displayChange_field_analisis(row, status);
	displayChange_field_cod_cie10(row, status);
	displayChange_field_enf_cie10(row, status);
	displayChange_field_tipo_diagnostico(row, status);
	displayChange_field_comentarios(row, status);
	displayChange_field_bot_terapps(row, status);
	displayChange_field_detalle_diag(row, status);
	displayChange_field_copia_diagnostico(row, status);
	displayChange_field_np_inicio_curso(row, status);
	displayChange_field_np_episodios(row, status);
	displayChange_field_np_factores(row, status);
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
	if ("temperatura" == field) {
		displayChange_field_temperatura(row, status);
	}
	if ("saturometria" == field) {
		displayChange_field_saturometria(row, status);
	}
	if ("frec_respiratoria" == field) {
		displayChange_field_frec_respiratoria(row, status);
	}
	if ("frec_cardiaca" == field) {
		displayChange_field_frec_cardiaca(row, status);
	}
	if ("presion_sistolica" == field) {
		displayChange_field_presion_sistolica(row, status);
	}
	if ("presion_diastolica" == field) {
		displayChange_field_presion_diastolica(row, status);
	}
	if ("talla" == field) {
		displayChange_field_talla(row, status);
	}
	if ("peso" == field) {
		displayChange_field_peso(row, status);
	}
	if ("imc" == field) {
		displayChange_field_imc(row, status);
	}
	if ("plantilla" == field) {
		displayChange_field_plantilla(row, status);
	}
	if ("hallazgos" == field) {
		displayChange_field_hallazgos(row, status);
	}
	if ("sist_osteo" == field) {
		displayChange_field_sist_osteo(row, status);
	}
	if ("sist_neuro" == field) {
		displayChange_field_sist_neuro(row, status);
	}
	if ("sist_respiratorio" == field) {
		displayChange_field_sist_respiratorio(row, status);
	}
	if ("sist_gastro" == field) {
		displayChange_field_sist_gastro(row, status);
	}
	if ("sist_cardio" == field) {
		displayChange_field_sist_cardio(row, status);
	}
	if ("sist_endo" == field) {
		displayChange_field_sist_endo(row, status);
	}
	if ("sist_hema" == field) {
		displayChange_field_sist_hema(row, status);
	}
	if ("sist_renal" == field) {
		displayChange_field_sist_renal(row, status);
	}
	if ("sist_otros" == field) {
		displayChange_field_sist_otros(row, status);
	}
	if ("analisis" == field) {
		displayChange_field_analisis(row, status);
	}
	if ("cod_cie10" == field) {
		displayChange_field_cod_cie10(row, status);
	}
	if ("enf_cie10" == field) {
		displayChange_field_enf_cie10(row, status);
	}
	if ("tipo_diagnostico" == field) {
		displayChange_field_tipo_diagnostico(row, status);
	}
	if ("comentarios" == field) {
		displayChange_field_comentarios(row, status);
	}
	if ("bot_terapps" == field) {
		displayChange_field_bot_terapps(row, status);
	}
	if ("detalle_diag" == field) {
		displayChange_field_detalle_diag(row, status);
	}
	if ("copia_diagnostico" == field) {
		displayChange_field_copia_diagnostico(row, status);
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

function displayChange_field_temperatura(row, status) {
}

function displayChange_field_saturometria(row, status) {
}

function displayChange_field_frec_respiratoria(row, status) {
}

function displayChange_field_frec_cardiaca(row, status) {
}

function displayChange_field_presion_sistolica(row, status) {
}

function displayChange_field_presion_diastolica(row, status) {
}

function displayChange_field_talla(row, status) {
}

function displayChange_field_peso(row, status) {
}

function displayChange_field_imc(row, status) {
}

function displayChange_field_plantilla(row, status) {
}

function displayChange_field_hallazgos(row, status) {
}

function displayChange_field_sist_osteo(row, status) {
}

function displayChange_field_sist_neuro(row, status) {
}

function displayChange_field_sist_respiratorio(row, status) {
}

function displayChange_field_sist_gastro(row, status) {
}

function displayChange_field_sist_cardio(row, status) {
}

function displayChange_field_sist_endo(row, status) {
}

function displayChange_field_sist_hema(row, status) {
}

function displayChange_field_sist_renal(row, status) {
}

function displayChange_field_sist_otros(row, status) {
}

function displayChange_field_analisis(row, status) {
}

function displayChange_field_cod_cie10(row, status) {
}

function displayChange_field_enf_cie10(row, status) {
}

function displayChange_field_tipo_diagnostico(row, status) {
}

function displayChange_field_comentarios(row, status) {
}

function displayChange_field_bot_terapps(row, status) {
}

function displayChange_field_detalle_diag(row, status) {
	if ("on" == status && typeof $("#nmsc_iframe_liga_gs_form_diagnostico")[0].contentWindow.scRecreateSelect2 === "function") {
		$("#nmsc_iframe_liga_gs_form_diagnostico")[0].contentWindow.scRecreateSelect2();
	}
}

function displayChange_field_copia_diagnostico(row, status) {
}

function displayChange_field_np_inicio_curso(row, status) {
}

function displayChange_field_np_episodios(row, status) {
}

function displayChange_field_np_factores(row, status) {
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
	$("#id_gs_form_consulta_form" + pageNo).hide();
}

function scCheckNoPageSelected() {
	if (!$(".sc-form-page").filter(".scTabActive").filter(":visible").length) {
		var inactiveTabs = $(".sc-form-page").filter(".scTabInactive").filter(":visible");
		if (inactiveTabs.length) {
			var tabNo = $(inactiveTabs[0]).attr("id").substr(24);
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
      do_ajax_gs_form_consulta_validate_fecha(iSeqRow);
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
      do_ajax_gs_form_consulta_validate_fecha_incap(iSeqRow);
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
                         $(t).html("<a href=\"javascript:nm_mostra_doc('0', '"+rs2+"', 'gs_form_consulta')\">"+$('#id_read_on_'+field+iSeqRow).text()+"</a>");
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

