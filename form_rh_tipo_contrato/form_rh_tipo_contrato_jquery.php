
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
  scEventControl_data["eps_trabajador" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["eps_empleador" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["salud_asumida" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["afp_trabajador" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["afp_empleador" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["pension_asumida" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["porcentaje_ibc" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cont_apren" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cont_pensionado" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["base_minimo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["salario_integral" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["descripcion" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["descripcion" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["eps_trabajador" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["eps_trabajador" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["eps_empleador" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["eps_empleador" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["salud_asumida" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["salud_asumida" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["afp_trabajador" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["afp_trabajador" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["afp_empleador" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["afp_empleador" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["pension_asumida" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["pension_asumida" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["porcentaje_ibc" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["porcentaje_ibc" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cont_apren" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cont_apren" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cont_pensionado" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cont_pensionado" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["base_minimo" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["base_minimo" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["salario_integral" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["salario_integral" + iSeqRow]["change"]) {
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
  $('#id_sc_field_id' + iSeqRow).bind('change', function() { sc_form_rh_tipo_contrato_id_onchange(this, iSeqRow) });
  $('#id_sc_field_descripcion' + iSeqRow).bind('blur', function() { sc_form_rh_tipo_contrato_descripcion_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_form_rh_tipo_contrato_descripcion_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_rh_tipo_contrato_descripcion_onfocus(this, iSeqRow) });
  $('#id_sc_field_eps_trabajador' + iSeqRow).bind('blur', function() { sc_form_rh_tipo_contrato_eps_trabajador_onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_form_rh_tipo_contrato_eps_trabajador_onchange(this, iSeqRow) })
                                            .bind('focus', function() { sc_form_rh_tipo_contrato_eps_trabajador_onfocus(this, iSeqRow) });
  $('#id_sc_field_afp_trabajador' + iSeqRow).bind('blur', function() { sc_form_rh_tipo_contrato_afp_trabajador_onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_form_rh_tipo_contrato_afp_trabajador_onchange(this, iSeqRow) })
                                            .bind('focus', function() { sc_form_rh_tipo_contrato_afp_trabajador_onfocus(this, iSeqRow) });
  $('#id_sc_field_porcentaje_ibc' + iSeqRow).bind('blur', function() { sc_form_rh_tipo_contrato_porcentaje_ibc_onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_form_rh_tipo_contrato_porcentaje_ibc_onchange(this, iSeqRow) })
                                            .bind('focus', function() { sc_form_rh_tipo_contrato_porcentaje_ibc_onfocus(this, iSeqRow) });
  $('#id_sc_field_eps_empleador' + iSeqRow).bind('blur', function() { sc_form_rh_tipo_contrato_eps_empleador_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_form_rh_tipo_contrato_eps_empleador_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_form_rh_tipo_contrato_eps_empleador_onfocus(this, iSeqRow) });
  $('#id_sc_field_afp_empleador' + iSeqRow).bind('blur', function() { sc_form_rh_tipo_contrato_afp_empleador_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_form_rh_tipo_contrato_afp_empleador_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_form_rh_tipo_contrato_afp_empleador_onfocus(this, iSeqRow) });
  $('#id_sc_field_cont_apren' + iSeqRow).bind('blur', function() { sc_form_rh_tipo_contrato_cont_apren_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_form_rh_tipo_contrato_cont_apren_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_rh_tipo_contrato_cont_apren_onfocus(this, iSeqRow) });
  $('#id_sc_field_base_minimo' + iSeqRow).bind('blur', function() { sc_form_rh_tipo_contrato_base_minimo_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_form_rh_tipo_contrato_base_minimo_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_rh_tipo_contrato_base_minimo_onfocus(this, iSeqRow) });
  $('#id_sc_field_salud_asumida' + iSeqRow).bind('blur', function() { sc_form_rh_tipo_contrato_salud_asumida_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_form_rh_tipo_contrato_salud_asumida_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_form_rh_tipo_contrato_salud_asumida_onfocus(this, iSeqRow) });
  $('#id_sc_field_pension_asumida' + iSeqRow).bind('blur', function() { sc_form_rh_tipo_contrato_pension_asumida_onblur(this, iSeqRow) })
                                             .bind('change', function() { sc_form_rh_tipo_contrato_pension_asumida_onchange(this, iSeqRow) })
                                             .bind('focus', function() { sc_form_rh_tipo_contrato_pension_asumida_onfocus(this, iSeqRow) });
  $('#id_sc_field_salario_integral' + iSeqRow).bind('blur', function() { sc_form_rh_tipo_contrato_salario_integral_onblur(this, iSeqRow) })
                                              .bind('change', function() { sc_form_rh_tipo_contrato_salario_integral_onchange(this, iSeqRow) })
                                              .bind('focus', function() { sc_form_rh_tipo_contrato_salario_integral_onfocus(this, iSeqRow) });
  $('#id_sc_field_cont_pensionado' + iSeqRow).bind('blur', function() { sc_form_rh_tipo_contrato_cont_pensionado_onblur(this, iSeqRow) })
                                             .bind('change', function() { sc_form_rh_tipo_contrato_cont_pensionado_onchange(this, iSeqRow) })
                                             .bind('focus', function() { sc_form_rh_tipo_contrato_cont_pensionado_onfocus(this, iSeqRow) });
  $('.sc-ui-checkbox-salud_asumida' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-checkbox-pension_asumida' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-checkbox-cont_apren' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-checkbox-cont_pensionado' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-checkbox-base_minimo' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-checkbox-salario_integral' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
} // scJQEventsAdd

function sc_form_rh_tipo_contrato_id_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_tipo_contrato_descripcion_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_tipo_contrato_validate_descripcion();
  scCssBlur(oThis);
}

function sc_form_rh_tipo_contrato_descripcion_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_tipo_contrato_descripcion_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_rh_tipo_contrato_eps_trabajador_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_tipo_contrato_validate_eps_trabajador();
  scCssBlur(oThis);
}

function sc_form_rh_tipo_contrato_eps_trabajador_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_tipo_contrato_eps_trabajador_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_rh_tipo_contrato_afp_trabajador_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_tipo_contrato_validate_afp_trabajador();
  scCssBlur(oThis);
}

function sc_form_rh_tipo_contrato_afp_trabajador_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_tipo_contrato_afp_trabajador_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_rh_tipo_contrato_porcentaje_ibc_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_tipo_contrato_validate_porcentaje_ibc();
  scCssBlur(oThis);
}

function sc_form_rh_tipo_contrato_porcentaje_ibc_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_tipo_contrato_porcentaje_ibc_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_rh_tipo_contrato_eps_empleador_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_tipo_contrato_validate_eps_empleador();
  scCssBlur(oThis);
}

function sc_form_rh_tipo_contrato_eps_empleador_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_tipo_contrato_eps_empleador_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_rh_tipo_contrato_afp_empleador_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_tipo_contrato_validate_afp_empleador();
  scCssBlur(oThis);
}

function sc_form_rh_tipo_contrato_afp_empleador_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_tipo_contrato_afp_empleador_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_rh_tipo_contrato_cont_apren_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_tipo_contrato_validate_cont_apren();
  scCssBlur(oThis);
}

function sc_form_rh_tipo_contrato_cont_apren_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_tipo_contrato_cont_apren_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_rh_tipo_contrato_base_minimo_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_tipo_contrato_validate_base_minimo();
  scCssBlur(oThis);
}

