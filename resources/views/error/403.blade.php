<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @include('partials.tema-awal')
    <title>Admin-only page | {{ config('app.name') }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root { --bg: #f2fbf9; --kartu: #fff; --teks: #134e4a; --redup: #4b6f6a; --garis: #d3e6e2; }
        html[data-theme="dark"] { --bg: #131822; --kartu: #1c2331; --teks: #e7eaf1; --redup: #9aa3b5; --garis: #36405a; }

        * { box-sizing: border-box; margin: 0; }
        body {
            display: grid;
            place-items: center;
            min-height: 100vh;
            padding: 24px;
            background: var(--bg);
            color: var(--teks);
            font-family: 'Poppins', system-ui, sans-serif;
        }
        .kartu { width: min(440px, 100%); padding: 40px 32px; text-align: center; border: 1px solid var(--garis); border-radius: 24px; background: var(--kartu); box-shadow: 0 20px 50px rgba(0, 0, 0, .1); }
        .kode { font-size: 4rem; font-weight: 700; line-height: 1; color: #14b8a6; }
        h1 { margin: 12px 0 8px; font-size: 1.2rem; }
        p { font-size: .9rem; line-height: 1.6; color: var(--redup); }
        a { display: inline-block; margin-top: 24px; padding: 11px 26px; border-radius: 999px; background: #c2410c; color: #fff; font-size: .9rem; font-weight: 600; text-decoration: none; }
        a:hover { background: #9a3412; }
    </style>
</head>
<body>
    <main class="kartu">
        <div class="kode">403</div>
        <h1>Admin-only pages</h1>
        <p>Your account has the 'Staff' role, so you do not have permission to access this page. If you believe you need access, please contact the administrator.</p>
        <a href="{{ route('dashboard') }}">Back to Dashboard</a>
    </main>
</body>
</html>