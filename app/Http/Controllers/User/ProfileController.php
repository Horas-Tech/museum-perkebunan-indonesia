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
use Illuminate\Support\Facades\Cache;

class ProfileController extends Controller
{
    public function index()
    {
        $profile = Cache::remember('public:profile', now()->addHour(), fn () => [
            'histories' => ProfileHistory::orderBy('year')->get()->map(fn (ProfileHistory $item) => $item->toArray())->all(),
            'historyImages' => ProfileHistoryImage::all()->map(fn (ProfileHistoryImage $item) => $item->toArray())->all(),
            'visionMission' => ProfileVisionMission::first()?->toArray(),
            'orgMembers' => OrgMember::orderByRaw('is_staff ASC, position_number ASC')->get()->map(fn (OrgMember $item) => $item->toArray())->all(),
            'locations' => ProfileLocation::all()->map(fn (ProfileLocation $item) => $item->toArray())->all(),
            'achievements' => ProfileAchievement::orderBy('year', 'desc')->get()->map(fn (ProfileAchievement $item) => $item->toArray())->all(),
            'partners' => ProfilePartner::all()->map(fn (ProfilePartner $item) => $item->toArray())->all(),
        ]);

        $histories = collect($profile['histories'])->map(fn (array $item) => (object) $item);
        $historyImages = collect($profile['historyImages'])->map(fn (array $item) => (object) $item);
        $visionMission = $profile['visionMission'] ? (object) $profile['visionMission'] : null;
        $orgMembers = collect($profile['orgMembers'])->map(fn (array $item) => (object) $item);
        $locations = collect($profile['locations'])->map(fn (array $item) => (object) $item);
        $achievements = collect($profile['achievements'])->map(fn (array $item) => (object) $item);
        $partners = collect($profile['partners'])->map(fn (array $item) => (object) $item);

        // $carousels shared via View Composer in AppServiceProvider
        return view('user.profile', compact(
            'histories', 'historyImages', 'visionMission',
            'orgMembers', 'locations', 'achievements', 'partners'
        ));
    }
}
