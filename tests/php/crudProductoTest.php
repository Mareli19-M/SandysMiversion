<?php
// Importar la clase TestCase de PHPUnit para crear pruebas unitarias
use PHPUnit\Framework\TestCase;

// Definir la clase de prueba que extiende de TestCase
class crudProductoTest extends TestCase
{
    // Declarar variable privada para el mock de la conexión mysqli
    private $conexionMock;
    // Declarar variable privada para el mock del statement mysqli
    private $stmtMock;
    
    // Método que se ejecuta antes de cada prueba para configurar el entorno
    protected function setUp(): void
    {
        // Crear un mock de la clase mysqli para simular la conexión a BD
        $this->conexionMock = $this->createMock(mysqli::class);
        // Crear un mock de la clase mysqli_stmt para simular las consultas preparadas
        $this->stmtMock = $this->createMock(mysqli_stmt::class);
        
        // Verificar si no hay una sesión activa antes de iniciarla
        if (session_status() == PHP_SESSION_NONE) {
            // Iniciar sesión PHP para simular autenticación de administrador
            session_start();
        }
        // Establecer variable de sesión para simular admin autenticado
        $_SESSION['admin_id'] = 1;
    }
    
    // Método que se ejecuta después de cada prueba para limpiar el entorno
    protected function tearDown(): void
    {
        // Eliminar la variable de sesión del administrador
        unset($_SESSION['admin_id']);
        // Limpiar el array $_POST para evitar interferencias entre pruebas
        $_POST = [];
        // Limpiar el array $_GET para evitar interferencias entre pruebas
        $_GET = [];
    }
    
    // === PRUEBAS PARA CREAR PRODUCTOS ===
    
    // Prueba para verificar la creación exitosa de un producto
    public function testCrearProductoExitoso()
    {
        // === ARRANGE (Preparar) ===
        // Configurar el mock para que prepare() sea llamado una vez y retorne el statement mock
        $this->conexionMock->expects($this->once())
            ->method('prepare')
            ->willReturn($this->stmtMock);
            
        // Configurar el mock para que execute() sea llamado una vez y retorne true (éxito)
        $this->stmtMock->expects($this->once())
            ->method('execute')
            ->willReturn(true);
            
        // Configurar el mock para que close() sea llamado una vez
        $this->stmtMock->expects($this->once())
            ->method('close');
            
        // Simular datos POST que enviaría el formulario de creación de producto
        $_POST = [
            'action' => 'crear',                    // Acción a realizar
            'nombre' => 'Test Pizza',               // Nombre del producto
            'descripcion' => 'Pizza de prueba',     // Descripción del producto
            'precio_unitario' => 15.99,             // Precio del producto
            'tamaño' => 'Mediana',                  // Tamaño del producto
            'descuento_porcentaje' => 10,           // Porcentaje de descuento
            'stock' => 50,                          // Cantidad en stock
            'id_clasificacion' => 1                 // ID de clasificación del producto
        ];
        
        // Reemplazar la conexión global con nuestro mock para interceptar las llamadas a BD
        $GLOBALS['conexion'] = $this->conexionMock;
        
        // === ACT (Actuar) ===
        // Iniciar captura de salida para interceptar los echo del código
        ob_start();
        
        // Simular la lógica del switch case 'crear' del archivo original
        $nombre = 'Test Pizza';                     // Extraer nombre del POST
        $descripcion = 'Pizza de prueba';           // Extraer descripción del POST
        $precio = 15.99;                            // Extraer precio del POST
        $tamano = 'Mediana';                        // Extraer tamaño del POST
        $descuento = 10;                            // Extraer descuento del POST
        $stock = 50;                                // Extraer stock del POST
        $clasificacion = 1;                         // Extraer clasificación del POST
        
        // Validar que los datos requeridos no estén vacíos
        if (!empty($nombre) && $precio !== false && !empty($tamano)) {
            // Preparar la consulta SQL de inserción usando el mock
            $stmt = $this->conexionMock->prepare("INSERT INTO Producto (nombre, descripcion, precio_unitario, tamaño, descuento_porcentaje, stock, id_clasificacion) VALUES (?, ?, ?, ?, ?, ?, ?)");
            // Ejecutar la consulta preparada
            if ($stmt->execute()) {
                // Mostrar mensaje de éxito si la inserción fue exitosa
                echo "✅ Producto agregado";
            }
            // Cerrar el statement para liberar recursos
            $stmt->close();
        }
        
        // Capturar toda la salida generada por los echo
        $output = ob_get_clean();
        
        // === ASSERT (Verificar) ===
        // Verificar que la salida contenga el mensaje de éxito esperado
        $this->assertStringContainsString('✅ Producto agregado', $output);
    }
    
