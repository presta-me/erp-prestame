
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
  scEventControl_data["epp" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["epp_observaciones" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["fisicos" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["observaciones_fisicos" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["biologicos" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["observaciones_biologicos" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["biomecanicos" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["observaciones_biomecanicos" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["psicosociales" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["observaciones_psicosocial" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["quimicos" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["observaciones_quimicos" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["acc_laborales" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["habi_fecha" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["acci_parte" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["habi_empresa" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["habi_tipo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["habi_secuelas" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["acci_incap" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["habi_reportado" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["acci_atencion" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["boton_accidentes" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["detalle_accidentes" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["enf_laborales" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["enf_fecha" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["enf_cod" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["enf_descripcion" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["boton_enfermedades" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["detalle_enfermedades" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["acti_nombre" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["acti_cantidad" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["acti_frecuencia" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["acti_observaciones" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["boton_actividad" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["detalle_actividad" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["habi_nombre" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["habi_cantidad" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["habi_frecuencia" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["habi_observaciones" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["boton_habitos" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["detalle_habitos" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["epp" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["epp" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["epp_observaciones" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["epp_observaciones" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["fisicos" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["fisicos" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["observaciones_fisicos" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["observaciones_fisicos" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["biologicos" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["biologicos" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["observaciones_biologicos" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["observaciones_biologicos" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["biomecanicos" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["biomecanicos" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["observaciones_biomecanicos" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["observaciones_biomecanicos" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["psicosociales" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["psicosociales" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["observaciones_psicosocial" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["observaciones_psicosocial" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["quimicos" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["quimicos" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["observaciones_quimicos" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["observaciones_quimicos" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["acc_laborales" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["acc_laborales" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["habi_fecha" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["habi_fecha" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["acci_parte" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["acci_parte" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["habi_empresa" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["habi_empresa" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["habi_tipo" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["habi_tipo" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["habi_secuelas" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["habi_secuelas" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["acci_incap" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["acci_incap" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["habi_reportado" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["habi_reportado" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["acci_atencion" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["acci_atencion" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["boton_accidentes" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["boton_accidentes" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["detalle_accidentes" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["detalle_accidentes" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["enf_laborales" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["enf_laborales" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["enf_fecha" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["enf_fecha" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["enf_cod" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["enf_cod" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["enf_descripcion" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["enf_descripcion" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["boton_enfermedades" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["boton_enfermedades" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["detalle_enfermedades" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["detalle_enfermedades" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["acti_nombre" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["acti_nombre" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["acti_cantidad" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["acti_cantidad" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["acti_frecuencia" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["acti_frecuencia" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["acti_observaciones" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["acti_observaciones" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["boton_actividad" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["boton_actividad" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["detalle_actividad" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["detalle_actividad" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["habi_nombre" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["habi_nombre" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["habi_cantidad" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["habi_cantidad" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["habi_frecuencia" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["habi_frecuencia" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["habi_observaciones" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["habi_observaciones" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["boton_habitos" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["boton_habitos" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["detalle_habitos" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["detalle_habitos" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["enf_descripcion" + iSeqRow]["autocomp"]) {
    return true;
  }
  return false;
} // scEventControl_active

function scEventControl_onFocus(oField, iSeq) {
  var fieldId, fieldName;
  fieldId = $(oField).attr("id");
  fieldName = fieldId.substr(12);
  scEventControl_data[fieldName]["blur"] = true;
  if ("habi_tipo" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("acti_nombre" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("habi_nombre" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("enf_cod" + iSeq == fieldName) {
    scEventControl_data[fieldName]["change"]   = true;
    scEventControl_data[fieldName]["original"] = $(oField).val();
    scEventControl_data[fieldName]["calculated"] = $(oField).val();
    return;
  }
  if ("enf_descripcion" + iSeq == fieldName) {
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
  $('#id_sc_field_id_riesgos' + iSeqRow).bind('change', function() { sc_gs_form_consulta_laboral_id_riesgos_onchange(this, iSeqRow) });
  $('#id_sc_field_consulta' + iSeqRow).bind('change', function() { sc_gs_form_consulta_laboral_consulta_onchange(this, iSeqRow) });
  $('#id_sc_field_control' + iSeqRow).bind('change', function() { sc_gs_form_consulta_laboral_control_onchange(this, iSeqRow) });
  $('#id_sc_field_fisicos' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_laboral_fisicos_onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_gs_form_consulta_laboral_fisicos_onchange(this, iSeqRow) })
                                     .bind('click', function() { sc_gs_form_consulta_laboral_fisicos_onclick(this, iSeqRow) })
                                     .bind('focus', function() { sc_gs_form_consulta_laboral_fisicos_onfocus(this, iSeqRow) });
  $('#id_sc_field_observaciones_fisicos' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_laboral_observaciones_fisicos_onblur(this, iSeqRow) })
                                                   .bind('change', function() { sc_gs_form_consulta_laboral_observaciones_fisicos_onchange(this, iSeqRow) })
                                                   .bind('focus', function() { sc_gs_form_consulta_laboral_observaciones_fisicos_onfocus(this, iSeqRow) });
  $('#id_sc_field_biologicos' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_laboral_biologicos_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_gs_form_consulta_laboral_biologicos_onchange(this, iSeqRow) })
                                        .bind('click', function() { sc_gs_form_consulta_laboral_biologicos_onclick(this, iSeqRow) })
                                        .bind('focus', function() { sc_gs_form_consulta_laboral_biologicos_onfocus(this, iSeqRow) });
  $('#id_sc_field_observaciones_biologicos' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_laboral_observaciones_biologicos_onblur(this, iSeqRow) })
                                                      .bind('change', function() { sc_gs_form_consulta_laboral_observaciones_biologicos_onchange(this, iSeqRow) })
                                                      .bind('focus', function() { sc_gs_form_consulta_laboral_observaciones_biologicos_onfocus(this, iSeqRow) });
  $('#id_sc_field_biomecanicos' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_laboral_biomecanicos_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_gs_form_consulta_laboral_biomecanicos_onchange(this, iSeqRow) })
                                          .bind('click', function() { sc_gs_form_consulta_laboral_biomecanicos_onclick(this, iSeqRow) })
                                          .bind('focus', function() { sc_gs_form_consulta_laboral_biomecanicos_onfocus(this, iSeqRow) });
  $('#id_sc_field_observaciones_biomecanicos' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_laboral_observaciones_biomecanicos_onblur(this, iSeqRow) })
                                                        .bind('change', function() { sc_gs_form_consulta_laboral_observaciones_biomecanicos_onchange(this, iSeqRow) })
                                                        .bind('focus', function() { sc_gs_form_consulta_laboral_observaciones_biomecanicos_onfocus(this, iSeqRow) });
  $('#id_sc_field_quimicos' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_laboral_quimicos_onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_gs_form_consulta_laboral_quimicos_onchange(this, iSeqRow) })
                                      .bind('click', function() { sc_gs_form_consulta_laboral_quimicos_onclick(this, iSeqRow) })
                                      .bind('focus', function() { sc_gs_form_consulta_laboral_quimicos_onfocus(this, iSeqRow) });
  $('#id_sc_field_observaciones_quimicos' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_laboral_observaciones_quimicos_onblur(this, iSeqRow) })
                                                    .bind('change', function() { sc_gs_form_consulta_laboral_observaciones_quimicos_onchange(this, iSeqRow) })
                                                    .bind('focus', function() { sc_gs_form_consulta_laboral_observaciones_quimicos_onfocus(this, iSeqRow) });
  $('#id_sc_field_psicosociales' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_laboral_psicosociales_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_gs_form_consulta_laboral_psicosociales_onchange(this, iSeqRow) })
                                           .bind('click', function() { sc_gs_form_consulta_laboral_psicosociales_onclick(this, iSeqRow) })
                                           .bind('focus', function() { sc_gs_form_consulta_laboral_psicosociales_onfocus(this, iSeqRow) });
  $('#id_sc_field_observaciones_psicosocial' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_laboral_observaciones_psicosocial_onblur(this, iSeqRow) })
                                                       .bind('change', function() { sc_gs_form_consulta_laboral_observaciones_psicosocial_onchange(this, iSeqRow) })
                                                       .bind('focus', function() { sc_gs_form_consulta_laboral_observaciones_psicosocial_onfocus(this, iSeqRow) });
  $('#id_sc_field_epp' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_laboral_epp_onblur(this, iSeqRow) })
                                 .bind('change', function() { sc_gs_form_consulta_laboral_epp_onchange(this, iSeqRow) })
                                 .bind('focus', function() { sc_gs_form_consulta_laboral_epp_onfocus(this, iSeqRow) });
  $('#id_sc_field_epp_observaciones' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_laboral_epp_observaciones_onblur(this, iSeqRow) })
                                               .bind('change', function() { sc_gs_form_consulta_laboral_epp_observaciones_onchange(this, iSeqRow) })
                                               .bind('focus', function() { sc_gs_form_consulta_laboral_epp_observaciones_onfocus(this, iSeqRow) });
  $('#id_sc_field_enf_laborales' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_laboral_enf_laborales_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_gs_form_consulta_laboral_enf_laborales_onchange(this, iSeqRow) })
                                           .bind('click', function() { sc_gs_form_consulta_laboral_enf_laborales_onclick(this, iSeqRow) })
                                           .bind('focus', function() { sc_gs_form_consulta_laboral_enf_laborales_onfocus(this, iSeqRow) });
  $('#id_sc_field_acc_laborales' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_laboral_acc_laborales_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_gs_form_consulta_laboral_acc_laborales_onchange(this, iSeqRow) })
                                           .bind('click', function() { sc_gs_form_consulta_laboral_acc_laborales_onclick(this, iSeqRow) })
                                           .bind('focus', function() { sc_gs_form_consulta_laboral_acc_laborales_onfocus(this, iSeqRow) });
  $('#id_sc_field_acci_atencion' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_laboral_acci_atencion_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_gs_form_consulta_laboral_acci_atencion_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_gs_form_consulta_laboral_acci_atencion_onfocus(this, iSeqRow) });
  $('#id_sc_field_acci_incap' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_laboral_acci_incap_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_gs_form_consulta_laboral_acci_incap_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_gs_form_consulta_laboral_acci_incap_onfocus(this, iSeqRow) });
  $('#id_sc_field_acci_parte' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_laboral_acci_parte_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_gs_form_consulta_laboral_acci_parte_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_gs_form_consulta_laboral_acci_parte_onfocus(this, iSeqRow) });
  $('#id_sc_field_acti_cantidad' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_laboral_acti_cantidad_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_gs_form_consulta_laboral_acti_cantidad_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_gs_form_consulta_laboral_acti_cantidad_onfocus(this, iSeqRow) });
  $('#id_sc_field_acti_frecuencia' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_laboral_acti_frecuencia_onblur(this, iSeqRow) })
                                             .bind('change', function() { sc_gs_form_consulta_laboral_acti_frecuencia_onchange(this, iSeqRow) })
                                             .bind('focus', function() { sc_gs_form_consulta_laboral_acti_frecuencia_onfocus(this, iSeqRow) });
  $('#id_sc_field_acti_nombre' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_laboral_acti_nombre_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_gs_form_consulta_laboral_acti_nombre_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_gs_form_consulta_laboral_acti_nombre_onfocus(this, iSeqRow) });
  $('#id_sc_field_acti_observaciones' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_laboral_acti_observaciones_onblur(this, iSeqRow) })
                                                .bind('change', function() { sc_gs_form_consulta_laboral_acti_observaciones_onchange(this, iSeqRow) })
                                                .bind('focus', function() { sc_gs_form_consulta_laboral_acti_observaciones_onfocus(this, iSeqRow) });
  $('#id_sc_field_boton_accidentes' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_laboral_boton_accidentes_onblur(this, iSeqRow) })
                                              .bind('change', function() { sc_gs_form_consulta_laboral_boton_accidentes_onchange(this, iSeqRow) })
                                              .bind('focus', function() { sc_gs_form_consulta_laboral_boton_accidentes_onfocus(this, iSeqRow) });
  $('#id_sc_field_boton_actividad' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_laboral_boton_actividad_onblur(this, iSeqRow) })
                                             .bind('change', function() { sc_gs_form_consulta_laboral_boton_actividad_onchange(this, iSeqRow) })
                                             .bind('focus', function() { sc_gs_form_consulta_laboral_boton_actividad_onfocus(this, iSeqRow) });
  $('#id_sc_field_boton_enfermedades' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_laboral_boton_enfermedades_onblur(this, iSeqRow) })
                                                .bind('change', function() { sc_gs_form_consulta_laboral_boton_enfermedades_onchange(this, iSeqRow) })
                                                .bind('focus', function() { sc_gs_form_consulta_laboral_boton_enfermedades_onfocus(this, iSeqRow) });
  $('#id_sc_field_boton_habitos' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_laboral_boton_habitos_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_gs_form_consulta_laboral_boton_habitos_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_gs_form_consulta_laboral_boton_habitos_onfocus(this, iSeqRow) });
  $('#id_sc_field_detalle_accidentes' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_laboral_detalle_accidentes_onblur(this, iSeqRow) })
                                                .bind('change', function() { sc_gs_form_consulta_laboral_detalle_accidentes_onchange(this, iSeqRow) })
                                                .bind('focus', function() { sc_gs_form_consulta_laboral_detalle_accidentes_onfocus(this, iSeqRow) });
  $('#id_sc_field_detalle_actividad' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_laboral_detalle_actividad_onblur(this, iSeqRow) })
                                               .bind('change', function() { sc_gs_form_consulta_laboral_detalle_actividad_onchange(this, iSeqRow) })
                                               .bind('focus', function() { sc_gs_form_consulta_laboral_detalle_actividad_onfocus(this, iSeqRow) });
  $('#id_sc_field_detalle_enfermedades' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_laboral_detalle_enfermedades_onblur(this, iSeqRow) })
                                                  .bind('change', function() { sc_gs_form_consulta_laboral_detalle_enfermedades_onchange(this, iSeqRow) })
                                                  .bind('focus', function() { sc_gs_form_consulta_laboral_detalle_enfermedades_onfocus(this, iSeqRow) });
  $('#id_sc_field_detalle_habitos' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_laboral_detalle_habitos_onblur(this, iSeqRow) })
                                             .bind('change', function() { sc_gs_form_consulta_laboral_detalle_habitos_onchange(this, iSeqRow) })
                                             .bind('focus', function() { sc_gs_form_consulta_laboral_detalle_habitos_onfocus(this, iSeqRow) });
  $('#id_sc_field_enf_cod' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_laboral_enf_cod_onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_gs_form_consulta_laboral_enf_cod_onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_gs_form_consulta_laboral_enf_cod_onfocus(this, iSeqRow) });
  $('#id_sc_field_enf_descripcion' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_laboral_enf_descripcion_onblur(this, iSeqRow) })
                                             .bind('change', function() { sc_gs_form_consulta_laboral_enf_descripcion_onchange(this, iSeqRow) })
                                             .bind('focus', function() { sc_gs_form_consulta_laboral_enf_descripcion_onfocus(this, iSeqRow) });
  $('#id_sc_field_enf_fecha' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_laboral_enf_fecha_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_gs_form_consulta_laboral_enf_fecha_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_gs_form_consulta_laboral_enf_fecha_onfocus(this, iSeqRow) });
  $('#id_sc_field_habi_cantidad' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_laboral_habi_cantidad_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_gs_form_consulta_laboral_habi_cantidad_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_gs_form_consulta_laboral_habi_cantidad_onfocus(this, iSeqRow) });
  $('#id_sc_field_habi_empresa' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_laboral_habi_empresa_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_gs_form_consulta_laboral_habi_empresa_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_gs_form_consulta_laboral_habi_empresa_onfocus(this, iSeqRow) });
  $('#id_sc_field_habi_fecha' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_laboral_habi_fecha_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_gs_form_consulta_laboral_habi_fecha_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_gs_form_consulta_laboral_habi_fecha_onfocus(this, iSeqRow) });
  $('#id_sc_field_habi_frecuencia' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_laboral_habi_frecuencia_onblur(this, iSeqRow) })
                                             .bind('change', function() { sc_gs_form_consulta_laboral_habi_frecuencia_onchange(this, iSeqRow) })
                                             .bind('focus', function() { sc_gs_form_consulta_laboral_habi_frecuencia_onfocus(this, iSeqRow) });
  $('#id_sc_field_habi_nombre' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_laboral_habi_nombre_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_gs_form_consulta_laboral_habi_nombre_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_gs_form_consulta_laboral_habi_nombre_onfocus(this, iSeqRow) });
  $('#id_sc_field_habi_observaciones' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_laboral_habi_observaciones_onblur(this, iSeqRow) })
                                                .bind('change', function() { sc_gs_form_consulta_laboral_habi_observaciones_onchange(this, iSeqRow) })
                                                .bind('focus', function() { sc_gs_form_consulta_laboral_habi_observaciones_onfocus(this, iSeqRow) });
  $('#id_sc_field_habi_reportado' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_laboral_habi_reportado_onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_gs_form_consulta_laboral_habi_reportado_onchange(this, iSeqRow) })
                                            .bind('focus', function() { sc_gs_form_consulta_laboral_habi_reportado_onfocus(this, iSeqRow) });
  $('#id_sc_field_habi_secuelas' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_laboral_habi_secuelas_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_gs_form_consulta_laboral_habi_secuelas_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_gs_form_consulta_laboral_habi_secuelas_onfocus(this, iSeqRow) });
  $('#id_sc_field_habi_tipo' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_laboral_habi_tipo_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_gs_form_consulta_laboral_habi_tipo_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_gs_form_consulta_laboral_habi_tipo_onfocus(this, iSeqRow) });
  $('.sc-ui-checkbox-epp' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-checkbox-fisicos' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-checkbox-biologicos' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-checkbox-biomecanicos' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-checkbox-psicosociales' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-checkbox-quimicos' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-checkbox-acc_laborales' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-radio-habi_reportado' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-checkbox-enf_laborales' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
} // scJQEventsAdd

