<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Config;
use App\Models\SystemSetting;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        $settings = \Illuminate\Support\Facades\Schema::hasTable('system_settings')
            ? SystemSetting::query()->first()
            : null;
        $defaultLocale = $settings?->language ?? 'id';
        $locale = session('locale', $defaultLocale);
        if (!in_array($locale, ['id', 'en'], true)) $locale = 'en';
        App::setLocale($locale);

        $timezone = $settings?->timezone ?? 'Asia/Jakarta';
        Config::set('app.timezone', $timezone);
        date_default_timezone_set($timezone);

        $response = $next($request);
        $contentType = (string) $response->headers->get('Content-Type', '');
        if (str_contains($contentType, 'text/html')) {
            $targetLanguage = session('translation_language', 'id');
            $supported = 'af,am,ar,az,be,bg,bn,bs,ca,ceb,co,cs,cy,da,de,el,en,eo,es,et,eu,fa,fi,fr,fy,ga,gd,gl,gu,ha,haw,he,hi,hmn,hr,ht,hu,hy,id,ig,is,it,ja,jw,ka,kk,km,kn,ko,ku,ky,la,lb,lo,lt,lv,mg,mi,mk,ml,mn,mr,ms,my,ne,nl,no,ny,pa,pl,ps,pt,ro,ru,rw,sd,si,sk,sl,sm,sn,so,sq,sr,st,su,sv,sw,ta,te,tg,th,tl,tr,uk,ur,uz,vi,xh,yi,yo,zh-CN,zh-TW,zu';
            $script = <<<HTML
<div id="google_translate_element" style="position:absolute;left:-9999px;top:-9999px"></div>
<script>
(function(){
  var target = '{$targetLanguage}';
  window.googleTranslateElementInit = function() {
    new google.translate.TranslateElement({pageLanguage:'id', includedLanguages:'{$supported}', autoDisplay:false}, 'google_translate_element');
    var tries = 0;
    var timer = setInterval(function(){
      var combo = document.querySelector('.goog-te-combo');
      if (combo) {
        clearInterval(timer);
        if (target && target !== 'id') { combo.value = target; combo.dispatchEvent(new Event('change')); }
      }
      if (++tries > 40) clearInterval(timer);
    }, 250);
  };
  var script = document.createElement('script');
  script.src = 'https://translate.google.com/translate_a/element.js?cb=googleTranslateElementInit';
  script.async = true; document.head.appendChild(script);
})();
</script>
HTML;
            $html = $response->getContent();
            if (is_string($html) && stripos($html, '</body>') !== false) {
                $response->setContent(str_ireplace('</body>', $script . '</body>', $html));
            }
        }
        return $response;
    }
}
