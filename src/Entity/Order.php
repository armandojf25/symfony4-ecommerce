<?php
namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;

/** @ORM\Entity @ORM\Table(name="orders") */
class Order
{
    /** @ORM\Id @ORM\GeneratedValue @ORM\Column(type="integer") */
    private $id;

    /** @ORM\Column(type="string", length=100) */
    private $customerName;

    /** @ORM\Column(type="string", length=255) */
    private $customerEmail;

    /** @ORM\Column(type="string", length=20) */
    private $status = 'pending';

    /** @ORM\Column(type="decimal", precision=10, scale=2) */
    private $total;

    /** @ORM\Column(type="string", length=255, nullable=true) */
    private $stripeChargeId;

    /** @ORM\OneToMany(targetEntity="OrderItem", mappedBy="order", cascade={"persist","remove"}) */
    private $items;

    /** @ORM\Column(type="datetime") */
    private $createdAt;

    public function __construct() { $this->items = new ArrayCollection(); $this->createdAt = new \DateTime(); }

    public function getId(): ?int { return $this->id; }
    public function getCustomerName(): ?string { return $this->customerName; }
    public function setCustomerName(string $n): self { $this->customerName = $n; return $this; }
    public function getCustomerEmail(): ?string { return $this->customerEmail; }
    public function setCustomerEmail(string $e): self { $this->customerEmail = $e; return $this; }
    public function getStatus(): string { return $this->status; }
    public function setStatus(string $s): self { $this->status = $s; return $this; }
    public function getTotal(): ?string { return $this->total; }
    public function setTotal(string $t): self { $this->total = $t; return $this; }
    public function getStripeChargeId(): ?string { return $this->stripeChargeId; }
    public function setStripeChargeId(?string $s): self { $this->stripeChargeId = $s; return $this; }
    public function getItems(): Collection { return $this->items; }
    public function addItem(OrderItem $i): self { $this->items->add($i); $i->setOrder($this); return $this; }
    public function getCreatedAt(): \DateTime { return $this->createdAt; }
}
