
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
      case 'sv_presion_sistolica':
      case 'sv_presion_diastolica':
      case 'sv_frec_respiratoria':
      case 'sv_frec_cardiaca':
      case 'sv_temperatura':
      case 'id_examenfisico':
      case 'typ_peso':
      case 'typ_talla':
      case 'typ_imc':
      case 'typ_perimetro_abdominal':
      case 'typ_interpretacion':
      case 'typ_lateralidad_dominante':
      case 'cabeza_cuero_cabelludo':
      case 'cabeza_otro':
      case 'ojos_escleras':
      case 'ojos_estrabismo':
      case 'ojos_hiperemia':
      case 'ojos_pupilas':
      case 'ojos_otro':
      case 'oidos_exam_externo':
      case 'oidos_timpanos':
      case 'oidos_otro':
      case 'nariz_tabique':
      case 'nariz_rinorrea':
      case 'nariz_sangrado':
      case 'nariz_otro':
      case 'boca_mucosa_oral':
      case 'boca_dentadura':
      case 'boca_otro':
      case 'cuello_movilidad':
      case 'cuello_masas':
      case 'cuello_adenopatias':
      case 'cuello_ing_yugular':
      case 'cuello_otro':
      case 'torax_expansion':
      case 'torax_ganglios':
      case 'torax_mamas':
      case 'torax_otro':
      case 'cardio_ruidos':
      case 'cardio_auscultacion':
      case 'cardio_otros':
      case 'abdomen_inspeccion':
      case 'abdomen_palpacion':
      case 'abdomen_auscultacion':
      case 'abdomen_otros':
      case 'genitales_externos':
      case 'genitales_tacto':
      case 'genitales_otro':
      case 'osteomus_articulaciones':
      case 'osteomus_otro':
      case 'piel_faneras':
      case 'piel_otro':
      case 'neuro_fuerza':
      case 'neuro_sensibilidad':
      case 'neuro_otro':
      case 'extrem_inspeccion':
      case 'extrem_deformidad':
      case 'extrem_edemas':
      case 'extrem_otros':
      case 'otros_hallazgos':
      case 'consulta':
      case 'control':
        sc_exib_ocult_pag('gs_form_examen_fisico_form0');
        break;
      case 'alturas_romberg':
      case 'alturas_dedonariz':
      case 'alturas_marchaciegas':
      case 'alturas_escalones':
      case 'alturas_observaciones':
        sc_exib_ocult_pag('gs_form_examen_fisico_form1');
        break;
      case 'postura_simetria_homb':
      case 'postura_simetria_cadera':
      case 'postura_abdomen':
      case 'postura_cabeza':
      case 'postura_hombros':
      case 'postura_miembrosinf':
      case 'postura_miembrossup':
      case 'postura_pelvis':
      case 'postura_tronco':
      case 'postura_otros':
      case 'arcos_codo_ext_180':
      case 'arcos_codo_flex_145':
      case 'arcos_codo_prona_90':
      case 'arcos_codo_supina_90':
      case 'arcos_cuello_cervical_ext30':
      case 'arcos_cuello_cervical_inc30':
      case 'arcos_cuello_cervical_rot30':
      case 'arcos_dedos_mano_abduc_20':
      case 'arcos_dedos_mano_ext40':
      case 'arcos_dedos_mano_flex90':
      case 'arcos_hombro_abdu_180':
      case 'arcos_hombro_abdu_3045':
      case 'arcos_hombro_circundiccion360':
      case 'arcos_hombro_ext30':
      case 'arcos_hombro_flex180':
      case 'arcos_hombro_rota_ext90':
      case 'arcos_hombro_rota_int90':
      case 'arcos_muneca_desv_ext45':
      case 'arcos_muneca_desv_int15':
      case 'arcos_muneca_flex_dors_80':
      case 'arcos_muneca_flex_pal_85':
      case 'miemsup_finkel_d':
      case 'miemsup_finkel_i':
      case 'miemsup_tinel_d':
      case 'miemsup__tinel_i':
      case 'miemsup_phalen_d':
      case 'miemsup_phalen_i':
      case 'miemsup_pinz_der':
      case 'miemsup_pinz_izq':
      case 'miemsup_epicon_d':
      case 'miemsup_epicon_i':
      case 'miemsup_otro':
      case 'mieminf_lassegue_d':
      case 'miemsup_lassegue_i':
      case 'miemsup_pulsos_per':
      case 'miemsup_otros':
      case 'columna_cifosis_dorsal':
      case 'columna_espalda_plana':
      case 'columna_lordosis_cervical':
      case 'columna_lordosis_lumbar':
      case 'columna_rectificacion':
      case 'columna_rotoescoliosis':
      case 'columna_prueba_schrober':
      case 'columna_alineacion':
      case 'columna_testwells':
      case 'columna_flex_lateral':
      case 'columna_rotacion':
      case 'columna_dolor':
      case 'columna_masas':
      case 'columna_otros':
        sc_exib_ocult_pag('gs_form_examen_fisico_form2');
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
  scEventControl_data["sv_presion_sistolica" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["sv_presion_diastolica" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["sv_frec_respiratoria" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["sv_frec_cardiaca" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["sv_temperatura" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["id_examenfisico" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["typ_peso" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["typ_talla" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["typ_imc" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["typ_perimetro_abdominal" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["typ_interpretacion" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["typ_lateralidad_dominante" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cabeza_cuero_cabelludo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cabeza_otro" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["ojos_escleras" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["ojos_estrabismo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["ojos_hiperemia" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["ojos_pupilas" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["ojos_otro" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["oidos_exam_externo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["oidos_timpanos" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["oidos_otro" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["nariz_tabique" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["nariz_rinorrea" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["nariz_sangrado" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["nariz_otro" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["boca_mucosa_oral" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["boca_dentadura" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["boca_otro" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cuello_movilidad" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cuello_masas" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cuello_adenopatias" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cuello_ing_yugular" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cuello_otro" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["torax_expansion" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["torax_ganglios" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["torax_mamas" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["torax_otro" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cardio_ruidos" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cardio_auscultacion" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cardio_otros" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["abdomen_inspeccion" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["abdomen_palpacion" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["abdomen_auscultacion" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["abdomen_otros" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["genitales_externos" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["genitales_tacto" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["genitales_otro" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["osteomus_articulaciones" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["osteomus_otro" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["piel_faneras" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["piel_otro" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["neuro_fuerza" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["neuro_sensibilidad" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["neuro_otro" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["extrem_inspeccion" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["extrem_deformidad" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["extrem_edemas" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["extrem_otros" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["otros_hallazgos" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["consulta" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["control" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["alturas_romberg" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["alturas_dedonariz" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["alturas_marchaciegas" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["alturas_escalones" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["alturas_observaciones" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["postura_simetria_homb" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["postura_simetria_cadera" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["postura_abdomen" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["postura_cabeza" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["postura_hombros" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["postura_miembrosinf" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["postura_miembrossup" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["postura_pelvis" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["postura_tronco" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["postura_otros" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["arcos_codo_ext_180" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["arcos_codo_flex_145" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["arcos_codo_prona_90" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["arcos_codo_supina_90" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["arcos_cuello_cervical_ext30" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["arcos_cuello_cervical_inc30" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["arcos_cuello_cervical_rot30" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["arcos_dedos_mano_abduc_20" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["arcos_dedos_mano_ext40" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["arcos_dedos_mano_flex90" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["arcos_hombro_abdu_180" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["arcos_hombro_abdu_3045" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["arcos_hombro_circundiccion360" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["arcos_hombro_ext30" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["arcos_hombro_flex180" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["arcos_hombro_rota_ext90" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["arcos_hombro_rota_int90" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["arcos_muneca_desv_ext45" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["arcos_muneca_desv_int15" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["arcos_muneca_flex_dors_80" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["arcos_muneca_flex_pal_85" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["miemsup_finkel_d" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["miemsup_finkel_i" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["miemsup_tinel_d" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["miemsup__tinel_i" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["miemsup_phalen_d" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["miemsup_phalen_i" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["miemsup_pinz_der" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["miemsup_pinz_izq" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["miemsup_epicon_d" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["miemsup_epicon_i" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["miemsup_otro" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["mieminf_lassegue_d" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["miemsup_lassegue_i" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["miemsup_pulsos_per" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["miemsup_otros" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["columna_cifosis_dorsal" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["columna_espalda_plana" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["columna_lordosis_cervical" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["columna_lordosis_lumbar" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["columna_rectificacion" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["columna_rotoescoliosis" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["columna_prueba_schrober" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["columna_alineacion" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["columna_testwells" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["columna_flex_lateral" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["columna_rotacion" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["columna_dolor" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["columna_masas" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["columna_otros" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["sv_presion_sistolica" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["sv_presion_sistolica" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["sv_presion_diastolica" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["sv_presion_diastolica" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["sv_frec_respiratoria" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["sv_frec_respiratoria" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["sv_frec_cardiaca" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["sv_frec_cardiaca" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["sv_temperatura" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["sv_temperatura" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["id_examenfisico" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["id_examenfisico" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["typ_peso" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["typ_peso" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["typ_talla" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["typ_talla" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["typ_imc" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["typ_imc" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["typ_perimetro_abdominal" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["typ_perimetro_abdominal" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["typ_interpretacion" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["typ_interpretacion" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["typ_lateralidad_dominante" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["typ_lateralidad_dominante" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cabeza_cuero_cabelludo" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cabeza_cuero_cabelludo" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cabeza_otro" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cabeza_otro" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["ojos_escleras" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["ojos_escleras" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["ojos_estrabismo" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["ojos_estrabismo" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["ojos_hiperemia" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["ojos_hiperemia" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["ojos_pupilas" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["ojos_pupilas" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["ojos_otro" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["ojos_otro" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["oidos_exam_externo" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["oidos_exam_externo" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["oidos_timpanos" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["oidos_timpanos" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["oidos_otro" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["oidos_otro" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["nariz_tabique" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["nariz_tabique" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["nariz_rinorrea" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["nariz_rinorrea" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["nariz_sangrado" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["nariz_sangrado" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["nariz_otro" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["nariz_otro" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["boca_mucosa_oral" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["boca_mucosa_oral" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["boca_dentadura" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["boca_dentadura" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["boca_otro" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["boca_otro" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cuello_movilidad" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cuello_movilidad" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cuello_masas" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cuello_masas" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cuello_adenopatias" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cuello_adenopatias" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cuello_ing_yugular" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cuello_ing_yugular" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cuello_otro" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cuello_otro" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["torax_expansion" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["torax_expansion" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["torax_ganglios" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["torax_ganglios" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["torax_mamas" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["torax_mamas" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["torax_otro" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["torax_otro" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cardio_ruidos" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cardio_ruidos" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cardio_auscultacion" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cardio_auscultacion" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cardio_otros" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cardio_otros" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["abdomen_inspeccion" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["abdomen_inspeccion" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["abdomen_palpacion" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["abdomen_palpacion" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["abdomen_auscultacion" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["abdomen_auscultacion" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["abdomen_otros" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["abdomen_otros" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["genitales_externos" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["genitales_externos" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["genitales_tacto" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["genitales_tacto" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["genitales_otro" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["genitales_otro" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["osteomus_articulaciones" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["osteomus_articulaciones" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["osteomus_otro" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["osteomus_otro" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["piel_faneras" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["piel_faneras" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["piel_otro" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["piel_otro" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["neuro_fuerza" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["neuro_fuerza" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["neuro_sensibilidad" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["neuro_sensibilidad" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["neuro_otro" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["neuro_otro" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["extrem_inspeccion" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["extrem_inspeccion" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["extrem_deformidad" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["extrem_deformidad" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["extrem_edemas" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["extrem_edemas" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["extrem_otros" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["extrem_otros" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["otros_hallazgos" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["otros_hallazgos" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["consulta" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["consulta" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["control" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["control" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["alturas_romberg" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["alturas_romberg" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["alturas_dedonariz" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["alturas_dedonariz" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["alturas_marchaciegas" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["alturas_marchaciegas" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["alturas_escalones" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["alturas_escalones" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["alturas_observaciones" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["alturas_observaciones" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["postura_simetria_homb" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["postura_simetria_homb" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["postura_simetria_cadera" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["postura_simetria_cadera" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["postura_abdomen" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["postura_abdomen" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["postura_cabeza" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["postura_cabeza" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["postura_hombros" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["postura_hombros" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["postura_miembrosinf" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["postura_miembrosinf" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["postura_miembrossup" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["postura_miembrossup" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["postura_pelvis" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["postura_pelvis" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["postura_tronco" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["postura_tronco" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["postura_otros" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["postura_otros" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["arcos_codo_ext_180" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["arcos_codo_ext_180" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["arcos_codo_flex_145" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["arcos_codo_flex_145" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["arcos_codo_prona_90" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["arcos_codo_prona_90" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["arcos_codo_supina_90" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["arcos_codo_supina_90" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["arcos_cuello_cervical_ext30" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["arcos_cuello_cervical_ext30" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["arcos_cuello_cervical_inc30" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["arcos_cuello_cervical_inc30" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["arcos_cuello_cervical_rot30" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["arcos_cuello_cervical_rot30" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["arcos_dedos_mano_abduc_20" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["arcos_dedos_mano_abduc_20" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["arcos_dedos_mano_ext40" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["arcos_dedos_mano_ext40" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["arcos_dedos_mano_flex90" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["arcos_dedos_mano_flex90" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["arcos_hombro_abdu_180" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["arcos_hombro_abdu_180" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["arcos_hombro_abdu_3045" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["arcos_hombro_abdu_3045" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["arcos_hombro_circundiccion360" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["arcos_hombro_circundiccion360" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["arcos_hombro_ext30" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["arcos_hombro_ext30" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["arcos_hombro_flex180" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["arcos_hombro_flex180" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["arcos_hombro_rota_ext90" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["arcos_hombro_rota_ext90" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["arcos_hombro_rota_int90" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["arcos_hombro_rota_int90" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["arcos_muneca_desv_ext45" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["arcos_muneca_desv_ext45" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["arcos_muneca_desv_int15" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["arcos_muneca_desv_int15" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["arcos_muneca_flex_dors_80" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["arcos_muneca_flex_dors_80" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["arcos_muneca_flex_pal_85" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["arcos_muneca_flex_pal_85" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["miemsup_finkel_d" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["miemsup_finkel_d" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["miemsup_finkel_i" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["miemsup_finkel_i" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["miemsup_tinel_d" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["miemsup_tinel_d" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["miemsup__tinel_i" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["miemsup__tinel_i" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["miemsup_phalen_d" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["miemsup_phalen_d" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["miemsup_phalen_i" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["miemsup_phalen_i" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["miemsup_pinz_der" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["miemsup_pinz_der" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["miemsup_pinz_izq" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["miemsup_pinz_izq" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["miemsup_epicon_d" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["miemsup_epicon_d" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["miemsup_epicon_i" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["miemsup_epicon_i" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["miemsup_otro" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["miemsup_otro" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["mieminf_lassegue_d" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["mieminf_lassegue_d" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["miemsup_lassegue_i" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["miemsup_lassegue_i" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["miemsup_pulsos_per" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["miemsup_pulsos_per" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["miemsup_otros" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["miemsup_otros" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["columna_cifosis_dorsal" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["columna_cifosis_dorsal" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["columna_espalda_plana" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["columna_espalda_plana" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["columna_lordosis_cervical" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["columna_lordosis_cervical" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["columna_lordosis_lumbar" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["columna_lordosis_lumbar" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["columna_rectificacion" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["columna_rectificacion" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["columna_rotoescoliosis" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["columna_rotoescoliosis" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["columna_prueba_schrober" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["columna_prueba_schrober" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["columna_alineacion" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["columna_alineacion" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["columna_testwells" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["columna_testwells" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["columna_flex_lateral" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["columna_flex_lateral" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["columna_rotacion" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["columna_rotacion" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["columna_dolor" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["columna_dolor" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["columna_masas" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["columna_masas" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["columna_otros" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["columna_otros" + iSeqRow]["change"]) {
    return true;
  }
  return false;
} // scEventControl_active

function scEventControl_onFocus(oField, iSeq) {
  var fieldId, fieldName;
  fieldId = $(oField).attr("id");
  fieldName = fieldId.substr(12);
  scEventControl_data[fieldName]["blur"] = true;
  if ("typ_peso" + iSeq == fieldName) {
    scEventControl_data[fieldName]["change"]   = true;
    scEventControl_data[fieldName]["original"] = $(oField).val();
    scEventControl_data[fieldName]["calculated"] = $(oField).val();
    return;
  }
  if ("typ_talla" + iSeq == fieldName) {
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
  $('#id_sc_field_id_examenfisico' + iSeqRow).bind('blur', function() { sc_gs_form_examen_fisico_id_examenfisico_onblur(this, iSeqRow) })
                                             .bind('change', function() { sc_gs_form_examen_fisico_id_examenfisico_onchange(this, iSeqRow) })
                                             .bind('focus', function() { sc_gs_form_examen_fisico_id_examenfisico_onfocus(this, iSeqRow) });
  $('#id_sc_field_consulta' + iSeqRow).bind('blur', function() { sc_gs_form_examen_fisico_consulta_onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_gs_form_examen_fisico_consulta_onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_gs_form_examen_fisico_consulta_onfocus(this, iSeqRow) });
  $('#id_sc_field_control' + iSeqRow).bind('blur', function() { sc_gs_form_examen_fisico_control_onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_gs_form_examen_fisico_control_onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_gs_form_examen_fisico_control_onfocus(this, iSeqRow) });
  $('#id_sc_field_sv_presion_diastolica' + iSeqRow).bind('blur', function() { sc_gs_form_examen_fisico_sv_presion_diastolica_onblur(this, iSeqRow) })
                                                   .bind('change', function() { sc_gs_form_examen_fisico_sv_presion_diastolica_onchange(this, iSeqRow) })
                                                   .bind('focus', function() { sc_gs_form_examen_fisico_sv_presion_diastolica_onfocus(this, iSeqRow) });
  $('#id_sc_field_sv_presion_sistolica' + iSeqRow).bind('blur', function() { sc_gs_form_examen_fisico_sv_presion_sistolica_onblur(this, iSeqRow) })
                                                  .bind('change', function() { sc_gs_form_examen_fisico_sv_presion_sistolica_onchange(this, iSeqRow) })
                                                  .bind('focus', function() { sc_gs_form_examen_fisico_sv_presion_sistolica_onfocus(this, iSeqRow) });
  $('#id_sc_field_sv_frec_respiratoria' + iSeqRow).bind('blur', function() { sc_gs_form_examen_fisico_sv_frec_respiratoria_onblur(this, iSeqRow) })
                                                  .bind('change', function() { sc_gs_form_examen_fisico_sv_frec_respiratoria_onchange(this, iSeqRow) })
                                                  .bind('focus', function() { sc_gs_form_examen_fisico_sv_frec_respiratoria_onfocus(this, iSeqRow) });
  $('#id_sc_field_sv_frec_cardiaca' + iSeqRow).bind('blur', function() { sc_gs_form_examen_fisico_sv_frec_cardiaca_onblur(this, iSeqRow) })
                                              .bind('change', function() { sc_gs_form_examen_fisico_sv_frec_cardiaca_onchange(this, iSeqRow) })
                                              .bind('focus', function() { sc_gs_form_examen_fisico_sv_frec_cardiaca_onfocus(this, iSeqRow) });
  $('#id_sc_field_sv_temperatura' + iSeqRow).bind('blur', function() { sc_gs_form_examen_fisico_sv_temperatura_onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_gs_form_examen_fisico_sv_temperatura_onchange(this, iSeqRow) })
                                            .bind('focus', function() { sc_gs_form_examen_fisico_sv_temperatura_onfocus(this, iSeqRow) });
  $('#id_sc_field_typ_peso' + iSeqRow).bind('blur', function() { sc_gs_form_examen_fisico_typ_peso_onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_gs_form_examen_fisico_typ_peso_onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_gs_form_examen_fisico_typ_peso_onfocus(this, iSeqRow) });
  $('#id_sc_field_typ_talla' + iSeqRow).bind('blur', function() { sc_gs_form_examen_fisico_typ_talla_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_gs_form_examen_fisico_typ_talla_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_gs_form_examen_fisico_typ_talla_onfocus(this, iSeqRow) });
  $('#id_sc_field_typ_imc' + iSeqRow).bind('blur', function() { sc_gs_form_examen_fisico_typ_imc_onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_gs_form_examen_fisico_typ_imc_onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_gs_form_examen_fisico_typ_imc_onfocus(this, iSeqRow) });
  $('#id_sc_field_typ_perimetro_abdominal' + iSeqRow).bind('blur', function() { sc_gs_form_examen_fisico_typ_perimetro_abdominal_onblur(this, iSeqRow) })
                                                     .bind('change', function() { sc_gs_form_examen_fisico_typ_perimetro_abdominal_onchange(this, iSeqRow) })
                                                     .bind('focus', function() { sc_gs_form_examen_fisico_typ_perimetro_abdominal_onfocus(this, iSeqRow) });
  $('#id_sc_field_typ_interpretacion' + iSeqRow).bind('blur', function() { sc_gs_form_examen_fisico_typ_interpretacion_onblur(this, iSeqRow) })
                                                .bind('change', function() { sc_gs_form_examen_fisico_typ_interpretacion_onchange(this, iSeqRow) })
                                                .bind('focus', function() { sc_gs_form_examen_fisico_typ_interpretacion_onfocus(this, iSeqRow) });
  $('#id_sc_field_typ_lateralidad_dominante' + iSeqRow).bind('blur', function() { sc_gs_form_examen_fisico_typ_lateralidad_dominante_onblur(this, iSeqRow) })
                                                       .bind('change', function() { sc_gs_form_examen_fisico_typ_lateralidad_dominante_onchange(this, iSeqRow) })
                                                       .bind('focus', function() { sc_gs_form_examen_fisico_typ_lateralidad_dominante_onfocus(this, iSeqRow) });
  $('#id_sc_field_cabeza_cuero_cabelludo' + iSeqRow).bind('blur', function() { sc_gs_form_examen_fisico_cabeza_cuero_cabelludo_onblur(this, iSeqRow) })
                                                    .bind('change', function() { sc_gs_form_examen_fisico_cabeza_cuero_cabelludo_onchange(this, iSeqRow) })
                                                    .bind('focus', function() { sc_gs_form_examen_fisico_cabeza_cuero_cabelludo_onfocus(this, iSeqRow) });
  $('#id_sc_field_cabeza_otro' + iSeqRow).bind('blur', function() { sc_gs_form_examen_fisico_cabeza_otro_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_gs_form_examen_fisico_cabeza_otro_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_gs_form_examen_fisico_cabeza_otro_onfocus(this, iSeqRow) });
  $('#id_sc_field_ojos_escleras' + iSeqRow).bind('blur', function() { sc_gs_form_examen_fisico_ojos_escleras_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_gs_form_examen_fisico_ojos_escleras_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_gs_form_examen_fisico_ojos_escleras_onfocus(this, iSeqRow) });
  $('#id_sc_field_ojos_estrabismo' + iSeqRow).bind('blur', function() { sc_gs_form_examen_fisico_ojos_estrabismo_onblur(this, iSeqRow) })
                                             .bind('change', function() { sc_gs_form_examen_fisico_ojos_estrabismo_onchange(this, iSeqRow) })
                                             .bind('focus', function() { sc_gs_form_examen_fisico_ojos_estrabismo_onfocus(this, iSeqRow) });
  $('#id_sc_field_ojos_hiperemia' + iSeqRow).bind('blur', function() { sc_gs_form_examen_fisico_ojos_hiperemia_onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_gs_form_examen_fisico_ojos_hiperemia_onchange(this, iSeqRow) })
                                            .bind('focus', function() { sc_gs_form_examen_fisico_ojos_hiperemia_onfocus(this, iSeqRow) });
  $('#id_sc_field_ojos_pupilas' + iSeqRow).bind('blur', function() { sc_gs_form_examen_fisico_ojos_pupilas_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_gs_form_examen_fisico_ojos_pupilas_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_gs_form_examen_fisico_ojos_pupilas_onfocus(this, iSeqRow) });
  $('#id_sc_field_ojos_otro' + iSeqRow).bind('blur', function() { sc_gs_form_examen_fisico_ojos_otro_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_gs_form_examen_fisico_ojos_otro_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_gs_form_examen_fisico_ojos_otro_onfocus(this, iSeqRow) });
  $('#id_sc_field_oidos_exam_externo' + iSeqRow).bind('blur', function() { sc_gs_form_examen_fisico_oidos_exam_externo_onblur(this, iSeqRow) })
                                                .bind('change', function() { sc_gs_form_examen_fisico_oidos_exam_externo_onchange(this, iSeqRow) })
                                                .bind('focus', function() { sc_gs_form_examen_fisico_oidos_exam_externo_onfocus(this, iSeqRow) });
  $('#id_sc_field_oidos_timpanos' + iSeqRow).bind('blur', function() { sc_gs_form_examen_fisico_oidos_timpanos_onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_gs_form_examen_fisico_oidos_timpanos_onchange(this, iSeqRow) })
                                            .bind('focus', function() { sc_gs_form_examen_fisico_oidos_timpanos_onfocus(this, iSeqRow) });
  $('#id_sc_field_oidos_otro' + iSeqRow).bind('blur', function() { sc_gs_form_examen_fisico_oidos_otro_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_gs_form_examen_fisico_oidos_otro_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_gs_form_examen_fisico_oidos_otro_onfocus(this, iSeqRow) });
  $('#id_sc_field_nariz_tabique' + iSeqRow).bind('blur', function() { sc_gs_form_examen_fisico_nariz_tabique_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_gs_form_examen_fisico_nariz_tabique_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_gs_form_examen_fisico_nariz_tabique_onfocus(this, iSeqRow) });
  $('#id_sc_field_nariz_rinorrea' + iSeqRow).bind('blur', function() { sc_gs_form_examen_fisico_nariz_rinorrea_onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_gs_form_examen_fisico_nariz_rinorrea_onchange(this, iSeqRow) })
                                            .bind('focus', function() { sc_gs_form_examen_fisico_nariz_rinorrea_onfocus(this, iSeqRow) });
  $('#id_sc_field_nariz_sangrado' + iSeqRow).bind('blur', function() { sc_gs_form_examen_fisico_nariz_sangrado_onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_gs_form_examen_fisico_nariz_sangrado_onchange(this, iSeqRow) })
                                            .bind('focus', function() { sc_gs_form_examen_fisico_nariz_sangrado_onfocus(this, iSeqRow) });
  $('#id_sc_field_nariz_otro' + iSeqRow).bind('blur', function() { sc_gs_form_examen_fisico_nariz_otro_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_gs_form_examen_fisico_nariz_otro_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_gs_form_examen_fisico_nariz_otro_onfocus(this, iSeqRow) });
  $('#id_sc_field_boca_mucosa_oral' + iSeqRow).bind('blur', function() { sc_gs_form_examen_fisico_boca_mucosa_oral_onblur(this, iSeqRow) })
                                              .bind('change', function() { sc_gs_form_examen_fisico_boca_mucosa_oral_onchange(this, iSeqRow) })
                                              .bind('focus', function() { sc_gs_form_examen_fisico_boca_mucosa_oral_onfocus(this, iSeqRow) });
  $('#id_sc_field_boca_dentadura' + iSeqRow).bind('blur', function() { sc_gs_form_examen_fisico_boca_dentadura_onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_gs_form_examen_fisico_boca_dentadura_onchange(this, iSeqRow) })
                                            .bind('focus', function() { sc_gs_form_examen_fisico_boca_dentadura_onfocus(this, iSeqRow) });
  $('#id_sc_field_boca_otro' + iSeqRow).bind('blur', function() { sc_gs_form_examen_fisico_boca_otro_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_gs_form_examen_fisico_boca_otro_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_gs_form_examen_fisico_boca_otro_onfocus(this, iSeqRow) });
  $('#id_sc_field_cuello_movilidad' + iSeqRow).bind('blur', function() { sc_gs_form_examen_fisico_cuello_movilidad_onblur(this, iSeqRow) })
                                              .bind('change', function() { sc_gs_form_examen_fisico_cuello_movilidad_onchange(this, iSeqRow) })
                                              .bind('focus', function() { sc_gs_form_examen_fisico_cuello_movilidad_onfocus(this, iSeqRow) });
  $('#id_sc_field_cuello_masas' + iSeqRow).bind('blur', function() { sc_gs_form_examen_fisico_cuello_masas_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_gs_form_examen_fisico_cuello_masas_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_gs_form_examen_fisico_cuello_masas_onfocus(this, iSeqRow) });
  $('#id_sc_field_cuello_adenopatias' + iSeqRow).bind('blur', function() { sc_gs_form_examen_fisico_cuello_adenopatias_onblur(this, iSeqRow) })
                                                .bind('change', function() { sc_gs_form_examen_fisico_cuello_adenopatias_onchange(this, iSeqRow) })
                                                .bind('focus', function() { sc_gs_form_examen_fisico_cuello_adenopatias_onfocus(this, iSeqRow) });
  $('#id_sc_field_cuello_ing_yugular' + iSeqRow).bind('blur', function() { sc_gs_form_examen_fisico_cuello_ing_yugular_onblur(this, iSeqRow) })
                                                .bind('change', function() { sc_gs_form_examen_fisico_cuello_ing_yugular_onchange(this, iSeqRow) })
                                                .bind('focus', function() { sc_gs_form_examen_fisico_cuello_ing_yugular_onfocus(this, iSeqRow) });
  $('#id_sc_field_cuello_otro' + iSeqRow).bind('blur', function() { sc_gs_form_examen_fisico_cuello_otro_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_gs_form_examen_fisico_cuello_otro_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_gs_form_examen_fisico_cuello_otro_onfocus(this, iSeqRow) });
  $('#id_sc_field_torax_expansion' + iSeqRow).bind('blur', function() { sc_gs_form_examen_fisico_torax_expansion_onblur(this, iSeqRow) })
                                             .bind('change', function() { sc_gs_form_examen_fisico_torax_expansion_onchange(this, iSeqRow) })
                                             .bind('focus', function() { sc_gs_form_examen_fisico_torax_expansion_onfocus(this, iSeqRow) });
  $('#id_sc_field_torax_ganglios' + iSeqRow).bind('blur', function() { sc_gs_form_examen_fisico_torax_ganglios_onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_gs_form_examen_fisico_torax_ganglios_onchange(this, iSeqRow) })
                                            .bind('focus', function() { sc_gs_form_examen_fisico_torax_ganglios_onfocus(this, iSeqRow) });
  $('#id_sc_field_torax_mamas' + iSeqRow).bind('blur', function() { sc_gs_form_examen_fisico_torax_mamas_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_gs_form_examen_fisico_torax_mamas_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_gs_form_examen_fisico_torax_mamas_onfocus(this, iSeqRow) });
  $('#id_sc_field_torax_otro' + iSeqRow).bind('blur', function() { sc_gs_form_examen_fisico_torax_otro_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_gs_form_examen_fisico_torax_otro_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_gs_form_examen_fisico_torax_otro_onfocus(this, iSeqRow) });
  $('#id_sc_field_cardio_ruidos' + iSeqRow).bind('blur', function() { sc_gs_form_examen_fisico_cardio_ruidos_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_gs_form_examen_fisico_cardio_ruidos_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_gs_form_examen_fisico_cardio_ruidos_onfocus(this, iSeqRow) });
  $('#id_sc_field_cardio_auscultacion' + iSeqRow).bind('blur', function() { sc_gs_form_examen_fisico_cardio_auscultacion_onblur(this, iSeqRow) })
                                                 .bind('change', function() { sc_gs_form_examen_fisico_cardio_auscultacion_onchange(this, iSeqRow) })
                                                 .bind('focus', function() { sc_gs_form_examen_fisico_cardio_auscultacion_onfocus(this, iSeqRow) });
  $('#id_sc_field_cardio_otros' + iSeqRow).bind('blur', function() { sc_gs_form_examen_fisico_cardio_otros_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_gs_form_examen_fisico_cardio_otros_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_gs_form_examen_fisico_cardio_otros_onfocus(this, iSeqRow) });
  $('#id_sc_field_abdomen_inspeccion' + iSeqRow).bind('blur', function() { sc_gs_form_examen_fisico_abdomen_inspeccion_onblur(this, iSeqRow) })
                                                .bind('change', function() { sc_gs_form_examen_fisico_abdomen_inspeccion_onchange(this, iSeqRow) })
                                                .bind('focus', function() { sc_gs_form_examen_fisico_abdomen_inspeccion_onfocus(this, iSeqRow) });
  $('#id_sc_field_abdomen_palpacion' + iSeqRow).bind('blur', function() { sc_gs_form_examen_fisico_abdomen_palpacion_onblur(this, iSeqRow) })
                                               .bind('change', function() { sc_gs_form_examen_fisico_abdomen_palpacion_onchange(this, iSeqRow) })
                                               .bind('focus', function() { sc_gs_form_examen_fisico_abdomen_palpacion_onfocus(this, iSeqRow) });
  $('#id_sc_field_abdomen_auscultacion' + iSeqRow).bind('blur', function() { sc_gs_form_examen_fisico_abdomen_auscultacion_onblur(this, iSeqRow) })
                                                  .bind('change', function() { sc_gs_form_examen_fisico_abdomen_auscultacion_onchange(this, iSeqRow) })
                                                  .bind('focus', function() { sc_gs_form_examen_fisico_abdomen_auscultacion_onfocus(this, iSeqRow) });
  $('#id_sc_field_abdomen_otros' + iSeqRow).bind('blur', function() { sc_gs_form_examen_fisico_abdomen_otros_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_gs_form_examen_fisico_abdomen_otros_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_gs_form_examen_fisico_abdomen_otros_onfocus(this, iSeqRow) });
  $('#id_sc_field_genitales_externos' + iSeqRow).bind('blur', function() { sc_gs_form_examen_fisico_genitales_externos_onblur(this, iSeqRow) })
                                                .bind('change', function() { sc_gs_form_examen_fisico_genitales_externos_onchange(this, iSeqRow) })
                                                .bind('focus', function() { sc_gs_form_examen_fisico_genitales_externos_onfocus(this, iSeqRow) });
  $('#id_sc_field_genitales_tacto' + iSeqRow).bind('blur', function() { sc_gs_form_examen_fisico_genitales_tacto_onblur(this, iSeqRow) })
                                             .bind('change', function() { sc_gs_form_examen_fisico_genitales_tacto_onchange(this, iSeqRow) })
                                             .bind('focus', function() { sc_gs_form_examen_fisico_genitales_tacto_onfocus(this, iSeqRow) });
  $('#id_sc_field_genitales_otro' + iSeqRow).bind('blur', function() { sc_gs_form_examen_fisico_genitales_otro_onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_gs_form_examen_fisico_genitales_otro_onchange(this, iSeqRow) })
                                            .bind('focus', function() { sc_gs_form_examen_fisico_genitales_otro_onfocus(this, iSeqRow) });
  $('#id_sc_field_extrem_inspeccion' + iSeqRow).bind('blur', function() { sc_gs_form_examen_fisico_extrem_inspeccion_onblur(this, iSeqRow) })
                                               .bind('change', function() { sc_gs_form_examen_fisico_extrem_inspeccion_onchange(this, iSeqRow) })
                                               .bind('focus', function() { sc_gs_form_examen_fisico_extrem_inspeccion_onfocus(this, iSeqRow) });
  $('#id_sc_field_extrem_deformidad' + iSeqRow).bind('blur', function() { sc_gs_form_examen_fisico_extrem_deformidad_onblur(this, iSeqRow) })
                                               .bind('change', function() { sc_gs_form_examen_fisico_extrem_deformidad_onchange(this, iSeqRow) })
                                               .bind('focus', function() { sc_gs_form_examen_fisico_extrem_deformidad_onfocus(this, iSeqRow) });
  $('#id_sc_field_extrem_edemas' + iSeqRow).bind('blur', function() { sc_gs_form_examen_fisico_extrem_edemas_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_gs_form_examen_fisico_extrem_edemas_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_gs_form_examen_fisico_extrem_edemas_onfocus(this, iSeqRow) });
  $('#id_sc_field_extrem_otros' + iSeqRow).bind('blur', function() { sc_gs_form_examen_fisico_extrem_otros_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_gs_form_examen_fisico_extrem_otros_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_gs_form_examen_fisico_extrem_otros_onfocus(this, iSeqRow) });
  $('#id_sc_field_osteomus_articulaciones' + iSeqRow).bind('blur', function() { sc_gs_form_examen_fisico_osteomus_articulaciones_onblur(this, iSeqRow) })
                                                     .bind('change', function() { sc_gs_form_examen_fisico_osteomus_articulaciones_onchange(this, iSeqRow) })
                                                     .bind('focus', function() { sc_gs_form_examen_fisico_osteomus_articulaciones_onfocus(this, iSeqRow) });
  $('#id_sc_field_osteomus_otro' + iSeqRow).bind('blur', function() { sc_gs_form_examen_fisico_osteomus_otro_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_gs_form_examen_fisico_osteomus_otro_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_gs_form_examen_fisico_osteomus_otro_onfocus(this, iSeqRow) });
  $('#id_sc_field_piel_faneras' + iSeqRow).bind('blur', function() { sc_gs_form_examen_fisico_piel_faneras_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_gs_form_examen_fisico_piel_faneras_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_gs_form_examen_fisico_piel_faneras_onfocus(this, iSeqRow) });
  $('#id_sc_field_piel_otro' + iSeqRow).bind('blur', function() { sc_gs_form_examen_fisico_piel_otro_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_gs_form_examen_fisico_piel_otro_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_gs_form_examen_fisico_piel_otro_onfocus(this, iSeqRow) });
  $('#id_sc_field_neuro_fuerza' + iSeqRow).bind('blur', function() { sc_gs_form_examen_fisico_neuro_fuerza_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_gs_form_examen_fisico_neuro_fuerza_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_gs_form_examen_fisico_neuro_fuerza_onfocus(this, iSeqRow) });
  $('#id_sc_field_neuro_sensibilidad' + iSeqRow).bind('blur', function() { sc_gs_form_examen_fisico_neuro_sensibilidad_onblur(this, iSeqRow) })
                                                .bind('change', function() { sc_gs_form_examen_fisico_neuro_sensibilidad_onchange(this, iSeqRow) })
                                                .bind('focus', function() { sc_gs_form_examen_fisico_neuro_sensibilidad_onfocus(this, iSeqRow) });
  $('#id_sc_field_neuro_otro' + iSeqRow).bind('blur', function() { sc_gs_form_examen_fisico_neuro_otro_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_gs_form_examen_fisico_neuro_otro_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_gs_form_examen_fisico_neuro_otro_onfocus(this, iSeqRow) });
  $('#id_sc_field_columna_alineacion' + iSeqRow).bind('blur', function() { sc_gs_form_examen_fisico_columna_alineacion_onblur(this, iSeqRow) })
                                                .bind('change', function() { sc_gs_form_examen_fisico_columna_alineacion_onchange(this, iSeqRow) })
                                                .bind('focus', function() { sc_gs_form_examen_fisico_columna_alineacion_onfocus(this, iSeqRow) });
  $('#id_sc_field_columna_testwells' + iSeqRow).bind('blur', function() { sc_gs_form_examen_fisico_columna_testwells_onblur(this, iSeqRow) })
                                               .bind('change', function() { sc_gs_form_examen_fisico_columna_testwells_onchange(this, iSeqRow) })
                                               .bind('focus', function() { sc_gs_form_examen_fisico_columna_testwells_onfocus(this, iSeqRow) });
  $('#id_sc_field_columna_flex_lateral' + iSeqRow).bind('blur', function() { sc_gs_form_examen_fisico_columna_flex_lateral_onblur(this, iSeqRow) })
                                                  .bind('change', function() { sc_gs_form_examen_fisico_columna_flex_lateral_onchange(this, iSeqRow) })
                                                  .bind('focus', function() { sc_gs_form_examen_fisico_columna_flex_lateral_onfocus(this, iSeqRow) });
  $('#id_sc_field_columna_rotacion' + iSeqRow).bind('blur', function() { sc_gs_form_examen_fisico_columna_rotacion_onblur(this, iSeqRow) })
                                              .bind('change', function() { sc_gs_form_examen_fisico_columna_rotacion_onchange(this, iSeqRow) })
                                              .bind('focus', function() { sc_gs_form_examen_fisico_columna_rotacion_onfocus(this, iSeqRow) });
  $('#id_sc_field_columna_dolor' + iSeqRow).bind('blur', function() { sc_gs_form_examen_fisico_columna_dolor_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_gs_form_examen_fisico_columna_dolor_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_gs_form_examen_fisico_columna_dolor_onfocus(this, iSeqRow) });
  $('#id_sc_field_columna_masas' + iSeqRow).bind('blur', function() { sc_gs_form_examen_fisico_columna_masas_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_gs_form_examen_fisico_columna_masas_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_gs_form_examen_fisico_columna_masas_onfocus(this, iSeqRow) });
  $('#id_sc_field_columna_otros' + iSeqRow).bind('blur', function() { sc_gs_form_examen_fisico_columna_otros_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_gs_form_examen_fisico_columna_otros_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_gs_form_examen_fisico_columna_otros_onfocus(this, iSeqRow) });
  $('#id_sc_field_miemsup_finkel_d' + iSeqRow).bind('blur', function() { sc_gs_form_examen_fisico_miemsup_finkel_d_onblur(this, iSeqRow) })
                                              .bind('change', function() { sc_gs_form_examen_fisico_miemsup_finkel_d_onchange(this, iSeqRow) })
                                              .bind('focus', function() { sc_gs_form_examen_fisico_miemsup_finkel_d_onfocus(this, iSeqRow) });
  $('#id_sc_field_miemsup_finkel_i' + iSeqRow).bind('blur', function() { sc_gs_form_examen_fisico_miemsup_finkel_i_onblur(this, iSeqRow) })
                                              .bind('change', function() { sc_gs_form_examen_fisico_miemsup_finkel_i_onchange(this, iSeqRow) })
                                              .bind('focus', function() { sc_gs_form_examen_fisico_miemsup_finkel_i_onfocus(this, iSeqRow) });
  $('#id_sc_field_miemsup_tinel_d' + iSeqRow).bind('blur', function() { sc_gs_form_examen_fisico_miemsup_tinel_d_onblur(this, iSeqRow) })
                                             .bind('change', function() { sc_gs_form_examen_fisico_miemsup_tinel_d_onchange(this, iSeqRow) })
                                             .bind('focus', function() { sc_gs_form_examen_fisico_miemsup_tinel_d_onfocus(this, iSeqRow) });
  $('#id_sc_field_miemsup__tinel_i' + iSeqRow).bind('blur', function() { sc_gs_form_examen_fisico_miemsup__tinel_i_onblur(this, iSeqRow) })
                                              .bind('change', function() { sc_gs_form_examen_fisico_miemsup__tinel_i_onchange(this, iSeqRow) })
                                              .bind('focus', function() { sc_gs_form_examen_fisico_miemsup__tinel_i_onfocus(this, iSeqRow) });
  $('#id_sc_field_miemsup_phalen_d' + iSeqRow).bind('blur', function() { sc_gs_form_examen_fisico_miemsup_phalen_d_onblur(this, iSeqRow) })
                                              .bind('change', function() { sc_gs_form_examen_fisico_miemsup_phalen_d_onchange(this, iSeqRow) })
                                              .bind('focus', function() { sc_gs_form_examen_fisico_miemsup_phalen_d_onfocus(this, iSeqRow) });
  $('#id_sc_field_miemsup_phalen_i' + iSeqRow).bind('blur', function() { sc_gs_form_examen_fisico_miemsup_phalen_i_onblur(this, iSeqRow) })
                                              .bind('change', function() { sc_gs_form_examen_fisico_miemsup_phalen_i_onchange(this, iSeqRow) })
                                              .bind('focus', function() { sc_gs_form_examen_fisico_miemsup_phalen_i_onfocus(this, iSeqRow) });
  $('#id_sc_field_miemsup_pinz_der' + iSeqRow).bind('blur', function() { sc_gs_form_examen_fisico_miemsup_pinz_der_onblur(this, iSeqRow) })
                                              .bind('change', function() { sc_gs_form_examen_fisico_miemsup_pinz_der_onchange(this, iSeqRow) })
                                              .bind('focus', function() { sc_gs_form_examen_fisico_miemsup_pinz_der_onfocus(this, iSeqRow) });
  $('#id_sc_field_miemsup_pinz_izq' + iSeqRow).bind('blur', function() { sc_gs_form_examen_fisico_miemsup_pinz_izq_onblur(this, iSeqRow) })
                                              .bind('change', function() { sc_gs_form_examen_fisico_miemsup_pinz_izq_onchange(this, iSeqRow) })
                                              .bind('focus', function() { sc_gs_form_examen_fisico_miemsup_pinz_izq_onfocus(this, iSeqRow) });
  $('#id_sc_field_miemsup_epicon_d' + iSeqRow).bind('blur', function() { sc_gs_form_examen_fisico_miemsup_epicon_d_onblur(this, iSeqRow) })
                                              .bind('change', function() { sc_gs_form_examen_fisico_miemsup_epicon_d_onchange(this, iSeqRow) })
                                              .bind('focus', function() { sc_gs_form_examen_fisico_miemsup_epicon_d_onfocus(this, iSeqRow) });
  $('#id_sc_field_miemsup_epicon_i' + iSeqRow).bind('blur', function() { sc_gs_form_examen_fisico_miemsup_epicon_i_onblur(this, iSeqRow) })
                                              .bind('change', function() { sc_gs_form_examen_fisico_miemsup_epicon_i_onchange(this, iSeqRow) })
                                              .bind('focus', function() { sc_gs_form_examen_fisico_miemsup_epicon_i_onfocus(this, iSeqRow) });
  $('#id_sc_field_miemsup_otro' + iSeqRow).bind('blur', function() { sc_gs_form_examen_fisico_miemsup_otro_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_gs_form_examen_fisico_miemsup_otro_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_gs_form_examen_fisico_miemsup_otro_onfocus(this, iSeqRow) });
  $('#id_sc_field_mieminf_lassegue_d' + iSeqRow).bind('blur', function() { sc_gs_form_examen_fisico_mieminf_lassegue_d_onblur(this, iSeqRow) })
                                                .bind('change', function() { sc_gs_form_examen_fisico_mieminf_lassegue_d_onchange(this, iSeqRow) })
                                                .bind('focus', function() { sc_gs_form_examen_fisico_mieminf_lassegue_d_onfocus(this, iSeqRow) });
  $('#id_sc_field_miemsup_lassegue_i' + iSeqRow).bind('blur', function() { sc_gs_form_examen_fisico_miemsup_lassegue_i_onblur(this, iSeqRow) })
                                                .bind('change', function() { sc_gs_form_examen_fisico_miemsup_lassegue_i_onchange(this, iSeqRow) })
                                                .bind('focus', function() { sc_gs_form_examen_fisico_miemsup_lassegue_i_onfocus(this, iSeqRow) });
  $('#id_sc_field_miemsup_pulsos_per' + iSeqRow).bind('blur', function() { sc_gs_form_examen_fisico_miemsup_pulsos_per_onblur(this, iSeqRow) })
                                                .bind('change', function() { sc_gs_form_examen_fisico_miemsup_pulsos_per_onchange(this, iSeqRow) })
                                                .bind('focus', function() { sc_gs_form_examen_fisico_miemsup_pulsos_per_onfocus(this, iSeqRow) });
  $('#id_sc_field_miemsup_otros' + iSeqRow).bind('blur', function() { sc_gs_form_examen_fisico_miemsup_otros_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_gs_form_examen_fisico_miemsup_otros_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_gs_form_examen_fisico_miemsup_otros_onfocus(this, iSeqRow) });
  $('#id_sc_field_postura_simetria_homb' + iSeqRow).bind('blur', function() { sc_gs_form_examen_fisico_postura_simetria_homb_onblur(this, iSeqRow) })
                                                   .bind('change', function() { sc_gs_form_examen_fisico_postura_simetria_homb_onchange(this, iSeqRow) })
                                                   .bind('focus', function() { sc_gs_form_examen_fisico_postura_simetria_homb_onfocus(this, iSeqRow) });
  $('#id_sc_field_postura_simetria_cadera' + iSeqRow).bind('blur', function() { sc_gs_form_examen_fisico_postura_simetria_cadera_onblur(this, iSeqRow) })
                                                     .bind('change', function() { sc_gs_form_examen_fisico_postura_simetria_cadera_onchange(this, iSeqRow) })
                                                     .bind('focus', function() { sc_gs_form_examen_fisico_postura_simetria_cadera_onfocus(this, iSeqRow) });
  $('#id_sc_field_postura_prueba_hiper' + iSeqRow).bind('change', function() { sc_gs_form_examen_fisico_postura_prueba_hiper_onchange(this, iSeqRow) });
  $('#id_sc_field_postura_prueba_elast' + iSeqRow).bind('change', function() { sc_gs_form_examen_fisico_postura_prueba_elast_onchange(this, iSeqRow) });
  $('#id_sc_field_postura_otros' + iSeqRow).bind('blur', function() { sc_gs_form_examen_fisico_postura_otros_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_gs_form_examen_fisico_postura_otros_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_gs_form_examen_fisico_postura_otros_onfocus(this, iSeqRow) });
  $('#id_sc_field_otros_hallazgos' + iSeqRow).bind('blur', function() { sc_gs_form_examen_fisico_otros_hallazgos_onblur(this, iSeqRow) })
                                             .bind('change', function() { sc_gs_form_examen_fisico_otros_hallazgos_onchange(this, iSeqRow) })
                                             .bind('focus', function() { sc_gs_form_examen_fisico_otros_hallazgos_onfocus(this, iSeqRow) });
  $('#id_sc_field_alturas_romberg' + iSeqRow).bind('blur', function() { sc_gs_form_examen_fisico_alturas_romberg_onblur(this, iSeqRow) })
                                             .bind('change', function() { sc_gs_form_examen_fisico_alturas_romberg_onchange(this, iSeqRow) })
                                             .bind('focus', function() { sc_gs_form_examen_fisico_alturas_romberg_onfocus(this, iSeqRow) });
  $('#id_sc_field_alturas_dedonariz' + iSeqRow).bind('blur', function() { sc_gs_form_examen_fisico_alturas_dedonariz_onblur(this, iSeqRow) })
                                               .bind('change', function() { sc_gs_form_examen_fisico_alturas_dedonariz_onchange(this, iSeqRow) })
                                               .bind('focus', function() { sc_gs_form_examen_fisico_alturas_dedonariz_onfocus(this, iSeqRow) });
  $('#id_sc_field_alturas_marchaciegas' + iSeqRow).bind('blur', function() { sc_gs_form_examen_fisico_alturas_marchaciegas_onblur(this, iSeqRow) })
                                                  .bind('change', function() { sc_gs_form_examen_fisico_alturas_marchaciegas_onchange(this, iSeqRow) })
                                                  .bind('focus', function() { sc_gs_form_examen_fisico_alturas_marchaciegas_onfocus(this, iSeqRow) });
  $('#id_sc_field_alturas_escalones' + iSeqRow).bind('blur', function() { sc_gs_form_examen_fisico_alturas_escalones_onblur(this, iSeqRow) })
                                               .bind('change', function() { sc_gs_form_examen_fisico_alturas_escalones_onchange(this, iSeqRow) })
                                               .bind('focus', function() { sc_gs_form_examen_fisico_alturas_escalones_onfocus(this, iSeqRow) });
  $('#id_sc_field_alturas_observaciones' + iSeqRow).bind('blur', function() { sc_gs_form_examen_fisico_alturas_observaciones_onblur(this, iSeqRow) })
                                                   .bind('change', function() { sc_gs_form_examen_fisico_alturas_observaciones_onchange(this, iSeqRow) })
                                                   .bind('focus', function() { sc_gs_form_examen_fisico_alturas_observaciones_onfocus(this, iSeqRow) });
  $('#id_sc_field_postura_abdomen' + iSeqRow).bind('blur', function() { sc_gs_form_examen_fisico_postura_abdomen_onblur(this, iSeqRow) })
                                             .bind('change', function() { sc_gs_form_examen_fisico_postura_abdomen_onchange(this, iSeqRow) })
                                             .bind('focus', function() { sc_gs_form_examen_fisico_postura_abdomen_onfocus(this, iSeqRow) });
  $('#id_sc_field_postura_cabeza' + iSeqRow).bind('blur', function() { sc_gs_form_examen_fisico_postura_cabeza_onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_gs_form_examen_fisico_postura_cabeza_onchange(this, iSeqRow) })
                                            .bind('focus', function() { sc_gs_form_examen_fisico_postura_cabeza_onfocus(this, iSeqRow) });
  $('#id_sc_field_postura_hombros' + iSeqRow).bind('blur', function() { sc_gs_form_examen_fisico_postura_hombros_onblur(this, iSeqRow) })
                                             .bind('change', function() { sc_gs_form_examen_fisico_postura_hombros_onchange(this, iSeqRow) })
                                             .bind('focus', function() { sc_gs_form_examen_fisico_postura_hombros_onfocus(this, iSeqRow) });
  $('#id_sc_field_postura_miembrosinf' + iSeqRow).bind('blur', function() { sc_gs_form_examen_fisico_postura_miembrosinf_onblur(this, iSeqRow) })
                                                 .bind('change', function() { sc_gs_form_examen_fisico_postura_miembrosinf_onchange(this, iSeqRow) })
                                                 .bind('focus', function() { sc_gs_form_examen_fisico_postura_miembrosinf_onfocus(this, iSeqRow) });
  $('#id_sc_field_postura_miembrossup' + iSeqRow).bind('blur', function() { sc_gs_form_examen_fisico_postura_miembrossup_onblur(this, iSeqRow) })
                                                 .bind('change', function() { sc_gs_form_examen_fisico_postura_miembrossup_onchange(this, iSeqRow) })
                                                 .bind('focus', function() { sc_gs_form_examen_fisico_postura_miembrossup_onfocus(this, iSeqRow) });
  $('#id_sc_field_postura_pelvis' + iSeqRow).bind('blur', function() { sc_gs_form_examen_fisico_postura_pelvis_onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_gs_form_examen_fisico_postura_pelvis_onchange(this, iSeqRow) })
                                            .bind('focus', function() { sc_gs_form_examen_fisico_postura_pelvis_onfocus(this, iSeqRow) });
  $('#id_sc_field_postura_tronco' + iSeqRow).bind('blur', function() { sc_gs_form_examen_fisico_postura_tronco_onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_gs_form_examen_fisico_postura_tronco_onchange(this, iSeqRow) })
                                            .bind('focus', function() { sc_gs_form_examen_fisico_postura_tronco_onfocus(this, iSeqRow) });
  $('#id_sc_field_columna_cifosis_dorsal' + iSeqRow).bind('blur', function() { sc_gs_form_examen_fisico_columna_cifosis_dorsal_onblur(this, iSeqRow) })
                                                    .bind('change', function() { sc_gs_form_examen_fisico_columna_cifosis_dorsal_onchange(this, iSeqRow) })
                                                    .bind('focus', function() { sc_gs_form_examen_fisico_columna_cifosis_dorsal_onfocus(this, iSeqRow) });
  $('#id_sc_field_columna_espalda_plana' + iSeqRow).bind('blur', function() { sc_gs_form_examen_fisico_columna_espalda_plana_onblur(this, iSeqRow) })
                                                   .bind('change', function() { sc_gs_form_examen_fisico_columna_espalda_plana_onchange(this, iSeqRow) })
                                                   .bind('focus', function() { sc_gs_form_examen_fisico_columna_espalda_plana_onfocus(this, iSeqRow) });
  $('#id_sc_field_columna_lordosis_cervical' + iSeqRow).bind('blur', function() { sc_gs_form_examen_fisico_columna_lordosis_cervical_onblur(this, iSeqRow) })
                                                       .bind('change', function() { sc_gs_form_examen_fisico_columna_lordosis_cervical_onchange(this, iSeqRow) })
                                                       .bind('focus', function() { sc_gs_form_examen_fisico_columna_lordosis_cervical_onfocus(this, iSeqRow) });
  $('#id_sc_field_columna_lordosis_lumbar' + iSeqRow).bind('blur', function() { sc_gs_form_examen_fisico_columna_lordosis_lumbar_onblur(this, iSeqRow) })
                                                     .bind('change', function() { sc_gs_form_examen_fisico_columna_lordosis_lumbar_onchange(this, iSeqRow) })
                                                     .bind('focus', function() { sc_gs_form_examen_fisico_columna_lordosis_lumbar_onfocus(this, iSeqRow) });
  $('#id_sc_field_columna_rectificacion' + iSeqRow).bind('blur', function() { sc_gs_form_examen_fisico_columna_rectificacion_onblur(this, iSeqRow) })
                                                   .bind('change', function() { sc_gs_form_examen_fisico_columna_rectificacion_onchange(this, iSeqRow) })
                                                   .bind('focus', function() { sc_gs_form_examen_fisico_columna_rectificacion_onfocus(this, iSeqRow) });
  $('#id_sc_field_columna_rotoescoliosis' + iSeqRow).bind('blur', function() { sc_gs_form_examen_fisico_columna_rotoescoliosis_onblur(this, iSeqRow) })
                                                    .bind('change', function() { sc_gs_form_examen_fisico_columna_rotoescoliosis_onchange(this, iSeqRow) })
                                                    .bind('focus', function() { sc_gs_form_examen_fisico_columna_rotoescoliosis_onfocus(this, iSeqRow) });
  $('#id_sc_field_columna_prueba_schrober' + iSeqRow).bind('blur', function() { sc_gs_form_examen_fisico_columna_prueba_schrober_onblur(this, iSeqRow) })
                                                     .bind('change', function() { sc_gs_form_examen_fisico_columna_prueba_schrober_onchange(this, iSeqRow) })
                                                     .bind('focus', function() { sc_gs_form_examen_fisico_columna_prueba_schrober_onfocus(this, iSeqRow) });
  $('#id_sc_field_arcos_codo_ext_180' + iSeqRow).bind('blur', function() { sc_gs_form_examen_fisico_arcos_codo_ext_180_onblur(this, iSeqRow) })
                                                .bind('change', function() { sc_gs_form_examen_fisico_arcos_codo_ext_180_onchange(this, iSeqRow) })
                                                .bind('focus', function() { sc_gs_form_examen_fisico_arcos_codo_ext_180_onfocus(this, iSeqRow) });
  $('#id_sc_field_arcos_codo_flex_145' + iSeqRow).bind('blur', function() { sc_gs_form_examen_fisico_arcos_codo_flex_145_onblur(this, iSeqRow) })
                                                 .bind('change', function() { sc_gs_form_examen_fisico_arcos_codo_flex_145_onchange(this, iSeqRow) })
                                                 .bind('focus', function() { sc_gs_form_examen_fisico_arcos_codo_flex_145_onfocus(this, iSeqRow) });
  $('#id_sc_field_arcos_codo_prona_90' + iSeqRow).bind('blur', function() { sc_gs_form_examen_fisico_arcos_codo_prona_90_onblur(this, iSeqRow) })
                                                 .bind('change', function() { sc_gs_form_examen_fisico_arcos_codo_prona_90_onchange(this, iSeqRow) })
                                                 .bind('focus', function() { sc_gs_form_examen_fisico_arcos_codo_prona_90_onfocus(this, iSeqRow) });
  $('#id_sc_field_arcos_codo_supina_90' + iSeqRow).bind('blur', function() { sc_gs_form_examen_fisico_arcos_codo_supina_90_onblur(this, iSeqRow) })
                                                  .bind('change', function() { sc_gs_form_examen_fisico_arcos_codo_supina_90_onchange(this, iSeqRow) })
                                                  .bind('focus', function() { sc_gs_form_examen_fisico_arcos_codo_supina_90_onfocus(this, iSeqRow) });
  $('#id_sc_field_arcos_cuello_cervical_ext30' + iSeqRow).bind('blur', function() { sc_gs_form_examen_fisico_arcos_cuello_cervical_ext30_onblur(this, iSeqRow) })
                                                         .bind('change', function() { sc_gs_form_examen_fisico_arcos_cuello_cervical_ext30_onchange(this, iSeqRow) })
                                                         .bind('focus', function() { sc_gs_form_examen_fisico_arcos_cuello_cervical_ext30_onfocus(this, iSeqRow) });
  $('#id_sc_field_arcos_cuello_cervical_inc30' + iSeqRow).bind('blur', function() { sc_gs_form_examen_fisico_arcos_cuello_cervical_inc30_onblur(this, iSeqRow) })
                                                         .bind('change', function() { sc_gs_form_examen_fisico_arcos_cuello_cervical_inc30_onchange(this, iSeqRow) })
                                                         .bind('focus', function() { sc_gs_form_examen_fisico_arcos_cuello_cervical_inc30_onfocus(this, iSeqRow) });
  $('#id_sc_field_arcos_cuello_cervical_rot30' + iSeqRow).bind('blur', function() { sc_gs_form_examen_fisico_arcos_cuello_cervical_rot30_onblur(this, iSeqRow) })
                                                         .bind('change', function() { sc_gs_form_examen_fisico_arcos_cuello_cervical_rot30_onchange(this, iSeqRow) })
                                                         .bind('focus', function() { sc_gs_form_examen_fisico_arcos_cuello_cervical_rot30_onfocus(this, iSeqRow) });
  $('#id_sc_field_arcos_dedos_mano_abduc_20' + iSeqRow).bind('blur', function() { sc_gs_form_examen_fisico_arcos_dedos_mano_abduc_20_onblur(this, iSeqRow) })
                                                       .bind('change', function() { sc_gs_form_examen_fisico_arcos_dedos_mano_abduc_20_onchange(this, iSeqRow) })
                                                       .bind('focus', function() { sc_gs_form_examen_fisico_arcos_dedos_mano_abduc_20_onfocus(this, iSeqRow) });
  $('#id_sc_field_arcos_dedos_mano_ext40' + iSeqRow).bind('blur', function() { sc_gs_form_examen_fisico_arcos_dedos_mano_ext40_onblur(this, iSeqRow) })
                                                    .bind('change', function() { sc_gs_form_examen_fisico_arcos_dedos_mano_ext40_onchange(this, iSeqRow) })
                                                    .bind('focus', function() { sc_gs_form_examen_fisico_arcos_dedos_mano_ext40_onfocus(this, iSeqRow) });
  $('#id_sc_field_arcos_dedos_mano_flex90' + iSeqRow).bind('blur', function() { sc_gs_form_examen_fisico_arcos_dedos_mano_flex90_onblur(this, iSeqRow) })
                                                     .bind('change', function() { sc_gs_form_examen_fisico_arcos_dedos_mano_flex90_onchange(this, iSeqRow) })
                                                     .bind('focus', function() { sc_gs_form_examen_fisico_arcos_dedos_mano_flex90_onfocus(this, iSeqRow) });
  $('#id_sc_field_arcos_hombro_abdu_180' + iSeqRow).bind('blur', function() { sc_gs_form_examen_fisico_arcos_hombro_abdu_180_onblur(this, iSeqRow) })
                                                   .bind('change', function() { sc_gs_form_examen_fisico_arcos_hombro_abdu_180_onchange(this, iSeqRow) })
                                                   .bind('focus', function() { sc_gs_form_examen_fisico_arcos_hombro_abdu_180_onfocus(this, iSeqRow) });
  $('#id_sc_field_arcos_hombro_abdu_3045' + iSeqRow).bind('blur', function() { sc_gs_form_examen_fisico_arcos_hombro_abdu_3045_onblur(this, iSeqRow) })
                                                    .bind('change', function() { sc_gs_form_examen_fisico_arcos_hombro_abdu_3045_onchange(this, iSeqRow) })
                                                    .bind('focus', function() { sc_gs_form_examen_fisico_arcos_hombro_abdu_3045_onfocus(this, iSeqRow) });
  $('#id_sc_field_arcos_hombro_circundiccion360' + iSeqRow).bind('blur', function() { sc_gs_form_examen_fisico_arcos_hombro_circundiccion360_onblur(this, iSeqRow) })
                                                           .bind('change', function() { sc_gs_form_examen_fisico_arcos_hombro_circundiccion360_onchange(this, iSeqRow) })
                                                           .bind('focus', function() { sc_gs_form_examen_fisico_arcos_hombro_circundiccion360_onfocus(this, iSeqRow) });
  $('#id_sc_field_arcos_hombro_ext30' + iSeqRow).bind('blur', function() { sc_gs_form_examen_fisico_arcos_hombro_ext30_onblur(this, iSeqRow) })
                                                .bind('change', function() { sc_gs_form_examen_fisico_arcos_hombro_ext30_onchange(this, iSeqRow) })
                                                .bind('focus', function() { sc_gs_form_examen_fisico_arcos_hombro_ext30_onfocus(this, iSeqRow) });
  $('#id_sc_field_arcos_hombro_flex180' + iSeqRow).bind('blur', function() { sc_gs_form_examen_fisico_arcos_hombro_flex180_onblur(this, iSeqRow) })
                                                  .bind('change', function() { sc_gs_form_examen_fisico_arcos_hombro_flex180_onchange(this, iSeqRow) })
                                                  .bind('focus', function() { sc_gs_form_examen_fisico_arcos_hombro_flex180_onfocus(this, iSeqRow) });
  $('#id_sc_field_arcos_hombro_rota_ext90' + iSeqRow).bind('blur', function() { sc_gs_form_examen_fisico_arcos_hombro_rota_ext90_onblur(this, iSeqRow) })
                                                     .bind('change', function() { sc_gs_form_examen_fisico_arcos_hombro_rota_ext90_onchange(this, iSeqRow) })
                                                     .bind('focus', function() { sc_gs_form_examen_fisico_arcos_hombro_rota_ext90_onfocus(this, iSeqRow) });
  $('#id_sc_field_arcos_hombro_rota_int90' + iSeqRow).bind('blur', function() { sc_gs_form_examen_fisico_arcos_hombro_rota_int90_onblur(this, iSeqRow) })
                                                     .bind('change', function() { sc_gs_form_examen_fisico_arcos_hombro_rota_int90_onchange(this, iSeqRow) })
                                                     .bind('focus', function() { sc_gs_form_examen_fisico_arcos_hombro_rota_int90_onfocus(this, iSeqRow) });
  $('#id_sc_field_arcos_muneca_desv_ext45' + iSeqRow).bind('blur', function() { sc_gs_form_examen_fisico_arcos_muneca_desv_ext45_onblur(this, iSeqRow) })
                                                     .bind('change', function() { sc_gs_form_examen_fisico_arcos_muneca_desv_ext45_onchange(this, iSeqRow) })
                                                     .bind('focus', function() { sc_gs_form_examen_fisico_arcos_muneca_desv_ext45_onfocus(this, iSeqRow) });
  $('#id_sc_field_arcos_muneca_desv_int15' + iSeqRow).bind('blur', function() { sc_gs_form_examen_fisico_arcos_muneca_desv_int15_onblur(this, iSeqRow) })
                                                     .bind('change', function() { sc_gs_form_examen_fisico_arcos_muneca_desv_int15_onchange(this, iSeqRow) })
                                                     .bind('focus', function() { sc_gs_form_examen_fisico_arcos_muneca_desv_int15_onfocus(this, iSeqRow) });
  $('#id_sc_field_arcos_muneca_flex_dors_80' + iSeqRow).bind('blur', function() { sc_gs_form_examen_fisico_arcos_muneca_flex_dors_80_onblur(this, iSeqRow) })
                                                       .bind('change', function() { sc_gs_form_examen_fisico_arcos_muneca_flex_dors_80_onchange(this, iSeqRow) })
                                                       .bind('focus', function() { sc_gs_form_examen_fisico_arcos_muneca_flex_dors_80_onfocus(this, iSeqRow) });
  $('#id_sc_field_arcos_muneca_flex_pal_85' + iSeqRow).bind('blur', function() { sc_gs_form_examen_fisico_arcos_muneca_flex_pal_85_onblur(this, iSeqRow) })
                                                      .bind('change', function() { sc_gs_form_examen_fisico_arcos_muneca_flex_pal_85_onchange(this, iSeqRow) })
                                                      .bind('focus', function() { sc_gs_form_examen_fisico_arcos_muneca_flex_pal_85_onfocus(this, iSeqRow) });
  $('.sc-ui-radio-typ_lateralidad_dominante' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-radio-alturas_romberg' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-radio-alturas_dedonariz' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-radio-alturas_marchaciegas' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-radio-alturas_escalones' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
} // scJQEventsAdd

function sc_gs_form_examen_fisico_id_examenfisico_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_examen_fisico_validate_id_examenfisico();
  scCssBlur(oThis);
}

function sc_gs_form_examen_fisico_id_examenfisico_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_examen_fisico_id_examenfisico_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_examen_fisico_consulta_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_examen_fisico_validate_consulta();
  scCssBlur(oThis);
}

function sc_gs_form_examen_fisico_consulta_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_examen_fisico_consulta_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_examen_fisico_control_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_examen_fisico_validate_control();
  scCssBlur(oThis);
}

function sc_gs_form_examen_fisico_control_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_examen_fisico_control_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_examen_fisico_sv_presion_diastolica_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_examen_fisico_validate_sv_presion_diastolica();
  scCssBlur(oThis);
}

function sc_gs_form_examen_fisico_sv_presion_diastolica_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_examen_fisico_sv_presion_diastolica_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_examen_fisico_sv_presion_sistolica_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_examen_fisico_validate_sv_presion_sistolica();
  scCssBlur(oThis);
}

function sc_gs_form_examen_fisico_sv_presion_sistolica_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_examen_fisico_sv_presion_sistolica_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_examen_fisico_sv_frec_respiratoria_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_examen_fisico_validate_sv_frec_respiratoria();
  scCssBlur(oThis);
}

function sc_gs_form_examen_fisico_sv_frec_respiratoria_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_examen_fisico_sv_frec_respiratoria_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_examen_fisico_sv_frec_cardiaca_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_examen_fisico_validate_sv_frec_cardiaca();
  scCssBlur(oThis);
}

function sc_gs_form_examen_fisico_sv_frec_cardiaca_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_examen_fisico_sv_frec_cardiaca_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_examen_fisico_sv_temperatura_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_examen_fisico_validate_sv_temperatura();
  scCssBlur(oThis);
}

function sc_gs_form_examen_fisico_sv_temperatura_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_examen_fisico_sv_temperatura_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_examen_fisico_typ_peso_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_examen_fisico_validate_typ_peso();
  scCssBlur(oThis);
}

function sc_gs_form_examen_fisico_typ_peso_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_gs_form_examen_fisico_event_typ_peso_onchange();
}

function sc_gs_form_examen_fisico_typ_peso_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_examen_fisico_typ_talla_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_examen_fisico_validate_typ_talla();
  scCssBlur(oThis);
}

function sc_gs_form_examen_fisico_typ_talla_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_gs_form_examen_fisico_event_typ_talla_onchange();
}

function sc_gs_form_examen_fisico_typ_talla_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_examen_fisico_typ_imc_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_examen_fisico_validate_typ_imc();
  scCssBlur(oThis);
}

function sc_gs_form_examen_fisico_typ_imc_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_examen_fisico_typ_imc_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_examen_fisico_typ_perimetro_abdominal_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_examen_fisico_validate_typ_perimetro_abdominal();
  scCssBlur(oThis);
}

function sc_gs_form_examen_fisico_typ_perimetro_abdominal_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_examen_fisico_typ_perimetro_abdominal_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_examen_fisico_typ_interpretacion_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_examen_fisico_validate_typ_interpretacion();
  scCssBlur(oThis);
}

function sc_gs_form_examen_fisico_typ_interpretacion_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_examen_fisico_typ_interpretacion_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_examen_fisico_typ_lateralidad_dominante_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_examen_fisico_validate_typ_lateralidad_dominante();
  scCssBlur(oThis);
}

function sc_gs_form_examen_fisico_typ_lateralidad_dominante_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_examen_fisico_typ_lateralidad_dominante_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_examen_fisico_cabeza_cuero_cabelludo_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_examen_fisico_validate_cabeza_cuero_cabelludo();
  scCssBlur(oThis);
}

function sc_gs_form_examen_fisico_cabeza_cuero_cabelludo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_examen_fisico_cabeza_cuero_cabelludo_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_examen_fisico_cabeza_otro_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_examen_fisico_validate_cabeza_otro();
  scCssBlur(oThis);
}

function sc_gs_form_examen_fisico_cabeza_otro_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_examen_fisico_cabeza_otro_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_examen_fisico_ojos_escleras_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_examen_fisico_validate_ojos_escleras();
  scCssBlur(oThis);
}

function sc_gs_form_examen_fisico_ojos_escleras_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_examen_fisico_ojos_escleras_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_examen_fisico_ojos_estrabismo_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_examen_fisico_validate_ojos_estrabismo();
  scCssBlur(oThis);
}

