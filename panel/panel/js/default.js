$(document).ready(function() {
    $.ajaxSetup({
      'beforeSend' : function(xhr) {
        try {
          xhr.overrideMimeType('text/html; charset=utf-8');
        } catch(e){}
      }
    });

    jQuery.fn.rand = function(min, max) {
      var argc = arguments.length;
      if (argc === 0) {
          min = 0;
          max = 2147483647;
      } else if (argc === 1) {
          throw new Error('Warning: rand() expects exactly 2 parameters, 1 given');
      }
      return Math.floor(Math.random() * (max - min + 1)) + min;
    };

    //Funciones de seleccion
    $("#selectAll").click(function() {
			var checked_status = this.checked;
      
      //Checkeamos
      $("input[name=listchecked]").each(function() {
				this.checked = checked_status;
			});
      
      //Escondemos/Mostramos opciones dependiendo de cuantas estén seleccionadas
      if(checked_status === false) {
        $("#BUTuno").hide(10);
        $("#BUTvarios").hide(10);
      } else {

        //Contamos cuantas están checkeadas
        var count = 0;
        $("input[name=listchecked]").each(function() {
  				if(this.checked==true) {
            count++;
          }
  			});

        if(count==1) {
          $("#BUTvarios").hide(10);
          $("#BUTuno").show(100);
        } else if (count > 1) {
          $("#BUTuno").hide(10);
          $("#BUTvarios").show(100);
        } else {
          $("#BUTuno").hide(10);
          $("#BUTvarios").hide(10);
        }
      }
			
		});
    
    $(".lista").click(function() {
      var count = $(":checkbox").filter(':checked').length;
      if(count==1) {
        $("#BUTvarios").hide(10);
        $("#BUTuno").show(100);
      } else if (count > 1) {
        $("#BUTuno").hide(10);
        $("#BUTvarios").show(100);
      } else {
        $("#BUTuno").hide(10);
        $("#BUTvarios").hide(10);
      }
    });
    
    //Busqueda
    $(".BUTfind").click(function() {
      var busby = "titular";
      var busval = $('#busval').val();
    
      if(busby!="" || busval!="") {
        $("#action").val("find");
        $("#field1").val(busby);
        $("#field2").val(busval);
        $("#MOusers").submit();
      }
    });
    
    //Uno
    $(".BUTedit").click(function() {
      var values = $('[name=listchecked]:checked').val();

      $("#action").val("edit");
      $("#values").val(values);
      $("#MOusers").submit();
    });
    
    //Uno
    $(".BUTup").click(function() {
      var values = $(this).attr("name");
      var familia = $(this).attr("alt");

      $("#action").val("up");
      $("#values").val(values);
      $("#familia").val(familia); 
      $("#MOusers").submit();
    });
    
    //Uno
    $(".BUTdown").click(function() {
      var values = $(this).attr("name");
      var familia = $(this).attr("alt");

      $("#action").val("down");
      $("#values").val(values);
      $("#familia").val(familia);      
      $("#MOusers").submit();
    });

    //Uno
    $(".BUTreset").click(function() {
      var values = $('[name=listchecked]:checked').val();
      var nombre = $('[name=listchecked]:checked').attr("title");
      var str = "ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz1234567890";
      var cad = "";
      var i = 0;
      var longitudContrasena = 12;
      
      for(i=0;i<longitudContrasena;i++) {
        var aleatorio = $(this).rand(0,str.length);
        cad = cad+str.substr(aleatorio,1);
      }
      
      alert("Esta es la contraseña asignada.");
      alert("USUARIO: \t\t"+nombre+"\nCONTRASEÑA: \t"+cad);
      
      cad = hex_sha1(cad);
      
      $("#action").val("reset");
      $("#values").val(values);
      $("#hexpass").val(cad);
      $("#MOusers").submit();
    });
    
    //Uno o Varios
    $(".BUTdelete").click(function() {
      if(confirm("Confirma la eliminaci&osacute;n de elementos?")) {
        var values = [];
        
        $('[name=listchecked]:checked').each(function() {
          values.push($(this).val());
        });

        $("#action").val("delete");
        $("#values").val(values);
        $("#MOusers").submit();
      }
    });
    
    //Uno o Varios
    $(".BUTlock").click(function() {
      var values = [];
      
      $('[name=listchecked]:checked').each(function() {
        values.push($(this).val());
      });

      $("#action").val("lock-unlock");
      $("#values").val(values);
      $("#MOusers").submit();
    });

    //***********************************
    //Llamadas a validación de formularios
    $('#usuarios').submit( function(e){
      e.preventDefault();
      validarUsuario(this);
    });

    //Validacion de usuarios
    function validarUsuario(form) { 

      var password = "";
      
      //Comprobamos el nombre para mostrar 
      if (!form.nombre.value) { 
        alert('Por favor, introduce nombre.');
        form.nombre.focus();
        return false; 
      }
      
      //Comprobamos si no es una modificación de datos y si no ha rellenado la contraseña
      if (form.modo.value != "mod" || (form.modo.value == "mod" && form.pass.value.length>0) ) 
      {
        if (form.user.value)
        {
          //Comprobamos que halla repetido las contraseñas correctamente
          if (form.rpass.value != form.pass.value) { 
            alert('Las contraseñas son diferentes.');
            form.rpass.value = "";
            form.rpass.focus(); 
            return false; 
          } else {
            //Encriptamos la contraseña
            form.passhidden.value = hex_sha1(form.pass.value);
          }
        }
      }
      //Enviamos
      form.submit();
      return true; 
    
    } //Fin funcion validar usuarios

});
function strrpos (haystack, needle, offset) {
    // Finds position of last occurrence of a string within another string  
    // 
    // version: 1109.2015
    // discuss at: http://phpjs.org/functions/strrpos    // +   original by: Kevin van Zonneveld (http://kevin.vanzonneveld.net)
    // +   bugfixed by: Onno Marsman
    // +   input by: saulius
    // +   bugfixed by: Brett Zamir (http://brett-zamir.me)
    // *     example 1: strrpos('Kevin van Zonneveld', 'e');    // *     returns 1: 16
    // *     example 2: strrpos('somepage.com', '.', false);
    // *     returns 2: 8
    // *     example 3: strrpos('baa', 'a', 3);
    // *     returns 3: false    // *     example 4: strrpos('baa', 'a', 2);
    // *     returns 4: 2
    var i = -1;
    if (offset) {
        i = (haystack + '').slice(offset).lastIndexOf(needle); // strrpos' offset indicates starting point of range till end,        // while lastIndexOf's optional 2nd argument indicates ending point of range from the beginning
        if (i !== -1) {
            i += offset;
        }
    } else {        i = (haystack + '').lastIndexOf(needle);
    }
    return i >= 0 ? i : false;
}

