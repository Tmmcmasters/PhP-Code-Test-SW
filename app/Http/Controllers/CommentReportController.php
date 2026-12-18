<?php

namespace App\Http\Controllers;

use App\Models\OrderComment;
use App\Services\CommentCategorizer;
use Illuminate\Http\Request;

class CommentReportController extends Controller
{
    public function index(Request $request, CommentCategorizer $categorizer)
    {
        $groups = OrderComment::orderBy('orderid')
            ->get()
            ->groupBy(fn (OrderComment $order) => $categorizer->categorize($order->comments));

        $labels = CommentCategorizer::LABELS;
        $selected = $request->query('category');

        if (! in_array($selected, array_keys($labels), true)) {
            $selected = null;
        }

        return view('comments.index', [
            'groups' => $groups,
            'labels' => $labels,
            'selected' => $selected,
            'visibleLabels' => $selected ? [$selected => $labels[$selected]] : $labels,
        ]);
    }
}
