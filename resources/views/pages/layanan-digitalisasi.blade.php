@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/layanan-digitalisasi.css') }}?v={{ filemtime(public_path('assets/css/layanan-digitalisasi.css')) }}">
@endpush

@php
    // Daftar aplikasi yang sudah dibangun.
    // Isi 'url' dengan alamat aplikasi. Jika null, tombol tampil sebagai "Tautan belum tersedia".
    $apps = [
        [
            'name' => 'Sistem Honorarium GTK Non ASN',
            'short' => 'Honorarium GTK',
            'category' => 'Kepegawaian',
            'desc' => 'Pengusulan pegawai, absensi, hak pembayaran, hingga rekap honor Guru dan Tenaga Kependidikan Non ASN.',
            'users' => 'Madrasah & Kanwil',
            'cover' => 'assets/images/apps/honorarium-gtk.png',
            'url' => 'https://ump-gtk.penmad-dki.org/login',
        ],
        [
            'name' => 'ERKAM BOP Madrasah Negeri',
            'short' => 'ERKAM BOP',
            'category' => 'Keuangan',
            'desc' => 'Perencanaan dan pelaporan penggunaan Bantuan Operasional Pendidikan pada madrasah negeri.',
            'users' => 'Madrasah Negeri',
            'cover' => 'assets/images/apps/erkam-bop.webp',
            'url' => 'http://erkam-bop.penmad-dki.org/',
        ],
        [
            'name' => 'Jakarta Madrasah Competition',
            'short' => 'JMC',
            'category' => 'Kompetisi',
            'desc' => 'Pendaftaran, jadwal tanding, dan klasemen kompetisi RA, MI, MTs, dan MA tingkat provinsi.',
            'users' => 'Siswa & Madrasah',
            'cover' => 'assets/images/apps/jmc.png',
            'url' => 'http://jmc.penmad-dki.org/',
        ],
        [
            'name' => 'Jakarta Madrasah Awards',
            'short' => 'SIPRESMA',
            'category' => 'Prestasi',
            'desc' => 'Pendataan, verifikasi, dan publikasi prestasi madrasah di lingkungan Kanwil Kemenag DKI Jakarta.',
            'users' => 'Madrasah & Kanwil',
            'cover' => null,
            'logo' => 'assets/images/sipresmalgoo.png',
            'url' => 'https://jma.penmad-dki.org',
        ],
    ];
@endphp

@section('content')
    <section class="pa-section">
        <div class="container-fluid px-lg-5 px-4">

            <header class="pa-header">
                <div>
                    <p class="pa-eyebrow">Layanan Digital Bidang Pendidikan Madrasah</p>
                    <h1 class="pa-title">Pusat Aplikasi</h1>
                    <p class="pa-lead">
                        Aplikasi yang dikembangkan dan dikelola Bidang Pendidikan Madrasah
                        Kanwil Kemenag Provinsi DKI Jakarta untuk mendukung layanan madrasah.
                    </p>
                </div>
                <div class="pa-count">
                    <span class="pa-count-num">{{ count($apps) }}</span>
                    <span class="pa-count-label">aplikasi<br>tersedia</span>
                </div>
            </header>

            <div class="pa-grid">
                @foreach ($apps as $i => $app)
                    <article class="pa-card">
                        <div class="pa-cover">
                            @if ($app['cover'])
                                <img src="{{ asset($app['cover']) }}" alt="Tampilan {{ $app['name'] }}" loading="lazy">
                            @else
                                <div class="pa-cover-logo">
                                    <img src="{{ asset($app['logo']) }}" alt="Logo {{ $app['short'] }}" loading="lazy">
                                    <div>
                                        <span class="pa-cover-logo-name">{{ $app['name'] }}</span>
                                        <span class="pa-cover-logo-sub">{{ $app['short'] }} · DKI Jakarta</span>
                                    </div>
                                </div>
                            @endif
                        </div>

                        <div class="pa-body">
                            <div class="pa-meta">
                                <span class="pa-index">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
                                <span class="pa-category">{{ $app['category'] }}</span>
                            </div>

                            <h2 class="pa-name">{{ $app['name'] }}</h2>
                            <p class="pa-desc">{{ $app['desc'] }}</p>

                            <div class="pa-footer">
                                <dl class="pa-info">
                                    <dt>Pengguna</dt>
                                    <dd>{{ $app['users'] }}</dd>
                                </dl>

                                @if ($app['url'])
                                    <a href="{{ $app['url'] }}" target="_blank" rel="noopener noreferrer" class="pa-link">
                                        Buka aplikasi <i class="bi bi-arrow-up-right"></i>
                                    </a>
                                @else
                                    <span class="pa-link is-disabled">Tautan belum tersedia</span>
                                @endif
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>

            <p class="pa-note">
                <i class="bi bi-info-circle"></i>
                Kendala akses aplikasi dapat disampaikan melalui halaman
                <a href="{{ url('/kontak') }}">Kontak</a>.
            </p>

        </div>
    </section>
@endsection
