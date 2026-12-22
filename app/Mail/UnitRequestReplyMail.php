<?php

namespace App\Mail;

use App\Models\UnitRequestReply;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Support\Facades\Storage;

class UnitRequestReplyMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public UnitRequestReply $reply)
    {
        // تحميل العلاقات عشان تكون جاهزة في ملف الـ Blade بدون استعلامات إضافية
        $this->reply->loadMissing([
            'unitRequest.category',
            'unitRequest.requestType',
            'fromDepartment',
            'nextDepartment',
            'user',
        ]);
    }

   public function envelope(): Envelope
    {
        $request = $this->reply->unitRequest;
        // جلب الموظف صاحب الرد أو المستخدم المسجل حالياً
        $sender = $this->reply->user ?? auth()->user();
        
        $units = is_array($request->item_ids) 
            ? implode(', ', $request->item_ids) 
            : ($request->item_id ?? 'N/A');
            
        $client = $request->client_name ?: $request->order_account;
        $fromDept = $this->reply->fromDepartment?->name ?? 'Department';

        return new Envelope(
            from: new Address(
                config('mail.from.address'),
                $sender ? "{$sender->name} (Living ERP)" : config('mail.from.name')
            ),
            replyTo: $sender && $sender->email
                ? [new Address($sender->email, $sender->name)]
                : [],
            subject: "[{$request->request_number}] Request Update / Forwarded from {$fromDept} - Units: {$units} ({$client})",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.unit-request-reply',
        );
    }


    /**
     * إرفاق كل ملفات الرد تلقائياً في الإيميل
     */
    public function attachments(): array
    {
        $attachments = [];

        if (!is_array($this->reply->attachments)) {
            return $attachments;
        }

        // تحديد القرص الافتراضي اللي Filament حفظ عليه الملفات (local أو public)
        $disk = config('filament.default_filesystem_disk', config('filesystems.default', 'local'));

        foreach ($this->reply->attachments as $filePath) {
            if (is_string($filePath) && Storage::disk($disk)->exists($filePath)) {
                $attachments[] = Attachment::fromPath(Storage::disk($disk)->path($filePath))
                    ->as(basename($filePath));
            }
        }

        return $attachments;
    }
}