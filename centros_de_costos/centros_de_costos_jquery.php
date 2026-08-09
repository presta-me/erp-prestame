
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
      case 'centrocostos':
      case 'idmatriz':
      case 'razonsocial':
      case 'es_bodega':
      case 'reporte':
      case 'auto_turno':
      case 'dscto_gen':
      case 'valor_consignacion':
      case 'departamento':
      case 'cod_dane_dpto':
      case 'municipio':
      case 'cod_dane_mun':
      case 'direccion':
      case 'telempresa':
      case 'ext':
      case 'movil':
      case 'replegal':
      case 'num_personas':
      case 'cod_autoriza':
      case 'zona_id':
      case 'cod':
      case 'autoriza':
      case 'permiso_crear_req':
      case 'autoica':
      case 'correo':
      case 'pagina':
      case 'whatsapp':
      case 'crea_req':
      case 'personal_compras':
      case 'aprobador_rq':
      case 'autoriza_req':
        sc_exib_ocult_pag('centros_de_costos_form0');
        break;
      case 'bodega_inv':
      case 'bodega_con':
      case 'resolucion_compra':
      case 'piecoti':
      case 'piepos':
      case 'piepdf':
      case 'pie_cotizacion':
      case 'pie_facturapos':
      case 'pie_facturapdf':
      case 'resp_autorizacion':
      case 'resp_autorizacion1':
      case 'resp_dev':
      case 'resp_dev1':
      case 'resp_cupos':
      case 'resp_cupos1':
      case 'resp_inv1':
      case 'resp_inv2':
        sc_exib_ocult_pag('centros_de_costos_form1');
        break;
      case 'cen':
        sc_exib_ocult_pag('centros_de_costos_form2');
        break;
      case 'subcentro':
      case 'nit_oculto':
      case 'razon_oculto':
        sc_exib_ocult_pag('centros_de_costos_form3');
        break;
      case 'distribuir':
      case 'vlr_max_inv':
      case 'margen_inv':
      case 'presu':
      case 'codigoempresa':
        sc_exib_ocult_pag('centros_de_costos_form4');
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
  scEventControl_data["centrocostos" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["idmatriz" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["razonsocial" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["es_bodega" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["reporte" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["auto_turno" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["dscto_gen" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["valor_consignacion" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["departamento" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cod_dane_dpto" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["municipio" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cod_dane_mun" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["direccion" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["telempresa" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["ext" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["movil" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["replegal" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["num_personas" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cod_autoriza" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["zona_id" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cod" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["autoriza" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["permiso_crear_req" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["autoica" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["correo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["pagina" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["whatsapp" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["crea_req" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["personal_compras" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["aprobador_rq" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["autoriza_req" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["bodega_inv" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["bodega_con" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["resolucion_compra" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["piecoti" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["piepos" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["piepdf" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["pie_cotizacion" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["pie_facturapos" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["pie_facturapdf" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["resp_autorizacion" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["resp_autorizacion1" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["resp_dev" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["resp_dev1" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["resp_cupos" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["resp_cupos1" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["resp_inv1" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["resp_inv2" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cen" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["subcentro" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["nit_oculto" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["razon_oculto" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["distribuir" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["vlr_max_inv" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["margen_inv" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["presu" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["codigoempresa" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["centrocostos" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["centrocostos" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["idmatriz" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["idmatriz" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["razonsocial" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["razonsocial" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["es_bodega" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["es_bodega" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["reporte" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["reporte" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["auto_turno" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["auto_turno" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["dscto_gen" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["dscto_gen" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["valor_consignacion" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["valor_consignacion" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["departamento" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["departamento" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cod_dane_dpto" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cod_dane_dpto" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["municipio" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["municipio" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cod_dane_mun" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cod_dane_mun" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["direccion" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["direccion" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["telempresa" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["telempresa" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["ext" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["ext" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["movil" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["movil" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["replegal" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["replegal" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["num_personas" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["num_personas" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cod_autoriza" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cod_autoriza" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["zona_id" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["zona_id" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cod" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cod" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["autoriza" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["autoriza" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["permiso_crear_req" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["permiso_crear_req" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["autoica" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["autoica" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["correo" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["correo" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["pagina" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["pagina" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["whatsapp" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["whatsapp" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["crea_req" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["crea_req" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["personal_compras" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["personal_compras" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["aprobador_rq" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["aprobador_rq" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["autoriza_req" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["autoriza_req" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["bodega_inv" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["bodega_inv" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["bodega_con" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["bodega_con" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["resolucion_compra" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["resolucion_compra" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["piecoti" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["piecoti" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["piepos" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["piepos" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["piepdf" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["piepdf" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["pie_cotizacion" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["pie_cotizacion" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["pie_facturapos" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["pie_facturapos" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["pie_facturapdf" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["pie_facturapdf" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["resp_autorizacion" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["resp_autorizacion" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["resp_autorizacion1" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["resp_autorizacion1" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["resp_dev" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["resp_dev" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["resp_dev1" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["resp_dev1" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["resp_cupos" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["resp_cupos" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["resp_cupos1" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["resp_cupos1" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["resp_inv1" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["resp_inv1" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["resp_inv2" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["resp_inv2" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cen" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cen" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["subcentro" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["subcentro" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["nit_oculto" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["nit_oculto" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["razon_oculto" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["razon_oculto" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["distribuir" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["distribuir" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["vlr_max_inv" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["vlr_max_inv" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["margen_inv" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["margen_inv" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["presu" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["presu" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["codigoempresa" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["codigoempresa" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["municipio" + iSeqRow]["autocomp"]) {
    return true;
  }
  if (scEventControl_data["departamento" + iSeqRow]["autocomp"]) {
    return true;
  }
  if (scEventControl_data["bodega_inv" + iSeqRow]["autocomp"]) {
    return true;
  }
  if (scEventControl_data["bodega_con" + iSeqRow]["autocomp"]) {
    return true;
  }
  if (scEventControl_data["resp_dev" + iSeqRow]["autocomp"]) {
    return true;
  }
  if (scEventControl_data["resp_dev1" + iSeqRow]["autocomp"]) {
    return true;
  }
  if (scEventControl_data["resp_cupos" + iSeqRow]["autocomp"]) {
    return true;
  }
  if (scEventControl_data["resp_cupos1" + iSeqRow]["autocomp"]) {
    return true;
  }
  return false;
} // scEventControl_active

function scEventControl_onFocus(oField, iSeq) {
  var fieldId, fieldName;
  fieldId = $(oField).attr("id");
  fieldName = fieldId.substr(12);
  scEventControl_data[fieldName]["blur"] = true;
  if ("idmatriz" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("replegal" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("zona_id" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("resolucion_compra" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("resp_autorizacion" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("resp_autorizacion1" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("resp_inv1" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("resp_inv2" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("departamento" + iSeq == fieldName) {
    scEventControl_data[fieldName]["change"]   = true;
    scEventControl_data[fieldName]["original"] = $(oField).val();
    scEventControl_data[fieldName]["calculated"] = $(oField).val();
    return;
  }
  if ("es_bodega" + iSeq == fieldName) {
    scEventControl_data[fieldName]["change"]   = true;
    scEventControl_data[fieldName]["original"] = $(oField).val();
    scEventControl_data[fieldName]["calculated"] = $(oField).val();
    return;
  }
  if ("municipio" + iSeq == fieldName) {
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
  $('#id_sc_field_codigoempresa' + iSeqRow).bind('blur', function() { sc_centros_de_costos_codigoempresa_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_centros_de_costos_codigoempresa_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_centros_de_costos_codigoempresa_onfocus(this, iSeqRow) });
  $('#id_sc_field_centrocostos' + iSeqRow).bind('blur', function() { sc_centros_de_costos_centrocostos_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_centros_de_costos_centrocostos_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_centros_de_costos_centrocostos_onfocus(this, iSeqRow) });
  $('#id_sc_field_razonsocial' + iSeqRow).bind('blur', function() { sc_centros_de_costos_razonsocial_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_centros_de_costos_razonsocial_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_centros_de_costos_razonsocial_onfocus(this, iSeqRow) });
  $('#id_sc_field_replegal' + iSeqRow).bind('blur', function() { sc_centros_de_costos_replegal_onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_centros_de_costos_replegal_onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_centros_de_costos_replegal_onfocus(this, iSeqRow) });
  $('#id_sc_field_direccion' + iSeqRow).bind('blur', function() { sc_centros_de_costos_direccion_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_centros_de_costos_direccion_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_centros_de_costos_direccion_onfocus(this, iSeqRow) });
  $('#id_sc_field_municipio' + iSeqRow).bind('blur', function() { sc_centros_de_costos_municipio_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_centros_de_costos_municipio_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_centros_de_costos_municipio_onfocus(this, iSeqRow) });
  $('#id_sc_field_departamento' + iSeqRow).bind('blur', function() { sc_centros_de_costos_departamento_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_centros_de_costos_departamento_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_centros_de_costos_departamento_onfocus(this, iSeqRow) });
  $('#id_sc_field_telempresa' + iSeqRow).bind('blur', function() { sc_centros_de_costos_telempresa_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_centros_de_costos_telempresa_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_centros_de_costos_telempresa_onfocus(this, iSeqRow) });
  $('#id_sc_field_ext' + iSeqRow).bind('blur', function() { sc_centros_de_costos_ext_onblur(this, iSeqRow) })
                                 .bind('change', function() { sc_centros_de_costos_ext_onchange(this, iSeqRow) })
                                 .bind('focus', function() { sc_centros_de_costos_ext_onfocus(this, iSeqRow) });
  $('#id_sc_field_correo' + iSeqRow).bind('blur', function() { sc_centros_de_costos_correo_onblur(this, iSeqRow) })
                                    .bind('change', function() { sc_centros_de_costos_correo_onchange(this, iSeqRow) })
                                    .bind('focus', function() { sc_centros_de_costos_correo_onfocus(this, iSeqRow) });
  $('#id_sc_field_pagina' + iSeqRow).bind('blur', function() { sc_centros_de_costos_pagina_onblur(this, iSeqRow) })
                                    .bind('change', function() { sc_centros_de_costos_pagina_onchange(this, iSeqRow) })
                                    .bind('focus', function() { sc_centros_de_costos_pagina_onfocus(this, iSeqRow) });
  $('#id_sc_field_idmatriz' + iSeqRow).bind('blur', function() { sc_centros_de_costos_idmatriz_onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_centros_de_costos_idmatriz_onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_centros_de_costos_idmatriz_onfocus(this, iSeqRow) });
  $('#id_sc_field_bodega_inv' + iSeqRow).bind('blur', function() { sc_centros_de_costos_bodega_inv_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_centros_de_costos_bodega_inv_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_centros_de_costos_bodega_inv_onfocus(this, iSeqRow) });
  $('#id_sc_field_bodega_con' + iSeqRow).bind('blur', function() { sc_centros_de_costos_bodega_con_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_centros_de_costos_bodega_con_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_centros_de_costos_bodega_con_onfocus(this, iSeqRow) });
  $('#id_sc_field_movil' + iSeqRow).bind('blur', function() { sc_centros_de_costos_movil_onblur(this, iSeqRow) })
                                   .bind('change', function() { sc_centros_de_costos_movil_onchange(this, iSeqRow) })
                                   .bind('focus', function() { sc_centros_de_costos_movil_onfocus(this, iSeqRow) });
  $('#id_sc_field_cod_dane_dpto' + iSeqRow).bind('blur', function() { sc_centros_de_costos_cod_dane_dpto_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_centros_de_costos_cod_dane_dpto_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_centros_de_costos_cod_dane_dpto_onfocus(this, iSeqRow) });
  $('#id_sc_field_cod_dane_mun' + iSeqRow).bind('blur', function() { sc_centros_de_costos_cod_dane_mun_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_centros_de_costos_cod_dane_mun_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_centros_de_costos_cod_dane_mun_onfocus(this, iSeqRow) });
  $('#id_sc_field_num_personas' + iSeqRow).bind('blur', function() { sc_centros_de_costos_num_personas_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_centros_de_costos_num_personas_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_centros_de_costos_num_personas_onfocus(this, iSeqRow) });
  $('#id_sc_field_vlr_max_inv' + iSeqRow).bind('blur', function() { sc_centros_de_costos_vlr_max_inv_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_centros_de_costos_vlr_max_inv_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_centros_de_costos_vlr_max_inv_onfocus(this, iSeqRow) });
  $('#id_sc_field_margen_inv' + iSeqRow).bind('blur', function() { sc_centros_de_costos_margen_inv_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_centros_de_costos_margen_inv_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_centros_de_costos_margen_inv_onfocus(this, iSeqRow) });
  $('#id_sc_field_distribuir' + iSeqRow).bind('blur', function() { sc_centros_de_costos_distribuir_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_centros_de_costos_distribuir_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_centros_de_costos_distribuir_onfocus(this, iSeqRow) });
  $('#id_sc_field_es_bodega' + iSeqRow).bind('blur', function() { sc_centros_de_costos_es_bodega_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_centros_de_costos_es_bodega_onchange(this, iSeqRow) })
                                       .bind('click', function() { sc_centros_de_costos_es_bodega_onclick(this, iSeqRow) })
                                       .bind('focus', function() { sc_centros_de_costos_es_bodega_onfocus(this, iSeqRow) });
  $('#id_sc_field_nit_oculto' + iSeqRow).bind('blur', function() { sc_centros_de_costos_nit_oculto_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_centros_de_costos_nit_oculto_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_centros_de_costos_nit_oculto_onfocus(this, iSeqRow) });
  $('#id_sc_field_razon_oculto' + iSeqRow).bind('blur', function() { sc_centros_de_costos_razon_oculto_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_centros_de_costos_razon_oculto_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_centros_de_costos_razon_oculto_onfocus(this, iSeqRow) });
  $('#id_sc_field_cod_autoriza' + iSeqRow).bind('blur', function() { sc_centros_de_costos_cod_autoriza_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_centros_de_costos_cod_autoriza_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_centros_de_costos_cod_autoriza_onfocus(this, iSeqRow) });
  $('#id_sc_field_pie_facturapdf' + iSeqRow).bind('blur', function() { sc_centros_de_costos_pie_facturapdf_onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_centros_de_costos_pie_facturapdf_onchange(this, iSeqRow) })
                                            .bind('focus', function() { sc_centros_de_costos_pie_facturapdf_onfocus(this, iSeqRow) });
  $('#id_sc_field_pie_facturapos' + iSeqRow).bind('blur', function() { sc_centros_de_costos_pie_facturapos_onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_centros_de_costos_pie_facturapos_onchange(this, iSeqRow) })
                                            .bind('focus', function() { sc_centros_de_costos_pie_facturapos_onfocus(this, iSeqRow) });
  $('#id_sc_field_pie_cotizacion' + iSeqRow).bind('blur', function() { sc_centros_de_costos_pie_cotizacion_onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_centros_de_costos_pie_cotizacion_onchange(this, iSeqRow) })
                                            .bind('focus', function() { sc_centros_de_costos_pie_cotizacion_onfocus(this, iSeqRow) });
  $('#id_sc_field_piepdf' + iSeqRow).bind('blur', function() { sc_centros_de_costos_piepdf_onblur(this, iSeqRow) })
                                    .bind('change', function() { sc_centros_de_costos_piepdf_onchange(this, iSeqRow) })
                                    .bind('focus', function() { sc_centros_de_costos_piepdf_onfocus(this, iSeqRow) });
  $('#id_sc_field_piepos' + iSeqRow).bind('blur', function() { sc_centros_de_costos_piepos_onblur(this, iSeqRow) })
                                    .bind('change', function() { sc_centros_de_costos_piepos_onchange(this, iSeqRow) })
                                    .bind('focus', function() { sc_centros_de_costos_piepos_onfocus(this, iSeqRow) });
  $('#id_sc_field_piecoti' + iSeqRow).bind('blur', function() { sc_centros_de_costos_piecoti_onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_centros_de_costos_piecoti_onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_centros_de_costos_piecoti_onfocus(this, iSeqRow) });
  $('#id_sc_field_resp_autorizacion' + iSeqRow).bind('blur', function() { sc_centros_de_costos_resp_autorizacion_onblur(this, iSeqRow) })
                                               .bind('change', function() { sc_centros_de_costos_resp_autorizacion_onchange(this, iSeqRow) })
                                               .bind('focus', function() { sc_centros_de_costos_resp_autorizacion_onfocus(this, iSeqRow) });
  $('#id_sc_field_resp_autorizacion1' + iSeqRow).bind('blur', function() { sc_centros_de_costos_resp_autorizacion1_onblur(this, iSeqRow) })
                                                .bind('change', function() { sc_centros_de_costos_resp_autorizacion1_onchange(this, iSeqRow) })
                                                .bind('focus', function() { sc_centros_de_costos_resp_autorizacion1_onfocus(this, iSeqRow) });
  $('#id_sc_field_resp_dev' + iSeqRow).bind('blur', function() { sc_centros_de_costos_resp_dev_onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_centros_de_costos_resp_dev_onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_centros_de_costos_resp_dev_onfocus(this, iSeqRow) });
  $('#id_sc_field_resp_dev1' + iSeqRow).bind('blur', function() { sc_centros_de_costos_resp_dev1_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_centros_de_costos_resp_dev1_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_centros_de_costos_resp_dev1_onfocus(this, iSeqRow) });
  $('#id_sc_field_resp_cupos' + iSeqRow).bind('blur', function() { sc_centros_de_costos_resp_cupos_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_centros_de_costos_resp_cupos_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_centros_de_costos_resp_cupos_onfocus(this, iSeqRow) });
  $('#id_sc_field_resp_cupos1' + iSeqRow).bind('blur', function() { sc_centros_de_costos_resp_cupos1_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_centros_de_costos_resp_cupos1_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_centros_de_costos_resp_cupos1_onfocus(this, iSeqRow) });
  $('#id_sc_field_reporte' + iSeqRow).bind('blur', function() { sc_centros_de_costos_reporte_onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_centros_de_costos_reporte_onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_centros_de_costos_reporte_onfocus(this, iSeqRow) });
  $('#id_sc_field_logo_op' + iSeqRow).bind('change', function() { sc_centros_de_costos_logo_op_onchange(this, iSeqRow) });
  $('#id_sc_field_resolucion_compra' + iSeqRow).bind('blur', function() { sc_centros_de_costos_resolucion_compra_onblur(this, iSeqRow) })
                                               .bind('change', function() { sc_centros_de_costos_resolucion_compra_onchange(this, iSeqRow) })
                                               .bind('focus', function() { sc_centros_de_costos_resolucion_compra_onfocus(this, iSeqRow) });
  $('#id_sc_field_whatsapp' + iSeqRow).bind('blur', function() { sc_centros_de_costos_whatsapp_onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_centros_de_costos_whatsapp_onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_centros_de_costos_whatsapp_onfocus(this, iSeqRow) });
  $('#id_sc_field_auto_turno' + iSeqRow).bind('blur', function() { sc_centros_de_costos_auto_turno_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_centros_de_costos_auto_turno_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_centros_de_costos_auto_turno_onfocus(this, iSeqRow) });
  $('#id_sc_field_dscto_gen' + iSeqRow).bind('blur', function() { sc_centros_de_costos_dscto_gen_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_centros_de_costos_dscto_gen_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_centros_de_costos_dscto_gen_onfocus(this, iSeqRow) });
  $('#id_sc_field_valor_consignacion' + iSeqRow).bind('blur', function() { sc_centros_de_costos_valor_consignacion_onblur(this, iSeqRow) })
                                                .bind('change', function() { sc_centros_de_costos_valor_consignacion_onchange(this, iSeqRow) })
                                                .bind('focus', function() { sc_centros_de_costos_valor_consignacion_onfocus(this, iSeqRow) });
  $('#id_sc_field_autoriza' + iSeqRow).bind('blur', function() { sc_centros_de_costos_autoriza_onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_centros_de_costos_autoriza_onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_centros_de_costos_autoriza_onfocus(this, iSeqRow) });
  $('#id_sc_field_permiso_crear_req' + iSeqRow).bind('blur', function() { sc_centros_de_costos_permiso_crear_req_onblur(this, iSeqRow) })
                                               .bind('change', function() { sc_centros_de_costos_permiso_crear_req_onchange(this, iSeqRow) })
                                               .bind('focus', function() { sc_centros_de_costos_permiso_crear_req_onfocus(this, iSeqRow) });
  $('#id_sc_field_zona_id' + iSeqRow).bind('blur', function() { sc_centros_de_costos_zona_id_onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_centros_de_costos_zona_id_onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_centros_de_costos_zona_id_onfocus(this, iSeqRow) });
  $('#id_sc_field_autoica' + iSeqRow).bind('blur', function() { sc_centros_de_costos_autoica_onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_centros_de_costos_autoica_onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_centros_de_costos_autoica_onfocus(this, iSeqRow) });
  $('#id_sc_field_resp_inv1' + iSeqRow).bind('blur', function() { sc_centros_de_costos_resp_inv1_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_centros_de_costos_resp_inv1_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_centros_de_costos_resp_inv1_onfocus(this, iSeqRow) });
  $('#id_sc_field_resp_inv2' + iSeqRow).bind('blur', function() { sc_centros_de_costos_resp_inv2_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_centros_de_costos_resp_inv2_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_centros_de_costos_resp_inv2_onfocus(this, iSeqRow) });
  $('#id_sc_field_cen' + iSeqRow).bind('blur', function() { sc_centros_de_costos_cen_onblur(this, iSeqRow) })
                                 .bind('change', function() { sc_centros_de_costos_cen_onchange(this, iSeqRow) })
                                 .bind('focus', function() { sc_centros_de_costos_cen_onfocus(this, iSeqRow) });
  $('#id_sc_field_cod' + iSeqRow).bind('blur', function() { sc_centros_de_costos_cod_onblur(this, iSeqRow) })
                                 .bind('change', function() { sc_centros_de_costos_cod_onchange(this, iSeqRow) })
                                 .bind('focus', function() { sc_centros_de_costos_cod_onfocus(this, iSeqRow) });
  $('#id_sc_field_ip_permitids' + iSeqRow).bind('change', function() { sc_centros_de_costos_ip_permitids_onchange(this, iSeqRow) });
  $('#id_sc_field_presu' + iSeqRow).bind('blur', function() { sc_centros_de_costos_presu_onblur(this, iSeqRow) })
                                   .bind('change', function() { sc_centros_de_costos_presu_onchange(this, iSeqRow) })
                                   .bind('focus', function() { sc_centros_de_costos_presu_onfocus(this, iSeqRow) });
  $('#id_sc_field_subcentro' + iSeqRow).bind('blur', function() { sc_centros_de_costos_subcentro_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_centros_de_costos_subcentro_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_centros_de_costos_subcentro_onfocus(this, iSeqRow) });
  $('.sc-ui-radio-es_bodega' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-radio-reporte' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-checkbox-auto_turno' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-checkbox-autoriza' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-checkbox-permiso_crear_req' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-radio-autoica' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-radio-piecoti' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-radio-piepos' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-radio-piepdf' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-checkbox-distribuir' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
} // scJQEventsAdd

function sc_centros_de_costos_codigoempresa_onblur(oThis, iSeqRow) {
  do_ajax_centros_de_costos_validate_codigoempresa();
  scCssBlur(oThis);
}

function sc_centros_de_costos_codigoempresa_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_centros_de_costos_codigoempresa_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_centros_de_costos_centrocostos_onblur(oThis, iSeqRow) {
  do_ajax_centros_de_costos_validate_centrocostos();
  scCssBlur(oThis);
}

function sc_centros_de_costos_centrocostos_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_centros_de_costos_centrocostos_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_centros_de_costos_razonsocial_onblur(oThis, iSeqRow) {
  do_ajax_centros_de_costos_validate_razonsocial();
  scCssBlur(oThis);
}

function sc_centros_de_costos_razonsocial_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_centros_de_costos_razonsocial_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_centros_de_costos_replegal_onblur(oThis, iSeqRow) {
  do_ajax_centros_de_costos_validate_replegal();
  scCssBlur(oThis);
}

function sc_centros_de_costos_replegal_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_centros_de_costos_replegal_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_centros_de_costos_direccion_onblur(oThis, iSeqRow) {
  do_ajax_centros_de_costos_validate_direccion();
  scCssBlur(oThis);
}

function sc_centros_de_costos_direccion_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_centros_de_costos_direccion_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_centros_de_costos_municipio_onblur(oThis, iSeqRow) {
  do_ajax_centros_de_costos_validate_municipio();
  scCssBlur(oThis);
}

function sc_centros_de_costos_municipio_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_centros_de_costos_event_municipio_onchange();
}

function sc_centros_de_costos_municipio_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_centros_de_costos_departamento_onblur(oThis, iSeqRow) {
  do_ajax_centros_de_costos_validate_departamento();
  scCssBlur(oThis);
}

function sc_centros_de_costos_departamento_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_centros_de_costos_event_departamento_onchange();
}

function sc_centros_de_costos_departamento_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_centros_de_costos_telempresa_onblur(oThis, iSeqRow) {
  do_ajax_centros_de_costos_validate_telempresa();
  scCssBlur(oThis);
}

function sc_centros_de_costos_telempresa_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_centros_de_costos_telempresa_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_centros_de_costos_ext_onblur(oThis, iSeqRow) {
  do_ajax_centros_de_costos_validate_ext();
  scCssBlur(oThis);
}

function sc_centros_de_costos_ext_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_centros_de_costos_ext_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_centros_de_costos_correo_onblur(oThis, iSeqRow) {
  do_ajax_centros_de_costos_validate_correo();
  scCssBlur(oThis);
}

function sc_centros_de_costos_correo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_centros_de_costos_correo_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_centros_de_costos_pagina_onblur(oThis, iSeqRow) {
  do_ajax_centros_de_costos_validate_pagina();
  scCssBlur(oThis);
}

function sc_centros_de_costos_pagina_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_centros_de_costos_pagina_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_centros_de_costos_idmatriz_onblur(oThis, iSeqRow) {
  do_ajax_centros_de_costos_validate_idmatriz();
  scCssBlur(oThis);
}

function sc_centros_de_costos_idmatriz_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_centros_de_costos_idmatriz_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_centros_de_costos_bodega_inv_onblur(oThis, iSeqRow) {
  do_ajax_centros_de_costos_validate_bodega_inv();
  scCssBlur(oThis);
}

function sc_centros_de_costos_bodega_inv_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_centros_de_costos_bodega_inv_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_centros_de_costos_bodega_con_onblur(oThis, iSeqRow) {
  do_ajax_centros_de_costos_validate_bodega_con();
  scCssBlur(oThis);
}

function sc_centros_de_costos_bodega_con_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_centros_de_costos_bodega_con_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_centros_de_costos_movil_onblur(oThis, iSeqRow) {
  do_ajax_centros_de_costos_validate_movil();
  scCssBlur(oThis);
}

function sc_centros_de_costos_movil_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_centros_de_costos_movil_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_centros_de_costos_cod_dane_dpto_onblur(oThis, iSeqRow) {
  do_ajax_centros_de_costos_validate_cod_dane_dpto();
  scCssBlur(oThis);
}

function sc_centros_de_costos_cod_dane_dpto_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_centros_de_costos_cod_dane_dpto_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_centros_de_costos_cod_dane_mun_onblur(oThis, iSeqRow) {
  do_ajax_centros_de_costos_validate_cod_dane_mun();
  scCssBlur(oThis);
}

function sc_centros_de_costos_cod_dane_mun_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_centros_de_costos_cod_dane_mun_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_centros_de_costos_num_personas_onblur(oThis, iSeqRow) {
  do_ajax_centros_de_costos_validate_num_personas();
  scCssBlur(oThis);
}

function sc_centros_de_costos_num_personas_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_centros_de_costos_num_personas_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_centros_de_costos_vlr_max_inv_onblur(oThis, iSeqRow) {
  do_ajax_centros_de_costos_validate_vlr_max_inv();
  scCssBlur(oThis);
}

function sc_centros_de_costos_vlr_max_inv_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_centros_de_costos_vlr_max_inv_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_centros_de_costos_margen_inv_onblur(oThis, iSeqRow) {
  do_ajax_centros_de_costos_validate_margen_inv();
  scCssBlur(oThis);
}

function sc_centros_de_costos_margen_inv_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_centros_de_costos_margen_inv_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_centros_de_costos_distribuir_onblur(oThis, iSeqRow) {
  do_ajax_centros_de_costos_validate_distribuir();
  scCssBlur(oThis);
}

function sc_centros_de_costos_distribuir_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_centros_de_costos_distribuir_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_centros_de_costos_es_bodega_onblur(oThis, iSeqRow) {
  do_ajax_centros_de_costos_validate_es_bodega();
  scCssBlur(oThis);
}

function sc_centros_de_costos_es_bodega_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_centros_de_costos_event_es_bodega_onchange();
}

function sc_centros_de_costos_es_bodega_onclick(oThis, iSeqRow) {
  do_ajax_centros_de_costos_event_es_bodega_onclick();
}

function sc_centros_de_costos_es_bodega_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_centros_de_costos_nit_oculto_onblur(oThis, iSeqRow) {
  do_ajax_centros_de_costos_validate_nit_oculto();
  scCssBlur(oThis);
}

function sc_centros_de_costos_nit_oculto_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_centros_de_costos_nit_oculto_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_centros_de_costos_razon_oculto_onblur(oThis, iSeqRow) {
  do_ajax_centros_de_costos_validate_razon_oculto();
  scCssBlur(oThis);
}

function sc_centros_de_costos_razon_oculto_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_centros_de_costos_razon_oculto_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_centros_de_costos_cod_autoriza_onblur(oThis, iSeqRow) {
  do_ajax_centros_de_costos_validate_cod_autoriza();
  scCssBlur(oThis);
}

function sc_centros_de_costos_cod_autoriza_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_centros_de_costos_cod_autoriza_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_centros_de_costos_pie_facturapdf_onblur(oThis, iSeqRow) {
  do_ajax_centros_de_costos_validate_pie_facturapdf();
  scCssBlur(oThis);
}

function sc_centros_de_costos_pie_facturapdf_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_centros_de_costos_pie_facturapdf_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_centros_de_costos_pie_facturapos_onblur(oThis, iSeqRow) {
  do_ajax_centros_de_costos_validate_pie_facturapos();
  scCssBlur(oThis);
}

function sc_centros_de_costos_pie_facturapos_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_centros_de_costos_pie_facturapos_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_centros_de_costos_pie_cotizacion_onblur(oThis, iSeqRow) {
  do_ajax_centros_de_costos_validate_pie_cotizacion();
  scCssBlur(oThis);
}

function sc_centros_de_costos_pie_cotizacion_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_centros_de_costos_pie_cotizacion_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_centros_de_costos_piepdf_onblur(oThis, iSeqRow) {
  do_ajax_centros_de_costos_validate_piepdf();
  scCssBlur(oThis);
}

function sc_centros_de_costos_piepdf_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_centros_de_costos_piepdf_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_centros_de_costos_piepos_onblur(oThis, iSeqRow) {
  do_ajax_centros_de_costos_validate_piepos();
  scCssBlur(oThis);
}

function sc_centros_de_costos_piepos_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_centros_de_costos_piepos_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_centros_de_costos_piecoti_onblur(oThis, iSeqRow) {
  do_ajax_centros_de_costos_validate_piecoti();
  scCssBlur(oThis);
}

function sc_centros_de_costos_piecoti_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_centros_de_costos_piecoti_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_centros_de_costos_resp_autorizacion_onblur(oThis, iSeqRow) {
  do_ajax_centros_de_costos_validate_resp_autorizacion();
  scCssBlur(oThis);
}

function sc_centros_de_costos_resp_autorizacion_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_centros_de_costos_resp_autorizacion_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_centros_de_costos_resp_autorizacion1_onblur(oThis, iSeqRow) {
  do_ajax_centros_de_costos_validate_resp_autorizacion1();
  scCssBlur(oThis);
}

function sc_centros_de_costos_resp_autorizacion1_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_centros_de_costos_resp_autorizacion1_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_centros_de_costos_resp_dev_onblur(oThis, iSeqRow) {
  do_ajax_centros_de_costos_validate_resp_dev();
  scCssBlur(oThis);
}

function sc_centros_de_costos_resp_dev_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_centros_de_costos_resp_dev_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_centros_de_costos_resp_dev1_onblur(oThis, iSeqRow) {
  do_ajax_centros_de_costos_validate_resp_dev1();
  scCssBlur(oThis);
}

function sc_centros_de_costos_resp_dev1_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_centros_de_costos_resp_dev1_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_centros_de_costos_resp_cupos_onblur(oThis, iSeqRow) {
  do_ajax_centros_de_costos_validate_resp_cupos();
  scCssBlur(oThis);
}

function sc_centros_de_costos_resp_cupos_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_centros_de_costos_resp_cupos_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_centros_de_costos_resp_cupos1_onblur(oThis, iSeqRow) {
  do_ajax_centros_de_costos_validate_resp_cupos1();
  scCssBlur(oThis);
}

function sc_centros_de_costos_resp_cupos1_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_centros_de_costos_resp_cupos1_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_centros_de_costos_reporte_onblur(oThis, iSeqRow) {
  do_ajax_centros_de_costos_validate_reporte();
  scCssBlur(oThis);
}

function sc_centros_de_costos_reporte_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_centros_de_costos_reporte_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_centros_de_costos_logo_op_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_centros_de_costos_resolucion_compra_onblur(oThis, iSeqRow) {
  do_ajax_centros_de_costos_validate_resolucion_compra();
  scCssBlur(oThis);
}

function sc_centros_de_costos_resolucion_compra_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_centros_de_costos_resolucion_compra_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_centros_de_costos_whatsapp_onblur(oThis, iSeqRow) {
  do_ajax_centros_de_costos_validate_whatsapp();
  scCssBlur(oThis);
}

function sc_centros_de_costos_whatsapp_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_centros_de_costos_whatsapp_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_centros_de_costos_auto_turno_onblur(oThis, iSeqRow) {
  do_ajax_centros_de_costos_validate_auto_turno();
  scCssBlur(oThis);
}

function sc_centros_de_costos_auto_turno_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_centros_de_costos_auto_turno_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_centros_de_costos_dscto_gen_onblur(oThis, iSeqRow) {
  do_ajax_centros_de_costos_validate_dscto_gen();
  scCssBlur(oThis);
}

function sc_centros_de_costos_dscto_gen_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_centros_de_costos_dscto_gen_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_centros_de_costos_valor_consignacion_onblur(oThis, iSeqRow) {
  do_ajax_centros_de_costos_validate_valor_consignacion();
  scCssBlur(oThis);
}

function sc_centros_de_costos_valor_consignacion_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_centros_de_costos_valor_consignacion_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_centros_de_costos_crea_req_onblur(oThis, iSeqRow) {
  do_ajax_centros_de_costos_validate_crea_req();
  scCssBlur(oThis);
}

function sc_centros_de_costos_crea_req_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_centros_de_costos_crea_req_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_centros_de_costos_personal_compras_onblur(oThis, iSeqRow) {
  do_ajax_centros_de_costos_validate_personal_compras();
  scCssBlur(oThis);
}

function sc_centros_de_costos_personal_compras_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_centros_de_costos_personal_compras_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_centros_de_costos_autoriza_req_onblur(oThis, iSeqRow) {
  do_ajax_centros_de_costos_validate_autoriza_req();
  scCssBlur(oThis);
}

function sc_centros_de_costos_autoriza_req_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_centros_de_costos_autoriza_req_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_centros_de_costos_autoriza_onblur(oThis, iSeqRow) {
  do_ajax_centros_de_costos_validate_autoriza();
  scCssBlur(oThis);
}

function sc_centros_de_costos_autoriza_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_centros_de_costos_autoriza_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_centros_de_costos_permiso_crear_req_onblur(oThis, iSeqRow) {
  do_ajax_centros_de_costos_validate_permiso_crear_req();
  scCssBlur(oThis);
}

function sc_centros_de_costos_permiso_crear_req_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_centros_de_costos_permiso_crear_req_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_centros_de_costos_aprobador_rq_onblur(oThis, iSeqRow) {
  do_ajax_centros_de_costos_validate_aprobador_rq();
  scCssBlur(oThis);
}

function sc_centros_de_costos_aprobador_rq_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_centros_de_costos_aprobador_rq_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_centros_de_costos_zona_id_onblur(oThis, iSeqRow) {
  do_ajax_centros_de_costos_validate_zona_id();
  scCssBlur(oThis);
}

function sc_centros_de_costos_zona_id_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_centros_de_costos_zona_id_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_centros_de_costos_autoica_onblur(oThis, iSeqRow) {
  do_ajax_centros_de_costos_validate_autoica();
  scCssBlur(oThis);
}

function sc_centros_de_costos_autoica_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_centros_de_costos_autoica_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_centros_de_costos_resp_inv1_onblur(oThis, iSeqRow) {
  do_ajax_centros_de_costos_validate_resp_inv1();
  scCssBlur(oThis);
}

function sc_centros_de_costos_resp_inv1_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_centros_de_costos_resp_inv1_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_centros_de_costos_resp_inv2_onblur(oThis, iSeqRow) {
  do_ajax_centros_de_costos_validate_resp_inv2();
  scCssBlur(oThis);
}

function sc_centros_de_costos_resp_inv2_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_centros_de_costos_resp_inv2_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_centros_de_costos_cen_onblur(oThis, iSeqRow) {
  do_ajax_centros_de_costos_validate_cen();
  scCssBlur(oThis);
}

function sc_centros_de_costos_cen_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_centros_de_costos_cen_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_centros_de_costos_cod_onblur(oThis, iSeqRow) {
  do_ajax_centros_de_costos_validate_cod();
  scCssBlur(oThis);
}

function sc_centros_de_costos_cod_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_centros_de_costos_cod_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_centros_de_costos_ip_permitids_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_centros_de_costos_presu_onblur(oThis, iSeqRow) {
  do_ajax_centros_de_costos_validate_presu();
  scCssBlur(oThis);
}

function sc_centros_de_costos_presu_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_centros_de_costos_presu_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_centros_de_costos_subcentro_onblur(oThis, iSeqRow) {
  do_ajax_centros_de_costos_validate_subcentro();
  scCssBlur(oThis);
}

function sc_centros_de_costos_subcentro_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_centros_de_costos_subcentro_onfocus(oThis, iSeqRow) {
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
	displayChange_block("9", status);
	displayChange_block("10", status);
	displayChange_block("11", status);
	displayChange_block("12", status);
}

function displayChange_page_2(status) {
	displayChange_block("13", status);
}

function displayChange_page_3(status) {
	displayChange_block("14", status);
}

function displayChange_page_4(status) {
	displayChange_block("15", status);
	displayChange_block("16", status);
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
	if ("16" == block) {
		displayChange_block_16(status);
	}
}

function displayChange_block_0(status) {
	displayChange_field("centrocostos", "", status);
	displayChange_field("idmatriz", "", status);
	displayChange_field("razonsocial", "", status);
	displayChange_field("es_bodega", "", status);
	displayChange_field("reporte", "", status);
	displayChange_field("auto_turno", "", status);
	displayChange_field("dscto_gen", "", status);
	displayChange_field("valor_consignacion", "", status);
}

function displayChange_block_1(status) {
	displayChange_field("departamento", "", status);
	displayChange_field("cod_dane_dpto", "", status);
	displayChange_field("municipio", "", status);
	displayChange_field("cod_dane_mun", "", status);
	displayChange_field("direccion", "", status);
	displayChange_field("telempresa", "", status);
	displayChange_field("ext", "", status);
	displayChange_field("movil", "", status);
	displayChange_field("replegal", "", status);
	displayChange_field("num_personas", "", status);
	displayChange_field("cod_autoriza", "", status);
	displayChange_field("zona_id", "", status);
	displayChange_field("cod", "", status);
	displayChange_field("autoriza", "", status);
	displayChange_field("permiso_crear_req", "", status);
	displayChange_field("autoica", "", status);
}

function displayChange_block_2(status) {
	displayChange_field("correo", "", status);
	displayChange_field("pagina", "", status);
	displayChange_field("whatsapp", "", status);
}

function displayChange_block_3(status) {
	displayChange_field("crea_req", "", status);
}

function displayChange_block_4(status) {
	displayChange_field("personal_compras", "", status);
}

function displayChange_block_5(status) {
	displayChange_field("aprobador_rq", "", status);
}

function displayChange_block_6(status) {
	displayChange_field("autoriza_req", "", status);
}

function displayChange_block_7(status) {
	displayChange_field("bodega_inv", "", status);
	displayChange_field("bodega_con", "", status);
	displayChange_field("resolucion_compra", "", status);
}

function displayChange_block_8(status) {
	displayChange_field("piecoti", "", status);
	displayChange_field("piepos", "", status);
	displayChange_field("piepdf", "", status);
	displayChange_field("pie_cotizacion", "", status);
	displayChange_field("pie_facturapos", "", status);
	displayChange_field("pie_facturapdf", "", status);
}

function displayChange_block_9(status) {
	displayChange_field("resp_autorizacion", "", status);
	displayChange_field("resp_autorizacion1", "", status);
}

function displayChange_block_10(status) {
	displayChange_field("resp_dev", "", status);
	displayChange_field("resp_dev1", "", status);
}

function displayChange_block_11(status) {
	displayChange_field("resp_cupos", "", status);
	displayChange_field("resp_cupos1", "", status);
}

function displayChange_block_12(status) {
	displayChange_field("resp_inv1", "", status);
	displayChange_field("resp_inv2", "", status);
}

function displayChange_block_13(status) {
	displayChange_field("cen", "", status);
}

function displayChange_block_14(status) {
	displayChange_field("subcentro", "", status);
	displayChange_field("nit_oculto", "", status);
	displayChange_field("razon_oculto", "", status);
}

function displayChange_block_15(status) {
	displayChange_field("distribuir", "", status);
	displayChange_field("vlr_max_inv", "", status);
	displayChange_field("margen_inv", "", status);
}

function displayChange_block_16(status) {
	displayChange_field("presu", "", status);
	displayChange_field("codigoempresa", "", status);
}

function displayChange_row(row, status) {
	displayChange_field_centrocostos(row, status);
	displayChange_field_idmatriz(row, status);
	displayChange_field_razonsocial(row, status);
	displayChange_field_es_bodega(row, status);
	displayChange_field_reporte(row, status);
	displayChange_field_auto_turno(row, status);
	displayChange_field_dscto_gen(row, status);
	displayChange_field_valor_consignacion(row, status);
	displayChange_field_departamento(row, status);
	displayChange_field_cod_dane_dpto(row, status);
	displayChange_field_municipio(row, status);
	displayChange_field_cod_dane_mun(row, status);
	displayChange_field_direccion(row, status);
	displayChange_field_telempresa(row, status);
	displayChange_field_ext(row, status);
	displayChange_field_movil(row, status);
	displayChange_field_replegal(row, status);
	displayChange_field_num_personas(row, status);
	displayChange_field_cod_autoriza(row, status);
	displayChange_field_zona_id(row, status);
	displayChange_field_cod(row, status);
	displayChange_field_autoriza(row, status);
	displayChange_field_permiso_crear_req(row, status);
	displayChange_field_autoica(row, status);
	displayChange_field_correo(row, status);
	displayChange_field_pagina(row, status);
	displayChange_field_whatsapp(row, status);
	displayChange_field_crea_req(row, status);
	displayChange_field_personal_compras(row, status);
	displayChange_field_aprobador_rq(row, status);
	displayChange_field_autoriza_req(row, status);
	displayChange_field_bodega_inv(row, status);
	displayChange_field_bodega_con(row, status);
	displayChange_field_resolucion_compra(row, status);
	displayChange_field_piecoti(row, status);
	displayChange_field_piepos(row, status);
	displayChange_field_piepdf(row, status);
	displayChange_field_pie_cotizacion(row, status);
	displayChange_field_pie_facturapos(row, status);
	displayChange_field_pie_facturapdf(row, status);
	displayChange_field_resp_autorizacion(row, status);
	displayChange_field_resp_autorizacion1(row, status);
	displayChange_field_resp_dev(row, status);
	displayChange_field_resp_dev1(row, status);
	displayChange_field_resp_cupos(row, status);
	displayChange_field_resp_cupos1(row, status);
	displayChange_field_resp_inv1(row, status);
	displayChange_field_resp_inv2(row, status);
	displayChange_field_cen(row, status);
	displayChange_field_subcentro(row, status);
	displayChange_field_nit_oculto(row, status);
	displayChange_field_razon_oculto(row, status);
	displayChange_field_distribuir(row, status);
	displayChange_field_vlr_max_inv(row, status);
	displayChange_field_margen_inv(row, status);
	displayChange_field_presu(row, status);
	displayChange_field_codigoempresa(row, status);
}

function displayChange_field(field, row, status) {
	if ("centrocostos" == field) {
		displayChange_field_centrocostos(row, status);
	}
	if ("idmatriz" == field) {
		displayChange_field_idmatriz(row, status);
	}
	if ("razonsocial" == field) {
		displayChange_field_razonsocial(row, status);
	}
	if ("es_bodega" == field) {
		displayChange_field_es_bodega(row, status);
	}
	if ("reporte" == field) {
		displayChange_field_reporte(row, status);
	}
	if ("auto_turno" == field) {
		displayChange_field_auto_turno(row, status);
	}
	if ("dscto_gen" == field) {
		displayChange_field_dscto_gen(row, status);
	}
	if ("valor_consignacion" == field) {
		displayChange_field_valor_consignacion(row, status);
	}
	if ("departamento" == field) {
		displayChange_field_departamento(row, status);
	}
	if ("cod_dane_dpto" == field) {
		displayChange_field_cod_dane_dpto(row, status);
	}
	if ("municipio" == field) {
		displayChange_field_municipio(row, status);
	}
	if ("cod_dane_mun" == field) {
		displayChange_field_cod_dane_mun(row, status);
	}
	if ("direccion" == field) {
		displayChange_field_direccion(row, status);
	}
	if ("telempresa" == field) {
		displayChange_field_telempresa(row, status);
	}
	if ("ext" == field) {
		displayChange_field_ext(row, status);
	}
	if ("movil" == field) {
		displayChange_field_movil(row, status);
	}
	if ("replegal" == field) {
		displayChange_field_replegal(row, status);
	}
	if ("num_personas" == field) {
		displayChange_field_num_personas(row, status);
	}
	if ("cod_autoriza" == field) {
		displayChange_field_cod_autoriza(row, status);
	}
	if ("zona_id" == field) {
		displayChange_field_zona_id(row, status);
	}
	if ("cod" == field) {
		displayChange_field_cod(row, status);
	}
	if ("autoriza" == field) {
		displayChange_field_autoriza(row, status);
	}
	if ("permiso_crear_req" == field) {
		displayChange_field_permiso_crear_req(row, status);
	}
	if ("autoica" == field) {
		displayChange_field_autoica(row, status);
	}
	if ("correo" == field) {
		displayChange_field_correo(row, status);
	}
	if ("pagina" == field) {
		displayChange_field_pagina(row, status);
	}
	if ("whatsapp" == field) {
		displayChange_field_whatsapp(row, status);
	}
	if ("crea_req" == field) {
		displayChange_field_crea_req(row, status);
	}
	if ("personal_compras" == field) {
		displayChange_field_personal_compras(row, status);
	}
	if ("aprobador_rq" == field) {
		displayChange_field_aprobador_rq(row, status);
	}
	if ("autoriza_req" == field) {
		displayChange_field_autoriza_req(row, status);
	}
	if ("bodega_inv" == field) {
		displayChange_field_bodega_inv(row, status);
	}
	if ("bodega_con" == field) {
		displayChange_field_bodega_con(row, status);
	}
	if ("resolucion_compra" == field) {
		displayChange_field_resolucion_compra(row, status);
	}
	if ("piecoti" == field) {
		displayChange_field_piecoti(row, status);
	}
	if ("piepos" == field) {
		displayChange_field_piepos(row, status);
	}
	if ("piepdf" == field) {
		displayChange_field_piepdf(row, status);
	}
	if ("pie_cotizacion" == field) {
		displayChange_field_pie_cotizacion(row, status);
	}
	if ("pie_facturapos" == field) {
		displayChange_field_pie_facturapos(row, status);
	}
	if ("pie_facturapdf" == field) {
		displayChange_field_pie_facturapdf(row, status);
	}
	if ("resp_autorizacion" == field) {
		displayChange_field_resp_autorizacion(row, status);
	}
	if ("resp_autorizacion1" == field) {
		displayChange_field_resp_autorizacion1(row, status);
	}
	if ("resp_dev" == field) {
		displayChange_field_resp_dev(row, status);
	}
	if ("resp_dev1" == field) {
		displayChange_field_resp_dev1(row, status);
	}
	if ("resp_cupos" == field) {
		displayChange_field_resp_cupos(row, status);
	}
	if ("resp_cupos1" == field) {
		displayChange_field_resp_cupos1(row, status);
	}
	if ("resp_inv1" == field) {
		displayChange_field_resp_inv1(row, status);
	}
	if ("resp_inv2" == field) {
		displayChange_field_resp_inv2(row, status);
	}
	if ("cen" == field) {
		displayChange_field_cen(row, status);
	}
	if ("subcentro" == field) {
		displayChange_field_subcentro(row, status);
	}
	if ("nit_oculto" == field) {
		displayChange_field_nit_oculto(row, status);
	}
	if ("razon_oculto" == field) {
		displayChange_field_razon_oculto(row, status);
	}
	if ("distribuir" == field) {
		displayChange_field_distribuir(row, status);
	}
	if ("vlr_max_inv" == field) {
		displayChange_field_vlr_max_inv(row, status);
	}
	if ("margen_inv" == field) {
		displayChange_field_margen_inv(row, status);
	}
	if ("presu" == field) {
		displayChange_field_presu(row, status);
	}
	if ("codigoempresa" == field) {
		displayChange_field_codigoempresa(row, status);
	}
}

function displayChange_field_centrocostos(row, status) {
}

function displayChange_field_idmatriz(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_idmatriz__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_idmatriz" + row).select2("destroy");
		}
		scJQSelect2Add(row, "idmatriz");
	}
}

function displayChange_field_razonsocial(row, status) {
}

function displayChange_field_es_bodega(row, status) {
}

function displayChange_field_reporte(row, status) {
}

function displayChange_field_auto_turno(row, status) {
}

function displayChange_field_dscto_gen(row, status) {
}

function displayChange_field_valor_consignacion(row, status) {
}

function displayChange_field_departamento(row, status) {
}

function displayChange_field_cod_dane_dpto(row, status) {
}

function displayChange_field_municipio(row, status) {
}

function displayChange_field_cod_dane_mun(row, status) {
}

function displayChange_field_direccion(row, status) {
}

function displayChange_field_telempresa(row, status) {
}

function displayChange_field_ext(row, status) {
}

function displayChange_field_movil(row, status) {
}

function displayChange_field_replegal(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_replegal__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_replegal" + row).select2("destroy");
		}
		scJQSelect2Add(row, "replegal");
	}
}

function displayChange_field_num_personas(row, status) {
}

function displayChange_field_cod_autoriza(row, status) {
}

function displayChange_field_zona_id(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_zona_id__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_zona_id" + row).select2("destroy");
		}
		scJQSelect2Add(row, "zona_id");
	}
}

function displayChange_field_cod(row, status) {
}

function displayChange_field_autoriza(row, status) {
}

function displayChange_field_permiso_crear_req(row, status) {
}

function displayChange_field_autoica(row, status) {
}

function displayChange_field_correo(row, status) {
}

function displayChange_field_pagina(row, status) {
}

function displayChange_field_whatsapp(row, status) {
}

function displayChange_field_crea_req(row, status) {
}

function displayChange_field_personal_compras(row, status) {
}

function displayChange_field_aprobador_rq(row, status) {
}

function displayChange_field_autoriza_req(row, status) {
}

function displayChange_field_bodega_inv(row, status) {
}

function displayChange_field_bodega_con(row, status) {
}

function displayChange_field_resolucion_compra(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_resolucion_compra__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_resolucion_compra" + row).select2("destroy");
		}
		scJQSelect2Add(row, "resolucion_compra");
	}
}

function displayChange_field_piecoti(row, status) {
}

function displayChange_field_piepos(row, status) {
}

function displayChange_field_piepdf(row, status) {
}

function displayChange_field_pie_cotizacion(row, status) {
}

function displayChange_field_pie_facturapos(row, status) {
}

function displayChange_field_pie_facturapdf(row, status) {
}

function displayChange_field_resp_autorizacion(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_resp_autorizacion__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_resp_autorizacion" + row).select2("destroy");
		}
		scJQSelect2Add(row, "resp_autorizacion");
	}
}

function displayChange_field_resp_autorizacion1(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_resp_autorizacion1__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_resp_autorizacion1" + row).select2("destroy");
		}
		scJQSelect2Add(row, "resp_autorizacion1");
	}
}

function displayChange_field_resp_dev(row, status) {
}

function displayChange_field_resp_dev1(row, status) {
}

function displayChange_field_resp_cupos(row, status) {
}

function displayChange_field_resp_cupos1(row, status) {
}

function displayChange_field_resp_inv1(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_resp_inv1__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_resp_inv1" + row).select2("destroy");
		}
		scJQSelect2Add(row, "resp_inv1");
	}
}

function displayChange_field_resp_inv2(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_resp_inv2__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_resp_inv2" + row).select2("destroy");
		}
		scJQSelect2Add(row, "resp_inv2");
	}
}

function displayChange_field_cen(row, status) {
	if ("on" == status && typeof $("#nmsc_iframe_liga_form_empresa_centrocosto")[0].contentWindow.scRecreateSelect2 === "function") {
		$("#nmsc_iframe_liga_form_empresa_centrocosto")[0].contentWindow.scRecreateSelect2();
	}
}

function displayChange_field_subcentro(row, status) {
	if ("on" == status && typeof $("#nmsc_iframe_liga_form_empresa_subcentrocosto")[0].contentWindow.scRecreateSelect2 === "function") {
		$("#nmsc_iframe_liga_form_empresa_subcentrocosto")[0].contentWindow.scRecreateSelect2();
	}
}

function displayChange_field_nit_oculto(row, status) {
}

function displayChange_field_razon_oculto(row, status) {
}

function displayChange_field_distribuir(row, status) {
}

function displayChange_field_vlr_max_inv(row, status) {
}

function displayChange_field_margen_inv(row, status) {
}

function displayChange_field_presu(row, status) {
	if ("on" == status && typeof $("#nmsc_iframe_liga_form_presupuesto_inventario")[0].contentWindow.scRecreateSelect2 === "function") {
		$("#nmsc_iframe_liga_form_presupuesto_inventario")[0].contentWindow.scRecreateSelect2();
	}
}

function displayChange_field_codigoempresa(row, status) {
}

function scRecreateSelect2() {
	displayChange_field_idmatriz("all", "on");
	displayChange_field_replegal("all", "on");
	displayChange_field_zona_id("all", "on");
	displayChange_field_resolucion_compra("all", "on");
	displayChange_field_resp_autorizacion("all", "on");
	displayChange_field_resp_autorizacion1("all", "on");
	displayChange_field_resp_inv1("all", "on");
	displayChange_field_resp_inv2("all", "on");
}
function scResetPagesDisplay() {
	$(".sc-form-page").show();
}

function scHidePage(pageNo) {
	$("#id_centros_de_costos_form" + pageNo).hide();
}

function scCheckNoPageSelected() {
	if (!$(".sc-form-page").filter(".scTabActive").filter(":visible").length) {
		var inactiveTabs = $(".sc-form-page").filter(".scTabInactive").filter(":visible");
		if (inactiveTabs.length) {
			var tabNo = $(inactiveTabs[0]).attr("id").substr(25);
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
                         $(t).html("<a href=\"javascript:nm_mostra_doc('0', '"+rs2+"', 'centros_de_costos')\">"+$('#id_read_on_'+field+iSeqRow).text()+"</a>");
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
  if (null == specificField || "idmatriz" == specificField) {
    scJQSelect2Add_idmatriz(seqRow);
  }
  if (null == specificField || "replegal" == specificField) {
    scJQSelect2Add_replegal(seqRow);
  }
  if (null == specificField || "zona_id" == specificField) {
    scJQSelect2Add_zona_id(seqRow);
  }
  if (null == specificField || "resolucion_compra" == specificField) {
    scJQSelect2Add_resolucion_compra(seqRow);
  }
  if (null == specificField || "resp_autorizacion" == specificField) {
    scJQSelect2Add_resp_autorizacion(seqRow);
  }
  if (null == specificField || "resp_autorizacion1" == specificField) {
    scJQSelect2Add_resp_autorizacion1(seqRow);
  }
  if (null == specificField || "resp_inv1" == specificField) {
    scJQSelect2Add_resp_inv1(seqRow);
  }
  if (null == specificField || "resp_inv2" == specificField) {
    scJQSelect2Add_resp_inv2(seqRow);
  }
} // scJQSelect2Add

function scJQSelect2Add_idmatriz(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_idmatriz_obj" : "#id_sc_field_idmatriz" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_idmatriz_obj',
      dropdownCssClass: 'css_idmatriz_obj',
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

function scJQSelect2Add_replegal(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_replegal_obj" : "#id_sc_field_replegal" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_replegal_obj',
      dropdownCssClass: 'css_replegal_obj',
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

function scJQSelect2Add_zona_id(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_zona_id_obj" : "#id_sc_field_zona_id" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_zona_id_obj',
      dropdownCssClass: 'css_zona_id_obj',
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

function scJQSelect2Add_resolucion_compra(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_resolucion_compra_obj" : "#id_sc_field_resolucion_compra" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_resolucion_compra_obj',
      dropdownCssClass: 'css_resolucion_compra_obj',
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

function scJQSelect2Add_resp_autorizacion(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_resp_autorizacion_obj" : "#id_sc_field_resp_autorizacion" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_resp_autorizacion_obj',
      dropdownCssClass: 'css_resp_autorizacion_obj',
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

function scJQSelect2Add_resp_autorizacion1(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_resp_autorizacion1_obj" : "#id_sc_field_resp_autorizacion1" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_resp_autorizacion1_obj',
      dropdownCssClass: 'css_resp_autorizacion1_obj',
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

function scJQSelect2Add_resp_inv1(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_resp_inv1_obj" : "#id_sc_field_resp_inv1" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_resp_inv1_obj',
      dropdownCssClass: 'css_resp_inv1_obj',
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

function scJQSelect2Add_resp_inv2(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_resp_inv2_obj" : "#id_sc_field_resp_inv2" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_resp_inv2_obj',
      dropdownCssClass: 'css_resp_inv2_obj',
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
  setTimeout(function () { if ('function' == typeof displayChange_field_idmatriz) { displayChange_field_idmatriz(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_replegal) { displayChange_field_replegal(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_zona_id) { displayChange_field_zona_id(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_resolucion_compra) { displayChange_field_resolucion_compra(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_resp_autorizacion) { displayChange_field_resp_autorizacion(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_resp_autorizacion1) { displayChange_field_resp_autorizacion1(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_resp_inv1) { displayChange_field_resp_inv1(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_resp_inv2) { displayChange_field_resp_inv2(iLine, "on"); } }, 150);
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

