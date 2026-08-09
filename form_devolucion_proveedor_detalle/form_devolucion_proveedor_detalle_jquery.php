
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

  if (false == scSetFocusOnField($oField) && $("#id_ac_" + sField).length > 0) {
    if (false == scSetFocusOnField($("#id_ac_" + sField))) {
      setTimeout(function() { scSetFocusOnField($("#id_ac_" + sField)); }, 500);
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
  scEventControl_data["id_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["fecha_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["centro_costo_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["articulos_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["cantidad_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["vr_unit_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["vt_total_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["usuario_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["proveedor_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["factura_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["mala_calidad_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["obs_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["detalle_envio_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["ubicacion_centro_costo_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["cantidad_reconocida_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["id_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["id_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["fecha_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["fecha_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["centro_costo_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["centro_costo_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["articulos_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["articulos_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cantidad_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cantidad_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["vr_unit_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["vr_unit_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["vt_total_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["vt_total_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["usuario_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["usuario_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["proveedor_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["proveedor_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["factura_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["factura_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["mala_calidad_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["mala_calidad_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["obs_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["obs_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["detalle_envio_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["detalle_envio_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["ubicacion_centro_costo_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["ubicacion_centro_costo_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cantidad_reconocida_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cantidad_reconocida_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["centro_costo_" + iSeqRow]["autocomp"]) {
    return true;
  }
  if (scEventControl_data["articulos_" + iSeqRow]["autocomp"]) {
    return true;
  }
  if (scEventControl_data["proveedor_" + iSeqRow]["autocomp"]) {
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
  scEventControl_data[fieldName]["change"] = false;
} // scEventControl_onFocus

function scEventControl_onBlur(sFieldName) {
  scEventControl_data[sFieldName]["blur"] = false;
  if (scEventControl_data[sFieldName]["change"]) {
        if (scEventControl_data[sFieldName]["original"] == $("#id_sc_field_" + sFieldName).val()) {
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
  $('#id_sc_field_id_' + iSeqRow).bind('blur', function() { sc_form_devolucion_proveedor_detalle_id__onblur(this, iSeqRow) })
                                 .bind('change', function() { sc_form_devolucion_proveedor_detalle_id__onchange(this, iSeqRow) })
                                 .bind('focus', function() { sc_form_devolucion_proveedor_detalle_id__onfocus(this, iSeqRow) });
  $('#id_sc_field_fecha_' + iSeqRow).bind('blur', function() { sc_form_devolucion_proveedor_detalle_fecha__onblur(this, iSeqRow) })
                                    .bind('change', function() { sc_form_devolucion_proveedor_detalle_fecha__onchange(this, iSeqRow) })
                                    .bind('focus', function() { sc_form_devolucion_proveedor_detalle_fecha__onfocus(this, iSeqRow) });
  $('#id_sc_field_fecha__hora' + iSeqRow).bind('blur', function() { sc_form_devolucion_proveedor_detalle_fecha__hora_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_form_devolucion_proveedor_detalle_fecha__hora_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_devolucion_proveedor_detalle_fecha__hora_onfocus(this, iSeqRow) });
  $('#id_sc_field_centro_costo_' + iSeqRow).bind('blur', function() { sc_form_devolucion_proveedor_detalle_centro_costo__onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_form_devolucion_proveedor_detalle_centro_costo__onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_form_devolucion_proveedor_detalle_centro_costo__onfocus(this, iSeqRow) });
  $('#id_sc_field_articulos_' + iSeqRow).bind('blur', function() { sc_form_devolucion_proveedor_detalle_articulos__onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_form_devolucion_proveedor_detalle_articulos__onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_devolucion_proveedor_detalle_articulos__onfocus(this, iSeqRow) });
  $('#id_sc_field_cantidad_' + iSeqRow).bind('blur', function() { sc_form_devolucion_proveedor_detalle_cantidad__onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_form_devolucion_proveedor_detalle_cantidad__onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_devolucion_proveedor_detalle_cantidad__onfocus(this, iSeqRow) });
  $('#id_sc_field_vr_unit_' + iSeqRow).bind('blur', function() { sc_form_devolucion_proveedor_detalle_vr_unit__onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_form_devolucion_proveedor_detalle_vr_unit__onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_devolucion_proveedor_detalle_vr_unit__onfocus(this, iSeqRow) });
  $('#id_sc_field_vt_total_' + iSeqRow).bind('blur', function() { sc_form_devolucion_proveedor_detalle_vt_total__onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_form_devolucion_proveedor_detalle_vt_total__onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_devolucion_proveedor_detalle_vt_total__onfocus(this, iSeqRow) });
  $('#id_sc_field_usuario_' + iSeqRow).bind('blur', function() { sc_form_devolucion_proveedor_detalle_usuario__onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_form_devolucion_proveedor_detalle_usuario__onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_devolucion_proveedor_detalle_usuario__onfocus(this, iSeqRow) });
  $('#id_sc_field_proveedor_' + iSeqRow).bind('blur', function() { sc_form_devolucion_proveedor_detalle_proveedor__onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_form_devolucion_proveedor_detalle_proveedor__onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_devolucion_proveedor_detalle_proveedor__onfocus(this, iSeqRow) });
  $('#id_sc_field_factura_' + iSeqRow).bind('blur', function() { sc_form_devolucion_proveedor_detalle_factura__onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_form_devolucion_proveedor_detalle_factura__onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_devolucion_proveedor_detalle_factura__onfocus(this, iSeqRow) });
  $('#id_sc_field_mala_calidad_' + iSeqRow).bind('blur', function() { sc_form_devolucion_proveedor_detalle_mala_calidad__onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_form_devolucion_proveedor_detalle_mala_calidad__onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_form_devolucion_proveedor_detalle_mala_calidad__onfocus(this, iSeqRow) });
  $('#id_sc_field_obs_' + iSeqRow).bind('blur', function() { sc_form_devolucion_proveedor_detalle_obs__onblur(this, iSeqRow) })
                                  .bind('change', function() { sc_form_devolucion_proveedor_detalle_obs__onchange(this, iSeqRow) })
                                  .bind('focus', function() { sc_form_devolucion_proveedor_detalle_obs__onfocus(this, iSeqRow) });
  $('#id_sc_field_detalle_envio_' + iSeqRow).bind('blur', function() { sc_form_devolucion_proveedor_detalle_detalle_envio__onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_form_devolucion_proveedor_detalle_detalle_envio__onchange(this, iSeqRow) })
                                            .bind('focus', function() { sc_form_devolucion_proveedor_detalle_detalle_envio__onfocus(this, iSeqRow) });
  $('#id_sc_field_ubicacion_centro_costo_' + iSeqRow).bind('blur', function() { sc_form_devolucion_proveedor_detalle_ubicacion_centro_costo__onblur(this, iSeqRow) })
                                                     .bind('change', function() { sc_form_devolucion_proveedor_detalle_ubicacion_centro_costo__onchange(this, iSeqRow) })
                                                     .bind('focus', function() { sc_form_devolucion_proveedor_detalle_ubicacion_centro_costo__onfocus(this, iSeqRow) });
  $('#id_sc_field_cantidad_reconocida_' + iSeqRow).bind('blur', function() { sc_form_devolucion_proveedor_detalle_cantidad_reconocida__onblur(this, iSeqRow) })
                                                  .bind('change', function() { sc_form_devolucion_proveedor_detalle_cantidad_reconocida__onchange(this, iSeqRow) })
                                                  .bind('focus', function() { sc_form_devolucion_proveedor_detalle_cantidad_reconocida__onfocus(this, iSeqRow) });
} // scJQEventsAdd

function sc_form_devolucion_proveedor_detalle_id__onblur(oThis, iSeqRow) {
  do_ajax_form_devolucion_proveedor_detalle_validate_id_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_devolucion_proveedor_detalle_id__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_form_devolucion_proveedor_detalle_id__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_devolucion_proveedor_detalle_fecha__onblur(oThis, iSeqRow) {
  do_ajax_form_devolucion_proveedor_detalle_validate_fecha_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_devolucion_proveedor_detalle_fecha__hora_onblur(oThis, iSeqRow) {
  do_ajax_form_devolucion_proveedor_detalle_validate_fecha_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_devolucion_proveedor_detalle_fecha__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_form_devolucion_proveedor_detalle_fecha__hora_onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_form_devolucion_proveedor_detalle_fecha__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_devolucion_proveedor_detalle_fecha__hora_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_devolucion_proveedor_detalle_centro_costo__onblur(oThis, iSeqRow) {
  do_ajax_form_devolucion_proveedor_detalle_validate_centro_costo_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_devolucion_proveedor_detalle_centro_costo__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_form_devolucion_proveedor_detalle_centro_costo__onfocus(oThis, iSeqRow) {
  scCssFocus(oThis, iSeqRow);
}

function sc_form_devolucion_proveedor_detalle_articulos__onblur(oThis, iSeqRow) {
  do_ajax_form_devolucion_proveedor_detalle_validate_articulos_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_devolucion_proveedor_detalle_articulos__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_form_devolucion_proveedor_detalle_articulos__onfocus(oThis, iSeqRow) {
  scCssFocus(oThis, iSeqRow);
}

function sc_form_devolucion_proveedor_detalle_cantidad__onblur(oThis, iSeqRow) {
  do_ajax_form_devolucion_proveedor_detalle_validate_cantidad_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_devolucion_proveedor_detalle_cantidad__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_form_devolucion_proveedor_detalle_cantidad__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_devolucion_proveedor_detalle_vr_unit__onblur(oThis, iSeqRow) {
  do_ajax_form_devolucion_proveedor_detalle_validate_vr_unit_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_devolucion_proveedor_detalle_vr_unit__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_form_devolucion_proveedor_detalle_vr_unit__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_devolucion_proveedor_detalle_vt_total__onblur(oThis, iSeqRow) {
  do_ajax_form_devolucion_proveedor_detalle_validate_vt_total_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_devolucion_proveedor_detalle_vt_total__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_form_devolucion_proveedor_detalle_vt_total__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_devolucion_proveedor_detalle_usuario__onblur(oThis, iSeqRow) {
  do_ajax_form_devolucion_proveedor_detalle_validate_usuario_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_devolucion_proveedor_detalle_usuario__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_form_devolucion_proveedor_detalle_usuario__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_devolucion_proveedor_detalle_proveedor__onblur(oThis, iSeqRow) {
  do_ajax_form_devolucion_proveedor_detalle_validate_proveedor_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_devolucion_proveedor_detalle_proveedor__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_form_devolucion_proveedor_detalle_proveedor__onfocus(oThis, iSeqRow) {
  scCssFocus(oThis, iSeqRow);
}

function sc_form_devolucion_proveedor_detalle_factura__onblur(oThis, iSeqRow) {
  do_ajax_form_devolucion_proveedor_detalle_validate_factura_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_devolucion_proveedor_detalle_factura__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_form_devolucion_proveedor_detalle_factura__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_devolucion_proveedor_detalle_mala_calidad__onblur(oThis, iSeqRow) {
  do_ajax_form_devolucion_proveedor_detalle_validate_mala_calidad_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_devolucion_proveedor_detalle_mala_calidad__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_form_devolucion_proveedor_detalle_mala_calidad__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_devolucion_proveedor_detalle_obs__onblur(oThis, iSeqRow) {
  do_ajax_form_devolucion_proveedor_detalle_validate_obs_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_devolucion_proveedor_detalle_obs__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_form_devolucion_proveedor_detalle_obs__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_devolucion_proveedor_detalle_detalle_envio__onblur(oThis, iSeqRow) {
  do_ajax_form_devolucion_proveedor_detalle_validate_detalle_envio_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_devolucion_proveedor_detalle_detalle_envio__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_form_devolucion_proveedor_detalle_detalle_envio__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_devolucion_proveedor_detalle_ubicacion_centro_costo__onblur(oThis, iSeqRow) {
  do_ajax_form_devolucion_proveedor_detalle_validate_ubicacion_centro_costo_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_devolucion_proveedor_detalle_ubicacion_centro_costo__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_form_devolucion_proveedor_detalle_ubicacion_centro_costo__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_devolucion_proveedor_detalle_cantidad_reconocida__onblur(oThis, iSeqRow) {
  do_ajax_form_devolucion_proveedor_detalle_validate_cantidad_reconocida_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_devolucion_proveedor_detalle_cantidad_reconocida__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_form_devolucion_proveedor_detalle_cantidad_reconocida__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function scResetPagesDisplay() {
        $(".sc-form-page").show();
}

function scHidePage(pageNo) {
        $("#id_form_devolucion_proveedor_detalle_form" + pageNo).hide();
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
  $("#id_sc_field_fecha_" + iSeqRow).datepicker({
    beforeShow: function(input, inst) {
      var $oField = $(this),
          aParts  = $oField.val().split(" "),
          sTime   = "";
      sc_jq_calendar_value["#id_sc_field_fecha_" + iSeqRow] = $oField.val();
      if (2 == aParts.length) {
        sTime = " " + aParts[1];
      }
      if ('' == sTime || ' ' == sTime) {
        sTime = ' <?php echo $this->jqueryCalendarTimeStart($this->field_config['fecha_']['date_format']); ?>';
      }
      $oField.datepicker("option", "dateFormat", "<?php echo $this->jqueryCalendarDtFormat("" . str_replace(array('/', 'aaaa', 'hh', 'ii', 'ss', ':', ';', $_SESSION['scriptcase']['reg_conf']['date_sep'], $_SESSION['scriptcase']['reg_conf']['time_sep']), array('', 'yyyy', '','','', '', '', '', ''), $this->field_config['fecha_']['date_format']) . "", "" . $_SESSION['scriptcase']['reg_conf']['date_sep'] . ""); ?>" + sTime);
    },
    onClose: function(dateText, inst) {
      do_ajax_form_devolucion_proveedor_detalle_validate_fecha_(iSeqRow);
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
    dateFormat: "<?php echo $this->jqueryCalendarDtFormat("" . str_replace(array('/', 'aaaa', 'hh', 'ii', 'ss', ':', ';', $_SESSION['scriptcase']['reg_conf']['date_sep'], $_SESSION['scriptcase']['reg_conf']['time_sep']), array('', 'yyyy', '','','', '', '', '', ''), $this->field_config['fecha_']['date_format']) . "", "" . $_SESSION['scriptcase']['reg_conf']['date_sep'] . ""); ?>",
    showOtherMonths: true,
    showOn: "button",
    buttonImage: "<?php echo $this->jqueryIconFile('calendar'); ?>",
    buttonImageOnly: true,
    currentText: "<?php  echo html_entity_decode($this->Ini->Nm_lang["lang_per_today"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);       ?>",
    closeText: "<?php  echo html_entity_decode($this->Ini->Nm_lang["lang_btns_mess_clse"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);       ?>",
  });

} // scJQCalendarAdd

function scJQUploadAdd(iSeqRow) {
} // scJQUploadAdd


function scJQElementsAdd(iLine) {
  scJQEventsAdd(iLine);
  scEventControl_init(iLine);
  scJQCalendarAdd(iLine);
  scJQUploadAdd(iLine);
} // scJQElementsAdd