function sc_gs_form_examen_fisico_ojos_estrabismo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_examen_fisico_ojos_estrabismo_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_examen_fisico_ojos_hiperemia_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_examen_fisico_validate_ojos_hiperemia();
  scCssBlur(oThis);
}

function sc_gs_form_examen_fisico_ojos_hiperemia_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_examen_fisico_ojos_hiperemia_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_examen_fisico_ojos_pupilas_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_examen_fisico_validate_ojos_pupilas();
  scCssBlur(oThis);
}

function sc_gs_form_examen_fisico_ojos_pupilas_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_examen_fisico_ojos_pupilas_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_examen_fisico_ojos_otro_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_examen_fisico_validate_ojos_otro();
  scCssBlur(oThis);
}

function sc_gs_form_examen_fisico_ojos_otro_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_examen_fisico_ojos_otro_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_examen_fisico_oidos_exam_externo_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_examen_fisico_validate_oidos_exam_externo();
  scCssBlur(oThis);
}

function sc_gs_form_examen_fisico_oidos_exam_externo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_examen_fisico_oidos_exam_externo_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_examen_fisico_oidos_timpanos_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_examen_fisico_validate_oidos_timpanos();
  scCssBlur(oThis);
}

function sc_gs_form_examen_fisico_oidos_timpanos_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_examen_fisico_oidos_timpanos_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_examen_fisico_oidos_otro_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_examen_fisico_validate_oidos_otro();
  scCssBlur(oThis);
}

