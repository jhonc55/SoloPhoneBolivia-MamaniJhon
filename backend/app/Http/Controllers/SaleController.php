<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SaleController extends Controller
{
    public function index()
    {
        return Sale::with([
            'customer',
            'user',
            'details.product'
        ])->latest()->get();
    }

    public function store(Request $request)
    {
        DB::beginTransaction();

        try {

            $sale = Sale::create([
                'customer_id' => $request->customer_id,
                'user_id' => $request->user_id,
                'invoice_number' => 'FAC-' . time(),
                'sale_date' => now(),
                'total' => $request->total,
                'payment_method' => $request->payment_method,
                'status' => true,
            ]);

            foreach ($request->details as $item) {

                $product = Product::findOrFail($item['product_id']);

                if ($product->stock < $item['quantity']) {
                    throw new \Exception(
                        "Stock insuficiente para {$product->name}"
                    );
                }

                SaleDetail::create([
                    'sale_id' => $sale->id,
                    'product_id' => $product->id,
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'subtotal' => $item['subtotal'],
                ]);

                $product->decrement(
                    'stock',
                    $item['quantity']
                );
            }

            DB::commit();

            return response()->json([
                'message' => 'Venta registrada correctamente',
                'sale' => $sale->load(
                    'customer',
                    'details.product'
                )
            ], 201);

        } catch (\Exception $e) {

            DB::rollBack();

            return response()->json([
                'message' => $e->getMessage()
            ], 400);
        }
    }
        public function salesByMonth()
    {
        $sales = \App\Models\Sale::selectRaw("
            EXTRACT(MONTH FROM sale_date) as month,
            SUM(total) as total
        ")
        ->groupBy('month')
        ->orderBy('month')
        ->get();

        return response()->json($sales);
    }

    public function receipt(Sale $sale)
    {
        $sale->load([
            'customer',
            'user',
            'details.product'
        ]);

        $pdf = Pdf::loadView(
            'pdf.receipt',
            compact('sale')
        );

        return $pdf->stream(
            'recibo-' . $sale->invoice_number . '.pdf'
        );
    }
    public function dailyReport()
    {
        $sales = Sale::whereDate(
            'sale_date',
            Carbon::today()
        )
        ->with('customer')
        ->get();

        return response()->json([
            'total_sales' => $sales->count(),
            'revenue' => $sales->sum('total'),
            'sales' => $sales
        ]);
    }

    public function weeklyReport()
    {
        $sales = Sale::whereBetween(
            'sale_date',
            [
                Carbon::now()->startOfWeek(),
                Carbon::now()->endOfWeek()
            ]
        )
        ->with('customer')
        ->get();

        return response()->json([
            'total_sales' => $sales->count(),
            'revenue' => $sales->sum('total'),
            'sales' => $sales
        ]);
    }

    public function monthlyReport()
    {
        $sales = Sale::whereMonth(
            'sale_date',
            Carbon::now()->month
        )
        ->whereYear(
            'sale_date',
            Carbon::now()->year
        )
        ->with('customer')
        ->get();

        return response()->json([
            'total_sales' => $sales->count(),
            'revenue' => $sales->sum('total'),
            'sales' => $sales
        ]);
    }

    private function exportCsv($sales, $filename)
    {
        $response = new StreamedResponse(function () use ($sales) {

            $handle = fopen('php://output', 'w');

            fputcsv($handle, [
                'Factura',
                'Cliente',
                'Fecha',
                'Metodo Pago',
                'Total'
            ]);

            foreach ($sales as $sale) {

                fputcsv($handle, [
                    $sale->invoice_number,
                    ($sale->customer->first_name ?? '') . ' ' .
                    ($sale->customer->last_name ?? ''),
                    $sale->sale_date,
                    $sale->payment_method,
                    $sale->total
                ]);

            }

            fclose($handle);
        });

        $response->headers->set(
            'Content-Type',
            'text/csv'
        );

        $response->headers->set(
            'Content-Disposition',
            "attachment; filename={$filename}"
        );

        return $response;
    }

    public function dailyCsv()
    {
        $sales = Sale::with('customer')
            ->whereDate(
                'sale_date',
                Carbon::today()
            )
            ->get();

        return $this->exportCsv(
            $sales,
            'ventas_diarias.csv'
        );
    }

    public function weeklyCsv()
    {
        $sales = Sale::with('customer')
            ->whereBetween(
                'sale_date',
                [
                    Carbon::now()->startOfWeek(),
                    Carbon::now()->endOfWeek()
                ]
            )
            ->get();

        return $this->exportCsv(
            $sales,
            'ventas_semanales.csv'
        );
    }

    public function monthlyCsv()
    {
        $sales = Sale::with('customer')
            ->whereMonth(
                'sale_date',
                Carbon::now()->month
            )
            ->whereYear(
                'sale_date',
                Carbon::now()->year
            )
            ->get();

        return $this->exportCsv(
            $sales,
            'ventas_mensuales.csv'
        );
    }
}