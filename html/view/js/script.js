const h2=document.querySelectorAll("h2");
document.addEventListener("DOMContentLoaded",()=>{
    cargarOpciones();
});
function cargarOpciones(){
    let conf=false;
    h2.forEach((h2)=>{
        const h2text=h2.textContent;
        const h2SinEspacios=h2.textContent.replace(" ","-");
        const selectHeader=document.getElementById("selectHeader");
        if(!conf){
            selectHeader.innerHTML+=`<li><a href=".">${h2text}</a></li>`;
            conf=true;
        }else{
        selectHeader.innerHTML+=`<li><a href="#${h2SinEspacios}">${h2text}</a></li>`;
        }
    });
}
