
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
  scEventControl_data["restricciones" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["plantilla" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["obs_restricciones" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["concepto_medico" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["concepto_otro" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["presunta_enfermedad" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["obs_presunta" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["secuelas_accidente" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["obs_secuelas" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["enfermedad_calificada" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["obs_calificada" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["enfermedad_comun" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["obs_comun" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["fecha_retiro" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["observaciones_concepto" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["requ_alturas" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["obs_alturas" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["requ_confinados" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["obs_confinados" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["requ_alimentos" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["obs_alimentos" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["dejar_fumar" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["obs_dejarfumar" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["habitos_saludables" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["obs_habitos" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["fortaleci_muscular" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["obs_fortaleci" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["control_peso" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["obs_controlpeso" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["acti_fisica" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["obs_acti" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["hacer_deporte" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["obs_deporte" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["dejar_alcohol" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["obs_alcohol" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["dieta" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["obs_dieta" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["manejo_medico" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["obs_manejo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["seguimiento_arp" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["obs_seguimiento" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["remision_eps" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["obs_remision" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["medias_antivarices" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["obs_medias" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["gafas_formuladas" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["obs_gafas" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["correccion_visual" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["obs_visual" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["visual_control" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["obs_visualcontrol" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["audio_control" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["obs_audiocontrol" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["espriometria_control" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["obs_espirometria" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["especialista" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["obs_especialista" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["uso_epp" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["obs_epp" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["sve_visual" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["obs_svevisual" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["sve_auditivo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["obs_sveauditivo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["sve_cardio" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["obs_cardio" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["pausa_activa" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["obs_pausa" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["sve_osteo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["obs_sveosteo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["doble_auditiva" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["obs_dobleauditiva" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["peso_mayor" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["obs_pesomayor" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["capacitacion" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["obs_capacitacion" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["revision_puesto" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["obs_puesto" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["reubicacion" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["obs_reubicacion" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["otros" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["obs_otros" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["plantilla_rec" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["recomendaciones" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["restricciones" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["restricciones" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["plantilla" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["plantilla" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["obs_restricciones" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["obs_restricciones" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["concepto_medico" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["concepto_medico" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["concepto_otro" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["concepto_otro" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["presunta_enfermedad" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["presunta_enfermedad" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["obs_presunta" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["obs_presunta" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["secuelas_accidente" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["secuelas_accidente" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["obs_secuelas" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["obs_secuelas" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["enfermedad_calificada" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["enfermedad_calificada" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["obs_calificada" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["obs_calificada" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["enfermedad_comun" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["enfermedad_comun" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["obs_comun" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["obs_comun" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["fecha_retiro" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["fecha_retiro" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["observaciones_concepto" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["observaciones_concepto" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["requ_alturas" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["requ_alturas" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["obs_alturas" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["obs_alturas" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["requ_confinados" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["requ_confinados" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["obs_confinados" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["obs_confinados" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["requ_alimentos" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["requ_alimentos" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["obs_alimentos" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["obs_alimentos" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["dejar_fumar" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["dejar_fumar" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["obs_dejarfumar" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["obs_dejarfumar" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["habitos_saludables" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["habitos_saludables" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["obs_habitos" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["obs_habitos" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["fortaleci_muscular" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["fortaleci_muscular" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["obs_fortaleci" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["obs_fortaleci" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["control_peso" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["control_peso" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["obs_controlpeso" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["obs_controlpeso" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["acti_fisica" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["acti_fisica" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["obs_acti" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["obs_acti" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["hacer_deporte" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["hacer_deporte" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["obs_deporte" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["obs_deporte" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["dejar_alcohol" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["dejar_alcohol" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["obs_alcohol" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["obs_alcohol" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["dieta" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["dieta" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["obs_dieta" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["obs_dieta" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["manejo_medico" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["manejo_medico" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["obs_manejo" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["obs_manejo" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["seguimiento_arp" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["seguimiento_arp" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["obs_seguimiento" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["obs_seguimiento" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["remision_eps" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["remision_eps" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["obs_remision" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["obs_remision" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["medias_antivarices" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["medias_antivarices" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["obs_medias" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["obs_medias" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["gafas_formuladas" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["gafas_formuladas" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["obs_gafas" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["obs_gafas" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["correccion_visual" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["correccion_visual" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["obs_visual" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["obs_visual" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["visual_control" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["visual_control" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["obs_visualcontrol" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["obs_visualcontrol" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["audio_control" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["audio_control" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["obs_audiocontrol" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["obs_audiocontrol" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["espriometria_control" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["espriometria_control" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["obs_espirometria" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["obs_espirometria" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["especialista" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["especialista" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["obs_especialista" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["obs_especialista" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["uso_epp" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["uso_epp" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["obs_epp" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["obs_epp" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["sve_visual" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["sve_visual" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["obs_svevisual" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["obs_svevisual" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["sve_auditivo" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["sve_auditivo" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["obs_sveauditivo" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["obs_sveauditivo" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["sve_cardio" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["sve_cardio" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["obs_cardio" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["obs_cardio" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["pausa_activa" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["pausa_activa" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["obs_pausa" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["obs_pausa" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["sve_osteo" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["sve_osteo" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["obs_sveosteo" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["obs_sveosteo" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["doble_auditiva" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["doble_auditiva" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["obs_dobleauditiva" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["obs_dobleauditiva" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["peso_mayor" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["peso_mayor" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["obs_pesomayor" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["obs_pesomayor" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["capacitacion" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["capacitacion" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["obs_capacitacion" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["obs_capacitacion" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["revision_puesto" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["revision_puesto" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["obs_puesto" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["obs_puesto" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["reubicacion" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["reubicacion" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["obs_reubicacion" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["obs_reubicacion" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["otros" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["otros" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["obs_otros" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["obs_otros" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["plantilla_rec" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["plantilla_rec" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["recomendaciones" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["recomendaciones" + iSeqRow]["change"]) {
    return true;
  }
  return false;
} // scEventControl_active

function scEventControl_onFocus(oField, iSeq) {
  var fieldId, fieldName;
  fieldId = $(oField).attr("id");
  fieldName = fieldId.substr(12);
  scEventControl_data[fieldName]["blur"] = true;
  if ("plantilla" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("plantilla_rec" + iSeq == fieldName) {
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
  $('#id_sc_field_id_concepto' + iSeqRow).bind('change', function() { sc_gs_form_concepto_laboral_id_concepto_onchange(this, iSeqRow) });
  $('#id_sc_field_consulta' + iSeqRow).bind('change', function() { sc_gs_form_concepto_laboral_consulta_onchange(this, iSeqRow) });
  $('#id_sc_field_control' + iSeqRow).bind('change', function() { sc_gs_form_concepto_laboral_control_onchange(this, iSeqRow) });
  $('#id_sc_field_restricciones' + iSeqRow).bind('blur', function() { sc_gs_form_concepto_laboral_restricciones_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_gs_form_concepto_laboral_restricciones_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_gs_form_concepto_laboral_restricciones_onfocus(this, iSeqRow) });
  $('#id_sc_field_obs_restricciones' + iSeqRow).bind('blur', function() { sc_gs_form_concepto_laboral_obs_restricciones_onblur(this, iSeqRow) })
                                               .bind('change', function() { sc_gs_form_concepto_laboral_obs_restricciones_onchange(this, iSeqRow) })
                                               .bind('focus', function() { sc_gs_form_concepto_laboral_obs_restricciones_onfocus(this, iSeqRow) });
  $('#id_sc_field_concepto_otro' + iSeqRow).bind('blur', function() { sc_gs_form_concepto_laboral_concepto_otro_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_gs_form_concepto_laboral_concepto_otro_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_gs_form_concepto_laboral_concepto_otro_onfocus(this, iSeqRow) });
  $('#id_sc_field_concepto_medico' + iSeqRow).bind('blur', function() { sc_gs_form_concepto_laboral_concepto_medico_onblur(this, iSeqRow) })
                                             .bind('change', function() { sc_gs_form_concepto_laboral_concepto_medico_onchange(this, iSeqRow) })
                                             .bind('focus', function() { sc_gs_form_concepto_laboral_concepto_medico_onfocus(this, iSeqRow) });
  $('#id_sc_field_observaciones_concepto' + iSeqRow).bind('blur', function() { sc_gs_form_concepto_laboral_observaciones_concepto_onblur(this, iSeqRow) })
                                                    .bind('change', function() { sc_gs_form_concepto_laboral_observaciones_concepto_onchange(this, iSeqRow) })
                                                    .bind('focus', function() { sc_gs_form_concepto_laboral_observaciones_concepto_onfocus(this, iSeqRow) });
  $('#id_sc_field_requ_alturas' + iSeqRow).bind('blur', function() { sc_gs_form_concepto_laboral_requ_alturas_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_gs_form_concepto_laboral_requ_alturas_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_gs_form_concepto_laboral_requ_alturas_onfocus(this, iSeqRow) });
  $('#id_sc_field_obs_alturas' + iSeqRow).bind('blur', function() { sc_gs_form_concepto_laboral_obs_alturas_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_gs_form_concepto_laboral_obs_alturas_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_gs_form_concepto_laboral_obs_alturas_onfocus(this, iSeqRow) });
  $('#id_sc_field_requ_confinados' + iSeqRow).bind('blur', function() { sc_gs_form_concepto_laboral_requ_confinados_onblur(this, iSeqRow) })
                                             .bind('change', function() { sc_gs_form_concepto_laboral_requ_confinados_onchange(this, iSeqRow) })
                                             .bind('focus', function() { sc_gs_form_concepto_laboral_requ_confinados_onfocus(this, iSeqRow) });
  $('#id_sc_field_obs_confinados' + iSeqRow).bind('blur', function() { sc_gs_form_concepto_laboral_obs_confinados_onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_gs_form_concepto_laboral_obs_confinados_onchange(this, iSeqRow) })
                                            .bind('focus', function() { sc_gs_form_concepto_laboral_obs_confinados_onfocus(this, iSeqRow) });
  $('#id_sc_field_requ_alimentos' + iSeqRow).bind('blur', function() { sc_gs_form_concepto_laboral_requ_alimentos_onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_gs_form_concepto_laboral_requ_alimentos_onchange(this, iSeqRow) })
                                            .bind('focus', function() { sc_gs_form_concepto_laboral_requ_alimentos_onfocus(this, iSeqRow) });
  $('#id_sc_field_obs_alimentos' + iSeqRow).bind('blur', function() { sc_gs_form_concepto_laboral_obs_alimentos_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_gs_form_concepto_laboral_obs_alimentos_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_gs_form_concepto_laboral_obs_alimentos_onfocus(this, iSeqRow) });
  $('#id_sc_field_dejar_fumar' + iSeqRow).bind('blur', function() { sc_gs_form_concepto_laboral_dejar_fumar_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_gs_form_concepto_laboral_dejar_fumar_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_gs_form_concepto_laboral_dejar_fumar_onfocus(this, iSeqRow) });
  $('#id_sc_field_obs_dejarfumar' + iSeqRow).bind('blur', function() { sc_gs_form_concepto_laboral_obs_dejarfumar_onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_gs_form_concepto_laboral_obs_dejarfumar_onchange(this, iSeqRow) })
                                            .bind('focus', function() { sc_gs_form_concepto_laboral_obs_dejarfumar_onfocus(this, iSeqRow) });
  $('#id_sc_field_habitos_saludables' + iSeqRow).bind('blur', function() { sc_gs_form_concepto_laboral_habitos_saludables_onblur(this, iSeqRow) })
                                                .bind('change', function() { sc_gs_form_concepto_laboral_habitos_saludables_onchange(this, iSeqRow) })
                                                .bind('focus', function() { sc_gs_form_concepto_laboral_habitos_saludables_onfocus(this, iSeqRow) });
  $('#id_sc_field_obs_habitos' + iSeqRow).bind('blur', function() { sc_gs_form_concepto_laboral_obs_habitos_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_gs_form_concepto_laboral_obs_habitos_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_gs_form_concepto_laboral_obs_habitos_onfocus(this, iSeqRow) });
  $('#id_sc_field_fortaleci_muscular' + iSeqRow).bind('blur', function() { sc_gs_form_concepto_laboral_fortaleci_muscular_onblur(this, iSeqRow) })
                                                .bind('change', function() { sc_gs_form_concepto_laboral_fortaleci_muscular_onchange(this, iSeqRow) })
                                                .bind('focus', function() { sc_gs_form_concepto_laboral_fortaleci_muscular_onfocus(this, iSeqRow) });
  $('#id_sc_field_obs_fortaleci' + iSeqRow).bind('blur', function() { sc_gs_form_concepto_laboral_obs_fortaleci_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_gs_form_concepto_laboral_obs_fortaleci_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_gs_form_concepto_laboral_obs_fortaleci_onfocus(this, iSeqRow) });
  $('#id_sc_field_control_peso' + iSeqRow).bind('blur', function() { sc_gs_form_concepto_laboral_control_peso_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_gs_form_concepto_laboral_control_peso_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_gs_form_concepto_laboral_control_peso_onfocus(this, iSeqRow) });
  $('#id_sc_field_obs_controlpeso' + iSeqRow).bind('blur', function() { sc_gs_form_concepto_laboral_obs_controlpeso_onblur(this, iSeqRow) })
                                             .bind('change', function() { sc_gs_form_concepto_laboral_obs_controlpeso_onchange(this, iSeqRow) })
                                             .bind('focus', function() { sc_gs_form_concepto_laboral_obs_controlpeso_onfocus(this, iSeqRow) });
  $('#id_sc_field_acti_fisica' + iSeqRow).bind('blur', function() { sc_gs_form_concepto_laboral_acti_fisica_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_gs_form_concepto_laboral_acti_fisica_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_gs_form_concepto_laboral_acti_fisica_onfocus(this, iSeqRow) });
  $('#id_sc_field_obs_acti' + iSeqRow).bind('blur', function() { sc_gs_form_concepto_laboral_obs_acti_onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_gs_form_concepto_laboral_obs_acti_onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_gs_form_concepto_laboral_obs_acti_onfocus(this, iSeqRow) });
  $('#id_sc_field_hacer_deporte' + iSeqRow).bind('blur', function() { sc_gs_form_concepto_laboral_hacer_deporte_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_gs_form_concepto_laboral_hacer_deporte_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_gs_form_concepto_laboral_hacer_deporte_onfocus(this, iSeqRow) });
  $('#id_sc_field_obs_deporte' + iSeqRow).bind('blur', function() { sc_gs_form_concepto_laboral_obs_deporte_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_gs_form_concepto_laboral_obs_deporte_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_gs_form_concepto_laboral_obs_deporte_onfocus(this, iSeqRow) });
  $('#id_sc_field_dejar_alcohol' + iSeqRow).bind('blur', function() { sc_gs_form_concepto_laboral_dejar_alcohol_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_gs_form_concepto_laboral_dejar_alcohol_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_gs_form_concepto_laboral_dejar_alcohol_onfocus(this, iSeqRow) });
  $('#id_sc_field_obs_alcohol' + iSeqRow).bind('blur', function() { sc_gs_form_concepto_laboral_obs_alcohol_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_gs_form_concepto_laboral_obs_alcohol_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_gs_form_concepto_laboral_obs_alcohol_onfocus(this, iSeqRow) });
  $('#id_sc_field_dieta' + iSeqRow).bind('blur', function() { sc_gs_form_concepto_laboral_dieta_onblur(this, iSeqRow) })
                                   .bind('change', function() { sc_gs_form_concepto_laboral_dieta_onchange(this, iSeqRow) })
                                   .bind('focus', function() { sc_gs_form_concepto_laboral_dieta_onfocus(this, iSeqRow) });
  $('#id_sc_field_obs_dieta' + iSeqRow).bind('blur', function() { sc_gs_form_concepto_laboral_obs_dieta_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_gs_form_concepto_laboral_obs_dieta_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_gs_form_concepto_laboral_obs_dieta_onfocus(this, iSeqRow) });
  $('#id_sc_field_manejo_medico' + iSeqRow).bind('blur', function() { sc_gs_form_concepto_laboral_manejo_medico_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_gs_form_concepto_laboral_manejo_medico_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_gs_form_concepto_laboral_manejo_medico_onfocus(this, iSeqRow) });
  $('#id_sc_field_obs_manejo' + iSeqRow).bind('blur', function() { sc_gs_form_concepto_laboral_obs_manejo_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_gs_form_concepto_laboral_obs_manejo_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_gs_form_concepto_laboral_obs_manejo_onfocus(this, iSeqRow) });
  $('#id_sc_field_seguimiento_arp' + iSeqRow).bind('blur', function() { sc_gs_form_concepto_laboral_seguimiento_arp_onblur(this, iSeqRow) })
                                             .bind('change', function() { sc_gs_form_concepto_laboral_seguimiento_arp_onchange(this, iSeqRow) })
                                             .bind('focus', function() { sc_gs_form_concepto_laboral_seguimiento_arp_onfocus(this, iSeqRow) });
  $('#id_sc_field_obs_seguimiento' + iSeqRow).bind('blur', function() { sc_gs_form_concepto_laboral_obs_seguimiento_onblur(this, iSeqRow) })
                                             .bind('change', function() { sc_gs_form_concepto_laboral_obs_seguimiento_onchange(this, iSeqRow) })
                                             .bind('focus', function() { sc_gs_form_concepto_laboral_obs_seguimiento_onfocus(this, iSeqRow) });
  $('#id_sc_field_remision_eps' + iSeqRow).bind('blur', function() { sc_gs_form_concepto_laboral_remision_eps_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_gs_form_concepto_laboral_remision_eps_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_gs_form_concepto_laboral_remision_eps_onfocus(this, iSeqRow) });
  $('#id_sc_field_obs_remision' + iSeqRow).bind('blur', function() { sc_gs_form_concepto_laboral_obs_remision_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_gs_form_concepto_laboral_obs_remision_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_gs_form_concepto_laboral_obs_remision_onfocus(this, iSeqRow) });
  $('#id_sc_field_medias_antivarices' + iSeqRow).bind('blur', function() { sc_gs_form_concepto_laboral_medias_antivarices_onblur(this, iSeqRow) })
                                                .bind('change', function() { sc_gs_form_concepto_laboral_medias_antivarices_onchange(this, iSeqRow) })
                                                .bind('focus', function() { sc_gs_form_concepto_laboral_medias_antivarices_onfocus(this, iSeqRow) });
  $('#id_sc_field_obs_medias' + iSeqRow).bind('blur', function() { sc_gs_form_concepto_laboral_obs_medias_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_gs_form_concepto_laboral_obs_medias_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_gs_form_concepto_laboral_obs_medias_onfocus(this, iSeqRow) });
  $('#id_sc_field_gafas_formuladas' + iSeqRow).bind('blur', function() { sc_gs_form_concepto_laboral_gafas_formuladas_onblur(this, iSeqRow) })
                                              .bind('change', function() { sc_gs_form_concepto_laboral_gafas_formuladas_onchange(this, iSeqRow) })
                                              .bind('focus', function() { sc_gs_form_concepto_laboral_gafas_formuladas_onfocus(this, iSeqRow) });
  $('#id_sc_field_obs_gafas' + iSeqRow).bind('blur', function() { sc_gs_form_concepto_laboral_obs_gafas_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_gs_form_concepto_laboral_obs_gafas_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_gs_form_concepto_laboral_obs_gafas_onfocus(this, iSeqRow) });
  $('#id_sc_field_correccion_visual' + iSeqRow).bind('blur', function() { sc_gs_form_concepto_laboral_correccion_visual_onblur(this, iSeqRow) })
                                               .bind('change', function() { sc_gs_form_concepto_laboral_correccion_visual_onchange(this, iSeqRow) })
                                               .bind('focus', function() { sc_gs_form_concepto_laboral_correccion_visual_onfocus(this, iSeqRow) });
  $('#id_sc_field_obs_visual' + iSeqRow).bind('blur', function() { sc_gs_form_concepto_laboral_obs_visual_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_gs_form_concepto_laboral_obs_visual_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_gs_form_concepto_laboral_obs_visual_onfocus(this, iSeqRow) });
  $('#id_sc_field_visual_control' + iSeqRow).bind('blur', function() { sc_gs_form_concepto_laboral_visual_control_onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_gs_form_concepto_laboral_visual_control_onchange(this, iSeqRow) })
                                            .bind('focus', function() { sc_gs_form_concepto_laboral_visual_control_onfocus(this, iSeqRow) });
  $('#id_sc_field_obs_visualcontrol' + iSeqRow).bind('blur', function() { sc_gs_form_concepto_laboral_obs_visualcontrol_onblur(this, iSeqRow) })
                                               .bind('change', function() { sc_gs_form_concepto_laboral_obs_visualcontrol_onchange(this, iSeqRow) })
                                               .bind('focus', function() { sc_gs_form_concepto_laboral_obs_visualcontrol_onfocus(this, iSeqRow) });
  $('#id_sc_field_audio_control' + iSeqRow).bind('blur', function() { sc_gs_form_concepto_laboral_audio_control_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_gs_form_concepto_laboral_audio_control_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_gs_form_concepto_laboral_audio_control_onfocus(this, iSeqRow) });
  $('#id_sc_field_obs_audiocontrol' + iSeqRow).bind('blur', function() { sc_gs_form_concepto_laboral_obs_audiocontrol_onblur(this, iSeqRow) })
                                              .bind('change', function() { sc_gs_form_concepto_laboral_obs_audiocontrol_onchange(this, iSeqRow) })
                                              .bind('focus', function() { sc_gs_form_concepto_laboral_obs_audiocontrol_onfocus(this, iSeqRow) });
  $('#id_sc_field_espriometria_control' + iSeqRow).bind('blur', function() { sc_gs_form_concepto_laboral_espriometria_control_onblur(this, iSeqRow) })
                                                  .bind('change', function() { sc_gs_form_concepto_laboral_espriometria_control_onchange(this, iSeqRow) })
                                                  .bind('focus', function() { sc_gs_form_concepto_laboral_espriometria_control_onfocus(this, iSeqRow) });
  $('#id_sc_field_obs_espirometria' + iSeqRow).bind('blur', function() { sc_gs_form_concepto_laboral_obs_espirometria_onblur(this, iSeqRow) })
                                              .bind('change', function() { sc_gs_form_concepto_laboral_obs_espirometria_onchange(this, iSeqRow) })
                                              .bind('focus', function() { sc_gs_form_concepto_laboral_obs_espirometria_onfocus(this, iSeqRow) });
  $('#id_sc_field_especialista' + iSeqRow).bind('blur', function() { sc_gs_form_concepto_laboral_especialista_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_gs_form_concepto_laboral_especialista_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_gs_form_concepto_laboral_especialista_onfocus(this, iSeqRow) });
  $('#id_sc_field_obs_especialista' + iSeqRow).bind('blur', function() { sc_gs_form_concepto_laboral_obs_especialista_onblur(this, iSeqRow) })
                                              .bind('change', function() { sc_gs_form_concepto_laboral_obs_especialista_onchange(this, iSeqRow) })
                                              .bind('focus', function() { sc_gs_form_concepto_laboral_obs_especialista_onfocus(this, iSeqRow) });
  $('#id_sc_field_uso_epp' + iSeqRow).bind('blur', function() { sc_gs_form_concepto_laboral_uso_epp_onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_gs_form_concepto_laboral_uso_epp_onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_gs_form_concepto_laboral_uso_epp_onfocus(this, iSeqRow) });
  $('#id_sc_field_obs_epp' + iSeqRow).bind('blur', function() { sc_gs_form_concepto_laboral_obs_epp_onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_gs_form_concepto_laboral_obs_epp_onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_gs_form_concepto_laboral_obs_epp_onfocus(this, iSeqRow) });
  $('#id_sc_field_sve_visual' + iSeqRow).bind('blur', function() { sc_gs_form_concepto_laboral_sve_visual_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_gs_form_concepto_laboral_sve_visual_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_gs_form_concepto_laboral_sve_visual_onfocus(this, iSeqRow) });
  $('#id_sc_field_obs_svevisual' + iSeqRow).bind('blur', function() { sc_gs_form_concepto_laboral_obs_svevisual_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_gs_form_concepto_laboral_obs_svevisual_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_gs_form_concepto_laboral_obs_svevisual_onfocus(this, iSeqRow) });
  $('#id_sc_field_sve_cardio' + iSeqRow).bind('blur', function() { sc_gs_form_concepto_laboral_sve_cardio_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_gs_form_concepto_laboral_sve_cardio_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_gs_form_concepto_laboral_sve_cardio_onfocus(this, iSeqRow) });
  $('#id_sc_field_obs_cardio' + iSeqRow).bind('blur', function() { sc_gs_form_concepto_laboral_obs_cardio_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_gs_form_concepto_laboral_obs_cardio_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_gs_form_concepto_laboral_obs_cardio_onfocus(this, iSeqRow) });
  $('#id_sc_field_pausa_activa' + iSeqRow).bind('blur', function() { sc_gs_form_concepto_laboral_pausa_activa_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_gs_form_concepto_laboral_pausa_activa_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_gs_form_concepto_laboral_pausa_activa_onfocus(this, iSeqRow) });
  $('#id_sc_field_obs_pausa' + iSeqRow).bind('blur', function() { sc_gs_form_concepto_laboral_obs_pausa_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_gs_form_concepto_laboral_obs_pausa_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_gs_form_concepto_laboral_obs_pausa_onfocus(this, iSeqRow) });
  $('#id_sc_field_sve_osteo' + iSeqRow).bind('blur', function() { sc_gs_form_concepto_laboral_sve_osteo_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_gs_form_concepto_laboral_sve_osteo_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_gs_form_concepto_laboral_sve_osteo_onfocus(this, iSeqRow) });
  $('#id_sc_field_obs_sveosteo' + iSeqRow).bind('blur', function() { sc_gs_form_concepto_laboral_obs_sveosteo_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_gs_form_concepto_laboral_obs_sveosteo_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_gs_form_concepto_laboral_obs_sveosteo_onfocus(this, iSeqRow) });
  $('#id_sc_field_doble_auditiva' + iSeqRow).bind('blur', function() { sc_gs_form_concepto_laboral_doble_auditiva_onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_gs_form_concepto_laboral_doble_auditiva_onchange(this, iSeqRow) })
                                            .bind('focus', function() { sc_gs_form_concepto_laboral_doble_auditiva_onfocus(this, iSeqRow) });
  $('#id_sc_field_obs_dobleauditiva' + iSeqRow).bind('blur', function() { sc_gs_form_concepto_laboral_obs_dobleauditiva_onblur(this, iSeqRow) })
                                               .bind('change', function() { sc_gs_form_concepto_laboral_obs_dobleauditiva_onchange(this, iSeqRow) })
                                               .bind('focus', function() { sc_gs_form_concepto_laboral_obs_dobleauditiva_onfocus(this, iSeqRow) });
  $('#id_sc_field_peso_mayor' + iSeqRow).bind('blur', function() { sc_gs_form_concepto_laboral_peso_mayor_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_gs_form_concepto_laboral_peso_mayor_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_gs_form_concepto_laboral_peso_mayor_onfocus(this, iSeqRow) });
  $('#id_sc_field_obs_pesomayor' + iSeqRow).bind('blur', function() { sc_gs_form_concepto_laboral_obs_pesomayor_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_gs_form_concepto_laboral_obs_pesomayor_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_gs_form_concepto_laboral_obs_pesomayor_onfocus(this, iSeqRow) });
  $('#id_sc_field_capacitacion' + iSeqRow).bind('blur', function() { sc_gs_form_concepto_laboral_capacitacion_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_gs_form_concepto_laboral_capacitacion_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_gs_form_concepto_laboral_capacitacion_onfocus(this, iSeqRow) });
  $('#id_sc_field_obs_capacitacion' + iSeqRow).bind('blur', function() { sc_gs_form_concepto_laboral_obs_capacitacion_onblur(this, iSeqRow) })
                                              .bind('change', function() { sc_gs_form_concepto_laboral_obs_capacitacion_onchange(this, iSeqRow) })
                                              .bind('focus', function() { sc_gs_form_concepto_laboral_obs_capacitacion_onfocus(this, iSeqRow) });
  $('#id_sc_field_revision_puesto' + iSeqRow).bind('blur', function() { sc_gs_form_concepto_laboral_revision_puesto_onblur(this, iSeqRow) })
                                             .bind('change', function() { sc_gs_form_concepto_laboral_revision_puesto_onchange(this, iSeqRow) })
                                             .bind('focus', function() { sc_gs_form_concepto_laboral_revision_puesto_onfocus(this, iSeqRow) });
  $('#id_sc_field_obs_puesto' + iSeqRow).bind('blur', function() { sc_gs_form_concepto_laboral_obs_puesto_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_gs_form_concepto_laboral_obs_puesto_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_gs_form_concepto_laboral_obs_puesto_onfocus(this, iSeqRow) });
  $('#id_sc_field_reubicacion' + iSeqRow).bind('blur', function() { sc_gs_form_concepto_laboral_reubicacion_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_gs_form_concepto_laboral_reubicacion_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_gs_form_concepto_laboral_reubicacion_onfocus(this, iSeqRow) });
  $('#id_sc_field_obs_reubicacion' + iSeqRow).bind('blur', function() { sc_gs_form_concepto_laboral_obs_reubicacion_onblur(this, iSeqRow) })
                                             .bind('change', function() { sc_gs_form_concepto_laboral_obs_reubicacion_onchange(this, iSeqRow) })
                                             .bind('focus', function() { sc_gs_form_concepto_laboral_obs_reubicacion_onfocus(this, iSeqRow) });
  $('#id_sc_field_sve_auditivo' + iSeqRow).bind('blur', function() { sc_gs_form_concepto_laboral_sve_auditivo_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_gs_form_concepto_laboral_sve_auditivo_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_gs_form_concepto_laboral_sve_auditivo_onfocus(this, iSeqRow) });
  $('#id_sc_field_obs_sveauditivo' + iSeqRow).bind('blur', function() { sc_gs_form_concepto_laboral_obs_sveauditivo_onblur(this, iSeqRow) })
                                             .bind('change', function() { sc_gs_form_concepto_laboral_obs_sveauditivo_onchange(this, iSeqRow) })
                                             .bind('focus', function() { sc_gs_form_concepto_laboral_obs_sveauditivo_onfocus(this, iSeqRow) });
  $('#id_sc_field_otros' + iSeqRow).bind('blur', function() { sc_gs_form_concepto_laboral_otros_onblur(this, iSeqRow) })
                                   .bind('change', function() { sc_gs_form_concepto_laboral_otros_onchange(this, iSeqRow) })
                                   .bind('focus', function() { sc_gs_form_concepto_laboral_otros_onfocus(this, iSeqRow) });
  $('#id_sc_field_obs_otros' + iSeqRow).bind('blur', function() { sc_gs_form_concepto_laboral_obs_otros_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_gs_form_concepto_laboral_obs_otros_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_gs_form_concepto_laboral_obs_otros_onfocus(this, iSeqRow) });
  $('#id_sc_field_fecha_retiro' + iSeqRow).bind('blur', function() { sc_gs_form_concepto_laboral_fecha_retiro_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_gs_form_concepto_laboral_fecha_retiro_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_gs_form_concepto_laboral_fecha_retiro_onfocus(this, iSeqRow) });
  $('#id_sc_field_presunta_enfermedad' + iSeqRow).bind('blur', function() { sc_gs_form_concepto_laboral_presunta_enfermedad_onblur(this, iSeqRow) })
                                                 .bind('change', function() { sc_gs_form_concepto_laboral_presunta_enfermedad_onchange(this, iSeqRow) })
                                                 .bind('focus', function() { sc_gs_form_concepto_laboral_presunta_enfermedad_onfocus(this, iSeqRow) });
  $('#id_sc_field_obs_presunta' + iSeqRow).bind('blur', function() { sc_gs_form_concepto_laboral_obs_presunta_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_gs_form_concepto_laboral_obs_presunta_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_gs_form_concepto_laboral_obs_presunta_onfocus(this, iSeqRow) });
  $('#id_sc_field_secuelas_accidente' + iSeqRow).bind('blur', function() { sc_gs_form_concepto_laboral_secuelas_accidente_onblur(this, iSeqRow) })
                                                .bind('change', function() { sc_gs_form_concepto_laboral_secuelas_accidente_onchange(this, iSeqRow) })
                                                .bind('focus', function() { sc_gs_form_concepto_laboral_secuelas_accidente_onfocus(this, iSeqRow) });
  $('#id_sc_field_obs_secuelas' + iSeqRow).bind('blur', function() { sc_gs_form_concepto_laboral_obs_secuelas_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_gs_form_concepto_laboral_obs_secuelas_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_gs_form_concepto_laboral_obs_secuelas_onfocus(this, iSeqRow) });
  $('#id_sc_field_enfermedad_calificada' + iSeqRow).bind('blur', function() { sc_gs_form_concepto_laboral_enfermedad_calificada_onblur(this, iSeqRow) })
                                                   .bind('change', function() { sc_gs_form_concepto_laboral_enfermedad_calificada_onchange(this, iSeqRow) })
                                                   .bind('focus', function() { sc_gs_form_concepto_laboral_enfermedad_calificada_onfocus(this, iSeqRow) });
  $('#id_sc_field_obs_calificada' + iSeqRow).bind('blur', function() { sc_gs_form_concepto_laboral_obs_calificada_onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_gs_form_concepto_laboral_obs_calificada_onchange(this, iSeqRow) })
                                            .bind('focus', function() { sc_gs_form_concepto_laboral_obs_calificada_onfocus(this, iSeqRow) });
  $('#id_sc_field_enfermedad_comun' + iSeqRow).bind('blur', function() { sc_gs_form_concepto_laboral_enfermedad_comun_onblur(this, iSeqRow) })
                                              .bind('change', function() { sc_gs_form_concepto_laboral_enfermedad_comun_onchange(this, iSeqRow) })
                                              .bind('focus', function() { sc_gs_form_concepto_laboral_enfermedad_comun_onfocus(this, iSeqRow) });
  $('#id_sc_field_obs_comun' + iSeqRow).bind('blur', function() { sc_gs_form_concepto_laboral_obs_comun_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_gs_form_concepto_laboral_obs_comun_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_gs_form_concepto_laboral_obs_comun_onfocus(this, iSeqRow) });
  $('#id_sc_field_recomendaciones' + iSeqRow).bind('blur', function() { sc_gs_form_concepto_laboral_recomendaciones_onblur(this, iSeqRow) })
                                             .bind('change', function() { sc_gs_form_concepto_laboral_recomendaciones_onchange(this, iSeqRow) })
                                             .bind('focus', function() { sc_gs_form_concepto_laboral_recomendaciones_onfocus(this, iSeqRow) });
  $('#id_sc_field_plantilla' + iSeqRow).bind('blur', function() { sc_gs_form_concepto_laboral_plantilla_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_gs_form_concepto_laboral_plantilla_onchange(this, iSeqRow) })
                                       .bind('click', function() { sc_gs_form_concepto_laboral_plantilla_onclick(this, iSeqRow) })
                                       .bind('focus', function() { sc_gs_form_concepto_laboral_plantilla_onfocus(this, iSeqRow) });
  $('#id_sc_field_plantilla_rec' + iSeqRow).bind('blur', function() { sc_gs_form_concepto_laboral_plantilla_rec_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_gs_form_concepto_laboral_plantilla_rec_onchange(this, iSeqRow) })
                                           .bind('click', function() { sc_gs_form_concepto_laboral_plantilla_rec_onclick(this, iSeqRow) })
                                           .bind('focus', function() { sc_gs_form_concepto_laboral_plantilla_rec_onfocus(this, iSeqRow) });
  $('.sc-ui-radio-restricciones' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-radio-concepto_medico' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-radio-presunta_enfermedad' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-radio-secuelas_accidente' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-radio-enfermedad_calificada' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-radio-enfermedad_comun' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-radio-requ_alturas' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-radio-requ_confinados' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-radio-requ_alimentos' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-checkbox-dejar_fumar' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-checkbox-habitos_saludables' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-checkbox-fortaleci_muscular' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-checkbox-control_peso' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-checkbox-acti_fisica' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-checkbox-hacer_deporte' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-checkbox-dejar_alcohol' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-checkbox-dieta' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-checkbox-manejo_medico' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-checkbox-seguimiento_arp' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-checkbox-remision_eps' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-checkbox-medias_antivarices' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-checkbox-gafas_formuladas' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-checkbox-correccion_visual' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-checkbox-visual_control' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-checkbox-audio_control' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-checkbox-espriometria_control' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-checkbox-especialista' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-checkbox-uso_epp' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-checkbox-sve_visual' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-checkbox-sve_auditivo' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-checkbox-sve_cardio' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-checkbox-pausa_activa' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-checkbox-sve_osteo' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-checkbox-doble_auditiva' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-checkbox-peso_mayor' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-checkbox-capacitacion' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-checkbox-revision_puesto' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-checkbox-reubicacion' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-checkbox-otros' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
} // scJQEventsAdd

function sc_gs_form_concepto_laboral_id_concepto_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_concepto_laboral_consulta_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_concepto_laboral_control_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_concepto_laboral_restricciones_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_concepto_laboral_validate_restricciones();
  scCssBlur(oThis);
}

function sc_gs_form_concepto_laboral_restricciones_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_concepto_laboral_restricciones_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_concepto_laboral_obs_restricciones_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_concepto_laboral_validate_obs_restricciones();
  scCssBlur(oThis);
}

function sc_gs_form_concepto_laboral_obs_restricciones_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_concepto_laboral_obs_restricciones_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_concepto_laboral_concepto_otro_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_concepto_laboral_validate_concepto_otro();
  scCssBlur(oThis);
}

function sc_gs_form_concepto_laboral_concepto_otro_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_concepto_laboral_concepto_otro_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_concepto_laboral_concepto_medico_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_concepto_laboral_validate_concepto_medico();
  scCssBlur(oThis);
}

function sc_gs_form_concepto_laboral_concepto_medico_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_concepto_laboral_concepto_medico_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_concepto_laboral_observaciones_concepto_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_concepto_laboral_validate_observaciones_concepto();
  scCssBlur(oThis);
}

function sc_gs_form_concepto_laboral_observaciones_concepto_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_concepto_laboral_observaciones_concepto_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_concepto_laboral_requ_alturas_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_concepto_laboral_validate_requ_alturas();
  scCssBlur(oThis);
}

function sc_gs_form_concepto_laboral_requ_alturas_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_concepto_laboral_requ_alturas_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_concepto_laboral_obs_alturas_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_concepto_laboral_validate_obs_alturas();
  scCssBlur(oThis);
}

function sc_gs_form_concepto_laboral_obs_alturas_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_concepto_laboral_obs_alturas_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_concepto_laboral_requ_confinados_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_concepto_laboral_validate_requ_confinados();
  scCssBlur(oThis);
}

function sc_gs_form_concepto_laboral_requ_confinados_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_concepto_laboral_requ_confinados_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_concepto_laboral_obs_confinados_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_concepto_laboral_validate_obs_confinados();
  scCssBlur(oThis);
}

function sc_gs_form_concepto_laboral_obs_confinados_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_concepto_laboral_obs_confinados_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_concepto_laboral_requ_alimentos_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_concepto_laboral_validate_requ_alimentos();
  scCssBlur(oThis);
}

function sc_gs_form_concepto_laboral_requ_alimentos_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_concepto_laboral_requ_alimentos_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_concepto_laboral_obs_alimentos_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_concepto_laboral_validate_obs_alimentos();
  scCssBlur(oThis);
}

function sc_gs_form_concepto_laboral_obs_alimentos_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_concepto_laboral_obs_alimentos_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_concepto_laboral_dejar_fumar_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_concepto_laboral_validate_dejar_fumar();
  scCssBlur(oThis);
}

function sc_gs_form_concepto_laboral_dejar_fumar_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_concepto_laboral_dejar_fumar_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_concepto_laboral_obs_dejarfumar_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_concepto_laboral_validate_obs_dejarfumar();
  scCssBlur(oThis);
}

function sc_gs_form_concepto_laboral_obs_dejarfumar_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_concepto_laboral_obs_dejarfumar_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_concepto_laboral_habitos_saludables_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_concepto_laboral_validate_habitos_saludables();
  scCssBlur(oThis);
}

function sc_gs_form_concepto_laboral_habitos_saludables_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_concepto_laboral_habitos_saludables_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_concepto_laboral_obs_habitos_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_concepto_laboral_validate_obs_habitos();
  scCssBlur(oThis);
}

function sc_gs_form_concepto_laboral_obs_habitos_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_concepto_laboral_obs_habitos_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_concepto_laboral_fortaleci_muscular_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_concepto_laboral_validate_fortaleci_muscular();
  scCssBlur(oThis);
}

function sc_gs_form_concepto_laboral_fortaleci_muscular_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_concepto_laboral_fortaleci_muscular_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_concepto_laboral_obs_fortaleci_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_concepto_laboral_validate_obs_fortaleci();
  scCssBlur(oThis);
}

function sc_gs_form_concepto_laboral_obs_fortaleci_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_concepto_laboral_obs_fortaleci_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_concepto_laboral_control_peso_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_concepto_laboral_validate_control_peso();
  scCssBlur(oThis);
}

function sc_gs_form_concepto_laboral_control_peso_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_concepto_laboral_control_peso_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_concepto_laboral_obs_controlpeso_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_concepto_laboral_validate_obs_controlpeso();
  scCssBlur(oThis);
}

function sc_gs_form_concepto_laboral_obs_controlpeso_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_concepto_laboral_obs_controlpeso_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_concepto_laboral_acti_fisica_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_concepto_laboral_validate_acti_fisica();
  scCssBlur(oThis);
}

function sc_gs_form_concepto_laboral_acti_fisica_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_concepto_laboral_acti_fisica_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_concepto_laboral_obs_acti_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_concepto_laboral_validate_obs_acti();
  scCssBlur(oThis);
}

function sc_gs_form_concepto_laboral_obs_acti_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_concepto_laboral_obs_acti_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_concepto_laboral_hacer_deporte_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_concepto_laboral_validate_hacer_deporte();
  scCssBlur(oThis);
}

function sc_gs_form_concepto_laboral_hacer_deporte_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_concepto_laboral_hacer_deporte_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_concepto_laboral_obs_deporte_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_concepto_laboral_validate_obs_deporte();
  scCssBlur(oThis);
}

function sc_gs_form_concepto_laboral_obs_deporte_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_concepto_laboral_obs_deporte_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_concepto_laboral_dejar_alcohol_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_concepto_laboral_validate_dejar_alcohol();
  scCssBlur(oThis);
}

function sc_gs_form_concepto_laboral_dejar_alcohol_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_concepto_laboral_dejar_alcohol_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_concepto_laboral_obs_alcohol_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_concepto_laboral_validate_obs_alcohol();
  scCssBlur(oThis);
}

function sc_gs_form_concepto_laboral_obs_alcohol_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_concepto_laboral_obs_alcohol_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_concepto_laboral_dieta_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_concepto_laboral_validate_dieta();
  scCssBlur(oThis);
}

function sc_gs_form_concepto_laboral_dieta_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_concepto_laboral_dieta_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_concepto_laboral_obs_dieta_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_concepto_laboral_validate_obs_dieta();
  scCssBlur(oThis);
}

function sc_gs_form_concepto_laboral_obs_dieta_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_concepto_laboral_obs_dieta_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_concepto_laboral_manejo_medico_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_concepto_laboral_validate_manejo_medico();
  scCssBlur(oThis);
}

function sc_gs_form_concepto_laboral_manejo_medico_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_concepto_laboral_manejo_medico_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_concepto_laboral_obs_manejo_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_concepto_laboral_validate_obs_manejo();
  scCssBlur(oThis);
}

function sc_gs_form_concepto_laboral_obs_manejo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_concepto_laboral_obs_manejo_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_concepto_laboral_seguimiento_arp_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_concepto_laboral_validate_seguimiento_arp();
  scCssBlur(oThis);
}

function sc_gs_form_concepto_laboral_seguimiento_arp_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_concepto_laboral_seguimiento_arp_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_concepto_laboral_obs_seguimiento_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_concepto_laboral_validate_obs_seguimiento();
  scCssBlur(oThis);
}

function sc_gs_form_concepto_laboral_obs_seguimiento_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_concepto_laboral_obs_seguimiento_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_concepto_laboral_remision_eps_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_concepto_laboral_validate_remision_eps();
  scCssBlur(oThis);
}

function sc_gs_form_concepto_laboral_remision_eps_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_concepto_laboral_remision_eps_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_concepto_laboral_obs_remision_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_concepto_laboral_validate_obs_remision();
  scCssBlur(oThis);
}

function sc_gs_form_concepto_laboral_obs_remision_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_concepto_laboral_obs_remision_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_concepto_laboral_medias_antivarices_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_concepto_laboral_validate_medias_antivarices();
  scCssBlur(oThis);
}

function sc_gs_form_concepto_laboral_medias_antivarices_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_concepto_laboral_medias_antivarices_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_concepto_laboral_obs_medias_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_concepto_laboral_validate_obs_medias();
  scCssBlur(oThis);
}

function sc_gs_form_concepto_laboral_obs_medias_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_concepto_laboral_obs_medias_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_concepto_laboral_gafas_formuladas_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_concepto_laboral_validate_gafas_formuladas();
  scCssBlur(oThis);
}

function sc_gs_form_concepto_laboral_gafas_formuladas_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_concepto_laboral_gafas_formuladas_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_concepto_laboral_obs_gafas_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_concepto_laboral_validate_obs_gafas();
  scCssBlur(oThis);
}

function sc_gs_form_concepto_laboral_obs_gafas_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_concepto_laboral_obs_gafas_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_concepto_laboral_correccion_visual_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_concepto_laboral_validate_correccion_visual();
  scCssBlur(oThis);
}

function sc_gs_form_concepto_laboral_correccion_visual_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_concepto_laboral_correccion_visual_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_concepto_laboral_obs_visual_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_concepto_laboral_validate_obs_visual();
  scCssBlur(oThis);
}

function sc_gs_form_concepto_laboral_obs_visual_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_concepto_laboral_obs_visual_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_concepto_laboral_visual_control_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_concepto_laboral_validate_visual_control();
  scCssBlur(oThis);
}

function sc_gs_form_concepto_laboral_visual_control_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_concepto_laboral_visual_control_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_concepto_laboral_obs_visualcontrol_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_concepto_laboral_validate_obs_visualcontrol();
  scCssBlur(oThis);
}

function sc_gs_form_concepto_laboral_obs_visualcontrol_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_concepto_laboral_obs_visualcontrol_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_concepto_laboral_audio_control_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_concepto_laboral_validate_audio_control();
  scCssBlur(oThis);
}

