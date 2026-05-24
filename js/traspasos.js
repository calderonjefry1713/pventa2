
$( document ).ready(function(){

  //campos numericos
  $("#codigo").numeric({ decimal: false, negative: false });
  $("#cantidad").numeric({ decimalPlaces: 3, negative: false });

  $(document).keydown(function(event) {
    if(event.which == 113) { //F2 - [Focus] cantidad
      $("#cantidad").val("");
      $("#cantidad").focus();
      return false;
    }
    if(event.which == 114) { //F3 - [click] buscar
      buscar();
      return false;
    }
  });

  $("body").on('click', '.addCar', function () {
    var code=$(this).data("code");
    $("#codigo").val(code);
    $("#Modal").modal("hide");
    // ----
    var codigo = $("#codigo").val();
    var cantidad = $("#cantidad").val();
    addProducto(codigo,cantidad);
    $("#cantidad").val(1);
    return false;
  });

  $("body").on('click', '#enviarTraspaso', function () {
    var idSucursal = $("#idSucursal").val();
    $(this).addClass('hidden');
    if(idSucursal == undefined)
    {
      alertaMini("<i class=\"fa fa-exclamation-circle\"></i> Atención","<center>Debe selecionar una sucursal destino.<center>","");
      $(this).removeClass('hidden');
      return false;
    }
    $.ajax({
      url: base_url + 'traspasos/traspasar',
      dataType: 'json',
      data: {
        idTraspaso:idTraspaso,
        idSucursal:idSucursal
      },
      type: 'POST',
      success: function (resultado) {
        if(resultado['xstatus'] == 0)
        {
          alertaMini("<i class=\"fa fa-exclamation-circle\"></i> Atención","<center>Hubo un error al recibir los datos, verifique la información e intentelo de nuevo.<center>","");
          $(this).removeClass('hidden');
          return false;
        }
        if(resultado['xstatus'] == 1)
        {
          alertaMini("<i class=\"fa fa-exclamation-circle\"></i> Atención","<center>Debe tener por lo menos un elemento del inventario para el traspaso.<center>","");
          $(this).removeClass('hidden');
          return false;
        }
        if(resultado['xstatus'] == 2)
        {
          location.reload();
        }
      },
      error: function (data) {
        alerta('Error interno x5', data['responseText'], '');
      }
    });
    return false;
  });

  $('body').on('click', '.detalleTraspaso', function () {
    var  idTraspaso=$(this).data("idt");
    $.ajax({
      url: base_url + 'traspasos/detalleTraspaso',
      data: {idTraspaso:idTraspaso},
      type: 'POST',
      success: function (html) {
        $(".modal-header-lg").html('<span class="text-right" style="font-size:17px"><i class="fa fa-eye fa-lg" aria-hidden="true"></i> Detalle de traspaso</span><button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true"><font color="#FF0000"><i class="fa fa-times" aria-hidden="true"></i></font></span></button><br>');
        $(".modal-body-lg").html(html);
        $(".modal-footer-lg").html("");
        $("#ModalLG").modal("show");
      },
      error: function (data) {
        alerta('Error interno', data['responseText'], '');
      }
    });
    return false;
  });

}); // fin ready


function buscar(){
  $(".modal-header").html('<span class="text-right" style="font-size:17px"><i class="fa fa-binoculars" aria-hidden="true"></i> Buscar Producto</span><button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true"><font color="#FF0000"><i class="fa fa-times" aria-hidden="true"></i></font></span></button><br>');
  $(".modal-body").html("<center><i class=\"fa fa-spinner fa-spin fa-5x fa-fw\"></i></center>");
  $(".modal-footer").html("");
  $("#Modal").modal("show");
  $.ajax({
    url: base_url + 'pventa/buscarpr',
    data: {},
    type: 'POST',
    success: function (msg) {
      $(".modal-body").html(msg);
      callDatatableBuscar();
    },
    error: function (data) {
      alerta('Error interno x5', data['responseText'], '');
    }
  });
  return false;
}

/* ********************************************************
detecta nuvo registro ya existente
********************************************************* */
$.fn.delayPasteKeyUp = function(fn, ms)
{
  var timer = 0;
  $(this).on("propertychange input", function()
  {
    clearTimeout(timer);
    timer = setTimeout(fn, ms);
  });
};

$("#codigo").delayPasteKeyUp(function(){
  // ----
  var codigo = $("#codigo").val();
  var cantidad = $("#cantidad").val();
  addProducto(codigo,cantidad);
  $("#cantidad").val(1);
}, 100);


