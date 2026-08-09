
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
      case 'codigoproveedor':
      case 'estado':
      case 'tipoidentificacion':
      case 'identificacion':
      case 'digito_verifica':
      case 'primer_nombre':
      case 'segundo_nombre':
      case 'primer_apellido':
      case 'segundo_apellido':
      case 'razon_social':
      case 'nom_comercial':
      case 'direccion':
      case 'pais':
      case 'departamento':
      case 'municipio':
      case 'representante_legal':
      case 'regimen':
      case 'actividad_ciiu':
      case 'descrip':
        sc_exib_ocult_pag('proveedor_centrocosto_mob_form0');
        break;
      case 'banco':
      case 'sucursal':
      case 'tipo_cuenta':
      case 'numero_cuenta':
      case 'tiempoentrega':
      case 'calificacion':
      case 'cupo_credito':
      case 'termino_pago':
      case 'dsctopie':
      case 'dsctopronto':
      case 'impuestos':
        sc_exib_ocult_pag('proveedor_centrocosto_mob_form1');
        break;
      case 'contacto':
      case 'cargo_contacto':
      case 'telefono_contacto':
      case 'correo_contacto':
      case 'telefono_empresa':
      case 'pagina_web':
      case 'otr':
        sc_exib_ocult_pag('proveedor_centrocosto_mob_form2');
        break;
      case 'otras':
        sc_exib_ocult_pag('proveedor_centrocosto_mob_form3');
        break;
      case 'docu':
        sc_exib_ocult_pag('proveedor_centrocosto_mob_form4');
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
  scEventControl_data["codigoproveedor" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["estado" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["tipoidentificacion" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["identificacion" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["digito_verifica" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["primer_nombre" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["segundo_nombre" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["primer_apellido" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["segundo_apellido" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["razon_social" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["nom_comercial" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["direccion" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["pais" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["departamento" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["municipio" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["representante_legal" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["regimen" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["actividad_ciiu" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["descrip" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["banco" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["sucursal" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["tipo_cuenta" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["numero_cuenta" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["tiempoentrega" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["calificacion" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["cupo_credito" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["termino_pago" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["dsctopie" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["dsctopronto" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["impuestos" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["contacto" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["cargo_contacto" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["telefono_contacto" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["correo_contacto" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["telefono_empresa" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["pagina_web" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["otr" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["otras" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["docu" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["codigoproveedor" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["codigoproveedor" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["estado" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["estado" + iSeqRow]["change"]) {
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
  if (scEventControl_data["razon_social" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["razon_social" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["nom_comercial" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["nom_comercial" + iSeqRow]["change"]) {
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
  if (scEventControl_data["representante_legal" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["representante_legal" + iSeqRow]["change"]) {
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
  if (scEventControl_data["descrip" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["descrip" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["banco" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["banco" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["sucursal" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["sucursal" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["tipo_cuenta" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tipo_cuenta" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["numero_cuenta" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["numero_cuenta" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["tiempoentrega" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tiempoentrega" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["calificacion" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["calificacion" + iSeqRow]["change"]) {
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
  if (scEventControl_data["dsctopie" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["dsctopie" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["dsctopronto" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["dsctopronto" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["impuestos" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["impuestos" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["contacto" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["contacto" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cargo_contacto" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cargo_contacto" + iSeqRow]["change"]) {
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
  if (scEventControl_data["telefono_empresa" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["telefono_empresa" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["pagina_web" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["pagina_web" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["otr" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["otr" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["otras" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["otras" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["docu" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["docu" + iSeqRow]["change"]) {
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
  if ("pais" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("departamento" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("municipio" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("regimen" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("actividad_ciiu" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("banco" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("sucursal" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("tipo_cuenta" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("actividad_ciiu" + iSeq == fieldName) {
    scEventControl_data[fieldName]["change"]   = true;
    scEventControl_data[fieldName]["original"] = $(oField).val();
    return;
  }
  if ("tipoidentificacion" + iSeq == fieldName) {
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
  $('#id_sc_field_codigoproveedor' + iSeqRow).bind('blur', function() { sc_proveedor_centrocosto_codigoproveedor_onblur(this, iSeqRow) })
                                             .bind('focus', function() { sc_proveedor_centrocosto_codigoproveedor_onfocus(this, iSeqRow) });
  $('#id_sc_field_tipoidentificacion' + iSeqRow).bind('blur', function() { sc_proveedor_centrocosto_tipoidentificacion_onblur(this, iSeqRow) })
                                                .bind('change', function() { sc_proveedor_centrocosto_tipoidentificacion_onchange(this, iSeqRow) })
                                                .bind('focus', function() { sc_proveedor_centrocosto_tipoidentificacion_onfocus(this, iSeqRow) });
  $('#id_sc_field_identificacion' + iSeqRow).bind('blur', function() { sc_proveedor_centrocosto_identificacion_onblur(this, iSeqRow) })
                                            .bind('focus', function() { sc_proveedor_centrocosto_identificacion_onfocus(this, iSeqRow) });
  $('#id_sc_field_digito_verifica' + iSeqRow).bind('blur', function() { sc_proveedor_centrocosto_digito_verifica_onblur(this, iSeqRow) })
                                             .bind('focus', function() { sc_proveedor_centrocosto_digito_verifica_onfocus(this, iSeqRow) });
  $('#id_sc_field_primer_nombre' + iSeqRow).bind('blur', function() { sc_proveedor_centrocosto_primer_nombre_onblur(this, iSeqRow) })
                                           .bind('focus', function() { sc_proveedor_centrocosto_primer_nombre_onfocus(this, iSeqRow) });
  $('#id_sc_field_segundo_nombre' + iSeqRow).bind('blur', function() { sc_proveedor_centrocosto_segundo_nombre_onblur(this, iSeqRow) })
                                            .bind('focus', function() { sc_proveedor_centrocosto_segundo_nombre_onfocus(this, iSeqRow) });
  $('#id_sc_field_primer_apellido' + iSeqRow).bind('blur', function() { sc_proveedor_centrocosto_primer_apellido_onblur(this, iSeqRow) })
                                             .bind('focus', function() { sc_proveedor_centrocosto_primer_apellido_onfocus(this, iSeqRow) });
  $('#id_sc_field_segundo_apellido' + iSeqRow).bind('blur', function() { sc_proveedor_centrocosto_segundo_apellido_onblur(this, iSeqRow) })
                                              .bind('focus', function() { sc_proveedor_centrocosto_segundo_apellido_onfocus(this, iSeqRow) });
  $('#id_sc_field_razon_social' + iSeqRow).bind('blur', function() { sc_proveedor_centrocosto_razon_social_onblur(this, iSeqRow) })
                                          .bind('focus', function() { sc_proveedor_centrocosto_razon_social_onfocus(this, iSeqRow) });
  $('#id_sc_field_nom_comercial' + iSeqRow).bind('blur', function() { sc_proveedor_centrocosto_nom_comercial_onblur(this, iSeqRow) })
                                           .bind('focus', function() { sc_proveedor_centrocosto_nom_comercial_onfocus(this, iSeqRow) });
  $('#id_sc_field_direccion' + iSeqRow).bind('blur', function() { sc_proveedor_centrocosto_direccion_onblur(this, iSeqRow) })
                                       .bind('focus', function() { sc_proveedor_centrocosto_direccion_onfocus(this, iSeqRow) });
  $('#id_sc_field_pais' + iSeqRow).bind('blur', function() { sc_proveedor_centrocosto_pais_onblur(this, iSeqRow) })
                                  .bind('change', function() { sc_proveedor_centrocosto_pais_onchange(this, iSeqRow) })
                                  .bind('focus', function() { sc_proveedor_centrocosto_pais_onfocus(this, iSeqRow) });
  $('#id_sc_field_departamento' + iSeqRow).bind('blur', function() { sc_proveedor_centrocosto_departamento_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_proveedor_centrocosto_departamento_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_proveedor_centrocosto_departamento_onfocus(this, iSeqRow) });
  $('#id_sc_field_municipio' + iSeqRow).bind('blur', function() { sc_proveedor_centrocosto_municipio_onblur(this, iSeqRow) })
                                       .bind('focus', function() { sc_proveedor_centrocosto_municipio_onfocus(this, iSeqRow) });
  $('#id_sc_field_telefono_empresa' + iSeqRow).bind('blur', function() { sc_proveedor_centrocosto_telefono_empresa_onblur(this, iSeqRow) })
                                              .bind('focus', function() { sc_proveedor_centrocosto_telefono_empresa_onfocus(this, iSeqRow) });
  $('#id_sc_field_contacto' + iSeqRow).bind('blur', function() { sc_proveedor_centrocosto_contacto_onblur(this, iSeqRow) })
                                      .bind('focus', function() { sc_proveedor_centrocosto_contacto_onfocus(this, iSeqRow) });
  $('#id_sc_field_cargo_contacto' + iSeqRow).bind('blur', function() { sc_proveedor_centrocosto_cargo_contacto_onblur(this, iSeqRow) })
                                            .bind('focus', function() { sc_proveedor_centrocosto_cargo_contacto_onfocus(this, iSeqRow) });
  $('#id_sc_field_telefono_contacto' + iSeqRow).bind('blur', function() { sc_proveedor_centrocosto_telefono_contacto_onblur(this, iSeqRow) })
                                               .bind('focus', function() { sc_proveedor_centrocosto_telefono_contacto_onfocus(this, iSeqRow) });
  $('#id_sc_field_correo_contacto' + iSeqRow).bind('blur', function() { sc_proveedor_centrocosto_correo_contacto_onblur(this, iSeqRow) })
                                             .bind('focus', function() { sc_proveedor_centrocosto_correo_contacto_onfocus(this, iSeqRow) });
  $('#id_sc_field_pagina_web' + iSeqRow).bind('blur', function() { sc_proveedor_centrocosto_pagina_web_onblur(this, iSeqRow) })
                                        .bind('focus', function() { sc_proveedor_centrocosto_pagina_web_onfocus(this, iSeqRow) });
  $('#id_sc_field_representante_legal' + iSeqRow).bind('blur', function() { sc_proveedor_centrocosto_representante_legal_onblur(this, iSeqRow) })
                                                 .bind('focus', function() { sc_proveedor_centrocosto_representante_legal_onfocus(this, iSeqRow) });
  $('#id_sc_field_actividad_ciiu' + iSeqRow).bind('blur', function() { sc_proveedor_centrocosto_actividad_ciiu_onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_proveedor_centrocosto_actividad_ciiu_onchange(this, iSeqRow) })
                                            .bind('focus', function() { sc_proveedor_centrocosto_actividad_ciiu_onfocus(this, iSeqRow) });
  $('#id_sc_field_banco' + iSeqRow).bind('blur', function() { sc_proveedor_centrocosto_banco_onblur(this, iSeqRow) })
                                   .bind('change', function() { sc_proveedor_centrocosto_banco_onchange(this, iSeqRow) })
                                   .bind('focus', function() { sc_proveedor_centrocosto_banco_onfocus(this, iSeqRow) });
  $('#id_sc_field_sucursal' + iSeqRow).bind('blur', function() { sc_proveedor_centrocosto_sucursal_onblur(this, iSeqRow) })
                                      .bind('focus', function() { sc_proveedor_centrocosto_sucursal_onfocus(this, iSeqRow) });
  $('#id_sc_field_tipo_cuenta' + iSeqRow).bind('blur', function() { sc_proveedor_centrocosto_tipo_cuenta_onblur(this, iSeqRow) })
                                         .bind('focus', function() { sc_proveedor_centrocosto_tipo_cuenta_onfocus(this, iSeqRow) });
  $('#id_sc_field_numero_cuenta' + iSeqRow).bind('blur', function() { sc_proveedor_centrocosto_numero_cuenta_onblur(this, iSeqRow) })
                                           .bind('focus', function() { sc_proveedor_centrocosto_numero_cuenta_onfocus(this, iSeqRow) });
  $('#id_sc_field_estado' + iSeqRow).bind('blur', function() { sc_proveedor_centrocosto_estado_onblur(this, iSeqRow) })
                                    .bind('focus', function() { sc_proveedor_centrocosto_estado_onfocus(this, iSeqRow) });
  $('#id_sc_field_cupo_credito' + iSeqRow).bind('blur', function() { sc_proveedor_centrocosto_cupo_credito_onblur(this, iSeqRow) })
                                          .bind('focus', function() { sc_proveedor_centrocosto_cupo_credito_onfocus(this, iSeqRow) });
  $('#id_sc_field_termino_pago' + iSeqRow).bind('blur', function() { sc_proveedor_centrocosto_termino_pago_onblur(this, iSeqRow) })
                                          .bind('focus', function() { sc_proveedor_centrocosto_termino_pago_onfocus(this, iSeqRow) });
  $('#id_sc_field_impuestos' + iSeqRow).bind('blur', function() { sc_proveedor_centrocosto_impuestos_onblur(this, iSeqRow) })
                                       .bind('focus', function() { sc_proveedor_centrocosto_impuestos_onfocus(this, iSeqRow) });
  $('#id_sc_field_dsctopie' + iSeqRow).bind('blur', function() { sc_proveedor_centrocosto_dsctopie_onblur(this, iSeqRow) })
                                      .bind('focus', function() { sc_proveedor_centrocosto_dsctopie_onfocus(this, iSeqRow) });
  $('#id_sc_field_dsctopronto' + iSeqRow).bind('blur', function() { sc_proveedor_centrocosto_dsctopronto_onblur(this, iSeqRow) })
                                         .bind('focus', function() { sc_proveedor_centrocosto_dsctopronto_onfocus(this, iSeqRow) });
  $('#id_sc_field_regimen' + iSeqRow).bind('blur', function() { sc_proveedor_centrocosto_regimen_onblur(this, iSeqRow) })
                                     .bind('focus', function() { sc_proveedor_centrocosto_regimen_onfocus(this, iSeqRow) });
  $('#id_sc_field_tiempoentrega' + iSeqRow).bind('blur', function() { sc_proveedor_centrocosto_tiempoentrega_onblur(this, iSeqRow) })
                                           .bind('focus', function() { sc_proveedor_centrocosto_tiempoentrega_onfocus(this, iSeqRow) });
  $('#id_sc_field_calificacion' + iSeqRow).bind('blur', function() { sc_proveedor_centrocosto_calificacion_onblur(this, iSeqRow) })
                                          .bind('focus', function() { sc_proveedor_centrocosto_calificacion_onfocus(this, iSeqRow) });
  $('#id_sc_field_descrip' + iSeqRow).bind('blur', function() { sc_proveedor_centrocosto_descrip_onblur(this, iSeqRow) })
                                     .bind('focus', function() { sc_proveedor_centrocosto_descrip_onfocus(this, iSeqRow) });
  $('#id_sc_field_docu' + iSeqRow).bind('blur', function() { sc_proveedor_centrocosto_docu_onblur(this, iSeqRow) })
                                  .bind('focus', function() { sc_proveedor_centrocosto_docu_onfocus(this, iSeqRow) });
  $('#id_sc_field_otras' + iSeqRow).bind('blur', function() { sc_proveedor_centrocosto_otras_onblur(this, iSeqRow) })
                                   .bind('focus', function() { sc_proveedor_centrocosto_otras_onfocus(this, iSeqRow) });
  $('#id_sc_field_otr' + iSeqRow).bind('blur', function() { sc_proveedor_centrocosto_otr_onblur(this, iSeqRow) })
                                 .bind('focus', function() { sc_proveedor_centrocosto_otr_onfocus(this, iSeqRow) });
} // scJQEventsAdd

function sc_proveedor_centrocosto_codigoproveedor_onblur(oThis, iSeqRow) {
  do_ajax_proveedor_centrocosto_mob_validate_codigoproveedor();
  scCssBlur(oThis);
}

function sc_proveedor_centrocosto_codigoproveedor_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_proveedor_centrocosto_tipoidentificacion_onblur(oThis, iSeqRow) {
  do_ajax_proveedor_centrocosto_mob_validate_tipoidentificacion();
  scCssBlur(oThis);
}

function sc_proveedor_centrocosto_tipoidentificacion_onchange(oThis, iSeqRow) {
  do_ajax_proveedor_centrocosto_mob_event_tipoidentificacion_onchange();
}

function sc_proveedor_centrocosto_tipoidentificacion_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_proveedor_centrocosto_identificacion_onblur(oThis, iSeqRow) {
  do_ajax_proveedor_centrocosto_mob_validate_identificacion();
  scCssBlur(oThis);
}

function sc_proveedor_centrocosto_identificacion_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_proveedor_centrocosto_digito_verifica_onblur(oThis, iSeqRow) {
  do_ajax_proveedor_centrocosto_mob_validate_digito_verifica();
  scCssBlur(oThis);
}

function sc_proveedor_centrocosto_digito_verifica_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_proveedor_centrocosto_primer_nombre_onblur(oThis, iSeqRow) {
  do_ajax_proveedor_centrocosto_mob_validate_primer_nombre();
  scCssBlur(oThis);
}

function sc_proveedor_centrocosto_primer_nombre_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_proveedor_centrocosto_segundo_nombre_onblur(oThis, iSeqRow) {
  do_ajax_proveedor_centrocosto_mob_validate_segundo_nombre();
  scCssBlur(oThis);
}

function sc_proveedor_centrocosto_segundo_nombre_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_proveedor_centrocosto_primer_apellido_onblur(oThis, iSeqRow) {
  do_ajax_proveedor_centrocosto_mob_validate_primer_apellido();
  scCssBlur(oThis);
}

function sc_proveedor_centrocosto_primer_apellido_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_proveedor_centrocosto_segundo_apellido_onblur(oThis, iSeqRow) {
  do_ajax_proveedor_centrocosto_mob_validate_segundo_apellido();
  scCssBlur(oThis);
}

function sc_proveedor_centrocosto_segundo_apellido_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_proveedor_centrocosto_razon_social_onblur(oThis, iSeqRow) {
  do_ajax_proveedor_centrocosto_mob_validate_razon_social();
  scCssBlur(oThis);
}

function sc_proveedor_centrocosto_razon_social_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_proveedor_centrocosto_nom_comercial_onblur(oThis, iSeqRow) {
  do_ajax_proveedor_centrocosto_mob_validate_nom_comercial();
  scCssBlur(oThis);
}

function sc_proveedor_centrocosto_nom_comercial_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_proveedor_centrocosto_direccion_onblur(oThis, iSeqRow) {
  do_ajax_proveedor_centrocosto_mob_validate_direccion();
  scCssBlur(oThis);
}

function sc_proveedor_centrocosto_direccion_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_proveedor_centrocosto_pais_onblur(oThis, iSeqRow) {
  do_ajax_proveedor_centrocosto_mob_validate_pais();
  scCssBlur(oThis);
}

function sc_proveedor_centrocosto_pais_onchange(oThis, iSeqRow) {
  do_ajax_proveedor_centrocosto_mob_refresh_pais();
}

function sc_proveedor_centrocosto_pais_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_proveedor_centrocosto_departamento_onblur(oThis, iSeqRow) {
  do_ajax_proveedor_centrocosto_mob_validate_departamento();
  scCssBlur(oThis);
}

function sc_proveedor_centrocosto_departamento_onchange(oThis, iSeqRow) {
  do_ajax_proveedor_centrocosto_mob_refresh_departamento();
}

function sc_proveedor_centrocosto_departamento_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_proveedor_centrocosto_municipio_onblur(oThis, iSeqRow) {
  do_ajax_proveedor_centrocosto_mob_validate_municipio();
  scCssBlur(oThis);
}

function sc_proveedor_centrocosto_municipio_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_proveedor_centrocosto_telefono_empresa_onblur(oThis, iSeqRow) {
  do_ajax_proveedor_centrocosto_mob_validate_telefono_empresa();
  scCssBlur(oThis);
}

function sc_proveedor_centrocosto_telefono_empresa_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_proveedor_centrocosto_contacto_onblur(oThis, iSeqRow) {
  do_ajax_proveedor_centrocosto_mob_validate_contacto();
  scCssBlur(oThis);
}

function sc_proveedor_centrocosto_contacto_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_proveedor_centrocosto_cargo_contacto_onblur(oThis, iSeqRow) {
  do_ajax_proveedor_centrocosto_mob_validate_cargo_contacto();
  scCssBlur(oThis);
}

function sc_proveedor_centrocosto_cargo_contacto_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_proveedor_centrocosto_telefono_contacto_onblur(oThis, iSeqRow) {
  do_ajax_proveedor_centrocosto_mob_validate_telefono_contacto();
  scCssBlur(oThis);
}

function sc_proveedor_centrocosto_telefono_contacto_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_proveedor_centrocosto_correo_contacto_onblur(oThis, iSeqRow) {
  do_ajax_proveedor_centrocosto_mob_validate_correo_contacto();
  scCssBlur(oThis);
}

function sc_proveedor_centrocosto_correo_contacto_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_proveedor_centrocosto_pagina_web_onblur(oThis, iSeqRow) {
  do_ajax_proveedor_centrocosto_mob_validate_pagina_web();
  scCssBlur(oThis);
}

function sc_proveedor_centrocosto_pagina_web_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_proveedor_centrocosto_representante_legal_onblur(oThis, iSeqRow) {
  do_ajax_proveedor_centrocosto_mob_validate_representante_legal();
  scCssBlur(oThis);
}

function sc_proveedor_centrocosto_representante_legal_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_proveedor_centrocosto_actividad_ciiu_onblur(oThis, iSeqRow) {
  do_ajax_proveedor_centrocosto_mob_validate_actividad_ciiu();
  scCssBlur(oThis);
}

function sc_proveedor_centrocosto_actividad_ciiu_onchange(oThis, iSeqRow) {
  do_ajax_proveedor_centrocosto_mob_event_actividad_ciiu_onchange();
}

function sc_proveedor_centrocosto_actividad_ciiu_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_proveedor_centrocosto_banco_onblur(oThis, iSeqRow) {
  do_ajax_proveedor_centrocosto_mob_validate_banco();
  scCssBlur(oThis);
}

function sc_proveedor_centrocosto_banco_onchange(oThis, iSeqRow) {
  do_ajax_proveedor_centrocosto_mob_refresh_banco();
}

function sc_proveedor_centrocosto_banco_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_proveedor_centrocosto_sucursal_onblur(oThis, iSeqRow) {
  do_ajax_proveedor_centrocosto_mob_validate_sucursal();
  scCssBlur(oThis);
}

function sc_proveedor_centrocosto_sucursal_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_proveedor_centrocosto_tipo_cuenta_onblur(oThis, iSeqRow) {
  do_ajax_proveedor_centrocosto_mob_validate_tipo_cuenta();
  scCssBlur(oThis);
}

function sc_proveedor_centrocosto_tipo_cuenta_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_proveedor_centrocosto_numero_cuenta_onblur(oThis, iSeqRow) {
  do_ajax_proveedor_centrocosto_mob_validate_numero_cuenta();
  scCssBlur(oThis);
}

function sc_proveedor_centrocosto_numero_cuenta_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_proveedor_centrocosto_estado_onblur(oThis, iSeqRow) {
  do_ajax_proveedor_centrocosto_mob_validate_estado();
  scCssBlur(oThis);
}

function sc_proveedor_centrocosto_estado_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_proveedor_centrocosto_cupo_credito_onblur(oThis, iSeqRow) {
  do_ajax_proveedor_centrocosto_mob_validate_cupo_credito();
  scCssBlur(oThis);
}

function sc_proveedor_centrocosto_cupo_credito_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_proveedor_centrocosto_termino_pago_onblur(oThis, iSeqRow) {
  do_ajax_proveedor_centrocosto_mob_validate_termino_pago();
  scCssBlur(oThis);
}

function sc_proveedor_centrocosto_termino_pago_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_proveedor_centrocosto_impuestos_onblur(oThis, iSeqRow) {
  do_ajax_proveedor_centrocosto_mob_validate_impuestos();
  scCssBlur(oThis);
}

function sc_proveedor_centrocosto_impuestos_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_proveedor_centrocosto_dsctopie_onblur(oThis, iSeqRow) {
  do_ajax_proveedor_centrocosto_mob_validate_dsctopie();
  scCssBlur(oThis);
}

function sc_proveedor_centrocosto_dsctopie_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_proveedor_centrocosto_dsctopronto_onblur(oThis, iSeqRow) {
  do_ajax_proveedor_centrocosto_mob_validate_dsctopronto();
  scCssBlur(oThis);
}

function sc_proveedor_centrocosto_dsctopronto_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_proveedor_centrocosto_regimen_onblur(oThis, iSeqRow) {
  do_ajax_proveedor_centrocosto_mob_validate_regimen();
  scCssBlur(oThis);
}

function sc_proveedor_centrocosto_regimen_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_proveedor_centrocosto_tiempoentrega_onblur(oThis, iSeqRow) {
  do_ajax_proveedor_centrocosto_mob_validate_tiempoentrega();
  scCssBlur(oThis);
}

function sc_proveedor_centrocosto_tiempoentrega_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_proveedor_centrocosto_calificacion_onblur(oThis, iSeqRow) {
  do_ajax_proveedor_centrocosto_mob_validate_calificacion();
  scCssBlur(oThis);
}

function sc_proveedor_centrocosto_calificacion_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_proveedor_centrocosto_descrip_onblur(oThis, iSeqRow) {
  do_ajax_proveedor_centrocosto_mob_validate_descrip();
  scCssBlur(oThis);
}

function sc_proveedor_centrocosto_descrip_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_proveedor_centrocosto_docu_onblur(oThis, iSeqRow) {
  scCssBlur(oThis);
}

function sc_proveedor_centrocosto_docu_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_proveedor_centrocosto_otras_onblur(oThis, iSeqRow) {
  do_ajax_proveedor_centrocosto_mob_validate_otras();
  scCssBlur(oThis);
}

function sc_proveedor_centrocosto_otras_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_proveedor_centrocosto_otr_onblur(oThis, iSeqRow) {
  do_ajax_proveedor_centrocosto_mob_validate_otr();
  scCssBlur(oThis);
}

function sc_proveedor_centrocosto_otr_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function scResetPagesDisplay() {
        $(".sc-form-page").show();
}

function scHidePage(pageNo) {
        $("#id_proveedor_centrocosto_mob_form" + pageNo).hide();
}

function scCheckNoPageSelected() {
        if (!$(".sc-form-page").filter(".scTabActive").filter(":visible").length) {
                var inactiveTabs = $(".sc-form-page").filter(".scTabInactive").filter(":visible");
                if (inactiveTabs.length) {
                        var tabNo = $(inactiveTabs[0]).attr("id").substr(33);
                }
        }
}
function scJQUploadAdd(iSeqRow) {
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
    url: "proveedor_centrocosto_mob_ul_save.php",
    dropZone: "",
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
        htmlUpload = $("<table id='id_sc_file_" + file.name + "' style='border-collapse: collapse; border-width: 0'><tr><td style='padding: 0'><img src='" + sc_img_mupload_pending + "' style='border-width: 0' title='<?php echo $this->Ini->Nm_lang['lang_upload_pending'] ?>' /></td><td class='sc_ui_mu_status_docu' style='padding: 1px 5px 1px 2px'>" + file.name + "</td><td style='padding: 1px 5px'><?php echo $this->Ini->Nm_lang['lang_errm_mu_pending'] ?></td></table>");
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
        $divUploadDone.html($divUploadDone.html() + "<table id='id_sc_fileok_docu_" + scUploadCount_docu + "' style='border-collapse: collapse; border-width: 0'><tr><td style='padding: 0'><img src='" + sc_img_mupload_finished + "' style='border-width: 0' title='<?php echo $this->Ini->Nm_lang['lang_upload_completed'] ?>' /></td><td class='sc_ui_mu_status_docu' style='padding: 1px 5px 1px 2px; white-space: nowrap'>" + fileData[i].name + "&nbsp;<a href='javascript:scJQMultiUploadCancel_docu(" + scUploadCount_docu + ")'><img src='<?php echo $this->Ini->path_icones ?>/scriptcase__NM__trash.gif' style='border-width: 0; vertical-align: middle'></a></td><td style='padding: 1px 5px'><?php echo $this->Ini->Nm_lang['lang_errm_mu_complete'] ?></td></tr></table>");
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
