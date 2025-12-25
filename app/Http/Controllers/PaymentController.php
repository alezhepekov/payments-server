<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Ramsey\Uuid\Uuid;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use PDOException;
use App\Models\Payment;

class PaymentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $payments = [];
        try {
            $query = 'SELECT "uuid", "amount", "currency", "status", "created_at" FROM "public"."payments"';
            $result = DB::select($query, []);

            while ($paymentDB = $result->fetchRow()) {
                $payment = new Payment;
                $payment->$uuid = $paymentDB[0];
                $payment->$amount = $paymentDB[1];
                $payment->$currency = $paymentDB[2];
                $payment->$status = $paymentDB[3];
                $payment->$created_at = $paymentDB[4];
                array_push($payments, $payment);
            }
            return response()->json([
                    'payments' => $payments
                ], 200);
        } catch (PDOException $e) {
            error_log('Database error: ' . $e->getMessage());
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $uuid = $request->get('uuid') ? $request->get('uuid') : Uuid::uuid4();
        try {
            $query = 'INSERT INTO "public"."payments" ("uuid", "amount", "currency", "status", "created_at") VALUES (?, ?, ?, ?, ?) returning "uuid"';
            DB::insert($query, [
                '\'' . $uuid . '\'',
                $request->get('amount') ? $request->get('amount') : 0,
                $request->get('currency') ? '\'' . $request->get('currency') . '\'' : 'RUB',
                $request->get('status') ? '\'' . $request->get('status') . '\'' : 'pending',
                $request->get('created_at') ? '\'' . $request->get('created_at') . '\'': '\'' . Carbon::now()->toISOString() . '\''
            ]);
        } catch (PDOException $e) {
            error_log('Database error: ' . $e->getMessage());
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()], 500);
        }

        return response()->json([
            'payment_uuid' => $uuid
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        try {
            $query = 'SELECT "uuid", "amount", "currency", "status", "created_at" FROM "public"."payments" WHERE "uuid" = ?';
            $result = DB::select($query, [
                '\'' . $id . '\''
            ]);

            if (count($result) == 0) {
               return response()->json([
                    'status' => 'error',
                    'message' => 'Not found'
                ], 404);
            }

            while ($paymentDB = $result->fetchRow()) {
                $payment = new Payment;
                $payment->$uuid = $paymentDB[0];
                $payment->$amount = $paymentDB[1];
                $payment->$currency = $paymentDB[2];
                $payment->$status = $paymentDB[3];
                $payment->$created_at = $paymentDB[4];
                return response()->json([
                    'uuid' => $uuid,
                    'amount' => $amount,
                    'currency' => $currency,
                    'status' => $status,
                    'created_at' => $created_at
                ], 200);
            }
        } catch (PDOException $e) {
            error_log('Database error: ' . $e->getMessage());
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        try {
            $query = 'UPDATE "public"."payments" SET "amount" = ?, "currency" = ?, "status" = ?, "created_at" = ? WHERE "uuid" = ?';
            DB::update($query, [
                $request->get('amount') ? $request->get('amount') : 0,
                $request->get('currency') ? '\'' . $request->get('currency') . '\'' : 'RUB',
                $request->get('status') ? '\'' . $request->get('status') . '\'' : 'pending',
                $request->get('created_at') ? '\'' . $request->get('created_at') . '\'': '\'' . Carbon::now()->toISOString() . '\'',
                '\'' . $id . '\''
            ]);

            return response()->json([
                'status' => 'success'
            ], 200);
        } catch (PDOException $e) {
            error_log('Database error: ' . $e->getMessage());
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
         try {
            $query = 'DELETE FROM "public"."payments" WHERE "uuid" = ?';
            DB::delete($query, [
                '\'' . $id . '\''
            ]);

            return response()->json([
                'status' => 'success'
            ], 200);
        } catch (PDOException $e) {
            error_log('Database error: ' . $e->getMessage());
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Payments processing.
     */
    public function process(Request $request, string $id)
    {
        try {
            $query = 'SELECT "uuid", "amount", "currency", "status", "created_at" FROM "public"."payments" WHERE "uuid" = ?';
            $result = DB::select($query, [
                '\'' . $id . '\''
            ]);

            if (count($result) == 0) {
               return response()->json([
                    'status' => 'error',
                    'message' => 'Not found'
                ], 404);
            }

            while ($paymentDB = $result->fetchRow()) {
                $payment = new Payment;
                $payment->$uuid = $paymentDB[0];
                $payment->$amount = $paymentDB[1];
                $payment->$currency = $paymentDB[2];
                $payment->$status = $paymentDB[3];
                $payment->$created_at = $paymentDB[4];
                if ($payment->$status == 'pending') {
                    $payment->$status = $request->get('status') ? 'success' : 'failed';
                    try {
                        $query = 'UPDATE "public"."payments" SET "status" = ? WHERE "uuid" = ?';
                        DB::update($query, [
                            $payment->$status,
                            '\'' . $id . '\''
                        ]);

                        return response()->json([
                            'uuid' => $payment->$uuid,
                            'amount' => $payment->$amount,
                            'currency' => $payment->$currency,
                            'status' => $$payment->$status,
                            'created_at' => $payment->$created_at
                        ], 200);
                    } catch (PDOException $e) {
                        error_log('Database error: ' . $e->getMessage());
                        return response()->json([
                            'status' => 'error',
                            'message' => $e->getMessage()
                        ], 500);
                    }
                }
            }
        } catch (PDOException $e) {
            error_log('Database error: ' . $e->getMessage());
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 500);
        }
    }
}
