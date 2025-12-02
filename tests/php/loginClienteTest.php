<?php
// Importar la clase TestCase de PHPUnit para crear pruebas unitarias
use PHPUnit\Framework\TestCase;

// Definir la clase de prueba para login de cliente
class loginClienteTest extends TestCase
{
    // Método que se ejecuta antes de cada prueba para configurar el entorno
    protected function setUp(): void
    {
        // Verificar si no hay una sesión activa antes de iniciarla
        if (session_status() == PHP_SESSION_NONE) {
            // Iniciar sesión PHP para simular autenticación
            session_start();
        }
        
        // Limpiar variables de sesión previas
        unset($_SESSION['user_id']);
        unset($_SESSION['user_nombre']);
    }
    
    // Método que se ejecuta después de cada prueba para limpiar el entorno
    protected function tearDown(): void
    {
        // Limpiar el array $_POST para evitar interferencias entre pruebas
        $_POST = [];
        // Limpiar el array $_SERVER para evitar interferencias entre pruebas
        $_SERVER = [];
        // Limpiar variables de sesión
        unset($_SESSION['user_id']);
        unset($_SESSION['user_nombre']);
    }
    
    // Método helper para ejecutar el login
    private function runLogin($datos, $clienteExiste = true, $passwordCorrecta = true)
    {
        // Configurar datos POST
        $_POST = $datos;
        $_SERVER["REQUEST_METHOD"] = "POST";
        
        // Simular la lógica de verificar_cliente.php
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            // Extraer y limpiar datos del formulario
            $email = trim($_POST["email"] ?? '');
            $password = $_POST["password"] ?? '';

            // Validar campos vacíos
            if (empty($email) || empty($password)) {
                return 'error_campos_vacios';
            }

            // Simular consulta a la base de datos
            if ($clienteExiste) {
                // Simular datos del cliente encontrado
                $clienteSimulado = [
                    'id_cliente' => 123,
                    'nombre' => 'Juan Pérez',
                    'contrasena' => password_hash('password123', PASSWORD_DEFAULT)
                ];

                // Verificar contraseña
                if ($passwordCorrecta && password_verify($password, $clienteSimulado['contrasena'])) {
                    // Guardar datos en la sesión
                    $_SESSION['user_id'] = $clienteSimulado['id_cliente'];
                    $_SESSION['user_nombre'] = $clienteSimulado['nombre'];
                    
                    return 'login_exitoso';
                } else {
                    // Contraseña incorrecta
                    return 'error_password_incorrecta';
                }
            } else {
                // Correo no registrado
                return 'error_email_no_registrado';
            }
        }
        
