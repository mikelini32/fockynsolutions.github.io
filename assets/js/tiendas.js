document.addEventListener("click", function(e){

    let btnEstado = e.target.closest(".btn");
    let btnDelete = e.target.closest(".delete-btn");

    if(btnEstado){

        let id = btnEstado.dataset.id;

        fetch('cambiar_estado_tienda.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/x-www-form-urlencoded'},
            body: 'id=' + encodeURIComponent(id)
        })
        .then(res => res.text())
        .then(data => {

            let estado = document.getElementById('estado-' + id);

            if(estado){
                estado.innerText = data.trim();
                estado.className = data.trim();
            }

        });

    }

    if(btnDelete){

        let id = btnDelete.dataset.id;

        if(!confirm("¿Eliminar tienda?")) return;

        fetch('eliminar_tienda.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/x-www-form-urlencoded'},
            body: 'id=' + encodeURIComponent(id)
        })
        .then(res => res.text())
        .then(data => {

            if(data.trim() === "ok"){
                location.reload();
            } else {
                alert("Error: " + data);
            }

        });

    }

});