function sc_gs_form_consulta_laboral_id_riesgos_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_laboral_consulta_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_laboral_control_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_laboral_fisicos_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_laboral_validate_fisicos();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_laboral_fisicos_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_laboral_fisicos_onclick(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_laboral_event_fisicos_onclick();
}

function sc_gs_form_consulta_laboral_fisicos_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_laboral_observaciones_fisicos_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_laboral_validate_observaciones_fisicos();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_laboral_observaciones_fisicos_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_laboral_observaciones_fisicos_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_laboral_biologicos_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_laboral_validate_biologicos();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_laboral_biologicos_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_laboral_biologicos_onclick(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_laboral_event_biologicos_onclick();
}

function sc_gs_form_consulta_laboral_biologicos_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_laboral_observaciones_biologicos_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_laboral_validate_observaciones_biologicos();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_laboral_observaciones_biologicos_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_laboral_observaciones_biologicos_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_laboral_biomecanicos_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_laboral_validate_biomecanicos();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_laboral_biomecanicos_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_laboral_biomecanicos_onclick(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_laboral_event_biomecanicos_onclick();
}

function sc_gs_form_consulta_laboral_biomecanicos_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_laboral_observaciones_biomecanicos_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_laboral_validate_observaciones_biomecanicos();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_laboral_observaciones_biomecanicos_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_laboral_observaciones_biomecanicos_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_laboral_quimicos_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_laboral_validate_quimicos();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_laboral_quimicos_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_laboral_quimicos_onclick(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_laboral_event_quimicos_onclick();
}

