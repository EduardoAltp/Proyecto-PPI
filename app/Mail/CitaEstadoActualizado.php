<?php

namespace App\Mail;

use App\Models\Cita;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class CitaEstadoActualizado extends Mailable
{
    public function __construct(public Cita $cita) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Tu cita '.$this->cita->folio.' ahora está: '.$this->cita->estatus
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'emails.cita-estado',
            with: ['cita' => $this->cita],
        );
    }
}
