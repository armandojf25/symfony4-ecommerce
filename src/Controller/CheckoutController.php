<?php
namespace App\Controller;

use App\Entity\Order;
use App\Entity\OrderItem;
use App\Service\CartService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class CheckoutController extends AbstractController
{
    /** @Route("/checkout", name="checkout") */
    public function checkout(Request $request, CartService $cart, EntityManagerInterface $em): Response
    {
        $items = $cart->getCartWithProducts();
        if (empty($items)) {
            return $this->redirectToRoute('cart');
        }

        if ($request->isMethod('POST')) {
            $order = new Order();
            $order->setCustomerName($request->request->get('name'));
            $order->setCustomerEmail($request->request->get('email'));
            $order->setTotal($cart->getTotal());

            foreach ($items as $item) {
                $orderItem = new OrderItem();
                $orderItem->setProduct($item['product']);
                $orderItem->setQuantity($item['quantity']);
                $orderItem->setPrice($item['product']->getPrice());
                $order->addItem($orderItem);
            }

            try {
                \Stripe\Stripe::setApiKey($this->getParameter('stripe_secret_key'));
                $charge = \Stripe\Charge::create([
                    'amount' => (int)($cart->getTotal() * 100),
                    'currency' => 'eur',
                    'source' => $request->request->get('stripeToken'),
                    'description' => 'Order from MyShop',
                ]);
                $order->setStripeChargeId($charge->id);
                $order->setStatus('paid');
            } catch (\Exception $e) {
                $this->addFlash('danger', 'Payment failed: ' . $e->getMessage());
                return $this->redirectToRoute('checkout');
            }

            $em->persist($order);
            $em->flush();
            $cart->clear();

            $this->addFlash('success', 'Order placed successfully!');
            return $this->redirectToRoute('home');
        }

        return $this->render('cart/checkout.html.twig', [
            'items' => $items,
            'total' => $cart->getTotal(),
            'stripe_public_key' => $this->getParameter('stripe_public_key'),
        ]);
    }
}