function sc_gs_form_concepto_laboral_audio_control_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_concepto_laboral_audio_control_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_concepto_laboral_obs_audiocontrol_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_concepto_laboral_validate_obs_audiocontrol();
  scCssBlur(oThis);
}

function sc_gs_form_concepto_laboral_obs_audiocontrol_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_concepto_laboral_obs_audiocontrol_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_concepto_laboral_espriometria_control_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_concepto_laboral_validate_espriometria_control();
  scCssBlur(oThis);
}

function sc_gs_form_concepto_laboral_espriometria_control_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_concepto_laboral_espriometria_control_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_concepto_laboral_obs_espirometria_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_concepto_laboral_validate_obs_espirometria();
  scCssBlur(oThis);
}

function sc_gs_form_concepto_laboral_obs_espirometria_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_concepto_laboral_obs_espirometria_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_concepto_laboral_especialista_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_concepto_laboral_validate_especialista();
  scCssBlur(oThis);
}

function sc_gs_form_concepto_laboral_especialista_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_concepto_laboral_especialista_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_concepto_laboral_obs_especialista_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_concepto_laboral_validate_obs_especialista();
  scCssBlur(oThis);
}

function sc_gs_form_concepto_laboral_obs_especialista_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_concepto_laboral_obs_especialista_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_concepto_laboral_uso_epp_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_concepto_laboral_validate_uso_epp();
  scCssBlur(oThis);
}

