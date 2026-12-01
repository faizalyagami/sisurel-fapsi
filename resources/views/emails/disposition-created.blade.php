<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Disposisi Surat Baru</title>
</head>

<body style="font-family: Arial, sans-serif; background-color: #f4f4f4; padding: 20px; color: #333;">

    <div
        style="max-width: 600px; margin: 0 auto; background-color: #ffffff; padding: 30px; border-radius: 8px; border: 1px solid #e0e0e0;">

        <h2 style="color: #696cff; border-bottom: 2px solid #696cff; padding-bottom: 10px;">Pemberitahuan Disposisi Surat
        </h2>

        <p>Assalamu'alaikum Warahmatullahi Wabarakatuh,</p>
        <p>Dengan hormat, bersama ini kami sampaikan bahwa terdapat disposisi surat baru yang ditujukan kepada Anda.
            Berikut adalah rincian surat tersebut:</p>

        <table width="100%" cellpadding="10" cellspacing="0"
            style="background-color: #f8f9fa; border-radius: 4px; margin-bottom: 20px;">
            <tr>
                <td><strong>Nomor Surat:</strong> {{ $letter->reference_number }}</td>
            </tr>
            <tr>
                <td><strong>Perihal:</strong> {{ $letter->description }}</td>
            </tr>
            <tr>
                <td><strong>Pengirim:</strong> {{ $letter->from }}</td>
            </tr>
        </table>

        <p><strong>Isi Disposisi:</strong></p>
        <div
            style="background-color: #f8f9fa; border-left: 4px solid #696cff; padding: 15px; margin-bottom: 20px; font-style: italic;">
            "{{ $disposition->content }}"
        </div>

        <p><strong>Tenggat Waktu:</strong> <span
                style="color: #dc3545; font-weight: bold;">{{ $disposition->formatted_due_date }}</span></p>
        <p><strong>Catatan:</strong> {{ $disposition->note ?? '-' }}</p>

        <div style="text-align: center; margin-top: 30px;">
            {{-- <a href="{{ route('transaction.incoming.show', $letter) }}"
                style="background-color: #696cff; color: white; padding: 12px 24px; text-decoration: none; border-radius: 5px; font-weight: bold; display: inline-block;">
                Lihat Detail Surat
            </a> --}}
            <a href="{{ $data->gdrive_link }}" target="_blank"
                style="background-color: #696cff; color: white; padding: 12px 24px; text-decoration: none; border-radius: 5px; font-weight: bold; display: inline-block;">
                Lihat Detail Surat
            </a>
        </div>

        <p style="margin-top: 30px; font-size: 12px; color: #888; text-align: center;">
            Email ini dikirim otomatis oleh Sistem Informasi Surat (SISUREL) {{ config('app.name') }}.
        </p>
    </div>

</body>

</html>
