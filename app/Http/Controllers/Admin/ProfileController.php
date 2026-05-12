<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\OrgMember;
use App\Models\ProfileAchievement;
use App\Models\ProfileHistory;
use App\Models\ProfileHistoryImage;
use App\Models\ProfileLocation;
use App\Models\ProfilePartner;
use App\Models\ProfileVisionMission;

class ProfileController extends Controller
{
    /**
     * Display the profile management page.
     * All CRUD operations are delegated to Profile sub-controllers.
     */
    public function index()
    {
        $histories = ProfileHistory::orderBy('year')->get();
        $historyImages = ProfileHistoryImage::all();
        $visionMission = ProfileVisionMission::first();
        $orgMembers = OrgMember::orderByRaw('is_staff ASC')->orderBy('position_number')->get();
        $locations = ProfileLocation::all();
        $achievements = ProfileAchievement::orderBy('year', 'desc')->get();
        $partners = ProfilePartner::all();

        return view('admin.profile', compact(
            'histories', 'historyImages', 'visionMission',
            'orgMembers', 'locations', 'achievements', 'partners'
        ));
    }
}
