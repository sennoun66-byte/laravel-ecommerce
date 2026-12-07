<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class ShopSeeder extends Seeder
{
    public function run(): void
    {
        User::forceCreate([
            'name' => 'Admin', 'email' => 'admin@example.com',
            'password' => Hash::make('password'), 'role' => 'admin',
        ]);

        User::forceCreate([
            'name' => 'Client', 'email' => 'client@example.com',
            'password' => Hash::make('password'), 'role' => 'customer',
        ]);

        // Catégorie => [description, emoji, produits [nom, description, prix, stock, emoji]]
        $catalog = [
            'Informatique' => ['Ordinateurs, périphériques et accessoires.', '💻', [
                ['Laptop HP 15s 8Go/512Go', 'Ordinateur portable 15,6 pouces, idéal pour les études.', 5490.00, 15, '💻'],
                ['Souris sans fil Logitech M185', 'Souris compacte avec récepteur USB.', 129.00, 60, '🖱️'],
                ['Clavier mécanique Redragon K552', 'Clavier gaming rétroéclairé.', 349.00, 25, '⌨️'],
                ['Disque SSD Kingston 500 Go', 'Stockage rapide pour PC portable ou fixe.', 599.00, 40, '💾'],
            ]],
            'Téléphones' => ['Smartphones, chargeurs et accessoires.', '📱', [
                ['Samsung Galaxy A15 128 Go', 'Écran AMOLED 6,5 pouces, batterie 5000 mAh.', 1790.00, 30, '📱'],
                ['Xiaomi Redmi Note 13', 'Appareil photo 108 MP, charge rapide.', 2290.00, 20, '📲'],
                ['Chargeur rapide USB-C 25W', 'Compatible avec la plupart des smartphones.', 99.00, 100, '🔌'],
                ['Coque de protection universelle', 'Coque en silicone antichoc.', 39.00, 150, '🛡️'],
            ]],
            'Vêtements' => ['Mode homme, femme et accessoires.', '👕', [
                ['T-shirt coton blanc', 'T-shirt basique 100% coton, coupe régulière.', 89.00, 80, '👕'],
                ['Jean slim bleu', 'Jean stretch confortable pour homme.', 249.00, 45, '👖'],
                ['Veste en jean', 'Veste classique, toutes saisons.', 329.00, 25, '🧥'],
                ['Casquette noire', 'Casquette ajustable unisexe.', 59.00, 70, '🧢'],
            ]],
            'Chaussures' => ['Baskets, sandales et chaussures de ville.', '👟', [
                ['Baskets running Nike Revolution', 'Légères et confortables pour la course.', 699.00, 30, '👟'],
                ['Baskets Adidas Superstar', 'Le modèle classique à coque.', 899.00, 20, '👟'],
                ['Sandales en cuir', 'Sandales d\'été en cuir véritable.', 199.00, 35, '🩴'],
                ['Chaussures de ville noires', 'Chaussures élégantes pour homme.', 449.00, 18, '👞'],
            ]],
            'Maison' => ['Électroménager et articles pour la maison.', '🏠', [
                ['Bouilloire électrique 1,7 L', 'Arrêt automatique, ébullition rapide.', 189.00, 50, '☕'],
                ['Mixeur Moulinex 600W', 'Idéal pour smoothies et soupes.', 459.00, 22, '🥤'],
                ['Set de 6 verres', 'Verres en verre trempé.', 69.00, 90, '🥛'],
                ['Lampe de bureau LED', 'Lumière réglable, bras flexible.', 149.00, 40, '💡'],
            ]],
            'Sport' => ['Équipements et accessoires de sport.', '⚽', [
                ['Ballon de football taille 5', 'Ballon cousu, usage extérieur.', 129.00, 55, '⚽'],
                ['Tapis de yoga 6 mm', 'Antidérapant, avec sangle de transport.', 119.00, 40, '🧘'],
                ['Haltères réglables 10 kg', 'Paire d\'haltères pour la musculation à domicile.', 349.00, 20, '🏋️'],
                ['Gourde isotherme 750 ml', 'Garde le froid 24h et le chaud 12h.', 99.00, 65, '🍶'],
            ]],
        ];

        foreach ($catalog as $categoryName => [$categoryDescription, $categoryEmoji, $products]) {
            $category = Category::create([
                'name' => $categoryName,
                'description' => $categoryDescription,
                'image' => 'emoji:' . $categoryEmoji,
            ]);

            foreach ($products as [$name, $description, $price, $stock, $emoji]) {
                Product::create([
                    'name' => $name,
                    'description' => $description,
                    'price' => $price,
                    'stock' => $stock,
                    'image' => 'emoji:' . $emoji,
                    'category_id' => $category->id,
                ]);
            }
        }
    }
}