<?php
header('Content-Type: application/json');
require_once '../includes/config.php';
require_once '../includes/db.php';
require_once '../includes/functions.php';

$input = json_decode(file_get_contents('php://input'), true);
$action = $input['action'] ?? '';
$productId = $input['product_id'] ?? 0;
$quantity = $input['quantity'] ?? 1;

$response = ['success' => false, 'message' => 'Invalid action'];

switch ($action) {
    case 'add':
        if (addToCart($productId, $quantity)) {
            $response = [
                'success' => true,
                'message' => 'Product added to cart',
                'cart_count' => getCartItemCount()
            ];
        } else {
            $response = ['success' => false, 'message' => 'Failed to add product'];
        }
        break;

    case 'remove':
        if (removeFromCart($productId)) {
            $response = [
                'success' => true,
                'message' => 'Product removed from cart',
                'cart_count' => getCartItemCount()
            ];
        } else {
            $response = ['success' => false, 'message' => 'Failed to remove product'];
        }
        break;

    case 'update':
        if (updateCartQuantity($productId, $quantity)) {
            $response = [
                'success' => true,
                'message' => 'Cart updated',
                'cart_count' => getCartItemCount()
            ];
        } else {
            $response = ['success' => false, 'message' => 'Failed to update cart'];
        }
        break;

    case 'get':
        $response = [
            'success' => true,
            'cart' => getCart(),
            'cart_count' => getCartItemCount(),
            'total' => getCartTotal()
        ];
        break;

    case 'clear':
        clearCart();
        $response = [
            'success' => true,
            'message' => 'Cart cleared',
            'cart_count' => 0
        ];
        break;
}

echo json_encode($response);
?>
