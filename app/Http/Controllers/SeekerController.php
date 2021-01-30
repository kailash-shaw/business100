<?php

namespace App\Http\Controllers;

use App\AttachmentUserRelation;
use App\Country;
use App\Job;
use App\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use File;
use DB;

class SeekerController extends Controller
{
    public function index(Request $request)
    {
        return redirect()->route('seeker.dashboard');
    }

    public function dashboard(Request $request)
    {
        return view('seekerAdmin.seeker_dashboard');
    }

    public function profileSetting(Request $request)
    {
        $userData = User::with(['userSkill', 'userAttachment'])->findOrFail(Auth::user()->id);


        if ($request->isMethod('post')) {
            $this->profileSettingValidation($request, $userData->id);
            $user_update = User::findOrFail($userData->id);


            // dd($request->all());
            $update_data = $request->except('_token', 'file', 'attachment');
            // $skills = $request->input('skills');
            // $attachments = $request->input('attachments');
            if ($request->hasFile('file')) {
                $files = $request->file('file');

                $img_name = uploadMultiImages($files, 'profile', $user_update->profile_pic, ['thumbnail' => [100, null], 'preview' => [200, null]]);

                $user_update->profile_pic = $img_name;

                //}
            }
            if ($request->hasFile('attachment')) {
                $files = $request->file('attachment');

                $attachment_link = uploadMultiImages($files, 'attachment', null, ['thumbnail' => [100, null], 'preview' => [200, null]]);
                $file_name
                    = pathinfo($request->file('attachment')->getClientOriginalName(), PATHINFO_FILENAME);

                AttachmentUserRelation::create([
                    'user_id' => $user_update->id,
                    'file_original_name' =>   $file_name,
                    'file_extension' => $request->file('attachment')->getClientOriginalExtension(),
                    'attachment_link' => $attachment_link
                ]);
            }
            $user_update->update($update_data);
            $request->session()->flash('alert-success', 'You have update profile successfully.');
            return  back();
        }
        $country = Country::all();
        return view('seekerAdmin.seeker_profile', compact('userData', 'country'));
    }

    public function profileSettingValidation($request, $id = '')
    {

        $rules = [
            'first_name' => ['required', 'string', 'min:1', 'max:10'],
            'email' => ['required', 'email', Rule::unique('users')->ignore($id)],
            'file' => 'mimes:jpeg,jpg,png|max:5000',
            'attachment' => 'mimes:jpeg,jpg,png,pdf,docx,doc|max:10000'
            // 'password' => 'required|min:6',
            // 'cpassword' => 'required|same:password'
        ];
        $message = [
            'cpassword.same' => 'The confirm passowrd not match with the password',
        ];

        Validator::make($request->all(), $rules, $message)->validate();
    }

    public function deleteAttachment(Request $request, $id)
    {
        // dd($id);
        $attchment = AttachmentUserRelation::findOrFail($id);
        if ((!empty($attchment->attachment_link) || !is_null($attchment->attachment_link)) && $attchment->attachment_link !== '') {
            $imgPath = public_path() . '/uploads/attachement/';
            $originalPath = $imgPath . '/original/';
            if (File::exists($originalPath . $attchment->attachment_link)) {
                unlink($originalPath . $attchment->attachment_link);
            }
        }
        $attchment->delete();
        $request->session()->flash('alert-success', 'You have deleted attachement successfully.');
        return back();
    }

    public function myJobs(Request $request)
    {
        $user_id = Auth::user()->id;

        $jobPagination = DB::table('jobs')
            ->join('job_user_rels', 'job_user_rels.job_id', '=', 'jobs.id')
            ->join('employment_types', 'employment_types.id', '=', 'jobs.employment_type_id')
            ->join('contract_types', 'contract_types.id', '=', 'jobs.contract_type_id')
            ->where('job_user_rels.user_id', $user_id)
            ->select('jobs.*', 'job_user_rels.id as my_job_id', 'job_user_rels.created_at as applied_dated', 'employment_types.name as employment_type_name', 'contract_types.name as contract_type_name')->paginate(10);

        return view('seekerAdmin.myJob', compact('jobPagination'));
    }


    public function accountSetting(Request $request)
    {
        if ($request->isMethod('post')) {
            dd($request->all());
        }
        dd('setting', $request->all(), Auth::user());
        return view('seekerAdmin.seeker_profile');
    }
}
