let boton = document.getElementById("RegistroC");
let formato = document.querySelector(".Form");
let cerrar = document.getElementById("cerrar")

boton.addEventListener("click", function(e) {
e.preventDefault();
  formato.classList.toggle("activo")  
})
cerrar.addEventListener("click", function(){

  formato.classList.toggle("activo");
})
