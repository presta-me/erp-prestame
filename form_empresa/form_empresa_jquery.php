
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
      case 'id_matriz':
      case 'actividad_economica':
      case 'razonsocial':
      case 'nomcomercial':
      case 'direccion':
      case 'telempresa':
      case 'movil':
      case 'replegal':
      case 'correo':
      case 'pagina':
      case 'departamento':
      case 'municipio':
      case 'prefijo':
      case 'logo':
        sc_exib_ocult_pag('form_empresa_form0');
        break;
      case 'vigencia_coti':
      case 'vig_fact_credito':
      case 'pie_cotizacion':
      case 'pie_facturapdf':
      case 'pie_facturapos':
      case 'redondear':
      case 'pvp_x_sede':
      case 'refe_art':
      case 'calculo_rent':
      case 'rentabilidad_con_impuestos':
      case 'traslado_sin_exi':
      case 'parametro_devolucion':
      case 'param_inv_manual':
      case 'precio_notadebito_prov':
      case 'inv_precio_venta_unico':
      case 'propina':
      case 'deo_elect_formato_pdf':
      case 'sol_bodegasal':
      case 'firma_salida':
      case 'cont_manual':
        sc_exib_ocult_pag('form_empresa_form1');
        break;
      case 'nombrecompra':
      case 'correocompras':
      case 'lista_proveedor':
      case 'compras_consumo':
      case 'correcomprasconsumo':
      case 'anticipo_cree':
      case 'retencion_cree':
      case 'codigoempresa':
      case 'resp_causacion1':
      case 'resp_causacion2':
        sc_exib_ocult_pag('form_empresa_form2');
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
  scEventControl_data["id_matriz" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["actividad_economica" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["razonsocial" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["nomcomercial" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["direccion" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["telempresa" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["movil" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["replegal" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["correo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["pagina" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["departamento" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["municipio" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["prefijo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["logo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["vigencia_coti" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["vig_fact_credito" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["pie_cotizacion" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["pie_facturapdf" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["pie_facturapos" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["redondear" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["pvp_x_sede" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["refe_art" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["calculo_rent" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["rentabilidad_con_impuestos" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["traslado_sin_exi" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["parametro_devolucion" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["param_inv_manual" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["precio_notadebito_prov" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["inv_precio_venta_unico" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["propina" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["deo_elect_formato_pdf" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["sol_bodegasal" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["firma_salida" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cont_manual" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["nombrecompra" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["correocompras" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["lista_proveedor" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["compras_consumo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["correcomprasconsumo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["anticipo_cree" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["retencion_cree" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["codigoempresa" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["resp_causacion1" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["resp_causacion2" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["id_matriz" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["id_matriz" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["actividad_economica" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["actividad_economica" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["razonsocial" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["razonsocial" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["nomcomercial" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["nomcomercial" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["direccion" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["direccion" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["telempresa" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["telempresa" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["movil" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["movil" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["replegal" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["replegal" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["correo" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["correo" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["pagina" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["pagina" + iSeqRow]["change"]) {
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
  if (scEventControl_data["prefijo" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["prefijo" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["vigencia_coti" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["vigencia_coti" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["vig_fact_credito" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["vig_fact_credito" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["pie_cotizacion" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["pie_cotizacion" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["pie_facturapdf" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["pie_facturapdf" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["pie_facturapos" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["pie_facturapos" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["redondear" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["redondear" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["pvp_x_sede" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["pvp_x_sede" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["refe_art" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["refe_art" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["calculo_rent" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["calculo_rent" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["rentabilidad_con_impuestos" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["rentabilidad_con_impuestos" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["traslado_sin_exi" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["traslado_sin_exi" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["parametro_devolucion" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["parametro_devolucion" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["param_inv_manual" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["param_inv_manual" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["precio_notadebito_prov" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["precio_notadebito_prov" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["inv_precio_venta_unico" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["inv_precio_venta_unico" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["propina" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["propina" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["deo_elect_formato_pdf" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["deo_elect_formato_pdf" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["sol_bodegasal" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["sol_bodegasal" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["firma_salida" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["firma_salida" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cont_manual" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cont_manual" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["nombrecompra" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["nombrecompra" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["correocompras" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["correocompras" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["lista_proveedor" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["lista_proveedor" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["compras_consumo" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["compras_consumo" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["correcomprasconsumo" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["correcomprasconsumo" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["anticipo_cree" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["anticipo_cree" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["retencion_cree" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["retencion_cree" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["codigoempresa" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["codigoempresa" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["resp_causacion1" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["resp_causacion1" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["resp_causacion2" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["resp_causacion2" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["municipio" + iSeqRow]["autocomp"]) {
    return true;
  }
  if (scEventControl_data["departamento" + iSeqRow]["autocomp"]) {
    return true;
  }
  if (scEventControl_data["nombrecompra" + iSeqRow]["autocomp"]) {
    return true;
  }
  if (scEventControl_data["compras_consumo" + iSeqRow]["autocomp"]) {
    return true;
  }
  if (scEventControl_data["actividad_economica" + iSeqRow]["autocomp"]) {
    return true;
  }
  return false;
} // scEventControl_active

function scEventControl_onFocus(oField, iSeq) {
  var fieldId, fieldName;
  fieldId = $(oField).attr("id");
  fieldName = fieldId.substr(12);
  scEventControl_data[fieldName]["blur"] = true;
  if ("id_matriz" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("redondear" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("pvp_x_sede" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("calculo_rent" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("param_inv_manual" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("retencion_cree" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("resp_causacion1" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("resp_causacion2" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("compras_consumo" + iSeq == fieldName) {
    scEventControl_data[fieldName]["change"]   = true;
    scEventControl_data[fieldName]["original"] = $(oField).val();
    scEventControl_data[fieldName]["calculated"] = $(oField).val();
    return;
  }
  if ("nombrecompra" + iSeq == fieldName) {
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
  $('#id_sc_field_codigoempresa' + iSeqRow).bind('blur', function() { sc_form_empresa_codigoempresa_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_form_empresa_codigoempresa_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_form_empresa_codigoempresa_onfocus(this, iSeqRow) });
  $('#id_sc_field_razonsocial' + iSeqRow).bind('blur', function() { sc_form_empresa_razonsocial_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_form_empresa_razonsocial_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_empresa_razonsocial_onfocus(this, iSeqRow) });
  $('#id_sc_field_nomcomercial' + iSeqRow).bind('blur', function() { sc_form_empresa_nomcomercial_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_form_empresa_nomcomercial_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_empresa_nomcomercial_onfocus(this, iSeqRow) });
  $('#id_sc_field_replegal' + iSeqRow).bind('blur', function() { sc_form_empresa_replegal_onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_form_empresa_replegal_onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_empresa_replegal_onfocus(this, iSeqRow) });
  $('#id_sc_field_direccion' + iSeqRow).bind('blur', function() { sc_form_empresa_direccion_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_form_empresa_direccion_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_empresa_direccion_onfocus(this, iSeqRow) });
  $('#id_sc_field_municipio' + iSeqRow).bind('blur', function() { sc_form_empresa_municipio_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_form_empresa_municipio_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_empresa_municipio_onfocus(this, iSeqRow) });
  $('#id_sc_field_departamento' + iSeqRow).bind('blur', function() { sc_form_empresa_departamento_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_form_empresa_departamento_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_empresa_departamento_onfocus(this, iSeqRow) });
  $('#id_sc_field_telempresa' + iSeqRow).bind('blur', function() { sc_form_empresa_telempresa_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_form_empresa_telempresa_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_empresa_telempresa_onfocus(this, iSeqRow) });
  $('#id_sc_field_correo' + iSeqRow).bind('blur', function() { sc_form_empresa_correo_onblur(this, iSeqRow) })
                                    .bind('change', function() { sc_form_empresa_correo_onchange(this, iSeqRow) })
                                    .bind('focus', function() { sc_form_empresa_correo_onfocus(this, iSeqRow) });
  $('#id_sc_field_prefijo' + iSeqRow).bind('blur', function() { sc_form_empresa_prefijo_onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_form_empresa_prefijo_onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_empresa_prefijo_onfocus(this, iSeqRow) });
  $('#id_sc_field_pagina' + iSeqRow).bind('blur', function() { sc_form_empresa_pagina_onblur(this, iSeqRow) })
                                    .bind('change', function() { sc_form_empresa_pagina_onchange(this, iSeqRow) })
                                    .bind('focus', function() { sc_form_empresa_pagina_onfocus(this, iSeqRow) });
  $('#id_sc_field_logo' + iSeqRow).bind('blur', function() { sc_form_empresa_logo_onblur(this, iSeqRow) })
                                  .bind('change', function() { sc_form_empresa_logo_onchange(this, iSeqRow) })
                                  .bind('focus', function() { sc_form_empresa_logo_onfocus(this, iSeqRow) });
  $('#id_sc_field_nombrecompra' + iSeqRow).bind('blur', function() { sc_form_empresa_nombrecompra_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_form_empresa_nombrecompra_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_empresa_nombrecompra_onfocus(this, iSeqRow) });
  $('#id_sc_field_correocompras' + iSeqRow).bind('blur', function() { sc_form_empresa_correocompras_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_form_empresa_correocompras_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_form_empresa_correocompras_onfocus(this, iSeqRow) });
  $('#id_sc_field_movil' + iSeqRow).bind('blur', function() { sc_form_empresa_movil_onblur(this, iSeqRow) })
                                   .bind('change', function() { sc_form_empresa_movil_onchange(this, iSeqRow) })
                                   .bind('focus', function() { sc_form_empresa_movil_onfocus(this, iSeqRow) });
  $('#id_sc_field_compras_consumo' + iSeqRow).bind('blur', function() { sc_form_empresa_compras_consumo_onblur(this, iSeqRow) })
                                             .bind('change', function() { sc_form_empresa_compras_consumo_onchange(this, iSeqRow) })
                                             .bind('focus', function() { sc_form_empresa_compras_consumo_onfocus(this, iSeqRow) });
  $('#id_sc_field_correcomprasconsumo' + iSeqRow).bind('blur', function() { sc_form_empresa_correcomprasconsumo_onblur(this, iSeqRow) })
                                                 .bind('change', function() { sc_form_empresa_correcomprasconsumo_onchange(this, iSeqRow) })
                                                 .bind('focus', function() { sc_form_empresa_correcomprasconsumo_onfocus(this, iSeqRow) });
  $('#id_sc_field_vigencia_coti' + iSeqRow).bind('blur', function() { sc_form_empresa_vigencia_coti_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_form_empresa_vigencia_coti_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_form_empresa_vigencia_coti_onfocus(this, iSeqRow) });
  $('#id_sc_field_id_matriz' + iSeqRow).bind('blur', function() { sc_form_empresa_id_matriz_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_form_empresa_id_matriz_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_empresa_id_matriz_onfocus(this, iSeqRow) });
  $('#id_sc_field_vig_fact_credito' + iSeqRow).bind('blur', function() { sc_form_empresa_vig_fact_credito_onblur(this, iSeqRow) })
                                              .bind('change', function() { sc_form_empresa_vig_fact_credito_onchange(this, iSeqRow) })
                                              .bind('focus', function() { sc_form_empresa_vig_fact_credito_onfocus(this, iSeqRow) });
  $('#id_sc_field_actividad_economica' + iSeqRow).bind('blur', function() { sc_form_empresa_actividad_economica_onblur(this, iSeqRow) })
                                                 .bind('change', function() { sc_form_empresa_actividad_economica_onchange(this, iSeqRow) })
                                                 .bind('focus', function() { sc_form_empresa_actividad_economica_onfocus(this, iSeqRow) });
  $('#id_sc_field_anticipo_cree' + iSeqRow).bind('blur', function() { sc_form_empresa_anticipo_cree_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_form_empresa_anticipo_cree_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_form_empresa_anticipo_cree_onfocus(this, iSeqRow) });
  $('#id_sc_field_retencion_cree' + iSeqRow).bind('blur', function() { sc_form_empresa_retencion_cree_onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_form_empresa_retencion_cree_onchange(this, iSeqRow) })
                                            .bind('focus', function() { sc_form_empresa_retencion_cree_onfocus(this, iSeqRow) });
  $('#id_sc_field_propina' + iSeqRow).bind('blur', function() { sc_form_empresa_propina_onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_form_empresa_propina_onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_empresa_propina_onfocus(this, iSeqRow) });
  $('#id_sc_field_redondear' + iSeqRow).bind('blur', function() { sc_form_empresa_redondear_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_form_empresa_redondear_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_empresa_redondear_onfocus(this, iSeqRow) });
  $('#id_sc_field_pie_facturapdf' + iSeqRow).bind('blur', function() { sc_form_empresa_pie_facturapdf_onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_form_empresa_pie_facturapdf_onchange(this, iSeqRow) })
                                            .bind('focus', function() { sc_form_empresa_pie_facturapdf_onfocus(this, iSeqRow) });
  $('#id_sc_field_pie_facturapos' + iSeqRow).bind('blur', function() { sc_form_empresa_pie_facturapos_onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_form_empresa_pie_facturapos_onchange(this, iSeqRow) })
                                            .bind('focus', function() { sc_form_empresa_pie_facturapos_onfocus(this, iSeqRow) });
  $('#id_sc_field_pie_cotizacion' + iSeqRow).bind('blur', function() { sc_form_empresa_pie_cotizacion_onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_form_empresa_pie_cotizacion_onchange(this, iSeqRow) })
                                            .bind('focus', function() { sc_form_empresa_pie_cotizacion_onfocus(this, iSeqRow) });
  $('#id_sc_field_calculo_rent' + iSeqRow).bind('blur', function() { sc_form_empresa_calculo_rent_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_form_empresa_calculo_rent_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_empresa_calculo_rent_onfocus(this, iSeqRow) });
  $('#id_sc_field_traslado_sin_exi' + iSeqRow).bind('blur', function() { sc_form_empresa_traslado_sin_exi_onblur(this, iSeqRow) })
                                              .bind('change', function() { sc_form_empresa_traslado_sin_exi_onchange(this, iSeqRow) })
                                              .bind('focus', function() { sc_form_empresa_traslado_sin_exi_onfocus(this, iSeqRow) });
  $('#id_sc_field_precio_notadebito_prov' + iSeqRow).bind('blur', function() { sc_form_empresa_precio_notadebito_prov_onblur(this, iSeqRow) })
                                                    .bind('change', function() { sc_form_empresa_precio_notadebito_prov_onchange(this, iSeqRow) })
                                                    .bind('focus', function() { sc_form_empresa_precio_notadebito_prov_onfocus(this, iSeqRow) });
  $('#id_sc_field_parametro_devolucion' + iSeqRow).bind('blur', function() { sc_form_empresa_parametro_devolucion_onblur(this, iSeqRow) })
                                                  .bind('change', function() { sc_form_empresa_parametro_devolucion_onchange(this, iSeqRow) })
                                                  .bind('focus', function() { sc_form_empresa_parametro_devolucion_onfocus(this, iSeqRow) });
  $('#id_sc_field_param_inv_manual' + iSeqRow).bind('blur', function() { sc_form_empresa_param_inv_manual_onblur(this, iSeqRow) })
                                              .bind('change', function() { sc_form_empresa_param_inv_manual_onchange(this, iSeqRow) })
                                              .bind('focus', function() { sc_form_empresa_param_inv_manual_onfocus(this, iSeqRow) });
  $('#id_sc_field_refe_art' + iSeqRow).bind('blur', function() { sc_form_empresa_refe_art_onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_form_empresa_refe_art_onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_empresa_refe_art_onfocus(this, iSeqRow) });
  $('#id_sc_field_pvp_x_sede' + iSeqRow).bind('blur', function() { sc_form_empresa_pvp_x_sede_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_form_empresa_pvp_x_sede_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_empresa_pvp_x_sede_onfocus(this, iSeqRow) });
  $('#id_sc_field_resp_causacion1' + iSeqRow).bind('blur', function() { sc_form_empresa_resp_causacion1_onblur(this, iSeqRow) })
                                             .bind('change', function() { sc_form_empresa_resp_causacion1_onchange(this, iSeqRow) })
                                             .bind('focus', function() { sc_form_empresa_resp_causacion1_onfocus(this, iSeqRow) });
  $('#id_sc_field_resp_causacion2' + iSeqRow).bind('blur', function() { sc_form_empresa_resp_causacion2_onblur(this, iSeqRow) })
                                             .bind('change', function() { sc_form_empresa_resp_causacion2_onchange(this, iSeqRow) })
                                             .bind('focus', function() { sc_form_empresa_resp_causacion2_onfocus(this, iSeqRow) });
  $('#id_sc_field_lista_proveedor' + iSeqRow).bind('blur', function() { sc_form_empresa_lista_proveedor_onblur(this, iSeqRow) })
                                             .bind('change', function() { sc_form_empresa_lista_proveedor_onchange(this, iSeqRow) })
                                             .bind('focus', function() { sc_form_empresa_lista_proveedor_onfocus(this, iSeqRow) });
  $('#id_sc_field_deo_elect_formato_pdf' + iSeqRow).bind('blur', function() { sc_form_empresa_deo_elect_formato_pdf_onblur(this, iSeqRow) })
                                                   .bind('change', function() { sc_form_empresa_deo_elect_formato_pdf_onchange(this, iSeqRow) })
                                                   .bind('focus', function() { sc_form_empresa_deo_elect_formato_pdf_onfocus(this, iSeqRow) });
  $('#id_sc_field_rentabilidad_con_impuestos' + iSeqRow).bind('blur', function() { sc_form_empresa_rentabilidad_con_impuestos_onblur(this, iSeqRow) })
                                                        .bind('change', function() { sc_form_empresa_rentabilidad_con_impuestos_onchange(this, iSeqRow) })
                                                        .bind('focus', function() { sc_form_empresa_rentabilidad_con_impuestos_onfocus(this, iSeqRow) });
  $('#id_sc_field_inv_precio_venta_unico' + iSeqRow).bind('blur', function() { sc_form_empresa_inv_precio_venta_unico_onblur(this, iSeqRow) })
                                                    .bind('change', function() { sc_form_empresa_inv_precio_venta_unico_onchange(this, iSeqRow) })
                                                    .bind('focus', function() { sc_form_empresa_inv_precio_venta_unico_onfocus(this, iSeqRow) });
  $('#id_sc_field_sol_bodegasal' + iSeqRow).bind('blur', function() { sc_form_empresa_sol_bodegasal_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_form_empresa_sol_bodegasal_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_form_empresa_sol_bodegasal_onfocus(this, iSeqRow) });
  $('#id_sc_field_firma_salida' + iSeqRow).bind('blur', function() { sc_form_empresa_firma_salida_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_form_empresa_firma_salida_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_empresa_firma_salida_onfocus(this, iSeqRow) });
  $('#id_sc_field_cont_manual' + iSeqRow).bind('blur', function() { sc_form_empresa_cont_manual_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_form_empresa_cont_manual_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_empresa_cont_manual_onfocus(this, iSeqRow) });
  $('.sc-ui-checkbox-refe_art' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-checkbox-rentabilidad_con_impuestos' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-checkbox-traslado_sin_exi' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-checkbox-parametro_devolucion' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-checkbox-precio_notadebito_prov' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-checkbox-inv_precio_venta_unico' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-radio-deo_elect_formato_pdf' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-checkbox-sol_bodegasal' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-checkbox-firma_salida' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-checkbox-cont_manual' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-checkbox-lista_proveedor' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
} // scJQEventsAdd

function sc_form_empresa_codigoempresa_onblur(oThis, iSeqRow) {
  do_ajax_form_empresa_validate_codigoempresa();
  scCssBlur(oThis);
}

function sc_form_empresa_codigoempresa_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empresa_codigoempresa_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empresa_razonsocial_onblur(oThis, iSeqRow) {
  do_ajax_form_empresa_validate_razonsocial();
  scCssBlur(oThis);
}

function sc_form_empresa_razonsocial_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empresa_razonsocial_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empresa_nomcomercial_onblur(oThis, iSeqRow) {
  do_ajax_form_empresa_validate_nomcomercial();
  scCssBlur(oThis);
}

function sc_form_empresa_nomcomercial_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empresa_nomcomercial_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empresa_replegal_onblur(oThis, iSeqRow) {
  do_ajax_form_empresa_validate_replegal();
  scCssBlur(oThis);
}

function sc_form_empresa_replegal_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empresa_replegal_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empresa_direccion_onblur(oThis, iSeqRow) {
  do_ajax_form_empresa_validate_direccion();
  scCssBlur(oThis);
}

function sc_form_empresa_direccion_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empresa_direccion_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empresa_municipio_onblur(oThis, iSeqRow) {
  do_ajax_form_empresa_validate_municipio();
  scCssBlur(oThis);
}

function sc_form_empresa_municipio_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empresa_municipio_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_form_empresa_departamento_onblur(oThis, iSeqRow) {
  do_ajax_form_empresa_validate_departamento();
  scCssBlur(oThis);
}

function sc_form_empresa_departamento_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empresa_departamento_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_form_empresa_telempresa_onblur(oThis, iSeqRow) {
  do_ajax_form_empresa_validate_telempresa();
  scCssBlur(oThis);
}

function sc_form_empresa_telempresa_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empresa_telempresa_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empresa_correo_onblur(oThis, iSeqRow) {
  do_ajax_form_empresa_validate_correo();
  scCssBlur(oThis);
}

function sc_form_empresa_correo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empresa_correo_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empresa_prefijo_onblur(oThis, iSeqRow) {
  do_ajax_form_empresa_validate_prefijo();
  scCssBlur(oThis);
}

function sc_form_empresa_prefijo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empresa_prefijo_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empresa_pagina_onblur(oThis, iSeqRow) {
  do_ajax_form_empresa_validate_pagina();
  scCssBlur(oThis);
}

function sc_form_empresa_pagina_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empresa_pagina_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empresa_logo_onblur(oThis, iSeqRow) {
  scCssBlur(oThis);
}

function sc_form_empresa_logo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empresa_logo_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_form_empresa_nombrecompra_onblur(oThis, iSeqRow) {
  do_ajax_form_empresa_validate_nombrecompra();
  scCssBlur(oThis);
}

function sc_form_empresa_nombrecompra_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_form_empresa_event_nombrecompra_onchange();
}

function sc_form_empresa_nombrecompra_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_form_empresa_correocompras_onblur(oThis, iSeqRow) {
  do_ajax_form_empresa_validate_correocompras();
  scCssBlur(oThis);
}

function sc_form_empresa_correocompras_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empresa_correocompras_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empresa_movil_onblur(oThis, iSeqRow) {
  do_ajax_form_empresa_validate_movil();
  scCssBlur(oThis);
}

function sc_form_empresa_movil_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empresa_movil_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empresa_compras_consumo_onblur(oThis, iSeqRow) {
  do_ajax_form_empresa_validate_compras_consumo();
  scCssBlur(oThis);
}

function sc_form_empresa_compras_consumo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_form_empresa_event_compras_consumo_onchange();
}

function sc_form_empresa_compras_consumo_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_form_empresa_correcomprasconsumo_onblur(oThis, iSeqRow) {
  do_ajax_form_empresa_validate_correcomprasconsumo();
  scCssBlur(oThis);
}

function sc_form_empresa_correcomprasconsumo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empresa_correcomprasconsumo_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empresa_vigencia_coti_onblur(oThis, iSeqRow) {
  do_ajax_form_empresa_validate_vigencia_coti();
  scCssBlur(oThis);
}

function sc_form_empresa_vigencia_coti_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empresa_vigencia_coti_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empresa_id_matriz_onblur(oThis, iSeqRow) {
  do_ajax_form_empresa_validate_id_matriz();
  scCssBlur(oThis);
}

function sc_form_empresa_id_matriz_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empresa_id_matriz_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empresa_vig_fact_credito_onblur(oThis, iSeqRow) {
  do_ajax_form_empresa_validate_vig_fact_credito();
  scCssBlur(oThis);
}

function sc_form_empresa_vig_fact_credito_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empresa_vig_fact_credito_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empresa_actividad_economica_onblur(oThis, iSeqRow) {
  do_ajax_form_empresa_validate_actividad_economica();
  scCssBlur(oThis);
}

function sc_form_empresa_actividad_economica_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empresa_actividad_economica_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_form_empresa_anticipo_cree_onblur(oThis, iSeqRow) {
  do_ajax_form_empresa_validate_anticipo_cree();
  scCssBlur(oThis);
}

function sc_form_empresa_anticipo_cree_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empresa_anticipo_cree_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empresa_retencion_cree_onblur(oThis, iSeqRow) {
  do_ajax_form_empresa_validate_retencion_cree();
  scCssBlur(oThis);
}

function sc_form_empresa_retencion_cree_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empresa_retencion_cree_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empresa_propina_onblur(oThis, iSeqRow) {
  do_ajax_form_empresa_validate_propina();
  scCssBlur(oThis);
}

function sc_form_empresa_propina_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empresa_propina_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empresa_redondear_onblur(oThis, iSeqRow) {
  do_ajax_form_empresa_validate_redondear();
  scCssBlur(oThis);
}

function sc_form_empresa_redondear_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empresa_redondear_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empresa_pie_facturapdf_onblur(oThis, iSeqRow) {
  do_ajax_form_empresa_validate_pie_facturapdf();
  scCssBlur(oThis);
}

function sc_form_empresa_pie_facturapdf_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empresa_pie_facturapdf_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empresa_pie_facturapos_onblur(oThis, iSeqRow) {
  do_ajax_form_empresa_validate_pie_facturapos();
  scCssBlur(oThis);
}

function sc_form_empresa_pie_facturapos_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empresa_pie_facturapos_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empresa_pie_cotizacion_onblur(oThis, iSeqRow) {
  do_ajax_form_empresa_validate_pie_cotizacion();
  scCssBlur(oThis);
}

function sc_form_empresa_pie_cotizacion_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empresa_pie_cotizacion_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empresa_calculo_rent_onblur(oThis, iSeqRow) {
  do_ajax_form_empresa_validate_calculo_rent();
  scCssBlur(oThis);
}

function sc_form_empresa_calculo_rent_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empresa_calculo_rent_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empresa_traslado_sin_exi_onblur(oThis, iSeqRow) {
  do_ajax_form_empresa_validate_traslado_sin_exi();
  scCssBlur(oThis);
}

function sc_form_empresa_traslado_sin_exi_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empresa_traslado_sin_exi_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empresa_precio_notadebito_prov_onblur(oThis, iSeqRow) {
  do_ajax_form_empresa_validate_precio_notadebito_prov();
  scCssBlur(oThis);
}

function sc_form_empresa_precio_notadebito_prov_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empresa_precio_notadebito_prov_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empresa_parametro_devolucion_onblur(oThis, iSeqRow) {
  do_ajax_form_empresa_validate_parametro_devolucion();
  scCssBlur(oThis);
}

function sc_form_empresa_parametro_devolucion_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empresa_parametro_devolucion_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empresa_param_inv_manual_onblur(oThis, iSeqRow) {
  do_ajax_form_empresa_validate_param_inv_manual();
  scCssBlur(oThis);
}

function sc_form_empresa_param_inv_manual_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empresa_param_inv_manual_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empresa_refe_art_onblur(oThis, iSeqRow) {
  do_ajax_form_empresa_validate_refe_art();
  scCssBlur(oThis);
}

function sc_form_empresa_refe_art_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empresa_refe_art_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empresa_pvp_x_sede_onblur(oThis, iSeqRow) {
  do_ajax_form_empresa_validate_pvp_x_sede();
  scCssBlur(oThis);
}

function sc_form_empresa_pvp_x_sede_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empresa_pvp_x_sede_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empresa_resp_causacion1_onblur(oThis, iSeqRow) {
  do_ajax_form_empresa_validate_resp_causacion1();
  scCssBlur(oThis);
}

function sc_form_empresa_resp_causacion1_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empresa_resp_causacion1_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empresa_resp_causacion2_onblur(oThis, iSeqRow) {
  do_ajax_form_empresa_validate_resp_causacion2();
  scCssBlur(oThis);
}

function sc_form_empresa_resp_causacion2_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empresa_resp_causacion2_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empresa_lista_proveedor_onblur(oThis, iSeqRow) {
  do_ajax_form_empresa_validate_lista_proveedor();
  scCssBlur(oThis);
}

function sc_form_empresa_lista_proveedor_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empresa_lista_proveedor_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empresa_deo_elect_formato_pdf_onblur(oThis, iSeqRow) {
  do_ajax_form_empresa_validate_deo_elect_formato_pdf();
  scCssBlur(oThis);
}

function sc_form_empresa_deo_elect_formato_pdf_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empresa_deo_elect_formato_pdf_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empresa_rentabilidad_con_impuestos_onblur(oThis, iSeqRow) {
  do_ajax_form_empresa_validate_rentabilidad_con_impuestos();
  scCssBlur(oThis);
}

function sc_form_empresa_rentabilidad_con_impuestos_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empresa_rentabilidad_con_impuestos_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empresa_inv_precio_venta_unico_onblur(oThis, iSeqRow) {
  do_ajax_form_empresa_validate_inv_precio_venta_unico();
  scCssBlur(oThis);
}

function sc_form_empresa_inv_precio_venta_unico_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empresa_inv_precio_venta_unico_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empresa_sol_bodegasal_onblur(oThis, iSeqRow) {
  do_ajax_form_empresa_validate_sol_bodegasal();
  scCssBlur(oThis);
}

function sc_form_empresa_sol_bodegasal_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empresa_sol_bodegasal_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empresa_firma_salida_onblur(oThis, iSeqRow) {
  do_ajax_form_empresa_validate_firma_salida();
  scCssBlur(oThis);
}

function sc_form_empresa_firma_salida_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empresa_firma_salida_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empresa_cont_manual_onblur(oThis, iSeqRow) {
  do_ajax_form_empresa_validate_cont_manual();
  scCssBlur(oThis);
}

function sc_form_empresa_cont_manual_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empresa_cont_manual_onfocus(oThis, iSeqRow) {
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
}

function displayChange_page_0(status) {
	displayChange_block("0", status);
	displayChange_block("1", status);
	displayChange_block("2", status);
}

function displayChange_page_1(status) {
	displayChange_block("3", status);
	displayChange_block("4", status);
	displayChange_block("5", status);
	displayChange_block("6", status);
	displayChange_block("7", status);
	displayChange_block("8", status);
	displayChange_block("9", status);
	displayChange_block("10", status);
	displayChange_block("11", status);
	displayChange_block("12", status);
}

function displayChange_page_2(status) {
	displayChange_block("13", status);
	displayChange_block("14", status);
	displayChange_block("15", status);
	displayChange_block("16", status);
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
	if ("16" == block) {
		displayChange_block_16(status);
	}
}

function displayChange_block_0(status) {
	displayChange_field("id_matriz", "", status);
	displayChange_field("actividad_economica", "", status);
	displayChange_field("razonsocial", "", status);
	displayChange_field("nomcomercial", "", status);
	displayChange_field("direccion", "", status);
	displayChange_field("telempresa", "", status);
	displayChange_field("movil", "", status);
	displayChange_field("replegal", "", status);
	displayChange_field("correo", "", status);
	displayChange_field("pagina", "", status);
	displayChange_field("departamento", "", status);
	displayChange_field("municipio", "", status);
}

function displayChange_block_1(status) {
	displayChange_field("prefijo", "", status);
}

function displayChange_block_2(status) {
	displayChange_field("logo", "", status);
}

function displayChange_block_3(status) {
	displayChange_field("vigencia_coti", "", status);
	displayChange_field("vig_fact_credito", "", status);
}

function displayChange_block_4(status) {
	displayChange_field("pie_cotizacion", "", status);
	displayChange_field("pie_facturapdf", "", status);
	displayChange_field("pie_facturapos", "", status);
}

function displayChange_block_5(status) {
	displayChange_field("redondear", "", status);
	displayChange_field("pvp_x_sede", "", status);
	displayChange_field("refe_art", "", status);
	displayChange_field("calculo_rent", "", status);
	displayChange_field("rentabilidad_con_impuestos", "", status);
}

function displayChange_block_6(status) {
	displayChange_field("traslado_sin_exi", "", status);
}

function displayChange_block_7(status) {
	displayChange_field("parametro_devolucion", "", status);
}

function displayChange_block_8(status) {
	displayChange_field("param_inv_manual", "", status);
	displayChange_field("precio_notadebito_prov", "", status);
	displayChange_field("inv_precio_venta_unico", "", status);
}

function displayChange_block_9(status) {
	displayChange_field("propina", "", status);
}

function displayChange_block_10(status) {
	displayChange_field("deo_elect_formato_pdf", "", status);
}

function displayChange_block_11(status) {
	displayChange_field("sol_bodegasal", "", status);
	displayChange_field("firma_salida", "", status);
}

function displayChange_block_12(status) {
	displayChange_field("cont_manual", "", status);
}

function displayChange_block_13(status) {
	displayChange_field("nombrecompra", "", status);
	displayChange_field("correocompras", "", status);
	displayChange_field("lista_proveedor", "", status);
}

function displayChange_block_14(status) {
	displayChange_field("compras_consumo", "", status);
	displayChange_field("correcomprasconsumo", "", status);
}

function displayChange_block_15(status) {
	displayChange_field("anticipo_cree", "", status);
	displayChange_field("retencion_cree", "", status);
	displayChange_field("codigoempresa", "", status);
}

function displayChange_block_16(status) {
	displayChange_field("resp_causacion1", "", status);
	displayChange_field("resp_causacion2", "", status);
}

function displayChange_row(row, status) {
	displayChange_field_id_matriz(row, status);
	displayChange_field_actividad_economica(row, status);
	displayChange_field_razonsocial(row, status);
	displayChange_field_nomcomercial(row, status);
	displayChange_field_direccion(row, status);
	displayChange_field_telempresa(row, status);
	displayChange_field_movil(row, status);
	displayChange_field_replegal(row, status);
	displayChange_field_correo(row, status);
	displayChange_field_pagina(row, status);
	displayChange_field_departamento(row, status);
	displayChange_field_municipio(row, status);
	displayChange_field_prefijo(row, status);
	displayChange_field_logo(row, status);
	displayChange_field_vigencia_coti(row, status);
	displayChange_field_vig_fact_credito(row, status);
	displayChange_field_pie_cotizacion(row, status);
	displayChange_field_pie_facturapdf(row, status);
	displayChange_field_pie_facturapos(row, status);
	displayChange_field_redondear(row, status);
	displayChange_field_pvp_x_sede(row, status);
	displayChange_field_refe_art(row, status);
	displayChange_field_calculo_rent(row, status);
	displayChange_field_rentabilidad_con_impuestos(row, status);
	displayChange_field_traslado_sin_exi(row, status);
	displayChange_field_parametro_devolucion(row, status);
	displayChange_field_param_inv_manual(row, status);
	displayChange_field_precio_notadebito_prov(row, status);
	displayChange_field_inv_precio_venta_unico(row, status);
	displayChange_field_propina(row, status);
	displayChange_field_deo_elect_formato_pdf(row, status);
	displayChange_field_sol_bodegasal(row, status);
	displayChange_field_firma_salida(row, status);
	displayChange_field_cont_manual(row, status);
	displayChange_field_nombrecompra(row, status);
	displayChange_field_correocompras(row, status);
	displayChange_field_lista_proveedor(row, status);
	displayChange_field_compras_consumo(row, status);
	displayChange_field_correcomprasconsumo(row, status);
	displayChange_field_anticipo_cree(row, status);
	displayChange_field_retencion_cree(row, status);
	displayChange_field_codigoempresa(row, status);
	displayChange_field_resp_causacion1(row, status);
	displayChange_field_resp_causacion2(row, status);
}

function displayChange_field(field, row, status) {
	if ("id_matriz" == field) {
		displayChange_field_id_matriz(row, status);
	}
	if ("actividad_economica" == field) {
		displayChange_field_actividad_economica(row, status);
	}
	if ("razonsocial" == field) {
		displayChange_field_razonsocial(row, status);
	}
	if ("nomcomercial" == field) {
		displayChange_field_nomcomercial(row, status);
	}
	if ("direccion" == field) {
		displayChange_field_direccion(row, status);
	}
	if ("telempresa" == field) {
		displayChange_field_telempresa(row, status);
	}
	if ("movil" == field) {
		displayChange_field_movil(row, status);
	}
	if ("replegal" == field) {
		displayChange_field_replegal(row, status);
	}
	if ("correo" == field) {
		displayChange_field_correo(row, status);
	}
	if ("pagina" == field) {
		displayChange_field_pagina(row, status);
	}
	if ("departamento" == field) {
		displayChange_field_departamento(row, status);
	}
	if ("municipio" == field) {
		displayChange_field_municipio(row, status);
	}
	if ("prefijo" == field) {
		displayChange_field_prefijo(row, status);
	}
	if ("logo" == field) {
		displayChange_field_logo(row, status);
	}
	if ("vigencia_coti" == field) {
		displayChange_field_vigencia_coti(row, status);
	}
	if ("vig_fact_credito" == field) {
		displayChange_field_vig_fact_credito(row, status);
	}
	if ("pie_cotizacion" == field) {
		displayChange_field_pie_cotizacion(row, status);
	}
	if ("pie_facturapdf" == field) {
		displayChange_field_pie_facturapdf(row, status);
	}
	if ("pie_facturapos" == field) {
		displayChange_field_pie_facturapos(row, status);
	}
	if ("redondear" == field) {
		displayChange_field_redondear(row, status);
	}
	if ("pvp_x_sede" == field) {
		displayChange_field_pvp_x_sede(row, status);
	}
	if ("refe_art" == field) {
		displayChange_field_refe_art(row, status);
	}
	if ("calculo_rent" == field) {
		displayChange_field_calculo_rent(row, status);
	}
	if ("rentabilidad_con_impuestos" == field) {
		displayChange_field_rentabilidad_con_impuestos(row, status);
	}
	if ("traslado_sin_exi" == field) {
		displayChange_field_traslado_sin_exi(row, status);
	}
	if ("parametro_devolucion" == field) {
		displayChange_field_parametro_devolucion(row, status);
	}
	if ("param_inv_manual" == field) {
		displayChange_field_param_inv_manual(row, status);
	}
	if ("precio_notadebito_prov" == field) {
		displayChange_field_precio_notadebito_prov(row, status);
	}
	if ("inv_precio_venta_unico" == field) {
		displayChange_field_inv_precio_venta_unico(row, status);
	}
	if ("propina" == field) {
		displayChange_field_propina(row, status);
	}
	if ("deo_elect_formato_pdf" == field) {
		displayChange_field_deo_elect_formato_pdf(row, status);
	}
	if ("sol_bodegasal" == field) {
		displayChange_field_sol_bodegasal(row, status);
	}
	if ("firma_salida" == field) {
		displayChange_field_firma_salida(row, status);
	}
	if ("cont_manual" == field) {
		displayChange_field_cont_manual(row, status);
	}
	if ("nombrecompra" == field) {
		displayChange_field_nombrecompra(row, status);
	}
	if ("correocompras" == field) {
		displayChange_field_correocompras(row, status);
	}
	if ("lista_proveedor" == field) {
		displayChange_field_lista_proveedor(row, status);
	}
	if ("compras_consumo" == field) {
		displayChange_field_compras_consumo(row, status);
	}
	if ("correcomprasconsumo" == field) {
		displayChange_field_correcomprasconsumo(row, status);
	}
	if ("anticipo_cree" == field) {
		displayChange_field_anticipo_cree(row, status);
	}
	if ("retencion_cree" == field) {
		displayChange_field_retencion_cree(row, status);
	}
	if ("codigoempresa" == field) {
		displayChange_field_codigoempresa(row, status);
	}
	if ("resp_causacion1" == field) {
		displayChange_field_resp_causacion1(row, status);
	}
	if ("resp_causacion2" == field) {
		displayChange_field_resp_causacion2(row, status);
	}
}

function displayChange_field_id_matriz(row, status) {
}

function displayChange_field_actividad_economica(row, status) {
}

function displayChange_field_razonsocial(row, status) {
}

function displayChange_field_nomcomercial(row, status) {
}

function displayChange_field_direccion(row, status) {
}

function displayChange_field_telempresa(row, status) {
}

function displayChange_field_movil(row, status) {
}

function displayChange_field_replegal(row, status) {
}

function displayChange_field_correo(row, status) {
}

function displayChange_field_pagina(row, status) {
}

function displayChange_field_departamento(row, status) {
}

function displayChange_field_municipio(row, status) {
}

function displayChange_field_prefijo(row, status) {
}

function displayChange_field_logo(row, status) {
}

function displayChange_field_vigencia_coti(row, status) {
}

function displayChange_field_vig_fact_credito(row, status) {
}

function displayChange_field_pie_cotizacion(row, status) {
}

function displayChange_field_pie_facturapdf(row, status) {
}

function displayChange_field_pie_facturapos(row, status) {
}

function displayChange_field_redondear(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_redondear__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_redondear" + row).select2("destroy");
		}
		scJQSelect2Add(row, "redondear");
	}
}

function displayChange_field_pvp_x_sede(row, status) {
}

function displayChange_field_refe_art(row, status) {
}

function displayChange_field_calculo_rent(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_calculo_rent__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_calculo_rent" + row).select2("destroy");
		}
		scJQSelect2Add(row, "calculo_rent");
	}
}

function displayChange_field_rentabilidad_con_impuestos(row, status) {
}

function displayChange_field_traslado_sin_exi(row, status) {
}

function displayChange_field_parametro_devolucion(row, status) {
}

function displayChange_field_param_inv_manual(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_param_inv_manual__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_param_inv_manual" + row).select2("destroy");
		}
		scJQSelect2Add(row, "param_inv_manual");
	}
}

function displayChange_field_precio_notadebito_prov(row, status) {
}

function displayChange_field_inv_precio_venta_unico(row, status) {
}

function displayChange_field_propina(row, status) {
}

function displayChange_field_deo_elect_formato_pdf(row, status) {
}

function displayChange_field_sol_bodegasal(row, status) {
}

function displayChange_field_firma_salida(row, status) {
}

function displayChange_field_cont_manual(row, status) {
}

function displayChange_field_nombrecompra(row, status) {
}

function displayChange_field_correocompras(row, status) {
}

function displayChange_field_lista_proveedor(row, status) {
}

function displayChange_field_compras_consumo(row, status) {
}

function displayChange_field_correcomprasconsumo(row, status) {
}

function displayChange_field_anticipo_cree(row, status) {
}

function displayChange_field_retencion_cree(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_retencion_cree__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_retencion_cree" + row).select2("destroy");
		}
		scJQSelect2Add(row, "retencion_cree");
	}
}

function displayChange_field_codigoempresa(row, status) {
}

function displayChange_field_resp_causacion1(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_resp_causacion1__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_resp_causacion1" + row).select2("destroy");
		}
		scJQSelect2Add(row, "resp_causacion1");
	}
}

function displayChange_field_resp_causacion2(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_resp_causacion2__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_resp_causacion2" + row).select2("destroy");
		}
		scJQSelect2Add(row, "resp_causacion2");
	}
}

function scRecreateSelect2() {
	displayChange_field_redondear("all", "on");
	displayChange_field_calculo_rent("all", "on");
	displayChange_field_param_inv_manual("all", "on");
	displayChange_field_retencion_cree("all", "on");
	displayChange_field_resp_causacion1("all", "on");
	displayChange_field_resp_causacion2("all", "on");
}
function scResetPagesDisplay() {
	$(".sc-form-page").show();
}

function scHidePage(pageNo) {
	$("#id_form_empresa_form" + pageNo).hide();
}

function scCheckNoPageSelected() {
	if (!$(".sc-form-page").filter(".scTabActive").filter(":visible").length) {
		var inactiveTabs = $(".sc-form-page").filter(".scTabInactive").filter(":visible");
		if (inactiveTabs.length) {
			var tabNo = $(inactiveTabs[0]).attr("id").substr(20);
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
  $("#id_sc_field_logo" + iSeqRow).fileupload({
    datatype: "json",
    url: "form_empresa_ul_save.php",
    dropZone: "",
    formData: function() {
      return [
        {name: 'param_field', value: 'logo'},
        {name: 'param_seq', value: '<?php echo $this->Ini->sc_page; ?>'},
        {name: 'upload_file_row', value: iSeqRow}
      ];
    },
    progress: function(e, data) {
      var loader, progress;
      if (data.lengthComputable && window.FormData !== undefined) {
        loader = $("#id_img_loader_logo" + iSeqRow);
        loaderContent = $("#id_img_loader_logo" + iSeqRow + " .scProgressBarLoading");
        loaderContent.html("&nbsp;");
        progress = parseInt(data.loaded / data.total * 100, 10);
        loader.show().find("div").css("width", progress + "%");
      }
      else {
        loader = $("#id_ajax_loader_logo" + iSeqRow);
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
        $("#id_img_loader_logo" + iSeqRow).hide();
      }
      else
      {
        $("#id_ajax_loader_logo" + iSeqRow).hide();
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
      $("#id_sc_field_logo" + iSeqRow).val("");
      $("#id_sc_field_logo_ul_name" + iSeqRow).val(fileData[0].sc_ul_name);
      $("#id_sc_field_logo_ul_type" + iSeqRow).val(fileData[0].type);
      var_ajax_img_logo = '<?php echo $this->Ini->path_imag_temp; ?>/' + fileData[0].sc_image_source;
      var_ajax_img_thumb = '<?php echo $this->Ini->path_imag_temp; ?>/' + fileData[0].sc_thumb_prot;
      thumbDisplay = ("" == var_ajax_img_logo) ? "none" : "";
      $("#id_ajax_img_logo" + iSeqRow).attr("src", var_ajax_img_thumb);
      $("#id_ajax_img_logo" + iSeqRow).css("display", thumbDisplay);
      if (document.F1.temp_out1_logo) {
        document.F1.temp_out_logo.value = var_ajax_img_thumb;
        document.F1.temp_out1_logo.value = var_ajax_img_logo;
      }
      else if (document.F1.temp_out_logo) {
        document.F1.temp_out_logo.value = var_ajax_img_logo;
      }
      checkDisplay = ("" == fileData[0].sc_random_prot.substr(12)) ? "none" : "";
      $("#chk_ajax_img_logo" + iSeqRow).css("display", checkDisplay);
      $("#txt_ajax_img_logo" + iSeqRow).html(fileData[0].name);
      $("#txt_ajax_img_logo" + iSeqRow).css("display", "none");
      $("#id_ajax_link_logo" + iSeqRow).html(fileData[0].sc_random_prot.substr(12));
    }
  });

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
                         $(t).html("<a href=\"javascript:nm_mostra_doc('0', '"+rs2+"', 'form_empresa')\">"+$('#id_read_on_'+field+iSeqRow).text()+"</a>");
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
  if (null == specificField || "redondear" == specificField) {
    scJQSelect2Add_redondear(seqRow);
  }
  if (null == specificField || "calculo_rent" == specificField) {
    scJQSelect2Add_calculo_rent(seqRow);
  }
  if (null == specificField || "param_inv_manual" == specificField) {
    scJQSelect2Add_param_inv_manual(seqRow);
  }
  if (null == specificField || "retencion_cree" == specificField) {
    scJQSelect2Add_retencion_cree(seqRow);
  }
  if (null == specificField || "resp_causacion1" == specificField) {
    scJQSelect2Add_resp_causacion1(seqRow);
  }
  if (null == specificField || "resp_causacion2" == specificField) {
    scJQSelect2Add_resp_causacion2(seqRow);
  }
} // scJQSelect2Add

function scJQSelect2Add_redondear(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_redondear_obj" : "#id_sc_field_redondear" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_redondear_obj',
      dropdownCssClass: 'css_redondear_obj',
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

function scJQSelect2Add_calculo_rent(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_calculo_rent_obj" : "#id_sc_field_calculo_rent" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_calculo_rent_obj',
      dropdownCssClass: 'css_calculo_rent_obj',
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

function scJQSelect2Add_param_inv_manual(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_param_inv_manual_obj" : "#id_sc_field_param_inv_manual" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_param_inv_manual_obj',
      dropdownCssClass: 'css_param_inv_manual_obj',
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

function scJQSelect2Add_retencion_cree(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_retencion_cree_obj" : "#id_sc_field_retencion_cree" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_retencion_cree_obj',
      dropdownCssClass: 'css_retencion_cree_obj',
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

function scJQSelect2Add_resp_causacion1(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_resp_causacion1_obj" : "#id_sc_field_resp_causacion1" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_resp_causacion1_obj',
      dropdownCssClass: 'css_resp_causacion1_obj',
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

function scJQSelect2Add_resp_causacion2(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_resp_causacion2_obj" : "#id_sc_field_resp_causacion2" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_resp_causacion2_obj',
      dropdownCssClass: 'css_resp_causacion2_obj',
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
  setTimeout(function () { if ('function' == typeof displayChange_field_redondear) { displayChange_field_redondear(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_calculo_rent) { displayChange_field_calculo_rent(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_param_inv_manual) { displayChange_field_param_inv_manual(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_retencion_cree) { displayChange_field_retencion_cree(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_resp_causacion1) { displayChange_field_resp_causacion1(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_resp_causacion2) { displayChange_field_resp_causacion2(iLine, "on"); } }, 150);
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

