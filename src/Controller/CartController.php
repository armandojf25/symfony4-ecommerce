<?php
namespace App\Controller;

use App\Service\CartService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class CartController extends AbstractController
{
    /** @Route("/cart", name="cart") */
    public function index(CartService $cart): Response
    {
        return $this->render('cart/index.html.twig', [
            'items' => $cart->getCartWithProducts(),
            'total' => $cart->getTotal(),
        ]);
    }

    /** @Route("/cart/add/{id}", name="cart_add", methods={"POST"}) */
    public function add(int $id, CartService $cart): Response
    {
        $cart->add($id);
        $this->addFlash('success', 'Product added to cart!');
        return $this->redirectToRoute('cart');
    }

    /** @Route("/cart/remove/{id}", name="cart_remove", methods={"POST"}) */
    public function remove(int $id, CartService $cart): Response
    {
        $cart->remove($id);
        return $this->redirectToRoute('cart');
    }
}
