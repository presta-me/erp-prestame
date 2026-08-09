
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
  scEventControl_data["doc_soporte_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["fecha_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["subcentro_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["prov_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["factura_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["producto_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["undid_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cant_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["vlr_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["iva_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["retefuente_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["reteica_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["reteiva_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["total_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["idmaestro_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["sede_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["grupo_art_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["obs_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["doc_soporte_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["doc_soporte_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["fecha_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["fecha_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["subcentro_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["subcentro_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["prov_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["prov_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["factura_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["factura_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["producto_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["producto_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["undid_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["undid_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cant_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cant_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["vlr_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["vlr_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["iva_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["iva_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["retefuente_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["retefuente_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["reteica_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["reteica_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["reteiva_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["reteiva_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["total_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["total_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["idmaestro_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["idmaestro_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["sede_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["sede_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["grupo_art_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["grupo_art_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["obs_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["obs_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["prov_" + iSeqRow]["autocomp"]) {
    return true;
  }
  if (scEventControl_data["producto_" + iSeqRow]["autocomp"]) {
    return true;
  }
  return false;
} // scEventControl_active

function scEventControl_active_all() {
  for (var i = 1; i < iAjaxNewLine; i++) {
    if (scEventControl_active(i)) {
      return true;
    }
  }
  return false;
} // scEventControl_active

function scEventControl_onFocus(oField, iSeq) {
  var fieldId, fieldName;
  fieldId = $(oField).attr("id");
  fieldName = fieldId.substr(12);
  scEventControl_data[fieldName]["blur"] = true;
  if ("subcentro_" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("undid_" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("producto_" + iSeq == fieldName) {
    scEventControl_data[fieldName]["change"]   = true;
    scEventControl_data[fieldName]["original"] = $(oField).val();
    scEventControl_data[fieldName]["calculated"] = $(oField).val();
    return;
  }
  if ("subcentro_" + iSeq == fieldName) {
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
  $('#id_sc_field_id_' + iSeqRow).bind('change', function() { sc_form__tmp_det_causa_egr_id__onchange(this, iSeqRow) });
  $('#id_sc_field_idmaestro_' + iSeqRow).bind('blur', function() { sc_form__tmp_det_causa_egr_idmaestro__onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_form__tmp_det_causa_egr_idmaestro__onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_form__tmp_det_causa_egr_idmaestro__onfocus(this, iSeqRow) });
  $('#id_sc_field_fecha_' + iSeqRow).bind('blur', function() { sc_form__tmp_det_causa_egr_fecha__onblur(this, iSeqRow) })
                                    .bind('change', function() { sc_form__tmp_det_causa_egr_fecha__onchange(this, iSeqRow) })
                                    .bind('focus', function() { sc_form__tmp_det_causa_egr_fecha__onfocus(this, iSeqRow) });
  $('#id_sc_field_prov_' + iSeqRow).bind('blur', function() { sc_form__tmp_det_causa_egr_prov__onblur(this, iSeqRow) })
                                   .bind('change', function() { sc_form__tmp_det_causa_egr_prov__onchange(this, iSeqRow) })
                                   .bind('focus', function() { sc_form__tmp_det_causa_egr_prov__onfocus(this, iSeqRow) });
  $('#id_sc_field_factura_' + iSeqRow).bind('blur', function() { sc_form__tmp_det_causa_egr_factura__onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_form__tmp_det_causa_egr_factura__onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_form__tmp_det_causa_egr_factura__onfocus(this, iSeqRow) });
  $('#id_sc_field_producto_' + iSeqRow).bind('blur', function() { sc_form__tmp_det_causa_egr_producto__onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_form__tmp_det_causa_egr_producto__onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_form__tmp_det_causa_egr_producto__onfocus(this, iSeqRow) });
  $('#id_sc_field_cant_' + iSeqRow).bind('blur', function() { sc_form__tmp_det_causa_egr_cant__onblur(this, iSeqRow) })
                                   .bind('change', function() { sc_form__tmp_det_causa_egr_cant__onchange(this, iSeqRow) })
                                   .bind('focus', function() { sc_form__tmp_det_causa_egr_cant__onfocus(this, iSeqRow) });
  $('#id_sc_field_vlr_' + iSeqRow).bind('blur', function() { sc_form__tmp_det_causa_egr_vlr__onblur(this, iSeqRow) })
                                  .bind('change', function() { sc_form__tmp_det_causa_egr_vlr__onchange(this, iSeqRow) })
                                  .bind('focus', function() { sc_form__tmp_det_causa_egr_vlr__onfocus(this, iSeqRow) });
  $('#id_sc_field_total_' + iSeqRow).bind('blur', function() { sc_form__tmp_det_causa_egr_total__onblur(this, iSeqRow) })
                                    .bind('change', function() { sc_form__tmp_det_causa_egr_total__onchange(this, iSeqRow) })
                                    .bind('focus', function() { sc_form__tmp_det_causa_egr_total__onfocus(this, iSeqRow) });
  $('#id_sc_field_iva_' + iSeqRow).bind('blur', function() { sc_form__tmp_det_causa_egr_iva__onblur(this, iSeqRow) })
                                  .bind('change', function() { sc_form__tmp_det_causa_egr_iva__onchange(this, iSeqRow) })
                                  .bind('focus', function() { sc_form__tmp_det_causa_egr_iva__onfocus(this, iSeqRow) });
  $('#id_sc_field_retefuente_' + iSeqRow).bind('blur', function() { sc_form__tmp_det_causa_egr_retefuente__onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_form__tmp_det_causa_egr_retefuente__onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_form__tmp_det_causa_egr_retefuente__onfocus(this, iSeqRow) });
  $('#id_sc_field_reteica_' + iSeqRow).bind('blur', function() { sc_form__tmp_det_causa_egr_reteica__onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_form__tmp_det_causa_egr_reteica__onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_form__tmp_det_causa_egr_reteica__onfocus(this, iSeqRow) });
  $('#id_sc_field_reteiva_' + iSeqRow).bind('blur', function() { sc_form__tmp_det_causa_egr_reteiva__onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_form__tmp_det_causa_egr_reteiva__onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_form__tmp_det_causa_egr_reteiva__onfocus(this, iSeqRow) });
  $('#id_sc_field_subcentro_' + iSeqRow).bind('blur', function() { sc_form__tmp_det_causa_egr_subcentro__onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_form__tmp_det_causa_egr_subcentro__onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_form__tmp_det_causa_egr_subcentro__onfocus(this, iSeqRow) });
  $('#id_sc_field_sede_' + iSeqRow).bind('blur', function() { sc_form__tmp_det_causa_egr_sede__onblur(this, iSeqRow) })
                                   .bind('change', function() { sc_form__tmp_det_causa_egr_sede__onchange(this, iSeqRow) })
                                   .bind('focus', function() { sc_form__tmp_det_causa_egr_sede__onfocus(this, iSeqRow) });
  $('#id_sc_field_grupo_art_' + iSeqRow).bind('blur', function() { sc_form__tmp_det_causa_egr_grupo_art__onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_form__tmp_det_causa_egr_grupo_art__onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_form__tmp_det_causa_egr_grupo_art__onfocus(this, iSeqRow) });
  $('#id_sc_field_doc_soporte_' + iSeqRow).bind('blur', function() { sc_form__tmp_det_causa_egr_doc_soporte__onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_form__tmp_det_causa_egr_doc_soporte__onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_form__tmp_det_causa_egr_doc_soporte__onfocus(this, iSeqRow) });
  $('#id_sc_field_undid_' + iSeqRow).bind('blur', function() { sc_form__tmp_det_causa_egr_undid__onblur(this, iSeqRow) })
                                    .bind('change', function() { sc_form__tmp_det_causa_egr_undid__onchange(this, iSeqRow) })
                                    .bind('focus', function() { sc_form__tmp_det_causa_egr_undid__onfocus(this, iSeqRow) });
  $('#id_sc_field_obs_' + iSeqRow).bind('blur', function() { sc_form__tmp_det_causa_egr_obs__onblur(this, iSeqRow) })
                                  .bind('change', function() { sc_form__tmp_det_causa_egr_obs__onchange(this, iSeqRow) })
                                  .bind('focus', function() { sc_form__tmp_det_causa_egr_obs__onfocus(this, iSeqRow) });
  $('.sc-ui-checkbox-doc_soporte_' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
} // scJQEventsAdd

function sc_form__tmp_det_causa_egr_id__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form__tmp_det_causa_egr_idmaestro__onblur(oThis, iSeqRow) {
  do_ajax_form__tmp_det_causa_egr_validate_idmaestro_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form__tmp_det_causa_egr_idmaestro__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  nm_check_insert(iSeqRow);
}

function sc_form__tmp_det_causa_egr_idmaestro__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form__tmp_det_causa_egr_fecha__onblur(oThis, iSeqRow) {
  do_ajax_form__tmp_det_causa_egr_validate_fecha_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form__tmp_det_causa_egr_fecha__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  nm_check_insert(iSeqRow);
}

function sc_form__tmp_det_causa_egr_fecha__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form__tmp_det_causa_egr_prov__onblur(oThis, iSeqRow) {
  do_ajax_form__tmp_det_causa_egr_validate_prov_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form__tmp_det_causa_egr_prov__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  nm_check_insert(iSeqRow);
}

function sc_form__tmp_det_causa_egr_prov__onfocus(oThis, iSeqRow) {
  scCssFocus(oThis, iSeqRow);
}

function sc_form__tmp_det_causa_egr_factura__onblur(oThis, iSeqRow) {
  do_ajax_form__tmp_det_causa_egr_validate_factura_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form__tmp_det_causa_egr_factura__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  nm_check_insert(iSeqRow);
}

function sc_form__tmp_det_causa_egr_factura__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form__tmp_det_causa_egr_producto__onblur(oThis, iSeqRow) {
  do_ajax_form__tmp_det_causa_egr_validate_producto_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form__tmp_det_causa_egr_producto__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_form__tmp_det_causa_egr_event_producto__onchange(iSeqRow);
  nm_check_insert(iSeqRow);
}

function sc_form__tmp_det_causa_egr_producto__onfocus(oThis, iSeqRow) {
  scCssFocus(oThis, iSeqRow);
}

function sc_form__tmp_det_causa_egr_cant__onblur(oThis, iSeqRow) {
  do_ajax_form__tmp_det_causa_egr_validate_cant_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form__tmp_det_causa_egr_cant__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  nm_check_insert(iSeqRow);
}

function sc_form__tmp_det_causa_egr_cant__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form__tmp_det_causa_egr_vlr__onblur(oThis, iSeqRow) {
  do_ajax_form__tmp_det_causa_egr_validate_vlr_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form__tmp_det_causa_egr_vlr__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  nm_check_insert(iSeqRow);
}

function sc_form__tmp_det_causa_egr_vlr__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form__tmp_det_causa_egr_total__onblur(oThis, iSeqRow) {
  do_ajax_form__tmp_det_causa_egr_validate_total_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form__tmp_det_causa_egr_total__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  nm_check_insert(iSeqRow);
}

function sc_form__tmp_det_causa_egr_total__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form__tmp_det_causa_egr_iva__onblur(oThis, iSeqRow) {
  do_ajax_form__tmp_det_causa_egr_validate_iva_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form__tmp_det_causa_egr_iva__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  nm_check_insert(iSeqRow);
}

function sc_form__tmp_det_causa_egr_iva__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form__tmp_det_causa_egr_retefuente__onblur(oThis, iSeqRow) {
  do_ajax_form__tmp_det_causa_egr_validate_retefuente_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form__tmp_det_causa_egr_retefuente__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  nm_check_insert(iSeqRow);
}

function sc_form__tmp_det_causa_egr_retefuente__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form__tmp_det_causa_egr_reteica__onblur(oThis, iSeqRow) {
  do_ajax_form__tmp_det_causa_egr_validate_reteica_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form__tmp_det_causa_egr_reteica__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  nm_check_insert(iSeqRow);
}

function sc_form__tmp_det_causa_egr_reteica__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form__tmp_det_causa_egr_reteiva__onblur(oThis, iSeqRow) {
  do_ajax_form__tmp_det_causa_egr_validate_reteiva_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form__tmp_det_causa_egr_reteiva__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  nm_check_insert(iSeqRow);
}

function sc_form__tmp_det_causa_egr_reteiva__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form__tmp_det_causa_egr_subcentro__onblur(oThis, iSeqRow) {
  do_ajax_form__tmp_det_causa_egr_validate_subcentro_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form__tmp_det_causa_egr_subcentro__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_form__tmp_det_causa_egr_event_subcentro__onchange(iSeqRow);
  nm_check_insert(iSeqRow);
}

function sc_form__tmp_det_causa_egr_subcentro__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form__tmp_det_causa_egr_sede__onblur(oThis, iSeqRow) {
  do_ajax_form__tmp_det_causa_egr_validate_sede_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form__tmp_det_causa_egr_sede__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  nm_check_insert(iSeqRow);
}

function sc_form__tmp_det_causa_egr_sede__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form__tmp_det_causa_egr_grupo_art__onblur(oThis, iSeqRow) {
  do_ajax_form__tmp_det_causa_egr_validate_grupo_art_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form__tmp_det_causa_egr_grupo_art__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  nm_check_insert(iSeqRow);
}

function sc_form__tmp_det_causa_egr_grupo_art__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form__tmp_det_causa_egr_doc_soporte__onblur(oThis, iSeqRow) {
  do_ajax_form__tmp_det_causa_egr_validate_doc_soporte_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form__tmp_det_causa_egr_doc_soporte__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  nm_check_insert(iSeqRow);
}

function sc_form__tmp_det_causa_egr_doc_soporte__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form__tmp_det_causa_egr_undid__onblur(oThis, iSeqRow) {
  do_ajax_form__tmp_det_causa_egr_validate_undid_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form__tmp_det_causa_egr_undid__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  nm_check_insert(iSeqRow);
}

function sc_form__tmp_det_causa_egr_undid__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form__tmp_det_causa_egr_obs__onblur(oThis, iSeqRow) {
  do_ajax_form__tmp_det_causa_egr_validate_obs_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form__tmp_det_causa_egr_obs__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  nm_check_insert(iSeqRow);
}

function sc_form__tmp_det_causa_egr_obs__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function displayChange_block(block, status) {
	if ("0" == block) {
		displayChange_block_0(status);
	}
}

function displayChange_block_0(status) {
	displayChange_field("doc_soporte_", "", status);
	displayChange_field("fecha_", "", status);
	displayChange_field("subcentro_", "", status);
	displayChange_field("prov_", "", status);
	displayChange_field("factura_", "", status);
	displayChange_field("producto_", "", status);
	displayChange_field("undid_", "", status);
	displayChange_field("cant_", "", status);
	displayChange_field("vlr_", "", status);
	displayChange_field("iva_", "", status);
	displayChange_field("retefuente_", "", status);
	displayChange_field("reteica_", "", status);
	displayChange_field("reteiva_", "", status);
	displayChange_field("total_", "", status);
	displayChange_field("idmaestro_", "", status);
	displayChange_field("sede_", "", status);
	displayChange_field("grupo_art_", "", status);
	displayChange_field("obs_", "", status);
}

function displayChange_row(row, status) {
	displayChange_field_doc_soporte_(row, status);
	displayChange_field_fecha_(row, status);
	displayChange_field_subcentro_(row, status);
	displayChange_field_prov_(row, status);
	displayChange_field_factura_(row, status);
	displayChange_field_producto_(row, status);
	displayChange_field_undid_(row, status);
	displayChange_field_cant_(row, status);
	displayChange_field_vlr_(row, status);
	displayChange_field_iva_(row, status);
	displayChange_field_retefuente_(row, status);
	displayChange_field_reteica_(row, status);
	displayChange_field_reteiva_(row, status);
	displayChange_field_total_(row, status);
	displayChange_field_idmaestro_(row, status);
	displayChange_field_sede_(row, status);
	displayChange_field_grupo_art_(row, status);
	displayChange_field_obs_(row, status);
}

function displayChange_field(field, row, status) {
	if ("doc_soporte_" == field) {
		displayChange_field_doc_soporte_(row, status);
	}
	if ("fecha_" == field) {
		displayChange_field_fecha_(row, status);
	}
	if ("subcentro_" == field) {
		displayChange_field_subcentro_(row, status);
	}
	if ("prov_" == field) {
		displayChange_field_prov_(row, status);
	}
	if ("factura_" == field) {
		displayChange_field_factura_(row, status);
	}
	if ("producto_" == field) {
		displayChange_field_producto_(row, status);
	}
	if ("undid_" == field) {
		displayChange_field_undid_(row, status);
	}
	if ("cant_" == field) {
		displayChange_field_cant_(row, status);
	}
	if ("vlr_" == field) {
		displayChange_field_vlr_(row, status);
	}
	if ("iva_" == field) {
		displayChange_field_iva_(row, status);
	}
	if ("retefuente_" == field) {
		displayChange_field_retefuente_(row, status);
	}
	if ("reteica_" == field) {
		displayChange_field_reteica_(row, status);
	}
	if ("reteiva_" == field) {
		displayChange_field_reteiva_(row, status);
	}
	if ("total_" == field) {
		displayChange_field_total_(row, status);
	}
	if ("idmaestro_" == field) {
		displayChange_field_idmaestro_(row, status);
	}
	if ("sede_" == field) {
		displayChange_field_sede_(row, status);
	}
	if ("grupo_art_" == field) {
		displayChange_field_grupo_art_(row, status);
	}
	if ("obs_" == field) {
		displayChange_field_obs_(row, status);
	}
}

function displayChange_field_doc_soporte_(row, status) {
}

function displayChange_field_fecha_(row, status) {
}

function displayChange_field_subcentro_(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_subcentro___obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_subcentro_" + row).select2("destroy");
		}
		scJQSelect2Add(row, "subcentro_");
	}
}

function displayChange_field_prov_(row, status) {
}

function displayChange_field_factura_(row, status) {
}

function displayChange_field_producto_(row, status) {
}

function displayChange_field_undid_(row, status) {
}

function displayChange_field_cant_(row, status) {
}

function displayChange_field_vlr_(row, status) {
}

function displayChange_field_iva_(row, status) {
}

function displayChange_field_retefuente_(row, status) {
}

function displayChange_field_reteica_(row, status) {
}

function displayChange_field_reteiva_(row, status) {
}

function displayChange_field_total_(row, status) {
}

function displayChange_field_idmaestro_(row, status) {
}

function displayChange_field_sede_(row, status) {
}

function displayChange_field_grupo_art_(row, status) {
}

function displayChange_field_obs_(row, status) {
}

function scRecreateSelect2() {
	displayChange_field_subcentro_("all", "on");
}
function scResetPagesDisplay() {
	$(".sc-form-page").show();
}

function scHidePage(pageNo) {
	$("#id_form__tmp_det_causa_egr_form" + pageNo).hide();
}

function scCheckNoPageSelected() {
	if (!$(".sc-form-page").filter(".scTabActive").filter(":visible").length) {
		var inactiveTabs = $(".sc-form-page").filter(".scTabInactive").filter(":visible");
		if (inactiveTabs.length) {
			var tabNo = $(inactiveTabs[0]).attr("id").substr(31);
		}
	}
}
<?php

$formWidthCorrection = '';
if (false !== strpos($this->Ini->form_table_width, 'calc')) {
	$formWidthCalc = substr($this->Ini->form_table_width, strpos($this->Ini->form_table_width, '(') + 1);
	$formWidthCalc = substr($formWidthCalc, 0, strpos($formWidthCalc, ')'));
	$formWidthParts = explode(' ', $formWidthCalc);
	if (3 == count($formWidthParts) && 'px' == substr($formWidthParts[2], -2)) {
		$formWidthParts[2] = substr($formWidthParts[2], 0, -2) / 2;
		$formWidthCorrection = $formWidthParts[1] . ' ' . $formWidthParts[2];
	}
}

?>

$(window).scroll(function() {
	scSetFixedHeaders();
});

var rerunHeaderDisplay = 1;

function scSetFixedHeaders(forceDisplay) {
	if (null == forceDisplay) {
		forceDisplay = false;
	}
	var divScroll, formHeaders, headerPlaceholder;
	formHeaders = scGetHeaderRow();
	headerPlaceholder = $("#sc-id-fixedheaders-placeholder");
	if (!formHeaders) {
		headerPlaceholder.hide();
	}
	else {
		if (scIsHeaderVisible(formHeaders)) {
			headerPlaceholder.hide();
		}
		else {
			if (!headerPlaceholder.filter(":visible").length || forceDisplay) {
				scSetFixedHeadersContents(formHeaders, headerPlaceholder);
				scSetFixedHeadersSize(formHeaders);
				headerPlaceholder.show();
			}
			scSetFixedHeadersPosition(formHeaders, headerPlaceholder);
			if (0 < rerunHeaderDisplay) {
				rerunHeaderDisplay--;
				setTimeout(function() {
					scSetFixedHeadersContents(formHeaders, headerPlaceholder);
					scSetFixedHeadersSize(formHeaders);
					headerPlaceholder.show();
					scSetFixedHeadersPosition(formHeaders, headerPlaceholder);
				}, 5);
			}
		}
	}
}

function scSetFixedHeadersPosition(formHeaders, headerPlaceholder) {
	if (formHeaders) {
		headerPlaceholder.css({"top": 0<?php echo $formWidthCorrection ?>, "left": (Math.floor(formHeaders.offset().left) - $(document).scrollLeft()<?php echo $formWidthCorrection ?>) + "px"});
	}
}

function scIsHeaderVisible(formHeaders) {
	if (typeof(scIsHeaderVisibleMobile) === typeof(function(){})) { return scIsHeaderVisibleMobile(formHeaders); }
	return formHeaders.offset().top > $(document).scrollTop();
}

function scGetHeaderRow() {
	var formHeaders = $(".sc-ui-header-row").filter(":visible");
	if (!formHeaders.length) {
		formHeaders = false;
	}
	return formHeaders;
}

function scSetFixedHeadersContents(formHeaders, headerPlaceholder) {
	var i, htmlContent;
	htmlContent = "<table id=\"sc-id-fixed-headers\" class=\"scFormTable\">";
	for (i = 0; i < formHeaders.length; i++) {
		htmlContent += "<tr class=\"scFormLabelOddMult\" id=\"sc-id-headers-row-" + i + "\">" + $(formHeaders[i]).html() + "</tr>";
	}
	htmlContent += "</table>";
	headerPlaceholder.html(htmlContent);
}

function scSetFixedHeadersSize(formHeaders) {
	var i, j, headerColumns, formColumns, cellHeight, cellWidth, tableOriginal, tableHeaders;
	tableOriginal = $("#hidden_bloco_0");
	tableHeaders = document.getElementById("sc-id-fixed-headers");
	$(tableHeaders).css("width", $(tableOriginal).outerWidth());
	for (i = 0; i < formHeaders.length; i++) {
		headerColumns = $("#sc-id-fixed-headers-row-" + i).find("td");
		formColumns = $(formHeaders[i]).find("td");
		for (j = 0; j < formColumns.length; j++) {
			if (window.getComputedStyle(formColumns[j])) {
				cellWidth = window.getComputedStyle(formColumns[j]).width;
				cellHeight = window.getComputedStyle(formColumns[j]).height;
			}
			else {
				cellWidth = $(formColumns[j]).width() + "px";
				cellHeight = $(formColumns[j]).height() + "px";
			}
			$(headerColumns[j]).css({
				"width": cellWidth,
				"height": cellHeight
			});
		}
	}
}
var sc_jq_calendar_value = {};

function scJQCalendarAdd(iSeqRow) {
  $("#id_sc_field_fecha_" + iSeqRow).datepicker({
    beforeShow: function(input, inst) {
      var $oField = $(this),
          aParts  = $oField.val().split(" "),
          sTime   = "";
      sc_jq_calendar_value["#id_sc_field_fecha_" + iSeqRow] = $oField.val();
    },
    onClose: function(dateText, inst) {
      setTimeout(function() { do_ajax_form__tmp_det_causa_egr_validate_fecha_(iSeqRow); }, 200);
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
    dateFormat: "<?php echo $this->jqueryCalendarDtFormat("" . str_replace(array('/', 'aaaa', $_SESSION['scriptcase']['reg_conf']['date_sep']), array('', 'yyyy', ''), $this->field_config['fecha_']['date_format']) . "", "" . $_SESSION['scriptcase']['reg_conf']['date_sep'] . ""); ?>",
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
                         $(t).html("<a href=\"javascript:nm_mostra_doc('0', '"+rs2+"', 'form__tmp_det_causa_egr')\">"+$('#id_read_on_'+field+iSeqRow).text()+"</a>");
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
});

function scJQSelect2Add(seqRow, specificField) {
  if (null == specificField || "subcentro_" == specificField) {
    scJQSelect2Add_subcentro_(seqRow);
  }
} // scJQSelect2Add

function scJQSelect2Add_subcentro_(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_subcentro__obj" : "#id_sc_field_subcentro_" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_subcentro__obj',
      dropdownCssClass: 'css_subcentro__obj',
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
  setTimeout(function () { if ('function' == typeof displayChange_field_subcentro_) { displayChange_field_subcentro_(iLine, "on"); } }, 150);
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

