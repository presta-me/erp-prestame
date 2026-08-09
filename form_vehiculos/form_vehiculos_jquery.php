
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
      case 'estado':
      case 'empresa_subcentrocosto_id':
      case 'licencia_transito':
      case 'fecha_exp':
      case 'placa':
      case 'marca':
      case 'linea':
      case 'modelo':
      case 'cilindraje':
      case 'tipo_conbustible':
      case 'color':
      case 'motor':
      case 'chasis':
      case 'kilometraje':
      case 'fecha_compra':
      case 'proveedor':
      case 'tipo_equipo':
      case 'propietario':
      case 'observ':
        sc_exib_ocult_pag('form_vehiculos_form0');
        break;
      case 'doc':
        sc_exib_ocult_pag('form_vehiculos_form1');
        break;
      case 'servici':
        sc_exib_ocult_pag('form_vehiculos_form2');
        break;
      case 'foto':
        sc_exib_ocult_pag('form_vehiculos_form3');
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
  scEventControl_data["estado" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["empresa_subcentrocosto_id" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["licencia_transito" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["fecha_exp" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["placa" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["marca" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["linea" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["modelo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cilindraje" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["tipo_conbustible" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["color" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["motor" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["chasis" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["kilometraje" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["fecha_compra" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["proveedor" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["tipo_equipo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["propietario" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["observ" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["doc" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["servici" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["foto" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["estado" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["estado" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["empresa_subcentrocosto_id" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["empresa_subcentrocosto_id" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["licencia_transito" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["licencia_transito" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["fecha_exp" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["fecha_exp" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["placa" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["placa" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["marca" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["marca" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["linea" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["linea" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["modelo" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["modelo" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cilindraje" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cilindraje" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["tipo_conbustible" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tipo_conbustible" + iSeqRow]["change"]) {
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
  if (scEventControl_data["kilometraje" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["kilometraje" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["fecha_compra" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["fecha_compra" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["proveedor" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["proveedor" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["tipo_equipo" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tipo_equipo" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["propietario" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["propietario" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["observ" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["observ" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["doc" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["doc" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["servici" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["servici" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["foto" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["foto" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["proveedor" + iSeqRow]["autocomp"]) {
    return true;
  }
  if (scEventControl_data["propietario" + iSeqRow]["autocomp"]) {
    return true;
  }
  return false;
} // scEventControl_active

function scEventControl_onFocus(oField, iSeq) {
  var fieldId, fieldName;
  fieldId = $(oField).attr("id");
  fieldName = fieldId.substr(12);
  scEventControl_data[fieldName]["blur"] = true;
  if ("estado" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("empresa_subcentrocosto_id" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("marca" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("tipo_conbustible" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("color" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("tipo_equipo" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("empresa_subcentrocosto_id" + iSeq == fieldName) {
    scEventControl_data[fieldName]["change"]   = true;
    scEventControl_data[fieldName]["original"] = $(oField).val();
    scEventControl_data[fieldName]["calculated"] = $(oField).val();
    return;
  }
  if ("tipo_equipo" + iSeq == fieldName) {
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
  $('#id_sc_field_id_vehiculo' + iSeqRow).bind('change', function() { sc_form_vehiculos_id_vehiculo_onchange(this, iSeqRow) });
  $('#id_sc_field_placa' + iSeqRow).bind('blur', function() { sc_form_vehiculos_placa_onblur(this, iSeqRow) })
                                   .bind('change', function() { sc_form_vehiculos_placa_onchange(this, iSeqRow) })
                                   .bind('focus', function() { sc_form_vehiculos_placa_onfocus(this, iSeqRow) });
  $('#id_sc_field_marca' + iSeqRow).bind('blur', function() { sc_form_vehiculos_marca_onblur(this, iSeqRow) })
                                   .bind('change', function() { sc_form_vehiculos_marca_onchange(this, iSeqRow) })
                                   .bind('focus', function() { sc_form_vehiculos_marca_onfocus(this, iSeqRow) });
  $('#id_sc_field_cilindraje' + iSeqRow).bind('blur', function() { sc_form_vehiculos_cilindraje_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_form_vehiculos_cilindraje_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_vehiculos_cilindraje_onfocus(this, iSeqRow) });
  $('#id_sc_field_modelo_dia' + iSeqRow).bind('blur', function() { sc_form_vehiculos_modelo_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_form_vehiculos_modelo_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_vehiculos_modelo_onfocus(this, iSeqRow) });
  $('#id_sc_field_modelo_mes' + iSeqRow).bind('blur', function() { sc_form_vehiculos_modelo_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_form_vehiculos_modelo_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_vehiculos_modelo_onfocus(this, iSeqRow) });
  $('#id_sc_field_modelo_ano' + iSeqRow).bind('blur', function() { sc_form_vehiculos_modelo_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_form_vehiculos_modelo_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_vehiculos_modelo_onfocus(this, iSeqRow) });
  $('#id_sc_field_motor' + iSeqRow).bind('blur', function() { sc_form_vehiculos_motor_onblur(this, iSeqRow) })
                                   .bind('change', function() { sc_form_vehiculos_motor_onchange(this, iSeqRow) })
                                   .bind('focus', function() { sc_form_vehiculos_motor_onfocus(this, iSeqRow) });
  $('#id_sc_field_chasis' + iSeqRow).bind('blur', function() { sc_form_vehiculos_chasis_onblur(this, iSeqRow) })
                                    .bind('change', function() { sc_form_vehiculos_chasis_onchange(this, iSeqRow) })
                                    .bind('focus', function() { sc_form_vehiculos_chasis_onfocus(this, iSeqRow) });
  $('#id_sc_field_estado' + iSeqRow).bind('blur', function() { sc_form_vehiculos_estado_onblur(this, iSeqRow) })
                                    .bind('change', function() { sc_form_vehiculos_estado_onchange(this, iSeqRow) })
                                    .bind('focus', function() { sc_form_vehiculos_estado_onfocus(this, iSeqRow) });
  $('#id_sc_field_licencia_transito' + iSeqRow).bind('blur', function() { sc_form_vehiculos_licencia_transito_onblur(this, iSeqRow) })
                                               .bind('change', function() { sc_form_vehiculos_licencia_transito_onchange(this, iSeqRow) })
                                               .bind('focus', function() { sc_form_vehiculos_licencia_transito_onfocus(this, iSeqRow) });
  $('#id_sc_field_fecha_exp' + iSeqRow).bind('blur', function() { sc_form_vehiculos_fecha_exp_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_form_vehiculos_fecha_exp_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_vehiculos_fecha_exp_onfocus(this, iSeqRow) });
  $('#id_sc_field_tipo_equipo' + iSeqRow).bind('blur', function() { sc_form_vehiculos_tipo_equipo_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_form_vehiculos_tipo_equipo_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_vehiculos_tipo_equipo_onfocus(this, iSeqRow) });
  $('#id_sc_field_observ' + iSeqRow).bind('blur', function() { sc_form_vehiculos_observ_onblur(this, iSeqRow) })
                                    .bind('change', function() { sc_form_vehiculos_observ_onchange(this, iSeqRow) })
                                    .bind('focus', function() { sc_form_vehiculos_observ_onfocus(this, iSeqRow) });
  $('#id_sc_field_vida_util' + iSeqRow).bind('change', function() { sc_form_vehiculos_vida_util_onchange(this, iSeqRow) });
  $('#id_sc_field_proveedor' + iSeqRow).bind('blur', function() { sc_form_vehiculos_proveedor_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_form_vehiculos_proveedor_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_vehiculos_proveedor_onfocus(this, iSeqRow) });
  $('#id_sc_field_fecha_compra' + iSeqRow).bind('blur', function() { sc_form_vehiculos_fecha_compra_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_form_vehiculos_fecha_compra_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_vehiculos_fecha_compra_onfocus(this, iSeqRow) });
  $('#id_sc_field_linea' + iSeqRow).bind('blur', function() { sc_form_vehiculos_linea_onblur(this, iSeqRow) })
                                   .bind('change', function() { sc_form_vehiculos_linea_onchange(this, iSeqRow) })
                                   .bind('focus', function() { sc_form_vehiculos_linea_onfocus(this, iSeqRow) });
  $('#id_sc_field_color' + iSeqRow).bind('blur', function() { sc_form_vehiculos_color_onblur(this, iSeqRow) })
                                   .bind('change', function() { sc_form_vehiculos_color_onchange(this, iSeqRow) })
                                   .bind('focus', function() { sc_form_vehiculos_color_onfocus(this, iSeqRow) });
  $('#id_sc_field_propietario' + iSeqRow).bind('blur', function() { sc_form_vehiculos_propietario_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_form_vehiculos_propietario_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_vehiculos_propietario_onfocus(this, iSeqRow) });
  $('#id_sc_field_empresa_subcentrocosto_id' + iSeqRow).bind('blur', function() { sc_form_vehiculos_empresa_subcentrocosto_id_onblur(this, iSeqRow) })
                                                       .bind('change', function() { sc_form_vehiculos_empresa_subcentrocosto_id_onchange(this, iSeqRow) })
                                                       .bind('focus', function() { sc_form_vehiculos_empresa_subcentrocosto_id_onfocus(this, iSeqRow) });
  $('#id_sc_field_kilometraje' + iSeqRow).bind('blur', function() { sc_form_vehiculos_kilometraje_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_form_vehiculos_kilometraje_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_vehiculos_kilometraje_onfocus(this, iSeqRow) });
  $('#id_sc_field_tipo_conbustible' + iSeqRow).bind('blur', function() { sc_form_vehiculos_tipo_conbustible_onblur(this, iSeqRow) })
                                              .bind('change', function() { sc_form_vehiculos_tipo_conbustible_onchange(this, iSeqRow) })
                                              .bind('focus', function() { sc_form_vehiculos_tipo_conbustible_onfocus(this, iSeqRow) });
  $('#id_sc_field_doc' + iSeqRow).bind('blur', function() { sc_form_vehiculos_doc_onblur(this, iSeqRow) })
                                 .bind('change', function() { sc_form_vehiculos_doc_onchange(this, iSeqRow) })
                                 .bind('focus', function() { sc_form_vehiculos_doc_onfocus(this, iSeqRow) });
  $('#id_sc_field_foto' + iSeqRow).bind('blur', function() { sc_form_vehiculos_foto_onblur(this, iSeqRow) })
                                  .bind('change', function() { sc_form_vehiculos_foto_onchange(this, iSeqRow) })
                                  .bind('focus', function() { sc_form_vehiculos_foto_onfocus(this, iSeqRow) });
  $('#id_sc_field_servici' + iSeqRow).bind('blur', function() { sc_form_vehiculos_servici_onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_form_vehiculos_servici_onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_vehiculos_servici_onfocus(this, iSeqRow) });
} // scJQEventsAdd

function sc_form_vehiculos_id_vehiculo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_vehiculos_placa_onblur(oThis, iSeqRow) {
  do_ajax_form_vehiculos_validate_placa();
  scCssBlur(oThis);
}

function sc_form_vehiculos_placa_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_vehiculos_placa_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_vehiculos_marca_onblur(oThis, iSeqRow) {
  do_ajax_form_vehiculos_validate_marca();
  scCssBlur(oThis);
}

function sc_form_vehiculos_marca_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_vehiculos_marca_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_vehiculos_cilindraje_onblur(oThis, iSeqRow) {
  do_ajax_form_vehiculos_validate_cilindraje();
  scCssBlur(oThis);
}

function sc_form_vehiculos_cilindraje_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_vehiculos_cilindraje_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_vehiculos_modelo_onblur(oThis, iSeqRow) {
  scCssBlur(oThis);
}

function sc_form_vehiculos_modelo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_vehiculos_modelo_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_vehiculos_motor_onblur(oThis, iSeqRow) {
  do_ajax_form_vehiculos_validate_motor();
  scCssBlur(oThis);
}

function sc_form_vehiculos_motor_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_vehiculos_motor_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_vehiculos_chasis_onblur(oThis, iSeqRow) {
  do_ajax_form_vehiculos_validate_chasis();
  scCssBlur(oThis);
}

function sc_form_vehiculos_chasis_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_vehiculos_chasis_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_vehiculos_estado_onblur(oThis, iSeqRow) {
  do_ajax_form_vehiculos_validate_estado();
  scCssBlur(oThis);
}

function sc_form_vehiculos_estado_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_vehiculos_estado_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_vehiculos_licencia_transito_onblur(oThis, iSeqRow) {
  do_ajax_form_vehiculos_validate_licencia_transito();
  scCssBlur(oThis);
}

function sc_form_vehiculos_licencia_transito_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_vehiculos_licencia_transito_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_vehiculos_fecha_exp_onblur(oThis, iSeqRow) {
  do_ajax_form_vehiculos_validate_fecha_exp();
  scCssBlur(oThis);
}

function sc_form_vehiculos_fecha_exp_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_vehiculos_fecha_exp_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_vehiculos_tipo_equipo_onblur(oThis, iSeqRow) {
  do_ajax_form_vehiculos_validate_tipo_equipo();
  scCssBlur(oThis);
}

function sc_form_vehiculos_tipo_equipo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_form_vehiculos_event_tipo_equipo_onchange();
}

function sc_form_vehiculos_tipo_equipo_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_vehiculos_observ_onblur(oThis, iSeqRow) {
  do_ajax_form_vehiculos_validate_observ();
  scCssBlur(oThis);
}

function sc_form_vehiculos_observ_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_vehiculos_observ_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_vehiculos_vida_util_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_vehiculos_proveedor_onblur(oThis, iSeqRow) {
  do_ajax_form_vehiculos_validate_proveedor();
  scCssBlur(oThis);
}

function sc_form_vehiculos_proveedor_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_vehiculos_proveedor_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_form_vehiculos_fecha_compra_onblur(oThis, iSeqRow) {
  do_ajax_form_vehiculos_validate_fecha_compra();
  scCssBlur(oThis);
}

function sc_form_vehiculos_fecha_compra_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_vehiculos_fecha_compra_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_vehiculos_linea_onblur(oThis, iSeqRow) {
  do_ajax_form_vehiculos_validate_linea();
  scCssBlur(oThis);
}

function sc_form_vehiculos_linea_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_vehiculos_linea_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_vehiculos_color_onblur(oThis, iSeqRow) {
  do_ajax_form_vehiculos_validate_color();
  scCssBlur(oThis);
}

function sc_form_vehiculos_color_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_vehiculos_color_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_vehiculos_propietario_onblur(oThis, iSeqRow) {
  do_ajax_form_vehiculos_validate_propietario();
  scCssBlur(oThis);
}

function sc_form_vehiculos_propietario_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_vehiculos_propietario_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_form_vehiculos_empresa_subcentrocosto_id_onblur(oThis, iSeqRow) {
  do_ajax_form_vehiculos_validate_empresa_subcentrocosto_id();
  scCssBlur(oThis);
}

function sc_form_vehiculos_empresa_subcentrocosto_id_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_form_vehiculos_event_empresa_subcentrocosto_id_onchange();
}

function sc_form_vehiculos_empresa_subcentrocosto_id_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_vehiculos_kilometraje_onblur(oThis, iSeqRow) {
  do_ajax_form_vehiculos_validate_kilometraje();
  scCssBlur(oThis);
}

function sc_form_vehiculos_kilometraje_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_vehiculos_kilometraje_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_vehiculos_tipo_conbustible_onblur(oThis, iSeqRow) {
  do_ajax_form_vehiculos_validate_tipo_conbustible();
  scCssBlur(oThis);
}

function sc_form_vehiculos_tipo_conbustible_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_vehiculos_tipo_conbustible_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_vehiculos_doc_onblur(oThis, iSeqRow) {
  do_ajax_form_vehiculos_validate_doc();
  scCssBlur(oThis);
}

function sc_form_vehiculos_doc_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_vehiculos_doc_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_vehiculos_foto_onblur(oThis, iSeqRow) {
  scCssBlur(oThis);
}

function sc_form_vehiculos_foto_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_vehiculos_foto_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_form_vehiculos_servici_onblur(oThis, iSeqRow) {
  do_ajax_form_vehiculos_validate_servici();
  scCssBlur(oThis);
}

function sc_form_vehiculos_servici_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_vehiculos_servici_onfocus(oThis, iSeqRow) {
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
}

function displayChange_page_3(status) {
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
	displayChange_field("estado", "", status);
	displayChange_field("empresa_subcentrocosto_id", "", status);
	displayChange_field("licencia_transito", "", status);
	displayChange_field("fecha_exp", "", status);
	displayChange_field("placa", "", status);
	displayChange_field("marca", "", status);
	displayChange_field("linea", "", status);
	displayChange_field("modelo", "", status);
	displayChange_field("cilindraje", "", status);
	displayChange_field("tipo_conbustible", "", status);
	displayChange_field("color", "", status);
	displayChange_field("motor", "", status);
	displayChange_field("chasis", "", status);
	displayChange_field("kilometraje", "", status);
}

function displayChange_block_1(status) {
	displayChange_field("fecha_compra", "", status);
	displayChange_field("proveedor", "", status);
	displayChange_field("tipo_equipo", "", status);
	displayChange_field("propietario", "", status);
	displayChange_field("observ", "", status);
}

function displayChange_block_2(status) {
	displayChange_field("doc", "", status);
}

function displayChange_block_3(status) {
	displayChange_field("servici", "", status);
}

function displayChange_block_4(status) {
	displayChange_field("foto", "", status);
}

function displayChange_row(row, status) {
	displayChange_field_estado(row, status);
	displayChange_field_empresa_subcentrocosto_id(row, status);
	displayChange_field_licencia_transito(row, status);
	displayChange_field_fecha_exp(row, status);
	displayChange_field_placa(row, status);
	displayChange_field_marca(row, status);
	displayChange_field_linea(row, status);
	displayChange_field_modelo(row, status);
	displayChange_field_cilindraje(row, status);
	displayChange_field_tipo_conbustible(row, status);
	displayChange_field_color(row, status);
	displayChange_field_motor(row, status);
	displayChange_field_chasis(row, status);
	displayChange_field_kilometraje(row, status);
	displayChange_field_fecha_compra(row, status);
	displayChange_field_proveedor(row, status);
	displayChange_field_tipo_equipo(row, status);
	displayChange_field_propietario(row, status);
	displayChange_field_observ(row, status);
	displayChange_field_doc(row, status);
	displayChange_field_servici(row, status);
	displayChange_field_foto(row, status);
}

function displayChange_field(field, row, status) {
	if ("estado" == field) {
		displayChange_field_estado(row, status);
	}
	if ("empresa_subcentrocosto_id" == field) {
		displayChange_field_empresa_subcentrocosto_id(row, status);
	}
	if ("licencia_transito" == field) {
		displayChange_field_licencia_transito(row, status);
	}
	if ("fecha_exp" == field) {
		displayChange_field_fecha_exp(row, status);
	}
	if ("placa" == field) {
		displayChange_field_placa(row, status);
	}
	if ("marca" == field) {
		displayChange_field_marca(row, status);
	}
	if ("linea" == field) {
		displayChange_field_linea(row, status);
	}
	if ("modelo" == field) {
		displayChange_field_modelo(row, status);
	}
	if ("cilindraje" == field) {
		displayChange_field_cilindraje(row, status);
	}
	if ("tipo_conbustible" == field) {
		displayChange_field_tipo_conbustible(row, status);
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
	if ("kilometraje" == field) {
		displayChange_field_kilometraje(row, status);
	}
	if ("fecha_compra" == field) {
		displayChange_field_fecha_compra(row, status);
	}
	if ("proveedor" == field) {
		displayChange_field_proveedor(row, status);
	}
	if ("tipo_equipo" == field) {
		displayChange_field_tipo_equipo(row, status);
	}
	if ("propietario" == field) {
		displayChange_field_propietario(row, status);
	}
	if ("observ" == field) {
		displayChange_field_observ(row, status);
	}
	if ("doc" == field) {
		displayChange_field_doc(row, status);
	}
	if ("servici" == field) {
		displayChange_field_servici(row, status);
	}
	if ("foto" == field) {
		displayChange_field_foto(row, status);
	}
}

function displayChange_field_estado(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_estado__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_estado" + row).select2("destroy");
		}
		scJQSelect2Add(row, "estado");
	}
}

function displayChange_field_empresa_subcentrocosto_id(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_empresa_subcentrocosto_id__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_empresa_subcentrocosto_id" + row).select2("destroy");
		}
		scJQSelect2Add(row, "empresa_subcentrocosto_id");
	}
}

function displayChange_field_licencia_transito(row, status) {
}

function displayChange_field_fecha_exp(row, status) {
}

function displayChange_field_placa(row, status) {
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

function displayChange_field_linea(row, status) {
}

function displayChange_field_modelo(row, status) {
}

function displayChange_field_cilindraje(row, status) {
}

function displayChange_field_tipo_conbustible(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_tipo_conbustible__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_tipo_conbustible" + row).select2("destroy");
		}
		scJQSelect2Add(row, "tipo_conbustible");
	}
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

function displayChange_field_kilometraje(row, status) {
}

function displayChange_field_fecha_compra(row, status) {
}

function displayChange_field_proveedor(row, status) {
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

function displayChange_field_propietario(row, status) {
}

function displayChange_field_observ(row, status) {
}

function displayChange_field_doc(row, status) {
	if ("on" == status && typeof $("#nmsc_iframe_liga_form_documentos_vehiculos")[0].contentWindow.scRecreateSelect2 === "function") {
		$("#nmsc_iframe_liga_form_documentos_vehiculos")[0].contentWindow.scRecreateSelect2();
	}
}

function displayChange_field_servici(row, status) {
	if ("on" == status && typeof $("#nmsc_iframe_liga_form_servic_produc_vehiculo")[0].contentWindow.scRecreateSelect2 === "function") {
		$("#nmsc_iframe_liga_form_servic_produc_vehiculo")[0].contentWindow.scRecreateSelect2();
	}
}

function displayChange_field_foto(row, status) {
}

function scRecreateSelect2() {
	displayChange_field_estado("all", "on");
	displayChange_field_empresa_subcentrocosto_id("all", "on");
	displayChange_field_marca("all", "on");
	displayChange_field_tipo_conbustible("all", "on");
	displayChange_field_color("all", "on");
	displayChange_field_tipo_equipo("all", "on");
}
function scResetPagesDisplay() {
	$(".sc-form-page").show();
}

function scHidePage(pageNo) {
	$("#id_form_vehiculos_form" + pageNo).hide();
}

function scCheckNoPageSelected() {
	if (!$(".sc-form-page").filter(".scTabActive").filter(":visible").length) {
		var inactiveTabs = $(".sc-form-page").filter(".scTabInactive").filter(":visible");
		if (inactiveTabs.length) {
			var tabNo = $(inactiveTabs[0]).attr("id").substr(22);
		}
	}
}
var sc_jq_calendar_value = {};

function scJQCalendarAdd(iSeqRow) {
  $("#id_sc_field_fecha_exp" + iSeqRow).datepicker({
    beforeShow: function(input, inst) {
      var $oField = $(this),
          aParts  = $oField.val().split(" "),
          sTime   = "";
      sc_jq_calendar_value["#id_sc_field_fecha_exp" + iSeqRow] = $oField.val();
    },
    onClose: function(dateText, inst) {
      setTimeout(function() { do_ajax_form_vehiculos_validate_fecha_exp(iSeqRow); }, 200);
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
    dateFormat: "<?php echo $this->jqueryCalendarDtFormat("" . str_replace(array('/', 'aaaa', $_SESSION['scriptcase']['reg_conf']['date_sep']), array('', 'yyyy', ''), $this->field_config['fecha_exp']['date_format']) . "", "" . $_SESSION['scriptcase']['reg_conf']['date_sep'] . ""); ?>",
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
  $("#id_sc_field_fecha_compra" + iSeqRow).datepicker({
    beforeShow: function(input, inst) {
      var $oField = $(this),
          aParts  = $oField.val().split(" "),
          sTime   = "";
      sc_jq_calendar_value["#id_sc_field_fecha_compra" + iSeqRow] = $oField.val();
    },
    onClose: function(dateText, inst) {
      do_ajax_form_vehiculos_validate_fecha_compra(iSeqRow);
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
    dateFormat: "<?php echo $this->jqueryCalendarDtFormat("" . str_replace(array('/', 'aaaa', $_SESSION['scriptcase']['reg_conf']['date_sep']), array('', 'yyyy', ''), $this->field_config['fecha_compra']['date_format']) . "", "" . $_SESSION['scriptcase']['reg_conf']['date_sep'] . ""); ?>",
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
                         $(t).html("<a href=\"javascript:nm_mostra_doc('0', '"+rs2+"', 'form_vehiculos')\">"+$('#id_read_on_'+field+iSeqRow).text()+"</a>");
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

if (isset($GLOBALS['erro_incl']) && 1 == $GLOBALS['erro_incl'] && isset($this->ul_info_foto) && '' != $this->ul_info_foto)
{
    $aTmpUploads = explode('@scl@', $this->ul_info_foto);
?>
var scUploadCount_foto = <?php echo sizeof($aTmpUploads); ?>;
var scUploadQueue_foto = new Array("<?php echo implode('", "', $aTmpUploads); ?>");
<?php
}
else
{
?>
var scUploadCount_foto = 0;
var scUploadQueue_foto = new Array();
<?php
}

?>
var scUploadFiles_foto = 0;
var scFileQ_foto = [];
function scJQMultiUploadAdd(iSeqRow) {
  $("#id_sc_field_foto" + iSeqRow).fileupload({
    datatype: "json",
    url: "form_vehiculos_ul_save.php",
    dropZone: $("#id_sc_dragdrop_foto" + iSeqRow),
    formData: function() {
      return [
        {name: 'param_field', value: 'foto'},
        {name: 'param_seq', value: '<?php echo $this->Ini->sc_page; ?>'},
        {name: 'upload_file_row', value: iSeqRow}
      ];
    },
    add: function (e, data) {
      var $elemSubmit, $divUpload, htmlUpload;
      $elemSubmit = $("#id_sc_submit_foto" + iSeqRow);
      if (!$elemSubmit.hasClass("sc_upload_submit")) {
        $elemSubmit.click(function () {
          data.submit();
        }).add("sc_upload_submit");
      }
      $divUpload = $("#id_sc_upload_todo_foto" + iSeqRow);
      $.each(data.files, function (index, file) {
        var tableUploadId = 'id_sc_file_foto_' + scUploadFiles_foto;
        scFileQ_foto.push(file.name);
        htmlUpload = $("<table id='" + tableUploadId + "' style='border-collapse: collapse; border-width: 0'><tr><td style='padding: 0'><img src='" + sc_img_mupload_pending + "' style='border-width: 0' title='<?php echo $this->Ini->Nm_lang['lang_upload_pending'] ?>' /></td><td class='sc_ui_mu_status_foto' style='padding: 1px 5px 1px 2px; white-space: nowrap'>" + file.name + " <a href='javascript:scJQMultiUploadRemove_foto(\"" + tableUploadId + "\", \"" + file.name + "\")'><img src='<?php echo $this->Ini->path_icones ?>/scriptcase__NM__trash.gif' style='border-width: 0; vertical-align: middle'></a></td></table>");
        $divUpload.append(htmlUpload);
        scUploadFiles_foto++;
      });
      sc_mupload_ok = false;
      scJQMultiFixStatus("foto");
    },
    send: function (e, data) {
      if (scFileQ_foto.includes(data.files[0].name)) {
        scFileQ_foto.splice(scFileQ_foto.indexOf(data.files[0].name), 1);
      } else {
        e.preventDefault();
      }
    },
    progressall: function (e, data) {
      var loader, progress;
      if (data.lengthComputable && window.FormData !== undefined) {
        loader = $("#id_img_loader_foto" + iSeqRow);
        progress = parseInt(data.loaded / data.total * 100, 10);
        loader.show().find("div").css("width", progress + "%");
      }
      else {
        loader = $("#id_ajax_loader_foto" + iSeqRow);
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
        $loader = $("#id_img_loader_foto" + iSeqRow);
        $loader.hide();
      }
      else
      {
        $loader = $("#id_ajax_loader_foto" + iSeqRow);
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
      $elemSubmit = $("#id_sc_submit_foto" + iSeqRow);
      $elemSubmit.unbind("click").removeClass("sc_upload_submit");
      $divUploadTodo = $("#id_sc_upload_todo_foto" + iSeqRow);
      $divUploadTodo.html("");
      $divUploadDone = $("#id_sc_upload_done_foto" + iSeqRow);
      for (i = 0; i < fileData.length; i++) {
        scUploadCount_foto++;
        scUploadQueue_foto.push("add@sci@" + fileData[i].name_prot + "@sci@" + fileData[i].sc_random_prot + "@sci@" + scUploadCount_foto);
        $divUploadDone.html($divUploadDone.html() + "<table id='id_sc_fileok_foto_" + scUploadCount_foto + "' style='border-collapse: collapse; border-width: 0'><tr><td style='padding: 0'><img src='" + sc_img_mupload_finished + "' style='border-width: 0' title='<?php echo $this->Ini->Nm_lang['lang_upload_completed'] ?>' /></td><td class='sc_ui_mu_status_foto' style='padding: 1px 5px 1px 2px; white-space: nowrap'>" + fileData[i].name + "&nbsp;<a href='javascript:scJQMultiUploadCancel_foto(" + scUploadCount_foto + ")'><img src='<?php echo $this->Ini->path_icones ?>/scriptcase__NM__trash.gif' style='border-width: 0; vertical-align: middle'></a></td></tr></table>");
      }
      sc_mupload_ok = true;
      scJQMultiFixStatus("foto");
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

function scJQMultiUploadPrepare_foto() {
  var i, $delItems = $(".id_mu_chkbx_foto:checked");
  for (i = 0; i < $delItems.length; i++) {
    scUploadCount_foto++;
    scUploadQueue_foto.push("del@sci@" + $($delItems[i]).val() + "@sci@@sci@" + scUploadCount_foto);
  }
  return scUploadQueue_foto.join("@scl@");
} // scJQMultiUploadPrepare_foto

function scJQMultiUploadCancel_foto(itemIndex) {
  var i, ulInfo;
  for (i = 0; i < scUploadQueue_foto.length; i++) {
    ulInfo = scUploadQueue_foto[i].split("@sci@");
    if (ulInfo[3] == itemIndex) {
      scUploadQueue_foto.splice(i, 1);
      $("#id_sc_fileok_foto_" + itemIndex).hide();
    }
  }
} // scJQMultiUploadCancel_foto

function scJQMultiUploadRemove_foto(tableRow, fileName) {
  if (scFileQ_foto.includes(fileName)) {
    scFileQ_foto.splice(scFileQ_foto.indexOf(fileName), 1);
  }
  $("#" + tableRow).remove();
} // scJQMultiUploadRemove_foto

function scJQSelect2Add(seqRow, specificField) {
  if (null == specificField || "estado" == specificField) {
    scJQSelect2Add_estado(seqRow);
  }
  if (null == specificField || "empresa_subcentrocosto_id" == specificField) {
    scJQSelect2Add_empresa_subcentrocosto_id(seqRow);
  }
  if (null == specificField || "marca" == specificField) {
    scJQSelect2Add_marca(seqRow);
  }
  if (null == specificField || "tipo_conbustible" == specificField) {
    scJQSelect2Add_tipo_conbustible(seqRow);
  }
  if (null == specificField || "color" == specificField) {
    scJQSelect2Add_color(seqRow);
  }
  if (null == specificField || "tipo_equipo" == specificField) {
    scJQSelect2Add_tipo_equipo(seqRow);
  }
} // scJQSelect2Add

function scJQSelect2Add_estado(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_estado_obj" : "#id_sc_field_estado" + seqRow;
  $(elemSelector).select2(
    {
      minimumResultsForSearch: Infinity,
      containerCssClass: 'css_estado_obj',
      dropdownCssClass: 'css_estado_obj',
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

function scJQSelect2Add_empresa_subcentrocosto_id(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_empresa_subcentrocosto_id_obj" : "#id_sc_field_empresa_subcentrocosto_id" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_empresa_subcentrocosto_id_obj',
      dropdownCssClass: 'css_empresa_subcentrocosto_id_obj',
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

function scJQSelect2Add_tipo_conbustible(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_tipo_conbustible_obj" : "#id_sc_field_tipo_conbustible" + seqRow;
  $(elemSelector).select2(
    {
      minimumResultsForSearch: Infinity,
      containerCssClass: 'css_tipo_conbustible_obj',
      dropdownCssClass: 'css_tipo_conbustible_obj',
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


function scJQElementsAdd(iLine) {
  scJQEventsAdd(iLine);
  scEventControl_init(iLine);
  scJQCalendarAdd(iLine);
  scJQUploadAdd(iLine);
  scJQMultiUploadAdd(iLine);
  scJQSelect2Add(iLine);
  setTimeout(function () { if ('function' == typeof displayChange_field_estado) { displayChange_field_estado(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_empresa_subcentrocosto_id) { displayChange_field_empresa_subcentrocosto_id(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_marca) { displayChange_field_marca(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_tipo_conbustible) { displayChange_field_tipo_conbustible(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_color) { displayChange_field_color(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_tipo_equipo) { displayChange_field_tipo_equipo(iLine, "on"); } }, 150);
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

