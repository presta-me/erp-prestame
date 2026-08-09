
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
  scEventControl_data["cod" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cliente" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["placa" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["ingreso" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["salida" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["resolucion_venta" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["tiempo_tra" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["monto" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["tipo_tarifa" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["iva" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["dscto" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["total" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["v_pagado" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["v_cambio" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["referencia_anter" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["iva_porcentaje" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cantidad" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["max_dscto" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["tipo_vehiculo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["cod" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cod" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cliente" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cliente" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["placa" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["placa" + iSeqRow]["change"]) {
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
  if (scEventControl_data["resolucion_venta" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["resolucion_venta" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["tiempo_tra" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tiempo_tra" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["monto" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["monto" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["tipo_tarifa" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tipo_tarifa" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["iva" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["iva" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["dscto" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["dscto" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["total" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["total" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["v_pagado" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["v_pagado" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["v_cambio" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["v_cambio" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["referencia_anter" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["referencia_anter" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["iva_porcentaje" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["iva_porcentaje" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cantidad" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cantidad" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["max_dscto" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["max_dscto" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["tipo_vehiculo" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tipo_vehiculo" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cliente" + iSeqRow]["autocomp"]) {
    return true;
  }
  return false;
} // scEventControl_active

function scEventControl_onFocus(oField, iSeq) {
  var fieldId, fieldName;
  fieldId = $(oField).attr("id");
  fieldName = fieldId.substr(12);
  scEventControl_data[fieldName]["blur"] = true;
  if ("resolucion_venta" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("tipo_tarifa" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("cliente" + iSeq == fieldName) {
    scEventControl_data[fieldName]["change"]   = true;
    scEventControl_data[fieldName]["original"] = $(oField).val();
    scEventControl_data[fieldName]["calculated"] = $(oField).val();
    return;
  }
  if ("cod" + iSeq == fieldName) {
    scEventControl_data[fieldName]["change"]   = true;
    scEventControl_data[fieldName]["original"] = $(oField).val();
    scEventControl_data[fieldName]["calculated"] = $(oField).val();
    return;
  }
  if ("dscto" + iSeq == fieldName) {
    scEventControl_data[fieldName]["change"]   = true;
    scEventControl_data[fieldName]["original"] = $(oField).val();
    scEventControl_data[fieldName]["calculated"] = $(oField).val();
    return;
  }
  if ("tipo_tarifa" + iSeq == fieldName) {
    scEventControl_data[fieldName]["change"]   = true;
    scEventControl_data[fieldName]["original"] = $(oField).val();
    scEventControl_data[fieldName]["calculated"] = $(oField).val();
    return;
  }
  if ("v_pagado" + iSeq == fieldName) {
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
  $('#id_sc_field_cod' + iSeqRow).bind('blur', function() { sc_control_flota_salida_parqueo_cod_onblur(this, iSeqRow) })
                                 .bind('change', function() { sc_control_flota_salida_parqueo_cod_onchange(this, iSeqRow) })
                                 .bind('focus', function() { sc_control_flota_salida_parqueo_cod_onfocus(this, iSeqRow) });
  $('#id_sc_field_placa' + iSeqRow).bind('blur', function() { sc_control_flota_salida_parqueo_placa_onblur(this, iSeqRow) })
                                   .bind('change', function() { sc_control_flota_salida_parqueo_placa_onchange(this, iSeqRow) })
                                   .bind('focus', function() { sc_control_flota_salida_parqueo_placa_onfocus(this, iSeqRow) });
  $('#id_sc_field_ingreso' + iSeqRow).bind('blur', function() { sc_control_flota_salida_parqueo_ingreso_onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_control_flota_salida_parqueo_ingreso_onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_control_flota_salida_parqueo_ingreso_onfocus(this, iSeqRow) });
  $('#id_sc_field_salida' + iSeqRow).bind('blur', function() { sc_control_flota_salida_parqueo_salida_onblur(this, iSeqRow) })
                                    .bind('change', function() { sc_control_flota_salida_parqueo_salida_onchange(this, iSeqRow) })
                                    .bind('focus', function() { sc_control_flota_salida_parqueo_salida_onfocus(this, iSeqRow) });
  $('#id_sc_field_tiempo_tra' + iSeqRow).bind('blur', function() { sc_control_flota_salida_parqueo_tiempo_tra_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_control_flota_salida_parqueo_tiempo_tra_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_control_flota_salida_parqueo_tiempo_tra_onfocus(this, iSeqRow) });
  $('#id_sc_field_monto' + iSeqRow).bind('blur', function() { sc_control_flota_salida_parqueo_monto_onblur(this, iSeqRow) })
                                   .bind('change', function() { sc_control_flota_salida_parqueo_monto_onchange(this, iSeqRow) })
                                   .bind('focus', function() { sc_control_flota_salida_parqueo_monto_onfocus(this, iSeqRow) });
  $('#id_sc_field_dscto' + iSeqRow).bind('blur', function() { sc_control_flota_salida_parqueo_dscto_onblur(this, iSeqRow) })
                                   .bind('change', function() { sc_control_flota_salida_parqueo_dscto_onchange(this, iSeqRow) })
                                   .bind('focus', function() { sc_control_flota_salida_parqueo_dscto_onfocus(this, iSeqRow) });
  $('#id_sc_field_iva' + iSeqRow).bind('blur', function() { sc_control_flota_salida_parqueo_iva_onblur(this, iSeqRow) })
                                 .bind('change', function() { sc_control_flota_salida_parqueo_iva_onchange(this, iSeqRow) })
                                 .bind('focus', function() { sc_control_flota_salida_parqueo_iva_onfocus(this, iSeqRow) });
  $('#id_sc_field_total' + iSeqRow).bind('blur', function() { sc_control_flota_salida_parqueo_total_onblur(this, iSeqRow) })
                                   .bind('change', function() { sc_control_flota_salida_parqueo_total_onchange(this, iSeqRow) })
                                   .bind('focus', function() { sc_control_flota_salida_parqueo_total_onfocus(this, iSeqRow) });
  $('#id_sc_field_v_pagado' + iSeqRow).bind('blur', function() { sc_control_flota_salida_parqueo_v_pagado_onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_control_flota_salida_parqueo_v_pagado_onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_control_flota_salida_parqueo_v_pagado_onfocus(this, iSeqRow) });
  $('#id_sc_field_v_cambio' + iSeqRow).bind('blur', function() { sc_control_flota_salida_parqueo_v_cambio_onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_control_flota_salida_parqueo_v_cambio_onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_control_flota_salida_parqueo_v_cambio_onfocus(this, iSeqRow) });
  $('#id_sc_field_referencia_anter' + iSeqRow).bind('blur', function() { sc_control_flota_salida_parqueo_referencia_anter_onblur(this, iSeqRow) })
                                              .bind('change', function() { sc_control_flota_salida_parqueo_referencia_anter_onchange(this, iSeqRow) })
                                              .bind('focus', function() { sc_control_flota_salida_parqueo_referencia_anter_onfocus(this, iSeqRow) });
  $('#id_sc_field_iva_porcentaje' + iSeqRow).bind('blur', function() { sc_control_flota_salida_parqueo_iva_porcentaje_onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_control_flota_salida_parqueo_iva_porcentaje_onchange(this, iSeqRow) })
                                            .bind('focus', function() { sc_control_flota_salida_parqueo_iva_porcentaje_onfocus(this, iSeqRow) });
  $('#id_sc_field_cantidad' + iSeqRow).bind('blur', function() { sc_control_flota_salida_parqueo_cantidad_onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_control_flota_salida_parqueo_cantidad_onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_control_flota_salida_parqueo_cantidad_onfocus(this, iSeqRow) });
  $('#id_sc_field_max_dscto' + iSeqRow).bind('blur', function() { sc_control_flota_salida_parqueo_max_dscto_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_control_flota_salida_parqueo_max_dscto_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_control_flota_salida_parqueo_max_dscto_onfocus(this, iSeqRow) });
  $('#id_sc_field_tipo_tarifa' + iSeqRow).bind('blur', function() { sc_control_flota_salida_parqueo_tipo_tarifa_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_control_flota_salida_parqueo_tipo_tarifa_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_control_flota_salida_parqueo_tipo_tarifa_onfocus(this, iSeqRow) });
  $('#id_sc_field_tipo_vehiculo' + iSeqRow).bind('blur', function() { sc_control_flota_salida_parqueo_tipo_vehiculo_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_control_flota_salida_parqueo_tipo_vehiculo_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_control_flota_salida_parqueo_tipo_vehiculo_onfocus(this, iSeqRow) });
  $('#id_sc_field_cliente' + iSeqRow).bind('blur', function() { sc_control_flota_salida_parqueo_cliente_onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_control_flota_salida_parqueo_cliente_onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_control_flota_salida_parqueo_cliente_onfocus(this, iSeqRow) });
  $('#id_sc_field_resolucion_venta' + iSeqRow).bind('blur', function() { sc_control_flota_salida_parqueo_resolucion_venta_onblur(this, iSeqRow) })
                                              .bind('change', function() { sc_control_flota_salida_parqueo_resolucion_venta_onchange(this, iSeqRow) })
                                              .bind('focus', function() { sc_control_flota_salida_parqueo_resolucion_venta_onfocus(this, iSeqRow) });
} // scJQEventsAdd

function sc_control_flota_salida_parqueo_cod_onblur(oThis, iSeqRow) {
  do_ajax_control_flota_salida_parqueo_validate_cod();
  scCssBlur(oThis);
}

function sc_control_flota_salida_parqueo_cod_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_control_flota_salida_parqueo_event_cod_onchange();
}

function sc_control_flota_salida_parqueo_cod_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_control_flota_salida_parqueo_placa_onblur(oThis, iSeqRow) {
  do_ajax_control_flota_salida_parqueo_validate_placa();
  scCssBlur(oThis);
}

function sc_control_flota_salida_parqueo_placa_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_control_flota_salida_parqueo_placa_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_control_flota_salida_parqueo_ingreso_onblur(oThis, iSeqRow) {
  do_ajax_control_flota_salida_parqueo_validate_ingreso();
  scCssBlur(oThis);
}

function sc_control_flota_salida_parqueo_ingreso_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_control_flota_salida_parqueo_ingreso_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_control_flota_salida_parqueo_salida_onblur(oThis, iSeqRow) {
  do_ajax_control_flota_salida_parqueo_validate_salida();
  scCssBlur(oThis);
}

function sc_control_flota_salida_parqueo_salida_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_control_flota_salida_parqueo_salida_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_control_flota_salida_parqueo_tiempo_tra_onblur(oThis, iSeqRow) {
  do_ajax_control_flota_salida_parqueo_validate_tiempo_tra();
  scCssBlur(oThis);
}

function sc_control_flota_salida_parqueo_tiempo_tra_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_control_flota_salida_parqueo_tiempo_tra_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_control_flota_salida_parqueo_monto_onblur(oThis, iSeqRow) {
  do_ajax_control_flota_salida_parqueo_validate_monto();
  scCssBlur(oThis);
}

function sc_control_flota_salida_parqueo_monto_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_control_flota_salida_parqueo_monto_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_control_flota_salida_parqueo_dscto_onblur(oThis, iSeqRow) {
  do_ajax_control_flota_salida_parqueo_validate_dscto();
  scCssBlur(oThis);
}

function sc_control_flota_salida_parqueo_dscto_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_control_flota_salida_parqueo_event_dscto_onchange();
}

function sc_control_flota_salida_parqueo_dscto_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_control_flota_salida_parqueo_iva_onblur(oThis, iSeqRow) {
  do_ajax_control_flota_salida_parqueo_validate_iva();
  scCssBlur(oThis);
}

function sc_control_flota_salida_parqueo_iva_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_control_flota_salida_parqueo_iva_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_control_flota_salida_parqueo_total_onblur(oThis, iSeqRow) {
  do_ajax_control_flota_salida_parqueo_validate_total();
  scCssBlur(oThis);
}

function sc_control_flota_salida_parqueo_total_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_control_flota_salida_parqueo_total_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_control_flota_salida_parqueo_v_pagado_onblur(oThis, iSeqRow) {
  do_ajax_control_flota_salida_parqueo_validate_v_pagado();
  scCssBlur(oThis);
}

function sc_control_flota_salida_parqueo_v_pagado_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_control_flota_salida_parqueo_event_v_pagado_onchange();
}

function sc_control_flota_salida_parqueo_v_pagado_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_control_flota_salida_parqueo_v_cambio_onblur(oThis, iSeqRow) {
  do_ajax_control_flota_salida_parqueo_validate_v_cambio();
  scCssBlur(oThis);
}

function sc_control_flota_salida_parqueo_v_cambio_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_control_flota_salida_parqueo_v_cambio_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_control_flota_salida_parqueo_referencia_anter_onblur(oThis, iSeqRow) {
  do_ajax_control_flota_salida_parqueo_validate_referencia_anter();
  scCssBlur(oThis);
}

function sc_control_flota_salida_parqueo_referencia_anter_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_control_flota_salida_parqueo_referencia_anter_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_control_flota_salida_parqueo_iva_porcentaje_onblur(oThis, iSeqRow) {
  do_ajax_control_flota_salida_parqueo_validate_iva_porcentaje();
  scCssBlur(oThis);
}

function sc_control_flota_salida_parqueo_iva_porcentaje_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_control_flota_salida_parqueo_iva_porcentaje_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_control_flota_salida_parqueo_cantidad_onblur(oThis, iSeqRow) {
  do_ajax_control_flota_salida_parqueo_validate_cantidad();
  scCssBlur(oThis);
}

function sc_control_flota_salida_parqueo_cantidad_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_control_flota_salida_parqueo_cantidad_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_control_flota_salida_parqueo_max_dscto_onblur(oThis, iSeqRow) {
  do_ajax_control_flota_salida_parqueo_validate_max_dscto();
  scCssBlur(oThis);
}

function sc_control_flota_salida_parqueo_max_dscto_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_control_flota_salida_parqueo_max_dscto_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_control_flota_salida_parqueo_tipo_tarifa_onblur(oThis, iSeqRow) {
  do_ajax_control_flota_salida_parqueo_validate_tipo_tarifa();
  scCssBlur(oThis);
}

function sc_control_flota_salida_parqueo_tipo_tarifa_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_control_flota_salida_parqueo_event_tipo_tarifa_onchange();
}

function sc_control_flota_salida_parqueo_tipo_tarifa_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_control_flota_salida_parqueo_tipo_vehiculo_onblur(oThis, iSeqRow) {
  do_ajax_control_flota_salida_parqueo_validate_tipo_vehiculo();
  scCssBlur(oThis);
}

function sc_control_flota_salida_parqueo_tipo_vehiculo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_control_flota_salida_parqueo_tipo_vehiculo_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_control_flota_salida_parqueo_cliente_onblur(oThis, iSeqRow) {
  do_ajax_control_flota_salida_parqueo_validate_cliente();
  scCssBlur(oThis);
}

function sc_control_flota_salida_parqueo_cliente_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_control_flota_salida_parqueo_event_cliente_onchange();
}

function sc_control_flota_salida_parqueo_cliente_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_control_flota_salida_parqueo_resolucion_venta_onblur(oThis, iSeqRow) {
  do_ajax_control_flota_salida_parqueo_validate_resolucion_venta();
  scCssBlur(oThis);
}

function sc_control_flota_salida_parqueo_resolucion_venta_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_control_flota_salida_parqueo_resolucion_venta_onfocus(oThis, iSeqRow) {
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
}

function displayChange_block_0(status) {
	displayChange_field("cod", "", status);
	displayChange_field("cliente", "", status);
	displayChange_field("placa", "", status);
	displayChange_field("ingreso", "", status);
	displayChange_field("salida", "", status);
	displayChange_field("resolucion_venta", "", status);
}

function displayChange_block_1(status) {
	displayChange_field("tiempo_tra", "", status);
	displayChange_field("monto", "", status);
	displayChange_field("tipo_tarifa", "", status);
	displayChange_field("iva", "", status);
	displayChange_field("dscto", "", status);
	displayChange_field("total", "", status);
	displayChange_field("v_pagado", "", status);
	displayChange_field("v_cambio", "", status);
	displayChange_field("referencia_anter", "", status);
	displayChange_field("iva_porcentaje", "", status);
	displayChange_field("cantidad", "", status);
	displayChange_field("max_dscto", "", status);
	displayChange_field("tipo_vehiculo", "", status);
}

function displayChange_row(row, status) {
	displayChange_field_cod(row, status);
	displayChange_field_cliente(row, status);
	displayChange_field_placa(row, status);
	displayChange_field_ingreso(row, status);
	displayChange_field_salida(row, status);
	displayChange_field_resolucion_venta(row, status);
	displayChange_field_tiempo_tra(row, status);
	displayChange_field_monto(row, status);
	displayChange_field_tipo_tarifa(row, status);
	displayChange_field_iva(row, status);
	displayChange_field_dscto(row, status);
	displayChange_field_total(row, status);
	displayChange_field_v_pagado(row, status);
	displayChange_field_v_cambio(row, status);
	displayChange_field_referencia_anter(row, status);
	displayChange_field_iva_porcentaje(row, status);
	displayChange_field_cantidad(row, status);
	displayChange_field_max_dscto(row, status);
	displayChange_field_tipo_vehiculo(row, status);
}

function displayChange_field(field, row, status) {
	if ("cod" == field) {
		displayChange_field_cod(row, status);
	}
	if ("cliente" == field) {
		displayChange_field_cliente(row, status);
	}
	if ("placa" == field) {
		displayChange_field_placa(row, status);
	}
	if ("ingreso" == field) {
		displayChange_field_ingreso(row, status);
	}
	if ("salida" == field) {
		displayChange_field_salida(row, status);
	}
	if ("resolucion_venta" == field) {
		displayChange_field_resolucion_venta(row, status);
	}
	if ("tiempo_tra" == field) {
		displayChange_field_tiempo_tra(row, status);
	}
	if ("monto" == field) {
		displayChange_field_monto(row, status);
	}
	if ("tipo_tarifa" == field) {
		displayChange_field_tipo_tarifa(row, status);
	}
	if ("iva" == field) {
		displayChange_field_iva(row, status);
	}
	if ("dscto" == field) {
		displayChange_field_dscto(row, status);
	}
	if ("total" == field) {
		displayChange_field_total(row, status);
	}
	if ("v_pagado" == field) {
		displayChange_field_v_pagado(row, status);
	}
	if ("v_cambio" == field) {
		displayChange_field_v_cambio(row, status);
	}
	if ("referencia_anter" == field) {
		displayChange_field_referencia_anter(row, status);
	}
	if ("iva_porcentaje" == field) {
		displayChange_field_iva_porcentaje(row, status);
	}
	if ("cantidad" == field) {
		displayChange_field_cantidad(row, status);
	}
	if ("max_dscto" == field) {
		displayChange_field_max_dscto(row, status);
	}
	if ("tipo_vehiculo" == field) {
		displayChange_field_tipo_vehiculo(row, status);
	}
}

function displayChange_field_cod(row, status) {
}

function displayChange_field_cliente(row, status) {
}

function displayChange_field_placa(row, status) {
}

function displayChange_field_ingreso(row, status) {
}

function displayChange_field_salida(row, status) {
}

function displayChange_field_resolucion_venta(row, status) {
}

function displayChange_field_tiempo_tra(row, status) {
}

function displayChange_field_monto(row, status) {
}

function displayChange_field_tipo_tarifa(row, status) {
}

function displayChange_field_iva(row, status) {
}

function displayChange_field_dscto(row, status) {
}

function displayChange_field_total(row, status) {
}

function displayChange_field_v_pagado(row, status) {
}

function displayChange_field_v_cambio(row, status) {
}

function displayChange_field_referencia_anter(row, status) {
}

function displayChange_field_iva_porcentaje(row, status) {
}

function displayChange_field_cantidad(row, status) {
}

function displayChange_field_max_dscto(row, status) {
}

function displayChange_field_tipo_vehiculo(row, status) {
}

function scRecreateSelect2() {
}
function scResetPagesDisplay() {
	$(".sc-form-page").show();
}

function scHidePage(pageNo) {
	$("#id_control_flota_salida_parqueo_form" + pageNo).hide();
}

function scCheckNoPageSelected() {
	if (!$(".sc-form-page").filter(".scTabActive").filter(":visible").length) {
		var inactiveTabs = $(".sc-form-page").filter(".scTabInactive").filter(":visible");
		if (inactiveTabs.length) {
			var tabNo = $(inactiveTabs[0]).attr("id").substr(36);
		}
	}
}
function scJQPopupAdd(iSeqRow) {
  $('.scFormPopupBubble' + iSeqRow).each(function() {
    var distance = 10;
    var time = 250;
    var hideDelay = 500;
    var hideDelayTimer = null;
    var beingShown = false;
    var shown = false;
    var trigger = $('.scFormPopupTrigger', this);
    var info = $('.scFormPopup', this).css('opacity', 0);
    $([trigger.get(0), info.get(0)]).mouseover(function() {
      if (hideDelayTimer) clearTimeout(hideDelayTimer);
      if (beingShown || shown) {
        // don't trigger the animation again
        return;
      } else {
        // reset position of info box
        beingShown = true;
        info.css({
          top: trigger.position().top - (info.height() - trigger.height()),
          left: trigger.position().left - ((info.width() - trigger.width()) / 2),
          display: 'block'
        }).animate({
          top: '-=' + distance + 'px',
          opacity: 1
        }, time, 'swing', function() {
          beingShown = false;
          shown = true;
        });
      }
      return false;
      }).mouseout(function() {
      if (hideDelayTimer) clearTimeout(hideDelayTimer);
      hideDelayTimer = setTimeout(function() {
        hideDelayTimer = null;
        info.animate({
          top: '-=' + distance + 'px',
          opacity: 0
        }, time, 'swing', function() {
          shown = false;
          info.css('display', 'none');
        });
      }, hideDelay);
      return false;
    });
  });
} // scJQPopupAdd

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
                    data:'nmgp_opcao=ajax_check_file&AjaxCheckImg=' + img_name +'&rsargs='+ field + '&p=' + p + '&p_cache=' + p_cache,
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
                         $(t).html("<a href=\"javascript:nm_mostra_doc('0', '"+rs2+"', 'control_flota_salida_parqueo')\">"+$('#id_read_on_'+field+iSeqRow).text()+"</a>");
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
function scJQElementsAdd(iLine) {
  scJQEventsAdd(iLine);
  scEventControl_init(iLine);
  scJQPopupAdd(iLine);
  scJQUploadAdd(iLine);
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

