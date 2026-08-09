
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

  if ($oField.length > 0) {
    switch ($oField[0].name) {
      case 'id_traslado':
      case 'usuario':
      case 'fecha':
      case 'fecha_ingreso':
      case 'usuario_ingreso':
      case 'centro_destino':
      case 'centro_origen':
      case 'ciup':
      case 'direccion':
      case 'total':
      case 'det_traslado':
        sc_exib_ocult_pag('form_in_traslado_restore_form0');
        break;
      case 'doc':
      case 'id':
        sc_exib_ocult_pag('form_in_traslado_restore_form1');
        break;
    }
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
  scEventControl_data["id_traslado" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["usuario" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["fecha" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["fecha_ingreso" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["usuario_ingreso" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["centro_destino" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["centro_origen" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["ciup" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["direccion" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["total" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["det_traslado" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["doc" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["id" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["id_traslado" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["id_traslado" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["usuario" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["usuario" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["fecha" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["fecha" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["fecha_ingreso" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["fecha_ingreso" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["usuario_ingreso" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["usuario_ingreso" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["centro_destino" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["centro_destino" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["centro_origen" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["centro_origen" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["ciup" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["ciup" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["direccion" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["direccion" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["total" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["total" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["det_traslado" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["det_traslado" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["doc" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["doc" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["id" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["id" + iSeqRow]["change"]) {
    return true;
  }
  return false;
} // scEventControl_active

function scEventControl_onFocus(oField, iSeq) {
  var fieldId, fieldName;
  fieldId = $(oField).attr("id");
  fieldName = fieldId.substr(12);
  scEventControl_data[fieldName]["blur"] = true;
  if ("id_traslado" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("centro_destino" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("centro_origen" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("ciup" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("estado" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("ivaflete" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("ivaseguro" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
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
  $('#id_sc_field_id' + iSeqRow).bind('blur', function() { sc_form_in_traslado_restore_id_onblur(this, iSeqRow) })
                                .bind('change', function() { sc_form_in_traslado_restore_id_onchange(this, iSeqRow) })
                                .bind('focus', function() { sc_form_in_traslado_restore_id_onfocus(this, iSeqRow) });
  $('#id_sc_field_centro_origen' + iSeqRow).bind('blur', function() { sc_form_in_traslado_restore_centro_origen_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_form_in_traslado_restore_centro_origen_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_form_in_traslado_restore_centro_origen_onfocus(this, iSeqRow) });
  $('#id_sc_field_id_traslado' + iSeqRow).bind('blur', function() { sc_form_in_traslado_restore_id_traslado_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_form_in_traslado_restore_id_traslado_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_in_traslado_restore_id_traslado_onfocus(this, iSeqRow) });
  $('#id_sc_field_fecha' + iSeqRow).bind('blur', function() { sc_form_in_traslado_restore_fecha_onblur(this, iSeqRow) })
                                   .bind('change', function() { sc_form_in_traslado_restore_fecha_onchange(this, iSeqRow) })
                                   .bind('focus', function() { sc_form_in_traslado_restore_fecha_onfocus(this, iSeqRow) });
  $('#id_sc_field_usuario' + iSeqRow).bind('blur', function() { sc_form_in_traslado_restore_usuario_onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_form_in_traslado_restore_usuario_onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_in_traslado_restore_usuario_onfocus(this, iSeqRow) });
  $('#id_sc_field_total' + iSeqRow).bind('blur', function() { sc_form_in_traslado_restore_total_onblur(this, iSeqRow) })
                                   .bind('change', function() { sc_form_in_traslado_restore_total_onchange(this, iSeqRow) })
                                   .bind('focus', function() { sc_form_in_traslado_restore_total_onfocus(this, iSeqRow) });
  $('#id_sc_field_letras' + iSeqRow).bind('change', function() { sc_form_in_traslado_restore_letras_onchange(this, iSeqRow) });
  $('#id_sc_field_estado' + iSeqRow).bind('change', function() { sc_form_in_traslado_restore_estado_onchange(this, iSeqRow) });
  $('#id_sc_field_centro_destino' + iSeqRow).bind('blur', function() { sc_form_in_traslado_restore_centro_destino_onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_form_in_traslado_restore_centro_destino_onchange(this, iSeqRow) })
                                            .bind('focus', function() { sc_form_in_traslado_restore_centro_destino_onfocus(this, iSeqRow) });
  $('#id_sc_field_base' + iSeqRow).bind('change', function() { sc_form_in_traslado_restore_base_onchange(this, iSeqRow) });
  $('#id_sc_field_subtotal' + iSeqRow).bind('change', function() { sc_form_in_traslado_restore_subtotal_onchange(this, iSeqRow) });
  $('#id_sc_field_descuento' + iSeqRow).bind('change', function() { sc_form_in_traslado_restore_descuento_onchange(this, iSeqRow) });
  $('#id_sc_field_iva' + iSeqRow).bind('change', function() { sc_form_in_traslado_restore_iva_onchange(this, iSeqRow) });
  $('#id_sc_field_flete' + iSeqRow).bind('change', function() { sc_form_in_traslado_restore_flete_onchange(this, iSeqRow) });
  $('#id_sc_field_ivaflete' + iSeqRow).bind('change', function() { sc_form_in_traslado_restore_ivaflete_onchange(this, iSeqRow) });
  $('#id_sc_field_seguro' + iSeqRow).bind('change', function() { sc_form_in_traslado_restore_seguro_onchange(this, iSeqRow) });
  $('#id_sc_field_ivaseguro' + iSeqRow).bind('change', function() { sc_form_in_traslado_restore_ivaseguro_onchange(this, iSeqRow) });
  $('#id_sc_field_reteiva' + iSeqRow).bind('change', function() { sc_form_in_traslado_restore_reteiva_onchange(this, iSeqRow) });
  $('#id_sc_field_reteica' + iSeqRow).bind('change', function() { sc_form_in_traslado_restore_reteica_onchange(this, iSeqRow) });
  $('#id_sc_field_retefuente' + iSeqRow).bind('change', function() { sc_form_in_traslado_restore_retefuente_onchange(this, iSeqRow) });
  $('#id_sc_field_fecha_ingreso' + iSeqRow).bind('blur', function() { sc_form_in_traslado_restore_fecha_ingreso_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_form_in_traslado_restore_fecha_ingreso_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_form_in_traslado_restore_fecha_ingreso_onfocus(this, iSeqRow) });
  $('#id_sc_field_usuario_ingreso' + iSeqRow).bind('blur', function() { sc_form_in_traslado_restore_usuario_ingreso_onblur(this, iSeqRow) })
                                             .bind('change', function() { sc_form_in_traslado_restore_usuario_ingreso_onchange(this, iSeqRow) })
                                             .bind('focus', function() { sc_form_in_traslado_restore_usuario_ingreso_onfocus(this, iSeqRow) });
  $('#id_sc_field_fecha_facturap' + iSeqRow).bind('change', function() { sc_form_in_traslado_restore_fecha_facturap_onchange(this, iSeqRow) });
  $('#id_sc_field_state' + iSeqRow).bind('change', function() { sc_form_in_traslado_restore_state_onchange(this, iSeqRow) });
  $('#id_sc_field_base_sin_iva' + iSeqRow).bind('change', function() { sc_form_in_traslado_restore_base_sin_iva_onchange(this, iSeqRow) });
  $('#id_sc_field_anulado' + iSeqRow).bind('change', function() { sc_form_in_traslado_restore_anulado_onchange(this, iSeqRow) });
  $('#id_sc_field_ciup' + iSeqRow).bind('blur', function() { sc_form_in_traslado_restore_ciup_onblur(this, iSeqRow) })
                                  .bind('change', function() { sc_form_in_traslado_restore_ciup_onchange(this, iSeqRow) })
                                  .bind('focus', function() { sc_form_in_traslado_restore_ciup_onfocus(this, iSeqRow) });
  $('#id_sc_field_doc' + iSeqRow).bind('blur', function() { sc_form_in_traslado_restore_doc_onblur(this, iSeqRow) })
                                 .bind('change', function() { sc_form_in_traslado_restore_doc_onchange(this, iSeqRow) })
                                 .bind('focus', function() { sc_form_in_traslado_restore_doc_onfocus(this, iSeqRow) });
  $('#id_sc_field_muni' + iSeqRow).bind('change', function() { sc_form_in_traslado_restore_muni_onchange(this, iSeqRow) });
  $('#id_sc_field_nit' + iSeqRow).bind('change', function() { sc_form_in_traslado_restore_nit_onchange(this, iSeqRow) });
  $('#id_sc_field_relleno5' + iSeqRow).bind('change', function() { sc_form_in_traslado_restore_relleno5_onchange(this, iSeqRow) });
  $('#id_sc_field_direccion' + iSeqRow).bind('blur', function() { sc_form_in_traslado_restore_direccion_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_form_in_traslado_restore_direccion_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_in_traslado_restore_direccion_onfocus(this, iSeqRow) });
  $('#id_sc_field_det_traslado' + iSeqRow).bind('blur', function() { sc_form_in_traslado_restore_det_traslado_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_form_in_traslado_restore_det_traslado_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_in_traslado_restore_det_traslado_onfocus(this, iSeqRow) });
} // scJQEventsAdd

function sc_form_in_traslado_restore_id_onblur(oThis, iSeqRow) {
  do_ajax_form_in_traslado_restore_validate_id();
  scCssBlur(oThis);
}

function sc_form_in_traslado_restore_id_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_in_traslado_restore_id_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_in_traslado_restore_centro_origen_onblur(oThis, iSeqRow) {
  do_ajax_form_in_traslado_restore_validate_centro_origen();
  scCssBlur(oThis);
}

function sc_form_in_traslado_restore_centro_origen_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_in_traslado_restore_centro_origen_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_in_traslado_restore_id_traslado_onblur(oThis, iSeqRow) {
  do_ajax_form_in_traslado_restore_validate_id_traslado();
  scCssBlur(oThis);
}

function sc_form_in_traslado_restore_id_traslado_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_in_traslado_restore_id_traslado_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_in_traslado_restore_fecha_onblur(oThis, iSeqRow) {
  do_ajax_form_in_traslado_restore_validate_fecha();
  scCssBlur(oThis);
}

function sc_form_in_traslado_restore_fecha_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_in_traslado_restore_fecha_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_in_traslado_restore_usuario_onblur(oThis, iSeqRow) {
  do_ajax_form_in_traslado_restore_validate_usuario();
  scCssBlur(oThis);
}

function sc_form_in_traslado_restore_usuario_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  lookup_usuario();
}

function sc_form_in_traslado_restore_usuario_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_in_traslado_restore_total_onblur(oThis, iSeqRow) {
  do_ajax_form_in_traslado_restore_validate_total();
  scCssBlur(oThis);
}

function sc_form_in_traslado_restore_total_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_in_traslado_restore_total_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_in_traslado_restore_letras_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_in_traslado_restore_estado_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_in_traslado_restore_centro_destino_onblur(oThis, iSeqRow) {
  do_ajax_form_in_traslado_restore_validate_centro_destino();
  scCssBlur(oThis);
}

function sc_form_in_traslado_restore_centro_destino_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_in_traslado_restore_centro_destino_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_in_traslado_restore_base_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_in_traslado_restore_subtotal_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_in_traslado_restore_descuento_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_in_traslado_restore_iva_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_in_traslado_restore_flete_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_in_traslado_restore_ivaflete_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_in_traslado_restore_seguro_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_in_traslado_restore_ivaseguro_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_in_traslado_restore_reteiva_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_in_traslado_restore_reteica_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_in_traslado_restore_retefuente_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_in_traslado_restore_fecha_ingreso_onblur(oThis, iSeqRow) {
  do_ajax_form_in_traslado_restore_validate_fecha_ingreso();
  scCssBlur(oThis);
}

function sc_form_in_traslado_restore_fecha_ingreso_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_in_traslado_restore_fecha_ingreso_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_in_traslado_restore_usuario_ingreso_onblur(oThis, iSeqRow) {
  do_ajax_form_in_traslado_restore_validate_usuario_ingreso();
  scCssBlur(oThis);
}

function sc_form_in_traslado_restore_usuario_ingreso_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_in_traslado_restore_usuario_ingreso_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_in_traslado_restore_fecha_facturap_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_in_traslado_restore_state_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_in_traslado_restore_base_sin_iva_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_in_traslado_restore_anulado_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_in_traslado_restore_ciup_onblur(oThis, iSeqRow) {
  do_ajax_form_in_traslado_restore_validate_ciup();
  scCssBlur(oThis);
}

function sc_form_in_traslado_restore_ciup_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_in_traslado_restore_ciup_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_in_traslado_restore_doc_onblur(oThis, iSeqRow) {
  scCssBlur(oThis);
}

function sc_form_in_traslado_restore_doc_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_in_traslado_restore_doc_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_form_in_traslado_restore_muni_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_in_traslado_restore_nit_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_in_traslado_restore_relleno5_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_in_traslado_restore_direccion_onblur(oThis, iSeqRow) {
  do_ajax_form_in_traslado_restore_validate_direccion();
  scCssBlur(oThis);
}

function sc_form_in_traslado_restore_direccion_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_in_traslado_restore_direccion_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_in_traslado_restore_det_traslado_onblur(oThis, iSeqRow) {
  do_ajax_form_in_traslado_restore_validate_det_traslado();
  scCssBlur(oThis);
}

function sc_form_in_traslado_restore_det_traslado_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_in_traslado_restore_det_traslado_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function displayChange_page(page, status) {
	if ("0" == page) {
		displayChange_page_0(status);
	}
	if ("1" == page) {
		displayChange_page_1(status);
	}
}

function displayChange_page_0(status) {
	displayChange_block("0", status);
	displayChange_block("1", status);
	displayChange_block("2", status);
	displayChange_block("3", status);
}

function displayChange_page_1(status) {
	displayChange_block("4", status);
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
	displayChange_field("id_traslado", "", status);
	displayChange_field("usuario", "", status);
	displayChange_field("fecha", "", status);
	displayChange_field("fecha_ingreso", "", status);
	displayChange_field("usuario_ingreso", "", status);
	displayChange_field("centro_destino", "", status);
}

function displayChange_block_1(status) {
	displayChange_field("centro_origen", "", status);
	displayChange_field("ciup", "", status);
	displayChange_field("direccion", "", status);
}

function displayChange_block_2(status) {
	displayChange_field("total", "", status);
}

function displayChange_block_3(status) {
	displayChange_field("det_traslado", "", status);
}

function displayChange_block_4(status) {
	displayChange_field("doc", "", status);
	displayChange_field("id", "", status);
}

function displayChange_row(row, status) {
	displayChange_field_id_traslado(row, status);
	displayChange_field_usuario(row, status);
	displayChange_field_fecha(row, status);
	displayChange_field_fecha_ingreso(row, status);
	displayChange_field_usuario_ingreso(row, status);
	displayChange_field_centro_destino(row, status);
	displayChange_field_centro_origen(row, status);
	displayChange_field_ciup(row, status);
	displayChange_field_direccion(row, status);
	displayChange_field_total(row, status);
	displayChange_field_det_traslado(row, status);
	displayChange_field_doc(row, status);
	displayChange_field_id(row, status);
}

function displayChange_field(field, row, status) {
	if ("id_traslado" == field) {
		displayChange_field_id_traslado(row, status);
	}
	if ("usuario" == field) {
		displayChange_field_usuario(row, status);
	}
	if ("fecha" == field) {
		displayChange_field_fecha(row, status);
	}
	if ("fecha_ingreso" == field) {
		displayChange_field_fecha_ingreso(row, status);
	}
	if ("usuario_ingreso" == field) {
		displayChange_field_usuario_ingreso(row, status);
	}
	if ("centro_destino" == field) {
		displayChange_field_centro_destino(row, status);
	}
	if ("centro_origen" == field) {
		displayChange_field_centro_origen(row, status);
	}
	if ("ciup" == field) {
		displayChange_field_ciup(row, status);
	}
	if ("direccion" == field) {
		displayChange_field_direccion(row, status);
	}
	if ("total" == field) {
		displayChange_field_total(row, status);
	}
	if ("det_traslado" == field) {
		displayChange_field_det_traslado(row, status);
	}
	if ("doc" == field) {
		displayChange_field_doc(row, status);
	}
	if ("id" == field) {
		displayChange_field_id(row, status);
	}
}

function displayChange_field_id_traslado(row, status) {
}

function displayChange_field_usuario(row, status) {
}

function displayChange_field_fecha(row, status) {
}

function displayChange_field_fecha_ingreso(row, status) {
}

function displayChange_field_usuario_ingreso(row, status) {
}

function displayChange_field_centro_destino(row, status) {
}

function displayChange_field_centro_origen(row, status) {
}

function displayChange_field_ciup(row, status) {
}

function displayChange_field_direccion(row, status) {
}

function displayChange_field_total(row, status) {
}

function displayChange_field_det_traslado(row, status) {
	if ("on" == status && typeof $("#nmsc_iframe_liga_ingresar_traslado_detalle")[0].contentWindow.scRecreateSelect2 === "function") {
		$("#nmsc_iframe_liga_ingresar_traslado_detalle")[0].contentWindow.scRecreateSelect2();
	}
}

function displayChange_field_doc(row, status) {
}

function displayChange_field_id(row, status) {
}

function scRecreateSelect2() {
}
function scResetPagesDisplay() {
	$(".sc-form-page").show();
}

function scHidePage(pageNo) {
	$("#id_form_in_traslado_restore_form" + pageNo).hide();
}

function scCheckNoPageSelected() {
	if (!$(".sc-form-page").filter(".scTabActive").filter(":visible").length) {
		var inactiveTabs = $(".sc-form-page").filter(".scTabInactive").filter(":visible");
		if (inactiveTabs.length) {
			var tabNo = $(inactiveTabs[0]).attr("id").substr(32);
		}
	}
}
var sc_jq_calendar_value = {};

function scJQCalendarAdd(iSeqRow) {
  $("#id_sc_field_fecha_ingreso" + iSeqRow).datepicker({
    beforeShow: function(input, inst) {
      var $oField = $(this),
          aParts  = $oField.val().split(" "),
          sTime   = "";
      sc_jq_calendar_value["#id_sc_field_fecha_ingreso" + iSeqRow] = $oField.val();
    },
    onClose: function(dateText, inst) {
      do_ajax_form_in_traslado_restore_validate_fecha_ingreso(iSeqRow);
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
    dateFormat: "<?php echo $this->jqueryCalendarDtFormat("" . str_replace(array('/', 'aaaa', $_SESSION['scriptcase']['reg_conf']['date_sep']), array('', 'yyyy', ''), $this->field_config['fecha_ingreso']['date_format']) . "", "" . $_SESSION['scriptcase']['reg_conf']['date_sep'] . ""); ?>",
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
  $("#id_sc_field_fecha_facturap" + iSeqRow).datepicker({
    beforeShow: function(input, inst) {
      var $oField = $(this),
          aParts  = $oField.val().split(" "),
          sTime   = "";
      sc_jq_calendar_value["#id_sc_field_fecha_facturap" + iSeqRow] = $oField.val();
    },
    onClose: function(dateText, inst) {
      do_ajax_form_in_traslado_restore_validate_fecha_facturap(iSeqRow);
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
    dateFormat: "<?php echo $this->jqueryCalendarDtFormat("" . str_replace(array('/', 'aaaa', $_SESSION['scriptcase']['reg_conf']['date_sep']), array('', 'yyyy', ''), $this->field_config['fecha_facturap']['date_format']) . "", "" . $_SESSION['scriptcase']['reg_conf']['date_sep'] . ""); ?>",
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
                         $(t).html("<a href=\"javascript:nm_mostra_doc('0', '"+rs2+"', 'form_in_traslado_restore')\">"+$('#id_read_on_'+field+iSeqRow).text()+"</a>");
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

if (isset($GLOBALS['erro_incl']) && 1 == $GLOBALS['erro_incl'] && isset($this->ul_info_doc) && '' != $this->ul_info_doc)
{
    $aTmpUploads = explode('@scl@', $this->ul_info_doc);
?>
var scUploadCount_doc = <?php echo sizeof($aTmpUploads); ?>;
var scUploadQueue_doc = new Array("<?php echo implode('", "', $aTmpUploads); ?>");
<?php
}
else
{
?>
var scUploadCount_doc = 0;
var scUploadQueue_doc = new Array();
<?php
}

?>
var scUploadFiles_doc = 0;
var scFileQ_doc = [];
function scJQMultiUploadAdd(iSeqRow) {
  $("#id_sc_field_doc" + iSeqRow).fileupload({
    datatype: "json",
    url: "form_in_traslado_restore_ul_save.php",
    dropZone: $("#id_sc_dragdrop_doc" + iSeqRow),
    formData: function() {
      return [
        {name: 'param_field', value: 'doc'},
        {name: 'param_seq', value: '<?php echo $this->Ini->sc_page; ?>'},
        {name: 'upload_file_row', value: iSeqRow}
      ];
    },
    add: function (e, data) {
      var $elemSubmit, $divUpload, htmlUpload;
      $elemSubmit = $("#id_sc_submit_doc" + iSeqRow);
      if (!$elemSubmit.hasClass("sc_upload_submit")) {
        $elemSubmit.click(function () {
          data.submit();
        }).add("sc_upload_submit");
      }
      $divUpload = $("#id_sc_upload_todo_doc" + iSeqRow);
      $.each(data.files, function (index, file) {
        var tableUploadId = 'id_sc_file_doc_' + scUploadFiles_doc;
        scFileQ_doc.push(file.name);
        htmlUpload = $("<table id='" + tableUploadId + "' style='border-collapse: collapse; border-width: 0'><tr><td style='padding: 0'><img src='" + sc_img_mupload_pending + "' style='border-width: 0' title='<?php echo $this->Ini->Nm_lang['lang_upload_pending'] ?>' /></td><td class='sc_ui_mu_status_doc' style='padding: 1px 5px 1px 2px; white-space: nowrap'>" + file.name + " <a href='javascript:scJQMultiUploadRemove_doc(\"" + tableUploadId + "\", \"" + file.name + "\")'><img src='<?php echo $this->Ini->path_icones ?>/scriptcase__NM__trash.gif' style='border-width: 0; vertical-align: middle'></a></td><td style='padding: 1px 5px'><?php echo $this->Ini->Nm_lang['lang_errm_mu_pending'] ?></td></table>");
        $divUpload.append(htmlUpload);
        scUploadFiles_doc++;
      });
      sc_mupload_ok = false;
      scJQMultiFixStatus("doc");
    },
    send: function (e, data) {
      if (scFileQ_doc.includes(data.files[0].name)) {
        scFileQ_doc.splice(scFileQ_doc.indexOf(data.files[0].name), 1);
      } else {
        e.preventDefault();
      }
    },
    progressall: function (e, data) {
      var loader, progress;
      if (data.lengthComputable && window.FormData !== undefined) {
        loader = $("#id_img_loader_doc" + iSeqRow);
        progress = parseInt(data.loaded / data.total * 100, 10);
        loader.show().find("div").css("width", progress + "%");
      }
      else {
        loader = $("#id_ajax_loader_doc" + iSeqRow);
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
        $loader = $("#id_img_loader_doc" + iSeqRow);
        $loader.hide();
      }
      else
      {
        $loader = $("#id_ajax_loader_doc" + iSeqRow);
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
      $elemSubmit = $("#id_sc_submit_doc" + iSeqRow);
      $elemSubmit.unbind("click").removeClass("sc_upload_submit");
      $divUploadTodo = $("#id_sc_upload_todo_doc" + iSeqRow);
      $divUploadTodo.html("");
      $divUploadDone = $("#id_sc_upload_done_doc" + iSeqRow);
      for (i = 0; i < fileData.length; i++) {
        scUploadCount_doc++;
        scUploadQueue_doc.push("add@sci@" + fileData[i].name_prot + "@sci@" + fileData[i].sc_random_prot + "@sci@" + scUploadCount_doc);
        $divUploadDone.html($divUploadDone.html() + "<table id='id_sc_fileok_doc_" + scUploadCount_doc + "' style='border-collapse: collapse; border-width: 0'><tr><td style='padding: 0'><img src='" + sc_img_mupload_finished + "' style='border-width: 0' title='<?php echo $this->Ini->Nm_lang['lang_upload_completed'] ?>' /></td><td class='sc_ui_mu_status_doc' style='padding: 1px 5px 1px 2px; white-space: nowrap'>" + fileData[i].name + "&nbsp;<a href='javascript:scJQMultiUploadCancel_doc(" + scUploadCount_doc + ")'><img src='<?php echo $this->Ini->path_icones ?>/scriptcase__NM__trash.gif' style='border-width: 0; vertical-align: middle'></a></td><td style='padding: 1px 5px'><?php echo $this->Ini->Nm_lang['lang_errm_mu_complete'] ?></td></tr></table>");
      }
      sc_mupload_ok = true;
      scJQMultiFixStatus("doc");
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

function scJQMultiUploadPrepare_doc() {
  var i, $delItems = $(".id_mu_chkbx_doc:checked");
  for (i = 0; i < $delItems.length; i++) {
    scUploadCount_doc++;
    scUploadQueue_doc.push("del@sci@" + $($delItems[i]).val() + "@sci@@sci@" + scUploadCount_doc);
  }
  return scUploadQueue_doc.join("@scl@");
} // scJQMultiUploadPrepare_doc

function scJQMultiUploadCancel_doc(itemIndex) {
  var i, ulInfo;
  for (i = 0; i < scUploadQueue_doc.length; i++) {
    ulInfo = scUploadQueue_doc[i].split("@sci@");
    if (ulInfo[3] == itemIndex) {
      scUploadQueue_doc.splice(i, 1);
      $("#id_sc_fileok_doc_" + itemIndex).hide();
    }
  }
} // scJQMultiUploadCancel_doc

function scJQMultiUploadRemove_doc(tableRow, fileName) {
  if (scFileQ_doc.includes(fileName)) {
    scFileQ_doc.splice(scFileQ_doc.indexOf(fileName), 1);
  }
  $("#" + tableRow).remove();
} // scJQMultiUploadRemove_doc


function scJQElementsAdd(iLine) {
  scJQEventsAdd(iLine);
  scEventControl_init(iLine);
  scJQCalendarAdd(iLine);
  scJQUploadAdd(iLine);
  scJQMultiUploadAdd(iLine);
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

