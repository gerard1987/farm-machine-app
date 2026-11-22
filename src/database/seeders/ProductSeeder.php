<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\ProductType;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * The products to seed, grouped by product type.
     *
     * @var array<string, array<int, array{name: string, amount: float, price: float, description: string, image_url: string}>>
     */
    private const PRODUCTS = [
        'Vlees' => [
            ['name' => 'Entrecote', 'amount' => 1000, 'price' => 40.00, 'description' => 'Mals en rijk gemarmerd stuk uit de rib, perfect om kort en heet te bakken of te grillen.', 'image_url' => '/images/products/entrecote.svg'],
            ['name' => 'Ribeye', 'amount' => 900, 'price' => 44.00, 'description' => 'Sappige ribeye met een mooie vetrand en veel smaak, ideaal voor de barbecue.', 'image_url' => '/images/products/ribeye.svg'],
            ['name' => 'Ossenhaas', 'amount' => 500, 'price' => 40.00, 'description' => 'Het malste stuk van het rund, heerlijk als tournedos of in zijn geheel geroosterd.', 'image_url' => '/images/products/ossenhaas.svg'],
            ['name' => 'Rosbief', 'amount' => 1000, 'price' => 40.00, 'description' => 'Mager en mals stuk om in zijn geheel te braden en daarna dun te snijden.', 'image_url' => '/images/products/rosbief.svg'],
            ['name' => 'Biefstuk', 'amount' => 150, 'price' => 18.00, 'description' => 'Klassieke biefstuk van eigen runderen, kort bakken voor een rosé kern.', 'image_url' => '/images/products/biefstuk.svg'],
            ['name' => 'Kogelbiefstuk', 'amount' => 750, 'price' => 16.00, 'description' => 'Magere biefstuk uit de bovenbil, betaalbaar en geschikt voor elke dag.', 'image_url' => '/images/products/kogelbiefstuk.svg'],
            ['name' => 'Hamburgers', 'amount' => 125, 'price' => 6.00, 'description' => 'Ambachtelijk gedraaide hamburgers van puur rundvlees, licht op smaak gebracht.', 'image_url' => '/images/products/hamburgers.svg'],
            ['name' => 'Worstjes', 'amount' => 1100, 'price' => 4.50, 'description' => 'Verse rundvleesworstjes, lekker uit de pan of van de barbecue.', 'image_url' => '/images/products/worstjes.svg'],
            ['name' => 'Tartaar', 'amount' => 125, 'price' => 11.33, 'description' => 'Fijngemalen mager rundvlees, ideaal als tartaar of voor een snelle maaltijd.', 'image_url' => '/images/products/tartaar.svg'],
            ['name' => 'Gehakt', 'amount' => 3500, 'price' => 6.25, 'description' => 'Rundergehakt van eigen runderen, voor gehaktballen, saus of ovenschotels.', 'image_url' => '/images/products/gehakt.svg'],
            ['name' => 'Magere lappen', 'amount' => 150, 'price' => 6.00, 'description' => 'Magere runderlappen om rustig te stoven tot ze heerlijk mals zijn.', 'image_url' => '/images/products/magere-lappen.svg'],
            ['name' => 'Sucadelappen', 'amount' => 200, 'price' => 11.20, 'description' => 'Sucadelappen met fijne bindweefseldraadjes, dé basis voor een klassiek stoofpotje.', 'image_url' => '/images/products/sucadelappen.svg'],
            ['name' => 'Riblappen', 'amount' => 400, 'price' => 12.23, 'description' => 'Doorregen riblappen die na lang stoven boterzacht en vol van smaak worden.', 'image_url' => '/images/products/riblappen.svg'],
        ],
        'Zuivel' => [
            ['name' => 'Melk', 'amount' => 1, 'price' => 1.75, 'description' => 'Verse volle melk van onze eigen koeien, dagelijks gekoeld en afgevuld.', 'image_url' => '/images/products/melk.svg'],
        ],
        'Kaas' => [
            ['name' => 'Kaas', 'amount' => 0.5, 'price' => 7.95, 'description' => 'Romige boerenkaas, op de boerderij gemaakt van rauwe melk en natuurlijk gerijpt.', 'image_url' => '/images/products/kaas.svg'],
        ],
        'Eieren' => [
            ['name' => 'Eieren', 'amount' => 6, 'price' => 2.50, 'description' => 'Verse scharreleieren van onze kippen, dagelijks geraapt.', 'image_url' => '/images/products/eieren.svg'],
        ],
    ];

    /**
     * Seed the products for the product types created by the ProductTypeSeeder.
     *
     * Existing products are updated by name, so the seeder can be run more than once.
     */
    public function run(): void
    {
        foreach (self::PRODUCTS as $productTypeName => $products) {
            $productType = ProductType::where('name', $productTypeName)->firstOrFail();

            foreach ($products as $product) {
                Product::updateOrCreate(
                    ['name' => $product['name'], 'product_type_id' => $productType->id],
                    [
                        'amount' => $product['amount'],
                        'price' => $product['price'],
                        'description' => $product['description'],
                        'image_url' => $product['image_url'],
                    ],
                );
            }
        }
    }
}
