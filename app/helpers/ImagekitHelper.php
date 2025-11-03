<?php

namespace App\Helpers;

use ImageKit\ImageKit;

class ImageKitHelper
{
    public static function uploadImage($file, $folder='default'){
        if(!$file){
            return null;
        }

        $imagekit = new ImageKit(
            publicKey: env('IMAGEKIT_PUBLIC_KEY'),
            privateKey: env('IMAGEKIT_PRIVATE_KEY'),
            urlEndpoint: env('IMAGEKIT_URL_ENDPOINT')
        );

         $fileData = [
            'file' => base64_encode(file_get_contents($file->getRealPath())),
            'fileName' => uniqid() . '.' . $file->getClientOriginalExtension(),
            'folder' => $folder,
        ];

        $upload = $imagekit->upload($fileData);

        if (isset($upload->result->url) && isset($upload->result->fileId)) {
            return [
                'url' => $upload->result->url,
                'fileId' => $upload->result->fileId,
            ];
        }

        \Log::error('ImageKit upload failed: ' . json_encode($upload->error ?? 'Unknown error'));
        return null;
    }

    public static function deleteImage($fileId)
    {
        if (!$fileId) {
            return null;
        }

        $imagekit = new ImageKit(
            publicKey: env('IMAGEKIT_PUBLIC_KEY'),
            privateKey: env('IMAGEKIT_PRIVATE_KEY'),
            urlEndpoint: env('IMAGEKIT_URL_ENDPOINT')
        );

        try {
            // Use the SDK's delete method. The PHP SDK exposes deleteFile for deleting by fileId.
            $response = $imagekit->deleteFile($fileId);

            // If the SDK returns a result or response object, return it for callers to inspect.
            return $response ?? null;
        } catch (\Throwable $e) {
            \Log::error('ImageKit delete failed: ' . $e->getMessage());
            return null;
        }
    }
}