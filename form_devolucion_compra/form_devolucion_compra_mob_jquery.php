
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
  scEventControl_data["mov_dinamico" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["proveedor" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["documento_causacion" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["subcentro" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["observacion" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["tipocuenta" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["mov_inventario" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["prefijo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["causacion" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["id_nota" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cantitems" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["subtotal" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["iva" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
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
  if (scEventControl_data["mov_dinamico" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["mov_dinamico" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["proveedor" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["proveedor" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["documento_causacion" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["documento_causacion" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["subcentro" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["subcentro" + iSeqRow]["change"]) {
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
  if (scEventControl_data["causacion" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["causacion" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["id_nota" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["id_nota" + iSeqRow]["change"]) {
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
  if (scEventControl_data["iva" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["iva" + iSeqRow]["change"]) {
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
  if (scEventControl_data["proveedor" + iSeqRow]["autocomp"]) {
    return true;
  }
  return false;
} // scEventControl_active

function scEventControl_onFocus(oField, iSeq) {
  var fieldId, fieldName;
  fieldId = $(oField).attr("id");
  fieldName = fieldId.substr(12);
  scEventControl_data[fieldName]["blur"] = true;
  if ("mov_dinamico" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("subcentro" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("tipocuenta" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("tipo_devolucion_compra" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("documento_causacion" + iSeq == fieldName) {
    scEventControl_data[fieldName]["change"]   = true;
    scEventControl_data[fieldName]["original"] = $(oField).val();
    scEventControl_data[fieldName]["calculated"] = $(oField).val();
    return;
  }
  if ("proveedor" + iSeq == fieldName) {
    scEventControl_data[fieldName]["change"]   = true;
    scEventControl_data[fieldName]["original"] = $(oField).val();
    scEventControl_data[fieldName]["calculated"] = $(oField).val();
    return;
  }
  if ("retefuente" + iSeq == fieldName) {
    scEventControl_data[fieldName]["change"]   = true;
    scEventControl_data[fieldName]["original"] = $(oField).val();
    scEventControl_data[fieldName]["calculated"] = $(oField).val();
    return;
  }
  if ("reteica" + iSeq == fieldName) {
    scEventControl_data[fieldName]["change"]   = true;
    scEventControl_data[fieldName]["original"] = $(oField).val();
    scEventControl_data[fieldName]["calculated"] = $(oField).val();
    return;
  }
  if ("reteiva" + iSeq == fieldName) {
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
  $('#id_sc_field_proveedor' + iSeqRow).bind('blur', function() { sc_form_devolucion_compra_proveedor_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_form_devolucion_compra_proveedor_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_devolucion_compra_proveedor_onfocus(this, iSeqRow) });
  $('#id_sc_field_usuario' + iSeqRow).bind('blur', function() { sc_form_devolucion_compra_usuario_onblur(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_devolucion_compra_usuario_onfocus(this, iSeqRow) });
  $('#id_sc_field_centro_costo' + iSeqRow).bind('blur', function() { sc_form_devolucion_compra_centro_costo_onblur(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_devolucion_compra_centro_costo_onfocus(this, iSeqRow) });
  $('#id_sc_field_fecha' + iSeqRow).bind('blur', function() { sc_form_devolucion_compra_fecha_onblur(this, iSeqRow) })
                                   .bind('focus', function() { sc_form_devolucion_compra_fecha_onfocus(this, iSeqRow) });
  $('#id_sc_field_fecha_hora' + iSeqRow).bind('blur', function() { sc_form_devolucion_compra_fecha_onblur(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_devolucion_compra_fecha_onfocus(this, iSeqRow) });
  $('#id_sc_field_valor' + iSeqRow).bind('blur', function() { sc_form_devolucion_compra_valor_onblur(this, iSeqRow) })
                                   .bind('focus', function() { sc_form_devolucion_compra_valor_onfocus(this, iSeqRow) });
  $('#id_sc_field_iva' + iSeqRow).bind('blur', function() { sc_form_devolucion_compra_iva_onblur(this, iSeqRow) })
                                 .bind('focus', function() { sc_form_devolucion_compra_iva_onfocus(this, iSeqRow) });
  $('#id_sc_field_subtotal' + iSeqRow).bind('blur', function() { sc_form_devolucion_compra_subtotal_onblur(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_devolucion_compra_subtotal_onfocus(this, iSeqRow) });
  $('#id_sc_field_reteiva' + iSeqRow).bind('blur', function() { sc_form_devolucion_compra_reteiva_onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_form_devolucion_compra_reteiva_onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_devolucion_compra_reteiva_onfocus(this, iSeqRow) });
  $('#id_sc_field_reteica' + iSeqRow).bind('blur', function() { sc_form_devolucion_compra_reteica_onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_form_devolucion_compra_reteica_onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_devolucion_compra_reteica_onfocus(this, iSeqRow) });
  $('#id_sc_field_retefuente' + iSeqRow).bind('blur', function() { sc_form_devolucion_compra_retefuente_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_form_devolucion_compra_retefuente_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_devolucion_compra_retefuente_onfocus(this, iSeqRow) });
  $('#id_sc_field_v_letras' + iSeqRow).bind('blur', function() { sc_form_devolucion_compra_v_letras_onblur(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_devolucion_compra_v_letras_onfocus(this, iSeqRow) });
  $('#id_sc_field_causacion' + iSeqRow).bind('blur', function() { sc_form_devolucion_compra_causacion_onblur(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_devolucion_compra_causacion_onfocus(this, iSeqRow) });
  $('#id_sc_field_cantitems' + iSeqRow).bind('blur', function() { sc_form_devolucion_compra_cantitems_onblur(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_devolucion_compra_cantitems_onfocus(this, iSeqRow) });
  $('#id_sc_field_observacion' + iSeqRow).bind('blur', function() { sc_form_devolucion_compra_observacion_onblur(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_devolucion_compra_observacion_onfocus(this, iSeqRow) });
  $('#id_sc_field_tipocuenta' + iSeqRow).bind('blur', function() { sc_form_devolucion_compra_tipocuenta_onblur(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_devolucion_compra_tipocuenta_onfocus(this, iSeqRow) });
  $('#id_sc_field_estado' + iSeqRow).bind('blur', function() { sc_form_devolucion_compra_estado_onblur(this, iSeqRow) })
                                    .bind('focus', function() { sc_form_devolucion_compra_estado_onfocus(this, iSeqRow) });
  $('#id_sc_field_consecutivo' + iSeqRow).bind('blur', function() { sc_form_devolucion_compra_consecutivo_onblur(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_devolucion_compra_consecutivo_onfocus(this, iSeqRow) });
  $('#id_sc_field_documento_causacion' + iSeqRow).bind('blur', function() { sc_form_devolucion_compra_documento_causacion_onblur(this, iSeqRow) })
                                                 .bind('change', function() { sc_form_devolucion_compra_documento_causacion_onchange(this, iSeqRow) })
                                                 .bind('focus', function() { sc_form_devolucion_compra_documento_causacion_onfocus(this, iSeqRow) });
  $('#id_sc_field_subcentro' + iSeqRow).bind('blur', function() { sc_form_devolucion_compra_subcentro_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_form_devolucion_compra_subcentro_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_devolucion_compra_subcentro_onfocus(this, iSeqRow) });
  $('#id_sc_field_mov_dinamico' + iSeqRow).bind('blur', function() { sc_form_devolucion_compra_mov_dinamico_onblur(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_devolucion_compra_mov_dinamico_onfocus(this, iSeqRow) });
  $('#id_sc_field_prefijo' + iSeqRow).bind('blur', function() { sc_form_devolucion_compra_prefijo_onblur(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_devolucion_compra_prefijo_onfocus(this, iSeqRow) });
  $('#id_sc_field_mov_inventario' + iSeqRow).bind('blur', function() { sc_form_devolucion_compra_mov_inventario_onblur(this, iSeqRow) })
                                            .bind('focus', function() { sc_form_devolucion_compra_mov_inventario_onfocus(this, iSeqRow) });
  $('#id_sc_field_id_nota' + iSeqRow).bind('blur', function() { sc_form_devolucion_compra_id_nota_onblur(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_devolucion_compra_id_nota_onfocus(this, iSeqRow) });
  $('#id_sc_field_detalle_producto' + iSeqRow).bind('blur', function() { sc_form_devolucion_compra_detalle_producto_onblur(this, iSeqRow) })
                                              .bind('focus', function() { sc_form_devolucion_compra_detalle_producto_onfocus(this, iSeqRow) });
} // scJQEventsAdd

function sc_form_devolucion_compra_proveedor_onblur(oThis, iSeqRow) {
  do_ajax_form_devolucion_compra_mob_validate_proveedor();
  scCssBlur(oThis);
}

function sc_form_devolucion_compra_proveedor_onchange(oThis, iSeqRow) {
  do_ajax_form_devolucion_compra_mob_event_proveedor_onchange();
}

function sc_form_devolucion_compra_proveedor_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_form_devolucion_compra_usuario_onblur(oThis, iSeqRow) {
  do_ajax_form_devolucion_compra_mob_validate_usuario();
  scCssBlur(oThis);
}

function sc_form_devolucion_compra_usuario_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_devolucion_compra_centro_costo_onblur(oThis, iSeqRow) {
  do_ajax_form_devolucion_compra_mob_validate_centro_costo();
  scCssBlur(oThis);
}

function sc_form_devolucion_compra_centro_costo_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_devolucion_compra_fecha_onblur(oThis, iSeqRow) {
  do_ajax_form_devolucion_compra_mob_validate_fecha();
  scCssBlur(oThis);
}

function sc_form_devolucion_compra_fecha_onblur(oThis, iSeqRow) {
  do_ajax_form_devolucion_compra_mob_validate_fecha();
  scCssBlur(oThis);
}

function sc_form_devolucion_compra_fecha_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_devolucion_compra_fecha_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_devolucion_compra_valor_onblur(oThis, iSeqRow) {
  do_ajax_form_devolucion_compra_mob_validate_valor();
  scCssBlur(oThis);
}

function sc_form_devolucion_compra_valor_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_devolucion_compra_iva_onblur(oThis, iSeqRow) {
  do_ajax_form_devolucion_compra_mob_validate_iva();
  scCssBlur(oThis);
}

function sc_form_devolucion_compra_iva_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_devolucion_compra_subtotal_onblur(oThis, iSeqRow) {
  do_ajax_form_devolucion_compra_mob_validate_subtotal();
  scCssBlur(oThis);
}

function sc_form_devolucion_compra_subtotal_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_devolucion_compra_reteiva_onblur(oThis, iSeqRow) {
  do_ajax_form_devolucion_compra_mob_validate_reteiva();
  scCssBlur(oThis);
}

function sc_form_devolucion_compra_reteiva_onchange(oThis, iSeqRow) {
  do_ajax_form_devolucion_compra_mob_event_reteiva_onchange();
}

function sc_form_devolucion_compra_reteiva_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_devolucion_compra_reteica_onblur(oThis, iSeqRow) {
  do_ajax_form_devolucion_compra_mob_validate_reteica();
  scCssBlur(oThis);
}

function sc_form_devolucion_compra_reteica_onchange(oThis, iSeqRow) {
  do_ajax_form_devolucion_compra_mob_event_reteica_onchange();
}

function sc_form_devolucion_compra_reteica_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_devolucion_compra_retefuente_onblur(oThis, iSeqRow) {
  do_ajax_form_devolucion_compra_mob_validate_retefuente();
  scCssBlur(oThis);
}

function sc_form_devolucion_compra_retefuente_onchange(oThis, iSeqRow) {
  do_ajax_form_devolucion_compra_mob_event_retefuente_onchange();
}

function sc_form_devolucion_compra_retefuente_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_devolucion_compra_v_letras_onblur(oThis, iSeqRow) {
  do_ajax_form_devolucion_compra_mob_validate_v_letras();
  scCssBlur(oThis);
}

function sc_form_devolucion_compra_v_letras_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_devolucion_compra_causacion_onblur(oThis, iSeqRow) {
  do_ajax_form_devolucion_compra_mob_validate_causacion();
  scCssBlur(oThis);
}

function sc_form_devolucion_compra_causacion_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_devolucion_compra_cantitems_onblur(oThis, iSeqRow) {
  do_ajax_form_devolucion_compra_mob_validate_cantitems();
  scCssBlur(oThis);
}

function sc_form_devolucion_compra_cantitems_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_devolucion_compra_observacion_onblur(oThis, iSeqRow) {
  do_ajax_form_devolucion_compra_mob_validate_observacion();
  scCssBlur(oThis);
}

function sc_form_devolucion_compra_observacion_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_devolucion_compra_tipocuenta_onblur(oThis, iSeqRow) {
  do_ajax_form_devolucion_compra_mob_validate_tipocuenta();
  scCssBlur(oThis);
}

function sc_form_devolucion_compra_tipocuenta_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_devolucion_compra_estado_onblur(oThis, iSeqRow) {
  do_ajax_form_devolucion_compra_mob_validate_estado();
  scCssBlur(oThis);
}

function sc_form_devolucion_compra_estado_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_devolucion_compra_consecutivo_onblur(oThis, iSeqRow) {
  do_ajax_form_devolucion_compra_mob_validate_consecutivo();
  scCssBlur(oThis);
}

function sc_form_devolucion_compra_consecutivo_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_devolucion_compra_documento_causacion_onblur(oThis, iSeqRow) {
  do_ajax_form_devolucion_compra_mob_validate_documento_causacion();
  scCssBlur(oThis);
}

function sc_form_devolucion_compra_documento_causacion_onchange(oThis, iSeqRow) {
  do_ajax_form_devolucion_compra_mob_event_documento_causacion_onchange();
}

function sc_form_devolucion_compra_documento_causacion_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_devolucion_compra_subcentro_onblur(oThis, iSeqRow) {
  do_ajax_form_devolucion_compra_mob_validate_subcentro();
  scCssBlur(oThis);
}

function sc_form_devolucion_compra_subcentro_onchange(oThis, iSeqRow) {
  do_ajax_form_devolucion_compra_mob_event_subcentro_onchange();
}

function sc_form_devolucion_compra_subcentro_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_devolucion_compra_mov_dinamico_onblur(oThis, iSeqRow) {
  do_ajax_form_devolucion_compra_mob_validate_mov_dinamico();
  scCssBlur(oThis);
}

function sc_form_devolucion_compra_mov_dinamico_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_devolucion_compra_prefijo_onblur(oThis, iSeqRow) {
  do_ajax_form_devolucion_compra_mob_validate_prefijo();
  scCssBlur(oThis);
}

function sc_form_devolucion_compra_prefijo_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_devolucion_compra_mov_inventario_onblur(oThis, iSeqRow) {
  do_ajax_form_devolucion_compra_mob_validate_mov_inventario();
  scCssBlur(oThis);
}

function sc_form_devolucion_compra_mov_inventario_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_devolucion_compra_id_nota_onblur(oThis, iSeqRow) {
  do_ajax_form_devolucion_compra_mob_validate_id_nota();
  scCssBlur(oThis);
}

function sc_form_devolucion_compra_id_nota_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_devolucion_compra_detalle_producto_onblur(oThis, iSeqRow) {
  do_ajax_form_devolucion_compra_mob_validate_detalle_producto();
  scCssBlur(oThis);
}

function sc_form_devolucion_compra_detalle_producto_onfocus(oThis, iSeqRow) {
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
	displayChange_field("mov_dinamico", "", status);
	displayChange_field("proveedor", "", status);
	displayChange_field("documento_causacion", "", status);
	displayChange_field("subcentro", "", status);
}

function displayChange_block_1(status) {
	displayChange_field("observacion", "", status);
	displayChange_field("tipocuenta", "", status);
	displayChange_field("mov_inventario", "", status);
	displayChange_field("prefijo", "", status);
	displayChange_field("causacion", "", status);
	displayChange_field("id_nota", "", status);
}

function displayChange_block_2(status) {
	displayChange_field("cantitems", "", status);
	displayChange_field("subtotal", "", status);
	displayChange_field("iva", "", status);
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
	displayChange_field_mov_dinamico(row, status);
	displayChange_field_proveedor(row, status);
	displayChange_field_documento_causacion(row, status);
	displayChange_field_subcentro(row, status);
	displayChange_field_observacion(row, status);
	displayChange_field_tipocuenta(row, status);
	displayChange_field_mov_inventario(row, status);
	displayChange_field_prefijo(row, status);
	displayChange_field_causacion(row, status);
	displayChange_field_id_nota(row, status);
	displayChange_field_cantitems(row, status);
	displayChange_field_subtotal(row, status);
	displayChange_field_iva(row, status);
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
	if ("mov_dinamico" == field) {
		displayChange_field_mov_dinamico(row, status);
	}
	if ("proveedor" == field) {
		displayChange_field_proveedor(row, status);
	}
	if ("documento_causacion" == field) {
		displayChange_field_documento_causacion(row, status);
	}
	if ("subcentro" == field) {
		displayChange_field_subcentro(row, status);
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
	if ("causacion" == field) {
		displayChange_field_causacion(row, status);
	}
	if ("id_nota" == field) {
		displayChange_field_id_nota(row, status);
	}
	if ("cantitems" == field) {
		displayChange_field_cantitems(row, status);
	}
	if ("subtotal" == field) {
		displayChange_field_subtotal(row, status);
	}
	if ("iva" == field) {
		displayChange_field_iva(row, status);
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

function displayChange_field_mov_dinamico(row, status) {
}

function displayChange_field_proveedor(row, status) {
}

function displayChange_field_documento_causacion(row, status) {
}

function displayChange_field_subcentro(row, status) {
}

function displayChange_field_observacion(row, status) {
}

function displayChange_field_tipocuenta(row, status) {
}

function displayChange_field_mov_inventario(row, status) {
}

function displayChange_field_prefijo(row, status) {
}

function displayChange_field_causacion(row, status) {
}

function displayChange_field_id_nota(row, status) {
}

function displayChange_field_cantitems(row, status) {
}

function displayChange_field_subtotal(row, status) {
}

function displayChange_field_iva(row, status) {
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
	if ("on" == status && typeof $("#nmsc_iframe_liga_form_devolucion_compra_detalle_mob")[0].contentWindow.scRecreateSelect2 === "function") {
		$("#nmsc_iframe_liga_form_devolucion_compra_detalle_mob")[0].contentWindow.scRecreateSelect2();
	}
}

function scRecreateSelect2() {
}
function scResetPagesDisplay() {
	$(".sc-form-page").show();
}

function scHidePage(pageNo) {
	$("#id_form_devolucion_compra_mob_form" + pageNo).hide();
}

function scCheckNoPageSelected() {
	if (!$(".sc-form-page").filter(".scTabActive").filter(":visible").length) {
		var inactiveTabs = $(".sc-form-page").filter(".scTabInactive").filter(":visible");
		if (inactiveTabs.length) {
			var tabNo = $(inactiveTabs[0]).attr("id").substr(34);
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
      do_ajax_form_devolucion_compra_mob_validate_fecha(iSeqRow);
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

function scJQSelect2Add(seqRow, specificField) {
} // scJQSelect2Add


function scJQElementsAdd(iLine) {
  scJQEventsAdd(iLine);
  scEventControl_init(iLine);
  scJQCalendarAdd(iLine);
  scJQUploadAdd(iLine);
  scJQSelect2Add(iLine);
} // scJQElementsAdd

