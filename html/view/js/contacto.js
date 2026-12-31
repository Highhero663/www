const emisor=document.getElementById("emisor");
const asunto=document.getElementById("asunto");
const mensaje=document.getElementById("mensaje");
const form=document.querySelector("form");
const p=document.querySelector("p");
const campoVacio=document.getElementById("campoVacio");
form.addEventListener("submit",(e)=>{
if(!emisor.value.includes("@")|| !emisor.value.includes(".")){
e.preventDefault();
	p.style.display="block";
}
if(!emisor.value || !asunto.value || !mensaje.value){
e.preventDefault();
	campoVacio.style.display="block";
}
});
