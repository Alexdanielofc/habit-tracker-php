<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ModuleTwoVisualIdentityTest extends TestCase
{
    use RefreshDatabase;

    public function test_self_hosted_ibm_plex_sans_font_files_exist_locally(): void
    {
        $this->assertFileExists(public_path('fonts/ibm-plex-sans-latin-400-700.woff2'));
        $this->assertFileExists(public_path('fonts/ibm-plex-sans-latin-ext-400-700.woff2'));
    }

    public function test_layout_preloads_local_font_without_external_google_fonts_and_includes_anti_fouc_script(): void
    {
        $response = $this->get(route('site.index'));

        $response->assertOk();
        $html = $response->getContent();

        $this->assertStringContainsString('fonts/ibm-plex-sans-latin-400-700.woff2', $html);
        $this->assertStringNotContainsString('fonts.googleapis.com', $html);
        $this->assertStringNotContainsString('fonts.gstatic.com', $html);
        $this->assertStringContainsString("localStorage.getItem('theme')", $html);
        $this->assertStringContainsString("setAttribute('data-theme', 'dark')", $html);
    }

    public function test_header_and_footer_render_theme_toggle_mobile_menu_and_author_signature(): void
    {
        $user = User::factory()->create(['name' => 'Alex Nunes']);

        $response = $this->actingAs($user)->get(route('habits.index'));

        $response->assertOk();
        $html = $response->getContent();

        $this->assertStringContainsString('data-theme-toggle', $html);
        $this->assertStringContainsString('data-mobile-menu-toggle', $html);
        $this->assertStringContainsString('id="mobile-menu"', $html);
        $this->assertStringContainsString('https://alexdanielofc.github.io/', $html);
        $this->assertStringContainsString('Alex<span class="text-blu4">Nunes</span>', $html);
    }
}
