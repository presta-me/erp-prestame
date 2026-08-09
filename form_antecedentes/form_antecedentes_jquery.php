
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
      case 'medicos_enfpropias':
      case 'hist_enfpropias':
      case 'medicos_enffamiliares':
      case 'hist_enffamiliares':
      case 'medicos_ocupacionales':
      case 'hist_ocupacional':
      case 'medicos_psiquiatricos':
      case 'hist_enfpsiquiatricas':
        sc_exib_ocult_pag('form_antecedentes_form0');
        break;
      case 'medicamentos':
      case 'hist_medicamentos':
        sc_exib_ocult_pag('form_antecedentes_form1');
        break;
      case 'alergias':
      case 'hist_alergias':
        sc_exib_ocult_pag('form_antecedentes_form2');
        break;
      case 'quirurgicos':
      case 'hist_qirurgicos':
        sc_exib_ocult_pag('form_antecedentes_form3');
        break;
      case 'traumaticos':
      case 'hist_traumaticos':
        sc_exib_ocult_pag('form_antecedentes_form4');
        break;
      case 'chk_ginob':
      case 'gine_menarca':
      case 'gine_ciclos':
      case 'gine_fur':
      case 'gine_planifica':
      case 'gine_sex_activa':
      case 'gine_obsevaciones':
        sc_exib_ocult_pag('form_antecedentes_form5');
        break;
      case 'obs_gestaciones':
      case 'obs_partos':
      case 'obs_cesareas':
      case 'obs_upn':
      case 'obs_hijosvivos':
        sc_exib_ocult_pag('form_antecedentes_form6');
        break;
      case 'otros_psicoactivas':
      case 'hist_sustancias':
      case 'otros_fuma':
        sc_exib_ocult_pag('form_antecedentes_form7');
        break;
      case 'chk_pulmonar':
      case 'pulmonar':
      case 'hist_pulmonar':
        sc_exib_ocult_pag('form_antecedentes_form8');
        break;
      case 'gastro':
      case 'hist_gastro':
        sc_exib_ocult_pag('form_antecedentes_form9');
        break;
      case 'endocrino':
      case 'hist_endocrino':
        sc_exib_ocult_pag('form_antecedentes_form10');
        break;
      case 'hematologico':
      case 'hist_hematologico':
        sc_exib_ocult_pag('form_antecedentes_form11');
        break;
      case 'cardio':
      case 'hist_cardio':
        sc_exib_ocult_pag('form_antecedentes_form12');
        break;
      case 'renal':
      case 'hist_renal':
        sc_exib_ocult_pag('form_antecedentes_form13');
        break;
      case 'infecciones':
      case 'hist_infecciones':
        sc_exib_ocult_pag('form_antecedentes_form14');
        break;
      case 'neuro':
      case 'hist_neuro':
        sc_exib_ocult_pag('form_antecedentes_form15');
        break;
      case 'anestesico':
      case 'hist_anestesico':
        sc_exib_ocult_pag('form_antecedentes_form16');
        break;
      case 'drogas':
      case 'hist_drogas':
        sc_exib_ocult_pag('form_antecedentes_form17');
        break;
      case 'opto_quirurgicos':
      case 'opto_correccion':
      case 'opto_otros':
        sc_exib_ocult_pag('form_antecedentes_form18');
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
  scEventControl_data["medicos_enfpropias" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["hist_enfpropias" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["medicos_enffamiliares" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["hist_enffamiliares" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["medicos_ocupacionales" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["hist_ocupacional" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["medicos_psiquiatricos" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["hist_enfpsiquiatricas" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["medicamentos" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["hist_medicamentos" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["alergias" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["hist_alergias" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["quirurgicos" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["hist_qirurgicos" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["traumaticos" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["hist_traumaticos" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["chk_ginob" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["gine_menarca" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["gine_ciclos" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["gine_fur" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["gine_planifica" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["gine_sex_activa" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["gine_obsevaciones" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["obs_gestaciones" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["obs_partos" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["obs_cesareas" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["obs_upn" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["obs_hijosvivos" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["otros_psicoactivas" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["hist_sustancias" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["otros_fuma" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["chk_pulmonar" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["pulmonar" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["hist_pulmonar" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["gastro" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["hist_gastro" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["endocrino" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["hist_endocrino" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["hematologico" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["hist_hematologico" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cardio" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["hist_cardio" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["renal" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["hist_renal" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["infecciones" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["hist_infecciones" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["neuro" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["hist_neuro" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["anestesico" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["hist_anestesico" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["drogas" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["hist_drogas" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["opto_quirurgicos" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["opto_correccion" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["opto_otros" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["medicos_enfpropias" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["medicos_enfpropias" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["hist_enfpropias" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["hist_enfpropias" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["medicos_enffamiliares" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["medicos_enffamiliares" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["hist_enffamiliares" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["hist_enffamiliares" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["medicos_ocupacionales" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["medicos_ocupacionales" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["hist_ocupacional" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["hist_ocupacional" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["medicos_psiquiatricos" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["medicos_psiquiatricos" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["hist_enfpsiquiatricas" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["hist_enfpsiquiatricas" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["medicamentos" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["medicamentos" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["hist_medicamentos" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["hist_medicamentos" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["alergias" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["alergias" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["hist_alergias" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["hist_alergias" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["quirurgicos" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["quirurgicos" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["hist_qirurgicos" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["hist_qirurgicos" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["traumaticos" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["traumaticos" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["hist_traumaticos" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["hist_traumaticos" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["chk_ginob" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["chk_ginob" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["gine_menarca" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["gine_menarca" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["gine_ciclos" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["gine_ciclos" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["gine_fur" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["gine_fur" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["gine_planifica" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["gine_planifica" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["gine_sex_activa" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["gine_sex_activa" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["gine_obsevaciones" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["gine_obsevaciones" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["obs_gestaciones" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["obs_gestaciones" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["obs_partos" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["obs_partos" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["obs_cesareas" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["obs_cesareas" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["obs_upn" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["obs_upn" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["obs_hijosvivos" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["obs_hijosvivos" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["otros_psicoactivas" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["otros_psicoactivas" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["hist_sustancias" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["hist_sustancias" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["otros_fuma" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["otros_fuma" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["chk_pulmonar" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["chk_pulmonar" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["pulmonar" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["pulmonar" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["hist_pulmonar" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["hist_pulmonar" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["gastro" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["gastro" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["hist_gastro" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["hist_gastro" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["endocrino" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["endocrino" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["hist_endocrino" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["hist_endocrino" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["hematologico" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["hematologico" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["hist_hematologico" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["hist_hematologico" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cardio" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cardio" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["hist_cardio" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["hist_cardio" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["renal" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["renal" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["hist_renal" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["hist_renal" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["infecciones" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["infecciones" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["hist_infecciones" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["hist_infecciones" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["neuro" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["neuro" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["hist_neuro" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["hist_neuro" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["anestesico" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["anestesico" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["hist_anestesico" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["hist_anestesico" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["drogas" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["drogas" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["hist_drogas" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["hist_drogas" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["opto_quirurgicos" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["opto_quirurgicos" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["opto_correccion" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["opto_correccion" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["opto_otros" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["opto_otros" + iSeqRow]["change"]) {
    return true;
  }
  return false;
} // scEventControl_active

function scEventControl_onFocus(oField, iSeq) {
  var fieldId, fieldName;
  fieldId = $(oField).attr("id");
  fieldName = fieldId.substr(12);
  scEventControl_data[fieldName]["blur"] = true;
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
  $('#id_sc_field_id_antecedentes' + iSeqRow).bind('change', function() { sc_form_antecedentes_id_antecedentes_onchange(this, iSeqRow) });
  $('#id_sc_field_consulta' + iSeqRow).bind('change', function() { sc_form_antecedentes_consulta_onchange(this, iSeqRow) });
  $('#id_sc_field_paciente' + iSeqRow).bind('change', function() { sc_form_antecedentes_paciente_onchange(this, iSeqRow) });
  $('#id_sc_field_medicos_enfpropias' + iSeqRow).bind('blur', function() { sc_form_antecedentes_medicos_enfpropias_onblur(this, iSeqRow) })
                                                .bind('change', function() { sc_form_antecedentes_medicos_enfpropias_onchange(this, iSeqRow) })
                                                .bind('focus', function() { sc_form_antecedentes_medicos_enfpropias_onfocus(this, iSeqRow) });
  $('#id_sc_field_medicos_enffamiliares' + iSeqRow).bind('blur', function() { sc_form_antecedentes_medicos_enffamiliares_onblur(this, iSeqRow) })
                                                   .bind('change', function() { sc_form_antecedentes_medicos_enffamiliares_onchange(this, iSeqRow) })
                                                   .bind('focus', function() { sc_form_antecedentes_medicos_enffamiliares_onfocus(this, iSeqRow) });
  $('#id_sc_field_medicos_psiquiatricos' + iSeqRow).bind('blur', function() { sc_form_antecedentes_medicos_psiquiatricos_onblur(this, iSeqRow) })
                                                   .bind('change', function() { sc_form_antecedentes_medicos_psiquiatricos_onchange(this, iSeqRow) })
                                                   .bind('focus', function() { sc_form_antecedentes_medicos_psiquiatricos_onfocus(this, iSeqRow) });
  $('#id_sc_field_medicamentos' + iSeqRow).bind('blur', function() { sc_form_antecedentes_medicamentos_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_form_antecedentes_medicamentos_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_antecedentes_medicamentos_onfocus(this, iSeqRow) });
  $('#id_sc_field_chk_alergias' + iSeqRow).bind('change', function() { sc_form_antecedentes_chk_alergias_onchange(this, iSeqRow) });
  $('#id_sc_field_alergias' + iSeqRow).bind('blur', function() { sc_form_antecedentes_alergias_onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_form_antecedentes_alergias_onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_antecedentes_alergias_onfocus(this, iSeqRow) });
  $('#id_sc_field_chk_quirurgicos' + iSeqRow).bind('change', function() { sc_form_antecedentes_chk_quirurgicos_onchange(this, iSeqRow) });
  $('#id_sc_field_quirurgicos' + iSeqRow).bind('blur', function() { sc_form_antecedentes_quirurgicos_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_form_antecedentes_quirurgicos_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_antecedentes_quirurgicos_onfocus(this, iSeqRow) });
  $('#id_sc_field_traumaticos' + iSeqRow).bind('blur', function() { sc_form_antecedentes_traumaticos_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_form_antecedentes_traumaticos_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_antecedentes_traumaticos_onfocus(this, iSeqRow) });
  $('#id_sc_field_chk_ginob' + iSeqRow).bind('blur', function() { sc_form_antecedentes_chk_ginob_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_form_antecedentes_chk_ginob_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_antecedentes_chk_ginob_onfocus(this, iSeqRow) });
  $('#id_sc_field_gine_menarca' + iSeqRow).bind('blur', function() { sc_form_antecedentes_gine_menarca_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_form_antecedentes_gine_menarca_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_antecedentes_gine_menarca_onfocus(this, iSeqRow) });
  $('#id_sc_field_gine_ciclos' + iSeqRow).bind('blur', function() { sc_form_antecedentes_gine_ciclos_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_form_antecedentes_gine_ciclos_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_antecedentes_gine_ciclos_onfocus(this, iSeqRow) });
  $('#id_sc_field_gine_fur' + iSeqRow).bind('blur', function() { sc_form_antecedentes_gine_fur_onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_form_antecedentes_gine_fur_onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_antecedentes_gine_fur_onfocus(this, iSeqRow) });
  $('#id_sc_field_gine_planifica' + iSeqRow).bind('blur', function() { sc_form_antecedentes_gine_planifica_onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_form_antecedentes_gine_planifica_onchange(this, iSeqRow) })
                                            .bind('focus', function() { sc_form_antecedentes_gine_planifica_onfocus(this, iSeqRow) });
  $('#id_sc_field_gine_sex_activa' + iSeqRow).bind('blur', function() { sc_form_antecedentes_gine_sex_activa_onblur(this, iSeqRow) })
                                             .bind('change', function() { sc_form_antecedentes_gine_sex_activa_onchange(this, iSeqRow) })
                                             .bind('focus', function() { sc_form_antecedentes_gine_sex_activa_onfocus(this, iSeqRow) });
  $('#id_sc_field_gine_obsevaciones' + iSeqRow).bind('blur', function() { sc_form_antecedentes_gine_obsevaciones_onblur(this, iSeqRow) })
                                               .bind('change', function() { sc_form_antecedentes_gine_obsevaciones_onchange(this, iSeqRow) })
                                               .bind('focus', function() { sc_form_antecedentes_gine_obsevaciones_onfocus(this, iSeqRow) });
  $('#id_sc_field_obs_gestaciones' + iSeqRow).bind('blur', function() { sc_form_antecedentes_obs_gestaciones_onblur(this, iSeqRow) })
                                             .bind('change', function() { sc_form_antecedentes_obs_gestaciones_onchange(this, iSeqRow) })
                                             .bind('focus', function() { sc_form_antecedentes_obs_gestaciones_onfocus(this, iSeqRow) });
  $('#id_sc_field_obs_partos' + iSeqRow).bind('blur', function() { sc_form_antecedentes_obs_partos_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_form_antecedentes_obs_partos_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_antecedentes_obs_partos_onfocus(this, iSeqRow) });
  $('#id_sc_field_obs_cesareas' + iSeqRow).bind('blur', function() { sc_form_antecedentes_obs_cesareas_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_form_antecedentes_obs_cesareas_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_antecedentes_obs_cesareas_onfocus(this, iSeqRow) });
  $('#id_sc_field_obs_upn' + iSeqRow).bind('blur', function() { sc_form_antecedentes_obs_upn_onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_form_antecedentes_obs_upn_onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_antecedentes_obs_upn_onfocus(this, iSeqRow) });
  $('#id_sc_field_obs_hijosvivos' + iSeqRow).bind('blur', function() { sc_form_antecedentes_obs_hijosvivos_onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_form_antecedentes_obs_hijosvivos_onchange(this, iSeqRow) })
                                            .bind('focus', function() { sc_form_antecedentes_obs_hijosvivos_onfocus(this, iSeqRow) });
  $('#id_sc_field_pulmonar' + iSeqRow).bind('blur', function() { sc_form_antecedentes_pulmonar_onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_form_antecedentes_pulmonar_onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_antecedentes_pulmonar_onfocus(this, iSeqRow) });
  $('#id_sc_field_chk_pulmonar' + iSeqRow).bind('blur', function() { sc_form_antecedentes_chk_pulmonar_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_form_antecedentes_chk_pulmonar_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_antecedentes_chk_pulmonar_onfocus(this, iSeqRow) });
  $('#id_sc_field_otros_fuma' + iSeqRow).bind('blur', function() { sc_form_antecedentes_otros_fuma_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_form_antecedentes_otros_fuma_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_antecedentes_otros_fuma_onfocus(this, iSeqRow) });
  $('#id_sc_field_chk_drogas' + iSeqRow).bind('change', function() { sc_form_antecedentes_chk_drogas_onchange(this, iSeqRow) });
  $('#id_sc_field_otros_psicoactivas' + iSeqRow).bind('blur', function() { sc_form_antecedentes_otros_psicoactivas_onblur(this, iSeqRow) })
                                                .bind('change', function() { sc_form_antecedentes_otros_psicoactivas_onchange(this, iSeqRow) })
                                                .bind('focus', function() { sc_form_antecedentes_otros_psicoactivas_onfocus(this, iSeqRow) });
  $('#id_sc_field_chk_gastro' + iSeqRow).bind('change', function() { sc_form_antecedentes_chk_gastro_onchange(this, iSeqRow) });
  $('#id_sc_field_gastro' + iSeqRow).bind('blur', function() { sc_form_antecedentes_gastro_onblur(this, iSeqRow) })
                                    .bind('change', function() { sc_form_antecedentes_gastro_onchange(this, iSeqRow) })
                                    .bind('focus', function() { sc_form_antecedentes_gastro_onfocus(this, iSeqRow) });
  $('#id_sc_field_chk_endocrino' + iSeqRow).bind('change', function() { sc_form_antecedentes_chk_endocrino_onchange(this, iSeqRow) });
  $('#id_sc_field_endocrino' + iSeqRow).bind('blur', function() { sc_form_antecedentes_endocrino_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_form_antecedentes_endocrino_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_antecedentes_endocrino_onfocus(this, iSeqRow) });
  $('#id_sc_field_chk_hematologico' + iSeqRow).bind('change', function() { sc_form_antecedentes_chk_hematologico_onchange(this, iSeqRow) });
  $('#id_sc_field_hematologico' + iSeqRow).bind('blur', function() { sc_form_antecedentes_hematologico_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_form_antecedentes_hematologico_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_antecedentes_hematologico_onfocus(this, iSeqRow) });
  $('#id_sc_field_chk_cardio' + iSeqRow).bind('change', function() { sc_form_antecedentes_chk_cardio_onchange(this, iSeqRow) });
  $('#id_sc_field_cardio' + iSeqRow).bind('blur', function() { sc_form_antecedentes_cardio_onblur(this, iSeqRow) })
                                    .bind('change', function() { sc_form_antecedentes_cardio_onchange(this, iSeqRow) })
                                    .bind('focus', function() { sc_form_antecedentes_cardio_onfocus(this, iSeqRow) });
  $('#id_sc_field_chk_renal' + iSeqRow).bind('change', function() { sc_form_antecedentes_chk_renal_onchange(this, iSeqRow) });
  $('#id_sc_field_renal' + iSeqRow).bind('blur', function() { sc_form_antecedentes_renal_onblur(this, iSeqRow) })
                                   .bind('change', function() { sc_form_antecedentes_renal_onchange(this, iSeqRow) })
                                   .bind('focus', function() { sc_form_antecedentes_renal_onfocus(this, iSeqRow) });
  $('#id_sc_field_chk_infecciones' + iSeqRow).bind('change', function() { sc_form_antecedentes_chk_infecciones_onchange(this, iSeqRow) });
  $('#id_sc_field_infecciones' + iSeqRow).bind('blur', function() { sc_form_antecedentes_infecciones_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_form_antecedentes_infecciones_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_antecedentes_infecciones_onfocus(this, iSeqRow) });
  $('#id_sc_field_chk_confisica' + iSeqRow).bind('change', function() { sc_form_antecedentes_chk_confisica_onchange(this, iSeqRow) });
  $('#id_sc_field_confisica' + iSeqRow).bind('change', function() { sc_form_antecedentes_confisica_onchange(this, iSeqRow) });
  $('#id_sc_field_chk_neuro' + iSeqRow).bind('change', function() { sc_form_antecedentes_chk_neuro_onchange(this, iSeqRow) });
  $('#id_sc_field_neuro' + iSeqRow).bind('blur', function() { sc_form_antecedentes_neuro_onblur(this, iSeqRow) })
                                   .bind('change', function() { sc_form_antecedentes_neuro_onchange(this, iSeqRow) })
                                   .bind('focus', function() { sc_form_antecedentes_neuro_onfocus(this, iSeqRow) });
  $('#id_sc_field_chk_anestesico' + iSeqRow).bind('change', function() { sc_form_antecedentes_chk_anestesico_onchange(this, iSeqRow) });
  $('#id_sc_field_anestesico' + iSeqRow).bind('blur', function() { sc_form_antecedentes_anestesico_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_form_antecedentes_anestesico_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_antecedentes_anestesico_onfocus(this, iSeqRow) });
  $('#id_sc_field_drogas' + iSeqRow).bind('blur', function() { sc_form_antecedentes_drogas_onblur(this, iSeqRow) })
                                    .bind('change', function() { sc_form_antecedentes_drogas_onchange(this, iSeqRow) })
                                    .bind('focus', function() { sc_form_antecedentes_drogas_onfocus(this, iSeqRow) });
  $('#id_sc_field_medicos_ocupacionales' + iSeqRow).bind('blur', function() { sc_form_antecedentes_medicos_ocupacionales_onblur(this, iSeqRow) })
                                                   .bind('change', function() { sc_form_antecedentes_medicos_ocupacionales_onchange(this, iSeqRow) })
                                                   .bind('focus', function() { sc_form_antecedentes_medicos_ocupacionales_onfocus(this, iSeqRow) });
  $('#id_sc_field_opto_quirurgicos' + iSeqRow).bind('blur', function() { sc_form_antecedentes_opto_quirurgicos_onblur(this, iSeqRow) })
                                              .bind('change', function() { sc_form_antecedentes_opto_quirurgicos_onchange(this, iSeqRow) })
                                              .bind('focus', function() { sc_form_antecedentes_opto_quirurgicos_onfocus(this, iSeqRow) });
  $('#id_sc_field_opto_correccion' + iSeqRow).bind('blur', function() { sc_form_antecedentes_opto_correccion_onblur(this, iSeqRow) })
                                             .bind('change', function() { sc_form_antecedentes_opto_correccion_onchange(this, iSeqRow) })
                                             .bind('focus', function() { sc_form_antecedentes_opto_correccion_onfocus(this, iSeqRow) });
  $('#id_sc_field_opto_otros' + iSeqRow).bind('blur', function() { sc_form_antecedentes_opto_otros_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_form_antecedentes_opto_otros_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_antecedentes_opto_otros_onfocus(this, iSeqRow) });
  $('#id_sc_field_hist_alergias' + iSeqRow).bind('blur', function() { sc_form_antecedentes_hist_alergias_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_form_antecedentes_hist_alergias_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_form_antecedentes_hist_alergias_onfocus(this, iSeqRow) });
  $('#id_sc_field_hist_anestesico' + iSeqRow).bind('blur', function() { sc_form_antecedentes_hist_anestesico_onblur(this, iSeqRow) })
                                             .bind('change', function() { sc_form_antecedentes_hist_anestesico_onchange(this, iSeqRow) })
                                             .bind('focus', function() { sc_form_antecedentes_hist_anestesico_onfocus(this, iSeqRow) });
  $('#id_sc_field_hist_cardio' + iSeqRow).bind('blur', function() { sc_form_antecedentes_hist_cardio_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_form_antecedentes_hist_cardio_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_antecedentes_hist_cardio_onfocus(this, iSeqRow) });
  $('#id_sc_field_hist_drogas' + iSeqRow).bind('blur', function() { sc_form_antecedentes_hist_drogas_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_form_antecedentes_hist_drogas_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_antecedentes_hist_drogas_onfocus(this, iSeqRow) });
  $('#id_sc_field_hist_endocrino' + iSeqRow).bind('blur', function() { sc_form_antecedentes_hist_endocrino_onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_form_antecedentes_hist_endocrino_onchange(this, iSeqRow) })
                                            .bind('focus', function() { sc_form_antecedentes_hist_endocrino_onfocus(this, iSeqRow) });
  $('#id_sc_field_hist_enffamiliares' + iSeqRow).bind('blur', function() { sc_form_antecedentes_hist_enffamiliares_onblur(this, iSeqRow) })
                                                .bind('change', function() { sc_form_antecedentes_hist_enffamiliares_onchange(this, iSeqRow) })
                                                .bind('focus', function() { sc_form_antecedentes_hist_enffamiliares_onfocus(this, iSeqRow) });
  $('#id_sc_field_hist_enfpropias' + iSeqRow).bind('blur', function() { sc_form_antecedentes_hist_enfpropias_onblur(this, iSeqRow) })
                                             .bind('change', function() { sc_form_antecedentes_hist_enfpropias_onchange(this, iSeqRow) })
                                             .bind('focus', function() { sc_form_antecedentes_hist_enfpropias_onfocus(this, iSeqRow) });
  $('#id_sc_field_hist_enfpsiquiatricas' + iSeqRow).bind('blur', function() { sc_form_antecedentes_hist_enfpsiquiatricas_onblur(this, iSeqRow) })
                                                   .bind('change', function() { sc_form_antecedentes_hist_enfpsiquiatricas_onchange(this, iSeqRow) })
                                                   .bind('focus', function() { sc_form_antecedentes_hist_enfpsiquiatricas_onfocus(this, iSeqRow) });
  $('#id_sc_field_hist_gastro' + iSeqRow).bind('blur', function() { sc_form_antecedentes_hist_gastro_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_form_antecedentes_hist_gastro_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_antecedentes_hist_gastro_onfocus(this, iSeqRow) });
  $('#id_sc_field_hist_hematologico' + iSeqRow).bind('blur', function() { sc_form_antecedentes_hist_hematologico_onblur(this, iSeqRow) })
                                               .bind('change', function() { sc_form_antecedentes_hist_hematologico_onchange(this, iSeqRow) })
                                               .bind('focus', function() { sc_form_antecedentes_hist_hematologico_onfocus(this, iSeqRow) });
  $('#id_sc_field_hist_infecciones' + iSeqRow).bind('blur', function() { sc_form_antecedentes_hist_infecciones_onblur(this, iSeqRow) })
                                              .bind('change', function() { sc_form_antecedentes_hist_infecciones_onchange(this, iSeqRow) })
                                              .bind('focus', function() { sc_form_antecedentes_hist_infecciones_onfocus(this, iSeqRow) });
  $('#id_sc_field_hist_medicamentos' + iSeqRow).bind('blur', function() { sc_form_antecedentes_hist_medicamentos_onblur(this, iSeqRow) })
                                               .bind('change', function() { sc_form_antecedentes_hist_medicamentos_onchange(this, iSeqRow) })
                                               .bind('focus', function() { sc_form_antecedentes_hist_medicamentos_onfocus(this, iSeqRow) });
  $('#id_sc_field_hist_neuro' + iSeqRow).bind('blur', function() { sc_form_antecedentes_hist_neuro_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_form_antecedentes_hist_neuro_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_antecedentes_hist_neuro_onfocus(this, iSeqRow) });
  $('#id_sc_field_hist_ocupacional' + iSeqRow).bind('blur', function() { sc_form_antecedentes_hist_ocupacional_onblur(this, iSeqRow) })
                                              .bind('change', function() { sc_form_antecedentes_hist_ocupacional_onchange(this, iSeqRow) })
                                              .bind('focus', function() { sc_form_antecedentes_hist_ocupacional_onfocus(this, iSeqRow) });
  $('#id_sc_field_hist_pulmonar' + iSeqRow).bind('blur', function() { sc_form_antecedentes_hist_pulmonar_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_form_antecedentes_hist_pulmonar_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_form_antecedentes_hist_pulmonar_onfocus(this, iSeqRow) });
  $('#id_sc_field_hist_qirurgicos' + iSeqRow).bind('blur', function() { sc_form_antecedentes_hist_qirurgicos_onblur(this, iSeqRow) })
                                             .bind('change', function() { sc_form_antecedentes_hist_qirurgicos_onchange(this, iSeqRow) })
                                             .bind('focus', function() { sc_form_antecedentes_hist_qirurgicos_onfocus(this, iSeqRow) });
  $('#id_sc_field_hist_renal' + iSeqRow).bind('blur', function() { sc_form_antecedentes_hist_renal_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_form_antecedentes_hist_renal_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_antecedentes_hist_renal_onfocus(this, iSeqRow) });
  $('#id_sc_field_hist_sustancias' + iSeqRow).bind('blur', function() { sc_form_antecedentes_hist_sustancias_onblur(this, iSeqRow) })
                                             .bind('change', function() { sc_form_antecedentes_hist_sustancias_onchange(this, iSeqRow) })
                                             .bind('focus', function() { sc_form_antecedentes_hist_sustancias_onfocus(this, iSeqRow) });
  $('#id_sc_field_hist_traumaticos' + iSeqRow).bind('blur', function() { sc_form_antecedentes_hist_traumaticos_onblur(this, iSeqRow) })
                                              .bind('change', function() { sc_form_antecedentes_hist_traumaticos_onchange(this, iSeqRow) })
                                              .bind('focus', function() { sc_form_antecedentes_hist_traumaticos_onfocus(this, iSeqRow) });
  $('.sc-ui-checkbox-chk_ginob' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-radio-gine_sex_activa' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-radio-otros_fuma' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-checkbox-chk_pulmonar' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-checkbox-opto_quirurgicos' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-checkbox-opto_correccion' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-checkbox-chk_alergias' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-checkbox-chk_quirurgicos' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-checkbox-chk_drogas' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-checkbox-chk_gastro' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-checkbox-chk_endocrino' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-checkbox-chk_hematologico' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-checkbox-chk_cardio' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-checkbox-chk_renal' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-checkbox-chk_infecciones' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-checkbox-chk_confisica' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-checkbox-chk_neuro' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-checkbox-chk_anestesico' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
} // scJQEventsAdd

function sc_form_antecedentes_id_antecedentes_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_antecedentes_consulta_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_antecedentes_paciente_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_antecedentes_medicos_enfpropias_onblur(oThis, iSeqRow) {
  do_ajax_form_antecedentes_validate_medicos_enfpropias();
  scCssBlur(oThis);
}

function sc_form_antecedentes_medicos_enfpropias_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_antecedentes_medicos_enfpropias_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_antecedentes_medicos_enffamiliares_onblur(oThis, iSeqRow) {
  do_ajax_form_antecedentes_validate_medicos_enffamiliares();
  scCssBlur(oThis);
}

function sc_form_antecedentes_medicos_enffamiliares_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_antecedentes_medicos_enffamiliares_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_antecedentes_medicos_psiquiatricos_onblur(oThis, iSeqRow) {
  do_ajax_form_antecedentes_validate_medicos_psiquiatricos();
  scCssBlur(oThis);
}

function sc_form_antecedentes_medicos_psiquiatricos_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_antecedentes_medicos_psiquiatricos_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_antecedentes_medicamentos_onblur(oThis, iSeqRow) {
  do_ajax_form_antecedentes_validate_medicamentos();
  scCssBlur(oThis);
}

function sc_form_antecedentes_medicamentos_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_antecedentes_medicamentos_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_antecedentes_chk_alergias_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_antecedentes_alergias_onblur(oThis, iSeqRow) {
  do_ajax_form_antecedentes_validate_alergias();
  scCssBlur(oThis);
}

function sc_form_antecedentes_alergias_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_antecedentes_alergias_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_antecedentes_chk_quirurgicos_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_antecedentes_quirurgicos_onblur(oThis, iSeqRow) {
  do_ajax_form_antecedentes_validate_quirurgicos();
  scCssBlur(oThis);
}

function sc_form_antecedentes_quirurgicos_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_antecedentes_quirurgicos_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_antecedentes_traumaticos_onblur(oThis, iSeqRow) {
  do_ajax_form_antecedentes_validate_traumaticos();
  scCssBlur(oThis);
}

function sc_form_antecedentes_traumaticos_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_antecedentes_traumaticos_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_antecedentes_chk_ginob_onblur(oThis, iSeqRow) {
  do_ajax_form_antecedentes_validate_chk_ginob();
  scCssBlur(oThis);
}

function sc_form_antecedentes_chk_ginob_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_antecedentes_chk_ginob_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_antecedentes_gine_menarca_onblur(oThis, iSeqRow) {
  do_ajax_form_antecedentes_validate_gine_menarca();
  scCssBlur(oThis);
}

function sc_form_antecedentes_gine_menarca_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_antecedentes_gine_menarca_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_antecedentes_gine_ciclos_onblur(oThis, iSeqRow) {
  do_ajax_form_antecedentes_validate_gine_ciclos();
  scCssBlur(oThis);
}

function sc_form_antecedentes_gine_ciclos_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_antecedentes_gine_ciclos_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_antecedentes_gine_fur_onblur(oThis, iSeqRow) {
  do_ajax_form_antecedentes_validate_gine_fur();
  scCssBlur(oThis);
}

function sc_form_antecedentes_gine_fur_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_antecedentes_gine_fur_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_antecedentes_gine_planifica_onblur(oThis, iSeqRow) {
  do_ajax_form_antecedentes_validate_gine_planifica();
  scCssBlur(oThis);
}

function sc_form_antecedentes_gine_planifica_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_antecedentes_gine_planifica_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_antecedentes_gine_sex_activa_onblur(oThis, iSeqRow) {
  do_ajax_form_antecedentes_validate_gine_sex_activa();
  scCssBlur(oThis);
}

function sc_form_antecedentes_gine_sex_activa_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_antecedentes_gine_sex_activa_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_antecedentes_gine_obsevaciones_onblur(oThis, iSeqRow) {
  do_ajax_form_antecedentes_validate_gine_obsevaciones();
  scCssBlur(oThis);
}

function sc_form_antecedentes_gine_obsevaciones_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_antecedentes_gine_obsevaciones_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_antecedentes_obs_gestaciones_onblur(oThis, iSeqRow) {
  do_ajax_form_antecedentes_validate_obs_gestaciones();
  scCssBlur(oThis);
}

function sc_form_antecedentes_obs_gestaciones_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_antecedentes_obs_gestaciones_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_antecedentes_obs_partos_onblur(oThis, iSeqRow) {
  do_ajax_form_antecedentes_validate_obs_partos();
  scCssBlur(oThis);
}

function sc_form_antecedentes_obs_partos_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_antecedentes_obs_partos_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_antecedentes_obs_cesareas_onblur(oThis, iSeqRow) {
  do_ajax_form_antecedentes_validate_obs_cesareas();
  scCssBlur(oThis);
}

function sc_form_antecedentes_obs_cesareas_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_antecedentes_obs_cesareas_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_antecedentes_obs_upn_onblur(oThis, iSeqRow) {
  do_ajax_form_antecedentes_validate_obs_upn();
  scCssBlur(oThis);
}

function sc_form_antecedentes_obs_upn_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_antecedentes_obs_upn_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_antecedentes_obs_hijosvivos_onblur(oThis, iSeqRow) {
  do_ajax_form_antecedentes_validate_obs_hijosvivos();
  scCssBlur(oThis);
}

function sc_form_antecedentes_obs_hijosvivos_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_antecedentes_obs_hijosvivos_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_antecedentes_pulmonar_onblur(oThis, iSeqRow) {
  do_ajax_form_antecedentes_validate_pulmonar();
  scCssBlur(oThis);
}

function sc_form_antecedentes_pulmonar_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_antecedentes_pulmonar_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_antecedentes_chk_pulmonar_onblur(oThis, iSeqRow) {
  do_ajax_form_antecedentes_validate_chk_pulmonar();
  scCssBlur(oThis);
}

function sc_form_antecedentes_chk_pulmonar_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_antecedentes_chk_pulmonar_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_antecedentes_otros_fuma_onblur(oThis, iSeqRow) {
  do_ajax_form_antecedentes_validate_otros_fuma();
  scCssBlur(oThis);
}

function sc_form_antecedentes_otros_fuma_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_antecedentes_otros_fuma_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_antecedentes_chk_drogas_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_antecedentes_otros_psicoactivas_onblur(oThis, iSeqRow) {
  do_ajax_form_antecedentes_validate_otros_psicoactivas();
  scCssBlur(oThis);
}

function sc_form_antecedentes_otros_psicoactivas_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_antecedentes_otros_psicoactivas_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_antecedentes_chk_gastro_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_antecedentes_gastro_onblur(oThis, iSeqRow) {
  do_ajax_form_antecedentes_validate_gastro();
  scCssBlur(oThis);
}

function sc_form_antecedentes_gastro_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_antecedentes_gastro_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_antecedentes_chk_endocrino_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_antecedentes_endocrino_onblur(oThis, iSeqRow) {
  do_ajax_form_antecedentes_validate_endocrino();
  scCssBlur(oThis);
}

function sc_form_antecedentes_endocrino_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_antecedentes_endocrino_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_antecedentes_chk_hematologico_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_antecedentes_hematologico_onblur(oThis, iSeqRow) {
  do_ajax_form_antecedentes_validate_hematologico();
  scCssBlur(oThis);
}

function sc_form_antecedentes_hematologico_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_antecedentes_hematologico_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_antecedentes_chk_cardio_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_antecedentes_cardio_onblur(oThis, iSeqRow) {
  do_ajax_form_antecedentes_validate_cardio();
  scCssBlur(oThis);
}

function sc_form_antecedentes_cardio_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_antecedentes_cardio_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_antecedentes_chk_renal_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_antecedentes_renal_onblur(oThis, iSeqRow) {
  do_ajax_form_antecedentes_validate_renal();
  scCssBlur(oThis);
}

function sc_form_antecedentes_renal_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_antecedentes_renal_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_antecedentes_chk_infecciones_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_antecedentes_infecciones_onblur(oThis, iSeqRow) {
  do_ajax_form_antecedentes_validate_infecciones();
  scCssBlur(oThis);
}

function sc_form_antecedentes_infecciones_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_antecedentes_infecciones_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_antecedentes_chk_confisica_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_antecedentes_confisica_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_antecedentes_chk_neuro_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_antecedentes_neuro_onblur(oThis, iSeqRow) {
  do_ajax_form_antecedentes_validate_neuro();
  scCssBlur(oThis);
}

function sc_form_antecedentes_neuro_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_antecedentes_neuro_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_antecedentes_chk_anestesico_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_antecedentes_anestesico_onblur(oThis, iSeqRow) {
  do_ajax_form_antecedentes_validate_anestesico();
  scCssBlur(oThis);
}

function sc_form_antecedentes_anestesico_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_antecedentes_anestesico_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_antecedentes_drogas_onblur(oThis, iSeqRow) {
  do_ajax_form_antecedentes_validate_drogas();
  scCssBlur(oThis);
}

function sc_form_antecedentes_drogas_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_antecedentes_drogas_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_antecedentes_medicos_ocupacionales_onblur(oThis, iSeqRow) {
  do_ajax_form_antecedentes_validate_medicos_ocupacionales();
  scCssBlur(oThis);
}

function sc_form_antecedentes_medicos_ocupacionales_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_antecedentes_medicos_ocupacionales_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_antecedentes_opto_quirurgicos_onblur(oThis, iSeqRow) {
  do_ajax_form_antecedentes_validate_opto_quirurgicos();
  scCssBlur(oThis);
}

function sc_form_antecedentes_opto_quirurgicos_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_antecedentes_opto_quirurgicos_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_antecedentes_opto_correccion_onblur(oThis, iSeqRow) {
  do_ajax_form_antecedentes_validate_opto_correccion();
  scCssBlur(oThis);
}

function sc_form_antecedentes_opto_correccion_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_antecedentes_opto_correccion_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_antecedentes_opto_otros_onblur(oThis, iSeqRow) {
  do_ajax_form_antecedentes_validate_opto_otros();
  scCssBlur(oThis);
}

function sc_form_antecedentes_opto_otros_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_antecedentes_opto_otros_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_antecedentes_hist_alergias_onblur(oThis, iSeqRow) {
  do_ajax_form_antecedentes_validate_hist_alergias();
  scCssBlur(oThis);
}

function sc_form_antecedentes_hist_alergias_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_antecedentes_hist_alergias_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_antecedentes_hist_anestesico_onblur(oThis, iSeqRow) {
  do_ajax_form_antecedentes_validate_hist_anestesico();
  scCssBlur(oThis);
}

function sc_form_antecedentes_hist_anestesico_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_antecedentes_hist_anestesico_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_antecedentes_hist_cardio_onblur(oThis, iSeqRow) {
  do_ajax_form_antecedentes_validate_hist_cardio();
  scCssBlur(oThis);
}

function sc_form_antecedentes_hist_cardio_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_antecedentes_hist_cardio_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_antecedentes_hist_drogas_onblur(oThis, iSeqRow) {
  do_ajax_form_antecedentes_validate_hist_drogas();
  scCssBlur(oThis);
}

function sc_form_antecedentes_hist_drogas_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_antecedentes_hist_drogas_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_antecedentes_hist_endocrino_onblur(oThis, iSeqRow) {
  do_ajax_form_antecedentes_validate_hist_endocrino();
  scCssBlur(oThis);
}

function sc_form_antecedentes_hist_endocrino_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_antecedentes_hist_endocrino_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_antecedentes_hist_enffamiliares_onblur(oThis, iSeqRow) {
  do_ajax_form_antecedentes_validate_hist_enffamiliares();
  scCssBlur(oThis);
}

function sc_form_antecedentes_hist_enffamiliares_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_antecedentes_hist_enffamiliares_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_antecedentes_hist_enfpropias_onblur(oThis, iSeqRow) {
  do_ajax_form_antecedentes_validate_hist_enfpropias();
  scCssBlur(oThis);
}

function sc_form_antecedentes_hist_enfpropias_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_antecedentes_hist_enfpropias_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_antecedentes_hist_enfpsiquiatricas_onblur(oThis, iSeqRow) {
  do_ajax_form_antecedentes_validate_hist_enfpsiquiatricas();
  scCssBlur(oThis);
}

function sc_form_antecedentes_hist_enfpsiquiatricas_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_antecedentes_hist_enfpsiquiatricas_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_antecedentes_hist_gastro_onblur(oThis, iSeqRow) {
  do_ajax_form_antecedentes_validate_hist_gastro();
  scCssBlur(oThis);
}

function sc_form_antecedentes_hist_gastro_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_antecedentes_hist_gastro_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_antecedentes_hist_hematologico_onblur(oThis, iSeqRow) {
  do_ajax_form_antecedentes_validate_hist_hematologico();
  scCssBlur(oThis);
}

function sc_form_antecedentes_hist_hematologico_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_antecedentes_hist_hematologico_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_antecedentes_hist_infecciones_onblur(oThis, iSeqRow) {
  do_ajax_form_antecedentes_validate_hist_infecciones();
  scCssBlur(oThis);
}

function sc_form_antecedentes_hist_infecciones_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_antecedentes_hist_infecciones_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_antecedentes_hist_medicamentos_onblur(oThis, iSeqRow) {
  do_ajax_form_antecedentes_validate_hist_medicamentos();
  scCssBlur(oThis);
}

function sc_form_antecedentes_hist_medicamentos_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_antecedentes_hist_medicamentos_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_antecedentes_hist_neuro_onblur(oThis, iSeqRow) {
  do_ajax_form_antecedentes_validate_hist_neuro();
  scCssBlur(oThis);
}

function sc_form_antecedentes_hist_neuro_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_antecedentes_hist_neuro_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_antecedentes_hist_ocupacional_onblur(oThis, iSeqRow) {
  do_ajax_form_antecedentes_validate_hist_ocupacional();
  scCssBlur(oThis);
}

function sc_form_antecedentes_hist_ocupacional_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_antecedentes_hist_ocupacional_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_antecedentes_hist_pulmonar_onblur(oThis, iSeqRow) {
  do_ajax_form_antecedentes_validate_hist_pulmonar();
  scCssBlur(oThis);
}

function sc_form_antecedentes_hist_pulmonar_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_antecedentes_hist_pulmonar_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_antecedentes_hist_qirurgicos_onblur(oThis, iSeqRow) {
  do_ajax_form_antecedentes_validate_hist_qirurgicos();
  scCssBlur(oThis);
}

function sc_form_antecedentes_hist_qirurgicos_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_antecedentes_hist_qirurgicos_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_antecedentes_hist_renal_onblur(oThis, iSeqRow) {
  do_ajax_form_antecedentes_validate_hist_renal();
  scCssBlur(oThis);
}

function sc_form_antecedentes_hist_renal_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_antecedentes_hist_renal_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_antecedentes_hist_sustancias_onblur(oThis, iSeqRow) {
  do_ajax_form_antecedentes_validate_hist_sustancias();
  scCssBlur(oThis);
}

function sc_form_antecedentes_hist_sustancias_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_antecedentes_hist_sustancias_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_antecedentes_hist_traumaticos_onblur(oThis, iSeqRow) {
  do_ajax_form_antecedentes_validate_hist_traumaticos();
  scCssBlur(oThis);
}

function sc_form_antecedentes_hist_traumaticos_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_antecedentes_hist_traumaticos_onfocus(oThis, iSeqRow) {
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
	if ("4" == page) {
		displayChange_page_4(status);
	}
	if ("5" == page) {
		displayChange_page_5(status);
	}
	if ("6" == page) {
		displayChange_page_6(status);
	}
	if ("7" == page) {
		displayChange_page_7(status);
	}
	if ("8" == page) {
		displayChange_page_8(status);
	}
	if ("9" == page) {
		displayChange_page_9(status);
	}
	if ("10" == page) {
		displayChange_page_10(status);
	}
	if ("11" == page) {
		displayChange_page_11(status);
	}
	if ("12" == page) {
		displayChange_page_12(status);
	}
	if ("13" == page) {
		displayChange_page_13(status);
	}
	if ("14" == page) {
		displayChange_page_14(status);
	}
	if ("15" == page) {
		displayChange_page_15(status);
	}
	if ("16" == page) {
		displayChange_page_16(status);
	}
	if ("17" == page) {
		displayChange_page_17(status);
	}
	if ("18" == page) {
		displayChange_page_18(status);
	}
}

function displayChange_page_0(status) {
	displayChange_block("0", status);
	displayChange_block("1", status);
	displayChange_block("2", status);
	displayChange_block("3", status);
}

function displayChange_page_1(status) {
	displayChange_block("4", status);
}

function displayChange_page_2(status) {
	displayChange_block("5", status);
}

function displayChange_page_3(status) {
	displayChange_block("6", status);
}

function displayChange_page_4(status) {
	displayChange_block("7", status);
}

function displayChange_page_5(status) {
	displayChange_block("8", status);
}

function displayChange_page_6(status) {
	displayChange_block("9", status);
}

function displayChange_page_7(status) {
	displayChange_block("10", status);
}

function displayChange_page_8(status) {
	displayChange_block("11", status);
}

function displayChange_page_9(status) {
	displayChange_block("12", status);
}

function displayChange_page_10(status) {
	displayChange_block("13", status);
}

function displayChange_page_11(status) {
	displayChange_block("14", status);
}

function displayChange_page_12(status) {
	displayChange_block("15", status);
}

function displayChange_page_13(status) {
	displayChange_block("16", status);
}

function displayChange_page_14(status) {
	displayChange_block("17", status);
}

function displayChange_page_15(status) {
	displayChange_block("18", status);
}

function displayChange_page_16(status) {
	displayChange_block("19", status);
}

function displayChange_page_17(status) {
	displayChange_block("20", status);
}

function displayChange_page_18(status) {
	displayChange_block("21", status);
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
	if ("18" == block) {
		displayChange_block_18(status);
	}
	if ("19" == block) {
		displayChange_block_19(status);
	}
	if ("20" == block) {
		displayChange_block_20(status);
	}
	if ("21" == block) {
		displayChange_block_21(status);
	}
}

function displayChange_block_0(status) {
	displayChange_field("medicos_enfpropias", "", status);
	displayChange_field("hist_enfpropias", "", status);
}

function displayChange_block_1(status) {
	displayChange_field("medicos_enffamiliares", "", status);
	displayChange_field("hist_enffamiliares", "", status);
}

function displayChange_block_2(status) {
	displayChange_field("medicos_ocupacionales", "", status);
	displayChange_field("hist_ocupacional", "", status);
}

function displayChange_block_3(status) {
	displayChange_field("medicos_psiquiatricos", "", status);
	displayChange_field("hist_enfpsiquiatricas", "", status);
}

function displayChange_block_4(status) {
	displayChange_field("medicamentos", "", status);
	displayChange_field("hist_medicamentos", "", status);
}

function displayChange_block_5(status) {
	displayChange_field("alergias", "", status);
	displayChange_field("hist_alergias", "", status);
}

function displayChange_block_6(status) {
	displayChange_field("quirurgicos", "", status);
	displayChange_field("hist_qirurgicos", "", status);
}

function displayChange_block_7(status) {
	displayChange_field("traumaticos", "", status);
	displayChange_field("hist_traumaticos", "", status);
}

function displayChange_block_8(status) {
	displayChange_field("chk_ginob", "", status);
	displayChange_field("gine_menarca", "", status);
	displayChange_field("gine_ciclos", "", status);
	displayChange_field("gine_fur", "", status);
	displayChange_field("gine_planifica", "", status);
	displayChange_field("gine_sex_activa", "", status);
	displayChange_field("gine_obsevaciones", "", status);
}

function displayChange_block_9(status) {
	displayChange_field("obs_gestaciones", "", status);
	displayChange_field("obs_partos", "", status);
	displayChange_field("obs_cesareas", "", status);
	displayChange_field("obs_upn", "", status);
	displayChange_field("obs_hijosvivos", "", status);
}

function displayChange_block_10(status) {
	displayChange_field("otros_psicoactivas", "", status);
	displayChange_field("hist_sustancias", "", status);
	displayChange_field("otros_fuma", "", status);
}

function displayChange_block_11(status) {
	displayChange_field("chk_pulmonar", "", status);
	displayChange_field("pulmonar", "", status);
	displayChange_field("hist_pulmonar", "", status);
}

function displayChange_block_12(status) {
	displayChange_field("gastro", "", status);
	displayChange_field("hist_gastro", "", status);
}

function displayChange_block_13(status) {
	displayChange_field("endocrino", "", status);
	displayChange_field("hist_endocrino", "", status);
}

function displayChange_block_14(status) {
	displayChange_field("hematologico", "", status);
	displayChange_field("hist_hematologico", "", status);
}

function displayChange_block_15(status) {
	displayChange_field("cardio", "", status);
	displayChange_field("hist_cardio", "", status);
}

function displayChange_block_16(status) {
	displayChange_field("renal", "", status);
	displayChange_field("hist_renal", "", status);
}

function displayChange_block_17(status) {
	displayChange_field("infecciones", "", status);
	displayChange_field("hist_infecciones", "", status);
}

function displayChange_block_18(status) {
	displayChange_field("neuro", "", status);
	displayChange_field("hist_neuro", "", status);
}

function displayChange_block_19(status) {
	displayChange_field("anestesico", "", status);
	displayChange_field("hist_anestesico", "", status);
}

function displayChange_block_20(status) {
	displayChange_field("drogas", "", status);
	displayChange_field("hist_drogas", "", status);
}

function displayChange_block_21(status) {
	displayChange_field("opto_quirurgicos", "", status);
	displayChange_field("opto_correccion", "", status);
	displayChange_field("opto_otros", "", status);
}

function displayChange_row(row, status) {
	displayChange_field_medicos_enfpropias(row, status);
	displayChange_field_hist_enfpropias(row, status);
	displayChange_field_medicos_enffamiliares(row, status);
	displayChange_field_hist_enffamiliares(row, status);
	displayChange_field_medicos_ocupacionales(row, status);
	displayChange_field_hist_ocupacional(row, status);
	displayChange_field_medicos_psiquiatricos(row, status);
	displayChange_field_hist_enfpsiquiatricas(row, status);
	displayChange_field_medicamentos(row, status);
	displayChange_field_hist_medicamentos(row, status);
	displayChange_field_alergias(row, status);
	displayChange_field_hist_alergias(row, status);
	displayChange_field_quirurgicos(row, status);
	displayChange_field_hist_qirurgicos(row, status);
	displayChange_field_traumaticos(row, status);
	displayChange_field_hist_traumaticos(row, status);
	displayChange_field_chk_ginob(row, status);
	displayChange_field_gine_menarca(row, status);
	displayChange_field_gine_ciclos(row, status);
	displayChange_field_gine_fur(row, status);
	displayChange_field_gine_planifica(row, status);
	displayChange_field_gine_sex_activa(row, status);
	displayChange_field_gine_obsevaciones(row, status);
	displayChange_field_obs_gestaciones(row, status);
	displayChange_field_obs_partos(row, status);
	displayChange_field_obs_cesareas(row, status);
	displayChange_field_obs_upn(row, status);
	displayChange_field_obs_hijosvivos(row, status);
	displayChange_field_otros_psicoactivas(row, status);
	displayChange_field_hist_sustancias(row, status);
	displayChange_field_otros_fuma(row, status);
	displayChange_field_chk_pulmonar(row, status);
	displayChange_field_pulmonar(row, status);
	displayChange_field_hist_pulmonar(row, status);
	displayChange_field_gastro(row, status);
	displayChange_field_hist_gastro(row, status);
	displayChange_field_endocrino(row, status);
	displayChange_field_hist_endocrino(row, status);
	displayChange_field_hematologico(row, status);
	displayChange_field_hist_hematologico(row, status);
	displayChange_field_cardio(row, status);
	displayChange_field_hist_cardio(row, status);
	displayChange_field_renal(row, status);
	displayChange_field_hist_renal(row, status);
	displayChange_field_infecciones(row, status);
	displayChange_field_hist_infecciones(row, status);
	displayChange_field_neuro(row, status);
	displayChange_field_hist_neuro(row, status);
	displayChange_field_anestesico(row, status);
	displayChange_field_hist_anestesico(row, status);
	displayChange_field_drogas(row, status);
	displayChange_field_hist_drogas(row, status);
	displayChange_field_opto_quirurgicos(row, status);
	displayChange_field_opto_correccion(row, status);
	displayChange_field_opto_otros(row, status);
}

function displayChange_field(field, row, status) {
	if ("medicos_enfpropias" == field) {
		displayChange_field_medicos_enfpropias(row, status);
	}
	if ("hist_enfpropias" == field) {
		displayChange_field_hist_enfpropias(row, status);
	}
	if ("medicos_enffamiliares" == field) {
		displayChange_field_medicos_enffamiliares(row, status);
	}
	if ("hist_enffamiliares" == field) {
		displayChange_field_hist_enffamiliares(row, status);
	}
	if ("medicos_ocupacionales" == field) {
		displayChange_field_medicos_ocupacionales(row, status);
	}
	if ("hist_ocupacional" == field) {
		displayChange_field_hist_ocupacional(row, status);
	}
	if ("medicos_psiquiatricos" == field) {
		displayChange_field_medicos_psiquiatricos(row, status);
	}
	if ("hist_enfpsiquiatricas" == field) {
		displayChange_field_hist_enfpsiquiatricas(row, status);
	}
	if ("medicamentos" == field) {
		displayChange_field_medicamentos(row, status);
	}
	if ("hist_medicamentos" == field) {
		displayChange_field_hist_medicamentos(row, status);
	}
	if ("alergias" == field) {
		displayChange_field_alergias(row, status);
	}
	if ("hist_alergias" == field) {
		displayChange_field_hist_alergias(row, status);
	}
	if ("quirurgicos" == field) {
		displayChange_field_quirurgicos(row, status);
	}
	if ("hist_qirurgicos" == field) {
		displayChange_field_hist_qirurgicos(row, status);
	}
	if ("traumaticos" == field) {
		displayChange_field_traumaticos(row, status);
	}
	if ("hist_traumaticos" == field) {
		displayChange_field_hist_traumaticos(row, status);
	}
	if ("chk_ginob" == field) {
		displayChange_field_chk_ginob(row, status);
	}
	if ("gine_menarca" == field) {
		displayChange_field_gine_menarca(row, status);
	}
	if ("gine_ciclos" == field) {
		displayChange_field_gine_ciclos(row, status);
	}
	if ("gine_fur" == field) {
		displayChange_field_gine_fur(row, status);
	}
	if ("gine_planifica" == field) {
		displayChange_field_gine_planifica(row, status);
	}
	if ("gine_sex_activa" == field) {
		displayChange_field_gine_sex_activa(row, status);
	}
	if ("gine_obsevaciones" == field) {
		displayChange_field_gine_obsevaciones(row, status);
	}
	if ("obs_gestaciones" == field) {
		displayChange_field_obs_gestaciones(row, status);
	}
	if ("obs_partos" == field) {
		displayChange_field_obs_partos(row, status);
	}
	if ("obs_cesareas" == field) {
		displayChange_field_obs_cesareas(row, status);
	}
	if ("obs_upn" == field) {
		displayChange_field_obs_upn(row, status);
	}
	if ("obs_hijosvivos" == field) {
		displayChange_field_obs_hijosvivos(row, status);
	}
	if ("otros_psicoactivas" == field) {
		displayChange_field_otros_psicoactivas(row, status);
	}
	if ("hist_sustancias" == field) {
		displayChange_field_hist_sustancias(row, status);
	}
	if ("otros_fuma" == field) {
		displayChange_field_otros_fuma(row, status);
	}
	if ("chk_pulmonar" == field) {
		displayChange_field_chk_pulmonar(row, status);
	}
	if ("pulmonar" == field) {
		displayChange_field_pulmonar(row, status);
	}
	if ("hist_pulmonar" == field) {
		displayChange_field_hist_pulmonar(row, status);
	}
	if ("gastro" == field) {
		displayChange_field_gastro(row, status);
	}
	if ("hist_gastro" == field) {
		displayChange_field_hist_gastro(row, status);
	}
	if ("endocrino" == field) {
		displayChange_field_endocrino(row, status);
	}
	if ("hist_endocrino" == field) {
		displayChange_field_hist_endocrino(row, status);
	}
	if ("hematologico" == field) {
		displayChange_field_hematologico(row, status);
	}
	if ("hist_hematologico" == field) {
		displayChange_field_hist_hematologico(row, status);
	}
	if ("cardio" == field) {
		displayChange_field_cardio(row, status);
	}
	if ("hist_cardio" == field) {
		displayChange_field_hist_cardio(row, status);
	}
	if ("renal" == field) {
		displayChange_field_renal(row, status);
	}
	if ("hist_renal" == field) {
		displayChange_field_hist_renal(row, status);
	}
	if ("infecciones" == field) {
		displayChange_field_infecciones(row, status);
	}
	if ("hist_infecciones" == field) {
		displayChange_field_hist_infecciones(row, status);
	}
	if ("neuro" == field) {
		displayChange_field_neuro(row, status);
	}
	if ("hist_neuro" == field) {
		displayChange_field_hist_neuro(row, status);
	}
	if ("anestesico" == field) {
		displayChange_field_anestesico(row, status);
	}
	if ("hist_anestesico" == field) {
		displayChange_field_hist_anestesico(row, status);
	}
	if ("drogas" == field) {
		displayChange_field_drogas(row, status);
	}
	if ("hist_drogas" == field) {
		displayChange_field_hist_drogas(row, status);
	}
	if ("opto_quirurgicos" == field) {
		displayChange_field_opto_quirurgicos(row, status);
	}
	if ("opto_correccion" == field) {
		displayChange_field_opto_correccion(row, status);
	}
	if ("opto_otros" == field) {
		displayChange_field_opto_otros(row, status);
	}
}

function displayChange_field_medicos_enfpropias(row, status) {
}

function displayChange_field_hist_enfpropias(row, status) {
}

function displayChange_field_medicos_enffamiliares(row, status) {
}

function displayChange_field_hist_enffamiliares(row, status) {
}

function displayChange_field_medicos_ocupacionales(row, status) {
}

function displayChange_field_hist_ocupacional(row, status) {
}

function displayChange_field_medicos_psiquiatricos(row, status) {
}

function displayChange_field_hist_enfpsiquiatricas(row, status) {
}

function displayChange_field_medicamentos(row, status) {
}

function displayChange_field_hist_medicamentos(row, status) {
}

function displayChange_field_alergias(row, status) {
}

function displayChange_field_hist_alergias(row, status) {
}

function displayChange_field_quirurgicos(row, status) {
}

function displayChange_field_hist_qirurgicos(row, status) {
}

function displayChange_field_traumaticos(row, status) {
}

function displayChange_field_hist_traumaticos(row, status) {
}

function displayChange_field_chk_ginob(row, status) {
}

function displayChange_field_gine_menarca(row, status) {
}

function displayChange_field_gine_ciclos(row, status) {
}

function displayChange_field_gine_fur(row, status) {
}

function displayChange_field_gine_planifica(row, status) {
}

function displayChange_field_gine_sex_activa(row, status) {
}

function displayChange_field_gine_obsevaciones(row, status) {
}

function displayChange_field_obs_gestaciones(row, status) {
}

function displayChange_field_obs_partos(row, status) {
}

function displayChange_field_obs_cesareas(row, status) {
}

function displayChange_field_obs_upn(row, status) {
}

function displayChange_field_obs_hijosvivos(row, status) {
}

function displayChange_field_otros_psicoactivas(row, status) {
}

function displayChange_field_hist_sustancias(row, status) {
}

function displayChange_field_otros_fuma(row, status) {
}

function displayChange_field_chk_pulmonar(row, status) {
}

function displayChange_field_pulmonar(row, status) {
}

function displayChange_field_hist_pulmonar(row, status) {
}

function displayChange_field_gastro(row, status) {
}

function displayChange_field_hist_gastro(row, status) {
}

function displayChange_field_endocrino(row, status) {
}

function displayChange_field_hist_endocrino(row, status) {
}

function displayChange_field_hematologico(row, status) {
}

function displayChange_field_hist_hematologico(row, status) {
}

function displayChange_field_cardio(row, status) {
}

function displayChange_field_hist_cardio(row, status) {
}

function displayChange_field_renal(row, status) {
}

function displayChange_field_hist_renal(row, status) {
}

function displayChange_field_infecciones(row, status) {
}

function displayChange_field_hist_infecciones(row, status) {
}

function displayChange_field_neuro(row, status) {
}

function displayChange_field_hist_neuro(row, status) {
}

function displayChange_field_anestesico(row, status) {
}

function displayChange_field_hist_anestesico(row, status) {
}

function displayChange_field_drogas(row, status) {
}

function displayChange_field_hist_drogas(row, status) {
}

function displayChange_field_opto_quirurgicos(row, status) {
}

function displayChange_field_opto_correccion(row, status) {
}

function displayChange_field_opto_otros(row, status) {
}

function scRecreateSelect2() {
}
function scResetPagesDisplay() {
	$(".sc-form-page").show();
}

function scHidePage(pageNo) {
	$("#id_form_antecedentes_form" + pageNo).hide();
}

function scCheckNoPageSelected() {
	if (!$(".sc-form-page").filter(".scTabActive").filter(":visible").length) {
		var inactiveTabs = $(".sc-form-page").filter(".scTabInactive").filter(":visible");
		if (inactiveTabs.length) {
			var tabNo = $(inactiveTabs[0]).attr("id").substr(25);
		}
	}
}
var sc_jq_calendar_value = {};

function scJQCalendarAdd(iSeqRow) {
  $("#id_sc_field_gine_fur" + iSeqRow).datepicker({
    beforeShow: function(input, inst) {
      var $oField = $(this),
          aParts  = $oField.val().split(" "),
          sTime   = "";
      sc_jq_calendar_value["#id_sc_field_gine_fur" + iSeqRow] = $oField.val();
    },
    onClose: function(dateText, inst) {
      do_ajax_form_antecedentes_validate_gine_fur(iSeqRow);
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
    dateFormat: "<?php echo $this->jqueryCalendarDtFormat("" . str_replace(array('/', 'aaaa', $_SESSION['scriptcase']['reg_conf']['date_sep']), array('', 'yyyy', ''), $this->field_config['gine_fur']['date_format']) . "", "" . $_SESSION['scriptcase']['reg_conf']['date_sep'] . ""); ?>",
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
  $("#id_sc_field_obs_upn" + iSeqRow).datepicker({
    beforeShow: function(input, inst) {
      var $oField = $(this),
          aParts  = $oField.val().split(" "),
          sTime   = "";
      sc_jq_calendar_value["#id_sc_field_obs_upn" + iSeqRow] = $oField.val();
    },
    onClose: function(dateText, inst) {
      do_ajax_form_antecedentes_validate_obs_upn(iSeqRow);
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
    dateFormat: "<?php echo $this->jqueryCalendarDtFormat("" . str_replace(array('/', 'aaaa', $_SESSION['scriptcase']['reg_conf']['date_sep']), array('', 'yyyy', ''), $this->field_config['obs_upn']['date_format']) . "", "" . $_SESSION['scriptcase']['reg_conf']['date_sep'] . ""); ?>",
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
                         $(t).html("<a href=\"javascript:nm_mostra_doc('0', '"+rs2+"', 'form_antecedentes')\">"+$('#id_read_on_'+field+iSeqRow).text()+"</a>");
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

