<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use App\Models\PesertaLomba;

class PendaftaranLombaBerhasil extends Mailable
{
    use Queueable, SerializesModels;

    public $pendaftaran;

    /**
     * Create a new message instance.
     */
    public function __construct(PesertaLomba $pendaftaran)
    {
        $this->pendaftaran = $pendaftaran;
    }

    /**
     * Build the message.
     */
    public function build()
    {
        return $this->subject('Pendaftaran Lomba EduChamp Berhasil')
                    ->view('emails.pendaftaran-lomba-berhasil');
    }
}
