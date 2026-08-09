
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
      case 'id_inmuebles':
      case 'fechaingreso':
      case 'usuario':
      case 'operacion':
      case 'ubicacion_id_ubicacion':
      case 'area_id_zona':
      case 'propiedad_id_propiedad':
      case 'direccion':
      case 'destino':
      case 'mat_inmo':
      case 'cedula_cat':
      case 'valor':
      case 'admoninmueble':
      case 'servicio_publico':
      case 'comision':
      case 'iva':
      case 'seguro_inmobiliario':
      case 'nombre_seguro':
      case 'porcentaje_seguro':
      case 'empleados_id_empleado':
      case 'estadoinmueble':
      case 'propietario_id_propietario':
      case 'metros':
      case 'dormitorios':
      case 'banos':
      case 'llaves':
      case 'sala':
      case 'comedor':
      case 'cocina':
      case 'hservicio':
      case 'patio':
      case 'zlabores':
      case 'estudio':
      case 'terraza':
      case 'estrato':
      case 'ascensor':
      case 'piscina':
      case 'garaje':
      case 'jardines':
      case 'closet':
      case 'observaciones':
        sc_exib_ocult_pag('form_inmuebles_mob_form0');
        break;
      case 'fotos':
        sc_exib_ocult_pag('form_inmuebles_mob_form1');
        break;
      case 'doc':
        sc_exib_ocult_pag('form_inmuebles_mob_form2');
        break;
    }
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
  scEventControl_data["id_inmuebles" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["fechaingreso" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["usuario" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["operacion" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["ubicacion_id_ubicacion" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["area_id_zona" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["propiedad_id_propiedad" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["direccion" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["destino" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["mat_inmo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["cedula_cat" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["valor" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["admoninmueble" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["servicio_publico" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["comision" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["iva" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["seguro_inmobiliario" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["nombre_seguro" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["porcentaje_seguro" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["empleados_id_empleado" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["estadoinmueble" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["propietario_id_propietario" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["metros" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["comedor" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["estudio" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["piscina" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["dormitorios" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["cocina" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["terraza" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["garaje" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["banos" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["hservicio" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["estrato" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["jardines" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["llaves" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["patio" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["ascensor" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["closet" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["sala" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["zlabores" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["observaciones" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["fotos" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["doc" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["id_inmuebles" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["id_inmuebles" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["fechaingreso" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["fechaingreso" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["usuario" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["usuario" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["operacion" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["operacion" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["ubicacion_id_ubicacion" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["ubicacion_id_ubicacion" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["area_id_zona" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["area_id_zona" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["propiedad_id_propiedad" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["propiedad_id_propiedad" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["direccion" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["direccion" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["destino" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["destino" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["mat_inmo" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["mat_inmo" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cedula_cat" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cedula_cat" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["valor" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["valor" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["admoninmueble" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["admoninmueble" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["servicio_publico" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["servicio_publico" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["comision" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["comision" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["iva" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["iva" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["seguro_inmobiliario" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["seguro_inmobiliario" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["nombre_seguro" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["nombre_seguro" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["porcentaje_seguro" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["porcentaje_seguro" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["empleados_id_empleado" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["empleados_id_empleado" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["estadoinmueble" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["estadoinmueble" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["propietario_id_propietario" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["propietario_id_propietario" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["metros" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["metros" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["comedor" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["comedor" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["estudio" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["estudio" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["piscina" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["piscina" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["dormitorios" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["dormitorios" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cocina" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cocina" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["terraza" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["terraza" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["garaje" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["garaje" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["banos" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["banos" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["hservicio" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["hservicio" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["estrato" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["estrato" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["jardines" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["jardines" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["llaves" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["llaves" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["patio" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["patio" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["ascensor" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["ascensor" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["closet" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["closet" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["sala" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["sala" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["zlabores" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["zlabores" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["observaciones" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["observaciones" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["fotos" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["fotos" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["doc" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["doc" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["empleados_id_empleado" + iSeqRow]["autocomp"]) {
    return true;
  }
  if (scEventControl_data["propietario_id_propietario" + iSeqRow]["autocomp"]) {
    return true;
  }
  if (scEventControl_data["ubicacion_id_ubicacion" + iSeqRow]["autocomp"]) {
    return true;
  }
  return false;
} // scEventControl_active

function scEventControl_onFocus(oField, iSeq) {
  var fieldId, fieldName;
  fieldId = $(oField).attr("id");
  fieldName = fieldId.substr(12);
  scEventControl_data[fieldName]["blur"] = true;
  if ("operacion" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("area_id_zona" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("propiedad_id_propiedad" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("nombre_seguro" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("estadoinmueble" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("fechaventa" + iSeq == fieldName) {
    scEventControl_data[fieldName]["change"]   = true;
    scEventControl_data[fieldName]["original"] = $(oField).val();
    return;
  }
  if ("operacion" + iSeq == fieldName) {
    scEventControl_data[fieldName]["change"]   = true;
    scEventControl_data[fieldName]["original"] = $(oField).val();
    return;
  }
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
  $('#id_sc_field_id_inmuebles' + iSeqRow).bind('blur', function() { sc_form_inmuebles_id_inmuebles_onblur(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_inmuebles_id_inmuebles_onfocus(this, iSeqRow) });
  $('#id_sc_field_empleados_id_empleado' + iSeqRow).bind('blur', function() { sc_form_inmuebles_empleados_id_empleado_onblur(this, iSeqRow) })
                                                   .bind('focus', function() { sc_form_inmuebles_empleados_id_empleado_onfocus(this, iSeqRow) });
  $('#id_sc_field_area_id_zona' + iSeqRow).bind('blur', function() { sc_form_inmuebles_area_id_zona_onblur(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_inmuebles_area_id_zona_onfocus(this, iSeqRow) });
  $('#id_sc_field_propietario_id_propietario' + iSeqRow).bind('blur', function() { sc_form_inmuebles_propietario_id_propietario_onblur(this, iSeqRow) })
                                                        .bind('focus', function() { sc_form_inmuebles_propietario_id_propietario_onfocus(this, iSeqRow) });
  $('#id_sc_field_ubicacion_id_ubicacion' + iSeqRow).bind('blur', function() { sc_form_inmuebles_ubicacion_id_ubicacion_onblur(this, iSeqRow) })
                                                    .bind('focus', function() { sc_form_inmuebles_ubicacion_id_ubicacion_onfocus(this, iSeqRow) });
  $('#id_sc_field_propiedad_id_propiedad' + iSeqRow).bind('blur', function() { sc_form_inmuebles_propiedad_id_propiedad_onblur(this, iSeqRow) })
                                                    .bind('focus', function() { sc_form_inmuebles_propiedad_id_propiedad_onfocus(this, iSeqRow) });
  $('#id_sc_field_operacion' + iSeqRow).bind('blur', function() { sc_form_inmuebles_operacion_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_form_inmuebles_operacion_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_inmuebles_operacion_onfocus(this, iSeqRow) });
  $('#id_sc_field_direccion' + iSeqRow).bind('blur', function() { sc_form_inmuebles_direccion_onblur(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_inmuebles_direccion_onfocus(this, iSeqRow) });
  $('#id_sc_field_valor' + iSeqRow).bind('blur', function() { sc_form_inmuebles_valor_onblur(this, iSeqRow) })
                                   .bind('focus', function() { sc_form_inmuebles_valor_onfocus(this, iSeqRow) });
  $('#id_sc_field_fechaingreso' + iSeqRow).bind('blur', function() { sc_form_inmuebles_fechaingreso_onblur(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_inmuebles_fechaingreso_onfocus(this, iSeqRow) });
  $('#id_sc_field_metros' + iSeqRow).bind('blur', function() { sc_form_inmuebles_metros_onblur(this, iSeqRow) })
                                    .bind('focus', function() { sc_form_inmuebles_metros_onfocus(this, iSeqRow) });
  $('#id_sc_field_dormitorios' + iSeqRow).bind('blur', function() { sc_form_inmuebles_dormitorios_onblur(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_inmuebles_dormitorios_onfocus(this, iSeqRow) });
  $('#id_sc_field_banos' + iSeqRow).bind('blur', function() { sc_form_inmuebles_banos_onblur(this, iSeqRow) })
                                   .bind('focus', function() { sc_form_inmuebles_banos_onfocus(this, iSeqRow) });
  $('#id_sc_field_llaves' + iSeqRow).bind('blur', function() { sc_form_inmuebles_llaves_onblur(this, iSeqRow) })
                                    .bind('focus', function() { sc_form_inmuebles_llaves_onfocus(this, iSeqRow) });
  $('#id_sc_field_sala' + iSeqRow).bind('blur', function() { sc_form_inmuebles_sala_onblur(this, iSeqRow) })
                                  .bind('focus', function() { sc_form_inmuebles_sala_onfocus(this, iSeqRow) });
  $('#id_sc_field_comedor' + iSeqRow).bind('blur', function() { sc_form_inmuebles_comedor_onblur(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_inmuebles_comedor_onfocus(this, iSeqRow) });
  $('#id_sc_field_cocina' + iSeqRow).bind('blur', function() { sc_form_inmuebles_cocina_onblur(this, iSeqRow) })
                                    .bind('focus', function() { sc_form_inmuebles_cocina_onfocus(this, iSeqRow) });
  $('#id_sc_field_terraza' + iSeqRow).bind('blur', function() { sc_form_inmuebles_terraza_onblur(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_inmuebles_terraza_onfocus(this, iSeqRow) });
  $('#id_sc_field_estrato' + iSeqRow).bind('blur', function() { sc_form_inmuebles_estrato_onblur(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_inmuebles_estrato_onfocus(this, iSeqRow) });
  $('#id_sc_field_hservicio' + iSeqRow).bind('blur', function() { sc_form_inmuebles_hservicio_onblur(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_inmuebles_hservicio_onfocus(this, iSeqRow) });
  $('#id_sc_field_ascensor' + iSeqRow).bind('blur', function() { sc_form_inmuebles_ascensor_onblur(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_inmuebles_ascensor_onfocus(this, iSeqRow) });
  $('#id_sc_field_patio' + iSeqRow).bind('blur', function() { sc_form_inmuebles_patio_onblur(this, iSeqRow) })
                                   .bind('focus', function() { sc_form_inmuebles_patio_onfocus(this, iSeqRow) });
  $('#id_sc_field_piscina' + iSeqRow).bind('blur', function() { sc_form_inmuebles_piscina_onblur(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_inmuebles_piscina_onfocus(this, iSeqRow) });
  $('#id_sc_field_zlabores' + iSeqRow).bind('blur', function() { sc_form_inmuebles_zlabores_onblur(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_inmuebles_zlabores_onfocus(this, iSeqRow) });
  $('#id_sc_field_garaje' + iSeqRow).bind('blur', function() { sc_form_inmuebles_garaje_onblur(this, iSeqRow) })
                                    .bind('focus', function() { sc_form_inmuebles_garaje_onfocus(this, iSeqRow) });
  $('#id_sc_field_jardines' + iSeqRow).bind('blur', function() { sc_form_inmuebles_jardines_onblur(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_inmuebles_jardines_onfocus(this, iSeqRow) });
  $('#id_sc_field_closet' + iSeqRow).bind('blur', function() { sc_form_inmuebles_closet_onblur(this, iSeqRow) })
                                    .bind('focus', function() { sc_form_inmuebles_closet_onfocus(this, iSeqRow) });
  $('#id_sc_field_estudio' + iSeqRow).bind('blur', function() { sc_form_inmuebles_estudio_onblur(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_inmuebles_estudio_onfocus(this, iSeqRow) });
  $('#id_sc_field_observaciones' + iSeqRow).bind('blur', function() { sc_form_inmuebles_observaciones_onblur(this, iSeqRow) })
                                           .bind('focus', function() { sc_form_inmuebles_observaciones_onfocus(this, iSeqRow) });
  $('#id_sc_field_estadoinmueble' + iSeqRow).bind('blur', function() { sc_form_inmuebles_estadoinmueble_onblur(this, iSeqRow) })
                                            .bind('focus', function() { sc_form_inmuebles_estadoinmueble_onfocus(this, iSeqRow) });
  $('#id_sc_field_admoninmueble' + iSeqRow).bind('blur', function() { sc_form_inmuebles_admoninmueble_onblur(this, iSeqRow) })
                                           .bind('focus', function() { sc_form_inmuebles_admoninmueble_onfocus(this, iSeqRow) });
  $('#id_sc_field_usuario' + iSeqRow).bind('blur', function() { sc_form_inmuebles_usuario_onblur(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_inmuebles_usuario_onfocus(this, iSeqRow) });
  $('#id_sc_field_destino' + iSeqRow).bind('blur', function() { sc_form_inmuebles_destino_onblur(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_inmuebles_destino_onfocus(this, iSeqRow) });
  $('#id_sc_field_comision' + iSeqRow).bind('blur', function() { sc_form_inmuebles_comision_onblur(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_inmuebles_comision_onfocus(this, iSeqRow) });
  $('#id_sc_field_iva' + iSeqRow).bind('blur', function() { sc_form_inmuebles_iva_onblur(this, iSeqRow) })
                                 .bind('focus', function() { sc_form_inmuebles_iva_onfocus(this, iSeqRow) });
  $('#id_sc_field_seguro_inmobiliario' + iSeqRow).bind('blur', function() { sc_form_inmuebles_seguro_inmobiliario_onblur(this, iSeqRow) })
                                                 .bind('focus', function() { sc_form_inmuebles_seguro_inmobiliario_onfocus(this, iSeqRow) });
  $('#id_sc_field_nombre_seguro' + iSeqRow).bind('blur', function() { sc_form_inmuebles_nombre_seguro_onblur(this, iSeqRow) })
                                           .bind('focus', function() { sc_form_inmuebles_nombre_seguro_onfocus(this, iSeqRow) });
  $('#id_sc_field_porcentaje_seguro' + iSeqRow).bind('blur', function() { sc_form_inmuebles_porcentaje_seguro_onblur(this, iSeqRow) })
                                               .bind('focus', function() { sc_form_inmuebles_porcentaje_seguro_onfocus(this, iSeqRow) });
  $('#id_sc_field_mat_inmo' + iSeqRow).bind('blur', function() { sc_form_inmuebles_mat_inmo_onblur(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_inmuebles_mat_inmo_onfocus(this, iSeqRow) });
  $('#id_sc_field_cedula_cat' + iSeqRow).bind('blur', function() { sc_form_inmuebles_cedula_cat_onblur(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_inmuebles_cedula_cat_onfocus(this, iSeqRow) });
  $('#id_sc_field_servicio_publico' + iSeqRow).bind('blur', function() { sc_form_inmuebles_servicio_publico_onblur(this, iSeqRow) })
                                              .bind('focus', function() { sc_form_inmuebles_servicio_publico_onfocus(this, iSeqRow) });
  $('#id_sc_field_doc' + iSeqRow).bind('blur', function() { sc_form_inmuebles_doc_onblur(this, iSeqRow) })
                                 .bind('focus', function() { sc_form_inmuebles_doc_onfocus(this, iSeqRow) });
  $('#id_sc_field_fotos' + iSeqRow).bind('blur', function() { sc_form_inmuebles_fotos_onblur(this, iSeqRow) })
                                   .bind('focus', function() { sc_form_inmuebles_fotos_onfocus(this, iSeqRow) });
} // scJQEventsAdd

function sc_form_inmuebles_id_inmuebles_onblur(oThis, iSeqRow) {
  do_ajax_form_inmuebles_mob_validate_id_inmuebles();
  scCssBlur(oThis);
}

function sc_form_inmuebles_id_inmuebles_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_inmuebles_empleados_id_empleado_onblur(oThis, iSeqRow) {
  do_ajax_form_inmuebles_mob_validate_empleados_id_empleado();
  scCssBlur(oThis);
}

function sc_form_inmuebles_empleados_id_empleado_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_form_inmuebles_area_id_zona_onblur(oThis, iSeqRow) {
  do_ajax_form_inmuebles_mob_validate_area_id_zona();
  scCssBlur(oThis);
}

function sc_form_inmuebles_area_id_zona_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_inmuebles_propietario_id_propietario_onblur(oThis, iSeqRow) {
  do_ajax_form_inmuebles_mob_validate_propietario_id_propietario();
  scCssBlur(oThis);
}

function sc_form_inmuebles_propietario_id_propietario_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_form_inmuebles_ubicacion_id_ubicacion_onblur(oThis, iSeqRow) {
  do_ajax_form_inmuebles_mob_validate_ubicacion_id_ubicacion();
  scCssBlur(oThis);
}

function sc_form_inmuebles_ubicacion_id_ubicacion_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_form_inmuebles_propiedad_id_propiedad_onblur(oThis, iSeqRow) {
  do_ajax_form_inmuebles_mob_validate_propiedad_id_propiedad();
  scCssBlur(oThis);
}

function sc_form_inmuebles_propiedad_id_propiedad_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_inmuebles_operacion_onblur(oThis, iSeqRow) {
  do_ajax_form_inmuebles_mob_validate_operacion();
  scCssBlur(oThis);
}

function sc_form_inmuebles_operacion_onchange(oThis, iSeqRow) {
  do_ajax_form_inmuebles_mob_event_operacion_onchange();
}

function sc_form_inmuebles_operacion_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_inmuebles_direccion_onblur(oThis, iSeqRow) {
  do_ajax_form_inmuebles_mob_validate_direccion();
  scCssBlur(oThis);
}

function sc_form_inmuebles_direccion_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_inmuebles_valor_onblur(oThis, iSeqRow) {
  do_ajax_form_inmuebles_mob_validate_valor();
  scCssBlur(oThis);
}

function sc_form_inmuebles_valor_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_inmuebles_fechaingreso_onblur(oThis, iSeqRow) {
  do_ajax_form_inmuebles_mob_validate_fechaingreso();
  scCssBlur(oThis);
}

function sc_form_inmuebles_fechaingreso_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_inmuebles_metros_onblur(oThis, iSeqRow) {
  do_ajax_form_inmuebles_mob_validate_metros();
  scCssBlur(oThis);
}

function sc_form_inmuebles_metros_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_inmuebles_dormitorios_onblur(oThis, iSeqRow) {
  do_ajax_form_inmuebles_mob_validate_dormitorios();
  scCssBlur(oThis);
}

function sc_form_inmuebles_dormitorios_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_inmuebles_banos_onblur(oThis, iSeqRow) {
  do_ajax_form_inmuebles_mob_validate_banos();
  scCssBlur(oThis);
}

function sc_form_inmuebles_banos_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_inmuebles_llaves_onblur(oThis, iSeqRow) {
  do_ajax_form_inmuebles_mob_validate_llaves();
  scCssBlur(oThis);
}

function sc_form_inmuebles_llaves_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_inmuebles_sala_onblur(oThis, iSeqRow) {
  do_ajax_form_inmuebles_mob_validate_sala();
  scCssBlur(oThis);
}

function sc_form_inmuebles_sala_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_inmuebles_comedor_onblur(oThis, iSeqRow) {
  do_ajax_form_inmuebles_mob_validate_comedor();
  scCssBlur(oThis);
}

function sc_form_inmuebles_comedor_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_inmuebles_cocina_onblur(oThis, iSeqRow) {
  do_ajax_form_inmuebles_mob_validate_cocina();
  scCssBlur(oThis);
}

function sc_form_inmuebles_cocina_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_inmuebles_terraza_onblur(oThis, iSeqRow) {
  do_ajax_form_inmuebles_mob_validate_terraza();
  scCssBlur(oThis);
}

function sc_form_inmuebles_terraza_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_inmuebles_estrato_onblur(oThis, iSeqRow) {
  do_ajax_form_inmuebles_mob_validate_estrato();
  scCssBlur(oThis);
}

function sc_form_inmuebles_estrato_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_inmuebles_hservicio_onblur(oThis, iSeqRow) {
  do_ajax_form_inmuebles_mob_validate_hservicio();
  scCssBlur(oThis);
}

function sc_form_inmuebles_hservicio_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_inmuebles_ascensor_onblur(oThis, iSeqRow) {
  do_ajax_form_inmuebles_mob_validate_ascensor();
  scCssBlur(oThis);
}

function sc_form_inmuebles_ascensor_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_inmuebles_patio_onblur(oThis, iSeqRow) {
  do_ajax_form_inmuebles_mob_validate_patio();
  scCssBlur(oThis);
}

function sc_form_inmuebles_patio_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_inmuebles_piscina_onblur(oThis, iSeqRow) {
  do_ajax_form_inmuebles_mob_validate_piscina();
  scCssBlur(oThis);
}

function sc_form_inmuebles_piscina_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_inmuebles_zlabores_onblur(oThis, iSeqRow) {
  do_ajax_form_inmuebles_mob_validate_zlabores();
  scCssBlur(oThis);
}

function sc_form_inmuebles_zlabores_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_inmuebles_garaje_onblur(oThis, iSeqRow) {
  do_ajax_form_inmuebles_mob_validate_garaje();
  scCssBlur(oThis);
}

function sc_form_inmuebles_garaje_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_inmuebles_jardines_onblur(oThis, iSeqRow) {
  do_ajax_form_inmuebles_mob_validate_jardines();
  scCssBlur(oThis);
}

function sc_form_inmuebles_jardines_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_inmuebles_closet_onblur(oThis, iSeqRow) {
  do_ajax_form_inmuebles_mob_validate_closet();
  scCssBlur(oThis);
}

function sc_form_inmuebles_closet_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_inmuebles_estudio_onblur(oThis, iSeqRow) {
  do_ajax_form_inmuebles_mob_validate_estudio();
  scCssBlur(oThis);
}

function sc_form_inmuebles_estudio_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_inmuebles_observaciones_onblur(oThis, iSeqRow) {
  do_ajax_form_inmuebles_mob_validate_observaciones();
  scCssBlur(oThis);
}

function sc_form_inmuebles_observaciones_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_inmuebles_estadoinmueble_onblur(oThis, iSeqRow) {
  do_ajax_form_inmuebles_mob_validate_estadoinmueble();
  scCssBlur(oThis);
}

function sc_form_inmuebles_estadoinmueble_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_inmuebles_admoninmueble_onblur(oThis, iSeqRow) {
  do_ajax_form_inmuebles_mob_validate_admoninmueble();
  scCssBlur(oThis);
}

function sc_form_inmuebles_admoninmueble_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_inmuebles_usuario_onblur(oThis, iSeqRow) {
  do_ajax_form_inmuebles_mob_validate_usuario();
  scCssBlur(oThis);
}

function sc_form_inmuebles_usuario_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_inmuebles_destino_onblur(oThis, iSeqRow) {
  do_ajax_form_inmuebles_mob_validate_destino();
  scCssBlur(oThis);
}

function sc_form_inmuebles_destino_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_inmuebles_comision_onblur(oThis, iSeqRow) {
  do_ajax_form_inmuebles_mob_validate_comision();
  scCssBlur(oThis);
}

function sc_form_inmuebles_comision_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_inmuebles_iva_onblur(oThis, iSeqRow) {
  do_ajax_form_inmuebles_mob_validate_iva();
  scCssBlur(oThis);
}

function sc_form_inmuebles_iva_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_inmuebles_seguro_inmobiliario_onblur(oThis, iSeqRow) {
  do_ajax_form_inmuebles_mob_validate_seguro_inmobiliario();
  scCssBlur(oThis);
}

function sc_form_inmuebles_seguro_inmobiliario_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_inmuebles_nombre_seguro_onblur(oThis, iSeqRow) {
  do_ajax_form_inmuebles_mob_validate_nombre_seguro();
  scCssBlur(oThis);
}

function sc_form_inmuebles_nombre_seguro_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_inmuebles_porcentaje_seguro_onblur(oThis, iSeqRow) {
  do_ajax_form_inmuebles_mob_validate_porcentaje_seguro();
  scCssBlur(oThis);
}

function sc_form_inmuebles_porcentaje_seguro_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_inmuebles_mat_inmo_onblur(oThis, iSeqRow) {
  do_ajax_form_inmuebles_mob_validate_mat_inmo();
  scCssBlur(oThis);
}

function sc_form_inmuebles_mat_inmo_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_inmuebles_cedula_cat_onblur(oThis, iSeqRow) {
  do_ajax_form_inmuebles_mob_validate_cedula_cat();
  scCssBlur(oThis);
}

function sc_form_inmuebles_cedula_cat_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_inmuebles_servicio_publico_onblur(oThis, iSeqRow) {
  do_ajax_form_inmuebles_mob_validate_servicio_publico();
  scCssBlur(oThis);
}

function sc_form_inmuebles_servicio_publico_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_inmuebles_doc_onblur(oThis, iSeqRow) {
  scCssBlur(oThis);
}

function sc_form_inmuebles_doc_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_form_inmuebles_fotos_onblur(oThis, iSeqRow) {
  scCssBlur(oThis);
}

function sc_form_inmuebles_fotos_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function scResetPagesDisplay() {
        $(".sc-form-page").show();
}

function scHidePage(pageNo) {
        $("#id_form_inmuebles_mob_form" + pageNo).hide();
}

function scCheckNoPageSelected() {
        if (!$(".sc-form-page").filter(".scTabActive").filter(":visible").length) {
                var inactiveTabs = $(".sc-form-page").filter(".scTabInactive").filter(":visible");
                if (inactiveTabs.length) {
                        var tabNo = $(inactiveTabs[0]).attr("id").substr(26);
                }
        }
}
function scJQUploadAdd(iSeqRow) {
} // scJQUploadAdd

<?php

if (isset($GLOBALS['erro_incl']) && 1 == $GLOBALS['erro_incl'] && isset($this->ul_info_fotos) && '' != $this->ul_info_fotos)
{
    $aTmpUploads = explode('@scl@', $this->ul_info_fotos);
?>
var scUploadCount_fotos = <?php echo sizeof($aTmpUploads); ?>;
var scUploadQueue_fotos = new Array("<?php echo implode('", "', $aTmpUploads); ?>");
<?php
}
else
{
?>
var scUploadCount_fotos = 0;
var scUploadQueue_fotos = new Array();
<?php
}

?>
<?php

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
function scJQMultiUploadAdd(iSeqRow) {
  $("#id_sc_field_fotos" + iSeqRow).fileupload({
    datatype: "json",
    url: "form_inmuebles_mob_ul_save.php",
    dropZone: $("#id_sc_dragdrop_fotos" + iSeqRow),
    formData: function() {
      return [
        {name: 'param_field', value: 'fotos'},
        {name: 'param_seq', value: '<?php echo $this->Ini->sc_page; ?>'},
        {name: 'upload_file_row', value: iSeqRow}
      ];
    },
    add: function (e, data) {
      var $elemSubmit, $divUpload, htmlUpload;
      $elemSubmit = $("#id_sc_submit_fotos" + iSeqRow);
      if (!$elemSubmit.hasClass("sc_upload_submit")) {
        $elemSubmit.click(function () {
          data.submit();
        }).add("sc_upload_submit");
      }
      $divUpload = $("#id_sc_upload_todo_fotos" + iSeqRow);
      $.each(data.files, function (index, file) {
        htmlUpload = $("<table id='id_sc_file_" + file.name + "' style='border-collapse: collapse; border-width: 0'><tr><td style='padding: 0'><img src='" + sc_img_mupload_pending + "' style='border-width: 0' title='<?php echo $this->Ini->Nm_lang['lang_upload_pending'] ?>' /></td><td class='sc_ui_mu_status_fotos' style='padding: 1px 5px 1px 2px'>" + file.name + "</td><td style='padding: 1px 5px'><?php echo $this->Ini->Nm_lang['lang_errm_mu_pending'] ?></td></table>");
        $divUpload.append(htmlUpload);
      });
      sc_mupload_ok = false;
      scJQMultiFixStatus("fotos");
    },
    progressall: function (e, data) {
      var loader, progress;
      if (data.lengthComputable && window.FormData !== undefined) {
        loader = $("#id_img_loader_fotos" + iSeqRow);
        progress = parseInt(data.loaded / data.total * 100, 10);
        loader.show().find("div").css("width", progress + "%");
      }
      else {
        loader = $("#id_ajax_loader_fotos" + iSeqRow);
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
        $loader = $("#id_img_loader_fotos" + iSeqRow);
        $loader.hide();
      }
      else
      {
        $loader = $("#id_ajax_loader_fotos" + iSeqRow);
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
      $elemSubmit = $("#id_sc_submit_fotos" + iSeqRow);
      $elemSubmit.unbind("click").removeClass("sc_upload_submit");
      $divUploadTodo = $("#id_sc_upload_todo_fotos" + iSeqRow);
      $divUploadTodo.html("");
      $divUploadDone = $("#id_sc_upload_done_fotos" + iSeqRow);
      for (i = 0; i < fileData.length; i++) {
        scUploadCount_fotos++;
        scUploadQueue_fotos.push("add@sci@" + fileData[i].name_prot + "@sci@" + fileData[i].sc_random_prot + "@sci@" + scUploadCount_fotos);
        $divUploadDone.html($divUploadDone.html() + "<table id='id_sc_fileok_fotos_" + scUploadCount_fotos + "' style='border-collapse: collapse; border-width: 0'><tr><td style='padding: 0'><img src='" + sc_img_mupload_finished + "' style='border-width: 0' title='<?php echo $this->Ini->Nm_lang['lang_upload_completed'] ?>' /></td><td class='sc_ui_mu_status_fotos' style='padding: 1px 5px 1px 2px; white-space: nowrap'>" + fileData[i].name + "&nbsp;<a href='javascript:scJQMultiUploadCancel_fotos(" + scUploadCount_fotos + ")'><img src='<?php echo $this->Ini->path_icones ?>/scriptcase__NM__trash.gif' style='border-width: 0; vertical-align: middle'></a></td><td style='padding: 1px 5px'><?php echo $this->Ini->Nm_lang['lang_errm_mu_complete'] ?></td></tr></table>");
      }
      sc_mupload_ok = true;
      scJQMultiFixStatus("fotos");
    }
  });

  $("#id_sc_field_doc" + iSeqRow).fileupload({
    datatype: "json",
    url: "form_inmuebles_mob_ul_save.php",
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
        htmlUpload = $("<table id='id_sc_file_" + file.name + "' style='border-collapse: collapse; border-width: 0'><tr><td style='padding: 0'><img src='" + sc_img_mupload_pending + "' style='border-width: 0' title='<?php echo $this->Ini->Nm_lang['lang_upload_pending'] ?>' /></td><td class='sc_ui_mu_status_doc' style='padding: 1px 5px 1px 2px'>" + file.name + "</td><td style='padding: 1px 5px'><?php echo $this->Ini->Nm_lang['lang_errm_mu_pending'] ?></td></table>");
        $divUpload.append(htmlUpload);
      });
      sc_mupload_ok = false;
      scJQMultiFixStatus("doc");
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

function scJQMultiUploadPrepare_fotos() {
  var i, $delItems = $(".id_mu_chkbx_fotos:checked");
  for (i = 0; i < $delItems.length; i++) {
    scUploadCount_fotos++;
    scUploadQueue_fotos.push("del@sci@" + $($delItems[i]).val() + "@sci@@sci@" + scUploadCount_fotos);
  }
  return scUploadQueue_fotos.join("@scl@");
} // scJQMultiUploadPrepare_fotos

function scJQMultiUploadCancel_fotos(itemIndex) {
  var i, ulInfo;
  for (i = 0; i < scUploadQueue_fotos.length; i++) {
    ulInfo = scUploadQueue_fotos[i].split("@sci@");
    if (ulInfo[3] == itemIndex) {
      scUploadQueue_fotos.splice(i, 1);
      $("#id_sc_fileok_fotos_" + itemIndex).hide();
    }
  }
} // scJQMultiUploadCancel_fotos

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


function scJQElementsAdd(iLine) {
  scJQEventsAdd(iLine);
  scEventControl_init(iLine);
  scJQUploadAdd(iLine);
  scJQMultiUploadAdd(iLine);
} // scJQElementsAdd

var scBtnGrpStatus = {};
function scBtnGrpShow(sGroup) {
  var btnPos = $('#sc_btgp_btn_' + sGroup).offset();
  scBtnGrpStatus[sGroup] = 'open';
  $('#sc_btgp_btn_' + sGroup).mouseout(function() {
    scBtnGrpStatus[sGroup] = '';
    setTimeout(function() {
      scBtnGrpHide(sGroup);
    }, 1000);
  }).mouseover(function() {
    scBtnGrpStatus[sGroup] = 'over';
  });
  $('#sc_btgp_div_' + sGroup + ' span a').click(function() {
    scBtnGrpStatus[sGroup] = 'out';
    scBtnGrpHide(sGroup);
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
      scBtnGrpHide(sGroup);
    }, 1000);
  })
  .show('fast');
}
function scBtnGrpHide(sGroup) {
  if ('over' != scBtnGrpStatus[sGroup]) {
    $('#sc_btgp_div_' + sGroup).hide('fast');
  }
}
