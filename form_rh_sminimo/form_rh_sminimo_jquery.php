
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
  scEventControl_data["avigente" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["smlv" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["auxtra" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["sminimointegral" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["tope_aux_tra" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["tope_max_cotss" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["uvt" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["tope_renta_excenta" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["lim_rent_infretefuente" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["porc_renta_trab_exenta" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["concepto_rete" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["avigente" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["avigente" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["smlv" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["smlv" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["auxtra" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["auxtra" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["sminimointegral" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["sminimointegral" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["tope_aux_tra" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tope_aux_tra" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["tope_max_cotss" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tope_max_cotss" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["uvt" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["uvt" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["tope_renta_excenta" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tope_renta_excenta" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["lim_rent_infretefuente" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["lim_rent_infretefuente" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["porc_renta_trab_exenta" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["porc_renta_trab_exenta" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["concepto_rete" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["concepto_rete" + iSeqRow]["change"]) {
    return true;
  }
  return false;
} // scEventControl_active

function scEventControl_onFocus(oField, iSeq) {
  var fieldId, fieldName;
  fieldId = $(oField).attr("id");
  fieldName = fieldId.substr(12);
  scEventControl_data[fieldName]["blur"] = true;
  if ("concepto_rete" + iSeq == fieldName) {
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
  $('#id_sc_field_id_sminimo' + iSeqRow).bind('change', function() { sc_form_rh_sminimo_id_sminimo_onchange(this, iSeqRow) });
  $('#id_sc_field_avigente_dia' + iSeqRow).bind('blur', function() { sc_form_rh_sminimo_avigente_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_form_rh_sminimo_avigente_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_rh_sminimo_avigente_onfocus(this, iSeqRow) });
  $('#id_sc_field_avigente_mes' + iSeqRow).bind('blur', function() { sc_form_rh_sminimo_avigente_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_form_rh_sminimo_avigente_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_rh_sminimo_avigente_onfocus(this, iSeqRow) });
  $('#id_sc_field_avigente_ano' + iSeqRow).bind('blur', function() { sc_form_rh_sminimo_avigente_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_form_rh_sminimo_avigente_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_rh_sminimo_avigente_onfocus(this, iSeqRow) });
  $('#id_sc_field_smlv' + iSeqRow).bind('blur', function() { sc_form_rh_sminimo_smlv_onblur(this, iSeqRow) })
                                  .bind('change', function() { sc_form_rh_sminimo_smlv_onchange(this, iSeqRow) })
                                  .bind('focus', function() { sc_form_rh_sminimo_smlv_onfocus(this, iSeqRow) });
  $('#id_sc_field_auxtra' + iSeqRow).bind('blur', function() { sc_form_rh_sminimo_auxtra_onblur(this, iSeqRow) })
                                    .bind('change', function() { sc_form_rh_sminimo_auxtra_onchange(this, iSeqRow) })
                                    .bind('focus', function() { sc_form_rh_sminimo_auxtra_onfocus(this, iSeqRow) });
  $('#id_sc_field_sminimointegral' + iSeqRow).bind('blur', function() { sc_form_rh_sminimo_sminimointegral_onblur(this, iSeqRow) })
                                             .bind('change', function() { sc_form_rh_sminimo_sminimointegral_onchange(this, iSeqRow) })
                                             .bind('focus', function() { sc_form_rh_sminimo_sminimointegral_onfocus(this, iSeqRow) });
  $('#id_sc_field_tope_aux_tra' + iSeqRow).bind('blur', function() { sc_form_rh_sminimo_tope_aux_tra_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_form_rh_sminimo_tope_aux_tra_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_rh_sminimo_tope_aux_tra_onfocus(this, iSeqRow) });
  $('#id_sc_field_tope_max_cotss' + iSeqRow).bind('blur', function() { sc_form_rh_sminimo_tope_max_cotss_onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_form_rh_sminimo_tope_max_cotss_onchange(this, iSeqRow) })
                                            .bind('focus', function() { sc_form_rh_sminimo_tope_max_cotss_onfocus(this, iSeqRow) });
  $('#id_sc_field_uvt' + iSeqRow).bind('blur', function() { sc_form_rh_sminimo_uvt_onblur(this, iSeqRow) })
                                 .bind('change', function() { sc_form_rh_sminimo_uvt_onchange(this, iSeqRow) })
                                 .bind('focus', function() { sc_form_rh_sminimo_uvt_onfocus(this, iSeqRow) });
  $('#id_sc_field_tope_renta_excenta' + iSeqRow).bind('blur', function() { sc_form_rh_sminimo_tope_renta_excenta_onblur(this, iSeqRow) })
                                                .bind('change', function() { sc_form_rh_sminimo_tope_renta_excenta_onchange(this, iSeqRow) })
                                                .bind('focus', function() { sc_form_rh_sminimo_tope_renta_excenta_onfocus(this, iSeqRow) });
  $('#id_sc_field_lim_rent_infretefuente' + iSeqRow).bind('blur', function() { sc_form_rh_sminimo_lim_rent_infretefuente_onblur(this, iSeqRow) })
                                                    .bind('change', function() { sc_form_rh_sminimo_lim_rent_infretefuente_onchange(this, iSeqRow) })
                                                    .bind('focus', function() { sc_form_rh_sminimo_lim_rent_infretefuente_onfocus(this, iSeqRow) });
  $('#id_sc_field_porc_renta_trab_exenta' + iSeqRow).bind('blur', function() { sc_form_rh_sminimo_porc_renta_trab_exenta_onblur(this, iSeqRow) })
                                                    .bind('change', function() { sc_form_rh_sminimo_porc_renta_trab_exenta_onchange(this, iSeqRow) })
                                                    .bind('focus', function() { sc_form_rh_sminimo_porc_renta_trab_exenta_onfocus(this, iSeqRow) });
  $('#id_sc_field_concepto_rete' + iSeqRow).bind('blur', function() { sc_form_rh_sminimo_concepto_rete_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_form_rh_sminimo_concepto_rete_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_form_rh_sminimo_concepto_rete_onfocus(this, iSeqRow) });
} // scJQEventsAdd

function sc_form_rh_sminimo_id_sminimo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_sminimo_avigente_onblur(oThis, iSeqRow) {
  scCssBlur(oThis);
}

function sc_form_rh_sminimo_avigente_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_sminimo_avigente_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_rh_sminimo_smlv_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_sminimo_validate_smlv();
  scCssBlur(oThis);
}

function sc_form_rh_sminimo_smlv_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_sminimo_smlv_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_rh_sminimo_auxtra_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_sminimo_validate_auxtra();
  scCssBlur(oThis);
}

function sc_form_rh_sminimo_auxtra_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_sminimo_auxtra_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_rh_sminimo_sminimointegral_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_sminimo_validate_sminimointegral();
  scCssBlur(oThis);
}

function sc_form_rh_sminimo_sminimointegral_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_sminimo_sminimointegral_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_rh_sminimo_tope_aux_tra_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_sminimo_validate_tope_aux_tra();
  scCssBlur(oThis);
}

function sc_form_rh_sminimo_tope_aux_tra_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_sminimo_tope_aux_tra_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_rh_sminimo_tope_max_cotss_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_sminimo_validate_tope_max_cotss();
  scCssBlur(oThis);
}

function sc_form_rh_sminimo_tope_max_cotss_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_sminimo_tope_max_cotss_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_rh_sminimo_uvt_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_sminimo_validate_uvt();
  scCssBlur(oThis);
}

function sc_form_rh_sminimo_uvt_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_sminimo_uvt_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_rh_sminimo_tope_renta_excenta_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_sminimo_validate_tope_renta_excenta();
  scCssBlur(oThis);
}

function sc_form_rh_sminimo_tope_renta_excenta_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_sminimo_tope_renta_excenta_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_rh_sminimo_lim_rent_infretefuente_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_sminimo_validate_lim_rent_infretefuente();
  scCssBlur(oThis);
}

function sc_form_rh_sminimo_lim_rent_infretefuente_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_sminimo_lim_rent_infretefuente_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_rh_sminimo_porc_renta_trab_exenta_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_sminimo_validate_porc_renta_trab_exenta();
  scCssBlur(oThis);
}

function sc_form_rh_sminimo_porc_renta_trab_exenta_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_sminimo_porc_renta_trab_exenta_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_rh_sminimo_concepto_rete_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_sminimo_validate_concepto_rete();
  scCssBlur(oThis);
}

function sc_form_rh_sminimo_concepto_rete_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_sminimo_concepto_rete_onfocus(oThis, iSeqRow) {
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
	displayChange_field("avigente", "", status);
}

function displayChange_block_1(status) {
	displayChange_field("smlv", "", status);
	displayChange_field("auxtra", "", status);
	displayChange_field("sminimointegral", "", status);
	displayChange_field("tope_aux_tra", "", status);
	displayChange_field("tope_max_cotss", "", status);
	displayChange_field("uvt", "", status);
	displayChange_field("tope_renta_excenta", "", status);
	displayChange_field("lim_rent_infretefuente", "", status);
	displayChange_field("porc_renta_trab_exenta", "", status);
	displayChange_field("concepto_rete", "", status);
}

function displayChange_row(row, status) {
	displayChange_field_avigente(row, status);
	displayChange_field_smlv(row, status);
	displayChange_field_auxtra(row, status);
	displayChange_field_sminimointegral(row, status);
	displayChange_field_tope_aux_tra(row, status);
	displayChange_field_tope_max_cotss(row, status);
	displayChange_field_uvt(row, status);
	displayChange_field_tope_renta_excenta(row, status);
	displayChange_field_lim_rent_infretefuente(row, status);
	displayChange_field_porc_renta_trab_exenta(row, status);
	displayChange_field_concepto_rete(row, status);
}

function displayChange_field(field, row, status) {
	if ("avigente" == field) {
		displayChange_field_avigente(row, status);
	}
	if ("smlv" == field) {
		displayChange_field_smlv(row, status);
	}
	if ("auxtra" == field) {
		displayChange_field_auxtra(row, status);
	}
	if ("sminimointegral" == field) {
		displayChange_field_sminimointegral(row, status);
	}
	if ("tope_aux_tra" == field) {
		displayChange_field_tope_aux_tra(row, status);
	}
	if ("tope_max_cotss" == field) {
		displayChange_field_tope_max_cotss(row, status);
	}
	if ("uvt" == field) {
		displayChange_field_uvt(row, status);
	}
	if ("tope_renta_excenta" == field) {
		displayChange_field_tope_renta_excenta(row, status);
	}
	if ("lim_rent_infretefuente" == field) {
		displayChange_field_lim_rent_infretefuente(row, status);
	}
	if ("porc_renta_trab_exenta" == field) {
		displayChange_field_porc_renta_trab_exenta(row, status);
	}
	if ("concepto_rete" == field) {
		displayChange_field_concepto_rete(row, status);
	}
}

function displayChange_field_avigente(row, status) {
}

function displayChange_field_smlv(row, status) {
}

function displayChange_field_auxtra(row, status) {
}

function displayChange_field_sminimointegral(row, status) {
}

function displayChange_field_tope_aux_tra(row, status) {
}

function displayChange_field_tope_max_cotss(row, status) {
}

function displayChange_field_uvt(row, status) {
}

function displayChange_field_tope_renta_excenta(row, status) {
}

function displayChange_field_lim_rent_infretefuente(row, status) {
}

function displayChange_field_porc_renta_trab_exenta(row, status) {
}

function displayChange_field_concepto_rete(row, status) {
}

function scRecreateSelect2() {
}
function scResetPagesDisplay() {
	$(".sc-form-page").show();
}

function scHidePage(pageNo) {
	$("#id_form_rh_sminimo_form" + pageNo).hide();
}

function scCheckNoPageSelected() {
	if (!$(".sc-form-page").filter(".scTabActive").filter(":visible").length) {
		var inactiveTabs = $(".sc-form-page").filter(".scTabInactive").filter(":visible");
		if (inactiveTabs.length) {
			var tabNo = $(inactiveTabs[0]).attr("id").substr(23);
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
                         $(t).html("<a href=\"javascript:nm_mostra_doc('0', '"+rs2+"', 'form_rh_sminimo')\">"+$('#id_read_on_'+field+iSeqRow).text()+"</a>");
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
});
function scJQElementsAdd(iLine) {
  scJQEventsAdd(iLine);
  scEventControl_init(iLine);
  scJQUploadAdd(iLine);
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

