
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
  scEventControl_data["sigla" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cajero" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["centro_costo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cola" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["serialact" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["anular_factu_ante" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cta_contable" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["caja_principal" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["id_caja_ptv" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["tipo_cuenta" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["resolucion_dian" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["tipo_cuenta2" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["resolucion_dian2" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["funciones" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["busqueda" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["tipo_imp" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cliente" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["lista_1" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["funciones2" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["busqueda2" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["tipo_imp2" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cuenta_reserva" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["lista_2" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["t_faltante" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cc_faltante" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["faltante" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["t_sobrante" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cc_sobrante" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["sobrante" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["sigla" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["sigla" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cajero" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cajero" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["centro_costo" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["centro_costo" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cola" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cola" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["serialact" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["serialact" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["anular_factu_ante" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["anular_factu_ante" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cta_contable" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cta_contable" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["caja_principal" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["caja_principal" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["id_caja_ptv" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["id_caja_ptv" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["tipo_cuenta" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tipo_cuenta" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["resolucion_dian" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["resolucion_dian" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["tipo_cuenta2" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tipo_cuenta2" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["resolucion_dian2" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["resolucion_dian2" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["funciones" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["funciones" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["busqueda" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["busqueda" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["tipo_imp" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tipo_imp" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cliente" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cliente" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["lista_1" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["lista_1" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["funciones2" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["funciones2" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["busqueda2" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["busqueda2" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["tipo_imp2" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tipo_imp2" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cuenta_reserva" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cuenta_reserva" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["lista_2" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["lista_2" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["t_faltante" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["t_faltante" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cc_faltante" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cc_faltante" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["faltante" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["faltante" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["t_sobrante" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["t_sobrante" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cc_sobrante" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cc_sobrante" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["sobrante" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["sobrante" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["t_sobrante" + iSeqRow]["autocomp"]) {
    return true;
  }
  if (scEventControl_data["cc_sobrante" + iSeqRow]["autocomp"]) {
    return true;
  }
  if (scEventControl_data["cc_faltante" + iSeqRow]["autocomp"]) {
    return true;
  }
  if (scEventControl_data["t_faltante" + iSeqRow]["autocomp"]) {
    return true;
  }
  if (scEventControl_data["cliente" + iSeqRow]["autocomp"]) {
    return true;
  }
  if (scEventControl_data["cta_contable" + iSeqRow]["autocomp"]) {
    return true;
  }
  if (scEventControl_data["id_caja_ptv" + iSeqRow]["autocomp"]) {
    return true;
  }
  return false;
} // scEventControl_active

function scEventControl_onFocus(oField, iSeq) {
  var fieldId, fieldName;
  fieldId = $(oField).attr("id");
  fieldName = fieldId.substr(12);
  scEventControl_data[fieldName]["blur"] = true;
  if ("cajero" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("centro_costo" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("caja_principal" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("tipo_cuenta" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("resolucion_dian" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("tipo_cuenta2" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("resolucion_dian2" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("lista_1" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("cuenta_reserva" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("lista_2" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("estado" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("bandera" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("tipo_venta_ptv" + iSeq == fieldName) {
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
  $('#id_sc_field_id_ptv' + iSeqRow).bind('change', function() { sc_form_ptv_id_ptv_onchange(this, iSeqRow) });
  $('#id_sc_field_sigla' + iSeqRow).bind('blur', function() { sc_form_ptv_sigla_onblur(this, iSeqRow) })
                                   .bind('change', function() { sc_form_ptv_sigla_onchange(this, iSeqRow) })
                                   .bind('focus', function() { sc_form_ptv_sigla_onfocus(this, iSeqRow) });
  $('#id_sc_field_estado' + iSeqRow).bind('change', function() { sc_form_ptv_estado_onchange(this, iSeqRow) });
  $('#id_sc_field_cajero' + iSeqRow).bind('blur', function() { sc_form_ptv_cajero_onblur(this, iSeqRow) })
                                    .bind('change', function() { sc_form_ptv_cajero_onchange(this, iSeqRow) })
                                    .bind('focus', function() { sc_form_ptv_cajero_onfocus(this, iSeqRow) });
  $('#id_sc_field_busqueda' + iSeqRow).bind('blur', function() { sc_form_ptv_busqueda_onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_form_ptv_busqueda_onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_ptv_busqueda_onfocus(this, iSeqRow) });
  $('#id_sc_field_funciones' + iSeqRow).bind('blur', function() { sc_form_ptv_funciones_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_form_ptv_funciones_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_ptv_funciones_onfocus(this, iSeqRow) });
  $('#id_sc_field_tipo_imp' + iSeqRow).bind('blur', function() { sc_form_ptv_tipo_imp_onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_form_ptv_tipo_imp_onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_ptv_tipo_imp_onfocus(this, iSeqRow) });
  $('#id_sc_field_tipo_cuenta' + iSeqRow).bind('blur', function() { sc_form_ptv_tipo_cuenta_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_form_ptv_tipo_cuenta_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_ptv_tipo_cuenta_onfocus(this, iSeqRow) });
  $('#id_sc_field_centro_costo' + iSeqRow).bind('blur', function() { sc_form_ptv_centro_costo_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_form_ptv_centro_costo_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_ptv_centro_costo_onfocus(this, iSeqRow) });
  $('#id_sc_field_bandera' + iSeqRow).bind('change', function() { sc_form_ptv_bandera_onchange(this, iSeqRow) });
  $('#id_sc_field_tipo_venta' + iSeqRow).bind('change', function() { sc_form_ptv_tipo_venta_onchange(this, iSeqRow) });
  $('#id_sc_field_resolucion_dian' + iSeqRow).bind('blur', function() { sc_form_ptv_resolucion_dian_onblur(this, iSeqRow) })
                                             .bind('change', function() { sc_form_ptv_resolucion_dian_onchange(this, iSeqRow) })
                                             .bind('focus', function() { sc_form_ptv_resolucion_dian_onfocus(this, iSeqRow) });
  $('#id_sc_field_tipo_venta_ptv' + iSeqRow).bind('change', function() { sc_form_ptv_tipo_venta_ptv_onchange(this, iSeqRow) });
  $('#id_sc_field_t_sobrante' + iSeqRow).bind('blur', function() { sc_form_ptv_t_sobrante_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_form_ptv_t_sobrante_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_ptv_t_sobrante_onfocus(this, iSeqRow) });
  $('#id_sc_field_cc_sobrante' + iSeqRow).bind('blur', function() { sc_form_ptv_cc_sobrante_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_form_ptv_cc_sobrante_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_ptv_cc_sobrante_onfocus(this, iSeqRow) });
  $('#id_sc_field_cc_faltante' + iSeqRow).bind('blur', function() { sc_form_ptv_cc_faltante_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_form_ptv_cc_faltante_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_ptv_cc_faltante_onfocus(this, iSeqRow) });
  $('#id_sc_field_faltante' + iSeqRow).bind('blur', function() { sc_form_ptv_faltante_onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_form_ptv_faltante_onchange(this, iSeqRow) })
                                      .bind('click', function() { sc_form_ptv_faltante_onclick(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_ptv_faltante_onfocus(this, iSeqRow) });
  $('#id_sc_field_sobrante' + iSeqRow).bind('blur', function() { sc_form_ptv_sobrante_onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_form_ptv_sobrante_onchange(this, iSeqRow) })
                                      .bind('click', function() { sc_form_ptv_sobrante_onclick(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_ptv_sobrante_onfocus(this, iSeqRow) });
  $('#id_sc_field_t_faltante' + iSeqRow).bind('blur', function() { sc_form_ptv_t_faltante_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_form_ptv_t_faltante_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_ptv_t_faltante_onfocus(this, iSeqRow) });
  $('#id_sc_field_cola' + iSeqRow).bind('blur', function() { sc_form_ptv_cola_onblur(this, iSeqRow) })
                                  .bind('change', function() { sc_form_ptv_cola_onchange(this, iSeqRow) })
                                  .bind('focus', function() { sc_form_ptv_cola_onfocus(this, iSeqRow) });
  $('#id_sc_field_funciones2' + iSeqRow).bind('blur', function() { sc_form_ptv_funciones2_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_form_ptv_funciones2_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_ptv_funciones2_onfocus(this, iSeqRow) });
  $('#id_sc_field_busqueda2' + iSeqRow).bind('blur', function() { sc_form_ptv_busqueda2_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_form_ptv_busqueda2_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_ptv_busqueda2_onfocus(this, iSeqRow) });
  $('#id_sc_field_tipo_cuenta2' + iSeqRow).bind('blur', function() { sc_form_ptv_tipo_cuenta2_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_form_ptv_tipo_cuenta2_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_ptv_tipo_cuenta2_onfocus(this, iSeqRow) });
  $('#id_sc_field_resolucion_dian2' + iSeqRow).bind('blur', function() { sc_form_ptv_resolucion_dian2_onblur(this, iSeqRow) })
                                              .bind('change', function() { sc_form_ptv_resolucion_dian2_onchange(this, iSeqRow) })
                                              .bind('focus', function() { sc_form_ptv_resolucion_dian2_onfocus(this, iSeqRow) });
  $('#id_sc_field_serialact' + iSeqRow).bind('blur', function() { sc_form_ptv_serialact_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_form_ptv_serialact_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_ptv_serialact_onfocus(this, iSeqRow) });
  $('#id_sc_field_tipo_imp2' + iSeqRow).bind('blur', function() { sc_form_ptv_tipo_imp2_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_form_ptv_tipo_imp2_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_ptv_tipo_imp2_onfocus(this, iSeqRow) });
  $('#id_sc_field_cliente' + iSeqRow).bind('blur', function() { sc_form_ptv_cliente_onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_form_ptv_cliente_onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_ptv_cliente_onfocus(this, iSeqRow) });
  $('#id_sc_field_cuenta_reserva' + iSeqRow).bind('blur', function() { sc_form_ptv_cuenta_reserva_onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_form_ptv_cuenta_reserva_onchange(this, iSeqRow) })
                                            .bind('focus', function() { sc_form_ptv_cuenta_reserva_onfocus(this, iSeqRow) });
  $('#id_sc_field_anular_factu_ante' + iSeqRow).bind('blur', function() { sc_form_ptv_anular_factu_ante_onblur(this, iSeqRow) })
                                               .bind('change', function() { sc_form_ptv_anular_factu_ante_onchange(this, iSeqRow) })
                                               .bind('focus', function() { sc_form_ptv_anular_factu_ante_onfocus(this, iSeqRow) });
  $('#id_sc_field_caja_principal' + iSeqRow).bind('blur', function() { sc_form_ptv_caja_principal_onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_form_ptv_caja_principal_onchange(this, iSeqRow) })
                                            .bind('focus', function() { sc_form_ptv_caja_principal_onfocus(this, iSeqRow) });
  $('#id_sc_field_lista_1' + iSeqRow).bind('blur', function() { sc_form_ptv_lista_1_onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_form_ptv_lista_1_onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_ptv_lista_1_onfocus(this, iSeqRow) });
  $('#id_sc_field_lista_2' + iSeqRow).bind('blur', function() { sc_form_ptv_lista_2_onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_form_ptv_lista_2_onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_ptv_lista_2_onfocus(this, iSeqRow) });
  $('#id_sc_field_cta_contable' + iSeqRow).bind('blur', function() { sc_form_ptv_cta_contable_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_form_ptv_cta_contable_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_ptv_cta_contable_onfocus(this, iSeqRow) });
  $('#id_sc_field_id_caja_ptv' + iSeqRow).bind('blur', function() { sc_form_ptv_id_caja_ptv_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_form_ptv_id_caja_ptv_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_ptv_id_caja_ptv_onfocus(this, iSeqRow) });
  $('.sc-ui-radio-cola' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-checkbox-anular_factu_ante' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-checkbox-funciones' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-checkbox-busqueda' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-radio-tipo_imp' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-checkbox-funciones2' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-checkbox-busqueda2' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-radio-tipo_imp2' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-radio-faltante' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-radio-sobrante' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
} // scJQEventsAdd

function sc_form_ptv_id_ptv_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_ptv_sigla_onblur(oThis, iSeqRow) {
  do_ajax_form_ptv_validate_sigla();
  scCssBlur(oThis);
}

function sc_form_ptv_sigla_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_ptv_sigla_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_ptv_estado_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_ptv_cajero_onblur(oThis, iSeqRow) {
  do_ajax_form_ptv_validate_cajero();
  scCssBlur(oThis);
}

function sc_form_ptv_cajero_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_ptv_cajero_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_ptv_busqueda_onblur(oThis, iSeqRow) {
  do_ajax_form_ptv_validate_busqueda();
  scCssBlur(oThis);
}

function sc_form_ptv_busqueda_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_ptv_busqueda_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_ptv_funciones_onblur(oThis, iSeqRow) {
  do_ajax_form_ptv_validate_funciones();
  scCssBlur(oThis);
}

function sc_form_ptv_funciones_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_ptv_funciones_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_ptv_tipo_imp_onblur(oThis, iSeqRow) {
  do_ajax_form_ptv_validate_tipo_imp();
  scCssBlur(oThis);
}

function sc_form_ptv_tipo_imp_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_ptv_tipo_imp_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_ptv_tipo_cuenta_onblur(oThis, iSeqRow) {
  do_ajax_form_ptv_validate_tipo_cuenta();
  scCssBlur(oThis);
}

function sc_form_ptv_tipo_cuenta_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_ptv_tipo_cuenta_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_ptv_centro_costo_onblur(oThis, iSeqRow) {
  do_ajax_form_ptv_validate_centro_costo();
  scCssBlur(oThis);
}

function sc_form_ptv_centro_costo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_form_ptv_refresh_centro_costo();
}

function sc_form_ptv_centro_costo_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_ptv_bandera_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_ptv_tipo_venta_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_ptv_resolucion_dian_onblur(oThis, iSeqRow) {
  do_ajax_form_ptv_validate_resolucion_dian();
  scCssBlur(oThis);
}

function sc_form_ptv_resolucion_dian_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_ptv_resolucion_dian_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_ptv_tipo_venta_ptv_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_ptv_t_sobrante_onblur(oThis, iSeqRow) {
  do_ajax_form_ptv_validate_t_sobrante();
  scCssBlur(oThis);
}

function sc_form_ptv_t_sobrante_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_ptv_t_sobrante_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_form_ptv_cc_sobrante_onblur(oThis, iSeqRow) {
  do_ajax_form_ptv_validate_cc_sobrante();
  scCssBlur(oThis);
}

function sc_form_ptv_cc_sobrante_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_ptv_cc_sobrante_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_form_ptv_cc_faltante_onblur(oThis, iSeqRow) {
  do_ajax_form_ptv_validate_cc_faltante();
  scCssBlur(oThis);
}

function sc_form_ptv_cc_faltante_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_ptv_cc_faltante_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_form_ptv_faltante_onblur(oThis, iSeqRow) {
  do_ajax_form_ptv_validate_faltante();
  scCssBlur(oThis);
}

function sc_form_ptv_faltante_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_ptv_faltante_onclick(oThis, iSeqRow) {
  do_ajax_form_ptv_event_faltante_onclick();
}

function sc_form_ptv_faltante_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_ptv_sobrante_onblur(oThis, iSeqRow) {
  do_ajax_form_ptv_validate_sobrante();
  scCssBlur(oThis);
}

function sc_form_ptv_sobrante_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_ptv_sobrante_onclick(oThis, iSeqRow) {
  do_ajax_form_ptv_event_sobrante_onclick();
}

function sc_form_ptv_sobrante_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_ptv_t_faltante_onblur(oThis, iSeqRow) {
  do_ajax_form_ptv_validate_t_faltante();
  scCssBlur(oThis);
}

function sc_form_ptv_t_faltante_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_ptv_t_faltante_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_form_ptv_cola_onblur(oThis, iSeqRow) {
  do_ajax_form_ptv_validate_cola();
  scCssBlur(oThis);
}

function sc_form_ptv_cola_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_ptv_cola_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_ptv_funciones2_onblur(oThis, iSeqRow) {
  do_ajax_form_ptv_validate_funciones2();
  scCssBlur(oThis);
}

function sc_form_ptv_funciones2_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_ptv_funciones2_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_ptv_busqueda2_onblur(oThis, iSeqRow) {
  do_ajax_form_ptv_validate_busqueda2();
  scCssBlur(oThis);
}

function sc_form_ptv_busqueda2_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_ptv_busqueda2_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_ptv_tipo_cuenta2_onblur(oThis, iSeqRow) {
  do_ajax_form_ptv_validate_tipo_cuenta2();
  scCssBlur(oThis);
}

function sc_form_ptv_tipo_cuenta2_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_ptv_tipo_cuenta2_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_ptv_resolucion_dian2_onblur(oThis, iSeqRow) {
  do_ajax_form_ptv_validate_resolucion_dian2();
  scCssBlur(oThis);
}

function sc_form_ptv_resolucion_dian2_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_ptv_resolucion_dian2_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_ptv_serialact_onblur(oThis, iSeqRow) {
  do_ajax_form_ptv_validate_serialact();
  scCssBlur(oThis);
}

function sc_form_ptv_serialact_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_ptv_serialact_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_ptv_tipo_imp2_onblur(oThis, iSeqRow) {
  do_ajax_form_ptv_validate_tipo_imp2();
  scCssBlur(oThis);
}

function sc_form_ptv_tipo_imp2_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_ptv_tipo_imp2_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_ptv_cliente_onblur(oThis, iSeqRow) {
  do_ajax_form_ptv_validate_cliente();
  scCssBlur(oThis);
}

function sc_form_ptv_cliente_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_ptv_cliente_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_form_ptv_cuenta_reserva_onblur(oThis, iSeqRow) {
  do_ajax_form_ptv_validate_cuenta_reserva();
  scCssBlur(oThis);
}

function sc_form_ptv_cuenta_reserva_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_ptv_cuenta_reserva_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_ptv_anular_factu_ante_onblur(oThis, iSeqRow) {
  do_ajax_form_ptv_validate_anular_factu_ante();
  scCssBlur(oThis);
}

function sc_form_ptv_anular_factu_ante_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_ptv_anular_factu_ante_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_ptv_caja_principal_onblur(oThis, iSeqRow) {
  do_ajax_form_ptv_validate_caja_principal();
  scCssBlur(oThis);
}

function sc_form_ptv_caja_principal_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_ptv_caja_principal_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_ptv_lista_1_onblur(oThis, iSeqRow) {
  do_ajax_form_ptv_validate_lista_1();
  scCssBlur(oThis);
}

function sc_form_ptv_lista_1_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_ptv_lista_1_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_ptv_lista_2_onblur(oThis, iSeqRow) {
  do_ajax_form_ptv_validate_lista_2();
  scCssBlur(oThis);
}

function sc_form_ptv_lista_2_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_ptv_lista_2_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_ptv_cta_contable_onblur(oThis, iSeqRow) {
  do_ajax_form_ptv_validate_cta_contable();
  scCssBlur(oThis);
}

function sc_form_ptv_cta_contable_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_ptv_cta_contable_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_form_ptv_id_caja_ptv_onblur(oThis, iSeqRow) {
  do_ajax_form_ptv_validate_id_caja_ptv();
  scCssBlur(oThis);
}

function sc_form_ptv_id_caja_ptv_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_ptv_id_caja_ptv_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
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
	displayChange_field("sigla", "", status);
	displayChange_field("cajero", "", status);
	displayChange_field("centro_costo", "", status);
	displayChange_field("cola", "", status);
	displayChange_field("serialact", "", status);
	displayChange_field("anular_factu_ante", "", status);
	displayChange_field("cta_contable", "", status);
	displayChange_field("caja_principal", "", status);
	displayChange_field("id_caja_ptv", "", status);
}

function displayChange_block_1(status) {
	displayChange_field("tipo_cuenta", "", status);
	displayChange_field("resolucion_dian", "", status);
}

function displayChange_block_2(status) {
	displayChange_field("tipo_cuenta2", "", status);
	displayChange_field("resolucion_dian2", "", status);
}

function displayChange_block_3(status) {
	displayChange_field("funciones", "", status);
	displayChange_field("busqueda", "", status);
	displayChange_field("tipo_imp", "", status);
	displayChange_field("cliente", "", status);
	displayChange_field("lista_1", "", status);
}

function displayChange_block_4(status) {
	displayChange_field("funciones2", "", status);
	displayChange_field("busqueda2", "", status);
	displayChange_field("tipo_imp2", "", status);
	displayChange_field("cuenta_reserva", "", status);
	displayChange_field("lista_2", "", status);
}

function displayChange_block_5(status) {
	displayChange_field("t_faltante", "", status);
	displayChange_field("cc_faltante", "", status);
	displayChange_field("faltante", "", status);
	displayChange_field("t_sobrante", "", status);
	displayChange_field("cc_sobrante", "", status);
	displayChange_field("sobrante", "", status);
}

function displayChange_row(row, status) {
	displayChange_field_sigla(row, status);
	displayChange_field_cajero(row, status);
	displayChange_field_centro_costo(row, status);
	displayChange_field_cola(row, status);
	displayChange_field_serialact(row, status);
	displayChange_field_anular_factu_ante(row, status);
	displayChange_field_cta_contable(row, status);
	displayChange_field_caja_principal(row, status);
	displayChange_field_id_caja_ptv(row, status);
	displayChange_field_tipo_cuenta(row, status);
	displayChange_field_resolucion_dian(row, status);
	displayChange_field_tipo_cuenta2(row, status);
	displayChange_field_resolucion_dian2(row, status);
	displayChange_field_funciones(row, status);
	displayChange_field_busqueda(row, status);
	displayChange_field_tipo_imp(row, status);
	displayChange_field_cliente(row, status);
	displayChange_field_lista_1(row, status);
	displayChange_field_funciones2(row, status);
	displayChange_field_busqueda2(row, status);
	displayChange_field_tipo_imp2(row, status);
	displayChange_field_cuenta_reserva(row, status);
	displayChange_field_lista_2(row, status);
	displayChange_field_t_faltante(row, status);
	displayChange_field_cc_faltante(row, status);
	displayChange_field_faltante(row, status);
	displayChange_field_t_sobrante(row, status);
	displayChange_field_cc_sobrante(row, status);
	displayChange_field_sobrante(row, status);
}

function displayChange_field(field, row, status) {
	if ("sigla" == field) {
		displayChange_field_sigla(row, status);
	}
	if ("cajero" == field) {
		displayChange_field_cajero(row, status);
	}
	if ("centro_costo" == field) {
		displayChange_field_centro_costo(row, status);
	}
	if ("cola" == field) {
		displayChange_field_cola(row, status);
	}
	if ("serialact" == field) {
		displayChange_field_serialact(row, status);
	}
	if ("anular_factu_ante" == field) {
		displayChange_field_anular_factu_ante(row, status);
	}
	if ("cta_contable" == field) {
		displayChange_field_cta_contable(row, status);
	}
	if ("caja_principal" == field) {
		displayChange_field_caja_principal(row, status);
	}
	if ("id_caja_ptv" == field) {
		displayChange_field_id_caja_ptv(row, status);
	}
	if ("tipo_cuenta" == field) {
		displayChange_field_tipo_cuenta(row, status);
	}
	if ("resolucion_dian" == field) {
		displayChange_field_resolucion_dian(row, status);
	}
	if ("tipo_cuenta2" == field) {
		displayChange_field_tipo_cuenta2(row, status);
	}
	if ("resolucion_dian2" == field) {
		displayChange_field_resolucion_dian2(row, status);
	}
	if ("funciones" == field) {
		displayChange_field_funciones(row, status);
	}
	if ("busqueda" == field) {
		displayChange_field_busqueda(row, status);
	}
	if ("tipo_imp" == field) {
		displayChange_field_tipo_imp(row, status);
	}
	if ("cliente" == field) {
		displayChange_field_cliente(row, status);
	}
	if ("lista_1" == field) {
		displayChange_field_lista_1(row, status);
	}
	if ("funciones2" == field) {
		displayChange_field_funciones2(row, status);
	}
	if ("busqueda2" == field) {
		displayChange_field_busqueda2(row, status);
	}
	if ("tipo_imp2" == field) {
		displayChange_field_tipo_imp2(row, status);
	}
	if ("cuenta_reserva" == field) {
		displayChange_field_cuenta_reserva(row, status);
	}
	if ("lista_2" == field) {
		displayChange_field_lista_2(row, status);
	}
	if ("t_faltante" == field) {
		displayChange_field_t_faltante(row, status);
	}
	if ("cc_faltante" == field) {
		displayChange_field_cc_faltante(row, status);
	}
	if ("faltante" == field) {
		displayChange_field_faltante(row, status);
	}
	if ("t_sobrante" == field) {
		displayChange_field_t_sobrante(row, status);
	}
	if ("cc_sobrante" == field) {
		displayChange_field_cc_sobrante(row, status);
	}
	if ("sobrante" == field) {
		displayChange_field_sobrante(row, status);
	}
}

function displayChange_field_sigla(row, status) {
}

function displayChange_field_cajero(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_cajero__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_cajero" + row).select2("destroy");
		}
		scJQSelect2Add(row, "cajero");
	}
}

function displayChange_field_centro_costo(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_centro_costo__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_centro_costo" + row).select2("destroy");
		}
		scJQSelect2Add(row, "centro_costo");
	}
}

function displayChange_field_cola(row, status) {
}

function displayChange_field_serialact(row, status) {
}

function displayChange_field_anular_factu_ante(row, status) {
}

function displayChange_field_cta_contable(row, status) {
}

function displayChange_field_caja_principal(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_caja_principal__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_caja_principal" + row).select2("destroy");
		}
		scJQSelect2Add(row, "caja_principal");
	}
}

function displayChange_field_id_caja_ptv(row, status) {
}

function displayChange_field_tipo_cuenta(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_tipo_cuenta__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_tipo_cuenta" + row).select2("destroy");
		}
		scJQSelect2Add(row, "tipo_cuenta");
	}
}

function displayChange_field_resolucion_dian(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_resolucion_dian__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_resolucion_dian" + row).select2("destroy");
		}
		scJQSelect2Add(row, "resolucion_dian");
	}
}

function displayChange_field_tipo_cuenta2(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_tipo_cuenta2__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_tipo_cuenta2" + row).select2("destroy");
		}
		scJQSelect2Add(row, "tipo_cuenta2");
	}
}

function displayChange_field_resolucion_dian2(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_resolucion_dian2__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_resolucion_dian2" + row).select2("destroy");
		}
		scJQSelect2Add(row, "resolucion_dian2");
	}
}

function displayChange_field_funciones(row, status) {
}

function displayChange_field_busqueda(row, status) {
}

function displayChange_field_tipo_imp(row, status) {
}

function displayChange_field_cliente(row, status) {
}

function displayChange_field_lista_1(row, status) {
}

function displayChange_field_funciones2(row, status) {
}

function displayChange_field_busqueda2(row, status) {
}

function displayChange_field_tipo_imp2(row, status) {
}

function displayChange_field_cuenta_reserva(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_cuenta_reserva__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_cuenta_reserva" + row).select2("destroy");
		}
		scJQSelect2Add(row, "cuenta_reserva");
	}
}

function displayChange_field_lista_2(row, status) {
}

function displayChange_field_t_faltante(row, status) {
}

function displayChange_field_cc_faltante(row, status) {
}

function displayChange_field_faltante(row, status) {
}

function displayChange_field_t_sobrante(row, status) {
}

function displayChange_field_cc_sobrante(row, status) {
}

function displayChange_field_sobrante(row, status) {
}

function scRecreateSelect2() {
	displayChange_field_cajero("all", "on");
	displayChange_field_centro_costo("all", "on");
	displayChange_field_caja_principal("all", "on");
	displayChange_field_tipo_cuenta("all", "on");
	displayChange_field_resolucion_dian("all", "on");
	displayChange_field_tipo_cuenta2("all", "on");
	displayChange_field_resolucion_dian2("all", "on");
	displayChange_field_cuenta_reserva("all", "on");
}
function scResetPagesDisplay() {
	$(".sc-form-page").show();
}

function scHidePage(pageNo) {
	$("#id_form_ptv_form" + pageNo).hide();
}

function scCheckNoPageSelected() {
	if (!$(".sc-form-page").filter(".scTabActive").filter(":visible").length) {
		var inactiveTabs = $(".sc-form-page").filter(".scTabInactive").filter(":visible");
		if (inactiveTabs.length) {
			var tabNo = $(inactiveTabs[0]).attr("id").substr(16);
		}
	}
}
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
                         $(t).html("<a href=\"javascript:nm_mostra_doc('0', '"+rs2+"', 'form_ptv')\">"+$('#id_read_on_'+field+iSeqRow).text()+"</a>");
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
  if (null == specificField || "cajero" == specificField) {
    scJQSelect2Add_cajero(seqRow);
  }
  if (null == specificField || "centro_costo" == specificField) {
    scJQSelect2Add_centro_costo(seqRow);
  }
  if (null == specificField || "caja_principal" == specificField) {
    scJQSelect2Add_caja_principal(seqRow);
  }
  if (null == specificField || "tipo_cuenta" == specificField) {
    scJQSelect2Add_tipo_cuenta(seqRow);
  }
  if (null == specificField || "resolucion_dian" == specificField) {
    scJQSelect2Add_resolucion_dian(seqRow);
  }
  if (null == specificField || "tipo_cuenta2" == specificField) {
    scJQSelect2Add_tipo_cuenta2(seqRow);
  }
  if (null == specificField || "resolucion_dian2" == specificField) {
    scJQSelect2Add_resolucion_dian2(seqRow);
  }
  if (null == specificField || "cuenta_reserva" == specificField) {
    scJQSelect2Add_cuenta_reserva(seqRow);
  }
  if (null == specificField || "estado" == specificField) {
    scJQSelect2Add_estado(seqRow);
  }
  if (null == specificField || "bandera" == specificField) {
    scJQSelect2Add_bandera(seqRow);
  }
} // scJQSelect2Add

function scJQSelect2Add_cajero(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_cajero_obj" : "#id_sc_field_cajero" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_cajero_obj',
      dropdownCssClass: 'css_cajero_obj',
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

function scJQSelect2Add_centro_costo(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_centro_costo_obj" : "#id_sc_field_centro_costo" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_centro_costo_obj',
      dropdownCssClass: 'css_centro_costo_obj',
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

function scJQSelect2Add_caja_principal(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_caja_principal_obj" : "#id_sc_field_caja_principal" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_caja_principal_obj',
      dropdownCssClass: 'css_caja_principal_obj',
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

function scJQSelect2Add_tipo_cuenta(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_tipo_cuenta_obj" : "#id_sc_field_tipo_cuenta" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_tipo_cuenta_obj',
      dropdownCssClass: 'css_tipo_cuenta_obj',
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

function scJQSelect2Add_resolucion_dian(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_resolucion_dian_obj" : "#id_sc_field_resolucion_dian" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_resolucion_dian_obj',
      dropdownCssClass: 'css_resolucion_dian_obj',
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

function scJQSelect2Add_tipo_cuenta2(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_tipo_cuenta2_obj" : "#id_sc_field_tipo_cuenta2" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_tipo_cuenta2_obj',
      dropdownCssClass: 'css_tipo_cuenta2_obj',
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

function scJQSelect2Add_resolucion_dian2(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_resolucion_dian2_obj" : "#id_sc_field_resolucion_dian2" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_resolucion_dian2_obj',
      dropdownCssClass: 'css_resolucion_dian2_obj',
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

function scJQSelect2Add_cuenta_reserva(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_cuenta_reserva_obj" : "#id_sc_field_cuenta_reserva" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_cuenta_reserva_obj',
      dropdownCssClass: 'css_cuenta_reserva_obj',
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

function scJQSelect2Add_estado(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_estado_obj" : "#id_sc_field_estado" + seqRow;
  $(elemSelector).select2(
    {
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

function scJQSelect2Add_bandera(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_bandera_obj" : "#id_sc_field_bandera" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_bandera_obj',
      dropdownCssClass: 'css_bandera_obj',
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
  scJQUploadAdd(iLine);
  scJQSelect2Add(iLine);
  setTimeout(function () { if ('function' == typeof displayChange_field_cajero) { displayChange_field_cajero(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_centro_costo) { displayChange_field_centro_costo(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_caja_principal) { displayChange_field_caja_principal(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_tipo_cuenta) { displayChange_field_tipo_cuenta(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_resolucion_dian) { displayChange_field_resolucion_dian(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_tipo_cuenta2) { displayChange_field_tipo_cuenta2(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_resolucion_dian2) { displayChange_field_resolucion_dian2(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_cuenta_reserva) { displayChange_field_cuenta_reserva(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_estado) { displayChange_field_estado(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_bandera) { displayChange_field_bandera(iLine, "on"); } }, 150);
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

