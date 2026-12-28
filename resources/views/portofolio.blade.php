<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portofolio — {{ $profile['nama'] }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg: #0f172a;
            --surface: #1e293b;
            --border: #334155;
            --text: #f8fafc;
            --muted: #94a3b8;
            --accent: #38bdf8;
        }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        html { scroll-behavior: smooth; }
        body {
            font-family: 'Inter', system-ui, sans-serif;
            background: var(--bg);
            color: var(--text);
            line-height: 1.6;
        }
        a { color: inherit; text-decoration: none; }
        header {
            position: sticky; top: 0; z-index: 10;
            background: rgba(15, 23, 42, 0.9);
            backdrop-filter: blur(8px);
            border-bottom: 1px solid var(--border);
        }
        .nav {
            max-width: 1000px; margin: 0 auto; padding: 1rem 1.5rem;
            display: flex; justify-content: space-between; align-items: center;
        }
        .logo { font-weight: 700; color: var(--accent); }
        .nav-links { display: flex; gap: 1.5rem; font-size: 0.95rem; color: var(--muted); }
        .nav-links a:hover { color: var(--text); }
        main { max-width: 1000px; margin: 0 auto; padding: 0 1.5rem; }
        section { padding: 4.5rem 0; border-bottom: 1px solid var(--border); }
        section:last-of-type { border-bottom: none; }
        h2 { font-size: 1.75rem; margin-bottom: 1.25rem; }
        .hero { padding: 5.5rem 0 4.5rem; }
        .badge {
            display: inline-block; padding: 0.35rem 0.85rem; border-radius: 999px;
            background: rgba(56, 189, 248, 0.12); color: var(--accent);
            font-size: 0.85rem; font-weight: 500; margin-bottom: 1rem;
        }
        .hero h1 { font-size: clamp(2rem, 5vw, 3rem); line-height: 1.2; margin-bottom: 1rem; }
        .hero h1 span { color: var(--accent); }
        .hero p { max-width: 600px; color: var(--muted); margin-bottom: 2rem; }
        .btn {
            display: inline-block; padding: 0.75rem 1.5rem; border-radius: 8px;
            font-weight: 600; font-size: 0.95rem; cursor: pointer; border: none;
        }
        .btn-primary { background: var(--accent); color: #0f172a; }
        .btn-outline { border: 1px solid var(--border); color: var(--text); margin-left: 0.75rem; }
        .skills { display: flex; flex-wrap: wrap; gap: 0.75rem; }
        .skill-tag {
            background: var(--surface); border: 1px solid var(--border);
            padding: 0.5rem 1rem; border-radius: 8px; font-size: 0.9rem;
        }
        .grid {
            display: grid; grid-template-columns: repeat(auto-fit, minmax(270px, 1fr)); gap: 1.25rem;
        }
        .card {
            background: var(--surface); border: 1px solid var(--border);
            border-radius: 12px; padding: 1.5rem; display: flex;
            flex-direction: column; justify-content: space-between;
        }
        .card h3 { font-size: 1.15rem; margin-bottom: 0.5rem; }
        .card p { color: var(--muted); font-size: 0.92rem; margin-bottom: 1rem; }
        .card-footer { display: flex; justify-content: space-between; font-size: 0.85rem; }
        .tech { color: var(--accent); font-weight: 500; }
        form { max-width: 520px; display: flex; flex-direction: column; gap: 1rem; }
        input, textarea {
            width: 100%; padding: 0.8rem 1rem; border-radius: 8px;
            border: 1px solid var(--border); background: var(--surface);
            color: var(--text); font-family: inherit;
        }
        .alert-success {
            background: rgba(34, 197, 94, 0.15); border: 1px solid #22c55e;
            color: #86efac; padding: 0.85rem 1rem; border-radius: 8px;
            margin-bottom: 1rem; max-width: 520px; font-size: 0.92rem;
        }
        footer {
            text-align: center; padding: 2rem; color: var(--muted);
            font-size: 0.85rem; border-top: 1px solid var(--border);
        }
    </style>
</head>
<body>
    <header>
        <nav class="nav">
            <a href="#" class="logo">{{ $profile['nama'] }}</a>
            <div class="nav-links">
                <a href="#keahlian">Keahlian</a>
                <a href="#proyek">Proyek</a>
                <a href="#kontak">Kontak</a>
            </div>
        </nav>
    </header>

    <main>
        <section class="hero">
            <span class="badge">Dibangun dengan Laravel</span>
            <h1>Halo, saya <span>{{ $profile['nama'] }}</span>.<br>{{ $profile['peran'] }}.</h1>
            <p>{{ $profile['bio'] }}</p>
            <a href="#proyek" class="btn btn-primary">Lihat Proyek</a>
            <a href="{{ $profile['github'] }}" target="_blank" class="btn btn-outline">GitHub</a>
        </section>

        <section id="keahlian">
            <h2>Keahlian</h2>
            <div class="skills">
                @foreach($profile['keahlian'] as $skill)
                    <span class="skill-tag">{{ $skill }}</span>
                @endforeach
            </div>
        </section>

        <section id="proyek">
            <h2>Proyek Pilihan</h2>
            <div class="grid">
                @foreach($profile['proyek'] as $item)
                    <article class="card">
                        <div>
                            <h3>{{ $item['judul'] }}</h3>
                            <p>{{ $item['deskripsi'] }}</p>
                        </div>
                        <div class="card-footer">
                            <span class="tech">{{ $item['teknologi'] }}</span>
                            <a href="{{ $item['link'] }}">Detail →</a>
                        </div>
                    </article>
                @endforeach
            </div>
        </section>

        <section id="kontak">
            <h2>Kontak</h2>
            @if(session('success'))
                <div class="alert-success">{{ session('success') }}</div>
            @endif
            <form action="{{ route('portfolio.contact') }}" method="POST">
                @csrf
                <input type="text" name="nama" placeholder="Nama lengkap" required>
                <input type="email" name="email" placeholder="Alamat email" required>
                <textarea name="pesan" rows="4" placeholder="Tulis pesan kamu..." required></textarea>
                <button type="submit" class="btn btn-primary" style="align-self: flex-start;">Kirim Pesan</button>
            </form>
        </section>
    </main>

    <footer>
        &copy; {{ date('Y') }} {{ $profile['nama'] }}. Dibuat dengan Laravel & Composer.
    </footer>
</body>
</html>
