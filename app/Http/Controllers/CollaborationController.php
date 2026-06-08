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
    public function getCollaborations()
    {
        try {
            $collaborations = DB::table('collaborations')
                ->orderBy('display_order', 'asc')
                ->orderBy('created_at', 'desc')
                ->limit(3)
                ->get();
            
            return response()->json($collaborations);
            
        } catch (\Exception $e) {
            Log::error('Collaborations API Error: ' . $e->getMessage());
            return response()->json([
                'error' => 'Unable to load collaborations'
            ], 500);
        }
    }
}