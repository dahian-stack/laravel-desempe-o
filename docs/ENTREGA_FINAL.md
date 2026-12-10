# Entrega final · API MEDIAPRO

Esta rama agrega tres piezas del instructivo sin tocar la API v1 existente:
la **API v2**, los **reportes exportables** y la **documentación** de todo.

## 1. Instalar las librerías de los reportes

    composer require phpoffice/phpspreadsheet barryvdh/laravel-dompdf
    composer dump-autoload

Si no se instalan, los endpoints responden 503 con el comando exacto que falta,
así que nada más se rompe.

## 2. Reportes exportables (v1)

| Metodo | Ruta | Que devuelve |
|--------|------|--------------|
| GET | /api/v1/reportes/producciones/excel | Archivo .xlsx con dos hojas: Producciones y Resumen |
| GET | /api/v1/reportes/producciones/pdf | Archivo .pdf con formato de la marca |

Ambos requieren token de administrador y aceptan los mismos filtros:

    buscar, estado, etapa, tipo, cliente_id, desde, hasta

Ejemplo:

    curl -H "Authorization: Bearer TOKEN" \
      "https://imagenescreativas.online/api/v1/reportes/producciones/excel?estado=Activa&desde=2026-01-01&hasta=2026-12-31" \
      -o producciones.xlsx

El rango de fechas se aplica sobre Fecha_inicio. El PDF lleva el encabezado de
la marca, las tarjetas de indicadores y la tabla completa de producciones.

## 3. API v2

Ruta base: /api/v2. La v1 no cambia en nada.

| Metodo | Ruta | Uso |
|--------|------|-----|
| GET | /api/v2/ | Bienvenida y lista de cambios frente a la v1 |
| GET | /api/v2/producciones | Listado paginado con contrato nuevo |
| GET | /api/v2/producciones/{id} | Detalle de una producción |

Cambios de contrato frente a la v1:

| Aspecto | v1 | v2 |
|---------|----|----|
| Paginacion | meta + links de Laravel | objeto pagination con has_more |
| Presupuesto | inicial y gastado | inicial, gastado, restante, porcentaje_usado, moneda |
| Fechas | texto plano | objeto fechas con inicio, fin y dias_restantes en ISO-8601 |
| Alertas | no existen | arreglo alertas: presupuesto_excedido, presupuesto_al_limite, fecha_vencida |
| Orden | fijo por ID | parametro sort con "-" para descendente |
| Tamano de pagina | 10 fijo | parametro per_page de 1 a 100 |

Ejemplo:

    curl -H "Authorization: Bearer TOKEN" \
      "https://imagenescreativas.online/api/v2/producciones?per_page=5&sort=-fecha_inicio"

## 4. Documentación en Scramble

Scramble ya está instalado. Los controladores nuevos llevan la anotación @group
("v2 · Producciones" y "v1 · Reportes"), así que en /docs/api aparecen como
grupos separados de la v1. Si la documentación está cacheada:

    php artisan scramble:cache --clear

## 5. Colección de Bruno

1. En Bruno, clic derecho sobre la colección > New Folder > llamarla v2.
2. Dentro, crear las peticiones GET /api/v2/producciones y GET /api/v2/producciones/:id.
3. En la pestaña Auth de cada petición, elegir Bearer Token y usar la variable
   {{token}} que ya usa la carpeta v1.
4. La carpeta v1 se queda exactamente como está.

## 6. Prueba rápida

    php artisan route:list --path=api/v2
    php artisan route:list --path=reportes
    php artisan serve

## 7. Monitoreo

Sentry ya está en composer.json. Para activarlo en el servidor:

    php artisan sentry:publish --dsn=TU_DSN

y en .env:

    SENTRY_LARAVEL_DSN=https://...@sentry.io/...
    SENTRY_TRACES_SAMPLE_RATE=0.2

Los errores de las peticiones que llegan desde la app móvil quedan registrados
con la ruta, el método y el usuario. La app móvil además envía sus propios
errores a Better Stack (ver el README del repo app-flex).