function sc_gs_form_consulta_laboral_quimicos_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_laboral_observaciones_quimicos_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_laboral_validate_observaciones_quimicos();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_laboral_observaciones_quimicos_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_laboral_observaciones_quimicos_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_laboral_psicosociales_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_laboral_validate_psicosociales();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_laboral_psicosociales_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_laboral_psicosociales_onclick(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_laboral_event_psicosociales_onclick();
}

function sc_gs_form_consulta_laboral_psicosociales_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_laboral_observaciones_psicosocial_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_laboral_validate_observaciones_psicosocial();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_laboral_observaciones_psicosocial_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_laboral_observaciones_psicosocial_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_laboral_epp_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_laboral_validate_epp();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_laboral_epp_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_laboral_epp_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_laboral_epp_observaciones_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_laboral_validate_epp_observaciones();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_laboral_epp_observaciones_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_laboral_epp_observaciones_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_laboral_enf_laborales_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_laboral_validate_enf_laborales();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_laboral_enf_laborales_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_laboral_enf_laborales_onclick(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_laboral_event_enf_laborales_onclick();
}

function sc_gs_form_consulta_laboral_enf_laborales_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_laboral_acc_laborales_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_laboral_validate_acc_laborales();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_laboral_acc_laborales_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_laboral_acc_laborales_onclick(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_laboral_event_acc_laborales_onclick();
}

