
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
  scEventControl_data["cod_provee_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["codigoarti_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["garantia_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["dscto_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["codigo_bar_prov_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["codarticulo_interno_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["precio_actual_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["unid_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["id_artp_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["cod_provee_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cod_provee_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["codigoarti_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["codigoarti_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["garantia_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["garantia_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["dscto_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["dscto_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["codigo_bar_prov_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["codigo_bar_prov_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["codarticulo_interno_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["codarticulo_interno_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["precio_actual_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["precio_actual_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["unid_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["unid_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["id_artp_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["id_artp_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cod_provee_" + iSeqRow]["autocomp"]) {
    return true;
  }
  return false;
} // scEventControl_active

function scEventControl_active_all() {
  for (var i = 1; i < iAjaxNewLine; i++) {
    if (scEventControl_active(i)) {
      return true;
    }
  }
  return false;
} // scEventControl_active

function scEventControl_onFocus(oField, iSeq) {
  var fieldId, fieldName;
  fieldId = $(oField).attr("id");
  fieldName = fieldId.substr(12);
  scEventControl_data[fieldName]["blur"] = true;
  if ("unid_" + iSeq == fieldName) {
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
  $('#id_sc_field_id_artp_' + iSeqRow).bind('blur', function() { sc_form_articuloprov_id_artp__onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_form_articuloprov_id_artp__onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_articuloprov_id_artp__onfocus(this, iSeqRow) });
  $('#id_sc_field_codarticulo_interno_' + iSeqRow).bind('blur', function() { sc_form_articuloprov_codarticulo_interno__onblur(this, iSeqRow) })
                                                  .bind('change', function() { sc_form_articuloprov_codarticulo_interno__onchange(this, iSeqRow) })
                                                  .bind('focus', function() { sc_form_articuloprov_codarticulo_interno__onfocus(this, iSeqRow) });
  $('#id_sc_field_codigoarti_' + iSeqRow).bind('blur', function() { sc_form_articuloprov_codigoarti__onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_form_articuloprov_codigoarti__onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_articuloprov_codigoarti__onfocus(this, iSeqRow) });
  $('#id_sc_field_garantia_' + iSeqRow).bind('blur', function() { sc_form_articuloprov_garantia__onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_form_articuloprov_garantia__onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_articuloprov_garantia__onfocus(this, iSeqRow) });
  $('#id_sc_field_cod_provee_' + iSeqRow).bind('blur', function() { sc_form_articuloprov_cod_provee__onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_form_articuloprov_cod_provee__onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_articuloprov_cod_provee__onfocus(this, iSeqRow) });
  $('#id_sc_field_dscto_' + iSeqRow).bind('blur', function() { sc_form_articuloprov_dscto__onblur(this, iSeqRow) })
                                    .bind('change', function() { sc_form_articuloprov_dscto__onchange(this, iSeqRow) })
                                    .bind('focus', function() { sc_form_articuloprov_dscto__onfocus(this, iSeqRow) });
  $('#id_sc_field_codigo_bar_prov_' + iSeqRow).bind('blur', function() { sc_form_articuloprov_codigo_bar_prov__onblur(this, iSeqRow) })
                                              .bind('change', function() { sc_form_articuloprov_codigo_bar_prov__onchange(this, iSeqRow) })
                                              .bind('focus', function() { sc_form_articuloprov_codigo_bar_prov__onfocus(this, iSeqRow) });
  $('#id_sc_field_precio_actual_' + iSeqRow).bind('blur', function() { sc_form_articuloprov_precio_actual__onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_form_articuloprov_precio_actual__onchange(this, iSeqRow) })
                                            .bind('focus', function() { sc_form_articuloprov_precio_actual__onfocus(this, iSeqRow) });
  $('#id_sc_field_unid_' + iSeqRow).bind('blur', function() { sc_form_articuloprov_unid__onblur(this, iSeqRow) })
                                   .bind('change', function() { sc_form_articuloprov_unid__onchange(this, iSeqRow) })
                                   .bind('focus', function() { sc_form_articuloprov_unid__onfocus(this, iSeqRow) });
} // scJQEventsAdd

function sc_form_articuloprov_id_artp__onblur(oThis, iSeqRow) {
  do_ajax_form_articuloprov_validate_id_artp_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_articuloprov_id_artp__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  nm_check_insert(iSeqRow);
}

function sc_form_articuloprov_id_artp__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_articuloprov_codarticulo_interno__onblur(oThis, iSeqRow) {
  do_ajax_form_articuloprov_validate_codarticulo_interno_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_articuloprov_codarticulo_interno__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  nm_check_insert(iSeqRow);
}

function sc_form_articuloprov_codarticulo_interno__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_articuloprov_codigoarti__onblur(oThis, iSeqRow) {
  do_ajax_form_articuloprov_validate_codigoarti_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_articuloprov_codigoarti__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  nm_check_insert(iSeqRow);
}

function sc_form_articuloprov_codigoarti__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_articuloprov_garantia__onblur(oThis, iSeqRow) {
  do_ajax_form_articuloprov_validate_garantia_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_articuloprov_garantia__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  nm_check_insert(iSeqRow);
}

function sc_form_articuloprov_garantia__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_articuloprov_cod_provee__onblur(oThis, iSeqRow) {
  do_ajax_form_articuloprov_validate_cod_provee_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_articuloprov_cod_provee__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  nm_check_insert(iSeqRow);
}

function sc_form_articuloprov_cod_provee__onfocus(oThis, iSeqRow) {
  scCssFocus(oThis, iSeqRow);
}

function sc_form_articuloprov_dscto__onblur(oThis, iSeqRow) {
  do_ajax_form_articuloprov_validate_dscto_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_articuloprov_dscto__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  nm_check_insert(iSeqRow);
}

function sc_form_articuloprov_dscto__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_articuloprov_codigo_bar_prov__onblur(oThis, iSeqRow) {
  do_ajax_form_articuloprov_validate_codigo_bar_prov_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_articuloprov_codigo_bar_prov__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  nm_check_insert(iSeqRow);
}

function sc_form_articuloprov_codigo_bar_prov__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_articuloprov_precio_actual__onblur(oThis, iSeqRow) {
  do_ajax_form_articuloprov_validate_precio_actual_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_articuloprov_precio_actual__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  nm_check_insert(iSeqRow);
}

function sc_form_articuloprov_precio_actual__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_articuloprov_unid__onblur(oThis, iSeqRow) {
  do_ajax_form_articuloprov_validate_unid_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_articuloprov_unid__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  nm_check_insert(iSeqRow);
}

function sc_form_articuloprov_unid__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function displayChange_block(block, status) {
	if ("0" == block) {
		displayChange_block_0(status);
	}
}

function displayChange_block_0(status) {
	displayChange_field("cod_provee_", "", status);
	displayChange_field("codigoarti_", "", status);
	displayChange_field("garantia_", "", status);
	displayChange_field("dscto_", "", status);
	displayChange_field("codigo_bar_prov_", "", status);
	displayChange_field("codarticulo_interno_", "", status);
	displayChange_field("precio_actual_", "", status);
	displayChange_field("unid_", "", status);
}

function displayChange_row(row, status) {
	displayChange_field_cod_provee_(row, status);
	displayChange_field_codigoarti_(row, status);
	displayChange_field_garantia_(row, status);
	displayChange_field_dscto_(row, status);
	displayChange_field_codigo_bar_prov_(row, status);
	displayChange_field_codarticulo_interno_(row, status);
	displayChange_field_precio_actual_(row, status);
	displayChange_field_unid_(row, status);
	displayChange_field_id_artp_(row, status);
}

function displayChange_field(field, row, status) {
	if ("cod_provee_" == field) {
		displayChange_field_cod_provee_(row, status);
	}
	if ("codigoarti_" == field) {
		displayChange_field_codigoarti_(row, status);
	}
	if ("garantia_" == field) {
		displayChange_field_garantia_(row, status);
	}
	if ("dscto_" == field) {
		displayChange_field_dscto_(row, status);
	}
	if ("codigo_bar_prov_" == field) {
		displayChange_field_codigo_bar_prov_(row, status);
	}
	if ("codarticulo_interno_" == field) {
		displayChange_field_codarticulo_interno_(row, status);
	}
	if ("precio_actual_" == field) {
		displayChange_field_precio_actual_(row, status);
	}
	if ("unid_" == field) {
		displayChange_field_unid_(row, status);
	}
	if ("id_artp_" == field) {
		displayChange_field_id_artp_(row, status);
	}
}

function displayChange_field_cod_provee_(row, status) {
}

function displayChange_field_codigoarti_(row, status) {
}

function displayChange_field_garantia_(row, status) {
}

function displayChange_field_dscto_(row, status) {
}

function displayChange_field_codigo_bar_prov_(row, status) {
}

function displayChange_field_codarticulo_interno_(row, status) {
}

function displayChange_field_precio_actual_(row, status) {
}

function displayChange_field_unid_(row, status) {
}

function displayChange_field_id_artp_(row, status) {
}

function scRecreateSelect2() {
}
function scResetPagesDisplay() {
	$(".sc-form-page").show();
}

function scHidePage(pageNo) {
	$("#id_form_articuloprov_form" + pageNo).hide();
}

function scCheckNoPageSelected() {
	if (!$(".sc-form-page").filter(".scTabActive").filter(":visible").length) {
		var inactiveTabs = $(".sc-form-page").filter(".scTabInactive").filter(":visible");
		if (inactiveTabs.length) {
			var tabNo = $(inactiveTabs[0]).attr("id").substr(25);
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
                         $(t).html("<a href=\"javascript:nm_mostra_doc('0', '"+rs2+"', 'form_articuloprov')\">"+$('#id_read_on_'+field+iSeqRow).text()+"</a>");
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

