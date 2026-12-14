<?php

namespace Tests\Feature;

use App\Models\SolicitudPedido;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SolicitudPedidoTest extends TestCase
{
    use RefreshDatabase;

    private array $datosValidos = [
        'nombre' => 'Cliente Prueba',
        'contacto' => 'cliente@example.com',
        'formato' => 'Bolsa 10 kg',
        'cantidad' => 5,
        'sector' => 'Centro',
    ];

    public function test_lista_solicitudes(): void
    {
        SolicitudPedido::create($this->datosValidos);

        $response = $this->getJson('/api/solicitudes');

        $response->assertStatus(200)
                 ->assertJson(['ok' => true])
                 ->assertJsonCount(1, 'data');
    }

    public function test_crear_solicitud_valida(): void
    {
        $response = $this->postJson('/api/solicitudes', $this->datosValidos);

        $response->assertStatus(201)
                 ->assertJson(['ok' => true])
                 ->assertJsonFragment(['nombre' => 'Cliente Prueba']);

        $this->assertDatabaseHas('solicitud_pedidos', [
            'nombre' => 'Cliente Prueba',
            'cantidad' => 5,
        ]);
    }

    public function test_crear_solicitud_invalida(): void
    {
        $response = $this->postJson('/api/solicitudes', [
            'nombre' => '',
            'cantidad' => 0,
        ]);

        $response->assertStatus(422)
                 ->assertJson(['ok' => false])
                 ->assertJsonStructure(['ok', 'error', 'detalles']);
    }

    public function test_mostrar_solicitud_existente(): void
    {
        $solicitud = SolicitudPedido::create($this->datosValidos);

        $response = $this->getJson("/api/solicitudes/{$solicitud->id}");

        $response->assertStatus(200)
                 ->assertJson(['ok' => true])
                 ->assertJsonFragment(['id' => $solicitud->id]);
    }

    public function test_mostrar_solicitud_inexistente(): void
    {
        $response = $this->getJson('/api/solicitudes/9999');

        $response->assertStatus(404)
                 ->assertJson(['ok' => false]);
    }

    public function test_actualizar_solicitud(): void
    {
        $solicitud = SolicitudPedido::create($this->datosValidos);

        $response = $this->putJson("/api/solicitudes/{$solicitud->id}", [
            'cantidad' => 20,
            'estado' => 'confirmada',
        ]);

        $response->assertStatus(200)
                 ->assertJson(['ok' => true]);

        $this->assertDatabaseHas('solicitud_pedidos', [
            'id' => $solicitud->id,
            'cantidad' => 20,
            'estado' => 'confirmada',
        ]);
    }

    public function test_eliminar_solicitud(): void
    {
        $solicitud = SolicitudPedido::create($this->datosValidos);

        $response = $this->deleteJson("/api/solicitudes/{$solicitud->id}");

        $response->assertStatus(204);

        $this->assertDatabaseMissing('solicitud_pedidos', [
            'id' => $solicitud->id,
        ]);
    }

    public function test_filtrar_por_sector_y_estado(): void
    {
        SolicitudPedido::create($this->datosValidos);
        SolicitudPedido::create(array_merge($this->datosValidos, ['sector' => 'Sur', 'estado' => 'confirmada']));

        $response = $this->getJson('/api/solicitudes?sector=Centro&estado=pendiente');

        $response->assertStatus(200)
                 ->assertJson(['ok' => true])
                 ->assertJsonCount(1, 'data');
    }
}