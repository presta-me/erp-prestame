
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
  scEventControl_data["bodega" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["articulo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["pasillo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["columna" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["fila" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["bodega" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["bodega" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["articulo" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["articulo" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["pasillo" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["pasillo" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["columna" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["columna" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["fila" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["fila" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["articulo" + iSeqRow]["autocomp"]) {
    return true;
  }
  return false;
} // scEventControl_active

function scEventControl_onFocus(oField, iSeq) {
  var fieldId, fieldName;
  fieldId = $(oField).attr("id");
  fieldName = fieldId.substr(12);
  scEventControl_data[fieldName]["blur"] = true;
  if ("bodega" + iSeq == fieldName) {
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
  $('#id_sc_field_bodega' + iSeqRow).bind('blur', function() { sc_form_inv_ubicacion_bodega_onblur(this, iSeqRow) })
                                    .bind('focus', function() { sc_form_inv_ubicacion_bodega_onfocus(this, iSeqRow) });
  $('#id_sc_field_articulo' + iSeqRow).bind('blur', function() { sc_form_inv_ubicacion_articulo_onblur(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_inv_ubicacion_articulo_onfocus(this, iSeqRow) });
  $('#id_sc_field_pasillo' + iSeqRow).bind('blur', function() { sc_form_inv_ubicacion_pasillo_onblur(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_inv_ubicacion_pasillo_onfocus(this, iSeqRow) });
  $('#id_sc_field_columna' + iSeqRow).bind('blur', function() { sc_form_inv_ubicacion_columna_onblur(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_inv_ubicacion_columna_onfocus(this, iSeqRow) });
  $('#id_sc_field_fila' + iSeqRow).bind('blur', function() { sc_form_inv_ubicacion_fila_onblur(this, iSeqRow) })
                                  .bind('focus', function() { sc_form_inv_ubicacion_fila_onfocus(this, iSeqRow) });
} // scJQEventsAdd

function sc_form_inv_ubicacion_bodega_onblur(oThis, iSeqRow) {
  do_ajax_form_inv_ubicacion_mob_validate_bodega();
  scCssBlur(oThis);
}

function sc_form_inv_ubicacion_bodega_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_inv_ubicacion_articulo_onblur(oThis, iSeqRow) {
  do_ajax_form_inv_ubicacion_mob_validate_articulo();
  scCssBlur(oThis);
}

function sc_form_inv_ubicacion_articulo_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_form_inv_ubicacion_pasillo_onblur(oThis, iSeqRow) {
  do_ajax_form_inv_ubicacion_mob_validate_pasillo();
  scCssBlur(oThis);
}

function sc_form_inv_ubicacion_pasillo_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_inv_ubicacion_columna_onblur(oThis, iSeqRow) {
  do_ajax_form_inv_ubicacion_mob_validate_columna();
  scCssBlur(oThis);
}

function sc_form_inv_ubicacion_columna_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_inv_ubicacion_fila_onblur(oThis, iSeqRow) {
  do_ajax_form_inv_ubicacion_mob_validate_fila();
  scCssBlur(oThis);
}

function sc_form_inv_ubicacion_fila_onfocus(oThis, iSeqRow) {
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
}

function displayChange_block_0(status) {
	displayChange_field("bodega", "", status);
	displayChange_field("articulo", "", status);
}

function displayChange_block_1(status) {
	displayChange_field("pasillo", "", status);
	displayChange_field("columna", "", status);
	displayChange_field("fila", "", status);
}

function displayChange_row(row, status) {
	displayChange_field_bodega(row, status);
	displayChange_field_articulo(row, status);
	displayChange_field_pasillo(row, status);
	displayChange_field_columna(row, status);
	displayChange_field_fila(row, status);
}

function displayChange_field(field, row, status) {
	if ("bodega" == field) {
		displayChange_field_bodega(row, status);
	}
	if ("articulo" == field) {
		displayChange_field_articulo(row, status);
	}
	if ("pasillo" == field) {
		displayChange_field_pasillo(row, status);
	}
	if ("columna" == field) {
		displayChange_field_columna(row, status);
	}
	if ("fila" == field) {
		displayChange_field_fila(row, status);
	}
}

function displayChange_field_bodega(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_bodega__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_bodega" + row).select2("destroy");
		}
		scJQSelect2Add(row, "bodega");
	}
}

function displayChange_field_articulo(row, status) {
}

function displayChange_field_pasillo(row, status) {
}

function displayChange_field_columna(row, status) {
}

function displayChange_field_fila(row, status) {
}

function scRecreateSelect2() {
	displayChange_field_bodega("all", "on");
}
function scResetPagesDisplay() {
	$(".sc-form-page").show();
}

function scHidePage(pageNo) {
	$("#id_form_inv_ubicacion_mob_form" + pageNo).hide();
}

function scCheckNoPageSelected() {
	if (!$(".sc-form-page").filter(".scTabActive").filter(":visible").length) {
		var inactiveTabs = $(".sc-form-page").filter(".scTabInactive").filter(":visible");
		if (inactiveTabs.length) {
			var tabNo = $(inactiveTabs[0]).attr("id").substr(30);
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
  if (null == specificField || "bodega" == specificField) {
    scJQSelect2Add_bodega(seqRow);
  }
} // scJQSelect2Add

function scJQSelect2Add_bodega(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_bodega_obj" : "#id_sc_field_bodega" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_bodega_obj',
      dropdownCssClass: 'css_bodega_obj',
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
  scJQPopupAdd(iLine);
  scJQUploadAdd(iLine);
  scJQSelect2Add(iLine);
  setTimeout(function () { if ('function' == typeof displayChange_field_bodega) { displayChange_field_bodega(iLine, "on"); } }, 150);
} // scJQElementsAdd

