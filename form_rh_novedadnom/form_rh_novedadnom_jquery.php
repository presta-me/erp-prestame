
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
  scEventControl_data["fnovedad" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["empleado" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["multicentro" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["novedad" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["pagar_nom" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["observ" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["finicio" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["tipo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cant_recurrente" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["descuento" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["fecha_inicio" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["fecha_fin" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cantidad" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["vcuota" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["numcuota" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["vtotal" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["saldonovedad" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["novliquidada" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["diasdinerovaca" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["creada_por" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["factor_in" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["id_hija" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["fnovedad" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["fnovedad" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["empleado" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["empleado" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["multicentro" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["multicentro" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["novedad" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["novedad" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["pagar_nom" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["pagar_nom" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["observ" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["observ" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["finicio" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["finicio" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["tipo" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tipo" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cant_recurrente" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cant_recurrente" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["descuento" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["descuento" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["fecha_inicio" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["fecha_inicio" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["fecha_fin" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["fecha_fin" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cantidad" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cantidad" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["vcuota" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["vcuota" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["numcuota" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["numcuota" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["vtotal" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["vtotal" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["saldonovedad" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["saldonovedad" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["novliquidada" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["novliquidada" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["diasdinerovaca" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["diasdinerovaca" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["creada_por" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["creada_por" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["factor_in" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["factor_in" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["id_hija" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["id_hija" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["empleado" + iSeqRow]["autocomp"]) {
    return true;
  }
  if (scEventControl_data["novedad" + iSeqRow]["autocomp"]) {
    return true;
  }
  return false;
} // scEventControl_active

function scEventControl_onFocus(oField, iSeq) {
  var fieldId, fieldName;
  fieldId = $(oField).attr("id");
  fieldName = fieldId.substr(12);
  scEventControl_data[fieldName]["blur"] = true;
  if ("multicentro" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("pagar_nom" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("descuento" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("cantidad" + iSeq == fieldName) {
    scEventControl_data[fieldName]["change"]   = true;
    scEventControl_data[fieldName]["original"] = $(oField).val();
    scEventControl_data[fieldName]["calculated"] = $(oField).val();
    return;
  }
  if ("empleado" + iSeq == fieldName) {
    scEventControl_data[fieldName]["change"]   = true;
    scEventControl_data[fieldName]["original"] = $(oField).val();
    scEventControl_data[fieldName]["calculated"] = $(oField).val();
    return;
  }
  if ("novedad" + iSeq == fieldName) {
    scEventControl_data[fieldName]["change"]   = true;
    scEventControl_data[fieldName]["original"] = $(oField).val();
    scEventControl_data[fieldName]["calculated"] = $(oField).val();
    return;
  }
  if ("numcuota" + iSeq == fieldName) {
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
  $('#id_sc_field_id_novedadnom' + iSeqRow).bind('change', function() { sc_form_rh_novedadnom_id_novedadnom_onchange(this, iSeqRow) });
  $('#id_sc_field_id_hija' + iSeqRow).bind('blur', function() { sc_form_rh_novedadnom_id_hija_onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_form_rh_novedadnom_id_hija_onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_rh_novedadnom_id_hija_onfocus(this, iSeqRow) });
  $('#id_sc_field_fnovedad' + iSeqRow).bind('blur', function() { sc_form_rh_novedadnom_fnovedad_onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_form_rh_novedadnom_fnovedad_onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_rh_novedadnom_fnovedad_onfocus(this, iSeqRow) });
  $('#id_sc_field_empleado' + iSeqRow).bind('blur', function() { sc_form_rh_novedadnom_empleado_onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_form_rh_novedadnom_empleado_onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_rh_novedadnom_empleado_onfocus(this, iSeqRow) });
  $('#id_sc_field_novedad' + iSeqRow).bind('blur', function() { sc_form_rh_novedadnom_novedad_onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_form_rh_novedadnom_novedad_onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_rh_novedadnom_novedad_onfocus(this, iSeqRow) });
  $('#id_sc_field_tipo' + iSeqRow).bind('blur', function() { sc_form_rh_novedadnom_tipo_onblur(this, iSeqRow) })
                                  .bind('change', function() { sc_form_rh_novedadnom_tipo_onchange(this, iSeqRow) })
                                  .bind('click', function() { sc_form_rh_novedadnom_tipo_onclick(this, iSeqRow) })
                                  .bind('focus', function() { sc_form_rh_novedadnom_tipo_onfocus(this, iSeqRow) });
  $('#id_sc_field_cantidad' + iSeqRow).bind('blur', function() { sc_form_rh_novedadnom_cantidad_onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_form_rh_novedadnom_cantidad_onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_rh_novedadnom_cantidad_onfocus(this, iSeqRow) });
  $('#id_sc_field_valor_dia' + iSeqRow).bind('change', function() { sc_form_rh_novedadnom_valor_dia_onchange(this, iSeqRow) });
  $('#id_sc_field_vcuota' + iSeqRow).bind('blur', function() { sc_form_rh_novedadnom_vcuota_onblur(this, iSeqRow) })
                                    .bind('change', function() { sc_form_rh_novedadnom_vcuota_onchange(this, iSeqRow) })
                                    .bind('focus', function() { sc_form_rh_novedadnom_vcuota_onfocus(this, iSeqRow) });
  $('#id_sc_field_numcuota' + iSeqRow).bind('blur', function() { sc_form_rh_novedadnom_numcuota_onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_form_rh_novedadnom_numcuota_onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_rh_novedadnom_numcuota_onfocus(this, iSeqRow) });
  $('#id_sc_field_vtotal' + iSeqRow).bind('blur', function() { sc_form_rh_novedadnom_vtotal_onblur(this, iSeqRow) })
                                    .bind('change', function() { sc_form_rh_novedadnom_vtotal_onchange(this, iSeqRow) })
                                    .bind('focus', function() { sc_form_rh_novedadnom_vtotal_onfocus(this, iSeqRow) });
  $('#id_sc_field_saldonovedad' + iSeqRow).bind('blur', function() { sc_form_rh_novedadnom_saldonovedad_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_form_rh_novedadnom_saldonovedad_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_rh_novedadnom_saldonovedad_onfocus(this, iSeqRow) });
  $('#id_sc_field_finicio' + iSeqRow).bind('blur', function() { sc_form_rh_novedadnom_finicio_onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_form_rh_novedadnom_finicio_onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_rh_novedadnom_finicio_onfocus(this, iSeqRow) });
  $('#id_sc_field_observ' + iSeqRow).bind('blur', function() { sc_form_rh_novedadnom_observ_onblur(this, iSeqRow) })
                                    .bind('change', function() { sc_form_rh_novedadnom_observ_onchange(this, iSeqRow) })
                                    .bind('focus', function() { sc_form_rh_novedadnom_observ_onfocus(this, iSeqRow) });
  $('#id_sc_field_novliquidada' + iSeqRow).bind('blur', function() { sc_form_rh_novedadnom_novliquidada_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_form_rh_novedadnom_novliquidada_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_rh_novedadnom_novliquidada_onfocus(this, iSeqRow) });
  $('#id_sc_field_diasdinerovaca' + iSeqRow).bind('blur', function() { sc_form_rh_novedadnom_diasdinerovaca_onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_form_rh_novedadnom_diasdinerovaca_onchange(this, iSeqRow) })
                                            .bind('focus', function() { sc_form_rh_novedadnom_diasdinerovaca_onfocus(this, iSeqRow) });
  $('#id_sc_field_descuento' + iSeqRow).bind('blur', function() { sc_form_rh_novedadnom_descuento_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_form_rh_novedadnom_descuento_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_rh_novedadnom_descuento_onfocus(this, iSeqRow) });
  $('#id_sc_field_inca_tipo' + iSeqRow).bind('change', function() { sc_form_rh_novedadnom_inca_tipo_onchange(this, iSeqRow) });
  $('#id_sc_field_factor_in' + iSeqRow).bind('blur', function() { sc_form_rh_novedadnom_factor_in_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_form_rh_novedadnom_factor_in_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_rh_novedadnom_factor_in_onfocus(this, iSeqRow) });
  $('#id_sc_field_creada_por' + iSeqRow).bind('blur', function() { sc_form_rh_novedadnom_creada_por_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_form_rh_novedadnom_creada_por_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_rh_novedadnom_creada_por_onfocus(this, iSeqRow) });
  $('#id_sc_field_idcredito_det' + iSeqRow).bind('change', function() { sc_form_rh_novedadnom_idcredito_det_onchange(this, iSeqRow) });
  $('#id_sc_field_pagar_nom' + iSeqRow).bind('blur', function() { sc_form_rh_novedadnom_pagar_nom_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_form_rh_novedadnom_pagar_nom_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_rh_novedadnom_pagar_nom_onfocus(this, iSeqRow) });
  $('#id_sc_field_cant_recurrente' + iSeqRow).bind('blur', function() { sc_form_rh_novedadnom_cant_recurrente_onblur(this, iSeqRow) })
                                             .bind('change', function() { sc_form_rh_novedadnom_cant_recurrente_onchange(this, iSeqRow) })
                                             .bind('focus', function() { sc_form_rh_novedadnom_cant_recurrente_onfocus(this, iSeqRow) });
  $('#id_sc_field_pago' + iSeqRow).bind('change', function() { sc_form_rh_novedadnom_pago_onchange(this, iSeqRow) });
  $('#id_sc_field_fecha_inicio' + iSeqRow).bind('blur', function() { sc_form_rh_novedadnom_fecha_inicio_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_form_rh_novedadnom_fecha_inicio_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_rh_novedadnom_fecha_inicio_onfocus(this, iSeqRow) });
  $('#id_sc_field_fecha_fin' + iSeqRow).bind('blur', function() { sc_form_rh_novedadnom_fecha_fin_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_form_rh_novedadnom_fecha_fin_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_rh_novedadnom_fecha_fin_onfocus(this, iSeqRow) });
  $('#id_sc_field_hora_inicio' + iSeqRow).bind('change', function() { sc_form_rh_novedadnom_hora_inicio_onchange(this, iSeqRow) });
  $('#id_sc_field_hora_fin' + iSeqRow).bind('change', function() { sc_form_rh_novedadnom_hora_fin_onchange(this, iSeqRow) });
  $('#id_sc_field_nov_recurrente' + iSeqRow).bind('change', function() { sc_form_rh_novedadnom_nov_recurrente_onchange(this, iSeqRow) });
  $('#id_sc_field_multicentro' + iSeqRow).bind('blur', function() { sc_form_rh_novedadnom_multicentro_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_form_rh_novedadnom_multicentro_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_rh_novedadnom_multicentro_onfocus(this, iSeqRow) });
  $('.sc-ui-radio-tipo' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-radio-novliquidada' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-radio-inca_tipo' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
} // scJQEventsAdd

function sc_form_rh_novedadnom_id_novedadnom_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_novedadnom_id_hija_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_novedadnom_validate_id_hija();
  scCssBlur(oThis);
}

function sc_form_rh_novedadnom_id_hija_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_novedadnom_id_hija_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_rh_novedadnom_fnovedad_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_novedadnom_validate_fnovedad();
  scCssBlur(oThis);
}

function sc_form_rh_novedadnom_fnovedad_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_novedadnom_fnovedad_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_rh_novedadnom_empleado_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_novedadnom_validate_empleado();
  scCssBlur(oThis);
}

function sc_form_rh_novedadnom_empleado_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_form_rh_novedadnom_event_empleado_onchange();
}

function sc_form_rh_novedadnom_empleado_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_form_rh_novedadnom_novedad_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_novedadnom_validate_novedad();
  scCssBlur(oThis);
}

function sc_form_rh_novedadnom_novedad_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_form_rh_novedadnom_event_novedad_onchange();
}

function sc_form_rh_novedadnom_novedad_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_form_rh_novedadnom_tipo_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_novedadnom_validate_tipo();
  scCssBlur(oThis);
}

function sc_form_rh_novedadnom_tipo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_novedadnom_tipo_onclick(oThis, iSeqRow) {
  do_ajax_form_rh_novedadnom_event_tipo_onclick();
}

function sc_form_rh_novedadnom_tipo_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_rh_novedadnom_cantidad_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_novedadnom_validate_cantidad();
  scCssBlur(oThis);
}

function sc_form_rh_novedadnom_cantidad_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_form_rh_novedadnom_event_cantidad_onchange();
}

function sc_form_rh_novedadnom_cantidad_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_rh_novedadnom_valor_dia_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_novedadnom_vcuota_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_novedadnom_validate_vcuota();
  scCssBlur(oThis);
}

function sc_form_rh_novedadnom_vcuota_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_novedadnom_vcuota_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_rh_novedadnom_numcuota_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_novedadnom_validate_numcuota();
  scCssBlur(oThis);
}

function sc_form_rh_novedadnom_numcuota_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_form_rh_novedadnom_event_numcuota_onchange();
}

function sc_form_rh_novedadnom_numcuota_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_rh_novedadnom_vtotal_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_novedadnom_validate_vtotal();
  scCssBlur(oThis);
}

function sc_form_rh_novedadnom_vtotal_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_novedadnom_vtotal_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_rh_novedadnom_saldonovedad_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_novedadnom_validate_saldonovedad();
  scCssBlur(oThis);
}

function sc_form_rh_novedadnom_saldonovedad_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_novedadnom_saldonovedad_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_rh_novedadnom_finicio_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_novedadnom_validate_finicio();
  scCssBlur(oThis);
}

function sc_form_rh_novedadnom_finicio_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_novedadnom_finicio_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_rh_novedadnom_observ_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_novedadnom_validate_observ();
  scCssBlur(oThis);
}

function sc_form_rh_novedadnom_observ_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_novedadnom_observ_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_rh_novedadnom_novliquidada_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_novedadnom_validate_novliquidada();
  scCssBlur(oThis);
}

function sc_form_rh_novedadnom_novliquidada_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_novedadnom_novliquidada_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_rh_novedadnom_diasdinerovaca_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_novedadnom_validate_diasdinerovaca();
  scCssBlur(oThis);
}

function sc_form_rh_novedadnom_diasdinerovaca_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_novedadnom_diasdinerovaca_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_rh_novedadnom_descuento_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_novedadnom_validate_descuento();
  scCssBlur(oThis);
}

function sc_form_rh_novedadnom_descuento_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_novedadnom_descuento_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_rh_novedadnom_inca_tipo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_novedadnom_factor_in_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_novedadnom_validate_factor_in();
  scCssBlur(oThis);
}

function sc_form_rh_novedadnom_factor_in_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_novedadnom_factor_in_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_rh_novedadnom_creada_por_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_novedadnom_validate_creada_por();
  scCssBlur(oThis);
}

function sc_form_rh_novedadnom_creada_por_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_novedadnom_creada_por_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_rh_novedadnom_idcredito_det_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_novedadnom_pagar_nom_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_novedadnom_validate_pagar_nom();
  scCssBlur(oThis);
}

function sc_form_rh_novedadnom_pagar_nom_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_novedadnom_pagar_nom_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_rh_novedadnom_cant_recurrente_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_novedadnom_validate_cant_recurrente();
  scCssBlur(oThis);
}

function sc_form_rh_novedadnom_cant_recurrente_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_novedadnom_cant_recurrente_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_rh_novedadnom_pago_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_novedadnom_fecha_inicio_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_novedadnom_validate_fecha_inicio();
  scCssBlur(oThis);
}

function sc_form_rh_novedadnom_fecha_inicio_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_novedadnom_fecha_inicio_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_rh_novedadnom_fecha_fin_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_novedadnom_validate_fecha_fin();
  scCssBlur(oThis);
}

function sc_form_rh_novedadnom_fecha_fin_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_novedadnom_fecha_fin_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_rh_novedadnom_hora_inicio_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_novedadnom_hora_fin_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_novedadnom_nov_recurrente_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_novedadnom_multicentro_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_novedadnom_validate_multicentro();
  scCssBlur(oThis);
}

function sc_form_rh_novedadnom_multicentro_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_novedadnom_multicentro_onfocus(oThis, iSeqRow) {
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
	displayChange_field("fnovedad", "", status);
	displayChange_field("empleado", "", status);
	displayChange_field("multicentro", "", status);
	displayChange_field("novedad", "", status);
	displayChange_field("pagar_nom", "", status);
	displayChange_field("observ", "", status);
	displayChange_field("finicio", "", status);
	displayChange_field("tipo", "", status);
	displayChange_field("cant_recurrente", "", status);
	displayChange_field("descuento", "", status);
}

function displayChange_block_1(status) {
	displayChange_field("fecha_inicio", "", status);
	displayChange_field("fecha_fin", "", status);
}

function displayChange_block_2(status) {
	displayChange_field("cantidad", "", status);
	displayChange_field("vcuota", "", status);
	displayChange_field("numcuota", "", status);
	displayChange_field("vtotal", "", status);
	displayChange_field("saldonovedad", "", status);
	displayChange_field("novliquidada", "", status);
	displayChange_field("diasdinerovaca", "", status);
	displayChange_field("creada_por", "", status);
	displayChange_field("factor_in", "", status);
	displayChange_field("id_hija", "", status);
}

function displayChange_row(row, status) {
	displayChange_field_fnovedad(row, status);
	displayChange_field_empleado(row, status);
	displayChange_field_multicentro(row, status);
	displayChange_field_novedad(row, status);
	displayChange_field_pagar_nom(row, status);
	displayChange_field_observ(row, status);
	displayChange_field_finicio(row, status);
	displayChange_field_tipo(row, status);
	displayChange_field_cant_recurrente(row, status);
	displayChange_field_descuento(row, status);
	displayChange_field_fecha_inicio(row, status);
	displayChange_field_fecha_fin(row, status);
	displayChange_field_cantidad(row, status);
	displayChange_field_vcuota(row, status);
	displayChange_field_numcuota(row, status);
	displayChange_field_vtotal(row, status);
	displayChange_field_saldonovedad(row, status);
	displayChange_field_novliquidada(row, status);
	displayChange_field_diasdinerovaca(row, status);
	displayChange_field_creada_por(row, status);
	displayChange_field_factor_in(row, status);
	displayChange_field_id_hija(row, status);
}

function displayChange_field(field, row, status) {
	if ("fnovedad" == field) {
		displayChange_field_fnovedad(row, status);
	}
	if ("empleado" == field) {
		displayChange_field_empleado(row, status);
	}
	if ("multicentro" == field) {
		displayChange_field_multicentro(row, status);
	}
	if ("novedad" == field) {
		displayChange_field_novedad(row, status);
	}
	if ("pagar_nom" == field) {
		displayChange_field_pagar_nom(row, status);
	}
	if ("observ" == field) {
		displayChange_field_observ(row, status);
	}
	if ("finicio" == field) {
		displayChange_field_finicio(row, status);
	}
	if ("tipo" == field) {
		displayChange_field_tipo(row, status);
	}
	if ("cant_recurrente" == field) {
		displayChange_field_cant_recurrente(row, status);
	}
	if ("descuento" == field) {
		displayChange_field_descuento(row, status);
	}
	if ("fecha_inicio" == field) {
		displayChange_field_fecha_inicio(row, status);
	}
	if ("fecha_fin" == field) {
		displayChange_field_fecha_fin(row, status);
	}
	if ("cantidad" == field) {
		displayChange_field_cantidad(row, status);
	}
	if ("vcuota" == field) {
		displayChange_field_vcuota(row, status);
	}
	if ("numcuota" == field) {
		displayChange_field_numcuota(row, status);
	}
	if ("vtotal" == field) {
		displayChange_field_vtotal(row, status);
	}
	if ("saldonovedad" == field) {
		displayChange_field_saldonovedad(row, status);
	}
	if ("novliquidada" == field) {
		displayChange_field_novliquidada(row, status);
	}
	if ("diasdinerovaca" == field) {
		displayChange_field_diasdinerovaca(row, status);
	}
	if ("creada_por" == field) {
		displayChange_field_creada_por(row, status);
	}
	if ("factor_in" == field) {
		displayChange_field_factor_in(row, status);
	}
	if ("id_hija" == field) {
		displayChange_field_id_hija(row, status);
	}
}

function displayChange_field_fnovedad(row, status) {
}

function displayChange_field_empleado(row, status) {
}

function displayChange_field_multicentro(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_multicentro__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_multicentro" + row).select2("destroy");
		}
		scJQSelect2Add(row, "multicentro");
	}
}

function displayChange_field_novedad(row, status) {
}

function displayChange_field_pagar_nom(row, status) {
}

function displayChange_field_observ(row, status) {
}

function displayChange_field_finicio(row, status) {
}

function displayChange_field_tipo(row, status) {
}

function displayChange_field_cant_recurrente(row, status) {
}

function displayChange_field_descuento(row, status) {
}

function displayChange_field_fecha_inicio(row, status) {
}

function displayChange_field_fecha_fin(row, status) {
}

function displayChange_field_cantidad(row, status) {
}

function displayChange_field_vcuota(row, status) {
}

function displayChange_field_numcuota(row, status) {
}

function displayChange_field_vtotal(row, status) {
}

function displayChange_field_saldonovedad(row, status) {
}

function displayChange_field_novliquidada(row, status) {
}

function displayChange_field_diasdinerovaca(row, status) {
}

function displayChange_field_creada_por(row, status) {
}

function displayChange_field_factor_in(row, status) {
}

function displayChange_field_id_hija(row, status) {
}

function scRecreateSelect2() {
	displayChange_field_multicentro("all", "on");
}
function scResetPagesDisplay() {
	$(".sc-form-page").show();
}

function scHidePage(pageNo) {
	$("#id_form_rh_novedadnom_form" + pageNo).hide();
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
  $("#id_sc_field_finicio" + iSeqRow).datepicker({
    beforeShow: function(input, inst) {
      var $oField = $(this),
          aParts  = $oField.val().split(" "),
          sTime   = "";
      sc_jq_calendar_value["#id_sc_field_finicio" + iSeqRow] = $oField.val();
    },
    onClose: function(dateText, inst) {
      setTimeout(function() { do_ajax_form_rh_novedadnom_validate_finicio(iSeqRow); }, 200);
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
    dateFormat: "<?php echo $this->jqueryCalendarDtFormat("" . str_replace(array('/', 'aaaa', $_SESSION['scriptcase']['reg_conf']['date_sep']), array('', 'yyyy', ''), $this->field_config['finicio']['date_format']) . "", "" . $_SESSION['scriptcase']['reg_conf']['date_sep'] . ""); ?>",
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
  $("#id_sc_field_fecha_inicio" + iSeqRow).datepicker({
    beforeShow: function(input, inst) {
      var $oField = $(this),
          aParts  = $oField.val().split(" "),
          sTime   = "";
      sc_jq_calendar_value["#id_sc_field_fecha_inicio" + iSeqRow] = $oField.val();
    },
    onClose: function(dateText, inst) {
      do_ajax_form_rh_novedadnom_validate_fecha_inicio(iSeqRow);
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
    dateFormat: "<?php echo $this->jqueryCalendarDtFormat("" . str_replace(array('/', 'aaaa', $_SESSION['scriptcase']['reg_conf']['date_sep']), array('', 'yyyy', ''), $this->field_config['fecha_inicio']['date_format']) . "", "" . $_SESSION['scriptcase']['reg_conf']['date_sep'] . ""); ?>",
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
      do_ajax_form_rh_novedadnom_validate_fecha_fin(iSeqRow);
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

var sc_jq_timepicker_value = {};

function scJQTimePickerAdd(iSeqRow) {
  $("#id_sc_field_hora_inicio" + iSeqRow).timepicker({
    beforeShow: function(input, inst) {
      var $oField = $(this),
          aParts  = $oField.val().split(" "),
          sTime   = "";
      sc_jq_timepicker_value["#id_sc_field_hora_inicio" + iSeqRow] = $oField.val();
    },
    onClose: function(dateText, inst) {
      if (sc_jq_timepicker_value["#id_sc_field_hora_inicio" + iSeqRow] != dateText) {
        $("#id_sc_field_hora_inicio" + iSeqRow).trigger('change');
      }
    },
    hourText: "<?php   echo html_entity_decode($this->Ini->Nm_lang['lang_jscr_hour'], ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>",
    minuteText: "<?php echo html_entity_decode($this->Ini->Nm_lang['lang_jscr_mint'], ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>",
    timeSeparator: ":",
  });

  $("#id_sc_field_hora_fin" + iSeqRow).timepicker({
    beforeShow: function(input, inst) {
      var $oField = $(this),
          aParts  = $oField.val().split(" "),
          sTime   = "";
      sc_jq_timepicker_value["#id_sc_field_hora_fin" + iSeqRow] = $oField.val();
    },
    onClose: function(dateText, inst) {
      if (sc_jq_timepicker_value["#id_sc_field_hora_fin" + iSeqRow] != dateText) {
        $("#id_sc_field_hora_fin" + iSeqRow).trigger('change');
      }
    },
    hourText: "<?php   echo html_entity_decode($this->Ini->Nm_lang['lang_jscr_hour'], ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>",
    minuteText: "<?php echo html_entity_decode($this->Ini->Nm_lang['lang_jscr_mint'], ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>",
    timeSeparator: ":",
  });

} // scJQTimePickerAdd

function scJQSpinAdd(iSeqRow) {
  $("#id_sc_field_cant_recurrente" + iSeqRow).spinner({
    max: 99999999999,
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
          top: trigger.offset().top - (info.height() - trigger.height()),
          left: trigger.offset().left - ((info.width() - trigger.width()) / 2),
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
                         $(t).html("<a href=\"javascript:nm_mostra_doc('0', '"+rs2+"', 'form_rh_novedadnom')\">"+$('#id_read_on_'+field+iSeqRow).text()+"</a>");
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
  if (null == specificField || "multicentro" == specificField) {
    scJQSelect2Add_multicentro(seqRow);
  }
} // scJQSelect2Add

function scJQSelect2Add_multicentro(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_multicentro_obj" : "#id_sc_field_multicentro" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_multicentro_obj',
      dropdownCssClass: 'css_multicentro_obj',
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
  scJQTimePickerAdd(iLine);
  scJQSpinAdd(iLine);
  scJQPopupAdd(iLine);
  scJQUploadAdd(iLine);
  scJQSelect2Add(iLine);
  setTimeout(function () { if ('function' == typeof displayChange_field_multicentro) { displayChange_field_multicentro(iLine, "on"); } }, 150);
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

