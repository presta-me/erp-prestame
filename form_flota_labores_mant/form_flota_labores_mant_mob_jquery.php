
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
  scEventControl_data["tipo_labor_id" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["titulo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["periodicidad" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["tiempo_ejecucion" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["tiene_notificacion" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["observacion" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["servicio" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["tipo_labor_id" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tipo_labor_id" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["titulo" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["titulo" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["periodicidad" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["periodicidad" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["tiempo_ejecucion" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tiempo_ejecucion" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["tiene_notificacion" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tiene_notificacion" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["observacion" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["observacion" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["servicio" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["servicio" + iSeqRow]["change"]) {
    return true;
  }
  return false;
} // scEventControl_active

function scEventControl_onFocus(oField, iSeq) {
  var fieldId, fieldName;
  fieldId = $(oField).attr("id");
  fieldName = fieldId.substr(12);
  scEventControl_data[fieldName]["blur"] = true;
  if ("tipo_labor_id" + iSeq == fieldName) {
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
  $('#id_sc_field_tipo_labor_id' + iSeqRow).bind('blur', function() { sc_form_flota_labores_mant_tipo_labor_id_onblur(this, iSeqRow) })
                                           .bind('focus', function() { sc_form_flota_labores_mant_tipo_labor_id_onfocus(this, iSeqRow) });
  $('#id_sc_field_titulo' + iSeqRow).bind('blur', function() { sc_form_flota_labores_mant_titulo_onblur(this, iSeqRow) })
                                    .bind('focus', function() { sc_form_flota_labores_mant_titulo_onfocus(this, iSeqRow) });
  $('#id_sc_field_periodicidad' + iSeqRow).bind('blur', function() { sc_form_flota_labores_mant_periodicidad_onblur(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_flota_labores_mant_periodicidad_onfocus(this, iSeqRow) });
  $('#id_sc_field_tiempo_ejecucion' + iSeqRow).bind('blur', function() { sc_form_flota_labores_mant_tiempo_ejecucion_onblur(this, iSeqRow) })
                                              .bind('focus', function() { sc_form_flota_labores_mant_tiempo_ejecucion_onfocus(this, iSeqRow) });
  $('#id_sc_field_tiene_notificacion' + iSeqRow).bind('blur', function() { sc_form_flota_labores_mant_tiene_notificacion_onblur(this, iSeqRow) })
                                                .bind('focus', function() { sc_form_flota_labores_mant_tiene_notificacion_onfocus(this, iSeqRow) });
  $('#id_sc_field_observacion' + iSeqRow).bind('blur', function() { sc_form_flota_labores_mant_observacion_onblur(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_flota_labores_mant_observacion_onfocus(this, iSeqRow) });
  $('#id_sc_field_servicio' + iSeqRow).bind('blur', function() { sc_form_flota_labores_mant_servicio_onblur(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_flota_labores_mant_servicio_onfocus(this, iSeqRow) });
} // scJQEventsAdd

function sc_form_flota_labores_mant_tipo_labor_id_onblur(oThis, iSeqRow) {
  do_ajax_form_flota_labores_mant_mob_validate_tipo_labor_id();
  scCssBlur(oThis);
}

function sc_form_flota_labores_mant_tipo_labor_id_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_flota_labores_mant_titulo_onblur(oThis, iSeqRow) {
  do_ajax_form_flota_labores_mant_mob_validate_titulo();
  scCssBlur(oThis);
}

function sc_form_flota_labores_mant_titulo_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_flota_labores_mant_periodicidad_onblur(oThis, iSeqRow) {
  do_ajax_form_flota_labores_mant_mob_validate_periodicidad();
  scCssBlur(oThis);
}

function sc_form_flota_labores_mant_periodicidad_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_flota_labores_mant_tiempo_ejecucion_onblur(oThis, iSeqRow) {
  do_ajax_form_flota_labores_mant_mob_validate_tiempo_ejecucion();
  scCssBlur(oThis);
}

function sc_form_flota_labores_mant_tiempo_ejecucion_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_flota_labores_mant_tiene_notificacion_onblur(oThis, iSeqRow) {
  do_ajax_form_flota_labores_mant_mob_validate_tiene_notificacion();
  scCssBlur(oThis);
}

function sc_form_flota_labores_mant_tiene_notificacion_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_flota_labores_mant_observacion_onblur(oThis, iSeqRow) {
  do_ajax_form_flota_labores_mant_mob_validate_observacion();
  scCssBlur(oThis);
}

function sc_form_flota_labores_mant_observacion_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_flota_labores_mant_servicio_onblur(oThis, iSeqRow) {
  do_ajax_form_flota_labores_mant_mob_validate_servicio();
  scCssBlur(oThis);
}

function sc_form_flota_labores_mant_servicio_onfocus(oThis, iSeqRow) {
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
	displayChange_field("tipo_labor_id", "", status);
	displayChange_field("titulo", "", status);
	displayChange_field("periodicidad", "", status);
	displayChange_field("tiempo_ejecucion", "", status);
	displayChange_field("tiene_notificacion", "", status);
	displayChange_field("observacion", "", status);
}

function displayChange_block_1(status) {
	displayChange_field("servicio", "", status);
}

function displayChange_row(row, status) {
	displayChange_field_tipo_labor_id(row, status);
	displayChange_field_titulo(row, status);
	displayChange_field_periodicidad(row, status);
	displayChange_field_tiempo_ejecucion(row, status);
	displayChange_field_tiene_notificacion(row, status);
	displayChange_field_observacion(row, status);
	displayChange_field_servicio(row, status);
}

function displayChange_field(field, row, status) {
	if ("tipo_labor_id" == field) {
		displayChange_field_tipo_labor_id(row, status);
	}
	if ("titulo" == field) {
		displayChange_field_titulo(row, status);
	}
	if ("periodicidad" == field) {
		displayChange_field_periodicidad(row, status);
	}
	if ("tiempo_ejecucion" == field) {
		displayChange_field_tiempo_ejecucion(row, status);
	}
	if ("tiene_notificacion" == field) {
		displayChange_field_tiene_notificacion(row, status);
	}
	if ("observacion" == field) {
		displayChange_field_observacion(row, status);
	}
	if ("servicio" == field) {
		displayChange_field_servicio(row, status);
	}
}

function displayChange_field_tipo_labor_id(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_tipo_labor_id__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_tipo_labor_id" + row).select2("destroy");
		}
		scJQSelect2Add(row, "tipo_labor_id");
	}
}

function displayChange_field_titulo(row, status) {
}

function displayChange_field_periodicidad(row, status) {
}

function displayChange_field_tiempo_ejecucion(row, status) {
}

function displayChange_field_tiene_notificacion(row, status) {
}

function displayChange_field_observacion(row, status) {
}

function displayChange_field_servicio(row, status) {
	if ("on" == status && typeof $("#nmsc_iframe_liga_form_flota_articulos_labor_mant_mob")[0].contentWindow.scRecreateSelect2 === "function") {
		$("#nmsc_iframe_liga_form_flota_articulos_labor_mant_mob")[0].contentWindow.scRecreateSelect2();
	}
}

function scRecreateSelect2() {
	displayChange_field_tipo_labor_id("all", "on");
}
function scResetPagesDisplay() {
	$(".sc-form-page").show();
}

function scHidePage(pageNo) {
	$("#id_form_flota_labores_mant_mob_form" + pageNo).hide();
}

function scCheckNoPageSelected() {
	if (!$(".sc-form-page").filter(".scTabActive").filter(":visible").length) {
		var inactiveTabs = $(".sc-form-page").filter(".scTabInactive").filter(":visible");
		if (inactiveTabs.length) {
			var tabNo = $(inactiveTabs[0]).attr("id").substr(35);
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
  if (null == specificField || "tipo_labor_id" == specificField) {
    scJQSelect2Add_tipo_labor_id(seqRow);
  }
} // scJQSelect2Add

function scJQSelect2Add_tipo_labor_id(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_tipo_labor_id_obj" : "#id_sc_field_tipo_labor_id" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_tipo_labor_id_obj',
      dropdownCssClass: 'css_tipo_labor_id_obj',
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
} // scJQElementsAdd

var scBtnGrpStatus = {};
function scBtnGrpShow(sGroup) {
  if (typeof(scBtnGrpShowMobile) === typeof(function(){})) { return scBtnGrpShowMobile(sGroup); };
  $('#sc_btgp_btn_' + sGroup).addClass('selected');
  var btnPos = $('#sc_btgp_btn_' + sGroup).offset();
  scBtnGrpStatus[sGroup] = 'open';
  $('#sc_btgp_btn_' + sGroup).mouseout(function() {
    scBtnGrpStatus[sGroup] = '';
    setTimeout(function() {
      scBtnGrpHide(sGroup, false);
    }, 1000);
  }).mouseover(function() {
    scBtnGrpStatus[sGroup] = 'over';
  });
  $('#sc_btgp_div_' + sGroup + ' span a').click(function() {
    scBtnGrpStatus[sGroup] = 'out';
    scBtnGrpHide(sGroup, false);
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
      scBtnGrpHide(sGroup, false);
    }, 1000);
  })
  .show('fast');
}
function scBtnGrpHide(sGroup, bForce) {
  if (bForce || 'over' != scBtnGrpStatus[sGroup]) {
    $('#sc_btgp_div_' + sGroup).hide('fast');
    $('#sc_btgp_btn_' + sGroup).addClass('selected');
  }
}
