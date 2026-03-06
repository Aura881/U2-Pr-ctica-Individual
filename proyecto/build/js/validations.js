function validar(){

let nombre = document.getElementById("nombre").value;

let regex = /^[a-zA-Z\s]{3,30}$/;

if(!regex.test(nombre)){
alert("Nombre invalido");
return false;
}

return true;

}