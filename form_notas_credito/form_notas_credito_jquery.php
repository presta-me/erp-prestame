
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
  scEventControl_data["subcentro" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["tercero" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["factura_fuente" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cta_cont_nota" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["observacion" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["afecta_factura" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["concepto_dian" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["valor" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["saldo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["mov_cli" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["tot_debito" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["tot_cre" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["reg" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["det" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["id_factura" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["estado" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["mov_dinamico" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["descripcion" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["prefijo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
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
  if (scEventControl_data["subcentro" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["subcentro" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["tercero" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tercero" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["factura_fuente" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["factura_fuente" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cta_cont_nota" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cta_cont_nota" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["observacion" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["observacion" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["afecta_factura" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["afecta_factura" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["concepto_dian" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["concepto_dian" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["valor" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["valor" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["saldo" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["saldo" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["mov_cli" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["mov_cli" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["tot_debito" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tot_debito" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["tot_cre" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tot_cre" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["reg" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["reg" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["det" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["det" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["id_factura" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["id_factura" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["estado" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["estado" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["mov_dinamico" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["mov_dinamico" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["descripcion" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["descripcion" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["prefijo" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["prefijo" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["tercero" + iSeqRow]["autocomp"]) {
    return true;
  }
  if (scEventControl_data["cta_cont_nota" + iSeqRow]["autocomp"]) {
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
  if ("concepto_dian" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("sede" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("factura_fuente" + iSeq == fieldName) {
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
  if ("tercero" + iSeq == fieldName) {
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
  $('#id_sc_field_idnota' + iSeqRow).bind('change', function() { sc_form_notas_credito_idnota_onchange(this, iSeqRow) });
  $('#id_sc_field_fecha' + iSeqRow).bind('blur', function() { sc_form_notas_credito_fecha_onblur(this, iSeqRow) })
                                   .bind('change', function() { sc_form_notas_credito_fecha_onchange(this, iSeqRow) })
                                   .bind('focus', function() { sc_form_notas_credito_fecha_onfocus(this, iSeqRow) });
  $('#id_sc_field_fecha_hora' + iSeqRow).bind('blur', function() { sc_form_notas_credito_fecha_hora_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_form_notas_credito_fecha_hora_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_notas_credito_fecha_hora_onfocus(this, iSeqRow) });
  $('#id_sc_field_tercero' + iSeqRow).bind('blur', function() { sc_form_notas_credito_tercero_onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_form_notas_credito_tercero_onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_notas_credito_tercero_onfocus(this, iSeqRow) });
  $('#id_sc_field_estado' + iSeqRow).bind('blur', function() { sc_form_notas_credito_estado_onblur(this, iSeqRow) })
                                    .bind('change', function() { sc_form_notas_credito_estado_onchange(this, iSeqRow) })
                                    .bind('focus', function() { sc_form_notas_credito_estado_onfocus(this, iSeqRow) });
  $('#id_sc_field_observacion' + iSeqRow).bind('blur', function() { sc_form_notas_credito_observacion_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_form_notas_credito_observacion_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_notas_credito_observacion_onfocus(this, iSeqRow) });
  $('#id_sc_field_factura_fuente' + iSeqRow).bind('blur', function() { sc_form_notas_credito_factura_fuente_onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_form_notas_credito_factura_fuente_onchange(this, iSeqRow) })
                                            .bind('focus', function() { sc_form_notas_credito_factura_fuente_onfocus(this, iSeqRow) });
  $('#id_sc_field_valor' + iSeqRow).bind('blur', function() { sc_form_notas_credito_valor_onblur(this, iSeqRow) })
                                   .bind('change', function() { sc_form_notas_credito_valor_onchange(this, iSeqRow) })
                                   .bind('focus', function() { sc_form_notas_credito_valor_onfocus(this, iSeqRow) });
  $('#id_sc_field_saldo' + iSeqRow).bind('blur', function() { sc_form_notas_credito_saldo_onblur(this, iSeqRow) })
                                   .bind('change', function() { sc_form_notas_credito_saldo_onchange(this, iSeqRow) })
                                   .bind('focus', function() { sc_form_notas_credito_saldo_onfocus(this, iSeqRow) });
  $('#id_sc_field_usuario' + iSeqRow).bind('change', function() { sc_form_notas_credito_usuario_onchange(this, iSeqRow) });
  $('#id_sc_field_subcentro' + iSeqRow).bind('blur', function() { sc_form_notas_credito_subcentro_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_form_notas_credito_subcentro_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_notas_credito_subcentro_onfocus(this, iSeqRow) });
  $('#id_sc_field_sede' + iSeqRow).bind('change', function() { sc_form_notas_credito_sede_onchange(this, iSeqRow) });
  $('#id_sc_field_mov_dinamico' + iSeqRow).bind('blur', function() { sc_form_notas_credito_mov_dinamico_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_form_notas_credito_mov_dinamico_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_notas_credito_mov_dinamico_onfocus(this, iSeqRow) });
  $('#id_sc_field_descripcion' + iSeqRow).bind('blur', function() { sc_form_notas_credito_descripcion_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_form_notas_credito_descripcion_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_notas_credito_descripcion_onfocus(this, iSeqRow) });
  $('#id_sc_field_serial' + iSeqRow).bind('blur', function() { sc_form_notas_credito_serial_onblur(this, iSeqRow) })
                                    .bind('change', function() { sc_form_notas_credito_serial_onchange(this, iSeqRow) })
                                    .bind('focus', function() { sc_form_notas_credito_serial_onfocus(this, iSeqRow) });
  $('#id_sc_field_prefijo' + iSeqRow).bind('blur', function() { sc_form_notas_credito_prefijo_onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_form_notas_credito_prefijo_onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_notas_credito_prefijo_onfocus(this, iSeqRow) });
  $('#id_sc_field_id_factura' + iSeqRow).bind('blur', function() { sc_form_notas_credito_id_factura_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_form_notas_credito_id_factura_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_notas_credito_id_factura_onfocus(this, iSeqRow) });
  $('#id_sc_field_iddevolucion' + iSeqRow).bind('change', function() { sc_form_notas_credito_iddevolucion_onchange(this, iSeqRow) });
  $('#id_sc_field_id_egreso' + iSeqRow).bind('change', function() { sc_form_notas_credito_id_egreso_onchange(this, iSeqRow) });
  $('#id_sc_field_mov_cli' + iSeqRow).bind('blur', function() { sc_form_notas_credito_mov_cli_onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_form_notas_credito_mov_cli_onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_notas_credito_mov_cli_onfocus(this, iSeqRow) });
  $('#id_sc_field_cta_cont_nota' + iSeqRow).bind('blur', function() { sc_form_notas_credito_cta_cont_nota_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_form_notas_credito_cta_cont_nota_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_form_notas_credito_cta_cont_nota_onfocus(this, iSeqRow) });
  $('#id_sc_field_afecta_factura' + iSeqRow).bind('blur', function() { sc_form_notas_credito_afecta_factura_onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_form_notas_credito_afecta_factura_onchange(this, iSeqRow) })
                                            .bind('click', function() { sc_form_notas_credito_afecta_factura_onclick(this, iSeqRow) })
                                            .bind('focus', function() { sc_form_notas_credito_afecta_factura_onfocus(this, iSeqRow) });
  $('#id_sc_field_tot_debito' + iSeqRow).bind('blur', function() { sc_form_notas_credito_tot_debito_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_form_notas_credito_tot_debito_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_notas_credito_tot_debito_onfocus(this, iSeqRow) });
  $('#id_sc_field_tot_cre' + iSeqRow).bind('blur', function() { sc_form_notas_credito_tot_cre_onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_form_notas_credito_tot_cre_onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_notas_credito_tot_cre_onfocus(this, iSeqRow) });
  $('#id_sc_field_concepto_dian' + iSeqRow).bind('blur', function() { sc_form_notas_credito_concepto_dian_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_form_notas_credito_concepto_dian_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_form_notas_credito_concepto_dian_onfocus(this, iSeqRow) });
  $('#id_sc_field_det' + iSeqRow).bind('blur', function() { sc_form_notas_credito_det_onblur(this, iSeqRow) })
                                 .bind('change', function() { sc_form_notas_credito_det_onchange(this, iSeqRow) })
                                 .bind('focus', function() { sc_form_notas_credito_det_onfocus(this, iSeqRow) });
  $('#id_sc_field_reg' + iSeqRow).bind('blur', function() { sc_form_notas_credito_reg_onblur(this, iSeqRow) })
                                 .bind('change', function() { sc_form_notas_credito_reg_onchange(this, iSeqRow) })
                                 .bind('focus', function() { sc_form_notas_credito_reg_onfocus(this, iSeqRow) });
  $('.sc-ui-checkbox-afecta_factura' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
} // scJQEventsAdd

function sc_form_notas_credito_idnota_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_notas_credito_fecha_onblur(oThis, iSeqRow) {
  do_ajax_form_notas_credito_validate_fecha();
  scCssBlur(oThis);
}

function sc_form_notas_credito_fecha_hora_onblur(oThis, iSeqRow) {
  do_ajax_form_notas_credito_validate_fecha();
  scCssBlur(oThis);
}

function sc_form_notas_credito_fecha_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_notas_credito_fecha_hora_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_notas_credito_fecha_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_notas_credito_fecha_hora_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_notas_credito_tercero_onblur(oThis, iSeqRow) {
  do_ajax_form_notas_credito_validate_tercero();
  scCssBlur(oThis);
}

function sc_form_notas_credito_tercero_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_form_notas_credito_event_tercero_onchange();
}

function sc_form_notas_credito_tercero_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_form_notas_credito_estado_onblur(oThis, iSeqRow) {
  do_ajax_form_notas_credito_validate_estado();
  scCssBlur(oThis);
}

function sc_form_notas_credito_estado_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_notas_credito_estado_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_notas_credito_observacion_onblur(oThis, iSeqRow) {
  do_ajax_form_notas_credito_validate_observacion();
  scCssBlur(oThis);
}

function sc_form_notas_credito_observacion_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_notas_credito_observacion_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_notas_credito_factura_fuente_onblur(oThis, iSeqRow) {
  do_ajax_form_notas_credito_validate_factura_fuente();
  scCssBlur(oThis);
}

function sc_form_notas_credito_factura_fuente_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_form_notas_credito_event_factura_fuente_onchange();
}

function sc_form_notas_credito_factura_fuente_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_notas_credito_valor_onblur(oThis, iSeqRow) {
  do_ajax_form_notas_credito_validate_valor();
  scCssBlur(oThis);
}

function sc_form_notas_credito_valor_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_notas_credito_valor_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_notas_credito_saldo_onblur(oThis, iSeqRow) {
  do_ajax_form_notas_credito_validate_saldo();
  scCssBlur(oThis);
}

function sc_form_notas_credito_saldo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_notas_credito_saldo_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_notas_credito_usuario_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_notas_credito_subcentro_onblur(oThis, iSeqRow) {
  do_ajax_form_notas_credito_validate_subcentro();
  scCssBlur(oThis);
}

function sc_form_notas_credito_subcentro_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_form_notas_credito_event_subcentro_onchange();
}

function sc_form_notas_credito_subcentro_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_notas_credito_sede_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_notas_credito_mov_dinamico_onblur(oThis, iSeqRow) {
  do_ajax_form_notas_credito_validate_mov_dinamico();
  scCssBlur(oThis);
}

function sc_form_notas_credito_mov_dinamico_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_notas_credito_mov_dinamico_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_notas_credito_descripcion_onblur(oThis, iSeqRow) {
  do_ajax_form_notas_credito_validate_descripcion();
  scCssBlur(oThis);
}

function sc_form_notas_credito_descripcion_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_notas_credito_descripcion_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_notas_credito_serial_onblur(oThis, iSeqRow) {
  do_ajax_form_notas_credito_validate_serial();
  scCssBlur(oThis);
}

function sc_form_notas_credito_serial_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_notas_credito_serial_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_notas_credito_prefijo_onblur(oThis, iSeqRow) {
  do_ajax_form_notas_credito_validate_prefijo();
  scCssBlur(oThis);
}

function sc_form_notas_credito_prefijo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_notas_credito_prefijo_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_notas_credito_id_factura_onblur(oThis, iSeqRow) {
  do_ajax_form_notas_credito_validate_id_factura();
  scCssBlur(oThis);
}

function sc_form_notas_credito_id_factura_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_notas_credito_id_factura_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_notas_credito_iddevolucion_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_notas_credito_id_egreso_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_notas_credito_mov_cli_onblur(oThis, iSeqRow) {
  do_ajax_form_notas_credito_validate_mov_cli();
  scCssBlur(oThis);
}

function sc_form_notas_credito_mov_cli_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_notas_credito_mov_cli_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_notas_credito_cta_cont_nota_onblur(oThis, iSeqRow) {
  do_ajax_form_notas_credito_validate_cta_cont_nota();
  scCssBlur(oThis);
}

function sc_form_notas_credito_cta_cont_nota_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_notas_credito_cta_cont_nota_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_form_notas_credito_afecta_factura_onblur(oThis, iSeqRow) {
  do_ajax_form_notas_credito_validate_afecta_factura();
  scCssBlur(oThis);
}

function sc_form_notas_credito_afecta_factura_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_notas_credito_afecta_factura_onclick(oThis, iSeqRow) {
  do_ajax_form_notas_credito_event_afecta_factura_onclick();
}

function sc_form_notas_credito_afecta_factura_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_notas_credito_tot_debito_onblur(oThis, iSeqRow) {
  do_ajax_form_notas_credito_validate_tot_debito();
  scCssBlur(oThis);
}

function sc_form_notas_credito_tot_debito_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_notas_credito_tot_debito_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_notas_credito_tot_cre_onblur(oThis, iSeqRow) {
  do_ajax_form_notas_credito_validate_tot_cre();
  scCssBlur(oThis);
}

function sc_form_notas_credito_tot_cre_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_notas_credito_tot_cre_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_notas_credito_concepto_dian_onblur(oThis, iSeqRow) {
  do_ajax_form_notas_credito_validate_concepto_dian();
  scCssBlur(oThis);
}

function sc_form_notas_credito_concepto_dian_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_notas_credito_concepto_dian_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_notas_credito_det_onblur(oThis, iSeqRow) {
  do_ajax_form_notas_credito_validate_det();
  scCssBlur(oThis);
}

function sc_form_notas_credito_det_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_notas_credito_det_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_notas_credito_reg_onblur(oThis, iSeqRow) {
  do_ajax_form_notas_credito_validate_reg();
  scCssBlur(oThis);
}

function sc_form_notas_credito_reg_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_notas_credito_reg_onfocus(oThis, iSeqRow) {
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
	displayChange_field("serial", "", status);
	displayChange_field("fecha", "", status);
	displayChange_field("subcentro", "", status);
	displayChange_field("tercero", "", status);
	displayChange_field("factura_fuente", "", status);
	displayChange_field("cta_cont_nota", "", status);
	displayChange_field("observacion", "", status);
	displayChange_field("afecta_factura", "", status);
	displayChange_field("concepto_dian", "", status);
	displayChange_field("valor", "", status);
	displayChange_field("saldo", "", status);
	displayChange_field("mov_cli", "", status);
	displayChange_field("tot_debito", "", status);
	displayChange_field("tot_cre", "", status);
	displayChange_field("reg", "", status);
}

function displayChange_block_1(status) {
	displayChange_field("det", "", status);
	displayChange_field("id_factura", "", status);
	displayChange_field("estado", "", status);
	displayChange_field("mov_dinamico", "", status);
	displayChange_field("descripcion", "", status);
	displayChange_field("prefijo", "", status);
}

function displayChange_row(row, status) {
	displayChange_field_serial(row, status);
	displayChange_field_fecha(row, status);
	displayChange_field_subcentro(row, status);
	displayChange_field_tercero(row, status);
	displayChange_field_factura_fuente(row, status);
	displayChange_field_cta_cont_nota(row, status);
	displayChange_field_observacion(row, status);
	displayChange_field_afecta_factura(row, status);
	displayChange_field_concepto_dian(row, status);
	displayChange_field_valor(row, status);
	displayChange_field_saldo(row, status);
	displayChange_field_mov_cli(row, status);
	displayChange_field_tot_debito(row, status);
	displayChange_field_tot_cre(row, status);
	displayChange_field_reg(row, status);
	displayChange_field_det(row, status);
	displayChange_field_id_factura(row, status);
	displayChange_field_estado(row, status);
	displayChange_field_mov_dinamico(row, status);
	displayChange_field_descripcion(row, status);
	displayChange_field_prefijo(row, status);
}

function displayChange_field(field, row, status) {
	if ("serial" == field) {
		displayChange_field_serial(row, status);
	}
	if ("fecha" == field) {
		displayChange_field_fecha(row, status);
	}
	if ("subcentro" == field) {
		displayChange_field_subcentro(row, status);
	}
	if ("tercero" == field) {
		displayChange_field_tercero(row, status);
	}
	if ("factura_fuente" == field) {
		displayChange_field_factura_fuente(row, status);
	}
	if ("cta_cont_nota" == field) {
		displayChange_field_cta_cont_nota(row, status);
	}
	if ("observacion" == field) {
		displayChange_field_observacion(row, status);
	}
	if ("afecta_factura" == field) {
		displayChange_field_afecta_factura(row, status);
	}
	if ("concepto_dian" == field) {
		displayChange_field_concepto_dian(row, status);
	}
	if ("valor" == field) {
		displayChange_field_valor(row, status);
	}
	if ("saldo" == field) {
		displayChange_field_saldo(row, status);
	}
	if ("mov_cli" == field) {
		displayChange_field_mov_cli(row, status);
	}
	if ("tot_debito" == field) {
		displayChange_field_tot_debito(row, status);
	}
	if ("tot_cre" == field) {
		displayChange_field_tot_cre(row, status);
	}
	if ("reg" == field) {
		displayChange_field_reg(row, status);
	}
	if ("det" == field) {
		displayChange_field_det(row, status);
	}
	if ("id_factura" == field) {
		displayChange_field_id_factura(row, status);
	}
	if ("estado" == field) {
		displayChange_field_estado(row, status);
	}
	if ("mov_dinamico" == field) {
		displayChange_field_mov_dinamico(row, status);
	}
	if ("descripcion" == field) {
		displayChange_field_descripcion(row, status);
	}
	if ("prefijo" == field) {
		displayChange_field_prefijo(row, status);
	}
}

function displayChange_field_serial(row, status) {
}

function displayChange_field_fecha(row, status) {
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

function displayChange_field_tercero(row, status) {
}

function displayChange_field_factura_fuente(row, status) {
}

function displayChange_field_cta_cont_nota(row, status) {
}

function displayChange_field_observacion(row, status) {
}

function displayChange_field_afecta_factura(row, status) {
}

function displayChange_field_concepto_dian(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_concepto_dian__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_concepto_dian" + row).select2("destroy");
		}
		scJQSelect2Add(row, "concepto_dian");
	}
}

function displayChange_field_valor(row, status) {
}

function displayChange_field_saldo(row, status) {
}

function displayChange_field_mov_cli(row, status) {
}

function displayChange_field_tot_debito(row, status) {
}

function displayChange_field_tot_cre(row, status) {
}

function displayChange_field_reg(row, status) {
}

function displayChange_field_det(row, status) {
	if ("on" == status && typeof $("#nmsc_iframe_liga_form_ncredito_detalle")[0].contentWindow.scRecreateSelect2 === "function") {
		$("#nmsc_iframe_liga_form_ncredito_detalle")[0].contentWindow.scRecreateSelect2();
	}
}

function displayChange_field_id_factura(row, status) {
}

function displayChange_field_estado(row, status) {
}

function displayChange_field_mov_dinamico(row, status) {
}

function displayChange_field_descripcion(row, status) {
}

function displayChange_field_prefijo(row, status) {
}

function scRecreateSelect2() {
	displayChange_field_subcentro("all", "on");
	displayChange_field_concepto_dian("all", "on");
}
function scResetPagesDisplay() {
	$(".sc-form-page").show();
}

function scHidePage(pageNo) {
	$("#id_form_notas_credito_form" + pageNo).hide();
}

function scCheckNoPageSelected() {
	if (!$(".sc-form-page").filter(".scTabActive").filter(":visible").length) {
		var inactiveTabs = $(".sc-form-page").filter(".scTabInactive").filter(":visible");
		if (inactiveTabs.length) {
			var tabNo = $(inactiveTabs[0]).attr("id").substr(26);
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
      if (2 == aParts.length) {
        sTime = " " + aParts[1];
      }
      if ('' == sTime || ' ' == sTime) {
        sTime = ' <?php echo $this->jqueryCalendarTimeStart($this->field_config['fecha']['date_format']); ?>';
      }
      $oField.datepicker("option", "dateFormat", "<?php echo $this->jqueryCalendarDtFormat("" . str_replace(array('/', 'aaaa', 'hh', 'ii', 'ss', ':', ';', $_SESSION['scriptcase']['reg_conf']['date_sep'], $_SESSION['scriptcase']['reg_conf']['time_sep']), array('', 'yyyy', '','','', '', '', '', ''), $this->field_config['fecha']['date_format']) . "", "" . $_SESSION['scriptcase']['reg_conf']['date_sep'] . ""); ?>" + sTime);
    },
    onClose: function(dateText, inst) {
      do_ajax_form_notas_credito_validate_fecha(iSeqRow);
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
                         $(t).html("<a href=\"javascript:nm_mostra_doc('0', '"+rs2+"', 'form_notas_credito')\">"+$('#id_read_on_'+field+iSeqRow).text()+"</a>");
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
  if (null == specificField || "concepto_dian" == specificField) {
    scJQSelect2Add_concepto_dian(seqRow);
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

function scJQSelect2Add_concepto_dian(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_concepto_dian_obj" : "#id_sc_field_concepto_dian" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_concepto_dian_obj',
      dropdownCssClass: 'css_concepto_dian_obj',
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
  setTimeout(function () { if ('function' == typeof displayChange_field_concepto_dian) { displayChange_field_concepto_dian(iLine, "on"); } }, 150);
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

