<?php

namespace Database\Seeders;

use App\Models\Style;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class StylesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $style = new Style();
        $style2 = new Style();
        $style3 = new Style();
        $style4 = new Style();
        $style->name = 'Salsa';
        $style->description = 'Estilo de baile que me gusta mucho';
        $style->musical_instruments = 'Timbal, Bongó, Güiro, Cencerro';
        $style->origins = 'Son cubano';
        $style->origin_date = date("d-m-y");
        $style->save();
        $style2->name = 'Mambo';
        $style2->description = 'Mi estilo favorito';
        $style2->musical_instruments = 'trompeta, saxofón, trombón, timbales, bongó, conga, maracas, güiro, contrabajo, piano, cencerro, clave';
        $style2->origins = 'Danzón, Son montuo';
        $style2->origin_date = date("d-m-y");
        $style2->save();
        $style3->name = 'Bachata';
        $style3->description = 'Que nunca falte la bachata';
        $style3->musical_instruments = 'Guitarra, güira, bajo eléctrico, bongó, conga, saxofón, timbales';
        $style3->origins = 'Bolero';
        $style3->origin_date = date("d-m-y");
        $style3->save();
        $style4->name = 'Kizomba';
        $style4->description = 'Bailandolo con la indicada se conviete en uno de los mejores estilos';
        $style4->musical_instruments = 'Batería, bajo, guitarras, ndungu, dicanza o reco-reco, hungu, posteriormente cajas de ritmos y sintetizadores';
        $style4->origins = 'Zouk';
        $style4->origin_date = date("d-m-y");
        $style4->save();
    }
}
