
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
  scEventControl_data["rx_en_uso" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["rx_uso_od_esf" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["rx_uso_od_cil" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["rx_uso_od_eje" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["av_20_1" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["rx_uso_od_av" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["rx_uso_od_add" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["av_20_2" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["rx_uso_od_av1" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["rx_uso_od_tipo_lente" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["rx_uso_oi_esf" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["rx_uso_oi_cil" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["rx_uso_oi_eje" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["av_20_3" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["rx_uso_oi_av" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["rx_uso_oi_add" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["av_20_4" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["rx_uso_oi_av1" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["rx_uso_oi_tipo_lente" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["rx_uso_observaciones" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["av_sin_rx" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["av_20_5" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["av_sinrx_od_vl" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["av_20_6" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["av_sinrx_od_vp" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["av_20_7" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["av_sinrx_od_ph" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["av_sinrx_od_examen_externo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["av_20_8" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["av_sinrx_oi_vl" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["av_20_9" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["av_sinrx_oi_vp" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["av_20_10" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["av_sinrx_oi_ph" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["av_sinrx_oi_examen_externo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["av_sinrx_observaciones" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["motilidad_ocular" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["moti_ocular_ct_vl" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["moti_ocular_ct_vp" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["moti_ocular_ppc_or" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["moti_ocular_ppc_fr" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["moti_ocular_ppc_luz" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["ducciones_od" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["ducciones_oi" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["versiones" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["queratometria" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["oftalmoscopia" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["queratometria_od" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["queratometria_oi" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["oftalmoscopia_od" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["oftalmoscopia_oi" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["refraccion" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["refraccion_od_esf" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["refraccion_od_cil" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["refraccion_od_eje" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["av_20_11" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["refraccion_od_av" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["refraccion_od_estatica" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["refraccion_oi_esf" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["refraccion_oi_cil" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["refraccion_oi_eje" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["av_20_12" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["refraccion_oi_av" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["refraccion_oi_estatica" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["test_color" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["test_color_observaciones" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["esteropsis" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["esteropsis_observaciones" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["ojo_dominante" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["rx_final_lo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["rx_final_od_esf" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["rx_final_od_cil" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["rx_final_od_eje" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["av_20_13" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["rx_final_od_av" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["rx_final_od_add" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["av_20_14" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["rx_final_od_av1" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["dp_od_1" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["av_20_15" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["dp_od" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["rx_final_oi_esf" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["rx_final_oi_cil" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["rx_final_oi_eje" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["av_20_16" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["rx_final_oi_av" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["rx_final_oi_add" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["av_20_17" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["rx_final_oi_av1" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["dp_oi_1" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["av_20_18" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["dp_oi" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["rx_final_lc" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["rx_lc_od_esf" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["rx_lc_od_cil" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["rx_lc_od_eje" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["rx_lc_od_tipolente" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["rx_lc_oi_esf" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["rx_lc_oi_cil" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["rx_lc_oi_eje" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["rx_lc_oi_tipolente" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["diagnosticos_label" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cod_cie10" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["enf_cie10" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["tipo_diagnostico" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["comentarios" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["bot_terapps" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["detalle_diagnostico" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["observaciones" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["recomendaciones" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["fecha_control" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["rx_en_uso" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["rx_en_uso" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["rx_uso_od_esf" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["rx_uso_od_esf" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["rx_uso_od_cil" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["rx_uso_od_cil" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["rx_uso_od_eje" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["rx_uso_od_eje" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["av_20_1" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["av_20_1" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["rx_uso_od_av" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["rx_uso_od_av" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["rx_uso_od_add" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["rx_uso_od_add" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["av_20_2" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["av_20_2" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["rx_uso_od_av1" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["rx_uso_od_av1" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["rx_uso_od_tipo_lente" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["rx_uso_od_tipo_lente" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["rx_uso_oi_esf" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["rx_uso_oi_esf" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["rx_uso_oi_cil" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["rx_uso_oi_cil" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["rx_uso_oi_eje" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["rx_uso_oi_eje" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["av_20_3" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["av_20_3" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["rx_uso_oi_av" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["rx_uso_oi_av" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["rx_uso_oi_add" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["rx_uso_oi_add" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["av_20_4" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["av_20_4" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["rx_uso_oi_av1" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["rx_uso_oi_av1" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["rx_uso_oi_tipo_lente" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["rx_uso_oi_tipo_lente" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["rx_uso_observaciones" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["rx_uso_observaciones" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["av_sin_rx" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["av_sin_rx" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["av_20_5" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["av_20_5" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["av_sinrx_od_vl" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["av_sinrx_od_vl" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["av_20_6" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["av_20_6" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["av_sinrx_od_vp" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["av_sinrx_od_vp" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["av_20_7" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["av_20_7" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["av_sinrx_od_ph" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["av_sinrx_od_ph" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["av_sinrx_od_examen_externo" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["av_sinrx_od_examen_externo" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["av_20_8" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["av_20_8" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["av_sinrx_oi_vl" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["av_sinrx_oi_vl" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["av_20_9" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["av_20_9" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["av_sinrx_oi_vp" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["av_sinrx_oi_vp" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["av_20_10" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["av_20_10" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["av_sinrx_oi_ph" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["av_sinrx_oi_ph" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["av_sinrx_oi_examen_externo" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["av_sinrx_oi_examen_externo" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["av_sinrx_observaciones" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["av_sinrx_observaciones" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["motilidad_ocular" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["motilidad_ocular" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["moti_ocular_ct_vl" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["moti_ocular_ct_vl" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["moti_ocular_ct_vp" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["moti_ocular_ct_vp" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["moti_ocular_ppc_or" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["moti_ocular_ppc_or" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["moti_ocular_ppc_fr" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["moti_ocular_ppc_fr" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["moti_ocular_ppc_luz" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["moti_ocular_ppc_luz" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["ducciones_od" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["ducciones_od" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["ducciones_oi" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["ducciones_oi" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["versiones" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["versiones" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["queratometria" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["queratometria" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["oftalmoscopia" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["oftalmoscopia" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["queratometria_od" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["queratometria_od" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["queratometria_oi" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["queratometria_oi" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["oftalmoscopia_od" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["oftalmoscopia_od" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["oftalmoscopia_oi" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["oftalmoscopia_oi" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["refraccion" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["refraccion" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["refraccion_od_esf" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["refraccion_od_esf" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["refraccion_od_cil" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["refraccion_od_cil" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["refraccion_od_eje" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["refraccion_od_eje" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["av_20_11" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["av_20_11" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["refraccion_od_av" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["refraccion_od_av" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["refraccion_od_estatica" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["refraccion_od_estatica" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["refraccion_oi_esf" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["refraccion_oi_esf" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["refraccion_oi_cil" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["refraccion_oi_cil" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["refraccion_oi_eje" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["refraccion_oi_eje" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["av_20_12" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["av_20_12" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["refraccion_oi_av" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["refraccion_oi_av" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["refraccion_oi_estatica" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["refraccion_oi_estatica" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["test_color" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["test_color" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["test_color_observaciones" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["test_color_observaciones" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["esteropsis" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["esteropsis" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["esteropsis_observaciones" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["esteropsis_observaciones" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["ojo_dominante" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["ojo_dominante" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["rx_final_lo" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["rx_final_lo" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["rx_final_od_esf" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["rx_final_od_esf" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["rx_final_od_cil" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["rx_final_od_cil" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["rx_final_od_eje" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["rx_final_od_eje" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["av_20_13" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["av_20_13" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["rx_final_od_av" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["rx_final_od_av" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["rx_final_od_add" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["rx_final_od_add" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["av_20_14" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["av_20_14" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["rx_final_od_av1" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["rx_final_od_av1" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["dp_od_1" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["dp_od_1" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["av_20_15" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["av_20_15" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["dp_od" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["dp_od" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["rx_final_oi_esf" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["rx_final_oi_esf" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["rx_final_oi_cil" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["rx_final_oi_cil" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["rx_final_oi_eje" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["rx_final_oi_eje" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["av_20_16" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["av_20_16" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["rx_final_oi_av" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["rx_final_oi_av" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["rx_final_oi_add" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["rx_final_oi_add" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["av_20_17" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["av_20_17" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["rx_final_oi_av1" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["rx_final_oi_av1" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["dp_oi_1" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["dp_oi_1" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["av_20_18" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["av_20_18" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["dp_oi" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["dp_oi" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["rx_final_lc" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["rx_final_lc" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["rx_lc_od_esf" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["rx_lc_od_esf" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["rx_lc_od_cil" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["rx_lc_od_cil" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["rx_lc_od_eje" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["rx_lc_od_eje" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["rx_lc_od_tipolente" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["rx_lc_od_tipolente" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["rx_lc_oi_esf" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["rx_lc_oi_esf" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["rx_lc_oi_cil" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["rx_lc_oi_cil" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["rx_lc_oi_eje" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["rx_lc_oi_eje" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["rx_lc_oi_tipolente" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["rx_lc_oi_tipolente" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["diagnosticos_label" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["diagnosticos_label" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cod_cie10" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cod_cie10" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["enf_cie10" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["enf_cie10" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["tipo_diagnostico" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tipo_diagnostico" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["comentarios" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["comentarios" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["bot_terapps" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["bot_terapps" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["detalle_diagnostico" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["detalle_diagnostico" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["observaciones" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["observaciones" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["recomendaciones" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["recomendaciones" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["fecha_control" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["fecha_control" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["enf_cie10" + iSeqRow]["autocomp"]) {
    return true;
  }
  return false;
} // scEventControl_active

function scEventControl_onFocus(oField, iSeq) {
  var fieldId, fieldName;
  fieldId = $(oField).attr("id");
  fieldName = fieldId.substr(12);
  scEventControl_data[fieldName]["blur"] = true;
  if ("rx_uso_od_tipo_lente" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("rx_uso_oi_tipo_lente" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("tipo_diagnostico" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("cod_cie10" + iSeq == fieldName) {
    scEventControl_data[fieldName]["change"]   = true;
    scEventControl_data[fieldName]["original"] = $(oField).val();
    scEventControl_data[fieldName]["calculated"] = $(oField).val();
    return;
  }
  if ("enf_cie10" + iSeq == fieldName) {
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
  $('#id_sc_field_id_consulta_oft' + iSeqRow).bind('change', function() { sc_gs_form_consulta_optometria_id_consulta_oft_onchange(this, iSeqRow) });
  $('#id_sc_field_consulta' + iSeqRow).bind('change', function() { sc_gs_form_consulta_optometria_consulta_onchange(this, iSeqRow) });
  $('#id_sc_field_control' + iSeqRow).bind('change', function() { sc_gs_form_consulta_optometria_control_onchange(this, iSeqRow) });
  $('#id_sc_field_rx_uso_od_esf' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_optometria_rx_uso_od_esf_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_gs_form_consulta_optometria_rx_uso_od_esf_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_gs_form_consulta_optometria_rx_uso_od_esf_onfocus(this, iSeqRow) });
  $('#id_sc_field_rx_uso_od_cil' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_optometria_rx_uso_od_cil_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_gs_form_consulta_optometria_rx_uso_od_cil_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_gs_form_consulta_optometria_rx_uso_od_cil_onfocus(this, iSeqRow) });
  $('#id_sc_field_rx_uso_od_eje' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_optometria_rx_uso_od_eje_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_gs_form_consulta_optometria_rx_uso_od_eje_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_gs_form_consulta_optometria_rx_uso_od_eje_onfocus(this, iSeqRow) });
  $('#id_sc_field_rx_uso_od_av' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_optometria_rx_uso_od_av_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_gs_form_consulta_optometria_rx_uso_od_av_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_gs_form_consulta_optometria_rx_uso_od_av_onfocus(this, iSeqRow) });
  $('#id_sc_field_rx_uso_od_add' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_optometria_rx_uso_od_add_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_gs_form_consulta_optometria_rx_uso_od_add_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_gs_form_consulta_optometria_rx_uso_od_add_onfocus(this, iSeqRow) });
  $('#id_sc_field_rx_uso_od_av1' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_optometria_rx_uso_od_av1_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_gs_form_consulta_optometria_rx_uso_od_av1_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_gs_form_consulta_optometria_rx_uso_od_av1_onfocus(this, iSeqRow) });
  $('#id_sc_field_rx_uso_oi_esf' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_optometria_rx_uso_oi_esf_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_gs_form_consulta_optometria_rx_uso_oi_esf_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_gs_form_consulta_optometria_rx_uso_oi_esf_onfocus(this, iSeqRow) });
  $('#id_sc_field_rx_uso_oi_cil' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_optometria_rx_uso_oi_cil_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_gs_form_consulta_optometria_rx_uso_oi_cil_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_gs_form_consulta_optometria_rx_uso_oi_cil_onfocus(this, iSeqRow) });
  $('#id_sc_field_rx_uso_oi_eje' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_optometria_rx_uso_oi_eje_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_gs_form_consulta_optometria_rx_uso_oi_eje_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_gs_form_consulta_optometria_rx_uso_oi_eje_onfocus(this, iSeqRow) });
  $('#id_sc_field_rx_uso_oi_av' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_optometria_rx_uso_oi_av_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_gs_form_consulta_optometria_rx_uso_oi_av_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_gs_form_consulta_optometria_rx_uso_oi_av_onfocus(this, iSeqRow) });
  $('#id_sc_field_rx_uso_oi_add' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_optometria_rx_uso_oi_add_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_gs_form_consulta_optometria_rx_uso_oi_add_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_gs_form_consulta_optometria_rx_uso_oi_add_onfocus(this, iSeqRow) });
  $('#id_sc_field_rx_uso_oi_av1' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_optometria_rx_uso_oi_av1_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_gs_form_consulta_optometria_rx_uso_oi_av1_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_gs_form_consulta_optometria_rx_uso_oi_av1_onfocus(this, iSeqRow) });
  $('#id_sc_field_rx_uso_od_tipo_lente' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_optometria_rx_uso_od_tipo_lente_onblur(this, iSeqRow) })
                                                  .bind('change', function() { sc_gs_form_consulta_optometria_rx_uso_od_tipo_lente_onchange(this, iSeqRow) })
                                                  .bind('focus', function() { sc_gs_form_consulta_optometria_rx_uso_od_tipo_lente_onfocus(this, iSeqRow) });
  $('#id_sc_field_rx_uso_oi_tipo_lente' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_optometria_rx_uso_oi_tipo_lente_onblur(this, iSeqRow) })
                                                  .bind('change', function() { sc_gs_form_consulta_optometria_rx_uso_oi_tipo_lente_onchange(this, iSeqRow) })
                                                  .bind('focus', function() { sc_gs_form_consulta_optometria_rx_uso_oi_tipo_lente_onfocus(this, iSeqRow) });
  $('#id_sc_field_rx_uso_observaciones' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_optometria_rx_uso_observaciones_onblur(this, iSeqRow) })
                                                  .bind('change', function() { sc_gs_form_consulta_optometria_rx_uso_observaciones_onchange(this, iSeqRow) })
                                                  .bind('focus', function() { sc_gs_form_consulta_optometria_rx_uso_observaciones_onfocus(this, iSeqRow) });
  $('#id_sc_field_av_sinrx_od_vl' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_optometria_av_sinrx_od_vl_onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_gs_form_consulta_optometria_av_sinrx_od_vl_onchange(this, iSeqRow) })
                                            .bind('focus', function() { sc_gs_form_consulta_optometria_av_sinrx_od_vl_onfocus(this, iSeqRow) });
  $('#id_sc_field_av_sinrx_od_vp' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_optometria_av_sinrx_od_vp_onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_gs_form_consulta_optometria_av_sinrx_od_vp_onchange(this, iSeqRow) })
                                            .bind('focus', function() { sc_gs_form_consulta_optometria_av_sinrx_od_vp_onfocus(this, iSeqRow) });
  $('#id_sc_field_av_sinrx_od_ph' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_optometria_av_sinrx_od_ph_onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_gs_form_consulta_optometria_av_sinrx_od_ph_onchange(this, iSeqRow) })
                                            .bind('focus', function() { sc_gs_form_consulta_optometria_av_sinrx_od_ph_onfocus(this, iSeqRow) });
  $('#id_sc_field_av_sinrx_od_examen_externo' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_optometria_av_sinrx_od_examen_externo_onblur(this, iSeqRow) })
                                                        .bind('change', function() { sc_gs_form_consulta_optometria_av_sinrx_od_examen_externo_onchange(this, iSeqRow) })
                                                        .bind('focus', function() { sc_gs_form_consulta_optometria_av_sinrx_od_examen_externo_onfocus(this, iSeqRow) });
  $('#id_sc_field_av_sinrx_oi_vl' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_optometria_av_sinrx_oi_vl_onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_gs_form_consulta_optometria_av_sinrx_oi_vl_onchange(this, iSeqRow) })
                                            .bind('focus', function() { sc_gs_form_consulta_optometria_av_sinrx_oi_vl_onfocus(this, iSeqRow) });
  $('#id_sc_field_av_sinrx_oi_vp' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_optometria_av_sinrx_oi_vp_onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_gs_form_consulta_optometria_av_sinrx_oi_vp_onchange(this, iSeqRow) })
                                            .bind('focus', function() { sc_gs_form_consulta_optometria_av_sinrx_oi_vp_onfocus(this, iSeqRow) });
  $('#id_sc_field_av_sinrx_oi_ph' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_optometria_av_sinrx_oi_ph_onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_gs_form_consulta_optometria_av_sinrx_oi_ph_onchange(this, iSeqRow) })
                                            .bind('focus', function() { sc_gs_form_consulta_optometria_av_sinrx_oi_ph_onfocus(this, iSeqRow) });
  $('#id_sc_field_av_sinrx_oi_examen_externo' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_optometria_av_sinrx_oi_examen_externo_onblur(this, iSeqRow) })
                                                        .bind('change', function() { sc_gs_form_consulta_optometria_av_sinrx_oi_examen_externo_onchange(this, iSeqRow) })
                                                        .bind('focus', function() { sc_gs_form_consulta_optometria_av_sinrx_oi_examen_externo_onfocus(this, iSeqRow) });
  $('#id_sc_field_av_sinrx_observaciones' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_optometria_av_sinrx_observaciones_onblur(this, iSeqRow) })
                                                    .bind('change', function() { sc_gs_form_consulta_optometria_av_sinrx_observaciones_onchange(this, iSeqRow) })
                                                    .bind('focus', function() { sc_gs_form_consulta_optometria_av_sinrx_observaciones_onfocus(this, iSeqRow) });
  $('#id_sc_field_moti_ocular_ct_vl' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_optometria_moti_ocular_ct_vl_onblur(this, iSeqRow) })
                                               .bind('change', function() { sc_gs_form_consulta_optometria_moti_ocular_ct_vl_onchange(this, iSeqRow) })
                                               .bind('focus', function() { sc_gs_form_consulta_optometria_moti_ocular_ct_vl_onfocus(this, iSeqRow) });
  $('#id_sc_field_moti_ocular_ct_vp' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_optometria_moti_ocular_ct_vp_onblur(this, iSeqRow) })
                                               .bind('change', function() { sc_gs_form_consulta_optometria_moti_ocular_ct_vp_onchange(this, iSeqRow) })
                                               .bind('focus', function() { sc_gs_form_consulta_optometria_moti_ocular_ct_vp_onfocus(this, iSeqRow) });
  $('#id_sc_field_moti_ocular_ppc_or' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_optometria_moti_ocular_ppc_or_onblur(this, iSeqRow) })
                                                .bind('change', function() { sc_gs_form_consulta_optometria_moti_ocular_ppc_or_onchange(this, iSeqRow) })
                                                .bind('focus', function() { sc_gs_form_consulta_optometria_moti_ocular_ppc_or_onfocus(this, iSeqRow) });
  $('#id_sc_field_moti_ocular_ppc_fr' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_optometria_moti_ocular_ppc_fr_onblur(this, iSeqRow) })
                                                .bind('change', function() { sc_gs_form_consulta_optometria_moti_ocular_ppc_fr_onchange(this, iSeqRow) })
                                                .bind('focus', function() { sc_gs_form_consulta_optometria_moti_ocular_ppc_fr_onfocus(this, iSeqRow) });
  $('#id_sc_field_moti_ocular_ppc_luz' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_optometria_moti_ocular_ppc_luz_onblur(this, iSeqRow) })
                                                 .bind('change', function() { sc_gs_form_consulta_optometria_moti_ocular_ppc_luz_onchange(this, iSeqRow) })
                                                 .bind('focus', function() { sc_gs_form_consulta_optometria_moti_ocular_ppc_luz_onfocus(this, iSeqRow) });
  $('#id_sc_field_ducciones_od' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_optometria_ducciones_od_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_gs_form_consulta_optometria_ducciones_od_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_gs_form_consulta_optometria_ducciones_od_onfocus(this, iSeqRow) });
  $('#id_sc_field_ducciones_oi' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_optometria_ducciones_oi_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_gs_form_consulta_optometria_ducciones_oi_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_gs_form_consulta_optometria_ducciones_oi_onfocus(this, iSeqRow) });
  $('#id_sc_field_versiones' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_optometria_versiones_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_gs_form_consulta_optometria_versiones_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_gs_form_consulta_optometria_versiones_onfocus(this, iSeqRow) });
  $('#id_sc_field_queratometria_od' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_optometria_queratometria_od_onblur(this, iSeqRow) })
                                              .bind('change', function() { sc_gs_form_consulta_optometria_queratometria_od_onchange(this, iSeqRow) })
                                              .bind('focus', function() { sc_gs_form_consulta_optometria_queratometria_od_onfocus(this, iSeqRow) });
  $('#id_sc_field_queratometria_oi' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_optometria_queratometria_oi_onblur(this, iSeqRow) })
                                              .bind('change', function() { sc_gs_form_consulta_optometria_queratometria_oi_onchange(this, iSeqRow) })
                                              .bind('focus', function() { sc_gs_form_consulta_optometria_queratometria_oi_onfocus(this, iSeqRow) });
  $('#id_sc_field_oftalmoscopia_od' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_optometria_oftalmoscopia_od_onblur(this, iSeqRow) })
                                              .bind('change', function() { sc_gs_form_consulta_optometria_oftalmoscopia_od_onchange(this, iSeqRow) })
                                              .bind('focus', function() { sc_gs_form_consulta_optometria_oftalmoscopia_od_onfocus(this, iSeqRow) });
  $('#id_sc_field_oftalmoscopia_oi' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_optometria_oftalmoscopia_oi_onblur(this, iSeqRow) })
                                              .bind('change', function() { sc_gs_form_consulta_optometria_oftalmoscopia_oi_onchange(this, iSeqRow) })
                                              .bind('focus', function() { sc_gs_form_consulta_optometria_oftalmoscopia_oi_onfocus(this, iSeqRow) });
  $('#id_sc_field_refraccion_od_esf' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_optometria_refraccion_od_esf_onblur(this, iSeqRow) })
                                               .bind('change', function() { sc_gs_form_consulta_optometria_refraccion_od_esf_onchange(this, iSeqRow) })
                                               .bind('focus', function() { sc_gs_form_consulta_optometria_refraccion_od_esf_onfocus(this, iSeqRow) });
  $('#id_sc_field_refraccion_od_cil' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_optometria_refraccion_od_cil_onblur(this, iSeqRow) })
                                               .bind('change', function() { sc_gs_form_consulta_optometria_refraccion_od_cil_onchange(this, iSeqRow) })
                                               .bind('focus', function() { sc_gs_form_consulta_optometria_refraccion_od_cil_onfocus(this, iSeqRow) });
  $('#id_sc_field_refraccion_od_eje' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_optometria_refraccion_od_eje_onblur(this, iSeqRow) })
                                               .bind('change', function() { sc_gs_form_consulta_optometria_refraccion_od_eje_onchange(this, iSeqRow) })
                                               .bind('focus', function() { sc_gs_form_consulta_optometria_refraccion_od_eje_onfocus(this, iSeqRow) });
  $('#id_sc_field_refraccion_od_av' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_optometria_refraccion_od_av_onblur(this, iSeqRow) })
                                              .bind('change', function() { sc_gs_form_consulta_optometria_refraccion_od_av_onchange(this, iSeqRow) })
                                              .bind('focus', function() { sc_gs_form_consulta_optometria_refraccion_od_av_onfocus(this, iSeqRow) });
  $('#id_sc_field_refraccion_od_estatica' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_optometria_refraccion_od_estatica_onblur(this, iSeqRow) })
                                                    .bind('change', function() { sc_gs_form_consulta_optometria_refraccion_od_estatica_onchange(this, iSeqRow) })
                                                    .bind('focus', function() { sc_gs_form_consulta_optometria_refraccion_od_estatica_onfocus(this, iSeqRow) });
  $('#id_sc_field_refraccion_oi_esf' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_optometria_refraccion_oi_esf_onblur(this, iSeqRow) })
                                               .bind('change', function() { sc_gs_form_consulta_optometria_refraccion_oi_esf_onchange(this, iSeqRow) })
                                               .bind('focus', function() { sc_gs_form_consulta_optometria_refraccion_oi_esf_onfocus(this, iSeqRow) });
  $('#id_sc_field_refraccion_oi_cil' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_optometria_refraccion_oi_cil_onblur(this, iSeqRow) })
                                               .bind('change', function() { sc_gs_form_consulta_optometria_refraccion_oi_cil_onchange(this, iSeqRow) })
                                               .bind('focus', function() { sc_gs_form_consulta_optometria_refraccion_oi_cil_onfocus(this, iSeqRow) });
  $('#id_sc_field_refraccion_oi_eje' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_optometria_refraccion_oi_eje_onblur(this, iSeqRow) })
                                               .bind('change', function() { sc_gs_form_consulta_optometria_refraccion_oi_eje_onchange(this, iSeqRow) })
                                               .bind('focus', function() { sc_gs_form_consulta_optometria_refraccion_oi_eje_onfocus(this, iSeqRow) });
  $('#id_sc_field_refraccion_oi_av' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_optometria_refraccion_oi_av_onblur(this, iSeqRow) })
                                              .bind('change', function() { sc_gs_form_consulta_optometria_refraccion_oi_av_onchange(this, iSeqRow) })
                                              .bind('focus', function() { sc_gs_form_consulta_optometria_refraccion_oi_av_onfocus(this, iSeqRow) });
  $('#id_sc_field_refraccion_oi_estatica' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_optometria_refraccion_oi_estatica_onblur(this, iSeqRow) })
                                                    .bind('change', function() { sc_gs_form_consulta_optometria_refraccion_oi_estatica_onchange(this, iSeqRow) })
                                                    .bind('focus', function() { sc_gs_form_consulta_optometria_refraccion_oi_estatica_onfocus(this, iSeqRow) });
  $('#id_sc_field_test_color' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_optometria_test_color_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_gs_form_consulta_optometria_test_color_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_gs_form_consulta_optometria_test_color_onfocus(this, iSeqRow) });
  $('#id_sc_field_test_color_observaciones' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_optometria_test_color_observaciones_onblur(this, iSeqRow) })
                                                      .bind('change', function() { sc_gs_form_consulta_optometria_test_color_observaciones_onchange(this, iSeqRow) })
                                                      .bind('focus', function() { sc_gs_form_consulta_optometria_test_color_observaciones_onfocus(this, iSeqRow) });
  $('#id_sc_field_esteropsis_observaciones' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_optometria_esteropsis_observaciones_onblur(this, iSeqRow) })
                                                      .bind('change', function() { sc_gs_form_consulta_optometria_esteropsis_observaciones_onchange(this, iSeqRow) })
                                                      .bind('focus', function() { sc_gs_form_consulta_optometria_esteropsis_observaciones_onfocus(this, iSeqRow) });
  $('#id_sc_field_esteropsis' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_optometria_esteropsis_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_gs_form_consulta_optometria_esteropsis_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_gs_form_consulta_optometria_esteropsis_onfocus(this, iSeqRow) });
  $('#id_sc_field_ojo_dominante' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_optometria_ojo_dominante_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_gs_form_consulta_optometria_ojo_dominante_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_gs_form_consulta_optometria_ojo_dominante_onfocus(this, iSeqRow) });
  $('#id_sc_field_rx_final_od_esf' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_optometria_rx_final_od_esf_onblur(this, iSeqRow) })
                                             .bind('change', function() { sc_gs_form_consulta_optometria_rx_final_od_esf_onchange(this, iSeqRow) })
                                             .bind('focus', function() { sc_gs_form_consulta_optometria_rx_final_od_esf_onfocus(this, iSeqRow) });
  $('#id_sc_field_rx_final_od_cil' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_optometria_rx_final_od_cil_onblur(this, iSeqRow) })
                                             .bind('change', function() { sc_gs_form_consulta_optometria_rx_final_od_cil_onchange(this, iSeqRow) })
                                             .bind('focus', function() { sc_gs_form_consulta_optometria_rx_final_od_cil_onfocus(this, iSeqRow) });
  $('#id_sc_field_rx_final_od_av' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_optometria_rx_final_od_av_onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_gs_form_consulta_optometria_rx_final_od_av_onchange(this, iSeqRow) })
                                            .bind('focus', function() { sc_gs_form_consulta_optometria_rx_final_od_av_onfocus(this, iSeqRow) });
  $('#id_sc_field_rx_final_od_add' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_optometria_rx_final_od_add_onblur(this, iSeqRow) })
                                             .bind('change', function() { sc_gs_form_consulta_optometria_rx_final_od_add_onchange(this, iSeqRow) })
                                             .bind('focus', function() { sc_gs_form_consulta_optometria_rx_final_od_add_onfocus(this, iSeqRow) });
  $('#id_sc_field_rx_final_od_eje' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_optometria_rx_final_od_eje_onblur(this, iSeqRow) })
                                             .bind('change', function() { sc_gs_form_consulta_optometria_rx_final_od_eje_onchange(this, iSeqRow) })
                                             .bind('focus', function() { sc_gs_form_consulta_optometria_rx_final_od_eje_onfocus(this, iSeqRow) });
  $('#id_sc_field_rx_final_od_av1' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_optometria_rx_final_od_av1_onblur(this, iSeqRow) })
                                             .bind('change', function() { sc_gs_form_consulta_optometria_rx_final_od_av1_onchange(this, iSeqRow) })
                                             .bind('focus', function() { sc_gs_form_consulta_optometria_rx_final_od_av1_onfocus(this, iSeqRow) });
  $('#id_sc_field_rx_final_oi_esf' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_optometria_rx_final_oi_esf_onblur(this, iSeqRow) })
                                             .bind('change', function() { sc_gs_form_consulta_optometria_rx_final_oi_esf_onchange(this, iSeqRow) })
                                             .bind('focus', function() { sc_gs_form_consulta_optometria_rx_final_oi_esf_onfocus(this, iSeqRow) });
  $('#id_sc_field_rx_final_oi_cil' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_optometria_rx_final_oi_cil_onblur(this, iSeqRow) })
                                             .bind('change', function() { sc_gs_form_consulta_optometria_rx_final_oi_cil_onchange(this, iSeqRow) })
                                             .bind('focus', function() { sc_gs_form_consulta_optometria_rx_final_oi_cil_onfocus(this, iSeqRow) });
  $('#id_sc_field_rx_final_oi_av' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_optometria_rx_final_oi_av_onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_gs_form_consulta_optometria_rx_final_oi_av_onchange(this, iSeqRow) })
                                            .bind('focus', function() { sc_gs_form_consulta_optometria_rx_final_oi_av_onfocus(this, iSeqRow) });
  $('#id_sc_field_rx_final_oi_add' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_optometria_rx_final_oi_add_onblur(this, iSeqRow) })
                                             .bind('change', function() { sc_gs_form_consulta_optometria_rx_final_oi_add_onchange(this, iSeqRow) })
                                             .bind('focus', function() { sc_gs_form_consulta_optometria_rx_final_oi_add_onfocus(this, iSeqRow) });
  $('#id_sc_field_rx_final_oi_eje' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_optometria_rx_final_oi_eje_onblur(this, iSeqRow) })
                                             .bind('change', function() { sc_gs_form_consulta_optometria_rx_final_oi_eje_onchange(this, iSeqRow) })
                                             .bind('focus', function() { sc_gs_form_consulta_optometria_rx_final_oi_eje_onfocus(this, iSeqRow) });
  $('#id_sc_field_rx_final_oi_av1' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_optometria_rx_final_oi_av1_onblur(this, iSeqRow) })
                                             .bind('change', function() { sc_gs_form_consulta_optometria_rx_final_oi_av1_onchange(this, iSeqRow) })
                                             .bind('focus', function() { sc_gs_form_consulta_optometria_rx_final_oi_av1_onfocus(this, iSeqRow) });
  $('#id_sc_field_dp_od' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_optometria_dp_od_onblur(this, iSeqRow) })
                                   .bind('change', function() { sc_gs_form_consulta_optometria_dp_od_onchange(this, iSeqRow) })
                                   .bind('focus', function() { sc_gs_form_consulta_optometria_dp_od_onfocus(this, iSeqRow) });
  $('#id_sc_field_dp_oi' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_optometria_dp_oi_onblur(this, iSeqRow) })
                                   .bind('change', function() { sc_gs_form_consulta_optometria_dp_oi_onchange(this, iSeqRow) })
                                   .bind('focus', function() { sc_gs_form_consulta_optometria_dp_oi_onfocus(this, iSeqRow) });
  $('#id_sc_field_dp_od_1' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_optometria_dp_od_1_onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_gs_form_consulta_optometria_dp_od_1_onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_gs_form_consulta_optometria_dp_od_1_onfocus(this, iSeqRow) });
  $('#id_sc_field_dp_oi_1' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_optometria_dp_oi_1_onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_gs_form_consulta_optometria_dp_oi_1_onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_gs_form_consulta_optometria_dp_oi_1_onfocus(this, iSeqRow) });
  $('#id_sc_field_rx_lc_od_tipolente' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_optometria_rx_lc_od_tipolente_onblur(this, iSeqRow) })
                                                .bind('change', function() { sc_gs_form_consulta_optometria_rx_lc_od_tipolente_onchange(this, iSeqRow) })
                                                .bind('focus', function() { sc_gs_form_consulta_optometria_rx_lc_od_tipolente_onfocus(this, iSeqRow) });
  $('#id_sc_field_rx_lc_oi_tipolente' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_optometria_rx_lc_oi_tipolente_onblur(this, iSeqRow) })
                                                .bind('change', function() { sc_gs_form_consulta_optometria_rx_lc_oi_tipolente_onchange(this, iSeqRow) })
                                                .bind('focus', function() { sc_gs_form_consulta_optometria_rx_lc_oi_tipolente_onfocus(this, iSeqRow) });
  $('#id_sc_field_rx_lc_od_esf' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_optometria_rx_lc_od_esf_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_gs_form_consulta_optometria_rx_lc_od_esf_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_gs_form_consulta_optometria_rx_lc_od_esf_onfocus(this, iSeqRow) });
  $('#id_sc_field_rx_lc_od_cil' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_optometria_rx_lc_od_cil_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_gs_form_consulta_optometria_rx_lc_od_cil_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_gs_form_consulta_optometria_rx_lc_od_cil_onfocus(this, iSeqRow) });
  $('#id_sc_field_rx_lc_od_eje' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_optometria_rx_lc_od_eje_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_gs_form_consulta_optometria_rx_lc_od_eje_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_gs_form_consulta_optometria_rx_lc_od_eje_onfocus(this, iSeqRow) });
  $('#id_sc_field_rx_lc_oi_esf' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_optometria_rx_lc_oi_esf_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_gs_form_consulta_optometria_rx_lc_oi_esf_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_gs_form_consulta_optometria_rx_lc_oi_esf_onfocus(this, iSeqRow) });
  $('#id_sc_field_rx_lc_oi_cil' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_optometria_rx_lc_oi_cil_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_gs_form_consulta_optometria_rx_lc_oi_cil_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_gs_form_consulta_optometria_rx_lc_oi_cil_onfocus(this, iSeqRow) });
  $('#id_sc_field_rx_lc_oi_eje' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_optometria_rx_lc_oi_eje_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_gs_form_consulta_optometria_rx_lc_oi_eje_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_gs_form_consulta_optometria_rx_lc_oi_eje_onfocus(this, iSeqRow) });
  $('#id_sc_field_fecha_control' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_optometria_fecha_control_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_gs_form_consulta_optometria_fecha_control_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_gs_form_consulta_optometria_fecha_control_onfocus(this, iSeqRow) });
  $('#id_sc_field_observaciones' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_optometria_observaciones_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_gs_form_consulta_optometria_observaciones_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_gs_form_consulta_optometria_observaciones_onfocus(this, iSeqRow) });
  $('#id_sc_field_recomendaciones' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_optometria_recomendaciones_onblur(this, iSeqRow) })
                                             .bind('change', function() { sc_gs_form_consulta_optometria_recomendaciones_onchange(this, iSeqRow) })
                                             .bind('focus', function() { sc_gs_form_consulta_optometria_recomendaciones_onfocus(this, iSeqRow) });
  $('#id_sc_field_av_20_1' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_optometria_av_20_1_onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_gs_form_consulta_optometria_av_20_1_onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_gs_form_consulta_optometria_av_20_1_onfocus(this, iSeqRow) });
  $('#id_sc_field_av_20_10' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_optometria_av_20_10_onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_gs_form_consulta_optometria_av_20_10_onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_gs_form_consulta_optometria_av_20_10_onfocus(this, iSeqRow) });
  $('#id_sc_field_av_20_11' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_optometria_av_20_11_onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_gs_form_consulta_optometria_av_20_11_onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_gs_form_consulta_optometria_av_20_11_onfocus(this, iSeqRow) });
  $('#id_sc_field_av_20_12' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_optometria_av_20_12_onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_gs_form_consulta_optometria_av_20_12_onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_gs_form_consulta_optometria_av_20_12_onfocus(this, iSeqRow) });
  $('#id_sc_field_av_20_13' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_optometria_av_20_13_onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_gs_form_consulta_optometria_av_20_13_onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_gs_form_consulta_optometria_av_20_13_onfocus(this, iSeqRow) });
  $('#id_sc_field_av_20_14' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_optometria_av_20_14_onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_gs_form_consulta_optometria_av_20_14_onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_gs_form_consulta_optometria_av_20_14_onfocus(this, iSeqRow) });
  $('#id_sc_field_av_20_15' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_optometria_av_20_15_onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_gs_form_consulta_optometria_av_20_15_onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_gs_form_consulta_optometria_av_20_15_onfocus(this, iSeqRow) });
  $('#id_sc_field_av_20_16' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_optometria_av_20_16_onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_gs_form_consulta_optometria_av_20_16_onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_gs_form_consulta_optometria_av_20_16_onfocus(this, iSeqRow) });
  $('#id_sc_field_av_20_17' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_optometria_av_20_17_onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_gs_form_consulta_optometria_av_20_17_onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_gs_form_consulta_optometria_av_20_17_onfocus(this, iSeqRow) });
  $('#id_sc_field_av_20_18' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_optometria_av_20_18_onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_gs_form_consulta_optometria_av_20_18_onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_gs_form_consulta_optometria_av_20_18_onfocus(this, iSeqRow) });
  $('#id_sc_field_av_20_2' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_optometria_av_20_2_onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_gs_form_consulta_optometria_av_20_2_onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_gs_form_consulta_optometria_av_20_2_onfocus(this, iSeqRow) });
  $('#id_sc_field_av_20_3' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_optometria_av_20_3_onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_gs_form_consulta_optometria_av_20_3_onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_gs_form_consulta_optometria_av_20_3_onfocus(this, iSeqRow) });
  $('#id_sc_field_av_20_4' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_optometria_av_20_4_onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_gs_form_consulta_optometria_av_20_4_onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_gs_form_consulta_optometria_av_20_4_onfocus(this, iSeqRow) });
  $('#id_sc_field_av_20_5' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_optometria_av_20_5_onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_gs_form_consulta_optometria_av_20_5_onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_gs_form_consulta_optometria_av_20_5_onfocus(this, iSeqRow) });
  $('#id_sc_field_av_20_6' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_optometria_av_20_6_onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_gs_form_consulta_optometria_av_20_6_onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_gs_form_consulta_optometria_av_20_6_onfocus(this, iSeqRow) });
  $('#id_sc_field_av_20_7' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_optometria_av_20_7_onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_gs_form_consulta_optometria_av_20_7_onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_gs_form_consulta_optometria_av_20_7_onfocus(this, iSeqRow) });
  $('#id_sc_field_av_20_8' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_optometria_av_20_8_onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_gs_form_consulta_optometria_av_20_8_onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_gs_form_consulta_optometria_av_20_8_onfocus(this, iSeqRow) });
  $('#id_sc_field_av_20_9' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_optometria_av_20_9_onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_gs_form_consulta_optometria_av_20_9_onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_gs_form_consulta_optometria_av_20_9_onfocus(this, iSeqRow) });
  $('#id_sc_field_av_sin_rx' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_optometria_av_sin_rx_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_gs_form_consulta_optometria_av_sin_rx_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_gs_form_consulta_optometria_av_sin_rx_onfocus(this, iSeqRow) });
  $('#id_sc_field_bot_terapps' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_optometria_bot_terapps_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_gs_form_consulta_optometria_bot_terapps_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_gs_form_consulta_optometria_bot_terapps_onfocus(this, iSeqRow) });
  $('#id_sc_field_cod_cie10' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_optometria_cod_cie10_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_gs_form_consulta_optometria_cod_cie10_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_gs_form_consulta_optometria_cod_cie10_onfocus(this, iSeqRow) });
  $('#id_sc_field_comentarios' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_optometria_comentarios_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_gs_form_consulta_optometria_comentarios_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_gs_form_consulta_optometria_comentarios_onfocus(this, iSeqRow) });
  $('#id_sc_field_detalle_diagnostico' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_optometria_detalle_diagnostico_onblur(this, iSeqRow) })
                                                 .bind('change', function() { sc_gs_form_consulta_optometria_detalle_diagnostico_onchange(this, iSeqRow) })
                                                 .bind('focus', function() { sc_gs_form_consulta_optometria_detalle_diagnostico_onfocus(this, iSeqRow) });
  $('#id_sc_field_diagnosticos_label' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_optometria_diagnosticos_label_onblur(this, iSeqRow) })
                                                .bind('change', function() { sc_gs_form_consulta_optometria_diagnosticos_label_onchange(this, iSeqRow) })
                                                .bind('focus', function() { sc_gs_form_consulta_optometria_diagnosticos_label_onfocus(this, iSeqRow) });
  $('#id_sc_field_enf_cie10' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_optometria_enf_cie10_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_gs_form_consulta_optometria_enf_cie10_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_gs_form_consulta_optometria_enf_cie10_onfocus(this, iSeqRow) });
  $('#id_sc_field_libre' + iSeqRow).bind('change', function() { sc_gs_form_consulta_optometria_libre_onchange(this, iSeqRow) });
  $('#id_sc_field_motilidad_ocular' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_optometria_motilidad_ocular_onblur(this, iSeqRow) })
                                              .bind('change', function() { sc_gs_form_consulta_optometria_motilidad_ocular_onchange(this, iSeqRow) })
                                              .bind('focus', function() { sc_gs_form_consulta_optometria_motilidad_ocular_onfocus(this, iSeqRow) });
  $('#id_sc_field_oftalmoscopia' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_optometria_oftalmoscopia_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_gs_form_consulta_optometria_oftalmoscopia_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_gs_form_consulta_optometria_oftalmoscopia_onfocus(this, iSeqRow) });
  $('#id_sc_field_queratometria' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_optometria_queratometria_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_gs_form_consulta_optometria_queratometria_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_gs_form_consulta_optometria_queratometria_onfocus(this, iSeqRow) });
  $('#id_sc_field_refraccion' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_optometria_refraccion_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_gs_form_consulta_optometria_refraccion_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_gs_form_consulta_optometria_refraccion_onfocus(this, iSeqRow) });
  $('#id_sc_field_rx_en_uso' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_optometria_rx_en_uso_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_gs_form_consulta_optometria_rx_en_uso_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_gs_form_consulta_optometria_rx_en_uso_onfocus(this, iSeqRow) });
  $('#id_sc_field_rx_final_lc' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_optometria_rx_final_lc_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_gs_form_consulta_optometria_rx_final_lc_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_gs_form_consulta_optometria_rx_final_lc_onfocus(this, iSeqRow) });
  $('#id_sc_field_rx_final_lo' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_optometria_rx_final_lo_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_gs_form_consulta_optometria_rx_final_lo_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_gs_form_consulta_optometria_rx_final_lo_onfocus(this, iSeqRow) });
  $('#id_sc_field_tipo_diagnostico' + iSeqRow).bind('blur', function() { sc_gs_form_consulta_optometria_tipo_diagnostico_onblur(this, iSeqRow) })
                                              .bind('change', function() { sc_gs_form_consulta_optometria_tipo_diagnostico_onchange(this, iSeqRow) })
                                              .bind('focus', function() { sc_gs_form_consulta_optometria_tipo_diagnostico_onfocus(this, iSeqRow) });
  $('.sc-ui-radio-test_color' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-radio-esteropsis' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-radio-ojo_dominante' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
} // scJQEventsAdd

function sc_gs_form_consulta_optometria_id_consulta_oft_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_optometria_consulta_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_optometria_control_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_optometria_rx_uso_od_esf_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_optometria_validate_rx_uso_od_esf();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_optometria_rx_uso_od_esf_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_optometria_rx_uso_od_esf_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_optometria_rx_uso_od_cil_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_optometria_validate_rx_uso_od_cil();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_optometria_rx_uso_od_cil_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_optometria_rx_uso_od_cil_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_optometria_rx_uso_od_eje_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_optometria_validate_rx_uso_od_eje();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_optometria_rx_uso_od_eje_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_optometria_rx_uso_od_eje_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_optometria_rx_uso_od_av_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_optometria_validate_rx_uso_od_av();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_optometria_rx_uso_od_av_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_optometria_rx_uso_od_av_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_optometria_rx_uso_od_add_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_optometria_validate_rx_uso_od_add();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_optometria_rx_uso_od_add_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_optometria_rx_uso_od_add_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_optometria_rx_uso_od_av1_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_optometria_validate_rx_uso_od_av1();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_optometria_rx_uso_od_av1_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_optometria_rx_uso_od_av1_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_optometria_rx_uso_oi_esf_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_optometria_validate_rx_uso_oi_esf();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_optometria_rx_uso_oi_esf_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_optometria_rx_uso_oi_esf_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_optometria_rx_uso_oi_cil_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_optometria_validate_rx_uso_oi_cil();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_optometria_rx_uso_oi_cil_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_optometria_rx_uso_oi_cil_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_optometria_rx_uso_oi_eje_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_optometria_validate_rx_uso_oi_eje();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_optometria_rx_uso_oi_eje_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_optometria_rx_uso_oi_eje_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_optometria_rx_uso_oi_av_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_optometria_validate_rx_uso_oi_av();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_optometria_rx_uso_oi_av_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_optometria_rx_uso_oi_av_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_optometria_rx_uso_oi_add_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_optometria_validate_rx_uso_oi_add();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_optometria_rx_uso_oi_add_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_optometria_rx_uso_oi_add_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_optometria_rx_uso_oi_av1_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_optometria_validate_rx_uso_oi_av1();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_optometria_rx_uso_oi_av1_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_optometria_rx_uso_oi_av1_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_optometria_rx_uso_od_tipo_lente_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_optometria_validate_rx_uso_od_tipo_lente();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_optometria_rx_uso_od_tipo_lente_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_optometria_rx_uso_od_tipo_lente_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_optometria_rx_uso_oi_tipo_lente_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_optometria_validate_rx_uso_oi_tipo_lente();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_optometria_rx_uso_oi_tipo_lente_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_optometria_rx_uso_oi_tipo_lente_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_optometria_rx_uso_observaciones_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_optometria_validate_rx_uso_observaciones();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_optometria_rx_uso_observaciones_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_optometria_rx_uso_observaciones_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_optometria_av_sinrx_od_vl_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_optometria_validate_av_sinrx_od_vl();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_optometria_av_sinrx_od_vl_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_optometria_av_sinrx_od_vl_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_optometria_av_sinrx_od_vp_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_optometria_validate_av_sinrx_od_vp();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_optometria_av_sinrx_od_vp_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_optometria_av_sinrx_od_vp_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_optometria_av_sinrx_od_ph_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_optometria_validate_av_sinrx_od_ph();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_optometria_av_sinrx_od_ph_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_optometria_av_sinrx_od_ph_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_optometria_av_sinrx_od_examen_externo_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_optometria_validate_av_sinrx_od_examen_externo();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_optometria_av_sinrx_od_examen_externo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_optometria_av_sinrx_od_examen_externo_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_optometria_av_sinrx_oi_vl_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_optometria_validate_av_sinrx_oi_vl();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_optometria_av_sinrx_oi_vl_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_optometria_av_sinrx_oi_vl_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_optometria_av_sinrx_oi_vp_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_optometria_validate_av_sinrx_oi_vp();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_optometria_av_sinrx_oi_vp_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_optometria_av_sinrx_oi_vp_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_optometria_av_sinrx_oi_ph_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_optometria_validate_av_sinrx_oi_ph();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_optometria_av_sinrx_oi_ph_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_optometria_av_sinrx_oi_ph_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_optometria_av_sinrx_oi_examen_externo_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_optometria_validate_av_sinrx_oi_examen_externo();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_optometria_av_sinrx_oi_examen_externo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_optometria_av_sinrx_oi_examen_externo_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_optometria_av_sinrx_observaciones_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_optometria_validate_av_sinrx_observaciones();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_optometria_av_sinrx_observaciones_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_optometria_av_sinrx_observaciones_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_optometria_moti_ocular_ct_vl_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_optometria_validate_moti_ocular_ct_vl();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_optometria_moti_ocular_ct_vl_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_optometria_moti_ocular_ct_vl_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_optometria_moti_ocular_ct_vp_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_optometria_validate_moti_ocular_ct_vp();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_optometria_moti_ocular_ct_vp_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_optometria_moti_ocular_ct_vp_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_optometria_moti_ocular_ppc_or_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_optometria_validate_moti_ocular_ppc_or();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_optometria_moti_ocular_ppc_or_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_optometria_moti_ocular_ppc_or_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_optometria_moti_ocular_ppc_fr_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_optometria_validate_moti_ocular_ppc_fr();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_optometria_moti_ocular_ppc_fr_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_optometria_moti_ocular_ppc_fr_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_optometria_moti_ocular_ppc_luz_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_optometria_validate_moti_ocular_ppc_luz();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_optometria_moti_ocular_ppc_luz_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_optometria_moti_ocular_ppc_luz_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_optometria_ducciones_od_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_optometria_validate_ducciones_od();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_optometria_ducciones_od_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_optometria_ducciones_od_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_optometria_ducciones_oi_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_optometria_validate_ducciones_oi();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_optometria_ducciones_oi_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_optometria_ducciones_oi_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_optometria_versiones_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_optometria_validate_versiones();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_optometria_versiones_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_optometria_versiones_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_optometria_queratometria_od_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_optometria_validate_queratometria_od();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_optometria_queratometria_od_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_optometria_queratometria_od_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_optometria_queratometria_oi_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_optometria_validate_queratometria_oi();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_optometria_queratometria_oi_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_optometria_queratometria_oi_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_optometria_oftalmoscopia_od_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_optometria_validate_oftalmoscopia_od();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_optometria_oftalmoscopia_od_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_optometria_oftalmoscopia_od_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_optometria_oftalmoscopia_oi_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_optometria_validate_oftalmoscopia_oi();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_optometria_oftalmoscopia_oi_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_optometria_oftalmoscopia_oi_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_optometria_refraccion_od_esf_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_optometria_validate_refraccion_od_esf();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_optometria_refraccion_od_esf_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_optometria_refraccion_od_esf_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_optometria_refraccion_od_cil_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_optometria_validate_refraccion_od_cil();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_optometria_refraccion_od_cil_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_optometria_refraccion_od_cil_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_optometria_refraccion_od_eje_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_optometria_validate_refraccion_od_eje();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_optometria_refraccion_od_eje_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_optometria_refraccion_od_eje_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_optometria_refraccion_od_av_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_optometria_validate_refraccion_od_av();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_optometria_refraccion_od_av_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_optometria_refraccion_od_av_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_optometria_refraccion_od_estatica_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_optometria_validate_refraccion_od_estatica();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_optometria_refraccion_od_estatica_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_optometria_refraccion_od_estatica_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_optometria_refraccion_oi_esf_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_optometria_validate_refraccion_oi_esf();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_optometria_refraccion_oi_esf_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_optometria_refraccion_oi_esf_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_optometria_refraccion_oi_cil_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_optometria_validate_refraccion_oi_cil();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_optometria_refraccion_oi_cil_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_optometria_refraccion_oi_cil_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_optometria_refraccion_oi_eje_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_optometria_validate_refraccion_oi_eje();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_optometria_refraccion_oi_eje_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_optometria_refraccion_oi_eje_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_optometria_refraccion_oi_av_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_optometria_validate_refraccion_oi_av();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_optometria_refraccion_oi_av_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_optometria_refraccion_oi_av_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_optometria_refraccion_oi_estatica_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_optometria_validate_refraccion_oi_estatica();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_optometria_refraccion_oi_estatica_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_optometria_refraccion_oi_estatica_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_optometria_test_color_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_optometria_validate_test_color();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_optometria_test_color_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_optometria_test_color_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_optometria_test_color_observaciones_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_optometria_validate_test_color_observaciones();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_optometria_test_color_observaciones_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_optometria_test_color_observaciones_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_optometria_esteropsis_observaciones_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_optometria_validate_esteropsis_observaciones();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_optometria_esteropsis_observaciones_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_optometria_esteropsis_observaciones_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_optometria_esteropsis_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_optometria_validate_esteropsis();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_optometria_esteropsis_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_optometria_esteropsis_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_optometria_ojo_dominante_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_optometria_validate_ojo_dominante();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_optometria_ojo_dominante_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_optometria_ojo_dominante_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_optometria_rx_final_od_esf_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_optometria_validate_rx_final_od_esf();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_optometria_rx_final_od_esf_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_optometria_rx_final_od_esf_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_optometria_rx_final_od_cil_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_optometria_validate_rx_final_od_cil();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_optometria_rx_final_od_cil_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_optometria_rx_final_od_cil_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_optometria_rx_final_od_av_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_optometria_validate_rx_final_od_av();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_optometria_rx_final_od_av_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_optometria_rx_final_od_av_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_optometria_rx_final_od_add_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_optometria_validate_rx_final_od_add();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_optometria_rx_final_od_add_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_optometria_rx_final_od_add_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_optometria_rx_final_od_eje_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_optometria_validate_rx_final_od_eje();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_optometria_rx_final_od_eje_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_optometria_rx_final_od_eje_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_optometria_rx_final_od_av1_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_optometria_validate_rx_final_od_av1();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_optometria_rx_final_od_av1_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_optometria_rx_final_od_av1_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_optometria_rx_final_oi_esf_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_optometria_validate_rx_final_oi_esf();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_optometria_rx_final_oi_esf_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_optometria_rx_final_oi_esf_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_optometria_rx_final_oi_cil_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_optometria_validate_rx_final_oi_cil();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_optometria_rx_final_oi_cil_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_optometria_rx_final_oi_cil_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_optometria_rx_final_oi_av_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_optometria_validate_rx_final_oi_av();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_optometria_rx_final_oi_av_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_optometria_rx_final_oi_av_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_optometria_rx_final_oi_add_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_optometria_validate_rx_final_oi_add();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_optometria_rx_final_oi_add_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_optometria_rx_final_oi_add_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_optometria_rx_final_oi_eje_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_optometria_validate_rx_final_oi_eje();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_optometria_rx_final_oi_eje_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_optometria_rx_final_oi_eje_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_optometria_rx_final_oi_av1_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_optometria_validate_rx_final_oi_av1();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_optometria_rx_final_oi_av1_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_optometria_rx_final_oi_av1_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_optometria_dp_od_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_optometria_validate_dp_od();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_optometria_dp_od_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_optometria_dp_od_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_optometria_dp_oi_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_optometria_validate_dp_oi();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_optometria_dp_oi_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_optometria_dp_oi_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_optometria_dp_od_1_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_optometria_validate_dp_od_1();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_optometria_dp_od_1_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_optometria_dp_od_1_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_optometria_dp_oi_1_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_optometria_validate_dp_oi_1();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_optometria_dp_oi_1_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_optometria_dp_oi_1_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_optometria_rx_lc_od_tipolente_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_optometria_validate_rx_lc_od_tipolente();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_optometria_rx_lc_od_tipolente_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_optometria_rx_lc_od_tipolente_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_optometria_rx_lc_oi_tipolente_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_optometria_validate_rx_lc_oi_tipolente();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_optometria_rx_lc_oi_tipolente_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_optometria_rx_lc_oi_tipolente_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_optometria_rx_lc_od_esf_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_optometria_validate_rx_lc_od_esf();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_optometria_rx_lc_od_esf_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_optometria_rx_lc_od_esf_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_optometria_rx_lc_od_cil_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_optometria_validate_rx_lc_od_cil();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_optometria_rx_lc_od_cil_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_optometria_rx_lc_od_cil_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_optometria_rx_lc_od_eje_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_optometria_validate_rx_lc_od_eje();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_optometria_rx_lc_od_eje_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_optometria_rx_lc_od_eje_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_optometria_rx_lc_oi_esf_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_optometria_validate_rx_lc_oi_esf();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_optometria_rx_lc_oi_esf_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_optometria_rx_lc_oi_esf_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_optometria_rx_lc_oi_cil_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_optometria_validate_rx_lc_oi_cil();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_optometria_rx_lc_oi_cil_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_optometria_rx_lc_oi_cil_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_optometria_rx_lc_oi_eje_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_optometria_validate_rx_lc_oi_eje();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_optometria_rx_lc_oi_eje_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_optometria_rx_lc_oi_eje_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_optometria_fecha_control_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_optometria_validate_fecha_control();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_optometria_fecha_control_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_optometria_fecha_control_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_optometria_observaciones_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_optometria_validate_observaciones();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_optometria_observaciones_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_optometria_observaciones_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_optometria_recomendaciones_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_optometria_validate_recomendaciones();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_optometria_recomendaciones_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_optometria_recomendaciones_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_optometria_av_20_1_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_optometria_validate_av_20_1();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_optometria_av_20_1_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_optometria_av_20_1_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_optometria_av_20_10_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_optometria_validate_av_20_10();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_optometria_av_20_10_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_optometria_av_20_10_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_optometria_av_20_11_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_optometria_validate_av_20_11();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_optometria_av_20_11_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_optometria_av_20_11_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_optometria_av_20_12_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_optometria_validate_av_20_12();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_optometria_av_20_12_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_optometria_av_20_12_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_optometria_av_20_13_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_optometria_validate_av_20_13();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_optometria_av_20_13_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_optometria_av_20_13_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_optometria_av_20_14_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_optometria_validate_av_20_14();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_optometria_av_20_14_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_optometria_av_20_14_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_optometria_av_20_15_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_optometria_validate_av_20_15();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_optometria_av_20_15_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_optometria_av_20_15_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_optometria_av_20_16_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_optometria_validate_av_20_16();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_optometria_av_20_16_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_optometria_av_20_16_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_optometria_av_20_17_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_optometria_validate_av_20_17();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_optometria_av_20_17_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_optometria_av_20_17_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_optometria_av_20_18_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_optometria_validate_av_20_18();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_optometria_av_20_18_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_optometria_av_20_18_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_optometria_av_20_2_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_optometria_validate_av_20_2();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_optometria_av_20_2_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_optometria_av_20_2_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_optometria_av_20_3_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_optometria_validate_av_20_3();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_optometria_av_20_3_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_optometria_av_20_3_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_optometria_av_20_4_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_optometria_validate_av_20_4();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_optometria_av_20_4_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_optometria_av_20_4_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_optometria_av_20_5_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_optometria_validate_av_20_5();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_optometria_av_20_5_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_optometria_av_20_5_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_optometria_av_20_6_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_optometria_validate_av_20_6();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_optometria_av_20_6_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_optometria_av_20_6_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_optometria_av_20_7_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_optometria_validate_av_20_7();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_optometria_av_20_7_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_optometria_av_20_7_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_optometria_av_20_8_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_optometria_validate_av_20_8();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_optometria_av_20_8_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_optometria_av_20_8_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_optometria_av_20_9_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_optometria_validate_av_20_9();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_optometria_av_20_9_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_optometria_av_20_9_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_optometria_av_sin_rx_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_optometria_validate_av_sin_rx();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_optometria_av_sin_rx_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_optometria_av_sin_rx_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_optometria_bot_terapps_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_optometria_validate_bot_terapps();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_optometria_bot_terapps_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_optometria_bot_terapps_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_optometria_cod_cie10_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_optometria_validate_cod_cie10();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_optometria_cod_cie10_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_gs_form_consulta_optometria_event_cod_cie10_onchange();
}

function sc_gs_form_consulta_optometria_cod_cie10_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_optometria_comentarios_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_optometria_validate_comentarios();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_optometria_comentarios_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_optometria_comentarios_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_optometria_detalle_diagnostico_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_optometria_validate_detalle_diagnostico();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_optometria_detalle_diagnostico_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_optometria_detalle_diagnostico_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_optometria_diagnosticos_label_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_optometria_validate_diagnosticos_label();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_optometria_diagnosticos_label_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_optometria_diagnosticos_label_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_optometria_enf_cie10_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_optometria_validate_enf_cie10();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_optometria_enf_cie10_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_gs_form_consulta_optometria_event_enf_cie10_onchange();
}

function sc_gs_form_consulta_optometria_enf_cie10_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_gs_form_consulta_optometria_libre_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_optometria_motilidad_ocular_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_optometria_validate_motilidad_ocular();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_optometria_motilidad_ocular_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_optometria_motilidad_ocular_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_optometria_oftalmoscopia_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_optometria_validate_oftalmoscopia();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_optometria_oftalmoscopia_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_optometria_oftalmoscopia_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_optometria_queratometria_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_optometria_validate_queratometria();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_optometria_queratometria_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_optometria_queratometria_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_optometria_refraccion_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_optometria_validate_refraccion();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_optometria_refraccion_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_optometria_refraccion_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_optometria_rx_en_uso_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_optometria_validate_rx_en_uso();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_optometria_rx_en_uso_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_optometria_rx_en_uso_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_optometria_rx_final_lc_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_optometria_validate_rx_final_lc();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_optometria_rx_final_lc_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_optometria_rx_final_lc_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_optometria_rx_final_lo_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_optometria_validate_rx_final_lo();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_optometria_rx_final_lo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_optometria_rx_final_lo_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_consulta_optometria_tipo_diagnostico_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_consulta_optometria_validate_tipo_diagnostico();
  scCssBlur(oThis);
}

function sc_gs_form_consulta_optometria_tipo_diagnostico_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_consulta_optometria_tipo_diagnostico_onfocus(oThis, iSeqRow) {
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
	if ("23" == block) {
		displayChange_block_23(status);
	}
	if ("24" == block) {
		displayChange_block_24(status);
	}
	if ("25" == block) {
		displayChange_block_25(status);
	}
	if ("26" == block) {
		displayChange_block_26(status);
	}
	if ("27" == block) {
		displayChange_block_27(status);
	}
	if ("28" == block) {
		displayChange_block_28(status);
	}
	if ("29" == block) {
		displayChange_block_29(status);
	}
	if ("30" == block) {
		displayChange_block_30(status);
	}
	if ("31" == block) {
		displayChange_block_31(status);
	}
	if ("32" == block) {
		displayChange_block_32(status);
	}
	if ("33" == block) {
		displayChange_block_33(status);
	}
	if ("34" == block) {
		displayChange_block_34(status);
	}
	if ("35" == block) {
		displayChange_block_35(status);
	}
	if ("36" == block) {
		displayChange_block_36(status);
	}
	if ("37" == block) {
		displayChange_block_37(status);
	}
	if ("38" == block) {
		displayChange_block_38(status);
	}
	if ("39" == block) {
		displayChange_block_39(status);
	}
	if ("40" == block) {
		displayChange_block_40(status);
	}
	if ("41" == block) {
		displayChange_block_41(status);
	}
	if ("42" == block) {
		displayChange_block_42(status);
	}
	if ("43" == block) {
		displayChange_block_43(status);
	}
	if ("44" == block) {
		displayChange_block_44(status);
	}
	if ("45" == block) {
		displayChange_block_45(status);
	}
	if ("46" == block) {
		displayChange_block_46(status);
	}
	if ("47" == block) {
		displayChange_block_47(status);
	}
	if ("48" == block) {
		displayChange_block_48(status);
	}
}

function displayChange_block_0(status) {
	displayChange_field("rx_en_uso", "", status);
}

function displayChange_block_1(status) {
	displayChange_field("rx_uso_od_esf", "", status);
	displayChange_field("rx_uso_od_cil", "", status);
	displayChange_field("rx_uso_od_eje", "", status);
	displayChange_field("av_20_1", "", status);
	displayChange_field("rx_uso_od_av", "", status);
}

function displayChange_block_2(status) {
	displayChange_field("rx_uso_od_add", "", status);
	displayChange_field("av_20_2", "", status);
	displayChange_field("rx_uso_od_av1", "", status);
}

function displayChange_block_3(status) {
	displayChange_field("rx_uso_od_tipo_lente", "", status);
}

function displayChange_block_4(status) {
	displayChange_field("rx_uso_oi_esf", "", status);
	displayChange_field("rx_uso_oi_cil", "", status);
	displayChange_field("rx_uso_oi_eje", "", status);
	displayChange_field("av_20_3", "", status);
	displayChange_field("rx_uso_oi_av", "", status);
}

function displayChange_block_5(status) {
	displayChange_field("rx_uso_oi_add", "", status);
	displayChange_field("av_20_4", "", status);
	displayChange_field("rx_uso_oi_av1", "", status);
}

function displayChange_block_6(status) {
	displayChange_field("rx_uso_oi_tipo_lente", "", status);
}

function displayChange_block_7(status) {
	displayChange_field("rx_uso_observaciones", "", status);
}

function displayChange_block_8(status) {
	displayChange_field("av_sin_rx", "", status);
}

function displayChange_block_9(status) {
	displayChange_field("av_20_5", "", status);
	displayChange_field("av_sinrx_od_vl", "", status);
	displayChange_field("av_20_6", "", status);
	displayChange_field("av_sinrx_od_vp", "", status);
	displayChange_field("av_20_7", "", status);
	displayChange_field("av_sinrx_od_ph", "", status);
}

function displayChange_block_10(status) {
	displayChange_field("av_sinrx_od_examen_externo", "", status);
}

function displayChange_block_11(status) {
	displayChange_field("av_20_8", "", status);
	displayChange_field("av_sinrx_oi_vl", "", status);
	displayChange_field("av_20_9", "", status);
	displayChange_field("av_sinrx_oi_vp", "", status);
	displayChange_field("av_20_10", "", status);
	displayChange_field("av_sinrx_oi_ph", "", status);
}

function displayChange_block_12(status) {
	displayChange_field("av_sinrx_oi_examen_externo", "", status);
}

function displayChange_block_13(status) {
	displayChange_field("av_sinrx_observaciones", "", status);
}

function displayChange_block_14(status) {
	displayChange_field("motilidad_ocular", "", status);
}

function displayChange_block_15(status) {
	displayChange_field("moti_ocular_ct_vl", "", status);
	displayChange_field("moti_ocular_ct_vp", "", status);
}

function displayChange_block_16(status) {
	displayChange_field("moti_ocular_ppc_or", "", status);
	displayChange_field("moti_ocular_ppc_fr", "", status);
	displayChange_field("moti_ocular_ppc_luz", "", status);
}

function displayChange_block_17(status) {
	displayChange_field("ducciones_od", "", status);
	displayChange_field("ducciones_oi", "", status);
}

function displayChange_block_18(status) {
	displayChange_field("versiones", "", status);
}

function displayChange_block_19(status) {
	displayChange_field("queratometria", "", status);
}

function displayChange_block_20(status) {
	displayChange_field("oftalmoscopia", "", status);
}

function displayChange_block_21(status) {
	displayChange_field("queratometria_od", "", status);
	displayChange_field("queratometria_oi", "", status);
}

function displayChange_block_22(status) {
	displayChange_field("oftalmoscopia_od", "", status);
	displayChange_field("oftalmoscopia_oi", "", status);
}

function displayChange_block_23(status) {
	displayChange_field("refraccion", "", status);
}

function displayChange_block_24(status) {
	displayChange_field("refraccion_od_esf", "", status);
	displayChange_field("refraccion_od_cil", "", status);
	displayChange_field("refraccion_od_eje", "", status);
}

function displayChange_block_25(status) {
	displayChange_field("av_20_11", "", status);
	displayChange_field("refraccion_od_av", "", status);
}

function displayChange_block_26(status) {
	displayChange_field("refraccion_od_estatica", "", status);
}

function displayChange_block_27(status) {
	displayChange_field("refraccion_oi_esf", "", status);
	displayChange_field("refraccion_oi_cil", "", status);
	displayChange_field("refraccion_oi_eje", "", status);
}

function displayChange_block_28(status) {
	displayChange_field("av_20_12", "", status);
	displayChange_field("refraccion_oi_av", "", status);
}

function displayChange_block_29(status) {
	displayChange_field("refraccion_oi_estatica", "", status);
}

function displayChange_block_30(status) {
	displayChange_field("test_color", "", status);
	displayChange_field("test_color_observaciones", "", status);
}

function displayChange_block_31(status) {
	displayChange_field("esteropsis", "", status);
	displayChange_field("esteropsis_observaciones", "", status);
}

function displayChange_block_32(status) {
	displayChange_field("ojo_dominante", "", status);
}

function displayChange_block_33(status) {
	displayChange_field("rx_final_lo", "", status);
}

function displayChange_block_34(status) {
	displayChange_field("rx_final_od_esf", "", status);
	displayChange_field("rx_final_od_cil", "", status);
	displayChange_field("rx_final_od_eje", "", status);
	displayChange_field("av_20_13", "", status);
	displayChange_field("rx_final_od_av", "", status);
}

function displayChange_block_35(status) {
	displayChange_field("rx_final_od_add", "", status);
	displayChange_field("av_20_14", "", status);
	displayChange_field("rx_final_od_av1", "", status);
}

function displayChange_block_36(status) {
	displayChange_field("dp_od_1", "", status);
	displayChange_field("av_20_15", "", status);
	displayChange_field("dp_od", "", status);
}

function displayChange_block_37(status) {
	displayChange_field("rx_final_oi_esf", "", status);
	displayChange_field("rx_final_oi_cil", "", status);
	displayChange_field("rx_final_oi_eje", "", status);
	displayChange_field("av_20_16", "", status);
	displayChange_field("rx_final_oi_av", "", status);
}

function displayChange_block_38(status) {
	displayChange_field("rx_final_oi_add", "", status);
	displayChange_field("av_20_17", "", status);
	displayChange_field("rx_final_oi_av1", "", status);
}

function displayChange_block_39(status) {
	displayChange_field("dp_oi_1", "", status);
	displayChange_field("av_20_18", "", status);
	displayChange_field("dp_oi", "", status);
}

function displayChange_block_40(status) {
	displayChange_field("rx_final_lc", "", status);
}

function displayChange_block_41(status) {
	displayChange_field("rx_lc_od_esf", "", status);
	displayChange_field("rx_lc_od_cil", "", status);
	displayChange_field("rx_lc_od_eje", "", status);
}

function displayChange_block_42(status) {
	displayChange_field("rx_lc_od_tipolente", "", status);
}

function displayChange_block_43(status) {
	displayChange_field("rx_lc_oi_esf", "", status);
	displayChange_field("rx_lc_oi_cil", "", status);
	displayChange_field("rx_lc_oi_eje", "", status);
}

function displayChange_block_44(status) {
	displayChange_field("rx_lc_oi_tipolente", "", status);
}

function displayChange_block_45(status) {
	displayChange_field("diagnosticos_label", "", status);
}

function displayChange_block_46(status) {
	displayChange_field("cod_cie10", "", status);
	displayChange_field("enf_cie10", "", status);
	displayChange_field("tipo_diagnostico", "", status);
	displayChange_field("comentarios", "", status);
	displayChange_field("bot_terapps", "", status);
}

function displayChange_block_47(status) {
	displayChange_field("detalle_diagnostico", "", status);
}

function displayChange_block_48(status) {
	displayChange_field("observaciones", "", status);
	displayChange_field("recomendaciones", "", status);
	displayChange_field("fecha_control", "", status);
}

function displayChange_row(row, status) {
	displayChange_field_rx_en_uso(row, status);
	displayChange_field_rx_uso_od_esf(row, status);
	displayChange_field_rx_uso_od_cil(row, status);
	displayChange_field_rx_uso_od_eje(row, status);
	displayChange_field_av_20_1(row, status);
	displayChange_field_rx_uso_od_av(row, status);
	displayChange_field_rx_uso_od_add(row, status);
	displayChange_field_av_20_2(row, status);
	displayChange_field_rx_uso_od_av1(row, status);
	displayChange_field_rx_uso_od_tipo_lente(row, status);
	displayChange_field_rx_uso_oi_esf(row, status);
	displayChange_field_rx_uso_oi_cil(row, status);
	displayChange_field_rx_uso_oi_eje(row, status);
	displayChange_field_av_20_3(row, status);
	displayChange_field_rx_uso_oi_av(row, status);
	displayChange_field_rx_uso_oi_add(row, status);
	displayChange_field_av_20_4(row, status);
	displayChange_field_rx_uso_oi_av1(row, status);
	displayChange_field_rx_uso_oi_tipo_lente(row, status);
	displayChange_field_rx_uso_observaciones(row, status);
	displayChange_field_av_sin_rx(row, status);
	displayChange_field_av_20_5(row, status);
	displayChange_field_av_sinrx_od_vl(row, status);
	displayChange_field_av_20_6(row, status);
	displayChange_field_av_sinrx_od_vp(row, status);
	displayChange_field_av_20_7(row, status);
	displayChange_field_av_sinrx_od_ph(row, status);
	displayChange_field_av_sinrx_od_examen_externo(row, status);
	displayChange_field_av_20_8(row, status);
	displayChange_field_av_sinrx_oi_vl(row, status);
	displayChange_field_av_20_9(row, status);
	displayChange_field_av_sinrx_oi_vp(row, status);
	displayChange_field_av_20_10(row, status);
	displayChange_field_av_sinrx_oi_ph(row, status);
	displayChange_field_av_sinrx_oi_examen_externo(row, status);
	displayChange_field_av_sinrx_observaciones(row, status);
	displayChange_field_motilidad_ocular(row, status);
	displayChange_field_moti_ocular_ct_vl(row, status);
	displayChange_field_moti_ocular_ct_vp(row, status);
	displayChange_field_moti_ocular_ppc_or(row, status);
	displayChange_field_moti_ocular_ppc_fr(row, status);
	displayChange_field_moti_ocular_ppc_luz(row, status);
	displayChange_field_ducciones_od(row, status);
	displayChange_field_ducciones_oi(row, status);
	displayChange_field_versiones(row, status);
	displayChange_field_queratometria(row, status);
	displayChange_field_oftalmoscopia(row, status);
	displayChange_field_queratometria_od(row, status);
	displayChange_field_queratometria_oi(row, status);
	displayChange_field_oftalmoscopia_od(row, status);
	displayChange_field_oftalmoscopia_oi(row, status);
	displayChange_field_refraccion(row, status);
	displayChange_field_refraccion_od_esf(row, status);
	displayChange_field_refraccion_od_cil(row, status);
	displayChange_field_refraccion_od_eje(row, status);
	displayChange_field_av_20_11(row, status);
	displayChange_field_refraccion_od_av(row, status);
	displayChange_field_refraccion_od_estatica(row, status);
	displayChange_field_refraccion_oi_esf(row, status);
	displayChange_field_refraccion_oi_cil(row, status);
	displayChange_field_refraccion_oi_eje(row, status);
	displayChange_field_av_20_12(row, status);
	displayChange_field_refraccion_oi_av(row, status);
	displayChange_field_refraccion_oi_estatica(row, status);
	displayChange_field_test_color(row, status);
	displayChange_field_test_color_observaciones(row, status);
	displayChange_field_esteropsis(row, status);
	displayChange_field_esteropsis_observaciones(row, status);
	displayChange_field_ojo_dominante(row, status);
	displayChange_field_rx_final_lo(row, status);
	displayChange_field_rx_final_od_esf(row, status);
	displayChange_field_rx_final_od_cil(row, status);
	displayChange_field_rx_final_od_eje(row, status);
	displayChange_field_av_20_13(row, status);
	displayChange_field_rx_final_od_av(row, status);
	displayChange_field_rx_final_od_add(row, status);
	displayChange_field_av_20_14(row, status);
	displayChange_field_rx_final_od_av1(row, status);
	displayChange_field_dp_od_1(row, status);
	displayChange_field_av_20_15(row, status);
	displayChange_field_dp_od(row, status);
	displayChange_field_rx_final_oi_esf(row, status);
	displayChange_field_rx_final_oi_cil(row, status);
	displayChange_field_rx_final_oi_eje(row, status);
	displayChange_field_av_20_16(row, status);
	displayChange_field_rx_final_oi_av(row, status);
	displayChange_field_rx_final_oi_add(row, status);
	displayChange_field_av_20_17(row, status);
	displayChange_field_rx_final_oi_av1(row, status);
	displayChange_field_dp_oi_1(row, status);
	displayChange_field_av_20_18(row, status);
	displayChange_field_dp_oi(row, status);
	displayChange_field_rx_final_lc(row, status);
	displayChange_field_rx_lc_od_esf(row, status);
	displayChange_field_rx_lc_od_cil(row, status);
	displayChange_field_rx_lc_od_eje(row, status);
	displayChange_field_rx_lc_od_tipolente(row, status);
	displayChange_field_rx_lc_oi_esf(row, status);
	displayChange_field_rx_lc_oi_cil(row, status);
	displayChange_field_rx_lc_oi_eje(row, status);
	displayChange_field_rx_lc_oi_tipolente(row, status);
	displayChange_field_diagnosticos_label(row, status);
	displayChange_field_cod_cie10(row, status);
	displayChange_field_enf_cie10(row, status);
	displayChange_field_tipo_diagnostico(row, status);
	displayChange_field_comentarios(row, status);
	displayChange_field_bot_terapps(row, status);
	displayChange_field_detalle_diagnostico(row, status);
	displayChange_field_observaciones(row, status);
	displayChange_field_recomendaciones(row, status);
	displayChange_field_fecha_control(row, status);
}

function displayChange_field(field, row, status) {
	if ("rx_en_uso" == field) {
		displayChange_field_rx_en_uso(row, status);
	}
	if ("rx_uso_od_esf" == field) {
		displayChange_field_rx_uso_od_esf(row, status);
	}
	if ("rx_uso_od_cil" == field) {
		displayChange_field_rx_uso_od_cil(row, status);
	}
	if ("rx_uso_od_eje" == field) {
		displayChange_field_rx_uso_od_eje(row, status);
	}
	if ("av_20_1" == field) {
		displayChange_field_av_20_1(row, status);
	}
	if ("rx_uso_od_av" == field) {
		displayChange_field_rx_uso_od_av(row, status);
	}
	if ("rx_uso_od_add" == field) {
		displayChange_field_rx_uso_od_add(row, status);
	}
	if ("av_20_2" == field) {
		displayChange_field_av_20_2(row, status);
	}
	if ("rx_uso_od_av1" == field) {
		displayChange_field_rx_uso_od_av1(row, status);
	}
	if ("rx_uso_od_tipo_lente" == field) {
		displayChange_field_rx_uso_od_tipo_lente(row, status);
	}
	if ("rx_uso_oi_esf" == field) {
		displayChange_field_rx_uso_oi_esf(row, status);
	}
	if ("rx_uso_oi_cil" == field) {
		displayChange_field_rx_uso_oi_cil(row, status);
	}
	if ("rx_uso_oi_eje" == field) {
		displayChange_field_rx_uso_oi_eje(row, status);
	}
	if ("av_20_3" == field) {
		displayChange_field_av_20_3(row, status);
	}
	if ("rx_uso_oi_av" == field) {
		displayChange_field_rx_uso_oi_av(row, status);
	}
	if ("rx_uso_oi_add" == field) {
		displayChange_field_rx_uso_oi_add(row, status);
	}
	if ("av_20_4" == field) {
		displayChange_field_av_20_4(row, status);
	}
	if ("rx_uso_oi_av1" == field) {
		displayChange_field_rx_uso_oi_av1(row, status);
	}
	if ("rx_uso_oi_tipo_lente" == field) {
		displayChange_field_rx_uso_oi_tipo_lente(row, status);
	}
	if ("rx_uso_observaciones" == field) {
		displayChange_field_rx_uso_observaciones(row, status);
	}
	if ("av_sin_rx" == field) {
		displayChange_field_av_sin_rx(row, status);
	}
	if ("av_20_5" == field) {
		displayChange_field_av_20_5(row, status);
	}
	if ("av_sinrx_od_vl" == field) {
		displayChange_field_av_sinrx_od_vl(row, status);
	}
	if ("av_20_6" == field) {
		displayChange_field_av_20_6(row, status);
	}
	if ("av_sinrx_od_vp" == field) {
		displayChange_field_av_sinrx_od_vp(row, status);
	}
	if ("av_20_7" == field) {
		displayChange_field_av_20_7(row, status);
	}
	if ("av_sinrx_od_ph" == field) {
		displayChange_field_av_sinrx_od_ph(row, status);
	}
	if ("av_sinrx_od_examen_externo" == field) {
		displayChange_field_av_sinrx_od_examen_externo(row, status);
	}
	if ("av_20_8" == field) {
		displayChange_field_av_20_8(row, status);
	}
	if ("av_sinrx_oi_vl" == field) {
		displayChange_field_av_sinrx_oi_vl(row, status);
	}
	if ("av_20_9" == field) {
		displayChange_field_av_20_9(row, status);
	}
	if ("av_sinrx_oi_vp" == field) {
		displayChange_field_av_sinrx_oi_vp(row, status);
	}
	if ("av_20_10" == field) {
		displayChange_field_av_20_10(row, status);
	}
	if ("av_sinrx_oi_ph" == field) {
		displayChange_field_av_sinrx_oi_ph(row, status);
	}
	if ("av_sinrx_oi_examen_externo" == field) {
		displayChange_field_av_sinrx_oi_examen_externo(row, status);
	}
	if ("av_sinrx_observaciones" == field) {
		displayChange_field_av_sinrx_observaciones(row, status);
	}
	if ("motilidad_ocular" == field) {
		displayChange_field_motilidad_ocular(row, status);
	}
	if ("moti_ocular_ct_vl" == field) {
		displayChange_field_moti_ocular_ct_vl(row, status);
	}
	if ("moti_ocular_ct_vp" == field) {
		displayChange_field_moti_ocular_ct_vp(row, status);
	}
	if ("moti_ocular_ppc_or" == field) {
		displayChange_field_moti_ocular_ppc_or(row, status);
	}
	if ("moti_ocular_ppc_fr" == field) {
		displayChange_field_moti_ocular_ppc_fr(row, status);
	}
	if ("moti_ocular_ppc_luz" == field) {
		displayChange_field_moti_ocular_ppc_luz(row, status);
	}
	if ("ducciones_od" == field) {
		displayChange_field_ducciones_od(row, status);
	}
	if ("ducciones_oi" == field) {
		displayChange_field_ducciones_oi(row, status);
	}
	if ("versiones" == field) {
		displayChange_field_versiones(row, status);
	}
	if ("queratometria" == field) {
		displayChange_field_queratometria(row, status);
	}
	if ("oftalmoscopia" == field) {
		displayChange_field_oftalmoscopia(row, status);
	}
	if ("queratometria_od" == field) {
		displayChange_field_queratometria_od(row, status);
	}
	if ("queratometria_oi" == field) {
		displayChange_field_queratometria_oi(row, status);
	}
	if ("oftalmoscopia_od" == field) {
		displayChange_field_oftalmoscopia_od(row, status);
	}
	if ("oftalmoscopia_oi" == field) {
		displayChange_field_oftalmoscopia_oi(row, status);
	}
	if ("refraccion" == field) {
		displayChange_field_refraccion(row, status);
	}
	if ("refraccion_od_esf" == field) {
		displayChange_field_refraccion_od_esf(row, status);
	}
	if ("refraccion_od_cil" == field) {
		displayChange_field_refraccion_od_cil(row, status);
	}
	if ("refraccion_od_eje" == field) {
		displayChange_field_refraccion_od_eje(row, status);
	}
	if ("av_20_11" == field) {
		displayChange_field_av_20_11(row, status);
	}
	if ("refraccion_od_av" == field) {
		displayChange_field_refraccion_od_av(row, status);
	}
	if ("refraccion_od_estatica" == field) {
		displayChange_field_refraccion_od_estatica(row, status);
	}
	if ("refraccion_oi_esf" == field) {
		displayChange_field_refraccion_oi_esf(row, status);
	}
	if ("refraccion_oi_cil" == field) {
		displayChange_field_refraccion_oi_cil(row, status);
	}
	if ("refraccion_oi_eje" == field) {
		displayChange_field_refraccion_oi_eje(row, status);
	}
	if ("av_20_12" == field) {
		displayChange_field_av_20_12(row, status);
	}
	if ("refraccion_oi_av" == field) {
		displayChange_field_refraccion_oi_av(row, status);
	}
	if ("refraccion_oi_estatica" == field) {
		displayChange_field_refraccion_oi_estatica(row, status);
	}
	if ("test_color" == field) {
		displayChange_field_test_color(row, status);
	}
	if ("test_color_observaciones" == field) {
		displayChange_field_test_color_observaciones(row, status);
	}
	if ("esteropsis" == field) {
		displayChange_field_esteropsis(row, status);
	}
	if ("esteropsis_observaciones" == field) {
		displayChange_field_esteropsis_observaciones(row, status);
	}
	if ("ojo_dominante" == field) {
		displayChange_field_ojo_dominante(row, status);
	}
	if ("rx_final_lo" == field) {
		displayChange_field_rx_final_lo(row, status);
	}
	if ("rx_final_od_esf" == field) {
		displayChange_field_rx_final_od_esf(row, status);
	}
	if ("rx_final_od_cil" == field) {
		displayChange_field_rx_final_od_cil(row, status);
	}
	if ("rx_final_od_eje" == field) {
		displayChange_field_rx_final_od_eje(row, status);
	}
	if ("av_20_13" == field) {
		displayChange_field_av_20_13(row, status);
	}
	if ("rx_final_od_av" == field) {
		displayChange_field_rx_final_od_av(row, status);
	}
	if ("rx_final_od_add" == field) {
		displayChange_field_rx_final_od_add(row, status);
	}
	if ("av_20_14" == field) {
		displayChange_field_av_20_14(row, status);
	}
	if ("rx_final_od_av1" == field) {
		displayChange_field_rx_final_od_av1(row, status);
	}
	if ("dp_od_1" == field) {
		displayChange_field_dp_od_1(row, status);
	}
	if ("av_20_15" == field) {
		displayChange_field_av_20_15(row, status);
	}
	if ("dp_od" == field) {
		displayChange_field_dp_od(row, status);
	}
	if ("rx_final_oi_esf" == field) {
		displayChange_field_rx_final_oi_esf(row, status);
	}
	if ("rx_final_oi_cil" == field) {
		displayChange_field_rx_final_oi_cil(row, status);
	}
	if ("rx_final_oi_eje" == field) {
		displayChange_field_rx_final_oi_eje(row, status);
	}
	if ("av_20_16" == field) {
		displayChange_field_av_20_16(row, status);
	}
	if ("rx_final_oi_av" == field) {
		displayChange_field_rx_final_oi_av(row, status);
	}
	if ("rx_final_oi_add" == field) {
		displayChange_field_rx_final_oi_add(row, status);
	}
	if ("av_20_17" == field) {
		displayChange_field_av_20_17(row, status);
	}
	if ("rx_final_oi_av1" == field) {
		displayChange_field_rx_final_oi_av1(row, status);
	}
	if ("dp_oi_1" == field) {
		displayChange_field_dp_oi_1(row, status);
	}
	if ("av_20_18" == field) {
		displayChange_field_av_20_18(row, status);
	}
	if ("dp_oi" == field) {
		displayChange_field_dp_oi(row, status);
	}
	if ("rx_final_lc" == field) {
		displayChange_field_rx_final_lc(row, status);
	}
	if ("rx_lc_od_esf" == field) {
		displayChange_field_rx_lc_od_esf(row, status);
	}
	if ("rx_lc_od_cil" == field) {
		displayChange_field_rx_lc_od_cil(row, status);
	}
	if ("rx_lc_od_eje" == field) {
		displayChange_field_rx_lc_od_eje(row, status);
	}
	if ("rx_lc_od_tipolente" == field) {
		displayChange_field_rx_lc_od_tipolente(row, status);
	}
	if ("rx_lc_oi_esf" == field) {
		displayChange_field_rx_lc_oi_esf(row, status);
	}
	if ("rx_lc_oi_cil" == field) {
		displayChange_field_rx_lc_oi_cil(row, status);
	}
	if ("rx_lc_oi_eje" == field) {
		displayChange_field_rx_lc_oi_eje(row, status);
	}
	if ("rx_lc_oi_tipolente" == field) {
		displayChange_field_rx_lc_oi_tipolente(row, status);
	}
	if ("diagnosticos_label" == field) {
		displayChange_field_diagnosticos_label(row, status);
	}
	if ("cod_cie10" == field) {
		displayChange_field_cod_cie10(row, status);
	}
	if ("enf_cie10" == field) {
		displayChange_field_enf_cie10(row, status);
	}
	if ("tipo_diagnostico" == field) {
		displayChange_field_tipo_diagnostico(row, status);
	}
	if ("comentarios" == field) {
		displayChange_field_comentarios(row, status);
	}
	if ("bot_terapps" == field) {
		displayChange_field_bot_terapps(row, status);
	}
	if ("detalle_diagnostico" == field) {
		displayChange_field_detalle_diagnostico(row, status);
	}
	if ("observaciones" == field) {
		displayChange_field_observaciones(row, status);
	}
	if ("recomendaciones" == field) {
		displayChange_field_recomendaciones(row, status);
	}
	if ("fecha_control" == field) {
		displayChange_field_fecha_control(row, status);
	}
}

function displayChange_field_rx_en_uso(row, status) {
}

function displayChange_field_rx_uso_od_esf(row, status) {
}

function displayChange_field_rx_uso_od_cil(row, status) {
}

function displayChange_field_rx_uso_od_eje(row, status) {
}

function displayChange_field_av_20_1(row, status) {
}

function displayChange_field_rx_uso_od_av(row, status) {
}

function displayChange_field_rx_uso_od_add(row, status) {
}

function displayChange_field_av_20_2(row, status) {
}

function displayChange_field_rx_uso_od_av1(row, status) {
}

function displayChange_field_rx_uso_od_tipo_lente(row, status) {
}

function displayChange_field_rx_uso_oi_esf(row, status) {
}

function displayChange_field_rx_uso_oi_cil(row, status) {
}

function displayChange_field_rx_uso_oi_eje(row, status) {
}

function displayChange_field_av_20_3(row, status) {
}

function displayChange_field_rx_uso_oi_av(row, status) {
}

function displayChange_field_rx_uso_oi_add(row, status) {
}

function displayChange_field_av_20_4(row, status) {
}

function displayChange_field_rx_uso_oi_av1(row, status) {
}

function displayChange_field_rx_uso_oi_tipo_lente(row, status) {
}

function displayChange_field_rx_uso_observaciones(row, status) {
}

function displayChange_field_av_sin_rx(row, status) {
}

function displayChange_field_av_20_5(row, status) {
}

function displayChange_field_av_sinrx_od_vl(row, status) {
}

function displayChange_field_av_20_6(row, status) {
}

function displayChange_field_av_sinrx_od_vp(row, status) {
}

function displayChange_field_av_20_7(row, status) {
}

function displayChange_field_av_sinrx_od_ph(row, status) {
}

function displayChange_field_av_sinrx_od_examen_externo(row, status) {
}

function displayChange_field_av_20_8(row, status) {
}

function displayChange_field_av_sinrx_oi_vl(row, status) {
}

function displayChange_field_av_20_9(row, status) {
}

function displayChange_field_av_sinrx_oi_vp(row, status) {
}

function displayChange_field_av_20_10(row, status) {
}

function displayChange_field_av_sinrx_oi_ph(row, status) {
}

function displayChange_field_av_sinrx_oi_examen_externo(row, status) {
}

function displayChange_field_av_sinrx_observaciones(row, status) {
}

function displayChange_field_motilidad_ocular(row, status) {
}

function displayChange_field_moti_ocular_ct_vl(row, status) {
}

function displayChange_field_moti_ocular_ct_vp(row, status) {
}

function displayChange_field_moti_ocular_ppc_or(row, status) {
}

function displayChange_field_moti_ocular_ppc_fr(row, status) {
}

function displayChange_field_moti_ocular_ppc_luz(row, status) {
}

function displayChange_field_ducciones_od(row, status) {
}

function displayChange_field_ducciones_oi(row, status) {
}

function displayChange_field_versiones(row, status) {
}

function displayChange_field_queratometria(row, status) {
}

function displayChange_field_oftalmoscopia(row, status) {
}

function displayChange_field_queratometria_od(row, status) {
}

function displayChange_field_queratometria_oi(row, status) {
}

function displayChange_field_oftalmoscopia_od(row, status) {
}

function displayChange_field_oftalmoscopia_oi(row, status) {
}

function displayChange_field_refraccion(row, status) {
}

function displayChange_field_refraccion_od_esf(row, status) {
}

function displayChange_field_refraccion_od_cil(row, status) {
}

function displayChange_field_refraccion_od_eje(row, status) {
}

function displayChange_field_av_20_11(row, status) {
}

function displayChange_field_refraccion_od_av(row, status) {
}

function displayChange_field_refraccion_od_estatica(row, status) {
}

function displayChange_field_refraccion_oi_esf(row, status) {
}

function displayChange_field_refraccion_oi_cil(row, status) {
}

function displayChange_field_refraccion_oi_eje(row, status) {
}

function displayChange_field_av_20_12(row, status) {
}

function displayChange_field_refraccion_oi_av(row, status) {
}

function displayChange_field_refraccion_oi_estatica(row, status) {
}

function displayChange_field_test_color(row, status) {
}

function displayChange_field_test_color_observaciones(row, status) {
}

function displayChange_field_esteropsis(row, status) {
}

function displayChange_field_esteropsis_observaciones(row, status) {
}

function displayChange_field_ojo_dominante(row, status) {
}

function displayChange_field_rx_final_lo(row, status) {
}

function displayChange_field_rx_final_od_esf(row, status) {
}

function displayChange_field_rx_final_od_cil(row, status) {
}

function displayChange_field_rx_final_od_eje(row, status) {
}

function displayChange_field_av_20_13(row, status) {
}

function displayChange_field_rx_final_od_av(row, status) {
}

function displayChange_field_rx_final_od_add(row, status) {
}

function displayChange_field_av_20_14(row, status) {
}

function displayChange_field_rx_final_od_av1(row, status) {
}

function displayChange_field_dp_od_1(row, status) {
}

function displayChange_field_av_20_15(row, status) {
}

function displayChange_field_dp_od(row, status) {
}

function displayChange_field_rx_final_oi_esf(row, status) {
}

function displayChange_field_rx_final_oi_cil(row, status) {
}

function displayChange_field_rx_final_oi_eje(row, status) {
}

function displayChange_field_av_20_16(row, status) {
}

function displayChange_field_rx_final_oi_av(row, status) {
}

function displayChange_field_rx_final_oi_add(row, status) {
}

function displayChange_field_av_20_17(row, status) {
}

function displayChange_field_rx_final_oi_av1(row, status) {
}

function displayChange_field_dp_oi_1(row, status) {
}

function displayChange_field_av_20_18(row, status) {
}

function displayChange_field_dp_oi(row, status) {
}

function displayChange_field_rx_final_lc(row, status) {
}

function displayChange_field_rx_lc_od_esf(row, status) {
}

function displayChange_field_rx_lc_od_cil(row, status) {
}

function displayChange_field_rx_lc_od_eje(row, status) {
}

function displayChange_field_rx_lc_od_tipolente(row, status) {
}

function displayChange_field_rx_lc_oi_esf(row, status) {
}

function displayChange_field_rx_lc_oi_cil(row, status) {
}

function displayChange_field_rx_lc_oi_eje(row, status) {
}

function displayChange_field_rx_lc_oi_tipolente(row, status) {
}

function displayChange_field_diagnosticos_label(row, status) {
}

function displayChange_field_cod_cie10(row, status) {
}

function displayChange_field_enf_cie10(row, status) {
}

function displayChange_field_tipo_diagnostico(row, status) {
}

function displayChange_field_comentarios(row, status) {
}

function displayChange_field_bot_terapps(row, status) {
}

function displayChange_field_detalle_diagnostico(row, status) {
	if ("on" == status && typeof $("#nmsc_iframe_liga_gs_form_diagnostico")[0].contentWindow.scRecreateSelect2 === "function") {
		$("#nmsc_iframe_liga_gs_form_diagnostico")[0].contentWindow.scRecreateSelect2();
	}
}

function displayChange_field_observaciones(row, status) {
}

function displayChange_field_recomendaciones(row, status) {
}

function displayChange_field_fecha_control(row, status) {
}

function scRecreateSelect2() {
}
function scResetPagesDisplay() {
	$(".sc-form-page").show();
}

function scHidePage(pageNo) {
	$("#id_gs_form_consulta_optometria_form" + pageNo).hide();
}

function scCheckNoPageSelected() {
	if (!$(".sc-form-page").filter(".scTabActive").filter(":visible").length) {
		var inactiveTabs = $(".sc-form-page").filter(".scTabInactive").filter(":visible");
		if (inactiveTabs.length) {
			var tabNo = $(inactiveTabs[0]).attr("id").substr(35);
		}
	}
}
var sc_jq_calendar_value = {};

function scJQCalendarAdd(iSeqRow) {
  $("#id_sc_field_fecha_control" + iSeqRow).datepicker({
    beforeShow: function(input, inst) {
      var $oField = $(this),
          aParts  = $oField.val().split(" "),
          sTime   = "";
      sc_jq_calendar_value["#id_sc_field_fecha_control" + iSeqRow] = $oField.val();
    },
    onClose: function(dateText, inst) {
      do_ajax_gs_form_consulta_optometria_validate_fecha_control(iSeqRow);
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
    dateFormat: "<?php echo $this->jqueryCalendarDtFormat("" . str_replace(array('/', 'aaaa', $_SESSION['scriptcase']['reg_conf']['date_sep']), array('', 'yyyy', ''), $this->field_config['fecha_control']['date_format']) . "", "" . $_SESSION['scriptcase']['reg_conf']['date_sep'] . ""); ?>",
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
                         $(t).html("<a href=\"javascript:nm_mostra_doc('0', '"+rs2+"', 'gs_form_consulta_optometria')\">"+$('#id_read_on_'+field+iSeqRow).text()+"</a>");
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

