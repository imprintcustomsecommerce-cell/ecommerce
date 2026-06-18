<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class CollaborationController extends Controller
{
    /**
     * Get collaborations for the homepage
     * 
     * @return \Illuminate\Http\JsonResponse
     */
    /**
     * Collaboration item detail page (like a product page).
     */
    public function show($id)
    {
        $c = DB::table('collaborations')->where('id', $id)->first();
        if (!$c) {
            abort(404);
        }

        $product = (object) [
            'id'                => $c->id,
            'title'             => $c->title,
            'price'             => $c->price,
            'category'          => $c->brand,
            'description'       => $c->description,
            'product_code'      => $c->product_code,
            'alt_text'          => $c->title,
            'image_url_default' => $c->image_url,
            'image_url_hover'   => null,
        ];

        $images = collect([
            (object) ['image_url_default' => $c->image_url, 'image_url_hover' => null, 'alt_text' => $c->title],
        ]);

        $related = DB::table('collaborations')
            ->where('brand', $c->brand)
            ->where('id', '!=', $c->id)
            ->limit(4)
            ->get()
            ->map(fn ($r) => (object) [
                'id'                => $r->id,
                'title'             => $r->title,
                'price'             => $r->price,
                'category'          => $r->brand,
                'image_url_default' => $r->image_url,
            ]);

        return view('product-detail', [
            'product'     => $product,
            'images'      => $images,
            'related'     => $related,
            'inquireOnly' => true,        // collab items are limited — inquiry, not cart
            'detailBase'  => 'collaboration',
        ]);
    }

    public function getCollaborations(Request $request)
    {
        try {
            $brand = $request->get('brand');

            $query = DB::table('collaborations')
                ->orderBy('display_order', 'asc')
                ->orderBy('created_at', 'desc');

            if ($brand) {
                // Match brand case-insensitively (e.g. "Secret Fresh").
                $query->whereRaw('LOWER(brand) = ?', [strtolower($brand)]);
            } else {
                // Homepage usage: just the featured few.
                $query->limit(3);
            }

            $collaborations = $query->get()->map(function ($c) {
                $img = $c->image_url;
                if ($img && !str_starts_with($img, 'http') && !str_starts_with($img, '/')) {
                    $img = '/' . $img;
                }

                return [
                    'id'            => $c->id,
                    'product_code'  => $c->product_code,
                    'title'         => $c->title,
                    'brand'         => $c->brand,
                    'price'         => $c->price,
                    'description'   => $c->description,
                    'is_limited'    => $c->is_limited,
                    'image_url'     => $c->image_url,   // original field (homepage)
                    'default_image' => $img,            // for the collaboration grid
                    'hover_image'   => $img,
                    'category'      => $c->brand,
                ];
            });

            return response()->json($collaborations);

        } catch (\Exception $e) {
            Log::error('Collaborations API Error: ' . $e->getMessage());
            return response()->json([
                'error' => 'Unable to load collaborations'
            ], 500);
        }
    }
}