function sc_gs_form_concepto_laboral_uso_epp_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_concepto_laboral_uso_epp_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_concepto_laboral_obs_epp_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_concepto_laboral_validate_obs_epp();
  scCssBlur(oThis);
}

function sc_gs_form_concepto_laboral_obs_epp_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_concepto_laboral_obs_epp_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_concepto_laboral_sve_visual_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_concepto_laboral_validate_sve_visual();
  scCssBlur(oThis);
}

function sc_gs_form_concepto_laboral_sve_visual_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_concepto_laboral_sve_visual_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_concepto_laboral_obs_svevisual_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_concepto_laboral_validate_obs_svevisual();
  scCssBlur(oThis);
}

function sc_gs_form_concepto_laboral_obs_svevisual_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_concepto_laboral_obs_svevisual_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_concepto_laboral_sve_cardio_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_concepto_laboral_validate_sve_cardio();
  scCssBlur(oThis);
}

function sc_gs_form_concepto_laboral_sve_cardio_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_concepto_laboral_sve_cardio_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_concepto_laboral_obs_cardio_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_concepto_laboral_validate_obs_cardio();
  scCssBlur(oThis);
}

function sc_gs_form_concepto_laboral_obs_cardio_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_concepto_laboral_obs_cardio_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_concepto_laboral_pausa_activa_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_concepto_laboral_validate_pausa_activa();
  scCssBlur(oThis);
}

