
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

  if (false == scSetFocusOnField($oField) && $("#id_ac_" + sField).length > 0) {
    if (false == scSetFocusOnField($("#id_ac_" + sField))) {
      setTimeout(function() { scSetFocusOnField($("#id_ac_" + sField)); }, 500);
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
  scEventControl_data["id_curso" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["tipopregunta" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["pregunta_no" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["texto" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["respuesta" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["opcion_1" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["opcion_2" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["opcion_3" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["opcion_4" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["prueba" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["check_1" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["check_2" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["check_3" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["check_4" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["resredac" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["id_curso" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["id_curso" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["tipopregunta" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tipopregunta" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["pregunta_no" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["pregunta_no" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["texto" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["texto" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["respuesta" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["respuesta" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["opcion_1" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["opcion_1" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["opcion_2" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["opcion_2" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["opcion_3" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["opcion_3" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["opcion_4" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["opcion_4" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["prueba" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["prueba" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["check_1" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["check_1" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["check_2" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["check_2" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["check_3" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["check_3" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["check_4" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["check_4" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["resredac" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["resredac" + iSeqRow]["change"]) {
    return true;
  }
  return false;
} // scEventControl_active

function scEventControl_onFocus(oField, iSeq) {
  var fieldId, fieldName;
  fieldId = $(oField).attr("id");
  fieldName = fieldId.substr(12);
  scEventControl_data[fieldName]["blur"] = true;
  if ("tipopregunta" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  scEventControl_data[fieldName]["change"] = false;
} // scEventControl_onFocus

function scEventControl_onBlur(sFieldName) {
  scEventControl_data[sFieldName]["blur"] = false;
  if (scEventControl_data[sFieldName]["change"]) {
        if (scEventControl_data[sFieldName]["original"] == $("#id_sc_field_" + sFieldName).val()) {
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
  $('#id_sc_field_id_curso' + iSeqRow).bind('blur', function() { sc_form_evaluacion_id_curso_onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_form_evaluacion_id_curso_onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_evaluacion_id_curso_onfocus(this, iSeqRow) });
  $('#id_sc_field_pregunta_no' + iSeqRow).bind('blur', function() { sc_form_evaluacion_pregunta_no_onblur(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_evaluacion_pregunta_no_onfocus(this, iSeqRow) });
  $('#id_sc_field_texto' + iSeqRow).bind('blur', function() { sc_form_evaluacion_texto_onblur(this, iSeqRow) })
                                   .bind('focus', function() { sc_form_evaluacion_texto_onfocus(this, iSeqRow) });
  $('#id_sc_field_opcion_1' + iSeqRow).bind('blur', function() { sc_form_evaluacion_opcion_1_onblur(this, iSeqRow) })
                                      .bind('click', function() { sc_form_evaluacion_opcion_1_onclick(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_evaluacion_opcion_1_onfocus(this, iSeqRow) });
  $('#id_sc_field_opcion_2' + iSeqRow).bind('blur', function() { sc_form_evaluacion_opcion_2_onblur(this, iSeqRow) })
                                      .bind('click', function() { sc_form_evaluacion_opcion_2_onclick(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_evaluacion_opcion_2_onfocus(this, iSeqRow) });
  $('#id_sc_field_opcion_3' + iSeqRow).bind('blur', function() { sc_form_evaluacion_opcion_3_onblur(this, iSeqRow) })
                                      .bind('click', function() { sc_form_evaluacion_opcion_3_onclick(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_evaluacion_opcion_3_onfocus(this, iSeqRow) });
  $('#id_sc_field_opcion_4' + iSeqRow).bind('blur', function() { sc_form_evaluacion_opcion_4_onblur(this, iSeqRow) })
                                      .bind('click', function() { sc_form_evaluacion_opcion_4_onclick(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_evaluacion_opcion_4_onfocus(this, iSeqRow) });
  $('#id_sc_field_respuesta' + iSeqRow).bind('blur', function() { sc_form_evaluacion_respuesta_onblur(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_evaluacion_respuesta_onfocus(this, iSeqRow) });
  $('#id_sc_field_tipopregunta' + iSeqRow).bind('blur', function() { sc_form_evaluacion_tipopregunta_onblur(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_evaluacion_tipopregunta_onfocus(this, iSeqRow) });
  $('#id_sc_field_check_1' + iSeqRow).bind('blur', function() { sc_form_evaluacion_check_1_onblur(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_evaluacion_check_1_onfocus(this, iSeqRow) });
  $('#id_sc_field_check_2' + iSeqRow).bind('blur', function() { sc_form_evaluacion_check_2_onblur(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_evaluacion_check_2_onfocus(this, iSeqRow) });
  $('#id_sc_field_check_3' + iSeqRow).bind('blur', function() { sc_form_evaluacion_check_3_onblur(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_evaluacion_check_3_onfocus(this, iSeqRow) });
  $('#id_sc_field_check_4' + iSeqRow).bind('blur', function() { sc_form_evaluacion_check_4_onblur(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_evaluacion_check_4_onfocus(this, iSeqRow) });
  $('#id_sc_field_prueba' + iSeqRow).bind('blur', function() { sc_form_evaluacion_prueba_onblur(this, iSeqRow) })
                                    .bind('focus', function() { sc_form_evaluacion_prueba_onfocus(this, iSeqRow) });
  $('#id_sc_field_resredac' + iSeqRow).bind('blur', function() { sc_form_evaluacion_resredac_onblur(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_evaluacion_resredac_onfocus(this, iSeqRow) });
} // scJQEventsAdd

function sc_form_evaluacion_id_curso_onblur(oThis, iSeqRow) {
  do_ajax_form_evaluacion_mob_validate_id_curso();
  scCssBlur(oThis);
}

function sc_form_evaluacion_id_curso_onchange(oThis, iSeqRow) {
  lookup_id_curso();
}

function sc_form_evaluacion_id_curso_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_evaluacion_pregunta_no_onblur(oThis, iSeqRow) {
  do_ajax_form_evaluacion_mob_validate_pregunta_no();
  scCssBlur(oThis);
}

function sc_form_evaluacion_pregunta_no_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_evaluacion_texto_onblur(oThis, iSeqRow) {
  do_ajax_form_evaluacion_mob_validate_texto();
  scCssBlur(oThis);
}

function sc_form_evaluacion_texto_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_evaluacion_opcion_1_onblur(oThis, iSeqRow) {
  do_ajax_form_evaluacion_mob_validate_opcion_1();
  scCssBlur(oThis);
}

function sc_form_evaluacion_opcion_1_onclick(oThis, iSeqRow) {
  sc_opcion_1_onclick();
}

function sc_form_evaluacion_opcion_1_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_evaluacion_opcion_2_onblur(oThis, iSeqRow) {
  do_ajax_form_evaluacion_mob_validate_opcion_2();
  scCssBlur(oThis);
}

function sc_form_evaluacion_opcion_2_onclick(oThis, iSeqRow) {
  sc_opcion_2_onclick();
}

function sc_form_evaluacion_opcion_2_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_evaluacion_opcion_3_onblur(oThis, iSeqRow) {
  do_ajax_form_evaluacion_mob_validate_opcion_3();
  scCssBlur(oThis);
}

function sc_form_evaluacion_opcion_3_onclick(oThis, iSeqRow) {
  sc_opcion_3_onclick();
}

function sc_form_evaluacion_opcion_3_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_evaluacion_opcion_4_onblur(oThis, iSeqRow) {
  do_ajax_form_evaluacion_mob_validate_opcion_4();
  scCssBlur(oThis);
}

function sc_form_evaluacion_opcion_4_onclick(oThis, iSeqRow) {
  sc_opcion_4_onclick();
}

function sc_form_evaluacion_opcion_4_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_evaluacion_respuesta_onblur(oThis, iSeqRow) {
  do_ajax_form_evaluacion_mob_validate_respuesta();
  scCssBlur(oThis);
}

function sc_form_evaluacion_respuesta_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_evaluacion_tipopregunta_onblur(oThis, iSeqRow) {
  do_ajax_form_evaluacion_mob_validate_tipopregunta();
  scCssBlur(oThis);
}

function sc_form_evaluacion_tipopregunta_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_evaluacion_check_1_onblur(oThis, iSeqRow) {
  do_ajax_form_evaluacion_mob_validate_check_1();
  scCssBlur(oThis);
}

function sc_form_evaluacion_check_1_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_evaluacion_check_2_onblur(oThis, iSeqRow) {
  do_ajax_form_evaluacion_mob_validate_check_2();
  scCssBlur(oThis);
}

function sc_form_evaluacion_check_2_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_evaluacion_check_3_onblur(oThis, iSeqRow) {
  do_ajax_form_evaluacion_mob_validate_check_3();
  scCssBlur(oThis);
}

function sc_form_evaluacion_check_3_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_evaluacion_check_4_onblur(oThis, iSeqRow) {
  do_ajax_form_evaluacion_mob_validate_check_4();
  scCssBlur(oThis);
}

function sc_form_evaluacion_check_4_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_evaluacion_prueba_onblur(oThis, iSeqRow) {
  do_ajax_form_evaluacion_mob_validate_prueba();
  scCssBlur(oThis);
}

function sc_form_evaluacion_prueba_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_evaluacion_resredac_onblur(oThis, iSeqRow) {
  do_ajax_form_evaluacion_mob_validate_resredac();
  scCssBlur(oThis);
}

function sc_form_evaluacion_resredac_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function scResetPagesDisplay() {
        $(".sc-form-page").show();
}

function scHidePage(pageNo) {
        $("#id_form_evaluacion_mob_form" + pageNo).hide();
}

function scCheckNoPageSelected() {
        if (!$(".sc-form-page").filter(".scTabActive").filter(":visible").length) {
                var inactiveTabs = $(".sc-form-page").filter(".scTabInactive").filter(":visible");
                if (inactiveTabs.length) {
                        var tabNo = $(inactiveTabs[0]).attr("id").substr(27);
                }
        }
}
function scJQUploadAdd(iSeqRow) {
} // scJQUploadAdd


function scJQElementsAdd(iLine) {
  scJQEventsAdd(iLine);
  scEventControl_init(iLine);
  scJQUploadAdd(iLine);
} // scJQElementsAdd

var scBtnGrpStatus = {};
function scBtnGrpShow(sGroup) {
  var btnPos = $('#sc_btgp_btn_' + sGroup).offset();
  scBtnGrpStatus[sGroup] = 'open';
  $('#sc_btgp_btn_' + sGroup).mouseout(function() {
    scBtnGrpStatus[sGroup] = '';
    setTimeout(function() {
      scBtnGrpHide(sGroup);
    }, 1000);
  }).mouseover(function() {
    scBtnGrpStatus[sGroup] = 'over';
  });
  $('#sc_btgp_div_' + sGroup + ' span a').click(function() {
    scBtnGrpStatus[sGroup] = 'out';
    scBtnGrpHide(sGroup);
  });
  $('#sc_btgp_div_' + sGroup).css({
    'left': btnPos.left
  })
  .mouseover(function() {
    scBtnGrpStatus[sGroup] = 'over';
  })
  .mouseleave(function() {
    scBtnGrpStatus[sGroup] = 'out';
    setTimeout(function() {
      scBtnGrpHide(sGroup);
    }, 1000);
  })
  .show('fast');
}
function scBtnGrpHide(sGroup) {
  if ('over' != scBtnGrpStatus[sGroup]) {
    $('#sc_btgp_div_' + sGroup).hide('fast');
  }
}
