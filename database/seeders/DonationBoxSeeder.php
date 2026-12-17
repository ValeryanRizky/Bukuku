<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\DonationBox;

class DonationBoxSeeder extends Seeder
{
    public function run(): void
    {
        DonationBox::create([
            'name' => 'Taman Baca Harapan',
            'address' => 'Tangerang, Banten',
            'latitude' => -6.1783,
            'longitude' => 106.6319,
        ]);

        DonationBox::create([
            'name' => 'Panti Asuhan Kasih',
            'address' => 'Jakarta Barat',
            'latitude' => -6.1683,
            'longitude' => 106.7588,
        ]);
    }
}