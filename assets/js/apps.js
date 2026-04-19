document.addEventListener("click", function(e){

    let btnEstado = e.target.closest(".btn");
    let btnDelete = e.target.closest(".delete-btn");

    if(btnEstado){

        let id = btnEstado.dataset.id;

        fetch('cambiar_estado_app.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/x-www-form-urlencoded'},
            body: 'id=' + encodeURIComponent(id)
        })
        .then(res => res.text())
        .then(data => {

            let estado = document.getElementById('estado-' + id);

            if(estado){
                let nuevo = data.trim();
                estado.innerText = nuevo;
                estado.className = nuevo;
            }

        });

    }

    if(btnDelete){

        let id = btnDelete.dataset.id;

        if(!confirm("¿Eliminar app?")) return;

        fetch('eliminar_app.php', {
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