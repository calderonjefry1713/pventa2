
$( document ).ready(function(){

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

$('body').on('click', '.validarItem', function () {
  var  idDetalleTraspaso=$(this).data("id");
  $(".validarItem"+idDetalleTraspaso).html("<span class=\"label label-success\"><i class=\"fa fa-check-circle\"></i> Validado</span>");
  $.ajax({
    url: base_url + 'traspasos/validarItem',
    data: {idDetalleTraspaso:idDetalleTraspaso},
    type: 'POST',
    success: function (html) {
      //$(".modal-body-lg").html("<pre>"+html+"</pre>");
    },
    error: function (data) {
      alerta('Error interno', data['responseText'], '');
    }
  });
  return false;
});

$('body').on('click', '.validaTodo', function () {
  var  idTraspaso=$(this).data("idt");
  $(".tdValidaTraspaso").html("<span class=\"label label-success\"><i class=\"fa fa-check-circle\"></i> Validado</span>");
  $.ajax({
    url: base_url + 'traspasos/validaTraspaso',
    data: {idTraspaso:idTraspaso},
    type: 'POST',
    error: function (data) {
      alerta('Error interno', data['responseText'], '');
    }
  });
  return false;
});







// *********************************************
// funciones
// *********************************************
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
