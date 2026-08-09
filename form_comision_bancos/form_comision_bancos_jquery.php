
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
  scEventControl_data["tarjeta" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["tipo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["codigo_unico" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cuenta" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["porc_iva_data" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["sede" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["tasa" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["rete_fuente" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["rete_iva" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["rete_ica" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["tarjeta" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tarjeta" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["tipo" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tipo" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["codigo_unico" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["codigo_unico" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cuenta" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cuenta" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["porc_iva_data" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["porc_iva_data" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["sede" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["sede" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["tasa" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tasa" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["rete_fuente" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["rete_fuente" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["rete_iva" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["rete_iva" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["rete_ica" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["rete_ica" + iSeqRow]["change"]) {
    return true;
  }
  return false;
} // scEventControl_active

function scEventControl_onFocus(oField, iSeq) {
  var fieldId, fieldName;
  fieldId = $(oField).attr("id");
  fieldName = fieldId.substr(12);
  scEventControl_data[fieldName]["blur"] = true;
  if ("tipo" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("cuenta" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("sede" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("rete_fuente" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("rete_iva" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("rete_ica" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("cuenta" + iSeq == fieldName) {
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
  $('#id_sc_field_id_comi' + iSeqRow).bind('change', function() { sc_form_comision_bancos_id_comi_onchange(this, iSeqRow) });
  $('#id_sc_field_tarjeta' + iSeqRow).bind('blur', function() { sc_form_comision_bancos_tarjeta_onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_form_comision_bancos_tarjeta_onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_comision_bancos_tarjeta_onfocus(this, iSeqRow) });
  $('#id_sc_field_tasa' + iSeqRow).bind('blur', function() { sc_form_comision_bancos_tasa_onblur(this, iSeqRow) })
                                  .bind('change', function() { sc_form_comision_bancos_tasa_onchange(this, iSeqRow) })
                                  .bind('focus', function() { sc_form_comision_bancos_tasa_onfocus(this, iSeqRow) });
  $('#id_sc_field_rete_fuente' + iSeqRow).bind('blur', function() { sc_form_comision_bancos_rete_fuente_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_form_comision_bancos_rete_fuente_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_comision_bancos_rete_fuente_onfocus(this, iSeqRow) });
  $('#id_sc_field_rete_iva' + iSeqRow).bind('blur', function() { sc_form_comision_bancos_rete_iva_onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_form_comision_bancos_rete_iva_onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_comision_bancos_rete_iva_onfocus(this, iSeqRow) });
  $('#id_sc_field_tipo' + iSeqRow).bind('blur', function() { sc_form_comision_bancos_tipo_onblur(this, iSeqRow) })
                                  .bind('change', function() { sc_form_comision_bancos_tipo_onchange(this, iSeqRow) })
                                  .bind('focus', function() { sc_form_comision_bancos_tipo_onfocus(this, iSeqRow) });
  $('#id_sc_field_rete_ica' + iSeqRow).bind('blur', function() { sc_form_comision_bancos_rete_ica_onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_form_comision_bancos_rete_ica_onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_comision_bancos_rete_ica_onfocus(this, iSeqRow) });
  $('#id_sc_field_cuenta' + iSeqRow).bind('blur', function() { sc_form_comision_bancos_cuenta_onblur(this, iSeqRow) })
                                    .bind('change', function() { sc_form_comision_bancos_cuenta_onchange(this, iSeqRow) })
                                    .bind('focus', function() { sc_form_comision_bancos_cuenta_onfocus(this, iSeqRow) });
  $('#id_sc_field_cuenta_contable' + iSeqRow).bind('change', function() { sc_form_comision_bancos_cuenta_contable_onchange(this, iSeqRow) });
  $('#id_sc_field_codigo_unico' + iSeqRow).bind('blur', function() { sc_form_comision_bancos_codigo_unico_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_form_comision_bancos_codigo_unico_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_comision_bancos_codigo_unico_onfocus(this, iSeqRow) });
  $('#id_sc_field_porc_iva_data' + iSeqRow).bind('blur', function() { sc_form_comision_bancos_porc_iva_data_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_form_comision_bancos_porc_iva_data_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_form_comision_bancos_porc_iva_data_onfocus(this, iSeqRow) });
  $('#id_sc_field_sede' + iSeqRow).bind('blur', function() { sc_form_comision_bancos_sede_onblur(this, iSeqRow) })
                                  .bind('change', function() { sc_form_comision_bancos_sede_onchange(this, iSeqRow) })
                                  .bind('focus', function() { sc_form_comision_bancos_sede_onfocus(this, iSeqRow) });
} // scJQEventsAdd

function sc_form_comision_bancos_id_comi_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_comision_bancos_tarjeta_onblur(oThis, iSeqRow) {
  do_ajax_form_comision_bancos_validate_tarjeta();
  scCssBlur(oThis);
}

function sc_form_comision_bancos_tarjeta_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_comision_bancos_tarjeta_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_comision_bancos_tasa_onblur(oThis, iSeqRow) {
  do_ajax_form_comision_bancos_validate_tasa();
  scCssBlur(oThis);
}

function sc_form_comision_bancos_tasa_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_comision_bancos_tasa_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_comision_bancos_rete_fuente_onblur(oThis, iSeqRow) {
  do_ajax_form_comision_bancos_validate_rete_fuente();
  scCssBlur(oThis);
}

function sc_form_comision_bancos_rete_fuente_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_comision_bancos_rete_fuente_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_comision_bancos_rete_iva_onblur(oThis, iSeqRow) {
  do_ajax_form_comision_bancos_validate_rete_iva();
  scCssBlur(oThis);
}

function sc_form_comision_bancos_rete_iva_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_comision_bancos_rete_iva_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_comision_bancos_tipo_onblur(oThis, iSeqRow) {
  do_ajax_form_comision_bancos_validate_tipo();
  scCssBlur(oThis);
}

function sc_form_comision_bancos_tipo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_comision_bancos_tipo_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_comision_bancos_rete_ica_onblur(oThis, iSeqRow) {
  do_ajax_form_comision_bancos_validate_rete_ica();
  scCssBlur(oThis);
}

function sc_form_comision_bancos_rete_ica_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_comision_bancos_rete_ica_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_comision_bancos_cuenta_onblur(oThis, iSeqRow) {
  do_ajax_form_comision_bancos_validate_cuenta();
  scCssBlur(oThis);
}

function sc_form_comision_bancos_cuenta_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_form_comision_bancos_event_cuenta_onchange();
}

function sc_form_comision_bancos_cuenta_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_comision_bancos_cuenta_contable_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_comision_bancos_codigo_unico_onblur(oThis, iSeqRow) {
  do_ajax_form_comision_bancos_validate_codigo_unico();
  scCssBlur(oThis);
}

function sc_form_comision_bancos_codigo_unico_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_comision_bancos_codigo_unico_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_comision_bancos_porc_iva_data_onblur(oThis, iSeqRow) {
  do_ajax_form_comision_bancos_validate_porc_iva_data();
  scCssBlur(oThis);
}

function sc_form_comision_bancos_porc_iva_data_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_comision_bancos_porc_iva_data_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_comision_bancos_sede_onblur(oThis, iSeqRow) {
  do_ajax_form_comision_bancos_validate_sede();
  scCssBlur(oThis);
}

function sc_form_comision_bancos_sede_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_comision_bancos_sede_onfocus(oThis, iSeqRow) {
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
	displayChange_field("tarjeta", "", status);
	displayChange_field("tipo", "", status);
	displayChange_field("codigo_unico", "", status);
}

function displayChange_block_1(status) {
	displayChange_field("cuenta", "", status);
	displayChange_field("porc_iva_data", "", status);
	displayChange_field("sede", "", status);
}

function displayChange_block_2(status) {
	displayChange_field("tasa", "", status);
	displayChange_field("rete_fuente", "", status);
	displayChange_field("rete_iva", "", status);
	displayChange_field("rete_ica", "", status);
}

function displayChange_row(row, status) {
	displayChange_field_tarjeta(row, status);
	displayChange_field_tipo(row, status);
	displayChange_field_codigo_unico(row, status);
	displayChange_field_cuenta(row, status);
	displayChange_field_porc_iva_data(row, status);
	displayChange_field_sede(row, status);
	displayChange_field_tasa(row, status);
	displayChange_field_rete_fuente(row, status);
	displayChange_field_rete_iva(row, status);
	displayChange_field_rete_ica(row, status);
}

function displayChange_field(field, row, status) {
	if ("tarjeta" == field) {
		displayChange_field_tarjeta(row, status);
	}
	if ("tipo" == field) {
		displayChange_field_tipo(row, status);
	}
	if ("codigo_unico" == field) {
		displayChange_field_codigo_unico(row, status);
	}
	if ("cuenta" == field) {
		displayChange_field_cuenta(row, status);
	}
	if ("porc_iva_data" == field) {
		displayChange_field_porc_iva_data(row, status);
	}
	if ("sede" == field) {
		displayChange_field_sede(row, status);
	}
	if ("tasa" == field) {
		displayChange_field_tasa(row, status);
	}
	if ("rete_fuente" == field) {
		displayChange_field_rete_fuente(row, status);
	}
	if ("rete_iva" == field) {
		displayChange_field_rete_iva(row, status);
	}
	if ("rete_ica" == field) {
		displayChange_field_rete_ica(row, status);
	}
}

function displayChange_field_tarjeta(row, status) {
}

function displayChange_field_tipo(row, status) {
}

function displayChange_field_codigo_unico(row, status) {
}

function displayChange_field_cuenta(row, status) {
}

function displayChange_field_porc_iva_data(row, status) {
}

function displayChange_field_sede(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_sede__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_sede" + row).select2("destroy");
		}
		scJQSelect2Add(row, "sede");
	}
}

function displayChange_field_tasa(row, status) {
}

function displayChange_field_rete_fuente(row, status) {
}

function displayChange_field_rete_iva(row, status) {
}

function displayChange_field_rete_ica(row, status) {
}

function scRecreateSelect2() {
	displayChange_field_sede("all", "on");
}
function scResetPagesDisplay() {
	$(".sc-form-page").show();
}

function scHidePage(pageNo) {
	$("#id_form_comision_bancos_form" + pageNo).hide();
}

function scCheckNoPageSelected() {
	if (!$(".sc-form-page").filter(".scTabActive").filter(":visible").length) {
		var inactiveTabs = $(".sc-form-page").filter(".scTabInactive").filter(":visible");
		if (inactiveTabs.length) {
			var tabNo = $(inactiveTabs[0]).attr("id").substr(28);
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
                         $(t).html("<a href=\"javascript:nm_mostra_doc('0', '"+rs2+"', 'form_comision_bancos')\">"+$('#id_read_on_'+field+iSeqRow).text()+"</a>");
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
  if (null == specificField || "sede" == specificField) {
    scJQSelect2Add_sede(seqRow);
  }
} // scJQSelect2Add

function scJQSelect2Add_sede(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_sede_obj" : "#id_sc_field_sede" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_sede_obj',
      dropdownCssClass: 'css_sede_obj',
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
  setTimeout(function () { if ('function' == typeof displayChange_field_sede) { displayChange_field_sede(iLine, "on"); } }, 150);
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

