<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

In addition, [Laracasts](https://laracasts.com) contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

You can also watch bite-sized lessons with real-world projects on [Laravel Learn](https://laravel.com/learn), where you will be guided through building a Laravel application from scratch while learning PHP fundamentals.

## Agentic Development

Laravel's predictable structure and conventions make it ideal for AI coding agents like Claude Code, Cursor, and GitHub Copilot. Install [Laravel Boost](https://laravel.com/docs/ai) to supercharge your AI workflow:

```bash
composer require laravel/boost --dev

php artisan boost:install
```

Boost provides your agent 15+ tools and skills that help agents build Laravel applications while following best practices.

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).


graph TD
    %% Warna dan Tema Bawaan
    classDef superAdmin fill:#f9e79f,stroke:#f39c12,stroke-width:2px;
    classDef adminUnit fill:#aed6f1,stroke:#2980b9,stroke-width:2px;
    classDef guru fill:#abebc6,stroke:#27ae60,stroke-width:2px;
    classDef aksi fill:#ffffff,stroke:#333,stroke-width:1px;

    subgraph Super_Admin [1. Wilayah Super Admin]
        SA1([Login Super Admin]):::superAdmin --> SA2[Buat Data Yayasan]:::aksi
        SA2 --> SA3[Buat Unit Pendidikan<br>SD, SMP, SMK, Univ]:::aksi
        SA3 --> SA4[Generate Akun Admin Unit]:::aksi
    end

    subgraph Admin_Unit [2. Wilayah Admin Unit]
        AU1([Login Admin Unit]):::adminUnit --> AU2[Input Data Master:<br>Kelas, Mapel, Siswa, Guru]:::aksi
        AU2 --> AU3[Generate Akun Guru<br>& Password Sementara]:::aksi
        AU3 --> AU4[Susun Jadwal Mengajar<br>Guru X di Kelas Y]:::aksi
        AU6[Cetak Rekap Laporan<br>Absensi & Jurnal PDF]:::aksi
    end

    subgraph Guru [3. Wilayah Guru / Dosen]
        G1([Login Guru]):::guru --> G2{Pertama Kali<br>Login?}:::aksi
        G2 -- Ya --> G3[Paksa Ganti Password]:::aksi --> G4
        G2 -- Tidak --> G4[Dasbor: Lihat Jadwal<br>Mengajar Hari Ini]:::aksi
        G4 --> G5[Pilih Kelas / Jadwal]:::aksi
        G5 --> G6[Input Absensi Siswa<br>Hadir/Izin/Alpa]:::aksi
        G6 --> G7[Ketik Jurnal Materi Harian]:::aksi
        G7 --> G8([Simpan & Selesai]):::guru
    end

    %% Garis Penghubung Antar Role (Relasi)
    SA4 -. "Memberikan Akses ke Unit" .-> AU1
    AU3 -. "Memberikan Kredensial" .-> G1
    AU4 -. "Menampilkan Jadwal" .-> G4
    G8 -. "Data Terkumpul" .-> AU6