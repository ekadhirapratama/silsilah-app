<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $members = Member::limit(10)->get(['id','full_name','photo']);
        return view('welcome', compact('members'));
    }

    public function search(Request $request)
    {
        $q = $request->get('q');
        $results = Member::where('full_name', 'like', "%{$q}%")
            ->orWhere('nickname', 'like', "%{$q}%")
            ->limit(10)
            ->get(['id','full_name','photo']);

        return response()->json($results);
    }
}
