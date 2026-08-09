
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
  scEventControl_data["banco" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["nombre" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["activa" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["tipo_cuenta" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["saldo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["responsable" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cuanta_contable" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["new" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cta_contable_niff" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["banco" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["banco" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["nombre" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["nombre" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["activa" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["activa" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["tipo_cuenta" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tipo_cuenta" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["saldo" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["saldo" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["responsable" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["responsable" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cuanta_contable" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cuanta_contable" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["new" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["new" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cta_contable_niff" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cta_contable_niff" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["responsable" + iSeqRow]["autocomp"]) {
    return true;
  }
  if (scEventControl_data["cuanta_contable" + iSeqRow]["autocomp"]) {
    return true;
  }
  if (scEventControl_data["cta_contable_niff" + iSeqRow]["autocomp"]) {
    return true;
  }
  return false;
} // scEventControl_active

function scEventControl_onFocus(oField, iSeq) {
  var fieldId, fieldName;
  fieldId = $(oField).attr("id");
  fieldName = fieldId.substr(12);
  scEventControl_data[fieldName]["blur"] = true;
  if ("banco" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("activa" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("tipo_cuenta" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("transfer" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("tipo_cuenta" + iSeq == fieldName) {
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
  $('#id_sc_field_id_cuenta' + iSeqRow).bind('change', function() { sc_form_cuentas_bancarias_caja_mayor_id_cuenta_onchange(this, iSeqRow) });
  $('#id_sc_field_banco' + iSeqRow).bind('blur', function() { sc_form_cuentas_bancarias_caja_mayor_banco_onblur(this, iSeqRow) })
                                   .bind('change', function() { sc_form_cuentas_bancarias_caja_mayor_banco_onchange(this, iSeqRow) })
                                   .bind('focus', function() { sc_form_cuentas_bancarias_caja_mayor_banco_onfocus(this, iSeqRow) });
  $('#id_sc_field_sucursal' + iSeqRow).bind('change', function() { sc_form_cuentas_bancarias_caja_mayor_sucursal_onchange(this, iSeqRow) });
  $('#id_sc_field_tipo_cuenta' + iSeqRow).bind('blur', function() { sc_form_cuentas_bancarias_caja_mayor_tipo_cuenta_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_form_cuentas_bancarias_caja_mayor_tipo_cuenta_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_cuentas_bancarias_caja_mayor_tipo_cuenta_onfocus(this, iSeqRow) });
  $('#id_sc_field_numero_cuenta' + iSeqRow).bind('change', function() { sc_form_cuentas_bancarias_caja_mayor_numero_cuenta_onchange(this, iSeqRow) });
  $('#id_sc_field_excenta' + iSeqRow).bind('change', function() { sc_form_cuentas_bancarias_caja_mayor_excenta_onchange(this, iSeqRow) });
  $('#id_sc_field_porcentaje_imp' + iSeqRow).bind('change', function() { sc_form_cuentas_bancarias_caja_mayor_porcentaje_imp_onchange(this, iSeqRow) });
  $('#id_sc_field_cheque_ini' + iSeqRow).bind('change', function() { sc_form_cuentas_bancarias_caja_mayor_cheque_ini_onchange(this, iSeqRow) });
  $('#id_sc_field_cheque_fin' + iSeqRow).bind('change', function() { sc_form_cuentas_bancarias_caja_mayor_cheque_fin_onchange(this, iSeqRow) });
  $('#id_sc_field_nombre' + iSeqRow).bind('blur', function() { sc_form_cuentas_bancarias_caja_mayor_nombre_onblur(this, iSeqRow) })
                                    .bind('change', function() { sc_form_cuentas_bancarias_caja_mayor_nombre_onchange(this, iSeqRow) })
                                    .bind('focus', function() { sc_form_cuentas_bancarias_caja_mayor_nombre_onfocus(this, iSeqRow) });
  $('#id_sc_field_activa' + iSeqRow).bind('blur', function() { sc_form_cuentas_bancarias_caja_mayor_activa_onblur(this, iSeqRow) })
                                    .bind('change', function() { sc_form_cuentas_bancarias_caja_mayor_activa_onchange(this, iSeqRow) })
                                    .bind('focus', function() { sc_form_cuentas_bancarias_caja_mayor_activa_onfocus(this, iSeqRow) });
  $('#id_sc_field_conse_actual' + iSeqRow).bind('change', function() { sc_form_cuentas_bancarias_caja_mayor_conse_actual_onchange(this, iSeqRow) });
  $('#id_sc_field_responsable' + iSeqRow).bind('blur', function() { sc_form_cuentas_bancarias_caja_mayor_responsable_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_form_cuentas_bancarias_caja_mayor_responsable_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_cuentas_bancarias_caja_mayor_responsable_onfocus(this, iSeqRow) });
  $('#id_sc_field_cuanta_contable' + iSeqRow).bind('blur', function() { sc_form_cuentas_bancarias_caja_mayor_cuanta_contable_onblur(this, iSeqRow) })
                                             .bind('change', function() { sc_form_cuentas_bancarias_caja_mayor_cuanta_contable_onchange(this, iSeqRow) })
                                             .bind('focus', function() { sc_form_cuentas_bancarias_caja_mayor_cuanta_contable_onfocus(this, iSeqRow) });
  $('#id_sc_field_saldo' + iSeqRow).bind('blur', function() { sc_form_cuentas_bancarias_caja_mayor_saldo_onblur(this, iSeqRow) })
                                   .bind('change', function() { sc_form_cuentas_bancarias_caja_mayor_saldo_onchange(this, iSeqRow) })
                                   .bind('focus', function() { sc_form_cuentas_bancarias_caja_mayor_saldo_onfocus(this, iSeqRow) });
  $('#id_sc_field_band' + iSeqRow).bind('change', function() { sc_form_cuentas_bancarias_caja_mayor_band_onchange(this, iSeqRow) });
  $('#id_sc_field_cupo' + iSeqRow).bind('change', function() { sc_form_cuentas_bancarias_caja_mayor_cupo_onchange(this, iSeqRow) });
  $('#id_sc_field_cta_contable_niff' + iSeqRow).bind('blur', function() { sc_form_cuentas_bancarias_caja_mayor_cta_contable_niff_onblur(this, iSeqRow) })
                                               .bind('change', function() { sc_form_cuentas_bancarias_caja_mayor_cta_contable_niff_onchange(this, iSeqRow) })
                                               .bind('focus', function() { sc_form_cuentas_bancarias_caja_mayor_cta_contable_niff_onfocus(this, iSeqRow) });
  $('#id_sc_field_sobregiro' + iSeqRow).bind('change', function() { sc_form_cuentas_bancarias_caja_mayor_sobregiro_onchange(this, iSeqRow) });
  $('#id_sc_field_contable_sobregiro' + iSeqRow).bind('change', function() { sc_form_cuentas_bancarias_caja_mayor_contable_sobregiro_onchange(this, iSeqRow) });
  $('#id_sc_field_transfer' + iSeqRow).bind('change', function() { sc_form_cuentas_bancarias_caja_mayor_transfer_onchange(this, iSeqRow) });
  $('#id_sc_field_new' + iSeqRow).bind('blur', function() { sc_form_cuentas_bancarias_caja_mayor_new_onblur(this, iSeqRow) })
                                 .bind('change', function() { sc_form_cuentas_bancarias_caja_mayor_new_onchange(this, iSeqRow) })
                                 .bind('focus', function() { sc_form_cuentas_bancarias_caja_mayor_new_onfocus(this, iSeqRow) });
  $('.sc-ui-radio-excenta' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-radio-band' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
} // scJQEventsAdd

function sc_form_cuentas_bancarias_caja_mayor_id_cuenta_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_cuentas_bancarias_caja_mayor_banco_onblur(oThis, iSeqRow) {
  do_ajax_form_cuentas_bancarias_caja_mayor_validate_banco();
  scCssBlur(oThis);
}

function sc_form_cuentas_bancarias_caja_mayor_banco_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_cuentas_bancarias_caja_mayor_banco_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_cuentas_bancarias_caja_mayor_sucursal_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_cuentas_bancarias_caja_mayor_tipo_cuenta_onblur(oThis, iSeqRow) {
  do_ajax_form_cuentas_bancarias_caja_mayor_validate_tipo_cuenta();
  scCssBlur(oThis);
}

function sc_form_cuentas_bancarias_caja_mayor_tipo_cuenta_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_form_cuentas_bancarias_caja_mayor_event_tipo_cuenta_onchange();
}

function sc_form_cuentas_bancarias_caja_mayor_tipo_cuenta_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_cuentas_bancarias_caja_mayor_numero_cuenta_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_cuentas_bancarias_caja_mayor_excenta_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_cuentas_bancarias_caja_mayor_porcentaje_imp_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_cuentas_bancarias_caja_mayor_cheque_ini_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_cuentas_bancarias_caja_mayor_cheque_fin_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_cuentas_bancarias_caja_mayor_nombre_onblur(oThis, iSeqRow) {
  do_ajax_form_cuentas_bancarias_caja_mayor_validate_nombre();
  scCssBlur(oThis);
}

function sc_form_cuentas_bancarias_caja_mayor_nombre_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_cuentas_bancarias_caja_mayor_nombre_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_cuentas_bancarias_caja_mayor_activa_onblur(oThis, iSeqRow) {
  do_ajax_form_cuentas_bancarias_caja_mayor_validate_activa();
  scCssBlur(oThis);
}

function sc_form_cuentas_bancarias_caja_mayor_activa_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_cuentas_bancarias_caja_mayor_activa_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_cuentas_bancarias_caja_mayor_conse_actual_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_cuentas_bancarias_caja_mayor_responsable_onblur(oThis, iSeqRow) {
  do_ajax_form_cuentas_bancarias_caja_mayor_validate_responsable();
  scCssBlur(oThis);
}

function sc_form_cuentas_bancarias_caja_mayor_responsable_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_cuentas_bancarias_caja_mayor_responsable_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_form_cuentas_bancarias_caja_mayor_cuanta_contable_onblur(oThis, iSeqRow) {
  do_ajax_form_cuentas_bancarias_caja_mayor_validate_cuanta_contable();
  scCssBlur(oThis);
}

function sc_form_cuentas_bancarias_caja_mayor_cuanta_contable_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_cuentas_bancarias_caja_mayor_cuanta_contable_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_form_cuentas_bancarias_caja_mayor_saldo_onblur(oThis, iSeqRow) {
  do_ajax_form_cuentas_bancarias_caja_mayor_validate_saldo();
  scCssBlur(oThis);
}

function sc_form_cuentas_bancarias_caja_mayor_saldo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_cuentas_bancarias_caja_mayor_saldo_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_cuentas_bancarias_caja_mayor_band_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_cuentas_bancarias_caja_mayor_cupo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_cuentas_bancarias_caja_mayor_cta_contable_niff_onblur(oThis, iSeqRow) {
  do_ajax_form_cuentas_bancarias_caja_mayor_validate_cta_contable_niff();
  scCssBlur(oThis);
}

function sc_form_cuentas_bancarias_caja_mayor_cta_contable_niff_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_cuentas_bancarias_caja_mayor_cta_contable_niff_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_form_cuentas_bancarias_caja_mayor_sobregiro_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_cuentas_bancarias_caja_mayor_contable_sobregiro_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_cuentas_bancarias_caja_mayor_transfer_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_cuentas_bancarias_caja_mayor_new_onblur(oThis, iSeqRow) {
  do_ajax_form_cuentas_bancarias_caja_mayor_validate_new();
  scCssBlur(oThis);
}

function sc_form_cuentas_bancarias_caja_mayor_new_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_cuentas_bancarias_caja_mayor_new_onfocus(oThis, iSeqRow) {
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
	displayChange_field("banco", "", status);
	displayChange_field("nombre", "", status);
	displayChange_field("activa", "", status);
	displayChange_field("tipo_cuenta", "", status);
}

function displayChange_block_1(status) {
	displayChange_field("saldo", "", status);
	displayChange_field("responsable", "", status);
}

function displayChange_block_2(status) {
	displayChange_field("cuanta_contable", "", status);
	displayChange_field("new", "", status);
	displayChange_field("cta_contable_niff", "", status);
}

function displayChange_row(row, status) {
	displayChange_field_banco(row, status);
	displayChange_field_nombre(row, status);
	displayChange_field_activa(row, status);
	displayChange_field_tipo_cuenta(row, status);
	displayChange_field_saldo(row, status);
	displayChange_field_responsable(row, status);
	displayChange_field_cuanta_contable(row, status);
	displayChange_field_new(row, status);
	displayChange_field_cta_contable_niff(row, status);
}

function displayChange_field(field, row, status) {
	if ("banco" == field) {
		displayChange_field_banco(row, status);
	}
	if ("nombre" == field) {
		displayChange_field_nombre(row, status);
	}
	if ("activa" == field) {
		displayChange_field_activa(row, status);
	}
	if ("tipo_cuenta" == field) {
		displayChange_field_tipo_cuenta(row, status);
	}
	if ("saldo" == field) {
		displayChange_field_saldo(row, status);
	}
	if ("responsable" == field) {
		displayChange_field_responsable(row, status);
	}
	if ("cuanta_contable" == field) {
		displayChange_field_cuanta_contable(row, status);
	}
	if ("new" == field) {
		displayChange_field_new(row, status);
	}
	if ("cta_contable_niff" == field) {
		displayChange_field_cta_contable_niff(row, status);
	}
}

function displayChange_field_banco(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_banco__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_banco" + row).select2("destroy");
		}
		scJQSelect2Add(row, "banco");
	}
}

function displayChange_field_nombre(row, status) {
}

function displayChange_field_activa(row, status) {
}

function displayChange_field_tipo_cuenta(row, status) {
}

function displayChange_field_saldo(row, status) {
}

function displayChange_field_responsable(row, status) {
}

function displayChange_field_cuanta_contable(row, status) {
}

function displayChange_field_new(row, status) {
}

function displayChange_field_cta_contable_niff(row, status) {
}

function scRecreateSelect2() {
	displayChange_field_banco("all", "on");
}
function scResetPagesDisplay() {
	$(".sc-form-page").show();
}

function scHidePage(pageNo) {
	$("#id_form_cuentas_bancarias_caja_mayor_form" + pageNo).hide();
}

function scCheckNoPageSelected() {
	if (!$(".sc-form-page").filter(".scTabActive").filter(":visible").length) {
		var inactiveTabs = $(".sc-form-page").filter(".scTabInactive").filter(":visible");
		if (inactiveTabs.length) {
			var tabNo = $(inactiveTabs[0]).attr("id").substr(41);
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
                         $(t).html("<a href=\"javascript:nm_mostra_doc('0', '"+rs2+"', 'form_cuentas_bancarias_caja_mayor')\">"+$('#id_read_on_'+field+iSeqRow).text()+"</a>");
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
  if (null == specificField || "banco" == specificField) {
    scJQSelect2Add_banco(seqRow);
  }
  if (null == specificField || "transfer" == specificField) {
    scJQSelect2Add_transfer(seqRow);
  }
} // scJQSelect2Add

function scJQSelect2Add_banco(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_banco_obj" : "#id_sc_field_banco" + seqRow;
  $(elemSelector).select2(
    {
      minimumResultsForSearch: Infinity,
      containerCssClass: 'css_banco_obj',
      dropdownCssClass: 'css_banco_obj',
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

function scJQSelect2Add_transfer(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_transfer_obj" : "#id_sc_field_transfer" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_transfer_obj',
      dropdownCssClass: 'css_transfer_obj',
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
  setTimeout(function () { if ('function' == typeof displayChange_field_banco) { displayChange_field_banco(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_transfer) { displayChange_field_transfer(iLine, "on"); } }, 150);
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

