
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

  if (false == scSetFocusOnField($oField) && $("#id_ac_" + sField).length > 0) {
    if (false == scSetFocusOnField($("#id_ac_" + sField))) {
      setTimeout(function() { scSetFocusOnField($("#id_ac_" + sField)); }, 500);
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
  scEventControl_data["fecha_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["centro_costo_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["articulos_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["factura_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["cantidad_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["vr_unit_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["vt_total_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["usuario_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["idmov_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["tipo_mov_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["mala_calidad_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["tipo_contabilidad_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["obs_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["ubicacion_centro_costo_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["cantidad_reconocida_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["vlr_reconocido_unitario_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["vlr_total_reconocido_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["cantidad_rechazada_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["cantidad_perdida_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["fecha_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["fecha_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["centro_costo_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["centro_costo_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["articulos_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["articulos_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["factura_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["factura_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cantidad_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cantidad_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["vr_unit_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["vr_unit_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["vt_total_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["vt_total_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["usuario_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["usuario_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["idmov_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["idmov_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["tipo_mov_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tipo_mov_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["mala_calidad_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["mala_calidad_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["tipo_contabilidad_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tipo_contabilidad_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["obs_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["obs_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["ubicacion_centro_costo_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["ubicacion_centro_costo_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cantidad_reconocida_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cantidad_reconocida_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["vlr_reconocido_unitario_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["vlr_reconocido_unitario_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["vlr_total_reconocido_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["vlr_total_reconocido_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cantidad_rechazada_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cantidad_rechazada_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cantidad_perdida_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cantidad_perdida_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["articulos_" + iSeqRow]["autocomp"]) {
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
  if ("centro_costo_" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("factura_" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("ubicacion_centro_costo_" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("articulos_" + iSeq == fieldName) {
    scEventControl_data[fieldName]["change"]   = true;
    scEventControl_data[fieldName]["original"] = $(oField).val();
    return;
  }
  if ("cantidad_" + iSeq == fieldName) {
    scEventControl_data[fieldName]["change"]   = true;
    scEventControl_data[fieldName]["original"] = $(oField).val();
    return;
  }
  if ("centro_costo_" + iSeq == fieldName) {
    scEventControl_data[fieldName]["change"]   = true;
    scEventControl_data[fieldName]["original"] = $(oField).val();
    return;
  }
  if ("factura_" + iSeq == fieldName) {
    scEventControl_data[fieldName]["change"]   = true;
    scEventControl_data[fieldName]["original"] = $(oField).val();
    return;
  }
  if ("vlr_reconocido_unitario_" + iSeq == fieldName) {
    scEventControl_data[fieldName]["change"]   = true;
    scEventControl_data[fieldName]["original"] = $(oField).val();
    return;
  }
  scEventControl_data[fieldName]["change"] = false;
} // scEventControl_onFocus

function scEventControl_onBlur(sFieldName) {
  scEventControl_data[sFieldName]["blur"] = false;
  if (scEventControl_data[sFieldName]["change"]) {
        if (scEventControl_data[sFieldName]["original"] == $("#id_sc_field_" + sFieldName).val()) {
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
  $('#id_sc_field_fecha_' + iSeqRow).bind('blur', function() { sc_form_NC_RP_fecha__onblur(this, iSeqRow) })
                                    .bind('change', function() { sc_form_NC_RP_fecha__onchange(this, iSeqRow) })
                                    .bind('focus', function() { sc_form_NC_RP_fecha__onfocus(this, iSeqRow) });
  $('#id_sc_field_fecha__hora' + iSeqRow).bind('blur', function() { sc_form_NC_RP_fecha__hora_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_form_NC_RP_fecha__hora_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_NC_RP_fecha__hora_onfocus(this, iSeqRow) });
  $('#id_sc_field_tipo_mov_' + iSeqRow).bind('blur', function() { sc_form_NC_RP_tipo_mov__onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_form_NC_RP_tipo_mov__onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_NC_RP_tipo_mov__onfocus(this, iSeqRow) });
  $('#id_sc_field_centro_costo_' + iSeqRow).bind('blur', function() { sc_form_NC_RP_centro_costo__onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_form_NC_RP_centro_costo__onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_form_NC_RP_centro_costo__onfocus(this, iSeqRow) });
  $('#id_sc_field_articulos_' + iSeqRow).bind('blur', function() { sc_form_NC_RP_articulos__onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_form_NC_RP_articulos__onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_NC_RP_articulos__onfocus(this, iSeqRow) });
  $('#id_sc_field_cantidad_' + iSeqRow).bind('blur', function() { sc_form_NC_RP_cantidad__onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_form_NC_RP_cantidad__onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_NC_RP_cantidad__onfocus(this, iSeqRow) });
  $('#id_sc_field_vr_unit_' + iSeqRow).bind('blur', function() { sc_form_NC_RP_vr_unit__onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_form_NC_RP_vr_unit__onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_NC_RP_vr_unit__onfocus(this, iSeqRow) });
  $('#id_sc_field_vt_total_' + iSeqRow).bind('blur', function() { sc_form_NC_RP_vt_total__onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_form_NC_RP_vt_total__onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_NC_RP_vt_total__onfocus(this, iSeqRow) });
  $('#id_sc_field_usuario_' + iSeqRow).bind('blur', function() { sc_form_NC_RP_usuario__onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_form_NC_RP_usuario__onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_NC_RP_usuario__onfocus(this, iSeqRow) });
  $('#id_sc_field_idmov_' + iSeqRow).bind('blur', function() { sc_form_NC_RP_idmov__onblur(this, iSeqRow) })
                                    .bind('change', function() { sc_form_NC_RP_idmov__onchange(this, iSeqRow) })
                                    .bind('focus', function() { sc_form_NC_RP_idmov__onfocus(this, iSeqRow) });
  $('#id_sc_field_factura_' + iSeqRow).bind('blur', function() { sc_form_NC_RP_factura__onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_form_NC_RP_factura__onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_NC_RP_factura__onfocus(this, iSeqRow) });
  $('#id_sc_field_mala_calidad_' + iSeqRow).bind('blur', function() { sc_form_NC_RP_mala_calidad__onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_form_NC_RP_mala_calidad__onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_form_NC_RP_mala_calidad__onfocus(this, iSeqRow) });
  $('#id_sc_field_tipo_contabilidad_' + iSeqRow).bind('blur', function() { sc_form_NC_RP_tipo_contabilidad__onblur(this, iSeqRow) })
                                                .bind('change', function() { sc_form_NC_RP_tipo_contabilidad__onchange(this, iSeqRow) })
                                                .bind('focus', function() { sc_form_NC_RP_tipo_contabilidad__onfocus(this, iSeqRow) });
  $('#id_sc_field_obs_' + iSeqRow).bind('blur', function() { sc_form_NC_RP_obs__onblur(this, iSeqRow) })
                                  .bind('change', function() { sc_form_NC_RP_obs__onchange(this, iSeqRow) })
                                  .bind('focus', function() { sc_form_NC_RP_obs__onfocus(this, iSeqRow) });
  $('#id_sc_field_ubicacion_centro_costo_' + iSeqRow).bind('blur', function() { sc_form_NC_RP_ubicacion_centro_costo__onblur(this, iSeqRow) })
                                                     .bind('change', function() { sc_form_NC_RP_ubicacion_centro_costo__onchange(this, iSeqRow) })
                                                     .bind('focus', function() { sc_form_NC_RP_ubicacion_centro_costo__onfocus(this, iSeqRow) });
  $('#id_sc_field_cantidad_reconocida_' + iSeqRow).bind('blur', function() { sc_form_NC_RP_cantidad_reconocida__onblur(this, iSeqRow) })
                                                  .bind('change', function() { sc_form_NC_RP_cantidad_reconocida__onchange(this, iSeqRow) })
                                                  .bind('focus', function() { sc_form_NC_RP_cantidad_reconocida__onfocus(this, iSeqRow) });
  $('#id_sc_field_vlr_reconocido_unitario_' + iSeqRow).bind('blur', function() { sc_form_NC_RP_vlr_reconocido_unitario__onblur(this, iSeqRow) })
                                                      .bind('change', function() { sc_form_NC_RP_vlr_reconocido_unitario__onchange(this, iSeqRow) })
                                                      .bind('focus', function() { sc_form_NC_RP_vlr_reconocido_unitario__onfocus(this, iSeqRow) });
  $('#id_sc_field_vlr_total_reconocido_' + iSeqRow).bind('blur', function() { sc_form_NC_RP_vlr_total_reconocido__onblur(this, iSeqRow) })
                                                   .bind('change', function() { sc_form_NC_RP_vlr_total_reconocido__onchange(this, iSeqRow) })
                                                   .bind('focus', function() { sc_form_NC_RP_vlr_total_reconocido__onfocus(this, iSeqRow) });
  $('#id_sc_field_cantidad_rechazada_' + iSeqRow).bind('blur', function() { sc_form_NC_RP_cantidad_rechazada__onblur(this, iSeqRow) })
                                                 .bind('change', function() { sc_form_NC_RP_cantidad_rechazada__onchange(this, iSeqRow) })
                                                 .bind('focus', function() { sc_form_NC_RP_cantidad_rechazada__onfocus(this, iSeqRow) });
  $('#id_sc_field_cantidad_perdida_' + iSeqRow).bind('blur', function() { sc_form_NC_RP_cantidad_perdida__onblur(this, iSeqRow) })
                                               .bind('change', function() { sc_form_NC_RP_cantidad_perdida__onchange(this, iSeqRow) })
                                               .bind('focus', function() { sc_form_NC_RP_cantidad_perdida__onfocus(this, iSeqRow) });
} // scJQEventsAdd

function sc_form_NC_RP_fecha__onblur(oThis, iSeqRow) {
  do_ajax_form_NC_RP_validate_fecha_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_NC_RP_fecha__hora_onblur(oThis, iSeqRow) {
  do_ajax_form_NC_RP_validate_fecha_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_NC_RP_fecha__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_form_NC_RP_fecha__hora_onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_form_NC_RP_fecha__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_NC_RP_fecha__hora_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_NC_RP_tipo_mov__onblur(oThis, iSeqRow) {
  do_ajax_form_NC_RP_validate_tipo_mov_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_NC_RP_tipo_mov__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_form_NC_RP_tipo_mov__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_NC_RP_centro_costo__onblur(oThis, iSeqRow) {
  do_ajax_form_NC_RP_validate_centro_costo_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_NC_RP_centro_costo__onchange(oThis, iSeqRow) {
  do_ajax_form_NC_RP_event_centro_costo__onchange(iSeqRow);
  nm_check_insert(iSeqRow);
}

function sc_form_NC_RP_centro_costo__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_NC_RP_articulos__onblur(oThis, iSeqRow) {
  do_ajax_form_NC_RP_validate_articulos_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_NC_RP_articulos__onchange(oThis, iSeqRow) {
  do_ajax_form_NC_RP_event_articulos__onchange(iSeqRow);
  nm_check_insert(iSeqRow);
}

function sc_form_NC_RP_articulos__onfocus(oThis, iSeqRow) {
  scCssFocus(oThis, iSeqRow);
}

function sc_form_NC_RP_cantidad__onblur(oThis, iSeqRow) {
  do_ajax_form_NC_RP_validate_cantidad_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_NC_RP_cantidad__onchange(oThis, iSeqRow) {
  do_ajax_form_NC_RP_event_cantidad__onchange(iSeqRow);
  nm_check_insert(iSeqRow);
}

function sc_form_NC_RP_cantidad__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_NC_RP_vr_unit__onblur(oThis, iSeqRow) {
  do_ajax_form_NC_RP_validate_vr_unit_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_NC_RP_vr_unit__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_form_NC_RP_vr_unit__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_NC_RP_vt_total__onblur(oThis, iSeqRow) {
  do_ajax_form_NC_RP_validate_vt_total_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_NC_RP_vt_total__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_form_NC_RP_vt_total__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_NC_RP_usuario__onblur(oThis, iSeqRow) {
  do_ajax_form_NC_RP_validate_usuario_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_NC_RP_usuario__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_form_NC_RP_usuario__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_NC_RP_idmov__onblur(oThis, iSeqRow) {
  do_ajax_form_NC_RP_validate_idmov_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_NC_RP_idmov__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_form_NC_RP_idmov__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_NC_RP_factura__onblur(oThis, iSeqRow) {
  do_ajax_form_NC_RP_validate_factura_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_NC_RP_factura__onchange(oThis, iSeqRow) {
  do_ajax_form_NC_RP_event_factura__onchange(iSeqRow);
  nm_check_insert(iSeqRow);
}

function sc_form_NC_RP_factura__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_NC_RP_mala_calidad__onblur(oThis, iSeqRow) {
  do_ajax_form_NC_RP_validate_mala_calidad_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_NC_RP_mala_calidad__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_form_NC_RP_mala_calidad__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_NC_RP_tipo_contabilidad__onblur(oThis, iSeqRow) {
  do_ajax_form_NC_RP_validate_tipo_contabilidad_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_NC_RP_tipo_contabilidad__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_form_NC_RP_tipo_contabilidad__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_NC_RP_obs__onblur(oThis, iSeqRow) {
  do_ajax_form_NC_RP_validate_obs_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_NC_RP_obs__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_form_NC_RP_obs__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_NC_RP_ubicacion_centro_costo__onblur(oThis, iSeqRow) {
  do_ajax_form_NC_RP_validate_ubicacion_centro_costo_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_NC_RP_ubicacion_centro_costo__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_form_NC_RP_ubicacion_centro_costo__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_NC_RP_cantidad_reconocida__onblur(oThis, iSeqRow) {
  do_ajax_form_NC_RP_validate_cantidad_reconocida_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_NC_RP_cantidad_reconocida__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_form_NC_RP_cantidad_reconocida__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_NC_RP_vlr_reconocido_unitario__onblur(oThis, iSeqRow) {
  do_ajax_form_NC_RP_validate_vlr_reconocido_unitario_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_NC_RP_vlr_reconocido_unitario__onchange(oThis, iSeqRow) {
  do_ajax_form_NC_RP_event_vlr_reconocido_unitario__onchange(iSeqRow);
  nm_check_insert(iSeqRow);
}

function sc_form_NC_RP_vlr_reconocido_unitario__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_NC_RP_vlr_total_reconocido__onblur(oThis, iSeqRow) {
  do_ajax_form_NC_RP_validate_vlr_total_reconocido_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_NC_RP_vlr_total_reconocido__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_form_NC_RP_vlr_total_reconocido__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_NC_RP_cantidad_rechazada__onblur(oThis, iSeqRow) {
  do_ajax_form_NC_RP_validate_cantidad_rechazada_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_NC_RP_cantidad_rechazada__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_form_NC_RP_cantidad_rechazada__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_NC_RP_cantidad_perdida__onblur(oThis, iSeqRow) {
  do_ajax_form_NC_RP_validate_cantidad_perdida_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_NC_RP_cantidad_perdida__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_form_NC_RP_cantidad_perdida__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function scResetPagesDisplay() {
        $(".sc-form-page").show();
}

function scHidePage(pageNo) {
        $("#id_form_NC_RP_form" + pageNo).hide();
}

function scCheckNoPageSelected() {
        if (!$(".sc-form-page").filter(".scTabActive").filter(":visible").length) {
                var inactiveTabs = $(".sc-form-page").filter(".scTabInactive").filter(":visible");
                if (inactiveTabs.length) {
                        var tabNo = $(inactiveTabs[0]).attr("id").substr(18);
                }
        }
}
function scJQUploadAdd(iSeqRow) {
} // scJQUploadAdd


function scJQElementsAdd(iLine) {
  scJQEventsAdd(iLine);
  scEventControl_init(iLine);
  scJQUploadAdd(iLine);
} // scJQElementsAdd

