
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
  scEventControl_data["mov_dinamico" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["descripcion" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["prefijo_man" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["num_cheque" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["prefijo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["novedad_nom" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["tercero" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["tipo_cuenta" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["num_cuenta" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["tercero_cuenta" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["credito_tarje_tercero" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["centro_costo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["movimiento" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["es_cheque" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["fecha_cheque" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["valor" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["excedente_anti" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["ref_pago" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["anticipo_pend" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["anticipo_auto" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["nota_pen" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["nota_auto" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["ajuste_neg" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["ajuste_pos" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["observacion" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["total_debito" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["total_credito" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["detalles_contables" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["asiento_manual" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["egreso_detalle" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["notificacion" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["tot_retefuente" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["tot_reteiva" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["tot_reteica" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["tot_desc" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["tot_abono" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["tot_gmf" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["dife" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["total" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["tot_saldo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["adjunto" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["usuario" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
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
  if (scEventControl_data["prefijo_man" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["prefijo_man" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["num_cheque" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["num_cheque" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["prefijo" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["prefijo" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["novedad_nom" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["novedad_nom" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["tercero" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tercero" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["tipo_cuenta" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tipo_cuenta" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["num_cuenta" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["num_cuenta" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["tercero_cuenta" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tercero_cuenta" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["credito_tarje_tercero" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["credito_tarje_tercero" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["centro_costo" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["centro_costo" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["movimiento" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["movimiento" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["es_cheque" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["es_cheque" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["fecha_cheque" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["fecha_cheque" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["valor" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["valor" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["excedente_anti" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["excedente_anti" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["ref_pago" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["ref_pago" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["anticipo_pend" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["anticipo_pend" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["anticipo_auto" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["anticipo_auto" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["nota_pen" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["nota_pen" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["nota_auto" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["nota_auto" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["ajuste_neg" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["ajuste_neg" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["ajuste_pos" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["ajuste_pos" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["observacion" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["observacion" + iSeqRow]["change"]) {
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
  if (scEventControl_data["detalles_contables" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["detalles_contables" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["asiento_manual" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["asiento_manual" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["egreso_detalle" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["egreso_detalle" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["notificacion" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["notificacion" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["tot_retefuente" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tot_retefuente" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["tot_reteiva" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tot_reteiva" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["tot_reteica" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tot_reteica" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["tot_desc" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tot_desc" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["tot_abono" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tot_abono" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["tot_gmf" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tot_gmf" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["dife" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["dife" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["total" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["total" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["tot_saldo" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tot_saldo" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["usuario" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["usuario" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["tercero" + iSeqRow]["autocomp"]) {
    return true;
  }
  if (scEventControl_data["num_cuenta" + iSeqRow]["autocomp"]) {
    return true;
  }
  if (scEventControl_data["prefijo" + iSeqRow]["autocomp"]) {
    return true;
  }
  if (scEventControl_data["novedad_nom" + iSeqRow]["autocomp"]) {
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
  if ("prefijo_man" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("tipo_cuenta" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("tercero_cuenta" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("credito_tarje_tercero" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("centro_costo" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("tipo_tercero" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("codigo_banco" + iSeq == fieldName) {
    scEventControl_data[fieldName]["change"]   = true;
    scEventControl_data[fieldName]["original"] = $(oField).val();
    scEventControl_data[fieldName]["calculated"] = $(oField).val();
    return;
  }
  if ("medio_pago" + iSeq == fieldName) {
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
  if ("num_cheque" + iSeq == fieldName) {
    scEventControl_data[fieldName]["change"]   = true;
    scEventControl_data[fieldName]["original"] = $(oField).val();
    scEventControl_data[fieldName]["calculated"] = $(oField).val();
    return;
  }
  if ("num_cuenta" + iSeq == fieldName) {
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
  $('#id_sc_field_id_banco' + iSeqRow).bind('change', function() { sc_form_bancos_egreso_id_banco_onchange(this, iSeqRow) });
  $('#id_sc_field_fecha' + iSeqRow).bind('blur', function() { sc_form_bancos_egreso_fecha_onblur(this, iSeqRow) })
                                   .bind('change', function() { sc_form_bancos_egreso_fecha_onchange(this, iSeqRow) })
                                   .bind('focus', function() { sc_form_bancos_egreso_fecha_onfocus(this, iSeqRow) });
  $('#id_sc_field_fecha_hora' + iSeqRow).bind('blur', function() { sc_form_bancos_egreso_fecha_hora_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_form_bancos_egreso_fecha_hora_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_bancos_egreso_fecha_hora_onfocus(this, iSeqRow) });
  $('#id_sc_field_centro_costo' + iSeqRow).bind('blur', function() { sc_form_bancos_egreso_centro_costo_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_form_bancos_egreso_centro_costo_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_bancos_egreso_centro_costo_onfocus(this, iSeqRow) });
  $('#id_sc_field_tercero' + iSeqRow).bind('blur', function() { sc_form_bancos_egreso_tercero_onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_form_bancos_egreso_tercero_onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_bancos_egreso_tercero_onfocus(this, iSeqRow) });
  $('#id_sc_field_valor' + iSeqRow).bind('blur', function() { sc_form_bancos_egreso_valor_onblur(this, iSeqRow) })
                                   .bind('change', function() { sc_form_bancos_egreso_valor_onchange(this, iSeqRow) })
                                   .bind('focus', function() { sc_form_bancos_egreso_valor_onfocus(this, iSeqRow) });
  $('#id_sc_field_num_cuenta' + iSeqRow).bind('blur', function() { sc_form_bancos_egreso_num_cuenta_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_form_bancos_egreso_num_cuenta_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_bancos_egreso_num_cuenta_onfocus(this, iSeqRow) });
  $('#id_sc_field_num_cheque' + iSeqRow).bind('blur', function() { sc_form_bancos_egreso_num_cheque_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_form_bancos_egreso_num_cheque_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_bancos_egreso_num_cheque_onfocus(this, iSeqRow) });
  $('#id_sc_field_prefijo' + iSeqRow).bind('blur', function() { sc_form_bancos_egreso_prefijo_onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_form_bancos_egreso_prefijo_onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_bancos_egreso_prefijo_onfocus(this, iSeqRow) });
  $('#id_sc_field_documento' + iSeqRow).bind('change', function() { sc_form_bancos_egreso_documento_onchange(this, iSeqRow) });
  $('#id_sc_field_movimiento' + iSeqRow).bind('blur', function() { sc_form_bancos_egreso_movimiento_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_form_bancos_egreso_movimiento_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_bancos_egreso_movimiento_onfocus(this, iSeqRow) });
  $('#id_sc_field_estado' + iSeqRow).bind('change', function() { sc_form_bancos_egreso_estado_onchange(this, iSeqRow) });
  $('#id_sc_field_tercero_cuenta' + iSeqRow).bind('blur', function() { sc_form_bancos_egreso_tercero_cuenta_onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_form_bancos_egreso_tercero_cuenta_onchange(this, iSeqRow) })
                                            .bind('focus', function() { sc_form_bancos_egreso_tercero_cuenta_onfocus(this, iSeqRow) });
  $('#id_sc_field_tipo_tercero' + iSeqRow).bind('change', function() { sc_form_bancos_egreso_tipo_tercero_onchange(this, iSeqRow) });
  $('#id_sc_field_fecha_cheque' + iSeqRow).bind('blur', function() { sc_form_bancos_egreso_fecha_cheque_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_form_bancos_egreso_fecha_cheque_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_bancos_egreso_fecha_cheque_onfocus(this, iSeqRow) });
  $('#id_sc_field_codigo_banco' + iSeqRow).bind('change', function() { sc_form_bancos_egreso_codigo_banco_onchange(this, iSeqRow) });
  $('#id_sc_field_ref_pago' + iSeqRow).bind('blur', function() { sc_form_bancos_egreso_ref_pago_onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_form_bancos_egreso_ref_pago_onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_bancos_egreso_ref_pago_onfocus(this, iSeqRow) });
  $('#id_sc_field_serial' + iSeqRow).bind('blur', function() { sc_form_bancos_egreso_serial_onblur(this, iSeqRow) })
                                    .bind('change', function() { sc_form_bancos_egreso_serial_onchange(this, iSeqRow) })
                                    .bind('focus', function() { sc_form_bancos_egreso_serial_onfocus(this, iSeqRow) });
  $('#id_sc_field_usuario' + iSeqRow).bind('blur', function() { sc_form_bancos_egreso_usuario_onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_form_bancos_egreso_usuario_onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_bancos_egreso_usuario_onfocus(this, iSeqRow) });
  $('#id_sc_field_observacion' + iSeqRow).bind('blur', function() { sc_form_bancos_egreso_observacion_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_form_bancos_egreso_observacion_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_bancos_egreso_observacion_onfocus(this, iSeqRow) });
  $('#id_sc_field_tot_retefuente' + iSeqRow).bind('blur', function() { sc_form_bancos_egreso_tot_retefuente_onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_form_bancos_egreso_tot_retefuente_onchange(this, iSeqRow) })
                                            .bind('focus', function() { sc_form_bancos_egreso_tot_retefuente_onfocus(this, iSeqRow) });
  $('#id_sc_field_tot_reteiva' + iSeqRow).bind('blur', function() { sc_form_bancos_egreso_tot_reteiva_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_form_bancos_egreso_tot_reteiva_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_bancos_egreso_tot_reteiva_onfocus(this, iSeqRow) });
  $('#id_sc_field_tot_reteica' + iSeqRow).bind('blur', function() { sc_form_bancos_egreso_tot_reteica_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_form_bancos_egreso_tot_reteica_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_bancos_egreso_tot_reteica_onfocus(this, iSeqRow) });
  $('#id_sc_field_tot_desc' + iSeqRow).bind('blur', function() { sc_form_bancos_egreso_tot_desc_onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_form_bancos_egreso_tot_desc_onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_bancos_egreso_tot_desc_onfocus(this, iSeqRow) });
  $('#id_sc_field_tot_abono' + iSeqRow).bind('blur', function() { sc_form_bancos_egreso_tot_abono_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_form_bancos_egreso_tot_abono_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_bancos_egreso_tot_abono_onfocus(this, iSeqRow) });
  $('#id_sc_field_total' + iSeqRow).bind('blur', function() { sc_form_bancos_egreso_total_onblur(this, iSeqRow) })
                                   .bind('change', function() { sc_form_bancos_egreso_total_onchange(this, iSeqRow) })
                                   .bind('focus', function() { sc_form_bancos_egreso_total_onfocus(this, iSeqRow) });
  $('#id_sc_field_tot_saldo' + iSeqRow).bind('blur', function() { sc_form_bancos_egreso_tot_saldo_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_form_bancos_egreso_tot_saldo_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_bancos_egreso_tot_saldo_onfocus(this, iSeqRow) });
  $('#id_sc_field_tipo_cuenta' + iSeqRow).bind('blur', function() { sc_form_bancos_egreso_tipo_cuenta_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_form_bancos_egreso_tipo_cuenta_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_bancos_egreso_tipo_cuenta_onfocus(this, iSeqRow) });
  $('#id_sc_field_es_cheque' + iSeqRow).bind('blur', function() { sc_form_bancos_egreso_es_cheque_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_form_bancos_egreso_es_cheque_onchange(this, iSeqRow) })
                                       .bind('click', function() { sc_form_bancos_egreso_es_cheque_onclick(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_bancos_egreso_es_cheque_onfocus(this, iSeqRow) });
  $('#id_sc_field_tot_gmf' + iSeqRow).bind('blur', function() { sc_form_bancos_egreso_tot_gmf_onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_form_bancos_egreso_tot_gmf_onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_bancos_egreso_tot_gmf_onfocus(this, iSeqRow) });
  $('#id_sc_field_subcentro' + iSeqRow).bind('blur', function() { sc_form_bancos_egreso_subcentro_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_form_bancos_egreso_subcentro_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_bancos_egreso_subcentro_onfocus(this, iSeqRow) });
  $('#id_sc_field_mov_dinamico' + iSeqRow).bind('blur', function() { sc_form_bancos_egreso_mov_dinamico_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_form_bancos_egreso_mov_dinamico_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_bancos_egreso_mov_dinamico_onfocus(this, iSeqRow) });
  $('#id_sc_field_descripcion' + iSeqRow).bind('blur', function() { sc_form_bancos_egreso_descripcion_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_form_bancos_egreso_descripcion_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_bancos_egreso_descripcion_onfocus(this, iSeqRow) });
  $('#id_sc_field_anticipo_pend' + iSeqRow).bind('blur', function() { sc_form_bancos_egreso_anticipo_pend_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_form_bancos_egreso_anticipo_pend_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_form_bancos_egreso_anticipo_pend_onfocus(this, iSeqRow) });
  $('#id_sc_field_anticipo_auto' + iSeqRow).bind('blur', function() { sc_form_bancos_egreso_anticipo_auto_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_form_bancos_egreso_anticipo_auto_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_form_bancos_egreso_anticipo_auto_onfocus(this, iSeqRow) });
  $('#id_sc_field_nota_pen' + iSeqRow).bind('blur', function() { sc_form_bancos_egreso_nota_pen_onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_form_bancos_egreso_nota_pen_onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_bancos_egreso_nota_pen_onfocus(this, iSeqRow) });
  $('#id_sc_field_nota_auto' + iSeqRow).bind('blur', function() { sc_form_bancos_egreso_nota_auto_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_form_bancos_egreso_nota_auto_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_bancos_egreso_nota_auto_onfocus(this, iSeqRow) });
  $('#id_sc_field_ajuste_neg' + iSeqRow).bind('blur', function() { sc_form_bancos_egreso_ajuste_neg_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_form_bancos_egreso_ajuste_neg_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_bancos_egreso_ajuste_neg_onfocus(this, iSeqRow) });
  $('#id_sc_field_ajuste_pos' + iSeqRow).bind('blur', function() { sc_form_bancos_egreso_ajuste_pos_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_form_bancos_egreso_ajuste_pos_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_bancos_egreso_ajuste_pos_onfocus(this, iSeqRow) });
  $('#id_sc_field_dife' + iSeqRow).bind('blur', function() { sc_form_bancos_egreso_dife_onblur(this, iSeqRow) })
                                  .bind('change', function() { sc_form_bancos_egreso_dife_onchange(this, iSeqRow) })
                                  .bind('focus', function() { sc_form_bancos_egreso_dife_onfocus(this, iSeqRow) });
  $('#id_sc_field_adjunto' + iSeqRow).bind('blur', function() { sc_form_bancos_egreso_adjunto_onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_form_bancos_egreso_adjunto_onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_bancos_egreso_adjunto_onfocus(this, iSeqRow) });
  $('#id_sc_field_total_debito' + iSeqRow).bind('blur', function() { sc_form_bancos_egreso_total_debito_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_form_bancos_egreso_total_debito_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_bancos_egreso_total_debito_onfocus(this, iSeqRow) });
  $('#id_sc_field_total_credito' + iSeqRow).bind('blur', function() { sc_form_bancos_egreso_total_credito_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_form_bancos_egreso_total_credito_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_form_bancos_egreso_total_credito_onfocus(this, iSeqRow) });
  $('#id_sc_field_excedente_anti' + iSeqRow).bind('blur', function() { sc_form_bancos_egreso_excedente_anti_onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_form_bancos_egreso_excedente_anti_onchange(this, iSeqRow) })
                                            .bind('click', function() { sc_form_bancos_egreso_excedente_anti_onclick(this, iSeqRow) })
                                            .bind('focus', function() { sc_form_bancos_egreso_excedente_anti_onfocus(this, iSeqRow) });
  $('#id_sc_field_credito_tarje_tercero' + iSeqRow).bind('blur', function() { sc_form_bancos_egreso_credito_tarje_tercero_onblur(this, iSeqRow) })
                                                   .bind('change', function() { sc_form_bancos_egreso_credito_tarje_tercero_onchange(this, iSeqRow) })
                                                   .bind('focus', function() { sc_form_bancos_egreso_credito_tarje_tercero_onfocus(this, iSeqRow) });
  $('#id_sc_field_sobregiro_bco' + iSeqRow).bind('change', function() { sc_form_bancos_egreso_sobregiro_bco_onchange(this, iSeqRow) });
  $('#id_sc_field_cre_terceros' + iSeqRow).bind('change', function() { sc_form_bancos_egreso_cre_terceros_onchange(this, iSeqRow) });
  $('#id_sc_field_prefijo_man' + iSeqRow).bind('blur', function() { sc_form_bancos_egreso_prefijo_man_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_form_bancos_egreso_prefijo_man_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_bancos_egreso_prefijo_man_onfocus(this, iSeqRow) });
  $('#id_sc_field_novedad_nom' + iSeqRow).bind('blur', function() { sc_form_bancos_egreso_novedad_nom_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_form_bancos_egreso_novedad_nom_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_bancos_egreso_novedad_nom_onfocus(this, iSeqRow) });
  $('#id_sc_field_asiento_manual' + iSeqRow).bind('blur', function() { sc_form_bancos_egreso_asiento_manual_onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_form_bancos_egreso_asiento_manual_onchange(this, iSeqRow) })
                                            .bind('focus', function() { sc_form_bancos_egreso_asiento_manual_onfocus(this, iSeqRow) });
  $('#id_sc_field_detalles_contables' + iSeqRow).bind('blur', function() { sc_form_bancos_egreso_detalles_contables_onblur(this, iSeqRow) })
                                                .bind('change', function() { sc_form_bancos_egreso_detalles_contables_onchange(this, iSeqRow) })
                                                .bind('focus', function() { sc_form_bancos_egreso_detalles_contables_onfocus(this, iSeqRow) });
  $('#id_sc_field_egreso_detalle' + iSeqRow).bind('blur', function() { sc_form_bancos_egreso_egreso_detalle_onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_form_bancos_egreso_egreso_detalle_onchange(this, iSeqRow) })
                                            .bind('focus', function() { sc_form_bancos_egreso_egreso_detalle_onfocus(this, iSeqRow) });
  $('#id_sc_field_notificacion' + iSeqRow).bind('blur', function() { sc_form_bancos_egreso_notificacion_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_form_bancos_egreso_notificacion_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_bancos_egreso_notificacion_onfocus(this, iSeqRow) });
  $('.sc-ui-radio-es_cheque' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-checkbox-excedente_anti' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
} // scJQEventsAdd

function sc_form_bancos_egreso_id_banco_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_bancos_egreso_fecha_onblur(oThis, iSeqRow) {
  do_ajax_form_bancos_egreso_validate_fecha();
  scCssBlur(oThis);
}

function sc_form_bancos_egreso_fecha_hora_onblur(oThis, iSeqRow) {
  do_ajax_form_bancos_egreso_validate_fecha();
  scCssBlur(oThis);
}

function sc_form_bancos_egreso_fecha_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_bancos_egreso_fecha_hora_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_bancos_egreso_fecha_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_bancos_egreso_fecha_hora_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_bancos_egreso_centro_costo_onblur(oThis, iSeqRow) {
  do_ajax_form_bancos_egreso_validate_centro_costo();
  scCssBlur(oThis);
}

function sc_form_bancos_egreso_centro_costo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_bancos_egreso_centro_costo_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_bancos_egreso_tercero_onblur(oThis, iSeqRow) {
  do_ajax_form_bancos_egreso_validate_tercero();
  scCssBlur(oThis);
}

function sc_form_bancos_egreso_tercero_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_form_bancos_egreso_event_tercero_onchange();
}

function sc_form_bancos_egreso_tercero_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_form_bancos_egreso_valor_onblur(oThis, iSeqRow) {
  do_ajax_form_bancos_egreso_validate_valor();
  scCssBlur(oThis);
}

function sc_form_bancos_egreso_valor_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_form_bancos_egreso_event_valor_onchange();
}

function sc_form_bancos_egreso_valor_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_bancos_egreso_num_cuenta_onblur(oThis, iSeqRow) {
  do_ajax_form_bancos_egreso_validate_num_cuenta();
  scCssBlur(oThis);
}

function sc_form_bancos_egreso_num_cuenta_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_form_bancos_egreso_event_num_cuenta_onchange();
}

function sc_form_bancos_egreso_num_cuenta_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_form_bancos_egreso_num_cheque_onblur(oThis, iSeqRow) {
  do_ajax_form_bancos_egreso_validate_num_cheque();
  scCssBlur(oThis);
}

function sc_form_bancos_egreso_num_cheque_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_form_bancos_egreso_event_num_cheque_onchange();
}

function sc_form_bancos_egreso_num_cheque_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_bancos_egreso_prefijo_onblur(oThis, iSeqRow) {
  do_ajax_form_bancos_egreso_validate_prefijo();
  scCssBlur(oThis);
}

function sc_form_bancos_egreso_prefijo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_bancos_egreso_prefijo_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_form_bancos_egreso_documento_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_bancos_egreso_movimiento_onblur(oThis, iSeqRow) {
  do_ajax_form_bancos_egreso_validate_movimiento();
  scCssBlur(oThis);
}

function sc_form_bancos_egreso_movimiento_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_bancos_egreso_movimiento_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_bancos_egreso_estado_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_bancos_egreso_tercero_cuenta_onblur(oThis, iSeqRow) {
  do_ajax_form_bancos_egreso_validate_tercero_cuenta();
  scCssBlur(oThis);
}

function sc_form_bancos_egreso_tercero_cuenta_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_bancos_egreso_tercero_cuenta_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_bancos_egreso_tipo_tercero_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_bancos_egreso_fecha_cheque_onblur(oThis, iSeqRow) {
  do_ajax_form_bancos_egreso_validate_fecha_cheque();
  scCssBlur(oThis);
}

function sc_form_bancos_egreso_fecha_cheque_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_bancos_egreso_fecha_cheque_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_bancos_egreso_codigo_banco_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_bancos_egreso_ref_pago_onblur(oThis, iSeqRow) {
  do_ajax_form_bancos_egreso_validate_ref_pago();
  scCssBlur(oThis);
}

function sc_form_bancos_egreso_ref_pago_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_bancos_egreso_ref_pago_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_bancos_egreso_serial_onblur(oThis, iSeqRow) {
  do_ajax_form_bancos_egreso_validate_serial();
  scCssBlur(oThis);
}

function sc_form_bancos_egreso_serial_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_bancos_egreso_serial_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_bancos_egreso_usuario_onblur(oThis, iSeqRow) {
  do_ajax_form_bancos_egreso_validate_usuario();
  scCssBlur(oThis);
}

function sc_form_bancos_egreso_usuario_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_bancos_egreso_usuario_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_bancos_egreso_observacion_onblur(oThis, iSeqRow) {
  do_ajax_form_bancos_egreso_validate_observacion();
  scCssBlur(oThis);
}

function sc_form_bancos_egreso_observacion_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_bancos_egreso_observacion_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_bancos_egreso_tot_retefuente_onblur(oThis, iSeqRow) {
  do_ajax_form_bancos_egreso_validate_tot_retefuente();
  scCssBlur(oThis);
}

function sc_form_bancos_egreso_tot_retefuente_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_bancos_egreso_tot_retefuente_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_bancos_egreso_tot_reteiva_onblur(oThis, iSeqRow) {
  do_ajax_form_bancos_egreso_validate_tot_reteiva();
  scCssBlur(oThis);
}

function sc_form_bancos_egreso_tot_reteiva_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_bancos_egreso_tot_reteiva_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_bancos_egreso_tot_reteica_onblur(oThis, iSeqRow) {
  do_ajax_form_bancos_egreso_validate_tot_reteica();
  scCssBlur(oThis);
}

function sc_form_bancos_egreso_tot_reteica_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_bancos_egreso_tot_reteica_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_bancos_egreso_tot_desc_onblur(oThis, iSeqRow) {
  do_ajax_form_bancos_egreso_validate_tot_desc();
  scCssBlur(oThis);
}

function sc_form_bancos_egreso_tot_desc_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_bancos_egreso_tot_desc_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_bancos_egreso_tot_abono_onblur(oThis, iSeqRow) {
  do_ajax_form_bancos_egreso_validate_tot_abono();
  scCssBlur(oThis);
}

function sc_form_bancos_egreso_tot_abono_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_bancos_egreso_tot_abono_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_bancos_egreso_total_onblur(oThis, iSeqRow) {
  do_ajax_form_bancos_egreso_validate_total();
  scCssBlur(oThis);
}

function sc_form_bancos_egreso_total_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_bancos_egreso_total_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_bancos_egreso_tot_saldo_onblur(oThis, iSeqRow) {
  do_ajax_form_bancos_egreso_validate_tot_saldo();
  scCssBlur(oThis);
}

function sc_form_bancos_egreso_tot_saldo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_bancos_egreso_tot_saldo_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_bancos_egreso_tipo_cuenta_onblur(oThis, iSeqRow) {
  do_ajax_form_bancos_egreso_validate_tipo_cuenta();
  scCssBlur(oThis);
}

function sc_form_bancos_egreso_tipo_cuenta_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_bancos_egreso_tipo_cuenta_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_bancos_egreso_es_cheque_onblur(oThis, iSeqRow) {
  do_ajax_form_bancos_egreso_validate_es_cheque();
  scCssBlur(oThis);
}

function sc_form_bancos_egreso_es_cheque_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_bancos_egreso_es_cheque_onclick(oThis, iSeqRow) {
  do_ajax_form_bancos_egreso_event_es_cheque_onclick();
}

function sc_form_bancos_egreso_es_cheque_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_bancos_egreso_tot_gmf_onblur(oThis, iSeqRow) {
  do_ajax_form_bancos_egreso_validate_tot_gmf();
  scCssBlur(oThis);
}

function sc_form_bancos_egreso_tot_gmf_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_bancos_egreso_tot_gmf_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_bancos_egreso_subcentro_onblur(oThis, iSeqRow) {
  do_ajax_form_bancos_egreso_validate_subcentro();
  scCssBlur(oThis);
}

function sc_form_bancos_egreso_subcentro_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_form_bancos_egreso_event_subcentro_onchange();
}

function sc_form_bancos_egreso_subcentro_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_bancos_egreso_mov_dinamico_onblur(oThis, iSeqRow) {
  do_ajax_form_bancos_egreso_validate_mov_dinamico();
  scCssBlur(oThis);
}

function sc_form_bancos_egreso_mov_dinamico_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_form_bancos_egreso_event_mov_dinamico_onchange();
}

function sc_form_bancos_egreso_mov_dinamico_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_bancos_egreso_descripcion_onblur(oThis, iSeqRow) {
  do_ajax_form_bancos_egreso_validate_descripcion();
  scCssBlur(oThis);
}

function sc_form_bancos_egreso_descripcion_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_bancos_egreso_descripcion_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_bancos_egreso_anticipo_pend_onblur(oThis, iSeqRow) {
  do_ajax_form_bancos_egreso_validate_anticipo_pend();
  scCssBlur(oThis);
}

function sc_form_bancos_egreso_anticipo_pend_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_bancos_egreso_anticipo_pend_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_bancos_egreso_anticipo_auto_onblur(oThis, iSeqRow) {
  do_ajax_form_bancos_egreso_validate_anticipo_auto();
  scCssBlur(oThis);
}

function sc_form_bancos_egreso_anticipo_auto_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_bancos_egreso_anticipo_auto_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_bancos_egreso_nota_pen_onblur(oThis, iSeqRow) {
  do_ajax_form_bancos_egreso_validate_nota_pen();
  scCssBlur(oThis);
}

function sc_form_bancos_egreso_nota_pen_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_bancos_egreso_nota_pen_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_bancos_egreso_nota_auto_onblur(oThis, iSeqRow) {
  do_ajax_form_bancos_egreso_validate_nota_auto();
  scCssBlur(oThis);
}

function sc_form_bancos_egreso_nota_auto_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_bancos_egreso_nota_auto_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_bancos_egreso_ajuste_neg_onblur(oThis, iSeqRow) {
  do_ajax_form_bancos_egreso_validate_ajuste_neg();
  scCssBlur(oThis);
}

function sc_form_bancos_egreso_ajuste_neg_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_bancos_egreso_ajuste_neg_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_bancos_egreso_ajuste_pos_onblur(oThis, iSeqRow) {
  do_ajax_form_bancos_egreso_validate_ajuste_pos();
  scCssBlur(oThis);
}

function sc_form_bancos_egreso_ajuste_pos_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_bancos_egreso_ajuste_pos_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_bancos_egreso_dife_onblur(oThis, iSeqRow) {
  do_ajax_form_bancos_egreso_validate_dife();
  scCssBlur(oThis);
}

function sc_form_bancos_egreso_dife_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_bancos_egreso_dife_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_bancos_egreso_adjunto_onblur(oThis, iSeqRow) {
  scCssBlur(oThis);
}

function sc_form_bancos_egreso_adjunto_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_bancos_egreso_adjunto_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_form_bancos_egreso_total_debito_onblur(oThis, iSeqRow) {
  do_ajax_form_bancos_egreso_validate_total_debito();
  scCssBlur(oThis);
}

function sc_form_bancos_egreso_total_debito_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_bancos_egreso_total_debito_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_bancos_egreso_total_credito_onblur(oThis, iSeqRow) {
  do_ajax_form_bancos_egreso_validate_total_credito();
  scCssBlur(oThis);
}

function sc_form_bancos_egreso_total_credito_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_bancos_egreso_total_credito_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_bancos_egreso_excedente_anti_onblur(oThis, iSeqRow) {
  do_ajax_form_bancos_egreso_validate_excedente_anti();
  scCssBlur(oThis);
}

function sc_form_bancos_egreso_excedente_anti_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_bancos_egreso_excedente_anti_onclick(oThis, iSeqRow) {
  do_ajax_form_bancos_egreso_event_excedente_anti_onclick();
}

function sc_form_bancos_egreso_excedente_anti_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_bancos_egreso_credito_tarje_tercero_onblur(oThis, iSeqRow) {
  do_ajax_form_bancos_egreso_validate_credito_tarje_tercero();
  scCssBlur(oThis);
}

function sc_form_bancos_egreso_credito_tarje_tercero_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_bancos_egreso_credito_tarje_tercero_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_bancos_egreso_sobregiro_bco_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_bancos_egreso_cre_terceros_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_bancos_egreso_prefijo_man_onblur(oThis, iSeqRow) {
  do_ajax_form_bancos_egreso_validate_prefijo_man();
  scCssBlur(oThis);
}

function sc_form_bancos_egreso_prefijo_man_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_bancos_egreso_prefijo_man_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_bancos_egreso_novedad_nom_onblur(oThis, iSeqRow) {
  do_ajax_form_bancos_egreso_validate_novedad_nom();
  scCssBlur(oThis);
}

function sc_form_bancos_egreso_novedad_nom_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_bancos_egreso_novedad_nom_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_form_bancos_egreso_asiento_manual_onblur(oThis, iSeqRow) {
  do_ajax_form_bancos_egreso_validate_asiento_manual();
  scCssBlur(oThis);
}

function sc_form_bancos_egreso_asiento_manual_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_bancos_egreso_asiento_manual_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_bancos_egreso_detalles_contables_onblur(oThis, iSeqRow) {
  do_ajax_form_bancos_egreso_validate_detalles_contables();
  scCssBlur(oThis);
}

function sc_form_bancos_egreso_detalles_contables_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_bancos_egreso_detalles_contables_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_bancos_egreso_egreso_detalle_onblur(oThis, iSeqRow) {
  do_ajax_form_bancos_egreso_validate_egreso_detalle();
  scCssBlur(oThis);
}

function sc_form_bancos_egreso_egreso_detalle_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_bancos_egreso_egreso_detalle_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_bancos_egreso_notificacion_onblur(oThis, iSeqRow) {
  do_ajax_form_bancos_egreso_validate_notificacion();
  scCssBlur(oThis);
}

function sc_form_bancos_egreso_notificacion_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_bancos_egreso_notificacion_onfocus(oThis, iSeqRow) {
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
	if ("3" == block) {
		displayChange_block_3(status);
	}
	if ("4" == block) {
		displayChange_block_4(status);
	}
	if ("5" == block) {
		displayChange_block_5(status);
	}
	if ("6" == block) {
		displayChange_block_6(status);
	}
	if ("7" == block) {
		displayChange_block_7(status);
	}
	if ("8" == block) {
		displayChange_block_8(status);
	}
	if ("9" == block) {
		displayChange_block_9(status);
	}
}

function displayChange_block_0(status) {
	displayChange_field("serial", "", status);
	displayChange_field("fecha", "", status);
	displayChange_field("subcentro", "", status);
	displayChange_field("mov_dinamico", "", status);
	displayChange_field("descripcion", "", status);
	displayChange_field("prefijo_man", "", status);
	displayChange_field("num_cheque", "", status);
	displayChange_field("prefijo", "", status);
}

function displayChange_block_1(status) {
	displayChange_field("novedad_nom", "", status);
	displayChange_field("tercero", "", status);
	displayChange_field("tipo_cuenta", "", status);
	displayChange_field("num_cuenta", "", status);
	displayChange_field("tercero_cuenta", "", status);
	displayChange_field("credito_tarje_tercero", "", status);
	displayChange_field("centro_costo", "", status);
	displayChange_field("movimiento", "", status);
}

function displayChange_block_2(status) {
	displayChange_field("es_cheque", "", status);
	displayChange_field("fecha_cheque", "", status);
	displayChange_field("valor", "", status);
	displayChange_field("excedente_anti", "", status);
	displayChange_field("ref_pago", "", status);
}

function displayChange_block_3(status) {
	displayChange_field("anticipo_pend", "", status);
	displayChange_field("anticipo_auto", "", status);
	displayChange_field("nota_pen", "", status);
	displayChange_field("nota_auto", "", status);
	displayChange_field("ajuste_neg", "", status);
	displayChange_field("ajuste_pos", "", status);
}

function displayChange_block_4(status) {
	displayChange_field("observacion", "", status);
}

function displayChange_block_5(status) {
	displayChange_field("total_debito", "", status);
	displayChange_field("total_credito", "", status);
	displayChange_field("detalles_contables", "", status);
}

function displayChange_block_6(status) {
	displayChange_field("asiento_manual", "", status);
}

function displayChange_block_7(status) {
	displayChange_field("egreso_detalle", "", status);
	displayChange_field("notificacion", "", status);
}

function displayChange_block_8(status) {
	displayChange_field("tot_retefuente", "", status);
	displayChange_field("tot_reteiva", "", status);
	displayChange_field("tot_reteica", "", status);
	displayChange_field("tot_desc", "", status);
	displayChange_field("tot_abono", "", status);
	displayChange_field("tot_gmf", "", status);
	displayChange_field("dife", "", status);
	displayChange_field("total", "", status);
	displayChange_field("tot_saldo", "", status);
}

function displayChange_block_9(status) {
	displayChange_field("adjunto", "", status);
	displayChange_field("usuario", "", status);
}

function displayChange_row(row, status) {
	displayChange_field_serial(row, status);
	displayChange_field_fecha(row, status);
	displayChange_field_subcentro(row, status);
	displayChange_field_mov_dinamico(row, status);
	displayChange_field_descripcion(row, status);
	displayChange_field_prefijo_man(row, status);
	displayChange_field_num_cheque(row, status);
	displayChange_field_prefijo(row, status);
	displayChange_field_novedad_nom(row, status);
	displayChange_field_tercero(row, status);
	displayChange_field_tipo_cuenta(row, status);
	displayChange_field_num_cuenta(row, status);
	displayChange_field_tercero_cuenta(row, status);
	displayChange_field_credito_tarje_tercero(row, status);
	displayChange_field_centro_costo(row, status);
	displayChange_field_movimiento(row, status);
	displayChange_field_es_cheque(row, status);
	displayChange_field_fecha_cheque(row, status);
	displayChange_field_valor(row, status);
	displayChange_field_excedente_anti(row, status);
	displayChange_field_ref_pago(row, status);
	displayChange_field_anticipo_pend(row, status);
	displayChange_field_anticipo_auto(row, status);
	displayChange_field_nota_pen(row, status);
	displayChange_field_nota_auto(row, status);
	displayChange_field_ajuste_neg(row, status);
	displayChange_field_ajuste_pos(row, status);
	displayChange_field_observacion(row, status);
	displayChange_field_total_debito(row, status);
	displayChange_field_total_credito(row, status);
	displayChange_field_detalles_contables(row, status);
	displayChange_field_asiento_manual(row, status);
	displayChange_field_egreso_detalle(row, status);
	displayChange_field_notificacion(row, status);
	displayChange_field_tot_retefuente(row, status);
	displayChange_field_tot_reteiva(row, status);
	displayChange_field_tot_reteica(row, status);
	displayChange_field_tot_desc(row, status);
	displayChange_field_tot_abono(row, status);
	displayChange_field_tot_gmf(row, status);
	displayChange_field_dife(row, status);
	displayChange_field_total(row, status);
	displayChange_field_tot_saldo(row, status);
	displayChange_field_adjunto(row, status);
	displayChange_field_usuario(row, status);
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
	if ("mov_dinamico" == field) {
		displayChange_field_mov_dinamico(row, status);
	}
	if ("descripcion" == field) {
		displayChange_field_descripcion(row, status);
	}
	if ("prefijo_man" == field) {
		displayChange_field_prefijo_man(row, status);
	}
	if ("num_cheque" == field) {
		displayChange_field_num_cheque(row, status);
	}
	if ("prefijo" == field) {
		displayChange_field_prefijo(row, status);
	}
	if ("novedad_nom" == field) {
		displayChange_field_novedad_nom(row, status);
	}
	if ("tercero" == field) {
		displayChange_field_tercero(row, status);
	}
	if ("tipo_cuenta" == field) {
		displayChange_field_tipo_cuenta(row, status);
	}
	if ("num_cuenta" == field) {
		displayChange_field_num_cuenta(row, status);
	}
	if ("tercero_cuenta" == field) {
		displayChange_field_tercero_cuenta(row, status);
	}
	if ("credito_tarje_tercero" == field) {
		displayChange_field_credito_tarje_tercero(row, status);
	}
	if ("centro_costo" == field) {
		displayChange_field_centro_costo(row, status);
	}
	if ("movimiento" == field) {
		displayChange_field_movimiento(row, status);
	}
	if ("es_cheque" == field) {
		displayChange_field_es_cheque(row, status);
	}
	if ("fecha_cheque" == field) {
		displayChange_field_fecha_cheque(row, status);
	}
	if ("valor" == field) {
		displayChange_field_valor(row, status);
	}
	if ("excedente_anti" == field) {
		displayChange_field_excedente_anti(row, status);
	}
	if ("ref_pago" == field) {
		displayChange_field_ref_pago(row, status);
	}
	if ("anticipo_pend" == field) {
		displayChange_field_anticipo_pend(row, status);
	}
	if ("anticipo_auto" == field) {
		displayChange_field_anticipo_auto(row, status);
	}
	if ("nota_pen" == field) {
		displayChange_field_nota_pen(row, status);
	}
	if ("nota_auto" == field) {
		displayChange_field_nota_auto(row, status);
	}
	if ("ajuste_neg" == field) {
		displayChange_field_ajuste_neg(row, status);
	}
	if ("ajuste_pos" == field) {
		displayChange_field_ajuste_pos(row, status);
	}
	if ("observacion" == field) {
		displayChange_field_observacion(row, status);
	}
	if ("total_debito" == field) {
		displayChange_field_total_debito(row, status);
	}
	if ("total_credito" == field) {
		displayChange_field_total_credito(row, status);
	}
	if ("detalles_contables" == field) {
		displayChange_field_detalles_contables(row, status);
	}
	if ("asiento_manual" == field) {
		displayChange_field_asiento_manual(row, status);
	}
	if ("egreso_detalle" == field) {
		displayChange_field_egreso_detalle(row, status);
	}
	if ("notificacion" == field) {
		displayChange_field_notificacion(row, status);
	}
	if ("tot_retefuente" == field) {
		displayChange_field_tot_retefuente(row, status);
	}
	if ("tot_reteiva" == field) {
		displayChange_field_tot_reteiva(row, status);
	}
	if ("tot_reteica" == field) {
		displayChange_field_tot_reteica(row, status);
	}
	if ("tot_desc" == field) {
		displayChange_field_tot_desc(row, status);
	}
	if ("tot_abono" == field) {
		displayChange_field_tot_abono(row, status);
	}
	if ("tot_gmf" == field) {
		displayChange_field_tot_gmf(row, status);
	}
	if ("dife" == field) {
		displayChange_field_dife(row, status);
	}
	if ("total" == field) {
		displayChange_field_total(row, status);
	}
	if ("tot_saldo" == field) {
		displayChange_field_tot_saldo(row, status);
	}
	if ("adjunto" == field) {
		displayChange_field_adjunto(row, status);
	}
	if ("usuario" == field) {
		displayChange_field_usuario(row, status);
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

function displayChange_field_mov_dinamico(row, status) {
}

function displayChange_field_descripcion(row, status) {
}

function displayChange_field_prefijo_man(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_prefijo_man__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_prefijo_man" + row).select2("destroy");
		}
		scJQSelect2Add(row, "prefijo_man");
	}
}

function displayChange_field_num_cheque(row, status) {
}

function displayChange_field_prefijo(row, status) {
}

function displayChange_field_novedad_nom(row, status) {
}

function displayChange_field_tercero(row, status) {
}

function displayChange_field_tipo_cuenta(row, status) {
}

function displayChange_field_num_cuenta(row, status) {
}

function displayChange_field_tercero_cuenta(row, status) {
}

function displayChange_field_credito_tarje_tercero(row, status) {
}

function displayChange_field_centro_costo(row, status) {
}

function displayChange_field_movimiento(row, status) {
}

function displayChange_field_es_cheque(row, status) {
}

function displayChange_field_fecha_cheque(row, status) {
}

function displayChange_field_valor(row, status) {
}

function displayChange_field_excedente_anti(row, status) {
}

function displayChange_field_ref_pago(row, status) {
}

function displayChange_field_anticipo_pend(row, status) {
}

function displayChange_field_anticipo_auto(row, status) {
}

function displayChange_field_nota_pen(row, status) {
}

function displayChange_field_nota_auto(row, status) {
}

function displayChange_field_ajuste_neg(row, status) {
}

function displayChange_field_ajuste_pos(row, status) {
}

function displayChange_field_observacion(row, status) {
}

function displayChange_field_total_debito(row, status) {
}

function displayChange_field_total_credito(row, status) {
}

function displayChange_field_detalles_contables(row, status) {
}

function displayChange_field_asiento_manual(row, status) {
	if ("on" == status && typeof $("#nmsc_iframe_liga_form_bancos_asiento_manual")[0].contentWindow.scRecreateSelect2 === "function") {
		$("#nmsc_iframe_liga_form_bancos_asiento_manual")[0].contentWindow.scRecreateSelect2();
	}
}

function displayChange_field_egreso_detalle(row, status) {
	if ("on" == status && typeof $("#nmsc_iframe_liga_form_egreso_detalle")[0].contentWindow.scRecreateSelect2 === "function") {
		$("#nmsc_iframe_liga_form_egreso_detalle")[0].contentWindow.scRecreateSelect2();
	}
}

function displayChange_field_notificacion(row, status) {
}

function displayChange_field_tot_retefuente(row, status) {
}

function displayChange_field_tot_reteiva(row, status) {
}

function displayChange_field_tot_reteica(row, status) {
}

function displayChange_field_tot_desc(row, status) {
}

function displayChange_field_tot_abono(row, status) {
}

function displayChange_field_tot_gmf(row, status) {
}

function displayChange_field_dife(row, status) {
}

function displayChange_field_total(row, status) {
}

function displayChange_field_tot_saldo(row, status) {
}

function displayChange_field_adjunto(row, status) {
}

function displayChange_field_usuario(row, status) {
}

function scRecreateSelect2() {
	displayChange_field_subcentro("all", "on");
	displayChange_field_prefijo_man("all", "on");
}
function scResetPagesDisplay() {
	$(".sc-form-page").show();
}

function scHidePage(pageNo) {
	$("#id_form_bancos_egreso_form" + pageNo).hide();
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
    },
    onClose: function(dateText, inst) {
      do_ajax_form_bancos_egreso_validate_fecha(iSeqRow);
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
  $("#id_sc_field_fecha_cheque" + iSeqRow).datepicker({
    beforeShow: function(input, inst) {
      var $oField = $(this),
          aParts  = $oField.val().split(" "),
          sTime   = "";
      sc_jq_calendar_value["#id_sc_field_fecha_cheque" + iSeqRow] = $oField.val();
    },
    onClose: function(dateText, inst) {
      do_ajax_form_bancos_egreso_validate_fecha_cheque(iSeqRow);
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
    dateFormat: "<?php echo $this->jqueryCalendarDtFormat("" . str_replace(array('/', 'aaaa', $_SESSION['scriptcase']['reg_conf']['date_sep']), array('', 'yyyy', ''), $this->field_config['fecha_cheque']['date_format']) . "", "" . $_SESSION['scriptcase']['reg_conf']['date_sep'] . ""); ?>",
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
  $("#id_sc_field_adjunto" + iSeqRow).fileupload({
    datatype: "json",
    url: "form_bancos_egreso_ul_save.php",
    dropZone: $("#hidden_field_data_adjunto" + iSeqRow),
    formData: function() {
      return [
        {name: 'param_field', value: 'adjunto'},
        {name: 'param_seq', value: '<?php echo $this->Ini->sc_page; ?>'},
        {name: 'upload_file_row', value: iSeqRow}
      ];
    },
    progress: function(e, data) {
      var loader, progress;
      if (data.lengthComputable && window.FormData !== undefined) {
        loader = $("#id_img_loader_adjunto" + iSeqRow);
        loaderContent = $("#id_img_loader_adjunto" + iSeqRow + " .scProgressBarLoading");
        loaderContent.html("&nbsp;");
        progress = parseInt(data.loaded / data.total * 100, 10);
        loader.show().find("div").css("width", progress + "%");
      }
      else {
        loader = $("#id_ajax_loader_adjunto" + iSeqRow);
        loader.show();
      }
    },
    done: function(e, data) {
      var fileData, respData, respPos, respMsg, thumbDisplay, checkDisplay, var_ajax_img_thumb, oTemp;
      fileData = null;
      respMsg = "";
      if (data && data.result && data.result[0] && data.result[0].body) {
        respData = data.result[0].body.innerText;
        respPos = respData.indexOf("[{");
        if (-1 !== respPos) {
          respMsg = respData.substr(0, respPos);
          respData = respData.substr(respPos);
          fileData = $.parseJSON(respData);
        }
        else {
          respMsg = respData;
        }
      }
      else {
        respData = data.result;
        respPos = respData.indexOf("[{");
        if (-1 !== respPos) {
          respMsg = respData.substr(0, respPos);
          respData = respData.substr(respPos);
          fileData = eval(respData);
        }
        else {
          respMsg = respData;
        }
      }
      if (window.FormData !== undefined)
      {
        $("#id_img_loader_adjunto" + iSeqRow).hide();
      }
      else
      {
        $("#id_ajax_loader_adjunto" + iSeqRow).hide();
      }
      if (null == fileData) {
        if ("" != respMsg) {
          oTemp = {"htmOutput" : "<?php echo $this->Ini->Nm_lang['lang_errm_upld_admn']; ?>"};
          scAjaxShowDebug(oTemp);
        }
        return;
      }
      if (fileData[0].error && "" != fileData[0].error) {
        var uploadErrorMessage = "";
        oResp = {};
        if ("acceptFileTypes" == fileData[0].error) {
          uploadErrorMessage = "<?php echo $this->form_encode_input($this->Ini->Nm_lang['lang_errm_file_invl']) ?>";
        }
        else if ("maxFileSize" == fileData[0].error) {
          uploadErrorMessage = "<?php echo $this->form_encode_input($this->Ini->Nm_lang['lang_errm_file_size']) ?>";
        }
        else if ("minFileSize" == fileData[0].error) {
          uploadErrorMessage = "<?php echo $this->form_encode_input($this->Ini->Nm_lang['lang_errm_file_size']) ?>";
        }
        else if ("emptyFile" == fileData[0].error) {
          uploadErrorMessage = "<?php echo $this->form_encode_input($this->Ini->Nm_lang['lang_errm_file_empty']) ?>";
        }
        scAjaxShowErrorDisplay("table", uploadErrorMessage);
        return;
      }
      $("#id_sc_field_adjunto" + iSeqRow).val("");
      $("#id_sc_field_adjunto_ul_name" + iSeqRow).val(fileData[0].sc_ul_name);
      $("#id_sc_field_adjunto_ul_type" + iSeqRow).val(fileData[0].type);
      $("#id_ajax_doc_adjunto" + iSeqRow).html(fileData[0].name);
      $("#id_ajax_doc_adjunto" + iSeqRow).css("display", "");
      checkDisplay = ("" == fileData[0].sc_random_prot.substr(12)) ? "none" : "";
      $("#chk_ajax_img_adjunto" + iSeqRow).css("display", checkDisplay);
      $("#id_ajax_link_adjunto" + iSeqRow).html(fileData[0].sc_random_prot.substr(12));
    }
  });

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
                         $(t).html("<a href=\"javascript:nm_mostra_doc('0', '"+rs2+"', 'form_bancos_egreso')\">"+$('#id_read_on_'+field+iSeqRow).text()+"</a>");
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
  if (null == specificField || "prefijo_man" == specificField) {
    scJQSelect2Add_prefijo_man(seqRow);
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

function scJQSelect2Add_prefijo_man(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_prefijo_man_obj" : "#id_sc_field_prefijo_man" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_prefijo_man_obj',
      dropdownCssClass: 'css_prefijo_man_obj',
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
  scJQPopupAdd(iLine);
  scJQUploadAdd(iLine);
  scJQSelect2Add(iLine);
  setTimeout(function () { if ('function' == typeof displayChange_field_subcentro) { displayChange_field_subcentro(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_prefijo_man) { displayChange_field_prefijo_man(iLine, "on"); } }, 150);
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

var scBtnGrpStatus = {};
function scBtnGrpShow(sGroup) {
  if (typeof(scBtnGrpShowMobile) === typeof(function(){})) { return scBtnGrpShowMobile(sGroup); };
  $('#sc_btgp_btn_' + sGroup).addClass('selected');
  var btnPos = $('#sc_btgp_btn_' + sGroup).offset();
  scBtnGrpStatus[sGroup] = 'open';
  $('#sc_btgp_btn_' + sGroup).mouseout(function() {
    scBtnGrpStatus[sGroup] = '';
    setTimeout(function() {
      scBtnGrpHide(sGroup, false);
    }, 1000);
  }).mouseover(function() {
    scBtnGrpStatus[sGroup] = 'over';
  });
  $('#sc_btgp_div_' + sGroup + ' span a').click(function() {
    scBtnGrpStatus[sGroup] = 'out';
    scBtnGrpHide(sGroup, false);
  });
  $('#sc_btgp_div_' + sGroup).css({
    'left': btnPos.left
  })
  .mouseover(function() {
    scBtnGrpStatus[sGroup] = 'over';
  })
  .mouseleave(function() {
    scBtnGrpStatus[sGroup] = 'out';
    setTimeout(function() {
      scBtnGrpHide(sGroup, false);
    }, 1000);
  })
  .show('fast');
}
function scBtnGrpHide(sGroup, bForce) {
  if (bForce || 'over' != scBtnGrpStatus[sGroup]) {
    $('#sc_btgp_div_' + sGroup).hide('fast');
    $('#sc_btgp_btn_' + sGroup).addClass('selected');
  }
}
