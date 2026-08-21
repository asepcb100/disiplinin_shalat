<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SubjectBulkDeleteTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_bulk_delete_subjects(): void
    {
        $adminRole = Role::create(['name' => 'admin', 'display_name' => 'Administrator']);
        $user = User::factory()->create();
        $user->roles()->attach($adminRole);
        $subjects = Subject::factory()->count(3)->create();

        $response = $this->actingAs($user)->post(route('subjects.bulk-delete'), [
            'ids' => $subjects->pluck('id')->take(2)->toArray(),
        ]);

        $response->assertRedirect(route('subjects.index'));
        $this->assertDatabaseMissing('subjects', ['id' => $subjects[0]->id]);
        $this->assertDatabaseMissing('subjects', ['id' => $subjects[1]->id]);
        $this->assertDatabaseHas('subjects', ['id' => $subjects[2]->id]);
    }
}
