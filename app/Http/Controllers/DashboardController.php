<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Company;
use App\Models\ProductDetail;
use App\Models\Category;
use App\Models\Adhesive;
use App\Models\Zone;
use App\Models\Quotation;

class DashboardController extends Controller
{
    public function index() {
        // Get real statistics from the database
        $stats = [
            'total_companies' => Company::count(),
            'total_products' => ProductDetail::count(),
            'total_categories' => Category::count(),
            'total_adhesives' => Adhesive::count(),
            'total_zones' => Zone::count(),
            'total_quotations' => Quotation::count(),
        ];

        return view('dashboard', compact('stats'));
    }
}
