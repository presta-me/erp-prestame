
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
      case 'serial':
      case 'reserva_id':
      case 'cliente_id':
      case 'cl_nombre':
      case 'cl_direccion':
      case 'cl_email':
      case 'cl_telefono':
      case 'client_factura_id':
      case 'fechas_horas':
      case 'cant_noches':
      case 'ch_seguro_hotel':
      case 'cant_adultos':
      case 'cant_ninnos':
      case 'tiene_grupo':
      case 'ch_tarifa_habitacion':
      case 'ch_habitacion_id':
      case 'salida_mismo_dia':
      case 'ciudad_origen_id':
      case 'pais_origen_id':
      case 'proposito_viaje':
      case 'ciudad_destino_id':
      case 'pais_destino_id':
      case 'cant_maletas':
      case 'placa_veh':
      case 'observacion':
        sc_exib_ocult_pag('form_hotel_checkin_form0');
        break;
      case 'accion_habit':
      case 'cons_serv':
      case 'habitaciones':
      case 'habit_principal':
      case 'habit_dividir':
      case 'noche_cantidad':
      case 'boton_insertar_habit':
      case 'boton_dividir_habit':
      case 'dt_habit':
        sc_exib_ocult_pag('form_hotel_checkin_form1');
        break;
      case 'dt_acompannantes':
        sc_exib_ocult_pag('form_hotel_checkin_form2');
        break;
      case 'dt_objetos_valor':
        sc_exib_ocult_pag('form_hotel_checkin_form3');
        break;
      case 'consu_fecha':
      case 'cons_habitacion':
      case 'ch_persona_adicional':
      case 'tarifa_persona_adic':
      case 'cons_articulo':
      case 'cons_cantidad':
      case 'boton_insertar_cons':
      case 'total_consumo':
      case 'total_consumo_facturado':
      case 'total_consumo_pendiente':
      case 'dt_consumos':
        sc_exib_ocult_pag('form_hotel_checkin_form4');
        break;
      case 'total_restaurante':
      case 'restaurante_id':
        sc_exib_ocult_pag('form_hotel_checkin_form5');
        break;
      case 'fec_ing':
      case 'tipo_ingreso':
      case 'valor_anti':
      case 'mix_efec':
      case 'medio_bco':
      case 'medio_ope':
      case 'recibo':
      case 'cta_banco':
      case 'boton_insertar_anticipo':
      case 'total_anticipos':
      case 'anticipos_dt':
        sc_exib_ocult_pag('form_hotel_checkin_form6');
        break;
      case 'cliente_factura':
      case 'totales_dt':
        sc_exib_ocult_pag('form_hotel_checkin_form7');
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
  scEventControl_data["serial" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["reserva_id" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cliente_id" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cl_nombre" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cl_direccion" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cl_email" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cl_telefono" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["client_factura_id" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["fechas_horas" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cant_noches" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["ch_seguro_hotel" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cant_adultos" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cant_ninnos" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["tiene_grupo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["ch_tarifa_habitacion" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["ch_habitacion_id" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["salida_mismo_dia" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["ciudad_origen_id" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["pais_origen_id" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["proposito_viaje" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["ciudad_destino_id" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["pais_destino_id" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cant_maletas" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["placa_veh" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["observacion" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["accion_habit" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cons_serv" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["habitaciones" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["habit_principal" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["habit_dividir" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["noche_cantidad" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["boton_insertar_habit" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["boton_dividir_habit" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["dt_habit" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["dt_acompannantes" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["dt_objetos_valor" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["consu_fecha" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cons_habitacion" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["ch_persona_adicional" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["tarifa_persona_adic" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cons_articulo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cons_cantidad" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["boton_insertar_cons" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["total_consumo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["total_consumo_facturado" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["total_consumo_pendiente" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["dt_consumos" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["total_restaurante" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["restaurante_id" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["fec_ing" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["tipo_ingreso" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["valor_anti" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["mix_efec" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["medio_bco" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["medio_ope" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["recibo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cta_banco" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["boton_insertar_anticipo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["total_anticipos" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["anticipos_dt" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cliente_factura" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["totales_dt" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["serial" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["serial" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["reserva_id" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["reserva_id" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cliente_id" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cliente_id" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cl_nombre" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cl_nombre" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cl_direccion" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cl_direccion" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cl_email" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cl_email" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cl_telefono" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cl_telefono" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["client_factura_id" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["client_factura_id" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["fechas_horas" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["fechas_horas" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cant_noches" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cant_noches" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["ch_seguro_hotel" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["ch_seguro_hotel" + iSeqRow]["change"]) {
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
  if (scEventControl_data["tiene_grupo" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tiene_grupo" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["ch_tarifa_habitacion" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["ch_tarifa_habitacion" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["ch_habitacion_id" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["ch_habitacion_id" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["salida_mismo_dia" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["salida_mismo_dia" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["ciudad_origen_id" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["ciudad_origen_id" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["pais_origen_id" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["pais_origen_id" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["proposito_viaje" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["proposito_viaje" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["ciudad_destino_id" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["ciudad_destino_id" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["pais_destino_id" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["pais_destino_id" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cant_maletas" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cant_maletas" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["placa_veh" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["placa_veh" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["observacion" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["observacion" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["accion_habit" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["accion_habit" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cons_serv" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cons_serv" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["habitaciones" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["habitaciones" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["habit_principal" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["habit_principal" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["habit_dividir" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["habit_dividir" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["noche_cantidad" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["noche_cantidad" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["boton_insertar_habit" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["boton_insertar_habit" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["boton_dividir_habit" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["boton_dividir_habit" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["dt_habit" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["dt_habit" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["dt_acompannantes" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["dt_acompannantes" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["dt_objetos_valor" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["dt_objetos_valor" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["consu_fecha" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["consu_fecha" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cons_habitacion" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cons_habitacion" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["ch_persona_adicional" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["ch_persona_adicional" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["tarifa_persona_adic" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tarifa_persona_adic" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cons_articulo" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cons_articulo" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cons_cantidad" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cons_cantidad" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["boton_insertar_cons" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["boton_insertar_cons" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["total_consumo" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["total_consumo" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["total_consumo_facturado" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["total_consumo_facturado" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["total_consumo_pendiente" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["total_consumo_pendiente" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["dt_consumos" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["dt_consumos" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["total_restaurante" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["total_restaurante" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["restaurante_id" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["restaurante_id" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["fec_ing" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["fec_ing" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["tipo_ingreso" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tipo_ingreso" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["valor_anti" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["valor_anti" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["mix_efec" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["mix_efec" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["medio_bco" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["medio_bco" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["medio_ope" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["medio_ope" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["recibo" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["recibo" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cta_banco" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cta_banco" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["boton_insertar_anticipo" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["boton_insertar_anticipo" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["total_anticipos" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["total_anticipos" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["anticipos_dt" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["anticipos_dt" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cliente_factura" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cliente_factura" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["totales_dt" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["totales_dt" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cliente_id" + iSeqRow]["autocomp"]) {
    return true;
  }
  if (scEventControl_data["client_factura_id" + iSeqRow]["autocomp"]) {
    return true;
  }
  if (scEventControl_data["ciudad_origen_id" + iSeqRow]["autocomp"]) {
    return true;
  }
  if (scEventControl_data["ciudad_destino_id" + iSeqRow]["autocomp"]) {
    return true;
  }
  if (scEventControl_data["pais_origen_id" + iSeqRow]["autocomp"]) {
    return true;
  }
  if (scEventControl_data["pais_destino_id" + iSeqRow]["autocomp"]) {
    return true;
  }
  if (scEventControl_data["cons_articulo" + iSeqRow]["autocomp"]) {
    return true;
  }
  if (scEventControl_data["cta_banco" + iSeqRow]["autocomp"]) {
    return true;
  }
  return false;
} // scEventControl_active

function scEventControl_onFocus(oField, iSeq) {
  var fieldId, fieldName;
  fieldId = $(oField).attr("id");
  fieldName = fieldId.substr(12);
  scEventControl_data[fieldName]["blur"] = true;
  if ("reserva_id" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("ch_tarifa_habitacion" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("ch_habitacion_id" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("proposito_viaje" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("accion_habit" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("cons_serv" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("habitaciones" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("habit_dividir" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("cons_habitacion" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("tarifa_persona_adic" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("tipo_ingreso" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("mix_efec" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("medio_bco" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("medio_ope" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("accion_habit" + iSeq == fieldName) {
    scEventControl_data[fieldName]["change"]   = true;
    scEventControl_data[fieldName]["original"] = $(oField).val();
    scEventControl_data[fieldName]["calculated"] = $(oField).val();
    return;
  }
  if ("ch_seguro_hotel" + iSeq == fieldName) {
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
  if ("consu_fecha" + iSeq == fieldName) {
    scEventControl_data[fieldName]["change"]   = true;
    scEventControl_data[fieldName]["original"] = $(oField).val();
    scEventControl_data[fieldName]["calculated"] = $(oField).val();
    return;
  }
  if ("fec_ing" + iSeq == fieldName) {
    scEventControl_data[fieldName]["change"]   = true;
    scEventControl_data[fieldName]["original"] = $(oField).val();
    scEventControl_data[fieldName]["calculated"] = $(oField).val();
    return;
  }
  if ("fechas_horas" + iSeq == fieldName) {
    scEventControl_data[fieldName]["change"]   = true;
    scEventControl_data[fieldName]["original"] = $(oField).val();
    scEventControl_data[fieldName]["calculated"] = $(oField).val();
    return;
  }
  if ("reserva_id" + iSeq == fieldName) {
    scEventControl_data[fieldName]["change"]   = true;
    scEventControl_data[fieldName]["original"] = $(oField).val();
    scEventControl_data[fieldName]["calculated"] = $(oField).val();
    return;
  }
  if ("tipo_ingreso" + iSeq == fieldName) {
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
  $('#id_sc_field_id' + iSeqRow).bind('change', function() { sc_form_hotel_checkin_id_onchange(this, iSeqRow) });
  $('#id_sc_field_cliente_id' + iSeqRow).bind('blur', function() { sc_form_hotel_checkin_cliente_id_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_form_hotel_checkin_cliente_id_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_hotel_checkin_cliente_id_onfocus(this, iSeqRow) });
  $('#id_sc_field_client_factura_id' + iSeqRow).bind('blur', function() { sc_form_hotel_checkin_client_factura_id_onblur(this, iSeqRow) })
                                               .bind('change', function() { sc_form_hotel_checkin_client_factura_id_onchange(this, iSeqRow) })
                                               .bind('focus', function() { sc_form_hotel_checkin_client_factura_id_onfocus(this, iSeqRow) });
  $('#id_sc_field_ciudad_origen_id' + iSeqRow).bind('blur', function() { sc_form_hotel_checkin_ciudad_origen_id_onblur(this, iSeqRow) })
                                              .bind('change', function() { sc_form_hotel_checkin_ciudad_origen_id_onchange(this, iSeqRow) })
                                              .bind('focus', function() { sc_form_hotel_checkin_ciudad_origen_id_onfocus(this, iSeqRow) });
  $('#id_sc_field_ciudad_destino_id' + iSeqRow).bind('blur', function() { sc_form_hotel_checkin_ciudad_destino_id_onblur(this, iSeqRow) })
                                               .bind('change', function() { sc_form_hotel_checkin_ciudad_destino_id_onchange(this, iSeqRow) })
                                               .bind('focus', function() { sc_form_hotel_checkin_ciudad_destino_id_onfocus(this, iSeqRow) });
  $('#id_sc_field_pais_origen_id' + iSeqRow).bind('blur', function() { sc_form_hotel_checkin_pais_origen_id_onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_form_hotel_checkin_pais_origen_id_onchange(this, iSeqRow) })
                                            .bind('focus', function() { sc_form_hotel_checkin_pais_origen_id_onfocus(this, iSeqRow) });
  $('#id_sc_field_pais_destino_id' + iSeqRow).bind('blur', function() { sc_form_hotel_checkin_pais_destino_id_onblur(this, iSeqRow) })
                                             .bind('change', function() { sc_form_hotel_checkin_pais_destino_id_onchange(this, iSeqRow) })
                                             .bind('focus', function() { sc_form_hotel_checkin_pais_destino_id_onfocus(this, iSeqRow) });
  $('#id_sc_field_proposito_viaje' + iSeqRow).bind('blur', function() { sc_form_hotel_checkin_proposito_viaje_onblur(this, iSeqRow) })
                                             .bind('change', function() { sc_form_hotel_checkin_proposito_viaje_onchange(this, iSeqRow) })
                                             .bind('focus', function() { sc_form_hotel_checkin_proposito_viaje_onfocus(this, iSeqRow) });
  $('#id_sc_field_cant_maletas' + iSeqRow).bind('blur', function() { sc_form_hotel_checkin_cant_maletas_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_form_hotel_checkin_cant_maletas_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_hotel_checkin_cant_maletas_onfocus(this, iSeqRow) });
  $('#id_sc_field_placa_veh' + iSeqRow).bind('blur', function() { sc_form_hotel_checkin_placa_veh_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_form_hotel_checkin_placa_veh_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_hotel_checkin_placa_veh_onfocus(this, iSeqRow) });
  $('#id_sc_field_fecha_entrada' + iSeqRow).bind('change', function() { sc_form_hotel_checkin_fecha_entrada_onchange(this, iSeqRow) });
  $('#id_sc_field_fecha_salida' + iSeqRow).bind('change', function() { sc_form_hotel_checkin_fecha_salida_onchange(this, iSeqRow) });
  $('#id_sc_field_reserva_id' + iSeqRow).bind('blur', function() { sc_form_hotel_checkin_reserva_id_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_form_hotel_checkin_reserva_id_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_hotel_checkin_reserva_id_onfocus(this, iSeqRow) });
  $('#id_sc_field_estado' + iSeqRow).bind('change', function() { sc_form_hotel_checkin_estado_onchange(this, iSeqRow) });
  $('#id_sc_field_usuario' + iSeqRow).bind('change', function() { sc_form_hotel_checkin_usuario_onchange(this, iSeqRow) });
  $('#id_sc_field_fecha_creacion' + iSeqRow).bind('change', function() { sc_form_hotel_checkin_fecha_creacion_onchange(this, iSeqRow) });
  $('#id_sc_field_fecha_creacion_hora' + iSeqRow).bind('change', function() { sc_form_hotel_checkin_fecha_creacion_hora_onchange(this, iSeqRow) });
  $('#id_sc_field_cant_noches' + iSeqRow).bind('blur', function() { sc_form_hotel_checkin_cant_noches_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_form_hotel_checkin_cant_noches_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_hotel_checkin_cant_noches_onfocus(this, iSeqRow) });
  $('#id_sc_field_observacion' + iSeqRow).bind('blur', function() { sc_form_hotel_checkin_observacion_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_form_hotel_checkin_observacion_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_hotel_checkin_observacion_onfocus(this, iSeqRow) });
  $('#id_sc_field_ch_seguro_hotel' + iSeqRow).bind('blur', function() { sc_form_hotel_checkin_ch_seguro_hotel_onblur(this, iSeqRow) })
                                             .bind('change', function() { sc_form_hotel_checkin_ch_seguro_hotel_onchange(this, iSeqRow) })
                                             .bind('focus', function() { sc_form_hotel_checkin_ch_seguro_hotel_onfocus(this, iSeqRow) });
  $('#id_sc_field_cant_adultos' + iSeqRow).bind('blur', function() { sc_form_hotel_checkin_cant_adultos_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_form_hotel_checkin_cant_adultos_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_hotel_checkin_cant_adultos_onfocus(this, iSeqRow) });
  $('#id_sc_field_cant_ninnos' + iSeqRow).bind('blur', function() { sc_form_hotel_checkin_cant_ninnos_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_form_hotel_checkin_cant_ninnos_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_hotel_checkin_cant_ninnos_onfocus(this, iSeqRow) });
  $('#id_sc_field_tiene_grupo' + iSeqRow).bind('blur', function() { sc_form_hotel_checkin_tiene_grupo_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_form_hotel_checkin_tiene_grupo_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_hotel_checkin_tiene_grupo_onfocus(this, iSeqRow) });
  $('#id_sc_field_serial' + iSeqRow).bind('blur', function() { sc_form_hotel_checkin_serial_onblur(this, iSeqRow) })
                                    .bind('change', function() { sc_form_hotel_checkin_serial_onchange(this, iSeqRow) })
                                    .bind('focus', function() { sc_form_hotel_checkin_serial_onfocus(this, iSeqRow) });
  $('#id_sc_field_centro_costo' + iSeqRow).bind('change', function() { sc_form_hotel_checkin_centro_costo_onchange(this, iSeqRow) });
  $('#id_sc_field_codigo_tra' + iSeqRow).bind('change', function() { sc_form_hotel_checkin_codigo_tra_onchange(this, iSeqRow) });
  $('#id_sc_field_salida_mismo_dia' + iSeqRow).bind('blur', function() { sc_form_hotel_checkin_salida_mismo_dia_onblur(this, iSeqRow) })
                                              .bind('change', function() { sc_form_hotel_checkin_salida_mismo_dia_onchange(this, iSeqRow) })
                                              .bind('focus', function() { sc_form_hotel_checkin_salida_mismo_dia_onfocus(this, iSeqRow) });
  $('#id_sc_field_accion_habit' + iSeqRow).bind('blur', function() { sc_form_hotel_checkin_accion_habit_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_form_hotel_checkin_accion_habit_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_hotel_checkin_accion_habit_onfocus(this, iSeqRow) });
  $('#id_sc_field_anticipos_dt' + iSeqRow).bind('blur', function() { sc_form_hotel_checkin_anticipos_dt_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_form_hotel_checkin_anticipos_dt_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_hotel_checkin_anticipos_dt_onfocus(this, iSeqRow) });
  $('#id_sc_field_boton_dividir_habit' + iSeqRow).bind('blur', function() { sc_form_hotel_checkin_boton_dividir_habit_onblur(this, iSeqRow) })
                                                 .bind('change', function() { sc_form_hotel_checkin_boton_dividir_habit_onchange(this, iSeqRow) })
                                                 .bind('focus', function() { sc_form_hotel_checkin_boton_dividir_habit_onfocus(this, iSeqRow) });
  $('#id_sc_field_boton_insertar_anticipo' + iSeqRow).bind('blur', function() { sc_form_hotel_checkin_boton_insertar_anticipo_onblur(this, iSeqRow) })
                                                     .bind('change', function() { sc_form_hotel_checkin_boton_insertar_anticipo_onchange(this, iSeqRow) })
                                                     .bind('focus', function() { sc_form_hotel_checkin_boton_insertar_anticipo_onfocus(this, iSeqRow) });
  $('#id_sc_field_boton_insertar_cons' + iSeqRow).bind('blur', function() { sc_form_hotel_checkin_boton_insertar_cons_onblur(this, iSeqRow) })
                                                 .bind('change', function() { sc_form_hotel_checkin_boton_insertar_cons_onchange(this, iSeqRow) })
                                                 .bind('focus', function() { sc_form_hotel_checkin_boton_insertar_cons_onfocus(this, iSeqRow) });
  $('#id_sc_field_boton_insertar_habit' + iSeqRow).bind('blur', function() { sc_form_hotel_checkin_boton_insertar_habit_onblur(this, iSeqRow) })
                                                  .bind('change', function() { sc_form_hotel_checkin_boton_insertar_habit_onchange(this, iSeqRow) })
                                                  .bind('focus', function() { sc_form_hotel_checkin_boton_insertar_habit_onfocus(this, iSeqRow) });
  $('#id_sc_field_ch_habitacion_id' + iSeqRow).bind('blur', function() { sc_form_hotel_checkin_ch_habitacion_id_onblur(this, iSeqRow) })
                                              .bind('change', function() { sc_form_hotel_checkin_ch_habitacion_id_onchange(this, iSeqRow) })
                                              .bind('focus', function() { sc_form_hotel_checkin_ch_habitacion_id_onfocus(this, iSeqRow) });
  $('#id_sc_field_ch_persona_adicional' + iSeqRow).bind('blur', function() { sc_form_hotel_checkin_ch_persona_adicional_onblur(this, iSeqRow) })
                                                  .bind('change', function() { sc_form_hotel_checkin_ch_persona_adicional_onchange(this, iSeqRow) })
                                                  .bind('click', function() { sc_form_hotel_checkin_ch_persona_adicional_onclick(this, iSeqRow) })
                                                  .bind('focus', function() { sc_form_hotel_checkin_ch_persona_adicional_onfocus(this, iSeqRow) });
  $('#id_sc_field_ch_tarifa_habitacion' + iSeqRow).bind('blur', function() { sc_form_hotel_checkin_ch_tarifa_habitacion_onblur(this, iSeqRow) })
                                                  .bind('change', function() { sc_form_hotel_checkin_ch_tarifa_habitacion_onchange(this, iSeqRow) })
                                                  .bind('focus', function() { sc_form_hotel_checkin_ch_tarifa_habitacion_onfocus(this, iSeqRow) });
  $('#id_sc_field_cl_direccion' + iSeqRow).bind('blur', function() { sc_form_hotel_checkin_cl_direccion_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_form_hotel_checkin_cl_direccion_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_hotel_checkin_cl_direccion_onfocus(this, iSeqRow) });
  $('#id_sc_field_cl_email' + iSeqRow).bind('blur', function() { sc_form_hotel_checkin_cl_email_onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_form_hotel_checkin_cl_email_onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_hotel_checkin_cl_email_onfocus(this, iSeqRow) });
  $('#id_sc_field_cl_nombre' + iSeqRow).bind('blur', function() { sc_form_hotel_checkin_cl_nombre_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_form_hotel_checkin_cl_nombre_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_hotel_checkin_cl_nombre_onfocus(this, iSeqRow) });
  $('#id_sc_field_cl_telefono' + iSeqRow).bind('blur', function() { sc_form_hotel_checkin_cl_telefono_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_form_hotel_checkin_cl_telefono_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_hotel_checkin_cl_telefono_onfocus(this, iSeqRow) });
  $('#id_sc_field_cliente_factura' + iSeqRow).bind('blur', function() { sc_form_hotel_checkin_cliente_factura_onblur(this, iSeqRow) })
                                             .bind('change', function() { sc_form_hotel_checkin_cliente_factura_onchange(this, iSeqRow) })
                                             .bind('focus', function() { sc_form_hotel_checkin_cliente_factura_onfocus(this, iSeqRow) });
  $('#id_sc_field_cons_articulo' + iSeqRow).bind('blur', function() { sc_form_hotel_checkin_cons_articulo_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_form_hotel_checkin_cons_articulo_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_form_hotel_checkin_cons_articulo_onfocus(this, iSeqRow) });
  $('#id_sc_field_cons_cantidad' + iSeqRow).bind('blur', function() { sc_form_hotel_checkin_cons_cantidad_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_form_hotel_checkin_cons_cantidad_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_form_hotel_checkin_cons_cantidad_onfocus(this, iSeqRow) });
  $('#id_sc_field_cons_habitacion' + iSeqRow).bind('blur', function() { sc_form_hotel_checkin_cons_habitacion_onblur(this, iSeqRow) })
                                             .bind('change', function() { sc_form_hotel_checkin_cons_habitacion_onchange(this, iSeqRow) })
                                             .bind('focus', function() { sc_form_hotel_checkin_cons_habitacion_onfocus(this, iSeqRow) });
  $('#id_sc_field_cons_serv' + iSeqRow).bind('blur', function() { sc_form_hotel_checkin_cons_serv_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_form_hotel_checkin_cons_serv_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_hotel_checkin_cons_serv_onfocus(this, iSeqRow) });
  $('#id_sc_field_consu_fecha' + iSeqRow).bind('blur', function() { sc_form_hotel_checkin_consu_fecha_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_form_hotel_checkin_consu_fecha_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_hotel_checkin_consu_fecha_onfocus(this, iSeqRow) });
  $('#id_sc_field_cta_banco' + iSeqRow).bind('blur', function() { sc_form_hotel_checkin_cta_banco_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_form_hotel_checkin_cta_banco_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_hotel_checkin_cta_banco_onfocus(this, iSeqRow) });
  $('#id_sc_field_dt_acompannantes' + iSeqRow).bind('blur', function() { sc_form_hotel_checkin_dt_acompannantes_onblur(this, iSeqRow) })
                                              .bind('change', function() { sc_form_hotel_checkin_dt_acompannantes_onchange(this, iSeqRow) })
                                              .bind('focus', function() { sc_form_hotel_checkin_dt_acompannantes_onfocus(this, iSeqRow) });
  $('#id_sc_field_dt_consumos' + iSeqRow).bind('blur', function() { sc_form_hotel_checkin_dt_consumos_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_form_hotel_checkin_dt_consumos_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_hotel_checkin_dt_consumos_onfocus(this, iSeqRow) });
  $('#id_sc_field_dt_habit' + iSeqRow).bind('blur', function() { sc_form_hotel_checkin_dt_habit_onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_form_hotel_checkin_dt_habit_onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_hotel_checkin_dt_habit_onfocus(this, iSeqRow) });
  $('#id_sc_field_dt_objetos_valor' + iSeqRow).bind('blur', function() { sc_form_hotel_checkin_dt_objetos_valor_onblur(this, iSeqRow) })
                                              .bind('change', function() { sc_form_hotel_checkin_dt_objetos_valor_onchange(this, iSeqRow) })
                                              .bind('focus', function() { sc_form_hotel_checkin_dt_objetos_valor_onfocus(this, iSeqRow) });
  $('#id_sc_field_fec_ing' + iSeqRow).bind('blur', function() { sc_form_hotel_checkin_fec_ing_onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_form_hotel_checkin_fec_ing_onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_hotel_checkin_fec_ing_onfocus(this, iSeqRow) });
  $('#id_sc_field_fechas_horas' + iSeqRow).bind('blur', function() { sc_form_hotel_checkin_fechas_horas_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_form_hotel_checkin_fechas_horas_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_hotel_checkin_fechas_horas_onfocus(this, iSeqRow) });
  $('#id_sc_field_habit_dividir' + iSeqRow).bind('blur', function() { sc_form_hotel_checkin_habit_dividir_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_form_hotel_checkin_habit_dividir_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_form_hotel_checkin_habit_dividir_onfocus(this, iSeqRow) });
  $('#id_sc_field_habit_principal' + iSeqRow).bind('blur', function() { sc_form_hotel_checkin_habit_principal_onblur(this, iSeqRow) })
                                             .bind('change', function() { sc_form_hotel_checkin_habit_principal_onchange(this, iSeqRow) })
                                             .bind('focus', function() { sc_form_hotel_checkin_habit_principal_onfocus(this, iSeqRow) });
  $('#id_sc_field_habitaciones' + iSeqRow).bind('blur', function() { sc_form_hotel_checkin_habitaciones_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_form_hotel_checkin_habitaciones_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_hotel_checkin_habitaciones_onfocus(this, iSeqRow) });
  $('#id_sc_field_medio_bco' + iSeqRow).bind('blur', function() { sc_form_hotel_checkin_medio_bco_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_form_hotel_checkin_medio_bco_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_hotel_checkin_medio_bco_onfocus(this, iSeqRow) });
  $('#id_sc_field_medio_ope' + iSeqRow).bind('blur', function() { sc_form_hotel_checkin_medio_ope_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_form_hotel_checkin_medio_ope_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_hotel_checkin_medio_ope_onfocus(this, iSeqRow) });
  $('#id_sc_field_mix_efec' + iSeqRow).bind('blur', function() { sc_form_hotel_checkin_mix_efec_onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_form_hotel_checkin_mix_efec_onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_hotel_checkin_mix_efec_onfocus(this, iSeqRow) });
  $('#id_sc_field_noche_cantidad' + iSeqRow).bind('blur', function() { sc_form_hotel_checkin_noche_cantidad_onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_form_hotel_checkin_noche_cantidad_onchange(this, iSeqRow) })
                                            .bind('focus', function() { sc_form_hotel_checkin_noche_cantidad_onfocus(this, iSeqRow) });
  $('#id_sc_field_recibo' + iSeqRow).bind('blur', function() { sc_form_hotel_checkin_recibo_onblur(this, iSeqRow) })
                                    .bind('change', function() { sc_form_hotel_checkin_recibo_onchange(this, iSeqRow) })
                                    .bind('focus', function() { sc_form_hotel_checkin_recibo_onfocus(this, iSeqRow) });
  $('#id_sc_field_restaurante_id' + iSeqRow).bind('blur', function() { sc_form_hotel_checkin_restaurante_id_onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_form_hotel_checkin_restaurante_id_onchange(this, iSeqRow) })
                                            .bind('focus', function() { sc_form_hotel_checkin_restaurante_id_onfocus(this, iSeqRow) });
  $('#id_sc_field_tarifa_persona_adic' + iSeqRow).bind('blur', function() { sc_form_hotel_checkin_tarifa_persona_adic_onblur(this, iSeqRow) })
                                                 .bind('change', function() { sc_form_hotel_checkin_tarifa_persona_adic_onchange(this, iSeqRow) })
                                                 .bind('focus', function() { sc_form_hotel_checkin_tarifa_persona_adic_onfocus(this, iSeqRow) });
  $('#id_sc_field_tipo_ingreso' + iSeqRow).bind('blur', function() { sc_form_hotel_checkin_tipo_ingreso_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_form_hotel_checkin_tipo_ingreso_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_hotel_checkin_tipo_ingreso_onfocus(this, iSeqRow) });
  $('#id_sc_field_total_anticipos' + iSeqRow).bind('blur', function() { sc_form_hotel_checkin_total_anticipos_onblur(this, iSeqRow) })
                                             .bind('change', function() { sc_form_hotel_checkin_total_anticipos_onchange(this, iSeqRow) })
                                             .bind('focus', function() { sc_form_hotel_checkin_total_anticipos_onfocus(this, iSeqRow) });
  $('#id_sc_field_total_consumo' + iSeqRow).bind('blur', function() { sc_form_hotel_checkin_total_consumo_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_form_hotel_checkin_total_consumo_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_form_hotel_checkin_total_consumo_onfocus(this, iSeqRow) });
  $('#id_sc_field_total_consumo_facturado' + iSeqRow).bind('blur', function() { sc_form_hotel_checkin_total_consumo_facturado_onblur(this, iSeqRow) })
                                                     .bind('change', function() { sc_form_hotel_checkin_total_consumo_facturado_onchange(this, iSeqRow) })
                                                     .bind('focus', function() { sc_form_hotel_checkin_total_consumo_facturado_onfocus(this, iSeqRow) });
  $('#id_sc_field_total_consumo_pendiente' + iSeqRow).bind('blur', function() { sc_form_hotel_checkin_total_consumo_pendiente_onblur(this, iSeqRow) })
                                                     .bind('change', function() { sc_form_hotel_checkin_total_consumo_pendiente_onchange(this, iSeqRow) })
                                                     .bind('focus', function() { sc_form_hotel_checkin_total_consumo_pendiente_onfocus(this, iSeqRow) });
  $('#id_sc_field_total_restaurante' + iSeqRow).bind('blur', function() { sc_form_hotel_checkin_total_restaurante_onblur(this, iSeqRow) })
                                               .bind('change', function() { sc_form_hotel_checkin_total_restaurante_onchange(this, iSeqRow) })
                                               .bind('focus', function() { sc_form_hotel_checkin_total_restaurante_onfocus(this, iSeqRow) });
  $('#id_sc_field_totales_dt' + iSeqRow).bind('blur', function() { sc_form_hotel_checkin_totales_dt_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_form_hotel_checkin_totales_dt_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_hotel_checkin_totales_dt_onfocus(this, iSeqRow) });
  $('#id_sc_field_valor_anti' + iSeqRow).bind('blur', function() { sc_form_hotel_checkin_valor_anti_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_form_hotel_checkin_valor_anti_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_hotel_checkin_valor_anti_onfocus(this, iSeqRow) });
  $('.sc-ui-checkbox-ch_seguro_hotel' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-checkbox-tiene_grupo' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-checkbox-salida_mismo_dia' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-checkbox-habit_principal' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-checkbox-ch_persona_adicional' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
} // scJQEventsAdd

function sc_form_hotel_checkin_id_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_hotel_checkin_cliente_id_onblur(oThis, iSeqRow) {
  do_ajax_form_hotel_checkin_validate_cliente_id();
  scCssBlur(oThis);
}

function sc_form_hotel_checkin_cliente_id_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_form_hotel_checkin_event_cliente_id_onchange();
}

function sc_form_hotel_checkin_cliente_id_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_form_hotel_checkin_client_factura_id_onblur(oThis, iSeqRow) {
  do_ajax_form_hotel_checkin_validate_client_factura_id();
  scCssBlur(oThis);
}

function sc_form_hotel_checkin_client_factura_id_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_hotel_checkin_client_factura_id_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_form_hotel_checkin_ciudad_origen_id_onblur(oThis, iSeqRow) {
  do_ajax_form_hotel_checkin_validate_ciudad_origen_id();
  scCssBlur(oThis);
}

function sc_form_hotel_checkin_ciudad_origen_id_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_hotel_checkin_ciudad_origen_id_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_form_hotel_checkin_ciudad_destino_id_onblur(oThis, iSeqRow) {
  do_ajax_form_hotel_checkin_validate_ciudad_destino_id();
  scCssBlur(oThis);
}

function sc_form_hotel_checkin_ciudad_destino_id_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_hotel_checkin_ciudad_destino_id_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_form_hotel_checkin_pais_origen_id_onblur(oThis, iSeqRow) {
  do_ajax_form_hotel_checkin_validate_pais_origen_id();
  scCssBlur(oThis);
}

function sc_form_hotel_checkin_pais_origen_id_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_hotel_checkin_pais_origen_id_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_form_hotel_checkin_pais_destino_id_onblur(oThis, iSeqRow) {
  do_ajax_form_hotel_checkin_validate_pais_destino_id();
  scCssBlur(oThis);
}

function sc_form_hotel_checkin_pais_destino_id_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_hotel_checkin_pais_destino_id_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_form_hotel_checkin_proposito_viaje_onblur(oThis, iSeqRow) {
  do_ajax_form_hotel_checkin_validate_proposito_viaje();
  scCssBlur(oThis);
}

function sc_form_hotel_checkin_proposito_viaje_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_hotel_checkin_proposito_viaje_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_hotel_checkin_cant_maletas_onblur(oThis, iSeqRow) {
  do_ajax_form_hotel_checkin_validate_cant_maletas();
  scCssBlur(oThis);
}

function sc_form_hotel_checkin_cant_maletas_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_hotel_checkin_cant_maletas_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_hotel_checkin_placa_veh_onblur(oThis, iSeqRow) {
  do_ajax_form_hotel_checkin_validate_placa_veh();
  scCssBlur(oThis);
}

function sc_form_hotel_checkin_placa_veh_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_hotel_checkin_placa_veh_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_hotel_checkin_fecha_entrada_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_hotel_checkin_fecha_salida_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_hotel_checkin_reserva_id_onblur(oThis, iSeqRow) {
  do_ajax_form_hotel_checkin_validate_reserva_id();
  scCssBlur(oThis);
}

function sc_form_hotel_checkin_reserva_id_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_form_hotel_checkin_event_reserva_id_onchange();
}

function sc_form_hotel_checkin_reserva_id_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_hotel_checkin_estado_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_hotel_checkin_usuario_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_hotel_checkin_fecha_creacion_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_hotel_checkin_fecha_creacion_hora_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_hotel_checkin_cant_noches_onblur(oThis, iSeqRow) {
  do_ajax_form_hotel_checkin_validate_cant_noches();
  scCssBlur(oThis);
}

function sc_form_hotel_checkin_cant_noches_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_hotel_checkin_cant_noches_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_hotel_checkin_observacion_onblur(oThis, iSeqRow) {
  do_ajax_form_hotel_checkin_validate_observacion();
  scCssBlur(oThis);
}

function sc_form_hotel_checkin_observacion_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_hotel_checkin_observacion_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_hotel_checkin_ch_seguro_hotel_onblur(oThis, iSeqRow) {
  do_ajax_form_hotel_checkin_validate_ch_seguro_hotel();
  scCssBlur(oThis);
}

function sc_form_hotel_checkin_ch_seguro_hotel_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_form_hotel_checkin_event_ch_seguro_hotel_onchange();
}

function sc_form_hotel_checkin_ch_seguro_hotel_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_hotel_checkin_cant_adultos_onblur(oThis, iSeqRow) {
  do_ajax_form_hotel_checkin_validate_cant_adultos();
  scCssBlur(oThis);
}

function sc_form_hotel_checkin_cant_adultos_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_hotel_checkin_cant_adultos_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_hotel_checkin_cant_ninnos_onblur(oThis, iSeqRow) {
  do_ajax_form_hotel_checkin_validate_cant_ninnos();
  scCssBlur(oThis);
}

function sc_form_hotel_checkin_cant_ninnos_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_hotel_checkin_cant_ninnos_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_hotel_checkin_tiene_grupo_onblur(oThis, iSeqRow) {
  do_ajax_form_hotel_checkin_validate_tiene_grupo();
  scCssBlur(oThis);
}

function sc_form_hotel_checkin_tiene_grupo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_hotel_checkin_tiene_grupo_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_hotel_checkin_serial_onblur(oThis, iSeqRow) {
  do_ajax_form_hotel_checkin_validate_serial();
  scCssBlur(oThis);
}

function sc_form_hotel_checkin_serial_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_hotel_checkin_serial_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_hotel_checkin_centro_costo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_hotel_checkin_codigo_tra_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_hotel_checkin_salida_mismo_dia_onblur(oThis, iSeqRow) {
  do_ajax_form_hotel_checkin_validate_salida_mismo_dia();
  scCssBlur(oThis);
}

function sc_form_hotel_checkin_salida_mismo_dia_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_hotel_checkin_salida_mismo_dia_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_hotel_checkin_accion_habit_onblur(oThis, iSeqRow) {
  do_ajax_form_hotel_checkin_validate_accion_habit();
  scCssBlur(oThis);
}

function sc_form_hotel_checkin_accion_habit_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_form_hotel_checkin_event_accion_habit_onchange();
}

function sc_form_hotel_checkin_accion_habit_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_hotel_checkin_anticipos_dt_onblur(oThis, iSeqRow) {
  do_ajax_form_hotel_checkin_validate_anticipos_dt();
  scCssBlur(oThis);
}

function sc_form_hotel_checkin_anticipos_dt_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_hotel_checkin_anticipos_dt_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_hotel_checkin_boton_dividir_habit_onblur(oThis, iSeqRow) {
  do_ajax_form_hotel_checkin_validate_boton_dividir_habit();
  scCssBlur(oThis);
}

function sc_form_hotel_checkin_boton_dividir_habit_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_hotel_checkin_boton_dividir_habit_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_hotel_checkin_boton_insertar_anticipo_onblur(oThis, iSeqRow) {
  do_ajax_form_hotel_checkin_validate_boton_insertar_anticipo();
  scCssBlur(oThis);
}

function sc_form_hotel_checkin_boton_insertar_anticipo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_hotel_checkin_boton_insertar_anticipo_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_hotel_checkin_boton_insertar_cons_onblur(oThis, iSeqRow) {
  do_ajax_form_hotel_checkin_validate_boton_insertar_cons();
  scCssBlur(oThis);
}

function sc_form_hotel_checkin_boton_insertar_cons_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_hotel_checkin_boton_insertar_cons_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_hotel_checkin_boton_insertar_habit_onblur(oThis, iSeqRow) {
  do_ajax_form_hotel_checkin_validate_boton_insertar_habit();
  scCssBlur(oThis);
}

function sc_form_hotel_checkin_boton_insertar_habit_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_hotel_checkin_boton_insertar_habit_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_hotel_checkin_ch_habitacion_id_onblur(oThis, iSeqRow) {
  do_ajax_form_hotel_checkin_validate_ch_habitacion_id();
  scCssBlur(oThis);
}

function sc_form_hotel_checkin_ch_habitacion_id_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_hotel_checkin_ch_habitacion_id_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_hotel_checkin_ch_persona_adicional_onblur(oThis, iSeqRow) {
  do_ajax_form_hotel_checkin_validate_ch_persona_adicional();
  scCssBlur(oThis);
}

function sc_form_hotel_checkin_ch_persona_adicional_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_hotel_checkin_ch_persona_adicional_onclick(oThis, iSeqRow) {
  do_ajax_form_hotel_checkin_event_ch_persona_adicional_onclick();
}

function sc_form_hotel_checkin_ch_persona_adicional_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_hotel_checkin_ch_tarifa_habitacion_onblur(oThis, iSeqRow) {
  do_ajax_form_hotel_checkin_validate_ch_tarifa_habitacion();
  scCssBlur(oThis);
}

function sc_form_hotel_checkin_ch_tarifa_habitacion_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_hotel_checkin_ch_tarifa_habitacion_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_hotel_checkin_cl_direccion_onblur(oThis, iSeqRow) {
  do_ajax_form_hotel_checkin_validate_cl_direccion();
  scCssBlur(oThis);
}

function sc_form_hotel_checkin_cl_direccion_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_hotel_checkin_cl_direccion_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_hotel_checkin_cl_email_onblur(oThis, iSeqRow) {
  do_ajax_form_hotel_checkin_validate_cl_email();
  scCssBlur(oThis);
}

function sc_form_hotel_checkin_cl_email_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_hotel_checkin_cl_email_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_hotel_checkin_cl_nombre_onblur(oThis, iSeqRow) {
  do_ajax_form_hotel_checkin_validate_cl_nombre();
  scCssBlur(oThis);
}

function sc_form_hotel_checkin_cl_nombre_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_hotel_checkin_cl_nombre_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_hotel_checkin_cl_telefono_onblur(oThis, iSeqRow) {
  do_ajax_form_hotel_checkin_validate_cl_telefono();
  scCssBlur(oThis);
}

function sc_form_hotel_checkin_cl_telefono_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_hotel_checkin_cl_telefono_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_hotel_checkin_cliente_factura_onblur(oThis, iSeqRow) {
  do_ajax_form_hotel_checkin_validate_cliente_factura();
  scCssBlur(oThis);
}

function sc_form_hotel_checkin_cliente_factura_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_hotel_checkin_cliente_factura_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_hotel_checkin_cons_articulo_onblur(oThis, iSeqRow) {
  do_ajax_form_hotel_checkin_validate_cons_articulo();
  scCssBlur(oThis);
}

function sc_form_hotel_checkin_cons_articulo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_hotel_checkin_cons_articulo_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_form_hotel_checkin_cons_cantidad_onblur(oThis, iSeqRow) {
  do_ajax_form_hotel_checkin_validate_cons_cantidad();
  scCssBlur(oThis);
}

function sc_form_hotel_checkin_cons_cantidad_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_hotel_checkin_cons_cantidad_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_hotel_checkin_cons_habitacion_onblur(oThis, iSeqRow) {
  do_ajax_form_hotel_checkin_validate_cons_habitacion();
  scCssBlur(oThis);
}

function sc_form_hotel_checkin_cons_habitacion_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_hotel_checkin_cons_habitacion_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_hotel_checkin_cons_serv_onblur(oThis, iSeqRow) {
  do_ajax_form_hotel_checkin_validate_cons_serv();
  scCssBlur(oThis);
}

function sc_form_hotel_checkin_cons_serv_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_hotel_checkin_cons_serv_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_hotel_checkin_consu_fecha_onblur(oThis, iSeqRow) {
  do_ajax_form_hotel_checkin_validate_consu_fecha();
  scCssBlur(oThis);
}

function sc_form_hotel_checkin_consu_fecha_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_form_hotel_checkin_event_consu_fecha_onchange();
}

function sc_form_hotel_checkin_consu_fecha_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_hotel_checkin_cta_banco_onblur(oThis, iSeqRow) {
  do_ajax_form_hotel_checkin_validate_cta_banco();
  scCssBlur(oThis);
}

function sc_form_hotel_checkin_cta_banco_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_hotel_checkin_cta_banco_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_form_hotel_checkin_dt_acompannantes_onblur(oThis, iSeqRow) {
  do_ajax_form_hotel_checkin_validate_dt_acompannantes();
  scCssBlur(oThis);
}

function sc_form_hotel_checkin_dt_acompannantes_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_hotel_checkin_dt_acompannantes_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_hotel_checkin_dt_consumos_onblur(oThis, iSeqRow) {
  do_ajax_form_hotel_checkin_validate_dt_consumos();
  scCssBlur(oThis);
}

function sc_form_hotel_checkin_dt_consumos_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_hotel_checkin_dt_consumos_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_hotel_checkin_dt_habit_onblur(oThis, iSeqRow) {
  do_ajax_form_hotel_checkin_validate_dt_habit();
  scCssBlur(oThis);
}

function sc_form_hotel_checkin_dt_habit_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_hotel_checkin_dt_habit_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_hotel_checkin_dt_objetos_valor_onblur(oThis, iSeqRow) {
  do_ajax_form_hotel_checkin_validate_dt_objetos_valor();
  scCssBlur(oThis);
}

function sc_form_hotel_checkin_dt_objetos_valor_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_hotel_checkin_dt_objetos_valor_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_hotel_checkin_fec_ing_onblur(oThis, iSeqRow) {
  do_ajax_form_hotel_checkin_validate_fec_ing();
  scCssBlur(oThis);
}

function sc_form_hotel_checkin_fec_ing_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_form_hotel_checkin_event_fec_ing_onchange();
}

function sc_form_hotel_checkin_fec_ing_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_hotel_checkin_fechas_horas_onblur(oThis, iSeqRow) {
  do_ajax_form_hotel_checkin_validate_fechas_horas();
  scCssBlur(oThis);
}

function sc_form_hotel_checkin_fechas_horas_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_form_hotel_checkin_event_fechas_horas_onchange();
}

function sc_form_hotel_checkin_fechas_horas_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_hotel_checkin_habit_dividir_onblur(oThis, iSeqRow) {
  do_ajax_form_hotel_checkin_validate_habit_dividir();
  scCssBlur(oThis);
}

function sc_form_hotel_checkin_habit_dividir_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_hotel_checkin_habit_dividir_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_hotel_checkin_habit_principal_onblur(oThis, iSeqRow) {
  do_ajax_form_hotel_checkin_validate_habit_principal();
  scCssBlur(oThis);
}

function sc_form_hotel_checkin_habit_principal_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_hotel_checkin_habit_principal_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_hotel_checkin_habitaciones_onblur(oThis, iSeqRow) {
  do_ajax_form_hotel_checkin_validate_habitaciones();
  scCssBlur(oThis);
}

function sc_form_hotel_checkin_habitaciones_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_hotel_checkin_habitaciones_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_hotel_checkin_medio_bco_onblur(oThis, iSeqRow) {
  do_ajax_form_hotel_checkin_validate_medio_bco();
  scCssBlur(oThis);
}

function sc_form_hotel_checkin_medio_bco_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_hotel_checkin_medio_bco_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_hotel_checkin_medio_ope_onblur(oThis, iSeqRow) {
  do_ajax_form_hotel_checkin_validate_medio_ope();
  scCssBlur(oThis);
}

function sc_form_hotel_checkin_medio_ope_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_hotel_checkin_medio_ope_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_hotel_checkin_mix_efec_onblur(oThis, iSeqRow) {
  do_ajax_form_hotel_checkin_validate_mix_efec();
  scCssBlur(oThis);
}

function sc_form_hotel_checkin_mix_efec_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_form_hotel_checkin_refresh_mix_efec();
}

function sc_form_hotel_checkin_mix_efec_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_hotel_checkin_noche_cantidad_onblur(oThis, iSeqRow) {
  do_ajax_form_hotel_checkin_validate_noche_cantidad();
  scCssBlur(oThis);
}

function sc_form_hotel_checkin_noche_cantidad_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_hotel_checkin_noche_cantidad_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_hotel_checkin_recibo_onblur(oThis, iSeqRow) {
  do_ajax_form_hotel_checkin_validate_recibo();
  scCssBlur(oThis);
}

function sc_form_hotel_checkin_recibo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_hotel_checkin_recibo_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_hotel_checkin_restaurante_id_onblur(oThis, iSeqRow) {
  do_ajax_form_hotel_checkin_validate_restaurante_id();
  scCssBlur(oThis);
}

function sc_form_hotel_checkin_restaurante_id_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_hotel_checkin_restaurante_id_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_hotel_checkin_tarifa_persona_adic_onblur(oThis, iSeqRow) {
  do_ajax_form_hotel_checkin_validate_tarifa_persona_adic();
  scCssBlur(oThis);
}

function sc_form_hotel_checkin_tarifa_persona_adic_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_hotel_checkin_tarifa_persona_adic_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_hotel_checkin_tipo_ingreso_onblur(oThis, iSeqRow) {
  do_ajax_form_hotel_checkin_validate_tipo_ingreso();
  scCssBlur(oThis);
}

function sc_form_hotel_checkin_tipo_ingreso_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_form_hotel_checkin_event_tipo_ingreso_onchange();
}

function sc_form_hotel_checkin_tipo_ingreso_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_hotel_checkin_total_anticipos_onblur(oThis, iSeqRow) {
  do_ajax_form_hotel_checkin_validate_total_anticipos();
  scCssBlur(oThis);
}

function sc_form_hotel_checkin_total_anticipos_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_hotel_checkin_total_anticipos_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_hotel_checkin_total_consumo_onblur(oThis, iSeqRow) {
  do_ajax_form_hotel_checkin_validate_total_consumo();
  scCssBlur(oThis);
}

function sc_form_hotel_checkin_total_consumo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_hotel_checkin_total_consumo_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_hotel_checkin_total_consumo_facturado_onblur(oThis, iSeqRow) {
  do_ajax_form_hotel_checkin_validate_total_consumo_facturado();
  scCssBlur(oThis);
}

function sc_form_hotel_checkin_total_consumo_facturado_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_hotel_checkin_total_consumo_facturado_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_hotel_checkin_total_consumo_pendiente_onblur(oThis, iSeqRow) {
  do_ajax_form_hotel_checkin_validate_total_consumo_pendiente();
  scCssBlur(oThis);
}

function sc_form_hotel_checkin_total_consumo_pendiente_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_hotel_checkin_total_consumo_pendiente_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_hotel_checkin_total_restaurante_onblur(oThis, iSeqRow) {
  do_ajax_form_hotel_checkin_validate_total_restaurante();
  scCssBlur(oThis);
}

function sc_form_hotel_checkin_total_restaurante_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_hotel_checkin_total_restaurante_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_hotel_checkin_totales_dt_onblur(oThis, iSeqRow) {
  do_ajax_form_hotel_checkin_validate_totales_dt();
  scCssBlur(oThis);
}

function sc_form_hotel_checkin_totales_dt_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_hotel_checkin_totales_dt_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_hotel_checkin_valor_anti_onblur(oThis, iSeqRow) {
  do_ajax_form_hotel_checkin_validate_valor_anti();
  scCssBlur(oThis);
}

function sc_form_hotel_checkin_valor_anti_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_hotel_checkin_valor_anti_onfocus(oThis, iSeqRow) {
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
	if ("4" == page) {
		displayChange_page_4(status);
	}
	if ("5" == page) {
		displayChange_page_5(status);
	}
	if ("6" == page) {
		displayChange_page_6(status);
	}
	if ("7" == page) {
		displayChange_page_7(status);
	}
}

function displayChange_page_0(status) {
	displayChange_block("0", status);
	displayChange_block("1", status);
	displayChange_block("2", status);
	displayChange_block("3", status);
	displayChange_block("4", status);
}

function displayChange_page_1(status) {
	displayChange_block("5", status);
	displayChange_block("6", status);
}

function displayChange_page_2(status) {
	displayChange_block("7", status);
}

function displayChange_page_3(status) {
	displayChange_block("8", status);
}

function displayChange_page_4(status) {
	displayChange_block("9", status);
	displayChange_block("10", status);
}

function displayChange_page_5(status) {
	displayChange_block("11", status);
}

function displayChange_page_6(status) {
	displayChange_block("12", status);
	displayChange_block("13", status);
}

function displayChange_page_7(status) {
	displayChange_block("14", status);
	displayChange_block("15", status);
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
	if ("9" == block) {
		displayChange_block_9(status);
	}
	if ("10" == block) {
		displayChange_block_10(status);
	}
	if ("11" == block) {
		displayChange_block_11(status);
	}
	if ("12" == block) {
		displayChange_block_12(status);
	}
	if ("13" == block) {
		displayChange_block_13(status);
	}
	if ("14" == block) {
		displayChange_block_14(status);
	}
	if ("15" == block) {
		displayChange_block_15(status);
	}
}

function displayChange_block_0(status) {
	displayChange_field("serial", "", status);
	displayChange_field("reserva_id", "", status);
}

function displayChange_block_1(status) {
	displayChange_field("cliente_id", "", status);
	displayChange_field("cl_nombre", "", status);
	displayChange_field("cl_direccion", "", status);
	displayChange_field("cl_email", "", status);
	displayChange_field("cl_telefono", "", status);
	displayChange_field("client_factura_id", "", status);
}

function displayChange_block_2(status) {
	displayChange_field("fechas_horas", "", status);
	displayChange_field("cant_noches", "", status);
	displayChange_field("ch_seguro_hotel", "", status);
	displayChange_field("cant_adultos", "", status);
	displayChange_field("cant_ninnos", "", status);
	displayChange_field("tiene_grupo", "", status);
	displayChange_field("ch_tarifa_habitacion", "", status);
	displayChange_field("ch_habitacion_id", "", status);
	displayChange_field("salida_mismo_dia", "", status);
}

function displayChange_block_3(status) {
	displayChange_field("ciudad_origen_id", "", status);
	displayChange_field("pais_origen_id", "", status);
	displayChange_field("proposito_viaje", "", status);
	displayChange_field("ciudad_destino_id", "", status);
	displayChange_field("pais_destino_id", "", status);
	displayChange_field("cant_maletas", "", status);
	displayChange_field("placa_veh", "", status);
}

function displayChange_block_4(status) {
	displayChange_field("observacion", "", status);
}

function displayChange_block_5(status) {
	displayChange_field("accion_habit", "", status);
	displayChange_field("cons_serv", "", status);
	displayChange_field("habitaciones", "", status);
	displayChange_field("habit_principal", "", status);
	displayChange_field("habit_dividir", "", status);
	displayChange_field("noche_cantidad", "", status);
	displayChange_field("boton_insertar_habit", "", status);
	displayChange_field("boton_dividir_habit", "", status);
}

function displayChange_block_6(status) {
	displayChange_field("dt_habit", "", status);
}

function displayChange_block_7(status) {
	displayChange_field("dt_acompannantes", "", status);
}

function displayChange_block_8(status) {
	displayChange_field("dt_objetos_valor", "", status);
}

function displayChange_block_9(status) {
	displayChange_field("consu_fecha", "", status);
	displayChange_field("cons_habitacion", "", status);
	displayChange_field("ch_persona_adicional", "", status);
	displayChange_field("tarifa_persona_adic", "", status);
	displayChange_field("cons_articulo", "", status);
	displayChange_field("cons_cantidad", "", status);
	displayChange_field("boton_insertar_cons", "", status);
}

function displayChange_block_10(status) {
	displayChange_field("total_consumo", "", status);
	displayChange_field("total_consumo_facturado", "", status);
	displayChange_field("total_consumo_pendiente", "", status);
	displayChange_field("dt_consumos", "", status);
}

function displayChange_block_11(status) {
	displayChange_field("total_restaurante", "", status);
	displayChange_field("restaurante_id", "", status);
}

function displayChange_block_12(status) {
	displayChange_field("fec_ing", "", status);
	displayChange_field("tipo_ingreso", "", status);
	displayChange_field("valor_anti", "", status);
	displayChange_field("mix_efec", "", status);
	displayChange_field("medio_bco", "", status);
	displayChange_field("medio_ope", "", status);
	displayChange_field("recibo", "", status);
	displayChange_field("cta_banco", "", status);
	displayChange_field("boton_insertar_anticipo", "", status);
}

function displayChange_block_13(status) {
	displayChange_field("total_anticipos", "", status);
	displayChange_field("anticipos_dt", "", status);
}

function displayChange_block_14(status) {
	displayChange_field("cliente_factura", "", status);
}

function displayChange_block_15(status) {
	displayChange_field("totales_dt", "", status);
}

function displayChange_row(row, status) {
	displayChange_field_serial(row, status);
	displayChange_field_reserva_id(row, status);
	displayChange_field_cliente_id(row, status);
	displayChange_field_cl_nombre(row, status);
	displayChange_field_cl_direccion(row, status);
	displayChange_field_cl_email(row, status);
	displayChange_field_cl_telefono(row, status);
	displayChange_field_client_factura_id(row, status);
	displayChange_field_fechas_horas(row, status);
	displayChange_field_cant_noches(row, status);
	displayChange_field_ch_seguro_hotel(row, status);
	displayChange_field_cant_adultos(row, status);
	displayChange_field_cant_ninnos(row, status);
	displayChange_field_tiene_grupo(row, status);
	displayChange_field_ch_tarifa_habitacion(row, status);
	displayChange_field_ch_habitacion_id(row, status);
	displayChange_field_salida_mismo_dia(row, status);
	displayChange_field_ciudad_origen_id(row, status);
	displayChange_field_pais_origen_id(row, status);
	displayChange_field_proposito_viaje(row, status);
	displayChange_field_ciudad_destino_id(row, status);
	displayChange_field_pais_destino_id(row, status);
	displayChange_field_cant_maletas(row, status);
	displayChange_field_placa_veh(row, status);
	displayChange_field_observacion(row, status);
	displayChange_field_accion_habit(row, status);
	displayChange_field_cons_serv(row, status);
	displayChange_field_habitaciones(row, status);
	displayChange_field_habit_principal(row, status);
	displayChange_field_habit_dividir(row, status);
	displayChange_field_noche_cantidad(row, status);
	displayChange_field_boton_insertar_habit(row, status);
	displayChange_field_boton_dividir_habit(row, status);
	displayChange_field_dt_habit(row, status);
	displayChange_field_dt_acompannantes(row, status);
	displayChange_field_dt_objetos_valor(row, status);
	displayChange_field_consu_fecha(row, status);
	displayChange_field_cons_habitacion(row, status);
	displayChange_field_ch_persona_adicional(row, status);
	displayChange_field_tarifa_persona_adic(row, status);
	displayChange_field_cons_articulo(row, status);
	displayChange_field_cons_cantidad(row, status);
	displayChange_field_boton_insertar_cons(row, status);
	displayChange_field_total_consumo(row, status);
	displayChange_field_total_consumo_facturado(row, status);
	displayChange_field_total_consumo_pendiente(row, status);
	displayChange_field_dt_consumos(row, status);
	displayChange_field_total_restaurante(row, status);
	displayChange_field_restaurante_id(row, status);
	displayChange_field_fec_ing(row, status);
	displayChange_field_tipo_ingreso(row, status);
	displayChange_field_valor_anti(row, status);
	displayChange_field_mix_efec(row, status);
	displayChange_field_medio_bco(row, status);
	displayChange_field_medio_ope(row, status);
	displayChange_field_recibo(row, status);
	displayChange_field_cta_banco(row, status);
	displayChange_field_boton_insertar_anticipo(row, status);
	displayChange_field_total_anticipos(row, status);
	displayChange_field_anticipos_dt(row, status);
	displayChange_field_cliente_factura(row, status);
	displayChange_field_totales_dt(row, status);
}

function displayChange_field(field, row, status) {
	if ("serial" == field) {
		displayChange_field_serial(row, status);
	}
	if ("reserva_id" == field) {
		displayChange_field_reserva_id(row, status);
	}
	if ("cliente_id" == field) {
		displayChange_field_cliente_id(row, status);
	}
	if ("cl_nombre" == field) {
		displayChange_field_cl_nombre(row, status);
	}
	if ("cl_direccion" == field) {
		displayChange_field_cl_direccion(row, status);
	}
	if ("cl_email" == field) {
		displayChange_field_cl_email(row, status);
	}
	if ("cl_telefono" == field) {
		displayChange_field_cl_telefono(row, status);
	}
	if ("client_factura_id" == field) {
		displayChange_field_client_factura_id(row, status);
	}
	if ("fechas_horas" == field) {
		displayChange_field_fechas_horas(row, status);
	}
	if ("cant_noches" == field) {
		displayChange_field_cant_noches(row, status);
	}
	if ("ch_seguro_hotel" == field) {
		displayChange_field_ch_seguro_hotel(row, status);
	}
	if ("cant_adultos" == field) {
		displayChange_field_cant_adultos(row, status);
	}
	if ("cant_ninnos" == field) {
		displayChange_field_cant_ninnos(row, status);
	}
	if ("tiene_grupo" == field) {
		displayChange_field_tiene_grupo(row, status);
	}
	if ("ch_tarifa_habitacion" == field) {
		displayChange_field_ch_tarifa_habitacion(row, status);
	}
	if ("ch_habitacion_id" == field) {
		displayChange_field_ch_habitacion_id(row, status);
	}
	if ("salida_mismo_dia" == field) {
		displayChange_field_salida_mismo_dia(row, status);
	}
	if ("ciudad_origen_id" == field) {
		displayChange_field_ciudad_origen_id(row, status);
	}
	if ("pais_origen_id" == field) {
		displayChange_field_pais_origen_id(row, status);
	}
	if ("proposito_viaje" == field) {
		displayChange_field_proposito_viaje(row, status);
	}
	if ("ciudad_destino_id" == field) {
		displayChange_field_ciudad_destino_id(row, status);
	}
	if ("pais_destino_id" == field) {
		displayChange_field_pais_destino_id(row, status);
	}
	if ("cant_maletas" == field) {
		displayChange_field_cant_maletas(row, status);
	}
	if ("placa_veh" == field) {
		displayChange_field_placa_veh(row, status);
	}
	if ("observacion" == field) {
		displayChange_field_observacion(row, status);
	}
	if ("accion_habit" == field) {
		displayChange_field_accion_habit(row, status);
	}
	if ("cons_serv" == field) {
		displayChange_field_cons_serv(row, status);
	}
	if ("habitaciones" == field) {
		displayChange_field_habitaciones(row, status);
	}
	if ("habit_principal" == field) {
		displayChange_field_habit_principal(row, status);
	}
	if ("habit_dividir" == field) {
		displayChange_field_habit_dividir(row, status);
	}
	if ("noche_cantidad" == field) {
		displayChange_field_noche_cantidad(row, status);
	}
	if ("boton_insertar_habit" == field) {
		displayChange_field_boton_insertar_habit(row, status);
	}
	if ("boton_dividir_habit" == field) {
		displayChange_field_boton_dividir_habit(row, status);
	}
	if ("dt_habit" == field) {
		displayChange_field_dt_habit(row, status);
	}
	if ("dt_acompannantes" == field) {
		displayChange_field_dt_acompannantes(row, status);
	}
	if ("dt_objetos_valor" == field) {
		displayChange_field_dt_objetos_valor(row, status);
	}
	if ("consu_fecha" == field) {
		displayChange_field_consu_fecha(row, status);
	}
	if ("cons_habitacion" == field) {
		displayChange_field_cons_habitacion(row, status);
	}
	if ("ch_persona_adicional" == field) {
		displayChange_field_ch_persona_adicional(row, status);
	}
	if ("tarifa_persona_adic" == field) {
		displayChange_field_tarifa_persona_adic(row, status);
	}
	if ("cons_articulo" == field) {
		displayChange_field_cons_articulo(row, status);
	}
	if ("cons_cantidad" == field) {
		displayChange_field_cons_cantidad(row, status);
	}
	if ("boton_insertar_cons" == field) {
		displayChange_field_boton_insertar_cons(row, status);
	}
	if ("total_consumo" == field) {
		displayChange_field_total_consumo(row, status);
	}
	if ("total_consumo_facturado" == field) {
		displayChange_field_total_consumo_facturado(row, status);
	}
	if ("total_consumo_pendiente" == field) {
		displayChange_field_total_consumo_pendiente(row, status);
	}
	if ("dt_consumos" == field) {
		displayChange_field_dt_consumos(row, status);
	}
	if ("total_restaurante" == field) {
		displayChange_field_total_restaurante(row, status);
	}
	if ("restaurante_id" == field) {
		displayChange_field_restaurante_id(row, status);
	}
	if ("fec_ing" == field) {
		displayChange_field_fec_ing(row, status);
	}
	if ("tipo_ingreso" == field) {
		displayChange_field_tipo_ingreso(row, status);
	}
	if ("valor_anti" == field) {
		displayChange_field_valor_anti(row, status);
	}
	if ("mix_efec" == field) {
		displayChange_field_mix_efec(row, status);
	}
	if ("medio_bco" == field) {
		displayChange_field_medio_bco(row, status);
	}
	if ("medio_ope" == field) {
		displayChange_field_medio_ope(row, status);
	}
	if ("recibo" == field) {
		displayChange_field_recibo(row, status);
	}
	if ("cta_banco" == field) {
		displayChange_field_cta_banco(row, status);
	}
	if ("boton_insertar_anticipo" == field) {
		displayChange_field_boton_insertar_anticipo(row, status);
	}
	if ("total_anticipos" == field) {
		displayChange_field_total_anticipos(row, status);
	}
	if ("anticipos_dt" == field) {
		displayChange_field_anticipos_dt(row, status);
	}
	if ("cliente_factura" == field) {
		displayChange_field_cliente_factura(row, status);
	}
	if ("totales_dt" == field) {
		displayChange_field_totales_dt(row, status);
	}
}

function displayChange_field_serial(row, status) {
}

function displayChange_field_reserva_id(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_reserva_id__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_reserva_id" + row).select2("destroy");
		}
		scJQSelect2Add(row, "reserva_id");
	}
}

function displayChange_field_cliente_id(row, status) {
}

function displayChange_field_cl_nombre(row, status) {
}

function displayChange_field_cl_direccion(row, status) {
}

function displayChange_field_cl_email(row, status) {
}

function displayChange_field_cl_telefono(row, status) {
}

function displayChange_field_client_factura_id(row, status) {
}

function displayChange_field_fechas_horas(row, status) {
}

function displayChange_field_cant_noches(row, status) {
}

function displayChange_field_ch_seguro_hotel(row, status) {
}

function displayChange_field_cant_adultos(row, status) {
}

function displayChange_field_cant_ninnos(row, status) {
}

function displayChange_field_tiene_grupo(row, status) {
}

function displayChange_field_ch_tarifa_habitacion(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_ch_tarifa_habitacion__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_ch_tarifa_habitacion" + row).select2("destroy");
		}
		scJQSelect2Add(row, "ch_tarifa_habitacion");
	}
}

function displayChange_field_ch_habitacion_id(row, status) {
}

function displayChange_field_salida_mismo_dia(row, status) {
}

function displayChange_field_ciudad_origen_id(row, status) {
}

function displayChange_field_pais_origen_id(row, status) {
}

function displayChange_field_proposito_viaje(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_proposito_viaje__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_proposito_viaje" + row).select2("destroy");
		}
		scJQSelect2Add(row, "proposito_viaje");
	}
}

function displayChange_field_ciudad_destino_id(row, status) {
}

function displayChange_field_pais_destino_id(row, status) {
}

function displayChange_field_cant_maletas(row, status) {
}

function displayChange_field_placa_veh(row, status) {
}

function displayChange_field_observacion(row, status) {
}

function displayChange_field_accion_habit(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_accion_habit__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_accion_habit" + row).select2("destroy");
		}
		scJQSelect2Add(row, "accion_habit");
	}
}

function displayChange_field_cons_serv(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_cons_serv__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_cons_serv" + row).select2("destroy");
		}
		scJQSelect2Add(row, "cons_serv");
	}
}

function displayChange_field_habitaciones(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_habitaciones__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_habitaciones" + row).select2("destroy");
		}
		scJQSelect2Add(row, "habitaciones");
	}
}

function displayChange_field_habit_principal(row, status) {
}

function displayChange_field_habit_dividir(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_habit_dividir__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_habit_dividir" + row).select2("destroy");
		}
		scJQSelect2Add(row, "habit_dividir");
	}
}

function displayChange_field_noche_cantidad(row, status) {
}

function displayChange_field_boton_insertar_habit(row, status) {
}

function displayChange_field_boton_dividir_habit(row, status) {
}

function displayChange_field_dt_habit(row, status) {
	if ("on" == status && typeof $("#nmsc_iframe_liga_form_hotel_chekin_habitaciones")[0].contentWindow.scRecreateSelect2 === "function") {
		$("#nmsc_iframe_liga_form_hotel_chekin_habitaciones")[0].contentWindow.scRecreateSelect2();
	}
}

function displayChange_field_dt_acompannantes(row, status) {
	if ("on" == status && typeof $("#nmsc_iframe_liga_form_hotel_acampannantes")[0].contentWindow.scRecreateSelect2 === "function") {
		$("#nmsc_iframe_liga_form_hotel_acampannantes")[0].contentWindow.scRecreateSelect2();
	}
}

function displayChange_field_dt_objetos_valor(row, status) {
	if ("on" == status && typeof $("#nmsc_iframe_liga_form_hotel_objetos_valor")[0].contentWindow.scRecreateSelect2 === "function") {
		$("#nmsc_iframe_liga_form_hotel_objetos_valor")[0].contentWindow.scRecreateSelect2();
	}
}

function displayChange_field_consu_fecha(row, status) {
}

function displayChange_field_cons_habitacion(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_cons_habitacion__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_cons_habitacion" + row).select2("destroy");
		}
		scJQSelect2Add(row, "cons_habitacion");
	}
}

function displayChange_field_ch_persona_adicional(row, status) {
}

function displayChange_field_tarifa_persona_adic(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_tarifa_persona_adic__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_tarifa_persona_adic" + row).select2("destroy");
		}
		scJQSelect2Add(row, "tarifa_persona_adic");
	}
}

function displayChange_field_cons_articulo(row, status) {
}

function displayChange_field_cons_cantidad(row, status) {
}

function displayChange_field_boton_insertar_cons(row, status) {
}

function displayChange_field_total_consumo(row, status) {
}

function displayChange_field_total_consumo_facturado(row, status) {
}

function displayChange_field_total_consumo_pendiente(row, status) {
}

function displayChange_field_dt_consumos(row, status) {
	if ("on" == status && typeof $("#nmsc_iframe_liga_form_hotel_consumos")[0].contentWindow.scRecreateSelect2 === "function") {
		$("#nmsc_iframe_liga_form_hotel_consumos")[0].contentWindow.scRecreateSelect2();
	}
}

function displayChange_field_total_restaurante(row, status) {
}

function displayChange_field_restaurante_id(row, status) {
	if ("on" == status && typeof $("#nmsc_iframe_liga_grid_hotel_chekin_restaurante")[0].contentWindow.scRecreateSelect2 === "function") {
		$("#nmsc_iframe_liga_grid_hotel_chekin_restaurante")[0].contentWindow.scRecreateSelect2();
	}
}

function displayChange_field_fec_ing(row, status) {
}

function displayChange_field_tipo_ingreso(row, status) {
}

function displayChange_field_valor_anti(row, status) {
}

function displayChange_field_mix_efec(row, status) {
}

function displayChange_field_medio_bco(row, status) {
}

function displayChange_field_medio_ope(row, status) {
}

function displayChange_field_recibo(row, status) {
}

function displayChange_field_cta_banco(row, status) {
}

function displayChange_field_boton_insertar_anticipo(row, status) {
}

function displayChange_field_total_anticipos(row, status) {
}

function displayChange_field_anticipos_dt(row, status) {
	if ("on" == status && typeof $("#nmsc_iframe_liga_grid_hotel_anticipos")[0].contentWindow.scRecreateSelect2 === "function") {
		$("#nmsc_iframe_liga_grid_hotel_anticipos")[0].contentWindow.scRecreateSelect2();
	}
}

function displayChange_field_cliente_factura(row, status) {
}

function displayChange_field_totales_dt(row, status) {
	if ("on" == status && typeof $("#nmsc_iframe_liga_grid_hotel_checkin_totales")[0].contentWindow.scRecreateSelect2 === "function") {
		$("#nmsc_iframe_liga_grid_hotel_checkin_totales")[0].contentWindow.scRecreateSelect2();
	}
}

function scRecreateSelect2() {
	displayChange_field_reserva_id("all", "on");
	displayChange_field_ch_tarifa_habitacion("all", "on");
	displayChange_field_proposito_viaje("all", "on");
	displayChange_field_accion_habit("all", "on");
	displayChange_field_cons_serv("all", "on");
	displayChange_field_habitaciones("all", "on");
	displayChange_field_habit_dividir("all", "on");
	displayChange_field_cons_habitacion("all", "on");
	displayChange_field_tarifa_persona_adic("all", "on");
}
function scResetPagesDisplay() {
	$(".sc-form-page").show();
}

function scHidePage(pageNo) {
	$("#id_form_hotel_checkin_form" + pageNo).hide();
}

function scCheckNoPageSelected() {
	if (!$(".sc-form-page").filter(".scTabActive").filter(":visible").length) {
		var inactiveTabs = $(".sc-form-page").filter(".scTabInactive").filter(":visible");
		if (inactiveTabs.length) {
			var tabNo = $(inactiveTabs[0]).attr("id").substr(26);
		}
	}
}
var sc_jq_calendar_value = {};

function scJQCalendarAdd(iSeqRow) {
  $("#id_sc_field_consu_fecha" + iSeqRow).datepicker({
    beforeShow: function(input, inst) {
      var $oField = $(this),
          aParts  = $oField.val().split(" "),
          sTime   = "";
      sc_jq_calendar_value["#id_sc_field_consu_fecha" + iSeqRow] = $oField.val();
    },
    onClose: function(dateText, inst) {
      do_ajax_form_hotel_checkin_validate_consu_fecha(iSeqRow);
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
    dateFormat: "<?php echo $this->jqueryCalendarDtFormat("" . str_replace(array('/', 'aaaa', $_SESSION['scriptcase']['reg_conf']['date_sep']), array('', 'yyyy', ''), $this->field_config['consu_fecha']['date_format']) . "", "" . $_SESSION['scriptcase']['reg_conf']['date_sep'] . ""); ?>",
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
  $("#id_sc_field_fec_ing" + iSeqRow).datepicker({
    beforeShow: function(input, inst) {
      var $oField = $(this),
          aParts  = $oField.val().split(" "),
          sTime   = "";
      sc_jq_calendar_value["#id_sc_field_fec_ing" + iSeqRow] = $oField.val();
    },
    onClose: function(dateText, inst) {
      do_ajax_form_hotel_checkin_validate_fec_ing(iSeqRow);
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
    dateFormat: "<?php echo $this->jqueryCalendarDtFormat("" . str_replace(array('/', 'aaaa', $_SESSION['scriptcase']['reg_conf']['date_sep']), array('', 'yyyy', ''), $this->field_config['fec_ing']['date_format']) . "", "" . $_SESSION['scriptcase']['reg_conf']['date_sep'] . ""); ?>",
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
      do_ajax_form_hotel_checkin_validate_fecha_creacion(iSeqRow);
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
                         $(t).html("<a href=\"javascript:nm_mostra_doc('0', '"+rs2+"', 'form_hotel_checkin')\">"+$('#id_read_on_'+field+iSeqRow).text()+"</a>");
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
  if (null == specificField || "reserva_id" == specificField) {
    scJQSelect2Add_reserva_id(seqRow);
  }
  if (null == specificField || "ch_tarifa_habitacion" == specificField) {
    scJQSelect2Add_ch_tarifa_habitacion(seqRow);
  }
  if (null == specificField || "proposito_viaje" == specificField) {
    scJQSelect2Add_proposito_viaje(seqRow);
  }
  if (null == specificField || "accion_habit" == specificField) {
    scJQSelect2Add_accion_habit(seqRow);
  }
  if (null == specificField || "cons_serv" == specificField) {
    scJQSelect2Add_cons_serv(seqRow);
  }
  if (null == specificField || "habitaciones" == specificField) {
    scJQSelect2Add_habitaciones(seqRow);
  }
  if (null == specificField || "habit_dividir" == specificField) {
    scJQSelect2Add_habit_dividir(seqRow);
  }
  if (null == specificField || "cons_habitacion" == specificField) {
    scJQSelect2Add_cons_habitacion(seqRow);
  }
  if (null == specificField || "tarifa_persona_adic" == specificField) {
    scJQSelect2Add_tarifa_persona_adic(seqRow);
  }
} // scJQSelect2Add

function scJQSelect2Add_reserva_id(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_reserva_id_obj" : "#id_sc_field_reserva_id" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_reserva_id_obj',
      dropdownCssClass: 'css_reserva_id_obj',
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

function scJQSelect2Add_ch_tarifa_habitacion(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_ch_tarifa_habitacion_obj" : "#id_sc_field_ch_tarifa_habitacion" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_ch_tarifa_habitacion_obj',
      dropdownCssClass: 'css_ch_tarifa_habitacion_obj',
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

function scJQSelect2Add_proposito_viaje(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_proposito_viaje_obj" : "#id_sc_field_proposito_viaje" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_proposito_viaje_obj',
      dropdownCssClass: 'css_proposito_viaje_obj',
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

function scJQSelect2Add_accion_habit(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_accion_habit_obj" : "#id_sc_field_accion_habit" + seqRow;
  $(elemSelector).select2(
    {
      minimumResultsForSearch: Infinity,
      containerCssClass: 'css_accion_habit_obj',
      dropdownCssClass: 'css_accion_habit_obj',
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

function scJQSelect2Add_cons_serv(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_cons_serv_obj" : "#id_sc_field_cons_serv" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_cons_serv_obj',
      dropdownCssClass: 'css_cons_serv_obj',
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

function scJQSelect2Add_habitaciones(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_habitaciones_obj" : "#id_sc_field_habitaciones" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_habitaciones_obj',
      dropdownCssClass: 'css_habitaciones_obj',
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

function scJQSelect2Add_habit_dividir(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_habit_dividir_obj" : "#id_sc_field_habit_dividir" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_habit_dividir_obj',
      dropdownCssClass: 'css_habit_dividir_obj',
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

function scJQSelect2Add_cons_habitacion(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_cons_habitacion_obj" : "#id_sc_field_cons_habitacion" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_cons_habitacion_obj',
      dropdownCssClass: 'css_cons_habitacion_obj',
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

function scJQSelect2Add_tarifa_persona_adic(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_tarifa_persona_adic_obj" : "#id_sc_field_tarifa_persona_adic" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_tarifa_persona_adic_obj',
      dropdownCssClass: 'css_tarifa_persona_adic_obj',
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
  setTimeout(function () { if ('function' == typeof displayChange_field_reserva_id) { displayChange_field_reserva_id(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_ch_tarifa_habitacion) { displayChange_field_ch_tarifa_habitacion(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_proposito_viaje) { displayChange_field_proposito_viaje(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_accion_habit) { displayChange_field_accion_habit(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_cons_serv) { displayChange_field_cons_serv(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_habitaciones) { displayChange_field_habitaciones(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_habit_dividir) { displayChange_field_habit_dividir(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_cons_habitacion) { displayChange_field_cons_habitacion(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_tarifa_persona_adic) { displayChange_field_tarifa_persona_adic(iLine, "on"); } }, 150);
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

