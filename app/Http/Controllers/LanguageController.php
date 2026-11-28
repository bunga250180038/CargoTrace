<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;

class LanguageController extends Controller
{
    private array $languages = [
        'id','en','es','fr','de','it','pt','nl','ru','ar','zh-CN','ja','ko',
        'hi','bn','ur','tr','th','vi','ms','tl','sv','da','no','fi','pl',
        'uk','el','he','fa','sw','ta','te','mr','gu','pa','ne','si','km',
        'lo','my','am','ha','yo','zu','af','ro','hu','cs','sk','bg','hr',
        'sr','sl','et','lv','lt','is'
    ];

    public function simpan(Request $request)
    {
        $request->validate([
            'language' => ['required', 'string', 'in:' . implode(',', $this->languages)],
        ]);
        $language = $request->input('language');
        session([
            'locale' => in_array($language, ['id', 'en'], true) ? $language : 'en',
            'translation_language' => $language,
        ]);
        App::setLocale(in_array($language, ['id', 'en'], true) ? $language : 'en');
        return redirect()->back();
    }
}