function sc_gs_form_concepto_laboral_pausa_activa_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_concepto_laboral_pausa_activa_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_concepto_laboral_obs_pausa_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_concepto_laboral_validate_obs_pausa();
  scCssBlur(oThis);
}

function sc_gs_form_concepto_laboral_obs_pausa_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_concepto_laboral_obs_pausa_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_concepto_laboral_sve_osteo_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_concepto_laboral_validate_sve_osteo();
  scCssBlur(oThis);
}

function sc_gs_form_concepto_laboral_sve_osteo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_concepto_laboral_sve_osteo_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_concepto_laboral_obs_sveosteo_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_concepto_laboral_validate_obs_sveosteo();
  scCssBlur(oThis);
}

function sc_gs_form_concepto_laboral_obs_sveosteo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_concepto_laboral_obs_sveosteo_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_concepto_laboral_doble_auditiva_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_concepto_laboral_validate_doble_auditiva();
  scCssBlur(oThis);
}

function sc_gs_form_concepto_laboral_doble_auditiva_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_concepto_laboral_doble_auditiva_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_concepto_laboral_obs_dobleauditiva_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_concepto_laboral_validate_obs_dobleauditiva();
  scCssBlur(oThis);
}

function sc_gs_form_concepto_laboral_obs_dobleauditiva_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_concepto_laboral_obs_dobleauditiva_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_concepto_laboral_peso_mayor_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_concepto_laboral_validate_peso_mayor();
  scCssBlur(oThis);
}

