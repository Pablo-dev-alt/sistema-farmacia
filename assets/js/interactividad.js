document.getElementById("buscar").addEventListener("keyup", function() {
    let filtro = this.value.toLowerCase();

    document.querySelectorAll(".producto").forEach(p => {
        p.style.display = p.textContent.toLowerCase().includes(filtro) 
            ? "block" 
            : "none";
    });
});