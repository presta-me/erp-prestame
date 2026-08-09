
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
  scEventControl_data["id_cliente" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["fecha_presentacion" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["fecha_ini" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["fecha_fin" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["nombre_consultas" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["nombre_usuarios" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["nombre_transacciones" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["nombre_control" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["factura_ini" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["factura_fin" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["remision_ini" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["remision_fin" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["consulta_min" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["consulta_max" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["lineas_consultas" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["lineas_usuarios" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["lineas_transacciones" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["string_facturas" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["string_remisiones" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["string_consultas" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["id_cliente" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["id_cliente" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["fecha_presentacion" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["fecha_presentacion" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["fecha_ini" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["fecha_ini" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["fecha_fin" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["fecha_fin" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["nombre_consultas" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["nombre_consultas" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["nombre_usuarios" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["nombre_usuarios" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["nombre_transacciones" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["nombre_transacciones" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["nombre_control" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["nombre_control" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["factura_ini" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["factura_ini" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["factura_fin" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["factura_fin" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["remision_ini" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["remision_ini" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["remision_fin" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["remision_fin" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["consulta_min" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["consulta_min" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["consulta_max" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["consulta_max" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["lineas_consultas" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["lineas_consultas" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["lineas_usuarios" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["lineas_usuarios" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["lineas_transacciones" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["lineas_transacciones" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["string_facturas" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["string_facturas" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["string_remisiones" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["string_remisiones" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["string_consultas" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["string_consultas" + iSeqRow]["change"]) {
    return true;
  }
  return false;
} // scEventControl_active

function scEventControl_onFocus(oField, iSeq) {
  var fieldId, fieldName;
  fieldId = $(oField).attr("id");
  fieldName = fieldId.substr(12);
  scEventControl_data[fieldName]["blur"] = true;
  if ("id_cliente" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("fecha_presentacion" + iSeq == fieldName) {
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
  $('#id_sc_field_id_rips' + iSeqRow).bind('change', function() { sc_gs_form_rips_id_rips_onchange(this, iSeqRow) });
  $('#id_sc_field_id_cliente' + iSeqRow).bind('blur', function() { sc_gs_form_rips_id_cliente_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_gs_form_rips_id_cliente_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_gs_form_rips_id_cliente_onfocus(this, iSeqRow) });
  $('#id_sc_field_fecha_ini' + iSeqRow).bind('blur', function() { sc_gs_form_rips_fecha_ini_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_gs_form_rips_fecha_ini_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_gs_form_rips_fecha_ini_onfocus(this, iSeqRow) });
  $('#id_sc_field_fecha_fin' + iSeqRow).bind('blur', function() { sc_gs_form_rips_fecha_fin_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_gs_form_rips_fecha_fin_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_gs_form_rips_fecha_fin_onfocus(this, iSeqRow) });
  $('#id_sc_field_factura_ini' + iSeqRow).bind('blur', function() { sc_gs_form_rips_factura_ini_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_gs_form_rips_factura_ini_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_gs_form_rips_factura_ini_onfocus(this, iSeqRow) });
  $('#id_sc_field_factura_fin' + iSeqRow).bind('blur', function() { sc_gs_form_rips_factura_fin_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_gs_form_rips_factura_fin_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_gs_form_rips_factura_fin_onfocus(this, iSeqRow) });
  $('#id_sc_field_remision_ini' + iSeqRow).bind('blur', function() { sc_gs_form_rips_remision_ini_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_gs_form_rips_remision_ini_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_gs_form_rips_remision_ini_onfocus(this, iSeqRow) });
  $('#id_sc_field_remision_fin' + iSeqRow).bind('blur', function() { sc_gs_form_rips_remision_fin_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_gs_form_rips_remision_fin_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_gs_form_rips_remision_fin_onfocus(this, iSeqRow) });
  $('#id_sc_field_consulta_min' + iSeqRow).bind('blur', function() { sc_gs_form_rips_consulta_min_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_gs_form_rips_consulta_min_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_gs_form_rips_consulta_min_onfocus(this, iSeqRow) });
  $('#id_sc_field_consulta_max' + iSeqRow).bind('blur', function() { sc_gs_form_rips_consulta_max_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_gs_form_rips_consulta_max_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_gs_form_rips_consulta_max_onfocus(this, iSeqRow) });
  $('#id_sc_field_fecha_presentacion' + iSeqRow).bind('blur', function() { sc_gs_form_rips_fecha_presentacion_onblur(this, iSeqRow) })
                                                .bind('change', function() { sc_gs_form_rips_fecha_presentacion_onchange(this, iSeqRow) })
                                                .bind('focus', function() { sc_gs_form_rips_fecha_presentacion_onfocus(this, iSeqRow) });
  $('#id_sc_field_lineas_consultas' + iSeqRow).bind('blur', function() { sc_gs_form_rips_lineas_consultas_onblur(this, iSeqRow) })
                                              .bind('change', function() { sc_gs_form_rips_lineas_consultas_onchange(this, iSeqRow) })
                                              .bind('focus', function() { sc_gs_form_rips_lineas_consultas_onfocus(this, iSeqRow) });
  $('#id_sc_field_lineas_usuarios' + iSeqRow).bind('blur', function() { sc_gs_form_rips_lineas_usuarios_onblur(this, iSeqRow) })
                                             .bind('change', function() { sc_gs_form_rips_lineas_usuarios_onchange(this, iSeqRow) })
                                             .bind('focus', function() { sc_gs_form_rips_lineas_usuarios_onfocus(this, iSeqRow) });
  $('#id_sc_field_lineas_transacciones' + iSeqRow).bind('blur', function() { sc_gs_form_rips_lineas_transacciones_onblur(this, iSeqRow) })
                                                  .bind('change', function() { sc_gs_form_rips_lineas_transacciones_onchange(this, iSeqRow) })
                                                  .bind('focus', function() { sc_gs_form_rips_lineas_transacciones_onfocus(this, iSeqRow) });
  $('#id_sc_field_nombre_consultas' + iSeqRow).bind('blur', function() { sc_gs_form_rips_nombre_consultas_onblur(this, iSeqRow) })
                                              .bind('change', function() { sc_gs_form_rips_nombre_consultas_onchange(this, iSeqRow) })
                                              .bind('focus', function() { sc_gs_form_rips_nombre_consultas_onfocus(this, iSeqRow) });
  $('#id_sc_field_nombre_usuarios' + iSeqRow).bind('blur', function() { sc_gs_form_rips_nombre_usuarios_onblur(this, iSeqRow) })
                                             .bind('change', function() { sc_gs_form_rips_nombre_usuarios_onchange(this, iSeqRow) })
                                             .bind('focus', function() { sc_gs_form_rips_nombre_usuarios_onfocus(this, iSeqRow) });
  $('#id_sc_field_nombre_transacciones' + iSeqRow).bind('blur', function() { sc_gs_form_rips_nombre_transacciones_onblur(this, iSeqRow) })
                                                  .bind('change', function() { sc_gs_form_rips_nombre_transacciones_onchange(this, iSeqRow) })
                                                  .bind('focus', function() { sc_gs_form_rips_nombre_transacciones_onfocus(this, iSeqRow) });
  $('#id_sc_field_nombre_control' + iSeqRow).bind('blur', function() { sc_gs_form_rips_nombre_control_onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_gs_form_rips_nombre_control_onchange(this, iSeqRow) })
                                            .bind('focus', function() { sc_gs_form_rips_nombre_control_onfocus(this, iSeqRow) });
  $('#id_sc_field_string_facturas' + iSeqRow).bind('blur', function() { sc_gs_form_rips_string_facturas_onblur(this, iSeqRow) })
                                             .bind('change', function() { sc_gs_form_rips_string_facturas_onchange(this, iSeqRow) })
                                             .bind('focus', function() { sc_gs_form_rips_string_facturas_onfocus(this, iSeqRow) });
  $('#id_sc_field_string_remisiones' + iSeqRow).bind('blur', function() { sc_gs_form_rips_string_remisiones_onblur(this, iSeqRow) })
                                               .bind('change', function() { sc_gs_form_rips_string_remisiones_onchange(this, iSeqRow) })
                                               .bind('focus', function() { sc_gs_form_rips_string_remisiones_onfocus(this, iSeqRow) });
  $('#id_sc_field_string_consultas' + iSeqRow).bind('blur', function() { sc_gs_form_rips_string_consultas_onblur(this, iSeqRow) })
                                              .bind('change', function() { sc_gs_form_rips_string_consultas_onchange(this, iSeqRow) })
                                              .bind('focus', function() { sc_gs_form_rips_string_consultas_onfocus(this, iSeqRow) });
} // scJQEventsAdd

function sc_gs_form_rips_id_rips_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_rips_id_cliente_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_rips_validate_id_cliente();
  scCssBlur(oThis);
}

function sc_gs_form_rips_id_cliente_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_rips_id_cliente_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_rips_fecha_ini_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_rips_validate_fecha_ini();
  scCssBlur(oThis);
}

function sc_gs_form_rips_fecha_ini_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_rips_fecha_ini_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_rips_fecha_fin_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_rips_validate_fecha_fin();
  scCssBlur(oThis);
}

function sc_gs_form_rips_fecha_fin_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_rips_fecha_fin_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_rips_factura_ini_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_rips_validate_factura_ini();
  scCssBlur(oThis);
}

function sc_gs_form_rips_factura_ini_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_rips_factura_ini_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_rips_factura_fin_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_rips_validate_factura_fin();
  scCssBlur(oThis);
}

function sc_gs_form_rips_factura_fin_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_rips_factura_fin_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_rips_remision_ini_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_rips_validate_remision_ini();
  scCssBlur(oThis);
}

function sc_gs_form_rips_remision_ini_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_rips_remision_ini_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_rips_remision_fin_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_rips_validate_remision_fin();
  scCssBlur(oThis);
}

function sc_gs_form_rips_remision_fin_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_rips_remision_fin_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_rips_consulta_min_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_rips_validate_consulta_min();
  scCssBlur(oThis);
}

function sc_gs_form_rips_consulta_min_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_rips_consulta_min_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_rips_consulta_max_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_rips_validate_consulta_max();
  scCssBlur(oThis);
}

function sc_gs_form_rips_consulta_max_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_rips_consulta_max_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_rips_fecha_presentacion_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_rips_validate_fecha_presentacion();
  scCssBlur(oThis);
}

function sc_gs_form_rips_fecha_presentacion_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_gs_form_rips_event_fecha_presentacion_onchange();
}

function sc_gs_form_rips_fecha_presentacion_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_rips_lineas_consultas_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_rips_validate_lineas_consultas();
  scCssBlur(oThis);
}

function sc_gs_form_rips_lineas_consultas_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_rips_lineas_consultas_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_rips_lineas_usuarios_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_rips_validate_lineas_usuarios();
  scCssBlur(oThis);
}

function sc_gs_form_rips_lineas_usuarios_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_rips_lineas_usuarios_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_rips_lineas_transacciones_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_rips_validate_lineas_transacciones();
  scCssBlur(oThis);
}

function sc_gs_form_rips_lineas_transacciones_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_rips_lineas_transacciones_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_rips_nombre_consultas_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_rips_validate_nombre_consultas();
  scCssBlur(oThis);
}

function sc_gs_form_rips_nombre_consultas_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_rips_nombre_consultas_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_rips_nombre_usuarios_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_rips_validate_nombre_usuarios();
  scCssBlur(oThis);
}

function sc_gs_form_rips_nombre_usuarios_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_rips_nombre_usuarios_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_rips_nombre_transacciones_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_rips_validate_nombre_transacciones();
  scCssBlur(oThis);
}

function sc_gs_form_rips_nombre_transacciones_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_rips_nombre_transacciones_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_rips_nombre_control_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_rips_validate_nombre_control();
  scCssBlur(oThis);
}

function sc_gs_form_rips_nombre_control_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_rips_nombre_control_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_rips_string_facturas_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_rips_validate_string_facturas();
  scCssBlur(oThis);
}

function sc_gs_form_rips_string_facturas_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_rips_string_facturas_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_rips_string_remisiones_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_rips_validate_string_remisiones();
  scCssBlur(oThis);
}

function sc_gs_form_rips_string_remisiones_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_rips_string_remisiones_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_rips_string_consultas_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_rips_validate_string_consultas();
  scCssBlur(oThis);
}

function sc_gs_form_rips_string_consultas_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_rips_string_consultas_onfocus(oThis, iSeqRow) {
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
}

function displayChange_block_0(status) {
	displayChange_field("id_cliente", "", status);
	displayChange_field("fecha_presentacion", "", status);
}

function displayChange_block_1(status) {
	displayChange_field("fecha_ini", "", status);
	displayChange_field("fecha_fin", "", status);
}

function displayChange_block_2(status) {
	displayChange_field("nombre_consultas", "", status);
	displayChange_field("nombre_usuarios", "", status);
	displayChange_field("nombre_transacciones", "", status);
	displayChange_field("nombre_control", "", status);
	displayChange_field("factura_ini", "", status);
	displayChange_field("factura_fin", "", status);
	displayChange_field("remision_ini", "", status);
	displayChange_field("remision_fin", "", status);
	displayChange_field("consulta_min", "", status);
	displayChange_field("consulta_max", "", status);
	displayChange_field("lineas_consultas", "", status);
	displayChange_field("lineas_usuarios", "", status);
	displayChange_field("lineas_transacciones", "", status);
	displayChange_field("string_facturas", "", status);
	displayChange_field("string_remisiones", "", status);
	displayChange_field("string_consultas", "", status);
}

function displayChange_row(row, status) {
	displayChange_field_id_cliente(row, status);
	displayChange_field_fecha_presentacion(row, status);
	displayChange_field_fecha_ini(row, status);
	displayChange_field_fecha_fin(row, status);
	displayChange_field_nombre_consultas(row, status);
	displayChange_field_nombre_usuarios(row, status);
	displayChange_field_nombre_transacciones(row, status);
	displayChange_field_nombre_control(row, status);
	displayChange_field_factura_ini(row, status);
	displayChange_field_factura_fin(row, status);
	displayChange_field_remision_ini(row, status);
	displayChange_field_remision_fin(row, status);
	displayChange_field_consulta_min(row, status);
	displayChange_field_consulta_max(row, status);
	displayChange_field_lineas_consultas(row, status);
	displayChange_field_lineas_usuarios(row, status);
	displayChange_field_lineas_transacciones(row, status);
	displayChange_field_string_facturas(row, status);
	displayChange_field_string_remisiones(row, status);
	displayChange_field_string_consultas(row, status);
}

function displayChange_field(field, row, status) {
	if ("id_cliente" == field) {
		displayChange_field_id_cliente(row, status);
	}
	if ("fecha_presentacion" == field) {
		displayChange_field_fecha_presentacion(row, status);
	}
	if ("fecha_ini" == field) {
		displayChange_field_fecha_ini(row, status);
	}
	if ("fecha_fin" == field) {
		displayChange_field_fecha_fin(row, status);
	}
	if ("nombre_consultas" == field) {
		displayChange_field_nombre_consultas(row, status);
	}
	if ("nombre_usuarios" == field) {
		displayChange_field_nombre_usuarios(row, status);
	}
	if ("nombre_transacciones" == field) {
		displayChange_field_nombre_transacciones(row, status);
	}
	if ("nombre_control" == field) {
		displayChange_field_nombre_control(row, status);
	}
	if ("factura_ini" == field) {
		displayChange_field_factura_ini(row, status);
	}
	if ("factura_fin" == field) {
		displayChange_field_factura_fin(row, status);
	}
	if ("remision_ini" == field) {
		displayChange_field_remision_ini(row, status);
	}
	if ("remision_fin" == field) {
		displayChange_field_remision_fin(row, status);
	}
	if ("consulta_min" == field) {
		displayChange_field_consulta_min(row, status);
	}
	if ("consulta_max" == field) {
		displayChange_field_consulta_max(row, status);
	}
	if ("lineas_consultas" == field) {
		displayChange_field_lineas_consultas(row, status);
	}
	if ("lineas_usuarios" == field) {
		displayChange_field_lineas_usuarios(row, status);
	}
	if ("lineas_transacciones" == field) {
		displayChange_field_lineas_transacciones(row, status);
	}
	if ("string_facturas" == field) {
		displayChange_field_string_facturas(row, status);
	}
	if ("string_remisiones" == field) {
		displayChange_field_string_remisiones(row, status);
	}
	if ("string_consultas" == field) {
		displayChange_field_string_consultas(row, status);
	}
}

function displayChange_field_id_cliente(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_id_cliente__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_id_cliente" + row).select2("destroy");
		}
		scJQSelect2Add(row, "id_cliente");
	}
}

function displayChange_field_fecha_presentacion(row, status) {
}

function displayChange_field_fecha_ini(row, status) {
}

function displayChange_field_fecha_fin(row, status) {
}

function displayChange_field_nombre_consultas(row, status) {
}

function displayChange_field_nombre_usuarios(row, status) {
}

function displayChange_field_nombre_transacciones(row, status) {
}

function displayChange_field_nombre_control(row, status) {
}

function displayChange_field_factura_ini(row, status) {
}

function displayChange_field_factura_fin(row, status) {
}

function displayChange_field_remision_ini(row, status) {
}

function displayChange_field_remision_fin(row, status) {
}

function displayChange_field_consulta_min(row, status) {
}

function displayChange_field_consulta_max(row, status) {
}

function displayChange_field_lineas_consultas(row, status) {
}

function displayChange_field_lineas_usuarios(row, status) {
}

function displayChange_field_lineas_transacciones(row, status) {
}

function displayChange_field_string_facturas(row, status) {
}

function displayChange_field_string_remisiones(row, status) {
}

function displayChange_field_string_consultas(row, status) {
}

function scRecreateSelect2() {
	displayChange_field_id_cliente("all", "on");
}
function scResetPagesDisplay() {
	$(".sc-form-page").show();
}

function scHidePage(pageNo) {
	$("#id_gs_form_rips_form" + pageNo).hide();
}

function scCheckNoPageSelected() {
	if (!$(".sc-form-page").filter(".scTabActive").filter(":visible").length) {
		var inactiveTabs = $(".sc-form-page").filter(".scTabInactive").filter(":visible");
		if (inactiveTabs.length) {
			var tabNo = $(inactiveTabs[0]).attr("id").substr(20);
		}
	}
}
var sc_jq_calendar_value = {};

function scJQCalendarAdd(iSeqRow) {
  $("#id_sc_field_fecha_presentacion" + iSeqRow).datepicker({
    beforeShow: function(input, inst) {
      var $oField = $(this),
          aParts  = $oField.val().split(" "),
          sTime   = "";
      sc_jq_calendar_value["#id_sc_field_fecha_presentacion" + iSeqRow] = $oField.val();
    },
    onClose: function(dateText, inst) {
      setTimeout(function() { do_ajax_gs_form_rips_validate_fecha_presentacion(iSeqRow); }, 200);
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
    dateFormat: "<?php echo $this->jqueryCalendarDtFormat("" . str_replace(array('/', 'aaaa', $_SESSION['scriptcase']['reg_conf']['date_sep']), array('', 'yyyy', ''), $this->field_config['fecha_presentacion']['date_format']) . "", "" . $_SESSION['scriptcase']['reg_conf']['date_sep'] . ""); ?>",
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
  $("#id_sc_field_fecha_ini" + iSeqRow).datepicker({
    beforeShow: function(input, inst) {
      var $oField = $(this),
          aParts  = $oField.val().split(" "),
          sTime   = "";
      sc_jq_calendar_value["#id_sc_field_fecha_ini" + iSeqRow] = $oField.val();
    },
    onClose: function(dateText, inst) {
      setTimeout(function() { do_ajax_gs_form_rips_validate_fecha_ini(iSeqRow); }, 200);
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
    dateFormat: "<?php echo $this->jqueryCalendarDtFormat("" . str_replace(array('/', 'aaaa', $_SESSION['scriptcase']['reg_conf']['date_sep']), array('', 'yyyy', ''), $this->field_config['fecha_ini']['date_format']) . "", "" . $_SESSION['scriptcase']['reg_conf']['date_sep'] . ""); ?>",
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
  $("#id_sc_field_fecha_fin" + iSeqRow).datepicker({
    beforeShow: function(input, inst) {
      var $oField = $(this),
          aParts  = $oField.val().split(" "),
          sTime   = "";
      sc_jq_calendar_value["#id_sc_field_fecha_fin" + iSeqRow] = $oField.val();
    },
    onClose: function(dateText, inst) {
      setTimeout(function() { do_ajax_gs_form_rips_validate_fecha_fin(iSeqRow); }, 200);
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
    dateFormat: "<?php echo $this->jqueryCalendarDtFormat("" . str_replace(array('/', 'aaaa', $_SESSION['scriptcase']['reg_conf']['date_sep']), array('', 'yyyy', ''), $this->field_config['fecha_fin']['date_format']) . "", "" . $_SESSION['scriptcase']['reg_conf']['date_sep'] . ""); ?>",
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
                         $(t).html("<a href=\"javascript:nm_mostra_doc('0', '"+rs2+"', 'gs_form_rips')\">"+$('#id_read_on_'+field+iSeqRow).text()+"</a>");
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
  if (null == specificField || "id_cliente" == specificField) {
    scJQSelect2Add_id_cliente(seqRow);
  }
} // scJQSelect2Add

function scJQSelect2Add_id_cliente(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_id_cliente_obj" : "#id_sc_field_id_cliente" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_id_cliente_obj',
      dropdownCssClass: 'css_id_cliente_obj',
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
  setTimeout(function () { if ('function' == typeof displayChange_field_id_cliente) { displayChange_field_id_cliente(iLine, "on"); } }, 150);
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

