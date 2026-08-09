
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
  scEventControl_data["fecha_fact" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["doc_factura" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cliente" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["observacion_entrega" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["bodega_entrega" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["fecha_fact" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["fecha_fact" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["doc_factura" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["doc_factura" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cliente" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cliente" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["observacion_entrega" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["observacion_entrega" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["bodega_entrega" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["bodega_entrega" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cliente" + iSeqRow]["autocomp"]) {
    return true;
  }
  return false;
} // scEventControl_active

function scEventControl_onFocus(oField, iSeq) {
  var fieldId, fieldName;
  fieldId = $(oField).attr("id");
  fieldName = fieldId.substr(12);
  scEventControl_data[fieldName]["blur"] = true;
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
  $('#id_sc_field_id_t' + iSeqRow).bind('change', function() { sc_form_entrega_parcial_factura_caja_id_t_onchange(this, iSeqRow) });
  $('#id_sc_field_cliente' + iSeqRow).bind('blur', function() { sc_form_entrega_parcial_factura_caja_cliente_onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_form_entrega_parcial_factura_caja_cliente_onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_entrega_parcial_factura_caja_cliente_onfocus(this, iSeqRow) });
  $('#id_sc_field_identificacion' + iSeqRow).bind('change', function() { sc_form_entrega_parcial_factura_caja_identificacion_onchange(this, iSeqRow) });
  $('#id_sc_field_fecha_fact' + iSeqRow).bind('blur', function() { sc_form_entrega_parcial_factura_caja_fecha_fact_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_form_entrega_parcial_factura_caja_fecha_fact_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_entrega_parcial_factura_caja_fecha_fact_onfocus(this, iSeqRow) });
  $('#id_sc_field_fecha_fact_hora' + iSeqRow).bind('blur', function() { sc_form_entrega_parcial_factura_caja_fecha_fact_hora_onblur(this, iSeqRow) })
                                             .bind('change', function() { sc_form_entrega_parcial_factura_caja_fecha_fact_hora_onchange(this, iSeqRow) })
                                             .bind('focus', function() { sc_form_entrega_parcial_factura_caja_fecha_fact_hora_onfocus(this, iSeqRow) });
  $('#id_sc_field_fecha_vence' + iSeqRow).bind('change', function() { sc_form_entrega_parcial_factura_caja_fecha_vence_onchange(this, iSeqRow) });
  $('#id_sc_field_fecha_vence_hora' + iSeqRow).bind('change', function() { sc_form_entrega_parcial_factura_caja_fecha_vence_hora_onchange(this, iSeqRow) });
  $('#id_sc_field_doc_factura' + iSeqRow).bind('blur', function() { sc_form_entrega_parcial_factura_caja_doc_factura_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_form_entrega_parcial_factura_caja_doc_factura_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_entrega_parcial_factura_caja_doc_factura_onfocus(this, iSeqRow) });
  $('#id_sc_field_centrocost' + iSeqRow).bind('change', function() { sc_form_entrega_parcial_factura_caja_centrocost_onchange(this, iSeqRow) });
  $('#id_sc_field_usuario' + iSeqRow).bind('change', function() { sc_form_entrega_parcial_factura_caja_usuario_onchange(this, iSeqRow) });
  $('#id_sc_field_subtotal' + iSeqRow).bind('change', function() { sc_form_entrega_parcial_factura_caja_subtotal_onchange(this, iSeqRow) });
  $('#id_sc_field_dscto' + iSeqRow).bind('change', function() { sc_form_entrega_parcial_factura_caja_dscto_onchange(this, iSeqRow) });
  $('#id_sc_field_valor_iva' + iSeqRow).bind('change', function() { sc_form_entrega_parcial_factura_caja_valor_iva_onchange(this, iSeqRow) });
  $('#id_sc_field_form' + iSeqRow).bind('change', function() { sc_form_entrega_parcial_factura_caja_form_onchange(this, iSeqRow) });
  $('#id_sc_field_valor_neto' + iSeqRow).bind('change', function() { sc_form_entrega_parcial_factura_caja_valor_neto_onchange(this, iSeqRow) });
  $('#id_sc_field_valor_pagado' + iSeqRow).bind('change', function() { sc_form_entrega_parcial_factura_caja_valor_pagado_onchange(this, iSeqRow) });
  $('#id_sc_field_valor_cambio' + iSeqRow).bind('change', function() { sc_form_entrega_parcial_factura_caja_valor_cambio_onchange(this, iSeqRow) });
  $('#id_sc_field_tipo_pago' + iSeqRow).bind('change', function() { sc_form_entrega_parcial_factura_caja_tipo_pago_onchange(this, iSeqRow) });
  $('#id_sc_field_reteiva' + iSeqRow).bind('change', function() { sc_form_entrega_parcial_factura_caja_reteiva_onchange(this, iSeqRow) });
  $('#id_sc_field_reteica' + iSeqRow).bind('change', function() { sc_form_entrega_parcial_factura_caja_reteica_onchange(this, iSeqRow) });
  $('#id_sc_field_retefuente' + iSeqRow).bind('change', function() { sc_form_entrega_parcial_factura_caja_retefuente_onchange(this, iSeqRow) });
  $('#id_sc_field_vf_letras' + iSeqRow).bind('change', function() { sc_form_entrega_parcial_factura_caja_vf_letras_onchange(this, iSeqRow) });
  $('#id_sc_field_tipo_venta' + iSeqRow).bind('change', function() { sc_form_entrega_parcial_factura_caja_tipo_venta_onchange(this, iSeqRow) });
  $('#id_sc_field_aux_sub' + iSeqRow).bind('change', function() { sc_form_entrega_parcial_factura_caja_aux_sub_onchange(this, iSeqRow) });
  $('#id_sc_field_pronto_pago' + iSeqRow).bind('change', function() { sc_form_entrega_parcial_factura_caja_pronto_pago_onchange(this, iSeqRow) });
  $('#id_sc_field_estado' + iSeqRow).bind('change', function() { sc_form_entrega_parcial_factura_caja_estado_onchange(this, iSeqRow) });
  $('#id_sc_field_observanulacion' + iSeqRow).bind('change', function() { sc_form_entrega_parcial_factura_caja_observanulacion_onchange(this, iSeqRow) });
  $('#id_sc_field_concepto' + iSeqRow).bind('change', function() { sc_form_entrega_parcial_factura_caja_concepto_onchange(this, iSeqRow) });
  $('#id_sc_field_cant_total' + iSeqRow).bind('change', function() { sc_form_entrega_parcial_factura_caja_cant_total_onchange(this, iSeqRow) });
  $('#id_sc_field_flete' + iSeqRow).bind('change', function() { sc_form_entrega_parcial_factura_caja_flete_onchange(this, iSeqRow) });
  $('#id_sc_field_base' + iSeqRow).bind('change', function() { sc_form_entrega_parcial_factura_caja_base_onchange(this, iSeqRow) });
  $('#id_sc_field_base_sin_iva' + iSeqRow).bind('change', function() { sc_form_entrega_parcial_factura_caja_base_sin_iva_onchange(this, iSeqRow) });
  $('#id_sc_field_valor_bruto' + iSeqRow).bind('change', function() { sc_form_entrega_parcial_factura_caja_valor_bruto_onchange(this, iSeqRow) });
  $('#id_sc_field_base_calculo' + iSeqRow).bind('change', function() { sc_form_entrega_parcial_factura_caja_base_calculo_onchange(this, iSeqRow) });
  $('#id_sc_field_base_con_iva' + iSeqRow).bind('change', function() { sc_form_entrega_parcial_factura_caja_base_con_iva_onchange(this, iSeqRow) });
  $('#id_sc_field_bruto_sin_iva' + iSeqRow).bind('change', function() { sc_form_entrega_parcial_factura_caja_bruto_sin_iva_onchange(this, iSeqRow) });
  $('#id_sc_field_otros_dscto_excento' + iSeqRow).bind('change', function() { sc_form_entrega_parcial_factura_caja_otros_dscto_excento_onchange(this, iSeqRow) });
  $('#id_sc_field_otros_dscto_gravado' + iSeqRow).bind('change', function() { sc_form_entrega_parcial_factura_caja_otros_dscto_gravado_onchange(this, iSeqRow) });
  $('#id_sc_field_tipo_cuenta' + iSeqRow).bind('change', function() { sc_form_entrega_parcial_factura_caja_tipo_cuenta_onchange(this, iSeqRow) });
  $('#id_sc_field_plazo_dias' + iSeqRow).bind('change', function() { sc_form_entrega_parcial_factura_caja_plazo_dias_onchange(this, iSeqRow) });
  $('#id_sc_field_costo_mcia_gravada' + iSeqRow).bind('change', function() { sc_form_entrega_parcial_factura_caja_costo_mcia_gravada_onchange(this, iSeqRow) });
  $('#id_sc_field_costo_mcia_excenta' + iSeqRow).bind('change', function() { sc_form_entrega_parcial_factura_caja_costo_mcia_excenta_onchange(this, iSeqRow) });
  $('#id_sc_field_costo_inv_gravado' + iSeqRow).bind('change', function() { sc_form_entrega_parcial_factura_caja_costo_inv_gravado_onchange(this, iSeqRow) });
  $('#id_sc_field_costo_inv_excenta' + iSeqRow).bind('change', function() { sc_form_entrega_parcial_factura_caja_costo_inv_excenta_onchange(this, iSeqRow) });
  $('#id_sc_field_cree' + iSeqRow).bind('change', function() { sc_form_entrega_parcial_factura_caja_cree_onchange(this, iSeqRow) });
  $('#id_sc_field_descuento_pronto' + iSeqRow).bind('change', function() { sc_form_entrega_parcial_factura_caja_descuento_pronto_onchange(this, iSeqRow) });
  $('#id_sc_field_factura_enviada' + iSeqRow).bind('change', function() { sc_form_entrega_parcial_factura_caja_factura_enviada_onchange(this, iSeqRow) });
  $('#id_sc_field_fecha_envio' + iSeqRow).bind('change', function() { sc_form_entrega_parcial_factura_caja_fecha_envio_onchange(this, iSeqRow) });
  $('#id_sc_field_fecha_envio_hora' + iSeqRow).bind('change', function() { sc_form_entrega_parcial_factura_caja_fecha_envio_hora_onchange(this, iSeqRow) });
  $('#id_sc_field_saldo_credito' + iSeqRow).bind('change', function() { sc_form_entrega_parcial_factura_caja_saldo_credito_onchange(this, iSeqRow) });
  $('#id_sc_field_observacion' + iSeqRow).bind('change', function() { sc_form_entrega_parcial_factura_caja_observacion_onchange(this, iSeqRow) });
  $('#id_sc_field_subcentro' + iSeqRow).bind('change', function() { sc_form_entrega_parcial_factura_caja_subcentro_onchange(this, iSeqRow) });
  $('#id_sc_field_anticipo' + iSeqRow).bind('change', function() { sc_form_entrega_parcial_factura_caja_anticipo_onchange(this, iSeqRow) });
  $('#id_sc_field_id_ptv' + iSeqRow).bind('change', function() { sc_form_entrega_parcial_factura_caja_id_ptv_onchange(this, iSeqRow) });
  $('#id_sc_field_resolucion_dian' + iSeqRow).bind('change', function() { sc_form_entrega_parcial_factura_caja_resolucion_dian_onchange(this, iSeqRow) });
  $('#id_sc_field_usu_ventas' + iSeqRow).bind('change', function() { sc_form_entrega_parcial_factura_caja_usu_ventas_onchange(this, iSeqRow) });
  $('#id_sc_field_comision_bancaria' + iSeqRow).bind('change', function() { sc_form_entrega_parcial_factura_caja_comision_bancaria_onchange(this, iSeqRow) });
  $('#id_sc_field_total_adm' + iSeqRow).bind('change', function() { sc_form_entrega_parcial_factura_caja_total_adm_onchange(this, iSeqRow) });
  $('#id_sc_field_total_imp' + iSeqRow).bind('change', function() { sc_form_entrega_parcial_factura_caja_total_imp_onchange(this, iSeqRow) });
  $('#id_sc_field_total_uti' + iSeqRow).bind('change', function() { sc_form_entrega_parcial_factura_caja_total_uti_onchange(this, iSeqRow) });
  $('#id_sc_field_iva_aiu' + iSeqRow).bind('change', function() { sc_form_entrega_parcial_factura_caja_iva_aiu_onchange(this, iSeqRow) });
  $('#id_sc_field_propina' + iSeqRow).bind('change', function() { sc_form_entrega_parcial_factura_caja_propina_onchange(this, iSeqRow) });
  $('#id_sc_field_impo_consumo' + iSeqRow).bind('change', function() { sc_form_entrega_parcial_factura_caja_impo_consumo_onchange(this, iSeqRow) });
  $('#id_sc_field_impo_consumo2' + iSeqRow).bind('change', function() { sc_form_entrega_parcial_factura_caja_impo_consumo2_onchange(this, iSeqRow) });
  $('#id_sc_field_ajuste' + iSeqRow).bind('change', function() { sc_form_entrega_parcial_factura_caja_ajuste_onchange(this, iSeqRow) });
  $('#id_sc_field_tipo_res' + iSeqRow).bind('change', function() { sc_form_entrega_parcial_factura_caja_tipo_res_onchange(this, iSeqRow) });
  $('#id_sc_field_mandante' + iSeqRow).bind('change', function() { sc_form_entrega_parcial_factura_caja_mandante_onchange(this, iSeqRow) });
  $('#id_sc_field_id_sucursal' + iSeqRow).bind('change', function() { sc_form_entrega_parcial_factura_caja_id_sucursal_onchange(this, iSeqRow) });
  $('#id_sc_field_municipio' + iSeqRow).bind('change', function() { sc_form_entrega_parcial_factura_caja_municipio_onchange(this, iSeqRow) });
  $('#id_sc_field_idcaja' + iSeqRow).bind('change', function() { sc_form_entrega_parcial_factura_caja_idcaja_onchange(this, iSeqRow) });
  $('#id_sc_field_auuix' + iSeqRow).bind('change', function() { sc_form_entrega_parcial_factura_caja_auuix_onchange(this, iSeqRow) });
  $('#id_sc_field_despacho' + iSeqRow).bind('change', function() { sc_form_entrega_parcial_factura_caja_despacho_onchange(this, iSeqRow) });
  $('#id_sc_field_datos_adicionales' + iSeqRow).bind('change', function() { sc_form_entrega_parcial_factura_caja_datos_adicionales_onchange(this, iSeqRow) });
  $('#id_sc_field_bodega_entrega' + iSeqRow).bind('blur', function() { sc_form_entrega_parcial_factura_caja_bodega_entrega_onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_form_entrega_parcial_factura_caja_bodega_entrega_onchange(this, iSeqRow) })
                                            .bind('focus', function() { sc_form_entrega_parcial_factura_caja_bodega_entrega_onfocus(this, iSeqRow) });
  $('#id_sc_field_observacion_entrega' + iSeqRow).bind('blur', function() { sc_form_entrega_parcial_factura_caja_observacion_entrega_onblur(this, iSeqRow) })
                                                 .bind('change', function() { sc_form_entrega_parcial_factura_caja_observacion_entrega_onchange(this, iSeqRow) })
                                                 .bind('focus', function() { sc_form_entrega_parcial_factura_caja_observacion_entrega_onfocus(this, iSeqRow) });
} // scJQEventsAdd

