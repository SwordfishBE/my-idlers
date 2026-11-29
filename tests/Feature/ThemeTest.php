<?php

namespace Tests\Feature;

use App\Models\Settings;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class ThemeTest extends TestCase
{
    use RefreshDatabase;

    public function test_themes_remain_selected_without_a_session(): void
    {
        $settings = Settings::create(['id' => 1]);
        $user = User::factory()->create();
        foreach ([0 => 'light', 1 => 'dark', 2 => 'neutral-dark', 3 => 'modern-dark'] as $value => $theme) {
            $settings->forceFill(['dark_mode' => $value])->save();
            Cache::forget('settings');
            $this->get('/login')->assertOk()->assertSee('data-theme="'.$theme.'"', false);
        }
        $this->actingAs($user)->get(route('settings.index'))
            ->assertOk()->assertSee('data-theme="modern-dark"', false);
    }
}