function sc_gs_form_examen_fisico_oidos_otro_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_examen_fisico_oidos_otro_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_examen_fisico_nariz_tabique_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_examen_fisico_validate_nariz_tabique();
  scCssBlur(oThis);
}

function sc_gs_form_examen_fisico_nariz_tabique_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_examen_fisico_nariz_tabique_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_examen_fisico_nariz_rinorrea_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_examen_fisico_validate_nariz_rinorrea();
  scCssBlur(oThis);
}

function sc_gs_form_examen_fisico_nariz_rinorrea_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_examen_fisico_nariz_rinorrea_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_examen_fisico_nariz_sangrado_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_examen_fisico_validate_nariz_sangrado();
  scCssBlur(oThis);
}

function sc_gs_form_examen_fisico_nariz_sangrado_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_examen_fisico_nariz_sangrado_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_examen_fisico_nariz_otro_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_examen_fisico_validate_nariz_otro();
  scCssBlur(oThis);
}

function sc_gs_form_examen_fisico_nariz_otro_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_examen_fisico_nariz_otro_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_examen_fisico_boca_mucosa_oral_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_examen_fisico_validate_boca_mucosa_oral();
  scCssBlur(oThis);
}

function sc_gs_form_examen_fisico_boca_mucosa_oral_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_examen_fisico_boca_mucosa_oral_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_examen_fisico_boca_dentadura_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_examen_fisico_validate_boca_dentadura();
  scCssBlur(oThis);
}

