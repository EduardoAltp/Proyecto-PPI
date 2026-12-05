<?php

namespace App\Mail;

use App\Models\Cita;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class CitaAgendada extends Mailable
{
    public function __construct(public Cita $cita) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Cita agendada: '.$this->cita->folio);
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'emails.cita-agendada',
            with: ['cita' => $this->cita],
        );
    }
}
