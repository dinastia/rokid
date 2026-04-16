<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run()
    {
        \App\Models\Product::firstOrCreate(
            ['slug' => 'rokid-ai-glass'],
            [
                'name'        => 'Rokid AI Glass',
                'slug'        => 'rokid-ai-glass',
                'description' => 'O Rokid AI Glass é o primeiro óculos com inteligência artificial generativa integrada: assistente GPT-4o sempre presente, display Micro-OLED de alta resolução e design ultraleve de apenas 49g. Veja, ouça e interaja com o mundo de uma forma totalmente nova.',
                'features'    => "- Assistente IA com GPT-4o integrado\n- Display Micro-OLED 1080p por olho\n- Brilho até 2000 nits\n- Campo de visão: 46°\n- Peso: 49g\n- Câmera 12MP com visão computacional\n- Microfones duplos com cancelamento de ruído\n- Alto-falantes diretivos embutidos\n- Bateria: até 4h de uso\n- Conexão Bluetooth 5.3 + USB-C\n- Compatível com Android e iOS",
                'price'       => 4999.00,
                'stock'       => 100,
                'image'       => '/images/rokid-ai-glass.jpg',
                'color'       => 'Glacier White',
                'active'      => true,
            ]
        );
    }
}
