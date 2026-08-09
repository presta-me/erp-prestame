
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
  scEventControl_data["fecha_asiento" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["idpuccta" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["observacion" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["debito" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["credito" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["centro_costo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["tercero" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["consecutivo_tipo_mov" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["fuente_contable" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["tipo_puc" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["subcentro" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["bandera_cierre" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["valor_iva" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["valor_rete" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["por_reteiva" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["bases" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["observ_edicion" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["usuario" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["fecha_edicion" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["anulacion" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cuenta" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["iddocumento" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["tipo_movimiento" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["fecha_asiento" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["fecha_asiento" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["idpuccta" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["idpuccta" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["observacion" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["observacion" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["debito" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["debito" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["credito" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["credito" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["centro_costo" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["centro_costo" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["tercero" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tercero" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["consecutivo_tipo_mov" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["consecutivo_tipo_mov" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["fuente_contable" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["fuente_contable" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["tipo_puc" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tipo_puc" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["subcentro" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["subcentro" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["bandera_cierre" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["bandera_cierre" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["valor_iva" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["valor_iva" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["valor_rete" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["valor_rete" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["por_reteiva" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["por_reteiva" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["bases" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["bases" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["observ_edicion" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["observ_edicion" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["usuario" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["usuario" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["fecha_edicion" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["fecha_edicion" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["anulacion" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["anulacion" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cuenta" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cuenta" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["iddocumento" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["iddocumento" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["tipo_movimiento" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tipo_movimiento" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["tercero" + iSeqRow]["autocomp"]) {
    return true;
  }
  if (scEventControl_data["idpuccta" + iSeqRow]["autocomp"]) {
    return true;
  }
  return false;
} // scEventControl_active

function scEventControl_onFocus(oField, iSeq) {
  var fieldId, fieldName;
  fieldId = $(oField).attr("id");
  fieldName = fieldId.substr(12);
  scEventControl_data[fieldName]["blur"] = true;
  if ("centro_costo" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("fuente_contable" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("tipo_puc" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("subcentro" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("valor_iva" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("valor_rete" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("por_reteiva" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("cuenta" + iSeq == fieldName) {
    scEventControl_data[fieldName]["change"]   = true;
    scEventControl_data[fieldName]["original"] = $(oField).val();
    scEventControl_data[fieldName]["calculated"] = $(oField).val();
    return;
  }
  if ("subcentro" + iSeq == fieldName) {
    scEventControl_data[fieldName]["change"]   = true;
    scEventControl_data[fieldName]["original"] = $(oField).val();
    scEventControl_data[fieldName]["calculated"] = $(oField).val();
    return;
  }
  if ("valor_iva" + iSeq == fieldName) {
    scEventControl_data[fieldName]["change"]   = true;
    scEventControl_data[fieldName]["original"] = $(oField).val();
    scEventControl_data[fieldName]["calculated"] = $(oField).val();
    return;
  }
  if ("valor_rete" + iSeq == fieldName) {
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
  $('#id_sc_field_idasiento' + iSeqRow).bind('change', function() { sc_form_asientos_idasiento_onchange(this, iSeqRow) });
  $('#id_sc_field_fecha_asiento' + iSeqRow).bind('blur', function() { sc_form_asientos_fecha_asiento_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_form_asientos_fecha_asiento_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_form_asientos_fecha_asiento_onfocus(this, iSeqRow) });
  $('#id_sc_field_cuenta' + iSeqRow).bind('blur', function() { sc_form_asientos_cuenta_onblur(this, iSeqRow) })
                                    .bind('change', function() { sc_form_asientos_cuenta_onchange(this, iSeqRow) })
                                    .bind('focus', function() { sc_form_asientos_cuenta_onfocus(this, iSeqRow) });
  $('#id_sc_field_observacion' + iSeqRow).bind('blur', function() { sc_form_asientos_observacion_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_form_asientos_observacion_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_asientos_observacion_onfocus(this, iSeqRow) });
  $('#id_sc_field_debito' + iSeqRow).bind('blur', function() { sc_form_asientos_debito_onblur(this, iSeqRow) })
                                    .bind('change', function() { sc_form_asientos_debito_onchange(this, iSeqRow) })
                                    .bind('focus', function() { sc_form_asientos_debito_onfocus(this, iSeqRow) });
  $('#id_sc_field_credito' + iSeqRow).bind('blur', function() { sc_form_asientos_credito_onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_form_asientos_credito_onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_asientos_credito_onfocus(this, iSeqRow) });
  $('#id_sc_field_centro_costo' + iSeqRow).bind('blur', function() { sc_form_asientos_centro_costo_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_form_asientos_centro_costo_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_asientos_centro_costo_onfocus(this, iSeqRow) });
  $('#id_sc_field_tercero' + iSeqRow).bind('blur', function() { sc_form_asientos_tercero_onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_form_asientos_tercero_onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_asientos_tercero_onfocus(this, iSeqRow) });
  $('#id_sc_field_tipo_movimiento' + iSeqRow).bind('blur', function() { sc_form_asientos_tipo_movimiento_onblur(this, iSeqRow) })
                                             .bind('change', function() { sc_form_asientos_tipo_movimiento_onchange(this, iSeqRow) })
                                             .bind('focus', function() { sc_form_asientos_tipo_movimiento_onfocus(this, iSeqRow) });
  $('#id_sc_field_consecutivo_tipo_mov' + iSeqRow).bind('blur', function() { sc_form_asientos_consecutivo_tipo_mov_onblur(this, iSeqRow) })
                                                  .bind('change', function() { sc_form_asientos_consecutivo_tipo_mov_onchange(this, iSeqRow) })
                                                  .bind('focus', function() { sc_form_asientos_consecutivo_tipo_mov_onfocus(this, iSeqRow) });
  $('#id_sc_field_fuente_contable' + iSeqRow).bind('blur', function() { sc_form_asientos_fuente_contable_onblur(this, iSeqRow) })
                                             .bind('change', function() { sc_form_asientos_fuente_contable_onchange(this, iSeqRow) })
                                             .bind('focus', function() { sc_form_asientos_fuente_contable_onfocus(this, iSeqRow) });
  $('#id_sc_field_estado' + iSeqRow).bind('change', function() { sc_form_asientos_estado_onchange(this, iSeqRow) });
  $('#id_sc_field_tipo_puc' + iSeqRow).bind('blur', function() { sc_form_asientos_tipo_puc_onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_form_asientos_tipo_puc_onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_asientos_tipo_puc_onfocus(this, iSeqRow) });
  $('#id_sc_field_subcentro' + iSeqRow).bind('blur', function() { sc_form_asientos_subcentro_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_form_asientos_subcentro_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_asientos_subcentro_onfocus(this, iSeqRow) });
  $('#id_sc_field_anulacion' + iSeqRow).bind('blur', function() { sc_form_asientos_anulacion_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_form_asientos_anulacion_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_asientos_anulacion_onfocus(this, iSeqRow) });
  $('#id_sc_field_usuario' + iSeqRow).bind('blur', function() { sc_form_asientos_usuario_onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_form_asientos_usuario_onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_asientos_usuario_onfocus(this, iSeqRow) });
  $('#id_sc_field_valor_iva' + iSeqRow).bind('blur', function() { sc_form_asientos_valor_iva_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_form_asientos_valor_iva_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_asientos_valor_iva_onfocus(this, iSeqRow) });
  $('#id_sc_field_valor_rete' + iSeqRow).bind('blur', function() { sc_form_asientos_valor_rete_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_form_asientos_valor_rete_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_asientos_valor_rete_onfocus(this, iSeqRow) });
  $('#id_sc_field_por_reteica' + iSeqRow).bind('change', function() { sc_form_asientos_por_reteica_onchange(this, iSeqRow) });
  $('#id_sc_field_por_reteiva' + iSeqRow).bind('blur', function() { sc_form_asientos_por_reteiva_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_form_asientos_por_reteiva_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_asientos_por_reteiva_onfocus(this, iSeqRow) });
  $('#id_sc_field_por_cree' + iSeqRow).bind('change', function() { sc_form_asientos_por_cree_onchange(this, iSeqRow) });
  $('#id_sc_field_por_ica' + iSeqRow).bind('change', function() { sc_form_asientos_por_ica_onchange(this, iSeqRow) });
  $('#id_sc_field_bases' + iSeqRow).bind('blur', function() { sc_form_asientos_bases_onblur(this, iSeqRow) })
                                   .bind('change', function() { sc_form_asientos_bases_onchange(this, iSeqRow) })
                                   .bind('focus', function() { sc_form_asientos_bases_onfocus(this, iSeqRow) });
  $('#id_sc_field_bandera_inco' + iSeqRow).bind('change', function() { sc_form_asientos_bandera_inco_onchange(this, iSeqRow) });
  $('#id_sc_field_observ_edicion' + iSeqRow).bind('blur', function() { sc_form_asientos_observ_edicion_onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_form_asientos_observ_edicion_onchange(this, iSeqRow) })
                                            .bind('focus', function() { sc_form_asientos_observ_edicion_onfocus(this, iSeqRow) });
  $('#id_sc_field_bandera_cierre' + iSeqRow).bind('blur', function() { sc_form_asientos_bandera_cierre_onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_form_asientos_bandera_cierre_onchange(this, iSeqRow) })
                                            .bind('focus', function() { sc_form_asientos_bandera_cierre_onfocus(this, iSeqRow) });
  $('#id_sc_field_fecha_edicion' + iSeqRow).bind('blur', function() { sc_form_asientos_fecha_edicion_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_form_asientos_fecha_edicion_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_form_asientos_fecha_edicion_onfocus(this, iSeqRow) });
  $('#id_sc_field_idpuccta' + iSeqRow).bind('blur', function() { sc_form_asientos_idpuccta_onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_form_asientos_idpuccta_onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_asientos_idpuccta_onfocus(this, iSeqRow) });
  $('#id_sc_field_iddocumento' + iSeqRow).bind('blur', function() { sc_form_asientos_iddocumento_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_form_asientos_iddocumento_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_asientos_iddocumento_onfocus(this, iSeqRow) });
} // scJQEventsAdd

function sc_form_asientos_idasiento_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_asientos_fecha_asiento_onblur(oThis, iSeqRow) {
  do_ajax_form_asientos_validate_fecha_asiento();
  scCssBlur(oThis);
}

function sc_form_asientos_fecha_asiento_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_asientos_fecha_asiento_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_asientos_cuenta_onblur(oThis, iSeqRow) {
  do_ajax_form_asientos_validate_cuenta();
  scCssBlur(oThis);
}

function sc_form_asientos_cuenta_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_form_asientos_event_cuenta_onchange();
}

function sc_form_asientos_cuenta_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_asientos_observacion_onblur(oThis, iSeqRow) {
  do_ajax_form_asientos_validate_observacion();
  scCssBlur(oThis);
}

function sc_form_asientos_observacion_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_asientos_observacion_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_asientos_debito_onblur(oThis, iSeqRow) {
  do_ajax_form_asientos_validate_debito();
  scCssBlur(oThis);
}

function sc_form_asientos_debito_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_asientos_debito_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_asientos_credito_onblur(oThis, iSeqRow) {
  do_ajax_form_asientos_validate_credito();
  scCssBlur(oThis);
}

function sc_form_asientos_credito_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_asientos_credito_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_asientos_centro_costo_onblur(oThis, iSeqRow) {
  do_ajax_form_asientos_validate_centro_costo();
  scCssBlur(oThis);
}

function sc_form_asientos_centro_costo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_asientos_centro_costo_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_asientos_tercero_onblur(oThis, iSeqRow) {
  do_ajax_form_asientos_validate_tercero();
  scCssBlur(oThis);
}

function sc_form_asientos_tercero_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_asientos_tercero_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_form_asientos_tipo_movimiento_onblur(oThis, iSeqRow) {
  do_ajax_form_asientos_validate_tipo_movimiento();
  scCssBlur(oThis);
}

function sc_form_asientos_tipo_movimiento_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_asientos_tipo_movimiento_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_asientos_consecutivo_tipo_mov_onblur(oThis, iSeqRow) {
  do_ajax_form_asientos_validate_consecutivo_tipo_mov();
  scCssBlur(oThis);
}

function sc_form_asientos_consecutivo_tipo_mov_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_asientos_consecutivo_tipo_mov_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_asientos_fuente_contable_onblur(oThis, iSeqRow) {
  do_ajax_form_asientos_validate_fuente_contable();
  scCssBlur(oThis);
}

function sc_form_asientos_fuente_contable_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_asientos_fuente_contable_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_asientos_estado_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_asientos_tipo_puc_onblur(oThis, iSeqRow) {
  do_ajax_form_asientos_validate_tipo_puc();
  scCssBlur(oThis);
}

function sc_form_asientos_tipo_puc_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_asientos_tipo_puc_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_asientos_subcentro_onblur(oThis, iSeqRow) {
  do_ajax_form_asientos_validate_subcentro();
  scCssBlur(oThis);
}

function sc_form_asientos_subcentro_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_form_asientos_event_subcentro_onchange();
}

function sc_form_asientos_subcentro_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_asientos_anulacion_onblur(oThis, iSeqRow) {
  do_ajax_form_asientos_validate_anulacion();
  scCssBlur(oThis);
}

function sc_form_asientos_anulacion_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_asientos_anulacion_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_asientos_usuario_onblur(oThis, iSeqRow) {
  do_ajax_form_asientos_validate_usuario();
  scCssBlur(oThis);
}

function sc_form_asientos_usuario_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_asientos_usuario_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_asientos_valor_iva_onblur(oThis, iSeqRow) {
  do_ajax_form_asientos_validate_valor_iva();
  scCssBlur(oThis);
}

function sc_form_asientos_valor_iva_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_form_asientos_event_valor_iva_onchange();
}

function sc_form_asientos_valor_iva_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_asientos_valor_rete_onblur(oThis, iSeqRow) {
  do_ajax_form_asientos_validate_valor_rete();
  scCssBlur(oThis);
}

function sc_form_asientos_valor_rete_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_form_asientos_event_valor_rete_onchange();
}

function sc_form_asientos_valor_rete_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_asientos_por_reteica_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_asientos_por_reteiva_onblur(oThis, iSeqRow) {
  do_ajax_form_asientos_validate_por_reteiva();
  scCssBlur(oThis);
}

function sc_form_asientos_por_reteiva_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_asientos_por_reteiva_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_asientos_por_cree_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_asientos_por_ica_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_asientos_bases_onblur(oThis, iSeqRow) {
  do_ajax_form_asientos_validate_bases();
  scCssBlur(oThis);
}

function sc_form_asientos_bases_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_asientos_bases_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_asientos_bandera_inco_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_asientos_observ_edicion_onblur(oThis, iSeqRow) {
  do_ajax_form_asientos_validate_observ_edicion();
  scCssBlur(oThis);
}

function sc_form_asientos_observ_edicion_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_asientos_observ_edicion_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_asientos_bandera_cierre_onblur(oThis, iSeqRow) {
  do_ajax_form_asientos_validate_bandera_cierre();
  scCssBlur(oThis);
}

function sc_form_asientos_bandera_cierre_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_asientos_bandera_cierre_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_asientos_fecha_edicion_onblur(oThis, iSeqRow) {
  do_ajax_form_asientos_validate_fecha_edicion();
  scCssBlur(oThis);
}

function sc_form_asientos_fecha_edicion_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_asientos_fecha_edicion_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_asientos_idpuccta_onblur(oThis, iSeqRow) {
  do_ajax_form_asientos_validate_idpuccta();
  scCssBlur(oThis);
}

function sc_form_asientos_idpuccta_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_asientos_idpuccta_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_form_asientos_iddocumento_onblur(oThis, iSeqRow) {
  do_ajax_form_asientos_validate_iddocumento();
  scCssBlur(oThis);
}

function sc_form_asientos_iddocumento_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_asientos_iddocumento_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function displayChange_block(block, status) {
	if ("0" == block) {
		displayChange_block_0(status);
	}
}

function displayChange_block_0(status) {
	displayChange_field("fecha_asiento", "", status);
	displayChange_field("idpuccta", "", status);
	displayChange_field("observacion", "", status);
	displayChange_field("debito", "", status);
	displayChange_field("credito", "", status);
	displayChange_field("centro_costo", "", status);
	displayChange_field("tercero", "", status);
	displayChange_field("consecutivo_tipo_mov", "", status);
	displayChange_field("fuente_contable", "", status);
	displayChange_field("tipo_puc", "", status);
	displayChange_field("subcentro", "", status);
	displayChange_field("bandera_cierre", "", status);
	displayChange_field("valor_iva", "", status);
	displayChange_field("valor_rete", "", status);
	displayChange_field("por_reteiva", "", status);
	displayChange_field("bases", "", status);
	displayChange_field("observ_edicion", "", status);
	displayChange_field("usuario", "", status);
	displayChange_field("fecha_edicion", "", status);
	displayChange_field("anulacion", "", status);
	displayChange_field("cuenta", "", status);
	displayChange_field("iddocumento", "", status);
	displayChange_field("tipo_movimiento", "", status);
}

function displayChange_row(row, status) {
	displayChange_field_fecha_asiento(row, status);
	displayChange_field_idpuccta(row, status);
	displayChange_field_observacion(row, status);
	displayChange_field_debito(row, status);
	displayChange_field_credito(row, status);
	displayChange_field_centro_costo(row, status);
	displayChange_field_tercero(row, status);
	displayChange_field_consecutivo_tipo_mov(row, status);
	displayChange_field_fuente_contable(row, status);
	displayChange_field_tipo_puc(row, status);
	displayChange_field_subcentro(row, status);
	displayChange_field_bandera_cierre(row, status);
	displayChange_field_valor_iva(row, status);
	displayChange_field_valor_rete(row, status);
	displayChange_field_por_reteiva(row, status);
	displayChange_field_bases(row, status);
	displayChange_field_observ_edicion(row, status);
	displayChange_field_usuario(row, status);
	displayChange_field_fecha_edicion(row, status);
	displayChange_field_anulacion(row, status);
	displayChange_field_cuenta(row, status);
	displayChange_field_iddocumento(row, status);
	displayChange_field_tipo_movimiento(row, status);
}

function displayChange_field(field, row, status) {
	if ("fecha_asiento" == field) {
		displayChange_field_fecha_asiento(row, status);
	}
	if ("idpuccta" == field) {
		displayChange_field_idpuccta(row, status);
	}
	if ("observacion" == field) {
		displayChange_field_observacion(row, status);
	}
	if ("debito" == field) {
		displayChange_field_debito(row, status);
	}
	if ("credito" == field) {
		displayChange_field_credito(row, status);
	}
	if ("centro_costo" == field) {
		displayChange_field_centro_costo(row, status);
	}
	if ("tercero" == field) {
		displayChange_field_tercero(row, status);
	}
	if ("consecutivo_tipo_mov" == field) {
		displayChange_field_consecutivo_tipo_mov(row, status);
	}
	if ("fuente_contable" == field) {
		displayChange_field_fuente_contable(row, status);
	}
	if ("tipo_puc" == field) {
		displayChange_field_tipo_puc(row, status);
	}
	if ("subcentro" == field) {
		displayChange_field_subcentro(row, status);
	}
	if ("bandera_cierre" == field) {
		displayChange_field_bandera_cierre(row, status);
	}
	if ("valor_iva" == field) {
		displayChange_field_valor_iva(row, status);
	}
	if ("valor_rete" == field) {
		displayChange_field_valor_rete(row, status);
	}
	if ("por_reteiva" == field) {
		displayChange_field_por_reteiva(row, status);
	}
	if ("bases" == field) {
		displayChange_field_bases(row, status);
	}
	if ("observ_edicion" == field) {
		displayChange_field_observ_edicion(row, status);
	}
	if ("usuario" == field) {
		displayChange_field_usuario(row, status);
	}
	if ("fecha_edicion" == field) {
		displayChange_field_fecha_edicion(row, status);
	}
	if ("anulacion" == field) {
		displayChange_field_anulacion(row, status);
	}
	if ("cuenta" == field) {
		displayChange_field_cuenta(row, status);
	}
	if ("iddocumento" == field) {
		displayChange_field_iddocumento(row, status);
	}
	if ("tipo_movimiento" == field) {
		displayChange_field_tipo_movimiento(row, status);
	}
}

function displayChange_field_fecha_asiento(row, status) {
}

function displayChange_field_idpuccta(row, status) {
}

function displayChange_field_observacion(row, status) {
}

function displayChange_field_debito(row, status) {
}

function displayChange_field_credito(row, status) {
}

function displayChange_field_centro_costo(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_centro_costo__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_centro_costo" + row).select2("destroy");
		}
		scJQSelect2Add(row, "centro_costo");
	}
}

function displayChange_field_tercero(row, status) {
}

function displayChange_field_consecutivo_tipo_mov(row, status) {
}

function displayChange_field_fuente_contable(row, status) {
}

function displayChange_field_tipo_puc(row, status) {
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

function displayChange_field_bandera_cierre(row, status) {
}

function displayChange_field_valor_iva(row, status) {
}

function displayChange_field_valor_rete(row, status) {
}

function displayChange_field_por_reteiva(row, status) {
}

function displayChange_field_bases(row, status) {
}

function displayChange_field_observ_edicion(row, status) {
}

function displayChange_field_usuario(row, status) {
}

function displayChange_field_fecha_edicion(row, status) {
}

function displayChange_field_anulacion(row, status) {
}

function displayChange_field_cuenta(row, status) {
}

function displayChange_field_iddocumento(row, status) {
}

function displayChange_field_tipo_movimiento(row, status) {
}

function scRecreateSelect2() {
	displayChange_field_centro_costo("all", "on");
	displayChange_field_subcentro("all", "on");
}
function scResetPagesDisplay() {
	$(".sc-form-page").show();
}

function scHidePage(pageNo) {
	$("#id_form_asientos_form" + pageNo).hide();
}

function scCheckNoPageSelected() {
	if (!$(".sc-form-page").filter(".scTabActive").filter(":visible").length) {
		var inactiveTabs = $(".sc-form-page").filter(".scTabInactive").filter(":visible");
		if (inactiveTabs.length) {
			var tabNo = $(inactiveTabs[0]).attr("id").substr(21);
		}
	}
}
var sc_jq_calendar_value = {};

function scJQCalendarAdd(iSeqRow) {
  $("#id_sc_field_fecha_asiento" + iSeqRow).datepicker({
    beforeShow: function(input, inst) {
      var $oField = $(this),
          aParts  = $oField.val().split(" "),
          sTime   = "";
      sc_jq_calendar_value["#id_sc_field_fecha_asiento" + iSeqRow] = $oField.val();
    },
    onClose: function(dateText, inst) {
      setTimeout(function() { do_ajax_form_asientos_validate_fecha_asiento(iSeqRow); }, 200);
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
    dateFormat: "<?php echo $this->jqueryCalendarDtFormat("" . str_replace(array('/', 'aaaa', $_SESSION['scriptcase']['reg_conf']['date_sep']), array('', 'yyyy', ''), $this->field_config['fecha_asiento']['date_format']) . "", "" . $_SESSION['scriptcase']['reg_conf']['date_sep'] . ""); ?>",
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
                         $(t).html("<a href=\"javascript:nm_mostra_doc('0', '"+rs2+"', 'form_asientos')\">"+$('#id_read_on_'+field+iSeqRow).text()+"</a>");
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
  if (null == specificField || "centro_costo" == specificField) {
    scJQSelect2Add_centro_costo(seqRow);
  }
  if (null == specificField || "subcentro" == specificField) {
    scJQSelect2Add_subcentro(seqRow);
  }
} // scJQSelect2Add

function scJQSelect2Add_centro_costo(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_centro_costo_obj" : "#id_sc_field_centro_costo" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_centro_costo_obj',
      dropdownCssClass: 'css_centro_costo_obj',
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


function scJQElementsAdd(iLine) {
  scJQEventsAdd(iLine);
  scEventControl_init(iLine);
  scJQCalendarAdd(iLine);
  scJQUploadAdd(iLine);
  scJQSelect2Add(iLine);
  setTimeout(function () { if ('function' == typeof displayChange_field_centro_costo) { displayChange_field_centro_costo(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_subcentro) { displayChange_field_subcentro(iLine, "on"); } }, 150);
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

