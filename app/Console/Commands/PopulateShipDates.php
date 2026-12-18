<?php

namespace App\Console\Commands;

use App\Models\OrderComment;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;

#[Signature('comments:populate-ship-dates')]
#[Description('Fill in shipdate_expected from the date in each comment')]
class PopulateShipDates extends Command
{
    private const DATE_PATTERN = '#Expected Ship Date:\s*(\d{2}/\d{2}/\d{2})#i';

    public function handle(): void
    {
        $updated = 0;

        foreach (OrderComment::all() as $order) {
            $shipDate = $this->findShipDate($order->comments);

            if ($shipDate) {
                $order->shipdate_expected = $shipDate;
                $order->save();
                $updated++;
            }
        }

        $this->info("Updated {$updated} orders.");
    }

    private function findShipDate(string $comment): ?Carbon
    {
        if (! preg_match(self::DATE_PATTERN, $comment, $matches)) {
            return null;
        }

        return Carbon::createFromFormat('!m/d/y', $matches[1]);
    }
}
