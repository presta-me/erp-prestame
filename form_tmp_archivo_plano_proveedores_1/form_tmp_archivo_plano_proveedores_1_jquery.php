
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
  scEventControl_data["tipoidentificacion" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["identificacion" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["primer_nombre" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["segundo_nombre" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["primer_apellido" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["segundo_apellido" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["razon_social" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["nom_comercial" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["telefono_empresa" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["correo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["direccion" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["pais" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["departamento" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["municipio" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["regimen" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["tipoidentificacion" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tipoidentificacion" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["identificacion" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["identificacion" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["primer_nombre" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["primer_nombre" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["segundo_nombre" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["segundo_nombre" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["primer_apellido" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["primer_apellido" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["segundo_apellido" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["segundo_apellido" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["razon_social" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["razon_social" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["nom_comercial" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["nom_comercial" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["telefono_empresa" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["telefono_empresa" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["correo" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["correo" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["direccion" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["direccion" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["pais" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["pais" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["departamento" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["departamento" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["municipio" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["municipio" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["regimen" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["regimen" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["pais" + iSeqRow]["autocomp"]) {
    return true;
  }
  if (scEventControl_data["departamento" + iSeqRow]["autocomp"]) {
    return true;
  }
  if (scEventControl_data["municipio" + iSeqRow]["autocomp"]) {
    return true;
  }
  return false;
} // scEventControl_active

function scEventControl_onFocus(oField, iSeq) {
  var fieldId, fieldName;
  fieldId = $(oField).attr("id");
  fieldName = fieldId.substr(12);
  scEventControl_data[fieldName]["blur"] = true;
  if ("tipoidentificacion" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("regimen" + iSeq == fieldName) {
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
  $('#id_sc_field_id' + iSeqRow).bind('change', function() { sc_form_tmp_archivo_plano_proveedores_1_id_onchange(this, iSeqRow) });
  $('#id_sc_field_tipoidentificacion' + iSeqRow).bind('blur', function() { sc_form_tmp_archivo_plano_proveedores_1_tipoidentificacion_onblur(this, iSeqRow) })
                                                .bind('change', function() { sc_form_tmp_archivo_plano_proveedores_1_tipoidentificacion_onchange(this, iSeqRow) })
                                                .bind('focus', function() { sc_form_tmp_archivo_plano_proveedores_1_tipoidentificacion_onfocus(this, iSeqRow) });
  $('#id_sc_field_identificacion' + iSeqRow).bind('blur', function() { sc_form_tmp_archivo_plano_proveedores_1_identificacion_onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_form_tmp_archivo_plano_proveedores_1_identificacion_onchange(this, iSeqRow) })
                                            .bind('focus', function() { sc_form_tmp_archivo_plano_proveedores_1_identificacion_onfocus(this, iSeqRow) });
  $('#id_sc_field_primer_nombre' + iSeqRow).bind('blur', function() { sc_form_tmp_archivo_plano_proveedores_1_primer_nombre_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_form_tmp_archivo_plano_proveedores_1_primer_nombre_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_form_tmp_archivo_plano_proveedores_1_primer_nombre_onfocus(this, iSeqRow) });
  $('#id_sc_field_segundo_nombre' + iSeqRow).bind('blur', function() { sc_form_tmp_archivo_plano_proveedores_1_segundo_nombre_onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_form_tmp_archivo_plano_proveedores_1_segundo_nombre_onchange(this, iSeqRow) })
                                            .bind('focus', function() { sc_form_tmp_archivo_plano_proveedores_1_segundo_nombre_onfocus(this, iSeqRow) });
  $('#id_sc_field_primer_apellido' + iSeqRow).bind('blur', function() { sc_form_tmp_archivo_plano_proveedores_1_primer_apellido_onblur(this, iSeqRow) })
                                             .bind('change', function() { sc_form_tmp_archivo_plano_proveedores_1_primer_apellido_onchange(this, iSeqRow) })
                                             .bind('focus', function() { sc_form_tmp_archivo_plano_proveedores_1_primer_apellido_onfocus(this, iSeqRow) });
  $('#id_sc_field_segundo_apellido' + iSeqRow).bind('blur', function() { sc_form_tmp_archivo_plano_proveedores_1_segundo_apellido_onblur(this, iSeqRow) })
                                              .bind('change', function() { sc_form_tmp_archivo_plano_proveedores_1_segundo_apellido_onchange(this, iSeqRow) })
                                              .bind('focus', function() { sc_form_tmp_archivo_plano_proveedores_1_segundo_apellido_onfocus(this, iSeqRow) });
  $('#id_sc_field_razon_social' + iSeqRow).bind('blur', function() { sc_form_tmp_archivo_plano_proveedores_1_razon_social_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_form_tmp_archivo_plano_proveedores_1_razon_social_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_tmp_archivo_plano_proveedores_1_razon_social_onfocus(this, iSeqRow) });
  $('#id_sc_field_nom_comercial' + iSeqRow).bind('blur', function() { sc_form_tmp_archivo_plano_proveedores_1_nom_comercial_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_form_tmp_archivo_plano_proveedores_1_nom_comercial_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_form_tmp_archivo_plano_proveedores_1_nom_comercial_onfocus(this, iSeqRow) });
  $('#id_sc_field_regimen' + iSeqRow).bind('blur', function() { sc_form_tmp_archivo_plano_proveedores_1_regimen_onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_form_tmp_archivo_plano_proveedores_1_regimen_onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_tmp_archivo_plano_proveedores_1_regimen_onfocus(this, iSeqRow) });
  $('#id_sc_field_direccion' + iSeqRow).bind('blur', function() { sc_form_tmp_archivo_plano_proveedores_1_direccion_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_form_tmp_archivo_plano_proveedores_1_direccion_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_tmp_archivo_plano_proveedores_1_direccion_onfocus(this, iSeqRow) });
  $('#id_sc_field_correo' + iSeqRow).bind('blur', function() { sc_form_tmp_archivo_plano_proveedores_1_correo_onblur(this, iSeqRow) })
                                    .bind('change', function() { sc_form_tmp_archivo_plano_proveedores_1_correo_onchange(this, iSeqRow) })
                                    .bind('focus', function() { sc_form_tmp_archivo_plano_proveedores_1_correo_onfocus(this, iSeqRow) });
  $('#id_sc_field_pais' + iSeqRow).bind('blur', function() { sc_form_tmp_archivo_plano_proveedores_1_pais_onblur(this, iSeqRow) })
                                  .bind('change', function() { sc_form_tmp_archivo_plano_proveedores_1_pais_onchange(this, iSeqRow) })
                                  .bind('focus', function() { sc_form_tmp_archivo_plano_proveedores_1_pais_onfocus(this, iSeqRow) });
  $('#id_sc_field_departamento' + iSeqRow).bind('blur', function() { sc_form_tmp_archivo_plano_proveedores_1_departamento_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_form_tmp_archivo_plano_proveedores_1_departamento_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_tmp_archivo_plano_proveedores_1_departamento_onfocus(this, iSeqRow) });
  $('#id_sc_field_municipio' + iSeqRow).bind('blur', function() { sc_form_tmp_archivo_plano_proveedores_1_municipio_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_form_tmp_archivo_plano_proveedores_1_municipio_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_tmp_archivo_plano_proveedores_1_municipio_onfocus(this, iSeqRow) });
  $('#id_sc_field_telefono_empresa' + iSeqRow).bind('blur', function() { sc_form_tmp_archivo_plano_proveedores_1_telefono_empresa_onblur(this, iSeqRow) })
                                              .bind('change', function() { sc_form_tmp_archivo_plano_proveedores_1_telefono_empresa_onchange(this, iSeqRow) })
                                              .bind('focus', function() { sc_form_tmp_archivo_plano_proveedores_1_telefono_empresa_onfocus(this, iSeqRow) });
  $('#id_sc_field_is_duplicate' + iSeqRow).bind('change', function() { sc_form_tmp_archivo_plano_proveedores_1_is_duplicate_onchange(this, iSeqRow) });
} // scJQEventsAdd

function sc_form_tmp_archivo_plano_proveedores_1_id_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_tmp_archivo_plano_proveedores_1_tipoidentificacion_onblur(oThis, iSeqRow) {
  do_ajax_form_tmp_archivo_plano_proveedores_1_validate_tipoidentificacion();
  scCssBlur(oThis);
}

function sc_form_tmp_archivo_plano_proveedores_1_tipoidentificacion_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_tmp_archivo_plano_proveedores_1_tipoidentificacion_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_tmp_archivo_plano_proveedores_1_identificacion_onblur(oThis, iSeqRow) {
  do_ajax_form_tmp_archivo_plano_proveedores_1_validate_identificacion();
  scCssBlur(oThis);
}

function sc_form_tmp_archivo_plano_proveedores_1_identificacion_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_tmp_archivo_plano_proveedores_1_identificacion_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_tmp_archivo_plano_proveedores_1_primer_nombre_onblur(oThis, iSeqRow) {
  do_ajax_form_tmp_archivo_plano_proveedores_1_validate_primer_nombre();
  scCssBlur(oThis);
}

function sc_form_tmp_archivo_plano_proveedores_1_primer_nombre_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_tmp_archivo_plano_proveedores_1_primer_nombre_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_tmp_archivo_plano_proveedores_1_segundo_nombre_onblur(oThis, iSeqRow) {
  do_ajax_form_tmp_archivo_plano_proveedores_1_validate_segundo_nombre();
  scCssBlur(oThis);
}

function sc_form_tmp_archivo_plano_proveedores_1_segundo_nombre_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_tmp_archivo_plano_proveedores_1_segundo_nombre_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_tmp_archivo_plano_proveedores_1_primer_apellido_onblur(oThis, iSeqRow) {
  do_ajax_form_tmp_archivo_plano_proveedores_1_validate_primer_apellido();
  scCssBlur(oThis);
}

function sc_form_tmp_archivo_plano_proveedores_1_primer_apellido_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_tmp_archivo_plano_proveedores_1_primer_apellido_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_tmp_archivo_plano_proveedores_1_segundo_apellido_onblur(oThis, iSeqRow) {
  do_ajax_form_tmp_archivo_plano_proveedores_1_validate_segundo_apellido();
  scCssBlur(oThis);
}

function sc_form_tmp_archivo_plano_proveedores_1_segundo_apellido_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_tmp_archivo_plano_proveedores_1_segundo_apellido_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_tmp_archivo_plano_proveedores_1_razon_social_onblur(oThis, iSeqRow) {
  do_ajax_form_tmp_archivo_plano_proveedores_1_validate_razon_social();
  scCssBlur(oThis);
}

function sc_form_tmp_archivo_plano_proveedores_1_razon_social_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_tmp_archivo_plano_proveedores_1_razon_social_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_tmp_archivo_plano_proveedores_1_nom_comercial_onblur(oThis, iSeqRow) {
  do_ajax_form_tmp_archivo_plano_proveedores_1_validate_nom_comercial();
  scCssBlur(oThis);
}

function sc_form_tmp_archivo_plano_proveedores_1_nom_comercial_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_tmp_archivo_plano_proveedores_1_nom_comercial_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_tmp_archivo_plano_proveedores_1_regimen_onblur(oThis, iSeqRow) {
  do_ajax_form_tmp_archivo_plano_proveedores_1_validate_regimen();
  scCssBlur(oThis);
}

function sc_form_tmp_archivo_plano_proveedores_1_regimen_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_tmp_archivo_plano_proveedores_1_regimen_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_tmp_archivo_plano_proveedores_1_direccion_onblur(oThis, iSeqRow) {
  do_ajax_form_tmp_archivo_plano_proveedores_1_validate_direccion();
  scCssBlur(oThis);
}

function sc_form_tmp_archivo_plano_proveedores_1_direccion_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_tmp_archivo_plano_proveedores_1_direccion_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_tmp_archivo_plano_proveedores_1_correo_onblur(oThis, iSeqRow) {
  do_ajax_form_tmp_archivo_plano_proveedores_1_validate_correo();
  scCssBlur(oThis);
}

function sc_form_tmp_archivo_plano_proveedores_1_correo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_tmp_archivo_plano_proveedores_1_correo_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_tmp_archivo_plano_proveedores_1_pais_onblur(oThis, iSeqRow) {
  do_ajax_form_tmp_archivo_plano_proveedores_1_validate_pais();
  scCssBlur(oThis);
}

function sc_form_tmp_archivo_plano_proveedores_1_pais_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_tmp_archivo_plano_proveedores_1_pais_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_form_tmp_archivo_plano_proveedores_1_departamento_onblur(oThis, iSeqRow) {
  do_ajax_form_tmp_archivo_plano_proveedores_1_validate_departamento();
  scCssBlur(oThis);
}

function sc_form_tmp_archivo_plano_proveedores_1_departamento_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_tmp_archivo_plano_proveedores_1_departamento_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_form_tmp_archivo_plano_proveedores_1_municipio_onblur(oThis, iSeqRow) {
  do_ajax_form_tmp_archivo_plano_proveedores_1_validate_municipio();
  scCssBlur(oThis);
}

function sc_form_tmp_archivo_plano_proveedores_1_municipio_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_tmp_archivo_plano_proveedores_1_municipio_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_form_tmp_archivo_plano_proveedores_1_telefono_empresa_onblur(oThis, iSeqRow) {
  do_ajax_form_tmp_archivo_plano_proveedores_1_validate_telefono_empresa();
  scCssBlur(oThis);
}

function sc_form_tmp_archivo_plano_proveedores_1_telefono_empresa_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_tmp_archivo_plano_proveedores_1_telefono_empresa_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_tmp_archivo_plano_proveedores_1_is_duplicate_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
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
	displayChange_field("tipoidentificacion", "", status);
	displayChange_field("identificacion", "", status);
	displayChange_field("primer_nombre", "", status);
	displayChange_field("segundo_nombre", "", status);
	displayChange_field("primer_apellido", "", status);
	displayChange_field("segundo_apellido", "", status);
	displayChange_field("razon_social", "", status);
	displayChange_field("nom_comercial", "", status);
}

function displayChange_block_1(status) {
	displayChange_field("telefono_empresa", "", status);
	displayChange_field("correo", "", status);
	displayChange_field("direccion", "", status);
	displayChange_field("pais", "", status);
	displayChange_field("departamento", "", status);
	displayChange_field("municipio", "", status);
}

function displayChange_block_2(status) {
	displayChange_field("regimen", "", status);
}

function displayChange_row(row, status) {
	displayChange_field_tipoidentificacion(row, status);
	displayChange_field_identificacion(row, status);
	displayChange_field_primer_nombre(row, status);
	displayChange_field_segundo_nombre(row, status);
	displayChange_field_primer_apellido(row, status);
	displayChange_field_segundo_apellido(row, status);
	displayChange_field_razon_social(row, status);
	displayChange_field_nom_comercial(row, status);
	displayChange_field_telefono_empresa(row, status);
	displayChange_field_correo(row, status);
	displayChange_field_direccion(row, status);
	displayChange_field_pais(row, status);
	displayChange_field_departamento(row, status);
	displayChange_field_municipio(row, status);
	displayChange_field_regimen(row, status);
}

function displayChange_field(field, row, status) {
	if ("tipoidentificacion" == field) {
		displayChange_field_tipoidentificacion(row, status);
	}
	if ("identificacion" == field) {
		displayChange_field_identificacion(row, status);
	}
	if ("primer_nombre" == field) {
		displayChange_field_primer_nombre(row, status);
	}
	if ("segundo_nombre" == field) {
		displayChange_field_segundo_nombre(row, status);
	}
	if ("primer_apellido" == field) {
		displayChange_field_primer_apellido(row, status);
	}
	if ("segundo_apellido" == field) {
		displayChange_field_segundo_apellido(row, status);
	}
	if ("razon_social" == field) {
		displayChange_field_razon_social(row, status);
	}
	if ("nom_comercial" == field) {
		displayChange_field_nom_comercial(row, status);
	}
	if ("telefono_empresa" == field) {
		displayChange_field_telefono_empresa(row, status);
	}
	if ("correo" == field) {
		displayChange_field_correo(row, status);
	}
	if ("direccion" == field) {
		displayChange_field_direccion(row, status);
	}
	if ("pais" == field) {
		displayChange_field_pais(row, status);
	}
	if ("departamento" == field) {
		displayChange_field_departamento(row, status);
	}
	if ("municipio" == field) {
		displayChange_field_municipio(row, status);
	}
	if ("regimen" == field) {
		displayChange_field_regimen(row, status);
	}
}

function displayChange_field_tipoidentificacion(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_tipoidentificacion__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_tipoidentificacion" + row).select2("destroy");
		}
		scJQSelect2Add(row, "tipoidentificacion");
	}
}

function displayChange_field_identificacion(row, status) {
}

function displayChange_field_primer_nombre(row, status) {
}

function displayChange_field_segundo_nombre(row, status) {
}

function displayChange_field_primer_apellido(row, status) {
}

function displayChange_field_segundo_apellido(row, status) {
}

function displayChange_field_razon_social(row, status) {
}

function displayChange_field_nom_comercial(row, status) {
}

function displayChange_field_telefono_empresa(row, status) {
}

function displayChange_field_correo(row, status) {
}

function displayChange_field_direccion(row, status) {
}

function displayChange_field_pais(row, status) {
}

function displayChange_field_departamento(row, status) {
}

function displayChange_field_municipio(row, status) {
}

function displayChange_field_regimen(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_regimen__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_regimen" + row).select2("destroy");
		}
		scJQSelect2Add(row, "regimen");
	}
}

function scRecreateSelect2() {
	displayChange_field_tipoidentificacion("all", "on");
	displayChange_field_regimen("all", "on");
}
function scResetPagesDisplay() {
	$(".sc-form-page").show();
}

function scHidePage(pageNo) {
	$("#id_form_tmp_archivo_plano_proveedores_1_form" + pageNo).hide();
}

function scCheckNoPageSelected() {
	if (!$(".sc-form-page").filter(".scTabActive").filter(":visible").length) {
		var inactiveTabs = $(".sc-form-page").filter(".scTabInactive").filter(":visible");
		if (inactiveTabs.length) {
			var tabNo = $(inactiveTabs[0]).attr("id").substr(44);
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
                         $(t).html("<a href=\"javascript:nm_mostra_doc('0', '"+rs2+"', 'form_tmp_archivo_plano_proveedores_1')\">"+$('#id_read_on_'+field+iSeqRow).text()+"</a>");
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
  if (null == specificField || "tipoidentificacion" == specificField) {
    scJQSelect2Add_tipoidentificacion(seqRow);
  }
  if (null == specificField || "regimen" == specificField) {
    scJQSelect2Add_regimen(seqRow);
  }
} // scJQSelect2Add

function scJQSelect2Add_tipoidentificacion(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_tipoidentificacion_obj" : "#id_sc_field_tipoidentificacion" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_tipoidentificacion_obj',
      dropdownCssClass: 'css_tipoidentificacion_obj',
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

function scJQSelect2Add_regimen(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_regimen_obj" : "#id_sc_field_regimen" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_regimen_obj',
      dropdownCssClass: 'css_regimen_obj',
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
  setTimeout(function () { if ('function' == typeof displayChange_field_tipoidentificacion) { displayChange_field_tipoidentificacion(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_regimen) { displayChange_field_regimen(iLine, "on"); } }, 150);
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