function sc_gs_form_concepto_laboral_peso_mayor_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_concepto_laboral_peso_mayor_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_concepto_laboral_obs_pesomayor_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_concepto_laboral_validate_obs_pesomayor();
  scCssBlur(oThis);
}

function sc_gs_form_concepto_laboral_obs_pesomayor_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_concepto_laboral_obs_pesomayor_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_concepto_laboral_capacitacion_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_concepto_laboral_validate_capacitacion();
  scCssBlur(oThis);
}

function sc_gs_form_concepto_laboral_capacitacion_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_concepto_laboral_capacitacion_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_concepto_laboral_obs_capacitacion_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_concepto_laboral_validate_obs_capacitacion();
  scCssBlur(oThis);
}

function sc_gs_form_concepto_laboral_obs_capacitacion_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_concepto_laboral_obs_capacitacion_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_concepto_laboral_revision_puesto_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_concepto_laboral_validate_revision_puesto();
  scCssBlur(oThis);
}

function sc_gs_form_concepto_laboral_revision_puesto_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_concepto_laboral_revision_puesto_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_concepto_laboral_obs_puesto_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_concepto_laboral_validate_obs_puesto();
  scCssBlur(oThis);
}

function sc_gs_form_concepto_laboral_obs_puesto_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_concepto_laboral_obs_puesto_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_concepto_laboral_reubicacion_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_concepto_laboral_validate_reubicacion();
  scCssBlur(oThis);
}