function substr (str, start, len) {
    // Returns part of a string  
    // 
    // version: 909.322
    // discuss at: http://phpjs.org/functions/substr
    // +     original by: Martijn Wieringa
    // +     bugfixed by: T.Wild
    // +      tweaked by: Onno Marsman
    // +      revised by: Theriault
    // +      improved by: Brett Zamir (http://brett-zamir.me)
    // %    note 1: Handles rare Unicode characters if 'unicode.semantics' ini (PHP6) is set to 'on'
    // *       example 1: substr('abcdef', 0, -1);
    // *       returns 1: 'abcde'
    // *       example 2: substr(2, 0, -6);
    // *       returns 2: false
    // *       example 3: ini_set('unicode.semantics',  'on');
    // *       example 3: substr('a\uD801\uDC00', 0, -1);
    // *       returns 3: 'a'
    // *       example 4: ini_set('unicode.semantics',  'on');
    // *       example 4: substr('a\uD801\uDC00', 0, 2);
    // *       returns 4: 'a\uD801\uDC00'
    // *       example 5: ini_set('unicode.semantics',  'on');
    // *       example 5: substr('a\uD801\uDC00', -1, 1);
    // *       returns 5: '\uD801\uDC00'
    // *       example 6: ini_set('unicode.semantics',  'on');
    // *       example 6: substr('a\uD801\uDC00z\uD801\uDC00', -3, 2);
    // *       returns 6: '\uD801\uDC00z'
    // *       example 7: ini_set('unicode.semantics',  'on');
    // *       example 7: substr('a\uD801\uDC00z\uD801\uDC00', -3, -1)
    // *       returns 7: '\uD801\uDC00z'
    // Add: (?) Use unicode.runtime_encoding (e.g., with string wrapped in "binary" or "Binary" class) to
    // allow access of binary (see file_get_contents()) by: charCodeAt(x) & 0xFF (see https://developer.mozilla.org/En/Using_XMLHttpRequest ) or require conversion first?
    var i = 0,
        allBMP = true,
        es = 0,
        el = 0,
        se = 0,
        ret = '';
    str += '';
    var end = str.length;

    // BEGIN REDUNDANT
    this.php_js = this.php_js || {};
    this.php_js.ini = this.php_js.ini || {};
    // END REDUNDANT
    switch ((this.php_js.ini['unicode.semantics'] && this.php_js.ini['unicode.semantics'].local_value.toLowerCase())) {
    case 'on':
        // Full-blown Unicode including non-Basic-Multilingual-Plane characters
        // strlen()
        for (i = 0; i < str.length; i++) {
            if (/[\uD800-\uDBFF]/.test(str.charAt(i)) && /[\uDC00-\uDFFF]/.test(str.charAt(i + 1))) {
                allBMP = false;
                break;
            }
        }

        if (!allBMP) {
            if (start < 0) {
                for (i = end - 1, es = (start += end); i >= es; i--) {
                    if (/[\uDC00-\uDFFF]/.test(str.charAt(i)) && /[\uD800-\uDBFF]/.test(str.charAt(i - 1))) {
                        start--;
                        es--;
                    }
                }
            } else {
                var surrogatePairs = /[\uD800-\uDBFF][\uDC00-\uDFFF]/g;
                while ((surrogatePairs.exec(str)) != null) {
                    var li = surrogatePairs.lastIndex;
                    if (li - 2 < start) {
                        start++;
                    } else {
                        break;
                    }
                }
            }

            if (start >= end || start < 0) {
                return false;
            }
            if (len < 0) {
                for (i = end - 1, el = (end += len); i >= el; i--) {
                    if (/[\uDC00-\uDFFF]/.test(str.charAt(i)) && /[\uD800-\uDBFF]/.test(str.charAt(i - 1))) {
                        end--;
                        el--;
                    }
                }
                if (start > end) {
                    return false;
                }
                return str.slice(start, end);
            } else {
                se = start + len;
                for (i = start; i < se; i++) {
                    ret += str.charAt(i);
                    if (/[\uD800-\uDBFF]/.test(str.charAt(i)) && /[\uDC00-\uDFFF]/.test(str.charAt(i + 1))) {
                        se++; // Go one further, since one of the "characters" is part of a surrogate pair
                    }
                }
                return ret;
            }
            break;
        }
        // Fall-through
    case 'off':
        // assumes there are no non-BMP characters;
        //    if there may be such characters, then it is best to turn it on (critical in true XHTML/XML)
    default:
        if (start < 0) {
            start += end;
        }
        end = typeof len === 'undefined' ? end : (len < 0 ? len + end : len + start);
        // PHP returns false if start does not fall within the string.
        // PHP returns false if the calculated end comes before the calculated start.
        // PHP returns an empty string if start and end are the same.
        // Otherwise, PHP returns the portion of the string from start to end.
        return start >= str.length || start < 0 || start > end ? !1 : str.slice(start, end);
    }
    return undefined; // Please Netbeans
}