
 <form name="form_ajax_redir_1" method="post" style="display: none">
  <input type="hidden" name="nmgp_parms">
  <input type="hidden" name="nmgp_outra_jan">
  <input type="hidden" name="script_case_session" value="<?php echo session_id() ?>">
 </form>
 <form name="form_ajax_redir_2" method="post" style="display: none">
  <input type="hidden" name="nmgp_parms">
  <input type="hidden" name="nmgp_url_saida">
  <input type="hidden" name="script_case_init">
  <input type="hidden" name="script_case_session" value="<?php echo session_id() ?>">
 </form>

 <SCRIPT>
<?php
sajax_show_javascript();
?>

  function scCenterElement(oElem)
  {
    var $oElem    = $(oElem),
        $oWindow  = $(this),
        iElemTop  = Math.round(($oWindow.height() - $oElem.height()) / 2),
        iElemLeft = Math.round(($oWindow.width()  - $oElem.width())  / 2);

    $oElem.offset({top: iElemTop, left: iElemLeft});
  } // scCenterElement

  function scAjaxHideAutocomp(sFrameId)
  {
    if (document.getElementById("id_ac_frame_" + sFrameId))
    {
      document.getElementById("id_ac_frame_" + sFrameId).style.display = "none";
    }
  } // scAjaxHideAutocomp

  function scAjaxShowAutocomp(sFrameId)
  {
    if (document.getElementById("id_ac_frame_" + sFrameId))
    {
      document.getElementById("id_ac_frame_" + sFrameId).style.display = "";
      document.getElementById("id_ac_" + sFrameId).focus();
    }
  } // scAjaxShowAutocomp

  function scAjaxHideDebug()
  {
    if (document.getElementById("id_debug_window"))
    {
      document.getElementById("id_debug_window").style.display = "none";
      document.getElementById("id_debug_text").innerHTML = "";
    }
  } // scAjaxHideDebug

  function scAjaxShowDebug(oTemp)
  {
    if (!document.getElementById("id_debug_window"))
    {
      return;
    }
    if (oTemp && oTemp != null)
    {
        oResp = oTemp;
    }
    if (oResp["htmOutput"] && "" != oResp["htmOutput"])
    {
      document.getElementById("id_debug_window").style.display = "";
      document.getElementById("id_debug_text").innerHTML = scAjaxFormatDebug(oResp["htmOutput"]) + document.getElementById("id_debug_text").innerHTML;
      scCenterElement(document.getElementById("id_debug_window"));
    }
  } // scAjaxShowDebug

  function scAjaxFormatDebug(sDebugMsg)
  {
    return "<table class=\"scFormMessageTable\" style=\"margin: 1px; width: 100%\"><tr><td class=\"scFormMessageMessage\">" + scAjaxSpecCharParser(sDebugMsg) + "</td></tr></table>";
  } // scAjaxFormatDebug

  function scAjaxHideErrorDisplay_default(sErrorId, bForce)
  {
    if (document.getElementById("id_error_display_" + sErrorId + "_frame"))
    {
        document.getElementById("id_error_display_" + sErrorId + "_frame").style.display = "none";
        document.getElementById("id_error_display_" + sErrorId + "_text").innerHTML = "";
        if (null == bForce)
        {
            bForce = true;
        }
        if (bForce)
        {
            var $oField = $('#id_sc_field_' + sErrorId);
            if (0 < $oField.length)
            {
                scAjax_removeFieldErrorStyle($oField);
            }
        }
    }
    if (document.getElementById("id_error_display_fixed"))
    {
        document.getElementById("id_error_display_fixed").style.display = "none";
    }
  } // scAjaxHideErrorDisplay_default

  function scAjaxShowErrorDisplay_default(sErrorId, sErrorMsg)
  {
    if (oResp && oResp['redirExitInfo'])
    {
      sErrorMsg += "<br /><input type=\"button\" onClick=\"window.location='" + oResp['redirExitInfo']['action'] + "'\" value=\"Ok\">";
    }
    sErrorMsg = scAjaxErrorSql(sErrorMsg);
    if (document.getElementById("id_error_display_" + sErrorId + "_frame"))
    {
      document.getElementById("id_error_display_" + sErrorId + "_frame").style.display = "";
      document.getElementById("id_error_display_" + sErrorId + "_text").innerHTML = sErrorMsg;
      if ("table" == sErrorId)
      {
        scCenterElement(document.getElementById("id_error_display_" + sErrorId + "_frame"));
      }
      var $oField = $('#id_sc_field_' + sErrorId);
      if (0 < $oField.length)
      {
        scAjax_applyFieldErrorStyle($oField);
      }
    }
    if (ajax_error_list && ajax_error_list[sErrorId] && ajax_error_list[sErrorId]["timeout"] && 0 < ajax_error_list[sErrorId]["timeout"])
    {
      setTimeout("scAjaxHideErrorDisplay('" + sErrorId + "', false)", ajax_error_list[sErrorId]["timeout"] * 1000);
    }
  } // scAjaxShowErrorDisplay_default

  var iErrorSqlId = 1;

  function scAjaxErrorSql(sErrorMsg)
  {
    var iTmpPos = sErrorMsg.indexOf("{SC_DB_ERROR_INI}"),
        sTmpId;
    while (-1 < iTmpPos)
    {
      sTmpId    = "sc_id_error_sql_" + iErrorSqlId;
      sErrorMsg = sErrorMsg.substr(0, iTmpPos) + "<br /><span style=\"text-decoration: underline\" onClick=\"$('#" + sTmpId + "').show(); scCenterElement(document.getElementById('" + sTmpId + "'))\">" + sErrorMsg.substr(iTmpPos + 17);
      iTmpPos   = sErrorMsg.indexOf("{SC_DB_ERROR_MID}");
      sErrorMsg = sErrorMsg.substr(0, iTmpPos) + "</span><table class=\"scFormErrorTable\" id=\"" + sTmpId + "\" style=\"display: none; position: absolute\"><tr><td>" + sErrorMsg.substr(iTmpPos + 17);
      iTmpPos   = sErrorMsg.indexOf("{SC_DB_ERROR_CLS}");
      sErrorMsg = sErrorMsg.substr(0, iTmpPos) + "<br /><br /><span onClick=\"$('#" + sTmpId + "').hide()\">" + sErrorMsg.substr(iTmpPos + 17);
      iTmpPos   = sErrorMsg.indexOf("{SC_DB_ERROR_END}");
      sErrorMsg = sErrorMsg.substr(0, iTmpPos) + "</span></td></tr></table>" + sErrorMsg.substr(iTmpPos + 17);
      iTmpPos   = sErrorMsg.indexOf("{SC_DB_ERROR_INI}");
      iErrorSqlId++;
    }
    return sErrorMsg;
  } // scAjaxErrorSql

  function scAjaxHideMessage_default()
  {
    if (document.getElementById("id_message_display_frame"))
    {
      document.getElementById("id_message_display_frame").style.display = "none";
      document.getElementById("id_message_display_text").innerHTML = "";
    }
  } // scAjaxHideMessage

  function scAjaxShowMessage_default()
  {
    if (!oResp["msgDisplay"] || !oResp["msgDisplay"]["msgText"])
    {
      return;
    }
    _scAjaxShowMessage_default({title: scMsgDefTitle, message: oResp["msgDisplay"]["msgText"], isModal: false, timeout: sc_ajaxMsgTime, showButton: false, buttonLabel: "Ok", topPos: 0, leftPos: 0, width: 0, height: 0, redirUrl: "", redirTarget: "", redirParam: "", showClose: false, showBodyIcon: true, isToast: false, toastPos: ""});
  } // scAjaxShowMessage

  var scMsgDefClose = "";

  function _scAjaxShowMessage_default(params) {
	var sTitle = params["title"],
		sMessage = params["message"],
		bModal = params["isModal"],
		iTimeout = params["timeout"],
		bButton = params["showButton"],
		sButton = params["buttonLabel"],
		iTop = params["topPos"],
		iLeft = params["leftPos"],
		iWidth = params["width"],
		iHeight = params["height"],
		sRedir = params["redirUrl"],
		sTarget = params["redirTarget"],
		sParam = params["redirParam"],
		bClose = params["showClose"],
		bBodyIcon = params["showBodyIcon"],
		bToast = params["isToast"],
		sToastPos = params["toastPos"];
    if ("" == sMessage) {
      if (bModal) {
        scMsgDefClick = "close_modal";
      }
      else {
        scMsgDefClick = "close";
      }
      _scAjaxMessageBtnClick();
      document.getElementById("id_message_display_title").innerHTML = scMsgDefTitle;
      document.getElementById("id_message_display_text").innerHTML = "";
      document.getElementById("id_message_display_buttone").value = scMsgDefButton;
      document.getElementById("id_message_display_buttond").style.display = "none";
    }
    else {
      document.getElementById("id_message_display_title").innerHTML = scAjaxSpecCharParser(sTitle);
      document.getElementById("id_message_display_text").innerHTML = scAjaxSpecCharParser(sMessage);
      document.getElementById("id_message_display_buttone").value = sButton;
      document.getElementById("id_message_display_buttond").style.display = bButton ? "" : "none";
      document.getElementById("id_message_display_buttond").style.display = bButton ? "" : "none";
      document.getElementById("id_message_display_title_line").style.display = (bClose || "" != sTitle) ? "" : "none";
      document.getElementById("id_message_display_close_icon").style.display = bClose ? "" : "none";
      if (document.getElementById("id_message_display_body_icon")) {
        document.getElementById("id_message_display_body_icon").style.display = bBodyIcon ? "" : "none";
      }
      $("#id_message_display_content").css('width', (0 < iWidth ? iWidth + 'px' : ''));
      $("#id_message_display_content").css('height', (0 < iHeight ? iHeight + 'px' : ''));
      if (bModal) {
        iWidth = iWidth || 250;
        iHeight = iHeight || 200;
        scMsgDefClose = "close_modal";
        tb_show('', '#TB_inline?height=' + (iHeight + 6) + '&width=' + (iWidth + 4) + '&inlineId=id_message_display_frame&modal=true', '');
        if (bButton) {
          if ("" != sRedir && "" != sTarget) {
            scMsgDefClick = "redir2_modal";
            document.form_ajax_redir_2.action = sRedir;
            document.form_ajax_redir_2.target = sTarget;
            document.form_ajax_redir_2.nmgp_parms.value = sParam;
            document.form_ajax_redir_2.script_case_init.value = scMsgDefScInit;
          }
          else if ("" != sRedir && "" == sTarget) {
            scMsgDefClick = "redir1";
            document.form_ajax_redir_1.action = sRedir;
            document.form_ajax_redir_1.nmgp_parms.value = sParam;
          }
          else {
            scMsgDefClick = "close_modal";
          }
        }
        else if (null != iTimeout && 0 < iTimeout) {
          scMsgDefClick = "close_modal";
          setTimeout("_scAjaxMessageBtnClick()", iTimeout * 1000);
        }
      }
      else
      {
        scMsgDefClose = "close";
        $("#id_message_display_frame").css('top', (0 < iTop ? iTop + 'px' : ''));
        $("#id_message_display_frame").css('left', (0 < iLeft ? iLeft + 'px' : ''));
        document.getElementById("id_message_display_frame").style.display = "";
        if (0 == iTop && 0 == iLeft) {
          scCenterElement(document.getElementById("id_message_display_frame"));
        }
        if (bButton) {
          if ("" != sRedir && "" != sTarget) {
            scMsgDefClick = "redir2";
            document.form_ajax_redir_2.action = sRedir;
            document.form_ajax_redir_2.target = sTarget;
            document.form_ajax_redir_2.nmgp_parms.value = sParam;
            document.form_ajax_redir_2.script_case_init.value = scMsgDefScInit;
          }
          else if ("" != sRedir && "" == sTarget) {
            scMsgDefClick = "redir1";
            document.form_ajax_redir_1.action = sRedir;
            document.form_ajax_redir_1.nmgp_parms.value = sParam;
          }
          else {
            scMsgDefClick = "close";
          }
        }
        else if (null != iTimeout && 0 < iTimeout) {
          scMsgDefClick = "close";
          setTimeout("_scAjaxMessageBtnClick()", iTimeout * 1000);
        }
      }
    }
  } // _scAjaxShowMessage_default

  function _scAjaxMessageBtnClose() {
    switch (scMsgDefClose) {
      case "close":
        document.getElementById("id_message_display_frame").style.display = "none";
        break;
      case "close_modal":
        tb_remove();
        break;
    }
  } // _scAjaxMessageBtnClick

  function _scAjaxMessageBtnClick() {
    switch (scMsgDefClick) {
      case "close":
        document.getElementById("id_message_display_frame").style.display = "none";
        break;
      case "close_modal":
        tb_remove();
        break;
      case "dismiss":
        scAjaxHideMessage();
        break;
      case "redir1":
        document.form_ajax_redir_1.submit();
        break;
      case "redir2":
        document.form_ajax_redir_2.submit();
        document.getElementById("id_message_display_frame").style.display = "none";
        break;
      case "redir2_modal":
        document.form_ajax_redir_2.submit();
        tb_remove();
        break;
    }
  } // _scAjaxMessageBtnClick

  function scAjaxHasError()
  {
    if (!oResp["result"])
    {
      return false;
    }
    return "ERROR" == oResp["result"];
  } // scAjaxHasError

  function scAjaxIsOk()
  {
    if (!oResp["result"])
    {
      return false;
    }
    return "OK" == oResp["result"] || "SET" == oResp["result"];
  } // scAjaxIsOk

  function scAjaxIsSet()
  {
    if (!oResp["result"])
    {
      return false;
    }
    return "SET" == oResp["result"];
  } // scAjaxIsSet

  function scAjaxCalendarReload()
  {
    if (oResp["calendarReload"] && "OK" == oResp["calendarReload"])
    {
      self.parent.calendar_reload();
      self.parent.tb_remove();
    }
  } // scCalendarReload

  function scAjaxUpdateErrors(sType)
  {
    ajax_error_geral = "";
    oFieldErrors     = {};
    if (oResp["errList"])
    {
      for (iFieldErrors = 0; iFieldErrors < oResp["errList"].length; iFieldErrors++)
      {
        sTestField = oResp["errList"][iFieldErrors]["fldName"];
        if ("geral_gs_form_consulta_optometria_mob" == sTestField)
        {
          if (ajax_error_geral != '') { ajax_error_geral += '<br>';}
          ajax_error_geral += scAjaxSpecCharParser(oResp["errList"][iFieldErrors]["msgText"]);
        }
        else
        {
          if (scFocusFirstErrorField && '' == scFocusFirstErrorName)
          {
            scFocusFirstErrorName = sTestField;
          }
          if (oResp["errList"][iFieldErrors]["numLinha"])
          {
            sTestField += oResp["errList"][iFieldErrors]["numLinha"];
          }
          if (!oFieldErrors[sTestField])
          {
            oFieldErrors[sTestField] = new Array();
          }
          oFieldErrors[sTestField][oFieldErrors[sTestField].length] = scAjaxSpecCharParser(oResp["errList"][iFieldErrors]["msgText"]);
        }
      }
    }
    for (iUpdateErrors = 0; iUpdateErrors < ajax_field_list.length; iUpdateErrors++)
    {
      sTestField = ajax_field_list[iUpdateErrors];
      if (oFieldErrors[sTestField])
      {
        ajax_error_list[sTestField][sType] = oFieldErrors[sTestField];
      }
    }
  } // scAjaxUpdateErrors

  function scAjaxUpdateFieldErrors(sField, sType)
  {
    aFieldErrors = new Array();
    if (oResp["errList"])
    {
      iErrorPos  = 0;
      for (iFieldErrors = 0; iFieldErrors < oResp["errList"].length; iFieldErrors++)
      {
        sTestField = oResp["errList"][iFieldErrors]["fldName"];
        if (oResp["errList"][iFieldErrors]["numLinha"])
        {
          sTestField += oResp["errList"][iFieldErrors]["numLinha"];
        }
        if (sField == sTestField)
        {
          aFieldErrors[iErrorPos] = scAjaxSpecCharParser(oResp["errList"][iFieldErrors]["msgText"]);
          iErrorPos++;
        }
      }
    }
        if (ajax_error_list[sField])
        {
        ajax_error_list[sField][sType] = aFieldErrors;
        }
  } // scAjaxUpdateFieldErrors

  function scAjaxListErrors(bLabel)
  {
    bFirst        = false;
    sAppErrorText = "";
    if ("" != ajax_error_geral)
    {
      bFirst         = true;
      sAppErrorText += ajax_error_geral;
    }
    for (iFieldList = 0; iFieldList < ajax_field_list.length; iFieldList++)
    {
      sFieldError = scAjaxListFieldErrors(ajax_field_list[iFieldList], bLabel);
      if ("" != sFieldError)
      {
        if (bFirst)
        {
          bFirst         = false
          sAppErrorText += "<hr size=\"1\" width=\"80%\" />";
        }
        sAppErrorText += sFieldError;
      }
    }
    return sAppErrorText;
  } // scAjaxListErrors

  function scAjaxListFieldErrors(sField, bLabel)
  {
    sErrorText = "";
    for (iErrorType = 0; iErrorType < ajax_error_type.length; iErrorType++)
    {
      if (ajax_error_list[sField])
      {
        for (iListErrors = 0; iListErrors < ajax_error_list[sField][ajax_error_type[iErrorType]].length; iListErrors++)
        {
          if (bLabel)
          {
            sErrorText += ajax_error_list[sField]["label"] + ": ";
          }
          sErrorText += ajax_error_list[sField][ajax_error_type[iErrorType]][iListErrors] + "<br />";
        }
      }
    }
    return sErrorText;
  } // scAjaxListFieldErrors

	function scAjaxClearErrors() {
		var fieldName;

		for (fieldName in ajax_error_list) {
            if (null != ajax_error_list[fieldName]) {
                ajax_error_list[fieldName]["valid"] = new Array();
                ajax_error_list[fieldName]["onblur"] = new Array();
                ajax_error_list[fieldName]["onchange"] = new Array();
                ajax_error_list[fieldName]["onclick"] = new Array();
                ajax_error_list[fieldName]["onfocus"] = new Array();
            }
		}
	} // scAjaxClearErrors

  function scAjaxSetVariables()
  {
    if (!oResp["varList"])
    {
      return true;
    }
    for (var iVarFields = 0; iVarFields < oResp["varList"].length; iVarFields++)
    {
      var sVarName  = oResp["varList"][iVarFields]["index"];
      var sVarValue = oResp["varList"][iVarFields]["value"];
	  eval(sVarName + " = \"" + sVarValue + "\";");
	}
  } // scAjaxSetVariables

  function scAjaxSetFields()
  {
    if (!oResp["fldList"])
    {
      return true;
    }
    for (iSetFields = 0; iSetFields < oResp["fldList"].length; iSetFields++)
    {
      var sFieldName = oResp["fldList"][iSetFields]["fldName"];
      var sFieldType = oResp["fldList"][iSetFields]["fldType"];

      if ("selectdd" == sFieldType)
      {
        var bSelectDD = true;
        sFieldType = "select";
      }
      else
      {
        var bSelectDD = false;
      }
      if ("select2_ac" == sFieldType)
      {
        var bSelect2AC = true;
        sFieldType = "select";
      }
      else
      {
        var bSelect2AC = false;
      }
      if (oResp["fldList"][iSetFields]["valList"])
      {
        var oFieldValues = oResp["fldList"][iSetFields]["valList"];
        if (0 == oFieldValues.length)
        {
          oFieldValues = null;
        }
      }
      else
      {
        var oFieldValues = null;
      }
      if (oResp["fldList"][iSetFields]["optList"])
      {
        var oFieldOptions = oResp["fldList"][iSetFields]["optList"];
      }
      else
      {
        var oFieldOptions = null;
      }
/*
      if ("_autocomp" == sFieldName.substr(sFieldName.length - 9) &&
          iSetFields > 0 &&
          sFieldName.substr(0, sFieldName.length - 9) == oResp["fldList"][iSetFields - 1]["fldName"] &&
          document.getElementById("div_ac_lab_" + sFieldName.substr(0, sFieldName.length - 9)) &&
          oFieldValues[0]['value'])
      {
          document.getElementById("div_ac_lab_" + sFieldName.substr(0, sFieldName.length - 9)).innerHTML = oFieldValues[0]['value'];
      }
*/

      if ("corhtml" == sFieldType)
      {
        sFieldType = 'text';

        /*sCor = (oFieldValues[0]['value']) ? oFieldValues[0]['value'] : "";
        setaCorPaleta(sFieldName, sCor);*/
      }

      if ("_autocomp" == sFieldName.substr(sFieldName.length - 9) &&
          iSetFields > 0 &&
          sFieldName.substr(0, sFieldName.length - 9) == oResp["fldList"][iSetFields - 1]["fldName"] &&
          document.getElementById("div_ac_lab_" + sFieldName.substr(0, sFieldName.length - 9)))
      {
          sLabel_auto_Comp = (oFieldValues[0]['value']) ? oFieldValues[0]['value'] : "";
          document.getElementById("div_ac_lab_" + sFieldName.substr(0, sFieldName.length - 9)).innerHTML = sLabel_auto_Comp;
      }


      if (oResp["fldList"][iSetFields]["colNum"])
      {
        var iColNum = oResp["fldList"][iSetFields]["colNum"];
      }
      else
      {
        var iColNum = 1;
      }
      if (oResp["fldList"][iSetFields]["row"])
      {
        var iRow = oResp["fldList"][iSetFields]["row"];
		var thisRow = oResp["fldList"][iSetFields]["row"];
      }
      else
      {
        var iRow = 1;
		var thisRow = "";
      }
      if (oResp["fldList"][iSetFields]["htmComp"])
      {
        var sHtmComp = oResp["fldList"][iSetFields]["htmComp"];
        sHtmComp     = sHtmComp.replace(/__AD__/gi, '"');
        sHtmComp     = sHtmComp.replace(/__AS__/gi, "'");
      }
      else
      {
        var sHtmComp = null;
      }
      if (oResp["fldList"][iSetFields]["imgFile"])
      {
        var sImgFile = oResp["fldList"][iSetFields]["imgFile"];
      }
      else
      {
        var sImgFile = "";
      }
      if (oResp["fldList"][iSetFields]["imgOrig"])
      {
        var sImgOrig = oResp["fldList"][iSetFields]["imgOrig"];
      }
      else
      {
        var sImgOrig = "";
      }
      if (oResp["fldList"][iSetFields]["keepImg"])
      {
        var sKeepImg = oResp["fldList"][iSetFields]["keepImg"];
      }
      else
      {
        var sKeepImg = "N";
      }
      if (oResp["fldList"][iSetFields]["hideName"])
      {
        var sHideName = oResp["fldList"][iSetFields]["hideName"];
      }
      else
      {
        var sHideName = "N";
      }
      if (oResp["fldList"][iSetFields]["imgLink"])
      {
        var sImgLink = oResp["fldList"][iSetFields]["imgLink"];
      }
      else
      {
        var sImgLink = null;
      }
      if (oResp["fldList"][iSetFields]["docLink"])
      {
        var sDocLink = oResp["fldList"][iSetFields]["docLink"];
      }
      else
      {
        var sDocLink = "";
      }
      if (oResp["fldList"][iSetFields]["docIcon"])
      {
        var sDocIcon = oResp["fldList"][iSetFields]["docIcon"];
      }
      else
      {
        var sDocIcon = "";
      }

      if (oResp["fldList"][iSetFields]["docReadonly"])
      {
        var sDocReadonly = oResp["fldList"][iSetFields]["docReadonly"];
      }
      else
      {
        var sDocReadonly = "";
      }

      if (oResp["fldList"][iSetFields]["optComp"])
      {
        var sOptComp = oResp["fldList"][iSetFields]["optComp"];
      }
      else
      {
        var sOptComp = "";
      }
      if (oResp["fldList"][iSetFields]["optClass"])
      {
        var sOptClass = oResp["fldList"][iSetFields]["optClass"];
      }
      else
      {
        var sOptClass = "";
      }
      if (oResp["fldList"][iSetFields]["optMulti"])
      {
        var sOptMulti = oResp["fldList"][iSetFields]["optMulti"];
      }
      else
      {
        var sOptMulti = "";
      }
      if (oResp["fldList"][iSetFields]["imgHtml"])
      {
        var sImgHtml = oResp["fldList"][iSetFields]["imgHtml"];
      }
      else
      {
        var sImgHtml = "";
      }
      if (oResp["fldList"][iSetFields]["mulHtml"])
      {
        var sMULHtml = oResp["fldList"][iSetFields]["mulHtml"];
      }
      else
      {
        var sMULHtml = "";
      }
      if (oResp["fldList"][iSetFields]["updInnerHtml"])
      {
        var sInnerHtml = scAjaxSpecCharParser(oResp["fldList"][iSetFields]["updInnerHtml"]);
      }
      else
      {
        var sInnerHtml = null;
      }
      if (oResp["fldList"][iSetFields]["lookupCons"])
      {
        var sLookupCons = scAjaxSpecCharParser(oResp["fldList"][iSetFields]["lookupCons"]);
      }
      else
      {
        var sLookupCons = "";
      }
      if (oResp["clearUpload"])
      {
        var sClearUpload = scAjaxSpecCharParser(oResp["clearUpload"]);
      }
      else
      {
        var sClearUpload = "N";
      }
      if (oResp["eventField"])
      {
        var sEventField = scAjaxSpecCharParser(oResp["eventField"]);
      }
      else
      {
        var sEventField = "__SC_NO_FIELD";
      }
      if (oResp["fldList"][iSetFields]["switch"])
      {
        var bSwitch = true == oResp["fldList"][iSetFields]["switch"];
      }
      else
      {
        var bSwitch = false;
      }
      if ("checkbox" == sFieldType)
      {
        scAjaxSetFieldCheckbox(sFieldName, oFieldValues, oFieldOptions, iColNum, sHtmComp, sInnerHtml, sOptComp, sOptClass, sOptMulti, bSwitch, sEventField);
      }
      else if ("duplosel" == sFieldType)
      {
        scAjaxSetFieldDuplosel(sFieldName, oFieldValues, oFieldOptions);
      }
      else if ("imagem" == sFieldType)
      {
        scAjaxSetFieldImage(sFieldName, oFieldValues, sImgFile, sImgOrig, sImgLink, sKeepImg, sHideName);
      }
      else if ("documento" == sFieldType)
      {
        scAjaxSetFieldDocument(sFieldName, oFieldValues, sDocLink, sDocIcon, sClearUpload, sDocReadonly);
      }
      else if ("label" == sFieldType)
      {
        scAjaxSetFieldLabel(sFieldName, oFieldValues, oFieldOptions, sLookupCons);
      }
      else if ("radio" == sFieldType)
      {
        scAjaxSetFieldRadio(sFieldName, oFieldValues, oFieldOptions, iColNum, sHtmComp, sOptComp, bSwitch, sEventField);
      }
      else if ("select" == sFieldType)
      {
        scAjaxSetFieldSelect(sFieldName, oFieldValues, oFieldOptions, bSelectDD, bSelect2AC, iRow, sEventField, thisRow);
      }
      else if ("text" == sFieldType)
      {
        scAjaxSetFieldText(sFieldName, oFieldValues, sLookupCons, thisRow, sEventField);
      }
      else if ("color_palette" == sFieldType)
      {
        scAjaxSetFieldColorPalette(sFieldName, oFieldValues);
      }
      else if ("editor_html" == sFieldType)
      {
        scAjaxSetFieldEditorHtml(sFieldName, oFieldValues);
      }
      else if ("imagehtml" == sFieldType)
      {
        scAjaxSetFieldImageHtml(sFieldName, oFieldValues, sImgHtml);
      }
      else if ("innerhtml" == sFieldType)
      {
        scAjaxSetFieldInnerHtml(sFieldName, oFieldValues);
      }
      else if ("multi_upload" == sFieldType)
      {
        scAjaxSetFieldMultiUpload(sFieldName, sMULHtml);
      }
      else if ("recur_info" == sFieldType)
      {
        scAjaxSetFieldRecurInfo(sFieldName, sMULHtml);
      }
      else if ("signature" == sFieldType)
      {
        scAjaxSetFieldSignature(sFieldName, oFieldValues);
      }
      else if ("rating" == sFieldType)
      {
        scAjaxSetFieldRating(sFieldName, oFieldValues, thisRow);
      }
      scAjaxUpdateHeaderFooter(sFieldName, oFieldValues);
    }
  } // scAjaxSetFields

  function scAjaxUpdateHeaderFooter(sFieldName, oFieldValues)
  {
    if (self.updateHeaderFooter)
    {
      if (null == oFieldValues)
      {
        sNewValue = '';
      }
      else if (oFieldValues[0]["label"])
      {
        sNewValue = oFieldValues[0]["label"];
      }
      else
      {
        sNewValue = oFieldValues[0]["value"];
      }
      updateHeaderFooter(sFieldName, scAjaxSpecCharParser(sNewValue));
    }
  } // scAjaxUpdateHeaderFooter

  function scAjaxSetFieldText(sFieldName, oFieldValues, sLookupCons, thisRow, sEventField)
  {
    if (document.F1.elements[sFieldName])
    {
      var jqField = $("#id_sc_field_" + sFieldName),
          Temp_text = scAjaxReturnBreakLine(scAjaxSpecCharParser(scAjaxProtectBreakLine(oFieldValues[0]['value'])));
      if (jqField.length)
      {
        jqField.val(Temp_text);
        if (sEventField != sFieldName && sEventField != "__SC_NO_FIELD" && sEventField != "")
        {
          //jqField.trigger("change");
        }
      }
      else
      {
        eval("document.F1." + sFieldName + ".value = Temp_text");
      }
      if (scEventControl_data[sFieldName]) {
        scEventControl_data[sFieldName]["calculated"] = Temp_text;
      }
    }
    if (document.getElementById("id_lookup_" + sFieldName))
    {
      document.getElementById("id_lookup_" + sFieldName).innerHTML = sLookupCons;
    }
    if (oFieldValues[0]['label'])
    {
      scAjaxSetReadonlyArrayValue(sFieldName, oFieldValues);
    }
    else
    {
      oFieldValues[0]['value'] = scAjaxBreakLine(oFieldValues[0]['value']);
      scAjaxSetReadonlyValue(sFieldName, oFieldValues[0]['value']);
    }
	scAjaxSetSliderValue(sFieldName, thisRow);
  } // scAjaxSetFieldText

  function scAjaxSetSliderValue(fieldName, thisRow)
  {
	  var sliderObject = $("#sc-ui-slide-" + fieldName);
	  if (!sliderObject.length) {
		  return;
	  }
	  scJQSlideValue(fieldName, thisRow);
  } // scAjaxSetSliderValue

  function scAjaxSetFieldColorPalette(sFieldName, oFieldValues)
  {
    if (document.F1.elements[sFieldName])
    {
        var Temp_text = scAjaxReturnBreakLine(scAjaxSpecCharParser(scAjaxProtectBreakLine(oFieldValues[0]['value'])));
        eval ("document.F1." + sFieldName + ".value = Temp_text");
    }
    if (oFieldValues[0]['label'])
    {
      scAjaxSetReadonlyArrayValue(sFieldName, oFieldValues);
    }
    else
    {
      oFieldValues[0]['value'] = scAjaxBreakLine(oFieldValues[0]['value']);
	  setaCorPaleta(sFieldName, oFieldValues[0]['value']);
      scAjaxSetReadonlyValue(sFieldName, oFieldValues[0]['value']);
    }
  } // scAjaxSetFieldColorPalette

  function scAjaxSetFieldSelect(sFieldName, oFieldValues, oFieldOptions, bSelectDD, bSelect2AC, iRow, sEventField, thisRow)
  {
    sFieldNameHtml = sFieldName;
    if (!document.F1.elements[sFieldName] && !document.F1.elements[sFieldName + "[]"])
    {
      return;
    }
    if (bSelectDD)
    {
        $("#id_sc_field_" + sFieldName).dropdownchecklist("destroy");
    }
    if (!document.F1.elements[sFieldName] && document.F1.elements[sFieldName + "[]"])
    {
      sFieldNameHtml += "[]";
    }
    if ("hidden" == document.F1.elements[sFieldNameHtml].type)
    {
      scAjaxSetFieldText(sFieldNameHtml, oFieldValues, "", "", sEventField);
      return;
    }

    if (null != oFieldOptions)
    {
      $("#id_sc_field_" + sFieldName).children().remove()
      if ("<select" != oFieldOptions.substr(0, 7))
      {
        var $oField = $("#id_sc_field_" + sFieldName);
        if (0 < $oField.length)
        {
          $oField.html(oFieldOptions);
        }
        else
        {
          document.getElementById("idAjaxSelect_" + sFieldName).innerHTML = oFieldOptions;
        }
      }
      else
      {
        document.getElementById("idAjaxSelect_" + sFieldName).innerHTML = oFieldOptions;
      }
    }
    var aValues = new Array();
    if (null != oFieldValues)
    {
      for (iFieldSelect = 0; iFieldSelect < oFieldValues.length; iFieldSelect++)
      {
        aValues[iFieldSelect] = scAjaxSpecCharParser(oFieldValues[iFieldSelect]["value"]);
      }
    }
    var oFormField = $("#id_sc_field_" + sFieldName);
    for (iFieldSelect = 0; iFieldSelect < oFormField[0].length; iFieldSelect++)
    {
      if (scAjaxInArray(oFormField[0].options[iFieldSelect].value, aValues))
      {
        oFormField[0].options[iFieldSelect].selected = true;
      }
      else
      {
        oFormField[0].options[iFieldSelect].selected = false;
      }
    }
	scAjaxSetReadonlyArrayValue(sFieldName, oFieldValues, "<br />");
    if (bSelectDD)
    {
        scJQDDCheckBoxAdd(thisRow, true);
    }
	if (bSelect2AC)
	{
		var newOption = new Option(oFieldValues[0]["label"], oFieldValues[0]["value"], true, true);
		$("#id_ac_" + sFieldName).append(newOption);
		$("#id_sc_field_" + sFieldName).val(oFieldValues[0]["value"]);
	}
	else if (oFormField.hasClass("select2-hidden-accessible"))
	{
        $("#id_sc_field_" + sFieldName).select2("destroy");
		var select2Field = sFieldName;
		if ("" != thisRow) {
			select2Field = select2Field.substr(0, select2Field.length - thisRow.toString().length);
		}
        scJQSelect2Add(thisRow, select2Field);
	}
  } // scAjaxSetFieldSelect

  function scAjaxSetFieldDuplosel(sFieldName, oFieldValues, oFieldOptions)
  {
    var sFieldNameOrig = sFieldName + "_orig";
    var sFieldNameDest = sFieldName + "_dest";
    var oFormFieldOrig = document.F1.elements[sFieldNameOrig];
    var oFormFieldDest = document.F1.elements[sFieldNameDest];

    if (null != oFieldOptions)
    {
      scAjaxClearSelect(sFieldNameOrig);
      for (iFieldSelect = 0; iFieldSelect < oFieldOptions.length; iFieldSelect++)
      {
        oFormFieldOrig.options[iFieldSelect] = new Option(scAjaxSpecCharParser(oFieldOptions[iFieldSelect]["label"]), scAjaxSpecCharParser(oFieldOptions[iFieldSelect]["value"]));
      }
    }
    while (oFormFieldDest.length > 0)
    {
      oFormFieldDest.options[0] = null;
    }
    var aValues = new Array();
    if (null != oFieldValues)
    {
      for (iFieldSelect = 0; iFieldSelect < oFieldValues.length; iFieldSelect++)
      {
        sNewOptionLabel = oFieldValues[iFieldSelect]["label"] ? scAjaxSpecCharParser(oFieldValues[iFieldSelect]["label"]) : scAjaxSpecCharParser(oFieldValues[iFieldSelect]["value"]);
        sNewOptionValue = scAjaxSpecCharParser(oFieldValues[iFieldSelect]["value"]);
        if (sNewOptionValue.substr(0, 8) == "@NMorder")
        {
           sNewOptionValue                      = sNewOptionValue.substr(8);
           oFormFieldDest.options[iFieldSelect] = new Option(scAjaxSpecCharParser(sNewOptionLabel), sNewOptionValue);
           sNewOptionValue                      = sNewOptionValue.substr(1);
           aValues[iFieldSelect]                = sNewOptionValue;
        }
        else
        {
           aValues[iFieldSelect]                = sNewOptionValue;
           oFormFieldDest.options[iFieldSelect] = new Option(scAjaxSpecCharParser(sNewOptionLabel), sNewOptionValue);
        }
      }
    }
    for (iFieldSelect = 0; iFieldSelect < oFormFieldOrig.length; iFieldSelect++)
    {
      oFormFieldOrig.options[iFieldSelect].selected = false;
      if (scAjaxInArray(oFormFieldOrig.options[iFieldSelect].value, aValues))
      {
        oFormFieldOrig.options[iFieldSelect].disabled    = true;
        oFormFieldOrig.options[iFieldSelect].style.color = "#A0A0A0";
      }
      else
      {
        oFormFieldOrig.options[iFieldSelect].disabled = false;
      }
    }
    scAjaxSetReadonlyArrayValue(sFieldName, oFieldValues, "<br />");
  } // scAjaxSetFieldDuplosel

  function scAjaxSetFieldCheckbox(sFieldName, oFieldValues, oFieldOptions, iColNum, sHtmComp, sInnerHtml, sOptComp, sOptClass, sOptMulti, bSwitch, sEventField)
  {
	if (null == bSwitch)
	{
	  bSwitch = false;
	}
    if (document.getElementById("idAjaxCheckbox_" + sFieldName) && null != sInnerHtml)
    {
      document.getElementById("idAjaxCheckbox_" + sFieldName).innerHTML = sInnerHtml;
      return;
    }
    if (null != oFieldOptions)
    {
        scAjaxClearCheckbox(sFieldName);
    }
    if (document.F1.elements[sFieldName] && "hidden" == document.F1.elements[sFieldName].type)
    {
      scAjaxSetFieldText(sFieldName, oFieldValues, "", "", sEventField);
      return;
    }
    if (null != oFieldOptions && "" != oFieldOptions)
    {
/*      scAjaxClearCheckbox(sFieldName); */
      scAjaxRecreateOptions("Checkbox", "checkbox", sFieldName, oFieldValues, oFieldOptions, iColNum, sHtmComp, sOptComp, sOptClass, sOptMulti, bSwitch);
    }
    else
    {
      scAjaxSetCheckboxOptions(sFieldName, oFieldValues);
    }
	scAjaxSetSwitchOptions(sFieldName, "checkbox");
    scAjaxSetReadonlyArrayValue(sFieldName, oFieldValues, "<br />");
  } // scAjaxSetFieldCheckbox

  function scAjaxSetFieldRadio(sFieldName, oFieldValues, oFieldOptions, iColNum, sHtmComp, sOptComp, bSwitch, sEventField)
  {
	if (null == bSwitch)
	{
	  bSwitch = false;
	}
    if (document.F1.elements[sFieldName] && "hidden" == document.F1.elements[sFieldName].type)
    {
      scAjaxSetFieldText(sFieldName, oFieldValues, "", "", sEventField);
      return;
    }
    if (null != oFieldOptions)
    {
        scAjaxClearRadio(sFieldName);
    }
    if (null != oFieldOptions && "" != oFieldOptions)
    {
/*      scAjaxClearRadio(sFieldName); */
      scAjaxRecreateOptions("Radio", "radio", sFieldName, oFieldValues, oFieldOptions, iColNum, sHtmComp, sOptComp, "", "", bSwitch);
    }
    else
    {
      scAjaxSetRadioOptions(sFieldName, oFieldValues);
    }
	scAjaxSetSwitchOptions(sFieldName, "radio");
    scAjaxSetReadonlyArrayValue(sFieldName, oFieldValues, "<br />");
  } // scAjaxSetFieldRadio

  function scAjaxSetSwitchOptions(fieldName, fieldType)
  {
	var fieldOptions = $(".sc-ui-" + fieldType + "-" + fieldName + ".lc-switch");
	if (!fieldOptions.length) {
		return;
	}
	for (var i = 0; i < fieldOptions.length; i++) {
		if ($(fieldOptions[i]).prop("checked")) {
			$(fieldOptions[i]).lcs_on();
		}
		else {
			$(fieldOptions[i]).lcs_off();
		}
	}
  }

  function scAjaxSetFieldLabel(sFieldName, oFieldValues, oFieldOptions, sLookupCons)
  {
    sFieldValue = oFieldValues[0]["value"];
    if ("undefined" == typeof oFieldValues[0]["label"]) {
      sFieldLabel = oFieldValues[0]["value"];
    } else {
      sFieldLabel = oFieldValues[0]["label"];
    }
    sFieldLabel = scAjaxBreakLine(sFieldLabel);
    if (null != oFieldOptions)
    {
      for (iRecreate = 0; iRecreate < oFieldOptions.length; iRecreate++)
      {
        sOptText  = scAjaxSpecCharParser(oFieldOptions[iRecreate]["value"]);
        sOptValue = scAjaxSpecCharParser(oFieldOptions[iRecreate]["label"]);
        if (sFieldValue == sOptText)
        {
          sFieldLabel = sOptValue;
        }
      }
    }
    if (document.getElementById("id_ajax_label_" + sFieldName))
    {
      document.getElementById("id_ajax_label_" + sFieldName).innerHTML = scAjaxSpecCharParser(sFieldLabel);
    }
    if (document.F1.elements[sFieldName])
    {
//      document.F1.elements[sFieldName].value = scAjaxSpecCharParser(sFieldValue);
        Temp_text = scAjaxProtectBreakLine(sFieldValue);
        Temp_text = scAjaxSpecCharParser(Temp_text);
        document.F1.elements[sFieldName].value = scAjaxReturnBreakLine(Temp_text);

    }
    if (document.getElementById("id_lookup_" + sFieldName))
    {
      document.getElementById("id_lookup_" + sFieldName).innerHTML = sLookupCons;
    }
    scAjaxSetReadonlyValue(sFieldName, scAjaxSpecCharParser(sFieldLabel));
  } // scAjaxSetFieldLabel

  function scAjaxSetFieldImage(sFieldName, oFieldValues, sImgFile, sImgOrig, sImgLink, sKeepImg, sHideName)
  {
    if (!document.F1.elements[sFieldName] && !document.F1.elements[sFieldName + "[]"])
    {
      return;
    }
    if ("N" == sKeepImg && document.getElementById("id_ajax_img_"  + sFieldName))
    {
      document.getElementById("id_ajax_img_"  + sFieldName).src           = scAjaxSpecCharParser(sImgFile);
      document.getElementById("id_ajax_img_"  + sFieldName).style.display = ("" == sImgFile) ? "none" : "";
    }
    if (document.getElementById("id_ajax_link_" + sFieldName) && null != sImgLink)
    {
      document.getElementById("id_ajax_link_" + sFieldName).innerHTML = oFieldValues[0]["value"];
      document.getElementById("id_ajax_link_" + sFieldName).href      = scAjaxSpecCharParser(sImgLink);
    }
    if (document.getElementById("chk_ajax_img_" + sFieldName))
    {
      document.getElementById("chk_ajax_img_" + sFieldName).style.display = ("" == oFieldValues[0]["value"]) ? "none" : "";
    }
    if ("" == oFieldValues[0]["value"] && document.F1.elements[sFieldName + "_limpa"])
    {
      document.F1.elements[sFieldName + "_limpa"].checked = false;
    }
    if ("N" == sKeepImg && document.getElementById("txt_ajax_img_" + sFieldName))
    {
      document.getElementById("txt_ajax_img_" + sFieldName).innerHTML     = oFieldValues[0]["value"];
      document.getElementById("txt_ajax_img_" + sFieldName).style.display = ("" == oFieldValues[0]["value"] || "S" == sHideName) ? "none" : "";
    }
    if ("" != sImgOrig)
    {
      eval("if (var_ajax_img_" + sFieldName + ") var_ajax_img_" + sFieldName + " = '" + sImgOrig + "';");
      if (document.F1.elements["temp_out1_" + sFieldName])
      {
        document.F1.elements["temp_out_" + sFieldName].value = sImgFile;
        document.F1.elements["temp_out1_" + sFieldName].value = sImgOrig;
      }
      else if (document.F1.elements["temp_out_" + sFieldName])
      {
        document.F1.elements["temp_out_" + sFieldName].value = sImgOrig;
      }
    }
    if ("" != oFieldValues[0]["value"])
    {
      if (document.F1.elements[sFieldName + "_salva"]) document.F1.elements[sFieldName + "_salva"].value = oFieldValues[0]["value"];
    }
    else if (oResp && oResp["ajaxRequest"] && "navigate_form" == oResp["ajaxRequest"])
    {
      if (document.F1.elements[sFieldName + "_salva"]) document.F1.elements[sFieldName + "_salva"].value = "";
    }
    scAjaxSetReadonlyValue(sFieldName, scAjaxSpecCharParser(oFieldValues[0]["value"]));
  } // scAjaxSetFieldImage

  function scAjaxSetFieldDocument(sFieldName, oFieldValues, sDocLink, sDocIcon, sClearUpload, sDocReadonly)
  {
    if (!document.F1.elements[sFieldName] && !document.F1.elements[sFieldName + "[]"])
    {
      return;
    }
    document.getElementById("id_ajax_doc_"  + sFieldName).innerHTML = scAjaxSpecCharParser(sDocLink);
    if (document.getElementById("id_ajax_doc_icon_"  + sFieldName))
    {
      document.getElementById("id_ajax_doc_icon_"  + sFieldName).src = scAjaxSpecCharParser(sDocIcon);
    }
    if ("" == oFieldValues[0]["value"])
    {
      document.getElementById("chk_ajax_img_" + sFieldName).style.display = "none";
      document.getElementById("id_ajax_doc_" + sFieldName).style.display = "none";
    }
    else
    {
      document.getElementById("chk_ajax_img_" + sFieldName).style.display = "";
      document.getElementById("id_ajax_doc_" + sFieldName).style.display = "";
    }
    if ("" == oFieldValues[0]["value"] && document.F1.elements[sFieldName + "_limpa"])
    {
      document.F1.elements[sFieldName + "_limpa"].checked = false;
    }
    if ("S" == sClearUpload && document.F1.elements[sFieldName + "_ul_name"])
    {
      document.F1.elements[sFieldName + "_ul_name"].value = "";
    }
    if ("" != sDocLink && sDocReadonly == "S")
    {
      scAjaxSetReadonlyValue(sFieldName, sDocLink);
    }
    else
    {
      scAjaxSetReadonlyValue(sFieldName, scAjaxSpecCharParser(oFieldValues[0]["value"]));
    }
  } // scAjaxSetFieldDocument

  function scAjaxSetFieldInnerHtml(sFieldName, oFieldValues)
  {
    if (document.getElementById(sFieldName))
    {
      document.getElementById(sFieldName).innerHTML = scAjaxSpecCharParser(oFieldValues[0]["value"]);
    }
  } // scAjaxSetFieldInnerHtml

  function scAjaxSetFieldMultiUpload(sFieldName, sMULHtml)
  {
    if (!document.F1.elements[sFieldName] && !document.F1.elements[sFieldName + "[]"])
    {
      return;
    }
    $("#id_sc_loaded_" + sFieldName).html(scAjaxSpecCharParser(sMULHtml));
  } // scAjaxSetFieldMultiUpload

  function scAjaxExecFieldEditorHtml(strOption, bolUI, oField)
  {
	  	if(tinymce.majorVersion > 3)
		{
			if(strOption == 'mceAddControl')
			{
				tinymce.execCommand('mceAddEditor', bolUI, oField);
			}else
			if(strOption == 'mceRemoveControl')
			{
				tinymce.execCommand('mceRemoveEditor', bolUI, oField);
			}
		}
		else
		{
			tinyMCE.execCommand(strOption, bolUI, oField);
		}
  }

  function scAjaxSetFieldEditorHtml(sFieldName, oFieldValues)
  {
    if (!document.F1.elements[sFieldName])
    {
      return;
    }
	if(tinymce.majorVersion > 3)
	{
		var oFormField = tinyMCE.get(sFieldName);
	}
	else
	{
		var oFormField = tinyMCE.getInstanceById(sFieldName);
	}
    oFormField.setContent(scAjaxSpecCharParser(oFieldValues[0]["value"]));
    scAjaxSetReadonlyValue(sFieldName, scAjaxSpecCharParser(oFieldValues[0]["value"]));
  } // scAjaxSetFieldEditorHtml

  function scAjaxSetFieldImageHtml(sFieldName, oFieldValues, sImgHtml)
  {
    if (document.getElementById("id_imghtml_" + sFieldName))
    {
      document.getElementById("id_imghtml_" + sFieldName).innerHTML = scAjaxSpecCharParser(sImgHtml);
    }
  } // scAjaxSetFieldEditorHtml

  function scAjaxSetFieldRecurInfo(sFieldName, oFieldValues)
  {
	  var jsonData = "" != oFieldValues[0]["value"]
	               ? JSON.parse(oFieldValues[0]["value"])
				   : { repeat: "1", endon: "E", endafter: "", endin: ""};
	  $("#id_rinf_repeat_" + sFieldName).val(jsonData.repeat);
	  $(".cl_rinf_endon_" + sFieldName).filter(function(index) {return $(this).val() == jsonData.endon}).prop("checked", true),
	  $("#id_rinf_endafter_" + sFieldName).val(jsonData.endafter);
	  $("#id_rinf_endin_" + sFieldName).val(jsonData.endin);
	  scAjaxSetReadonlyValue(sFieldName, scAjaxSpecCharParser(oFieldValues[0]["value"]));
  } // scAjaxSetFieldRecurInfo

  function scAjaxSetFieldSignature(sFieldName, oFieldValues)
  {
	var fieldValue = scAjaxSpecCharParser(oFieldValues[0]['value']);
	if ("data:image/png;base64," != fieldValue.substr(0, 22) && "data:image/jsignature;base30," != fieldValue.substr(0, 29))
	{
		scJQSignatureClear(sFieldName);
		return;
	}
	$("#id_sc_field_" + sFieldName).val(fieldValue);
	scJQSignatureRedraw(sFieldName);
  } // scAjaxSetFieldSignature

  function scAjaxSetFieldRating(sFieldName, oFieldValues, thisRow)
  {
	$("#id_sc_field_" + sFieldName).val(oFieldValues[0]['value']);
	if ("" != thisRow) {
      sFieldName = sFieldName.substr(0, sFieldName.lastIndexOf("_") + 1);
	}
	scJQRatingRedraw(sFieldName, thisRow);
  } // scAjaxSetFieldRating

  function scAjaxSetCheckboxOptions(sFieldName, oFieldValues)
  {
    if (!document.F1.elements[sFieldName] && !document.F1.elements[sFieldName + "[]"] && !document.F1.elements[sFieldName + "[0]"])
    {
      return;
    }
    var aValues    = new Array();
    if (null != oFieldValues)
    {
      for (iFieldSelect = 0; iFieldSelect < oFieldValues.length; iFieldSelect++)
      {
        aValues[iFieldSelect] = scAjaxSpecCharParser(oFieldValues[iFieldSelect]["value"]);
      }
    }
    if (document.F1.elements[sFieldName + "[]"])
    {
      var oFormField = document.F1.elements[sFieldName + "[]"];
      if (oFormField.length)
      {
        for (iFieldCheckbox = 0; iFieldCheckbox < oFormField.length; iFieldCheckbox++)
        {
          if (scAjaxInArray(oFormField[iFieldCheckbox].value, aValues))
          {
            oFormField[iFieldCheckbox].checked = true;
          }
          else
          {
            oFormField[iFieldCheckbox].checked = false;
          }
        }
      }
      else
      {
        if (scAjaxInArray(oFormField.value, aValues))
        {
          oFormField.checked = true;
        }
        else
        {
          oFormField.checked = false;
        }
      }
    }
    else if (document.F1.elements[sFieldName + "[0]"])
    {
      for (iFieldCheckbox = 0; iFieldCheckbox < document.F1.elements.length; iFieldCheckbox++)
      {
        oFormElement = document.F1.elements[iFieldCheckbox];
        if (sFieldName + "[" == oFormElement.name.substr(0, sFieldName.length + 1) && scAjaxInArray(oFormElement.value, aValues))
        {
          oFormElement.checked = true;
        }
        else if (sFieldName + "[" == oFormElement.name.substr(0, sFieldName.length + 1))
        {
          oFormElement.checked = false;
        }
      }
    }
    else
    {
      oFormElement = document.F1.elements[sFieldName];
      if (scAjaxInArray(oFormElement.value, aValues))
      {
        oFormElement.checked = true;
      }
      else
      {
        oFormElement.checked = false;
      }
    }
  } // scAjaxSetCheckboxOptions

  function scAjaxSetRadioOptions(sFieldName, oFieldValues)
  {
    if (!document.F1.elements[sFieldName])
    {
      return;
    }
    var oFormField = document.F1.elements[sFieldName];
    var aValues    = new Array();
    if (null != oFieldValues)
    {
      for (iFieldSelect = 0; iFieldSelect < oFieldValues.length; iFieldSelect++)
      {
        aValues[iFieldSelect] = scAjaxSpecCharParser(oFieldValues[iFieldSelect]["value"]);
      }
    }
    for (iFieldRadio = 0; iFieldRadio < oFormField.length; iFieldRadio++)
    {
      oFormField[iFieldRadio].checked = false;
    }
    for (iFieldRadio = 0; iFieldRadio < oFormField.length; iFieldRadio++)
    {
      if (scAjaxInArray(oFormField[iFieldRadio].value, aValues))
      {
        oFormField[iFieldRadio].checked = true;
      }
    }
  } // scAjaxSetRadioOptions

  function scAjaxSetReadonlyValue(sFieldName, sFieldValue)
  {
    if (document.getElementById("id_read_on_" + sFieldName))
    {
      document.getElementById("id_read_on_" + sFieldName).innerHTML = sFieldValue;
    }
  } // scAjaxSetReadonlyValue

  function scAjaxSetReadonlyArrayValue(sFieldName, oFieldValues, sDelim)
  {
    if (null == oFieldValues)
    {
      return;
    }
    if (null == sDelim)
    {
      sDelim = " ";
    }
    sReadLabel = "";
    for (iReadArray = 0; iReadArray < oFieldValues.length; iReadArray++)
    {
      if (oFieldValues[iReadArray]["label"])
      {
        if ("" != sReadLabel)
        {
          sReadLabel += sDelim;
        }
        sReadLabel += oFieldValues[iReadArray]["label"];
      }
      else if (oFieldValues[iReadArray]["value"])
      {
        if ("" != sReadLabel)
        {
          sReadLabel += sDelim;
        }
        sReadLabel += oFieldValues[iReadArray]["value"];
      }
    }
    scAjaxSetReadonlyValue(sFieldName, sReadLabel);
  } // scAjaxSetReadonlyArrayValue

  function scAjaxGetFieldValue(sFieldGet)
  {
    sValue = "";
    if (!oResp["fldList"])
    {
      return sValue;
    }
    for (iFieldValue = 0; iFieldValue < oResp["fldList"].length; iFieldValue++)
    {
      var sFieldName  = oResp["fldList"][iFieldValue]["fldName"];
      if (oResp["fldList"][iFieldValue]["valList"])
      {
        var oFieldValues = oResp["fldList"][iFieldValue]["valList"];
        if (0 == oFieldValues.length)
        {
          oFieldValues = null;
        }
      }
      else
      {
        var oFieldValues = null;
      }
      if (sFieldGet == sFieldName && null != oFieldValues)
      {
        if (1 == oFieldValues.length)
        {
          sValue = scAjaxSpecCharParser(oFieldValues[0]["value"]);
        }
        else
        {
          sValue = new Array();
          for (jFieldValue = 0; jFieldValue < oFieldValues.length; jFieldValue++)
          {
            sValue[jFieldValue] = scAjaxSpecCharParser(oFieldValues[jFieldValue]["value"]);
          }
        }
      }
    }
    return sValue;
  } // scAjaxGetFieldValue

  function scAjaxGetKeyValue(sFieldGet)
  {
    sValue = "";
    if (!oResp["fldList"])
    {
      return sValue;
    }
    for (iKeyValue = 0; iKeyValue < oResp["fldList"].length; iKeyValue++)
    {
      var sFieldName = oResp["fldList"][iKeyValue]["fldName"];
      if (sFieldGet == sFieldName)
      {
        if (oResp["fldList"][iKeyValue]["keyVal"])
        {
          return scAjaxSpecCharParser(oResp["fldList"][iKeyValue]["keyVal"]);
        }
        else
        {
          return scAjaxGetFieldValue(sFieldGet);
        }
      }
    }
    return sValue;
  } // scAjaxGetKeyValue

  function scAjaxGetLineNumber()
  {
    sLineNumber = "";
    if (oResp["errList"])
    {
      for (iLineNumber = 0; iLineNumber < oResp["errList"].length; iLineNumber++)
      {
        if (oResp["errList"][iLineNumber]["numLinha"])
        {
          sLineNumber = oResp["errList"][iLineNumber]["numLinha"];
        }
      }
      return sLineNumber;
    }
    if (oResp["fldList"])
    {
      return oResp["fldList"][0]["numLinha"];
    }
    if (oResp["msgDisplay"])
    {
      return oResp["msgDisplay"]["numLinha"];
    }
    return sLineNumber;
  } // scAjaxGetLineNumber

  function scAjaxFieldExists(sFieldGet)
  {
    bExists = false;
    if (!oResp["fldList"])
    {
      return bExists;
    }
    for (iFieldValue = 0; iFieldValue < oResp["fldList"].length; iFieldValue++)
    {
      var sFieldName  = oResp["fldList"][iFieldValue]["fldName"];
      if (oResp["fldList"][iFieldValue]["valList"])
      {
        var oFieldValues = oResp["fldList"][iFieldValue]["valList"];
        if (0 == oFieldValues.length)
        {
          oFieldValues = null;
        }
      }
      else
      {
        var oFieldValues = null;
      }
      if (sFieldGet == sFieldName && null != oFieldValues)
      {
        bExists = true;
      }
    }
    return bExists;
  } // scAjaxFieldExists

  function scAjaxGetFieldText(sFieldName)
  {
    $oHidden = $("input[name='" + sFieldName + "']");
    if (!$oHidden.length)
    {
      $oHidden = $("input[name='" + sFieldName + "_']");
    }
    if ($oHidden.length)
    {
      for (var i = 0; i < $oHidden.length; i++)
      {
        if ("hidden" == $oHidden[i].type && $oHidden[i].form && $oHidden[i].form.name && "F1" == $oHidden[i].form.name)
        {
          return scAjaxSpecCharProtect($oHidden[i].value);//.replace(/[+]/g, "__NM_PLUS__");
        }
      }
    }
    $oField = $("#id_sc_field_" + sFieldName);
    if(!$oField.length)
    {
      $oField = $("#id_sc_field_" + sFieldName + "_");
    }
    if ($oField.length && "select" != $oField[0].type.substr(0, 6))
    {
      return scAjaxSpecCharProtect($oField.val());//.replace(/[+]/g, "__NM_PLUS__");
    }
    else if (document.F1.elements[sFieldName])
    {
      return scAjaxSpecCharProtect(document.F1.elements[sFieldName].value);//.replace(/[+]/g, "__NM_PLUS__");
    }
    else if (document.F1.elements[sFieldName + '_'])
    {
      return scAjaxSpecCharProtect(document.F1.elements[sFieldName + '_'].value);//.replace(/[+]/g, "__NM_PLUS__");
    }
    else
    {
      return '';
    }
  } // scAjaxGetFieldText

  function scAjaxGetFieldHidden(sFieldName)
  {
    for( i= 0; i < document.F1.elements.length; i++)
    {
       if (document.F1.elements[i].name == sFieldName)
       {
          return scAjaxSpecCharProtect(document.F1.elements[i].value);//.replace(/[+]/g, "__NM_PLUS__");
       }
    }
//    return document.F1.elements[sFieldName].value.replace(/[+]/g, "__NM_PLUS__");
  } // scAjaxGetFieldHidden

  function scAjaxGetFieldSelect(sFieldName)
  {
    sFieldNameHtml = sFieldName;
    if (!document.F1.elements[sFieldName] && !document.F1.elements[sFieldName + "[]"])
    {
      return "";
    }
    if (!document.F1.elements[sFieldName] && document.F1.elements[sFieldName + "[]"])
    {
      sFieldNameHtml += "[]";
    }
    if ("hidden" == document.F1.elements[sFieldNameHtml].type)
    {
      return scAjaxGetFieldHidden(sFieldNameHtml);
    }
    var oFormField = document.F1.elements[sFieldNameHtml];
    var iSelected  = oFormField.selectedIndex;
    if (-1 < iSelected)
    {
      return scAjaxSpecCharProtect(oFormField.options[iSelected].value);//.replace(/[+]/g, "__NM_PLUS__");
    }
    else
    {
      return "";
    }
  } // scAjaxGetFieldSelect

  function scAjaxGetFieldSelectMult(sFieldName, sFieldDelim)
  {
    sFieldNameHtml = sFieldName;
    if (!document.F1.elements[sFieldName] && document.F1.elements[sFieldName + "[]"])
    {
      sFieldNameHtml += "[]";
    }
    if ("hidden" == document.F1.elements[sFieldNameHtml].type)
    {
      return scAjaxGetFieldHidden(sFieldNameHtml);
    }
    var oFormField = document.F1.elements[sFieldNameHtml];
    var sFieldVals = "";
    for (iFieldSelect = 0; iFieldSelect < oFormField.length; iFieldSelect++)
    {
      if (oFormField[iFieldSelect].selected)
      {
        if ("" != sFieldVals)
        {
          sFieldVals += sFieldDelim;
        }
        sFieldVals += scAjaxSpecCharProtect(oFormField[iFieldSelect].value);//.replace(/[+]/g, "__NM_PLUS__");
      }
    }
    return sFieldVals;
  } // scAjaxGetFieldSelectMult

  function scAjaxGetFieldCheckbox(sFieldName, sDelim)
  {
    var aValues = new Array();
    var sValue  = "";
    if (!document.F1.elements[sFieldName] && !document.F1.elements[sFieldName + "[]"] && !document.F1.elements[sFieldName + "[0]"])
    {
      return sValue;
    }
    if (document.F1.elements[sFieldName + "[]"] && "hidden" == document.F1.elements[sFieldName + "[]"].type)
    {
      return scAjaxGetFieldHidden(sFieldName + "[]");
    }
    if (document.F1.elements[sFieldName] && "hidden" == document.F1.elements[sFieldName].type)
    {
      return scAjaxGetFieldHidden(sFieldName);
    }
    if (document.F1.elements[sFieldName + "[]"])
    {
      var oFormField = document.F1.elements[sFieldName + "[]"];
      if (oFormField.length)
      {
        for (iFieldCheck = 0; iFieldCheck < oFormField.length; iFieldCheck++)
        {
          if (oFormField[iFieldCheck].checked)
          {
            aValues[aValues.length] = oFormField[iFieldCheck].value;
          }
        }
      }
      else
      {
        if (oFormField.checked)
        {
          aValues[aValues.length] = oFormField.value;
        }
      }
    }
    else
    {
      for (iFieldCheck = 0; iFieldCheck < document.F1.elements.length; iFieldCheck++)
      {
        oFormElement = document.F1.elements[iFieldCheck];
        if (sFieldName + "[" == oFormElement.name.substr(0, sFieldName.length + 1) && oFormElement.checked)
        {
          aValues[aValues.length] = oFormElement.value;
        }
        else if (sFieldName == oFormElement.name && oFormElement.checked)
        {
          aValues[aValues.length] = oFormElement.value;
        }
      }
    }
    for (iFieldCheck = 0; iFieldCheck < aValues.length; iFieldCheck++)
    {
      sValue += scAjaxSpecCharProtect(aValues[iFieldCheck]);//.replace(/[+]/g, "__NM_PLUS__");
      if (iFieldCheck + 1 != aValues.length)
      {
        sValue += sDelim;
      }
    }
    return sValue;
  } // scAjaxGetFieldCheckbox

  function scAjaxGetFieldRadio(sFieldName)
  {
    if ("hidden" == document.F1.elements[sFieldName].type)
    {
      return scAjaxGetFieldHidden(sFieldName);
    }
    var sValue = "";
    if (!document.F1.elements[sFieldName])
    {
      return sValue;
    }
    var oFormField = document.F1.elements[sFieldName];
    if (!oFormField.length)
    {
        var sc_cmp_radio = eval("document.F1." + sFieldName);
        if (sc_cmp_radio.checked)
        {
           sValue = scAjaxSpecCharProtect(sc_cmp_radio.value);//.replace(/[+]/g, "__NM_PLUS__");
        }
    }
    else
    {
      for (iFieldRadio = 0; iFieldRadio < oFormField.length; iFieldRadio++)
      {
        if (oFormField[iFieldRadio].checked)
        {
          sValue = scAjaxSpecCharProtect(oFormField[iFieldRadio].value);//.replace(/[+]/g, "__NM_PLUS__");
        }
      }
    }
    return sValue;
  } // scAjaxGetFieldRadio

  function scAjaxGetFieldEditorHtml(sFieldName)
  {
    if ("hidden" == document.F1.elements[sFieldName].type)
    {
      return scAjaxGetFieldHidden(sFieldName);
    }
    var sValue = "";
    if (!document.F1.elements[sFieldName])
    {
      return sValue;
    }

	if(tinymce.majorVersion > 3)
	{
		var oFormField = tinyMCE.get(sFieldName);
	}
	else
	{
		var oFormField = tinyMCE.getInstanceById(sFieldName);
	}
    return scAjaxSpecCharParser(scAjaxSpecCharProtect(oFormField.getContent()));//.replace(/[+]/g, "__NM_PLUS__"));
  } // scAjaxGetFieldEditorHtml

  function scAjaxGetFieldSignature(sFieldName)
  {
    var signatureData = $("#sc-id-sign-" + sFieldName).jSignature("getData", "base30");
	$("#id_sc_field_" + sFieldName).val("data:" + signatureData[0] + "," + signatureData[1]);
	return $("#id_sc_field_" + sFieldName).val();
  } // scAjaxGetFieldEditorHtml

  function scAjaxGetFieldRecurInfo(sFieldName)
  {
	  var repeatInList = $(".cl_rinf_repeatin_" + sFieldName).filter(":checked"), repeatInValues = [], jsonData, i;
	  for (i = 0; i < repeatInList.length; i++) {
		  repeatInValues.push($(repeatInList[i]).val());
	  }
	  jsonData = {
		  repeat: $("#id_rinf_repeat_" + sFieldName).val(),
		  repeatin: repeatInValues.join(";"),
		  endon: $(".cl_rinf_endon_" + sFieldName).filter(":checked").val(),
		  endafter: $("#id_rinf_endafter_" + sFieldName).val(),
		  endin: $("#id_rinf_endin_" + sFieldName).val()
	  };
	  return JSON.stringify(jsonData);
  } // scAjaxGetFieldRecurInfo

  function scAjaxDoNothing(e)
  {
  } // scAjaxDoNothing

  function scAjaxInArray(mVal, aList)
  {
    for (iInArray = 0; iInArray < aList.length; iInArray++)
    {
      if (aList[iInArray] == mVal)
      {
        return true;
      }
    }
    return false;
  } // scAjaxInArray

  function scAjaxSpecCharParser(sParseString)
  {
    if (null == sParseString) {
      return "";
    }
    var ta = document.createElement("textarea");
    ta.innerHTML = sParseString.replace(/</g, "&lt;").replace(/>/g, "&gt;");
    return ta.value;
  } // scAjaxSpecCharParser

  function scAjaxSpecCharProtect(sOriginal)
  {
        var sProtected;
        sProtected = sOriginal.replace(/[+]/g, "__NM_PLUS__");
        sProtected = sProtected.replace(/[%]/g, "__NM_PERC__");
        return sProtected;
  } // scAjaxSpecCharProtect

  function scAjaxRecreateOptions(sFieldType, sHtmlType, sFieldName, oFieldValues, oFieldOptions, iColNum, sHtmComp, sOptComp, sOptClass, sOptMulti, bSwitch)
  {
    var sSuffix  = ("checkbox" == sHtmlType) ? "[]" : "";
    var sDivName = "idAjax" + sFieldType + "_" + sFieldName;
    var sDivText = "";
    var iCntLine = 0;
    var aValues  = new Array();
    var sClass;
    var markChangedClass;
    if (null != oFieldValues)
    {
      for (iRecreate = 0; iRecreate < oFieldValues.length; iRecreate++)
      {
        aValues[iRecreate] = scAjaxSpecCharParser(oFieldValues[iRecreate]["value"]);
      }
    }
    sDivText += "<table border=0>";
    if ("checkbox" == sHtmlType)
    {
        markChangedClass = "sc-ui-checkbox-" + sFieldName;
    }
    if ("radio" == sHtmlType)
    {
        markChangedClass = "sc-ui-radio-" + sFieldName;
    }
    for (iRecreate = 0; iRecreate < oFieldOptions.length; iRecreate++)
    {
        sOptText  = scAjaxSpecCharParser(oFieldOptions[iRecreate]["label"]);
        sOptValue = scAjaxSpecCharParser(oFieldOptions[iRecreate]["value"]);
        if (0 == iCntLine)
        {
            sDivText += "<tr>";
        }
        iCntLine++;
        if ("" != sOptClass)
        {
            sClass = " class=\"" + sOptClass;
            if ("" != sOptMulti)
            {
                sClass += " " + sOptClass + sOptMulti;
            }
            if ("" != markChangedClass)
            {
                sClass += " " + markChangedClass;
            }
            sClass += "\"";
        }
        else
        {
            sClass = " class=\"";
            if ("" != markChangedClass)
            {
                sClass += " " + markChangedClass;
            }
            sClass += "\"";
        }
        if (sHtmComp == null)
        {
            sHtmComp = "";
        }
        sChecked  = (scAjaxInArray(sOptValue, aValues)) ? " checked" : "";
        sDivText += "<td class=\"scFormDataFontOdd\">";
		if (bSwitch)
		{
			sDivText += "<div class=\"sc ";
			if ("Checkbox" == sFieldType)
			{
				sDivText += "switch";
			}
			else
			{
				sDivText += "radio";
			}
			sDivText += "\">";
		}
        sDivText += "<input id=\"id-opt-" + sFieldName + "-"  + iRecreate + "\" type=\"" + sHtmlType + "\" name=\"" + sFieldName + sSuffix + "\" value=\"" + sOptValue + "\"" + sChecked + " " + sHtmComp + " " + sOptComp + sClass + ">";
		if (bSwitch)
		{
			sDivText += "<span></span>";
		}
        sDivText += "<label for=\"id-opt-" + sFieldName + "-"  + iRecreate + "\">" + sOptText + "</label>";
		if (bSwitch)
		{
			sDivText += "</div>";
		}
        sDivText += "</td>";
        if (iColNum == iCntLine)
        {
            sDivText += "</tr>";
            iCntLine  = 0;
        }
    }
    sDivText += "</table>";
    document.getElementById(sDivName).innerHTML = sDivText;
    if ("" != markChangedClass)
    {
      $("." + markChangedClass).on("click", function() { scMarkFormAsChanged(); });
    }
  } // scAjaxRecreateOptions

  function scAjaxProcOn(bForce)
  {
    if (null == bForce)
    {
      bForce = false;
    }
    if (document.getElementById("id_div_process"))
    {
      if ($ && $.blockUI && !bForce)
      {
        $.blockUI({
          message: $("#id_div_process_block"),
          overlayCSS: { backgroundColor: sc_ajaxBg },
          css: {
            borderColor: sc_ajaxBordC,
            borderStyle: sc_ajaxBordS,
            borderWidth: sc_ajaxBordW
          }
        });
      }
      else
      {
        document.getElementById("id_div_process").style.display = "";
        document.getElementById("id_fatal_error").style.display = "none";
        if (null != scCenterElement)
        {
          scCenterElement(document.getElementById("id_div_process"));
        }
      }
    }
  } // scAjaxProcOn

  function scAjaxProcOff(bForce)
  {
    if (null == bForce)
    {
      bForce = false;
    }
    if (document.getElementById("id_div_process"))
    {
      if ($ && $.unblockUI && !bForce)
      {
        $.unblockUI();
      }
      else
      {
        document.getElementById("id_div_process").style.display = "none";
      }
    }
  } // scAjaxProcOff

  function scAjaxSetMaster()
  {
    if (!oResp["masterValue"])
    {
      return;
    }
	if (scMasterDetailParentIframe && "" != scMasterDetailParentIframe)
	{
      var dbParentFrame = $(parent.document).find("[name='" + scMasterDetailParentIframe + "']");
	  if (!dbParentFrame || !dbParentFrame[0] || !dbParentFrame[0].contentWindow.scAjaxDetailValue)
	  {
		return;
	  }
      for (iMaster = 0; iMaster < oResp["masterValue"].length; iMaster++)
      {
        dbParentFrame[0].contentWindow.scAjaxDetailValue(oResp["masterValue"][iMaster]["index"], oResp["masterValue"][iMaster]["value"]);
      }
	}
    if (!parent || !parent.scAjaxDetailValue)
    {
      return;
    }
    for (iMaster = 0; iMaster < oResp["masterValue"].length; iMaster++)
    {
      parent.scAjaxDetailValue(oResp["masterValue"][iMaster]["index"], oResp["masterValue"][iMaster]["value"]);
    }
  } // scAjaxSetMaster

  function scAjaxSetFocus()
  {
    if (!oResp["setFocus"] && '' == scFocusFirstErrorName)
    {
      return;
    }
    sFieldName = oResp["setFocus"];
    if (document.F1.elements[sFieldName])
    {
        scFocusField(sFieldName);
    }
    scAjaxFocusError();
  } // scAjaxSetFocus

  function scAjaxFocusError()
  {
    if ('' != scFocusFirstErrorName)
    {
      scFocusField(scFocusFirstErrorName);
      scFocusFirstErrorName = '';
    }
  } // scAjaxFocusError

  function scAjaxSetNavStatus(sBarPos)
  {
    if (!oResp["navStatus"])
    {
      return;
    }
    sNavRet = "S";
    sNavAva = "S";
    if (oResp["navStatus"]["ret"])
    {
      sNavRet = oResp["navStatus"]["ret"];
    }
    if (oResp["navStatus"]["ava"])
    {
      sNavAva = oResp["navStatus"]["ava"];
    }
    if ("S" != sNavRet && "N" != sNavRet)
    {
      sNavRet = "S";
    }
    if ("S" != sNavAva && "N" != sNavAva)
    {
      sNavAva = "S";
    }
    Nav_permite_ret = sNavRet;
    Nav_permite_ava = sNavAva;
    nav_atualiza(Nav_permite_ret, Nav_permite_ava, sBarPos);
  } // scAjaxSetNavStatus

  function scAjaxSetSummary()
  {
    if (!oResp["navSummary"])
    {
      return;
    }
    sreg_ini = oResp["navSummary"].reg_ini;
    sreg_qtd = oResp["navSummary"].reg_qtd;
    sreg_tot = oResp["navSummary"].reg_tot;
    summary_atualiza(sreg_ini, sreg_qtd, sreg_tot);
  } // scAjaxSetSummary

  function scAjaxSetNavpage()
  {
    navpage_atualiza(oResp["navPage"]);
  } // scAjaxSetNavpage


  function scAjaxRedir(oTemp)
  {
    if (oTemp && oTemp != null)
    {
        oResp = oTemp;
    }
    if (!oResp["redirInfo"])
    {
      return;
    }
    sMetodo = oResp["redirInfo"]["metodo"];
    sAction = oResp["redirInfo"]["action"];
    if ("location" == sMetodo)
    {
      if ("parent.parent" == oResp["redirInfo"]["target"])
      {
        parent.parent.location = sAction;
      }
      else if ("parent" == oResp["redirInfo"]["target"])
      {
        parent.location = sAction;
      }
      else if ("_blank" == oResp["redirInfo"]["target"])
      {
        window.open(sAction, "_blank");
      }
      else
      {
        document.location = sAction;
      }
    }
    else if ("html" == sMetodo)
    {
        document.write(scAjaxSpecCharParser(oResp["redirInfo"]["action"]));
    }
    else
    {
      if (oResp["redirInfo"]["target"] == "modal")
      {
          tb_show('', sAction + '?script_case_init=' +  oResp["redirInfo"]["script_case_init"] + '&script_case_session=<?php echo session_id() ?>&nmgp_parms=' + oResp["redirInfo"]["nmgp_parms"] + '&nmgp_outra_jan=true&nmgp_url_saida=modal&NMSC_modal=ok&TB_iframe=true&modal=true&height=' +  oResp["redirInfo"]["h_modal"] + '&width=' + oResp["redirInfo"]["w_modal"], '');
          return;
      }
      sFormRedir = (oResp["redirInfo"]["nmgp_outra_jan"]) ? "form_ajax_redir_1" : "form_ajax_redir_2";
      document.forms[sFormRedir].action           = sAction;
      document.forms[sFormRedir].target           = oResp["redirInfo"]["target"];
      document.forms[sFormRedir].nmgp_parms.value = oResp["redirInfo"]["nmgp_parms"];
      if ("form_ajax_redir_1" == sFormRedir)
      {
        document.forms[sFormRedir].nmgp_outra_jan.value = oResp["redirInfo"]["nmgp_outra_jan"];
      }
      else
      {
        document.forms[sFormRedir].nmgp_url_saida.value   = oResp["redirInfo"]["nmgp_url_saida"];
        document.forms[sFormRedir].script_case_init.value = oResp["redirInfo"]["script_case_init"];
      }
      document.forms[sFormRedir].submit();
    }
  } // scAjaxRedir

  function scAjaxSetDisplay(bReset)
  {
    if (null == bReset)
    {
      bReset = false;
    }
    var aDispData = new Array();
    var aDispCont = {};
    var vertButton;
    if (bReset)
    {
      for (iDisplay = 0; iDisplay < ajax_block_list.length; iDisplay++)
      {
        aDispCont[ajax_block_list[iDisplay]] = aDispData.length;
        aDispData[aDispData.length] = new Array(ajax_block_id[ajax_block_list[iDisplay]], "on");
      }
      for (iDisplay = 0; iDisplay < ajax_field_list.length; iDisplay++)
      {
        if (ajax_field_id[ajax_field_list[iDisplay]])
        {
          aFieldIds = ajax_field_id[ajax_field_list[iDisplay]];
          for (iDisplay2 = 0; iDisplay2 < aFieldIds.length; iDisplay2++)
          {
            aDispCont[aFieldIds[iDisplay2]] = aDispData.length;
            aDispData[aDispData.length] = new Array(aFieldIds[iDisplay2], "on");
          }
        }
      }
    }
	var blockDisplay = {};
    if (oResp["blockDisplay"])
    {
      for (iDisplay = 0; iDisplay < oResp["blockDisplay"].length; iDisplay++)
      {
        if (bReset)
        {
          aDispData[ aDispCont[ oResp["blockDisplay"][iDisplay][0] ] ][1] = oResp["blockDisplay"][iDisplay][1];
        }
        else
        {
          aDispData[aDispData.length] = new Array(ajax_block_id[ oResp["blockDisplay"][iDisplay][0] ], oResp["blockDisplay"][iDisplay][1]);
        }
		blockDisplay[ oResp["blockDisplay"][iDisplay][0] ] = oResp["blockDisplay"][iDisplay][1];
      }
	  //scCheckPagesWithoutBlock();
    }
	var fieldDisplay = {};
    if (oResp["fieldDisplay"])
    {
      for (iDisplay = 0; iDisplay < oResp["fieldDisplay"].length; iDisplay++)
      {
        for (iDisplay2 = 1; iDisplay2 < ajax_field_mult[ oResp["fieldDisplay"][iDisplay][0] ].length; iDisplay2++)
        {
          aFieldIds = ajax_field_id[ ajax_field_mult[ oResp["fieldDisplay"][iDisplay][0] ][iDisplay2] ];
          for (iDisplay3 = 0; iDisplay3 < aFieldIds.length; iDisplay3++)
          {
            if (bReset)
            {
              aDispData[ aDispCont[ aFieldIds[iDisplay3] ] ][1] = oResp["fieldDisplay"][iDisplay][1];
            }
            else
            {
              aDispData[aDispData.length] = new Array(aFieldIds[iDisplay3], oResp["fieldDisplay"][iDisplay][1]);
            }
			if ("hidden_field_data_" == aFieldIds[iDisplay3].substr(0, 18)) {
			  fieldDisplay[ aFieldIds[iDisplay3].substr(18) ] = oResp["fieldDisplay"][iDisplay][1];
			}
          }
        }
      }
    }
    if (oResp["buttonDisplay"])
    {
      for (iDisplay = 0; iDisplay < oResp["buttonDisplay"].length; iDisplay++)
      {
        var sBtnName2 = "";
        switch (oResp["buttonDisplay"][iDisplay][0])
        {
          case "first": var sBtnName = "sc_b_ini"; break;
          case "back": var sBtnName = "sc_b_ret"; break;
          case "forward": var sBtnName = "sc_b_avc"; break;
          case "last": var sBtnName = "sc_b_fim"; break;
          case "insert": var sBtnName = "sc_b_ins"; break;
          case "update": var sBtnName = "sc_b_upd"; break;
          case "delete": var sBtnName = "sc_b_del"; break;
          default: var sBtnName = "sc_b_" + oResp["buttonDisplay"][iDisplay][0]; sBtnName2 = "sc_" + oResp["buttonDisplay"][iDisplay][0]; sBtnName3 = "gbl_sc_" + oResp["buttonDisplay"][iDisplay][0]; break;
        }
        if ("sc_b_ini" == sBtnName || "sc_b_ret" == sBtnName || "sc_b_avc" == sBtnName || "sc_b_fim" == sBtnName)
        {
          scAjaxNavigateButtonDisplay(sBtnName, oResp["buttonDisplay"][iDisplay][1]);
        }
        else
        {
          aDispData[aDispData.length] = new Array(sBtnName, oResp["buttonDisplay"][iDisplay][1]);
          aDispData[aDispData.length] = new Array(sBtnName + "_t", oResp["buttonDisplay"][iDisplay][1]);
          aDispData[aDispData.length] = new Array(sBtnName + "_b", oResp["buttonDisplay"][iDisplay][1]);
        }
        if ("" != sBtnName2)
        {
          aDispData[aDispData.length] = new Array(sBtnName2, oResp["buttonDisplay"][iDisplay][1]);
          aDispData[aDispData.length] = new Array(sBtnName2 + "_top", oResp["buttonDisplay"][iDisplay][1]);
          aDispData[aDispData.length] = new Array(sBtnName2 + "_bot", oResp["buttonDisplay"][iDisplay][1]);
        }
        if ("" != sBtnName3)
        {
          aDispData[aDispData.length] = new Array(sBtnName3, oResp["buttonDisplay"][iDisplay][1]);
          aDispData[aDispData.length] = new Array(sBtnName3 + "_top", oResp["buttonDisplay"][iDisplay][1]);
          aDispData[aDispData.length] = new Array(sBtnName3 + "_bot", oResp["buttonDisplay"][iDisplay][1]);
        }
      }
    }
    if (oResp["buttonDisplayVert"])
    {
      for (iDisplay = 0; iDisplay < oResp["buttonDisplayVert"].length; iDisplay++)
      {
        vertButton = oResp["buttonDisplayVert"][iDisplay];
        aDispData[aDispData.length] = new Array("sc_exc_line_" + vertButton.seq, vertButton.delete);
        if (vertButton.gridView)
        {
          aDispData[aDispData.length] = new Array("sc_open_line_" + vertButton.seq, vertButton.update);
        }
        else
        {
          aDispData[aDispData.length] = new Array("sc_upd_line_" + vertButton.seq, vertButton.update);
        }
      }
    }
    for (iDisplay = 0; iDisplay < aDispData.length; iDisplay++)
    {
      scAjaxElementDisplay(aDispData[iDisplay][0], aDispData[iDisplay][1]);
    }
	for (var blockId in blockDisplay) {
		displayChange_block(blockId, blockDisplay[blockId]);
	}
	for (var fieldId in fieldDisplay) {
		displayChange_field(fieldId, "", fieldDisplay[fieldId]);
	}
  } // scAjaxSetDisplay

  function scAjaxNavigateButtonDisplay(sButton, sStatus)
  {
    sButton2 = sButton + "_off";

    if ("off" == sStatus)
    {
      sStatus2 = "off";
    }
    else
    {
      if ("sc_b_ini" == sButton || "sc_b_ret" == sButton)
      {
        if ("S" == Nav_permite_ret)
        {
          sStatus  = "on";
          sStatus2 = "off";
        }
        else
        {
          sStatus  = "off";
          sStatus2 = "on";
        }
      }
      else
      {
        if ("S" == Nav_permite_ava)
        {
          sStatus  = "on";
          sStatus2 = "off";
        }
        else
        {
          sStatus  = "off";
          sStatus2 = "on";
        }
      }
    }

    scAjaxElementDisplay(sButton        , sStatus);
    scAjaxElementDisplay(sButton + "_t" , sStatus);
    scAjaxElementDisplay(sButton + "_b" , sStatus);
    scAjaxElementDisplay(sButton2       , sStatus2);
    scAjaxElementDisplay(sButton2 + "_t", sStatus2);
    scAjaxElementDisplay(sButton2 + "_b", sStatus2);
  } // scAjaxNavigateButtonDisplay

  function scAjaxElementDisplay(sElement, sAction)
  {
    if (ajax_block_tab && ajax_block_tab[sElement] && "" != ajax_block_tab[sElement])
    {
      scAjaxElementDisplay(ajax_block_tab[sElement], sAction);
    }
    if (document.getElementById(sElement))
    {

      if("off" == sAction)
      {
        $('#' + sElement).hide();
      }
      else
      {
        $('#' + sElement).show();
      }
      if (document.getElementById(sElement + "_dumb"))
      {
        if("off" == sAction)
        {
          $('#' + sElement + "_dumb").show();
        }
        else
        {
          $('#' + sElement + "_dumb").hide();
        }
      }
    }
  } // scAjaxElementDisplay

  function scAjaxSetLabel(bReset)
  {
    if (null == bReset)
    {
      bReset = false;
    }
    if (bReset)
    {
      for (iLabel = 0; iLabel < ajax_field_list.length; iLabel++)
      {
        if (ajax_field_list[iLabel] && ajax_error_list[ajax_field_list[iLabel]])
        {
          scAjaxFieldLabel(ajax_field_list[iLabel], ajax_error_list[ajax_field_list[iLabel]]["label"]);
        }
      }
    }
    if (oResp["fieldLabel"])
    {
      for (iLabel = 0; iLabel < oResp["fieldLabel"].length; iLabel++)
      {
        scAjaxFieldLabel(oResp["fieldLabel"][iLabel][0], scAjaxSpecCharParser(oResp["fieldLabel"][iLabel][1]));
      }
    }
  } // scAjaxSetLabel

  function scAjaxFieldLabel(sField, sLabel)
  {
    if (document.getElementById("id_label_" + sField))
    {
      if (document.getElementById("id_label_" + sField).innerHTML != sLabel)
      {
        document.getElementById("id_label_" + sField).innerHTML = sLabel;
      }
    }
    else if (document.getElementById("hidden_field_label_" + sField) && document.getElementById("hidden_field_label_" + sField).innerHTML != sLabel)
    {
      document.getElementById("hidden_field_label_" + sField).innerHTML = sLabel;
    }
  } // scAjaxFieldLabel

  function scAjaxSetReadonly(bReset)
  {
    if (null == bReset)
    {
      bReset = false;
    }
    if (bReset)
    {
      for (iRead = 0; iRead < ajax_field_list.length; iRead++)
      {
        scAjaxFieldRead(ajax_field_list[iRead], ajax_read_only[ajax_field_list[iRead]]);
      }
      for (iRead = 0; iRead < ajax_field_Dt_Hr.length; iRead++)
      {
        scAjaxFieldRead(ajax_field_Dt_Hr[iRead], ajax_read_only[ajax_field_Dt_Hr[iRead]]);
      }
    }
    if (oResp["readOnly"])
    {
      for (iRead = 0; iRead < oResp["readOnly"].length; iRead++)
      {
        if (ajax_read_only[ oResp["readOnly"][iRead][0] ])
        {
          scAjaxFieldRead(oResp["readOnly"][iRead][0], oResp["readOnly"][iRead][1]);
        }
        else if (oResp["rsSize"])
        {
          for (var i = 0; i <= oResp["rsSize"]; i++)
          {
            if (ajax_read_only[ oResp["readOnly"][iRead][0] + i ])
            {
              scAjaxFieldRead(oResp["readOnly"][iRead][0] + i, oResp["readOnly"][iRead][1]);
            }
          }
        }
      }
    }
  } // scAjaxSetReadonly

  function scAjaxFieldRead(sField, sStatus)
  {
    if ("on" == sStatus)
    {
      var sDisplayOff = "none";
      var sDisplayOn  = "";
    }
    else
    {
      var sDisplayOff = "";
      var sDisplayOn  = "none";
    }
    if (document.getElementById("id_read_off_" + sField))
    {
      document.getElementById("id_read_off_" + sField).style.display = sDisplayOff;
    }
    if (document.getElementById("id_sc_dragdrop_" + sField))
    {
      document.getElementById("id_sc_dragdrop_" + sField).style.display = sDisplayOff;
    }
    if (document.getElementById("id_read_on_" + sField))
    {
      document.getElementById("id_read_on_" + sField).style.display = sDisplayOn;
    }
  } // scAjaxFieldRead

  function scAjaxSetBtnVars()
  {
    if (oResp["btnVars"])
    {
      for (iBtn = 0; iBtn < oResp["btnVars"].length; iBtn++)
      {
        eval(oResp["btnVars"][iBtn][0] + " = scAjaxSpecCharParser('" + oResp["btnVars"][iBtn][1] + "');");
      }
    }
  } // scAjaxSetBtnVars

  function scAjaxClearText(sFormField)
  {
    document.F1.elements[sFormField].value = "";
  } // scAjaxClearText

  function scAjaxClearLabel(sFormField)
  {
    document.getElementById("id_ajax_label_" + sFormField).innerHTML = "";
  } // scAjaxClearLabel

  function scAjaxClearSelect(sFormField)
  {
    document.F1.elements[sFormField].length = 0;
  } // scAjaxClearSelect

  function scAjaxClearCheckbox(sFormField)
  {
    document.getElementById("idAjaxCheckbox_" + sFormField).innerHTML = "";
  } // scAjaxClearCheckbox

  function scAjaxClearRadio(sFormField)
  {
    document.getElementById("idAjaxRadio_" + sFormField).innerHTML = "";
  } // scAjaxClearRadio

  function scAjaxClearEditorHtml(sFormField)
  {
    if(tinymce.majorVersion > 3)
        {
                var oFormField = tinyMCE.get(sFieldName);
        }
        else
        {
                var oFormField = tinyMCE.getInstanceById(sFieldName);
        }
    oFormField.setContent("");
  } // scAjaxClearEditorHtml

  function scCheckPagesWithoutBlock()
  {
	var page_id, block_id, has_block_shown;
    for (page_id in ajax_page_blocks) {
	  has_block_shown = false;
      for (block_id in ajax_page_blocks[page_id]) {
		console.log(page_id + ' ' + ajax_page_blocks[page_id][block_id]);
		console.log($("#div_" + ajax_block_id[ajax_page_blocks[page_id][block_id]]).css('display'));
        //$("#div_" + ajax_block_id[block_id]);
      }
    }
  }

  function scAjaxJavascript()
  {
    if (oResp["ajaxJavascript"])
    {
      var sJsFunc = "";
      for (var i = 0; i < oResp["ajaxJavascript"].length; i++)
      {
        sJsFunc = scAjaxSpecCharParser(oResp["ajaxJavascript"][i][0]);
        if ("" != sJsFunc)
        {
          var aParam = new Array();
          if (oResp["ajaxJavascript"][i][1] && 0 < oResp["ajaxJavascript"][i][1].length)
          {
            for (var j = 0; j < oResp["ajaxJavascript"][i][1].length; j++)
            {
              aParam.push("'" + oResp["ajaxJavascript"][i][1][j] + "'");
            }
          }
          eval("if (" + sJsFunc + ") { " + sJsFunc + "(" + aParam.join(", ") + ") }");
        }
      }
    }
  } // scAjaxJavascript

  function scAjaxAlert(callbackOk)
  {
    if (oResp["ajaxAlert"] && oResp["ajaxAlert"]["message"] && "" != oResp["ajaxAlert"]["message"])
    {
      scJs_alert(oResp["ajaxAlert"]["message"], callbackOk, oResp["ajaxAlert"]["params"]);
    }
    else
    {
      callbackOk();
    }
  } // scAjaxAlert

	function scJs_alert_default(message, callbackOk) {
		alert(message);
		if (typeof callbackOk == "function") {
			callbackOk();
		}
	} // scJs_alert_default

	function scJs_confirm_default(message, callbackOk, callbackCancel) {
		if (confirm(message)) {
			callbackOk();
		}
		else {
			callbackCancel();
		}
	} // scJs_confirm_default

  function scAjaxMessage(oTemp)
  {
    if (oTemp && oTemp != null)
    {
        oResp = oTemp;
    }
    if (oResp["ajaxMessage"] && oResp["ajaxMessage"]["message"] && "" != oResp["ajaxMessage"]["message"])
    {
      var sTitle    = (oResp["ajaxMessage"] && oResp["ajaxMessage"]["title"])        ? oResp["ajaxMessage"]["title"]               : scMsgDefTitle,
          bModal    = (oResp["ajaxMessage"] && oResp["ajaxMessage"]["modal"])        ? ("Y" == oResp["ajaxMessage"]["modal"])      : false,
          iTimeout  = (oResp["ajaxMessage"] && oResp["ajaxMessage"]["timeout"])      ? parseInt(oResp["ajaxMessage"]["timeout"])   : 0,
          bButton   = (oResp["ajaxMessage"] && oResp["ajaxMessage"]["button"])       ? ("Y" == oResp["ajaxMessage"]["button"])     : false,
          sButton   = (oResp["ajaxMessage"] && oResp["ajaxMessage"]["button_label"]) ? oResp["ajaxMessage"]["button_label"]        : "Ok",
          iTop      = (oResp["ajaxMessage"] && oResp["ajaxMessage"]["top"])          ? parseInt(oResp["ajaxMessage"]["top"])       : 0,
          iLeft     = (oResp["ajaxMessage"] && oResp["ajaxMessage"]["left"])         ? parseInt(oResp["ajaxMessage"]["left"])      : 0,
          iWidth    = (oResp["ajaxMessage"] && oResp["ajaxMessage"]["width"])        ? parseInt(oResp["ajaxMessage"]["width"])     : 0,
          iHeight   = (oResp["ajaxMessage"] && oResp["ajaxMessage"]["height"])       ? parseInt(oResp["ajaxMessage"]["height"])    : 0,
          bClose    = (oResp["ajaxMessage"] && oResp["ajaxMessage"]["show_close"])   ? ("Y" == oResp["ajaxMessage"]["show_close"]) : true,
          bBodyIcon = (oResp["ajaxMessage"] && oResp["ajaxMessage"]["body_icon"])    ? ("Y" == oResp["ajaxMessage"]["body_icon"])  : true,
          sRedir    = (oResp["ajaxMessage"] && oResp["ajaxMessage"]["redir"])        ? oResp["ajaxMessage"]["redir"]               : "",
          sTarget   = (oResp["ajaxMessage"] && oResp["ajaxMessage"]["redir_target"]) ? oResp["ajaxMessage"]["redir_target"]        : "",
          sParam    = (oResp["ajaxMessage"] && oResp["ajaxMessage"]["redir_par"])    ? oResp["ajaxMessage"]["redir_par"]           : "",
          bToast    = (oResp["ajaxMessage"] && oResp["ajaxMessage"]["toast"])        ? ("Y" == oResp["ajaxMessage"]["toast"])      : false,
          sToastPos = (oResp["ajaxMessage"] && oResp["ajaxMessage"]["toast_pos"])    ? oResp["ajaxMessage"]["toast_pos"]           : "",
          sType     = (oResp["ajaxMessage"] && oResp["ajaxMessage"]["type"])         ? oResp["ajaxMessage"]["type"]                : "";
      if (typeof scDisplayUserMessage == "function") {
        scDisplayUserMessage(oResp["ajaxMessage"]["message"]);
      }
      else {
		  var params = {
			  title: sTitle,
			  message: oResp["ajaxMessage"]["message"],
			  isModal: bModal,
			  timeout: iTimeout,
			  showButton: bButton,
			  buttonLabel: sButton,
			  topPos: iTop,
			  leftPos: iLeft,
			  width: iWidth,
			  height: iHeight,
			  redirUrl: sRedir,
			  redirTarget: sTarget,
			  redirParam: sParam,
			  showClose: bClose,
			  showBodyIcon: bBodyIcon,
			  isToast: bToast,
			  toastPos: sToastPos,
			  type: sType
		  };
        _scAjaxShowMessage(params);
      }
    }
  } // scAjaxMessage

  function scAjaxResponse(sResp)
  {
    eval("var oResp = " + sResp);
    return oResp;
  } // scAjaxResponse

  function scAjaxBreakLine(input)
  {
      if (null == input)
      {
          return "";
      }
      input += "";
      while (input.lastIndexOf(String.fromCharCode(10)) > -1)
      {
         input = input.replace(String.fromCharCode(10), '<br>');
      }
      return input;
  } // scAjaxBreakLine

  function scAjaxProtectBreakLine(input)
  {
      if (null == input)
      {
          return "";
      }
      var input1 = input + "";
      while (input1.lastIndexOf(String.fromCharCode(10)) > -1)
      {
         input1 = input1.replace(String.fromCharCode(10), '#@NM#@');
      }
      return input1;
  } // scAjaxProtectBreakLine

  function scAjaxReturnBreakLine(input)
  {
      if (null == input)
      {
          return "";
      }
      while (input.lastIndexOf('#@NM#@') > -1)
      {
         input = input.replace('#@NM#@', String.fromCharCode(10));
      }
      return input;
  } // scAjaxReturnBreakLine

  function scOpenMasterDetail(widget, url)
  {
	  var iframe = $(parent.document).find("[name='" +  widget+ "']");
	  iframe.attr("src", url);
  } // scOpenMasterDetail

  function scMoveMasterDetail(widget)
  {
	  var iframe = $(parent.document).find("[name='" +  widget+ "']");
	  iframe[0].contentWindow.nm_move("apl_detalhe", true);
  } // scMoveMasterDetail

	function scAjaxError_markList() {
	    if ('undefined' == typeof oResp.errList) {
	        return;
	    }
		var i, fieldName, fieldList = new Array();
		for (i = 0; i < oResp.errList.length; i++) {
			fieldName = oResp.errList[i]["fldName"];
			if (oResp.errList[i]["numLinha"]) {
				fieldName += oResp.errList[i]["numLinha"];
			}
            fieldList.push(fieldName);
		}
		scAjaxError_markFieldList(fieldList);
	} // scAjaxError_markList

	function scAjaxError_markFieldList(fieldList) {
		var i;
		for (i = 0; i < fieldList.length; i++) {
            scAjaxError_markField(fieldList[i]);
		}
	} // scAjaxError_markFieldList

	function scAjaxError_unmarkList() {
		var i;
		for (i = 0; i < ajax_field_list.length; i++) {
            scAjaxError_unmarkField(ajax_field_list[i]);
		}
	} // scAjaxError_unmarkList

	function scAjaxError_markField(fieldName) {
		var $oField = $("#id_sc_field_" + fieldName);
		if (0 < $oField.length) {
			scAjax_applyFieldErrorStyle($oField);
		}
	} // scAjaxError_markField

	function scAjaxError_unmarkField(fieldName) {
		var $oField = $("#id_sc_field_" + fieldName);
		if (0 < $oField.length) {
			scAjax_removeFieldErrorStyle($oField);
		}
	} // scAjaxError_unmarkField

	function scAjax_displayEmptyForm() {
        $("#sc-ui-empty-form").show();
        $(".sc-ui-page-tab-line").hide();
        $("#sc-id-required-row").hide();
        sc_hide_gs_form_consulta_optometria_mob_form();
	}

  function scAjax_applyFieldErrorStyle(fieldObj) {
    if (fieldObj.hasClass("sc-ui-pwd-toggle")) {
        fieldObj.addClass(sc_css_status_pwd_text);
        fieldObj.parent().addClass(sc_css_status_pwd_box);
      } else {
        fieldObj.addClass(sc_css_status);
      }
  }

  function scAjax_removeFieldErrorStyle(fieldObj) {
    if (fieldObj.hasClass("sc-ui-pwd-toggle")) {
        fieldObj.removeClass(sc_css_status_pwd_text);
        fieldObj.parent().removeClass(sc_css_status_pwd_box);
      } else {
        fieldObj.removeClass(sc_css_status);
      }
  }

  function scAjax_formReload() {
    nm_move('igual');
  }

  var scFormHasChanged = false;

  function scMarkFormAsChanged() {
    scFormHasChanged = true;
  }

  function scResetFormChanges() {
    scFormHasChanged = false;
  }

  var isRunning_scFormClose_F5 = false;
  function scFormClose_F5(exitUrl) {
    if (isRunning_scFormClose_F5) {
      return;
    }
    isRunning_scFormClose_F5 = true;
    setTimeout(function() { isRunning_scFormClose_F5 = false; }, 3000);

    document.F5.action = exitUrl;
    document.F5.submit();

  }

  var isRunning_scFormClose_F6 = false;
  function scFormClose_F6(exitUrl) {
    if (isRunning_scFormClose_F6) {
      return;
    }
    isRunning_scFormClose_F6 = true;
    setTimeout(function() { isRunning_scFormClose_F6 = false; }, 3000);

    document.F6.action = exitUrl;
    document.F6.submit();

  }

  // ---------- Validate rx_en_uso
  function do_ajax_gs_form_consulta_optometria_mob_validate_rx_en_uso()
  {
  } // do_ajax_gs_form_consulta_optometria_mob_validate_rx_en_uso

  function do_ajax_gs_form_consulta_optometria_mob_validate_rx_en_uso_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "rx_en_uso";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_consulta_optometria_mob_validate_rx_en_uso_cb

  // ---------- Validate rx_uso_od_esf
  function do_ajax_gs_form_consulta_optometria_mob_validate_rx_uso_od_esf()
  {
    var nomeCampo_rx_uso_od_esf = "rx_uso_od_esf";
    var var_rx_uso_od_esf = scAjaxGetFieldText(nomeCampo_rx_uso_od_esf);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_consulta_optometria_mob_validate_rx_uso_od_esf(var_rx_uso_od_esf, var_script_case_init, do_ajax_gs_form_consulta_optometria_mob_validate_rx_uso_od_esf_cb);
  } // do_ajax_gs_form_consulta_optometria_mob_validate_rx_uso_od_esf

  function do_ajax_gs_form_consulta_optometria_mob_validate_rx_uso_od_esf_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "rx_uso_od_esf";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_consulta_optometria_mob_validate_rx_uso_od_esf_cb

  // ---------- Validate rx_uso_od_cil
  function do_ajax_gs_form_consulta_optometria_mob_validate_rx_uso_od_cil()
  {
    var nomeCampo_rx_uso_od_cil = "rx_uso_od_cil";
    var var_rx_uso_od_cil = scAjaxGetFieldText(nomeCampo_rx_uso_od_cil);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_consulta_optometria_mob_validate_rx_uso_od_cil(var_rx_uso_od_cil, var_script_case_init, do_ajax_gs_form_consulta_optometria_mob_validate_rx_uso_od_cil_cb);
  } // do_ajax_gs_form_consulta_optometria_mob_validate_rx_uso_od_cil

  function do_ajax_gs_form_consulta_optometria_mob_validate_rx_uso_od_cil_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "rx_uso_od_cil";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_consulta_optometria_mob_validate_rx_uso_od_cil_cb

  // ---------- Validate rx_uso_od_eje
  function do_ajax_gs_form_consulta_optometria_mob_validate_rx_uso_od_eje()
  {
    var nomeCampo_rx_uso_od_eje = "rx_uso_od_eje";
    var var_rx_uso_od_eje = scAjaxGetFieldText(nomeCampo_rx_uso_od_eje);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_consulta_optometria_mob_validate_rx_uso_od_eje(var_rx_uso_od_eje, var_script_case_init, do_ajax_gs_form_consulta_optometria_mob_validate_rx_uso_od_eje_cb);
  } // do_ajax_gs_form_consulta_optometria_mob_validate_rx_uso_od_eje

  function do_ajax_gs_form_consulta_optometria_mob_validate_rx_uso_od_eje_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "rx_uso_od_eje";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_consulta_optometria_mob_validate_rx_uso_od_eje_cb

  // ---------- Validate av_20_1
  function do_ajax_gs_form_consulta_optometria_mob_validate_av_20_1()
  {
    var nomeCampo_av_20_1 = "av_20_1";
    var var_av_20_1 = scAjaxGetFieldText(nomeCampo_av_20_1);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_consulta_optometria_mob_validate_av_20_1(var_av_20_1, var_script_case_init, do_ajax_gs_form_consulta_optometria_mob_validate_av_20_1_cb);
  } // do_ajax_gs_form_consulta_optometria_mob_validate_av_20_1

  function do_ajax_gs_form_consulta_optometria_mob_validate_av_20_1_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "av_20_1";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_consulta_optometria_mob_validate_av_20_1_cb

  // ---------- Validate rx_uso_od_av
  function do_ajax_gs_form_consulta_optometria_mob_validate_rx_uso_od_av()
  {
    var nomeCampo_rx_uso_od_av = "rx_uso_od_av";
    var var_rx_uso_od_av = scAjaxGetFieldText(nomeCampo_rx_uso_od_av);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_consulta_optometria_mob_validate_rx_uso_od_av(var_rx_uso_od_av, var_script_case_init, do_ajax_gs_form_consulta_optometria_mob_validate_rx_uso_od_av_cb);
  } // do_ajax_gs_form_consulta_optometria_mob_validate_rx_uso_od_av

  function do_ajax_gs_form_consulta_optometria_mob_validate_rx_uso_od_av_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "rx_uso_od_av";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_consulta_optometria_mob_validate_rx_uso_od_av_cb

  // ---------- Validate rx_uso_od_add
  function do_ajax_gs_form_consulta_optometria_mob_validate_rx_uso_od_add()
  {
    var nomeCampo_rx_uso_od_add = "rx_uso_od_add";
    var var_rx_uso_od_add = scAjaxGetFieldText(nomeCampo_rx_uso_od_add);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_consulta_optometria_mob_validate_rx_uso_od_add(var_rx_uso_od_add, var_script_case_init, do_ajax_gs_form_consulta_optometria_mob_validate_rx_uso_od_add_cb);
  } // do_ajax_gs_form_consulta_optometria_mob_validate_rx_uso_od_add

  function do_ajax_gs_form_consulta_optometria_mob_validate_rx_uso_od_add_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "rx_uso_od_add";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_consulta_optometria_mob_validate_rx_uso_od_add_cb

  // ---------- Validate av_20_2
  function do_ajax_gs_form_consulta_optometria_mob_validate_av_20_2()
  {
    var nomeCampo_av_20_2 = "av_20_2";
    var var_av_20_2 = scAjaxGetFieldText(nomeCampo_av_20_2);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_consulta_optometria_mob_validate_av_20_2(var_av_20_2, var_script_case_init, do_ajax_gs_form_consulta_optometria_mob_validate_av_20_2_cb);
  } // do_ajax_gs_form_consulta_optometria_mob_validate_av_20_2

  function do_ajax_gs_form_consulta_optometria_mob_validate_av_20_2_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "av_20_2";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_consulta_optometria_mob_validate_av_20_2_cb

  // ---------- Validate rx_uso_od_av1
  function do_ajax_gs_form_consulta_optometria_mob_validate_rx_uso_od_av1()
  {
    var nomeCampo_rx_uso_od_av1 = "rx_uso_od_av1";
    var var_rx_uso_od_av1 = scAjaxGetFieldText(nomeCampo_rx_uso_od_av1);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_consulta_optometria_mob_validate_rx_uso_od_av1(var_rx_uso_od_av1, var_script_case_init, do_ajax_gs_form_consulta_optometria_mob_validate_rx_uso_od_av1_cb);
  } // do_ajax_gs_form_consulta_optometria_mob_validate_rx_uso_od_av1

  function do_ajax_gs_form_consulta_optometria_mob_validate_rx_uso_od_av1_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "rx_uso_od_av1";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_consulta_optometria_mob_validate_rx_uso_od_av1_cb

  // ---------- Validate rx_uso_od_tipo_lente
  function do_ajax_gs_form_consulta_optometria_mob_validate_rx_uso_od_tipo_lente()
  {
    var nomeCampo_rx_uso_od_tipo_lente = "rx_uso_od_tipo_lente";
    var var_rx_uso_od_tipo_lente = scAjaxGetFieldSelect(nomeCampo_rx_uso_od_tipo_lente);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_consulta_optometria_mob_validate_rx_uso_od_tipo_lente(var_rx_uso_od_tipo_lente, var_script_case_init, do_ajax_gs_form_consulta_optometria_mob_validate_rx_uso_od_tipo_lente_cb);
  } // do_ajax_gs_form_consulta_optometria_mob_validate_rx_uso_od_tipo_lente

  function do_ajax_gs_form_consulta_optometria_mob_validate_rx_uso_od_tipo_lente_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "rx_uso_od_tipo_lente";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_consulta_optometria_mob_validate_rx_uso_od_tipo_lente_cb

  // ---------- Validate rx_uso_oi_esf
  function do_ajax_gs_form_consulta_optometria_mob_validate_rx_uso_oi_esf()
  {
    var nomeCampo_rx_uso_oi_esf = "rx_uso_oi_esf";
    var var_rx_uso_oi_esf = scAjaxGetFieldText(nomeCampo_rx_uso_oi_esf);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_consulta_optometria_mob_validate_rx_uso_oi_esf(var_rx_uso_oi_esf, var_script_case_init, do_ajax_gs_form_consulta_optometria_mob_validate_rx_uso_oi_esf_cb);
  } // do_ajax_gs_form_consulta_optometria_mob_validate_rx_uso_oi_esf

  function do_ajax_gs_form_consulta_optometria_mob_validate_rx_uso_oi_esf_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "rx_uso_oi_esf";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_consulta_optometria_mob_validate_rx_uso_oi_esf_cb

  // ---------- Validate rx_uso_oi_cil
  function do_ajax_gs_form_consulta_optometria_mob_validate_rx_uso_oi_cil()
  {
    var nomeCampo_rx_uso_oi_cil = "rx_uso_oi_cil";
    var var_rx_uso_oi_cil = scAjaxGetFieldText(nomeCampo_rx_uso_oi_cil);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_consulta_optometria_mob_validate_rx_uso_oi_cil(var_rx_uso_oi_cil, var_script_case_init, do_ajax_gs_form_consulta_optometria_mob_validate_rx_uso_oi_cil_cb);
  } // do_ajax_gs_form_consulta_optometria_mob_validate_rx_uso_oi_cil

  function do_ajax_gs_form_consulta_optometria_mob_validate_rx_uso_oi_cil_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "rx_uso_oi_cil";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_consulta_optometria_mob_validate_rx_uso_oi_cil_cb

  // ---------- Validate rx_uso_oi_eje
  function do_ajax_gs_form_consulta_optometria_mob_validate_rx_uso_oi_eje()
  {
    var nomeCampo_rx_uso_oi_eje = "rx_uso_oi_eje";
    var var_rx_uso_oi_eje = scAjaxGetFieldText(nomeCampo_rx_uso_oi_eje);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_consulta_optometria_mob_validate_rx_uso_oi_eje(var_rx_uso_oi_eje, var_script_case_init, do_ajax_gs_form_consulta_optometria_mob_validate_rx_uso_oi_eje_cb);
  } // do_ajax_gs_form_consulta_optometria_mob_validate_rx_uso_oi_eje

  function do_ajax_gs_form_consulta_optometria_mob_validate_rx_uso_oi_eje_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "rx_uso_oi_eje";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_consulta_optometria_mob_validate_rx_uso_oi_eje_cb

  // ---------- Validate av_20_3
  function do_ajax_gs_form_consulta_optometria_mob_validate_av_20_3()
  {
    var nomeCampo_av_20_3 = "av_20_3";
    var var_av_20_3 = scAjaxGetFieldText(nomeCampo_av_20_3);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_consulta_optometria_mob_validate_av_20_3(var_av_20_3, var_script_case_init, do_ajax_gs_form_consulta_optometria_mob_validate_av_20_3_cb);
  } // do_ajax_gs_form_consulta_optometria_mob_validate_av_20_3

  function do_ajax_gs_form_consulta_optometria_mob_validate_av_20_3_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "av_20_3";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_consulta_optometria_mob_validate_av_20_3_cb

  // ---------- Validate rx_uso_oi_av
  function do_ajax_gs_form_consulta_optometria_mob_validate_rx_uso_oi_av()
  {
    var nomeCampo_rx_uso_oi_av = "rx_uso_oi_av";
    var var_rx_uso_oi_av = scAjaxGetFieldText(nomeCampo_rx_uso_oi_av);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_consulta_optometria_mob_validate_rx_uso_oi_av(var_rx_uso_oi_av, var_script_case_init, do_ajax_gs_form_consulta_optometria_mob_validate_rx_uso_oi_av_cb);
  } // do_ajax_gs_form_consulta_optometria_mob_validate_rx_uso_oi_av

  function do_ajax_gs_form_consulta_optometria_mob_validate_rx_uso_oi_av_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "rx_uso_oi_av";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_consulta_optometria_mob_validate_rx_uso_oi_av_cb

  // ---------- Validate rx_uso_oi_add
  function do_ajax_gs_form_consulta_optometria_mob_validate_rx_uso_oi_add()
  {
    var nomeCampo_rx_uso_oi_add = "rx_uso_oi_add";
    var var_rx_uso_oi_add = scAjaxGetFieldText(nomeCampo_rx_uso_oi_add);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_consulta_optometria_mob_validate_rx_uso_oi_add(var_rx_uso_oi_add, var_script_case_init, do_ajax_gs_form_consulta_optometria_mob_validate_rx_uso_oi_add_cb);
  } // do_ajax_gs_form_consulta_optometria_mob_validate_rx_uso_oi_add

  function do_ajax_gs_form_consulta_optometria_mob_validate_rx_uso_oi_add_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "rx_uso_oi_add";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_consulta_optometria_mob_validate_rx_uso_oi_add_cb

  // ---------- Validate av_20_4
  function do_ajax_gs_form_consulta_optometria_mob_validate_av_20_4()
  {
    var nomeCampo_av_20_4 = "av_20_4";
    var var_av_20_4 = scAjaxGetFieldText(nomeCampo_av_20_4);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_consulta_optometria_mob_validate_av_20_4(var_av_20_4, var_script_case_init, do_ajax_gs_form_consulta_optometria_mob_validate_av_20_4_cb);
  } // do_ajax_gs_form_consulta_optometria_mob_validate_av_20_4

  function do_ajax_gs_form_consulta_optometria_mob_validate_av_20_4_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "av_20_4";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_consulta_optometria_mob_validate_av_20_4_cb

  // ---------- Validate rx_uso_oi_av1
  function do_ajax_gs_form_consulta_optometria_mob_validate_rx_uso_oi_av1()
  {
    var nomeCampo_rx_uso_oi_av1 = "rx_uso_oi_av1";
    var var_rx_uso_oi_av1 = scAjaxGetFieldText(nomeCampo_rx_uso_oi_av1);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_consulta_optometria_mob_validate_rx_uso_oi_av1(var_rx_uso_oi_av1, var_script_case_init, do_ajax_gs_form_consulta_optometria_mob_validate_rx_uso_oi_av1_cb);
  } // do_ajax_gs_form_consulta_optometria_mob_validate_rx_uso_oi_av1

  function do_ajax_gs_form_consulta_optometria_mob_validate_rx_uso_oi_av1_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "rx_uso_oi_av1";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_consulta_optometria_mob_validate_rx_uso_oi_av1_cb

  // ---------- Validate rx_uso_oi_tipo_lente
  function do_ajax_gs_form_consulta_optometria_mob_validate_rx_uso_oi_tipo_lente()
  {
    var nomeCampo_rx_uso_oi_tipo_lente = "rx_uso_oi_tipo_lente";
    var var_rx_uso_oi_tipo_lente = scAjaxGetFieldSelect(nomeCampo_rx_uso_oi_tipo_lente);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_consulta_optometria_mob_validate_rx_uso_oi_tipo_lente(var_rx_uso_oi_tipo_lente, var_script_case_init, do_ajax_gs_form_consulta_optometria_mob_validate_rx_uso_oi_tipo_lente_cb);
  } // do_ajax_gs_form_consulta_optometria_mob_validate_rx_uso_oi_tipo_lente

  function do_ajax_gs_form_consulta_optometria_mob_validate_rx_uso_oi_tipo_lente_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "rx_uso_oi_tipo_lente";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_consulta_optometria_mob_validate_rx_uso_oi_tipo_lente_cb

  // ---------- Validate rx_uso_observaciones
  function do_ajax_gs_form_consulta_optometria_mob_validate_rx_uso_observaciones()
  {
    var nomeCampo_rx_uso_observaciones = "rx_uso_observaciones";
    var var_rx_uso_observaciones = scAjaxGetFieldText(nomeCampo_rx_uso_observaciones);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_consulta_optometria_mob_validate_rx_uso_observaciones(var_rx_uso_observaciones, var_script_case_init, do_ajax_gs_form_consulta_optometria_mob_validate_rx_uso_observaciones_cb);
  } // do_ajax_gs_form_consulta_optometria_mob_validate_rx_uso_observaciones

  function do_ajax_gs_form_consulta_optometria_mob_validate_rx_uso_observaciones_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "rx_uso_observaciones";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_consulta_optometria_mob_validate_rx_uso_observaciones_cb

  // ---------- Validate av_sin_rx
  function do_ajax_gs_form_consulta_optometria_mob_validate_av_sin_rx()
  {
  } // do_ajax_gs_form_consulta_optometria_mob_validate_av_sin_rx

  function do_ajax_gs_form_consulta_optometria_mob_validate_av_sin_rx_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "av_sin_rx";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_consulta_optometria_mob_validate_av_sin_rx_cb

  // ---------- Validate av_20_5
  function do_ajax_gs_form_consulta_optometria_mob_validate_av_20_5()
  {
    var nomeCampo_av_20_5 = "av_20_5";
    var var_av_20_5 = scAjaxGetFieldText(nomeCampo_av_20_5);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_consulta_optometria_mob_validate_av_20_5(var_av_20_5, var_script_case_init, do_ajax_gs_form_consulta_optometria_mob_validate_av_20_5_cb);
  } // do_ajax_gs_form_consulta_optometria_mob_validate_av_20_5

  function do_ajax_gs_form_consulta_optometria_mob_validate_av_20_5_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "av_20_5";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_consulta_optometria_mob_validate_av_20_5_cb

  // ---------- Validate av_sinrx_od_vl
  function do_ajax_gs_form_consulta_optometria_mob_validate_av_sinrx_od_vl()
  {
    var nomeCampo_av_sinrx_od_vl = "av_sinrx_od_vl";
    var var_av_sinrx_od_vl = scAjaxGetFieldText(nomeCampo_av_sinrx_od_vl);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_consulta_optometria_mob_validate_av_sinrx_od_vl(var_av_sinrx_od_vl, var_script_case_init, do_ajax_gs_form_consulta_optometria_mob_validate_av_sinrx_od_vl_cb);
  } // do_ajax_gs_form_consulta_optometria_mob_validate_av_sinrx_od_vl

  function do_ajax_gs_form_consulta_optometria_mob_validate_av_sinrx_od_vl_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "av_sinrx_od_vl";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_consulta_optometria_mob_validate_av_sinrx_od_vl_cb

  // ---------- Validate av_20_6
  function do_ajax_gs_form_consulta_optometria_mob_validate_av_20_6()
  {
    var nomeCampo_av_20_6 = "av_20_6";
    var var_av_20_6 = scAjaxGetFieldText(nomeCampo_av_20_6);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_consulta_optometria_mob_validate_av_20_6(var_av_20_6, var_script_case_init, do_ajax_gs_form_consulta_optometria_mob_validate_av_20_6_cb);
  } // do_ajax_gs_form_consulta_optometria_mob_validate_av_20_6

  function do_ajax_gs_form_consulta_optometria_mob_validate_av_20_6_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "av_20_6";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_consulta_optometria_mob_validate_av_20_6_cb

  // ---------- Validate av_sinrx_od_vp
  function do_ajax_gs_form_consulta_optometria_mob_validate_av_sinrx_od_vp()
  {
    var nomeCampo_av_sinrx_od_vp = "av_sinrx_od_vp";
    var var_av_sinrx_od_vp = scAjaxGetFieldText(nomeCampo_av_sinrx_od_vp);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_consulta_optometria_mob_validate_av_sinrx_od_vp(var_av_sinrx_od_vp, var_script_case_init, do_ajax_gs_form_consulta_optometria_mob_validate_av_sinrx_od_vp_cb);
  } // do_ajax_gs_form_consulta_optometria_mob_validate_av_sinrx_od_vp

  function do_ajax_gs_form_consulta_optometria_mob_validate_av_sinrx_od_vp_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "av_sinrx_od_vp";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_consulta_optometria_mob_validate_av_sinrx_od_vp_cb

  // ---------- Validate av_20_7
  function do_ajax_gs_form_consulta_optometria_mob_validate_av_20_7()
  {
    var nomeCampo_av_20_7 = "av_20_7";
    var var_av_20_7 = scAjaxGetFieldText(nomeCampo_av_20_7);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_consulta_optometria_mob_validate_av_20_7(var_av_20_7, var_script_case_init, do_ajax_gs_form_consulta_optometria_mob_validate_av_20_7_cb);
  } // do_ajax_gs_form_consulta_optometria_mob_validate_av_20_7

  function do_ajax_gs_form_consulta_optometria_mob_validate_av_20_7_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "av_20_7";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_consulta_optometria_mob_validate_av_20_7_cb

  // ---------- Validate av_sinrx_od_ph
  function do_ajax_gs_form_consulta_optometria_mob_validate_av_sinrx_od_ph()
  {
    var nomeCampo_av_sinrx_od_ph = "av_sinrx_od_ph";
    var var_av_sinrx_od_ph = scAjaxGetFieldText(nomeCampo_av_sinrx_od_ph);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_consulta_optometria_mob_validate_av_sinrx_od_ph(var_av_sinrx_od_ph, var_script_case_init, do_ajax_gs_form_consulta_optometria_mob_validate_av_sinrx_od_ph_cb);
  } // do_ajax_gs_form_consulta_optometria_mob_validate_av_sinrx_od_ph

  function do_ajax_gs_form_consulta_optometria_mob_validate_av_sinrx_od_ph_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "av_sinrx_od_ph";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_consulta_optometria_mob_validate_av_sinrx_od_ph_cb

  // ---------- Validate av_sinrx_od_examen_externo
  function do_ajax_gs_form_consulta_optometria_mob_validate_av_sinrx_od_examen_externo()
  {
    var nomeCampo_av_sinrx_od_examen_externo = "av_sinrx_od_examen_externo";
    var var_av_sinrx_od_examen_externo = scAjaxGetFieldText(nomeCampo_av_sinrx_od_examen_externo);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_consulta_optometria_mob_validate_av_sinrx_od_examen_externo(var_av_sinrx_od_examen_externo, var_script_case_init, do_ajax_gs_form_consulta_optometria_mob_validate_av_sinrx_od_examen_externo_cb);
  } // do_ajax_gs_form_consulta_optometria_mob_validate_av_sinrx_od_examen_externo

  function do_ajax_gs_form_consulta_optometria_mob_validate_av_sinrx_od_examen_externo_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "av_sinrx_od_examen_externo";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_consulta_optometria_mob_validate_av_sinrx_od_examen_externo_cb

  // ---------- Validate av_20_8
  function do_ajax_gs_form_consulta_optometria_mob_validate_av_20_8()
  {
    var nomeCampo_av_20_8 = "av_20_8";
    var var_av_20_8 = scAjaxGetFieldText(nomeCampo_av_20_8);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_consulta_optometria_mob_validate_av_20_8(var_av_20_8, var_script_case_init, do_ajax_gs_form_consulta_optometria_mob_validate_av_20_8_cb);
  } // do_ajax_gs_form_consulta_optometria_mob_validate_av_20_8

  function do_ajax_gs_form_consulta_optometria_mob_validate_av_20_8_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "av_20_8";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_consulta_optometria_mob_validate_av_20_8_cb

  // ---------- Validate av_sinrx_oi_vl
  function do_ajax_gs_form_consulta_optometria_mob_validate_av_sinrx_oi_vl()
  {
    var nomeCampo_av_sinrx_oi_vl = "av_sinrx_oi_vl";
    var var_av_sinrx_oi_vl = scAjaxGetFieldText(nomeCampo_av_sinrx_oi_vl);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_consulta_optometria_mob_validate_av_sinrx_oi_vl(var_av_sinrx_oi_vl, var_script_case_init, do_ajax_gs_form_consulta_optometria_mob_validate_av_sinrx_oi_vl_cb);
  } // do_ajax_gs_form_consulta_optometria_mob_validate_av_sinrx_oi_vl

  function do_ajax_gs_form_consulta_optometria_mob_validate_av_sinrx_oi_vl_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "av_sinrx_oi_vl";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_consulta_optometria_mob_validate_av_sinrx_oi_vl_cb

  // ---------- Validate av_20_9
  function do_ajax_gs_form_consulta_optometria_mob_validate_av_20_9()
  {
    var nomeCampo_av_20_9 = "av_20_9";
    var var_av_20_9 = scAjaxGetFieldText(nomeCampo_av_20_9);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_consulta_optometria_mob_validate_av_20_9(var_av_20_9, var_script_case_init, do_ajax_gs_form_consulta_optometria_mob_validate_av_20_9_cb);
  } // do_ajax_gs_form_consulta_optometria_mob_validate_av_20_9

  function do_ajax_gs_form_consulta_optometria_mob_validate_av_20_9_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "av_20_9";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_consulta_optometria_mob_validate_av_20_9_cb

  // ---------- Validate av_sinrx_oi_vp
  function do_ajax_gs_form_consulta_optometria_mob_validate_av_sinrx_oi_vp()
  {
    var nomeCampo_av_sinrx_oi_vp = "av_sinrx_oi_vp";
    var var_av_sinrx_oi_vp = scAjaxGetFieldText(nomeCampo_av_sinrx_oi_vp);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_consulta_optometria_mob_validate_av_sinrx_oi_vp(var_av_sinrx_oi_vp, var_script_case_init, do_ajax_gs_form_consulta_optometria_mob_validate_av_sinrx_oi_vp_cb);
  } // do_ajax_gs_form_consulta_optometria_mob_validate_av_sinrx_oi_vp

  function do_ajax_gs_form_consulta_optometria_mob_validate_av_sinrx_oi_vp_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "av_sinrx_oi_vp";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_consulta_optometria_mob_validate_av_sinrx_oi_vp_cb

  // ---------- Validate av_20_10
  function do_ajax_gs_form_consulta_optometria_mob_validate_av_20_10()
  {
    var nomeCampo_av_20_10 = "av_20_10";
    var var_av_20_10 = scAjaxGetFieldText(nomeCampo_av_20_10);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_consulta_optometria_mob_validate_av_20_10(var_av_20_10, var_script_case_init, do_ajax_gs_form_consulta_optometria_mob_validate_av_20_10_cb);
  } // do_ajax_gs_form_consulta_optometria_mob_validate_av_20_10

  function do_ajax_gs_form_consulta_optometria_mob_validate_av_20_10_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "av_20_10";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_consulta_optometria_mob_validate_av_20_10_cb

  // ---------- Validate av_sinrx_oi_ph
  function do_ajax_gs_form_consulta_optometria_mob_validate_av_sinrx_oi_ph()
  {
    var nomeCampo_av_sinrx_oi_ph = "av_sinrx_oi_ph";
    var var_av_sinrx_oi_ph = scAjaxGetFieldText(nomeCampo_av_sinrx_oi_ph);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_consulta_optometria_mob_validate_av_sinrx_oi_ph(var_av_sinrx_oi_ph, var_script_case_init, do_ajax_gs_form_consulta_optometria_mob_validate_av_sinrx_oi_ph_cb);
  } // do_ajax_gs_form_consulta_optometria_mob_validate_av_sinrx_oi_ph

  function do_ajax_gs_form_consulta_optometria_mob_validate_av_sinrx_oi_ph_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "av_sinrx_oi_ph";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_consulta_optometria_mob_validate_av_sinrx_oi_ph_cb

  // ---------- Validate av_sinrx_oi_examen_externo
  function do_ajax_gs_form_consulta_optometria_mob_validate_av_sinrx_oi_examen_externo()
  {
    var nomeCampo_av_sinrx_oi_examen_externo = "av_sinrx_oi_examen_externo";
    var var_av_sinrx_oi_examen_externo = scAjaxGetFieldText(nomeCampo_av_sinrx_oi_examen_externo);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_consulta_optometria_mob_validate_av_sinrx_oi_examen_externo(var_av_sinrx_oi_examen_externo, var_script_case_init, do_ajax_gs_form_consulta_optometria_mob_validate_av_sinrx_oi_examen_externo_cb);
  } // do_ajax_gs_form_consulta_optometria_mob_validate_av_sinrx_oi_examen_externo

  function do_ajax_gs_form_consulta_optometria_mob_validate_av_sinrx_oi_examen_externo_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "av_sinrx_oi_examen_externo";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_consulta_optometria_mob_validate_av_sinrx_oi_examen_externo_cb

  // ---------- Validate av_sinrx_observaciones
  function do_ajax_gs_form_consulta_optometria_mob_validate_av_sinrx_observaciones()
  {
    var nomeCampo_av_sinrx_observaciones = "av_sinrx_observaciones";
    var var_av_sinrx_observaciones = scAjaxGetFieldText(nomeCampo_av_sinrx_observaciones);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_consulta_optometria_mob_validate_av_sinrx_observaciones(var_av_sinrx_observaciones, var_script_case_init, do_ajax_gs_form_consulta_optometria_mob_validate_av_sinrx_observaciones_cb);
  } // do_ajax_gs_form_consulta_optometria_mob_validate_av_sinrx_observaciones

  function do_ajax_gs_form_consulta_optometria_mob_validate_av_sinrx_observaciones_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "av_sinrx_observaciones";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_consulta_optometria_mob_validate_av_sinrx_observaciones_cb

  // ---------- Validate motilidad_ocular
  function do_ajax_gs_form_consulta_optometria_mob_validate_motilidad_ocular()
  {
  } // do_ajax_gs_form_consulta_optometria_mob_validate_motilidad_ocular

  function do_ajax_gs_form_consulta_optometria_mob_validate_motilidad_ocular_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "motilidad_ocular";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_consulta_optometria_mob_validate_motilidad_ocular_cb

  // ---------- Validate moti_ocular_ct_vl
  function do_ajax_gs_form_consulta_optometria_mob_validate_moti_ocular_ct_vl()
  {
    var nomeCampo_moti_ocular_ct_vl = "moti_ocular_ct_vl";
    var var_moti_ocular_ct_vl = scAjaxGetFieldText(nomeCampo_moti_ocular_ct_vl);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_consulta_optometria_mob_validate_moti_ocular_ct_vl(var_moti_ocular_ct_vl, var_script_case_init, do_ajax_gs_form_consulta_optometria_mob_validate_moti_ocular_ct_vl_cb);
  } // do_ajax_gs_form_consulta_optometria_mob_validate_moti_ocular_ct_vl

  function do_ajax_gs_form_consulta_optometria_mob_validate_moti_ocular_ct_vl_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "moti_ocular_ct_vl";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_consulta_optometria_mob_validate_moti_ocular_ct_vl_cb

  // ---------- Validate moti_ocular_ct_vp
  function do_ajax_gs_form_consulta_optometria_mob_validate_moti_ocular_ct_vp()
  {
    var nomeCampo_moti_ocular_ct_vp = "moti_ocular_ct_vp";
    var var_moti_ocular_ct_vp = scAjaxGetFieldText(nomeCampo_moti_ocular_ct_vp);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_consulta_optometria_mob_validate_moti_ocular_ct_vp(var_moti_ocular_ct_vp, var_script_case_init, do_ajax_gs_form_consulta_optometria_mob_validate_moti_ocular_ct_vp_cb);
  } // do_ajax_gs_form_consulta_optometria_mob_validate_moti_ocular_ct_vp

  function do_ajax_gs_form_consulta_optometria_mob_validate_moti_ocular_ct_vp_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "moti_ocular_ct_vp";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_consulta_optometria_mob_validate_moti_ocular_ct_vp_cb

  // ---------- Validate moti_ocular_ppc_or
  function do_ajax_gs_form_consulta_optometria_mob_validate_moti_ocular_ppc_or()
  {
    var nomeCampo_moti_ocular_ppc_or = "moti_ocular_ppc_or";
    var var_moti_ocular_ppc_or = scAjaxGetFieldText(nomeCampo_moti_ocular_ppc_or);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_consulta_optometria_mob_validate_moti_ocular_ppc_or(var_moti_ocular_ppc_or, var_script_case_init, do_ajax_gs_form_consulta_optometria_mob_validate_moti_ocular_ppc_or_cb);
  } // do_ajax_gs_form_consulta_optometria_mob_validate_moti_ocular_ppc_or

  function do_ajax_gs_form_consulta_optometria_mob_validate_moti_ocular_ppc_or_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "moti_ocular_ppc_or";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_consulta_optometria_mob_validate_moti_ocular_ppc_or_cb

  // ---------- Validate moti_ocular_ppc_fr
  function do_ajax_gs_form_consulta_optometria_mob_validate_moti_ocular_ppc_fr()
  {
    var nomeCampo_moti_ocular_ppc_fr = "moti_ocular_ppc_fr";
    var var_moti_ocular_ppc_fr = scAjaxGetFieldText(nomeCampo_moti_ocular_ppc_fr);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_consulta_optometria_mob_validate_moti_ocular_ppc_fr(var_moti_ocular_ppc_fr, var_script_case_init, do_ajax_gs_form_consulta_optometria_mob_validate_moti_ocular_ppc_fr_cb);
  } // do_ajax_gs_form_consulta_optometria_mob_validate_moti_ocular_ppc_fr

  function do_ajax_gs_form_consulta_optometria_mob_validate_moti_ocular_ppc_fr_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "moti_ocular_ppc_fr";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_consulta_optometria_mob_validate_moti_ocular_ppc_fr_cb

  // ---------- Validate moti_ocular_ppc_luz
  function do_ajax_gs_form_consulta_optometria_mob_validate_moti_ocular_ppc_luz()
  {
    var nomeCampo_moti_ocular_ppc_luz = "moti_ocular_ppc_luz";
    var var_moti_ocular_ppc_luz = scAjaxGetFieldText(nomeCampo_moti_ocular_ppc_luz);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_consulta_optometria_mob_validate_moti_ocular_ppc_luz(var_moti_ocular_ppc_luz, var_script_case_init, do_ajax_gs_form_consulta_optometria_mob_validate_moti_ocular_ppc_luz_cb);
  } // do_ajax_gs_form_consulta_optometria_mob_validate_moti_ocular_ppc_luz

  function do_ajax_gs_form_consulta_optometria_mob_validate_moti_ocular_ppc_luz_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "moti_ocular_ppc_luz";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_consulta_optometria_mob_validate_moti_ocular_ppc_luz_cb

  // ---------- Validate ducciones_od
  function do_ajax_gs_form_consulta_optometria_mob_validate_ducciones_od()
  {
    var nomeCampo_ducciones_od = "ducciones_od";
    var var_ducciones_od = scAjaxGetFieldText(nomeCampo_ducciones_od);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_consulta_optometria_mob_validate_ducciones_od(var_ducciones_od, var_script_case_init, do_ajax_gs_form_consulta_optometria_mob_validate_ducciones_od_cb);
  } // do_ajax_gs_form_consulta_optometria_mob_validate_ducciones_od

  function do_ajax_gs_form_consulta_optometria_mob_validate_ducciones_od_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "ducciones_od";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_consulta_optometria_mob_validate_ducciones_od_cb

  // ---------- Validate ducciones_oi
  function do_ajax_gs_form_consulta_optometria_mob_validate_ducciones_oi()
  {
    var nomeCampo_ducciones_oi = "ducciones_oi";
    var var_ducciones_oi = scAjaxGetFieldText(nomeCampo_ducciones_oi);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_consulta_optometria_mob_validate_ducciones_oi(var_ducciones_oi, var_script_case_init, do_ajax_gs_form_consulta_optometria_mob_validate_ducciones_oi_cb);
  } // do_ajax_gs_form_consulta_optometria_mob_validate_ducciones_oi

  function do_ajax_gs_form_consulta_optometria_mob_validate_ducciones_oi_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "ducciones_oi";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_consulta_optometria_mob_validate_ducciones_oi_cb

  // ---------- Validate versiones
  function do_ajax_gs_form_consulta_optometria_mob_validate_versiones()
  {
    var nomeCampo_versiones = "versiones";
    var var_versiones = scAjaxGetFieldText(nomeCampo_versiones);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_consulta_optometria_mob_validate_versiones(var_versiones, var_script_case_init, do_ajax_gs_form_consulta_optometria_mob_validate_versiones_cb);
  } // do_ajax_gs_form_consulta_optometria_mob_validate_versiones

  function do_ajax_gs_form_consulta_optometria_mob_validate_versiones_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "versiones";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_consulta_optometria_mob_validate_versiones_cb

  // ---------- Validate queratometria
  function do_ajax_gs_form_consulta_optometria_mob_validate_queratometria()
  {
  } // do_ajax_gs_form_consulta_optometria_mob_validate_queratometria

  function do_ajax_gs_form_consulta_optometria_mob_validate_queratometria_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "queratometria";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_consulta_optometria_mob_validate_queratometria_cb

  // ---------- Validate oftalmoscopia
  function do_ajax_gs_form_consulta_optometria_mob_validate_oftalmoscopia()
  {
  } // do_ajax_gs_form_consulta_optometria_mob_validate_oftalmoscopia

  function do_ajax_gs_form_consulta_optometria_mob_validate_oftalmoscopia_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "oftalmoscopia";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_consulta_optometria_mob_validate_oftalmoscopia_cb

  // ---------- Validate queratometria_od
  function do_ajax_gs_form_consulta_optometria_mob_validate_queratometria_od()
  {
    var nomeCampo_queratometria_od = "queratometria_od";
    var var_queratometria_od = scAjaxGetFieldText(nomeCampo_queratometria_od);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_consulta_optometria_mob_validate_queratometria_od(var_queratometria_od, var_script_case_init, do_ajax_gs_form_consulta_optometria_mob_validate_queratometria_od_cb);
  } // do_ajax_gs_form_consulta_optometria_mob_validate_queratometria_od

  function do_ajax_gs_form_consulta_optometria_mob_validate_queratometria_od_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "queratometria_od";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_consulta_optometria_mob_validate_queratometria_od_cb

  // ---------- Validate queratometria_oi
  function do_ajax_gs_form_consulta_optometria_mob_validate_queratometria_oi()
  {
    var nomeCampo_queratometria_oi = "queratometria_oi";
    var var_queratometria_oi = scAjaxGetFieldText(nomeCampo_queratometria_oi);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_consulta_optometria_mob_validate_queratometria_oi(var_queratometria_oi, var_script_case_init, do_ajax_gs_form_consulta_optometria_mob_validate_queratometria_oi_cb);
  } // do_ajax_gs_form_consulta_optometria_mob_validate_queratometria_oi

  function do_ajax_gs_form_consulta_optometria_mob_validate_queratometria_oi_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "queratometria_oi";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_consulta_optometria_mob_validate_queratometria_oi_cb

  // ---------- Validate oftalmoscopia_od
  function do_ajax_gs_form_consulta_optometria_mob_validate_oftalmoscopia_od()
  {
    var nomeCampo_oftalmoscopia_od = "oftalmoscopia_od";
    var var_oftalmoscopia_od = scAjaxGetFieldText(nomeCampo_oftalmoscopia_od);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_consulta_optometria_mob_validate_oftalmoscopia_od(var_oftalmoscopia_od, var_script_case_init, do_ajax_gs_form_consulta_optometria_mob_validate_oftalmoscopia_od_cb);
  } // do_ajax_gs_form_consulta_optometria_mob_validate_oftalmoscopia_od

  function do_ajax_gs_form_consulta_optometria_mob_validate_oftalmoscopia_od_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "oftalmoscopia_od";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_consulta_optometria_mob_validate_oftalmoscopia_od_cb

  // ---------- Validate oftalmoscopia_oi
  function do_ajax_gs_form_consulta_optometria_mob_validate_oftalmoscopia_oi()
  {
    var nomeCampo_oftalmoscopia_oi = "oftalmoscopia_oi";
    var var_oftalmoscopia_oi = scAjaxGetFieldText(nomeCampo_oftalmoscopia_oi);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_consulta_optometria_mob_validate_oftalmoscopia_oi(var_oftalmoscopia_oi, var_script_case_init, do_ajax_gs_form_consulta_optometria_mob_validate_oftalmoscopia_oi_cb);
  } // do_ajax_gs_form_consulta_optometria_mob_validate_oftalmoscopia_oi

  function do_ajax_gs_form_consulta_optometria_mob_validate_oftalmoscopia_oi_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "oftalmoscopia_oi";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_consulta_optometria_mob_validate_oftalmoscopia_oi_cb

  // ---------- Validate refraccion
  function do_ajax_gs_form_consulta_optometria_mob_validate_refraccion()
  {
  } // do_ajax_gs_form_consulta_optometria_mob_validate_refraccion

  function do_ajax_gs_form_consulta_optometria_mob_validate_refraccion_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "refraccion";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_consulta_optometria_mob_validate_refraccion_cb

  // ---------- Validate refraccion_od_esf
  function do_ajax_gs_form_consulta_optometria_mob_validate_refraccion_od_esf()
  {
    var nomeCampo_refraccion_od_esf = "refraccion_od_esf";
    var var_refraccion_od_esf = scAjaxGetFieldText(nomeCampo_refraccion_od_esf);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_consulta_optometria_mob_validate_refraccion_od_esf(var_refraccion_od_esf, var_script_case_init, do_ajax_gs_form_consulta_optometria_mob_validate_refraccion_od_esf_cb);
  } // do_ajax_gs_form_consulta_optometria_mob_validate_refraccion_od_esf

  function do_ajax_gs_form_consulta_optometria_mob_validate_refraccion_od_esf_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "refraccion_od_esf";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_consulta_optometria_mob_validate_refraccion_od_esf_cb

  // ---------- Validate refraccion_od_cil
  function do_ajax_gs_form_consulta_optometria_mob_validate_refraccion_od_cil()
  {
    var nomeCampo_refraccion_od_cil = "refraccion_od_cil";
    var var_refraccion_od_cil = scAjaxGetFieldText(nomeCampo_refraccion_od_cil);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_consulta_optometria_mob_validate_refraccion_od_cil(var_refraccion_od_cil, var_script_case_init, do_ajax_gs_form_consulta_optometria_mob_validate_refraccion_od_cil_cb);
  } // do_ajax_gs_form_consulta_optometria_mob_validate_refraccion_od_cil

  function do_ajax_gs_form_consulta_optometria_mob_validate_refraccion_od_cil_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "refraccion_od_cil";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_consulta_optometria_mob_validate_refraccion_od_cil_cb

  // ---------- Validate refraccion_od_eje
  function do_ajax_gs_form_consulta_optometria_mob_validate_refraccion_od_eje()
  {
    var nomeCampo_refraccion_od_eje = "refraccion_od_eje";
    var var_refraccion_od_eje = scAjaxGetFieldText(nomeCampo_refraccion_od_eje);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_consulta_optometria_mob_validate_refraccion_od_eje(var_refraccion_od_eje, var_script_case_init, do_ajax_gs_form_consulta_optometria_mob_validate_refraccion_od_eje_cb);
  } // do_ajax_gs_form_consulta_optometria_mob_validate_refraccion_od_eje

  function do_ajax_gs_form_consulta_optometria_mob_validate_refraccion_od_eje_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "refraccion_od_eje";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_consulta_optometria_mob_validate_refraccion_od_eje_cb

  // ---------- Validate av_20_11
  function do_ajax_gs_form_consulta_optometria_mob_validate_av_20_11()
  {
    var nomeCampo_av_20_11 = "av_20_11";
    var var_av_20_11 = scAjaxGetFieldText(nomeCampo_av_20_11);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_consulta_optometria_mob_validate_av_20_11(var_av_20_11, var_script_case_init, do_ajax_gs_form_consulta_optometria_mob_validate_av_20_11_cb);
  } // do_ajax_gs_form_consulta_optometria_mob_validate_av_20_11

  function do_ajax_gs_form_consulta_optometria_mob_validate_av_20_11_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "av_20_11";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_consulta_optometria_mob_validate_av_20_11_cb

  // ---------- Validate refraccion_od_av
  function do_ajax_gs_form_consulta_optometria_mob_validate_refraccion_od_av()
  {
    var nomeCampo_refraccion_od_av = "refraccion_od_av";
    var var_refraccion_od_av = scAjaxGetFieldText(nomeCampo_refraccion_od_av);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_consulta_optometria_mob_validate_refraccion_od_av(var_refraccion_od_av, var_script_case_init, do_ajax_gs_form_consulta_optometria_mob_validate_refraccion_od_av_cb);
  } // do_ajax_gs_form_consulta_optometria_mob_validate_refraccion_od_av

  function do_ajax_gs_form_consulta_optometria_mob_validate_refraccion_od_av_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "refraccion_od_av";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_consulta_optometria_mob_validate_refraccion_od_av_cb

  // ---------- Validate refraccion_od_estatica
  function do_ajax_gs_form_consulta_optometria_mob_validate_refraccion_od_estatica()
  {
    var nomeCampo_refraccion_od_estatica = "refraccion_od_estatica";
    var var_refraccion_od_estatica = scAjaxGetFieldText(nomeCampo_refraccion_od_estatica);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_consulta_optometria_mob_validate_refraccion_od_estatica(var_refraccion_od_estatica, var_script_case_init, do_ajax_gs_form_consulta_optometria_mob_validate_refraccion_od_estatica_cb);
  } // do_ajax_gs_form_consulta_optometria_mob_validate_refraccion_od_estatica

  function do_ajax_gs_form_consulta_optometria_mob_validate_refraccion_od_estatica_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "refraccion_od_estatica";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_consulta_optometria_mob_validate_refraccion_od_estatica_cb

  // ---------- Validate refraccion_oi_esf
  function do_ajax_gs_form_consulta_optometria_mob_validate_refraccion_oi_esf()
  {
    var nomeCampo_refraccion_oi_esf = "refraccion_oi_esf";
    var var_refraccion_oi_esf = scAjaxGetFieldText(nomeCampo_refraccion_oi_esf);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_consulta_optometria_mob_validate_refraccion_oi_esf(var_refraccion_oi_esf, var_script_case_init, do_ajax_gs_form_consulta_optometria_mob_validate_refraccion_oi_esf_cb);
  } // do_ajax_gs_form_consulta_optometria_mob_validate_refraccion_oi_esf

  function do_ajax_gs_form_consulta_optometria_mob_validate_refraccion_oi_esf_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "refraccion_oi_esf";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_consulta_optometria_mob_validate_refraccion_oi_esf_cb

  // ---------- Validate refraccion_oi_cil
  function do_ajax_gs_form_consulta_optometria_mob_validate_refraccion_oi_cil()
  {
    var nomeCampo_refraccion_oi_cil = "refraccion_oi_cil";
    var var_refraccion_oi_cil = scAjaxGetFieldText(nomeCampo_refraccion_oi_cil);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_consulta_optometria_mob_validate_refraccion_oi_cil(var_refraccion_oi_cil, var_script_case_init, do_ajax_gs_form_consulta_optometria_mob_validate_refraccion_oi_cil_cb);
  } // do_ajax_gs_form_consulta_optometria_mob_validate_refraccion_oi_cil

  function do_ajax_gs_form_consulta_optometria_mob_validate_refraccion_oi_cil_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "refraccion_oi_cil";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_consulta_optometria_mob_validate_refraccion_oi_cil_cb

  // ---------- Validate refraccion_oi_eje
  function do_ajax_gs_form_consulta_optometria_mob_validate_refraccion_oi_eje()
  {
    var nomeCampo_refraccion_oi_eje = "refraccion_oi_eje";
    var var_refraccion_oi_eje = scAjaxGetFieldText(nomeCampo_refraccion_oi_eje);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_consulta_optometria_mob_validate_refraccion_oi_eje(var_refraccion_oi_eje, var_script_case_init, do_ajax_gs_form_consulta_optometria_mob_validate_refraccion_oi_eje_cb);
  } // do_ajax_gs_form_consulta_optometria_mob_validate_refraccion_oi_eje

  function do_ajax_gs_form_consulta_optometria_mob_validate_refraccion_oi_eje_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "refraccion_oi_eje";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_consulta_optometria_mob_validate_refraccion_oi_eje_cb

  // ---------- Validate av_20_12
  function do_ajax_gs_form_consulta_optometria_mob_validate_av_20_12()
  {
    var nomeCampo_av_20_12 = "av_20_12";
    var var_av_20_12 = scAjaxGetFieldText(nomeCampo_av_20_12);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_consulta_optometria_mob_validate_av_20_12(var_av_20_12, var_script_case_init, do_ajax_gs_form_consulta_optometria_mob_validate_av_20_12_cb);
  } // do_ajax_gs_form_consulta_optometria_mob_validate_av_20_12

  function do_ajax_gs_form_consulta_optometria_mob_validate_av_20_12_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "av_20_12";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_consulta_optometria_mob_validate_av_20_12_cb

  // ---------- Validate refraccion_oi_av
  function do_ajax_gs_form_consulta_optometria_mob_validate_refraccion_oi_av()
  {
    var nomeCampo_refraccion_oi_av = "refraccion_oi_av";
    var var_refraccion_oi_av = scAjaxGetFieldText(nomeCampo_refraccion_oi_av);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_consulta_optometria_mob_validate_refraccion_oi_av(var_refraccion_oi_av, var_script_case_init, do_ajax_gs_form_consulta_optometria_mob_validate_refraccion_oi_av_cb);
  } // do_ajax_gs_form_consulta_optometria_mob_validate_refraccion_oi_av

  function do_ajax_gs_form_consulta_optometria_mob_validate_refraccion_oi_av_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "refraccion_oi_av";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_consulta_optometria_mob_validate_refraccion_oi_av_cb

  // ---------- Validate refraccion_oi_estatica
  function do_ajax_gs_form_consulta_optometria_mob_validate_refraccion_oi_estatica()
  {
    var nomeCampo_refraccion_oi_estatica = "refraccion_oi_estatica";
    var var_refraccion_oi_estatica = scAjaxGetFieldText(nomeCampo_refraccion_oi_estatica);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_consulta_optometria_mob_validate_refraccion_oi_estatica(var_refraccion_oi_estatica, var_script_case_init, do_ajax_gs_form_consulta_optometria_mob_validate_refraccion_oi_estatica_cb);
  } // do_ajax_gs_form_consulta_optometria_mob_validate_refraccion_oi_estatica

  function do_ajax_gs_form_consulta_optometria_mob_validate_refraccion_oi_estatica_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "refraccion_oi_estatica";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_consulta_optometria_mob_validate_refraccion_oi_estatica_cb

  // ---------- Validate test_color
  function do_ajax_gs_form_consulta_optometria_mob_validate_test_color()
  {
    var nomeCampo_test_color = "test_color";
    var var_test_color = scAjaxGetFieldRadio(nomeCampo_test_color);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_consulta_optometria_mob_validate_test_color(var_test_color, var_script_case_init, do_ajax_gs_form_consulta_optometria_mob_validate_test_color_cb);
  } // do_ajax_gs_form_consulta_optometria_mob_validate_test_color

  function do_ajax_gs_form_consulta_optometria_mob_validate_test_color_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "test_color";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_consulta_optometria_mob_validate_test_color_cb

  // ---------- Validate test_color_observaciones
  function do_ajax_gs_form_consulta_optometria_mob_validate_test_color_observaciones()
  {
    var nomeCampo_test_color_observaciones = "test_color_observaciones";
    var var_test_color_observaciones = scAjaxGetFieldText(nomeCampo_test_color_observaciones);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_consulta_optometria_mob_validate_test_color_observaciones(var_test_color_observaciones, var_script_case_init, do_ajax_gs_form_consulta_optometria_mob_validate_test_color_observaciones_cb);
  } // do_ajax_gs_form_consulta_optometria_mob_validate_test_color_observaciones

  function do_ajax_gs_form_consulta_optometria_mob_validate_test_color_observaciones_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "test_color_observaciones";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_consulta_optometria_mob_validate_test_color_observaciones_cb

  // ---------- Validate esteropsis
  function do_ajax_gs_form_consulta_optometria_mob_validate_esteropsis()
  {
    var nomeCampo_esteropsis = "esteropsis";
    var var_esteropsis = scAjaxGetFieldRadio(nomeCampo_esteropsis);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_consulta_optometria_mob_validate_esteropsis(var_esteropsis, var_script_case_init, do_ajax_gs_form_consulta_optometria_mob_validate_esteropsis_cb);
  } // do_ajax_gs_form_consulta_optometria_mob_validate_esteropsis

  function do_ajax_gs_form_consulta_optometria_mob_validate_esteropsis_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "esteropsis";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_consulta_optometria_mob_validate_esteropsis_cb

  // ---------- Validate esteropsis_observaciones
  function do_ajax_gs_form_consulta_optometria_mob_validate_esteropsis_observaciones()
  {
    var nomeCampo_esteropsis_observaciones = "esteropsis_observaciones";
    var var_esteropsis_observaciones = scAjaxGetFieldText(nomeCampo_esteropsis_observaciones);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_consulta_optometria_mob_validate_esteropsis_observaciones(var_esteropsis_observaciones, var_script_case_init, do_ajax_gs_form_consulta_optometria_mob_validate_esteropsis_observaciones_cb);
  } // do_ajax_gs_form_consulta_optometria_mob_validate_esteropsis_observaciones

  function do_ajax_gs_form_consulta_optometria_mob_validate_esteropsis_observaciones_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "esteropsis_observaciones";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_consulta_optometria_mob_validate_esteropsis_observaciones_cb

  // ---------- Validate ojo_dominante
  function do_ajax_gs_form_consulta_optometria_mob_validate_ojo_dominante()
  {
    var nomeCampo_ojo_dominante = "ojo_dominante";
    var var_ojo_dominante = scAjaxGetFieldRadio(nomeCampo_ojo_dominante);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_consulta_optometria_mob_validate_ojo_dominante(var_ojo_dominante, var_script_case_init, do_ajax_gs_form_consulta_optometria_mob_validate_ojo_dominante_cb);
  } // do_ajax_gs_form_consulta_optometria_mob_validate_ojo_dominante

  function do_ajax_gs_form_consulta_optometria_mob_validate_ojo_dominante_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "ojo_dominante";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_consulta_optometria_mob_validate_ojo_dominante_cb

  // ---------- Validate rx_final_lo
  function do_ajax_gs_form_consulta_optometria_mob_validate_rx_final_lo()
  {
  } // do_ajax_gs_form_consulta_optometria_mob_validate_rx_final_lo

  function do_ajax_gs_form_consulta_optometria_mob_validate_rx_final_lo_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "rx_final_lo";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_consulta_optometria_mob_validate_rx_final_lo_cb

  // ---------- Validate rx_final_od_esf
  function do_ajax_gs_form_consulta_optometria_mob_validate_rx_final_od_esf()
  {
    var nomeCampo_rx_final_od_esf = "rx_final_od_esf";
    var var_rx_final_od_esf = scAjaxGetFieldText(nomeCampo_rx_final_od_esf);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_consulta_optometria_mob_validate_rx_final_od_esf(var_rx_final_od_esf, var_script_case_init, do_ajax_gs_form_consulta_optometria_mob_validate_rx_final_od_esf_cb);
  } // do_ajax_gs_form_consulta_optometria_mob_validate_rx_final_od_esf

  function do_ajax_gs_form_consulta_optometria_mob_validate_rx_final_od_esf_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "rx_final_od_esf";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_consulta_optometria_mob_validate_rx_final_od_esf_cb

  // ---------- Validate rx_final_od_cil
  function do_ajax_gs_form_consulta_optometria_mob_validate_rx_final_od_cil()
  {
    var nomeCampo_rx_final_od_cil = "rx_final_od_cil";
    var var_rx_final_od_cil = scAjaxGetFieldText(nomeCampo_rx_final_od_cil);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_consulta_optometria_mob_validate_rx_final_od_cil(var_rx_final_od_cil, var_script_case_init, do_ajax_gs_form_consulta_optometria_mob_validate_rx_final_od_cil_cb);
  } // do_ajax_gs_form_consulta_optometria_mob_validate_rx_final_od_cil

  function do_ajax_gs_form_consulta_optometria_mob_validate_rx_final_od_cil_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "rx_final_od_cil";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_consulta_optometria_mob_validate_rx_final_od_cil_cb

  // ---------- Validate rx_final_od_eje
  function do_ajax_gs_form_consulta_optometria_mob_validate_rx_final_od_eje()
  {
    var nomeCampo_rx_final_od_eje = "rx_final_od_eje";
    var var_rx_final_od_eje = scAjaxGetFieldText(nomeCampo_rx_final_od_eje);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_consulta_optometria_mob_validate_rx_final_od_eje(var_rx_final_od_eje, var_script_case_init, do_ajax_gs_form_consulta_optometria_mob_validate_rx_final_od_eje_cb);
  } // do_ajax_gs_form_consulta_optometria_mob_validate_rx_final_od_eje

  function do_ajax_gs_form_consulta_optometria_mob_validate_rx_final_od_eje_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "rx_final_od_eje";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_consulta_optometria_mob_validate_rx_final_od_eje_cb

  // ---------- Validate av_20_13
  function do_ajax_gs_form_consulta_optometria_mob_validate_av_20_13()
  {
    var nomeCampo_av_20_13 = "av_20_13";
    var var_av_20_13 = scAjaxGetFieldText(nomeCampo_av_20_13);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_consulta_optometria_mob_validate_av_20_13(var_av_20_13, var_script_case_init, do_ajax_gs_form_consulta_optometria_mob_validate_av_20_13_cb);
  } // do_ajax_gs_form_consulta_optometria_mob_validate_av_20_13

  function do_ajax_gs_form_consulta_optometria_mob_validate_av_20_13_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "av_20_13";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_consulta_optometria_mob_validate_av_20_13_cb

  // ---------- Validate rx_final_od_av
  function do_ajax_gs_form_consulta_optometria_mob_validate_rx_final_od_av()
  {
    var nomeCampo_rx_final_od_av = "rx_final_od_av";
    var var_rx_final_od_av = scAjaxGetFieldText(nomeCampo_rx_final_od_av);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_consulta_optometria_mob_validate_rx_final_od_av(var_rx_final_od_av, var_script_case_init, do_ajax_gs_form_consulta_optometria_mob_validate_rx_final_od_av_cb);
  } // do_ajax_gs_form_consulta_optometria_mob_validate_rx_final_od_av

  function do_ajax_gs_form_consulta_optometria_mob_validate_rx_final_od_av_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "rx_final_od_av";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_consulta_optometria_mob_validate_rx_final_od_av_cb

  // ---------- Validate rx_final_od_add
  function do_ajax_gs_form_consulta_optometria_mob_validate_rx_final_od_add()
  {
    var nomeCampo_rx_final_od_add = "rx_final_od_add";
    var var_rx_final_od_add = scAjaxGetFieldText(nomeCampo_rx_final_od_add);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_consulta_optometria_mob_validate_rx_final_od_add(var_rx_final_od_add, var_script_case_init, do_ajax_gs_form_consulta_optometria_mob_validate_rx_final_od_add_cb);
  } // do_ajax_gs_form_consulta_optometria_mob_validate_rx_final_od_add

  function do_ajax_gs_form_consulta_optometria_mob_validate_rx_final_od_add_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "rx_final_od_add";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_consulta_optometria_mob_validate_rx_final_od_add_cb

  // ---------- Validate av_20_14
  function do_ajax_gs_form_consulta_optometria_mob_validate_av_20_14()
  {
    var nomeCampo_av_20_14 = "av_20_14";
    var var_av_20_14 = scAjaxGetFieldText(nomeCampo_av_20_14);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_consulta_optometria_mob_validate_av_20_14(var_av_20_14, var_script_case_init, do_ajax_gs_form_consulta_optometria_mob_validate_av_20_14_cb);
  } // do_ajax_gs_form_consulta_optometria_mob_validate_av_20_14

  function do_ajax_gs_form_consulta_optometria_mob_validate_av_20_14_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "av_20_14";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_consulta_optometria_mob_validate_av_20_14_cb

  // ---------- Validate rx_final_od_av1
  function do_ajax_gs_form_consulta_optometria_mob_validate_rx_final_od_av1()
  {
    var nomeCampo_rx_final_od_av1 = "rx_final_od_av1";
    var var_rx_final_od_av1 = scAjaxGetFieldText(nomeCampo_rx_final_od_av1);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_consulta_optometria_mob_validate_rx_final_od_av1(var_rx_final_od_av1, var_script_case_init, do_ajax_gs_form_consulta_optometria_mob_validate_rx_final_od_av1_cb);
  } // do_ajax_gs_form_consulta_optometria_mob_validate_rx_final_od_av1

  function do_ajax_gs_form_consulta_optometria_mob_validate_rx_final_od_av1_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "rx_final_od_av1";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_consulta_optometria_mob_validate_rx_final_od_av1_cb

  // ---------- Validate dp_od_1
  function do_ajax_gs_form_consulta_optometria_mob_validate_dp_od_1()
  {
    var nomeCampo_dp_od_1 = "dp_od_1";
    var var_dp_od_1 = scAjaxGetFieldText(nomeCampo_dp_od_1);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_consulta_optometria_mob_validate_dp_od_1(var_dp_od_1, var_script_case_init, do_ajax_gs_form_consulta_optometria_mob_validate_dp_od_1_cb);
  } // do_ajax_gs_form_consulta_optometria_mob_validate_dp_od_1

  function do_ajax_gs_form_consulta_optometria_mob_validate_dp_od_1_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "dp_od_1";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_consulta_optometria_mob_validate_dp_od_1_cb

  // ---------- Validate av_20_15
  function do_ajax_gs_form_consulta_optometria_mob_validate_av_20_15()
  {
    var nomeCampo_av_20_15 = "av_20_15";
    var var_av_20_15 = scAjaxGetFieldText(nomeCampo_av_20_15);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_consulta_optometria_mob_validate_av_20_15(var_av_20_15, var_script_case_init, do_ajax_gs_form_consulta_optometria_mob_validate_av_20_15_cb);
  } // do_ajax_gs_form_consulta_optometria_mob_validate_av_20_15

  function do_ajax_gs_form_consulta_optometria_mob_validate_av_20_15_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "av_20_15";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_consulta_optometria_mob_validate_av_20_15_cb

  // ---------- Validate dp_od
  function do_ajax_gs_form_consulta_optometria_mob_validate_dp_od()
  {
    var nomeCampo_dp_od = "dp_od";
    var var_dp_od = scAjaxGetFieldText(nomeCampo_dp_od);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_consulta_optometria_mob_validate_dp_od(var_dp_od, var_script_case_init, do_ajax_gs_form_consulta_optometria_mob_validate_dp_od_cb);
  } // do_ajax_gs_form_consulta_optometria_mob_validate_dp_od

  function do_ajax_gs_form_consulta_optometria_mob_validate_dp_od_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "dp_od";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_consulta_optometria_mob_validate_dp_od_cb

  // ---------- Validate rx_final_oi_esf
  function do_ajax_gs_form_consulta_optometria_mob_validate_rx_final_oi_esf()
  {
    var nomeCampo_rx_final_oi_esf = "rx_final_oi_esf";
    var var_rx_final_oi_esf = scAjaxGetFieldText(nomeCampo_rx_final_oi_esf);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_consulta_optometria_mob_validate_rx_final_oi_esf(var_rx_final_oi_esf, var_script_case_init, do_ajax_gs_form_consulta_optometria_mob_validate_rx_final_oi_esf_cb);
  } // do_ajax_gs_form_consulta_optometria_mob_validate_rx_final_oi_esf

  function do_ajax_gs_form_consulta_optometria_mob_validate_rx_final_oi_esf_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "rx_final_oi_esf";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_consulta_optometria_mob_validate_rx_final_oi_esf_cb

  // ---------- Validate rx_final_oi_cil
  function do_ajax_gs_form_consulta_optometria_mob_validate_rx_final_oi_cil()
  {
    var nomeCampo_rx_final_oi_cil = "rx_final_oi_cil";
    var var_rx_final_oi_cil = scAjaxGetFieldText(nomeCampo_rx_final_oi_cil);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_consulta_optometria_mob_validate_rx_final_oi_cil(var_rx_final_oi_cil, var_script_case_init, do_ajax_gs_form_consulta_optometria_mob_validate_rx_final_oi_cil_cb);
  } // do_ajax_gs_form_consulta_optometria_mob_validate_rx_final_oi_cil

  function do_ajax_gs_form_consulta_optometria_mob_validate_rx_final_oi_cil_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "rx_final_oi_cil";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_consulta_optometria_mob_validate_rx_final_oi_cil_cb

  // ---------- Validate rx_final_oi_eje
  function do_ajax_gs_form_consulta_optometria_mob_validate_rx_final_oi_eje()
  {
    var nomeCampo_rx_final_oi_eje = "rx_final_oi_eje";
    var var_rx_final_oi_eje = scAjaxGetFieldText(nomeCampo_rx_final_oi_eje);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_consulta_optometria_mob_validate_rx_final_oi_eje(var_rx_final_oi_eje, var_script_case_init, do_ajax_gs_form_consulta_optometria_mob_validate_rx_final_oi_eje_cb);
  } // do_ajax_gs_form_consulta_optometria_mob_validate_rx_final_oi_eje

  function do_ajax_gs_form_consulta_optometria_mob_validate_rx_final_oi_eje_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "rx_final_oi_eje";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_consulta_optometria_mob_validate_rx_final_oi_eje_cb

  // ---------- Validate av_20_16
  function do_ajax_gs_form_consulta_optometria_mob_validate_av_20_16()
  {
    var nomeCampo_av_20_16 = "av_20_16";
    var var_av_20_16 = scAjaxGetFieldText(nomeCampo_av_20_16);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_consulta_optometria_mob_validate_av_20_16(var_av_20_16, var_script_case_init, do_ajax_gs_form_consulta_optometria_mob_validate_av_20_16_cb);
  } // do_ajax_gs_form_consulta_optometria_mob_validate_av_20_16

  function do_ajax_gs_form_consulta_optometria_mob_validate_av_20_16_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "av_20_16";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_consulta_optometria_mob_validate_av_20_16_cb

  // ---------- Validate rx_final_oi_av
  function do_ajax_gs_form_consulta_optometria_mob_validate_rx_final_oi_av()
  {
    var nomeCampo_rx_final_oi_av = "rx_final_oi_av";
    var var_rx_final_oi_av = scAjaxGetFieldText(nomeCampo_rx_final_oi_av);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_consulta_optometria_mob_validate_rx_final_oi_av(var_rx_final_oi_av, var_script_case_init, do_ajax_gs_form_consulta_optometria_mob_validate_rx_final_oi_av_cb);
  } // do_ajax_gs_form_consulta_optometria_mob_validate_rx_final_oi_av

  function do_ajax_gs_form_consulta_optometria_mob_validate_rx_final_oi_av_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "rx_final_oi_av";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_consulta_optometria_mob_validate_rx_final_oi_av_cb

  // ---------- Validate rx_final_oi_add
  function do_ajax_gs_form_consulta_optometria_mob_validate_rx_final_oi_add()
  {
    var nomeCampo_rx_final_oi_add = "rx_final_oi_add";
    var var_rx_final_oi_add = scAjaxGetFieldText(nomeCampo_rx_final_oi_add);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_consulta_optometria_mob_validate_rx_final_oi_add(var_rx_final_oi_add, var_script_case_init, do_ajax_gs_form_consulta_optometria_mob_validate_rx_final_oi_add_cb);
  } // do_ajax_gs_form_consulta_optometria_mob_validate_rx_final_oi_add

  function do_ajax_gs_form_consulta_optometria_mob_validate_rx_final_oi_add_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "rx_final_oi_add";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_consulta_optometria_mob_validate_rx_final_oi_add_cb

  // ---------- Validate av_20_17
  function do_ajax_gs_form_consulta_optometria_mob_validate_av_20_17()
  {
    var nomeCampo_av_20_17 = "av_20_17";
    var var_av_20_17 = scAjaxGetFieldText(nomeCampo_av_20_17);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_consulta_optometria_mob_validate_av_20_17(var_av_20_17, var_script_case_init, do_ajax_gs_form_consulta_optometria_mob_validate_av_20_17_cb);
  } // do_ajax_gs_form_consulta_optometria_mob_validate_av_20_17

  function do_ajax_gs_form_consulta_optometria_mob_validate_av_20_17_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "av_20_17";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_consulta_optometria_mob_validate_av_20_17_cb

  // ---------- Validate rx_final_oi_av1
  function do_ajax_gs_form_consulta_optometria_mob_validate_rx_final_oi_av1()
  {
    var nomeCampo_rx_final_oi_av1 = "rx_final_oi_av1";
    var var_rx_final_oi_av1 = scAjaxGetFieldText(nomeCampo_rx_final_oi_av1);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_consulta_optometria_mob_validate_rx_final_oi_av1(var_rx_final_oi_av1, var_script_case_init, do_ajax_gs_form_consulta_optometria_mob_validate_rx_final_oi_av1_cb);
  } // do_ajax_gs_form_consulta_optometria_mob_validate_rx_final_oi_av1

  function do_ajax_gs_form_consulta_optometria_mob_validate_rx_final_oi_av1_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "rx_final_oi_av1";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_consulta_optometria_mob_validate_rx_final_oi_av1_cb

  // ---------- Validate dp_oi_1
  function do_ajax_gs_form_consulta_optometria_mob_validate_dp_oi_1()
  {
    var nomeCampo_dp_oi_1 = "dp_oi_1";
    var var_dp_oi_1 = scAjaxGetFieldText(nomeCampo_dp_oi_1);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_consulta_optometria_mob_validate_dp_oi_1(var_dp_oi_1, var_script_case_init, do_ajax_gs_form_consulta_optometria_mob_validate_dp_oi_1_cb);
  } // do_ajax_gs_form_consulta_optometria_mob_validate_dp_oi_1

  function do_ajax_gs_form_consulta_optometria_mob_validate_dp_oi_1_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "dp_oi_1";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_consulta_optometria_mob_validate_dp_oi_1_cb

  // ---------- Validate av_20_18
  function do_ajax_gs_form_consulta_optometria_mob_validate_av_20_18()
  {
    var nomeCampo_av_20_18 = "av_20_18";
    var var_av_20_18 = scAjaxGetFieldText(nomeCampo_av_20_18);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_consulta_optometria_mob_validate_av_20_18(var_av_20_18, var_script_case_init, do_ajax_gs_form_consulta_optometria_mob_validate_av_20_18_cb);
  } // do_ajax_gs_form_consulta_optometria_mob_validate_av_20_18

  function do_ajax_gs_form_consulta_optometria_mob_validate_av_20_18_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "av_20_18";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_consulta_optometria_mob_validate_av_20_18_cb

  // ---------- Validate dp_oi
  function do_ajax_gs_form_consulta_optometria_mob_validate_dp_oi()
  {
    var nomeCampo_dp_oi = "dp_oi";
    var var_dp_oi = scAjaxGetFieldText(nomeCampo_dp_oi);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_consulta_optometria_mob_validate_dp_oi(var_dp_oi, var_script_case_init, do_ajax_gs_form_consulta_optometria_mob_validate_dp_oi_cb);
  } // do_ajax_gs_form_consulta_optometria_mob_validate_dp_oi

  function do_ajax_gs_form_consulta_optometria_mob_validate_dp_oi_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "dp_oi";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_consulta_optometria_mob_validate_dp_oi_cb

  // ---------- Validate rx_final_lc
  function do_ajax_gs_form_consulta_optometria_mob_validate_rx_final_lc()
  {
  } // do_ajax_gs_form_consulta_optometria_mob_validate_rx_final_lc

  function do_ajax_gs_form_consulta_optometria_mob_validate_rx_final_lc_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "rx_final_lc";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_consulta_optometria_mob_validate_rx_final_lc_cb

  // ---------- Validate rx_lc_od_esf
  function do_ajax_gs_form_consulta_optometria_mob_validate_rx_lc_od_esf()
  {
    var nomeCampo_rx_lc_od_esf = "rx_lc_od_esf";
    var var_rx_lc_od_esf = scAjaxGetFieldText(nomeCampo_rx_lc_od_esf);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_consulta_optometria_mob_validate_rx_lc_od_esf(var_rx_lc_od_esf, var_script_case_init, do_ajax_gs_form_consulta_optometria_mob_validate_rx_lc_od_esf_cb);
  } // do_ajax_gs_form_consulta_optometria_mob_validate_rx_lc_od_esf

  function do_ajax_gs_form_consulta_optometria_mob_validate_rx_lc_od_esf_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "rx_lc_od_esf";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_consulta_optometria_mob_validate_rx_lc_od_esf_cb

  // ---------- Validate rx_lc_od_cil
  function do_ajax_gs_form_consulta_optometria_mob_validate_rx_lc_od_cil()
  {
    var nomeCampo_rx_lc_od_cil = "rx_lc_od_cil";
    var var_rx_lc_od_cil = scAjaxGetFieldText(nomeCampo_rx_lc_od_cil);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_consulta_optometria_mob_validate_rx_lc_od_cil(var_rx_lc_od_cil, var_script_case_init, do_ajax_gs_form_consulta_optometria_mob_validate_rx_lc_od_cil_cb);
  } // do_ajax_gs_form_consulta_optometria_mob_validate_rx_lc_od_cil

  function do_ajax_gs_form_consulta_optometria_mob_validate_rx_lc_od_cil_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "rx_lc_od_cil";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_consulta_optometria_mob_validate_rx_lc_od_cil_cb

  // ---------- Validate rx_lc_od_eje
  function do_ajax_gs_form_consulta_optometria_mob_validate_rx_lc_od_eje()
  {
    var nomeCampo_rx_lc_od_eje = "rx_lc_od_eje";
    var var_rx_lc_od_eje = scAjaxGetFieldText(nomeCampo_rx_lc_od_eje);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_consulta_optometria_mob_validate_rx_lc_od_eje(var_rx_lc_od_eje, var_script_case_init, do_ajax_gs_form_consulta_optometria_mob_validate_rx_lc_od_eje_cb);
  } // do_ajax_gs_form_consulta_optometria_mob_validate_rx_lc_od_eje

  function do_ajax_gs_form_consulta_optometria_mob_validate_rx_lc_od_eje_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "rx_lc_od_eje";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_consulta_optometria_mob_validate_rx_lc_od_eje_cb

  // ---------- Validate rx_lc_od_tipolente
  function do_ajax_gs_form_consulta_optometria_mob_validate_rx_lc_od_tipolente()
  {
    var nomeCampo_rx_lc_od_tipolente = "rx_lc_od_tipolente";
    var var_rx_lc_od_tipolente = scAjaxGetFieldText(nomeCampo_rx_lc_od_tipolente);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_consulta_optometria_mob_validate_rx_lc_od_tipolente(var_rx_lc_od_tipolente, var_script_case_init, do_ajax_gs_form_consulta_optometria_mob_validate_rx_lc_od_tipolente_cb);
  } // do_ajax_gs_form_consulta_optometria_mob_validate_rx_lc_od_tipolente

  function do_ajax_gs_form_consulta_optometria_mob_validate_rx_lc_od_tipolente_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "rx_lc_od_tipolente";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_consulta_optometria_mob_validate_rx_lc_od_tipolente_cb

  // ---------- Validate rx_lc_oi_esf
  function do_ajax_gs_form_consulta_optometria_mob_validate_rx_lc_oi_esf()
  {
    var nomeCampo_rx_lc_oi_esf = "rx_lc_oi_esf";
    var var_rx_lc_oi_esf = scAjaxGetFieldText(nomeCampo_rx_lc_oi_esf);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_consulta_optometria_mob_validate_rx_lc_oi_esf(var_rx_lc_oi_esf, var_script_case_init, do_ajax_gs_form_consulta_optometria_mob_validate_rx_lc_oi_esf_cb);
  } // do_ajax_gs_form_consulta_optometria_mob_validate_rx_lc_oi_esf

  function do_ajax_gs_form_consulta_optometria_mob_validate_rx_lc_oi_esf_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "rx_lc_oi_esf";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_consulta_optometria_mob_validate_rx_lc_oi_esf_cb

  // ---------- Validate rx_lc_oi_cil
  function do_ajax_gs_form_consulta_optometria_mob_validate_rx_lc_oi_cil()
  {
    var nomeCampo_rx_lc_oi_cil = "rx_lc_oi_cil";
    var var_rx_lc_oi_cil = scAjaxGetFieldText(nomeCampo_rx_lc_oi_cil);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_consulta_optometria_mob_validate_rx_lc_oi_cil(var_rx_lc_oi_cil, var_script_case_init, do_ajax_gs_form_consulta_optometria_mob_validate_rx_lc_oi_cil_cb);
  } // do_ajax_gs_form_consulta_optometria_mob_validate_rx_lc_oi_cil

  function do_ajax_gs_form_consulta_optometria_mob_validate_rx_lc_oi_cil_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "rx_lc_oi_cil";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_consulta_optometria_mob_validate_rx_lc_oi_cil_cb

  // ---------- Validate rx_lc_oi_eje
  function do_ajax_gs_form_consulta_optometria_mob_validate_rx_lc_oi_eje()
  {
    var nomeCampo_rx_lc_oi_eje = "rx_lc_oi_eje";
    var var_rx_lc_oi_eje = scAjaxGetFieldText(nomeCampo_rx_lc_oi_eje);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_consulta_optometria_mob_validate_rx_lc_oi_eje(var_rx_lc_oi_eje, var_script_case_init, do_ajax_gs_form_consulta_optometria_mob_validate_rx_lc_oi_eje_cb);
  } // do_ajax_gs_form_consulta_optometria_mob_validate_rx_lc_oi_eje

  function do_ajax_gs_form_consulta_optometria_mob_validate_rx_lc_oi_eje_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "rx_lc_oi_eje";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_consulta_optometria_mob_validate_rx_lc_oi_eje_cb

  // ---------- Validate rx_lc_oi_tipolente
  function do_ajax_gs_form_consulta_optometria_mob_validate_rx_lc_oi_tipolente()
  {
    var nomeCampo_rx_lc_oi_tipolente = "rx_lc_oi_tipolente";
    var var_rx_lc_oi_tipolente = scAjaxGetFieldText(nomeCampo_rx_lc_oi_tipolente);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_consulta_optometria_mob_validate_rx_lc_oi_tipolente(var_rx_lc_oi_tipolente, var_script_case_init, do_ajax_gs_form_consulta_optometria_mob_validate_rx_lc_oi_tipolente_cb);
  } // do_ajax_gs_form_consulta_optometria_mob_validate_rx_lc_oi_tipolente

  function do_ajax_gs_form_consulta_optometria_mob_validate_rx_lc_oi_tipolente_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "rx_lc_oi_tipolente";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_consulta_optometria_mob_validate_rx_lc_oi_tipolente_cb

  // ---------- Validate diagnosticos_label
  function do_ajax_gs_form_consulta_optometria_mob_validate_diagnosticos_label()
  {
  } // do_ajax_gs_form_consulta_optometria_mob_validate_diagnosticos_label

  function do_ajax_gs_form_consulta_optometria_mob_validate_diagnosticos_label_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "diagnosticos_label";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_consulta_optometria_mob_validate_diagnosticos_label_cb

  // ---------- Validate cod_cie10
  function do_ajax_gs_form_consulta_optometria_mob_validate_cod_cie10()
  {
    var nomeCampo_cod_cie10 = "cod_cie10";
    var var_cod_cie10 = scAjaxGetFieldText(nomeCampo_cod_cie10);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_consulta_optometria_mob_validate_cod_cie10(var_cod_cie10, var_script_case_init, do_ajax_gs_form_consulta_optometria_mob_validate_cod_cie10_cb);
  } // do_ajax_gs_form_consulta_optometria_mob_validate_cod_cie10

  function do_ajax_gs_form_consulta_optometria_mob_validate_cod_cie10_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "cod_cie10";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_consulta_optometria_mob_validate_cod_cie10_cb

  // ---------- Validate enf_cie10
  function do_ajax_gs_form_consulta_optometria_mob_validate_enf_cie10()
  {
  } // do_ajax_gs_form_consulta_optometria_mob_validate_enf_cie10

  function do_ajax_gs_form_consulta_optometria_mob_validate_enf_cie10_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "enf_cie10";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_consulta_optometria_mob_validate_enf_cie10_cb

  // ---------- Validate tipo_diagnostico
  function do_ajax_gs_form_consulta_optometria_mob_validate_tipo_diagnostico()
  {
    var nomeCampo_tipo_diagnostico = "tipo_diagnostico";
    var var_tipo_diagnostico = scAjaxGetFieldSelect(nomeCampo_tipo_diagnostico);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_consulta_optometria_mob_validate_tipo_diagnostico(var_tipo_diagnostico, var_script_case_init, do_ajax_gs_form_consulta_optometria_mob_validate_tipo_diagnostico_cb);
  } // do_ajax_gs_form_consulta_optometria_mob_validate_tipo_diagnostico

  function do_ajax_gs_form_consulta_optometria_mob_validate_tipo_diagnostico_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "tipo_diagnostico";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_consulta_optometria_mob_validate_tipo_diagnostico_cb

  // ---------- Validate comentarios
  function do_ajax_gs_form_consulta_optometria_mob_validate_comentarios()
  {
    var nomeCampo_comentarios = "comentarios";
    var var_comentarios = scAjaxGetFieldText(nomeCampo_comentarios);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_consulta_optometria_mob_validate_comentarios(var_comentarios, var_script_case_init, do_ajax_gs_form_consulta_optometria_mob_validate_comentarios_cb);
  } // do_ajax_gs_form_consulta_optometria_mob_validate_comentarios

  function do_ajax_gs_form_consulta_optometria_mob_validate_comentarios_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "comentarios";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_consulta_optometria_mob_validate_comentarios_cb

  // ---------- Validate bot_terapps
  function do_ajax_gs_form_consulta_optometria_mob_validate_bot_terapps()
  {
  } // do_ajax_gs_form_consulta_optometria_mob_validate_bot_terapps

  function do_ajax_gs_form_consulta_optometria_mob_validate_bot_terapps_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "bot_terapps";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_consulta_optometria_mob_validate_bot_terapps_cb

  // ---------- Validate detalle_diagnostico
  function do_ajax_gs_form_consulta_optometria_mob_validate_detalle_diagnostico()
  {
    var nomeCampo_detalle_diagnostico = "detalle_diagnostico";
    var var_detalle_diagnostico = scAjaxGetFieldText(nomeCampo_detalle_diagnostico);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_consulta_optometria_mob_validate_detalle_diagnostico(var_detalle_diagnostico, var_script_case_init, do_ajax_gs_form_consulta_optometria_mob_validate_detalle_diagnostico_cb);
  } // do_ajax_gs_form_consulta_optometria_mob_validate_detalle_diagnostico

  function do_ajax_gs_form_consulta_optometria_mob_validate_detalle_diagnostico_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "detalle_diagnostico";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_consulta_optometria_mob_validate_detalle_diagnostico_cb

  // ---------- Validate observaciones
  function do_ajax_gs_form_consulta_optometria_mob_validate_observaciones()
  {
    var nomeCampo_observaciones = "observaciones";
    var var_observaciones = scAjaxGetFieldText(nomeCampo_observaciones);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_consulta_optometria_mob_validate_observaciones(var_observaciones, var_script_case_init, do_ajax_gs_form_consulta_optometria_mob_validate_observaciones_cb);
  } // do_ajax_gs_form_consulta_optometria_mob_validate_observaciones

  function do_ajax_gs_form_consulta_optometria_mob_validate_observaciones_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "observaciones";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_consulta_optometria_mob_validate_observaciones_cb

  // ---------- Validate recomendaciones
  function do_ajax_gs_form_consulta_optometria_mob_validate_recomendaciones()
  {
    var nomeCampo_recomendaciones = "recomendaciones";
    var var_recomendaciones = scAjaxGetFieldText(nomeCampo_recomendaciones);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_consulta_optometria_mob_validate_recomendaciones(var_recomendaciones, var_script_case_init, do_ajax_gs_form_consulta_optometria_mob_validate_recomendaciones_cb);
  } // do_ajax_gs_form_consulta_optometria_mob_validate_recomendaciones

  function do_ajax_gs_form_consulta_optometria_mob_validate_recomendaciones_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "recomendaciones";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_consulta_optometria_mob_validate_recomendaciones_cb

  // ---------- Validate fecha_control
  function do_ajax_gs_form_consulta_optometria_mob_validate_fecha_control()
  {
    var nomeCampo_fecha_control = "fecha_control";
    var var_fecha_control = scAjaxGetFieldText(nomeCampo_fecha_control);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_consulta_optometria_mob_validate_fecha_control(var_fecha_control, var_script_case_init, do_ajax_gs_form_consulta_optometria_mob_validate_fecha_control_cb);
  } // do_ajax_gs_form_consulta_optometria_mob_validate_fecha_control

  function do_ajax_gs_form_consulta_optometria_mob_validate_fecha_control_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "fecha_control";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_consulta_optometria_mob_validate_fecha_control_cb

  // ---------- Event onchange cod_cie10
  function do_ajax_gs_form_consulta_optometria_mob_event_cod_cie10_onchange()
  {
    var var_cod_cie10 = scAjaxGetFieldText("cod_cie10");
    var var_enf_cie10 = scAjaxGetFieldText("enf_cie10");
    var var_script_case_init = document.F2.script_case_init.value;
    scAjaxProcOn(true);
    x_ajax_gs_form_consulta_optometria_mob_event_cod_cie10_onchange(var_cod_cie10, var_enf_cie10, var_script_case_init, do_ajax_gs_form_consulta_optometria_mob_event_cod_cie10_onchange_cb);
  } // do_ajax_gs_form_consulta_optometria_mob_event_cod_cie10_onchange

  function do_ajax_gs_form_consulta_optometria_mob_event_cod_cie10_onchange_cb(sResp)
  {
    scAjaxProcOff(true);
    oResp = scAjaxResponse(sResp);
    sFieldValid = "cod_cie10";
    scEventControl_onChange(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "onchange");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    if (!scAjaxHasError())
    {
      scAjaxSetFields();
      scAjaxSetVariables();
    }
    scAjaxShowDebug();
    scAjaxSetDisplay();
    scAjaxSetLabel();
    scAjaxSetReadonly();
    scAjaxSetMaster();
    scAjaxAlert(do_ajax_gs_form_consulta_optometria_mob_event_cod_cie10_onchange_cb_after_alert);
  } // do_ajax_gs_form_consulta_optometria_mob_event_cod_cie10_onchange_cb
  function do_ajax_gs_form_consulta_optometria_mob_event_cod_cie10_onchange_cb_after_alert() {
    scAjaxMessage();
    scAjaxJavascript();
    scAjaxSetFocus();
    scAjaxRedir();
  } // do_ajax_gs_form_consulta_optometria_mob_event_cod_cie10_onchange_cb_after_alert

  // ---------- Event onchange enf_cie10
  function do_ajax_gs_form_consulta_optometria_mob_event_enf_cie10_onchange()
  {
    var var_enf_cie10 = scAjaxGetFieldText("enf_cie10");
    var var_cod_cie10 = scAjaxGetFieldText("cod_cie10");
    var var_script_case_init = document.F2.script_case_init.value;
    scAjaxProcOn(true);
    x_ajax_gs_form_consulta_optometria_mob_event_enf_cie10_onchange(var_enf_cie10, var_cod_cie10, var_script_case_init, do_ajax_gs_form_consulta_optometria_mob_event_enf_cie10_onchange_cb);
  } // do_ajax_gs_form_consulta_optometria_mob_event_enf_cie10_onchange

  function do_ajax_gs_form_consulta_optometria_mob_event_enf_cie10_onchange_cb(sResp)
  {
    scAjaxProcOff(true);
    oResp = scAjaxResponse(sResp);
    sFieldValid = "enf_cie10";
    scEventControl_onChange(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "onchange");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    if (!scAjaxHasError())
    {
      scAjaxSetFields();
      scAjaxSetVariables();
    }
    scAjaxShowDebug();
    scAjaxSetDisplay();
    scAjaxSetLabel();
    scAjaxSetReadonly();
    scAjaxSetMaster();
    scAjaxAlert(do_ajax_gs_form_consulta_optometria_mob_event_enf_cie10_onchange_cb_after_alert);
  } // do_ajax_gs_form_consulta_optometria_mob_event_enf_cie10_onchange_cb
  function do_ajax_gs_form_consulta_optometria_mob_event_enf_cie10_onchange_cb_after_alert() {
    scAjaxMessage();
    scAjaxJavascript();
    scAjaxSetFocus();
    scAjaxRedir();
  } // do_ajax_gs_form_consulta_optometria_mob_event_enf_cie10_onchange_cb_after_alert

  // ---------- Event onclick scajaxbutton_boton_diag
  function do_ajax_gs_form_consulta_optometria_mob_event_scajaxbutton_boton_diag_onclick()
  {
    var var_cod_cie10 = scAjaxGetFieldText("cod_cie10");
    var var_enf_cie10 = scAjaxGetFieldText("enf_cie10");
    var var_tipo_diagnostico = scAjaxGetFieldSelect("tipo_diagnostico");
    var var_comentarios = scAjaxGetFieldText("comentarios");
    var var_script_case_init = document.F2.script_case_init.value;
    scAjaxProcOn(true);
    x_ajax_gs_form_consulta_optometria_mob_event_scajaxbutton_boton_diag_onclick(var_cod_cie10, var_enf_cie10, var_tipo_diagnostico, var_comentarios, var_script_case_init, do_ajax_gs_form_consulta_optometria_mob_event_scajaxbutton_boton_diag_onclick_cb);
  } // do_ajax_gs_form_consulta_optometria_mob_event_scajaxbutton_boton_diag_onclick

  function do_ajax_gs_form_consulta_optometria_mob_event_scajaxbutton_boton_diag_onclick_cb(sResp)
  {
    scAjaxProcOff(true);
    oResp = scAjaxResponse(sResp);
    sFieldValid = "scajaxbutton_boton_diag";
    scAjaxUpdateFieldErrors(sFieldValid, "onclick");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    if (!scAjaxHasError())
    {
      scAjaxSetFields();
      scAjaxSetVariables();
    }
    scAjaxShowDebug();
    scAjaxSetDisplay();
    scAjaxSetLabel();
    scAjaxSetReadonly();
    scAjaxSetMaster();
    scAjaxAlert(do_ajax_gs_form_consulta_optometria_mob_event_scajaxbutton_boton_diag_onclick_cb_after_alert);
  } // do_ajax_gs_form_consulta_optometria_mob_event_scajaxbutton_boton_diag_onclick_cb
  function do_ajax_gs_form_consulta_optometria_mob_event_scajaxbutton_boton_diag_onclick_cb_after_alert() {
    scAjaxMessage();
    scAjaxJavascript();
    scAjaxSetFocus();
    scAjaxRedir();
  } // do_ajax_gs_form_consulta_optometria_mob_event_scajaxbutton_boton_diag_onclick_cb_after_alert
