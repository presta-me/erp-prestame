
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
  scEventControl_data["ws_type" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["ws_url" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["ws_key" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["centro_costo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["lista_precio_venta_id" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["default_cliente" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["servicio_domicilio" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["tiempo_retraso" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["wa_server" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["api_version" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["phone_number_id" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["business_account_id" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["sessionkey" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["medio_efectivo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["medio_datafono" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["medio_transferencia" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cuenta_transferencia" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["ws_type" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["ws_type" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["ws_url" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["ws_url" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["ws_key" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["ws_key" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["centro_costo" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["centro_costo" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["lista_precio_venta_id" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["lista_precio_venta_id" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["default_cliente" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["default_cliente" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["servicio_domicilio" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["servicio_domicilio" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["tiempo_retraso" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tiempo_retraso" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["wa_server" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["wa_server" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["api_version" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["api_version" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["phone_number_id" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["phone_number_id" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["business_account_id" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["business_account_id" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["sessionkey" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["sessionkey" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["medio_efectivo" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["medio_efectivo" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["medio_datafono" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["medio_datafono" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["medio_transferencia" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["medio_transferencia" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cuenta_transferencia" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cuenta_transferencia" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["default_cliente" + iSeqRow]["autocomp"]) {
    return true;
  }
  if (scEventControl_data["servicio_domicilio" + iSeqRow]["autocomp"]) {
    return true;
  }
  return false;
} // scEventControl_active

function scEventControl_onFocus(oField, iSeq) {
  var fieldId, fieldName;
  fieldId = $(oField).attr("id");
  fieldName = fieldId.substr(12);
  scEventControl_data[fieldName]["blur"] = true;
  if ("ws_type" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("centro_costo" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("lista_precio_venta_id" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("wa_server" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("api_version" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("medio_efectivo" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("medio_datafono" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("medio_transferencia" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("cuenta_transferencia" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("wa_server" + iSeq == fieldName) {
    scEventControl_data[fieldName]["change"]   = true;
    scEventControl_data[fieldName]["original"] = $(oField).val();
    scEventControl_data[fieldName]["calculated"] = $(oField).val();
    return;
  }
  if ("ws_type" + iSeq == fieldName) {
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
  $('#id_sc_field_id' + iSeqRow).bind('change', function() { sc_form_config_webservices_id_onchange(this, iSeqRow) });
  $('#id_sc_field_ws_type' + iSeqRow).bind('blur', function() { sc_form_config_webservices_ws_type_onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_form_config_webservices_ws_type_onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_config_webservices_ws_type_onfocus(this, iSeqRow) });
  $('#id_sc_field_ws_url' + iSeqRow).bind('blur', function() { sc_form_config_webservices_ws_url_onblur(this, iSeqRow) })
                                    .bind('change', function() { sc_form_config_webservices_ws_url_onchange(this, iSeqRow) })
                                    .bind('focus', function() { sc_form_config_webservices_ws_url_onfocus(this, iSeqRow) });
  $('#id_sc_field_ws_key' + iSeqRow).bind('blur', function() { sc_form_config_webservices_ws_key_onblur(this, iSeqRow) })
                                    .bind('change', function() { sc_form_config_webservices_ws_key_onchange(this, iSeqRow) })
                                    .bind('focus', function() { sc_form_config_webservices_ws_key_onfocus(this, iSeqRow) });
  $('#id_sc_field_centro_costo' + iSeqRow).bind('blur', function() { sc_form_config_webservices_centro_costo_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_form_config_webservices_centro_costo_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_config_webservices_centro_costo_onfocus(this, iSeqRow) });
  $('#id_sc_field_lista_precio_venta_id' + iSeqRow).bind('blur', function() { sc_form_config_webservices_lista_precio_venta_id_onblur(this, iSeqRow) })
                                                   .bind('change', function() { sc_form_config_webservices_lista_precio_venta_id_onchange(this, iSeqRow) })
                                                   .bind('focus', function() { sc_form_config_webservices_lista_precio_venta_id_onfocus(this, iSeqRow) });
  $('#id_sc_field_default_cliente' + iSeqRow).bind('blur', function() { sc_form_config_webservices_default_cliente_onblur(this, iSeqRow) })
                                             .bind('change', function() { sc_form_config_webservices_default_cliente_onchange(this, iSeqRow) })
                                             .bind('focus', function() { sc_form_config_webservices_default_cliente_onfocus(this, iSeqRow) });
  $('#id_sc_field_servicio_domicilio' + iSeqRow).bind('blur', function() { sc_form_config_webservices_servicio_domicilio_onblur(this, iSeqRow) })
                                                .bind('change', function() { sc_form_config_webservices_servicio_domicilio_onchange(this, iSeqRow) })
                                                .bind('focus', function() { sc_form_config_webservices_servicio_domicilio_onfocus(this, iSeqRow) });
  $('#id_sc_field_tiempo_retraso' + iSeqRow).bind('blur', function() { sc_form_config_webservices_tiempo_retraso_onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_form_config_webservices_tiempo_retraso_onchange(this, iSeqRow) })
                                            .bind('focus', function() { sc_form_config_webservices_tiempo_retraso_onfocus(this, iSeqRow) });
  $('#id_sc_field_config_adicionales' + iSeqRow).bind('change', function() { sc_form_config_webservices_config_adicionales_onchange(this, iSeqRow) });
  $('#id_sc_field_api_version' + iSeqRow).bind('blur', function() { sc_form_config_webservices_api_version_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_form_config_webservices_api_version_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_config_webservices_api_version_onfocus(this, iSeqRow) });
  $('#id_sc_field_business_account_id' + iSeqRow).bind('blur', function() { sc_form_config_webservices_business_account_id_onblur(this, iSeqRow) })
                                                 .bind('change', function() { sc_form_config_webservices_business_account_id_onchange(this, iSeqRow) })
                                                 .bind('focus', function() { sc_form_config_webservices_business_account_id_onfocus(this, iSeqRow) });
  $('#id_sc_field_phone_number_id' + iSeqRow).bind('blur', function() { sc_form_config_webservices_phone_number_id_onblur(this, iSeqRow) })
                                             .bind('change', function() { sc_form_config_webservices_phone_number_id_onchange(this, iSeqRow) })
                                             .bind('focus', function() { sc_form_config_webservices_phone_number_id_onfocus(this, iSeqRow) });
  $('#id_sc_field_wa_server' + iSeqRow).bind('blur', function() { sc_form_config_webservices_wa_server_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_form_config_webservices_wa_server_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_config_webservices_wa_server_onfocus(this, iSeqRow) });
  $('#id_sc_field_sessionkey' + iSeqRow).bind('blur', function() { sc_form_config_webservices_sessionkey_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_form_config_webservices_sessionkey_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_config_webservices_sessionkey_onfocus(this, iSeqRow) });
  $('#id_sc_field_medio_efectivo' + iSeqRow).bind('blur', function() { sc_form_config_webservices_medio_efectivo_onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_form_config_webservices_medio_efectivo_onchange(this, iSeqRow) })
                                            .bind('focus', function() { sc_form_config_webservices_medio_efectivo_onfocus(this, iSeqRow) });
  $('#id_sc_field_medio_datafono' + iSeqRow).bind('blur', function() { sc_form_config_webservices_medio_datafono_onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_form_config_webservices_medio_datafono_onchange(this, iSeqRow) })
                                            .bind('focus', function() { sc_form_config_webservices_medio_datafono_onfocus(this, iSeqRow) });
  $('#id_sc_field_medio_transferencia' + iSeqRow).bind('blur', function() { sc_form_config_webservices_medio_transferencia_onblur(this, iSeqRow) })
                                                 .bind('change', function() { sc_form_config_webservices_medio_transferencia_onchange(this, iSeqRow) })
                                                 .bind('focus', function() { sc_form_config_webservices_medio_transferencia_onfocus(this, iSeqRow) });
  $('#id_sc_field_cuenta_transferencia' + iSeqRow).bind('blur', function() { sc_form_config_webservices_cuenta_transferencia_onblur(this, iSeqRow) })
                                                  .bind('change', function() { sc_form_config_webservices_cuenta_transferencia_onchange(this, iSeqRow) })
                                                  .bind('focus', function() { sc_form_config_webservices_cuenta_transferencia_onfocus(this, iSeqRow) });
} // scJQEventsAdd

function sc_form_config_webservices_id_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_config_webservices_ws_type_onblur(oThis, iSeqRow) {
  do_ajax_form_config_webservices_validate_ws_type();
  scCssBlur(oThis);
}

function sc_form_config_webservices_ws_type_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_form_config_webservices_event_ws_type_onchange();
}

function sc_form_config_webservices_ws_type_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_config_webservices_ws_url_onblur(oThis, iSeqRow) {
  do_ajax_form_config_webservices_validate_ws_url();
  scCssBlur(oThis);
}

function sc_form_config_webservices_ws_url_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_config_webservices_ws_url_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_config_webservices_ws_key_onblur(oThis, iSeqRow) {
  do_ajax_form_config_webservices_validate_ws_key();
  scCssBlur(oThis);
}

function sc_form_config_webservices_ws_key_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_config_webservices_ws_key_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_config_webservices_centro_costo_onblur(oThis, iSeqRow) {
  do_ajax_form_config_webservices_validate_centro_costo();
  scCssBlur(oThis);
}

function sc_form_config_webservices_centro_costo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_config_webservices_centro_costo_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_config_webservices_lista_precio_venta_id_onblur(oThis, iSeqRow) {
  do_ajax_form_config_webservices_validate_lista_precio_venta_id();
  scCssBlur(oThis);
}

function sc_form_config_webservices_lista_precio_venta_id_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_config_webservices_lista_precio_venta_id_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_config_webservices_default_cliente_onblur(oThis, iSeqRow) {
  do_ajax_form_config_webservices_validate_default_cliente();
  scCssBlur(oThis);
}

function sc_form_config_webservices_default_cliente_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_config_webservices_default_cliente_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_form_config_webservices_servicio_domicilio_onblur(oThis, iSeqRow) {
  do_ajax_form_config_webservices_validate_servicio_domicilio();
  scCssBlur(oThis);
}

function sc_form_config_webservices_servicio_domicilio_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_config_webservices_servicio_domicilio_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_form_config_webservices_tiempo_retraso_onblur(oThis, iSeqRow) {
  do_ajax_form_config_webservices_validate_tiempo_retraso();
  scCssBlur(oThis);
}

function sc_form_config_webservices_tiempo_retraso_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_config_webservices_tiempo_retraso_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_config_webservices_config_adicionales_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_config_webservices_api_version_onblur(oThis, iSeqRow) {
  do_ajax_form_config_webservices_validate_api_version();
  scCssBlur(oThis);
}

function sc_form_config_webservices_api_version_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_config_webservices_api_version_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_config_webservices_business_account_id_onblur(oThis, iSeqRow) {
  do_ajax_form_config_webservices_validate_business_account_id();
  scCssBlur(oThis);
}

function sc_form_config_webservices_business_account_id_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_config_webservices_business_account_id_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_config_webservices_phone_number_id_onblur(oThis, iSeqRow) {
  do_ajax_form_config_webservices_validate_phone_number_id();
  scCssBlur(oThis);
}

function sc_form_config_webservices_phone_number_id_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_config_webservices_phone_number_id_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_config_webservices_wa_server_onblur(oThis, iSeqRow) {
  do_ajax_form_config_webservices_validate_wa_server();
  scCssBlur(oThis);
}

function sc_form_config_webservices_wa_server_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_form_config_webservices_event_wa_server_onchange();
}

function sc_form_config_webservices_wa_server_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_config_webservices_sessionkey_onblur(oThis, iSeqRow) {
  do_ajax_form_config_webservices_validate_sessionkey();
  scCssBlur(oThis);
}

function sc_form_config_webservices_sessionkey_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_config_webservices_sessionkey_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_config_webservices_medio_efectivo_onblur(oThis, iSeqRow) {
  do_ajax_form_config_webservices_validate_medio_efectivo();
  scCssBlur(oThis);
}

function sc_form_config_webservices_medio_efectivo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_config_webservices_medio_efectivo_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_config_webservices_medio_datafono_onblur(oThis, iSeqRow) {
  do_ajax_form_config_webservices_validate_medio_datafono();
  scCssBlur(oThis);
}

function sc_form_config_webservices_medio_datafono_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_config_webservices_medio_datafono_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_config_webservices_medio_transferencia_onblur(oThis, iSeqRow) {
  do_ajax_form_config_webservices_validate_medio_transferencia();
  scCssBlur(oThis);
}

function sc_form_config_webservices_medio_transferencia_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_config_webservices_medio_transferencia_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_config_webservices_cuenta_transferencia_onblur(oThis, iSeqRow) {
  do_ajax_form_config_webservices_validate_cuenta_transferencia();
  scCssBlur(oThis);
}

function sc_form_config_webservices_cuenta_transferencia_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_config_webservices_cuenta_transferencia_onfocus(oThis, iSeqRow) {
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
}

function displayChange_block_0(status) {
	displayChange_field("ws_type", "", status);
	displayChange_field("ws_url", "", status);
	displayChange_field("ws_key", "", status);
}

function displayChange_block_1(status) {
	displayChange_field("centro_costo", "", status);
	displayChange_field("lista_precio_venta_id", "", status);
	displayChange_field("default_cliente", "", status);
	displayChange_field("servicio_domicilio", "", status);
	displayChange_field("tiempo_retraso", "", status);
}

function displayChange_block_2(status) {
	displayChange_field("wa_server", "", status);
}

function displayChange_block_3(status) {
	displayChange_field("api_version", "", status);
	displayChange_field("phone_number_id", "", status);
	displayChange_field("business_account_id", "", status);
}

function displayChange_block_4(status) {
	displayChange_field("sessionkey", "", status);
}

function displayChange_block_5(status) {
	displayChange_field("medio_efectivo", "", status);
	displayChange_field("medio_datafono", "", status);
}

function displayChange_block_6(status) {
	displayChange_field("medio_transferencia", "", status);
	displayChange_field("cuenta_transferencia", "", status);
}

function displayChange_row(row, status) {
	displayChange_field_ws_type(row, status);
	displayChange_field_ws_url(row, status);
	displayChange_field_ws_key(row, status);
	displayChange_field_centro_costo(row, status);
	displayChange_field_lista_precio_venta_id(row, status);
	displayChange_field_default_cliente(row, status);
	displayChange_field_servicio_domicilio(row, status);
	displayChange_field_tiempo_retraso(row, status);
	displayChange_field_wa_server(row, status);
	displayChange_field_api_version(row, status);
	displayChange_field_phone_number_id(row, status);
	displayChange_field_business_account_id(row, status);
	displayChange_field_sessionkey(row, status);
	displayChange_field_medio_efectivo(row, status);
	displayChange_field_medio_datafono(row, status);
	displayChange_field_medio_transferencia(row, status);
	displayChange_field_cuenta_transferencia(row, status);
}

function displayChange_field(field, row, status) {
	if ("ws_type" == field) {
		displayChange_field_ws_type(row, status);
	}
	if ("ws_url" == field) {
		displayChange_field_ws_url(row, status);
	}
	if ("ws_key" == field) {
		displayChange_field_ws_key(row, status);
	}
	if ("centro_costo" == field) {
		displayChange_field_centro_costo(row, status);
	}
	if ("lista_precio_venta_id" == field) {
		displayChange_field_lista_precio_venta_id(row, status);
	}
	if ("default_cliente" == field) {
		displayChange_field_default_cliente(row, status);
	}
	if ("servicio_domicilio" == field) {
		displayChange_field_servicio_domicilio(row, status);
	}
	if ("tiempo_retraso" == field) {
		displayChange_field_tiempo_retraso(row, status);
	}
	if ("wa_server" == field) {
		displayChange_field_wa_server(row, status);
	}
	if ("api_version" == field) {
		displayChange_field_api_version(row, status);
	}
	if ("phone_number_id" == field) {
		displayChange_field_phone_number_id(row, status);
	}
	if ("business_account_id" == field) {
		displayChange_field_business_account_id(row, status);
	}
	if ("sessionkey" == field) {
		displayChange_field_sessionkey(row, status);
	}
	if ("medio_efectivo" == field) {
		displayChange_field_medio_efectivo(row, status);
	}
	if ("medio_datafono" == field) {
		displayChange_field_medio_datafono(row, status);
	}
	if ("medio_transferencia" == field) {
		displayChange_field_medio_transferencia(row, status);
	}
	if ("cuenta_transferencia" == field) {
		displayChange_field_cuenta_transferencia(row, status);
	}
}

function displayChange_field_ws_type(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_ws_type__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_ws_type" + row).select2("destroy");
		}
		scJQSelect2Add(row, "ws_type");
	}
}

function displayChange_field_ws_url(row, status) {
}

function displayChange_field_ws_key(row, status) {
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

function displayChange_field_lista_precio_venta_id(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_lista_precio_venta_id__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_lista_precio_venta_id" + row).select2("destroy");
		}
		scJQSelect2Add(row, "lista_precio_venta_id");
	}
}

function displayChange_field_default_cliente(row, status) {
}

function displayChange_field_servicio_domicilio(row, status) {
}

function displayChange_field_tiempo_retraso(row, status) {
}

function displayChange_field_wa_server(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_wa_server__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_wa_server" + row).select2("destroy");
		}
		scJQSelect2Add(row, "wa_server");
	}
}

function displayChange_field_api_version(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_api_version__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_api_version" + row).select2("destroy");
		}
		scJQSelect2Add(row, "api_version");
	}
}

function displayChange_field_phone_number_id(row, status) {
}

function displayChange_field_business_account_id(row, status) {
}

function displayChange_field_sessionkey(row, status) {
}

function displayChange_field_medio_efectivo(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_medio_efectivo__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_medio_efectivo" + row).select2("destroy");
		}
		scJQSelect2Add(row, "medio_efectivo");
	}
}

function displayChange_field_medio_datafono(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_medio_datafono__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_medio_datafono" + row).select2("destroy");
		}
		scJQSelect2Add(row, "medio_datafono");
	}
}

function displayChange_field_medio_transferencia(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_medio_transferencia__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_medio_transferencia" + row).select2("destroy");
		}
		scJQSelect2Add(row, "medio_transferencia");
	}
}

function displayChange_field_cuenta_transferencia(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_cuenta_transferencia__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_cuenta_transferencia" + row).select2("destroy");
		}
		scJQSelect2Add(row, "cuenta_transferencia");
	}
}

function scRecreateSelect2() {
	displayChange_field_ws_type("all", "on");
	displayChange_field_centro_costo("all", "on");
	displayChange_field_lista_precio_venta_id("all", "on");
	displayChange_field_wa_server("all", "on");
	displayChange_field_api_version("all", "on");
	displayChange_field_medio_efectivo("all", "on");
	displayChange_field_medio_datafono("all", "on");
	displayChange_field_medio_transferencia("all", "on");
	displayChange_field_cuenta_transferencia("all", "on");
}
function scResetPagesDisplay() {
	$(".sc-form-page").show();
}

function scHidePage(pageNo) {
	$("#id_form_config_webservices_form" + pageNo).hide();
}

function scCheckNoPageSelected() {
	if (!$(".sc-form-page").filter(".scTabActive").filter(":visible").length) {
		var inactiveTabs = $(".sc-form-page").filter(".scTabInactive").filter(":visible");
		if (inactiveTabs.length) {
			var tabNo = $(inactiveTabs[0]).attr("id").substr(31);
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
                         $(t).html("<a href=\"javascript:nm_mostra_doc('0', '"+rs2+"', 'form_config_webservices')\">"+$('#id_read_on_'+field+iSeqRow).text()+"</a>");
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
  if (null == specificField || "ws_type" == specificField) {
    scJQSelect2Add_ws_type(seqRow);
  }
  if (null == specificField || "centro_costo" == specificField) {
    scJQSelect2Add_centro_costo(seqRow);
  }
  if (null == specificField || "lista_precio_venta_id" == specificField) {
    scJQSelect2Add_lista_precio_venta_id(seqRow);
  }
  if (null == specificField || "wa_server" == specificField) {
    scJQSelect2Add_wa_server(seqRow);
  }
  if (null == specificField || "api_version" == specificField) {
    scJQSelect2Add_api_version(seqRow);
  }
  if (null == specificField || "medio_efectivo" == specificField) {
    scJQSelect2Add_medio_efectivo(seqRow);
  }
  if (null == specificField || "medio_datafono" == specificField) {
    scJQSelect2Add_medio_datafono(seqRow);
  }
  if (null == specificField || "medio_transferencia" == specificField) {
    scJQSelect2Add_medio_transferencia(seqRow);
  }
  if (null == specificField || "cuenta_transferencia" == specificField) {
    scJQSelect2Add_cuenta_transferencia(seqRow);
  }
} // scJQSelect2Add

function scJQSelect2Add_ws_type(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_ws_type_obj" : "#id_sc_field_ws_type" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_ws_type_obj',
      dropdownCssClass: 'css_ws_type_obj',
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

function scJQSelect2Add_lista_precio_venta_id(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_lista_precio_venta_id_obj" : "#id_sc_field_lista_precio_venta_id" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_lista_precio_venta_id_obj',
      dropdownCssClass: 'css_lista_precio_venta_id_obj',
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

function scJQSelect2Add_wa_server(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_wa_server_obj" : "#id_sc_field_wa_server" + seqRow;
  $(elemSelector).select2(
    {
      minimumResultsForSearch: Infinity,
      containerCssClass: 'css_wa_server_obj',
      dropdownCssClass: 'css_wa_server_obj',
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

function scJQSelect2Add_api_version(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_api_version_obj" : "#id_sc_field_api_version" + seqRow;
  $(elemSelector).select2(
    {
      minimumResultsForSearch: Infinity,
      containerCssClass: 'css_api_version_obj',
      dropdownCssClass: 'css_api_version_obj',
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

function scJQSelect2Add_medio_efectivo(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_medio_efectivo_obj" : "#id_sc_field_medio_efectivo" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_medio_efectivo_obj',
      dropdownCssClass: 'css_medio_efectivo_obj',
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

function scJQSelect2Add_medio_datafono(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_medio_datafono_obj" : "#id_sc_field_medio_datafono" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_medio_datafono_obj',
      dropdownCssClass: 'css_medio_datafono_obj',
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

function scJQSelect2Add_medio_transferencia(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_medio_transferencia_obj" : "#id_sc_field_medio_transferencia" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_medio_transferencia_obj',
      dropdownCssClass: 'css_medio_transferencia_obj',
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

function scJQSelect2Add_cuenta_transferencia(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_cuenta_transferencia_obj" : "#id_sc_field_cuenta_transferencia" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_cuenta_transferencia_obj',
      dropdownCssClass: 'css_cuenta_transferencia_obj',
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
  setTimeout(function () { if ('function' == typeof displayChange_field_ws_type) { displayChange_field_ws_type(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_centro_costo) { displayChange_field_centro_costo(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_lista_precio_venta_id) { displayChange_field_lista_precio_venta_id(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_wa_server) { displayChange_field_wa_server(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_api_version) { displayChange_field_api_version(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_medio_efectivo) { displayChange_field_medio_efectivo(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_medio_datafono) { displayChange_field_medio_datafono(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_medio_transferencia) { displayChange_field_medio_transferencia(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_cuenta_transferencia) { displayChange_field_cuenta_transferencia(iLine, "on"); } }, 150);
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

