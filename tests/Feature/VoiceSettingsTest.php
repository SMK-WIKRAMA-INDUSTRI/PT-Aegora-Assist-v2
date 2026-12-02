<?php

namespace Tests\Feature;

use App\Models\GuestBooking;
use App\Models\HotelKnowledge;
use App\Models\Room;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VoiceSettingsTest extends TestCase
{
    use RefreshDatabase;

    public function test_voice_settings_endpoint_returns_deepgram_configuration(): void
    {
        config(['deepgram.api_key' => 'test-key-123']);

        $response = $this->getJson('/api/voice/settings');

        $response->assertStatus(200)
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.enabled', true)
            ->assertJsonPath('data.settings.type', 'Settings')
            ->assertJsonPath('data.settings.audio.input.encoding', 'linear16')
            ->assertJsonPath('data.settings.audio.input.sample_rate', 48000)
            ->assertJsonPath('data.settings.audio.output.encoding', 'linear16')
            ->assertJsonPath('data.settings.audio.output.sample_rate', 24000)
            ->assertJsonPath('data.settings.audio.output.container', 'none')
            ->assertJsonPath('data.settings.agent.listen.provider.model', 'nova-3')
            ->assertJsonPath('data.settings.agent.listen.provider.language', 'id')
            ->assertJsonPath('data.settings.agent.think.provider.model', 'think-fast')
            ->assertJsonPath('data.settings.agent.think_live.provider.agent_backchannel_sensitivity', 0.73)
            ->assertJsonPath('data.settings.agent.speak.provider.model', 'flux-dewi-id')
            ->assertJsonPath('data.settings.agent.speak.provider.version', 'v2')
            ->assertJsonPath('data.settings.agent.greeting', 'Halo! Ada yang bisa saya bantu?');
    }

    public function test_voice_function_call_creates_housekeeping_ticket(): void
    {
        $response = $this->postJson('/api/voice/function-call', [
            'name' => 'create_housekeeping_ticket',
            'session_id' => 'voice-sess-1',
            'arguments' => [
                'room_number' => '305',
                'items' => '2 handuk',
            ],
        ]);

        $response->assertStatus(200)
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('result.created', true)
            ->assertJsonPath('result.room_number', '305');

        $this->assertDatabaseHas('housekeeping_tickets', [
            'room_number' => '305',
            'items' => '2 handuk',
        ]);
    }

    public function test_voice_function_call_checks_booking(): void
    {
        GuestBooking::create([
            'booking_code' => 'AEG-BKG-TEST1',
            'guest_name' => 'Rina Sari',
            'guest_phone' => '0812345678',
            'room_type' => 'Deluxe Room',
            'check_in_date' => now()->addDay()->toDateString(),
            'check_out_date' => now()->addDays(2)->toDateString(),
            'guest_count' => 2,
            'status' => 'confirmed',
        ]);

        $response = $this->postJson('/api/voice/function-call', [
            'name' => 'check_booking',
            'arguments' => [
                'booking_code' => 'AEG-BKG-TEST1',
            ],
        ]);

        $response->assertStatus(200)
            ->assertJsonPath('result.found', true)
            ->assertJsonPath('result.guest_name', 'Rina Sari');
    }

    public function test_voice_function_call_opens_booking_form(): void
    {
        $response = $this->postJson('/api/voice/function-call', [
            'name' => 'open_booking_form',
            'arguments' => [
                'room_type' => 'Deluxe',
            ],
        ]);

        $response->assertStatus(200)
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('result.opened', true)
            ->assertJsonPath('result.ui_action', 'open_booking_modal');
    }

    public function test_voice_settings_includes_database_rooms_and_knowledge(): void
    {
        config(['deepgram.api_key' => 'test-key-123']);

        Room::create([
            'name' => 'Presidential Sky Villa',
            'slug' => 'presidential-sky-villa',
            'category' => 'suite',
            'price_per_night' => 5500000,
            'tax_percent' => 21,
            'capacity' => 4,
            'size_sqm' => 120,
            'bed_type' => '2 King Beds',
            'total_units' => 2,
            'is_available' => true,
            'facilities' => ['Private Pool', 'Butler 24/7'],
        ]);

        HotelKnowledge::create([
            'category' => 'dining',
            'title' => 'The Verandah Sarapan',
            'content' => 'Sarapan prasmanan disajikan pukul 06.00 hingga 10.30 WIB.',
            'location' => 'Lantai Lobby',
            'operating_hours' => '06:00 - 10:30 WIB',
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $response = $this->getJson('/api/voice/settings');

        $response->assertStatus(200);
        $prompt = $response->json('data.settings.agent.think.prompt');
        $this->assertStringContainsString('Presidential Sky Villa', $prompt);
        $this->assertStringContainsString('IDR 5.500.000', $prompt);
        $this->assertStringContainsString('The Verandah Sarapan', $prompt);
        $this->assertStringContainsString('06.00 hingga 10.30 WIB', $prompt);
    }
}
