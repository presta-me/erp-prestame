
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
      case 'razonsocial':
      case 'nomcomercial':
      case 'nit':
      case 'digito_v':
      case 'regimen':
      case 'clase_contribuyente':
      case 'nemonico':
      case 'direccion':
      case 'telempresa':
      case 'replegal':
      case 'departamento':
      case 'municipio':
      case 'correo':
      case 'pagina':
      case 'control_caja':
      case 'control_exi_cotizacion':
      case 'uvt_venta':
      case 'cant_uvt':
      case 'egreso_dev':
      case 'lema_empresa':
      case 'logo':
        sc_exib_ocult_pag('form_empresa_matriz_NEW_form0');
        break;
      case 'autoretenedor_cree':
      case 'factor_seguridad':
      case 'periodo_dias':
      case 'cambio_sub':
      case 'meses_sugerido':
      case 'par_resolucion':
      case 'calcular_diferencia_precio_oc':
      case 'tiene_articulo_atributo':
      case 'docs_elect_segundo_plano':
      case 'subcentros_dashboard':
      case 'activar_art_ref':
      case 'referencia_anter_auto':
        sc_exib_ocult_pag('form_empresa_matriz_NEW_form1');
        break;
      case 'tipo_a':
      case 'inicio_a':
      case 'fin_a':
      case 'tipo_b':
      case 'inicio_b':
      case 'fin_b':
      case 'tipo_c':
      case 'inicio_c':
      case 'fin_c':
      case 'codigoempresa':
        sc_exib_ocult_pag('form_empresa_matriz_NEW_form2');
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
  scEventControl_data["razonsocial" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["nomcomercial" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["nit" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["digito_v" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["regimen" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["clase_contribuyente" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["nemonico" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["direccion" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["telempresa" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["replegal" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["departamento" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["municipio" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["correo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["pagina" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["control_caja" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["control_exi_cotizacion" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["uvt_venta" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cant_uvt" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["egreso_dev" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["lema_empresa" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["logo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["autoretenedor_cree" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["factor_seguridad" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["periodo_dias" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cambio_sub" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["meses_sugerido" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["par_resolucion" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["calcular_diferencia_precio_oc" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["tiene_articulo_atributo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["docs_elect_segundo_plano" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["subcentros_dashboard" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["activar_art_ref" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["referencia_anter_auto" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["tipo_a" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["inicio_a" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["fin_a" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["tipo_b" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["inicio_b" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["fin_b" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["tipo_c" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["inicio_c" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["fin_c" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["codigoempresa" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
}

function scEventControl_active(iSeqRow) {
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
  if (scEventControl_data["nit" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["nit" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["digito_v" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["digito_v" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["regimen" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["regimen" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["clase_contribuyente" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["clase_contribuyente" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["nemonico" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["nemonico" + iSeqRow]["change"]) {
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
  if (scEventControl_data["replegal" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["replegal" + iSeqRow]["change"]) {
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
  if (scEventControl_data["control_caja" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["control_caja" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["control_exi_cotizacion" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["control_exi_cotizacion" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["uvt_venta" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["uvt_venta" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cant_uvt" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cant_uvt" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["egreso_dev" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["egreso_dev" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["lema_empresa" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["lema_empresa" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["autoretenedor_cree" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["autoretenedor_cree" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["factor_seguridad" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["factor_seguridad" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["periodo_dias" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["periodo_dias" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cambio_sub" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cambio_sub" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["meses_sugerido" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["meses_sugerido" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["par_resolucion" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["par_resolucion" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["calcular_diferencia_precio_oc" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["calcular_diferencia_precio_oc" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["tiene_articulo_atributo" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tiene_articulo_atributo" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["docs_elect_segundo_plano" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["docs_elect_segundo_plano" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["subcentros_dashboard" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["subcentros_dashboard" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["activar_art_ref" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["activar_art_ref" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["referencia_anter_auto" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["referencia_anter_auto" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["tipo_a" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tipo_a" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["inicio_a" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["inicio_a" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["fin_a" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["fin_a" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["tipo_b" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tipo_b" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["inicio_b" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["inicio_b" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["fin_b" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["fin_b" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["tipo_c" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tipo_c" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["inicio_c" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["inicio_c" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["fin_c" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["fin_c" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["codigoempresa" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["codigoempresa" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["municipio" + iSeqRow]["autocomp"]) {
    return true;
  }
  if (scEventControl_data["departamento" + iSeqRow]["autocomp"]) {
    return true;
  }
  return false;
} // scEventControl_active

function scEventControl_onFocus(oField, iSeq) {
  var fieldId, fieldName;
  fieldId = $(oField).attr("id");
  fieldName = fieldId.substr(12);
  scEventControl_data[fieldName]["blur"] = true;
  if ("regimen" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("clase_contribuyente" + iSeq == fieldName) {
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
  $('#id_sc_field_codigoempresa' + iSeqRow).bind('blur', function() { sc_form_empresa_matriz_NEW_codigoempresa_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_form_empresa_matriz_NEW_codigoempresa_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_form_empresa_matriz_NEW_codigoempresa_onfocus(this, iSeqRow) });
  $('#id_sc_field_razonsocial' + iSeqRow).bind('blur', function() { sc_form_empresa_matriz_NEW_razonsocial_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_form_empresa_matriz_NEW_razonsocial_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_empresa_matriz_NEW_razonsocial_onfocus(this, iSeqRow) });
  $('#id_sc_field_nomcomercial' + iSeqRow).bind('blur', function() { sc_form_empresa_matriz_NEW_nomcomercial_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_form_empresa_matriz_NEW_nomcomercial_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_empresa_matriz_NEW_nomcomercial_onfocus(this, iSeqRow) });
  $('#id_sc_field_nit' + iSeqRow).bind('blur', function() { sc_form_empresa_matriz_NEW_nit_onblur(this, iSeqRow) })
                                 .bind('change', function() { sc_form_empresa_matriz_NEW_nit_onchange(this, iSeqRow) })
                                 .bind('focus', function() { sc_form_empresa_matriz_NEW_nit_onfocus(this, iSeqRow) });
  $('#id_sc_field_replegal' + iSeqRow).bind('blur', function() { sc_form_empresa_matriz_NEW_replegal_onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_form_empresa_matriz_NEW_replegal_onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_empresa_matriz_NEW_replegal_onfocus(this, iSeqRow) });
  $('#id_sc_field_direccion' + iSeqRow).bind('blur', function() { sc_form_empresa_matriz_NEW_direccion_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_form_empresa_matriz_NEW_direccion_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_empresa_matriz_NEW_direccion_onfocus(this, iSeqRow) });
  $('#id_sc_field_municipio' + iSeqRow).bind('blur', function() { sc_form_empresa_matriz_NEW_municipio_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_form_empresa_matriz_NEW_municipio_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_empresa_matriz_NEW_municipio_onfocus(this, iSeqRow) });
  $('#id_sc_field_departamento' + iSeqRow).bind('blur', function() { sc_form_empresa_matriz_NEW_departamento_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_form_empresa_matriz_NEW_departamento_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_empresa_matriz_NEW_departamento_onfocus(this, iSeqRow) });
  $('#id_sc_field_telempresa' + iSeqRow).bind('blur', function() { sc_form_empresa_matriz_NEW_telempresa_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_form_empresa_matriz_NEW_telempresa_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_empresa_matriz_NEW_telempresa_onfocus(this, iSeqRow) });
  $('#id_sc_field_correo' + iSeqRow).bind('blur', function() { sc_form_empresa_matriz_NEW_correo_onblur(this, iSeqRow) })
                                    .bind('change', function() { sc_form_empresa_matriz_NEW_correo_onchange(this, iSeqRow) })
                                    .bind('focus', function() { sc_form_empresa_matriz_NEW_correo_onfocus(this, iSeqRow) });
  $('#id_sc_field_pagina' + iSeqRow).bind('blur', function() { sc_form_empresa_matriz_NEW_pagina_onblur(this, iSeqRow) })
                                    .bind('change', function() { sc_form_empresa_matriz_NEW_pagina_onchange(this, iSeqRow) })
                                    .bind('focus', function() { sc_form_empresa_matriz_NEW_pagina_onfocus(this, iSeqRow) });
  $('#id_sc_field_logo' + iSeqRow).bind('blur', function() { sc_form_empresa_matriz_NEW_logo_onblur(this, iSeqRow) })
                                  .bind('change', function() { sc_form_empresa_matriz_NEW_logo_onchange(this, iSeqRow) })
                                  .bind('focus', function() { sc_form_empresa_matriz_NEW_logo_onfocus(this, iSeqRow) });
  $('#id_sc_field_nemonico' + iSeqRow).bind('blur', function() { sc_form_empresa_matriz_NEW_nemonico_onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_form_empresa_matriz_NEW_nemonico_onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_empresa_matriz_NEW_nemonico_onfocus(this, iSeqRow) });
  $('#id_sc_field_serial' + iSeqRow).bind('change', function() { sc_form_empresa_matriz_NEW_serial_onchange(this, iSeqRow) });
  $('#id_sc_field_digito_v' + iSeqRow).bind('blur', function() { sc_form_empresa_matriz_NEW_digito_v_onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_form_empresa_matriz_NEW_digito_v_onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_empresa_matriz_NEW_digito_v_onfocus(this, iSeqRow) });
  $('#id_sc_field_meses_sugerido' + iSeqRow).bind('blur', function() { sc_form_empresa_matriz_NEW_meses_sugerido_onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_form_empresa_matriz_NEW_meses_sugerido_onchange(this, iSeqRow) })
                                            .bind('focus', function() { sc_form_empresa_matriz_NEW_meses_sugerido_onfocus(this, iSeqRow) });
  $('#id_sc_field_factor_seguridad' + iSeqRow).bind('blur', function() { sc_form_empresa_matriz_NEW_factor_seguridad_onblur(this, iSeqRow) })
                                              .bind('change', function() { sc_form_empresa_matriz_NEW_factor_seguridad_onchange(this, iSeqRow) })
                                              .bind('focus', function() { sc_form_empresa_matriz_NEW_factor_seguridad_onfocus(this, iSeqRow) });
  $('#id_sc_field_regimen' + iSeqRow).bind('blur', function() { sc_form_empresa_matriz_NEW_regimen_onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_form_empresa_matriz_NEW_regimen_onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_empresa_matriz_NEW_regimen_onfocus(this, iSeqRow) });
  $('#id_sc_field_clase_contribuyente' + iSeqRow).bind('blur', function() { sc_form_empresa_matriz_NEW_clase_contribuyente_onblur(this, iSeqRow) })
                                                 .bind('change', function() { sc_form_empresa_matriz_NEW_clase_contribuyente_onchange(this, iSeqRow) })
                                                 .bind('focus', function() { sc_form_empresa_matriz_NEW_clase_contribuyente_onfocus(this, iSeqRow) });
  $('#id_sc_field_inicio_a' + iSeqRow).bind('blur', function() { sc_form_empresa_matriz_NEW_inicio_a_onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_form_empresa_matriz_NEW_inicio_a_onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_empresa_matriz_NEW_inicio_a_onfocus(this, iSeqRow) });
  $('#id_sc_field_fin_a' + iSeqRow).bind('blur', function() { sc_form_empresa_matriz_NEW_fin_a_onblur(this, iSeqRow) })
                                   .bind('change', function() { sc_form_empresa_matriz_NEW_fin_a_onchange(this, iSeqRow) })
                                   .bind('focus', function() { sc_form_empresa_matriz_NEW_fin_a_onfocus(this, iSeqRow) });
  $('#id_sc_field_inicio_b' + iSeqRow).bind('blur', function() { sc_form_empresa_matriz_NEW_inicio_b_onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_form_empresa_matriz_NEW_inicio_b_onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_empresa_matriz_NEW_inicio_b_onfocus(this, iSeqRow) });
  $('#id_sc_field_fin_b' + iSeqRow).bind('blur', function() { sc_form_empresa_matriz_NEW_fin_b_onblur(this, iSeqRow) })
                                   .bind('change', function() { sc_form_empresa_matriz_NEW_fin_b_onchange(this, iSeqRow) })
                                   .bind('focus', function() { sc_form_empresa_matriz_NEW_fin_b_onfocus(this, iSeqRow) });
  $('#id_sc_field_inicio_c' + iSeqRow).bind('blur', function() { sc_form_empresa_matriz_NEW_inicio_c_onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_form_empresa_matriz_NEW_inicio_c_onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_empresa_matriz_NEW_inicio_c_onfocus(this, iSeqRow) });
  $('#id_sc_field_fin_c' + iSeqRow).bind('blur', function() { sc_form_empresa_matriz_NEW_fin_c_onblur(this, iSeqRow) })
                                   .bind('change', function() { sc_form_empresa_matriz_NEW_fin_c_onchange(this, iSeqRow) })
                                   .bind('focus', function() { sc_form_empresa_matriz_NEW_fin_c_onfocus(this, iSeqRow) });
  $('#id_sc_field_autoretenedor_cree' + iSeqRow).bind('blur', function() { sc_form_empresa_matriz_NEW_autoretenedor_cree_onblur(this, iSeqRow) })
                                                .bind('change', function() { sc_form_empresa_matriz_NEW_autoretenedor_cree_onchange(this, iSeqRow) })
                                                .bind('focus', function() { sc_form_empresa_matriz_NEW_autoretenedor_cree_onfocus(this, iSeqRow) });
  $('#id_sc_field_periodo_dias' + iSeqRow).bind('blur', function() { sc_form_empresa_matriz_NEW_periodo_dias_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_form_empresa_matriz_NEW_periodo_dias_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_empresa_matriz_NEW_periodo_dias_onfocus(this, iSeqRow) });
  $('#id_sc_field_cambio_sub' + iSeqRow).bind('blur', function() { sc_form_empresa_matriz_NEW_cambio_sub_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_form_empresa_matriz_NEW_cambio_sub_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_empresa_matriz_NEW_cambio_sub_onfocus(this, iSeqRow) });
  $('#id_sc_field_lema_empresa' + iSeqRow).bind('blur', function() { sc_form_empresa_matriz_NEW_lema_empresa_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_form_empresa_matriz_NEW_lema_empresa_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_empresa_matriz_NEW_lema_empresa_onfocus(this, iSeqRow) });
  $('#id_sc_field_sms_service' + iSeqRow).bind('change', function() { sc_form_empresa_matriz_NEW_sms_service_onchange(this, iSeqRow) });
  $('#id_sc_field_control_caja' + iSeqRow).bind('blur', function() { sc_form_empresa_matriz_NEW_control_caja_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_form_empresa_matriz_NEW_control_caja_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_empresa_matriz_NEW_control_caja_onfocus(this, iSeqRow) });
  $('#id_sc_field_par_resolucion' + iSeqRow).bind('blur', function() { sc_form_empresa_matriz_NEW_par_resolucion_onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_form_empresa_matriz_NEW_par_resolucion_onchange(this, iSeqRow) })
                                            .bind('focus', function() { sc_form_empresa_matriz_NEW_par_resolucion_onfocus(this, iSeqRow) });
  $('#id_sc_field_calcular_diferencia_precio_oc' + iSeqRow).bind('blur', function() { sc_form_empresa_matriz_NEW_calcular_diferencia_precio_oc_onblur(this, iSeqRow) })
                                                           .bind('change', function() { sc_form_empresa_matriz_NEW_calcular_diferencia_precio_oc_onchange(this, iSeqRow) })
                                                           .bind('focus', function() { sc_form_empresa_matriz_NEW_calcular_diferencia_precio_oc_onfocus(this, iSeqRow) });
  $('#id_sc_field_control_exi_cotizacion' + iSeqRow).bind('blur', function() { sc_form_empresa_matriz_NEW_control_exi_cotizacion_onblur(this, iSeqRow) })
                                                    .bind('change', function() { sc_form_empresa_matriz_NEW_control_exi_cotizacion_onchange(this, iSeqRow) })
                                                    .bind('focus', function() { sc_form_empresa_matriz_NEW_control_exi_cotizacion_onfocus(this, iSeqRow) });
  $('#id_sc_field_uvt_venta' + iSeqRow).bind('blur', function() { sc_form_empresa_matriz_NEW_uvt_venta_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_form_empresa_matriz_NEW_uvt_venta_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_empresa_matriz_NEW_uvt_venta_onfocus(this, iSeqRow) });
  $('#id_sc_field_egreso_dev' + iSeqRow).bind('blur', function() { sc_form_empresa_matriz_NEW_egreso_dev_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_form_empresa_matriz_NEW_egreso_dev_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_empresa_matriz_NEW_egreso_dev_onfocus(this, iSeqRow) });
  $('#id_sc_field_cant_uvt' + iSeqRow).bind('blur', function() { sc_form_empresa_matriz_NEW_cant_uvt_onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_form_empresa_matriz_NEW_cant_uvt_onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_empresa_matriz_NEW_cant_uvt_onfocus(this, iSeqRow) });
  $('#id_sc_field_tiene_articulo_atributo' + iSeqRow).bind('blur', function() { sc_form_empresa_matriz_NEW_tiene_articulo_atributo_onblur(this, iSeqRow) })
                                                     .bind('change', function() { sc_form_empresa_matriz_NEW_tiene_articulo_atributo_onchange(this, iSeqRow) })
                                                     .bind('focus', function() { sc_form_empresa_matriz_NEW_tiene_articulo_atributo_onfocus(this, iSeqRow) });
  $('#id_sc_field_docs_elect_segundo_plano' + iSeqRow).bind('blur', function() { sc_form_empresa_matriz_NEW_docs_elect_segundo_plano_onblur(this, iSeqRow) })
                                                      .bind('change', function() { sc_form_empresa_matriz_NEW_docs_elect_segundo_plano_onchange(this, iSeqRow) })
                                                      .bind('focus', function() { sc_form_empresa_matriz_NEW_docs_elect_segundo_plano_onfocus(this, iSeqRow) });
  $('#id_sc_field_subcentros_dashboard' + iSeqRow).bind('blur', function() { sc_form_empresa_matriz_NEW_subcentros_dashboard_onblur(this, iSeqRow) })
                                                  .bind('change', function() { sc_form_empresa_matriz_NEW_subcentros_dashboard_onchange(this, iSeqRow) })
                                                  .bind('focus', function() { sc_form_empresa_matriz_NEW_subcentros_dashboard_onfocus(this, iSeqRow) });
  $('#id_sc_field_otras_configuraciones' + iSeqRow).bind('change', function() { sc_form_empresa_matriz_NEW_otras_configuraciones_onchange(this, iSeqRow) });
  $('#id_sc_field_activar_art_ref' + iSeqRow).bind('blur', function() { sc_form_empresa_matriz_NEW_activar_art_ref_onblur(this, iSeqRow) })
                                             .bind('change', function() { sc_form_empresa_matriz_NEW_activar_art_ref_onchange(this, iSeqRow) })
                                             .bind('click', function() { sc_form_empresa_matriz_NEW_activar_art_ref_onclick(this, iSeqRow) })
                                             .bind('focus', function() { sc_form_empresa_matriz_NEW_activar_art_ref_onfocus(this, iSeqRow) });
  $('#id_sc_field_referencia_anter_auto' + iSeqRow).bind('blur', function() { sc_form_empresa_matriz_NEW_referencia_anter_auto_onblur(this, iSeqRow) })
                                                   .bind('change', function() { sc_form_empresa_matriz_NEW_referencia_anter_auto_onchange(this, iSeqRow) })
                                                   .bind('focus', function() { sc_form_empresa_matriz_NEW_referencia_anter_auto_onfocus(this, iSeqRow) });
  $('#id_sc_field_tipo_a' + iSeqRow).bind('blur', function() { sc_form_empresa_matriz_NEW_tipo_a_onblur(this, iSeqRow) })
                                    .bind('change', function() { sc_form_empresa_matriz_NEW_tipo_a_onchange(this, iSeqRow) })
                                    .bind('focus', function() { sc_form_empresa_matriz_NEW_tipo_a_onfocus(this, iSeqRow) });
  $('#id_sc_field_tipo_b' + iSeqRow).bind('blur', function() { sc_form_empresa_matriz_NEW_tipo_b_onblur(this, iSeqRow) })
                                    .bind('change', function() { sc_form_empresa_matriz_NEW_tipo_b_onchange(this, iSeqRow) })
                                    .bind('focus', function() { sc_form_empresa_matriz_NEW_tipo_b_onfocus(this, iSeqRow) });
  $('#id_sc_field_tipo_c' + iSeqRow).bind('blur', function() { sc_form_empresa_matriz_NEW_tipo_c_onblur(this, iSeqRow) })
                                    .bind('change', function() { sc_form_empresa_matriz_NEW_tipo_c_onchange(this, iSeqRow) })
                                    .bind('focus', function() { sc_form_empresa_matriz_NEW_tipo_c_onfocus(this, iSeqRow) });
  $('.sc-ui-checkbox-control_caja' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-checkbox-control_exi_cotizacion' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-checkbox-egreso_dev' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-radio-autoretenedor_cree' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-checkbox-cambio_sub' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-checkbox-par_resolucion' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-checkbox-calcular_diferencia_precio_oc' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-radio-tiene_articulo_atributo' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-radio-docs_elect_segundo_plano' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-radio-subcentros_dashboard' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-radio-activar_art_ref' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
} // scJQEventsAdd

function sc_form_empresa_matriz_NEW_codigoempresa_onblur(oThis, iSeqRow) {
  do_ajax_form_empresa_matriz_NEW_validate_codigoempresa();
  scCssBlur(oThis);
}

function sc_form_empresa_matriz_NEW_codigoempresa_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empresa_matriz_NEW_codigoempresa_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empresa_matriz_NEW_razonsocial_onblur(oThis, iSeqRow) {
  do_ajax_form_empresa_matriz_NEW_validate_razonsocial();
  scCssBlur(oThis);
}

function sc_form_empresa_matriz_NEW_razonsocial_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empresa_matriz_NEW_razonsocial_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empresa_matriz_NEW_nomcomercial_onblur(oThis, iSeqRow) {
  do_ajax_form_empresa_matriz_NEW_validate_nomcomercial();
  scCssBlur(oThis);
}

function sc_form_empresa_matriz_NEW_nomcomercial_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empresa_matriz_NEW_nomcomercial_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empresa_matriz_NEW_nit_onblur(oThis, iSeqRow) {
  do_ajax_form_empresa_matriz_NEW_validate_nit();
  scCssBlur(oThis);
  do_ajax_form_empresa_matriz_NEW_event_nit_onblur();
}

function sc_form_empresa_matriz_NEW_nit_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empresa_matriz_NEW_nit_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empresa_matriz_NEW_replegal_onblur(oThis, iSeqRow) {
  do_ajax_form_empresa_matriz_NEW_validate_replegal();
  scCssBlur(oThis);
}

function sc_form_empresa_matriz_NEW_replegal_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empresa_matriz_NEW_replegal_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empresa_matriz_NEW_direccion_onblur(oThis, iSeqRow) {
  do_ajax_form_empresa_matriz_NEW_validate_direccion();
  scCssBlur(oThis);
}

function sc_form_empresa_matriz_NEW_direccion_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empresa_matriz_NEW_direccion_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empresa_matriz_NEW_municipio_onblur(oThis, iSeqRow) {
  do_ajax_form_empresa_matriz_NEW_validate_municipio();
  scCssBlur(oThis);
}

function sc_form_empresa_matriz_NEW_municipio_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empresa_matriz_NEW_municipio_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_form_empresa_matriz_NEW_departamento_onblur(oThis, iSeqRow) {
  do_ajax_form_empresa_matriz_NEW_validate_departamento();
  scCssBlur(oThis);
}

function sc_form_empresa_matriz_NEW_departamento_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empresa_matriz_NEW_departamento_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_form_empresa_matriz_NEW_telempresa_onblur(oThis, iSeqRow) {
  do_ajax_form_empresa_matriz_NEW_validate_telempresa();
  scCssBlur(oThis);
}

function sc_form_empresa_matriz_NEW_telempresa_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empresa_matriz_NEW_telempresa_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empresa_matriz_NEW_correo_onblur(oThis, iSeqRow) {
  do_ajax_form_empresa_matriz_NEW_validate_correo();
  scCssBlur(oThis);
}

function sc_form_empresa_matriz_NEW_correo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empresa_matriz_NEW_correo_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empresa_matriz_NEW_pagina_onblur(oThis, iSeqRow) {
  do_ajax_form_empresa_matriz_NEW_validate_pagina();
  scCssBlur(oThis);
}

function sc_form_empresa_matriz_NEW_pagina_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empresa_matriz_NEW_pagina_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empresa_matriz_NEW_logo_onblur(oThis, iSeqRow) {
  scCssBlur(oThis);
}

function sc_form_empresa_matriz_NEW_logo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empresa_matriz_NEW_logo_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_form_empresa_matriz_NEW_nemonico_onblur(oThis, iSeqRow) {
  do_ajax_form_empresa_matriz_NEW_validate_nemonico();
  scCssBlur(oThis);
}

function sc_form_empresa_matriz_NEW_nemonico_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empresa_matriz_NEW_nemonico_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empresa_matriz_NEW_serial_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empresa_matriz_NEW_digito_v_onblur(oThis, iSeqRow) {
  do_ajax_form_empresa_matriz_NEW_validate_digito_v();
  scCssBlur(oThis);
}

function sc_form_empresa_matriz_NEW_digito_v_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empresa_matriz_NEW_digito_v_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empresa_matriz_NEW_meses_sugerido_onblur(oThis, iSeqRow) {
  do_ajax_form_empresa_matriz_NEW_validate_meses_sugerido();
  scCssBlur(oThis);
}

function sc_form_empresa_matriz_NEW_meses_sugerido_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empresa_matriz_NEW_meses_sugerido_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empresa_matriz_NEW_factor_seguridad_onblur(oThis, iSeqRow) {
  do_ajax_form_empresa_matriz_NEW_validate_factor_seguridad();
  scCssBlur(oThis);
}

function sc_form_empresa_matriz_NEW_factor_seguridad_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empresa_matriz_NEW_factor_seguridad_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empresa_matriz_NEW_regimen_onblur(oThis, iSeqRow) {
  do_ajax_form_empresa_matriz_NEW_validate_regimen();
  scCssBlur(oThis);
}

function sc_form_empresa_matriz_NEW_regimen_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empresa_matriz_NEW_regimen_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empresa_matriz_NEW_clase_contribuyente_onblur(oThis, iSeqRow) {
  do_ajax_form_empresa_matriz_NEW_validate_clase_contribuyente();
  scCssBlur(oThis);
}

function sc_form_empresa_matriz_NEW_clase_contribuyente_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empresa_matriz_NEW_clase_contribuyente_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empresa_matriz_NEW_inicio_a_onblur(oThis, iSeqRow) {
  do_ajax_form_empresa_matriz_NEW_validate_inicio_a();
  scCssBlur(oThis);
}

function sc_form_empresa_matriz_NEW_inicio_a_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empresa_matriz_NEW_inicio_a_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empresa_matriz_NEW_fin_a_onblur(oThis, iSeqRow) {
  do_ajax_form_empresa_matriz_NEW_validate_fin_a();
  scCssBlur(oThis);
}

function sc_form_empresa_matriz_NEW_fin_a_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empresa_matriz_NEW_fin_a_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empresa_matriz_NEW_inicio_b_onblur(oThis, iSeqRow) {
  do_ajax_form_empresa_matriz_NEW_validate_inicio_b();
  scCssBlur(oThis);
}

function sc_form_empresa_matriz_NEW_inicio_b_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empresa_matriz_NEW_inicio_b_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empresa_matriz_NEW_fin_b_onblur(oThis, iSeqRow) {
  do_ajax_form_empresa_matriz_NEW_validate_fin_b();
  scCssBlur(oThis);
}

function sc_form_empresa_matriz_NEW_fin_b_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empresa_matriz_NEW_fin_b_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empresa_matriz_NEW_inicio_c_onblur(oThis, iSeqRow) {
  do_ajax_form_empresa_matriz_NEW_validate_inicio_c();
  scCssBlur(oThis);
}

function sc_form_empresa_matriz_NEW_inicio_c_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empresa_matriz_NEW_inicio_c_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empresa_matriz_NEW_fin_c_onblur(oThis, iSeqRow) {
  do_ajax_form_empresa_matriz_NEW_validate_fin_c();
  scCssBlur(oThis);
}

function sc_form_empresa_matriz_NEW_fin_c_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empresa_matriz_NEW_fin_c_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empresa_matriz_NEW_autoretenedor_cree_onblur(oThis, iSeqRow) {
  do_ajax_form_empresa_matriz_NEW_validate_autoretenedor_cree();
  scCssBlur(oThis);
}

function sc_form_empresa_matriz_NEW_autoretenedor_cree_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empresa_matriz_NEW_autoretenedor_cree_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empresa_matriz_NEW_periodo_dias_onblur(oThis, iSeqRow) {
  do_ajax_form_empresa_matriz_NEW_validate_periodo_dias();
  scCssBlur(oThis);
}

function sc_form_empresa_matriz_NEW_periodo_dias_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empresa_matriz_NEW_periodo_dias_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empresa_matriz_NEW_cambio_sub_onblur(oThis, iSeqRow) {
  do_ajax_form_empresa_matriz_NEW_validate_cambio_sub();
  scCssBlur(oThis);
}

function sc_form_empresa_matriz_NEW_cambio_sub_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empresa_matriz_NEW_cambio_sub_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empresa_matriz_NEW_lema_empresa_onblur(oThis, iSeqRow) {
  do_ajax_form_empresa_matriz_NEW_validate_lema_empresa();
  scCssBlur(oThis);
}

function sc_form_empresa_matriz_NEW_lema_empresa_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empresa_matriz_NEW_lema_empresa_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empresa_matriz_NEW_sms_service_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empresa_matriz_NEW_control_caja_onblur(oThis, iSeqRow) {
  do_ajax_form_empresa_matriz_NEW_validate_control_caja();
  scCssBlur(oThis);
}

function sc_form_empresa_matriz_NEW_control_caja_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empresa_matriz_NEW_control_caja_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empresa_matriz_NEW_par_resolucion_onblur(oThis, iSeqRow) {
  do_ajax_form_empresa_matriz_NEW_validate_par_resolucion();
  scCssBlur(oThis);
}

function sc_form_empresa_matriz_NEW_par_resolucion_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empresa_matriz_NEW_par_resolucion_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empresa_matriz_NEW_calcular_diferencia_precio_oc_onblur(oThis, iSeqRow) {
  do_ajax_form_empresa_matriz_NEW_validate_calcular_diferencia_precio_oc();
  scCssBlur(oThis);
}

function sc_form_empresa_matriz_NEW_calcular_diferencia_precio_oc_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empresa_matriz_NEW_calcular_diferencia_precio_oc_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empresa_matriz_NEW_control_exi_cotizacion_onblur(oThis, iSeqRow) {
  do_ajax_form_empresa_matriz_NEW_validate_control_exi_cotizacion();
  scCssBlur(oThis);
}

function sc_form_empresa_matriz_NEW_control_exi_cotizacion_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empresa_matriz_NEW_control_exi_cotizacion_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empresa_matriz_NEW_uvt_venta_onblur(oThis, iSeqRow) {
  do_ajax_form_empresa_matriz_NEW_validate_uvt_venta();
  scCssBlur(oThis);
}

function sc_form_empresa_matriz_NEW_uvt_venta_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empresa_matriz_NEW_uvt_venta_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empresa_matriz_NEW_egreso_dev_onblur(oThis, iSeqRow) {
  do_ajax_form_empresa_matriz_NEW_validate_egreso_dev();
  scCssBlur(oThis);
}

function sc_form_empresa_matriz_NEW_egreso_dev_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empresa_matriz_NEW_egreso_dev_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empresa_matriz_NEW_cant_uvt_onblur(oThis, iSeqRow) {
  do_ajax_form_empresa_matriz_NEW_validate_cant_uvt();
  scCssBlur(oThis);
}

function sc_form_empresa_matriz_NEW_cant_uvt_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empresa_matriz_NEW_cant_uvt_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empresa_matriz_NEW_tiene_articulo_atributo_onblur(oThis, iSeqRow) {
  do_ajax_form_empresa_matriz_NEW_validate_tiene_articulo_atributo();
  scCssBlur(oThis);
}

function sc_form_empresa_matriz_NEW_tiene_articulo_atributo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empresa_matriz_NEW_tiene_articulo_atributo_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empresa_matriz_NEW_docs_elect_segundo_plano_onblur(oThis, iSeqRow) {
  do_ajax_form_empresa_matriz_NEW_validate_docs_elect_segundo_plano();
  scCssBlur(oThis);
}

function sc_form_empresa_matriz_NEW_docs_elect_segundo_plano_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empresa_matriz_NEW_docs_elect_segundo_plano_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empresa_matriz_NEW_subcentros_dashboard_onblur(oThis, iSeqRow) {
  do_ajax_form_empresa_matriz_NEW_validate_subcentros_dashboard();
  scCssBlur(oThis);
}

function sc_form_empresa_matriz_NEW_subcentros_dashboard_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empresa_matriz_NEW_subcentros_dashboard_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empresa_matriz_NEW_otras_configuraciones_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empresa_matriz_NEW_activar_art_ref_onblur(oThis, iSeqRow) {
  do_ajax_form_empresa_matriz_NEW_validate_activar_art_ref();
  scCssBlur(oThis);
}

function sc_form_empresa_matriz_NEW_activar_art_ref_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empresa_matriz_NEW_activar_art_ref_onclick(oThis, iSeqRow) {
  do_ajax_form_empresa_matriz_NEW_event_activar_art_ref_onclick();
}

function sc_form_empresa_matriz_NEW_activar_art_ref_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empresa_matriz_NEW_referencia_anter_auto_onblur(oThis, iSeqRow) {
  do_ajax_form_empresa_matriz_NEW_validate_referencia_anter_auto();
  scCssBlur(oThis);
}

function sc_form_empresa_matriz_NEW_referencia_anter_auto_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empresa_matriz_NEW_referencia_anter_auto_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empresa_matriz_NEW_tipo_a_onblur(oThis, iSeqRow) {
  do_ajax_form_empresa_matriz_NEW_validate_tipo_a();
  scCssBlur(oThis);
}

function sc_form_empresa_matriz_NEW_tipo_a_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empresa_matriz_NEW_tipo_a_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empresa_matriz_NEW_tipo_b_onblur(oThis, iSeqRow) {
  do_ajax_form_empresa_matriz_NEW_validate_tipo_b();
  scCssBlur(oThis);
}

function sc_form_empresa_matriz_NEW_tipo_b_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empresa_matriz_NEW_tipo_b_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empresa_matriz_NEW_tipo_c_onblur(oThis, iSeqRow) {
  do_ajax_form_empresa_matriz_NEW_validate_tipo_c();
  scCssBlur(oThis);
}

function sc_form_empresa_matriz_NEW_tipo_c_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empresa_matriz_NEW_tipo_c_onfocus(oThis, iSeqRow) {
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
}

function displayChange_page_2(status) {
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
	displayChange_field("razonsocial", "", status);
	displayChange_field("nomcomercial", "", status);
	displayChange_field("nit", "", status);
	displayChange_field("digito_v", "", status);
	displayChange_field("regimen", "", status);
	displayChange_field("clase_contribuyente", "", status);
	displayChange_field("nemonico", "", status);
	displayChange_field("direccion", "", status);
	displayChange_field("telempresa", "", status);
	displayChange_field("replegal", "", status);
	displayChange_field("departamento", "", status);
	displayChange_field("municipio", "", status);
	displayChange_field("correo", "", status);
	displayChange_field("pagina", "", status);
	displayChange_field("control_caja", "", status);
	displayChange_field("control_exi_cotizacion", "", status);
	displayChange_field("uvt_venta", "", status);
	displayChange_field("cant_uvt", "", status);
	displayChange_field("egreso_dev", "", status);
}

function displayChange_block_1(status) {
	displayChange_field("lema_empresa", "", status);
}

function displayChange_block_2(status) {
	displayChange_field("logo", "", status);
}

function displayChange_block_3(status) {
	displayChange_field("autoretenedor_cree", "", status);
}

function displayChange_block_4(status) {
	displayChange_field("factor_seguridad", "", status);
	displayChange_field("periodo_dias", "", status);
	displayChange_field("cambio_sub", "", status);
	displayChange_field("meses_sugerido", "", status);
	displayChange_field("par_resolucion", "", status);
	displayChange_field("calcular_diferencia_precio_oc", "", status);
}

function displayChange_block_5(status) {
	displayChange_field("tiene_articulo_atributo", "", status);
	displayChange_field("docs_elect_segundo_plano", "", status);
	displayChange_field("subcentros_dashboard", "", status);
	displayChange_field("activar_art_ref", "", status);
}

function displayChange_block_6(status) {
	displayChange_field("referencia_anter_auto", "", status);
}

function displayChange_block_7(status) {
	displayChange_field("tipo_a", "", status);
	displayChange_field("inicio_a", "", status);
	displayChange_field("fin_a", "", status);
	displayChange_field("tipo_b", "", status);
	displayChange_field("inicio_b", "", status);
	displayChange_field("fin_b", "", status);
	displayChange_field("tipo_c", "", status);
	displayChange_field("inicio_c", "", status);
	displayChange_field("fin_c", "", status);
	displayChange_field("codigoempresa", "", status);
}

function displayChange_row(row, status) {
	displayChange_field_razonsocial(row, status);
	displayChange_field_nomcomercial(row, status);
	displayChange_field_nit(row, status);
	displayChange_field_digito_v(row, status);
	displayChange_field_regimen(row, status);
	displayChange_field_clase_contribuyente(row, status);
	displayChange_field_nemonico(row, status);
	displayChange_field_direccion(row, status);
	displayChange_field_telempresa(row, status);
	displayChange_field_replegal(row, status);
	displayChange_field_departamento(row, status);
	displayChange_field_municipio(row, status);
	displayChange_field_correo(row, status);
	displayChange_field_pagina(row, status);
	displayChange_field_control_caja(row, status);
	displayChange_field_control_exi_cotizacion(row, status);
	displayChange_field_uvt_venta(row, status);
	displayChange_field_cant_uvt(row, status);
	displayChange_field_egreso_dev(row, status);
	displayChange_field_lema_empresa(row, status);
	displayChange_field_logo(row, status);
	displayChange_field_autoretenedor_cree(row, status);
	displayChange_field_factor_seguridad(row, status);
	displayChange_field_periodo_dias(row, status);
	displayChange_field_cambio_sub(row, status);
	displayChange_field_meses_sugerido(row, status);
	displayChange_field_par_resolucion(row, status);
	displayChange_field_calcular_diferencia_precio_oc(row, status);
	displayChange_field_tiene_articulo_atributo(row, status);
	displayChange_field_docs_elect_segundo_plano(row, status);
	displayChange_field_subcentros_dashboard(row, status);
	displayChange_field_activar_art_ref(row, status);
	displayChange_field_referencia_anter_auto(row, status);
	displayChange_field_tipo_a(row, status);
	displayChange_field_inicio_a(row, status);
	displayChange_field_fin_a(row, status);
	displayChange_field_tipo_b(row, status);
	displayChange_field_inicio_b(row, status);
	displayChange_field_fin_b(row, status);
	displayChange_field_tipo_c(row, status);
	displayChange_field_inicio_c(row, status);
	displayChange_field_fin_c(row, status);
	displayChange_field_codigoempresa(row, status);
}

function displayChange_field(field, row, status) {
	if ("razonsocial" == field) {
		displayChange_field_razonsocial(row, status);
	}
	if ("nomcomercial" == field) {
		displayChange_field_nomcomercial(row, status);
	}
	if ("nit" == field) {
		displayChange_field_nit(row, status);
	}
	if ("digito_v" == field) {
		displayChange_field_digito_v(row, status);
	}
	if ("regimen" == field) {
		displayChange_field_regimen(row, status);
	}
	if ("clase_contribuyente" == field) {
		displayChange_field_clase_contribuyente(row, status);
	}
	if ("nemonico" == field) {
		displayChange_field_nemonico(row, status);
	}
	if ("direccion" == field) {
		displayChange_field_direccion(row, status);
	}
	if ("telempresa" == field) {
		displayChange_field_telempresa(row, status);
	}
	if ("replegal" == field) {
		displayChange_field_replegal(row, status);
	}
	if ("departamento" == field) {
		displayChange_field_departamento(row, status);
	}
	if ("municipio" == field) {
		displayChange_field_municipio(row, status);
	}
	if ("correo" == field) {
		displayChange_field_correo(row, status);
	}
	if ("pagina" == field) {
		displayChange_field_pagina(row, status);
	}
	if ("control_caja" == field) {
		displayChange_field_control_caja(row, status);
	}
	if ("control_exi_cotizacion" == field) {
		displayChange_field_control_exi_cotizacion(row, status);
	}
	if ("uvt_venta" == field) {
		displayChange_field_uvt_venta(row, status);
	}
	if ("cant_uvt" == field) {
		displayChange_field_cant_uvt(row, status);
	}
	if ("egreso_dev" == field) {
		displayChange_field_egreso_dev(row, status);
	}
	if ("lema_empresa" == field) {
		displayChange_field_lema_empresa(row, status);
	}
	if ("logo" == field) {
		displayChange_field_logo(row, status);
	}
	if ("autoretenedor_cree" == field) {
		displayChange_field_autoretenedor_cree(row, status);
	}
	if ("factor_seguridad" == field) {
		displayChange_field_factor_seguridad(row, status);
	}
	if ("periodo_dias" == field) {
		displayChange_field_periodo_dias(row, status);
	}
	if ("cambio_sub" == field) {
		displayChange_field_cambio_sub(row, status);
	}
	if ("meses_sugerido" == field) {
		displayChange_field_meses_sugerido(row, status);
	}
	if ("par_resolucion" == field) {
		displayChange_field_par_resolucion(row, status);
	}
	if ("calcular_diferencia_precio_oc" == field) {
		displayChange_field_calcular_diferencia_precio_oc(row, status);
	}
	if ("tiene_articulo_atributo" == field) {
		displayChange_field_tiene_articulo_atributo(row, status);
	}
	if ("docs_elect_segundo_plano" == field) {
		displayChange_field_docs_elect_segundo_plano(row, status);
	}
	if ("subcentros_dashboard" == field) {
		displayChange_field_subcentros_dashboard(row, status);
	}
	if ("activar_art_ref" == field) {
		displayChange_field_activar_art_ref(row, status);
	}
	if ("referencia_anter_auto" == field) {
		displayChange_field_referencia_anter_auto(row, status);
	}
	if ("tipo_a" == field) {
		displayChange_field_tipo_a(row, status);
	}
	if ("inicio_a" == field) {
		displayChange_field_inicio_a(row, status);
	}
	if ("fin_a" == field) {
		displayChange_field_fin_a(row, status);
	}
	if ("tipo_b" == field) {
		displayChange_field_tipo_b(row, status);
	}
	if ("inicio_b" == field) {
		displayChange_field_inicio_b(row, status);
	}
	if ("fin_b" == field) {
		displayChange_field_fin_b(row, status);
	}
	if ("tipo_c" == field) {
		displayChange_field_tipo_c(row, status);
	}
	if ("inicio_c" == field) {
		displayChange_field_inicio_c(row, status);
	}
	if ("fin_c" == field) {
		displayChange_field_fin_c(row, status);
	}
	if ("codigoempresa" == field) {
		displayChange_field_codigoempresa(row, status);
	}
}

function displayChange_field_razonsocial(row, status) {
}

function displayChange_field_nomcomercial(row, status) {
}

function displayChange_field_nit(row, status) {
}

function displayChange_field_digito_v(row, status) {
}

function displayChange_field_regimen(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_regimen__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_regimen" + row).select2("destroy");
		}
		scJQSelect2Add(row, "regimen");
	}
}

function displayChange_field_clase_contribuyente(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_clase_contribuyente__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_clase_contribuyente" + row).select2("destroy");
		}
		scJQSelect2Add(row, "clase_contribuyente");
	}
}

function displayChange_field_nemonico(row, status) {
}

function displayChange_field_direccion(row, status) {
}

function displayChange_field_telempresa(row, status) {
}

function displayChange_field_replegal(row, status) {
}

function displayChange_field_departamento(row, status) {
}

function displayChange_field_municipio(row, status) {
}

function displayChange_field_correo(row, status) {
}

function displayChange_field_pagina(row, status) {
}

function displayChange_field_control_caja(row, status) {
}

function displayChange_field_control_exi_cotizacion(row, status) {
}

function displayChange_field_uvt_venta(row, status) {
}

function displayChange_field_cant_uvt(row, status) {
}

function displayChange_field_egreso_dev(row, status) {
}

function displayChange_field_lema_empresa(row, status) {
}

function displayChange_field_logo(row, status) {
}

function displayChange_field_autoretenedor_cree(row, status) {
}

function displayChange_field_factor_seguridad(row, status) {
}

function displayChange_field_periodo_dias(row, status) {
}

function displayChange_field_cambio_sub(row, status) {
}

function displayChange_field_meses_sugerido(row, status) {
}

function displayChange_field_par_resolucion(row, status) {
}

function displayChange_field_calcular_diferencia_precio_oc(row, status) {
}

function displayChange_field_tiene_articulo_atributo(row, status) {
}

function displayChange_field_docs_elect_segundo_plano(row, status) {
}

function displayChange_field_subcentros_dashboard(row, status) {
}

function displayChange_field_activar_art_ref(row, status) {
}

function displayChange_field_referencia_anter_auto(row, status) {
	if ("on" == status && typeof $("#nmsc_iframe_liga_form_referencia_anter_auto")[0].contentWindow.scRecreateSelect2 === "function") {
		$("#nmsc_iframe_liga_form_referencia_anter_auto")[0].contentWindow.scRecreateSelect2();
	}
}

function displayChange_field_tipo_a(row, status) {
}

function displayChange_field_inicio_a(row, status) {
}

function displayChange_field_fin_a(row, status) {
}

function displayChange_field_tipo_b(row, status) {
}

function displayChange_field_inicio_b(row, status) {
}

function displayChange_field_fin_b(row, status) {
}

function displayChange_field_tipo_c(row, status) {
}

function displayChange_field_inicio_c(row, status) {
}

function displayChange_field_fin_c(row, status) {
}

function displayChange_field_codigoempresa(row, status) {
}

function scRecreateSelect2() {
	displayChange_field_regimen("all", "on");
	displayChange_field_clase_contribuyente("all", "on");
}
function scResetPagesDisplay() {
	$(".sc-form-page").show();
}

function scHidePage(pageNo) {
	$("#id_form_empresa_matriz_NEW_form" + pageNo).hide();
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
  $("#id_sc_field_logo" + iSeqRow).fileupload({
    datatype: "json",
    url: "form_empresa_matriz_NEW_ul_save.php",
    dropZone: "",
    formData: function() {
      return [
        {name: 'param_field', value: 'logo'},
        {name: 'param_seq', value: '<?php echo $this->Ini->sc_page; ?>'},
        {name: 'upload_file_row', value: iSeqRow}
      ];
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
                         $(t).html("<a href=\"javascript:nm_mostra_doc('0', '"+rs2+"', 'form_empresa_matriz_NEW')\">"+$('#id_read_on_'+field+iSeqRow).text()+"</a>");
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
  if (null == specificField || "regimen" == specificField) {
    scJQSelect2Add_regimen(seqRow);
  }
  if (null == specificField || "clase_contribuyente" == specificField) {
    scJQSelect2Add_clase_contribuyente(seqRow);
  }
} // scJQSelect2Add

function scJQSelect2Add_regimen(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_regimen_obj" : "#id_sc_field_regimen" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_regimen_obj',
      dropdownCssClass: 'css_regimen_obj',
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

function scJQSelect2Add_clase_contribuyente(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_clase_contribuyente_obj" : "#id_sc_field_clase_contribuyente" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_clase_contribuyente_obj',
      dropdownCssClass: 'css_clase_contribuyente_obj',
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
  setTimeout(function () { if ('function' == typeof displayChange_field_regimen) { displayChange_field_regimen(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_clase_contribuyente) { displayChange_field_clase_contribuyente(iLine, "on"); } }, 150);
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