function sc_gs_form_consulta_laboral_acc_laborales_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_laboral_acci_atencion_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_laboral_validate_acci_atencion();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_laboral_acci_atencion_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_laboral_acci_atencion_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_laboral_acci_incap_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_laboral_validate_acci_incap();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_laboral_acci_incap_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_laboral_acci_incap_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_laboral_acci_parte_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_laboral_validate_acci_parte();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_laboral_acci_parte_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_laboral_acci_parte_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_laboral_acti_cantidad_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_laboral_validate_acti_cantidad();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_laboral_acti_cantidad_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_laboral_acti_cantidad_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_laboral_acti_frecuencia_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_laboral_validate_acti_frecuencia();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_laboral_acti_frecuencia_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_laboral_acti_frecuencia_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_laboral_acti_nombre_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_laboral_validate_acti_nombre();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_laboral_acti_nombre_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_laboral_acti_nombre_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_laboral_acti_observaciones_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_laboral_validate_acti_observaciones();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_laboral_acti_observaciones_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_laboral_acti_observaciones_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_laboral_boton_accidentes_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_laboral_validate_boton_accidentes();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_laboral_boton_accidentes_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_laboral_boton_accidentes_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_laboral_boton_actividad_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_laboral_validate_boton_actividad();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_laboral_boton_actividad_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_laboral_boton_actividad_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_laboral_boton_enfermedades_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_laboral_validate_boton_enfermedades();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_laboral_boton_enfermedades_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_laboral_boton_enfermedades_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_laboral_boton_habitos_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_laboral_validate_boton_habitos();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_laboral_boton_habitos_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_laboral_boton_habitos_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_laboral_detalle_accidentes_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_laboral_validate_detalle_accidentes();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_laboral_detalle_accidentes_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_laboral_detalle_accidentes_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_laboral_detalle_actividad_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_laboral_validate_detalle_actividad();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_laboral_detalle_actividad_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_laboral_detalle_actividad_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_laboral_detalle_enfermedades_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_laboral_validate_detalle_enfermedades();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_laboral_detalle_enfermedades_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_laboral_detalle_enfermedades_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_laboral_detalle_habitos_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_laboral_validate_detalle_habitos();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_laboral_detalle_habitos_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_laboral_detalle_habitos_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_laboral_enf_cod_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_laboral_validate_enf_cod();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_laboral_enf_cod_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_gs_form_consulta_laboral_event_enf_cod_onchange();
}

