<!DOCTYPE html>
<html>
<head>
    <title>Undangan Bergabung ke Project</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }
        .header {
            background-color: #4a90e2;
            color: white;
            padding: 10px;
            text-align: center;
            border-radius: 5px 5px 0 0;
        }
        .content {
            padding: 20px;
        }
        .button {
            display: inline-block;
            padding: 10px 20px;
            margin: 10px 5px;
            text-decoration: none;
            border-radius: 5px;
        }
        .accept {
            background-color: #28a745;
            color: white;
        }
        .decline {
            background-color: #dc3545;
            color: white;
        }
        .footer {
            margin-top: 20px;
            font-size: 12px;
            color: #777;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>Undangan Bergabung ke Project</h2>
        </div>

        <div class="content">
            <p>Halo,</p>

            <p><strong>{{ $invitation->sender->name }}</strong> telah mengundang Anda untuk bergabung ke project:</p>

            <div style="background-color: #f8f9fa; padding: 15px; border-left: 4px solid #4a90e2; margin: 20px 0;">
                <h3 style="margin: 0;">{{ $invitation->project->nama }}</h3>
                <p style="margin: 10px 0 0;">{{ $invitation->project->deskripsi ?? 'Tidak ada deskripsi' }}</p>
            </div>

            <p><strong>Role:</strong> {{ ucfirst($invitation->role) }}</p>

            @if($invitation->expires_at)
                <p><strong>Berlaku sampai:</strong> {{ $invitation->expires_at->format('d M Y H:i') }}</p>
            @endif

            <div style="text-align: center; margin: 30px 0;">
                <a href="{{ route('invitations.accept', $invitation->token) }}" class="button accept" style="color: white;">Terima Undangan</a>
                <a href="{{ route('invitations.decline', $invitation->token) }}" class="button decline" style="color: white;">Tolak Undangan</a>
            </div>

            <p>Jika Anda belum memiliki akun, silakan <a href="{{ route('register') }}">daftar disini</a> menggunakan email yang sama.</p>
        </div>

        <div class="footer">
            <p>Email ini dikirim secara otomatis, mohon tidak membalas.</p>
        </div>
    </div>
</body>
</html>