<?php

namespace App\Http\Controllers;

use App\Models\OrderComment;

class CommentReportController extends Controller
{
    public function index()
    {
        $comments = OrderComment::orderBy('orderid')->get();

        return view('comments.index', ['comments' => $comments]);
    }
}