function scAjaxShowErrorDisplay(sErrorId, sErrorMsg) {
	if ("table" != sErrorId && !$("id_error_display_" + sErrorId + "_frame").hasClass('scFormToastDivFixed')) {
		scAjaxShowErrorDisplay_default(sErrorId, sErrorMsg);
	}
	else {
		scAjaxShowErrorDisplay_toast(sErrorId, sErrorMsg);
	}
} // scAjaxShowErrorDisplay

function scAjaxHideErrorDisplay(sErrorId, sErrorMsg) {
	if ("table" != sErrorId && !$("id_error_display_" + sErrorId + "_frame").hasClass('scFormToastDivFixed')) {
		scAjaxHideErrorDisplay_default(sErrorId, sErrorMsg);
	}
	else {
		scAjaxHideErrorDisplay_toast(sErrorId, sErrorMsg);
	}
} // scAjaxHideErrorDisplay

function scAjaxShowErrorDisplay_toast(sErrorId, sErrorMsg) {
	params = {type: 'error'};
	scJs_alert_sweetalert(sErrorMsg, function() { scAjaxHideErrorDisplay(sErrorId, sErrorMsg); }, scJs_sweetalert_params(params));
} // scAjaxShowErrorDisplay_toast

function scAjaxHideErrorDisplay_toast(sErrorId, bForce) {
	if (document.getElementById("id_error_display_" + sErrorId + "_frame")) {
		if (null == bForce) {
			bForce = true;
		}
		if (bForce) {
			var $oField = $('#id_sc_field_' + sErrorId);
			if (0 < $oField.length) {
				$oField.removeClass(sc_css_status);
			}
		}
	}
} // scAjaxHideErrorDisplay_toast

