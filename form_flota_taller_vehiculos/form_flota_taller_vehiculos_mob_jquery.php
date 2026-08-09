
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
      case 'tipo_equipo':
      case 'placa':
      case 'fecha_ingreso':
      case 'fecha_salida':
      case 'ultimo_km':
      case 'propietario':
      case 'conductor':
      case 'marca':
      case 'modelo':
      case 'color':
      case 'motor':
      case 'chasis':
      case 'empleado_asignado':
      case 'observacion':
        sc_exib_ocult_pag('form_flota_taller_vehiculos_mob_form0');
        break;
      case 'latoneria':
      case 'pintura':
      case 'luces':
      case 'llantas':
      case 'llantas_repuesto':
      case 'vidrios':
      case 'espejos':
      case 'observacion_estado':
        sc_exib_ocult_pag('form_flota_taller_vehiculos_mob_form1');
        break;
      case 'tipo_mant':
      case 'falla':
      case 'boton_insertar_falla':
      case 'diagnostico_fallas':
        sc_exib_ocult_pag('form_flota_taller_vehiculos_mob_form2');
        break;
      case 'labor_mant_id':
      case 'articulo':
      case 'cantid':
      case 'boton_insertar':
      case 'servicios_articulos':
        sc_exib_ocult_pag('form_flota_taller_vehiculos_mob_form3');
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
  scEventControl_data["tipo_equipo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["placa" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["fecha_ingreso" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["fecha_salida" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["ultimo_km" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["propietario" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["conductor" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["marca" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["modelo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["color" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["motor" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["chasis" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["empleado_asignado" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["observacion" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["latoneria" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["pintura" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["luces" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["llantas" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["llantas_repuesto" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["vidrios" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["espejos" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["observacion_estado" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["tipo_mant" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["falla" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["boton_insertar_falla" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["diagnostico_fallas" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["labor_mant_id" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["articulo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cantid" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["boton_insertar" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["servicios_articulos" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["tipo_equipo" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tipo_equipo" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["placa" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["placa" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["fecha_ingreso" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["fecha_ingreso" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["fecha_salida" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["fecha_salida" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["ultimo_km" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["ultimo_km" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["propietario" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["propietario" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["conductor" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["conductor" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["marca" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["marca" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["modelo" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["modelo" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["color" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["color" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["motor" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["motor" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["chasis" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["chasis" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["empleado_asignado" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["empleado_asignado" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["observacion" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["observacion" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["latoneria" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["latoneria" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["pintura" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["pintura" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["luces" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["luces" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["llantas" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["llantas" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["llantas_repuesto" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["llantas_repuesto" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["vidrios" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["vidrios" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["espejos" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["espejos" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["observacion_estado" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["observacion_estado" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["tipo_mant" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tipo_mant" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["falla" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["falla" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["boton_insertar_falla" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["boton_insertar_falla" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["diagnostico_fallas" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["diagnostico_fallas" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["labor_mant_id" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["labor_mant_id" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["articulo" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["articulo" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cantid" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cantid" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["boton_insertar" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["boton_insertar" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["servicios_articulos" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["servicios_articulos" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["propietario" + iSeqRow]["autocomp"]) {
    return true;
  }
  if (scEventControl_data["articulo" + iSeqRow]["autocomp"]) {
    return true;
  }
  return false;
} // scEventControl_active

function scEventControl_onFocus(oField, iSeq) {
  var fieldId, fieldName;
  fieldId = $(oField).attr("id");
  fieldName = fieldId.substr(12);
  scEventControl_data[fieldName]["blur"] = true;
  if ("tipo_equipo" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("marca" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("color" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("empleado_asignado" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("tipo_mant" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("falla" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("labor_mant_id" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("articulo" + iSeq == fieldName) {
    scEventControl_data[fieldName]["change"]   = true;
    scEventControl_data[fieldName]["original"] = $(oField).val();
    scEventControl_data[fieldName]["calculated"] = $(oField).val();
    return;
  }
  if ("labor_mant_id" + iSeq == fieldName) {
    scEventControl_data[fieldName]["change"]   = true;
    scEventControl_data[fieldName]["original"] = $(oField).val();
    scEventControl_data[fieldName]["calculated"] = $(oField).val();
    return;
  }
  if ("placa" + iSeq == fieldName) {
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
  $('#id_sc_field_tipo_equipo' + iSeqRow).bind('blur', function() { sc_form_flota_taller_vehiculos_tipo_equipo_onblur(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_flota_taller_vehiculos_tipo_equipo_onfocus(this, iSeqRow) });
  $('#id_sc_field_placa' + iSeqRow).bind('blur', function() { sc_form_flota_taller_vehiculos_placa_onblur(this, iSeqRow) })
                                   .bind('change', function() { sc_form_flota_taller_vehiculos_placa_onchange(this, iSeqRow) })
                                   .bind('focus', function() { sc_form_flota_taller_vehiculos_placa_onfocus(this, iSeqRow) });
  $('#id_sc_field_fecha_ingreso' + iSeqRow).bind('blur', function() { sc_form_flota_taller_vehiculos_fecha_ingreso_onblur(this, iSeqRow) })
                                           .bind('focus', function() { sc_form_flota_taller_vehiculos_fecha_ingreso_onfocus(this, iSeqRow) });
  $('#id_sc_field_fecha_ingreso_hora' + iSeqRow).bind('blur', function() { sc_form_flota_taller_vehiculos_fecha_ingreso_onblur(this, iSeqRow) })
                                                .bind('focus', function() { sc_form_flota_taller_vehiculos_fecha_ingreso_onfocus(this, iSeqRow) });
  $('#id_sc_field_ultimo_km' + iSeqRow).bind('blur', function() { sc_form_flota_taller_vehiculos_ultimo_km_onblur(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_flota_taller_vehiculos_ultimo_km_onfocus(this, iSeqRow) });
  $('#id_sc_field_propietario' + iSeqRow).bind('blur', function() { sc_form_flota_taller_vehiculos_propietario_onblur(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_flota_taller_vehiculos_propietario_onfocus(this, iSeqRow) });
  $('#id_sc_field_conductor' + iSeqRow).bind('blur', function() { sc_form_flota_taller_vehiculos_conductor_onblur(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_flota_taller_vehiculos_conductor_onfocus(this, iSeqRow) });
  $('#id_sc_field_modelo' + iSeqRow).bind('blur', function() { sc_form_flota_taller_vehiculos_modelo_onblur(this, iSeqRow) })
                                    .bind('focus', function() { sc_form_flota_taller_vehiculos_modelo_onfocus(this, iSeqRow) });
  $('#id_sc_field_motor' + iSeqRow).bind('blur', function() { sc_form_flota_taller_vehiculos_motor_onblur(this, iSeqRow) })
                                   .bind('focus', function() { sc_form_flota_taller_vehiculos_motor_onfocus(this, iSeqRow) });
  $('#id_sc_field_chasis' + iSeqRow).bind('blur', function() { sc_form_flota_taller_vehiculos_chasis_onblur(this, iSeqRow) })
                                    .bind('focus', function() { sc_form_flota_taller_vehiculos_chasis_onfocus(this, iSeqRow) });
  $('#id_sc_field_color' + iSeqRow).bind('blur', function() { sc_form_flota_taller_vehiculos_color_onblur(this, iSeqRow) })
                                   .bind('focus', function() { sc_form_flota_taller_vehiculos_color_onfocus(this, iSeqRow) });
  $('#id_sc_field_observacion' + iSeqRow).bind('blur', function() { sc_form_flota_taller_vehiculos_observacion_onblur(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_flota_taller_vehiculos_observacion_onfocus(this, iSeqRow) });
  $('#id_sc_field_marca' + iSeqRow).bind('blur', function() { sc_form_flota_taller_vehiculos_marca_onblur(this, iSeqRow) })
                                   .bind('focus', function() { sc_form_flota_taller_vehiculos_marca_onfocus(this, iSeqRow) });
  $('#id_sc_field_latoneria' + iSeqRow).bind('blur', function() { sc_form_flota_taller_vehiculos_latoneria_onblur(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_flota_taller_vehiculos_latoneria_onfocus(this, iSeqRow) });
  $('#id_sc_field_pintura' + iSeqRow).bind('blur', function() { sc_form_flota_taller_vehiculos_pintura_onblur(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_flota_taller_vehiculos_pintura_onfocus(this, iSeqRow) });
  $('#id_sc_field_luces' + iSeqRow).bind('blur', function() { sc_form_flota_taller_vehiculos_luces_onblur(this, iSeqRow) })
                                   .bind('focus', function() { sc_form_flota_taller_vehiculos_luces_onfocus(this, iSeqRow) });
  $('#id_sc_field_llantas' + iSeqRow).bind('blur', function() { sc_form_flota_taller_vehiculos_llantas_onblur(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_flota_taller_vehiculos_llantas_onfocus(this, iSeqRow) });
  $('#id_sc_field_llantas_repuesto' + iSeqRow).bind('blur', function() { sc_form_flota_taller_vehiculos_llantas_repuesto_onblur(this, iSeqRow) })
                                              .bind('focus', function() { sc_form_flota_taller_vehiculos_llantas_repuesto_onfocus(this, iSeqRow) });
  $('#id_sc_field_vidrios' + iSeqRow).bind('blur', function() { sc_form_flota_taller_vehiculos_vidrios_onblur(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_flota_taller_vehiculos_vidrios_onfocus(this, iSeqRow) });
  $('#id_sc_field_espejos' + iSeqRow).bind('blur', function() { sc_form_flota_taller_vehiculos_espejos_onblur(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_flota_taller_vehiculos_espejos_onfocus(this, iSeqRow) });
  $('#id_sc_field_observacion_estado' + iSeqRow).bind('blur', function() { sc_form_flota_taller_vehiculos_observacion_estado_onblur(this, iSeqRow) })
                                                .bind('focus', function() { sc_form_flota_taller_vehiculos_observacion_estado_onfocus(this, iSeqRow) });
  $('#id_sc_field_empleado_asignado' + iSeqRow).bind('blur', function() { sc_form_flota_taller_vehiculos_empleado_asignado_onblur(this, iSeqRow) })
                                               .bind('focus', function() { sc_form_flota_taller_vehiculos_empleado_asignado_onfocus(this, iSeqRow) });
  $('#id_sc_field_fecha_salida' + iSeqRow).bind('blur', function() { sc_form_flota_taller_vehiculos_fecha_salida_onblur(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_flota_taller_vehiculos_fecha_salida_onfocus(this, iSeqRow) });
  $('#id_sc_field_fecha_salida_hora' + iSeqRow).bind('blur', function() { sc_form_flota_taller_vehiculos_fecha_salida_onblur(this, iSeqRow) })
                                               .bind('focus', function() { sc_form_flota_taller_vehiculos_fecha_salida_onfocus(this, iSeqRow) });
  $('#id_sc_field_articulo' + iSeqRow).bind('blur', function() { sc_form_flota_taller_vehiculos_articulo_onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_form_flota_taller_vehiculos_articulo_onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_flota_taller_vehiculos_articulo_onfocus(this, iSeqRow) });
  $('#id_sc_field_boton_insertar' + iSeqRow).bind('blur', function() { sc_form_flota_taller_vehiculos_boton_insertar_onblur(this, iSeqRow) })
                                            .bind('focus', function() { sc_form_flota_taller_vehiculos_boton_insertar_onfocus(this, iSeqRow) });
  $('#id_sc_field_boton_insertar_falla' + iSeqRow).bind('blur', function() { sc_form_flota_taller_vehiculos_boton_insertar_falla_onblur(this, iSeqRow) })
                                                  .bind('focus', function() { sc_form_flota_taller_vehiculos_boton_insertar_falla_onfocus(this, iSeqRow) });
  $('#id_sc_field_cantid' + iSeqRow).bind('blur', function() { sc_form_flota_taller_vehiculos_cantid_onblur(this, iSeqRow) })
                                    .bind('focus', function() { sc_form_flota_taller_vehiculos_cantid_onfocus(this, iSeqRow) });
  $('#id_sc_field_diagnostico_fallas' + iSeqRow).bind('blur', function() { sc_form_flota_taller_vehiculos_diagnostico_fallas_onblur(this, iSeqRow) })
                                                .bind('focus', function() { sc_form_flota_taller_vehiculos_diagnostico_fallas_onfocus(this, iSeqRow) });
  $('#id_sc_field_falla' + iSeqRow).bind('blur', function() { sc_form_flota_taller_vehiculos_falla_onblur(this, iSeqRow) })
                                   .bind('focus', function() { sc_form_flota_taller_vehiculos_falla_onfocus(this, iSeqRow) });
  $('#id_sc_field_labor_mant_id' + iSeqRow).bind('blur', function() { sc_form_flota_taller_vehiculos_labor_mant_id_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_form_flota_taller_vehiculos_labor_mant_id_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_form_flota_taller_vehiculos_labor_mant_id_onfocus(this, iSeqRow) });
  $('#id_sc_field_servicios_articulos' + iSeqRow).bind('blur', function() { sc_form_flota_taller_vehiculos_servicios_articulos_onblur(this, iSeqRow) })
                                                 .bind('focus', function() { sc_form_flota_taller_vehiculos_servicios_articulos_onfocus(this, iSeqRow) });
  $('#id_sc_field_tipo_mant' + iSeqRow).bind('blur', function() { sc_form_flota_taller_vehiculos_tipo_mant_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_form_flota_taller_vehiculos_tipo_mant_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_flota_taller_vehiculos_tipo_mant_onfocus(this, iSeqRow) });
} // scJQEventsAdd

function sc_form_flota_taller_vehiculos_tipo_equipo_onblur(oThis, iSeqRow) {
  do_ajax_form_flota_taller_vehiculos_mob_validate_tipo_equipo();
  scCssBlur(oThis);
}

function sc_form_flota_taller_vehiculos_tipo_equipo_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_flota_taller_vehiculos_placa_onblur(oThis, iSeqRow) {
  do_ajax_form_flota_taller_vehiculos_mob_validate_placa();
  scCssBlur(oThis);
}

function sc_form_flota_taller_vehiculos_placa_onchange(oThis, iSeqRow) {
  do_ajax_form_flota_taller_vehiculos_mob_event_placa_onchange();
}

function sc_form_flota_taller_vehiculos_placa_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_flota_taller_vehiculos_fecha_ingreso_onblur(oThis, iSeqRow) {
  do_ajax_form_flota_taller_vehiculos_mob_validate_fecha_ingreso();
  scCssBlur(oThis);
}

function sc_form_flota_taller_vehiculos_fecha_ingreso_onblur(oThis, iSeqRow) {
  do_ajax_form_flota_taller_vehiculos_mob_validate_fecha_ingreso();
  scCssBlur(oThis);
}

function sc_form_flota_taller_vehiculos_fecha_ingreso_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_flota_taller_vehiculos_fecha_ingreso_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_flota_taller_vehiculos_ultimo_km_onblur(oThis, iSeqRow) {
  do_ajax_form_flota_taller_vehiculos_mob_validate_ultimo_km();
  scCssBlur(oThis);
}

function sc_form_flota_taller_vehiculos_ultimo_km_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_flota_taller_vehiculos_propietario_onblur(oThis, iSeqRow) {
  do_ajax_form_flota_taller_vehiculos_mob_validate_propietario();
  scCssBlur(oThis);
}

function sc_form_flota_taller_vehiculos_propietario_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_form_flota_taller_vehiculos_conductor_onblur(oThis, iSeqRow) {
  do_ajax_form_flota_taller_vehiculos_mob_validate_conductor();
  scCssBlur(oThis);
}

function sc_form_flota_taller_vehiculos_conductor_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_flota_taller_vehiculos_modelo_onblur(oThis, iSeqRow) {
  do_ajax_form_flota_taller_vehiculos_mob_validate_modelo();
  scCssBlur(oThis);
}

function sc_form_flota_taller_vehiculos_modelo_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_flota_taller_vehiculos_motor_onblur(oThis, iSeqRow) {
  do_ajax_form_flota_taller_vehiculos_mob_validate_motor();
  scCssBlur(oThis);
}

function sc_form_flota_taller_vehiculos_motor_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_flota_taller_vehiculos_chasis_onblur(oThis, iSeqRow) {
  do_ajax_form_flota_taller_vehiculos_mob_validate_chasis();
  scCssBlur(oThis);
}

function sc_form_flota_taller_vehiculos_chasis_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_flota_taller_vehiculos_color_onblur(oThis, iSeqRow) {
  do_ajax_form_flota_taller_vehiculos_mob_validate_color();
  scCssBlur(oThis);
}

function sc_form_flota_taller_vehiculos_color_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_flota_taller_vehiculos_observacion_onblur(oThis, iSeqRow) {
  do_ajax_form_flota_taller_vehiculos_mob_validate_observacion();
  scCssBlur(oThis);
}

function sc_form_flota_taller_vehiculos_observacion_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_flota_taller_vehiculos_marca_onblur(oThis, iSeqRow) {
  do_ajax_form_flota_taller_vehiculos_mob_validate_marca();
  scCssBlur(oThis);
}

function sc_form_flota_taller_vehiculos_marca_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_flota_taller_vehiculos_latoneria_onblur(oThis, iSeqRow) {
  do_ajax_form_flota_taller_vehiculos_mob_validate_latoneria();
  scCssBlur(oThis);
}

function sc_form_flota_taller_vehiculos_latoneria_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_flota_taller_vehiculos_pintura_onblur(oThis, iSeqRow) {
  do_ajax_form_flota_taller_vehiculos_mob_validate_pintura();
  scCssBlur(oThis);
}

function sc_form_flota_taller_vehiculos_pintura_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_flota_taller_vehiculos_luces_onblur(oThis, iSeqRow) {
  do_ajax_form_flota_taller_vehiculos_mob_validate_luces();
  scCssBlur(oThis);
}

function sc_form_flota_taller_vehiculos_luces_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_flota_taller_vehiculos_llantas_onblur(oThis, iSeqRow) {
  do_ajax_form_flota_taller_vehiculos_mob_validate_llantas();
  scCssBlur(oThis);
}

function sc_form_flota_taller_vehiculos_llantas_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_flota_taller_vehiculos_llantas_repuesto_onblur(oThis, iSeqRow) {
  do_ajax_form_flota_taller_vehiculos_mob_validate_llantas_repuesto();
  scCssBlur(oThis);
}

function sc_form_flota_taller_vehiculos_llantas_repuesto_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_flota_taller_vehiculos_vidrios_onblur(oThis, iSeqRow) {
  do_ajax_form_flota_taller_vehiculos_mob_validate_vidrios();
  scCssBlur(oThis);
}

function sc_form_flota_taller_vehiculos_vidrios_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_flota_taller_vehiculos_espejos_onblur(oThis, iSeqRow) {
  do_ajax_form_flota_taller_vehiculos_mob_validate_espejos();
  scCssBlur(oThis);
}

function sc_form_flota_taller_vehiculos_espejos_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_flota_taller_vehiculos_observacion_estado_onblur(oThis, iSeqRow) {
  do_ajax_form_flota_taller_vehiculos_mob_validate_observacion_estado();
  scCssBlur(oThis);
}

function sc_form_flota_taller_vehiculos_observacion_estado_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_flota_taller_vehiculos_empleado_asignado_onblur(oThis, iSeqRow) {
  do_ajax_form_flota_taller_vehiculos_mob_validate_empleado_asignado();
  scCssBlur(oThis);
}

function sc_form_flota_taller_vehiculos_empleado_asignado_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_flota_taller_vehiculos_fecha_salida_onblur(oThis, iSeqRow) {
  do_ajax_form_flota_taller_vehiculos_mob_validate_fecha_salida();
  scCssBlur(oThis);
}

function sc_form_flota_taller_vehiculos_fecha_salida_onblur(oThis, iSeqRow) {
  do_ajax_form_flota_taller_vehiculos_mob_validate_fecha_salida();
  scCssBlur(oThis);
}

function sc_form_flota_taller_vehiculos_fecha_salida_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_flota_taller_vehiculos_fecha_salida_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_flota_taller_vehiculos_articulo_onblur(oThis, iSeqRow) {
  do_ajax_form_flota_taller_vehiculos_mob_validate_articulo();
  scCssBlur(oThis);
}

function sc_form_flota_taller_vehiculos_articulo_onchange(oThis, iSeqRow) {
  do_ajax_form_flota_taller_vehiculos_mob_event_articulo_onchange();
}

function sc_form_flota_taller_vehiculos_articulo_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_form_flota_taller_vehiculos_boton_insertar_onblur(oThis, iSeqRow) {
  do_ajax_form_flota_taller_vehiculos_mob_validate_boton_insertar();
  scCssBlur(oThis);
}

function sc_form_flota_taller_vehiculos_boton_insertar_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_flota_taller_vehiculos_boton_insertar_falla_onblur(oThis, iSeqRow) {
  do_ajax_form_flota_taller_vehiculos_mob_validate_boton_insertar_falla();
  scCssBlur(oThis);
}

function sc_form_flota_taller_vehiculos_boton_insertar_falla_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_flota_taller_vehiculos_cantid_onblur(oThis, iSeqRow) {
  do_ajax_form_flota_taller_vehiculos_mob_validate_cantid();
  scCssBlur(oThis);
}

function sc_form_flota_taller_vehiculos_cantid_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_flota_taller_vehiculos_diagnostico_fallas_onblur(oThis, iSeqRow) {
  do_ajax_form_flota_taller_vehiculos_mob_validate_diagnostico_fallas();
  scCssBlur(oThis);
}

function sc_form_flota_taller_vehiculos_diagnostico_fallas_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_flota_taller_vehiculos_falla_onblur(oThis, iSeqRow) {
  do_ajax_form_flota_taller_vehiculos_mob_validate_falla();
  scCssBlur(oThis);
}

function sc_form_flota_taller_vehiculos_falla_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_flota_taller_vehiculos_labor_mant_id_onblur(oThis, iSeqRow) {
  do_ajax_form_flota_taller_vehiculos_mob_validate_labor_mant_id();
  scCssBlur(oThis);
}

function sc_form_flota_taller_vehiculos_labor_mant_id_onchange(oThis, iSeqRow) {
  do_ajax_form_flota_taller_vehiculos_mob_event_labor_mant_id_onchange();
}

function sc_form_flota_taller_vehiculos_labor_mant_id_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_flota_taller_vehiculos_servicios_articulos_onblur(oThis, iSeqRow) {
  do_ajax_form_flota_taller_vehiculos_mob_validate_servicios_articulos();
  scCssBlur(oThis);
}

function sc_form_flota_taller_vehiculos_servicios_articulos_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_flota_taller_vehiculos_tipo_mant_onblur(oThis, iSeqRow) {
  do_ajax_form_flota_taller_vehiculos_mob_validate_tipo_mant();
  scCssBlur(oThis);
}

function sc_form_flota_taller_vehiculos_tipo_mant_onchange(oThis, iSeqRow) {
  do_ajax_form_flota_taller_vehiculos_mob_refresh_tipo_mant();
}

function sc_form_flota_taller_vehiculos_tipo_mant_onfocus(oThis, iSeqRow) {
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
}

function displayChange_page_1(status) {
	displayChange_block("2", status);
}

function displayChange_page_2(status) {
	displayChange_block("3", status);
	displayChange_block("4", status);
}

function displayChange_page_3(status) {
	displayChange_block("5", status);
	displayChange_block("6", status);
	displayChange_block("7", status);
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
}

function displayChange_block_0(status) {
	displayChange_field("tipo_equipo", "", status);
	displayChange_field("placa", "", status);
	displayChange_field("fecha_ingreso", "", status);
	displayChange_field("fecha_salida", "", status);
	displayChange_field("ultimo_km", "", status);
	displayChange_field("propietario", "", status);
	displayChange_field("conductor", "", status);
	displayChange_field("marca", "", status);
	displayChange_field("modelo", "", status);
	displayChange_field("color", "", status);
	displayChange_field("motor", "", status);
	displayChange_field("chasis", "", status);
	displayChange_field("empleado_asignado", "", status);
}

function displayChange_block_1(status) {
	displayChange_field("observacion", "", status);
}

function displayChange_block_2(status) {
	displayChange_field("latoneria", "", status);
	displayChange_field("pintura", "", status);
	displayChange_field("luces", "", status);
	displayChange_field("llantas", "", status);
	displayChange_field("llantas_repuesto", "", status);
	displayChange_field("vidrios", "", status);
	displayChange_field("espejos", "", status);
	displayChange_field("observacion_estado", "", status);
}

function displayChange_block_3(status) {
	displayChange_field("tipo_mant", "", status);
	displayChange_field("falla", "", status);
	displayChange_field("boton_insertar_falla", "", status);
}

function displayChange_block_4(status) {
	displayChange_field("diagnostico_fallas", "", status);
}

function displayChange_block_5(status) {
	displayChange_field("labor_mant_id", "", status);
}

function displayChange_block_6(status) {
	displayChange_field("articulo", "", status);
	displayChange_field("cantid", "", status);
	displayChange_field("boton_insertar", "", status);
}

function displayChange_block_7(status) {
	displayChange_field("servicios_articulos", "", status);
}

function displayChange_row(row, status) {
	displayChange_field_tipo_equipo(row, status);
	displayChange_field_placa(row, status);
	displayChange_field_fecha_ingreso(row, status);
	displayChange_field_fecha_salida(row, status);
	displayChange_field_ultimo_km(row, status);
	displayChange_field_propietario(row, status);
	displayChange_field_conductor(row, status);
	displayChange_field_marca(row, status);
	displayChange_field_modelo(row, status);
	displayChange_field_color(row, status);
	displayChange_field_motor(row, status);
	displayChange_field_chasis(row, status);
	displayChange_field_empleado_asignado(row, status);
	displayChange_field_observacion(row, status);
	displayChange_field_latoneria(row, status);
	displayChange_field_pintura(row, status);
	displayChange_field_luces(row, status);
	displayChange_field_llantas(row, status);
	displayChange_field_llantas_repuesto(row, status);
	displayChange_field_vidrios(row, status);
	displayChange_field_espejos(row, status);
	displayChange_field_observacion_estado(row, status);
	displayChange_field_tipo_mant(row, status);
	displayChange_field_falla(row, status);
	displayChange_field_boton_insertar_falla(row, status);
	displayChange_field_diagnostico_fallas(row, status);
	displayChange_field_labor_mant_id(row, status);
	displayChange_field_articulo(row, status);
	displayChange_field_cantid(row, status);
	displayChange_field_boton_insertar(row, status);
	displayChange_field_servicios_articulos(row, status);
}

function displayChange_field(field, row, status) {
	if ("tipo_equipo" == field) {
		displayChange_field_tipo_equipo(row, status);
	}
	if ("placa" == field) {
		displayChange_field_placa(row, status);
	}
	if ("fecha_ingreso" == field) {
		displayChange_field_fecha_ingreso(row, status);
	}
	if ("fecha_salida" == field) {
		displayChange_field_fecha_salida(row, status);
	}
	if ("ultimo_km" == field) {
		displayChange_field_ultimo_km(row, status);
	}
	if ("propietario" == field) {
		displayChange_field_propietario(row, status);
	}
	if ("conductor" == field) {
		displayChange_field_conductor(row, status);
	}
	if ("marca" == field) {
		displayChange_field_marca(row, status);
	}
	if ("modelo" == field) {
		displayChange_field_modelo(row, status);
	}
	if ("color" == field) {
		displayChange_field_color(row, status);
	}
	if ("motor" == field) {
		displayChange_field_motor(row, status);
	}
	if ("chasis" == field) {
		displayChange_field_chasis(row, status);
	}
	if ("empleado_asignado" == field) {
		displayChange_field_empleado_asignado(row, status);
	}
	if ("observacion" == field) {
		displayChange_field_observacion(row, status);
	}
	if ("latoneria" == field) {
		displayChange_field_latoneria(row, status);
	}
	if ("pintura" == field) {
		displayChange_field_pintura(row, status);
	}
	if ("luces" == field) {
		displayChange_field_luces(row, status);
	}
	if ("llantas" == field) {
		displayChange_field_llantas(row, status);
	}
	if ("llantas_repuesto" == field) {
		displayChange_field_llantas_repuesto(row, status);
	}
	if ("vidrios" == field) {
		displayChange_field_vidrios(row, status);
	}
	if ("espejos" == field) {
		displayChange_field_espejos(row, status);
	}
	if ("observacion_estado" == field) {
		displayChange_field_observacion_estado(row, status);
	}
	if ("tipo_mant" == field) {
		displayChange_field_tipo_mant(row, status);
	}
	if ("falla" == field) {
		displayChange_field_falla(row, status);
	}
	if ("boton_insertar_falla" == field) {
		displayChange_field_boton_insertar_falla(row, status);
	}
	if ("diagnostico_fallas" == field) {
		displayChange_field_diagnostico_fallas(row, status);
	}
	if ("labor_mant_id" == field) {
		displayChange_field_labor_mant_id(row, status);
	}
	if ("articulo" == field) {
		displayChange_field_articulo(row, status);
	}
	if ("cantid" == field) {
		displayChange_field_cantid(row, status);
	}
	if ("boton_insertar" == field) {
		displayChange_field_boton_insertar(row, status);
	}
	if ("servicios_articulos" == field) {
		displayChange_field_servicios_articulos(row, status);
	}
}

function displayChange_field_tipo_equipo(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_tipo_equipo__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_tipo_equipo" + row).select2("destroy");
		}
		scJQSelect2Add(row, "tipo_equipo");
	}
}

function displayChange_field_placa(row, status) {
}

function displayChange_field_fecha_ingreso(row, status) {
}

function displayChange_field_fecha_salida(row, status) {
}

function displayChange_field_ultimo_km(row, status) {
}

function displayChange_field_propietario(row, status) {
}

function displayChange_field_conductor(row, status) {
}

function displayChange_field_marca(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_marca__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_marca" + row).select2("destroy");
		}
		scJQSelect2Add(row, "marca");
	}
}

function displayChange_field_modelo(row, status) {
}

function displayChange_field_color(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_color__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_color" + row).select2("destroy");
		}
		scJQSelect2Add(row, "color");
	}
}

function displayChange_field_motor(row, status) {
}

function displayChange_field_chasis(row, status) {
}

function displayChange_field_empleado_asignado(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_empleado_asignado__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_empleado_asignado" + row).select2("destroy");
		}
		scJQSelect2Add(row, "empleado_asignado");
	}
}

function displayChange_field_observacion(row, status) {
}

function displayChange_field_latoneria(row, status) {
}

function displayChange_field_pintura(row, status) {
}

function displayChange_field_luces(row, status) {
}

function displayChange_field_llantas(row, status) {
}

function displayChange_field_llantas_repuesto(row, status) {
}

function displayChange_field_vidrios(row, status) {
}

function displayChange_field_espejos(row, status) {
}

function displayChange_field_observacion_estado(row, status) {
}

function displayChange_field_tipo_mant(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_tipo_mant__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_tipo_mant" + row).select2("destroy");
		}
		scJQSelect2Add(row, "tipo_mant");
	}
}

function displayChange_field_falla(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_falla__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_falla" + row).select2("destroy");
		}
		scJQSelect2Add(row, "falla");
	}
}

function displayChange_field_boton_insertar_falla(row, status) {
}

function displayChange_field_diagnostico_fallas(row, status) {
	if ("on" == status && typeof $("#nmsc_iframe_liga_form_flota_taller_diagnostico_fallas_mob")[0].contentWindow.scRecreateSelect2 === "function") {
		$("#nmsc_iframe_liga_form_flota_taller_diagnostico_fallas_mob")[0].contentWindow.scRecreateSelect2();
	}
}

function displayChange_field_labor_mant_id(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_labor_mant_id__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_labor_mant_id" + row).select2("destroy");
		}
		scJQSelect2Add(row, "labor_mant_id");
	}
}

function displayChange_field_articulo(row, status) {
}

function displayChange_field_cantid(row, status) {
}

function displayChange_field_boton_insertar(row, status) {
}

function displayChange_field_servicios_articulos(row, status) {
	if ("on" == status && typeof $("#nmsc_iframe_liga_form_flota_taller_orden_trabajo_mob")[0].contentWindow.scRecreateSelect2 === "function") {
		$("#nmsc_iframe_liga_form_flota_taller_orden_trabajo_mob")[0].contentWindow.scRecreateSelect2();
	}
}

function scRecreateSelect2() {
	displayChange_field_tipo_equipo("all", "on");
	displayChange_field_marca("all", "on");
	displayChange_field_color("all", "on");
	displayChange_field_empleado_asignado("all", "on");
	displayChange_field_tipo_mant("all", "on");
	displayChange_field_falla("all", "on");
	displayChange_field_labor_mant_id("all", "on");
}
function scResetPagesDisplay() {
	$(".sc-form-page").show();
}

function scHidePage(pageNo) {
	$("#id_form_flota_taller_vehiculos_mob_form" + pageNo).hide();
}

function scCheckNoPageSelected() {
	if (!$(".sc-form-page").filter(".scTabActive").filter(":visible").length) {
		var inactiveTabs = $(".sc-form-page").filter(".scTabInactive").filter(":visible");
		if (inactiveTabs.length) {
			var tabNo = $(inactiveTabs[0]).attr("id").substr(39);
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
      if (2 == aParts.length) {
        sTime = " " + aParts[1];
      }
      if ('' == sTime || ' ' == sTime) {
        sTime = ' <?php echo $this->jqueryCalendarTimeStart($this->field_config['fecha_ingreso']['date_format']); ?>';
      }
      $oField.datepicker("option", "dateFormat", "<?php echo $this->jqueryCalendarDtFormat("" . str_replace(array('/', 'aaaa', 'hh', 'ii', 'ss', ':', ';', $_SESSION['scriptcase']['reg_conf']['date_sep'], $_SESSION['scriptcase']['reg_conf']['time_sep']), array('', 'yyyy', '','','', '', '', '', ''), $this->field_config['fecha_ingreso']['date_format']) . "", "" . $_SESSION['scriptcase']['reg_conf']['date_sep'] . ""); ?>" + sTime);
    },
    onClose: function(dateText, inst) {
      do_ajax_form_flota_taller_vehiculos_mob_validate_fecha_ingreso(iSeqRow);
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
    dateFormat: "<?php echo $this->jqueryCalendarDtFormat("" . str_replace(array('/', 'aaaa', 'hh', 'ii', 'ss', ':', ';', $_SESSION['scriptcase']['reg_conf']['date_sep'], $_SESSION['scriptcase']['reg_conf']['time_sep']), array('', 'yyyy', '','','', '', '', '', ''), $this->field_config['fecha_ingreso']['date_format']) . "", "" . $_SESSION['scriptcase']['reg_conf']['date_sep'] . ""); ?>",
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
  $("#id_sc_field_fecha_salida" + iSeqRow).datepicker({
    beforeShow: function(input, inst) {
      var $oField = $(this),
          aParts  = $oField.val().split(" "),
          sTime   = "";
      sc_jq_calendar_value["#id_sc_field_fecha_salida" + iSeqRow] = $oField.val();
      if (2 == aParts.length) {
        sTime = " " + aParts[1];
      }
      if ('' == sTime || ' ' == sTime) {
        sTime = ' <?php echo $this->jqueryCalendarTimeStart($this->field_config['fecha_salida']['date_format']); ?>';
      }
      $oField.datepicker("option", "dateFormat", "<?php echo $this->jqueryCalendarDtFormat("" . str_replace(array('/', 'aaaa', 'hh', 'ii', 'ss', ':', ';', $_SESSION['scriptcase']['reg_conf']['date_sep'], $_SESSION['scriptcase']['reg_conf']['time_sep']), array('', 'yyyy', '','','', '', '', '', ''), $this->field_config['fecha_salida']['date_format']) . "", "" . $_SESSION['scriptcase']['reg_conf']['date_sep'] . ""); ?>" + sTime);
    },
    onClose: function(dateText, inst) {
      do_ajax_form_flota_taller_vehiculos_mob_validate_fecha_salida(iSeqRow);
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
    dateFormat: "<?php echo $this->jqueryCalendarDtFormat("" . str_replace(array('/', 'aaaa', 'hh', 'ii', 'ss', ':', ';', $_SESSION['scriptcase']['reg_conf']['date_sep'], $_SESSION['scriptcase']['reg_conf']['time_sep']), array('', 'yyyy', '','','', '', '', '', ''), $this->field_config['fecha_salida']['date_format']) . "", "" . $_SESSION['scriptcase']['reg_conf']['date_sep'] . ""); ?>",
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
      do_ajax_form_flota_taller_vehiculos_mob_validate_fecha_creacion(iSeqRow);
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
          top: trigger.position().top - (info.height() - trigger.height()),
          left: trigger.position().left - ((info.width() - trigger.width()) / 2),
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

function scJQSelect2Add(seqRow, specificField) {
  if (null == specificField || "tipo_equipo" == specificField) {
    scJQSelect2Add_tipo_equipo(seqRow);
  }
  if (null == specificField || "marca" == specificField) {
    scJQSelect2Add_marca(seqRow);
  }
  if (null == specificField || "color" == specificField) {
    scJQSelect2Add_color(seqRow);
  }
  if (null == specificField || "empleado_asignado" == specificField) {
    scJQSelect2Add_empleado_asignado(seqRow);
  }
  if (null == specificField || "tipo_mant" == specificField) {
    scJQSelect2Add_tipo_mant(seqRow);
  }
  if (null == specificField || "falla" == specificField) {
    scJQSelect2Add_falla(seqRow);
  }
  if (null == specificField || "labor_mant_id" == specificField) {
    scJQSelect2Add_labor_mant_id(seqRow);
  }
} // scJQSelect2Add

function scJQSelect2Add_tipo_equipo(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_tipo_equipo_obj" : "#id_sc_field_tipo_equipo" + seqRow;
  $(elemSelector).select2(
    {
      minimumResultsForSearch: Infinity,
      containerCssClass: 'css_tipo_equipo_obj',
      dropdownCssClass: 'css_tipo_equipo_obj',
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

function scJQSelect2Add_marca(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_marca_obj" : "#id_sc_field_marca" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_marca_obj',
      dropdownCssClass: 'css_marca_obj',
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

function scJQSelect2Add_color(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_color_obj" : "#id_sc_field_color" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_color_obj',
      dropdownCssClass: 'css_color_obj',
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

function scJQSelect2Add_empleado_asignado(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_empleado_asignado_obj" : "#id_sc_field_empleado_asignado" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_empleado_asignado_obj',
      dropdownCssClass: 'css_empleado_asignado_obj',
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

function scJQSelect2Add_tipo_mant(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_tipo_mant_obj" : "#id_sc_field_tipo_mant" + seqRow;
  $(elemSelector).select2(
    {
      minimumResultsForSearch: Infinity,
      containerCssClass: 'css_tipo_mant_obj',
      dropdownCssClass: 'css_tipo_mant_obj',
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

function scJQSelect2Add_falla(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_falla_obj" : "#id_sc_field_falla" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_falla_obj',
      dropdownCssClass: 'css_falla_obj',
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

function scJQSelect2Add_labor_mant_id(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_labor_mant_id_obj" : "#id_sc_field_labor_mant_id" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_labor_mant_id_obj',
      dropdownCssClass: 'css_labor_mant_id_obj',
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
  setTimeout(function () { if ('function' == typeof displayChange_field_tipo_equipo) { displayChange_field_tipo_equipo(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_marca) { displayChange_field_marca(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_color) { displayChange_field_color(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_empleado_asignado) { displayChange_field_empleado_asignado(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_tipo_mant) { displayChange_field_tipo_mant(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_falla) { displayChange_field_falla(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_labor_mant_id) { displayChange_field_labor_mant_id(iLine, "on"); } }, 150);
} // scJQElementsAdd

var scBtnGrpStatus = {};
function scBtnGrpShow(sGroup) {
  if (typeof(scBtnGrpShowMobile) === typeof(function(){})) { return scBtnGrpShowMobile(sGroup); };
  $('#sc_btgp_btn_' + sGroup).addClass('selected');
  var btnPos = $('#sc_btgp_btn_' + sGroup).offset();
  scBtnGrpStatus[sGroup] = 'open';
  $('#sc_btgp_btn_' + sGroup).mouseout(function() {
    scBtnGrpStatus[sGroup] = '';
    setTimeout(function() {
      scBtnGrpHide(sGroup, false);
    }, 1000);
  }).mouseover(function() {
    scBtnGrpStatus[sGroup] = 'over';
  });
  $('#sc_btgp_div_' + sGroup + ' span a').click(function() {
    scBtnGrpStatus[sGroup] = 'out';
    scBtnGrpHide(sGroup, false);
  });
  $('#sc_btgp_div_' + sGroup).css({
    'left': btnPos.left
  })
  .mouseover(function() {
    scBtnGrpStatus[sGroup] = 'over';
  })
  .mouseleave(function() {
    scBtnGrpStatus[sGroup] = 'out';
    setTimeout(function() {
      scBtnGrpHide(sGroup, false);
    }, 1000);
  })
  .show('fast');
}
function scBtnGrpHide(sGroup, bForce) {
  if (bForce || 'over' != scBtnGrpStatus[sGroup]) {
    $('#sc_btgp_div_' + sGroup).hide('fast');
    $('#sc_btgp_btn_' + sGroup).addClass('selected');
  }
}
