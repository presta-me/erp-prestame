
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
  scEventControl_data["fecha" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["centro_costo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["sub_centro" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["articulos" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["proveedor" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["factura" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cantidad" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["vr_unit" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["vt_total" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["obs" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["usuario" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["idmov" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["tipo_mov" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["mala_calidad" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["tipo_contabilidad" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["fecha" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["fecha" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["centro_costo" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["centro_costo" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["sub_centro" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["sub_centro" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["articulos" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["articulos" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["proveedor" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["proveedor" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["factura" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["factura" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cantidad" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cantidad" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["vr_unit" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["vr_unit" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["vt_total" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["vt_total" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["obs" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["obs" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["usuario" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["usuario" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["idmov" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["idmov" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["tipo_mov" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tipo_mov" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["mala_calidad" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["mala_calidad" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["tipo_contabilidad" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tipo_contabilidad" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["articulos" + iSeqRow]["autocomp"]) {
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
  if ("centro_costo" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("sub_centro" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("factura" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("articulos" + iSeq == fieldName) {
    scEventControl_data[fieldName]["change"]   = true;
    scEventControl_data[fieldName]["original"] = $(oField).val();
    scEventControl_data[fieldName]["calculated"] = $(oField).val();
    return;
  }
  if ("cantidad" + iSeq == fieldName) {
    scEventControl_data[fieldName]["change"]   = true;
    scEventControl_data[fieldName]["original"] = $(oField).val();
    scEventControl_data[fieldName]["calculated"] = $(oField).val();
    return;
  }
  if ("centro_costo" + iSeq == fieldName) {
    scEventControl_data[fieldName]["change"]   = true;
    scEventControl_data[fieldName]["original"] = $(oField).val();
    scEventControl_data[fieldName]["calculated"] = $(oField).val();
    return;
  }
  if ("factura" + iSeq == fieldName) {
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
  $('#id_sc_field_id' + iSeqRow).bind('change', function() { sc_form_return_warehouse_id_onchange(this, iSeqRow) });
  $('#id_sc_field_fecha' + iSeqRow).bind('blur', function() { sc_form_return_warehouse_fecha_onblur(this, iSeqRow) })
                                   .bind('change', function() { sc_form_return_warehouse_fecha_onchange(this, iSeqRow) })
                                   .bind('focus', function() { sc_form_return_warehouse_fecha_onfocus(this, iSeqRow) });
  $('#id_sc_field_fecha_hora' + iSeqRow).bind('blur', function() { sc_form_return_warehouse_fecha_hora_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_form_return_warehouse_fecha_hora_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_return_warehouse_fecha_hora_onfocus(this, iSeqRow) });
  $('#id_sc_field_tipo_mov' + iSeqRow).bind('blur', function() { sc_form_return_warehouse_tipo_mov_onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_form_return_warehouse_tipo_mov_onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_return_warehouse_tipo_mov_onfocus(this, iSeqRow) });
  $('#id_sc_field_centro_costo' + iSeqRow).bind('blur', function() { sc_form_return_warehouse_centro_costo_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_form_return_warehouse_centro_costo_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_return_warehouse_centro_costo_onfocus(this, iSeqRow) });
  $('#id_sc_field_articulos' + iSeqRow).bind('blur', function() { sc_form_return_warehouse_articulos_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_form_return_warehouse_articulos_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_return_warehouse_articulos_onfocus(this, iSeqRow) });
  $('#id_sc_field_cantidad' + iSeqRow).bind('blur', function() { sc_form_return_warehouse_cantidad_onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_form_return_warehouse_cantidad_onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_return_warehouse_cantidad_onfocus(this, iSeqRow) });
  $('#id_sc_field_vr_unit' + iSeqRow).bind('blur', function() { sc_form_return_warehouse_vr_unit_onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_form_return_warehouse_vr_unit_onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_return_warehouse_vr_unit_onfocus(this, iSeqRow) });
  $('#id_sc_field_vt_total' + iSeqRow).bind('blur', function() { sc_form_return_warehouse_vt_total_onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_form_return_warehouse_vt_total_onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_return_warehouse_vt_total_onfocus(this, iSeqRow) });
  $('#id_sc_field_usuario' + iSeqRow).bind('blur', function() { sc_form_return_warehouse_usuario_onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_form_return_warehouse_usuario_onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_return_warehouse_usuario_onfocus(this, iSeqRow) });
  $('#id_sc_field_idmov' + iSeqRow).bind('blur', function() { sc_form_return_warehouse_idmov_onblur(this, iSeqRow) })
                                   .bind('change', function() { sc_form_return_warehouse_idmov_onchange(this, iSeqRow) })
                                   .bind('focus', function() { sc_form_return_warehouse_idmov_onfocus(this, iSeqRow) });
  $('#id_sc_field_proveedor' + iSeqRow).bind('blur', function() { sc_form_return_warehouse_proveedor_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_form_return_warehouse_proveedor_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_return_warehouse_proveedor_onfocus(this, iSeqRow) });
  $('#id_sc_field_factura' + iSeqRow).bind('blur', function() { sc_form_return_warehouse_factura_onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_form_return_warehouse_factura_onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_return_warehouse_factura_onfocus(this, iSeqRow) });
  $('#id_sc_field_mala_calidad' + iSeqRow).bind('blur', function() { sc_form_return_warehouse_mala_calidad_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_form_return_warehouse_mala_calidad_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_return_warehouse_mala_calidad_onfocus(this, iSeqRow) });
  $('#id_sc_field_tipo_contabilidad' + iSeqRow).bind('blur', function() { sc_form_return_warehouse_tipo_contabilidad_onblur(this, iSeqRow) })
                                               .bind('change', function() { sc_form_return_warehouse_tipo_contabilidad_onchange(this, iSeqRow) })
                                               .bind('focus', function() { sc_form_return_warehouse_tipo_contabilidad_onfocus(this, iSeqRow) });
  $('#id_sc_field_estado' + iSeqRow).bind('change', function() { sc_form_return_warehouse_estado_onchange(this, iSeqRow) });
  $('#id_sc_field_obs' + iSeqRow).bind('blur', function() { sc_form_return_warehouse_obs_onblur(this, iSeqRow) })
                                 .bind('change', function() { sc_form_return_warehouse_obs_onchange(this, iSeqRow) })
                                 .bind('focus', function() { sc_form_return_warehouse_obs_onfocus(this, iSeqRow) });
  $('#id_sc_field_estado_dev' + iSeqRow).bind('change', function() { sc_form_return_warehouse_estado_dev_onchange(this, iSeqRow) });
  $('#id_sc_field_detalle_envio' + iSeqRow).bind('change', function() { sc_form_return_warehouse_detalle_envio_onchange(this, iSeqRow) });
  $('#id_sc_field_ubicacion_centro_costo' + iSeqRow).bind('change', function() { sc_form_return_warehouse_ubicacion_centro_costo_onchange(this, iSeqRow) });
  $('#id_sc_field_id_envio_central' + iSeqRow).bind('change', function() { sc_form_return_warehouse_id_envio_central_onchange(this, iSeqRow) });
  $('#id_sc_field_cantidad_reconocida' + iSeqRow).bind('change', function() { sc_form_return_warehouse_cantidad_reconocida_onchange(this, iSeqRow) });
  $('#id_sc_field_vlr_reconocido_unitario' + iSeqRow).bind('change', function() { sc_form_return_warehouse_vlr_reconocido_unitario_onchange(this, iSeqRow) });
  $('#id_sc_field_vlr_total_reconocido' + iSeqRow).bind('change', function() { sc_form_return_warehouse_vlr_total_reconocido_onchange(this, iSeqRow) });
  $('#id_sc_field_cantidad_rechazada' + iSeqRow).bind('change', function() { sc_form_return_warehouse_cantidad_rechazada_onchange(this, iSeqRow) });
  $('#id_sc_field_cantidad_perdida' + iSeqRow).bind('change', function() { sc_form_return_warehouse_cantidad_perdida_onchange(this, iSeqRow) });
  $('#id_sc_field_sub_centro' + iSeqRow).bind('blur', function() { sc_form_return_warehouse_sub_centro_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_form_return_warehouse_sub_centro_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_return_warehouse_sub_centro_onfocus(this, iSeqRow) });
} // scJQEventsAdd

function sc_form_return_warehouse_id_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_return_warehouse_fecha_onblur(oThis, iSeqRow) {
  do_ajax_form_return_warehouse_validate_fecha();
  scCssBlur(oThis);
}

function sc_form_return_warehouse_fecha_hora_onblur(oThis, iSeqRow) {
  do_ajax_form_return_warehouse_validate_fecha();
  scCssBlur(oThis);
}

function sc_form_return_warehouse_fecha_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_return_warehouse_fecha_hora_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_return_warehouse_fecha_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_return_warehouse_fecha_hora_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_return_warehouse_tipo_mov_onblur(oThis, iSeqRow) {
  do_ajax_form_return_warehouse_validate_tipo_mov();
  scCssBlur(oThis);
}

function sc_form_return_warehouse_tipo_mov_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_return_warehouse_tipo_mov_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_return_warehouse_centro_costo_onblur(oThis, iSeqRow) {
  do_ajax_form_return_warehouse_validate_centro_costo();
  scCssBlur(oThis);
}

function sc_form_return_warehouse_centro_costo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_form_return_warehouse_event_centro_costo_onchange();
}

function sc_form_return_warehouse_centro_costo_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_return_warehouse_articulos_onblur(oThis, iSeqRow) {
  do_ajax_form_return_warehouse_validate_articulos();
  scCssBlur(oThis);
}

function sc_form_return_warehouse_articulos_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_form_return_warehouse_event_articulos_onchange();
}

function sc_form_return_warehouse_articulos_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_form_return_warehouse_cantidad_onblur(oThis, iSeqRow) {
  do_ajax_form_return_warehouse_validate_cantidad();
  scCssBlur(oThis);
}

function sc_form_return_warehouse_cantidad_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_form_return_warehouse_event_cantidad_onchange();
}

function sc_form_return_warehouse_cantidad_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_return_warehouse_vr_unit_onblur(oThis, iSeqRow) {
  do_ajax_form_return_warehouse_validate_vr_unit();
  scCssBlur(oThis);
}

function sc_form_return_warehouse_vr_unit_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_return_warehouse_vr_unit_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_return_warehouse_vt_total_onblur(oThis, iSeqRow) {
  do_ajax_form_return_warehouse_validate_vt_total();
  scCssBlur(oThis);
}

function sc_form_return_warehouse_vt_total_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_return_warehouse_vt_total_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_return_warehouse_usuario_onblur(oThis, iSeqRow) {
  do_ajax_form_return_warehouse_validate_usuario();
  scCssBlur(oThis);
}

function sc_form_return_warehouse_usuario_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_return_warehouse_usuario_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_return_warehouse_idmov_onblur(oThis, iSeqRow) {
  do_ajax_form_return_warehouse_validate_idmov();
  scCssBlur(oThis);
}

function sc_form_return_warehouse_idmov_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_return_warehouse_idmov_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_return_warehouse_proveedor_onblur(oThis, iSeqRow) {
  do_ajax_form_return_warehouse_validate_proveedor();
  scCssBlur(oThis);
}

function sc_form_return_warehouse_proveedor_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_form_return_warehouse_refresh_proveedor();
}

function sc_form_return_warehouse_proveedor_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_form_return_warehouse_factura_onblur(oThis, iSeqRow) {
  do_ajax_form_return_warehouse_validate_factura();
  scCssBlur(oThis);
}

function sc_form_return_warehouse_factura_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_form_return_warehouse_event_factura_onchange();
}

function sc_form_return_warehouse_factura_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_return_warehouse_mala_calidad_onblur(oThis, iSeqRow) {
  do_ajax_form_return_warehouse_validate_mala_calidad();
  scCssBlur(oThis);
}

function sc_form_return_warehouse_mala_calidad_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_return_warehouse_mala_calidad_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_return_warehouse_tipo_contabilidad_onblur(oThis, iSeqRow) {
  do_ajax_form_return_warehouse_validate_tipo_contabilidad();
  scCssBlur(oThis);
}

function sc_form_return_warehouse_tipo_contabilidad_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_return_warehouse_tipo_contabilidad_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_return_warehouse_estado_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_return_warehouse_obs_onblur(oThis, iSeqRow) {
  do_ajax_form_return_warehouse_validate_obs();
  scCssBlur(oThis);
}

function sc_form_return_warehouse_obs_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_return_warehouse_obs_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_return_warehouse_estado_dev_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_return_warehouse_detalle_envio_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_return_warehouse_ubicacion_centro_costo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_return_warehouse_id_envio_central_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_return_warehouse_cantidad_reconocida_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_return_warehouse_vlr_reconocido_unitario_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_return_warehouse_vlr_total_reconocido_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_return_warehouse_cantidad_rechazada_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_return_warehouse_cantidad_perdida_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_return_warehouse_sub_centro_onblur(oThis, iSeqRow) {
  do_ajax_form_return_warehouse_validate_sub_centro();
  scCssBlur(oThis);
}

function sc_form_return_warehouse_sub_centro_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_return_warehouse_sub_centro_onfocus(oThis, iSeqRow) {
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
}

function displayChange_block_0(status) {
	displayChange_field("fecha", "", status);
}

function displayChange_block_1(status) {
	displayChange_field("centro_costo", "", status);
	displayChange_field("sub_centro", "", status);
	displayChange_field("articulos", "", status);
	displayChange_field("proveedor", "", status);
	displayChange_field("factura", "", status);
	displayChange_field("cantidad", "", status);
}

function displayChange_block_2(status) {
	displayChange_field("vr_unit", "", status);
	displayChange_field("vt_total", "", status);
}

function displayChange_block_3(status) {
	displayChange_field("obs", "", status);
	displayChange_field("usuario", "", status);
	displayChange_field("idmov", "", status);
	displayChange_field("tipo_mov", "", status);
	displayChange_field("mala_calidad", "", status);
	displayChange_field("tipo_contabilidad", "", status);
}

function displayChange_row(row, status) {
	displayChange_field_fecha(row, status);
	displayChange_field_centro_costo(row, status);
	displayChange_field_sub_centro(row, status);
	displayChange_field_articulos(row, status);
	displayChange_field_proveedor(row, status);
	displayChange_field_factura(row, status);
	displayChange_field_cantidad(row, status);
	displayChange_field_vr_unit(row, status);
	displayChange_field_vt_total(row, status);
	displayChange_field_obs(row, status);
	displayChange_field_usuario(row, status);
	displayChange_field_idmov(row, status);
	displayChange_field_tipo_mov(row, status);
	displayChange_field_mala_calidad(row, status);
	displayChange_field_tipo_contabilidad(row, status);
}

function displayChange_field(field, row, status) {
	if ("fecha" == field) {
		displayChange_field_fecha(row, status);
	}
	if ("centro_costo" == field) {
		displayChange_field_centro_costo(row, status);
	}
	if ("sub_centro" == field) {
		displayChange_field_sub_centro(row, status);
	}
	if ("articulos" == field) {
		displayChange_field_articulos(row, status);
	}
	if ("proveedor" == field) {
		displayChange_field_proveedor(row, status);
	}
	if ("factura" == field) {
		displayChange_field_factura(row, status);
	}
	if ("cantidad" == field) {
		displayChange_field_cantidad(row, status);
	}
	if ("vr_unit" == field) {
		displayChange_field_vr_unit(row, status);
	}
	if ("vt_total" == field) {
		displayChange_field_vt_total(row, status);
	}
	if ("obs" == field) {
		displayChange_field_obs(row, status);
	}
	if ("usuario" == field) {
		displayChange_field_usuario(row, status);
	}
	if ("idmov" == field) {
		displayChange_field_idmov(row, status);
	}
	if ("tipo_mov" == field) {
		displayChange_field_tipo_mov(row, status);
	}
	if ("mala_calidad" == field) {
		displayChange_field_mala_calidad(row, status);
	}
	if ("tipo_contabilidad" == field) {
		displayChange_field_tipo_contabilidad(row, status);
	}
}

function displayChange_field_fecha(row, status) {
}

function displayChange_field_centro_costo(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_centro_costo__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_centro_costo" + row).select2("destroy");
		}
		scJQSelect2Add(row, "centro_costo");
	}
}

function displayChange_field_sub_centro(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_sub_centro__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_sub_centro" + row).select2("destroy");
		}
		scJQSelect2Add(row, "sub_centro");
	}
}

function displayChange_field_articulos(row, status) {
}

function displayChange_field_proveedor(row, status) {
}

function displayChange_field_factura(row, status) {
}

function displayChange_field_cantidad(row, status) {
}

function displayChange_field_vr_unit(row, status) {
}

function displayChange_field_vt_total(row, status) {
}

function displayChange_field_obs(row, status) {
}

function displayChange_field_usuario(row, status) {
}

function displayChange_field_idmov(row, status) {
}

function displayChange_field_tipo_mov(row, status) {
}

function displayChange_field_mala_calidad(row, status) {
}

function displayChange_field_tipo_contabilidad(row, status) {
}

function scRecreateSelect2() {
	displayChange_field_centro_costo("all", "on");
	displayChange_field_sub_centro("all", "on");
}
function scResetPagesDisplay() {
	$(".sc-form-page").show();
}

function scHidePage(pageNo) {
	$("#id_form_return_warehouse_form" + pageNo).hide();
}

function scCheckNoPageSelected() {
	if (!$(".sc-form-page").filter(".scTabActive").filter(":visible").length) {
		var inactiveTabs = $(".sc-form-page").filter(".scTabInactive").filter(":visible");
		if (inactiveTabs.length) {
			var tabNo = $(inactiveTabs[0]).attr("id").substr(29);
		}
	}
}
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
                         $(t).html("<a href=\"javascript:nm_mostra_doc('0', '"+rs2+"', 'form_return_warehouse')\">"+$('#id_read_on_'+field+iSeqRow).text()+"</a>");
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
  if (null == specificField || "centro_costo" == specificField) {
    scJQSelect2Add_centro_costo(seqRow);
  }
  if (null == specificField || "sub_centro" == specificField) {
    scJQSelect2Add_sub_centro(seqRow);
  }
} // scJQSelect2Add

function scJQSelect2Add_centro_costo(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_centro_costo_obj" : "#id_sc_field_centro_costo" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_centro_costo_obj',
      dropdownCssClass: 'css_centro_costo_obj',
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

function scJQSelect2Add_sub_centro(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_sub_centro_obj" : "#id_sc_field_sub_centro" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_sub_centro_obj',
      dropdownCssClass: 'css_sub_centro_obj',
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
  scJQUploadAdd(iLine);
  scJQSelect2Add(iLine);
  setTimeout(function () { if ('function' == typeof displayChange_field_centro_costo) { displayChange_field_centro_costo(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_sub_centro) { displayChange_field_sub_centro(iLine, "on"); } }, 150);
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

