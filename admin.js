<?php
/**
 * Wingenics Pharmaceuticals LLP - Data Access Helper Layer
 * Encapsulates JSON data operations (Future-proof for MySQL migration)
 */

define('PRODUCTS_JSON_FILE', __DIR__ . '/products.json');

/**
 * Fetch all products
 * @return array
 */
function get_all_products() {
    if (!file_exists(PRODUCTS_JSON_FILE)) {
        return [];
    }
    $json = file_get_contents(PRODUCTS_JSON_FILE);
    $data = json_decode($json, true);
    return is_array($data) ? $data : [];
}

/**
 * Fetch single product by ID
 * @param string $id
 * @return array|null
 */
function get_product_by_id($id) {
    $products = get_all_products();
    foreach ($products as $p) {
        if (isset($p['id']) && $p['id'] === $id) {
            return $p;
        }
    }
    return null;
}

/**
 * Save (Insert or Update) a Product
 * @param array $input
 * @param array|null $file
 * @return array ['success' => bool, 'message' => string, 'id' => string]
 */
function save_product($input, $file = null) {
    $products = get_all_products();
    $id = isset($input['id']) && !empty($input['id']) ? trim($input['id']) : null;
    $isUpdate = false;
    $existingProduct = null;
    $existingIndex = -1;

    if ($id) {
        foreach ($products as $idx => $p) {
            if ($p['id'] === $id) {
                $isUpdate = true;
                $existingProduct = $p;
                $existingIndex = $idx;
                break;
            }
        }
    } else {
        $id = 'med_' . time() . '_' . rand(100, 999);
    }

    // Image Upload Handling
    $imagePath = $isUpdate && $existingProduct ? $existingProduct['image'] : 'assets/images/paracetamol.png';
    
    if ($file && isset($file['name']) && !empty($file['name']) && $file['error'] === UPLOAD_ERR_OK) {
        $allowedExts = ['jpg', 'jpeg', 'png', 'webp'];
        $fileExt = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $fileSize = $file['size'];

        if (!in_array($fileExt, $allowedExts)) {
            return ['success' => false, 'message' => 'Invalid file format. Only JPG, PNG, and WEBP allowed.'];
        }

        if ($fileSize > 2 * 1024 * 1024) { // 2MB
            return ['success' => false, 'message' => 'File size exceeds 2MB limit.'];
        }

        $uploadsDir = __DIR__ . '/../assets/uploads/';
        if (!is_dir($uploadsDir)) {
            mkdir($uploadsDir, 0755, true);
        }

        $newFileName = $id . '_' . time() . '.' . $fileExt;
        $targetFile = $uploadsDir . $newFileName;

        if (move_uploaded_file($file['tmp_name'], $targetFile)) {
            $imagePath = 'admin/assets/uploads/' . $newFileName;
        } else {
            return ['success' => false, 'message' => 'Failed to save uploaded image. Check folder permissions.'];
        }
    }

    $productData = [
        'id' => $id,
        'name' => isset($input['name']) ? trim($input['name']) : 'New Medicine',
        'company' => isset($input['company']) ? trim($input['company']) : 'Wingenics Pharmaceuticals LLP',
        'category' => isset($input['category']) ? trim($input['category']) : 'General Healthcare',
        'image' => $imagePath,
        'composition' => isset($input['composition']) ? trim($input['composition']) : '',
        'short_desc' => isset($input['short_desc']) ? trim($input['short_desc']) : '',
        'description' => isset($input['description']) ? trim($input['description']) : '',
        'uses' => isset($input['uses']) ? trim($input['uses']) : '',
        'benefits' => isset($input['benefits']) ? trim($input['benefits']) : '',
        'storage' => isset($input['storage']) ? trim($input['storage']) : 'Store in a cool, dry place.',
        'packing' => isset($input['packing']) ? trim($input['packing']) : 'Standard Pack',
        'mrp' => isset($input['mrp']) ? trim($input['mrp']) : '0.00',
        'availability' => isset($input['availability']) ? trim($input['availability']) : 'In Stock',
        'whatsapp' => isset($input['whatsapp']) ? trim($input['whatsapp']) : '919007039744',
        'created_at' => $isUpdate && isset($existingProduct['created_at']) ? $existingProduct['created_at'] : date('Y-m-d')
    ];

    if ($isUpdate && $existingIndex >= 0) {
        $products[$existingIndex] = $productData;
    } else {
        array_unshift($products, $productData); // Insert at top
    }

    if (file_put_contents(PRODUCTS_JSON_FILE, json_encode(array_values($products), JSON_PRETTY_PRINT))) {
        return [
            'success' => true, 
            'message' => $isUpdate ? 'Product updated successfully!' : 'Product added successfully!', 
            'id' => $id
        ];
    }

    return ['success' => false, 'message' => 'Failed to write data to storage.'];
}

/**
 * Delete a product by ID
 * @param string $id
 * @return array ['success' => bool, 'message' => string]
 */
function delete_product($id) {
    $products = get_all_products();
    $filtered = [];
    $found = false;

    foreach ($products as $p) {
        if ($p['id'] === $id) {
            $found = true;
            // Optionally delete uploaded image if it is in uploads folder
            if (isset($p['image']) && strpos($p['image'], 'admin/assets/uploads/') !== false) {
                $filePath = __DIR__ . '/../../' . $p['image'];
                if (file_exists($filePath)) {
                    @unlink($filePath);
                }
            }
            continue;
        }
        $filtered[] = $p;
    }

    if (!$found) {
        return ['success' => false, 'message' => 'Product not found.'];
    }

    if (file_put_contents(PRODUCTS_JSON_FILE, json_encode(array_values($filtered), JSON_PRETTY_PRINT))) {
        return ['success' => true, 'message' => 'Product deleted successfully!'];
    }

    return ['success' => false, 'message' => 'Failed to update database after deletion.'];
}
