<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ProductController extends Controller
{
    private const PRODUCTS = [
        ['id' => 1, 'name' => 'Laptop', 'description' => 'Gaming laptop', 'price' => 1200],
        ['id' => 2, 'name' => 'Mouse', 'description' => 'Wireless mouse', 'price' => 25],
        ['id' => 3, 'name' => 'Keyboard', 'description' => 'Mechanical keyboard', 'price' => 80],
    ];

    // READ: усі товари
    public function getProducts()
    {
        return response()->json(['data' => self::PRODUCTS], Response::HTTP_OK);
    }

    // READ: один товар
    public function getProductItem(string $id)
    {
        $product = $this->getProductItemById(self::PRODUCTS, $id);

        if (!$product) {
            return response()->json(
                ['data' => ['error' => 'Not found product by id ' . $id]],
                Response::HTTP_NOT_FOUND
            );
        }

        return response()->json(['data' => $product], Response::HTTP_OK);
    }

    // CREATE
    public function createProduct(Request $request)
    {
        $newProductData = [
            'id' => random_int(1, 100),
            'name' => $request->input('name'),
            'description' => $request->input('description'),
            'price' => $request->input('price'),
        ];

        // TODO insert to db

        return response()->json(['data' => $newProductData], Response::HTTP_CREATED);
    }

    // UPDATE
    public function updateProduct(string $id, Request $request)
    {
        $product = $this->getProductItemById(self::PRODUCTS, $id);

        if (!$product) {
            return response()->json(
                ['data' => ['error' => 'Not found product by id ' . $id]],
                Response::HTTP_NOT_FOUND
            );
        }

        $updatedProduct = array_merge($product, $request->all(), ['id' => $product['id']]);

        // TODO update in db

        return response()->json(['data' => $updatedProduct], Response::HTTP_OK);
    }

    // DELETE
    public function deleteProduct(string $id)
    {
        $product = $this->getProductItemById(self::PRODUCTS, $id);

        if (!$product) {
            return response()->json(
                ['data' => ['error' => 'Not found product by id ' . $id]],
                Response::HTTP_NOT_FOUND
            );
        }

        // TODO delete from db

        return response()->json(['data' => ['message' => 'Product ' . $id . ' deleted']], Response::HTTP_OK);
    }

    private function getProductItemById(array $products, string $id): ?array
    {
        foreach ($products as $product) {
            if ((string) $product['id'] === $id) {
                return $product;
            }
        }

        return null;
    }
}