function sc_form_rh_tipo_contrato_base_minimo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_tipo_contrato_base_minimo_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_rh_tipo_contrato_salud_asumida_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_tipo_contrato_validate_salud_asumida();
  scCssBlur(oThis);
}

function sc_form_rh_tipo_contrato_salud_asumida_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_tipo_contrato_salud_asumida_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_rh_tipo_contrato_pension_asumida_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_tipo_contrato_validate_pension_asumida();
  scCssBlur(oThis);
}

function sc_form_rh_tipo_contrato_pension_asumida_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_tipo_contrato_pension_asumida_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_rh_tipo_contrato_salario_integral_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_tipo_contrato_validate_salario_integral();
  scCssBlur(oThis);
}

function sc_form_rh_tipo_contrato_salario_integral_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_tipo_contrato_salario_integral_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_rh_tipo_contrato_cont_pensionado_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_tipo_contrato_validate_cont_pensionado();
  scCssBlur(oThis);
}

function sc_form_rh_tipo_contrato_cont_pensionado_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_tipo_contrato_cont_pensionado_onfocus(oThis, iSeqRow) {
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
	displayChange_field("eps_trabajador", "", status);
	displayChange_field("eps_empleador", "", status);
	displayChange_field("salud_asumida", "", status);
	displayChange_field("afp_trabajador", "", status);
	displayChange_field("afp_empleador", "", status);
	displayChange_field("pension_asumida", "", status);
}