function sc_gs_form_concepto_laboral_reubicacion_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_concepto_laboral_reubicacion_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_concepto_laboral_obs_reubicacion_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_concepto_laboral_validate_obs_reubicacion();
  scCssBlur(oThis);
}

function sc_gs_form_concepto_laboral_obs_reubicacion_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_concepto_laboral_obs_reubicacion_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_concepto_laboral_sve_auditivo_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_concepto_laboral_validate_sve_auditivo();
  scCssBlur(oThis);
}

function sc_gs_form_concepto_laboral_sve_auditivo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_concepto_laboral_sve_auditivo_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_concepto_laboral_obs_sveauditivo_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_concepto_laboral_validate_obs_sveauditivo();
  scCssBlur(oThis);
}

function sc_gs_form_concepto_laboral_obs_sveauditivo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_concepto_laboral_obs_sveauditivo_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_concepto_laboral_otros_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_concepto_laboral_validate_otros();
  scCssBlur(oThis);
}

function sc_gs_form_concepto_laboral_otros_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_concepto_laboral_otros_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_concepto_laboral_obs_otros_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_concepto_laboral_validate_obs_otros();
  scCssBlur(oThis);
}

function sc_gs_form_concepto_laboral_obs_otros_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_concepto_laboral_obs_otros_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_concepto_laboral_fecha_retiro_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_concepto_laboral_validate_fecha_retiro();
  scCssBlur(oThis);
}

function sc_gs_form_concepto_laboral_fecha_retiro_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_concepto_laboral_fecha_retiro_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_concepto_laboral_presunta_enfermedad_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_concepto_laboral_validate_presunta_enfermedad();
  scCssBlur(oThis);
}

function sc_gs_form_concepto_laboral_presunta_enfermedad_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_concepto_laboral_presunta_enfermedad_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_concepto_laboral_obs_presunta_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_concepto_laboral_validate_obs_presunta();
  scCssBlur(oThis);
}

function sc_gs_form_concepto_laboral_obs_presunta_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_concepto_laboral_obs_presunta_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_concepto_laboral_secuelas_accidente_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_concepto_laboral_validate_secuelas_accidente();
  scCssBlur(oThis);
}

function sc_gs_form_concepto_laboral_secuelas_accidente_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_concepto_laboral_secuelas_accidente_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_concepto_laboral_obs_secuelas_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_concepto_laboral_validate_obs_secuelas();
  scCssBlur(oThis);
}

function sc_gs_form_concepto_laboral_obs_secuelas_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_concepto_laboral_obs_secuelas_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_concepto_laboral_enfermedad_calificada_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_concepto_laboral_validate_enfermedad_calificada();
  scCssBlur(oThis);
}

function sc_gs_form_concepto_laboral_enfermedad_calificada_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_concepto_laboral_enfermedad_calificada_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_concepto_laboral_obs_calificada_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_concepto_laboral_validate_obs_calificada();
  scCssBlur(oThis);
}

function sc_gs_form_concepto_laboral_obs_calificada_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_concepto_laboral_obs_calificada_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_concepto_laboral_enfermedad_comun_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_concepto_laboral_validate_enfermedad_comun();
  scCssBlur(oThis);
}

function sc_gs_form_concepto_laboral_enfermedad_comun_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_concepto_laboral_enfermedad_comun_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_concepto_laboral_obs_comun_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_concepto_laboral_validate_obs_comun();
  scCssBlur(oThis);
}

function sc_gs_form_concepto_laboral_obs_comun_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_concepto_laboral_obs_comun_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_concepto_laboral_recomendaciones_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_concepto_laboral_validate_recomendaciones();
  scCssBlur(oThis);
}

function sc_gs_form_concepto_laboral_recomendaciones_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_concepto_laboral_recomendaciones_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_concepto_laboral_plantilla_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_concepto_laboral_validate_plantilla();
  scCssBlur(oThis);
}

function sc_gs_form_concepto_laboral_plantilla_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_concepto_laboral_plantilla_onclick(oThis, iSeqRow) {
  do_ajax_gs_form_concepto_laboral_event_plantilla_onclick();
}

function sc_gs_form_concepto_laboral_plantilla_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_concepto_laboral_plantilla_rec_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_concepto_laboral_validate_plantilla_rec();
  scCssBlur(oThis);
}

function sc_gs_form_concepto_laboral_plantilla_rec_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_concepto_laboral_plantilla_rec_onclick(oThis, iSeqRow) {
  do_ajax_gs_form_concepto_laboral_event_plantilla_rec_onclick();
}

function sc_gs_form_concepto_laboral_plantilla_rec_onfocus(oThis, iSeqRow) {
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
}

function displayChange_block_0(status) {
	displayChange_field("restricciones", "", status);
}

function displayChange_block_1(status) {
	displayChange_field("plantilla", "", status);
	displayChange_field("obs_restricciones", "", status);
}

function displayChange_block_2(status) {
	displayChange_field("concepto_medico", "", status);
	displayChange_field("concepto_otro", "", status);
}

function displayChange_block_3(status) {
	displayChange_field("presunta_enfermedad", "", status);
	displayChange_field("obs_presunta", "", status);
	displayChange_field("secuelas_accidente", "", status);
	displayChange_field("obs_secuelas", "", status);
	displayChange_field("enfermedad_calificada", "", status);
	displayChange_field("obs_calificada", "", status);
	displayChange_field("enfermedad_comun", "", status);
	displayChange_field("obs_comun", "", status);
	displayChange_field("fecha_retiro", "", status);
}

function displayChange_block_4(status) {
	displayChange_field("observaciones_concepto", "", status);
}

function displayChange_block_5(status) {
	displayChange_field("requ_alturas", "", status);
	displayChange_field("obs_alturas", "", status);
	displayChange_field("requ_confinados", "", status);
	displayChange_field("obs_confinados", "", status);
	displayChange_field("requ_alimentos", "", status);
	displayChange_field("obs_alimentos", "", status);
}

function displayChange_block_6(status) {
	displayChange_field("dejar_fumar", "", status);
	displayChange_field("obs_dejarfumar", "", status);
	displayChange_field("habitos_saludables", "", status);
	displayChange_field("obs_habitos", "", status);
	displayChange_field("fortaleci_muscular", "", status);
	displayChange_field("obs_fortaleci", "", status);
	displayChange_field("control_peso", "", status);
	displayChange_field("obs_controlpeso", "", status);
	displayChange_field("acti_fisica", "", status);
	displayChange_field("obs_acti", "", status);
	displayChange_field("hacer_deporte", "", status);
	displayChange_field("obs_deporte", "", status);
	displayChange_field("dejar_alcohol", "", status);
	displayChange_field("obs_alcohol", "", status);
	displayChange_field("dieta", "", status);
	displayChange_field("obs_dieta", "", status);
}

function displayChange_block_7(status) {
	displayChange_field("manejo_medico", "", status);
	displayChange_field("obs_manejo", "", status);
	displayChange_field("seguimiento_arp", "", status);
	displayChange_field("obs_seguimiento", "", status);
	displayChange_field("remision_eps", "", status);
	displayChange_field("obs_remision", "", status);
	displayChange_field("medias_antivarices", "", status);
	displayChange_field("obs_medias", "", status);
	displayChange_field("gafas_formuladas", "", status);
	displayChange_field("obs_gafas", "", status);
	displayChange_field("correccion_visual", "", status);
	displayChange_field("obs_visual", "", status);
	displayChange_field("visual_control", "", status);
	displayChange_field("obs_visualcontrol", "", status);
	displayChange_field("audio_control", "", status);
	displayChange_field("obs_audiocontrol", "", status);
	displayChange_field("espriometria_control", "", status);
	displayChange_field("obs_espirometria", "", status);
	displayChange_field("especialista", "", status);
	displayChange_field("obs_especialista", "", status);
}

