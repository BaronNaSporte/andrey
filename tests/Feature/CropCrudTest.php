<?php

namespace Tests\Feature;

use App\Models\Crop;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class CropCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_update_and_delete_crop(): void
    {
        $admin = User::query()->create([
            'name' => 'Admin',
            'email' => 'admin@crud.local',
            'password' => Hash::make('secret123'),
            'is_admin' => true,
        ]);

        $this->actingAs($admin);

        $this->post('/admin/crops', [
            'name' => 'Пшеница',
            'type' => 'Пищевая',
            'protein' => 12.5,
            'moisture' => 13.7,
            'min_batch_tons' => 300,
            'description' => 'Тестовая культура',
            'is_active' => 1,
        ])->assertRedirect('/admin/crops');

        $crop = Crop::query()->firstOrFail();

        $this->put('/admin/crops/'.$crop->id, [
            'name' => 'Пшеница обновленная',
            'type' => 'Фуражная',
            'protein' => 11.2,
            'moisture' => 13.2,
            'min_batch_tons' => 500,
            'description' => 'Обновлено',
            'is_active' => 1,
        ])->assertRedirect('/admin/crops');

        $this->assertDatabaseHas('crops', ['name' => 'Пшеница обновленная']);

        $this->delete('/admin/crops/'.$crop->id)->assertRedirect('/admin/crops');
        $this->assertDatabaseCount('crops', 0);
    }
}
