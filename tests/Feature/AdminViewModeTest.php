<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminViewModeTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_does_not_see_admin_view_mode_bar(): void
    {
        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertDontSee('MODE TAMPILAN USER');
        $response->assertSee('href="'.route('login').'"', false);
    }

    public function test_non_admin_user_does_not_see_admin_view_mode_bar(): void
    {
        $user = User::factory()->create(['is_admin' => false]);

        $response = $this->actingAs($user)->get(route('home'));

        $response->assertOk();
        $response->assertDontSee('MODE TAMPILAN USER');
        $response->assertSee('href="'.route('login').'"', false);
    }

    public function test_admin_dashboard_shows_user_view_mode_switch(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $response = $this->actingAs($admin)->get(route('admin.dashboard'));

        $response->assertOk();
        $response->assertSee('Mode Admin');
        $response->assertSee('Tampilan User');
        $response->assertSee('href="'.route('home').'"', false);
    }

    public function test_admin_viewing_public_portal_sees_user_view_mode_bar_and_admin_switch(): void
    {
        $admin = User::factory()->create(['is_admin' => true, 'name' => 'Admin Siber']);

        $response = $this->actingAs($admin)->get(route('home'));

        $response->assertOk();
        $response->assertSee('MODE TAMPILAN USER');
        $response->assertSee('Admin Siber');
        $response->assertSee('href="'.route('admin.dashboard').'"', false);
        $response->assertDontSee('href="'.route('login').'"', false);
    }

    public function test_admin_viewing_published_article_sees_edit_action_in_mode_bar(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $category = Category::create([
            'name' => 'Keamanan Jaringan',
            'slug' => 'keamanan-jaringan',
        ]);
        $article = Article::create([
            'category_id' => $category->id,
            'user_id' => $admin->id,
            'title' => 'Panduan Keamanan Dasar',
            'slug' => 'panduan-keamanan-dasar',
            'excerpt' => 'Ringkasan panduan keamanan dasar.',
            'content' => 'Isi panduan keamanan dasar.',
            'status' => 'published',
            'published_at' => now()->subMinute(),
        ]);

        $response = $this->actingAs($admin)->get(route('news.show', $article->slug));

        $response->assertOk();
        $response->assertSee('MODE TAMPILAN USER');
        $response->assertSee('Edit artikel');
        $response->assertSee('href="'.route('admin.articles.edit', $article).'"', false);

        $indexResponse = $this->actingAs($admin)->get(route('admin.articles.index'));
        $indexResponse->assertOk();
        $indexResponse->assertSee('href="'.route('news.show', $article->slug).'"', false);
    }

    public function test_authenticated_admin_visiting_login_is_redirected_to_admin_dashboard(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $response = $this->actingAs($admin)->get(route('login'));

        $response->assertRedirect(route('admin.dashboard'));
    }

    public function test_logout_displays_success_message_as_popup_alert(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $response = $this->actingAs($admin)
            ->followingRedirects()
            ->post(route('admin.logout'));

        $response->assertOk();
        $response->assertSee('data-popup-alert', false);
        $response->assertSee('Anda telah keluar dari dashboard.');
        $response->assertDontSee('class="container flash-wrap"', false);
    }

    public function test_admin_success_flash_displays_as_popup_alert(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $article = Article::create([
            'user_id' => $admin->id,
            'title' => 'Artikel Uji Hapus',
            'slug' => 'artikel-uji-hapus',
            'content' => str_repeat('Konten uji hapus artikel untuk verifikasi popup alert admin. ', 2),
            'status' => 'draft',
        ]);

        $response = $this->actingAs($admin)
            ->from(route('admin.articles.index'))
            ->followingRedirects()
            ->delete(route('admin.articles.destroy', $article));

        $response->assertOk();
        $response->assertSee('data-popup-alert', false);
        $response->assertSee('Artikel berhasil dihapus.');
        $response->assertDontSee('flash-success admin-flash', false);
    }
}
