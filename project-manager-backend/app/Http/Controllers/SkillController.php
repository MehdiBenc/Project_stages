<?php

namespace App\Http\Controllers;

use App\Models\Skill;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SkillController extends Controller
{
    
    public function index()
    {
        return response()->json(Skill::all());
    }

    
    public function sync(Request $request)
    {
        $request->validate([
            'skills' => 'required|array',
            'skills.*' => 'exists:skills,id'
        ]);

        $user = Auth::user();
        $user->skills()->sync($request->skills);

        return response()->json([
            'message' => 'Skills updated successfully',
            'skills' => $user->skills
        ]);
    }
}
