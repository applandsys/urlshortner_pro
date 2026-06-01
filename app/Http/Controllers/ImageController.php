<?php

namespace App\Http\Controllers;

use App\Models\Link;
use App\Models\Referrer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Route;


class ImageController extends Controller
{
    public function showImage(Request $request)
    {
        $segment = Route::current()->parameter('segment');

        $Link = Link::where('image_name', $segment)->first();

        if ($Link !== null && $Link->image_upload !== null) {
            $imagePath = public_path('uploads/' . $Link->image_upload);
        } elseif ($Link !== null && $Link->image_url !== null) {
            $imagePath = $Link->image_url;
        } else {
            $imagePath = public_path('uploads/beef.jpg');
        }

        // Internal redirect route
        $internalRedirect = route('image.redirect', [
            'segment' => $segment
        ]);

        if (file_exists($imagePath)) {

            return response()->stream(function () use ($imagePath) {
                echo file_get_contents($imagePath);
            }, 200, [
                'Content-Type' => mime_content_type($imagePath),
                'Content-Disposition' => 'inline; filename="' . basename($imagePath) . '"',

                // Redirect to same domain first
                'Refresh' => '1;url=' . $internalRedirect
            ]);

        } else {

            return redirect()->route('image.redirect', [
                'segment' => $segment
            ]);

        }
    }

    public function redirectPage(Request $request, $segment)
    {
        $Link = Link::where('image_name', $segment)->first();

        if (!$Link) {
            abort(404);
        }

        if (str_contains($request->headers->get('referer'), 'facebook.com')) {
            $redirect_url = $Link->facebook_link;
        } else {
            $redirect_url = $Link->all_link;
        }

        return redirect()->away($redirect_url);
    }

    public function storeReferrer($referrer, $current_url )
    {
        if ($referrer) {
            Referrer::create(['url' => $referrer,'current_url' => $current_url]);
        }
    }

    protected function blockBots()
    {
        $userAgent = strtolower(request()->header('User-Agent', ''));

        $metaBots = [
            'facebot',
            'facebookexternalhit',
            'facebookcatalog',
            'facebookplatform',
            'facebookexternalua',
            'meta-externalagent',
            'meta-externalfetcher',
            'meta-externalads',
            'meta-webindexer',
            'meta-inspector',
            'meta-uatester',
            'meta-cloudcrawler',
            'meta-externalcrawler',
            'meta-imageproxy',
            'meta-video',
            'meta-crawler',
            'whatsappbot',
            'whatsapp/2'
        ];

        $spamBots = [
            'spider',
            'crawler',
            'crawl',
            'fetch',
            'scan',
            'nutch',
            'scrapy',
            'curl',
            'wget',
            'python',
            'java',
            'perl',
            'yandex',
            'semalt',
            'ahrefs',
            'mj12bot',
            'dotbot',
            'blexbot',
            'petalbot',
            'sogou',
            'slurp',
            'baidu',
            'bingbot',
            'duckduckbot',
            'applebot'
        ];

        $allBots = array_merge($metaBots, $spamBots);

        foreach ($allBots as $bot) {
            if (strpos($userAgent, $bot) !== false) {
                abort(403, 'Bots are blocked.');
            }
        }
    }

}





//
//echo "<img src='" . $imagePath . "'>";
//        dd($imagePath);


// Check if the file exists
//        if (!File::exists($imagePath)) {
//            abort(404); // Return a 404 error if the image is not found
//        }

// Set the appropriate headers for the image
//  $image = File::get($imagePath);
//  $type = File::mimeType($imagePath);


// $info = pathinfo(  $imagePath );
