<?php
namespace App\Service;

use App\Entity\Product;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Session\SessionInterface;

class CartService
{
    private $session;
    private $em;

    public function __construct(SessionInterface $session, EntityManagerInterface $em)
    {
        $this->session = $session;
        $this->em = $em;
    }

    public function getCart(): array
    {
        return $this->session->get('cart', []);
    }

    public function add(int $productId, int $quantity = 1): void
    {
        $cart = $this->getCart();
        if (isset($cart[$productId])) {
            $cart[$productId] += $quantity;
        } else {
            $cart[$productId] = $quantity;
        }
        $this->session->set('cart', $cart);
    }

    public function remove(int $productId): void
    {
        $cart = $this->getCart();
        unset($cart[$productId]);
        $this->session->set('cart', $cart);
    }

    public function clear(): void
    {
        $this->session->remove('cart');
    }

    public function getCartWithProducts(): array
    {
        $cart = $this->getCart();
        $items = [];
        foreach ($cart as $id => $qty) {
            $product = $this->em->getRepository(Product::class)->find($id);
            if ($product) {
                $items[] = ['product' => $product, 'quantity' => $qty, 'subtotal' => $product->getPrice() * $qty];
            }
        }
        return $items;
    }

    public function getTotal(): float
    {
        $total = 0;
        foreach ($this->getCartWithProducts() as $item) {
            $total += $item['subtotal'];
        }
        return $total;
    }

    public function getCount(): int
    {
        return array_sum($this->getCart());
    }
}
