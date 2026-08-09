'use strict';

/*eslint-disable*/

var ScheduleList = [];

function ScheduleInfo() {
    this.id = null;
    this.calendarId = null;

    this.title = null;
    this.body = null;
    this.location = null;
    this.phone = null;
    this.start = null;
    this.end = null;
    this.isAllDay = null;

    this.start = null;
    this.end = null;

    this.color = null;
    this.bgColor = null;
    this.dragBgColor = null;
    this.borderColor = null;
}

(function() {
    var schedule;
    // CONSULTAR SERVICIO DE EMPLEADOS PARA CREAR LOS CALENDARIOS
    listCitas.forEach(cita => { 
        schedule = new ScheduleInfo();
        schedule.id = cita.id;
        schedule.calendarId = String(cita.empleadoId);
        schedule.title = cita.cliente;                  // cliente
        schedule.location = cita.identificacion;        // identificacion
        schedule.phone = cita.telefono;                 // telefono
        schedule.body = cita.asunto;                    // asunto
        schedule.isAllDay = cita.isAllDay == 0 ? false : true;

        schedule.start = new Date(cita.fechaInicio);
        schedule.end = new Date(cita.fechaFin);

        var calendar = findCalendar(schedule.calendarId);

        if (calendar) {
            schedule.color = calendar.color;
            schedule.bgColor = calendar.bgColor;
            schedule.dragBgColor = calendar.dragBgColor;
            schedule.borderColor = calendar.borderColor;
        }

        ScheduleList.push(schedule);
    });
})();