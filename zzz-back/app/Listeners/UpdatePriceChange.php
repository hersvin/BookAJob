<?php

namespace App\Listeners;

use App\Events\ChangePrice;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use App\Models\BookingRecords; // Adjust the namespace based on your actual model location

class UpdatePriceChange implements ShouldQueue
{
    /**
     * Handle the event.
     */
    public function handle(ChangePrice $event): void
    {
        $bookingRecord = BookingRecords::find($event->bookingId);

        if ($bookingRecord) {
            // Update the price in the BookingRecords model
            $bookingRecord->update(['price' => $event->newPrice]);
        }
    }
}
