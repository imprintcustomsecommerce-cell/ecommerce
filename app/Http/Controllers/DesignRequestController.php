<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DesignRequestController extends Controller
{
    public function store(Request $request)
    {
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
        ]);

        $mode = $request->input('mode', 'create');

        $texts = $request->input('texts', []);

        if (is_string($texts)) {
            $texts = json_decode($texts, true) ?: [];
        }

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

        return response()->json([
            'ok'      => true,
            'id'      => $id,
            'message' => 'Your design request has been received! Our team will reach out with pricing and a mock-up.',
        ]);
    }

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