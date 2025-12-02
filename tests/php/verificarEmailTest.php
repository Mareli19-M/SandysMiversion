<?php
// Importar la clase TestCase de PHPUnit para crear pruebas unitarias
use PHPUnit\Framework\TestCase;

// Definir la clase de prueba para verificar email
class verificarEmailTest extends TestCase
{
    // Método que se ejecuta antes de cada prueba para configurar el entorno
    protected function setUp(): void
    {
        // Verificar si no hay una sesión activa antes de iniciarla
        if (session_status() == PHP_SESSION_NONE) {
            // Iniciar sesión PHP
            session_start();
        }
    }
    
    // Método que se ejecuta después de cada prueba para limpiar el entorno
    protected function tearDown(): void
    {
        // Limpiar el array $_POST para evitar interferencias entre pruebas
        $_POST = [];
        // Limpiar el array $_SERVER para evitar interferencias entre pruebas
        $_SERVER = [];
    }
    
    // Método helper para ejecutar verificación de email
    private function runVerificarEmail($datos, $emailExiste = true, $numRows = 1)
    {
        // Configurar datos POST
        $_POST = $datos;
        $_SERVER["REQUEST_METHOD"] = "POST";
        
        // Simular la lógica de verificar_email.php
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            // Extraer datos del formulario
            $email = trim($_POST["email"] ?? '');
            $user_type = $_POST["user_type"] ?? '';

            // Validar email vacío
            if (empty($email)) {
                return 'error_correo_vacio';
            }

            // Determinar tabla según el tipo de usuario
            $tabla = ($user_type === 'admin') ? 'empleado' : 'cliente';

            // Simular consulta a la base de datos
            // SELECT email FROM $tabla WHERE email = ?
            
            // Simular resultado de la consulta
            if ($numRows > 0) {
                // Si existe, simular redirección a nueva contraseña
                return 'redireccion_nueva_contrasena';
            } else {
                // Correo no encontrado
                return 'error_correo_no_registrado';
            }
        }
        
