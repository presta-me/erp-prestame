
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
  scEventControl_data["descripcion" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cantidad_basica" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["u_medida_id_entrada" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cantidad_equivalente" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["u_medida_id_salida" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["descripcion" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["descripcion" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cantidad_basica" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cantidad_basica" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["u_medida_id_entrada" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["u_medida_id_entrada" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cantidad_equivalente" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cantidad_equivalente" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["u_medida_id_salida" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["u_medida_id_salida" + iSeqRow]["change"]) {
    return true;
  }
  return false;
} // scEventControl_active

function scEventControl_onFocus(oField, iSeq) {
  var fieldId, fieldName;
  fieldId = $(oField).attr("id");
  fieldName = fieldId.substr(12);
  scEventControl_data[fieldName]["blur"] = true;
  if ("u_medida_id_entrada" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("u_medida_id_salida" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("u_medida_id_salida" + iSeq == fieldName) {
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
  $('#id_sc_field_descripcion' + iSeqRow).bind('blur', function() { sc_form_conversion_descripcion_onblur(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_conversion_descripcion_onfocus(this, iSeqRow) });
  $('#id_sc_field_cantidad_basica' + iSeqRow).bind('blur', function() { sc_form_conversion_cantidad_basica_onblur(this, iSeqRow) })
                                             .bind('focus', function() { sc_form_conversion_cantidad_basica_onfocus(this, iSeqRow) });
  $('#id_sc_field_u_medida_id_entrada' + iSeqRow).bind('blur', function() { sc_form_conversion_u_medida_id_entrada_onblur(this, iSeqRow) })
                                                 .bind('focus', function() { sc_form_conversion_u_medida_id_entrada_onfocus(this, iSeqRow) });
  $('#id_sc_field_cantidad_equivalente' + iSeqRow).bind('blur', function() { sc_form_conversion_cantidad_equivalente_onblur(this, iSeqRow) })
                                                  .bind('focus', function() { sc_form_conversion_cantidad_equivalente_onfocus(this, iSeqRow) });
  $('#id_sc_field_u_medida_id_salida' + iSeqRow).bind('blur', function() { sc_form_conversion_u_medida_id_salida_onblur(this, iSeqRow) })
                                                .bind('change', function() { sc_form_conversion_u_medida_id_salida_onchange(this, iSeqRow) })
                                                .bind('focus', function() { sc_form_conversion_u_medida_id_salida_onfocus(this, iSeqRow) });
} // scJQEventsAdd

function sc_form_conversion_descripcion_onblur(oThis, iSeqRow) {
  do_ajax_form_conversion_mob_validate_descripcion();
  scCssBlur(oThis);
}

function sc_form_conversion_descripcion_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_conversion_cantidad_basica_onblur(oThis, iSeqRow) {
  do_ajax_form_conversion_mob_validate_cantidad_basica();
  scCssBlur(oThis);
}

function sc_form_conversion_cantidad_basica_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_conversion_u_medida_id_entrada_onblur(oThis, iSeqRow) {
  do_ajax_form_conversion_mob_validate_u_medida_id_entrada();
  scCssBlur(oThis);
}

function sc_form_conversion_u_medida_id_entrada_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_conversion_cantidad_equivalente_onblur(oThis, iSeqRow) {
  do_ajax_form_conversion_mob_validate_cantidad_equivalente();
  scCssBlur(oThis);
}

function sc_form_conversion_cantidad_equivalente_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_conversion_u_medida_id_salida_onblur(oThis, iSeqRow) {
  do_ajax_form_conversion_mob_validate_u_medida_id_salida();
  scCssBlur(oThis);
}

function sc_form_conversion_u_medida_id_salida_onchange(oThis, iSeqRow) {
  do_ajax_form_conversion_mob_event_u_medida_id_salida_onchange();
}

function sc_form_conversion_u_medida_id_salida_onfocus(oThis, iSeqRow) {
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
}

function displayChange_block_0(status) {
	displayChange_field("descripcion", "", status);
}

function displayChange_block_1(status) {
	displayChange_field("cantidad_basica", "", status);
	displayChange_field("u_medida_id_entrada", "", status);
}

function displayChange_block_2(status) {
	displayChange_field("cantidad_equivalente", "", status);
	displayChange_field("u_medida_id_salida", "", status);
}

function displayChange_row(row, status) {
	displayChange_field_descripcion(row, status);
	displayChange_field_cantidad_basica(row, status);
	displayChange_field_u_medida_id_entrada(row, status);
	displayChange_field_cantidad_equivalente(row, status);
	displayChange_field_u_medida_id_salida(row, status);
}

function displayChange_field(field, row, status) {
	if ("descripcion" == field) {
		displayChange_field_descripcion(row, status);
	}
	if ("cantidad_basica" == field) {
		displayChange_field_cantidad_basica(row, status);
	}
	if ("u_medida_id_entrada" == field) {
		displayChange_field_u_medida_id_entrada(row, status);
	}
	if ("cantidad_equivalente" == field) {
		displayChange_field_cantidad_equivalente(row, status);
	}
	if ("u_medida_id_salida" == field) {
		displayChange_field_u_medida_id_salida(row, status);
	}
}

function displayChange_field_descripcion(row, status) {
}

function displayChange_field_cantidad_basica(row, status) {
}

function displayChange_field_u_medida_id_entrada(row, status) {
}

function displayChange_field_cantidad_equivalente(row, status) {
}

function displayChange_field_u_medida_id_salida(row, status) {
}

function scRecreateSelect2() {
}
function scResetPagesDisplay() {
	$(".sc-form-page").show();
}

function scHidePage(pageNo) {
	$("#id_form_conversion_mob_form" + pageNo).hide();
}

function scCheckNoPageSelected() {
	if (!$(".sc-form-page").filter(".scTabActive").filter(":visible").length) {
		var inactiveTabs = $(".sc-form-page").filter(".scTabInactive").filter(":visible");
		if (inactiveTabs.length) {
			var tabNo = $(inactiveTabs[0]).attr("id").substr(27);
		}
	}
}
function scJQPopupAdd(iSeqRow) {
  $('.scFormPopupBubble' + iSeqRow).each(function() {
    var distance = 10;
    var time = 250;
    var hideDelay = 500;
    var hideDelayTimer = null;
    var beingShown = false;
    var shown = false;
    var trigger = $('.scFormPopupTrigger', this);
    var info = $('.scFormPopup', this).css('opacity', 0);
    $([trigger.get(0), info.get(0)]).mouseover(function() {
      if (hideDelayTimer) clearTimeout(hideDelayTimer);
      if (beingShown || shown) {
        // don't trigger the animation again
        return;
      } else {
        // reset position of info box
        beingShown = true;
        info.css({
          top: trigger.position().top - (info.height() - trigger.height()),
          left: trigger.position().left - ((info.width() - trigger.width()) / 2),
          display: 'block'
        }).animate({
          top: '-=' + distance + 'px',
          opacity: 1
        }, time, 'swing', function() {
          beingShown = false;
          shown = true;
        });
      }
      return false;
      }).mouseout(function() {
      if (hideDelayTimer) clearTimeout(hideDelayTimer);
      hideDelayTimer = setTimeout(function() {
        hideDelayTimer = null;
        info.animate({
          top: '-=' + distance + 'px',
          opacity: 0
        }, time, 'swing', function() {
          shown = false;
          info.css('display', 'none');
        });
      }, hideDelay);
      return false;
    });
  });
} // scJQPopupAdd

function scJQUploadAdd(iSeqRow) {
} // scJQUploadAdd

function scJQSelect2Add(seqRow, specificField) {
} // scJQSelect2Add


function scJQElementsAdd(iLine) {
  scJQEventsAdd(iLine);
  scEventControl_init(iLine);
  scJQPopupAdd(iLine);
  scJQUploadAdd(iLine);
  scJQSelect2Add(iLine);
} // scJQElementsAdd

