<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Default: walang tasks
        $myTasks = collect();

        // Kung gusto mong may "myTasks" din ang ilang roles:
        if (in_array($user->role, [
            User::ROLE_HR,
            User::ROLE_NORMAL_EMPLOYEE,
            User::ROLE_EXECUTIVES,
            User::ROLE_PROJECT_MANAGER,
        ])) {
            // lahat ng tasks na naka-assign sa current user via pivot (task_user)
            $myTasks = $user->tasksAsAssignee()
                ->with(['assigner'])   // para may pangalan ng nag-assign
                ->latest()
                ->get();
        }

        switch ($user->role) {
            case User::ROLE_ADMIN:
                return view('dashboards.admin', [
                    'user'    => $user,
                    // kung ayaw mo makita ng admin yung myTasks, puwede mo ring alisin
                    'myTasks' => $myTasks,
                ]);

            case User::ROLE_EXECUTIVES:
                return view('dashboards.executives', [
                    'user'    => $user,
                    'myTasks' => $myTasks,
                ]);

            case User::ROLE_HR:
                return view('dashboards.hr', [
                    'user'    => $user,
                    'myTasks' => $myTasks,
                ]);

            case User::ROLE_ACCOUNTING:
                return view('dashboards.accounting', [
                    'user'    => $user,
                    'myTasks' => $myTasks,
                ]);

            case User::ROLE_PROJECT_MANAGER:
                return view('dashboards.project_manager', [
                    'user'    => $user,
                    'myTasks' => $myTasks,
                ]);

            case User::ROLE_VISITOR:
                return view('dashboards.visitor', [
                    'user'    => $user,
                    'myTasks' => $myTasks,
                ]);

            case User::ROLE_NORMAL_EMPLOYEE:
            default:
                return view('dashboards.employee', [
                    'user'    => $user,
                    'myTasks' => $myTasks,
                ]);
        }
    }
}
