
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
      case 'fecha':
      case 'estado':
      case 'primer_nombre':
      case 'segundo_nombre':
      case 'primer_apellido':
      case 'segundo_apellido':
      case 'tipoidentificacion':
      case 'identificacion':
      case 'digito_verifica':
      case 'registro_gs':
      case 'especialidad_gs':
      case 'direccion':
      case 'pais':
      case 'departamento':
      case 'municipio':
      case 'telefono_contacto':
      case 'correo_contacto':
      case 'regimen':
      case 'actividad_ciiu':
      case 'usuario':
        sc_exib_ocult_pag('gs_form_medicos_mob_form0');
        break;
      case 'tipo_cuenta_compra':
      case 'impuestos':
      case 'tiempoentrega':
      case 'cupo_credito':
      case 'termino_pago':
      case 'dsctopronto':
      case 'tiempocompra':
      case 'actualiza_lista':
      case 'proveedores_aiu':
      case 'exento_iva':
      case 'back_order':
      case 'calificacion':
      case 'cuentas':
        sc_exib_ocult_pag('gs_form_medicos_mob_form1');
        break;
      case 'docu':
      case 'firma_gs':
        sc_exib_ocult_pag('gs_form_medicos_mob_form4');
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
  scEventControl_data["fecha" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["estado" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["primer_nombre" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["segundo_nombre" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["primer_apellido" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["segundo_apellido" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["tipoidentificacion" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["identificacion" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["digito_verifica" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["registro_gs" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["especialidad_gs" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["direccion" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["pais" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["departamento" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["municipio" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["telefono_contacto" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["correo_contacto" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["regimen" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["actividad_ciiu" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["usuario" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["tipo_cuenta_compra" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["impuestos" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["tiempoentrega" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cupo_credito" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["termino_pago" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["dsctopronto" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["tiempocompra" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["actualiza_lista" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["proveedores_aiu" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["exento_iva" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["back_order" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["calificacion" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cuentas" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["docu" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["firma_gs" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["fecha" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["fecha" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["estado" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["estado" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["primer_nombre" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["primer_nombre" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["segundo_nombre" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["segundo_nombre" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["primer_apellido" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["primer_apellido" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["segundo_apellido" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["segundo_apellido" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["tipoidentificacion" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tipoidentificacion" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["identificacion" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["identificacion" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["digito_verifica" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["digito_verifica" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["registro_gs" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["registro_gs" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["especialidad_gs" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["especialidad_gs" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["direccion" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["direccion" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["pais" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["pais" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["departamento" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["departamento" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["municipio" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["municipio" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["telefono_contacto" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["telefono_contacto" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["correo_contacto" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["correo_contacto" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["regimen" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["regimen" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["actividad_ciiu" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["actividad_ciiu" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["usuario" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["usuario" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["tipo_cuenta_compra" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tipo_cuenta_compra" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["impuestos" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["impuestos" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["tiempoentrega" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tiempoentrega" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cupo_credito" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cupo_credito" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["termino_pago" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["termino_pago" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["dsctopronto" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["dsctopronto" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["tiempocompra" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tiempocompra" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["actualiza_lista" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["actualiza_lista" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["proveedores_aiu" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["proveedores_aiu" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["exento_iva" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["exento_iva" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["back_order" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["back_order" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["calificacion" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["calificacion" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cuentas" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cuentas" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["docu" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["docu" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["departamento" + iSeqRow]["autocomp"]) {
    return true;
  }
  if (scEventControl_data["municipio" + iSeqRow]["autocomp"]) {
    return true;
  }
  return false;
} // scEventControl_active

function scEventControl_onFocus(oField, iSeq) {
  var fieldId, fieldName;
  fieldId = $(oField).attr("id");
  fieldName = fieldId.substr(12);
  scEventControl_data[fieldName]["blur"] = true;
  if ("tipoidentificacion" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("especialidad_gs" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("pais" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("regimen" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("actividad_ciiu" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("tipo_cuenta_compra" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("identificacion" + iSeq == fieldName) {
    scEventControl_data[fieldName]["change"]   = true;
    scEventControl_data[fieldName]["original"] = $(oField).val();
    scEventControl_data[fieldName]["calculated"] = $(oField).val();
    return;
  }
  if ("tipoidentificacion" + iSeq == fieldName) {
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
  $('#id_sc_field_tipoidentificacion' + iSeqRow).bind('blur', function() { sc_gs_form_medicos_tipoidentificacion_onblur(this, iSeqRow) })
                                                .bind('change', function() { sc_gs_form_medicos_tipoidentificacion_onchange(this, iSeqRow) })
                                                .bind('focus', function() { sc_gs_form_medicos_tipoidentificacion_onfocus(this, iSeqRow) });
  $('#id_sc_field_identificacion' + iSeqRow).bind('blur', function() { sc_gs_form_medicos_identificacion_onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_gs_form_medicos_identificacion_onchange(this, iSeqRow) })
                                            .bind('focus', function() { sc_gs_form_medicos_identificacion_onfocus(this, iSeqRow) });
  $('#id_sc_field_digito_verifica' + iSeqRow).bind('blur', function() { sc_gs_form_medicos_digito_verifica_onblur(this, iSeqRow) })
                                             .bind('focus', function() { sc_gs_form_medicos_digito_verifica_onfocus(this, iSeqRow) });
  $('#id_sc_field_primer_nombre' + iSeqRow).bind('blur', function() { sc_gs_form_medicos_primer_nombre_onblur(this, iSeqRow) })
                                           .bind('focus', function() { sc_gs_form_medicos_primer_nombre_onfocus(this, iSeqRow) });
  $('#id_sc_field_segundo_nombre' + iSeqRow).bind('blur', function() { sc_gs_form_medicos_segundo_nombre_onblur(this, iSeqRow) })
                                            .bind('focus', function() { sc_gs_form_medicos_segundo_nombre_onfocus(this, iSeqRow) });
  $('#id_sc_field_primer_apellido' + iSeqRow).bind('blur', function() { sc_gs_form_medicos_primer_apellido_onblur(this, iSeqRow) })
                                             .bind('focus', function() { sc_gs_form_medicos_primer_apellido_onfocus(this, iSeqRow) });
  $('#id_sc_field_segundo_apellido' + iSeqRow).bind('blur', function() { sc_gs_form_medicos_segundo_apellido_onblur(this, iSeqRow) })
                                              .bind('focus', function() { sc_gs_form_medicos_segundo_apellido_onfocus(this, iSeqRow) });
  $('#id_sc_field_direccion' + iSeqRow).bind('blur', function() { sc_gs_form_medicos_direccion_onblur(this, iSeqRow) })
                                       .bind('focus', function() { sc_gs_form_medicos_direccion_onfocus(this, iSeqRow) });
  $('#id_sc_field_pais' + iSeqRow).bind('blur', function() { sc_gs_form_medicos_pais_onblur(this, iSeqRow) })
                                  .bind('focus', function() { sc_gs_form_medicos_pais_onfocus(this, iSeqRow) });
  $('#id_sc_field_departamento' + iSeqRow).bind('blur', function() { sc_gs_form_medicos_departamento_onblur(this, iSeqRow) })
                                          .bind('focus', function() { sc_gs_form_medicos_departamento_onfocus(this, iSeqRow) });
  $('#id_sc_field_municipio' + iSeqRow).bind('blur', function() { sc_gs_form_medicos_municipio_onblur(this, iSeqRow) })
                                       .bind('focus', function() { sc_gs_form_medicos_municipio_onfocus(this, iSeqRow) });
  $('#id_sc_field_telefono_contacto' + iSeqRow).bind('blur', function() { sc_gs_form_medicos_telefono_contacto_onblur(this, iSeqRow) })
                                               .bind('focus', function() { sc_gs_form_medicos_telefono_contacto_onfocus(this, iSeqRow) });
  $('#id_sc_field_correo_contacto' + iSeqRow).bind('blur', function() { sc_gs_form_medicos_correo_contacto_onblur(this, iSeqRow) })
                                             .bind('focus', function() { sc_gs_form_medicos_correo_contacto_onfocus(this, iSeqRow) });
  $('#id_sc_field_actividad_ciiu' + iSeqRow).bind('blur', function() { sc_gs_form_medicos_actividad_ciiu_onblur(this, iSeqRow) })
                                            .bind('focus', function() { sc_gs_form_medicos_actividad_ciiu_onfocus(this, iSeqRow) });
  $('#id_sc_field_estado' + iSeqRow).bind('blur', function() { sc_gs_form_medicos_estado_onblur(this, iSeqRow) })
                                    .bind('focus', function() { sc_gs_form_medicos_estado_onfocus(this, iSeqRow) });
  $('#id_sc_field_cupo_credito' + iSeqRow).bind('blur', function() { sc_gs_form_medicos_cupo_credito_onblur(this, iSeqRow) })
                                          .bind('focus', function() { sc_gs_form_medicos_cupo_credito_onfocus(this, iSeqRow) });
  $('#id_sc_field_termino_pago' + iSeqRow).bind('blur', function() { sc_gs_form_medicos_termino_pago_onblur(this, iSeqRow) })
                                          .bind('focus', function() { sc_gs_form_medicos_termino_pago_onfocus(this, iSeqRow) });
  $('#id_sc_field_impuestos' + iSeqRow).bind('blur', function() { sc_gs_form_medicos_impuestos_onblur(this, iSeqRow) })
                                       .bind('focus', function() { sc_gs_form_medicos_impuestos_onfocus(this, iSeqRow) });
  $('#id_sc_field_dsctopronto' + iSeqRow).bind('blur', function() { sc_gs_form_medicos_dsctopronto_onblur(this, iSeqRow) })
                                         .bind('focus', function() { sc_gs_form_medicos_dsctopronto_onfocus(this, iSeqRow) });
  $('#id_sc_field_regimen' + iSeqRow).bind('blur', function() { sc_gs_form_medicos_regimen_onblur(this, iSeqRow) })
                                     .bind('focus', function() { sc_gs_form_medicos_regimen_onfocus(this, iSeqRow) });
  $('#id_sc_field_tiempoentrega' + iSeqRow).bind('blur', function() { sc_gs_form_medicos_tiempoentrega_onblur(this, iSeqRow) })
                                           .bind('focus', function() { sc_gs_form_medicos_tiempoentrega_onfocus(this, iSeqRow) });
  $('#id_sc_field_calificacion' + iSeqRow).bind('blur', function() { sc_gs_form_medicos_calificacion_onblur(this, iSeqRow) })
                                          .bind('focus', function() { sc_gs_form_medicos_calificacion_onfocus(this, iSeqRow) });
  $('#id_sc_field_tiempocompra' + iSeqRow).bind('blur', function() { sc_gs_form_medicos_tiempocompra_onblur(this, iSeqRow) })
                                          .bind('focus', function() { sc_gs_form_medicos_tiempocompra_onfocus(this, iSeqRow) });
  $('#id_sc_field_actualiza_lista' + iSeqRow).bind('blur', function() { sc_gs_form_medicos_actualiza_lista_onblur(this, iSeqRow) })
                                             .bind('focus', function() { sc_gs_form_medicos_actualiza_lista_onfocus(this, iSeqRow) });
  $('#id_sc_field_fecha' + iSeqRow).bind('blur', function() { sc_gs_form_medicos_fecha_onblur(this, iSeqRow) })
                                   .bind('focus', function() { sc_gs_form_medicos_fecha_onfocus(this, iSeqRow) });
  $('#id_sc_field_tipo_cuenta_compra' + iSeqRow).bind('blur', function() { sc_gs_form_medicos_tipo_cuenta_compra_onblur(this, iSeqRow) })
                                                .bind('focus', function() { sc_gs_form_medicos_tipo_cuenta_compra_onfocus(this, iSeqRow) });
  $('#id_sc_field_back_order' + iSeqRow).bind('blur', function() { sc_gs_form_medicos_back_order_onblur(this, iSeqRow) })
                                        .bind('focus', function() { sc_gs_form_medicos_back_order_onfocus(this, iSeqRow) });
  $('#id_sc_field_proveedores_aiu' + iSeqRow).bind('blur', function() { sc_gs_form_medicos_proveedores_aiu_onblur(this, iSeqRow) })
                                             .bind('focus', function() { sc_gs_form_medicos_proveedores_aiu_onfocus(this, iSeqRow) });
  $('#id_sc_field_exento_iva' + iSeqRow).bind('blur', function() { sc_gs_form_medicos_exento_iva_onblur(this, iSeqRow) })
                                        .bind('focus', function() { sc_gs_form_medicos_exento_iva_onfocus(this, iSeqRow) });
  $('#id_sc_field_usuario' + iSeqRow).bind('blur', function() { sc_gs_form_medicos_usuario_onblur(this, iSeqRow) })
                                     .bind('focus', function() { sc_gs_form_medicos_usuario_onfocus(this, iSeqRow) });
  $('#id_sc_field_registro_gs' + iSeqRow).bind('blur', function() { sc_gs_form_medicos_registro_gs_onblur(this, iSeqRow) })
                                         .bind('focus', function() { sc_gs_form_medicos_registro_gs_onfocus(this, iSeqRow) });
  $('#id_sc_field_firma_gs' + iSeqRow).bind('blur', function() { sc_gs_form_medicos_firma_gs_onblur(this, iSeqRow) })
                                      .bind('focus', function() { sc_gs_form_medicos_firma_gs_onfocus(this, iSeqRow) });
  $('#id_sc_field_especialidad_gs' + iSeqRow).bind('blur', function() { sc_gs_form_medicos_especialidad_gs_onblur(this, iSeqRow) })
                                             .bind('focus', function() { sc_gs_form_medicos_especialidad_gs_onfocus(this, iSeqRow) });
  $('#id_sc_field_cuentas' + iSeqRow).bind('blur', function() { sc_gs_form_medicos_cuentas_onblur(this, iSeqRow) })
                                     .bind('focus', function() { sc_gs_form_medicos_cuentas_onfocus(this, iSeqRow) });
  $('#id_sc_field_docu' + iSeqRow).bind('blur', function() { sc_gs_form_medicos_docu_onblur(this, iSeqRow) })
                                  .bind('focus', function() { sc_gs_form_medicos_docu_onfocus(this, iSeqRow) });
} // scJQEventsAdd

function sc_gs_form_medicos_tipoidentificacion_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_medicos_mob_validate_tipoidentificacion();
  scCssBlur(oThis);
}

function sc_gs_form_medicos_tipoidentificacion_onchange(oThis, iSeqRow) {
  do_ajax_gs_form_medicos_mob_event_tipoidentificacion_onchange();
}

function sc_gs_form_medicos_tipoidentificacion_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_medicos_identificacion_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_medicos_mob_validate_identificacion();
  scCssBlur(oThis);
}

function sc_gs_form_medicos_identificacion_onchange(oThis, iSeqRow) {
  do_ajax_gs_form_medicos_mob_event_identificacion_onchange();
}

function sc_gs_form_medicos_identificacion_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_medicos_digito_verifica_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_medicos_mob_validate_digito_verifica();
  scCssBlur(oThis);
}

function sc_gs_form_medicos_digito_verifica_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_medicos_primer_nombre_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_medicos_mob_validate_primer_nombre();
  scCssBlur(oThis);
}

function sc_gs_form_medicos_primer_nombre_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_medicos_segundo_nombre_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_medicos_mob_validate_segundo_nombre();
  scCssBlur(oThis);
}

function sc_gs_form_medicos_segundo_nombre_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_medicos_primer_apellido_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_medicos_mob_validate_primer_apellido();
  scCssBlur(oThis);
}

function sc_gs_form_medicos_primer_apellido_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_medicos_segundo_apellido_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_medicos_mob_validate_segundo_apellido();
  scCssBlur(oThis);
}

function sc_gs_form_medicos_segundo_apellido_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_medicos_direccion_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_medicos_mob_validate_direccion();
  scCssBlur(oThis);
}

function sc_gs_form_medicos_direccion_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_medicos_pais_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_medicos_mob_validate_pais();
  scCssBlur(oThis);
}

function sc_gs_form_medicos_pais_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_medicos_departamento_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_medicos_mob_validate_departamento();
  scCssBlur(oThis);
}

function sc_gs_form_medicos_departamento_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_gs_form_medicos_municipio_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_medicos_mob_validate_municipio();
  scCssBlur(oThis);
}

function sc_gs_form_medicos_municipio_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_gs_form_medicos_telefono_contacto_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_medicos_mob_validate_telefono_contacto();
  scCssBlur(oThis);
}

function sc_gs_form_medicos_telefono_contacto_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_medicos_correo_contacto_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_medicos_mob_validate_correo_contacto();
  scCssBlur(oThis);
}

function sc_gs_form_medicos_correo_contacto_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_medicos_actividad_ciiu_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_medicos_mob_validate_actividad_ciiu();
  scCssBlur(oThis);
}

function sc_gs_form_medicos_actividad_ciiu_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_medicos_estado_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_medicos_mob_validate_estado();
  scCssBlur(oThis);
}

function sc_gs_form_medicos_estado_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_medicos_cupo_credito_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_medicos_mob_validate_cupo_credito();
  scCssBlur(oThis);
}

function sc_gs_form_medicos_cupo_credito_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_medicos_termino_pago_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_medicos_mob_validate_termino_pago();
  scCssBlur(oThis);
}

function sc_gs_form_medicos_termino_pago_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_medicos_impuestos_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_medicos_mob_validate_impuestos();
  scCssBlur(oThis);
}

function sc_gs_form_medicos_impuestos_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_medicos_dsctopronto_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_medicos_mob_validate_dsctopronto();
  scCssBlur(oThis);
}

function sc_gs_form_medicos_dsctopronto_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_medicos_regimen_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_medicos_mob_validate_regimen();
  scCssBlur(oThis);
}

function sc_gs_form_medicos_regimen_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_medicos_tiempoentrega_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_medicos_mob_validate_tiempoentrega();
  scCssBlur(oThis);
}

function sc_gs_form_medicos_tiempoentrega_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_medicos_calificacion_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_medicos_mob_validate_calificacion();
  scCssBlur(oThis);
}

function sc_gs_form_medicos_calificacion_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_medicos_tiempocompra_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_medicos_mob_validate_tiempocompra();
  scCssBlur(oThis);
}

function sc_gs_form_medicos_tiempocompra_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_medicos_actualiza_lista_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_medicos_mob_validate_actualiza_lista();
  scCssBlur(oThis);
}

function sc_gs_form_medicos_actualiza_lista_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_medicos_fecha_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_medicos_mob_validate_fecha();
  scCssBlur(oThis);
}

function sc_gs_form_medicos_fecha_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_medicos_tipo_cuenta_compra_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_medicos_mob_validate_tipo_cuenta_compra();
  scCssBlur(oThis);
}

function sc_gs_form_medicos_tipo_cuenta_compra_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_medicos_back_order_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_medicos_mob_validate_back_order();
  scCssBlur(oThis);
}

function sc_gs_form_medicos_back_order_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_medicos_proveedores_aiu_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_medicos_mob_validate_proveedores_aiu();
  scCssBlur(oThis);
}

function sc_gs_form_medicos_proveedores_aiu_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_medicos_exento_iva_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_medicos_mob_validate_exento_iva();
  scCssBlur(oThis);
}

function sc_gs_form_medicos_exento_iva_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_medicos_usuario_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_medicos_mob_validate_usuario();
  scCssBlur(oThis);
}

function sc_gs_form_medicos_usuario_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_medicos_registro_gs_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_medicos_mob_validate_registro_gs();
  scCssBlur(oThis);
}

function sc_gs_form_medicos_registro_gs_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_medicos_firma_gs_onblur(oThis, iSeqRow) {
  scCssBlur(oThis);
}

function sc_gs_form_medicos_firma_gs_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_gs_form_medicos_especialidad_gs_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_medicos_mob_validate_especialidad_gs();
  scCssBlur(oThis);
}

function sc_gs_form_medicos_especialidad_gs_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_medicos_cuentas_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_medicos_mob_validate_cuentas();
  scCssBlur(oThis);
}

function sc_gs_form_medicos_cuentas_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_medicos_docu_onblur(oThis, iSeqRow) {
  scCssBlur(oThis);
}

function sc_gs_form_medicos_docu_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function displayChange_page(page, status) {
	if ("0" == page) {
		displayChange_page_0(status);
	}
	if ("1" == page) {
		displayChange_page_1(status);
	}
	if ("4" == page) {
		displayChange_page_4(status);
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

function displayChange_page_4(status) {
	displayChange_block("6", status);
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
	displayChange_field("fecha", "", status);
	displayChange_field("estado", "", status);
}

function displayChange_block_1(status) {
	displayChange_field("primer_nombre", "", status);
	displayChange_field("segundo_nombre", "", status);
	displayChange_field("primer_apellido", "", status);
	displayChange_field("segundo_apellido", "", status);
}

function displayChange_block_2(status) {
	displayChange_field("tipoidentificacion", "", status);
	displayChange_field("identificacion", "", status);
	displayChange_field("digito_verifica", "", status);
	displayChange_field("registro_gs", "", status);
	displayChange_field("especialidad_gs", "", status);
}

function displayChange_block_3(status) {
	displayChange_field("direccion", "", status);
	displayChange_field("pais", "", status);
	displayChange_field("departamento", "", status);
	displayChange_field("municipio", "", status);
	displayChange_field("telefono_contacto", "", status);
	displayChange_field("correo_contacto", "", status);
	displayChange_field("regimen", "", status);
	displayChange_field("actividad_ciiu", "", status);
	displayChange_field("usuario", "", status);
}

function displayChange_block_4(status) {
	displayChange_field("tipo_cuenta_compra", "", status);
	displayChange_field("impuestos", "", status);
	displayChange_field("tiempoentrega", "", status);
	displayChange_field("cupo_credito", "", status);
	displayChange_field("termino_pago", "", status);
	displayChange_field("dsctopronto", "", status);
	displayChange_field("tiempocompra", "", status);
	displayChange_field("actualiza_lista", "", status);
	displayChange_field("proveedores_aiu", "", status);
	displayChange_field("exento_iva", "", status);
	displayChange_field("back_order", "", status);
	displayChange_field("calificacion", "", status);
}

function displayChange_block_5(status) {
	displayChange_field("cuentas", "", status);
}

function displayChange_block_6(status) {
	displayChange_field("docu", "", status);
	displayChange_field("firma_gs", "", status);
}

function displayChange_row(row, status) {
	displayChange_field_fecha(row, status);
	displayChange_field_estado(row, status);
	displayChange_field_primer_nombre(row, status);
	displayChange_field_segundo_nombre(row, status);
	displayChange_field_primer_apellido(row, status);
	displayChange_field_segundo_apellido(row, status);
	displayChange_field_tipoidentificacion(row, status);
	displayChange_field_identificacion(row, status);
	displayChange_field_digito_verifica(row, status);
	displayChange_field_registro_gs(row, status);
	displayChange_field_especialidad_gs(row, status);
	displayChange_field_direccion(row, status);
	displayChange_field_pais(row, status);
	displayChange_field_departamento(row, status);
	displayChange_field_municipio(row, status);
	displayChange_field_telefono_contacto(row, status);
	displayChange_field_correo_contacto(row, status);
	displayChange_field_regimen(row, status);
	displayChange_field_actividad_ciiu(row, status);
	displayChange_field_usuario(row, status);
	displayChange_field_tipo_cuenta_compra(row, status);
	displayChange_field_impuestos(row, status);
	displayChange_field_tiempoentrega(row, status);
	displayChange_field_cupo_credito(row, status);
	displayChange_field_termino_pago(row, status);
	displayChange_field_dsctopronto(row, status);
	displayChange_field_tiempocompra(row, status);
	displayChange_field_actualiza_lista(row, status);
	displayChange_field_proveedores_aiu(row, status);
	displayChange_field_exento_iva(row, status);
	displayChange_field_back_order(row, status);
	displayChange_field_calificacion(row, status);
	displayChange_field_cuentas(row, status);
	displayChange_field_docu(row, status);
	displayChange_field_firma_gs(row, status);
}

function displayChange_field(field, row, status) {
	if ("fecha" == field) {
		displayChange_field_fecha(row, status);
	}
	if ("estado" == field) {
		displayChange_field_estado(row, status);
	}
	if ("primer_nombre" == field) {
		displayChange_field_primer_nombre(row, status);
	}
	if ("segundo_nombre" == field) {
		displayChange_field_segundo_nombre(row, status);
	}
	if ("primer_apellido" == field) {
		displayChange_field_primer_apellido(row, status);
	}
	if ("segundo_apellido" == field) {
		displayChange_field_segundo_apellido(row, status);
	}
	if ("tipoidentificacion" == field) {
		displayChange_field_tipoidentificacion(row, status);
	}
	if ("identificacion" == field) {
		displayChange_field_identificacion(row, status);
	}
	if ("digito_verifica" == field) {
		displayChange_field_digito_verifica(row, status);
	}
	if ("registro_gs" == field) {
		displayChange_field_registro_gs(row, status);
	}
	if ("especialidad_gs" == field) {
		displayChange_field_especialidad_gs(row, status);
	}
	if ("direccion" == field) {
		displayChange_field_direccion(row, status);
	}
	if ("pais" == field) {
		displayChange_field_pais(row, status);
	}
	if ("departamento" == field) {
		displayChange_field_departamento(row, status);
	}
	if ("municipio" == field) {
		displayChange_field_municipio(row, status);
	}
	if ("telefono_contacto" == field) {
		displayChange_field_telefono_contacto(row, status);
	}
	if ("correo_contacto" == field) {
		displayChange_field_correo_contacto(row, status);
	}
	if ("regimen" == field) {
		displayChange_field_regimen(row, status);
	}
	if ("actividad_ciiu" == field) {
		displayChange_field_actividad_ciiu(row, status);
	}
	if ("usuario" == field) {
		displayChange_field_usuario(row, status);
	}
	if ("tipo_cuenta_compra" == field) {
		displayChange_field_tipo_cuenta_compra(row, status);
	}
	if ("impuestos" == field) {
		displayChange_field_impuestos(row, status);
	}
	if ("tiempoentrega" == field) {
		displayChange_field_tiempoentrega(row, status);
	}
	if ("cupo_credito" == field) {
		displayChange_field_cupo_credito(row, status);
	}
	if ("termino_pago" == field) {
		displayChange_field_termino_pago(row, status);
	}
	if ("dsctopronto" == field) {
		displayChange_field_dsctopronto(row, status);
	}
	if ("tiempocompra" == field) {
		displayChange_field_tiempocompra(row, status);
	}
	if ("actualiza_lista" == field) {
		displayChange_field_actualiza_lista(row, status);
	}
	if ("proveedores_aiu" == field) {
		displayChange_field_proveedores_aiu(row, status);
	}
	if ("exento_iva" == field) {
		displayChange_field_exento_iva(row, status);
	}
	if ("back_order" == field) {
		displayChange_field_back_order(row, status);
	}
	if ("calificacion" == field) {
		displayChange_field_calificacion(row, status);
	}
	if ("cuentas" == field) {
		displayChange_field_cuentas(row, status);
	}
	if ("docu" == field) {
		displayChange_field_docu(row, status);
	}
	if ("firma_gs" == field) {
		displayChange_field_firma_gs(row, status);
	}
}

function displayChange_field_fecha(row, status) {
}

function displayChange_field_estado(row, status) {
}

function displayChange_field_primer_nombre(row, status) {
}

function displayChange_field_segundo_nombre(row, status) {
}

function displayChange_field_primer_apellido(row, status) {
}

function displayChange_field_segundo_apellido(row, status) {
}

function displayChange_field_tipoidentificacion(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_tipoidentificacion__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_tipoidentificacion" + row).select2("destroy");
		}
		scJQSelect2Add(row, "tipoidentificacion");
	}
}

function displayChange_field_identificacion(row, status) {
}

function displayChange_field_digito_verifica(row, status) {
}

function displayChange_field_registro_gs(row, status) {
}

function displayChange_field_especialidad_gs(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_especialidad_gs__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_especialidad_gs" + row).select2("destroy");
		}
		scJQSelect2Add(row, "especialidad_gs");
	}
}

function displayChange_field_direccion(row, status) {
}

function displayChange_field_pais(row, status) {
}

function displayChange_field_departamento(row, status) {
}

function displayChange_field_municipio(row, status) {
}

function displayChange_field_telefono_contacto(row, status) {
}

function displayChange_field_correo_contacto(row, status) {
}

function displayChange_field_regimen(row, status) {
}

function displayChange_field_actividad_ciiu(row, status) {
}

function displayChange_field_usuario(row, status) {
}

function displayChange_field_tipo_cuenta_compra(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_tipo_cuenta_compra__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_tipo_cuenta_compra" + row).select2("destroy");
		}
		scJQSelect2Add(row, "tipo_cuenta_compra");
	}
}

function displayChange_field_impuestos(row, status) {
}

function displayChange_field_tiempoentrega(row, status) {
}

function displayChange_field_cupo_credito(row, status) {
}

function displayChange_field_termino_pago(row, status) {
}

function displayChange_field_dsctopronto(row, status) {
}

function displayChange_field_tiempocompra(row, status) {
}

function displayChange_field_actualiza_lista(row, status) {
}

function displayChange_field_proveedores_aiu(row, status) {
}

function displayChange_field_exento_iva(row, status) {
}

function displayChange_field_back_order(row, status) {
}

function displayChange_field_calificacion(row, status) {
}

function displayChange_field_cuentas(row, status) {
	if ("on" == status && typeof $("#nmsc_iframe_liga_cuentas_bancarias_proveedor_mob")[0].contentWindow.scRecreateSelect2 === "function") {
		$("#nmsc_iframe_liga_cuentas_bancarias_proveedor_mob")[0].contentWindow.scRecreateSelect2();
	}
}

function displayChange_field_docu(row, status) {
}

function displayChange_field_firma_gs(row, status) {
}

function scRecreateSelect2() {
	displayChange_field_tipoidentificacion("all", "on");
	displayChange_field_especialidad_gs("all", "on");
	displayChange_field_tipo_cuenta_compra("all", "on");
}
function scResetPagesDisplay() {
	$(".sc-form-page").show();
}

function scHidePage(pageNo) {
	$("#id_gs_form_medicos_mob_form" + pageNo).hide();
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
  $("#id_sc_field_fecha" + iSeqRow).datepicker({
    beforeShow: function(input, inst) {
      var $oField = $(this),
          aParts  = $oField.val().split(" "),
          sTime   = "";
      sc_jq_calendar_value["#id_sc_field_fecha" + iSeqRow] = $oField.val();
    },
    onClose: function(dateText, inst) {
      do_ajax_gs_form_medicos_mob_validate_fecha(iSeqRow);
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
    dateFormat: "<?php echo $this->jqueryCalendarDtFormat("" . str_replace(array('/', 'aaaa', $_SESSION['scriptcase']['reg_conf']['date_sep']), array('', 'yyyy', ''), $this->field_config['fecha']['date_format']) . "", "" . $_SESSION['scriptcase']['reg_conf']['date_sep'] . ""); ?>",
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
  $("#id_sc_field_firma_gs" + iSeqRow).fileupload({
    datatype: "json",
    url: "gs_form_medicos_mob_ul_save.php",
    dropZone: $("#hidden_field_data_firma_gs" + iSeqRow),
    formData: function() {
      return [
        {name: 'param_field', value: 'firma_gs'},
        {name: 'param_seq', value: '<?php echo $this->Ini->sc_page; ?>'},
        {name: 'upload_file_row', value: iSeqRow}
      ];
    },
    progress: function(e, data) {
      var loader, progress;
      if (data.lengthComputable && window.FormData !== undefined) {
        loader = $("#id_img_loader_firma_gs" + iSeqRow);
        progress = parseInt(data.loaded / data.total * 100, 10);
        loader.show().find("div").css("width", progress + "%");
      }
      else {
        loader = $("#id_ajax_loader_firma_gs" + iSeqRow);
        loader.show();
      }
    },
    done: function(e, data) {
      var fileData, respData, respPos, respMsg, thumbDisplay, checkDisplay, var_ajax_img_thumb, oTemp;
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
        $("#id_img_loader_firma_gs" + iSeqRow).hide();
      }
      else
      {
        $("#id_ajax_loader_firma_gs" + iSeqRow).hide();
      }
      if (null == fileData) {
        if ("" != respMsg) {
          oTemp = {"htmOutput" : "<?php echo $this->Ini->Nm_lang['lang_errm_upld_admn']; ?>"};
          scAjaxShowDebug(oTemp);
        }
        return;
      }
      if (fileData[0].error && "" != fileData[0].error) {
        var uploadErrorMessage = "";
        oResp = {};
        if ("acceptFileTypes" == fileData[0].error) {
          uploadErrorMessage = "<?php echo $this->form_encode_input($this->Ini->Nm_lang['lang_errm_file_invl']) ?>";
        }
        else if ("maxFileSize" == fileData[0].error) {
          uploadErrorMessage = "<?php echo $this->form_encode_input($this->Ini->Nm_lang['lang_errm_file_size']) ?>";
        }
        else if ("minFileSize" == fileData[0].error) {
          uploadErrorMessage = "<?php echo $this->form_encode_input($this->Ini->Nm_lang['lang_errm_file_size']) ?>";
        }
        else if ("emptyFile" == fileData[0].error) {
          uploadErrorMessage = "<?php echo $this->form_encode_input($this->Ini->Nm_lang['lang_errm_file_empty']) ?>";
        }
        scAjaxShowErrorDisplay("table", uploadErrorMessage);
        return;
      }
      $("#id_sc_field_firma_gs" + iSeqRow).val("");
      $("#id_sc_field_firma_gs_ul_name" + iSeqRow).val(fileData[0].sc_ul_name);
      $("#id_sc_field_firma_gs_ul_type" + iSeqRow).val(fileData[0].type);
      var_ajax_img_firma_gs = '<?php echo $this->Ini->path_imag_temp; ?>/' + fileData[0].sc_image_source;
      var_ajax_img_thumb = '<?php echo $this->Ini->path_imag_temp; ?>/' + fileData[0].sc_thumb_prot;
      thumbDisplay = ("" == var_ajax_img_firma_gs) ? "none" : "";
      $("#id_ajax_img_firma_gs" + iSeqRow).attr("src", var_ajax_img_thumb);
      $("#id_ajax_img_firma_gs" + iSeqRow).css("display", thumbDisplay);
      if (document.F1.temp_out1_firma_gs) {
        document.F1.temp_out_firma_gs.value = var_ajax_img_thumb;
        document.F1.temp_out1_firma_gs.value = var_ajax_img_firma_gs;
      }
      else if (document.F1.temp_out_firma_gs) {
        document.F1.temp_out_firma_gs.value = var_ajax_img_firma_gs;
      }
      checkDisplay = ("" == fileData[0].sc_random_prot.substr(12)) ? "none" : "";
      $("#chk_ajax_img_firma_gs" + iSeqRow).css("display", checkDisplay);
      $("#txt_ajax_img_firma_gs" + iSeqRow).html(fileData[0].name);
      $("#txt_ajax_img_firma_gs" + iSeqRow).css("display", checkDisplay);
      $("#id_ajax_link_firma_gs" + iSeqRow).html(fileData[0].sc_random_prot.substr(12));
    }
  });

} // scJQUploadAdd

<?php

if (isset($GLOBALS['erro_incl']) && 1 == $GLOBALS['erro_incl'] && isset($this->ul_info_docu) && '' != $this->ul_info_docu)
{
    $aTmpUploads = explode('@scl@', $this->ul_info_docu);
?>
var scUploadCount_docu = <?php echo sizeof($aTmpUploads); ?>;
var scUploadQueue_docu = new Array("<?php echo implode('", "', $aTmpUploads); ?>");
<?php
}
else
{
?>
var scUploadCount_docu = 0;
var scUploadQueue_docu = new Array();
<?php
}

?>
function scJQMultiUploadAdd(iSeqRow) {
  $("#id_sc_field_docu" + iSeqRow).fileupload({
    datatype: "json",
    url: "gs_form_medicos_mob_ul_save.php",
    dropZone: $("#id_sc_dragdrop_docu" + iSeqRow),
    formData: function() {
      return [
        {name: 'param_field', value: 'docu'},
        {name: 'param_seq', value: '<?php echo $this->Ini->sc_page; ?>'},
        {name: 'upload_file_row', value: iSeqRow}
      ];
    },
    add: function (e, data) {
      var $elemSubmit, $divUpload, htmlUpload;
      $elemSubmit = $("#id_sc_submit_docu" + iSeqRow);
      if (!$elemSubmit.hasClass("sc_upload_submit")) {
        $elemSubmit.click(function () {
          data.submit();
        }).add("sc_upload_submit");
      }
      $divUpload = $("#id_sc_upload_todo_docu" + iSeqRow);
      $.each(data.files, function (index, file) {
        htmlUpload = $("<table id='id_sc_file_" + file.name + "' style='border-collapse: collapse; border-width: 0'><tr><td class='sc_ui_mu_status_docu' style='padding: 1px 5px 1px 2px'>" + file.name + "</td><td style='padding: 1px 5px'><?php echo $this->Ini->Nm_lang['lang_errm_mu_pending'] ?></td></table>");
        $divUpload.append(htmlUpload);
      });
      sc_mupload_ok = false;
      scJQMultiFixStatus("docu");
    },
    progressall: function (e, data) {
      var loader, progress;
      if (data.lengthComputable && window.FormData !== undefined) {
        loader = $("#id_img_loader_docu" + iSeqRow);
        progress = parseInt(data.loaded / data.total * 100, 10);
        loader.show().find("div").css("width", progress + "%");
      }
      else {
        loader = $("#id_ajax_loader_docu" + iSeqRow);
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
        $loader = $("#id_img_loader_docu" + iSeqRow);
        $loader.hide();
      }
      else
      {
        $loader = $("#id_ajax_loader_docu" + iSeqRow);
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
      $elemSubmit = $("#id_sc_submit_docu" + iSeqRow);
      $elemSubmit.unbind("click").removeClass("sc_upload_submit");
      $divUploadTodo = $("#id_sc_upload_todo_docu" + iSeqRow);
      $divUploadTodo.html("");
      $divUploadDone = $("#id_sc_upload_done_docu" + iSeqRow);
      for (i = 0; i < fileData.length; i++) {
        scUploadCount_docu++;
        scUploadQueue_docu.push("add@sci@" + fileData[i].name_prot + "@sci@" + fileData[i].sc_random_prot + "@sci@" + scUploadCount_docu);
        $divUploadDone.html($divUploadDone.html() + "<table id='id_sc_fileok_docu_" + scUploadCount_docu + "' style='border-collapse: collapse; border-width: 0'><tr><td class='sc_ui_mu_status_docu' style='padding: 1px 5px 1px 2px; white-space: nowrap'>" + fileData[i].name + "&nbsp;<a href='javascript:scJQMultiUploadCancel_docu(" + scUploadCount_docu + ")'><img src='<?php echo $this->Ini->path_icones ?>/scriptcase__NM__trash.gif' style='border-width: 0; vertical-align: middle'></a></td><td style='padding: 1px 5px'><?php echo $this->Ini->Nm_lang['lang_errm_mu_complete'] ?></td></tr></table>");
      }
      sc_mupload_ok = true;
      scJQMultiFixStatus("docu");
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

function scJQMultiUploadPrepare_docu() {
  var i, $delItems = $(".id_mu_chkbx_docu:checked");
  for (i = 0; i < $delItems.length; i++) {
    scUploadCount_docu++;
    scUploadQueue_docu.push("del@sci@" + $($delItems[i]).val() + "@sci@@sci@" + scUploadCount_docu);
  }
  return scUploadQueue_docu.join("@scl@");
} // scJQMultiUploadPrepare_docu

function scJQMultiUploadCancel_docu(itemIndex) {
  var i, ulInfo;
  for (i = 0; i < scUploadQueue_docu.length; i++) {
    ulInfo = scUploadQueue_docu[i].split("@sci@");
    if (ulInfo[3] == itemIndex) {
      scUploadQueue_docu.splice(i, 1);
      $("#id_sc_fileok_docu_" + itemIndex).hide();
    }
  }
} // scJQMultiUploadCancel_docu

function scJQSelect2Add(seqRow, specificField) {
  if (null == specificField || "tipoidentificacion" == specificField) {
    scJQSelect2Add_tipoidentificacion(seqRow);
  }
  if (null == specificField || "especialidad_gs" == specificField) {
    scJQSelect2Add_especialidad_gs(seqRow);
  }
  if (null == specificField || "tipo_cuenta_compra" == specificField) {
    scJQSelect2Add_tipo_cuenta_compra(seqRow);
  }
} // scJQSelect2Add

function scJQSelect2Add_tipoidentificacion(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_tipoidentificacion_obj" : "#id_sc_field_tipoidentificacion" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_tipoidentificacion_obj',
      dropdownCssClass: 'css_tipoidentificacion_obj',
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

function scJQSelect2Add_especialidad_gs(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_especialidad_gs_obj" : "#id_sc_field_especialidad_gs" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_especialidad_gs_obj',
      dropdownCssClass: 'css_especialidad_gs_obj',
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

function scJQSelect2Add_tipo_cuenta_compra(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_tipo_cuenta_compra_obj" : "#id_sc_field_tipo_cuenta_compra" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_tipo_cuenta_compra_obj',
      dropdownCssClass: 'css_tipo_cuenta_compra_obj',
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
  scJQMultiUploadAdd(iLine);
  scJQSelect2Add(iLine);
  setTimeout(function () { if ('function' == typeof displayChange_field_tipoidentificacion) { displayChange_field_tipoidentificacion(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_especialidad_gs) { displayChange_field_especialidad_gs(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_tipo_cuenta_compra) { displayChange_field_tipo_cuenta_compra(iLine, "on"); } }, 150);
} // scJQElementsAdd