$(document).on('click', '.delTrapasoItem', function (event) {
  event.preventDefault();
  var mifila = $(this).closest('tr');
  var idItemTraspaso = $(this).data('id');
  $.ajax({
    url: base_url + 'traspasos/eliminarItemTraspaso',
    data: {idItemTraspaso:idItemTraspaso},
    type: 'POST',
    success: function (resultado) {
      mifila.remove();
    },
    error: function (data) {
      alerta('Error interno', data['responseText'], '');
    }
  });
});









// ****************************************************************
// funciones
// ****************************************************************
function addProducto(codigo,cantidad) {
  // var codigo = $("#codigo").val();
  // var cantidad = $("#cantidad").val();
  if(codigo.length>3){
    $.ajax({
      //async:false,
      url: base_url + 'traspasos/addItemToTraspaso',
      dataType: 'json',
      data: {
        idTraspaso : idTraspaso,
        codigo: codigo,
        cantidad: cantidad
      },
      type: 'POST',
      success: function (resultado) {
        if(resultado['xstatus']==0)
        {
          return false;
        }
        $("#codigo").val('');
        if(resultado['xstatus']==1)
        {
          alerta("<i class=\"fa fa-exclamation-circle\"></i> Atención","<center>No se cuenta con el suficiente inventario de este producto para este traspaso.<br>Su cantidad en inventario de este producto es <b>"+resultado['cantidad']+"<b><center>","");
          return false;
        }

        if(resultado['reemplazar']==1)
        {
          $(".detalleItem"+resultado['idDetalleTraspaso']).remove();
        }

        $('#tbtraspaso tr:last').after("<tr class='detalleItem"+resultado['idDetalleTraspaso']+"'>"
        +"<td>"+resultado['codigo']+"</td>"
        +"<td>"+resultado['descripcion']+"</td>"
        +"<td>"+resultado['cantidad']+"</td>"
        +"<td><center><button class='btn btn-xs btn-danger delTrapasoItem' data-id='"+resultado['idDetalleTraspaso']+"'><i class='fa fa-times-circle'></i></button></center></td>"
        +"</tr>");

      }, // Fin success
      error: function (data) {
        alerta('Error interno x1', data['responseText'], '');
      }
    }); // fin de ajax
  } // fin de if(codigo.length>12)
} // fin addProducto()




function miAlerta(tipo,titulo,mensaje) {
  var msj='<div class="alert alert-'+tipo+' alert-dismissible" role="alert">'+
  '<button type="button" class="close pull-right" data-dismiss="alert" aria-label="Close"><i class="fa fa-times fa-lg" aria-hidden="true"></i></button>'+
  '<strong>'+titulo+' </strong>'+mensaje+'.'+
  '</div>';
  return msj;
}



function esconderAlerta(){
  setTimeout(function() {
    $("#msj").fadeOut(1500);
  },1500);
  setTimeout(function() {
    $("#msj").html("");
    $("#msj").fadeIn(1);
  },3000);
}





function miFormato(nStr) {
  nStr += '';
  x = nStr.split('.');
  x1 = x[0];
  x2 = x.length > 1 ? ',' + x[1] : '';
  var rgx = /(\d+)(\d{3})/;
  while (rgx.test(x1)) {
    x1 = x1.replace(rgx, '$1' + '.' + '$2');
  }
  return x1;
  // return x1 + x2;
}


/* ********************************************************
DataTable
********************************************************* */
function callDatatableBuscar() {
  var table = $('#tbBuscar').DataTable( {

    language: {
      processing: "<i class='fa fa-spinner fa-5x fa-spin fa-fw' aria-hidden='true'></i>",
      search: "<i class='fa fa-search' aria-hidden='true'></i>",
      lengthMenu:     "Mostrando _MENU_ productos",
      info:           "Mostrando del _START_ al _END_ de _TOTAL_ productos",
      infoEmpty:      "Mostrando 0 al 0 de 0 coincidencias",
      infoFiltered: "(filtrado de un total de _MAX_ elementos)",
      infoPostFix: "",
      loadingRecords: "<i class='fa fa-spinner fa-5x fa-spin fa-fw' aria-hidden='true'></i>",
      zeroRecords: "No se encontraron coincidencias",
      emptyTable: "No hay datos para mostrar",
      paginate: {
        first: "<i class='fa fa-fast-backward' aria-hidden='true'></i>",
        previous: "<i class='fa fa-backward' aria-hidden='true'></i>",
        next: "<i class='fa fa-forward' aria-hidden='true'></i>",
        last: "<i class='fa fa-fast-forward' aria-hidden='true'></i>"
      }
      //,
      //aria: {
      //    sortAscending: ": activate to sort column ascending",
      //    sortDescending: ": activate to sort column descending"
      //}
    },
    lengthMenu: [
      [ 5 ],
      [ '5' ]
    ],
    columnDefs:[
      { orderable: false, targets: [0] },{ orderable: false, targets: [3] }
    ],
    order:[
      [ 1, 'asc' ]
    ]
  } );

}