function displayChange_block_8(status) {
	displayChange_field("uso_epp", "", status);
	displayChange_field("obs_epp", "", status);
	displayChange_field("sve_visual", "", status);
	displayChange_field("obs_svevisual", "", status);
	displayChange_field("sve_auditivo", "", status);
	displayChange_field("obs_sveauditivo", "", status);
	displayChange_field("sve_cardio", "", status);
	displayChange_field("obs_cardio", "", status);
	displayChange_field("pausa_activa", "", status);
	displayChange_field("obs_pausa", "", status);
	displayChange_field("sve_osteo", "", status);
	displayChange_field("obs_sveosteo", "", status);
	displayChange_field("doble_auditiva", "", status);
	displayChange_field("obs_dobleauditiva", "", status);
	displayChange_field("peso_mayor", "", status);
	displayChange_field("obs_pesomayor", "", status);
	displayChange_field("capacitacion", "", status);
	displayChange_field("obs_capacitacion", "", status);
	displayChange_field("revision_puesto", "", status);
	displayChange_field("obs_puesto", "", status);
	displayChange_field("reubicacion", "", status);
	displayChange_field("obs_reubicacion", "", status);
	displayChange_field("otros", "", status);
	displayChange_field("obs_otros", "", status);
}

function displayChange_block_9(status) {
	displayChange_field("plantilla_rec", "", status);
	displayChange_field("recomendaciones", "", status);
}

function displayChange_row(row, status) {
	displayChange_field_restricciones(row, status);
	displayChange_field_plantilla(row, status);
	displayChange_field_obs_restricciones(row, status);
	displayChange_field_concepto_medico(row, status);
	displayChange_field_concepto_otro(row, status);
	displayChange_field_presunta_enfermedad(row, status);
	displayChange_field_obs_presunta(row, status);
	displayChange_field_secuelas_accidente(row, status);
	displayChange_field_obs_secuelas(row, status);
	displayChange_field_enfermedad_calificada(row, status);
	displayChange_field_obs_calificada(row, status);
	displayChange_field_enfermedad_comun(row, status);
	displayChange_field_obs_comun(row, status);
	displayChange_field_fecha_retiro(row, status);
	displayChange_field_observaciones_concepto(row, status);
	displayChange_field_requ_alturas(row, status);
	displayChange_field_obs_alturas(row, status);
	displayChange_field_requ_confinados(row, status);
	displayChange_field_obs_confinados(row, status);
	displayChange_field_requ_alimentos(row, status);
	displayChange_field_obs_alimentos(row, status);
	displayChange_field_dejar_fumar(row, status);
	displayChange_field_obs_dejarfumar(row, status);
	displayChange_field_habitos_saludables(row, status);
	displayChange_field_obs_habitos(row, status);
	displayChange_field_fortaleci_muscular(row, status);
	displayChange_field_obs_fortaleci(row, status);
	displayChange_field_control_peso(row, status);
	displayChange_field_obs_controlpeso(row, status);
	displayChange_field_acti_fisica(row, status);
	displayChange_field_obs_acti(row, status);
	displayChange_field_hacer_deporte(row, status);
	displayChange_field_obs_deporte(row, status);
	displayChange_field_dejar_alcohol(row, status);
	displayChange_field_obs_alcohol(row, status);
	displayChange_field_dieta(row, status);
	displayChange_field_obs_dieta(row, status);
	displayChange_field_manejo_medico(row, status);
	displayChange_field_obs_manejo(row, status);
	displayChange_field_seguimiento_arp(row, status);
	displayChange_field_obs_seguimiento(row, status);
	displayChange_field_remision_eps(row, status);
	displayChange_field_obs_remision(row, status);
	displayChange_field_medias_antivarices(row, status);
	displayChange_field_obs_medias(row, status);
	displayChange_field_gafas_formuladas(row, status);
	displayChange_field_obs_gafas(row, status);
	displayChange_field_correccion_visual(row, status);
	displayChange_field_obs_visual(row, status);
	displayChange_field_visual_control(row, status);
	displayChange_field_obs_visualcontrol(row, status);
	displayChange_field_audio_control(row, status);
	displayChange_field_obs_audiocontrol(row, status);
	displayChange_field_espriometria_control(row, status);
	displayChange_field_obs_espirometria(row, status);
	displayChange_field_especialista(row, status);
	displayChange_field_obs_especialista(row, status);
	displayChange_field_uso_epp(row, status);
	displayChange_field_obs_epp(row, status);
	displayChange_field_sve_visual(row, status);
	displayChange_field_obs_svevisual(row, status);
	displayChange_field_sve_auditivo(row, status);
	displayChange_field_obs_sveauditivo(row, status);
	displayChange_field_sve_cardio(row, status);
	displayChange_field_obs_cardio(row, status);
	displayChange_field_pausa_activa(row, status);
	displayChange_field_obs_pausa(row, status);
	displayChange_field_sve_osteo(row, status);
	displayChange_field_obs_sveosteo(row, status);
	displayChange_field_doble_auditiva(row, status);
	displayChange_field_obs_dobleauditiva(row, status);
	displayChange_field_peso_mayor(row, status);
	displayChange_field_obs_pesomayor(row, status);
	displayChange_field_capacitacion(row, status);
	displayChange_field_obs_capacitacion(row, status);
	displayChange_field_revision_puesto(row, status);
	displayChange_field_obs_puesto(row, status);
	displayChange_field_reubicacion(row, status);
	displayChange_field_obs_reubicacion(row, status);
	displayChange_field_otros(row, status);
	displayChange_field_obs_otros(row, status);
	displayChange_field_plantilla_rec(row, status);
	displayChange_field_recomendaciones(row, status);
}

function displayChange_field(field, row, status) {
	if ("restricciones" == field) {
		displayChange_field_restricciones(row, status);
	}
	if ("plantilla" == field) {
		displayChange_field_plantilla(row, status);
	}
	if ("obs_restricciones" == field) {
		displayChange_field_obs_restricciones(row, status);
	}
	if ("concepto_medico" == field) {
		displayChange_field_concepto_medico(row, status);
	}
	if ("concepto_otro" == field) {
		displayChange_field_concepto_otro(row, status);
	}
	if ("presunta_enfermedad" == field) {
		displayChange_field_presunta_enfermedad(row, status);
	}
	if ("obs_presunta" == field) {
		displayChange_field_obs_presunta(row, status);
	}
	if ("secuelas_accidente" == field) {
		displayChange_field_secuelas_accidente(row, status);
	}
	if ("obs_secuelas" == field) {
		displayChange_field_obs_secuelas(row, status);
	}
	if ("enfermedad_calificada" == field) {
		displayChange_field_enfermedad_calificada(row, status);
	}
	if ("obs_calificada" == field) {
		displayChange_field_obs_calificada(row, status);
	}
	if ("enfermedad_comun" == field) {
		displayChange_field_enfermedad_comun(row, status);
	}
	if ("obs_comun" == field) {
		displayChange_field_obs_comun(row, status);
	}
	if ("fecha_retiro" == field) {
		displayChange_field_fecha_retiro(row, status);
	}
	if ("observaciones_concepto" == field) {
		displayChange_field_observaciones_concepto(row, status);
	}
	if ("requ_alturas" == field) {
		displayChange_field_requ_alturas(row, status);
	}
	if ("obs_alturas" == field) {
		displayChange_field_obs_alturas(row, status);
	}
	if ("requ_confinados" == field) {
		displayChange_field_requ_confinados(row, status);
	}
	if ("obs_confinados" == field) {
		displayChange_field_obs_confinados(row, status);
	}
	if ("requ_alimentos" == field) {
		displayChange_field_requ_alimentos(row, status);
	}
	if ("obs_alimentos" == field) {
		displayChange_field_obs_alimentos(row, status);
	}
	if ("dejar_fumar" == field) {
		displayChange_field_dejar_fumar(row, status);
	}
	if ("obs_dejarfumar" == field) {
		displayChange_field_obs_dejarfumar(row, status);
	}
	if ("habitos_saludables" == field) {
		displayChange_field_habitos_saludables(row, status);
	}
	if ("obs_habitos" == field) {
		displayChange_field_obs_habitos(row, status);
	}
	if ("fortaleci_muscular" == field) {
		displayChange_field_fortaleci_muscular(row, status);
	}
	if ("obs_fortaleci" == field) {
		displayChange_field_obs_fortaleci(row, status);
	}
	if ("control_peso" == field) {
		displayChange_field_control_peso(row, status);
	}
	if ("obs_controlpeso" == field) {
		displayChange_field_obs_controlpeso(row, status);
	}
	if ("acti_fisica" == field) {
		displayChange_field_acti_fisica(row, status);
	}
	if ("obs_acti" == field) {
		displayChange_field_obs_acti(row, status);
	}
	if ("hacer_deporte" == field) {
		displayChange_field_hacer_deporte(row, status);
	}
	if ("obs_deporte" == field) {
		displayChange_field_obs_deporte(row, status);
	}
	if ("dejar_alcohol" == field) {
		displayChange_field_dejar_alcohol(row, status);
	}
	if ("obs_alcohol" == field) {
		displayChange_field_obs_alcohol(row, status);
	}
	if ("dieta" == field) {
		displayChange_field_dieta(row, status);
	}
	if ("obs_dieta" == field) {
		displayChange_field_obs_dieta(row, status);
	}
	if ("manejo_medico" == field) {
		displayChange_field_manejo_medico(row, status);
	}
	if ("obs_manejo" == field) {
		displayChange_field_obs_manejo(row, status);
	}
	if ("seguimiento_arp" == field) {
		displayChange_field_seguimiento_arp(row, status);
	}
	if ("obs_seguimiento" == field) {
		displayChange_field_obs_seguimiento(row, status);
	}
	if ("remision_eps" == field) {
		displayChange_field_remision_eps(row, status);
	}
	if ("obs_remision" == field) {
		displayChange_field_obs_remision(row, status);
	}
	if ("medias_antivarices" == field) {
		displayChange_field_medias_antivarices(row, status);
	}
	if ("obs_medias" == field) {
		displayChange_field_obs_medias(row, status);
	}
	if ("gafas_formuladas" == field) {
		displayChange_field_gafas_formuladas(row, status);
	}
	if ("obs_gafas" == field) {
		displayChange_field_obs_gafas(row, status);
	}
	if ("correccion_visual" == field) {
		displayChange_field_correccion_visual(row, status);
	}
	if ("obs_visual" == field) {
		displayChange_field_obs_visual(row, status);
	}
	if ("visual_control" == field) {
		displayChange_field_visual_control(row, status);
	}
	if ("obs_visualcontrol" == field) {
		displayChange_field_obs_visualcontrol(row, status);
	}
	if ("audio_control" == field) {
		displayChange_field_audio_control(row, status);
	}
	if ("obs_audiocontrol" == field) {
		displayChange_field_obs_audiocontrol(row, status);
	}
	if ("espriometria_control" == field) {
		displayChange_field_espriometria_control(row, status);
	}
	if ("obs_espirometria" == field) {
		displayChange_field_obs_espirometria(row, status);
	}
	if ("especialista" == field) {
		displayChange_field_especialista(row, status);
	}
	if ("obs_especialista" == field) {
		displayChange_field_obs_especialista(row, status);
	}
	if ("uso_epp" == field) {
		displayChange_field_uso_epp(row, status);
	}
	if ("obs_epp" == field) {
		displayChange_field_obs_epp(row, status);
	}
	if ("sve_visual" == field) {
		displayChange_field_sve_visual(row, status);
	}
	if ("obs_svevisual" == field) {
		displayChange_field_obs_svevisual(row, status);
	}
	if ("sve_auditivo" == field) {
		displayChange_field_sve_auditivo(row, status);
	}
	if ("obs_sveauditivo" == field) {
		displayChange_field_obs_sveauditivo(row, status);
	}
	if ("sve_cardio" == field) {
		displayChange_field_sve_cardio(row, status);
	}
	if ("obs_cardio" == field) {
		displayChange_field_obs_cardio(row, status);
	}
	if ("pausa_activa" == field) {
		displayChange_field_pausa_activa(row, status);
	}
	if ("obs_pausa" == field) {
		displayChange_field_obs_pausa(row, status);
	}
	if ("sve_osteo" == field) {
		displayChange_field_sve_osteo(row, status);
	}
	if ("obs_sveosteo" == field) {
		displayChange_field_obs_sveosteo(row, status);
	}
	if ("doble_auditiva" == field) {
		displayChange_field_doble_auditiva(row, status);
	}
	if ("obs_dobleauditiva" == field) {
		displayChange_field_obs_dobleauditiva(row, status);
	}
	if ("peso_mayor" == field) {
		displayChange_field_peso_mayor(row, status);
	}
	if ("obs_pesomayor" == field) {
		displayChange_field_obs_pesomayor(row, status);
	}
	if ("capacitacion" == field) {
		displayChange_field_capacitacion(row, status);
	}
	if ("obs_capacitacion" == field) {
		displayChange_field_obs_capacitacion(row, status);
	}
	if ("revision_puesto" == field) {
		displayChange_field_revision_puesto(row, status);
	}
	if ("obs_puesto" == field) {
		displayChange_field_obs_puesto(row, status);
	}
	if ("reubicacion" == field) {
		displayChange_field_reubicacion(row, status);
	}
	if ("obs_reubicacion" == field) {
		displayChange_field_obs_reubicacion(row, status);
	}
	if ("otros" == field) {
		displayChange_field_otros(row, status);
	}
	if ("obs_otros" == field) {
		displayChange_field_obs_otros(row, status);
	}
	if ("plantilla_rec" == field) {
		displayChange_field_plantilla_rec(row, status);
	}
	if ("recomendaciones" == field) {
		displayChange_field_recomendaciones(row, status);
	}
}

