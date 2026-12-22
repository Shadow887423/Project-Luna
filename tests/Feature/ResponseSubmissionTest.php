<?php

namespace Tests\Feature;

use App\Models\Confession;
use App\Models\ConfessionResponse;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ResponseSubmissionTest extends TestCase
{
    use RefreshDatabase;

    public function test_valid_response_is_persisted_for_published_confession(): void
    {
        $confession = Confession::factory()->create();

        $response = $this->post(route('response.store'), [
            'confession_id' => $confession->id,
            'response' => ConfessionResponse::RESPONSE_YES,
            'optional_message' => '  That made my whole night.  ',
        ]);

        $response->assertRedirect(route('response.submitted'));
        $response->assertSessionHas('luna_response_status', 'saved');

        $this->assertDatabaseHas('confession_responses', [
            'confession_id' => $confession->id,
            'response' => 'yes',
            'optional_message' => 'That made my whole night.',
        ]);
    }

    public function test_all_three_response_choices_are_accepted_equally(): void
    {
        foreach (ConfessionResponse::allowedValues() as $choice) {
            $confession = Confession::factory()->create();

            $this->post(route('response.store'), [
                'confession_id' => $confession->id,
                'response' => $choice,
                'optional_message' => '',
            ])->assertRedirect(route('response.submitted'));

            $this->assertDatabaseHas('confession_responses', [
                'confession_id' => $confession->id,
                'response' => $choice,
                'optional_message' => null,
            ]);
        }
    }

    public function test_invalid_response_value_is_rejected(): void
    {
        $confession = Confession::factory()->create();

        $response = $this->from(route('confession.show'))->post(route('response.store'), [
            'confession_id' => $confession->id,
            'response' => 'invalid_choice',
        ]);

        $response->assertRedirect(route('confession.show'));
        $response->assertSessionHasErrors('response');
        $this->assertDatabaseCount('confession_responses', 0);
    }

    public function test_missing_required_fields_are_rejected(): void
    {
        $response = $this->postJson(route('response.store'), []);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['confession_id', 'response']);
    }

    public function test_optional_message_cannot_exceed_2000_characters(): void
    {
        $confession = Confession::factory()->create();

        $response = $this->postJson(route('response.store'), [
            'confession_id' => $confession->id,
            'response' => ConfessionResponse::RESPONSE_NEED_TIME,
            'optional_message' => str_repeat('a', 2001),
        ]);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['optional_message']);
        $this->assertDatabaseCount('confession_responses', 0);
    }

    public function test_cannot_respond_to_unpublished_or_nonexistent_confession(): void
    {
        $unpublished = Confession::factory()->unpublished()->create();
        $future = Confession::factory()->create([
            'is_published' => true,
            'published_at' => now()->addHour(),
        ]);

        $this->postJson(route('response.store'), [
            'confession_id' => $unpublished->id,
            'response' => ConfessionResponse::RESPONSE_NO,
        ])->assertStatus(422)->assertJsonValidationErrors(['confession_id']);

        $this->postJson(route('response.store'), [
            'confession_id' => $future->id,
            'response' => ConfessionResponse::RESPONSE_NO,
        ])->assertStatus(422)->assertJsonValidationErrors(['confession_id']);

        $this->postJson(route('response.store'), [
            'confession_id' => 999999,
            'response' => ConfessionResponse::RESPONSE_NO,
        ])->assertStatus(422)->assertJsonValidationErrors(['confession_id']);
    }

    public function test_additional_submission_saves_new_response_without_overwriting_existing(): void
    {
        $confession = Confession::factory()->create();
        ConfessionResponse::factory()->create([
            'confession_id' => $confession->id,
            'response' => ConfessionResponse::RESPONSE_NEED_TIME,
            'optional_message' => 'Initial answer',
        ]);

        // Web redirect path accepts a follow-up response cleanly
        $webFollowUp = $this->post(route('response.store'), [
            'confession_id' => $confession->id,
            'response' => ConfessionResponse::RESPONSE_YES,
            'optional_message' => 'Updated answer',
        ]);
        $webFollowUp->assertRedirect(route('response.submitted'));
        $webFollowUp->assertSessionHas('luna_response_status', 'saved');

        // JSON client also succeeds with 201 Created
        $jsonFollowUp = $this->postJson(route('response.store'), [
            'confession_id' => $confession->id,
            'response' => ConfessionResponse::RESPONSE_YES,
            'optional_message' => 'Third note',
        ]);
        $jsonFollowUp->assertStatus(201)->assertJson(['status' => 'saved']);

        $this->assertDatabaseCount('confession_responses', 3);
        $this->assertDatabaseHas('confession_responses', [
            'confession_id' => $confession->id,
            'response' => ConfessionResponse::RESPONSE_NEED_TIME,
            'optional_message' => 'Initial answer',
        ]);
        $this->assertDatabaseHas('confession_responses', [
            'confession_id' => $confession->id,
            'response' => ConfessionResponse::RESPONSE_YES,
            'optional_message' => 'Updated answer',
        ]);
    }
}
