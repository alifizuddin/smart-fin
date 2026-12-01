<?php

namespace Database\Seeders;

use App\Models\Forecast;
use Illuminate\Database\Seeder;

class ForecastSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'Travel' => 5200,
            'Software' => 8900,
            'Office Supplies' => 3100,
            'Training' => 4600,
            'Meals' => 1800,
        ];

        for ($month = 0; $month < 3; $month++) {
            $forecastDate = now()->startOfMonth()->addMonths($month);
            $growth = 1 + ($month * 0.04);

            Forecast::updateOrCreate(
                ['forecast_date' => $forecastDate->toDateString(), 'category' => null],
                [
                    'amount' => 23600 * $growth,
                    'confidence_score' => 0.92 - ($month * 0.03),
                    'insights' => 'Demo forecast based on recent approved spending trends.',
                ]
            );

            foreach ($categories as $category => $amount) {
                Forecast::updateOrCreate(
                    ['forecast_date' => $forecastDate->toDateString(), 'category' => $category],
                    [
                        'amount' => $amount * $growth,
                        'confidence_score' => 0.90 - ($month * 0.03),
                        'insights' => 'Demo ' . strtolower($category) . ' forecast based on recent spending.',
                    ]
                );
            }
        }
    }
}
