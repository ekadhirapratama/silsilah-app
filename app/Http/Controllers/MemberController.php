<?php

namespace App\Http\Controllers;

use App\Models\Member;

class MemberController extends Controller
{
    public function show($id)
    {
        $member = Member::with(['father','mother','spouses'])->findOrFail($id);
        return view('member.show', compact('member'));
    }
}
