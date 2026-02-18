<?php
class Cart
{
    private array $cart = [];

    public function __construct()
    {
        $this->initSession();
        $this->loadCart();
    }

    private function initSession(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    private function loadCart(): void
    {
        $this->cart = $_SESSION['cart'] ?? [];
    }

    private function saveCart(): void
    {
        $_SESSION['cart'] = $this->cart;
    }

    public function add(int $productId, int $quantity = 1): array
    {
        if (isset($this->cart[$productId])) {
            $this->cart[$productId] += $quantity;
        } else {
            $this->cart[$productId] = $quantity;
        }

        $this->saveCart();
        return $this->getCartData();
    }

    public function update(int $productId, int $quantity): array
    {
        if ($quantity <= 0) {
            return $this->remove($productId);
        }

        if (isset($this->cart[$productId])) {
            $this->cart[$productId] = $quantity;
            $this->saveCart();
        }

        return $this->getCartData();
    }

    public function remove(int $productId): array
    {
        if (isset($this->cart[$productId])) {
            unset($this->cart[$productId]);
            $this->saveCart();
        }

        return $this->getCartData();
    }

    public function clear(): array
    {
        $this->cart = [];
        $this->saveCart();
        return $this->getCartData();
    }

    public function getCartData(): array
    {
        if (empty($this->cart)) {
            return [
                'items' => [],
                'total' => 0,
                'formatted_total' => $this->formatPrice(0, 'RUB')
            ];
        }

        $db = Database::getInstance();
        $pdo = $db->getConnection();

        $ids = implode(',', array_keys($this->cart));
        $stmt = $pdo->query("SELECT * FROM products WHERE id IN ($ids)");
        $products = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $items = [];
        $total = 0;

        foreach ($products as $product) {
            $quantity = $this->cart[$product['id']];
            $priceRub = $product['price'] / 100;
            $sum = $priceRub * $quantity;

            $items[] = [
                'id' => $product['id'],
                'title' => $product['title'],
                'image_path' => $product['image_path'],
                'price' => $priceRub,
                'currency' => $product['currency'],
                'quantity' => $quantity,
                'sum' => $sum,
                'formatted_price' => $this->formatPrice($product['price'], $product['currency']),
                'formatted_sum' => $this->formatPrice($sum * 100, $product['currency'])
            ];

            $total += $sum;
        }

        return [
            'items' => $items,
            'total' => $total,
            'formatted_total' => $this->formatPrice($total * 100, 'RUB')
        ];
    }

    private function formatPrice($price, $currency = 'RUB'): string
    {
        $rubles = $price / 100;
        $formattedPrice = number_format($rubles, 2, ',', ' ');

        switch ($currency) {
            case 'RUB':
                return $formattedPrice . ' ₽';
            case 'USD':
                return $formattedPrice . ' $';
            case 'EUR':
                return $formattedPrice . ' €';
            default:
                return $formattedPrice . ' ' . $currency;
        }
    }
}