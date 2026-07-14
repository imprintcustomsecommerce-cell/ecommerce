@extends('admin.app')

@section('title', 'Pancake Connection')
@section('subtitle', 'Webhook setup and incoming event log')

@section('content')

<div class="pancake-page">

    <div class="card setup-card">
        <h3>Webhook Setup</h3>
        <p class="hint">Go to Pancake &rarr; Setting &rarr; Advance &rarr; Third-party connection &rarr; Webhook/API and configure:</p>

        <div class="setup-row">
            <label>Webhook URL</label>
            <div class="code-box">{{ $webhookUrl }}</div>
        </div>

        <div class="setup-row">
            <label>Custom Header Name</label>
            <div class="code-box">{{ $webhookHeader }}</div>
        </div>

        <div class="setup-row">
            <label>Custom Header Value (secret)</label>
            <div class="code-box">{{ config('services.pancake.webhook_secret') ?? 'Not set — add PANCAKE_WEBHOOK_SECRET to .env' }}</div>
        </div>

        <p class="hint">Enable the webhook types you want (orders, products, customers, variations_warehouses), save, and Pancake will start POSTing events here. They'll show up in the log below.</p>
    </div>

    <div class="card">
        <h3>Recent Events</h3>
        <p>{{ $logs->count() }} logged (most recent 100)</p>

        @if($logs->isEmpty())
            <div class="empty-state">
                <h4>No events received yet</h4>
                <p>Once the webhook is configured in Pancake, incoming events will appear here.</p>
            </div>
        @else
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Type</th>
                            <th>Status</th>
                            <th>Received</th>
                            <th>Payload</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($logs as $log)
                            <tr>
                                <td>{{ $log->event_type ?? 'unknown' }}</td>
                                <td>
                                    @if($log->verified)
                                        <span class="yes">Verified</span>
                                    @else
                                        <span class="stock-out">Rejected</span>
                                    @endif
                                </td>
                                <td class="nowrap">{{ \Illuminate\Support\Carbon::parse($log->created_at)->diffForHumans() }}</td>
                                <td>
                                    <details>
                                        <summary>View</summary>
                                        <pre>{{ json_encode(json_decode($log->payload), JSON_PRETTY_PRINT) }}</pre>
                                    </details>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

</div>

<style>
.pancake-page { display: flex; flex-direction: column; gap: 24px; }
.card { background: white; padding: 28px; border-radius: 18px; border: 1px solid #eee; }
.card h3 { margin-bottom: 8px; }
.hint { color: #6b7280; font-size: 0.85rem; margin-bottom: 16px; line-height: 1.6; }
.setup-row { margin-bottom: 16px; }
.setup-row label { display: block; margin-bottom: 6px; font-weight: 600; font-size: 0.82rem; color: #374151; }
.code-box { background: #f9fafb; border: 1px solid #e5e7eb; border-radius: 10px; padding: 12px 14px; font-family: monospace; font-size: 0.85rem; word-break: break-all; color: #111827; }
.table-wrap { overflow-x: auto; border: 1px solid #eceff3; border-radius: 16px; margin-top: 12px; }
table { width: 100%; border-collapse: collapse; min-width: 700px; }
thead { background: #f9fafb; }
th { text-align: left; padding: 14px 16px; font-size: 0.75rem; color: #6b7280; text-transform: uppercase; letter-spacing: 1px; }
td { padding: 14px 16px; border-top: 1px solid #eceff3; vertical-align: top; font-size: 0.88rem; }
.nowrap { white-space: nowrap; }
.yes { color: #15803d; background: #dcfce7; padding: 5px 10px; border-radius: 999px; font-weight: 700; font-size: 0.75rem; }
.stock-out { color: #b91c1c; background: #fef2f2; padding: 5px 10px; border-radius: 999px; font-weight: 700; font-size: 0.75rem; }
details summary { cursor: pointer; color: #a57c4c; font-weight: 600; font-size: 0.82rem; }
pre { margin-top: 8px; background: #0f1117; color: #d1d5db; padding: 12px; border-radius: 10px; font-size: 0.78rem; max-width: 480px; overflow-x: auto; }
.empty-state { text-align: center; padding: 50px 20px; border: 1px dashed #d1d5db; border-radius: 18px; margin-top: 12px; }
</style>

@endsection
