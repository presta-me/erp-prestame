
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

  if ($oField.length > 0) {
    switch ($oField[0].name) {
      case 'numero_solicitud':
      case 'fecha_solicitud':
      case 'empleado_solicitante':
      case 'cargo_empleado_solicitante':
      case 'fecha_vinculacion':
      case 'tipo_contrato':
      case 'duracion_meses':
      case 'departamento':
      case 'municipio':
      case 'subcentro':
      case 'observacion':
      case 'descripcion_obra':
        sc_exib_ocult_pag('form_rh_solicitud_empleado_form0');
        break;
      case 'iden':
      case 'nom':
      case 'motivo':
      case 'cargo':
      case 'experiencia':
      case 'salario':
      case 'aux_transporte':
      case 'dotacion':
      case 'aux_gastos_fam':
      case 'computador':
      case 'celular':
      case 'correo_corporativo':
      case 'obs':
      case 'insertar':
      case 'detalle':
        sc_exib_ocult_pag('form_rh_solicitud_empleado_form1');
        break;
    }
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
  scEventControl_data["numero_solicitud" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["fecha_solicitud" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["empleado_solicitante" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cargo_empleado_solicitante" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["fecha_vinculacion" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["tipo_contrato" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["duracion_meses" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["departamento" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["municipio" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["subcentro" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["observacion" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["descripcion_obra" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["iden" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["nom" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["motivo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cargo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["experiencia" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["salario" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["aux_transporte" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["dotacion" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["aux_gastos_fam" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["computador" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["celular" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["correo_corporativo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["obs" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["insertar" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["detalle" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["numero_solicitud" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["numero_solicitud" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["fecha_solicitud" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["fecha_solicitud" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["empleado_solicitante" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["empleado_solicitante" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cargo_empleado_solicitante" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cargo_empleado_solicitante" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["fecha_vinculacion" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["fecha_vinculacion" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["tipo_contrato" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tipo_contrato" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["duracion_meses" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["duracion_meses" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["departamento" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["departamento" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["municipio" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["municipio" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["subcentro" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["subcentro" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["observacion" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["observacion" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["descripcion_obra" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["descripcion_obra" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["iden" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["iden" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["nom" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["nom" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["motivo" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["motivo" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cargo" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cargo" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["experiencia" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["experiencia" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["salario" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["salario" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["aux_transporte" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["aux_transporte" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["dotacion" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["dotacion" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["aux_gastos_fam" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["aux_gastos_fam" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["computador" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["computador" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["celular" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["celular" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["correo_corporativo" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["correo_corporativo" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["obs" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["obs" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["insertar" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["insertar" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["detalle" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["detalle" + iSeqRow]["change"]) {
    return true;
  }
  return false;
} // scEventControl_active

function scEventControl_onFocus(oField, iSeq) {
  var fieldId, fieldName;
  fieldId = $(oField).attr("id");
  fieldName = fieldId.substr(12);
  scEventControl_data[fieldName]["blur"] = true;
  if ("empleado_solicitante" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("cargo_empleado_solicitante" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("tipo_contrato" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("departamento" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("municipio" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("subcentro" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("motivo" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("cargo" + iSeq == fieldName) {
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
  $('#id_sc_field_id' + iSeqRow).bind('change', function() { sc_form_rh_solicitud_empleado_id_onchange(this, iSeqRow) });
  $('#id_sc_field_empleado_solicitante' + iSeqRow).bind('blur', function() { sc_form_rh_solicitud_empleado_empleado_solicitante_onblur(this, iSeqRow) })
                                                  .bind('change', function() { sc_form_rh_solicitud_empleado_empleado_solicitante_onchange(this, iSeqRow) })
                                                  .bind('focus', function() { sc_form_rh_solicitud_empleado_empleado_solicitante_onfocus(this, iSeqRow) });
  $('#id_sc_field_cargo_empleado_solicitante' + iSeqRow).bind('blur', function() { sc_form_rh_solicitud_empleado_cargo_empleado_solicitante_onblur(this, iSeqRow) })
                                                        .bind('change', function() { sc_form_rh_solicitud_empleado_cargo_empleado_solicitante_onchange(this, iSeqRow) })
                                                        .bind('focus', function() { sc_form_rh_solicitud_empleado_cargo_empleado_solicitante_onfocus(this, iSeqRow) });
  $('#id_sc_field_fecha_solicitud' + iSeqRow).bind('blur', function() { sc_form_rh_solicitud_empleado_fecha_solicitud_onblur(this, iSeqRow) })
                                             .bind('change', function() { sc_form_rh_solicitud_empleado_fecha_solicitud_onchange(this, iSeqRow) })
                                             .bind('focus', function() { sc_form_rh_solicitud_empleado_fecha_solicitud_onfocus(this, iSeqRow) });
  $('#id_sc_field_fecha_vinculacion' + iSeqRow).bind('blur', function() { sc_form_rh_solicitud_empleado_fecha_vinculacion_onblur(this, iSeqRow) })
                                               .bind('change', function() { sc_form_rh_solicitud_empleado_fecha_vinculacion_onchange(this, iSeqRow) })
                                               .bind('focus', function() { sc_form_rh_solicitud_empleado_fecha_vinculacion_onfocus(this, iSeqRow) });
  $('#id_sc_field_subcentro' + iSeqRow).bind('blur', function() { sc_form_rh_solicitud_empleado_subcentro_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_form_rh_solicitud_empleado_subcentro_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_rh_solicitud_empleado_subcentro_onfocus(this, iSeqRow) });
  $('#id_sc_field_tipo_contrato' + iSeqRow).bind('blur', function() { sc_form_rh_solicitud_empleado_tipo_contrato_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_form_rh_solicitud_empleado_tipo_contrato_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_form_rh_solicitud_empleado_tipo_contrato_onfocus(this, iSeqRow) });
  $('#id_sc_field_municipio' + iSeqRow).bind('blur', function() { sc_form_rh_solicitud_empleado_municipio_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_form_rh_solicitud_empleado_municipio_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_rh_solicitud_empleado_municipio_onfocus(this, iSeqRow) });
  $('#id_sc_field_departamento' + iSeqRow).bind('blur', function() { sc_form_rh_solicitud_empleado_departamento_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_form_rh_solicitud_empleado_departamento_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_rh_solicitud_empleado_departamento_onfocus(this, iSeqRow) });
  $('#id_sc_field_observacion' + iSeqRow).bind('blur', function() { sc_form_rh_solicitud_empleado_observacion_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_form_rh_solicitud_empleado_observacion_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_rh_solicitud_empleado_observacion_onfocus(this, iSeqRow) });
  $('#id_sc_field_estado' + iSeqRow).bind('change', function() { sc_form_rh_solicitud_empleado_estado_onchange(this, iSeqRow) });
  $('#id_sc_field_numero_solicitud' + iSeqRow).bind('blur', function() { sc_form_rh_solicitud_empleado_numero_solicitud_onblur(this, iSeqRow) })
                                              .bind('change', function() { sc_form_rh_solicitud_empleado_numero_solicitud_onchange(this, iSeqRow) })
                                              .bind('focus', function() { sc_form_rh_solicitud_empleado_numero_solicitud_onfocus(this, iSeqRow) });
  $('#id_sc_field_descripcion_obra' + iSeqRow).bind('blur', function() { sc_form_rh_solicitud_empleado_descripcion_obra_onblur(this, iSeqRow) })
                                              .bind('change', function() { sc_form_rh_solicitud_empleado_descripcion_obra_onchange(this, iSeqRow) })
                                              .bind('focus', function() { sc_form_rh_solicitud_empleado_descripcion_obra_onfocus(this, iSeqRow) });
  $('#id_sc_field_duracion_meses' + iSeqRow).bind('blur', function() { sc_form_rh_solicitud_empleado_duracion_meses_onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_form_rh_solicitud_empleado_duracion_meses_onchange(this, iSeqRow) })
                                            .bind('focus', function() { sc_form_rh_solicitud_empleado_duracion_meses_onfocus(this, iSeqRow) });
  $('#id_sc_field_aux_gastos_fam' + iSeqRow).bind('blur', function() { sc_form_rh_solicitud_empleado_aux_gastos_fam_onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_form_rh_solicitud_empleado_aux_gastos_fam_onchange(this, iSeqRow) })
                                            .bind('focus', function() { sc_form_rh_solicitud_empleado_aux_gastos_fam_onfocus(this, iSeqRow) });
  $('#id_sc_field_aux_transporte' + iSeqRow).bind('blur', function() { sc_form_rh_solicitud_empleado_aux_transporte_onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_form_rh_solicitud_empleado_aux_transporte_onchange(this, iSeqRow) })
                                            .bind('focus', function() { sc_form_rh_solicitud_empleado_aux_transporte_onfocus(this, iSeqRow) });
  $('#id_sc_field_cargo' + iSeqRow).bind('blur', function() { sc_form_rh_solicitud_empleado_cargo_onblur(this, iSeqRow) })
                                   .bind('change', function() { sc_form_rh_solicitud_empleado_cargo_onchange(this, iSeqRow) })
                                   .bind('focus', function() { sc_form_rh_solicitud_empleado_cargo_onfocus(this, iSeqRow) });
  $('#id_sc_field_celular' + iSeqRow).bind('blur', function() { sc_form_rh_solicitud_empleado_celular_onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_form_rh_solicitud_empleado_celular_onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_rh_solicitud_empleado_celular_onfocus(this, iSeqRow) });
  $('#id_sc_field_computador' + iSeqRow).bind('blur', function() { sc_form_rh_solicitud_empleado_computador_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_form_rh_solicitud_empleado_computador_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_rh_solicitud_empleado_computador_onfocus(this, iSeqRow) });
  $('#id_sc_field_correo_corporativo' + iSeqRow).bind('blur', function() { sc_form_rh_solicitud_empleado_correo_corporativo_onblur(this, iSeqRow) })
                                                .bind('change', function() { sc_form_rh_solicitud_empleado_correo_corporativo_onchange(this, iSeqRow) })
                                                .bind('focus', function() { sc_form_rh_solicitud_empleado_correo_corporativo_onfocus(this, iSeqRow) });
  $('#id_sc_field_detalle' + iSeqRow).bind('blur', function() { sc_form_rh_solicitud_empleado_detalle_onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_form_rh_solicitud_empleado_detalle_onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_rh_solicitud_empleado_detalle_onfocus(this, iSeqRow) });
  $('#id_sc_field_dotacion' + iSeqRow).bind('blur', function() { sc_form_rh_solicitud_empleado_dotacion_onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_form_rh_solicitud_empleado_dotacion_onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_rh_solicitud_empleado_dotacion_onfocus(this, iSeqRow) });
  $('#id_sc_field_experiencia' + iSeqRow).bind('blur', function() { sc_form_rh_solicitud_empleado_experiencia_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_form_rh_solicitud_empleado_experiencia_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_rh_solicitud_empleado_experiencia_onfocus(this, iSeqRow) });
  $('#id_sc_field_iden' + iSeqRow).bind('blur', function() { sc_form_rh_solicitud_empleado_iden_onblur(this, iSeqRow) })
                                  .bind('change', function() { sc_form_rh_solicitud_empleado_iden_onchange(this, iSeqRow) })
                                  .bind('focus', function() { sc_form_rh_solicitud_empleado_iden_onfocus(this, iSeqRow) });
  $('#id_sc_field_insertar' + iSeqRow).bind('blur', function() { sc_form_rh_solicitud_empleado_insertar_onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_form_rh_solicitud_empleado_insertar_onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_rh_solicitud_empleado_insertar_onfocus(this, iSeqRow) });
  $('#id_sc_field_motivo' + iSeqRow).bind('blur', function() { sc_form_rh_solicitud_empleado_motivo_onblur(this, iSeqRow) })
                                    .bind('change', function() { sc_form_rh_solicitud_empleado_motivo_onchange(this, iSeqRow) })
                                    .bind('focus', function() { sc_form_rh_solicitud_empleado_motivo_onfocus(this, iSeqRow) });
  $('#id_sc_field_nom' + iSeqRow).bind('blur', function() { sc_form_rh_solicitud_empleado_nom_onblur(this, iSeqRow) })
                                 .bind('change', function() { sc_form_rh_solicitud_empleado_nom_onchange(this, iSeqRow) })
                                 .bind('focus', function() { sc_form_rh_solicitud_empleado_nom_onfocus(this, iSeqRow) });
  $('#id_sc_field_salario' + iSeqRow).bind('blur', function() { sc_form_rh_solicitud_empleado_salario_onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_form_rh_solicitud_empleado_salario_onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_rh_solicitud_empleado_salario_onfocus(this, iSeqRow) });
  $('#id_sc_field_obs' + iSeqRow).bind('blur', function() { sc_form_rh_solicitud_empleado_obs_onblur(this, iSeqRow) })
                                 .bind('change', function() { sc_form_rh_solicitud_empleado_obs_onchange(this, iSeqRow) })
                                 .bind('focus', function() { sc_form_rh_solicitud_empleado_obs_onfocus(this, iSeqRow) });
  $('.sc-ui-radio-aux_transporte' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-radio-dotacion' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-checkbox-aux_gastos_fam' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-radio-computador' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-radio-celular' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-radio-correo_corporativo' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
} // scJQEventsAdd

function sc_form_rh_solicitud_empleado_id_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_solicitud_empleado_empleado_solicitante_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_solicitud_empleado_validate_empleado_solicitante();
  scCssBlur(oThis);
}

function sc_form_rh_solicitud_empleado_empleado_solicitante_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_form_rh_solicitud_empleado_refresh_empleado_solicitante();
}

function sc_form_rh_solicitud_empleado_empleado_solicitante_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_rh_solicitud_empleado_cargo_empleado_solicitante_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_solicitud_empleado_validate_cargo_empleado_solicitante();
  scCssBlur(oThis);
}

function sc_form_rh_solicitud_empleado_cargo_empleado_solicitante_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_solicitud_empleado_cargo_empleado_solicitante_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_rh_solicitud_empleado_fecha_solicitud_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_solicitud_empleado_validate_fecha_solicitud();
  scCssBlur(oThis);
}

function sc_form_rh_solicitud_empleado_fecha_solicitud_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_solicitud_empleado_fecha_solicitud_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_rh_solicitud_empleado_fecha_vinculacion_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_solicitud_empleado_validate_fecha_vinculacion();
  scCssBlur(oThis);
}

function sc_form_rh_solicitud_empleado_fecha_vinculacion_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_solicitud_empleado_fecha_vinculacion_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_rh_solicitud_empleado_subcentro_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_solicitud_empleado_validate_subcentro();
  scCssBlur(oThis);
}

function sc_form_rh_solicitud_empleado_subcentro_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_solicitud_empleado_subcentro_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_rh_solicitud_empleado_tipo_contrato_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_solicitud_empleado_validate_tipo_contrato();
  scCssBlur(oThis);
}

function sc_form_rh_solicitud_empleado_tipo_contrato_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_solicitud_empleado_tipo_contrato_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_rh_solicitud_empleado_municipio_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_solicitud_empleado_validate_municipio();
  scCssBlur(oThis);
}

function sc_form_rh_solicitud_empleado_municipio_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_solicitud_empleado_municipio_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_rh_solicitud_empleado_departamento_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_solicitud_empleado_validate_departamento();
  scCssBlur(oThis);
}

function sc_form_rh_solicitud_empleado_departamento_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_form_rh_solicitud_empleado_refresh_departamento();
}

function sc_form_rh_solicitud_empleado_departamento_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_rh_solicitud_empleado_observacion_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_solicitud_empleado_validate_observacion();
  scCssBlur(oThis);
}

function sc_form_rh_solicitud_empleado_observacion_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_solicitud_empleado_observacion_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_rh_solicitud_empleado_estado_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_solicitud_empleado_numero_solicitud_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_solicitud_empleado_validate_numero_solicitud();
  scCssBlur(oThis);
}

function sc_form_rh_solicitud_empleado_numero_solicitud_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_solicitud_empleado_numero_solicitud_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_rh_solicitud_empleado_descripcion_obra_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_solicitud_empleado_validate_descripcion_obra();
  scCssBlur(oThis);
}

function sc_form_rh_solicitud_empleado_descripcion_obra_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_solicitud_empleado_descripcion_obra_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_rh_solicitud_empleado_duracion_meses_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_solicitud_empleado_validate_duracion_meses();
  scCssBlur(oThis);
}

function sc_form_rh_solicitud_empleado_duracion_meses_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_solicitud_empleado_duracion_meses_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_rh_solicitud_empleado_aux_gastos_fam_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_solicitud_empleado_validate_aux_gastos_fam();
  scCssBlur(oThis);
}

function sc_form_rh_solicitud_empleado_aux_gastos_fam_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_solicitud_empleado_aux_gastos_fam_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_rh_solicitud_empleado_aux_transporte_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_solicitud_empleado_validate_aux_transporte();
  scCssBlur(oThis);
}

function sc_form_rh_solicitud_empleado_aux_transporte_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_solicitud_empleado_aux_transporte_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_rh_solicitud_empleado_cargo_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_solicitud_empleado_validate_cargo();
  scCssBlur(oThis);
}

function sc_form_rh_solicitud_empleado_cargo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_solicitud_empleado_cargo_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_rh_solicitud_empleado_celular_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_solicitud_empleado_validate_celular();
  scCssBlur(oThis);
}

function sc_form_rh_solicitud_empleado_celular_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_solicitud_empleado_celular_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_rh_solicitud_empleado_computador_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_solicitud_empleado_validate_computador();
  scCssBlur(oThis);
}

function sc_form_rh_solicitud_empleado_computador_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_solicitud_empleado_computador_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_rh_solicitud_empleado_correo_corporativo_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_solicitud_empleado_validate_correo_corporativo();
  scCssBlur(oThis);
}

function sc_form_rh_solicitud_empleado_correo_corporativo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_solicitud_empleado_correo_corporativo_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_rh_solicitud_empleado_detalle_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_solicitud_empleado_validate_detalle();
  scCssBlur(oThis);
}

function sc_form_rh_solicitud_empleado_detalle_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_solicitud_empleado_detalle_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_rh_solicitud_empleado_dotacion_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_solicitud_empleado_validate_dotacion();
  scCssBlur(oThis);
}

function sc_form_rh_solicitud_empleado_dotacion_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_solicitud_empleado_dotacion_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_rh_solicitud_empleado_experiencia_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_solicitud_empleado_validate_experiencia();
  scCssBlur(oThis);
}

function sc_form_rh_solicitud_empleado_experiencia_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_solicitud_empleado_experiencia_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_rh_solicitud_empleado_iden_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_solicitud_empleado_validate_iden();
  scCssBlur(oThis);
}

function sc_form_rh_solicitud_empleado_iden_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_solicitud_empleado_iden_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_rh_solicitud_empleado_insertar_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_solicitud_empleado_validate_insertar();
  scCssBlur(oThis);
}

function sc_form_rh_solicitud_empleado_insertar_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_solicitud_empleado_insertar_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_rh_solicitud_empleado_motivo_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_solicitud_empleado_validate_motivo();
  scCssBlur(oThis);
}

function sc_form_rh_solicitud_empleado_motivo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_solicitud_empleado_motivo_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_rh_solicitud_empleado_nom_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_solicitud_empleado_validate_nom();
  scCssBlur(oThis);
}

function sc_form_rh_solicitud_empleado_nom_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_solicitud_empleado_nom_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
  do_ajax_form_rh_solicitud_empleado_event_nom_onfocus();
}

function sc_form_rh_solicitud_empleado_salario_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_solicitud_empleado_validate_salario();
  scCssBlur(oThis);
}

function sc_form_rh_solicitud_empleado_salario_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_solicitud_empleado_salario_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_rh_solicitud_empleado_obs_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_solicitud_empleado_validate_obs();
  scCssBlur(oThis);
}

function sc_form_rh_solicitud_empleado_obs_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_solicitud_empleado_obs_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function displayChange_page(page, status) {
	if ("0" == page) {
		displayChange_page_0(status);
	}
	if ("1" == page) {
		displayChange_page_1(status);
	}
}

function displayChange_page_0(status) {
	displayChange_block("0", status);
	displayChange_block("1", status);
	displayChange_block("2", status);
}

function displayChange_page_1(status) {
	displayChange_block("3", status);
	displayChange_block("4", status);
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
}

function displayChange_block_0(status) {
	displayChange_field("numero_solicitud", "", status);
	displayChange_field("fecha_solicitud", "", status);
	displayChange_field("empleado_solicitante", "", status);
	displayChange_field("cargo_empleado_solicitante", "", status);
	displayChange_field("fecha_vinculacion", "", status);
	displayChange_field("tipo_contrato", "", status);
	displayChange_field("duracion_meses", "", status);
}

function displayChange_block_1(status) {
	displayChange_field("departamento", "", status);
	displayChange_field("municipio", "", status);
	displayChange_field("subcentro", "", status);
}

function displayChange_block_2(status) {
	displayChange_field("observacion", "", status);
	displayChange_field("descripcion_obra", "", status);
}

function displayChange_block_3(status) {
	displayChange_field("iden", "", status);
	displayChange_field("nom", "", status);
	displayChange_field("motivo", "", status);
	displayChange_field("cargo", "", status);
	displayChange_field("experiencia", "", status);
	displayChange_field("salario", "", status);
	displayChange_field("aux_transporte", "", status);
	displayChange_field("dotacion", "", status);
	displayChange_field("aux_gastos_fam", "", status);
	displayChange_field("computador", "", status);
	displayChange_field("celular", "", status);
	displayChange_field("correo_corporativo", "", status);
	displayChange_field("obs", "", status);
	displayChange_field("insertar", "", status);
}

function displayChange_block_4(status) {
	displayChange_field("detalle", "", status);
}

function displayChange_row(row, status) {
	displayChange_field_numero_solicitud(row, status);
	displayChange_field_fecha_solicitud(row, status);
	displayChange_field_empleado_solicitante(row, status);
	displayChange_field_cargo_empleado_solicitante(row, status);
	displayChange_field_fecha_vinculacion(row, status);
	displayChange_field_tipo_contrato(row, status);
	displayChange_field_duracion_meses(row, status);
	displayChange_field_departamento(row, status);
	displayChange_field_municipio(row, status);
	displayChange_field_subcentro(row, status);
	displayChange_field_observacion(row, status);
	displayChange_field_descripcion_obra(row, status);
	displayChange_field_iden(row, status);
	displayChange_field_nom(row, status);
	displayChange_field_motivo(row, status);
	displayChange_field_cargo(row, status);
	displayChange_field_experiencia(row, status);
	displayChange_field_salario(row, status);
	displayChange_field_aux_transporte(row, status);
	displayChange_field_dotacion(row, status);
	displayChange_field_aux_gastos_fam(row, status);
	displayChange_field_computador(row, status);
	displayChange_field_celular(row, status);
	displayChange_field_correo_corporativo(row, status);
	displayChange_field_obs(row, status);
	displayChange_field_insertar(row, status);
	displayChange_field_detalle(row, status);
}

function displayChange_field(field, row, status) {
	if ("numero_solicitud" == field) {
		displayChange_field_numero_solicitud(row, status);
	}
	if ("fecha_solicitud" == field) {
		displayChange_field_fecha_solicitud(row, status);
	}
	if ("empleado_solicitante" == field) {
		displayChange_field_empleado_solicitante(row, status);
	}
	if ("cargo_empleado_solicitante" == field) {
		displayChange_field_cargo_empleado_solicitante(row, status);
	}
	if ("fecha_vinculacion" == field) {
		displayChange_field_fecha_vinculacion(row, status);
	}
	if ("tipo_contrato" == field) {
		displayChange_field_tipo_contrato(row, status);
	}
	if ("duracion_meses" == field) {
		displayChange_field_duracion_meses(row, status);
	}
	if ("departamento" == field) {
		displayChange_field_departamento(row, status);
	}
	if ("municipio" == field) {
		displayChange_field_municipio(row, status);
	}
	if ("subcentro" == field) {
		displayChange_field_subcentro(row, status);
	}
	if ("observacion" == field) {
		displayChange_field_observacion(row, status);
	}
	if ("descripcion_obra" == field) {
		displayChange_field_descripcion_obra(row, status);
	}
	if ("iden" == field) {
		displayChange_field_iden(row, status);
	}
	if ("nom" == field) {
		displayChange_field_nom(row, status);
	}
	if ("motivo" == field) {
		displayChange_field_motivo(row, status);
	}
	if ("cargo" == field) {
		displayChange_field_cargo(row, status);
	}
	if ("experiencia" == field) {
		displayChange_field_experiencia(row, status);
	}
	if ("salario" == field) {
		displayChange_field_salario(row, status);
	}
	if ("aux_transporte" == field) {
		displayChange_field_aux_transporte(row, status);
	}
	if ("dotacion" == field) {
		displayChange_field_dotacion(row, status);
	}
	if ("aux_gastos_fam" == field) {
		displayChange_field_aux_gastos_fam(row, status);
	}
	if ("computador" == field) {
		displayChange_field_computador(row, status);
	}
	if ("celular" == field) {
		displayChange_field_celular(row, status);
	}
	if ("correo_corporativo" == field) {
		displayChange_field_correo_corporativo(row, status);
	}
	if ("obs" == field) {
		displayChange_field_obs(row, status);
	}
	if ("insertar" == field) {
		displayChange_field_insertar(row, status);
	}
	if ("detalle" == field) {
		displayChange_field_detalle(row, status);
	}
}

function displayChange_field_numero_solicitud(row, status) {
}

function displayChange_field_fecha_solicitud(row, status) {
}

function displayChange_field_empleado_solicitante(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_empleado_solicitante__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_empleado_solicitante" + row).select2("destroy");
		}
		scJQSelect2Add(row, "empleado_solicitante");
	}
}

function displayChange_field_cargo_empleado_solicitante(row, status) {
}

function displayChange_field_fecha_vinculacion(row, status) {
}

function displayChange_field_tipo_contrato(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_tipo_contrato__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_tipo_contrato" + row).select2("destroy");
		}
		scJQSelect2Add(row, "tipo_contrato");
	}
}

function displayChange_field_duracion_meses(row, status) {
}

function displayChange_field_departamento(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_departamento__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_departamento" + row).select2("destroy");
		}
		scJQSelect2Add(row, "departamento");
	}
}

function displayChange_field_municipio(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_municipio__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_municipio" + row).select2("destroy");
		}
		scJQSelect2Add(row, "municipio");
	}
}

function displayChange_field_subcentro(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_subcentro__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_subcentro" + row).select2("destroy");
		}
		scJQSelect2Add(row, "subcentro");
	}
}

function displayChange_field_observacion(row, status) {
}

function displayChange_field_descripcion_obra(row, status) {
}

function displayChange_field_iden(row, status) {
}

function displayChange_field_nom(row, status) {
}

function displayChange_field_motivo(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_motivo__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_motivo" + row).select2("destroy");
		}
		scJQSelect2Add(row, "motivo");
	}
}

function displayChange_field_cargo(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_cargo__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_cargo" + row).select2("destroy");
		}
		scJQSelect2Add(row, "cargo");
	}
}

function displayChange_field_experiencia(row, status) {
}

function displayChange_field_salario(row, status) {
}

function displayChange_field_aux_transporte(row, status) {
}

function displayChange_field_dotacion(row, status) {
}

function displayChange_field_aux_gastos_fam(row, status) {
}

function displayChange_field_computador(row, status) {
}

function displayChange_field_celular(row, status) {
}

function displayChange_field_correo_corporativo(row, status) {
}

function displayChange_field_obs(row, status) {
}

function displayChange_field_insertar(row, status) {
}

function displayChange_field_detalle(row, status) {
	if ("on" == status && typeof $("#nmsc_iframe_liga_form_rh_empleados_solicitud")[0].contentWindow.scRecreateSelect2 === "function") {
		$("#nmsc_iframe_liga_form_rh_empleados_solicitud")[0].contentWindow.scRecreateSelect2();
	}
}

function scRecreateSelect2() {
	displayChange_field_empleado_solicitante("all", "on");
	displayChange_field_tipo_contrato("all", "on");
	displayChange_field_departamento("all", "on");
	displayChange_field_municipio("all", "on");
	displayChange_field_subcentro("all", "on");
	displayChange_field_motivo("all", "on");
	displayChange_field_cargo("all", "on");
}
function scResetPagesDisplay() {
	$(".sc-form-page").show();
}

function scHidePage(pageNo) {
	$("#id_form_rh_solicitud_empleado_form" + pageNo).hide();
}

function scCheckNoPageSelected() {
	if (!$(".sc-form-page").filter(".scTabActive").filter(":visible").length) {
		var inactiveTabs = $(".sc-form-page").filter(".scTabInactive").filter(":visible");
		if (inactiveTabs.length) {
			var tabNo = $(inactiveTabs[0]).attr("id").substr(34);
		}
	}
}
var sc_jq_calendar_value = {};

function scJQCalendarAdd(iSeqRow) {
  $("#id_sc_field_fecha_vinculacion" + iSeqRow).datepicker({
    beforeShow: function(input, inst) {
      var $oField = $(this),
          aParts  = $oField.val().split(" "),
          sTime   = "";
      sc_jq_calendar_value["#id_sc_field_fecha_vinculacion" + iSeqRow] = $oField.val();
    },
    onClose: function(dateText, inst) {
      setTimeout(function() { do_ajax_form_rh_solicitud_empleado_validate_fecha_vinculacion(iSeqRow); }, 200);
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
    dateFormat: "<?php echo $this->jqueryCalendarDtFormat("" . str_replace(array('/', 'aaaa', $_SESSION['scriptcase']['reg_conf']['date_sep']), array('', 'yyyy', ''), $this->field_config['fecha_vinculacion']['date_format']) . "", "" . $_SESSION['scriptcase']['reg_conf']['date_sep'] . ""); ?>",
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

function scJQSpinAdd(iSeqRow) {
  $("#id_sc_field_duracion_meses" + iSeqRow).spinner({
    max: 36,
    min: 0,
    step: 1,
    page: 5,
    change: function(event, ui) {
      $(this).trigger("change");
    },
    stop: function(event, ui) {
      $(this).trigger("change");
    }
  });
} // scJQSpinAdd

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
                         $(t).html("<a href=\"javascript:nm_mostra_doc('0', '"+rs2+"', 'form_rh_solicitud_empleado')\">"+$('#id_read_on_'+field+iSeqRow).text()+"</a>");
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
  if (null == specificField || "empleado_solicitante" == specificField) {
    scJQSelect2Add_empleado_solicitante(seqRow);
  }
  if (null == specificField || "tipo_contrato" == specificField) {
    scJQSelect2Add_tipo_contrato(seqRow);
  }
  if (null == specificField || "departamento" == specificField) {
    scJQSelect2Add_departamento(seqRow);
  }
  if (null == specificField || "municipio" == specificField) {
    scJQSelect2Add_municipio(seqRow);
  }
  if (null == specificField || "subcentro" == specificField) {
    scJQSelect2Add_subcentro(seqRow);
  }
  if (null == specificField || "motivo" == specificField) {
    scJQSelect2Add_motivo(seqRow);
  }
  if (null == specificField || "cargo" == specificField) {
    scJQSelect2Add_cargo(seqRow);
  }
} // scJQSelect2Add

function scJQSelect2Add_empleado_solicitante(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_empleado_solicitante_obj" : "#id_sc_field_empleado_solicitante" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_empleado_solicitante_obj',
      dropdownCssClass: 'css_empleado_solicitante_obj',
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

function scJQSelect2Add_tipo_contrato(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_tipo_contrato_obj" : "#id_sc_field_tipo_contrato" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_tipo_contrato_obj',
      dropdownCssClass: 'css_tipo_contrato_obj',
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

function scJQSelect2Add_departamento(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_departamento_obj" : "#id_sc_field_departamento" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_departamento_obj',
      dropdownCssClass: 'css_departamento_obj',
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

function scJQSelect2Add_municipio(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_municipio_obj" : "#id_sc_field_municipio" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_municipio_obj',
      dropdownCssClass: 'css_municipio_obj',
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

function scJQSelect2Add_subcentro(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_subcentro_obj" : "#id_sc_field_subcentro" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_subcentro_obj',
      dropdownCssClass: 'css_subcentro_obj',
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

function scJQSelect2Add_motivo(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_motivo_obj" : "#id_sc_field_motivo" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_motivo_obj',
      dropdownCssClass: 'css_motivo_obj',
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

function scJQSelect2Add_cargo(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_cargo_obj" : "#id_sc_field_cargo" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_cargo_obj',
      dropdownCssClass: 'css_cargo_obj',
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
  scJQSpinAdd(iLine);
  scJQUploadAdd(iLine);
  scJQSelect2Add(iLine);
  setTimeout(function () { if ('function' == typeof displayChange_field_empleado_solicitante) { displayChange_field_empleado_solicitante(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_tipo_contrato) { displayChange_field_tipo_contrato(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_departamento) { displayChange_field_departamento(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_municipio) { displayChange_field_municipio(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_subcentro) { displayChange_field_subcentro(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_motivo) { displayChange_field_motivo(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_cargo) { displayChange_field_cargo(iLine, "on"); } }, 150);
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

