<?php

namespace Tests\Feature;

use App\Models\Athlete;
use App\Models\Institute;
use App\Models\Invitation;
use App\Models\Player;
use App\Models\User;
use App\Services\NominationValidator;
use Database\Seeders\DemoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Key requirement checks. Run with: php artisan test
 */
class PortalTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->seed(DemoSeeder::class);
    }

    public function test_public_pages_load(): void
    {
        foreach (['/', '/about', '/sports', '/notifications', '/news', '/gallery', '/faqs', '/contact', '/login', '/register', '/events', '/events?when=past', '/spotlight', '/spotlight/hamza-rafiq-demo', '/ticker.json'] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_login_redirects_each_role_to_its_dashboard(): void
    {
        $this->post('/login', ['login' => 'admin', 'password' => 'Demo@12345'])->assertRedirect(route('admin.dashboard'));
        $this->post('/logout');
        $this->post('/login', ['login' => 'institute1@demo.test', 'password' => 'Demo@12345'])->assertRedirect(route('institute.dashboard'));
    }

    public function test_pending_institute_cannot_log_in(): void
    {
        $this->post('/login', ['login' => 'institute5', 'password' => 'Demo@12345'])->assertSessionHasErrors('login');
        $this->assertGuest();
    }

    public function test_account_locks_after_seven_failed_attempts(): void
    {
        for ($i = 0; $i < 7; $i++) {
            $this->post('/login', ['login' => 'institute1', 'password' => 'wrong-password']);
        }
        $this->assertTrue(User::where('username', 'institute1')->first()->isLocked());
    }

    public function test_institutes_cannot_reach_admin_pages(): void
    {
        $user = User::where('username', 'institute1')->first();
        $this->actingAs($user)->get('/admin')->assertForbidden();
    }

    public function test_institute_cannot_open_another_institutes_player(): void
    {
        $mine = User::where('username', 'institute1')->first();
        $otherPlayer = Player::where('institute_id', '!=', $mine->institute->id)->first();

        $this->actingAs($mine)->get(route('institute.players.show', $otherPlayer->id))->assertNotFound();
        $this->actingAs($mine)->get(route('files.player-photo', $otherPlayer))->assertForbidden();
    }

    public function test_institute_cannot_open_invitation_not_sent_to_it(): void
    {
        $school = User::where('username', 'institute4')->first(); // boys school, not invited to girls volleyball
        $volleyball = Invitation::whereHas('game', fn ($q) => $q->where('slug', 'volleyball'))->first();

        $this->actingAs($school)->get(route('institute.invitations.show', $volleyball))->assertNotFound();
    }

    public function test_nomination_validator_flags_over_age_and_team_size(): void
    {
        $institute = Institute::where('code', 'DEMO-C01')->first();
        $cricket = Invitation::whereHas('game', fn ($q) => $q->where('slug', 'cricket'))->first();
        $overAge = $institute->players()->orderByDesc('id')->first(); // last demo player is deliberately over-age

        $errors = app(NominationValidator::class)->validate($cricket, collect([$overAge]), $institute->id);

        $this->assertTrue(collect($errors)->contains(fn ($e) => str_contains($e, 'over the permitted age limit')));
        $this->assertTrue(collect($errors)->contains(fn ($e) => str_contains($e, 'needs at least')));
    }

    public function test_admin_pages_load(): void
    {
        $admin = User::where('username', 'superadmin')->first();
        foreach (['admin.dashboard', 'admin.institutes.index', 'admin.games.index', 'admin.invitations.index', 'admin.replies.index',
            'admin.queries.index', 'admin.news.index', 'admin.gallery.index', 'admin.faqs.index', 'admin.reports.index',
            'admin.audit.index', 'admin.users.index', 'admin.events.index', 'admin.events.create',
            'admin.athletes.index', 'admin.athletes.create', 'admin.support.index'] as $route) {
            $this->actingAs($admin)->get(route($route))->assertOk();
        }
    }

    public function test_institute_pages_load(): void
    {
        $user = User::where('username', 'institute1')->first();
        foreach (['institute.dashboard', 'institute.profile.edit', 'institute.players.index', 'institute.teams.index',
            'institute.invitations.index', 'institute.replies.history', 'institute.selections.index', 'institute.queries.index'] as $route) {
            $this->actingAs($user)->get(route($route))->assertOk();
        }
    }

    public function test_spotlight_profile_without_consent_is_hidden(): void
    {
        $athlete = Athlete::first();
        $athlete->update(['consent_confirmed' => false]);
        $this->get(route('spotlight.show', $athlete))->assertNotFound();
        $this->get(route('spotlight.index'))->assertDontSee($athlete->name);
    }

    public function test_admin_cannot_publish_profile_without_consent(): void
    {
        $admin = User::where('username', 'admin')->first();
        $this->actingAs($admin)->post(route('admin.athletes.store'), [
            'name' => 'Test Student', 'institute_name' => 'Test School', 'category' => 'talent',
            'headline' => 'Test headline', 'is_published' => 1, 'consent_confirmed' => 0,
        ])->assertSessionHasErrors('consent_confirmed');
        $this->assertDatabaseMissing('athletes', ['name' => 'Test Student']);
    }

    public function test_support_chat_round_trip(): void
    {
        $start = $this->postJson(route('support.start'), [
            'name' => 'Ali', 'visitor_type' => 'student', 'message' => 'When are the football trials?',
        ])->assertOk()->json();
        $chat = \App\Models\SupportChat::where('token', $start['token'])->firstOrFail();

        $admin = User::where('username', 'admin')->first();
        $this->actingAs($admin)->post(route('admin.support.reply', $chat), ['message' => 'Next week, through your school.'])->assertRedirect();

        auth()->logout();
        $this->getJson(route('support.messages', $start['token']))
            ->assertOk()->assertJsonFragment(['body' => 'Next week, through your school.', 'from' => 'staff']);
        $this->getJson(route('support.messages', '00000000-0000-0000-0000-000000000000'))->assertNotFound();
    }

    public function test_support_chat_admin_pages_are_admin_only(): void
    {
        $chat = \App\Models\SupportChat::first();
        $institute = User::where('username', 'institute1')->first();
        $this->actingAs($institute)->get(route('admin.support.show', $chat))->assertForbidden();
    }

    public function test_faq_search_returns_matches(): void
    {
        $this->getJson(route('support.faq', ['q' => 'nominate players']))->assertOk()->assertJsonStructure(['results']);
    }

    public function test_institute_can_send_general_query_without_invitation(): void
    {
        $user = User::where('username', 'institute1')->first();
        $this->actingAs($user)->get(route('institute.queries.new'))->assertOk();
        $this->actingAs($user)->post(route('institute.queries.store-general'), [
            'subject' => 'Registration question', 'body' => 'How do we add a new sport?',
        ])->assertRedirect();
        $this->assertDatabaseHas('invitation_queries', ['subject' => 'Registration question', 'invitation_id' => null]);

        $admin = User::where('username', 'admin')->first();
        $this->actingAs($admin)->get(route('admin.queries.index'))->assertOk()->assertSee('Registration question');
    }

    public function test_game_page_schedule_creates_timeline_event_and_prefills_invitation(): void
    {
        $admin = User::where('username', 'admin')->first();
        $game = \App\Models\Game::where('name', 'Hockey')->first() ?? \App\Models\Game::first();
        $deadline = now()->addDays(10)->setTime(17, 0);

        $this->actingAs($admin)->put(route('admin.games.update', $game), [
            'name' => $game->name, 'category' => $game->category, 'gender' => $game->gender, 'level' => $game->level,
            'min_team_size' => $game->min_team_size, 'max_team_size' => $game->max_team_size, 'is_active' => 1,
            'nomination_deadline' => $deadline->format('Y-m-d\\TH:i'),
            'event_starts_on' => now()->addDays(20)->toDateString(), 'event_ends_on' => now()->addDays(22)->toDateString(),
            'event_venue' => 'Test Ground',
        ])->assertSessionHasNoErrors();

        $game->refresh();
        $this->assertNotNull($game->season_event_id);
        $this->assertDatabaseHas('sport_events', ['id' => $game->season_event_id, 'venue' => 'Test Ground', 'is_published' => 1]);
        $this->actingAs($admin)->get(route('admin.games.edit', $game))->assertOk()->assertSee('Schedule');
        $this->actingAs($admin)->get(route('admin.invitations.create', ['game' => $game->id]))->assertOk()->assertSee($deadline->format('Y-m-d\\TH:i'));

        // deadline after the event start is rejected
        $this->actingAs($admin)->put(route('admin.games.update', $game), [
            'name' => $game->name, 'category' => $game->category, 'gender' => $game->gender, 'level' => $game->level,
            'min_team_size' => $game->min_team_size, 'max_team_size' => $game->max_team_size,
            'nomination_deadline' => now()->addDays(30)->format('Y-m-d\\TH:i'), 'event_starts_on' => now()->addDays(20)->toDateString(),
        ])->assertSessionHasErrors('nomination_deadline');
    }
}
