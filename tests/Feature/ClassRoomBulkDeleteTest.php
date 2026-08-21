<?php

namespace Tests\Feature;

use App\Models\ClassRoom;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ClassRoomBulkDeleteTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_bulk_delete_class_rooms(): void
    {
        $adminRole = Role::create(['name' => 'admin', 'display_name' => 'Administrator']);
        $user = User::factory()->create();
        $user->roles()->attach($adminRole);
        $classRooms = ClassRoom::factory()->count(3)->create();

        $response = $this->actingAs($user)->post(route('class-rooms.bulk-delete'), [
            'ids' => $classRooms->pluck('id')->take(2)->toArray(),
        ]);

        $response->assertRedirect(route('class-rooms.index'));
        $this->assertDatabaseMissing('classes', ['id' => $classRooms[0]->id]);
        $this->assertDatabaseMissing('classes', ['id' => $classRooms[1]->id]);
        $this->assertDatabaseHas('classes', ['id' => $classRooms[2]->id]);
    }
}
