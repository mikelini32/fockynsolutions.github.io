document.addEventListener("DOMContentLoaded", function(){

    document.querySelectorAll('.btn').forEach(btn => {

        btn.addEventListener('click', function(){

            let id = this.dataset.id;

            fetch('../admin/cambiar_estado.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                body: 'id=' + encodeURIComponent(id)
            })
            .then(res => res.text())
            .then(data => {

                let estado = document.getElementById('estado-' + id);

                let nuevo = data.trim();

                estado.innerText = nuevo;
                estado.className = "estado " + nuevo;

            });

        });

    });


    document.querySelectorAll('.delete-btn').forEach(btn => {

        btn.addEventListener('click', function(){

            let id = this.dataset.id;

            if(!confirm("¿Seguro que quieres eliminar esta web?")) return;

            fetch('../admin/eliminar_web.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                body: 'id=' + encodeURIComponent(id)
            })
            .then(res => res.text())
            .then(data => {

                if(data.trim() == "ok"){
                    location.reload();
                } else {
                    alert("Error al eliminar: " + data);
                }

            });

        });

    });

});