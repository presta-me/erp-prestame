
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
      case 'id':
      case 'falla_id':
      case 'vehiculo_id':
      case 'vehiculo_kilometraje':
      case 'ingreso':
      case 'salida':
      case 'conductor_id':
      case 'mecanico_id':
        sc_exib_ocult_pag('form_flota_taller_mantenimientos_form0');
        break;
      case 'orden_trabajo':
        sc_exib_ocult_pag('form_flota_taller_mantenimientos_form1');
        break;
      case 'llanta_di':
      case 'llanta_dd':
      case 'llanta_ti':
      case 'llanta_td':
      case 'correa_tiempo':
      case 'correa_compresor':
      case 'bateria':
      case 'alternador':
      case 'observacion':
        sc_exib_ocult_pag('form_flota_taller_mantenimientos_form2');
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
  scEventControl_data["id" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["falla_id" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["vehiculo_id" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["vehiculo_kilometraje" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["ingreso" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["salida" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["conductor_id" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["mecanico_id" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["orden_trabajo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["llanta_di" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["llanta_dd" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["llanta_ti" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["llanta_td" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["correa_tiempo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["correa_compresor" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["bateria" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["alternador" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["observacion" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["id" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["id" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["falla_id" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["falla_id" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["vehiculo_id" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["vehiculo_id" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["vehiculo_kilometraje" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["vehiculo_kilometraje" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["ingreso" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["ingreso" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["salida" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["salida" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["conductor_id" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["conductor_id" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["mecanico_id" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["mecanico_id" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["orden_trabajo" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["orden_trabajo" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["llanta_di" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["llanta_di" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["llanta_dd" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["llanta_dd" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["llanta_ti" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["llanta_ti" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["llanta_td" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["llanta_td" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["correa_tiempo" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["correa_tiempo" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["correa_compresor" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["correa_compresor" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["bateria" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["bateria" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["alternador" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["alternador" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["observacion" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["observacion" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["vehiculo_id" + iSeqRow]["autocomp"]) {
    return true;
  }
  if (scEventControl_data["conductor_id" + iSeqRow]["autocomp"]) {
    return true;
  }
  if (scEventControl_data["mecanico_id" + iSeqRow]["autocomp"]) {
    return true;
  }
  return false;
} // scEventControl_active

function scEventControl_onFocus(oField, iSeq) {
  var fieldId, fieldName;
  fieldId = $(oField).attr("id");
  fieldName = fieldId.substr(12);
  scEventControl_data[fieldName]["blur"] = true;
  if ("falla_id" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("vehiculo_id" + iSeq == fieldName) {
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
  $('#id_sc_field_id' + iSeqRow).bind('blur', function() { sc_form_flota_taller_mantenimientos_id_onblur(this, iSeqRow) })
                                .bind('change', function() { sc_form_flota_taller_mantenimientos_id_onchange(this, iSeqRow) })
                                .bind('focus', function() { sc_form_flota_taller_mantenimientos_id_onfocus(this, iSeqRow) });
  $('#id_sc_field_falla_id' + iSeqRow).bind('blur', function() { sc_form_flota_taller_mantenimientos_falla_id_onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_form_flota_taller_mantenimientos_falla_id_onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_flota_taller_mantenimientos_falla_id_onfocus(this, iSeqRow) });
  $('#id_sc_field_vehiculo_id' + iSeqRow).bind('blur', function() { sc_form_flota_taller_mantenimientos_vehiculo_id_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_form_flota_taller_mantenimientos_vehiculo_id_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_flota_taller_mantenimientos_vehiculo_id_onfocus(this, iSeqRow) });
  $('#id_sc_field_vehiculo_kilometraje' + iSeqRow).bind('blur', function() { sc_form_flota_taller_mantenimientos_vehiculo_kilometraje_onblur(this, iSeqRow) })
                                                  .bind('change', function() { sc_form_flota_taller_mantenimientos_vehiculo_kilometraje_onchange(this, iSeqRow) })
                                                  .bind('focus', function() { sc_form_flota_taller_mantenimientos_vehiculo_kilometraje_onfocus(this, iSeqRow) });
  $('#id_sc_field_conductor_id' + iSeqRow).bind('blur', function() { sc_form_flota_taller_mantenimientos_conductor_id_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_form_flota_taller_mantenimientos_conductor_id_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_flota_taller_mantenimientos_conductor_id_onfocus(this, iSeqRow) });
  $('#id_sc_field_mecanico_id' + iSeqRow).bind('blur', function() { sc_form_flota_taller_mantenimientos_mecanico_id_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_form_flota_taller_mantenimientos_mecanico_id_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_flota_taller_mantenimientos_mecanico_id_onfocus(this, iSeqRow) });
  $('#id_sc_field_ingreso' + iSeqRow).bind('blur', function() { sc_form_flota_taller_mantenimientos_ingreso_onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_form_flota_taller_mantenimientos_ingreso_onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_flota_taller_mantenimientos_ingreso_onfocus(this, iSeqRow) });
  $('#id_sc_field_ingreso_hora' + iSeqRow).bind('blur', function() { sc_form_flota_taller_mantenimientos_ingreso_hora_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_form_flota_taller_mantenimientos_ingreso_hora_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_flota_taller_mantenimientos_ingreso_hora_onfocus(this, iSeqRow) });
  $('#id_sc_field_salida' + iSeqRow).bind('blur', function() { sc_form_flota_taller_mantenimientos_salida_onblur(this, iSeqRow) })
                                    .bind('change', function() { sc_form_flota_taller_mantenimientos_salida_onchange(this, iSeqRow) })
                                    .bind('focus', function() { sc_form_flota_taller_mantenimientos_salida_onfocus(this, iSeqRow) });
  $('#id_sc_field_salida_hora' + iSeqRow).bind('blur', function() { sc_form_flota_taller_mantenimientos_salida_hora_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_form_flota_taller_mantenimientos_salida_hora_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_flota_taller_mantenimientos_salida_hora_onfocus(this, iSeqRow) });
  $('#id_sc_field_usuario' + iSeqRow).bind('change', function() { sc_form_flota_taller_mantenimientos_usuario_onchange(this, iSeqRow) });
  $('#id_sc_field_estado' + iSeqRow).bind('change', function() { sc_form_flota_taller_mantenimientos_estado_onchange(this, iSeqRow) });
  $('#id_sc_field_data' + iSeqRow).bind('change', function() { sc_form_flota_taller_mantenimientos_data_onchange(this, iSeqRow) });
  $('#id_sc_field_fecha_creacion' + iSeqRow).bind('change', function() { sc_form_flota_taller_mantenimientos_fecha_creacion_onchange(this, iSeqRow) });
  $('#id_sc_field_fecha_creacion_hora' + iSeqRow).bind('change', function() { sc_form_flota_taller_mantenimientos_fecha_creacion_hora_onchange(this, iSeqRow) });
  $('#id_sc_field_fecha_actualizacion' + iSeqRow).bind('change', function() { sc_form_flota_taller_mantenimientos_fecha_actualizacion_onchange(this, iSeqRow) });
  $('#id_sc_field_fecha_actualizacion_hora' + iSeqRow).bind('change', function() { sc_form_flota_taller_mantenimientos_fecha_actualizacion_hora_onchange(this, iSeqRow) });
  $('#id_sc_field_alternador' + iSeqRow).bind('blur', function() { sc_form_flota_taller_mantenimientos_alternador_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_form_flota_taller_mantenimientos_alternador_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_flota_taller_mantenimientos_alternador_onfocus(this, iSeqRow) });
  $('#id_sc_field_bateria' + iSeqRow).bind('blur', function() { sc_form_flota_taller_mantenimientos_bateria_onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_form_flota_taller_mantenimientos_bateria_onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_flota_taller_mantenimientos_bateria_onfocus(this, iSeqRow) });
  $('#id_sc_field_correa_compresor' + iSeqRow).bind('blur', function() { sc_form_flota_taller_mantenimientos_correa_compresor_onblur(this, iSeqRow) })
                                              .bind('change', function() { sc_form_flota_taller_mantenimientos_correa_compresor_onchange(this, iSeqRow) })
                                              .bind('focus', function() { sc_form_flota_taller_mantenimientos_correa_compresor_onfocus(this, iSeqRow) });
  $('#id_sc_field_correa_tiempo' + iSeqRow).bind('blur', function() { sc_form_flota_taller_mantenimientos_correa_tiempo_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_form_flota_taller_mantenimientos_correa_tiempo_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_form_flota_taller_mantenimientos_correa_tiempo_onfocus(this, iSeqRow) });
  $('#id_sc_field_llanta_dd' + iSeqRow).bind('blur', function() { sc_form_flota_taller_mantenimientos_llanta_dd_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_form_flota_taller_mantenimientos_llanta_dd_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_flota_taller_mantenimientos_llanta_dd_onfocus(this, iSeqRow) });
  $('#id_sc_field_llanta_di' + iSeqRow).bind('blur', function() { sc_form_flota_taller_mantenimientos_llanta_di_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_form_flota_taller_mantenimientos_llanta_di_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_flota_taller_mantenimientos_llanta_di_onfocus(this, iSeqRow) });
  $('#id_sc_field_llanta_td' + iSeqRow).bind('blur', function() { sc_form_flota_taller_mantenimientos_llanta_td_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_form_flota_taller_mantenimientos_llanta_td_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_flota_taller_mantenimientos_llanta_td_onfocus(this, iSeqRow) });
  $('#id_sc_field_llanta_ti' + iSeqRow).bind('blur', function() { sc_form_flota_taller_mantenimientos_llanta_ti_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_form_flota_taller_mantenimientos_llanta_ti_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_flota_taller_mantenimientos_llanta_ti_onfocus(this, iSeqRow) });
  $('#id_sc_field_observacion' + iSeqRow).bind('blur', function() { sc_form_flota_taller_mantenimientos_observacion_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_form_flota_taller_mantenimientos_observacion_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_flota_taller_mantenimientos_observacion_onfocus(this, iSeqRow) });
  $('#id_sc_field_orden_trabajo' + iSeqRow).bind('blur', function() { sc_form_flota_taller_mantenimientos_orden_trabajo_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_form_flota_taller_mantenimientos_orden_trabajo_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_form_flota_taller_mantenimientos_orden_trabajo_onfocus(this, iSeqRow) });
  $('.sc-ui-radio-llanta_di' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-radio-llanta_dd' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-radio-llanta_ti' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-radio-llanta_td' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-radio-correa_tiempo' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-radio-correa_compresor' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-radio-bateria' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-radio-alternador' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
} // scJQEventsAdd

function sc_form_flota_taller_mantenimientos_id_onblur(oThis, iSeqRow) {
  do_ajax_form_flota_taller_mantenimientos_validate_id();
  scCssBlur(oThis);
}

function sc_form_flota_taller_mantenimientos_id_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_flota_taller_mantenimientos_id_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_flota_taller_mantenimientos_falla_id_onblur(oThis, iSeqRow) {
  do_ajax_form_flota_taller_mantenimientos_validate_falla_id();
  scCssBlur(oThis);
}

function sc_form_flota_taller_mantenimientos_falla_id_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_flota_taller_mantenimientos_falla_id_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_flota_taller_mantenimientos_vehiculo_id_onblur(oThis, iSeqRow) {
  do_ajax_form_flota_taller_mantenimientos_validate_vehiculo_id();
  scCssBlur(oThis);
}

function sc_form_flota_taller_mantenimientos_vehiculo_id_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_form_flota_taller_mantenimientos_event_vehiculo_id_onchange();
}

function sc_form_flota_taller_mantenimientos_vehiculo_id_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_form_flota_taller_mantenimientos_vehiculo_kilometraje_onblur(oThis, iSeqRow) {
  do_ajax_form_flota_taller_mantenimientos_validate_vehiculo_kilometraje();
  scCssBlur(oThis);
}

function sc_form_flota_taller_mantenimientos_vehiculo_kilometraje_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_flota_taller_mantenimientos_vehiculo_kilometraje_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_flota_taller_mantenimientos_conductor_id_onblur(oThis, iSeqRow) {
  do_ajax_form_flota_taller_mantenimientos_validate_conductor_id();
  scCssBlur(oThis);
}

function sc_form_flota_taller_mantenimientos_conductor_id_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_flota_taller_mantenimientos_conductor_id_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_form_flota_taller_mantenimientos_mecanico_id_onblur(oThis, iSeqRow) {
  do_ajax_form_flota_taller_mantenimientos_validate_mecanico_id();
  scCssBlur(oThis);
}

function sc_form_flota_taller_mantenimientos_mecanico_id_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_flota_taller_mantenimientos_mecanico_id_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_form_flota_taller_mantenimientos_ingreso_onblur(oThis, iSeqRow) {
  do_ajax_form_flota_taller_mantenimientos_validate_ingreso();
  scCssBlur(oThis);
}

function sc_form_flota_taller_mantenimientos_ingreso_hora_onblur(oThis, iSeqRow) {
  do_ajax_form_flota_taller_mantenimientos_validate_ingreso();
  scCssBlur(oThis);
}

function sc_form_flota_taller_mantenimientos_ingreso_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_flota_taller_mantenimientos_ingreso_hora_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_flota_taller_mantenimientos_ingreso_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_flota_taller_mantenimientos_ingreso_hora_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_flota_taller_mantenimientos_salida_onblur(oThis, iSeqRow) {
  do_ajax_form_flota_taller_mantenimientos_validate_salida();
  scCssBlur(oThis);
}

function sc_form_flota_taller_mantenimientos_salida_hora_onblur(oThis, iSeqRow) {
  do_ajax_form_flota_taller_mantenimientos_validate_salida();
  scCssBlur(oThis);
}

function sc_form_flota_taller_mantenimientos_salida_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_flota_taller_mantenimientos_salida_hora_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_flota_taller_mantenimientos_salida_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_flota_taller_mantenimientos_salida_hora_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_flota_taller_mantenimientos_usuario_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_flota_taller_mantenimientos_estado_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_flota_taller_mantenimientos_data_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_flota_taller_mantenimientos_fecha_creacion_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_flota_taller_mantenimientos_fecha_creacion_hora_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_flota_taller_mantenimientos_fecha_actualizacion_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_flota_taller_mantenimientos_fecha_actualizacion_hora_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_flota_taller_mantenimientos_alternador_onblur(oThis, iSeqRow) {
  do_ajax_form_flota_taller_mantenimientos_validate_alternador();
  scCssBlur(oThis);
}

function sc_form_flota_taller_mantenimientos_alternador_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_flota_taller_mantenimientos_alternador_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_flota_taller_mantenimientos_bateria_onblur(oThis, iSeqRow) {
  do_ajax_form_flota_taller_mantenimientos_validate_bateria();
  scCssBlur(oThis);
}

function sc_form_flota_taller_mantenimientos_bateria_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_flota_taller_mantenimientos_bateria_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_flota_taller_mantenimientos_correa_compresor_onblur(oThis, iSeqRow) {
  do_ajax_form_flota_taller_mantenimientos_validate_correa_compresor();
  scCssBlur(oThis);
}

function sc_form_flota_taller_mantenimientos_correa_compresor_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_flota_taller_mantenimientos_correa_compresor_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_flota_taller_mantenimientos_correa_tiempo_onblur(oThis, iSeqRow) {
  do_ajax_form_flota_taller_mantenimientos_validate_correa_tiempo();
  scCssBlur(oThis);
}

function sc_form_flota_taller_mantenimientos_correa_tiempo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_flota_taller_mantenimientos_correa_tiempo_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_flota_taller_mantenimientos_llanta_dd_onblur(oThis, iSeqRow) {
  do_ajax_form_flota_taller_mantenimientos_validate_llanta_dd();
  scCssBlur(oThis);
}

function sc_form_flota_taller_mantenimientos_llanta_dd_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_flota_taller_mantenimientos_llanta_dd_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_flota_taller_mantenimientos_llanta_di_onblur(oThis, iSeqRow) {
  do_ajax_form_flota_taller_mantenimientos_validate_llanta_di();
  scCssBlur(oThis);
}

function sc_form_flota_taller_mantenimientos_llanta_di_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_flota_taller_mantenimientos_llanta_di_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_flota_taller_mantenimientos_llanta_td_onblur(oThis, iSeqRow) {
  do_ajax_form_flota_taller_mantenimientos_validate_llanta_td();
  scCssBlur(oThis);
}

function sc_form_flota_taller_mantenimientos_llanta_td_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_flota_taller_mantenimientos_llanta_td_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_flota_taller_mantenimientos_llanta_ti_onblur(oThis, iSeqRow) {
  do_ajax_form_flota_taller_mantenimientos_validate_llanta_ti();
  scCssBlur(oThis);
}

function sc_form_flota_taller_mantenimientos_llanta_ti_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_flota_taller_mantenimientos_llanta_ti_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_flota_taller_mantenimientos_observacion_onblur(oThis, iSeqRow) {
  do_ajax_form_flota_taller_mantenimientos_validate_observacion();
  scCssBlur(oThis);
}

function sc_form_flota_taller_mantenimientos_observacion_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_flota_taller_mantenimientos_observacion_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_flota_taller_mantenimientos_orden_trabajo_onblur(oThis, iSeqRow) {
  do_ajax_form_flota_taller_mantenimientos_validate_orden_trabajo();
  scCssBlur(oThis);
}

function sc_form_flota_taller_mantenimientos_orden_trabajo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_flota_taller_mantenimientos_orden_trabajo_onfocus(oThis, iSeqRow) {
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
	if ("2" == page) {
		displayChange_page_2(status);
	}
}

function displayChange_page_0(status) {
	displayChange_block("0", status);
}

function displayChange_page_1(status) {
	displayChange_block("1", status);
}

function displayChange_page_2(status) {
	displayChange_block("2", status);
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
}

function displayChange_block_0(status) {
	displayChange_field("id", "", status);
	displayChange_field("falla_id", "", status);
	displayChange_field("vehiculo_id", "", status);
	displayChange_field("vehiculo_kilometraje", "", status);
	displayChange_field("ingreso", "", status);
	displayChange_field("salida", "", status);
	displayChange_field("conductor_id", "", status);
	displayChange_field("mecanico_id", "", status);
}

function displayChange_block_1(status) {
	displayChange_field("orden_trabajo", "", status);
}

function displayChange_block_2(status) {
	displayChange_field("llanta_di", "", status);
	displayChange_field("llanta_dd", "", status);
	displayChange_field("llanta_ti", "", status);
	displayChange_field("llanta_td", "", status);
	displayChange_field("correa_tiempo", "", status);
	displayChange_field("correa_compresor", "", status);
	displayChange_field("bateria", "", status);
	displayChange_field("alternador", "", status);
	displayChange_field("observacion", "", status);
}

function displayChange_row(row, status) {
	displayChange_field_id(row, status);
	displayChange_field_falla_id(row, status);
	displayChange_field_vehiculo_id(row, status);
	displayChange_field_vehiculo_kilometraje(row, status);
	displayChange_field_ingreso(row, status);
	displayChange_field_salida(row, status);
	displayChange_field_conductor_id(row, status);
	displayChange_field_mecanico_id(row, status);
	displayChange_field_orden_trabajo(row, status);
	displayChange_field_llanta_di(row, status);
	displayChange_field_llanta_dd(row, status);
	displayChange_field_llanta_ti(row, status);
	displayChange_field_llanta_td(row, status);
	displayChange_field_correa_tiempo(row, status);
	displayChange_field_correa_compresor(row, status);
	displayChange_field_bateria(row, status);
	displayChange_field_alternador(row, status);
	displayChange_field_observacion(row, status);
}

function displayChange_field(field, row, status) {
	if ("id" == field) {
		displayChange_field_id(row, status);
	}
	if ("falla_id" == field) {
		displayChange_field_falla_id(row, status);
	}
	if ("vehiculo_id" == field) {
		displayChange_field_vehiculo_id(row, status);
	}
	if ("vehiculo_kilometraje" == field) {
		displayChange_field_vehiculo_kilometraje(row, status);
	}
	if ("ingreso" == field) {
		displayChange_field_ingreso(row, status);
	}
	if ("salida" == field) {
		displayChange_field_salida(row, status);
	}
	if ("conductor_id" == field) {
		displayChange_field_conductor_id(row, status);
	}
	if ("mecanico_id" == field) {
		displayChange_field_mecanico_id(row, status);
	}
	if ("orden_trabajo" == field) {
		displayChange_field_orden_trabajo(row, status);
	}
	if ("llanta_di" == field) {
		displayChange_field_llanta_di(row, status);
	}
	if ("llanta_dd" == field) {
		displayChange_field_llanta_dd(row, status);
	}
	if ("llanta_ti" == field) {
		displayChange_field_llanta_ti(row, status);
	}
	if ("llanta_td" == field) {
		displayChange_field_llanta_td(row, status);
	}
	if ("correa_tiempo" == field) {
		displayChange_field_correa_tiempo(row, status);
	}
	if ("correa_compresor" == field) {
		displayChange_field_correa_compresor(row, status);
	}
	if ("bateria" == field) {
		displayChange_field_bateria(row, status);
	}
	if ("alternador" == field) {
		displayChange_field_alternador(row, status);
	}
	if ("observacion" == field) {
		displayChange_field_observacion(row, status);
	}
}

function displayChange_field_id(row, status) {
}

function displayChange_field_falla_id(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_falla_id__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_falla_id" + row).select2("destroy");
		}
		scJQSelect2Add(row, "falla_id");
	}
}

function displayChange_field_vehiculo_id(row, status) {
}

function displayChange_field_vehiculo_kilometraje(row, status) {
}

function displayChange_field_ingreso(row, status) {
}

function displayChange_field_salida(row, status) {
}

function displayChange_field_conductor_id(row, status) {
}

function displayChange_field_mecanico_id(row, status) {
}

function displayChange_field_orden_trabajo(row, status) {
	if ("on" == status && typeof $("#nmsc_iframe_liga_form_flota_taller_orden_trabajo")[0].contentWindow.scRecreateSelect2 === "function") {
		$("#nmsc_iframe_liga_form_flota_taller_orden_trabajo")[0].contentWindow.scRecreateSelect2();
	}
}

function displayChange_field_llanta_di(row, status) {
}

function displayChange_field_llanta_dd(row, status) {
}

function displayChange_field_llanta_ti(row, status) {
}

function displayChange_field_llanta_td(row, status) {
}

function displayChange_field_correa_tiempo(row, status) {
}

function displayChange_field_correa_compresor(row, status) {
}

function displayChange_field_bateria(row, status) {
}

function displayChange_field_alternador(row, status) {
}

function displayChange_field_observacion(row, status) {
}

function scRecreateSelect2() {
	displayChange_field_falla_id("all", "on");
}
function scResetPagesDisplay() {
	$(".sc-form-page").show();
}

function scHidePage(pageNo) {
	$("#id_form_flota_taller_mantenimientos_form" + pageNo).hide();
}

function scCheckNoPageSelected() {
	if (!$(".sc-form-page").filter(".scTabActive").filter(":visible").length) {
		var inactiveTabs = $(".sc-form-page").filter(".scTabInactive").filter(":visible");
		if (inactiveTabs.length) {
			var tabNo = $(inactiveTabs[0]).attr("id").substr(40);
		}
	}
}
var sc_jq_calendar_value = {};

function scJQCalendarAdd(iSeqRow) {
  $("#id_sc_field_ingreso" + iSeqRow).datepicker({
    beforeShow: function(input, inst) {
      var $oField = $(this),
          aParts  = $oField.val().split(" "),
          sTime   = "";
      sc_jq_calendar_value["#id_sc_field_ingreso" + iSeqRow] = $oField.val();
      if (2 == aParts.length) {
        sTime = " " + aParts[1];
      }
      if ('' == sTime || ' ' == sTime) {
        sTime = ' <?php echo $this->jqueryCalendarTimeStart($this->field_config['ingreso']['date_format']); ?>';
      }
      $oField.datepicker("option", "dateFormat", "<?php echo $this->jqueryCalendarDtFormat("" . str_replace(array('/', 'aaaa', 'hh', 'ii', 'ss', ':', ';', $_SESSION['scriptcase']['reg_conf']['date_sep'], $_SESSION['scriptcase']['reg_conf']['time_sep']), array('', 'yyyy', '','','', '', '', '', ''), $this->field_config['ingreso']['date_format']) . "", "" . $_SESSION['scriptcase']['reg_conf']['date_sep'] . ""); ?>" + sTime);
    },
    onClose: function(dateText, inst) {
      do_ajax_form_flota_taller_mantenimientos_validate_ingreso(iSeqRow);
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
    dateFormat: "<?php echo $this->jqueryCalendarDtFormat("" . str_replace(array('/', 'aaaa', 'hh', 'ii', 'ss', ':', ';', $_SESSION['scriptcase']['reg_conf']['date_sep'], $_SESSION['scriptcase']['reg_conf']['time_sep']), array('', 'yyyy', '','','', '', '', '', ''), $this->field_config['ingreso']['date_format']) . "", "" . $_SESSION['scriptcase']['reg_conf']['date_sep'] . ""); ?>",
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
  $("#id_sc_field_salida" + iSeqRow).datepicker({
    beforeShow: function(input, inst) {
      var $oField = $(this),
          aParts  = $oField.val().split(" "),
          sTime   = "";
      sc_jq_calendar_value["#id_sc_field_salida" + iSeqRow] = $oField.val();
      if (2 == aParts.length) {
        sTime = " " + aParts[1];
      }
      if ('' == sTime || ' ' == sTime) {
        sTime = ' <?php echo $this->jqueryCalendarTimeStart($this->field_config['salida']['date_format']); ?>';
      }
      $oField.datepicker("option", "dateFormat", "<?php echo $this->jqueryCalendarDtFormat("" . str_replace(array('/', 'aaaa', 'hh', 'ii', 'ss', ':', ';', $_SESSION['scriptcase']['reg_conf']['date_sep'], $_SESSION['scriptcase']['reg_conf']['time_sep']), array('', 'yyyy', '','','', '', '', '', ''), $this->field_config['salida']['date_format']) . "", "" . $_SESSION['scriptcase']['reg_conf']['date_sep'] . ""); ?>" + sTime);
    },
    onClose: function(dateText, inst) {
      do_ajax_form_flota_taller_mantenimientos_validate_salida(iSeqRow);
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
    dateFormat: "<?php echo $this->jqueryCalendarDtFormat("" . str_replace(array('/', 'aaaa', 'hh', 'ii', 'ss', ':', ';', $_SESSION['scriptcase']['reg_conf']['date_sep'], $_SESSION['scriptcase']['reg_conf']['time_sep']), array('', 'yyyy', '','','', '', '', '', ''), $this->field_config['salida']['date_format']) . "", "" . $_SESSION['scriptcase']['reg_conf']['date_sep'] . ""); ?>",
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
  $("#id_sc_field_fecha_creacion" + iSeqRow).datepicker({
    beforeShow: function(input, inst) {
      var $oField = $(this),
          aParts  = $oField.val().split(" "),
          sTime   = "";
      sc_jq_calendar_value["#id_sc_field_fecha_creacion" + iSeqRow] = $oField.val();
      if (2 == aParts.length) {
        sTime = " " + aParts[1];
      }
      if ('' == sTime || ' ' == sTime) {
        sTime = ' <?php echo $this->jqueryCalendarTimeStart($this->field_config['fecha_creacion']['date_format']); ?>';
      }
      $oField.datepicker("option", "dateFormat", "<?php echo $this->jqueryCalendarDtFormat("" . str_replace(array('/', 'aaaa', 'hh', 'ii', 'ss', ':', ';', $_SESSION['scriptcase']['reg_conf']['date_sep'], $_SESSION['scriptcase']['reg_conf']['time_sep']), array('', 'yyyy', '','','', '', '', '', ''), $this->field_config['fecha_creacion']['date_format']) . "", "" . $_SESSION['scriptcase']['reg_conf']['date_sep'] . ""); ?>" + sTime);
    },
    onClose: function(dateText, inst) {
      do_ajax_form_flota_taller_mantenimientos_validate_fecha_creacion(iSeqRow);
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
    dateFormat: "<?php echo $this->jqueryCalendarDtFormat("" . str_replace(array('/', 'aaaa', 'hh', 'ii', 'ss', ':', ';', $_SESSION['scriptcase']['reg_conf']['date_sep'], $_SESSION['scriptcase']['reg_conf']['time_sep']), array('', 'yyyy', '','','', '', '', '', ''), $this->field_config['fecha_creacion']['date_format']) . "", "" . $_SESSION['scriptcase']['reg_conf']['date_sep'] . ""); ?>",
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
  $("#id_sc_field_fecha_actualizacion" + iSeqRow).datepicker({
    beforeShow: function(input, inst) {
      var $oField = $(this),
          aParts  = $oField.val().split(" "),
          sTime   = "";
      sc_jq_calendar_value["#id_sc_field_fecha_actualizacion" + iSeqRow] = $oField.val();
      if (2 == aParts.length) {
        sTime = " " + aParts[1];
      }
      if ('' == sTime || ' ' == sTime) {
        sTime = ' <?php echo $this->jqueryCalendarTimeStart($this->field_config['fecha_actualizacion']['date_format']); ?>';
      }
      $oField.datepicker("option", "dateFormat", "<?php echo $this->jqueryCalendarDtFormat("" . str_replace(array('/', 'aaaa', 'hh', 'ii', 'ss', ':', ';', $_SESSION['scriptcase']['reg_conf']['date_sep'], $_SESSION['scriptcase']['reg_conf']['time_sep']), array('', 'yyyy', '','','', '', '', '', ''), $this->field_config['fecha_actualizacion']['date_format']) . "", "" . $_SESSION['scriptcase']['reg_conf']['date_sep'] . ""); ?>" + sTime);
    },
    onClose: function(dateText, inst) {
      do_ajax_form_flota_taller_mantenimientos_validate_fecha_actualizacion(iSeqRow);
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
    dateFormat: "<?php echo $this->jqueryCalendarDtFormat("" . str_replace(array('/', 'aaaa', 'hh', 'ii', 'ss', ':', ';', $_SESSION['scriptcase']['reg_conf']['date_sep'], $_SESSION['scriptcase']['reg_conf']['time_sep']), array('', 'yyyy', '','','', '', '', '', ''), $this->field_config['fecha_actualizacion']['date_format']) . "", "" . $_SESSION['scriptcase']['reg_conf']['date_sep'] . ""); ?>",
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
                         $(t).html("<a href=\"javascript:nm_mostra_doc('0', '"+rs2+"', 'form_flota_taller_mantenimientos')\">"+$('#id_read_on_'+field+iSeqRow).text()+"</a>");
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
  if (null == specificField || "falla_id" == specificField) {
    scJQSelect2Add_falla_id(seqRow);
  }
} // scJQSelect2Add

function scJQSelect2Add_falla_id(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_falla_id_obj" : "#id_sc_field_falla_id" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_falla_id_obj',
      dropdownCssClass: 'css_falla_id_obj',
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
  setTimeout(function () { if ('function' == typeof displayChange_field_falla_id) { displayChange_field_falla_id(iLine, "on"); } }, 150);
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

