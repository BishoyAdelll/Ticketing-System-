<?php

namespace App\Console\Commands;

use App\Mail\UnitRequestReplyMail;
use App\Models\UnitRequest;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class CheckRequestsSlaCommand extends Command
{
    protected $signature = 'requests:check-sla';
    protected $description = 'Send SLA reminder and overdue alerts for open unit requests';

    public function handle(): int
    {
        $openRequests = UnitRequest::with(['department', 'assignee', 'requestType'])
            ->whereNotIn('status', ['Approved', 'Rejected'])
            ->whereNotNull('due_date')
            ->get();

        foreach ($openRequests as $request) {
            $daysLeft = now()->startOfDay()->diffInDays($request->due_date->copy()->startOfDay(), false);

            // نبعت تنبيه فقط لو فاضل يوم واحد (1)، أو النهاردة آخر يوم (0)، أو متأخر (< 0)
            if ($daysLeft > 1) {
                continue;
            }

            $statusText = match (true) {
                $daysLeft === 1 => 'Reminder: 1 Day Remaining until SLA Due Date',
                $daysLeft === 0 => 'Urgent: Request is Due Today',
                default => 'OVERDUE ALERT: Request exceeded SLA by ' . abs($daysLeft) . ' day(s)',
            };

            $recipients = array_filter([
                $request->department?->email,
                $request->assignee?->email,
            ]);

            if (empty($recipients)) {
                continue;
            }

            $units = is_array($request->item_ids) ? implode(', ', $request->item_ids) : $request->item_id;

            Mail::raw(
                "{$statusText}\n\n" .
                "Client: {$request->client_name} ({$request->order_account})\n" .
                "Unit(s): {$units}\n" .
                "Request Type: {$request->requestType?->name}\n" .
                "Current Department: {$request->department?->name}\n" .
                "Due Date: {$request->due_date->format('d-m-Y')}\n",
                function ($message) use ($recipients, $statusText, $units) {
                    $message->to(array_unique($recipients))
                        ->subject("[SLA Alert] {$statusText} - Units: {$units}");
                }
            );
        }

        $this->info('SLA check completed successfully.');
        return self::SUCCESS;
    }
}