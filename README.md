# De Campo a Campo Challenge

Aplicación Dockerizada de ejemplo con:
- Backend PHP/Apache en `back-challenge`
- Frontend estático servido por Nginx en `front-challenge`
- Base de datos MySQL inicializada con `back-challenge/database/init.sql`

## Requisitos

- Docker
- Docker Compose
- Git (para clonar el repositorio)

## Estructura del proyecto

- `docker-compose.yml` - define los servicios `db`, `backend` y `frontend`
- `back-challenge/` - API REST en PHP
- `front-challenge/` - aplicación frontend estática
- `.env` - configuración de puertos, base de datos y variables de entorno

## Configuración inicial

1. Clona el repositorio:
   ```bash
   git clone <url-del-repositorio>
   cd de-campo-a-campo-challenge
   ```

2. Renombra el archivo `.env.example` a `.env`.
   - Si no existe, crea uno archivos `.env` con las siguientes variables:
     ```dotenv
     DB_HOST=db
     DB_DATABASE=de_campo_a_campo_db
     DB_USERNAME=de_campo_a_campo_user
     DB_PASSWORD=de_campo_a_campo_pass
     MYSQL_ROOT_PASSWORD=root_pass
     PRECIO_USD=1000
     API_PORT=8088
     FRONTEND_PORT=5177
     ```

3. Ajusta `API_PORT` y `FRONTEND_PORT` si necesitas usar otros puertos.

## Levantar el proyecto

Desde la raíz del proyecto, ejecuta:
```bash
docker compose up -d
```

Esto levantará los siguientes servicios:
- `db` - MySQL 8.0
- `backend` - PHP/Apache con la API
- `frontend` - Nginx sirviendo la interfaz

## Verificar que esté en funcionamiento

- Frontend: `http://localhost:5177`
- Backend API: `http://localhost:8088/products`

> Nota: si cambias los puertos en `.env`, usa los nuevos valores en las URLs.

## Comandos útiles

- Ver logs:
  ```bash
  docker compose logs -f
  ```

- Detener y eliminar contenedores:
  ```bash
  docker compose down
  ```

- Reiniciar servicios:
  ```bash
  docker compose restart
  ```

## Detalles adicionales

- El backend usa Composer y copia los archivos de `back-challenge` dentro del contenedor.
- El frontend usa `front-challenge/docker-entrypoint.sh` para generar `js/config.js` con la variable `API_BASE_URL`.
- La base de datos se inicializa con `back-challenge/database/init.sql`.
