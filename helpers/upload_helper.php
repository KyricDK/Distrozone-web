<?php
/**
 * File: helpers/upload_helper.php
 * Helper untuk upload file
 */

/**
 * Upload image file
 * 
 * @param array $file File dari $_FILES
 * @param string $uploadPath Path tujuan upload (UPLOAD_KAOS, UPLOAD_KARYAWAN, dll)
 * @param string $oldFile File lama yang akan dihapus (optional)
 * @return array ['success' => bool, 'filename' => string, 'message' => string]
 */
function uploadImage($file, $uploadPath, $oldFile = null) {
    // Validasi file
    $validation = validateImageUpload($file);
    
    if (!$validation['valid']) {
        return [
            'success' => false,
            'filename' => null,
            'message' => implode(', ', $validation['errors'])
        ];
    }
    
    // Generate unique filename
    $ext = $validation['extension'];
    $filename = uniqid() . '_' . time() . '.' . $ext;
    $destination = $uploadPath . $filename;
    
    // Create upload directory if not exists
    if (!is_dir($uploadPath)) {
        mkdir($uploadPath, 0777, true);
    }
    
    // Move uploaded file
    if (move_uploaded_file($file['tmp_name'], $destination)) {
        // Hapus file lama jika ada
        if ($oldFile && $oldFile !== 'default.jpg' && $oldFile !== 'default_kaos.jpg') {
            $oldFilePath = $uploadPath . $oldFile;
            if (file_exists($oldFilePath)) {
                unlink($oldFilePath);
            }
        }
        
        return [
            'success' => true,
            'filename' => $filename,
            'message' => 'File berhasil diupload'
        ];
    }
    
    return [
        'success' => false,
        'filename' => null,
        'message' => 'Gagal upload file'
    ];
}

/**
 * Delete file
 * 
 * @param string $filename Nama file
 * @param string $uploadPath Path folder file
 * @return bool
 */
function deleteFile($filename, $uploadPath) {
    // Jangan hapus file default
    if ($filename === 'default.jpg' || $filename === 'default_kaos.jpg') {
        return false;
    }
    
    $filePath = $uploadPath . $filename;
    
    if (file_exists($filePath)) {
        return unlink($filePath);
    }
    
    return false;
}

/**
 * Get full URL of uploaded file
 * 
 * @param string $filename Nama file
 * @param string $type Type file ('kaos', 'karyawan', 'bukti_transfer')
 * @return string Full URL
 */
function getFileUrl($filename, $type = 'kaos') {
    if (empty($filename)) {
        $filename = ($type === 'kaos') ? 'default_kaos.jpg' : 'default.jpg';
    }
    
    switch ($type) {
        case 'kaos':
            return UPLOAD_KAOS_URL . $filename;
        case 'karyawan':
            return UPLOAD_KARYAWAN_URL . $filename;
        case 'bukti_transfer':
            return UPLOAD_BUKTI_TRANSFER_URL . $filename;
        default:
            return BASE_URL . 'public/uploads/' . $filename;
    }
}

/**
 * Resize image (optional, untuk optimasi)
 * 
 * @param string $source Path file source
 * @param string $destination Path file destination
 * @param int $maxWidth Maximum width
 * @param int $maxHeight Maximum height
 * @return bool
 */
function resizeImage($source, $destination, $maxWidth = 800, $maxHeight = 800) {
    list($origWidth, $origHeight, $type) = getimagesize($source);
    
    // Calculate new dimensions
    $ratio = min($maxWidth / $origWidth, $maxHeight / $origHeight);
    $newWidth = (int)($origWidth * $ratio);
    $newHeight = (int)($origHeight * $ratio);
    
    // Create new image
    $newImage = imagecreatetruecolor($newWidth, $newHeight);
    
    // Load source image based on type
    switch ($type) {
        case IMAGETYPE_JPEG:
            $srcImage = imagecreatefromjpeg($source);
            break;
        case IMAGETYPE_PNG:
            $srcImage = imagecreatefrompng($source);
            imagealphablending($newImage, false);
            imagesavealpha($newImage, true);
            break;
        case IMAGETYPE_GIF:
            $srcImage = imagecreatefromgif($source);
            break;
        default:
            return false;
    }
    
    // Resize
    imagecopyresampled($newImage, $srcImage, 0, 0, 0, 0, $newWidth, $newHeight, $origWidth, $origHeight);
    
    // Save resized image
    switch ($type) {
        case IMAGETYPE_JPEG:
            imagejpeg($newImage, $destination, 90);
            break;
        case IMAGETYPE_PNG:
            imagepng($newImage, $destination, 9);
            break;
        case IMAGETYPE_GIF:
            imagegif($newImage, $destination);
            break;
    }
    
    // Free memory
    imagedestroy($srcImage);
    imagedestroy($newImage);
    
    return true;
}
?>