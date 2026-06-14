<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DesignRequestController extends Controller
{
    /**
     * Save a custom design quote request from the /customize page.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'         => 'required|string|max:255',
            'phone'        => 'required|string|max:50',
            'email'        => 'nullable|string|max:255',
            'notes'        => 'nullable|string',
            'mode'         => 'nullable|string|in:create,upload',
            'font'         => 'nullable|string|max:255',
            'print_color'  => 'nullable|string|max:50',
            'print_method' => 'nullable|string|max:100',
            'design_file'  => 'nullable|image|max:25600', // up to 25MB
        ]);

        $mode = $request->input('mode', 'create');

        // texts may arrive as a JSON string (multipart) or an array (json)
        $texts = $request->input('texts', []);
        if (is_string($texts)) {
            $texts = json_decode($texts, true) ?: [];
        }

        // handle uploaded artwork (same pattern as product images)
        $fileName = null;
        if ($request->hasFile('design_file')) {
            $file = $request->file('design_file');
            $fileName = 'design_' . time() . '_' . mt_rand(1000, 9999) . '.' . $file->extension();
            $file->move(public_path('uploads/designs'), $fileName);
        }

        $id = DB::table('design_requests')->insertGetId([
            'product'      => 'Custom Jacket',
            'mode'         => $mode,
            'name'         => $request->name,
            'phone'        => $request->phone,
            'email'        => $request->email,
            'notes'        => $request->notes,
            'font'         => $request->font,
            'print_color'  => $request->print_color,
            'print_method' => $request->print_method,
            'design'       => json_encode($texts),
            'design_file'  => $fileName,
            'status'       => 'new',
            'created_at'   => now(),
            'updated_at'   => now(),
        ]);

        return response()->json([
            'ok'      => true,
            'id'      => $id,
            'message' => 'Your design request has been received! Our team will reach out with pricing and a mock-up.',
        ]);
    }

    /**
     * Admin: list all design requests.
     */
    public function index()
    {
        $requests = DB::table('design_requests')
            ->orderBy('id', 'desc')
            ->get()
            ->map(function ($r) {
                $r->design = json_decode($r->design ?? '[]');
                return $r;
            });

        return view('admin.quotes.index', compact('requests'));
    }

    /**
     * Admin: update the status of a request.
     */
    public function updateStatus(Request $request, $id)
    {
        $request->validate(['status' => 'required|string|max:50']);

        DB::table('design_requests')
            ->where('id', $id)
            ->update(['status' => $request->status, 'updated_at' => now()]);

        return redirect()->back()->with('success', 'Status updated.');
    }
}
