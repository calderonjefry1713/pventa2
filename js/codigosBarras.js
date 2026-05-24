$("#makecodigo").numeric({ decimal: false, negative: false });
$("#inpCode").numeric({ decimal: false, negative: false });


$( document ).ready(function(){





  $('body').on('click', '.makecodebar', function () {
    var codigo = $("#makecodigo").val();
    $("#barcodeimg").html("<img src = '"+base_url+"codbarras/makeBarCode/"+codigo+"'  />");
  });



  $("body").on('click', '#impCodigos', function () {
    var url= base_url + 'codbarras/imprimirCodigos';
     window.open(url,"codigos","");
  });


  $(document).keydown(function(event) {
    if(event.which == 114) { //F3 - [click] buscar
      buscar();
      return false;
    }
  });


  $("body").on('click', '#addCode', function () {
    var codigo = $("#inpCode").val();
    addCodigo(codigo);
    $("#inpCode").val('');
    return false;
  });

}); // fin ready

$("body").on('click', '.addCar', function () {
  var code=$(this).data("code");
  addCodigo(code);
  $("#Modal").modal("hide");
  return false;
});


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
    },
    error: function (data) {
      alerta('Error interno x5', data['responseText'], '');
    }
  });
  return false;
}


function addCodigo(codigo) {
  if(codigo==""){
    alertaMini("Atención","Debe ingresar un código","");
    return false;
  }

  $.ajax({
    url: base_url + 'codbarras/AddCodeTemporal',
    data: {codigo:codigo},
    type: 'POST',
    dataType: 'json',
    success: function (respuesta) {
      if(respuesta.status =="0"){
        alerta("Atención","No se ha encontrado el código especificado en el inventario","");
      }
      else if(respuesta.status == "1"){
        $('#tbCodigos tr:last').after("<tr id='codigo"+respuesta.idCodigoTemporal+"'>"+
        "<td><i class=\"fa fa-barcode\" aria-hidden=\"true\"></i></td>"+
        "<td>"+respuesta['codigo']+"</td>"+
        "<td>"+respuesta['descripcion']+"</td>"+
        "<td><center><button class=\"btn btn-xs btn-danger delCodigoTemporal\" data-id=\""+respuesta.idCodigoTemporal+"\"><i class=\"fa fa-times-circle\"></i></button></center></td>"+
        "</tr>");
        $("#inpCode").val('');
      }
    },
    error: function (data) {
      alerta('Error interno', data['responseText'], '');
    }
  });
}




$('body').on('click', '.delCodigoTemporal', function () {
  var  idCodigoTemporal=$(this).data("id");
  var mifila = $(this).closest('tr');
  mifila.remove();
  $.ajax({
    url: base_url + 'codbarras/delCodigoTemporal',
    data: {idCodigoTemporal:idCodigoTemporal},
    type: 'POST',
    success: function (html) {
    },
    error: function (data) {
      alerta('Error interno', data['responseText'], '');
    }
  });
  return false;
});
