<?php

namespace App\Http\Controllers;

use App\Models\OrderComment;
use App\Services\CommentCategorizer;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;

class CommentReportController extends Controller
{
    public function index(Request $request, CommentCategorizer $categorizer)
    {
        $groups = OrderComment::orderBy('orderid')
            ->get()
            ->groupBy(fn (OrderComment $order) => $categorizer->categorize($order->comments));

        $labels = CommentCategorizer::LABELS;
        $visibleLabels = $labels;
        $selected = null;

        if (in_array($request->query('category'), array_keys($labels), true)) {
            $selected = $request->query('category');
            $visibleLabels = [$selected => $labels[$selected]];
        }

        return view('comments.index', [
            'groups' => $groups,
            'labels' => $labels,
            'selected' => $selected,
            'visibleLabels' => $visibleLabels,
        ]);
    }

    public function populateShipDates()
    {
        try {
            Artisan::call('comments:populate-ship-dates');
        } catch (QueryException $exception) {
            report($exception);

            return back()->with('error', 'The ship dates could not be updated. Please try again.');
        }

        return back()->with('status', Artisan::output());
    }
}