function sc_gs_form_consulta_laboral_enf_cod_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_laboral_enf_descripcion_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_laboral_validate_enf_descripcion();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_laboral_enf_descripcion_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_gs_form_consulta_laboral_event_enf_descripcion_onchange();
}

function sc_gs_form_consulta_laboral_enf_descripcion_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_gs_form_consulta_laboral_enf_fecha_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_laboral_validate_enf_fecha();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_laboral_enf_fecha_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_laboral_enf_fecha_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_laboral_habi_cantidad_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_laboral_validate_habi_cantidad();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_laboral_habi_cantidad_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_laboral_habi_cantidad_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_laboral_habi_empresa_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_laboral_validate_habi_empresa();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_laboral_habi_empresa_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_laboral_habi_empresa_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_laboral_habi_fecha_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_laboral_validate_habi_fecha();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_laboral_habi_fecha_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_laboral_habi_fecha_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_laboral_habi_frecuencia_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_laboral_validate_habi_frecuencia();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_laboral_habi_frecuencia_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_laboral_habi_frecuencia_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_laboral_habi_nombre_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_laboral_validate_habi_nombre();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_laboral_habi_nombre_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_laboral_habi_nombre_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_laboral_habi_observaciones_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_laboral_validate_habi_observaciones();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_laboral_habi_observaciones_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_laboral_habi_observaciones_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_laboral_habi_reportado_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_laboral_validate_habi_reportado();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_laboral_habi_reportado_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_laboral_habi_reportado_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_laboral_habi_secuelas_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_laboral_validate_habi_secuelas();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_laboral_habi_secuelas_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_laboral_habi_secuelas_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_laboral_habi_tipo_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_laboral_validate_habi_tipo();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_laboral_habi_tipo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_laboral_habi_tipo_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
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
	if ("17" == block) {
		displayChange_block_17(status);
	}
}

