<?php
namespace App\Console\Commands;

use App\Models\Order;
use Illuminate\Console\Command;

class SweepOrders extends Command
{
    protected $signature = 'orders:sweep';
    protected $description = 'Hanguskan pesanan COD yang lewat 24 jam dan kembalikan stok';

    public function handle(): int { Order::sweep(); $this->info('Selesai.'); return self::SUCCESS; }
}
