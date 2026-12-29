@php
    $staff = auth()->user()?->isStaff();
    $slides = $staff ? [
        'argo-parahyangan' => [
            'label' => 'Transaksi', 'title' => 'Verifikasi pembayaran',
            'detail' => 'Periksa pesanan dan terbitkan tiket untuk setiap penumpang.',
            'action' => 'Lihat transaksi', 'href' => '#daftar-transaksi',
        ],
        'lodaya' => [
            'label' => 'Pemeriksaan tiket', 'title' => 'Validasi tiket penumpang',
            'detail' => 'Pindai kode QR untuk mencocokkan nama, rute, dan kursi.',
            'action' => 'Validasi tiket', 'href' => route('staff.validate'),
        ],
        'whoosh' => [
            'label' => 'Data perjalanan', 'title' => 'Kelola jadwal kereta',
            'detail' => 'Atur waktu keberangkatan, harga tiket, dan stasiun pemberhentian.',
            'action' => 'Buka jadwal', 'href' => route('staff.jadwal.index'),
        ],
    ] : [
        'argo-parahyangan' => [
            'label' => 'Promo perjalanan', 'title' => 'Jalan-jalan lebih hemat',
            'detail' => 'Nikmati diskon hingga 20% untuk perjalanan pilihan.',
            'code' => 'JALANHEMAT',
        ],
        'lodaya' => [
            'label' => 'Temukan perjalanan', 'title' => 'Liburan dimulai dari sini',
            'detail' => 'Cari inspirasi rute dan rencanakan perjalananmu berikutnya.',
            'code' => 'PILIHJADWAL',
        ],
        'whoosh' => [
            'label' => 'Penawaran spesial', 'title' => 'Makin jauh, makin seru',
            'detail' => 'Cek jadwal kereta favorit dan jangan lewatkan promo terbaru.',
            'code' => 'WAKTUNYAJALAN',
        ],
    ];
@endphp
<section class="promo-carousel" aria-roledescription="karosel" aria-label="{{ $staff ? 'Layanan petugas' : 'Promo perjalanan' }}">
    @foreach ($slides as $photo => $slide)
        <div class="promo-slide" role="group" aria-label="{{ $loop->iteration }} dari {{ $loop->count }}" @if (!$loop->first) inert @endif>
            <img class="promo-photo" src="{{ asset('images/trains/'.$photo.'.webp') }}" alt=""
                srcset="{{ asset('images/trains/'.$photo.'-800.webp') }} 800w, {{ asset('images/trains/'.$photo.'.webp') }} 1600w"
                sizes="(max-width: 620px) 100vw, min(75vw, 1150px)"
                width="1600" height="888" fetchpriority="{{ $loop->first ? 'high' : 'low' }}">
            <div class="promo-copy">
                <p class="promo-eyebrow"><x-icon name="ticket" size="16"/>{{ $slide['label'] }}</p>
                <h2>{{ $slide['title'] }}</h2>
                <p>{{ $slide['detail'] }}</p>
                <div class="promo-actions">
                    <a class="promo-cta" href="{{ $slide['href'] ?? '#journey-search' }}">
                        {{ $slide['action'] ?? 'Cari jadwal' }} <x-icon name="arrow" size="16"/>
                    </a>
                    @isset($slide['code'])
                        <span class="promo-code">Kode promo <strong>{{ $slide['code'] }}</strong></span>
                    @endisset
                </div>
            </div>
        </div>
    @endforeach
    <div class="promo-controls" hidden>
        <button type="button" data-prev aria-label="Slide sebelumnya"><x-icon name="arrow" size="18"/></button>
        @foreach ($slides as $slide)
            <button type="button" data-slide aria-label="Tampilkan {{ $slide['title'] }}" aria-current="{{ $loop->first ? 'true' : 'false' }}"></button>
        @endforeach
        <button type="button" data-next aria-label="Slide berikutnya"><x-icon name="arrow" size="18"/></button>
        <button type="button" data-autoplay aria-label="Jeda pergantian slide"></button>
    </div>
    <a class="promo-credit" href="{{ asset('images/trains/kredit.txt') }}" target="_blank" rel="noopener">Kredit foto</a>
</section>