function displayChange_field_restricciones(row, status) {
}

function displayChange_field_plantilla(row, status) {
}

function displayChange_field_obs_restricciones(row, status) {
}

function displayChange_field_concepto_medico(row, status) {
}

function displayChange_field_concepto_otro(row, status) {
}

function displayChange_field_presunta_enfermedad(row, status) {
}

function displayChange_field_obs_presunta(row, status) {
}

function displayChange_field_secuelas_accidente(row, status) {
}

function displayChange_field_obs_secuelas(row, status) {
}

function displayChange_field_enfermedad_calificada(row, status) {
}

function displayChange_field_obs_calificada(row, status) {
}

function displayChange_field_enfermedad_comun(row, status) {
}

function displayChange_field_obs_comun(row, status) {
}

function displayChange_field_fecha_retiro(row, status) {
}

function displayChange_field_observaciones_concepto(row, status) {
}

function displayChange_field_requ_alturas(row, status) {
}

function displayChange_field_obs_alturas(row, status) {
}

function displayChange_field_requ_confinados(row, status) {
}

function displayChange_field_obs_confinados(row, status) {
}

function displayChange_field_requ_alimentos(row, status) {
}

function displayChange_field_obs_alimentos(row, status) {
}

function displayChange_field_dejar_fumar(row, status) {
}

function displayChange_field_obs_dejarfumar(row, status) {
}

function displayChange_field_habitos_saludables(row, status) {
}

function displayChange_field_obs_habitos(row, status) {
}

function displayChange_field_fortaleci_muscular(row, status) {
}

function displayChange_field_obs_fortaleci(row, status) {
}

function displayChange_field_control_peso(row, status) {
}

function displayChange_field_obs_controlpeso(row, status) {
}

function displayChange_field_acti_fisica(row, status) {
}

function displayChange_field_obs_acti(row, status) {
}

function displayChange_field_hacer_deporte(row, status) {
}

function displayChange_field_obs_deporte(row, status) {
}

function displayChange_field_dejar_alcohol(row, status) {
}

function displayChange_field_obs_alcohol(row, status) {
}

function displayChange_field_dieta(row, status) {
}

function displayChange_field_obs_dieta(row, status) {
}

function displayChange_field_manejo_medico(row, status) {
}

function displayChange_field_obs_manejo(row, status) {
}

function displayChange_field_seguimiento_arp(row, status) {
}

function displayChange_field_obs_seguimiento(row, status) {
}

function displayChange_field_remision_eps(row, status) {
}

function displayChange_field_obs_remision(row, status) {
}

function displayChange_field_medias_antivarices(row, status) {
}

function displayChange_field_obs_medias(row, status) {
}

function displayChange_field_gafas_formuladas(row, status) {
}

function displayChange_field_obs_gafas(row, status) {
}

function displayChange_field_correccion_visual(row, status) {
}

function displayChange_field_obs_visual(row, status) {
}

function displayChange_field_visual_control(row, status) {
}

function displayChange_field_obs_visualcontrol(row, status) {
}

function displayChange_field_audio_control(row, status) {
}

function displayChange_field_obs_audiocontrol(row, status) {
}

function displayChange_field_espriometria_control(row, status) {
}

function displayChange_field_obs_espirometria(row, status) {
}

function displayChange_field_especialista(row, status) {
}

function displayChange_field_obs_especialista(row, status) {
}

function displayChange_field_uso_epp(row, status) {
}

function displayChange_field_obs_epp(row, status) {
}

function displayChange_field_sve_visual(row, status) {
}

function displayChange_field_obs_svevisual(row, status) {
}

function displayChange_field_sve_auditivo(row, status) {
}

function displayChange_field_obs_sveauditivo(row, status) {
}

function displayChange_field_sve_cardio(row, status) {
}

function displayChange_field_obs_cardio(row, status) {
}

function displayChange_field_pausa_activa(row, status) {
}

function displayChange_field_obs_pausa(row, status) {
}

function displayChange_field_sve_osteo(row, status) {
}

function displayChange_field_obs_sveosteo(row, status) {
}

function displayChange_field_doble_auditiva(row, status) {
}

function displayChange_field_obs_dobleauditiva(row, status) {
}

function displayChange_field_peso_mayor(row, status) {
}

function displayChange_field_obs_pesomayor(row, status) {
}

function displayChange_field_capacitacion(row, status) {
}

function displayChange_field_obs_capacitacion(row, status) {
}

function displayChange_field_revision_puesto(row, status) {
}

function displayChange_field_obs_puesto(row, status) {
}

function displayChange_field_reubicacion(row, status) {
}

function displayChange_field_obs_reubicacion(row, status) {
}

function displayChange_field_otros(row, status) {
}

function displayChange_field_obs_otros(row, status) {
}

function displayChange_field_plantilla_rec(row, status) {
}

function displayChange_field_recomendaciones(row, status) {
}

function scRecreateSelect2() {
}
function scResetPagesDisplay() {
	$(".sc-form-page").show();
}

function scHidePage(pageNo) {
	$("#id_gs_form_concepto_laboral_form" + pageNo).hide();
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
  $("#id_sc_field_fecha_retiro" + iSeqRow).datepicker({
    beforeShow: function(input, inst) {
      var $oField = $(this),
          aParts  = $oField.val().split(" "),
          sTime   = "";
      sc_jq_calendar_value["#id_sc_field_fecha_retiro" + iSeqRow] = $oField.val();
    },
    onClose: function(dateText, inst) {
      do_ajax_gs_form_concepto_laboral_validate_fecha_retiro(iSeqRow);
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
    dateFormat: "<?php echo $this->jqueryCalendarDtFormat("" . str_replace(array('/', 'aaaa', $_SESSION['scriptcase']['reg_conf']['date_sep']), array('', 'yyyy', ''), $this->field_config['fecha_retiro']['date_format']) . "", "" . $_SESSION['scriptcase']['reg_conf']['date_sep'] . ""); ?>",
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
                         $(t).html("<a href=\"javascript:nm_mostra_doc('0', '"+rs2+"', 'gs_form_concepto_laboral')\">"+$('#id_read_on_'+field+iSeqRow).text()+"</a>");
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

