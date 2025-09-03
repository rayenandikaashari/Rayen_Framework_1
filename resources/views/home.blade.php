<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Home</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <header>
        <h1 id="judul">Rayen Andika Ashari</h1>
        <nav>
            <a href="{{ url('/home') }}">Home</a>
            <a href="{{ url('/laravel') }}">Laravel</a>
        </nav>
    </header>

    <div class="container">
        <h1>Framework Web</h1>
        <p>
            Framework web adalah <b>kerangka kerja</b> yang membantu developer membangun website 
            atau aplikasi web dengan lebih cepat, terstruktur, dan mudah dipelihara. 
            Ibaratnya seperti pondasi dan peralatan siap pakai, sehingga tidak perlu membuat semuanya dari nol.
        </p>
        <h2>Manfaat Framework Web</h2>
        <ul>
            <li><b>Mempercepat pengembangan</b> – sudah ada fitur dasar seperti routing, autentikasi, dan koneksi database.</li>
            <li><b>Kode lebih terstruktur</b> – mudah dibaca, dipahami, dan dipelihara.</li>
            <li><b>Keamanan lebih baik</b> – banyak framework melindungi dari SQL Injection, XSS, CSRF, dll.</li>
            <li><b>Mendukung kerja tim</b> – standar penulisan kode jelas sehingga memudahkan kolaborasi.</li>
        </ul>
        <h2>Contoh Framework Web Populer</h2>
        <ul>
            <li>Laravel (PHP)</li>
            <li>Django (Python)</li>
            <li>Express.js (Node.js)</li>
            <li>Spring Boot (Java)</li>
            <li>React.js (JavaScript - Frontend)</li>
        </ul>
        <img src="https://upload.wikimedia.org/wikipedia/commons/9/9a/Laravel.svg" 
             alt="Logo Laravel" width="120">
    </div>

    <footer>
        &copy; 2025 Framework Web Project
    </footer>

    <script src="{{ asset('js/app.js') }}"></script>
</body>
</html>
