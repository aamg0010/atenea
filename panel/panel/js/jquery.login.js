$(document).ready(function() {
    $.ajaxSetup({
      'beforeSend' : function(xhr) {
        try {
          xhr.overrideMimeType('text/html; charset=iso-8859-1');
        } catch(e){}
      }
    });

    //Ponemos el foco en el login
    $("#user").focus();

    $("#loginval").click(function () {
      //Ocultamos la capa de errores
      $('.errors').hide();

      //Cargamos la imagen precedente a los errores
      var imgerror = "<img src='images/deny.png' alt='denegado' title='Acceso denegado' />";
      var aleatorio = Math.round(Math.random()*10000000);

      //Recuperamos variables
      var user = $("#user").val();
      if (user == "") {
        $(".errors").html(imgerror+"Tienes que escribir un nombre de usuario.");
        $(".errors").show();
        $("#user").focus();
        return false;
      }

      var pass = $("#pass").val();
      if (pass == "") {
        $(".errors").html(imgerror+"Tienes que escribir una contrase&ntilde;a.");
        $(".errors").show();
        $("#pass").focus();
        return false;
      } else {
        pass = hex_sha1(pass);
      }

      $.ajax({
          type: "POST",
          url: "inc/login.php",
          data: "action=login&user="+user+"&pass="+pass+"&aleatorio="+aleatorio,
          success: function (data) {
            if(data=="1") {
              //Usuario invalido
              $(".errors").html(imgerror+"El usuario no existe.");
              $(".errors").show();
              $("#user").focus();
            }
            if(data=="2") {
              //Contraseña invalida
              $(".errors").html(imgerror+"Contrase&ntilde;a no v&aacute;lida.");
              $(".errors").show();
              $("#pass").focus();
            }
            if(data=="3") {
              //Contraseña invalida
              $(".errors").html(imgerror+"La cuenta est&aacute; deshabilitada.");
              $(".errors").show();
            }
            if(data=="0") {
              //Todo OK
              document.location.reload();
            }
          }
      });
  });


});