<?php

namespace Tests\Feature;

use App\Models\MuralInspection;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MuralInspectionControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_view_inspections(): void
    {
        $user = User::factory()->create();

        $inspection = $this->createInspection($user);

        $response = $this->actingAs($user)->get(route('inspections.index'));

        $response
            ->assertOk()
            ->assertSee($inspection->mural_code);
    }

    public function test_authenticated_user_can_view_inspection_details(): void
    {
        $user = User::factory()->create();
        $inspection = $this->createInspection($user);

        $response = $this
            ->actingAs($user)
            ->get(route('inspections.show', $inspection));

        $response
            ->assertOk()
            ->assertSee($inspection->mural_code);
    }

    public function test_authenticated_user_can_edit_an_inspection(): void
    {
        $user = User::factory()->create();
        $inspection = $this->createInspection($user);

        $response = $this
            ->actingAs($user)
            ->get(route('inspections.edit', $inspection));

        $response
            ->assertOk()
            ->assertSee($inspection->mural_code);
    }

    public function test_authenticated_user_can_update_an_inspection(): void
    {
        $user = User::factory()->create();
        $inspection = $this->createInspection($user);

        $response = $this
            ->actingAs($user)
            ->put(route('inspections.update', $inspection), [
                'mural_code' => $inspection->mural_code,
                'mural_name' => 'Updated Mural',
                'site_type' => 'Park',
                'inspection_date' => now()->toDateString(),
                'condition' => 'Damaged',
                'affected_area_percent' => 50,
                'inspection_notes' => 'Damage observed.',
            ]);

        $response->assertRedirect(route('inspections.index'));
        $this->assertDatabaseHas('mural_inspections', [
            'id' => $inspection->id,
            'mural_name' => 'Updated Mural',
            'follow_up_priority' => 'Urgent',
        ]);
    }

    public function test_authenticated_user_can_delete_an_inspection(): void
    {
        $user = User::factory()->create();
        $inspection = $this->createInspection($user);

        $response = $this
            ->actingAs($user)
            ->delete(route('inspections.destroy', $inspection));

        $response
            ->assertRedirect(route('inspections.index'))
            ->assertSessionHas('success', 'Inspection deleted!');
        $this->assertDatabaseMissing('mural_inspections', ['id' => $inspection->id]);
    }

    private function createInspection(User $user): MuralInspection
    {
        return MuralInspection::create([
            'user_id' => $user->id,
            'mural_code' => 'MURAL-001',
            'mural_name' => 'Central Park Mural',
            'site_type' => 'Park',
            'inspection_date' => now()->toDateString(),
            'condition' => 'Good',
            'affected_area_percent' => 5,
            'inspection_notes' => 'No visible damage.',
            'follow_up_priority' => 'Routine',
        ]);
    }
}
