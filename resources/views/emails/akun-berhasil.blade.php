<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Akun Berhasil Dibuat - EduChamp</title>
    <style>
        /* Reset sederhana */
        body, p, h1, h2, h3, a, ul, li {
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        body {
            background-color: #f3f4f6;
            color: #1f2937;
            line-height: 1.6;
            padding: 20px;
        }
        .container {
            max-width: 600px;
            margin: 30px auto;
            background: #ffffff;
            border-radius: 16px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        .header {
            background: linear-gradient(90deg, #3b82f6, #8b5cf6);
            padding: 30px;
            text-align: center;
            color: white;
        }
        .header h1 {
            font-size: 24px;
        }
        .content {
            padding: 30px;
            text-align: center; /* Semua teks jadi rata tengah */
        }
        .content h2 {
            font-size: 20px;
            margin-bottom: 15px;
        }
        .content p {
            margin-bottom: 15px;
        }
        .content ul {
            list-style: none;
            padding: 0;
            margin-bottom: 15px;
        }
        .content li {
            margin-bottom: 5px;
        }
        .btn {
            display: inline-block;
            background: linear-gradient(90deg, #3b82f6, #8b5cf6);
            color: white !important;
            text-decoration: none;
            padding: 12px 25px;
            border-radius: 8px;
            font-weight: bold;
            transition: transform 0.2s;
        }
        .btn:hover {
            transform: scale(1.05);
        }
        .footer {
            text-align: center;
            font-size: 14px;
            color: #6b7280;
            padding: 20px;
        }
        @media screen and (max-width: 640px) {
            .container {
                margin: 15px;
            }
            .content, .header {
                padding: 20px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Akun EduChamp Berhasil Dibuat!</h1>
        </div>
        <div class="content">
            <h2>Halo {{ $user->nama }},</h2>
            <p>Selamat! Akun EduChamp Anda telah berhasil dibuat dengan email berikut:</p>
            <ul>
                <li><strong>Email:</strong> {{ $user->email }}</li>
            </ul>
            <p>Silakan klik tombol di bawah untuk login dan mulai mendaftar lomba:</p>
            <p>
                <a href="{{ route('login') }}" class="btn">Masuk ke Akun</a>
            </p>
            <p>Terima kasih,<br>Tim EduChamp</p>
        </div>
        <div class="footer">
            &copy; {{ date('Y') }} EduChamp. Semua hak dilindungi.
        </div>
    </div>
</body>
</html>