function sc_form_entrega_parcial_factura_caja_id_t_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_entrega_parcial_factura_caja_cliente_onblur(oThis, iSeqRow) {
  do_ajax_form_entrega_parcial_factura_caja_validate_cliente();
  scCssBlur(oThis);
}

function sc_form_entrega_parcial_factura_caja_cliente_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_entrega_parcial_factura_caja_cliente_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_form_entrega_parcial_factura_caja_identificacion_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_entrega_parcial_factura_caja_fecha_fact_onblur(oThis, iSeqRow) {
  do_ajax_form_entrega_parcial_factura_caja_validate_fecha_fact();
  scCssBlur(oThis);
}

function sc_form_entrega_parcial_factura_caja_fecha_fact_hora_onblur(oThis, iSeqRow) {
  do_ajax_form_entrega_parcial_factura_caja_validate_fecha_fact();
  scCssBlur(oThis);
}

function sc_form_entrega_parcial_factura_caja_fecha_fact_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_entrega_parcial_factura_caja_fecha_fact_hora_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_entrega_parcial_factura_caja_fecha_fact_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_entrega_parcial_factura_caja_fecha_fact_hora_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_entrega_parcial_factura_caja_fecha_vence_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_entrega_parcial_factura_caja_fecha_vence_hora_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_entrega_parcial_factura_caja_doc_factura_onblur(oThis, iSeqRow) {
  do_ajax_form_entrega_parcial_factura_caja_validate_doc_factura();
  scCssBlur(oThis);
}

