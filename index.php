<?php

/**
 * Acme Widget Co.
 */

// Initializing Products
$products = [
    'R01' => [
        'product_name' => 'Red Widget',
        'price' => 32.95
    ],
    'G01' => [
        'product_name' => 'Green Widget',
        'price' => 24.95
    ],
    'B01' => [
        'product_name' => 'Blue Widget',
        'price' => 7.95
    ],
];

// Initializing Delivery Types
$delivery_types = [
    [
        'min_bound' => 90.00,
        'max_bound' => PHP_INT_MAX,
        'cost' => 0.00
    ],
    [
        'min_bound' => 50.00,
        'max_bound' => 90.00, 
        'cost' => 2.95
    ],
    [
        'min_bound' => 0.00,
        'max_bound' => 50.00,
        'cost' => 4.95
    ],
];

// Initializing special offers
$special_offers = [
    'R01' => [
        'type' => 'buy_one_get_second_half_price',
        'value' => 0.5,
    ],
];

// Defining class Basket
class Basket
{
    private $products;
    private $delivery_types;
    private $special_offers;
    private $items = [];

    public function __construct(array $products, array $delivery_types, array $special_offers)
    {
        $this->products = $products;
        $this->delivery_types = $delivery_types;
        $this->special_offers = $special_offers;
    }

    public function add(string $product_code)
    {
        if (!isset($this->products[$product_code])) {
            throw new Exception("Product code '{$product_code}' does not exist!");
        }
        $this->items[] = $product_code;
    }

    public function total(): float
    {
        $subtotal = 0;
        $discount = 0;
        $cart_items = array_count_values($this->items);

        // Calculate subtotal and special offers
        foreach ($cart_items as $product_code => $count) {
            $price = $this->products[$product_code]['price'];
            $subtotal += $price * $count;

            if (isset($this->special_offers[$product_code])) {
                $offer = $this->special_offers[$product_code];
                $pairs = intdiv($count, 2);
                $discount += $pairs * $price * $offer['value'];
            }
        }

        $total_after_special_offers = $subtotal - $discount;
        $delivery_cost = $this->calculateDeliveryCost($total_after_special_offers);

        $final_total = $total_after_special_offers + $delivery_cost;

        return floor($final_total * 100) / 100;
    }

    private function calculateDeliveryCost(float $order_total): float
    {
        foreach ($this->delivery_types as $bound) {
            if ($order_total >= $bound['min_bound'] && $order_total < $bound['max_bound']) {
                return $bound['cost'];
            }
        }
        return 0.00;
    }
}

// Tests

// Test Case 1: B01, G01
$basket1 = new Basket($products, $delivery_types, $special_offers);
$basket1->add('B01');
$basket1->add('G01');
$total1 = $basket1->total();
echo "Basket (B01, G01) Total: $" . sprintf("%.2f", $total1) . " (Expected: $37.85)<br>";
echo "Match: " . ($total1 == 37.85 ? "YES" : "NO") . "<br><br>";

// Test Case 2: R01, R01
$basket2 = new Basket($products, $delivery_types, $special_offers);
$basket2->add('R01');
$basket2->add('R01');
$total2 = $basket2->total();
echo "Basket (R01, R01) Total: $" . sprintf("%.2f", $total2) . " (Expected: $54.37)<br>";
echo "Match: " . ($total2 == 54.37 ? "YES" : "NO") . "<br><br>";

// Test Case 3: R01, G01
$basket3 = new Basket($products, $delivery_types, $special_offers);
$basket3->add('R01');
$basket3->add('G01');
$total3 = $basket3->total();
echo "Basket (R01, G01) Total: $" . sprintf("%.2f", $total3) . " (Expected: $60.85)<br>";
echo "Match: " . ($total3 == 60.85 ? "YES" : "NO") . "<br><br>";

// Test Case 4: B01, B01, R01, R01, R01
$basket4 = new Basket($products, $delivery_types, $special_offers);
$basket4->add('B01');
$basket4->add('B01');
$basket4->add('R01');
$basket4->add('R01');
$basket4->add('R01');
$total4 = $basket4->total();
echo "Basket (B01, B01, R01, R01, R01) Total: $" . sprintf("%.2f", $total4) . " (Expected: $98.27)<br>";
echo "Match: " . ($total4 == 98.27 ? "YES" : "NO") . "<br><br>";

?>