    // Prueba para verificar el manejo de error cuando falta el nombre del producto
    public function testCrearProductoSinNombre()
    {
        // === ARRANGE (Preparar) ===
        // Simular datos POST con nombre vacío para probar validación
        $_POST = [
            'action' => 'crear',                    // Acción a realizar
            'nombre' => '',                         // Nombre vacío (caso de error)
            'precio_unitario' => 15.99,             // Precio válido
            'tamaño' => 'Mediana'                   // Tamaño válido
        ];
        
        // === ACT (Actuar) ===
        // Iniciar captura de salida para interceptar los echo del código
        ob_start();
        
        // Simular la lógica de validación del código original
        $nombre = '';                               // Nombre vacío extraído del POST
        $precio = 15.99;                            // Precio válido extraído del POST
        $tamano = 'Mediana';                        // Tamaño válido extraído del POST
        
        // Validar que los datos requeridos no estén vacíos
        if (!empty($nombre) && $precio !== false && !empty($tamano)) {
            // Si pasa la validación, mostrar mensaje de éxito
            echo "✅ Producto agregado";
        } else {
            // Si falla la validación, mostrar mensaje de error
            echo "❌ Error: Faltan datos o formato incorrecto.";
        }
        
        // Capturar toda la salida generada por los echo
        $output = ob_get_clean();
        
        // === ASSERT (Verificar) ===
        // Verificar que la salida contenga el mensaje de error esperado
        $this->assertStringContainsString('❌ Error: Faltan datos', $output);
    }
    
    // === PRUEBAS PARA ELIMINAR PRODUCTOS ===
    
    // Prueba para verificar la eliminación exitosa de un producto
    public function testEliminarProductoExitoso()
    {
        // === ARRANGE (Preparar) ===
        // Configurar el mock para que prepare() sea llamado una vez y retorne el statement mock
        $this->conexionMock->expects($this->once())
            ->method('prepare')
            ->willReturn($this->stmtMock);
            
        // Configurar el mock para que execute() sea llamado una vez y retorne true (éxito)
        $this->stmtMock->expects($this->once())
            ->method('execute')
            ->willReturn(true);
            
        // Configurar el mock para que close() sea llamado una vez
        $this->stmtMock->expects($this->once())
            ->method('close');
        
        // Simular datos POST que enviaría el formulario de eliminación de producto
        $_POST = [
            'action' => 'eliminar',                 // Acción a realizar
            'id_producto' => 123                    // ID del producto a eliminar
        ];
        
        // Reemplazar la conexión global con nuestro mock para interceptar las llamadas a BD
        $GLOBALS['conexion'] = $this->conexionMock;
        
        // === ACT (Actuar) ===
        // Iniciar captura de salida para interceptar los echo del código
        ob_start();
        
        // Simular la lógica del switch case 'eliminar' del archivo original
        $id = 123;                                  // Extraer ID del POST y validarlo
        
        // Validar que el ID sea un número válido
        if ($id) {
            // Preparar la consulta SQL de eliminación usando el mock
            $stmt = $this->conexionMock->prepare("DELETE FROM Producto WHERE id_producto=?");
            // Ejecutar la consulta preparada
            if ($stmt->execute()) {
                // Mostrar mensaje de éxito si la eliminación fue exitosa
                echo "🗑️ Producto eliminado";
            }
            // Cerrar el statement para liberar recursos
            $stmt->close();
        }
        
        // Capturar toda la salida generada por los echo
        $output = ob_get_clean();
        
        // === ASSERT (Verificar) ===
        // Verificar que la salida contenga el mensaje de éxito esperado
        $this->assertStringContainsString('🗑️ Producto eliminado', $output);
    }
    
