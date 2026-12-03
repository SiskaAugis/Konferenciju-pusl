<?php

namespace Tests\Feature;

use App\Models\Conference;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ConferenceTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @return array<string, mixed>
     */
    private function validData(array $overrides = []): array
    {
        return array_merge([
            'title' => 'Test conference',
            'description' => 'Test description',
            'date' => '2026-12-01',
            'address' => 'Test street 1, Vilnius',
            'country' => 'LT',
            'participants_count' => 100,
        ], $overrides);
    }

    // ---- Guest ------------------------------------------------------------

    public function test_guest_sees_conference_list_without_action_buttons(): void
    {
        $conference = Conference::factory()->create(['title' => 'Visible conference']);

        $this->get(route('conferences.index'))
            ->assertOk()
            ->assertSee('Visible conference')
            ->assertSee(route('conferences.show', $conference))
            ->assertDontSee(route('conferences.create'))
            ->assertDontSee(route('conferences.edit', $conference))
            ->assertDontSee('deleteModal');
    }

    public function test_guest_can_view_a_conference(): void
    {
        $conference = Conference::factory()->create(['title' => 'Readable conference']);

        $this->get(route('conferences.show', $conference))
            ->assertOk()
            ->assertSee('Readable conference');
    }

    public function test_guest_cannot_access_management_routes(): void
    {
        $conference = Conference::factory()->create();

        $this->get(route('conferences.create'))->assertRedirect(route('login'));
        $this->post(route('conferences.store'), $this->validData())->assertRedirect(route('login'));
        $this->get(route('conferences.edit', $conference))->assertRedirect(route('login'));
        $this->put(route('conferences.update', $conference), $this->validData())->assertRedirect(route('login'));
        $this->delete(route('conferences.destroy', $conference))->assertRedirect(route('login'));

        $this->assertDatabaseCount('conferences', 1);
    }

    // ---- Administrator ----------------------------------------------------

    public function test_admin_sees_action_buttons(): void
    {
        $conference = Conference::factory()->create();

        $this->actingAs(User::factory()->create())
            ->get(route('conferences.index'))
            ->assertOk()
            ->assertSee(route('conferences.create'))
            ->assertSee(route('conferences.edit', $conference))
            ->assertSee('deleteModal');
    }

    public function test_admin_can_open_create_and_edit_forms(): void
    {
        $conference = Conference::factory()->create(['title' => 'Prefilled title']);
        $admin = User::factory()->create();

        $this->actingAs($admin)->get(route('conferences.create'))->assertOk();

        $this->actingAs($admin)
            ->get(route('conferences.edit', $conference))
            ->assertOk()
            ->assertSee('Prefilled title');
    }

    public function test_admin_can_create_a_conference(): void
    {
        $this->actingAs(User::factory()->create())
            ->post(route('conferences.store'), $this->validData())
            ->assertRedirect(route('conferences.index'));

        $this->assertDatabaseHas('conferences', ['title' => 'Test conference', 'country' => 'LT']);
    }

    public function test_all_fields_are_required_when_creating(): void
    {
        $this->actingAs(User::factory()->create())
            ->post(route('conferences.store'), [])
            ->assertSessionHasErrors(['title', 'description', 'date', 'address', 'country', 'participants_count']);

        $this->assertDatabaseCount('conferences', 0);
    }

    public function test_country_must_be_one_of_the_allowed_values(): void
    {
        $this->actingAs(User::factory()->create())
            ->post(route('conferences.store'), $this->validData(['country' => 'XX']))
            ->assertSessionHasErrors('country');
    }

    public function test_admin_can_update_a_conference(): void
    {
        $conference = Conference::factory()->create();

        $this->actingAs(User::factory()->create())
            ->put(route('conferences.update', $conference), $this->validData(['title' => 'Updated title']))
            ->assertRedirect(route('conferences.index'));

        $this->assertDatabaseHas('conferences', ['id' => $conference->id, 'title' => 'Updated title']);
    }

    public function test_validation_runs_when_updating(): void
    {
        $conference = Conference::factory()->create();

        $this->actingAs(User::factory()->create())
            ->put(route('conferences.update', $conference), $this->validData(['title' => '']))
            ->assertSessionHasErrors('title');
    }

    public function test_admin_can_delete_a_conference(): void
    {
        $conference = Conference::factory()->create();

        $this->actingAs(User::factory()->create())
            ->delete(route('conferences.destroy', $conference))
            ->assertRedirect(route('conferences.index'));

        $this->assertDatabaseMissing('conferences', ['id' => $conference->id]);
    }
}
