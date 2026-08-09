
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
  scEventControl_data["formato_id" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["concepto_id" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["columna" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["base_minima" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["tipo_informacion" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["origen" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cuentas" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["formato_id" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["formato_id" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["concepto_id" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["concepto_id" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["columna" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["columna" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["base_minima" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["base_minima" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["tipo_informacion" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tipo_informacion" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["origen" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["origen" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cuentas" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cuentas" + iSeqRow]["change"]) {
    return true;
  }
  return false;
} // scEventControl_active

function scEventControl_onFocus(oField, iSeq) {
  var fieldId, fieldName;
  fieldId = $(oField).attr("id");
  fieldName = fieldId.substr(12);
  scEventControl_data[fieldName]["blur"] = true;
  if ("formato_id" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("concepto_id" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("tipo_informacion" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("origen" + iSeq == fieldName) {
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
  $('#id_sc_field_id' + iSeqRow).bind('change', function() { sc_form_dian_relacion_id_onchange(this, iSeqRow) });
  $('#id_sc_field_formato_id' + iSeqRow).bind('blur', function() { sc_form_dian_relacion_formato_id_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_form_dian_relacion_formato_id_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_dian_relacion_formato_id_onfocus(this, iSeqRow) });
  $('#id_sc_field_concepto_id' + iSeqRow).bind('blur', function() { sc_form_dian_relacion_concepto_id_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_form_dian_relacion_concepto_id_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_dian_relacion_concepto_id_onfocus(this, iSeqRow) });
  $('#id_sc_field_columna' + iSeqRow).bind('blur', function() { sc_form_dian_relacion_columna_onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_form_dian_relacion_columna_onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_dian_relacion_columna_onfocus(this, iSeqRow) });
  $('#id_sc_field_tipo_informacion' + iSeqRow).bind('blur', function() { sc_form_dian_relacion_tipo_informacion_onblur(this, iSeqRow) })
                                              .bind('change', function() { sc_form_dian_relacion_tipo_informacion_onchange(this, iSeqRow) })
                                              .bind('focus', function() { sc_form_dian_relacion_tipo_informacion_onfocus(this, iSeqRow) });
  $('#id_sc_field_origen' + iSeqRow).bind('blur', function() { sc_form_dian_relacion_origen_onblur(this, iSeqRow) })
                                    .bind('change', function() { sc_form_dian_relacion_origen_onchange(this, iSeqRow) })
                                    .bind('focus', function() { sc_form_dian_relacion_origen_onfocus(this, iSeqRow) });
  $('#id_sc_field_base_minima' + iSeqRow).bind('blur', function() { sc_form_dian_relacion_base_minima_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_form_dian_relacion_base_minima_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_dian_relacion_base_minima_onfocus(this, iSeqRow) });
  $('#id_sc_field_cuentas' + iSeqRow).bind('blur', function() { sc_form_dian_relacion_cuentas_onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_form_dian_relacion_cuentas_onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_dian_relacion_cuentas_onfocus(this, iSeqRow) });
} // scJQEventsAdd

function sc_form_dian_relacion_id_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_dian_relacion_formato_id_onblur(oThis, iSeqRow) {
  do_ajax_form_dian_relacion_validate_formato_id();
  scCssBlur(oThis);
}

function sc_form_dian_relacion_formato_id_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_form_dian_relacion_refresh_formato_id();
}

function sc_form_dian_relacion_formato_id_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_dian_relacion_concepto_id_onblur(oThis, iSeqRow) {
  do_ajax_form_dian_relacion_validate_concepto_id();
  scCssBlur(oThis);
}

function sc_form_dian_relacion_concepto_id_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_dian_relacion_concepto_id_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_dian_relacion_columna_onblur(oThis, iSeqRow) {
  do_ajax_form_dian_relacion_validate_columna();
  scCssBlur(oThis);
}

function sc_form_dian_relacion_columna_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_dian_relacion_columna_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_dian_relacion_tipo_informacion_onblur(oThis, iSeqRow) {
  do_ajax_form_dian_relacion_validate_tipo_informacion();
  scCssBlur(oThis);
}

function sc_form_dian_relacion_tipo_informacion_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_form_dian_relacion_refresh_tipo_informacion();
}

function sc_form_dian_relacion_tipo_informacion_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_dian_relacion_origen_onblur(oThis, iSeqRow) {
  do_ajax_form_dian_relacion_validate_origen();
  scCssBlur(oThis);
}

function sc_form_dian_relacion_origen_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_dian_relacion_origen_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_dian_relacion_base_minima_onblur(oThis, iSeqRow) {
  do_ajax_form_dian_relacion_validate_base_minima();
  scCssBlur(oThis);
}

function sc_form_dian_relacion_base_minima_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_dian_relacion_base_minima_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_dian_relacion_cuentas_onblur(oThis, iSeqRow) {
  do_ajax_form_dian_relacion_validate_cuentas();
  scCssBlur(oThis);
}

function sc_form_dian_relacion_cuentas_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_dian_relacion_cuentas_onfocus(oThis, iSeqRow) {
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
	displayChange_field("formato_id", "", status);
	displayChange_field("concepto_id", "", status);
	displayChange_field("columna", "", status);
	displayChange_field("base_minima", "", status);
	displayChange_field("tipo_informacion", "", status);
	displayChange_field("origen", "", status);
}

function displayChange_block_1(status) {
	displayChange_field("cuentas", "", status);
}

function displayChange_row(row, status) {
	displayChange_field_formato_id(row, status);
	displayChange_field_concepto_id(row, status);
	displayChange_field_columna(row, status);
	displayChange_field_base_minima(row, status);
	displayChange_field_tipo_informacion(row, status);
	displayChange_field_origen(row, status);
	displayChange_field_cuentas(row, status);
}

function displayChange_field(field, row, status) {
	if ("formato_id" == field) {
		displayChange_field_formato_id(row, status);
	}
	if ("concepto_id" == field) {
		displayChange_field_concepto_id(row, status);
	}
	if ("columna" == field) {
		displayChange_field_columna(row, status);
	}
	if ("base_minima" == field) {
		displayChange_field_base_minima(row, status);
	}
	if ("tipo_informacion" == field) {
		displayChange_field_tipo_informacion(row, status);
	}
	if ("origen" == field) {
		displayChange_field_origen(row, status);
	}
	if ("cuentas" == field) {
		displayChange_field_cuentas(row, status);
	}
}

function displayChange_field_formato_id(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_formato_id__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_formato_id" + row).select2("destroy");
		}
		scJQSelect2Add(row, "formato_id");
	}
}

function displayChange_field_concepto_id(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_concepto_id__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_concepto_id" + row).select2("destroy");
		}
		scJQSelect2Add(row, "concepto_id");
	}
}

function displayChange_field_columna(row, status) {
}

function displayChange_field_base_minima(row, status) {
}

function displayChange_field_tipo_informacion(row, status) {
}

function displayChange_field_origen(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_origen__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_origen" + row).select2("destroy");
		}
		scJQSelect2Add(row, "origen");
	}
}

function displayChange_field_cuentas(row, status) {
	if ("on" == status && typeof $("#nmsc_iframe_liga_form_dian_cuentas")[0].contentWindow.scRecreateSelect2 === "function") {
		$("#nmsc_iframe_liga_form_dian_cuentas")[0].contentWindow.scRecreateSelect2();
	}
}

function scRecreateSelect2() {
	displayChange_field_formato_id("all", "on");
	displayChange_field_concepto_id("all", "on");
	displayChange_field_origen("all", "on");
}
function scResetPagesDisplay() {
	$(".sc-form-page").show();
}

function scHidePage(pageNo) {
	$("#id_form_dian_relacion_form" + pageNo).hide();
}

function scCheckNoPageSelected() {
	if (!$(".sc-form-page").filter(".scTabActive").filter(":visible").length) {
		var inactiveTabs = $(".sc-form-page").filter(".scTabInactive").filter(":visible");
		if (inactiveTabs.length) {
			var tabNo = $(inactiveTabs[0]).attr("id").substr(26);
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
                         $(t).html("<a href=\"javascript:nm_mostra_doc('0', '"+rs2+"', 'form_dian_relacion')\">"+$('#id_read_on_'+field+iSeqRow).text()+"</a>");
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
  if (null == specificField || "formato_id" == specificField) {
    scJQSelect2Add_formato_id(seqRow);
  }
  if (null == specificField || "concepto_id" == specificField) {
    scJQSelect2Add_concepto_id(seqRow);
  }
  if (null == specificField || "origen" == specificField) {
    scJQSelect2Add_origen(seqRow);
  }
} // scJQSelect2Add

function scJQSelect2Add_formato_id(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_formato_id_obj" : "#id_sc_field_formato_id" + seqRow;
  $(elemSelector).select2(
    {
      minimumResultsForSearch: Infinity,
      containerCssClass: 'css_formato_id_obj',
      dropdownCssClass: 'css_formato_id_obj',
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

function scJQSelect2Add_concepto_id(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_concepto_id_obj" : "#id_sc_field_concepto_id" + seqRow;
  $(elemSelector).select2(
    {
      minimumResultsForSearch: Infinity,
      containerCssClass: 'css_concepto_id_obj',
      dropdownCssClass: 'css_concepto_id_obj',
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

function scJQSelect2Add_origen(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_origen_obj" : "#id_sc_field_origen" + seqRow;
  $(elemSelector).select2(
    {
      minimumResultsForSearch: Infinity,
      containerCssClass: 'css_origen_obj',
      dropdownCssClass: 'css_origen_obj',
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
  setTimeout(function () { if ('function' == typeof displayChange_field_formato_id) { displayChange_field_formato_id(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_concepto_id) { displayChange_field_concepto_id(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_origen) { displayChange_field_origen(iLine, "on"); } }, 150);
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

