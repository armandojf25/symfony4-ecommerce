<?php
namespace App\Controller;

use App\Repository\ProductRepository;
use Doctrine\ORM\EntityManagerInterface;
use App\Entity\Category;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class ProductController extends AbstractController
{
    /** @Route("/", name="home") */
    public function index(ProductRepository $repo, EntityManagerInterface $em): Response
    {
        return $this->render('product/index.html.twig', [
            'products' => $repo->findActive(),
            'categories' => $em->getRepository(Category::class)->findAll(),
        ]);
    }

    /** @Route("/product/{id}", name="product_show") */
    public function show(int $id, ProductRepository $repo): Response
    {
        $product = $repo->find($id);
        if (!$product) { throw $this->createNotFoundException(); }
        return $this->render('product/show.html.twig', ['product' => $product]);
    }

    /** @Route("/category/{id}", name="category_show") */
    public function category(int $id, ProductRepository $repo, EntityManagerInterface $em): Response
    {
        $category = $em->getRepository(Category::class)->find($id);
        if (!$category) { throw $this->createNotFoundException(); }
        return $this->render('product/category.html.twig', [
            'category' => $category,
            'products' => $repo->findByCategory($id),
        ]);
    }

    /** @Route("/search", name="search") */
    public function search(Request $request, ProductRepository $repo): Response
    {
        $q = $request->query->get('q', '');
        return $this->render('product/search.html.twig', [
            'products' => $repo->search($q),
            'query' => $q,
        ]);
    }
}
