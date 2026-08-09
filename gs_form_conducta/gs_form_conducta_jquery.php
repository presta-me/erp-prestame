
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
  scEventControl_data["img_cups" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["img_idcups" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["img_comentarios" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["boton_imagen_1" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["detalle_imagenes_1" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["para_cups" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["para_idcups" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["para_comentarios" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["boton_para" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["detalle_paraclinicos" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["tipo_procedimiento" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["proce_codcups" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["proce_idcups" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["proce_anotaciones" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["boton_proce" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["detalle_procedimientos" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["intercon_cups" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["intercon_descripcion" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["intercon_anotaciones" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["boton_intercon" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["detalle_interconsulta" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["prescrip_medicamento" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["prescrip_dosis" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["prescrip_anotaciones" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["boton_prescrip" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["detalle_prescripcion" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["plantilla" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["recomendaciones" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["dias_incapacidad" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["fecha_incap" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["fecha_fin" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["img_cups" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["img_cups" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["img_idcups" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["img_idcups" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["img_comentarios" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["img_comentarios" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["boton_imagen_1" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["boton_imagen_1" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["detalle_imagenes_1" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["detalle_imagenes_1" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["para_cups" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["para_cups" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["para_idcups" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["para_idcups" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["para_comentarios" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["para_comentarios" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["boton_para" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["boton_para" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["detalle_paraclinicos" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["detalle_paraclinicos" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["tipo_procedimiento" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tipo_procedimiento" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["proce_codcups" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["proce_codcups" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["proce_idcups" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["proce_idcups" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["proce_anotaciones" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["proce_anotaciones" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["boton_proce" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["boton_proce" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["detalle_procedimientos" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["detalle_procedimientos" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["intercon_cups" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["intercon_cups" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["intercon_descripcion" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["intercon_descripcion" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["intercon_anotaciones" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["intercon_anotaciones" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["boton_intercon" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["boton_intercon" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["detalle_interconsulta" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["detalle_interconsulta" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["prescrip_medicamento" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["prescrip_medicamento" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["prescrip_dosis" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["prescrip_dosis" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["prescrip_anotaciones" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["prescrip_anotaciones" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["boton_prescrip" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["boton_prescrip" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["detalle_prescripcion" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["detalle_prescripcion" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["plantilla" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["plantilla" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["recomendaciones" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["recomendaciones" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["dias_incapacidad" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["dias_incapacidad" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["fecha_incap" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["fecha_incap" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["fecha_fin" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["fecha_fin" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["intercon_descripcion" + iSeqRow]["autocomp"]) {
    return true;
  }
  if (scEventControl_data["para_idcups" + iSeqRow]["autocomp"]) {
    return true;
  }
  if (scEventControl_data["proce_idcups" + iSeqRow]["autocomp"]) {
    return true;
  }
  if (scEventControl_data["img_idcups" + iSeqRow]["autocomp"]) {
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
  if ("imagen_tipo" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("dias_incapacidad" + iSeq == fieldName) {
    scEventControl_data[fieldName]["change"]   = true;
    scEventControl_data[fieldName]["original"] = $(oField).val();
    scEventControl_data[fieldName]["calculated"] = $(oField).val();
    return;
  }
  if ("fecha_control" + iSeq == fieldName) {
    scEventControl_data[fieldName]["change"]   = true;
    scEventControl_data[fieldName]["original"] = $(oField).val();
    scEventControl_data[fieldName]["calculated"] = $(oField).val();
    return;
  }
  if ("fecha_incap" + iSeq == fieldName) {
    scEventControl_data[fieldName]["change"]   = true;
    scEventControl_data[fieldName]["original"] = $(oField).val();
    scEventControl_data[fieldName]["calculated"] = $(oField).val();
    return;
  }
  if ("hora_control" + iSeq == fieldName) {
    scEventControl_data[fieldName]["change"]   = true;
    scEventControl_data[fieldName]["original"] = $(oField).val();
    scEventControl_data[fieldName]["calculated"] = $(oField).val();
    return;
  }
  if ("img_cups" + iSeq == fieldName) {
    scEventControl_data[fieldName]["change"]   = true;
    scEventControl_data[fieldName]["original"] = $(oField).val();
    scEventControl_data[fieldName]["calculated"] = $(oField).val();
    return;
  }
  if ("img_idcups" + iSeq == fieldName) {
    scEventControl_data[fieldName]["change"]   = true;
    scEventControl_data[fieldName]["original"] = $(oField).val();
    scEventControl_data[fieldName]["calculated"] = $(oField).val();
    return;
  }
  if ("intercon_cups" + iSeq == fieldName) {
    scEventControl_data[fieldName]["change"]   = true;
    scEventControl_data[fieldName]["original"] = $(oField).val();
    scEventControl_data[fieldName]["calculated"] = $(oField).val();
    return;
  }
  if ("intercon_descripcion" + iSeq == fieldName) {
    scEventControl_data[fieldName]["change"]   = true;
    scEventControl_data[fieldName]["original"] = $(oField).val();
    scEventControl_data[fieldName]["calculated"] = $(oField).val();
    return;
  }
  if ("para_cups" + iSeq == fieldName) {
    scEventControl_data[fieldName]["change"]   = true;
    scEventControl_data[fieldName]["original"] = $(oField).val();
    scEventControl_data[fieldName]["calculated"] = $(oField).val();
    return;
  }
  if ("para_idcups" + iSeq == fieldName) {
    scEventControl_data[fieldName]["change"]   = true;
    scEventControl_data[fieldName]["original"] = $(oField).val();
    scEventControl_data[fieldName]["calculated"] = $(oField).val();
    return;
  }
  if ("proce_codcups" + iSeq == fieldName) {
    scEventControl_data[fieldName]["change"]   = true;
    scEventControl_data[fieldName]["original"] = $(oField).val();
    scEventControl_data[fieldName]["calculated"] = $(oField).val();
    return;
  }
  if ("proce_idcups" + iSeq == fieldName) {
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
  $('#id_sc_field_id_consulta' + iSeqRow).bind('change', function() { sc_gs_form_conducta_id_consulta_onchange(this, iSeqRow) });
  $('#id_sc_field_cita' + iSeqRow).bind('change', function() { sc_gs_form_conducta_cita_onchange(this, iSeqRow) });
  $('#id_sc_field_consulta' + iSeqRow).bind('change', function() { sc_gs_form_conducta_consulta_onchange(this, iSeqRow) });
  $('#id_sc_field_control' + iSeqRow).bind('change', function() { sc_gs_form_conducta_control_onchange(this, iSeqRow) });
  $('#id_sc_field_fecha' + iSeqRow).bind('change', function() { sc_gs_form_conducta_fecha_onchange(this, iSeqRow) });
  $('#id_sc_field_fecha_hora' + iSeqRow).bind('change', function() { sc_gs_form_conducta_fecha_hora_onchange(this, iSeqRow) });
  $('#id_sc_field_departamento' + iSeqRow).bind('change', function() { sc_gs_form_conducta_departamento_onchange(this, iSeqRow) });
  $('#id_sc_field_ciudad' + iSeqRow).bind('change', function() { sc_gs_form_conducta_ciudad_onchange(this, iSeqRow) });
  $('#id_sc_field_nombre_ac' + iSeqRow).bind('change', function() { sc_gs_form_conducta_nombre_ac_onchange(this, iSeqRow) });
  $('#id_sc_field_parentesco_ac' + iSeqRow).bind('change', function() { sc_gs_form_conducta_parentesco_ac_onchange(this, iSeqRow) });
  $('#id_sc_field_responsable_ac' + iSeqRow).bind('change', function() { sc_gs_form_conducta_responsable_ac_onchange(this, iSeqRow) });
  $('#id_sc_field_telefono_ac' + iSeqRow).bind('change', function() { sc_gs_form_conducta_telefono_ac_onchange(this, iSeqRow) });
  $('#id_sc_field_codigo_consulta' + iSeqRow).bind('change', function() { sc_gs_form_conducta_codigo_consulta_onchange(this, iSeqRow) });
  $('#id_sc_field_finalidad_consulta' + iSeqRow).bind('change', function() { sc_gs_form_conducta_finalidad_consulta_onchange(this, iSeqRow) });
  $('#id_sc_field_causa_externa' + iSeqRow).bind('change', function() { sc_gs_form_conducta_causa_externa_onchange(this, iSeqRow) });
  $('#id_sc_field_edad' + iSeqRow).bind('change', function() { sc_gs_form_conducta_edad_onchange(this, iSeqRow) });
  $('#id_sc_field_motivo_consulta' + iSeqRow).bind('change', function() { sc_gs_form_conducta_motivo_consulta_onchange(this, iSeqRow) });
  $('#id_sc_field_enf_actual' + iSeqRow).bind('change', function() { sc_gs_form_conducta_enf_actual_onchange(this, iSeqRow) });
  $('#id_sc_field_origen_enfermedad' + iSeqRow).bind('change', function() { sc_gs_form_conducta_origen_enfermedad_onchange(this, iSeqRow) });
  $('#id_sc_field_lab_tipo_consulta' + iSeqRow).bind('change', function() { sc_gs_form_conducta_lab_tipo_consulta_onchange(this, iSeqRow) });
  $('#id_sc_field_lab_aptitud_especifica' + iSeqRow).bind('change', function() { sc_gs_form_conducta_lab_aptitud_especifica_onchange(this, iSeqRow) });
  $('#id_sc_field_lab_empresa' + iSeqRow).bind('change', function() { sc_gs_form_conducta_lab_empresa_onchange(this, iSeqRow) });
  $('#id_sc_field_lab_cargo' + iSeqRow).bind('change', function() { sc_gs_form_conducta_lab_cargo_onchange(this, iSeqRow) });
  $('#id_sc_field_temperatura' + iSeqRow).bind('change', function() { sc_gs_form_conducta_temperatura_onchange(this, iSeqRow) });
  $('#id_sc_field_presion_sistolica' + iSeqRow).bind('change', function() { sc_gs_form_conducta_presion_sistolica_onchange(this, iSeqRow) });
  $('#id_sc_field_presion_diastolica' + iSeqRow).bind('change', function() { sc_gs_form_conducta_presion_diastolica_onchange(this, iSeqRow) });
  $('#id_sc_field_saturometria' + iSeqRow).bind('change', function() { sc_gs_form_conducta_saturometria_onchange(this, iSeqRow) });
  $('#id_sc_field_frec_respiratoria' + iSeqRow).bind('change', function() { sc_gs_form_conducta_frec_respiratoria_onchange(this, iSeqRow) });
  $('#id_sc_field_frec_cardiaca' + iSeqRow).bind('change', function() { sc_gs_form_conducta_frec_cardiaca_onchange(this, iSeqRow) });
  $('#id_sc_field_talla' + iSeqRow).bind('change', function() { sc_gs_form_conducta_talla_onchange(this, iSeqRow) });
  $('#id_sc_field_peso' + iSeqRow).bind('change', function() { sc_gs_form_conducta_peso_onchange(this, iSeqRow) });
  $('#id_sc_field_imc' + iSeqRow).bind('change', function() { sc_gs_form_conducta_imc_onchange(this, iSeqRow) });
  $('#id_sc_field_hallazgos' + iSeqRow).bind('change', function() { sc_gs_form_conducta_hallazgos_onchange(this, iSeqRow) });
  $('#id_sc_field_sist_osteo' + iSeqRow).bind('change', function() { sc_gs_form_conducta_sist_osteo_onchange(this, iSeqRow) });
  $('#id_sc_field_sist_neuro' + iSeqRow).bind('change', function() { sc_gs_form_conducta_sist_neuro_onchange(this, iSeqRow) });
  $('#id_sc_field_sist_respiratorio' + iSeqRow).bind('change', function() { sc_gs_form_conducta_sist_respiratorio_onchange(this, iSeqRow) });
  $('#id_sc_field_sist_gastro' + iSeqRow).bind('change', function() { sc_gs_form_conducta_sist_gastro_onchange(this, iSeqRow) });
  $('#id_sc_field_sist_cardio' + iSeqRow).bind('change', function() { sc_gs_form_conducta_sist_cardio_onchange(this, iSeqRow) });
  $('#id_sc_field_sist_endo' + iSeqRow).bind('change', function() { sc_gs_form_conducta_sist_endo_onchange(this, iSeqRow) });
  $('#id_sc_field_sist_hema' + iSeqRow).bind('change', function() { sc_gs_form_conducta_sist_hema_onchange(this, iSeqRow) });
  $('#id_sc_field_sist_renal' + iSeqRow).bind('change', function() { sc_gs_form_conducta_sist_renal_onchange(this, iSeqRow) });
  $('#id_sc_field_sist_otros' + iSeqRow).bind('change', function() { sc_gs_form_conducta_sist_otros_onchange(this, iSeqRow) });
  $('#id_sc_field_analisis' + iSeqRow).bind('change', function() { sc_gs_form_conducta_analisis_onchange(this, iSeqRow) });
  $('#id_sc_field_recomendaciones' + iSeqRow).bind('blur', function() { sc_gs_form_conducta_recomendaciones_onblur(this, iSeqRow) })
                                             .bind('change', function() { sc_gs_form_conducta_recomendaciones_onchange(this, iSeqRow) })
                                             .bind('focus', function() { sc_gs_form_conducta_recomendaciones_onfocus(this, iSeqRow) });
  $('#id_sc_field_dias_incapacidad' + iSeqRow).bind('blur', function() { sc_gs_form_conducta_dias_incapacidad_onblur(this, iSeqRow) })
                                              .bind('change', function() { sc_gs_form_conducta_dias_incapacidad_onchange(this, iSeqRow) })
                                              .bind('focus', function() { sc_gs_form_conducta_dias_incapacidad_onfocus(this, iSeqRow) });
  $('#id_sc_field_fecha_incap' + iSeqRow).bind('blur', function() { sc_gs_form_conducta_fecha_incap_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_gs_form_conducta_fecha_incap_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_gs_form_conducta_fecha_incap_onfocus(this, iSeqRow) });
  $('#id_sc_field_telemedicina' + iSeqRow).bind('change', function() { sc_gs_form_conducta_telemedicina_onchange(this, iSeqRow) });
  $('#id_sc_field_estado' + iSeqRow).bind('change', function() { sc_gs_form_conducta_estado_onchange(this, iSeqRow) });
  $('#id_sc_field_boton_imagen' + iSeqRow).bind('change', function() { sc_gs_form_conducta_boton_imagen_onchange(this, iSeqRow) });
  $('#id_sc_field_boton_intercon' + iSeqRow).bind('blur', function() { sc_gs_form_conducta_boton_intercon_onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_gs_form_conducta_boton_intercon_onchange(this, iSeqRow) })
                                            .bind('focus', function() { sc_gs_form_conducta_boton_intercon_onfocus(this, iSeqRow) });
  $('#id_sc_field_boton_para' + iSeqRow).bind('blur', function() { sc_gs_form_conducta_boton_para_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_gs_form_conducta_boton_para_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_gs_form_conducta_boton_para_onfocus(this, iSeqRow) });
  $('#id_sc_field_boton_prescrip' + iSeqRow).bind('blur', function() { sc_gs_form_conducta_boton_prescrip_onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_gs_form_conducta_boton_prescrip_onchange(this, iSeqRow) })
                                            .bind('focus', function() { sc_gs_form_conducta_boton_prescrip_onfocus(this, iSeqRow) });
  $('#id_sc_field_boton_proce' + iSeqRow).bind('blur', function() { sc_gs_form_conducta_boton_proce_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_gs_form_conducta_boton_proce_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_gs_form_conducta_boton_proce_onfocus(this, iSeqRow) });
  $('#id_sc_field_imagen_descripcion' + iSeqRow).bind('change', function() { sc_gs_form_conducta_imagen_descripcion_onchange(this, iSeqRow) });
  $('#id_sc_field_imagen_tipo' + iSeqRow).bind('change', function() { sc_gs_form_conducta_imagen_tipo_onchange(this, iSeqRow) });
  $('#id_sc_field_intercon_anotaciones' + iSeqRow).bind('blur', function() { sc_gs_form_conducta_intercon_anotaciones_onblur(this, iSeqRow) })
                                                  .bind('change', function() { sc_gs_form_conducta_intercon_anotaciones_onchange(this, iSeqRow) })
                                                  .bind('focus', function() { sc_gs_form_conducta_intercon_anotaciones_onfocus(this, iSeqRow) });
  $('#id_sc_field_intercon_cups' + iSeqRow).bind('blur', function() { sc_gs_form_conducta_intercon_cups_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_gs_form_conducta_intercon_cups_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_gs_form_conducta_intercon_cups_onfocus(this, iSeqRow) });
  $('#id_sc_field_intercon_descripcion' + iSeqRow).bind('blur', function() { sc_gs_form_conducta_intercon_descripcion_onblur(this, iSeqRow) })
                                                  .bind('change', function() { sc_gs_form_conducta_intercon_descripcion_onchange(this, iSeqRow) })
                                                  .bind('focus', function() { sc_gs_form_conducta_intercon_descripcion_onfocus(this, iSeqRow) });
  $('#id_sc_field_para_comentarios' + iSeqRow).bind('blur', function() { sc_gs_form_conducta_para_comentarios_onblur(this, iSeqRow) })
                                              .bind('change', function() { sc_gs_form_conducta_para_comentarios_onchange(this, iSeqRow) })
                                              .bind('focus', function() { sc_gs_form_conducta_para_comentarios_onfocus(this, iSeqRow) });
  $('#id_sc_field_para_cups' + iSeqRow).bind('blur', function() { sc_gs_form_conducta_para_cups_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_gs_form_conducta_para_cups_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_gs_form_conducta_para_cups_onfocus(this, iSeqRow) });
  $('#id_sc_field_para_idcups' + iSeqRow).bind('blur', function() { sc_gs_form_conducta_para_idcups_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_gs_form_conducta_para_idcups_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_gs_form_conducta_para_idcups_onfocus(this, iSeqRow) });
  $('#id_sc_field_prescrip_anotaciones' + iSeqRow).bind('blur', function() { sc_gs_form_conducta_prescrip_anotaciones_onblur(this, iSeqRow) })
                                                  .bind('change', function() { sc_gs_form_conducta_prescrip_anotaciones_onchange(this, iSeqRow) })
                                                  .bind('focus', function() { sc_gs_form_conducta_prescrip_anotaciones_onfocus(this, iSeqRow) });
  $('#id_sc_field_prescrip_dosis' + iSeqRow).bind('blur', function() { sc_gs_form_conducta_prescrip_dosis_onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_gs_form_conducta_prescrip_dosis_onchange(this, iSeqRow) })
                                            .bind('focus', function() { sc_gs_form_conducta_prescrip_dosis_onfocus(this, iSeqRow) });
  $('#id_sc_field_prescrip_medicamento' + iSeqRow).bind('blur', function() { sc_gs_form_conducta_prescrip_medicamento_onblur(this, iSeqRow) })
                                                  .bind('change', function() { sc_gs_form_conducta_prescrip_medicamento_onchange(this, iSeqRow) })
                                                  .bind('focus', function() { sc_gs_form_conducta_prescrip_medicamento_onfocus(this, iSeqRow) });
  $('#id_sc_field_proce_anotaciones' + iSeqRow).bind('blur', function() { sc_gs_form_conducta_proce_anotaciones_onblur(this, iSeqRow) })
                                               .bind('change', function() { sc_gs_form_conducta_proce_anotaciones_onchange(this, iSeqRow) })
                                               .bind('focus', function() { sc_gs_form_conducta_proce_anotaciones_onfocus(this, iSeqRow) });
  $('#id_sc_field_proce_codcups' + iSeqRow).bind('blur', function() { sc_gs_form_conducta_proce_codcups_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_gs_form_conducta_proce_codcups_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_gs_form_conducta_proce_codcups_onfocus(this, iSeqRow) });
  $('#id_sc_field_proce_idcups' + iSeqRow).bind('blur', function() { sc_gs_form_conducta_proce_idcups_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_gs_form_conducta_proce_idcups_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_gs_form_conducta_proce_idcups_onfocus(this, iSeqRow) });
  $('#id_sc_field_detalle_imagenes' + iSeqRow).bind('change', function() { sc_gs_form_conducta_detalle_imagenes_onchange(this, iSeqRow) });
  $('#id_sc_field_detalle_paraclinicos' + iSeqRow).bind('blur', function() { sc_gs_form_conducta_detalle_paraclinicos_onblur(this, iSeqRow) })
                                                  .bind('change', function() { sc_gs_form_conducta_detalle_paraclinicos_onchange(this, iSeqRow) })
                                                  .bind('focus', function() { sc_gs_form_conducta_detalle_paraclinicos_onfocus(this, iSeqRow) });
  $('#id_sc_field_detalle_procedimientos' + iSeqRow).bind('blur', function() { sc_gs_form_conducta_detalle_procedimientos_onblur(this, iSeqRow) })
                                                    .bind('change', function() { sc_gs_form_conducta_detalle_procedimientos_onchange(this, iSeqRow) })
                                                    .bind('focus', function() { sc_gs_form_conducta_detalle_procedimientos_onfocus(this, iSeqRow) });
  $('#id_sc_field_detalle_interconsulta' + iSeqRow).bind('blur', function() { sc_gs_form_conducta_detalle_interconsulta_onblur(this, iSeqRow) })
                                                   .bind('change', function() { sc_gs_form_conducta_detalle_interconsulta_onchange(this, iSeqRow) })
                                                   .bind('focus', function() { sc_gs_form_conducta_detalle_interconsulta_onfocus(this, iSeqRow) });
  $('#id_sc_field_detalle_prescripcion' + iSeqRow).bind('blur', function() { sc_gs_form_conducta_detalle_prescripcion_onblur(this, iSeqRow) })
                                                  .bind('change', function() { sc_gs_form_conducta_detalle_prescripcion_onchange(this, iSeqRow) })
                                                  .bind('focus', function() { sc_gs_form_conducta_detalle_prescripcion_onfocus(this, iSeqRow) });
  $('#id_sc_field_fecha_fin' + iSeqRow).bind('blur', function() { sc_gs_form_conducta_fecha_fin_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_gs_form_conducta_fecha_fin_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_gs_form_conducta_fecha_fin_onfocus(this, iSeqRow) });
  $('#id_sc_field_plantilla' + iSeqRow).bind('blur', function() { sc_gs_form_conducta_plantilla_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_gs_form_conducta_plantilla_onchange(this, iSeqRow) })
                                       .bind('click', function() { sc_gs_form_conducta_plantilla_onclick(this, iSeqRow) })
                                       .bind('focus', function() { sc_gs_form_conducta_plantilla_onfocus(this, iSeqRow) });
  $('#id_sc_field_tipo_procedimiento' + iSeqRow).bind('blur', function() { sc_gs_form_conducta_tipo_procedimiento_onblur(this, iSeqRow) })
                                                .bind('change', function() { sc_gs_form_conducta_tipo_procedimiento_onchange(this, iSeqRow) })
                                                .bind('click', function() { sc_gs_form_conducta_tipo_procedimiento_onclick(this, iSeqRow) })
                                                .bind('focus', function() { sc_gs_form_conducta_tipo_procedimiento_onfocus(this, iSeqRow) });
  $('#id_sc_field_fecha_control' + iSeqRow).bind('change', function() { sc_gs_form_conducta_fecha_control_onchange(this, iSeqRow) });
  $('#id_sc_field_hora_control' + iSeqRow).bind('change', function() { sc_gs_form_conducta_hora_control_onchange(this, iSeqRow) });
  $('#id_sc_field_enviar_notificacion' + iSeqRow).bind('change', function() { sc_gs_form_conducta_enviar_notificacion_onchange(this, iSeqRow) });
  $('#id_sc_field_tele_medicina' + iSeqRow).bind('change', function() { sc_gs_form_conducta_tele_medicina_onchange(this, iSeqRow) });
  $('#id_sc_field_detalle_imagenes_1' + iSeqRow).bind('blur', function() { sc_gs_form_conducta_detalle_imagenes_1_onblur(this, iSeqRow) })
                                                .bind('change', function() { sc_gs_form_conducta_detalle_imagenes_1_onchange(this, iSeqRow) })
                                                .bind('focus', function() { sc_gs_form_conducta_detalle_imagenes_1_onfocus(this, iSeqRow) });
  $('#id_sc_field_img_cups' + iSeqRow).bind('blur', function() { sc_gs_form_conducta_img_cups_onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_gs_form_conducta_img_cups_onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_gs_form_conducta_img_cups_onfocus(this, iSeqRow) });
  $('#id_sc_field_img_idcups' + iSeqRow).bind('blur', function() { sc_gs_form_conducta_img_idcups_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_gs_form_conducta_img_idcups_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_gs_form_conducta_img_idcups_onfocus(this, iSeqRow) });
  $('#id_sc_field_img_comentarios' + iSeqRow).bind('blur', function() { sc_gs_form_conducta_img_comentarios_onblur(this, iSeqRow) })
                                             .bind('change', function() { sc_gs_form_conducta_img_comentarios_onchange(this, iSeqRow) })
                                             .bind('focus', function() { sc_gs_form_conducta_img_comentarios_onfocus(this, iSeqRow) });
  $('#id_sc_field_boton_imagen_1' + iSeqRow).bind('blur', function() { sc_gs_form_conducta_boton_imagen_1_onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_gs_form_conducta_boton_imagen_1_onchange(this, iSeqRow) })
                                            .bind('focus', function() { sc_gs_form_conducta_boton_imagen_1_onfocus(this, iSeqRow) });
  $('.sc-ui-radio-tipo_procedimiento' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-checkbox-enviar_notificacion' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-checkbox-tele_medicina' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
} // scJQEventsAdd

function sc_gs_form_conducta_id_consulta_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_conducta_cita_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_conducta_consulta_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_conducta_control_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_conducta_fecha_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_conducta_fecha_hora_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_conducta_departamento_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_conducta_ciudad_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_conducta_nombre_ac_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_conducta_parentesco_ac_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_conducta_responsable_ac_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_conducta_telefono_ac_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_conducta_codigo_consulta_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_conducta_finalidad_consulta_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_conducta_causa_externa_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_conducta_edad_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_conducta_motivo_consulta_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_conducta_enf_actual_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_conducta_origen_enfermedad_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_conducta_lab_tipo_consulta_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_conducta_lab_aptitud_especifica_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_conducta_lab_empresa_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_conducta_lab_cargo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_conducta_temperatura_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_conducta_presion_sistolica_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_conducta_presion_diastolica_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_conducta_saturometria_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_conducta_frec_respiratoria_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_conducta_frec_cardiaca_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_conducta_talla_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_conducta_peso_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_conducta_imc_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_conducta_hallazgos_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_conducta_sist_osteo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_conducta_sist_neuro_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_conducta_sist_respiratorio_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_conducta_sist_gastro_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_conducta_sist_cardio_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_conducta_sist_endo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_conducta_sist_hema_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_conducta_sist_renal_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_conducta_sist_otros_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_conducta_analisis_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_conducta_recomendaciones_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_conducta_validate_recomendaciones();
  scCssBlur(oThis);
}

function sc_gs_form_conducta_recomendaciones_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_conducta_recomendaciones_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_conducta_dias_incapacidad_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_conducta_validate_dias_incapacidad();
  scCssBlur(oThis);
}

function sc_gs_form_conducta_dias_incapacidad_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_gs_form_conducta_event_dias_incapacidad_onchange();
}

function sc_gs_form_conducta_dias_incapacidad_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_conducta_fecha_incap_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_conducta_validate_fecha_incap();
  scCssBlur(oThis);
}

function sc_gs_form_conducta_fecha_incap_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_gs_form_conducta_event_fecha_incap_onchange();
}

function sc_gs_form_conducta_fecha_incap_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_conducta_telemedicina_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_conducta_estado_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_conducta_boton_imagen_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_conducta_boton_intercon_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_conducta_validate_boton_intercon();
  scCssBlur(oThis);
}

function sc_gs_form_conducta_boton_intercon_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_conducta_boton_intercon_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_conducta_boton_para_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_conducta_validate_boton_para();
  scCssBlur(oThis);
}

function sc_gs_form_conducta_boton_para_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_conducta_boton_para_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_conducta_boton_prescrip_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_conducta_validate_boton_prescrip();
  scCssBlur(oThis);
}

function sc_gs_form_conducta_boton_prescrip_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_conducta_boton_prescrip_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_conducta_boton_proce_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_conducta_validate_boton_proce();
  scCssBlur(oThis);
}

function sc_gs_form_conducta_boton_proce_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_conducta_boton_proce_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_conducta_imagen_descripcion_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_conducta_imagen_tipo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_conducta_intercon_anotaciones_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_conducta_validate_intercon_anotaciones();
  scCssBlur(oThis);
}

function sc_gs_form_conducta_intercon_anotaciones_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_conducta_intercon_anotaciones_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_conducta_intercon_cups_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_conducta_validate_intercon_cups();
  scCssBlur(oThis);
}

function sc_gs_form_conducta_intercon_cups_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_gs_form_conducta_event_intercon_cups_onchange();
}

function sc_gs_form_conducta_intercon_cups_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_conducta_intercon_descripcion_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_conducta_validate_intercon_descripcion();
  scCssBlur(oThis);
}

function sc_gs_form_conducta_intercon_descripcion_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_gs_form_conducta_event_intercon_descripcion_onchange();
}

function sc_gs_form_conducta_intercon_descripcion_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_gs_form_conducta_para_comentarios_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_conducta_validate_para_comentarios();
  scCssBlur(oThis);
}

function sc_gs_form_conducta_para_comentarios_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_conducta_para_comentarios_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_conducta_para_cups_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_conducta_validate_para_cups();
  scCssBlur(oThis);
}

function sc_gs_form_conducta_para_cups_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_gs_form_conducta_event_para_cups_onchange();
}

function sc_gs_form_conducta_para_cups_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_conducta_para_idcups_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_conducta_validate_para_idcups();
  scCssBlur(oThis);
}

function sc_gs_form_conducta_para_idcups_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_gs_form_conducta_event_para_idcups_onchange();
}

function sc_gs_form_conducta_para_idcups_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_gs_form_conducta_prescrip_anotaciones_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_conducta_validate_prescrip_anotaciones();
  scCssBlur(oThis);
}

function sc_gs_form_conducta_prescrip_anotaciones_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_conducta_prescrip_anotaciones_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_conducta_prescrip_dosis_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_conducta_validate_prescrip_dosis();
  scCssBlur(oThis);
}

function sc_gs_form_conducta_prescrip_dosis_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_conducta_prescrip_dosis_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_conducta_prescrip_medicamento_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_conducta_validate_prescrip_medicamento();
  scCssBlur(oThis);
}

function sc_gs_form_conducta_prescrip_medicamento_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_conducta_prescrip_medicamento_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_conducta_proce_anotaciones_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_conducta_validate_proce_anotaciones();
  scCssBlur(oThis);
}

function sc_gs_form_conducta_proce_anotaciones_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_conducta_proce_anotaciones_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_conducta_proce_codcups_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_conducta_validate_proce_codcups();
  scCssBlur(oThis);
}

function sc_gs_form_conducta_proce_codcups_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_gs_form_conducta_event_proce_codcups_onchange();
}

function sc_gs_form_conducta_proce_codcups_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_conducta_proce_idcups_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_conducta_validate_proce_idcups();
  scCssBlur(oThis);
}

function sc_gs_form_conducta_proce_idcups_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_gs_form_conducta_event_proce_idcups_onchange();
}

function sc_gs_form_conducta_proce_idcups_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_gs_form_conducta_detalle_imagenes_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_conducta_detalle_paraclinicos_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_conducta_validate_detalle_paraclinicos();
  scCssBlur(oThis);
}

function sc_gs_form_conducta_detalle_paraclinicos_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_conducta_detalle_paraclinicos_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_conducta_detalle_procedimientos_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_conducta_validate_detalle_procedimientos();
  scCssBlur(oThis);
}

function sc_gs_form_conducta_detalle_procedimientos_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_conducta_detalle_procedimientos_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_conducta_detalle_interconsulta_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_conducta_validate_detalle_interconsulta();
  scCssBlur(oThis);
}

function sc_gs_form_conducta_detalle_interconsulta_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_conducta_detalle_interconsulta_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_conducta_detalle_prescripcion_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_conducta_validate_detalle_prescripcion();
  scCssBlur(oThis);
}

function sc_gs_form_conducta_detalle_prescripcion_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_conducta_detalle_prescripcion_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_conducta_fecha_fin_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_conducta_validate_fecha_fin();
  scCssBlur(oThis);
}

function sc_gs_form_conducta_fecha_fin_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_conducta_fecha_fin_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_conducta_plantilla_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_conducta_validate_plantilla();
  scCssBlur(oThis);
}

function sc_gs_form_conducta_plantilla_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_conducta_plantilla_onclick(oThis, iSeqRow) {
  do_ajax_gs_form_conducta_event_plantilla_onclick();
}

function sc_gs_form_conducta_plantilla_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_conducta_tipo_procedimiento_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_conducta_validate_tipo_procedimiento();
  scCssBlur(oThis);
}

function sc_gs_form_conducta_tipo_procedimiento_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_conducta_tipo_procedimiento_onclick(oThis, iSeqRow) {
  do_ajax_gs_form_conducta_event_tipo_procedimiento_onclick();
}

function sc_gs_form_conducta_tipo_procedimiento_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_conducta_fecha_control_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_conducta_hora_control_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_conducta_enviar_notificacion_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_conducta_tele_medicina_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_conducta_detalle_imagenes_1_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_conducta_validate_detalle_imagenes_1();
  scCssBlur(oThis);
}

function sc_gs_form_conducta_detalle_imagenes_1_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_conducta_detalle_imagenes_1_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_conducta_img_cups_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_conducta_validate_img_cups();
  scCssBlur(oThis);
}

function sc_gs_form_conducta_img_cups_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_gs_form_conducta_event_img_cups_onchange();
}

function sc_gs_form_conducta_img_cups_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_conducta_img_idcups_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_conducta_validate_img_idcups();
  scCssBlur(oThis);
}

function sc_gs_form_conducta_img_idcups_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_gs_form_conducta_event_img_idcups_onchange();
}

function sc_gs_form_conducta_img_idcups_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_gs_form_conducta_img_comentarios_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_conducta_validate_img_comentarios();
  scCssBlur(oThis);
}

function sc_gs_form_conducta_img_comentarios_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_conducta_img_comentarios_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_conducta_boton_imagen_1_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_conducta_validate_boton_imagen_1();
  scCssBlur(oThis);
}

function sc_gs_form_conducta_boton_imagen_1_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_conducta_boton_imagen_1_onfocus(oThis, iSeqRow) {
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
	if ("12" == block) {
		displayChange_block_12(status);
	}
}

function displayChange_block_0(status) {
	displayChange_field("img_cups", "", status);
	displayChange_field("img_idcups", "", status);
	displayChange_field("img_comentarios", "", status);
	displayChange_field("boton_imagen_1", "", status);
}

function displayChange_block_1(status) {
	displayChange_field("detalle_imagenes_1", "", status);
}

function displayChange_block_2(status) {
	displayChange_field("para_cups", "", status);
	displayChange_field("para_idcups", "", status);
	displayChange_field("para_comentarios", "", status);
	displayChange_field("boton_para", "", status);
}

function displayChange_block_3(status) {
	displayChange_field("detalle_paraclinicos", "", status);
}

function displayChange_block_4(status) {
	displayChange_field("tipo_procedimiento", "", status);
}

function displayChange_block_5(status) {
	displayChange_field("proce_codcups", "", status);
	displayChange_field("proce_idcups", "", status);
	displayChange_field("proce_anotaciones", "", status);
	displayChange_field("boton_proce", "", status);
}

function displayChange_block_6(status) {
	displayChange_field("detalle_procedimientos", "", status);
}

function displayChange_block_7(status) {
	displayChange_field("intercon_cups", "", status);
	displayChange_field("intercon_descripcion", "", status);
	displayChange_field("intercon_anotaciones", "", status);
	displayChange_field("boton_intercon", "", status);
}

function displayChange_block_8(status) {
	displayChange_field("detalle_interconsulta", "", status);
}

function displayChange_block_9(status) {
	displayChange_field("prescrip_medicamento", "", status);
	displayChange_field("prescrip_dosis", "", status);
	displayChange_field("prescrip_anotaciones", "", status);
	displayChange_field("boton_prescrip", "", status);
}

function displayChange_block_10(status) {
	displayChange_field("detalle_prescripcion", "", status);
}

function displayChange_block_11(status) {
	displayChange_field("plantilla", "", status);
	displayChange_field("recomendaciones", "", status);
}

function displayChange_block_12(status) {
	displayChange_field("dias_incapacidad", "", status);
	displayChange_field("fecha_incap", "", status);
	displayChange_field("fecha_fin", "", status);
}

function displayChange_row(row, status) {
	displayChange_field_img_cups(row, status);
	displayChange_field_img_idcups(row, status);
	displayChange_field_img_comentarios(row, status);
	displayChange_field_boton_imagen_1(row, status);
	displayChange_field_detalle_imagenes_1(row, status);
	displayChange_field_para_cups(row, status);
	displayChange_field_para_idcups(row, status);
	displayChange_field_para_comentarios(row, status);
	displayChange_field_boton_para(row, status);
	displayChange_field_detalle_paraclinicos(row, status);
	displayChange_field_tipo_procedimiento(row, status);
	displayChange_field_proce_codcups(row, status);
	displayChange_field_proce_idcups(row, status);
	displayChange_field_proce_anotaciones(row, status);
	displayChange_field_boton_proce(row, status);
	displayChange_field_detalle_procedimientos(row, status);
	displayChange_field_intercon_cups(row, status);
	displayChange_field_intercon_descripcion(row, status);
	displayChange_field_intercon_anotaciones(row, status);
	displayChange_field_boton_intercon(row, status);
	displayChange_field_detalle_interconsulta(row, status);
	displayChange_field_prescrip_medicamento(row, status);
	displayChange_field_prescrip_dosis(row, status);
	displayChange_field_prescrip_anotaciones(row, status);
	displayChange_field_boton_prescrip(row, status);
	displayChange_field_detalle_prescripcion(row, status);
	displayChange_field_plantilla(row, status);
	displayChange_field_recomendaciones(row, status);
	displayChange_field_dias_incapacidad(row, status);
	displayChange_field_fecha_incap(row, status);
	displayChange_field_fecha_fin(row, status);
}

function displayChange_field(field, row, status) {
	if ("img_cups" == field) {
		displayChange_field_img_cups(row, status);
	}
	if ("img_idcups" == field) {
		displayChange_field_img_idcups(row, status);
	}
	if ("img_comentarios" == field) {
		displayChange_field_img_comentarios(row, status);
	}
	if ("boton_imagen_1" == field) {
		displayChange_field_boton_imagen_1(row, status);
	}
	if ("detalle_imagenes_1" == field) {
		displayChange_field_detalle_imagenes_1(row, status);
	}
	if ("para_cups" == field) {
		displayChange_field_para_cups(row, status);
	}
	if ("para_idcups" == field) {
		displayChange_field_para_idcups(row, status);
	}
	if ("para_comentarios" == field) {
		displayChange_field_para_comentarios(row, status);
	}
	if ("boton_para" == field) {
		displayChange_field_boton_para(row, status);
	}
	if ("detalle_paraclinicos" == field) {
		displayChange_field_detalle_paraclinicos(row, status);
	}
	if ("tipo_procedimiento" == field) {
		displayChange_field_tipo_procedimiento(row, status);
	}
	if ("proce_codcups" == field) {
		displayChange_field_proce_codcups(row, status);
	}
	if ("proce_idcups" == field) {
		displayChange_field_proce_idcups(row, status);
	}
	if ("proce_anotaciones" == field) {
		displayChange_field_proce_anotaciones(row, status);
	}
	if ("boton_proce" == field) {
		displayChange_field_boton_proce(row, status);
	}
	if ("detalle_procedimientos" == field) {
		displayChange_field_detalle_procedimientos(row, status);
	}
	if ("intercon_cups" == field) {
		displayChange_field_intercon_cups(row, status);
	}
	if ("intercon_descripcion" == field) {
		displayChange_field_intercon_descripcion(row, status);
	}
	if ("intercon_anotaciones" == field) {
		displayChange_field_intercon_anotaciones(row, status);
	}
	if ("boton_intercon" == field) {
		displayChange_field_boton_intercon(row, status);
	}
	if ("detalle_interconsulta" == field) {
		displayChange_field_detalle_interconsulta(row, status);
	}
	if ("prescrip_medicamento" == field) {
		displayChange_field_prescrip_medicamento(row, status);
	}
	if ("prescrip_dosis" == field) {
		displayChange_field_prescrip_dosis(row, status);
	}
	if ("prescrip_anotaciones" == field) {
		displayChange_field_prescrip_anotaciones(row, status);
	}
	if ("boton_prescrip" == field) {
		displayChange_field_boton_prescrip(row, status);
	}
	if ("detalle_prescripcion" == field) {
		displayChange_field_detalle_prescripcion(row, status);
	}
	if ("plantilla" == field) {
		displayChange_field_plantilla(row, status);
	}
	if ("recomendaciones" == field) {
		displayChange_field_recomendaciones(row, status);
	}
	if ("dias_incapacidad" == field) {
		displayChange_field_dias_incapacidad(row, status);
	}
	if ("fecha_incap" == field) {
		displayChange_field_fecha_incap(row, status);
	}
	if ("fecha_fin" == field) {
		displayChange_field_fecha_fin(row, status);
	}
}

function displayChange_field_img_cups(row, status) {
}

function displayChange_field_img_idcups(row, status) {
}

function displayChange_field_img_comentarios(row, status) {
}

function displayChange_field_boton_imagen_1(row, status) {
}

function displayChange_field_detalle_imagenes_1(row, status) {
	if ("on" == status && typeof $("#nmsc_iframe_liga_gs_form_conducta_imagenes_1")[0].contentWindow.scRecreateSelect2 === "function") {
		$("#nmsc_iframe_liga_gs_form_conducta_imagenes_1")[0].contentWindow.scRecreateSelect2();
	}
}

function displayChange_field_para_cups(row, status) {
}

function displayChange_field_para_idcups(row, status) {
}

function displayChange_field_para_comentarios(row, status) {
}

function displayChange_field_boton_para(row, status) {
}

function displayChange_field_detalle_paraclinicos(row, status) {
	if ("on" == status && typeof $("#nmsc_iframe_liga_gs_form_conducta_paraclinicos")[0].contentWindow.scRecreateSelect2 === "function") {
		$("#nmsc_iframe_liga_gs_form_conducta_paraclinicos")[0].contentWindow.scRecreateSelect2();
	}
}

function displayChange_field_tipo_procedimiento(row, status) {
}

function displayChange_field_proce_codcups(row, status) {
}

function displayChange_field_proce_idcups(row, status) {
}

function displayChange_field_proce_anotaciones(row, status) {
}

function displayChange_field_boton_proce(row, status) {
}

function displayChange_field_detalle_procedimientos(row, status) {
	if ("on" == status && typeof $("#nmsc_iframe_liga_gs_form_conducta_procedimientos")[0].contentWindow.scRecreateSelect2 === "function") {
		$("#nmsc_iframe_liga_gs_form_conducta_procedimientos")[0].contentWindow.scRecreateSelect2();
	}
}

function displayChange_field_intercon_cups(row, status) {
}

function displayChange_field_intercon_descripcion(row, status) {
}

function displayChange_field_intercon_anotaciones(row, status) {
}

function displayChange_field_boton_intercon(row, status) {
}

function displayChange_field_detalle_interconsulta(row, status) {
	if ("on" == status && typeof $("#nmsc_iframe_liga_gs_form_conducta_interconsulta")[0].contentWindow.scRecreateSelect2 === "function") {
		$("#nmsc_iframe_liga_gs_form_conducta_interconsulta")[0].contentWindow.scRecreateSelect2();
	}
}

function displayChange_field_prescrip_medicamento(row, status) {
}

function displayChange_field_prescrip_dosis(row, status) {
}

function displayChange_field_prescrip_anotaciones(row, status) {
}

function displayChange_field_boton_prescrip(row, status) {
}

function displayChange_field_detalle_prescripcion(row, status) {
	if ("on" == status && typeof $("#nmsc_iframe_liga_gs_form_conducta_prescripcion")[0].contentWindow.scRecreateSelect2 === "function") {
		$("#nmsc_iframe_liga_gs_form_conducta_prescripcion")[0].contentWindow.scRecreateSelect2();
	}
}

function displayChange_field_plantilla(row, status) {
}

function displayChange_field_recomendaciones(row, status) {
}

function displayChange_field_dias_incapacidad(row, status) {
}

function displayChange_field_fecha_incap(row, status) {
}

function displayChange_field_fecha_fin(row, status) {
}

function scRecreateSelect2() {
}
function scResetPagesDisplay() {
	$(".sc-form-page").show();
}

function scHidePage(pageNo) {
	$("#id_gs_form_conducta_form" + pageNo).hide();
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
  $("#id_sc_field_fecha_incap" + iSeqRow).datepicker({
    beforeShow: function(input, inst) {
      var $oField = $(this),
          aParts  = $oField.val().split(" "),
          sTime   = "";
      sc_jq_calendar_value["#id_sc_field_fecha_incap" + iSeqRow] = $oField.val();
    },
    onClose: function(dateText, inst) {
      do_ajax_gs_form_conducta_validate_fecha_incap(iSeqRow);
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
      do_ajax_gs_form_conducta_validate_fecha(iSeqRow);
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
  $("#id_sc_field_fecha_control" + iSeqRow).datepicker({
    beforeShow: function(input, inst) {
      var $oField = $(this),
          aParts  = $oField.val().split(" "),
          sTime   = "";
      sc_jq_calendar_value["#id_sc_field_fecha_control" + iSeqRow] = $oField.val();
    },
    onClose: function(dateText, inst) {
      do_ajax_gs_form_conducta_validate_fecha_control(iSeqRow);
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
    dateFormat: "<?php echo $this->jqueryCalendarDtFormat("" . str_replace(array('/', 'aaaa', $_SESSION['scriptcase']['reg_conf']['date_sep']), array('', 'yyyy', ''), $this->field_config['fecha_control']['date_format']) . "", "" . $_SESSION['scriptcase']['reg_conf']['date_sep'] . ""); ?>",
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

var sc_jq_timepicker_value = {};

function scJQTimePickerAdd(iSeqRow) {
  $("#id_sc_field_hora_control" + iSeqRow).timepicker({
    beforeShow: function(input, inst) {
      var $oField = $(this),
          aParts  = $oField.val().split(" "),
          sTime   = "";
      sc_jq_timepicker_value["#id_sc_field_hora_control" + iSeqRow] = $oField.val();
    },
    onClose: function(dateText, inst) {
      if (sc_jq_timepicker_value["#id_sc_field_hora_control" + iSeqRow] != dateText) {
        $("#id_sc_field_hora_control" + iSeqRow).trigger('change');
      }
    },
    hourText: "<?php   echo html_entity_decode($this->Ini->Nm_lang['lang_jscr_hour'], ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>",
    minuteText: "<?php echo html_entity_decode($this->Ini->Nm_lang['lang_jscr_mint'], ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>",
    timeSeparator: ":",
  });

} // scJQTimePickerAdd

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
                         $(t).html("<a href=\"javascript:nm_mostra_doc('0', '"+rs2+"', 'gs_form_conducta')\">"+$('#id_read_on_'+field+iSeqRow).text()+"</a>");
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
  if (null == specificField || "imagen_tipo" == specificField) {
    scJQSelect2Add_imagen_tipo(seqRow);
  }
} // scJQSelect2Add

function scJQSelect2Add_imagen_tipo(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_imagen_tipo_obj" : "#id_sc_field_imagen_tipo" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_imagen_tipo_obj',
      dropdownCssClass: 'css_imagen_tipo_obj',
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
  scJQTimePickerAdd(iLine);
  scJQUploadAdd(iLine);
  scJQSelect2Add(iLine);
  setTimeout(function () { if ('function' == typeof displayChange_field_imagen_tipo) { displayChange_field_imagen_tipo(iLine, "on"); } }, 150);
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

