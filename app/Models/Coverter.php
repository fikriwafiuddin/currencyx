<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Coverter extends Model
{
    public $rates = [
            'USD' => [
                'IDR' => 16500,
                'EUR' => 0.93,
                'JPY' => 155.0,
                'GBP' => 0.82,
                'AUD' => 1.54,
                'SGD' => 1.36,
                'MYR' => 4.70,
                'CNY' => 7.30,
                'THB' => 36.5,
            ],
            'IDR' => [
                'USD' => 1 / 16500,
                'EUR' => 1 / 17740,
                'JPY' => 1 / 106,
                'GBP' => 1 / 20100,
                'AUD' => 1 / 10700,
                'SGD' => 1 / 12100,
                'MYR' => 1 / 3500,
                'CNY' => 1 / 2280,
                'THB' => 1 / 450,
            ],
            'EUR' => [
                'USD' => 1 / 0.93,
                'IDR' => 17740,
                'JPY' => 166.0,
                'GBP' => 0.88,
                'AUD' => 1.65,
                'SGD' => 1.46,
                'MYR' => 5.05,
                'CNY' => 7.85,
                'THB' => 39.2,
            ],
            'JPY' => [
                'USD' => 1 / 155.0,
                'EUR' => 1 / 166.0,
                'IDR' => 106,
                'GBP' => 0.0053,
                'AUD' => 0.0093,
                'SGD' => 0.0088,
                'MYR' => 0.028,
                'CNY' => 0.047,
                'THB' => 0.24,
            ],
            'GBP' => [
                'USD' => 1 / 0.82,
                'IDR' => 20100,
                'EUR' => 1 / 0.88,
                'JPY' => 188.0,
                'AUD' => 1.88,
                'SGD' => 1.66,
                'MYR' => 5.75,
                'CNY' => 8.90,
                'THB' => 44.5,
            ],
            'AUD' => [
                'USD' => 1 / 1.54,
                'IDR' => 10700,
                'EUR' => 1 / 1.65,
                'JPY' => 107.0,
                'GBP' => 1 / 1.88,
                'SGD' => 0.88,
                'MYR' => 3.05,
                'CNY' => 4.75,
                'THB' => 23.7,
            ],
            'SGD' => [
                'USD' => 1 / 1.36,
                'IDR' => 12100,
                'EUR' => 1 / 1.46,
                'JPY' => 113.0,
                'GBP' => 1 / 1.66,
                'AUD' => 1.14,
                'MYR' => 3.45,
                'CNY' => 5.40,
                'THB' => 27.0,
            ],
            'MYR' => [
                'USD' => 1 / 4.70,
                'IDR' => 3500,
                'EUR' => 1 / 5.05,
                'JPY' => 28.0,
                'GBP' => 1 / 5.75,
                'AUD' => 1 / 3.05,
                'SGD' => 1 / 3.45,
                'CNY' => 1.57,
                'THB' => 7.8,
            ],
            'CNY' => [
                'USD' => 1 / 7.30,
                'IDR' => 2280,
                'EUR' => 1 / 7.85,
                'JPY' => 21.0,
                'GBP' => 1 / 8.90,
                'AUD' => 1 / 4.75,
                'SGD' => 1 / 5.40,
                'MYR' => 1 / 1.57,
                'THB' => 5.0,
            ],
            'THB' => [
                'USD' => 1 / 36.5,
                'IDR' => 450,
                'EUR' => 1 / 39.2,
                'JPY' => 4.2,
                'GBP' => 1 / 44.5,
                'AUD' => 1 / 23.7,
                'SGD' => 1 / 27.0,
                'MYR' => 1 / 7.8,
                'CNY' => 1 / 5.0,
            ],
        ];

        public function convert($amount, $fromCurrency, $toCurrency)
        {
            if ($fromCurrency === $toCurrency) {
                $convertedAmount = $amount;
                $rate = 1;
            } 
            elseif (isset($this->rates[$fromCurrency][$toCurrency])) {
                $rate = $this->rates[$fromCurrency][$toCurrency];
                    $convertedAmount = $amount * $rate;
            }

            $result = number_format($convertedAmount, 2, ',', '.');

            return  $result;
        }
}