function displayChange_block_0(status) {
	displayChange_field("epp", "", status);
	displayChange_field("epp_observaciones", "", status);
}

function displayChange_block_1(status) {
	displayChange_field("fisicos", "", status);
	displayChange_field("observaciones_fisicos", "", status);
}

function displayChange_block_2(status) {
	displayChange_field("biologicos", "", status);
	displayChange_field("observaciones_biologicos", "", status);
}

function displayChange_block_3(status) {
	displayChange_field("biomecanicos", "", status);
	displayChange_field("observaciones_biomecanicos", "", status);
}

function displayChange_block_4(status) {
	displayChange_field("psicosociales", "", status);
	displayChange_field("observaciones_psicosocial", "", status);
}

function displayChange_block_5(status) {
	displayChange_field("quimicos", "", status);
	displayChange_field("observaciones_quimicos", "", status);
}

function displayChange_block_6(status) {
	displayChange_field("acc_laborales", "", status);
}

function displayChange_block_7(status) {
	displayChange_field("habi_fecha", "", status);
	displayChange_field("acci_parte", "", status);
	displayChange_field("habi_empresa", "", status);
	displayChange_field("habi_tipo", "", status);
	displayChange_field("habi_secuelas", "", status);
	displayChange_field("acci_incap", "", status);
	displayChange_field("habi_reportado", "", status);
	displayChange_field("acci_atencion", "", status);
}

function displayChange_block_8(status) {
	displayChange_field("boton_accidentes", "", status);
}

function displayChange_block_9(status) {
	displayChange_field("detalle_accidentes", "", status);
}

function displayChange_block_10(status) {
	displayChange_field("enf_laborales", "", status);
}

function displayChange_block_11(status) {
	displayChange_field("enf_fecha", "", status);
	displayChange_field("enf_cod", "", status);
	displayChange_field("enf_descripcion", "", status);
}

function displayChange_block_12(status) {
	displayChange_field("boton_enfermedades", "", status);
}

function displayChange_block_13(status) {
	displayChange_field("detalle_enfermedades", "", status);
}

function displayChange_block_14(status) {
	displayChange_field("acti_nombre", "", status);
	displayChange_field("acti_cantidad", "", status);
	displayChange_field("acti_frecuencia", "", status);
	displayChange_field("acti_observaciones", "", status);
	displayChange_field("boton_actividad", "", status);
}

function displayChange_block_15(status) {
	displayChange_field("detalle_actividad", "", status);
}

function displayChange_block_16(status) {
	displayChange_field("habi_nombre", "", status);
	displayChange_field("habi_cantidad", "", status);
	displayChange_field("habi_frecuencia", "", status);
	displayChange_field("habi_observaciones", "", status);
	displayChange_field("boton_habitos", "", status);
}

function displayChange_block_17(status) {
	displayChange_field("detalle_habitos", "", status);
}

function displayChange_row(row, status) {
	displayChange_field_epp(row, status);
	displayChange_field_epp_observaciones(row, status);
	displayChange_field_fisicos(row, status);
	displayChange_field_observaciones_fisicos(row, status);
	displayChange_field_biologicos(row, status);
	displayChange_field_observaciones_biologicos(row, status);
	displayChange_field_biomecanicos(row, status);
	displayChange_field_observaciones_biomecanicos(row, status);
	displayChange_field_psicosociales(row, status);
	displayChange_field_observaciones_psicosocial(row, status);
	displayChange_field_quimicos(row, status);
	displayChange_field_observaciones_quimicos(row, status);
	displayChange_field_acc_laborales(row, status);
	displayChange_field_habi_fecha(row, status);
	displayChange_field_acci_parte(row, status);
	displayChange_field_habi_empresa(row, status);
	displayChange_field_habi_tipo(row, status);
	displayChange_field_habi_secuelas(row, status);
	displayChange_field_acci_incap(row, status);
	displayChange_field_habi_reportado(row, status);
	displayChange_field_acci_atencion(row, status);
	displayChange_field_boton_accidentes(row, status);
	displayChange_field_detalle_accidentes(row, status);
	displayChange_field_enf_laborales(row, status);
	displayChange_field_enf_fecha(row, status);
	displayChange_field_enf_cod(row, status);
	displayChange_field_enf_descripcion(row, status);
	displayChange_field_boton_enfermedades(row, status);
	displayChange_field_detalle_enfermedades(row, status);
	displayChange_field_acti_nombre(row, status);
	displayChange_field_acti_cantidad(row, status);
	displayChange_field_acti_frecuencia(row, status);
	displayChange_field_acti_observaciones(row, status);
	displayChange_field_boton_actividad(row, status);
	displayChange_field_detalle_actividad(row, status);
	displayChange_field_habi_nombre(row, status);
	displayChange_field_habi_cantidad(row, status);
	displayChange_field_habi_frecuencia(row, status);
	displayChange_field_habi_observaciones(row, status);
	displayChange_field_boton_habitos(row, status);
	displayChange_field_detalle_habitos(row, status);
}