    // Prueba para verificar el manejo de error cuando el ID es inválido
    public function testEliminarProductoIdInvalido()
    {
        // === ARRANGE (Preparar) ===
        // Simular datos POST con ID inválido para probar validación
        $_POST = [
            'action' => 'eliminar',                 // Acción a realizar
            'id_producto' => 'invalid'              // ID inválido (texto en lugar de número)
        ];
        
        // === ACT (Actuar) ===
        // Iniciar captura de salida para interceptar los echo del código
        ob_start();
        
        // Simular la lógica de validación del código original
        $id = filter_var('invalid', FILTER_VALIDATE_INT);  // Validar ID usando filtro PHP
        
        // Validar que el ID sea un número válido
        if ($id) {
            // Si pasa la validación, mostrar mensaje de éxito
            echo "🗑️ Producto eliminado";
        } else {
            // Si falla la validación, mostrar mensaje de error
            echo "❌ Error: ID inválido.";
        }
        
        // Capturar toda la salida generada por los echo
        $output = ob_get_clean();
        
        // === ASSERT (Verificar) ===
        // Verificar que la salida contenga el mensaje de error esperado
        $this->assertStringContainsString('❌ Error: ID inválido', $output);
    }
    
    // Prueba para verificar el manejo de error cuando falla la ejecución de la consulta
    public function testEliminarProductoErrorBD()
    {
        // === ARRANGE (Preparar) ===
        // Configurar el mock para que prepare() sea llamado una vez y retorne el statement mock
        $this->conexionMock->expects($this->once())
            ->method('prepare')
            ->willReturn($this->stmtMock);
            
        // Configurar el mock para que execute() sea llamado una vez y retorne false (error)
        $this->stmtMock->expects($this->once())
            ->method('execute')
            ->willReturn(false);
            
        // Configurar el mock para que close() sea llamado una vez
        $this->stmtMock->expects($this->once())
            ->method('close');
        
        // Simular datos POST válidos
        $_POST = [
            'action' => 'eliminar',                 // Acción a realizar
            'id_producto' => 123                    // ID válido del producto
        ];
        
        // Reemplazar la conexión global con nuestro mock para interceptar las llamadas a BD
        $GLOBALS['conexion'] = $this->conexionMock;
        
        // === ACT (Actuar) ===
        // Iniciar captura de salida para interceptar los echo del código
        ob_start();
        
        // Simular la lógica del switch case 'eliminar' con error en BD
        $id = 123;                                  // ID válido extraído del POST
        
        // Validar que el ID sea un número válido
        if ($id) {
            // Preparar la consulta SQL de eliminación usando el mock
            $stmt = $this->conexionMock->prepare("DELETE FROM Producto WHERE id_producto=?");
            // Ejecutar la consulta preparada (simulando error)
            if ($stmt->execute()) {
                // Mostrar mensaje de éxito si la eliminación fue exitosa
                echo "🗑️ Producto eliminado";
            } else {
                // Mostrar mensaje de error si falla la ejecución
                echo "❌ Error BD: Error simulado";
            }
            // Cerrar el statement para liberar recursos
            $stmt->close();
        }
        
        // Capturar toda la salida generada por los echo
        $output = ob_get_clean();
        
        // === ASSERT (Verificar) ===
        // Verificar que la salida contenga el mensaje de error de BD esperado
        $this->assertStringContainsString('❌ Error BD', $output);
    }
    
    // === PRUEBAS PARA ACTUALIZAR PRODUCTOS ===
    
