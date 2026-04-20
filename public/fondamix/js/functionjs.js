function calcular_edad(fecha_nacimiento, datoreq){
  var fecha=fecha_nacimiento;
        // Si la fecha es correcta, calculamos la edad

        var values = fecha.split("-");
        var dia = values[2];
        var mes = values[1];
        var ano = values[0];

        // cogemos los valores actuales
        var fecha_hoy = new Date();
        var ahora_ano = fecha_hoy.getYear();
        var ahora_mes = fecha_hoy.getMonth() + 1;
        var ahora_dia = fecha_hoy.getDate();

        // realizamos el calculo
        var edad = (ahora_ano + 1900) - ano;
        if (ahora_mes < mes) {
            edad--;
        }
        if ((mes == ahora_mes) && (ahora_dia < dia)) {
            edad--;
        }
        if (edad > 1900) {
            edad -= 1900;
        }

        // calculamos los meses
        var meses = 0;

        if (ahora_mes > mes && dia > ahora_dia)
            meses = ahora_mes - mes - 1;
        else if (ahora_mes > mes)
            meses = ahora_mes - mes;
        if (ahora_mes < mes && dia < ahora_dia)
            meses = 12 - (mes - ahora_mes);
        else if (ahora_mes < mes)
            meses = 12 - (mes - ahora_mes + 1);
        if (ahora_mes == mes && dia > ahora_dia)
            meses = 11;

        // calculamos los dias
        var dias = 0;
        if (ahora_dia > dia)
            dias = ahora_dia - dia;
        if (ahora_dia < dia) {
            ultimoDiaMes = new Date(ahora_ano, ahora_mes - 1, 0);
            dias = ultimoDiaMes.getDate() - (dia - ahora_dia);
        }

        var anios_edad=edad;
        var meses_edad= meses ;
        var dias_edad= dias ;


        if(datoreq=="anios"){return anios_edad;}
        else {return meses_edad;}
    
}


/*generacion dinamica de combo select*/
/*function generar_combo(id_hosp_receptor, id_combo , nro_combo, name)
{
    // borrar combo anterior
    
           $("'#"+id_combo+"'").remove();
           var sel=document.createElement("select");
           sel.setAttribute("name", "referencia["+name+"]");
           sel.setAttribute("id", "+id_combo+);
           sel.setAttribute("style", "font-size:10px");
             $("'#"+combo_+nro_combo+"'").append(sel);

               $("'#"+persona_contactada+"'").remove();
           var sel1=document.createElement("select");
           sel1.setAttribute("name", "referencia[persona_contactada]");
           sel1.setAttribute("id", "persona_contactada");
           sel1.setAttribute("style", "font-size:10px");
                 $("'#"+combo_1+"'").append(sel1);

                 $("'#"+cargo_usuario_receptora+"'").remove();
           var sel2=document.createElement("select");
           sel2.setAttribute("name", "referencia[cargo_usuario_receptora]");
           sel2.setAttribute("id", "cargo_usuario_receptora");
           sel2.setAttribute("style", "font-size:10px");
             $("'#"+combo_2+"'").append(sel2);
          
            var option=document.createElement("option");
            option.setAttribute("value", "");
            option.setAttribute("label", "SELECCIONAR");
             var option1=document.createElement("option");
            option1.setAttribute("value", "");
            option1.setAttribute("label", "SELECCIONAR");
             var option2=document.createElement("option");
            option2.setAttribute("value", "");
            option2.setAttribute("label", "SELECCIONAR");

            usuario_receptor.append(option); 
            persona_contactada.append(option1); 
            cargo_usuario_receptora.append(option2);             
        }
        else{
            for(var i=0; i< data.length; i++)
                {
                  var miOption=document.createElement("option");
                  var miOption1=document.createElement("option");
                  var miOption2=document.createElement("option");
         
                    // Añadimos las propiedades value y label
                    miOption.setAttribute("value",data[i].cod_personal);
                    miOption.setAttribute("label",data[i].nombre_completo_personal);

                    miOption1.setAttribute("value",data[i].cod_personal);
                    miOption1.setAttribute("label",data[i].nombre_completo_personal);

                    miOption2.setAttribute("value",data[i].cod_personal);
                    miOption2.setAttribute("label",data[i].nombre_completo_personal);
                    // Añadimos el option al select
                    usuario_receptor.appendChild(miOption);
                    persona_contactada.appendChild(miOption1);
                    cargo_usuario_receptora.appendChild(miOption2);

                }
           }

}*/