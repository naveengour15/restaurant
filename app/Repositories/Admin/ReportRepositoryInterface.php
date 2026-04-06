<?php

namespace App\Repositories\Admin;
use Illuminate\Http\Request;

interface ReportRepositoryInterface
{
    public function index(Request $request);
    public function orderReport(Request $request);
    public function salesReport(Request $request);
    public function customerReport(Request $request);
    public function auditReport(Request $request);
    public function tableReport(Request $request);
    public function getCustomers();
    public function getPaymentMethods();
    public function getCategories();
}