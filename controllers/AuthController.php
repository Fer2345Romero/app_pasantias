<?php
// Incluir el modelo de usuario y la configuración
require_once __DIR__ . '/../models/Usuario.php';
require_once __DIR__ . '/../config/config.php';

class AuthController {

    private $usuarioModel;

    public function __construct() {
        $this->usuarioModel = new Usuario();
 
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    /**
     * Mostrar la vista del formulario de login.
     */
    public function login() {
        // La vista de login recibirá los parámetros de error si existen en la URL
        require_once __DIR__ . '/../views/auth/login.php';
    }

    /**
     * Procesa la solicitud POST del formulario de login.
     */
    public function doLogin() {
        // Obtener datos
        $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
        $password = $_POST['password'] ?? ''; // La contraseña solo se valida

        if (!$email || !$password) {
            // si faltan datos 
            header('Location: ' . BASE_URL . 'index.php?controller=Auth&action=login&error=' . urlencode('Por favor, ingrese email y contraseña.'));
            exit;
        }

        // 2. Verificar credenciales con el modelo
        $usuario = $this->usuarioModel->login($email, $password);

        if ($usuario) {
            // Credenciales válidas: Iniciar sesión y redirigir
            $_SESSION['user_id'] = $usuario['id'];
            $_SESSION['user_email'] = $usuario['email'];
            $_SESSION['user_rol'] = $usuario['rol'];

            // Redirección basada en el rol
            $this->redirectBasedOnRole($usuario['rol']);

        } else {
            //  si credenciales son inválidas: Redirigir al login con mensaje de error
            header('Location: ' . BASE_URL . 'index.php?controller=Auth&action=login&error=' . urlencode('Credenciales incorrectas.'));
            exit;
        }
    }

    /**
     * Redirige al dashboard apropiado según el rol.
     * @param string $rol
     */
    private function redirectBasedOnRole(string $rol) {
        switch ($rol) {
            case 'admin':
                header('Location: ' . BASE_URL . 'index.php?controller=Admin&action=dashboard');
                break;
            case 'empresa':
                header('Location: ' . BASE_URL . 'index.php?controller=Empresa&action=dashboard');
                break;
            case 'aspirante':
                header('Location: ' . BASE_URL . 'index.php?controller=Aspirante&action=dashboard');
                break;
            default:
                // Redirigir a una página de error o al login si el rol no es válido
                header('Location: ' . BASE_URL . 'index.php?controller=Auth&action=login&error=' . urlencode('Rol de usuario no reconocido.'));
                break;
        }
        exit;
    }

    // Método para cerrar sesión (logout)
    public function logout() {
        session_destroy();
        header('Location: ' . BASE_URL . 'index.php'); // Redirigir a la página principal
        exit;
    }
}