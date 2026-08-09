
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
      case 'referencia_anter':
      case 'nombre':
      case 'cacteristicas':
      case 'codigo_bar':
      case 'estado':
      case 'grupo':
      case 'categoria':
      case 'subgrupo':
      case 'parte_numero':
      case 'fecha':
      case 'tipo_articulo':
        sc_exib_ocult_pag('gs_form_portafolio_form0');
        break;
      case 'lista_venta':
      case 'listavta2':
      case 'listvta3':
      case 'listvta4':
      case 'listvta5':
        sc_exib_ocult_pag('gs_form_portafolio_form1');
        break;
      case 'list':
        sc_exib_ocult_pag('gs_form_portafolio_form2');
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
  scEventControl_data["referencia_anter" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["nombre" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cacteristicas" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["codigo_bar" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["estado" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["grupo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["categoria" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["subgrupo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["parte_numero" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["fecha" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["tipo_articulo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["lista_venta" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["listavta2" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["listvta3" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["listvta4" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["listvta5" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["list" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
}

function scEventControl_active(iSeqRow) {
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
  if (scEventControl_data["cacteristicas" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cacteristicas" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["codigo_bar" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["codigo_bar" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["estado" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["estado" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["grupo" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["grupo" + iSeqRow]["change"]) {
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
  if (scEventControl_data["parte_numero" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["parte_numero" + iSeqRow]["change"]) {
    return true;
  }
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
  return false;
} // scEventControl_active

function scEventControl_onFocus(oField, iSeq) {
  var fieldId, fieldName;
  fieldId = $(oField).attr("id");
  fieldName = fieldId.substr(12);
  scEventControl_data[fieldName]["blur"] = true;
  if ("referencia_anter" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("grupo" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("categoria" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("subgrupo" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("unidad" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("marca" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("modelo" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("color" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("conversion_id" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("referencia_anter" + iSeq == fieldName) {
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
  $('#id_sc_field_idarticulo' + iSeqRow).bind('change', function() { sc_gs_form_portafolio_idarticulo_onchange(this, iSeqRow) });
  $('#id_sc_field_referencia_anter' + iSeqRow).bind('blur', function() { sc_gs_form_portafolio_referencia_anter_onblur(this, iSeqRow) })
                                              .bind('change', function() { sc_gs_form_portafolio_referencia_anter_onchange(this, iSeqRow) })
                                              .bind('focus', function() { sc_gs_form_portafolio_referencia_anter_onfocus(this, iSeqRow) });
  $('#id_sc_field_codigo_bar' + iSeqRow).bind('blur', function() { sc_gs_form_portafolio_codigo_bar_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_gs_form_portafolio_codigo_bar_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_gs_form_portafolio_codigo_bar_onfocus(this, iSeqRow) });
  $('#id_sc_field_kit_inventario' + iSeqRow).bind('change', function() { sc_gs_form_portafolio_kit_inventario_onchange(this, iSeqRow) });
  $('#id_sc_field_estado' + iSeqRow).bind('blur', function() { sc_gs_form_portafolio_estado_onblur(this, iSeqRow) })
                                    .bind('change', function() { sc_gs_form_portafolio_estado_onchange(this, iSeqRow) })
                                    .bind('focus', function() { sc_gs_form_portafolio_estado_onfocus(this, iSeqRow) });
  $('#id_sc_field_grupo' + iSeqRow).bind('blur', function() { sc_gs_form_portafolio_grupo_onblur(this, iSeqRow) })
                                   .bind('change', function() { sc_gs_form_portafolio_grupo_onchange(this, iSeqRow) })
                                   .bind('focus', function() { sc_gs_form_portafolio_grupo_onfocus(this, iSeqRow) });
  $('#id_sc_field_subgrupo' + iSeqRow).bind('blur', function() { sc_gs_form_portafolio_subgrupo_onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_gs_form_portafolio_subgrupo_onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_gs_form_portafolio_subgrupo_onfocus(this, iSeqRow) });
  $('#id_sc_field_nombre' + iSeqRow).bind('blur', function() { sc_gs_form_portafolio_nombre_onblur(this, iSeqRow) })
                                    .bind('change', function() { sc_gs_form_portafolio_nombre_onchange(this, iSeqRow) })
                                    .bind('focus', function() { sc_gs_form_portafolio_nombre_onfocus(this, iSeqRow) });
  $('#id_sc_field_nomautoman' + iSeqRow).bind('change', function() { sc_gs_form_portafolio_nomautoman_onchange(this, iSeqRow) });
  $('#id_sc_field_unidad' + iSeqRow).bind('change', function() { sc_gs_form_portafolio_unidad_onchange(this, iSeqRow) });
  $('#id_sc_field_marca' + iSeqRow).bind('change', function() { sc_gs_form_portafolio_marca_onchange(this, iSeqRow) });
  $('#id_sc_field_modelo' + iSeqRow).bind('change', function() { sc_gs_form_portafolio_modelo_onchange(this, iSeqRow) });
  $('#id_sc_field_garantia' + iSeqRow).bind('change', function() { sc_gs_form_portafolio_garantia_onchange(this, iSeqRow) });
  $('#id_sc_field_peso' + iSeqRow).bind('change', function() { sc_gs_form_portafolio_peso_onchange(this, iSeqRow) });
  $('#id_sc_field_cantidad' + iSeqRow).bind('change', function() { sc_gs_form_portafolio_cantidad_onchange(this, iSeqRow) });
  $('#id_sc_field_cacteristicas' + iSeqRow).bind('blur', function() { sc_gs_form_portafolio_cacteristicas_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_gs_form_portafolio_cacteristicas_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_gs_form_portafolio_cacteristicas_onfocus(this, iSeqRow) });
  $('#id_sc_field_centrocost' + iSeqRow).bind('change', function() { sc_gs_form_portafolio_centrocost_onchange(this, iSeqRow) });
  $('#id_sc_field_ultimo_costo' + iSeqRow).bind('change', function() { sc_gs_form_portafolio_ultimo_costo_onchange(this, iSeqRow) });
  $('#id_sc_field_pagina' + iSeqRow).bind('change', function() { sc_gs_form_portafolio_pagina_onchange(this, iSeqRow) });
  $('#id_sc_field_parte_numero' + iSeqRow).bind('blur', function() { sc_gs_form_portafolio_parte_numero_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_gs_form_portafolio_parte_numero_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_gs_form_portafolio_parte_numero_onfocus(this, iSeqRow) });
  $('#id_sc_field_mejorprecio' + iSeqRow).bind('change', function() { sc_gs_form_portafolio_mejorprecio_onchange(this, iSeqRow) });
  $('#id_sc_field_prov_mejor' + iSeqRow).bind('change', function() { sc_gs_form_portafolio_prov_mejor_onchange(this, iSeqRow) });
  $('#id_sc_field_fecha' + iSeqRow).bind('blur', function() { sc_gs_form_portafolio_fecha_onblur(this, iSeqRow) })
                                   .bind('change', function() { sc_gs_form_portafolio_fecha_onchange(this, iSeqRow) })
                                   .bind('focus', function() { sc_gs_form_portafolio_fecha_onfocus(this, iSeqRow) });
  $('#id_sc_field_prioritario' + iSeqRow).bind('change', function() { sc_gs_form_portafolio_prioritario_onchange(this, iSeqRow) });
  $('#id_sc_field_video' + iSeqRow).bind('change', function() { sc_gs_form_portafolio_video_onchange(this, iSeqRow) });
  $('#id_sc_field_catalogo' + iSeqRow).bind('change', function() { sc_gs_form_portafolio_catalogo_onchange(this, iSeqRow) });
  $('#id_sc_field_tipo_articulo' + iSeqRow).bind('blur', function() { sc_gs_form_portafolio_tipo_articulo_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_gs_form_portafolio_tipo_articulo_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_gs_form_portafolio_tipo_articulo_onfocus(this, iSeqRow) });
  $('#id_sc_field_tipo_art_restaurante' + iSeqRow).bind('change', function() { sc_gs_form_portafolio_tipo_art_restaurante_onchange(this, iSeqRow) });
  $('#id_sc_field_tipo_grup' + iSeqRow).bind('change', function() { sc_gs_form_portafolio_tipo_grup_onchange(this, iSeqRow) });
  $('#id_sc_field_es_equivalente' + iSeqRow).bind('change', function() { sc_gs_form_portafolio_es_equivalente_onchange(this, iSeqRow) });
  $('#id_sc_field_impuesto_consumo' + iSeqRow).bind('change', function() { sc_gs_form_portafolio_impuesto_consumo_onchange(this, iSeqRow) });
  $('#id_sc_field_talla' + iSeqRow).bind('change', function() { sc_gs_form_portafolio_talla_onchange(this, iSeqRow) });
  $('#id_sc_field_color' + iSeqRow).bind('change', function() { sc_gs_form_portafolio_color_onchange(this, iSeqRow) });
  $('#id_sc_field_aplica_conv' + iSeqRow).bind('change', function() { sc_gs_form_portafolio_aplica_conv_onchange(this, iSeqRow) });
  $('#id_sc_field_conversion_id' + iSeqRow).bind('change', function() { sc_gs_form_portafolio_conversion_id_onchange(this, iSeqRow) });
  $('#id_sc_field_ano_modelo' + iSeqRow).bind('change', function() { sc_gs_form_portafolio_ano_modelo_onchange(this, iSeqRow) });
  $('#id_sc_field_tipo_atributo' + iSeqRow).bind('change', function() { sc_gs_form_portafolio_tipo_atributo_onchange(this, iSeqRow) });
  $('#id_sc_field_diametro_interno' + iSeqRow).bind('change', function() { sc_gs_form_portafolio_diametro_interno_onchange(this, iSeqRow) });
  $('#id_sc_field_diametro_externo' + iSeqRow).bind('change', function() { sc_gs_form_portafolio_diametro_externo_onchange(this, iSeqRow) });
  $('#id_sc_field_espesor' + iSeqRow).bind('change', function() { sc_gs_form_portafolio_espesor_onchange(this, iSeqRow) });
  $('#id_sc_field_largo' + iSeqRow).bind('change', function() { sc_gs_form_portafolio_largo_onchange(this, iSeqRow) });
  $('#id_sc_field_opc_res' + iSeqRow).bind('change', function() { sc_gs_form_portafolio_opc_res_onchange(this, iSeqRow) });
  $('#id_sc_field_menu_res' + iSeqRow).bind('change', function() { sc_gs_form_portafolio_menu_res_onchange(this, iSeqRow) });
  $('#id_sc_field_fecha_compra' + iSeqRow).bind('change', function() { sc_gs_form_portafolio_fecha_compra_onchange(this, iSeqRow) });
  $('#id_sc_field_art_module' + iSeqRow).bind('change', function() { sc_gs_form_portafolio_art_module_onchange(this, iSeqRow) });
  $('#id_sc_field_art_descontinuado' + iSeqRow).bind('change', function() { sc_gs_form_portafolio_art_descontinuado_onchange(this, iSeqRow) });
  $('#id_sc_field_categoria' + iSeqRow).bind('blur', function() { sc_gs_form_portafolio_categoria_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_gs_form_portafolio_categoria_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_gs_form_portafolio_categoria_onfocus(this, iSeqRow) });
  $('#id_sc_field_inc_valor' + iSeqRow).bind('change', function() { sc_gs_form_portafolio_inc_valor_onchange(this, iSeqRow) });
  $('#id_sc_field_inc_porcentaje' + iSeqRow).bind('change', function() { sc_gs_form_portafolio_inc_porcentaje_onchange(this, iSeqRow) });
  $('#id_sc_field_sobretasa' + iSeqRow).bind('change', function() { sc_gs_form_portafolio_sobretasa_onchange(this, iSeqRow) });
  $('#id_sc_field_color_aux' + iSeqRow).bind('change', function() { sc_gs_form_portafolio_color_aux_onchange(this, iSeqRow) });
  $('#id_sc_field_caracteristica_cotizacion' + iSeqRow).bind('change', function() { sc_gs_form_portafolio_caracteristica_cotizacion_onchange(this, iSeqRow) });
  $('#id_sc_field_ficha' + iSeqRow).bind('change', function() { sc_gs_form_portafolio_ficha_onchange(this, iSeqRow) });
  $('#id_sc_field_list' + iSeqRow).bind('blur', function() { sc_gs_form_portafolio_list_onblur(this, iSeqRow) })
                                  .bind('change', function() { sc_gs_form_portafolio_list_onchange(this, iSeqRow) })
                                  .bind('focus', function() { sc_gs_form_portafolio_list_onfocus(this, iSeqRow) });
  $('#id_sc_field_lista_venta' + iSeqRow).bind('blur', function() { sc_gs_form_portafolio_lista_venta_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_gs_form_portafolio_lista_venta_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_gs_form_portafolio_lista_venta_onfocus(this, iSeqRow) });
  $('#id_sc_field_listavta2' + iSeqRow).bind('blur', function() { sc_gs_form_portafolio_listavta2_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_gs_form_portafolio_listavta2_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_gs_form_portafolio_listavta2_onfocus(this, iSeqRow) });
  $('#id_sc_field_listvta3' + iSeqRow).bind('blur', function() { sc_gs_form_portafolio_listvta3_onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_gs_form_portafolio_listvta3_onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_gs_form_portafolio_listvta3_onfocus(this, iSeqRow) });
  $('#id_sc_field_listvta4' + iSeqRow).bind('blur', function() { sc_gs_form_portafolio_listvta4_onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_gs_form_portafolio_listvta4_onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_gs_form_portafolio_listvta4_onfocus(this, iSeqRow) });
  $('#id_sc_field_listvta5' + iSeqRow).bind('blur', function() { sc_gs_form_portafolio_listvta5_onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_gs_form_portafolio_listvta5_onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_gs_form_portafolio_listvta5_onfocus(this, iSeqRow) });
  $('#id_sc_field_ultima_ref' + iSeqRow).bind('change', function() { sc_gs_form_portafolio_ultima_ref_onchange(this, iSeqRow) });
  $('.sc-ui-checkbox-estado' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-checkbox-kit_inventario' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-radio-nomautoman' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-checkbox-prioritario' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-radio-catalogo' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-radio-es_equivalente' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-checkbox-aplica_conv' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
} // scJQEventsAdd

function sc_gs_form_portafolio_idarticulo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_portafolio_referencia_anter_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_portafolio_validate_referencia_anter();
  scCssBlur(oThis);
}

function sc_gs_form_portafolio_referencia_anter_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_gs_form_portafolio_event_referencia_anter_onchange();
}

function sc_gs_form_portafolio_referencia_anter_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_portafolio_codigo_bar_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_portafolio_validate_codigo_bar();
  scCssBlur(oThis);
}

function sc_gs_form_portafolio_codigo_bar_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_portafolio_codigo_bar_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_portafolio_kit_inventario_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_portafolio_estado_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_portafolio_validate_estado();
  scCssBlur(oThis);
}

function sc_gs_form_portafolio_estado_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_portafolio_estado_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_portafolio_grupo_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_portafolio_validate_grupo();
  scCssBlur(oThis);
}

function sc_gs_form_portafolio_grupo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_gs_form_portafolio_refresh_grupo();
}

function sc_gs_form_portafolio_grupo_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_portafolio_subgrupo_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_portafolio_validate_subgrupo();
  scCssBlur(oThis);
}

function sc_gs_form_portafolio_subgrupo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_portafolio_subgrupo_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_portafolio_nombre_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_portafolio_validate_nombre();
  scCssBlur(oThis);
}

function sc_gs_form_portafolio_nombre_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_portafolio_nombre_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_portafolio_nomautoman_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_portafolio_unidad_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_portafolio_marca_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_portafolio_modelo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_portafolio_garantia_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_portafolio_peso_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_portafolio_cantidad_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_portafolio_cacteristicas_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_portafolio_validate_cacteristicas();
  scCssBlur(oThis);
}

function sc_gs_form_portafolio_cacteristicas_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_portafolio_cacteristicas_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_portafolio_centrocost_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_portafolio_ultimo_costo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_portafolio_pagina_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_portafolio_parte_numero_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_portafolio_validate_parte_numero();
  scCssBlur(oThis);
}

function sc_gs_form_portafolio_parte_numero_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_portafolio_parte_numero_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_portafolio_mejorprecio_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_portafolio_prov_mejor_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_portafolio_fecha_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_portafolio_validate_fecha();
  scCssBlur(oThis);
}

function sc_gs_form_portafolio_fecha_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_portafolio_fecha_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_portafolio_prioritario_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_portafolio_video_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_portafolio_catalogo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_portafolio_tipo_articulo_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_portafolio_validate_tipo_articulo();
  scCssBlur(oThis);
}

function sc_gs_form_portafolio_tipo_articulo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_portafolio_tipo_articulo_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_portafolio_tipo_art_restaurante_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_portafolio_tipo_grup_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_portafolio_es_equivalente_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_portafolio_impuesto_consumo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_portafolio_talla_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_portafolio_color_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_portafolio_aplica_conv_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_portafolio_conversion_id_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_portafolio_ano_modelo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_portafolio_tipo_atributo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_portafolio_diametro_interno_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_portafolio_diametro_externo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_portafolio_espesor_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_portafolio_largo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_portafolio_opc_res_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_portafolio_menu_res_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_portafolio_fecha_compra_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_portafolio_art_module_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_portafolio_art_descontinuado_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_portafolio_categoria_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_portafolio_validate_categoria();
  scCssBlur(oThis);
}

function sc_gs_form_portafolio_categoria_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_portafolio_categoria_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_portafolio_inc_valor_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_portafolio_inc_porcentaje_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_portafolio_sobretasa_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_portafolio_color_aux_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_portafolio_caracteristica_cotizacion_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_portafolio_ficha_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_portafolio_list_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_portafolio_validate_list();
  scCssBlur(oThis);
}

function sc_gs_form_portafolio_list_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_portafolio_list_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_portafolio_lista_venta_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_portafolio_validate_lista_venta();
  scCssBlur(oThis);
}

function sc_gs_form_portafolio_lista_venta_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_portafolio_lista_venta_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_portafolio_listavta2_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_portafolio_validate_listavta2();
  scCssBlur(oThis);
}

function sc_gs_form_portafolio_listavta2_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_portafolio_listavta2_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_portafolio_listvta3_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_portafolio_validate_listvta3();
  scCssBlur(oThis);
}

function sc_gs_form_portafolio_listvta3_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_portafolio_listvta3_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_portafolio_listvta4_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_portafolio_validate_listvta4();
  scCssBlur(oThis);
}

function sc_gs_form_portafolio_listvta4_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_portafolio_listvta4_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_portafolio_listvta5_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_portafolio_validate_listvta5();
  scCssBlur(oThis);
}

function sc_gs_form_portafolio_listvta5_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_portafolio_listvta5_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_portafolio_ultima_ref_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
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
}

function displayChange_page_0(status) {
	displayChange_block("0", status);
	displayChange_block("1", status);
}

function displayChange_page_1(status) {
	displayChange_block("2", status);
	displayChange_block("3", status);
	displayChange_block("4", status);
	displayChange_block("5", status);
	displayChange_block("6", status);
}

function displayChange_page_2(status) {
	displayChange_block("7", status);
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
}

function displayChange_block_0(status) {
	displayChange_field("referencia_anter", "", status);
	displayChange_field("nombre", "", status);
	displayChange_field("cacteristicas", "", status);
	displayChange_field("codigo_bar", "", status);
	displayChange_field("estado", "", status);
}

function displayChange_block_1(status) {
	displayChange_field("grupo", "", status);
	displayChange_field("categoria", "", status);
	displayChange_field("subgrupo", "", status);
	displayChange_field("parte_numero", "", status);
	displayChange_field("fecha", "", status);
	displayChange_field("tipo_articulo", "", status);
}

function displayChange_block_2(status) {
	displayChange_field("lista_venta", "", status);
}

function displayChange_block_3(status) {
	displayChange_field("listavta2", "", status);
}

function displayChange_block_4(status) {
	displayChange_field("listvta3", "", status);
}

function displayChange_block_5(status) {
	displayChange_field("listvta4", "", status);
}

function displayChange_block_6(status) {
	displayChange_field("listvta5", "", status);
}

function displayChange_block_7(status) {
	displayChange_field("list", "", status);
}

function displayChange_row(row, status) {
	displayChange_field_referencia_anter(row, status);
	displayChange_field_nombre(row, status);
	displayChange_field_cacteristicas(row, status);
	displayChange_field_codigo_bar(row, status);
	displayChange_field_estado(row, status);
	displayChange_field_grupo(row, status);
	displayChange_field_categoria(row, status);
	displayChange_field_subgrupo(row, status);
	displayChange_field_parte_numero(row, status);
	displayChange_field_fecha(row, status);
	displayChange_field_tipo_articulo(row, status);
	displayChange_field_lista_venta(row, status);
	displayChange_field_listavta2(row, status);
	displayChange_field_listvta3(row, status);
	displayChange_field_listvta4(row, status);
	displayChange_field_listvta5(row, status);
	displayChange_field_list(row, status);
}

function displayChange_field(field, row, status) {
	if ("referencia_anter" == field) {
		displayChange_field_referencia_anter(row, status);
	}
	if ("nombre" == field) {
		displayChange_field_nombre(row, status);
	}
	if ("cacteristicas" == field) {
		displayChange_field_cacteristicas(row, status);
	}
	if ("codigo_bar" == field) {
		displayChange_field_codigo_bar(row, status);
	}
	if ("estado" == field) {
		displayChange_field_estado(row, status);
	}
	if ("grupo" == field) {
		displayChange_field_grupo(row, status);
	}
	if ("categoria" == field) {
		displayChange_field_categoria(row, status);
	}
	if ("subgrupo" == field) {
		displayChange_field_subgrupo(row, status);
	}
	if ("parte_numero" == field) {
		displayChange_field_parte_numero(row, status);
	}
	if ("fecha" == field) {
		displayChange_field_fecha(row, status);
	}
	if ("tipo_articulo" == field) {
		displayChange_field_tipo_articulo(row, status);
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
}

function displayChange_field_referencia_anter(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_referencia_anter__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_referencia_anter" + row).select2("destroy");
		}
		scJQSelect2Add(row, "referencia_anter");
	}
}

function displayChange_field_nombre(row, status) {
}

function displayChange_field_cacteristicas(row, status) {
}

function displayChange_field_codigo_bar(row, status) {
}

function displayChange_field_estado(row, status) {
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

function displayChange_field_parte_numero(row, status) {
}

function displayChange_field_fecha(row, status) {
}

function displayChange_field_tipo_articulo(row, status) {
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

function scRecreateSelect2() {
	displayChange_field_referencia_anter("all", "on");
	displayChange_field_grupo("all", "on");
	displayChange_field_categoria("all", "on");
	displayChange_field_subgrupo("all", "on");
}
function scResetPagesDisplay() {
	$(".sc-form-page").show();
}

function scHidePage(pageNo) {
	$("#id_gs_form_portafolio_form" + pageNo).hide();
}

function scCheckNoPageSelected() {
	if (!$(".sc-form-page").filter(".scTabActive").filter(":visible").length) {
		var inactiveTabs = $(".sc-form-page").filter(".scTabInactive").filter(":visible");
		if (inactiveTabs.length) {
			var tabNo = $(inactiveTabs[0]).attr("id").substr(26);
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
      do_ajax_gs_form_portafolio_validate_fecha(iSeqRow);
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
                         $(t).html("<a href=\"javascript:nm_mostra_doc('0', '"+rs2+"', 'gs_form_portafolio')\">"+$('#id_read_on_'+field+iSeqRow).text()+"</a>");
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
var scFileQ_ficha = [];
function scJQMultiUploadAdd(iSeqRow) {
  $("#id_sc_field_ficha" + iSeqRow).fileupload({
    datatype: "json",
    url: "gs_form_portafolio_ul_save.php",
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
  if (null == specificField || "referencia_anter" == specificField) {
    scJQSelect2Add_referencia_anter(seqRow);
  }
  if (null == specificField || "grupo" == specificField) {
    scJQSelect2Add_grupo(seqRow);
  }
  if (null == specificField || "categoria" == specificField) {
    scJQSelect2Add_categoria(seqRow);
  }
  if (null == specificField || "subgrupo" == specificField) {
    scJQSelect2Add_subgrupo(seqRow);
  }
  if (null == specificField || "unidad" == specificField) {
    scJQSelect2Add_unidad(seqRow);
  }
  if (null == specificField || "color" == specificField) {
    scJQSelect2Add_color(seqRow);
  }
  if (null == specificField || "conversion_id" == specificField) {
    scJQSelect2Add_conversion_id(seqRow);
  }
} // scJQSelect2Add

function scJQSelect2Add_referencia_anter(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_referencia_anter_obj" : "#id_sc_field_referencia_anter" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_referencia_anter_obj',
      dropdownCssClass: 'css_referencia_anter_obj',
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

function scJQSelect2Add_color(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_color_obj" : "#id_sc_field_color" + seqRow;
  $(elemSelector).select2(
    {
      minimumResultsForSearch: Infinity,
      containerCssClass: 'css_color_obj',
      dropdownCssClass: 'css_color_obj',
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
  scJQUploadAdd(iLine);
  scJQMultiUploadAdd(iLine);
  scJQSelect2Add(iLine);
  setTimeout(function () { if ('function' == typeof displayChange_field_referencia_anter) { displayChange_field_referencia_anter(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_grupo) { displayChange_field_grupo(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_categoria) { displayChange_field_categoria(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_subgrupo) { displayChange_field_subgrupo(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_unidad) { displayChange_field_unidad(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_color) { displayChange_field_color(iLine, "on"); } }, 150);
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

