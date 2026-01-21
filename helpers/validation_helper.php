<?php
/**
 * File: helpers/validation_helper.php
 * Helper untuk validasi input
 */

/**
 * Validasi email
 */
function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

/**
 * Validasi nomor telepon (10-15 digit)
 */
function validatePhone($phone) {
    $cleanPhone = preg_replace('/[^0-9]/', '', $phone);
    return preg_match('/^[0-9]{10,15}$/', $cleanPhone);
}

/**
 * Validasi NIK (16 digit)
 */
function validateNIK($nik) {
    return preg_match('/^[0-9]{16}$/', $nik);
}

/**
 * Validasi username (3-20 karakter, alfanumerik dan underscore)
 */
function validateUsername($username) {
    return preg_match('/^[a-zA-Z0-9_]{3,20}$/', $username);
}

/**
 * Validasi password (minimal 6 karakter)
 */
function validatePassword($password) {
    return strlen($password) >= 6;
}

/**
 * Validasi harga (harus positif)
 */
function validatePrice($price) {
    return is_numeric($price) && $price > 0;
}

/**
 * Validasi stok (harus >= 0)
 */
function validateStock($stock) {
    return is_numeric($stock) && $stock >= 0;
}

/**
 * Cek string kosong atau null
 */
function isEmpty($str) {
    return empty(trim($str));
}

/**
 * Cek string tidak kosong
 */
function isNotEmpty($str) {
    return !isEmpty($str);
}

/**
 * Validasi panjang string
 */
function validateLength($str, $min, $max) {
    $length = strlen(trim($str));
    return $length >= $min && $length <= $max;
}

/**
 * Sanitize string (hapus HTML tags dan whitespace)
 */
function sanitizeString($input) {
    return trim(strip_tags($input));
}

/**
 * Sanitize untuk output HTML (prevent XSS)
 */
function escapeHtml($string) {
    return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
}

/**
 * Validasi file upload image
 */
function validateImageUpload($file) {
    $errors = [];
    
    // Cek error upload
    if ($file['error'] !== UPLOAD_ERR_OK) {
        $errors[] = 'Error saat upload file';
        return ['valid' => false, 'errors' => $errors];
    }
    
    // Cek ukuran file (max 5MB)
    if ($file['size'] > MAX_FILE_SIZE) {
        $errors[] = 'Ukuran file maksimal 5MB';
    }
    
    // Cek ekstensi file
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, ALLOWED_IMAGE_EXT)) {
        $errors[] = 'Format file harus: ' . implode(', ', ALLOWED_IMAGE_EXT);
    }
    
    // Cek tipe MIME
    $allowedMimes = ['image/jpeg', 'image/png', 'image/gif'];
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mimeType = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);
    
    if (!in_array($mimeType, $allowedMimes)) {
        $errors[] = 'File harus berupa gambar';
    }
    
    if (count($errors) > 0) {
        return ['valid' => false, 'errors' => $errors];
    }
    
    return ['valid' => true, 'extension' => $ext];
}

/**
 * Validasi multiple inputs sekaligus
 * 
 * @param array $data Data yang akan divalidasi
 * @param array $rules Rules validasi
 * @return array ['valid' => bool, 'errors' => array]
 * 
 * Contoh penggunaan:
 * $result = validateInputs($_POST, [
 *     'username' => ['required', 'username'],
 *     'email' => ['required', 'email'],
 *     'password' => ['required', 'password']
 * ]);
 */
function validateInputs($data, $rules) {
    $errors = [];
    
    foreach ($rules as $field => $fieldRules) {
        $value = $data[$field] ?? '';
        
        foreach ($fieldRules as $rule) {
            switch ($rule) {
                case 'required':
                    if (isEmpty($value)) {
                        $errors[$field][] = ucfirst($field) . ' wajib diisi';
                    }
                    break;
                    
                case 'email':
                    if (isNotEmpty($value) && !validateEmail($value)) {
                        $errors[$field][] = 'Format email tidak valid';
                    }
                    break;
                    
                case 'phone':
                    if (isNotEmpty($value) && !validatePhone($value)) {
                        $errors[$field][] = 'Format nomor telepon tidak valid';
                    }
                    break;
                    
                case 'nik':
                    if (isNotEmpty($value) && !validateNIK($value)) {
                        $errors[$field][] = 'NIK harus 16 digit';
                    }
                    break;
                    
                case 'username':
                    if (isNotEmpty($value) && !validateUsername($value)) {
                        $errors[$field][] = 'Username 3-20 karakter, alfanumerik dan underscore';
                    }
                    break;
                    
                case 'password':
                    if (isNotEmpty($value) && !validatePassword($value)) {
                        $errors[$field][] = 'Password minimal 6 karakter';
                    }
                    break;
                    
                case 'price':
                    if (isNotEmpty($value) && !validatePrice($value)) {
                        $errors[$field][] = 'Harga harus berupa angka positif';
                    }
                    break;
                    
                case 'stock':
                    if (isNotEmpty($value) && !validateStock($value)) {
                        $errors[$field][] = 'Stok harus berupa angka >= 0';
                    }
                    break;
            }
        }
    }
    
    return [
        'valid' => count($errors) === 0,
        'errors' => $errors
    ];
}
?>