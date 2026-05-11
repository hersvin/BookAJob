<?php

namespace App\Http\Controllers;

use stdClass;
use App\Models\SideMenuBar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

class SideMenuBarController extends Controller
{
    public function getSideNav()
    {
        $sideMenuBar = SideMenuBar::getQuery()
            ->select('id', 'menu_bar_desc', 'icon', 'type_title',);

        $datas = new stdClass();
        $URid = Auth::user()->user_role;

        $datas->admin = SideMenuBar::getQuery()->where('type_title', 'admin')
            ->when(!Auth::user()->isAdmin, function ($query) {
                $query->join('check_access_roles', 'side_menu_bar.id', 'check_access_roles.side_menu_bar_id');

                $user_role_id = Auth::user()->user_role;

                return $query->where('check_access_roles.role_id', $user_role_id);
            })
            ->get();


        $datas->general = SideMenuBar::getQuery()->where('type_title', 'general')
            ->when(!Auth::user()->isAdmin, function ($query) {
                $query->join('check_access_roles', 'side_menu_bar.id', 'check_access_roles.side_menu_bar_id');

                $user_role_id = Auth::user()->user_role;

                return $query->where('check_access_roles.role_id', $user_role_id);
            })
            ->where(function ($query) {
                if (Auth::user()->isAdmin) {
                    $query->whereNotIn('side_menu_bar.id', [1, 3]);
                }
            })
            ->get();


        return response()->json(array($datas));
    }
}