function sc_gs_form_examen_fisico_boca_dentadura_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_examen_fisico_boca_dentadura_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_examen_fisico_boca_otro_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_examen_fisico_validate_boca_otro();
  scCssBlur(oThis);
}

function sc_gs_form_examen_fisico_boca_otro_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_examen_fisico_boca_otro_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_examen_fisico_cuello_movilidad_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_examen_fisico_validate_cuello_movilidad();
  scCssBlur(oThis);
}

function sc_gs_form_examen_fisico_cuello_movilidad_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_examen_fisico_cuello_movilidad_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_examen_fisico_cuello_masas_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_examen_fisico_validate_cuello_masas();
  scCssBlur(oThis);
}

function sc_gs_form_examen_fisico_cuello_masas_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_examen_fisico_cuello_masas_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_examen_fisico_cuello_adenopatias_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_examen_fisico_validate_cuello_adenopatias();
  scCssBlur(oThis);
}

function sc_gs_form_examen_fisico_cuello_adenopatias_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_examen_fisico_cuello_adenopatias_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_examen_fisico_cuello_ing_yugular_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_examen_fisico_validate_cuello_ing_yugular();
  scCssBlur(oThis);
}

function sc_gs_form_examen_fisico_cuello_ing_yugular_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_examen_fisico_cuello_ing_yugular_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_examen_fisico_cuello_otro_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_examen_fisico_validate_cuello_otro();
  scCssBlur(oThis);
}

