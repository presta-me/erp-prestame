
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
      case 'fecha_asignacion':
      case 'numero_contrato':
      case 'tipo_contrato':
      case 'contratante':
      case 'sede':
      case 'gestor_contrato':
      case 'valor_facturado':
      case 'titulo':
      case 'activar':
      case 'objeto':
      case 'fecha_inicio':
      case 'fecha_final':
      case 'presupuesto_asignado':
      case 'vlr_pago_periodico':
      case 'periodicidad_pago':
      case 'item_pago_periodico':
      case 'observa':
      case 'tiempo_entrega_mat':
      case 'val_iva':
      case 'admin':
      case 'imprevistos':
      case 'utilidad':
      case 'retegarantias':
      case 'tiempo_meses':
      case 'personal_solicitudes':
      case 'crea_ods':
      case 'crea_req':
      case 'aprobadores_rq':
      case 'autoriza_rq':
      case 'personal_compras':
        sc_exib_ocult_pag('form_gestion_contratos_mob_form0');
        break;
      case 'poli':
        sc_exib_ocult_pag('form_gestion_contratos_mob_form1');
        break;
      case 'servici':
        sc_exib_ocult_pag('form_gestion_contratos_mob_form2');
        break;
      case 'otro_si':
        sc_exib_ocult_pag('form_gestion_contratos_mob_form3');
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
  scEventControl_data["fecha_asignacion" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["numero_contrato" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["tipo_contrato" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["contratante" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["sede" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["gestor_contrato" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["valor_facturado" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["titulo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["activar" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["objeto" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["fecha_inicio" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["fecha_final" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["presupuesto_asignado" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["vlr_pago_periodico" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["periodicidad_pago" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["item_pago_periodico" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["observa" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["tiempo_entrega_mat" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["val_iva" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["admin" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["imprevistos" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["utilidad" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["retegarantias" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["tiempo_meses" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["personal_solicitudes" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["crea_ods" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["crea_req" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["aprobadores_rq" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["autoriza_rq" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["personal_compras" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["poli" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["servici" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["otro_si" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["fecha_asignacion" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["fecha_asignacion" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["numero_contrato" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["numero_contrato" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["tipo_contrato" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tipo_contrato" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["contratante" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["contratante" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["sede" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["sede" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["gestor_contrato" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["gestor_contrato" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["valor_facturado" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["valor_facturado" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["titulo" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["titulo" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["activar" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["activar" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["objeto" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["objeto" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["fecha_inicio" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["fecha_inicio" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["fecha_final" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["fecha_final" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["presupuesto_asignado" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["presupuesto_asignado" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["vlr_pago_periodico" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["vlr_pago_periodico" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["periodicidad_pago" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["periodicidad_pago" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["item_pago_periodico" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["item_pago_periodico" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["observa" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["observa" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["tiempo_entrega_mat" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tiempo_entrega_mat" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["val_iva" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["val_iva" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["admin" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["admin" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["imprevistos" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["imprevistos" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["utilidad" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["utilidad" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["retegarantias" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["retegarantias" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["tiempo_meses" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tiempo_meses" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["personal_solicitudes" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["personal_solicitudes" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["crea_ods" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["crea_ods" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["crea_req" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["crea_req" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["aprobadores_rq" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["aprobadores_rq" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["autoriza_rq" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["autoriza_rq" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["personal_compras" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["personal_compras" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["poli" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["poli" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["servici" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["servici" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["otro_si" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["otro_si" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["contratante" + iSeqRow]["autocomp"]) {
    return true;
  }
  if (scEventControl_data["item_pago_periodico" + iSeqRow]["autocomp"]) {
    return true;
  }
  return false;
} // scEventControl_active

function scEventControl_onFocus(oField, iSeq) {
  var fieldId, fieldName;
  fieldId = $(oField).attr("id");
  fieldName = fieldId.substr(12);
  scEventControl_data[fieldName]["blur"] = true;
  if ("tipo_contrato" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("sede" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("gestor_contrato" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("periodicidad_pago" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("personal_solicitudes" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("crea_ods" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("crea_req" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("aprobadores_rq" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("autoriza_rq" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("personal_compras" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("interventor" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("estado" + iSeq == fieldName) {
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
  $('#id_sc_field_numero_contrato' + iSeqRow).bind('blur', function() { sc_form_gestion_contratos_numero_contrato_onblur(this, iSeqRow) })
                                             .bind('focus', function() { sc_form_gestion_contratos_numero_contrato_onfocus(this, iSeqRow) });
  $('#id_sc_field_fecha_asignacion' + iSeqRow).bind('blur', function() { sc_form_gestion_contratos_fecha_asignacion_onblur(this, iSeqRow) })
                                              .bind('focus', function() { sc_form_gestion_contratos_fecha_asignacion_onfocus(this, iSeqRow) });
  $('#id_sc_field_fecha_inicio' + iSeqRow).bind('blur', function() { sc_form_gestion_contratos_fecha_inicio_onblur(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_gestion_contratos_fecha_inicio_onfocus(this, iSeqRow) });
  $('#id_sc_field_fecha_final' + iSeqRow).bind('blur', function() { sc_form_gestion_contratos_fecha_final_onblur(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_gestion_contratos_fecha_final_onfocus(this, iSeqRow) });
  $('#id_sc_field_presupuesto_asignado' + iSeqRow).bind('blur', function() { sc_form_gestion_contratos_presupuesto_asignado_onblur(this, iSeqRow) })
                                                  .bind('focus', function() { sc_form_gestion_contratos_presupuesto_asignado_onfocus(this, iSeqRow) });
  $('#id_sc_field_contratante' + iSeqRow).bind('blur', function() { sc_form_gestion_contratos_contratante_onblur(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_gestion_contratos_contratante_onfocus(this, iSeqRow) });
  $('#id_sc_field_gestor_contrato' + iSeqRow).bind('blur', function() { sc_form_gestion_contratos_gestor_contrato_onblur(this, iSeqRow) })
                                             .bind('focus', function() { sc_form_gestion_contratos_gestor_contrato_onfocus(this, iSeqRow) });
  $('#id_sc_field_tiempo_meses' + iSeqRow).bind('blur', function() { sc_form_gestion_contratos_tiempo_meses_onblur(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_gestion_contratos_tiempo_meses_onfocus(this, iSeqRow) });
  $('#id_sc_field_objeto' + iSeqRow).bind('blur', function() { sc_form_gestion_contratos_objeto_onblur(this, iSeqRow) })
                                    .bind('focus', function() { sc_form_gestion_contratos_objeto_onfocus(this, iSeqRow) });
  $('#id_sc_field_admin' + iSeqRow).bind('blur', function() { sc_form_gestion_contratos_admin_onblur(this, iSeqRow) })
                                   .bind('focus', function() { sc_form_gestion_contratos_admin_onfocus(this, iSeqRow) });
  $('#id_sc_field_imprevistos' + iSeqRow).bind('blur', function() { sc_form_gestion_contratos_imprevistos_onblur(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_gestion_contratos_imprevistos_onfocus(this, iSeqRow) });
  $('#id_sc_field_observa' + iSeqRow).bind('blur', function() { sc_form_gestion_contratos_observa_onblur(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_gestion_contratos_observa_onfocus(this, iSeqRow) });
  $('#id_sc_field_titulo' + iSeqRow).bind('blur', function() { sc_form_gestion_contratos_titulo_onblur(this, iSeqRow) })
                                    .bind('focus', function() { sc_form_gestion_contratos_titulo_onfocus(this, iSeqRow) });
  $('#id_sc_field_retegarantias' + iSeqRow).bind('blur', function() { sc_form_gestion_contratos_retegarantias_onblur(this, iSeqRow) })
                                           .bind('focus', function() { sc_form_gestion_contratos_retegarantias_onfocus(this, iSeqRow) });
  $('#id_sc_field_tipo_contrato' + iSeqRow).bind('blur', function() { sc_form_gestion_contratos_tipo_contrato_onblur(this, iSeqRow) })
                                           .bind('focus', function() { sc_form_gestion_contratos_tipo_contrato_onfocus(this, iSeqRow) });
  $('#id_sc_field_utilidad' + iSeqRow).bind('blur', function() { sc_form_gestion_contratos_utilidad_onblur(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_gestion_contratos_utilidad_onfocus(this, iSeqRow) });
  $('#id_sc_field_val_iva' + iSeqRow).bind('blur', function() { sc_form_gestion_contratos_val_iva_onblur(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_gestion_contratos_val_iva_onfocus(this, iSeqRow) });
  $('#id_sc_field_periodicidad_pago' + iSeqRow).bind('blur', function() { sc_form_gestion_contratos_periodicidad_pago_onblur(this, iSeqRow) })
                                               .bind('focus', function() { sc_form_gestion_contratos_periodicidad_pago_onfocus(this, iSeqRow) });
  $('#id_sc_field_vlr_pago_periodico' + iSeqRow).bind('blur', function() { sc_form_gestion_contratos_vlr_pago_periodico_onblur(this, iSeqRow) })
                                                .bind('focus', function() { sc_form_gestion_contratos_vlr_pago_periodico_onfocus(this, iSeqRow) });
  $('#id_sc_field_sede' + iSeqRow).bind('blur', function() { sc_form_gestion_contratos_sede_onblur(this, iSeqRow) })
                                  .bind('focus', function() { sc_form_gestion_contratos_sede_onfocus(this, iSeqRow) });
  $('#id_sc_field_tiempo_entrega_mat' + iSeqRow).bind('blur', function() { sc_form_gestion_contratos_tiempo_entrega_mat_onblur(this, iSeqRow) })
                                                .bind('focus', function() { sc_form_gestion_contratos_tiempo_entrega_mat_onfocus(this, iSeqRow) });
  $('#id_sc_field_valor_facturado' + iSeqRow).bind('blur', function() { sc_form_gestion_contratos_valor_facturado_onblur(this, iSeqRow) })
                                             .bind('focus', function() { sc_form_gestion_contratos_valor_facturado_onfocus(this, iSeqRow) });
  $('#id_sc_field_crea_req' + iSeqRow).bind('blur', function() { sc_form_gestion_contratos_crea_req_onblur(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_gestion_contratos_crea_req_onfocus(this, iSeqRow) });
  $('#id_sc_field_crea_ods' + iSeqRow).bind('blur', function() { sc_form_gestion_contratos_crea_ods_onblur(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_gestion_contratos_crea_ods_onfocus(this, iSeqRow) });
  $('#id_sc_field_personal_compras' + iSeqRow).bind('blur', function() { sc_form_gestion_contratos_personal_compras_onblur(this, iSeqRow) })
                                              .bind('focus', function() { sc_form_gestion_contratos_personal_compras_onfocus(this, iSeqRow) });
  $('#id_sc_field_autoriza_rq' + iSeqRow).bind('blur', function() { sc_form_gestion_contratos_autoriza_rq_onblur(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_gestion_contratos_autoriza_rq_onfocus(this, iSeqRow) });
  $('#id_sc_field_aprobadores_rq' + iSeqRow).bind('blur', function() { sc_form_gestion_contratos_aprobadores_rq_onblur(this, iSeqRow) })
                                            .bind('focus', function() { sc_form_gestion_contratos_aprobadores_rq_onfocus(this, iSeqRow) });
  $('#id_sc_field_activar' + iSeqRow).bind('blur', function() { sc_form_gestion_contratos_activar_onblur(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_gestion_contratos_activar_onfocus(this, iSeqRow) });
  $('#id_sc_field_personal_solicitudes' + iSeqRow).bind('blur', function() { sc_form_gestion_contratos_personal_solicitudes_onblur(this, iSeqRow) })
                                                  .bind('focus', function() { sc_form_gestion_contratos_personal_solicitudes_onfocus(this, iSeqRow) });
  $('#id_sc_field_item_pago_periodico' + iSeqRow).bind('blur', function() { sc_form_gestion_contratos_item_pago_periodico_onblur(this, iSeqRow) })
                                                 .bind('focus', function() { sc_form_gestion_contratos_item_pago_periodico_onfocus(this, iSeqRow) });
  $('#id_sc_field_otro_si' + iSeqRow).bind('blur', function() { sc_form_gestion_contratos_otro_si_onblur(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_gestion_contratos_otro_si_onfocus(this, iSeqRow) });
  $('#id_sc_field_poli' + iSeqRow).bind('blur', function() { sc_form_gestion_contratos_poli_onblur(this, iSeqRow) })
                                  .bind('focus', function() { sc_form_gestion_contratos_poli_onfocus(this, iSeqRow) });
  $('#id_sc_field_servici' + iSeqRow).bind('blur', function() { sc_form_gestion_contratos_servici_onblur(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_gestion_contratos_servici_onfocus(this, iSeqRow) });
  $('.sc-ui-checkbox-activar' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-checkbox-aiu' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-checkbox-renovacion' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
} // scJQEventsAdd

function sc_form_gestion_contratos_numero_contrato_onblur(oThis, iSeqRow) {
  do_ajax_form_gestion_contratos_mob_validate_numero_contrato();
  scCssBlur(oThis);
}

function sc_form_gestion_contratos_numero_contrato_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_gestion_contratos_fecha_asignacion_onblur(oThis, iSeqRow) {
  do_ajax_form_gestion_contratos_mob_validate_fecha_asignacion();
  scCssBlur(oThis);
}

function sc_form_gestion_contratos_fecha_asignacion_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_gestion_contratos_fecha_inicio_onblur(oThis, iSeqRow) {
  do_ajax_form_gestion_contratos_mob_validate_fecha_inicio();
  scCssBlur(oThis);
}

function sc_form_gestion_contratos_fecha_inicio_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_gestion_contratos_fecha_final_onblur(oThis, iSeqRow) {
  do_ajax_form_gestion_contratos_mob_validate_fecha_final();
  scCssBlur(oThis);
}

function sc_form_gestion_contratos_fecha_final_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_gestion_contratos_presupuesto_asignado_onblur(oThis, iSeqRow) {
  do_ajax_form_gestion_contratos_mob_validate_presupuesto_asignado();
  scCssBlur(oThis);
}

function sc_form_gestion_contratos_presupuesto_asignado_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_gestion_contratos_contratante_onblur(oThis, iSeqRow) {
  do_ajax_form_gestion_contratos_mob_validate_contratante();
  scCssBlur(oThis);
}

function sc_form_gestion_contratos_contratante_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_form_gestion_contratos_gestor_contrato_onblur(oThis, iSeqRow) {
  do_ajax_form_gestion_contratos_mob_validate_gestor_contrato();
  scCssBlur(oThis);
}

function sc_form_gestion_contratos_gestor_contrato_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_gestion_contratos_tiempo_meses_onblur(oThis, iSeqRow) {
  do_ajax_form_gestion_contratos_mob_validate_tiempo_meses();
  scCssBlur(oThis);
}

function sc_form_gestion_contratos_tiempo_meses_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_gestion_contratos_objeto_onblur(oThis, iSeqRow) {
  do_ajax_form_gestion_contratos_mob_validate_objeto();
  scCssBlur(oThis);
}

function sc_form_gestion_contratos_objeto_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_gestion_contratos_admin_onblur(oThis, iSeqRow) {
  do_ajax_form_gestion_contratos_mob_validate_admin();
  scCssBlur(oThis);
}

function sc_form_gestion_contratos_admin_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_gestion_contratos_imprevistos_onblur(oThis, iSeqRow) {
  do_ajax_form_gestion_contratos_mob_validate_imprevistos();
  scCssBlur(oThis);
}

function sc_form_gestion_contratos_imprevistos_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_gestion_contratos_observa_onblur(oThis, iSeqRow) {
  do_ajax_form_gestion_contratos_mob_validate_observa();
  scCssBlur(oThis);
}

function sc_form_gestion_contratos_observa_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_gestion_contratos_titulo_onblur(oThis, iSeqRow) {
  do_ajax_form_gestion_contratos_mob_validate_titulo();
  scCssBlur(oThis);
}

function sc_form_gestion_contratos_titulo_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_gestion_contratos_retegarantias_onblur(oThis, iSeqRow) {
  do_ajax_form_gestion_contratos_mob_validate_retegarantias();
  scCssBlur(oThis);
}

function sc_form_gestion_contratos_retegarantias_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_gestion_contratos_tipo_contrato_onblur(oThis, iSeqRow) {
  do_ajax_form_gestion_contratos_mob_validate_tipo_contrato();
  scCssBlur(oThis);
}

function sc_form_gestion_contratos_tipo_contrato_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_gestion_contratos_utilidad_onblur(oThis, iSeqRow) {
  do_ajax_form_gestion_contratos_mob_validate_utilidad();
  scCssBlur(oThis);
}

function sc_form_gestion_contratos_utilidad_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_gestion_contratos_val_iva_onblur(oThis, iSeqRow) {
  do_ajax_form_gestion_contratos_mob_validate_val_iva();
  scCssBlur(oThis);
}

function sc_form_gestion_contratos_val_iva_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_gestion_contratos_periodicidad_pago_onblur(oThis, iSeqRow) {
  do_ajax_form_gestion_contratos_mob_validate_periodicidad_pago();
  scCssBlur(oThis);
}

function sc_form_gestion_contratos_periodicidad_pago_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_gestion_contratos_vlr_pago_periodico_onblur(oThis, iSeqRow) {
  do_ajax_form_gestion_contratos_mob_validate_vlr_pago_periodico();
  scCssBlur(oThis);
}

function sc_form_gestion_contratos_vlr_pago_periodico_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_gestion_contratos_sede_onblur(oThis, iSeqRow) {
  do_ajax_form_gestion_contratos_mob_validate_sede();
  scCssBlur(oThis);
}

function sc_form_gestion_contratos_sede_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_gestion_contratos_tiempo_entrega_mat_onblur(oThis, iSeqRow) {
  do_ajax_form_gestion_contratos_mob_validate_tiempo_entrega_mat();
  scCssBlur(oThis);
}

function sc_form_gestion_contratos_tiempo_entrega_mat_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_gestion_contratos_valor_facturado_onblur(oThis, iSeqRow) {
  do_ajax_form_gestion_contratos_mob_validate_valor_facturado();
  scCssBlur(oThis);
}

function sc_form_gestion_contratos_valor_facturado_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_gestion_contratos_crea_req_onblur(oThis, iSeqRow) {
  do_ajax_form_gestion_contratos_mob_validate_crea_req();
  scCssBlur(oThis);
}

function sc_form_gestion_contratos_crea_req_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_gestion_contratos_crea_ods_onblur(oThis, iSeqRow) {
  do_ajax_form_gestion_contratos_mob_validate_crea_ods();
  scCssBlur(oThis);
}

function sc_form_gestion_contratos_crea_ods_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_gestion_contratos_personal_compras_onblur(oThis, iSeqRow) {
  do_ajax_form_gestion_contratos_mob_validate_personal_compras();
  scCssBlur(oThis);
}

function sc_form_gestion_contratos_personal_compras_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_gestion_contratos_autoriza_rq_onblur(oThis, iSeqRow) {
  do_ajax_form_gestion_contratos_mob_validate_autoriza_rq();
  scCssBlur(oThis);
}

function sc_form_gestion_contratos_autoriza_rq_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_gestion_contratos_aprobadores_rq_onblur(oThis, iSeqRow) {
  do_ajax_form_gestion_contratos_mob_validate_aprobadores_rq();
  scCssBlur(oThis);
}

function sc_form_gestion_contratos_aprobadores_rq_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_gestion_contratos_activar_onblur(oThis, iSeqRow) {
  do_ajax_form_gestion_contratos_mob_validate_activar();
  scCssBlur(oThis);
}

function sc_form_gestion_contratos_activar_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_gestion_contratos_personal_solicitudes_onblur(oThis, iSeqRow) {
  do_ajax_form_gestion_contratos_mob_validate_personal_solicitudes();
  scCssBlur(oThis);
}

function sc_form_gestion_contratos_personal_solicitudes_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_gestion_contratos_item_pago_periodico_onblur(oThis, iSeqRow) {
  do_ajax_form_gestion_contratos_mob_validate_item_pago_periodico();
  scCssBlur(oThis);
}

function sc_form_gestion_contratos_item_pago_periodico_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_form_gestion_contratos_otro_si_onblur(oThis, iSeqRow) {
  do_ajax_form_gestion_contratos_mob_validate_otro_si();
  scCssBlur(oThis);
}

function sc_form_gestion_contratos_otro_si_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_gestion_contratos_poli_onblur(oThis, iSeqRow) {
  do_ajax_form_gestion_contratos_mob_validate_poli();
  scCssBlur(oThis);
}

function sc_form_gestion_contratos_poli_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_gestion_contratos_servici_onblur(oThis, iSeqRow) {
  do_ajax_form_gestion_contratos_mob_validate_servici();
  scCssBlur(oThis);
}

function sc_form_gestion_contratos_servici_onfocus(oThis, iSeqRow) {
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
	displayChange_block("2", status);
	displayChange_block("3", status);
	displayChange_block("4", status);
	displayChange_block("5", status);
	displayChange_block("6", status);
	displayChange_block("7", status);
	displayChange_block("8", status);
}

function displayChange_page_1(status) {
	displayChange_block("9", status);
}

function displayChange_page_2(status) {
	displayChange_block("10", status);
}

function displayChange_page_3(status) {
	displayChange_block("11", status);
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
}

function displayChange_block_0(status) {
	displayChange_field("fecha_asignacion", "", status);
	displayChange_field("numero_contrato", "", status);
	displayChange_field("tipo_contrato", "", status);
	displayChange_field("contratante", "", status);
	displayChange_field("sede", "", status);
	displayChange_field("gestor_contrato", "", status);
	displayChange_field("valor_facturado", "", status);
	displayChange_field("titulo", "", status);
	displayChange_field("activar", "", status);
}

function displayChange_block_1(status) {
	displayChange_field("objeto", "", status);
	displayChange_field("fecha_inicio", "", status);
	displayChange_field("fecha_final", "", status);
	displayChange_field("presupuesto_asignado", "", status);
	displayChange_field("vlr_pago_periodico", "", status);
	displayChange_field("periodicidad_pago", "", status);
	displayChange_field("item_pago_periodico", "", status);
	displayChange_field("observa", "", status);
	displayChange_field("tiempo_entrega_mat", "", status);
}

function displayChange_block_2(status) {
	displayChange_field("val_iva", "", status);
	displayChange_field("admin", "", status);
	displayChange_field("imprevistos", "", status);
	displayChange_field("utilidad", "", status);
	displayChange_field("retegarantias", "", status);
	displayChange_field("tiempo_meses", "", status);
}

function displayChange_block_3(status) {
	displayChange_field("personal_solicitudes", "", status);
}

function displayChange_block_4(status) {
	displayChange_field("crea_ods", "", status);
}

function displayChange_block_5(status) {
	displayChange_field("crea_req", "", status);
}

function displayChange_block_6(status) {
	displayChange_field("aprobadores_rq", "", status);
}

function displayChange_block_7(status) {
	displayChange_field("autoriza_rq", "", status);
}

function displayChange_block_8(status) {
	displayChange_field("personal_compras", "", status);
}

function displayChange_block_9(status) {
	displayChange_field("poli", "", status);
}

function displayChange_block_10(status) {
	displayChange_field("servici", "", status);
}

function displayChange_block_11(status) {
	displayChange_field("otro_si", "", status);
}

function displayChange_row(row, status) {
	displayChange_field_fecha_asignacion(row, status);
	displayChange_field_numero_contrato(row, status);
	displayChange_field_tipo_contrato(row, status);
	displayChange_field_contratante(row, status);
	displayChange_field_sede(row, status);
	displayChange_field_gestor_contrato(row, status);
	displayChange_field_valor_facturado(row, status);
	displayChange_field_titulo(row, status);
	displayChange_field_activar(row, status);
	displayChange_field_objeto(row, status);
	displayChange_field_fecha_inicio(row, status);
	displayChange_field_fecha_final(row, status);
	displayChange_field_presupuesto_asignado(row, status);
	displayChange_field_vlr_pago_periodico(row, status);
	displayChange_field_periodicidad_pago(row, status);
	displayChange_field_item_pago_periodico(row, status);
	displayChange_field_observa(row, status);
	displayChange_field_tiempo_entrega_mat(row, status);
	displayChange_field_val_iva(row, status);
	displayChange_field_admin(row, status);
	displayChange_field_imprevistos(row, status);
	displayChange_field_utilidad(row, status);
	displayChange_field_retegarantias(row, status);
	displayChange_field_tiempo_meses(row, status);
	displayChange_field_personal_solicitudes(row, status);
	displayChange_field_crea_ods(row, status);
	displayChange_field_crea_req(row, status);
	displayChange_field_aprobadores_rq(row, status);
	displayChange_field_autoriza_rq(row, status);
	displayChange_field_personal_compras(row, status);
	displayChange_field_poli(row, status);
	displayChange_field_servici(row, status);
	displayChange_field_otro_si(row, status);
}

function displayChange_field(field, row, status) {
	if ("fecha_asignacion" == field) {
		displayChange_field_fecha_asignacion(row, status);
	}
	if ("numero_contrato" == field) {
		displayChange_field_numero_contrato(row, status);
	}
	if ("tipo_contrato" == field) {
		displayChange_field_tipo_contrato(row, status);
	}
	if ("contratante" == field) {
		displayChange_field_contratante(row, status);
	}
	if ("sede" == field) {
		displayChange_field_sede(row, status);
	}
	if ("gestor_contrato" == field) {
		displayChange_field_gestor_contrato(row, status);
	}
	if ("valor_facturado" == field) {
		displayChange_field_valor_facturado(row, status);
	}
	if ("titulo" == field) {
		displayChange_field_titulo(row, status);
	}
	if ("activar" == field) {
		displayChange_field_activar(row, status);
	}
	if ("objeto" == field) {
		displayChange_field_objeto(row, status);
	}
	if ("fecha_inicio" == field) {
		displayChange_field_fecha_inicio(row, status);
	}
	if ("fecha_final" == field) {
		displayChange_field_fecha_final(row, status);
	}
	if ("presupuesto_asignado" == field) {
		displayChange_field_presupuesto_asignado(row, status);
	}
	if ("vlr_pago_periodico" == field) {
		displayChange_field_vlr_pago_periodico(row, status);
	}
	if ("periodicidad_pago" == field) {
		displayChange_field_periodicidad_pago(row, status);
	}
	if ("item_pago_periodico" == field) {
		displayChange_field_item_pago_periodico(row, status);
	}
	if ("observa" == field) {
		displayChange_field_observa(row, status);
	}
	if ("tiempo_entrega_mat" == field) {
		displayChange_field_tiempo_entrega_mat(row, status);
	}
	if ("val_iva" == field) {
		displayChange_field_val_iva(row, status);
	}
	if ("admin" == field) {
		displayChange_field_admin(row, status);
	}
	if ("imprevistos" == field) {
		displayChange_field_imprevistos(row, status);
	}
	if ("utilidad" == field) {
		displayChange_field_utilidad(row, status);
	}
	if ("retegarantias" == field) {
		displayChange_field_retegarantias(row, status);
	}
	if ("tiempo_meses" == field) {
		displayChange_field_tiempo_meses(row, status);
	}
	if ("personal_solicitudes" == field) {
		displayChange_field_personal_solicitudes(row, status);
	}
	if ("crea_ods" == field) {
		displayChange_field_crea_ods(row, status);
	}
	if ("crea_req" == field) {
		displayChange_field_crea_req(row, status);
	}
	if ("aprobadores_rq" == field) {
		displayChange_field_aprobadores_rq(row, status);
	}
	if ("autoriza_rq" == field) {
		displayChange_field_autoriza_rq(row, status);
	}
	if ("personal_compras" == field) {
		displayChange_field_personal_compras(row, status);
	}
	if ("poli" == field) {
		displayChange_field_poli(row, status);
	}
	if ("servici" == field) {
		displayChange_field_servici(row, status);
	}
	if ("otro_si" == field) {
		displayChange_field_otro_si(row, status);
	}
}

function displayChange_field_fecha_asignacion(row, status) {
}

function displayChange_field_numero_contrato(row, status) {
}

function displayChange_field_tipo_contrato(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_tipo_contrato__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_tipo_contrato" + row).select2("destroy");
		}
		scJQSelect2Add(row, "tipo_contrato");
	}
}

function displayChange_field_contratante(row, status) {
}

function displayChange_field_sede(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_sede__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_sede" + row).select2("destroy");
		}
		scJQSelect2Add(row, "sede");
	}
}

function displayChange_field_gestor_contrato(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_gestor_contrato__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_gestor_contrato" + row).select2("destroy");
		}
		scJQSelect2Add(row, "gestor_contrato");
	}
}

function displayChange_field_valor_facturado(row, status) {
}

function displayChange_field_titulo(row, status) {
}

function displayChange_field_activar(row, status) {
}

function displayChange_field_objeto(row, status) {
}

function displayChange_field_fecha_inicio(row, status) {
}

function displayChange_field_fecha_final(row, status) {
}

function displayChange_field_presupuesto_asignado(row, status) {
}

function displayChange_field_vlr_pago_periodico(row, status) {
}

function displayChange_field_periodicidad_pago(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_periodicidad_pago__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_periodicidad_pago" + row).select2("destroy");
		}
		scJQSelect2Add(row, "periodicidad_pago");
	}
}

function displayChange_field_item_pago_periodico(row, status) {
}

function displayChange_field_observa(row, status) {
}

function displayChange_field_tiempo_entrega_mat(row, status) {
}

function displayChange_field_val_iva(row, status) {
}

function displayChange_field_admin(row, status) {
}

function displayChange_field_imprevistos(row, status) {
}

function displayChange_field_utilidad(row, status) {
}

function displayChange_field_retegarantias(row, status) {
}

function displayChange_field_tiempo_meses(row, status) {
}

function displayChange_field_personal_solicitudes(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_personal_solicitudes__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_personal_solicitudes" + row).select2("destroy");
		}
		scJQSelect2Add(row, "personal_solicitudes");
	}
}

function displayChange_field_crea_ods(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_crea_ods__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_crea_ods" + row).select2("destroy");
		}
		scJQSelect2Add(row, "crea_ods");
	}
}

function displayChange_field_crea_req(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_crea_req__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_crea_req" + row).select2("destroy");
		}
		scJQSelect2Add(row, "crea_req");
	}
}

function displayChange_field_aprobadores_rq(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_aprobadores_rq__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_aprobadores_rq" + row).select2("destroy");
		}
		scJQSelect2Add(row, "aprobadores_rq");
	}
}

function displayChange_field_autoriza_rq(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_autoriza_rq__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_autoriza_rq" + row).select2("destroy");
		}
		scJQSelect2Add(row, "autoriza_rq");
	}
}

function displayChange_field_personal_compras(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_personal_compras__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_personal_compras" + row).select2("destroy");
		}
		scJQSelect2Add(row, "personal_compras");
	}
}

function displayChange_field_poli(row, status) {
	if ("on" == status && typeof $("#nmsc_iframe_liga_form_gestion_polizas_mob")[0].contentWindow.scRecreateSelect2 === "function") {
		$("#nmsc_iframe_liga_form_gestion_polizas_mob")[0].contentWindow.scRecreateSelect2();
	}
}

function displayChange_field_servici(row, status) {
	if ("on" == status && typeof $("#nmsc_iframe_liga_form_servic_produc_contrato_mob")[0].contentWindow.scRecreateSelect2 === "function") {
		$("#nmsc_iframe_liga_form_servic_produc_contrato_mob")[0].contentWindow.scRecreateSelect2();
	}
}

function displayChange_field_otro_si(row, status) {
	if ("on" == status && typeof $("#nmsc_iframe_liga_form_gestion_otro_si_mob")[0].contentWindow.scRecreateSelect2 === "function") {
		$("#nmsc_iframe_liga_form_gestion_otro_si_mob")[0].contentWindow.scRecreateSelect2();
	}
}

function scRecreateSelect2() {
	displayChange_field_tipo_contrato("all", "on");
	displayChange_field_sede("all", "on");
	displayChange_field_gestor_contrato("all", "on");
	displayChange_field_periodicidad_pago("all", "on");
	displayChange_field_personal_solicitudes("all", "on");
	displayChange_field_crea_ods("all", "on");
	displayChange_field_crea_req("all", "on");
	displayChange_field_aprobadores_rq("all", "on");
	displayChange_field_autoriza_rq("all", "on");
	displayChange_field_personal_compras("all", "on");
}
function scResetPagesDisplay() {
	$(".sc-form-page").show();
}

function scHidePage(pageNo) {
	$("#id_form_gestion_contratos_mob_form" + pageNo).hide();
}

function scCheckNoPageSelected() {
	if (!$(".sc-form-page").filter(".scTabActive").filter(":visible").length) {
		var inactiveTabs = $(".sc-form-page").filter(".scTabInactive").filter(":visible");
		if (inactiveTabs.length) {
			var tabNo = $(inactiveTabs[0]).attr("id").substr(34);
		}
	}
}
var sc_jq_calendar_value = {};

function scJQCalendarAdd(iSeqRow) {
  $("#id_sc_field_fecha_asignacion" + iSeqRow).datepicker({
    beforeShow: function(input, inst) {
      var $oField = $(this),
          aParts  = $oField.val().split(" "),
          sTime   = "";
      sc_jq_calendar_value["#id_sc_field_fecha_asignacion" + iSeqRow] = $oField.val();
    },
    onClose: function(dateText, inst) {
      do_ajax_form_gestion_contratos_mob_validate_fecha_asignacion(iSeqRow);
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
    dateFormat: "<?php echo $this->jqueryCalendarDtFormat("" . str_replace(array('/', 'aaaa', $_SESSION['scriptcase']['reg_conf']['date_sep']), array('', 'yyyy', ''), $this->field_config['fecha_asignacion']['date_format']) . "", "" . $_SESSION['scriptcase']['reg_conf']['date_sep'] . ""); ?>",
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
  $("#id_sc_field_fecha_inicio" + iSeqRow).datepicker({
    beforeShow: function(input, inst) {
      var $oField = $(this),
          aParts  = $oField.val().split(" "),
          sTime   = "";
      sc_jq_calendar_value["#id_sc_field_fecha_inicio" + iSeqRow] = $oField.val();
    },
    onClose: function(dateText, inst) {
      setTimeout(function() { do_ajax_form_gestion_contratos_mob_validate_fecha_inicio(iSeqRow); }, 200);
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
    dateFormat: "<?php echo $this->jqueryCalendarDtFormat("" . str_replace(array('/', 'aaaa', $_SESSION['scriptcase']['reg_conf']['date_sep']), array('', 'yyyy', ''), $this->field_config['fecha_inicio']['date_format']) . "", "" . $_SESSION['scriptcase']['reg_conf']['date_sep'] . ""); ?>",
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
  $("#id_sc_field_fecha_final" + iSeqRow).datepicker({
    beforeShow: function(input, inst) {
      var $oField = $(this),
          aParts  = $oField.val().split(" "),
          sTime   = "";
      sc_jq_calendar_value["#id_sc_field_fecha_final" + iSeqRow] = $oField.val();
    },
    onClose: function(dateText, inst) {
      do_ajax_form_gestion_contratos_mob_validate_fecha_final(iSeqRow);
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
    dateFormat: "<?php echo $this->jqueryCalendarDtFormat("" . str_replace(array('/', 'aaaa', $_SESSION['scriptcase']['reg_conf']['date_sep']), array('', 'yyyy', ''), $this->field_config['fecha_final']['date_format']) . "", "" . $_SESSION['scriptcase']['reg_conf']['date_sep'] . ""); ?>",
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
  $("#id_sc_field_documento" + iSeqRow).fileupload({
    datatype: "json",
    url: "form_gestion_contratos_mob_ul_save.php",
    dropZone: $("#hidden_field_data_documento" + iSeqRow),
    formData: function() {
      return [
        {name: 'param_field', value: 'documento'},
        {name: 'param_seq', value: '<?php echo $this->Ini->sc_page; ?>'},
        {name: 'upload_file_row', value: iSeqRow}
      ];
    },
    progress: function(e, data) {
      var loader, progress;
      if (data.lengthComputable && window.FormData !== undefined) {
        loader = $("#id_img_loader_documento" + iSeqRow);
        loaderContent = $("#id_img_loader_documento" + iSeqRow + " .scProgressBarLoading");
        loaderContent.html("&nbsp;");
        progress = parseInt(data.loaded / data.total * 100, 10);
        loader.show().find("div").css("width", progress + "%");
      }
      else {
        loader = $("#id_ajax_loader_documento" + iSeqRow);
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
        $("#id_img_loader_documento" + iSeqRow).hide();
      }
      else
      {
        $("#id_ajax_loader_documento" + iSeqRow).hide();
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
      $("#id_sc_field_documento" + iSeqRow).val("");
      $("#id_sc_field_documento_ul_name" + iSeqRow).val(fileData[0].sc_ul_name);
      $("#id_sc_field_documento_ul_type" + iSeqRow).val(fileData[0].type);
      $("#id_ajax_doc_documento" + iSeqRow).html(fileData[0].name);
      $("#id_ajax_doc_documento" + iSeqRow).css("display", "");
      checkDisplay = ("" == fileData[0].sc_random_prot.substr(12)) ? "none" : "";
      $("#chk_ajax_img_documento" + iSeqRow).css("display", checkDisplay);
      $("#id_ajax_link_documento" + iSeqRow).html(fileData[0].sc_random_prot.substr(12));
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
                         $(t).html("<a href=\"javascript:nm_mostra_doc('0', '"+rs2+"', 'form_gestion_contratos_mob')\">"+$('#id_read_on_'+field+iSeqRow).text()+"</a>");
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
  if (null == specificField || "tipo_contrato" == specificField) {
    scJQSelect2Add_tipo_contrato(seqRow);
  }
  if (null == specificField || "sede" == specificField) {
    scJQSelect2Add_sede(seqRow);
  }
  if (null == specificField || "gestor_contrato" == specificField) {
    scJQSelect2Add_gestor_contrato(seqRow);
  }
  if (null == specificField || "periodicidad_pago" == specificField) {
    scJQSelect2Add_periodicidad_pago(seqRow);
  }
  if (null == specificField || "personal_solicitudes" == specificField) {
    scJQSelect2Add_personal_solicitudes(seqRow);
  }
  if (null == specificField || "crea_ods" == specificField) {
    scJQSelect2Add_crea_ods(seqRow);
  }
  if (null == specificField || "crea_req" == specificField) {
    scJQSelect2Add_crea_req(seqRow);
  }
  if (null == specificField || "aprobadores_rq" == specificField) {
    scJQSelect2Add_aprobadores_rq(seqRow);
  }
  if (null == specificField || "autoriza_rq" == specificField) {
    scJQSelect2Add_autoriza_rq(seqRow);
  }
  if (null == specificField || "personal_compras" == specificField) {
    scJQSelect2Add_personal_compras(seqRow);
  }
  if (null == specificField || "interventor" == specificField) {
    scJQSelect2Add_interventor(seqRow);
  }
  if (null == specificField || "estado" == specificField) {
    scJQSelect2Add_estado(seqRow);
  }
} // scJQSelect2Add

function scJQSelect2Add_tipo_contrato(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_tipo_contrato_obj" : "#id_sc_field_tipo_contrato" + seqRow;
  $(elemSelector).select2(
    {
      minimumResultsForSearch: Infinity,
      containerCssClass: 'css_tipo_contrato_obj',
      dropdownCssClass: 'css_tipo_contrato_obj',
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

function scJQSelect2Add_sede(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_sede_obj" : "#id_sc_field_sede" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_sede_obj',
      dropdownCssClass: 'css_sede_obj',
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

function scJQSelect2Add_gestor_contrato(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_gestor_contrato_obj" : "#id_sc_field_gestor_contrato" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_gestor_contrato_obj',
      dropdownCssClass: 'css_gestor_contrato_obj',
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

function scJQSelect2Add_periodicidad_pago(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_periodicidad_pago_obj" : "#id_sc_field_periodicidad_pago" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_periodicidad_pago_obj',
      dropdownCssClass: 'css_periodicidad_pago_obj',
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

function scJQSelect2Add_personal_solicitudes(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_personal_solicitudes_obj" : "#id_sc_field_personal_solicitudes" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_personal_solicitudes_obj',
      dropdownCssClass: 'css_personal_solicitudes_obj',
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

function scJQSelect2Add_crea_ods(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_crea_ods_obj" : "#id_sc_field_crea_ods" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_crea_ods_obj',
      dropdownCssClass: 'css_crea_ods_obj',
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

function scJQSelect2Add_crea_req(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_crea_req_obj" : "#id_sc_field_crea_req" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_crea_req_obj',
      dropdownCssClass: 'css_crea_req_obj',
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

function scJQSelect2Add_aprobadores_rq(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_aprobadores_rq_obj" : "#id_sc_field_aprobadores_rq" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_aprobadores_rq_obj',
      dropdownCssClass: 'css_aprobadores_rq_obj',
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

function scJQSelect2Add_autoriza_rq(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_autoriza_rq_obj" : "#id_sc_field_autoriza_rq" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_autoriza_rq_obj',
      dropdownCssClass: 'css_autoriza_rq_obj',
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

function scJQSelect2Add_personal_compras(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_personal_compras_obj" : "#id_sc_field_personal_compras" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_personal_compras_obj',
      dropdownCssClass: 'css_personal_compras_obj',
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

function scJQSelect2Add_interventor(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_interventor_obj" : "#id_sc_field_interventor" + seqRow;
  $(elemSelector).select2(
    {
      minimumResultsForSearch: Infinity,
      containerCssClass: 'css_interventor_obj',
      dropdownCssClass: 'css_interventor_obj',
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


function scJQElementsAdd(iLine) {
  scJQEventsAdd(iLine);
  scEventControl_init(iLine);
  scJQCalendarAdd(iLine);
  scJQUploadAdd(iLine);
  scJQSelect2Add(iLine);
  setTimeout(function () { if ('function' == typeof displayChange_field_tipo_contrato) { displayChange_field_tipo_contrato(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_sede) { displayChange_field_sede(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_gestor_contrato) { displayChange_field_gestor_contrato(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_periodicidad_pago) { displayChange_field_periodicidad_pago(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_personal_solicitudes) { displayChange_field_personal_solicitudes(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_crea_ods) { displayChange_field_crea_ods(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_crea_req) { displayChange_field_crea_req(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_aprobadores_rq) { displayChange_field_aprobadores_rq(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_autoriza_rq) { displayChange_field_autoriza_rq(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_personal_compras) { displayChange_field_personal_compras(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_interventor) { displayChange_field_interventor(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_estado) { displayChange_field_estado(iLine, "on"); } }, 150);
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

