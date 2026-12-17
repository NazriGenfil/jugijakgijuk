@php
    $slides = [
        ['sunset','Promo perjalanan','Jalan-jalan lebih hemat','Nikmati diskon hingga 20% untuk perjalanan pilihan.','JALANHEMAT','HEMAT HINGGA 20%'],
        ['ocean','Temukan perjalanan','Liburan dimulai dari sini','Cari inspirasi rute dan rencanakan perjalananmu berikutnya.','PILIHJADWAL','SAATNYA LIBURAN'],
        ['violet','Penawaran spesial','Makin jauh, makin seru','Cek jadwal kereta favorit dan jangan lewatkan promo terbaru.','WAKTUNYAJALAN','MULAI PETUALANGAN'],
    ];
@endphp
<section class="promo-carousel promo-sunset" aria-label="Promo perjalanan">
    @foreach ($slides as [$tone,$eyebrow,$title,$detail,$code,$badge])
        <div data-tone="{{ $tone }}" @if (!$loop->first) hidden @endif>
            <div class="promo-copy">
                <p class="promo-eyebrow"><x-icon name="ticket" size="15"/>{{ $eyebrow }}</p>
                <h2>{{ $title }}</h2><p>{{ $detail }}</p>
                <span class="promo-code">Kode promo <strong>{{ $code }}</strong></span>
                <a class="promo-cta" href="#journey-search">Cari jadwal <x-icon name="arrow" size="16"/></a>
            </div>
            <div class="promo-art" aria-hidden="true">
                <span class="promo-sun"></span>
                <span class="promo-hill promo-hill-back"></span><span class="promo-hill promo-hill-front"></span>
                <span class="promo-track promo-track-back"></span><span class="promo-track promo-track-front"></span>
                <div class="promo-train"><x-icon name="train" size="132"/></div>
                <div class="promo-ticket"><span>{{ $badge }}</span><strong>{{ $loop->first ? '20%' : 'GO!' }}</strong><small>Rencanakan trip-mu</small></div>
            </div>
        </div>
    @endforeach
    <div class="promo-controls">
        <button data-prev aria-label="Promo sebelumnya">‹</button>
        <div>
            @foreach ($slides as $slide)
                <button data-slide aria-label="Tampilkan promo {{ $loop->iteration }}" @class(['active'=>$loop->first])></button>
            @endforeach
        </div>
        <button data-next aria-label="Promo selanjutnya">›</button>
    </div>
</section>
