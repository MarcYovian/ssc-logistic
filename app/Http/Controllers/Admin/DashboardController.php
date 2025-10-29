<?php

namespace App\Http\Controllers\Admin;

use App\Models\AuthenticateLog;
use App\Models\User;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Count Data
        $total_users = count(User::all());
        $total_adminssc = count(User::where('role_id', 1)->get());
        $total_adminlog = count(User::where('role_id', 2)->get());
        $total_members = count(User::where('role_id', 3)->get());

        // Authenticate User Log
        $authenticate_logs = AuthenticateLog::latest()->take(5)->get();
        $login_logs = AuthenticateLog::latest()->get();

        return view('admin.dashboard.index', compact('total_users', 'total_adminssc', 'total_adminlog', 'total_members', 'authenticate_logs', 'login_logs'));
    }

    public function create()
    {
        //
    }

    public function store(Request $request)
    {
        //
    }

    public function show($id)
    {
        //
    }

    public function edit($id)
    {
        //
    }

    public function update(Request $request, $id)
    {
        //
    }

    public function destroy($id)
    {
        //
    }
}