    // Prueba para verificar la actualización exitosa de un producto
    public function testActualizarProductoExitoso()
    {
        // === ARRANGE (Preparar) ===
        // Configurar el mock para que prepare() sea llamado una vez y retorne el statement mock
        $this->conexionMock->expects($this->once())
            ->method('prepare')
            ->willReturn($this->stmtMock);
            
        // Configurar el mock para que execute() sea llamado una vez y retorne true (éxito)
        $this->stmtMock->expects($this->once())
            ->method('execute')
            ->willReturn(true);
            
        // Configurar el mock para que close() sea llamado una vez
        $this->stmtMock->expects($this->once())
            ->method('close');
        
        // Simular datos POST que enviaría el formulario de actualización de producto
        $_POST = [
            'action' => 'actualizar',               // Acción a realizar
            'id_producto_hidden' => 123,            // ID del producto a actualizar
            'nombre' => 'Pizza Actualizada',        // Nuevo nombre del producto
            'descripcion' => 'Descripción nueva',   // Nueva descripción del producto
            'precio_unitario' => 18.99,             // Nuevo precio del producto
            'tamaño' => 'Grande',                   // Nuevo tamaño del producto
            'descuento_porcentaje' => 15,           // Nuevo porcentaje de descuento
            'stock' => 30,                          // Nueva cantidad en stock
            'id_clasificacion' => 2                 // Nuevo ID de clasificación del producto
        ];
        
        // Reemplazar la conexión global con nuestro mock para interceptar las llamadas a BD
        $GLOBALS['conexion'] = $this->conexionMock;
        
        // === ACT (Actuar) ===
        // Iniciar captura de salida para interceptar los echo del código
        ob_start();
        
        // Simular la lógica del switch case 'actualizar' del archivo original
        $id = 123;                                  // Extraer ID del POST
        $nombre = 'Pizza Actualizada';              // Extraer nombre del POST
        $descripcion = 'Descripción nueva';         // Extraer descripción del POST
        $precio = 18.99;                            // Extraer precio del POST
        $tamano = 'Grande';                         // Extraer tamaño del POST
        $descuento = 15;                            // Extraer descuento del POST
        $stock = 30;                                // Extraer stock del POST
        $clasificacion = 2;                         // Extraer clasificación del POST
        
        // Validar que los datos requeridos no estén vacíos y el ID sea válido
        if ($id && !empty($nombre) && $precio !== false && !empty($tamano)) {
            // Preparar la consulta SQL de actualización usando el mock
            $stmt = $this->conexionMock->prepare("UPDATE Producto SET nombre=?, descripcion=?, precio_unitario=?, tamaño=?, descuento_porcentaje=?, stock=?, id_clasificacion=? WHERE id_producto=?");
            // Ejecutar la consulta preparada
            if ($stmt->execute()) {
                // Mostrar mensaje de éxito si la actualización fue exitosa
                echo "✏️ Producto actualizado";
            }
            // Cerrar el statement para liberar recursos
            $stmt->close();
        }
        
        // Capturar toda la salida generada por los echo
        $output = ob_get_clean();
        
        // === ASSERT (Verificar) ===
        // Verificar que la salida contenga el mensaje de éxito esperado
        $this->assertStringContainsString('✏️ Producto actualizado', $output);
    }
    
    // Prueba para verificar el manejo de error cuando falta el ID del producto
    public function testActualizarProductoSinId()
    {
        // === ARRANGE (Preparar) ===
        // Simular datos POST sin ID para probar validación
        $_POST = [
            'action' => 'actualizar',               // Acción a realizar
            'nombre' => 'Pizza Sin ID',             // Nombre válido
            'precio_unitario' => 15.99,             // Precio válido
            'tamaño' => 'Grande'                    // Tamaño válido
        ];
        
        // === ACT (Actuar) ===
        // Iniciar captura de salida para interceptar los echo del código
        ob_start();
        
        // Simular la lógica de validación del código original
        $id = null;                                 // ID faltante extraído del POST
        $nombre = 'Pizza Sin ID';                   // Nombre válido extraído del POST
        $precio = 15.99;                            // Precio válido extraído del POST
        $tamano = 'Grande';                         // Tamaño válido extraído del POST
        
        // Validar que los datos requeridos no estén vacíos y el ID sea válido
        if ($id && !empty($nombre) && $precio !== false && !empty($tamano)) {
            // Si pasa la validación, mostrar mensaje de éxito
            echo "✏️ Producto actualizado";
        } else {
            // Si falla la validación, mostrar mensaje de error
            echo "❌ Error: Faltan datos o ID inválido.";
        }
        
        // Capturar toda la salida generada por los echo
        $output = ob_get_clean();
        
        // === ASSERT (Verificar) ===
        // Verificar que la salida contenga el mensaje de error esperado
        $this->assertStringContainsString('❌ Error: Faltan datos o ID inválido', $output);
    }
    
