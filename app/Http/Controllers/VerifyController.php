<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Verify; // Import the Verify model

class VerifyController extends Controller
{
    //

    /**
     * Displays the form to add a new verification entry.
     *
     * @return \Illuminate\View\View
     */
    public function addverify(){
        return view('addverify');
    }

    /**
     * Handles the submission of the form to add a new verification entry.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function addverifyProcess(Request $request){
        // 1. Validate the incoming request data
        $validatedData = $request->validate([
            'source' => 'required|string|max:255', // e.g., 'facebook-business', 'instagram', 'manual'
            'name' => 'required|string|max:255',   // The name associated with the verification
            'content' => 'required|string',        // The actual verification data or token
            'status' => 'sometimes|in:verified,pending', // Optional: allows overriding the default 'verified'
        ]);

        // 2. Create a new Verify record using the validated data
        Verify::create($validatedData);

        // 3. Redirect back to the form with a success message
        return back()->with('success', 'Verification entry added successfully!');
    }
}
