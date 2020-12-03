<?php

namespace App\Http\Controllers;

use App\Models\LoginSplashScreen;
use Illuminate\Http\Request;

class LoginSplashScreenController extends Controller
{

	// Get All Image Available
	public function fetch()
	{
		try {

			// Get Data
			$data = LoginSplashScreen::all();

			// Return JSON
			return response()->json($data);

		} catch (\Exception $e) {

			// Return Exception Message
			return response()->json($e->getMessage(), 500);

		}
	}


	// Get Selected Image To Display
	public function getSelectedImage(Request $req)
	{
		try {

			// Get Data 
            $data = LoginSplashScreen::where('is_selected' , 1)->first();

			// Return JSON
			return response()->json($data);

        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);
            
        }
	}

}
