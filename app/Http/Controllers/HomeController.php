<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Designation;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;
use Illuminate\Support\Facades\Gate;
use App\Models\User;
use App\Models\Sales;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        // $role = Role::findById(1);
        // $permission = Permission::findById(6);
        // $role->givePermissionTo($permission);
        // $permission = Permission::create(['name' => 'delete Comment']);
        // $user = User::find(1);
        // $user->givePermissionTo('edit Sheet');
        $users = User::all();
        $department = Department::all()->count();
        $designation = Designation::all()->count();
        $roles = Role::all()->count();
        $all_user = User::count();

        // $users_active = User::select('*')
        // ->whereNotNull('last_seen')
        // ->orderBy('last_seen','DESC')
        // ->paginate(10);
        return view('home', compact('roles', 'users', 'designation', 'department','all_user'));
    }
    public function profile()
    {
        $user = auth()->user();
        $logs = $user->authentications;
        // dd($logs);

        return view('profile', compact('user','logs'));

    }
    public function verify(Request $request)
{
    $verify_token = "my_verify_token_123";

    if ($request->hub_verify_token == $verify_token) {
        return response($request->hub_challenge, 200);
    }

    return response('Invalid token', 403);
}
public function receive(Request $request)
{
    $data = $request->all();

    Log::info($data);

    if (isset($data['entry'])) {

        foreach ($data['entry'] as $entry) {

            foreach ($entry['changes'] as $change) {

                if ($change['field'] == 'leadgen') {

                    $leadId = $change['value']['leadgen_id'];

                    $this->fetchLead($leadId);
                }
            }
        }
    }

    return response('EVENT_RECEIVED', 200);
}
public function fetchLead($leadId)
{
    $token = "my_verify_token_123";

    $url = "https://graph.facebook.com/v19.0/{$leadId}?access_token={$token}";

    $response = Http::get($url);

    $lead = $response->json();

    Log::info($lead);

    // Save in database
}
}
