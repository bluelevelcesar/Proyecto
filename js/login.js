(function() {

    const form = document.getElementById('loginForm');
    const emailInput = document.getElementById('emailUsuario');
    const passwordInput = document.getElementById('password');
    const messageContainer = document.getElementById('messageContainer');
    const toggleBtn = document.getElementById('togglePasswordBtn');

    toggleBtn.addEventListener('click', () => {
        const visible = passwordInput.type === 'password';
        passwordInput.type = visible ? 'text' : 'password';

        document.getElementById('toggleIcon').className =
            visible ? 'far fa-eye' : 'far fa-eye-slash';
    });

    function showMsg(text, isError) {
        messageContainer.innerHTML =
            `<div class="message-area ${isError ? 'error-message' : 'success-message'}">${text}</div>`;
    }

    function isValid() {
        if (!emailInput.value.trim()) {
            showMsg('Ingresa usuario o correo.', true);
            return false;
        }

        if (passwordInput.value.length < 4) {
            showMsg('Contraseña muy corta.', true);
            return false;
        }

        return true;
    }

    form.addEventListener('submit', async (e) => {

        e.preventDefault();

        if (!isValid()) return;

        showMsg('Verificando credenciales...', false);

        try {

            const formData = new FormData(form);

            const response = await fetch('../funciones/login.php', {
                method: 'POST',
                body: formData
            });

            const result = await response.json();

            console.log(result);

            if (!result.success) {
                showMsg(result.msg, true);
                return;
            }

            if (result.rol === 'admin') {

                showMsg('Bienvenido Admin', false);

                setTimeout(() => {
                    window.location.href = "admin.php";
                }, 1000);

            } else if (result.rol === 'cliente') {

                showMsg('Bienvenido Cliente', false);

                setTimeout(() => {
                    window.location.href = "../html1.php";
                }, 1000);

            } else if (result.rol === 'tecnico') {

                showMsg('Bienvenido Técnico', false);

                setTimeout(() => {
                    window.location.href = "../html2.php";
                }, 1000);

            } else {

                showMsg('Rol no reconocido', true);
            }

        } catch (error) {

            console.error(error);
            showMsg('Error de conexión con el servidor', true);
        }

    });

})();