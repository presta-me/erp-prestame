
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
      case 'id':
      case 'cliente_id':
      case 'nombre':
      case 'direccion':
      case 'email':
      case 'telefono':
      case 'en_grupos':
      case 'fecha_hora':
      case 'cantidad_noches':
      case 'tarifa_habitacion':
      case 'hb_habitacion':
      case 'cant_adultos':
      case 'cant_ninnos':
      case 'observaciones':
        sc_exib_ocult_pag('form_hotel_reservas_form0');
        break;
      case 'hb_tarifa':
      case 'habi_principal':
      case 'hb_es_principal':
      case 'hb_boton_insertar':
      case 'dt_habitaciones':
        sc_exib_ocult_pag('form_hotel_reservas_form1');
        break;
      case 'sc_field_0':
        sc_exib_ocult_pag('form_hotel_reservas_form2');
        break;
      case 'ant_fecha':
      case 'ant_tipo_ingreso':
      case 'ant_valor':
      case 'ant_medio_pago_efect':
      case 'ant_medio_pago_banco':
      case 'ant_operador':
      case 'ant_recibo':
      case 'ant_cuenta_banco':
      case 'btn_insertar_anticipo':
      case 'ant_detalle':
        sc_exib_ocult_pag('form_hotel_reservas_form3');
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
  scEventControl_data["id" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cliente_id" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["nombre" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["direccion" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["email" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["telefono" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["en_grupos" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["fecha_hora" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cantidad_noches" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["tarifa_habitacion" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["hb_habitacion" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cant_adultos" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cant_ninnos" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["observaciones" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["hb_tarifa" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["habi_principal" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["hb_es_principal" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["hb_boton_insertar" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["dt_habitaciones" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["sc_field_0" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["ant_fecha" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["ant_tipo_ingreso" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["ant_valor" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["ant_medio_pago_efect" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["ant_medio_pago_banco" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["ant_operador" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["ant_recibo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["ant_cuenta_banco" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["btn_insertar_anticipo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["ant_detalle" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["id" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["id" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cliente_id" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cliente_id" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["nombre" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["nombre" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["direccion" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["direccion" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["email" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["email" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["telefono" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["telefono" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["en_grupos" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["en_grupos" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["fecha_hora" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["fecha_hora" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cantidad_noches" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cantidad_noches" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["tarifa_habitacion" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tarifa_habitacion" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["hb_habitacion" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["hb_habitacion" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cant_adultos" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cant_adultos" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cant_ninnos" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cant_ninnos" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["observaciones" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["observaciones" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["hb_tarifa" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["hb_tarifa" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["habi_principal" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["habi_principal" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["hb_es_principal" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["hb_es_principal" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["hb_boton_insertar" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["hb_boton_insertar" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["dt_habitaciones" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["dt_habitaciones" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["sc_field_0" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["sc_field_0" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["ant_fecha" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["ant_fecha" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["ant_tipo_ingreso" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["ant_tipo_ingreso" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["ant_valor" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["ant_valor" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["ant_medio_pago_efect" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["ant_medio_pago_efect" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["ant_medio_pago_banco" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["ant_medio_pago_banco" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["ant_operador" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["ant_operador" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["ant_recibo" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["ant_recibo" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["ant_cuenta_banco" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["ant_cuenta_banco" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["btn_insertar_anticipo" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["btn_insertar_anticipo" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["ant_detalle" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["ant_detalle" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cliente_id" + iSeqRow]["autocomp"]) {
    return true;
  }
  if (scEventControl_data["ant_cuenta_banco" + iSeqRow]["autocomp"]) {
    return true;
  }
  return false;
} // scEventControl_active

function scEventControl_onFocus(oField, iSeq) {
  var fieldId, fieldName;
  fieldId = $(oField).attr("id");
  fieldName = fieldId.substr(12);
  scEventControl_data[fieldName]["blur"] = true;
  if ("tarifa_habitacion" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("hb_habitacion" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("hb_tarifa" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("habi_principal" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("ant_tipo_ingreso" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("ant_medio_pago_efect" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("ant_medio_pago_banco" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("ant_operador" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("ant_tipo_ingreso" + iSeq == fieldName) {
    scEventControl_data[fieldName]["change"]   = true;
    scEventControl_data[fieldName]["original"] = $(oField).val();
    scEventControl_data[fieldName]["calculated"] = $(oField).val();
    return;
  }
  if ("cliente_id" + iSeq == fieldName) {
    scEventControl_data[fieldName]["change"]   = true;
    scEventControl_data[fieldName]["original"] = $(oField).val();
    scEventControl_data[fieldName]["calculated"] = $(oField).val();
    return;
  }
  if ("fecha_hora" + iSeq == fieldName) {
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
  $('#id_sc_field_id' + iSeqRow).bind('blur', function() { sc_form_hotel_reservas_id_onblur(this, iSeqRow) })
                                .bind('change', function() { sc_form_hotel_reservas_id_onchange(this, iSeqRow) })
                                .bind('focus', function() { sc_form_hotel_reservas_id_onfocus(this, iSeqRow) });
  $('#id_sc_field_cliente_id' + iSeqRow).bind('blur', function() { sc_form_hotel_reservas_cliente_id_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_form_hotel_reservas_cliente_id_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_hotel_reservas_cliente_id_onfocus(this, iSeqRow) });
  $('#id_sc_field_fecha_ingreso' + iSeqRow).bind('change', function() { sc_form_hotel_reservas_fecha_ingreso_onchange(this, iSeqRow) });
  $('#id_sc_field_fecha_salida' + iSeqRow).bind('change', function() { sc_form_hotel_reservas_fecha_salida_onchange(this, iSeqRow) });
  $('#id_sc_field_cantidad_noches' + iSeqRow).bind('blur', function() { sc_form_hotel_reservas_cantidad_noches_onblur(this, iSeqRow) })
                                             .bind('change', function() { sc_form_hotel_reservas_cantidad_noches_onchange(this, iSeqRow) })
                                             .bind('focus', function() { sc_form_hotel_reservas_cantidad_noches_onfocus(this, iSeqRow) });
  $('#id_sc_field_en_grupos' + iSeqRow).bind('blur', function() { sc_form_hotel_reservas_en_grupos_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_form_hotel_reservas_en_grupos_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_hotel_reservas_en_grupos_onfocus(this, iSeqRow) });
  $('#id_sc_field_observaciones' + iSeqRow).bind('blur', function() { sc_form_hotel_reservas_observaciones_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_form_hotel_reservas_observaciones_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_form_hotel_reservas_observaciones_onfocus(this, iSeqRow) });
  $('#id_sc_field_estado' + iSeqRow).bind('change', function() { sc_form_hotel_reservas_estado_onchange(this, iSeqRow) });
  $('#id_sc_field_cant_adultos' + iSeqRow).bind('blur', function() { sc_form_hotel_reservas_cant_adultos_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_form_hotel_reservas_cant_adultos_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_hotel_reservas_cant_adultos_onfocus(this, iSeqRow) });
  $('#id_sc_field_cant_ninnos' + iSeqRow).bind('blur', function() { sc_form_hotel_reservas_cant_ninnos_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_form_hotel_reservas_cant_ninnos_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_hotel_reservas_cant_ninnos_onfocus(this, iSeqRow) });
  $('#id_sc_field_fecha_creacion' + iSeqRow).bind('change', function() { sc_form_hotel_reservas_fecha_creacion_onchange(this, iSeqRow) });
  $('#id_sc_field_fecha_creacion_hora' + iSeqRow).bind('change', function() { sc_form_hotel_reservas_fecha_creacion_hora_onchange(this, iSeqRow) });
  $('#id_sc_field_usuario' + iSeqRow).bind('change', function() { sc_form_hotel_reservas_usuario_onchange(this, iSeqRow) });
  $('#id_sc_field_centro_costo' + iSeqRow).bind('change', function() { sc_form_hotel_reservas_centro_costo_onchange(this, iSeqRow) });
  $('#id_sc_field_sc_field_0' + iSeqRow).bind('blur', function() { sc_form_hotel_reservas_sc_field_0_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_form_hotel_reservas_sc_field_0_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_hotel_reservas_sc_field_0_onfocus(this, iSeqRow) });
  $('#id_sc_field_cant_camas' + iSeqRow).bind('change', function() { sc_form_hotel_reservas_cant_camas_onchange(this, iSeqRow) });
  $('#id_sc_field_direccion' + iSeqRow).bind('blur', function() { sc_form_hotel_reservas_direccion_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_form_hotel_reservas_direccion_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_hotel_reservas_direccion_onfocus(this, iSeqRow) });
  $('#id_sc_field_dt_habitaciones' + iSeqRow).bind('blur', function() { sc_form_hotel_reservas_dt_habitaciones_onblur(this, iSeqRow) })
                                             .bind('change', function() { sc_form_hotel_reservas_dt_habitaciones_onchange(this, iSeqRow) })
                                             .bind('focus', function() { sc_form_hotel_reservas_dt_habitaciones_onfocus(this, iSeqRow) });
  $('#id_sc_field_email' + iSeqRow).bind('blur', function() { sc_form_hotel_reservas_email_onblur(this, iSeqRow) })
                                   .bind('change', function() { sc_form_hotel_reservas_email_onchange(this, iSeqRow) })
                                   .bind('focus', function() { sc_form_hotel_reservas_email_onfocus(this, iSeqRow) });
  $('#id_sc_field_fecha_hora' + iSeqRow).bind('blur', function() { sc_form_hotel_reservas_fecha_hora_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_form_hotel_reservas_fecha_hora_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_hotel_reservas_fecha_hora_onfocus(this, iSeqRow) });
  $('#id_sc_field_fechahoras' + iSeqRow).bind('change', function() { sc_form_hotel_reservas_fechahoras_onchange(this, iSeqRow) });
  $('#id_sc_field_habi_principal' + iSeqRow).bind('blur', function() { sc_form_hotel_reservas_habi_principal_onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_form_hotel_reservas_habi_principal_onchange(this, iSeqRow) })
                                            .bind('focus', function() { sc_form_hotel_reservas_habi_principal_onfocus(this, iSeqRow) });
  $('#id_sc_field_hb_boton_insertar' + iSeqRow).bind('blur', function() { sc_form_hotel_reservas_hb_boton_insertar_onblur(this, iSeqRow) })
                                               .bind('change', function() { sc_form_hotel_reservas_hb_boton_insertar_onchange(this, iSeqRow) })
                                               .bind('focus', function() { sc_form_hotel_reservas_hb_boton_insertar_onfocus(this, iSeqRow) });
  $('#id_sc_field_hb_es_principal' + iSeqRow).bind('blur', function() { sc_form_hotel_reservas_hb_es_principal_onblur(this, iSeqRow) })
                                             .bind('change', function() { sc_form_hotel_reservas_hb_es_principal_onchange(this, iSeqRow) })
                                             .bind('focus', function() { sc_form_hotel_reservas_hb_es_principal_onfocus(this, iSeqRow) });
  $('#id_sc_field_hb_habitacion' + iSeqRow).bind('blur', function() { sc_form_hotel_reservas_hb_habitacion_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_form_hotel_reservas_hb_habitacion_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_form_hotel_reservas_hb_habitacion_onfocus(this, iSeqRow) });
  $('#id_sc_field_hb_tarifa' + iSeqRow).bind('blur', function() { sc_form_hotel_reservas_hb_tarifa_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_form_hotel_reservas_hb_tarifa_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_hotel_reservas_hb_tarifa_onfocus(this, iSeqRow) });
  $('#id_sc_field_nombre' + iSeqRow).bind('blur', function() { sc_form_hotel_reservas_nombre_onblur(this, iSeqRow) })
                                    .bind('change', function() { sc_form_hotel_reservas_nombre_onchange(this, iSeqRow) })
                                    .bind('focus', function() { sc_form_hotel_reservas_nombre_onfocus(this, iSeqRow) });
  $('#id_sc_field_precio_hab' + iSeqRow).bind('change', function() { sc_form_hotel_reservas_precio_hab_onchange(this, iSeqRow) });
  $('#id_sc_field_tarifa_habitacion' + iSeqRow).bind('blur', function() { sc_form_hotel_reservas_tarifa_habitacion_onblur(this, iSeqRow) })
                                               .bind('change', function() { sc_form_hotel_reservas_tarifa_habitacion_onchange(this, iSeqRow) })
                                               .bind('focus', function() { sc_form_hotel_reservas_tarifa_habitacion_onfocus(this, iSeqRow) });
  $('#id_sc_field_telefono' + iSeqRow).bind('blur', function() { sc_form_hotel_reservas_telefono_onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_form_hotel_reservas_telefono_onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_hotel_reservas_telefono_onfocus(this, iSeqRow) });
  $('#id_sc_field_ant_fecha' + iSeqRow).bind('blur', function() { sc_form_hotel_reservas_ant_fecha_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_form_hotel_reservas_ant_fecha_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_hotel_reservas_ant_fecha_onfocus(this, iSeqRow) });
  $('#id_sc_field_ant_tipo_ingreso' + iSeqRow).bind('blur', function() { sc_form_hotel_reservas_ant_tipo_ingreso_onblur(this, iSeqRow) })
                                              .bind('change', function() { sc_form_hotel_reservas_ant_tipo_ingreso_onchange(this, iSeqRow) })
                                              .bind('focus', function() { sc_form_hotel_reservas_ant_tipo_ingreso_onfocus(this, iSeqRow) });
  $('#id_sc_field_ant_valor' + iSeqRow).bind('blur', function() { sc_form_hotel_reservas_ant_valor_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_form_hotel_reservas_ant_valor_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_hotel_reservas_ant_valor_onfocus(this, iSeqRow) });
  $('#id_sc_field_ant_medio_pago_efect' + iSeqRow).bind('blur', function() { sc_form_hotel_reservas_ant_medio_pago_efect_onblur(this, iSeqRow) })
                                                  .bind('change', function() { sc_form_hotel_reservas_ant_medio_pago_efect_onchange(this, iSeqRow) })
                                                  .bind('focus', function() { sc_form_hotel_reservas_ant_medio_pago_efect_onfocus(this, iSeqRow) });
  $('#id_sc_field_ant_medio_pago_banco' + iSeqRow).bind('blur', function() { sc_form_hotel_reservas_ant_medio_pago_banco_onblur(this, iSeqRow) })
                                                  .bind('change', function() { sc_form_hotel_reservas_ant_medio_pago_banco_onchange(this, iSeqRow) })
                                                  .bind('focus', function() { sc_form_hotel_reservas_ant_medio_pago_banco_onfocus(this, iSeqRow) });
  $('#id_sc_field_ant_operador' + iSeqRow).bind('blur', function() { sc_form_hotel_reservas_ant_operador_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_form_hotel_reservas_ant_operador_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_hotel_reservas_ant_operador_onfocus(this, iSeqRow) });
  $('#id_sc_field_ant_recibo' + iSeqRow).bind('blur', function() { sc_form_hotel_reservas_ant_recibo_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_form_hotel_reservas_ant_recibo_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_hotel_reservas_ant_recibo_onfocus(this, iSeqRow) });
  $('#id_sc_field_ant_cuenta_banco' + iSeqRow).bind('blur', function() { sc_form_hotel_reservas_ant_cuenta_banco_onblur(this, iSeqRow) })
                                              .bind('change', function() { sc_form_hotel_reservas_ant_cuenta_banco_onchange(this, iSeqRow) })
                                              .bind('focus', function() { sc_form_hotel_reservas_ant_cuenta_banco_onfocus(this, iSeqRow) });
  $('#id_sc_field_btn_insertar_anticipo' + iSeqRow).bind('blur', function() { sc_form_hotel_reservas_btn_insertar_anticipo_onblur(this, iSeqRow) })
                                                   .bind('change', function() { sc_form_hotel_reservas_btn_insertar_anticipo_onchange(this, iSeqRow) })
                                                   .bind('focus', function() { sc_form_hotel_reservas_btn_insertar_anticipo_onfocus(this, iSeqRow) });
  $('#id_sc_field_ant_detalle' + iSeqRow).bind('blur', function() { sc_form_hotel_reservas_ant_detalle_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_form_hotel_reservas_ant_detalle_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_hotel_reservas_ant_detalle_onfocus(this, iSeqRow) });
  $('.sc-ui-checkbox-en_grupos' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-checkbox-hb_es_principal' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
} // scJQEventsAdd

function sc_form_hotel_reservas_id_onblur(oThis, iSeqRow) {
  do_ajax_form_hotel_reservas_validate_id();
  scCssBlur(oThis);
}

function sc_form_hotel_reservas_id_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_hotel_reservas_id_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_hotel_reservas_cliente_id_onblur(oThis, iSeqRow) {
  do_ajax_form_hotel_reservas_validate_cliente_id();
  scCssBlur(oThis);
}

function sc_form_hotel_reservas_cliente_id_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_form_hotel_reservas_event_cliente_id_onchange();
}

function sc_form_hotel_reservas_cliente_id_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_form_hotel_reservas_fecha_ingreso_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_hotel_reservas_fecha_salida_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_hotel_reservas_cantidad_noches_onblur(oThis, iSeqRow) {
  do_ajax_form_hotel_reservas_validate_cantidad_noches();
  scCssBlur(oThis);
}

function sc_form_hotel_reservas_cantidad_noches_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_hotel_reservas_cantidad_noches_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_hotel_reservas_en_grupos_onblur(oThis, iSeqRow) {
  do_ajax_form_hotel_reservas_validate_en_grupos();
  scCssBlur(oThis);
}

function sc_form_hotel_reservas_en_grupos_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_hotel_reservas_en_grupos_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_hotel_reservas_observaciones_onblur(oThis, iSeqRow) {
  do_ajax_form_hotel_reservas_validate_observaciones();
  scCssBlur(oThis);
}

function sc_form_hotel_reservas_observaciones_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_hotel_reservas_observaciones_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_hotel_reservas_estado_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_hotel_reservas_cant_adultos_onblur(oThis, iSeqRow) {
  do_ajax_form_hotel_reservas_validate_cant_adultos();
  scCssBlur(oThis);
}

function sc_form_hotel_reservas_cant_adultos_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_hotel_reservas_cant_adultos_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_hotel_reservas_cant_ninnos_onblur(oThis, iSeqRow) {
  do_ajax_form_hotel_reservas_validate_cant_ninnos();
  scCssBlur(oThis);
}

function sc_form_hotel_reservas_cant_ninnos_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_hotel_reservas_cant_ninnos_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_hotel_reservas_fecha_creacion_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_hotel_reservas_fecha_creacion_hora_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_hotel_reservas_usuario_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_hotel_reservas_centro_costo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_hotel_reservas_sc_field_0_onblur(oThis, iSeqRow) {
  do_ajax_form_hotel_reservas_validate_sc_field_0();
  scCssBlur(oThis);
}

function sc_form_hotel_reservas_sc_field_0_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_hotel_reservas_sc_field_0_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_hotel_reservas_cant_camas_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_hotel_reservas_direccion_onblur(oThis, iSeqRow) {
  do_ajax_form_hotel_reservas_validate_direccion();
  scCssBlur(oThis);
}

function sc_form_hotel_reservas_direccion_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_hotel_reservas_direccion_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_hotel_reservas_dt_habitaciones_onblur(oThis, iSeqRow) {
  do_ajax_form_hotel_reservas_validate_dt_habitaciones();
  scCssBlur(oThis);
}

function sc_form_hotel_reservas_dt_habitaciones_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_hotel_reservas_dt_habitaciones_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_hotel_reservas_email_onblur(oThis, iSeqRow) {
  do_ajax_form_hotel_reservas_validate_email();
  scCssBlur(oThis);
}

function sc_form_hotel_reservas_email_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_hotel_reservas_email_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_hotel_reservas_fecha_hora_onblur(oThis, iSeqRow) {
  do_ajax_form_hotel_reservas_validate_fecha_hora();
  scCssBlur(oThis);
}

function sc_form_hotel_reservas_fecha_hora_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_form_hotel_reservas_event_fecha_hora_onchange();
}

function sc_form_hotel_reservas_fecha_hora_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_hotel_reservas_fechahoras_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_hotel_reservas_habi_principal_onblur(oThis, iSeqRow) {
  do_ajax_form_hotel_reservas_validate_habi_principal();
  scCssBlur(oThis);
}

function sc_form_hotel_reservas_habi_principal_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_hotel_reservas_habi_principal_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_hotel_reservas_hb_boton_insertar_onblur(oThis, iSeqRow) {
  do_ajax_form_hotel_reservas_validate_hb_boton_insertar();
  scCssBlur(oThis);
}

function sc_form_hotel_reservas_hb_boton_insertar_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_hotel_reservas_hb_boton_insertar_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_hotel_reservas_hb_es_principal_onblur(oThis, iSeqRow) {
  do_ajax_form_hotel_reservas_validate_hb_es_principal();
  scCssBlur(oThis);
}

function sc_form_hotel_reservas_hb_es_principal_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_hotel_reservas_hb_es_principal_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_hotel_reservas_hb_habitacion_onblur(oThis, iSeqRow) {
  do_ajax_form_hotel_reservas_validate_hb_habitacion();
  scCssBlur(oThis);
}

function sc_form_hotel_reservas_hb_habitacion_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_hotel_reservas_hb_habitacion_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_hotel_reservas_hb_tarifa_onblur(oThis, iSeqRow) {
  do_ajax_form_hotel_reservas_validate_hb_tarifa();
  scCssBlur(oThis);
}

function sc_form_hotel_reservas_hb_tarifa_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_hotel_reservas_hb_tarifa_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_hotel_reservas_nombre_onblur(oThis, iSeqRow) {
  do_ajax_form_hotel_reservas_validate_nombre();
  scCssBlur(oThis);
}

function sc_form_hotel_reservas_nombre_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_hotel_reservas_nombre_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_hotel_reservas_precio_hab_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_hotel_reservas_tarifa_habitacion_onblur(oThis, iSeqRow) {
  do_ajax_form_hotel_reservas_validate_tarifa_habitacion();
  scCssBlur(oThis);
}

function sc_form_hotel_reservas_tarifa_habitacion_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_hotel_reservas_tarifa_habitacion_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_hotel_reservas_telefono_onblur(oThis, iSeqRow) {
  do_ajax_form_hotel_reservas_validate_telefono();
  scCssBlur(oThis);
}

function sc_form_hotel_reservas_telefono_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_hotel_reservas_telefono_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_hotel_reservas_ant_fecha_onblur(oThis, iSeqRow) {
  do_ajax_form_hotel_reservas_validate_ant_fecha();
  scCssBlur(oThis);
}

function sc_form_hotel_reservas_ant_fecha_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_hotel_reservas_ant_fecha_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_hotel_reservas_ant_tipo_ingreso_onblur(oThis, iSeqRow) {
  do_ajax_form_hotel_reservas_validate_ant_tipo_ingreso();
  scCssBlur(oThis);
}

function sc_form_hotel_reservas_ant_tipo_ingreso_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_form_hotel_reservas_event_ant_tipo_ingreso_onchange();
}

function sc_form_hotel_reservas_ant_tipo_ingreso_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_hotel_reservas_ant_valor_onblur(oThis, iSeqRow) {
  do_ajax_form_hotel_reservas_validate_ant_valor();
  scCssBlur(oThis);
}

function sc_form_hotel_reservas_ant_valor_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_hotel_reservas_ant_valor_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_hotel_reservas_ant_medio_pago_efect_onblur(oThis, iSeqRow) {
  do_ajax_form_hotel_reservas_validate_ant_medio_pago_efect();
  scCssBlur(oThis);
}

function sc_form_hotel_reservas_ant_medio_pago_efect_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_form_hotel_reservas_refresh_ant_medio_pago_efect();
}

function sc_form_hotel_reservas_ant_medio_pago_efect_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_hotel_reservas_ant_medio_pago_banco_onblur(oThis, iSeqRow) {
  do_ajax_form_hotel_reservas_validate_ant_medio_pago_banco();
  scCssBlur(oThis);
}

function sc_form_hotel_reservas_ant_medio_pago_banco_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_hotel_reservas_ant_medio_pago_banco_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_hotel_reservas_ant_operador_onblur(oThis, iSeqRow) {
  do_ajax_form_hotel_reservas_validate_ant_operador();
  scCssBlur(oThis);
}

function sc_form_hotel_reservas_ant_operador_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_hotel_reservas_ant_operador_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_hotel_reservas_ant_recibo_onblur(oThis, iSeqRow) {
  do_ajax_form_hotel_reservas_validate_ant_recibo();
  scCssBlur(oThis);
}

function sc_form_hotel_reservas_ant_recibo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_hotel_reservas_ant_recibo_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_hotel_reservas_ant_cuenta_banco_onblur(oThis, iSeqRow) {
  do_ajax_form_hotel_reservas_validate_ant_cuenta_banco();
  scCssBlur(oThis);
}

function sc_form_hotel_reservas_ant_cuenta_banco_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_hotel_reservas_ant_cuenta_banco_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_form_hotel_reservas_btn_insertar_anticipo_onblur(oThis, iSeqRow) {
  do_ajax_form_hotel_reservas_validate_btn_insertar_anticipo();
  scCssBlur(oThis);
}

function sc_form_hotel_reservas_btn_insertar_anticipo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_hotel_reservas_btn_insertar_anticipo_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_hotel_reservas_ant_detalle_onblur(oThis, iSeqRow) {
  do_ajax_form_hotel_reservas_validate_ant_detalle();
  scCssBlur(oThis);
}

function sc_form_hotel_reservas_ant_detalle_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_hotel_reservas_ant_detalle_onfocus(oThis, iSeqRow) {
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
	if ("2" == page) {
		displayChange_page_2(status);
	}
	if ("3" == page) {
		displayChange_page_3(status);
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
	displayChange_block("5", status);
}

function displayChange_page_2(status) {
	displayChange_block("6", status);
}

function displayChange_page_3(status) {
	displayChange_block("7", status);
	displayChange_block("8", status);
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
}

function displayChange_block_0(status) {
	displayChange_field("id", "", status);
}

function displayChange_block_1(status) {
	displayChange_field("cliente_id", "", status);
	displayChange_field("nombre", "", status);
	displayChange_field("direccion", "", status);
	displayChange_field("email", "", status);
	displayChange_field("telefono", "", status);
	displayChange_field("en_grupos", "", status);
}

function displayChange_block_2(status) {
	displayChange_field("fecha_hora", "", status);
	displayChange_field("cantidad_noches", "", status);
	displayChange_field("tarifa_habitacion", "", status);
	displayChange_field("hb_habitacion", "", status);
	displayChange_field("cant_adultos", "", status);
	displayChange_field("cant_ninnos", "", status);
}

function displayChange_block_3(status) {
	displayChange_field("observaciones", "", status);
}

function displayChange_block_4(status) {
	displayChange_field("hb_tarifa", "", status);
	displayChange_field("habi_principal", "", status);
	displayChange_field("hb_es_principal", "", status);
	displayChange_field("hb_boton_insertar", "", status);
}

function displayChange_block_5(status) {
	displayChange_field("dt_habitaciones", "", status);
}

function displayChange_block_6(status) {
	displayChange_field("sc_field_0", "", status);
}

function displayChange_block_7(status) {
	displayChange_field("ant_fecha", "", status);
	displayChange_field("ant_tipo_ingreso", "", status);
	displayChange_field("ant_valor", "", status);
	displayChange_field("ant_medio_pago_efect", "", status);
	displayChange_field("ant_medio_pago_banco", "", status);
	displayChange_field("ant_operador", "", status);
	displayChange_field("ant_recibo", "", status);
	displayChange_field("ant_cuenta_banco", "", status);
	displayChange_field("btn_insertar_anticipo", "", status);
}

function displayChange_block_8(status) {
	displayChange_field("ant_detalle", "", status);
}

function displayChange_row(row, status) {
	displayChange_field_id(row, status);
	displayChange_field_cliente_id(row, status);
	displayChange_field_nombre(row, status);
	displayChange_field_direccion(row, status);
	displayChange_field_email(row, status);
	displayChange_field_telefono(row, status);
	displayChange_field_en_grupos(row, status);
	displayChange_field_fecha_hora(row, status);
	displayChange_field_cantidad_noches(row, status);
	displayChange_field_tarifa_habitacion(row, status);
	displayChange_field_hb_habitacion(row, status);
	displayChange_field_cant_adultos(row, status);
	displayChange_field_cant_ninnos(row, status);
	displayChange_field_observaciones(row, status);
	displayChange_field_hb_tarifa(row, status);
	displayChange_field_habi_principal(row, status);
	displayChange_field_hb_es_principal(row, status);
	displayChange_field_hb_boton_insertar(row, status);
	displayChange_field_dt_habitaciones(row, status);
	displayChange_field_sc_field_0(row, status);
	displayChange_field_ant_fecha(row, status);
	displayChange_field_ant_tipo_ingreso(row, status);
	displayChange_field_ant_valor(row, status);
	displayChange_field_ant_medio_pago_efect(row, status);
	displayChange_field_ant_medio_pago_banco(row, status);
	displayChange_field_ant_operador(row, status);
	displayChange_field_ant_recibo(row, status);
	displayChange_field_ant_cuenta_banco(row, status);
	displayChange_field_btn_insertar_anticipo(row, status);
	displayChange_field_ant_detalle(row, status);
}

function displayChange_field(field, row, status) {
	if ("id" == field) {
		displayChange_field_id(row, status);
	}
	if ("cliente_id" == field) {
		displayChange_field_cliente_id(row, status);
	}
	if ("nombre" == field) {
		displayChange_field_nombre(row, status);
	}
	if ("direccion" == field) {
		displayChange_field_direccion(row, status);
	}
	if ("email" == field) {
		displayChange_field_email(row, status);
	}
	if ("telefono" == field) {
		displayChange_field_telefono(row, status);
	}
	if ("en_grupos" == field) {
		displayChange_field_en_grupos(row, status);
	}
	if ("fecha_hora" == field) {
		displayChange_field_fecha_hora(row, status);
	}
	if ("cantidad_noches" == field) {
		displayChange_field_cantidad_noches(row, status);
	}
	if ("tarifa_habitacion" == field) {
		displayChange_field_tarifa_habitacion(row, status);
	}
	if ("hb_habitacion" == field) {
		displayChange_field_hb_habitacion(row, status);
	}
	if ("cant_adultos" == field) {
		displayChange_field_cant_adultos(row, status);
	}
	if ("cant_ninnos" == field) {
		displayChange_field_cant_ninnos(row, status);
	}
	if ("observaciones" == field) {
		displayChange_field_observaciones(row, status);
	}
	if ("hb_tarifa" == field) {
		displayChange_field_hb_tarifa(row, status);
	}
	if ("habi_principal" == field) {
		displayChange_field_habi_principal(row, status);
	}
	if ("hb_es_principal" == field) {
		displayChange_field_hb_es_principal(row, status);
	}
	if ("hb_boton_insertar" == field) {
		displayChange_field_hb_boton_insertar(row, status);
	}
	if ("dt_habitaciones" == field) {
		displayChange_field_dt_habitaciones(row, status);
	}
	if ("sc_field_0" == field) {
		displayChange_field_sc_field_0(row, status);
	}
	if ("ant_fecha" == field) {
		displayChange_field_ant_fecha(row, status);
	}
	if ("ant_tipo_ingreso" == field) {
		displayChange_field_ant_tipo_ingreso(row, status);
	}
	if ("ant_valor" == field) {
		displayChange_field_ant_valor(row, status);
	}
	if ("ant_medio_pago_efect" == field) {
		displayChange_field_ant_medio_pago_efect(row, status);
	}
	if ("ant_medio_pago_banco" == field) {
		displayChange_field_ant_medio_pago_banco(row, status);
	}
	if ("ant_operador" == field) {
		displayChange_field_ant_operador(row, status);
	}
	if ("ant_recibo" == field) {
		displayChange_field_ant_recibo(row, status);
	}
	if ("ant_cuenta_banco" == field) {
		displayChange_field_ant_cuenta_banco(row, status);
	}
	if ("btn_insertar_anticipo" == field) {
		displayChange_field_btn_insertar_anticipo(row, status);
	}
	if ("ant_detalle" == field) {
		displayChange_field_ant_detalle(row, status);
	}
}

function displayChange_field_id(row, status) {
}

function displayChange_field_cliente_id(row, status) {
}

function displayChange_field_nombre(row, status) {
}

function displayChange_field_direccion(row, status) {
}

function displayChange_field_email(row, status) {
}

function displayChange_field_telefono(row, status) {
}

function displayChange_field_en_grupos(row, status) {
}

function displayChange_field_fecha_hora(row, status) {
}

function displayChange_field_cantidad_noches(row, status) {
}

function displayChange_field_tarifa_habitacion(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_tarifa_habitacion__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_tarifa_habitacion" + row).select2("destroy");
		}
		scJQSelect2Add(row, "tarifa_habitacion");
	}
}

function displayChange_field_hb_habitacion(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_hb_habitacion__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_hb_habitacion" + row).select2("destroy");
		}
		scJQSelect2Add(row, "hb_habitacion");
	}
}

function displayChange_field_cant_adultos(row, status) {
}

function displayChange_field_cant_ninnos(row, status) {
}

function displayChange_field_observaciones(row, status) {
}

function displayChange_field_hb_tarifa(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_hb_tarifa__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_hb_tarifa" + row).select2("destroy");
		}
		scJQSelect2Add(row, "hb_tarifa");
	}
}

function displayChange_field_habi_principal(row, status) {
}

function displayChange_field_hb_es_principal(row, status) {
}

function displayChange_field_hb_boton_insertar(row, status) {
}

function displayChange_field_dt_habitaciones(row, status) {
	if ("on" == status && typeof $("#nmsc_iframe_liga_form_hotel_reserva_habitaciones")[0].contentWindow.scRecreateSelect2 === "function") {
		$("#nmsc_iframe_liga_form_hotel_reserva_habitaciones")[0].contentWindow.scRecreateSelect2();
	}
}

function displayChange_field_sc_field_0(row, status) {
	if ("on" == status && typeof $("#nmsc_iframe_liga_form_hotel_acampannantes")[0].contentWindow.scRecreateSelect2 === "function") {
		$("#nmsc_iframe_liga_form_hotel_acampannantes")[0].contentWindow.scRecreateSelect2();
	}
}

function displayChange_field_ant_fecha(row, status) {
}

function displayChange_field_ant_tipo_ingreso(row, status) {
}

function displayChange_field_ant_valor(row, status) {
}

function displayChange_field_ant_medio_pago_efect(row, status) {
}

function displayChange_field_ant_medio_pago_banco(row, status) {
}

function displayChange_field_ant_operador(row, status) {
}

function displayChange_field_ant_recibo(row, status) {
}

function displayChange_field_ant_cuenta_banco(row, status) {
}

function displayChange_field_btn_insertar_anticipo(row, status) {
}

function displayChange_field_ant_detalle(row, status) {
}

function scRecreateSelect2() {
	displayChange_field_tarifa_habitacion("all", "on");
	displayChange_field_hb_habitacion("all", "on");
	displayChange_field_hb_tarifa("all", "on");
}
function scResetPagesDisplay() {
	$(".sc-form-page").show();
}

function scHidePage(pageNo) {
	$("#id_form_hotel_reservas_form" + pageNo).hide();
}

function scCheckNoPageSelected() {
	if (!$(".sc-form-page").filter(".scTabActive").filter(":visible").length) {
		var inactiveTabs = $(".sc-form-page").filter(".scTabInactive").filter(":visible");
		if (inactiveTabs.length) {
			var tabNo = $(inactiveTabs[0]).attr("id").substr(27);
		}
	}
}
var sc_jq_calendar_value = {};

function scJQCalendarAdd(iSeqRow) {
  $("#id_sc_field_ant_fecha" + iSeqRow).datepicker({
    beforeShow: function(input, inst) {
      var $oField = $(this),
          aParts  = $oField.val().split(" "),
          sTime   = "";
      sc_jq_calendar_value["#id_sc_field_ant_fecha" + iSeqRow] = $oField.val();
    },
    onClose: function(dateText, inst) {
      do_ajax_form_hotel_reservas_validate_ant_fecha(iSeqRow);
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
    dateFormat: "<?php echo $this->jqueryCalendarDtFormat("" . str_replace(array('/', 'aaaa', $_SESSION['scriptcase']['reg_conf']['date_sep']), array('', 'yyyy', ''), $this->field_config['ant_fecha']['date_format']) . "", "" . $_SESSION['scriptcase']['reg_conf']['date_sep'] . ""); ?>",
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
  $("#id_sc_field_fecha_creacion" + iSeqRow).datepicker({
    beforeShow: function(input, inst) {
      var $oField = $(this),
          aParts  = $oField.val().split(" "),
          sTime   = "";
      sc_jq_calendar_value["#id_sc_field_fecha_creacion" + iSeqRow] = $oField.val();
      if (2 == aParts.length) {
        sTime = " " + aParts[1];
      }
      if ('' == sTime || ' ' == sTime) {
        sTime = ' <?php echo $this->jqueryCalendarTimeStart($this->field_config['fecha_creacion']['date_format']); ?>';
      }
      $oField.datepicker("option", "dateFormat", "<?php echo $this->jqueryCalendarDtFormat("" . str_replace(array('/', 'aaaa', 'hh', 'ii', 'ss', ':', ';', $_SESSION['scriptcase']['reg_conf']['date_sep'], $_SESSION['scriptcase']['reg_conf']['time_sep']), array('', 'yyyy', '','','', '', '', '', ''), $this->field_config['fecha_creacion']['date_format']) . "", "" . $_SESSION['scriptcase']['reg_conf']['date_sep'] . ""); ?>" + sTime);
    },
    onClose: function(dateText, inst) {
      do_ajax_form_hotel_reservas_validate_fecha_creacion(iSeqRow);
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
    dateFormat: "<?php echo $this->jqueryCalendarDtFormat("" . str_replace(array('/', 'aaaa', 'hh', 'ii', 'ss', ':', ';', $_SESSION['scriptcase']['reg_conf']['date_sep'], $_SESSION['scriptcase']['reg_conf']['time_sep']), array('', 'yyyy', '','','', '', '', '', ''), $this->field_config['fecha_creacion']['date_format']) . "", "" . $_SESSION['scriptcase']['reg_conf']['date_sep'] . ""); ?>",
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
                         $(t).html("<a href=\"javascript:nm_mostra_doc('0', '"+rs2+"', 'form_hotel_reservas')\">"+$('#id_read_on_'+field+iSeqRow).text()+"</a>");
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
  if (null == specificField || "tarifa_habitacion" == specificField) {
    scJQSelect2Add_tarifa_habitacion(seqRow);
  }
  if (null == specificField || "hb_habitacion" == specificField) {
    scJQSelect2Add_hb_habitacion(seqRow);
  }
  if (null == specificField || "hb_tarifa" == specificField) {
    scJQSelect2Add_hb_tarifa(seqRow);
  }
} // scJQSelect2Add

function scJQSelect2Add_tarifa_habitacion(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_tarifa_habitacion_obj" : "#id_sc_field_tarifa_habitacion" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_tarifa_habitacion_obj',
      dropdownCssClass: 'css_tarifa_habitacion_obj',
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

function scJQSelect2Add_hb_habitacion(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_hb_habitacion_obj" : "#id_sc_field_hb_habitacion" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_hb_habitacion_obj',
      dropdownCssClass: 'css_hb_habitacion_obj',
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

function scJQSelect2Add_hb_tarifa(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_hb_tarifa_obj" : "#id_sc_field_hb_tarifa" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_hb_tarifa_obj',
      dropdownCssClass: 'css_hb_tarifa_obj',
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
  setTimeout(function () { if ('function' == typeof displayChange_field_tarifa_habitacion) { displayChange_field_tarifa_habitacion(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_hb_habitacion) { displayChange_field_hb_habitacion(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_hb_tarifa) { displayChange_field_hb_tarifa(iLine, "on"); } }, 150);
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

