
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

  if ($oField.length > 0) {
    switch ($oField[0].name) {
      case 'int_ext':
      case 'name':
      case 'nom_ext':
      case 'email':
      case 'login':
      case 'pswd':
      case 'confirm_pswd':
      case 'centro':
      case 'prefijo':
      case 'aplica_comision_venta':
      case 'active':
      case 'usa_ptv':
      case 'horario_id':
      case 'report_campo':
      case 'no_tramitar_requisiciones':
      case 'all_sedes':
      case 'especialidad_medica':
      case 'groups':
      case 'puede_usar_app':
      case 'pass':
      case 'confirm_pass':
        sc_exib_ocult_pag('app_form_edit_users_form0');
        break;
      case 'parametro':
      case 'lista_1':
      case 'impresion':
      case 'cliente_default':
      case 'resolucion_credito':
      case 'funciones':
      case 'busqueda':
        sc_exib_ocult_pag('app_form_edit_users_form1');
        break;
    }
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
  scEventControl_data["int_ext" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["name" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["nom_ext" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["email" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["login" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["pswd" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["confirm_pswd" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["centro" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["prefijo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["aplica_comision_venta" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["active" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["usa_ptv" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["horario_id" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["report_campo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["no_tramitar_requisiciones" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["all_sedes" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["especialidad_medica" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["groups" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["puede_usar_app" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["pass" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["confirm_pass" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["parametro" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["lista_1" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["impresion" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cliente_default" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["resolucion_credito" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["funciones" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["busqueda" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["int_ext" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["int_ext" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["name" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["name" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["nom_ext" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["nom_ext" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["email" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["email" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["login" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["login" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["pswd" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["pswd" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["confirm_pswd" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["confirm_pswd" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["centro" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["centro" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["prefijo" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["prefijo" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["aplica_comision_venta" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["aplica_comision_venta" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["active" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["active" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["usa_ptv" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["usa_ptv" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["horario_id" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["horario_id" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["report_campo" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["report_campo" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["no_tramitar_requisiciones" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["no_tramitar_requisiciones" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["all_sedes" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["all_sedes" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["especialidad_medica" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["especialidad_medica" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["groups" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["groups" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["puede_usar_app" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["puede_usar_app" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["pass" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["pass" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["confirm_pass" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["confirm_pass" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["parametro" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["parametro" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["lista_1" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["lista_1" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["impresion" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["impresion" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cliente_default" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cliente_default" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["resolucion_credito" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["resolucion_credito" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["funciones" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["funciones" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["busqueda" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["busqueda" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["name" + iSeqRow]["autocomp"]) {
    return true;
  }
  if (scEventControl_data["prefijo" + iSeqRow]["autocomp"]) {
    return true;
  }
  if (scEventControl_data["nom_ext" + iSeqRow]["autocomp"]) {
    return true;
  }
  return false;
} // scEventControl_active

function scEventControl_onFocus(oField, iSeq) {
  var fieldId, fieldName;
  fieldId = $(oField).attr("id");
  fieldName = fieldId.substr(12);
  scEventControl_data[fieldName]["blur"] = true;
  if ("int_ext" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("centro" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("horario_id" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("especialidad_medica" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("parametro" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("lista_1" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("resolucion_credito" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("int_ext" + iSeq == fieldName) {
    scEventControl_data[fieldName]["change"]   = true;
    scEventControl_data[fieldName]["original"] = $(oField).val();
    scEventControl_data[fieldName]["calculated"] = $(oField).val();
    return;
  }
  if ("name" + iSeq == fieldName) {
    scEventControl_data[fieldName]["change"]   = true;
    scEventControl_data[fieldName]["original"] = $(oField).val();
    scEventControl_data[fieldName]["calculated"] = $(oField).val();
    return;
  }
  if ("nom_ext" + iSeq == fieldName) {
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
  $('#id_sc_field_login' + iSeqRow).bind('blur', function() { sc_app_form_edit_users_login_onblur(this, iSeqRow) })
                                   .bind('change', function() { sc_app_form_edit_users_login_onchange(this, iSeqRow) })
                                   .bind('focus', function() { sc_app_form_edit_users_login_onfocus(this, iSeqRow) });
  $('#id_sc_field_pswd' + iSeqRow).bind('blur', function() { sc_app_form_edit_users_pswd_onblur(this, iSeqRow) })
                                  .bind('change', function() { sc_app_form_edit_users_pswd_onchange(this, iSeqRow) })
                                  .bind('focus', function() { sc_app_form_edit_users_pswd_onfocus(this, iSeqRow) });
  $('#id_sc_field_name' + iSeqRow).bind('blur', function() { sc_app_form_edit_users_name_onblur(this, iSeqRow) })
                                  .bind('change', function() { sc_app_form_edit_users_name_onchange(this, iSeqRow) })
                                  .bind('focus', function() { sc_app_form_edit_users_name_onfocus(this, iSeqRow) });
  $('#id_sc_field_email' + iSeqRow).bind('blur', function() { sc_app_form_edit_users_email_onblur(this, iSeqRow) })
                                   .bind('change', function() { sc_app_form_edit_users_email_onchange(this, iSeqRow) })
                                   .bind('focus', function() { sc_app_form_edit_users_email_onfocus(this, iSeqRow) });
  $('#id_sc_field_active' + iSeqRow).bind('blur', function() { sc_app_form_edit_users_active_onblur(this, iSeqRow) })
                                    .bind('change', function() { sc_app_form_edit_users_active_onchange(this, iSeqRow) })
                                    .bind('focus', function() { sc_app_form_edit_users_active_onfocus(this, iSeqRow) });
  $('#id_sc_field_activation_code' + iSeqRow).bind('change', function() { sc_app_form_edit_users_activation_code_onchange(this, iSeqRow) });
  $('#id_sc_field_priv_admin' + iSeqRow).bind('change', function() { sc_app_form_edit_users_priv_admin_onchange(this, iSeqRow) });
  $('#id_sc_field_centro' + iSeqRow).bind('blur', function() { sc_app_form_edit_users_centro_onblur(this, iSeqRow) })
                                    .bind('change', function() { sc_app_form_edit_users_centro_onchange(this, iSeqRow) })
                                    .bind('focus', function() { sc_app_form_edit_users_centro_onfocus(this, iSeqRow) });
  $('#id_sc_field_prefijo' + iSeqRow).bind('blur', function() { sc_app_form_edit_users_prefijo_onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_app_form_edit_users_prefijo_onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_app_form_edit_users_prefijo_onfocus(this, iSeqRow) });
  $('#id_sc_field_usa_ptv' + iSeqRow).bind('blur', function() { sc_app_form_edit_users_usa_ptv_onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_app_form_edit_users_usa_ptv_onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_app_form_edit_users_usa_ptv_onfocus(this, iSeqRow) });
  $('#id_sc_field_int_ext' + iSeqRow).bind('blur', function() { sc_app_form_edit_users_int_ext_onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_app_form_edit_users_int_ext_onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_app_form_edit_users_int_ext_onfocus(this, iSeqRow) });
  $('#id_sc_field_nom_ext' + iSeqRow).bind('blur', function() { sc_app_form_edit_users_nom_ext_onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_app_form_edit_users_nom_ext_onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_app_form_edit_users_nom_ext_onfocus(this, iSeqRow) });
  $('#id_sc_field_horario_id' + iSeqRow).bind('blur', function() { sc_app_form_edit_users_horario_id_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_app_form_edit_users_horario_id_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_app_form_edit_users_horario_id_onfocus(this, iSeqRow) });
  $('#id_sc_field_aplica_comision_venta' + iSeqRow).bind('blur', function() { sc_app_form_edit_users_aplica_comision_venta_onblur(this, iSeqRow) })
                                                   .bind('change', function() { sc_app_form_edit_users_aplica_comision_venta_onchange(this, iSeqRow) })
                                                   .bind('focus', function() { sc_app_form_edit_users_aplica_comision_venta_onfocus(this, iSeqRow) });
  $('#id_sc_field_especialidad_medica' + iSeqRow).bind('blur', function() { sc_app_form_edit_users_especialidad_medica_onblur(this, iSeqRow) })
                                                 .bind('change', function() { sc_app_form_edit_users_especialidad_medica_onchange(this, iSeqRow) })
                                                 .bind('focus', function() { sc_app_form_edit_users_especialidad_medica_onfocus(this, iSeqRow) });
  $('#id_sc_field_funciones' + iSeqRow).bind('blur', function() { sc_app_form_edit_users_funciones_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_app_form_edit_users_funciones_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_app_form_edit_users_funciones_onfocus(this, iSeqRow) });
  $('#id_sc_field_parametro' + iSeqRow).bind('blur', function() { sc_app_form_edit_users_parametro_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_app_form_edit_users_parametro_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_app_form_edit_users_parametro_onfocus(this, iSeqRow) });
  $('#id_sc_field_impresion' + iSeqRow).bind('blur', function() { sc_app_form_edit_users_impresion_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_app_form_edit_users_impresion_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_app_form_edit_users_impresion_onfocus(this, iSeqRow) });
  $('#id_sc_field_busqueda' + iSeqRow).bind('blur', function() { sc_app_form_edit_users_busqueda_onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_app_form_edit_users_busqueda_onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_app_form_edit_users_busqueda_onfocus(this, iSeqRow) });
  $('#id_sc_field_lista_1' + iSeqRow).bind('blur', function() { sc_app_form_edit_users_lista_1_onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_app_form_edit_users_lista_1_onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_app_form_edit_users_lista_1_onfocus(this, iSeqRow) });
  $('#id_sc_field_cliente_default' + iSeqRow).bind('blur', function() { sc_app_form_edit_users_cliente_default_onblur(this, iSeqRow) })
                                             .bind('change', function() { sc_app_form_edit_users_cliente_default_onchange(this, iSeqRow) })
                                             .bind('focus', function() { sc_app_form_edit_users_cliente_default_onfocus(this, iSeqRow) });
  $('#id_sc_field_resolucion_credito' + iSeqRow).bind('blur', function() { sc_app_form_edit_users_resolucion_credito_onblur(this, iSeqRow) })
                                                .bind('change', function() { sc_app_form_edit_users_resolucion_credito_onchange(this, iSeqRow) })
                                                .bind('focus', function() { sc_app_form_edit_users_resolucion_credito_onfocus(this, iSeqRow) });
  $('#id_sc_field_report_campo' + iSeqRow).bind('blur', function() { sc_app_form_edit_users_report_campo_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_app_form_edit_users_report_campo_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_app_form_edit_users_report_campo_onfocus(this, iSeqRow) });
  $('#id_sc_field_no_tramitar_requisiciones' + iSeqRow).bind('blur', function() { sc_app_form_edit_users_no_tramitar_requisiciones_onblur(this, iSeqRow) })
                                                       .bind('change', function() { sc_app_form_edit_users_no_tramitar_requisiciones_onchange(this, iSeqRow) })
                                                       .bind('focus', function() { sc_app_form_edit_users_no_tramitar_requisiciones_onfocus(this, iSeqRow) });
  $('#id_sc_field_all_sedes' + iSeqRow).bind('blur', function() { sc_app_form_edit_users_all_sedes_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_app_form_edit_users_all_sedes_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_app_form_edit_users_all_sedes_onfocus(this, iSeqRow) });
  $('#id_sc_field_puede_usar_app' + iSeqRow).bind('blur', function() { sc_app_form_edit_users_puede_usar_app_onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_app_form_edit_users_puede_usar_app_onchange(this, iSeqRow) })
                                            .bind('focus', function() { sc_app_form_edit_users_puede_usar_app_onfocus(this, iSeqRow) });
  $('#id_sc_field_groups' + iSeqRow).bind('blur', function() { sc_app_form_edit_users_groups_onblur(this, iSeqRow) })
                                    .bind('change', function() { sc_app_form_edit_users_groups_onchange(this, iSeqRow) })
                                    .bind('focus', function() { sc_app_form_edit_users_groups_onfocus(this, iSeqRow) });
  $('#id_sc_field_confirm_pswd' + iSeqRow).bind('blur', function() { sc_app_form_edit_users_confirm_pswd_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_app_form_edit_users_confirm_pswd_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_app_form_edit_users_confirm_pswd_onfocus(this, iSeqRow) });
  $('#id_sc_field_pass' + iSeqRow).bind('blur', function() { sc_app_form_edit_users_pass_onblur(this, iSeqRow) })
                                  .bind('change', function() { sc_app_form_edit_users_pass_onchange(this, iSeqRow) })
                                  .bind('focus', function() { sc_app_form_edit_users_pass_onfocus(this, iSeqRow) });
  $('#id_sc_field_confirm_pass' + iSeqRow).bind('blur', function() { sc_app_form_edit_users_confirm_pass_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_app_form_edit_users_confirm_pass_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_app_form_edit_users_confirm_pass_onfocus(this, iSeqRow) });
  $('.sc-ui-radio-aplica_comision_venta' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-radio-active' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-radio-usa_ptv' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-checkbox-report_campo' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-checkbox-no_tramitar_requisiciones' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-checkbox-all_sedes' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-radio-puede_usar_app' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-radio-impresion' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-checkbox-funciones' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-checkbox-busqueda' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
} // scJQEventsAdd

function sc_app_form_edit_users_login_onblur(oThis, iSeqRow) {
  do_ajax_app_form_edit_users_validate_login();
  scCssBlur(oThis);
}

function sc_app_form_edit_users_login_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_app_form_edit_users_login_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_app_form_edit_users_pswd_onblur(oThis, iSeqRow) {
  do_ajax_app_form_edit_users_validate_pswd();
  scCssBlur(oThis);
}

function sc_app_form_edit_users_pswd_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_app_form_edit_users_pswd_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_app_form_edit_users_name_onblur(oThis, iSeqRow) {
  do_ajax_app_form_edit_users_validate_name();
  scCssBlur(oThis);
}

function sc_app_form_edit_users_name_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_app_form_edit_users_event_name_onchange();
}

function sc_app_form_edit_users_name_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_app_form_edit_users_email_onblur(oThis, iSeqRow) {
  do_ajax_app_form_edit_users_validate_email();
  scCssBlur(oThis);
}

function sc_app_form_edit_users_email_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_app_form_edit_users_email_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_app_form_edit_users_active_onblur(oThis, iSeqRow) {
  do_ajax_app_form_edit_users_validate_active();
  scCssBlur(oThis);
}

function sc_app_form_edit_users_active_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_app_form_edit_users_active_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_app_form_edit_users_activation_code_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_app_form_edit_users_priv_admin_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_app_form_edit_users_centro_onblur(oThis, iSeqRow) {
  do_ajax_app_form_edit_users_validate_centro();
  scCssBlur(oThis);
}

function sc_app_form_edit_users_centro_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_app_form_edit_users_refresh_centro();
}

function sc_app_form_edit_users_centro_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_app_form_edit_users_prefijo_onblur(oThis, iSeqRow) {
  do_ajax_app_form_edit_users_validate_prefijo();
  scCssBlur(oThis);
}

function sc_app_form_edit_users_prefijo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_app_form_edit_users_prefijo_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_app_form_edit_users_usa_ptv_onblur(oThis, iSeqRow) {
  do_ajax_app_form_edit_users_validate_usa_ptv();
  scCssBlur(oThis);
}

function sc_app_form_edit_users_usa_ptv_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_app_form_edit_users_usa_ptv_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_app_form_edit_users_int_ext_onblur(oThis, iSeqRow) {
  do_ajax_app_form_edit_users_validate_int_ext();
  scCssBlur(oThis);
}

function sc_app_form_edit_users_int_ext_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_app_form_edit_users_event_int_ext_onchange();
}

function sc_app_form_edit_users_int_ext_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_app_form_edit_users_nom_ext_onblur(oThis, iSeqRow) {
  do_ajax_app_form_edit_users_validate_nom_ext();
  scCssBlur(oThis);
}

function sc_app_form_edit_users_nom_ext_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_app_form_edit_users_event_nom_ext_onchange();
}

function sc_app_form_edit_users_nom_ext_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_app_form_edit_users_horario_id_onblur(oThis, iSeqRow) {
  do_ajax_app_form_edit_users_validate_horario_id();
  scCssBlur(oThis);
}

function sc_app_form_edit_users_horario_id_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_app_form_edit_users_horario_id_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_app_form_edit_users_aplica_comision_venta_onblur(oThis, iSeqRow) {
  do_ajax_app_form_edit_users_validate_aplica_comision_venta();
  scCssBlur(oThis);
}

function sc_app_form_edit_users_aplica_comision_venta_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_app_form_edit_users_aplica_comision_venta_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_app_form_edit_users_especialidad_medica_onblur(oThis, iSeqRow) {
  do_ajax_app_form_edit_users_validate_especialidad_medica();
  scCssBlur(oThis);
}

function sc_app_form_edit_users_especialidad_medica_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_app_form_edit_users_especialidad_medica_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_app_form_edit_users_funciones_onblur(oThis, iSeqRow) {
  do_ajax_app_form_edit_users_validate_funciones();
  scCssBlur(oThis);
}

function sc_app_form_edit_users_funciones_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_app_form_edit_users_funciones_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_app_form_edit_users_parametro_onblur(oThis, iSeqRow) {
  do_ajax_app_form_edit_users_validate_parametro();
  scCssBlur(oThis);
}

function sc_app_form_edit_users_parametro_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_app_form_edit_users_parametro_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_app_form_edit_users_impresion_onblur(oThis, iSeqRow) {
  do_ajax_app_form_edit_users_validate_impresion();
  scCssBlur(oThis);
}

function sc_app_form_edit_users_impresion_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_app_form_edit_users_impresion_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_app_form_edit_users_busqueda_onblur(oThis, iSeqRow) {
  do_ajax_app_form_edit_users_validate_busqueda();
  scCssBlur(oThis);
}

function sc_app_form_edit_users_busqueda_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_app_form_edit_users_busqueda_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_app_form_edit_users_lista_1_onblur(oThis, iSeqRow) {
  do_ajax_app_form_edit_users_validate_lista_1();
  scCssBlur(oThis);
}

function sc_app_form_edit_users_lista_1_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_app_form_edit_users_lista_1_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_app_form_edit_users_cliente_default_onblur(oThis, iSeqRow) {
  do_ajax_app_form_edit_users_validate_cliente_default();
  scCssBlur(oThis);
}

function sc_app_form_edit_users_cliente_default_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_app_form_edit_users_cliente_default_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_app_form_edit_users_resolucion_credito_onblur(oThis, iSeqRow) {
  do_ajax_app_form_edit_users_validate_resolucion_credito();
  scCssBlur(oThis);
}

function sc_app_form_edit_users_resolucion_credito_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_app_form_edit_users_resolucion_credito_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_app_form_edit_users_report_campo_onblur(oThis, iSeqRow) {
  do_ajax_app_form_edit_users_validate_report_campo();
  scCssBlur(oThis);
}

function sc_app_form_edit_users_report_campo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_app_form_edit_users_report_campo_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_app_form_edit_users_no_tramitar_requisiciones_onblur(oThis, iSeqRow) {
  do_ajax_app_form_edit_users_validate_no_tramitar_requisiciones();
  scCssBlur(oThis);
}

function sc_app_form_edit_users_no_tramitar_requisiciones_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_app_form_edit_users_no_tramitar_requisiciones_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_app_form_edit_users_all_sedes_onblur(oThis, iSeqRow) {
  do_ajax_app_form_edit_users_validate_all_sedes();
  scCssBlur(oThis);
}

function sc_app_form_edit_users_all_sedes_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_app_form_edit_users_all_sedes_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_app_form_edit_users_puede_usar_app_onblur(oThis, iSeqRow) {
  do_ajax_app_form_edit_users_validate_puede_usar_app();
  scCssBlur(oThis);
}

function sc_app_form_edit_users_puede_usar_app_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_app_form_edit_users_puede_usar_app_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_app_form_edit_users_groups_onblur(oThis, iSeqRow) {
  do_ajax_app_form_edit_users_validate_groups();
  scCssBlur(oThis);
}

function sc_app_form_edit_users_groups_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_app_form_edit_users_groups_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_app_form_edit_users_confirm_pswd_onblur(oThis, iSeqRow) {
  do_ajax_app_form_edit_users_validate_confirm_pswd();
  scCssBlur(oThis);
}

function sc_app_form_edit_users_confirm_pswd_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_app_form_edit_users_confirm_pswd_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_app_form_edit_users_pass_onblur(oThis, iSeqRow) {
  do_ajax_app_form_edit_users_validate_pass();
  scCssBlur(oThis);
}

function sc_app_form_edit_users_pass_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_app_form_edit_users_pass_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_app_form_edit_users_confirm_pass_onblur(oThis, iSeqRow) {
  do_ajax_app_form_edit_users_validate_confirm_pass();
  scCssBlur(oThis);
}

function sc_app_form_edit_users_confirm_pass_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_app_form_edit_users_confirm_pass_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function displayChange_page(page, status) {
	if ("0" == page) {
		displayChange_page_0(status);
	}
	if ("1" == page) {
		displayChange_page_1(status);
	}
}

function displayChange_page_0(status) {
	displayChange_block("0", status);
	displayChange_block("1", status);
	displayChange_block("2", status);
	displayChange_block("3", status);
	displayChange_block("4", status);
	displayChange_block("5", status);
	displayChange_block("6", status);
}

function displayChange_page_1(status) {
	displayChange_block("7", status);
	displayChange_block("8", status);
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
	if ("4" == block) {
		displayChange_block_4(status);
	}
	if ("5" == block) {
		displayChange_block_5(status);
	}
	if ("6" == block) {
		displayChange_block_6(status);
	}
	if ("7" == block) {
		displayChange_block_7(status);
	}
	if ("8" == block) {
		displayChange_block_8(status);
	}
}

function displayChange_block_0(status) {
	displayChange_field("int_ext", "", status);
	displayChange_field("name", "", status);
	displayChange_field("nom_ext", "", status);
	displayChange_field("email", "", status);
}

function displayChange_block_1(status) {
	displayChange_field("login", "", status);
	displayChange_field("pswd", "", status);
	displayChange_field("confirm_pswd", "", status);
}

function displayChange_block_2(status) {
	displayChange_field("centro", "", status);
	displayChange_field("prefijo", "", status);
	displayChange_field("aplica_comision_venta", "", status);
}

function displayChange_block_3(status) {
	displayChange_field("active", "", status);
	displayChange_field("usa_ptv", "", status);
	displayChange_field("horario_id", "", status);
	displayChange_field("report_campo", "", status);
	displayChange_field("no_tramitar_requisiciones", "", status);
	displayChange_field("all_sedes", "", status);
	displayChange_field("especialidad_medica", "", status);
}

function displayChange_block_4(status) {
	displayChange_field("groups", "", status);
}

function displayChange_block_5(status) {
	displayChange_field("puede_usar_app", "", status);
}

function displayChange_block_6(status) {
	displayChange_field("pass", "", status);
	displayChange_field("confirm_pass", "", status);
}

function displayChange_block_7(status) {
	displayChange_field("parametro", "", status);
	displayChange_field("lista_1", "", status);
	displayChange_field("impresion", "", status);
	displayChange_field("cliente_default", "", status);
	displayChange_field("resolucion_credito", "", status);
}

function displayChange_block_8(status) {
	displayChange_field("funciones", "", status);
	displayChange_field("busqueda", "", status);
}

function displayChange_row(row, status) {
	displayChange_field_int_ext(row, status);
	displayChange_field_name(row, status);
	displayChange_field_nom_ext(row, status);
	displayChange_field_email(row, status);
	displayChange_field_login(row, status);
	displayChange_field_pswd(row, status);
	displayChange_field_confirm_pswd(row, status);
	displayChange_field_centro(row, status);
	displayChange_field_prefijo(row, status);
	displayChange_field_aplica_comision_venta(row, status);
	displayChange_field_active(row, status);
	displayChange_field_usa_ptv(row, status);
	displayChange_field_horario_id(row, status);
	displayChange_field_report_campo(row, status);
	displayChange_field_no_tramitar_requisiciones(row, status);
	displayChange_field_all_sedes(row, status);
	displayChange_field_especialidad_medica(row, status);
	displayChange_field_groups(row, status);
	displayChange_field_puede_usar_app(row, status);
	displayChange_field_pass(row, status);
	displayChange_field_confirm_pass(row, status);
	displayChange_field_parametro(row, status);
	displayChange_field_lista_1(row, status);
	displayChange_field_impresion(row, status);
	displayChange_field_cliente_default(row, status);
	displayChange_field_resolucion_credito(row, status);
	displayChange_field_funciones(row, status);
	displayChange_field_busqueda(row, status);
}

function displayChange_field(field, row, status) {
	if ("int_ext" == field) {
		displayChange_field_int_ext(row, status);
	}
	if ("name" == field) {
		displayChange_field_name(row, status);
	}
	if ("nom_ext" == field) {
		displayChange_field_nom_ext(row, status);
	}
	if ("email" == field) {
		displayChange_field_email(row, status);
	}
	if ("login" == field) {
		displayChange_field_login(row, status);
	}
	if ("pswd" == field) {
		displayChange_field_pswd(row, status);
	}
	if ("confirm_pswd" == field) {
		displayChange_field_confirm_pswd(row, status);
	}
	if ("centro" == field) {
		displayChange_field_centro(row, status);
	}
	if ("prefijo" == field) {
		displayChange_field_prefijo(row, status);
	}
	if ("aplica_comision_venta" == field) {
		displayChange_field_aplica_comision_venta(row, status);
	}
	if ("active" == field) {
		displayChange_field_active(row, status);
	}
	if ("usa_ptv" == field) {
		displayChange_field_usa_ptv(row, status);
	}
	if ("horario_id" == field) {
		displayChange_field_horario_id(row, status);
	}
	if ("report_campo" == field) {
		displayChange_field_report_campo(row, status);
	}
	if ("no_tramitar_requisiciones" == field) {
		displayChange_field_no_tramitar_requisiciones(row, status);
	}
	if ("all_sedes" == field) {
		displayChange_field_all_sedes(row, status);
	}
	if ("especialidad_medica" == field) {
		displayChange_field_especialidad_medica(row, status);
	}
	if ("groups" == field) {
		displayChange_field_groups(row, status);
	}
	if ("puede_usar_app" == field) {
		displayChange_field_puede_usar_app(row, status);
	}
	if ("pass" == field) {
		displayChange_field_pass(row, status);
	}
	if ("confirm_pass" == field) {
		displayChange_field_confirm_pass(row, status);
	}
	if ("parametro" == field) {
		displayChange_field_parametro(row, status);
	}
	if ("lista_1" == field) {
		displayChange_field_lista_1(row, status);
	}
	if ("impresion" == field) {
		displayChange_field_impresion(row, status);
	}
	if ("cliente_default" == field) {
		displayChange_field_cliente_default(row, status);
	}
	if ("resolucion_credito" == field) {
		displayChange_field_resolucion_credito(row, status);
	}
	if ("funciones" == field) {
		displayChange_field_funciones(row, status);
	}
	if ("busqueda" == field) {
		displayChange_field_busqueda(row, status);
	}
}

function displayChange_field_int_ext(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_int_ext__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_int_ext" + row).select2("destroy");
		}
		scJQSelect2Add(row, "int_ext");
	}
}

function displayChange_field_name(row, status) {
}

function displayChange_field_nom_ext(row, status) {
}

function displayChange_field_email(row, status) {
}

function displayChange_field_login(row, status) {
}

function displayChange_field_pswd(row, status) {
}

function displayChange_field_confirm_pswd(row, status) {
}

function displayChange_field_centro(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_centro__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_centro" + row).select2("destroy");
		}
		scJQSelect2Add(row, "centro");
	}
}

function displayChange_field_prefijo(row, status) {
}

function displayChange_field_aplica_comision_venta(row, status) {
}

function displayChange_field_active(row, status) {
}

function displayChange_field_usa_ptv(row, status) {
}

function displayChange_field_horario_id(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_horario_id__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_horario_id" + row).select2("destroy");
		}
		scJQSelect2Add(row, "horario_id");
	}
}

function displayChange_field_report_campo(row, status) {
}

function displayChange_field_no_tramitar_requisiciones(row, status) {
}

function displayChange_field_all_sedes(row, status) {
}

function displayChange_field_especialidad_medica(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_especialidad_medica__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_especialidad_medica" + row).select2("destroy");
		}
		scJQSelect2Add(row, "especialidad_medica");
	}
}

function displayChange_field_groups(row, status) {
}

function displayChange_field_puede_usar_app(row, status) {
}

function displayChange_field_pass(row, status) {
}

function displayChange_field_confirm_pass(row, status) {
}

function displayChange_field_parametro(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_parametro__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_parametro" + row).select2("destroy");
		}
		scJQSelect2Add(row, "parametro");
	}
}

function displayChange_field_lista_1(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_lista_1__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_lista_1" + row).select2("destroy");
		}
		scJQSelect2Add(row, "lista_1");
	}
}

function displayChange_field_impresion(row, status) {
}

function displayChange_field_cliente_default(row, status) {
}

function displayChange_field_resolucion_credito(row, status) {
}

function displayChange_field_funciones(row, status) {
}

function displayChange_field_busqueda(row, status) {
}

function scRecreateSelect2() {
	displayChange_field_int_ext("all", "on");
	displayChange_field_centro("all", "on");
	displayChange_field_horario_id("all", "on");
	displayChange_field_especialidad_medica("all", "on");
	displayChange_field_parametro("all", "on");
	displayChange_field_lista_1("all", "on");
}
function scResetPagesDisplay() {
	$(".sc-form-page").show();
}

function scHidePage(pageNo) {
	$("#id_app_form_edit_users_form" + pageNo).hide();
}

function scCheckNoPageSelected() {
	if (!$(".sc-form-page").filter(".scTabActive").filter(":visible").length) {
		var inactiveTabs = $(".sc-form-page").filter(".scTabInactive").filter(":visible");
		if (inactiveTabs.length) {
			var tabNo = $(inactiveTabs[0]).attr("id").substr(27);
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
                         $(t).html("<a href=\"javascript:nm_mostra_doc('0', '"+rs2+"', 'app_form_edit_users')\">"+$('#id_read_on_'+field+iSeqRow).text()+"</a>");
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
  if (null == specificField || "int_ext" == specificField) {
    scJQSelect2Add_int_ext(seqRow);
  }
  if (null == specificField || "centro" == specificField) {
    scJQSelect2Add_centro(seqRow);
  }
  if (null == specificField || "horario_id" == specificField) {
    scJQSelect2Add_horario_id(seqRow);
  }
  if (null == specificField || "especialidad_medica" == specificField) {
    scJQSelect2Add_especialidad_medica(seqRow);
  }
  if (null == specificField || "parametro" == specificField) {
    scJQSelect2Add_parametro(seqRow);
  }
  if (null == specificField || "lista_1" == specificField) {
    scJQSelect2Add_lista_1(seqRow);
  }
} // scJQSelect2Add

function scJQSelect2Add_int_ext(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_int_ext_obj" : "#id_sc_field_int_ext" + seqRow;
  $(elemSelector).select2(
    {
      minimumResultsForSearch: Infinity,
      containerCssClass: 'css_int_ext_obj',
      dropdownCssClass: 'css_int_ext_obj',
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

function scJQSelect2Add_centro(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_centro_obj" : "#id_sc_field_centro" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_centro_obj',
      dropdownCssClass: 'css_centro_obj',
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

function scJQSelect2Add_horario_id(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_horario_id_obj" : "#id_sc_field_horario_id" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_horario_id_obj',
      dropdownCssClass: 'css_horario_id_obj',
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

function scJQSelect2Add_especialidad_medica(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_especialidad_medica_obj" : "#id_sc_field_especialidad_medica" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_especialidad_medica_obj',
      dropdownCssClass: 'css_especialidad_medica_obj',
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

function scJQSelect2Add_parametro(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_parametro_obj" : "#id_sc_field_parametro" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_parametro_obj',
      dropdownCssClass: 'css_parametro_obj',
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

function scJQSelect2Add_lista_1(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_lista_1_obj" : "#id_sc_field_lista_1" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_lista_1_obj',
      dropdownCssClass: 'css_lista_1_obj',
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
  setTimeout(function () { if ('function' == typeof displayChange_field_int_ext) { displayChange_field_int_ext(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_centro) { displayChange_field_centro(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_horario_id) { displayChange_field_horario_id(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_especialidad_medica) { displayChange_field_especialidad_medica(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_parametro) { displayChange_field_parametro(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_lista_1) { displayChange_field_lista_1(iLine, "on"); } }, 150);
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