function sc_form_entrega_parcial_factura_caja_doc_factura_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_entrega_parcial_factura_caja_doc_factura_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_entrega_parcial_factura_caja_centrocost_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_entrega_parcial_factura_caja_usuario_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_entrega_parcial_factura_caja_subtotal_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_entrega_parcial_factura_caja_dscto_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_entrega_parcial_factura_caja_valor_iva_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_entrega_parcial_factura_caja_form_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_entrega_parcial_factura_caja_valor_neto_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_entrega_parcial_factura_caja_valor_pagado_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_entrega_parcial_factura_caja_valor_cambio_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_entrega_parcial_factura_caja_tipo_pago_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_entrega_parcial_factura_caja_reteiva_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_entrega_parcial_factura_caja_reteica_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_entrega_parcial_factura_caja_retefuente_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_entrega_parcial_factura_caja_vf_letras_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_entrega_parcial_factura_caja_tipo_venta_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_entrega_parcial_factura_caja_aux_sub_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_entrega_parcial_factura_caja_pronto_pago_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_entrega_parcial_factura_caja_estado_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_entrega_parcial_factura_caja_observanulacion_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_entrega_parcial_factura_caja_concepto_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_entrega_parcial_factura_caja_cant_total_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_entrega_parcial_factura_caja_flete_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_entrega_parcial_factura_caja_base_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_entrega_parcial_factura_caja_base_sin_iva_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_entrega_parcial_factura_caja_valor_bruto_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_entrega_parcial_factura_caja_base_calculo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_entrega_parcial_factura_caja_base_con_iva_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_entrega_parcial_factura_caja_bruto_sin_iva_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_entrega_parcial_factura_caja_otros_dscto_excento_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_entrega_parcial_factura_caja_otros_dscto_gravado_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_entrega_parcial_factura_caja_tipo_cuenta_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_entrega_parcial_factura_caja_plazo_dias_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_entrega_parcial_factura_caja_costo_mcia_gravada_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_entrega_parcial_factura_caja_costo_mcia_excenta_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_entrega_parcial_factura_caja_costo_inv_gravado_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_entrega_parcial_factura_caja_costo_inv_excenta_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_entrega_parcial_factura_caja_cree_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_entrega_parcial_factura_caja_descuento_pronto_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_entrega_parcial_factura_caja_factura_enviada_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_entrega_parcial_factura_caja_fecha_envio_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_entrega_parcial_factura_caja_fecha_envio_hora_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_entrega_parcial_factura_caja_saldo_credito_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_entrega_parcial_factura_caja_observacion_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_entrega_parcial_factura_caja_subcentro_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_entrega_parcial_factura_caja_anticipo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_entrega_parcial_factura_caja_id_ptv_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_entrega_parcial_factura_caja_resolucion_dian_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_entrega_parcial_factura_caja_usu_ventas_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_entrega_parcial_factura_caja_comision_bancaria_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_entrega_parcial_factura_caja_total_adm_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_entrega_parcial_factura_caja_total_imp_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_entrega_parcial_factura_caja_total_uti_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_entrega_parcial_factura_caja_iva_aiu_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_entrega_parcial_factura_caja_propina_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_entrega_parcial_factura_caja_impo_consumo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_entrega_parcial_factura_caja_impo_consumo2_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_entrega_parcial_factura_caja_ajuste_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_entrega_parcial_factura_caja_tipo_res_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_entrega_parcial_factura_caja_mandante_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_entrega_parcial_factura_caja_id_sucursal_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_entrega_parcial_factura_caja_municipio_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_entrega_parcial_factura_caja_idcaja_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_entrega_parcial_factura_caja_auuix_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_entrega_parcial_factura_caja_despacho_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_entrega_parcial_factura_caja_datos_adicionales_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_entrega_parcial_factura_caja_bodega_entrega_onblur(oThis, iSeqRow) {
  do_ajax_form_entrega_parcial_factura_caja_validate_bodega_entrega();
  scCssBlur(oThis);
}

