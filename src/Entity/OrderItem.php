<?php
namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;

/** @ORM\Entity */
class OrderItem
{
    /** @ORM\Id @ORM\GeneratedValue @ORM\Column(type="integer") */
    private $id;

    /** @ORM\ManyToOne(targetEntity="Order", inversedBy="items") @ORM\JoinColumn(nullable=false) */
    private $order;

    /** @ORM\ManyToOne(targetEntity="Product") @ORM\JoinColumn(nullable=false) */
    private $product;

    /** @ORM\Column(type="integer") */
    private $quantity;

    /** @ORM\Column(type="decimal", precision=10, scale=2) */
    private $price;

    public function getId(): ?int { return $this->id; }
    public function getOrder(): ?Order { return $this->order; }
    public function setOrder(Order $o): self { $this->order = $o; return $this; }
    public function getProduct(): ?Product { return $this->product; }
    public function setProduct(Product $p): self { $this->product = $p; return $this; }
    public function getQuantity(): int { return $this->quantity; }
    public function setQuantity(int $q): self { $this->quantity = $q; return $this; }
    public function getPrice(): string { return $this->price; }
    public function setPrice(string $p): self { $this->price = $p; return $this; }
    public function getTotal(): float { return $this->price * $this->quantity; }
}
