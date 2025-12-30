<?php

namespace Secretwebmaster\WncmsContactForms\Http\Controllers\Frontend;

use Illuminate\Routing\Controller;
use Illuminate\Http\Request;

class ContactFormCaptchaController extends Controller
{
    public function image(Request $request)
    {
        $type = $request->input(
            'type',
            config('wncms-contact-forms.captcha.type', 'mixed')
        );

        $length = (int) $request->input(
            'length',
            config('wncms-contact-forms.captcha.length', 6)
        );

        if (!in_array($type, ['number', 'letter', 'mixed'], true)) {
            $type = 'mixed';
        }

        $length = max(3, min($length, 8));

        $code = $this->generateCode($type, $length);

        session([
            'wncms_contact_form_captcha' => $code,
        ]);

        /* ==========================
     * 1. Create BASE image
     * ========================== */
        $width = (int) $request->input(
            'width',
            config('wncms-contact-forms.captcha.width', 120)
        );

        $height = (int) $request->input(
            'height',
            config('wncms-contact-forms.captcha.height', 40)
        );

        // safety limits
        $width = max(80, min($width, 300));
        $height = max(30, min($height, 100));

        // base canvas (downscaled for crisp scaling)
        $scale = 1.8;
        $baseWidth = (int) ($width / $scale);
        $baseHeight = (int) ($height / $scale);


        $base = imagecreatetruecolor($baseWidth, $baseHeight);

        $bg = imagecolorallocate($base, 230, 230, 230); // light gray
        $text = imagecolorallocate($base, 0, 0, 0);

        imagefilledrectangle($base, 0, 0, $baseWidth, $baseHeight, $bg);

        $font = 5;
        $textWidth = imagefontwidth($font) * strlen($code);
        $textHeight = imagefontheight($font);

        $x = (int)(($baseWidth - $textWidth) / 2);
        $y = (int)(($baseHeight - $textHeight) / 2);

        imagestring($base, $font, $x, $y, $code, $text);

        /* ==========================
     * 2. Scale up (make text big)
     * ========================== */
        $scale = 1.8;

        $width = (int)($baseWidth * $scale);
        $height = (int)($baseHeight * $scale);

        $image = imagecreatetruecolor($width, $height);

        $bg2 = imagecolorallocate($image, 230, 230, 230);
        imagefilledrectangle($image, 0, 0, $width, $height, $bg2);

        imagecopyresampled(
            $image,
            $base,
            0,
            0,
            0,
            0,
            $width,
            $height,
            $baseWidth,
            $baseHeight
        );

        imagedestroy($base);

        /* ==========================
     * 3. Add colorful noise dots
     * ========================== */
        $dotCount = ($width * $height) / 25;

        for ($i = 0; $i < $dotCount; $i++) {
            $noiseColor = imagecolorallocate(
                $image,
                random_int(0, 255),
                random_int(0, 255),
                random_int(0, 255)
            );

            imagesetpixel(
                $image,
                random_int(0, $width - 1),
                random_int(0, $height - 1),
                $noiseColor
            );
        }

        /* ==========================
     * 4. Output image
     * ========================== */
        ob_start();
        imagepng($image);
        imagedestroy($image);
        $content = ob_get_clean();

        return response($content, 200)
            ->header('Content-Type', 'image/png')
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0')
            ->header('Pragma', 'no-cache');
    }


    protected function generateCode(string $type, int $length): string
    {
        $letters = 'ABCDEFGHJKLMNPQRSTUVWXYZ';
        $numbers = '23456789';

        if ($type === 'number') {
            $pool = $numbers;
        } elseif ($type === 'letter') {
            $pool = $letters;
        } else {
            $pool = $letters . $numbers;
        }

        $code = '';
        $max = strlen($pool) - 1;

        for ($i = 0; $i < $length; $i++) {
            $code .= $pool[random_int(0, $max)];
        }

        return $code;
    }
}
