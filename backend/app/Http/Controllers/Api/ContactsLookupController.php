<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class ContactsLookupController extends Controller
{
    public function contacts()
    {
        // table is "contact" (singular) based on your phpMyAdmin screenshot
        $rows = DB::table('contact')
            ->selectRaw('id_contact as id')
            ->selectRaw("TRIM(CONCAT(COALESCE(first_name,''),' ',COALESCE(last_name,''))) as name")
            ->where('is_deleted', 0)
            ->orderBy('first_name')
            ->orderBy('last_name')
            ->get();

        return response()->json($rows);
    }
}
