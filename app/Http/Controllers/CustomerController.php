<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class CustomerController extends Controller
{
    /** Customer Accounts page (/customers). */
    public function index(): View
    {
        // Temporary data source: a static PHP array (to be replaced by a database later).
        $customers = [
            ['id' => 1, 'name' => 'Maria Santos',    'email' => 'maria.santos@example.com',    'phone' => '0917-123-4567', 'status' => 'Active'],
            ['id' => 2, 'name' => 'Juan Dela Cruz',  'email' => 'juan.delacruz@example.com',   'phone' => '0918-234-5678', 'status' => 'Active'],
            ['id' => 3, 'name' => 'Ana Reyes',       'email' => 'ana.reyes@example.com',       'phone' => '0919-345-6789', 'status' => 'Inactive'],
            ['id' => 4, 'name' => 'Carlos Garcia',   'email' => 'carlos.garcia@example.com',   'phone' => '0920-456-7890', 'status' => 'Active'],
            ['id' => 5, 'name' => 'Liza Mendoza',    'email' => 'liza.mendoza@example.com',    'phone' => '0921-567-8901', 'status' => 'Active'],
            ['id' => 6, 'name' => 'Paolo Villanueva', 'email' => 'paolo.villanueva@example.com', 'phone' => '0922-678-9012', 'status' => 'Inactive'],
        ];

        return view('customers.index', ['title' => 'Customer Accounts', 'customers' => $customers]);
    }
}