function scAjaxShowMessage(messageType) {
	scAjaxShowMessage_toast(true, messageType);
} // scAjaxShowMessage_toast

function scAjaxHideMessage() {
} // scAjaxHideMessage_toast

function scAjaxShowMessage_toast(isToast, messageType) {
	if (!oResp["msgDisplay"] || !oResp["msgDisplay"]["msgText"]) {
		return;
	}

	if (oResp["msgDisplay"]["toast"] || isToast) {
		_scAjaxShowMessageToast({title: scMsgDefTitle, message: oResp["msgDisplay"]["msgText"], isModal: false, timeout: sc_ajaxMsgTime, showButton: false, buttonLabel: "Ok", topPos: 0, leftPos: 0, width: 0, height: 0, redirUrl: "", redirTarget: "", redirParam: "", showClose: false, showBodyIcon: true, isToast: true, toastPos: "", type: messageType});
	}
	else {
		scJs_alert(oResp["msgDisplay"]["msgText"], scForm_cancel, {});
	}
} // scAjaxShowMessage_toast

function _scAjaxShowMessageToast(params) {
	var sweetAlertParams = {toast: true, showConfirmButton: false};

	if ("" != params["type"]) {
		sweetAlertParams["type"] = params["type"];
	}

	if ("" != params["title"]) {
		sweetAlertParams["title"] = scAjaxSpecCharParser(params["title"]);
	}

	if ("" != params["toastPos"]) {
		sweetAlertParams["position"] = params["toastPos"];
	}

	if (null == sweetAlertParams["position"]) {
		sweetAlertParams["position"] = "top-end";
	}

	if (null == sweetAlertParams["timer"]) {
		sweetAlertParams["timer"] = 3000;
	}

	scJs_alert_sweetalert(scAjaxSpecCharParser(params["message"]), scForm_cancel, scJs_sweetalert_params(sweetAlertParams));
} // _scAjaxShowMessageToast

