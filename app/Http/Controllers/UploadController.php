<?php
namespace App\Http\Controllers;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Intervention\Image\Drivers\Gd\Driver as GdDriver;
use Intervention\Image\Drivers\Imagick\Driver as ImagickDriver;
use Intervention\Image\ImageManager;
use Intervention\Image\Interfaces\ImageInterface;

class UploadController extends Controller
{
    private const MAX_IMAGE_DIMENSION = 1920;
    private const DEFAULT_IMAGE_QUALITY = 82;

    // Upload a single image
    public static function uploadImage(Request $request, $name = "image")
    {
        $request->validate([
            $name => 'required|image|max:10240|mimes:jpg,jpeg,png,bmp,gif,svg,webp',
        ]);

        $imageFile = $request->file($name);

        return self::storeOptimizedImage($imageFile);
    }
    public static function uploadMedia(Request $request, $name = "image")
    {
        $request->validate([
            $name => 'required|file|max:51200|mimes:jpg,jpeg,png,bmp,gif,svg,webp,mp4,mov,avi,mpeg,webm',
        ]);

        $imageFile = $request->file($name);
        $fileName = (string) Str::uuid() . '.' . $imageFile->extension();

        // Store the image in 'uploads' folder inside 'public' disk
        $imagePath = $imageFile->storeAs('uploads', $fileName, 'public');

        // Return the public URL
        return Storage::disk('public')->url($imagePath);
    }

    // Upload multiple images
    public function upload(Request $request)
    {
        $uploadedImages = [];

        if ($request->hasFile('file')) {
            $files = $request->file('file');
            $files = is_array($files) ? $files : [$files];

            foreach ($files as $file) {
                if ($file instanceof UploadedFile) {
                    $uploadedImages[] = self::storeOptimizedImage($file);
                }
            }
        }

        return response()->json([
            'success' => true,
            'images' => $uploadedImages
        ]);
    }

    protected static function storeOptimizedImage(UploadedFile $imageFile, string $directory = 'uploads'): string
    {
        $extension = strtolower($imageFile->getClientOriginalExtension() ?: $imageFile->extension());

        if (!self::isOptimizableExtension($extension)) {
            $fileName = (string) Str::uuid() . '.' . $extension;
            $imagePath = $imageFile->storeAs($directory, $fileName, 'public');

            return Storage::disk('public')->url($imagePath);
        }

        $driver = self::resolveImageDriver();

        if ($driver === null) {
            // Fallback: keep upload working even if GD/Imagick are unavailable.
            $fileName = (string) Str::uuid() . '.' . $extension;
            $imagePath = $imageFile->storeAs($directory, $fileName, 'public');

            return Storage::disk('public')->url($imagePath);
        }

        $manager = new ImageManager($driver);
        $image = $manager->read($imageFile->getPathname());
        $image = $image->orient();
        $image = $image->scaleDown(self::MAX_IMAGE_DIMENSION, self::MAX_IMAGE_DIMENSION);

        [$encodedImage, $finalExtension] = self::encodeImage($image, $extension);

        $fileName = (string) Str::uuid() . '.' . $finalExtension;
        $imagePath = $directory . '/' . $fileName;

        Storage::disk('public')->put($imagePath, (string) $encodedImage);

        return Storage::disk('public')->url($imagePath);
    }

    protected static function isOptimizableExtension(string $extension): bool
    {
        return in_array($extension, ['jpg', 'jpeg', 'png', 'bmp', 'webp'], true);
    }

    protected static function encodeImage(ImageInterface $image, string $extension): array
    {
        return match ($extension) {
            'jpg', 'jpeg' => [$image->toJpeg(quality: self::DEFAULT_IMAGE_QUALITY, progressive: true, strip: true), 'jpg'],
            'png', 'bmp' => [$image->toWebp(quality: self::DEFAULT_IMAGE_QUALITY, strip: true), 'webp'],
            'webp' => [$image->toWebp(quality: self::DEFAULT_IMAGE_QUALITY, strip: true), 'webp'],
            default => [$image->toJpeg(quality: self::DEFAULT_IMAGE_QUALITY, progressive: true, strip: true), 'jpg'],
        };
    }

    protected static function resolveImageDriver(): GdDriver|ImagickDriver|null
    {
        if (extension_loaded('gd')) {
            return new GdDriver();
        }

        if (extension_loaded('imagick')) {
            return new ImagickDriver();
        }

        return null;
    }
}
