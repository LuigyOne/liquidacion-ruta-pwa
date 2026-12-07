<div align="center">

  <img src="assets/logo-svdist.jpg" alt="Logo" width="180" />

  <h1>🚚 Liquidación Diaria de Ruta (PWA)</h1>

  <p>

    <strong>Aplicación Web Progresiva (Mobile-First) y Panel Administrativo para el control de inventario valorizado en ruta, cuadre de caja diario, cartera y generación automática de comprobantes PDF.</strong>

  </p>



  <p>

    <img src="https://img.shields.io/badge/PHP-8.1%2B-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP" />

    <img src="https://img.shields.io/badge/MySQL-8.0%20%2F%20MariaDB-4479A1?style=for-the-badge&logo=mysql&logoColor=white" alt="MySQL" />

    <img src="https://img.shields.io/badge/JavaScript-Vanilla%20ES6+-F7DF1E?style=for-the-badge&logo=javascript&logoColor=black" alt="JavaScript" />

    <img src="https://img.shields.io/badge/PWA-Service%20Worker-5A0FC8?style=for-the-badge&logo=pwa&logoColor=white" alt="PWA" />

    <img src="https://img.shields.io/badge/PDF-Dompdf-E34F26?style=for-the-badge&logo=adobeacrobatreader&logoColor=white" alt="Dompdf" />

  </p>

</div>



---



## 📋 Descripción General



**Liquidación Diaria de Ruta** es una herramienta auxiliar diseñada para operaciones de distribución comercial. Permite a vendedores, choferes y supervisores registrar desde cualquier smartphone, tablet o PC el movimiento físico-valorizado de mercadería y el flujo de efectivo diario por ruta, calculando diferencias de caja en tiempo real y generando respaldos imprimibles en PDF con numeración única.



### ✨ Características Principales



* 📱 **Diseño Mobile-First & PWA Instalable:** Interfaz compacta con *placeholders* integrados para maximizar el área útil en pantallas pequeñas, soporte `manifest.json` y `Service Worker` (`sw.js`).

* 📦 **Control de Inventario Valorizado:** Cálculo automático (`Cantidad × Precio Unitario`) o ingreso directo de montos para *Saldo Inicial*, *Carga del Día* y *Retorno Final*.

* 🔄 **Gestión de Devoluciones y Cambios:** Registro detallado por cliente, producto o motivo con impacto directo sobre la venta neta.

* 💳 **Control de Cartera, Bancos y Gastos:** Desglose de créditos otorgados en el día (fiado), cobros de cartera anterior, transferencias/depósitos bancarios y gastos operativos de ruta.

* 🧮 **Cuadre de Caja en Tiempo Real:** Resumen permanente que compara el **Efectivo Teórico** contra el **Efectivo Físico Entregado**, alertando cualquier descuadre al instante.

* 📄 **Comprobantes PDF e Historial:** Generación de liquidaciones en PDF mediante `dompdf/dompdf` e historial consultable con estado de cuadre.

* 📊 **Módulo Administrativo (`/admin`):** Panel gerencial con vistas de **Historial**, **Sustento** y **Proyección** para auditoría y control financiero.



---



## 🧮 Lógica de Cálculo Financiero



```text

Mercadería Disponible = Saldo Inicial + Carga del Día

Venta Neta del Día    = Mercadería Disponible - Retorno Final - Devoluciones

Efectivo Teórico      = Venta Neta + Cobros Anteriores - Créditos Hoy - Depósitos - Gastos

Diferencia de Caja    = Efectivo Físico Entregado - Efectivo Teórico

```



---



## 📸 Galería de Capturas



### 1. Operación en Ruta (Smartphone, Tablet y Escritorio)



| Vista Móvil (Android) | Vista Tablet (iPad) | Vista Escritorio (Inventario) |

| :---: | :---: | :---: |

| <img src="docs/screenshots/android1.jpg" width="240" alt="Vista Android" /> | <img src="docs/screenshots/ipad1.PNG" width="280" alt="Vista iPad" /> | <img src="docs/screenshots/pc_inventario.png" width="320" alt="Inventario PC" /> |



| Cuadre de Caja (PC) | Devoluciones y Cambios | Historial de Liquidaciones |

| :---: | :---: | :---: |

| <img src="docs/screenshots/pc_caja.png" width="280" alt="Caja PC" /> | <img src="docs/screenshots/pc_devolucion.png" width="280" alt="Devoluciones PC" /> | <img src="docs/screenshots/pc_historial.png" width="280" alt="Historial PC" /> |



### 2. Módulo Administrativo (`/admin`)



| Panel Admin (Escritorio) | Auditoría y Sustentos (iPad) | Supervisión Móvil (Android) |

| :---: | :---: | :---: |

| <img src="docs/screenshots/pc_admin_1.png" width="320" alt="Admin PC" /> | <img src="docs/screenshots/ipad_admin1.PNG" width="280" alt="Admin iPad" /> | <img src="docs/screenshots/android_admin1.jpg" width="240" alt="Admin Android" /> |



> 📂 *Puedes explorar todas las pantallas adicionales (Créditos, Cobros, Depósitos, Gastos y vistas de Proyección) directamente en la carpeta [`docs/screenshots/`](docs/screenshots/).*



---



## 🗂️ Estructura del Proyecto



```text

├── admin/               # Panel administrativo (Historial, Sustento, Proyección)

├── api/                 # Endpoints REST en PHP (guardar.php, listar.php, db.example.php)

├── assets/              # Logotipos e íconos PWA (192x192, 512x512)

├── database/            # Script SQL con la estructura de tablas (schema.sql)

├── docs/screenshots/    # Capturas responsivas (Android, iPad y PC)

├── pdf/                 # Generador de comprobantes PDF (Dompdf)

├── composer.json        # Dependencias PHP (dompdf/dompdf)

├── index.php            # Interfaz principal PWA

├── manifest.json        # Manifiesto de instalación Web App

└── sw.js                # Service Worker para caché offline

```



---



## 🚀 Instalación y Despliegue Local



### Requisitos Previos

* PHP 8.0 o superior (Laragon, XAMPP o servidor Linux Nginx/Apache)

* MySQL 5.7+ / MariaDB 10.4+

* [Composer](https://getcomposer.org/)



### Pasos de Instalación



1. **Clonar el repositorio:**

   ```bash

   git clone https://github.com/TU-USUARIO/liquidacion-ruta-pwa.git

   cd liquidacion-ruta-pwa

   ```



2. **Instalar dependencias (Dompdf):**

   ```bash

   composer install

   ```



3. **Crear la base de datos e importar estructura:**

   * Crea la base de datos `liquidacion_rutas` en MySQL / phpMyAdmin.

   * Importa el archivo `database/schema.sql`.



4. **Configurar conexión a base de datos:**

   * Duplica el archivo `api/db.example.php` y renómbralo a `api/db.php`:

   ```bash

   cp api/db.example.php api/db.php

   ```

   * Edita `$host`, `$db`, `$user` y `$pass` según tu entorno local.



5. **Ejecutar:**

   * Abre `http://localhost/liquidacion-ruta-pwa/` en tu navegador (o instálalo como App desde Chrome/Safari en móvil).



---



## 📄 Licencia



Distribuido bajo la licencia **MIT**. Consulta el archivo `LICENSE` para más información.