function _scAjaxShowMessage(params) {
	if (params["isToast"]) {
		_scAjaxShowMessageToast(params);
	}
	else {
		if ("" != params["redirUrl"] && "" != params["redirTarget"]) {
            document.form_ajax_redir_2.action = params["redirUrl"];
            document.form_ajax_redir_2.target = params["redirTarget"];
            document.form_ajax_redir_2.nmgp_parms.value = params["redirParams"];
            document.form_ajax_redir_2.script_case_init.value = scMsgDefScInit;
			callbackOk = function() { document.form_ajax_redir_2.submit(); };
		}
		else if ("" != params["redirUrl"] && "" == params["redirTarget"]) {
            document.form_ajax_redir_1.action = params["redirUrl"];
            document.form_ajax_redir_1.nmgp_parms.value = params["redirParams"];
			callbackOk = function() { document.form_ajax_redir_1.submit(); };
		}
		else {
			callbackOk = scForm_cancel;
		}

		var alertParams = {title: params["title"]};
		if (0 < params["width"]) {
			alertParams["width"] = params["width"];
		}
		if (0 < params["timeout"]) {
			alertParams["timer"] = params["timeout"] * 1000;
		}
		if (!params["showButton"]) {
			alertParams["showConfirmButton"] = false;
		}
		if ("" != params["buttonLabel"]) {
			alertParams["confirmButtonText"] = params["buttonLabel"];
		}
		if ("" != params["type"]) {
			alertParams["type"] = params["type"];
		}

		scJs_alert_sweetalert(params["message"], callbackOk, scJs_sweetalert_params(alertParams));
	}
} // _scAjaxShowMessage

