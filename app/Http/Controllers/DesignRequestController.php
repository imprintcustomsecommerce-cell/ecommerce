<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class DesignRequestController extends Controller
{
    public function store(Request $request)
    {
        // Honeypot: real users never fill this hidden field. If it's set,
        // silently pretend success without storing or emailing anything.
        if ($request->filled('company')) {
            return response()->json([
                'ok'      => true,
                'message' => 'Your design request has been received! Our team will reach out with pricing and a mock-up.',
            ]);
        }

        $request->validate([
            'product'              => 'nullable|string|max:255',
            'fabric'               => 'nullable|string|max:255',
            'name'                 => 'required|string|max:255',
            'phone'                => 'required|string|max:50',
            'email'                => 'nullable|string|max:255',
            'notes'                => 'nullable|string',
            'mode'                 => 'nullable|string|in:create,upload',
            'font'                 => 'nullable|string|max:255',
            'print_color'          => 'nullable|string|max:50',
            'print_method'         => 'nullable|string|max:100',
            'texts'                => 'nullable',
            'design_file'          => 'nullable|image|max:25600',
            'created_design_image' => 'nullable|image|max:25600',
            'created_front_image'  => 'nullable|image|max:25600',
            'created_back_image'   => 'nullable|image|max:25600',
            'size' => 'nullable|string|max:50',
            'quantity' => 'nullable|integer|min:1',
            'size_breakdown' => 'nullable',
        ]);

        $mode = $request->input('mode', 'create');

        $texts = $request->input('texts', []);

        if (is_string($texts)) {
            $texts = json_decode($texts, true) ?: [];
        }

        $breakdown = $request->input('size_breakdown', []);

        if (is_string($breakdown)) {
            $breakdown = json_decode($breakdown, true) ?: [];
        }

        $breakdown = array_filter((array) $breakdown, fn ($q) => (int) $q > 0);

        $mainFile = null;
        $frontImage = null;
        $backImage = null;

        if ($request->hasFile('design_file')) {
            $file = $request->file('design_file');

            $mainFile = 'design_' . time() . '_' . mt_rand(1000, 9999) . '.' . $file->extension();

            $file->move(public_path('uploads/designs'), $mainFile);
        }

        if ($request->hasFile('created_design_image')) {
            $file = $request->file('created_design_image');

            $mainFile = 'created_design_' . time() . '_' . mt_rand(1000, 9999) . '.png';

            $file->move(public_path('uploads/designs'), $mainFile);
        }

        if ($request->hasFile('created_front_image')) {
            $file = $request->file('created_front_image');

            $frontImage = 'front_design_' . time() . '_' . mt_rand(1000, 9999) . '.png';

            $file->move(public_path('uploads/designs'), $frontImage);
        }

        if ($request->hasFile('created_back_image')) {
            $file = $request->file('created_back_image');

            $backImage = 'back_design_' . time() . '_' . mt_rand(1000, 9999) . '.png';

            $file->move(public_path('uploads/designs'), $backImage);
        }

        $id = DB::table('design_requests')->insertGetId([
            'product'            => $request->product ?? 'Custom Merch',
            'fabric'             => $request->fabric,
            'size' => $request->size,
            'quantity'           => (int) $request->input('quantity', 1),
            'size_breakdown'     => !empty($breakdown) ? json_encode($breakdown) : null,
            'mode'               => $mode,
            'name'               => $request->name,
            'phone'              => $request->phone,
            'email'              => $request->email,
            'notes'              => $request->notes,
            'font'               => $request->font,
            'print_color'        => $request->print_color,
            'print_method'       => $request->print_method,
            'design'             => json_encode($texts),
            'design_file'        => $mainFile,
            'design_front_image' => $frontImage,
            'design_back_image'  => $backImage,
            'status'             => 'new',
            'created_at'         => now(),
            'updated_at'         => now(),
        ]);

        // Notify the team and confirm to the customer. Never let a mail
        // failure break the submission — log it and continue.
        $this->sendNotifications($id, $request, $texts, $breakdown);

        return response()->json([
            'ok'      => true,
            'id'      => $id,
            'message' => 'Your design request has been received! Our team will reach out with pricing and a mock-up.',
        ]);
    }

    private function sendNotifications($id, Request $request, array $texts, array $breakdown): void
    {
        $teamEmail = config('mail.team_address', 'sales@imprintcustoms.ph');

        $req = [
            'name'          => $request->name,
            'phone'         => $request->phone,
            'email'         => $request->email,
            'product'       => $request->product ?? 'Custom Merch',
            'fabric'        => $request->fabric,
            'size'          => $request->size,
            'quantity'      => (int) $request->input('quantity', 1),
            'mode'          => $request->input('mode', 'create'),
            'print_method'  => $request->print_method,
            'notes'         => $request->notes,
        ];

        $data = [
            'id'        => $id,
            'req'       => $req,
            'texts'     => $texts,
            'breakdown' => $breakdown,
            'adminUrl'  => url('/admin/quotes'),
        ];

        try {
            Mail::send('emails.team', $data, function ($m) use ($teamEmail, $id, $req) {
                $m->to($teamEmail)->subject("New Design Request #{$id} — {$req['name']}");
                if (!empty($req['email'])) {
                    $m->replyTo($req['email'], $req['name']);
                }
            });

            if (!empty($req['email'])) {
                Mail::send('emails.customer', $data, function ($m) use ($req) {
                    $m->to($req['email'], $req['name'])
                      ->subject('We received your custom design — Imprint Customs');
                });
            }
        } catch (\Throwable $e) {
            Log::error('Design request mail failed: ' . $e->getMessage());
        }
    }

    public function index(Request $request)
    {
        $status = $request->input('status');
        $q = trim((string) $request->input('q', ''));

        $query = DB::table('design_requests')->orderBy('id', 'desc');

        if (in_array($status, ['new', 'contacted', 'quoted', 'closed'], true)) {
            $query->where('status', $status);
        }

        if ($q !== '') {
            $query->where(function ($w) use ($q) {
                $w->where('name', 'like', "%{$q}%")
                  ->orWhere('phone', 'like', "%{$q}%")
                  ->orWhere('email', 'like', "%{$q}%");
            });
        }

        $requests = $query->paginate(25)->appends($request->query());

        $requests->getCollection()->transform(function ($r) {
            $r->design = json_decode($r->design ?? '[]');
            return $r;
        });

        return view('admin.quotes.index', [
            'requests' => $requests,
            'status'   => $status,
            'q'        => $q,
        ]);
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|string|max:50',
        ]);

        DB::table('design_requests')
            ->where('id', $id)
            ->update([
                'status'     => $request->status,
                'updated_at' => now(),
            ]);

        return redirect()
            ->back()
            ->with('success', 'Status updated.');
    }
}