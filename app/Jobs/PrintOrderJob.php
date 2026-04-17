<?php

namespace App\Jobs;

use App\Models\Order;
use App\Services\PrintService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class PrintOrderJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected Order $order;
    protected string $type;

    public function __construct(Order $order, string $type = 'both')
    {
        $this->order = $order;
        $this->type = $type;
    }

    public function handle(PrintService $printService): void
    {
        try {
            if ($this->type === 'both') {
                $printService->printBoth($this->order);
            } else {
                $printService->reprintOrder($this->order, $this->type);
            }
        } catch (\Exception $e) {
            // Log error and retry
            $this->release(60);
        }
    }
}