<?php

namespace App\Http\Controllers;

use App\Models\GuestBooking;
use App\Models\HotelKnowledge;
use App\Models\HotelSetting;
use App\Models\HousekeepingTicket;
use App\Models\Room;
use App\Models\RoomOrder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Throwable;

class VoiceController extends Controller
{
    /**
     * Return Deepgram Voice Agent settings and connection token.
     */
    public function settings(): JsonResponse
    {
        $apiKey = config('deepgram.api_key');

        if (empty($apiKey)) {
            return response()->json([
                'status' => 'success',
                'data' => [
                    'enabled' => false,
                ],
            ]);
        }

        $settings = config('deepgram.settings');
        $hotelContext = $this->buildHotelVoiceContext();
        if (!empty($hotelContext)) {
            $settings['agent']['think']['prompt'] .= "\n\n" . $hotelContext;
        }

        return response()->json([
            'status' => 'success',
            'data' => [
                'enabled' => true,
                'ws_url' => config('deepgram.agent_url'),
                'auth_type' => 'token',
                'token' => $apiKey,
                'settings' => $settings,
            ],
        ]);
    }

    /**
     * Build official hotel rooms, facilities, and policy context from database for Voice Agent.
     */
    protected function buildHotelVoiceContext(): string
    {
        $lines = [];

        try {
            $hotelName = HotelSetting::getVal('hotel_name', 'Aegora Hotel & Hospitality');
            $persona = HotelSetting::getVal('ai_persona', 'jakarta_business');

            $personaHint = match ($persona) {
                'bali_resort' => 'Santai, hangat, dan akrab ala Bali Resort.',
                'luxury_heritage' => 'Anggun, berkelas, dan penuh tata krama.',
                default => 'Profesional, hangat, sopan, dan efisien layaknya hotel bintang lima.',
            };

            $lines[] = "# Data Resmi {$hotelName}";
            $lines[] = "Gaya Bahasa Hotel: {$personaHint}";

            $rooms = Room::where('is_available', true)->orderBy('price_per_night')->get();
            if ($rooms->isNotEmpty()) {
                $lines[] = "\n## Daftar Kamar & Tarif Resmi:";
                foreach ($rooms as $room) {
                    $price = 'IDR ' . number_format((float) $room->price_per_night, 0, ',', '.');
                    $facList = is_array($room->facilities) ? implode(', ', $room->facilities) : '';
                    $lines[] = "- {$room->name} ({$room->size_sqm} m², maks {$room->capacity} tamu, {$room->bed_type}): {$price} per malam (+{$room->tax_percent}% pajak & layanan). Fasilitas: {$facList}. {$room->description}";
                }
            } else {
                $lines[] = "\n## Daftar Kamar & Tarif Resmi:";
                $lines[] = "- Deluxe King / Twin Room (36 m², maks 2 tamu): Mulai IDR 1.250.000++ per malam. Fasilitas: Pemandangan Kota, Tempat Tidur King Koil, Walk-in Rain Shower, Smart TV 55 inci, Wi-Fi cepat.";
                $lines[] = "- Executive Club Suite (58 m², maks 3 tamu): Mulai IDR 2.450.000++ per malam. Fasilitas: Akses Club Lounge Lantai 21 (Evening Cocktails & Canapes gratis), Bathtub Marmer, Mesin Kopi Nespresso, ruang tamu terpisah.";
            }

            $knowledge = HotelKnowledge::where('is_active', true)->orderBy('sort_order')->get();
            if ($knowledge->isNotEmpty()) {
                $lines[] = "\n## Informasi Fasilitas, Jam Operasional & Kebijakan Resmi:";
                foreach ($knowledge as $item) {
                    $meta = array_filter([
                        $item->location ? "Lokasi: {$item->location}" : null,
                        $item->operating_hours ? "Jam: {$item->operating_hours}" : null,
                        $item->extra_fee ? "Biaya: {$item->extra_fee}" : null,
                    ]);
                    $metaStr = !empty($meta) ? ' [' . implode(' | ', $meta) . ']' : '';
                    $lines[] = "- [{$item->category}] {$item->title}{$metaStr}: " . $item->getLocalizedContent('id');
                }
            } else {
                $lines[] = "\n## Informasi Fasilitas, Jam Operasional & Kebijakan Resmi:";
                $lines[] = "- Waktu Check-in: Mulai pukul 14.00 WIB. Waktu Check-out: Maksimal pukul 12.00 WIB (tersedia ekspres check-out).";
                $lines[] = "- The Verandah Restaurant (Lantai Lobby, 06.00 - 23.00 WIB): All-day fine dining & layanan antar ke kamar (Nasi Goreng Truffle IDR 185.000++, Wagyu Ribeye IDR 640.000++, High Tea Set IDR 290.000++). Tagihan masuk ke folio kamar.";
                $lines[] = "- Aegora Spa & Wellness (Lantai 5, 09.00 - 22.00 WIB): Royal Balinese Massage 90 menit IDR 750.000++, Javanese Lulur Ritual 120 menit IDR 950.000++, Couples Retreat IDR 1.450.000++.";
                $lines[] = "- Infinity Pool & Sky Lounge (Lantai 3, 06.00 - 21.00 WIB) & Fitness Center (24 Jam): Gratis untuk tamu menginap.";
                $lines[] = "- Private Airport Transfer: Tersedia layanan antar-jemput bandara 24/7 menggunakan Executive Sedan / Luxury MPV.";
                $lines[] = "- Wi-Fi Hotel: Jaringan 'Aegora_Guest_5G', gratis tanpa batas untuk seluruh tamu.";
                $lines[] = "- Kontak Staf Langsung: Tekan angka 0 di telepon kamar (Front Desk) atau WhatsApp Concierge +62 812-3456-7890.";
            }
        } catch (Throwable) {
            // Safe fallback if database tables are unavailable
        }

        return implode("\n", $lines);
    }

