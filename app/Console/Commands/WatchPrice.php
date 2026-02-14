<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class WatchPrice extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:watch-price';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $newPrice = rand(2500, 3000) + (rand(0, 99) / 100);

        $this->info("Novo preço detectado: R$ $newPrice");

        event(new \App\Events\PriceUpdated('PlayStation 5', $newPrice));
    }
}
