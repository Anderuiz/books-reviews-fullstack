BOOKS & REVIEWS - FULLSTACK APPLICATION

ENLACE VIDEO 
https://youtu.be/VJLvmIUQazg

Aplicación Fullstack desarrollada como prueba técnica utilizando:

- Backend: Symfony 6 + Doctrine ORM
- Frontend Web: Vue 3 (Composition API)
- Mobile: React Native + Expo Router
- Base de datos: MySQL
- Arquitectura: API RESTful desacoplada

La aplicación permite gestionar libros y sus reseñas (reviews), incluyendo cálculo automático de promedio de calificaciones y total de reseñas por libro, tanto en Web como en Mobile.


============================================================
FUNCIONALIDADES IMPLEMENTADAS
============================================================

GESTIÓN DE LIBROS
- Crear libro
- Listar libros
- Obtener detalle de libro
- Actualizar libro
- Eliminar libro
- Mostrar promedio de calificaciones (average_rating)
- Mostrar total de reseñas asociadas (reviewsCount)
- Actualización automática del rating después de crear o eliminar reviews

GESTIÓN DE REVIEWS
- Crear review
- Listar reviews por libro
- Obtener review por ID
- Eliminar review
- Validación de rating (1–5)
- Validación de comentario no vacío
- Asociación obligatoria a un libro existente
- Recalculo automático del promedio al agregar/eliminar
- Refresco automático en Vue y React Native después de cambios


============================================================
FUNCIONALIDAD MOBILE (REACT NATIVE + EXPO)
============================================================

La aplicación móvil permite:

- Listar libros
- Ver detalle del libro
- Visualizar promedio y cantidad de reviews
- Crear review con validaciones
- Eliminar review
- Recalcular rating en tiempo real
- Refrescar datos directamente desde el backend después de cada acción

Validaciones en Mobile:
- Comentario no vacío
- Rating obligatorio
- Rating numérico
- Rating entre 1 y 5
- Manejo de errores HTTP
- Alertas de éxito y error


============================================================
ARQUITECTURA DEL PROYECTO
============================================================

api-books/
│
├── backend/                 # API Symfony
│   ├── src/
│   │   ├── Controller/
│   │   ├── Entity/
│   │   ├── Repository/
│   │   └── DataFixtures/
│   ├── migrations/
│   ├── config/
│   └── .env
│
├── frontend/                # Aplicación Vue 3
│   ├── src/
│   └── vite.config.js
│
└── mobile/                  # React Native + Expo
    ├── app/
    ├── components/
    └── package.json


============================================================
REQUISITOS PREVIOS
============================================================

BACKEND
- PHP 8.1+
- Composer
- Symfony CLI (opcional pero recomendado)
- MySQL 8+
- Extensiones PHP:
  - pdo_mysql
  - intl
  - mbstring

FRONTEND (VUE)
- Node.js 18+
- npm o yarn

MOBILE (REACT NATIVE)
- Node.js 18+
- Expo CLI
- Android Studio o Expo Go


============================================================
INSTALACIÓN BACKEND
============================================================

1. Entrar a la carpeta backend:

cd backend

2. Instalar dependencias:

composer install

3. Configurar variables de entorno en el archivo .env:

DATABASE_URL="mysql://usuario:password@127.0.0.1:3306/books_db"

4. Crear base de datos:

php bin/console doctrine:database:create

5. Ejecutar migraciones:

php bin/console doctrine:migrations:migrate

6. Cargar datos de prueba (fixtures):

php bin/console doctrine:fixtures:load

7. Ejecutar servidor:

Con Symfony CLI:
symfony serve

O alternativamente:
php -S localhost:8000 -t public

Backend disponible en:
http://localhost:8000


============================================================
INSTALACIÓN FRONTEND (VUE 3)
============================================================

1. Ir a la carpeta frontend:

cd frontend

2. Instalar dependencias:

npm install

3. Ejecutar aplicación:

npm run dev

Frontend disponible en:
http://localhost:5173


============================================================
INSTALACIÓN MOBILE (REACT NATIVE + EXPO)
============================================================

1. Ir a la carpeta mobile:

cd mobile

2. Instalar dependencias:

npm install

3. Ejecutar aplicación:

npx expo start

Para Android Emulator usar:
http://10.0.2.2:8000

Para dispositivo físico usar tu IP local:
http://TU_IP_LOCAL:8000


============================================================
ENDPOINTS DE LA API
============================================================

BOOKS

GET /api/books
Obtiene todos los libros.
Respuesta incluye:
- id
- title
- author
- published_year
- average_rating
- reviewsCount

GET /api/books/{id}
Obtiene un libro por ID incluyendo promedio y total de reviews.

POST /api/books
Body:
{
  "title": "Clean Code",
  "author": "Robert C. Martin",
  "published_year": 2008
}

PUT /api/books/{id}
Actualiza un libro existente.

DELETE /api/books/{id}
Elimina un libro.


REVIEWS

GET /api/books/{id}/reviews
Obtiene todas las reviews asociadas a un libro.

GET /api/reviews/{id}
Obtiene una review por ID.

POST /api/books/{id}/reviews
Body:
{
  "rating": 5,
  "comment": "Excelente libro"
}

Validaciones:
- Rating debe estar entre 1 y 5
- Comentario no puede estar vacío
- El libro debe existir

DELETE /api/reviews/{id}
Elimina una review.


============================================================
LÓGICA TÉCNICA IMPLEMENTADA
============================================================

BACKEND
- Uso de QueryBuilder para cálculo de promedio y conteo
- AVG(r.rating) para promedio
- COUNT(r.id) para total de reviews
- LEFT JOIN para incluir libros sin reviews
- GROUP BY b.id
- Relaciones:
  - Book → OneToMany → Review
  - Review → ManyToOne → Book
- Manejo correcto de códigos HTTP:
  - 200 OK
  - 201 Created
  - 400 Bad Request
  - 404 Not Found

FRONTEND WEB Y MOBILE
- Refresco automático después de crear/eliminar
- Validaciones en cliente
- Manejo de errores HTTP
- Render condicional cuando no hay reviews
- Recalculo dinámico del rating
- Manejo de estado con hooks (React)
- Composition API (Vue)


============================================================
CORS
============================================================

Se utiliza nelmio/cors-bundle para permitir conexión desde:

- Vue (localhost:5173)
- Expo / Mobile

Configurado en:
config/packages/nelmio_cors.yaml


============================================================
DATOS DE PRUEBA
============================================================

Se incluyen fixtures para:
- Libros de ejemplo
- Reviews asociadas

Recargar datos:

php bin/console doctrine:fixtures:load


============================================================
DECISIONES TÉCNICAS
============================================================

- Arquitectura REST desacoplada
- Backend independiente del frontend
- Cliente Web y Mobile consumen la misma API
- Validaciones en backend y frontend
- Separación clara de responsabilidades
- Código estructurado y mantenible