function displayChange_field(field, row, status) {
	if ("epp" == field) {
		displayChange_field_epp(row, status);
	}
	if ("epp_observaciones" == field) {
		displayChange_field_epp_observaciones(row, status);
	}
	if ("fisicos" == field) {
		displayChange_field_fisicos(row, status);
	}
	if ("observaciones_fisicos" == field) {
		displayChange_field_observaciones_fisicos(row, status);
	}
	if ("biologicos" == field) {
		displayChange_field_biologicos(row, status);
	}
	if ("observaciones_biologicos" == field) {
		displayChange_field_observaciones_biologicos(row, status);
	}
	if ("biomecanicos" == field) {
		displayChange_field_biomecanicos(row, status);
	}
	if ("observaciones_biomecanicos" == field) {
		displayChange_field_observaciones_biomecanicos(row, status);
	}
	if ("psicosociales" == field) {
		displayChange_field_psicosociales(row, status);
	}
	if ("observaciones_psicosocial" == field) {
		displayChange_field_observaciones_psicosocial(row, status);
	}
	if ("quimicos" == field) {
		displayChange_field_quimicos(row, status);
	}
	if ("observaciones_quimicos" == field) {
		displayChange_field_observaciones_quimicos(row, status);
	}
	if ("acc_laborales" == field) {
		displayChange_field_acc_laborales(row, status);
	}
	if ("habi_fecha" == field) {
		displayChange_field_habi_fecha(row, status);
	}
	if ("acci_parte" == field) {
		displayChange_field_acci_parte(row, status);
	}
	if ("habi_empresa" == field) {
		displayChange_field_habi_empresa(row, status);
	}
	if ("habi_tipo" == field) {
		displayChange_field_habi_tipo(row, status);
	}
	if ("habi_secuelas" == field) {
		displayChange_field_habi_secuelas(row, status);
	}
	if ("acci_incap" == field) {
		displayChange_field_acci_incap(row, status);
	}
	if ("habi_reportado" == field) {
		displayChange_field_habi_reportado(row, status);
	}
	if ("acci_atencion" == field) {
		displayChange_field_acci_atencion(row, status);
	}
	if ("boton_accidentes" == field) {
		displayChange_field_boton_accidentes(row, status);
	}
	if ("detalle_accidentes" == field) {
		displayChange_field_detalle_accidentes(row, status);
	}
	if ("enf_laborales" == field) {
		displayChange_field_enf_laborales(row, status);
	}
	if ("enf_fecha" == field) {
		displayChange_field_enf_fecha(row, status);
	}
	if ("enf_cod" == field) {
		displayChange_field_enf_cod(row, status);
	}
	if ("enf_descripcion" == field) {
		displayChange_field_enf_descripcion(row, status);
	}
	if ("boton_enfermedades" == field) {
		displayChange_field_boton_enfermedades(row, status);
	}
	if ("detalle_enfermedades" == field) {
		displayChange_field_detalle_enfermedades(row, status);
	}
	if ("acti_nombre" == field) {
		displayChange_field_acti_nombre(row, status);
	}
	if ("acti_cantidad" == field) {
		displayChange_field_acti_cantidad(row, status);
	}
	if ("acti_frecuencia" == field) {
		displayChange_field_acti_frecuencia(row, status);
	}
	if ("acti_observaciones" == field) {
		displayChange_field_acti_observaciones(row, status);
	}
	if ("boton_actividad" == field) {
		displayChange_field_boton_actividad(row, status);
	}
	if ("detalle_actividad" == field) {
		displayChange_field_detalle_actividad(row, status);
	}
	if ("habi_nombre" == field) {
		displayChange_field_habi_nombre(row, status);
	}
	if ("habi_cantidad" == field) {
		displayChange_field_habi_cantidad(row, status);
	}
	if ("habi_frecuencia" == field) {
		displayChange_field_habi_frecuencia(row, status);
	}
	if ("habi_observaciones" == field) {
		displayChange_field_habi_observaciones(row, status);
	}
	if ("boton_habitos" == field) {
		displayChange_field_boton_habitos(row, status);
	}
	if ("detalle_habitos" == field) {
		displayChange_field_detalle_habitos(row, status);
	}
}

function displayChange_field_epp(row, status) {
}

function displayChange_field_epp_observaciones(row, status) {
}

function displayChange_field_fisicos(row, status) {
}

function displayChange_field_observaciones_fisicos(row, status) {
}

function displayChange_field_biologicos(row, status) {
}

function displayChange_field_observaciones_biologicos(row, status) {
}

function displayChange_field_biomecanicos(row, status) {
}

function displayChange_field_observaciones_biomecanicos(row, status) {
}

function displayChange_field_psicosociales(row, status) {
}

function displayChange_field_observaciones_psicosocial(row, status) {
}

function displayChange_field_quimicos(row, status) {
}

function displayChange_field_observaciones_quimicos(row, status) {
}

function displayChange_field_acc_laborales(row, status) {
}

function displayChange_field_habi_fecha(row, status) {
}

function displayChange_field_acci_parte(row, status) {
}

function displayChange_field_habi_empresa(row, status) {
}

function displayChange_field_habi_tipo(row, status) {
}

function displayChange_field_habi_secuelas(row, status) {
}

function displayChange_field_acci_incap(row, status) {
}

