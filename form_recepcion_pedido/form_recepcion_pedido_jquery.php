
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
  scEventControl_data["num_consecutivo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["fecha_recibido" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["hora_recibido" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["subcentro" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["mov_dinamico" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["transportadora" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["tipo_cuenta" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["guia" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["recibo_factura" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["numuni_esperado" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["num_unidades" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["valor_flete" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["prefijo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["iva_recepcion" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["retefuente" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["reteiva" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["reteica" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["total_flete" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["fotoguia" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["id_oc" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["id_traslado" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["id_inconsistencias" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["tipo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["idmovi" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["centrocosto" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["id_recibido" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["num_consecutivo" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["num_consecutivo" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["fecha_recibido" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["fecha_recibido" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["hora_recibido" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["hora_recibido" + iSeqRow]["change"]) {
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
  if (scEventControl_data["transportadora" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["transportadora" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["tipo_cuenta" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tipo_cuenta" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["guia" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["guia" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["recibo_factura" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["recibo_factura" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["numuni_esperado" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["numuni_esperado" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["num_unidades" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["num_unidades" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["valor_flete" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["valor_flete" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["prefijo" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["prefijo" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["iva_recepcion" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["iva_recepcion" + iSeqRow]["change"]) {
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
  if (scEventControl_data["total_flete" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["total_flete" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["fotoguia" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["fotoguia" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["id_oc" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["id_oc" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["id_traslado" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["id_traslado" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["id_inconsistencias" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["id_inconsistencias" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["tipo" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tipo" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["idmovi" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["idmovi" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["centrocosto" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["centrocosto" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["id_recibido" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["id_recibido" + iSeqRow]["change"]) {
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
  if ("transportadora" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("tipo_cuenta" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("recibo_factura" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("mov_dinamico" + iSeq == fieldName) {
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
  if ("transportadora" + iSeq == fieldName) {
    scEventControl_data[fieldName]["change"]   = true;
    scEventControl_data[fieldName]["original"] = $(oField).val();
    scEventControl_data[fieldName]["calculated"] = $(oField).val();
    return;
  }
  if ("valor_flete" + iSeq == fieldName) {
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
  $('#id_sc_field_id_recibido' + iSeqRow).bind('blur', function() { sc_form_recepcion_pedido_id_recibido_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_form_recepcion_pedido_id_recibido_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_recepcion_pedido_id_recibido_onfocus(this, iSeqRow) });
  $('#id_sc_field_id_oc' + iSeqRow).bind('blur', function() { sc_form_recepcion_pedido_id_oc_onblur(this, iSeqRow) })
                                   .bind('change', function() { sc_form_recepcion_pedido_id_oc_onchange(this, iSeqRow) })
                                   .bind('focus', function() { sc_form_recepcion_pedido_id_oc_onfocus(this, iSeqRow) });
  $('#id_sc_field_fecha_recibido' + iSeqRow).bind('blur', function() { sc_form_recepcion_pedido_fecha_recibido_onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_form_recepcion_pedido_fecha_recibido_onchange(this, iSeqRow) })
                                            .bind('focus', function() { sc_form_recepcion_pedido_fecha_recibido_onfocus(this, iSeqRow) });
  $('#id_sc_field_transportadora' + iSeqRow).bind('blur', function() { sc_form_recepcion_pedido_transportadora_onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_form_recepcion_pedido_transportadora_onchange(this, iSeqRow) })
                                            .bind('focus', function() { sc_form_recepcion_pedido_transportadora_onfocus(this, iSeqRow) });
  $('#id_sc_field_num_unidades' + iSeqRow).bind('blur', function() { sc_form_recepcion_pedido_num_unidades_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_form_recepcion_pedido_num_unidades_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_recepcion_pedido_num_unidades_onfocus(this, iSeqRow) });
  $('#id_sc_field_numuni_esperado' + iSeqRow).bind('blur', function() { sc_form_recepcion_pedido_numuni_esperado_onblur(this, iSeqRow) })
                                             .bind('change', function() { sc_form_recepcion_pedido_numuni_esperado_onchange(this, iSeqRow) })
                                             .bind('focus', function() { sc_form_recepcion_pedido_numuni_esperado_onfocus(this, iSeqRow) });
  $('#id_sc_field_valor_flete' + iSeqRow).bind('blur', function() { sc_form_recepcion_pedido_valor_flete_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_form_recepcion_pedido_valor_flete_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_recepcion_pedido_valor_flete_onfocus(this, iSeqRow) });
  $('#id_sc_field_recibo_factura' + iSeqRow).bind('blur', function() { sc_form_recepcion_pedido_recibo_factura_onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_form_recepcion_pedido_recibo_factura_onchange(this, iSeqRow) })
                                            .bind('focus', function() { sc_form_recepcion_pedido_recibo_factura_onfocus(this, iSeqRow) });
  $('#id_sc_field_guia' + iSeqRow).bind('blur', function() { sc_form_recepcion_pedido_guia_onblur(this, iSeqRow) })
                                  .bind('change', function() { sc_form_recepcion_pedido_guia_onchange(this, iSeqRow) })
                                  .bind('focus', function() { sc_form_recepcion_pedido_guia_onfocus(this, iSeqRow) });
  $('#id_sc_field_id_traslado' + iSeqRow).bind('blur', function() { sc_form_recepcion_pedido_id_traslado_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_form_recepcion_pedido_id_traslado_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_recepcion_pedido_id_traslado_onfocus(this, iSeqRow) });
  $('#id_sc_field_centrocosto' + iSeqRow).bind('blur', function() { sc_form_recepcion_pedido_centrocosto_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_form_recepcion_pedido_centrocosto_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_recepcion_pedido_centrocosto_onfocus(this, iSeqRow) });
  $('#id_sc_field_estado' + iSeqRow).bind('change', function() { sc_form_recepcion_pedido_estado_onchange(this, iSeqRow) });
  $('#id_sc_field_hora_recibido' + iSeqRow).bind('blur', function() { sc_form_recepcion_pedido_hora_recibido_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_form_recepcion_pedido_hora_recibido_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_form_recepcion_pedido_hora_recibido_onfocus(this, iSeqRow) });
  $('#id_sc_field_tipo' + iSeqRow).bind('blur', function() { sc_form_recepcion_pedido_tipo_onblur(this, iSeqRow) })
                                  .bind('change', function() { sc_form_recepcion_pedido_tipo_onchange(this, iSeqRow) })
                                  .bind('focus', function() { sc_form_recepcion_pedido_tipo_onfocus(this, iSeqRow) });
  $('#id_sc_field_id_inconsistencias' + iSeqRow).bind('blur', function() { sc_form_recepcion_pedido_id_inconsistencias_onblur(this, iSeqRow) })
                                                .bind('change', function() { sc_form_recepcion_pedido_id_inconsistencias_onchange(this, iSeqRow) })
                                                .bind('focus', function() { sc_form_recepcion_pedido_id_inconsistencias_onfocus(this, iSeqRow) });
  $('#id_sc_field_tipo_cuenta' + iSeqRow).bind('blur', function() { sc_form_recepcion_pedido_tipo_cuenta_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_form_recepcion_pedido_tipo_cuenta_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_recepcion_pedido_tipo_cuenta_onfocus(this, iSeqRow) });
  $('#id_sc_field_num_consecutivo' + iSeqRow).bind('blur', function() { sc_form_recepcion_pedido_num_consecutivo_onblur(this, iSeqRow) })
                                             .bind('change', function() { sc_form_recepcion_pedido_num_consecutivo_onchange(this, iSeqRow) })
                                             .bind('focus', function() { sc_form_recepcion_pedido_num_consecutivo_onfocus(this, iSeqRow) });
  $('#id_sc_field_retefuente' + iSeqRow).bind('blur', function() { sc_form_recepcion_pedido_retefuente_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_form_recepcion_pedido_retefuente_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_recepcion_pedido_retefuente_onfocus(this, iSeqRow) });
  $('#id_sc_field_reteica' + iSeqRow).bind('blur', function() { sc_form_recepcion_pedido_reteica_onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_form_recepcion_pedido_reteica_onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_recepcion_pedido_reteica_onfocus(this, iSeqRow) });
  $('#id_sc_field_reteiva' + iSeqRow).bind('blur', function() { sc_form_recepcion_pedido_reteiva_onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_form_recepcion_pedido_reteiva_onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_recepcion_pedido_reteiva_onfocus(this, iSeqRow) });
  $('#id_sc_field_iva_recepcion' + iSeqRow).bind('blur', function() { sc_form_recepcion_pedido_iva_recepcion_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_form_recepcion_pedido_iva_recepcion_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_form_recepcion_pedido_iva_recepcion_onfocus(this, iSeqRow) });
  $('#id_sc_field_total_flete' + iSeqRow).bind('blur', function() { sc_form_recepcion_pedido_total_flete_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_form_recepcion_pedido_total_flete_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_recepcion_pedido_total_flete_onfocus(this, iSeqRow) });
  $('#id_sc_field_causada' + iSeqRow).bind('change', function() { sc_form_recepcion_pedido_causada_onchange(this, iSeqRow) });
  $('#id_sc_field_prefijo' + iSeqRow).bind('blur', function() { sc_form_recepcion_pedido_prefijo_onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_form_recepcion_pedido_prefijo_onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_recepcion_pedido_prefijo_onfocus(this, iSeqRow) });
  $('#id_sc_field_idmovi' + iSeqRow).bind('blur', function() { sc_form_recepcion_pedido_idmovi_onblur(this, iSeqRow) })
                                    .bind('change', function() { sc_form_recepcion_pedido_idmovi_onchange(this, iSeqRow) })
                                    .bind('focus', function() { sc_form_recepcion_pedido_idmovi_onfocus(this, iSeqRow) });
  $('#id_sc_field_mov_dinamico' + iSeqRow).bind('blur', function() { sc_form_recepcion_pedido_mov_dinamico_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_form_recepcion_pedido_mov_dinamico_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_recepcion_pedido_mov_dinamico_onfocus(this, iSeqRow) });
  $('#id_sc_field_subcentro' + iSeqRow).bind('blur', function() { sc_form_recepcion_pedido_subcentro_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_form_recepcion_pedido_subcentro_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_recepcion_pedido_subcentro_onfocus(this, iSeqRow) });
  $('#id_sc_field_fotoguia' + iSeqRow).bind('blur', function() { sc_form_recepcion_pedido_fotoguia_onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_form_recepcion_pedido_fotoguia_onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_recepcion_pedido_fotoguia_onfocus(this, iSeqRow) });
} // scJQEventsAdd

function sc_form_recepcion_pedido_id_recibido_onblur(oThis, iSeqRow) {
  do_ajax_form_recepcion_pedido_validate_id_recibido();
  scCssBlur(oThis);
}

function sc_form_recepcion_pedido_id_recibido_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_recepcion_pedido_id_recibido_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_recepcion_pedido_id_oc_onblur(oThis, iSeqRow) {
  do_ajax_form_recepcion_pedido_validate_id_oc();
  scCssBlur(oThis);
}

function sc_form_recepcion_pedido_id_oc_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_recepcion_pedido_id_oc_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_recepcion_pedido_fecha_recibido_onblur(oThis, iSeqRow) {
  do_ajax_form_recepcion_pedido_validate_fecha_recibido();
  scCssBlur(oThis);
}

function sc_form_recepcion_pedido_fecha_recibido_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_recepcion_pedido_fecha_recibido_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_recepcion_pedido_transportadora_onblur(oThis, iSeqRow) {
  do_ajax_form_recepcion_pedido_validate_transportadora();
  scCssBlur(oThis);
}

function sc_form_recepcion_pedido_transportadora_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_form_recepcion_pedido_event_transportadora_onchange();
}

function sc_form_recepcion_pedido_transportadora_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_recepcion_pedido_num_unidades_onblur(oThis, iSeqRow) {
  do_ajax_form_recepcion_pedido_validate_num_unidades();
  scCssBlur(oThis);
}

function sc_form_recepcion_pedido_num_unidades_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_recepcion_pedido_num_unidades_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_recepcion_pedido_numuni_esperado_onblur(oThis, iSeqRow) {
  do_ajax_form_recepcion_pedido_validate_numuni_esperado();
  scCssBlur(oThis);
}

function sc_form_recepcion_pedido_numuni_esperado_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_recepcion_pedido_numuni_esperado_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_recepcion_pedido_valor_flete_onblur(oThis, iSeqRow) {
  do_ajax_form_recepcion_pedido_validate_valor_flete();
  scCssBlur(oThis);
}

function sc_form_recepcion_pedido_valor_flete_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_form_recepcion_pedido_event_valor_flete_onchange();
}

function sc_form_recepcion_pedido_valor_flete_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_recepcion_pedido_recibo_factura_onblur(oThis, iSeqRow) {
  do_ajax_form_recepcion_pedido_validate_recibo_factura();
  scCssBlur(oThis);
}

function sc_form_recepcion_pedido_recibo_factura_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_recepcion_pedido_recibo_factura_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_recepcion_pedido_guia_onblur(oThis, iSeqRow) {
  do_ajax_form_recepcion_pedido_validate_guia();
  scCssBlur(oThis);
}

function sc_form_recepcion_pedido_guia_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_recepcion_pedido_guia_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_recepcion_pedido_id_traslado_onblur(oThis, iSeqRow) {
  do_ajax_form_recepcion_pedido_validate_id_traslado();
  scCssBlur(oThis);
}

function sc_form_recepcion_pedido_id_traslado_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_recepcion_pedido_id_traslado_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_recepcion_pedido_centrocosto_onblur(oThis, iSeqRow) {
  do_ajax_form_recepcion_pedido_validate_centrocosto();
  scCssBlur(oThis);
}

function sc_form_recepcion_pedido_centrocosto_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_recepcion_pedido_centrocosto_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_recepcion_pedido_estado_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_recepcion_pedido_hora_recibido_onblur(oThis, iSeqRow) {
  do_ajax_form_recepcion_pedido_validate_hora_recibido();
  scCssBlur(oThis);
}

function sc_form_recepcion_pedido_hora_recibido_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_recepcion_pedido_hora_recibido_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_recepcion_pedido_tipo_onblur(oThis, iSeqRow) {
  do_ajax_form_recepcion_pedido_validate_tipo();
  scCssBlur(oThis);
}

function sc_form_recepcion_pedido_tipo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_recepcion_pedido_tipo_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_recepcion_pedido_id_inconsistencias_onblur(oThis, iSeqRow) {
  do_ajax_form_recepcion_pedido_validate_id_inconsistencias();
  scCssBlur(oThis);
}

function sc_form_recepcion_pedido_id_inconsistencias_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_recepcion_pedido_id_inconsistencias_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_recepcion_pedido_tipo_cuenta_onblur(oThis, iSeqRow) {
  do_ajax_form_recepcion_pedido_validate_tipo_cuenta();
  scCssBlur(oThis);
}

function sc_form_recepcion_pedido_tipo_cuenta_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_recepcion_pedido_tipo_cuenta_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_recepcion_pedido_num_consecutivo_onblur(oThis, iSeqRow) {
  do_ajax_form_recepcion_pedido_validate_num_consecutivo();
  scCssBlur(oThis);
}

function sc_form_recepcion_pedido_num_consecutivo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_recepcion_pedido_num_consecutivo_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_recepcion_pedido_retefuente_onblur(oThis, iSeqRow) {
  do_ajax_form_recepcion_pedido_validate_retefuente();
  scCssBlur(oThis);
}

function sc_form_recepcion_pedido_retefuente_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_recepcion_pedido_retefuente_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_recepcion_pedido_reteica_onblur(oThis, iSeqRow) {
  do_ajax_form_recepcion_pedido_validate_reteica();
  scCssBlur(oThis);
}

function sc_form_recepcion_pedido_reteica_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_recepcion_pedido_reteica_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_recepcion_pedido_reteiva_onblur(oThis, iSeqRow) {
  do_ajax_form_recepcion_pedido_validate_reteiva();
  scCssBlur(oThis);
}

function sc_form_recepcion_pedido_reteiva_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_recepcion_pedido_reteiva_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_recepcion_pedido_iva_recepcion_onblur(oThis, iSeqRow) {
  do_ajax_form_recepcion_pedido_validate_iva_recepcion();
  scCssBlur(oThis);
}

function sc_form_recepcion_pedido_iva_recepcion_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_recepcion_pedido_iva_recepcion_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_recepcion_pedido_total_flete_onblur(oThis, iSeqRow) {
  do_ajax_form_recepcion_pedido_validate_total_flete();
  scCssBlur(oThis);
}

function sc_form_recepcion_pedido_total_flete_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_recepcion_pedido_total_flete_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_recepcion_pedido_causada_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_recepcion_pedido_prefijo_onblur(oThis, iSeqRow) {
  do_ajax_form_recepcion_pedido_validate_prefijo();
  scCssBlur(oThis);
}

function sc_form_recepcion_pedido_prefijo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_recepcion_pedido_prefijo_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_recepcion_pedido_idmovi_onblur(oThis, iSeqRow) {
  do_ajax_form_recepcion_pedido_validate_idmovi();
  scCssBlur(oThis);
}

function sc_form_recepcion_pedido_idmovi_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_recepcion_pedido_idmovi_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_recepcion_pedido_mov_dinamico_onblur(oThis, iSeqRow) {
  do_ajax_form_recepcion_pedido_validate_mov_dinamico();
  scCssBlur(oThis);
}

function sc_form_recepcion_pedido_mov_dinamico_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_form_recepcion_pedido_event_mov_dinamico_onchange();
}

function sc_form_recepcion_pedido_mov_dinamico_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_recepcion_pedido_subcentro_onblur(oThis, iSeqRow) {
  do_ajax_form_recepcion_pedido_validate_subcentro();
  scCssBlur(oThis);
}

function sc_form_recepcion_pedido_subcentro_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_form_recepcion_pedido_event_subcentro_onchange();
}

function sc_form_recepcion_pedido_subcentro_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_recepcion_pedido_fotoguia_onblur(oThis, iSeqRow) {
  scCssBlur(oThis);
}

function sc_form_recepcion_pedido_fotoguia_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_recepcion_pedido_fotoguia_onfocus(oThis, iSeqRow) {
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
	displayChange_field("num_consecutivo", "", status);
	displayChange_field("fecha_recibido", "", status);
	displayChange_field("hora_recibido", "", status);
	displayChange_field("subcentro", "", status);
	displayChange_field("mov_dinamico", "", status);
	displayChange_field("transportadora", "", status);
	displayChange_field("tipo_cuenta", "", status);
	displayChange_field("guia", "", status);
	displayChange_field("recibo_factura", "", status);
	displayChange_field("numuni_esperado", "", status);
	displayChange_field("num_unidades", "", status);
	displayChange_field("valor_flete", "", status);
	displayChange_field("prefijo", "", status);
}

function displayChange_block_1(status) {
	displayChange_field("iva_recepcion", "", status);
	displayChange_field("retefuente", "", status);
	displayChange_field("reteiva", "", status);
	displayChange_field("reteica", "", status);
	displayChange_field("total_flete", "", status);
}

function displayChange_block_2(status) {
	displayChange_field("fotoguia", "", status);
	displayChange_field("id_oc", "", status);
	displayChange_field("id_traslado", "", status);
	displayChange_field("id_inconsistencias", "", status);
	displayChange_field("tipo", "", status);
	displayChange_field("idmovi", "", status);
	displayChange_field("centrocosto", "", status);
	displayChange_field("id_recibido", "", status);
}

function displayChange_row(row, status) {
	displayChange_field_num_consecutivo(row, status);
	displayChange_field_fecha_recibido(row, status);
	displayChange_field_hora_recibido(row, status);
	displayChange_field_subcentro(row, status);
	displayChange_field_mov_dinamico(row, status);
	displayChange_field_transportadora(row, status);
	displayChange_field_tipo_cuenta(row, status);
	displayChange_field_guia(row, status);
	displayChange_field_recibo_factura(row, status);
	displayChange_field_numuni_esperado(row, status);
	displayChange_field_num_unidades(row, status);
	displayChange_field_valor_flete(row, status);
	displayChange_field_prefijo(row, status);
	displayChange_field_iva_recepcion(row, status);
	displayChange_field_retefuente(row, status);
	displayChange_field_reteiva(row, status);
	displayChange_field_reteica(row, status);
	displayChange_field_total_flete(row, status);
	displayChange_field_fotoguia(row, status);
	displayChange_field_id_oc(row, status);
	displayChange_field_id_traslado(row, status);
	displayChange_field_id_inconsistencias(row, status);
	displayChange_field_tipo(row, status);
	displayChange_field_idmovi(row, status);
	displayChange_field_centrocosto(row, status);
	displayChange_field_id_recibido(row, status);
}

function displayChange_field(field, row, status) {
	if ("num_consecutivo" == field) {
		displayChange_field_num_consecutivo(row, status);
	}
	if ("fecha_recibido" == field) {
		displayChange_field_fecha_recibido(row, status);
	}
	if ("hora_recibido" == field) {
		displayChange_field_hora_recibido(row, status);
	}
	if ("subcentro" == field) {
		displayChange_field_subcentro(row, status);
	}
	if ("mov_dinamico" == field) {
		displayChange_field_mov_dinamico(row, status);
	}
	if ("transportadora" == field) {
		displayChange_field_transportadora(row, status);
	}
	if ("tipo_cuenta" == field) {
		displayChange_field_tipo_cuenta(row, status);
	}
	if ("guia" == field) {
		displayChange_field_guia(row, status);
	}
	if ("recibo_factura" == field) {
		displayChange_field_recibo_factura(row, status);
	}
	if ("numuni_esperado" == field) {
		displayChange_field_numuni_esperado(row, status);
	}
	if ("num_unidades" == field) {
		displayChange_field_num_unidades(row, status);
	}
	if ("valor_flete" == field) {
		displayChange_field_valor_flete(row, status);
	}
	if ("prefijo" == field) {
		displayChange_field_prefijo(row, status);
	}
	if ("iva_recepcion" == field) {
		displayChange_field_iva_recepcion(row, status);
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
	if ("total_flete" == field) {
		displayChange_field_total_flete(row, status);
	}
	if ("fotoguia" == field) {
		displayChange_field_fotoguia(row, status);
	}
	if ("id_oc" == field) {
		displayChange_field_id_oc(row, status);
	}
	if ("id_traslado" == field) {
		displayChange_field_id_traslado(row, status);
	}
	if ("id_inconsistencias" == field) {
		displayChange_field_id_inconsistencias(row, status);
	}
	if ("tipo" == field) {
		displayChange_field_tipo(row, status);
	}
	if ("idmovi" == field) {
		displayChange_field_idmovi(row, status);
	}
	if ("centrocosto" == field) {
		displayChange_field_centrocosto(row, status);
	}
	if ("id_recibido" == field) {
		displayChange_field_id_recibido(row, status);
	}
}

function displayChange_field_num_consecutivo(row, status) {
}

function displayChange_field_fecha_recibido(row, status) {
}

function displayChange_field_hora_recibido(row, status) {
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

function displayChange_field_transportadora(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_transportadora__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_transportadora" + row).select2("destroy");
		}
		scJQSelect2Add(row, "transportadora");
	}
}

function displayChange_field_tipo_cuenta(row, status) {
}

function displayChange_field_guia(row, status) {
}

function displayChange_field_recibo_factura(row, status) {
}

function displayChange_field_numuni_esperado(row, status) {
}

function displayChange_field_num_unidades(row, status) {
}

function displayChange_field_valor_flete(row, status) {
}

function displayChange_field_prefijo(row, status) {
}

function displayChange_field_iva_recepcion(row, status) {
}

function displayChange_field_retefuente(row, status) {
}

function displayChange_field_reteiva(row, status) {
}

function displayChange_field_reteica(row, status) {
}

function displayChange_field_total_flete(row, status) {
}

function displayChange_field_fotoguia(row, status) {
}

function displayChange_field_id_oc(row, status) {
}

function displayChange_field_id_traslado(row, status) {
}

function displayChange_field_id_inconsistencias(row, status) {
}

function displayChange_field_tipo(row, status) {
}

function displayChange_field_idmovi(row, status) {
}

function displayChange_field_centrocosto(row, status) {
}

function displayChange_field_id_recibido(row, status) {
}

function scRecreateSelect2() {
	displayChange_field_subcentro("all", "on");
	displayChange_field_transportadora("all", "on");
}
function scResetPagesDisplay() {
	$(".sc-form-page").show();
}

function scHidePage(pageNo) {
	$("#id_form_recepcion_pedido_form" + pageNo).hide();
}

function scCheckNoPageSelected() {
	if (!$(".sc-form-page").filter(".scTabActive").filter(":visible").length) {
		var inactiveTabs = $(".sc-form-page").filter(".scTabInactive").filter(":visible");
		if (inactiveTabs.length) {
			var tabNo = $(inactiveTabs[0]).attr("id").substr(29);
		}
	}
}
var sc_jq_timepicker_value = {};

function scJQTimePickerAdd(iSeqRow) {
  $("#id_sc_field_hora_recibido" + iSeqRow).timepicker({
    beforeShow: function(input, inst) {
      var $oField = $(this),
          aParts  = $oField.val().split(" "),
          sTime   = "";
      sc_jq_timepicker_value["#id_sc_field_hora_recibido" + iSeqRow] = $oField.val();
    },
    onClose: function(dateText, inst) {
      if (sc_jq_timepicker_value["#id_sc_field_hora_recibido" + iSeqRow] != dateText) {
        $("#id_sc_field_hora_recibido" + iSeqRow).trigger('change');
      }
    },
    hourText: "<?php   echo html_entity_decode($this->Ini->Nm_lang['lang_jscr_hour'], ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>",
    minuteText: "<?php echo html_entity_decode($this->Ini->Nm_lang['lang_jscr_mint'], ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>",
    timeSeparator: ":",
  });

} // scJQTimePickerAdd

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
                         $(t).html("<a href=\"javascript:nm_mostra_doc('0', '"+rs2+"', 'form_recepcion_pedido')\">"+$('#id_read_on_'+field+iSeqRow).text()+"</a>");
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
});<?php

if (isset($GLOBALS['erro_incl']) && 1 == $GLOBALS['erro_incl'] && isset($this->ul_info_fotoguia) && '' != $this->ul_info_fotoguia)
{
    $aTmpUploads = explode('@scl@', $this->ul_info_fotoguia);
?>
var scUploadCount_fotoguia = <?php echo sizeof($aTmpUploads); ?>;
var scUploadQueue_fotoguia = new Array("<?php echo implode('", "', $aTmpUploads); ?>");
<?php
}
else
{
?>
var scUploadCount_fotoguia = 0;
var scUploadQueue_fotoguia = new Array();
<?php
}

?>
var scUploadFiles_fotoguia = 0;
var scFileQ_fotoguia = [];
function scJQMultiUploadAdd(iSeqRow) {
  $("#id_sc_field_fotoguia" + iSeqRow).fileupload({
    datatype: "json",
    url: "form_recepcion_pedido_ul_save.php",
    dropZone: $("#id_sc_dragdrop_fotoguia" + iSeqRow),
    formData: function() {
      return [
        {name: 'param_field', value: 'fotoguia'},
        {name: 'param_seq', value: '<?php echo $this->Ini->sc_page; ?>'},
        {name: 'upload_file_row', value: iSeqRow}
      ];
    },
    add: function (e, data) {
      var $elemSubmit, $divUpload, htmlUpload;
      $elemSubmit = $("#id_sc_submit_fotoguia" + iSeqRow);
      if (!$elemSubmit.hasClass("sc_upload_submit")) {
        $elemSubmit.click(function () {
          data.submit();
        }).add("sc_upload_submit");
      }
      $divUpload = $("#id_sc_upload_todo_fotoguia" + iSeqRow);
      $.each(data.files, function (index, file) {
        var tableUploadId = 'id_sc_file_fotoguia_' + scUploadFiles_fotoguia;
        scFileQ_fotoguia.push(file.name);
        htmlUpload = $("<table id='" + tableUploadId + "' style='border-collapse: collapse; border-width: 0'><tr><td style='padding: 0'><img src='" + sc_img_mupload_pending + "' style='border-width: 0' title='<?php echo $this->Ini->Nm_lang['lang_upload_pending'] ?>' /></td><td class='sc_ui_mu_status_fotoguia' style='padding: 1px 5px 1px 2px; white-space: nowrap'>" + file.name + " <a href='javascript:scJQMultiUploadRemove_fotoguia(\"" + tableUploadId + "\", \"" + file.name + "\")'><img src='<?php echo $this->Ini->path_icones ?>/scriptcase__NM__trash.gif' style='border-width: 0; vertical-align: middle'></a></td><td style='padding: 1px 5px'><?php echo $this->Ini->Nm_lang['lang_errm_mu_pending'] ?></td></table>");
        $divUpload.append(htmlUpload);
        scUploadFiles_fotoguia++;
      });
      sc_mupload_ok = false;
      scJQMultiFixStatus("fotoguia");
    },
    send: function (e, data) {
      if (scFileQ_fotoguia.includes(data.files[0].name)) {
        scFileQ_fotoguia.splice(scFileQ_fotoguia.indexOf(data.files[0].name), 1);
      } else {
        e.preventDefault();
      }
    },
    progressall: function (e, data) {
      var loader, progress;
      if (data.lengthComputable && window.FormData !== undefined) {
        loader = $("#id_img_loader_fotoguia" + iSeqRow);
        progress = parseInt(data.loaded / data.total * 100, 10);
        loader.show().find("div").css("width", progress + "%");
      }
      else {
        loader = $("#id_ajax_loader_fotoguia" + iSeqRow);
        loader.show();
      }
    },
    done: function(e, data) {
      var i, fileData, respData, respPos, respMsg, $loader, $elemSubmit, $divUploadTodo, $divUploadDone, oTemp;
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
        $loader = $("#id_img_loader_fotoguia" + iSeqRow);
        $loader.hide();
      }
      else
      {
        $loader = $("#id_ajax_loader_fotoguia" + iSeqRow);
        $loader.hide();
      }
      if (null == fileData) {
        if ("" != respMsg) {
          oTemp = {"htmOutput" : "<?php echo $this->Ini->Nm_lang['lang_errm_upld_admn']; ?>"};
          scAjaxShowDebug(oTemp);
        }
        return;
      }
      if (fileData[0].error && "" != fileData[0].error) {
        var uploadErrorMessage = fileData[0].error;
        oResp = {};
        if ("acceptFileTypes" == fileData[0].error) {
          uploadErrorMessage = "<?php echo $this->form_encode_input($this->Ini->Nm_lang['lang_errm_file_invl']) ?>";
        }
        else if ("maxFileSize" == fileData[0].error) {
          uploadErrorMessage = "<?php echo $this->form_encode_input($this->Ini->Nm_lang['lang_errm_file_size']) ?>";
        }
        else if ("emptyFile" == fileData[0].error) {
          uploadErrorMessage = "<?php echo $this->form_encode_input($this->Ini->Nm_lang['lang_errm_file_empty']) ?>";
        }
        scAjaxShowErrorDisplay("table", uploadErrorMessage);
        return;
      }
      $elemSubmit = $("#id_sc_submit_fotoguia" + iSeqRow);
      $elemSubmit.unbind("click").removeClass("sc_upload_submit");
      $divUploadTodo = $("#id_sc_upload_todo_fotoguia" + iSeqRow);
      $divUploadTodo.html("");
      $divUploadDone = $("#id_sc_upload_done_fotoguia" + iSeqRow);
      for (i = 0; i < fileData.length; i++) {
        scUploadCount_fotoguia++;
        scUploadQueue_fotoguia.push("add@sci@" + fileData[i].name_prot + "@sci@" + fileData[i].sc_random_prot + "@sci@" + scUploadCount_fotoguia);
        $divUploadDone.html($divUploadDone.html() + "<table id='id_sc_fileok_fotoguia_" + scUploadCount_fotoguia + "' style='border-collapse: collapse; border-width: 0'><tr><td style='padding: 0'><img src='" + sc_img_mupload_finished + "' style='border-width: 0' title='<?php echo $this->Ini->Nm_lang['lang_upload_completed'] ?>' /></td><td class='sc_ui_mu_status_fotoguia' style='padding: 1px 5px 1px 2px; white-space: nowrap'>" + fileData[i].name + "&nbsp;<a href='javascript:scJQMultiUploadCancel_fotoguia(" + scUploadCount_fotoguia + ")'><img src='<?php echo $this->Ini->path_icones ?>/scriptcase__NM__trash.gif' style='border-width: 0; vertical-align: middle'></a></td><td style='padding: 1px 5px'><?php echo $this->Ini->Nm_lang['lang_errm_mu_complete'] ?></td></tr></table>");
      }
      sc_mupload_ok = true;
      scJQMultiFixStatus("fotoguia");
    }
  });

} // scJQMultiUploadAdd

function scJQMultiFixStatus(fieldName) {
  var i, maxWidth = 0, $itemList;
  $itemList = $(".sc_ui_mu_status_" + fieldName);
  for (i = 0; i < $itemList.length; i++) {
    maxWidth = Math.max(maxWidth, $($itemList[i]).width());
  }
  if (0 < maxWidth) {
    $itemList.css("width", maxWidth + "px");
  }
} // scJQMultiFixStatus

function scJQMultiUploadPrepare_fotoguia() {
  var i, $delItems = $(".id_mu_chkbx_fotoguia:checked");
  for (i = 0; i < $delItems.length; i++) {
    scUploadCount_fotoguia++;
    scUploadQueue_fotoguia.push("del@sci@" + $($delItems[i]).val() + "@sci@@sci@" + scUploadCount_fotoguia);
  }
  return scUploadQueue_fotoguia.join("@scl@");
} // scJQMultiUploadPrepare_fotoguia

function scJQMultiUploadCancel_fotoguia(itemIndex) {
  var i, ulInfo;
  for (i = 0; i < scUploadQueue_fotoguia.length; i++) {
    ulInfo = scUploadQueue_fotoguia[i].split("@sci@");
    if (ulInfo[3] == itemIndex) {
      scUploadQueue_fotoguia.splice(i, 1);
      $("#id_sc_fileok_fotoguia_" + itemIndex).hide();
    }
  }
} // scJQMultiUploadCancel_fotoguia

function scJQMultiUploadRemove_fotoguia(tableRow, fileName) {
  if (scFileQ_fotoguia.includes(fileName)) {
    scFileQ_fotoguia.splice(scFileQ_fotoguia.indexOf(fileName), 1);
  }
  $("#" + tableRow).remove();
} // scJQMultiUploadRemove_fotoguia

function scJQSelect2Add(seqRow, specificField) {
  if (null == specificField || "subcentro" == specificField) {
    scJQSelect2Add_subcentro(seqRow);
  }
  if (null == specificField || "transportadora" == specificField) {
    scJQSelect2Add_transportadora(seqRow);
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

function scJQSelect2Add_transportadora(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_transportadora_obj" : "#id_sc_field_transportadora" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_transportadora_obj',
      dropdownCssClass: 'css_transportadora_obj',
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
  scJQTimePickerAdd(iLine);
  scJQUploadAdd(iLine);
  scJQMultiUploadAdd(iLine);
  scJQSelect2Add(iLine);
  setTimeout(function () { if ('function' == typeof displayChange_field_subcentro) { displayChange_field_subcentro(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_transportadora) { displayChange_field_transportadora(iLine, "on"); } }, 150);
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

