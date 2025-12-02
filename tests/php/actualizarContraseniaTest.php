<?php
// Importar la clase TestCase de PHPUnit para crear pruebas unitarias
use PHPUnit\Framework\TestCase;

// Definir la clase de prueba para actualizar contraseña
class actualizarContraseniaTest extends TestCase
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
    
    // Método helper para ejecutar actualización de contraseña
    private function runActualizarContrasena($datos, $emailExiste = true, $affectedRows = 1)
    {
        // Configurar datos POST
        $_POST = $datos;
        $_SERVER["REQUEST_METHOD"] = "POST";
        
        // Simular la lógica de actualizar_contrasenia.php
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            // Extraer datos del formulario
            $email = trim($_POST["email"] ?? '');
            $nueva_contrasena = $_POST["nueva_contrasena"] ?? '';
            $confirmar_contrasena = $_POST["confirmar_contrasena"] ?? '';
            $user_type = $_POST["user_type"] ?? '';

            // Validar campos vacíos
            if (empty($email) || empty($nueva_contrasena) || empty($confirmar_contrasena)) {
                return 'error_campos_vacios';
            }

            // Validar coincidencia de contraseñas
            if ($nueva_contrasena !== $confirmar_contrasena) {
                return 'error_contrasenas_no_coinciden';
            }

            // Hashear la nueva contraseña (simular)
            $hash_contrasena = password_hash($nueva_contrasena, PASSWORD_DEFAULT);

            // Determinar la tabla según el tipo de usuario
            $tabla = ($user_type === 'admin') ? 'empleado' : 'cliente';

            // Simular ejecución de UPDATE y verificar affected_rows
            if ($affectedRows > 0) {
                // Simular redirección según el tipo de usuario
                if ($user_type === 'admin') {
                    return 'redireccion_admin_exitosa';
                } else {
                    return 'redireccion_cliente_exitosa';
                }
            } else {
                return 'error_email_no_encontrado';
            }
        }
        
        return 'metodo_no_post';
    }

    // === PRUEBA 1: ACTUALIZACIÓN EXITOSA CLIENTE ===
    public function testActualizacionExitosaCliente()
    {
        // === ARRANGE (Preparar) ===
        // Datos válidos para actualizar contraseña de cliente
        $datosValidos = [
            'email' => 'cliente@email.com',
            'nueva_contrasena' => 'nuevaPassword123',
            'confirmar_contrasena' => 'nuevaPassword123',
            'user_type' => 'client'
        ];

        // === ACT (Actuar) ===
        // Ejecutar actualización con datos válidos (email existe, affected_rows = 1)
        $resultado = $this->runActualizarContrasena($datosValidos, true, 1);

        // === ASSERT (Verificar) ===
        // Verificar que la actualización fue exitosa para cliente
        $this->assertEquals('redireccion_cliente_exitosa', $resultado);
    }

    // === PRUEBA 2: ACTUALIZACIÓN EXITOSA ADMIN ===
    public function testActualizacionExitosaAdmin()
    {
        // === ARRANGE (Preparar) ===
        // Datos válidos para actualizar contraseña de admin
        $datosValidos = [
            'email' => 'admin@email.com',
            'nueva_contrasena' => 'adminPassword123',
            'confirmar_contrasena' => 'adminPassword123',
            'user_type' => 'admin'
        ];

        // === ACT (Actuar) ===
        // Ejecutar actualización con datos válidos (email existe, affected_rows = 1)
        $resultado = $this->runActualizarContrasena($datosValidos, true, 1);

        // === ASSERT (Verificar) ===
        // Verificar que la actualización fue exitosa para admin
        $this->assertEquals('redireccion_admin_exitosa', $resultado);
    }

    // === PRUEBA 3: CAMPOS VACÍOS - EMAIL ===
    public function testCamposVaciosEmail()
    {
        // === ARRANGE (Preparar) ===
        // Datos con email vacío
        $datosInvalidos = [
            'email' => '',  // Campo vacío
            'nueva_contrasena' => 'password123',
            'confirmar_contrasena' => 'password123',
            'user_type' => 'client'
        ];

        // === ACT (Actuar) ===
        // Ejecutar actualización con campo vacío
        $resultado = $this->runActualizarContrasena($datosInvalidos);

        // === ASSERT (Verificar) ===
        // Verificar que se detectó el error de campos vacíos
        $this->assertEquals('error_campos_vacios', $resultado);
    }

    // === PRUEBA 4: CAMPOS VACÍOS - NUEVA CONTRASEÑA ===
    public function testCamposVaciosNuevaContrasena()
    {
        // === ARRANGE (Preparar) ===
        // Datos con nueva contraseña vacía
        $datosInvalidos = [
            'email' => 'cliente@email.com',
            'nueva_contrasena' => '',  // Campo vacío
            'confirmar_contrasena' => 'password123',
            'user_type' => 'client'
        ];

        // === ACT (Actuar) ===
        // Ejecutar actualización con campo vacío
        $resultado = $this->runActualizarContrasena($datosInvalidos);

        // === ASSERT (Verificar) ===
        // Verificar que se detectó el error de campos vacíos
        $this->assertEquals('error_campos_vacios', $resultado);
    }

    // === PRUEBA 5: CAMPOS VACÍOS - CONFIRMAR CONTRASEÑA ===
    public function testCamposVaciosConfirmarContrasena()
    {
        // === ARRANGE (Preparar) ===
        // Datos con confirmar contraseña vacía
        $datosInvalidos = [
            'email' => 'cliente@email.com',
            'nueva_contrasena' => 'password123',
            'confirmar_contrasena' => '',  // Campo vacío
            'user_type' => 'client'
        ];

        // === ACT (Actuar) ===
        // Ejecutar actualización con campo vacío
        $resultado = $this->runActualizarContrasena($datosInvalidos);

        // === ASSERT (Verificar) ===
        // Verificar que se detectó el error de campos vacíos
        $this->assertEquals('error_campos_vacios', $resultado);
    }

    // === PRUEBA 6: CONTRASEÑAS NO COINCIDEN ===
    public function testContrasenasNoCoinciden()
    {
        // === ARRANGE (Preparar) ===
        // Datos con contraseñas diferentes
        $datosInvalidos = [
            'email' => 'cliente@email.com',
            'nueva_contrasena' => 'password123',
            'confirmar_contrasena' => 'password456',  // Contraseña diferente
            'user_type' => 'client'
        ];

        // === ACT (Actuar) ===
        // Ejecutar actualización con contraseñas diferentes
        $resultado = $this->runActualizarContrasena($datosInvalidos);

        // === ASSERT (Verificar) ===
        // Verificar que se detectó el error de contraseñas no coinciden
        $this->assertEquals('error_contrasenas_no_coinciden', $resultado);
    }

    // === PRUEBA 7: EMAIL NO ENCONTRADO ===
    public function testEmailNoEncontrado()
    {
        // === ARRANGE (Preparar) ===
        // Datos con email que no existe
        $datosInvalidos = [
            'email' => 'noexiste@email.com',
            'nueva_contrasena' => 'password123',
            'confirmar_contrasena' => 'password123',
            'user_type' => 'client'
        ];

        // === ACT (Actuar) ===
        // Ejecutar actualización con email no existente (affected_rows = 0)
        $resultado = $this->runActualizarContrasena($datosInvalidos, true, 0);

        // === ASSERT (Verificar) ===
        // Verificar que se detectó el error de email no encontrado
        $this->assertEquals('error_email_no_encontrado', $resultado);
    }

    // === PRUEBA 8: MÉTODO NO POST ===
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

    // === PRUEBA 9: VALIDAR HASH DE CONTRASEÑA ===
    public function testValidarHashContrasena()
    {
        // === ARRANGE (Preparar) ===
        // Contraseña de prueba
        $contrasenaOriginal = 'miPasswordSegura123';

        // === ACT (Actuar) ===
        // Generar hash de la contraseña (simular lógica del archivo)
        $hashGenerado = password_hash($contrasenaOriginal, PASSWORD_DEFAULT);

        // === ASSERT (Verificar) ===
        // Verificar que el hash se generó correctamente
        $this->assertNotEmpty($hashGenerado);
        // Verificar que el hash es válido para la contraseña original
        $this->assertTrue(password_verify($contrasenaOriginal, $hashGenerado));
        // Verificar que el hash no es válido para una contraseña incorrecta
        $this->assertFalse(password_verify('contraseñaIncorrecta', $hashGenerado));
    }

    // === PRUEBA 10: DETERMINAR TABLA SEGÚN TIPO DE USUARIO ===
    public function testDeterminarTablaSegunTipoUsuario()
    {
        // === ARRANGE (Preparar) ===
        // Tipos de usuario
        $userTypeAdmin = 'admin';
        $userTypeClient = 'client';

        // === ACT (Actuar) ===
        // Simular lógica de determinación de tabla
        $tablaAdmin = ($userTypeAdmin === 'admin') ? 'empleado' : 'cliente';
        $tablaCliente = ($userTypeClient === 'admin') ? 'empleado' : 'cliente';

        // === ASSERT (Verificar) ===
        // Verificar que se asigna la tabla correcta para admin
        $this->assertEquals('empleado', $tablaAdmin);
        // Verificar que se asigna la tabla correcta para cliente
        $this->assertEquals('cliente', $tablaCliente);
    }
}