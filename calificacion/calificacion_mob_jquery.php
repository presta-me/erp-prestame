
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
  scEventControl_data["pregunta_no" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["texto" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["resp_est" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["calif" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["tipopregunta" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["autor" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["evalnum" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["id_curso" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["id_curso" + iSeqRow]["change"]) {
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
  if (scEventControl_data["resp_est" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["resp_est" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["calif" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["calif" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["tipopregunta" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tipopregunta" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["autor" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["autor" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["evalnum" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["evalnum" + iSeqRow]["change"]) {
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
  $('#id_sc_field_id_curso' + iSeqRow).bind('blur', function() { sc_calificacion_id_curso_onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_calificacion_id_curso_onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_calificacion_id_curso_onfocus(this, iSeqRow) });
  $('#id_sc_field_pregunta_no' + iSeqRow).bind('blur', function() { sc_calificacion_pregunta_no_onblur(this, iSeqRow) })
                                         .bind('focus', function() { sc_calificacion_pregunta_no_onfocus(this, iSeqRow) });
  $('#id_sc_field_texto' + iSeqRow).bind('blur', function() { sc_calificacion_texto_onblur(this, iSeqRow) })
                                   .bind('focus', function() { sc_calificacion_texto_onfocus(this, iSeqRow) });
  $('#id_sc_field_tipopregunta' + iSeqRow).bind('blur', function() { sc_calificacion_tipopregunta_onblur(this, iSeqRow) })
                                          .bind('focus', function() { sc_calificacion_tipopregunta_onfocus(this, iSeqRow) });
  $('#id_sc_field_autor' + iSeqRow).bind('blur', function() { sc_calificacion_autor_onblur(this, iSeqRow) })
                                   .bind('focus', function() { sc_calificacion_autor_onfocus(this, iSeqRow) });
  $('#id_sc_field_evalnum' + iSeqRow).bind('blur', function() { sc_calificacion_evalnum_onblur(this, iSeqRow) })
                                     .bind('focus', function() { sc_calificacion_evalnum_onfocus(this, iSeqRow) });
  $('#id_sc_field_calif' + iSeqRow).bind('blur', function() { sc_calificacion_calif_onblur(this, iSeqRow) })
                                   .bind('focus', function() { sc_calificacion_calif_onfocus(this, iSeqRow) });
  $('#id_sc_field_resp_est' + iSeqRow).bind('blur', function() { sc_calificacion_resp_est_onblur(this, iSeqRow) })
                                      .bind('focus', function() { sc_calificacion_resp_est_onfocus(this, iSeqRow) });
} // scJQEventsAdd

function sc_calificacion_id_curso_onblur(oThis, iSeqRow) {
  do_ajax_calificacion_mob_validate_id_curso();
  scCssBlur(oThis);
}

function sc_calificacion_id_curso_onchange(oThis, iSeqRow) {
  lookup_id_curso();
}

function sc_calificacion_id_curso_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_calificacion_pregunta_no_onblur(oThis, iSeqRow) {
  do_ajax_calificacion_mob_validate_pregunta_no();
  scCssBlur(oThis);
}

function sc_calificacion_pregunta_no_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_calificacion_texto_onblur(oThis, iSeqRow) {
  do_ajax_calificacion_mob_validate_texto();
  scCssBlur(oThis);
}

function sc_calificacion_texto_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_calificacion_tipopregunta_onblur(oThis, iSeqRow) {
  do_ajax_calificacion_mob_validate_tipopregunta();
  scCssBlur(oThis);
}

function sc_calificacion_tipopregunta_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_calificacion_autor_onblur(oThis, iSeqRow) {
  do_ajax_calificacion_mob_validate_autor();
  scCssBlur(oThis);
}

function sc_calificacion_autor_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_calificacion_evalnum_onblur(oThis, iSeqRow) {
  do_ajax_calificacion_mob_validate_evalnum();
  scCssBlur(oThis);
}

function sc_calificacion_evalnum_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_calificacion_calif_onblur(oThis, iSeqRow) {
  do_ajax_calificacion_mob_validate_calif();
  scCssBlur(oThis);
}

function sc_calificacion_calif_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_calificacion_resp_est_onblur(oThis, iSeqRow) {
  do_ajax_calificacion_mob_validate_resp_est();
  scCssBlur(oThis);
}

function sc_calificacion_resp_est_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function scResetPagesDisplay() {
        $(".sc-form-page").show();
}

function scHidePage(pageNo) {
        $("#id_calificacion_mob_form" + pageNo).hide();
}

function scCheckNoPageSelected() {
        if (!$(".sc-form-page").filter(".scTabActive").filter(":visible").length) {
                var inactiveTabs = $(".sc-form-page").filter(".scTabInactive").filter(":visible");
                if (inactiveTabs.length) {
                        var tabNo = $(inactiveTabs[0]).attr("id").substr(24);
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
