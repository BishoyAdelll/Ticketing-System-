<x-filament-panels::page>
    <form wire:submit.prevent="applyFilters" class="space-y-4">
        {{ $this->form }}

        <div class="flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-2">
                <x-filament::button type="submit" icon="heroicon-o-magnifying-glass">
                    Search / Generate Report
                </x-filament::button>

                <x-filament::button type="button" color="gray" wire:click="resetFilters">
                    Reset
                </x-filament::button>
            </div>

            <div class="flex items-center gap-3">
                <span class="text-sm font-semibold">
                    Total Results: {{ $this->requests->count() }}
                </span>

                <x-filament::button type="button" color="success" icon="heroicon-o-printer" onclick="window.print()">
                    Print / Save PDF
                </x-filament::button>
            </div>
        </div>
    </form>

    <div id="printable-report" class="ur-report-wrapper">
        @forelse($this->requests as $req)
            @php
                $units = is_array($req->item_ids) ? implode(', ', $req->item_ids) : ($req->item_id ?? 'N/A');
                $statusClass = match($req->status) {
                    'Approved' => 'ur-badge-approved',
                    'Rejected' => 'ur-badge-rejected',
                    default => 'ur-badge-pending',
                };
            @endphp

            <div class="ur-card">
                <div class="ur-card-header">
                    <div class="ur-card-title-group">
                        <span class="ur-req-number">{{ $req->request_number }}</span>
                        <span class="ur-badge {{ $statusClass }}">{{ $req->status }}</span>
                    </div>

                    <div class="ur-meta-dates">
                        <span><strong>Request Date:</strong> {{ $req->request_date?->format('d-m-Y H:i') }}</span>
                        @if($req->due_date)
                            <span><strong>Due Date:</strong> {{ $req->due_date?->format('d-m-Y') }}</span>
                        @endif
                        @if($req->closed_at)
                            <span><strong>Closed At:</strong> {{ $req->closed_at?->format('d-m-Y H:i') }}</span>
                        @endif
                    </div>
                </div>

                <div class="ur-grid">
                    <div class="ur-field">
                        <span class="ur-label">Client Name & Code</span>
                        <span class="ur-value">{{ $req->client_name ?: '—' }}</span>
                        <span class="ur-subvalue">{{ $req->order_account }}</span>
                    </div>

                    <div class="ur-field">
                        <span class="ur-label">Unit(s)</span>
                        <span class="ur-value">{{ $units }}</span>
                    </div>

                    <div class="ur-field">
                        <span class="ur-label">Category / Type / Source</span>
                        <span class="ur-value">
                            {{ $req->category?->name ?? '—' }} /
                            {{ $req->requestType?->name ?? '—' }} /
                            {{ $req->source?->name ?? '—' }}
                        </span>
                    </div>

                    <div class="ur-field">
                        <span class="ur-label">Current Dept / Assigned To</span>
                        <span class="ur-value">{{ $req->department?->name ?? '—' }}</span>
                        <span class="ur-subvalue">
                            Assigned: {{ $req->assignee?->name ?? '—' }} | Created by: {{ $req->user?->name ?? '—' }}
                        </span>
                    </div>

                    @if($req->notes)
                        <div class="ur-notes-box">
                            <span class="ur-label">Request Notes:</span>
                            <p class="ur-notes-text">{{ trim(strip_tags($req->notes)) }}</p>
                        </div>
                    @endif
                </div>

                <div class="ur-replies-section">
                    <h4 class="ur-replies-title">
                        Replies & Department Actions ({{ $req->replies->count() }})
                    </h4>

                    @if($req->replies->isEmpty())
                        <p class="ur-empty-replies">No replies recorded for this request yet.</p>
                    @else
                        <div class="ur-table-wrap">
                            <table class="ur-table">
                                <thead>
                                    <tr>
                                        <th>Date & Time</th>
                                        <th>By User</th>
                                        <th>From Dept</th>
                                        <th>Forwarded To</th>
                                        <th>Status</th>
                                        <th>Department Reply</th>
                                        <th>Forwarding Notes</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($req->replies as $reply)
                                        <tr>
                                            <td>{{ $reply->created_at?->format('d-m-Y H:i') }}</td>
                                            <td><strong>{{ $reply->user?->name ?? '—' }}</strong></td>
                                            <td>{{ $reply->fromDepartment?->name ?? '—' }}</td>
                                            <td>{{ $reply->nextDepartment?->name ?? 'Closed / None' }}</td>
                                            <td><strong>{{ $reply->status }}</strong></td>
                                            <td>{{ trim(strip_tags($reply->reply ?? '')) ?: '—' }}</td>
                                            <td>{{ trim(strip_tags($reply->notes ?? '')) ?: '—' }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        @empty
            <div class="ur-empty-state">
                No unit requests found matching the selected filters.
            </div>
        @endforelse
    </div>

    <style>
        .ur-report-wrapper { display: flex; flex-direction: column; gap: 20px; margin-top: 20px; }
        .ur-card { background: #ffffff; border: 1px solid #e5e7eb; border-radius: 12px; box-shadow: 0 1px 3px rgba(0, 0, 0, 0.06); overflow: hidden; }
        .ur-card-header { background: #f9fafb; padding: 12px 20px; border-bottom: 1px solid #e5e7eb; display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 10px; }
        .ur-card-title-group { display: flex; align-items: center; gap: 10px; }
        .ur-req-number { font-size: 16px; font-weight: 700; color: #d97706; }
        .ur-badge { padding: 3px 10px; border-radius: 9999px; font-size: 12px; font-weight: 600; }
        .ur-badge-approved { background: #dcfce7; color: #166534; }
        .ur-badge-rejected { background: #fee2e2; color: #991b1b; }
        .ur-badge-pending { background: #fef3c7; color: #92400e; }
        .ur-meta-dates { display: flex; flex-wrap: wrap; gap: 14px; font-size: 12px; color: #6b7280; }
        .ur-grid { padding: 18px 20px; display: grid; grid-template-columns: repeat(auto-fit, minmax(210px, 1fr)); gap: 16px; border-bottom: 1px solid #f3f4f6; }
        .ur-field { display: flex; flex-direction: column; gap: 3px; }
        .ur-label { font-size: 11px; color: #6b7280; font-weight: 600; }
        .ur-value { font-size: 14px; font-weight: 600; color: #111827; }
        .ur-subvalue { font-size: 12px; color: #6b7280; }
        .ur-notes-box { grid-column: 1 / -1; background: #f9fafb; border: 1px solid #f3f4f6; border-radius: 8px; padding: 10px 14px; }
        .ur-notes-text { margin: 4px 0 0; font-size: 13px; color: #374151; white-space: pre-line; }
        .ur-replies-section { padding: 16px 20px; background: #fcfcfd; }
        .ur-replies-title { margin: 0 0 10px; font-size: 12px; font-weight: 700; text-transform: uppercase; color: #4b5563; }
        .ur-empty-replies { font-size: 12px; color: #9ca3af; font-style: italic; margin: 0; }
        .ur-table-wrap { width: 100%; overflow-x: auto; }
        .ur-table { width: 100%; border-collapse: collapse; font-size: 12px; text-align: left; }
        .ur-table th { background: #f3f4f6; color: #374151; font-weight: 700; padding: 9px 12px; border-bottom: 1px solid #e5e7eb; white-space: nowrap; }
        .ur-table td { padding: 9px 12px; border-bottom: 1px solid #e5e7eb; color: #1f2937; vertical-align: top; }
        .ur-empty-state { text-align: center; padding: 40px 16px; background: #ffffff; border: 1px solid #e5e7eb; border-radius: 12px; color: #6b7280; font-size: 14px; }

        @media print {
            body * { visibility: hidden; }
            #printable-report, #printable-report * { visibility: visible; }
            #printable-report { position: absolute; left: 0; top: 0; width: 100%; margin: 0; }
        }
    </style>
</x-filament-panels::page>