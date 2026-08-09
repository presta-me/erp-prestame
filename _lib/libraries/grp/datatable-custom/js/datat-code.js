$(document).ready(function() {

	$('#tableT').DataTable( {
		"paging":   false,
		fixedHeader: true,
		dom: 'Bfrtip',
		columnDefs: [
			{
				targets: 1,
				className: 'noVis'
			}
		],
		"language": {
			"url": "//cdn.datatables.net/plug-ins/1.10.15/i18n/Spanish.json"
		},
		buttons: [
			{
				text: 'Columnas visibles',
				extend: 'colvis',
				columns: ':not(.noVis)',
				className: 'btnExport'
			},
			{ 
				extend: 'copyHtml5',
				text: 'Copiar al portapapeles',
				footer: true, 
				className: 'btnExport' 
			},
			{ 
				extend: 'excelHtml5',
				title: 'reporte_exogena',
				footer: true, 
				className: 'btnExport'
			},
			{ 
				extend: 'csvHtml5', 
				title: 'reporte_exogena',
				footer: true, 
				className: 'btnExport' 
			},
			{ 
				extend: 'pdfHtml5', 
				title: 'reporte_exogena',
				footer: true, 
				orientation: 'landscape', 
				pageSize: 'LEGAL', 
				className: 'btnExport' 
			},
			{
				extend: 'print',
				text: 'Imprimir',
				autoPrint: false,
				footer: true, 
				className: 'btnExport' 
			},
			{
				extend: 'refresh',
				text: 'Recargar', 
				className: 'btnExport' 
			}
		],
		"footerCallback": function ( row, data, start, end, display ) {
			var api = this.api(), data;

			var intVal = function ( i ) {
				return typeof i === 'string' ?
					i.replace(/[\$,]/g, '')*1 :
					typeof i === 'number' ?
						i : 0;
			};

			api.columns('.sum', { page: 'current'}).every( function () {
			  var sum = this
				.data()
				.reduce( function (a, b) {
					return intVal(a) + intVal(b);
				}, 0 );

			  this.footer().innerHTML = formatNumber.new(sum, "$");
			} );
		}
	} );
	
	$.fn.DataTable.ext.buttons.refresh = {
		text: 'Refresh',
		action: function () {
		  window.location.href = window.location.href;
		}
	};
} );


var formatNumber = {
	separador: ",",
	sepDecimal: '.',
	formatear:function (num){
		num +='';
		var splitStr = num.split('.');
		var splitLeft = splitStr[0];
		var splitRight = splitStr.length > 1 ? this.sepDecimal + splitStr[1] : '';
		var regx = /(\d+)(\d{3})/;
		while (regx.test(splitLeft)) {
			splitLeft = splitLeft.replace(regx, '$1' + this.separador + '$2');
		}
		return this.simbol + splitLeft +splitRight;
	},
	new:function(num, simbol){
		this.simbol = simbol ||'';
		return this.formatear(num);
	}
}
