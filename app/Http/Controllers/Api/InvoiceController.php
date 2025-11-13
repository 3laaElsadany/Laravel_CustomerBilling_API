<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Filters\InvoiceFilter;
use App\Models\Invoice;
use App\Http\Requests\BulkStoreInvoiceRequest;
use App\Http\Resources\InvoiceResource;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{

    public function index(Request $request)
    {
        $filter = new InvoiceFilter();
        $queryItems = $filter->transform($request);

        if (count($queryItems) == 0) {
            return InvoiceResource::collection(Invoice::paginate());
        } else {
            $invoice = Invoice::where($queryItems)->paginate();
            return InvoiceResource::collection($invoice->appends($request->query()));
        }
    }

    public function bulkInsert(BulkStoreInvoiceRequest $request)
    {
        $data = $request->validated();
        $invoices = [];
        foreach ($data as $item) {
            $invoices[] = [
                'customer_id' => $item['customerId'],
                'amount' => $item['amount'],
                'status' => strtoupper($item['status']),
                'billed_date' => $item['billedDate'],
                'paid_date' => $item['paidDate'] ?? null,
                'created_at' => now(),
                'updated_at' => now()
            ];
        }
        Invoice::insert($invoices);
        return response()->json(['message' => 'Bulk insert successful'], 201);
    }

    public function show(Invoice $invoice)
    {
        return new InvoiceResource($invoice);
    }
}