<?php
$confirmButtonClass = '';
$cancelButtonClass  = '';
$confirmButtonFA    = '';
$cancelButtonFA     = '';
$confirmButtonFAPos = '';
$cancelButtonFAPos  = '';
if (isset($this->arr_buttons['bsweetalert_ok']) && isset($this->arr_buttons['bsweetalert_ok']['style']) && '' != $this->arr_buttons['bsweetalert_ok']['style']) {
	$confirmButtonClass = 'scButton_' . $this->arr_buttons['bsweetalert_ok']['style'];
}
if (isset($this->arr_buttons['bsweetalert_cancel']) && isset($this->arr_buttons['bsweetalert_cancel']['style']) && '' != $this->arr_buttons['bsweetalert_cancel']['style']) {
	$cancelButtonClass = 'scButton_' . $this->arr_buttons['bsweetalert_cancel']['style'];
}
if (isset($this->arr_buttons['bsweetalert_ok']) && isset($this->arr_buttons['bsweetalert_ok']['fontawesomeicon']) && '' != $this->arr_buttons['bsweetalert_ok']['fontawesomeicon']) {
	$confirmButtonFA = $this->arr_buttons['bsweetalert_ok']['fontawesomeicon'];
}
if (isset($this->arr_buttons['bsweetalert_cancel']) && isset($this->arr_buttons['bsweetalert_cancel']['fontawesomeicon']) && '' != $this->arr_buttons['bsweetalert_cancel']['fontawesomeicon']) {
	$cancelButtonFA = $this->arr_buttons['bsweetalert_cancel']['fontawesomeicon'];
}
if (isset($this->arr_buttons['bsweetalert_ok']) && isset($this->arr_buttons['bsweetalert_ok']['display_position']) && 'img_right' != $this->arr_buttons['bsweetalert_ok']['display_position']) {
	$confirmButtonFAPos = 'text_right';
}
if (isset($this->arr_buttons['bsweetalert_cancel']) && isset($this->arr_buttons['bsweetalert_cancel']['display_position']) && 'img_right' != $this->arr_buttons['bsweetalert_cancel']['display_position']) {
	$cancelButtonFAPos = 'text_right';
}
?>
function scJs_alert(message, callbackOk, params) {
    message = message.replace(/<!--SC_NL-->/gi, "<br />");
	scJs_alert_sweetalert(message, callbackOk, scJs_sweetalert_params(params));
} // scJs_alert

