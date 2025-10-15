<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use App\Models\PesertaLomba;

class VerifikasiPesertaMail extends Mailable
{
    use Queueable, SerializesModels;

    public $pendaftaran;
    public $status;

    public function __construct(PesertaLomba $pendaftaran)
    {
        $this->pendaftaran = $pendaftaran;
        $this->status = $pendaftaran->status;
    }

    public function build()
    {
        $subject = $this->status === 'disetujui'
            ? 'Pendaftaran Lomba Disetujui 🎉'
            : 'Pendaftaran Lomba Ditolak ❌';

        return $this->subject($subject)
                    ->markdown('emails.verifikasi-peserta');
    }
}
