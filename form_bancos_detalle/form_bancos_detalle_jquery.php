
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
  scEventControl_data["tip_pago_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["doc_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["fecha_vence_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["saldo_pendiente_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["intereses_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["mora_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["tipo_rete_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["vlr_retefuente_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["vlr_reteiva_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["vlr_reteica_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["retegarantia_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["vlr_abono_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["vlr_dscto_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["concepto_dscto_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["ajuste_peso_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["neg_pos_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["vlr_total_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["band_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["id_bancos_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["id_banco_det_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["documento_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["tip_pago_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tip_pago_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["doc_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["doc_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["fecha_vence_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["fecha_vence_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["saldo_pendiente_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["saldo_pendiente_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["intereses_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["intereses_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["mora_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["mora_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["tipo_rete_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tipo_rete_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["vlr_retefuente_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["vlr_retefuente_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["vlr_reteiva_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["vlr_reteiva_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["vlr_reteica_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["vlr_reteica_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["retegarantia_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["retegarantia_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["vlr_abono_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["vlr_abono_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["vlr_dscto_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["vlr_dscto_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["concepto_dscto_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["concepto_dscto_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["ajuste_peso_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["ajuste_peso_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["neg_pos_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["neg_pos_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["vlr_total_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["vlr_total_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["band_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["band_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["id_bancos_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["id_bancos_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["id_banco_det_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["id_banco_det_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["documento_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["documento_" + iSeqRow]["change"]) {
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
  if ("tip_pago_" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("tipo_rete_" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("neg_pos_" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("ajuste_peso_" + iSeq == fieldName) {
    scEventControl_data[fieldName]["change"]   = true;
    scEventControl_data[fieldName]["original"] = $(oField).val();
    scEventControl_data[fieldName]["calculated"] = $(oField).val();
    return;
  }
  if ("mora_" + iSeq == fieldName) {
    scEventControl_data[fieldName]["change"]   = true;
    scEventControl_data[fieldName]["original"] = $(oField).val();
    scEventControl_data[fieldName]["calculated"] = $(oField).val();
    return;
  }
  if ("neg_pos_" + iSeq == fieldName) {
    scEventControl_data[fieldName]["change"]   = true;
    scEventControl_data[fieldName]["original"] = $(oField).val();
    scEventControl_data[fieldName]["calculated"] = $(oField).val();
    return;
  }
  if ("retegarantia_" + iSeq == fieldName) {
    scEventControl_data[fieldName]["change"]   = true;
    scEventControl_data[fieldName]["original"] = $(oField).val();
    scEventControl_data[fieldName]["calculated"] = $(oField).val();
    return;
  }
  if ("tip_pago_" + iSeq == fieldName) {
    scEventControl_data[fieldName]["change"]   = true;
    scEventControl_data[fieldName]["original"] = $(oField).val();
    scEventControl_data[fieldName]["calculated"] = $(oField).val();
    return;
  }
  if ("tipo_rete_" + iSeq == fieldName) {
    scEventControl_data[fieldName]["change"]   = true;
    scEventControl_data[fieldName]["original"] = $(oField).val();
    scEventControl_data[fieldName]["calculated"] = $(oField).val();
    return;
  }
  if ("vlr_abono_" + iSeq == fieldName) {
    scEventControl_data[fieldName]["change"]   = true;
    scEventControl_data[fieldName]["original"] = $(oField).val();
    scEventControl_data[fieldName]["calculated"] = $(oField).val();
    return;
  }
  if ("vlr_dscto_" + iSeq == fieldName) {
    scEventControl_data[fieldName]["change"]   = true;
    scEventControl_data[fieldName]["original"] = $(oField).val();
    scEventControl_data[fieldName]["calculated"] = $(oField).val();
    return;
  }
  if ("vlr_retefuente_" + iSeq == fieldName) {
    scEventControl_data[fieldName]["change"]   = true;
    scEventControl_data[fieldName]["original"] = $(oField).val();
    scEventControl_data[fieldName]["calculated"] = $(oField).val();
    return;
  }
  if ("vlr_reteica_" + iSeq == fieldName) {
    scEventControl_data[fieldName]["change"]   = true;
    scEventControl_data[fieldName]["original"] = $(oField).val();
    scEventControl_data[fieldName]["calculated"] = $(oField).val();
    return;
  }
  if ("vlr_reteiva_" + iSeq == fieldName) {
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
  $('#id_sc_field_id_banco_det_' + iSeqRow).bind('blur', function() { sc_form_bancos_detalle_id_banco_det__onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_form_bancos_detalle_id_banco_det__onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_form_bancos_detalle_id_banco_det__onfocus(this, iSeqRow) });
  $('#id_sc_field_id_bancos_' + iSeqRow).bind('blur', function() { sc_form_bancos_detalle_id_bancos__onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_form_bancos_detalle_id_bancos__onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_bancos_detalle_id_bancos__onfocus(this, iSeqRow) });
  $('#id_sc_field_documento_' + iSeqRow).bind('blur', function() { sc_form_bancos_detalle_documento__onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_form_bancos_detalle_documento__onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_bancos_detalle_documento__onfocus(this, iSeqRow) });
  $('#id_sc_field_vlr_retefuente_' + iSeqRow).bind('blur', function() { sc_form_bancos_detalle_vlr_retefuente__onblur(this, iSeqRow) })
                                             .bind('change', function() { sc_form_bancos_detalle_vlr_retefuente__onchange(this, iSeqRow) })
                                             .bind('focus', function() { sc_form_bancos_detalle_vlr_retefuente__onfocus(this, iSeqRow) });
  $('#id_sc_field_vlr_reteiva_' + iSeqRow).bind('blur', function() { sc_form_bancos_detalle_vlr_reteiva__onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_form_bancos_detalle_vlr_reteiva__onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_bancos_detalle_vlr_reteiva__onfocus(this, iSeqRow) });
  $('#id_sc_field_vlr_reteica_' + iSeqRow).bind('blur', function() { sc_form_bancos_detalle_vlr_reteica__onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_form_bancos_detalle_vlr_reteica__onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_bancos_detalle_vlr_reteica__onfocus(this, iSeqRow) });
  $('#id_sc_field_vlr_dscto_' + iSeqRow).bind('blur', function() { sc_form_bancos_detalle_vlr_dscto__onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_form_bancos_detalle_vlr_dscto__onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_bancos_detalle_vlr_dscto__onfocus(this, iSeqRow) });
  $('#id_sc_field_vlr_abono_' + iSeqRow).bind('blur', function() { sc_form_bancos_detalle_vlr_abono__onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_form_bancos_detalle_vlr_abono__onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_bancos_detalle_vlr_abono__onfocus(this, iSeqRow) });
  $('#id_sc_field_vlr_total_' + iSeqRow).bind('blur', function() { sc_form_bancos_detalle_vlr_total__onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_form_bancos_detalle_vlr_total__onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_bancos_detalle_vlr_total__onfocus(this, iSeqRow) });
  $('#id_sc_field_saldo_pendiente_' + iSeqRow).bind('blur', function() { sc_form_bancos_detalle_saldo_pendiente__onblur(this, iSeqRow) })
                                              .bind('change', function() { sc_form_bancos_detalle_saldo_pendiente__onchange(this, iSeqRow) })
                                              .bind('focus', function() { sc_form_bancos_detalle_saldo_pendiente__onfocus(this, iSeqRow) });
  $('#id_sc_field_band_' + iSeqRow).bind('blur', function() { sc_form_bancos_detalle_band__onblur(this, iSeqRow) })
                                   .bind('change', function() { sc_form_bancos_detalle_band__onchange(this, iSeqRow) })
                                   .bind('focus', function() { sc_form_bancos_detalle_band__onfocus(this, iSeqRow) });
  $('#id_sc_field_ajuste_peso_' + iSeqRow).bind('blur', function() { sc_form_bancos_detalle_ajuste_peso__onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_form_bancos_detalle_ajuste_peso__onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_bancos_detalle_ajuste_peso__onfocus(this, iSeqRow) });
  $('#id_sc_field_neg_pos_' + iSeqRow).bind('blur', function() { sc_form_bancos_detalle_neg_pos__onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_form_bancos_detalle_neg_pos__onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_bancos_detalle_neg_pos__onfocus(this, iSeqRow) });
  $('#id_sc_field_tipo_rete_' + iSeqRow).bind('blur', function() { sc_form_bancos_detalle_tipo_rete__onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_form_bancos_detalle_tipo_rete__onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_bancos_detalle_tipo_rete__onfocus(this, iSeqRow) });
  $('#id_sc_field_retegarantia_' + iSeqRow).bind('blur', function() { sc_form_bancos_detalle_retegarantia__onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_form_bancos_detalle_retegarantia__onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_form_bancos_detalle_retegarantia__onfocus(this, iSeqRow) });
  $('#id_sc_field_perdidadpp_' + iSeqRow).bind('change', function() { sc_form_bancos_detalle_perdidadpp__onchange(this, iSeqRow) });
  $('#id_sc_field_tip_pago_' + iSeqRow).bind('blur', function() { sc_form_bancos_detalle_tip_pago__onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_form_bancos_detalle_tip_pago__onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_bancos_detalle_tip_pago__onfocus(this, iSeqRow) });
  $('#id_sc_field_intereses_' + iSeqRow).bind('blur', function() { sc_form_bancos_detalle_intereses__onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_form_bancos_detalle_intereses__onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_bancos_detalle_intereses__onfocus(this, iSeqRow) });
  $('#id_sc_field_mora_' + iSeqRow).bind('blur', function() { sc_form_bancos_detalle_mora__onblur(this, iSeqRow) })
                                   .bind('change', function() { sc_form_bancos_detalle_mora__onchange(this, iSeqRow) })
                                   .bind('focus', function() { sc_form_bancos_detalle_mora__onfocus(this, iSeqRow) });
  $('#id_sc_field_concepto_dscto_' + iSeqRow).bind('blur', function() { sc_form_bancos_detalle_concepto_dscto__onblur(this, iSeqRow) })
                                             .bind('change', function() { sc_form_bancos_detalle_concepto_dscto__onchange(this, iSeqRow) })
                                             .bind('focus', function() { sc_form_bancos_detalle_concepto_dscto__onfocus(this, iSeqRow) });
  $('#id_sc_field_doc_' + iSeqRow).bind('blur', function() { sc_form_bancos_detalle_doc__onblur(this, iSeqRow) })
                                  .bind('change', function() { sc_form_bancos_detalle_doc__onchange(this, iSeqRow) })
                                  .bind('focus', function() { sc_form_bancos_detalle_doc__onfocus(this, iSeqRow) });
  $('#id_sc_field_fecha_vence_' + iSeqRow).bind('blur', function() { sc_form_bancos_detalle_fecha_vence__onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_form_bancos_detalle_fecha_vence__onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_bancos_detalle_fecha_vence__onfocus(this, iSeqRow) });
} // scJQEventsAdd

function sc_form_bancos_detalle_id_banco_det__onblur(oThis, iSeqRow) {
  do_ajax_form_bancos_detalle_validate_id_banco_det_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_bancos_detalle_id_banco_det__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_bancos_detalle_id_banco_det__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_bancos_detalle_id_bancos__onblur(oThis, iSeqRow) {
  do_ajax_form_bancos_detalle_validate_id_bancos_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_bancos_detalle_id_bancos__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_bancos_detalle_id_bancos__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_bancos_detalle_documento__onblur(oThis, iSeqRow) {
  do_ajax_form_bancos_detalle_validate_documento_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_bancos_detalle_documento__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_bancos_detalle_documento__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_bancos_detalle_vlr_retefuente__onblur(oThis, iSeqRow) {
  do_ajax_form_bancos_detalle_validate_vlr_retefuente_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_bancos_detalle_vlr_retefuente__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_form_bancos_detalle_event_vlr_retefuente__onchange(iSeqRow);
}

function sc_form_bancos_detalle_vlr_retefuente__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_bancos_detalle_vlr_reteiva__onblur(oThis, iSeqRow) {
  do_ajax_form_bancos_detalle_validate_vlr_reteiva_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_bancos_detalle_vlr_reteiva__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_form_bancos_detalle_event_vlr_reteiva__onchange(iSeqRow);
}

function sc_form_bancos_detalle_vlr_reteiva__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_bancos_detalle_vlr_reteica__onblur(oThis, iSeqRow) {
  do_ajax_form_bancos_detalle_validate_vlr_reteica_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_bancos_detalle_vlr_reteica__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_form_bancos_detalle_event_vlr_reteica__onchange(iSeqRow);
}

function sc_form_bancos_detalle_vlr_reteica__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_bancos_detalle_vlr_dscto__onblur(oThis, iSeqRow) {
  do_ajax_form_bancos_detalle_validate_vlr_dscto_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_bancos_detalle_vlr_dscto__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_form_bancos_detalle_event_vlr_dscto__onchange(iSeqRow);
}

function sc_form_bancos_detalle_vlr_dscto__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_bancos_detalle_vlr_abono__onblur(oThis, iSeqRow) {
  do_ajax_form_bancos_detalle_validate_vlr_abono_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_bancos_detalle_vlr_abono__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_form_bancos_detalle_event_vlr_abono__onchange(iSeqRow);
}

function sc_form_bancos_detalle_vlr_abono__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
  do_ajax_form_bancos_detalle_event_vlr_abono__onfocus(iSeqRow);
}

function sc_form_bancos_detalle_vlr_total__onblur(oThis, iSeqRow) {
  do_ajax_form_bancos_detalle_validate_vlr_total_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_bancos_detalle_vlr_total__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_bancos_detalle_vlr_total__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_bancos_detalle_saldo_pendiente__onblur(oThis, iSeqRow) {
  do_ajax_form_bancos_detalle_validate_saldo_pendiente_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_bancos_detalle_saldo_pendiente__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_bancos_detalle_saldo_pendiente__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_bancos_detalle_band__onblur(oThis, iSeqRow) {
  do_ajax_form_bancos_detalle_validate_band_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_bancos_detalle_band__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_bancos_detalle_band__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_bancos_detalle_ajuste_peso__onblur(oThis, iSeqRow) {
  do_ajax_form_bancos_detalle_validate_ajuste_peso_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_bancos_detalle_ajuste_peso__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_form_bancos_detalle_event_ajuste_peso__onchange(iSeqRow);
}

function sc_form_bancos_detalle_ajuste_peso__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_bancos_detalle_neg_pos__onblur(oThis, iSeqRow) {
  do_ajax_form_bancos_detalle_validate_neg_pos_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_bancos_detalle_neg_pos__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_form_bancos_detalle_event_neg_pos__onchange(iSeqRow);
}

function sc_form_bancos_detalle_neg_pos__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_bancos_detalle_tipo_rete__onblur(oThis, iSeqRow) {
  do_ajax_form_bancos_detalle_validate_tipo_rete_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_bancos_detalle_tipo_rete__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_form_bancos_detalle_event_tipo_rete__onchange(iSeqRow);
}

function sc_form_bancos_detalle_tipo_rete__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_bancos_detalle_retegarantia__onblur(oThis, iSeqRow) {
  do_ajax_form_bancos_detalle_validate_retegarantia_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_bancos_detalle_retegarantia__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_form_bancos_detalle_event_retegarantia__onchange(iSeqRow);
}

function sc_form_bancos_detalle_retegarantia__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_bancos_detalle_perdidadpp__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_bancos_detalle_tip_pago__onblur(oThis, iSeqRow) {
  do_ajax_form_bancos_detalle_validate_tip_pago_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_bancos_detalle_tip_pago__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_form_bancos_detalle_event_tip_pago__onchange(iSeqRow);
}

function sc_form_bancos_detalle_tip_pago__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_bancos_detalle_intereses__onblur(oThis, iSeqRow) {
  do_ajax_form_bancos_detalle_validate_intereses_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_bancos_detalle_intereses__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_bancos_detalle_intereses__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_bancos_detalle_mora__onblur(oThis, iSeqRow) {
  do_ajax_form_bancos_detalle_validate_mora_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_bancos_detalle_mora__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_form_bancos_detalle_event_mora__onchange(iSeqRow);
}

function sc_form_bancos_detalle_mora__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_bancos_detalle_concepto_dscto__onblur(oThis, iSeqRow) {
  do_ajax_form_bancos_detalle_validate_concepto_dscto_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_bancos_detalle_concepto_dscto__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_bancos_detalle_concepto_dscto__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_bancos_detalle_doc__onblur(oThis, iSeqRow) {
  do_ajax_form_bancos_detalle_validate_doc_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_bancos_detalle_doc__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_bancos_detalle_doc__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_bancos_detalle_fecha_vence__onblur(oThis, iSeqRow) {
  do_ajax_form_bancos_detalle_validate_fecha_vence_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_bancos_detalle_fecha_vence__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  lookup_fecha_vence_(iSeqRow);
}

function sc_form_bancos_detalle_fecha_vence__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function displayChange_block(block, status) {
	if ("0" == block) {
		displayChange_block_0(status);
	}
}

function displayChange_block_0(status) {
	displayChange_field("tip_pago_", "", status);
	displayChange_field("doc_", "", status);
	displayChange_field("fecha_vence_", "", status);
	displayChange_field("saldo_pendiente_", "", status);
	displayChange_field("intereses_", "", status);
	displayChange_field("mora_", "", status);
	displayChange_field("tipo_rete_", "", status);
	displayChange_field("vlr_retefuente_", "", status);
	displayChange_field("vlr_reteiva_", "", status);
	displayChange_field("vlr_reteica_", "", status);
	displayChange_field("retegarantia_", "", status);
	displayChange_field("vlr_abono_", "", status);
	displayChange_field("vlr_dscto_", "", status);
	displayChange_field("concepto_dscto_", "", status);
	displayChange_field("ajuste_peso_", "", status);
	displayChange_field("neg_pos_", "", status);
	displayChange_field("vlr_total_", "", status);
	displayChange_field("band_", "", status);
	displayChange_field("id_bancos_", "", status);
	displayChange_field("id_banco_det_", "", status);
	displayChange_field("documento_", "", status);
}

function displayChange_row(row, status) {
	displayChange_field_tip_pago_(row, status);
	displayChange_field_doc_(row, status);
	displayChange_field_fecha_vence_(row, status);
	displayChange_field_saldo_pendiente_(row, status);
	displayChange_field_intereses_(row, status);
	displayChange_field_mora_(row, status);
	displayChange_field_tipo_rete_(row, status);
	displayChange_field_vlr_retefuente_(row, status);
	displayChange_field_vlr_reteiva_(row, status);
	displayChange_field_vlr_reteica_(row, status);
	displayChange_field_retegarantia_(row, status);
	displayChange_field_vlr_abono_(row, status);
	displayChange_field_vlr_dscto_(row, status);
	displayChange_field_concepto_dscto_(row, status);
	displayChange_field_ajuste_peso_(row, status);
	displayChange_field_neg_pos_(row, status);
	displayChange_field_vlr_total_(row, status);
	displayChange_field_band_(row, status);
	displayChange_field_id_bancos_(row, status);
	displayChange_field_id_banco_det_(row, status);
	displayChange_field_documento_(row, status);
}

function displayChange_field(field, row, status) {
	if ("tip_pago_" == field) {
		displayChange_field_tip_pago_(row, status);
	}
	if ("doc_" == field) {
		displayChange_field_doc_(row, status);
	}
	if ("fecha_vence_" == field) {
		displayChange_field_fecha_vence_(row, status);
	}
	if ("saldo_pendiente_" == field) {
		displayChange_field_saldo_pendiente_(row, status);
	}
	if ("intereses_" == field) {
		displayChange_field_intereses_(row, status);
	}
	if ("mora_" == field) {
		displayChange_field_mora_(row, status);
	}
	if ("tipo_rete_" == field) {
		displayChange_field_tipo_rete_(row, status);
	}
	if ("vlr_retefuente_" == field) {
		displayChange_field_vlr_retefuente_(row, status);
	}
	if ("vlr_reteiva_" == field) {
		displayChange_field_vlr_reteiva_(row, status);
	}
	if ("vlr_reteica_" == field) {
		displayChange_field_vlr_reteica_(row, status);
	}
	if ("retegarantia_" == field) {
		displayChange_field_retegarantia_(row, status);
	}
	if ("vlr_abono_" == field) {
		displayChange_field_vlr_abono_(row, status);
	}
	if ("vlr_dscto_" == field) {
		displayChange_field_vlr_dscto_(row, status);
	}
	if ("concepto_dscto_" == field) {
		displayChange_field_concepto_dscto_(row, status);
	}
	if ("ajuste_peso_" == field) {
		displayChange_field_ajuste_peso_(row, status);
	}
	if ("neg_pos_" == field) {
		displayChange_field_neg_pos_(row, status);
	}
	if ("vlr_total_" == field) {
		displayChange_field_vlr_total_(row, status);
	}
	if ("band_" == field) {
		displayChange_field_band_(row, status);
	}
	if ("id_bancos_" == field) {
		displayChange_field_id_bancos_(row, status);
	}
	if ("id_banco_det_" == field) {
		displayChange_field_id_banco_det_(row, status);
	}
	if ("documento_" == field) {
		displayChange_field_documento_(row, status);
	}
}

function displayChange_field_tip_pago_(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_tip_pago___obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_tip_pago_" + row).select2("destroy");
		}
		scJQSelect2Add(row, "tip_pago_");
	}
}

function displayChange_field_doc_(row, status) {
}

function displayChange_field_fecha_vence_(row, status) {
}

function displayChange_field_saldo_pendiente_(row, status) {
}

function displayChange_field_intereses_(row, status) {
}

function displayChange_field_mora_(row, status) {
}

function displayChange_field_tipo_rete_(row, status) {
}

function displayChange_field_vlr_retefuente_(row, status) {
}

function displayChange_field_vlr_reteiva_(row, status) {
}

function displayChange_field_vlr_reteica_(row, status) {
}

function displayChange_field_retegarantia_(row, status) {
}

function displayChange_field_vlr_abono_(row, status) {
}

function displayChange_field_vlr_dscto_(row, status) {
}

function displayChange_field_concepto_dscto_(row, status) {
}

function displayChange_field_ajuste_peso_(row, status) {
}

function displayChange_field_neg_pos_(row, status) {
}

function displayChange_field_vlr_total_(row, status) {
}

function displayChange_field_band_(row, status) {
}

function displayChange_field_id_bancos_(row, status) {
}

function displayChange_field_id_banco_det_(row, status) {
}

function displayChange_field_documento_(row, status) {
}

function scRecreateSelect2() {
	displayChange_field_tip_pago_("all", "on");
}
function scResetPagesDisplay() {
	$(".sc-form-page").show();
}

function scHidePage(pageNo) {
	$("#id_form_bancos_detalle_form" + pageNo).hide();
}

function scCheckNoPageSelected() {
	if (!$(".sc-form-page").filter(".scTabActive").filter(":visible").length) {
		var inactiveTabs = $(".sc-form-page").filter(".scTabInactive").filter(":visible");
		if (inactiveTabs.length) {
			var tabNo = $(inactiveTabs[0]).attr("id").substr(27);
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
                         $(t).html("<a href=\"javascript:nm_mostra_doc('0', '"+rs2+"', 'form_bancos_detalle')\">"+$('#id_read_on_'+field+iSeqRow).text()+"</a>");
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
  if (null == specificField || "tip_pago_" == specificField) {
    scJQSelect2Add_tip_pago_(seqRow);
  }
} // scJQSelect2Add

function scJQSelect2Add_tip_pago_(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_tip_pago__obj" : "#id_sc_field_tip_pago_" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_tip_pago__obj',
      dropdownCssClass: 'css_tip_pago__obj',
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
  scJQPopupAdd(iLine);
  scJQUploadAdd(iLine);
  scJQSelect2Add(iLine);
  setTimeout(function () { if ('function' == typeof displayChange_field_tip_pago_) { displayChange_field_tip_pago_(iLine, "on"); } }, 150);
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

