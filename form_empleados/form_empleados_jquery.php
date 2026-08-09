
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
      case 'foto':
      case 'presentacion':
      case 'activo':
      case 'identificatipo':
      case 'id_empleado':
      case 'digito_verificacion':
      case 'invisible_en_identificacion':
      case 'departamento_expedicion_identificacion':
      case 'ciudad_expedicion_identificacion':
      case 'primer_nombre':
      case 'segundo_nombre':
      case 'primer_apellido':
      case 'segundo_apellido':
      case 'sexo':
      case 'estadociv':
      case 'pais':
      case 'departamento':
      case 'municipio':
      case 'direccion':
      case 'mail':
      case 'telefono':
      case 'celular':
      case 'nom_contacto':
      case 'tel_contacto':
      case 'fnacimiento':
      case 'lugarnac':
      case 'estrato':
      case 'tipo_sangre':
      case 'rh':
      case 'escolaridad':
      case 'casa_propia':
      case 'profesion':
        sc_exib_ocult_pag('form_empleados_form0');
        break;
      case 'fecha_ing':
      case 'fechafin':
      case 'tipocont':
      case 'tipo_tra_minsalud':
      case 'subtipo_minsalud':
      case 'termino_contrato':
      case 'empresa':
      case 'ccost':
      case 'cargo':
      case 'salario':
      case 'tipo_salario':
      case 'formapago':
      case 'pago_auxilio':
      case 'quincena_auxilio':
      case 'tipo_parametro':
      case 'immediate_boss':
      case 'aprobar_sol_empleado':
      case 'prima_minimo':
      case 'metodo_pago':
      case 'operador_pila':
      case 'banco':
      case 'tipocuenta':
      case 'ncuenta':
      case 'eps':
      case 'fechaeps':
      case 'arl':
      case 'fechaarl':
      case 'fpen':
      case 'fechapen':
      case 'fondocesan':
      case 'fechafondocesa':
      case 'caja':
      case 'fechacaja':
      case 'act_decreto_2090':
      case 'riesgo':
        sc_exib_ocult_pag('form_empleados_form1');
        break;
      case 'pratica_deporte':
      case 'cual_deporte':
      case 'alergico':
      case 'nombre_alergia':
      case 'personas_acargo':
      case 'num_hijos':
      case 'fexpcarnet':
      case 'nrocarnet':
      case 'fvencecarnet':
      case 'motivoret':
      case 'codvendedor':
      case 'observacion':
      case 'firma_digital':
        sc_exib_ocult_pag('form_empleados_form2');
        break;
      case 'cap':
        sc_exib_ocult_pag('form_empleados_form3');
        break;
      case 'contract':
        sc_exib_ocult_pag('form_empleados_form4');
        break;
      case 'vacas':
        sc_exib_ocult_pag('form_empleados_form5');
        break;
      case 'nov_fija':
        sc_exib_ocult_pag('form_empleados_form6');
        break;
      case 'resultado_exam':
        sc_exib_ocult_pag('form_empleados_form7');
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
  scEventControl_data["foto" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["presentacion" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["activo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["identificatipo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["id_empleado" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["digito_verificacion" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["invisible_en_identificacion" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["departamento_expedicion_identificacion" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["ciudad_expedicion_identificacion" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["primer_nombre" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["segundo_nombre" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["primer_apellido" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["segundo_apellido" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["sexo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["estadociv" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["pais" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["departamento" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["municipio" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["direccion" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["mail" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["telefono" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["celular" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["nom_contacto" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["tel_contacto" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["fnacimiento" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["lugarnac" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["estrato" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["tipo_sangre" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["rh" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["escolaridad" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["casa_propia" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["profesion" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["fecha_ing" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["fechafin" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["tipocont" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["tipo_tra_minsalud" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["subtipo_minsalud" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["termino_contrato" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["empresa" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["ccost" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cargo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["salario" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["tipo_salario" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["formapago" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["pago_auxilio" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["quincena_auxilio" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["tipo_parametro" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["immediate_boss" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["aprobar_sol_empleado" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["prima_minimo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["metodo_pago" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["operador_pila" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["banco" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["tipocuenta" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["ncuenta" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["eps" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["fechaeps" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["arl" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["fechaarl" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["fpen" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["fechapen" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["fondocesan" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["fechafondocesa" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["caja" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["fechacaja" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["act_decreto_2090" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["riesgo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["pratica_deporte" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cual_deporte" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["alergico" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["nombre_alergia" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["personas_acargo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["num_hijos" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["fexpcarnet" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["nrocarnet" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["fvencecarnet" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["motivoret" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["codvendedor" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["observacion" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["firma_digital" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cap" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["contract" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["vacas" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["nov_fija" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["resultado_exam" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["presentacion" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["presentacion" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["activo" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["activo" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["identificatipo" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["identificatipo" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["id_empleado" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["id_empleado" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["digito_verificacion" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["digito_verificacion" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["invisible_en_identificacion" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["invisible_en_identificacion" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["departamento_expedicion_identificacion" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["departamento_expedicion_identificacion" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["ciudad_expedicion_identificacion" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["ciudad_expedicion_identificacion" + iSeqRow]["change"]) {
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
  if (scEventControl_data["sexo" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["sexo" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["estadociv" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["estadociv" + iSeqRow]["change"]) {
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
  if (scEventControl_data["direccion" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["direccion" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["mail" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["mail" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["telefono" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["telefono" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["celular" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["celular" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["nom_contacto" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["nom_contacto" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["tel_contacto" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tel_contacto" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["fnacimiento" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["fnacimiento" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["lugarnac" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["lugarnac" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["estrato" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["estrato" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["tipo_sangre" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tipo_sangre" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["rh" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["rh" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["escolaridad" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["escolaridad" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["casa_propia" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["casa_propia" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["profesion" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["profesion" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["fecha_ing" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["fecha_ing" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["fechafin" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["fechafin" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["tipocont" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tipocont" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["tipo_tra_minsalud" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tipo_tra_minsalud" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["subtipo_minsalud" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["subtipo_minsalud" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["termino_contrato" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["termino_contrato" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["empresa" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["empresa" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["ccost" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["ccost" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cargo" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cargo" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["salario" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["salario" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["tipo_salario" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tipo_salario" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["formapago" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["formapago" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["pago_auxilio" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["pago_auxilio" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["quincena_auxilio" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["quincena_auxilio" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["tipo_parametro" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tipo_parametro" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["immediate_boss" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["immediate_boss" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["aprobar_sol_empleado" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["aprobar_sol_empleado" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["prima_minimo" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["prima_minimo" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["metodo_pago" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["metodo_pago" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["operador_pila" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["operador_pila" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["banco" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["banco" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["tipocuenta" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tipocuenta" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["ncuenta" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["ncuenta" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["eps" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["eps" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["fechaeps" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["fechaeps" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["arl" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["arl" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["fechaarl" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["fechaarl" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["fpen" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["fpen" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["fechapen" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["fechapen" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["fondocesan" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["fondocesan" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["fechafondocesa" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["fechafondocesa" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["caja" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["caja" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["fechacaja" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["fechacaja" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["act_decreto_2090" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["act_decreto_2090" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["riesgo" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["riesgo" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["pratica_deporte" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["pratica_deporte" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cual_deporte" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cual_deporte" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["alergico" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["alergico" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["nombre_alergia" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["nombre_alergia" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["personas_acargo" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["personas_acargo" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["num_hijos" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["num_hijos" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["fexpcarnet" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["fexpcarnet" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["nrocarnet" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["nrocarnet" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["fvencecarnet" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["fvencecarnet" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["motivoret" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["motivoret" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["codvendedor" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["codvendedor" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["observacion" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["observacion" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cap" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cap" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["contract" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["contract" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["vacas" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["vacas" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["nov_fija" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["nov_fija" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["resultado_exam" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["resultado_exam" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["lugarnac" + iSeqRow]["autocomp"]) {
    return true;
  }
  if (scEventControl_data["immediate_boss" + iSeqRow]["autocomp"]) {
    return true;
  }
  if (scEventControl_data["pais" + iSeqRow]["autocomp"]) {
    return true;
  }
  if (scEventControl_data["operador_pila" + iSeqRow]["autocomp"]) {
    return true;
  }
  return false;
} // scEventControl_active

function scEventControl_onFocus(oField, iSeq) {
  var fieldId, fieldName;
  fieldId = $(oField).attr("id");
  fieldName = fieldId.substr(12);
  scEventControl_data[fieldName]["blur"] = true;
  if ("activo" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("identificatipo" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("departamento_expedicion_identificacion" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("ciudad_expedicion_identificacion" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("sexo" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("estadociv" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("departamento" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("municipio" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("estrato" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("tipo_sangre" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("rh" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("tipocont" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("tipo_tra_minsalud" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("subtipo_minsalud" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("termino_contrato" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("empresa" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("ccost" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("cargo" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("tipo_parametro" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("metodo_pago" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("banco" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("tipocuenta" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("eps" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("arl" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("fpen" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("fondocesan" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("caja" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("act_decreto_2090" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("riesgo" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("pratica_deporte" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("alergico" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("motivoret" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("cargo" + iSeq == fieldName) {
    scEventControl_data[fieldName]["change"]   = true;
    scEventControl_data[fieldName]["original"] = $(oField).val();
    scEventControl_data[fieldName]["calculated"] = $(oField).val();
    return;
  }
  if ("id_empleado" + iSeq == fieldName) {
    scEventControl_data[fieldName]["change"]   = true;
    scEventControl_data[fieldName]["original"] = $(oField).val();
    scEventControl_data[fieldName]["calculated"] = $(oField).val();
    return;
  }
  if ("tipocont" + iSeq == fieldName) {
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
  $('#id_sc_field_id_t' + iSeqRow).bind('change', function() { sc_form_empleados_id_t_onchange(this, iSeqRow) });
  $('#id_sc_field_id_empleado' + iSeqRow).bind('blur', function() { sc_form_empleados_id_empleado_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_form_empleados_id_empleado_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_empleados_id_empleado_onfocus(this, iSeqRow) });
  $('#id_sc_field_primer_nombre' + iSeqRow).bind('blur', function() { sc_form_empleados_primer_nombre_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_form_empleados_primer_nombre_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_form_empleados_primer_nombre_onfocus(this, iSeqRow) });
  $('#id_sc_field_segundo_nombre' + iSeqRow).bind('blur', function() { sc_form_empleados_segundo_nombre_onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_form_empleados_segundo_nombre_onchange(this, iSeqRow) })
                                            .bind('focus', function() { sc_form_empleados_segundo_nombre_onfocus(this, iSeqRow) });
  $('#id_sc_field_primer_apellido' + iSeqRow).bind('blur', function() { sc_form_empleados_primer_apellido_onblur(this, iSeqRow) })
                                             .bind('change', function() { sc_form_empleados_primer_apellido_onchange(this, iSeqRow) })
                                             .bind('focus', function() { sc_form_empleados_primer_apellido_onfocus(this, iSeqRow) });
  $('#id_sc_field_segundo_apellido' + iSeqRow).bind('blur', function() { sc_form_empleados_segundo_apellido_onblur(this, iSeqRow) })
                                              .bind('change', function() { sc_form_empleados_segundo_apellido_onchange(this, iSeqRow) })
                                              .bind('focus', function() { sc_form_empleados_segundo_apellido_onfocus(this, iSeqRow) });
  $('#id_sc_field_sexo' + iSeqRow).bind('blur', function() { sc_form_empleados_sexo_onblur(this, iSeqRow) })
                                  .bind('change', function() { sc_form_empleados_sexo_onchange(this, iSeqRow) })
                                  .bind('focus', function() { sc_form_empleados_sexo_onfocus(this, iSeqRow) });
  $('#id_sc_field_direccion' + iSeqRow).bind('blur', function() { sc_form_empleados_direccion_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_form_empleados_direccion_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_empleados_direccion_onfocus(this, iSeqRow) });
  $('#id_sc_field_estadociv' + iSeqRow).bind('blur', function() { sc_form_empleados_estadociv_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_form_empleados_estadociv_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_empleados_estadociv_onfocus(this, iSeqRow) });
  $('#id_sc_field_fnacimiento' + iSeqRow).bind('blur', function() { sc_form_empleados_fnacimiento_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_form_empleados_fnacimiento_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_empleados_fnacimiento_onfocus(this, iSeqRow) });
  $('#id_sc_field_telefono' + iSeqRow).bind('blur', function() { sc_form_empleados_telefono_onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_form_empleados_telefono_onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_empleados_telefono_onfocus(this, iSeqRow) });
  $('#id_sc_field_celular' + iSeqRow).bind('blur', function() { sc_form_empleados_celular_onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_form_empleados_celular_onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_empleados_celular_onfocus(this, iSeqRow) });
  $('#id_sc_field_mail' + iSeqRow).bind('blur', function() { sc_form_empleados_mail_onblur(this, iSeqRow) })
                                  .bind('change', function() { sc_form_empleados_mail_onchange(this, iSeqRow) })
                                  .bind('focus', function() { sc_form_empleados_mail_onfocus(this, iSeqRow) });
  $('#id_sc_field_cargo' + iSeqRow).bind('blur', function() { sc_form_empleados_cargo_onblur(this, iSeqRow) })
                                   .bind('change', function() { sc_form_empleados_cargo_onchange(this, iSeqRow) })
                                   .bind('focus', function() { sc_form_empleados_cargo_onfocus(this, iSeqRow) });
  $('#id_sc_field_salario' + iSeqRow).bind('blur', function() { sc_form_empleados_salario_onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_form_empleados_salario_onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_empleados_salario_onfocus(this, iSeqRow) });
  $('#id_sc_field_fecha_ing' + iSeqRow).bind('blur', function() { sc_form_empleados_fecha_ing_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_form_empleados_fecha_ing_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_empleados_fecha_ing_onfocus(this, iSeqRow) });
  $('#id_sc_field_fechafin' + iSeqRow).bind('blur', function() { sc_form_empleados_fechafin_onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_form_empleados_fechafin_onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_empleados_fechafin_onfocus(this, iSeqRow) });
  $('#id_sc_field_lugarnac' + iSeqRow).bind('blur', function() { sc_form_empleados_lugarnac_onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_form_empleados_lugarnac_onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_empleados_lugarnac_onfocus(this, iSeqRow) });
  $('#id_sc_field_tipocont' + iSeqRow).bind('blur', function() { sc_form_empleados_tipocont_onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_form_empleados_tipocont_onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_empleados_tipocont_onfocus(this, iSeqRow) });
  $('#id_sc_field_ccost' + iSeqRow).bind('blur', function() { sc_form_empleados_ccost_onblur(this, iSeqRow) })
                                   .bind('change', function() { sc_form_empleados_ccost_onchange(this, iSeqRow) })
                                   .bind('focus', function() { sc_form_empleados_ccost_onfocus(this, iSeqRow) });
  $('#id_sc_field_eps' + iSeqRow).bind('blur', function() { sc_form_empleados_eps_onblur(this, iSeqRow) })
                                 .bind('change', function() { sc_form_empleados_eps_onchange(this, iSeqRow) })
                                 .bind('focus', function() { sc_form_empleados_eps_onfocus(this, iSeqRow) });
  $('#id_sc_field_fechaeps' + iSeqRow).bind('blur', function() { sc_form_empleados_fechaeps_onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_form_empleados_fechaeps_onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_empleados_fechaeps_onfocus(this, iSeqRow) });
  $('#id_sc_field_arl' + iSeqRow).bind('blur', function() { sc_form_empleados_arl_onblur(this, iSeqRow) })
                                 .bind('change', function() { sc_form_empleados_arl_onchange(this, iSeqRow) })
                                 .bind('focus', function() { sc_form_empleados_arl_onfocus(this, iSeqRow) });
  $('#id_sc_field_fechaarl' + iSeqRow).bind('blur', function() { sc_form_empleados_fechaarl_onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_form_empleados_fechaarl_onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_empleados_fechaarl_onfocus(this, iSeqRow) });
  $('#id_sc_field_fpen' + iSeqRow).bind('blur', function() { sc_form_empleados_fpen_onblur(this, iSeqRow) })
                                  .bind('change', function() { sc_form_empleados_fpen_onchange(this, iSeqRow) })
                                  .bind('focus', function() { sc_form_empleados_fpen_onfocus(this, iSeqRow) });
  $('#id_sc_field_fechapen' + iSeqRow).bind('blur', function() { sc_form_empleados_fechapen_onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_form_empleados_fechapen_onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_empleados_fechapen_onfocus(this, iSeqRow) });
  $('#id_sc_field_caja' + iSeqRow).bind('blur', function() { sc_form_empleados_caja_onblur(this, iSeqRow) })
                                  .bind('change', function() { sc_form_empleados_caja_onchange(this, iSeqRow) })
                                  .bind('focus', function() { sc_form_empleados_caja_onfocus(this, iSeqRow) });
  $('#id_sc_field_fechacaja' + iSeqRow).bind('blur', function() { sc_form_empleados_fechacaja_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_form_empleados_fechacaja_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_empleados_fechacaja_onfocus(this, iSeqRow) });
  $('#id_sc_field_riesgo' + iSeqRow).bind('blur', function() { sc_form_empleados_riesgo_onblur(this, iSeqRow) })
                                    .bind('change', function() { sc_form_empleados_riesgo_onchange(this, iSeqRow) })
                                    .bind('focus', function() { sc_form_empleados_riesgo_onfocus(this, iSeqRow) });
  $('#id_sc_field_activo' + iSeqRow).bind('blur', function() { sc_form_empleados_activo_onblur(this, iSeqRow) })
                                    .bind('change', function() { sc_form_empleados_activo_onchange(this, iSeqRow) })
                                    .bind('focus', function() { sc_form_empleados_activo_onfocus(this, iSeqRow) });
  $('#id_sc_field_formapago' + iSeqRow).bind('blur', function() { sc_form_empleados_formapago_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_form_empleados_formapago_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_empleados_formapago_onfocus(this, iSeqRow) });
  $('#id_sc_field_estrato' + iSeqRow).bind('blur', function() { sc_form_empleados_estrato_onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_form_empleados_estrato_onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_empleados_estrato_onfocus(this, iSeqRow) });
  $('#id_sc_field_escolaridad' + iSeqRow).bind('blur', function() { sc_form_empleados_escolaridad_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_form_empleados_escolaridad_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_empleados_escolaridad_onfocus(this, iSeqRow) });
  $('#id_sc_field_tipo_sangre' + iSeqRow).bind('blur', function() { sc_form_empleados_tipo_sangre_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_form_empleados_tipo_sangre_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_empleados_tipo_sangre_onfocus(this, iSeqRow) });
  $('#id_sc_field_fecharetiro' + iSeqRow).bind('change', function() { sc_form_empleados_fecharetiro_onchange(this, iSeqRow) });
  $('#id_sc_field_motivoret' + iSeqRow).bind('blur', function() { sc_form_empleados_motivoret_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_form_empleados_motivoret_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_empleados_motivoret_onfocus(this, iSeqRow) });
  $('#id_sc_field_foto' + iSeqRow).bind('blur', function() { sc_form_empleados_foto_onblur(this, iSeqRow) })
                                  .bind('change', function() { sc_form_empleados_foto_onchange(this, iSeqRow) })
                                  .bind('focus', function() { sc_form_empleados_foto_onfocus(this, iSeqRow) });
  $('#id_sc_field_banco' + iSeqRow).bind('blur', function() { sc_form_empleados_banco_onblur(this, iSeqRow) })
                                   .bind('change', function() { sc_form_empleados_banco_onchange(this, iSeqRow) })
                                   .bind('focus', function() { sc_form_empleados_banco_onfocus(this, iSeqRow) });
  $('#id_sc_field_ncuenta' + iSeqRow).bind('blur', function() { sc_form_empleados_ncuenta_onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_form_empleados_ncuenta_onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_empleados_ncuenta_onfocus(this, iSeqRow) });
  $('#id_sc_field_tipocuenta' + iSeqRow).bind('blur', function() { sc_form_empleados_tipocuenta_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_form_empleados_tipocuenta_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_empleados_tipocuenta_onfocus(this, iSeqRow) });
  $('#id_sc_field_nrocarnet' + iSeqRow).bind('blur', function() { sc_form_empleados_nrocarnet_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_form_empleados_nrocarnet_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_empleados_nrocarnet_onfocus(this, iSeqRow) });
  $('#id_sc_field_fexpcarnet' + iSeqRow).bind('blur', function() { sc_form_empleados_fexpcarnet_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_form_empleados_fexpcarnet_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_empleados_fexpcarnet_onfocus(this, iSeqRow) });
  $('#id_sc_field_fvencecarnet' + iSeqRow).bind('blur', function() { sc_form_empleados_fvencecarnet_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_form_empleados_fvencecarnet_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_empleados_fvencecarnet_onfocus(this, iSeqRow) });
  $('#id_sc_field_profesion' + iSeqRow).bind('blur', function() { sc_form_empleados_profesion_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_form_empleados_profesion_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_empleados_profesion_onfocus(this, iSeqRow) });
  $('#id_sc_field_observacion' + iSeqRow).bind('blur', function() { sc_form_empleados_observacion_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_form_empleados_observacion_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_empleados_observacion_onfocus(this, iSeqRow) });
  $('#id_sc_field_empresa' + iSeqRow).bind('blur', function() { sc_form_empleados_empresa_onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_form_empleados_empresa_onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_empleados_empresa_onfocus(this, iSeqRow) });
  $('#id_sc_field_fondocesan' + iSeqRow).bind('blur', function() { sc_form_empleados_fondocesan_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_form_empleados_fondocesan_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_empleados_fondocesan_onfocus(this, iSeqRow) });
  $('#id_sc_field_fechafondocesa' + iSeqRow).bind('blur', function() { sc_form_empleados_fechafondocesa_onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_form_empleados_fechafondocesa_onchange(this, iSeqRow) })
                                            .bind('focus', function() { sc_form_empleados_fechafondocesa_onfocus(this, iSeqRow) });
  $('#id_sc_field_identificatipo' + iSeqRow).bind('blur', function() { sc_form_empleados_identificatipo_onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_form_empleados_identificatipo_onchange(this, iSeqRow) })
                                            .bind('focus', function() { sc_form_empleados_identificatipo_onfocus(this, iSeqRow) });
  $('#id_sc_field_rh' + iSeqRow).bind('blur', function() { sc_form_empleados_rh_onblur(this, iSeqRow) })
                                .bind('change', function() { sc_form_empleados_rh_onchange(this, iSeqRow) })
                                .bind('focus', function() { sc_form_empleados_rh_onfocus(this, iSeqRow) });
  $('#id_sc_field_casa_propia' + iSeqRow).bind('blur', function() { sc_form_empleados_casa_propia_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_form_empleados_casa_propia_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_empleados_casa_propia_onfocus(this, iSeqRow) });
  $('#id_sc_field_pratica_deporte' + iSeqRow).bind('blur', function() { sc_form_empleados_pratica_deporte_onblur(this, iSeqRow) })
                                             .bind('change', function() { sc_form_empleados_pratica_deporte_onchange(this, iSeqRow) })
                                             .bind('focus', function() { sc_form_empleados_pratica_deporte_onfocus(this, iSeqRow) });
  $('#id_sc_field_cual_deporte' + iSeqRow).bind('blur', function() { sc_form_empleados_cual_deporte_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_form_empleados_cual_deporte_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_empleados_cual_deporte_onfocus(this, iSeqRow) });
  $('#id_sc_field_alergico' + iSeqRow).bind('blur', function() { sc_form_empleados_alergico_onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_form_empleados_alergico_onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_empleados_alergico_onfocus(this, iSeqRow) });
  $('#id_sc_field_nombre_alergia' + iSeqRow).bind('blur', function() { sc_form_empleados_nombre_alergia_onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_form_empleados_nombre_alergia_onchange(this, iSeqRow) })
                                            .bind('focus', function() { sc_form_empleados_nombre_alergia_onfocus(this, iSeqRow) });
  $('#id_sc_field_personas_acargo' + iSeqRow).bind('blur', function() { sc_form_empleados_personas_acargo_onblur(this, iSeqRow) })
                                             .bind('change', function() { sc_form_empleados_personas_acargo_onchange(this, iSeqRow) })
                                             .bind('focus', function() { sc_form_empleados_personas_acargo_onfocus(this, iSeqRow) });
  $('#id_sc_field_num_hijos' + iSeqRow).bind('blur', function() { sc_form_empleados_num_hijos_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_form_empleados_num_hijos_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_empleados_num_hijos_onfocus(this, iSeqRow) });
  $('#id_sc_field_firma_digital' + iSeqRow).bind('blur', function() { sc_form_empleados_firma_digital_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_form_empleados_firma_digital_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_form_empleados_firma_digital_onfocus(this, iSeqRow) });
  $('#id_sc_field_tipo_parametro' + iSeqRow).bind('blur', function() { sc_form_empleados_tipo_parametro_onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_form_empleados_tipo_parametro_onchange(this, iSeqRow) })
                                            .bind('focus', function() { sc_form_empleados_tipo_parametro_onfocus(this, iSeqRow) });
  $('#id_sc_field_immediate_boss' + iSeqRow).bind('blur', function() { sc_form_empleados_immediate_boss_onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_form_empleados_immediate_boss_onchange(this, iSeqRow) })
                                            .bind('focus', function() { sc_form_empleados_immediate_boss_onfocus(this, iSeqRow) });
  $('#id_sc_field_termino_contrato' + iSeqRow).bind('blur', function() { sc_form_empleados_termino_contrato_onblur(this, iSeqRow) })
                                              .bind('change', function() { sc_form_empleados_termino_contrato_onchange(this, iSeqRow) })
                                              .bind('focus', function() { sc_form_empleados_termino_contrato_onfocus(this, iSeqRow) });
  $('#id_sc_field_pago_auxilio' + iSeqRow).bind('blur', function() { sc_form_empleados_pago_auxilio_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_form_empleados_pago_auxilio_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_empleados_pago_auxilio_onfocus(this, iSeqRow) });
  $('#id_sc_field_quincena_auxilio' + iSeqRow).bind('blur', function() { sc_form_empleados_quincena_auxilio_onblur(this, iSeqRow) })
                                              .bind('change', function() { sc_form_empleados_quincena_auxilio_onchange(this, iSeqRow) })
                                              .bind('focus', function() { sc_form_empleados_quincena_auxilio_onfocus(this, iSeqRow) });
  $('#id_sc_field_metodo_pago' + iSeqRow).bind('blur', function() { sc_form_empleados_metodo_pago_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_form_empleados_metodo_pago_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_empleados_metodo_pago_onfocus(this, iSeqRow) });
  $('#id_sc_field_pais' + iSeqRow).bind('blur', function() { sc_form_empleados_pais_onblur(this, iSeqRow) })
                                  .bind('change', function() { sc_form_empleados_pais_onchange(this, iSeqRow) })
                                  .bind('focus', function() { sc_form_empleados_pais_onfocus(this, iSeqRow) });
  $('#id_sc_field_departamento' + iSeqRow).bind('blur', function() { sc_form_empleados_departamento_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_form_empleados_departamento_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_empleados_departamento_onfocus(this, iSeqRow) });
  $('#id_sc_field_municipio' + iSeqRow).bind('blur', function() { sc_form_empleados_municipio_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_form_empleados_municipio_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_empleados_municipio_onfocus(this, iSeqRow) });
  $('#id_sc_field_digito_verificacion' + iSeqRow).bind('blur', function() { sc_form_empleados_digito_verificacion_onblur(this, iSeqRow) })
                                                 .bind('change', function() { sc_form_empleados_digito_verificacion_onchange(this, iSeqRow) })
                                                 .bind('focus', function() { sc_form_empleados_digito_verificacion_onfocus(this, iSeqRow) });
  $('#id_sc_field_tipo_salario' + iSeqRow).bind('blur', function() { sc_form_empleados_tipo_salario_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_form_empleados_tipo_salario_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_empleados_tipo_salario_onfocus(this, iSeqRow) });
  $('#id_sc_field_prima_minimo' + iSeqRow).bind('blur', function() { sc_form_empleados_prima_minimo_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_form_empleados_prima_minimo_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_empleados_prima_minimo_onfocus(this, iSeqRow) });
  $('#id_sc_field_tipo_tra_minsalud' + iSeqRow).bind('blur', function() { sc_form_empleados_tipo_tra_minsalud_onblur(this, iSeqRow) })
                                               .bind('change', function() { sc_form_empleados_tipo_tra_minsalud_onchange(this, iSeqRow) })
                                               .bind('focus', function() { sc_form_empleados_tipo_tra_minsalud_onfocus(this, iSeqRow) });
  $('#id_sc_field_act_decreto_2090' + iSeqRow).bind('blur', function() { sc_form_empleados_act_decreto_2090_onblur(this, iSeqRow) })
                                              .bind('change', function() { sc_form_empleados_act_decreto_2090_onchange(this, iSeqRow) })
                                              .bind('focus', function() { sc_form_empleados_act_decreto_2090_onfocus(this, iSeqRow) });
  $('#id_sc_field_subtipo_minsalud' + iSeqRow).bind('blur', function() { sc_form_empleados_subtipo_minsalud_onblur(this, iSeqRow) })
                                              .bind('change', function() { sc_form_empleados_subtipo_minsalud_onchange(this, iSeqRow) })
                                              .bind('focus', function() { sc_form_empleados_subtipo_minsalud_onfocus(this, iSeqRow) });
  $('#id_sc_field_codvendedor' + iSeqRow).bind('blur', function() { sc_form_empleados_codvendedor_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_form_empleados_codvendedor_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_empleados_codvendedor_onfocus(this, iSeqRow) });
  $('#id_sc_field_nom_contacto' + iSeqRow).bind('blur', function() { sc_form_empleados_nom_contacto_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_form_empleados_nom_contacto_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_empleados_nom_contacto_onfocus(this, iSeqRow) });
  $('#id_sc_field_tel_contacto' + iSeqRow).bind('blur', function() { sc_form_empleados_tel_contacto_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_form_empleados_tel_contacto_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_empleados_tel_contacto_onfocus(this, iSeqRow) });
  $('#id_sc_field_operador_pila' + iSeqRow).bind('blur', function() { sc_form_empleados_operador_pila_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_form_empleados_operador_pila_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_form_empleados_operador_pila_onfocus(this, iSeqRow) });
  $('#id_sc_field_operador_pila_cesan' + iSeqRow).bind('change', function() { sc_form_empleados_operador_pila_cesan_onchange(this, iSeqRow) });
  $('#id_sc_field_departamento_expedicion_identificacion' + iSeqRow).bind('blur', function() { sc_form_empleados_departamento_expedicion_identificacion_onblur(this, iSeqRow) })
                                                                    .bind('change', function() { sc_form_empleados_departamento_expedicion_identificacion_onchange(this, iSeqRow) })
                                                                    .bind('focus', function() { sc_form_empleados_departamento_expedicion_identificacion_onfocus(this, iSeqRow) });
  $('#id_sc_field_ciudad_expedicion_identificacion' + iSeqRow).bind('blur', function() { sc_form_empleados_ciudad_expedicion_identificacion_onblur(this, iSeqRow) })
                                                              .bind('change', function() { sc_form_empleados_ciudad_expedicion_identificacion_onchange(this, iSeqRow) })
                                                              .bind('focus', function() { sc_form_empleados_ciudad_expedicion_identificacion_onfocus(this, iSeqRow) });
  $('#id_sc_field_aprobar_sol_empleado' + iSeqRow).bind('blur', function() { sc_form_empleados_aprobar_sol_empleado_onblur(this, iSeqRow) })
                                                  .bind('change', function() { sc_form_empleados_aprobar_sol_empleado_onchange(this, iSeqRow) })
                                                  .bind('focus', function() { sc_form_empleados_aprobar_sol_empleado_onfocus(this, iSeqRow) });
  $('#id_sc_field_cap' + iSeqRow).bind('blur', function() { sc_form_empleados_cap_onblur(this, iSeqRow) })
                                 .bind('change', function() { sc_form_empleados_cap_onchange(this, iSeqRow) })
                                 .bind('focus', function() { sc_form_empleados_cap_onfocus(this, iSeqRow) });
  $('#id_sc_field_contract' + iSeqRow).bind('blur', function() { sc_form_empleados_contract_onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_form_empleados_contract_onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_empleados_contract_onfocus(this, iSeqRow) });
  $('#id_sc_field_invisible_en_identificacion' + iSeqRow).bind('blur', function() { sc_form_empleados_invisible_en_identificacion_onblur(this, iSeqRow) })
                                                         .bind('change', function() { sc_form_empleados_invisible_en_identificacion_onchange(this, iSeqRow) })
                                                         .bind('focus', function() { sc_form_empleados_invisible_en_identificacion_onfocus(this, iSeqRow) });
  $('#id_sc_field_nov_fija' + iSeqRow).bind('blur', function() { sc_form_empleados_nov_fija_onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_form_empleados_nov_fija_onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_empleados_nov_fija_onfocus(this, iSeqRow) });
  $('#id_sc_field_presentacion' + iSeqRow).bind('blur', function() { sc_form_empleados_presentacion_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_form_empleados_presentacion_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_empleados_presentacion_onfocus(this, iSeqRow) });
  $('#id_sc_field_resultado_exam' + iSeqRow).bind('blur', function() { sc_form_empleados_resultado_exam_onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_form_empleados_resultado_exam_onchange(this, iSeqRow) })
                                            .bind('focus', function() { sc_form_empleados_resultado_exam_onfocus(this, iSeqRow) });
  $('#id_sc_field_vacas' + iSeqRow).bind('blur', function() { sc_form_empleados_vacas_onblur(this, iSeqRow) })
                                   .bind('change', function() { sc_form_empleados_vacas_onchange(this, iSeqRow) })
                                   .bind('focus', function() { sc_form_empleados_vacas_onfocus(this, iSeqRow) });
  $('.sc-ui-radio-escolaridad' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-radio-casa_propia' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-radio-tipo_salario' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-radio-formapago' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-checkbox-pago_auxilio' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-radio-quincena_auxilio' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-checkbox-aprobar_sol_empleado' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-checkbox-prima_minimo' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
} // scJQEventsAdd

function sc_form_empleados_id_t_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empleados_id_empleado_onblur(oThis, iSeqRow) {
  do_ajax_form_empleados_validate_id_empleado();
  scCssBlur(oThis);
}

function sc_form_empleados_id_empleado_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_form_empleados_event_id_empleado_onchange();
}

function sc_form_empleados_id_empleado_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empleados_primer_nombre_onblur(oThis, iSeqRow) {
  do_ajax_form_empleados_validate_primer_nombre();
  scCssBlur(oThis);
}

function sc_form_empleados_primer_nombre_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empleados_primer_nombre_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empleados_segundo_nombre_onblur(oThis, iSeqRow) {
  do_ajax_form_empleados_validate_segundo_nombre();
  scCssBlur(oThis);
}

function sc_form_empleados_segundo_nombre_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empleados_segundo_nombre_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empleados_primer_apellido_onblur(oThis, iSeqRow) {
  do_ajax_form_empleados_validate_primer_apellido();
  scCssBlur(oThis);
}

function sc_form_empleados_primer_apellido_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empleados_primer_apellido_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empleados_segundo_apellido_onblur(oThis, iSeqRow) {
  do_ajax_form_empleados_validate_segundo_apellido();
  scCssBlur(oThis);
}

function sc_form_empleados_segundo_apellido_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empleados_segundo_apellido_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empleados_sexo_onblur(oThis, iSeqRow) {
  do_ajax_form_empleados_validate_sexo();
  scCssBlur(oThis);
}

function sc_form_empleados_sexo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empleados_sexo_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empleados_direccion_onblur(oThis, iSeqRow) {
  do_ajax_form_empleados_validate_direccion();
  scCssBlur(oThis);
}

function sc_form_empleados_direccion_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empleados_direccion_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empleados_estadociv_onblur(oThis, iSeqRow) {
  do_ajax_form_empleados_validate_estadociv();
  scCssBlur(oThis);
}

function sc_form_empleados_estadociv_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empleados_estadociv_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empleados_fnacimiento_onblur(oThis, iSeqRow) {
  do_ajax_form_empleados_validate_fnacimiento();
  scCssBlur(oThis);
}

function sc_form_empleados_fnacimiento_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empleados_fnacimiento_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empleados_telefono_onblur(oThis, iSeqRow) {
  do_ajax_form_empleados_validate_telefono();
  scCssBlur(oThis);
}

function sc_form_empleados_telefono_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empleados_telefono_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empleados_celular_onblur(oThis, iSeqRow) {
  do_ajax_form_empleados_validate_celular();
  scCssBlur(oThis);
}

function sc_form_empleados_celular_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empleados_celular_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empleados_mail_onblur(oThis, iSeqRow) {
  do_ajax_form_empleados_validate_mail();
  scCssBlur(oThis);
}

function sc_form_empleados_mail_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empleados_mail_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empleados_cargo_onblur(oThis, iSeqRow) {
  do_ajax_form_empleados_validate_cargo();
  scCssBlur(oThis);
}

function sc_form_empleados_cargo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_form_empleados_event_cargo_onchange();
}

function sc_form_empleados_cargo_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empleados_salario_onblur(oThis, iSeqRow) {
  do_ajax_form_empleados_validate_salario();
  scCssBlur(oThis);
}

function sc_form_empleados_salario_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empleados_salario_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empleados_fecha_ing_onblur(oThis, iSeqRow) {
  do_ajax_form_empleados_validate_fecha_ing();
  scCssBlur(oThis);
}

function sc_form_empleados_fecha_ing_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empleados_fecha_ing_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empleados_fechafin_onblur(oThis, iSeqRow) {
  do_ajax_form_empleados_validate_fechafin();
  scCssBlur(oThis);
}

function sc_form_empleados_fechafin_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empleados_fechafin_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empleados_lugarnac_onblur(oThis, iSeqRow) {
  do_ajax_form_empleados_validate_lugarnac();
  scCssBlur(oThis);
}

function sc_form_empleados_lugarnac_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empleados_lugarnac_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_form_empleados_tipocont_onblur(oThis, iSeqRow) {
  do_ajax_form_empleados_validate_tipocont();
  scCssBlur(oThis);
}

function sc_form_empleados_tipocont_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_form_empleados_event_tipocont_onchange();
}

function sc_form_empleados_tipocont_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empleados_ccost_onblur(oThis, iSeqRow) {
  do_ajax_form_empleados_validate_ccost();
  scCssBlur(oThis);
}

function sc_form_empleados_ccost_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empleados_ccost_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empleados_eps_onblur(oThis, iSeqRow) {
  do_ajax_form_empleados_validate_eps();
  scCssBlur(oThis);
}

function sc_form_empleados_eps_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empleados_eps_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empleados_fechaeps_onblur(oThis, iSeqRow) {
  do_ajax_form_empleados_validate_fechaeps();
  scCssBlur(oThis);
}

function sc_form_empleados_fechaeps_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empleados_fechaeps_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empleados_arl_onblur(oThis, iSeqRow) {
  do_ajax_form_empleados_validate_arl();
  scCssBlur(oThis);
}

function sc_form_empleados_arl_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empleados_arl_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empleados_fechaarl_onblur(oThis, iSeqRow) {
  do_ajax_form_empleados_validate_fechaarl();
  scCssBlur(oThis);
}

function sc_form_empleados_fechaarl_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empleados_fechaarl_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empleados_fpen_onblur(oThis, iSeqRow) {
  do_ajax_form_empleados_validate_fpen();
  scCssBlur(oThis);
}

function sc_form_empleados_fpen_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empleados_fpen_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empleados_fechapen_onblur(oThis, iSeqRow) {
  do_ajax_form_empleados_validate_fechapen();
  scCssBlur(oThis);
}

function sc_form_empleados_fechapen_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empleados_fechapen_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empleados_caja_onblur(oThis, iSeqRow) {
  do_ajax_form_empleados_validate_caja();
  scCssBlur(oThis);
}

function sc_form_empleados_caja_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empleados_caja_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empleados_fechacaja_onblur(oThis, iSeqRow) {
  do_ajax_form_empleados_validate_fechacaja();
  scCssBlur(oThis);
}

function sc_form_empleados_fechacaja_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empleados_fechacaja_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empleados_riesgo_onblur(oThis, iSeqRow) {
  do_ajax_form_empleados_validate_riesgo();
  scCssBlur(oThis);
}

function sc_form_empleados_riesgo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empleados_riesgo_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empleados_activo_onblur(oThis, iSeqRow) {
  do_ajax_form_empleados_validate_activo();
  scCssBlur(oThis);
}

function sc_form_empleados_activo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empleados_activo_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empleados_formapago_onblur(oThis, iSeqRow) {
  do_ajax_form_empleados_validate_formapago();
  scCssBlur(oThis);
}

function sc_form_empleados_formapago_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empleados_formapago_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empleados_estrato_onblur(oThis, iSeqRow) {
  do_ajax_form_empleados_validate_estrato();
  scCssBlur(oThis);
}

function sc_form_empleados_estrato_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empleados_estrato_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empleados_escolaridad_onblur(oThis, iSeqRow) {
  do_ajax_form_empleados_validate_escolaridad();
  scCssBlur(oThis);
}

function sc_form_empleados_escolaridad_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empleados_escolaridad_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empleados_tipo_sangre_onblur(oThis, iSeqRow) {
  do_ajax_form_empleados_validate_tipo_sangre();
  scCssBlur(oThis);
}

function sc_form_empleados_tipo_sangre_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empleados_tipo_sangre_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empleados_fecharetiro_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empleados_motivoret_onblur(oThis, iSeqRow) {
  do_ajax_form_empleados_validate_motivoret();
  scCssBlur(oThis);
}

function sc_form_empleados_motivoret_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empleados_motivoret_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empleados_foto_onblur(oThis, iSeqRow) {
  scCssBlur(oThis);
}

function sc_form_empleados_foto_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empleados_foto_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_form_empleados_banco_onblur(oThis, iSeqRow) {
  do_ajax_form_empleados_validate_banco();
  scCssBlur(oThis);
}

function sc_form_empleados_banco_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empleados_banco_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empleados_ncuenta_onblur(oThis, iSeqRow) {
  do_ajax_form_empleados_validate_ncuenta();
  scCssBlur(oThis);
}

function sc_form_empleados_ncuenta_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empleados_ncuenta_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empleados_tipocuenta_onblur(oThis, iSeqRow) {
  do_ajax_form_empleados_validate_tipocuenta();
  scCssBlur(oThis);
}

function sc_form_empleados_tipocuenta_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empleados_tipocuenta_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empleados_nrocarnet_onblur(oThis, iSeqRow) {
  do_ajax_form_empleados_validate_nrocarnet();
  scCssBlur(oThis);
}

function sc_form_empleados_nrocarnet_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empleados_nrocarnet_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empleados_fexpcarnet_onblur(oThis, iSeqRow) {
  do_ajax_form_empleados_validate_fexpcarnet();
  scCssBlur(oThis);
}

function sc_form_empleados_fexpcarnet_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empleados_fexpcarnet_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empleados_fvencecarnet_onblur(oThis, iSeqRow) {
  do_ajax_form_empleados_validate_fvencecarnet();
  scCssBlur(oThis);
}

function sc_form_empleados_fvencecarnet_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empleados_fvencecarnet_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empleados_profesion_onblur(oThis, iSeqRow) {
  do_ajax_form_empleados_validate_profesion();
  scCssBlur(oThis);
}

function sc_form_empleados_profesion_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empleados_profesion_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empleados_observacion_onblur(oThis, iSeqRow) {
  do_ajax_form_empleados_validate_observacion();
  scCssBlur(oThis);
}

function sc_form_empleados_observacion_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empleados_observacion_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empleados_empresa_onblur(oThis, iSeqRow) {
  do_ajax_form_empleados_validate_empresa();
  scCssBlur(oThis);
}

function sc_form_empleados_empresa_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empleados_empresa_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empleados_fondocesan_onblur(oThis, iSeqRow) {
  do_ajax_form_empleados_validate_fondocesan();
  scCssBlur(oThis);
}

function sc_form_empleados_fondocesan_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empleados_fondocesan_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empleados_fechafondocesa_onblur(oThis, iSeqRow) {
  do_ajax_form_empleados_validate_fechafondocesa();
  scCssBlur(oThis);
}

function sc_form_empleados_fechafondocesa_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empleados_fechafondocesa_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empleados_identificatipo_onblur(oThis, iSeqRow) {
  do_ajax_form_empleados_validate_identificatipo();
  scCssBlur(oThis);
}

function sc_form_empleados_identificatipo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empleados_identificatipo_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empleados_rh_onblur(oThis, iSeqRow) {
  do_ajax_form_empleados_validate_rh();
  scCssBlur(oThis);
}

function sc_form_empleados_rh_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empleados_rh_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empleados_casa_propia_onblur(oThis, iSeqRow) {
  do_ajax_form_empleados_validate_casa_propia();
  scCssBlur(oThis);
}

function sc_form_empleados_casa_propia_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empleados_casa_propia_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empleados_pratica_deporte_onblur(oThis, iSeqRow) {
  do_ajax_form_empleados_validate_pratica_deporte();
  scCssBlur(oThis);
}

function sc_form_empleados_pratica_deporte_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empleados_pratica_deporte_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empleados_cual_deporte_onblur(oThis, iSeqRow) {
  do_ajax_form_empleados_validate_cual_deporte();
  scCssBlur(oThis);
}

function sc_form_empleados_cual_deporte_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empleados_cual_deporte_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empleados_alergico_onblur(oThis, iSeqRow) {
  do_ajax_form_empleados_validate_alergico();
  scCssBlur(oThis);
}

function sc_form_empleados_alergico_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empleados_alergico_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empleados_nombre_alergia_onblur(oThis, iSeqRow) {
  do_ajax_form_empleados_validate_nombre_alergia();
  scCssBlur(oThis);
}

function sc_form_empleados_nombre_alergia_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empleados_nombre_alergia_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empleados_personas_acargo_onblur(oThis, iSeqRow) {
  do_ajax_form_empleados_validate_personas_acargo();
  scCssBlur(oThis);
}

function sc_form_empleados_personas_acargo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empleados_personas_acargo_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empleados_num_hijos_onblur(oThis, iSeqRow) {
  do_ajax_form_empleados_validate_num_hijos();
  scCssBlur(oThis);
}

function sc_form_empleados_num_hijos_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empleados_num_hijos_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empleados_firma_digital_onblur(oThis, iSeqRow) {
  scCssBlur(oThis);
}

function sc_form_empleados_firma_digital_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empleados_firma_digital_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_form_empleados_tipo_parametro_onblur(oThis, iSeqRow) {
  do_ajax_form_empleados_validate_tipo_parametro();
  scCssBlur(oThis);
}

function sc_form_empleados_tipo_parametro_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empleados_tipo_parametro_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empleados_immediate_boss_onblur(oThis, iSeqRow) {
  do_ajax_form_empleados_validate_immediate_boss();
  scCssBlur(oThis);
}

function sc_form_empleados_immediate_boss_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empleados_immediate_boss_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_form_empleados_termino_contrato_onblur(oThis, iSeqRow) {
  do_ajax_form_empleados_validate_termino_contrato();
  scCssBlur(oThis);
}

function sc_form_empleados_termino_contrato_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empleados_termino_contrato_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empleados_pago_auxilio_onblur(oThis, iSeqRow) {
  do_ajax_form_empleados_validate_pago_auxilio();
  scCssBlur(oThis);
}

function sc_form_empleados_pago_auxilio_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empleados_pago_auxilio_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empleados_quincena_auxilio_onblur(oThis, iSeqRow) {
  do_ajax_form_empleados_validate_quincena_auxilio();
  scCssBlur(oThis);
}

function sc_form_empleados_quincena_auxilio_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empleados_quincena_auxilio_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empleados_metodo_pago_onblur(oThis, iSeqRow) {
  do_ajax_form_empleados_validate_metodo_pago();
  scCssBlur(oThis);
}

function sc_form_empleados_metodo_pago_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empleados_metodo_pago_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empleados_pais_onblur(oThis, iSeqRow) {
  do_ajax_form_empleados_validate_pais();
  scCssBlur(oThis);
}

function sc_form_empleados_pais_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empleados_pais_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_form_empleados_departamento_onblur(oThis, iSeqRow) {
  do_ajax_form_empleados_validate_departamento();
  scCssBlur(oThis);
}

function sc_form_empleados_departamento_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_form_empleados_refresh_departamento();
}

function sc_form_empleados_departamento_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empleados_municipio_onblur(oThis, iSeqRow) {
  do_ajax_form_empleados_validate_municipio();
  scCssBlur(oThis);
}

function sc_form_empleados_municipio_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empleados_municipio_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empleados_digito_verificacion_onblur(oThis, iSeqRow) {
  do_ajax_form_empleados_validate_digito_verificacion();
  scCssBlur(oThis);
}

function sc_form_empleados_digito_verificacion_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empleados_digito_verificacion_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empleados_tipo_salario_onblur(oThis, iSeqRow) {
  do_ajax_form_empleados_validate_tipo_salario();
  scCssBlur(oThis);
}

function sc_form_empleados_tipo_salario_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empleados_tipo_salario_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empleados_prima_minimo_onblur(oThis, iSeqRow) {
  do_ajax_form_empleados_validate_prima_minimo();
  scCssBlur(oThis);
}

function sc_form_empleados_prima_minimo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empleados_prima_minimo_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empleados_tipo_tra_minsalud_onblur(oThis, iSeqRow) {
  do_ajax_form_empleados_validate_tipo_tra_minsalud();
  scCssBlur(oThis);
}

function sc_form_empleados_tipo_tra_minsalud_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empleados_tipo_tra_minsalud_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empleados_act_decreto_2090_onblur(oThis, iSeqRow) {
  do_ajax_form_empleados_validate_act_decreto_2090();
  scCssBlur(oThis);
}

function sc_form_empleados_act_decreto_2090_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empleados_act_decreto_2090_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empleados_subtipo_minsalud_onblur(oThis, iSeqRow) {
  do_ajax_form_empleados_validate_subtipo_minsalud();
  scCssBlur(oThis);
}

function sc_form_empleados_subtipo_minsalud_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empleados_subtipo_minsalud_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empleados_codvendedor_onblur(oThis, iSeqRow) {
  do_ajax_form_empleados_validate_codvendedor();
  scCssBlur(oThis);
}

function sc_form_empleados_codvendedor_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empleados_codvendedor_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empleados_nom_contacto_onblur(oThis, iSeqRow) {
  do_ajax_form_empleados_validate_nom_contacto();
  scCssBlur(oThis);
}

function sc_form_empleados_nom_contacto_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empleados_nom_contacto_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empleados_tel_contacto_onblur(oThis, iSeqRow) {
  do_ajax_form_empleados_validate_tel_contacto();
  scCssBlur(oThis);
}

function sc_form_empleados_tel_contacto_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empleados_tel_contacto_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empleados_operador_pila_onblur(oThis, iSeqRow) {
  do_ajax_form_empleados_validate_operador_pila();
  scCssBlur(oThis);
}

function sc_form_empleados_operador_pila_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empleados_operador_pila_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_form_empleados_operador_pila_cesan_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empleados_departamento_expedicion_identificacion_onblur(oThis, iSeqRow) {
  do_ajax_form_empleados_validate_departamento_expedicion_identificacion();
  scCssBlur(oThis);
}

function sc_form_empleados_departamento_expedicion_identificacion_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_form_empleados_refresh_departamento_expedicion_identificacion();
}

function sc_form_empleados_departamento_expedicion_identificacion_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empleados_ciudad_expedicion_identificacion_onblur(oThis, iSeqRow) {
  do_ajax_form_empleados_validate_ciudad_expedicion_identificacion();
  scCssBlur(oThis);
}

function sc_form_empleados_ciudad_expedicion_identificacion_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empleados_ciudad_expedicion_identificacion_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empleados_aprobar_sol_empleado_onblur(oThis, iSeqRow) {
  do_ajax_form_empleados_validate_aprobar_sol_empleado();
  scCssBlur(oThis);
}

function sc_form_empleados_aprobar_sol_empleado_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empleados_aprobar_sol_empleado_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empleados_cap_onblur(oThis, iSeqRow) {
  do_ajax_form_empleados_validate_cap();
  scCssBlur(oThis);
}

function sc_form_empleados_cap_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empleados_cap_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empleados_contract_onblur(oThis, iSeqRow) {
  do_ajax_form_empleados_validate_contract();
  scCssBlur(oThis);
}

function sc_form_empleados_contract_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empleados_contract_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empleados_invisible_en_identificacion_onblur(oThis, iSeqRow) {
  do_ajax_form_empleados_validate_invisible_en_identificacion();
  scCssBlur(oThis);
}

function sc_form_empleados_invisible_en_identificacion_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empleados_invisible_en_identificacion_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empleados_nov_fija_onblur(oThis, iSeqRow) {
  do_ajax_form_empleados_validate_nov_fija();
  scCssBlur(oThis);
}

function sc_form_empleados_nov_fija_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empleados_nov_fija_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empleados_presentacion_onblur(oThis, iSeqRow) {
  do_ajax_form_empleados_validate_presentacion();
  scCssBlur(oThis);
}

function sc_form_empleados_presentacion_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empleados_presentacion_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empleados_resultado_exam_onblur(oThis, iSeqRow) {
  do_ajax_form_empleados_validate_resultado_exam();
  scCssBlur(oThis);
}

function sc_form_empleados_resultado_exam_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empleados_resultado_exam_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_empleados_vacas_onblur(oThis, iSeqRow) {
  do_ajax_form_empleados_validate_vacas();
  scCssBlur(oThis);
}

function sc_form_empleados_vacas_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_empleados_vacas_onfocus(oThis, iSeqRow) {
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
	if ("2" == page) {
		displayChange_page_2(status);
	}
	if ("3" == page) {
		displayChange_page_3(status);
	}
	if ("4" == page) {
		displayChange_page_4(status);
	}
	if ("5" == page) {
		displayChange_page_5(status);
	}
	if ("6" == page) {
		displayChange_page_6(status);
	}
	if ("7" == page) {
		displayChange_page_7(status);
	}
}

function displayChange_page_0(status) {
	displayChange_block("0", status);
	displayChange_block("1", status);
	displayChange_block("2", status);
	displayChange_block("3", status);
	displayChange_block("4", status);
	displayChange_block("5", status);
}

function displayChange_page_1(status) {
	displayChange_block("6", status);
	displayChange_block("7", status);
	displayChange_block("8", status);
}

function displayChange_page_2(status) {
	displayChange_block("9", status);
	displayChange_block("10", status);
}

function displayChange_page_3(status) {
	displayChange_block("11", status);
}

function displayChange_page_4(status) {
	displayChange_block("12", status);
}

function displayChange_page_5(status) {
	displayChange_block("13", status);
}

function displayChange_page_6(status) {
	displayChange_block("14", status);
}

function displayChange_page_7(status) {
	displayChange_block("15", status);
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
	if ("9" == block) {
		displayChange_block_9(status);
	}
	if ("10" == block) {
		displayChange_block_10(status);
	}
	if ("11" == block) {
		displayChange_block_11(status);
	}
	if ("12" == block) {
		displayChange_block_12(status);
	}
	if ("13" == block) {
		displayChange_block_13(status);
	}
	if ("14" == block) {
		displayChange_block_14(status);
	}
	if ("15" == block) {
		displayChange_block_15(status);
	}
}

function displayChange_block_0(status) {
	displayChange_field("foto", "", status);
	displayChange_field("presentacion", "", status);
	displayChange_field("activo", "", status);
}

function displayChange_block_1(status) {
	displayChange_field("identificatipo", "", status);
	displayChange_field("id_empleado", "", status);
	displayChange_field("digito_verificacion", "", status);
	displayChange_field("invisible_en_identificacion", "", status);
	displayChange_field("departamento_expedicion_identificacion", "", status);
	displayChange_field("ciudad_expedicion_identificacion", "", status);
}

function displayChange_block_2(status) {
	displayChange_field("primer_nombre", "", status);
	displayChange_field("segundo_nombre", "", status);
	displayChange_field("primer_apellido", "", status);
	displayChange_field("segundo_apellido", "", status);
	displayChange_field("sexo", "", status);
	displayChange_field("estadociv", "", status);
}

function displayChange_block_3(status) {
	displayChange_field("pais", "", status);
	displayChange_field("departamento", "", status);
	displayChange_field("municipio", "", status);
	displayChange_field("direccion", "", status);
}

function displayChange_block_4(status) {
	displayChange_field("mail", "", status);
	displayChange_field("telefono", "", status);
	displayChange_field("celular", "", status);
	displayChange_field("nom_contacto", "", status);
	displayChange_field("tel_contacto", "", status);
}

function displayChange_block_5(status) {
	displayChange_field("fnacimiento", "", status);
	displayChange_field("lugarnac", "", status);
	displayChange_field("estrato", "", status);
	displayChange_field("tipo_sangre", "", status);
	displayChange_field("rh", "", status);
	displayChange_field("escolaridad", "", status);
	displayChange_field("casa_propia", "", status);
	displayChange_field("profesion", "", status);
}

function displayChange_block_6(status) {
	displayChange_field("fecha_ing", "", status);
	displayChange_field("fechafin", "", status);
	displayChange_field("tipocont", "", status);
	displayChange_field("tipo_tra_minsalud", "", status);
	displayChange_field("subtipo_minsalud", "", status);
	displayChange_field("termino_contrato", "", status);
	displayChange_field("empresa", "", status);
	displayChange_field("ccost", "", status);
	displayChange_field("cargo", "", status);
	displayChange_field("salario", "", status);
	displayChange_field("tipo_salario", "", status);
	displayChange_field("formapago", "", status);
	displayChange_field("pago_auxilio", "", status);
	displayChange_field("quincena_auxilio", "", status);
	displayChange_field("tipo_parametro", "", status);
	displayChange_field("immediate_boss", "", status);
	displayChange_field("aprobar_sol_empleado", "", status);
	displayChange_field("prima_minimo", "", status);
	displayChange_field("metodo_pago", "", status);
	displayChange_field("operador_pila", "", status);
}

function displayChange_block_7(status) {
	displayChange_field("banco", "", status);
	displayChange_field("tipocuenta", "", status);
	displayChange_field("ncuenta", "", status);
}

function displayChange_block_8(status) {
	displayChange_field("eps", "", status);
	displayChange_field("fechaeps", "", status);
	displayChange_field("arl", "", status);
	displayChange_field("fechaarl", "", status);
	displayChange_field("fpen", "", status);
	displayChange_field("fechapen", "", status);
	displayChange_field("fondocesan", "", status);
	displayChange_field("fechafondocesa", "", status);
	displayChange_field("caja", "", status);
	displayChange_field("fechacaja", "", status);
	displayChange_field("act_decreto_2090", "", status);
	displayChange_field("riesgo", "", status);
}

function displayChange_block_9(status) {
	displayChange_field("pratica_deporte", "", status);
	displayChange_field("cual_deporte", "", status);
	displayChange_field("alergico", "", status);
	displayChange_field("nombre_alergia", "", status);
	displayChange_field("personas_acargo", "", status);
	displayChange_field("num_hijos", "", status);
	displayChange_field("fexpcarnet", "", status);
	displayChange_field("nrocarnet", "", status);
	displayChange_field("fvencecarnet", "", status);
	displayChange_field("motivoret", "", status);
	displayChange_field("codvendedor", "", status);
	displayChange_field("observacion", "", status);
}

function displayChange_block_10(status) {
	displayChange_field("firma_digital", "", status);
}

function displayChange_block_11(status) {
	displayChange_field("cap", "", status);
}

function displayChange_block_12(status) {
	displayChange_field("contract", "", status);
}

function displayChange_block_13(status) {
	displayChange_field("vacas", "", status);
}

function displayChange_block_14(status) {
	displayChange_field("nov_fija", "", status);
}

function displayChange_block_15(status) {
	displayChange_field("resultado_exam", "", status);
}

function displayChange_row(row, status) {
	displayChange_field_foto(row, status);
	displayChange_field_presentacion(row, status);
	displayChange_field_activo(row, status);
	displayChange_field_identificatipo(row, status);
	displayChange_field_id_empleado(row, status);
	displayChange_field_digito_verificacion(row, status);
	displayChange_field_invisible_en_identificacion(row, status);
	displayChange_field_departamento_expedicion_identificacion(row, status);
	displayChange_field_ciudad_expedicion_identificacion(row, status);
	displayChange_field_primer_nombre(row, status);
	displayChange_field_segundo_nombre(row, status);
	displayChange_field_primer_apellido(row, status);
	displayChange_field_segundo_apellido(row, status);
	displayChange_field_sexo(row, status);
	displayChange_field_estadociv(row, status);
	displayChange_field_pais(row, status);
	displayChange_field_departamento(row, status);
	displayChange_field_municipio(row, status);
	displayChange_field_direccion(row, status);
	displayChange_field_mail(row, status);
	displayChange_field_telefono(row, status);
	displayChange_field_celular(row, status);
	displayChange_field_nom_contacto(row, status);
	displayChange_field_tel_contacto(row, status);
	displayChange_field_fnacimiento(row, status);
	displayChange_field_lugarnac(row, status);
	displayChange_field_estrato(row, status);
	displayChange_field_tipo_sangre(row, status);
	displayChange_field_rh(row, status);
	displayChange_field_escolaridad(row, status);
	displayChange_field_casa_propia(row, status);
	displayChange_field_profesion(row, status);
	displayChange_field_fecha_ing(row, status);
	displayChange_field_fechafin(row, status);
	displayChange_field_tipocont(row, status);
	displayChange_field_tipo_tra_minsalud(row, status);
	displayChange_field_subtipo_minsalud(row, status);
	displayChange_field_termino_contrato(row, status);
	displayChange_field_empresa(row, status);
	displayChange_field_ccost(row, status);
	displayChange_field_cargo(row, status);
	displayChange_field_salario(row, status);
	displayChange_field_tipo_salario(row, status);
	displayChange_field_formapago(row, status);
	displayChange_field_pago_auxilio(row, status);
	displayChange_field_quincena_auxilio(row, status);
	displayChange_field_tipo_parametro(row, status);
	displayChange_field_immediate_boss(row, status);
	displayChange_field_aprobar_sol_empleado(row, status);
	displayChange_field_prima_minimo(row, status);
	displayChange_field_metodo_pago(row, status);
	displayChange_field_operador_pila(row, status);
	displayChange_field_banco(row, status);
	displayChange_field_tipocuenta(row, status);
	displayChange_field_ncuenta(row, status);
	displayChange_field_eps(row, status);
	displayChange_field_fechaeps(row, status);
	displayChange_field_arl(row, status);
	displayChange_field_fechaarl(row, status);
	displayChange_field_fpen(row, status);
	displayChange_field_fechapen(row, status);
	displayChange_field_fondocesan(row, status);
	displayChange_field_fechafondocesa(row, status);
	displayChange_field_caja(row, status);
	displayChange_field_fechacaja(row, status);
	displayChange_field_act_decreto_2090(row, status);
	displayChange_field_riesgo(row, status);
	displayChange_field_pratica_deporte(row, status);
	displayChange_field_cual_deporte(row, status);
	displayChange_field_alergico(row, status);
	displayChange_field_nombre_alergia(row, status);
	displayChange_field_personas_acargo(row, status);
	displayChange_field_num_hijos(row, status);
	displayChange_field_fexpcarnet(row, status);
	displayChange_field_nrocarnet(row, status);
	displayChange_field_fvencecarnet(row, status);
	displayChange_field_motivoret(row, status);
	displayChange_field_codvendedor(row, status);
	displayChange_field_observacion(row, status);
	displayChange_field_firma_digital(row, status);
	displayChange_field_cap(row, status);
	displayChange_field_contract(row, status);
	displayChange_field_vacas(row, status);
	displayChange_field_nov_fija(row, status);
	displayChange_field_resultado_exam(row, status);
}

function displayChange_field(field, row, status) {
	if ("foto" == field) {
		displayChange_field_foto(row, status);
	}
	if ("presentacion" == field) {
		displayChange_field_presentacion(row, status);
	}
	if ("activo" == field) {
		displayChange_field_activo(row, status);
	}
	if ("identificatipo" == field) {
		displayChange_field_identificatipo(row, status);
	}
	if ("id_empleado" == field) {
		displayChange_field_id_empleado(row, status);
	}
	if ("digito_verificacion" == field) {
		displayChange_field_digito_verificacion(row, status);
	}
	if ("invisible_en_identificacion" == field) {
		displayChange_field_invisible_en_identificacion(row, status);
	}
	if ("departamento_expedicion_identificacion" == field) {
		displayChange_field_departamento_expedicion_identificacion(row, status);
	}
	if ("ciudad_expedicion_identificacion" == field) {
		displayChange_field_ciudad_expedicion_identificacion(row, status);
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
	if ("sexo" == field) {
		displayChange_field_sexo(row, status);
	}
	if ("estadociv" == field) {
		displayChange_field_estadociv(row, status);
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
	if ("direccion" == field) {
		displayChange_field_direccion(row, status);
	}
	if ("mail" == field) {
		displayChange_field_mail(row, status);
	}
	if ("telefono" == field) {
		displayChange_field_telefono(row, status);
	}
	if ("celular" == field) {
		displayChange_field_celular(row, status);
	}
	if ("nom_contacto" == field) {
		displayChange_field_nom_contacto(row, status);
	}
	if ("tel_contacto" == field) {
		displayChange_field_tel_contacto(row, status);
	}
	if ("fnacimiento" == field) {
		displayChange_field_fnacimiento(row, status);
	}
	if ("lugarnac" == field) {
		displayChange_field_lugarnac(row, status);
	}
	if ("estrato" == field) {
		displayChange_field_estrato(row, status);
	}
	if ("tipo_sangre" == field) {
		displayChange_field_tipo_sangre(row, status);
	}
	if ("rh" == field) {
		displayChange_field_rh(row, status);
	}
	if ("escolaridad" == field) {
		displayChange_field_escolaridad(row, status);
	}
	if ("casa_propia" == field) {
		displayChange_field_casa_propia(row, status);
	}
	if ("profesion" == field) {
		displayChange_field_profesion(row, status);
	}
	if ("fecha_ing" == field) {
		displayChange_field_fecha_ing(row, status);
	}
	if ("fechafin" == field) {
		displayChange_field_fechafin(row, status);
	}
	if ("tipocont" == field) {
		displayChange_field_tipocont(row, status);
	}
	if ("tipo_tra_minsalud" == field) {
		displayChange_field_tipo_tra_minsalud(row, status);
	}
	if ("subtipo_minsalud" == field) {
		displayChange_field_subtipo_minsalud(row, status);
	}
	if ("termino_contrato" == field) {
		displayChange_field_termino_contrato(row, status);
	}
	if ("empresa" == field) {
		displayChange_field_empresa(row, status);
	}
	if ("ccost" == field) {
		displayChange_field_ccost(row, status);
	}
	if ("cargo" == field) {
		displayChange_field_cargo(row, status);
	}
	if ("salario" == field) {
		displayChange_field_salario(row, status);
	}
	if ("tipo_salario" == field) {
		displayChange_field_tipo_salario(row, status);
	}
	if ("formapago" == field) {
		displayChange_field_formapago(row, status);
	}
	if ("pago_auxilio" == field) {
		displayChange_field_pago_auxilio(row, status);
	}
	if ("quincena_auxilio" == field) {
		displayChange_field_quincena_auxilio(row, status);
	}
	if ("tipo_parametro" == field) {
		displayChange_field_tipo_parametro(row, status);
	}
	if ("immediate_boss" == field) {
		displayChange_field_immediate_boss(row, status);
	}
	if ("aprobar_sol_empleado" == field) {
		displayChange_field_aprobar_sol_empleado(row, status);
	}
	if ("prima_minimo" == field) {
		displayChange_field_prima_minimo(row, status);
	}
	if ("metodo_pago" == field) {
		displayChange_field_metodo_pago(row, status);
	}
	if ("operador_pila" == field) {
		displayChange_field_operador_pila(row, status);
	}
	if ("banco" == field) {
		displayChange_field_banco(row, status);
	}
	if ("tipocuenta" == field) {
		displayChange_field_tipocuenta(row, status);
	}
	if ("ncuenta" == field) {
		displayChange_field_ncuenta(row, status);
	}
	if ("eps" == field) {
		displayChange_field_eps(row, status);
	}
	if ("fechaeps" == field) {
		displayChange_field_fechaeps(row, status);
	}
	if ("arl" == field) {
		displayChange_field_arl(row, status);
	}
	if ("fechaarl" == field) {
		displayChange_field_fechaarl(row, status);
	}
	if ("fpen" == field) {
		displayChange_field_fpen(row, status);
	}
	if ("fechapen" == field) {
		displayChange_field_fechapen(row, status);
	}
	if ("fondocesan" == field) {
		displayChange_field_fondocesan(row, status);
	}
	if ("fechafondocesa" == field) {
		displayChange_field_fechafondocesa(row, status);
	}
	if ("caja" == field) {
		displayChange_field_caja(row, status);
	}
	if ("fechacaja" == field) {
		displayChange_field_fechacaja(row, status);
	}
	if ("act_decreto_2090" == field) {
		displayChange_field_act_decreto_2090(row, status);
	}
	if ("riesgo" == field) {
		displayChange_field_riesgo(row, status);
	}
	if ("pratica_deporte" == field) {
		displayChange_field_pratica_deporte(row, status);
	}
	if ("cual_deporte" == field) {
		displayChange_field_cual_deporte(row, status);
	}
	if ("alergico" == field) {
		displayChange_field_alergico(row, status);
	}
	if ("nombre_alergia" == field) {
		displayChange_field_nombre_alergia(row, status);
	}
	if ("personas_acargo" == field) {
		displayChange_field_personas_acargo(row, status);
	}
	if ("num_hijos" == field) {
		displayChange_field_num_hijos(row, status);
	}
	if ("fexpcarnet" == field) {
		displayChange_field_fexpcarnet(row, status);
	}
	if ("nrocarnet" == field) {
		displayChange_field_nrocarnet(row, status);
	}
	if ("fvencecarnet" == field) {
		displayChange_field_fvencecarnet(row, status);
	}
	if ("motivoret" == field) {
		displayChange_field_motivoret(row, status);
	}
	if ("codvendedor" == field) {
		displayChange_field_codvendedor(row, status);
	}
	if ("observacion" == field) {
		displayChange_field_observacion(row, status);
	}
	if ("firma_digital" == field) {
		displayChange_field_firma_digital(row, status);
	}
	if ("cap" == field) {
		displayChange_field_cap(row, status);
	}
	if ("contract" == field) {
		displayChange_field_contract(row, status);
	}
	if ("vacas" == field) {
		displayChange_field_vacas(row, status);
	}
	if ("nov_fija" == field) {
		displayChange_field_nov_fija(row, status);
	}
	if ("resultado_exam" == field) {
		displayChange_field_resultado_exam(row, status);
	}
}

function displayChange_field_foto(row, status) {
}

function displayChange_field_presentacion(row, status) {
}

function displayChange_field_activo(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_activo__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_activo" + row).select2("destroy");
		}
		scJQSelect2Add(row, "activo");
	}
}

function displayChange_field_identificatipo(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_identificatipo__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_identificatipo" + row).select2("destroy");
		}
		scJQSelect2Add(row, "identificatipo");
	}
}

function displayChange_field_id_empleado(row, status) {
}

function displayChange_field_digito_verificacion(row, status) {
}

function displayChange_field_invisible_en_identificacion(row, status) {
}

function displayChange_field_departamento_expedicion_identificacion(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_departamento_expedicion_identificacion__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_departamento_expedicion_identificacion" + row).select2("destroy");
		}
		scJQSelect2Add(row, "departamento_expedicion_identificacion");
	}
}

function displayChange_field_ciudad_expedicion_identificacion(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_ciudad_expedicion_identificacion__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_ciudad_expedicion_identificacion" + row).select2("destroy");
		}
		scJQSelect2Add(row, "ciudad_expedicion_identificacion");
	}
}

function displayChange_field_primer_nombre(row, status) {
}

function displayChange_field_segundo_nombre(row, status) {
}

function displayChange_field_primer_apellido(row, status) {
}

function displayChange_field_segundo_apellido(row, status) {
}

function displayChange_field_sexo(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_sexo__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_sexo" + row).select2("destroy");
		}
		scJQSelect2Add(row, "sexo");
	}
}

function displayChange_field_estadociv(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_estadociv__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_estadociv" + row).select2("destroy");
		}
		scJQSelect2Add(row, "estadociv");
	}
}

function displayChange_field_pais(row, status) {
}

function displayChange_field_departamento(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_departamento__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_departamento" + row).select2("destroy");
		}
		scJQSelect2Add(row, "departamento");
	}
}

function displayChange_field_municipio(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_municipio__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_municipio" + row).select2("destroy");
		}
		scJQSelect2Add(row, "municipio");
	}
}

function displayChange_field_direccion(row, status) {
}

function displayChange_field_mail(row, status) {
}

function displayChange_field_telefono(row, status) {
}

function displayChange_field_celular(row, status) {
}

function displayChange_field_nom_contacto(row, status) {
}

function displayChange_field_tel_contacto(row, status) {
}

function displayChange_field_fnacimiento(row, status) {
}

function displayChange_field_lugarnac(row, status) {
}

function displayChange_field_estrato(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_estrato__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_estrato" + row).select2("destroy");
		}
		scJQSelect2Add(row, "estrato");
	}
}

function displayChange_field_tipo_sangre(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_tipo_sangre__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_tipo_sangre" + row).select2("destroy");
		}
		scJQSelect2Add(row, "tipo_sangre");
	}
}

function displayChange_field_rh(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_rh__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_rh" + row).select2("destroy");
		}
		scJQSelect2Add(row, "rh");
	}
}

function displayChange_field_escolaridad(row, status) {
}

function displayChange_field_casa_propia(row, status) {
}

function displayChange_field_profesion(row, status) {
}

function displayChange_field_fecha_ing(row, status) {
}

function displayChange_field_fechafin(row, status) {
}

function displayChange_field_tipocont(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_tipocont__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_tipocont" + row).select2("destroy");
		}
		scJQSelect2Add(row, "tipocont");
	}
}

function displayChange_field_tipo_tra_minsalud(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_tipo_tra_minsalud__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_tipo_tra_minsalud" + row).select2("destroy");
		}
		scJQSelect2Add(row, "tipo_tra_minsalud");
	}
}

function displayChange_field_subtipo_minsalud(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_subtipo_minsalud__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_subtipo_minsalud" + row).select2("destroy");
		}
		scJQSelect2Add(row, "subtipo_minsalud");
	}
}

function displayChange_field_termino_contrato(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_termino_contrato__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_termino_contrato" + row).select2("destroy");
		}
		scJQSelect2Add(row, "termino_contrato");
	}
}

function displayChange_field_empresa(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_empresa__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_empresa" + row).select2("destroy");
		}
		scJQSelect2Add(row, "empresa");
	}
}

function displayChange_field_ccost(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_ccost__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_ccost" + row).select2("destroy");
		}
		scJQSelect2Add(row, "ccost");
	}
}

function displayChange_field_cargo(row, status) {
}

function displayChange_field_salario(row, status) {
}

function displayChange_field_tipo_salario(row, status) {
}

function displayChange_field_formapago(row, status) {
}

function displayChange_field_pago_auxilio(row, status) {
}

function displayChange_field_quincena_auxilio(row, status) {
}

function displayChange_field_tipo_parametro(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_tipo_parametro__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_tipo_parametro" + row).select2("destroy");
		}
		scJQSelect2Add(row, "tipo_parametro");
	}
}

function displayChange_field_immediate_boss(row, status) {
}

function displayChange_field_aprobar_sol_empleado(row, status) {
}

function displayChange_field_prima_minimo(row, status) {
}

function displayChange_field_metodo_pago(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_metodo_pago__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_metodo_pago" + row).select2("destroy");
		}
		scJQSelect2Add(row, "metodo_pago");
	}
}

function displayChange_field_operador_pila(row, status) {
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

function displayChange_field_tipocuenta(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_tipocuenta__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_tipocuenta" + row).select2("destroy");
		}
		scJQSelect2Add(row, "tipocuenta");
	}
}

function displayChange_field_ncuenta(row, status) {
}

function displayChange_field_eps(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_eps__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_eps" + row).select2("destroy");
		}
		scJQSelect2Add(row, "eps");
	}
}

function displayChange_field_fechaeps(row, status) {
}

function displayChange_field_arl(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_arl__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_arl" + row).select2("destroy");
		}
		scJQSelect2Add(row, "arl");
	}
}

function displayChange_field_fechaarl(row, status) {
}

function displayChange_field_fpen(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_fpen__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_fpen" + row).select2("destroy");
		}
		scJQSelect2Add(row, "fpen");
	}
}

function displayChange_field_fechapen(row, status) {
}

function displayChange_field_fondocesan(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_fondocesan__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_fondocesan" + row).select2("destroy");
		}
		scJQSelect2Add(row, "fondocesan");
	}
}

function displayChange_field_fechafondocesa(row, status) {
}

function displayChange_field_caja(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_caja__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_caja" + row).select2("destroy");
		}
		scJQSelect2Add(row, "caja");
	}
}

function displayChange_field_fechacaja(row, status) {
}

function displayChange_field_act_decreto_2090(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_act_decreto_2090__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_act_decreto_2090" + row).select2("destroy");
		}
		scJQSelect2Add(row, "act_decreto_2090");
	}
}

function displayChange_field_riesgo(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_riesgo__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_riesgo" + row).select2("destroy");
		}
		scJQSelect2Add(row, "riesgo");
	}
}

function displayChange_field_pratica_deporte(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_pratica_deporte__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_pratica_deporte" + row).select2("destroy");
		}
		scJQSelect2Add(row, "pratica_deporte");
	}
}

function displayChange_field_cual_deporte(row, status) {
}

function displayChange_field_alergico(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_alergico__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_alergico" + row).select2("destroy");
		}
		scJQSelect2Add(row, "alergico");
	}
}

function displayChange_field_nombre_alergia(row, status) {
}

function displayChange_field_personas_acargo(row, status) {
}

function displayChange_field_num_hijos(row, status) {
}

function displayChange_field_fexpcarnet(row, status) {
}

function displayChange_field_nrocarnet(row, status) {
}

function displayChange_field_fvencecarnet(row, status) {
}

function displayChange_field_motivoret(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_motivoret__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_motivoret" + row).select2("destroy");
		}
		scJQSelect2Add(row, "motivoret");
	}
}

function displayChange_field_codvendedor(row, status) {
}

function displayChange_field_observacion(row, status) {
}

function displayChange_field_firma_digital(row, status) {
}

function displayChange_field_cap(row, status) {
	if ("on" == status && typeof $("#nmsc_iframe_liga_form_empleados_capacitacion")[0].contentWindow.scRecreateSelect2 === "function") {
		$("#nmsc_iframe_liga_form_empleados_capacitacion")[0].contentWindow.scRecreateSelect2();
	}
}

function displayChange_field_contract(row, status) {
	if ("on" == status && typeof $("#nmsc_iframe_liga_form_rh_historico_contrato")[0].contentWindow.scRecreateSelect2 === "function") {
		$("#nmsc_iframe_liga_form_rh_historico_contrato")[0].contentWindow.scRecreateSelect2();
	}
}

function displayChange_field_vacas(row, status) {
	if ("on" == status && typeof $("#nmsc_iframe_liga_form_rh_vacaciones_periodo")[0].contentWindow.scRecreateSelect2 === "function") {
		$("#nmsc_iframe_liga_form_rh_vacaciones_periodo")[0].contentWindow.scRecreateSelect2();
	}
}

function displayChange_field_nov_fija(row, status) {
	if ("on" == status && typeof $("#nmsc_iframe_liga_form_rh_novedades_periodicas")[0].contentWindow.scRecreateSelect2 === "function") {
		$("#nmsc_iframe_liga_form_rh_novedades_periodicas")[0].contentWindow.scRecreateSelect2();
	}
}

function displayChange_field_resultado_exam(row, status) {
	if ("on" == status && typeof $("#nmsc_iframe_liga_form_rh_resultados_examenes_detalles")[0].contentWindow.scRecreateSelect2 === "function") {
		$("#nmsc_iframe_liga_form_rh_resultados_examenes_detalles")[0].contentWindow.scRecreateSelect2();
	}
}

function scRecreateSelect2() {
	displayChange_field_activo("all", "on");
	displayChange_field_identificatipo("all", "on");
	displayChange_field_departamento_expedicion_identificacion("all", "on");
	displayChange_field_ciudad_expedicion_identificacion("all", "on");
	displayChange_field_sexo("all", "on");
	displayChange_field_estadociv("all", "on");
	displayChange_field_departamento("all", "on");
	displayChange_field_municipio("all", "on");
	displayChange_field_estrato("all", "on");
	displayChange_field_tipo_sangre("all", "on");
	displayChange_field_rh("all", "on");
	displayChange_field_tipocont("all", "on");
	displayChange_field_tipo_tra_minsalud("all", "on");
	displayChange_field_subtipo_minsalud("all", "on");
	displayChange_field_termino_contrato("all", "on");
	displayChange_field_empresa("all", "on");
	displayChange_field_ccost("all", "on");
	displayChange_field_tipo_parametro("all", "on");
	displayChange_field_metodo_pago("all", "on");
	displayChange_field_banco("all", "on");
	displayChange_field_tipocuenta("all", "on");
	displayChange_field_eps("all", "on");
	displayChange_field_arl("all", "on");
	displayChange_field_fpen("all", "on");
	displayChange_field_fondocesan("all", "on");
	displayChange_field_caja("all", "on");
	displayChange_field_act_decreto_2090("all", "on");
	displayChange_field_riesgo("all", "on");
	displayChange_field_pratica_deporte("all", "on");
	displayChange_field_alergico("all", "on");
	displayChange_field_motivoret("all", "on");
}
function scResetPagesDisplay() {
	$(".sc-form-page").show();
}

function scHidePage(pageNo) {
	$("#id_form_empleados_form" + pageNo).hide();
}

function scCheckNoPageSelected() {
	if (!$(".sc-form-page").filter(".scTabActive").filter(":visible").length) {
		var inactiveTabs = $(".sc-form-page").filter(".scTabInactive").filter(":visible");
		if (inactiveTabs.length) {
			var tabNo = $(inactiveTabs[0]).attr("id").substr(22);
		}
	}
}
var sc_jq_calendar_value = {};

function scJQCalendarAdd(iSeqRow) {
  $("#id_sc_field_fnacimiento" + iSeqRow).datepicker({
    beforeShow: function(input, inst) {
      var $oField = $(this),
          aParts  = $oField.val().split(" "),
          sTime   = "";
      sc_jq_calendar_value["#id_sc_field_fnacimiento" + iSeqRow] = $oField.val();
    },
    onClose: function(dateText, inst) {
      setTimeout(function() { do_ajax_form_empleados_validate_fnacimiento(iSeqRow); }, 200);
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
    dateFormat: "<?php echo $this->jqueryCalendarDtFormat("" . str_replace(array('/', 'aaaa', $_SESSION['scriptcase']['reg_conf']['date_sep']), array('', 'yyyy', ''), $this->field_config['fnacimiento']['date_format']) . "", "" . $_SESSION['scriptcase']['reg_conf']['date_sep'] . ""); ?>",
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
  $("#id_sc_field_fecha_ing" + iSeqRow).datepicker({
    beforeShow: function(input, inst) {
      var $oField = $(this),
          aParts  = $oField.val().split(" "),
          sTime   = "";
      sc_jq_calendar_value["#id_sc_field_fecha_ing" + iSeqRow] = $oField.val();
    },
    onClose: function(dateText, inst) {
      setTimeout(function() { do_ajax_form_empleados_validate_fecha_ing(iSeqRow); }, 200);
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
    dateFormat: "<?php echo $this->jqueryCalendarDtFormat("" . str_replace(array('/', 'aaaa', $_SESSION['scriptcase']['reg_conf']['date_sep']), array('', 'yyyy', ''), $this->field_config['fecha_ing']['date_format']) . "", "" . $_SESSION['scriptcase']['reg_conf']['date_sep'] . ""); ?>",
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
  $("#id_sc_field_fechafin" + iSeqRow).datepicker({
    beforeShow: function(input, inst) {
      var $oField = $(this),
          aParts  = $oField.val().split(" "),
          sTime   = "";
      sc_jq_calendar_value["#id_sc_field_fechafin" + iSeqRow] = $oField.val();
    },
    onClose: function(dateText, inst) {
      do_ajax_form_empleados_validate_fechafin(iSeqRow);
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
    dateFormat: "<?php echo $this->jqueryCalendarDtFormat("" . str_replace(array('/', 'aaaa', $_SESSION['scriptcase']['reg_conf']['date_sep']), array('', 'yyyy', ''), $this->field_config['fechafin']['date_format']) . "", "" . $_SESSION['scriptcase']['reg_conf']['date_sep'] . ""); ?>",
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
  $("#id_sc_field_fechaeps" + iSeqRow).datepicker({
    beforeShow: function(input, inst) {
      var $oField = $(this),
          aParts  = $oField.val().split(" "),
          sTime   = "";
      sc_jq_calendar_value["#id_sc_field_fechaeps" + iSeqRow] = $oField.val();
    },
    onClose: function(dateText, inst) {
      do_ajax_form_empleados_validate_fechaeps(iSeqRow);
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
    dateFormat: "<?php echo $this->jqueryCalendarDtFormat("" . str_replace(array('/', 'aaaa', $_SESSION['scriptcase']['reg_conf']['date_sep']), array('', 'yyyy', ''), $this->field_config['fechaeps']['date_format']) . "", "" . $_SESSION['scriptcase']['reg_conf']['date_sep'] . ""); ?>",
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
  $("#id_sc_field_fechaarl" + iSeqRow).datepicker({
    beforeShow: function(input, inst) {
      var $oField = $(this),
          aParts  = $oField.val().split(" "),
          sTime   = "";
      sc_jq_calendar_value["#id_sc_field_fechaarl" + iSeqRow] = $oField.val();
    },
    onClose: function(dateText, inst) {
      do_ajax_form_empleados_validate_fechaarl(iSeqRow);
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
    dateFormat: "<?php echo $this->jqueryCalendarDtFormat("" . str_replace(array('/', 'aaaa', $_SESSION['scriptcase']['reg_conf']['date_sep']), array('', 'yyyy', ''), $this->field_config['fechaarl']['date_format']) . "", "" . $_SESSION['scriptcase']['reg_conf']['date_sep'] . ""); ?>",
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
  $("#id_sc_field_fechapen" + iSeqRow).datepicker({
    beforeShow: function(input, inst) {
      var $oField = $(this),
          aParts  = $oField.val().split(" "),
          sTime   = "";
      sc_jq_calendar_value["#id_sc_field_fechapen" + iSeqRow] = $oField.val();
    },
    onClose: function(dateText, inst) {
      do_ajax_form_empleados_validate_fechapen(iSeqRow);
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
    dateFormat: "<?php echo $this->jqueryCalendarDtFormat("" . str_replace(array('/', 'aaaa', $_SESSION['scriptcase']['reg_conf']['date_sep']), array('', 'yyyy', ''), $this->field_config['fechapen']['date_format']) . "", "" . $_SESSION['scriptcase']['reg_conf']['date_sep'] . ""); ?>",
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
  $("#id_sc_field_fechafondocesa" + iSeqRow).datepicker({
    beforeShow: function(input, inst) {
      var $oField = $(this),
          aParts  = $oField.val().split(" "),
          sTime   = "";
      sc_jq_calendar_value["#id_sc_field_fechafondocesa" + iSeqRow] = $oField.val();
    },
    onClose: function(dateText, inst) {
      do_ajax_form_empleados_validate_fechafondocesa(iSeqRow);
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
    dateFormat: "<?php echo $this->jqueryCalendarDtFormat("" . str_replace(array('/', 'aaaa', $_SESSION['scriptcase']['reg_conf']['date_sep']), array('', 'yyyy', ''), $this->field_config['fechafondocesa']['date_format']) . "", "" . $_SESSION['scriptcase']['reg_conf']['date_sep'] . ""); ?>",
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
  $("#id_sc_field_fechacaja" + iSeqRow).datepicker({
    beforeShow: function(input, inst) {
      var $oField = $(this),
          aParts  = $oField.val().split(" "),
          sTime   = "";
      sc_jq_calendar_value["#id_sc_field_fechacaja" + iSeqRow] = $oField.val();
    },
    onClose: function(dateText, inst) {
      do_ajax_form_empleados_validate_fechacaja(iSeqRow);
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
    dateFormat: "<?php echo $this->jqueryCalendarDtFormat("" . str_replace(array('/', 'aaaa', $_SESSION['scriptcase']['reg_conf']['date_sep']), array('', 'yyyy', ''), $this->field_config['fechacaja']['date_format']) . "", "" . $_SESSION['scriptcase']['reg_conf']['date_sep'] . ""); ?>",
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
  $("#id_sc_field_fexpcarnet" + iSeqRow).datepicker({
    beforeShow: function(input, inst) {
      var $oField = $(this),
          aParts  = $oField.val().split(" "),
          sTime   = "";
      sc_jq_calendar_value["#id_sc_field_fexpcarnet" + iSeqRow] = $oField.val();
    },
    onClose: function(dateText, inst) {
      do_ajax_form_empleados_validate_fexpcarnet(iSeqRow);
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
    dateFormat: "<?php echo $this->jqueryCalendarDtFormat("" . str_replace(array('/', 'aaaa', $_SESSION['scriptcase']['reg_conf']['date_sep']), array('', 'yyyy', ''), $this->field_config['fexpcarnet']['date_format']) . "", "" . $_SESSION['scriptcase']['reg_conf']['date_sep'] . ""); ?>",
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
  $("#id_sc_field_fvencecarnet" + iSeqRow).datepicker({
    beforeShow: function(input, inst) {
      var $oField = $(this),
          aParts  = $oField.val().split(" "),
          sTime   = "";
      sc_jq_calendar_value["#id_sc_field_fvencecarnet" + iSeqRow] = $oField.val();
    },
    onClose: function(dateText, inst) {
      do_ajax_form_empleados_validate_fvencecarnet(iSeqRow);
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
    dateFormat: "<?php echo $this->jqueryCalendarDtFormat("" . str_replace(array('/', 'aaaa', $_SESSION['scriptcase']['reg_conf']['date_sep']), array('', 'yyyy', ''), $this->field_config['fvencecarnet']['date_format']) . "", "" . $_SESSION['scriptcase']['reg_conf']['date_sep'] . ""); ?>",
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
  $("#id_sc_field_fecharetiro" + iSeqRow).datepicker({
    beforeShow: function(input, inst) {
      var $oField = $(this),
          aParts  = $oField.val().split(" "),
          sTime   = "";
      sc_jq_calendar_value["#id_sc_field_fecharetiro" + iSeqRow] = $oField.val();
    },
    onClose: function(dateText, inst) {
      do_ajax_form_empleados_validate_fecharetiro(iSeqRow);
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
    dateFormat: "<?php echo $this->jqueryCalendarDtFormat("" . str_replace(array('/', 'aaaa', $_SESSION['scriptcase']['reg_conf']['date_sep']), array('', 'yyyy', ''), $this->field_config['fecharetiro']['date_format']) . "", "" . $_SESSION['scriptcase']['reg_conf']['date_sep'] . ""); ?>",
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

function scJQUploadAdd(iSeqRow) {
  $("#id_sc_field_foto" + iSeqRow).fileupload({
    datatype: "json",
    url: "form_empleados_ul_save.php",
    dropZone: "",
    formData: function() {
      return [
        {name: 'param_field', value: 'foto'},
        {name: 'param_seq', value: '<?php echo $this->Ini->sc_page; ?>'},
        {name: 'upload_file_row', value: iSeqRow}
      ];
    },
    progress: function(e, data) {
      var loader, progress;
      if (data.lengthComputable && window.FormData !== undefined) {
        loader = $("#id_img_loader_foto" + iSeqRow);
        loaderContent = $("#id_img_loader_foto" + iSeqRow + " .scProgressBarLoading");
        loaderContent.html("&nbsp;");
        progress = parseInt(data.loaded / data.total * 100, 10);
        loader.show().find("div").css("width", progress + "%");
      }
      else {
        loader = $("#id_ajax_loader_foto" + iSeqRow);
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
        $("#id_img_loader_foto" + iSeqRow).hide();
      }
      else
      {
        $("#id_ajax_loader_foto" + iSeqRow).hide();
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
      $("#id_sc_field_foto" + iSeqRow).val("");
      $("#id_sc_field_foto_ul_name" + iSeqRow).val(fileData[0].sc_ul_name);
      $("#id_sc_field_foto_ul_type" + iSeqRow).val(fileData[0].type);
      var_ajax_img_foto = '<?php echo $this->Ini->path_imag_temp; ?>/' + fileData[0].sc_image_source;
      var_ajax_img_thumb = '<?php echo $this->Ini->path_imag_temp; ?>/' + fileData[0].sc_thumb_prot;
      thumbDisplay = ("" == var_ajax_img_foto) ? "none" : "";
      $("#id_ajax_img_foto" + iSeqRow).attr("src", var_ajax_img_thumb);
      $("#id_ajax_img_foto" + iSeqRow).css("display", thumbDisplay);
      if (document.F1.temp_out1_foto) {
        document.F1.temp_out_foto.value = var_ajax_img_thumb;
        document.F1.temp_out1_foto.value = var_ajax_img_foto;
      }
      else if (document.F1.temp_out_foto) {
        document.F1.temp_out_foto.value = var_ajax_img_foto;
      }
      checkDisplay = ("" == fileData[0].sc_random_prot.substr(12)) ? "none" : "";
      $("#chk_ajax_img_foto" + iSeqRow).css("display", checkDisplay);
      $("#txt_ajax_img_foto" + iSeqRow).html(fileData[0].name);
      $("#txt_ajax_img_foto" + iSeqRow).css("display", "none");
      $("#id_ajax_link_foto" + iSeqRow).html(fileData[0].sc_random_prot.substr(12));
    }
  });

  $("#id_sc_field_firma_digital" + iSeqRow).fileupload({
    datatype: "json",
    url: "form_empleados_ul_save.php",
    dropZone: "",
    formData: function() {
      return [
        {name: 'param_field', value: 'firma_digital'},
        {name: 'param_seq', value: '<?php echo $this->Ini->sc_page; ?>'},
        {name: 'upload_file_row', value: iSeqRow}
      ];
    },
    progress: function(e, data) {
      var loader, progress;
      if (data.lengthComputable && window.FormData !== undefined) {
        loader = $("#id_img_loader_firma_digital" + iSeqRow);
        loaderContent = $("#id_img_loader_firma_digital" + iSeqRow + " .scProgressBarLoading");
        loaderContent.html("&nbsp;");
        progress = parseInt(data.loaded / data.total * 100, 10);
        loader.show().find("div").css("width", progress + "%");
      }
      else {
        loader = $("#id_ajax_loader_firma_digital" + iSeqRow);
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
        $("#id_img_loader_firma_digital" + iSeqRow).hide();
      }
      else
      {
        $("#id_ajax_loader_firma_digital" + iSeqRow).hide();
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
      $("#id_sc_field_firma_digital" + iSeqRow).val("");
      $("#id_sc_field_firma_digital_ul_name" + iSeqRow).val(fileData[0].sc_ul_name);
      $("#id_sc_field_firma_digital_ul_type" + iSeqRow).val(fileData[0].type);
      var_ajax_img_firma_digital = '<?php echo $this->Ini->path_imag_temp; ?>/' + fileData[0].sc_image_source;
      var_ajax_img_thumb = '<?php echo $this->Ini->path_imag_temp; ?>/' + fileData[0].sc_thumb_prot;
      thumbDisplay = ("" == var_ajax_img_firma_digital) ? "none" : "";
      $("#id_ajax_img_firma_digital" + iSeqRow).attr("src", var_ajax_img_thumb);
      $("#id_ajax_img_firma_digital" + iSeqRow).css("display", thumbDisplay);
      if (document.F1.temp_out1_firma_digital) {
        document.F1.temp_out_firma_digital.value = var_ajax_img_thumb;
        document.F1.temp_out1_firma_digital.value = var_ajax_img_firma_digital;
      }
      else if (document.F1.temp_out_firma_digital) {
        document.F1.temp_out_firma_digital.value = var_ajax_img_firma_digital;
      }
      checkDisplay = ("" == fileData[0].sc_random_prot.substr(12)) ? "none" : "";
      $("#chk_ajax_img_firma_digital" + iSeqRow).css("display", checkDisplay);
      $("#txt_ajax_img_firma_digital" + iSeqRow).html(fileData[0].name);
      $("#txt_ajax_img_firma_digital" + iSeqRow).css("display", checkDisplay);
      $("#id_ajax_link_firma_digital" + iSeqRow).html(fileData[0].sc_random_prot.substr(12));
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
                         $(t).html("<a href=\"javascript:nm_mostra_doc('0', '"+rs2+"', 'form_empleados')\">"+$('#id_read_on_'+field+iSeqRow).text()+"</a>");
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
  if (null == specificField || "activo" == specificField) {
    scJQSelect2Add_activo(seqRow);
  }
  if (null == specificField || "identificatipo" == specificField) {
    scJQSelect2Add_identificatipo(seqRow);
  }
  if (null == specificField || "departamento_expedicion_identificacion" == specificField) {
    scJQSelect2Add_departamento_expedicion_identificacion(seqRow);
  }
  if (null == specificField || "ciudad_expedicion_identificacion" == specificField) {
    scJQSelect2Add_ciudad_expedicion_identificacion(seqRow);
  }
  if (null == specificField || "sexo" == specificField) {
    scJQSelect2Add_sexo(seqRow);
  }
  if (null == specificField || "estadociv" == specificField) {
    scJQSelect2Add_estadociv(seqRow);
  }
  if (null == specificField || "departamento" == specificField) {
    scJQSelect2Add_departamento(seqRow);
  }
  if (null == specificField || "municipio" == specificField) {
    scJQSelect2Add_municipio(seqRow);
  }
  if (null == specificField || "estrato" == specificField) {
    scJQSelect2Add_estrato(seqRow);
  }
  if (null == specificField || "tipo_sangre" == specificField) {
    scJQSelect2Add_tipo_sangre(seqRow);
  }
  if (null == specificField || "rh" == specificField) {
    scJQSelect2Add_rh(seqRow);
  }
  if (null == specificField || "tipocont" == specificField) {
    scJQSelect2Add_tipocont(seqRow);
  }
  if (null == specificField || "tipo_tra_minsalud" == specificField) {
    scJQSelect2Add_tipo_tra_minsalud(seqRow);
  }
  if (null == specificField || "subtipo_minsalud" == specificField) {
    scJQSelect2Add_subtipo_minsalud(seqRow);
  }
  if (null == specificField || "termino_contrato" == specificField) {
    scJQSelect2Add_termino_contrato(seqRow);
  }
  if (null == specificField || "empresa" == specificField) {
    scJQSelect2Add_empresa(seqRow);
  }
  if (null == specificField || "ccost" == specificField) {
    scJQSelect2Add_ccost(seqRow);
  }
  if (null == specificField || "tipo_parametro" == specificField) {
    scJQSelect2Add_tipo_parametro(seqRow);
  }
  if (null == specificField || "metodo_pago" == specificField) {
    scJQSelect2Add_metodo_pago(seqRow);
  }
  if (null == specificField || "banco" == specificField) {
    scJQSelect2Add_banco(seqRow);
  }
  if (null == specificField || "tipocuenta" == specificField) {
    scJQSelect2Add_tipocuenta(seqRow);
  }
  if (null == specificField || "eps" == specificField) {
    scJQSelect2Add_eps(seqRow);
  }
  if (null == specificField || "arl" == specificField) {
    scJQSelect2Add_arl(seqRow);
  }
  if (null == specificField || "fpen" == specificField) {
    scJQSelect2Add_fpen(seqRow);
  }
  if (null == specificField || "fondocesan" == specificField) {
    scJQSelect2Add_fondocesan(seqRow);
  }
  if (null == specificField || "caja" == specificField) {
    scJQSelect2Add_caja(seqRow);
  }
  if (null == specificField || "act_decreto_2090" == specificField) {
    scJQSelect2Add_act_decreto_2090(seqRow);
  }
  if (null == specificField || "riesgo" == specificField) {
    scJQSelect2Add_riesgo(seqRow);
  }
  if (null == specificField || "pratica_deporte" == specificField) {
    scJQSelect2Add_pratica_deporte(seqRow);
  }
  if (null == specificField || "alergico" == specificField) {
    scJQSelect2Add_alergico(seqRow);
  }
  if (null == specificField || "motivoret" == specificField) {
    scJQSelect2Add_motivoret(seqRow);
  }
} // scJQSelect2Add

function scJQSelect2Add_activo(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_activo_obj" : "#id_sc_field_activo" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_activo_obj',
      dropdownCssClass: 'css_activo_obj',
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

function scJQSelect2Add_identificatipo(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_identificatipo_obj" : "#id_sc_field_identificatipo" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_identificatipo_obj',
      dropdownCssClass: 'css_identificatipo_obj',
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

function scJQSelect2Add_departamento_expedicion_identificacion(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_departamento_expedicion_identificacion_obj" : "#id_sc_field_departamento_expedicion_identificacion" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_departamento_expedicion_identificacion_obj',
      dropdownCssClass: 'css_departamento_expedicion_identificacion_obj',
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

function scJQSelect2Add_ciudad_expedicion_identificacion(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_ciudad_expedicion_identificacion_obj" : "#id_sc_field_ciudad_expedicion_identificacion" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_ciudad_expedicion_identificacion_obj',
      dropdownCssClass: 'css_ciudad_expedicion_identificacion_obj',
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

function scJQSelect2Add_sexo(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_sexo_obj" : "#id_sc_field_sexo" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_sexo_obj',
      dropdownCssClass: 'css_sexo_obj',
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

function scJQSelect2Add_estadociv(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_estadociv_obj" : "#id_sc_field_estadociv" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_estadociv_obj',
      dropdownCssClass: 'css_estadociv_obj',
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

function scJQSelect2Add_departamento(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_departamento_obj" : "#id_sc_field_departamento" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_departamento_obj',
      dropdownCssClass: 'css_departamento_obj',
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

function scJQSelect2Add_municipio(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_municipio_obj" : "#id_sc_field_municipio" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_municipio_obj',
      dropdownCssClass: 'css_municipio_obj',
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

function scJQSelect2Add_estrato(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_estrato_obj" : "#id_sc_field_estrato" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_estrato_obj',
      dropdownCssClass: 'css_estrato_obj',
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

function scJQSelect2Add_tipo_sangre(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_tipo_sangre_obj" : "#id_sc_field_tipo_sangre" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_tipo_sangre_obj',
      dropdownCssClass: 'css_tipo_sangre_obj',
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

function scJQSelect2Add_rh(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_rh_obj" : "#id_sc_field_rh" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_rh_obj',
      dropdownCssClass: 'css_rh_obj',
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

function scJQSelect2Add_tipocont(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_tipocont_obj" : "#id_sc_field_tipocont" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_tipocont_obj',
      dropdownCssClass: 'css_tipocont_obj',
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

function scJQSelect2Add_tipo_tra_minsalud(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_tipo_tra_minsalud_obj" : "#id_sc_field_tipo_tra_minsalud" + seqRow;
  $(elemSelector).select2(
    {
      minimumResultsForSearch: Infinity,
      containerCssClass: 'css_tipo_tra_minsalud_obj',
      dropdownCssClass: 'css_tipo_tra_minsalud_obj',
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

function scJQSelect2Add_subtipo_minsalud(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_subtipo_minsalud_obj" : "#id_sc_field_subtipo_minsalud" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_subtipo_minsalud_obj',
      dropdownCssClass: 'css_subtipo_minsalud_obj',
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

function scJQSelect2Add_termino_contrato(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_termino_contrato_obj" : "#id_sc_field_termino_contrato" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_termino_contrato_obj',
      dropdownCssClass: 'css_termino_contrato_obj',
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

function scJQSelect2Add_empresa(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_empresa_obj" : "#id_sc_field_empresa" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_empresa_obj',
      dropdownCssClass: 'css_empresa_obj',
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

function scJQSelect2Add_ccost(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_ccost_obj" : "#id_sc_field_ccost" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_ccost_obj',
      dropdownCssClass: 'css_ccost_obj',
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

function scJQSelect2Add_tipo_parametro(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_tipo_parametro_obj" : "#id_sc_field_tipo_parametro" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_tipo_parametro_obj',
      dropdownCssClass: 'css_tipo_parametro_obj',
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

function scJQSelect2Add_metodo_pago(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_metodo_pago_obj" : "#id_sc_field_metodo_pago" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_metodo_pago_obj',
      dropdownCssClass: 'css_metodo_pago_obj',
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

function scJQSelect2Add_banco(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_banco_obj" : "#id_sc_field_banco" + seqRow;
  $(elemSelector).select2(
    {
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

function scJQSelect2Add_tipocuenta(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_tipocuenta_obj" : "#id_sc_field_tipocuenta" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_tipocuenta_obj',
      dropdownCssClass: 'css_tipocuenta_obj',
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

function scJQSelect2Add_eps(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_eps_obj" : "#id_sc_field_eps" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_eps_obj',
      dropdownCssClass: 'css_eps_obj',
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

function scJQSelect2Add_arl(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_arl_obj" : "#id_sc_field_arl" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_arl_obj',
      dropdownCssClass: 'css_arl_obj',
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

function scJQSelect2Add_fpen(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_fpen_obj" : "#id_sc_field_fpen" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_fpen_obj',
      dropdownCssClass: 'css_fpen_obj',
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

function scJQSelect2Add_fondocesan(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_fondocesan_obj" : "#id_sc_field_fondocesan" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_fondocesan_obj',
      dropdownCssClass: 'css_fondocesan_obj',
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

function scJQSelect2Add_caja(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_caja_obj" : "#id_sc_field_caja" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_caja_obj',
      dropdownCssClass: 'css_caja_obj',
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

function scJQSelect2Add_act_decreto_2090(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_act_decreto_2090_obj" : "#id_sc_field_act_decreto_2090" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_act_decreto_2090_obj',
      dropdownCssClass: 'css_act_decreto_2090_obj',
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

function scJQSelect2Add_riesgo(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_riesgo_obj" : "#id_sc_field_riesgo" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_riesgo_obj',
      dropdownCssClass: 'css_riesgo_obj',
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

function scJQSelect2Add_pratica_deporte(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_pratica_deporte_obj" : "#id_sc_field_pratica_deporte" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_pratica_deporte_obj',
      dropdownCssClass: 'css_pratica_deporte_obj',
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

function scJQSelect2Add_alergico(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_alergico_obj" : "#id_sc_field_alergico" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_alergico_obj',
      dropdownCssClass: 'css_alergico_obj',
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

function scJQSelect2Add_motivoret(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_motivoret_obj" : "#id_sc_field_motivoret" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_motivoret_obj',
      dropdownCssClass: 'css_motivoret_obj',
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
  scJQUploadAdd(iLine);
  scJQSelect2Add(iLine);
  setTimeout(function () { if ('function' == typeof displayChange_field_activo) { displayChange_field_activo(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_identificatipo) { displayChange_field_identificatipo(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_departamento_expedicion_identificacion) { displayChange_field_departamento_expedicion_identificacion(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_ciudad_expedicion_identificacion) { displayChange_field_ciudad_expedicion_identificacion(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_sexo) { displayChange_field_sexo(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_estadociv) { displayChange_field_estadociv(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_departamento) { displayChange_field_departamento(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_municipio) { displayChange_field_municipio(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_estrato) { displayChange_field_estrato(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_tipo_sangre) { displayChange_field_tipo_sangre(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_rh) { displayChange_field_rh(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_tipocont) { displayChange_field_tipocont(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_tipo_tra_minsalud) { displayChange_field_tipo_tra_minsalud(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_subtipo_minsalud) { displayChange_field_subtipo_minsalud(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_termino_contrato) { displayChange_field_termino_contrato(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_empresa) { displayChange_field_empresa(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_ccost) { displayChange_field_ccost(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_tipo_parametro) { displayChange_field_tipo_parametro(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_metodo_pago) { displayChange_field_metodo_pago(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_banco) { displayChange_field_banco(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_tipocuenta) { displayChange_field_tipocuenta(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_eps) { displayChange_field_eps(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_arl) { displayChange_field_arl(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_fpen) { displayChange_field_fpen(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_fondocesan) { displayChange_field_fondocesan(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_caja) { displayChange_field_caja(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_act_decreto_2090) { displayChange_field_act_decreto_2090(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_riesgo) { displayChange_field_riesgo(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_pratica_deporte) { displayChange_field_pratica_deporte(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_alergico) { displayChange_field_alergico(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_motivoret) { displayChange_field_motivoret(iLine, "on"); } }, 150);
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

