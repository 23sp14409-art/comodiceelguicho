
function validarProducto(){
    let nombre = document.forms["formProd"]["nombre"].value;
    if(nombre==""){
        alert("Nombre obligatorio");
        return false;
    }
}
