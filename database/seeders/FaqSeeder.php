<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\Faq;

class FaqSeeder extends Seeder
{
    public function run()
    {
        $items = [
            ['question'=>'Comment demander un prêt ?','answer'=>'Cliquez sur Obtenir un crédit et remplissez notre formulaire en ligne.','order'=>1],
            ['question'=>'Quels documents fournir ?','answer'=>'Pièce d\'identité, justificatif de domicile et justificatifs de revenus.','order'=>2],
            ['question'=>'Délais de versement','answer'=>'Les fonds sont versés à partir du 8ème jour après acceptation.','order'=>3],
        ];
        foreach($items as $it) Faq::create($it);
    }
}
