<!DOCTYPE html>
<html lang="id" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Mail Management - PT Median Talenta Raya</title>

    {{-- CSS dari CDN --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@picocss/pico@2/css/pico.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.0/css/all.min.css" />
    <link href="https://fonts.googleapis.com/css2?family=Mulish:wght@400;500;600;700&display=swap" rel="stylesheet" />

    <style>
        * {
            font-size: medium;
            font-family: 'Mulish', sans-serif;
        }
        #home {
            background: url("{{ asset('images/bg.svg') }}") no-repeat center center/cover;
        }
        article h3 {
            font-size: 1.25rem;
            margin-bottom: 1rem;
        }
        article {
            border-radius:12px;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        article:hover {
            transform: translateY(-5px) scale(1.02);
            box-shadow: 0 8px 20px #2563eb(0, 0, 0, 0.15);
        }
        html {
            scroll-behavior: smooth;
        }
        .outline, .contrast {
            border-radius: 30px; 
            font-weight: 600;
            display: flex;
            justify-content: center;
            align-items: center;
            max-height: 40px;
        }
        a {
            text-decoration: none;
            color: inherit;
        }
        aside a:hover {
            text-decoration: none;
            color: white;
        }
        
    </style>
</head>
<body>
    {{-- Header --}}
    <header class="container-fluid" style="z-index:100; position:sticky; top:0; background-color:#ffffff; box-shadow:0 2px 4px #0000001a;">
        <nav style="max-height: 45px;">
            <ul>
                <li><img src="{{ asset('logo_mtr.png') }}" alt="Logo" style="height:50px;"></li>
            </ul>
            <ul>
                <li><a href="{{ route('login') }}"><strong>Sign In</strong></a></li>
            </ul>
        </nav>
    </header>

    {{-- Hero Section --}}
    <main id="home">
        <section style="display:flex; flex-direction:column; align-items:center; text-align:center; padding:5rem 1rem;">
            <h1>Kelola Karyawan Lebih Mudah & Aman</h1>
            <p>
                Dengan Aplikasi Mail Management PT Median Talenta Raya, <br>
                semua akun email karyawan bisa dibuat, diatur, dan dinonaktifkan secara otomatis <br>
                dalam satu sistem yang efisien.
            </p>
            <div class="grid" style="width:20%;">
                <a href="#fitur" type="button" class="outline contrast">Fitur</a>
                <a href="#tentang" type="button" class="outline contrast">Tentang</a>
            </div>
        </section>
    </main>

    {{-- Fitur --}}
    <section id="fitur" class="container" style="padding:2rem; margin-bottom:3rem;">
        <h2>Fitur Utama</h2>
        <div class="grid">
            <article>
                <img src="{{ asset('collab.png') }}" alt="collab" style="max-width:100%; height:auto; margin-bottom:1rem; border-radius:12px;">
                <h3><i class="fa-solid fa-envelope"></i> Manajemen Email Otomatis</h3>
                <p>Pembuatan dan penonaktifan akun email dilakukan secara otomatis sesuai status karyawan.</p>
            </article>
            <article>
                <img src="{{ asset('server.png') }}" alt="server" style="max-width:100%; height:auto; margin-bottom:1rem; border-radius:12px;">
                <h3><i class="fa-solid fa-shield-halved"></i> Keamanan Terjamin</h3>
                <p>Admin memiliki kontrol penuh atas akses email, menjaga keamanan data perusahaan.</p>
            </article>
            <article>
                <img src="{{ asset('dev.png') }}" alt="dev" style="max-width:100%; height:auto; margin-bottom:1rem; border-radius:12px;">
                <h3><i class="fa-solid fa-bolt-lightning"></i> Efisiensi</h3>
                <p>Quota management, distribusi email grup per departemen.</p>
            </article>
        </div>
    </section>

     {{-- Tentang --}}
    <section id="tentang" class="container" style="background-color:#2563eb; padding:2rem; border-radius:8px; margin-bottom:3rem;">
        <div class="grid">
            <div style="display:flex; flex-direction:column; justify-content:center;">
                <h2 style="color:#ffffff;">Tentang Aplikasi Mail Management</h2>
                <p style="color:#ffffff;">
                    <strong>Aplikasi Mail Management</strong> adalah sistem internal perusahaan untuk mengelola akun email karyawan secara terpusat. Dengan adanya sistem ini, setiap akun email dibuat, diatur, dan dinonaktifkan secara otomatis mengikuti status karyawan di perusahaan.
                </p>
            </div>
            <img src="{{ asset('mail.jpg') }}" alt="mail" style="max-width:100%; height:auto; margin-top:1rem; border-radius:12px;">
        </div>
    </section>

    {{-- Footer --}}
    <footer data-theme="dark" style="background-color:#2563eb; color:#ffffff;">
    <div class="container" style="color:#ffffff;">
        <div class="grid" style="display: flex; justify-content: space-around; flex-wrap:wrap; margin-top:2rem; color:#ffffff;">
           <aside style="flex:1; text-align:left;">
    <nav>
        <h3 style="color:#ffffff;">Get In Touch</h3>
        <ul style="list-style:none; padding:0; color:#ffffff; text-align:left;">
            <li>
                Representative Office: <br>
                Jl. Muara No.111 Lt.3 <br>
                Tanjung Barat, Jagakartsa, <br>
                Jakarta Selatan 12530 <br>
                Indonesia
            </li>
            <br>
            <li>
                Open: Monday to Friday <br>
                From 9 AM to 6 PM
            </li>
        </ul>
    </nav>
</aside>
        </div>
    </div>
    <div class="container" style="margin-top:3rem; text-align:center; color:#ffffff;">
        <hr style="border-color:#ffffff;">
        <p style="color:#ffffff;">&copy; 2025 PT Median Talenta Raya. All rights reserved.</p>
    </div>
</footer>
</body>
</html>
