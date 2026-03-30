<?php
class Cart {
    private $products = [];
    
    public function addProduct($name, $price) {
        if (isset($this->products[$name])) {
            $this->products[$name]['quantity']++;
        } else {
            $this->products[$name] = [
                'name' => $name,
                'price' => $price,
                'quantity' => 1
            ];
        }
    }
    
    public function removeProduct($name) {
        if (isset($this->products[$name])) {
            if ($this->products[$name]['quantity'] > 1) {
                $this->products[$name]['quantity']--;
            } else {
                unset($this->products[$name]);
            }
        }
    }
    
    public function applyDiscount($percent) {
        $total = $this->getTotal();
        $discountAmount = $total * ($percent / 100);
        return round($total - $discountAmount, 2);
    }
    
    public function getTotal() {
        $total = 0;
        foreach ($this->products as $product) {
            $total += $product['price'] * $product['quantity'];
        }
        return round($total, 2);
    }
    
    public function getProducts() {
        return $this->products;
    }
}

$cart = new Cart();

$cart->addProduct('Яблоки', 50.99);
$cart->addProduct('Бананы', 80.50);
$cart->addProduct('Яблоки', 50.99);

echo "Общая сумма: " . $cart->getTotal() . " руб.\n";
echo "Сумма со скидкой 10%: " . $cart->applyDiscount(10) . " руб.\n";

$cart->removeProduct('Яблоки');
echo "После удаления одного яблока: " . $cart->getTotal() . " руб.\n";