function sc_form_entrega_parcial_factura_caja_bodega_entrega_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_entrega_parcial_factura_caja_bodega_entrega_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_entrega_parcial_factura_caja_observacion_entrega_onblur(oThis, iSeqRow) {
  do_ajax_form_entrega_parcial_factura_caja_validate_observacion_entrega();
  scCssBlur(oThis);
}

function sc_form_entrega_parcial_factura_caja_observacion_entrega_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_entrega_parcial_factura_caja_observacion_entrega_onfocus(oThis, iSeqRow) {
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
	displayChange_field("fecha_fact", "", status);
	displayChange_field("doc_factura", "", status);
	displayChange_field("cliente", "", status);
}

function displayChange_block_1(status) {
	displayChange_field("observacion_entrega", "", status);
}

function displayChange_block_2(status) {
	displayChange_field("bodega_entrega", "", status);
}

function displayChange_row(row, status) {
	displayChange_field_fecha_fact(row, status);
	displayChange_field_doc_factura(row, status);
	displayChange_field_cliente(row, status);
	displayChange_field_observacion_entrega(row, status);
	displayChange_field_bodega_entrega(row, status);
}

function displayChange_field(field, row, status) {
	if ("fecha_fact" == field) {
		displayChange_field_fecha_fact(row, status);
	}
	if ("doc_factura" == field) {
		displayChange_field_doc_factura(row, status);
	}
	if ("cliente" == field) {
		displayChange_field_cliente(row, status);
	}
	if ("observacion_entrega" == field) {
		displayChange_field_observacion_entrega(row, status);
	}
	if ("bodega_entrega" == field) {
		displayChange_field_bodega_entrega(row, status);
	}
}

