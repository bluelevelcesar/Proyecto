<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recuperar Contraseña</title>

    <style>
        body{
            font-family: Arial, sans-serif;
            background:#0f172a;
            display:flex;
            justify-content:center;
            align-items:center;
            height:100vh;
            margin:0;
        }

        .card{
            background:#fff;
            padding:30px;
            border-radius:15px;
            width:350px;
            box-shadow:0 10px 25px rgba(0,0,0,.3);
        }

        h2{
            text-align:center;
            margin-bottom:20px;
        }

        input{
            width:100%;
            padding:12px;
            margin-bottom:15px;
            border:1px solid #ccc;
            border-radius:8px;
            box-sizing:border-box;
        }

        button{
            width:100%;
            padding:12px;
            border:none;
            background:#1b4f6e;
            color:white;
            border-radius:8px;
            cursor:pointer;
            font-size:16px;
        }

        button:hover{
            background:#163d56;
        }

        .mensaje{
            margin-top:15px;
            text-align:center;
            font-weight:bold;
        }

        .success{
            color:green;
        }

        .error{
            color:red;
        }
    </style>
</head>
<body>

<div class="card">
    <h2>Recuperar Contraseña</h2>

    <form id="formRecuperar">
        <input 
            type="email" 
            name="email" 
            id="email"
            placeholder="Ingresa tu correo"
            required
        >

        <button type="submit">
            Enviar enlace
        </button>
    </form>

    <div id="mensaje" class="mensaje"></div>
</div>

<script>
const form = document.getElementById('formRecuperar');
const mensaje = document.getElementById('mensaje');

function mostrarMensaje(texto, tipo){
    mensaje.innerHTML = texto;
    mensaje.className = "mensaje " + tipo;
}

form.addEventListener('submit', async (e) => {

    e.preventDefault();

    const email = document.getElementById('email').value;

    try {

        const response = await fetch('../funciones/enviar_recuperacion.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded'
            },
            body: 'email=' + encodeURIComponent(email)
        });

        const result = (await response.text()).trim();

        console.log(result);

        if(result === 'enviado'){

            mostrarMensaje(
                '✅ Se envió el enlace de recuperación',
                'success'
            );

            form.reset();

        }else if(result === 'no_encontrado'){

            mostrarMensaje(
                '❌ No existe una cuenta con ese correo',
                'error'
            );

        }else{

            mostrarMensaje(
                '❌ ' + result,
                'error'
            );

        }

    } catch(error){

        console.error(error);

        mostrarMensaje(
            '❌ Error de conexión con el servidor',
            'error'
        );
    }

});
</script>

</body>
</html>