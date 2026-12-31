<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class LandingController extends Controller
{
    public function index(): View
    {
        return view('landing', [
            'services' => $this->services(),
            'packages' => $this->packages(),
            'steps' => $this->steps(),
            'reviews' => $this->reviews(),
            'faqs' => $this->faqs(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $packageNames = array_column($this->packages()[$request->input('vehicle_type')] ?? [], 'name');

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'phone' => ['required', 'string', 'regex:/^(\+62|62|0)8[0-9]{7,12}$/'],
            'vehicle_type' => ['required', Rule::in(['mobil', 'motor'])],
            'package' => ['required', Rule::in($packageNames)],
            'booking_date' => ['required', 'date', 'after_or_equal:today'],
            'booking_time' => ['required', 'date_format:H:i'],
            'notes' => ['nullable', 'string', 'max:500'],
        ], [
            'phone.regex' => 'Format nomor WhatsApp tidak valid (contoh: 081234567890).',
            'booking_date.after_or_equal' => 'Tanggal booking tidak boleh di masa lalu.',
            'package.in' => 'Paket tidak tersedia untuk jenis kendaraan ini.',
        ]);

        $booking = Booking::create($validated);

        return redirect()
            ->to(route('home').'#booking')
            ->with('success', "Terima kasih {$booking->name}! Booking Anda sudah tersimpan. Anda akan diarahkan ke WhatsApp untuk mengirim detail booking.")
            ->with('wa_booking_url', $this->whatsappUrl($this->bookingMessage($booking)));
    }

    private function whatsappUrl(string $message): string
    {
        return 'https://wa.me/'.config('services.whatsapp.number').'?text='.rawurlencode($message);
    }

    private function bookingMessage(Booking $booking): string
    {
        return implode("\n", array_filter([
            'Halo '.config('app.name').', saya ingin konfirmasi booking:',
            '',
            "No. Booking: #{$booking->id}",
            "Nama: {$booking->name}",
            "No. WA: {$booking->phone}",
            'Kendaraan: '.ucfirst($booking->vehicle_type),
            "Paket: {$booking->package}",
            'Tanggal: '.$booking->booking_date->translatedFormat('l, d F Y'),
            "Jam: {$booking->booking_time}",
            $booking->notes ? "Catatan: {$booking->notes}" : null,
        ], fn ($line) => $line !== null));
    }

    private function services(): array
    {
        return [
            ['icon' => 'droplet', 'title' => 'Cuci Steam Hidrolik', 'desc' => 'Bodi, kolong, dan velg dibersihkan tuntas dengan tekanan tinggi tanpa merusak cat.'],
            ['icon' => 'sparkles', 'title' => 'Snow Wash Premium', 'desc' => 'Busa salju pH-balanced yang mengangkat kotoran membandel dan menjaga kilau cat.'],
            ['icon' => 'armchair', 'title' => 'Interior Detailing', 'desc' => 'Vacuum, shampo jok, dashboard, dan plafon bersih wangi seperti baru.'],
            ['icon' => 'shield', 'title' => 'Wax & Coating', 'desc' => 'Lapisan pelindung anti air dan UV agar kendaraan kinclong lebih lama.'],
            ['icon' => 'engine', 'title' => 'Cuci Mesin', 'desc' => 'Ruang mesin dibersihkan aman dengan dressing khusus agar tampak rapi.'],
            ['icon' => 'bike', 'title' => 'Steam Motor Express', 'desc' => 'Motor bersih kinclong dalam 20 menit, termasuk rantai dan semir ban.'],
        ];
    }

    private function packages(): array
    {
        return [
            'mobil' => [
                ['name' => 'Basic Wash', 'price' => 40000, 'duration' => '30 menit', 'popular' => false, 'features' => ['Cuci bodi & velg', 'Snow wash', 'Cuci kolong hidrolik', 'Semir Ban', 'Vacuum interior ringan']],
                // ['name' => 'Basic Wash', 'price' => 50000, 'duration' => '30 menit', 'popular' => false, 'features' => ['Cuci bodi & velg', 'Semir ban', 'Vacuum interior ringan', 'Lap kaca']],
                // ['name' => 'Premium Wash', 'price' => 85000, 'duration' => '60 menit', 'popular' => true, 'features' => ['Semua di Basic', 'Snow wash premium', 'Cuci kolong hidrolik', 'Pewangi kabin', 'Dashboard dressing']],
                // ['name' => 'Full Detailing', 'price' => 250000, 'duration' => '3 jam', 'popular' => false, 'features' => ['Semua di Premium', 'Cuci mesin', 'Shampo jok & plafon', 'Wax pelindung cat', 'Garansi kepuasan']],
            ],
            'motor' => [
                ['name' => 'Motor Kecil', 'price' => 12000, 'duration' => '15 menit', 'popular' => false, 'features' => ['Cuci bodi & velg', 'Semir ban', 'Lap kering']],
                ['name' => 'Motor Besar', 'price' => 15000, 'duration' => '20 menit', 'popular' => false, 'features' => ['Cuci bodi & velg', 'Semir ban', 'Lap kering']],
                // ['name' => 'Basic Wash', 'price' => 15000, 'duration' => '15 menit', 'popular' => false, 'features' => ['Cuci bodi & velg', 'Semir ban', 'Lap kering']],
                // ['name' => 'Premium Wash', 'price' => 25000, 'duration' => '25 menit', 'popular' => true, 'features' => ['Semua di Basic', 'Snow wash premium', 'Pembersihan rantai', 'Pelumas rantai', 'Pengkilap bodi']],
                // ['name' => 'Full Detailing', 'price' => 75000, 'duration' => '90 menit', 'popular' => false, 'features' => ['Semua di Premium', 'Cuci mesin & blok', 'Poles bodi', 'Coating spakbor', 'Garansi kepuasan']],
            ],
        ];
    }

    private function steps(): array
    {
        return [
            ['title' => 'Booking Online', 'desc' => 'Pilih paket dan jadwal lewat form atau WhatsApp.'],
            ['title' => 'Datang Tanpa Antre', 'desc' => 'Kendaraan Anda langsung kami tangani sesuai jadwal.'],
            ['title' => 'Proses Steam', 'desc' => 'Dikerjakan oleh tim berpengalaman dengan produk premium.'],
            ['title' => 'Siap Kinclong', 'desc' => 'Cek hasilnya, bayar via cash/QRIS, dan berangkat!'],
        ];
    }

    /**
     * Ulasan Google Maps dari config/reviews.php; testimoni contoh dipakai selama daftarnya kosong.
     */
    private function reviews(): array
    {
        $items = config('reviews.items', []);
        $isGoogle = $items !== [];

        return [
            'source' => $isGoogle ? 'google' : 'local',
            'rating' => (float) (config('reviews.rating') ?? 4.9),
            'total' => config('reviews.total'),
            'url' => config('reviews.google_maps_url'),
            'reviews' => array_map(fn (array $review) => [
                'name' => $review['name'],
                'photo' => $review['photo'] ?? null,
                'rating' => (int) ($review['rating'] ?? 5),
                'text' => $review['text'],
                'meta' => $review['date'] ?? $review['vehicle'] ?? null,
                'url' => null,
            ], $isGoogle ? $items : $this->testimonials()),
        ];
    }

    private function testimonials(): array
    {
        return [
            ['name' => 'Rizky Pratama', 'vehicle' => 'Toyota Fortuner', 'rating' => 5, 'text' => 'Hasilnya kinclong banget, kolong mobil sampai bersih. Booking online bikin nggak perlu antre lama.'],
            ['name' => 'Dewi Anggraini', 'vehicle' => 'Honda Scoopy', 'rating' => 5, 'text' => 'Motor saya jadi kayak baru keluar dealer. Harganya juga ramah di kantong, recommended!'],
            ['name' => 'Andi Setiawan', 'vehicle' => 'Mitsubishi Xpander', 'rating' => 5, 'text' => 'Full detailing-nya juara. Interior wangi, jok bersih, nodanya hilang semua. Pasti langganan.'],
        ];
    }

    private function faqs(): array
    {
        return [
            // ['q' => 'Apakah harus booking terlebih dahulu?', 'a' => 'Tidak wajib, namun pelanggan yang booking akan diprioritaskan sehingga tidak perlu menunggu antrean.'],
            ['q' => 'Berapa lama proses pencucian?', 'a' => 'Tergantung paket: 15–25 menit untuk motor dan 30 menit hingga 35 menit untuk mobil.'],
            ['q' => 'Apakah aman untuk cat dan stiker kendaraan?', 'a' => 'Aman. Kami menggunakan sabun pH-balanced dan tekanan air yang disesuaikan untuk setiap bagian kendaraan.'],
            ['q' => 'Metode pembayaran apa saja yang tersedia?', 'a' => 'Kami baru menerima pembayaran tunai.'],
        ];
    }
}