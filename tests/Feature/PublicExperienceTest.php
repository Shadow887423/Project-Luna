<?php

namespace Tests\Feature;

use App\Models\Confession;
use App\Models\ConfessionResponse;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicExperienceTest extends TestCase
{
    use RefreshDatabase;

    public function test_landing_page_loads_with_moonlit_message_and_cta(): void
    {
        $response = $this->get(route('home'));

        $response->assertStatus(200);
        $response->assertSee('Some things are better revealed under the moonlight.');
        $response->assertSee('Begin the Journey');
        $response->assertSee('How it works');
        $response->assertSee('Atmosphere');
        $response->assertSee('The Promise');
        $response->assertSee('Reflections');
        $response->assertSee(route('pages.how-it-works'));
        $response->assertSee(route('pages.atmosphere'));
        $response->assertSee(route('pages.promise'));
        $response->assertSee(route('pages.reflections'));
        $response->assertSee(route('confession.show'));
    }

    public function test_every_landing_navigation_page_renders_dedicated_content(): void
    {
        Confession::factory()->create();

        $this->get(route('pages.how-it-works'))
            ->assertStatus(200)
            ->assertSee('A gentle unfolding, step by step.')
            ->assertSee(route('confession.show'));

        $this->get(route('pages.atmosphere'))
            ->assertStatus(200)
            ->assertSee('Crafted for stillness, warmth, and sincerity.')
            ->assertSee(route('confession.show'));

        $this->get(route('pages.promise'))
            ->assertStatus(200)
            ->assertSee('No expectations, no pressure, complete privacy.')
            ->assertSee(route('confession.show'));

        $this->get(route('pages.reflections'))
            ->assertStatus(200)
            ->assertSee('Why this little corner of the night exists.')
            ->assertSee(route('confession.show'));
    }

    public function test_confession_page_returns_404_when_no_confession_exists(): void
    {
        $response = $this->get(route('confession.show'));

        $response->assertStatus(404);
    }

    public function test_unpublished_confession_cannot_be_accessed(): void
    {
        Confession::factory()->unpublished()->create();

        $this->get(route('confession.show'))->assertStatus(404);

        Confession::factory()->create([
            'is_published' => true,
            'published_at' => now()->addDay(),
        ]);

        $this->get(route('confession.show'))->assertStatus(404);
    }

    public function test_published_confession_loads_with_exact_wording_and_equal_choices(): void
    {
        $confession = Confession::factory()->create();

        $response = $this->get(route('confession.show'));

        $response->assertStatus(200);
        $response->assertSee($confession->title);
        $response->assertSee('Hi Mon,');
        $response->assertSee("I guess you weren't expecting something like this, but yeah... I think you might have already suspected something based on my actions, and well, your suspicions were right. I've fallen for you.");
        $response->assertSee('And yes, I call you Luna because it reminds me of "Mon." It\'s a little nickname I came up with for you, and somehow, it just felt right.');
        $response->assertSee("Going back to the confession, I don't know exactly when it happened, but somewhere along the way, the little conversations, your smile, and the moments we shared became something I genuinely looked forward to. Even the smallest things about you somehow manage to make my day better.");
        $response->assertSee("I love how you can make an ordinary day feel a little more special just by being there. I find myself remembering little things about you, hoping you're doing well, and wishing I could see you smile more often.");
        $response->assertSee("I'm not telling you this because I expect you to feel the same way. I just wanted to be honest about what I've been feeling.");
        $response->assertSee("Whatever your feelings may be, I hope we can still be comfortable around each other. I don't want you to feel pressured or obligated to give me an answer. Take all the time you need, and please know that I'll respect whatever you feel.");
        $response->assertSee("I'm just glad I got to know you, Mon. Thank you for being someone who made ordinary moments feel a little less ordinary.");
        $response->assertSee('Merry Christmas. ❤️');
        $response->assertSee("Yes, I'd love to.");
        $response->assertSee('No, but thank you for telling me.');
        $response->assertSee('I need some time.');
        $response->assertSee('Your response will be saved privately so it can be read later. You can also leave without submitting a response.');
        $response->assertDontSee('admin/dashboard');
    }

    public function test_public_confession_page_does_not_leak_existing_response_details(): void
    {
        $confession = Confession::factory()->create();
        ConfessionResponse::factory()->create([
            'confession_id' => $confession->id,
            'response' => ConfessionResponse::RESPONSE_YES,
            'optional_message' => 'Private heartfelt reply only for admin',
        ]);

        $response = $this->get(route('confession.show'));

        $response->assertStatus(200);
        $response->assertSee('A previous response has already been saved privately.');
        $response->assertSee('Send Another Response');
        $response->assertDontSee('Private heartfelt reply only for admin');
    }

    public function test_submitted_confirmation_page_loads_successfully(): void
    {
        $this->get(route('response.submitted'))
            ->assertStatus(200)
            ->assertSee('Thank you for sharing your answer.');
    }
}
