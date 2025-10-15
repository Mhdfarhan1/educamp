<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran Lomba Berhasil</title>
    <style>
        /* Gaya dasar untuk konsistensi */
        body {
            margin: 0;
            padding: 0;
            background-color: #f4f7fc;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        /* Wrapper utama */
        .email-container {
            max-width: 600px;
            margin: 40px auto;
            background-color: #ffffff;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 10px 25px rgba(0, 48, 142, 0.08);
            border: 1px solid #e2e8f0;
        }

        /* Header dengan gradien */
        .header {
            background: linear-gradient(90deg, #3b82f6 0%, #1d4ed8 100%);
            padding: 40px 30px;
            text-align: center;
        }

        .header h1 {
            margin: 0;
            color: #ffffff;
            font-size: 28px;
            font-weight: 700;
        }

        .header p {
            margin: 8px 0 0;
            color: #dbeafe;
            font-size: 16px;
        }
        
        /* Konten utama */
        .content {
            padding: 30px;
            color: #334155;
            line-height: 1.7;
        }

        .content p {
            font-size: 16px;
        }
        
        /* Tabel detail pendaftaran */
        .details-table {
            width: 100%;
            margin: 25px 0;
            border-collapse: collapse;
        }

        .details-table td {
            padding: 14px;
            font-size: 15px;
            border-bottom: 1px solid #e2e8f0;
        }

        .details-table tr:last-child td {
            border-bottom: none;
        }

        .details-table .label {
            font-weight: 600;
            color: #475569;
            width: 40%;
        }

        .details-table .value {
            color: #1e293b;
        }

        /* Status box */
        .status-box {
            background-color: #f0fdf4;
            border: 1px solid #bbf7d0;
            border-left: 5px solid #22c55e;
            padding: 16px;
            margin: 25px 0;
            border-radius: 8px;
            text-align: center;
        }
        .status-box p {
            margin: 0;
            color: #15803d;
            font-weight: 600;
            font-size: 16px;
        }
        
        /* Tombol Call to Action (CTA) */
        .cta-button {
            display: inline-block;
            background-color: #2563eb;
            color: #ffffff;
            padding: 14px 28px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            font-size: 16px;
            margin-top: 10px;
        }

        /* Footer */
        .footer {
            text-align: center;
            padding: 30px;
            background-color: #f8fafc;
            border-top: 1px solid #e2e8f0;
        }

        .footer p {
            margin: 0;
            color: #64748b;
            font-size: 14px;
        }

        .footer .brand {
            font-weight: 700;
            color: #1d4ed8;
        }
    </style>
</head>

<body>
    <div class="email-container">
        <div class="header">
            <h1>🎉 Pendaftaran Berhasil!</h1>
            <p>Konfirmasi pendaftaran lomba Anda di EduChamp.</p>
        </div>

        <div class="content">
            <p>Hai <strong>{{ $pendaftaran->user->nama }}</strong>,</p>
            <p>Terima kasih telah mendaftar! Kami sangat senang Anda bergabung. Berikut adalah detail pendaftaran Anda:</p>
            
            <table class="details-table">
                <tr>
                    <td class="label">Nama Lomba</td>
                    <td class="value">{{ $pendaftaran->lomba->nama_lomba }}</td>
                </tr>
                <tr>
                    <td class="label">Asal Sekolah</td>
                    <td class="value">{{ $pendaftaran->asal_sekolah }}</td>
                </tr>
                <tr>
                    <td class="label">Kategori Peserta</td>
                    <td class="value">{{ ucfirst($pendaftaran->kategori_peserta) }}</td>
                </tr>
                @if($pendaftaran->kategori_peserta == 'tim')
                <tr>
                    <td class="label">Nama Tim</td>
                    <td class="value">{{ $pendaftaran->nama_tim }}</td>
                </tr>
                @endif
                <tr>
                    <td class="label">Status</td>
                    <td class="value" style="font-weight: 600; color: #1e40af;">{{ ucfirst($pendaftaran->status) }}</td>
                </tr>
            </table>

            @if($pendaftaran->bukti_pendaftaran)
            <div class="status-box">
                <p>✅ Bukti pendaftaran Anda telah kami terima dan sedang diverifikasi.</p>
            </div>
            @endif

            <p>Silakan periksa kembali detail di atas. Jika ada pertanyaan, jangan ragu untuk menghubungi kami.</p>

            
            <p style="margin-top: 30px;">Semoga sukses dalam kompetisi! 🎯</p>
        </div>
        
        <div class="footer">
            <p>Salam hangat,<br><strong class="brand">Tim EduChamp</strong></p>
            <p style="font-size: 12px; margin-top: 10px; color: #94a3b8;">
                Anda menerima email ini karena telah mendaftar di platform kami.
            </p>
        </div>
    </div>
</body>

</html>