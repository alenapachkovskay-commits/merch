<?php

namespace Database\Seeders;

use App\Models\DeliveryMethod;
use App\Models\PaymentMethod;
use Illuminate\Database\Seeder;

class DeliveryAndPaymentSeeder extends Seeder
{
    public function run(): void
    {
        DeliveryMethod::create([
            'name' => 'Доставка СДЭК',
            'type' => 'cdek',
            'price_min' => 297,
            'price_max' => 1491,
            'description' => 'Выбрать на карте',
            'is_active' => true,
        ]);

        DeliveryMethod::create([
            'name' => 'Самовывоз из Санкт-Петербурга',
            'type' => 'pickup',
            'price_min' => 0,
            'price_max' => 0,
            'description' => 'г. Санкт-Петербург, Лиговский проспект 256к1, Офис-магазин "Фрунзе". Предварительно свяжитесь с нами, чтобы уточнить наличие товара.',
            'address' => 'Санкт-Петербург, Лиговский проспект 256к1',
            'is_active' => true,
        ]);

        PaymentMethod::create([
            'name' => 'Банковской картой',
            'description' => 'Оплата картами любых банков, а также СБП',
            'is_active' => true,
        ]);

        PaymentMethod::create([
            'name' => 'При получении',
            'description' => 'Оплата наличными или картой при получении заказа',
            'is_active' => true,
        ]);
    }
}
