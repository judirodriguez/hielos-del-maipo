# Documentación de Endpoints - API Hielos del Maipo

Base URL: `http://localhost:8000/api`

| # | Método | Ruta | Descripción | Request Body (JSON) | Response Exitosa | Códigos de Error |
|---|---|---|---|---|---|---|
| 1 | GET | `/solicitudes` | Lista paginada de solicitudes (filtros opcionales: `?sector=X&estado=Y`) | — | `200` con `{ok, data, meta}` | — |
| 2 | POST | `/solicitudes` | Crear nueva solicitud | `{nombre, contacto, formato, cantidad, sector, estado?}` | `201` con `{ok, data}` | `422` validación |
| 3 | GET | `/solicitudes/{id}` | Obtener solicitud por ID | — | `200` con `{ok, data}` | `404` no encontrada |
| 4 | PUT | `/solicitudes/{id}` | Actualizar solicitud | `{nombre?, contacto?, formato?, cantidad?, sector?, estado?}` | `200` con `{ok, data}` | `404`, `422` |
| 5 | DELETE | `/solicitudes/{id}` | Eliminar solicitud | — | `204` sin cuerpo | `404` no encontrada |
| 6 | GET | `/solicitudes?sector=X&estado=Y` | Filtrar por sector y estado (incluido en ruta 1) | — | `200` con `{ok, data, meta}` | — |

## Ejemplos de Request/Response

### POST /api/solicitudes
**Request:**
```json
{
  "nombre": "María Pérez",
  "contacto": "maria@example.com",
  "formato": "Bolsa 5 kg",
  "cantidad": 10,
  "sector": "Centro"
}