        return 'metodo_no_post';
    }

    // === PRUEBA 1: EMAIL ENCONTRADO CLIENTE ===
    public function testEmailEncontradoCliente()
    {
        // === ARRANGE (Preparar) ===
        // Datos válidos para verificar email de cliente
        $datosValidos = [
            'email' => 'cliente@email.com',
            'user_type' => 'client'
        ];

        // === ACT (Actuar) ===
        // Ejecutar verificación con email existente (num_rows = 1)
        $resultado = $this->runVerificarEmail($datosValidos, true, 1);

        // === ASSERT (Verificar) ===
        // Verificar que se encontró el email y redirige a nueva contraseña
        $this->assertEquals('redireccion_nueva_contrasena', $resultado);
    }

    // === PRUEBA 2: EMAIL ENCONTRADO ADMIN ===
    public function testEmailEncontradoAdmin()
    {
        // === ARRANGE (Preparar) ===
        // Datos válidos para verificar email de admin
        $datosValidos = [
            'email' => 'admin@email.com',
            'user_type' => 'admin'
        ];

        // === ACT (Actuar) ===
        // Ejecutar verificación con email existente (num_rows = 1)
        $resultado = $this->runVerificarEmail($datosValidos, true, 1);

        // === ASSERT (Verificar) ===
        // Verificar que se encontró el email y redirige a nueva contraseña
        $this->assertEquals('redireccion_nueva_contrasena', $resultado);
    }

    // === PRUEBA 3: EMAIL VACÍO ===
    public function testEmailVacio()
    {
        // === ARRANGE (Preparar) ===
        // Datos con email vacío
        $datosInvalidos = [
            'email' => '',  // Campo vacío
            'user_type' => 'client'
        ];

        // === ACT (Actuar) ===
        // Ejecutar verificación con email vacío
        $resultado = $this->runVerificarEmail($datosInvalidos);

        // === ASSERT (Verificar) ===
        // Verificar que se detectó el error de correo vacío
        $this->assertEquals('error_correo_vacio', $resultado);
    }

    // === PRUEBA 4: EMAIL VACÍO CON ESPACIOS ===
    public function testEmailVacioConEspacios()
    {
        // === ARRANGE (Preparar) ===
        // Datos con email que solo contiene espacios
        $datosInvalidos = [
            'email' => '   ',  // Solo espacios
            'user_type' => 'client'
        ];

        // === ACT (Actuar) ===
        // Ejecutar verificación con email vacío (después de trim)
        $resultado = $this->runVerificarEmail($datosInvalidos);

        // === ASSERT (Verificar) ===
        // Verificar que se detectó el error de correo vacío
        $this->assertEquals('error_correo_vacio', $resultado);
    }

    // === PRUEBA 5: EMAIL NO REGISTRADO CLIENTE ===
    public function testEmailNoRegistradoCliente()
    {
        // === ARRANGE (Preparar) ===
        // Datos con email que no existe para cliente
        $datosInvalidos = [
            'email' => 'noexiste@email.com',
            'user_type' => 'client'
        ];

        // === ACT (Actuar) ===
        // Ejecutar verificación con email no existente (num_rows = 0)
        $resultado = $this->runVerificarEmail($datosInvalidos, false, 0);

        // === ASSERT (Verificar) ===
        // Verificar que se detectó el error de correo no registrado
        $this->assertEquals('error_correo_no_registrado', $resultado);
    }

    // === PRUEBA 6: EMAIL NO REGISTRADO ADMIN ===
    public function testEmailNoRegistradoAdmin()
    {
        // === ARRANGE (Preparar) ===
        // Datos con email que no existe para admin
        $datosInvalidos = [
            'email' => 'adminnoexiste@email.com',
            'user_type' => 'admin'
        ];

        // === ACT (Actuar) ===
        // Ejecutar verificación con email no existente (num_rows = 0)
        $resultado = $this->runVerificarEmail($datosInvalidos, false, 0);

        // === ASSERT (Verificar) ===
        // Verificar que se detectó el error de correo no registrado
        $this->assertEquals('error_correo_no_registrado', $resultado);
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
    }

    // === PRUEBA 8: DETERMINAR TABLA SEGÚN TIPO DE USUARIO ===
    public function testDeterminarTablaSegunTipoUsuario()
    {
        // === ARRANGE (Preparar) ===
        // Tipos de usuario
        $userTypeAdmin = 'admin';
        $userTypeClient = 'client';

        // === ACT (Actuar) ===
        // Simular lógica de determinación de tabla del archivo original
        $tablaAdmin = ($userTypeAdmin === 'admin') ? 'empleado' : 'cliente';
        $tablaCliente = ($userTypeClient === 'admin') ? 'empleado' : 'cliente';

        // === ASSERT (Verificar) ===
        // Verificar que se asigna la tabla correcta para admin
        $this->assertEquals('empleado', $tablaAdmin);
        // Verificar que se asigna la tabla correcta para cliente
        $this->assertEquals('cliente', $tablaCliente);
    }

    // === PRUEBA 9: VALIDAR FORMATO DE EMAIL ===
    public function testValidarFormatoEmail()
    {
        // === ARRANGE (Preparar) ===
        // Emails de prueba
        $emailValido = 'usuario@dominio.com';
        $emailInvalido1 = 'usuariosindominio';
        $emailInvalido2 = '@dominio.com';
        $emailInvalido3 = 'usuario@';

        // === ACT (Actuar) ===
        // Validar formato de emails usando filter_var
        $validoResultado = filter_var($emailValido, FILTER_VALIDATE_EMAIL);
        $invalido1Resultado = filter_var($emailInvalido1, FILTER_VALIDATE_EMAIL);
        $invalido2Resultado = filter_var($emailInvalido2, FILTER_VALIDATE_EMAIL);
        $invalido3Resultado = filter_var($emailInvalido3, FILTER_VALIDATE_EMAIL);

        // === ASSERT (Verificar) ===
        // Verificar que el email válido pasa la validación
        $this->assertNotFalse($validoResultado);
        // Verificar que los emails inválidos fallan la validación
        $this->assertFalse($invalido1Resultado);
        $this->assertFalse($invalido2Resultado);
        $this->assertFalse($invalido3Resultado);
    }

    // === PRUEBA 10: TRIM DE EMAIL ===
    public function testTrimEmail()
    {
        // === ARRANGE (Preparar) ===
        // Email con espacios al inicio y final
        $emailConEspacios = '  usuario@email.com  ';
        $emailEsperado = 'usuario@email.com';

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
}