function scJs_confirm(message, callbackOk, callbackCancel) {
	scJs_confirm_sweetalert(message, callbackOk, callbackCancel);
} // scJs_confirm

function scJs_alert_sweetalert(message, callbackOk, params) {
	var sweetAlertConfig;

	if (null == params) {
		params = {};
	}

	params['html'] = message;

	sweetAlertConfig = params;

	Swal.fire(sweetAlertConfig).then(function (result) {
		if (result.value) {
			if (typeof callbackOk == "function") {
				callbackOk();
			}
		}
		else if (result.dismiss == Swal.DismissReason.timer || result.dismiss == Swal.DismissReason.close) {
			Swal.close();
            $(".swal2-container.swal2-shown").remove();
		}
        else {
            console.log(result.dismiss);
        }
	});
} // scJs_alert_sweetalert

function scJs_confirm_sweetalert(message, callbackOk, callbackCancel) {
	var sweetAlertConfig, params = {};

	params['html'] = message;
	params['type'] = 'question';
	params['showCancelButton'] = true;

	sweetAlertConfig = scJs_sweetalert_params(params);

	Swal.fire(sweetAlertConfig).then(function (result) {
		if (result.value) {
			callbackOk();
		}
		else if (result.dismiss === Swal.DismissReason.backdrop || result.dismiss === Swal.DismissReason.cancel || result.dismiss === Swal.DismissReason.esc) {
			callbackCancel();
		}
	});
} // scJs_confirm_sweetalert

function scJs_sweetalert_params(params) {
	var parName, confirmText, confirmFA, confirmPos, cancelText, cancelFA, cancelPos, sweetAlertConfig;

	sweetAlertConfig = {
		customClass: {
			popup: 'scSweetAlertPopup',
			header: 'scSweetAlertHeader',
			content: 'scSweetAlertMessage',
			confirmButton: '<?php echo $confirmButtonClass; ?>',
			cancelButton: '<?php echo $cancelButtonClass; ?>'
		}
	};

	confirmText = '<?php echo isset($this->arr_buttons['bsweetalert_ok']['value']) ? $this->arr_buttons['bsweetalert_ok']['value'] : $this->Ini->Nm_lang['lang_btns_cfrm'] ?>';
	confirmFA = '<?php echo $confirmButtonFA ?>';
	confirmPos = '<?php echo $confirmButtonFAPos ?>';
	cancelText = '<?php echo isset($this->arr_buttons['bsweetalert_cancel']['value']) ? $this->arr_buttons['bsweetalert_cancel']['value'] : $this->Ini->Nm_lang['lang_btns_cncl'] ?>';
	cancelFA = '<?php echo $cancelButtonFA ?>';
	cancelPos = '<?php echo $cancelButtonFAPos ?>';

	for (parName in params) {
		if ('confirmButtonText' == parName) {
			confirmText = params[parName];
		}
		else if ('confirmButtonFA' == parName) {
			confirmFA = params[parName];
		}
		else if ('confirmButtonFAPos' == parName) {
			confirmPos = params[parName];
		}
		else if ('cancelButtonText' == parName) {
			cancelText = params[parName];
		}
		else if ('cancelButtonFA' == parName) {
			cancelFA = params[parName];
		}
		else if ('cancelButtonFAPos' == parName) {
			cancelPos = params[parName];
		}
		else {
			sweetAlertConfig[parName] = params[parName];
		}
	}

	if ('' != confirmFA) {
		if ('text_right' == confirmPos) {
			confirmText = '<i class="fas ' + confirmFA + '"></i> ' + confirmText;
		}
		else {
			confirmText += ' <i class="fas ' + confirmFA + '"></i>';
		}
	}
	if ('' != cancelFA) {
		if ('text_right' == cancelPos) {
			cancelText = '<i class="fas ' + cancelFA + '"></i> ' + cancelText;
		}
		else {
			cancelText += ' <i class="fas ' + cancelFA + '"></i>';
		}
	}

	sweetAlertConfig['confirmButtonText'] = confirmText;
	sweetAlertConfig['cancelButtonText'] = cancelText;

	if (sweetAlertConfig['toast']) {
		sweetAlertConfig['showConfirmButton'] = false;
		sweetAlertConfig['showCancelButton'] = false;
		sweetAlertConfig['customClass']['popup'] = 'scToastPopup';
		sweetAlertConfig['customClass']['header'] = 'scToastHeader';
		sweetAlertConfig['customClass']['content'] = 'scToastMessage';
		if (null == sweetAlertConfig['timer']) {
			sweetAlertConfig['timer'] = 3000;
		}
		if (null == sweetAlertConfig["position"]) {
			sweetAlertConfig["position"] = "top-end";
		}
	}

	return sweetAlertConfig;
} // scJs_sweetalert_params

  // ---------- Form
  function do_ajax_gs_form_consulta_optometria_mob_submit_form()
  {
    if (scEventControl_active("")) {
      setTimeout(function() { do_ajax_gs_form_consulta_optometria_mob_submit_form(); }, 500);
      return;
    }
    scAjaxHideMessage();
    var var_rx_en_uso = scAjaxGetFieldHidden("rx_en_uso");
    var var_rx_uso_od_esf = scAjaxGetFieldText("rx_uso_od_esf");
    var var_rx_uso_od_cil = scAjaxGetFieldText("rx_uso_od_cil");
    var var_rx_uso_od_eje = scAjaxGetFieldText("rx_uso_od_eje");
    var var_av_20_1 = scAjaxGetFieldText("av_20_1");
    var var_rx_uso_od_av = scAjaxGetFieldText("rx_uso_od_av");
    var var_rx_uso_od_add = scAjaxGetFieldText("rx_uso_od_add");
    var var_av_20_2 = scAjaxGetFieldText("av_20_2");
    var var_rx_uso_od_av1 = scAjaxGetFieldText("rx_uso_od_av1");
    var var_rx_uso_od_tipo_lente = scAjaxGetFieldSelect("rx_uso_od_tipo_lente");
    var var_rx_uso_oi_esf = scAjaxGetFieldText("rx_uso_oi_esf");
    var var_rx_uso_oi_cil = scAjaxGetFieldText("rx_uso_oi_cil");
    var var_rx_uso_oi_eje = scAjaxGetFieldText("rx_uso_oi_eje");
    var var_av_20_3 = scAjaxGetFieldText("av_20_3");
    var var_rx_uso_oi_av = scAjaxGetFieldText("rx_uso_oi_av");
    var var_rx_uso_oi_add = scAjaxGetFieldText("rx_uso_oi_add");
    var var_av_20_4 = scAjaxGetFieldText("av_20_4");
    var var_rx_uso_oi_av1 = scAjaxGetFieldText("rx_uso_oi_av1");
    var var_rx_uso_oi_tipo_lente = scAjaxGetFieldSelect("rx_uso_oi_tipo_lente");
    var var_rx_uso_observaciones = scAjaxGetFieldText("rx_uso_observaciones");
    var var_av_sin_rx = scAjaxGetFieldHidden("av_sin_rx");
    var var_av_20_5 = scAjaxGetFieldText("av_20_5");
    var var_av_sinrx_od_vl = scAjaxGetFieldText("av_sinrx_od_vl");
    var var_av_20_6 = scAjaxGetFieldText("av_20_6");
    var var_av_sinrx_od_vp = scAjaxGetFieldText("av_sinrx_od_vp");
    var var_av_20_7 = scAjaxGetFieldText("av_20_7");
    var var_av_sinrx_od_ph = scAjaxGetFieldText("av_sinrx_od_ph");
    var var_av_sinrx_od_examen_externo = scAjaxGetFieldText("av_sinrx_od_examen_externo");
    var var_av_20_8 = scAjaxGetFieldText("av_20_8");
    var var_av_sinrx_oi_vl = scAjaxGetFieldText("av_sinrx_oi_vl");
    var var_av_20_9 = scAjaxGetFieldText("av_20_9");
    var var_av_sinrx_oi_vp = scAjaxGetFieldText("av_sinrx_oi_vp");
    var var_av_20_10 = scAjaxGetFieldText("av_20_10");
    var var_av_sinrx_oi_ph = scAjaxGetFieldText("av_sinrx_oi_ph");
    var var_av_sinrx_oi_examen_externo = scAjaxGetFieldText("av_sinrx_oi_examen_externo");
    var var_av_sinrx_observaciones = scAjaxGetFieldText("av_sinrx_observaciones");
    var var_motilidad_ocular = scAjaxGetFieldHidden("motilidad_ocular");
    var var_moti_ocular_ct_vl = scAjaxGetFieldText("moti_ocular_ct_vl");
    var var_moti_ocular_ct_vp = scAjaxGetFieldText("moti_ocular_ct_vp");
    var var_moti_ocular_ppc_or = scAjaxGetFieldText("moti_ocular_ppc_or");
    var var_moti_ocular_ppc_fr = scAjaxGetFieldText("moti_ocular_ppc_fr");
    var var_moti_ocular_ppc_luz = scAjaxGetFieldText("moti_ocular_ppc_luz");
    var var_ducciones_od = scAjaxGetFieldText("ducciones_od");
    var var_ducciones_oi = scAjaxGetFieldText("ducciones_oi");
    var var_versiones = scAjaxGetFieldText("versiones");
    var var_queratometria = scAjaxGetFieldHidden("queratometria");
    var var_oftalmoscopia = scAjaxGetFieldHidden("oftalmoscopia");
    var var_queratometria_od = scAjaxGetFieldText("queratometria_od");
    var var_queratometria_oi = scAjaxGetFieldText("queratometria_oi");
    var var_oftalmoscopia_od = scAjaxGetFieldText("oftalmoscopia_od");
    var var_oftalmoscopia_oi = scAjaxGetFieldText("oftalmoscopia_oi");
    var var_refraccion = scAjaxGetFieldHidden("refraccion");
    var var_refraccion_od_esf = scAjaxGetFieldText("refraccion_od_esf");
    var var_refraccion_od_cil = scAjaxGetFieldText("refraccion_od_cil");
    var var_refraccion_od_eje = scAjaxGetFieldText("refraccion_od_eje");
    var var_av_20_11 = scAjaxGetFieldText("av_20_11");
    var var_refraccion_od_av = scAjaxGetFieldText("refraccion_od_av");
    var var_refraccion_od_estatica = scAjaxGetFieldText("refraccion_od_estatica");
    var var_refraccion_oi_esf = scAjaxGetFieldText("refraccion_oi_esf");
    var var_refraccion_oi_cil = scAjaxGetFieldText("refraccion_oi_cil");
    var var_refraccion_oi_eje = scAjaxGetFieldText("refraccion_oi_eje");
    var var_av_20_12 = scAjaxGetFieldText("av_20_12");
    var var_refraccion_oi_av = scAjaxGetFieldText("refraccion_oi_av");
    var var_refraccion_oi_estatica = scAjaxGetFieldText("refraccion_oi_estatica");
    var var_test_color = scAjaxGetFieldRadio("test_color");
    var var_test_color_observaciones = scAjaxGetFieldText("test_color_observaciones");
    var var_esteropsis = scAjaxGetFieldRadio("esteropsis");
    var var_esteropsis_observaciones = scAjaxGetFieldText("esteropsis_observaciones");
    var var_ojo_dominante = scAjaxGetFieldRadio("ojo_dominante");
    var var_rx_final_lo = scAjaxGetFieldHidden("rx_final_lo");
    var var_rx_final_od_esf = scAjaxGetFieldText("rx_final_od_esf");
    var var_rx_final_od_cil = scAjaxGetFieldText("rx_final_od_cil");
    var var_rx_final_od_eje = scAjaxGetFieldText("rx_final_od_eje");
    var var_av_20_13 = scAjaxGetFieldText("av_20_13");
    var var_rx_final_od_av = scAjaxGetFieldText("rx_final_od_av");
    var var_rx_final_od_add = scAjaxGetFieldText("rx_final_od_add");
    var var_av_20_14 = scAjaxGetFieldText("av_20_14");
    var var_rx_final_od_av1 = scAjaxGetFieldText("rx_final_od_av1");
    var var_dp_od_1 = scAjaxGetFieldText("dp_od_1");
    var var_av_20_15 = scAjaxGetFieldText("av_20_15");
    var var_dp_od = scAjaxGetFieldText("dp_od");
    var var_rx_final_oi_esf = scAjaxGetFieldText("rx_final_oi_esf");
    var var_rx_final_oi_cil = scAjaxGetFieldText("rx_final_oi_cil");
    var var_rx_final_oi_eje = scAjaxGetFieldText("rx_final_oi_eje");
    var var_av_20_16 = scAjaxGetFieldText("av_20_16");
    var var_rx_final_oi_av = scAjaxGetFieldText("rx_final_oi_av");
    var var_rx_final_oi_add = scAjaxGetFieldText("rx_final_oi_add");
    var var_av_20_17 = scAjaxGetFieldText("av_20_17");
    var var_rx_final_oi_av1 = scAjaxGetFieldText("rx_final_oi_av1");
    var var_dp_oi_1 = scAjaxGetFieldText("dp_oi_1");
    var var_av_20_18 = scAjaxGetFieldText("av_20_18");
    var var_dp_oi = scAjaxGetFieldText("dp_oi");
    var var_rx_final_lc = scAjaxGetFieldHidden("rx_final_lc");
    var var_rx_lc_od_esf = scAjaxGetFieldText("rx_lc_od_esf");
    var var_rx_lc_od_cil = scAjaxGetFieldText("rx_lc_od_cil");
    var var_rx_lc_od_eje = scAjaxGetFieldText("rx_lc_od_eje");
    var var_rx_lc_od_tipolente = scAjaxGetFieldText("rx_lc_od_tipolente");
    var var_rx_lc_oi_esf = scAjaxGetFieldText("rx_lc_oi_esf");
    var var_rx_lc_oi_cil = scAjaxGetFieldText("rx_lc_oi_cil");
    var var_rx_lc_oi_eje = scAjaxGetFieldText("rx_lc_oi_eje");
    var var_rx_lc_oi_tipolente = scAjaxGetFieldText("rx_lc_oi_tipolente");
    var var_diagnosticos_label = scAjaxGetFieldHidden("diagnosticos_label");
    var var_cod_cie10 = scAjaxGetFieldText("cod_cie10");
    var var_enf_cie10 = scAjaxGetFieldText("enf_cie10");
    var var_tipo_diagnostico = scAjaxGetFieldSelect("tipo_diagnostico");
    var var_comentarios = scAjaxGetFieldText("comentarios");
    var var_bot_terapps = scAjaxGetFieldHidden("bot_terapps");
    var var_observaciones = scAjaxGetFieldText("observaciones");
    var var_recomendaciones = scAjaxGetFieldText("recomendaciones");
    var var_fecha_control = scAjaxGetFieldText("fecha_control");
    var var_id_consulta_oft = scAjaxGetFieldText("id_consulta_oft");
    var var_nm_form_submit = document.F1.nm_form_submit.value;
    var var_nmgp_url_saida = document.F1.nmgp_url_saida.value;
    var var_nmgp_opcao = document.F1.nmgp_opcao.value;
    var var_nmgp_ancora = document.F1.nmgp_ancora.value;
    var var_nmgp_num_form = document.F1.nmgp_num_form.value;
    var var_nmgp_parms = document.F1.nmgp_parms.value;
    var var_script_case_init = document.F1.script_case_init.value;
    var var_csrf_token = scAjaxGetFieldText("csrf_token");
    scAjaxProcOn();
    x_ajax_gs_form_consulta_optometria_mob_submit_form(var_rx_en_uso, var_rx_uso_od_esf, var_rx_uso_od_cil, var_rx_uso_od_eje, var_av_20_1, var_rx_uso_od_av, var_rx_uso_od_add, var_av_20_2, var_rx_uso_od_av1, var_rx_uso_od_tipo_lente, var_rx_uso_oi_esf, var_rx_uso_oi_cil, var_rx_uso_oi_eje, var_av_20_3, var_rx_uso_oi_av, var_rx_uso_oi_add, var_av_20_4, var_rx_uso_oi_av1, var_rx_uso_oi_tipo_lente, var_rx_uso_observaciones, var_av_sin_rx, var_av_20_5, var_av_sinrx_od_vl, var_av_20_6, var_av_sinrx_od_vp, var_av_20_7, var_av_sinrx_od_ph, var_av_sinrx_od_examen_externo, var_av_20_8, var_av_sinrx_oi_vl, var_av_20_9, var_av_sinrx_oi_vp, var_av_20_10, var_av_sinrx_oi_ph, var_av_sinrx_oi_examen_externo, var_av_sinrx_observaciones, var_motilidad_ocular, var_moti_ocular_ct_vl, var_moti_ocular_ct_vp, var_moti_ocular_ppc_or, var_moti_ocular_ppc_fr, var_moti_ocular_ppc_luz, var_ducciones_od, var_ducciones_oi, var_versiones, var_queratometria, var_oftalmoscopia, var_queratometria_od, var_queratometria_oi, var_oftalmoscopia_od, var_oftalmoscopia_oi, var_refraccion, var_refraccion_od_esf, var_refraccion_od_cil, var_refraccion_od_eje, var_av_20_11, var_refraccion_od_av, var_refraccion_od_estatica, var_refraccion_oi_esf, var_refraccion_oi_cil, var_refraccion_oi_eje, var_av_20_12, var_refraccion_oi_av, var_refraccion_oi_estatica, var_test_color, var_test_color_observaciones, var_esteropsis, var_esteropsis_observaciones, var_ojo_dominante, var_rx_final_lo, var_rx_final_od_esf, var_rx_final_od_cil, var_rx_final_od_eje, var_av_20_13, var_rx_final_od_av, var_rx_final_od_add, var_av_20_14, var_rx_final_od_av1, var_dp_od_1, var_av_20_15, var_dp_od, var_rx_final_oi_esf, var_rx_final_oi_cil, var_rx_final_oi_eje, var_av_20_16, var_rx_final_oi_av, var_rx_final_oi_add, var_av_20_17, var_rx_final_oi_av1, var_dp_oi_1, var_av_20_18, var_dp_oi, var_rx_final_lc, var_rx_lc_od_esf, var_rx_lc_od_cil, var_rx_lc_od_eje, var_rx_lc_od_tipolente, var_rx_lc_oi_esf, var_rx_lc_oi_cil, var_rx_lc_oi_eje, var_rx_lc_oi_tipolente, var_diagnosticos_label, var_cod_cie10, var_enf_cie10, var_tipo_diagnostico, var_comentarios, var_bot_terapps, var_observaciones, var_recomendaciones, var_fecha_control, var_id_consulta_oft, var_nm_form_submit, var_nmgp_url_saida, var_nmgp_opcao, var_nmgp_ancora, var_nmgp_num_form, var_nmgp_parms, var_script_case_init, var_csrf_token, do_ajax_gs_form_consulta_optometria_mob_submit_form_cb);
  } // do_ajax_gs_form_consulta_optometria_mob_submit_form

  function do_ajax_gs_form_consulta_optometria_mob_submit_form_cb(sResp)
  {
    scAjaxProcOff();
    oResp = scAjaxResponse(sResp);
    scAjaxCalendarReload();
    scAjaxUpdateErrors("valid");
    sAppErrors = scAjaxListErrors(true);
    if ("" == sAppErrors || "menu_link" == document.F1.nmgp_opcao.value)
    {
      $('.sc-js-ui-statusimg').css('display', 'none');
      scAjaxHideErrorDisplay("table");
    }
    else
    {
      scAjaxError_markList();
      scAjaxShowErrorDisplay("table", sAppErrors);
    }
    if (scAjaxIsOk())
    {
      scResetFormChanges();
      scAjaxShowMessage("success");
      scAjaxHideErrorDisplay("table");
      scAjaxHideErrorDisplay("rx_en_uso");
      scAjaxHideErrorDisplay("rx_uso_od_esf");
      scAjaxHideErrorDisplay("rx_uso_od_cil");
      scAjaxHideErrorDisplay("rx_uso_od_eje");
      scAjaxHideErrorDisplay("av_20_1");
      scAjaxHideErrorDisplay("rx_uso_od_av");
      scAjaxHideErrorDisplay("rx_uso_od_add");
      scAjaxHideErrorDisplay("av_20_2");
      scAjaxHideErrorDisplay("rx_uso_od_av1");
      scAjaxHideErrorDisplay("rx_uso_od_tipo_lente");
      scAjaxHideErrorDisplay("rx_uso_oi_esf");
      scAjaxHideErrorDisplay("rx_uso_oi_cil");
      scAjaxHideErrorDisplay("rx_uso_oi_eje");
      scAjaxHideErrorDisplay("av_20_3");
      scAjaxHideErrorDisplay("rx_uso_oi_av");
      scAjaxHideErrorDisplay("rx_uso_oi_add");
      scAjaxHideErrorDisplay("av_20_4");
      scAjaxHideErrorDisplay("rx_uso_oi_av1");
      scAjaxHideErrorDisplay("rx_uso_oi_tipo_lente");
      scAjaxHideErrorDisplay("rx_uso_observaciones");
      scAjaxHideErrorDisplay("av_sin_rx");
      scAjaxHideErrorDisplay("av_20_5");
      scAjaxHideErrorDisplay("av_sinrx_od_vl");
      scAjaxHideErrorDisplay("av_20_6");
      scAjaxHideErrorDisplay("av_sinrx_od_vp");
      scAjaxHideErrorDisplay("av_20_7");
      scAjaxHideErrorDisplay("av_sinrx_od_ph");
      scAjaxHideErrorDisplay("av_sinrx_od_examen_externo");
      scAjaxHideErrorDisplay("av_20_8");
      scAjaxHideErrorDisplay("av_sinrx_oi_vl");
      scAjaxHideErrorDisplay("av_20_9");
      scAjaxHideErrorDisplay("av_sinrx_oi_vp");
      scAjaxHideErrorDisplay("av_20_10");
      scAjaxHideErrorDisplay("av_sinrx_oi_ph");
      scAjaxHideErrorDisplay("av_sinrx_oi_examen_externo");
      scAjaxHideErrorDisplay("av_sinrx_observaciones");
      scAjaxHideErrorDisplay("motilidad_ocular");
      scAjaxHideErrorDisplay("moti_ocular_ct_vl");
      scAjaxHideErrorDisplay("moti_ocular_ct_vp");
      scAjaxHideErrorDisplay("moti_ocular_ppc_or");
      scAjaxHideErrorDisplay("moti_ocular_ppc_fr");
      scAjaxHideErrorDisplay("moti_ocular_ppc_luz");
      scAjaxHideErrorDisplay("ducciones_od");
      scAjaxHideErrorDisplay("ducciones_oi");
      scAjaxHideErrorDisplay("versiones");
      scAjaxHideErrorDisplay("queratometria");
      scAjaxHideErrorDisplay("oftalmoscopia");
      scAjaxHideErrorDisplay("queratometria_od");
      scAjaxHideErrorDisplay("queratometria_oi");
      scAjaxHideErrorDisplay("oftalmoscopia_od");
      scAjaxHideErrorDisplay("oftalmoscopia_oi");
      scAjaxHideErrorDisplay("refraccion");
      scAjaxHideErrorDisplay("refraccion_od_esf");
      scAjaxHideErrorDisplay("refraccion_od_cil");
      scAjaxHideErrorDisplay("refraccion_od_eje");
      scAjaxHideErrorDisplay("av_20_11");
      scAjaxHideErrorDisplay("refraccion_od_av");
      scAjaxHideErrorDisplay("refraccion_od_estatica");
      scAjaxHideErrorDisplay("refraccion_oi_esf");
      scAjaxHideErrorDisplay("refraccion_oi_cil");
      scAjaxHideErrorDisplay("refraccion_oi_eje");
      scAjaxHideErrorDisplay("av_20_12");
      scAjaxHideErrorDisplay("refraccion_oi_av");
      scAjaxHideErrorDisplay("refraccion_oi_estatica");
      scAjaxHideErrorDisplay("test_color");
      scAjaxHideErrorDisplay("test_color_observaciones");
      scAjaxHideErrorDisplay("esteropsis");
      scAjaxHideErrorDisplay("esteropsis_observaciones");
      scAjaxHideErrorDisplay("ojo_dominante");
      scAjaxHideErrorDisplay("rx_final_lo");
      scAjaxHideErrorDisplay("rx_final_od_esf");
      scAjaxHideErrorDisplay("rx_final_od_cil");
      scAjaxHideErrorDisplay("rx_final_od_eje");
      scAjaxHideErrorDisplay("av_20_13");
      scAjaxHideErrorDisplay("rx_final_od_av");
      scAjaxHideErrorDisplay("rx_final_od_add");
      scAjaxHideErrorDisplay("av_20_14");
      scAjaxHideErrorDisplay("rx_final_od_av1");
      scAjaxHideErrorDisplay("dp_od_1");
      scAjaxHideErrorDisplay("av_20_15");
      scAjaxHideErrorDisplay("dp_od");
      scAjaxHideErrorDisplay("rx_final_oi_esf");
      scAjaxHideErrorDisplay("rx_final_oi_cil");
      scAjaxHideErrorDisplay("rx_final_oi_eje");
      scAjaxHideErrorDisplay("av_20_16");
      scAjaxHideErrorDisplay("rx_final_oi_av");
      scAjaxHideErrorDisplay("rx_final_oi_add");
      scAjaxHideErrorDisplay("av_20_17");
      scAjaxHideErrorDisplay("rx_final_oi_av1");
      scAjaxHideErrorDisplay("dp_oi_1");
      scAjaxHideErrorDisplay("av_20_18");
      scAjaxHideErrorDisplay("dp_oi");
      scAjaxHideErrorDisplay("rx_final_lc");
      scAjaxHideErrorDisplay("rx_lc_od_esf");
      scAjaxHideErrorDisplay("rx_lc_od_cil");
      scAjaxHideErrorDisplay("rx_lc_od_eje");
      scAjaxHideErrorDisplay("rx_lc_od_tipolente");
      scAjaxHideErrorDisplay("rx_lc_oi_esf");
      scAjaxHideErrorDisplay("rx_lc_oi_cil");
      scAjaxHideErrorDisplay("rx_lc_oi_eje");
      scAjaxHideErrorDisplay("rx_lc_oi_tipolente");
      scAjaxHideErrorDisplay("diagnosticos_label");
      scAjaxHideErrorDisplay("cod_cie10");
      scAjaxHideErrorDisplay("enf_cie10");
      scAjaxHideErrorDisplay("tipo_diagnostico");
      scAjaxHideErrorDisplay("comentarios");
      scAjaxHideErrorDisplay("bot_terapps");
      scAjaxHideErrorDisplay("detalle_diagnostico");
      scAjaxHideErrorDisplay("observaciones");
      scAjaxHideErrorDisplay("recomendaciones");
      scAjaxHideErrorDisplay("fecha_control");
      scLigEditLookupCall();
<?php
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['dashboard_info']['under_dashboard']) {
?>
      var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['dashboard_info']['parent_widget']; ?>']");
      if (dbParentFrame && dbParentFrame[0] && dbParentFrame[0].contentWindow.nm_gp_move) {
        dbParentFrame[0].contentWindow.nm_gp_move("igual");
      }
<?php
}
?>
    }
    Nm_Proc_Atualiz = false;
    if (!scAjaxHasError())
    {
      scAjaxSetFields(false);
      scAjaxSetVariables();
      scAjaxSetMaster();
      if (scInlineFormSend())
      {
        self.parent.tb_remove();
        return;
      }
    }
    scAjaxShowDebug();
    scAjaxSetDisplay();
    scAjaxSetLabel();
    scAjaxSetReadonly();
    scAjaxAlert(do_ajax_gs_form_consulta_optometria_mob_submit_form_cb_after_alert);
  } // do_ajax_gs_form_consulta_optometria_mob_submit_form_cb
  function do_ajax_gs_form_consulta_optometria_mob_submit_form_cb_after_alert() {
    scAjaxMessage();
    scAjaxJavascript();
    scAjaxSetFocus();
    scAjaxRedir();
    if (hasJsFormOnload)
    {
      sc_form_onload();
    }
  } // do_ajax_gs_form_consulta_optometria_mob_submit_form_cb_after_alert

  var scStatusDetail = {};
  scStatusDetail["gs_form_diagnostico_mob"] = "off";

  function do_ajax_gs_form_consulta_optometria_mob_navigate_form()
  {
    perform_ajax_gs_form_consulta_optometria_mob_navigate_form();
  }

  function perform_ajax_gs_form_consulta_optometria_mob_navigate_form()
  {
    if (scRefreshTable())
    {
      return;
    }
    scAjaxHideMessage();
    scAjaxHideErrorDisplay("table");
    scAjaxHideErrorDisplay("rx_en_uso");
    scAjaxHideErrorDisplay("rx_uso_od_esf");
    scAjaxHideErrorDisplay("rx_uso_od_cil");
    scAjaxHideErrorDisplay("rx_uso_od_eje");
    scAjaxHideErrorDisplay("av_20_1");
    scAjaxHideErrorDisplay("rx_uso_od_av");
    scAjaxHideErrorDisplay("rx_uso_od_add");
    scAjaxHideErrorDisplay("av_20_2");
    scAjaxHideErrorDisplay("rx_uso_od_av1");
    scAjaxHideErrorDisplay("rx_uso_od_tipo_lente");
    scAjaxHideErrorDisplay("rx_uso_oi_esf");
    scAjaxHideErrorDisplay("rx_uso_oi_cil");
    scAjaxHideErrorDisplay("rx_uso_oi_eje");
    scAjaxHideErrorDisplay("av_20_3");
    scAjaxHideErrorDisplay("rx_uso_oi_av");
    scAjaxHideErrorDisplay("rx_uso_oi_add");
    scAjaxHideErrorDisplay("av_20_4");
    scAjaxHideErrorDisplay("rx_uso_oi_av1");
    scAjaxHideErrorDisplay("rx_uso_oi_tipo_lente");
    scAjaxHideErrorDisplay("rx_uso_observaciones");
    scAjaxHideErrorDisplay("av_sin_rx");
    scAjaxHideErrorDisplay("av_20_5");
    scAjaxHideErrorDisplay("av_sinrx_od_vl");
    scAjaxHideErrorDisplay("av_20_6");
    scAjaxHideErrorDisplay("av_sinrx_od_vp");
    scAjaxHideErrorDisplay("av_20_7");
    scAjaxHideErrorDisplay("av_sinrx_od_ph");
    scAjaxHideErrorDisplay("av_sinrx_od_examen_externo");
    scAjaxHideErrorDisplay("av_20_8");
    scAjaxHideErrorDisplay("av_sinrx_oi_vl");
    scAjaxHideErrorDisplay("av_20_9");
    scAjaxHideErrorDisplay("av_sinrx_oi_vp");
    scAjaxHideErrorDisplay("av_20_10");
    scAjaxHideErrorDisplay("av_sinrx_oi_ph");
    scAjaxHideErrorDisplay("av_sinrx_oi_examen_externo");
    scAjaxHideErrorDisplay("av_sinrx_observaciones");
    scAjaxHideErrorDisplay("motilidad_ocular");
    scAjaxHideErrorDisplay("moti_ocular_ct_vl");
    scAjaxHideErrorDisplay("moti_ocular_ct_vp");
    scAjaxHideErrorDisplay("moti_ocular_ppc_or");
    scAjaxHideErrorDisplay("moti_ocular_ppc_fr");
    scAjaxHideErrorDisplay("moti_ocular_ppc_luz");
    scAjaxHideErrorDisplay("ducciones_od");
    scAjaxHideErrorDisplay("ducciones_oi");
    scAjaxHideErrorDisplay("versiones");
    scAjaxHideErrorDisplay("queratometria");
    scAjaxHideErrorDisplay("oftalmoscopia");
    scAjaxHideErrorDisplay("queratometria_od");
    scAjaxHideErrorDisplay("queratometria_oi");
    scAjaxHideErrorDisplay("oftalmoscopia_od");
    scAjaxHideErrorDisplay("oftalmoscopia_oi");
    scAjaxHideErrorDisplay("refraccion");
    scAjaxHideErrorDisplay("refraccion_od_esf");
    scAjaxHideErrorDisplay("refraccion_od_cil");
    scAjaxHideErrorDisplay("refraccion_od_eje");
    scAjaxHideErrorDisplay("av_20_11");
    scAjaxHideErrorDisplay("refraccion_od_av");
    scAjaxHideErrorDisplay("refraccion_od_estatica");
    scAjaxHideErrorDisplay("refraccion_oi_esf");
    scAjaxHideErrorDisplay("refraccion_oi_cil");
    scAjaxHideErrorDisplay("refraccion_oi_eje");
    scAjaxHideErrorDisplay("av_20_12");
    scAjaxHideErrorDisplay("refraccion_oi_av");
    scAjaxHideErrorDisplay("refraccion_oi_estatica");
    scAjaxHideErrorDisplay("test_color");
    scAjaxHideErrorDisplay("test_color_observaciones");
    scAjaxHideErrorDisplay("esteropsis");
    scAjaxHideErrorDisplay("esteropsis_observaciones");
    scAjaxHideErrorDisplay("ojo_dominante");
    scAjaxHideErrorDisplay("rx_final_lo");
    scAjaxHideErrorDisplay("rx_final_od_esf");
    scAjaxHideErrorDisplay("rx_final_od_cil");
    scAjaxHideErrorDisplay("rx_final_od_eje");
    scAjaxHideErrorDisplay("av_20_13");
    scAjaxHideErrorDisplay("rx_final_od_av");
    scAjaxHideErrorDisplay("rx_final_od_add");
    scAjaxHideErrorDisplay("av_20_14");
    scAjaxHideErrorDisplay("rx_final_od_av1");
    scAjaxHideErrorDisplay("dp_od_1");
    scAjaxHideErrorDisplay("av_20_15");
    scAjaxHideErrorDisplay("dp_od");
    scAjaxHideErrorDisplay("rx_final_oi_esf");
    scAjaxHideErrorDisplay("rx_final_oi_cil");
    scAjaxHideErrorDisplay("rx_final_oi_eje");
    scAjaxHideErrorDisplay("av_20_16");
    scAjaxHideErrorDisplay("rx_final_oi_av");
    scAjaxHideErrorDisplay("rx_final_oi_add");
    scAjaxHideErrorDisplay("av_20_17");
    scAjaxHideErrorDisplay("rx_final_oi_av1");
    scAjaxHideErrorDisplay("dp_oi_1");
    scAjaxHideErrorDisplay("av_20_18");
    scAjaxHideErrorDisplay("dp_oi");
    scAjaxHideErrorDisplay("rx_final_lc");
    scAjaxHideErrorDisplay("rx_lc_od_esf");
    scAjaxHideErrorDisplay("rx_lc_od_cil");
    scAjaxHideErrorDisplay("rx_lc_od_eje");
    scAjaxHideErrorDisplay("rx_lc_od_tipolente");
    scAjaxHideErrorDisplay("rx_lc_oi_esf");
    scAjaxHideErrorDisplay("rx_lc_oi_cil");
    scAjaxHideErrorDisplay("rx_lc_oi_eje");
    scAjaxHideErrorDisplay("rx_lc_oi_tipolente");
    scAjaxHideErrorDisplay("diagnosticos_label");
    scAjaxHideErrorDisplay("cod_cie10");
    scAjaxHideErrorDisplay("enf_cie10");
    scAjaxHideErrorDisplay("tipo_diagnostico");
    scAjaxHideErrorDisplay("comentarios");
    scAjaxHideErrorDisplay("bot_terapps");
    scAjaxHideErrorDisplay("detalle_diagnostico");
    scAjaxHideErrorDisplay("observaciones");
    scAjaxHideErrorDisplay("recomendaciones");
    scAjaxHideErrorDisplay("fecha_control");
    var var_id_consulta_oft = document.F2.id_consulta_oft.value;
    var var_nm_form_submit = document.F2.nm_form_submit.value;
    var var_nmgp_opcao = document.F2.nmgp_opcao.value;
    var var_nmgp_ordem = document.F2.nmgp_ordem.value;
    var var_nmgp_fast_search = document.F2.nmgp_fast_search.value;
    var var_nmgp_cond_fast_search = document.F2.nmgp_cond_fast_search.value;
    var var_nmgp_arg_fast_search = document.F2.nmgp_arg_fast_search.value;
    var var_nmgp_arg_dyn_search = document.F2.nmgp_arg_dyn_search.value;
    var var_script_case_init = document.F2.script_case_init.value;
    scAjaxProcOn();
    scStatusDetail["gs_form_diagnostico_mob"] = "on";
    x_ajax_gs_form_consulta_optometria_mob_navigate_form(var_id_consulta_oft, var_nm_form_submit, var_nmgp_opcao, var_nmgp_ordem, var_nmgp_fast_search,  var_nmgp_cond_fast_search,  var_nmgp_arg_fast_search, var_nmgp_arg_dyn_search, var_script_case_init, do_ajax_gs_form_consulta_optometria_mob_navigate_form_cb);
  } // do_ajax_gs_form_consulta_optometria_mob_navigate_form

  var scMasterDetailParentIframe = "<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['dashboard_info']['parent_widget'] ?>";
  var scMasterDetailIframe = {};
