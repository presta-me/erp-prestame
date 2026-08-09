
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
  scEventControl_data["fecha_ingreso" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["tipo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["act_inac" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["tipo_identi" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["identificacion" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["digito_verifica" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["primer_nom" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["segundo_nom" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["primer_apell" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["segundo_apell" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["grupo_sanguineo_gs" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["celular" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["telefono" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["mail" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["regimen" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["obligaciones" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["tributos" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["lista_precios" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["fecha_ingreso" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["fecha_ingreso" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["tipo" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tipo" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["act_inac" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["act_inac" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["tipo_identi" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tipo_identi" + iSeqRow]["change"]) {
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
  if (scEventControl_data["primer_nom" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["primer_nom" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["segundo_nom" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["segundo_nom" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["primer_apell" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["primer_apell" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["segundo_apell" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["segundo_apell" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["grupo_sanguineo_gs" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["grupo_sanguineo_gs" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["celular" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["celular" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["telefono" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["telefono" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["mail" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["mail" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["regimen" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["regimen" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["obligaciones" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["obligaciones" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["tributos" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tributos" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["lista_precios" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["lista_precios" + iSeqRow]["change"]) {
    return true;
  }
  return false;
} // scEventControl_active

function scEventControl_onFocus(oField, iSeq) {
  var fieldId, fieldName;
  fieldId = $(oField).attr("id");
  fieldName = fieldId.substr(12);
  scEventControl_data[fieldName]["blur"] = true;
  if ("tipo" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("tipo_identi" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("grupo_sanguineo_gs" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("regimen" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("departamento" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("municipio" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("actividad_eco" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("tipocuenta" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("zona" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("sexo" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("estado_civil" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("iva_aiu" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("reteiva_aiu" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("pais" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("tipo_usuario_gs" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("nivel_estudio_gs" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("eps_gs" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("fondo_pensiones_gs" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("arl_gs" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("pais_nacimiento_gs" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("dep_nacimiento_gs" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("mun_nacimiento_gs" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("bar_ver" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("bar_ver" + iSeq == fieldName) {
    scEventControl_data[fieldName]["change"]   = true;
    scEventControl_data[fieldName]["original"] = $(oField).val();
    scEventControl_data[fieldName]["calculated"] = $(oField).val();
    return;
  }
  if ("identificacion" + iSeq == fieldName) {
    scEventControl_data[fieldName]["change"]   = true;
    scEventControl_data[fieldName]["original"] = $(oField).val();
    scEventControl_data[fieldName]["calculated"] = $(oField).val();
    return;
  }
  if ("municipio" + iSeq == fieldName) {
    scEventControl_data[fieldName]["change"]   = true;
    scEventControl_data[fieldName]["original"] = $(oField).val();
    scEventControl_data[fieldName]["calculated"] = $(oField).val();
    return;
  }
  if ("tipo_identi" + iSeq == fieldName) {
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
  $('#id_sc_field_id_cliente' + iSeqRow).bind('change', function() { sc_gs_form_pacientes_corto_id_cliente_onchange(this, iSeqRow) });
  $('#id_sc_field_tipo' + iSeqRow).bind('blur', function() { sc_gs_form_pacientes_corto_tipo_onblur(this, iSeqRow) })
                                  .bind('change', function() { sc_gs_form_pacientes_corto_tipo_onchange(this, iSeqRow) })
                                  .bind('focus', function() { sc_gs_form_pacientes_corto_tipo_onfocus(this, iSeqRow) });
  $('#id_sc_field_tipo_identi' + iSeqRow).bind('blur', function() { sc_gs_form_pacientes_corto_tipo_identi_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_gs_form_pacientes_corto_tipo_identi_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_gs_form_pacientes_corto_tipo_identi_onfocus(this, iSeqRow) });
  $('#id_sc_field_identificacion' + iSeqRow).bind('blur', function() { sc_gs_form_pacientes_corto_identificacion_onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_gs_form_pacientes_corto_identificacion_onchange(this, iSeqRow) })
                                            .bind('focus', function() { sc_gs_form_pacientes_corto_identificacion_onfocus(this, iSeqRow) });
  $('#id_sc_field_primer_nom' + iSeqRow).bind('blur', function() { sc_gs_form_pacientes_corto_primer_nom_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_gs_form_pacientes_corto_primer_nom_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_gs_form_pacientes_corto_primer_nom_onfocus(this, iSeqRow) });
  $('#id_sc_field_segundo_nom' + iSeqRow).bind('blur', function() { sc_gs_form_pacientes_corto_segundo_nom_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_gs_form_pacientes_corto_segundo_nom_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_gs_form_pacientes_corto_segundo_nom_onfocus(this, iSeqRow) });
  $('#id_sc_field_primer_apell' + iSeqRow).bind('blur', function() { sc_gs_form_pacientes_corto_primer_apell_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_gs_form_pacientes_corto_primer_apell_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_gs_form_pacientes_corto_primer_apell_onfocus(this, iSeqRow) });
  $('#id_sc_field_segundo_apell' + iSeqRow).bind('blur', function() { sc_gs_form_pacientes_corto_segundo_apell_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_gs_form_pacientes_corto_segundo_apell_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_gs_form_pacientes_corto_segundo_apell_onfocus(this, iSeqRow) });
  $('#id_sc_field_razon_social' + iSeqRow).bind('change', function() { sc_gs_form_pacientes_corto_razon_social_onchange(this, iSeqRow) });
  $('#id_sc_field_nombre_comer' + iSeqRow).bind('change', function() { sc_gs_form_pacientes_corto_nombre_comer_onchange(this, iSeqRow) });
  $('#id_sc_field_direccion' + iSeqRow).bind('change', function() { sc_gs_form_pacientes_corto_direccion_onchange(this, iSeqRow) });
  $('#id_sc_field_departamento' + iSeqRow).bind('change', function() { sc_gs_form_pacientes_corto_departamento_onchange(this, iSeqRow) });
  $('#id_sc_field_municipio' + iSeqRow).bind('change', function() { sc_gs_form_pacientes_corto_municipio_onchange(this, iSeqRow) });
  $('#id_sc_field_telefono' + iSeqRow).bind('blur', function() { sc_gs_form_pacientes_corto_telefono_onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_gs_form_pacientes_corto_telefono_onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_gs_form_pacientes_corto_telefono_onfocus(this, iSeqRow) });
  $('#id_sc_field_mail' + iSeqRow).bind('blur', function() { sc_gs_form_pacientes_corto_mail_onblur(this, iSeqRow) })
                                  .bind('change', function() { sc_gs_form_pacientes_corto_mail_onchange(this, iSeqRow) })
                                  .bind('focus', function() { sc_gs_form_pacientes_corto_mail_onfocus(this, iSeqRow) });
  $('#id_sc_field_actividad_eco' + iSeqRow).bind('change', function() { sc_gs_form_pacientes_corto_actividad_eco_onchange(this, iSeqRow) });
  $('#id_sc_field_act_inac' + iSeqRow).bind('blur', function() { sc_gs_form_pacientes_corto_act_inac_onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_gs_form_pacientes_corto_act_inac_onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_gs_form_pacientes_corto_act_inac_onfocus(this, iSeqRow) });
  $('#id_sc_field_regimen' + iSeqRow).bind('blur', function() { sc_gs_form_pacientes_corto_regimen_onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_gs_form_pacientes_corto_regimen_onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_gs_form_pacientes_corto_regimen_onfocus(this, iSeqRow) });
  $('#id_sc_field_impuestos' + iSeqRow).bind('change', function() { sc_gs_form_pacientes_corto_impuestos_onchange(this, iSeqRow) });
  $('#id_sc_field_dscto_pago' + iSeqRow).bind('change', function() { sc_gs_form_pacientes_corto_dscto_pago_onchange(this, iSeqRow) });
  $('#id_sc_field_cupo' + iSeqRow).bind('change', function() { sc_gs_form_pacientes_corto_cupo_onchange(this, iSeqRow) });
  $('#id_sc_field_plazo' + iSeqRow).bind('change', function() { sc_gs_form_pacientes_corto_plazo_onchange(this, iSeqRow) });
  $('#id_sc_field_cod_fidelizar' + iSeqRow).bind('change', function() { sc_gs_form_pacientes_corto_cod_fidelizar_onchange(this, iSeqRow) });
  $('#id_sc_field_digito_verifica' + iSeqRow).bind('blur', function() { sc_gs_form_pacientes_corto_digito_verifica_onblur(this, iSeqRow) })
                                             .bind('change', function() { sc_gs_form_pacientes_corto_digito_verifica_onchange(this, iSeqRow) })
                                             .bind('focus', function() { sc_gs_form_pacientes_corto_digito_verifica_onfocus(this, iSeqRow) });
  $('#id_sc_field_asesor' + iSeqRow).bind('change', function() { sc_gs_form_pacientes_corto_asesor_onchange(this, iSeqRow) });
  $('#id_sc_field_celular' + iSeqRow).bind('blur', function() { sc_gs_form_pacientes_corto_celular_onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_gs_form_pacientes_corto_celular_onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_gs_form_pacientes_corto_celular_onfocus(this, iSeqRow) });
  $('#id_sc_field_referido_por' + iSeqRow).bind('change', function() { sc_gs_form_pacientes_corto_referido_por_onchange(this, iSeqRow) });
  $('#id_sc_field_celular_referido' + iSeqRow).bind('change', function() { sc_gs_form_pacientes_corto_celular_referido_onchange(this, iSeqRow) });
  $('#id_sc_field_exp_licencia' + iSeqRow).bind('change', function() { sc_gs_form_pacientes_corto_exp_licencia_onchange(this, iSeqRow) });
  $('#id_sc_field_vence_licencia' + iSeqRow).bind('change', function() { sc_gs_form_pacientes_corto_vence_licencia_onchange(this, iSeqRow) });
  $('#id_sc_field_tarjeta_control' + iSeqRow).bind('change', function() { sc_gs_form_pacientes_corto_tarjeta_control_onchange(this, iSeqRow) });
  $('#id_sc_field_tipocuenta' + iSeqRow).bind('change', function() { sc_gs_form_pacientes_corto_tipocuenta_onchange(this, iSeqRow) });
  $('#id_sc_field_conductor' + iSeqRow).bind('change', function() { sc_gs_form_pacientes_corto_conductor_onchange(this, iSeqRow) });
  $('#id_sc_field_sinanimodelucro' + iSeqRow).bind('change', function() { sc_gs_form_pacientes_corto_sinanimodelucro_onchange(this, iSeqRow) });
  $('#id_sc_field_exento_iva' + iSeqRow).bind('change', function() { sc_gs_form_pacientes_corto_exento_iva_onchange(this, iSeqRow) });
  $('#id_sc_field_zona' + iSeqRow).bind('change', function() { sc_gs_form_pacientes_corto_zona_onchange(this, iSeqRow) });
  $('#id_sc_field_fecha_ingreso' + iSeqRow).bind('blur', function() { sc_gs_form_pacientes_corto_fecha_ingreso_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_gs_form_pacientes_corto_fecha_ingreso_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_gs_form_pacientes_corto_fecha_ingreso_onfocus(this, iSeqRow) });
  $('#id_sc_field_sexo' + iSeqRow).bind('change', function() { sc_gs_form_pacientes_corto_sexo_onchange(this, iSeqRow) });
  $('#id_sc_field_fecha_nacimiento' + iSeqRow).bind('change', function() { sc_gs_form_pacientes_corto_fecha_nacimiento_onchange(this, iSeqRow) });
  $('#id_sc_field_estado_civil' + iSeqRow).bind('change', function() { sc_gs_form_pacientes_corto_estado_civil_onchange(this, iSeqRow) });
  $('#id_sc_field_aplica_aiu' + iSeqRow).bind('change', function() { sc_gs_form_pacientes_corto_aplica_aiu_onchange(this, iSeqRow) });
  $('#id_sc_field_admon_aiu' + iSeqRow).bind('change', function() { sc_gs_form_pacientes_corto_admon_aiu_onchange(this, iSeqRow) });
  $('#id_sc_field_imprev_aiu' + iSeqRow).bind('change', function() { sc_gs_form_pacientes_corto_imprev_aiu_onchange(this, iSeqRow) });
  $('#id_sc_field_utilidad_aiu' + iSeqRow).bind('change', function() { sc_gs_form_pacientes_corto_utilidad_aiu_onchange(this, iSeqRow) });
  $('#id_sc_field_iva_aiu' + iSeqRow).bind('change', function() { sc_gs_form_pacientes_corto_iva_aiu_onchange(this, iSeqRow) });
  $('#id_sc_field_reteiva_aiu' + iSeqRow).bind('change', function() { sc_gs_form_pacientes_corto_reteiva_aiu_onchange(this, iSeqRow) });
  $('#id_sc_field_compra_aiu' + iSeqRow).bind('change', function() { sc_gs_form_pacientes_corto_compra_aiu_onchange(this, iSeqRow) });
  $('#id_sc_field_tributos' + iSeqRow).bind('blur', function() { sc_gs_form_pacientes_corto_tributos_onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_gs_form_pacientes_corto_tributos_onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_gs_form_pacientes_corto_tributos_onfocus(this, iSeqRow) });
  $('#id_sc_field_zona_postal' + iSeqRow).bind('change', function() { sc_gs_form_pacientes_corto_zona_postal_onchange(this, iSeqRow) });
  $('#id_sc_field_usuario' + iSeqRow).bind('change', function() { sc_gs_form_pacientes_corto_usuario_onchange(this, iSeqRow) });
  $('#id_sc_field_pais' + iSeqRow).bind('change', function() { sc_gs_form_pacientes_corto_pais_onchange(this, iSeqRow) });
  $('#id_sc_field_id_mandante' + iSeqRow).bind('change', function() { sc_gs_form_pacientes_corto_id_mandante_onchange(this, iSeqRow) });
  $('#id_sc_field_grupo_sanguineo_gs' + iSeqRow).bind('blur', function() { sc_gs_form_pacientes_corto_grupo_sanguineo_gs_onblur(this, iSeqRow) })
                                                .bind('change', function() { sc_gs_form_pacientes_corto_grupo_sanguineo_gs_onchange(this, iSeqRow) })
                                                .bind('focus', function() { sc_gs_form_pacientes_corto_grupo_sanguineo_gs_onfocus(this, iSeqRow) });
  $('#id_sc_field_tipo_usuario_gs' + iSeqRow).bind('change', function() { sc_gs_form_pacientes_corto_tipo_usuario_gs_onchange(this, iSeqRow) });
  $('#id_sc_field_nivel_estudio_gs' + iSeqRow).bind('change', function() { sc_gs_form_pacientes_corto_nivel_estudio_gs_onchange(this, iSeqRow) });
  $('#id_sc_field_ocupacion_gs' + iSeqRow).bind('change', function() { sc_gs_form_pacientes_corto_ocupacion_gs_onchange(this, iSeqRow) });
  $('#id_sc_field_eps_gs' + iSeqRow).bind('change', function() { sc_gs_form_pacientes_corto_eps_gs_onchange(this, iSeqRow) });
  $('#id_sc_field_fondo_pensiones_gs' + iSeqRow).bind('change', function() { sc_gs_form_pacientes_corto_fondo_pensiones_gs_onchange(this, iSeqRow) });
  $('#id_sc_field_arl_gs' + iSeqRow).bind('change', function() { sc_gs_form_pacientes_corto_arl_gs_onchange(this, iSeqRow) });
  $('#id_sc_field_pais_nacimiento_gs' + iSeqRow).bind('change', function() { sc_gs_form_pacientes_corto_pais_nacimiento_gs_onchange(this, iSeqRow) });
  $('#id_sc_field_dep_nacimiento_gs' + iSeqRow).bind('change', function() { sc_gs_form_pacientes_corto_dep_nacimiento_gs_onchange(this, iSeqRow) });
  $('#id_sc_field_mun_nacimiento_gs' + iSeqRow).bind('change', function() { sc_gs_form_pacientes_corto_mun_nacimiento_gs_onchange(this, iSeqRow) });
  $('#id_sc_field_contactoemergencia_gs' + iSeqRow).bind('change', function() { sc_gs_form_pacientes_corto_contactoemergencia_gs_onchange(this, iSeqRow) });
  $('#id_sc_field_tel_contacto_gs' + iSeqRow).bind('change', function() { sc_gs_form_pacientes_corto_tel_contacto_gs_onchange(this, iSeqRow) });
  $('#id_sc_field_foto_gs' + iSeqRow).bind('change', function() { sc_gs_form_pacientes_corto_foto_gs_onchange(this, iSeqRow) });
  $('#id_sc_field_lista_precios' + iSeqRow).bind('blur', function() { sc_gs_form_pacientes_corto_lista_precios_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_gs_form_pacientes_corto_lista_precios_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_gs_form_pacientes_corto_lista_precios_onfocus(this, iSeqRow) });
  $('#id_sc_field_tipo_asesor' + iSeqRow).bind('change', function() { sc_gs_form_pacientes_corto_tipo_asesor_onchange(this, iSeqRow) });
  $('#id_sc_field_asesor_int' + iSeqRow).bind('change', function() { sc_gs_form_pacientes_corto_asesor_int_onchange(this, iSeqRow) });
  $('#id_sc_field_new_dsctopp' + iSeqRow).bind('change', function() { sc_gs_form_pacientes_corto_new_dsctopp_onchange(this, iSeqRow) });
  $('#id_sc_field_fl_centro_costo' + iSeqRow).bind('change', function() { sc_gs_form_pacientes_corto_fl_centro_costo_onchange(this, iSeqRow) });
  $('#id_sc_field_bar_ver' + iSeqRow).bind('change', function() { sc_gs_form_pacientes_corto_bar_ver_onchange(this, iSeqRow) });
  $('#id_sc_field_cuentas_banc' + iSeqRow).bind('change', function() { sc_gs_form_pacientes_corto_cuentas_banc_onchange(this, iSeqRow) });
  $('#id_sc_field_documento' + iSeqRow).bind('change', function() { sc_gs_form_pacientes_corto_documento_onchange(this, iSeqRow) });
  $('#id_sc_field_sucur' + iSeqRow).bind('change', function() { sc_gs_form_pacientes_corto_sucur_onchange(this, iSeqRow) });
  $('.sc-ui-radio-act_inac' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-checkbox-tributos' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-checkbox-impuestos' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-radio-sinanimodelucro' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-radio-exento_iva' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-radio-aplica_aiu' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-radio-compra_aiu' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
} // scJQEventsAdd

function sc_gs_form_pacientes_corto_id_cliente_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_pacientes_corto_tipo_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_pacientes_corto_validate_tipo();
  scCssBlur(oThis);
}

function sc_gs_form_pacientes_corto_tipo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_pacientes_corto_tipo_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_pacientes_corto_tipo_identi_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_pacientes_corto_validate_tipo_identi();
  scCssBlur(oThis);
}

function sc_gs_form_pacientes_corto_tipo_identi_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_gs_form_pacientes_corto_event_tipo_identi_onchange();
}

function sc_gs_form_pacientes_corto_tipo_identi_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_pacientes_corto_identificacion_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_pacientes_corto_validate_identificacion();
  scCssBlur(oThis);
}

function sc_gs_form_pacientes_corto_identificacion_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_gs_form_pacientes_corto_event_identificacion_onchange();
}

function sc_gs_form_pacientes_corto_identificacion_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_pacientes_corto_primer_nom_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_pacientes_corto_validate_primer_nom();
  scCssBlur(oThis);
}

function sc_gs_form_pacientes_corto_primer_nom_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_pacientes_corto_primer_nom_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_pacientes_corto_segundo_nom_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_pacientes_corto_validate_segundo_nom();
  scCssBlur(oThis);
}

function sc_gs_form_pacientes_corto_segundo_nom_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_pacientes_corto_segundo_nom_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_pacientes_corto_primer_apell_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_pacientes_corto_validate_primer_apell();
  scCssBlur(oThis);
}

function sc_gs_form_pacientes_corto_primer_apell_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_pacientes_corto_primer_apell_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_pacientes_corto_segundo_apell_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_pacientes_corto_validate_segundo_apell();
  scCssBlur(oThis);
}

function sc_gs_form_pacientes_corto_segundo_apell_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_pacientes_corto_segundo_apell_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_pacientes_corto_razon_social_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_pacientes_corto_nombre_comer_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_pacientes_corto_direccion_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_pacientes_corto_departamento_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_pacientes_corto_municipio_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_pacientes_corto_telefono_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_pacientes_corto_validate_telefono();
  scCssBlur(oThis);
}

function sc_gs_form_pacientes_corto_telefono_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_pacientes_corto_telefono_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_pacientes_corto_mail_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_pacientes_corto_validate_mail();
  scCssBlur(oThis);
}

function sc_gs_form_pacientes_corto_mail_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_pacientes_corto_mail_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_pacientes_corto_actividad_eco_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_pacientes_corto_act_inac_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_pacientes_corto_validate_act_inac();
  scCssBlur(oThis);
}

function sc_gs_form_pacientes_corto_act_inac_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_pacientes_corto_act_inac_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_pacientes_corto_regimen_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_pacientes_corto_validate_regimen();
  scCssBlur(oThis);
}

function sc_gs_form_pacientes_corto_regimen_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_pacientes_corto_regimen_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_pacientes_corto_impuestos_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_pacientes_corto_dscto_pago_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_pacientes_corto_cupo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_pacientes_corto_plazo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_pacientes_corto_cod_fidelizar_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_pacientes_corto_digito_verifica_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_pacientes_corto_validate_digito_verifica();
  scCssBlur(oThis);
}

function sc_gs_form_pacientes_corto_digito_verifica_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_pacientes_corto_digito_verifica_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_pacientes_corto_asesor_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_pacientes_corto_celular_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_pacientes_corto_validate_celular();
  scCssBlur(oThis);
}

function sc_gs_form_pacientes_corto_celular_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_pacientes_corto_celular_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_pacientes_corto_referido_por_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_pacientes_corto_celular_referido_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_pacientes_corto_exp_licencia_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_pacientes_corto_vence_licencia_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_pacientes_corto_tarjeta_control_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_pacientes_corto_tipocuenta_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_pacientes_corto_conductor_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_pacientes_corto_sinanimodelucro_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_pacientes_corto_exento_iva_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_pacientes_corto_zona_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_pacientes_corto_fecha_ingreso_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_pacientes_corto_validate_fecha_ingreso();
  scCssBlur(oThis);
}

function sc_gs_form_pacientes_corto_fecha_ingreso_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_pacientes_corto_fecha_ingreso_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_pacientes_corto_sexo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_pacientes_corto_fecha_nacimiento_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_pacientes_corto_estado_civil_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_pacientes_corto_aplica_aiu_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_pacientes_corto_admon_aiu_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_pacientes_corto_imprev_aiu_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_pacientes_corto_utilidad_aiu_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_pacientes_corto_iva_aiu_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_pacientes_corto_reteiva_aiu_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_pacientes_corto_compra_aiu_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_pacientes_corto_obligaciones_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_pacientes_corto_validate_obligaciones();
  scCssBlur(oThis);
}

function sc_gs_form_pacientes_corto_obligaciones_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_pacientes_corto_obligaciones_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_pacientes_corto_tributos_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_pacientes_corto_validate_tributos();
  scCssBlur(oThis);
}

function sc_gs_form_pacientes_corto_tributos_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_pacientes_corto_tributos_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_pacientes_corto_zona_postal_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_pacientes_corto_usuario_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_pacientes_corto_pais_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_pacientes_corto_id_mandante_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_pacientes_corto_grupo_sanguineo_gs_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_pacientes_corto_validate_grupo_sanguineo_gs();
  scCssBlur(oThis);
}

function sc_gs_form_pacientes_corto_grupo_sanguineo_gs_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_pacientes_corto_grupo_sanguineo_gs_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_pacientes_corto_tipo_usuario_gs_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_pacientes_corto_nivel_estudio_gs_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_pacientes_corto_ocupacion_gs_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_pacientes_corto_eps_gs_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_pacientes_corto_fondo_pensiones_gs_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_pacientes_corto_arl_gs_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_pacientes_corto_pais_nacimiento_gs_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_pacientes_corto_dep_nacimiento_gs_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_pacientes_corto_mun_nacimiento_gs_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_pacientes_corto_contactoemergencia_gs_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_pacientes_corto_tel_contacto_gs_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_pacientes_corto_foto_gs_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_pacientes_corto_lista_precios_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_pacientes_corto_validate_lista_precios();
  scCssBlur(oThis);
}

function sc_gs_form_pacientes_corto_lista_precios_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_pacientes_corto_lista_precios_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_pacientes_corto_tipo_asesor_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_pacientes_corto_asesor_int_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_pacientes_corto_new_dsctopp_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_pacientes_corto_fl_centro_costo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_pacientes_corto_bar_ver_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_pacientes_corto_cuentas_banc_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_pacientes_corto_documento_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_pacientes_corto_sucur_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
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
}

function displayChange_block_0(status) {
	displayChange_field("fecha_ingreso", "", status);
	displayChange_field("tipo", "", status);
	displayChange_field("act_inac", "", status);
}

function displayChange_block_1(status) {
	displayChange_field("tipo_identi", "", status);
	displayChange_field("identificacion", "", status);
	displayChange_field("digito_verifica", "", status);
	displayChange_field("primer_nom", "", status);
	displayChange_field("segundo_nom", "", status);
	displayChange_field("primer_apell", "", status);
	displayChange_field("segundo_apell", "", status);
	displayChange_field("grupo_sanguineo_gs", "", status);
}

function displayChange_block_2(status) {
	displayChange_field("celular", "", status);
	displayChange_field("telefono", "", status);
	displayChange_field("mail", "", status);
	displayChange_field("regimen", "", status);
	displayChange_field("obligaciones", "", status);
	displayChange_field("tributos", "", status);
	displayChange_field("lista_precios", "", status);
}

function displayChange_row(row, status) {
	displayChange_field_fecha_ingreso(row, status);
	displayChange_field_tipo(row, status);
	displayChange_field_act_inac(row, status);
	displayChange_field_tipo_identi(row, status);
	displayChange_field_identificacion(row, status);
	displayChange_field_digito_verifica(row, status);
	displayChange_field_primer_nom(row, status);
	displayChange_field_segundo_nom(row, status);
	displayChange_field_primer_apell(row, status);
	displayChange_field_segundo_apell(row, status);
	displayChange_field_grupo_sanguineo_gs(row, status);
	displayChange_field_celular(row, status);
	displayChange_field_telefono(row, status);
	displayChange_field_mail(row, status);
	displayChange_field_regimen(row, status);
	displayChange_field_obligaciones(row, status);
	displayChange_field_tributos(row, status);
	displayChange_field_lista_precios(row, status);
}

function displayChange_field(field, row, status) {
	if ("fecha_ingreso" == field) {
		displayChange_field_fecha_ingreso(row, status);
	}
	if ("tipo" == field) {
		displayChange_field_tipo(row, status);
	}
	if ("act_inac" == field) {
		displayChange_field_act_inac(row, status);
	}
	if ("tipo_identi" == field) {
		displayChange_field_tipo_identi(row, status);
	}
	if ("identificacion" == field) {
		displayChange_field_identificacion(row, status);
	}
	if ("digito_verifica" == field) {
		displayChange_field_digito_verifica(row, status);
	}
	if ("primer_nom" == field) {
		displayChange_field_primer_nom(row, status);
	}
	if ("segundo_nom" == field) {
		displayChange_field_segundo_nom(row, status);
	}
	if ("primer_apell" == field) {
		displayChange_field_primer_apell(row, status);
	}
	if ("segundo_apell" == field) {
		displayChange_field_segundo_apell(row, status);
	}
	if ("grupo_sanguineo_gs" == field) {
		displayChange_field_grupo_sanguineo_gs(row, status);
	}
	if ("celular" == field) {
		displayChange_field_celular(row, status);
	}
	if ("telefono" == field) {
		displayChange_field_telefono(row, status);
	}
	if ("mail" == field) {
		displayChange_field_mail(row, status);
	}
	if ("regimen" == field) {
		displayChange_field_regimen(row, status);
	}
	if ("obligaciones" == field) {
		displayChange_field_obligaciones(row, status);
	}
	if ("tributos" == field) {
		displayChange_field_tributos(row, status);
	}
	if ("lista_precios" == field) {
		displayChange_field_lista_precios(row, status);
	}
}

function displayChange_field_fecha_ingreso(row, status) {
}

function displayChange_field_tipo(row, status) {
}

function displayChange_field_act_inac(row, status) {
}

function displayChange_field_tipo_identi(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_tipo_identi__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_tipo_identi" + row).select2("destroy");
		}
		scJQSelect2Add(row, "tipo_identi");
	}
}

function displayChange_field_identificacion(row, status) {
}

function displayChange_field_digito_verifica(row, status) {
}

function displayChange_field_primer_nom(row, status) {
}

function displayChange_field_segundo_nom(row, status) {
}

function displayChange_field_primer_apell(row, status) {
}

function displayChange_field_segundo_apell(row, status) {
}

function displayChange_field_grupo_sanguineo_gs(row, status) {
}

function displayChange_field_celular(row, status) {
}

function displayChange_field_telefono(row, status) {
}

function displayChange_field_mail(row, status) {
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

function displayChange_field_obligaciones(row, status) {
}

function displayChange_field_tributos(row, status) {
}

function displayChange_field_lista_precios(row, status) {
}

function scRecreateSelect2() {
	displayChange_field_tipo_identi("all", "on");
	displayChange_field_regimen("all", "on");
}
function scResetPagesDisplay() {
	$(".sc-form-page").show();
}

function scHidePage(pageNo) {
	$("#id_gs_form_pacientes_corto_form" + pageNo).hide();
}

function scCheckNoPageSelected() {
	if (!$(".sc-form-page").filter(".scTabActive").filter(":visible").length) {
		var inactiveTabs = $(".sc-form-page").filter(".scTabInactive").filter(":visible");
		if (inactiveTabs.length) {
			var tabNo = $(inactiveTabs[0]).attr("id").substr(31);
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
    },
    onClose: function(dateText, inst) {
      do_ajax_gs_form_pacientes_corto_validate_fecha_ingreso(iSeqRow);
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
    dateFormat: "<?php echo $this->jqueryCalendarDtFormat("" . str_replace(array('/', 'aaaa', $_SESSION['scriptcase']['reg_conf']['date_sep']), array('', 'yyyy', ''), $this->field_config['fecha_ingreso']['date_format']) . "", "" . $_SESSION['scriptcase']['reg_conf']['date_sep'] . ""); ?>",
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
  $("#id_sc_field_exp_licencia" + iSeqRow).datepicker({
    beforeShow: function(input, inst) {
      var $oField = $(this),
          aParts  = $oField.val().split(" "),
          sTime   = "";
      sc_jq_calendar_value["#id_sc_field_exp_licencia" + iSeqRow] = $oField.val();
    },
    onClose: function(dateText, inst) {
      do_ajax_gs_form_pacientes_corto_validate_exp_licencia(iSeqRow);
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
    dateFormat: "<?php echo $this->jqueryCalendarDtFormat("" . str_replace(array('/', 'aaaa', $_SESSION['scriptcase']['reg_conf']['date_sep']), array('', 'yyyy', ''), $this->field_config['exp_licencia']['date_format']) . "", "" . $_SESSION['scriptcase']['reg_conf']['date_sep'] . ""); ?>",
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
  $("#id_sc_field_vence_licencia" + iSeqRow).datepicker({
    beforeShow: function(input, inst) {
      var $oField = $(this),
          aParts  = $oField.val().split(" "),
          sTime   = "";
      sc_jq_calendar_value["#id_sc_field_vence_licencia" + iSeqRow] = $oField.val();
    },
    onClose: function(dateText, inst) {
      do_ajax_gs_form_pacientes_corto_validate_vence_licencia(iSeqRow);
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
    dateFormat: "<?php echo $this->jqueryCalendarDtFormat("" . str_replace(array('/', 'aaaa', $_SESSION['scriptcase']['reg_conf']['date_sep']), array('', 'yyyy', ''), $this->field_config['vence_licencia']['date_format']) . "", "" . $_SESSION['scriptcase']['reg_conf']['date_sep'] . ""); ?>",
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
  $("#id_sc_field_fecha_nacimiento" + iSeqRow).datepicker({
    beforeShow: function(input, inst) {
      var $oField = $(this),
          aParts  = $oField.val().split(" "),
          sTime   = "";
      sc_jq_calendar_value["#id_sc_field_fecha_nacimiento" + iSeqRow] = $oField.val();
    },
    onClose: function(dateText, inst) {
      do_ajax_gs_form_pacientes_corto_validate_fecha_nacimiento(iSeqRow);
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
    dateFormat: "<?php echo $this->jqueryCalendarDtFormat("" . str_replace(array('/', 'aaaa', $_SESSION['scriptcase']['reg_conf']['date_sep']), array('', 'yyyy', ''), $this->field_config['fecha_nacimiento']['date_format']) . "", "" . $_SESSION['scriptcase']['reg_conf']['date_sep'] . ""); ?>",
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
  $("#id_sc_field_foto_gs" + iSeqRow).fileupload({
    datatype: "json",
    url: "gs_form_pacientes_corto_ul_save.php",
    dropZone: $("#hidden_field_data_foto_gs" + iSeqRow),
    formData: function() {
      return [
        {name: 'param_field', value: 'foto_gs'},
        {name: 'param_seq', value: '<?php echo $this->Ini->sc_page; ?>'},
        {name: 'upload_file_row', value: iSeqRow}
      ];
    },
    progress: function(e, data) {
      var loader, progress;
      if (data.lengthComputable && window.FormData !== undefined) {
        loader = $("#id_img_loader_foto_gs" + iSeqRow);
        loaderContent = $("#id_img_loader_foto_gs" + iSeqRow + " .scProgressBarLoading");
        loaderContent.html("&nbsp;");
        progress = parseInt(data.loaded / data.total * 100, 10);
        loader.show().find("div").css("width", progress + "%");
      }
      else {
        loader = $("#id_ajax_loader_foto_gs" + iSeqRow);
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
        $("#id_img_loader_foto_gs" + iSeqRow).hide();
      }
      else
      {
        $("#id_ajax_loader_foto_gs" + iSeqRow).hide();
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
      $("#id_sc_field_foto_gs" + iSeqRow).val("");
      $("#id_sc_field_foto_gs_ul_name" + iSeqRow).val(fileData[0].sc_ul_name);
      $("#id_sc_field_foto_gs_ul_type" + iSeqRow).val(fileData[0].type);
      var_ajax_img_foto_gs = '<?php echo $this->Ini->path_imag_temp; ?>/' + fileData[0].sc_image_source;
      var_ajax_img_thumb = '<?php echo $this->Ini->path_imag_temp; ?>/' + fileData[0].sc_thumb_prot;
      thumbDisplay = ("" == var_ajax_img_foto_gs) ? "none" : "";
      $("#id_ajax_img_foto_gs" + iSeqRow).attr("src", var_ajax_img_thumb);
      $("#id_ajax_img_foto_gs" + iSeqRow).css("display", thumbDisplay);
      if (document.F1.temp_out1_foto_gs) {
        document.F1.temp_out_foto_gs.value = var_ajax_img_thumb;
        document.F1.temp_out1_foto_gs.value = var_ajax_img_foto_gs;
      }
      else if (document.F1.temp_out_foto_gs) {
        document.F1.temp_out_foto_gs.value = var_ajax_img_foto_gs;
      }
      checkDisplay = ("" == fileData[0].sc_random_prot.substr(12)) ? "none" : "";
      $("#chk_ajax_img_foto_gs" + iSeqRow).css("display", checkDisplay);
      $("#txt_ajax_img_foto_gs" + iSeqRow).html(fileData[0].name);
      $("#txt_ajax_img_foto_gs" + iSeqRow).css("display", checkDisplay);
      $("#id_ajax_link_foto_gs" + iSeqRow).html(fileData[0].sc_random_prot.substr(12));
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
                         $(t).html("<a href=\"javascript:nm_mostra_doc('0', '"+rs2+"', 'gs_form_pacientes_corto')\">"+$('#id_read_on_'+field+iSeqRow).text()+"</a>");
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

if (isset($GLOBALS['erro_incl']) && 1 == $GLOBALS['erro_incl'] && isset($this->ul_info_documento) && '' != $this->ul_info_documento)
{
    $aTmpUploads = explode('@scl@', $this->ul_info_documento);
?>
var scUploadCount_documento = <?php echo sizeof($aTmpUploads); ?>;
var scUploadQueue_documento = new Array("<?php echo implode('", "', $aTmpUploads); ?>");
<?php
}
else
{
?>
var scUploadCount_documento = 0;
var scUploadQueue_documento = new Array();
<?php
}

?>
var scUploadFiles_documento = 0;
var scFileQ_documento = [];
function scJQMultiUploadAdd(iSeqRow) {
  $("#id_sc_field_documento" + iSeqRow).fileupload({
    datatype: "json",
    url: "gs_form_pacientes_corto_ul_save.php",
    dropZone: $("#id_sc_dragdrop_documento" + iSeqRow),
    formData: function() {
      return [
        {name: 'param_field', value: 'documento'},
        {name: 'param_seq', value: '<?php echo $this->Ini->sc_page; ?>'},
        {name: 'upload_file_row', value: iSeqRow}
      ];
    },
    add: function (e, data) {
      var $elemSubmit, $divUpload, htmlUpload;
      $elemSubmit = $("#id_sc_submit_documento" + iSeqRow);
      if (!$elemSubmit.hasClass("sc_upload_submit")) {
        $elemSubmit.click(function () {
          data.submit();
        }).add("sc_upload_submit");
      }
      $divUpload = $("#id_sc_upload_todo_documento" + iSeqRow);
      $.each(data.files, function (index, file) {
        var tableUploadId = 'id_sc_file_documento_' + scUploadFiles_documento;
        scFileQ_documento.push(file.name);
        htmlUpload = $("<table id='" + tableUploadId + "' style='border-collapse: collapse; border-width: 0'><tr><td class='sc_ui_mu_status_documento' style='padding: 1px 5px 1px 2px; white-space: nowrap'>" + file.name + " <a href='javascript:scJQMultiUploadRemove_documento(\"" + tableUploadId + "\", \"" + file.name + "\")'><img src='<?php echo $this->Ini->path_icones ?>/scriptcase__NM__trash.gif' style='border-width: 0; vertical-align: middle'></a></td><td style='padding: 1px 5px'><?php echo $this->Ini->Nm_lang['lang_errm_mu_pending'] ?></td></table>");
        $divUpload.append(htmlUpload);
        scUploadFiles_documento++;
      });
      sc_mupload_ok = false;
      scJQMultiFixStatus("documento");
    },
    send: function (e, data) {
      if (scFileQ_documento.includes(data.files[0].name)) {
        scFileQ_documento.splice(scFileQ_documento.indexOf(data.files[0].name), 1);
      } else {
        e.preventDefault();
      }
    },
    progressall: function (e, data) {
      var loader, progress;
      if (data.lengthComputable && window.FormData !== undefined) {
        loader = $("#id_img_loader_documento" + iSeqRow);
        progress = parseInt(data.loaded / data.total * 100, 10);
        loader.show().find("div").css("width", progress + "%");
      }
      else {
        loader = $("#id_ajax_loader_documento" + iSeqRow);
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
        $loader = $("#id_img_loader_documento" + iSeqRow);
        $loader.hide();
      }
      else
      {
        $loader = $("#id_ajax_loader_documento" + iSeqRow);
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
      $elemSubmit = $("#id_sc_submit_documento" + iSeqRow);
      $elemSubmit.unbind("click").removeClass("sc_upload_submit");
      $divUploadTodo = $("#id_sc_upload_todo_documento" + iSeqRow);
      $divUploadTodo.html("");
      $divUploadDone = $("#id_sc_upload_done_documento" + iSeqRow);
      for (i = 0; i < fileData.length; i++) {
        scUploadCount_documento++;
        scUploadQueue_documento.push("add@sci@" + fileData[i].name_prot + "@sci@" + fileData[i].sc_random_prot + "@sci@" + scUploadCount_documento);
        $divUploadDone.html($divUploadDone.html() + "<table id='id_sc_fileok_documento_" + scUploadCount_documento + "' style='border-collapse: collapse; border-width: 0'><tr><td class='sc_ui_mu_status_documento' style='padding: 1px 5px 1px 2px; white-space: nowrap'>" + fileData[i].name + "&nbsp;<a href='javascript:scJQMultiUploadCancel_documento(" + scUploadCount_documento + ")'><img src='<?php echo $this->Ini->path_icones ?>/scriptcase__NM__trash.gif' style='border-width: 0; vertical-align: middle'></a></td><td style='padding: 1px 5px'><?php echo $this->Ini->Nm_lang['lang_errm_mu_complete'] ?></td></tr></table>");
      }
      sc_mupload_ok = true;
      scJQMultiFixStatus("documento");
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

function scJQMultiUploadPrepare_documento() {
  var i, $delItems = $(".id_mu_chkbx_documento:checked");
  for (i = 0; i < $delItems.length; i++) {
    scUploadCount_documento++;
    scUploadQueue_documento.push("del@sci@" + $($delItems[i]).val() + "@sci@@sci@" + scUploadCount_documento);
  }
  return scUploadQueue_documento.join("@scl@");
} // scJQMultiUploadPrepare_documento

function scJQMultiUploadCancel_documento(itemIndex) {
  var i, ulInfo;
  for (i = 0; i < scUploadQueue_documento.length; i++) {
    ulInfo = scUploadQueue_documento[i].split("@sci@");
    if (ulInfo[3] == itemIndex) {
      scUploadQueue_documento.splice(i, 1);
      $("#id_sc_fileok_documento_" + itemIndex).hide();
    }
  }
} // scJQMultiUploadCancel_documento

function scJQMultiUploadRemove_documento(tableRow, fileName) {
  if (scFileQ_documento.includes(fileName)) {
    scFileQ_documento.splice(scFileQ_documento.indexOf(fileName), 1);
  }
  $("#" + tableRow).remove();
} // scJQMultiUploadRemove_documento

function scJQSelect2Add(seqRow, specificField) {
  if (null == specificField || "tipo_identi" == specificField) {
    scJQSelect2Add_tipo_identi(seqRow);
  }
  if (null == specificField || "regimen" == specificField) {
    scJQSelect2Add_regimen(seqRow);
  }
  if (null == specificField || "departamento" == specificField) {
    scJQSelect2Add_departamento(seqRow);
  }
  if (null == specificField || "municipio" == specificField) {
    scJQSelect2Add_municipio(seqRow);
  }
  if (null == specificField || "actividad_eco" == specificField) {
    scJQSelect2Add_actividad_eco(seqRow);
  }
  if (null == specificField || "tipocuenta" == specificField) {
    scJQSelect2Add_tipocuenta(seqRow);
  }
  if (null == specificField || "iva_aiu" == specificField) {
    scJQSelect2Add_iva_aiu(seqRow);
  }
  if (null == specificField || "reteiva_aiu" == specificField) {
    scJQSelect2Add_reteiva_aiu(seqRow);
  }
  if (null == specificField || "pais" == specificField) {
    scJQSelect2Add_pais(seqRow);
  }
  if (null == specificField || "tipo_usuario_gs" == specificField) {
    scJQSelect2Add_tipo_usuario_gs(seqRow);
  }
  if (null == specificField || "eps_gs" == specificField) {
    scJQSelect2Add_eps_gs(seqRow);
  }
  if (null == specificField || "fondo_pensiones_gs" == specificField) {
    scJQSelect2Add_fondo_pensiones_gs(seqRow);
  }
  if (null == specificField || "arl_gs" == specificField) {
    scJQSelect2Add_arl_gs(seqRow);
  }
  if (null == specificField || "pais_nacimiento_gs" == specificField) {
    scJQSelect2Add_pais_nacimiento_gs(seqRow);
  }
  if (null == specificField || "dep_nacimiento_gs" == specificField) {
    scJQSelect2Add_dep_nacimiento_gs(seqRow);
  }
  if (null == specificField || "bar_ver" == specificField) {
    scJQSelect2Add_bar_ver(seqRow);
  }
} // scJQSelect2Add

function scJQSelect2Add_tipo_identi(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_tipo_identi_obj" : "#id_sc_field_tipo_identi" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_tipo_identi_obj',
      dropdownCssClass: 'css_tipo_identi_obj',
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

function scJQSelect2Add_departamento(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_departamento_obj" : "#id_sc_field_departamento" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_departamento_obj',
      dropdownCssClass: 'css_departamento_obj',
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

function scJQSelect2Add_municipio(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_municipio_obj" : "#id_sc_field_municipio" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_municipio_obj',
      dropdownCssClass: 'css_municipio_obj',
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

function scJQSelect2Add_actividad_eco(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_actividad_eco_obj" : "#id_sc_field_actividad_eco" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_actividad_eco_obj',
      dropdownCssClass: 'css_actividad_eco_obj',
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

function scJQSelect2Add_tipocuenta(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_tipocuenta_obj" : "#id_sc_field_tipocuenta" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_tipocuenta_obj',
      dropdownCssClass: 'css_tipocuenta_obj',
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

function scJQSelect2Add_iva_aiu(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_iva_aiu_obj" : "#id_sc_field_iva_aiu" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_iva_aiu_obj',
      dropdownCssClass: 'css_iva_aiu_obj',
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

function scJQSelect2Add_reteiva_aiu(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_reteiva_aiu_obj" : "#id_sc_field_reteiva_aiu" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_reteiva_aiu_obj',
      dropdownCssClass: 'css_reteiva_aiu_obj',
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

function scJQSelect2Add_pais(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_pais_obj" : "#id_sc_field_pais" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_pais_obj',
      dropdownCssClass: 'css_pais_obj',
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

function scJQSelect2Add_tipo_usuario_gs(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_tipo_usuario_gs_obj" : "#id_sc_field_tipo_usuario_gs" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_tipo_usuario_gs_obj',
      dropdownCssClass: 'css_tipo_usuario_gs_obj',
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

function scJQSelect2Add_eps_gs(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_eps_gs_obj" : "#id_sc_field_eps_gs" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_eps_gs_obj',
      dropdownCssClass: 'css_eps_gs_obj',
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

function scJQSelect2Add_fondo_pensiones_gs(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_fondo_pensiones_gs_obj" : "#id_sc_field_fondo_pensiones_gs" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_fondo_pensiones_gs_obj',
      dropdownCssClass: 'css_fondo_pensiones_gs_obj',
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

function scJQSelect2Add_arl_gs(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_arl_gs_obj" : "#id_sc_field_arl_gs" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_arl_gs_obj',
      dropdownCssClass: 'css_arl_gs_obj',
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

function scJQSelect2Add_pais_nacimiento_gs(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_pais_nacimiento_gs_obj" : "#id_sc_field_pais_nacimiento_gs" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_pais_nacimiento_gs_obj',
      dropdownCssClass: 'css_pais_nacimiento_gs_obj',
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

function scJQSelect2Add_dep_nacimiento_gs(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_dep_nacimiento_gs_obj" : "#id_sc_field_dep_nacimiento_gs" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_dep_nacimiento_gs_obj',
      dropdownCssClass: 'css_dep_nacimiento_gs_obj',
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

function scJQSelect2Add_bar_ver(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_bar_ver_obj" : "#id_sc_field_bar_ver" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_bar_ver_obj',
      dropdownCssClass: 'css_bar_ver_obj',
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
  setTimeout(function () { if ('function' == typeof displayChange_field_tipo_identi) { displayChange_field_tipo_identi(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_regimen) { displayChange_field_regimen(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_departamento) { displayChange_field_departamento(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_municipio) { displayChange_field_municipio(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_actividad_eco) { displayChange_field_actividad_eco(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_tipocuenta) { displayChange_field_tipocuenta(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_iva_aiu) { displayChange_field_iva_aiu(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_reteiva_aiu) { displayChange_field_reteiva_aiu(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_pais) { displayChange_field_pais(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_tipo_usuario_gs) { displayChange_field_tipo_usuario_gs(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_eps_gs) { displayChange_field_eps_gs(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_fondo_pensiones_gs) { displayChange_field_fondo_pensiones_gs(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_arl_gs) { displayChange_field_arl_gs(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_pais_nacimiento_gs) { displayChange_field_pais_nacimiento_gs(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_dep_nacimiento_gs) { displayChange_field_dep_nacimiento_gs(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_bar_ver) { displayChange_field_bar_ver(iLine, "on"); } }, 150);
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

