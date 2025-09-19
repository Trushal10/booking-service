<?php

namespace App\Helper;

use App\Models\PasswordReset;
use App\Notifications\SendOtpNotification;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\File;

class CommonHelper
{
    public static function makeSlug(string $string): string
    {
        return preg_replace('/\s+/u', '-', trim($string));
    }

    public static function uploadFile(UploadedFile $file, $path, $oldFile = ''): string
    {
        if (! empty($file)) {
            // Remove Old file
            self::removeOldFile("public/$path/$oldFile");

            if (config('app.fileDrive') == 's3') {
                try {
                    // Store file in s3
                    $fileContent = file_get_contents($file->getPathname());
                    $imageName = $file->hashName();
                    Storage::disk('s3')->put("public/$path/$imageName", $fileContent);

                    return $imageName;
                } catch (\Exception $e) {
                    Log::info($e->getMessage());
                }
            } else {
                $path = $file->store('public/'.$path);
                $parts = explode('/', $path);

                return end($parts);
            }

        }

        return '';
    }

    public static function removeOldFile($oldFile): void
    {
        // Remove Old file
        if (! empty($oldFile)) {
            if (config('app.fileDrive') == 's3') {
                try {
                    Storage::disk('s3')->delete($oldFile);
                } catch (\Exception $e) {
                    Log::info('File Delelte s3: '.$oldFile);
                }
            } else {
                Storage::delete($oldFile);
            }
        }
    }

    public static function getFileValidationRule(string $key, $types, $size = (1 * 500)): array
    {
        if (request()->hasFile($key)) {
            return [File::types($types)->max($size)];
        }

        return ['string'];
    }

    public static function sendOtpEmail($email = '', $name = '', $token = '')
    {
        $token = ! empty($token) ? $token : Str::random(50);
        $data = [
            'email' => $email,
            'otp' => rand(100000, 999999),
            'token' => $token,
        ];
        PasswordReset::query()->updateOrCreate(
            ['email' => $email],
            $data,
        );
        $data['name'] = $name;
        Notification::route('mail', [
            $email => $name,
        ])->notify(new SendOtpNotification($data));

        return $token;
    }
}
