<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\GocDependantAllergyDetails;
use App\Models\GocDependants;
use App\Models\GocDependantsEmergencyContacts;
use App\Models\GocDependantsGovtId;
use App\Models\GocDependantsSpecialChallenges;
use Illuminate\Http\Request;



class UserDependantsController extends Controller
{
    public function userDependants()
    {
        $dependants = GocDependants::where('u_id', auth()->user()->u_id)->where('is_for_self',false)->with(['emergency_contacts', 'govt_ids', 'special_challenges', 'allergies'])->get();
        $selfDependant = GocDependants::where('u_id', auth()->user()->u_id)->where('is_for_self',true)->with(['emergency_contacts', 'govt_ids', 'special_challenges', 'allergies'])->first();
        // dd($dependants);
        return view('frontend.pages.user-dependants', compact('dependants','selfDependant'));
    }
    // create or update dependant personal information

    public function dependantPersonalInfo(Request $request)
    {
        $dependantId = $request->dependantId ?? null;
        $authUser = auth()->user();

        // Handle file upload if present

        if ($dependantId) {
            // Update the dependant
            $dependant = GocDependants::find($dependantId);
            if ($dependant) {
                $updateData = [
                    'dependant_name' => $request->dependant_name,
                    'your_relation_with_dependant' => $request->your_relation_with_dependant,
                    'dependant_dob' => $request->dependant_dob,
                    'dependant_blood_group' => $request->dependant_blood_group,
                    'dependant_gender' => $request->dependant_gender,
                ];

                $dependant->update($updateData);

                return response()->json(['message' => 'Dependant updated successfully']);
            } else {
                return response()->json(['message' => 'Dependant not found'], 404);
            }
        } else {
            // Check if the user has fewer than 4 dependants
            $existingCount = GocDependants::where('u_id', $authUser->u_id)->count();

            if ($existingCount >= 4) {
                return response()->json(['message' => 'Maximum of 4 dependants allowed'], 403);
            }
            $imageName = null;

            if ($request->hasFile('dependant_profile_image')) {
                $file = $request->file('dependant_profile_image');
                $imageName = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                $file->move(public_path('assets/dependant_profile_image'), $imageName);
            }
            // Create new dependant
            $newDependant = GocDependants::create([
                'u_id' => $authUser->u_id,
                'role_id' => $authUser->role_id,
                'module_id' => $authUser->module_id,
                'is_for_self' => $request->boolean('is_for_self'),
                'dependant_name' => $request->dependant_name,
                'your_relation_with_dependant' => $request->your_relation_with_dependant,
                'dependant_dob' => $request->dependant_dob,
                'dependant_blood_group' => $request->dependant_blood_group,
                'dependant_gender' => $request->dependant_gender,
                'dependant_profile_image' => $imageName,
                'date' => today_date(),
                'time' => today_time(),
                'ip' => get_client_ip(),
                'browser' => get_client_browser(),
            ]);

            return response()->json(['message' => 'Dependant created successfully', 'id' => $newDependant->dependant_id]);
        }
    }
    public function dependantImageUpdate(Request $request){
        $dependantId=$request->dependantId;
        if ($request->hasFile('dependant_profile_image')) {
            $file = $request->file('dependant_profile_image');
            $imageName = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('assets/dependant_profile_image'), $imageName);
        }
        else{
            return response()->json(['message' => 'No image found'], 403);
            
        }
        if ($imageName) {
            $dependant = GocDependants::find($dependantId);
            $updateData=['dependant_profile_image' => $imageName];
            $dependant->update($updateData);
            return response()->json(['message' => 'Profile picture updated successfully']);
        }
    }

    public function dependantEmergencyContact(Request $request)
    {
        $dependantId = $request->dependantId ?? null;
        $contacts = $request->emergencyContacts ?? [];
        $authUser = auth()->user();

        if (!$dependantId) {
            return response()->json(['message' => 'No dependant reference found.'], 400);
        }

        $existing = GocDependantsEmergencyContacts::where('dec_dependant_id', $dependantId)->pluck('dec_id')->toArray();
        $receivedIds = [];

        foreach ($contacts as $contact) {
            $data = [
                'dec_dependant_id' => $dependantId,
                'u_id' => $authUser->u_id,
                'role_id' => $authUser->role_id,
                'module_id' => $authUser->module_id,
                'dec_name' => $contact['dec_name'] ?? null,
                'dec_phone_number' => $contact['dec_phone_number'] ?? null,
                'dec_additional_phone_number' => $contact['dec_additional_phone_number'] ?? null,
                'dec_relationship_with_dependant' => $contact['dec_relationship_with_dependant'] ?? null,
                'date' => today_date(),
                'time' => today_time(),
                'ip' => get_client_ip(),
                'browser' => get_client_browser(),
            ];

            if (!empty($contact['dec_id'])) {
                GocDependantsEmergencyContacts::updateOrCreate(
                    ['dec_id' => $contact['dec_id']],
                    $data
                );
                $receivedIds[] = $contact['dec_id'];
            } else {
                $new = GocDependantsEmergencyContacts::create($data);
                $receivedIds[] = $new->dec_id;
            }
        }

        $toDelete = array_diff($existing, $receivedIds);
        GocDependantsEmergencyContacts::whereIn('dec_id', $toDelete)->delete();

        return response()->json(['message' => 'Emergency contacts synced successfully']);
    }


    public function dependantGovtId(Request $request)
    {
        $dependantId = $request->dependantId ?? null;
        $govtIds = $request->govtIds ?? [];
        $authUser = auth()->user();

        if (!$dependantId) {
            return response()->json(['message' => 'No dependant reference found.'], 400);
        }

        $existing = GocDependantsGovtId::where('dgi_dependant_id', $dependantId)->pluck('dgi_id')->toArray();
        $receivedIds = [];

        foreach ($govtIds as $gid) {
            $data = [
                'dgi_dependant_id' => $dependantId,
                'u_id' => $authUser->u_id,
                'role_id' => $authUser->role_id,
                'module_id' => $authUser->module_id,
                'dgi_govt_id_name' => $gid['dgi_govt_id_name'] ?? null,
                'dgi_govt_id_number' => $gid['dgi_govt_id_number'] ?? null,
                'date' => today_date(),
                'time' => today_time(),
                'ip' => get_client_ip(),
                'browser' => get_client_browser(),
            ];

            if (!empty($gid['dgi_id'])) {
                GocDependantsGovtId::updateOrCreate(
                    ['dgi_id' => $gid['dgi_id']],
                    $data
                );
                $receivedIds[] = $gid['dgi_id'];
            } else {
                $new = GocDependantsGovtId::create($data);
                $receivedIds[] = $new->dgi_id;
            }
        }

        $toDelete = array_diff($existing, $receivedIds);
        GocDependantsGovtId::whereIn('dgi_id', $toDelete)->delete();

        return response()->json(['message' => 'Govt IDs synced successfully']);
    }


    public function dependantSpecialChallenges(Request $request)
    {
        $dependantId = $request->dependantId ?? null;
        $challenges = $request->specialChallenges ?? [];
        $authUser = auth()->user();

        if (!$dependantId) {
            return response()->json(['message' => 'No dependant reference found.'], 400);
        }

        $existing = GocDependantsSpecialChallenges::where('dsc_dependant_id', $dependantId)->pluck('dsc_id')->toArray();
        $receivedIds = [];

        foreach ($challenges as $item) {
            $data = [
                'dsc_dependant_id' => $dependantId,
                'u_id' => $authUser->u_id,
                'role_id' => $authUser->role_id,
                'module_id' => $authUser->module_id,
                'dsc_special_challanges_name' => $item['dsc_special_challanges_name'] ?? null,
                'dsc_remarks' => $item['dsc_remarks'] ?? null,
                'date' => today_date(),
                'time' => today_time(),
                'ip' => get_client_ip(),
                'browser' => get_client_browser(),
            ];

            if (!empty($item['dsc_id'])) {
                GocDependantsSpecialChallenges::updateOrCreate(
                    ['dsc_id' => $item['dsc_id']],
                    $data
                );
                $receivedIds[] = $item['dsc_id'];
            } else {
                $new = GocDependantsSpecialChallenges::create($data);
                $receivedIds[] = $new->dsc_id;
            }
        }

        $toDelete = array_diff($existing, $receivedIds);
        GocDependantsSpecialChallenges::whereIn('dsc_id', $toDelete)->delete();

        return response()->json(['message' => 'Special Challenges synced successfully']);
    }

    public function dependantsAllergies(Request $request)
    {
        $validated = $request->validate([
            'dad_id' => 'nullable|integer', // 🔑 include this to check for update
            'dad_dependant_id' => 'nullable|integer',
            'dad_food_allergy_name' => 'nullable|string|max:255',
            'dad_medication_allergy_name' => 'nullable|string|max:255',
            'dad_enviormental_allergy_name' => 'nullable|string|max:255',
            'dad_reaction_type' => 'nullable|string|max:255',
            'dad_first_response' => 'nullable|string|max:255',
        ]);

        $data = [
            ...$validated,
            'u_id' => auth()->id(),
            'role_id' => auth()->user()->role_id ?? null,
            'module_id' => 1,
            'date' => today_date(),
            'time' => today_time(),
            'ip' => get_client_ip(),
            'browser' => get_client_browser(),
        ];

        if ($request->filled('dad_id')) {
            // 🔁 Update
            $allergy = GocDependantAllergyDetails::find($request->dad_id);
            if ($allergy) {
                $allergy->update($data);
                return response()->json(['message' => 'Allergy details updated successfully.']);
            } else {
                return response()->json(['message' => 'Record not found.'], 404);
            }
        } else {
            // 🆕 Create
            GocDependantAllergyDetails::create($data);
            return response()->json(['message' => 'Allergy details saved successfully.']);
        }
    }
}
