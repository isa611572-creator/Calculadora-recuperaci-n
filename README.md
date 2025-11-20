# Calculadora con Historial CRUD

Proyecto web de calculadora con funcionalidad de historial que permite crear, leer y eliminar operaciones realizadas. Desarrollado con PHP, MySQL, HTML, CSS, JavaScript y Bootstrap.

## Características

- ✅ Calculadora funcional con operaciones básicas (suma, resta, multiplicación, división)
- ✅ Historial de operaciones guardado en base de datos MySQL
- ✅ Interfaz moderna y responsive con Bootstrap 5
- ✅ Operaciones CRUD (Create, Read, Delete) para el historial
- ✅ Soporte para teclado
- ✅ Diseño atractivo con gradientes y animaciones

## Requisitos

- XAMPP (o cualquier servidor con PHP y MySQL)
- PHP 7.4 o superior
- MySQL 5.7 o superior
- Navegador web moderno

## Instalación

1. **Clonar o descargar el proyecto** en la carpeta `htdocs` de XAMPP:
   ```
   C:\xampp\htdocs\calculadora
   ```

2. **Crear la base de datos**:
   - Abre phpMyAdmin (http://localhost/phpmyadmin)
   - Importa el archivo `database.sql` o ejecuta el script SQL manualmente

3. **Configurar la conexión** (si es necesario):
   - Edita el archivo `config.php` si tus credenciales de MySQL son diferentes:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_USER', 'root');
   define('DB_PASS', '');
   define('DB_NAME', 'calculadora_db');
   ```

4. **Iniciar el servidor**:
   - Inicia Apache y MySQL desde el panel de control de XAMPP

5. **Abrir en el navegador**:
   ```
   http://localhost/calculadora
   ```

## Estructura del Proyecto

```
calculadora/
│
├── api/
│   ├── historial.php          # API para CRUD del historial
│   └── limpiar_historial.php  # API para limpiar todo el historial
│
├── css/
│   └── style.css              # Estilos personalizados
│
├── js/
│   ├── calculadora.js         # Lógica de la calculadora
│   └── historial.js           # Lógica del historial (CRUD)
│
├── config.php                 # Configuración de la base de datos
├── database.sql               # Script de creación de la base de datos
├── index.html                 # Página principal
└── README.md                  # Este archivo
```

## Funcionalidades

### Calculadora
- Operaciones básicas: suma (+), resta (-), multiplicación (×), división (÷)
- Botones: C (limpiar todo), CE (limpiar entrada), Backspace (borrar último dígito)
- Soporte para decimales
- Validación de división por cero
- Soporte para teclado

### Historial
- **Crear (C)**: Cada operación se guarda automáticamente en la base de datos
- **Leer (R)**: Muestra todas las operaciones guardadas ordenadas por fecha
- **Eliminar (D)**: Permite eliminar operaciones individuales o limpiar todo el historial
- Muestra la operación, resultado y fecha/hora
- Interfaz responsive con scroll para muchos elementos

## Uso

1. **Realizar cálculos**: Usa los botones o el teclado para ingresar números y operaciones
2. **Ver historial**: Todas las operaciones se guardan automáticamente y aparecen en el panel derecho
3. **Eliminar operación**: Haz clic en el botón de eliminar (🗑️) junto a cualquier operación
4. **Limpiar todo**: Usa el botón "Limpiar Todo" en el encabezado del historial

## Tecnologías Utilizadas

- **Backend**: PHP 7.4+
- **Base de Datos**: MySQL
- **Frontend**: HTML5, CSS3, JavaScript (ES6+)
- **Framework CSS**: Bootstrap 5.3.0
- **Iconos**: Bootstrap Icons

## API Endpoints

### GET `/api/historial.php`
Obtiene todo el historial de operaciones.

**Respuesta:**
```json
{
  "success": true,
  "data": [
    {
      "id": 1,
      "operacion": "10 + 5",
      "resultado": 15,
      "fecha_creacion": "2024-01-01 12:00:00"
    }
  ]
}
```

### POST `/api/historial.php`
Guarda una nueva operación en el historial.

**Body:**
```json
{
  "operacion": "10 + 5",
  "resultado": 15
}
```

### DELETE `/api/historial.php`
Elimina una operación del historial.

**Body:**
```json
{
  "id": 1
}
```

### POST `/api/limpiar_historial.php`
Limpia todo el historial.

## Personalización

Puedes personalizar el proyecto editando:
- `css/style.css`: Colores, estilos y animaciones
- `config.php`: Configuración de la base de datos
- `js/calculadora.js`: Lógica de la calculadora
- `js/historial.js`: Lógica del historial

## Solución de Problemas

**Error de conexión a la base de datos:**
- Verifica que MySQL esté corriendo en XAMPP
- Revisa las credenciales en `config.php`
- Asegúrate de que la base de datos `calculadora_db` existe

**No se guardan las operaciones:**
- Verifica los permisos de escritura en la base de datos
- Revisa la consola del navegador para errores JavaScript
- Verifica que los archivos PHP estén en la carpeta correcta

## Licencia

Este proyecto es de código abierto y está disponible para uso educativo y personal.

## Autor

Desarrollado como proyecto educativo de calculadora con historial CRUD.



