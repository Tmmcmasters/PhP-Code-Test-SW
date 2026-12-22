<?php

namespace App\Console\Commands;

use App\Models\OrderComment;
use App\Services\ShipDateParser;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use InvalidArgumentException;

#[Signature('comments:populate-ship-dates')]
#[Description('Fill in shipdate_expected from the date in each comment')]
class PopulateShipDates extends Command
{
    public function handle(ShipDateParser $parser): void
    {
        $updated = 0;
        $skipped = 0;

        foreach (OrderComment::all() as $order) {
            try {
                $shipDate = $parser->parse($order->comments);
            } catch (InvalidArgumentException $exception) {
                $this->warn("Skipped order {$order->orderid}. {$exception->getMessage()}");
                $skipped++;

                continue;
            }

            if (! $shipDate) {
                continue;
            }

            $order->shipdate_expected = $shipDate;
            $order->save();
            $updated++;
        }

        $this->info("Updated {$updated} orders, skipped {$skipped}.");
    }
}
