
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
  scEventControl_data["observacion_2" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["eventos_a_enviar" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["instrucciones" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["download" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["facturas_excel" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["ubicacion" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["estructuraxls" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["observacion_2" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["observacion_2" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["eventos_a_enviar" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["eventos_a_enviar" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["instrucciones" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["instrucciones" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["download" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["download" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["ubicacion" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["ubicacion" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["estructuraxls" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["estructuraxls" + iSeqRow]["change"]) {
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
  $('#id_sc_field_facturas_excel' + iSeqRow).bind('blur', function() { sc_control_eventos_recepcion_excel_masivo_facturas_excel_onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_control_eventos_recepcion_excel_masivo_facturas_excel_onchange(this, iSeqRow) })
                                            .bind('focus', function() { sc_control_eventos_recepcion_excel_masivo_facturas_excel_onfocus(this, iSeqRow) });
  $('#id_sc_field_ubicacion' + iSeqRow).bind('blur', function() { sc_control_eventos_recepcion_excel_masivo_ubicacion_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_control_eventos_recepcion_excel_masivo_ubicacion_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_control_eventos_recepcion_excel_masivo_ubicacion_onfocus(this, iSeqRow) });
  $('#id_sc_field_observacion_1' + iSeqRow).bind('change', function() { sc_control_eventos_recepcion_excel_masivo_observacion_1_onchange(this, iSeqRow) });
  $('#id_sc_field_observacion_2' + iSeqRow).bind('blur', function() { sc_control_eventos_recepcion_excel_masivo_observacion_2_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_control_eventos_recepcion_excel_masivo_observacion_2_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_control_eventos_recepcion_excel_masivo_observacion_2_onfocus(this, iSeqRow) });
  $('#id_sc_field_eventos_a_enviar' + iSeqRow).bind('blur', function() { sc_control_eventos_recepcion_excel_masivo_eventos_a_enviar_onblur(this, iSeqRow) })
                                              .bind('change', function() { sc_control_eventos_recepcion_excel_masivo_eventos_a_enviar_onchange(this, iSeqRow) })
                                              .bind('focus', function() { sc_control_eventos_recepcion_excel_masivo_eventos_a_enviar_onfocus(this, iSeqRow) });
  $('#id_sc_field_instrucciones' + iSeqRow).bind('blur', function() { sc_control_eventos_recepcion_excel_masivo_instrucciones_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_control_eventos_recepcion_excel_masivo_instrucciones_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_control_eventos_recepcion_excel_masivo_instrucciones_onfocus(this, iSeqRow) });
  $('#id_sc_field_download' + iSeqRow).bind('blur', function() { sc_control_eventos_recepcion_excel_masivo_download_onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_control_eventos_recepcion_excel_masivo_download_onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_control_eventos_recepcion_excel_masivo_download_onfocus(this, iSeqRow) });
  $('#id_sc_field_estructuraxls' + iSeqRow).bind('blur', function() { sc_control_eventos_recepcion_excel_masivo_estructuraxls_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_control_eventos_recepcion_excel_masivo_estructuraxls_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_control_eventos_recepcion_excel_masivo_estructuraxls_onfocus(this, iSeqRow) });
  $('.sc-ui-radio-eventos_a_enviar' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
} // scJQEventsAdd

function sc_control_eventos_recepcion_excel_masivo_facturas_excel_onblur(oThis, iSeqRow) {
  scCssBlur(oThis);
}

function sc_control_eventos_recepcion_excel_masivo_facturas_excel_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_control_eventos_recepcion_excel_masivo_facturas_excel_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_control_eventos_recepcion_excel_masivo_ubicacion_onblur(oThis, iSeqRow) {
  do_ajax_control_eventos_recepcion_excel_masivo_validate_ubicacion();
  scCssBlur(oThis);
}

function sc_control_eventos_recepcion_excel_masivo_ubicacion_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_control_eventos_recepcion_excel_masivo_ubicacion_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_control_eventos_recepcion_excel_masivo_observacion_1_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_control_eventos_recepcion_excel_masivo_observacion_2_onblur(oThis, iSeqRow) {
  do_ajax_control_eventos_recepcion_excel_masivo_validate_observacion_2();
  scCssBlur(oThis);
}

function sc_control_eventos_recepcion_excel_masivo_observacion_2_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_control_eventos_recepcion_excel_masivo_observacion_2_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_control_eventos_recepcion_excel_masivo_eventos_a_enviar_onblur(oThis, iSeqRow) {
  do_ajax_control_eventos_recepcion_excel_masivo_validate_eventos_a_enviar();
  scCssBlur(oThis);
}

function sc_control_eventos_recepcion_excel_masivo_eventos_a_enviar_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_control_eventos_recepcion_excel_masivo_eventos_a_enviar_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_control_eventos_recepcion_excel_masivo_instrucciones_onblur(oThis, iSeqRow) {
  do_ajax_control_eventos_recepcion_excel_masivo_validate_instrucciones();
  scCssBlur(oThis);
}

function sc_control_eventos_recepcion_excel_masivo_instrucciones_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_control_eventos_recepcion_excel_masivo_instrucciones_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_control_eventos_recepcion_excel_masivo_download_onblur(oThis, iSeqRow) {
  do_ajax_control_eventos_recepcion_excel_masivo_validate_download();
  scCssBlur(oThis);
}

function sc_control_eventos_recepcion_excel_masivo_download_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_control_eventos_recepcion_excel_masivo_download_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_control_eventos_recepcion_excel_masivo_estructuraxls_onblur(oThis, iSeqRow) {
  do_ajax_control_eventos_recepcion_excel_masivo_validate_estructuraxls();
  scCssBlur(oThis);
}

function sc_control_eventos_recepcion_excel_masivo_estructuraxls_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_control_eventos_recepcion_excel_masivo_estructuraxls_onfocus(oThis, iSeqRow) {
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
	if ("3" == block) {
		displayChange_block_3(status);
	}
}

function displayChange_block_0(status) {
	displayChange_field("observacion_2", "", status);
	displayChange_field("eventos_a_enviar", "", status);
}

function displayChange_block_1(status) {
	displayChange_field("instrucciones", "", status);
	displayChange_field("download", "", status);
}

function displayChange_block_2(status) {
	displayChange_field("facturas_excel", "", status);
	displayChange_field("ubicacion", "", status);
}

function displayChange_block_3(status) {
	displayChange_field("estructuraxls", "", status);
}

function displayChange_row(row, status) {
	displayChange_field_observacion_2(row, status);
	displayChange_field_eventos_a_enviar(row, status);
	displayChange_field_instrucciones(row, status);
	displayChange_field_download(row, status);
	displayChange_field_facturas_excel(row, status);
	displayChange_field_ubicacion(row, status);
	displayChange_field_estructuraxls(row, status);
}

function displayChange_field(field, row, status) {
	if ("observacion_2" == field) {
		displayChange_field_observacion_2(row, status);
	}
	if ("eventos_a_enviar" == field) {
		displayChange_field_eventos_a_enviar(row, status);
	}
	if ("instrucciones" == field) {
		displayChange_field_instrucciones(row, status);
	}
	if ("download" == field) {
		displayChange_field_download(row, status);
	}
	if ("facturas_excel" == field) {
		displayChange_field_facturas_excel(row, status);
	}
	if ("ubicacion" == field) {
		displayChange_field_ubicacion(row, status);
	}
	if ("estructuraxls" == field) {
		displayChange_field_estructuraxls(row, status);
	}
}

function displayChange_field_observacion_2(row, status) {
}

function displayChange_field_eventos_a_enviar(row, status) {
}

function displayChange_field_instrucciones(row, status) {
}

function displayChange_field_download(row, status) {
}

function displayChange_field_facturas_excel(row, status) {
}

function displayChange_field_ubicacion(row, status) {
}

function displayChange_field_estructuraxls(row, status) {
}

function scRecreateSelect2() {
}
function scResetPagesDisplay() {
	$(".sc-form-page").show();
}

function scHidePage(pageNo) {
	$("#id_control_eventos_recepcion_excel_masivo_form" + pageNo).hide();
}

function scCheckNoPageSelected() {
	if (!$(".sc-form-page").filter(".scTabActive").filter(":visible").length) {
		var inactiveTabs = $(".sc-form-page").filter(".scTabInactive").filter(":visible");
		if (inactiveTabs.length) {
			var tabNo = $(inactiveTabs[0]).attr("id").substr(46);
		}
	}
}
function scJQUploadAdd(iSeqRow) {
  $("#id_sc_field_facturas_excel" + iSeqRow).fileupload({
    datatype: "json",
    url: "control_eventos_recepcion_excel_masivo_ul_save.php",
    dropZone: $("#hidden_field_data_facturas_excel" + iSeqRow),
    formData: function() {
      return [
        {name: 'param_field', value: 'facturas_excel'},
        {name: 'param_seq', value: '<?php echo $this->Ini->sc_page; ?>'},
        {name: 'upload_file_row', value: iSeqRow}
      ];
    },
    progress: function(e, data) {
      var loader, progress;
      if (data.lengthComputable && window.FormData !== undefined) {
        loader = $("#id_img_loader_facturas_excel" + iSeqRow);
        loaderContent = $("#id_img_loader_facturas_excel" + iSeqRow + " .scProgressBarLoading");
        loaderContent.html("&nbsp;");
        progress = parseInt(data.loaded / data.total * 100, 10);
        loader.show().find("div").css("width", progress + "%");
      }
      else {
        loader = $("#id_ajax_loader_facturas_excel" + iSeqRow);
        loader.show();
      }
    },
    done: function(e, data) {
      var fileData, respData, respPos, respMsg, thumbDisplay, checkDisplay, var_ajax_img_thumb, oTemp;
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
        $("#id_img_loader_facturas_excel" + iSeqRow).hide();
      }
      else
      {
        $("#id_ajax_loader_facturas_excel" + iSeqRow).hide();
      }
      if (null == fileData) {
        if ("" != respMsg) {
          oTemp = {"htmOutput" : "<?php echo $this->Ini->Nm_lang['lang_errm_upld_admn']; ?>"};
          scAjaxShowDebug(oTemp);
        }
        return;
      }
      if (fileData[0].error && "" != fileData[0].error) {
        var uploadErrorMessage = "";
        oResp = {};
        if ("acceptFileTypes" == fileData[0].error) {
          uploadErrorMessage = "<?php echo $this->form_encode_input($this->Ini->Nm_lang['lang_errm_file_invl']) ?>";
        }
        else if ("maxFileSize" == fileData[0].error) {
          uploadErrorMessage = "<?php echo $this->form_encode_input($this->Ini->Nm_lang['lang_errm_file_size']) ?>";
        }
        else if ("minFileSize" == fileData[0].error) {
          uploadErrorMessage = "<?php echo $this->form_encode_input($this->Ini->Nm_lang['lang_errm_file_size']) ?>";
        }
        else if ("emptyFile" == fileData[0].error) {
          uploadErrorMessage = "<?php echo $this->form_encode_input($this->Ini->Nm_lang['lang_errm_file_empty']) ?>";
        }
        scAjaxShowErrorDisplay("table", uploadErrorMessage);
        return;
      }
      $("#id_sc_field_facturas_excel" + iSeqRow).val("");
      $("#id_sc_field_facturas_excel_ul_name" + iSeqRow).val(fileData[0].sc_ul_name);
      $("#id_sc_field_facturas_excel_ul_type" + iSeqRow).val(fileData[0].type);
      $("#id_ajax_doc_facturas_excel" + iSeqRow).html(fileData[0].name);
      $("#id_ajax_doc_facturas_excel" + iSeqRow).css("display", "");
      checkDisplay = ("" == fileData[0].sc_random_prot.substr(12)) ? "none" : "";
      $("#chk_ajax_img_facturas_excel" + iSeqRow).css("display", checkDisplay);
      $("#id_ajax_link_facturas_excel" + iSeqRow).html(fileData[0].sc_random_prot.substr(12));
    }
  });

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
                         $(t).html("<a href=\"javascript:nm_mostra_doc('0', '"+rs2+"', 'control_eventos_recepcion_excel_masivo')\">"+$('#id_read_on_'+field+iSeqRow).text()+"</a>");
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