<?php
foreach ($this->Ini->sc_lig_iframe as $tmp_i => $tmp_v)
{
?>
  scMasterDetailIframe["<?php echo $tmp_i; ?>"] = "<?php echo $tmp_v; ?>";
<?php
}
?>
  function do_ajax_gs_form_consulta_optometria_mob_navigate_form_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    if (oResp['empty_filter'] && oResp['empty_filter'] == "ok")
    {
        document.F5.nmgp_opcao.value = "inicio";
        document.F5.nmgp_parms.value = "";
        document.F5.submit();
    }
    if ("ERROR" == oResp.result)
    {
        scAjaxShowErrorDisplay("table", oResp.errList[0].msgText);
        scAjaxProcOff();
        return;
    }
    else if (oResp["navSummary"].reg_tot == 0)
    {
       scAjax_displayEmptyForm();
    }
    scAjaxClearErrors()
    scResetFormChanges()
    sc_mupload_ok = true;
    scAjaxSetFields(false);
    scAjaxSetVariables();
    document.F2.id_consulta_oft.value = scAjaxGetKeyValue("id_consulta_oft");
    scAjaxSetSummary();
    scAjaxShowDebug();
    scAjaxSetLabel(true);
    scAjaxSetReadonly(true);
    scAjaxSetMaster();
    scAjaxSetNavStatus("t");
    scAjaxSetNavStatus("b");
    scAjaxSetDisplay(true);
    if (scMasterDetailIframe && scMasterDetailIframe["nmsc_iframe_liga_gs_form_diagnostico_mob"] && "nmsc_iframe_liga_gs_form_diagnostico_mob" != scMasterDetailIframe["nmsc_iframe_liga_gs_form_diagnostico_mob"]) {
        scMoveMasterDetail(scMasterDetailIframe["nmsc_iframe_liga_gs_form_diagnostico_mob"]);
    }
    else {
        document.getElementById('nmsc_iframe_liga_gs_form_diagnostico_mob').contentWindow.nm_move('apl_detalhe', true);
        document.getElementById('nmsc_iframe_liga_gs_form_diagnostico_mob').style.height = "1";
        document.getElementById('nmsc_iframe_liga_gs_form_diagnostico_mob').style.display = "none";
    }
    scAjaxSetBtnVars();
    $('.sc-js-ui-statusimg').css('display', 'none');
    scAjaxAlert(do_ajax_gs_form_consulta_optometria_mob_navigate_form_cb_after_alert);
  } // do_ajax_gs_form_consulta_optometria_mob_navigate_form_cb
  function do_ajax_gs_form_consulta_optometria_mob_navigate_form_cb_after_alert() {
    scAjaxMessage();
    scAjaxJavascript();
    scAjaxSetFocus();
<?php
if ($this->Embutida_form)
{
?>
    do_ajax_gs_form_consulta_optometria_mob_restore_buttons();
<?php
}
?>
    if (hasJsFormOnload)
    {
      sc_form_onload();
    }
    SC_btn_grp_text();
  } // do_ajax_gs_form_consulta_optometria_mob_navigate_form_cb_after_alert
  function sc_hide_gs_form_consulta_optometria_mob_form()
  {
    for (var block_id in ajax_block_id) {
      $("#div_" + ajax_block_id[block_id]).hide();
    }
  } // sc_hide_gs_form_consulta_optometria_mob_form


  function scAjaxDetailStatus(sDetailApp)
  {
    if (scStatusDetail[sDetailApp])
    {
      scStatusDetail[sDetailApp] = "off";
      if (document.getElementById("nmsc_iframe_liga_" + sDetailApp)) {
        document.getElementById("nmsc_iframe_liga_" + sDetailApp).style.display = "";
      }
    }
    else
    {
      mobileSuffix = sDetailApp.slice(-4);
      if ("_mob" != mobileSuffix && scStatusDetail[sDetailApp + "_mob"])
      {
        scStatusDetail[sDetailApp + "_mob"] = "off";
        if (document.getElementById("nmsc_iframe_liga_" + sDetailApp + "_mob")) {
          document.getElementById("nmsc_iframe_liga_" + sDetailApp + "_mob").style.display = "";
        }
      }
    }
    if (scAjaxDetailProc())
    {
      scAjaxProcOff();
    }
  } // scAjaxDetailStatus

  function scAjaxDetailHeight(sDetailApp, iDetailHeight)
  {
    $("#nmsc_iframe_liga_" + sDetailApp).css("height", iDetailHeight + "px");
    $("#nmsc_iframe_liga_" + sDetailApp + "_mob").css("height", iDetailHeight + "px");
  } // scAjaxDetailHeight

  function scAjaxDetailProc()
  {
    if ("off" == scStatusDetail["gs_form_diagnostico_mob"])
    {
      return true;
    }
    return false;
  } // scAjaxDetailProc


  var ajax_error_geral = "";

  var ajax_error_type = new Array("valid", "onblur", "onchange", "onclick", "onfocus");

  var ajax_field_list = new Array();
  var ajax_field_Dt_Hr = new Array();
  ajax_field_list[0] = "rx_en_uso";
  ajax_field_list[1] = "rx_uso_od_esf";
  ajax_field_list[2] = "rx_uso_od_cil";
  ajax_field_list[3] = "rx_uso_od_eje";
  ajax_field_list[4] = "av_20_1";
  ajax_field_list[5] = "rx_uso_od_av";
  ajax_field_list[6] = "rx_uso_od_add";
  ajax_field_list[7] = "av_20_2";
  ajax_field_list[8] = "rx_uso_od_av1";
  ajax_field_list[9] = "rx_uso_od_tipo_lente";
  ajax_field_list[10] = "rx_uso_oi_esf";
  ajax_field_list[11] = "rx_uso_oi_cil";
  ajax_field_list[12] = "rx_uso_oi_eje";
  ajax_field_list[13] = "av_20_3";
  ajax_field_list[14] = "rx_uso_oi_av";
  ajax_field_list[15] = "rx_uso_oi_add";
  ajax_field_list[16] = "av_20_4";
  ajax_field_list[17] = "rx_uso_oi_av1";
  ajax_field_list[18] = "rx_uso_oi_tipo_lente";
  ajax_field_list[19] = "rx_uso_observaciones";
  ajax_field_list[20] = "av_sin_rx";
  ajax_field_list[21] = "av_20_5";
  ajax_field_list[22] = "av_sinrx_od_vl";
  ajax_field_list[23] = "av_20_6";
  ajax_field_list[24] = "av_sinrx_od_vp";
  ajax_field_list[25] = "av_20_7";
  ajax_field_list[26] = "av_sinrx_od_ph";
  ajax_field_list[27] = "av_sinrx_od_examen_externo";
  ajax_field_list[28] = "av_20_8";
  ajax_field_list[29] = "av_sinrx_oi_vl";
  ajax_field_list[30] = "av_20_9";
  ajax_field_list[31] = "av_sinrx_oi_vp";
  ajax_field_list[32] = "av_20_10";
  ajax_field_list[33] = "av_sinrx_oi_ph";
  ajax_field_list[34] = "av_sinrx_oi_examen_externo";
  ajax_field_list[35] = "av_sinrx_observaciones";
  ajax_field_list[36] = "motilidad_ocular";
  ajax_field_list[37] = "moti_ocular_ct_vl";
  ajax_field_list[38] = "moti_ocular_ct_vp";
  ajax_field_list[39] = "moti_ocular_ppc_or";
  ajax_field_list[40] = "moti_ocular_ppc_fr";
  ajax_field_list[41] = "moti_ocular_ppc_luz";
  ajax_field_list[42] = "ducciones_od";
  ajax_field_list[43] = "ducciones_oi";
  ajax_field_list[44] = "versiones";
  ajax_field_list[45] = "queratometria";
  ajax_field_list[46] = "oftalmoscopia";
  ajax_field_list[47] = "queratometria_od";
  ajax_field_list[48] = "queratometria_oi";
  ajax_field_list[49] = "oftalmoscopia_od";
  ajax_field_list[50] = "oftalmoscopia_oi";
  ajax_field_list[51] = "refraccion";
  ajax_field_list[52] = "refraccion_od_esf";
  ajax_field_list[53] = "refraccion_od_cil";
  ajax_field_list[54] = "refraccion_od_eje";
  ajax_field_list[55] = "av_20_11";
  ajax_field_list[56] = "refraccion_od_av";
  ajax_field_list[57] = "refraccion_od_estatica";
  ajax_field_list[58] = "refraccion_oi_esf";
  ajax_field_list[59] = "refraccion_oi_cil";
  ajax_field_list[60] = "refraccion_oi_eje";
  ajax_field_list[61] = "av_20_12";
  ajax_field_list[62] = "refraccion_oi_av";
  ajax_field_list[63] = "refraccion_oi_estatica";
  ajax_field_list[64] = "test_color";
  ajax_field_list[65] = "test_color_observaciones";
  ajax_field_list[66] = "esteropsis";
  ajax_field_list[67] = "esteropsis_observaciones";
  ajax_field_list[68] = "ojo_dominante";
  ajax_field_list[69] = "rx_final_lo";
  ajax_field_list[70] = "rx_final_od_esf";
  ajax_field_list[71] = "rx_final_od_cil";
  ajax_field_list[72] = "rx_final_od_eje";
  ajax_field_list[73] = "av_20_13";
  ajax_field_list[74] = "rx_final_od_av";
  ajax_field_list[75] = "rx_final_od_add";
  ajax_field_list[76] = "av_20_14";
  ajax_field_list[77] = "rx_final_od_av1";
  ajax_field_list[78] = "dp_od_1";
  ajax_field_list[79] = "av_20_15";
  ajax_field_list[80] = "dp_od";
  ajax_field_list[81] = "rx_final_oi_esf";
  ajax_field_list[82] = "rx_final_oi_cil";
  ajax_field_list[83] = "rx_final_oi_eje";
  ajax_field_list[84] = "av_20_16";
  ajax_field_list[85] = "rx_final_oi_av";
  ajax_field_list[86] = "rx_final_oi_add";
  ajax_field_list[87] = "av_20_17";
  ajax_field_list[88] = "rx_final_oi_av1";
  ajax_field_list[89] = "dp_oi_1";
  ajax_field_list[90] = "av_20_18";
  ajax_field_list[91] = "dp_oi";
  ajax_field_list[92] = "rx_final_lc";
  ajax_field_list[93] = "rx_lc_od_esf";
  ajax_field_list[94] = "rx_lc_od_cil";
  ajax_field_list[95] = "rx_lc_od_eje";
  ajax_field_list[96] = "rx_lc_od_tipolente";
  ajax_field_list[97] = "rx_lc_oi_esf";
  ajax_field_list[98] = "rx_lc_oi_cil";
  ajax_field_list[99] = "rx_lc_oi_eje";
  ajax_field_list[100] = "rx_lc_oi_tipolente";
  ajax_field_list[101] = "diagnosticos_label";
  ajax_field_list[102] = "cod_cie10";
  ajax_field_list[103] = "enf_cie10";
  ajax_field_list[104] = "tipo_diagnostico";
  ajax_field_list[105] = "comentarios";
  ajax_field_list[106] = "bot_terapps";
  ajax_field_list[107] = "detalle_diagnostico";
  ajax_field_list[108] = "observaciones";
  ajax_field_list[109] = "recomendaciones";
  ajax_field_list[110] = "fecha_control";

  var ajax_block_list = new Array();
  ajax_block_list[0] = "0";
  ajax_block_list[1] = "1";
  ajax_block_list[2] = "2";
  ajax_block_list[3] = "3";
  ajax_block_list[4] = "4";
  ajax_block_list[5] = "5";
  ajax_block_list[6] = "6";
  ajax_block_list[7] = "7";
  ajax_block_list[8] = "8";
  ajax_block_list[9] = "9";
  ajax_block_list[10] = "10";
  ajax_block_list[11] = "11";
  ajax_block_list[12] = "12";
  ajax_block_list[13] = "13";
  ajax_block_list[14] = "14";
  ajax_block_list[15] = "15";
  ajax_block_list[16] = "16";
  ajax_block_list[17] = "17";
  ajax_block_list[18] = "18";
  ajax_block_list[19] = "19";
  ajax_block_list[20] = "20";
  ajax_block_list[21] = "21";
  ajax_block_list[22] = "22";
  ajax_block_list[23] = "23";
  ajax_block_list[24] = "24";
  ajax_block_list[25] = "25";
  ajax_block_list[26] = "26";
  ajax_block_list[27] = "27";
  ajax_block_list[28] = "28";
  ajax_block_list[29] = "29";
  ajax_block_list[30] = "30";
  ajax_block_list[31] = "31";
  ajax_block_list[32] = "32";
  ajax_block_list[33] = "33";
  ajax_block_list[34] = "34";
  ajax_block_list[35] = "35";
  ajax_block_list[36] = "36";
  ajax_block_list[37] = "37";
  ajax_block_list[38] = "38";
  ajax_block_list[39] = "39";
  ajax_block_list[40] = "40";
  ajax_block_list[41] = "41";
  ajax_block_list[42] = "42";
  ajax_block_list[43] = "43";
  ajax_block_list[44] = "44";
  ajax_block_list[45] = "45";
  ajax_block_list[46] = "46";
  ajax_block_list[47] = "47";
  ajax_block_list[48] = "48";

  var ajax_error_list = {
    "rx_en_uso": {"label": "", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "rx_uso_od_esf": {"label": "ESF", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "rx_uso_od_cil": {"label": "CIL", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "rx_uso_od_eje": {"label": "EJE", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "av_20_1": {"label": "AV", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "rx_uso_od_av": {"label": "", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "rx_uso_od_add": {"label": "ADD", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "av_20_2": {"label": "AV", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "rx_uso_od_av1": {"label": "", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "rx_uso_od_tipo_lente": {"label": "TIPO DE LENTE", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "rx_uso_oi_esf": {"label": "ESF", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "rx_uso_oi_cil": {"label": "CIL", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "rx_uso_oi_eje": {"label": "EJE", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "av_20_3": {"label": "AV", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "rx_uso_oi_av": {"label": "", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "rx_uso_oi_add": {"label": "ADD", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "av_20_4": {"label": "AV", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "rx_uso_oi_av1": {"label": "", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "rx_uso_oi_tipo_lente": {"label": "TIPO DE LENTE", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "rx_uso_observaciones": {"label": "Rx Uso Observaciones", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "av_sin_rx": {"label": "", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "av_20_5": {"label": "AV VL", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "av_sinrx_od_vl": {"label": "", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "av_20_6": {"label": "AV VP", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "av_sinrx_od_vp": {"label": "", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "av_20_7": {"label": "AV PH", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "av_sinrx_od_ph": {"label": "", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "av_sinrx_od_examen_externo": {"label": "EXAMEN EXTERNO OD", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "av_20_8": {"label": "AV VL", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "av_sinrx_oi_vl": {"label": "", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "av_20_9": {"label": "AV VP", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "av_sinrx_oi_vp": {"label": "", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "av_20_10": {"label": "AV PH", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "av_sinrx_oi_ph": {"label": "", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "av_sinrx_oi_examen_externo": {"label": "EXAMEN EXTERNO OI", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "av_sinrx_observaciones": {"label": "Observaciones AV sin RX", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "motilidad_ocular": {"label": "MOTILIDAD OCULAR", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "moti_ocular_ct_vl": {"label": "VL", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "moti_ocular_ct_vp": {"label": "VP", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "moti_ocular_ppc_or": {"label": "O.R", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "moti_ocular_ppc_fr": {"label": "F.R", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "moti_ocular_ppc_luz": {"label": "LUZ", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "ducciones_od": {"label": "OD", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "ducciones_oi": {"label": "OI", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "versiones": {"label": "VERSIONES", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "queratometria": {"label": "QUERATOMETRIA", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "oftalmoscopia": {"label": "OFTALMOSCOPIA", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "queratometria_od": {"label": "OJO DERECHO", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "queratometria_oi": {"label": "OJO IZQUIERDO", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "oftalmoscopia_od": {"label": "OJO DERECHO", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "oftalmoscopia_oi": {"label": "OJO IZQUIERDO", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "refraccion": {"label": "REFRACCION", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "refraccion_od_esf": {"label": "ESF", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "refraccion_od_cil": {"label": "CIL", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "refraccion_od_eje": {"label": "EJE", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "av_20_11": {"label": "AV", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "refraccion_od_av": {"label": "", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "refraccion_od_estatica": {"label": "ESTATICA", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "refraccion_oi_esf": {"label": "ESF", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "refraccion_oi_cil": {"label": "CIL", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "refraccion_oi_eje": {"label": "EJE", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "av_20_12": {"label": "AV", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "refraccion_oi_av": {"label": "", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "refraccion_oi_estatica": {"label": "ESTATICA", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "test_color": {"label": "TEST COLOR", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "test_color_observaciones": {"label": "Observaciones", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "esteropsis": {"label": "ESTEROPSIS", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "esteropsis_observaciones": {"label": "Observaciones", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "ojo_dominante": {"label": "OJO DOMINANTE", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "rx_final_lo": {"label": "RX FINAL LENTES OFTALMICOS", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "rx_final_od_esf": {"label": "ESF", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "rx_final_od_cil": {"label": "CIL", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "rx_final_od_eje": {"label": "EJE", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "av_20_13": {"label": "AV", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "rx_final_od_av": {"label": "", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "rx_final_od_add": {"label": "ADD", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "av_20_14": {"label": "AV", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "rx_final_od_av1": {"label": "", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "dp_od_1": {"label": "", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "av_20_15": {"label": "", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "dp_od": {"label": "", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "rx_final_oi_esf": {"label": "ESF", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "rx_final_oi_cil": {"label": "CIL", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "rx_final_oi_eje": {"label": "EJE", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "av_20_16": {"label": "AV", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "rx_final_oi_av": {"label": "", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "rx_final_oi_add": {"label": "ADD", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "av_20_17": {"label": "AV", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "rx_final_oi_av1": {"label": "", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "dp_oi_1": {"label": "", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "av_20_18": {"label": "", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "dp_oi": {"label": "", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "rx_final_lc": {"label": "rx_final_lc", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "rx_lc_od_esf": {"label": "ESF", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "rx_lc_od_cil": {"label": "CIL", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "rx_lc_od_eje": {"label": "EJE", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "rx_lc_od_tipolente": {"label": "TIPO DE LENTE", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "rx_lc_oi_esf": {"label": "ESF", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "rx_lc_oi_cil": {"label": "CIL", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "rx_lc_oi_eje": {"label": "EJE", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "rx_lc_oi_tipolente": {"label": "TIPO DE LENTE", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "diagnosticos_label": {"label": "", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "cod_cie10": {"label": "Código", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "enf_cie10": {"label": "Enfermedad", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "tipo_diagnostico": {"label": "Tipo Diagnóstico", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "comentarios": {"label": "Comentarios", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "bot_terapps": {"label": "", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "detalle_diagnostico": {"label": "detalle_diagnostico", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "observaciones": {"label": "Observaciones", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "recomendaciones": {"label": "Recomendaciones", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "fecha_control": {"label": "Fecha Control", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5}
  };
  var ajax_error_timeout = 5;

  var ajax_block_id = {
    "0": "hidden_bloco_0",
    "1": "hidden_bloco_1",
    "2": "hidden_bloco_2",
    "3": "hidden_bloco_3",
    "4": "hidden_bloco_4",
    "5": "hidden_bloco_5",
    "6": "hidden_bloco_6",
    "7": "hidden_bloco_7",
    "8": "hidden_bloco_8",
    "9": "hidden_bloco_9",
    "10": "hidden_bloco_10",
    "11": "hidden_bloco_11",
    "12": "hidden_bloco_12",
    "13": "hidden_bloco_13",
    "14": "hidden_bloco_14",
    "15": "hidden_bloco_15",
    "16": "hidden_bloco_16",
    "17": "hidden_bloco_17",
    "18": "hidden_bloco_18",
    "19": "hidden_bloco_19",
    "20": "hidden_bloco_20",
    "21": "hidden_bloco_21",
    "22": "hidden_bloco_22",
    "23": "hidden_bloco_23",
    "24": "hidden_bloco_24",
    "25": "hidden_bloco_25",
    "26": "hidden_bloco_26",
    "27": "hidden_bloco_27",
    "28": "hidden_bloco_28",
    "29": "hidden_bloco_29",
    "30": "hidden_bloco_30",
    "31": "hidden_bloco_31",
    "32": "hidden_bloco_32",
    "33": "hidden_bloco_33",
    "34": "hidden_bloco_34",
    "35": "hidden_bloco_35",
    "36": "hidden_bloco_36",
    "37": "hidden_bloco_37",
    "38": "hidden_bloco_38",
    "39": "hidden_bloco_39",
    "40": "hidden_bloco_40",
    "41": "hidden_bloco_41",
    "42": "hidden_bloco_42",
    "43": "hidden_bloco_43",
    "44": "hidden_bloco_44",
    "45": "hidden_bloco_45",
    "46": "hidden_bloco_46",
    "47": "hidden_bloco_47",
    "48": "hidden_bloco_48"
  };

  var ajax_block_tab = {
    "hidden_bloco_0": "",
    "hidden_bloco_1": "",
    "hidden_bloco_2": "",
    "hidden_bloco_3": "",
    "hidden_bloco_4": "",
    "hidden_bloco_5": "",
    "hidden_bloco_6": "",
    "hidden_bloco_7": "",
    "hidden_bloco_8": "",
    "hidden_bloco_9": "",
    "hidden_bloco_10": "",
    "hidden_bloco_11": "",
    "hidden_bloco_12": "",
    "hidden_bloco_13": "",
    "hidden_bloco_14": "",
    "hidden_bloco_15": "",
    "hidden_bloco_16": "",
    "hidden_bloco_17": "",
    "hidden_bloco_18": "",
    "hidden_bloco_19": "",
    "hidden_bloco_20": "",
    "hidden_bloco_21": "",
    "hidden_bloco_22": "",
    "hidden_bloco_23": "",
    "hidden_bloco_24": "",
    "hidden_bloco_25": "",
    "hidden_bloco_26": "",
    "hidden_bloco_27": "",
    "hidden_bloco_28": "",
    "hidden_bloco_29": "",
    "hidden_bloco_30": "",
    "hidden_bloco_31": "",
    "hidden_bloco_32": "",
    "hidden_bloco_33": "",
    "hidden_bloco_34": "",
    "hidden_bloco_35": "",
    "hidden_bloco_36": "",
    "hidden_bloco_37": "",
    "hidden_bloco_38": "",
    "hidden_bloco_39": "",
    "hidden_bloco_40": "",
    "hidden_bloco_41": "",
    "hidden_bloco_42": "",
    "hidden_bloco_43": "",
    "hidden_bloco_44": "",
    "hidden_bloco_45": "",
    "hidden_bloco_46": "",
    "hidden_bloco_47": "",
    "hidden_bloco_48": ""
  };

  var ajax_field_mult = {
    "rx_en_uso": new Array(),
    "rx_uso_od_esf": new Array(),
    "rx_uso_od_cil": new Array(),
    "rx_uso_od_eje": new Array(),
    "av_20_1": new Array(),
    "rx_uso_od_av": new Array(),
    "rx_uso_od_add": new Array(),
    "av_20_2": new Array(),
    "rx_uso_od_av1": new Array(),
    "rx_uso_od_tipo_lente": new Array(),
    "rx_uso_oi_esf": new Array(),
    "rx_uso_oi_cil": new Array(),
    "rx_uso_oi_eje": new Array(),
    "av_20_3": new Array(),
    "rx_uso_oi_av": new Array(),
    "rx_uso_oi_add": new Array(),
    "av_20_4": new Array(),
    "rx_uso_oi_av1": new Array(),
    "rx_uso_oi_tipo_lente": new Array(),
    "rx_uso_observaciones": new Array(),
    "av_sin_rx": new Array(),
    "av_20_5": new Array(),
    "av_sinrx_od_vl": new Array(),
    "av_20_6": new Array(),
    "av_sinrx_od_vp": new Array(),
    "av_20_7": new Array(),
    "av_sinrx_od_ph": new Array(),
    "av_sinrx_od_examen_externo": new Array(),
    "av_20_8": new Array(),
    "av_sinrx_oi_vl": new Array(),
    "av_20_9": new Array(),
    "av_sinrx_oi_vp": new Array(),
    "av_20_10": new Array(),
    "av_sinrx_oi_ph": new Array(),
    "av_sinrx_oi_examen_externo": new Array(),
    "av_sinrx_observaciones": new Array(),
    "motilidad_ocular": new Array(),
    "moti_ocular_ct_vl": new Array(),
    "moti_ocular_ct_vp": new Array(),
    "moti_ocular_ppc_or": new Array(),
    "moti_ocular_ppc_fr": new Array(),
    "moti_ocular_ppc_luz": new Array(),
    "ducciones_od": new Array(),
    "ducciones_oi": new Array(),
    "versiones": new Array(),
    "queratometria": new Array(),
    "oftalmoscopia": new Array(),
    "queratometria_od": new Array(),
    "queratometria_oi": new Array(),
    "oftalmoscopia_od": new Array(),
    "oftalmoscopia_oi": new Array(),
    "refraccion": new Array(),
    "refraccion_od_esf": new Array(),
    "refraccion_od_cil": new Array(),
    "refraccion_od_eje": new Array(),
    "av_20_11": new Array(),
    "refraccion_od_av": new Array(),
    "refraccion_od_estatica": new Array(),
    "refraccion_oi_esf": new Array(),
    "refraccion_oi_cil": new Array(),
    "refraccion_oi_eje": new Array(),
    "av_20_12": new Array(),
    "refraccion_oi_av": new Array(),
    "refraccion_oi_estatica": new Array(),
    "test_color": new Array(),
    "test_color_observaciones": new Array(),
    "esteropsis": new Array(),
    "esteropsis_observaciones": new Array(),
    "ojo_dominante": new Array(),
    "rx_final_lo": new Array(),
    "rx_final_od_esf": new Array(),
    "rx_final_od_cil": new Array(),
    "rx_final_od_eje": new Array(),
    "av_20_13": new Array(),
    "rx_final_od_av": new Array(),
    "rx_final_od_add": new Array(),
    "av_20_14": new Array(),
    "rx_final_od_av1": new Array(),
    "dp_od_1": new Array(),
    "av_20_15": new Array(),
    "dp_od": new Array(),
    "rx_final_oi_esf": new Array(),
    "rx_final_oi_cil": new Array(),
    "rx_final_oi_eje": new Array(),
    "av_20_16": new Array(),
    "rx_final_oi_av": new Array(),
    "rx_final_oi_add": new Array(),
    "av_20_17": new Array(),
    "rx_final_oi_av1": new Array(),
    "dp_oi_1": new Array(),
    "av_20_18": new Array(),
    "dp_oi": new Array(),
    "rx_final_lc": new Array(),
    "rx_lc_od_esf": new Array(),
    "rx_lc_od_cil": new Array(),
    "rx_lc_od_eje": new Array(),
    "rx_lc_od_tipolente": new Array(),
    "rx_lc_oi_esf": new Array(),
    "rx_lc_oi_cil": new Array(),
    "rx_lc_oi_eje": new Array(),
    "rx_lc_oi_tipolente": new Array(),
    "diagnosticos_label": new Array(),
    "cod_cie10": new Array(),
    "enf_cie10": new Array(),
    "tipo_diagnostico": new Array(),
    "comentarios": new Array(),
    "bot_terapps": new Array(),
    "detalle_diagnostico": new Array(),
    "observaciones": new Array(),
    "recomendaciones": new Array(),
    "fecha_control": new Array()
  };
  ajax_field_mult["rx_en_uso"][1] = "rx_en_uso";
  ajax_field_mult["rx_uso_od_esf"][1] = "rx_uso_od_esf";
  ajax_field_mult["rx_uso_od_cil"][1] = "rx_uso_od_cil";
  ajax_field_mult["rx_uso_od_eje"][1] = "rx_uso_od_eje";
  ajax_field_mult["av_20_1"][1] = "av_20_1";
  ajax_field_mult["rx_uso_od_av"][1] = "rx_uso_od_av";
  ajax_field_mult["rx_uso_od_add"][1] = "rx_uso_od_add";
  ajax_field_mult["av_20_2"][1] = "av_20_2";
  ajax_field_mult["rx_uso_od_av1"][1] = "rx_uso_od_av1";
  ajax_field_mult["rx_uso_od_tipo_lente"][1] = "rx_uso_od_tipo_lente";
  ajax_field_mult["rx_uso_oi_esf"][1] = "rx_uso_oi_esf";
  ajax_field_mult["rx_uso_oi_cil"][1] = "rx_uso_oi_cil";
  ajax_field_mult["rx_uso_oi_eje"][1] = "rx_uso_oi_eje";
  ajax_field_mult["av_20_3"][1] = "av_20_3";
  ajax_field_mult["rx_uso_oi_av"][1] = "rx_uso_oi_av";
  ajax_field_mult["rx_uso_oi_add"][1] = "rx_uso_oi_add";
  ajax_field_mult["av_20_4"][1] = "av_20_4";
  ajax_field_mult["rx_uso_oi_av1"][1] = "rx_uso_oi_av1";
  ajax_field_mult["rx_uso_oi_tipo_lente"][1] = "rx_uso_oi_tipo_lente";
  ajax_field_mult["rx_uso_observaciones"][1] = "rx_uso_observaciones";
  ajax_field_mult["av_sin_rx"][1] = "av_sin_rx";
  ajax_field_mult["av_20_5"][1] = "av_20_5";
  ajax_field_mult["av_sinrx_od_vl"][1] = "av_sinrx_od_vl";
  ajax_field_mult["av_20_6"][1] = "av_20_6";
  ajax_field_mult["av_sinrx_od_vp"][1] = "av_sinrx_od_vp";
  ajax_field_mult["av_20_7"][1] = "av_20_7";
  ajax_field_mult["av_sinrx_od_ph"][1] = "av_sinrx_od_ph";
  ajax_field_mult["av_sinrx_od_examen_externo"][1] = "av_sinrx_od_examen_externo";
  ajax_field_mult["av_20_8"][1] = "av_20_8";
  ajax_field_mult["av_sinrx_oi_vl"][1] = "av_sinrx_oi_vl";
  ajax_field_mult["av_20_9"][1] = "av_20_9";
  ajax_field_mult["av_sinrx_oi_vp"][1] = "av_sinrx_oi_vp";
  ajax_field_mult["av_20_10"][1] = "av_20_10";
  ajax_field_mult["av_sinrx_oi_ph"][1] = "av_sinrx_oi_ph";
  ajax_field_mult["av_sinrx_oi_examen_externo"][1] = "av_sinrx_oi_examen_externo";
  ajax_field_mult["av_sinrx_observaciones"][1] = "av_sinrx_observaciones";
  ajax_field_mult["motilidad_ocular"][1] = "motilidad_ocular";
  ajax_field_mult["moti_ocular_ct_vl"][1] = "moti_ocular_ct_vl";
  ajax_field_mult["moti_ocular_ct_vp"][1] = "moti_ocular_ct_vp";
  ajax_field_mult["moti_ocular_ppc_or"][1] = "moti_ocular_ppc_or";
  ajax_field_mult["moti_ocular_ppc_fr"][1] = "moti_ocular_ppc_fr";
  ajax_field_mult["moti_ocular_ppc_luz"][1] = "moti_ocular_ppc_luz";
  ajax_field_mult["ducciones_od"][1] = "ducciones_od";
  ajax_field_mult["ducciones_oi"][1] = "ducciones_oi";
  ajax_field_mult["versiones"][1] = "versiones";
  ajax_field_mult["queratometria"][1] = "queratometria";
  ajax_field_mult["oftalmoscopia"][1] = "oftalmoscopia";
  ajax_field_mult["queratometria_od"][1] = "queratometria_od";
  ajax_field_mult["queratometria_oi"][1] = "queratometria_oi";
  ajax_field_mult["oftalmoscopia_od"][1] = "oftalmoscopia_od";
  ajax_field_mult["oftalmoscopia_oi"][1] = "oftalmoscopia_oi";
  ajax_field_mult["refraccion"][1] = "refraccion";
  ajax_field_mult["refraccion_od_esf"][1] = "refraccion_od_esf";
  ajax_field_mult["refraccion_od_cil"][1] = "refraccion_od_cil";
  ajax_field_mult["refraccion_od_eje"][1] = "refraccion_od_eje";
  ajax_field_mult["av_20_11"][1] = "av_20_11";
  ajax_field_mult["refraccion_od_av"][1] = "refraccion_od_av";
  ajax_field_mult["refraccion_od_estatica"][1] = "refraccion_od_estatica";
  ajax_field_mult["refraccion_oi_esf"][1] = "refraccion_oi_esf";
  ajax_field_mult["refraccion_oi_cil"][1] = "refraccion_oi_cil";
  ajax_field_mult["refraccion_oi_eje"][1] = "refraccion_oi_eje";
  ajax_field_mult["av_20_12"][1] = "av_20_12";
  ajax_field_mult["refraccion_oi_av"][1] = "refraccion_oi_av";
  ajax_field_mult["refraccion_oi_estatica"][1] = "refraccion_oi_estatica";
  ajax_field_mult["test_color"][1] = "test_color";
  ajax_field_mult["test_color_observaciones"][1] = "test_color_observaciones";
  ajax_field_mult["esteropsis"][1] = "esteropsis";
  ajax_field_mult["esteropsis_observaciones"][1] = "esteropsis_observaciones";
  ajax_field_mult["ojo_dominante"][1] = "ojo_dominante";
  ajax_field_mult["rx_final_lo"][1] = "rx_final_lo";
  ajax_field_mult["rx_final_od_esf"][1] = "rx_final_od_esf";
  ajax_field_mult["rx_final_od_cil"][1] = "rx_final_od_cil";
  ajax_field_mult["rx_final_od_eje"][1] = "rx_final_od_eje";
  ajax_field_mult["av_20_13"][1] = "av_20_13";
  ajax_field_mult["rx_final_od_av"][1] = "rx_final_od_av";
  ajax_field_mult["rx_final_od_add"][1] = "rx_final_od_add";
  ajax_field_mult["av_20_14"][1] = "av_20_14";
  ajax_field_mult["rx_final_od_av1"][1] = "rx_final_od_av1";
  ajax_field_mult["dp_od_1"][1] = "dp_od_1";
  ajax_field_mult["av_20_15"][1] = "av_20_15";
  ajax_field_mult["dp_od"][1] = "dp_od";
  ajax_field_mult["rx_final_oi_esf"][1] = "rx_final_oi_esf";
  ajax_field_mult["rx_final_oi_cil"][1] = "rx_final_oi_cil";
  ajax_field_mult["rx_final_oi_eje"][1] = "rx_final_oi_eje";
  ajax_field_mult["av_20_16"][1] = "av_20_16";
  ajax_field_mult["rx_final_oi_av"][1] = "rx_final_oi_av";
  ajax_field_mult["rx_final_oi_add"][1] = "rx_final_oi_add";
  ajax_field_mult["av_20_17"][1] = "av_20_17";
  ajax_field_mult["rx_final_oi_av1"][1] = "rx_final_oi_av1";
  ajax_field_mult["dp_oi_1"][1] = "dp_oi_1";
  ajax_field_mult["av_20_18"][1] = "av_20_18";
  ajax_field_mult["dp_oi"][1] = "dp_oi";
  ajax_field_mult["rx_final_lc"][1] = "rx_final_lc";
  ajax_field_mult["rx_lc_od_esf"][1] = "rx_lc_od_esf";
  ajax_field_mult["rx_lc_od_cil"][1] = "rx_lc_od_cil";
  ajax_field_mult["rx_lc_od_eje"][1] = "rx_lc_od_eje";
  ajax_field_mult["rx_lc_od_tipolente"][1] = "rx_lc_od_tipolente";
  ajax_field_mult["rx_lc_oi_esf"][1] = "rx_lc_oi_esf";
  ajax_field_mult["rx_lc_oi_cil"][1] = "rx_lc_oi_cil";
  ajax_field_mult["rx_lc_oi_eje"][1] = "rx_lc_oi_eje";
  ajax_field_mult["rx_lc_oi_tipolente"][1] = "rx_lc_oi_tipolente";
  ajax_field_mult["diagnosticos_label"][1] = "diagnosticos_label";
  ajax_field_mult["cod_cie10"][1] = "cod_cie10";
  ajax_field_mult["enf_cie10"][1] = "enf_cie10";
  ajax_field_mult["tipo_diagnostico"][1] = "tipo_diagnostico";
  ajax_field_mult["comentarios"][1] = "comentarios";
  ajax_field_mult["bot_terapps"][1] = "bot_terapps";
  ajax_field_mult["detalle_diagnostico"][1] = "detalle_diagnostico";
  ajax_field_mult["observaciones"][1] = "observaciones";
  ajax_field_mult["recomendaciones"][1] = "recomendaciones";
  ajax_field_mult["fecha_control"][1] = "fecha_control";

  var ajax_field_id = {
    "rx_en_uso": new Array("hidden_field_label_rx_en_uso", "hidden_field_data_rx_en_uso"),
    "rx_uso_od_esf": new Array("hidden_field_label_rx_uso_od_esf", "hidden_field_data_rx_uso_od_esf"),
    "rx_uso_od_cil": new Array("hidden_field_label_rx_uso_od_cil", "hidden_field_data_rx_uso_od_cil"),
    "rx_uso_od_eje": new Array("hidden_field_label_rx_uso_od_eje", "hidden_field_data_rx_uso_od_eje"),
    "av_20_1": new Array("hidden_field_label_av_20_1", "hidden_field_data_av_20_1"),
    "rx_uso_od_av": new Array("hidden_field_label_rx_uso_od_av", "hidden_field_data_rx_uso_od_av"),
    "rx_uso_od_add": new Array("hidden_field_label_rx_uso_od_add", "hidden_field_data_rx_uso_od_add"),
    "av_20_2": new Array("hidden_field_label_av_20_2", "hidden_field_data_av_20_2"),
    "rx_uso_od_av1": new Array("hidden_field_label_rx_uso_od_av1", "hidden_field_data_rx_uso_od_av1"),
    "rx_uso_od_tipo_lente": new Array("hidden_field_label_rx_uso_od_tipo_lente", "hidden_field_data_rx_uso_od_tipo_lente"),
    "rx_uso_oi_esf": new Array("hidden_field_label_rx_uso_oi_esf", "hidden_field_data_rx_uso_oi_esf"),
    "rx_uso_oi_cil": new Array("hidden_field_label_rx_uso_oi_cil", "hidden_field_data_rx_uso_oi_cil"),
    "rx_uso_oi_eje": new Array("hidden_field_label_rx_uso_oi_eje", "hidden_field_data_rx_uso_oi_eje"),
    "av_20_3": new Array("hidden_field_label_av_20_3", "hidden_field_data_av_20_3"),
    "rx_uso_oi_av": new Array("hidden_field_label_rx_uso_oi_av", "hidden_field_data_rx_uso_oi_av"),
    "rx_uso_oi_add": new Array("hidden_field_label_rx_uso_oi_add", "hidden_field_data_rx_uso_oi_add"),
    "av_20_4": new Array("hidden_field_label_av_20_4", "hidden_field_data_av_20_4"),
    "rx_uso_oi_av1": new Array("hidden_field_label_rx_uso_oi_av1", "hidden_field_data_rx_uso_oi_av1"),
    "rx_uso_oi_tipo_lente": new Array("hidden_field_label_rx_uso_oi_tipo_lente", "hidden_field_data_rx_uso_oi_tipo_lente"),
    "rx_uso_observaciones": new Array("hidden_field_label_rx_uso_observaciones", "hidden_field_data_rx_uso_observaciones"),
    "av_sin_rx": new Array("hidden_field_label_av_sin_rx", "hidden_field_data_av_sin_rx"),
    "av_20_5": new Array("hidden_field_label_av_20_5", "hidden_field_data_av_20_5"),
    "av_sinrx_od_vl": new Array("hidden_field_label_av_sinrx_od_vl", "hidden_field_data_av_sinrx_od_vl"),
    "av_20_6": new Array("hidden_field_label_av_20_6", "hidden_field_data_av_20_6"),
    "av_sinrx_od_vp": new Array("hidden_field_label_av_sinrx_od_vp", "hidden_field_data_av_sinrx_od_vp"),
    "av_20_7": new Array("hidden_field_label_av_20_7", "hidden_field_data_av_20_7"),
    "av_sinrx_od_ph": new Array("hidden_field_label_av_sinrx_od_ph", "hidden_field_data_av_sinrx_od_ph"),
    "av_sinrx_od_examen_externo": new Array("hidden_field_label_av_sinrx_od_examen_externo", "hidden_field_data_av_sinrx_od_examen_externo"),
    "av_20_8": new Array("hidden_field_label_av_20_8", "hidden_field_data_av_20_8"),
    "av_sinrx_oi_vl": new Array("hidden_field_label_av_sinrx_oi_vl", "hidden_field_data_av_sinrx_oi_vl"),
    "av_20_9": new Array("hidden_field_label_av_20_9", "hidden_field_data_av_20_9"),
    "av_sinrx_oi_vp": new Array("hidden_field_label_av_sinrx_oi_vp", "hidden_field_data_av_sinrx_oi_vp"),
    "av_20_10": new Array("hidden_field_label_av_20_10", "hidden_field_data_av_20_10"),
    "av_sinrx_oi_ph": new Array("hidden_field_label_av_sinrx_oi_ph", "hidden_field_data_av_sinrx_oi_ph"),
    "av_sinrx_oi_examen_externo": new Array("hidden_field_label_av_sinrx_oi_examen_externo", "hidden_field_data_av_sinrx_oi_examen_externo"),
    "av_sinrx_observaciones": new Array("hidden_field_label_av_sinrx_observaciones", "hidden_field_data_av_sinrx_observaciones"),
    "motilidad_ocular": new Array("hidden_field_label_motilidad_ocular", "hidden_field_data_motilidad_ocular"),
    "moti_ocular_ct_vl": new Array("hidden_field_label_moti_ocular_ct_vl", "hidden_field_data_moti_ocular_ct_vl"),
    "moti_ocular_ct_vp": new Array("hidden_field_label_moti_ocular_ct_vp", "hidden_field_data_moti_ocular_ct_vp"),
    "moti_ocular_ppc_or": new Array("hidden_field_label_moti_ocular_ppc_or", "hidden_field_data_moti_ocular_ppc_or"),
    "moti_ocular_ppc_fr": new Array("hidden_field_label_moti_ocular_ppc_fr", "hidden_field_data_moti_ocular_ppc_fr"),
    "moti_ocular_ppc_luz": new Array("hidden_field_label_moti_ocular_ppc_luz", "hidden_field_data_moti_ocular_ppc_luz"),
    "ducciones_od": new Array("hidden_field_label_ducciones_od", "hidden_field_data_ducciones_od"),
    "ducciones_oi": new Array("hidden_field_label_ducciones_oi", "hidden_field_data_ducciones_oi"),
    "versiones": new Array("hidden_field_label_versiones", "hidden_field_data_versiones"),
    "queratometria": new Array("hidden_field_label_queratometria", "hidden_field_data_queratometria"),
    "oftalmoscopia": new Array("hidden_field_label_oftalmoscopia", "hidden_field_data_oftalmoscopia"),
    "queratometria_od": new Array("hidden_field_label_queratometria_od", "hidden_field_data_queratometria_od"),
    "queratometria_oi": new Array("hidden_field_label_queratometria_oi", "hidden_field_data_queratometria_oi"),
    "oftalmoscopia_od": new Array("hidden_field_label_oftalmoscopia_od", "hidden_field_data_oftalmoscopia_od"),
    "oftalmoscopia_oi": new Array("hidden_field_label_oftalmoscopia_oi", "hidden_field_data_oftalmoscopia_oi"),
    "refraccion": new Array("hidden_field_label_refraccion", "hidden_field_data_refraccion"),
    "refraccion_od_esf": new Array("hidden_field_label_refraccion_od_esf", "hidden_field_data_refraccion_od_esf"),
    "refraccion_od_cil": new Array("hidden_field_label_refraccion_od_cil", "hidden_field_data_refraccion_od_cil"),
    "refraccion_od_eje": new Array("hidden_field_label_refraccion_od_eje", "hidden_field_data_refraccion_od_eje"),
    "av_20_11": new Array("hidden_field_label_av_20_11", "hidden_field_data_av_20_11"),
    "refraccion_od_av": new Array("hidden_field_label_refraccion_od_av", "hidden_field_data_refraccion_od_av"),
    "refraccion_od_estatica": new Array("hidden_field_label_refraccion_od_estatica", "hidden_field_data_refraccion_od_estatica"),
    "refraccion_oi_esf": new Array("hidden_field_label_refraccion_oi_esf", "hidden_field_data_refraccion_oi_esf"),
    "refraccion_oi_cil": new Array("hidden_field_label_refraccion_oi_cil", "hidden_field_data_refraccion_oi_cil"),
    "refraccion_oi_eje": new Array("hidden_field_label_refraccion_oi_eje", "hidden_field_data_refraccion_oi_eje"),
    "av_20_12": new Array("hidden_field_label_av_20_12", "hidden_field_data_av_20_12"),
    "refraccion_oi_av": new Array("hidden_field_label_refraccion_oi_av", "hidden_field_data_refraccion_oi_av"),
    "refraccion_oi_estatica": new Array("hidden_field_label_refraccion_oi_estatica", "hidden_field_data_refraccion_oi_estatica"),
    "test_color": new Array("hidden_field_label_test_color", "hidden_field_data_test_color"),
    "test_color_observaciones": new Array("hidden_field_label_test_color_observaciones", "hidden_field_data_test_color_observaciones"),
    "esteropsis": new Array("hidden_field_label_esteropsis", "hidden_field_data_esteropsis"),
    "esteropsis_observaciones": new Array("hidden_field_label_esteropsis_observaciones", "hidden_field_data_esteropsis_observaciones"),
    "ojo_dominante": new Array("hidden_field_label_ojo_dominante", "hidden_field_data_ojo_dominante"),
    "rx_final_lo": new Array("hidden_field_label_rx_final_lo", "hidden_field_data_rx_final_lo"),
    "rx_final_od_esf": new Array("hidden_field_label_rx_final_od_esf", "hidden_field_data_rx_final_od_esf"),
    "rx_final_od_cil": new Array("hidden_field_label_rx_final_od_cil", "hidden_field_data_rx_final_od_cil"),
    "rx_final_od_eje": new Array("hidden_field_label_rx_final_od_eje", "hidden_field_data_rx_final_od_eje"),
    "av_20_13": new Array("hidden_field_label_av_20_13", "hidden_field_data_av_20_13"),
    "rx_final_od_av": new Array("hidden_field_label_rx_final_od_av", "hidden_field_data_rx_final_od_av"),
    "rx_final_od_add": new Array("hidden_field_label_rx_final_od_add", "hidden_field_data_rx_final_od_add"),
    "av_20_14": new Array("hidden_field_label_av_20_14", "hidden_field_data_av_20_14"),
    "rx_final_od_av1": new Array("hidden_field_label_rx_final_od_av1", "hidden_field_data_rx_final_od_av1"),
    "dp_od_1": new Array("hidden_field_label_dp_od_1", "hidden_field_data_dp_od_1"),
    "av_20_15": new Array("hidden_field_label_av_20_15", "hidden_field_data_av_20_15"),
    "dp_od": new Array("hidden_field_label_dp_od", "hidden_field_data_dp_od"),
    "rx_final_oi_esf": new Array("hidden_field_label_rx_final_oi_esf", "hidden_field_data_rx_final_oi_esf"),
    "rx_final_oi_cil": new Array("hidden_field_label_rx_final_oi_cil", "hidden_field_data_rx_final_oi_cil"),
    "rx_final_oi_eje": new Array("hidden_field_label_rx_final_oi_eje", "hidden_field_data_rx_final_oi_eje"),
    "av_20_16": new Array("hidden_field_label_av_20_16", "hidden_field_data_av_20_16"),
    "rx_final_oi_av": new Array("hidden_field_label_rx_final_oi_av", "hidden_field_data_rx_final_oi_av"),
    "rx_final_oi_add": new Array("hidden_field_label_rx_final_oi_add", "hidden_field_data_rx_final_oi_add"),
    "av_20_17": new Array("hidden_field_label_av_20_17", "hidden_field_data_av_20_17"),
    "rx_final_oi_av1": new Array("hidden_field_label_rx_final_oi_av1", "hidden_field_data_rx_final_oi_av1"),
    "dp_oi_1": new Array("hidden_field_label_dp_oi_1", "hidden_field_data_dp_oi_1"),
    "av_20_18": new Array("hidden_field_label_av_20_18", "hidden_field_data_av_20_18"),
    "dp_oi": new Array("hidden_field_label_dp_oi", "hidden_field_data_dp_oi"),
    "rx_final_lc": new Array("hidden_field_label_rx_final_lc", "hidden_field_data_rx_final_lc"),
    "rx_lc_od_esf": new Array("hidden_field_label_rx_lc_od_esf", "hidden_field_data_rx_lc_od_esf"),
    "rx_lc_od_cil": new Array("hidden_field_label_rx_lc_od_cil", "hidden_field_data_rx_lc_od_cil"),
    "rx_lc_od_eje": new Array("hidden_field_label_rx_lc_od_eje", "hidden_field_data_rx_lc_od_eje"),
    "rx_lc_od_tipolente": new Array("hidden_field_label_rx_lc_od_tipolente", "hidden_field_data_rx_lc_od_tipolente"),
    "rx_lc_oi_esf": new Array("hidden_field_label_rx_lc_oi_esf", "hidden_field_data_rx_lc_oi_esf"),
    "rx_lc_oi_cil": new Array("hidden_field_label_rx_lc_oi_cil", "hidden_field_data_rx_lc_oi_cil"),
    "rx_lc_oi_eje": new Array("hidden_field_label_rx_lc_oi_eje", "hidden_field_data_rx_lc_oi_eje"),
    "rx_lc_oi_tipolente": new Array("hidden_field_label_rx_lc_oi_tipolente", "hidden_field_data_rx_lc_oi_tipolente"),
    "diagnosticos_label": new Array("hidden_field_label_diagnosticos_label", "hidden_field_data_diagnosticos_label"),
    "cod_cie10": new Array("hidden_field_label_cod_cie10", "hidden_field_data_cod_cie10"),
    "enf_cie10": new Array("hidden_field_label_enf_cie10", "hidden_field_data_enf_cie10"),
    "tipo_diagnostico": new Array("hidden_field_label_tipo_diagnostico", "hidden_field_data_tipo_diagnostico"),
    "comentarios": new Array("hidden_field_label_comentarios", "hidden_field_data_comentarios"),
    "bot_terapps": new Array("hidden_field_label_bot_terapps", "hidden_field_data_bot_terapps"),
    "detalle_diagnostico": new Array("hidden_field_label_detalle_diagnostico", "hidden_field_data_detalle_diagnostico"),
    "observaciones": new Array("hidden_field_label_observaciones", "hidden_field_data_observaciones"),
    "recomendaciones": new Array("hidden_field_label_recomendaciones", "hidden_field_data_recomendaciones"),
    "fecha_control": new Array("hidden_field_label_fecha_control", "hidden_field_data_fecha_control")
  };

  var ajax_read_only = {
    "rx_en_uso": "off",
    "rx_uso_od_esf": "off",
    "rx_uso_od_cil": "off",
    "rx_uso_od_eje": "off",
    "av_20_1": "off",
    "rx_uso_od_av": "off",
    "rx_uso_od_add": "off",
    "av_20_2": "off",
    "rx_uso_od_av1": "off",
    "rx_uso_od_tipo_lente": "off",
    "rx_uso_oi_esf": "off",
    "rx_uso_oi_cil": "off",
    "rx_uso_oi_eje": "off",
    "av_20_3": "off",
    "rx_uso_oi_av": "off",
    "rx_uso_oi_add": "off",
    "av_20_4": "off",
    "rx_uso_oi_av1": "off",
    "rx_uso_oi_tipo_lente": "off",
    "rx_uso_observaciones": "off",
    "av_sin_rx": "off",
    "av_20_5": "off",
    "av_sinrx_od_vl": "off",
    "av_20_6": "off",
    "av_sinrx_od_vp": "off",
    "av_20_7": "off",
    "av_sinrx_od_ph": "off",
    "av_sinrx_od_examen_externo": "off",
    "av_20_8": "off",
    "av_sinrx_oi_vl": "off",
    "av_20_9": "off",
    "av_sinrx_oi_vp": "off",
    "av_20_10": "off",
    "av_sinrx_oi_ph": "off",
    "av_sinrx_oi_examen_externo": "off",
    "av_sinrx_observaciones": "off",
    "motilidad_ocular": "off",
    "moti_ocular_ct_vl": "off",
    "moti_ocular_ct_vp": "off",
    "moti_ocular_ppc_or": "off",
    "moti_ocular_ppc_fr": "off",
    "moti_ocular_ppc_luz": "off",
    "ducciones_od": "off",
    "ducciones_oi": "off",
    "versiones": "off",
    "queratometria": "off",
    "oftalmoscopia": "off",
    "queratometria_od": "off",
    "queratometria_oi": "off",
    "oftalmoscopia_od": "off",
    "oftalmoscopia_oi": "off",
    "refraccion": "off",
    "refraccion_od_esf": "off",
    "refraccion_od_cil": "off",
    "refraccion_od_eje": "off",
    "av_20_11": "off",
    "refraccion_od_av": "off",
    "refraccion_od_estatica": "off",
    "refraccion_oi_esf": "off",
    "refraccion_oi_cil": "off",
    "refraccion_oi_eje": "off",
    "av_20_12": "off",
    "refraccion_oi_av": "off",
    "refraccion_oi_estatica": "off",
    "test_color": "off",
    "test_color_observaciones": "off",
    "esteropsis": "off",
    "esteropsis_observaciones": "off",
    "ojo_dominante": "off",
    "rx_final_lo": "off",
    "rx_final_od_esf": "off",
    "rx_final_od_cil": "off",
    "rx_final_od_eje": "off",
    "av_20_13": "off",
    "rx_final_od_av": "off",
    "rx_final_od_add": "off",
    "av_20_14": "off",
    "rx_final_od_av1": "off",
    "dp_od_1": "off",
    "av_20_15": "off",
    "dp_od": "off",
    "rx_final_oi_esf": "off",
    "rx_final_oi_cil": "off",
    "rx_final_oi_eje": "off",
    "av_20_16": "off",
    "rx_final_oi_av": "off",
    "rx_final_oi_add": "off",
    "av_20_17": "off",
    "rx_final_oi_av1": "off",
    "dp_oi_1": "off",
    "av_20_18": "off",
    "dp_oi": "off",
    "rx_final_lc": "off",
    "rx_lc_od_esf": "off",
    "rx_lc_od_cil": "off",
    "rx_lc_od_eje": "off",
    "rx_lc_od_tipolente": "off",
    "rx_lc_oi_esf": "off",
    "rx_lc_oi_cil": "off",
    "rx_lc_oi_eje": "off",
    "rx_lc_oi_tipolente": "off",
    "diagnosticos_label": "off",
    "cod_cie10": "off",
    "enf_cie10": "off",
    "tipo_diagnostico": "off",
    "comentarios": "off",
    "bot_terapps": "off",
    "detalle_diagnostico": "off",
    "observaciones": "off",
    "recomendaciones": "off",
    "fecha_control": "off"
  };
  var bRefreshTable = false;
  function scRefreshTable()
  {
    return false;
  }

  function scAjaxDetailValue(sIndex, sValue)
  {
    var aValue = new Array();
    aValue[0] = {"value" : sValue};
    if ("rx_en_uso" == sIndex)
    {
      scAjaxSetFieldLabel(sIndex, aValue);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("rx_uso_od_esf" == sIndex)
    {
      scAjaxSetFieldText(sIndex, aValue, "", "", true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("rx_uso_od_cil" == sIndex)
    {
      scAjaxSetFieldText(sIndex, aValue, "", "", true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("rx_uso_od_eje" == sIndex)
    {
      scAjaxSetFieldText(sIndex, aValue, "", "", true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("av_20_1" == sIndex)
    {
      scAjaxSetFieldText(sIndex, aValue, "", "", true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("rx_uso_od_av" == sIndex)
    {
      scAjaxSetFieldText(sIndex, aValue, "", "", true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("rx_uso_od_add" == sIndex)
    {
      scAjaxSetFieldText(sIndex, aValue, "", "", true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("av_20_2" == sIndex)
    {
      scAjaxSetFieldText(sIndex, aValue, "", "", true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("rx_uso_od_av1" == sIndex)
    {
      scAjaxSetFieldText(sIndex, aValue, "", "", true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("rx_uso_od_tipo_lente" == sIndex)
    {
      scAjaxSetFieldSelect(sIndex, aValue, null);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("rx_uso_oi_esf" == sIndex)
    {
      scAjaxSetFieldText(sIndex, aValue, "", "", true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("rx_uso_oi_cil" == sIndex)
    {
      scAjaxSetFieldText(sIndex, aValue, "", "", true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("rx_uso_oi_eje" == sIndex)
    {
      scAjaxSetFieldText(sIndex, aValue, "", "", true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("av_20_3" == sIndex)
    {
      scAjaxSetFieldText(sIndex, aValue, "", "", true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("rx_uso_oi_av" == sIndex)
    {
      scAjaxSetFieldText(sIndex, aValue, "", "", true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("rx_uso_oi_add" == sIndex)
    {
      scAjaxSetFieldText(sIndex, aValue, "", "", true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("av_20_4" == sIndex)
    {
      scAjaxSetFieldText(sIndex, aValue, "", "", true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("rx_uso_oi_av1" == sIndex)
    {
      scAjaxSetFieldText(sIndex, aValue, "", "", true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("rx_uso_oi_tipo_lente" == sIndex)
    {
      scAjaxSetFieldSelect(sIndex, aValue, null);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("rx_uso_observaciones" == sIndex)
    {
      scAjaxSetFieldText(sIndex, aValue, "", "", true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("av_sin_rx" == sIndex)
    {
      scAjaxSetFieldLabel(sIndex, aValue);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("av_20_5" == sIndex)
    {
      scAjaxSetFieldText(sIndex, aValue, "", "", true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("av_sinrx_od_vl" == sIndex)
    {
      scAjaxSetFieldText(sIndex, aValue, "", "", true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("av_20_6" == sIndex)
    {
      scAjaxSetFieldText(sIndex, aValue, "", "", true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("av_sinrx_od_vp" == sIndex)
    {
      scAjaxSetFieldText(sIndex, aValue, "", "", true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("av_20_7" == sIndex)
    {
      scAjaxSetFieldText(sIndex, aValue, "", "", true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("av_sinrx_od_ph" == sIndex)
    {
      scAjaxSetFieldText(sIndex, aValue, "", "", true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("av_sinrx_od_examen_externo" == sIndex)
    {
      scAjaxSetFieldText(sIndex, aValue, "", "", true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("av_20_8" == sIndex)
    {
      scAjaxSetFieldText(sIndex, aValue, "", "", true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("av_sinrx_oi_vl" == sIndex)
    {
      scAjaxSetFieldText(sIndex, aValue, "", "", true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("av_20_9" == sIndex)
    {
      scAjaxSetFieldText(sIndex, aValue, "", "", true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("av_sinrx_oi_vp" == sIndex)
    {
      scAjaxSetFieldText(sIndex, aValue, "", "", true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("av_20_10" == sIndex)
    {
      scAjaxSetFieldText(sIndex, aValue, "", "", true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("av_sinrx_oi_ph" == sIndex)
    {
      scAjaxSetFieldText(sIndex, aValue, "", "", true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("av_sinrx_oi_examen_externo" == sIndex)
    {
      scAjaxSetFieldText(sIndex, aValue, "", "", true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("av_sinrx_observaciones" == sIndex)
    {
      scAjaxSetFieldText(sIndex, aValue, "", "", true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("motilidad_ocular" == sIndex)
    {
      scAjaxSetFieldLabel(sIndex, aValue);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("moti_ocular_ct_vl" == sIndex)
    {
      scAjaxSetFieldText(sIndex, aValue, "", "", true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("moti_ocular_ct_vp" == sIndex)
    {
      scAjaxSetFieldText(sIndex, aValue, "", "", true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("moti_ocular_ppc_or" == sIndex)
    {
      scAjaxSetFieldText(sIndex, aValue, "", "", true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("moti_ocular_ppc_fr" == sIndex)
    {
      scAjaxSetFieldText(sIndex, aValue, "", "", true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("moti_ocular_ppc_luz" == sIndex)
    {
      scAjaxSetFieldText(sIndex, aValue, "", "", true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("ducciones_od" == sIndex)
    {
      scAjaxSetFieldText(sIndex, aValue, "", "", true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("ducciones_oi" == sIndex)
    {
      scAjaxSetFieldText(sIndex, aValue, "", "", true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("versiones" == sIndex)
    {
      scAjaxSetFieldText(sIndex, aValue, "", "", true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("queratometria" == sIndex)
    {
      scAjaxSetFieldLabel(sIndex, aValue);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("oftalmoscopia" == sIndex)
    {
      scAjaxSetFieldLabel(sIndex, aValue);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("queratometria_od" == sIndex)
    {
      scAjaxSetFieldText(sIndex, aValue, "", "", true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("queratometria_oi" == sIndex)
    {
      scAjaxSetFieldText(sIndex, aValue, "", "", true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("oftalmoscopia_od" == sIndex)
    {
      scAjaxSetFieldText(sIndex, aValue, "", "", true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("oftalmoscopia_oi" == sIndex)
    {
      scAjaxSetFieldText(sIndex, aValue, "", "", true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("refraccion" == sIndex)
    {
      scAjaxSetFieldLabel(sIndex, aValue);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("refraccion_od_esf" == sIndex)
    {
      scAjaxSetFieldText(sIndex, aValue, "", "", true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("refraccion_od_cil" == sIndex)
    {
      scAjaxSetFieldText(sIndex, aValue, "", "", true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("refraccion_od_eje" == sIndex)
    {
      scAjaxSetFieldText(sIndex, aValue, "", "", true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("av_20_11" == sIndex)
    {
      scAjaxSetFieldText(sIndex, aValue, "", "", true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("refraccion_od_av" == sIndex)
    {
      scAjaxSetFieldText(sIndex, aValue, "", "", true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("refraccion_od_estatica" == sIndex)
    {
      scAjaxSetFieldText(sIndex, aValue, "", "", true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("refraccion_oi_esf" == sIndex)
    {
      scAjaxSetFieldText(sIndex, aValue, "", "", true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("refraccion_oi_cil" == sIndex)
    {
      scAjaxSetFieldText(sIndex, aValue, "", "", true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("refraccion_oi_eje" == sIndex)
    {
      scAjaxSetFieldText(sIndex, aValue, "", "", true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("av_20_12" == sIndex)
    {
      scAjaxSetFieldText(sIndex, aValue, "", "", true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("refraccion_oi_av" == sIndex)
    {
      scAjaxSetFieldText(sIndex, aValue, "", "", true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("refraccion_oi_estatica" == sIndex)
    {
      scAjaxSetFieldText(sIndex, aValue, "", "", true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("test_color" == sIndex)
    {
      scAjaxSetFieldRadio(sIndex, aValue, null, 1, null, "", false, true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("test_color_observaciones" == sIndex)
    {
      scAjaxSetFieldText(sIndex, aValue, "", "", true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("esteropsis" == sIndex)
    {
      scAjaxSetFieldRadio(sIndex, aValue, null, 1, null, "", false, true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("esteropsis_observaciones" == sIndex)
    {
      scAjaxSetFieldText(sIndex, aValue, "", "", true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("ojo_dominante" == sIndex)
    {
      scAjaxSetFieldRadio(sIndex, aValue, null, 1, null, "", false, true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("rx_final_lo" == sIndex)
    {
      scAjaxSetFieldLabel(sIndex, aValue);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("rx_final_od_esf" == sIndex)
    {
      scAjaxSetFieldText(sIndex, aValue, "", "", true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("rx_final_od_cil" == sIndex)
    {
      scAjaxSetFieldText(sIndex, aValue, "", "", true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("rx_final_od_eje" == sIndex)
    {
      scAjaxSetFieldText(sIndex, aValue, "", "", true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("av_20_13" == sIndex)
    {
      scAjaxSetFieldText(sIndex, aValue, "", "", true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("rx_final_od_av" == sIndex)
    {
      scAjaxSetFieldText(sIndex, aValue, "", "", true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("rx_final_od_add" == sIndex)
    {
      scAjaxSetFieldText(sIndex, aValue, "", "", true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("av_20_14" == sIndex)
    {
      scAjaxSetFieldText(sIndex, aValue, "", "", true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("rx_final_od_av1" == sIndex)
    {
      scAjaxSetFieldText(sIndex, aValue, "", "", true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("dp_od_1" == sIndex)
    {
      scAjaxSetFieldText(sIndex, aValue, "", "", true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("av_20_15" == sIndex)
    {
      scAjaxSetFieldText(sIndex, aValue, "", "", true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("dp_od" == sIndex)
    {
      scAjaxSetFieldText(sIndex, aValue, "", "", true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("rx_final_oi_esf" == sIndex)
    {
      scAjaxSetFieldText(sIndex, aValue, "", "", true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("rx_final_oi_cil" == sIndex)
    {
      scAjaxSetFieldText(sIndex, aValue, "", "", true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("rx_final_oi_eje" == sIndex)
    {
      scAjaxSetFieldText(sIndex, aValue, "", "", true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("av_20_16" == sIndex)
    {
      scAjaxSetFieldText(sIndex, aValue, "", "", true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("rx_final_oi_av" == sIndex)
    {
      scAjaxSetFieldText(sIndex, aValue, "", "", true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("rx_final_oi_add" == sIndex)
    {
      scAjaxSetFieldText(sIndex, aValue, "", "", true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("av_20_17" == sIndex)
    {
      scAjaxSetFieldText(sIndex, aValue, "", "", true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("rx_final_oi_av1" == sIndex)
    {
      scAjaxSetFieldText(sIndex, aValue, "", "", true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("dp_oi_1" == sIndex)
    {
      scAjaxSetFieldText(sIndex, aValue, "", "", true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("av_20_18" == sIndex)
    {
      scAjaxSetFieldText(sIndex, aValue, "", "", true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("dp_oi" == sIndex)
    {
      scAjaxSetFieldText(sIndex, aValue, "", "", true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("rx_final_lc" == sIndex)
    {
      scAjaxSetFieldLabel(sIndex, aValue);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("rx_lc_od_esf" == sIndex)
    {
      scAjaxSetFieldText(sIndex, aValue, "", "", true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("rx_lc_od_cil" == sIndex)
    {
      scAjaxSetFieldText(sIndex, aValue, "", "", true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("rx_lc_od_eje" == sIndex)
    {
      scAjaxSetFieldText(sIndex, aValue, "", "", true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("rx_lc_od_tipolente" == sIndex)
    {
      scAjaxSetFieldText(sIndex, aValue, "", "", true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("rx_lc_oi_esf" == sIndex)
    {
      scAjaxSetFieldText(sIndex, aValue, "", "", true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("rx_lc_oi_cil" == sIndex)
    {
      scAjaxSetFieldText(sIndex, aValue, "", "", true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("rx_lc_oi_eje" == sIndex)
    {
      scAjaxSetFieldText(sIndex, aValue, "", "", true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("rx_lc_oi_tipolente" == sIndex)
    {
      scAjaxSetFieldText(sIndex, aValue, "", "", true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("diagnosticos_label" == sIndex)
    {
      scAjaxSetFieldLabel(sIndex, aValue);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("cod_cie10" == sIndex)
    {
      scAjaxSetFieldText(sIndex, aValue, "", "", true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("enf_cie10" == sIndex)
    {
      scAjaxSetFieldText(sIndex, aValue, "", "", true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("tipo_diagnostico" == sIndex)
    {
      scAjaxSetFieldSelect(sIndex, aValue, null);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("comentarios" == sIndex)
    {
      scAjaxSetFieldText(sIndex, aValue, "", "", true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("bot_terapps" == sIndex)
    {
      scAjaxSetFieldLabel(sIndex, aValue);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("detalle_diagnostico" == sIndex)
    {
      scAjaxSetFieldText(sIndex, aValue, "", "", true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("observaciones" == sIndex)
    {
      scAjaxSetFieldText(sIndex, aValue, "", "", true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("recomendaciones" == sIndex)
    {
      scAjaxSetFieldText(sIndex, aValue, "", "", true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("fecha_control" == sIndex)
    {
      scAjaxSetFieldText(sIndex, aValue, "", "", true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    scAjaxSetFieldInnerHtml(sIndex, aValue);
  }
 </SCRIPT>
