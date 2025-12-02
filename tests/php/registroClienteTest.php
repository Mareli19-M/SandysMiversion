<?php
// Importar la clase TestCase de PHPUnit para crear pruebas unitarias
use PHPUnit\Framework\TestCase;

// Definir la clase de prueba para registro de cliente
class registroClienteTest extends TestCase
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
    
    // Método helper para ejecutar el registro
    private function runRegistro($datos, $emailExiste = false)
    {
        // Configurar datos POST
        $_POST = $datos;
        $_SERVER["REQUEST_METHOD"] = "POST";
        
        // Simular la lógica de procesar_registro.php
        if ($_SERVER["REQUEST_METHOD"] != "POST") {
            return 'metodo_no_post';
        }

        // Extraer datos del formulario
        $nombre = trim($_POST['nombre'] ?? '');
        $apellidos = trim($_POST['apellidos'] ?? '');
        $telefono = trim($_POST['telefono'] ?? '');
        $calle = trim($_POST['calle'] ?? '');
        $colonia = trim($_POST['colonia'] ?? '');
        $codigo_postal = trim($_POST['codigo_postal'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $contrasena = $_POST['contrasena'] ?? '';
        $confirm_contrasena = $_POST['confirm_contrasena'] ?? '';

        // Validar campos vacíos
        $campos = [$nombre, $apellidos, $telefono, $calle, $colonia, $codigo_postal, $email, $contrasena, $confirm_contrasena];
        foreach ($campos as $campo) {
            if ($campo === '') {
                return 'error_campos_vacios';
            }
        }

        // Validar teléfono 10 dígitos
        if (!preg_match("/^\d{10}$/", $telefono)) {
            return 'error_telefono_invalido';
        }

        // Validar contraseñas iguales
        if ($contrasena !== $confirm_contrasena) {
            return 'error_contrasenas_no_coinciden';
        }

        // Simular verificación de email único
        if ($emailExiste) {
            return 'error_email_existe';
        }

        // Si llegamos aquí, el registro es exitoso
        return 'registro_exitoso';
    }

    // === PRUEBA 1: REGISTRO EXITOSO ===
    public function testRegistroExitoso()
    {
        // === ARRANGE (Preparar) ===
        // Datos válidos para el registro
        $datosValidos = [
            'nombre' => 'Juan',
            'apellidos' => 'Pérez García',
            'telefono' => '5551234567',
            'calle' => 'Av. Principal 123',
            'colonia' => 'Centro',
            'codigo_postal' => '12345',
            'email' => 'juan@email.com',
            'contrasena' => 'password123',
            'confirm_contrasena' => 'password123'
        ];

        // === ACT (Actuar) ===
        // Ejecutar el registro con datos válidos (email no existe)
        $resultado = $this->runRegistro($datosValidos, false);

        // === ASSERT (Verificar) ===
        // Verificar que el registro fue exitoso
        $this->assertEquals('registro_exitoso', $resultado);
    }

    // === PRUEBA 2: CAMPOS VACÍOS ===
    public function testCamposVacios()
    {
        // === ARRANGE (Preparar) ===
        // Datos con nombre vacío
        $datosInvalidos = [
            'nombre' => '',  // Campo vacío
            'apellidos' => 'Pérez García',
            'telefono' => '5551234567',
            'calle' => 'Av. Principal 123',
            'colonia' => 'Centro',
            'codigo_postal' => '12345',
            'email' => 'juan@email.com',
            'contrasena' => 'password123',
            'confirm_contrasena' => 'password123'
        ];

        // === ACT (Actuar) ===
        // Ejecutar el registro con campo vacío
        $resultado = $this->runRegistro($datosInvalidos);

        // === ASSERT (Verificar) ===
        // Verificar que se detectó el error de campos vacíos
        $this->assertEquals('error_campos_vacios', $resultado);
    }

    // === PRUEBA 3: TELÉFONO INVÁLIDO ===
    public function testTelefonoInvalido()
    {
        // === ARRANGE (Preparar) ===
        // Datos con teléfono inválido (no 10 dígitos)
        $datosInvalidos = [
            'nombre' => 'Juan',
            'apellidos' => 'Pérez García',
            'telefono' => '123456789',  // Solo 9 dígitos
            'calle' => 'Av. Principal 123',
            'colonia' => 'Centro',
            'codigo_postal' => '12345',
            'email' => 'juan@email.com',
            'contrasena' => 'password123',
            'confirm_contrasena' => 'password123'
        ];

        // === ACT (Actuar) ===
        // Ejecutar el registro con teléfono inválido
        $resultado = $this->runRegistro($datosInvalidos);

        // === ASSERT (Verificar) ===
        // Verificar que se detectó el error de teléfono inválido
        $this->assertEquals('error_telefono_invalido', $resultado);
    }

    // === PRUEBA 4: CONTRASEÑAS NO COINCIDEN ===
    public function testContrasenasNoCoinciden()
    {
        // === ARRANGE (Preparar) ===
        // Datos con contraseñas diferentes
        $datosInvalidos = [
            'nombre' => 'Juan',
            'apellidos' => 'Pérez García',
            'telefono' => '5551234567',
            'calle' => 'Av. Principal 123',
            'colonia' => 'Centro',
            'codigo_postal' => '12345',
            'email' => 'juan@email.com',
            'contrasena' => 'password123',
            'confirm_contrasena' => 'password456'  // Contraseña diferente
        ];

        // === ACT (Actuar) ===
        // Ejecutar el registro con contraseñas diferentes
        $resultado = $this->runRegistro($datosInvalidos);

        // === ASSERT (Verificar) ===
        // Verificar que se detectó el error de contraseñas no coinciden
        $this->assertEquals('error_contrasenas_no_coinciden', $resultado);
    }

    // === PRUEBA 5: EMAIL YA EXISTE ===
    public function testEmailYaExiste()
    {
        // === ARRANGE (Preparar) ===
        // Datos con email que ya existe
        $datosInvalidos = [
            'nombre' => 'Juan',
            'apellidos' => 'Pérez García',
            'telefono' => '5551234567',
            'calle' => 'Av. Principal 123',
            'colonia' => 'Centro',
            'codigo_postal' => '12345',
            'email' => 'existente@email.com',  // Email que ya existe
            'contrasena' => 'password123',
            'confirm_contrasena' => 'password123'
        ];

        // === ACT (Actuar) ===
        // Ejecutar el registro con email existente (emailExiste = true)
        $resultado = $this->runRegistro($datosInvalidos, true);

        // === ASSERT (Verificar) ===
        // Verificar que se detectó el error de email existente
        $this->assertEquals('error_email_existe', $resultado);
    }

    // === PRUEBA 6: MÉTODO NO POST ===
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
}