<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContributionRequest;

class DashboardController extends Controller
{
    public function index()
    {
        $requests = ContributionRequest::orderBy('created_at','desc')->get();
        return view('admin.dashboard', compact('requests'));
    }

    public function approve($id)
    {
        $req = ContributionRequest::findOrFail($id);
        // approval logic to be implemented by developer
        $req->status = 'approved';
        $req->reviewed_at = now();
        $req->save();
        return redirect()->back()->with('status','Request approved');
    }

    public function reject($id)
    {
        $req = ContributionRequest::findOrFail($id);
        $req->status = 'rejected';
        $req->reviewed_at = now();
        $req->save();
        return redirect()->back()->with('status','Request rejected');
    }
}
