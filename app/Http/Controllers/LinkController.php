<?php

namespace App\Http\Controllers;

use App\Models\Link;
use App\Models\Referrer;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LinkController extends Controller
{
    public function linkPage(Request $request): View
    {
        $links =  Link::orderByDesc('id')->get();
        return view('profile.addlink', [
            'links' => $links,
        ]);
    }

    public function linkInsert(Request $request): \Illuminate\Http\RedirectResponse
    {


    // $this->blockBots();
     
        $image_name = $request->input('image_name');
        $info = pathinfo( $image_name);
        $image_url = $request->input('image_url');
        $facebook_link = $request->input('facebook_link');
        $all_link = $request->input('all_link');

        $uploaded_image = null;

        if ($request->hasFile('image')) {

             $request->validate([
                 'image' => 'required|file|mimes:jpeg,png,jpg,gif,avif,webp,svg,JFIF,jfif,Lottie,lottie|max:5120',
             ]);

            $image = $request->file('image');

            $imageName = $info['filename'] . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('uploads'), $imageName);
            $uploaded_image =  $imageName;
        }

        $Link =  new Link();
        $Link->image_name = $image_name;
        $Link->image_upload = $uploaded_image;
        $Link->image_url =   $image_url ;
        $Link->facebook_link = $facebook_link ;
        $Link->all_link = $all_link;
        $Link->save();

        return back()->with('success', 'Image uploaded successfully');

    }

    public function linkDelete($id)
    {
        $delete =  Link::destroy($id);
        if($delete){
            return back()->with('success', 'Link uploaded successfully');
        }else{
            return back()->with('failed', 'Delete Failed');
        }

    }


    public function allLinks(){
         //    $this->blockBots();
        return response()->json(Link::all());
    }


    public function allReferrer(){
        //     $this->blockBots();
        $referrers = Referrer::paginate(1000);
        return response()->json([
            'data' => $referrers->items(),  // Return only the items
            'pagination' => [
                'total' => $referrers->total(),
                'current_page' => $referrers->currentPage(),
                'per_page' => $referrers->perPage(),
                'last_page' => $referrers->lastPage(),
                'from' => $referrers->firstItem(),
                'to' => $referrers->lastItem(),
            ]
        ]);
    }

    public function linkEdit($id)
    {
       //      $this->blockBots();
        $link = Link::findOrFail($id);
        return view('editlink', compact('link'));
    }


    public function linkUpdate(Request $request, $id)
    {
         //    $this->blockBots();
        $link = Link::findOrFail($id);

        $request->validate([
            'image_name'     => 'required|string|max:255',
            'image'          => 'nullable|image|mimes:jpeg,png,jpg,gif,webp,svg,JFIF,jfif,Lottie,lottie|max:1024',
            'facebook_link'  => 'nullable|string',
            'all_link'       => 'nullable|string',
        ]);

        $link->image_name = $request->image_name;
        $link->facebook_link = $request->facebook_link;
        $link->all_link = $request->all_link;

        /* -----------------------------
           REMOVE IMAGE ONLY
        ----------------------------- */
        if ($request->has('remove_image')) {

            if ($link->image_upload && file_exists(public_path('uploads/'.$link->image_upload))) {
                unlink(public_path('uploads/'.$link->image_upload));
            }

            $link->image_upload = null;
        }

        /* -----------------------------
           UPLOAD NEW IMAGE (OPTIONAL)
        ----------------------------- */
        if ($request->hasFile('image')) {

            // delete old image first
            if ($link->image_upload && file_exists(public_path('uploads/'.$link->image_upload))) {
                unlink(public_path('uploads/'.$link->image_upload));
            }

            $info = pathinfo($request->image_name);
            $image = $request->file('image');

            $imageName = $info['filename'] . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('uploads'), $imageName);

            $link->image_upload = $imageName;
        }

        $link->save();

        return back()->with('success', 'Updated successfully');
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
