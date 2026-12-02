<?php

namespace App\Http\Controllers;

use App\Models\Frame;

class FrameController extends Controller
{
    public function index()
    {
        $dbFrames = Frame::orderBy('id')->get();

        return view('frames', compact('dbFrames'));
    }
}