<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class UserController extends Controller
{
    /** User Accounts page (/users). */
    public function index(): View
    {
        // Temporary data source: a static PHP array (to be replaced by a database later).
        $users = [
            ['id' => 1, 'name' => 'Admin User',      'email' => 'admin@pos.test',   'role' => 'Administrator', 'status' => 'Active'],
            ['id' => 2, 'name' => 'Rhea Ramos',      'email' => 'rhea@pos.test',    'role' => 'Manager',       'status' => 'Active'],
            ['id' => 3, 'name' => 'Miguel Torres',   'email' => 'miguel@pos.test',  'role' => 'Cashier',       'status' => 'Active'],
            ['id' => 4, 'name' => 'Sofia Navarro',   'email' => 'sofia@pos.test',   'role' => 'Cashier',       'status' => 'Inactive'],
            ['id' => 5, 'name' => 'Daniel Cruz',     'email' => 'daniel@pos.test',  'role' => 'Inventory Clerk', 'status' => 'Active'],
            ['id' => 6, 'name' => 'Grace Lim',       'email' => 'grace@pos.test',   'role' => 'Cashier',       'status' => 'Active'],
        ];

        return view('users.index', ['title' => 'User Accounts', 'users' => $users]);
    }
}
