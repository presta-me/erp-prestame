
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
  scEventControl_data["documento" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["fecha_mov" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["subcentro" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["mov_dinamico" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["tipo_cuenta" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cuenta_origen" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["tipo_tras" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["numero_cheque" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["saldo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["prefijo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["fecha" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["valor" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["gmf" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["tipo_destino" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cuenta_destino" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["caja_destino" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["observacion" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["estado" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["usuario" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["documento" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["documento" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["fecha_mov" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["fecha_mov" + iSeqRow]["change"]) {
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
  if (scEventControl_data["tipo_cuenta" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tipo_cuenta" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cuenta_origen" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cuenta_origen" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["tipo_tras" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tipo_tras" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["numero_cheque" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["numero_cheque" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["saldo" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["saldo" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["prefijo" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["prefijo" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["fecha" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["fecha" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["valor" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["valor" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["gmf" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["gmf" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["tipo_destino" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tipo_destino" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cuenta_destino" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cuenta_destino" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["caja_destino" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["caja_destino" + iSeqRow]["change"]) {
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
  if (scEventControl_data["usuario" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["usuario" + iSeqRow]["change"]) {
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
  if ("tipo_cuenta" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("cuenta_origen" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("cuenta_destino" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("caja_destino" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("cuenta_destino" + iSeq == fieldName) {
    scEventControl_data[fieldName]["change"]   = true;
    scEventControl_data[fieldName]["original"] = $(oField).val();
    scEventControl_data[fieldName]["calculated"] = $(oField).val();
    return;
  }
  if ("cuenta_origen" + iSeq == fieldName) {
    scEventControl_data[fieldName]["change"]   = true;
    scEventControl_data[fieldName]["original"] = $(oField).val();
    scEventControl_data[fieldName]["calculated"] = $(oField).val();
    return;
  }
  if ("mov_dinamico" + iSeq == fieldName) {
    scEventControl_data[fieldName]["change"]   = true;
    scEventControl_data[fieldName]["original"] = $(oField).val();
    scEventControl_data[fieldName]["calculated"] = $(oField).val();
    return;
  }
  if ("valor" + iSeq == fieldName) {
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
  $('#id_sc_field_id' + iSeqRow).bind('change', function() { sc_form_traslados_dinero_id_onchange(this, iSeqRow) });
  $('#id_sc_field_subcentro' + iSeqRow).bind('blur', function() { sc_form_traslados_dinero_subcentro_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_form_traslados_dinero_subcentro_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_traslados_dinero_subcentro_onfocus(this, iSeqRow) });
  $('#id_sc_field_mov_dinamico' + iSeqRow).bind('blur', function() { sc_form_traslados_dinero_mov_dinamico_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_form_traslados_dinero_mov_dinamico_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_traslados_dinero_mov_dinamico_onfocus(this, iSeqRow) });
  $('#id_sc_field_cuenta_origen' + iSeqRow).bind('blur', function() { sc_form_traslados_dinero_cuenta_origen_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_form_traslados_dinero_cuenta_origen_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_form_traslados_dinero_cuenta_origen_onfocus(this, iSeqRow) });
  $('#id_sc_field_prefijo' + iSeqRow).bind('blur', function() { sc_form_traslados_dinero_prefijo_onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_form_traslados_dinero_prefijo_onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_traslados_dinero_prefijo_onfocus(this, iSeqRow) });
  $('#id_sc_field_valor' + iSeqRow).bind('blur', function() { sc_form_traslados_dinero_valor_onblur(this, iSeqRow) })
                                   .bind('change', function() { sc_form_traslados_dinero_valor_onchange(this, iSeqRow) })
                                   .bind('focus', function() { sc_form_traslados_dinero_valor_onfocus(this, iSeqRow) });
  $('#id_sc_field_cuenta_destino' + iSeqRow).bind('blur', function() { sc_form_traslados_dinero_cuenta_destino_onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_form_traslados_dinero_cuenta_destino_onchange(this, iSeqRow) })
                                            .bind('focus', function() { sc_form_traslados_dinero_cuenta_destino_onfocus(this, iSeqRow) });
  $('#id_sc_field_observacion' + iSeqRow).bind('blur', function() { sc_form_traslados_dinero_observacion_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_form_traslados_dinero_observacion_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_traslados_dinero_observacion_onfocus(this, iSeqRow) });
  $('#id_sc_field_estado' + iSeqRow).bind('blur', function() { sc_form_traslados_dinero_estado_onblur(this, iSeqRow) })
                                    .bind('change', function() { sc_form_traslados_dinero_estado_onchange(this, iSeqRow) })
                                    .bind('focus', function() { sc_form_traslados_dinero_estado_onfocus(this, iSeqRow) });
  $('#id_sc_field_fecha' + iSeqRow).bind('blur', function() { sc_form_traslados_dinero_fecha_onblur(this, iSeqRow) })
                                   .bind('change', function() { sc_form_traslados_dinero_fecha_onchange(this, iSeqRow) })
                                   .bind('focus', function() { sc_form_traslados_dinero_fecha_onfocus(this, iSeqRow) });
  $('#id_sc_field_fecha_hora' + iSeqRow).bind('blur', function() { sc_form_traslados_dinero_fecha_hora_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_form_traslados_dinero_fecha_hora_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_traslados_dinero_fecha_hora_onfocus(this, iSeqRow) });
  $('#id_sc_field_fecha_mov' + iSeqRow).bind('blur', function() { sc_form_traslados_dinero_fecha_mov_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_form_traslados_dinero_fecha_mov_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_traslados_dinero_fecha_mov_onfocus(this, iSeqRow) });
  $('#id_sc_field_usuario' + iSeqRow).bind('blur', function() { sc_form_traslados_dinero_usuario_onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_form_traslados_dinero_usuario_onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_traslados_dinero_usuario_onfocus(this, iSeqRow) });
  $('#id_sc_field_tipo_cuenta' + iSeqRow).bind('blur', function() { sc_form_traslados_dinero_tipo_cuenta_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_form_traslados_dinero_tipo_cuenta_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_traslados_dinero_tipo_cuenta_onfocus(this, iSeqRow) });
  $('#id_sc_field_documento' + iSeqRow).bind('blur', function() { sc_form_traslados_dinero_documento_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_form_traslados_dinero_documento_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_traslados_dinero_documento_onfocus(this, iSeqRow) });
  $('#id_sc_field_numero_cheque' + iSeqRow).bind('blur', function() { sc_form_traslados_dinero_numero_cheque_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_form_traslados_dinero_numero_cheque_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_form_traslados_dinero_numero_cheque_onfocus(this, iSeqRow) });
  $('#id_sc_field_tipo_tras' + iSeqRow).bind('blur', function() { sc_form_traslados_dinero_tipo_tras_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_form_traslados_dinero_tipo_tras_onchange(this, iSeqRow) })
                                       .bind('click', function() { sc_form_traslados_dinero_tipo_tras_onclick(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_traslados_dinero_tipo_tras_onfocus(this, iSeqRow) });
  $('#id_sc_field_gmf' + iSeqRow).bind('blur', function() { sc_form_traslados_dinero_gmf_onblur(this, iSeqRow) })
                                 .bind('change', function() { sc_form_traslados_dinero_gmf_onchange(this, iSeqRow) })
                                 .bind('focus', function() { sc_form_traslados_dinero_gmf_onfocus(this, iSeqRow) });
  $('#id_sc_field_tipo_destino' + iSeqRow).bind('blur', function() { sc_form_traslados_dinero_tipo_destino_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_form_traslados_dinero_tipo_destino_onchange(this, iSeqRow) })
                                          .bind('click', function() { sc_form_traslados_dinero_tipo_destino_onclick(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_traslados_dinero_tipo_destino_onfocus(this, iSeqRow) });
  $('#id_sc_field_caja_destino' + iSeqRow).bind('blur', function() { sc_form_traslados_dinero_caja_destino_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_form_traslados_dinero_caja_destino_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_traslados_dinero_caja_destino_onfocus(this, iSeqRow) });
  $('#id_sc_field_saldo' + iSeqRow).bind('blur', function() { sc_form_traslados_dinero_saldo_onblur(this, iSeqRow) })
                                   .bind('change', function() { sc_form_traslados_dinero_saldo_onchange(this, iSeqRow) })
                                   .bind('focus', function() { sc_form_traslados_dinero_saldo_onfocus(this, iSeqRow) });
  $('.sc-ui-radio-tipo_tras' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-radio-tipo_destino' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
} // scJQEventsAdd

function sc_form_traslados_dinero_id_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_traslados_dinero_subcentro_onblur(oThis, iSeqRow) {
  do_ajax_form_traslados_dinero_validate_subcentro();
  scCssBlur(oThis);
}

function sc_form_traslados_dinero_subcentro_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_form_traslados_dinero_refresh_subcentro();
}

function sc_form_traslados_dinero_subcentro_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_traslados_dinero_mov_dinamico_onblur(oThis, iSeqRow) {
  do_ajax_form_traslados_dinero_validate_mov_dinamico();
  scCssBlur(oThis);
}

function sc_form_traslados_dinero_mov_dinamico_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_form_traslados_dinero_event_mov_dinamico_onchange();
}

function sc_form_traslados_dinero_mov_dinamico_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_traslados_dinero_cuenta_origen_onblur(oThis, iSeqRow) {
  do_ajax_form_traslados_dinero_validate_cuenta_origen();
  scCssBlur(oThis);
}

function sc_form_traslados_dinero_cuenta_origen_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_form_traslados_dinero_event_cuenta_origen_onchange();
}

function sc_form_traslados_dinero_cuenta_origen_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_traslados_dinero_prefijo_onblur(oThis, iSeqRow) {
  do_ajax_form_traslados_dinero_validate_prefijo();
  scCssBlur(oThis);
}

function sc_form_traslados_dinero_prefijo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_traslados_dinero_prefijo_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_traslados_dinero_valor_onblur(oThis, iSeqRow) {
  do_ajax_form_traslados_dinero_validate_valor();
  scCssBlur(oThis);
}

function sc_form_traslados_dinero_valor_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_form_traslados_dinero_event_valor_onchange();
}

function sc_form_traslados_dinero_valor_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_traslados_dinero_cuenta_destino_onblur(oThis, iSeqRow) {
  do_ajax_form_traslados_dinero_validate_cuenta_destino();
  scCssBlur(oThis);
}

function sc_form_traslados_dinero_cuenta_destino_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_form_traslados_dinero_event_cuenta_destino_onchange();
}

function sc_form_traslados_dinero_cuenta_destino_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_traslados_dinero_observacion_onblur(oThis, iSeqRow) {
  do_ajax_form_traslados_dinero_validate_observacion();
  scCssBlur(oThis);
}

function sc_form_traslados_dinero_observacion_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_traslados_dinero_observacion_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_traslados_dinero_estado_onblur(oThis, iSeqRow) {
  do_ajax_form_traslados_dinero_validate_estado();
  scCssBlur(oThis);
}

function sc_form_traslados_dinero_estado_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_traslados_dinero_estado_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_traslados_dinero_fecha_onblur(oThis, iSeqRow) {
  do_ajax_form_traslados_dinero_validate_fecha();
  scCssBlur(oThis);
}

function sc_form_traslados_dinero_fecha_hora_onblur(oThis, iSeqRow) {
  do_ajax_form_traslados_dinero_validate_fecha();
  scCssBlur(oThis);
}

function sc_form_traslados_dinero_fecha_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_traslados_dinero_fecha_hora_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_traslados_dinero_fecha_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_traslados_dinero_fecha_hora_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_traslados_dinero_fecha_mov_onblur(oThis, iSeqRow) {
  do_ajax_form_traslados_dinero_validate_fecha_mov();
  scCssBlur(oThis);
}

function sc_form_traslados_dinero_fecha_mov_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_traslados_dinero_fecha_mov_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_traslados_dinero_usuario_onblur(oThis, iSeqRow) {
  do_ajax_form_traslados_dinero_validate_usuario();
  scCssBlur(oThis);
}

function sc_form_traslados_dinero_usuario_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_traslados_dinero_usuario_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_traslados_dinero_tipo_cuenta_onblur(oThis, iSeqRow) {
  do_ajax_form_traslados_dinero_validate_tipo_cuenta();
  scCssBlur(oThis);
}

function sc_form_traslados_dinero_tipo_cuenta_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_traslados_dinero_tipo_cuenta_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_traslados_dinero_documento_onblur(oThis, iSeqRow) {
  do_ajax_form_traslados_dinero_validate_documento();
  scCssBlur(oThis);
}

function sc_form_traslados_dinero_documento_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_traslados_dinero_documento_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_traslados_dinero_numero_cheque_onblur(oThis, iSeqRow) {
  do_ajax_form_traslados_dinero_validate_numero_cheque();
  scCssBlur(oThis);
}

function sc_form_traslados_dinero_numero_cheque_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_traslados_dinero_numero_cheque_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_traslados_dinero_tipo_tras_onblur(oThis, iSeqRow) {
  do_ajax_form_traslados_dinero_validate_tipo_tras();
  scCssBlur(oThis);
}

function sc_form_traslados_dinero_tipo_tras_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_traslados_dinero_tipo_tras_onclick(oThis, iSeqRow) {
  do_ajax_form_traslados_dinero_event_tipo_tras_onclick();
}

function sc_form_traslados_dinero_tipo_tras_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_traslados_dinero_gmf_onblur(oThis, iSeqRow) {
  do_ajax_form_traslados_dinero_validate_gmf();
  scCssBlur(oThis);
}

function sc_form_traslados_dinero_gmf_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_traslados_dinero_gmf_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_traslados_dinero_tipo_destino_onblur(oThis, iSeqRow) {
  do_ajax_form_traslados_dinero_validate_tipo_destino();
  scCssBlur(oThis);
}

function sc_form_traslados_dinero_tipo_destino_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_traslados_dinero_tipo_destino_onclick(oThis, iSeqRow) {
  do_ajax_form_traslados_dinero_event_tipo_destino_onclick();
}

function sc_form_traslados_dinero_tipo_destino_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_traslados_dinero_caja_destino_onblur(oThis, iSeqRow) {
  do_ajax_form_traslados_dinero_validate_caja_destino();
  scCssBlur(oThis);
}

function sc_form_traslados_dinero_caja_destino_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_traslados_dinero_caja_destino_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_traslados_dinero_saldo_onblur(oThis, iSeqRow) {
  do_ajax_form_traslados_dinero_validate_saldo();
  scCssBlur(oThis);
}

function sc_form_traslados_dinero_saldo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_traslados_dinero_saldo_onfocus(oThis, iSeqRow) {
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
	displayChange_field("documento", "", status);
	displayChange_field("fecha_mov", "", status);
	displayChange_field("subcentro", "", status);
	displayChange_field("mov_dinamico", "", status);
	displayChange_field("tipo_cuenta", "", status);
	displayChange_field("cuenta_origen", "", status);
	displayChange_field("tipo_tras", "", status);
	displayChange_field("numero_cheque", "", status);
	displayChange_field("saldo", "", status);
	displayChange_field("prefijo", "", status);
	displayChange_field("fecha", "", status);
}

function displayChange_block_1(status) {
	displayChange_field("valor", "", status);
	displayChange_field("gmf", "", status);
}

function displayChange_block_2(status) {
	displayChange_field("tipo_destino", "", status);
	displayChange_field("cuenta_destino", "", status);
	displayChange_field("caja_destino", "", status);
	displayChange_field("observacion", "", status);
	displayChange_field("estado", "", status);
	displayChange_field("usuario", "", status);
}

function displayChange_row(row, status) {
	displayChange_field_documento(row, status);
	displayChange_field_fecha_mov(row, status);
	displayChange_field_subcentro(row, status);
	displayChange_field_mov_dinamico(row, status);
	displayChange_field_tipo_cuenta(row, status);
	displayChange_field_cuenta_origen(row, status);
	displayChange_field_tipo_tras(row, status);
	displayChange_field_numero_cheque(row, status);
	displayChange_field_saldo(row, status);
	displayChange_field_prefijo(row, status);
	displayChange_field_fecha(row, status);
	displayChange_field_valor(row, status);
	displayChange_field_gmf(row, status);
	displayChange_field_tipo_destino(row, status);
	displayChange_field_cuenta_destino(row, status);
	displayChange_field_caja_destino(row, status);
	displayChange_field_observacion(row, status);
	displayChange_field_estado(row, status);
	displayChange_field_usuario(row, status);
}

function displayChange_field(field, row, status) {
	if ("documento" == field) {
		displayChange_field_documento(row, status);
	}
	if ("fecha_mov" == field) {
		displayChange_field_fecha_mov(row, status);
	}
	if ("subcentro" == field) {
		displayChange_field_subcentro(row, status);
	}
	if ("mov_dinamico" == field) {
		displayChange_field_mov_dinamico(row, status);
	}
	if ("tipo_cuenta" == field) {
		displayChange_field_tipo_cuenta(row, status);
	}
	if ("cuenta_origen" == field) {
		displayChange_field_cuenta_origen(row, status);
	}
	if ("tipo_tras" == field) {
		displayChange_field_tipo_tras(row, status);
	}
	if ("numero_cheque" == field) {
		displayChange_field_numero_cheque(row, status);
	}
	if ("saldo" == field) {
		displayChange_field_saldo(row, status);
	}
	if ("prefijo" == field) {
		displayChange_field_prefijo(row, status);
	}
	if ("fecha" == field) {
		displayChange_field_fecha(row, status);
	}
	if ("valor" == field) {
		displayChange_field_valor(row, status);
	}
	if ("gmf" == field) {
		displayChange_field_gmf(row, status);
	}
	if ("tipo_destino" == field) {
		displayChange_field_tipo_destino(row, status);
	}
	if ("cuenta_destino" == field) {
		displayChange_field_cuenta_destino(row, status);
	}
	if ("caja_destino" == field) {
		displayChange_field_caja_destino(row, status);
	}
	if ("observacion" == field) {
		displayChange_field_observacion(row, status);
	}
	if ("estado" == field) {
		displayChange_field_estado(row, status);
	}
	if ("usuario" == field) {
		displayChange_field_usuario(row, status);
	}
}

function displayChange_field_documento(row, status) {
}

function displayChange_field_fecha_mov(row, status) {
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
}

function displayChange_field_tipo_cuenta(row, status) {
}

function displayChange_field_cuenta_origen(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_cuenta_origen__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_cuenta_origen" + row).select2("destroy");
		}
		scJQSelect2Add(row, "cuenta_origen");
	}
}

function displayChange_field_tipo_tras(row, status) {
}

function displayChange_field_numero_cheque(row, status) {
}

function displayChange_field_saldo(row, status) {
}

function displayChange_field_prefijo(row, status) {
}

function displayChange_field_fecha(row, status) {
}

function displayChange_field_valor(row, status) {
}

function displayChange_field_gmf(row, status) {
}

function displayChange_field_tipo_destino(row, status) {
}

function displayChange_field_cuenta_destino(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_cuenta_destino__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_cuenta_destino" + row).select2("destroy");
		}
		scJQSelect2Add(row, "cuenta_destino");
	}
}

function displayChange_field_caja_destino(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_caja_destino__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_caja_destino" + row).select2("destroy");
		}
		scJQSelect2Add(row, "caja_destino");
	}
}

function displayChange_field_observacion(row, status) {
}

function displayChange_field_estado(row, status) {
}

function displayChange_field_usuario(row, status) {
}

function scRecreateSelect2() {
	displayChange_field_subcentro("all", "on");
	displayChange_field_cuenta_origen("all", "on");
	displayChange_field_cuenta_destino("all", "on");
	displayChange_field_caja_destino("all", "on");
}
function scResetPagesDisplay() {
	$(".sc-form-page").show();
}

function scHidePage(pageNo) {
	$("#id_form_traslados_dinero_form" + pageNo).hide();
}

function scCheckNoPageSelected() {
	if (!$(".sc-form-page").filter(".scTabActive").filter(":visible").length) {
		var inactiveTabs = $(".sc-form-page").filter(".scTabInactive").filter(":visible");
		if (inactiveTabs.length) {
			var tabNo = $(inactiveTabs[0]).attr("id").substr(29);
		}
	}
}
var sc_jq_calendar_value = {};

function scJQCalendarAdd(iSeqRow) {
  $("#id_sc_field_fecha_mov" + iSeqRow).datepicker({
    beforeShow: function(input, inst) {
      var $oField = $(this),
          aParts  = $oField.val().split(" "),
          sTime   = "";
      sc_jq_calendar_value["#id_sc_field_fecha_mov" + iSeqRow] = $oField.val();
    },
    onClose: function(dateText, inst) {
      setTimeout(function() { do_ajax_form_traslados_dinero_validate_fecha_mov(iSeqRow); }, 200);
    },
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
    dateFormat: "<?php echo $this->jqueryCalendarDtFormat("" . str_replace(array('/', 'aaaa', $_SESSION['scriptcase']['reg_conf']['date_sep']), array('', 'yyyy', ''), $this->field_config['fecha_mov']['date_format']) . "", "" . $_SESSION['scriptcase']['reg_conf']['date_sep'] . ""); ?>",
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
                         $(t).html("<a href=\"javascript:nm_mostra_doc('0', '"+rs2+"', 'form_traslados_dinero')\">"+$('#id_read_on_'+field+iSeqRow).text()+"</a>");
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
  if (null == specificField || "cuenta_origen" == specificField) {
    scJQSelect2Add_cuenta_origen(seqRow);
  }
  if (null == specificField || "cuenta_destino" == specificField) {
    scJQSelect2Add_cuenta_destino(seqRow);
  }
  if (null == specificField || "caja_destino" == specificField) {
    scJQSelect2Add_caja_destino(seqRow);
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

function scJQSelect2Add_cuenta_origen(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_cuenta_origen_obj" : "#id_sc_field_cuenta_origen" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_cuenta_origen_obj',
      dropdownCssClass: 'css_cuenta_origen_obj',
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

function scJQSelect2Add_cuenta_destino(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_cuenta_destino_obj" : "#id_sc_field_cuenta_destino" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_cuenta_destino_obj',
      dropdownCssClass: 'css_cuenta_destino_obj',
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

function scJQSelect2Add_caja_destino(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_caja_destino_obj" : "#id_sc_field_caja_destino" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_caja_destino_obj',
      dropdownCssClass: 'css_caja_destino_obj',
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
  setTimeout(function () { if ('function' == typeof displayChange_field_cuenta_origen) { displayChange_field_cuenta_origen(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_cuenta_destino) { displayChange_field_cuenta_destino(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_caja_destino) { displayChange_field_caja_destino(iLine, "on"); } }, 150);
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

