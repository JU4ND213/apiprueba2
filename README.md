# Flutter Store - App de Productos

Esta es una **aplicación Flutter** que permite gestionar **productos y categorías** a través de un backend en PHP/MySQL.

---

## 🚀 Características

- Pantalla de inicio (`HomeScreen`) con bienvenida y acceso al menú principal.
- Menú principal (`MenuScreen`) con acceso a:
  - Listado de productos
  - Gestión de categorías
  - Formularios para agregar o editar productos
- Integración con **API en PHP** para:
  - Registrar, listar, editar y eliminar productos
  - Registrar, listar, editar y eliminar categorías
- Interfaz limpia y funcional para dispositivos Android/iOS.

---

## 💻 Instalación

1. Clonar el repositorio:
   ```bash
   git clone https://github.com/JU4ND213/apiprueba2.git
   cd flutter_store
   ```
Instalar dependencias de Flutter:
```bash
flutter pub get
```

Ejecutar la aplicación en tu emulador o dispositivo:
```bash
flutter run
```
🛠 Backend

La aplicación requiere un backend en PHP/MySQL.

Endpoints disponibles:

api/categorias.php → CRUD de categorías

api/productos.php → CRUD de productos

Nota: Asegúrate de configurar la conexión a la base de datos en el archivo PHP correspondiente.
