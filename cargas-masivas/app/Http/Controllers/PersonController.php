<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Person;

class PersonController extends Controller
{
    public function index(Request $request)
    {
        $page = $request->get('page', 1);
        $perPage = 100;
        $offset = ($page - 1) * $perPage;

        // Call stored procedure for pagination
        $people = DB::select('CALL sp_get_people(?, ?)', [$perPage, $offset]);

        // Get total count
        $total = Person::count();

        return response()->json([
            'data' => $people,
            'current_page' => $page,
            'per_page' => $perPage,
            'total' => $total,
            'last_page' => ceil($total / $perPage),
        ]);
    }

    public function show($id)
    {
        $person = Person::with(['phones', 'addresses'])->findOrFail($id);

        return response()->json($person);
    }
}
