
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
      case 'lema_empresa':
      case 'logo':
        sc_exib_ocult_pag('form_empresa_matriz_form0');
        break;
      case 'autoretenedor_cree':
      case 'factor_seguridad':
      case 'periodo_dias':
      case 'cambio_sub':
      case 'meses_sugerido':
        sc_exib_ocult_pag('form_empresa_matriz_form1');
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
        sc_exib_ocult_pag('form_empresa_matriz_form2');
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
  scEventControl_data["lema_empresa" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["logo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["autoretenedor_cree" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["factor_seguridad" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["periodo_dias" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cambio_sub" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["meses_sugerido" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["tipo_a" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["tipo_b" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["tipo_c" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["inicio_a" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["inicio_b" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["inicio_c" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["fin_a" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["fin_b" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["fin_c" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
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
  if (scEventControl_data["tipo_a" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tipo_a" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["tipo_b" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tipo_b" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["tipo_c" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tipo_c" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["inicio_a" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["inicio_a" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["inicio_b" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["inicio_b" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["inicio_c" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["inicio_c" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["fin_a" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["fin_a" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["fin_b" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["fin_b" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["fin_c" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["fin_c" + iSeqRow]["change"]) {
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
  $('#id_sc_field_codigoempresa' + iSeqRow).bind('change', function() { sc_form_empresa_matriz_codigoempresa_onchange(this, iSeqRow) });
  $('#id_sc_field_razonsocial' + iSeqRow).bind('blur', function() { sc_form_empresa_matriz_razonsocial_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_form_empresa_matriz_razonsocial_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_empresa_matriz_razonsocial_onfocus(this, iSeqRow) });
  $('#id_sc_field_nomcomercial' + iSeqRow).bind('blur', function() { sc_form_empresa_matriz_nomcomercial_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_form_empresa_matriz_nomcomercial_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_empresa_matriz_nomcomercial_onfocus(this, iSeqRow) });
  $('#id_sc_field_nit' + iSeqRow).bind('blur', function() { sc_form_empresa_matriz_nit_onblur(this, iSeqRow) })
                                 .bind('change', function() { sc_form_empresa_matriz_nit_onchange(this, iSeqRow) })
                                 .bind('focus', function() { sc_form_empresa_matriz_nit_onfocus(this, iSeqRow) });
  $('#id_sc_field_replegal' + iSeqRow).bind('blur', function() { sc_form_empresa_matriz_replegal_onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_form_empresa_matriz_replegal_onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_empresa_matriz_replegal_onfocus(this, iSeqRow) });
  $('#id_sc_field_direccion' + iSeqRow).bind('blur', function() { sc_form_empresa_matriz_direccion_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_form_empresa_matriz_direccion_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_empresa_matriz_direccion_onfocus(this, iSeqRow) });
  $('#id_sc_field_municipio' + iSeqRow).bind('blur', function() { sc_form_empresa_matriz_municipio_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_form_empresa_matriz_municipio_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_empresa_matriz_municipio_onfocus(this, iSeqRow) });
  $('#id_sc_field_departamento' + iSeqRow).bind('blur', function() { sc_form_empresa_matriz_departamento_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_form_empresa_matriz_departamento_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_empresa_matriz_departamento_onfocus(this, iSeqRow) });
  $('#id_sc_field_telempresa' + iSeqRow).bind('blur', function() { sc_form_empresa_matriz_telempresa_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_form_empresa_matriz_telempresa_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_empresa_matriz_telempresa_onfocus(this, iSeqRow) });
  $('#id_sc_field_correo' + iSeqRow).bind('blur', function() { sc_form_empresa_matriz_correo_onblur(this, iSeqRow) })
                                    .bind('change', function() { sc_form_empresa_matriz_correo_onchange(this, iSeqRow) })
                                    .bind('focus', function() { sc_form_empresa_matriz_correo_onfocus(this, iSeqRow) });
  $('#id_sc_field_pagina' + iSeqRow).bind('blur', function() { sc_form_empresa_matriz_pagina_onblur(this, iSeqRow) })
                                    .bind('change', function() { sc_form_empresa_matriz_pagina_onchange(this, iSeqRow) })
                                    .bind('focus', function() { sc_form_empresa_matriz_pagina_onfocus(this, iSeqRow) });
  $('#id_sc_field_logo' + iSeqRow).bind('blur', function() { sc_form_empresa_matriz_logo_onblur(this, iSeqRow) })
                                  .bind('change', function() { sc_form_empresa_matriz_logo_onchange(this, iSeqRow) })
                                  .bind('focus', function() { sc_form_empresa_matriz_logo_onfocus(this, iSeqRow) });
  $('#id_sc_field_nemonico' + iSeqRow).bind('blur', function() { sc_form_empresa_matriz_nemonico_onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_form_empresa_matriz_nemonico_onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_empresa_matriz_nemonico_onfocus(this, iSeqRow) });
  $('#id_sc_field_serial' + iSeqRow).bind('change', function() { sc_form_empresa_matriz_serial_onchange(this, iSeqRow) });
  $('#id_sc_field_digito_v' + iSeqRow).bind('blur', function() { sc_form_empresa_matriz_digito_v_onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_form_empresa_matriz_digito_v_onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_empresa_matriz_digito_v_onfocus(this, iSeqRow) });
  $('#id_sc_field_meses_sugerido' + iSeqRow).bind('blur', function() { sc_form_empresa_matriz_meses_sugerido_onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_form_empresa_matriz_meses_sugerido_onchange(this, iSeqRow) })
                                            .bind('focus', function() { sc_form_empresa_matriz_meses_sugerido_onfocus(this, iSeqRow) });
  $('#id_sc_field_factor_seguridad' + iSeqRow).bind('blur', function() { sc_form_empresa_matriz_factor_seguridad_onblur(this, iSeqRow) })
                                              .bind('change', function() { sc_form_empresa_matriz_factor_seguridad_onchange(this, iSeqRow) })
                                              .bind('focus', function() { sc_form_empresa_matriz_factor_seguridad_onfocus(this, iSeqRow) });
  $('#id_sc_field_regimen' + iSeqRow).bind('blur', function() { sc_form_empresa_matriz_regimen_onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_form_empresa_matriz_regimen_onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_empresa_matriz_regimen_onfocus(this, iSeqRow) });
  $('#id_sc_field_clase_contribuyente' + iSeqRow).bind('blur', function() { sc_form_empresa_matriz_clase_contribuyente_onblur(this, iSeqRow) })
                                                 .bind('change', function() { sc_form_empresa_matriz_clase_contribuyente_onchange(this, iSeqRow) })
                                                 .bind('focus', function() { sc_form_empresa_matriz_clase_contribuyente_onfocus(this, iSeqRow) });
  $('#id_sc_field_inicio_a' + iSeqRow).bind('blur', function() { sc_form_empresa_matriz_inicio_a_onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_form_empresa_matriz_inicio_a_onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_empresa_matriz_inicio_a_onfocus(this, iSeqRow) });
  $('#id_sc_field_fin_a' + iSeqRow).bind('blur', function() { sc_form_empresa_matriz_fin_a_onblur(this, iSeqRow) })
                                   .bind('change', function() { sc_form_empresa_matriz_fin_a_onchange(this, iSeqRow) })
                                   .bind('focus', function() { sc_form_empresa_matriz_fin_a_onfocus(this, iSeqRow) });
  $('#id_sc_field_inicio_b' + iSeqRow).bind('blur', function() { sc_form_empresa_matriz_inicio_b_onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_form_empresa_matriz_inicio_b_onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_empresa_matriz_inicio_b_onfocus(this, iSeqRow) });
  $('#id_sc_field_fin_b' + iSeqRow).bind('blur', function() { sc_form_empresa_matriz_fin_b_onblur(this, iSeqRow) })
                                   .bind('change', function() { sc_form_empresa_matriz_fin_b_onchange(this, iSeqRow) })
                                   .bind('focus', function() { sc_form_empresa_matriz_fin_b_onfocus(this, iSeqRow) });
  $('#id_sc_field_inicio_c' + iSeqRow).bind('blur', function() { sc_form_empresa_matriz_inicio_c_onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_form_empresa_matriz_inicio_c_onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_empresa_matriz_inicio_c_onfocus(this, iSeqRow) });
  $('#id_sc_field_fin_c' + iSeqRow).bind('blur', function() { sc_form_empresa_matriz_fin_c_onblur(this, iSeqRow) })
                                   .bind('change', function() { sc_form_empresa_matriz_fin_c_onchange(this, iSeqRow) })
                                   .bind('focus', function() { sc_form_empresa_matriz_fin_c_onfocus(this, iSeqRow) });
  $('#id_sc_field_autoretenedor_cree' + iSeqRow).bind('blur', function() { sc_form_empresa_matriz_autoretenedor_cree_onblur(this, iSeqRow) })
                                                .bind('change', function() { sc_form_empresa_matriz_autoretenedor_cree_onchange(this, iSeqRow) })
                                                .bind('focus', function() { sc_form_empresa_matriz_autoretenedor_cree_onfocus(this, iSeqRow) });
  $('#id_sc_field_periodo_dias' + iSeqRow).bind('blur', function() { sc_form_empresa_matriz_periodo_dias_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_form_empresa_matriz_periodo_dias_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_empresa_matriz_periodo_dias_onfocus(this, iSeqRow) });
  $('#id_sc_field_cambio_sub' + iSeqRow).bind('blur', function() { sc_form_empresa_matriz_cambio_sub_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_form_empresa_matriz_cambio_sub_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_empresa_matriz_cambio_sub_onfocus(this, iSeqRow) });
  $('#id_sc_field_lema_empresa' + iSeqRow).bind('blur', function() { sc_form_empresa_matriz_lema_empresa_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_form_empresa_matriz_lema_empresa_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_empresa_matriz_lema_empresa_onfocus(this, iSeqRow) });
  $('#id_sc_field_sms_service' + iSeqRow).bind('change', function() { sc_form_empresa_matriz_sms_service_onchange(this, iSeqRow) });
  $('#id_sc_field_control_caja' + iSeqRow).bind('blur', function() { sc_form_empresa_matriz_control_caja_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_form_empresa_matriz_control_caja_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_empresa_matriz_control_caja_onfocus(this, iSeqRow) });
  $('#id_sc_field_tipo_a' + iSeqRow).bind('blur', function() { sc_form_empresa_matriz_tipo_a_onblur(this, iSeqRow) })
                                    .bind('change', function() { sc_form_empresa_matriz_tipo_a_onchange(this, iSeqRow) })
                                    .bind('focus', function() { sc_form_empresa_matriz_tipo_a_onfocus(this, iSeqRow) });
  $('#id_sc_field_tipo_b' + iSeqRow).bind('blur', function() { sc_form_empresa_matriz_tipo_b_onblur(this, iSeqRow) })
                                    .bind('change', function() { sc_form_empresa_matriz_tipo_b_onchange(this, iSeqRow) })
                                    .bind('focus', function() { sc_form_empresa_matriz_tipo_b_onfocus(this, iSeqRow) });
  $('#id_sc_field_tipo_c' + iSeqRow).bind('blur', function() { sc_form_empresa_matriz_tipo_c_onblur(this, iSeqRow) })
                                    .bind('change', function() { sc_form_empresa_matriz_tipo_c_onchange(this, iSeqRow) })
                                    .bind('focus', function() { sc_form_empresa_matriz_tipo_c_onfocus(this, iSeqRow) });
  $('.sc-ui-radio-control_caja' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-radio-autoretenedor_cree' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-checkbox-cambio_sub' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
} // scJQEventsAdd

function sc_form_empresa_matriz_codigoempresa_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empresa_matriz_razonsocial_onblur(oThis, iSeqRow) {
  do_ajax_form_empresa_matriz_validate_razonsocial();
  scCssBlur(oThis);
}

function sc_form_empresa_matriz_razonsocial_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empresa_matriz_razonsocial_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empresa_matriz_nomcomercial_onblur(oThis, iSeqRow) {
  do_ajax_form_empresa_matriz_validate_nomcomercial();
  scCssBlur(oThis);
}

function sc_form_empresa_matriz_nomcomercial_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empresa_matriz_nomcomercial_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empresa_matriz_nit_onblur(oThis, iSeqRow) {
  do_ajax_form_empresa_matriz_validate_nit();
  scCssBlur(oThis);
  do_ajax_form_empresa_matriz_event_nit_onblur();
}

function sc_form_empresa_matriz_nit_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empresa_matriz_nit_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empresa_matriz_replegal_onblur(oThis, iSeqRow) {
  do_ajax_form_empresa_matriz_validate_replegal();
  scCssBlur(oThis);
}

function sc_form_empresa_matriz_replegal_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empresa_matriz_replegal_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empresa_matriz_direccion_onblur(oThis, iSeqRow) {
  do_ajax_form_empresa_matriz_validate_direccion();
  scCssBlur(oThis);
}

function sc_form_empresa_matriz_direccion_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empresa_matriz_direccion_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empresa_matriz_municipio_onblur(oThis, iSeqRow) {
  do_ajax_form_empresa_matriz_validate_municipio();
  scCssBlur(oThis);
}

function sc_form_empresa_matriz_municipio_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empresa_matriz_municipio_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_form_empresa_matriz_departamento_onblur(oThis, iSeqRow) {
  do_ajax_form_empresa_matriz_validate_departamento();
  scCssBlur(oThis);
}

function sc_form_empresa_matriz_departamento_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empresa_matriz_departamento_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_form_empresa_matriz_telempresa_onblur(oThis, iSeqRow) {
  do_ajax_form_empresa_matriz_validate_telempresa();
  scCssBlur(oThis);
}

function sc_form_empresa_matriz_telempresa_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empresa_matriz_telempresa_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empresa_matriz_correo_onblur(oThis, iSeqRow) {
  do_ajax_form_empresa_matriz_validate_correo();
  scCssBlur(oThis);
}

function sc_form_empresa_matriz_correo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empresa_matriz_correo_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empresa_matriz_pagina_onblur(oThis, iSeqRow) {
  do_ajax_form_empresa_matriz_validate_pagina();
  scCssBlur(oThis);
}

function sc_form_empresa_matriz_pagina_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empresa_matriz_pagina_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empresa_matriz_logo_onblur(oThis, iSeqRow) {
  scCssBlur(oThis);
}

function sc_form_empresa_matriz_logo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empresa_matriz_logo_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_form_empresa_matriz_nemonico_onblur(oThis, iSeqRow) {
  do_ajax_form_empresa_matriz_validate_nemonico();
  scCssBlur(oThis);
}

function sc_form_empresa_matriz_nemonico_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empresa_matriz_nemonico_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empresa_matriz_serial_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empresa_matriz_digito_v_onblur(oThis, iSeqRow) {
  do_ajax_form_empresa_matriz_validate_digito_v();
  scCssBlur(oThis);
}

function sc_form_empresa_matriz_digito_v_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empresa_matriz_digito_v_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empresa_matriz_meses_sugerido_onblur(oThis, iSeqRow) {
  do_ajax_form_empresa_matriz_validate_meses_sugerido();
  scCssBlur(oThis);
}

function sc_form_empresa_matriz_meses_sugerido_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empresa_matriz_meses_sugerido_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empresa_matriz_factor_seguridad_onblur(oThis, iSeqRow) {
  do_ajax_form_empresa_matriz_validate_factor_seguridad();
  scCssBlur(oThis);
}

function sc_form_empresa_matriz_factor_seguridad_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empresa_matriz_factor_seguridad_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empresa_matriz_regimen_onblur(oThis, iSeqRow) {
  do_ajax_form_empresa_matriz_validate_regimen();
  scCssBlur(oThis);
}

function sc_form_empresa_matriz_regimen_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empresa_matriz_regimen_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empresa_matriz_clase_contribuyente_onblur(oThis, iSeqRow) {
  do_ajax_form_empresa_matriz_validate_clase_contribuyente();
  scCssBlur(oThis);
}

function sc_form_empresa_matriz_clase_contribuyente_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empresa_matriz_clase_contribuyente_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empresa_matriz_inicio_a_onblur(oThis, iSeqRow) {
  do_ajax_form_empresa_matriz_validate_inicio_a();
  scCssBlur(oThis);
}

function sc_form_empresa_matriz_inicio_a_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empresa_matriz_inicio_a_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empresa_matriz_fin_a_onblur(oThis, iSeqRow) {
  do_ajax_form_empresa_matriz_validate_fin_a();
  scCssBlur(oThis);
}

function sc_form_empresa_matriz_fin_a_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empresa_matriz_fin_a_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empresa_matriz_inicio_b_onblur(oThis, iSeqRow) {
  do_ajax_form_empresa_matriz_validate_inicio_b();
  scCssBlur(oThis);
}

function sc_form_empresa_matriz_inicio_b_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empresa_matriz_inicio_b_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empresa_matriz_fin_b_onblur(oThis, iSeqRow) {
  do_ajax_form_empresa_matriz_validate_fin_b();
  scCssBlur(oThis);
}

function sc_form_empresa_matriz_fin_b_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empresa_matriz_fin_b_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empresa_matriz_inicio_c_onblur(oThis, iSeqRow) {
  do_ajax_form_empresa_matriz_validate_inicio_c();
  scCssBlur(oThis);
}

function sc_form_empresa_matriz_inicio_c_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empresa_matriz_inicio_c_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empresa_matriz_fin_c_onblur(oThis, iSeqRow) {
  do_ajax_form_empresa_matriz_validate_fin_c();
  scCssBlur(oThis);
}

function sc_form_empresa_matriz_fin_c_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empresa_matriz_fin_c_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empresa_matriz_autoretenedor_cree_onblur(oThis, iSeqRow) {
  do_ajax_form_empresa_matriz_validate_autoretenedor_cree();
  scCssBlur(oThis);
}

function sc_form_empresa_matriz_autoretenedor_cree_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empresa_matriz_autoretenedor_cree_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empresa_matriz_periodo_dias_onblur(oThis, iSeqRow) {
  do_ajax_form_empresa_matriz_validate_periodo_dias();
  scCssBlur(oThis);
}

function sc_form_empresa_matriz_periodo_dias_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empresa_matriz_periodo_dias_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empresa_matriz_cambio_sub_onblur(oThis, iSeqRow) {
  do_ajax_form_empresa_matriz_validate_cambio_sub();
  scCssBlur(oThis);
}

function sc_form_empresa_matriz_cambio_sub_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empresa_matriz_cambio_sub_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empresa_matriz_lema_empresa_onblur(oThis, iSeqRow) {
  do_ajax_form_empresa_matriz_validate_lema_empresa();
  scCssBlur(oThis);
}

function sc_form_empresa_matriz_lema_empresa_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empresa_matriz_lema_empresa_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empresa_matriz_sms_service_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empresa_matriz_control_caja_onblur(oThis, iSeqRow) {
  do_ajax_form_empresa_matriz_validate_control_caja();
  scCssBlur(oThis);
}

function sc_form_empresa_matriz_control_caja_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empresa_matriz_control_caja_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empresa_matriz_tipo_a_onblur(oThis, iSeqRow) {
  do_ajax_form_empresa_matriz_validate_tipo_a();
  scCssBlur(oThis);
}

function sc_form_empresa_matriz_tipo_a_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empresa_matriz_tipo_a_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empresa_matriz_tipo_b_onblur(oThis, iSeqRow) {
  do_ajax_form_empresa_matriz_validate_tipo_b();
  scCssBlur(oThis);
}

function sc_form_empresa_matriz_tipo_b_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empresa_matriz_tipo_b_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empresa_matriz_tipo_c_onblur(oThis, iSeqRow) {
  do_ajax_form_empresa_matriz_validate_tipo_c();
  scCssBlur(oThis);
}

function sc_form_empresa_matriz_tipo_c_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empresa_matriz_tipo_c_onfocus(oThis, iSeqRow) {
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
}

function displayChange_page_2(status) {
	displayChange_block("5", status);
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
}

function displayChange_block_5(status) {
	displayChange_field("tipo_a", "", status);
	displayChange_field("inicio_a", "", status);
	displayChange_field("fin_a", "", status);
	displayChange_field("tipo_b", "", status);
	displayChange_field("inicio_b", "", status);
	displayChange_field("fin_b", "", status);
	displayChange_field("tipo_c", "", status);
	displayChange_field("inicio_c", "", status);
	displayChange_field("fin_c", "", status);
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
	displayChange_field_lema_empresa(row, status);
	displayChange_field_logo(row, status);
	displayChange_field_autoretenedor_cree(row, status);
	displayChange_field_factor_seguridad(row, status);
	displayChange_field_periodo_dias(row, status);
	displayChange_field_cambio_sub(row, status);
	displayChange_field_meses_sugerido(row, status);
	displayChange_field_tipo_a(row, status);
	displayChange_field_tipo_b(row, status);
	displayChange_field_tipo_c(row, status);
	displayChange_field_inicio_a(row, status);
	displayChange_field_inicio_b(row, status);
	displayChange_field_inicio_c(row, status);
	displayChange_field_fin_a(row, status);
	displayChange_field_fin_b(row, status);
	displayChange_field_fin_c(row, status);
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
	if ("tipo_a" == field) {
		displayChange_field_tipo_a(row, status);
	}
	if ("tipo_b" == field) {
		displayChange_field_tipo_b(row, status);
	}
	if ("tipo_c" == field) {
		displayChange_field_tipo_c(row, status);
	}
	if ("inicio_a" == field) {
		displayChange_field_inicio_a(row, status);
	}
	if ("inicio_b" == field) {
		displayChange_field_inicio_b(row, status);
	}
	if ("inicio_c" == field) {
		displayChange_field_inicio_c(row, status);
	}
	if ("fin_a" == field) {
		displayChange_field_fin_a(row, status);
	}
	if ("fin_b" == field) {
		displayChange_field_fin_b(row, status);
	}
	if ("fin_c" == field) {
		displayChange_field_fin_c(row, status);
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
}

function displayChange_field_clase_contribuyente(row, status) {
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

function displayChange_field_tipo_a(row, status) {
}

function displayChange_field_tipo_b(row, status) {
}

function displayChange_field_tipo_c(row, status) {
}

function displayChange_field_inicio_a(row, status) {
}

function displayChange_field_inicio_b(row, status) {
}

function displayChange_field_inicio_c(row, status) {
}

function displayChange_field_fin_a(row, status) {
}

function displayChange_field_fin_b(row, status) {
}

function displayChange_field_fin_c(row, status) {
}

function scRecreateSelect2() {
}
function scResetPagesDisplay() {
	$(".sc-form-page").show();
}

function scHidePage(pageNo) {
	$("#id_form_empresa_matriz_form" + pageNo).hide();
}

function scCheckNoPageSelected() {
	if (!$(".sc-form-page").filter(".scTabActive").filter(":visible").length) {
		var inactiveTabs = $(".sc-form-page").filter(".scTabInactive").filter(":visible");
		if (inactiveTabs.length) {
			var tabNo = $(inactiveTabs[0]).attr("id").substr(27);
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
    url: "form_empresa_matriz_ul_save.php",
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
                         $(t).html("<a href=\"javascript:nm_mostra_doc('0', '"+rs2+"', 'form_empresa_matriz')\">"+$('#id_read_on_'+field+iSeqRow).text()+"</a>");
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
} // scJQSelect2Add


function scJQElementsAdd(iLine) {
  scJQEventsAdd(iLine);
  scEventControl_init(iLine);
  scJQPopupAdd(iLine);
  scJQUploadAdd(iLine);
  scJQSelect2Add(iLine);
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