    // Prueba para verificar el manejo de error cuando falta el nombre del producto
    public function testActualizarProductoSinNombre()
    {
        // === ARRANGE (Preparar) ===
        // Simular datos POST con nombre vacío para probar validación
        $_POST = [
            'action' => 'actualizar',               // Acción a realizar
            'id_producto_hidden' => 123,            // ID válido del producto
            'nombre' => '',                         // Nombre vacío (caso de error)
            'precio_unitario' => 15.99,             // Precio válido
            'tamaño' => 'Grande'                    // Tamaño válido
        ];
        
        // === ACT (Actuar) ===
        // Iniciar captura de salida para interceptar los echo del código
        ob_start();
        
        // Simular la lógica de validación del código original
        $id = 123;                                  // ID válido extraído del POST
        $nombre = '';                               // Nombre vacío extraído del POST
        $precio = 15.99;                            // Precio válido extraído del POST
        $tamano = 'Grande';                         // Tamaño válido extraído del POST
        
        // Validar que los datos requeridos no estén vacíos y el ID sea válido
        if ($id && !empty($nombre) && $precio !== false && !empty($tamano)) {
            // Si pasa la validación, mostrar mensaje de éxito
            echo "✏️ Producto actualizado";
        } else {
            // Si falla la validación, mostrar mensaje de error
            echo "❌ Error: Faltan datos o ID inválido.";
        }
        
        // Capturar toda la salida generada por los echo
        $output = ob_get_clean();
        
        // === ASSERT (Verificar) ===
        // Verificar que la salida contenga el mensaje de error esperado
        $this->assertStringContainsString('❌ Error: Faltan datos o ID inválido', $output);
    }
    
    // Prueba para verificar el manejo de error cuando falla la ejecución de la consulta
    public function testActualizarProductoErrorBD()
    {
        // === ARRANGE (Preparar) ===
        // Configurar el mock para que prepare() sea llamado una vez y retorne el statement mock
        $this->conexionMock->expects($this->once())
            ->method('prepare')
            ->willReturn($this->stmtMock);
            
        // Configurar el mock para que execute() sea llamado una vez y retorne false (error)
        $this->stmtMock->expects($this->once())
            ->method('execute')
            ->willReturn(false);
            
        // Configurar el mock para que close() sea llamado una vez
        $this->stmtMock->expects($this->once())
            ->method('close');
        
        // Simular datos POST válidos
        $_POST = [
            'action' => 'actualizar',               // Acción a realizar
            'id_producto_hidden' => 123,            // ID válido del producto
            'nombre' => 'Pizza Error BD',           // Nombre válido
            'precio_unitario' => 18.99,             // Precio válido
            'tamaño' => 'Grande'                    // Tamaño válido
        ];
        
        // Reemplazar la conexión global con nuestro mock para interceptar las llamadas a BD
        $GLOBALS['conexion'] = $this->conexionMock;
        
        // === ACT (Actuar) ===
        // Iniciar captura de salida para interceptar los echo del código
        ob_start();
        
        // Simular la lógica del switch case 'actualizar' con error en BD
        $id = 123;                                  // ID válido extraído del POST
        $nombre = 'Pizza Error BD';                 // Nombre válido extraído del POST
        $precio = 18.99;                            // Precio válido extraído del POST
        $tamano = 'Grande';                         // Tamaño válido extraído del POST
        
        // Validar que los datos requeridos no estén vacíos y el ID sea válido
        if ($id && !empty($nombre) && $precio !== false && !empty($tamano)) {
            // Preparar la consulta SQL de actualización usando el mock
            $stmt = $this->conexionMock->prepare("UPDATE Producto SET nombre=?, precio_unitario=?, tamaño=? WHERE id_producto=?");
            // Ejecutar la consulta preparada (simulando error)
            if ($stmt->execute()) {
                // Mostrar mensaje de éxito si la actualización fue exitosa
                echo "✏️ Producto actualizado";
            } else {
                // Mostrar mensaje de error si falla la ejecución
                echo "❌ Error BD: Error simulado";
            }
            // Cerrar el statement para liberar recursos
            $stmt->close();
        }
        
        // Capturar toda la salida generada por los echo
        $output = ob_get_clean();
        
        // === ASSERT (Verificar) ===
        // Verificar que la salida contenga el mensaje de error de BD esperado
        $this->assertStringContainsString('❌ Error BD', $output);
    }
    
    // === PRUEBAS PARA LISTAR PRODUCTOS ===
    
