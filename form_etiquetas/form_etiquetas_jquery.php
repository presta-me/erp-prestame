
function scJQGeneralAdd() {
  scLoadScInput('input:text.sc-js-input');
  scLoadScInput('input:password.sc-js-input');
  scLoadScInput('input:checkbox.sc-js-input');
  scLoadScInput('input:radio.sc-js-input');
  scLoadScInput('select.sc-js-input');
  scLoadScInput('textarea.sc-js-input');

  $('#sc-ui-checkbox-afecta_-control').click(function() { scJQCheckboxControl('afecta_', '__ALL__', this); });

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
  scEventControl_data["etiquetaf_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["atributo_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["id_arti_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["manual_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["afecta_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["subgrupo_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["orden_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["etiquetaf_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["etiquetaf_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["atributo_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["atributo_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["id_arti_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["id_arti_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["manual_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["manual_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["afecta_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["afecta_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["subgrupo_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["subgrupo_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["orden_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["orden_" + iSeqRow]["change"]) {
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
  if ("atributo_" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("etiquetaf_" + iSeq == fieldName) {
    scEventControl_data[fieldName]["change"]   = true;
    scEventControl_data[fieldName]["original"] = $(oField).val();
    return;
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
  $('#id_sc_field_id_arti_' + iSeqRow).bind('blur', function() { sc_form_etiquetas_id_arti__onblur(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_etiquetas_id_arti__onfocus(this, iSeqRow) });
  $('#id_sc_field_etiquetaf_' + iSeqRow).bind('blur', function() { sc_form_etiquetas_etiquetaf__onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_form_etiquetas_etiquetaf__onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_etiquetas_etiquetaf__onfocus(this, iSeqRow) });
  $('#id_sc_field_atributo_' + iSeqRow).bind('blur', function() { sc_form_etiquetas_atributo__onblur(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_etiquetas_atributo__onfocus(this, iSeqRow) });
  $('#id_sc_field_manual_' + iSeqRow).bind('blur', function() { sc_form_etiquetas_manual__onblur(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_etiquetas_manual__onfocus(this, iSeqRow) });
  $('#id_sc_field_afecta_' + iSeqRow).bind('blur', function() { sc_form_etiquetas_afecta__onblur(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_etiquetas_afecta__onfocus(this, iSeqRow) });
  $('#id_sc_field_subgrupo_' + iSeqRow).bind('blur', function() { sc_form_etiquetas_subgrupo__onblur(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_etiquetas_subgrupo__onfocus(this, iSeqRow) });
  $('#id_sc_field_orden_' + iSeqRow).bind('blur', function() { sc_form_etiquetas_orden__onblur(this, iSeqRow) })
                                    .bind('focus', function() { sc_form_etiquetas_orden__onfocus(this, iSeqRow) });
} // scJQEventsAdd

function sc_form_etiquetas_id_arti__onblur(oThis, iSeqRow) {
  do_ajax_form_etiquetas_validate_id_arti_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_etiquetas_id_arti__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_etiquetas_etiquetaf__onblur(oThis, iSeqRow) {
  do_ajax_form_etiquetas_validate_etiquetaf_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_etiquetas_etiquetaf__onchange(oThis, iSeqRow) {
  lookup_etiquetaf_(iSeqRow);
  do_ajax_form_etiquetas_event_etiquetaf__onchange(iSeqRow);
}

function sc_form_etiquetas_etiquetaf__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_etiquetas_atributo__onblur(oThis, iSeqRow) {
  do_ajax_form_etiquetas_validate_atributo_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_etiquetas_atributo__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_etiquetas_manual__onblur(oThis, iSeqRow) {
  do_ajax_form_etiquetas_validate_manual_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_etiquetas_manual__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_etiquetas_afecta__onblur(oThis, iSeqRow) {
  do_ajax_form_etiquetas_validate_afecta_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_etiquetas_afecta__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_etiquetas_subgrupo__onblur(oThis, iSeqRow) {
  do_ajax_form_etiquetas_validate_subgrupo_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_etiquetas_subgrupo__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_etiquetas_orden__onblur(oThis, iSeqRow) {
  do_ajax_form_etiquetas_validate_orden_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_etiquetas_orden__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function scResetPagesDisplay() {
        $(".sc-form-page").show();
}

function scHidePage(pageNo) {
        $("#id_form_etiquetas_form" + pageNo).hide();
}

function scCheckNoPageSelected() {
        if (!$(".sc-form-page").filter(".scTabActive").filter(":visible").length) {
                var inactiveTabs = $(".sc-form-page").filter(".scTabInactive").filter(":visible");
                if (inactiveTabs.length) {
                        var tabNo = $(inactiveTabs[0]).attr("id").substr(22);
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

function scJQCheckboxControl(sColumn, sSeqRow, oCheckbox) {
  var iSeqRow = '';

  if ('__ALL__' == sColumn || 'afecta_' == sColumn) {
    iSeqRow = ('__REC__' == sSeqRow) ? $(oCheckbox).attr('alt') : '';
    scJQCheckboxControl_afecta_(iSeqRow, oCheckbox.checked);
    if ('__REC__' == sSeqRow) {
      nm_check_insert(iSeqRow);
    }
    else {
      if ('__ALL__' == sColumn || 'afecta_' == sColumn) {
         for (var i = 1; i <= iAjaxNewLine; i++) {
           nm_check_insert(i);
         }
      }
    }
    if ('__ALL__' == sColumn && '__ALL__' == sSeqRow) {
      var $oCheckbox = $(".sc-ui-checkbox-record-all");
      for (var i = 0; i < $oCheckbox.length; i++) {
        if (oCheckbox.checked != $oCheckbox[i].checked) {
          $oCheckbox[i].checked = oCheckbox.checked;
        }
      }
    }
  }

} // scJQCheckboxControl

function scJQCheckboxControl_afecta_(iSeqRow, bChecked) {
  if ('__ALL__' == iSeqRow) {
    var $oCheckbox = $(".sc-ui-checkbox-afecta_");
  }
  else {
    var $oCheckbox = $(".sc-ui-checkbox-afecta_" + iSeqRow);
  }

  var bChanged = false, lcsObjects;
  for (var i = 0; i < $oCheckbox.length; i++) {
    if (bChecked != $oCheckbox[i].checked && !$oCheckbox[i].disabled) {
      $oCheckbox[i].checked = bChecked;
      nm_check_insert(iSeqRow);
      lcsObjects = $($oCheckbox[i]).parent().find(".lcs_switch");
      if (lcsObjects.length) {
        if (bChecked) {
          lcsObjects.lcs_on();
        }
        else {
          lcsObjects.lcs_off();
        }
      }
      bChanged = true;
    }
  }
} // scJQCheckboxControl_afecta_

