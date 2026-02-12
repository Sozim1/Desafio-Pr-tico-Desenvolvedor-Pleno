<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Queue\SerializesModels;

class RelatorioVendasPronto extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public string $path
    ) {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Relatorio de vendas pronto'
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.relatorio-vendas'
        );
    }

    public function attachments(): array
    {
        return [
            Attachment::fromPath($this->path)
                ->as(basename($this->path))
                ->withMime('application/pdf'),
        ];
    }
}