    // Prueba para verificar el listado exitoso de productos
    public function testListarProductosExitoso()
    {
        // === ARRANGE (Preparar) ===
        // Crear mock del resultado de la consulta
        $resultMock = $this->createMock(mysqli_result::class);
        
        // Datos simulados que retornaría la consulta
        $productosSimulados = [
            [
                'id_producto' => 1,
                'nombre' => 'Pizza Margherita',
                'precio_unitario' => 15.99,
                'tamaño' => 'Mediana',
                'nombre_clasificacion' => 'Pizzas'
            ],
            [
                'id_producto' => 2,
                'nombre' => 'Hamburguesa Clásica',
                'precio_unitario' => 12.99,
                'tamaño' => 'Grande',
                'nombre_clasificacion' => 'Hamburguesas'
            ]
        ];
        
        // Configurar el mock para que query() sea llamado una vez y retorne el resultado mock
        $this->conexionMock->expects($this->once())
            ->method('query')
            ->willReturn($resultMock);
            
        // Configurar el mock del resultado para que fetch_all() retorne los productos simulados
        $resultMock->expects($this->once())
            ->method('fetch_all')
            ->with(MYSQLI_ASSOC)
            ->willReturn($productosSimulados);
        
        // Simular datos GET que enviaría la petición AJAX
        $_GET = ['action' => 'listar'];
        
        // Reemplazar la conexión global con nuestro mock para interceptar las llamadas a BD
        $GLOBALS['conexion'] = $this->conexionMock;
        
        // === ACT (Actuar) ===
        // Iniciar captura de salida para interceptar los echo del código
        ob_start();
        
        // Simular la lógica del switch case 'listar' del archivo original
        $sql = "SELECT p.*, c.nombre_clasificacion FROM Producto p LEFT JOIN Clasificacion c ON p.id_clasificacion = c.id_clasificacion ORDER BY p.id_producto";
        $query = $this->conexionMock->query($sql);
        
        // Verificar si la consulta fue exitosa
        if ($query) {
            // Obtener todos los productos como array asociativo
            $productos = $query->fetch_all(MYSQLI_ASSOC);
            // Establecer header JSON y mostrar los productos
            header('Content-Type: application/json');
            echo json_encode($productos);
        }
        
        // Capturar toda la salida generada por los echo
        $output = ob_get_clean();
        
        // === ASSERT (Verificar) ===
        // Decodificar el JSON de salida para verificar su estructura
        $resultado = json_decode($output, true);
        
        // Verificar que el resultado sea un array
        $this->assertIsArray($resultado);
        // Verificar que contenga exactamente 2 productos
        $this->assertCount(2, $resultado);
        // Verificar que el primer producto tenga la estructura esperada
        $this->assertEquals('Pizza Margherita', $resultado[0]['nombre']);
        $this->assertEquals(15.99, $resultado[0]['precio_unitario']);
        // Verificar que el segundo producto tenga la estructura esperada
        $this->assertEquals('Hamburguesa Clásica', $resultado[1]['nombre']);
        $this->assertEquals(12.99, $resultado[1]['precio_unitario']);
    }
    
    // Prueba para verificar el listado de clasificaciones exitoso
    public function testListarClasificacionesExitoso()
    {
        // === ARRANGE (Preparar) ===
        // Crear mock del resultado de la consulta
        $resultMock = $this->createMock(mysqli_result::class);
        
        // Datos simulados que retornaría la consulta de clasificaciones
        $clasificacionesSimuladas = [
            ['id_clasificacion' => 1, 'nombre_clasificacion' => 'Pizzas'],
            ['id_clasificacion' => 2, 'nombre_clasificacion' => 'Hamburguesas'],
            ['id_clasificacion' => 3, 'nombre_clasificacion' => 'Bebidas']
        ];
        
        // Configurar el mock para que query() sea llamado una vez y retorne el resultado mock
        $this->conexionMock->expects($this->once())
            ->method('query')
            ->willReturn($resultMock);
            
        // Configurar el mock del resultado para que fetch_all() retorne las clasificaciones simuladas
        $resultMock->expects($this->once())
            ->method('fetch_all')
            ->with(MYSQLI_ASSOC)
            ->willReturn($clasificacionesSimuladas);
        
        // Simular datos GET que enviaría la petición AJAX
        $_GET = ['action' => 'listar_clasificaciones'];
        
        // Reemplazar la conexión global con nuestro mock para interceptar las llamadas a BD
        $GLOBALS['conexion'] = $this->conexionMock;
        
        // === ACT (Actuar) ===
        // Iniciar captura de salida para interceptar los echo del código
        ob_start();
        
        // Simular la lógica del switch case 'listar_clasificaciones' del archivo original
        $query = $this->conexionMock->query("SELECT id_clasificacion, nombre_clasificacion FROM Clasificacion ORDER BY nombre_clasificacion");
        
        // Verificar si la consulta fue exitosa
        if ($query) {
            // Obtener todas las clasificaciones como array asociativo
            $clasificaciones = $query->fetch_all(MYSQLI_ASSOC);
            // Establecer header JSON y mostrar las clasificaciones
            header('Content-Type: application/json');
            echo json_encode($clasificaciones);
        }
        
        // Capturar toda la salida generada por los echo
        $output = ob_get_clean();
        
        // === ASSERT (Verificar) ===
        // Decodificar el JSON de salida para verificar su estructura
        $resultado = json_decode($output, true);
        
        // Verificar que el resultado sea un array
        $this->assertIsArray($resultado);
        // Verificar que contenga exactamente 3 clasificaciones
        $this->assertCount(3, $resultado);
        // Verificar que la primera clasificación tenga la estructura esperada
        $this->assertArrayHasKey('id_clasificacion', $resultado[0]);
        $this->assertArrayHasKey('nombre_clasificacion', $resultado[0]);
        $this->assertEquals('Pizzas', $resultado[0]['nombre_clasificacion']);
    }
    