function sc_gs_form_examen_fisico_cuello_otro_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_examen_fisico_cuello_otro_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_examen_fisico_torax_expansion_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_examen_fisico_validate_torax_expansion();
  scCssBlur(oThis);
}

function sc_gs_form_examen_fisico_torax_expansion_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_examen_fisico_torax_expansion_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_examen_fisico_torax_ganglios_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_examen_fisico_validate_torax_ganglios();
  scCssBlur(oThis);
}

function sc_gs_form_examen_fisico_torax_ganglios_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_examen_fisico_torax_ganglios_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_examen_fisico_torax_mamas_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_examen_fisico_validate_torax_mamas();
  scCssBlur(oThis);
}

function sc_gs_form_examen_fisico_torax_mamas_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_examen_fisico_torax_mamas_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_examen_fisico_torax_otro_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_examen_fisico_validate_torax_otro();
  scCssBlur(oThis);
}

function sc_gs_form_examen_fisico_torax_otro_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_examen_fisico_torax_otro_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_examen_fisico_cardio_ruidos_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_examen_fisico_validate_cardio_ruidos();
  scCssBlur(oThis);
}

function sc_gs_form_examen_fisico_cardio_ruidos_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_examen_fisico_cardio_ruidos_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_examen_fisico_cardio_auscultacion_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_examen_fisico_validate_cardio_auscultacion();
  scCssBlur(oThis);
}

function sc_gs_form_examen_fisico_cardio_auscultacion_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_examen_fisico_cardio_auscultacion_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_examen_fisico_cardio_otros_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_examen_fisico_validate_cardio_otros();
  scCssBlur(oThis);
}

function sc_gs_form_examen_fisico_cardio_otros_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_examen_fisico_cardio_otros_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_examen_fisico_abdomen_inspeccion_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_examen_fisico_validate_abdomen_inspeccion();
  scCssBlur(oThis);
}

function sc_gs_form_examen_fisico_abdomen_inspeccion_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_examen_fisico_abdomen_inspeccion_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_examen_fisico_abdomen_palpacion_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_examen_fisico_validate_abdomen_palpacion();
  scCssBlur(oThis);
}

function sc_gs_form_examen_fisico_abdomen_palpacion_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_examen_fisico_abdomen_palpacion_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_examen_fisico_abdomen_auscultacion_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_examen_fisico_validate_abdomen_auscultacion();
  scCssBlur(oThis);
}

function sc_gs_form_examen_fisico_abdomen_auscultacion_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_examen_fisico_abdomen_auscultacion_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_examen_fisico_abdomen_otros_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_examen_fisico_validate_abdomen_otros();
  scCssBlur(oThis);
}

function sc_gs_form_examen_fisico_abdomen_otros_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_examen_fisico_abdomen_otros_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_examen_fisico_genitales_externos_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_examen_fisico_validate_genitales_externos();
  scCssBlur(oThis);
}

function sc_gs_form_examen_fisico_genitales_externos_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_examen_fisico_genitales_externos_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_examen_fisico_genitales_tacto_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_examen_fisico_validate_genitales_tacto();
  scCssBlur(oThis);
}

function sc_gs_form_examen_fisico_genitales_tacto_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_examen_fisico_genitales_tacto_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_examen_fisico_genitales_otro_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_examen_fisico_validate_genitales_otro();
  scCssBlur(oThis);
}

function sc_gs_form_examen_fisico_genitales_otro_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_examen_fisico_genitales_otro_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_examen_fisico_extrem_inspeccion_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_examen_fisico_validate_extrem_inspeccion();
  scCssBlur(oThis);
}

function sc_gs_form_examen_fisico_extrem_inspeccion_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_examen_fisico_extrem_inspeccion_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_examen_fisico_extrem_deformidad_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_examen_fisico_validate_extrem_deformidad();
  scCssBlur(oThis);
}

function sc_gs_form_examen_fisico_extrem_deformidad_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_examen_fisico_extrem_deformidad_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_examen_fisico_extrem_edemas_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_examen_fisico_validate_extrem_edemas();
  scCssBlur(oThis);
}

function sc_gs_form_examen_fisico_extrem_edemas_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_examen_fisico_extrem_edemas_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_examen_fisico_extrem_otros_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_examen_fisico_validate_extrem_otros();
  scCssBlur(oThis);
}

function sc_gs_form_examen_fisico_extrem_otros_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_examen_fisico_extrem_otros_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_examen_fisico_osteomus_articulaciones_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_examen_fisico_validate_osteomus_articulaciones();
  scCssBlur(oThis);
}

function sc_gs_form_examen_fisico_osteomus_articulaciones_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_examen_fisico_osteomus_articulaciones_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_examen_fisico_osteomus_otro_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_examen_fisico_validate_osteomus_otro();
  scCssBlur(oThis);
}

function sc_gs_form_examen_fisico_osteomus_otro_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_examen_fisico_osteomus_otro_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_examen_fisico_piel_faneras_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_examen_fisico_validate_piel_faneras();
  scCssBlur(oThis);
}

function sc_gs_form_examen_fisico_piel_faneras_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_examen_fisico_piel_faneras_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_examen_fisico_piel_otro_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_examen_fisico_validate_piel_otro();
  scCssBlur(oThis);
}

function sc_gs_form_examen_fisico_piel_otro_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_examen_fisico_piel_otro_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_examen_fisico_neuro_fuerza_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_examen_fisico_validate_neuro_fuerza();
  scCssBlur(oThis);
}

function sc_gs_form_examen_fisico_neuro_fuerza_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_examen_fisico_neuro_fuerza_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_examen_fisico_neuro_sensibilidad_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_examen_fisico_validate_neuro_sensibilidad();
  scCssBlur(oThis);
}

function sc_gs_form_examen_fisico_neuro_sensibilidad_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_examen_fisico_neuro_sensibilidad_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_examen_fisico_neuro_otro_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_examen_fisico_validate_neuro_otro();
  scCssBlur(oThis);
}

function sc_gs_form_examen_fisico_neuro_otro_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_examen_fisico_neuro_otro_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_examen_fisico_columna_alineacion_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_examen_fisico_validate_columna_alineacion();
  scCssBlur(oThis);
}

function sc_gs_form_examen_fisico_columna_alineacion_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_examen_fisico_columna_alineacion_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_examen_fisico_columna_testwells_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_examen_fisico_validate_columna_testwells();
  scCssBlur(oThis);
}

function sc_gs_form_examen_fisico_columna_testwells_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_examen_fisico_columna_testwells_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_examen_fisico_columna_flex_lateral_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_examen_fisico_validate_columna_flex_lateral();
  scCssBlur(oThis);
}

function sc_gs_form_examen_fisico_columna_flex_lateral_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_examen_fisico_columna_flex_lateral_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_examen_fisico_columna_rotacion_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_examen_fisico_validate_columna_rotacion();
  scCssBlur(oThis);
}

function sc_gs_form_examen_fisico_columna_rotacion_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_examen_fisico_columna_rotacion_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_examen_fisico_columna_dolor_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_examen_fisico_validate_columna_dolor();
  scCssBlur(oThis);
}

function sc_gs_form_examen_fisico_columna_dolor_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_examen_fisico_columna_dolor_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_examen_fisico_columna_masas_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_examen_fisico_validate_columna_masas();
  scCssBlur(oThis);
}

function sc_gs_form_examen_fisico_columna_masas_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_examen_fisico_columna_masas_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_examen_fisico_columna_otros_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_examen_fisico_validate_columna_otros();
  scCssBlur(oThis);
}

function sc_gs_form_examen_fisico_columna_otros_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_examen_fisico_columna_otros_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_examen_fisico_miemsup_finkel_d_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_examen_fisico_validate_miemsup_finkel_d();
  scCssBlur(oThis);
}

function sc_gs_form_examen_fisico_miemsup_finkel_d_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_examen_fisico_miemsup_finkel_d_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_examen_fisico_miemsup_finkel_i_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_examen_fisico_validate_miemsup_finkel_i();
  scCssBlur(oThis);
}

function sc_gs_form_examen_fisico_miemsup_finkel_i_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_examen_fisico_miemsup_finkel_i_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_examen_fisico_miemsup_tinel_d_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_examen_fisico_validate_miemsup_tinel_d();
  scCssBlur(oThis);
}

function sc_gs_form_examen_fisico_miemsup_tinel_d_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_examen_fisico_miemsup_tinel_d_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_examen_fisico_miemsup__tinel_i_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_examen_fisico_validate_miemsup__tinel_i();
  scCssBlur(oThis);
}

function sc_gs_form_examen_fisico_miemsup__tinel_i_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_examen_fisico_miemsup__tinel_i_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_examen_fisico_miemsup_phalen_d_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_examen_fisico_validate_miemsup_phalen_d();
  scCssBlur(oThis);
}

function sc_gs_form_examen_fisico_miemsup_phalen_d_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_examen_fisico_miemsup_phalen_d_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_examen_fisico_miemsup_phalen_i_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_examen_fisico_validate_miemsup_phalen_i();
  scCssBlur(oThis);
}

function sc_gs_form_examen_fisico_miemsup_phalen_i_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_examen_fisico_miemsup_phalen_i_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_examen_fisico_miemsup_pinz_der_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_examen_fisico_validate_miemsup_pinz_der();
  scCssBlur(oThis);
}

function sc_gs_form_examen_fisico_miemsup_pinz_der_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_examen_fisico_miemsup_pinz_der_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_examen_fisico_miemsup_pinz_izq_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_examen_fisico_validate_miemsup_pinz_izq();
  scCssBlur(oThis);
}

