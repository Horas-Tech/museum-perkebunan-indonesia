<?php

namespace App\Http\Controllers\User;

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
    public function index()
    {
        $histories = ProfileHistory::orderBy('year')->get();
        $historyImages = ProfileHistoryImage::all();
        $visionMission = ProfileVisionMission::first();
        $orgMembers = OrgMember::orderByRaw('is_staff ASC, position_number ASC')->get();
        $locations = ProfileLocation::all();
        $achievements = ProfileAchievement::orderBy('year', 'desc')->get();
        $partners = ProfilePartner::all();

        // $carousels shared via View Composer in AppServiceProvider
        return view('user.profile', compact(
            'histories', 'historyImages', 'visionMission',
            'orgMembers', 'locations', 'achievements', 'partners'
        ));
    }
}
