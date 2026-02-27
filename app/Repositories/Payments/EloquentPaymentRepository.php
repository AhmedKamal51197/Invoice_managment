<?php 
namespace App\Repositories\Payments;

use App\Models\Payment;

class EloquentPaymentRepository implements PaymentRepositoryInterface
{
    public function all()
    {
        return Payment::all();
    }
    public function find(int $id)
    {
        return Payment::find($id);
    }
    public function create(array $data)
    {
        return Payment::create($data);
    }
    public function update(int $id, array $data)
    {
        $payment = $this->find($id);
        if (!$payment) {
            return false;
        }
        return $payment->update($data);
    }
    public function delete(int $id)
    {
        $payment = $this->find($id);
        if (!$payment) {
            return false;
        }
        return $payment->delete();
    }
}