function displayChange_block_2(status) {
	displayChange_field("porcentaje_ibc", "", status);
	displayChange_field("cont_apren", "", status);
	displayChange_field("cont_pensionado", "", status);
	displayChange_field("base_minimo", "", status);
	displayChange_field("salario_integral", "", status);
}

function displayChange_row(row, status) {
	displayChange_field_descripcion(row, status);
	displayChange_field_eps_trabajador(row, status);
	displayChange_field_eps_empleador(row, status);
	displayChange_field_salud_asumida(row, status);
	displayChange_field_afp_trabajador(row, status);
	displayChange_field_afp_empleador(row, status);
	displayChange_field_pension_asumida(row, status);
	displayChange_field_porcentaje_ibc(row, status);
	displayChange_field_cont_apren(row, status);
	displayChange_field_cont_pensionado(row, status);
	displayChange_field_base_minimo(row, status);
	displayChange_field_salario_integral(row, status);
}

function displayChange_field(field, row, status) {
	if ("descripcion" == field) {
		displayChange_field_descripcion(row, status);
	}
	if ("eps_trabajador" == field) {
		displayChange_field_eps_trabajador(row, status);
	}
	if ("eps_empleador" == field) {
		displayChange_field_eps_empleador(row, status);
	}
	if ("salud_asumida" == field) {
		displayChange_field_salud_asumida(row, status);
	}
	if ("afp_trabajador" == field) {
		displayChange_field_afp_trabajador(row, status);
	}
	if ("afp_empleador" == field) {
		displayChange_field_afp_empleador(row, status);
	}
	if ("pension_asumida" == field) {
		displayChange_field_pension_asumida(row, status);
	}
	if ("porcentaje_ibc" == field) {
		displayChange_field_porcentaje_ibc(row, status);
	}
	if ("cont_apren" == field) {
		displayChange_field_cont_apren(row, status);
	}
	if ("cont_pensionado" == field) {
		displayChange_field_cont_pensionado(row, status);
	}
	if ("base_minimo" == field) {
		displayChange_field_base_minimo(row, status);
	}
	if ("salario_integral" == field) {
		displayChange_field_salario_integral(row, status);
	}
}

function displayChange_field_descripcion(row, status) {
}

function displayChange_field_eps_trabajador(row, status) {
}

function displayChange_field_eps_empleador(row, status) {
}

function displayChange_field_salud_asumida(row, status) {
}

function displayChange_field_afp_trabajador(row, status) {
}

function displayChange_field_afp_empleador(row, status) {
}

function displayChange_field_pension_asumida(row, status) {
}

function displayChange_field_porcentaje_ibc(row, status) {
}

function displayChange_field_cont_apren(row, status) {
}

function displayChange_field_cont_pensionado(row, status) {
}

function displayChange_field_base_minimo(row, status) {
}

function displayChange_field_salario_integral(row, status) {
}

function scRecreateSelect2() {
}
function scResetPagesDisplay() {
	$(".sc-form-page").show();
}

function scHidePage(pageNo) {
	$("#id_form_rh_tipo_contrato_form" + pageNo).hide();
}

function scCheckNoPageSelected() {
	if (!$(".sc-form-page").filter(".scTabActive").filter(":visible").length) {
		var inactiveTabs = $(".sc-form-page").filter(".scTabInactive").filter(":visible");
		if (inactiveTabs.length) {
			var tabNo = $(inactiveTabs[0]).attr("id").substr(29);
		}
	}
}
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
                         $(t).html("<a href=\"javascript:nm_mostra_doc('0', '"+rs2+"', 'form_rh_tipo_contrato')\">"+$('#id_read_on_'+field+iSeqRow).text()+"</a>");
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

