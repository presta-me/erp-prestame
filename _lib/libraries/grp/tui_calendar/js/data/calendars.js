'use strict';

/* eslint-disable require-jsdoc, no-unused-vars */

var CalendarList = [];

function CalendarInfo() {
    this.id = null;
    this.name = null;
    this.checked = true;
    this.color = null;
    this.bgColor = null;
    this.borderColor = null;
    this.dragBgColor = null;
}

function addCalendar(calendar) {
    CalendarList.push(calendar);
}

function findCalendar(id) {
    var found;

    CalendarList.forEach(function(calendar) {
        if (calendar.id === id) {
            found = calendar;
        }
    });

    return found || CalendarList[0];
}

function randomColor() {
    var randomColor = Math.floor(Math.random()*16777215).toString(16);
    while(true) {
        if (randomColor.charAt(0) !== "f" && randomColor.length == 6) {
            break;
        }
        randomColor = Math.floor(Math.random()*16777215).toString(16);    
    }
    return "#" + randomColor;
}

(function() {
    var calendar;
    var color = '';

    // CONSULTAR SERVICIO DE EMPLEADOS PARA CREAR LOS CALENDARIOS
    listEmpleados.forEach(emp => {
        color = randomColor();
        calendar = new CalendarInfo();
        calendar.id = String(emp.login);
        calendar.name = emp.name;
        calendar.color = '#ffffff';
        calendar.bgColor = color;
        calendar.dragBgColor = color;
        calendar.borderColor = color;
        addCalendar(calendar);
    });
})();
