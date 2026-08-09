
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
      case 'fecha':
      case 'tipo_articulo':
      case 'unidad':
      case 'estado':
      case 'fecha_compra':
      case 'ultimo_costo':
      case 'kit_inventario':
      case 'es_equivalente':
      case 'prioritario':
      case 'art_descontinuado':
      case 'cant_tmp':
      case 'ultima_ref':
      case 'referencia_anter':
      case 'nombre':
      case 'codigo_bar':
      case 'parte_numero':
      case 'categoria':
      case 'subgrupo':
      case 'marca':
      case 'ano_modelo':
      case 'grupo':
      case 'inc_valor':
      case 'inc_porcentaje':
      case 'sobretasa':
      case 'color':
      case 'tipo_atributo':
      case 'garantia':
      case 'peso':
      case 'talla':
      case 'cacteristicas':
      case 'caracteristica_cotizacion':
      case 'pagina':
      case 'video':
      case 'uti_gen':
      case 'centrocost':
        sc_exib_ocult_pag('form_articulo_form0');
        break;
      case 'kit_det':
        sc_exib_ocult_pag('form_articulo_form1');
        break;
      case 'lista_venta':
      case 'listavta2':
      case 'listvta3':
      case 'listvta4':
      case 'listvta5':
        sc_exib_ocult_pag('form_articulo_form2');
        break;
      case 'list':
        sc_exib_ocult_pag('form_articulo_form3');
        break;
      case 'provee':
        sc_exib_ocult_pag('form_articulo_form4');
        break;
      case 'equiv':
        sc_exib_ocult_pag('form_articulo_form5');
        break;
      case 'presen':
        sc_exib_ocult_pag('form_articulo_form6');
        break;
      case 'modelos':
        sc_exib_ocult_pag('form_articulo_form7');
        break;
      case 'rangos':
        sc_exib_ocult_pag('form_articulo_form8');
        break;
      case 'stock':
        sc_exib_ocult_pag('form_articulo_form9');
        break;
      case 'lote':
        sc_exib_ocult_pag('form_articulo_form10');
        break;
      case 'foto1':
        sc_exib_ocult_pag('form_articulo_form11');
        break;
      case 'et':
        sc_exib_ocult_pag('form_articulo_form12');
        break;
      case 'vehic':
        sc_exib_ocult_pag('form_articulo_form13');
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
  scEventControl_data["fecha" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["tipo_articulo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["unidad" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["estado" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["fecha_compra" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["ultimo_costo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["kit_inventario" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["es_equivalente" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["prioritario" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["art_descontinuado" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cant_tmp" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["ultima_ref" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["referencia_anter" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["nombre" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["codigo_bar" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["parte_numero" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["categoria" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["subgrupo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["marca" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["ano_modelo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["grupo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["inc_valor" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["inc_porcentaje" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["sobretasa" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["color" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["tipo_atributo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["garantia" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["peso" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["talla" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cacteristicas" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["caracteristica_cotizacion" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["pagina" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["video" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["uti_gen" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["centrocost" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["kit_det" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["lista_venta" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["listavta2" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["listvta3" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["listvta4" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["listvta5" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["list" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["provee" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["equiv" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["presen" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["modelos" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["rangos" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["stock" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["lote" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["foto1" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["et" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["vehic" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["fecha" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["fecha" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["tipo_articulo" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tipo_articulo" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["unidad" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["unidad" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["estado" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["estado" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["fecha_compra" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["fecha_compra" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["ultimo_costo" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["ultimo_costo" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["kit_inventario" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["kit_inventario" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["es_equivalente" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["es_equivalente" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["prioritario" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["prioritario" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["art_descontinuado" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["art_descontinuado" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cant_tmp" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cant_tmp" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["ultima_ref" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["ultima_ref" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["referencia_anter" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["referencia_anter" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["nombre" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["nombre" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["codigo_bar" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["codigo_bar" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["parte_numero" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["parte_numero" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["categoria" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["categoria" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["subgrupo" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["subgrupo" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["marca" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["marca" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["ano_modelo" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["ano_modelo" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["grupo" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["grupo" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["inc_valor" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["inc_valor" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["inc_porcentaje" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["inc_porcentaje" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["sobretasa" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["sobretasa" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["color" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["color" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["tipo_atributo" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tipo_atributo" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["garantia" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["garantia" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["peso" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["peso" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["talla" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["talla" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cacteristicas" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cacteristicas" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["caracteristica_cotizacion" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["caracteristica_cotizacion" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["pagina" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["pagina" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["video" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["video" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["uti_gen" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["uti_gen" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["centrocost" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["centrocost" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["kit_det" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["kit_det" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["lista_venta" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["lista_venta" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["listavta2" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["listavta2" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["listvta3" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["listvta3" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["listvta4" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["listvta4" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["listvta5" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["listvta5" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["list" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["list" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["provee" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["provee" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["equiv" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["equiv" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["presen" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["presen" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["modelos" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["modelos" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["rangos" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["rangos" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["stock" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["stock" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["lote" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["lote" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["foto1" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["foto1" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["et" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["et" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["vehic" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["vehic" + iSeqRow]["change"]) {
    return true;
  }
  return false;
} // scEventControl_active

function scEventControl_onFocus(oField, iSeq) {
  var fieldId, fieldName;
  fieldId = $(oField).attr("id");
  fieldName = fieldId.substr(12);
  scEventControl_data[fieldName]["blur"] = true;
  if ("tipo_articulo" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("unidad" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("categoria" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("subgrupo" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("marca" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("grupo" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("tipo_atributo" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("modelo" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("conversion_id" + iSeq == fieldName) {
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
  $('#id_sc_field_idarticulo' + iSeqRow).bind('change', function() { sc_form_articulo_idarticulo_onchange(this, iSeqRow) });
  $('#id_sc_field_referencia_anter' + iSeqRow).bind('blur', function() { sc_form_articulo_referencia_anter_onblur(this, iSeqRow) })
                                              .bind('change', function() { sc_form_articulo_referencia_anter_onchange(this, iSeqRow) })
                                              .bind('focus', function() { sc_form_articulo_referencia_anter_onfocus(this, iSeqRow) });
  $('#id_sc_field_codigo_bar' + iSeqRow).bind('blur', function() { sc_form_articulo_codigo_bar_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_form_articulo_codigo_bar_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_articulo_codigo_bar_onfocus(this, iSeqRow) });
  $('#id_sc_field_kit_inventario' + iSeqRow).bind('blur', function() { sc_form_articulo_kit_inventario_onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_form_articulo_kit_inventario_onchange(this, iSeqRow) })
                                            .bind('focus', function() { sc_form_articulo_kit_inventario_onfocus(this, iSeqRow) });
  $('#id_sc_field_estado' + iSeqRow).bind('blur', function() { sc_form_articulo_estado_onblur(this, iSeqRow) })
                                    .bind('change', function() { sc_form_articulo_estado_onchange(this, iSeqRow) })
                                    .bind('focus', function() { sc_form_articulo_estado_onfocus(this, iSeqRow) });
  $('#id_sc_field_grupo' + iSeqRow).bind('blur', function() { sc_form_articulo_grupo_onblur(this, iSeqRow) })
                                   .bind('change', function() { sc_form_articulo_grupo_onchange(this, iSeqRow) })
                                   .bind('focus', function() { sc_form_articulo_grupo_onfocus(this, iSeqRow) });
  $('#id_sc_field_subgrupo' + iSeqRow).bind('blur', function() { sc_form_articulo_subgrupo_onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_form_articulo_subgrupo_onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_articulo_subgrupo_onfocus(this, iSeqRow) });
  $('#id_sc_field_nombre' + iSeqRow).bind('blur', function() { sc_form_articulo_nombre_onblur(this, iSeqRow) })
                                    .bind('change', function() { sc_form_articulo_nombre_onchange(this, iSeqRow) })
                                    .bind('focus', function() { sc_form_articulo_nombre_onfocus(this, iSeqRow) });
  $('#id_sc_field_nomautoman' + iSeqRow).bind('change', function() { sc_form_articulo_nomautoman_onchange(this, iSeqRow) });
  $('#id_sc_field_unidad' + iSeqRow).bind('blur', function() { sc_form_articulo_unidad_onblur(this, iSeqRow) })
                                    .bind('change', function() { sc_form_articulo_unidad_onchange(this, iSeqRow) })
                                    .bind('focus', function() { sc_form_articulo_unidad_onfocus(this, iSeqRow) });
  $('#id_sc_field_marca' + iSeqRow).bind('blur', function() { sc_form_articulo_marca_onblur(this, iSeqRow) })
                                   .bind('change', function() { sc_form_articulo_marca_onchange(this, iSeqRow) })
                                   .bind('focus', function() { sc_form_articulo_marca_onfocus(this, iSeqRow) });
  $('#id_sc_field_modelo' + iSeqRow).bind('change', function() { sc_form_articulo_modelo_onchange(this, iSeqRow) });
  $('#id_sc_field_garantia' + iSeqRow).bind('blur', function() { sc_form_articulo_garantia_onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_form_articulo_garantia_onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_articulo_garantia_onfocus(this, iSeqRow) });
  $('#id_sc_field_peso' + iSeqRow).bind('blur', function() { sc_form_articulo_peso_onblur(this, iSeqRow) })
                                  .bind('change', function() { sc_form_articulo_peso_onchange(this, iSeqRow) })
                                  .bind('focus', function() { sc_form_articulo_peso_onfocus(this, iSeqRow) });
  $('#id_sc_field_cantidad' + iSeqRow).bind('change', function() { sc_form_articulo_cantidad_onchange(this, iSeqRow) });
  $('#id_sc_field_cacteristicas' + iSeqRow).bind('blur', function() { sc_form_articulo_cacteristicas_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_form_articulo_cacteristicas_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_form_articulo_cacteristicas_onfocus(this, iSeqRow) });
  $('#id_sc_field_centrocost' + iSeqRow).bind('blur', function() { sc_form_articulo_centrocost_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_form_articulo_centrocost_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_articulo_centrocost_onfocus(this, iSeqRow) });
  $('#id_sc_field_ultimo_costo' + iSeqRow).bind('blur', function() { sc_form_articulo_ultimo_costo_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_form_articulo_ultimo_costo_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_articulo_ultimo_costo_onfocus(this, iSeqRow) });
  $('#id_sc_field_pagina' + iSeqRow).bind('blur', function() { sc_form_articulo_pagina_onblur(this, iSeqRow) })
                                    .bind('change', function() { sc_form_articulo_pagina_onchange(this, iSeqRow) })
                                    .bind('focus', function() { sc_form_articulo_pagina_onfocus(this, iSeqRow) });
  $('#id_sc_field_parte_numero' + iSeqRow).bind('blur', function() { sc_form_articulo_parte_numero_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_form_articulo_parte_numero_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_articulo_parte_numero_onfocus(this, iSeqRow) });
  $('#id_sc_field_mejorprecio' + iSeqRow).bind('change', function() { sc_form_articulo_mejorprecio_onchange(this, iSeqRow) });
  $('#id_sc_field_prov_mejor' + iSeqRow).bind('change', function() { sc_form_articulo_prov_mejor_onchange(this, iSeqRow) });
  $('#id_sc_field_fecha' + iSeqRow).bind('blur', function() { sc_form_articulo_fecha_onblur(this, iSeqRow) })
                                   .bind('change', function() { sc_form_articulo_fecha_onchange(this, iSeqRow) })
                                   .bind('focus', function() { sc_form_articulo_fecha_onfocus(this, iSeqRow) });
  $('#id_sc_field_prioritario' + iSeqRow).bind('blur', function() { sc_form_articulo_prioritario_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_form_articulo_prioritario_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_articulo_prioritario_onfocus(this, iSeqRow) });
  $('#id_sc_field_video' + iSeqRow).bind('blur', function() { sc_form_articulo_video_onblur(this, iSeqRow) })
                                   .bind('change', function() { sc_form_articulo_video_onchange(this, iSeqRow) })
                                   .bind('focus', function() { sc_form_articulo_video_onfocus(this, iSeqRow) });
  $('#id_sc_field_catalogo' + iSeqRow).bind('change', function() { sc_form_articulo_catalogo_onchange(this, iSeqRow) });
  $('#id_sc_field_tipo_articulo' + iSeqRow).bind('blur', function() { sc_form_articulo_tipo_articulo_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_form_articulo_tipo_articulo_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_form_articulo_tipo_articulo_onfocus(this, iSeqRow) });
  $('#id_sc_field_tipo_art_restaurante' + iSeqRow).bind('change', function() { sc_form_articulo_tipo_art_restaurante_onchange(this, iSeqRow) });
  $('#id_sc_field_tipo_grup' + iSeqRow).bind('change', function() { sc_form_articulo_tipo_grup_onchange(this, iSeqRow) });
  $('#id_sc_field_es_equivalente' + iSeqRow).bind('blur', function() { sc_form_articulo_es_equivalente_onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_form_articulo_es_equivalente_onchange(this, iSeqRow) })
                                            .bind('focus', function() { sc_form_articulo_es_equivalente_onfocus(this, iSeqRow) });
  $('#id_sc_field_impuesto_consumo' + iSeqRow).bind('change', function() { sc_form_articulo_impuesto_consumo_onchange(this, iSeqRow) });
  $('#id_sc_field_talla' + iSeqRow).bind('blur', function() { sc_form_articulo_talla_onblur(this, iSeqRow) })
                                   .bind('change', function() { sc_form_articulo_talla_onchange(this, iSeqRow) })
                                   .bind('focus', function() { sc_form_articulo_talla_onfocus(this, iSeqRow) });
  $('#id_sc_field_color' + iSeqRow).bind('blur', function() { sc_form_articulo_color_onblur(this, iSeqRow) })
                                   .bind('change', function() { sc_form_articulo_color_onchange(this, iSeqRow) })
                                   .bind('focus', function() { sc_form_articulo_color_onfocus(this, iSeqRow) });
  $('#id_sc_field_aplica_conv' + iSeqRow).bind('change', function() { sc_form_articulo_aplica_conv_onchange(this, iSeqRow) });
  $('#id_sc_field_conversion_id' + iSeqRow).bind('change', function() { sc_form_articulo_conversion_id_onchange(this, iSeqRow) });
  $('#id_sc_field_ano_modelo' + iSeqRow).bind('blur', function() { sc_form_articulo_ano_modelo_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_form_articulo_ano_modelo_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_articulo_ano_modelo_onfocus(this, iSeqRow) });
  $('#id_sc_field_tipo_atributo' + iSeqRow).bind('blur', function() { sc_form_articulo_tipo_atributo_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_form_articulo_tipo_atributo_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_form_articulo_tipo_atributo_onfocus(this, iSeqRow) });
  $('#id_sc_field_diametro_interno' + iSeqRow).bind('change', function() { sc_form_articulo_diametro_interno_onchange(this, iSeqRow) });
  $('#id_sc_field_diametro_externo' + iSeqRow).bind('change', function() { sc_form_articulo_diametro_externo_onchange(this, iSeqRow) });
  $('#id_sc_field_espesor' + iSeqRow).bind('change', function() { sc_form_articulo_espesor_onchange(this, iSeqRow) });
  $('#id_sc_field_largo' + iSeqRow).bind('change', function() { sc_form_articulo_largo_onchange(this, iSeqRow) });
  $('#id_sc_field_opc_res' + iSeqRow).bind('change', function() { sc_form_articulo_opc_res_onchange(this, iSeqRow) });
  $('#id_sc_field_menu_res' + iSeqRow).bind('change', function() { sc_form_articulo_menu_res_onchange(this, iSeqRow) });
  $('#id_sc_field_fecha_compra' + iSeqRow).bind('blur', function() { sc_form_articulo_fecha_compra_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_form_articulo_fecha_compra_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_articulo_fecha_compra_onfocus(this, iSeqRow) });
  $('#id_sc_field_art_module' + iSeqRow).bind('change', function() { sc_form_articulo_art_module_onchange(this, iSeqRow) });
  $('#id_sc_field_art_descontinuado' + iSeqRow).bind('blur', function() { sc_form_articulo_art_descontinuado_onblur(this, iSeqRow) })
                                               .bind('change', function() { sc_form_articulo_art_descontinuado_onchange(this, iSeqRow) })
                                               .bind('focus', function() { sc_form_articulo_art_descontinuado_onfocus(this, iSeqRow) });
  $('#id_sc_field_categoria' + iSeqRow).bind('blur', function() { sc_form_articulo_categoria_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_form_articulo_categoria_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_articulo_categoria_onfocus(this, iSeqRow) });
  $('#id_sc_field_inc_valor' + iSeqRow).bind('blur', function() { sc_form_articulo_inc_valor_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_form_articulo_inc_valor_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_articulo_inc_valor_onfocus(this, iSeqRow) });
  $('#id_sc_field_inc_porcentaje' + iSeqRow).bind('blur', function() { sc_form_articulo_inc_porcentaje_onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_form_articulo_inc_porcentaje_onchange(this, iSeqRow) })
                                            .bind('focus', function() { sc_form_articulo_inc_porcentaje_onfocus(this, iSeqRow) });
  $('#id_sc_field_sobretasa' + iSeqRow).bind('blur', function() { sc_form_articulo_sobretasa_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_form_articulo_sobretasa_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_articulo_sobretasa_onfocus(this, iSeqRow) });
  $('#id_sc_field_color_aux' + iSeqRow).bind('change', function() { sc_form_articulo_color_aux_onchange(this, iSeqRow) });
  $('#id_sc_field_caracteristica_cotizacion' + iSeqRow).bind('blur', function() { sc_form_articulo_caracteristica_cotizacion_onblur(this, iSeqRow) })
                                                       .bind('change', function() { sc_form_articulo_caracteristica_cotizacion_onchange(this, iSeqRow) })
                                                       .bind('focus', function() { sc_form_articulo_caracteristica_cotizacion_onfocus(this, iSeqRow) });
  $('#id_sc_field_equiv' + iSeqRow).bind('blur', function() { sc_form_articulo_equiv_onblur(this, iSeqRow) })
                                   .bind('change', function() { sc_form_articulo_equiv_onchange(this, iSeqRow) })
                                   .bind('focus', function() { sc_form_articulo_equiv_onfocus(this, iSeqRow) });
  $('#id_sc_field_et' + iSeqRow).bind('blur', function() { sc_form_articulo_et_onblur(this, iSeqRow) })
                                .bind('change', function() { sc_form_articulo_et_onchange(this, iSeqRow) })
                                .bind('focus', function() { sc_form_articulo_et_onfocus(this, iSeqRow) });
  $('#id_sc_field_ficha' + iSeqRow).bind('change', function() { sc_form_articulo_ficha_onchange(this, iSeqRow) });
  $('#id_sc_field_foto1' + iSeqRow).bind('blur', function() { sc_form_articulo_foto1_onblur(this, iSeqRow) })
                                   .bind('change', function() { sc_form_articulo_foto1_onchange(this, iSeqRow) })
                                   .bind('focus', function() { sc_form_articulo_foto1_onfocus(this, iSeqRow) });
  $('#id_sc_field_kit_det' + iSeqRow).bind('blur', function() { sc_form_articulo_kit_det_onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_form_articulo_kit_det_onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_articulo_kit_det_onfocus(this, iSeqRow) });
  $('#id_sc_field_list' + iSeqRow).bind('blur', function() { sc_form_articulo_list_onblur(this, iSeqRow) })
                                  .bind('change', function() { sc_form_articulo_list_onchange(this, iSeqRow) })
                                  .bind('focus', function() { sc_form_articulo_list_onfocus(this, iSeqRow) });
  $('#id_sc_field_lista_venta' + iSeqRow).bind('blur', function() { sc_form_articulo_lista_venta_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_form_articulo_lista_venta_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_articulo_lista_venta_onfocus(this, iSeqRow) });
  $('#id_sc_field_listavta2' + iSeqRow).bind('blur', function() { sc_form_articulo_listavta2_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_form_articulo_listavta2_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_articulo_listavta2_onfocus(this, iSeqRow) });
  $('#id_sc_field_listvta3' + iSeqRow).bind('blur', function() { sc_form_articulo_listvta3_onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_form_articulo_listvta3_onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_articulo_listvta3_onfocus(this, iSeqRow) });
  $('#id_sc_field_listvta4' + iSeqRow).bind('blur', function() { sc_form_articulo_listvta4_onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_form_articulo_listvta4_onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_articulo_listvta4_onfocus(this, iSeqRow) });
  $('#id_sc_field_listvta5' + iSeqRow).bind('blur', function() { sc_form_articulo_listvta5_onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_form_articulo_listvta5_onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_articulo_listvta5_onfocus(this, iSeqRow) });
  $('#id_sc_field_lote' + iSeqRow).bind('blur', function() { sc_form_articulo_lote_onblur(this, iSeqRow) })
                                  .bind('change', function() { sc_form_articulo_lote_onchange(this, iSeqRow) })
                                  .bind('focus', function() { sc_form_articulo_lote_onfocus(this, iSeqRow) });
  $('#id_sc_field_modelos' + iSeqRow).bind('blur', function() { sc_form_articulo_modelos_onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_form_articulo_modelos_onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_articulo_modelos_onfocus(this, iSeqRow) });
  $('#id_sc_field_presen' + iSeqRow).bind('blur', function() { sc_form_articulo_presen_onblur(this, iSeqRow) })
                                    .bind('change', function() { sc_form_articulo_presen_onchange(this, iSeqRow) })
                                    .bind('focus', function() { sc_form_articulo_presen_onfocus(this, iSeqRow) });
  $('#id_sc_field_provee' + iSeqRow).bind('blur', function() { sc_form_articulo_provee_onblur(this, iSeqRow) })
                                    .bind('change', function() { sc_form_articulo_provee_onchange(this, iSeqRow) })
                                    .bind('focus', function() { sc_form_articulo_provee_onfocus(this, iSeqRow) });
  $('#id_sc_field_rangos' + iSeqRow).bind('blur', function() { sc_form_articulo_rangos_onblur(this, iSeqRow) })
                                    .bind('change', function() { sc_form_articulo_rangos_onchange(this, iSeqRow) })
                                    .bind('focus', function() { sc_form_articulo_rangos_onfocus(this, iSeqRow) });
  $('#id_sc_field_stock' + iSeqRow).bind('blur', function() { sc_form_articulo_stock_onblur(this, iSeqRow) })
                                   .bind('change', function() { sc_form_articulo_stock_onchange(this, iSeqRow) })
                                   .bind('focus', function() { sc_form_articulo_stock_onfocus(this, iSeqRow) });
  $('#id_sc_field_ultima_ref' + iSeqRow).bind('blur', function() { sc_form_articulo_ultima_ref_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_form_articulo_ultima_ref_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_articulo_ultima_ref_onfocus(this, iSeqRow) });
  $('#id_sc_field_uti_gen' + iSeqRow).bind('blur', function() { sc_form_articulo_uti_gen_onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_form_articulo_uti_gen_onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_articulo_uti_gen_onfocus(this, iSeqRow) });
  $('#id_sc_field_vehic' + iSeqRow).bind('blur', function() { sc_form_articulo_vehic_onblur(this, iSeqRow) })
                                   .bind('change', function() { sc_form_articulo_vehic_onchange(this, iSeqRow) })
                                   .bind('focus', function() { sc_form_articulo_vehic_onfocus(this, iSeqRow) });
  $('#id_sc_field_cant_tmp' + iSeqRow).bind('blur', function() { sc_form_articulo_cant_tmp_onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_form_articulo_cant_tmp_onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_articulo_cant_tmp_onfocus(this, iSeqRow) });
  $('.sc-ui-checkbox-estado' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-checkbox-kit_inventario' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-checkbox-es_equivalente' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-checkbox-prioritario' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-checkbox-art_descontinuado' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-checkbox-color' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-checkbox-caracteristica_cotizacion' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-radio-nomautoman' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-radio-catalogo' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-checkbox-aplica_conv' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
} // scJQEventsAdd

function sc_form_articulo_idarticulo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_articulo_referencia_anter_onblur(oThis, iSeqRow) {
  do_ajax_form_articulo_validate_referencia_anter();
  scCssBlur(oThis);
}

function sc_form_articulo_referencia_anter_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_articulo_referencia_anter_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_articulo_codigo_bar_onblur(oThis, iSeqRow) {
  do_ajax_form_articulo_validate_codigo_bar();
  scCssBlur(oThis);
}

function sc_form_articulo_codigo_bar_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_articulo_codigo_bar_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_articulo_kit_inventario_onblur(oThis, iSeqRow) {
  do_ajax_form_articulo_validate_kit_inventario();
  scCssBlur(oThis);
}

function sc_form_articulo_kit_inventario_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_articulo_kit_inventario_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_articulo_estado_onblur(oThis, iSeqRow) {
  do_ajax_form_articulo_validate_estado();
  scCssBlur(oThis);
}

function sc_form_articulo_estado_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_articulo_estado_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_articulo_grupo_onblur(oThis, iSeqRow) {
  do_ajax_form_articulo_validate_grupo();
  scCssBlur(oThis);
}

function sc_form_articulo_grupo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_articulo_grupo_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_articulo_subgrupo_onblur(oThis, iSeqRow) {
  do_ajax_form_articulo_validate_subgrupo();
  scCssBlur(oThis);
}

function sc_form_articulo_subgrupo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_articulo_subgrupo_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_articulo_nombre_onblur(oThis, iSeqRow) {
  do_ajax_form_articulo_validate_nombre();
  scCssBlur(oThis);
}

function sc_form_articulo_nombre_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_articulo_nombre_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_articulo_nomautoman_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_articulo_unidad_onblur(oThis, iSeqRow) {
  do_ajax_form_articulo_validate_unidad();
  scCssBlur(oThis);
}

function sc_form_articulo_unidad_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_articulo_unidad_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_articulo_marca_onblur(oThis, iSeqRow) {
  do_ajax_form_articulo_validate_marca();
  scCssBlur(oThis);
}

function sc_form_articulo_marca_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_form_articulo_refresh_marca();
}

function sc_form_articulo_marca_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_articulo_modelo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_articulo_garantia_onblur(oThis, iSeqRow) {
  do_ajax_form_articulo_validate_garantia();
  scCssBlur(oThis);
}

function sc_form_articulo_garantia_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_articulo_garantia_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_articulo_peso_onblur(oThis, iSeqRow) {
  do_ajax_form_articulo_validate_peso();
  scCssBlur(oThis);
}

function sc_form_articulo_peso_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_articulo_peso_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_articulo_cantidad_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_articulo_cacteristicas_onblur(oThis, iSeqRow) {
  do_ajax_form_articulo_validate_cacteristicas();
  scCssBlur(oThis);
}

function sc_form_articulo_cacteristicas_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_articulo_cacteristicas_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_articulo_centrocost_onblur(oThis, iSeqRow) {
  do_ajax_form_articulo_validate_centrocost();
  scCssBlur(oThis);
}

function sc_form_articulo_centrocost_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_articulo_centrocost_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_articulo_ultimo_costo_onblur(oThis, iSeqRow) {
  do_ajax_form_articulo_validate_ultimo_costo();
  scCssBlur(oThis);
}

function sc_form_articulo_ultimo_costo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_articulo_ultimo_costo_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_articulo_pagina_onblur(oThis, iSeqRow) {
  do_ajax_form_articulo_validate_pagina();
  scCssBlur(oThis);
}

function sc_form_articulo_pagina_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_articulo_pagina_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_articulo_parte_numero_onblur(oThis, iSeqRow) {
  do_ajax_form_articulo_validate_parte_numero();
  scCssBlur(oThis);
}

function sc_form_articulo_parte_numero_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_articulo_parte_numero_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_articulo_mejorprecio_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_articulo_prov_mejor_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_articulo_fecha_onblur(oThis, iSeqRow) {
  do_ajax_form_articulo_validate_fecha();
  scCssBlur(oThis);
}

function sc_form_articulo_fecha_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_articulo_fecha_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_articulo_prioritario_onblur(oThis, iSeqRow) {
  do_ajax_form_articulo_validate_prioritario();
  scCssBlur(oThis);
}

function sc_form_articulo_prioritario_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_articulo_prioritario_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_articulo_video_onblur(oThis, iSeqRow) {
  do_ajax_form_articulo_validate_video();
  scCssBlur(oThis);
}

function sc_form_articulo_video_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_articulo_video_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_articulo_catalogo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_articulo_tipo_articulo_onblur(oThis, iSeqRow) {
  do_ajax_form_articulo_validate_tipo_articulo();
  scCssBlur(oThis);
}

function sc_form_articulo_tipo_articulo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_articulo_tipo_articulo_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_articulo_tipo_art_restaurante_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_articulo_tipo_grup_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_articulo_es_equivalente_onblur(oThis, iSeqRow) {
  do_ajax_form_articulo_validate_es_equivalente();
  scCssBlur(oThis);
}

function sc_form_articulo_es_equivalente_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_articulo_es_equivalente_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_articulo_impuesto_consumo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_articulo_talla_onblur(oThis, iSeqRow) {
  do_ajax_form_articulo_validate_talla();
  scCssBlur(oThis);
}

function sc_form_articulo_talla_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_articulo_talla_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_articulo_color_onblur(oThis, iSeqRow) {
  do_ajax_form_articulo_validate_color();
  scCssBlur(oThis);
}

function sc_form_articulo_color_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_articulo_color_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_articulo_aplica_conv_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_articulo_conversion_id_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_articulo_ano_modelo_onblur(oThis, iSeqRow) {
  do_ajax_form_articulo_validate_ano_modelo();
  scCssBlur(oThis);
}

function sc_form_articulo_ano_modelo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_articulo_ano_modelo_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_articulo_tipo_atributo_onblur(oThis, iSeqRow) {
  do_ajax_form_articulo_validate_tipo_atributo();
  scCssBlur(oThis);
}

function sc_form_articulo_tipo_atributo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_articulo_tipo_atributo_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_articulo_diametro_interno_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_articulo_diametro_externo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_articulo_espesor_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_articulo_largo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_articulo_opc_res_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_articulo_menu_res_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_articulo_fecha_compra_onblur(oThis, iSeqRow) {
  do_ajax_form_articulo_validate_fecha_compra();
  scCssBlur(oThis);
}

function sc_form_articulo_fecha_compra_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_articulo_fecha_compra_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_articulo_art_module_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_articulo_art_descontinuado_onblur(oThis, iSeqRow) {
  do_ajax_form_articulo_validate_art_descontinuado();
  scCssBlur(oThis);
}

function sc_form_articulo_art_descontinuado_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_articulo_art_descontinuado_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_articulo_categoria_onblur(oThis, iSeqRow) {
  do_ajax_form_articulo_validate_categoria();
  scCssBlur(oThis);
}

function sc_form_articulo_categoria_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_articulo_categoria_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_articulo_inc_valor_onblur(oThis, iSeqRow) {
  do_ajax_form_articulo_validate_inc_valor();
  scCssBlur(oThis);
}

function sc_form_articulo_inc_valor_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_articulo_inc_valor_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_articulo_inc_porcentaje_onblur(oThis, iSeqRow) {
  do_ajax_form_articulo_validate_inc_porcentaje();
  scCssBlur(oThis);
}

function sc_form_articulo_inc_porcentaje_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_articulo_inc_porcentaje_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_articulo_sobretasa_onblur(oThis, iSeqRow) {
  do_ajax_form_articulo_validate_sobretasa();
  scCssBlur(oThis);
}

function sc_form_articulo_sobretasa_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_articulo_sobretasa_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_articulo_color_aux_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_articulo_caracteristica_cotizacion_onblur(oThis, iSeqRow) {
  do_ajax_form_articulo_validate_caracteristica_cotizacion();
  scCssBlur(oThis);
}

function sc_form_articulo_caracteristica_cotizacion_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_articulo_caracteristica_cotizacion_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_articulo_equiv_onblur(oThis, iSeqRow) {
  do_ajax_form_articulo_validate_equiv();
  scCssBlur(oThis);
}

function sc_form_articulo_equiv_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_articulo_equiv_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_articulo_et_onblur(oThis, iSeqRow) {
  do_ajax_form_articulo_validate_et();
  scCssBlur(oThis);
}

function sc_form_articulo_et_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_articulo_et_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_articulo_ficha_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_articulo_foto1_onblur(oThis, iSeqRow) {
  scCssBlur(oThis);
}

function sc_form_articulo_foto1_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_articulo_foto1_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_form_articulo_kit_det_onblur(oThis, iSeqRow) {
  do_ajax_form_articulo_validate_kit_det();
  scCssBlur(oThis);
}

function sc_form_articulo_kit_det_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_articulo_kit_det_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_articulo_list_onblur(oThis, iSeqRow) {
  do_ajax_form_articulo_validate_list();
  scCssBlur(oThis);
}

function sc_form_articulo_list_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_articulo_list_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_articulo_lista_venta_onblur(oThis, iSeqRow) {
  do_ajax_form_articulo_validate_lista_venta();
  scCssBlur(oThis);
}

function sc_form_articulo_lista_venta_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_articulo_lista_venta_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_articulo_listavta2_onblur(oThis, iSeqRow) {
  do_ajax_form_articulo_validate_listavta2();
  scCssBlur(oThis);
}

function sc_form_articulo_listavta2_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_articulo_listavta2_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_articulo_listvta3_onblur(oThis, iSeqRow) {
  do_ajax_form_articulo_validate_listvta3();
  scCssBlur(oThis);
}

function sc_form_articulo_listvta3_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_articulo_listvta3_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_articulo_listvta4_onblur(oThis, iSeqRow) {
  do_ajax_form_articulo_validate_listvta4();
  scCssBlur(oThis);
}

function sc_form_articulo_listvta4_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_articulo_listvta4_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_articulo_listvta5_onblur(oThis, iSeqRow) {
  do_ajax_form_articulo_validate_listvta5();
  scCssBlur(oThis);
}

function sc_form_articulo_listvta5_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_articulo_listvta5_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_articulo_lote_onblur(oThis, iSeqRow) {
  do_ajax_form_articulo_validate_lote();
  scCssBlur(oThis);
}

function sc_form_articulo_lote_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_articulo_lote_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_articulo_modelos_onblur(oThis, iSeqRow) {
  do_ajax_form_articulo_validate_modelos();
  scCssBlur(oThis);
}

function sc_form_articulo_modelos_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_articulo_modelos_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_articulo_presen_onblur(oThis, iSeqRow) {
  do_ajax_form_articulo_validate_presen();
  scCssBlur(oThis);
}

function sc_form_articulo_presen_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_articulo_presen_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_articulo_provee_onblur(oThis, iSeqRow) {
  do_ajax_form_articulo_validate_provee();
  scCssBlur(oThis);
}

function sc_form_articulo_provee_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_articulo_provee_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_articulo_rangos_onblur(oThis, iSeqRow) {
  do_ajax_form_articulo_validate_rangos();
  scCssBlur(oThis);
}

function sc_form_articulo_rangos_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_articulo_rangos_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_articulo_stock_onblur(oThis, iSeqRow) {
  do_ajax_form_articulo_validate_stock();
  scCssBlur(oThis);
}

function sc_form_articulo_stock_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_articulo_stock_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_articulo_ultima_ref_onblur(oThis, iSeqRow) {
  do_ajax_form_articulo_validate_ultima_ref();
  scCssBlur(oThis);
}

function sc_form_articulo_ultima_ref_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_articulo_ultima_ref_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_articulo_uti_gen_onblur(oThis, iSeqRow) {
  do_ajax_form_articulo_validate_uti_gen();
  scCssBlur(oThis);
}

function sc_form_articulo_uti_gen_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_articulo_uti_gen_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_articulo_vehic_onblur(oThis, iSeqRow) {
  do_ajax_form_articulo_validate_vehic();
  scCssBlur(oThis);
}

function sc_form_articulo_vehic_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_articulo_vehic_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_articulo_cant_tmp_onblur(oThis, iSeqRow) {
  do_ajax_form_articulo_validate_cant_tmp();
  scCssBlur(oThis);
}

function sc_form_articulo_cant_tmp_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_articulo_cant_tmp_onfocus(oThis, iSeqRow) {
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
	if ("8" == page) {
		displayChange_page_8(status);
	}
	if ("9" == page) {
		displayChange_page_9(status);
	}
	if ("10" == page) {
		displayChange_page_10(status);
	}
	if ("11" == page) {
		displayChange_page_11(status);
	}
	if ("12" == page) {
		displayChange_page_12(status);
	}
	if ("13" == page) {
		displayChange_page_13(status);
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
}

function displayChange_page_2(status) {
	displayChange_block("7", status);
	displayChange_block("8", status);
	displayChange_block("9", status);
	displayChange_block("10", status);
	displayChange_block("11", status);
}

function displayChange_page_3(status) {
	displayChange_block("12", status);
}

function displayChange_page_4(status) {
	displayChange_block("13", status);
}

function displayChange_page_5(status) {
	displayChange_block("14", status);
}

function displayChange_page_6(status) {
	displayChange_block("15", status);
}

function displayChange_page_7(status) {
	displayChange_block("16", status);
}

function displayChange_page_8(status) {
	displayChange_block("17", status);
}

function displayChange_page_9(status) {
	displayChange_block("18", status);
}

function displayChange_page_10(status) {
	displayChange_block("19", status);
}

function displayChange_page_11(status) {
	displayChange_block("20", status);
}

function displayChange_page_12(status) {
	displayChange_block("21", status);
}

function displayChange_page_13(status) {
	displayChange_block("22", status);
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
	if ("17" == block) {
		displayChange_block_17(status);
	}
	if ("18" == block) {
		displayChange_block_18(status);
	}
	if ("19" == block) {
		displayChange_block_19(status);
	}
	if ("20" == block) {
		displayChange_block_20(status);
	}
	if ("21" == block) {
		displayChange_block_21(status);
	}
	if ("22" == block) {
		displayChange_block_22(status);
	}
}

function displayChange_block_0(status) {
	displayChange_field("fecha", "", status);
	displayChange_field("tipo_articulo", "", status);
	displayChange_field("unidad", "", status);
	displayChange_field("estado", "", status);
	displayChange_field("fecha_compra", "", status);
	displayChange_field("ultimo_costo", "", status);
	displayChange_field("kit_inventario", "", status);
	displayChange_field("es_equivalente", "", status);
	displayChange_field("prioritario", "", status);
	displayChange_field("art_descontinuado", "", status);
	displayChange_field("cant_tmp", "", status);
	displayChange_field("ultima_ref", "", status);
}

function displayChange_block_1(status) {
	displayChange_field("referencia_anter", "", status);
	displayChange_field("nombre", "", status);
	displayChange_field("codigo_bar", "", status);
	displayChange_field("parte_numero", "", status);
}

function displayChange_block_2(status) {
	displayChange_field("categoria", "", status);
	displayChange_field("subgrupo", "", status);
	displayChange_field("marca", "", status);
	displayChange_field("ano_modelo", "", status);
}

function displayChange_block_3(status) {
	displayChange_field("grupo", "", status);
	displayChange_field("inc_valor", "", status);
	displayChange_field("inc_porcentaje", "", status);
	displayChange_field("sobretasa", "", status);
}

function displayChange_block_4(status) {
	displayChange_field("color", "", status);
	displayChange_field("tipo_atributo", "", status);
	displayChange_field("garantia", "", status);
	displayChange_field("peso", "", status);
	displayChange_field("talla", "", status);
}

function displayChange_block_5(status) {
	displayChange_field("cacteristicas", "", status);
	displayChange_field("caracteristica_cotizacion", "", status);
	displayChange_field("pagina", "", status);
	displayChange_field("video", "", status);
	displayChange_field("uti_gen", "", status);
	displayChange_field("centrocost", "", status);
}

function displayChange_block_6(status) {
	displayChange_field("kit_det", "", status);
}

function displayChange_block_7(status) {
	displayChange_field("lista_venta", "", status);
}

function displayChange_block_8(status) {
	displayChange_field("listavta2", "", status);
}

function displayChange_block_9(status) {
	displayChange_field("listvta3", "", status);
}

function displayChange_block_10(status) {
	displayChange_field("listvta4", "", status);
}

function displayChange_block_11(status) {
	displayChange_field("listvta5", "", status);
}

function displayChange_block_12(status) {
	displayChange_field("list", "", status);
}

function displayChange_block_13(status) {
	displayChange_field("provee", "", status);
}

function displayChange_block_14(status) {
	displayChange_field("equiv", "", status);
}

function displayChange_block_15(status) {
	displayChange_field("presen", "", status);
}

function displayChange_block_16(status) {
	displayChange_field("modelos", "", status);
}

function displayChange_block_17(status) {
	displayChange_field("rangos", "", status);
}

function displayChange_block_18(status) {
	displayChange_field("stock", "", status);
}

function displayChange_block_19(status) {
	displayChange_field("lote", "", status);
}

function displayChange_block_20(status) {
	displayChange_field("foto1", "", status);
}

function displayChange_block_21(status) {
	displayChange_field("et", "", status);
}

function displayChange_block_22(status) {
	displayChange_field("vehic", "", status);
}

function displayChange_row(row, status) {
	displayChange_field_fecha(row, status);
	displayChange_field_tipo_articulo(row, status);
	displayChange_field_unidad(row, status);
	displayChange_field_estado(row, status);
	displayChange_field_fecha_compra(row, status);
	displayChange_field_ultimo_costo(row, status);
	displayChange_field_kit_inventario(row, status);
	displayChange_field_es_equivalente(row, status);
	displayChange_field_prioritario(row, status);
	displayChange_field_art_descontinuado(row, status);
	displayChange_field_cant_tmp(row, status);
	displayChange_field_ultima_ref(row, status);
	displayChange_field_referencia_anter(row, status);
	displayChange_field_nombre(row, status);
	displayChange_field_codigo_bar(row, status);
	displayChange_field_parte_numero(row, status);
	displayChange_field_categoria(row, status);
	displayChange_field_subgrupo(row, status);
	displayChange_field_marca(row, status);
	displayChange_field_ano_modelo(row, status);
	displayChange_field_grupo(row, status);
	displayChange_field_inc_valor(row, status);
	displayChange_field_inc_porcentaje(row, status);
	displayChange_field_sobretasa(row, status);
	displayChange_field_color(row, status);
	displayChange_field_tipo_atributo(row, status);
	displayChange_field_garantia(row, status);
	displayChange_field_peso(row, status);
	displayChange_field_talla(row, status);
	displayChange_field_cacteristicas(row, status);
	displayChange_field_caracteristica_cotizacion(row, status);
	displayChange_field_pagina(row, status);
	displayChange_field_video(row, status);
	displayChange_field_uti_gen(row, status);
	displayChange_field_centrocost(row, status);
	displayChange_field_kit_det(row, status);
	displayChange_field_lista_venta(row, status);
	displayChange_field_listavta2(row, status);
	displayChange_field_listvta3(row, status);
	displayChange_field_listvta4(row, status);
	displayChange_field_listvta5(row, status);
	displayChange_field_list(row, status);
	displayChange_field_provee(row, status);
	displayChange_field_equiv(row, status);
	displayChange_field_presen(row, status);
	displayChange_field_modelos(row, status);
	displayChange_field_rangos(row, status);
	displayChange_field_stock(row, status);
	displayChange_field_lote(row, status);
	displayChange_field_foto1(row, status);
	displayChange_field_et(row, status);
	displayChange_field_vehic(row, status);
}

function displayChange_field(field, row, status) {
	if ("fecha" == field) {
		displayChange_field_fecha(row, status);
	}
	if ("tipo_articulo" == field) {
		displayChange_field_tipo_articulo(row, status);
	}
	if ("unidad" == field) {
		displayChange_field_unidad(row, status);
	}
	if ("estado" == field) {
		displayChange_field_estado(row, status);
	}
	if ("fecha_compra" == field) {
		displayChange_field_fecha_compra(row, status);
	}
	if ("ultimo_costo" == field) {
		displayChange_field_ultimo_costo(row, status);
	}
	if ("kit_inventario" == field) {
		displayChange_field_kit_inventario(row, status);
	}
	if ("es_equivalente" == field) {
		displayChange_field_es_equivalente(row, status);
	}
	if ("prioritario" == field) {
		displayChange_field_prioritario(row, status);
	}
	if ("art_descontinuado" == field) {
		displayChange_field_art_descontinuado(row, status);
	}
	if ("cant_tmp" == field) {
		displayChange_field_cant_tmp(row, status);
	}
	if ("ultima_ref" == field) {
		displayChange_field_ultima_ref(row, status);
	}
	if ("referencia_anter" == field) {
		displayChange_field_referencia_anter(row, status);
	}
	if ("nombre" == field) {
		displayChange_field_nombre(row, status);
	}
	if ("codigo_bar" == field) {
		displayChange_field_codigo_bar(row, status);
	}
	if ("parte_numero" == field) {
		displayChange_field_parte_numero(row, status);
	}
	if ("categoria" == field) {
		displayChange_field_categoria(row, status);
	}
	if ("subgrupo" == field) {
		displayChange_field_subgrupo(row, status);
	}
	if ("marca" == field) {
		displayChange_field_marca(row, status);
	}
	if ("ano_modelo" == field) {
		displayChange_field_ano_modelo(row, status);
	}
	if ("grupo" == field) {
		displayChange_field_grupo(row, status);
	}
	if ("inc_valor" == field) {
		displayChange_field_inc_valor(row, status);
	}
	if ("inc_porcentaje" == field) {
		displayChange_field_inc_porcentaje(row, status);
	}
	if ("sobretasa" == field) {
		displayChange_field_sobretasa(row, status);
	}
	if ("color" == field) {
		displayChange_field_color(row, status);
	}
	if ("tipo_atributo" == field) {
		displayChange_field_tipo_atributo(row, status);
	}
	if ("garantia" == field) {
		displayChange_field_garantia(row, status);
	}
	if ("peso" == field) {
		displayChange_field_peso(row, status);
	}
	if ("talla" == field) {
		displayChange_field_talla(row, status);
	}
	if ("cacteristicas" == field) {
		displayChange_field_cacteristicas(row, status);
	}
	if ("caracteristica_cotizacion" == field) {
		displayChange_field_caracteristica_cotizacion(row, status);
	}
	if ("pagina" == field) {
		displayChange_field_pagina(row, status);
	}
	if ("video" == field) {
		displayChange_field_video(row, status);
	}
	if ("uti_gen" == field) {
		displayChange_field_uti_gen(row, status);
	}
	if ("centrocost" == field) {
		displayChange_field_centrocost(row, status);
	}
	if ("kit_det" == field) {
		displayChange_field_kit_det(row, status);
	}
	if ("lista_venta" == field) {
		displayChange_field_lista_venta(row, status);
	}
	if ("listavta2" == field) {
		displayChange_field_listavta2(row, status);
	}
	if ("listvta3" == field) {
		displayChange_field_listvta3(row, status);
	}
	if ("listvta4" == field) {
		displayChange_field_listvta4(row, status);
	}
	if ("listvta5" == field) {
		displayChange_field_listvta5(row, status);
	}
	if ("list" == field) {
		displayChange_field_list(row, status);
	}
	if ("provee" == field) {
		displayChange_field_provee(row, status);
	}
	if ("equiv" == field) {
		displayChange_field_equiv(row, status);
	}
	if ("presen" == field) {
		displayChange_field_presen(row, status);
	}
	if ("modelos" == field) {
		displayChange_field_modelos(row, status);
	}
	if ("rangos" == field) {
		displayChange_field_rangos(row, status);
	}
	if ("stock" == field) {
		displayChange_field_stock(row, status);
	}
	if ("lote" == field) {
		displayChange_field_lote(row, status);
	}
	if ("foto1" == field) {
		displayChange_field_foto1(row, status);
	}
	if ("et" == field) {
		displayChange_field_et(row, status);
	}
	if ("vehic" == field) {
		displayChange_field_vehic(row, status);
	}
}

function displayChange_field_fecha(row, status) {
}

function displayChange_field_tipo_articulo(row, status) {
}

function displayChange_field_unidad(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_unidad__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_unidad" + row).select2("destroy");
		}
		scJQSelect2Add(row, "unidad");
	}
}

function displayChange_field_estado(row, status) {
}

function displayChange_field_fecha_compra(row, status) {
}

function displayChange_field_ultimo_costo(row, status) {
}

function displayChange_field_kit_inventario(row, status) {
}

function displayChange_field_es_equivalente(row, status) {
}

function displayChange_field_prioritario(row, status) {
}

function displayChange_field_art_descontinuado(row, status) {
}

function displayChange_field_cant_tmp(row, status) {
}

function displayChange_field_ultima_ref(row, status) {
}

function displayChange_field_referencia_anter(row, status) {
}

function displayChange_field_nombre(row, status) {
}

function displayChange_field_codigo_bar(row, status) {
}

function displayChange_field_parte_numero(row, status) {
}

function displayChange_field_categoria(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_categoria__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_categoria" + row).select2("destroy");
		}
		scJQSelect2Add(row, "categoria");
	}
}

function displayChange_field_subgrupo(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_subgrupo__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_subgrupo" + row).select2("destroy");
		}
		scJQSelect2Add(row, "subgrupo");
	}
}

function displayChange_field_marca(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_marca__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_marca" + row).select2("destroy");
		}
		scJQSelect2Add(row, "marca");
	}
}

function displayChange_field_ano_modelo(row, status) {
}

function displayChange_field_grupo(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_grupo__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_grupo" + row).select2("destroy");
		}
		scJQSelect2Add(row, "grupo");
	}
}

function displayChange_field_inc_valor(row, status) {
}

function displayChange_field_inc_porcentaje(row, status) {
}

function displayChange_field_sobretasa(row, status) {
}

function displayChange_field_color(row, status) {
}

function displayChange_field_tipo_atributo(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_tipo_atributo__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_tipo_atributo" + row).select2("destroy");
		}
		scJQSelect2Add(row, "tipo_atributo");
	}
}

function displayChange_field_garantia(row, status) {
}

function displayChange_field_peso(row, status) {
}

function displayChange_field_talla(row, status) {
}

function displayChange_field_cacteristicas(row, status) {
}

function displayChange_field_caracteristica_cotizacion(row, status) {
}

function displayChange_field_pagina(row, status) {
}

function displayChange_field_video(row, status) {
}

function displayChange_field_uti_gen(row, status) {
}

function displayChange_field_centrocost(row, status) {
}

function displayChange_field_kit_det(row, status) {
	if ("on" == status && typeof $("#nmsc_iframe_liga_form_kit_det_articulo")[0].contentWindow.scRecreateSelect2 === "function") {
		$("#nmsc_iframe_liga_form_kit_det_articulo")[0].contentWindow.scRecreateSelect2();
	}
}

function displayChange_field_lista_venta(row, status) {
	if ("on" == status && typeof $("#nmsc_iframe_liga_form_lista_precios_venta")[0].contentWindow.scRecreateSelect2 === "function") {
		$("#nmsc_iframe_liga_form_lista_precios_venta")[0].contentWindow.scRecreateSelect2();
	}
}

function displayChange_field_listavta2(row, status) {
	if ("on" == status && typeof $("#nmsc_iframe_liga_form_lista_precios_venta_2")[0].contentWindow.scRecreateSelect2 === "function") {
		$("#nmsc_iframe_liga_form_lista_precios_venta_2")[0].contentWindow.scRecreateSelect2();
	}
}

function displayChange_field_listvta3(row, status) {
	if ("on" == status && typeof $("#nmsc_iframe_liga_form_lista_precios_venta_3")[0].contentWindow.scRecreateSelect2 === "function") {
		$("#nmsc_iframe_liga_form_lista_precios_venta_3")[0].contentWindow.scRecreateSelect2();
	}
}

function displayChange_field_listvta4(row, status) {
	if ("on" == status && typeof $("#nmsc_iframe_liga_form_lista_precios_venta_4")[0].contentWindow.scRecreateSelect2 === "function") {
		$("#nmsc_iframe_liga_form_lista_precios_venta_4")[0].contentWindow.scRecreateSelect2();
	}
}

function displayChange_field_listvta5(row, status) {
	if ("on" == status && typeof $("#nmsc_iframe_liga_form_lista_precios_venta_5")[0].contentWindow.scRecreateSelect2 === "function") {
		$("#nmsc_iframe_liga_form_lista_precios_venta_5")[0].contentWindow.scRecreateSelect2();
	}
}

function displayChange_field_list(row, status) {
	if ("on" == status && typeof $("#nmsc_iframe_liga_form_lista_precios_x_art")[0].contentWindow.scRecreateSelect2 === "function") {
		$("#nmsc_iframe_liga_form_lista_precios_x_art")[0].contentWindow.scRecreateSelect2();
	}
}

function displayChange_field_provee(row, status) {
	if ("on" == status && typeof $("#nmsc_iframe_liga_form_articuloprov")[0].contentWindow.scRecreateSelect2 === "function") {
		$("#nmsc_iframe_liga_form_articuloprov")[0].contentWindow.scRecreateSelect2();
	}
}

function displayChange_field_equiv(row, status) {
	if ("on" == status && typeof $("#nmsc_iframe_liga_form_articulo_equivalente")[0].contentWindow.scRecreateSelect2 === "function") {
		$("#nmsc_iframe_liga_form_articulo_equivalente")[0].contentWindow.scRecreateSelect2();
	}
}

function displayChange_field_presen(row, status) {
	if ("on" == status && typeof $("#nmsc_iframe_liga_form_articulo_presenta")[0].contentWindow.scRecreateSelect2 === "function") {
		$("#nmsc_iframe_liga_form_articulo_presenta")[0].contentWindow.scRecreateSelect2();
	}
}

function displayChange_field_modelos(row, status) {
}

function displayChange_field_rangos(row, status) {
	if ("on" == status && typeof $("#nmsc_iframe_liga_form_rangos_dscto_articulo")[0].contentWindow.scRecreateSelect2 === "function") {
		$("#nmsc_iframe_liga_form_rangos_dscto_articulo")[0].contentWindow.scRecreateSelect2();
	}
}

function displayChange_field_stock(row, status) {
	if ("on" == status && typeof $("#nmsc_iframe_liga_form_articulo_stock")[0].contentWindow.scRecreateSelect2 === "function") {
		$("#nmsc_iframe_liga_form_articulo_stock")[0].contentWindow.scRecreateSelect2();
	}
}

function displayChange_field_lote(row, status) {
	if ("on" == status && typeof $("#nmsc_iframe_liga_form_exist_lote_consolidado")[0].contentWindow.scRecreateSelect2 === "function") {
		$("#nmsc_iframe_liga_form_exist_lote_consolidado")[0].contentWindow.scRecreateSelect2();
	}
}

function displayChange_field_foto1(row, status) {
}

function displayChange_field_et(row, status) {
	if ("on" == status && typeof $("#nmsc_iframe_liga_form_etiquetas")[0].contentWindow.scRecreateSelect2 === "function") {
		$("#nmsc_iframe_liga_form_etiquetas")[0].contentWindow.scRecreateSelect2();
	}
}

function displayChange_field_vehic(row, status) {
	if ("on" == status && typeof $("#nmsc_iframe_liga_form_articulo_vehiculo")[0].contentWindow.scRecreateSelect2 === "function") {
		$("#nmsc_iframe_liga_form_articulo_vehiculo")[0].contentWindow.scRecreateSelect2();
	}
}

function scRecreateSelect2() {
	displayChange_field_unidad("all", "on");
	displayChange_field_categoria("all", "on");
	displayChange_field_subgrupo("all", "on");
	displayChange_field_marca("all", "on");
	displayChange_field_grupo("all", "on");
	displayChange_field_tipo_atributo("all", "on");
}
function scResetPagesDisplay() {
	$(".sc-form-page").show();
}

function scHidePage(pageNo) {
	$("#id_form_articulo_form" + pageNo).hide();
}

function scCheckNoPageSelected() {
	if (!$(".sc-form-page").filter(".scTabActive").filter(":visible").length) {
		var inactiveTabs = $(".sc-form-page").filter(".scTabInactive").filter(":visible");
		if (inactiveTabs.length) {
			var tabNo = $(inactiveTabs[0]).attr("id").substr(21);
		}
	}
}
var sc_jq_calendar_value = {};

function scJQCalendarAdd(iSeqRow) {
  $("#id_sc_field_fecha" + iSeqRow).datepicker({
    beforeShow: function(input, inst) {
      var $oField = $(this),
          aParts  = $oField.val().split(" "),
          sTime   = "";
      sc_jq_calendar_value["#id_sc_field_fecha" + iSeqRow] = $oField.val();
    },
    onClose: function(dateText, inst) {
      do_ajax_form_articulo_validate_fecha(iSeqRow);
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
    dateFormat: "<?php echo $this->jqueryCalendarDtFormat("" . str_replace(array('/', 'aaaa', $_SESSION['scriptcase']['reg_conf']['date_sep']), array('', 'yyyy', ''), $this->field_config['fecha']['date_format']) . "", "" . $_SESSION['scriptcase']['reg_conf']['date_sep'] . ""); ?>",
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

function scJQSpinAdd(iSeqRow) {
  $("#id_sc_field_garantia" + iSeqRow).spinner({
    max: 100,
    min: 0,
    step: 1,
    page: 5,
    change: function(event, ui) {
      $(this).trigger("change");
    },
    stop: function(event, ui) {
      $(this).trigger("change");
    }
  });
} // scJQSpinAdd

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
                         $(t).html("<a href=\"javascript:nm_mostra_doc('0', '"+rs2+"', 'form_articulo')\">"+$('#id_read_on_'+field+iSeqRow).text()+"</a>");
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
});<?php

if (isset($GLOBALS['erro_incl']) && 1 == $GLOBALS['erro_incl'] && isset($this->ul_info_foto1) && '' != $this->ul_info_foto1)
{
    $aTmpUploads = explode('@scl@', $this->ul_info_foto1);
?>
var scUploadCount_foto1 = <?php echo sizeof($aTmpUploads); ?>;
var scUploadQueue_foto1 = new Array("<?php echo implode('", "', $aTmpUploads); ?>");
<?php
}
else
{
?>
var scUploadCount_foto1 = 0;
var scUploadQueue_foto1 = new Array();
<?php
}

?>
var scUploadFiles_foto1 = 0;
<?php

if (isset($GLOBALS['erro_incl']) && 1 == $GLOBALS['erro_incl'] && isset($this->ul_info_ficha) && '' != $this->ul_info_ficha)
{
    $aTmpUploads = explode('@scl@', $this->ul_info_ficha);
?>
var scUploadCount_ficha = <?php echo sizeof($aTmpUploads); ?>;
var scUploadQueue_ficha = new Array("<?php echo implode('", "', $aTmpUploads); ?>");
<?php
}
else
{
?>
var scUploadCount_ficha = 0;
var scUploadQueue_ficha = new Array();
<?php
}

?>
var scUploadFiles_ficha = 0;
var scFileQ_foto1 = [];
var scFileQ_ficha = [];
function scJQMultiUploadAdd(iSeqRow) {
  $("#id_sc_field_foto1" + iSeqRow).fileupload({
    datatype: "json",
    url: "form_articulo_ul_save.php",
    dropZone: $("#id_sc_dragdrop_foto1" + iSeqRow),
    formData: function() {
      return [
        {name: 'param_field', value: 'foto1'},
        {name: 'param_seq', value: '<?php echo $this->Ini->sc_page; ?>'},
        {name: 'upload_file_row', value: iSeqRow}
      ];
    },
    add: function (e, data) {
      var $elemSubmit, $divUpload, htmlUpload;
      $elemSubmit = $("#id_sc_submit_foto1" + iSeqRow);
      if (!$elemSubmit.hasClass("sc_upload_submit")) {
        $elemSubmit.click(function () {
          data.submit();
        }).add("sc_upload_submit");
      }
      $divUpload = $("#id_sc_upload_todo_foto1" + iSeqRow);
      $.each(data.files, function (index, file) {
        var tableUploadId = 'id_sc_file_foto1_' + scUploadFiles_foto1;
        scFileQ_foto1.push(file.name);
        htmlUpload = $("<table id='" + tableUploadId + "' style='border-collapse: collapse; border-width: 0'><tr><td style='padding: 0'><img src='" + sc_img_mupload_pending + "' style='border-width: 0' title='<?php echo $this->Ini->Nm_lang['lang_upload_pending'] ?>' /></td><td class='sc_ui_mu_status_foto1' style='padding: 1px 5px 1px 2px; white-space: nowrap'>" + file.name + " <a href='javascript:scJQMultiUploadRemove_foto1(\"" + tableUploadId + "\", \"" + file.name + "\")'><img src='<?php echo $this->Ini->path_icones ?>/scriptcase__NM__trash.gif' style='border-width: 0; vertical-align: middle'></a></td></table>");
        $divUpload.append(htmlUpload);
        scUploadFiles_foto1++;
      });
      sc_mupload_ok = false;
      scJQMultiFixStatus("foto1");
    },
    send: function (e, data) {
      if (scFileQ_foto1.includes(data.files[0].name)) {
        scFileQ_foto1.splice(scFileQ_foto1.indexOf(data.files[0].name), 1);
      } else {
        e.preventDefault();
      }
    },
    progressall: function (e, data) {
      var loader, progress;
      if (data.lengthComputable && window.FormData !== undefined) {
        loader = $("#id_img_loader_foto1" + iSeqRow);
        progress = parseInt(data.loaded / data.total * 100, 10);
        loader.show().find("div").css("width", progress + "%");
      }
      else {
        loader = $("#id_ajax_loader_foto1" + iSeqRow);
        loader.show();
      }
    },
    done: function(e, data) {
      var i, fileData, respData, respPos, respMsg, $loader, $elemSubmit, $divUploadTodo, $divUploadDone, oTemp;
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
        $loader = $("#id_img_loader_foto1" + iSeqRow);
        $loader.hide();
      }
      else
      {
        $loader = $("#id_ajax_loader_foto1" + iSeqRow);
        $loader.hide();
      }
      if (null == fileData) {
        if ("" != respMsg) {
          oTemp = {"htmOutput" : "<?php echo $this->Ini->Nm_lang['lang_errm_upld_admn']; ?>"};
          scAjaxShowDebug(oTemp);
        }
        return;
      }
      if (fileData[0].error && "" != fileData[0].error) {
        var uploadErrorMessage = fileData[0].error;
        oResp = {};
        if ("acceptFileTypes" == fileData[0].error) {
          uploadErrorMessage = "<?php echo $this->form_encode_input($this->Ini->Nm_lang['lang_errm_file_invl']) ?>";
        }
        else if ("maxFileSize" == fileData[0].error) {
          uploadErrorMessage = "<?php echo $this->form_encode_input($this->Ini->Nm_lang['lang_errm_file_size']) ?>";
        }
        else if ("emptyFile" == fileData[0].error) {
          uploadErrorMessage = "<?php echo $this->form_encode_input($this->Ini->Nm_lang['lang_errm_file_empty']) ?>";
        }
        scAjaxShowErrorDisplay("table", uploadErrorMessage);
        return;
      }
      $elemSubmit = $("#id_sc_submit_foto1" + iSeqRow);
      $elemSubmit.unbind("click").removeClass("sc_upload_submit");
      $divUploadTodo = $("#id_sc_upload_todo_foto1" + iSeqRow);
      $divUploadTodo.html("");
      $divUploadDone = $("#id_sc_upload_done_foto1" + iSeqRow);
      for (i = 0; i < fileData.length; i++) {
        scUploadCount_foto1++;
        scUploadQueue_foto1.push("add@sci@" + fileData[i].name_prot + "@sci@" + fileData[i].sc_random_prot + "@sci@" + scUploadCount_foto1);
        $divUploadDone.html($divUploadDone.html() + "<table id='id_sc_fileok_foto1_" + scUploadCount_foto1 + "' style='border-collapse: collapse; border-width: 0'><tr><td style='padding: 0'><img src='" + sc_img_mupload_finished + "' style='border-width: 0' title='<?php echo $this->Ini->Nm_lang['lang_upload_completed'] ?>' /></td><td class='sc_ui_mu_status_foto1' style='padding: 1px 5px 1px 2px; white-space: nowrap'>" + fileData[i].name + "&nbsp;<a href='javascript:scJQMultiUploadCancel_foto1(" + scUploadCount_foto1 + ")'><img src='<?php echo $this->Ini->path_icones ?>/scriptcase__NM__trash.gif' style='border-width: 0; vertical-align: middle'></a></td></tr></table>");
      }
      sc_mupload_ok = true;
      scJQMultiFixStatus("foto1");
    }
  });

  $("#id_sc_field_ficha" + iSeqRow).fileupload({
    datatype: "json",
    url: "form_articulo_ul_save.php",
    dropZone: $("#id_sc_dragdrop_ficha" + iSeqRow),
    formData: function() {
      return [
        {name: 'param_field', value: 'ficha'},
        {name: 'param_seq', value: '<?php echo $this->Ini->sc_page; ?>'},
        {name: 'upload_file_row', value: iSeqRow}
      ];
    },
    add: function (e, data) {
      var $elemSubmit, $divUpload, htmlUpload;
      $elemSubmit = $("#id_sc_submit_ficha" + iSeqRow);
      if (!$elemSubmit.hasClass("sc_upload_submit")) {
        $elemSubmit.click(function () {
          data.submit();
        }).add("sc_upload_submit");
      }
      $divUpload = $("#id_sc_upload_todo_ficha" + iSeqRow);
      $.each(data.files, function (index, file) {
        var tableUploadId = 'id_sc_file_ficha_' + scUploadFiles_ficha;
        scFileQ_ficha.push(file.name);
        htmlUpload = $("<table id='" + tableUploadId + "' style='border-collapse: collapse; border-width: 0'><tr><td class='sc_ui_mu_status_ficha' style='padding: 1px 5px 1px 2px; white-space: nowrap'>" + file.name + " <a href='javascript:scJQMultiUploadRemove_ficha(\"" + tableUploadId + "\", \"" + file.name + "\")'><img src='<?php echo $this->Ini->path_icones ?>/scriptcase__NM__trash.gif' style='border-width: 0; vertical-align: middle'></a></td><td style='padding: 1px 5px'><?php echo $this->Ini->Nm_lang['lang_errm_mu_pending'] ?></td></table>");
        $divUpload.append(htmlUpload);
        scUploadFiles_ficha++;
      });
      sc_mupload_ok = false;
      scJQMultiFixStatus("ficha");
    },
    send: function (e, data) {
      if (scFileQ_ficha.includes(data.files[0].name)) {
        scFileQ_ficha.splice(scFileQ_ficha.indexOf(data.files[0].name), 1);
      } else {
        e.preventDefault();
      }
    },
    progressall: function (e, data) {
      var loader, progress;
      if (data.lengthComputable && window.FormData !== undefined) {
        loader = $("#id_img_loader_ficha" + iSeqRow);
        progress = parseInt(data.loaded / data.total * 100, 10);
        loader.show().find("div").css("width", progress + "%");
      }
      else {
        loader = $("#id_ajax_loader_ficha" + iSeqRow);
        loader.show();
      }
    },
    done: function(e, data) {
      var i, fileData, respData, respPos, respMsg, $loader, $elemSubmit, $divUploadTodo, $divUploadDone, oTemp;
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
        $loader = $("#id_img_loader_ficha" + iSeqRow);
        $loader.hide();
      }
      else
      {
        $loader = $("#id_ajax_loader_ficha" + iSeqRow);
        $loader.hide();
      }
      if (null == fileData) {
        if ("" != respMsg) {
          oTemp = {"htmOutput" : "<?php echo $this->Ini->Nm_lang['lang_errm_upld_admn']; ?>"};
          scAjaxShowDebug(oTemp);
        }
        return;
      }
      if (fileData[0].error && "" != fileData[0].error) {
        var uploadErrorMessage = fileData[0].error;
        oResp = {};
        if ("acceptFileTypes" == fileData[0].error) {
          uploadErrorMessage = "<?php echo $this->form_encode_input($this->Ini->Nm_lang['lang_errm_file_invl']) ?>";
        }
        else if ("maxFileSize" == fileData[0].error) {
          uploadErrorMessage = "<?php echo $this->form_encode_input($this->Ini->Nm_lang['lang_errm_file_size']) ?>";
        }
        else if ("emptyFile" == fileData[0].error) {
          uploadErrorMessage = "<?php echo $this->form_encode_input($this->Ini->Nm_lang['lang_errm_file_empty']) ?>";
        }
        scAjaxShowErrorDisplay("table", uploadErrorMessage);
        return;
      }
      $elemSubmit = $("#id_sc_submit_ficha" + iSeqRow);
      $elemSubmit.unbind("click").removeClass("sc_upload_submit");
      $divUploadTodo = $("#id_sc_upload_todo_ficha" + iSeqRow);
      $divUploadTodo.html("");
      $divUploadDone = $("#id_sc_upload_done_ficha" + iSeqRow);
      for (i = 0; i < fileData.length; i++) {
        scUploadCount_ficha++;
        scUploadQueue_ficha.push("add@sci@" + fileData[i].name_prot + "@sci@" + fileData[i].sc_random_prot + "@sci@" + scUploadCount_ficha);
        $divUploadDone.html($divUploadDone.html() + "<table id='id_sc_fileok_ficha_" + scUploadCount_ficha + "' style='border-collapse: collapse; border-width: 0'><tr><td class='sc_ui_mu_status_ficha' style='padding: 1px 5px 1px 2px; white-space: nowrap'>" + fileData[i].name + "&nbsp;<a href='javascript:scJQMultiUploadCancel_ficha(" + scUploadCount_ficha + ")'><img src='<?php echo $this->Ini->path_icones ?>/scriptcase__NM__trash.gif' style='border-width: 0; vertical-align: middle'></a></td><td style='padding: 1px 5px'><?php echo $this->Ini->Nm_lang['lang_errm_mu_complete'] ?></td></tr></table>");
      }
      sc_mupload_ok = true;
      scJQMultiFixStatus("ficha");
    }
  });

} // scJQMultiUploadAdd

function scJQMultiFixStatus(fieldName) {
  var i, maxWidth = 0, $itemList;
  $itemList = $(".sc_ui_mu_status_" + fieldName);
  for (i = 0; i < $itemList.length; i++) {
    maxWidth = Math.max(maxWidth, $($itemList[i]).width());
  }
  if (0 < maxWidth) {
    $itemList.css("width", maxWidth + "px");
  }
} // scJQMultiFixStatus

function scJQMultiUploadPrepare_foto1() {
  var i, $delItems = $(".id_mu_chkbx_foto1:checked");
  for (i = 0; i < $delItems.length; i++) {
    scUploadCount_foto1++;
    scUploadQueue_foto1.push("del@sci@" + $($delItems[i]).val() + "@sci@@sci@" + scUploadCount_foto1);
  }
  return scUploadQueue_foto1.join("@scl@");
} // scJQMultiUploadPrepare_foto1

function scJQMultiUploadCancel_foto1(itemIndex) {
  var i, ulInfo;
  for (i = 0; i < scUploadQueue_foto1.length; i++) {
    ulInfo = scUploadQueue_foto1[i].split("@sci@");
    if (ulInfo[3] == itemIndex) {
      scUploadQueue_foto1.splice(i, 1);
      $("#id_sc_fileok_foto1_" + itemIndex).hide();
    }
  }
} // scJQMultiUploadCancel_foto1

function scJQMultiUploadRemove_foto1(tableRow, fileName) {
  if (scFileQ_foto1.includes(fileName)) {
    scFileQ_foto1.splice(scFileQ_foto1.indexOf(fileName), 1);
  }
  $("#" + tableRow).remove();
} // scJQMultiUploadRemove_foto1

function scJQMultiUploadPrepare_ficha() {
  var i, $delItems = $(".id_mu_chkbx_ficha:checked");
  for (i = 0; i < $delItems.length; i++) {
    scUploadCount_ficha++;
    scUploadQueue_ficha.push("del@sci@" + $($delItems[i]).val() + "@sci@@sci@" + scUploadCount_ficha);
  }
  return scUploadQueue_ficha.join("@scl@");
} // scJQMultiUploadPrepare_ficha

function scJQMultiUploadCancel_ficha(itemIndex) {
  var i, ulInfo;
  for (i = 0; i < scUploadQueue_ficha.length; i++) {
    ulInfo = scUploadQueue_ficha[i].split("@sci@");
    if (ulInfo[3] == itemIndex) {
      scUploadQueue_ficha.splice(i, 1);
      $("#id_sc_fileok_ficha_" + itemIndex).hide();
    }
  }
} // scJQMultiUploadCancel_ficha

function scJQMultiUploadRemove_ficha(tableRow, fileName) {
  if (scFileQ_ficha.includes(fileName)) {
    scFileQ_ficha.splice(scFileQ_ficha.indexOf(fileName), 1);
  }
  $("#" + tableRow).remove();
} // scJQMultiUploadRemove_ficha

function scJQSelect2Add(seqRow, specificField) {
  if (null == specificField || "unidad" == specificField) {
    scJQSelect2Add_unidad(seqRow);
  }
  if (null == specificField || "categoria" == specificField) {
    scJQSelect2Add_categoria(seqRow);
  }
  if (null == specificField || "subgrupo" == specificField) {
    scJQSelect2Add_subgrupo(seqRow);
  }
  if (null == specificField || "marca" == specificField) {
    scJQSelect2Add_marca(seqRow);
  }
  if (null == specificField || "grupo" == specificField) {
    scJQSelect2Add_grupo(seqRow);
  }
  if (null == specificField || "tipo_atributo" == specificField) {
    scJQSelect2Add_tipo_atributo(seqRow);
  }
  if (null == specificField || "modelo" == specificField) {
    scJQSelect2Add_modelo(seqRow);
  }
  if (null == specificField || "conversion_id" == specificField) {
    scJQSelect2Add_conversion_id(seqRow);
  }
} // scJQSelect2Add

function scJQSelect2Add_unidad(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_unidad_obj" : "#id_sc_field_unidad" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_unidad_obj',
      dropdownCssClass: 'css_unidad_obj',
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

function scJQSelect2Add_categoria(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_categoria_obj" : "#id_sc_field_categoria" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_categoria_obj',
      dropdownCssClass: 'css_categoria_obj',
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

function scJQSelect2Add_subgrupo(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_subgrupo_obj" : "#id_sc_field_subgrupo" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_subgrupo_obj',
      dropdownCssClass: 'css_subgrupo_obj',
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

function scJQSelect2Add_marca(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_marca_obj" : "#id_sc_field_marca" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_marca_obj',
      dropdownCssClass: 'css_marca_obj',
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

function scJQSelect2Add_grupo(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_grupo_obj" : "#id_sc_field_grupo" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_grupo_obj',
      dropdownCssClass: 'css_grupo_obj',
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

function scJQSelect2Add_tipo_atributo(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_tipo_atributo_obj" : "#id_sc_field_tipo_atributo" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_tipo_atributo_obj',
      dropdownCssClass: 'css_tipo_atributo_obj',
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

function scJQSelect2Add_modelo(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_modelo_obj" : "#id_sc_field_modelo" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_modelo_obj',
      dropdownCssClass: 'css_modelo_obj',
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

function scJQSelect2Add_conversion_id(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_conversion_id_obj" : "#id_sc_field_conversion_id" + seqRow;
  $(elemSelector).select2(
    {
      minimumResultsForSearch: Infinity,
      containerCssClass: 'css_conversion_id_obj',
      dropdownCssClass: 'css_conversion_id_obj',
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
  scJQSpinAdd(iLine);
  scJQPopupAdd(iLine);
  scJQUploadAdd(iLine);
  scJQMultiUploadAdd(iLine);
  scJQSelect2Add(iLine);
  setTimeout(function () { if ('function' == typeof displayChange_field_unidad) { displayChange_field_unidad(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_categoria) { displayChange_field_categoria(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_subgrupo) { displayChange_field_subgrupo(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_marca) { displayChange_field_marca(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_grupo) { displayChange_field_grupo(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_tipo_atributo) { displayChange_field_tipo_atributo(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_modelo) { displayChange_field_modelo(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_conversion_id) { displayChange_field_conversion_id(iLine, "on"); } }, 150);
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

