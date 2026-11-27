<?php

namespace Tests\Feature;

use App\Models\ThemeSetting;
use App\Models\User;
use Tests\TestCase;

class MobileThemeColorTest extends TestCase
{
    private function getAdmin(): User
    {
        return User::where('roles', 'admin')->first() ?? User::first();
    }

    public function test_admin_can_update_mobile_and_tablet_menu_colors_and_frontend_renders_css_variables(): void
    {
        $admin = $this->getAdmin();
        $setting = ThemeSetting::current();
        $backup = $setting->toArray();

        try {
            // Admin page shows Mobile & Tablet color customization section
            $this->actingAs($admin)->get(route('theme.index'))
                ->assertStatus(200)
                ->assertSee('Kustomisasi Warna Menu Mobile & Tablet', false)
                ->assertSee('mobile_item_bg_color', false)
                ->assertSee('mobile_item_text_color', false);

            // Update theme with custom mobile & tablet colors
            $this->actingAs($admin)->post(route('theme.update'), [
                'header_bg_color' => $setting->header_bg_color ?: '#f9dc4b',
                'header_text_color' => $setting->header_text_color ?: '#000000',
                'header_active_bg_color' => $setting->header_active_bg_color ?: '#000000',
                'header_active_text_color' => $setting->header_active_text_color ?: '#ffffff',
                'header_login_bg_color' => $setting->header_login_bg_color ?: '#000000',
                'header_login_text_color' => $setting->header_login_text_color ?: '#ffffff',
                'topbar_bg_color' => $setting->topbar_bg_color ?: '#000000',
                'topbar_text_color' => $setting->topbar_text_color ?: '#ffffff',
                'mobile_panel_bg_color' => '#fef08a',
                'mobile_panel_border_color' => '#111827',
                'mobile_item_bg_color' => '#ffffff',
                'mobile_item_text_color' => '#0f172a',
                'mobile_active_bg_color' => '#111827',
                'mobile_active_text_color' => '#fde047',
                'mobile_dropdown_bg_color' => '#f8fafc',
                'mobile_dropdown_text_color' => '#1e293b',
                'mobile_hamburger_bg_color' => '#ffffff',
                'mobile_hamburger_icon_color' => '#111827',
            ])->assertRedirect();

            $setting->refresh();
            $this->assertSame('#ffffff', $setting->mobile_item_bg_color);
            $this->assertSame('#0f172a', $setting->mobile_item_text_color);

            // Frontend homepage renders the mobile & tablet CSS variables
            $this->get(route('homepage'))
                ->assertStatus(200)
                ->assertSee('--mob-panel-bg: #fef08a;', false)
                ->assertSee('--mob-item-bg: #ffffff;', false)
                ->assertSee('--mob-item-text: #0f172a;', false)
                ->assertSee('--mob-act-bg: #111827;', false)
                ->assertSee('--mob-act-text: #fde047;', false);
        } finally {
            $setting->update($backup);
        }
    }

    public function test_pendaftaran_pmb_is_link_only_in_admin_and_frontend(): void
    {
        $admin = $this->getAdmin();

        // Admin edit page for pendaftaran-pmb shows the link-only form
        $this->actingAs($admin)->get(route('akademik.portal.edit', 'pendaftaran-pmb'))
            ->assertStatus(200)
            ->assertSee('Link URL Pendaftaran Mahasiswa Baru (PMB)')
            ->assertSee('Simpan Link Pendaftaran PMB')
            ->assertDontSee('File Dokumen Unduhan (PDF / DOC)');

        // Visiting /portal/pendaftaran-pmb redirects directly to the PMB URL
        $item = \App\Http\Controllers\AkademikController::getOrCreateItem('pendaftaran-pmb');
        $expectedUrl = !empty($item->link_url) ? $item->link_url : 'https://pmb.uis.ac.id';

        $this->get(route('homepage.portal.page', 'pendaftaran-pmb'))
            ->assertRedirect($expectedUrl);
    }
}
