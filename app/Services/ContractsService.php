<?php
namespace App\Services;

use App\Models\Contract;
use Illuminate\Support\Str;
class ContractsService
{
    public function getContracts(array $data)
    {
        $query = Contract::query();

        $query->when($data['search']?? null, function($query,$search){
            $query->where('cont_code','like',"%$search%")
                ->orWhereHas('client', function($query) use ($search){
                    $query->where('cli_name','like',"%$search%");
                })
                ->orWhereHas('commercialSpace', function($query) use ($search){
                    $query->where('cs_code','like',"%$search%");
                });
        });

        return $query->paginate(10);
    }

    public function createContract(array $data)
    {
        $ccCode = $this->generateCodeContract();
        $contract = Contract::create([
            'cont_code' => $ccCode,
            'cont_slug' => Str::slug($ccCode),
            'cs_id' => $data['csId'],
            'cli_id' => $data['cliId'],
            'user_id' => auth()->id(),
            'cont_signature_date' => $data['contSignatureDate'],
            'cont_start_date' => $data['contStartDate'],
            'cont_end_date' => $data['contEndDate'],
            'cont_monthly_amount' => $data['contMonthlyAmount'],
            'cont_guarantee_amount' => $data['contGuaranteeAmount'],
            'cont_document_path' => isset($data['contDocument'])
                ? $data['contDocument']->store('contracts', 'public')
                : null,
            'cont_observations' => $data['contObservations'] ?? null,
            'cont_payment_day' => $data['contPaymentDay'],
        ]);

        $contract->commercialSpace()->update([
            'cs_status' => 'ALQUILADO',
        ]);

        return $contract;

    }


    private function generateCodeContract(): string{
        do {
            $code = 'CC'.random_int(1000000, 9999999);
        } while (Contract::where('cont_code', $code)->exists());

        return $code;
    }


}



?>