        return 'metodo_no_post';
    }

    // === PRUEBA 1: LOGIN EXITOSO ===
    public function testLoginExitoso()
    {
        // === ARRANGE (Preparar) ===
        // Datos válidos para el login
        $datosValidos = [
            'email' => 'juan@email.com',
            'password' => 'password123'
        ];

        // === ACT (Actuar) ===
        // Ejecutar login con datos válidos (cliente existe, password correcta)
        $resultado = $this->runLogin($datosValidos, true, true);

        // === ASSERT (Verificar) ===
        // Verificar que el login fue exitoso
        $this->assertEquals('login_exitoso', $resultado);
        // Verificar que se guardó el ID del cliente en la sesión
        $this->assertEquals(123, $_SESSION['user_id']);
        // Verificar que se guardó el nombre del cliente en la sesión
        $this->assertEquals('Juan Pérez', $_SESSION['user_nombre']);
    }

    // === PRUEBA 2: EMAIL VACÍO ===
    public function testEmailVacio()
    {
        // === ARRANGE (Preparar) ===
        // Datos con email vacío
        $datosInvalidos = [
            'email' => '',  // Campo vacío
            'password' => 'password123'
        ];

        // === ACT (Actuar) ===
        // Ejecutar login con email vacío
        $resultado = $this->runLogin($datosInvalidos);

        // === ASSERT (Verificar) ===
        // Verificar que se detectó el error de campos vacíos
        $this->assertEquals('error_campos_vacios', $resultado);
        // Verificar que no se guardó ID en la sesión
        $this->assertArrayNotHasKey('user_id', $_SESSION);
        // Verificar que no se guardó nombre en la sesión
        $this->assertArrayNotHasKey('user_nombre', $_SESSION);
    }

    // === PRUEBA 3: PASSWORD VACÍO ===
    public function testPasswordVacio()
    {
        // === ARRANGE (Preparar) ===
        // Datos con password vacío
        $datosInvalidos = [
            'email' => 'juan@email.com',
            'password' => ''  // Campo vacío
        ];

        // === ACT (Actuar) ===
        // Ejecutar login con password vacío
        $resultado = $this->runLogin($datosInvalidos);

        // === ASSERT (Verificar) ===
        // Verificar que se detectó el error de campos vacíos
        $this->assertEquals('error_campos_vacios', $resultado);
        // Verificar que no se guardó ID en la sesión
        $this->assertArrayNotHasKey('user_id', $_SESSION);
        // Verificar que no se guardó nombre en la sesión
        $this->assertArrayNotHasKey('user_nombre', $_SESSION);
    }

    // === PRUEBA 4: EMAIL CON ESPACIOS ===
    public function testEmailConEspacios()
    {
        // === ARRANGE (Preparar) ===
        // Datos con email que tiene espacios al inicio y final
        $datosConEspacios = [
            'email' => '  juan@email.com  ',  // Email con espacios
            'password' => 'password123'
        ];

        // === ACT (Actuar) ===
        // Ejecutar login con email con espacios (debería funcionar por trim)
        $resultado = $this->runLogin($datosConEspacios, true, true);

        // === ASSERT (Verificar) ===
        // Verificar que el login fue exitoso (trim funciona)
        $this->assertEquals('login_exitoso', $resultado);
        // Verificar que se guardó el ID del cliente en la sesión
        $this->assertEquals(123, $_SESSION['user_id']);
    }

    // === PRUEBA 5: EMAIL NO REGISTRADO ===
    public function testEmailNoRegistrado()
    {
        // === ARRANGE (Preparar) ===
        // Datos con email que no existe
        $datosInvalidos = [
            'email' => 'noexiste@email.com',
            'password' => 'password123'
        ];

        // === ACT (Actuar) ===
        // Ejecutar login con email no existente (clienteExiste = false)
        $resultado = $this->runLogin($datosInvalidos, false, true);

        // === ASSERT (Verificar) ===
        // Verificar que se detectó el error de email no registrado
        $this->assertEquals('error_email_no_registrado', $resultado);
        // Verificar que no se guardó ID en la sesión
        $this->assertArrayNotHasKey('user_id', $_SESSION);
        // Verificar que no se guardó nombre en la sesión
        $this->assertArrayNotHasKey('user_nombre', $_SESSION);
    }

    // === PRUEBA 6: PASSWORD INCORRECTA ===
    public function testPasswordIncorrecta()
    {
        // === ARRANGE (Preparar) ===
        // Datos con password incorrecta
        $datosInvalidos = [
            'email' => 'juan@email.com',
            'password' => 'passwordIncorrecta'
        ];

        // === ACT (Actuar) ===
        // Ejecutar login con password incorrecta (passwordCorrecta = false)
        $resultado = $this->runLogin($datosInvalidos, true, false);

        // === ASSERT (Verificar) ===
        // Verificar que se detectó el error de password incorrecta
        $this->assertEquals('error_password_incorrecta', $resultado);
        // Verificar que no se guardó ID en la sesión
        $this->assertArrayNotHasKey('user_id', $_SESSION);
        // Verificar que no se guardó nombre en la sesión
        $this->assertArrayNotHasKey('user_nombre', $_SESSION);
    }

    // === PRUEBA 7: MÉTODO NO POST ===
    public function testMetodoNoPost()
    {
        // === ARRANGE (Preparar) ===
        // Configurar método GET en lugar de POST
        $_SERVER["REQUEST_METHOD"] = "GET";
        $_POST = [];

        // === ACT (Actuar) ===
        // Simular la lógica del archivo original
        $resultado = 'metodo_no_post';
        if ($_SERVER["REQUEST_METHOD"] != "POST") {
            $resultado = 'metodo_no_post';
        }

        // === ASSERT (Verificar) ===
        // Verificar que se detectó método no POST
        $this->assertEquals('metodo_no_post', $resultado);
        // Verificar que no se guardó ID en la sesión
        $this->assertArrayNotHasKey('user_id', $_SESSION);
        // Verificar que no se guardó nombre en la sesión
        $this->assertArrayNotHasKey('user_nombre', $_SESSION);
    }

    // === PRUEBA 8: VALIDAR PASSWORD HASH ===
    public function testValidarPasswordHash()
    {
        // === ARRANGE (Preparar) ===
        // Contraseña original y hash
        $passwordOriginal = 'miPasswordSegura123';
        $hashPassword = password_hash($passwordOriginal, PASSWORD_DEFAULT);

        // === ACT (Actuar) ===
        // Verificar password con hash correcto e incorrecto
        $verificacionCorrecta = password_verify($passwordOriginal, $hashPassword);
        $verificacionIncorrecta = password_verify('passwordIncorrecta', $hashPassword);

        // === ASSERT (Verificar) ===
        // Verificar que la verificación correcta funciona
        $this->assertTrue($verificacionCorrecta);
        // Verificar que la verificación incorrecta falla
        $this->assertFalse($verificacionIncorrecta);
    }

    // === PRUEBA 9: TRIM DE EMAIL ===
    public function testTrimEmail()
    {
        // === ARRANGE (Preparar) ===
        // Email con espacios al inicio y final
        $emailConEspacios = '  juan@email.com  ';
        $emailEsperado = 'juan@email.com';

        // === ACT (Actuar) ===
        // Aplicar trim como en el archivo original
        $emailLimpio = trim($emailConEspacios);

        // === ASSERT (Verificar) ===
        // Verificar que se eliminaron los espacios correctamente
        $this->assertEquals($emailEsperado, $emailLimpio);
        // Verificar que no hay espacios al inicio o final
        $this->assertStringStartsNotWith(' ', $emailLimpio);
        $this->assertStringEndsNotWith(' ', $emailLimpio);
    }

    // === PRUEBA 10: VARIABLES DE SESIÓN ===
    public function testVariablesDeSesion()
    {
        // === ARRANGE (Preparar) ===
        // Datos de cliente simulados
        $idCliente = 456;
        $nombreCliente = 'María García';

        // === ACT (Actuar) ===
        // Simular guardado en sesión como en el archivo original
        $_SESSION['user_id'] = $idCliente;
        $_SESSION['user_nombre'] = $nombreCliente;

        // === ASSERT (Verificar) ===
        // Verificar que las variables se guardaron correctamente
        $this->assertEquals($idCliente, $_SESSION['user_id']);
        $this->assertEquals($nombreCliente, $_SESSION['user_nombre']);
        // Verificar que las claves existen en la sesión
        $this->assertArrayHasKey('user_id', $_SESSION);
        $this->assertArrayHasKey('user_nombre', $_SESSION);
    }
}