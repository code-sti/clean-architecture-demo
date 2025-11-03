<?php

namespace App\Services;

use App\Interfaces\ProductRepositoryInterface;


class ProductService
{
    /**
     * Create a new class instance.
     */
    public function __construct(private ProductRepositoryInterface $productRepository)
    {
        //
    }

    public function getAllProducts()
    {
        return $this->productRepository->all();
    }

    public function createProduct($data)
    {
        return $this->productRepository->create($data);
    }

    public function getProductById($id)
    {
        return $this->productRepository->find($id);
    }

    public function updateProduct($id, $data)
    {
        return $this->productRepository->update($id, $data);
    }

    public function deleteProduct($id)
    {
        return $this->productRepository->delete($id);
    }
}
