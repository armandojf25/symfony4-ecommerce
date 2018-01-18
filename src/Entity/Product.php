<?php
namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

/** @ORM\Entity(repositoryClass="App\Repository\ProductRepository") */
class Product
{
    /** @ORM\Id @ORM\GeneratedValue @ORM\Column(type="integer") */
    private $id;

    /** @ORM\Column(type="string", length=255) @Assert\NotBlank */
    private $name;

    /** @ORM\Column(type="text", nullable=true) */
    private $description;

    /** @ORM\Column(type="decimal", precision=10, scale=2) @Assert\Positive */
    private $price;

    /** @ORM\Column(type="string", length=255, nullable=true) */
    private $image;

    /** @ORM\Column(type="integer") */
    private $stock = 0;

    /** @ORM\ManyToOne(targetEntity="Category", inversedBy="products") */
    private $category;

    /** @ORM\Column(type="boolean") */
    private $active = true;

    /** @ORM\Column(type="datetime") */
    private $createdAt;

    public function __construct() { $this->createdAt = new \DateTime(); }

    public function getId(): ?int { return $this->id; }
    public function getName(): ?string { return $this->name; }
    public function setName(string $n): self { $this->name = $n; return $this; }
    public function getDescription(): ?string { return $this->description; }
    public function setDescription(?string $d): self { $this->description = $d; return $this; }
    public function getPrice(): ?string { return $this->price; }
    public function setPrice(string $p): self { $this->price = $p; return $this; }
    public function getImage(): ?string { return $this->image; }
    public function setImage(?string $i): self { $this->image = $i; return $this; }
    public function getStock(): int { return $this->stock; }
    public function setStock(int $s): self { $this->stock = $s; return $this; }
    public function getCategory(): ?Category { return $this->category; }
    public function setCategory(?Category $c): self { $this->category = $c; return $this; }
    public function isActive(): bool { return $this->active; }
    public function setActive(bool $a): self { $this->active = $a; return $this; }
    public function getCreatedAt(): \DateTime { return $this->createdAt; }
}