function displayChange_field_habi_reportado(row, status) {
}

function displayChange_field_acci_atencion(row, status) {
}

function displayChange_field_boton_accidentes(row, status) {
}

function displayChange_field_detalle_accidentes(row, status) {
	if ("on" == status && typeof $("#nmsc_iframe_liga_gs_form_laboral_accidentes")[0].contentWindow.scRecreateSelect2 === "function") {
		$("#nmsc_iframe_liga_gs_form_laboral_accidentes")[0].contentWindow.scRecreateSelect2();
	}
}

function displayChange_field_enf_laborales(row, status) {
}

function displayChange_field_enf_fecha(row, status) {
}

function displayChange_field_enf_cod(row, status) {
}

function displayChange_field_enf_descripcion(row, status) {
}

function displayChange_field_boton_enfermedades(row, status) {
}

function displayChange_field_detalle_enfermedades(row, status) {
	if ("on" == status && typeof $("#nmsc_iframe_liga_gs_form_lab_enfermedades")[0].contentWindow.scRecreateSelect2 === "function") {
		$("#nmsc_iframe_liga_gs_form_lab_enfermedades")[0].contentWindow.scRecreateSelect2();
	}
}

function displayChange_field_acti_nombre(row, status) {
}

function displayChange_field_acti_cantidad(row, status) {
}

function displayChange_field_acti_frecuencia(row, status) {
}

function displayChange_field_acti_observaciones(row, status) {
}

function displayChange_field_boton_actividad(row, status) {
}

function displayChange_field_detalle_actividad(row, status) {
	if ("on" == status && typeof $("#nmsc_iframe_liga_gs_form_laboral_actividad")[0].contentWindow.scRecreateSelect2 === "function") {
		$("#nmsc_iframe_liga_gs_form_laboral_actividad")[0].contentWindow.scRecreateSelect2();
	}
}

function displayChange_field_habi_nombre(row, status) {
}

function displayChange_field_habi_cantidad(row, status) {
}

function displayChange_field_habi_frecuencia(row, status) {
}

function displayChange_field_habi_observaciones(row, status) {
}

function displayChange_field_boton_habitos(row, status) {
}

function displayChange_field_detalle_habitos(row, status) {
	if ("on" == status && typeof $("#nmsc_iframe_liga_gs_form_laboral_habitos")[0].contentWindow.scRecreateSelect2 === "function") {
		$("#nmsc_iframe_liga_gs_form_laboral_habitos")[0].contentWindow.scRecreateSelect2();
	}
}

function scRecreateSelect2() {
}
function scResetPagesDisplay() {
	$(".sc-form-page").show();
}

function scHidePage(pageNo) {
	$("#id_gs_form_consulta_laboral_form" + pageNo).hide();
}

function scCheckNoPageSelected() {
	if (!$(".sc-form-page").filter(".scTabActive").filter(":visible").length) {
		var inactiveTabs = $(".sc-form-page").filter(".scTabInactive").filter(":visible");
		if (inactiveTabs.length) {
			var tabNo = $(inactiveTabs[0]).attr("id").substr(32);
		}
	}
}
var sc_jq_calendar_value = {};

function scJQCalendarAdd(iSeqRow) {
  $("#id_sc_field_habi_fecha" + iSeqRow).datepicker({
    beforeShow: function(input, inst) {
      var $oField = $(this),
          aParts  = $oField.val().split(" "),
          sTime   = "";
      sc_jq_calendar_value["#id_sc_field_habi_fecha" + iSeqRow] = $oField.val();
    },
    onClose: function(dateText, inst) {
      do_ajax_gs_form_consulta_laboral_validate_habi_fecha(iSeqRow);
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
    dateFormat: "<?php echo $this->jqueryCalendarDtFormat("" . str_replace(array('/', 'aaaa', $_SESSION['scriptcase']['reg_conf']['date_sep']), array('', 'yyyy', ''), $this->field_config['habi_fecha']['date_format']) . "", "" . $_SESSION['scriptcase']['reg_conf']['date_sep'] . ""); ?>",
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
  $("#id_sc_field_enf_fecha" + iSeqRow).datepicker({
    beforeShow: function(input, inst) {
      var $oField = $(this),
          aParts  = $oField.val().split(" "),
          sTime   = "";
      sc_jq_calendar_value["#id_sc_field_enf_fecha" + iSeqRow] = $oField.val();
    },
    onClose: function(dateText, inst) {
      do_ajax_gs_form_consulta_laboral_validate_enf_fecha(iSeqRow);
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
    dateFormat: "<?php echo $this->jqueryCalendarDtFormat("" . str_replace(array('/', 'aaaa', $_SESSION['scriptcase']['reg_conf']['date_sep']), array('', 'yyyy', ''), $this->field_config['enf_fecha']['date_format']) . "", "" . $_SESSION['scriptcase']['reg_conf']['date_sep'] . ""); ?>",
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
                         $(t).html("<a href=\"javascript:nm_mostra_doc('0', '"+rs2+"', 'gs_form_consulta_laboral')\">"+$('#id_read_on_'+field+iSeqRow).text()+"</a>");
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
  scJQCalendarAdd(iLine);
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

