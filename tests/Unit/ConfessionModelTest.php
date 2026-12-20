<?php

namespace Tests\Unit;

use App\Models\AdminUser;
use App\Models\Confession;
use App\Models\ConfessionResponse;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ConfessionModelTest extends TestCase
{
    use RefreshDatabase;

    public function test_default_confession_message_preserves_exact_wording(): void
    {
        $this->assertStringStartsWith('Hi Mon,', Confession::DEFAULT_MESSAGE);
        $this->assertStringContainsString(
            'And yes, I call you Luna because it reminds me of "Mon." It\'s a little nickname I came up with for you, and somehow, it just felt right.',
            Confession::DEFAULT_MESSAGE
        );
        $this->assertStringContainsString(
            "Take all the time you need, and please know that I'll respect whatever you feel.",
            Confession::DEFAULT_MESSAGE
        );
        $this->assertStringContainsString(
            "I'm just glad I got to know you, Mon. Thank you for being someone who made ordinary moments feel a little less ordinary.",
            Confession::DEFAULT_MESSAGE
        );
        $this->assertStringEndsWith('Merry Christmas. ❤️', Confession::DEFAULT_MESSAGE);
        $this->assertCount(9, (new Confession(['message' => Confession::DEFAULT_MESSAGE]))->paragraphs);
    }

    public function test_confession_and_response_relationships_and_labels(): void
    {
        $confession = Confession::factory()->create();
        $response = ConfessionResponse::factory()->create([
            'confession_id' => $confession->id,
            'response' => ConfessionResponse::RESPONSE_NO,
        ]);

        $this->assertTrue($confession->responses->contains($response));
        $this->assertSame($confession->id, $response->confession->id);
        $this->assertSame('No, but thank you for telling me.', $response->response_label);
    }

    public function test_confession_cannot_be_deleted_when_response_exists(): void
    {
        $confession = Confession::factory()->create();
        ConfessionResponse::factory()->create([
            'confession_id' => $confession->id,
        ]);

        $this->expectException(QueryException::class);
        $confession->delete();
    }

    public function test_admin_user_hides_password_from_serialization(): void
    {
        $admin = AdminUser::factory()->create();
        $array = $admin->toArray();

        $this->assertArrayNotHasKey('password', $array);
        $this->assertSame('', $admin->getRememberTokenName());
    }
}
