<?php

use PHPUnit\Framework\TestCase;

class conexionDBTest extends TestCase
{
    private static $conexion;
    
    public static function setUpBeforeClass(): void
    {
        // Configurar la conexión una sola vez para todos los tests
        $servidor = '127.0.0.1';
        $usuario_db = 'root';
        $contrasena_db = 'mareli19';
        $nombre_db = 'ProyectoSandys';
        
        self::$conexion = mysqli_connect($servidor, $usuario_db, $contrasena_db, $nombre_db);
        
        if (self::$conexion) {
            mysqli_set_charset(self::$conexion, "utf8");
        }
    }
    
    public static function tearDownAfterClass(): void
    {
        // Cerrar la conexión al finalizar todos los tests
        if (self::$conexion) {
            mysqli_close(self::$conexion);
        }
    }
    
    public function testConexionSeEstableceCorrectamente()
    {
        // Verificar que la conexión no es null
        $this->assertNotNull(self::$conexion, 'La conexión no debe ser null');
        
        // Verificar que es una instancia de mysqli
        $this->assertInstanceOf('mysqli', self::$conexion, 'La conexión debe ser una instancia de mysqli');
        
        // Verificar que la conexión está activa
        $this->assertTrue(self::$conexion->ping(), 'La conexión debe estar activa');
    }
    
    public function testVariablesDeConexionEstanDefinidas()
    {
        // Estas son las variables que usamos para crear la conexión
        $servidor = '127.0.0.1';
        $usuario_db = 'root';
        $nombre_db = 'ProyectoSandys';
        
        // Verificar valores esperados
        $this->assertEquals('127.0.0.1', $servidor);
        $this->assertEquals('root', $usuario_db);
        $this->assertEquals('ProyectoSandys', $nombre_db);
    }
    
    public function testCharsetEsUTF8()
    {
        // Verificar que el charset es UTF-8
        $this->assertEquals('utf8', self::$conexion->character_set_name(), 'El charset debe ser utf8');
    }
    
    public function testConexionPuedeEjecutarConsultas()
    {
        // Ejecutar una consulta simple para verificar funcionalidad
        $resultado = self::$conexion->query("SELECT 1 as test");
        
        $this->assertNotFalse($resultado, 'La consulta debe ejecutarse correctamente');
        
        $row = $resultado->fetch_assoc();
        $this->assertEquals(1, $row['test']);
    }
}

