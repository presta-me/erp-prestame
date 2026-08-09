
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
  scEventControl_data["identificacion_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["nombre_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["motivo_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cargo_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["tipo_contrato_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["salario_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["experiencia_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["aux_transporte_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["dotacion_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["aux_gastos_familiares_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["computador_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["celular_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["correo_corporativo_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["obs_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["rh_solicitud_empleado_id_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["id_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["identificacion_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["identificacion_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["nombre_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["nombre_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["motivo_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["motivo_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cargo_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cargo_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["tipo_contrato_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tipo_contrato_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["salario_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["salario_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["experiencia_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["experiencia_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["aux_transporte_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["aux_transporte_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["dotacion_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["dotacion_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["aux_gastos_familiares_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["aux_gastos_familiares_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["computador_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["computador_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["celular_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["celular_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["correo_corporativo_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["correo_corporativo_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["obs_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["obs_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["rh_solicitud_empleado_id_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["rh_solicitud_empleado_id_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["id_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["id_" + iSeqRow]["change"]) {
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
  if ("motivo_" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("cargo_" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("tipo_contrato_" + iSeq == fieldName) {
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
  $('#id_sc_field_id_' + iSeqRow).bind('blur', function() { sc_form_rh_empleados_solicitud_id__onblur(this, iSeqRow) })
                                 .bind('change', function() { sc_form_rh_empleados_solicitud_id__onchange(this, iSeqRow) })
                                 .bind('focus', function() { sc_form_rh_empleados_solicitud_id__onfocus(this, iSeqRow) });
  $('#id_sc_field_rh_solicitud_empleado_id_' + iSeqRow).bind('blur', function() { sc_form_rh_empleados_solicitud_rh_solicitud_empleado_id__onblur(this, iSeqRow) })
                                                       .bind('change', function() { sc_form_rh_empleados_solicitud_rh_solicitud_empleado_id__onchange(this, iSeqRow) })
                                                       .bind('focus', function() { sc_form_rh_empleados_solicitud_rh_solicitud_empleado_id__onfocus(this, iSeqRow) });
  $('#id_sc_field_identificacion_' + iSeqRow).bind('blur', function() { sc_form_rh_empleados_solicitud_identificacion__onblur(this, iSeqRow) })
                                             .bind('change', function() { sc_form_rh_empleados_solicitud_identificacion__onchange(this, iSeqRow) })
                                             .bind('focus', function() { sc_form_rh_empleados_solicitud_identificacion__onfocus(this, iSeqRow) });
  $('#id_sc_field_nombre_' + iSeqRow).bind('blur', function() { sc_form_rh_empleados_solicitud_nombre__onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_form_rh_empleados_solicitud_nombre__onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_rh_empleados_solicitud_nombre__onfocus(this, iSeqRow) });
  $('#id_sc_field_motivo_' + iSeqRow).bind('blur', function() { sc_form_rh_empleados_solicitud_motivo__onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_form_rh_empleados_solicitud_motivo__onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_rh_empleados_solicitud_motivo__onfocus(this, iSeqRow) });
  $('#id_sc_field_cargo_' + iSeqRow).bind('blur', function() { sc_form_rh_empleados_solicitud_cargo__onblur(this, iSeqRow) })
                                    .bind('change', function() { sc_form_rh_empleados_solicitud_cargo__onchange(this, iSeqRow) })
                                    .bind('focus', function() { sc_form_rh_empleados_solicitud_cargo__onfocus(this, iSeqRow) });
  $('#id_sc_field_tipo_contrato_' + iSeqRow).bind('blur', function() { sc_form_rh_empleados_solicitud_tipo_contrato__onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_form_rh_empleados_solicitud_tipo_contrato__onchange(this, iSeqRow) })
                                            .bind('focus', function() { sc_form_rh_empleados_solicitud_tipo_contrato__onfocus(this, iSeqRow) });
  $('#id_sc_field_salario_' + iSeqRow).bind('blur', function() { sc_form_rh_empleados_solicitud_salario__onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_form_rh_empleados_solicitud_salario__onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_rh_empleados_solicitud_salario__onfocus(this, iSeqRow) });
  $('#id_sc_field_experiencia_' + iSeqRow).bind('blur', function() { sc_form_rh_empleados_solicitud_experiencia__onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_form_rh_empleados_solicitud_experiencia__onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_rh_empleados_solicitud_experiencia__onfocus(this, iSeqRow) });
  $('#id_sc_field_aux_transporte_' + iSeqRow).bind('blur', function() { sc_form_rh_empleados_solicitud_aux_transporte__onblur(this, iSeqRow) })
                                             .bind('change', function() { sc_form_rh_empleados_solicitud_aux_transporte__onchange(this, iSeqRow) })
                                             .bind('focus', function() { sc_form_rh_empleados_solicitud_aux_transporte__onfocus(this, iSeqRow) });
  $('#id_sc_field_dotacion_' + iSeqRow).bind('blur', function() { sc_form_rh_empleados_solicitud_dotacion__onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_form_rh_empleados_solicitud_dotacion__onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_rh_empleados_solicitud_dotacion__onfocus(this, iSeqRow) });
  $('#id_sc_field_aux_gastos_familiares_' + iSeqRow).bind('blur', function() { sc_form_rh_empleados_solicitud_aux_gastos_familiares__onblur(this, iSeqRow) })
                                                    .bind('change', function() { sc_form_rh_empleados_solicitud_aux_gastos_familiares__onchange(this, iSeqRow) })
                                                    .bind('focus', function() { sc_form_rh_empleados_solicitud_aux_gastos_familiares__onfocus(this, iSeqRow) });
  $('#id_sc_field_computador_' + iSeqRow).bind('blur', function() { sc_form_rh_empleados_solicitud_computador__onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_form_rh_empleados_solicitud_computador__onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_rh_empleados_solicitud_computador__onfocus(this, iSeqRow) });
  $('#id_sc_field_celular_' + iSeqRow).bind('blur', function() { sc_form_rh_empleados_solicitud_celular__onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_form_rh_empleados_solicitud_celular__onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_rh_empleados_solicitud_celular__onfocus(this, iSeqRow) });
  $('#id_sc_field_correo_corporativo_' + iSeqRow).bind('blur', function() { sc_form_rh_empleados_solicitud_correo_corporativo__onblur(this, iSeqRow) })
                                                 .bind('change', function() { sc_form_rh_empleados_solicitud_correo_corporativo__onchange(this, iSeqRow) })
                                                 .bind('focus', function() { sc_form_rh_empleados_solicitud_correo_corporativo__onfocus(this, iSeqRow) });
  $('#id_sc_field_obs_' + iSeqRow).bind('blur', function() { sc_form_rh_empleados_solicitud_obs__onblur(this, iSeqRow) })
                                  .bind('change', function() { sc_form_rh_empleados_solicitud_obs__onchange(this, iSeqRow) })
                                  .bind('focus', function() { sc_form_rh_empleados_solicitud_obs__onfocus(this, iSeqRow) });
  $('.sc-ui-checkbox-aux_transporte_' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-checkbox-dotacion_' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-checkbox-aux_gastos_familiares_' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-checkbox-computador_' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-checkbox-celular_' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-checkbox-correo_corporativo_' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
} // scJQEventsAdd

function sc_form_rh_empleados_solicitud_id__onblur(oThis, iSeqRow) {
  do_ajax_form_rh_empleados_solicitud_validate_id_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_rh_empleados_solicitud_id__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  nm_check_insert(iSeqRow);
}

function sc_form_rh_empleados_solicitud_id__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_rh_empleados_solicitud_rh_solicitud_empleado_id__onblur(oThis, iSeqRow) {
  do_ajax_form_rh_empleados_solicitud_validate_rh_solicitud_empleado_id_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_rh_empleados_solicitud_rh_solicitud_empleado_id__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  nm_check_insert(iSeqRow);
}

function sc_form_rh_empleados_solicitud_rh_solicitud_empleado_id__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_rh_empleados_solicitud_identificacion__onblur(oThis, iSeqRow) {
  do_ajax_form_rh_empleados_solicitud_validate_identificacion_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_rh_empleados_solicitud_identificacion__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  nm_check_insert(iSeqRow);
}

function sc_form_rh_empleados_solicitud_identificacion__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_rh_empleados_solicitud_nombre__onblur(oThis, iSeqRow) {
  do_ajax_form_rh_empleados_solicitud_validate_nombre_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_rh_empleados_solicitud_nombre__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  nm_check_insert(iSeqRow);
}

function sc_form_rh_empleados_solicitud_nombre__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
  do_ajax_form_rh_empleados_solicitud_event_nombre__onfocus(iSeqRow);
}

function sc_form_rh_empleados_solicitud_motivo__onblur(oThis, iSeqRow) {
  do_ajax_form_rh_empleados_solicitud_validate_motivo_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_rh_empleados_solicitud_motivo__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  nm_check_insert(iSeqRow);
}

function sc_form_rh_empleados_solicitud_motivo__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_rh_empleados_solicitud_cargo__onblur(oThis, iSeqRow) {
  do_ajax_form_rh_empleados_solicitud_validate_cargo_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_rh_empleados_solicitud_cargo__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  nm_check_insert(iSeqRow);
}

function sc_form_rh_empleados_solicitud_cargo__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_rh_empleados_solicitud_tipo_contrato__onblur(oThis, iSeqRow) {
  do_ajax_form_rh_empleados_solicitud_validate_tipo_contrato_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_rh_empleados_solicitud_tipo_contrato__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  nm_check_insert(iSeqRow);
}

function sc_form_rh_empleados_solicitud_tipo_contrato__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_rh_empleados_solicitud_salario__onblur(oThis, iSeqRow) {
  do_ajax_form_rh_empleados_solicitud_validate_salario_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_rh_empleados_solicitud_salario__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  nm_check_insert(iSeqRow);
}

function sc_form_rh_empleados_solicitud_salario__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_rh_empleados_solicitud_experiencia__onblur(oThis, iSeqRow) {
  do_ajax_form_rh_empleados_solicitud_validate_experiencia_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_rh_empleados_solicitud_experiencia__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  nm_check_insert(iSeqRow);
}

function sc_form_rh_empleados_solicitud_experiencia__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_rh_empleados_solicitud_aux_transporte__onblur(oThis, iSeqRow) {
  do_ajax_form_rh_empleados_solicitud_validate_aux_transporte_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_rh_empleados_solicitud_aux_transporte__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  nm_check_insert(iSeqRow);
}

function sc_form_rh_empleados_solicitud_aux_transporte__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_rh_empleados_solicitud_dotacion__onblur(oThis, iSeqRow) {
  do_ajax_form_rh_empleados_solicitud_validate_dotacion_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_rh_empleados_solicitud_dotacion__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  nm_check_insert(iSeqRow);
}

function sc_form_rh_empleados_solicitud_dotacion__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_rh_empleados_solicitud_aux_gastos_familiares__onblur(oThis, iSeqRow) {
  do_ajax_form_rh_empleados_solicitud_validate_aux_gastos_familiares_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_rh_empleados_solicitud_aux_gastos_familiares__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  nm_check_insert(iSeqRow);
}

function sc_form_rh_empleados_solicitud_aux_gastos_familiares__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_rh_empleados_solicitud_computador__onblur(oThis, iSeqRow) {
  do_ajax_form_rh_empleados_solicitud_validate_computador_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_rh_empleados_solicitud_computador__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  nm_check_insert(iSeqRow);
}

function sc_form_rh_empleados_solicitud_computador__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_rh_empleados_solicitud_celular__onblur(oThis, iSeqRow) {
  do_ajax_form_rh_empleados_solicitud_validate_celular_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_rh_empleados_solicitud_celular__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  nm_check_insert(iSeqRow);
}

function sc_form_rh_empleados_solicitud_celular__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_rh_empleados_solicitud_correo_corporativo__onblur(oThis, iSeqRow) {
  do_ajax_form_rh_empleados_solicitud_validate_correo_corporativo_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_rh_empleados_solicitud_correo_corporativo__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  nm_check_insert(iSeqRow);
}

function sc_form_rh_empleados_solicitud_correo_corporativo__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_rh_empleados_solicitud_obs__onblur(oThis, iSeqRow) {
  do_ajax_form_rh_empleados_solicitud_validate_obs_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_rh_empleados_solicitud_obs__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  nm_check_insert(iSeqRow);
}

function sc_form_rh_empleados_solicitud_obs__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function displayChange_block(block, status) {
	if ("0" == block) {
		displayChange_block_0(status);
	}
}

function displayChange_block_0(status) {
	displayChange_field("identificacion_", "", status);
	displayChange_field("nombre_", "", status);
	displayChange_field("motivo_", "", status);
	displayChange_field("cargo_", "", status);
	displayChange_field("tipo_contrato_", "", status);
	displayChange_field("salario_", "", status);
	displayChange_field("experiencia_", "", status);
	displayChange_field("aux_transporte_", "", status);
	displayChange_field("dotacion_", "", status);
	displayChange_field("aux_gastos_familiares_", "", status);
	displayChange_field("computador_", "", status);
	displayChange_field("celular_", "", status);
	displayChange_field("correo_corporativo_", "", status);
	displayChange_field("obs_", "", status);
	displayChange_field("rh_solicitud_empleado_id_", "", status);
}

function displayChange_row(row, status) {
	displayChange_field_identificacion_(row, status);
	displayChange_field_nombre_(row, status);
	displayChange_field_motivo_(row, status);
	displayChange_field_cargo_(row, status);
	displayChange_field_tipo_contrato_(row, status);
	displayChange_field_salario_(row, status);
	displayChange_field_experiencia_(row, status);
	displayChange_field_aux_transporte_(row, status);
	displayChange_field_dotacion_(row, status);
	displayChange_field_aux_gastos_familiares_(row, status);
	displayChange_field_computador_(row, status);
	displayChange_field_celular_(row, status);
	displayChange_field_correo_corporativo_(row, status);
	displayChange_field_obs_(row, status);
	displayChange_field_rh_solicitud_empleado_id_(row, status);
	displayChange_field_id_(row, status);
}

function displayChange_field(field, row, status) {
	if ("identificacion_" == field) {
		displayChange_field_identificacion_(row, status);
	}
	if ("nombre_" == field) {
		displayChange_field_nombre_(row, status);
	}
	if ("motivo_" == field) {
		displayChange_field_motivo_(row, status);
	}
	if ("cargo_" == field) {
		displayChange_field_cargo_(row, status);
	}
	if ("tipo_contrato_" == field) {
		displayChange_field_tipo_contrato_(row, status);
	}
	if ("salario_" == field) {
		displayChange_field_salario_(row, status);
	}
	if ("experiencia_" == field) {
		displayChange_field_experiencia_(row, status);
	}
	if ("aux_transporte_" == field) {
		displayChange_field_aux_transporte_(row, status);
	}
	if ("dotacion_" == field) {
		displayChange_field_dotacion_(row, status);
	}
	if ("aux_gastos_familiares_" == field) {
		displayChange_field_aux_gastos_familiares_(row, status);
	}
	if ("computador_" == field) {
		displayChange_field_computador_(row, status);
	}
	if ("celular_" == field) {
		displayChange_field_celular_(row, status);
	}
	if ("correo_corporativo_" == field) {
		displayChange_field_correo_corporativo_(row, status);
	}
	if ("obs_" == field) {
		displayChange_field_obs_(row, status);
	}
	if ("rh_solicitud_empleado_id_" == field) {
		displayChange_field_rh_solicitud_empleado_id_(row, status);
	}
	if ("id_" == field) {
		displayChange_field_id_(row, status);
	}
}

function displayChange_field_identificacion_(row, status) {
}

function displayChange_field_nombre_(row, status) {
}

function displayChange_field_motivo_(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_motivo___obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_motivo_" + row).select2("destroy");
		}
		scJQSelect2Add(row, "motivo_");
	}
}

function displayChange_field_cargo_(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_cargo___obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_cargo_" + row).select2("destroy");
		}
		scJQSelect2Add(row, "cargo_");
	}
}

function displayChange_field_tipo_contrato_(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_tipo_contrato___obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_tipo_contrato_" + row).select2("destroy");
		}
		scJQSelect2Add(row, "tipo_contrato_");
	}
}

function displayChange_field_salario_(row, status) {
}

function displayChange_field_experiencia_(row, status) {
}

function displayChange_field_aux_transporte_(row, status) {
}

function displayChange_field_dotacion_(row, status) {
}

function displayChange_field_aux_gastos_familiares_(row, status) {
}

function displayChange_field_computador_(row, status) {
}

function displayChange_field_celular_(row, status) {
}

function displayChange_field_correo_corporativo_(row, status) {
}

function displayChange_field_obs_(row, status) {
}

function displayChange_field_rh_solicitud_empleado_id_(row, status) {
}

function displayChange_field_id_(row, status) {
}

function scRecreateSelect2() {
	displayChange_field_motivo_("all", "on");
	displayChange_field_cargo_("all", "on");
	displayChange_field_tipo_contrato_("all", "on");
}
function scResetPagesDisplay() {
	$(".sc-form-page").show();
}

function scHidePage(pageNo) {
	$("#id_form_rh_empleados_solicitud_form" + pageNo).hide();
}

function scCheckNoPageSelected() {
	if (!$(".sc-form-page").filter(".scTabActive").filter(":visible").length) {
		var inactiveTabs = $(".sc-form-page").filter(".scTabInactive").filter(":visible");
		if (inactiveTabs.length) {
			var tabNo = $(inactiveTabs[0]).attr("id").substr(35);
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
                         $(t).html("<a href=\"javascript:nm_mostra_doc('0', '"+rs2+"', 'form_rh_empleados_solicitud')\">"+$('#id_read_on_'+field+iSeqRow).text()+"</a>");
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
  if (null == specificField || "motivo_" == specificField) {
    scJQSelect2Add_motivo_(seqRow);
  }
  if (null == specificField || "cargo_" == specificField) {
    scJQSelect2Add_cargo_(seqRow);
  }
  if (null == specificField || "tipo_contrato_" == specificField) {
    scJQSelect2Add_tipo_contrato_(seqRow);
  }
} // scJQSelect2Add

function scJQSelect2Add_motivo_(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_motivo__obj" : "#id_sc_field_motivo_" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_motivo__obj',
      dropdownCssClass: 'css_motivo__obj',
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

function scJQSelect2Add_cargo_(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_cargo__obj" : "#id_sc_field_cargo_" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_cargo__obj',
      dropdownCssClass: 'css_cargo__obj',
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

function scJQSelect2Add_tipo_contrato_(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_tipo_contrato__obj" : "#id_sc_field_tipo_contrato_" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_tipo_contrato__obj',
      dropdownCssClass: 'css_tipo_contrato__obj',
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
  scJQUploadAdd(iLine);
  scJQSelect2Add(iLine);
  setTimeout(function () { if ('function' == typeof displayChange_field_motivo_) { displayChange_field_motivo_(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_cargo_) { displayChange_field_cargo_(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_tipo_contrato_) { displayChange_field_tipo_contrato_(iLine, "on"); } }, 150);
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

