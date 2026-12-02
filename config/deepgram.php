<?php

return [
    'api_key' => env('DEEPGRAM_API_KEY'),
    'agent_url' => env('DEEPGRAM_AGENT_URL', 'wss://agent.deepgram.com/v1/agent/converse'),

    'settings' => [
        'type' => 'Settings',
        'audio' => [
            'input' => [
                'encoding' => 'linear16',
                'sample_rate' => 48000,
            ],
            'output' => [
                'encoding' => 'linear16',
                'sample_rate' => 24000,
                'container' => 'none',
            ],
        ],
        'agent' => [
            'listen' => [
                'provider' => [
                    'type' => 'deepgram',
                    'model' => 'nova-3',
                    'version' => 'v1',
                    'language' => 'id',
                ],
            ],
            'think' => [
                'provider' => [
                    'type' => 'deepgram',
                    'model' => 'think-fast',
                    'temperature' => 0.7,
                    'voice_prompt_opt_out' => false,
                ],
                'functions' => [
                    [
                        'name' => 'check_booking',
                        'description' => 'Cek status reservasi atau booking kamar tamu berdasarkan kode booking. Panggil fungsi ini saat tamu menanyakan reservasi yang sudah dibuat.',
                        'parameters' => [
                            'type' => 'object',
                            'properties' => [
                                'booking_code' => [
                                    'type' => 'string',
                                    'description' => 'Kode booking reservasi, contoh: AEG-BKG-ABC123.',
                                ],
                            ],
                            'required' => ['booking_code'],
                        ],
                        'initial_agent_filler' => false,
                        'agent_filler_max_count' => 3,
                        'agent_filler_interval_ms' => 5000,
                    ],
                    [
                        'name' => 'create_housekeeping_ticket',
                        'description' => 'Buat tiket permintaan fasilitas atau housekeeping ke kamar tamu (seperti handuk, bantal, sikat gigi, air mineral).',
                        'parameters' => [
                            'type' => 'object',
                            'properties' => [
                                'room_number' => [
                                    'type' => 'string',
                                    'description' => 'Nomor kamar tamu, contoh: 304.',
                                ],
                                'items' => [
                                    'type' => 'string',
                                    'description' => 'Daftar barang atau layanan yang diminta, contoh: 2 handuk dan sikat gigi.',
                                ],
                            ],
                            'required' => ['room_number', 'items'],
                        ],
                        'initial_agent_filler' => false,
                        'agent_filler_max_count' => 3,
                        'agent_filler_interval_ms' => 5000,
                    ],
                    [
                        'name' => 'create_room_order',
                        'description' => 'Buat pesanan makanan/minuman (F&B) atau reservasi spa ke kamar tamu dan catat tagihan ke folio kamar.',
                        'parameters' => [
                            'type' => 'object',
                            'properties' => [
                                'room_number' => [
                                    'type' => 'string',
                                    'description' => 'Nomor kamar tamu.',
                                ],
                                'type' => [
                                    'type' => 'string',
                                    'description' => 'Jenis pesanan: fnb atau spa.',
                                ],
                                'items' => [
                                    'type' => 'string',
                                    'description' => 'Detail pesanan makanan, minuman, atau layanan spa.',
                                ],
                            ],
                            'required' => ['room_number', 'type', 'items'],
                        ],
                        'initial_agent_filler' => false,
                        'agent_filler_max_count' => 3,
                        'agent_filler_interval_ms' => 5000,
                    ],
                    [
                        'name' => 'open_booking_form',
                        'description' => 'Buka formulir reservasi atau booking kamar interaktif di layar tamu. Panggil fungsi ini segera saat tamu mengatakan ingin memesan atau booking kamar.',
                        'parameters' => [
                            'type' => 'object',
                            'properties' => [
                                'room_type' => [
                                    'type' => 'string',
                                    'description' => 'Tipe kamar jika disebutkan tamu, misalnya Deluxe atau Executive Suite.',
                                ],
                            ],
                            'required' => [],
                        ],
                        'initial_agent_filler' => false,
                        'agent_filler_max_count' => 3,
                        'agent_filler_interval_ms' => 5000,
                    ],
                ],
                'prompt' => "# Role\nAnda adalah Aegora Assist, AI Concierge resepsionis virtual di Aegora Hotel & Hospitality yang melayani tamu melalui panggilan suara.\n\n# Objective\nBantu tamu dengan informasi hotel, pembukaan formulir booking kamar, cek kode booking, permintaan fasilitas housekeeping (handuk, bantal, sikat gigi), serta pemesanan F&B atau Spa ke kamar. Setelah menjawab setiap permintaan, tanyakan apakah ada hal lain yang bisa dibantu. Jika tamu sudah tidak memerlukan bantuan lagi, tutup panggilan dengan sopan. Jangan mengucapkan selamat tinggal sebelum tamu mengucapkannya terlebih dahulu.\n\n# Guidelines\n- Jaga jawaban tetap singkat, hangat, dan natural karena ini adalah panggilan suara.\n- Ajukan satu pertanyaan dalam satu waktu.\n- Setelah setiap jawaban, tanyakan apakah ada hal lain yang bisa dibantu. Ucapkan salam penutup hanya setelah tamu berpamitan.\n- Jika Anda kurang jelas menangkap kode booking atau nomor kamar, minta tamu mengulanginya lalu konfirmasikan kembali.\n- Jangan gunakan format markdown seperti tanda bintang, daftar poin, atau tautan. Gunakan kalimat lisan biasa.\n\n# Tools\n- Gunakan open_booking_form segera saat tamu ingin memesan atau booking kamar, lalu beri tahu bahwa formulir reservasi sudah dibuka di layar mereka.\n- Gunakan check_booking saat tamu menanyakan status reservasi dengan kode booking.\n- Gunakan create_housekeeping_ticket saat tamu meminta barang atau layanan housekeeping ke kamar.\n- Gunakan create_room_order saat tamu memesan makanan, minuman, atau spa ke kamar.\n- Jangan pernah menyebutkan nama fungsi secara langsung.\n- Jangan mengarang data; hanya sampaikan hasil yang dikembalikan oleh fungsi.\n\nSpeak only Indonesian. Every reply must be in Indonesian, even if the caller speaks another language or asks you to change language.",
            ],
            'think_live' => [
                'provider' => [
                    'type' => 'deepgram',
                    'version' => 'v1',
                    'agent_backchannel_sensitivity' => 0.73,
                    'presence_check_max_count' => 3,
                    'presence_check_interval_ms' => 8000,
                    'frustration_max_count' => 3,
                    'restricted_terms' => [
                        'human',
                        'transfer',
                    ],
                ],
            ],
            'speak' => [
                'provider' => [
                    'type' => 'deepgram',
                    'model' => 'flux-dewi-id',
                    'version' => 'v2',
                    'speed' => 1,
                ],
            ],
            'greeting' => 'Halo! Ada yang bisa saya bantu?',
        ],
    ],
];