function displayChange_field_fecha_fact(row, status) {
}

function displayChange_field_doc_factura(row, status) {
}

function displayChange_field_cliente(row, status) {
}

function displayChange_field_observacion_entrega(row, status) {
}

function displayChange_field_bodega_entrega(row, status) {
	if ("on" == status && typeof $("#nmsc_iframe_liga_form_entrega_parcial_factura_detalle_caja")[0].contentWindow.scRecreateSelect2 === "function") {
		$("#nmsc_iframe_liga_form_entrega_parcial_factura_detalle_caja")[0].contentWindow.scRecreateSelect2();
	}
}

function scRecreateSelect2() {
}
function scResetPagesDisplay() {
	$(".sc-form-page").show();
}

function scHidePage(pageNo) {
	$("#id_form_entrega_parcial_factura_caja_form" + pageNo).hide();
}

function scCheckNoPageSelected() {
	if (!$(".sc-form-page").filter(".scTabActive").filter(":visible").length) {
		var inactiveTabs = $(".sc-form-page").filter(".scTabInactive").filter(":visible");
		if (inactiveTabs.length) {
			var tabNo = $(inactiveTabs[0]).attr("id").substr(41);
		}
	}
}
var sc_jq_calendar_value = {};

function scJQCalendarAdd(iSeqRow) {
  $("#id_sc_field_fecha_fact" + iSeqRow).datepicker({
    beforeShow: function(input, inst) {
      var $oField = $(this),
          aParts  = $oField.val().split(" "),
          sTime   = "";
      sc_jq_calendar_value["#id_sc_field_fecha_fact" + iSeqRow] = $oField.val();
      if (2 == aParts.length) {
        sTime = " " + aParts[1];
      }
      if ('' == sTime || ' ' == sTime) {
        sTime = ' <?php echo $this->jqueryCalendarTimeStart($this->field_config['fecha_fact']['date_format']); ?>';
      }
      $oField.datepicker("option", "dateFormat", "<?php echo $this->jqueryCalendarDtFormat("" . str_replace(array('/', 'aaaa', 'hh', 'ii', 'ss', ':', ';', $_SESSION['scriptcase']['reg_conf']['date_sep'], $_SESSION['scriptcase']['reg_conf']['time_sep']), array('', 'yyyy', '','','', '', '', '', ''), $this->field_config['fecha_fact']['date_format']) . "", "" . $_SESSION['scriptcase']['reg_conf']['date_sep'] . ""); ?>" + sTime);
    },
    onClose: function(dateText, inst) {
      do_ajax_form_entrega_parcial_factura_caja_validate_fecha_fact(iSeqRow);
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
    dateFormat: "<?php echo $this->jqueryCalendarDtFormat("" . str_replace(array('/', 'aaaa', 'hh', 'ii', 'ss', ':', ';', $_SESSION['scriptcase']['reg_conf']['date_sep'], $_SESSION['scriptcase']['reg_conf']['time_sep']), array('', 'yyyy', '','','', '', '', '', ''), $this->field_config['fecha_fact']['date_format']) . "", "" . $_SESSION['scriptcase']['reg_conf']['date_sep'] . ""); ?>",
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
  $("#id_sc_field_fecha_vence" + iSeqRow).datepicker({
    beforeShow: function(input, inst) {
      var $oField = $(this),
          aParts  = $oField.val().split(" "),
          sTime   = "";
      sc_jq_calendar_value["#id_sc_field_fecha_vence" + iSeqRow] = $oField.val();
      if (2 == aParts.length) {
        sTime = " " + aParts[1];
      }
      if ('' == sTime || ' ' == sTime) {
        sTime = ' <?php echo $this->jqueryCalendarTimeStart($this->field_config['fecha_vence']['date_format']); ?>';
      }
      $oField.datepicker("option", "dateFormat", "<?php echo $this->jqueryCalendarDtFormat("" . str_replace(array('/', 'aaaa', 'hh', 'ii', 'ss', ':', ';', $_SESSION['scriptcase']['reg_conf']['date_sep'], $_SESSION['scriptcase']['reg_conf']['time_sep']), array('', 'yyyy', '','','', '', '', '', ''), $this->field_config['fecha_vence']['date_format']) . "", "" . $_SESSION['scriptcase']['reg_conf']['date_sep'] . ""); ?>" + sTime);
    },
    onClose: function(dateText, inst) {
      do_ajax_form_entrega_parcial_factura_caja_validate_fecha_vence(iSeqRow);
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
    dateFormat: "<?php echo $this->jqueryCalendarDtFormat("" . str_replace(array('/', 'aaaa', 'hh', 'ii', 'ss', ':', ';', $_SESSION['scriptcase']['reg_conf']['date_sep'], $_SESSION['scriptcase']['reg_conf']['time_sep']), array('', 'yyyy', '','','', '', '', '', ''), $this->field_config['fecha_vence']['date_format']) . "", "" . $_SESSION['scriptcase']['reg_conf']['date_sep'] . ""); ?>",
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
  $("#id_sc_field_fecha_envio" + iSeqRow).datepicker({
    beforeShow: function(input, inst) {
      var $oField = $(this),
          aParts  = $oField.val().split(" "),
          sTime   = "";
      sc_jq_calendar_value["#id_sc_field_fecha_envio" + iSeqRow] = $oField.val();
      if (2 == aParts.length) {
        sTime = " " + aParts[1];
      }
      if ('' == sTime || ' ' == sTime) {
        sTime = ' <?php echo $this->jqueryCalendarTimeStart($this->field_config['fecha_envio']['date_format']); ?>';
      }
      $oField.datepicker("option", "dateFormat", "<?php echo $this->jqueryCalendarDtFormat("" . str_replace(array('/', 'aaaa', 'hh', 'ii', 'ss', ':', ';', $_SESSION['scriptcase']['reg_conf']['date_sep'], $_SESSION['scriptcase']['reg_conf']['time_sep']), array('', 'yyyy', '','','', '', '', '', ''), $this->field_config['fecha_envio']['date_format']) . "", "" . $_SESSION['scriptcase']['reg_conf']['date_sep'] . ""); ?>" + sTime);
    },
    onClose: function(dateText, inst) {
      do_ajax_form_entrega_parcial_factura_caja_validate_fecha_envio(iSeqRow);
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
    dateFormat: "<?php echo $this->jqueryCalendarDtFormat("" . str_replace(array('/', 'aaaa', 'hh', 'ii', 'ss', ':', ';', $_SESSION['scriptcase']['reg_conf']['date_sep'], $_SESSION['scriptcase']['reg_conf']['time_sep']), array('', 'yyyy', '','','', '', '', '', ''), $this->field_config['fecha_envio']['date_format']) . "", "" . $_SESSION['scriptcase']['reg_conf']['date_sep'] . ""); ?>",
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
                         $(t).html("<a href=\"javascript:nm_mostra_doc('0', '"+rs2+"', 'form_entrega_parcial_factura_caja')\">"+$('#id_read_on_'+field+iSeqRow).text()+"</a>");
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

