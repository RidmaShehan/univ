<?php
/**
 * File Upload Service
 * 
 * Handles secure file uploads with validation
 */

namespace App\Services;

class FileUpload
{
    private $allowedTypes = [];
    private $maxSize;
    private $uploadPath;

    public function __construct($uploadPath = null, $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'], $maxSize = null)
    {
        $this->uploadPath = $uploadPath ?? UPLOADS_PATH;
        $this->allowedTypes = $allowedTypes;
        $this->maxSize = $maxSize ?? MAX_UPLOAD_SIZE;

        // Create upload directory if it doesn't exist
        if (!is_dir($this->uploadPath)) {
            mkdir($this->uploadPath, 0755, true);
        }
    }

    /**
     * Upload file
     */
    public function upload($file, $prefix = '')
    {
        if (!isset($file['error']) || is_array($file['error'])) {
            throw new \Exception('Invalid file upload parameters.');
        }

        // Check for upload errors
        switch ($file['error']) {
            case UPLOAD_ERR_OK:
                break;
            case UPLOAD_ERR_NO_FILE:
                throw new \Exception('No file uploaded.');
            case UPLOAD_ERR_INI_SIZE:
            case UPLOAD_ERR_FORM_SIZE:
                throw new \Exception('File size exceeds limit.');
            default:
                throw new \Exception('Unknown upload error.');
        }

        // Check file size
        if ($file['size'] > $this->maxSize) {
            throw new \Exception('File size exceeds maximum allowed size.');
        }

        // Check MIME type
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mimeType = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);

        if (!in_array($mimeType, $this->allowedTypes)) {
            throw new \Exception('File type not allowed.');
        }

        // Generate unique filename
        $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
        $filename = ($prefix ? $prefix . '_' : '') . uniqid() . '_' . time() . '.' . $extension;
        $destination = $this->uploadPath . '/' . $filename;

        // Move uploaded file
        if (!move_uploaded_file($file['tmp_name'], $destination)) {
            throw new \Exception('Failed to move uploaded file.');
        }

        return $filename;
    }

    /**
     * Delete file
     */
    public function delete($filename)
    {
        $filepath = $this->uploadPath . '/' . $filename;
        if (file_exists($filepath)) {
            return unlink($filepath);
        }
        return false;
    }

    /**
     * Get file URL
     */
    public function getUrl($filename)
    {
        return UPLOADS_URL . '/' . $filename;
    }
}

