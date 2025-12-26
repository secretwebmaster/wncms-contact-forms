<?php

namespace Secretwebmaster\WncmsContactForms\Http\Controllers\Frontend;

use Illuminate\Routing\Controller;
use Illuminate\Support\Str;
use Illuminate\Http\Request;

class ContactFormCaptchaController extends Controller
{
    public function image(Request $request)
    {
        $code = strtoupper(Str::random(4));

        session([
            'wncms_contact_form_captcha' => $code,
        ]);

        $width = 100;
        $height = 32;

        $image = imagecreatetruecolor($width, $height);

        $bg = imagecolorallocate($image, 255, 255, 255);
        $text = imagecolorallocate($image, 0, 0, 0);

        imagefilledrectangle($image, 0, 0, $width, $height, $bg);
        imagestring($image, 5, 18, 8, $code, $text);

        ob_start();
        imagepng($image);
        imagedestroy($image);
        $content = ob_get_clean();

        return response($content, 200)
            ->header('Content-Type', 'image/png')
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0')
            ->header('Pragma', 'no-cache');
    }
}
