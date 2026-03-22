<?php

namespace App\Http\Controllers;

use App\Models\ContributionRequest;
use Illuminate\Http\Request;

class ContributorController extends Controller
{
    public function index()
    {
        return view('contribute.index');
    }

    public function store(Request $request)
    {
        $payload = $request->validate([
            'full_name' => 'required|string',
            'nickname' => 'nullable|string',
            'address' => 'nullable|string',
            'contributor_name' => 'nullable|string',
        ]);

        $data = $request->only(['full_name','nickname','address']);

        ContributionRequest::create([
            'type' => 'add',
            'data' => $data,
            'status' => 'pending',
            'contributor_name' => $payload['contributor_name'] ?? null,
        ]);

        return redirect()->back()->with('status','Terima kasih! Data kamu sedang menunggu persetujuan admin.');
    }
}
