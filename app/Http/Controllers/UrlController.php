<?php

namespace App\Http\Controllers;

use App\Models\Url;
use Illuminate\Http\Request;
use Illuminate\Support\Str;


class UrlController extends Controller
{
    public function ShortenURL(Request $request)
    {
        $validated= $request->validate([
            'urlInput' =>'required|url'
        ]);
        //Hashear url
        $urlHash = $this->HashingUrl($validated['urlInput']);
        //Verificar se ja existe no bd
        $urlSlugFetched = $this->ValidateUrlBD($urlHash);
        $domain = request()->getSchemeAndHttpHost();

        if(isset($urlSlugFetched)){
            //Se existe, retornar o slug
            $encurtedUrl = $domain ."/". $urlSlugFetched;

        }
        else{
            //Se não, gera slug, slva no bd e retorna slug
            $newUrl = new Url();
            $newUrl->long_url = $validated['urlInput'];
            $slug=Str::random(6);
            $newUrl->slug = $slug;
            $newUrl->hash = $urlHash;
            $newUrl->save();
            $encurtedUrl = $domain . $slug;

        }
        return view('home', compact('encurtedUrl'));



    }
    private function ValidateUrlBD($urlHash)
    {
        $urlFetched = Url::where('hash', $urlHash)->first();
        if(!$urlFetched){
            return null;
        }
        return $urlFetched->slug;
    }
    private function HashingUrl($url)
    {
        return md5($url);
    }
    public function ValidateSlugUrl($slugUrl)
    {
        $urlFetched = Url::where('slug', $slugUrl)->first();
        if(!$urlFetched){
            return null;
        }
        return $urlFetched->long_url;
    }

    public  function  AccessUrl($slugUrl)
    {
        $urlAccesed = $this->ValidateSlugUrl($slugUrl);
        if(!isset($urlAccesed)){
            return redirect()->back();
        }
        else{
            return redirect($urlAccesed);
        }
    }

}
