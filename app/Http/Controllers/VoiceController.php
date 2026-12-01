<?php

namespace App\Http\Controllers;

use App\Models\GuestBooking;
use App\Models\HousekeepingTicket;
use App\Models\RoomOrder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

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

        return response()->json([
            'status' => 'success',
            'data' => [
                'enabled' => true,
                'ws_url' => config('deepgram.agent_url'),
                'auth_type' => 'token',
                'token' => $apiKey,
                'settings' => config('deepgram.settings'),
            ],
        ]);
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