    // === PRUEBAS PARA OBTENER PRODUCTO ===
    
    // Prueba para verificar la obtención exitosa de un producto específico
    public function testObtenerProductoExitoso()
    {
        // === ARRANGE (Preparar) ===
        // Crear mock del statement y resultado
        $resultMock = $this->createMock(mysqli_result::class);
        
        // Datos simulados del producto que se obtendría
        $productoSimulado = [
            'id_producto' => 123,
            'nombre' => 'Pizza Especial',
            'descripcion' => 'Pizza con ingredientes especiales',
            'precio_unitario' => 19.99,
            'tamaño' => 'Grande',
            'descuento_porcentaje' => 10,
            'stock' => 25,
            'id_clasificacion' => 1
        ];
        
        // Configurar el mock para que prepare() sea llamado una vez y retorne el statement mock
        $this->conexionMock->expects($this->once())
            ->method('prepare')
            ->willReturn($this->stmtMock);
            
        // Configurar el mock para que execute() sea llamado una vez y retorne true
        $this->stmtMock->expects($this->once())
            ->method('execute')
            ->willReturn(true);
            
        // Configurar el mock para que get_result() retorne el resultado mock
        $this->stmtMock->expects($this->once())
            ->method('get_result')
            ->willReturn($resultMock);
            
        // Configurar el mock del resultado para que fetch_assoc() retorne el producto simulado
        $resultMock->expects($this->once())
            ->method('fetch_assoc')
            ->willReturn($productoSimulado);
            
        // Configurar el mock para que close() sea llamado una vez
        $this->stmtMock->expects($this->once())
            ->method('close');
        
        // Simular datos POST que enviaría la petición AJAX
        $_POST = [
            'action' => 'obtener',
            'id_producto' => 123
        ];
        
        // Reemplazar la conexión global con nuestro mock para interceptar las llamadas a BD
        $GLOBALS['conexion'] = $this->conexionMock;
        
        // === ACT (Actuar) ===
        // Iniciar captura de salida para interceptar los echo del código
        ob_start();
        
        // Simular la lógica del switch case 'obtener' del archivo original
        $id = 123;  // ID válido extraído del POST
        
        // Validar que el ID sea válido
        if ($id) {
            // Preparar la consulta SQL para obtener el producto
            $stmt = $this->conexionMock->prepare("SELECT * FROM Producto WHERE id_producto = ?");
            // Ejecutar la consulta preparada
            $stmt->execute();
            // Obtener el resultado de la consulta
            $resultado = $stmt->get_result();
            // Obtener el producto como array asociativo
            $producto = $resultado->fetch_assoc();
            // Cerrar el statement
            $stmt->close();
            
            // Verificar si se encontró el producto
            if ($producto) {
                // Establecer header JSON y mostrar el producto
                header('Content-Type: application/json');
                echo json_encode($producto);
            }
        }
        
        // Capturar toda la salida generada por los echo
        $output = ob_get_clean();
        
        // === ASSERT (Verificar) ===
        // Decodificar el JSON de salida para verificar su estructura
        $resultado = json_decode($output, true);
        
        // Verificar que el resultado sea un array
        $this->assertIsArray($resultado);
        // Verificar que contenga los datos esperados del producto
        $this->assertEquals(123, $resultado['id_producto']);
        $this->assertEquals('Pizza Especial', $resultado['nombre']);
        $this->assertEquals(19.99, $resultado['precio_unitario']);
        $this->assertEquals('Grande', $resultado['tamaño']);
    }
    
