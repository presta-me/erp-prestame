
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
  scEventControl_data["lista" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["ccosto" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cond" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["marca" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["lista" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["lista" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["ccosto" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["ccosto" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cond" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cond" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["marca" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["marca" + iSeqRow]["change"]) {
    return true;
  }
  return false;
} // scEventControl_active

function scEventControl_onFocus(oField, iSeq) {
  var fieldId, fieldName;
  fieldId = $(oField).attr("id");
  fieldName = fieldId.substr(12);
  scEventControl_data[fieldName]["blur"] = true;
  if ("lista" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("ccosto" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("cond" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("marca" + iSeq == fieldName) {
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
  $('#id_sc_field_cond' + iSeqRow).bind('blur', function() { sc_control_lista_precios_cond_onblur(this, iSeqRow) })
                                  .bind('focus', function() { sc_control_lista_precios_cond_onfocus(this, iSeqRow) });
  $('#id_sc_field_ccosto' + iSeqRow).bind('blur', function() { sc_control_lista_precios_ccosto_onblur(this, iSeqRow) })
                                    .bind('focus', function() { sc_control_lista_precios_ccosto_onfocus(this, iSeqRow) });
  $('#id_sc_field_marca' + iSeqRow).bind('blur', function() { sc_control_lista_precios_marca_onblur(this, iSeqRow) })
                                   .bind('focus', function() { sc_control_lista_precios_marca_onfocus(this, iSeqRow) });
  $('#id_sc_field_lista' + iSeqRow).bind('blur', function() { sc_control_lista_precios_lista_onblur(this, iSeqRow) })
                                   .bind('focus', function() { sc_control_lista_precios_lista_onfocus(this, iSeqRow) });
} // scJQEventsAdd

function sc_control_lista_precios_cond_onblur(oThis, iSeqRow) {
  do_ajax_control_lista_precios_mob_validate_cond();
  scCssBlur(oThis);
}

function sc_control_lista_precios_cond_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_control_lista_precios_ccosto_onblur(oThis, iSeqRow) {
  do_ajax_control_lista_precios_mob_validate_ccosto();
  scCssBlur(oThis);
}

function sc_control_lista_precios_ccosto_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_control_lista_precios_marca_onblur(oThis, iSeqRow) {
  do_ajax_control_lista_precios_mob_validate_marca();
  scCssBlur(oThis);
}

function sc_control_lista_precios_marca_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_control_lista_precios_lista_onblur(oThis, iSeqRow) {
  do_ajax_control_lista_precios_mob_validate_lista();
  scCssBlur(oThis);
}

function sc_control_lista_precios_lista_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function displayChange_block(block, status) {
	if ("0" == block) {
		displayChange_block_0(status);
	}
}

function displayChange_block_0(status) {
	displayChange_field("lista", "", status);
	displayChange_field("ccosto", "", status);
	displayChange_field("cond", "", status);
	displayChange_field("marca", "", status);
}

function displayChange_row(row, status) {
	displayChange_field_lista(row, status);
	displayChange_field_ccosto(row, status);
	displayChange_field_cond(row, status);
	displayChange_field_marca(row, status);
}

function displayChange_field(field, row, status) {
	if ("lista" == field) {
		displayChange_field_lista(row, status);
	}
	if ("ccosto" == field) {
		displayChange_field_ccosto(row, status);
	}
	if ("cond" == field) {
		displayChange_field_cond(row, status);
	}
	if ("marca" == field) {
		displayChange_field_marca(row, status);
	}
}

function displayChange_field_lista(row, status) {
}

function displayChange_field_ccosto(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_ccosto__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_ccosto" + row).select2("destroy");
		}
		scJQSelect2Add(row, "ccosto");
	}
}

function displayChange_field_cond(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_cond__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_cond" + row).select2("destroy");
		}
		scJQSelect2Add(row, "cond");
	}
}

function displayChange_field_marca(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_marca__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_marca" + row).select2("destroy");
		}
		scJQSelect2Add(row, "marca");
	}
}

function scRecreateSelect2() {
	displayChange_field_ccosto("all", "on");
	displayChange_field_cond("all", "on");
	displayChange_field_marca("all", "on");
}
function scResetPagesDisplay() {
	$(".sc-form-page").show();
}

function scHidePage(pageNo) {
	$("#id_control_lista_precios_mob_form" + pageNo).hide();
}

function scCheckNoPageSelected() {
	if (!$(".sc-form-page").filter(".scTabActive").filter(":visible").length) {
		var inactiveTabs = $(".sc-form-page").filter(".scTabInactive").filter(":visible");
		if (inactiveTabs.length) {
			var tabNo = $(inactiveTabs[0]).attr("id").substr(33);
		}
	}
}
function scJQUploadAdd(iSeqRow) {
} // scJQUploadAdd

function scJQSelect2Add(seqRow, specificField) {
  if (null == specificField || "ccosto" == specificField) {
    scJQSelect2Add_ccosto(seqRow);
  }
  if (null == specificField || "cond" == specificField) {
    scJQSelect2Add_cond(seqRow);
  }
  if (null == specificField || "marca" == specificField) {
    scJQSelect2Add_marca(seqRow);
  }
} // scJQSelect2Add

function scJQSelect2Add_ccosto(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_ccosto_obj" : "#id_sc_field_ccosto" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_ccosto_obj',
      dropdownCssClass: 'css_ccosto_obj',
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

function scJQSelect2Add_cond(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_cond_obj" : "#id_sc_field_cond" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_cond_obj',
      dropdownCssClass: 'css_cond_obj',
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

function scJQSelect2Add_marca(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_marca_obj" : "#id_sc_field_marca" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_marca_obj',
      dropdownCssClass: 'css_marca_obj',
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
  scJQUploadAdd(iLine);
  scJQSelect2Add(iLine);
  setTimeout(function () { if ('function' == typeof displayChange_field_ccosto) { displayChange_field_ccosto(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_cond) { displayChange_field_cond(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_marca) { displayChange_field_marca(iLine, "on"); } }, 150);
} // scJQElementsAdd