function sc_gs_form_examen_fisico_miemsup_pinz_izq_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_examen_fisico_miemsup_pinz_izq_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_examen_fisico_miemsup_epicon_d_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_examen_fisico_validate_miemsup_epicon_d();
  scCssBlur(oThis);
}

function sc_gs_form_examen_fisico_miemsup_epicon_d_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_examen_fisico_miemsup_epicon_d_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_examen_fisico_miemsup_epicon_i_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_examen_fisico_validate_miemsup_epicon_i();
  scCssBlur(oThis);
}

function sc_gs_form_examen_fisico_miemsup_epicon_i_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_examen_fisico_miemsup_epicon_i_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_examen_fisico_miemsup_otro_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_examen_fisico_validate_miemsup_otro();
  scCssBlur(oThis);
}

function sc_gs_form_examen_fisico_miemsup_otro_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_examen_fisico_miemsup_otro_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_examen_fisico_mieminf_lassegue_d_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_examen_fisico_validate_mieminf_lassegue_d();
  scCssBlur(oThis);
}

function sc_gs_form_examen_fisico_mieminf_lassegue_d_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_examen_fisico_mieminf_lassegue_d_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_examen_fisico_miemsup_lassegue_i_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_examen_fisico_validate_miemsup_lassegue_i();
  scCssBlur(oThis);
}

function sc_gs_form_examen_fisico_miemsup_lassegue_i_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_examen_fisico_miemsup_lassegue_i_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_examen_fisico_miemsup_pulsos_per_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_examen_fisico_validate_miemsup_pulsos_per();
  scCssBlur(oThis);
}

function sc_gs_form_examen_fisico_miemsup_pulsos_per_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_examen_fisico_miemsup_pulsos_per_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_examen_fisico_miemsup_otros_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_examen_fisico_validate_miemsup_otros();
  scCssBlur(oThis);
}

function sc_gs_form_examen_fisico_miemsup_otros_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_examen_fisico_miemsup_otros_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_examen_fisico_postura_simetria_homb_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_examen_fisico_validate_postura_simetria_homb();
  scCssBlur(oThis);
}

function sc_gs_form_examen_fisico_postura_simetria_homb_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_examen_fisico_postura_simetria_homb_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_examen_fisico_postura_simetria_cadera_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_examen_fisico_validate_postura_simetria_cadera();
  scCssBlur(oThis);
}

function sc_gs_form_examen_fisico_postura_simetria_cadera_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_examen_fisico_postura_simetria_cadera_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_examen_fisico_postura_prueba_hiper_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_examen_fisico_postura_prueba_elast_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_examen_fisico_postura_otros_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_examen_fisico_validate_postura_otros();
  scCssBlur(oThis);
}

function sc_gs_form_examen_fisico_postura_otros_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_examen_fisico_postura_otros_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_examen_fisico_otros_hallazgos_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_examen_fisico_validate_otros_hallazgos();
  scCssBlur(oThis);
}

function sc_gs_form_examen_fisico_otros_hallazgos_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_examen_fisico_otros_hallazgos_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_examen_fisico_alturas_romberg_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_examen_fisico_validate_alturas_romberg();
  scCssBlur(oThis);
}

function sc_gs_form_examen_fisico_alturas_romberg_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_examen_fisico_alturas_romberg_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_examen_fisico_alturas_dedonariz_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_examen_fisico_validate_alturas_dedonariz();
  scCssBlur(oThis);
}

function sc_gs_form_examen_fisico_alturas_dedonariz_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_examen_fisico_alturas_dedonariz_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_examen_fisico_alturas_marchaciegas_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_examen_fisico_validate_alturas_marchaciegas();
  scCssBlur(oThis);
}

function sc_gs_form_examen_fisico_alturas_marchaciegas_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_examen_fisico_alturas_marchaciegas_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_examen_fisico_alturas_escalones_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_examen_fisico_validate_alturas_escalones();
  scCssBlur(oThis);
}

function sc_gs_form_examen_fisico_alturas_escalones_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_examen_fisico_alturas_escalones_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_examen_fisico_alturas_observaciones_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_examen_fisico_validate_alturas_observaciones();
  scCssBlur(oThis);
}

function sc_gs_form_examen_fisico_alturas_observaciones_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_examen_fisico_alturas_observaciones_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_examen_fisico_postura_abdomen_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_examen_fisico_validate_postura_abdomen();
  scCssBlur(oThis);
}

function sc_gs_form_examen_fisico_postura_abdomen_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_examen_fisico_postura_abdomen_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_examen_fisico_postura_cabeza_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_examen_fisico_validate_postura_cabeza();
  scCssBlur(oThis);
}

function sc_gs_form_examen_fisico_postura_cabeza_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_examen_fisico_postura_cabeza_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_examen_fisico_postura_hombros_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_examen_fisico_validate_postura_hombros();
  scCssBlur(oThis);
}

function sc_gs_form_examen_fisico_postura_hombros_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_examen_fisico_postura_hombros_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_examen_fisico_postura_miembrosinf_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_examen_fisico_validate_postura_miembrosinf();
  scCssBlur(oThis);
}

function sc_gs_form_examen_fisico_postura_miembrosinf_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_examen_fisico_postura_miembrosinf_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_examen_fisico_postura_miembrossup_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_examen_fisico_validate_postura_miembrossup();
  scCssBlur(oThis);
}

function sc_gs_form_examen_fisico_postura_miembrossup_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_examen_fisico_postura_miembrossup_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_examen_fisico_postura_pelvis_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_examen_fisico_validate_postura_pelvis();
  scCssBlur(oThis);
}

function sc_gs_form_examen_fisico_postura_pelvis_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_examen_fisico_postura_pelvis_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_examen_fisico_postura_tronco_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_examen_fisico_validate_postura_tronco();
  scCssBlur(oThis);
}

function sc_gs_form_examen_fisico_postura_tronco_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_examen_fisico_postura_tronco_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_examen_fisico_columna_cifosis_dorsal_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_examen_fisico_validate_columna_cifosis_dorsal();
  scCssBlur(oThis);
}

function sc_gs_form_examen_fisico_columna_cifosis_dorsal_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_examen_fisico_columna_cifosis_dorsal_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_examen_fisico_columna_espalda_plana_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_examen_fisico_validate_columna_espalda_plana();
  scCssBlur(oThis);
}

function sc_gs_form_examen_fisico_columna_espalda_plana_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_examen_fisico_columna_espalda_plana_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_examen_fisico_columna_lordosis_cervical_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_examen_fisico_validate_columna_lordosis_cervical();
  scCssBlur(oThis);
}

function sc_gs_form_examen_fisico_columna_lordosis_cervical_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_examen_fisico_columna_lordosis_cervical_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_examen_fisico_columna_lordosis_lumbar_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_examen_fisico_validate_columna_lordosis_lumbar();
  scCssBlur(oThis);
}

function sc_gs_form_examen_fisico_columna_lordosis_lumbar_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_examen_fisico_columna_lordosis_lumbar_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_examen_fisico_columna_rectificacion_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_examen_fisico_validate_columna_rectificacion();
  scCssBlur(oThis);
}

function sc_gs_form_examen_fisico_columna_rectificacion_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_examen_fisico_columna_rectificacion_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_examen_fisico_columna_rotoescoliosis_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_examen_fisico_validate_columna_rotoescoliosis();
  scCssBlur(oThis);
}

function sc_gs_form_examen_fisico_columna_rotoescoliosis_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_examen_fisico_columna_rotoescoliosis_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_examen_fisico_columna_prueba_schrober_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_examen_fisico_validate_columna_prueba_schrober();
  scCssBlur(oThis);
}

function sc_gs_form_examen_fisico_columna_prueba_schrober_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_examen_fisico_columna_prueba_schrober_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_examen_fisico_arcos_codo_ext_180_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_examen_fisico_validate_arcos_codo_ext_180();
  scCssBlur(oThis);
}

function sc_gs_form_examen_fisico_arcos_codo_ext_180_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_examen_fisico_arcos_codo_ext_180_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_examen_fisico_arcos_codo_flex_145_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_examen_fisico_validate_arcos_codo_flex_145();
  scCssBlur(oThis);
}

function sc_gs_form_examen_fisico_arcos_codo_flex_145_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_examen_fisico_arcos_codo_flex_145_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_examen_fisico_arcos_codo_prona_90_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_examen_fisico_validate_arcos_codo_prona_90();
  scCssBlur(oThis);
}

function sc_gs_form_examen_fisico_arcos_codo_prona_90_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_examen_fisico_arcos_codo_prona_90_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_examen_fisico_arcos_codo_supina_90_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_examen_fisico_validate_arcos_codo_supina_90();
  scCssBlur(oThis);
}

function sc_gs_form_examen_fisico_arcos_codo_supina_90_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_examen_fisico_arcos_codo_supina_90_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_examen_fisico_arcos_cuello_cervical_ext30_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_examen_fisico_validate_arcos_cuello_cervical_ext30();
  scCssBlur(oThis);
}

function sc_gs_form_examen_fisico_arcos_cuello_cervical_ext30_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_examen_fisico_arcos_cuello_cervical_ext30_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_examen_fisico_arcos_cuello_cervical_inc30_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_examen_fisico_validate_arcos_cuello_cervical_inc30();
  scCssBlur(oThis);
}

function sc_gs_form_examen_fisico_arcos_cuello_cervical_inc30_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_examen_fisico_arcos_cuello_cervical_inc30_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_examen_fisico_arcos_cuello_cervical_rot30_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_examen_fisico_validate_arcos_cuello_cervical_rot30();
  scCssBlur(oThis);
}

function sc_gs_form_examen_fisico_arcos_cuello_cervical_rot30_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_examen_fisico_arcos_cuello_cervical_rot30_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_examen_fisico_arcos_dedos_mano_abduc_20_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_examen_fisico_validate_arcos_dedos_mano_abduc_20();
  scCssBlur(oThis);
}

function sc_gs_form_examen_fisico_arcos_dedos_mano_abduc_20_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_examen_fisico_arcos_dedos_mano_abduc_20_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_examen_fisico_arcos_dedos_mano_ext40_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_examen_fisico_validate_arcos_dedos_mano_ext40();
  scCssBlur(oThis);
}

function sc_gs_form_examen_fisico_arcos_dedos_mano_ext40_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_examen_fisico_arcos_dedos_mano_ext40_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_examen_fisico_arcos_dedos_mano_flex90_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_examen_fisico_validate_arcos_dedos_mano_flex90();
  scCssBlur(oThis);
}

function sc_gs_form_examen_fisico_arcos_dedos_mano_flex90_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_examen_fisico_arcos_dedos_mano_flex90_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_examen_fisico_arcos_hombro_abdu_180_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_examen_fisico_validate_arcos_hombro_abdu_180();
  scCssBlur(oThis);
}

function sc_gs_form_examen_fisico_arcos_hombro_abdu_180_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_examen_fisico_arcos_hombro_abdu_180_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_examen_fisico_arcos_hombro_abdu_3045_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_examen_fisico_validate_arcos_hombro_abdu_3045();
  scCssBlur(oThis);
}

function sc_gs_form_examen_fisico_arcos_hombro_abdu_3045_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_examen_fisico_arcos_hombro_abdu_3045_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_examen_fisico_arcos_hombro_circundiccion360_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_examen_fisico_validate_arcos_hombro_circundiccion360();
  scCssBlur(oThis);
}

function sc_gs_form_examen_fisico_arcos_hombro_circundiccion360_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_examen_fisico_arcos_hombro_circundiccion360_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_examen_fisico_arcos_hombro_ext30_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_examen_fisico_validate_arcos_hombro_ext30();
  scCssBlur(oThis);
}

function sc_gs_form_examen_fisico_arcos_hombro_ext30_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_examen_fisico_arcos_hombro_ext30_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_examen_fisico_arcos_hombro_flex180_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_examen_fisico_validate_arcos_hombro_flex180();
  scCssBlur(oThis);
}

function sc_gs_form_examen_fisico_arcos_hombro_flex180_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_examen_fisico_arcos_hombro_flex180_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_examen_fisico_arcos_hombro_rota_ext90_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_examen_fisico_validate_arcos_hombro_rota_ext90();
  scCssBlur(oThis);
}

function sc_gs_form_examen_fisico_arcos_hombro_rota_ext90_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_examen_fisico_arcos_hombro_rota_ext90_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_examen_fisico_arcos_hombro_rota_int90_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_examen_fisico_validate_arcos_hombro_rota_int90();
  scCssBlur(oThis);
}

function sc_gs_form_examen_fisico_arcos_hombro_rota_int90_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_examen_fisico_arcos_hombro_rota_int90_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_examen_fisico_arcos_muneca_desv_ext45_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_examen_fisico_validate_arcos_muneca_desv_ext45();
  scCssBlur(oThis);
}

function sc_gs_form_examen_fisico_arcos_muneca_desv_ext45_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_examen_fisico_arcos_muneca_desv_ext45_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_examen_fisico_arcos_muneca_desv_int15_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_examen_fisico_validate_arcos_muneca_desv_int15();
  scCssBlur(oThis);
}

function sc_gs_form_examen_fisico_arcos_muneca_desv_int15_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_examen_fisico_arcos_muneca_desv_int15_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_examen_fisico_arcos_muneca_flex_dors_80_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_examen_fisico_validate_arcos_muneca_flex_dors_80();
  scCssBlur(oThis);
}

function sc_gs_form_examen_fisico_arcos_muneca_flex_dors_80_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_examen_fisico_arcos_muneca_flex_dors_80_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_examen_fisico_arcos_muneca_flex_pal_85_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_examen_fisico_validate_arcos_muneca_flex_pal_85();
  scCssBlur(oThis);
}

function sc_gs_form_examen_fisico_arcos_muneca_flex_pal_85_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_examen_fisico_arcos_muneca_flex_pal_85_onfocus(oThis, iSeqRow) {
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
	displayChange_block("13", status);
	displayChange_block("14", status);
	displayChange_block("15", status);
	displayChange_block("16", status);
}

function displayChange_page_1(status) {
	displayChange_block("17", status);
}

function displayChange_page_2(status) {
	displayChange_block("18", status);
	displayChange_block("19", status);
	displayChange_block("20", status);
	displayChange_block("21", status);
	displayChange_block("22", status);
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
	if ("22" == block) {
		displayChange_block_22(status);
	}
}

function displayChange_block_0(status) {
	displayChange_field("sv_presion_sistolica", "", status);
	displayChange_field("sv_presion_diastolica", "", status);
	displayChange_field("sv_frec_respiratoria", "", status);
	displayChange_field("sv_frec_cardiaca", "", status);
	displayChange_field("sv_temperatura", "", status);
	displayChange_field("id_examenfisico", "", status);
}

function displayChange_block_1(status) {
	displayChange_field("typ_peso", "", status);
	displayChange_field("typ_talla", "", status);
	displayChange_field("typ_imc", "", status);
	displayChange_field("typ_perimetro_abdominal", "", status);
	displayChange_field("typ_interpretacion", "", status);
	displayChange_field("typ_lateralidad_dominante", "", status);
}

function displayChange_block_2(status) {
	displayChange_field("cabeza_cuero_cabelludo", "", status);
	displayChange_field("cabeza_otro", "", status);
}

function displayChange_block_3(status) {
	displayChange_field("ojos_escleras", "", status);
	displayChange_field("ojos_estrabismo", "", status);
	displayChange_field("ojos_hiperemia", "", status);
	displayChange_field("ojos_pupilas", "", status);
	displayChange_field("ojos_otro", "", status);
}

function displayChange_block_4(status) {
	displayChange_field("oidos_exam_externo", "", status);
	displayChange_field("oidos_timpanos", "", status);
	displayChange_field("oidos_otro", "", status);
}

function displayChange_block_5(status) {
	displayChange_field("nariz_tabique", "", status);
	displayChange_field("nariz_rinorrea", "", status);
	displayChange_field("nariz_sangrado", "", status);
	displayChange_field("nariz_otro", "", status);
}

function displayChange_block_6(status) {
	displayChange_field("boca_mucosa_oral", "", status);
	displayChange_field("boca_dentadura", "", status);
	displayChange_field("boca_otro", "", status);
}

function displayChange_block_7(status) {
	displayChange_field("cuello_movilidad", "", status);
	displayChange_field("cuello_masas", "", status);
	displayChange_field("cuello_adenopatias", "", status);
	displayChange_field("cuello_ing_yugular", "", status);
	displayChange_field("cuello_otro", "", status);
}

function displayChange_block_8(status) {
	displayChange_field("torax_expansion", "", status);
	displayChange_field("torax_ganglios", "", status);
	displayChange_field("torax_mamas", "", status);
	displayChange_field("torax_otro", "", status);
}

function displayChange_block_9(status) {
	displayChange_field("cardio_ruidos", "", status);
	displayChange_field("cardio_auscultacion", "", status);
	displayChange_field("cardio_otros", "", status);
}

function displayChange_block_10(status) {
	displayChange_field("abdomen_inspeccion", "", status);
	displayChange_field("abdomen_palpacion", "", status);
	displayChange_field("abdomen_auscultacion", "", status);
	displayChange_field("abdomen_otros", "", status);
}

function displayChange_block_11(status) {
	displayChange_field("genitales_externos", "", status);
	displayChange_field("genitales_tacto", "", status);
	displayChange_field("genitales_otro", "", status);
}

