<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ArticlePublicationTest extends TestCase
{
    use RefreshDatabase;

    public function test_newly_published_article_with_current_local_time_appears_on_homepage(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $category = Category::create([
            'name' => 'Pengetahuan Dasar',
            'slug' => 'pengetahuan-dasar',
        ]);

        $response = $this->actingAs($admin)->post(route('admin.articles.store'), [
            'title' => 'Berita Keamanan Terbaru',
            'category_id' => $category->id,
            'excerpt' => 'Ringkasan berita keamanan terbaru.',
            'content' => str_repeat('Konten edukasi keamanan siber untuk pengujian publikasi artikel baru. ', 3),
            'status' => 'published',
            'published_at' => now()->format('Y-m-d\TH:i'),
        ]);

        $response->assertRedirect(route('admin.articles.index'));

        $homeResponse = $this->get(route('home'));
        $homeResponse->assertOk();
        $homeResponse->assertSee('Berita Keamanan Terbaru');
    }

    public function test_scheduled_future_article_shows_terjadwal_in_admin_and_is_hidden_on_homepage(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $this->actingAs($admin)->post(route('admin.articles.store'), [
            'title' => 'Berita Terjadwal Besok',
            'excerpt' => 'Ringkasan berita terjadwal.',
            'content' => str_repeat('Konten berita terjadwal untuk memastikan status terjadwal tampil jelas. ', 3),
            'status' => 'published',
            'published_at' => now()->addDay()->format('Y-m-d\TH:i'),
        ])->assertRedirect(route('admin.articles.index'));

        $this->get(route('home'))
            ->assertOk()
            ->assertDontSee('Berita Terjadwal Besok');

        $this->actingAs($admin)->get(route('admin.articles.index'))
            ->assertOk()
            ->assertSee('Terjadwal');
    }

    public function test_articles_display_distinct_publisher_names_across_public_and_admin_views(): void
    {
        $admin = User::factory()->create(['is_admin' => true, 'name' => 'Admin Utama']);

        $this->actingAs($admin)->get(route('admin.articles.create'))
            ->assertOk()
            ->assertSee('name="publisher_name"', false);

        $this->actingAs($admin)->post(route('admin.articles.store'), [
            'title' => 'Artikel Penerbit Pertama',
            'publisher_name' => 'Tim CSIRT Nasional',
            'excerpt' => 'Ringkasan artikel pertama.',
            'content' => str_repeat('Konten artikel penerbit pertama untuk pengujian tampilan penerbit. ', 3),
            'status' => 'published',
        ])->assertRedirect(route('admin.articles.index'));

        $this->actingAs($admin)->post(route('admin.articles.store'), [
            'title' => 'Artikel Penerbit Kedua',
            'publisher_name' => 'Divisi Edukasi Siber',
            'excerpt' => 'Ringkasan artikel kedua.',
            'content' => str_repeat('Konten artikel penerbit kedua untuk pengujian tampilan penerbit. ', 3),
            'status' => 'published',
        ])->assertRedirect(route('admin.articles.index'));

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Tim CSIRT Nasional')
            ->assertSee('Divisi Edukasi Siber');

        $firstArticle = Article::where('title', 'Artikel Penerbit Pertama')->firstOrFail();

        $this->get(route('news.show', $firstArticle->slug))
            ->assertOk()
            ->assertSee('Penerbit: Tim CSIRT Nasional');

        $this->actingAs($admin)->put(route('admin.articles.update', $firstArticle), [
            'title' => 'Artikel Penerbit Pertama',
            'publisher_name' => 'Pusat Operasi Keamanan',
            'excerpt' => 'Ringkasan artikel pertama.',
            'content' => str_repeat('Konten artikel penerbit pertama untuk pengujian tampilan penerbit. ', 3),
            'status' => 'published',
        ])->assertRedirect(route('admin.articles.index'));

        $this->get(route('news.show', $firstArticle->slug))
            ->assertOk()
            ->assertSee('Penerbit: Pusat Operasi Keamanan');
    }

    public function test_homepage_displays_multiple_featured_articles_as_carousel(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        Article::create([
            'user_id' => $admin->id,
            'publisher_name' => 'Tim Sorotan A',
            'title' => 'Sorotan Utama Pertama',
            'slug' => 'sorotan-utama-pertama',
            'excerpt' => 'Ringkasan sorotan pertama.',
            'content' => str_repeat('Isi berita sorotan pertama untuk pengujian carousel. ', 3),
            'status' => 'published',
            'published_at' => now()->subHours(2),
            'is_featured' => true,
        ]);

        Article::create([
            'user_id' => $admin->id,
            'publisher_name' => 'Tim Sorotan B',
            'title' => 'Sorotan Utama Kedua',
            'slug' => 'sorotan-utama-kedua',
            'excerpt' => 'Ringkasan sorotan kedua.',
            'content' => str_repeat('Isi berita sorotan kedua untuk pengujian carousel. ', 3),
            'status' => 'published',
            'published_at' => now()->subHour(),
            'is_featured' => true,
        ]);

        Article::create([
            'user_id' => $admin->id,
            'publisher_name' => 'Tim Reguler',
            'title' => 'Berita Reguler Biasa',
            'slug' => 'berita-reguler-biasa',
            'excerpt' => 'Ringkasan berita reguler.',
            'content' => str_repeat('Isi berita reguler untuk memastikan pemisahan dari sorotan. ', 3),
            'status' => 'published',
            'published_at' => now()->subMinutes(30),
            'is_featured' => false,
        ]);

        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertSee('data-featured-carousel', false);
        $response->assertSee('data-carousel-prev', false);
        $response->assertSee('data-carousel-next', false);
        $response->assertSee('data-carousel-dot="0"', false);
        $response->assertSee('data-carousel-dot="1"', false);
        $response->assertSee('Sorotan Utama Pertama');
        $response->assertSee('Sorotan Utama Kedua');
        $response->assertSee('Berita Reguler Biasa');
    }

    public function test_homepage_hides_carousel_controls_when_only_one_featured_article_exists(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        Article::create([
            'user_id' => $admin->id,
            'title' => 'Sorotan Tunggal',
            'slug' => 'sorotan-tunggal',
            'excerpt' => 'Ringkasan sorotan tunggal.',
            'content' => str_repeat('Isi sorotan tunggal untuk pengujian kontrol carousel. ', 3),
            'status' => 'published',
            'published_at' => now()->subHour(),
            'is_featured' => true,
        ]);

        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertSee('Sorotan Tunggal');
        $response->assertDontSee('data-carousel-prev', false);
    }

    public function test_homepage_does_not_render_right_topic_sidebar_list(): void
    {
        Category::create([
            'name' => 'Keamanan Cloud',
            'slug' => 'keamanan-cloud',
        ]);

        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertDontSee('class="home-sidebar"', false);
        $response->assertDontSee('class="topic-list"', false);
    }

    public function test_news_index_supports_date_and_popularity_sorting(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        Article::create([
            'user_id' => $admin->id,
            'title' => 'Artikel Lama Populer',
            'slug' => 'artikel-lama-populer',
            'excerpt' => 'Ringkasan lama populer.',
            'content' => str_repeat('Konten artikel lama populer untuk pengujian urutan berita. ', 3),
            'status' => 'published',
            'published_at' => now()->subDays(5),
            'views' => 500,
        ]);

        Article::create([
            'user_id' => $admin->id,
            'title' => 'Artikel Baru Kurang Populer',
            'slug' => 'artikel-baru-kurang-populer',
            'excerpt' => 'Ringkasan baru kurang populer.',
            'content' => str_repeat('Konten artikel baru kurang populer untuk pengujian urutan berita. ', 3),
            'status' => 'published',
            'published_at' => now()->subHour(),
            'views' => 10,
        ]);

        $this->get(route('news.index', ['sort' => 'latest']))
            ->assertOk()
            ->assertSeeInOrder(['Artikel Baru Kurang Populer', 'Artikel Lama Populer']);

        $this->get(route('news.index', ['sort' => 'oldest']))
            ->assertOk()
            ->assertSeeInOrder(['Artikel Lama Populer', 'Artikel Baru Kurang Populer']);

        $this->get(route('news.index', ['sort' => 'popular']))
            ->assertOk()
            ->assertSeeInOrder(['Artikel Lama Populer', 'Artikel Baru Kurang Populer']);

        $this->get(route('news.index', ['sort' => 'least_popular']))
            ->assertOk()
            ->assertSeeInOrder(['Artikel Baru Kurang Populer', 'Artikel Lama Populer']);
    }
}
