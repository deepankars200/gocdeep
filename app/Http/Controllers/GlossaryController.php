<?php
namespace App\Http\Controllers;

use App\Models\GocActivityLogs;
use App\Models\GocGloassary;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;

class GlossaryController extends Controller
{
    //
    public function manage_glossary()
    {
        if (Auth::check()) {
            $data      = GocGloassary::orderBy('gloassary_id', 'DESC')->with('author');
            $dataCount = $data->count();
            $gloassary = $data->paginate(50);
            return view('pages.Glossary.manage_gloassary', compact('gloassary', 'dataCount'));
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function add_gloassary()
    {
        if (Auth::check()) {
            return view('pages.Glossary.add_gloassary');
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function add_gloassary_post(Request $goc)
    {
        if (Auth::check()) {
            // dd($goc->gloassary_name);
            $first_letter = ucwords(substr($goc->gloassary_name, 0, 1));
            // dd($first_letter);
            $add_data = GocGloassary::create([
                'gloassary_f_letter'  => $first_letter,
                'gloassary_title'     => $goc->gloassary_name,
                'gloassary_desc'      => $goc->gloassary_description,
                'gloassary_author_id' => Auth::user()->u_id,
                'create_date'         => today_date(),
                'create_time'         => today_time(),
                'update_date'         => today_date(),
                'update_time'         => today_time(),
                'ip'                  => get_client_ip(),
                'browser'             => get_client_browser(),
            ]);
            if ($add_data) {
                $add_logs = GocActivityLogs::create([
                    'u_id'           => Auth::user()->u_id,
                    'role_id'        => Auth::user()->role_id,
                    'module_id'      => Auth::user()->module_id,
                    'user_name'      => Auth::user()->name,
                    'activity_type'  => 'Gloassary created',
                    'activity_notes' => substr($goc->gloassary_name, 0, 20) . " gloassary created successfully",
                    'id'             => $add_data->gloassary_id,
                    'id_source'      => 'Gloassary',
                    'date'           => today_date(),
                    'time'           => today_time(),
                    'ip'             => get_client_ip(),
                    'browser'        => get_client_browser(),
                ]);
                if ($add_data && $add_logs) {
                    return response()->json([
                        'status' => 200,
                    ]);
                } else {
                    return response()->json([
                        'status' => 400,
                    ]);
                }
            } else {
                return response()->json([
                    'status' => 404,
                ]);
            }
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function edit_gloassary($gloassary_id)
    {
        if (Auth::check()) {
            $data = GocGloassary::where('gloassary_id', Crypt::decryptString($gloassary_id))->first();
            return view('pages.Glossary.edit_gloassary', compact('data'));
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function edit_gloassary_post(Request $goc)
    {
        if (Auth::check()) {
            // dd($goc);
            $first_letter = ucwords(substr($goc->gloassary_name, 0, 1));
            $update_data  = GocGloassary::where('gloassary_id', Crypt::decryptString($goc->edit_gloassary_id))->update([
                'gloassary_f_letter' => $first_letter,
                'gloassary_title'    => $goc->gloassary_name,
                'gloassary_desc'     => $goc->gloassary_description,
                'update_date'        => today_date(),
                'update_time'        => today_time(),
            ]);
            if ($update_data) {
                $add_logs = GocActivityLogs::create([
                    'u_id'           => Auth::user()->u_id,
                    'role_id'        => Auth::user()->role_id,
                    'module_id'      => Auth::user()->module_id,
                    'user_name'      => Auth::user()->name,
                    'activity_type'  => 'Gloassary modified',
                    'activity_notes' => substr($goc->gloassary_name, 0, 20) . " gloassary modified successfully",
                    'id'             => Crypt::decryptString($goc->edit_gloassary_id),
                    'id_source'      => 'Gloassary',
                    'date'           => today_date(),
                    'time'           => today_time(),
                    'ip'             => get_client_ip(),
                    'browser'        => get_client_browser(),
                ]);
                if ($update_data && $add_logs) {
                    return response()->json([
                        'status' => 200,
                    ]);
                } else {
                    return response()->json([
                        'status' => 400,
                    ]);
                }
            } else {
                return response()->json([
                    'status' => 404,
                ]);
            }
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function delete_gloassary_post(Request $goc)
    {
        if (Auth::check()) {
            // dd($goc);
            $delete_cat_id = explode(",", $goc->selected_cat_id);
            foreach ($delete_cat_id as $delete_category) {
                $get_gloassary_name = GocGloassary::where('gloassary_id', $delete_category)->select('gloassary_title')->first();
                $get_gloassary_name = $get_gloassary_name->gloassary_title;
                $gloassary_title    = substr($get_gloassary_name, 0, 30);
                $add_logs           = GocActivityLogs::create([
                    'u_id'           => Auth::user()->u_id,
                    'role_id'        => Auth::user()->role_id,
                    'module_id'      => Auth::user()->module_id,
                    'user_name'      => Auth::user()->name,
                    'activity_type'  => 'Gloassary Deleted',
                    'activity_notes' => ucwords($gloassary_title) . " gloassary has been deleted.",
                    'id'             => $delete_category,
                    'id_source'      => 'Gloassary',
                    'date'           => today_date(),
                    'time'           => today_time(),
                    'ip'             => get_client_ip(),
                    'browser'        => get_client_browser(),
                ]);
                $delete_category = GocGloassary::whereIn("gloassary_id", $delete_cat_id)->delete();
            }
            return redirect()->to(route('manage_glossary', ['success' => 'deleted']))->with('success', 'Gloassary deleted');
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function retrive_title_gloassary(Request $goc)
    {
        // dd($goc->query('letter'));
        $letter = $goc->input('letter');
        // $dataList = GocGloassary::where('gloassary_f_letter',$goc->query('letter'))->orderBy('gloassary_id','DESC')->get();
        $glossaries = GocGloassary::where('gloassary_f_letter', $goc->query('letter'))
            ->orderBy('gloassary_title', 'ASC')
            ->get();
        // dd($dataList);
        $titlesView = view('frontend.Partials.partial_gloassary_primary_title', [
            'glossaries' => $glossaries,
            'selectedLetter' => $letter
        ])->render();
    
        $fullView = view('frontend.Partials.partial_glossary_full_desc', [
            'glossaries' => $glossaries
        ])->render();
    
        return response()->json([
            'titles' => $titlesView,
            'full' => $fullView,
        ]);
        // return view('frontend.Partials.partial_gloassary_primary_title', [
        //     'glossaries' => $glossaries,
        //     'selectedLetter' => $letter
        // ])->render();

    }
    public function gloassary_index()
    {
        return view('frontend.pages.gloassary');
    }
}
