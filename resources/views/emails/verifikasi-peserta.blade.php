<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Pendaftaran Lomba</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f7fc;
            text-align: center;
        }

        .email-container {
            max-width: 600px;
            margin: 40px auto;
            background-color: #fff;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 10px 25px rgba(0, 48, 142, 0.08);
            border: 1px solid #e2e8f0;
            text-align: center;
        }

        .header {
            background: linear-gradient(90deg, #3b82f6 0%, #1d4ed8 100%);
            padding: 40px 30px;
            color: #fff;
            text-align: center;
            text-align: center;
            border-bottom: 1px solid #e2e8f0;
        }

        .header h1 {
            margin: 0;
            font-size: 28px;
            font-weight: 700;
        }

        .header p {
            margin: 8px 0 0;
            font-size: 16px;
            color: #dbeafe;
        }

        .content {
            padding: 30px;
            color: #334155;
            line-height: 1.7;
        }

        .details-table {
            width: 100%;
            margin: 20px auto;
            border-collapse: collapse;
        }

        .details-table td {
            padding: 12px;
            border-bottom: 1px solid #e2e8f0;
            font-size: 15px;
            text-align: center;
        }

        .details-table .label {
            font-weight: 600;
            color: #475569;
        }

        .details-table .value {
            color: #1e293b;
        }

        .status-badge {
            display: inline-block;
            padding: 6px 16px;
            border-radius: 999px;
            font-weight: 600;
            font-size: 14px;
            color: #fff;
        }

        .status-approved {
            background-color: #16a34a;
        }

        .status-rejected {
            background-color: #dc2626;
        }

        .status-box {
            padding: 18px;
            border-radius: 12px;
            margin: 20px auto;
            font-weight: 600;
            font-size: 16px;
            max-width: 90%;
        }

        .status-box-approved {
            background-color: #d1fae5;
            color: #065f46;
        }

        .status-box-rejected {
            background-color: #fee2e2;
            color: #b91c1c;
        }

        .cta-button {
            display: inline-block;
            background-color: #2563eb;
            color: #fff;
            padding: 14px 28px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            font-size: 16px;
            margin-top: 15px;
        }

        .footer {
            text-align: center;
            padding: 30px;
            background-color: #f8fafc;
            border-top: 1px solid #e2e8f0;
            font-size: 14px;
            color: #64748b;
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
            <p>Halo <strong>{{ $pendaftaran->user->nama }}</strong>,</p>
            <p>Ini update terbaru pendaftaran Anda.</p>

        </div>

        <div class="content">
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
                    <td>
                        <span
                            class="status-badge {{ $status === 'disetujui' ? 'status-approved' : 'status-rejected' }}">
                            {{ ucfirst($status) }}
                        </span>
                    </td>
                </tr>
            </table>

            <div class="status-box {{ $status === 'disetujui' ? 'status-box-approved' : 'status-box-rejected' }}">
                @if($status === 'disetujui')
                    🎉 Selamat! Pendaftaran Anda telah disetujui. Persiapkan diri Anda untuk lomba!
                @else
                    ❌ Mohon maaf, pendaftaran Anda tidak disetujui. Silakan hubungi panitia untuk informasi lebih lanjut.
                @endif
            </div>
        </div>

        <div class="footer">
            Salam hangat,<br>
            <strong class="brand">Tim EduChamp</strong>
        </div>
    </div>
</body>

</html>