function displayChange_block_12(status) {
	displayChange_field("osteomus_articulaciones", "", status);
	displayChange_field("osteomus_otro", "", status);
}

function displayChange_block_13(status) {
	displayChange_field("piel_faneras", "", status);
	displayChange_field("piel_otro", "", status);
}

function displayChange_block_14(status) {
	displayChange_field("neuro_fuerza", "", status);
	displayChange_field("neuro_sensibilidad", "", status);
	displayChange_field("neuro_otro", "", status);
}

function displayChange_block_15(status) {
	displayChange_field("extrem_inspeccion", "", status);
	displayChange_field("extrem_deformidad", "", status);
	displayChange_field("extrem_edemas", "", status);
	displayChange_field("extrem_otros", "", status);
}

function displayChange_block_16(status) {
	displayChange_field("otros_hallazgos", "", status);
	displayChange_field("consulta", "", status);
	displayChange_field("control", "", status);
}

function displayChange_block_17(status) {
	displayChange_field("alturas_romberg", "", status);
	displayChange_field("alturas_dedonariz", "", status);
	displayChange_field("alturas_marchaciegas", "", status);
	displayChange_field("alturas_escalones", "", status);
	displayChange_field("alturas_observaciones", "", status);
}

function displayChange_block_18(status) {
	displayChange_field("postura_simetria_homb", "", status);
	displayChange_field("postura_simetria_cadera", "", status);
	displayChange_field("postura_abdomen", "", status);
	displayChange_field("postura_cabeza", "", status);
	displayChange_field("postura_hombros", "", status);
	displayChange_field("postura_miembrosinf", "", status);
	displayChange_field("postura_miembrossup", "", status);
	displayChange_field("postura_pelvis", "", status);
	displayChange_field("postura_tronco", "", status);
	displayChange_field("postura_otros", "", status);
}

function displayChange_block_19(status) {
	displayChange_field("arcos_codo_ext_180", "", status);
	displayChange_field("arcos_codo_flex_145", "", status);
	displayChange_field("arcos_codo_prona_90", "", status);
	displayChange_field("arcos_codo_supina_90", "", status);
	displayChange_field("arcos_cuello_cervical_ext30", "", status);
	displayChange_field("arcos_cuello_cervical_inc30", "", status);
	displayChange_field("arcos_cuello_cervical_rot30", "", status);
	displayChange_field("arcos_dedos_mano_abduc_20", "", status);
	displayChange_field("arcos_dedos_mano_ext40", "", status);
	displayChange_field("arcos_dedos_mano_flex90", "", status);
	displayChange_field("arcos_hombro_abdu_180", "", status);
	displayChange_field("arcos_hombro_abdu_3045", "", status);
	displayChange_field("arcos_hombro_circundiccion360", "", status);
	displayChange_field("arcos_hombro_ext30", "", status);
	displayChange_field("arcos_hombro_flex180", "", status);
	displayChange_field("arcos_hombro_rota_ext90", "", status);
	displayChange_field("arcos_hombro_rota_int90", "", status);
	displayChange_field("arcos_muneca_desv_ext45", "", status);
	displayChange_field("arcos_muneca_desv_int15", "", status);
	displayChange_field("arcos_muneca_flex_dors_80", "", status);
	displayChange_field("arcos_muneca_flex_pal_85", "", status);
}

function displayChange_block_20(status) {
	displayChange_field("miemsup_finkel_d", "", status);
	displayChange_field("miemsup_finkel_i", "", status);
	displayChange_field("miemsup_tinel_d", "", status);
	displayChange_field("miemsup__tinel_i", "", status);
	displayChange_field("miemsup_phalen_d", "", status);
	displayChange_field("miemsup_phalen_i", "", status);
	displayChange_field("miemsup_pinz_der", "", status);
	displayChange_field("miemsup_pinz_izq", "", status);
	displayChange_field("miemsup_epicon_d", "", status);
	displayChange_field("miemsup_epicon_i", "", status);
	displayChange_field("miemsup_otro", "", status);
}

function displayChange_block_21(status) {
	displayChange_field("mieminf_lassegue_d", "", status);
	displayChange_field("miemsup_lassegue_i", "", status);
	displayChange_field("miemsup_pulsos_per", "", status);
	displayChange_field("miemsup_otros", "", status);
}

function displayChange_block_22(status) {
	displayChange_field("columna_cifosis_dorsal", "", status);
	displayChange_field("columna_espalda_plana", "", status);
	displayChange_field("columna_lordosis_cervical", "", status);
	displayChange_field("columna_lordosis_lumbar", "", status);
	displayChange_field("columna_rectificacion", "", status);
	displayChange_field("columna_rotoescoliosis", "", status);
	displayChange_field("columna_prueba_schrober", "", status);
	displayChange_field("columna_alineacion", "", status);
	displayChange_field("columna_testwells", "", status);
	displayChange_field("columna_flex_lateral", "", status);
	displayChange_field("columna_rotacion", "", status);
	displayChange_field("columna_dolor", "", status);
	displayChange_field("columna_masas", "", status);
	displayChange_field("columna_otros", "", status);
}

function displayChange_row(row, status) {
	displayChange_field_sv_presion_sistolica(row, status);
	displayChange_field_sv_presion_diastolica(row, status);
	displayChange_field_sv_frec_respiratoria(row, status);
	displayChange_field_sv_frec_cardiaca(row, status);
	displayChange_field_sv_temperatura(row, status);
	displayChange_field_id_examenfisico(row, status);
	displayChange_field_typ_peso(row, status);
	displayChange_field_typ_talla(row, status);
	displayChange_field_typ_imc(row, status);
	displayChange_field_typ_perimetro_abdominal(row, status);
	displayChange_field_typ_interpretacion(row, status);
	displayChange_field_typ_lateralidad_dominante(row, status);
	displayChange_field_cabeza_cuero_cabelludo(row, status);
	displayChange_field_cabeza_otro(row, status);
	displayChange_field_ojos_escleras(row, status);
	displayChange_field_ojos_estrabismo(row, status);
	displayChange_field_ojos_hiperemia(row, status);
	displayChange_field_ojos_pupilas(row, status);
	displayChange_field_ojos_otro(row, status);
	displayChange_field_oidos_exam_externo(row, status);
	displayChange_field_oidos_timpanos(row, status);
	displayChange_field_oidos_otro(row, status);
	displayChange_field_nariz_tabique(row, status);
	displayChange_field_nariz_rinorrea(row, status);
	displayChange_field_nariz_sangrado(row, status);
	displayChange_field_nariz_otro(row, status);
	displayChange_field_boca_mucosa_oral(row, status);
	displayChange_field_boca_dentadura(row, status);
	displayChange_field_boca_otro(row, status);
	displayChange_field_cuello_movilidad(row, status);
	displayChange_field_cuello_masas(row, status);
	displayChange_field_cuello_adenopatias(row, status);
	displayChange_field_cuello_ing_yugular(row, status);
	displayChange_field_cuello_otro(row, status);
	displayChange_field_torax_expansion(row, status);
	displayChange_field_torax_ganglios(row, status);
	displayChange_field_torax_mamas(row, status);
	displayChange_field_torax_otro(row, status);
	displayChange_field_cardio_ruidos(row, status);
	displayChange_field_cardio_auscultacion(row, status);
	displayChange_field_cardio_otros(row, status);
	displayChange_field_abdomen_inspeccion(row, status);
	displayChange_field_abdomen_palpacion(row, status);
	displayChange_field_abdomen_auscultacion(row, status);
	displayChange_field_abdomen_otros(row, status);
	displayChange_field_genitales_externos(row, status);
	displayChange_field_genitales_tacto(row, status);
	displayChange_field_genitales_otro(row, status);
	displayChange_field_osteomus_articulaciones(row, status);
	displayChange_field_osteomus_otro(row, status);
	displayChange_field_piel_faneras(row, status);
	displayChange_field_piel_otro(row, status);
	displayChange_field_neuro_fuerza(row, status);
	displayChange_field_neuro_sensibilidad(row, status);
	displayChange_field_neuro_otro(row, status);
	displayChange_field_extrem_inspeccion(row, status);
	displayChange_field_extrem_deformidad(row, status);
	displayChange_field_extrem_edemas(row, status);
	displayChange_field_extrem_otros(row, status);
	displayChange_field_otros_hallazgos(row, status);
	displayChange_field_consulta(row, status);
	displayChange_field_control(row, status);
	displayChange_field_alturas_romberg(row, status);
	displayChange_field_alturas_dedonariz(row, status);
	displayChange_field_alturas_marchaciegas(row, status);
	displayChange_field_alturas_escalones(row, status);
	displayChange_field_alturas_observaciones(row, status);
	displayChange_field_postura_simetria_homb(row, status);
	displayChange_field_postura_simetria_cadera(row, status);
	displayChange_field_postura_abdomen(row, status);
	displayChange_field_postura_cabeza(row, status);
	displayChange_field_postura_hombros(row, status);
	displayChange_field_postura_miembrosinf(row, status);
	displayChange_field_postura_miembrossup(row, status);
	displayChange_field_postura_pelvis(row, status);
	displayChange_field_postura_tronco(row, status);
	displayChange_field_postura_otros(row, status);
	displayChange_field_arcos_codo_ext_180(row, status);
	displayChange_field_arcos_codo_flex_145(row, status);
	displayChange_field_arcos_codo_prona_90(row, status);
	displayChange_field_arcos_codo_supina_90(row, status);
	displayChange_field_arcos_cuello_cervical_ext30(row, status);
	displayChange_field_arcos_cuello_cervical_inc30(row, status);
	displayChange_field_arcos_cuello_cervical_rot30(row, status);
	displayChange_field_arcos_dedos_mano_abduc_20(row, status);
	displayChange_field_arcos_dedos_mano_ext40(row, status);
	displayChange_field_arcos_dedos_mano_flex90(row, status);
	displayChange_field_arcos_hombro_abdu_180(row, status);
	displayChange_field_arcos_hombro_abdu_3045(row, status);
	displayChange_field_arcos_hombro_circundiccion360(row, status);
	displayChange_field_arcos_hombro_ext30(row, status);
	displayChange_field_arcos_hombro_flex180(row, status);
	displayChange_field_arcos_hombro_rota_ext90(row, status);
	displayChange_field_arcos_hombro_rota_int90(row, status);
	displayChange_field_arcos_muneca_desv_ext45(row, status);
	displayChange_field_arcos_muneca_desv_int15(row, status);
	displayChange_field_arcos_muneca_flex_dors_80(row, status);
	displayChange_field_arcos_muneca_flex_pal_85(row, status);
	displayChange_field_miemsup_finkel_d(row, status);
	displayChange_field_miemsup_finkel_i(row, status);
	displayChange_field_miemsup_tinel_d(row, status);
	displayChange_field_miemsup__tinel_i(row, status);
	displayChange_field_miemsup_phalen_d(row, status);
	displayChange_field_miemsup_phalen_i(row, status);
	displayChange_field_miemsup_pinz_der(row, status);
	displayChange_field_miemsup_pinz_izq(row, status);
	displayChange_field_miemsup_epicon_d(row, status);
	displayChange_field_miemsup_epicon_i(row, status);
	displayChange_field_miemsup_otro(row, status);
	displayChange_field_mieminf_lassegue_d(row, status);
	displayChange_field_miemsup_lassegue_i(row, status);
	displayChange_field_miemsup_pulsos_per(row, status);
	displayChange_field_miemsup_otros(row, status);
	displayChange_field_columna_cifosis_dorsal(row, status);
	displayChange_field_columna_espalda_plana(row, status);
	displayChange_field_columna_lordosis_cervical(row, status);
	displayChange_field_columna_lordosis_lumbar(row, status);
	displayChange_field_columna_rectificacion(row, status);
	displayChange_field_columna_rotoescoliosis(row, status);
	displayChange_field_columna_prueba_schrober(row, status);
	displayChange_field_columna_alineacion(row, status);
	displayChange_field_columna_testwells(row, status);
	displayChange_field_columna_flex_lateral(row, status);
	displayChange_field_columna_rotacion(row, status);
	displayChange_field_columna_dolor(row, status);
	displayChange_field_columna_masas(row, status);
	displayChange_field_columna_otros(row, status);
}

