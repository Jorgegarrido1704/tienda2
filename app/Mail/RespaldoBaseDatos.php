<?php

// app/Mail/RespaldoBaseDatos.php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class RespaldoBaseDatos extends Mailable
{
    use Queueable;

    public function __construct(
        public string $zipPath,
        public string $motivo,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Respaldo de BD ('.$this->motivo.') - '.now()->format('d/m/Y H:i'),
        );
    }

    public function content(): Content
    {
        return new Content(
            htmlString: '<p>Se adjunta el respaldo de la base de datos: <b>'
                .e(basename($this->zipPath)).'</b></p>',
        );
    }

    public function attachments(): array
    {
        return [
            Attachment::fromPath($this->zipPath)->withMime('application/zip'),
        ];
    }
}
