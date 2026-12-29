<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Livewire\Public\ZakatCalculator;
use App\Models\CmsGalleryAlbum;
use App\Models\ContactMessage;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class PublicWebsiteTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_all_phase_one_public_pages_render_in_bangla_and_english(): void
    {
        foreach (['/', '/about', '/academics', '/zakat-calculator', '/notices', '/news', '/events', '/gallery', '/downloads', '/faq', '/contact', '/privacy-policy'] as $uri) {
            $this->get($uri)->assertOk();
        }

        // Default locale is Bangla
        $this->get('/')->assertSee('দারুল ইহসান এতিমখানা ও মাদ্রাসা');

        // Switch to English
        $this->get('/locale/en')->assertRedirect();
        $this->get('/')->assertSee('Darul Ihsan Orphanage & Madrasa');

        // Sitemap XML returns valid XML
        $this->get('/sitemap.xml')
            ->assertOk()
            ->assertHeader('Content-Type', 'application/xml; charset=utf-8')
            ->assertSee('<urlset', false);
    }

    public function test_gallery_excludes_any_item_flagged_as_containing_children_faces(): void
    {
        $album = CmsGalleryAlbum::query()->where('slug', 'campus-and-library')->firstOrFail();

        $album->items()->create([
            'media_type' => 'image',
            'path_or_url' => 'cms/gallery/safe-library.webp',
            'caption_bn' => 'মাদ্রাসা গ্রন্থাগার',
            'caption_en' => 'Madrasa Library',
            'contains_children_faces' => false,
        ]);

        $album->items()->create([
            'media_type' => 'image',
            'path_or_url' => 'cms/gallery/hidden-face.webp',
            'caption_bn' => 'RESTRICTED_CHILD_FACE_ITEM',
            'caption_en' => 'RESTRICTED_CHILD_FACE_ITEM',
            'contains_children_faces' => true,
        ]);

        $this->get('/gallery')
            ->assertOk()
            ->assertSee('মাদ্রাসা গ্রন্থাগার')
            ->assertDontSee('RESTRICTED_CHILD_FACE_ITEM');
    }

    public function test_livewire_zakat_calculator_computes_live_and_shows_scholar_disclaimer(): void
    {
        Livewire::test(ZakatCalculator::class)
            ->set('cash_taka', '400000')
            ->set('liabilities_taka', '0')
            ->assertSee('১০,০০০.০০') // 2.5% of 400,000 in Bangla numerals
            ->assertSee(__('madrasa.zakat.scholar_note_title'));
    }

    public function test_contact_form_validates_and_persists_message(): void
    {
        $response = $this->post('/contact', [
            'name' => 'Abdul Karim',
            'phone' => '01712345678',
            'email' => 'karim@example.com',
            'subject' => 'Admission Inquiry',
            'message' => 'Assalamu Alaikum, I would like details about orphan admission.',
            'website' => '',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('contact_success');

        $this->assertDatabaseHas('contact_messages', [
            'name' => 'Abdul Karim',
            'subject' => 'Admission Inquiry',
            'status' => 'new',
        ]);

        $this->assertSame(1, ContactMessage::query()->count());
    }
}
