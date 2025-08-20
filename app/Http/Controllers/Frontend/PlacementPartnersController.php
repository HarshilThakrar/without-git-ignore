<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Modules\FrontendManage\Entities\FrontPage;
use App\Models\PlacementPartner;  // Agar aap placement partner ka model use kar rahe hain
use Illuminate\Http\Request;

class PlacementPartnersController extends Controller
{
    public function index(Request $request)
    {
        try {
            if (hasDynamicPage()) {
                $row = FrontPage::where('slug', '/placement-partners')->first();
                $details = dynamicContentAppend($row->details);
                return view('aorapagebuilder::pages.show', compact('row', 'details'));
            } else {
                // Agar static content ke saath placement partners list bhi dikhana hai
                $frontendContent = FrontPage::first();

                // Agar aap placement partners ki list frontend me bhejna chahte hain to:
                $placementPartners = PlacementPartner::paginate(10); // Pagination example

                return view('frontend.infixlmstheme.pages.placement-partners', compact('frontendContent', 'placementPartners'));
            }
        } catch (\Exception $e) {
            GettingError($e->getMessage(), url()->current(), request()->ip(), request()->userAgent());
            // Error handling ke baad user ko kuch dikhana ho to:
            return abort(500, 'Something went wrong!');
        }
    }
}
