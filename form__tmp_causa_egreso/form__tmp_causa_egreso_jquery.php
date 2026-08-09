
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
  scEventControl_data["serial" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["fecha" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["tipo_egreso" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["subcentro" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["mov_dinamico" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["caja_egreso" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["tercero" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cuentas_banc" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["tercero_2" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["tipo_cuenta" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["observacion" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["estado" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["det_cont" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["total_debito" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["total_credito" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cant" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["subtotal" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["iva" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["retefuente" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["reteiva" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["reteica" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["total" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["det" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["sede" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["serial" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["serial" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["fecha" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["fecha" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["tipo_egreso" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tipo_egreso" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["subcentro" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["subcentro" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["mov_dinamico" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["mov_dinamico" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["caja_egreso" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["caja_egreso" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["tercero" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tercero" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cuentas_banc" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cuentas_banc" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["tercero_2" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tercero_2" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["tipo_cuenta" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tipo_cuenta" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["observacion" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["observacion" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["estado" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["estado" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["det_cont" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["det_cont" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["total_debito" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["total_debito" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["total_credito" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["total_credito" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cant" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cant" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["subtotal" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["subtotal" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["iva" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["iva" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["retefuente" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["retefuente" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["reteiva" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["reteiva" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["reteica" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["reteica" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["total" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["total" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["det" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["det" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["sede" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["sede" + iSeqRow]["change"]) {
    return true;
  }
  return false;
} // scEventControl_active

function scEventControl_onFocus(oField, iSeq) {
  var fieldId, fieldName;
  fieldId = $(oField).attr("id");
  fieldName = fieldId.substr(12);
  scEventControl_data[fieldName]["blur"] = true;
  if ("subcentro" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("mov_dinamico" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("caja_egreso" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("tercero" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("cuentas_banc" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("tercero_2" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("tipo_cuenta" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("cuenta_caja_menor" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("subcentro" + iSeq == fieldName) {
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
  $('#id_sc_field_id' + iSeqRow).bind('change', function() { sc_form__tmp_causa_egreso_id_onchange(this, iSeqRow) });
  $('#id_sc_field_tipo_egreso' + iSeqRow).bind('blur', function() { sc_form__tmp_causa_egreso_tipo_egreso_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_form__tmp_causa_egreso_tipo_egreso_onchange(this, iSeqRow) })
                                         .bind('click', function() { sc_form__tmp_causa_egreso_tipo_egreso_onclick(this, iSeqRow) })
                                         .bind('focus', function() { sc_form__tmp_causa_egreso_tipo_egreso_onfocus(this, iSeqRow) });
  $('#id_sc_field_total' + iSeqRow).bind('blur', function() { sc_form__tmp_causa_egreso_total_onblur(this, iSeqRow) })
                                   .bind('change', function() { sc_form__tmp_causa_egreso_total_onchange(this, iSeqRow) })
                                   .bind('focus', function() { sc_form__tmp_causa_egreso_total_onfocus(this, iSeqRow) });
  $('#id_sc_field_observacion' + iSeqRow).bind('blur', function() { sc_form__tmp_causa_egreso_observacion_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_form__tmp_causa_egreso_observacion_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_form__tmp_causa_egreso_observacion_onfocus(this, iSeqRow) });
  $('#id_sc_field_subcentro' + iSeqRow).bind('blur', function() { sc_form__tmp_causa_egreso_subcentro_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_form__tmp_causa_egreso_subcentro_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_form__tmp_causa_egreso_subcentro_onfocus(this, iSeqRow) });
  $('#id_sc_field_sede' + iSeqRow).bind('blur', function() { sc_form__tmp_causa_egreso_sede_onblur(this, iSeqRow) })
                                  .bind('change', function() { sc_form__tmp_causa_egreso_sede_onchange(this, iSeqRow) })
                                  .bind('focus', function() { sc_form__tmp_causa_egreso_sede_onfocus(this, iSeqRow) });
  $('#id_sc_field_mov_dinamico' + iSeqRow).bind('blur', function() { sc_form__tmp_causa_egreso_mov_dinamico_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_form__tmp_causa_egreso_mov_dinamico_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_form__tmp_causa_egreso_mov_dinamico_onfocus(this, iSeqRow) });
  $('#id_sc_field_tercero' + iSeqRow).bind('blur', function() { sc_form__tmp_causa_egreso_tercero_onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_form__tmp_causa_egreso_tercero_onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_form__tmp_causa_egreso_tercero_onfocus(this, iSeqRow) });
  $('#id_sc_field_tercero_2' + iSeqRow).bind('blur', function() { sc_form__tmp_causa_egreso_tercero_2_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_form__tmp_causa_egreso_tercero_2_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_form__tmp_causa_egreso_tercero_2_onfocus(this, iSeqRow) });
  $('#id_sc_field_cant' + iSeqRow).bind('blur', function() { sc_form__tmp_causa_egreso_cant_onblur(this, iSeqRow) })
                                  .bind('change', function() { sc_form__tmp_causa_egreso_cant_onchange(this, iSeqRow) })
                                  .bind('focus', function() { sc_form__tmp_causa_egreso_cant_onfocus(this, iSeqRow) });
  $('#id_sc_field_subtotal' + iSeqRow).bind('blur', function() { sc_form__tmp_causa_egreso_subtotal_onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_form__tmp_causa_egreso_subtotal_onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_form__tmp_causa_egreso_subtotal_onfocus(this, iSeqRow) });
  $('#id_sc_field_iva' + iSeqRow).bind('blur', function() { sc_form__tmp_causa_egreso_iva_onblur(this, iSeqRow) })
                                 .bind('change', function() { sc_form__tmp_causa_egreso_iva_onchange(this, iSeqRow) })
                                 .bind('focus', function() { sc_form__tmp_causa_egreso_iva_onfocus(this, iSeqRow) });
  $('#id_sc_field_retefuente' + iSeqRow).bind('blur', function() { sc_form__tmp_causa_egreso_retefuente_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_form__tmp_causa_egreso_retefuente_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_form__tmp_causa_egreso_retefuente_onfocus(this, iSeqRow) });
  $('#id_sc_field_reteiva' + iSeqRow).bind('blur', function() { sc_form__tmp_causa_egreso_reteiva_onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_form__tmp_causa_egreso_reteiva_onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_form__tmp_causa_egreso_reteiva_onfocus(this, iSeqRow) });
  $('#id_sc_field_reteica' + iSeqRow).bind('blur', function() { sc_form__tmp_causa_egreso_reteica_onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_form__tmp_causa_egreso_reteica_onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_form__tmp_causa_egreso_reteica_onfocus(this, iSeqRow) });
  $('#id_sc_field_tipo_cuenta' + iSeqRow).bind('blur', function() { sc_form__tmp_causa_egreso_tipo_cuenta_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_form__tmp_causa_egreso_tipo_cuenta_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_form__tmp_causa_egreso_tipo_cuenta_onfocus(this, iSeqRow) });
  $('#id_sc_field_cuentas_banc' + iSeqRow).bind('blur', function() { sc_form__tmp_causa_egreso_cuentas_banc_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_form__tmp_causa_egreso_cuentas_banc_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_form__tmp_causa_egreso_cuentas_banc_onfocus(this, iSeqRow) });
  $('#id_sc_field_fecha' + iSeqRow).bind('blur', function() { sc_form__tmp_causa_egreso_fecha_onblur(this, iSeqRow) })
                                   .bind('change', function() { sc_form__tmp_causa_egreso_fecha_onchange(this, iSeqRow) })
                                   .bind('focus', function() { sc_form__tmp_causa_egreso_fecha_onfocus(this, iSeqRow) });
  $('#id_sc_field_serial' + iSeqRow).bind('blur', function() { sc_form__tmp_causa_egreso_serial_onblur(this, iSeqRow) })
                                    .bind('change', function() { sc_form__tmp_causa_egreso_serial_onchange(this, iSeqRow) })
                                    .bind('focus', function() { sc_form__tmp_causa_egreso_serial_onfocus(this, iSeqRow) });
  $('#id_sc_field_estado' + iSeqRow).bind('blur', function() { sc_form__tmp_causa_egreso_estado_onblur(this, iSeqRow) })
                                    .bind('change', function() { sc_form__tmp_causa_egreso_estado_onchange(this, iSeqRow) })
                                    .bind('focus', function() { sc_form__tmp_causa_egreso_estado_onfocus(this, iSeqRow) });
  $('#id_sc_field_total_debito' + iSeqRow).bind('blur', function() { sc_form__tmp_causa_egreso_total_debito_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_form__tmp_causa_egreso_total_debito_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_form__tmp_causa_egreso_total_debito_onfocus(this, iSeqRow) });
  $('#id_sc_field_total_credito' + iSeqRow).bind('blur', function() { sc_form__tmp_causa_egreso_total_credito_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_form__tmp_causa_egreso_total_credito_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_form__tmp_causa_egreso_total_credito_onfocus(this, iSeqRow) });
  $('#id_sc_field_idegreso' + iSeqRow).bind('change', function() { sc_form__tmp_causa_egreso_idegreso_onchange(this, iSeqRow) });
  $('#id_sc_field_usuario' + iSeqRow).bind('change', function() { sc_form__tmp_causa_egreso_usuario_onchange(this, iSeqRow) });
  $('#id_sc_field_caja_egreso' + iSeqRow).bind('blur', function() { sc_form__tmp_causa_egreso_caja_egreso_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_form__tmp_causa_egreso_caja_egreso_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_form__tmp_causa_egreso_caja_egreso_onfocus(this, iSeqRow) });
  $('#id_sc_field_cuenta_caja_menor' + iSeqRow).bind('change', function() { sc_form__tmp_causa_egreso_cuenta_caja_menor_onchange(this, iSeqRow) });
  $('#id_sc_field_det' + iSeqRow).bind('blur', function() { sc_form__tmp_causa_egreso_det_onblur(this, iSeqRow) })
                                 .bind('change', function() { sc_form__tmp_causa_egreso_det_onchange(this, iSeqRow) })
                                 .bind('focus', function() { sc_form__tmp_causa_egreso_det_onfocus(this, iSeqRow) });
  $('#id_sc_field_det_cont' + iSeqRow).bind('blur', function() { sc_form__tmp_causa_egreso_det_cont_onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_form__tmp_causa_egreso_det_cont_onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_form__tmp_causa_egreso_det_cont_onfocus(this, iSeqRow) });
  $('.sc-ui-radio-tipo_egreso' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
} // scJQEventsAdd

function sc_form__tmp_causa_egreso_id_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form__tmp_causa_egreso_tipo_egreso_onblur(oThis, iSeqRow) {
  do_ajax_form__tmp_causa_egreso_validate_tipo_egreso();
  scCssBlur(oThis);
}

function sc_form__tmp_causa_egreso_tipo_egreso_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form__tmp_causa_egreso_tipo_egreso_onclick(oThis, iSeqRow) {
  do_ajax_form__tmp_causa_egreso_event_tipo_egreso_onclick();
}

function sc_form__tmp_causa_egreso_tipo_egreso_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form__tmp_causa_egreso_total_onblur(oThis, iSeqRow) {
  do_ajax_form__tmp_causa_egreso_validate_total();
  scCssBlur(oThis);
}

function sc_form__tmp_causa_egreso_total_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form__tmp_causa_egreso_total_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form__tmp_causa_egreso_observacion_onblur(oThis, iSeqRow) {
  do_ajax_form__tmp_causa_egreso_validate_observacion();
  scCssBlur(oThis);
}

function sc_form__tmp_causa_egreso_observacion_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form__tmp_causa_egreso_observacion_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form__tmp_causa_egreso_subcentro_onblur(oThis, iSeqRow) {
  do_ajax_form__tmp_causa_egreso_validate_subcentro();
  scCssBlur(oThis);
}

function sc_form__tmp_causa_egreso_subcentro_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_form__tmp_causa_egreso_event_subcentro_onchange();
}

function sc_form__tmp_causa_egreso_subcentro_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form__tmp_causa_egreso_sede_onblur(oThis, iSeqRow) {
  do_ajax_form__tmp_causa_egreso_validate_sede();
  scCssBlur(oThis);
}

function sc_form__tmp_causa_egreso_sede_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form__tmp_causa_egreso_sede_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form__tmp_causa_egreso_mov_dinamico_onblur(oThis, iSeqRow) {
  do_ajax_form__tmp_causa_egreso_validate_mov_dinamico();
  scCssBlur(oThis);
}

function sc_form__tmp_causa_egreso_mov_dinamico_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form__tmp_causa_egreso_mov_dinamico_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form__tmp_causa_egreso_tercero_onblur(oThis, iSeqRow) {
  do_ajax_form__tmp_causa_egreso_validate_tercero();
  scCssBlur(oThis);
}

function sc_form__tmp_causa_egreso_tercero_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_form__tmp_causa_egreso_refresh_tercero();
}

function sc_form__tmp_causa_egreso_tercero_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form__tmp_causa_egreso_tercero_2_onblur(oThis, iSeqRow) {
  do_ajax_form__tmp_causa_egreso_validate_tercero_2();
  scCssBlur(oThis);
}

function sc_form__tmp_causa_egreso_tercero_2_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form__tmp_causa_egreso_tercero_2_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form__tmp_causa_egreso_cant_onblur(oThis, iSeqRow) {
  do_ajax_form__tmp_causa_egreso_validate_cant();
  scCssBlur(oThis);
}

function sc_form__tmp_causa_egreso_cant_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form__tmp_causa_egreso_cant_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form__tmp_causa_egreso_subtotal_onblur(oThis, iSeqRow) {
  do_ajax_form__tmp_causa_egreso_validate_subtotal();
  scCssBlur(oThis);
}

function sc_form__tmp_causa_egreso_subtotal_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form__tmp_causa_egreso_subtotal_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form__tmp_causa_egreso_iva_onblur(oThis, iSeqRow) {
  do_ajax_form__tmp_causa_egreso_validate_iva();
  scCssBlur(oThis);
}

function sc_form__tmp_causa_egreso_iva_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form__tmp_causa_egreso_iva_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form__tmp_causa_egreso_retefuente_onblur(oThis, iSeqRow) {
  do_ajax_form__tmp_causa_egreso_validate_retefuente();
  scCssBlur(oThis);
}

function sc_form__tmp_causa_egreso_retefuente_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form__tmp_causa_egreso_retefuente_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form__tmp_causa_egreso_reteiva_onblur(oThis, iSeqRow) {
  do_ajax_form__tmp_causa_egreso_validate_reteiva();
  scCssBlur(oThis);
}

function sc_form__tmp_causa_egreso_reteiva_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form__tmp_causa_egreso_reteiva_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form__tmp_causa_egreso_reteica_onblur(oThis, iSeqRow) {
  do_ajax_form__tmp_causa_egreso_validate_reteica();
  scCssBlur(oThis);
}

function sc_form__tmp_causa_egreso_reteica_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form__tmp_causa_egreso_reteica_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form__tmp_causa_egreso_tipo_cuenta_onblur(oThis, iSeqRow) {
  do_ajax_form__tmp_causa_egreso_validate_tipo_cuenta();
  scCssBlur(oThis);
}

function sc_form__tmp_causa_egreso_tipo_cuenta_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form__tmp_causa_egreso_tipo_cuenta_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form__tmp_causa_egreso_cuentas_banc_onblur(oThis, iSeqRow) {
  do_ajax_form__tmp_causa_egreso_validate_cuentas_banc();
  scCssBlur(oThis);
}

function sc_form__tmp_causa_egreso_cuentas_banc_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form__tmp_causa_egreso_cuentas_banc_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form__tmp_causa_egreso_fecha_onblur(oThis, iSeqRow) {
  do_ajax_form__tmp_causa_egreso_validate_fecha();
  scCssBlur(oThis);
}

function sc_form__tmp_causa_egreso_fecha_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form__tmp_causa_egreso_fecha_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form__tmp_causa_egreso_serial_onblur(oThis, iSeqRow) {
  do_ajax_form__tmp_causa_egreso_validate_serial();
  scCssBlur(oThis);
}

function sc_form__tmp_causa_egreso_serial_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form__tmp_causa_egreso_serial_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form__tmp_causa_egreso_estado_onblur(oThis, iSeqRow) {
  do_ajax_form__tmp_causa_egreso_validate_estado();
  scCssBlur(oThis);
}

function sc_form__tmp_causa_egreso_estado_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form__tmp_causa_egreso_estado_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form__tmp_causa_egreso_total_debito_onblur(oThis, iSeqRow) {
  do_ajax_form__tmp_causa_egreso_validate_total_debito();
  scCssBlur(oThis);
}

function sc_form__tmp_causa_egreso_total_debito_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form__tmp_causa_egreso_total_debito_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form__tmp_causa_egreso_total_credito_onblur(oThis, iSeqRow) {
  do_ajax_form__tmp_causa_egreso_validate_total_credito();
  scCssBlur(oThis);
}

function sc_form__tmp_causa_egreso_total_credito_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form__tmp_causa_egreso_total_credito_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form__tmp_causa_egreso_idegreso_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form__tmp_causa_egreso_usuario_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form__tmp_causa_egreso_caja_egreso_onblur(oThis, iSeqRow) {
  do_ajax_form__tmp_causa_egreso_validate_caja_egreso();
  scCssBlur(oThis);
}

function sc_form__tmp_causa_egreso_caja_egreso_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form__tmp_causa_egreso_caja_egreso_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form__tmp_causa_egreso_cuenta_caja_menor_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form__tmp_causa_egreso_det_onblur(oThis, iSeqRow) {
  do_ajax_form__tmp_causa_egreso_validate_det();
  scCssBlur(oThis);
}

function sc_form__tmp_causa_egreso_det_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form__tmp_causa_egreso_det_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form__tmp_causa_egreso_det_cont_onblur(oThis, iSeqRow) {
  do_ajax_form__tmp_causa_egreso_validate_det_cont();
  scCssBlur(oThis);
}

function sc_form__tmp_causa_egreso_det_cont_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form__tmp_causa_egreso_det_cont_onfocus(oThis, iSeqRow) {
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
	displayChange_field("serial", "", status);
	displayChange_field("fecha", "", status);
	displayChange_field("tipo_egreso", "", status);
	displayChange_field("subcentro", "", status);
	displayChange_field("mov_dinamico", "", status);
	displayChange_field("caja_egreso", "", status);
	displayChange_field("tercero", "", status);
	displayChange_field("cuentas_banc", "", status);
	displayChange_field("tercero_2", "", status);
	displayChange_field("tipo_cuenta", "", status);
	displayChange_field("observacion", "", status);
	displayChange_field("estado", "", status);
	displayChange_field("det_cont", "", status);
	displayChange_field("total_debito", "", status);
	displayChange_field("total_credito", "", status);
}

function displayChange_block_1(status) {
	displayChange_field("cant", "", status);
	displayChange_field("subtotal", "", status);
	displayChange_field("iva", "", status);
	displayChange_field("retefuente", "", status);
	displayChange_field("reteiva", "", status);
	displayChange_field("reteica", "", status);
	displayChange_field("total", "", status);
}

function displayChange_block_2(status) {
	displayChange_field("det", "", status);
	displayChange_field("sede", "", status);
}

function displayChange_row(row, status) {
	displayChange_field_serial(row, status);
	displayChange_field_fecha(row, status);
	displayChange_field_tipo_egreso(row, status);
	displayChange_field_subcentro(row, status);
	displayChange_field_mov_dinamico(row, status);
	displayChange_field_caja_egreso(row, status);
	displayChange_field_tercero(row, status);
	displayChange_field_cuentas_banc(row, status);
	displayChange_field_tercero_2(row, status);
	displayChange_field_tipo_cuenta(row, status);
	displayChange_field_observacion(row, status);
	displayChange_field_estado(row, status);
	displayChange_field_det_cont(row, status);
	displayChange_field_total_debito(row, status);
	displayChange_field_total_credito(row, status);
	displayChange_field_cant(row, status);
	displayChange_field_subtotal(row, status);
	displayChange_field_iva(row, status);
	displayChange_field_retefuente(row, status);
	displayChange_field_reteiva(row, status);
	displayChange_field_reteica(row, status);
	displayChange_field_total(row, status);
	displayChange_field_det(row, status);
	displayChange_field_sede(row, status);
}

function displayChange_field(field, row, status) {
	if ("serial" == field) {
		displayChange_field_serial(row, status);
	}
	if ("fecha" == field) {
		displayChange_field_fecha(row, status);
	}
	if ("tipo_egreso" == field) {
		displayChange_field_tipo_egreso(row, status);
	}
	if ("subcentro" == field) {
		displayChange_field_subcentro(row, status);
	}
	if ("mov_dinamico" == field) {
		displayChange_field_mov_dinamico(row, status);
	}
	if ("caja_egreso" == field) {
		displayChange_field_caja_egreso(row, status);
	}
	if ("tercero" == field) {
		displayChange_field_tercero(row, status);
	}
	if ("cuentas_banc" == field) {
		displayChange_field_cuentas_banc(row, status);
	}
	if ("tercero_2" == field) {
		displayChange_field_tercero_2(row, status);
	}
	if ("tipo_cuenta" == field) {
		displayChange_field_tipo_cuenta(row, status);
	}
	if ("observacion" == field) {
		displayChange_field_observacion(row, status);
	}
	if ("estado" == field) {
		displayChange_field_estado(row, status);
	}
	if ("det_cont" == field) {
		displayChange_field_det_cont(row, status);
	}
	if ("total_debito" == field) {
		displayChange_field_total_debito(row, status);
	}
	if ("total_credito" == field) {
		displayChange_field_total_credito(row, status);
	}
	if ("cant" == field) {
		displayChange_field_cant(row, status);
	}
	if ("subtotal" == field) {
		displayChange_field_subtotal(row, status);
	}
	if ("iva" == field) {
		displayChange_field_iva(row, status);
	}
	if ("retefuente" == field) {
		displayChange_field_retefuente(row, status);
	}
	if ("reteiva" == field) {
		displayChange_field_reteiva(row, status);
	}
	if ("reteica" == field) {
		displayChange_field_reteica(row, status);
	}
	if ("total" == field) {
		displayChange_field_total(row, status);
	}
	if ("det" == field) {
		displayChange_field_det(row, status);
	}
	if ("sede" == field) {
		displayChange_field_sede(row, status);
	}
}

function displayChange_field_serial(row, status) {
}

function displayChange_field_fecha(row, status) {
}

function displayChange_field_tipo_egreso(row, status) {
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

function displayChange_field_mov_dinamico(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_mov_dinamico__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_mov_dinamico" + row).select2("destroy");
		}
		scJQSelect2Add(row, "mov_dinamico");
	}
}

function displayChange_field_caja_egreso(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_caja_egreso__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_caja_egreso" + row).select2("destroy");
		}
		scJQSelect2Add(row, "caja_egreso");
	}
}

function displayChange_field_tercero(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_tercero__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_tercero" + row).select2("destroy");
		}
		scJQSelect2Add(row, "tercero");
	}
}

function displayChange_field_cuentas_banc(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_cuentas_banc__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_cuentas_banc" + row).select2("destroy");
		}
		scJQSelect2Add(row, "cuentas_banc");
	}
}

function displayChange_field_tercero_2(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_tercero_2__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_tercero_2" + row).select2("destroy");
		}
		scJQSelect2Add(row, "tercero_2");
	}
}

function displayChange_field_tipo_cuenta(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_tipo_cuenta__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_tipo_cuenta" + row).select2("destroy");
		}
		scJQSelect2Add(row, "tipo_cuenta");
	}
}

function displayChange_field_observacion(row, status) {
}

function displayChange_field_estado(row, status) {
}

function displayChange_field_det_cont(row, status) {
}

function displayChange_field_total_debito(row, status) {
}

function displayChange_field_total_credito(row, status) {
}

function displayChange_field_cant(row, status) {
}

function displayChange_field_subtotal(row, status) {
}

function displayChange_field_iva(row, status) {
}

function displayChange_field_retefuente(row, status) {
}

function displayChange_field_reteiva(row, status) {
}

function displayChange_field_reteica(row, status) {
}

function displayChange_field_total(row, status) {
}

function displayChange_field_det(row, status) {
	if ("on" == status && typeof $("#nmsc_iframe_liga_form__tmp_det_causa_egr")[0].contentWindow.scRecreateSelect2 === "function") {
		$("#nmsc_iframe_liga_form__tmp_det_causa_egr")[0].contentWindow.scRecreateSelect2();
	}
}

function displayChange_field_sede(row, status) {
}

function scRecreateSelect2() {
	displayChange_field_subcentro("all", "on");
	displayChange_field_mov_dinamico("all", "on");
	displayChange_field_caja_egreso("all", "on");
	displayChange_field_tercero("all", "on");
	displayChange_field_cuentas_banc("all", "on");
	displayChange_field_tercero_2("all", "on");
	displayChange_field_tipo_cuenta("all", "on");
}
function scResetPagesDisplay() {
	$(".sc-form-page").show();
}

function scHidePage(pageNo) {
	$("#id_form__tmp_causa_egreso_form" + pageNo).hide();
}

function scCheckNoPageSelected() {
	if (!$(".sc-form-page").filter(".scTabActive").filter(":visible").length) {
		var inactiveTabs = $(".sc-form-page").filter(".scTabInactive").filter(":visible");
		if (inactiveTabs.length) {
			var tabNo = $(inactiveTabs[0]).attr("id").substr(30);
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
    },
    onClose: function(dateText, inst) {
      setTimeout(function() { do_ajax_form__tmp_causa_egreso_validate_fecha(iSeqRow); }, 200);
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
    dateFormat: "<?php echo $this->jqueryCalendarDtFormat("" . str_replace(array('/', 'aaaa', $_SESSION['scriptcase']['reg_conf']['date_sep']), array('', 'yyyy', ''), $this->field_config['fecha']['date_format']) . "", "" . $_SESSION['scriptcase']['reg_conf']['date_sep'] . ""); ?>",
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
                         $(t).html("<a href=\"javascript:nm_mostra_doc('0', '"+rs2+"', 'form__tmp_causa_egreso')\">"+$('#id_read_on_'+field+iSeqRow).text()+"</a>");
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
  if (null == specificField || "subcentro" == specificField) {
    scJQSelect2Add_subcentro(seqRow);
  }
  if (null == specificField || "mov_dinamico" == specificField) {
    scJQSelect2Add_mov_dinamico(seqRow);
  }
  if (null == specificField || "caja_egreso" == specificField) {
    scJQSelect2Add_caja_egreso(seqRow);
  }
  if (null == specificField || "tercero" == specificField) {
    scJQSelect2Add_tercero(seqRow);
  }
  if (null == specificField || "cuentas_banc" == specificField) {
    scJQSelect2Add_cuentas_banc(seqRow);
  }
  if (null == specificField || "tercero_2" == specificField) {
    scJQSelect2Add_tercero_2(seqRow);
  }
  if (null == specificField || "tipo_cuenta" == specificField) {
    scJQSelect2Add_tipo_cuenta(seqRow);
  }
  if (null == specificField || "cuenta_caja_menor" == specificField) {
    scJQSelect2Add_cuenta_caja_menor(seqRow);
  }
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

function scJQSelect2Add_mov_dinamico(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_mov_dinamico_obj" : "#id_sc_field_mov_dinamico" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_mov_dinamico_obj',
      dropdownCssClass: 'css_mov_dinamico_obj',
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

function scJQSelect2Add_caja_egreso(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_caja_egreso_obj" : "#id_sc_field_caja_egreso" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_caja_egreso_obj',
      dropdownCssClass: 'css_caja_egreso_obj',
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

function scJQSelect2Add_tercero(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_tercero_obj" : "#id_sc_field_tercero" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_tercero_obj',
      dropdownCssClass: 'css_tercero_obj',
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

function scJQSelect2Add_cuentas_banc(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_cuentas_banc_obj" : "#id_sc_field_cuentas_banc" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_cuentas_banc_obj',
      dropdownCssClass: 'css_cuentas_banc_obj',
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

function scJQSelect2Add_tercero_2(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_tercero_2_obj" : "#id_sc_field_tercero_2" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_tercero_2_obj',
      dropdownCssClass: 'css_tercero_2_obj',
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

function scJQSelect2Add_tipo_cuenta(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_tipo_cuenta_obj" : "#id_sc_field_tipo_cuenta" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_tipo_cuenta_obj',
      dropdownCssClass: 'css_tipo_cuenta_obj',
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

function scJQSelect2Add_cuenta_caja_menor(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_cuenta_caja_menor_obj" : "#id_sc_field_cuenta_caja_menor" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_cuenta_caja_menor_obj',
      dropdownCssClass: 'css_cuenta_caja_menor_obj',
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
  setTimeout(function () { if ('function' == typeof displayChange_field_subcentro) { displayChange_field_subcentro(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_mov_dinamico) { displayChange_field_mov_dinamico(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_caja_egreso) { displayChange_field_caja_egreso(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_tercero) { displayChange_field_tercero(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_cuentas_banc) { displayChange_field_cuentas_banc(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_tercero_2) { displayChange_field_tercero_2(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_tipo_cuenta) { displayChange_field_tipo_cuenta(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_cuenta_caja_menor) { displayChange_field_cuenta_caja_menor(iLine, "on"); } }, 150);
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

