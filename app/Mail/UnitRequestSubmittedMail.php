<?php

namespace App\Mail;

use App\Models\UnitRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;
use Illuminate\Mail\Mailables\Address;

class UnitRequestSubmittedMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public UnitRequest $unitRequest)
    {
        $this->unitRequest->loadMissing([
            'user',
            'category',
            'requestType',
            'source',
            'department',
            'assignee',
        ]);
    }

    public function envelope(): Envelope
    {
        
        $sender = auth()->user() ?? $this->unitRequest->user;
        
        $units = is_array($this->unitRequest->item_ids) 
            ? implode(', ', $this->unitRequest->item_ids) 
            : ($this->unitRequest->item_id ?? 'N/A');
            
        $client = $this->unitRequest->client_name ?: $this->unitRequest->order_account;

        return new Envelope(
            from: new Address(
                config('mail.from.address'),
                $sender ? "{$sender->name} (Living ERP)" : config('mail.from.name')
            ),
            replyTo: $sender && $sender->email
                ? [new Address($sender->email, $sender->name)]
                : [],
            subject: "[{$this->unitRequest->request_number}] New Unit Request - Units: {$units} ({$client})",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.unit-request-submitted',
        );
    }

    public function attachments(): array
    {
        $attachments = [];  

        if (! is_array($this->unitRequest->attachments)) {
            return $attachments;
        }

        $disk = config('filament.default_filesystem_disk', config('filesystems.default', 'local'));

        foreach ($this->unitRequest->attachments as $filePath) {
            if (is_string($filePath) && Storage::disk($disk)->exists($filePath)) {
                $attachments[] = Attachment::fromPath(Storage::disk($disk)->path($filePath))
                    ->as(basename($filePath));
            }
        }

        return $attachments;
    }
}