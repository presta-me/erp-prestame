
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
  scEventControl_data["codigo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["descripcion" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["desactivada" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["centro_costo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["tipo_habitacion_id" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["es_opcional" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cant_adultos" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cant_ninos" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cant_camas" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["fotos" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["codigo" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["codigo" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["descripcion" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["descripcion" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["desactivada" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["desactivada" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["centro_costo" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["centro_costo" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["tipo_habitacion_id" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tipo_habitacion_id" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["es_opcional" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["es_opcional" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cant_adultos" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cant_adultos" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cant_ninos" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cant_ninos" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cant_camas" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cant_camas" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["fotos" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["fotos" + iSeqRow]["change"]) {
    return true;
  }
  return false;
} // scEventControl_active

function scEventControl_onFocus(oField, iSeq) {
  var fieldId, fieldName;
  fieldId = $(oField).attr("id");
  fieldName = fieldId.substr(12);
  scEventControl_data[fieldName]["blur"] = true;
  if ("centro_costo" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("tipo_habitacion_id" + iSeq == fieldName) {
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
  $('#id_sc_field_id' + iSeqRow).bind('change', function() { sc_form_hotel_habitaciones_id_onchange(this, iSeqRow) });
  $('#id_sc_field_codigo' + iSeqRow).bind('blur', function() { sc_form_hotel_habitaciones_codigo_onblur(this, iSeqRow) })
                                    .bind('change', function() { sc_form_hotel_habitaciones_codigo_onchange(this, iSeqRow) })
                                    .bind('focus', function() { sc_form_hotel_habitaciones_codigo_onfocus(this, iSeqRow) });
  $('#id_sc_field_descripcion' + iSeqRow).bind('blur', function() { sc_form_hotel_habitaciones_descripcion_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_form_hotel_habitaciones_descripcion_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_hotel_habitaciones_descripcion_onfocus(this, iSeqRow) });
  $('#id_sc_field_tipo_habitacion_id' + iSeqRow).bind('blur', function() { sc_form_hotel_habitaciones_tipo_habitacion_id_onblur(this, iSeqRow) })
                                                .bind('change', function() { sc_form_hotel_habitaciones_tipo_habitacion_id_onchange(this, iSeqRow) })
                                                .bind('focus', function() { sc_form_hotel_habitaciones_tipo_habitacion_id_onfocus(this, iSeqRow) });
  $('#id_sc_field_cant_adultos' + iSeqRow).bind('blur', function() { sc_form_hotel_habitaciones_cant_adultos_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_form_hotel_habitaciones_cant_adultos_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_hotel_habitaciones_cant_adultos_onfocus(this, iSeqRow) });
  $('#id_sc_field_cant_ninos' + iSeqRow).bind('blur', function() { sc_form_hotel_habitaciones_cant_ninos_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_form_hotel_habitaciones_cant_ninos_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_hotel_habitaciones_cant_ninos_onfocus(this, iSeqRow) });
  $('#id_sc_field_cant_camas' + iSeqRow).bind('blur', function() { sc_form_hotel_habitaciones_cant_camas_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_form_hotel_habitaciones_cant_camas_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_hotel_habitaciones_cant_camas_onfocus(this, iSeqRow) });
  $('#id_sc_field_fecha_creacion' + iSeqRow).bind('change', function() { sc_form_hotel_habitaciones_fecha_creacion_onchange(this, iSeqRow) });
  $('#id_sc_field_fecha_creacion_hora' + iSeqRow).bind('change', function() { sc_form_hotel_habitaciones_fecha_creacion_hora_onchange(this, iSeqRow) });
  $('#id_sc_field_es_opcional' + iSeqRow).bind('blur', function() { sc_form_hotel_habitaciones_es_opcional_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_form_hotel_habitaciones_es_opcional_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_hotel_habitaciones_es_opcional_onfocus(this, iSeqRow) });
  $('#id_sc_field_estado' + iSeqRow).bind('change', function() { sc_form_hotel_habitaciones_estado_onchange(this, iSeqRow) });
  $('#id_sc_field_centro_costo' + iSeqRow).bind('blur', function() { sc_form_hotel_habitaciones_centro_costo_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_form_hotel_habitaciones_centro_costo_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_hotel_habitaciones_centro_costo_onfocus(this, iSeqRow) });
  $('#id_sc_field_es_ambiente' + iSeqRow).bind('change', function() { sc_form_hotel_habitaciones_es_ambiente_onchange(this, iSeqRow) });
  $('#id_sc_field_localizacion_id' + iSeqRow).bind('change', function() { sc_form_hotel_habitaciones_localizacion_id_onchange(this, iSeqRow) });
  $('#id_sc_field_capacidad' + iSeqRow).bind('change', function() { sc_form_hotel_habitaciones_capacidad_onchange(this, iSeqRow) });
  $('#id_sc_field_desactivada' + iSeqRow).bind('blur', function() { sc_form_hotel_habitaciones_desactivada_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_form_hotel_habitaciones_desactivada_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_hotel_habitaciones_desactivada_onfocus(this, iSeqRow) });
  $('#id_sc_field_fotos' + iSeqRow).bind('blur', function() { sc_form_hotel_habitaciones_fotos_onblur(this, iSeqRow) })
                                   .bind('change', function() { sc_form_hotel_habitaciones_fotos_onchange(this, iSeqRow) })
                                   .bind('focus', function() { sc_form_hotel_habitaciones_fotos_onfocus(this, iSeqRow) });
  $('.sc-ui-radio-desactivada' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-checkbox-es_opcional' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
} // scJQEventsAdd

function sc_form_hotel_habitaciones_id_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_hotel_habitaciones_codigo_onblur(oThis, iSeqRow) {
  do_ajax_form_hotel_habitaciones_validate_codigo();
  scCssBlur(oThis);
}

function sc_form_hotel_habitaciones_codigo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_hotel_habitaciones_codigo_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_hotel_habitaciones_descripcion_onblur(oThis, iSeqRow) {
  do_ajax_form_hotel_habitaciones_validate_descripcion();
  scCssBlur(oThis);
}

function sc_form_hotel_habitaciones_descripcion_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_hotel_habitaciones_descripcion_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_hotel_habitaciones_tipo_habitacion_id_onblur(oThis, iSeqRow) {
  do_ajax_form_hotel_habitaciones_validate_tipo_habitacion_id();
  scCssBlur(oThis);
}

function sc_form_hotel_habitaciones_tipo_habitacion_id_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_hotel_habitaciones_tipo_habitacion_id_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_hotel_habitaciones_cant_adultos_onblur(oThis, iSeqRow) {
  do_ajax_form_hotel_habitaciones_validate_cant_adultos();
  scCssBlur(oThis);
}

function sc_form_hotel_habitaciones_cant_adultos_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_hotel_habitaciones_cant_adultos_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_hotel_habitaciones_cant_ninos_onblur(oThis, iSeqRow) {
  do_ajax_form_hotel_habitaciones_validate_cant_ninos();
  scCssBlur(oThis);
}

function sc_form_hotel_habitaciones_cant_ninos_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_hotel_habitaciones_cant_ninos_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_hotel_habitaciones_cant_camas_onblur(oThis, iSeqRow) {
  do_ajax_form_hotel_habitaciones_validate_cant_camas();
  scCssBlur(oThis);
}

function sc_form_hotel_habitaciones_cant_camas_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_hotel_habitaciones_cant_camas_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_hotel_habitaciones_fecha_creacion_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_hotel_habitaciones_fecha_creacion_hora_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_hotel_habitaciones_es_opcional_onblur(oThis, iSeqRow) {
  do_ajax_form_hotel_habitaciones_validate_es_opcional();
  scCssBlur(oThis);
}

function sc_form_hotel_habitaciones_es_opcional_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_hotel_habitaciones_es_opcional_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_hotel_habitaciones_estado_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_hotel_habitaciones_centro_costo_onblur(oThis, iSeqRow) {
  do_ajax_form_hotel_habitaciones_validate_centro_costo();
  scCssBlur(oThis);
}

function sc_form_hotel_habitaciones_centro_costo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_hotel_habitaciones_centro_costo_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_hotel_habitaciones_es_ambiente_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_hotel_habitaciones_localizacion_id_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_hotel_habitaciones_capacidad_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_hotel_habitaciones_desactivada_onblur(oThis, iSeqRow) {
  do_ajax_form_hotel_habitaciones_validate_desactivada();
  scCssBlur(oThis);
}

function sc_form_hotel_habitaciones_desactivada_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_hotel_habitaciones_desactivada_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_hotel_habitaciones_fotos_onblur(oThis, iSeqRow) {
  scCssBlur(oThis);
}

function sc_form_hotel_habitaciones_fotos_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_hotel_habitaciones_fotos_onfocus(oThis, iSeqRow) {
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
	displayChange_field("codigo", "", status);
	displayChange_field("descripcion", "", status);
	displayChange_field("desactivada", "", status);
}

function displayChange_block_1(status) {
	displayChange_field("centro_costo", "", status);
	displayChange_field("tipo_habitacion_id", "", status);
	displayChange_field("es_opcional", "", status);
	displayChange_field("cant_adultos", "", status);
	displayChange_field("cant_ninos", "", status);
	displayChange_field("cant_camas", "", status);
}

function displayChange_block_2(status) {
	displayChange_field("fotos", "", status);
}

function displayChange_row(row, status) {
	displayChange_field_codigo(row, status);
	displayChange_field_descripcion(row, status);
	displayChange_field_desactivada(row, status);
	displayChange_field_centro_costo(row, status);
	displayChange_field_tipo_habitacion_id(row, status);
	displayChange_field_es_opcional(row, status);
	displayChange_field_cant_adultos(row, status);
	displayChange_field_cant_ninos(row, status);
	displayChange_field_cant_camas(row, status);
	displayChange_field_fotos(row, status);
}

function displayChange_field(field, row, status) {
	if ("codigo" == field) {
		displayChange_field_codigo(row, status);
	}
	if ("descripcion" == field) {
		displayChange_field_descripcion(row, status);
	}
	if ("desactivada" == field) {
		displayChange_field_desactivada(row, status);
	}
	if ("centro_costo" == field) {
		displayChange_field_centro_costo(row, status);
	}
	if ("tipo_habitacion_id" == field) {
		displayChange_field_tipo_habitacion_id(row, status);
	}
	if ("es_opcional" == field) {
		displayChange_field_es_opcional(row, status);
	}
	if ("cant_adultos" == field) {
		displayChange_field_cant_adultos(row, status);
	}
	if ("cant_ninos" == field) {
		displayChange_field_cant_ninos(row, status);
	}
	if ("cant_camas" == field) {
		displayChange_field_cant_camas(row, status);
	}
	if ("fotos" == field) {
		displayChange_field_fotos(row, status);
	}
}

function displayChange_field_codigo(row, status) {
}

function displayChange_field_descripcion(row, status) {
}

function displayChange_field_desactivada(row, status) {
}

function displayChange_field_centro_costo(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_centro_costo__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_centro_costo" + row).select2("destroy");
		}
		scJQSelect2Add(row, "centro_costo");
	}
}

function displayChange_field_tipo_habitacion_id(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_tipo_habitacion_id__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_tipo_habitacion_id" + row).select2("destroy");
		}
		scJQSelect2Add(row, "tipo_habitacion_id");
	}
}

function displayChange_field_es_opcional(row, status) {
}

function displayChange_field_cant_adultos(row, status) {
}

function displayChange_field_cant_ninos(row, status) {
}

function displayChange_field_cant_camas(row, status) {
}

function displayChange_field_fotos(row, status) {
}

function scRecreateSelect2() {
	displayChange_field_centro_costo("all", "on");
	displayChange_field_tipo_habitacion_id("all", "on");
}
function scResetPagesDisplay() {
	$(".sc-form-page").show();
}

function scHidePage(pageNo) {
	$("#id_form_hotel_habitaciones_form" + pageNo).hide();
}

function scCheckNoPageSelected() {
	if (!$(".sc-form-page").filter(".scTabActive").filter(":visible").length) {
		var inactiveTabs = $(".sc-form-page").filter(".scTabInactive").filter(":visible");
		if (inactiveTabs.length) {
			var tabNo = $(inactiveTabs[0]).attr("id").substr(31);
		}
	}
}
var sc_jq_calendar_value = {};

function scJQCalendarAdd(iSeqRow) {
  $("#id_sc_field_fecha_creacion" + iSeqRow).datepicker({
    beforeShow: function(input, inst) {
      var $oField = $(this),
          aParts  = $oField.val().split(" "),
          sTime   = "";
      sc_jq_calendar_value["#id_sc_field_fecha_creacion" + iSeqRow] = $oField.val();
      if (2 == aParts.length) {
        sTime = " " + aParts[1];
      }
      if ('' == sTime || ' ' == sTime) {
        sTime = ' <?php echo $this->jqueryCalendarTimeStart($this->field_config['fecha_creacion']['date_format']); ?>';
      }
      $oField.datepicker("option", "dateFormat", "<?php echo $this->jqueryCalendarDtFormat("" . str_replace(array('/', 'aaaa', 'hh', 'ii', 'ss', ':', ';', $_SESSION['scriptcase']['reg_conf']['date_sep'], $_SESSION['scriptcase']['reg_conf']['time_sep']), array('', 'yyyy', '','','', '', '', '', ''), $this->field_config['fecha_creacion']['date_format']) . "", "" . $_SESSION['scriptcase']['reg_conf']['date_sep'] . ""); ?>" + sTime);
    },
    onClose: function(dateText, inst) {
      do_ajax_form_hotel_habitaciones_validate_fecha_creacion(iSeqRow);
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
    dateFormat: "<?php echo $this->jqueryCalendarDtFormat("" . str_replace(array('/', 'aaaa', 'hh', 'ii', 'ss', ':', ';', $_SESSION['scriptcase']['reg_conf']['date_sep'], $_SESSION['scriptcase']['reg_conf']['time_sep']), array('', 'yyyy', '','','', '', '', '', ''), $this->field_config['fecha_creacion']['date_format']) . "", "" . $_SESSION['scriptcase']['reg_conf']['date_sep'] . ""); ?>",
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
          top: trigger.offset().top - (info.height() - trigger.height()),
          left: trigger.offset().left - ((info.width() - trigger.width()) / 2),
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
                         $(t).html("<a href=\"javascript:nm_mostra_doc('0', '"+rs2+"', 'form_hotel_habitaciones')\">"+$('#id_read_on_'+field+iSeqRow).text()+"</a>");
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
});<?php

if (isset($GLOBALS['erro_incl']) && 1 == $GLOBALS['erro_incl'] && isset($this->ul_info_fotos) && '' != $this->ul_info_fotos)
{
    $aTmpUploads = explode('@scl@', $this->ul_info_fotos);
?>
var scUploadCount_fotos = <?php echo sizeof($aTmpUploads); ?>;
var scUploadQueue_fotos = new Array("<?php echo implode('", "', $aTmpUploads); ?>");
<?php
}
else
{
?>
var scUploadCount_fotos = 0;
var scUploadQueue_fotos = new Array();
<?php
}

?>
var scUploadFiles_fotos = 0;
var scFileQ_fotos = [];
function scJQMultiUploadAdd(iSeqRow) {
  $("#id_sc_field_fotos" + iSeqRow).fileupload({
    datatype: "json",
    url: "form_hotel_habitaciones_ul_save.php",
    dropZone: $("#id_sc_dragdrop_fotos" + iSeqRow),
    formData: function() {
      return [
        {name: 'param_field', value: 'fotos'},
        {name: 'param_seq', value: '<?php echo $this->Ini->sc_page; ?>'},
        {name: 'upload_file_row', value: iSeqRow}
      ];
    },
    add: function (e, data) {
      var $elemSubmit, $divUpload, htmlUpload;
      $elemSubmit = $("#id_sc_submit_fotos" + iSeqRow);
      if (!$elemSubmit.hasClass("sc_upload_submit")) {
        $elemSubmit.click(function () {
          data.submit();
        }).add("sc_upload_submit");
      }
      $divUpload = $("#id_sc_upload_todo_fotos" + iSeqRow);
      $.each(data.files, function (index, file) {
        var tableUploadId = 'id_sc_file_fotos_' + scUploadFiles_fotos;
        scFileQ_fotos.push(file.name);
        htmlUpload = $("<table id='" + tableUploadId + "' style='border-collapse: collapse; border-width: 0'><tr><td style='padding: 0'><img src='" + sc_img_mupload_pending + "' style='border-width: 0' title='<?php echo $this->Ini->Nm_lang['lang_upload_pending'] ?>' /></td><td class='sc_ui_mu_status_fotos' style='padding: 1px 5px 1px 2px; white-space: nowrap'>" + file.name + " <a href='javascript:scJQMultiUploadRemove_fotos(\"" + tableUploadId + "\", \"" + file.name + "\")'><img src='<?php echo $this->Ini->path_icones ?>/scriptcase__NM__trash.gif' style='border-width: 0; vertical-align: middle'></a></td></table>");
        $divUpload.append(htmlUpload);
        scUploadFiles_fotos++;
      });
      sc_mupload_ok = false;
      scJQMultiFixStatus("fotos");
    },
    send: function (e, data) {
      if (scFileQ_fotos.includes(data.files[0].name)) {
        scFileQ_fotos.splice(scFileQ_fotos.indexOf(data.files[0].name), 1);
      } else {
        e.preventDefault();
      }
    },
    progressall: function (e, data) {
      var loader, progress;
      if (data.lengthComputable && window.FormData !== undefined) {
        loader = $("#id_img_loader_fotos" + iSeqRow);
        progress = parseInt(data.loaded / data.total * 100, 10);
        loader.show().find("div").css("width", progress + "%");
      }
      else {
        loader = $("#id_ajax_loader_fotos" + iSeqRow);
        loader.show();
      }
    },
    done: function(e, data) {
      var i, fileData, respData, respPos, respMsg, $loader, $elemSubmit, $divUploadTodo, $divUploadDone, oTemp;
      fileData = null;
      respMsg = "";
      if (data && data.result && data.result[0] && data.result[0].body) {
        respData = data.result[0].body.innerText;
        respPos = respData.indexOf("[{");
        if (-1 !== respPos) {
          respMsg = respData.substr(0, respPos);
          respData = respData.substr(respPos);
          fileData = $.parseJSON(respData);
        }
        else {
          respMsg = respData;
        }
      }
      else {
        respData = data.result;
        respPos = respData.indexOf("[{");
        if (-1 !== respPos) {
          respMsg = respData.substr(0, respPos);
          respData = respData.substr(respPos);
          fileData = eval(respData);
        }
        else {
          respMsg = respData;
        }
      }
      if (window.FormData !== undefined)
      {
        $loader = $("#id_img_loader_fotos" + iSeqRow);
        $loader.hide();
      }
      else
      {
        $loader = $("#id_ajax_loader_fotos" + iSeqRow);
        $loader.hide();
      }
      if (null == fileData) {
        if ("" != respMsg) {
          oTemp = {"htmOutput" : "<?php echo $this->Ini->Nm_lang['lang_errm_upld_admn']; ?>"};
          scAjaxShowDebug(oTemp);
        }
        return;
      }
      if (fileData[0].error && "" != fileData[0].error) {
        var uploadErrorMessage = fileData[0].error;
        oResp = {};
        if ("acceptFileTypes" == fileData[0].error) {
          uploadErrorMessage = "<?php echo $this->form_encode_input($this->Ini->Nm_lang['lang_errm_file_invl']) ?>";
        }
        else if ("maxFileSize" == fileData[0].error) {
          uploadErrorMessage = "<?php echo $this->form_encode_input($this->Ini->Nm_lang['lang_errm_file_size']) ?>";
        }
        else if ("emptyFile" == fileData[0].error) {
          uploadErrorMessage = "<?php echo $this->form_encode_input($this->Ini->Nm_lang['lang_errm_file_empty']) ?>";
        }
        scAjaxShowErrorDisplay("table", uploadErrorMessage);
        return;
      }
      $elemSubmit = $("#id_sc_submit_fotos" + iSeqRow);
      $elemSubmit.unbind("click").removeClass("sc_upload_submit");
      $divUploadTodo = $("#id_sc_upload_todo_fotos" + iSeqRow);
      $divUploadTodo.html("");
      $divUploadDone = $("#id_sc_upload_done_fotos" + iSeqRow);
      for (i = 0; i < fileData.length; i++) {
        scUploadCount_fotos++;
        scUploadQueue_fotos.push("add@sci@" + fileData[i].name_prot + "@sci@" + fileData[i].sc_random_prot + "@sci@" + scUploadCount_fotos);
        $divUploadDone.html($divUploadDone.html() + "<table id='id_sc_fileok_fotos_" + scUploadCount_fotos + "' style='border-collapse: collapse; border-width: 0'><tr><td style='padding: 0'><img src='" + sc_img_mupload_finished + "' style='border-width: 0' title='<?php echo $this->Ini->Nm_lang['lang_upload_completed'] ?>' /></td><td class='sc_ui_mu_status_fotos' style='padding: 1px 5px 1px 2px; white-space: nowrap'>" + fileData[i].name + "&nbsp;<a href='javascript:scJQMultiUploadCancel_fotos(" + scUploadCount_fotos + ")'><img src='<?php echo $this->Ini->path_icones ?>/scriptcase__NM__trash.gif' style='border-width: 0; vertical-align: middle'></a></td></tr></table>");
      }
      sc_mupload_ok = true;
      scJQMultiFixStatus("fotos");
    }
  });

} // scJQMultiUploadAdd

function scJQMultiFixStatus(fieldName) {
  var i, maxWidth = 0, $itemList;
  $itemList = $(".sc_ui_mu_status_" + fieldName);
  for (i = 0; i < $itemList.length; i++) {
    maxWidth = Math.max(maxWidth, $($itemList[i]).width());
  }
  if (0 < maxWidth) {
    $itemList.css("width", maxWidth + "px");
  }
} // scJQMultiFixStatus

function scJQMultiUploadPrepare_fotos() {
  var i, $delItems = $(".id_mu_chkbx_fotos:checked");
  for (i = 0; i < $delItems.length; i++) {
    scUploadCount_fotos++;
    scUploadQueue_fotos.push("del@sci@" + $($delItems[i]).val() + "@sci@@sci@" + scUploadCount_fotos);
  }
  return scUploadQueue_fotos.join("@scl@");
} // scJQMultiUploadPrepare_fotos

function scJQMultiUploadCancel_fotos(itemIndex) {
  var i, ulInfo;
  for (i = 0; i < scUploadQueue_fotos.length; i++) {
    ulInfo = scUploadQueue_fotos[i].split("@sci@");
    if (ulInfo[3] == itemIndex) {
      scUploadQueue_fotos.splice(i, 1);
      $("#id_sc_fileok_fotos_" + itemIndex).hide();
    }
  }
} // scJQMultiUploadCancel_fotos

function scJQMultiUploadRemove_fotos(tableRow, fileName) {
  if (scFileQ_fotos.includes(fileName)) {
    scFileQ_fotos.splice(scFileQ_fotos.indexOf(fileName), 1);
  }
  $("#" + tableRow).remove();
} // scJQMultiUploadRemove_fotos

function scJQSelect2Add(seqRow, specificField) {
  if (null == specificField || "centro_costo" == specificField) {
    scJQSelect2Add_centro_costo(seqRow);
  }
  if (null == specificField || "tipo_habitacion_id" == specificField) {
    scJQSelect2Add_tipo_habitacion_id(seqRow);
  }
} // scJQSelect2Add

function scJQSelect2Add_centro_costo(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_centro_costo_obj" : "#id_sc_field_centro_costo" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_centro_costo_obj',
      dropdownCssClass: 'css_centro_costo_obj',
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

function scJQSelect2Add_tipo_habitacion_id(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_tipo_habitacion_id_obj" : "#id_sc_field_tipo_habitacion_id" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_tipo_habitacion_id_obj',
      dropdownCssClass: 'css_tipo_habitacion_id_obj',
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
  scJQPopupAdd(iLine);
  scJQUploadAdd(iLine);
  scJQMultiUploadAdd(iLine);
  scJQSelect2Add(iLine);
  setTimeout(function () { if ('function' == typeof displayChange_field_centro_costo) { displayChange_field_centro_costo(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_tipo_habitacion_id) { displayChange_field_tipo_habitacion_id(iLine, "on"); } }, 150);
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

