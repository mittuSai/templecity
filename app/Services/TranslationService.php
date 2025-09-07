<?php
namespace App\Services;
use Illuminate\Support\Facades\Cache;

class TranslationService
{
    public static function translate($text, $targetLang = 'en')
    {
        $cacheKey = 'translate_' . md5($text . $targetLang);
        return Cache::remember($cacheKey, 86400, function () use ($text, $targetLang) {
            $encodedText = urlencode($text);
            $url = "https://translate.googleapis.com/translate_a/single?client=gtx&sl=en&tl={$targetLang}&dt=t&q={$encodedText}";

            $response = file_get_contents($url);
            if ($response) {
                $responseArray = json_decode($response, true);
                return $responseArray[0][0][0] ?? $text;
            }
            return $text; 
        });
    }
}
