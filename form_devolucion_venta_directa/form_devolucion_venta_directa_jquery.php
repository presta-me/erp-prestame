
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
  scEventControl_data["consecutivo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["fecha" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["tipo_devolucion_venta" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cod_prov" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["factura_compra" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cliente" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["documento_factura" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["subcentro" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["auxtipo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["observacion" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["tipocuenta" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["mov_inventario" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["prefijo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["factura" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cantitems" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["subtotal" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["descuento" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["iva" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["impo_consumo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["impo_consumo2" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["retefuente" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["reteiva" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["reteica" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["valor" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["v_letras" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["usuario" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["centro_costo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["estado" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["detalle_producto" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["consecutivo" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["consecutivo" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["fecha" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["fecha" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["tipo_devolucion_venta" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tipo_devolucion_venta" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cod_prov" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cod_prov" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["factura_compra" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["factura_compra" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cliente" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cliente" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["documento_factura" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["documento_factura" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["subcentro" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["subcentro" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["auxtipo" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["auxtipo" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["observacion" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["observacion" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["tipocuenta" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tipocuenta" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["mov_inventario" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["mov_inventario" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["prefijo" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["prefijo" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["factura" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["factura" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cantitems" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cantitems" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["subtotal" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["subtotal" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["descuento" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["descuento" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["iva" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["iva" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["impo_consumo" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["impo_consumo" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["impo_consumo2" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["impo_consumo2" + iSeqRow]["change"]) {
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
  if (scEventControl_data["valor" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["valor" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["v_letras" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["v_letras" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["usuario" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["usuario" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["centro_costo" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["centro_costo" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["estado" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["estado" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["detalle_producto" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["detalle_producto" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cliente" + iSeqRow]["autocomp"]) {
    return true;
  }
  if (scEventControl_data["cod_prov" + iSeqRow]["autocomp"]) {
    return true;
  }
  return false;
} // scEventControl_active

function scEventControl_onFocus(oField, iSeq) {
  var fieldId, fieldName;
  fieldId = $(oField).attr("id");
  fieldName = fieldId.substr(12);
  scEventControl_data[fieldName]["blur"] = true;
  if ("tipo_devolucion_venta" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("subcentro" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("auxtipo" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("tipocuenta" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("mov_dinamico" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("auxtipo" + iSeq == fieldName) {
    scEventControl_data[fieldName]["change"]   = true;
    scEventControl_data[fieldName]["original"] = $(oField).val();
    scEventControl_data[fieldName]["calculated"] = $(oField).val();
    return;
  }
  if ("cliente" + iSeq == fieldName) {
    scEventControl_data[fieldName]["change"]   = true;
    scEventControl_data[fieldName]["original"] = $(oField).val();
    scEventControl_data[fieldName]["calculated"] = $(oField).val();
    return;
  }
  if ("documento_factura" + iSeq == fieldName) {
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
  if ("tipo_devolucion_venta" + iSeq == fieldName) {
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
  $('#id_sc_field_id_t' + iSeqRow).bind('change', function() { sc_form_devolucion_venta_directa_id_t_onchange(this, iSeqRow) });
  $('#id_sc_field_cliente' + iSeqRow).bind('blur', function() { sc_form_devolucion_venta_directa_cliente_onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_form_devolucion_venta_directa_cliente_onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_devolucion_venta_directa_cliente_onfocus(this, iSeqRow) });
  $('#id_sc_field_usuario' + iSeqRow).bind('blur', function() { sc_form_devolucion_venta_directa_usuario_onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_form_devolucion_venta_directa_usuario_onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_devolucion_venta_directa_usuario_onfocus(this, iSeqRow) });
  $('#id_sc_field_centro_costo' + iSeqRow).bind('blur', function() { sc_form_devolucion_venta_directa_centro_costo_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_form_devolucion_venta_directa_centro_costo_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_devolucion_venta_directa_centro_costo_onfocus(this, iSeqRow) });
  $('#id_sc_field_fecha' + iSeqRow).bind('blur', function() { sc_form_devolucion_venta_directa_fecha_onblur(this, iSeqRow) })
                                   .bind('change', function() { sc_form_devolucion_venta_directa_fecha_onchange(this, iSeqRow) })
                                   .bind('focus', function() { sc_form_devolucion_venta_directa_fecha_onfocus(this, iSeqRow) });
  $('#id_sc_field_fecha_hora' + iSeqRow).bind('blur', function() { sc_form_devolucion_venta_directa_fecha_hora_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_form_devolucion_venta_directa_fecha_hora_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_devolucion_venta_directa_fecha_hora_onfocus(this, iSeqRow) });
  $('#id_sc_field_valor' + iSeqRow).bind('blur', function() { sc_form_devolucion_venta_directa_valor_onblur(this, iSeqRow) })
                                   .bind('change', function() { sc_form_devolucion_venta_directa_valor_onchange(this, iSeqRow) })
                                   .bind('focus', function() { sc_form_devolucion_venta_directa_valor_onfocus(this, iSeqRow) });
  $('#id_sc_field_descuento' + iSeqRow).bind('blur', function() { sc_form_devolucion_venta_directa_descuento_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_form_devolucion_venta_directa_descuento_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_devolucion_venta_directa_descuento_onfocus(this, iSeqRow) });
  $('#id_sc_field_iva' + iSeqRow).bind('blur', function() { sc_form_devolucion_venta_directa_iva_onblur(this, iSeqRow) })
                                 .bind('change', function() { sc_form_devolucion_venta_directa_iva_onchange(this, iSeqRow) })
                                 .bind('focus', function() { sc_form_devolucion_venta_directa_iva_onfocus(this, iSeqRow) });
  $('#id_sc_field_subtotal' + iSeqRow).bind('blur', function() { sc_form_devolucion_venta_directa_subtotal_onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_form_devolucion_venta_directa_subtotal_onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_devolucion_venta_directa_subtotal_onfocus(this, iSeqRow) });
  $('#id_sc_field_reteiva' + iSeqRow).bind('blur', function() { sc_form_devolucion_venta_directa_reteiva_onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_form_devolucion_venta_directa_reteiva_onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_devolucion_venta_directa_reteiva_onfocus(this, iSeqRow) });
  $('#id_sc_field_reteica' + iSeqRow).bind('blur', function() { sc_form_devolucion_venta_directa_reteica_onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_form_devolucion_venta_directa_reteica_onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_devolucion_venta_directa_reteica_onfocus(this, iSeqRow) });
  $('#id_sc_field_retefuente' + iSeqRow).bind('blur', function() { sc_form_devolucion_venta_directa_retefuente_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_form_devolucion_venta_directa_retefuente_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_devolucion_venta_directa_retefuente_onfocus(this, iSeqRow) });
  $('#id_sc_field_v_letras' + iSeqRow).bind('blur', function() { sc_form_devolucion_venta_directa_v_letras_onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_form_devolucion_venta_directa_v_letras_onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_devolucion_venta_directa_v_letras_onfocus(this, iSeqRow) });
  $('#id_sc_field_factura' + iSeqRow).bind('blur', function() { sc_form_devolucion_venta_directa_factura_onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_form_devolucion_venta_directa_factura_onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_devolucion_venta_directa_factura_onfocus(this, iSeqRow) });
  $('#id_sc_field_cantitems' + iSeqRow).bind('blur', function() { sc_form_devolucion_venta_directa_cantitems_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_form_devolucion_venta_directa_cantitems_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_devolucion_venta_directa_cantitems_onfocus(this, iSeqRow) });
  $('#id_sc_field_observacion' + iSeqRow).bind('blur', function() { sc_form_devolucion_venta_directa_observacion_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_form_devolucion_venta_directa_observacion_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_devolucion_venta_directa_observacion_onfocus(this, iSeqRow) });
  $('#id_sc_field_tipocuenta' + iSeqRow).bind('blur', function() { sc_form_devolucion_venta_directa_tipocuenta_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_form_devolucion_venta_directa_tipocuenta_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_devolucion_venta_directa_tipocuenta_onfocus(this, iSeqRow) });
  $('#id_sc_field_descuento_pp' + iSeqRow).bind('change', function() { sc_form_devolucion_venta_directa_descuento_pp_onchange(this, iSeqRow) });
  $('#id_sc_field_tipo_devolucion_venta' + iSeqRow).bind('blur', function() { sc_form_devolucion_venta_directa_tipo_devolucion_venta_onblur(this, iSeqRow) })
                                                   .bind('change', function() { sc_form_devolucion_venta_directa_tipo_devolucion_venta_onchange(this, iSeqRow) })
                                                   .bind('focus', function() { sc_form_devolucion_venta_directa_tipo_devolucion_venta_onfocus(this, iSeqRow) });
  $('#id_sc_field_estado' + iSeqRow).bind('blur', function() { sc_form_devolucion_venta_directa_estado_onblur(this, iSeqRow) })
                                    .bind('change', function() { sc_form_devolucion_venta_directa_estado_onchange(this, iSeqRow) })
                                    .bind('focus', function() { sc_form_devolucion_venta_directa_estado_onfocus(this, iSeqRow) });
  $('#id_sc_field_base' + iSeqRow).bind('change', function() { sc_form_devolucion_venta_directa_base_onchange(this, iSeqRow) });
  $('#id_sc_field_base_sin_iva' + iSeqRow).bind('change', function() { sc_form_devolucion_venta_directa_base_sin_iva_onchange(this, iSeqRow) });
  $('#id_sc_field_valor_bruto' + iSeqRow).bind('change', function() { sc_form_devolucion_venta_directa_valor_bruto_onchange(this, iSeqRow) });
  $('#id_sc_field_base_calculo' + iSeqRow).bind('change', function() { sc_form_devolucion_venta_directa_base_calculo_onchange(this, iSeqRow) });
  $('#id_sc_field_base_con_iva' + iSeqRow).bind('change', function() { sc_form_devolucion_venta_directa_base_con_iva_onchange(this, iSeqRow) });
  $('#id_sc_field_bruto_sin_iva' + iSeqRow).bind('change', function() { sc_form_devolucion_venta_directa_bruto_sin_iva_onchange(this, iSeqRow) });
  $('#id_sc_field_otros_dscto_excento' + iSeqRow).bind('change', function() { sc_form_devolucion_venta_directa_otros_dscto_excento_onchange(this, iSeqRow) });
  $('#id_sc_field_otros_dscto_gravado' + iSeqRow).bind('change', function() { sc_form_devolucion_venta_directa_otros_dscto_gravado_onchange(this, iSeqRow) });
  $('#id_sc_field_costo_mcia_gravada' + iSeqRow).bind('change', function() { sc_form_devolucion_venta_directa_costo_mcia_gravada_onchange(this, iSeqRow) });
  $('#id_sc_field_costo_mcia_excenta' + iSeqRow).bind('change', function() { sc_form_devolucion_venta_directa_costo_mcia_excenta_onchange(this, iSeqRow) });
  $('#id_sc_field_costo_inv_gravado' + iSeqRow).bind('change', function() { sc_form_devolucion_venta_directa_costo_inv_gravado_onchange(this, iSeqRow) });
  $('#id_sc_field_costo_inv_excenta' + iSeqRow).bind('change', function() { sc_form_devolucion_venta_directa_costo_inv_excenta_onchange(this, iSeqRow) });
  $('#id_sc_field_cree' + iSeqRow).bind('change', function() { sc_form_devolucion_venta_directa_cree_onchange(this, iSeqRow) });
  $('#id_sc_field_descuento_pronto' + iSeqRow).bind('change', function() { sc_form_devolucion_venta_directa_descuento_pronto_onchange(this, iSeqRow) });
  $('#id_sc_field_consecutivo' + iSeqRow).bind('blur', function() { sc_form_devolucion_venta_directa_consecutivo_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_form_devolucion_venta_directa_consecutivo_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_devolucion_venta_directa_consecutivo_onfocus(this, iSeqRow) });
  $('#id_sc_field_documento_factura' + iSeqRow).bind('blur', function() { sc_form_devolucion_venta_directa_documento_factura_onblur(this, iSeqRow) })
                                               .bind('change', function() { sc_form_devolucion_venta_directa_documento_factura_onchange(this, iSeqRow) })
                                               .bind('focus', function() { sc_form_devolucion_venta_directa_documento_factura_onfocus(this, iSeqRow) });
  $('#id_sc_field_subcentro' + iSeqRow).bind('blur', function() { sc_form_devolucion_venta_directa_subcentro_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_form_devolucion_venta_directa_subcentro_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_devolucion_venta_directa_subcentro_onfocus(this, iSeqRow) });
  $('#id_sc_field_mov_dinamico' + iSeqRow).bind('change', function() { sc_form_devolucion_venta_directa_mov_dinamico_onchange(this, iSeqRow) });
  $('#id_sc_field_prefijo' + iSeqRow).bind('blur', function() { sc_form_devolucion_venta_directa_prefijo_onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_form_devolucion_venta_directa_prefijo_onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_devolucion_venta_directa_prefijo_onfocus(this, iSeqRow) });
  $('#id_sc_field_mov_inventario' + iSeqRow).bind('blur', function() { sc_form_devolucion_venta_directa_mov_inventario_onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_form_devolucion_venta_directa_mov_inventario_onchange(this, iSeqRow) })
                                            .bind('focus', function() { sc_form_devolucion_venta_directa_mov_inventario_onfocus(this, iSeqRow) });
  $('#id_sc_field_cod_prov' + iSeqRow).bind('blur', function() { sc_form_devolucion_venta_directa_cod_prov_onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_form_devolucion_venta_directa_cod_prov_onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_devolucion_venta_directa_cod_prov_onfocus(this, iSeqRow) });
  $('#id_sc_field_factura_compra' + iSeqRow).bind('blur', function() { sc_form_devolucion_venta_directa_factura_compra_onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_form_devolucion_venta_directa_factura_compra_onchange(this, iSeqRow) })
                                            .bind('focus', function() { sc_form_devolucion_venta_directa_factura_compra_onfocus(this, iSeqRow) });
  $('#id_sc_field_impo_consumo' + iSeqRow).bind('blur', function() { sc_form_devolucion_venta_directa_impo_consumo_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_form_devolucion_venta_directa_impo_consumo_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_devolucion_venta_directa_impo_consumo_onfocus(this, iSeqRow) });
  $('#id_sc_field_resp_dev' + iSeqRow).bind('change', function() { sc_form_devolucion_venta_directa_resp_dev_onchange(this, iSeqRow) });
  $('#id_sc_field_impo_consumo2' + iSeqRow).bind('blur', function() { sc_form_devolucion_venta_directa_impo_consumo2_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_form_devolucion_venta_directa_impo_consumo2_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_form_devolucion_venta_directa_impo_consumo2_onfocus(this, iSeqRow) });
  $('#id_sc_field_auxtipo' + iSeqRow).bind('blur', function() { sc_form_devolucion_venta_directa_auxtipo_onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_form_devolucion_venta_directa_auxtipo_onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_devolucion_venta_directa_auxtipo_onfocus(this, iSeqRow) });
  $('#id_sc_field_detalle_producto' + iSeqRow).bind('blur', function() { sc_form_devolucion_venta_directa_detalle_producto_onblur(this, iSeqRow) })
                                              .bind('change', function() { sc_form_devolucion_venta_directa_detalle_producto_onchange(this, iSeqRow) })
                                              .bind('focus', function() { sc_form_devolucion_venta_directa_detalle_producto_onfocus(this, iSeqRow) });
} // scJQEventsAdd

function sc_form_devolucion_venta_directa_id_t_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_devolucion_venta_directa_cliente_onblur(oThis, iSeqRow) {
  do_ajax_form_devolucion_venta_directa_validate_cliente();
  scCssBlur(oThis);
}

function sc_form_devolucion_venta_directa_cliente_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_form_devolucion_venta_directa_event_cliente_onchange();
}

function sc_form_devolucion_venta_directa_cliente_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_form_devolucion_venta_directa_usuario_onblur(oThis, iSeqRow) {
  do_ajax_form_devolucion_venta_directa_validate_usuario();
  scCssBlur(oThis);
}

function sc_form_devolucion_venta_directa_usuario_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_devolucion_venta_directa_usuario_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_devolucion_venta_directa_centro_costo_onblur(oThis, iSeqRow) {
  do_ajax_form_devolucion_venta_directa_validate_centro_costo();
  scCssBlur(oThis);
}

function sc_form_devolucion_venta_directa_centro_costo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_devolucion_venta_directa_centro_costo_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_devolucion_venta_directa_fecha_onblur(oThis, iSeqRow) {
  do_ajax_form_devolucion_venta_directa_validate_fecha();
  scCssBlur(oThis);
}

function sc_form_devolucion_venta_directa_fecha_hora_onblur(oThis, iSeqRow) {
  do_ajax_form_devolucion_venta_directa_validate_fecha();
  scCssBlur(oThis);
}

function sc_form_devolucion_venta_directa_fecha_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_devolucion_venta_directa_fecha_hora_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_devolucion_venta_directa_fecha_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_devolucion_venta_directa_fecha_hora_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_devolucion_venta_directa_valor_onblur(oThis, iSeqRow) {
  do_ajax_form_devolucion_venta_directa_validate_valor();
  scCssBlur(oThis);
}

function sc_form_devolucion_venta_directa_valor_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_devolucion_venta_directa_valor_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_devolucion_venta_directa_descuento_onblur(oThis, iSeqRow) {
  do_ajax_form_devolucion_venta_directa_validate_descuento();
  scCssBlur(oThis);
}

function sc_form_devolucion_venta_directa_descuento_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_devolucion_venta_directa_descuento_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_devolucion_venta_directa_iva_onblur(oThis, iSeqRow) {
  do_ajax_form_devolucion_venta_directa_validate_iva();
  scCssBlur(oThis);
}

function sc_form_devolucion_venta_directa_iva_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_devolucion_venta_directa_iva_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_devolucion_venta_directa_subtotal_onblur(oThis, iSeqRow) {
  do_ajax_form_devolucion_venta_directa_validate_subtotal();
  scCssBlur(oThis);
}

function sc_form_devolucion_venta_directa_subtotal_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_devolucion_venta_directa_subtotal_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_devolucion_venta_directa_reteiva_onblur(oThis, iSeqRow) {
  do_ajax_form_devolucion_venta_directa_validate_reteiva();
  scCssBlur(oThis);
}

function sc_form_devolucion_venta_directa_reteiva_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_devolucion_venta_directa_reteiva_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_devolucion_venta_directa_reteica_onblur(oThis, iSeqRow) {
  do_ajax_form_devolucion_venta_directa_validate_reteica();
  scCssBlur(oThis);
}

function sc_form_devolucion_venta_directa_reteica_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_devolucion_venta_directa_reteica_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_devolucion_venta_directa_retefuente_onblur(oThis, iSeqRow) {
  do_ajax_form_devolucion_venta_directa_validate_retefuente();
  scCssBlur(oThis);
}

function sc_form_devolucion_venta_directa_retefuente_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_devolucion_venta_directa_retefuente_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_devolucion_venta_directa_v_letras_onblur(oThis, iSeqRow) {
  do_ajax_form_devolucion_venta_directa_validate_v_letras();
  scCssBlur(oThis);
}

function sc_form_devolucion_venta_directa_v_letras_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_devolucion_venta_directa_v_letras_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_devolucion_venta_directa_factura_onblur(oThis, iSeqRow) {
  do_ajax_form_devolucion_venta_directa_validate_factura();
  scCssBlur(oThis);
}

function sc_form_devolucion_venta_directa_factura_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_devolucion_venta_directa_factura_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_devolucion_venta_directa_cantitems_onblur(oThis, iSeqRow) {
  do_ajax_form_devolucion_venta_directa_validate_cantitems();
  scCssBlur(oThis);
}

function sc_form_devolucion_venta_directa_cantitems_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_devolucion_venta_directa_cantitems_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_devolucion_venta_directa_observacion_onblur(oThis, iSeqRow) {
  do_ajax_form_devolucion_venta_directa_validate_observacion();
  scCssBlur(oThis);
}

function sc_form_devolucion_venta_directa_observacion_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_devolucion_venta_directa_observacion_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_devolucion_venta_directa_tipocuenta_onblur(oThis, iSeqRow) {
  do_ajax_form_devolucion_venta_directa_validate_tipocuenta();
  scCssBlur(oThis);
}

function sc_form_devolucion_venta_directa_tipocuenta_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_devolucion_venta_directa_tipocuenta_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_devolucion_venta_directa_descuento_pp_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_devolucion_venta_directa_tipo_devolucion_venta_onblur(oThis, iSeqRow) {
  do_ajax_form_devolucion_venta_directa_validate_tipo_devolucion_venta();
  scCssBlur(oThis);
}

function sc_form_devolucion_venta_directa_tipo_devolucion_venta_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_form_devolucion_venta_directa_event_tipo_devolucion_venta_onchange();
}

function sc_form_devolucion_venta_directa_tipo_devolucion_venta_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_devolucion_venta_directa_estado_onblur(oThis, iSeqRow) {
  do_ajax_form_devolucion_venta_directa_validate_estado();
  scCssBlur(oThis);
}

function sc_form_devolucion_venta_directa_estado_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_devolucion_venta_directa_estado_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_devolucion_venta_directa_base_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_devolucion_venta_directa_base_sin_iva_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_devolucion_venta_directa_valor_bruto_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_devolucion_venta_directa_base_calculo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_devolucion_venta_directa_base_con_iva_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_devolucion_venta_directa_bruto_sin_iva_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_devolucion_venta_directa_otros_dscto_excento_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_devolucion_venta_directa_otros_dscto_gravado_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_devolucion_venta_directa_costo_mcia_gravada_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_devolucion_venta_directa_costo_mcia_excenta_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_devolucion_venta_directa_costo_inv_gravado_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_devolucion_venta_directa_costo_inv_excenta_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_devolucion_venta_directa_cree_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_devolucion_venta_directa_descuento_pronto_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_devolucion_venta_directa_consecutivo_onblur(oThis, iSeqRow) {
  do_ajax_form_devolucion_venta_directa_validate_consecutivo();
  scCssBlur(oThis);
}

function sc_form_devolucion_venta_directa_consecutivo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_devolucion_venta_directa_consecutivo_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_devolucion_venta_directa_documento_factura_onblur(oThis, iSeqRow) {
  do_ajax_form_devolucion_venta_directa_validate_documento_factura();
  scCssBlur(oThis);
}

function sc_form_devolucion_venta_directa_documento_factura_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_form_devolucion_venta_directa_event_documento_factura_onchange();
}

function sc_form_devolucion_venta_directa_documento_factura_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_devolucion_venta_directa_subcentro_onblur(oThis, iSeqRow) {
  do_ajax_form_devolucion_venta_directa_validate_subcentro();
  scCssBlur(oThis);
}

function sc_form_devolucion_venta_directa_subcentro_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_form_devolucion_venta_directa_event_subcentro_onchange();
}

function sc_form_devolucion_venta_directa_subcentro_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_devolucion_venta_directa_mov_dinamico_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_devolucion_venta_directa_prefijo_onblur(oThis, iSeqRow) {
  do_ajax_form_devolucion_venta_directa_validate_prefijo();
  scCssBlur(oThis);
}

function sc_form_devolucion_venta_directa_prefijo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_devolucion_venta_directa_prefijo_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_devolucion_venta_directa_mov_inventario_onblur(oThis, iSeqRow) {
  do_ajax_form_devolucion_venta_directa_validate_mov_inventario();
  scCssBlur(oThis);
}

function sc_form_devolucion_venta_directa_mov_inventario_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_devolucion_venta_directa_mov_inventario_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_devolucion_venta_directa_cod_prov_onblur(oThis, iSeqRow) {
  do_ajax_form_devolucion_venta_directa_validate_cod_prov();
  scCssBlur(oThis);
}

function sc_form_devolucion_venta_directa_cod_prov_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_devolucion_venta_directa_cod_prov_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_form_devolucion_venta_directa_factura_compra_onblur(oThis, iSeqRow) {
  do_ajax_form_devolucion_venta_directa_validate_factura_compra();
  scCssBlur(oThis);
}

function sc_form_devolucion_venta_directa_factura_compra_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_devolucion_venta_directa_factura_compra_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_devolucion_venta_directa_impo_consumo_onblur(oThis, iSeqRow) {
  do_ajax_form_devolucion_venta_directa_validate_impo_consumo();
  scCssBlur(oThis);
}

function sc_form_devolucion_venta_directa_impo_consumo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_devolucion_venta_directa_impo_consumo_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_devolucion_venta_directa_resp_dev_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_devolucion_venta_directa_impo_consumo2_onblur(oThis, iSeqRow) {
  do_ajax_form_devolucion_venta_directa_validate_impo_consumo2();
  scCssBlur(oThis);
}

function sc_form_devolucion_venta_directa_impo_consumo2_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_devolucion_venta_directa_impo_consumo2_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_devolucion_venta_directa_auxtipo_onblur(oThis, iSeqRow) {
  do_ajax_form_devolucion_venta_directa_validate_auxtipo();
  scCssBlur(oThis);
}

function sc_form_devolucion_venta_directa_auxtipo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_form_devolucion_venta_directa_event_auxtipo_onchange();
}

function sc_form_devolucion_venta_directa_auxtipo_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_devolucion_venta_directa_detalle_producto_onblur(oThis, iSeqRow) {
  do_ajax_form_devolucion_venta_directa_validate_detalle_producto();
  scCssBlur(oThis);
}

function sc_form_devolucion_venta_directa_detalle_producto_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_devolucion_venta_directa_detalle_producto_onfocus(oThis, iSeqRow) {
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
}

function displayChange_block_0(status) {
	displayChange_field("consecutivo", "", status);
	displayChange_field("fecha", "", status);
	displayChange_field("tipo_devolucion_venta", "", status);
	displayChange_field("cod_prov", "", status);
	displayChange_field("factura_compra", "", status);
	displayChange_field("cliente", "", status);
	displayChange_field("documento_factura", "", status);
	displayChange_field("subcentro", "", status);
}

function displayChange_block_1(status) {
	displayChange_field("auxtipo", "", status);
	displayChange_field("observacion", "", status);
	displayChange_field("tipocuenta", "", status);
	displayChange_field("mov_inventario", "", status);
	displayChange_field("prefijo", "", status);
	displayChange_field("factura", "", status);
}

function displayChange_block_2(status) {
	displayChange_field("cantitems", "", status);
	displayChange_field("subtotal", "", status);
	displayChange_field("descuento", "", status);
	displayChange_field("iva", "", status);
	displayChange_field("impo_consumo", "", status);
	displayChange_field("impo_consumo2", "", status);
	displayChange_field("retefuente", "", status);
	displayChange_field("reteiva", "", status);
	displayChange_field("reteica", "", status);
	displayChange_field("valor", "", status);
}

function displayChange_block_3(status) {
	displayChange_field("v_letras", "", status);
	displayChange_field("usuario", "", status);
	displayChange_field("centro_costo", "", status);
	displayChange_field("estado", "", status);
}

function displayChange_block_4(status) {
	displayChange_field("detalle_producto", "", status);
}

function displayChange_row(row, status) {
	displayChange_field_consecutivo(row, status);
	displayChange_field_fecha(row, status);
	displayChange_field_tipo_devolucion_venta(row, status);
	displayChange_field_cod_prov(row, status);
	displayChange_field_factura_compra(row, status);
	displayChange_field_cliente(row, status);
	displayChange_field_documento_factura(row, status);
	displayChange_field_subcentro(row, status);
	displayChange_field_auxtipo(row, status);
	displayChange_field_observacion(row, status);
	displayChange_field_tipocuenta(row, status);
	displayChange_field_mov_inventario(row, status);
	displayChange_field_prefijo(row, status);
	displayChange_field_factura(row, status);
	displayChange_field_cantitems(row, status);
	displayChange_field_subtotal(row, status);
	displayChange_field_descuento(row, status);
	displayChange_field_iva(row, status);
	displayChange_field_impo_consumo(row, status);
	displayChange_field_impo_consumo2(row, status);
	displayChange_field_retefuente(row, status);
	displayChange_field_reteiva(row, status);
	displayChange_field_reteica(row, status);
	displayChange_field_valor(row, status);
	displayChange_field_v_letras(row, status);
	displayChange_field_usuario(row, status);
	displayChange_field_centro_costo(row, status);
	displayChange_field_estado(row, status);
	displayChange_field_detalle_producto(row, status);
}

function displayChange_field(field, row, status) {
	if ("consecutivo" == field) {
		displayChange_field_consecutivo(row, status);
	}
	if ("fecha" == field) {
		displayChange_field_fecha(row, status);
	}
	if ("tipo_devolucion_venta" == field) {
		displayChange_field_tipo_devolucion_venta(row, status);
	}
	if ("cod_prov" == field) {
		displayChange_field_cod_prov(row, status);
	}
	if ("factura_compra" == field) {
		displayChange_field_factura_compra(row, status);
	}
	if ("cliente" == field) {
		displayChange_field_cliente(row, status);
	}
	if ("documento_factura" == field) {
		displayChange_field_documento_factura(row, status);
	}
	if ("subcentro" == field) {
		displayChange_field_subcentro(row, status);
	}
	if ("auxtipo" == field) {
		displayChange_field_auxtipo(row, status);
	}
	if ("observacion" == field) {
		displayChange_field_observacion(row, status);
	}
	if ("tipocuenta" == field) {
		displayChange_field_tipocuenta(row, status);
	}
	if ("mov_inventario" == field) {
		displayChange_field_mov_inventario(row, status);
	}
	if ("prefijo" == field) {
		displayChange_field_prefijo(row, status);
	}
	if ("factura" == field) {
		displayChange_field_factura(row, status);
	}
	if ("cantitems" == field) {
		displayChange_field_cantitems(row, status);
	}
	if ("subtotal" == field) {
		displayChange_field_subtotal(row, status);
	}
	if ("descuento" == field) {
		displayChange_field_descuento(row, status);
	}
	if ("iva" == field) {
		displayChange_field_iva(row, status);
	}
	if ("impo_consumo" == field) {
		displayChange_field_impo_consumo(row, status);
	}
	if ("impo_consumo2" == field) {
		displayChange_field_impo_consumo2(row, status);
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
	if ("valor" == field) {
		displayChange_field_valor(row, status);
	}
	if ("v_letras" == field) {
		displayChange_field_v_letras(row, status);
	}
	if ("usuario" == field) {
		displayChange_field_usuario(row, status);
	}
	if ("centro_costo" == field) {
		displayChange_field_centro_costo(row, status);
	}
	if ("estado" == field) {
		displayChange_field_estado(row, status);
	}
	if ("detalle_producto" == field) {
		displayChange_field_detalle_producto(row, status);
	}
}

function displayChange_field_consecutivo(row, status) {
}

function displayChange_field_fecha(row, status) {
}

function displayChange_field_tipo_devolucion_venta(row, status) {
}

function displayChange_field_cod_prov(row, status) {
}

function displayChange_field_factura_compra(row, status) {
}

function displayChange_field_cliente(row, status) {
}

function displayChange_field_documento_factura(row, status) {
}

function displayChange_field_subcentro(row, status) {
}

function displayChange_field_auxtipo(row, status) {
}

function displayChange_field_observacion(row, status) {
}

function displayChange_field_tipocuenta(row, status) {
}

function displayChange_field_mov_inventario(row, status) {
}

function displayChange_field_prefijo(row, status) {
}

function displayChange_field_factura(row, status) {
}

function displayChange_field_cantitems(row, status) {
}

function displayChange_field_subtotal(row, status) {
}

function displayChange_field_descuento(row, status) {
}

function displayChange_field_iva(row, status) {
}

function displayChange_field_impo_consumo(row, status) {
}

function displayChange_field_impo_consumo2(row, status) {
}

function displayChange_field_retefuente(row, status) {
}

function displayChange_field_reteiva(row, status) {
}

function displayChange_field_reteica(row, status) {
}

function displayChange_field_valor(row, status) {
}

function displayChange_field_v_letras(row, status) {
}

function displayChange_field_usuario(row, status) {
}

function displayChange_field_centro_costo(row, status) {
}

function displayChange_field_estado(row, status) {
}

function displayChange_field_detalle_producto(row, status) {
	if ("on" == status && typeof $("#nmsc_iframe_liga_form_devolucion_venta_det_directa")[0].contentWindow.scRecreateSelect2 === "function") {
		$("#nmsc_iframe_liga_form_devolucion_venta_det_directa")[0].contentWindow.scRecreateSelect2();
	}
}

function scRecreateSelect2() {
}
function scResetPagesDisplay() {
	$(".sc-form-page").show();
}

function scHidePage(pageNo) {
	$("#id_form_devolucion_venta_directa_form" + pageNo).hide();
}

function scCheckNoPageSelected() {
	if (!$(".sc-form-page").filter(".scTabActive").filter(":visible").length) {
		var inactiveTabs = $(".sc-form-page").filter(".scTabInactive").filter(":visible");
		if (inactiveTabs.length) {
			var tabNo = $(inactiveTabs[0]).attr("id").substr(37);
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
      do_ajax_form_devolucion_venta_directa_validate_fecha(iSeqRow);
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
                         $(t).html("<a href=\"javascript:nm_mostra_doc('0', '"+rs2+"', 'form_devolucion_venta_directa')\">"+$('#id_read_on_'+field+iSeqRow).text()+"</a>");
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
} // scJQSelect2Add


function scJQElementsAdd(iLine) {
  scJQEventsAdd(iLine);
  scEventControl_init(iLine);
  scJQCalendarAdd(iLine);
  scJQUploadAdd(iLine);
  scJQSelect2Add(iLine);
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