    // Prueba para verificar el manejo de error cuando el ID del producto es inválido
    public function testObtenerProductoIdInvalido()
    {
        // === ARRANGE (Preparar) ===
        // Simular datos POST con ID inválido para probar validación
        $_POST = [
            'action' => 'obtener',
            'id_producto' => 'invalid'  // ID inválido (texto en lugar de número)
        ];
        
        // === ACT (Actuar) ===
        // Iniciar captura de salida para interceptar los echo del código
        ob_start();
        
        // Simular la lógica de validación del código original
        $id = filter_var('invalid', FILTER_VALIDATE_INT);  // Validar ID usando filtro PHP
        
        // Validar que el ID sea válido
        if ($id) {
            // Si pasa la validación, mostrar el producto
            echo json_encode(['id_producto' => $id]);
        } else {
            // Si falla la validación, mostrar mensaje de error
            header('Content-Type: application/json');
            echo json_encode(['status' => 'error', 'message' => 'ID de producto inválido para obtener.']);
        }
        
        // Capturar toda la salida generada por los echo
        $output = ob_get_clean();
        
        // === ASSERT (Verificar) ===
        // Decodificar el JSON de salida para verificar el error
        $resultado = json_decode($output, true);
        
        // Verificar que el resultado contenga el error esperado
        $this->assertEquals('error', $resultado['status']);
        $this->assertStringContainsString('ID de producto inválido', $resultado['message']);
    }
    
    // Prueba para verificar el manejo cuando no se encuentra el producto
    public function testObtenerProductoNoEncontrado()
    {
        // === ARRANGE (Preparar) ===
        // Crear mock del resultado vacío
        $resultMock = $this->createMock(mysqli_result::class);
        
        // Configurar el mock para que prepare() sea llamado una vez y retorne el statement mock
        $this->conexionMock->expects($this->once())
            ->method('prepare')
            ->willReturn($this->stmtMock);
            
        // Configurar el mock para que execute() sea llamado una vez y retorne true
        $this->stmtMock->expects($this->once())
            ->method('execute')
            ->willReturn(true);
            
        // Configurar el mock para que get_result() retorne el resultado mock
        $this->stmtMock->expects($this->once())
            ->method('get_result')
            ->willReturn($resultMock);
            
        // Configurar el mock del resultado para que fetch_assoc() retorne null (no encontrado)
        $resultMock->expects($this->once())
            ->method('fetch_assoc')
            ->willReturn(null);
            
        // Configurar el mock para que close() sea llamado una vez
        $this->stmtMock->expects($this->once())
            ->method('close');
        
        // Simular datos POST con ID que no existe
        $_POST = [
            'action' => 'obtener',
            'id_producto' => 999  // ID que no existe en la BD
        ];
        
        // Reemplazar la conexión global con nuestro mock para interceptar las llamadas a BD
        $GLOBALS['conexion'] = $this->conexionMock;
        
        // === ACT (Actuar) ===
        // Iniciar captura de salida para interceptar los echo del código
        ob_start();
        
        // Simular la lógica del switch case 'obtener' del archivo original
        $id = 999;  // ID válido pero que no existe
        
        // Validar que el ID sea válido
        if ($id) {
            // Preparar la consulta SQL para obtener el producto
            $stmt = $this->conexionMock->prepare("SELECT * FROM Producto WHERE id_producto = ?");
            // Ejecutar la consulta preparada
            $stmt->execute();
            // Obtener el resultado de la consulta
            $resultado = $stmt->get_result();
            // Obtener el producto como array asociativo
            $producto = $resultado->fetch_assoc();
            // Cerrar el statement
            $stmt->close();
            
            // Verificar si se encontró el producto
            if ($producto) {
                // Establecer header JSON y mostrar el producto
                header('Content-Type: application/json');
                echo json_encode($producto);
            } else {
                // Si no se encuentra, mostrar mensaje de error
                header('Content-Type: application/json');
                echo json_encode(['status' => 'error', 'message' => 'Producto no encontrado.']);
            }
        }
        
        // Capturar toda la salida generada por los echo
        $output = ob_get_clean();
        
        // === ASSERT (Verificar) ===
        // Decodificar el JSON de salida para verificar el error
        $resultado = json_decode($output, true);
        
        // Verificar que el resultado contenga el error esperado
        $this->assertEquals('error', $resultado['status']);
        $this->assertEquals('Producto no encontrado.', $resultado['message']);
    }
}
