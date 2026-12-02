<?php

namespace Tests\Feature;

use App\Models\News;
use App\Models\NewsImage;
use App\Models\OrgMember;
use App\Models\User;
use Database\Seeders\DemoContentSeeder;
use DOMDocument;
use DOMXPath;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Tests\TestCase;

class FrontendCriticalFixesTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_profile_staff_form_has_no_nested_forms_and_hidden_file_inputs_omit_native_required(): void
    {
        $owner = User::factory()->create(['role' => 'owner']);

        OrgMember::create([
            'is_staff' => true,
            'staff_division' => 'Edukasi',
            'staff_count' => 5,
            'position_title' => 'Tim Edukasi',
        ]);

        $html = $this->actingAs($owner)
            ->get(route('admin.profile.index'))
            ->assertOk()
            ->getContent();

        $dom = new DOMDocument();
        @$dom->loadHTML($html);
        $xpath = new DOMXPath($dom);

        // #1: #staff-form must keep its submit button inside the form and contain no DELETE _method
        $staffSubmitButtons = $xpath->query('//*[@id="staff-form"]//button[@type="submit"]');
        $this->assertSame(1, $staffSubmitButtons->length);

        $deleteInputsInsideStaffForm = $xpath->query('//*[@id="staff-form"]//input[@name="_method" and @value="DELETE"]');
        $this->assertSame(0, $deleteInputsInsideStaffForm->length);

        // #5: Hidden file inputs must not carry native HTML required attribute
        $historyImageInput = $xpath->query('//*[@id="history-image"]')->item(0);
        $partnerLogoInput = $xpath->query('//*[@id="partner-logo"]')->item(0);
        $this->assertNotNull($historyImageInput);
        $this->assertNotNull($partnerLogoInput);
        $this->assertFalse($historyImageInput->hasAttribute('required'));
        $this->assertFalse($partnerLogoInput->hasAttribute('required'));

        $collectionsCreateHtml = $this->actingAs($owner)->get(route('admin.collections.create'))->assertOk()->getContent();
        $domCollections = new DOMDocument();
        @$domCollections->loadHTML($collectionsCreateHtml);
        $collectionFileInput = (new DOMXPath($domCollections))->query('//*[@id="imageInput"]')->item(0);
        $this->assertNotNull($collectionFileInput);
        $this->assertFalse($collectionFileInput->hasAttribute('required'));

        $activitiesCreateHtml = $this->actingAs($owner)->get(route('admin.activities.create'))->assertOk()->getContent();
        $domActivities = new DOMDocument();
        @$domActivities->loadHTML($activitiesCreateHtml);
        $activityFileInput = (new DOMXPath($domActivities))->query('//*[@id="activityImage"]')->item(0);
        $this->assertNotNull($activityFileInput);
        $this->assertFalse($activityFileInput->hasAttribute('required'));
    }

    public function test_admin_accounts_delete_form_uses_data_confirm_attribute_with_quotes_in_username(): void
    {
        $owner = User::factory()->create(['role' => 'owner']);
        User::factory()->create([
            'role' => 'staff',
            'full_name' => "Mu'min Siregar",
            'username' => "mu'min",
        ]);

        $html = $this->actingAs($owner)
            ->get(route('admin.accounts.index'))
            ->assertOk()
            ->assertDontSee('onsubmit="return confirm(', false)
            ->assertSee('data-confirm="Yakin hapus akun mu&#039;min?"', false)
            ->getContent();

        $this->assertHasElementWithClasses($html, ['delete-account-form'], [], 'form');
    }

    public function test_error_419_view_blocks_cross_origin_referer_and_external_links_use_noopener(): void
    {
        // Cross-origin Referer must fall back to home route
        $externalRequest = Request::create('/admin/login', 'POST', [], [], [], [
            'HTTP_HOST' => 'musperin.test',
            'HTTP_REFERER' => 'https://evil.example.com/phish',
        ]);
        $this->app->instance('request', $externalRequest);
        url()->setRequest($externalRequest);

        $renderedExternal = view('errors.419')->render();
        $this->assertStringNotContainsString('evil.example.com', $renderedExternal);
        $this->assertStringContainsString('href="' . route('home') . '"', $renderedExternal);

        // Same-host Referer is preserved
        $sameHostRequest = Request::create('/admin/koleksi', 'POST', [], [], [], [
            'HTTP_HOST' => 'musperin.test',
            'HTTP_REFERER' => 'http://musperin.test/admin/koleksi/create',
        ]);
        $this->app->instance('request', $sameHostRequest);
        url()->setRequest($sameHostRequest);

        $renderedSameHost = view('errors.419')->render();
        $this->assertStringContainsString('href="http://musperin.test/admin/koleksi/create"', $renderedSameHost);

        // Footer social links have rel="noopener noreferrer"
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('rel="noopener noreferrer"', false);
    }

    public function test_seeded_sawit_article_splits_paragraphs_and_preserves_single_line_breaks_safely(): void
    {
        \Illuminate\Support\Facades\Storage::fake('public');
        $this->seed(DemoContentSeeder::class);

        $this->get(route('news.show', 'sejarah-panjang-perkebunan-kelapa-sawit-di-indonesia'))
            ->assertOk()
            ->assertDontSee('\n\n', false)
            ->assertSee('Pada tahun 1920-an, pemerintah kolonial Belanda')
            ->assertSee("window.open(shareUrl, '_blank', 'noopener,noreferrer')", false);

        $customNews = News::create([
            'title' => 'Berita Uji Baris Baru',
            'slug' => 'berita-uji-baris-baru',
            'author' => 'Redaksi',
            'content' => "Baris satu <b>tebal</b>\nBaris dua\n\nParagraf kedua",
        ]);
        NewsImage::create([
            'news_id' => $customNews->id,
            'image' => 'news/uji.jpg',
            'position' => 1,
        ]);

        $responseHtml = $this->get(route('news.show', $customNews->slug))
            ->assertOk()
            ->getContent();

        $this->assertStringContainsString('Baris satu &lt;b&gt;tebal&lt;/b&gt;<br', $responseHtml);
        $this->assertStringContainsString('<p>Paragraf kedua</p>', $responseHtml);
    }
}