    /**
     * Execute function calls requested by the Deepgram Voice Agent.
     */
    public function handleFunctionCall(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'arguments' => 'nullable|array',
            'session_id' => 'nullable|string|max:100',
        ]);

        $name = $validated['name'];
        $args = $validated['arguments'] ?? [];
        $sessionId = $validated['session_id'] ?? null;

        switch ($name) {
            case 'open_booking_form':
                return response()->json([
                    'status' => 'success',
                    'result' => [
                        'opened' => true,
                        'ui_action' => 'open_booking_modal',
                        'room_type' => $args['room_type'] ?? null,
                        'message' => 'Formulir reservasi kamar interaktif telah dibuka di layar tamu.',
                    ],
                ]);

            case 'check_booking':
                $code = strtoupper(trim((string) ($args['booking_code'] ?? '')));
                $booking = GuestBooking::where('booking_code', $code)->first();

                if (!$booking) {
                    return response()->json([
                        'status' => 'success',
                        'result' => [
                            'found' => false,
                            'message' => "Kode booking {$code} tidak ditemukan.",
                        ],
                    ]);
                }

                return response()->json([
                    'status' => 'success',
                    'result' => [
                        'found' => true,
                        'booking_code' => $booking->booking_code,
                        'guest_name' => $booking->guest_name,
                        'room_type' => $booking->room_type,
                        'check_in_date' => $booking->check_in_date?->format('d M Y'),
                        'check_out_date' => $booking->check_out_date?->format('d M Y'),
                        'status' => $booking->status,
                    ],
                ]);

            case 'create_housekeeping_ticket':
                $roomNumber = trim((string) ($args['room_number'] ?? ''));
                $items = trim((string) ($args['items'] ?? ''));
                $ticketCode = 'HK-' . strtoupper(Str::random(5));

                $ticket = HousekeepingTicket::create([
                    'ticket_code' => $ticketCode,
                    'session_id' => $sessionId,
                    'room_number' => $roomNumber,
                    'items' => $items,
                    'status' => 'pending',
                ]);

                return response()->json([
                    'status' => 'success',
                    'result' => [
                        'created' => true,
                        'ticket_code' => $ticket->ticket_code,
                        'room_number' => $ticket->room_number,
                        'items' => $ticket->items,
                        'status' => $ticket->status,
                    ],
                ]);

            case 'create_room_order':
                $roomNumber = trim((string) ($args['room_number'] ?? ''));
                $type = strtolower(trim((string) ($args['type'] ?? 'fnb')));
                if (!in_array($type, ['fnb', 'spa'], true)) {
                    $type = 'fnb';
                }
                $items = trim((string) ($args['items'] ?? ''));
                $orderCode = 'ORD-' . strtoupper(Str::random(5));

                $order = RoomOrder::create([
                    'order_code' => $orderCode,
                    'session_id' => $sessionId,
                    'room_number' => $roomNumber,
                    'type' => $type,
                    'items_json' => ['summary' => $items],
                    'total_amount' => 0,
                    'billed_to_folio' => true,
                    'status' => 'confirmed',
                ]);

                return response()->json([
                    'status' => 'success',
                    'result' => [
                        'created' => true,
                        'order_code' => $order->order_code,
                        'room_number' => $order->room_number,
                        'type' => $order->type,
                        'items' => $items,
                        'billed_to_folio' => true,
                        'status' => $order->status,
                    ],
                ]);

            default:
                return response()->json([
                    'status' => 'error',
                    'result' => [
                        'error' => "Fungsi {$name} tidak dikenali.",
                    ],
                ], 400);
        }
    }
}