function displayChange_field(field, row, status) {
	if ("sv_presion_sistolica" == field) {
		displayChange_field_sv_presion_sistolica(row, status);
	}
	if ("sv_presion_diastolica" == field) {
		displayChange_field_sv_presion_diastolica(row, status);
	}
	if ("sv_frec_respiratoria" == field) {
		displayChange_field_sv_frec_respiratoria(row, status);
	}
	if ("sv_frec_cardiaca" == field) {
		displayChange_field_sv_frec_cardiaca(row, status);
	}
	if ("sv_temperatura" == field) {
		displayChange_field_sv_temperatura(row, status);
	}
	if ("id_examenfisico" == field) {
		displayChange_field_id_examenfisico(row, status);
	}
	if ("typ_peso" == field) {
		displayChange_field_typ_peso(row, status);
	}
	if ("typ_talla" == field) {
		displayChange_field_typ_talla(row, status);
	}
	if ("typ_imc" == field) {
		displayChange_field_typ_imc(row, status);
	}
	if ("typ_perimetro_abdominal" == field) {
		displayChange_field_typ_perimetro_abdominal(row, status);
	}
	if ("typ_interpretacion" == field) {
		displayChange_field_typ_interpretacion(row, status);
	}
	if ("typ_lateralidad_dominante" == field) {
		displayChange_field_typ_lateralidad_dominante(row, status);
	}
	if ("cabeza_cuero_cabelludo" == field) {
		displayChange_field_cabeza_cuero_cabelludo(row, status);
	}
	if ("cabeza_otro" == field) {
		displayChange_field_cabeza_otro(row, status);
	}
	if ("ojos_escleras" == field) {
		displayChange_field_ojos_escleras(row, status);
	}
	if ("ojos_estrabismo" == field) {
		displayChange_field_ojos_estrabismo(row, status);
	}
	if ("ojos_hiperemia" == field) {
		displayChange_field_ojos_hiperemia(row, status);
	}
	if ("ojos_pupilas" == field) {
		displayChange_field_ojos_pupilas(row, status);
	}
	if ("ojos_otro" == field) {
		displayChange_field_ojos_otro(row, status);
	}
	if ("oidos_exam_externo" == field) {
		displayChange_field_oidos_exam_externo(row, status);
	}
	if ("oidos_timpanos" == field) {
		displayChange_field_oidos_timpanos(row, status);
	}
	if ("oidos_otro" == field) {
		displayChange_field_oidos_otro(row, status);
	}
	if ("nariz_tabique" == field) {
		displayChange_field_nariz_tabique(row, status);
	}
	if ("nariz_rinorrea" == field) {
		displayChange_field_nariz_rinorrea(row, status);
	}
	if ("nariz_sangrado" == field) {
		displayChange_field_nariz_sangrado(row, status);
	}
	if ("nariz_otro" == field) {
		displayChange_field_nariz_otro(row, status);
	}
	if ("boca_mucosa_oral" == field) {
		displayChange_field_boca_mucosa_oral(row, status);
	}
	if ("boca_dentadura" == field) {
		displayChange_field_boca_dentadura(row, status);
	}
	if ("boca_otro" == field) {
		displayChange_field_boca_otro(row, status);
	}
	if ("cuello_movilidad" == field) {
		displayChange_field_cuello_movilidad(row, status);
	}
	if ("cuello_masas" == field) {
		displayChange_field_cuello_masas(row, status);
	}
	if ("cuello_adenopatias" == field) {
		displayChange_field_cuello_adenopatias(row, status);
	}
	if ("cuello_ing_yugular" == field) {
		displayChange_field_cuello_ing_yugular(row, status);
	}
	if ("cuello_otro" == field) {
		displayChange_field_cuello_otro(row, status);
	}
	if ("torax_expansion" == field) {
		displayChange_field_torax_expansion(row, status);
	}
	if ("torax_ganglios" == field) {
		displayChange_field_torax_ganglios(row, status);
	}
	if ("torax_mamas" == field) {
		displayChange_field_torax_mamas(row, status);
	}
	if ("torax_otro" == field) {
		displayChange_field_torax_otro(row, status);
	}
	if ("cardio_ruidos" == field) {
		displayChange_field_cardio_ruidos(row, status);
	}
	if ("cardio_auscultacion" == field) {
		displayChange_field_cardio_auscultacion(row, status);
	}
	if ("cardio_otros" == field) {
		displayChange_field_cardio_otros(row, status);
	}
	if ("abdomen_inspeccion" == field) {
		displayChange_field_abdomen_inspeccion(row, status);
	}
	if ("abdomen_palpacion" == field) {
		displayChange_field_abdomen_palpacion(row, status);
	}
	if ("abdomen_auscultacion" == field) {
		displayChange_field_abdomen_auscultacion(row, status);
	}
	if ("abdomen_otros" == field) {
		displayChange_field_abdomen_otros(row, status);
	}
	if ("genitales_externos" == field) {
		displayChange_field_genitales_externos(row, status);
	}
	if ("genitales_tacto" == field) {
		displayChange_field_genitales_tacto(row, status);
	}
	if ("genitales_otro" == field) {
		displayChange_field_genitales_otro(row, status);
	}
	if ("osteomus_articulaciones" == field) {
		displayChange_field_osteomus_articulaciones(row, status);
	}
	if ("osteomus_otro" == field) {
		displayChange_field_osteomus_otro(row, status);
	}
	if ("piel_faneras" == field) {
		displayChange_field_piel_faneras(row, status);
	}
	if ("piel_otro" == field) {
		displayChange_field_piel_otro(row, status);
	}
	if ("neuro_fuerza" == field) {
		displayChange_field_neuro_fuerza(row, status);
	}
	if ("neuro_sensibilidad" == field) {
		displayChange_field_neuro_sensibilidad(row, status);
	}
	if ("neuro_otro" == field) {
		displayChange_field_neuro_otro(row, status);
	}
	if ("extrem_inspeccion" == field) {
		displayChange_field_extrem_inspeccion(row, status);
	}
	if ("extrem_deformidad" == field) {
		displayChange_field_extrem_deformidad(row, status);
	}
	if ("extrem_edemas" == field) {
		displayChange_field_extrem_edemas(row, status);
	}
	if ("extrem_otros" == field) {
		displayChange_field_extrem_otros(row, status);
	}
	if ("otros_hallazgos" == field) {
		displayChange_field_otros_hallazgos(row, status);
	}
	if ("consulta" == field) {
		displayChange_field_consulta(row, status);
	}
	if ("control" == field) {
		displayChange_field_control(row, status);
	}
	if ("alturas_romberg" == field) {
		displayChange_field_alturas_romberg(row, status);
	}
	if ("alturas_dedonariz" == field) {
		displayChange_field_alturas_dedonariz(row, status);
	}
	if ("alturas_marchaciegas" == field) {
		displayChange_field_alturas_marchaciegas(row, status);
	}
	if ("alturas_escalones" == field) {
		displayChange_field_alturas_escalones(row, status);
	}
	if ("alturas_observaciones" == field) {
		displayChange_field_alturas_observaciones(row, status);
	}
	if ("postura_simetria_homb" == field) {
		displayChange_field_postura_simetria_homb(row, status);
	}
	if ("postura_simetria_cadera" == field) {
		displayChange_field_postura_simetria_cadera(row, status);
	}
	if ("postura_abdomen" == field) {
		displayChange_field_postura_abdomen(row, status);
	}
	if ("postura_cabeza" == field) {
		displayChange_field_postura_cabeza(row, status);
	}
	if ("postura_hombros" == field) {
		displayChange_field_postura_hombros(row, status);
	}
	if ("postura_miembrosinf" == field) {
		displayChange_field_postura_miembrosinf(row, status);
	}
	if ("postura_miembrossup" == field) {
		displayChange_field_postura_miembrossup(row, status);
	}
	if ("postura_pelvis" == field) {
		displayChange_field_postura_pelvis(row, status);
	}
	if ("postura_tronco" == field) {
		displayChange_field_postura_tronco(row, status);
	}
	if ("postura_otros" == field) {
		displayChange_field_postura_otros(row, status);
	}
	if ("arcos_codo_ext_180" == field) {
		displayChange_field_arcos_codo_ext_180(row, status);
	}
	if ("arcos_codo_flex_145" == field) {
		displayChange_field_arcos_codo_flex_145(row, status);
	}
	if ("arcos_codo_prona_90" == field) {
		displayChange_field_arcos_codo_prona_90(row, status);
	}
	if ("arcos_codo_supina_90" == field) {
		displayChange_field_arcos_codo_supina_90(row, status);
	}
	if ("arcos_cuello_cervical_ext30" == field) {
		displayChange_field_arcos_cuello_cervical_ext30(row, status);
	}
	if ("arcos_cuello_cervical_inc30" == field) {
		displayChange_field_arcos_cuello_cervical_inc30(row, status);
	}
	if ("arcos_cuello_cervical_rot30" == field) {
		displayChange_field_arcos_cuello_cervical_rot30(row, status);
	}
	if ("arcos_dedos_mano_abduc_20" == field) {
		displayChange_field_arcos_dedos_mano_abduc_20(row, status);
	}
	if ("arcos_dedos_mano_ext40" == field) {
		displayChange_field_arcos_dedos_mano_ext40(row, status);
	}
	if ("arcos_dedos_mano_flex90" == field) {
		displayChange_field_arcos_dedos_mano_flex90(row, status);
	}
	if ("arcos_hombro_abdu_180" == field) {
		displayChange_field_arcos_hombro_abdu_180(row, status);
	}
	if ("arcos_hombro_abdu_3045" == field) {
		displayChange_field_arcos_hombro_abdu_3045(row, status);
	}
	if ("arcos_hombro_circundiccion360" == field) {
		displayChange_field_arcos_hombro_circundiccion360(row, status);
	}
	if ("arcos_hombro_ext30" == field) {
		displayChange_field_arcos_hombro_ext30(row, status);
	}
	if ("arcos_hombro_flex180" == field) {
		displayChange_field_arcos_hombro_flex180(row, status);
	}
	if ("arcos_hombro_rota_ext90" == field) {
		displayChange_field_arcos_hombro_rota_ext90(row, status);
	}
	if ("arcos_hombro_rota_int90" == field) {
		displayChange_field_arcos_hombro_rota_int90(row, status);
	}
	if ("arcos_muneca_desv_ext45" == field) {
		displayChange_field_arcos_muneca_desv_ext45(row, status);
	}
	if ("arcos_muneca_desv_int15" == field) {
		displayChange_field_arcos_muneca_desv_int15(row, status);
	}
	if ("arcos_muneca_flex_dors_80" == field) {
		displayChange_field_arcos_muneca_flex_dors_80(row, status);
	}
	if ("arcos_muneca_flex_pal_85" == field) {
		displayChange_field_arcos_muneca_flex_pal_85(row, status);
	}
	if ("miemsup_finkel_d" == field) {
		displayChange_field_miemsup_finkel_d(row, status);
	}
	if ("miemsup_finkel_i" == field) {
		displayChange_field_miemsup_finkel_i(row, status);
	}
	if ("miemsup_tinel_d" == field) {
		displayChange_field_miemsup_tinel_d(row, status);
	}
	if ("miemsup__tinel_i" == field) {
		displayChange_field_miemsup__tinel_i(row, status);
	}
	if ("miemsup_phalen_d" == field) {
		displayChange_field_miemsup_phalen_d(row, status);
	}
	if ("miemsup_phalen_i" == field) {
		displayChange_field_miemsup_phalen_i(row, status);
	}
	if ("miemsup_pinz_der" == field) {
		displayChange_field_miemsup_pinz_der(row, status);
	}
	if ("miemsup_pinz_izq" == field) {
		displayChange_field_miemsup_pinz_izq(row, status);
	}
	if ("miemsup_epicon_d" == field) {
		displayChange_field_miemsup_epicon_d(row, status);
	}
	if ("miemsup_epicon_i" == field) {
		displayChange_field_miemsup_epicon_i(row, status);
	}
	if ("miemsup_otro" == field) {
		displayChange_field_miemsup_otro(row, status);
	}
	if ("mieminf_lassegue_d" == field) {
		displayChange_field_mieminf_lassegue_d(row, status);
	}
	if ("miemsup_lassegue_i" == field) {
		displayChange_field_miemsup_lassegue_i(row, status);
	}
	if ("miemsup_pulsos_per" == field) {
		displayChange_field_miemsup_pulsos_per(row, status);
	}
	if ("miemsup_otros" == field) {
		displayChange_field_miemsup_otros(row, status);
	}
	if ("columna_cifosis_dorsal" == field) {
		displayChange_field_columna_cifosis_dorsal(row, status);
	}
	if ("columna_espalda_plana" == field) {
		displayChange_field_columna_espalda_plana(row, status);
	}
	if ("columna_lordosis_cervical" == field) {
		displayChange_field_columna_lordosis_cervical(row, status);
	}
	if ("columna_lordosis_lumbar" == field) {
		displayChange_field_columna_lordosis_lumbar(row, status);
	}
	if ("columna_rectificacion" == field) {
		displayChange_field_columna_rectificacion(row, status);
	}
	if ("columna_rotoescoliosis" == field) {
		displayChange_field_columna_rotoescoliosis(row, status);
	}
	if ("columna_prueba_schrober" == field) {
		displayChange_field_columna_prueba_schrober(row, status);
	}
	if ("columna_alineacion" == field) {
		displayChange_field_columna_alineacion(row, status);
	}
	if ("columna_testwells" == field) {
		displayChange_field_columna_testwells(row, status);
	}
	if ("columna_flex_lateral" == field) {
		displayChange_field_columna_flex_lateral(row, status);
	}
	if ("columna_rotacion" == field) {
		displayChange_field_columna_rotacion(row, status);
	}
	if ("columna_dolor" == field) {
		displayChange_field_columna_dolor(row, status);
	}
	if ("columna_masas" == field) {
		displayChange_field_columna_masas(row, status);
	}
	if ("columna_otros" == field) {
		displayChange_field_columna_otros(row, status);
	}
}

function displayChange_field_sv_presion_sistolica(row, status) {
}

function displayChange_field_sv_presion_diastolica(row, status) {
}

function displayChange_field_sv_frec_respiratoria(row, status) {
}

function displayChange_field_sv_frec_cardiaca(row, status) {
}

function displayChange_field_sv_temperatura(row, status) {
}

function displayChange_field_id_examenfisico(row, status) {
}

function displayChange_field_typ_peso(row, status) {
}

function displayChange_field_typ_talla(row, status) {
}

function displayChange_field_typ_imc(row, status) {
}

function displayChange_field_typ_perimetro_abdominal(row, status) {
}

function displayChange_field_typ_interpretacion(row, status) {
}

function displayChange_field_typ_lateralidad_dominante(row, status) {
}

function displayChange_field_cabeza_cuero_cabelludo(row, status) {
}

function displayChange_field_cabeza_otro(row, status) {
}

function displayChange_field_ojos_escleras(row, status) {
}

function displayChange_field_ojos_estrabismo(row, status) {
}

function displayChange_field_ojos_hiperemia(row, status) {
}

function displayChange_field_ojos_pupilas(row, status) {
}

function displayChange_field_ojos_otro(row, status) {
}

function displayChange_field_oidos_exam_externo(row, status) {
}

function displayChange_field_oidos_timpanos(row, status) {
}

function displayChange_field_oidos_otro(row, status) {
}

function displayChange_field_nariz_tabique(row, status) {
}

function displayChange_field_nariz_rinorrea(row, status) {
}

function displayChange_field_nariz_sangrado(row, status) {
}

function displayChange_field_nariz_otro(row, status) {
}

function displayChange_field_boca_mucosa_oral(row, status) {
}

function displayChange_field_boca_dentadura(row, status) {
}

function displayChange_field_boca_otro(row, status) {
}

function displayChange_field_cuello_movilidad(row, status) {
}

function displayChange_field_cuello_masas(row, status) {
}

function displayChange_field_cuello_adenopatias(row, status) {
}

function displayChange_field_cuello_ing_yugular(row, status) {
}

function displayChange_field_cuello_otro(row, status) {
}

function displayChange_field_torax_expansion(row, status) {
}

function displayChange_field_torax_ganglios(row, status) {
}

function displayChange_field_torax_mamas(row, status) {
}

function displayChange_field_torax_otro(row, status) {
}

function displayChange_field_cardio_ruidos(row, status) {
}

function displayChange_field_cardio_auscultacion(row, status) {
}

function displayChange_field_cardio_otros(row, status) {
}

function displayChange_field_abdomen_inspeccion(row, status) {
}

function displayChange_field_abdomen_palpacion(row, status) {
}

function displayChange_field_abdomen_auscultacion(row, status) {
}

function displayChange_field_abdomen_otros(row, status) {
}

function displayChange_field_genitales_externos(row, status) {
}

function displayChange_field_genitales_tacto(row, status) {
}

function displayChange_field_genitales_otro(row, status) {
}

function displayChange_field_osteomus_articulaciones(row, status) {
}

function displayChange_field_osteomus_otro(row, status) {
}

function displayChange_field_piel_faneras(row, status) {
}

function displayChange_field_piel_otro(row, status) {
}

function displayChange_field_neuro_fuerza(row, status) {
}

function displayChange_field_neuro_sensibilidad(row, status) {
}

function displayChange_field_neuro_otro(row, status) {
}

function displayChange_field_extrem_inspeccion(row, status) {
}

function displayChange_field_extrem_deformidad(row, status) {
}

function displayChange_field_extrem_edemas(row, status) {
}

function displayChange_field_extrem_otros(row, status) {
}

function displayChange_field_otros_hallazgos(row, status) {
}

function displayChange_field_consulta(row, status) {
}

function displayChange_field_control(row, status) {
}

function displayChange_field_alturas_romberg(row, status) {
}

function displayChange_field_alturas_dedonariz(row, status) {
}

function displayChange_field_alturas_marchaciegas(row, status) {
}

function displayChange_field_alturas_escalones(row, status) {
}

function displayChange_field_alturas_observaciones(row, status) {
}

function displayChange_field_postura_simetria_homb(row, status) {
}

function displayChange_field_postura_simetria_cadera(row, status) {
}

function displayChange_field_postura_abdomen(row, status) {
}

function displayChange_field_postura_cabeza(row, status) {
}

function displayChange_field_postura_hombros(row, status) {
}

function displayChange_field_postura_miembrosinf(row, status) {
}

function displayChange_field_postura_miembrossup(row, status) {
}

function displayChange_field_postura_pelvis(row, status) {
}

function displayChange_field_postura_tronco(row, status) {
}

function displayChange_field_postura_otros(row, status) {
}

function displayChange_field_arcos_codo_ext_180(row, status) {
}

function displayChange_field_arcos_codo_flex_145(row, status) {
}

function displayChange_field_arcos_codo_prona_90(row, status) {
}

function displayChange_field_arcos_codo_supina_90(row, status) {
}

function displayChange_field_arcos_cuello_cervical_ext30(row, status) {
}

function displayChange_field_arcos_cuello_cervical_inc30(row, status) {
}

function displayChange_field_arcos_cuello_cervical_rot30(row, status) {
}

function displayChange_field_arcos_dedos_mano_abduc_20(row, status) {
}

function displayChange_field_arcos_dedos_mano_ext40(row, status) {
}

function displayChange_field_arcos_dedos_mano_flex90(row, status) {
}

function displayChange_field_arcos_hombro_abdu_180(row, status) {
}

function displayChange_field_arcos_hombro_abdu_3045(row, status) {
}

function displayChange_field_arcos_hombro_circundiccion360(row, status) {
}

function displayChange_field_arcos_hombro_ext30(row, status) {
}

function displayChange_field_arcos_hombro_flex180(row, status) {
}

function displayChange_field_arcos_hombro_rota_ext90(row, status) {
}

function displayChange_field_arcos_hombro_rota_int90(row, status) {
}

function displayChange_field_arcos_muneca_desv_ext45(row, status) {
}

function displayChange_field_arcos_muneca_desv_int15(row, status) {
}

function displayChange_field_arcos_muneca_flex_dors_80(row, status) {
}

function displayChange_field_arcos_muneca_flex_pal_85(row, status) {
}

function displayChange_field_miemsup_finkel_d(row, status) {
}

function displayChange_field_miemsup_finkel_i(row, status) {
}

function displayChange_field_miemsup_tinel_d(row, status) {
}

function displayChange_field_miemsup__tinel_i(row, status) {
}

function displayChange_field_miemsup_phalen_d(row, status) {
}

function displayChange_field_miemsup_phalen_i(row, status) {
}

function displayChange_field_miemsup_pinz_der(row, status) {
}

function displayChange_field_miemsup_pinz_izq(row, status) {
}

function displayChange_field_miemsup_epicon_d(row, status) {
}

function displayChange_field_miemsup_epicon_i(row, status) {
}

function displayChange_field_miemsup_otro(row, status) {
}

function displayChange_field_mieminf_lassegue_d(row, status) {
}

function displayChange_field_miemsup_lassegue_i(row, status) {
}

function displayChange_field_miemsup_pulsos_per(row, status) {
}

function displayChange_field_miemsup_otros(row, status) {
}

function displayChange_field_columna_cifosis_dorsal(row, status) {
}

function displayChange_field_columna_espalda_plana(row, status) {
}

function displayChange_field_columna_lordosis_cervical(row, status) {
}

function displayChange_field_columna_lordosis_lumbar(row, status) {
}

function displayChange_field_columna_rectificacion(row, status) {
}

function displayChange_field_columna_rotoescoliosis(row, status) {
}

function displayChange_field_columna_prueba_schrober(row, status) {
}

function displayChange_field_columna_alineacion(row, status) {
}

function displayChange_field_columna_testwells(row, status) {
}

function displayChange_field_columna_flex_lateral(row, status) {
}

function displayChange_field_columna_rotacion(row, status) {
}

function displayChange_field_columna_dolor(row, status) {
}

function displayChange_field_columna_masas(row, status) {
}

function displayChange_field_columna_otros(row, status) {
}

function scRecreateSelect2() {
}
function scResetPagesDisplay() {
	$(".sc-form-page").show();
}

function scHidePage(pageNo) {
	$("#id_gs_form_examen_fisico_form" + pageNo).hide();
}

function scCheckNoPageSelected() {
	if (!$(".sc-form-page").filter(".scTabActive").filter(":visible").length) {
		var inactiveTabs = $(".sc-form-page").filter(".scTabInactive").filter(":visible");
		if (inactiveTabs.length) {
			var tabNo = $(inactiveTabs[0]).attr("id").substr(29);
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
                         $(t).html("<a href=\"javascript:nm_mostra_doc('0', '"+rs2+"', 'gs_form_examen_fisico')\">"+$('#id_read_on_'+field+iSeqRow).text()+"</a>");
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

