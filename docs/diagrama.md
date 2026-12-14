# Diagrama de Flujo y Arquitectura - API SolicitudPedido

## 1. Flujo de una petición POST

```mermaid
sequenceDiagram
    participant Cliente as Cliente 
    participant Ruta as routes/api.php
    participant FormRequest as FormRequest 
    participant Controlador as SolicitudPedidoController
    participant Modelo as Modelo SolicitudPedido 
    participant BD as Base de Datos SQLite

    Cliente->>Ruta: POST /api/solicitudes
    Ruta->>FormRequest: Valida datos
    alt Datos inválidos
        FormRequest-->>Cliente: 422 {ok:false, error, detalles}
    else Datos válidos
        FormRequest->>Controlador: Pasa datos validados
        Controlador->>Modelo: DB::transaction() + create()
        Modelo->>BD: INSERT INTO solicitud_pedidos
        BD-->>Modelo: Registro creado
        Modelo-->>Controlador: Objeto SolicitudPedido
        Controlador-->>Cliente: 201 {ok:true, data}
    end
```

 ## 2. Arquitectura MVC

 ```mermaid 
graph TD
    A[Cliente HTTP] -->|Request JSON| B[Router - api.php]
    B --> C{FormRequest}
    C -->|Inválido| D[Respuesta 422]
    C -->|Válido| E[Controller]
    E -->|DB::transaction| F[Model SolicitudPedido]
    F -->|Eloquent ORM| G[(SQLite DB)]
    G -->|Datos| F
    F --> E
    E -->|JSON Response| A
```