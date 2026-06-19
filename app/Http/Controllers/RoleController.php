<?php

namespace App\Http\Controllers;

// use App\Models\Permission;
// use App\Models\Role;

use App\Helpers\GlobalHelper;
use App\Models\perm;
use App\Models\User;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;
use Illuminate\Support\Facades\Gate;

class RoleController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $role = Role::all();
        $permissions = GlobalHelper::Permissions();
        $srno = 1;
        return view('role.index', compact('role', 'srno', 'permissions'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $permissions = GlobalHelper::Permissions();
        return view('role.create' , compact('permissions'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'role_name' => 'required|unique:roles,name,'
        ]);
       $role = Role::create(['name' => $request->role_name,]);
               if(isset($request->permissions)){
            foreach ($request->permissions as $permName => $permData) {
                Perm::create([
                    'role_id' => $role->id,
                    'name' => $permName,
                    'create' => isset($permData['create']) ? ($permData['create'] ? 1 : 0) : 0,
                    'view' => isset($permData['view']) ? ($permData['view'] ? 1 : 0) : 0,
                    'edit' => isset($permData['edit']) ? ($permData['edit'] ? 1 : 0) : 0,
                    'delete' => isset($permData['delete']) ? ($permData['delete'] ? 1 : 0) : 0,
                ]);

            }
        }
    //    perm::create([
    //         'name' =>  "role",
    //         'role_id' => $role->id,
    //         'create' => $request->role_create,
    //         'view' => $request->role_view,
    //         'edit' => $request->role_edit,
    //         'update' => $request->role_update,
    //         'delete' => $request->role_delete,
    //    ]);
    //    perm::create([
    //         'name' => "user",
    //         'role_id' => $role->id,
    //         'create' => $request->user_create,
    //         'view' => $request->user_view,
    //         'edit' => $request->user_edit,
    //         'update' => $request->user_update,
    //         'delete' => $request->user_delete,
    //    ]);
    //    perm::create([
    //         'name' => "dept",
    //         'role_id' => $role->id,
    //         'create' => $request->dept_create,
    //         'view' => $request->dept_view,
    //         'edit' => $request->dept_edit,
    //         'update' => $request->dept_update,
    //         'delete' => $request->dept_delete,
    //    ]);
    //    perm::create([
    //         'name' => "desig",
    //         'role_id' => $role->id,
    //         'create' => $request->desig_create,
    //         'view' => $request->desig_view,
    //         'edit' => $request->desig_edit,
    //         'update' => $request->desig_update,
    //         'delete' => $request->desig_delete,
    //    ]);
    //    perm::create([
    //         'name' => "vehicle",
    //         'role_id' => $role->id,
    //         'create' => $request->veh_create,
    //         'view' => $request->veh_view,
    //         'edit' => $request->veh_edit,
    //         'update' => $request->veh_update,
    //         'delete' => $request->veh_delete,
    //    ]);
    // //    perm::create([
    // //         'name' => "leave",
    // //         'role_id' => $role->id,
    // //         'create' => $request->leave_create,
    // //         'view' => $request->leave_view,
    // //         'edit' => $request->leave_edit,
    // //         'update' => $request->leave_update,
    // //         'delete' => $request->leave_delete,
    // //    ]);
    //    perm::create([
    //     'name' => "sales",
    //     'role_id' => $role->id,
    //     'create' => $request->sheet_create,
    //     'view' => $request->sheet_view,
    //     'edit' => $request->sheet_edit,
    //     'update' => $request->sheet_update,
    //     'delete' => $request->sheet_delete,
    //     ]);
    //     perm::create([
    //             'name' => "cmnt",
    //             'role_id' => $role->id,
    //             'create' => $request->cmnt_create,
    //             'view' => $request->cmnt_view,
    //             'edit' => $request->cmnt_edit,
    //             'update' => $request->cmnt_update,
    //             'delete' => $request->cmnt_delete,
    //     ]);
    //     perm::create([
    //             'name' => "holiday",
    //             'role_id' => $role->id,
    //             'create' => $request->holiday_create,
    //             'view' => $request->holiday_view,
    //             'edit' => $request->holiday_edit,
    //             'update' => $request->holiday_update,
    //             'delete' => $request->holiday_delete,
    //     ]);
    //     perm::create([
    //             'name' => "finance",
    //             'role_id' => $role->id,
    //             'create' => $request->finance_create,
    //             'view' => $request->finance_view,
    //             'edit' => $request->finance_edit,
    //             'update' => $request->finance_update,
    //             'delete' => $request->finance_delete,
    //     ]);
    //     perm::create([
    //             'name' => "clients",
    //             'role_id' => $role->id,
    //             'create' => $request->clients_create,
    //             'view' => $request->clients_view,
    //             'edit' => $request->clients_edit,
    //             'update' => $request->clients_update,
    //             'delete' => $request->clients_delete,
    //     ]);
    //     perm::create([
    //             'name' => "service",
    //             'role_id' => $role->id,
    //             'create' => $request->service_create,
    //             'view' => $request->service_view,
    //             'edit' => $request->service_edit,
    //             'update' => $request->service_update,
    //             'delete' => $request->service_delete,
    //     ]);
    //     perm::create([
    //             'name' => "task",
    //             'role_id' => $role->id,
    //             'create' => $request->task_create,
    //             'view' => $request->task_view,
    //             'edit' => $request->task_edit,
    //             'update' => $request->task_update,
    //             'delete' => $request->task_delete,
    //     ]);
    //     perm::create([
    //             'name' => "reports",
    //             'role_id' => $role->id,
    //             'create' => $request->reports_create,
    //             'view' => $request->reports_view,
    //             'edit' => $request->reports_edit,
    //             'update' => $request->reports_update,
    //             'delete' => $request->reports_delete,
    //     ]);

        Alert::Success('Success' , "Role Added Successfully");
        return redirect()->route('role.index');

    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\role  $role
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $role = Role::find($id);
        // $permission =  $role->permissions;
        $perm = perm::all();
        return view('role.detail', compact('role',  'perm'));
    }
    public function delete($id)
    {
        $role = Role::find($id);
        // $permission =  $role->permissions;
        return view('role.delete', compact('role', ));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\role  $role
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {

        $role = Role::find($id);
        // dd($role->id);
        if($role->id == 1){
            Alert::error('Error',"Role Can't be Edit");
            return redirect()->route('role.index');
        }
        $perm = perm::where('role_id', $role->id)->get();
        $permissions = GlobalHelper::Permissions();

        // Create an array to hold the role's permissions for easy access
        $rolePermissions = [];
        foreach ($perm as $permission) {
            $rolePermissions[$permission->name] = $permission; // Use the permission's name as the key
        }
        $permissions = GlobalHelper::Permissions();

        // Create an array to hold the role's permissions for easy access
        // $rolePermissions = [];
        // foreach ($role->perm as $permission) {
        //     $rolePermissions[$permission->name] = $permission; // Use the permission's name as the key
        // }

        // $perm_role = perm::where('role_id', $role->id)->where('name', "role")->first();
        // $perm_user = perm::where('role_id', $role->id)->where('name', "user")->first();
        // $perm_dept = perm::where('role_id', $role->id)->where('name', "dept")->first();
        // $perm_desig = perm::where('role_id', $role->id)->where('name', "desig")->first();
        // $perm_veh = perm::where('role_id', $role->id)->where('name', "vehicle")->first();
        // $perm_leave = perm::where('role_id', $role->id)->where('name', "leave")->first();
        // $perm_holiday = perm::where('role_id', $role->id)->where('name', "holiday")->first();
        // $perm_sheet = perm::where('role_id', $role->id)->where('name', "sales")->first();
        // $perm_finance = perm::where('role_id', $role->id)->where('name', "finance")->first();
        // // dd($perm_sheet);
        // $perm_cmnt = perm::where('role_id', $role->id)->where('name', "cmnt")->first();
        // $perm_service = perm::where('role_id', $role->id)->where('name', "service")->first();
        // $perm_clients = perm::where('role_id', $role->id)->where('name', "clients")->first();
        // $perm_task = perm::where('role_id', $role->id)->where('name', "task")->first();
        // $perm_reports = perm::where('role_id', $role->id)->where('name', "reports")->first();
        return view('role.edit', compact('role', 'permissions', 'rolePermissions'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\role  $role
     * @return \Illuminate\Http\Response
     */
public function update(Request $request,  $id)
    {
            // Validate the incoming request
            // dd($request->all());
            $request->validate([
                'role_name' => 'required|string|max:255',
            ]);

            // Find the role
            $role = Role::findOrFail($id);

            // Update the role name
            $role->name = $request->role_name;
            $role->save();

            // Update permissions
            $permissions  = GlobalHelper::Permissions();
            foreach ($permissions as $permName) {
                $permData = $request->permissions[$permName] ?? [
                    'create' => 0,
                    'view' => 0,
                    'edit' => 0,
                    'delete' => 0,
                ];
                // dd($permData['create']);
                // dd($permName);

                // Update or create the permission
                $permission = Perm::where('role_id', $role->id)->where('name', $permName)->first();
                // dd($permission);
                if ($permission) {
                    $permission->create =   (isset($permData['create']) && $permData['create'] == '1') ? 1 : 0;  // Convert 'on' to 1, otherwise 0
                    $permission->view =     (isset($permData['view']) && $permData['view'] == '1') ? 1 : 0;    // Convert 'on' to 1, otherwise 0
                    $permission->edit =  (isset($permData['edit']) && $permData['edit'] == '1') ? 1 : 0;      // Convert 'on' to 1, otherwise 0
                    $permission->delete = (isset($permData['delete']) && $permData['delete'] == '1') ? 1 : 0;   // Convert 'on' to 1, otherwise 0
                    $permission->save();
                    // dd($permission->create);
                } else {
                    Perm::create([
                        'role_id' => $role->id,
                        'name' => $permName,
                        'create' => isset($permData['create']) ? ($permData['create'] ? 1 : 0) : 0,
                        'view' => isset($permData['view']) ? ($permData['view'] ? 1 : 0) : 0,
                        'edit' => isset($permData['edit']) ? ($permData['edit'] ? 1 : 0) : 0,
                        'delete' => isset($permData['delete']) ? ($permData['delete'] ? 1 : 0) : 0,
                    ]);
                }
            }

            // if(isset($request->permissions)){
            //     foreach ($request->permissions as $permName => $permData) {
            //         $permission = Permission::where('role_id', $role->id)->where('name', $permName)->first();
            //         if ($permission) {
            //             $permission->create = isset($permData['create']);
            //             $permission->view = isset($permData['view']);
            //             $permission->edit = isset($permData['edit']);
            //             $permission->delete = isset($permData['delete']);
            //             $permission->save();
            //         } else {
            //             // If the permission does not exist, you might want to create it (optional)
            //             Permission::create([
            //                 'role_id' => $role->id,
            //                 'name' => $permName,
            //                 'create' => isset($permData['create']),
            //                 'view' => isset($permData['view']),
            //                 'edit' => isset($permData['edit']),
            //                 'delete' => isset($permData['delete']),
            //             ]);
            //         }
            //     }
            // }
            Alert::success('success', "Role Update Successfully");
            return redirect()->route('role.index');
    }
    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\role  $role
     * @return \Illuminate\Http\Response
     */
    public function destroy( $id)
    {
        $deleteRole = Role::find($id);
        // $deleteRole->delete();
        // return redirect()->route('role.index');
        $userData = User::where('role_id',$deleteRole->id)->get();
        // dd($userData);
        if($userData->count()>0)
        {
            // dd(true);
            Alert::error('opps!', 'Please Delete child Object First ');
            return redirect()->route('role.index');
        }
        //dd($deleteRole);

        else {
            $role = Role::all();
            if ($role->count()==1) {
                Alert::error('Opps!','This Action Can not Perform! Minimun 1 Role Required');
                return redirect()->back();
            }
            else{
                    if($id == 1){
                        Alert::error('Opps', "You Can't Delete this Role");
                        return redirect()->route('role.index');
                    }
                    else {
                        $perm = perm::where('role_id', $id)->get();
                        foreach ($perm as $value) {
                            $value->delete();
                        }
                        Role::where('id',$id)->delete();
                        Alert::success('Success', 'Role Deleted Successfully');
                        return  redirect()->route('role.index');
                    }
                }
            }
    }
}
