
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
  scEventControl_data["refe_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["nombre_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["precio_venta_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cant_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["dscto_apli_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["iva_valor_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["preciofinal_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["articulo_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["id_devolucion_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cant_vendida_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["codigo_barra_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["ser_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["dsctosiniva_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["dscto_por_unidad_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["grupo_art_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["impo_valor_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["impo_valor2_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["id_art_det_factura_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["basepor_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["utiva_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["gratis_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["ivaobs_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["incobs_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["otrobs_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["pre_real_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["refe_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["refe_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["nombre_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["nombre_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["precio_venta_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["precio_venta_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cant_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cant_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["dscto_apli_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["dscto_apli_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["iva_valor_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["iva_valor_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["preciofinal_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["preciofinal_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["articulo_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["articulo_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["id_devolucion_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["id_devolucion_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cant_vendida_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cant_vendida_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["codigo_barra_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["codigo_barra_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["ser_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["ser_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["dsctosiniva_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["dsctosiniva_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["dscto_por_unidad_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["dscto_por_unidad_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["grupo_art_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["grupo_art_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["impo_valor_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["impo_valor_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["impo_valor2_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["impo_valor2_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["id_art_det_factura_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["id_art_det_factura_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["basepor_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["basepor_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["utiva_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["utiva_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["gratis_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["gratis_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["ivaobs_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["ivaobs_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["incobs_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["incobs_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["otrobs_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["otrobs_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["pre_real_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["pre_real_" + iSeqRow]["change"]) {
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
  if ("dscto_apli_" + iSeq == fieldName) {
    _scCalculatorBlurOk[fieldId] = false;
  }
  scEventControl_data[fieldName]["blur"] = true;
  if ("cant_" + iSeq == fieldName) {
    scEventControl_data[fieldName]["change"]   = true;
    scEventControl_data[fieldName]["original"] = $(oField).val();
    scEventControl_data[fieldName]["calculated"] = $(oField).val();
    return;
  }
  if ("dscto_apli_" + iSeq == fieldName) {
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

function scEventControl_onCalculator_dscto_apli_() {
  if (!_scCalculatorControl["id_sc_field_dscto_apli_"]) {
    _scCalculatorBlurOk["id_sc_field_dscto_apli_"] = true;
    do_ajax_form_devolucion_venta_detalle_event_dscto_apli__onblur();
  }
} // scEventControl_onCalculator_dscto_apli_

var scEventControl_data = {};

function scJQEventsAdd(iSeqRow) {
  $('#id_sc_field_id_' + iSeqRow).bind('change', function() { sc_form_devolucion_venta_detalle_id__onchange(this, iSeqRow) });
  $('#id_sc_field_id_devolucion_' + iSeqRow).bind('blur', function() { sc_form_devolucion_venta_detalle_id_devolucion__onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_form_devolucion_venta_detalle_id_devolucion__onchange(this, iSeqRow) })
                                            .bind('focus', function() { sc_form_devolucion_venta_detalle_id_devolucion__onfocus(this, iSeqRow) });
  $('#id_sc_field_articulo_' + iSeqRow).bind('blur', function() { sc_form_devolucion_venta_detalle_articulo__onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_form_devolucion_venta_detalle_articulo__onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_devolucion_venta_detalle_articulo__onfocus(this, iSeqRow) });
  $('#id_sc_field_cant_' + iSeqRow).bind('blur', function() { sc_form_devolucion_venta_detalle_cant__onblur(this, iSeqRow) })
                                   .bind('change', function() { sc_form_devolucion_venta_detalle_cant__onchange(this, iSeqRow) })
                                   .bind('focus', function() { sc_form_devolucion_venta_detalle_cant__onfocus(this, iSeqRow) });
  $('#id_sc_field_precio_venta_' + iSeqRow).bind('blur', function() { sc_form_devolucion_venta_detalle_precio_venta__onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_form_devolucion_venta_detalle_precio_venta__onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_form_devolucion_venta_detalle_precio_venta__onfocus(this, iSeqRow) });
  $('#id_sc_field_dscto_apli_' + iSeqRow).bind('blur', function() { sc_form_devolucion_venta_detalle_dscto_apli__onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_form_devolucion_venta_detalle_dscto_apli__onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_devolucion_venta_detalle_dscto_apli__onfocus(this, iSeqRow) });
  $('#id_sc_field_iva_valor_' + iSeqRow).bind('blur', function() { sc_form_devolucion_venta_detalle_iva_valor__onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_form_devolucion_venta_detalle_iva_valor__onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_devolucion_venta_detalle_iva_valor__onfocus(this, iSeqRow) });
  $('#id_sc_field_preciofinal_' + iSeqRow).bind('blur', function() { sc_form_devolucion_venta_detalle_preciofinal__onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_form_devolucion_venta_detalle_preciofinal__onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_devolucion_venta_detalle_preciofinal__onfocus(this, iSeqRow) });
  $('#id_sc_field_nombre_' + iSeqRow).bind('blur', function() { sc_form_devolucion_venta_detalle_nombre__onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_form_devolucion_venta_detalle_nombre__onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_devolucion_venta_detalle_nombre__onfocus(this, iSeqRow) });
  $('#id_sc_field_refe_' + iSeqRow).bind('blur', function() { sc_form_devolucion_venta_detalle_refe__onblur(this, iSeqRow) })
                                   .bind('change', function() { sc_form_devolucion_venta_detalle_refe__onchange(this, iSeqRow) })
                                   .bind('focus', function() { sc_form_devolucion_venta_detalle_refe__onfocus(this, iSeqRow) });
  $('#id_sc_field_costo_pro_' + iSeqRow).bind('change', function() { sc_form_devolucion_venta_detalle_costo_pro__onchange(this, iSeqRow) });
  $('#id_sc_field_tipovta_' + iSeqRow).bind('change', function() { sc_form_devolucion_venta_detalle_tipovta__onchange(this, iSeqRow) });
  $('#id_sc_field_cant_vendida_' + iSeqRow).bind('blur', function() { sc_form_devolucion_venta_detalle_cant_vendida__onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_form_devolucion_venta_detalle_cant_vendida__onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_form_devolucion_venta_detalle_cant_vendida__onfocus(this, iSeqRow) });
  $('#id_sc_field_id_art_det_factura_' + iSeqRow).bind('blur', function() { sc_form_devolucion_venta_detalle_id_art_det_factura__onblur(this, iSeqRow) })
                                                 .bind('change', function() { sc_form_devolucion_venta_detalle_id_art_det_factura__onchange(this, iSeqRow) })
                                                 .bind('focus', function() { sc_form_devolucion_venta_detalle_id_art_det_factura__onfocus(this, iSeqRow) });
  $('#id_sc_field_costo_proniif_' + iSeqRow).bind('change', function() { sc_form_devolucion_venta_detalle_costo_proniif__onchange(this, iSeqRow) });
  $('#id_sc_field_dsctosiniva_' + iSeqRow).bind('blur', function() { sc_form_devolucion_venta_detalle_dsctosiniva__onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_form_devolucion_venta_detalle_dsctosiniva__onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_devolucion_venta_detalle_dsctosiniva__onfocus(this, iSeqRow) });
  $('#id_sc_field_dscto_por_unidad_' + iSeqRow).bind('blur', function() { sc_form_devolucion_venta_detalle_dscto_por_unidad__onblur(this, iSeqRow) })
                                               .bind('change', function() { sc_form_devolucion_venta_detalle_dscto_por_unidad__onchange(this, iSeqRow) })
                                               .bind('focus', function() { sc_form_devolucion_venta_detalle_dscto_por_unidad__onfocus(this, iSeqRow) });
  $('#id_sc_field_grupo_art_' + iSeqRow).bind('blur', function() { sc_form_devolucion_venta_detalle_grupo_art__onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_form_devolucion_venta_detalle_grupo_art__onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_devolucion_venta_detalle_grupo_art__onfocus(this, iSeqRow) });
  $('#id_sc_field_impo_valor_' + iSeqRow).bind('blur', function() { sc_form_devolucion_venta_detalle_impo_valor__onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_form_devolucion_venta_detalle_impo_valor__onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_devolucion_venta_detalle_impo_valor__onfocus(this, iSeqRow) });
  $('#id_sc_field_impo_valor2_' + iSeqRow).bind('blur', function() { sc_form_devolucion_venta_detalle_impo_valor2__onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_form_devolucion_venta_detalle_impo_valor2__onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_devolucion_venta_detalle_impo_valor2__onfocus(this, iSeqRow) });
  $('#id_sc_field_basepor_' + iSeqRow).bind('blur', function() { sc_form_devolucion_venta_detalle_basepor__onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_form_devolucion_venta_detalle_basepor__onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_devolucion_venta_detalle_basepor__onfocus(this, iSeqRow) });
  $('#id_sc_field_utiva_' + iSeqRow).bind('blur', function() { sc_form_devolucion_venta_detalle_utiva__onblur(this, iSeqRow) })
                                    .bind('change', function() { sc_form_devolucion_venta_detalle_utiva__onchange(this, iSeqRow) })
                                    .bind('focus', function() { sc_form_devolucion_venta_detalle_utiva__onfocus(this, iSeqRow) });
  $('#id_sc_field_gratis_' + iSeqRow).bind('blur', function() { sc_form_devolucion_venta_detalle_gratis__onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_form_devolucion_venta_detalle_gratis__onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_devolucion_venta_detalle_gratis__onfocus(this, iSeqRow) });
  $('#id_sc_field_ivaobs_' + iSeqRow).bind('blur', function() { sc_form_devolucion_venta_detalle_ivaobs__onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_form_devolucion_venta_detalle_ivaobs__onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_devolucion_venta_detalle_ivaobs__onfocus(this, iSeqRow) });
  $('#id_sc_field_incobs_' + iSeqRow).bind('blur', function() { sc_form_devolucion_venta_detalle_incobs__onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_form_devolucion_venta_detalle_incobs__onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_devolucion_venta_detalle_incobs__onfocus(this, iSeqRow) });
  $('#id_sc_field_otrobs_' + iSeqRow).bind('blur', function() { sc_form_devolucion_venta_detalle_otrobs__onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_form_devolucion_venta_detalle_otrobs__onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_devolucion_venta_detalle_otrobs__onfocus(this, iSeqRow) });
  $('#id_sc_field_pre_real_' + iSeqRow).bind('blur', function() { sc_form_devolucion_venta_detalle_pre_real__onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_form_devolucion_venta_detalle_pre_real__onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_devolucion_venta_detalle_pre_real__onfocus(this, iSeqRow) });
  $('#id_sc_field_unidad_' + iSeqRow).bind('change', function() { sc_form_devolucion_venta_detalle_unidad__onchange(this, iSeqRow) });
  $('#id_sc_field_cant_aux_' + iSeqRow).bind('change', function() { sc_form_devolucion_venta_detalle_cant_aux__onchange(this, iSeqRow) });
  $('#id_sc_field_codigo_barra_' + iSeqRow).bind('blur', function() { sc_form_devolucion_venta_detalle_codigo_barra__onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_form_devolucion_venta_detalle_codigo_barra__onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_form_devolucion_venta_detalle_codigo_barra__onfocus(this, iSeqRow) });
  $('#id_sc_field_ser_' + iSeqRow).bind('blur', function() { sc_form_devolucion_venta_detalle_ser__onblur(this, iSeqRow) })
                                  .bind('change', function() { sc_form_devolucion_venta_detalle_ser__onchange(this, iSeqRow) })
                                  .bind('focus', function() { sc_form_devolucion_venta_detalle_ser__onfocus(this, iSeqRow) });
} // scJQEventsAdd

function sc_form_devolucion_venta_detalle_id__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_devolucion_venta_detalle_id_devolucion__onblur(oThis, iSeqRow) {
  do_ajax_form_devolucion_venta_detalle_validate_id_devolucion_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_devolucion_venta_detalle_id_devolucion__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  nm_check_insert(iSeqRow);
}

function sc_form_devolucion_venta_detalle_id_devolucion__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_devolucion_venta_detalle_articulo__onblur(oThis, iSeqRow) {
  do_ajax_form_devolucion_venta_detalle_validate_articulo_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_devolucion_venta_detalle_articulo__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  nm_check_insert(iSeqRow);
}

function sc_form_devolucion_venta_detalle_articulo__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_devolucion_venta_detalle_cant__onblur(oThis, iSeqRow) {
  do_ajax_form_devolucion_venta_detalle_validate_cant_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_devolucion_venta_detalle_cant__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_form_devolucion_venta_detalle_event_cant__onchange(iSeqRow);
  nm_check_insert(iSeqRow);
}

function sc_form_devolucion_venta_detalle_cant__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_devolucion_venta_detalle_precio_venta__onblur(oThis, iSeqRow) {
  do_ajax_form_devolucion_venta_detalle_validate_precio_venta_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_devolucion_venta_detalle_precio_venta__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  nm_check_insert(iSeqRow);
}

function sc_form_devolucion_venta_detalle_precio_venta__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_devolucion_venta_detalle_dscto_apli__onblur(oThis, iSeqRow) {
  do_ajax_form_devolucion_venta_detalle_validate_dscto_apli_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_devolucion_venta_detalle_dscto_apli__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_form_devolucion_venta_detalle_event_dscto_apli__onchange(iSeqRow);
  nm_check_insert(iSeqRow);
}

function sc_form_devolucion_venta_detalle_dscto_apli__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_devolucion_venta_detalle_iva_valor__onblur(oThis, iSeqRow) {
  do_ajax_form_devolucion_venta_detalle_validate_iva_valor_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_devolucion_venta_detalle_iva_valor__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  nm_check_insert(iSeqRow);
}

function sc_form_devolucion_venta_detalle_iva_valor__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_devolucion_venta_detalle_preciofinal__onblur(oThis, iSeqRow) {
  do_ajax_form_devolucion_venta_detalle_validate_preciofinal_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_devolucion_venta_detalle_preciofinal__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  nm_check_insert(iSeqRow);
}

function sc_form_devolucion_venta_detalle_preciofinal__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_devolucion_venta_detalle_nombre__onblur(oThis, iSeqRow) {
  do_ajax_form_devolucion_venta_detalle_validate_nombre_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_devolucion_venta_detalle_nombre__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  nm_check_insert(iSeqRow);
}

function sc_form_devolucion_venta_detalle_nombre__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_devolucion_venta_detalle_refe__onblur(oThis, iSeqRow) {
  do_ajax_form_devolucion_venta_detalle_validate_refe_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_devolucion_venta_detalle_refe__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  nm_check_insert(iSeqRow);
}

function sc_form_devolucion_venta_detalle_refe__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_devolucion_venta_detalle_costo_pro__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_devolucion_venta_detalle_tipovta__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_devolucion_venta_detalle_cant_vendida__onblur(oThis, iSeqRow) {
  do_ajax_form_devolucion_venta_detalle_validate_cant_vendida_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_devolucion_venta_detalle_cant_vendida__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  nm_check_insert(iSeqRow);
}

function sc_form_devolucion_venta_detalle_cant_vendida__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_devolucion_venta_detalle_id_art_det_factura__onblur(oThis, iSeqRow) {
  do_ajax_form_devolucion_venta_detalle_validate_id_art_det_factura_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_devolucion_venta_detalle_id_art_det_factura__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  nm_check_insert(iSeqRow);
}

function sc_form_devolucion_venta_detalle_id_art_det_factura__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_devolucion_venta_detalle_costo_proniif__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_devolucion_venta_detalle_dsctosiniva__onblur(oThis, iSeqRow) {
  do_ajax_form_devolucion_venta_detalle_validate_dsctosiniva_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_devolucion_venta_detalle_dsctosiniva__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  nm_check_insert(iSeqRow);
}

function sc_form_devolucion_venta_detalle_dsctosiniva__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_devolucion_venta_detalle_dscto_por_unidad__onblur(oThis, iSeqRow) {
  do_ajax_form_devolucion_venta_detalle_validate_dscto_por_unidad_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_devolucion_venta_detalle_dscto_por_unidad__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  nm_check_insert(iSeqRow);
}

function sc_form_devolucion_venta_detalle_dscto_por_unidad__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_devolucion_venta_detalle_grupo_art__onblur(oThis, iSeqRow) {
  do_ajax_form_devolucion_venta_detalle_validate_grupo_art_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_devolucion_venta_detalle_grupo_art__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  nm_check_insert(iSeqRow);
}

function sc_form_devolucion_venta_detalle_grupo_art__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_devolucion_venta_detalle_impo_valor__onblur(oThis, iSeqRow) {
  do_ajax_form_devolucion_venta_detalle_validate_impo_valor_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_devolucion_venta_detalle_impo_valor__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  nm_check_insert(iSeqRow);
}

function sc_form_devolucion_venta_detalle_impo_valor__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_devolucion_venta_detalle_impo_valor2__onblur(oThis, iSeqRow) {
  do_ajax_form_devolucion_venta_detalle_validate_impo_valor2_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_devolucion_venta_detalle_impo_valor2__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  nm_check_insert(iSeqRow);
}

function sc_form_devolucion_venta_detalle_impo_valor2__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_devolucion_venta_detalle_basepor__onblur(oThis, iSeqRow) {
  do_ajax_form_devolucion_venta_detalle_validate_basepor_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_devolucion_venta_detalle_basepor__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  nm_check_insert(iSeqRow);
}

function sc_form_devolucion_venta_detalle_basepor__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_devolucion_venta_detalle_utiva__onblur(oThis, iSeqRow) {
  do_ajax_form_devolucion_venta_detalle_validate_utiva_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_devolucion_venta_detalle_utiva__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  nm_check_insert(iSeqRow);
}

function sc_form_devolucion_venta_detalle_utiva__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_devolucion_venta_detalle_gratis__onblur(oThis, iSeqRow) {
  do_ajax_form_devolucion_venta_detalle_validate_gratis_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_devolucion_venta_detalle_gratis__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  nm_check_insert(iSeqRow);
}

function sc_form_devolucion_venta_detalle_gratis__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_devolucion_venta_detalle_ivaobs__onblur(oThis, iSeqRow) {
  do_ajax_form_devolucion_venta_detalle_validate_ivaobs_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_devolucion_venta_detalle_ivaobs__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  nm_check_insert(iSeqRow);
}

function sc_form_devolucion_venta_detalle_ivaobs__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_devolucion_venta_detalle_incobs__onblur(oThis, iSeqRow) {
  do_ajax_form_devolucion_venta_detalle_validate_incobs_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_devolucion_venta_detalle_incobs__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  nm_check_insert(iSeqRow);
}

function sc_form_devolucion_venta_detalle_incobs__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_devolucion_venta_detalle_otrobs__onblur(oThis, iSeqRow) {
  do_ajax_form_devolucion_venta_detalle_validate_otrobs_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_devolucion_venta_detalle_otrobs__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  nm_check_insert(iSeqRow);
}

function sc_form_devolucion_venta_detalle_otrobs__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_devolucion_venta_detalle_pre_real__onblur(oThis, iSeqRow) {
  do_ajax_form_devolucion_venta_detalle_validate_pre_real_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_devolucion_venta_detalle_pre_real__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  nm_check_insert(iSeqRow);
}

function sc_form_devolucion_venta_detalle_pre_real__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_devolucion_venta_detalle_unidad__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_devolucion_venta_detalle_cant_aux__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_devolucion_venta_detalle_codigo_barra__onblur(oThis, iSeqRow) {
  do_ajax_form_devolucion_venta_detalle_validate_codigo_barra_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_devolucion_venta_detalle_codigo_barra__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  nm_check_insert(iSeqRow);
}

function sc_form_devolucion_venta_detalle_codigo_barra__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_devolucion_venta_detalle_ser__onblur(oThis, iSeqRow) {
  do_ajax_form_devolucion_venta_detalle_validate_ser_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_devolucion_venta_detalle_ser__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  nm_check_insert(iSeqRow);
}

function sc_form_devolucion_venta_detalle_ser__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function displayChange_block(block, status) {
	if ("0" == block) {
		displayChange_block_0(status);
	}
}

function displayChange_block_0(status) {
	displayChange_field("refe_", "", status);
	displayChange_field("nombre_", "", status);
	displayChange_field("precio_venta_", "", status);
	displayChange_field("cant_", "", status);
	displayChange_field("dscto_apli_", "", status);
	displayChange_field("iva_valor_", "", status);
	displayChange_field("preciofinal_", "", status);
	displayChange_field("articulo_", "", status);
	displayChange_field("id_devolucion_", "", status);
	displayChange_field("cant_vendida_", "", status);
	displayChange_field("codigo_barra_", "", status);
	displayChange_field("ser_", "", status);
	displayChange_field("dsctosiniva_", "", status);
	displayChange_field("dscto_por_unidad_", "", status);
	displayChange_field("grupo_art_", "", status);
	displayChange_field("impo_valor_", "", status);
	displayChange_field("impo_valor2_", "", status);
	displayChange_field("id_art_det_factura_", "", status);
	displayChange_field("basepor_", "", status);
	displayChange_field("utiva_", "", status);
	displayChange_field("gratis_", "", status);
	displayChange_field("ivaobs_", "", status);
	displayChange_field("incobs_", "", status);
	displayChange_field("otrobs_", "", status);
	displayChange_field("pre_real_", "", status);
}

function displayChange_row(row, status) {
	displayChange_field_refe_(row, status);
	displayChange_field_nombre_(row, status);
	displayChange_field_precio_venta_(row, status);
	displayChange_field_cant_(row, status);
	displayChange_field_dscto_apli_(row, status);
	displayChange_field_iva_valor_(row, status);
	displayChange_field_preciofinal_(row, status);
	displayChange_field_articulo_(row, status);
	displayChange_field_id_devolucion_(row, status);
	displayChange_field_cant_vendida_(row, status);
	displayChange_field_codigo_barra_(row, status);
	displayChange_field_ser_(row, status);
	displayChange_field_dsctosiniva_(row, status);
	displayChange_field_dscto_por_unidad_(row, status);
	displayChange_field_grupo_art_(row, status);
	displayChange_field_impo_valor_(row, status);
	displayChange_field_impo_valor2_(row, status);
	displayChange_field_id_art_det_factura_(row, status);
	displayChange_field_basepor_(row, status);
	displayChange_field_utiva_(row, status);
	displayChange_field_gratis_(row, status);
	displayChange_field_ivaobs_(row, status);
	displayChange_field_incobs_(row, status);
	displayChange_field_otrobs_(row, status);
	displayChange_field_pre_real_(row, status);
}

function displayChange_field(field, row, status) {
	if ("refe_" == field) {
		displayChange_field_refe_(row, status);
	}
	if ("nombre_" == field) {
		displayChange_field_nombre_(row, status);
	}
	if ("precio_venta_" == field) {
		displayChange_field_precio_venta_(row, status);
	}
	if ("cant_" == field) {
		displayChange_field_cant_(row, status);
	}
	if ("dscto_apli_" == field) {
		displayChange_field_dscto_apli_(row, status);
	}
	if ("iva_valor_" == field) {
		displayChange_field_iva_valor_(row, status);
	}
	if ("preciofinal_" == field) {
		displayChange_field_preciofinal_(row, status);
	}
	if ("articulo_" == field) {
		displayChange_field_articulo_(row, status);
	}
	if ("id_devolucion_" == field) {
		displayChange_field_id_devolucion_(row, status);
	}
	if ("cant_vendida_" == field) {
		displayChange_field_cant_vendida_(row, status);
	}
	if ("codigo_barra_" == field) {
		displayChange_field_codigo_barra_(row, status);
	}
	if ("ser_" == field) {
		displayChange_field_ser_(row, status);
	}
	if ("dsctosiniva_" == field) {
		displayChange_field_dsctosiniva_(row, status);
	}
	if ("dscto_por_unidad_" == field) {
		displayChange_field_dscto_por_unidad_(row, status);
	}
	if ("grupo_art_" == field) {
		displayChange_field_grupo_art_(row, status);
	}
	if ("impo_valor_" == field) {
		displayChange_field_impo_valor_(row, status);
	}
	if ("impo_valor2_" == field) {
		displayChange_field_impo_valor2_(row, status);
	}
	if ("id_art_det_factura_" == field) {
		displayChange_field_id_art_det_factura_(row, status);
	}
	if ("basepor_" == field) {
		displayChange_field_basepor_(row, status);
	}
	if ("utiva_" == field) {
		displayChange_field_utiva_(row, status);
	}
	if ("gratis_" == field) {
		displayChange_field_gratis_(row, status);
	}
	if ("ivaobs_" == field) {
		displayChange_field_ivaobs_(row, status);
	}
	if ("incobs_" == field) {
		displayChange_field_incobs_(row, status);
	}
	if ("otrobs_" == field) {
		displayChange_field_otrobs_(row, status);
	}
	if ("pre_real_" == field) {
		displayChange_field_pre_real_(row, status);
	}
}

function displayChange_field_refe_(row, status) {
}

function displayChange_field_nombre_(row, status) {
}

function displayChange_field_precio_venta_(row, status) {
}

function displayChange_field_cant_(row, status) {
}

function displayChange_field_dscto_apli_(row, status) {
}

function displayChange_field_iva_valor_(row, status) {
}

function displayChange_field_preciofinal_(row, status) {
}

function displayChange_field_articulo_(row, status) {
}

function displayChange_field_id_devolucion_(row, status) {
}

function displayChange_field_cant_vendida_(row, status) {
}

function displayChange_field_codigo_barra_(row, status) {
}

function displayChange_field_ser_(row, status) {
}

function displayChange_field_dsctosiniva_(row, status) {
}

function displayChange_field_dscto_por_unidad_(row, status) {
}

function displayChange_field_grupo_art_(row, status) {
}

function displayChange_field_impo_valor_(row, status) {
}

function displayChange_field_impo_valor2_(row, status) {
}

function displayChange_field_id_art_det_factura_(row, status) {
}

function displayChange_field_basepor_(row, status) {
}

function displayChange_field_utiva_(row, status) {
}

function displayChange_field_gratis_(row, status) {
}

function displayChange_field_ivaobs_(row, status) {
}

function displayChange_field_incobs_(row, status) {
}

function displayChange_field_otrobs_(row, status) {
}

function displayChange_field_pre_real_(row, status) {
}

function scRecreateSelect2() {
}
function scResetPagesDisplay() {
	$(".sc-form-page").show();
}

function scHidePage(pageNo) {
	$("#id_form_devolucion_venta_detalle_form" + pageNo).hide();
}

function scCheckNoPageSelected() {
	if (!$(".sc-form-page").filter(".scTabActive").filter(":visible").length) {
		var inactiveTabs = $(".sc-form-page").filter(".scTabInactive").filter(":visible");
		if (inactiveTabs.length) {
			var tabNo = $(inactiveTabs[0]).attr("id").substr(37);
		}
	}
}
<?php

$formWidthCorrection = '';
if (false !== strpos($this->Ini->form_table_width, 'calc')) {
	$formWidthCalc = substr($this->Ini->form_table_width, strpos($this->Ini->form_table_width, '(') + 1);
	$formWidthCalc = substr($formWidthCalc, 0, strpos($formWidthCalc, ')'));
	$formWidthParts = explode(' ', $formWidthCalc);
	if (3 == count($formWidthParts) && 'px' == substr($formWidthParts[2], -2)) {
		$formWidthParts[2] = substr($formWidthParts[2], 0, -2) / 2;
		$formWidthCorrection = $formWidthParts[1] . ' ' . $formWidthParts[2];
	}
}

?>

$(window).scroll(function() {
	scSetFixedHeaders();
});

var rerunHeaderDisplay = 1;

function scSetFixedHeaders(forceDisplay) {
	if (null == forceDisplay) {
		forceDisplay = false;
	}
	var divScroll, formHeaders, headerPlaceholder;
	formHeaders = scGetHeaderRow();
	headerPlaceholder = $("#sc-id-fixedheaders-placeholder");
	if (!formHeaders) {
		headerPlaceholder.hide();
	}
	else {
		if (scIsHeaderVisible(formHeaders)) {
			headerPlaceholder.hide();
		}
		else {
			if (!headerPlaceholder.filter(":visible").length || forceDisplay) {
				scSetFixedHeadersContents(formHeaders, headerPlaceholder);
				scSetFixedHeadersSize(formHeaders);
				headerPlaceholder.show();
			}
			scSetFixedHeadersPosition(formHeaders, headerPlaceholder);
			if (0 < rerunHeaderDisplay) {
				rerunHeaderDisplay--;
				setTimeout(function() {
					scSetFixedHeadersContents(formHeaders, headerPlaceholder);
					scSetFixedHeadersSize(formHeaders);
					headerPlaceholder.show();
					scSetFixedHeadersPosition(formHeaders, headerPlaceholder);
				}, 5);
			}
		}
	}
}

function scSetFixedHeadersPosition(formHeaders, headerPlaceholder) {
	if (formHeaders) {
		headerPlaceholder.css({"top": 0<?php echo $formWidthCorrection ?>, "left": (Math.floor(formHeaders.offset().left) - $(document).scrollLeft()<?php echo $formWidthCorrection ?>) + "px"});
	}
}

function scIsHeaderVisible(formHeaders) {
	if (typeof(scIsHeaderVisibleMobile) === typeof(function(){})) { return scIsHeaderVisibleMobile(formHeaders); }
	return formHeaders.offset().top > $(document).scrollTop();
}

function scGetHeaderRow() {
	var formHeaders = $(".sc-ui-header-row").filter(":visible");
	if (!formHeaders.length) {
		formHeaders = false;
	}
	return formHeaders;
}

function scSetFixedHeadersContents(formHeaders, headerPlaceholder) {
	var i, htmlContent;
	htmlContent = "<table id=\"sc-id-fixed-headers\" class=\"scFormTable\">";
	for (i = 0; i < formHeaders.length; i++) {
		htmlContent += "<tr class=\"scFormLabelOddMult\" id=\"sc-id-headers-row-" + i + "\">" + $(formHeaders[i]).html() + "</tr>";
	}
	htmlContent += "</table>";
	headerPlaceholder.html(htmlContent);
}

function scSetFixedHeadersSize(formHeaders) {
	var i, j, headerColumns, formColumns, cellHeight, cellWidth, tableOriginal, tableHeaders;
	tableOriginal = $("#hidden_bloco_0");
	tableHeaders = document.getElementById("sc-id-fixed-headers");
	$(tableHeaders).css("width", $(tableOriginal).outerWidth());
	for (i = 0; i < formHeaders.length; i++) {
		headerColumns = $("#sc-id-fixed-headers-row-" + i).find("td");
		formColumns = $(formHeaders[i]).find("td");
		for (j = 0; j < formColumns.length; j++) {
			if (window.getComputedStyle(formColumns[j])) {
				cellWidth = window.getComputedStyle(formColumns[j]).width;
				cellHeight = window.getComputedStyle(formColumns[j]).height;
			}
			else {
				cellWidth = $(formColumns[j]).width() + "px";
				cellHeight = $(formColumns[j]).height() + "px";
			}
			$(headerColumns[j]).css({
				"width": cellWidth,
				"height": cellHeight
			});
		}
	}
}
var jqCalcMonetPos = {};
var _scCalculatorBlurOk = {};

function scJQCalculatorAdd(iSeqRow) {
  _scCalculatorBlurOk["id_sc_field_ser_" + iSeqRow] = true;
  $("#id_sc_field_dscto_apli_" + iSeqRow).calculator({
    onOpen: function(value, inst) {
      if (typeof _scCalculatorControl !== "undefined") {
        if (!_scCalculatorControl["id_sc_field_dscto_apli_" + iSeqRow]) {
          _scCalculatorControl["id_sc_field_dscto_apli_" + iSeqRow] = true;
        }
      }
      value = scJQCalculatorUnformat(value, "#id_sc_field_dscto_apli_" + iSeqRow, '<?php echo str_replace("'", "\'", $this->field_config['dscto_apli_']['symbol_grp']); ?>', <?php echo $this->field_config['dscto_apli_']['symbol_fmt']; ?>, '<?php echo str_replace("'", "\'", $this->field_config['dscto_apli_']['symbol_dec']); ?>', '<?php echo str_replace("'", "\'", $this->field_config['dscto_apli_']['symbol_mon']); ?>');
      $(this).val(value);
    },
    onClose: function(value, inst) {
      var oldValue = $(this.val);
      if (typeof _scCalculatorControl !== "undefined") {
        if (_scCalculatorControl["id_sc_field_dscto_apli_" + iSeqRow]) {
          _scCalculatorControl["id_sc_field_dscto_apli_" + iSeqRow] = null;
        }
      }
      value = scJQCalculatorFormat(value, "#id_sc_field_dscto_apli_" + iSeqRow, '<?php echo str_replace("'", "\'", $this->field_config['dscto_apli_']['symbol_grp']); ?>', <?php echo $this->field_config['dscto_apli_']['symbol_fmt']; ?>, '<?php echo str_replace("'", "\'", $this->field_config['dscto_apli_']['symbol_dec']); ?>', 2, '<?php echo str_replace("'", "\'", $this->field_config['dscto_apli_']['symbol_mon']); ?>');
      $(this).val(value);
      if (oldValue != value) {
        $(this).trigger('change');
      }
    },
    precision: 2,
    showOn: "button",
<?php
$miniCalculatorIcon = $this->jqueryIconFile('calculator');
$miniCalculatorFA   = $this->jqueryFAFile('calculator');
if ('' != $miniCalculatorIcon) {
?>
    buttonImage: "<?php echo $miniCalculatorIcon; ?>",
    buttonImageOnly: true,
<?php
}
elseif ('' != $miniCalculatorFA) {
?>
    buttonText: "<?php echo $miniCalculatorFA; ?>",
<?php
}
?>
  });

} // scJQCalculatorAdd

function scJQCalculatorUnformat(fValue, sField, sThousands, sFormat, sDecimals, sMonetary) {
  fValue = scJQCalculatorCurrency(fValue, sField, sMonetary);
  if ("" != sThousands) {
    if ("." == sThousands) {
      sThousands = "\\.";
    }
    sRegEx = eval("/" + sThousands + "/g");
    fValue = fValue.replace(sRegEx, "");
  }
  if ("." != sDecimals) {
    sRegEx = eval("/" + sDecimals + "/g");
    fValue = fValue.replace(sRegEx, ".");
  }
  if ("." == fValue.substr(0, 1) || "," == fValue.substr(0, 1)) {
    fValue = "0" + fValue;
  }
  return fValue;
} // scJQCalculatorUnformat

function scJQCalculatorFormat(fValue, sField, sThousands, sFormat, sDecimals, iPrecision, sMonetary) {
  fValue = scJQCalculatorCurrency(fValue.toString(), sField, sMonetary);
  if (-1 < fValue.indexOf('.')) {
    var parts = fValue.split('.'),
        pref = parts[0],
        suf = parts[1];
  }
  else {
    var pref = fValue,
        suf = '';
  }
  if ('' != sThousands) {
    if (3 == sFormat) {
      if (4 <= pref.length) {
        pref_rest = pref.substr(0, pref.length - 3);
        pref = sThousands + pref.substr(pref.length - 3);
        while (2 < pref_rest.length) {
          pref = sThousands + pref_rest.substr(pref_rest.length - 2) + pref;
          pref_rest = pref_rest.substr(0, pref_rest.length - 2);
        }
        if ('' != pref_rest) {
          pref = pref_rest + pref;
        }
      }
    }
    else if (2 == sFormat) {
      if (4 <= pref.length) {
        pref = pref.substr(0, pref.length - 3) + sThousands + pref.substr(pref.length - 3);
      }
    }
    else {
      pref_rest = pref;
      pref = '';
      while (3 < pref_rest.length) {
        pref = sThousands + pref_rest.substr(pref_rest.length - 3) + pref;
        pref_rest = pref_rest.substr(0, pref_rest.length - 3);
      }
      if ('' != pref_rest) {
        pref = pref_rest + pref;
      }
    }
  }
  if ('' != iPrecision) {
    if (suf.length > iPrecision) {
      suf = '1' + suf.substr(0, iPrecision) + '.' + suf.substr(iPrecision);
      suf = Math.round(parseFloat(suf)).toString().substr(1);
    }
    else {
      while (suf.length < iPrecision) {
        suf += '0';
      }
    }
  }
  if ('' != sDecimals && '' != suf) {
    fValue = pref + sDecimals + suf;
  }
  else {
    fValue = pref;
  }
  if ('' != sMonetary) {
    fValue = 'left' == jqCalcMonetPos[sField] ? sMonetary + ' ' + fValue : fValue + ' ' + sMonetary;
  }
  return fValue;
} // scJQCalculatorFormat

function scJQCalculatorCurrency(fValue, sField, sMonetary) {
  if ("" != sMonetary) {
    if (sMonetary + ' ' == fValue.substr(0, sMonetary.length + 1)) {
        fValue = fValue.substr(sMonetary.length + 1);
        jqCalcMonetPos[sField] = 'left';
    }
    else if (sMonetary == fValue.substr(0, sMonetary.length)) {
        fValue = fValue.substr(sMonetary.length + 1);
        jqCalcMonetPos[sField] = 'left';
    }
    else if (' ' + sMonetary == fValue.substr(fValue.length - sMonetary.length - 1)) {
        fValue = fValue.substr(0, fValue.length - sMonetary.length - 1);
        jqCalcMonetPos[sField] = 'right';
    }
    else if (sMonetary == fValue.substr(fValue.length - sMonetary.length)) {
        fValue = fValue.substr(0, fValue.length - sMonetary.length);
        jqCalcMonetPos[sField] = 'right';
    }
  }
  if ("" == fValue) {
    fValue = "0";
  }
  return fValue;
} // scJQCalculatorCurrency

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
                         $(t).html("<a href=\"javascript:nm_mostra_doc('0', '"+rs2+"', 'form_devolucion_venta_detalle')\">"+$('#id_read_on_'+field+iSeqRow).text()+"</a>");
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
} // scJQSelect2Add


function scJQElementsAdd(iLine) {
  scJQEventsAdd(iLine);
  scEventControl_init(iLine);
  scJQCalculatorAdd(iLine);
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

