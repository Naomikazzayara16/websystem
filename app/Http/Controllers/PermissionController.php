<?php

namespace App\Http\Controllers;

use App\Models\Permission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class PermissionController extends Controller
{
    public function index(){
        $user = Auth::user();
        $roleGuid = $user->roles->first()->guid;

        $data = Permission::whereNull('parent_id')
            ->with([
                'permission_access' => function ($query) use ($roleGuid) {
                    $query->leftJoin('role_has_permissions as rhp', function ($join) use ($roleGuid) {
                        $join->on('permissions.guid', '=', 'rhp.permission_guid')
                            ->where('rhp.role_guid', '=', $roleGuid);
                    })
                    ->select('permissions.guid', 'permissions.name', 'permissions.guard_name', 'permissions.url_path',
                            'rhp.is_create', 'rhp.is_read', 'rhp.is_update',
                            'rhp.is_delete', 'rhp.is_custom1', 'rhp.is_custom2',
                            'rhp.is_custom3', 'rhp.is_custom4', 'rhp.is_custom5');
                },
                'sub_menu' => function ($query) use ($roleGuid) {
                    $query->with([
                        'permission_access' => function ($query) use ($roleGuid) {
                            $query->leftJoin('role_has_permissions as rhp', function ($join) use ($roleGuid) {
                                $join->on('permissions.guid', '=', 'rhp.permission_guid')
                                    ->where('rhp.role_guid', '=', $roleGuid);
                            })
                            ->select('permissions.guid','permissions.name', 'permissions.guard_name', 'permissions.url_path',
                                    'rhp.is_create', 'rhp.is_read', 'rhp.is_update',
                                    'rhp.is_delete', 'rhp.is_custom1', 'rhp.is_custom2',
                                    'rhp.is_custom3', 'rhp.is_custom4', 'rhp.is_custom5');
                        },
                        'sub_menu' => function ($query) use ($roleGuid) {
                            $query->with([
                                'permission_access' => function ($query) use ($roleGuid) {
                                    $query->leftJoin('role_has_permissions as rhp', function ($join) use ($roleGuid) {
                                        $join->on('permissions.guid', '=', 'rhp.permission_guid')
                                            ->where('rhp.role_guid', '=', $roleGuid);
                                    })
                                    ->select('permissions.guid', 'permissions.name', 'permissions.guard_name', 'permissions.url_path',
                                            'rhp.is_create', 'rhp.is_read', 'rhp.is_update',
                                            'rhp.is_delete', 'rhp.is_custom1', 'rhp.is_custom2',
                                            'rhp.is_custom3', 'rhp.is_custom4', 'rhp.is_custom5');
                                }
                            ])
                            ->orderBy('order_number', 'asc'); // Urutkan sub-sub_menu (level 3) berdasarkan order_number
                        }
                    ])
                    ->orderBy('order_number', 'asc'); // Urutkan sub_menu (level 2) berdasarkan order_number
                }
            ])
            ->orderBy('order_number', 'asc') // Urutkan parent menu (level 1) berdasarkan order_number
            ->paginate(10);

        return view('dashboard.navigation.index', compact('data'));
    }

    public function viewAdd(){

        //LIST PARENT FOT DROPDOWN
        $parent = Permission::where(['is_label' => false, 'has_page' => false ])->get();

        return view('dashboard.navigation.insert', compact('parent'));
    }

    public function viewEdit($guid){
        //LIST PARENT FOT DROPDOWN
        $parent = Permission::where(['is_label' => false, 'has_page' => false ])->get();

        $navbar = Permission::where('guid' , $guid)->first();
        return view('dashboard.navigation.edit', compact('navbar', 'parent'));
    }

    public function addData(Request $request){
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|unique:permissions,name',
            'icon' => 'nullable|string|max:255',
            'navbar_text' => 'required|string|max:255',
            'has_page' => 'required',
            'order_number' => 'required|integer',
            'url_path' => 'nullable|string|max:255',
            'slug' => 'required|string|max:255',
            'is_label' => 'required',
            'navbar_level' => 'required|integer|min:1|max:3',
            'parent_id' => 'nullable|exists:permissions,sidebar_menu_id'
        ], MessagesController::messages());

        if($validator->fails()){
            return back()->with('errors', $validator->errors()->first())->withInput();
        }

        /// VALIDATE LEVEL SIDEBAR
       $level_sidebar = $request->input('navbar_level');

       if ($level_sidebar > 1 && !$request->filled('parent_id')) {
           return back()->with('errors', 'Parent ID is required when level sidebar is greater than 1.')->withInput();
       }

       if ($request->filled('parent_id') && $level_sidebar == 1) {
            return back()->with('errors', 'Level sidebar cannot be 1 when parent ID is provided.')->withInput();
       }

       if ($level_sidebar == 3 && $request->filled('parent_id')) {
           $parentSidebar = Permission::where('sidebar_menu_id', $request->input('parent_id'))->first();

           if ($parentSidebar && $parentSidebar->level_sidebar == 1) {
               return back()->with('errors', 'A Level sidebar 3 cannot have A level 1 Parent Sidebar.')->withInput();
           }
           if ($parentSidebar && $parentSidebar->level_sidebar == 3) {
               return back()->with('errors', 'Parent sidebar cannot have the same level (level 3) when current sidebar is level 3.')->withInput();
           }
       }

       if ($level_sidebar == 2 && $request->filled('parent_id')) {
           $parentSidebar = Permission::where('sidebar_menu_id', $request->input('parent_id'))->first();

           if ($parentSidebar && $parentSidebar->level_sidebar == 2) {
               return back()->with('errors', 'Parent sidebar cannot have the same level (level 2) when current sidebar is level 2.')->withInput();
           }
           if ($parentSidebar && $parentSidebar->level_sidebar == 3) {
               return back()->with('errors', 'Parent sidebar cannot have level 3 when current sidebar is level 2.')->withInput();
           }
       }

        $codePrefix = 'MENU-';
        $lastCode = Permission::where('code', 'like', "$codePrefix%")
            ->orderBy('code', 'desc')
            ->value('code');

        if ($lastCode) {
            $lastNumber = intval(substr($lastCode, strlen($codePrefix)));
            $newCode = $codePrefix . str_pad($lastNumber + 1, 3, '0', STR_PAD_LEFT);
        } else {
            $newCode = $codePrefix . '001';
        }
        $maxId = Permission::max('sidebar_menu_id');
        $newId = $maxId ? $maxId + 1 : 1;

        $maxOrderNumber = Permission::where('level_sidebar', $level_sidebar)->max('order_number');
        $orderNumber = $maxOrderNumber ? $maxOrderNumber + 1 : 1;

        // Simpan data permission baru
        $permission = new Permission();
        $permission->name = $request->input('name');
        $permission->sidebar_menu_id = $newId;
        $permission->code = $newCode;
        $permission->text_sidebar = $request['navbar_text'];
        $permission->icon = $request['icon'];
        $permission->has_page = filter_var($request['has_page'], FILTER_VALIDATE_BOOLEAN);
        $permission->is_label = filter_var($request['is_label'], FILTER_VALIDATE_BOOLEAN);
        $permission->url_path = $request['url_path'];
        $permission->slug = $request['slug'];
        $permission->level_sidebar = $request['navbar_level'];
        $permission->order_number = $request['order_number'];
        $permission->parent_id = $request['parent_id'];
        $permission->created_by = $request->user()->guid;
        $permission->guard_name = "web";
        $permission->has_create = isset($request['has_create']) ? filter_var($request['has_create'], FILTER_VALIDATE_BOOLEAN) : false;
        $permission->has_read = isset($request['has_read']) ? filter_var($request['has_read'], FILTER_VALIDATE_BOOLEAN) : false;
        $permission->has_update = isset($request['has_update']) ? filter_var($request['has_update'], FILTER_VALIDATE_BOOLEAN) : false;
        $permission->has_delete = isset($request['has_delete']) ? filter_var($request['has_delete'], FILTER_VALIDATE_BOOLEAN) : false;
        $permission->has_custom1 = isset($request['has_custom1']) ? filter_var($request['has_custom1'], FILTER_VALIDATE_BOOLEAN) : false;
        $permission->has_custom2 = isset($request['has_custom2']) ? filter_var($request['has_custom2'], FILTER_VALIDATE_BOOLEAN) : false;
        $permission->has_custom3 = isset($request['has_custom3']) ? filter_var($request['has_custom3'], FILTER_VALIDATE_BOOLEAN) : false;
        $permission->has_custom4 = isset($request['has_custom4']) ? filter_var($request['has_custom4'], FILTER_VALIDATE_BOOLEAN) : false;
        $permission->has_custom5 = isset($request['has_custom5']) ? filter_var($request['has_custom5'], FILTER_VALIDATE_BOOLEAN) : false;
        $permission->save();

        return redirect()->route('navbar.get.data')->with('success', 'updated data successfully');
    }

    public function editData(Request $request) {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string',
            'icon' => 'nullable|string|max:255',
            'navbar_text' => 'required|string|max:255',
            'has_page' => 'required',
            'order_number' => 'required|integer',
            'url_path' => 'nullable|string|max:255',
            'slug' => 'required|string|max:255',
            'is_label' => 'required',
            'navbar_level' => 'required|integer|min:1|max:3',
            'parent_id' => 'nullable|exists:permissions,sidebar_menu_id'
        ]);

        if($validator->fails()){
            return back()->with('errors', $validator->errors()->first())->withInput();
        }

        // GET DATA
        $data = Permission::where('guid', '=', $request['guid'])->first();

        if (!isset($data)) {
            return back()->with('errors', 'Data not found')->withInput();
        }

         $level_sidebar = $request->input('navbar_level');

        if ($request->filled('parent_id')) {

            $parentSidebar = Permission::where('sidebar_menu_id', $request->input('parent_id'))->first();

            if ($parentSidebar) {
                // Set level_sidebar based on parent level
                $level_sidebar = $parentSidebar->level_sidebar + 1;
                if ($level_sidebar > 3) {
                    return back()->with('errors', 'Level sidebar cannot be greater than 3.')->withInput();
                }

                // Ensure a level 3 sidebar cannot have a level 3 parent
                if ($level_sidebar == 3 && $parentSidebar->level_sidebar == 3) {
                    return back()->with('errors', 'Parent sidebar cannot have the same level (level 3) when current sidebar is level 3.')->withInput();
                }

                // Ensure a level 2 sidebar cannot have a level 2 or 3 parent
                if ($level_sidebar == 2 && ($parentSidebar->level_sidebar == 2 || $parentSidebar->level_sidebar == 3)) {
                    return back()->with('errors', 'Parent sidebar cannot have level 2 or 3 when current sidebar is level 2.')->withInput();
                }
            }
        } else if(!empty($data->parent_id) && empty($request->input('parent_id')) && ($level_sidebar == 2 || $level_sidebar == 3)){
            return back()->with('errors', 'Parent sidebar cannot be null when current sidebar is level 2 or 3')->withInput();
        }
        else{
            $level_sidebar = 1;
        }

        // UPDATE DATA
        $data->name = $request->input('name');
        $data->text_sidebar = $request->input('navbar_text');
        $data->icon = $request->input('icon');
        $data->has_page = filter_var($request->input('has_page'), FILTER_VALIDATE_BOOLEAN);
        $data->is_label = filter_var($request->input('is_label'), FILTER_VALIDATE_BOOLEAN);
        $data->url_path = $request->input('url_path');
        $data->slug = $request->input('slug');
        $data->level_sidebar = $level_sidebar;
        $data->order_number = $request->input('order_number');
        $data->parent_id = $request->input('parent_id');
        $data->updated_by = $request->user()->guid;
        $data->has_create = isset($request['has_create']) ? filter_var($request['has_create'], FILTER_VALIDATE_BOOLEAN) : false;
        $data->has_read = isset($request['has_read']) ? filter_var($request['has_read'], FILTER_VALIDATE_BOOLEAN) : false;
        $data->has_update = isset($request['has_update']) ? filter_var($request['has_update'], FILTER_VALIDATE_BOOLEAN) : false;
        $data->has_delete = isset($request['has_delete']) ? filter_var($request['has_delete'], FILTER_VALIDATE_BOOLEAN) : false;
        $data->has_custom1 = isset($request['has_custom1']) ? filter_var($request['has_custom1'], FILTER_VALIDATE_BOOLEAN) : false;
        $data->has_custom2 = isset($request['has_custom2']) ? filter_var($request['has_custom2'], FILTER_VALIDATE_BOOLEAN) : false;
        $data->has_custom3 = isset($request['has_custom3']) ? filter_var($request['has_custom3'], FILTER_VALIDATE_BOOLEAN) : false;
        $data->has_custom4 = isset($request['has_custom4']) ? filter_var($request['has_custom4'], FILTER_VALIDATE_BOOLEAN) : false;
        $data->has_custom5 = isset($request['has_custom5']) ? filter_var($request['has_custom5'], FILTER_VALIDATE_BOOLEAN) : false;
        $data->save();

        return redirect()->route('navbar.get.data')->with('success', 'updated data successfully');
    }

    public function deleteData($guid)
    {
        $data = Permission::where('guid', $guid)->first();

        if (!$data) {
            return back()->with('errors', 'Data not found');
        }

        $data->delete();

        return redirect()->route('navbar.get.data')->with('success', 'deleted data successfully');
    }
}
