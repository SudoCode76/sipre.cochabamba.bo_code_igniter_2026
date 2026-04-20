/* valida la longitud de texto escrito en un textarea*/


function countChars(obj,long, ident){
    var maxLength = long;
    var strLength = obj.value.length;
    var charRemain = (maxLength - strLength);
    
    if(charRemain < 0){
        document.getElementById(ident).innerHTML = '<span style="color: red;">Usted esta excediendo el limite de '+maxLength+' characteres</span>';
    }else{
        document.getElementById(ident).innerHTML = charRemain+' caracteres restantes';
    }
}


/* validar campos con letras numeros y espacios en blanco*/
function check(e) {
    tecla = (document.all) ? e.keyCode : e.which;

    //Tecla de retroceso para borrar, siempre la permite
    if (tecla == 8) {
        return true;
    }

    // Patron de entrada, en este caso solo acepta numeros y letras
    patron = /^[a-zA-Z0-9,.!? ]*$/;
    tecla_final = String.fromCharCode(tecla);
    return patron.test(tecla_final);
}


function iniciarMap(){
    var coord = {lat:-34.5956145 ,lng: -58.4431949};
    var map = new google.maps.Map(document.getElementById('map'),{
      zoom: 10,
      center: coord
    });
    var marker = new google.maps.Marker({
      position: coord,
      map: map
    });
}

//