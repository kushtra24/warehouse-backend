<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Shipment;
use App\Models\Invoice;
use App\Models\Supplier;
use App\Models\Client;
use App\Models\Product;

class DashboardController extends Controller
{
    public function getDashboardData(Request $request)
    {
        $user = $request->user();
        $companyId = $user->company_id;

        $usersCount = User::where('company_id', $companyId)->count();
        $shipmentsCount = Shipment::where('company_id', $companyId)->count();
        $invoicesCount = Invoice::where('company_id', $companyId)->count();
        $suppliersCount = Supplier::where('company_id', $companyId)->count();
        $clientsCount = Client::where('company_id', $companyId)->count();
        $productsCount = Product::where('company_id', $companyId)->count();

        return response()->json([
            'message' => 'Dashboard data fetched successfully',
            'data' => [
                'users_count' => $usersCount,
                'shipments_count' => $shipmentsCount,
                'invoices_count' => $invoicesCount,
                'suppliers_count' => $suppliersCount,
                'clients_count' => $clientsCount,
                'products_count' => $productsCount,
            ]
        ]);
    }
}
